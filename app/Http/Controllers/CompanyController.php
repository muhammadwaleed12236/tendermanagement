<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\BillItem;
use App\Models\Company;
use App\Models\CompanyDocumentDesign;
use App\Models\Department;
use App\Services\CompanyTemplateResolver;
use App\Services\DocumentDesignOverrideService;
use App\Services\ErpThemeService;
use App\Services\XlsxExporter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class CompanyController extends Controller
{
    /**
     * Display listing of configured companies / suppliers
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', 'all');

        $query = Company::query()->orderByDesc('is_default')->orderBy('id', 'asc');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                  ->orWhere('vendor_no', 'like', "%{$search}%")
                  ->orWhere('vendor_ag_sindh', 'like', "%{$search}%")
                  ->orWhere('ntn', 'like', "%{$search}%")
                  ->orWhere('gst', 'like', "%{$search}%")
                  ->orWhere('sst', 'like', "%{$search}%")
                  ->orWhere('cnic', 'like', "%{$search}%")
                  ->orWhere('ddo_code', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if (in_array($status, ['active', 'inactive'], true)) {
            $query->where('status', $status);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'companies' => Company::where('status', 'active')->orderBy('company_name')->get(),
            ]);
        }

        $companies = $query->paginate(9)->withQueryString();
        $totalCount = Company::count();
        $activeCount = Company::whereRaw("LOWER(COALESCE(status, 'active')) = 'active'")->count();
        $activeTrackingPct = $totalCount > 0 ? (int) round(($activeCount / $totalCount) * 100) : 0;
        $thisMonthCount = Company::where('created_at', '>=', now()->startOfMonth())->count();
        $templateOptions = Company::templateOptions();
        $bodyStyleOptions = Company::bodyStyleOptions();

        return view('companies.index', compact(
            'companies',
            'search',
            'status',
            'totalCount',
            'activeCount',
            'activeTrackingPct',
            'thisMonthCount',
            'templateOptions',
            'bodyStyleOptions'
        ));
    }

    /**
     * Download Excel report containing all configured bidding companies
     */
    public function exportReport()
    {
        $companies = Company::query()
            ->orderByDesc('is_default')
            ->orderBy('id', 'asc')
            ->get();

        $headers = [
            'Company Name',
            'Status',
            'Contact No',
            'Email',
            'NTN',
            'GST Number',
            'SST Number',
            'Vendor AGPR',
            'Vendor AG Sindh',
            'Office / Business Address',
            'Account Title',
            'Bank Name',
            'Bank Branch Code',
            'Account No.',
            'IBAN',
            'CNIC Number',
            'DDO Code',
        ];

        $rows = [];
        foreach ($companies as $comp) {
            $statusLabel = $comp->is_default
                ? 'Primary Default'
                : (strtolower((string) ($comp->status ?? 'active')) === 'inactive' ? 'Inactive' : 'Active');

            $rows[] = [
                (string) ($comp->company_name ?: '-'),
                $statusLabel,
                (string) ($comp->contact_number ?: '-'),
                (string) ($comp->email ?: '-'),
                (string) ($comp->ntn ?: '-'),
                (string) ($comp->gst ?: '-'),
                (string) ($comp->sst ?: '-'),
                (string) ($comp->vendor_no ?: '-'),
                (string) ($comp->vendor_ag_sindh ?: '-'),
                (string) ($comp->address ?: '-'),
                (string) ($comp->account_title ?: '-'),
                (string) ($comp->bank_name ?: '-'),
                (string) ($comp->bank_branch_code ?: '-'),
                (string) ($comp->account_no ?: '-'),
                (string) ($comp->iban ?: '-'),
                (string) ($comp->cnic ?: '-'),
                (string) ($comp->ddo_code ?: '-'),
            ];
        }

        $tmpFile = XlsxExporter::generate($headers, $rows, 'Configured Companies');
        $filename = 'configured-companies-report-' . now()->format('Y-m-d-His') . '.xlsx';

        return response()->download($tmpFile, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Generate and download a visual PDF containing the Configured Companies cards.
     */
    public function exportPdf(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', 'all');

        $query = Company::query()->orderByDesc('is_default')->orderBy('id', 'asc');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                  ->orWhere('vendor_no', 'like', "%{$search}%")
                  ->orWhere('vendor_ag_sindh', 'like', "%{$search}%")
                  ->orWhere('ntn', 'like', "%{$search}%")
                  ->orWhere('gst', 'like', "%{$search}%")
                  ->orWhere('sst', 'like', "%{$search}%")
                  ->orWhere('cnic', 'like', "%{$search}%")
                  ->orWhere('ddo_code', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if (in_array($status, ['active', 'inactive'], true)) {
            $query->where('status', $status);
        }

        $companies = $query->get();
        $html = view('companies.pdf_cards', compact('companies'))->render();

        $browserPath = null;
        foreach ([
            'C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe',
            'C:\Program Files\Microsoft\Edge\Application\msedge.exe',
            'C:\Program Files\Google\Chrome\Application\chrome.exe',
            'C:\Program Files (x86)\Google\Chrome\Application\chrome.exe',
        ] as $candidate) {
            if (is_file($candidate)) {
                $browserPath = $candidate;
                break;
            }
        }

        if ($browserPath) {
            $uid = uniqid('cmp_pdf_', true);
            $htmlFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . $uid . '.html';
            $pdfFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . $uid . '.pdf';
            $profileDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . $uid . '_prof';

            file_put_contents($htmlFile, $html);

            $fileUri = 'file:///' . str_replace('\\', '/', $htmlFile);
            $process = new Process([
                $browserPath,
                '--headless=new',
                '--disable-gpu',
                '--no-sandbox',
                '--allow-file-access-from-files',
                '--no-pdf-header-footer',
                '--user-data-dir=' . $profileDir,
                '--print-to-pdf=' . $pdfFile,
                $fileUri,
            ]);
            $process->setTimeout(45);
            $process->run();

            @unlink($htmlFile);
            if (is_dir($profileDir)) {
                File::deleteDirectory($profileDir);
            }

            if (is_file($pdfFile) && filesize($pdfFile) > 0) {
                $downloadName = 'configured-companies-' . now()->format('Y-m-d-His') . '.pdf';
                return response()->download($pdfFile, $downloadName, [
                    'Content-Type' => 'application/pdf',
                ])->deleteFileAfterSend(true);
            }

            @unlink($pdfFile);
        }

        return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8']);
    }

    /**
     * Store a newly created company
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'vendor_no' => 'nullable|string|max:100',
            'vendor_ag_sindh' => 'nullable|string|max:100',
            'ntn' => 'nullable|string|max:100',
            'gst' => 'nullable|string|max:100',
            'sst' => 'nullable|string|max:100',
            'invoice_template' => 'nullable|string|max:50',
            'body_style' => 'nullable|string|in:' . implode(',', array_keys(Company::bodyStyleOptions())),
            'total_layout' => 'nullable|string|in:' . implode(',', array_keys(Company::totalLayoutOptions())),
            'show_unit_column' => 'nullable|boolean',
            'show_sr_column' => 'nullable|boolean',
            'address' => 'nullable|string|max:1000',
            'contact_number' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'account_title' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'bank_branch_code' => 'nullable|string|max:100',
            'account_no' => 'nullable|string|max:100',
            'iban' => 'nullable|string|max:100',
            'cnic' => 'nullable|string|max:100',
            'ddo_code' => 'nullable|string|max:100',
            'is_default' => 'nullable|boolean',
        ]);

        $isDefault = $request->boolean('is_default');
        if ($isDefault) {
            Company::where('is_default', true)->update(['is_default' => false]);
        } elseif (Company::count() === 0) {
            $isDefault = true;
        }

        $company = Company::create([
            'company_name' => trim($validated['company_name']),
            'vendor_no' => $validated['vendor_no'] ?? null,
            'vendor_ag_sindh' => $validated['vendor_ag_sindh'] ?? null,
            'ntn' => $validated['ntn'] ?? null,
            'gst' => $validated['gst'] ?? null,
            'sst' => $validated['sst'] ?? null,
            'invoice_template' => $validated['invoice_template'] ?? 'navy_wave',
            'body_style' => $validated['body_style'] ?? 'corporate_navy',
            'total_layout' => $validated['total_layout'] ?? 'auto',
            'show_unit_column' => $request->boolean('show_unit_column', true),
            'show_sr_column' => $request->boolean('show_sr_column', true),
            'address' => $validated['address'] ?? null,
            'contact_number' => $validated['contact_number'] ?? null,
            'email' => $validated['email'] ?? null,
            'account_title' => $validated['account_title'] ?? null,
            'bank_name' => $validated['bank_name'] ?? null,
            'bank_branch_code' => $validated['bank_branch_code'] ?? null,
            'account_no' => $validated['account_no'] ?? null,
            'iban' => $validated['iban'] ?? null,
            'cnic' => $validated['cnic'] ?? null,
            'ddo_code' => $validated['ddo_code'] ?? null,
            'status' => 'active',
            'is_default' => $isDefault,
            'created_by' => Auth::id(),
        ]);

        \App\Models\ActivityLog::record(
            action: 'created',
            module: 'Companies',
            description: "Registered company [{$company->company_name}] (NTN: {$company->ntn}, Vendor #: {$company->vendor_no}).",
            subject: $company,
            properties: ['company_name' => $company->company_name, 'ntn' => $company->ntn]
        );

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Company '{$company->company_name}' registered successfully!",
                'company' => $company,
            ]);
        }

        return redirect()->route('companies.index')->with('success', "Company '{$company->company_name}' created successfully!");
    }

    /**
     * Update an existing company
     */
    public function update(Request $request, Company $company)
    {
        $user = Auth::user();
        if ($user && $user->isThirdOrHigherAdmin()) {
            return back()->with('error', "Access Denied: Editing bidding companies is locked for 3rd/subsequent Administrators.");
        }
        if ($user && $user->isSecondAdmin()) {
            $adminPassword = (string) $request->input('admin_password', '');
            if ($adminPassword === '' || !Hash::check($adminPassword, (string) $user->password)) {
                return back()->with('error', "Invalid or missing password. Please enter your own 2nd Admin password to update '{$company->company_name}'.");
            }
        } elseif ($company->isOfficialFixedCompany()) {
            if (!$user || !$user->isAdmin()) {
                return back()->with('error', "Access Denied: Only Administrators can modify company '{$company->company_name}'.");
            }
            $primaryAdmin = \App\Models\User::primaryAdmin() ?: $user;
            $adminPassword = (string) $request->input('admin_password', '');
            if ($adminPassword === '' || !$primaryAdmin || !Hash::check($adminPassword, (string) $primaryAdmin->password)) {
                return back()->with('error', "Invalid or missing Main System Admin password. '{$company->company_name}' changes were not saved.");
            }
        }

        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'vendor_no' => 'nullable|string|max:100',
            'vendor_ag_sindh' => 'nullable|string|max:100',
            'ntn' => 'nullable|string|max:100',
            'gst' => 'nullable|string|max:100',
            'sst' => 'nullable|string|max:100',
            'invoice_template' => 'nullable|string|max:50',
            'body_style' => 'nullable|string|in:' . implode(',', array_keys(Company::bodyStyleOptions())),
            'total_layout' => 'nullable|string|in:' . implode(',', array_keys(Company::totalLayoutOptions())),
            'show_unit_column' => 'nullable|boolean',
            'show_sr_column' => 'nullable|boolean',
            'address' => 'nullable|string|max:1000',
            'contact_number' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'account_title' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'bank_branch_code' => 'nullable|string|max:100',
            'account_no' => 'nullable|string|max:100',
            'iban' => 'nullable|string|max:100',
            'cnic' => 'nullable|string|max:100',
            'ddo_code' => 'nullable|string|max:100',
            'is_default' => 'nullable|boolean',
            'status' => 'nullable|in:active,inactive',
        ]);

        $isDefault = $request->boolean('is_default');
        if ($isDefault && !$company->is_default) {
            Company::where('is_default', true)->update(['is_default' => false]);
        }

        $company->update([
            'company_name' => trim($validated['company_name']),
            'vendor_no' => $validated['vendor_no'] ?? null,
            'vendor_ag_sindh' => $validated['vendor_ag_sindh'] ?? null,
            'ntn' => $validated['ntn'] ?? null,
            'gst' => $validated['gst'] ?? null,
            'sst' => $validated['sst'] ?? null,
            'invoice_template' => $validated['invoice_template'] ?? ($company->invoice_template ?: 'navy_wave'),
            'body_style' => $validated['body_style'] ?? ($company->body_style ?: 'corporate_navy'),
            'total_layout' => $validated['total_layout'] ?? ($company->total_layout ?: 'auto'),
            'show_unit_column' => $request->has('show_unit_column') ? $request->boolean('show_unit_column') : $company->show_unit_column,
            'show_sr_column' => $request->has('show_sr_column') ? $request->boolean('show_sr_column') : $company->show_sr_column,
            'address' => $validated['address'] ?? null,
            'contact_number' => $validated['contact_number'] ?? null,
            'email' => $validated['email'] ?? null,
            'account_title' => $validated['account_title'] ?? null,
            'bank_name' => $validated['bank_name'] ?? null,
            'bank_branch_code' => $validated['bank_branch_code'] ?? null,
            'account_no' => $validated['account_no'] ?? null,
            'iban' => $validated['iban'] ?? null,
            'cnic' => $validated['cnic'] ?? null,
            'ddo_code' => $validated['ddo_code'] ?? null,
            'status' => $validated['status'] ?? $company->status,
            'is_default' => $isDefault,
        ]);

        \App\Models\ActivityLog::record(
            action: 'updated',
            module: 'Companies',
            description: "Updated company details for [{$company->company_name}].",
            subject: $company
        );

        return redirect()->route('companies.index')->with('success', "Company '{$company->company_name}' updated successfully!");
    }

    /**
     * Set a company as the default company
     */
    public function setDefault(Company $company)
    {
        Company::where('is_default', true)->update(['is_default' => false]);
        $company->update(['is_default' => true]);

        \App\Models\ActivityLog::record(
            action: 'updated',
            module: 'Companies',
            description: "Set [{$company->company_name}] as the primary default company.",
            subject: $company
        );

        return back()->with('success', "'{$company->company_name}' is now set as the primary default company!");
    }

    /**
     * Delete a company
     */
    public function destroy(Request $request, Company $company)
    {
        $user = Auth::user();
        if ($user && $user->isSecondaryAdmin()) {
            return back()->with('error', "Access Denied: Only the Primary System Administrator can delete bidding companies.");
        }
        if ($company->isOfficialFixedCompany()) {
            if (!$user || !$user->isAdmin()) {
                return back()->with('error', "Access Denied: Only Administrators can delete official fixed company '{$company->company_name}'.");
            }
            $primaryAdmin = \App\Models\User::primaryAdmin() ?: $user;
            $adminPassword = (string) $request->input('admin_password', '');
            if ($adminPassword === '' || !$primaryAdmin || !Hash::check($adminPassword, (string) $primaryAdmin->password)) {
                return back()->with('error', "Invalid or missing Main System Admin password. '{$company->company_name}' was not deleted.");
            }
        }

        $name = $company->company_name;
        $company->delete();

        \App\Models\ActivityLog::record(
            action: 'deleted',
            module: 'Companies',
            description: "Deleted company [{$name}].",
            properties: ['company_name' => $name]
        );

        return redirect()->route('companies.index')->with('success', "Company '{$name}' deleted successfully!");
    }

    /**
     * Verify current Admin password via AJAX before editing/deleting an official fixed company.
     */
    public function verifyAdminPassword(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            return response()->json([
                'valid' => false,
                'message' => 'Only Administrators can unlock protected companies.',
            ], 403);
        }

        if ($user->isThirdOrHigherAdmin()) {
            return response()->json([
                'valid' => false,
                'message' => 'Access Denied: Editing and deleting companies are locked for 3rd/subsequent Administrators.',
            ], 403);
        }

        $mode = (string) $request->input('mode', 'edit');
        $password = (string) $request->input('password', '');

        if ($user->isSecondAdmin()) {
            if ($mode === 'delete') {
                return response()->json([
                    'valid' => false,
                    'message' => 'Access Denied: Only the Primary System Administrator can delete bidding companies.',
                ], 403);
            }
            if ($password === '' || !Hash::check($password, (string) $user->password)) {
                return response()->json([
                    'valid' => false,
                    'message' => 'Incorrect password. Please enter your own 2nd Admin login password.',
                ], 422);
            }

            return response()->json(['valid' => true]);
        }

        $primaryAdmin = \App\Models\User::primaryAdmin() ?: $user;
        if ($password === '' || !$primaryAdmin || !Hash::check($password, (string) $primaryAdmin->password)) {
            return response()->json([
                'valid' => false,
                'message' => 'Incorrect Main System Admin password. Please try again.',
            ], 422);
        }

        return response()->json(['valid' => true]);
    }

    /**
     * Direct single-company PDF print preview (View button on Company card).
     */
    public function pdfPreview(Company $company)
    {
        $resolver = app(\App\Services\CompanyTemplateResolver::class);
        $companyKey = $resolver->resolveCompanyKey($company);
        $lhMeta = $companyKey ? (\App\Services\CompanyTemplateResolver::OFFICIAL_LETTERHEADS[$companyKey] ?? null) : null;
        $stampMeta = $companyKey ? (\App\Services\CompanyTemplateResolver::OFFICIAL_STAMPS[$companyKey] ?? null) : null;

        return view('companies.pdf_preview', compact('company', 'companyKey', 'lhMeta', 'stampMeta'));
    }

    /**
     * Continuous Scroll Invoice Designs Showcase & Company Assignment Gallery
     */
    public function invoiceGallery(Request $request)
    {
        $companies = Company::where('status', 'active')->orderBy('company_name')->get();
        $templateOptions = Company::templateOptions();

        // Group companies by their currently assigned invoice template
        $assignedCompanies = Company::all()->groupBy('invoice_template');

        // Fetch the latest bill for realistic live invoice preview
        $bill = \App\Models\Bill::with('items')->latest()->first();

        if ($bill) {
            $vendorName = $bill->vendor_name ?: 'M/S. COMZON';
            $vendorAddress = $bill->company?->address ?: 'Office # 1/2 Block-6, PECHS Nursery, Karachi';
            $vendorPhone = $bill->company?->contact_number ?: '+92 331 2449892';
            $vendorEmail = $bill->company?->email ?: 'info@comzon.com.pk';
            $vendorNtn = $bill->company?->ntn ?: ($bill->vendor_ntn ?: '3437101-0');
            $vendorStrn = $bill->company?->gst ?: ($bill->vendor_strn ?: '3277876289057');
            $vendorSst = $bill->company?->sst ?: ($bill->vendor_sst ?: 'S3437101-0');
            $vendorNo = $bill->company?->vendor_no ?: 'AGPR/TR-9821';

            $customerName = $bill->customer_name ?: 'The Directorate of Transit Trade Karachi';
            $customerAddress = $bill->customer_address ?: 'Custom House, Karachi';
            $customerDept = $bill->department ?: 'Transit Trade & Commerce';

            $items = [];
            $grossTotal = 0;
            foreach ($bill->items as $item) {
                $qty = (float) ($item->quantity ?: 1);
                $basePrice = (float) $item->unit_price;
                $unitPrice = $basePrice;
                $total = round($qty * $unitPrice, 2);
                $grossTotal += $total;

                $items[] = [
                    'name' => $item->item_name,
                    'qty' => $qty,
                    'unit' => $item->unit ?: 'Nos',
                    'base_price' => $basePrice,
                    'unit_price' => $unitPrice,
                    'total_price' => $total,
                ];
            }

            if (empty($items)) {
                $items = [
                    ['name' => 'Computer Paper Legal Size, 80 Gsm', 'qty' => 10, 'unit' => 'Ream', 'unit_price' => 1850, 'total_price' => 18500],
                    ['name' => 'Computer Paper A4 Size, 80 Gsm', 'qty' => 30, 'unit' => 'Ream', 'unit_price' => 1450, 'total_price' => 43500],
                    ['name' => 'HP LaserJet Printer Toner 151A Original', 'qty' => 1, 'unit' => 'Nos', 'unit_price' => 24000, 'total_price' => 24000],
                    ['name' => 'HP LaserJet Printer Toner 17A Original', 'qty' => 1, 'unit' => 'Nos', 'unit_price' => 23800, 'total_price' => 23800],
                ];
                $grossTotal = 110000;
            }

            $gstRate = (float) ($bill->gst_rate > 0 ? $bill->gst_rate : 18.00);
            $gstAmount = round($grossTotal * ($gstRate / 100), 2);
            $taxDeduction = (float) ($bill->tax_deduction ?? 0);
            $grandTotal = max(0, $grossTotal + $gstAmount - $taxDeduction);
        } else {
            $bill = (object)[
                'id' => 1,
                'bill_number' => 'INV-2026-0045',
                'invoice_date' => now(),
                'notes' => 'Official government supply tender order fulfillment',
            ];
            $vendorName = 'M/S. COMZON';
            $vendorAddress = 'Office # 1/2 Block-6, PECHS Nursery, Karachi';
            $vendorPhone = '+92 331 2449892';
            $vendorEmail = 'info@comzon.com.pk';
            $vendorNtn = '3437101-0';
            $vendorStrn = '3277876289057';
            $vendorSst = 'S3437101-0';
            $vendorNo = 'AGPR/TR-9821';
            $customerName = 'The Directorate of Transit Trade Karachi';
            $customerAddress = 'Custom House, Karachi';
            $customerDept = 'Transit Trade & Commerce';
            $items = [
                ['name' => 'Computer Paper Legal Size, 80 Gsm', 'qty' => 10, 'unit' => 'Ream', 'unit_price' => 1850, 'total_price' => 18500],
                ['name' => 'Computer Paper A4 Size, 80 Gsm', 'qty' => 30, 'unit' => 'Ream', 'unit_price' => 1450, 'total_price' => 43500],
                ['name' => 'HP LaserJet Printer Toner 151A Original', 'qty' => 1, 'unit' => 'Nos', 'unit_price' => 24000, 'total_price' => 24000],
                ['name' => 'HP LaserJet Printer Toner 17A Original', 'qty' => 1, 'unit' => 'Nos', 'unit_price' => 23800, 'total_price' => 23800],
            ];
            $grossTotal = 110000;
            $gstRate = 18.00;
            $gstAmount = 19800;
            $taxDeduction = 0;
            $grandTotal = 129800;
        }

        return view('companies.invoice_gallery', compact(
            'companies', 'templateOptions', 'assignedCompanies', 'bill',
            'vendorName', 'vendorAddress', 'vendorPhone', 'vendorEmail', 'vendorNtn', 'vendorStrn', 'vendorSst', 'vendorNo',
            'customerName', 'customerAddress', 'customerDept',
            'items', 'grossTotal', 'gstRate', 'gstAmount', 'taxDeduction', 'grandTotal'
        ));
    }

    /**
     * Assign a specific invoice template to a company
     */
    public function assignTemplate(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'invoice_template' => 'required|string|in:' . implode(',', array_keys(Company::templateOptions())),
        ]);

        $company = Company::findOrFail($validated['company_id']);
        $company->update([
            'invoice_template' => $validated['invoice_template']
        ]);

        $tplOptions = Company::templateOptions();
        $tplName = $tplOptions[$validated['invoice_template']]['name'] ?? $validated['invoice_template'];

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Pattern '{$tplName}' successfully assigned to {$company->company_name}!",
                'company_id' => $company->id,
                'company_name' => $company->company_name,
                'template' => $validated['invoice_template'],
                'template_name' => $tplName,
            ]);
        }

        return back()->with('success', "Invoice Pattern '{$tplName}' successfully assigned to {$company->company_name}!");
    }

    /**
     * Overview index of all companies and their letterhead setup
     */
    public function allLetterheads(Request $request)
    {
        $companies = Company::orderByDesc('is_default')->orderBy('id', 'asc')->get();
        $totalCount = $companies->count();
        $customCount = $companies->filter(fn($c) => $c->hasCustomLetterhead())->count();

        $sampleBill = \App\Models\Bill::with(['items', 'department'])->latest()->first();
        $sampleSetup = $this->buildTemplatePreviewContext($sampleBill);
        $resolver = app(\App\Services\CompanyTemplateResolver::class);

        $companyPreviews = [];
        foreach ($companies as $comp) {
            $companyPreviews[$comp->id] = $resolver->resolveForDocument($comp, $sampleSetup['bill'], 'invoice');
        }

        return view('companies.letterheads_index', compact(
            'companies',
            'totalCount',
            'customCount',
            'companyPreviews',
            'sampleSetup'
        ));
    }

    /**
     * Build shared preview bill, items, and tax figures from the latest real bill or a fallback.
     */
    private function buildTemplatePreviewContext(?\App\Models\Bill $bill = null): array
    {
        $previewItems = [];
        $previewGross = 0.0;
        if ($bill && $bill->items->count() > 0) {
            foreach ($bill->items as $item) {
                $qty = (float) ($item->quantity ?: 1);
                $rate = (float) $item->unit_price;
                $tot = round($qty * $rate, 2);
                $previewGross += $tot;
                $previewItems[] = [
                    'name' => $item->item_name,
                    'qty' => $qty,
                    'unit' => $item->unit ?: 'Nos',
                    'unit_price' => $rate,
                    'rate' => $rate,
                    'total_price' => $tot,
                    'total' => $tot,
                ];
            }
        }

        if (empty($previewItems)) {
            $previewItems = [
                ['name' => 'Computer Paper Legal Size, 80 Gsm', 'qty' => 10, 'unit' => 'Ream', 'unit_price' => 1850.00, 'rate' => 1850.00, 'total_price' => 18500.00, 'total' => 18500.00],
                ['name' => 'HP LaserJet Printer Toner 151A Original', 'qty' => 2, 'unit' => 'Nos', 'unit_price' => 24000.00, 'rate' => 24000.00, 'total_price' => 48000.00, 'total' => 48000.00],
                ['name' => 'Heavy Duty Office Executive Mesh Chair', 'qty' => 1, 'unit' => 'Nos', 'unit_price' => 24500.00, 'rate' => 24500.00, 'total_price' => 24500.00, 'total' => 24500.00],
            ];
            $previewGross = 91000.00;
        }

        if (!$bill) {
            $bill = new \App\Models\Bill([
                'bill_number' => 'INV-2026-0045',
                'invoice_date' => now(),
                'tax_type' => 'gst_18',
                'gst_rate' => 18.00,
                'gross_amount' => $previewGross,
                'gst_amount' => round($previewGross * 0.18, 2),
                'net_amount' => round($previewGross * 1.18, 2),
                'notes' => 'Official supply tender order fulfillment',
            ]);
            $bill->id = 0;
        }

        $gstRate = (float) ($bill->gst_rate > 0 ? $bill->gst_rate : 18.00);
        $previewGst = round($previewGross * ($gstRate / 100), 2);
        $previewGrandTotal = $previewGross + $previewGst;

        return [
            'bill' => $bill,
            'items' => $previewItems,
            'grossTotal' => $previewGross,
            'gstRate' => $gstRate,
            'gstAmount' => $previewGst,
            'grandTotal' => $previewGrandTotal,
            'customerName' => $bill->customer_name ?: ($bill->department?->cost_center_description ?: ($bill->department?->name ?: 'The Directorate of Transit Trade Karachi')),
            'customerAddress' => $bill->customer_address ?: ($bill->department?->city ?: 'Custom House, Karachi'),
            'customerDept' => $bill->department?->name ?: 'Transit Trade & Commerce',
            'taxDeduction' => (float) ($bill->tax_deduction ?? 0),
        ];
    }

    /**
     * Dedicated Letterhead & Inner Body Designer / Manager for a specific company
     */
    public function letterhead(Request $request, Company $company)
    {
        $allCompanies = Company::orderBy('company_name')->get();
        $bill = \App\Models\Bill::with(['items', 'department'])->latest()->first();
        $bodyStyleOptions = Company::bodyStyleOptions();
        $totalLayoutOptions = Company::totalLayoutOptions();

        $sampleSetup = $this->buildTemplatePreviewContext($bill);
        $previewItems = $sampleSetup['items'];
        $previewGross = $sampleSetup['grossTotal'];
        $gstRate = $sampleSetup['gstRate'];
        $previewGst = $sampleSetup['gstAmount'];
        $previewGrandTotal = $sampleSetup['grandTotal'];

        $resolver = app(\App\Services\CompanyTemplateResolver::class);
        $resolution = $resolver->resolveForDocument($company, $sampleSetup['bill'], 'quotation');

        return view('companies.letterhead', compact(
            'company',
            'allCompanies',
            'bill',
            'bodyStyleOptions',
            'totalLayoutOptions',
            'previewItems',
            'previewGross',
            'gstRate',
            'previewGst',
            'previewGrandTotal',
            'sampleSetup',
            'resolution'
        ));
    }

    /**
     * Save uploaded letterhead files, dimensions, margins and inner body defaults
     */
    public function updateLetterhead(Request $request, Company $company)
    {
        $validated = $request->validate([
            'letterhead_type' => 'required|in:system_default,header_footer,full_page',
            'body_style' => 'nullable|string|in:' . implode(',', array_keys(Company::bodyStyleOptions())),
            'total_layout' => 'nullable|string|in:' . implode(',', array_keys(Company::totalLayoutOptions())),
            'show_unit_column' => 'nullable|boolean',
            'show_sr_column' => 'nullable|boolean',
            'header_image_file' => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:5120',
            'footer_image_file' => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:5120',
            'full_letterhead_image_file' => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:10240',
            'header_height' => 'nullable|integer|min:30|max:500',
            'footer_height' => 'nullable|integer|min:20|max:400',
            'body_top_margin' => 'nullable|integer|min:20|max:500',
            'body_bottom_margin' => 'nullable|integer|min:20|max:400',
            'body_side_margin' => 'nullable|integer|min:10|max:150',
            'show_on_print' => 'nullable|boolean',
            'default_subject' => 'nullable|string|max:500',
            'default_terms' => 'nullable|string|max:5000',
            'signatory_title' => 'nullable|string|max:255',
        ]);

        $data = [
            'letterhead_type' => $validated['letterhead_type'],
            'body_style' => $validated['body_style'] ?? ($company->body_style ?: 'corporate_navy'),
            'total_layout' => $validated['total_layout'] ?? ($company->total_layout ?: 'auto'),
            'show_unit_column' => $request->boolean('show_unit_column', false),
            'show_sr_column' => $request->boolean('show_sr_column', false),
            'header_height' => $validated['header_height'] ?? 140,
            'footer_height' => $validated['footer_height'] ?? 80,
            'body_top_margin' => $validated['body_top_margin'] ?? 250,
            'body_bottom_margin' => $validated['body_bottom_margin'] ?? 90,
            'body_side_margin' => $validated['body_side_margin'] ?? 10,
            'show_on_print' => $request->boolean('show_on_print', false),
            'default_subject' => $validated['default_subject'] ?? null,
            'default_terms' => $validated['default_terms'] ?? null,
            'signatory_title' => $validated['signatory_title'] ?? null,
        ];

        // Store Header image
        if ($request->hasFile('header_image_file')) {
            if ($company->header_image && Storage::disk('public')->exists($company->header_image)) {
                Storage::disk('public')->delete($company->header_image);
            }
            $data['header_image'] = $request->file('header_image_file')->store('letterheads', 'public');
            if (($data['letterhead_type'] ?? 'system_default') === 'system_default') {
                $data['letterhead_type'] = 'header_footer';
            }
        }

        // Store Footer image
        if ($request->hasFile('footer_image_file')) {
            if ($company->footer_image && Storage::disk('public')->exists($company->footer_image)) {
                Storage::disk('public')->delete($company->footer_image);
            }
            $data['footer_image'] = $request->file('footer_image_file')->store('letterheads', 'public');
            if (($data['letterhead_type'] ?? 'system_default') === 'system_default') {
                $data['letterhead_type'] = 'header_footer';
            }
        }

        // Store Full Page background image
        if ($request->hasFile('full_letterhead_image_file')) {
            if ($company->full_letterhead_image && Storage::disk('public')->exists($company->full_letterhead_image)) {
                Storage::disk('public')->delete($company->full_letterhead_image);
            }
            $data['full_letterhead_image'] = $request->file('full_letterhead_image_file')->store('letterheads', 'public');
            if (($data['letterhead_type'] ?? 'system_default') === 'system_default') {
                $data['letterhead_type'] = 'full_page';
            }
        }

        $company->update($data);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Letterhead settings for {$company->company_name} saved successfully!",
                'company' => $company->fresh(),
                'header_image_url' => $company->header_image_url,
                'footer_image_url' => $company->footer_image_url,
                'full_letterhead_image_url' => $company->full_letterhead_image_url,
            ]);
        }

        return redirect()->route('companies.letterhead', $company)->with('success', "Letterhead & inner body settings for {$company->company_name} saved successfully!");
    }

    /**
     * Remove an uploaded letterhead image (header, footer, or full page)
     */
    public function removeLetterheadImage(Request $request, Company $company)
    {
        $type = $request->input('image_type'); // header, footer, full_page
        if ($type === 'header' && $company->header_image) {
            Storage::disk('public')->delete($company->header_image);
            $company->update(['header_image' => null]);
        } elseif ($type === 'footer' && $company->footer_image) {
            Storage::disk('public')->delete($company->footer_image);
            $company->update(['footer_image' => null]);
        } elseif ($type === 'full_page' && $company->full_letterhead_image) {
            Storage::disk('public')->delete($company->full_letterhead_image);
            $company->update(['full_letterhead_image' => null]);
        }

        return back()->with('success', "Letterhead image removed successfully.");
    }

    /**
     * Full-screen interactive per-company, per-document Letterhead & Body Designer (sidebar hidden).
     */
    public function letterheadDesigner(Request $request, Company $company)
    {
        $allCompanies = Company::selectable()
            ->orderByDesc('is_default')
            ->orderBy('company_name')
            ->get();

        $resolver = app(CompanyTemplateResolver::class);
        $availableDocs = DocumentDesignOverrideService::availableDocumentsForCompany($company, $resolver);

        $requestedDoc = CompanyDocumentDesign::canonicalDocType($request->query('doc_type', array_key_first($availableDocs)));
        $activeDocType = array_key_exists($requestedDoc, $availableDocs) ? $requestedDoc : array_key_first($availableDocs);

        $companyBills = Bill::where('company_id', $company->id)
            ->with(['department', 'items', 'tender'])
            ->orderByDesc('id')
            ->limit(15)
            ->get();

        $requestedBillId = (int) $request->query('bill_id', 0);
        $sampleBill = $this->resolveDesignerSampleBill($company, $companyBills, $requestedBillId, $resolver);

        $documentsHtml = [];
        $designsPayload = [];
        $billCtrl = app(BillController::class);

        foreach ($availableDocs as $docKey => $docMeta) {
            $taxMode = $docMeta['tax_mode'] ?? 'without_tax';
            if ($docKey === 'quotation' && $sampleBill->tax_type && in_array($sampleBill->tax_type, ['gst_18', 'sst_15', 'without_tax'], true)) {
                $taxMode = $sampleBill->tax_type;
            }
            $ctx = $billCtrl->prepareDocumentContext($sampleBill, $company, 0.0, $docKey, $taxMode);
            $documentsHtml[$docKey] = view('bills.partials.preview_fragment', array_merge($ctx, [
                'bill' => $sampleBill,
                'company' => $company,
                'allCompanies' => $allCompanies,
                'showLetterhead' => true,
                'showStamp' => true,
                'isDesignEditor' => true,
                'omitDesignRuntimeScript' => true,
                'skipSavedDesign' => true,
                'designScopeId' => 'designer-doc-' . $docKey,
            ]))->render();

            $saved = DocumentDesignOverrideService::getSettingsForDocument($company->id, $docKey);
            $designsPayload[$docKey] = $saved ?: DocumentDesignOverrideService::defaultSettings();
        }

        $savedStatusMap = DocumentDesignOverrideService::savedStatusMapForCompany($company->id);
        $defaultSettings = DocumentDesignOverrideService::defaultSettings();
        $lhdTplFonts = ErpThemeService::companyTemplateFontFamilies();
        $lhdCustomFonts = ErpThemeService::getCustomUploadedFonts();
        $lhdCanUploadFont = Auth::user() && (Auth::user()->isAdmin() || Auth::user()->hasPermission('settings.manage'));
        $isOfficialCompanyTemplate = $resolver->resolveCompanyKey($company) !== null;

        return view('companies.letterhead', compact(
            'company',
            'allCompanies',
            'availableDocs',
            'activeDocType',
            'companyBills',
            'sampleBill',
            'documentsHtml',
            'designsPayload',
            'savedStatusMap',
            'defaultSettings',
            'lhdTplFonts',
            'lhdCustomFonts',
            'lhdCanUploadFont',
            'isOfficialCompanyTemplate'
        ));
    }

    /**
     * AJAX preview renderer when switching sample bill inside Letterhead Designer.
     */
    public function previewLetterheadDocument(Request $request, Company $company)
    {
        $resolver = app(CompanyTemplateResolver::class);
        $availableDocs = DocumentDesignOverrideService::availableDocumentsForCompany($company, $resolver);
        $companyBills = Bill::where('company_id', $company->id)
            ->with(['department', 'items', 'tender'])
            ->orderByDesc('id')
            ->limit(15)
            ->get();

        $billId = (int) $request->query('bill_id', 0);
        $sampleBill = $this->resolveDesignerSampleBill($company, $companyBills, $billId, $resolver);
        $billCtrl = app(BillController::class);
        $allCompanies = Company::selectable()->orderByDesc('is_default')->orderBy('company_name')->get();

        $documentsHtml = [];
        foreach ($availableDocs as $docKey => $docMeta) {
            $taxMode = $docMeta['tax_mode'] ?? 'without_tax';
            $ctx = $billCtrl->prepareDocumentContext($sampleBill, $company, 0.0, $docKey, $taxMode);
            $documentsHtml[$docKey] = view('bills.partials.preview_fragment', array_merge($ctx, [
                'bill' => $sampleBill,
                'company' => $company,
                'allCompanies' => $allCompanies,
                'showLetterhead' => true,
                'showStamp' => true,
                'isDesignEditor' => true,
                'omitDesignRuntimeScript' => true,
                'skipSavedDesign' => true,
                'designScopeId' => 'designer-doc-' . $docKey,
            ]))->render();
        }

        return response()->json([
            'success' => true,
            'documents_html' => $documentsHtml,
        ]);
    }

    /**
     * Persist per-company, per-document design overrides (applied globally on print & preview).
     */
    public function saveDocumentDesign(Request $request, Company $company)
    {
        $resolver = app(CompanyTemplateResolver::class);
        $availableDocs = DocumentDesignOverrideService::availableDocumentsForCompany($company, $resolver);

        $allDesigns = $request->input('designs');
        if (is_array($allDesigns) && !empty($allDesigns)) {
            foreach ($allDesigns as $rawKey => $rawSettings) {
                $canon = CompanyDocumentDesign::canonicalDocType((string) $rawKey);
                if (!array_key_exists($canon, $availableDocs) || !is_array($rawSettings)) {
                    continue;
                }
                $clean = DocumentDesignOverrideService::mergeWithDefaults($rawSettings);
                if (CompanyDocumentDesign::settingsHaveOverrides($clean)) {
                    CompanyDocumentDesign::updateOrCreate(
                        ['company_id' => $company->id, 'document_type' => $canon],
                        ['is_active' => true, 'settings' => $clean]
                    );
                } else {
                    CompanyDocumentDesign::where('company_id', $company->id)
                        ->where('document_type', $canon)
                        ->delete();
                }
                DocumentDesignOverrideService::flushCache($company->id, $canon);
            }
        } else {
            $docType = CompanyDocumentDesign::canonicalDocType($request->input('document_type', 'invoice'));
            $rawSettings = $request->input('settings', []);
            if (!is_array($rawSettings)) {
                $rawSettings = [];
            }
            $clean = DocumentDesignOverrideService::mergeWithDefaults($rawSettings);
            if (CompanyDocumentDesign::settingsHaveOverrides($clean)) {
                CompanyDocumentDesign::updateOrCreate(
                    ['company_id' => $company->id, 'document_type' => $docType],
                    ['is_active' => true, 'settings' => $clean]
                );
            } else {
                CompanyDocumentDesign::where('company_id', $company->id)
                    ->where('document_type', $docType)
                    ->delete();
            }
            DocumentDesignOverrideService::flushCache($company->id, $docType);
        }

        return response()->json([
            'success' => true,
            'message' => "Document design overrides for {$company->company_name} saved and applied globally.",
            'saved_status_map' => DocumentDesignOverrideService::savedStatusMapForCompany($company->id),
        ]);
    }

    /**
     * Restore a company document (or all documents for the company) back to locked original defaults.
     */
    public function resetDocumentDesign(Request $request, Company $company)
    {
        $resetAll = $request->boolean('reset_all', false);
        if ($resetAll) {
            CompanyDocumentDesign::where('company_id', $company->id)->delete();
            DocumentDesignOverrideService::flushCache($company->id);
            $msg = "All document customizations for {$company->company_name} restored to locked defaults.";
        } else {
            $docType = CompanyDocumentDesign::canonicalDocType($request->input('document_type', 'invoice'));
            CompanyDocumentDesign::where('company_id', $company->id)
                ->where('document_type', $docType)
                ->delete();
            DocumentDesignOverrideService::flushCache($company->id, $docType);
            $msg = "Selected document for {$company->company_name} restored to its locked default layout.";
        }

        return response()->json([
            'success' => true,
            'message' => $msg,
            'default_settings' => DocumentDesignOverrideService::defaultSettings(),
            'saved_status_map' => DocumentDesignOverrideService::savedStatusMapForCompany($company->id),
        ]);
    }

    /**
     * Pick a requested real bill, company's latest bill, or build a realistic in-memory preview bill.
     */
    protected function resolveDesignerSampleBill(Company $company, $companyBills, int $billId, CompanyTemplateResolver $resolver): Bill
    {
        if ($billId > 0) {
            $found = Bill::with(['department', 'items', 'tender'])->find($billId);
            if ($found && $found->items->isNotEmpty()) {
                return $found;
            }
        }

        $withItems = $companyBills->first(fn ($b) => $b->items && $b->items->isNotEmpty());
        if ($withItems) {
            return $withItems;
        }

        // Build clean in-memory sample bill without saving to DB
        $bill = new Bill([
            'bill_number' => 'BILL-' . now()->format('Y') . '-001',
            'bill_date' => now()->format('Y-m-d'),
            'invoice_number' => 'INV-' . now()->format('Y') . '-001',
            'invoice_date' => now()->format('Y-m-d'),
            'head_of_account' => 'A03970 - Purchase of Store / Stationery Items',
            'department_name' => 'Post Master General, Metropolitan Circle, Karachi',
            'cost_center' => 'KA8999',
            'tax_type' => 'gst_18',
            'gst_rate' => 18,
            'gst_amount' => 4500,
            'gross_amount' => 25000,
            'net_amount' => 29500,
        ]);
        $bill->id = 0;
        $bill->setRelation('company', $company);
        $dept = Department::first();
        if ($dept) {
            $bill->setRelation('department', $dept);
        }

        if ($resolver->isAlMehranGasoline($company)) {
            $bill->setAttribute('pol_mode', 'loc');
            $items = collect([
                new BillItem(['item_date' => now()->subDays(4)->format('Y-m-d'), 'vehicle_no' => 'GS-4192', 'fuel_type' => 'Super Petrol', 'premier_rate' => 282.50, 'quantity' => 35, 'unit' => 'Ltrs', 'unit_price' => 282.50, 'total_price' => 9888, 'oil_amount' => 0, 'item_name' => 'Super Petrol']),
                new BillItem(['item_date' => now()->subDays(2)->format('Y-m-d'), 'vehicle_no' => 'GS-8820', 'fuel_type' => 'Super Petrol', 'premier_rate' => 282.50, 'quantity' => 40, 'unit' => 'Ltrs', 'unit_price' => 282.50, 'total_price' => 11300, 'oil_amount' => 1200, 'item_name' => 'Super Petrol & Engine Oil']),
            ]);
        } else {
            $items = collect([
                new BillItem(['item_name' => 'A4 Photocopy Paper 80gsm (Box of 5 Reams)', 'quantity' => 10, 'unit' => 'Box', 'unit_price' => 1250, 'total_price' => 12500]),
                new BillItem(['item_name' => 'LaserJet Black Toner Cartridge 85A', 'quantity' => 2, 'unit' => 'Nos', 'unit_price' => 4250, 'total_price' => 8500]),
                new BillItem(['item_name' => 'Executive Gel Pens & File Folders Pack', 'quantity' => 8, 'unit' => 'Pkt', 'unit_price' => 500, 'total_price' => 4000]),
            ]);
        }

        $bill->setRelation('items', $items);
        return $bill;
    }
}
