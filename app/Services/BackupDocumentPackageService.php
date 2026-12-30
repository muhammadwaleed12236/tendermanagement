<?php

namespace App\Services;

use App\Models\AdvanceTransaction;
use App\Models\BankAccount;
use App\Models\BankTransaction;
use App\Models\Bill;
use App\Models\Cheque;
use App\Models\ChequeBatch;
use App\Models\Company;
use App\Models\Department;
use App\Models\DepartmentBillingLedgerEntry;
use App\Models\DepartmentBudgetHead;
use App\Models\Epad;
use App\Models\Expense;
use App\Models\ExpenseCashFlow;
use App\Models\FuelRate;
use App\Models\Product;
use App\Models\Tender;
use App\Models\Todo;
use App\Models\TspPurchase;
use App\Models\TspSale;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use ZipArchive;

/**
 * Computes module storage metrics and packages structured PDF, Excel (.xlsx),
 * and uploaded attachment folders into ERP backup archives strictly scoped
 * by the user's selected modules.
 */
class BackupDocumentPackageService
{
    public const MODULE_CONFIG = [
        'tenders_epads' => [
            'label' => 'Tender Management & EPADS',
            'tables' => ['tenders', 'bids', 'evaluations', 'tender_financial_histories', 'epad_attachments', 'todos'],
            'storage_prefixes' => ['epad_documents', 'tender_documents', 'tenders', 'epads'],
            'public_dirs' => [],
        ],
        'billing_cheques' => [
            'label' => 'Billing, Quotations & Cheques',
            'tables' => ['bills', 'bill_items', 'bill_serial_numbers', 'cheques', 'cheque_batches', 'cheque_agpr_entries', 'fuel_rates', 'department_billing_ledger_entries'],
            'storage_prefixes' => ['bills_invoices', 'bills', 'cheques', 'cheque_backups', 'quotations'],
            'public_dirs' => [],
        ],
        'budget_finance' => [
            'label' => 'Budget, Finance & Taxation',
            'tables' => ['departments', 'department_budget_heads', 'department_budget_head_quarters', 'budget_releases', 'expenses', 'expense_categories', 'expense_cash_flows', 'expense_reminders', 'expense_module_settings', 'bank_accounts', 'bank_transactions', 'advance_transactions', 'tsp_purchases', 'tsp_purchase_items', 'tsp_sales', 'tsp_sales_items', 'tsp_vendors', 'tsp_vendor_payments', 'tsp_customer_receipts'],
            'storage_prefixes' => ['expenses', 'advance_payments', 'budget', 'finance'],
            'public_dirs' => ['uploads/expenses_receipts'],
        ],
        'master_data' => [
            'label' => 'Master Data & Firm Profiles',
            'tables' => ['companies', 'products', 'product_categories', 'users', 'role_permission_settings', 'erp_system_settings', 'quick_access_buttons', 'activity_logs'],
            'storage_prefixes' => ['letterheads', 'companies', 'company_profile', 'stamps', 'signatures', 'users', 'avatars'],
            'public_dirs' => ['docs'],
        ],
    ];

    /**
     * Compute accurate per-module table counts, database row sizes, real uploaded
     * file counts & sizes on disk, plus expected PDF/Excel export footprint.
     */
    public function computeModuleStats(): array
    {
        $diskMap = $this->scanDiskFootprint();
        $out = [];

        foreach (self::MODULE_CONFIG as $key => $meta) {
            $tableCount = 0;
            $rowCount = 0;
            $dbBytes = 0;

            foreach ($meta['tables'] as $table) {
                if (!Schema::hasTable($table)) {
                    continue;
                }
                $tableCount++;
                $cnt = DB::table($table)->count();
                $rowCount += $cnt;
                $dbBytes += $this->estimateTableBytes($table, $cnt);
            }

            $diskBytes = 0;
            $fileCount = 0;

            foreach ($meta['storage_prefixes'] as $prefix) {
                $entry = $diskMap['storage_public'][strtolower($prefix)] ?? null;
                if ($entry) {
                    $diskBytes += $entry['bytes'];
                    $fileCount += $entry['count'];
                }
            }
            foreach ($meta['public_dirs'] as $pubDir) {
                $entry = $diskMap['public_dirs'][$pubDir] ?? null;
                if ($entry) {
                    $diskBytes += $entry['bytes'];
                    $fileCount += $entry['count'];
                }
            }

            // Realistic allowance for dynamically generated PDFs & Excel exports per module record
            $docExportBytes = match ($key) {
                'billing_cheques' => (int) (
                    (Schema::hasTable('bills') ? DB::table('bills')->count() * 145000 : 0)
                    + (Schema::hasTable('cheques') ? DB::table('cheques')->count() * 12000 : 0)
                    + 65000
                ),
                'tenders_epads' => (int) (
                    (Schema::hasTable('tenders') ? DB::table('tenders')->count() * 85000 : 0)
                    + 45000
                ),
                'budget_finance' => (int) (
                    (Schema::hasTable('departments') ? DB::table('departments')->count() * 25000 : 0)
                    + (Schema::hasTable('expenses') ? DB::table('expenses')->count() * 45000 : 0)
                    + 55000
                ),
                'master_data' => (int) (
                    (Schema::hasTable('companies') ? DB::table('companies')->count() * 18000 : 0)
                    + 45000
                ),
                default => 0,
            };

            $totalBytes = max(4096, $dbBytes + $diskBytes + $docExportBytes);

            $out[$key] = [
                'key' => $key,
                'label' => $meta['label'],
                'table_count' => $tableCount,
                'record_count' => $rowCount,
                'file_count' => $fileCount,
                'db_bytes' => $dbBytes,
                'disk_bytes' => $diskBytes,
                'est_bytes' => $totalBytes,
                'db_size' => self::formatBytes($dbBytes),
                'disk_size' => self::formatBytes($diskBytes),
                'est_size' => self::formatBytes($totalBytes),
            ];
        }

        return $out;
    }

    /**
     * Add uploaded binary files under files/ strictly scoped to $selectedModules
     * so Safe Restore remains intact without leaking unselected modules' files.
     */
    public function addScopedFiles(ZipArchive $zip, array $selectedModules): int
    {
        $added = 0;
        $isAllModules = count(array_intersect(array_keys(self::MODULE_CONFIG), $selectedModules)) === count(self::MODULE_CONFIG);

        $allowedPrefixes = [];
        $allowedPublicDirs = [];
        foreach ($selectedModules as $modKey) {
            $cfg = self::MODULE_CONFIG[$modKey] ?? null;
            if (!$cfg) {
                continue;
            }
            $allowedPrefixes = array_merge($allowedPrefixes, $cfg['storage_prefixes']);
            $allowedPublicDirs = array_merge($allowedPublicDirs, $cfg['public_dirs']);
        }
        $allowedPrefixes = array_values(array_unique(array_map('strtolower', $allowedPrefixes)));

        $publicStorage = storage_path('app/public');
        if (is_dir($publicStorage)) {
            foreach (File::allFiles($publicStorage) as $file) {
                $rel = str_replace('\\', '/', $file->getRelativePathname());
                $topFolder = strtolower(explode('/', ltrim($rel, '/'))[0] ?? '');
                if (!$isAllModules && !in_array($topFolder, $allowedPrefixes, true)) {
                    continue;
                }
                if ($this->addBinaryFileFromDisk($zip, $file->getRealPath(), 'files/' . ltrim($rel, '/'))) {
                    $added++;
                }
            }
        }

        foreach (array_unique($allowedPublicDirs) as $pubDir) {
            $absDir = public_path($pubDir);
            if (!is_dir($absDir)) {
                continue;
            }
            foreach (File::allFiles($absDir) as $file) {
                $rel = str_replace('\\', '/', $file->getRelativePathname());
                if ($this->addBinaryFileFromDisk($zip, $file->getRealPath(), 'files_public/' . trim($pubDir, '/') . '/' . ltrim($rel, '/'))) {
                    $added++;
                }
            }
        }

        return $added;
    }

