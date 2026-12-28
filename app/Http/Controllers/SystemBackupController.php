<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ErpBackup;
use App\Models\ErpBackupSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use ZipArchive;

class SystemBackupController extends Controller
{
    public const MODULE_TABLES = [
        'tenders_epads' => [
            'label' => 'Tender Management & EPADS',
            'tables' => ['tenders', 'bids', 'evaluations', 'tender_financial_histories', 'epad_attachments', 'todos'],
        ],
        'billing_cheques' => [
            'label' => 'Billing, Quotations & Cheques',
            'tables' => ['bills', 'bill_items', 'bill_serial_numbers', 'cheques', 'cheque_batches', 'fuel_rates', 'department_billing_ledger_entries'],
        ],
        'budget_finance' => [
            'label' => 'Budget, Finance & Taxation',
            'tables' => ['departments', 'department_budget_heads', 'department_budget_head_quarters', 'budget_releases', 'expenses', 'expense_categories', 'expense_cash_flows', 'expense_reminders', 'expense_module_settings', 'bank_accounts', 'bank_transactions', 'advance_transactions', 'tsp_purchases', 'tsp_purchase_items', 'tsp_sales', 'tsp_sales_items', 'tsp_vendors', 'tsp_vendor_payments', 'tsp_customer_receipts'],
        ],
        'master_data' => [
            'label' => 'Master Data & Firm Profiles',
            'tables' => ['companies', 'products', 'product_categories', 'users', 'role_permission_settings', 'erp_system_settings', 'quick_access_buttons', 'activity_logs'],
        ],
    ];

    private function backupDir(): string
    {
        $dir = storage_path('app/erp_backups');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        return $dir;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user->hasPermission('settings.backup')) {
            abort(403, 'Only authorized administrators can access Data Backup, Export & Safe Restore.');
        }

        $page = (string) $request->query('page', 'dashboard');
        if (!in_array($page, ['dashboard', 'create', 'export', 'restore', 'schedule', 'history'], true)) {
            $page = 'dashboard';
        }

        $moduleStats = $this->computeModuleStats();

        $search = trim((string) $request->query('search', ''));
        $filterType = (string) $request->query('backup_type', '');
        $filterStatus = (string) $request->query('status', '');
        $dateFrom = (string) $request->query('date_from', '');
        $dateTo = (string) $request->query('date_to', '');

        $backupsQuery = ErpBackup::with('creator')->orderByDesc('id');
        if ($search !== '') {
            $backupsQuery->where('name', 'like', "%{$search}%");
        }
        if ($filterType !== '') {
            $backupsQuery->where('backup_type', $filterType);
        }
        if ($filterStatus !== '') {
            $backupsQuery->where('status', $filterStatus);
        }
        if ($dateFrom !== '') {
            $backupsQuery->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo !== '') {
            $backupsQuery->whereDate('created_at', '<=', $dateTo);
        }

        $backups = $backupsQuery->get();
        $allBackups = ErpBackup::orderByDesc('id')->get();
        $schedules = ErpBackupSchedule::orderByDesc('id')->get();
        $defaultSchedule = $schedules->first() ?: (object) [
            'id' => null,
            'name' => 'Daily Full ERP Backup',
            'backup_type' => 'full',
            'frequency' => 'daily',
            'run_time' => '23:00',
            'storage_location' => 'Local Storage + Safe Vault',
            'retention_days' => 30,
            'zip_compression' => true,
            'run_in_background' => true,
            'notify_success' => true,
            'notify_failure' => true,
            'is_active' => true,
            'last_run_at' => $allBackups->first()?->created_at,
            'next_run_at' => now('Asia/Karachi')->addDay()->setTime(23, 0),
        ];

        $backupLogs = ActivityLog::with('user')
            ->where('module', 'Data Backup')
            ->orderByDesc('id')
            ->take(10)
            ->get();

        $totalBytes = (int) $allBackups->sum('file_size');
        $dbBackupBytes = (int) $allBackups->where('backup_type', 'full')->sum('file_size');
        $modBackupBytes = (int) $allBackups->whereIn('backup_type', ['module', 'custom'])->sum('file_size');
        $otherBytes = max(0, $totalBytes - $dbBackupBytes - $modBackupBytes);

        $summary = [
            'total_backups' => $allBackups->count(),
            'success_count' => $allBackups->where('status', 'Success')->count(),
            'failed_count' => $allBackups->where('status', 'Failed')->count(),
            'total_storage' => $this->formatBytes($totalBytes),
            'latest_size' => $allBackups->first() ? $allBackups->first()->humanSize() : '0 KB',
            'last_backup' => $allBackups->first()?->created_at?->timezone('Asia/Karachi')->format('d-M-Y h:i A') ?? 'Never',
            'total_schedules' => $schedules->count(),
            'active_schedules' => $schedules->where('is_active', true)->count(),
            'paused_schedules' => $schedules->where('is_active', false)->count(),
            'db_bytes' => $dbBackupBytes,
            'mod_bytes' => $modBackupBytes,
            'other_bytes' => $otherBytes,
            'total_bytes' => max(1, $totalBytes),
        ];

