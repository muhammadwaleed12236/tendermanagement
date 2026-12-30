<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ErpBackup;
use App\Models\ErpBackupSchedule;
use App\Services\BackupDocumentPackageService;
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
            'tables' => ['bills', 'bill_items', 'bill_serial_numbers', 'cheques', 'cheque_batches', 'cheque_agpr_entries', 'fuel_rates', 'department_billing_ledger_entries'],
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
            @set_time_limit(300);
            @ini_set('memory_limit', '512M');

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
        if (!$path || !file_exists($path) || (int) @filesize($path) <= 0 || $backup->status === 'Failed') {
            return back()->with('error', 'This backup archive is empty or missing on disk. Please delete it and create a fresh backup.');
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
        $totalFiles = 0;
        if ($backup->file_path && file_exists($backup->file_path) && (int) @filesize($backup->file_path) > 0 && str_ends_with(strtolower($backup->file_path), '.zip') && class_exists(ZipArchive::class)) {
            $zip = new ZipArchive();
            if ($zip->open($backup->file_path) === true) {
                $totalFiles = $zip->numFiles;
                for ($i = 0; $i < min($zip->numFiles, 250); $i++) {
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
            'total_files' => $totalFiles,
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

    public function bulkDestroy(Request $request)
    {
        $user = Auth::user();
        if (!$user->hasPermission('settings.backup')) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'backup_ids' => 'required|array|min:1',
            'backup_ids.*' => 'integer',
        ], [
            'backup_ids.required' => 'Please select at least one backup archive to delete.',
            'backup_ids.min' => 'Please select at least one backup archive to delete.',
        ]);

        $backups = ErpBackup::whereIn('id', $validated['backup_ids'])->get();
        $deletedCount = 0;
        foreach ($backups as $backup) {
            if ($backup->file_path && file_exists($backup->file_path)) {
                @unlink($backup->file_path);
            }
            $backup->delete();
            $deletedCount++;
        }

        if ($deletedCount > 0) {
            ActivityLog::record(
                action: 'deleted',
                module: 'Data Backup',
                description: "Bulk deleted {$deletedCount} backup archive(s)."
            );
        }

        return back()->with('success', "{$deletedCount} selected backup archive(s) deleted cleanly.");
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
                    app(BackupDocumentPackageService::class)->addScopedFiles($zip, $selectedModules);
                }
                $this->populateReadableDocumentsIntoZip($zip, $selectedModules, $includeFiles);
                if (!$zip->close() || !is_file($targetPath) || (int) @filesize($targetPath) <= 0) {
                    @unlink($targetPath);
                    throw new \RuntimeException('Failed to finalize ZIP archive at ' . $targetPath);
                }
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
        $webPublic = public_path();
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = str_replace('\\', '/', (string) $zip->getNameIndex($i));
            if (str_ends_with($name, '/') || str_contains($name, '..')) {
                continue;
            }
            $dest = null;
            if (str_starts_with($name, 'files/')) {
                $rel = ltrim(substr($name, 6), '/');
                if ($rel !== '') {
                    $dest = $basePublic . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
                }
            } elseif (str_starts_with($name, 'files_public/')) {
                $rel = ltrim(substr($name, strlen('files_public/')), '/');
                if ($rel !== '' && (str_starts_with($rel, 'uploads/') || str_starts_with($rel, 'docs/'))) {
                    $dest = $webPublic . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
                }
            }
            if (!$dest) {
                continue;
            }
            $contents = $zip->getFromIndex($i);
            if ($contents === false) {
                continue;
            }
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
        app(BackupDocumentPackageService::class)->populateDocuments($zip, $selectedModules, $includeFiles);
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
        return app(BackupDocumentPackageService::class)->computeModuleStats();
    }

    private function formatBytes(int $bytes): string
    {
        return BackupDocumentPackageService::formatBytes($bytes);
    }
}