    /**
     * Populate human-friendly structured Documents/ folders (PDFs, .xlsx Excel workbooks,
     * and attachments) strictly for $selectedModules.
     */
    public function populateDocuments(ZipArchive $zip, array $selectedModules, bool $includeFiles): array
    {
        $pdfRenderer = new HeadlessPdfBatchRenderer();
        $xlsxAdded = 0;
        $attachmentsAdded = 0;

        try {
            if (in_array('billing_cheques', $selectedModules, true)) {
                [$x, $a] = $this->collectBillingCheques($zip, $pdfRenderer, $includeFiles);
                $xlsxAdded += $x;
                $attachmentsAdded += $a;
            }

            if (in_array('tenders_epads', $selectedModules, true)) {
                [$x, $a] = $this->collectTendersEpads($zip, $pdfRenderer, $includeFiles);
                $xlsxAdded += $x;
                $attachmentsAdded += $a;
            }

            if (in_array('budget_finance', $selectedModules, true)) {
                [$x, $a] = $this->collectBudgetFinance($zip, $pdfRenderer, $includeFiles);
                $xlsxAdded += $x;
                $attachmentsAdded += $a;
            }

            if (in_array('master_data', $selectedModules, true)) {
                [$x, $a] = $this->collectMasterData($zip, $pdfRenderer, $includeFiles);
                $xlsxAdded += $x;
                $attachmentsAdded += $a;
            }
        } catch (\Throwable $e) {
            // Keep partial Documents & database safety snapshot intact even if a secondary relation is malformed
        }

        $pdfAdded = $pdfRenderer->renderAllIntoZip($zip);

        return [
            'pdf_count' => $pdfAdded,
            'xlsx_count' => $xlsxAdded,
            'attachment_count' => $attachmentsAdded,
        ];
    }

    /**
     * Collect Bills, Sales Tax Invoices, Challans, WCCs, Quotations, Cheques,
     * Fuel Rates & Department Billing Ledgers as PDFs + .xlsx inside Documents/.
     *
     * @return array{int, int} [xlsxCount, attachmentCount]
     */
    private function collectBillingCheques(ZipArchive $zip, HeadlessPdfBatchRenderer $pdfRenderer, bool $includeFiles): array
    {
        $xlsxCount = 0;
        $attCount = 0;
        $resolver = app(CompanyTemplateResolver::class);
        $allCompanies = Company::selectable()->orderBy('id')->get();
        $bills = Bill::with(['department', 'company', 'vendor', 'tender', 'items'])->orderBy('id')->get();

        // Excel Register + Native Daily Billing XLS + PDF Summary
        $billHeaders = [
            'ID', 'Bill #', 'Invoice Date', 'Quarter', 'Cost Centre', 'Department',
            'Company / Vendor', 'Head of Account', 'Tax Mode', 'Tax Rate (%)',
            'Tax Amount (PKR)', 'Subtotal (PKR)', 'Total Payable (PKR)', 'Status',
        ];
        $billRows = [];
        foreach ($bills as $b) {
            $coName = $b->company?->company_name ?: ($b->vendor_name_display ?? 'Company');
            $amt = (float) ($b->net_amount ?: $b->gross_amount);
            $billRows[] = [
                $b->id,
                $b->bill_number,
                optional($b->invoice_date)->format('d-m-Y') ?: '-',
                $b->quarter ?: '-',
                $b->cost_center ?: ($b->department?->code ?? '-'),
                $b->department?->name ?? '-',
                $coName,
                trim(($b->head_code ? $b->head_code . ' - ' : '') . ($b->head_of_account ?? '')) ?: '-',
                strtoupper(str_replace('_', ' ', (string) ($b->tax_type ?: 'standard'))),
                (float) ($b->gst_rate ?? 0),
                (float) ($b->gst_amount ?? 0),
                (float) ($b->gross_amount ?? 0),
                $amt,
                ucfirst((string) ($b->status ?? 'pending')),
            ];
        }

        if ($this->addXlsxToZip($zip, 'Documents/Bills & Invoices/Bills_&_Invoices_Register.xlsx', fn () => XlsxExporter::generate($billHeaders, $billRows, 'Bills Register', [0]))) {
            $xlsxCount++;
        }

        try {
            $dailyXls = view('bills.export_excel', compact('bills'))->render();
            $zip->addFromString('Documents/Bills & Invoices/Daily_Billing_Report.xls', $dailyXls);
        } catch (\Throwable $e) {
            // Skip malformed template
        }

        $pdfRenderer->add(
            'Documents/Bills & Invoices/Daily_Billing_Summary.pdf',
            $this->renderReportTableHtml('Bills & Invoices — Complete Register Summary', 'Al-Madina Enterprises ERP Backup Export', $billHeaders, $billRows, true),
            ['landscape' => true]
        );

        // Department Billing Ledger Entries
        if (Schema::hasTable('department_billing_ledger_entries')) {
            $ledgerEntries = DepartmentBillingLedgerEntry::orderBy('id')->get();
            if ($ledgerEntries->isNotEmpty()) {
                $ledHeaders = ['ID', 'FY', 'Cost Centre', 'Department / Org', 'Head Code', 'Head Desc', 'Quarter', 'Description', 'Qty', 'Rate', 'Vendor', 'Tax Info'];
                $ledRows = $ledgerEntries->map(fn ($e) => [
                    $e->id, $e->financial_year, $e->cost_center, $e->organization ?: $e->short_name,
                    $e->head_of_account, $e->head_description, $e->quarter, $e->description,
                    (float) $e->quantity, (float) $e->rate, $e->vendor_name, $e->tax_info,
                ])->all();
                if ($this->addXlsxToZip($zip, 'Documents/Bills & Invoices/Department_Billing_Ledger.xlsx', fn () => XlsxExporter::generate($ledHeaders, $ledRows, 'Billing Ledger', [0, 8]))) {
                    $xlsxCount++;
                }
            }
        }

        // Fuel Rates Register
        if (Schema::hasTable('fuel_rates')) {
            $fuelRows = FuelRate::orderByDesc('rate_date')->get()->map(fn (FuelRate $r, int $i) => [
                $i + 1,
                $r->rate_date?->format('d-m-Y') ?: '-',
                $r->rate_date?->format('l') ?: '-',
                $r->premier_rate !== null ? (float) $r->premier_rate : '-',
                $r->diesel_rate !== null ? (float) $r->diesel_rate : '-',
                $r->cng_rate !== null ? (float) $r->cng_rate : '-',
                $r->is_holiday ? 'Holiday' : 'Working',
                $r->remarks ?: '-',
            ])->all();
            if ($this->addXlsxToZip($zip, 'Documents/Bills & Invoices/Fuel_Rates_Register.xlsx', fn () => XlsxExporter::generate(
                ['Sr. No.', 'Date', 'Day', 'Petrol (Rs.)', 'Diesel (Rs.)', 'CNG (Rs.)', 'Status', 'Remarks'],
                $fuelRows,
                'Daily Fuel Rates',
                [0]
            ))) {
                $xlsxCount++;
            }
        }

        // Per-Bill Official Documents (PDFs) + Quotations (PDFs) + Uploaded Attachments
        $quotRows = [];
        foreach ($bills as $b) {
            $coName = $b->company?->company_name ?: ($b->vendor_name_display ?? 'Company');
            $billSlug = $this->cleanSlug($b->bill_number . '_' . $coName, 'Bill_' . $b->id);
            $folder = 'Documents/Bills & Invoices/' . $billSlug;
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
                    $ctx = $this->buildBillDocumentContext($b, $comp, 0.0, $mType);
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

                    $isLandscape = ($mType === 'comparative_statement');
                    $docHtml = $this->wrapBillFragmentForPdf($frag, "{$docOpt['label']} - Bill {$b->bill_number}", $isLandscape);
                    $docSlug = $this->cleanSlug($b->bill_number . '_' . $docOpt['label'], $docKey);
                    $pdfRenderer->add("{$folder}/{$docSlug}.pdf", $docHtml, [
                        'landscape' => $isLandscape,
                        'margin_inches' => $isLandscape ? 0.25 : 0.0,
                    ]);
                } catch (\Throwable $e) {
                    // Continue other docs for this bill
                }
            }