        return view('system.backup', compact(
            'page',
            'moduleStats',
            'backups',
            'allBackups',
            'schedules',
            'defaultSchedule',
            'backupLogs',
            'summary',
            'search',
            'filterType',
            'filterStatus',
            'dateFrom',
            'dateTo'
        ));
    }

    public function createBackup(Request $request)
    {
        $user = Auth::user();
        if (!$user->hasPermission('settings.backup')) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'backup_name' => 'nullable|string|max:140',
            'backup_type' => 'nullable|in:full,module,custom,scheduled',
            'format' => 'nullable|in:zip,sql',
            'modules' => 'required|array|min:1',
            'modules.*' => 'string|in:' . implode(',', array_keys(self::MODULE_TABLES)),
            'include_files' => 'nullable|boolean',
            'notes' => 'nullable|string|max:500',
            'redirect_page' => 'nullable|string|max:30',
        ], [
            'modules.required' => 'Please select at least one Section / Module checkbox to include in the backup.',
            'modules.min' => 'Please select at least one Section / Module checkbox to include in the backup.',
        ]);

        $type = $validated['backup_type'] ?? 'full';
        $format = $validated['format'] ?? 'zip';
        $selectedModules = array_values(array_unique($validated['modules']));
        $includeFiles = $request->has('include_files')
            ? $request->boolean('include_files')
            : ($format === 'zip');

        $baseName = trim((string) ($validated['backup_name'] ?? ''));
        if ($baseName === '') {
            $prefix = $type === 'full' ? 'AlMadinaERP_Full_' : 'AlMadinaERP_Modules_';
            $baseName = $prefix . now('Asia/Karachi')->format('Y-m-d_His');
        }
        $safeBase = preg_replace('/[^A-Za-z0-9_\-.]/', '_', $baseName) ?: 'AlMadinaERP_Backup_' . now()->format('YmdHis');

        try {
            $result = $this->generateBackupArtifact($safeBase, $type, $format, $selectedModules, $includeFiles, $validated['notes'] ?? null, $user->id);

            ActivityLog::record(
                action: 'created',
                module: 'Data Backup',
                description: "Created {$format} backup [{$result->name}] ({$result->humanSize()}, {$result->record_count} records)."
            );

            $redir = $validated['redirect_page'] ?? 'dashboard';
            return redirect()->route('system.backup.index', ['page' => $redir])
                ->with('success', "Backup '{$result->name}' created safely ({$result->humanSize()}, {$result->record_count} records).");
        } catch (\Throwable $e) {
            ErpBackup::create([
                'name' => $safeBase,
                'backup_type' => $type,
                'format' => $format,
                'modules_json' => $selectedModules,
                'includes_files' => $includeFiles,
                'status' => 'Failed',
                'error_message' => $e->getMessage(),
                'created_by' => $user->id,
            ]);

            return back()->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }

    public function download(ErpBackup $backup)
    {
        $user = Auth::user();
        if (!$user->hasPermission('settings.backup')) {
            abort(403, 'Unauthorized.');
        }

        $path = $backup->file_path;
        if (!$path || !file_exists($path)) {
            return back()->with('error', 'Backup file not found on disk.');
        }

        ActivityLog::record(
            action: 'exported',
            module: 'Data Backup',
            description: "Downloaded backup archive [{$backup->name}]."
        );

        return response()->download($path, basename($path));
    }

    public function inspect(ErpBackup $backup)
    {
        $user = Auth::user();
        if (!$user->hasPermission('settings.backup')) {
            abort(403, 'Unauthorized.');
        }

        $manifest = null;
        $entries = [];
        if ($backup->file_path && file_exists($backup->file_path) && str_ends_with(strtolower($backup->file_path), '.zip') && class_exists(ZipArchive::class)) {
            $zip = new ZipArchive();
            if ($zip->open($backup->file_path) === true) {
                for ($i = 0; $i < min($zip->numFiles, 40); $i++) {
                    $entries[] = $zip->getNameIndex($i);
                }
                $mRaw = $zip->getFromName('manifest.json');
                if ($mRaw) {
                    $manifest = json_decode($mRaw, true);
                }
                $zip->close();
            }
        }

        return response()->json([
            'id' => $backup->id,
            'name' => $backup->name,
            'backup_type' => $backup->backup_type,
            'format' => strtoupper($backup->format),
            'size' => $backup->humanSize(),
            'status' => $backup->status,
            'table_count' => $backup->table_count,
            'record_count' => $backup->record_count,
            'includes_files' => $backup->includes_files,
            'created_at' => $backup->created_at?->timezone('Asia/Karachi')->format('d-M-Y h:i A'),
            'modules' => $backup->modules_json ?? [],
            'manifest' => $manifest,
            'entries' => $entries,
        ]);
    }

    public function restore(Request $request)
    {
        $user = Auth::user();
        if (!$user->hasPermission('settings.backup')) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'backup_id' => 'nullable|exists:erp_backups,id',
            'backup_file' => 'nullable|file|max:204800',
            'restore_mode' => 'required|in:complete,module,structure,data',
            'modules' => 'nullable|array',
            'confirm_safe_restore' => 'accepted',
        ], [
            'confirm_safe_restore.accepted' => 'Please confirm Safe Restore acknowledgement before restoring.',
        ]);

        $sourcePath = null;
        if ($request->hasFile('backup_file')) {
            $uploaded = $request->file('backup_file');
            $tmpName = 'Uploaded_Restore_' . now()->format('YmdHis') . '_' . preg_replace('/[^A-Za-z0-9_.\-]/', '_', $uploaded->getClientOriginalName());
            $uploaded->move($this->backupDir(), $tmpName);
            $sourcePath = $this->backupDir() . DIRECTORY_SEPARATOR . $tmpName;
        } elseif (!empty($validated['backup_id'])) {
            $b = ErpBackup::findOrFail($validated['backup_id']);
            $sourcePath = $b->file_path;
        }

        if (!$sourcePath || !file_exists($sourcePath)) {
            return back()->with('error', 'Please select or upload a valid backup archive (.zip or .sql).');
        }

        // 1. Pre-Restore Safety Snapshot (Automatic fallback protection!)
        try {
            $safety = $this->generateBackupArtifact(
                'PreRestore_Safety_' . now('Asia/Karachi')->format('Y-m-d_His'),
                'safety_snapshot',
                'zip',
                array_keys(self::MODULE_TABLES),
                false,
                'Automatic safety snapshot created immediately before Safe Restore.',
                $user->id
            );

            // 2. Determine JSON/SQL payload inside archive
            $tablePayloads = $this->extractTableDataFromBackup($sourcePath);
            if ($tablePayloads === null) {
                return back()->with('error', 'Backup archive does not contain valid ERP database snapshots.');
            }

            // Filter tables if module-wise restore selected
            $allowedTables = null;
            if ($validated['restore_mode'] === 'module' && !empty($validated['modules'])) {
                $allowedTables = [];
                foreach ($validated['modules'] as $modKey) {
                    foreach (self::MODULE_TABLES[$modKey]['tables'] ?? [] as $t) {
                        $allowedTables[] = $t;
                    }
                }
            }

            // 3. Atomic Single Transaction Restore (No duplicate PKs, exact state preserved!)
            $restoredTables = 0;
            $restoredRows = 0;
            $driver = DB::getDriverName();

            DB::transaction(function () use ($tablePayloads, $allowedTables, $driver, &$restoredTables, &$restoredRows) {
                if ($driver === 'sqlite') {
                    DB::statement('PRAGMA foreign_keys = OFF;');
                } elseif (in_array($driver, ['mysql', 'mariadb'], true)) {
                    DB::statement('SET FOREIGN_KEY_CHECKS=0;');
                }

                try {
                    foreach ($tablePayloads as $table => $rows) {
                        if ($allowedTables !== null && !in_array($table, $allowedTables, true)) {
                            continue;
                        }
                        if (in_array($table, ['erp_backups', 'erp_backup_schedules', 'migrations', 'sessions'], true)) {
                            continue; // Never erase backup history or active session mid-restore!
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasTable($table)) {
                            continue;
                        }

                        DB::table($table)->delete();
                        foreach (array_chunk($rows, 200) as $chunk) {
                            DB::table($table)->insert($chunk);
                            $restoredRows += count($chunk);
                        }
                        $restoredTables++;
                    }
                } finally {
                    if ($driver === 'sqlite') {
                        DB::statement('PRAGMA foreign_keys = ON;');
                    } elseif (in_array($driver, ['mysql', 'mariadb'], true)) {
                        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
                    }
                }
            });

            $restoredFiles = $this->restorePublicFilesFromBackup($sourcePath);

            ActivityLog::record(
                action: 'restored',
                module: 'Data Backup',
                description: "Safe Restore completed atomically ({$restoredTables} tables, {$restoredRows} rows, {$restoredFiles} files). Safety snapshot: {$safety->name}."
            );

            return redirect()->route('system.backup.index', ['page' => 'restore'])
                ->with('success', "Safe Restore complete! Restored {$restoredTables} tables ({$restoredRows} records" . ($restoredFiles > 0 ? ", {$restoredFiles} files" : '') . ") atomically. Pre-restore safety snapshot saved: {$safety->name}");
        } catch (\Throwable $e) {
            return back()->with('error', 'Safe Restore aborted & rolled back cleanly: ' . $e->getMessage());
        }
    }

    public function saveSchedule(Request $request)
    {
        $user = Auth::user();
        if (!$user->hasPermission('settings.backup')) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'schedule_id' => 'nullable|exists:erp_backup_schedules,id',
            'name' => 'required|string|max:160',
            'backup_type' => 'required|in:full,module,db_files',
            'frequency' => 'required|in:daily,weekly,monthly',
            'run_time' => 'required|string|max:20',
            'storage_location' => 'required|string|max:255',
            'retention_days' => 'required|integer|min:1|max:3650',
            'zip_compression' => 'nullable|boolean',
            'run_in_background' => 'nullable|boolean',
            'notify_success' => 'nullable|boolean',
            'notify_failure' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'redirect_page' => 'nullable|string|max:30',
        ]);

        $nextRun = now('Asia/Karachi')->addDay();
        if ($validated['frequency'] === 'weekly') {
            $nextRun = now('Asia/Karachi')->addWeek();
        } elseif ($validated['frequency'] === 'monthly') {
            $nextRun = now('Asia/Karachi')->addMonth();
        }

        $payload = [
            'name' => trim($validated['name']),
            'backup_type' => $validated['backup_type'],
            'frequency' => $validated['frequency'],
            'run_time' => $validated['run_time'],
            'storage_location' => trim($validated['storage_location']),
            'retention_days' => (int) $validated['retention_days'],
            'zip_compression' => $request->boolean('zip_compression'),
            'run_in_background' => $request->boolean('run_in_background'),
            'notify_success' => $request->boolean('notify_success'),
            'notify_failure' => $request->boolean('notify_failure'),
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
            'next_run_at' => $nextRun,
            'updated_by' => $user->id,
        ];

        if (!empty($validated['schedule_id'])) {
            $schedule = ErpBackupSchedule::findOrFail($validated['schedule_id']);
            $schedule->update($payload);
            $msg = "Backup schedule '{$schedule->name}' updated.";
        } else {
            $schedule = ErpBackupSchedule::create($payload);
            $msg = "Backup schedule '{$schedule->name}' created.";
        }

        ActivityLog::record(
            action: 'updated',
            module: 'Data Backup',
            description: $msg
        );

        return redirect()->route('system.backup.index', ['page' => $validated['redirect_page'] ?? 'schedule'])
            ->with('success', $msg);
    }

    public function toggleSchedule(ErpBackupSchedule $schedule)
    {
        $user = Auth::user();
        if (!$user->hasPermission('settings.backup')) {
            abort(403, 'Unauthorized.');
        }

        $schedule->update(['is_active' => !$schedule->is_active]);
        return back()->with('success', 'Schedule status updated to ' . ($schedule->is_active ? 'Active' : 'Paused') . '.');
    }

    public function destroySchedule(ErpBackupSchedule $schedule)
    {
        $user = Auth::user();
        if (!$user->hasPermission('settings.backup')) {
            abort(403, 'Unauthorized.');
        }

        $name = $schedule->name;
        $schedule->delete();
        return back()->with('success', "Backup schedule '{$name}' deleted.");
    }

    public function destroy(ErpBackup $backup)
    {
        $user = Auth::user();
        if (!$user->hasPermission('settings.backup')) {
            abort(403, 'Unauthorized.');
        }

        $name = $backup->name;
        if ($backup->file_path && file_exists($backup->file_path)) {
            @unlink($backup->file_path);
        }
        $backup->delete();

        ActivityLog::record(
            action: 'deleted',
            module: 'Data Backup',
            description: "Deleted backup archive [{$name}]."
        );

        return back()->with('success', "Backup '{$name}' deleted cleanly.");
    }

    private function generateBackupArtifact(string $safeBase, string $type, string $format, array $selectedModules, bool $includeFiles, ?string $notes, int $userId): ErpBackup
    {
        $tables = [];
        foreach ($selectedModules as $modKey) {
            foreach (self::MODULE_TABLES[$modKey]['tables'] ?? [] as $t) {
                if (!in_array($t, $tables, true) && \Illuminate\Support\Facades\Schema::hasTable($t)) {
                    $tables[] = $t;
                }
            }
        }

        $tableDump = [];
        $sqlLines = ["-- Al-Madina Enterprises ERP SQL Backup\n-- Generated: " . now('Asia/Karachi')->toDateTimeString() . "\n"];
        $totalRecords = 0;

        foreach ($tables as $t) {
            $rows = DB::table($t)->get()->map(fn ($r) => (array) $r)->all();
            $tableDump[$t] = $rows;
            $totalRecords += count($rows);

            foreach ($rows as $row) {
                $cols = implode(', ', array_map(fn ($c) => "`{$c}`", array_keys($row)));
                $vals = implode(', ', array_map(function ($v) {
                    if ($v === null) return 'NULL';
                    if (is_numeric($v) && !str_starts_with((string) $v, '0')) return (string) $v;
                    return "'" . str_replace("'", "''", (string) $v) . "'";
                }, array_values($row)));
                $sqlLines[] = "INSERT INTO `{$t}` ({$cols}) VALUES ({$vals});";
            }
        }

        $dir = $this->backupDir();

        if ($format === 'sql') {
            $fileName = str_ends_with(strtolower($safeBase), '.sql') ? $safeBase : "{$safeBase}.sql";
            $targetPath = $dir . DIRECTORY_SEPARATOR . $fileName;
            $sqlLines[] = "\n-- ERP_SNAPSHOT_JSON_B64:" . base64_encode(gzencode(json_encode($tableDump), 6));
            file_put_contents($targetPath, implode("\n", $sqlLines));
        } else {
            $fileName = str_ends_with(strtolower($safeBase), '.zip') ? $safeBase : "{$safeBase}.zip";
            $targetPath = $dir . DIRECTORY_SEPARATOR . $fileName;

            $manifest = [
                'app' => 'Al-Madina Enterprises ERP',
                'created_at' => now('Asia/Karachi')->toIso8601String(),
                'backup_type' => $type,
                'modules' => $selectedModules,
                'table_count' => count($tables),
                'record_count' => $totalRecords,
                'includes_files' => $includeFiles,
            ];

            if (class_exists(ZipArchive::class)) {
                $zip = new ZipArchive();
                if ($zip->open($targetPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                    throw new \RuntimeException('Unable to create ZIP archive at ' . $targetPath);
                }
                $zip->addFromString('manifest.json', json_encode($manifest, JSON_PRETTY_PRINT));
                $zip->addFromString('database/erp_snapshot.json', json_encode($tableDump));
                $zip->addFromString('database/erp_dump.sql', implode("\n", $sqlLines));

                if ($includeFiles) {
                    $publicStorage = storage_path('app/public');
                    $isAllModules = count(array_intersect(array_keys(self::MODULE_TABLES), $selectedModules)) === count(self::MODULE_TABLES);
                    $allowedPrefixes = [];
                    if (in_array('tenders_epads', $selectedModules, true)) {
                        $allowedPrefixes = array_merge($allowedPrefixes, ['epad_documents', 'tender_documents', 'tenders', 'epads']);
                    }
                    if (in_array('billing_cheques', $selectedModules, true)) {
                        $allowedPrefixes = array_merge($allowedPrefixes, ['bills_invoices', 'bills', 'cheques', 'quotations']);
                    }
                    if (in_array('budget_finance', $selectedModules, true)) {
                        $allowedPrefixes = array_merge($allowedPrefixes, ['expenses', 'advance_payments', 'budget', 'finance']);
                    }
                    if (in_array('master_data', $selectedModules, true)) {
                        $allowedPrefixes = array_merge($allowedPrefixes, ['letterheads', 'companies', 'stamps', 'signatures', 'users', 'avatars']);
                    }

                    if (is_dir($publicStorage)) {
                        foreach (File::allFiles($publicStorage) as $file) {
                            $rel = str_replace('\\', '/', $file->getRelativePathname());
                            $topFolder = strtolower(explode('/', ltrim($rel, '/'))[0] ?? '');
                            if (!$isAllModules && !in_array($topFolder, $allowedPrefixes, true)) {
                                continue;
                            }
                            $zip->addFile($file->getRealPath(), 'files/' . $rel);
                        }
                    }
                }
                $this->populateReadableDocumentsIntoZip($zip, $selectedModules, $includeFiles);
                $zip->close();
            } else {
                // Fallback JSON bundle if zip extension missing
                $targetPath = $dir . DIRECTORY_SEPARATOR . $safeBase . '.json';
                $fileName = basename($targetPath);
                file_put_contents($targetPath, json_encode(['manifest' => $manifest, 'tables' => $tableDump]));
            }
        }

        return ErpBackup::create([
            'name' => $fileName,
            'backup_type' => $type,
            'format' => $format,
            'file_path' => $targetPath,
            'file_size' => file_exists($targetPath) ? (int) filesize($targetPath) : 0,
            'modules_json' => $selectedModules,
            'table_count' => count($tables),
            'record_count' => $totalRecords,
            'includes_files' => $includeFiles,
            'status' => 'Success',
            'notes' => $notes,
            'created_by' => $userId,
        ]);
    }

    private function restorePublicFilesFromBackup(string $path): int
    {
        if (!str_ends_with(strtolower($path), '.zip') || !class_exists(ZipArchive::class)) {
            return 0;
        }
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            return 0;
        }
        $count = 0;
        $basePublic = storage_path('app/public');
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = str_replace('\\', '/', (string) $zip->getNameIndex($i));
            if (!str_starts_with($name, 'files/') || str_ends_with($name, '/')) {
                continue;
            }
            $rel = ltrim(substr($name, 6), '/');
            if ($rel === '' || str_contains($rel, '..')) {
                continue;
            }
            $contents = $zip->getFromIndex($i);
            if ($contents === false) {
                continue;
            }
            $dest = $basePublic . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
            $destDir = dirname($dest);
            if (!is_dir($destDir)) {
                mkdir($destDir, 0755, true);
            }
            file_put_contents($dest, $contents);
            $count++;
        }
        $zip->close();
        return $count;
    }

    private function populateReadableDocumentsIntoZip(ZipArchive $zip, array $selectedModules, bool $includeFiles): void
    {
        $tempFiles = [];
        try {
            $resolver = app(\App\Services\CompanyTemplateResolver::class);
            $allCompanies = \App\Models\Company::selectable()->orderBy('id')->get();
            $toCsv = function (array $headers, array $rows): string {
                $fh = fopen('php://temp', 'r+');
                fwrite($fh, "\xEF\xBB\xBF");
                fputcsv($fh, $headers);
                foreach ($rows as $row) {
                    fputcsv($fh, $row);
                }
                rewind($fh);
                $csv = stream_get_contents($fh);
                fclose($fh);
                return (string) $csv;
            };
            $cleanSlug = fn (?string $s, string $fallback = 'Item') => preg_replace('/[^A-Za-z0-9_\-.]+/', '_', trim((string) $s)) ?: $fallback;

            // 1. BILLING, QUOTATIONS & CHEQUES FOLDERS
            if (in_array('billing_cheques', $selectedModules, true)) {
                $bills = \App\Models\Bill::with(['department', 'company', 'vendor', 'items'])->orderBy('id')->get();
                $zip->addFromString('Documents/Bills & Invoices/Daily_Billing_Report.xls', view('bills.export_excel', compact('bills'))->render());

                $billCsvRows = [];
                foreach ($bills as $b) {
                    $amt = (float) ($b->net_amount ?: $b->gross_amount);
                    $coName = $b->company?->company_name ?: ($b->vendor_name_display ?? 'Company');
                    $billCsvRows[] = [
                        $b->id,
                        $b->bill_number,
                        optional($b->invoice_date)->format('d-m-Y'),
                        $b->quarter,
                        $b->department?->cost_center,
                        $b->department?->name,
                        $coName,
                        $b->tax_type,
                        $b->gst_rate,
                        $b->gst_amount,
                        $amt,
                        $b->status,
                    ];

                    $folder = 'Documents/Bills & Invoices/' . $cleanSlug($b->bill_number . '_' . $coName, 'Bill_' . $b->id);
                    $comp = $b->company ?: ($allCompanies->firstWhere('is_default', true) ?: $allCompanies->first());
                    $availDocs = $resolver->availableDocumentsForBill($b, $comp);

                    foreach ($availDocs as $docOpt) {
                        $docKey = $docOpt['key'];
                        $mType = match ($docKey) {
                            'bill' => 'invoice',
                            'delivery' => 'delivery_challan',
                            'completion' => 'work_completion',
                            default => $docKey,
                        };
                        try {
                            $ctx = $this->renderDocumentContextForBackup($b, $comp, 0.0, $mType);
                            $frag = view('bills.partials.preview_fragment', array_merge($ctx, [
                                'bill' => $b,
                                'company' => $comp,
                                'allCompanies' => $allCompanies,
                                'printMode' => 'letterhead',
                                'showStamp' => false,
                                'vendorNum' => 1,
                                'markupPercent' => 0.0,
                                'docType' => $mType,
                            ]))->render();
                            $docHtml = "<!DOCTYPE html><html><head><meta charset=\"UTF-8\"><title>{$docOpt['label']} - Bill {$b->bill_number}</title><style>body{margin:0;padding:18px;font-family:Arial,sans-serif;background:#fff;}</style></head><body>{$frag}</body></html>";
                            $zip->addFromString($folder . '/' . $cleanSlug($docOpt['label'], $docKey) . '.html', $docHtml);
                        } catch (\Throwable $e) {
                        }
                    }

                    // Quotation Document in Documents/Quotations/
                    try {
                        $qCtx = $this->renderDocumentContextForBackup($b, $comp, 0.0, 'quotation');
                        $qFrag = view('bills.partials.preview_fragment', array_merge($qCtx, [
                            'bill' => $b,
                            'company' => $comp,
                            'allCompanies' => $allCompanies,
                            'printMode' => 'letterhead',
                            'showStamp' => false,
                            'vendorNum' => 1,
                            'markupPercent' => 0.0,
                            'docType' => 'quotation',
                        ]))->render();
                        $qHtml = "<!DOCTYPE html><html><head><meta charset=\"UTF-8\"><title>Quotation - Bill {$b->bill_number}</title><style>body{margin:0;padding:18px;font-family:Arial,sans-serif;background:#fff;}</style></head><body>{$qFrag}</body></html>";
                        $zip->addFromString('Documents/Quotations/' . $cleanSlug('Quotation_' . $b->bill_number . '_' . $coName, 'Quotation_' . $b->id) . '.html', $qHtml);
                    } catch (\Throwable $e) {
                    }

                    if ($includeFiles && !empty($b->document_path)) {
                        $attPath = storage_path('app/public/' . ltrim((string) $b->document_path, '/'));
                        if (is_file($attPath)) {
                            $zip->addFile($attPath, $folder . '/Attachment_' . basename($attPath));
                        }
                    }
                }
                $zip->addFromString('Documents/Bills & Invoices/Bills_Register.csv', $toCsv(
                    ['ID', 'Bill #', 'Date', 'Quarter', 'Cost Center', 'Department', 'Company', 'Tax Mode', 'Tax Rate %', 'Tax Amount', 'Net Amount', 'Status'],
                    $billCsvRows
                ));

                // Cheques Excel Reports
                $cheques = \App\Models\Cheque::with(['department', 'bill'])->orderBy('id')->get();
                $chqRows = $cheques->map(fn ($c) => [
                    $c->id,
                    $c->batch_id,
                    $c->department?->cost_center,
                    $c->department?->name,
                    $c->bill?->bill_number,
                    $c->company_name,
                    $c->token_no,
                    $c->cheque_no,
                    optional($c->cheque_date)->format('Y-m-d'),
                    $c->cheque_amount,
                    $c->bill_amount,
                    $c->gst_18_amount,
                    $c->sst_15_amount,
                    $c->income_tax_5_5_amount,
                    $c->total_deduction,
                    $c->amount_paid_to_dept,
                    $c->status,
                ])->all();
                $zip->addFromString('Documents/Cheques/Cheques_Register.csv', $toCsv(
                    ['ID', 'Batch ID', 'Cost Center', 'Department', 'Bill #', 'Company', 'Token #', 'Cheque / Doc #', 'Cheque Date', 'Cheque Amount', 'Bill Amount', '18% GST', '15% SST', '5.5% IT', 'Total Deduction', 'Paid To Dept', 'Status'],
                    $chqRows
                ));
                if (class_exists(\App\Services\ChequeSpreadsheetService::class) && !empty($chqRows)) {
                    $s1Rows = $cheques->map(fn ($c, $i) => [
                        $i + 1, $c->company_name, $c->token_no, $c->cheque_no,
                        optional($c->cheque_date)->format('Y-m-d'), $c->cheque_amount, $c->bill_amount,
                        $c->gst_18_amount, $c->income_tax_5_5_amount, $c->income_tax_15_amount ?? 0,
                        $c->sst_15_amount, $c->contractor_commission ?? 0, $c->total_deduction, $c->amount_paid_to_dept,
                    ])->all();
                    $xlsxPath = \App\Services\ChequeSpreadsheetService::generateSingleSheetXlsx('Cheque Details', \App\Services\ChequeSpreadsheetService::HEADERS, $s1Rows);
                    if (is_file($xlsxPath)) {
                        $tempFiles[] = $xlsxPath;
                        $zip->addFile($xlsxPath, 'Documents/Cheques/Cheques_Details_Report.xlsx');
                    }
                }
            }

            // 2. TENDERS, EPADS & TO-DO FOLDERS
            if (in_array('tenders_epads', $selectedModules, true)) {
                $tenders = \App\Models\Tender::with(['department', 'company'])->orderBy('id')->get();
                $tRows = $tenders->map(fn ($t) => [
                    $t->id, $t->tender_number, $t->title, $t->department?->name,
                    $t->company?->company_name, $t->status, $t->awarded_amount,
                    optional($t->submission_date)->format('Y-m-d'),
                ])->all();
                $zip->addFromString('Documents/Tenders & EPADS/Tender_Register.csv', $toCsv(
                    ['ID', 'Tender #', 'Title', 'Department', 'Company', 'Status', 'Awarded Amount', 'Submission Date'],
                    $tRows
                ));
                $todos = \App\Models\Todo::orderBy('id')->get();
                $zip->addFromString('Documents/Tenders & EPADS/ToDo_List.csv', $toCsv(
                    ['ID', 'Title', 'Category', 'Priority', 'Status', 'Due Date'],
                    $todos->map(fn ($td) => [$td->id, $td->title, $td->category, $td->priority, $td->status, optional($td->due_date)->format('Y-m-d')])->all()
                ));
            }

            // 3. BUDGET & FINANCE FOLDERS
            if (in_array('budget_finance', $selectedModules, true)) {
                $depts = \App\Models\Department::orderBy('id')->get();
                $zip->addFromString('Documents/Budget & Finance/Departments_Budgets.csv', $toCsv(
                    ['ID', 'Cost Center', 'Department Name', 'Office Location', 'Sanctioned Budget', 'Released Budget', 'Status'],
                    $depts->map(fn ($d) => [$d->id, $d->cost_center, $d->name, $d->city, $d->sanctioned_budget, $d->released_budget ?? 0, $d->is_active ? 'Active' : 'Inactive'])->all()
                ));
                $exps = \App\Models\Expense::orderBy('id')->get();
                $zip->addFromString('Documents/Budget & Finance/Expenses_Register.csv', $toCsv(
                    ['ID', 'Title', 'Amount', 'Date', 'Status'],
                    $exps->map(fn ($e) => [$e->id, $e->title ?? $e->description, $e->amount, $e->expense_date ?? $e->created_at, $e->status ?? ''])->all()
                ));
            }

            // 4. MASTER DATA FOLDERS
            if (in_array('master_data', $selectedModules, true)) {
                $zip->addFromString('Documents/Master Data/Companies_Profiles.csv', $toCsv(
                    ['ID', 'Company Name', 'NTN', 'GST / STRN', 'SST / SRB', 'AGPR Vendor #', 'AG Sindh Vendor #', 'Contact #', 'Email', 'Address'],
                    $allCompanies->map(fn ($c) => [$c->id, $c->company_name, $c->ntn, $c->gst, $c->sst, $c->vendor_no, $c->vendor_ag_sindh, $c->contact_number, $c->email, $c->address])->all()
                ));
                $products = \App\Models\Product::orderBy('id')->get();
                $zip->addFromString('Documents/Master Data/Products_Catalog.csv', $toCsv(
                    ['ID', 'Head Code', 'Head Description', 'Product Name', 'Unit', 'Unit Price'],
                    $products->map(fn ($p) => [$p->id, $p->head_code, $p->head_description, $p->name ?? $p->item_name, $p->unit, $p->unit_price ?? $p->rate])->all()
                ));
            }
        } catch (\Throwable $e) {
            // Do not abort ZIP database safety backup if optional document generation encounters missing relations
        } finally {
            foreach ($tempFiles as $tmp) {
                if (is_file($tmp)) {
                    @unlink($tmp);
                }
            }
        }
    }

    private function renderDocumentContextForBackup(\App\Models\Bill $bill, ?\App\Models\Company $company, float $markupPercent, string $documentType): array
    {
        $resolver = app(\App\Services\CompanyTemplateResolver::class);
        $resolution = $resolver->resolveForDocument($company, $bill, $documentType);
        $factor = 1 + ($markupPercent / 100);
        $isSameCompanyAsBill = !$company || !$bill->company_id || ((int) $company->id === (int) $bill->company_id);
        $vendorName = $company?->company_name ?: ($bill->vendor ? ($bill->vendor->company_name ?: $bill->vendor->name) : 'M/S. COMZON');
        $vendorAddress = $company?->address ?: 'Office # 1/2 Block # 6, PECHS Nursery Karachi';
        $vendorPhone = $company?->contact_number ?: ($bill->vendor?->phone ?: '-');
        $vendorEmail = $company?->email ?: 'info@company.com';
        $companyPreferredVendorNo = ($isSameCompanyAsBill && $bill->vendor_type === 'AG Sindh')
            ? ($company?->vendor_ag_sindh ?: $company?->vendor_no)
            : ($company?->vendor_no ?: $company?->vendor_ag_sindh);
        $vendorNtn = $isSameCompanyAsBill ? ($bill->ntn_number ?: ($company?->ntn ?: '')) : ($company?->ntn ?: '');
        $vendorStrn = $isSameCompanyAsBill ? ($bill->strn_number ?: ($company?->gst ?: '')) : ($company?->gst ?: ($company?->sst ?: ''));
        $vendorSst = $isSameCompanyAsBill ? ($bill->sst_number ?: ($company?->sst ?: '')) : ($company?->sst ?: ($company?->gst ?: ''));
        $vendorNo = $isSameCompanyAsBill ? ($bill->vendor_number ?: ($bill->agpr_vendor_no ?: ($companyPreferredVendorNo ?: ''))) : ($companyPreferredVendorNo ?: '');
        $customerName = $bill->department ? ($bill->department->cost_center_description ?: $bill->department->name) : 'Department';
        $customerAddress = $bill->department ? ($bill->department->city ?: 'Karachi') : 'Karachi';
        $customerDept = $bill->department ? $bill->department->name : 'Department';
        $customerPhone = $bill->department ? ($bill->department->contact_no ?: '') : '';

        $items = [];
        $grossTotal = 0.0;
        foreach ($bill->items as $item) {
            $qty = (float) $item->quantity;
            $basePrice = (float) $item->unit_price;
            $unitPrice = round($basePrice * $factor, 2);
            $total = round(($qty * $unitPrice) + (float) ($item->oil_amount ?? 0) + (float) ($item->brake_oil_amount ?? 0) + (float) ($item->accessories_amount ?? 0), 2);
            $grossTotal += $total;
            $items[] = [
                'name' => $item->item_name,
                'qty' => $qty,
                'unit' => $item->unit ?: 'Nos',
                'base_price' => $basePrice,
                'unit_price' => $unitPrice,
                'total_price' => $total,
                'item_date' => $item->item_date ? $item->item_date->format('Y-m-d') : null,
                'vehicle_type' => $item->vehicle_type,
                'vehicle_no' => $item->vehicle_no,
                'fuel_type' => $item->fuel_type,
                'premier_rate' => $item->premier_rate !== null ? (float) $item->premier_rate : null,
                'diesel_rate' => $item->diesel_rate !== null ? (float) $item->diesel_rate : null,
                'oil_amount' => round((float) ($item->oil_amount ?? 0), 2),
                'brake_oil_amount' => round((float) ($item->brake_oil_amount ?? 0), 2),
                'accessories_amount' => round((float) ($item->accessories_amount ?? 0), 2),
            ];
        }
        $taxInfo = $resolution['tax'] ?? [];
        $gstRate = (float) ($taxInfo['rate'] ?? 0.0);
        $hasStoredBillTax = ($markupPercent <= 0.0001) && empty($taxInfo['is_tax_exempt']) && (float) ($bill->gst_amount ?? 0) > 0 && abs($gstRate - (float) ($bill->gst_rate ?? 0)) < 0.02;
        $gstAmount = $gstRate > 0 ? ($hasStoredBillTax ? round((float) $bill->gst_amount, 2) : round($grossTotal * ($gstRate / 100), 2)) : 0.0;
        $taxDeduction = (!empty($resolution['is_simple_bill_only']) || $documentType === 'quotation') ? 0.0 : (float) ($bill->tax_deduction ?? 0);
        $grandTotal = max(0, $grossTotal + $gstAmount - $taxDeduction);
        $billingPeriodLabel = $resolver->billingPeriodLabel($bill);

        return compact(
            'resolution', 'vendorName', 'vendorAddress', 'vendorPhone', 'vendorEmail',
            'vendorNtn', 'vendorStrn', 'vendorSst', 'vendorNo', 'customerName',
            'customerAddress', 'customerDept', 'customerPhone', 'items', 'grossTotal',
            'gstRate', 'gstAmount', 'taxDeduction', 'grandTotal', 'billingPeriodLabel'
        );
    }

    private function extractTableDataFromBackup(string $path): ?array
    {
        if (str_ends_with(strtolower($path), '.zip') && class_exists(ZipArchive::class)) {
            $zip = new ZipArchive();
            if ($zip->open($path) === true) {
                $json = $zip->getFromName('database/erp_snapshot.json');
                $zip->close();
                if ($json) {
                    $decoded = json_decode($json, true);
                    return is_array($decoded) ? $decoded : null;
                }
            }
        } elseif (str_ends_with(strtolower($path), '.json')) {
            $decoded = json_decode((string) file_get_contents($path), true);
            if (isset($decoded['tables']) && is_array($decoded['tables'])) {
                return $decoded['tables'];
            }
        } elseif (str_ends_with(strtolower($path), '.sql')) {
            $content = (string) file_get_contents($path);
            if (preg_match('/^--\s*ERP_SNAPSHOT_JSON_B64:([A-Za-z0-9+\/=]+)\s*$/m', $content, $m)) {
                $rawGz = base64_decode($m[1], true);
                $rawJson = $rawGz !== false ? @gzdecode($rawGz) : false;
                if ($rawJson !== false) {
                    $decoded = json_decode($rawJson, true);
                    if (is_array($decoded)) {
                        return $decoded;
                    }
                }
            }
        }
        return null;
    }

    private function computeModuleStats(): array
    {
        $out = [];
        foreach (self::MODULE_TABLES as $key => $meta) {
            $tableCount = 0;
            $rowCount = 0;
            foreach ($meta['tables'] as $t) {
                if (\Illuminate\Support\Facades\Schema::hasTable($t)) {
                    $tableCount++;
                    $rowCount += DB::table($t)->count();
                }
            }
            $estBytes = max(4096, $rowCount * 650);
            $out[$key] = [
                'key' => $key,
                'label' => $meta['label'],
                'table_count' => $tableCount,
                'record_count' => $rowCount,
                'est_size' => $this->formatBytes($estBytes),
            ];
        }
        return $out;
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }
}
