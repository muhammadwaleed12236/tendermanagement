<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\ErpSystemSetting;
use App\Models\Tender;
use App\Models\TspCustomerReceipt;
use App\Models\TspPurchase;
use App\Models\TspPurchaseItem;
use App\Models\TspSale;
use App\Models\TspSalesItem;
use App\Models\TspVendor;
use App\Models\TspVendorPayment;
use App\Services\XlsxExporter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TenderSalesPurchaseController extends Controller
{
    private function awardedTendersQuery(?string $search = null)
    {
        return Tender::with('department')
            ->where(function ($q) {
                $q->where('tender_outcome', 'won')
                  ->orWhereIn('status', ['won', 'awarded', 'completed']);
            })
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('tender_no', 'like', "%{$search}%")
                        ->orWhere('reference_no', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%")
                        ->orWhereHas('department', fn ($d) => $d->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('id');
    }

    private function resolveTenderAwardDate(?Tender $tender): ?Carbon
    {
        if (!$tender) {
            return null;
        }
        $raw = $tender->contract_date ?: ($tender->work_order_date ?: ($tender->award_letter_date ?: $tender->updated_at));
        return $raw ? Carbon::parse($raw) : null;
    }

    private function resolveTenderAwardValue(?Tender $tender): float
    {
        if (!$tender) {
            return 0.0;
        }
        return (float) ($tender->contract_value ?: ($tender->awarded_amount ?: ($tender->budget ?: 0)));
    }

    private function nextPurchaseNo(): string
    {
        $maxId = ((int) TspPurchase::withTrashed()->max('id')) + 1;
        return 'PUR-' . str_pad((string) $maxId, 6, '0', STR_PAD_LEFT);
    }

    private function nextSalesNo(): string
    {
        $maxId = ((int) TspSale::withTrashed()->max('id')) + 1;
        return 'SAL-' . str_pad((string) $maxId, 6, '0', STR_PAD_LEFT);
    }

    private function nextSalesOrderNo(): string
    {
        $maxId = ((int) TspSale::withTrashed()->max('id')) + 1;
        return 'SO-' . str_pad((string) $maxId, 6, '0', STR_PAD_LEFT);
    }

    private function defaultActiveTender(\Illuminate\Support\Collection $awardedTenders): ?Tender
    {
        if ($awardedTenders->isEmpty()) {
            return null;
        }
        $activeTenderIds = TspPurchase::pluck('tender_id')
            ->merge(TspSale::pluck('tender_id'))
            ->filter()
            ->unique()
            ->map(fn ($id) => (int) $id)
            ->all();

        if (!empty($activeTenderIds)) {
            $active = $awardedTenders->first(fn ($t) => in_array((int) $t->id, $activeTenderIds, true));
            if ($active) {
                return $active;
            }
        }

        return $awardedTenders->first();
    }

    private function excludedProfitabilityTenderIds(): array
    {
        $raw = ErpSystemSetting::where('category', 'tsp_settings')
            ->where('scope_type', 'global')
            ->where('module_id', 'profitability_excluded')
            ->where('setting_key', 'tender_ids')
            ->value('setting_value');

        $decoded = $raw ? json_decode($raw, true) : [];
        return is_array($decoded) ? array_values(array_unique(array_map('intval', $decoded))) : [];
    }

    private function saveExcludedProfitabilityTenderIds(array $ids): void
    {
        $clean = array_values(array_unique(array_map('intval', $ids)));
        ErpSystemSetting::updateOrCreate(
            [
                'category' => 'tsp_settings',
                'scope_type' => 'global',
                'module_id' => 'profitability_excluded',
                'setting_key' => 'tender_ids',
            ],
            [
                'sub_pages_scope' => false,
                'setting_value' => json_encode($clean),
                'updated_by' => Auth::id(),
            ]
        );
    }

    private function unexcludeProfitabilityTenderId(int $tenderId): void
    {
        $excluded = $this->excludedProfitabilityTenderIds();
        if (in_array($tenderId, $excluded, true)) {
            $this->saveExcludedProfitabilityTenderIds(array_values(array_diff($excluded, [$tenderId])));
        }
    }

    public function dashboard(Request $request)
    {
        $excludedIds = $this->excludedProfitabilityTenderIds();
        $awardedTenders = $this->awardedTendersQuery($request->input('search'))
            ->when(!empty($excludedIds), fn ($q) => $q->whereNotIn('id', $excludedIds))
            ->get();

        $selectedTender = $request->filled('tender_id')
            ? $awardedTenders->firstWhere('id', (int) $request->tender_id)
            : $this->defaultActiveTender($awardedTenders);

        if (!$selectedTender && $request->filled('tender_id') && !in_array((int) $request->tender_id, $excludedIds, true)) {
            $selectedTender = $this->awardedTendersQuery()->get()->firstWhere('id', (int) $request->tender_id);
        }

        $purchases = collect();
        $sales = collect();
        $tenderVendors = collect();

        if ($selectedTender) {
            $allTenderPurchases = TspPurchase::with(['vendor', 'items', 'payments'])
                ->where('tender_id', $selectedTender->id)
                ->orderBy('purchase_date')
                ->get();

            $tenderVendors = $allTenderPurchases->pluck('vendor')->filter()->unique('id')->values();

            $purchases = $request->filled('vendor_id')
                ? $allTenderPurchases->where('vendor_id', (int) $request->vendor_id)->values()
                : $allTenderPurchases;

            $sales = TspSale::with(['items', 'receipts'])
                ->where('tender_id', $selectedTender->id)
                ->orderBy('sales_date')
                ->get();
        }

        $totalPurchase = (float) $purchases->sum(fn ($p) => $p->total_amount);
        $totalVendorPaid = (float) $purchases->sum(fn ($p) => $p->total_paid);
        $remainingPayable = max(0, $totalPurchase - $totalVendorPaid);

        $totalSales = (float) $sales->sum(fn ($s) => $s->total_amount);
        $totalDeptReceived = (float) $sales->sum(fn ($s) => $s->total_received + (float) $s->advance_amount);
        $remainingDeptPayable = max(0, $totalSales - $totalDeptReceived);
        $grossProfit = $totalSales - $totalPurchase;
        $profitMargin = $totalSales > 0 ? ($grossProfit / $totalSales) * 100 : null;

        $awardDate = $this->resolveTenderAwardDate($selectedTender);
        $awardValue = $this->resolveTenderAwardValue($selectedTender);

        return view('tender_sales_purchase.dashboard', compact(
            'awardedTenders',
            'selectedTender',
            'purchases',
            'sales',
            'tenderVendors',
            'totalPurchase',
            'totalVendorPaid',
            'remainingPayable',
            'totalDeptReceived',
            'remainingDeptPayable',
            'totalSales',
            'grossProfit',
            'profitMargin',
            'awardDate',
            'awardValue'
        ));
    }

    public function exportDashboard(Request $request)
    {
        $excludedIds = $this->excludedProfitabilityTenderIds();
        $awardedTenders = $this->awardedTendersQuery($request->input('search'))
            ->when(!empty($excludedIds), fn ($q) => $q->whereNotIn('id', $excludedIds))
            ->get();
        $selectedTender = $request->filled('tender_id')
            ? $awardedTenders->firstWhere('id', (int) $request->tender_id)
            : $this->defaultActiveTender($awardedTenders);

        if (!$selectedTender && $request->filled('tender_id') && !in_array((int) $request->tender_id, $excludedIds, true)) {
            $selectedTender = $this->awardedTendersQuery()->get()->firstWhere('id', (int) $request->tender_id);
        }

        $headers = [
            'Section', 'Tender No.', 'Date', 'Party / Vendor / Department',
            'Item Description / Reference', 'Unit / Mode', 'Qty', 'Rate / Summary (Rs.)',
            'Total Amount (Rs.)', 'Paid / Received (Rs.)', 'Remaining (Rs.)',
        ];
        $rows = [];

        if ($selectedTender) {
            $tNo = $selectedTender->effective_tender_no;
            $deptName = $selectedTender->department?->name ?? '-';
            $awardDate = optional($this->resolveTenderAwardDate($selectedTender))->format('d M Y') ?? '-';
            $awardValue = $this->resolveTenderAwardValue($selectedTender);

            $purchases = TspPurchase::with(['vendor', 'items', 'payments'])
                ->where('tender_id', $selectedTender->id)
                ->when($request->filled('vendor_id'), fn ($q) => $q->where('vendor_id', (int) $request->vendor_id))
                ->orderBy('purchase_date')
                ->get();
            $sales = TspSale::with(['items', 'receipts'])
                ->where('tender_id', $selectedTender->id)
                ->orderBy('sales_date')
                ->get();

            $rows[] = [
                'Tender Overview', $tNo, $awardDate, $deptName,
                $selectedTender->title, '-', '-', '-', $awardValue, '-', '-',
            ];

            foreach ($purchases as $p) {
                $vName = $p->vendor?->name ?? '-';
                $pDate = optional($p->purchase_date)->format('d M Y') ?? '-';
                foreach ($p->items as $idx => $item) {
                    $rows[] = [
                        'Purchase Item',
                        $tNo,
                        $pDate,
                        $vName,
                        $item->description,
                        $item->unit,
                        (float) $item->qty,
                        (float) $item->rate,
                        (float) $item->amount,
                        $idx === 0 ? (float) $p->total_paid : '',
                        $idx === 0 ? (float) $p->remaining_payable : '',
                    ];
                }
                foreach ($p->payments as $pay) {
                    $rows[] = [
                        'Vendor Payment',
                        $tNo,
                        optional($pay->payment_date)->format('d M Y') ?? '-',
                        $vName,
                        $pay->remarks ?: 'Vendor Installment Payment',
                        $pay->mode . ($pay->ref_no ? ' (' . $pay->ref_no . ')' : ''),
                        '-',
                        '-',
                        '',
                        (float) $pay->amount,
                        '',
                    ];
                }
            }

            foreach ($sales as $s) {
                $sDate = optional($s->sales_date)->format('d M Y') ?? '-';
                $received = (float) ($s->total_received + (float) $s->advance_amount);
                foreach ($s->items as $idx => $item) {
                    $rows[] = [
                        'Sales Supply',
                        $tNo,
                        $sDate,
                        $deptName,
                        $item->description,
                        $item->unit,
                        (float) $item->qty,
                        (float) $item->rate,
                        (float) $item->amount,
                        $idx === 0 ? $received : '',
                        $idx === 0 ? (float) $s->remaining_receivable : '',
                    ];
                }
                foreach ($s->receipts as $rec) {
                    $rows[] = [
                        'Department Receipt',
                        $tNo,
                        optional($rec->receipt_date)->format('d M Y') ?? '-',
                        $deptName,
                        $rec->remarks ?: 'Customer Receipt',
                        $rec->mode . ($rec->ref_no ? ' (' . $rec->ref_no . ')' : ''),
                        '-',
                        '-',
                        '',
                        (float) $rec->amount,
                        '',
                    ];
                }
            }

            $totalPurchase = (float) $purchases->sum(fn ($p) => $p->total_amount);
            $totalVendorPaid = (float) $purchases->sum(fn ($p) => $p->total_paid);
            $totalSales = (float) $sales->sum(fn ($s) => $s->total_amount);
            $totalDeptRec = (float) $sales->sum(fn ($s) => $s->total_received + (float) $s->advance_amount);
            $grossProfit = $totalSales - $totalPurchase;
            $margin = $totalSales > 0 ? round(($grossProfit / $totalSales) * 100, 2) . '%' : '-';

            $rows[] = ['Summary', $tNo, '-', 'Total Award Value', $selectedTender->title, '-', '-', '-', $awardValue, '-', '-'];
            $rows[] = ['Summary', $tNo, '-', 'Total Purchase (Remaining Purchase Payable)', '-', '-', '-', '-', $totalPurchase, $totalVendorPaid, max(0, $totalPurchase - $totalVendorPaid)];
            $rows[] = ['Summary', $tNo, '-', 'Total Sales / Supply (Remaining Department Payable)', '-', '-', '-', '-', $totalSales, $totalDeptRec, max(0, $totalSales - $totalDeptRec)];
            $rows[] = ['Summary', $tNo, '-', 'Gross Profit & Margin', 'Margin: ' . $margin, '-', '-', '-', $grossProfit, '-', '-'];
        }

        $file = XlsxExporter::generate($headers, $rows, 'Tender Detail Report');
        $slug = $selectedTender ? \Illuminate\Support\Str::slug($selectedTender->effective_tender_no) : 'all';
        return response()->download($file, 'tender-detail-' . $slug . '-' . now()->format('Y-m-d') . '.xlsx')->deleteFileAfterSend(true);
    }

    public function storeVendor(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'contact_no' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
        ]);

        $vendor = TspVendor::create($validated);

        ActivityLog::record('create', 'TspVendor', "Created TSP vendor '{$vendor->name}'", $vendor);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'vendor' => $vendor]);
        }

        return back()->with('success', "Vendor '{$vendor->name}' added successfully.");
    }

    private function buildPurchaseRegisterQuery(Request $request)
    {
        return TspPurchase::with(['tender.department', 'vendor', 'items', 'payments'])
            ->when($request->filled('tender_id'), fn ($q) => $q->where('tender_id', $request->tender_id))
            ->when($request->filled('department_id'), function ($q) use ($request) {
                $q->whereHas('tender', fn ($tq) => $tq->where('department_id', $request->department_id));
            })
            ->when($request->filled('vendor_id'), fn ($q) => $q->where('vendor_id', $request->vendor_id))
            ->when($request->filled('from_date'), fn ($q) => $q->whereDate('purchase_date', '>=', $request->from_date))
            ->when($request->filled('to_date'), fn ($q) => $q->whereDate('purchase_date', '<=', $request->to_date))
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = $request->search;
                $q->where(function ($sub) use ($s) {
                    $sub->where('purchase_no', 'like', "%{$s}%")
                        ->orWhere('vendor_invoice_no', 'like', "%{$s}%")
                        ->orWhereHas('tender', fn ($tq) => $tq->where('tender_no', 'like', "%{$s}%")->orWhere('title', 'like', "%{$s}%"))
                        ->orWhereHas('vendor', fn ($vq) => $vq->where('name', 'like', "%{$s}%"))
                        ->orWhereHas('items', fn ($iq) => $iq->where('description', 'like', "%{$s}%"));
                });
            })
            ->orderByDesc('purchase_date')
            ->orderByDesc('id');
    }

    public function purchaseRegister(Request $request)
    {
        $purchases = $this->buildPurchaseRegisterQuery($request)->get();
        $awardedTenders = $this->awardedTendersQuery()->get();
        $departments = Department::where('status', 'active')->orderBy('name')->get();
        $vendors = TspVendor::orderBy('name')->get();

        $totalPurchase = (float) $purchases->sum(fn ($p) => $p->total_amount);
        $totalPaid = (float) $purchases->sum(fn ($p) => $p->total_paid);
        $remainingPayable = max(0, $totalPurchase - $totalPaid);
        $totalVendors = $purchases->pluck('vendor_id')->unique()->count();
        $totalItems = $purchases->sum(fn ($p) => $p->items->count());

        $tenderSummaries = $purchases->groupBy('tender_id')->map(function ($group) {
            $firstTender = $group->first()->tender;
            $amt = (float) $group->sum(fn ($p) => $p->total_amount);
            $paid = (float) $group->sum(fn ($p) => $p->total_paid);
            return [
                'tender_id' => $firstTender?->id,
                'tender_no' => $firstTender?->effective_tender_no ?? '-',
                'title' => $firstTender?->title ?? '-',
                'award_value' => $this->resolveTenderAwardValue($firstTender),
                'purchase_amount' => $amt,
                'paid_amount' => $paid,
                'remaining' => max(0, $amt - $paid),
            ];
        })->values();

        return view('tender_sales_purchase.purchase_register', compact(
            'purchases',
            'awardedTenders',
            'departments',
            'vendors',
            'totalPurchase',
            'totalPaid',
            'remainingPayable',
            'totalVendors',
            'totalItems',
            'tenderSummaries'
        ));
    }

    public function exportPurchases(Request $request)
    {
        $purchases = $this->buildPurchaseRegisterQuery($request)->get();
        $headers = [
            'Sr. No.', 'Tender No.', 'Tender Title', 'Department Name',
            'Vendor / Shop Name', 'Purchase Date', 'Items', 'Purchase Amount (Rs.)',
            'Paid Amount (Rs.)', 'Remaining (Rs.)',
        ];
        $rows = [];
        foreach ($purchases as $idx => $p) {
            $rows[] = [
                $idx + 1,
                $p->tender?->effective_tender_no ?? '-',
                $p->tender?->title ?? '-',
                $p->tender?->department?->name ?? '-',
                $p->vendor?->name ?? '-',
                optional($p->purchase_date)->format('d M Y'),
                $p->items->count(),
                $p->total_amount,
                $p->total_paid,
                $p->remaining_payable,
            ];
        }

        $file = XlsxExporter::generate($headers, $rows, 'Tender Purchase Register', [0, 6]);
        return response()->download($file, 'tender-purchase-register-' . now()->format('Y-m-d') . '.xlsx')->deleteFileAfterSend(true);
    }

    public function createPurchase(Request $request)
    {
        $awardedTenders = $this->awardedTendersQuery()->get();
        $selectedTender = $request->filled('tender_id')
            ? $awardedTenders->firstWhere('id', (int) $request->tender_id)
            : $awardedTenders->first();

        $vendors = TspVendor::orderBy('name')->get();
        $purchase = null;
        $nextPurchaseNo = $this->nextPurchaseNo();

        return view('tender_sales_purchase.purchase_form', compact(
            'awardedTenders',
            'selectedTender',
            'vendors',
            'purchase',
            'nextPurchaseNo'
        ));
    }

    public function storePurchase(Request $request)
    {
        return $this->persistPurchase($request);
    }

    public function editPurchase(TspPurchase $purchase)
    {
        $purchase->load(['tender.department', 'vendor', 'items', 'payments']);
        $awardedTenders = $this->awardedTendersQuery()->get();
        $selectedTender = $purchase->tender;
        $vendors = TspVendor::orderBy('name')->get();
        $nextPurchaseNo = $purchase->purchase_no;

        return view('tender_sales_purchase.purchase_form', compact(
            'awardedTenders',
            'selectedTender',
            'vendors',
            'purchase',
            'nextPurchaseNo'
        ));
    }

    public function updatePurchase(Request $request, TspPurchase $purchase)
    {
        return $this->persistPurchase($request, $purchase);
    }

    private function persistPurchase(Request $request, ?TspPurchase $existing = null)
    {
        $validated = $request->validate([
            'tender_id' => 'required|exists:tenders,id',
            'vendor_id' => 'required|exists:tsp_vendors,id',
            'purchase_date' => 'required|date',
            'vendor_invoice_no' => 'nullable|string|max:150',
            'invoice_date' => 'nullable|date',
            'payment_terms' => 'required|string|max:50',
            'remarks' => 'nullable|string',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,zip|max:10240',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:500',
            'items.*.unit' => 'required|string|max:50',
            'items.*.qty' => 'required|numeric|gt:0',
            'items.*.rate' => 'required|numeric|gt:0',
            'payments' => 'nullable|array',
            'payments.*.payment_date' => 'required_with:payments.*.amount|date',
            'payments.*.mode' => 'required_with:payments.*.amount|string|in:Cash,Cheque,Bank Transfer',
            'payments.*.ref_no' => 'nullable|string|max:150',
            'payments.*.amount' => 'required_with:payments.*.payment_date|numeric|gt:0',
            'payments.*.remarks' => 'nullable|string|max:255',
        ]);

        $tender = Tender::findOrFail($validated['tender_id']);
        if (!$tender->isWon()) {
            return back()->withInput()->withErrors(['tender_id' => 'Purchase entry is only allowed for Awarded tenders.']);
        }

        $totalPurchase = 0;
        foreach ($validated['items'] as $item) {
            $totalPurchase += round((float) $item['qty'] * (float) $item['rate'], 2);
        }

        $payments = array_values(array_filter($validated['payments'] ?? [], fn ($p) => isset($p['amount']) && (float) $p['amount'] > 0));
        $totalPaid = 0;
        $warnings = [];

        foreach ($payments as $pIdx => $pay) {
            if (($pay['mode'] ?? '') === 'Cheque' && empty(trim((string) ($pay['ref_no'] ?? '')))) {
                return back()->withInput()->withErrors(["payments.{$pIdx}.ref_no" => 'Cheque number is required when payment mode is Cheque.']);
            }
            if (!empty($pay['ref_no'])) {
                $dupQuery = TspVendorPayment::where('ref_no', $pay['ref_no']);
                if ($existing) {
                    $dupQuery->where('purchase_id', '!=', $existing->id);
                }
                if ($dupQuery->exists()) {
                    $warnings[] = "Duplicate payment reference '{$pay['ref_no']}' detected.";
                }
            }
            $totalPaid += round((float) $pay['amount'], 2);
        }

        if ($totalPaid > $totalPurchase + 0.01) {
            return back()->withInput()->withErrors(['payments' => 'Total payments (Rs. ' . number_format($totalPaid) . ') cannot exceed Purchase Amount (Rs. ' . number_format($totalPurchase) . ').']);
        }

        $awardVal = $this->resolveTenderAwardValue($tender);
        if ($awardVal > 0 && $totalPurchase > $awardVal) {
            $warnings[] = 'Loss Warning: Purchase amount exceeds Tender Award Value.';
        }

        $attachmentPath = $existing?->attachment_path;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('tsp_documents', 'public');
        }

        $purchase = DB::transaction(function () use ($validated, $existing, $payments, $attachmentPath) {
            $data = [
                'tender_id' => $validated['tender_id'],
                'vendor_id' => $validated['vendor_id'],
                'purchase_date' => $validated['purchase_date'],
                'vendor_invoice_no' => $validated['vendor_invoice_no'] ?? null,
                'invoice_date' => $validated['invoice_date'] ?? null,
                'payment_terms' => $validated['payment_terms'],
                'remarks' => $validated['remarks'] ?? null,
                'attachment_path' => $attachmentPath,
            ];

            if ($existing) {
                $existing->update($data);
                $existing->items()->delete();
                $existing->payments()->forceDelete();
                $record = $existing;
            } else {
                $data['purchase_no'] = $this->nextPurchaseNo();
                $data['created_by'] = Auth::id();
                $record = TspPurchase::create($data);
            }

            foreach ($validated['items'] as $item) {
                $qty = (float) $item['qty'];
                $rate = (float) $item['rate'];
                TspPurchaseItem::create([
                    'purchase_id' => $record->id,
                    'description' => $item['description'],
                    'unit' => $item['unit'],
                    'qty' => $qty,
                    'rate' => $rate,
                    'amount' => round($qty * $rate, 2),
                ]);
            }

            foreach ($payments as $pay) {
                TspVendorPayment::create([
                    'purchase_id' => $record->id,
                    'payment_date' => $pay['payment_date'],
                    'mode' => $pay['mode'],
                    'ref_no' => $pay['ref_no'] ?? null,
                    'amount' => round((float) $pay['amount'], 2),
                    'remarks' => $pay['remarks'] ?? null,
                ]);
            }

            return $record;
        });

        $this->unexcludeProfitabilityTenderId((int) $tender->id);

        ActivityLog::record(
            $existing ? 'update' : 'create',
            'TspPurchase',
            ($existing ? 'Updated' : 'Created') . " purchase entry '{$purchase->purchase_no}' for tender '{$tender->effective_tender_no}'",
            $purchase
        );

        $redirect = $request->input('after_save') === 'print'
            ? redirect()->route('tsp.complete-report', ['tender_id' => $tender->id])
            : redirect()->route('tsp.purchases.index', ['tender_id' => $tender->id]);

        if (!empty($warnings)) {
            $redirect->with('warning', implode(' ', $warnings));
        }

        return $redirect->with('success', "Purchase entry {$purchase->purchase_no} saved successfully.");
    }

    public function destroyPurchase(TspPurchase $purchase)
    {
        $no = $purchase->purchase_no;
        $purchase->delete();
        ActivityLog::record('delete', 'TspPurchase', "Soft-deleted purchase entry '{$no}'", null);
        return back()->with('success', "Purchase {$no} deleted successfully.");
    }

    public function bulkDestroyPurchases(Request $request)
    {
        $ids = collect($request->input('ids', []))
            ->map(fn ($v) => (int) $v)
            ->filter(fn ($v) => $v > 0)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return back()->with('error', 'Please select at least one purchase entry to delete.');
        }

        $purchases = TspPurchase::whereIn('id', $ids->all())->get();
        $deletedCount = 0;
        DB::transaction(function () use ($purchases, &$deletedCount) {
            foreach ($purchases as $purchase) {
                $purchase->delete();
                $deletedCount++;
            }
        });

        if ($deletedCount > 0) {
            ActivityLog::record('delete', 'TspPurchase', "Bulk deleted {$deletedCount} purchase entry record(s).", null);
        }

        return back()->with('success', "{$deletedCount} selected purchase entry record(s) deleted.");
    }

    private function buildSalesRegisterQuery(Request $request)
    {
        return TspSale::with(['tender.department', 'items', 'receipts'])
            ->when($request->filled('tender_id'), fn ($q) => $q->where('tender_id', $request->tender_id))
            ->when($request->filled('department_id'), function ($q) use ($request) {
                $q->whereHas('tender', fn ($tq) => $tq->where('department_id', $request->department_id));
            })
            ->when($request->filled('from_date'), fn ($q) => $q->whereDate('sales_date', '>=', $request->from_date))
            ->when($request->filled('to_date'), fn ($q) => $q->whereDate('sales_date', '<=', $request->to_date))
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = $request->search;
                $q->where(function ($sub) use ($s) {
                    $sub->where('sales_no', 'like', "%{$s}%")
                        ->orWhere('sales_order_no', 'like', "%{$s}%")
                        ->orWhereHas('tender', fn ($tq) => $tq->where('tender_no', 'like', "%{$s}%")->orWhere('title', 'like', "%{$s}%"))
                        ->orWhereHas('items', fn ($iq) => $iq->where('description', 'like', "%{$s}%"));
                });
            })
            ->orderByDesc('sales_date')
            ->orderByDesc('id');
    }

    public function salesRegister(Request $request)
    {
        $sales = $this->buildSalesRegisterQuery($request)->get();
        $awardedTenders = $this->awardedTendersQuery()->get();
        $departments = Department::where('status', 'active')->orderBy('name')->get();

        $totalSales = (float) $sales->sum(fn ($s) => $s->total_amount);
        $totalReceived = (float) $sales->sum(fn ($s) => $s->total_received + (float) $s->advance_amount);
        $remainingReceivable = (float) $sales->sum(fn ($s) => $s->remaining_receivable);
        $totalInvoices = $sales->count();
        $totalItems = $sales->sum(fn ($s) => $s->items->count());

        $tenderSummaries = $sales->groupBy('tender_id')->map(function ($group) {
            $firstTender = $group->first()->tender;
            $amt = (float) $group->sum(fn ($s) => $s->total_amount);
            $rec = (float) $group->sum(fn ($s) => $s->total_received + (float) $s->advance_amount);
            $rem = (float) $group->sum(fn ($s) => $s->remaining_receivable);
            return [
                'tender_id' => $firstTender?->id,
                'tender_no' => $firstTender?->effective_tender_no ?? '-',
                'title' => $firstTender?->title ?? '-',
                'award_value' => $this->resolveTenderAwardValue($firstTender),
                'sales_amount' => $amt,
                'received_amount' => $rec,
                'remaining' => $rem,
            ];
        })->values();

        return view('tender_sales_purchase.sales_register', compact(
            'sales',
            'awardedTenders',
            'departments',
            'totalSales',
            'totalReceived',
            'remainingReceivable',
            'totalInvoices',
            'totalItems',
            'tenderSummaries'
        ));
    }

    public function exportSales(Request $request)
    {
        $sales = $this->buildSalesRegisterQuery($request)->get();
        $headers = [
            'Sr. No.', 'Tender No.', 'Tender Title',
            'Department Name', 'Sales Date', 'Items', 'Sales Amount (Rs.)',
            'Received Amount (Rs.)', 'Remaining (Rs.)',
        ];
        $rows = [];
        foreach ($sales as $idx => $s) {
            $rows[] = [
                $idx + 1,
                $s->tender?->effective_tender_no ?? '-',
                $s->tender?->title ?? '-',
                $s->tender?->department?->name ?? '-',
                optional($s->sales_date)->format('d M Y'),
                $s->items->count(),
                $s->total_amount,
                $s->total_received + (float) $s->advance_amount,
                $s->remaining_receivable,
            ];
        }

        $file = XlsxExporter::generate($headers, $rows, 'Tender Sales Register', [0, 5]);
        return response()->download($file, 'tender-sales-register-' . now()->format('Y-m-d') . '.xlsx')->deleteFileAfterSend(true);
    }

    public function createSale(Request $request)
    {
        $awardedTenders = $this->awardedTendersQuery()->get();
        $selectedTender = $request->filled('tender_id')
            ? $awardedTenders->firstWhere('id', (int) $request->tender_id)
            : $awardedTenders->first();

        $sale = null;
        $nextSalesNo = $this->nextSalesNo();
        $nextOrderNo = $this->nextSalesOrderNo();

        return view('tender_sales_purchase.sales_form', compact(
            'awardedTenders',
            'selectedTender',
            'sale',
            'nextSalesNo',
            'nextOrderNo'
        ));
    }

    public function storeSale(Request $request)
    {
        return $this->persistSale($request);
    }

    public function editSale(TspSale $sale)
    {
        $sale->load(['tender.department', 'items', 'receipts']);
        $awardedTenders = $this->awardedTendersQuery()->get();
        $selectedTender = $sale->tender;
        $nextSalesNo = $sale->sales_no;
        $nextOrderNo = $sale->sales_order_no;

        return view('tender_sales_purchase.sales_form', compact(
            'awardedTenders',
            'selectedTender',
            'sale',
            'nextSalesNo',
            'nextOrderNo'
        ));
    }

    public function updateSale(Request $request, TspSale $sale)
    {
        return $this->persistSale($request, $sale);
    }

    private function persistSale(Request $request, ?TspSale $existing = null)
    {
        $validated = $request->validate([
            'tender_id' => 'required|exists:tenders,id',
            'sales_date' => 'required|date',
            'delivery_location' => 'nullable|string|max:255',
            'supply_terms' => 'required|string|max:100',
            'advance_amount' => 'nullable|numeric|min:0',
            'remarks' => 'nullable|string',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,zip|max:10240',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:500',
            'items.*.unit' => 'required|string|max:50',
            'items.*.qty' => 'required|numeric|gt:0',
            'items.*.rate' => 'required|numeric|gt:0',
            'receipts' => 'nullable|array',
            'receipts.*.receipt_date' => 'required_with:receipts.*.amount|date',
            'receipts.*.mode' => 'required_with:receipts.*.amount|string|in:Cash,Cheque,Bank Transfer',
            'receipts.*.ref_no' => 'nullable|string|max:150',
            'receipts.*.amount' => 'required_with:receipts.*.receipt_date|numeric|gt:0',
            'receipts.*.remarks' => 'nullable|string|max:255',
        ]);

        $tender = Tender::with('department')->findOrFail($validated['tender_id']);
        if (!$tender->isWon()) {
            return back()->withInput()->withErrors(['tender_id' => 'Sales entry is only allowed for Awarded tenders.']);
        }

        $totalSales = 0;
        foreach ($validated['items'] as $item) {
            $totalSales += round((float) $item['qty'] * (float) $item['rate'], 2);
        }

        $advance = round((float) ($validated['advance_amount'] ?? 0), 2);
        if ($advance > $totalSales) {
            return back()->withInput()->withErrors(['advance_amount' => 'Advance amount cannot exceed total sales amount.']);
        }

        $netReceivable = max(0, $totalSales - $advance);
        $receipts = array_values(array_filter($validated['receipts'] ?? [], fn ($r) => isset($r['amount']) && (float) $r['amount'] > 0));
        $totalReceived = 0;
        $warnings = [];

        foreach ($receipts as $rIdx => $rec) {
            if (($rec['mode'] ?? '') === 'Cheque' && empty(trim((string) ($rec['ref_no'] ?? '')))) {
                return back()->withInput()->withErrors(["receipts.{$rIdx}.ref_no" => 'Cheque number is required when mode is Cheque.']);
            }
            if (!empty($rec['ref_no'])) {
                $dupQuery = TspCustomerReceipt::where('ref_no', $rec['ref_no']);
                if ($existing) {
                    $dupQuery->where('sale_id', '!=', $existing->id);
                }
                if ($dupQuery->exists()) {
                    $warnings[] = "Duplicate receipt reference '{$rec['ref_no']}' detected.";
                }
            }
            $totalReceived += round((float) $rec['amount'], 2);
        }

        if ($totalReceived > $netReceivable + 0.01) {
            return back()->withInput()->withErrors(['receipts' => 'Total receipts (Rs. ' . number_format($totalReceived) . ') cannot exceed Net Receivable (Rs. ' . number_format($netReceivable) . ').']);
        }

        $otherSales = TspSale::with('items')
            ->where('tender_id', $tender->id)
            ->when($existing, fn ($q) => $q->where('id', '!=', $existing->id))
            ->get()
            ->sum(fn ($s) => $s->total_amount);
        $awardVal = $this->resolveTenderAwardValue($tender);
        if ($awardVal > 0 && ($otherSales + $totalSales) > $awardVal + 0.01) {
            return back()->withInput()->withErrors([
                'items' => 'Total Sales Amount (Rs. ' . number_format($otherSales + $totalSales, 0) . ') cannot exceed the Tender Award Value (Rs. ' . number_format($awardVal, 0) . '). Sales entry was not saved.',
            ]);
        }

        $attachmentPath = $existing?->attachment_path;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('tsp_documents', 'public');
        }

        $sale = DB::transaction(function () use ($validated, $existing, $receipts, $advance, $attachmentPath, $tender) {
            $data = [
                'tender_id' => $validated['tender_id'],
                'sales_date' => $validated['sales_date'],
                'delivery_location' => $validated['delivery_location'] ?: ($tender->department?->name ? ($tender->department->name . ($tender->department->city ? ', ' . $tender->department->city : '')) : null),
                'supply_terms' => $validated['supply_terms'],
                'advance_amount' => $advance,
                'remarks' => $validated['remarks'] ?? null,
                'attachment_path' => $attachmentPath,
            ];

            if ($existing) {
                $existing->update($data);
                $existing->items()->delete();
                $existing->receipts()->forceDelete();
                $record = $existing;
            } else {
                $data['sales_no'] = $this->nextSalesNo();
                $data['sales_order_no'] = $this->nextSalesOrderNo();
                $data['created_by'] = Auth::id();
                $record = TspSale::create($data);
            }

            foreach ($validated['items'] as $item) {
                $qty = (float) $item['qty'];
                $rate = (float) $item['rate'];
                TspSalesItem::create([
                    'sale_id' => $record->id,
                    'description' => $item['description'],
                    'unit' => $item['unit'],
                    'qty' => $qty,
                    'rate' => $rate,
                    'amount' => round($qty * $rate, 2),
                ]);
            }

            foreach ($receipts as $rec) {
                TspCustomerReceipt::create([
                    'sale_id' => $record->id,
                    'receipt_date' => $rec['receipt_date'],
                    'mode' => $rec['mode'],
                    'ref_no' => $rec['ref_no'] ?? null,
                    'amount' => round((float) $rec['amount'], 2),
                    'remarks' => $rec['remarks'] ?? null,
                ]);
            }

            return $record;
        });

        $this->unexcludeProfitabilityTenderId((int) $tender->id);

        ActivityLog::record(
            $existing ? 'update' : 'create',
            'TspSale',
            ($existing ? 'Updated' : 'Created') . " sales entry '{$sale->sales_no}' for tender '{$tender->effective_tender_no}'",
            $sale
        );

        $redirect = $request->input('after_save') === 'print'
            ? redirect()->route('tsp.sales.show', $sale)
            : redirect()->route('tsp.sales.index', ['tender_id' => $tender->id]);

        if (!empty($warnings)) {
            $redirect->with('warning', implode(' ', $warnings));
        }

        return $redirect->with('success', "Sales entry {$sale->sales_no} saved successfully.");
    }

    public function showSale(TspSale $sale)
    {
        $sale->load(['tender.department', 'items', 'receipts']);
        $awardDate = $this->resolveTenderAwardDate($sale->tender);
        $awardValue = $this->resolveTenderAwardValue($sale->tender);

        return view('tender_sales_purchase.sales_invoice', compact('sale', 'awardDate', 'awardValue'));
    }

    public function exportSaleInvoice(TspSale $sale)
    {
        $sale->load(['tender.department', 'items', 'receipts']);
        $headers = ['Sr. No.', 'Item Description', 'Unit', 'Qty', 'Rate (Rs.)', 'Amount (Rs.)'];
        $rows = [];
        foreach ($sale->items as $idx => $item) {
            $rows[] = [$idx + 1, $item->description, $item->unit, $item->qty, $item->rate, $item->amount];
        }
        $rows[] = ['', '', '', '', 'Total Amount (Rs.)', $sale->total_amount];
        $rows[] = ['', '', '', '', 'Received Amount (Rs.)', $sale->total_received + (float) $sale->advance_amount];
        $rows[] = ['', '', '', '', 'Remaining Receivable (Rs.)', $sale->remaining_receivable];

        $file = XlsxExporter::generate($headers, $rows, $sale->sales_no);
        return response()->download($file, $sale->sales_no . '-invoice.xlsx')->deleteFileAfterSend(true);
    }

    public function destroySale(TspSale $sale)
    {
        if ($sale->receipts()->count() > 0) {
            return back()->with('error', "Cannot delete {$sale->sales_no} while customer receipts exist. Edit and remove receipts first.");
        }
        $no = $sale->sales_no;
        $sale->delete();
        ActivityLog::record('delete', 'TspSale', "Soft-deleted sales invoice '{$no}'", null);
        return back()->with('success', "Sales invoice {$no} deleted successfully.");
    }

    public function bulkDestroySales(Request $request)
    {
        $ids = collect($request->input('ids', []))
            ->map(fn ($v) => (int) $v)
            ->filter(fn ($v) => $v > 0)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return back()->with('error', 'Please select at least one sales invoice to delete.');
        }

        $sales = TspSale::withCount('receipts')->whereIn('id', $ids->all())->get();
        $deletedCount = 0;
        $blocked = [];

        foreach ($sales as $sale) {
            if ($sale->receipts_count > 0) {
                $blocked[] = $sale->sales_no;
                continue;
            }
            $sale->delete();
            $deletedCount++;
        }

        if ($deletedCount > 0) {
            ActivityLog::record('delete', 'TspSale', "Bulk deleted {$deletedCount} sales invoice(s).", null);
        }

        if ($deletedCount === 0) {
            return back()->with('error', 'Selected sales invoice(s) have active customer receipts and cannot be deleted: ' . implode(', ', $blocked) . '.');
        }

        $msg = "{$deletedCount} selected sales invoice(s) deleted.";
        if (!empty($blocked)) {
            $msg .= ' Skipped (has receipts): ' . implode(', ', $blocked) . '.';
        }

        return back()->with('success', $msg);
    }

    private function buildProfitabilityRows(Request $request)
    {
        $excludedIds = $request->filled('tender_id') ? [] : $this->excludedProfitabilityTenderIds();
        $tenders = $this->awardedTendersQuery($request->input('search'))
            ->when(!empty($excludedIds), fn ($q) => $q->whereNotIn('id', $excludedIds))
            ->when($request->filled('tender_id'), fn ($q) => $q->where('id', $request->tender_id))
            ->when($request->filled('department_id'), fn ($q) => $q->where('department_id', $request->department_id))
            ->get();

        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        return $tenders->map(function ($tender) use ($fromDate, $toDate) {
            $purchases = TspPurchase::with(['items', 'payments'])
                ->where('tender_id', $tender->id)
                ->when($fromDate, fn ($q) => $q->whereDate('purchase_date', '>=', $fromDate))
                ->when($toDate, fn ($q) => $q->whereDate('purchase_date', '<=', $toDate))
                ->get();

            $sales = TspSale::with(['items', 'receipts'])
                ->where('tender_id', $tender->id)
                ->when($fromDate, fn ($q) => $q->whereDate('sales_date', '>=', $fromDate))
                ->when($toDate, fn ($q) => $q->whereDate('sales_date', '<=', $toDate))
                ->get();

            $purchaseCost = (float) $purchases->sum(fn ($p) => $p->total_amount);
            $paymentsMade = (float) $purchases->sum(fn ($p) => $p->total_paid);
            $salesAmount = (float) $sales->sum(fn ($s) => $s->total_amount);
            $grossProfit = $salesAmount - $purchaseCost;
            $margin = $salesAmount > 0 ? ($grossProfit / $salesAmount) * 100 : null;
            $itemCount = $purchases->sum(fn ($p) => $p->items->count()) + $sales->sum(fn ($s) => $s->items->count());

            // Build item-wise Sales & Purchase breakdown so Value Summary shows both combined & individual items
            $itemMap = [];
            foreach ($purchases as $p) {
                foreach ($p->items as $pi) {
                    $label = trim((string) $pi->description) ?: 'Purchase Item';
                    $key = mb_strtolower($label);
                    if (!isset($itemMap[$key])) {
                        $itemMap[$key] = [
                            'description' => $label,
                            'purchase_cost' => 0.0,
                            'sales_amount' => 0.0,
                        ];
                    }
                    $itemMap[$key]['purchase_cost'] += (float) $pi->amount;
                }
            }
            foreach ($sales as $s) {
                foreach ($s->items as $si) {
                    $label = trim((string) $si->description) ?: 'Sales Item';
                    $key = mb_strtolower($label);
                    if (!isset($itemMap[$key])) {
                        $itemMap[$key] = [
                            'description' => $label,
                            'purchase_cost' => 0.0,
                            'sales_amount' => 0.0,
                        ];
                    }
                    $itemMap[$key]['sales_amount'] += (float) $si->amount;
                }
            }
            $itemBreakdown = collect($itemMap)->map(function ($it) {
                $profit = $it['sales_amount'] - $it['purchase_cost'];
                $m = $it['sales_amount'] > 0 ? ($profit / $it['sales_amount']) * 100 : null;
                return [
                    'description' => $it['description'],
                    'purchase_cost' => $it['purchase_cost'],
                    'sales_amount' => $it['sales_amount'],
                    'gross_profit' => $profit,
                    'profit_margin' => $m,
                ];
            })->values();

            return [
                'tender' => $tender,
                'tender_id' => $tender->id,
                'tender_no' => $tender->effective_tender_no,
                'title' => $tender->title,
                'department' => $tender->department?->name ?? '-',
                'award_value' => $this->resolveTenderAwardValue($tender),
                'purchase_cost' => $purchaseCost,
                'sales_amount' => $salesAmount,
                'total_payments' => $paymentsMade,
                'gross_profit' => $grossProfit,
                'profit_margin' => $margin,
                'item_count' => $itemCount,
                'item_breakdown' => $itemBreakdown,
            ];
        })->filter(function ($row) use ($request) {
            if ($request->filled('from_date') || $request->filled('to_date')) {
                return $row['purchase_cost'] > 0 || $row['sales_amount'] > 0;
            }
            return true;
        })->values();
    }

    public function profitability(Request $request)
    {
        $rows = $this->buildProfitabilityRows($request);
        $excludedIds = $this->excludedProfitabilityTenderIds();
        $awardedTenders = $this->awardedTendersQuery()
            ->when(!empty($excludedIds), fn ($q) => $q->whereNotIn('id', $excludedIds))
            ->get();
        $departments = Department::where('status', 'active')->orderBy('name')->get();

        $totalAwardValue = (float) $rows->sum('award_value');
        $totalPurchase = (float) $rows->sum('purchase_cost');
        $totalSales = (float) $rows->sum('sales_amount');
        $totalPayments = (float) $rows->sum('total_payments');
        $totalGrossProfit = $totalSales - $totalPurchase;
        $overallMargin = $totalSales > 0 ? ($totalGrossProfit / $totalSales) * 100 : null;

        return view('tender_sales_purchase.profitability', compact(
            'rows',
            'awardedTenders',
            'departments',
            'totalAwardValue',
            'totalPurchase',
            'totalSales',
            'totalPayments',
            'totalGrossProfit',
            'overallMargin'
        ));
    }

    public function destroyProfitabilityTender(Tender $tender)
    {
        DB::transaction(function () use ($tender) {
            $purchases = TspPurchase::where('tender_id', $tender->id)->get();
            foreach ($purchases as $p) {
                $p->payments()->delete();
                $p->items()->delete();
                $p->delete();
            }
            $sales = TspSale::where('tender_id', $tender->id)->get();
            foreach ($sales as $s) {
                $s->receipts()->delete();
                $s->items()->delete();
                $s->delete();
            }

            $excluded = $this->excludedProfitabilityTenderIds();
            if (!in_array((int) $tender->id, $excluded, true)) {
                $excluded[] = (int) $tender->id;
                $this->saveExcludedProfitabilityTenderIds($excluded);
            }
        });

        ActivityLog::record(
            'deleted',
            'TspProfitability',
            "Removed tender '{$tender->effective_tender_no}' and its sales/purchase summary rows from Tender Wise Summary."
        );

        return back()->with('success', "Tender '{$tender->effective_tender_no}' removed from Tender Wise Summary.");
    }

    public function exportProfitability(Request $request)
    {
        $rows = $this->buildProfitabilityRows($request);
        $headers = ['Sr. No.', 'Tender No.', 'Tender Title', 'Department', 'Award Value (Rs.)', 'Purchase Cost (Rs.)', 'Sales Amount (Rs.)', 'Gross Profit (Rs.)', 'Profit Margin (%)'];
        $out = [];
        foreach ($rows as $idx => $r) {
            $out[] = [
                $idx + 1,
                $r['tender_no'],
                $r['title'],
                $r['department'],
                $r['award_value'],
                $r['purchase_cost'],
                $r['sales_amount'],
                $r['gross_profit'],
                $r['profit_margin'] !== null ? number_format($r['profit_margin'], 2) . '%' : '-',
            ];
        }
        $file = XlsxExporter::generate($headers, $out, 'Tender Wise Profitability');
        return response()->download($file, 'tender-profitability-' . now()->format('Y-m-d') . '.xlsx')->deleteFileAfterSend(true);
    }

    public function analysis(Request $request)
    {
        $rows = $this->buildProfitabilityRows($request);
        $excludedIds = $this->excludedProfitabilityTenderIds();
        $awardedTenders = $this->awardedTendersQuery()
            ->when(!empty($excludedIds), fn ($q) => $q->whereNotIn('id', $excludedIds))
            ->get();
        $departments = Department::where('status', 'active')->orderBy('name')->get();

        $totalPurchase = (float) $rows->sum('purchase_cost');
        $totalSales = (float) $rows->sum('sales_amount');
        $grossProfit = $totalSales - $totalPurchase;
        $profitMargin = $totalSales > 0 ? ($grossProfit / $totalSales) * 100 : null;
        $tenderCount = $rows->count();
        $totalItems = $rows->sum('item_count');

        $monthlySeries = collect();
        for ($i = 5; $i >= 0; $i--) {
            $mStart = now()->subMonths($i)->startOfMonth();
            $mEnd = now()->subMonths($i)->endOfMonth();

            $mPurchases = TspPurchase::with('items')
                ->when($request->filled('tender_id'), fn ($q) => $q->where('tender_id', $request->tender_id))
                ->whereBetween('purchase_date', [$mStart->toDateString(), $mEnd->toDateString()])
                ->get()
                ->sum(fn ($p) => $p->total_amount);

            $mSales = TspSale::with('items')
                ->when($request->filled('tender_id'), fn ($q) => $q->where('tender_id', $request->tender_id))
                ->whereBetween('sales_date', [$mStart->toDateString(), $mEnd->toDateString()])
                ->get()
                ->sum(fn ($s) => $s->total_amount);

            $monthlySeries->push([
                'label' => $mStart->format('M Y'),
                'purchase' => (float) $mPurchases,
                'sales' => (float) $mSales,
                'profit' => (float) ($mSales - $mPurchases),
            ]);
        }

        return view('tender_sales_purchase.analysis', compact(
            'rows',
            'awardedTenders',
            'departments',
            'totalPurchase',
            'totalSales',
            'grossProfit',
            'profitMargin',
            'tenderCount',
            'totalItems',
            'monthlySeries'
        ));
    }

    public function exportAnalysis(Request $request)
    {
        return $this->exportProfitability($request);
    }

    public function completeReport(Request $request)
    {
        $excludedIds = $this->excludedProfitabilityTenderIds();
        $awardedTenders = $this->awardedTendersQuery()
            ->when(!empty($excludedIds), fn ($q) => $q->whereNotIn('id', $excludedIds))
            ->get();
        $selectedTender = $request->filled('tender_id')
            ? $awardedTenders->firstWhere('id', (int) $request->tender_id)
            : $this->defaultActiveTender($awardedTenders);

        $purchases = collect();
        $sales = collect();
        $payments = collect();

        if ($selectedTender) {
            $purchases = TspPurchase::with(['vendor', 'items', 'payments'])
                ->where('tender_id', $selectedTender->id)
                ->orderBy('purchase_date')
                ->get();

            $sales = TspSale::with(['items', 'receipts'])
                ->where('tender_id', $selectedTender->id)
                ->orderBy('sales_date')
                ->get();

            $payments = $purchases->flatMap->payments->sortBy('payment_date')->values();
        }

        $awardDate = $this->resolveTenderAwardDate($selectedTender);
        $awardValue = $this->resolveTenderAwardValue($selectedTender);
        $totalPurchase = (float) $purchases->sum(fn ($p) => $p->total_amount);
        $totalVendorPaid = (float) $purchases->sum(fn ($p) => $p->total_paid);
        $vendorRemainingPayable = max(0, $totalPurchase - $totalVendorPaid);

        $totalSales = (float) $sales->sum(fn ($s) => $s->total_amount);
        $totalDeptReceived = (float) $sales->sum(fn ($s) => $s->total_received + (float) $s->advance_amount);
        $deptRemainingReceivable = (float) $sales->sum(fn ($s) => $s->remaining_receivable);

        $grossProfit = $totalSales - $totalPurchase;
        $profitMargin = $totalSales > 0 ? ($grossProfit / $totalSales) * 100 : null;
        $isAccountClosed = ($vendorRemainingPayable <= 0 && $deptRemainingReceivable <= 0 && ($totalPurchase > 0 || $totalSales > 0));

        return view('tender_sales_purchase.complete_report', compact(
            'awardedTenders',
            'selectedTender',
            'purchases',
            'sales',
            'payments',
            'awardDate',
            'awardValue',
            'totalPurchase',
            'totalVendorPaid',
            'vendorRemainingPayable',
            'totalSales',
            'totalDeptReceived',
            'deptRemainingReceivable',
            'grossProfit',
            'profitMargin',
            'isAccountClosed'
        ));
    }

    public function exportCompleteReport(Request $request)
    {
        $excludedIds = $this->excludedProfitabilityTenderIds();
        $awardedTenders = $this->awardedTendersQuery()
            ->when(!empty($excludedIds), fn ($q) => $q->whereNotIn('id', $excludedIds))
            ->get();
        $tender = $request->filled('tender_id')
            ? $awardedTenders->firstWhere('id', (int) $request->tender_id)
            : $this->defaultActiveTender($awardedTenders);

        $headers = ['Section', 'Reference No.', 'Party / Description', 'Date', 'Amount (Rs.)'];
        $rows = [];
        if ($tender) {
            $purchases = TspPurchase::with(['vendor', 'items', 'payments'])->where('tender_id', $tender->id)->get();
            $sales = TspSale::with(['items', 'receipts'])->where('tender_id', $tender->id)->get();
            foreach ($purchases as $p) {
                $rows[] = ['Purchase', $p->vendor_invoice_no ?: $p->purchase_no, $p->vendor?->name ?? '-', optional($p->purchase_date)->format('d M Y'), $p->total_amount];
            }
            foreach ($sales as $s) {
                $rows[] = ['Sales', $s->sales_no, $s->items->pluck('description')->implode(', '), optional($s->sales_date)->format('d M Y'), $s->total_amount];
            }
        }
        $file = XlsxExporter::generate($headers, $rows, 'Complete Report');
        return response()->download($file, 'tender-complete-report-' . now()->format('Y-m-d') . '.xlsx')->deleteFileAfterSend(true);
    }
}