            // Linked Quotation PDF under Documents/Quotations/
            try {
                $qCtx = $this->buildBillDocumentContext($b, $comp, 0.0, 'quotation');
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
                $qHtml = $this->wrapBillFragmentForPdf($qFrag, "Quotation - Bill {$b->bill_number}", false);
                $pdfRenderer->add('Documents/Quotations/' . $this->cleanSlug('Quotation_' . $b->bill_number . '_' . $coName, 'Quotation_' . $b->id) . '.pdf', $qHtml, [
                    'landscape' => false,
                    'margin_inches' => 0.0,
                ]);
                $quotRows[] = [$b->id, $b->bill_number, $coName, $b->department?->name ?? '-', (float) ($qCtx['grossTotal'] ?? 0), (float) ($qCtx['gstAmount'] ?? 0), (float) ($qCtx['grandTotal'] ?? 0)];
            } catch (\Throwable $e) {
                // Skip if template unavailable
            }

            // Uploaded attachment (uses Bill::attachment_path)
            if ($includeFiles && !empty($b->attachment_path)) {
                $attDisk = $this->resolveStorageOrPublicFile((string) $b->attachment_path);
                if ($attDisk && $this->addBinaryFileFromDisk($zip, $attDisk, "{$folder}/Attachments/" . basename($attDisk))) {
                    $attCount++;
                }
            }
        }

        if ($this->addXlsxToZip($zip, 'Documents/Quotations/Quotations_Summary.xlsx', fn () => XlsxExporter::generate(
            ['Bill ID', 'Ref / Bill #', 'Firm Name', 'Department', 'Subtotal (PKR)', 'Tax (PKR)', 'Quoted Total (PKR)'],
            $quotRows,
            'Quotations Summary',
            [0]
        ))) {
            $xlsxCount++;
        }

        // Cheques Excel Reports (Sheet-1 Dept Copy, Sheet-2 Office Record, Batches, Pending Bills) & Summary PDF
        $chequesDept = Cheque::with(['batch'])->where('sheet_type', 'department_copy')->orderBy('row_order')->orderBy('id')->get();
        if ($chequesDept->isEmpty()) {
            $chequesDept = Cheque::with(['batch'])->orderBy('id')->get();
        }
        $chequesOffice = Cheque::with(['batch'])->where('sheet_type', 'office_record')->orderBy('row_order')->orderBy('id')->get();

        $s1Rows = [];
        foreach ($chequesDept as $i => $c) {
            $s1Rows[] = [
                $i + 1,
                $c->company_name ?: '-',
                $c->token_number ?: '-',
                $c->document_number ?: '-',
                optional($c->cheque_date)->format('Y-m-d') ?: '',
                (float) ($c->cheque_amount ?? 0),
                (float) ($c->bill_amount ?? 0),
                (float) ($c->gst_amount ?? 0),
                (float) ($c->itax_5_5_amount ?? 0),
                (float) ($c->itax_15_amount ?? 0),
                (float) ($c->sst_amount ?? 0),
                (float) ($c->xyz_commission ?? 0),
                (float) ($c->total_deduction ?? 0),
                (float) ($c->amount_to_paid_department ?? 0),
            ];
        }

        $s2Rows = [];
        foreach ($chequesOffice as $i => $c) {
            $s2Rows[] = [
                $i + 1,
                $c->cost_center ?: ($c->batch?->cost_center ?: '-'),
                $c->department_name ?: ($c->batch?->department_name ?: '-'),
                $c->company_name ?: '-',
                $c->token_number ?: '-',
                $c->document_number ?: '-',
                optional($c->cheque_date)->format('Y-m-d') ?: '',
                (float) ($c->cheque_amount ?? 0),
                (float) ($c->bill_amount ?? 0),
                (float) ($c->sst_difference ?? 0),
                (float) ($c->vendor_gst_difference ?? 0),
                (float) ($c->other_commission ?? 0),
                (float) ($c->our_commission ?? 0),
                (float) ($c->ao_commission ?? 0),
                (float) ($c->vendor_profit ?? 0),
            ];
        }

        if ($this->addXlsxToZip($zip, 'Documents/Cheques/Cheque_Details_Combined_Sheet1_Sheet2.xlsx', fn () => ChequeSpreadsheetService::generateCombinedReportXlsx($s1Rows, $s2Rows))) {
            $xlsxCount++;
        }

        $batches = ChequeBatch::orderByDesc('entry_date')->orderByDesc('id')->get();
        $batchRows = $batches->map(fn (ChequeBatch $bt) => [
            $bt->id, $bt->batch_no, $bt->cost_center ?: '-', $bt->department_name ?: '-',
            optional($bt->entry_date)->format('Y-m-d') ?: '-', (float) ($bt->online_fee_per_cheque ?? 0),
            (float) ($bt->previous_os_amount ?? 0), (float) ($bt->cash_advance_amount ?? 0),
            (float) ($bt->paid_amount ?? 0), ucfirst((string) ($bt->status ?: 'saved')), $bt->remarks ?: '-',
        ])->all();

        if ($this->addXlsxToZip($zip, 'Documents/Cheques/Cheque_Batches_Register.xlsx', fn () => XlsxExporter::generate(
            ['ID', 'Batch #', 'Cost Centre', 'Department', 'Entry Date', 'Online Fee', 'Prev O/S', 'Cash Advance', 'Paid Amount', 'Status', 'Remarks'],
            $batchRows,
            'Cheque Batches',
            [0]
        ))) {
            $xlsxCount++;
        }

        $pendingBills = ChequeReconciliationService::getPendingBills();
        $pendingRows = [];
        foreach ($pendingBills as $idx => $pb) {
            $pendingRows[] = [
                $idx + 1,
                $pb['bill_number'],
                $pb['cost_center'],
                $pb['department_name'],
                $pb['company_name'],
                strtoupper(str_replace('_', ' ', (string) $pb['tax_type'])) . ($pb['gst_rate'] > 0 ? " ({$pb['gst_rate']}%)" : ''),
                $pb['invoice_date'],
                (float) $pb['bill_amount'],
                'Pending Cheque',
            ];
        }
        if ($this->addXlsxToZip($zip, 'Documents/Cheques/Pending_Bills_Reconciliation.xlsx', fn () => ChequeSpreadsheetService::generateSingleSheetXlsx('Pending Bills Report', ChequeSpreadsheetService::PENDING_BILLS_HEADERS, $pendingRows))) {
            $xlsxCount++;
        }

        $pdfRenderer->add(
            'Documents/Cheques/Cheque_Details_Sheet1_Summary.pdf',
            $this->renderReportTableHtml('Cheques & AGPR Details Report (Sheet-1)', 'Al-Madina Enterprises ERP Backup Export', ChequeSpreadsheetService::HEADERS, $s1Rows, true),
            ['landscape' => true]
        );
        $pdfRenderer->add(
            'Documents/Cheques/Pending_Bills_Reconciliation.pdf',
            $this->renderReportTableHtml('Pending Bills Reconciliation Report', 'Bills Awaiting Cheque Clearing', ChequeSpreadsheetService::PENDING_BILLS_HEADERS, $pendingRows, true),
            ['landscape' => true]
        );

        return [$xlsxCount, $attCount];
    }

    /**
     * Collect Tenders (Award Docs + Summary), e-PADS Summary + Attachments, and To-Do List.
     *
     * @return array{int, int} [xlsxCount, attachmentCount]
     */
    private function collectTendersEpads(ZipArchive $zip, HeadlessPdfBatchRenderer $pdfRenderer, bool $includeFiles): array
    {
        $xlsxCount = 0;
        $attCount = 0;

        // Tenders Official Excel & PDF Summary
        $tenders = Tender::with(['department', 'company'])->orderBy('id')->get();
        $tHeaders = ['ID', 'Tender #', 'Title', 'Department', 'Company / Vendor', 'Status', 'Contract / Bid Amount (PKR)', 'Published Date', 'Deadline'];
        $tRows = $tenders->map(fn (Tender $t) => [
            $t->id,
            $t->effective_tender_no ?: '-',
            $t->title ?: '-',
            $t->department?->name ?? '-',
            $t->company?->company_name ?? '-',
            ucfirst((string) ($t->status ?: 'draft')),
            (float) ($t->contract_amount ?: $t->bid_amount ?: $t->estimated_value ?? 0),
            optional($t->published_date)->format('d-m-Y') ?: '-',
            optional($t->submission_deadline)->format('d-m-Y') ?: '-',
        ])->all();

        if ($this->addXlsxToZip($zip, 'Documents/Tenders/Tenders_Official_Report.xlsx', fn () => XlsxExporter::generate($tHeaders, $tRows, 'Tender Report', [0]))) {
            $xlsxCount++;
        }

        $pdfRenderer->add(
            'Documents/Tenders/Tenders_Official_Report.pdf',
            $this->renderReportTableHtml('Tender Management — Complete Register', 'Al-Madina Enterprises ERP Backup Export', $tHeaders, $tRows, true),
            ['landscape' => true]
        );

        $tenderFileFields = [
            'document_path',
            'tender_fee_receipt_file',
            'bid_security_file',
            'performance_security_file',
            'letter_of_intent_file',
            'award_letter_file',
            'contract_file',
        ];

        foreach ($tenders as $t) {
            $tSlug = $this->cleanSlug(($t->effective_tender_no ?: 'Tender_' . $t->id) . '_' . substr((string) $t->title, 0, 32), 'Tender_' . $t->id);
            $tFolder = "Documents/Tenders/{$tSlug}";

            // Official Award / LOI / Performance Security / Contract Print PDFs for awarded/LOI tenders
            if (in_array(strtolower((string) $t->status), ['awarded', 'completed', 'in_progress'], true) || !empty($t->award_letter_no) || !empty($t->loi_number)) {
                foreach (['loi' => 'Letter_of_Intent', 'performance-security' => 'Performance_Security', 'award-letter' => 'Award_Letter', 'contract' => 'Contract_Agreement'] as $tab => $docName) {
                    try {
                        $awardHtml = view('tenders.award_document_print', ['tender' => $t, 'tab' => $tab])->render();
                        $pdfRenderer->add("{$tFolder}/{$docName}.pdf", $awardHtml, ['landscape' => false, 'margin_inches' => 0.15]);
                    } catch (\Throwable $e) {
                        // Skip individual view error
                    }
                }
            }

            if ($includeFiles) {
                foreach ($tenderFileFields as $field) {
                    $relPath = $t->{$field} ?? null;
                    if (!empty($relPath)) {
                        $disk = $this->resolveStorageOrPublicFile((string) $relPath);
                        if ($disk && $this->addBinaryFileFromDisk($zip, $disk, "{$tFolder}/Attachments/" . basename($disk))) {
                            $attCount++;
                        }
                    }
                }
            }
        }

        // e-PADS Official Summary Excel, Native Print PDF, & Uploaded Attachments
        if (Schema::hasTable('tenders')) {
            $epads = Epad::with(['department', 'company', 'attachments'])->orderBy('id')->get();
            $epadHeaders = ['Sr. No.', 'e-PADS Ref / Bid ID', 'Vendor / Firm', 'Tender Title', 'Department', 'Procurement Type', 'Submission Date', 'Bid Security / EM', 'Quoted Amount', 'Status'];
            $epadRows = $epads->map(fn (Epad $ep, int $idx) => [
                $idx + 1,
                $ep->epad_id ?: ($ep->effective_tender_no ?: '-'),
                $ep->company?->company_name ?? '-',
                $ep->title ?: '-',
                $ep->department?->name ?? '-',
                $ep->procurement_type ?: '-',
                optional($ep->submission_deadline)->format('d-m-Y') ?: '-',
                (float) ($ep->bid_security_amount ?? 0),
                (float) ($ep->bid_amount ?? 0),
                ucfirst((string) ($ep->epad_status ?: $ep->status ?: 'active')),
            ])->all();

            if ($this->addXlsxToZip($zip, 'Documents/e-PADS/ePADS_Summary_Report.xlsx', fn () => XlsxExporter::generate($epadHeaders, $epadRows, 'e-PADS Records', [0]))) {
                $xlsxCount++;
            }

            try {
                $epadHtml = view('epads.export-print', [
                    'records' => $epads,
                    'printedBy' => 'System Backup',
                    'printedAt' => Carbon::now('Asia/Karachi')->format('d M Y, h:i A'),
                    'autoPrint' => false,
                ])->render();
                $pdfRenderer->add('Documents/e-PADS/ePADS_Summary_Report.pdf', $epadHtml, ['landscape' => true]);
            } catch (\Throwable $e) {
                $pdfRenderer->add(
                    'Documents/e-PADS/ePADS_Summary_Report.pdf',
                    $this->renderReportTableHtml('e-PADS Procurement Records Summary', 'Al-Madina Enterprises ERP Backup Export', $epadHeaders, $epadRows, true),
                    ['landscape' => true]
                );
            }

            if ($includeFiles) {
                foreach ($epads as $ep) {
                    $epSlug = $this->cleanSlug($ep->epad_id ?: ('EPAD_' . $ep->id), 'EPAD_' . $ep->id);
                    foreach ($ep->attachments as $att) {
                        $disk = $this->resolveStorageOrPublicFile((string) $att->path);
                        if ($disk && $this->addBinaryFileFromDisk($zip, $disk, "Documents/e-PADS/Attachments/{$epSlug}/" . ($att->file_name ?: basename($disk)))) {
                            $attCount++;
                        }
                    }
                }
            }
        }

        // To-Do Tasks Register (Excel + PDF)
        if (Schema::hasTable('todos')) {
            $todos = Todo::orderBy('id')->get();
            $todoHeaders = ['ID', 'Title', 'Description', 'Category', 'Priority', 'Status', 'Due Date'];
            $todoRows = $todos->map(fn (Todo $td) => [
                $td->id, $td->title ?: '-', $td->description ?: '-', $td->category ?: '-',
                ucfirst((string) ($td->priority ?: 'normal')),
                ucfirst((string) ($td->status ?: ($td->is_completed ? 'completed' : 'pending'))),
                optional($td->due_date)->format('d-m-Y') ?: '-',
            ])->all();

            if ($this->addXlsxToZip($zip, 'Documents/To-Do List/ToDo_Tasks_Register.xlsx', fn () => XlsxExporter::generate($todoHeaders, $todoRows, 'To-Do List', [0]))) {
                $xlsxCount++;
            }
            $pdfRenderer->add(
                'Documents/To-Do List/ToDo_Tasks_Summary.pdf',
                $this->renderReportTableHtml('To-Do Tasks & Reminders Register', 'Al-Madina Enterprises ERP Backup Export', $todoHeaders, $todoRows, true),
                ['landscape' => true]
            );
        }

        return [$xlsxCount, $attCount];
    }

    /**
     * Collect Departments & Budgets, Expenses & Cash Flow (Vouchers + Receipts),
     * Bank Accounts, Advance Payments (Ledgers + Register), and TSP Sales/Purchases.
     *
     * @return array{int, int} [xlsxCount, attachmentCount]
     */
    private function collectBudgetFinance(ZipArchive $zip, HeadlessPdfBatchRenderer $pdfRenderer, bool $includeFiles): array
    {
        $xlsxCount = 0;
        $attCount = 0;
        $company = Company::where('is_default', true)->first() ?: Company::first();

        // Departments & Budgets
        $depts = Department::with('budgetHeads')->orderBy('id')->get();
        $deptHeaders = ['ID', 'Cost Centre', 'Department Name', 'City / Location', 'Original Budget (PKR)', 'Released Budget (PKR)', 'Status'];
        $deptRows = $depts->map(fn (Department $d) => [
            $d->id,
            $d->code ?: '-',
            $d->name,
            $d->city ?: '-',
            (float) ($d->budget_allocated ?? 0),
            (float) $d->totalReleasedBudget(),
            ucfirst((string) ($d->status ?: 'active')),
        ])->all();

        if ($this->addXlsxToZip($zip, 'Documents/Departments & Budgets/Departments_Overview.xlsx', fn () => XlsxExporter::generate($deptHeaders, $deptRows, 'Departments', [0]))) {
            $xlsxCount++;
        }
        $pdfRenderer->add(
            'Documents/Departments & Budgets/Departments_Budgets_Summary.pdf',
            $this->renderReportTableHtml('Departments & Budgets — Complete Summary', 'Al-Madina Enterprises ERP Backup Export', $deptHeaders, $deptRows, true),
            ['landscape' => true]
        );

        $bhHeaders = ['ID', 'Cost Centre', 'Department', 'Year', 'Quarter', 'Account Head', 'Description', 'Original Budget', 'Released Budget', 'Expenditure'];
        $bhRows = [];
        foreach (DepartmentBudgetHead::with('department')->orderBy('id')->get() as $bh) {
            $bhRows[] = [
                $bh->id,
                $bh->department?->code ?: '-',
                $bh->department?->name ?: '-',
                $bh->year ?: '-',
                $bh->quarter ?: '-',
                $bh->head_code ?: '-',
                $bh->head_name ?: '-',
                (float) ($bh->original_budget ?? 0),
                (float) ($bh->released_budget ?? 0),
                (float) ($bh->expenditure ?? 0),
            ];
        }
        if ($this->addXlsxToZip($zip, 'Documents/Departments & Budgets/Department_Budget_Heads.xlsx', fn () => XlsxExporter::generate($bhHeaders, $bhRows, 'Budget Heads', [0]))) {
            $xlsxCount++;
        }

        // Expenses & Cash Flow Tracker
        $exps = Expense::with(['department', 'user', 'approver', 'frozenByUser'])->orderBy('id')->get();
        $expHeaders = ['ID', 'Voucher #', 'Category', 'Title / Payee', 'Cost Centre', 'Department', 'Amount (PKR)', 'Paid (PKR)', 'Date', 'Source', 'Status'];
        $expRows = $exps->map(fn (Expense $e) => [
            $e->id,
            $e->voucher_no ?: '-',
            ucwords(str_replace('_', ' ', (string) ($e->module_category ?: 'general'))),
            $e->title . ($e->payee_name ? " ({$e->payee_name})" : ''),
            $e->cost_centre ?: ($e->department?->code ?? '-'),
            $e->department?->name ?? '-',
            (float) ($e->amount ?? 0),
            (float) ($e->paid_amount ?? $e->amount ?? 0),
            optional($e->expense_date)->format('d-m-Y') ?: optional($e->created_at)->format('d-m-Y'),
            $e->payment_source ?: ($e->payment_method ?: '-'),
            ucfirst((string) ($e->status ?: 'recorded')),
        ])->all();

        if ($this->addXlsxToZip($zip, 'Documents/Expenses & Cash Flow/Expenses_Register.xlsx', fn () => XlsxExporter::generate($expHeaders, $expRows, 'Expenses Register', [0]))) {
            $xlsxCount++;
        }

        // Cash Flow Ledger Export (Styled XLSX + PDF)
        $cfEntries = ExpenseCashFlow::with('department')->orderBy('entry_date')->orderBy('id')->get();
        $running = 0.0;
        $totalCredit = 0.0;
        $totalDebit = 0.0;
        $cfStyledRows = [];
        $cfPdfRows = [];
        foreach ($cfEntries as $cf) {
            $cr = (float) ($cf->credit_amount ?? 0);
            $dr = (float) ($cf->debit_amount ?? 0);
            $totalCredit += $cr;
            $totalDebit += $dr;
            $running += ($cr - $dr);
            $dateStr = $cf->entry_date ? Carbon::parse($cf->entry_date)->format('d-M-Y') : '-';
            $cfStyledRows[] = [
                'date_fmt' => $dateStr,
                'source_label' => ucwords(str_replace('_', ' ', (string) ($cf->entry_type ?: ($cf->payment_source ?: 'Cash Flow')))),
                'reference' => $cf->reference_no ?: ($cf->cost_centre ?: '-'),
                'particulars' => $cf->description ?: ($cf->department?->name ?: '-'),
                'credit' => $cr,
                'debit' => $dr,
                'balance' => $running,
            ];
            $cfPdfRows[] = [$dateStr, $cf->cost_centre ?: '-', $cf->reference_no ?: '-', $cf->description ?: '-', number_format($cr, 2), number_format($dr, 2), number_format($running, 2)];
        }
        if ($this->addXlsxToZip($zip, 'Documents/Expenses & Cash Flow/Cash_Flow_Tracker_Report.xlsx', fn () => CashFlowXlsxExporter::generate([
            'companyName' => $company?->company_name ?: 'Al-Madina Enterprises',
            'rows' => $cfStyledRows,
            'totalCredit' => $totalCredit,
            'totalDebit' => $totalDebit,
            'currentBalance' => $running,
        ], false))) {
            $xlsxCount++;
        }
        $pdfRenderer->add(
            'Documents/Expenses & Cash Flow/Cash_Flow_Tracker_Report.pdf',
            $this->renderReportTableHtml('Expenditure & Cash Flow Tracker', 'Complete Credit, Debit & Running Balance Report', ['Date', 'Cost Centre', 'Reference #', 'Description / Particulars', 'Credit (PKR)', 'Debit (PKR)', 'Running Balance (PKR)'], $cfPdfRows, true),
            ['landscape' => true]
        );

        // Per-Expense Payment Vouchers (PDF) + Uploaded Receipts
        $categoryLabels = [
            'home_expenses' => ['label' => 'Home Expenses', 'color' => '#4f46e5'],
            'office_expenses' => ['label' => 'Office Expenses', 'color' => '#1f62d6'],
            'department_daily_expenses' => ['label' => 'Department Daily Expenses', 'color' => '#0d9488'],
            'credit_card_payments' => ['label' => 'Credit Card Payments', 'color' => '#d97706'],
            'utilities' => ['label' => 'Utility Bills', 'color' => '#0284c7'],
        ];
        foreach ($exps as $exp) {
            $cat = $exp->module_category ?: 'office_expenses';
            $meta = $categoryLabels[$cat] ?? ['label' => ucwords(str_replace('_', ' ', $cat)), 'color' => '#1f62d6'];
            $vNo = $this->cleanSlug($exp->voucher_no ?: ('Voucher_' . $exp->id), 'Voucher_' . $exp->id);
            try {
                $vHtml = view('expenses_module.voucher_print', [
                    'category' => $cat,
                    'meta' => $meta,
                    'expense' => $exp,
                    'company' => $company,
                    'attachmentInfo' => ['exists' => !empty($exp->receipt_file), 'name' => $exp->receipt_file ? basename((string) $exp->receipt_file) : null, 'url' => null, 'is_image' => false],
                ])->render();
                $pdfRenderer->add("Documents/Expenses & Cash Flow/Vouchers/{$vNo}.pdf", $vHtml, ['landscape' => false, 'margin_inches' => 0.15]);
            } catch (\Throwable $e) {
                // Skip malformed voucher template
            }

            if ($includeFiles && !empty($exp->receipt_file)) {
                $recDisk = $this->resolveStorageOrPublicFile((string) $exp->receipt_file);
                if ($recDisk && $this->addBinaryFileFromDisk($zip, $recDisk, "Documents/Expenses & Cash Flow/Receipts/{$vNo}_" . basename($recDisk))) {
                    $attCount++;
                }
            }
        }

        // Bank Accounts & Transactions
        $banks = BankAccount::orderBy('id')->get();
        $bankRows = $banks->map(fn (BankAccount $ba, int $i) => [
            $i + 1, $ba->account_type === 'petty_cash' ? 'Vault (Cash)' : 'Bank Account',
            $ba->account_title, $ba->bank_name, $ba->account_number ?: '-',
            (float) ($ba->opening_balance ?? 0), (float) ($ba->current_balance ?? 0), ucfirst((string) ($ba->status ?: 'active')),
        ])->all();
        if ($this->addXlsxToZip($zip, 'Documents/Bank Accounts/Bank_Accounts_Register.xlsx', fn () => XlsxExporter::generate(
            ['Sr. No.', 'Type', 'Title', 'Bank Name / Location', 'Account #', 'Opening Balance', 'Current Balance', 'Status'],
            $bankRows,
            'Accounts & Vaults',
            [0]
        ))) {
            $xlsxCount++;
        }

        $bankTxRows = BankTransaction::with('bankAccount')->orderBy('id')->get()->map(fn (BankTransaction $tx) => [
            $tx->id, $tx->transaction_no, $tx->bankAccount?->account_title ?: '-',
            ucfirst((string) $tx->type), $tx->category ?: '-', (float) ($tx->amount ?? 0),
            (float) ($tx->balance_after ?? 0), optional($tx->transaction_date)->format('d-m-Y') ?: '-',
            $tx->reference_no ?: '-', $tx->description ?: '-',
        ])->all();
        if ($this->addXlsxToZip($zip, 'Documents/Bank Accounts/Bank_Transactions_Ledger.xlsx', fn () => XlsxExporter::generate(
            ['ID', 'Transaction #', 'Account', 'Type', 'Category', 'Amount (PKR)', 'Balance After (PKR)', 'Date', 'Ref #', 'Description'],
            $bankTxRows,
            'Bank Transactions',
            [0]
        ))) {
            $xlsxCount++;
        }

        // Advance Payments Register & Per-Customer Ledger Statements (.xlsx & .pdf)
        $advTx = AdvanceTransaction::with(['department', 'company'])->orderBy('id')->get();
        $advHeaders = ['ID', 'Advance #', 'Date', 'Cost Centre', 'Department', 'Company', 'Type', 'Debit (PKR)', 'Credit (PKR)', 'Mode', 'Reference #', 'Remarks'];
        $advRows = $advTx->map(fn (AdvanceTransaction $at) => [
            $at->id, $at->advance_no ?: '-', optional($at->transaction_date)->format('d-m-Y') ?: '-',
            $at->cost_centre ?: ($at->department?->code ?: '-'),
            $at->department?->name ?? '-', $at->company?->company_name ?? '-',
            $at->transaction_type ?: '-', (float) ($at->debit_amount ?? 0), (float) ($at->credit_amount ?? 0),
            $at->payment_mode ?: '-', $at->reference_no ?: '-', $at->remarks ?: ($at->description ?: '-'),
        ])->all();
        if ($this->addXlsxToZip($zip, 'Documents/Advance Payments/Advance_Payments_Register.xlsx', fn () => XlsxExporter::generate($advHeaders, $advRows, 'Advance Register', [0]))) {
            $xlsxCount++;
        }

        $advDeptIds = $advTx->pluck('department_id')->filter()->unique()->values();
        foreach ($advDeptIds as $deptId) {
            $dept = $depts->firstWhere('id', (int) $deptId);
            if (!$dept) {
                continue;
            }
            $custProfile = AdvanceTransaction::customerProfile($dept);
            $custLedger = AdvanceTransaction::buildCustomerLedger($dept->id);
            $cSlug = $this->cleanSlug(($dept->code ?: $dept->id) . '_' . $dept->name, 'Dept_' . $dept->id);
            $coName = $company?->company_name ?: 'Al-Madina Enterprises';

            if ($this->addXlsxToZip($zip, "Documents/Advance Payments/Ledger_{$cSlug}.xlsx", fn () => AdvanceLedgerXlsxExporter::generate($coName, $custProfile, $custLedger))) {
                $xlsxCount++;
            }
            try {
                $ledHtml = view('advance_payments.ledger_print', [
                    'selectedCustomer' => $dept,
                    'customerProfile' => $custProfile,
                    'ledger' => $custLedger,
                    'businessCompany' => $company,
                    'businessName' => $coName,
                    'businessAddress' => $company?->address ?: '',
                    'companyStamp' => null,
                ])->render();
                $pdfRenderer->add("Documents/Advance Payments/Ledger_{$cSlug}.pdf", $ledHtml, ['landscape' => false, 'margin_inches' => 0.15]);
            } catch (\Throwable $e) {
                // Skip if template fails
            }
        }

        // Tender Sales & Purchase (TSP)
        if (Schema::hasTable('tsp_purchases') && Schema::hasTable('tsp_sales')) {
            $tspRows = [];
            foreach (TspPurchase::with(['vendor', 'tender'])->orderBy('id')->get() as $p) {
                $tspRows[] = ['Purchase', $p->vendor_invoice_no ?: $p->purchase_no, $p->vendor?->name ?? '-', $p->tender?->effective_tender_no ?? '-', optional($p->purchase_date)->format('d-m-Y') ?: '-', (float) ($p->total_amount ?? 0)];
            }
            foreach (TspSale::with(['tender'])->orderBy('id')->get() as $s) {
                $tspRows[] = ['Sale', $s->sales_no, '-', $s->tender?->effective_tender_no ?? '-', optional($s->sales_date)->format('d-m-Y') ?: '-', (float) ($s->total_amount ?? 0)];
            }
            if ($this->addXlsxToZip($zip, 'Documents/Tender Sales & Purchase/TSP_Purchases_And_Sales.xlsx', fn () => XlsxExporter::generate(['Type', 'Ref #', 'Party', 'Tender #', 'Date', 'Total Amount (PKR)'], $tspRows, 'TSP Report'))) {
                $xlsxCount++;
            }
        }

        return [$xlsxCount, $attCount];
    }

    /**
     * Collect Companies Register & PDF Cards, Official Company Profile PDF,
     * Products Catalog, Users Directory, and uploaded Company Profile/Letterhead assets.
     *
     * @return array{int, int} [xlsxCount, attachmentCount]
     */
    private function collectMasterData(ZipArchive $zip, HeadlessPdfBatchRenderer $pdfRenderer, bool $includeFiles): array
    {
        $xlsxCount = 0;
        $attCount = 0;
        $allCompanies = Company::selectable()->orderBy('id')->get();
        $coHeaders = ['ID', 'Company Name', 'NTN', 'GST / STRN', 'SST / SRB', 'AGPR Vendor #', 'AG Sindh Vendor #', 'Contact #', 'Email', 'Address', 'Status'];
        $coRows = $allCompanies->map(fn (Company $c) => [
            $c->id, $c->company_name, $c->ntn ?: '-', $c->gst ?: '-', $c->sst ?: '-',
            $c->vendor_no ?: '-', $c->vendor_ag_sindh ?: '-', $c->contact_number ?: '-',
            $c->email ?: '-', $c->address ?: '-', ucfirst((string) ($c->status ?: 'active')),
        ])->all();

        if ($this->addXlsxToZip($zip, 'Documents/Master Data & Firm Profiles/Configured_Companies_Register.xlsx', fn () => XlsxExporter::generate($coHeaders, $coRows, 'Companies Profiles', [0]))) {
            $xlsxCount++;
        }

        try {
            $cardsHtml = view('companies.pdf_cards', ['companies' => $allCompanies])->render();
            $pdfRenderer->add('Documents/Master Data & Firm Profiles/Configured_Companies_Cards.pdf', $cardsHtml, ['landscape' => true]);
        } catch (\Throwable $e) {
            $pdfRenderer->add(
                'Documents/Master Data & Firm Profiles/Configured_Companies_Cards.pdf',
                $this->renderReportTableHtml('Configured Companies Directory', 'Al-Madina Enterprises ERP Backup Export', $coHeaders, $coRows, true),
                ['landscape' => true]
            );
        }

        // Copy Official Company Profile PDF (prioritize latest uploaded Company Profile PDF)
        if ($includeFiles) {
            $profilePdf = \App\Http\Controllers\CompanyProfileController::resolveProfilePdfFile()['path'] ?? null;
            if ($profilePdf && is_file($profilePdf)) {
                if ($this->addBinaryFileFromDisk($zip, $profilePdf, 'Documents/Master Data & Firm Profiles/Al-Madina_Enterprises_Official_Profile.pdf')) {
                    $attCount++;
                }
            }
        }

        // Products Catalog
        $products = Product::orderBy('id')->get();
        $prodHeaders = ['ID', 'Item Code', 'Head of Account', 'Head Description', 'Product Description', 'Qty', 'Rate (PKR)', 'Unit'];
        $prodRows = $products->map(fn (Product $p) => [
            $p->id, $p->item_code ?: '-', $p->head_of_account ?: '-', $p->head_description ?: '-',
            $p->description ?: '-', (float) ($p->quantity ?? 1), (float) ($p->default_price ?? 0), $p->unit ?: 'Nos',
        ])->all();
        if ($this->addXlsxToZip($zip, 'Documents/Master Data & Firm Profiles/Products_Catalog.xlsx', fn () => XlsxExporter::generate($prodHeaders, $prodRows, 'Product Catalog', [0, 5]))) {
            $xlsxCount++;
        }

        // Users & Roles Directory
        $users = User::orderBy('id')->get();
        $userHeaders = ['ID', 'Name', 'Email', 'Role', 'Company / Vendor Name', 'Phone', 'Status'];
        $userRows = $users->map(fn (User $u) => [
            $u->id, $u->name, $u->email, ucfirst((string) ($u->role ?: 'user')),
            $u->company_name ?: '-', $u->phone ?: '-', ucfirst((string) ($u->status ?: 'active')),
        ])->all();
        if ($this->addXlsxToZip($zip, 'Documents/Master Data & Firm Profiles/Users_Directory.xlsx', fn () => XlsxExporter::generate($userHeaders, $userRows, 'Users Directory', [0]))) {
            $xlsxCount++;
        }

        return [$xlsxCount, $attCount];
    }

    /**
     * Build the exact document render context for a Bill & Company using
     * CompanyTemplateResolver (mirrors BillController::prepareDocumentContext).
     */
    private function buildBillDocumentContext(Bill $bill, ?Company $company, float $markupPercent, string $documentType): array
    {
        $resolver = app(CompanyTemplateResolver::class);
        $resolution = $resolver->resolveForDocument($company, $bill, $documentType);
        $factor = 1 + ($markupPercent / 100);
        $isSameCompanyAsBill = !$company || !$bill->company_id || ((int) $company->id === (int) $bill->company_id);

        $vendorName = $company?->company_name ?: ($bill->vendor ? ($bill->vendor->company_name ?: $bill->vendor->name) : 'M/S. AL-MADINA ENTERPRISES');
        $vendorAddress = $company?->address ?: '';
        $vendorPhone = $company?->contact_number ?: ($bill->vendor?->phone ?: '-');
        $vendorEmail = $company?->email ?: '';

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

    /**
     * Wrap a rendered invoice/document fragment in full A4 print HTML with official CSS.
     */
    private function wrapBillFragmentForPdf(string $fragment, string $title, bool $isLandscape = false): string
    {
        $pageRule = $isLandscape ? '@page { size: A4 landscape; margin: 6mm; }' : '@page { size: A4 portrait; margin: 0; }';
        $css = view('bills.partials.company_original_templates_css')->render();
        $safeTitle = e($title);

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{$safeTitle}</title>
    <style>
        {$pageRule}
        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; background: #ffffff; color: #111827; }
        {$css}
    </style>
</head>
<body>{$fragment}</body>
</html>
HTML;
    }

    /**
     * Build a clean, readable A4 summary table HTML page for PDF batch conversion.
     */
    private function renderReportTableHtml(string $title, string $subtitle, array $headers, array $rows, bool $landscape = true): string
    {
        $pageSize = $landscape ? 'A4 landscape' : 'A4 portrait';
        $safeTitle = e($title);
        $safeSub = e($subtitle);
        $generated = Carbon::now('Asia/Karachi')->format('d M Y, h:i A') . ' (PKT)';

        $thHtml = '';
        foreach ($headers as $h) {
            $thHtml .= '<th>' . e((string) $h) . '</th>';
        }

        $tbHtml = '';
        if (empty($rows)) {
            $colspan = max(1, count($headers));
            $tbHtml = "<tr><td colspan=\"{$colspan}\" style=\"text-align:center;color:#64748b;padding:18px;\">No records available in this section at backup time.</td></tr>";
        } else {
            foreach ($rows as $row) {
                $tbHtml .= '<tr>';
                foreach ($row as $cell) {
                    $val = is_float($cell) ? number_format($cell, 2) : (string) $cell;
                    $isNum = is_int($cell) || is_float($cell);
                    $cls = $isNum ? ' class="num"' : '';
                    $tbHtml .= "<td{$cls}>" . e($val) . '</td>';
                }
                $tbHtml .= '</tr>';
            }
        }

        $count = count($rows);

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{$safeTitle}</title>
    <style>
        @page { size: {$pageSize}; margin: 10mm; }
        * { box-sizing: border-box; font-family: 'Inter', Arial, Helvetica, sans-serif; }
        body { margin: 0; padding: 0; color: #0f172a; font-size: 10.5px; background: #fff; }
        .hdr { display: flex; justify-content: space-between; align-items: flex-end; border-bottom: 2px solid #0052B4; padding-bottom: 8px; margin-bottom: 12px; }
        .hdr h1 { margin: 0; font-size: 16px; color: #003A9B; font-weight: 800; }
        .hdr .sub { font-size: 10px; color: #475569; margin-top: 2px; }
        .meta { text-align: right; font-size: 9.5px; color: #334155; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #E3F2FD; color: #0f172a; font-weight: 700; padding: 6px 5px; border: 1px solid #93C5FD; text-align: left; font-size: 9.5px; }
        td { padding: 5px; border: 1px solid #CBD5E1; vertical-align: top; word-break: break-word; }
        tr:nth-child(even) td { background: #F8FAFC; }
        td.num { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
    </style>
</head>
<body>
    <div class="hdr">
        <div>
            <h1>{$safeTitle}</h1>
            <div class="sub">{$safeSub}</div>
        </div>
        <div class="meta">
            <div><strong>Exported:</strong> {$generated}</div>
            <div><strong>Total Records:</strong> {$count}</div>
        </div>
    </div>
    <table>
        <thead><tr>{$thHtml}</tr></thead>
        <tbody>{$tbHtml}</tbody>
    </table>
</body>
</html>
HTML;
    }

    /**
     * Safely generate an XLSX temp file, embed it immediately via addFromString(),
     * and delete the temp file so ZipArchive::close() never sees missing temp paths.
     */
    private function addXlsxToZip(ZipArchive $zip, string $zipPath, callable $producer): bool
    {
        $tmpPath = null;
        try {
            $tmpPath = $producer();
            if (is_string($tmpPath) && is_file($tmpPath) && filesize($tmpPath) > 0) {
                $contents = @file_get_contents($tmpPath);
                if ($contents !== false && $contents !== '') {
                    $zip->addFromString($zipPath, $contents);
                    return true;
                }
            }
        } catch (\Throwable $e) {
            return false;
        } finally {
            if (is_string($tmpPath) && is_file($tmpPath)) {
                @unlink($tmpPath);
            }
        }
        return false;
    }

    /**
     * Add an existing disk file to $zip using addFromString() to avoid lazy-open temp locks.
     */
    private function addBinaryFileFromDisk(ZipArchive $zip, string $diskPath, string $zipPath): bool
    {
        if (!is_file($diskPath) || !is_readable($diskPath)) {
            return false;
        }
        // Stream larger files via addFile (disk file persists until after zip->close), small/medium safely validated
        $size = (int) @filesize($diskPath);
        if ($size > 0 && $size <= 4194304) {
            $data = @file_get_contents($diskPath);
            if ($data !== false) {
                return $zip->addFromString($zipPath, $data);
            }
        }
        return $zip->addFile($diskPath, $zipPath);
    }

    private function resolveStorageOrPublicFile(string $rawPath): ?string
    {
        $clean = ltrim(str_replace('\\', '/', trim($rawPath)), '/');
        if ($clean === '' || str_contains($clean, '..')) {
            return null;
        }
        $candidates = [
            storage_path('app/public/' . $clean),
            public_path($clean),
            public_path('storage/' . $clean),
        ];
        foreach ($candidates as $path) {
            if (is_file($path) && is_readable($path)) {
                return $path;
            }
        }
        return null;
    }

    private function scanDiskFootprint(): array
    {
        $storagePublic = [];
        $base = storage_path('app/public');
        if (is_dir($base)) {
            foreach (File::directories($base) as $dirPath) {
                $folder = strtolower(basename($dirPath));
                $bytes = 0;
                $count = 0;
                foreach (File::allFiles($dirPath) as $f) {
                    $bytes += (int) $f->getSize();
                    $count++;
                }
                $storagePublic[$folder] = ['bytes' => $bytes, 'count' => $count];
            }
        }

        $publicDirs = [];
        foreach (['uploads/expenses_receipts', 'docs'] as $rel) {
            $abs = public_path($rel);
            $bytes = 0;
            $count = 0;
            if (is_dir($abs)) {
                foreach (File::allFiles($abs) as $f) {
                    $bytes += (int) $f->getSize();
                    $count++;
                }
            }
            $publicDirs[$rel] = ['bytes' => $bytes, 'count' => $count];
        }

        return [
            'storage_public' => $storagePublic,
            'public_dirs' => $publicDirs,
        ];
    }

    private function estimateTableBytes(string $table, int $count): int
    {
        if ($count <= 0) {
            return 0;
        }
        if ($count <= 500) {
            $sample = DB::table($table)->get();
            return strlen((string) json_encode($sample));
        }
        $sample = DB::table($table)->limit(50)->get();
        $avgPerRow = max(128, (int) ceil(strlen((string) json_encode($sample)) / max(1, $sample->count())));
        return $avgPerRow * $count;
    }

    private function cleanSlug(?string $value, string $fallback = 'Item'): string
    {
        $cleaned = preg_replace('/[^A-Za-z0-9_\-.]+/', '_', trim((string) $value));
        $cleaned = trim((string) $cleaned, '._-');
        return $cleaned !== '' ? substr($cleaned, 0, 80) : $fallback;
    }

    public static function formatBytes(int $bytes): string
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
