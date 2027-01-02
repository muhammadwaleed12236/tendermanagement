<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Company;
use App\Models\Department;
use App\Models\Epad;
use App\Models\EpadAttachment;
use App\Services\SimpleXlsxExporter;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EpadController extends Controller
{
    private function canEdit(): bool
    {
        $user = Auth::user();
        if (!$user) {
            return false;
        }
        if ($user->isAdmin()) {
            return true;
        }
        if (in_array($user->role, ['manager', 'operator', 'accountant', 'evaluator', 'data_entry'], true)) {
            return true;
        }
        return method_exists($user, 'hasPermission') && $user->hasPermission('manage_epads');
    }

    private function canDelete(): bool
    {
        $user = Auth::user();
        if (!$user) {
            return false;
        }
        return $user->isAdmin() || (method_exists($user, 'hasPermission') && $user->hasPermission('delete_epads'));
    }

    private function ensureCanEdit(): void
    {
        if (!$this->canEdit()) {
            abort(403, 'You do not have permission to create or modify e-PADS records.');
        }
    }

    private function ensureCanDelete(): void
    {
        if (!$this->canDelete()) {
            abort(403, 'Only authorized administrators may delete e-PADS records.');
        }
    }

    private function baseFilteredQuery(Request $request): Builder
    {
        $query = Epad::with(['department', 'company', 'attachments', 'creator', 'updater']);

        // Keyword Search
        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('reference_no', 'like', "%{$search}%")
                  ->orWhere('tender_no', 'like', "%{$search}%")
                  ->orWhere('remarks', 'like', "%{$search}%")
                  ->orWhereHas('department', function ($dq) use ($search) {
                      $dq->where('name', 'like', "%{$search}%")
                         ->orWhere('code', 'like', "%{$search}%");
                  })
                  ->orWhereHas('company', function ($cq) use ($search) {
                      $cq->where('company_name', 'like', "%{$search}%");
                  });
            });
        }

        // Vendor Filter
        if ($request->filled('vendor_id')) {
            $query->where('company_id', $request->vendor_id);
        } elseif ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        // Department Filter
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        // Procurement Type / Method Filter
        if ($request->filled('procurement_type') && !in_array($request->procurement_type, ['All', 'All Types'], true)) {
            $pt = trim((string) $request->procurement_type);
            $query->where(function ($q) use ($pt) {
                $q->where('category', $pt)
                  ->orWhere('procurement_method', $pt);
            });
        }

        // Bid Status Filter (includes Draft)
        if ($request->filled('status') && !in_array($request->status, ['All', 'All Status', 'All Statuses'], true)) {
            $st = trim((string) $request->status);
            $lower = strtolower($st);

            if ($lower === 'draft') {
                $query->where(function ($q) {
                    $q->where('is_draft', true)
                      ->orWhereRaw("LOWER(COALESCE(status, '')) = 'draft'");
                });
            } elseif (str_contains($lower, 'accept') || str_contains($lower, 'award')) {
                $query->where('is_draft', false)->where(function ($q) {
                    $q->where('status', 'like', '%Accepted%')
                      ->orWhere('status', 'like', '%Awarded%')
                      ->orWhere('tender_outcome', 'won');
                });
            } elseif (str_contains($lower, 'evaluation') || str_contains($lower, 'pending')) {
                $query->where('is_draft', false)->where(function ($q) {
                    $q->where('status', 'like', '%Evaluation%')
                      ->orWhere('status', 'like', '%Pending%')
                      ->orWhere('tender_outcome', 'in_progress');
                });
            } elseif (str_contains($lower, 'reject') || str_contains($lower, 'disqualif')) {
                $query->where('is_draft', false)->where(function ($q) {
                    $q->where('status', 'like', '%Rejected%')
                      ->orWhere('status', 'like', '%Disqualified%')
                      ->orWhere('tender_outcome', 'lost');
                });
            } else {
                $query->where('status', $st);
            }
        }

        // Closing Date Range Filter
        if ($request->filled('date_from')) {
            $query->whereDate('closing_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('closing_date', '<=', $request->date_to);
        }

        return $query;
    }

    /**
     * Screen 1: e-PADS Dashboard / Record List
     */
    public function index(Request $request)
    {
        if ($request->filled('date_from') && $request->filled('date_to')) {
            $request->validate([
                'date_from' => 'date',
                'date_to' => 'date|after_or_equal:date_from',
            ], [
                'date_to.after_or_equal' => 'To Date cannot be earlier than From Date.',
            ]);
        }

        $baseQuery = $this->baseFilteredQuery($request);

        // Compute KPIs from ALL matching filtered records (not just current 5-row page)
        // Draft records are excluded from active totals unless user specifically filtered Status = Draft
        $filteredRecords = (clone $baseQuery)->get();
        $filteringDraftsOnly = strtolower(trim((string) $request->input('status', ''))) === 'draft';
        $kpiPool = $filteringDraftsOnly
            ? $filteredRecords
            : $filteredRecords->filter(fn (Epad $e) => !$e->isDraft());

        $totalRecords = $kpiPool->count();
        $acceptedRecords = $kpiPool->filter(fn (Epad $e) => $e->isAccepted())->count();
        $underEvalRecords = $kpiPool->filter(fn (Epad $e) => $e->isUnderEvaluation())->count();
        $rejectedRecords = $kpiPool->filter(fn (Epad $e) => $e->isRejected())->count();
        $pendingDocsRecords = $kpiPool->filter(fn (Epad $e) => $e->hasPendingDocuments())->count();
        $totalBidAmount = (float) $kpiPool->sum(fn (Epad $e) => (float) ($e->budget ?? 0));

        $stats = [
            'total_count' => $totalRecords,
            'accepted_count' => $acceptedRecords,
            'under_eval_count' => $underEvalRecords,
            'rejected_count' => $rejectedRecords,
            'pending_docs_count' => $pendingDocsRecords,
            'total_bid_amount' => $totalBidAmount,
        ];

        // Optional KPI Card Click Filter
        $cardFilter = $request->input('card_filter');
        $tableQuery = clone $baseQuery;
        if ($cardFilter) {
            switch ($cardFilter) {
                case 'accepted':
                    $tableQuery->where('is_draft', false)->where(function ($q) {
                        $q->where('status', 'like', '%Accepted%')
                          ->orWhere('status', 'like', '%Awarded%')
                          ->orWhere('tender_outcome', 'won');
                    });
                    break;
                case 'under_evaluation':
                case 'under_eval':
                    $tableQuery->where('is_draft', false)->where(function ($q) {
                        $q->where('status', 'like', '%Evaluation%')
                          ->orWhere('status', 'like', '%Pending%')
                          ->orWhere('tender_outcome', 'in_progress');
                    });
                    break;
                case 'rejected':
                    $tableQuery->where('is_draft', false)->where(function ($q) {
                        $q->where('status', 'like', '%Rejected%')
                          ->orWhere('status', 'like', '%Disqualified%')
                          ->orWhere('tender_outcome', 'lost');
                    });
                    break;
                case 'pending_docs':
                    $tableQuery->where('is_draft', false)
                        ->whereDoesntHave('attachments')
                        ->where(function ($q) {
                            $q->whereNull('letter_of_intent_file')
                              ->orWhere('letter_of_intent_file', '');
                        });
                    break;
            }
        }

        // Default sorting: Closing Date newest first
        $epads = $tableQuery
            ->orderByDesc('closing_date')
            ->orderByDesc('id')
            ->paginate(5)
            ->withQueryString();

        $departments = Department::where(function ($q) {
            $q->where('status', 'active')->orWhereNull('status');
        })->orderBy('name')->get();

        $companies = Company::selectable()->get();

        $procurementFilterOptions = [
            'Goods',
            'Works',
            'Services',
            'Petty Purchase',
            'Request for Quotation',
            'Open Competitive Bidding',
        ];

        $canEdit = $this->canEdit();
        $canDelete = $this->canDelete();

        session(['epads.last_list_url' => $request->fullUrl()]);

        return view('epads.index', compact(
            'epads',
            'departments',
            'companies',
            'procurementFilterOptions',
            'stats',
            'cardFilter',
            'canEdit',
            'canDelete'
        ));
    }

    /**
     * Screen 2: Create e-PADS Record Form
     */
    public function create()
    {
        $this->ensureCanEdit();

        $departments = Department::where(function ($q) {
            $q->where('status', 'active')->orWhereNull('status');
        })->orderBy('name')->get();

        $companies = Company::selectable()->get();

        $procurementCategories = Epad::PROCUREMENT_CATEGORIES;
        $procurementMethods = [
            'Petty Purchase',
            'Request for Quotation',
            'Open Competitive Bidding',
            'Single Source / Direct Contracting',
        ];

        $suggestedRefNo = $this->generateNextRefNo();

        return view('epads.create', compact(
            'departments',
            'companies',
            'procurementCategories',
            'procurementMethods',
            'suggestedRefNo'
        ));
    }

    /**
     * Screen 3: View / Print e-PADS Record Details
     */
    public function show(Request $request, Epad $epad)
    {
        $this->syncLegacyAttachment($epad);
        $epad->load(['department', 'company', 'attachments.uploader', 'creator', 'updater']);

        $canEdit = $this->canEdit();
        $canDelete = $this->canDelete();
        $backUrl = session('epads.last_list_url', route('epads.index'));

        ActivityLog::record(
            $request->boolean('print') ? 'print' : 'view',
            'Epad',
            ($request->boolean('print') ? "Printed e-PADS record '" : "Viewed e-PADS record '") . $epad->displayRefNo() . "'",
            $epad
        );

        return view('epads.show', compact('epad', 'canEdit', 'canDelete', 'backUrl'));
    }

    /**
     * Store a new e-PADS record (Save or Save Draft)
     */
    public function store(Request $request)
    {
        $this->ensureCanEdit();

        $isDraft = $request->input('action') === 'draft' || $request->has('save_draft');
        $validated = $this->validateRecord($request, null, $isDraft);

        $epad = new Epad();
        $this->fillRecordAttributes($epad, $validated, $request, $isDraft, true);
        $epad->save();

        $this->handleNewDocumentUploads($request, $epad);

        ActivityLog::record(
            'create',
            'Epad',
            ($isDraft ? "Saved e-PADS draft '" : "Created e-PADS procurement record '") . $epad->displayRefNo() . "'",
            $epad
        );

        $msg = $isDraft
            ? "e-PADS draft saved successfully for Ref # {$epad->displayRefNo()}."
            : "e-PADS procurement record '{$epad->displayRefNo()}' created successfully.";

        return redirect()->route('epads.index')->with('success', $msg);
    }

    /**
     * Screen 4: Edit e-PADS Record Form
     */
    public function edit(Epad $epad)
    {
        $this->ensureCanEdit();

        $this->syncLegacyAttachment($epad);
        $epad->load(['department', 'company', 'attachments']);

        $departments = Department::where(function ($q) {
            $q->where('status', 'active')->orWhereNull('status');
        })->orderBy('name')->get();

        $companies = Company::selectable()->get();

        $procurementCategories = Epad::PROCUREMENT_CATEGORIES;
        $procurementMethods = [
            'Petty Purchase',
            'Request for Quotation',
            'Open Competitive Bidding',
            'Single Source / Direct Contracting',
        ];

        return view('epads.edit', compact(
            'epad',
            'departments',
            'companies',
            'procurementCategories',
            'procurementMethods'
        ));
    }

    /**
     * Update existing e-PADS Record
     */
    public function update(Request $request, Epad $epad)
    {
        $this->ensureCanEdit();

        $isDraft = $request->input('action') === 'draft' || $request->has('save_draft');
        $validated = $this->validateRecord($request, $epad, $isDraft);

        $this->fillRecordAttributes($epad, $validated, $request, $isDraft, false);
        $epad->save();

        // Update existing attachment titles / replacements
        $this->handleExistingAttachmentUpdates($request, $epad);

        // Store newly added documents
        $this->handleNewDocumentUploads($request, $epad);

        // Sync primary LOI legacy fields for backward compatibility
        $this->refreshLegacyLoiColumns($epad);

        ActivityLog::record(
            'update',
            'Epad',
            "Updated e-PADS procurement record '{$epad->displayRefNo()}'",
            $epad
        );

        return redirect()->to(session('epads.last_list_url', route('epads.index')))
            ->with('success', "e-PADS procurement record '{$epad->displayRefNo()}' updated successfully.");
    }

    /**
     * Inline quick Ref # update (legacy compatibility)
     */
    public function updateRef(Request $request, Epad $epad)
    {
        $this->ensureCanEdit();

        $validated = $request->validate([
            'ref_no' => [
                'required',
                'string',
                'max:100',
                Rule::unique('tenders', 'reference_no')->ignore($epad->id),
            ],
        ]);

        $epad->reference_no = trim($validated['ref_no']);
        $epad->tender_no = $epad->reference_no;
        $epad->updated_by = Auth::id();
        $epad->save();

        return back()->with('success', "Reference updated to '{$epad->reference_no}'.");
    }

    /**
     * Inline quick status update (legacy compatibility)
     */
    public function updateStatus(Request $request, Epad $epad)
    {
        $this->ensureCanEdit();

        $rawStatus = (string) $request->input('status', 'Under Evaluation / Pending');
        $epad->is_draft = false;
        if (str_contains(strtolower($rawStatus), 'accept') || str_contains(strtolower($rawStatus), 'award')) {
            $epad->status = 'Accepted / Awarded';
            $epad->tender_outcome = 'won';
        } elseif (str_contains(strtolower($rawStatus), 'reject') || str_contains(strtolower($rawStatus), 'disqualif')) {
            $epad->status = 'Rejected / Disqualified';
            $epad->tender_outcome = 'lost';
        } else {
            $epad->status = 'Under Evaluation / Pending';
            $epad->tender_outcome = 'in_progress';
        }
        $epad->updated_by = Auth::id();
        $epad->save();

        return back()->with('success', "Bid status updated to '{$epad->status}'.");
    }

    /**
     * View attachment inline (authorized users only)
     */
    public function viewAttachment(Epad $epad, EpadAttachment $attachment)
    {
        if ((int) $attachment->epad_id !== (int) $epad->id) {
            abort(404);
        }

        if (!$attachment->fileExists()) {
            return back()->with('error', 'Document file could not be found on server.');
        }

        $fullPath = Storage::disk('public')->exists($attachment->path)
            ? Storage::disk('public')->path($attachment->path)
            : public_path('storage/' . $attachment->path);

        ActivityLog::record(
            'view',
            'EpadAttachment',
            "Viewed document '{$attachment->file_name}' on e-PADS record '{$epad->displayRefNo()}'",
            $epad
        );

        return response()->file($fullPath, [
            'Content-Disposition' => 'inline; filename="' . $attachment->file_name . '"',
        ]);
    }

    /**
     * Download attachment (authorized users only)
     */
    public function downloadAttachment(Epad $epad, EpadAttachment $attachment)
    {
        if ((int) $attachment->epad_id !== (int) $epad->id) {
            abort(404);
        }

        if (!$attachment->fileExists()) {
            return back()->with('error', 'Document file could not be found on server.');
        }

        ActivityLog::record(
            'download',
            'EpadAttachment',
            "Downloaded document '{$attachment->file_name}' from e-PADS record '{$epad->displayRefNo()}'",
            $epad
        );

        return Storage::disk('public')->download($attachment->path, $attachment->file_name);
    }

    /**
     * Delete a single attachment
     */
    public function destroyAttachment(Epad $epad, EpadAttachment $attachment)
    {
        $this->ensureCanEdit();

        if ((int) $attachment->epad_id !== (int) $epad->id) {
            abort(404);
        }

        if ($attachment->path && Storage::disk('public')->exists($attachment->path)) {
            Storage::disk('public')->delete($attachment->path);
        }

        $docTitle = $attachment->title;
        $attachment->delete();

        if ($epad->letter_of_intent_file === $attachment->path) {
            $epad->letter_of_intent_file = null;
            $epad->has_letter_of_intent = false;
            $epad->save();
        }

        $this->refreshLegacyLoiColumns($epad);

        ActivityLog::record(
            'delete',
            'EpadAttachment',
            "Removed document '{$docTitle}' from e-PADS record '{$epad->displayRefNo()}'",
            $epad
        );

        return back()->with('success', "Document '{$docTitle}' removed successfully.");
    }

    /**
     * Download attached Letter of Intent (legacy compatibility)
     */
    public function downloadLoi(Request $request, Epad $epad)
    {
        $this->syncLegacyAttachment($epad);
        $primary = $epad->primaryDocument();
        $inline = $request->boolean('inline');

        if ($primary && $primary->fileExists()) {
            $fullPath = Storage::disk('public')->exists($primary->path)
                ? Storage::disk('public')->path($primary->path)
                : public_path('storage/' . $primary->path);
            if ($inline) {
                return response()->file($fullPath, [
                    'Content-Disposition' => 'inline; filename="' . $primary->file_name . '"',
                ]);
            }
            return response()->download($fullPath, $primary->file_name);
        }

        if ($epad->letter_of_intent_file) {
            $loiPath = $epad->letter_of_intent_file;
            $fullPath = Storage::disk('public')->exists($loiPath)
                ? Storage::disk('public')->path($loiPath)
                : (file_exists(public_path('storage/' . $loiPath)) ? public_path('storage/' . $loiPath) : null);
            if ($fullPath) {
                $dlName = 'Letter_of_Intent_' . ($epad->displayRefNo()) . '.' . (pathinfo($loiPath, PATHINFO_EXTENSION) ?: 'pdf');
                if ($inline) {
                    return response()->file($fullPath, [
                        'Content-Disposition' => 'inline; filename="' . $dlName . '"',
                    ]);
                }
                return response()->download($fullPath, $dlName);
            }
        }

        return back()->with('error', 'No document attachment is available for this record.');
    }

    /**
     * Soft Delete e-PADS record (record stays preserved in database)
     */
    public function destroy(Epad $epad)
    {
        $this->ensureCanDelete();

        $ref = $epad->displayRefNo();
        $epad->updated_by = Auth::id();
        $epad->save();
        $epad->delete();

        ActivityLog::record(
            'delete',
            'Epad',
            "Soft-deleted e-PADS procurement record '{$ref}'",
            $epad
        );

        return redirect()->route('epads.index')->with('success', "e-PADS record '{$ref}' moved to archive (soft-deleted) successfully.");
    }

    public function bulkDestroy(Request $request)
    {
        $this->ensureCanDelete();

        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer',
        ]);

        $ids = array_values(array_unique(array_map('intval', $validated['ids'])));
        $epads = Epad::whereIn('id', $ids)->get();
        if ($epads->isEmpty()) {
            return redirect()->back()->with('error', 'No matching active records found to delete.');
        }

        $refs = [];
        \Illuminate\Support\Facades\DB::transaction(function () use ($epads, &$refs) {
            foreach ($epads as $epad) {
                $refs[] = $epad->displayRefNo();
                $epad->updated_by = Auth::id();
                $epad->save();
                $epad->delete();
            }
        });

        $deletedCount = count($refs);
        ActivityLog::record(
            'delete',
            'Epad',
            "Bulk archived {$deletedCount} e-PADS procurement record(s): " . implode(', ', $refs),
            null
        );

        $redirectTo = trim((string) $request->input('redirect_to', ''));
        if ($redirectTo !== '' && str_starts_with($redirectTo, url('/'))) {
            return redirect($redirectTo)->with('success', "{$deletedCount} selected e-PADS record(s) deleted successfully.");
        }

        return redirect()->route('epads.index')->with('success', "{$deletedCount} selected e-PADS record(s) deleted successfully.");
    }

    /**
     * Legacy reports route redirect to index
     */
    public function reports(Request $request)
    {
        return $this->index($request);
    }

    /**
     * Export filtered e-PADS records (Excel .xlsx, CSV, or Printable PDF View)
     */
    public function exportReports(Request $request)
    {
        $format = strtolower((string) $request->input('format', 'xlsx'));
        $baseQuery = $this->baseFilteredQuery($request);

        $cardFilter = $request->input('card_filter');
        if ($cardFilter) {
            switch ($cardFilter) {
                case 'accepted':
                    $baseQuery->where('is_draft', false)->where(function ($q) {
                        $q->where('status', 'like', '%Accepted%')
                          ->orWhere('status', 'like', '%Awarded%')
                          ->orWhere('tender_outcome', 'won');
                    });
                    break;
                case 'under_evaluation':
                case 'under_eval':
                    $baseQuery->where('is_draft', false)->where(function ($q) {
                        $q->where('status', 'like', '%Evaluation%')
                          ->orWhere('status', 'like', '%Pending%')
                          ->orWhere('tender_outcome', 'in_progress');
                    });
                    break;
                case 'rejected':
                    $baseQuery->where('is_draft', false)->where(function ($q) {
                        $q->where('status', 'like', '%Rejected%')
                          ->orWhere('status', 'like', '%Disqualified%')
                          ->orWhere('tender_outcome', 'lost');
                    });
                    break;
                case 'pending_docs':
                    $baseQuery->where('is_draft', false)
                        ->whereDoesntHave('attachments')
                        ->where(function ($q) {
                            $q->whereNull('letter_of_intent_file')
                              ->orWhere('letter_of_intent_file', '');
                        });
                    break;
            }
        }

        $records = $baseQuery->orderByDesc('closing_date')->orderByDesc('id')->get();

        if ($format === 'pdf' || $format === 'print') {
            return view('epads.export-print', [
                'records' => $records,
                'printedBy' => Auth::user()?->name ?? 'Authorized User',
                'printedAt' => now('Asia/Karachi')->format('d-M-Y h:i A'),
                'autoPrint' => true,
            ]);
        }

        $headers = [
            '#',
            'e-PADS Ref. / Bid ID',
            'Vendor Name',
            'Department Name',
            'Procurement Category',
            'Procurement Method',
            'Items / Work Description',
            'Bid Amount (PKR)',
            'Closing Date & Time (PKT)',
            'Documents',
            'Bid Status',
        ];

        $rows = [];
        $index = 1;
        $totalAmount = 0.0;

        foreach ($records as $record) {
            $bidAmount = (float) ($record->budget ?? 0);
            if (!$record->isDraft()) {
                $totalAmount += $bidAmount;
            }

            $docNames = $record->attachments->pluck('file_name')->filter()->implode(', ');
            if (empty($docNames) && !empty($record->letter_of_intent_file)) {
                $docNames = basename($record->letter_of_intent_file);
            }

            $rows[] = [
                $index++,
                $record->displayRefNo(),
                $record->vendor_name,
                $record->department?->name ?: '—',
                $record->category ?: '—',
                $record->procurement_method ?: '—',
                $record->items_description ?: '—',
                $bidAmount,
                $record->displayClosingDate()?->format('d-M-Y h:i A') ?: '—',
                $docNames ?: 'Pending',
                $record->canonicalStatusLabel(),
            ];
        }

        if ($format === 'csv') {
            $fileName = 'epads_records_' . now('Asia/Karachi')->format('Y_m_d_His') . '.csv';
            return response()->streamDownload(function () use ($headers, $rows) {
                $out = fopen('php://output', 'w');
                fwrite($out, "\xEF\xBB\xBF");
                fputcsv($out, $headers);
                foreach ($rows as $row) {
                    fputcsv($out, $row);
                }
                fclose($out);
            }, $fileName, ['Content-Type' => 'text/csv; charset=UTF-8']);
        }

        $colWidths = [6, 18, 26, 28, 20, 22, 42, 18, 22, 26, 22];
        $summaryRow = [
            'Total: ' . count($records),
            '',
            '',
            '',
            '',
            '',
            'Total Bid Amount (PKR):',
            $totalAmount,
            '',
            '',
            '',
        ];

        $fileName = 'epads_records_' . now('Asia/Karachi')->format('Y_m_d_His') . '.xlsx';
        return SimpleXlsxExporter::download($fileName, $headers, $rows, $colWidths, $summaryRow);
    }

    private function validateRecord(Request $request, ?Epad $epad, bool $isDraft): array
    {
        $refRule = [
            'required',
            'string',
            'max:100',
            Rule::unique('tenders', 'reference_no')->ignore($epad?->id),
        ];

        $refInput = trim((string) $request->input('ref_no', ''));
        $isLegacySameRef = $epad && $refInput === (string) $epad->reference_no;
        if (!$isLegacySameRef) {
            $refRule[] = 'regex:/^EP-\d{4}-\d{4}$/i';
        }

        $attributes = [
            'company_id' => 'Vendor Name',
            'department_id' => 'Department Name',
            'procurement_type' => 'Procurement Type',
            'procurement_method' => 'Procurement Method',
            'ref_no' => 'e-PADS Reference / Bid ID',
            'items_description' => 'Items / Work Description',
            'closing_date' => 'Closing Date & Time',
            'bid_amount' => 'Bid Amount (PKR)',
            'status' => 'Bid Status',
            'award_date' => 'Award Date',
            'awarded_amount' => 'Award Value (PKR)',
            'loi_ref_no' => 'LOI Reference No.',
            'loi_issue_date' => 'LOI Issue Date',
            'work_order_no' => 'Contract / Work Order No.',
            'remarks' => 'Remarks',
            'letter_of_intent_file' => 'Letter of Intent Document',
            'documents.*.file' => 'Supporting Document',
            'documents.*.title' => 'Document Title',
            'new_documents.*.file' => 'Supporting Document',
            'new_documents.*.title' => 'Document Title',
            'replace_files.*' => 'Replacement Document',
            'existing_titles.*' => 'Document Title',
        ];

        if ($isDraft) {
            return $request->validate([
                'ref_no' => $refRule,
                'company_id' => 'nullable|exists:companies,id',
                'department_id' => 'nullable|exists:departments,id',
                'procurement_type' => 'nullable|string|max:100',
                'procurement_method' => 'nullable|string|max:120',
                'items_description' => 'nullable|string',
                'closing_date' => 'nullable|date',
                'bid_amount' => 'nullable|numeric|min:0',
                'status' => 'nullable|string',
                'award_date' => 'nullable|date',
                'awarded_amount' => 'nullable|numeric|min:0',
                'loi_ref_no' => 'nullable|string|max:120',
                'loi_issue_date' => 'nullable|date',
                'work_order_no' => 'nullable|string|max:120',
                'remarks' => 'nullable|string',
                'letter_of_intent_file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,zip|max:10240',
                'documents.*.file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,zip|max:10240',
                'documents.*.title' => 'nullable|string|max:255',
                'new_documents.*.file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,zip|max:10240',
                'new_documents.*.title' => 'nullable|string|max:255',
                'replace_files.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,zip|max:10240',
                'existing_titles.*' => 'nullable|string|max:255',
            ], [
                'ref_no.required' => 'e-PADS Reference / Bid ID is required even for drafts.',
                'ref_no.unique' => 'This e-PADS Reference / Bid ID already exists.',
                'ref_no.regex' => 'e-PADS Reference / Bid ID must follow format EP-YYYY-NNNN (e.g., EP-2026-9842).',
                '*.mimes' => 'Only PDF, DOC, DOCX, JPEG, PNG, and ZIP files are allowed.',
                '*.max' => 'Maximum allowed file size is 10 MB per document.',
            ], $attributes);
        }

        $rawStatus = strtolower((string) $request->input('status', 'Under Evaluation / Pending'));
        $isAccepted = str_contains($rawStatus, 'accept') || str_contains($rawStatus, 'award');

        $rules = [
            'company_id' => 'required|exists:companies,id',
            'department_id' => 'required|exists:departments,id',
            'procurement_type' => 'required|string|max:100',
            'procurement_method' => 'required|string|max:120',
            'ref_no' => $refRule,
            'items_description' => 'required|string',
            'closing_date' => 'required|date',
            'bid_amount' => 'required|numeric|gt:0',
            'status' => 'required|string',
            'award_date' => $isAccepted ? 'required|date' : 'nullable|date',
            'awarded_amount' => $isAccepted ? 'required|numeric|gt:0' : 'nullable|numeric|min:0',
            'loi_ref_no' => $isAccepted
                ? ['required', 'string', 'max:120', Rule::unique('tenders', 'letter_of_intent_ref')->ignore($epad?->id)]
                : 'nullable|string|max:120',
            'loi_issue_date' => $isAccepted ? 'required|date|after_or_equal:award_date' : 'nullable|date',
            'work_order_no' => $isAccepted
                ? ['nullable', 'string', 'max:120', Rule::unique('tenders', 'work_order_no')->ignore($epad?->id)]
                : 'nullable|string|max:120',
            'remarks' => 'nullable|string',
            'letter_of_intent_file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,zip|max:10240',
            'documents.*.file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,zip|max:10240',
            'documents.*.title' => 'nullable|string|max:255',
            'new_documents.*.file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,zip|max:10240',
            'new_documents.*.title' => 'nullable|string|max:255',
            'replace_files.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,zip|max:10240',
            'existing_titles.*' => 'required|string|max:255',
        ];

        $messages = [
            'company_id.required' => 'Vendor Name is required. Please select a registered Vendor.',
            'department_id.required' => 'Department Name is required. Please select a Procuring Department.',
            'procurement_type.required' => 'Procurement Type is required.',
            'procurement_method.required' => 'Procurement Method is required.',
            'ref_no.required' => 'e-PADS Reference / Bid ID is required.',
            'ref_no.unique' => 'This e-PADS Reference / Bid ID already exists.',
            'ref_no.regex' => 'e-PADS Reference / Bid ID must follow format EP-YYYY-NNNN (e.g., EP-2026-9842).',
            'items_description.required' => 'Items / Work Description is required.',
            'closing_date.required' => 'Closing Date & Time is required.',
            'bid_amount.required' => 'Bid Amount (PKR) is required.',
            'bid_amount.gt' => 'Bid Amount (PKR) must be greater than 0.',
            'status.required' => 'Bid Status is required. Please select Under Evaluation / Pending, Accepted / Awarded, or Rejected / Disqualified.',
            'award_date.required' => 'Award Date is required when Bid Status is Accepted / Awarded.',
            'awarded_amount.required' => 'Award Value (PKR) is required when Bid Status is Accepted / Awarded.',
            'awarded_amount.gt' => 'Award Value (PKR) must be greater than 0.',
            'loi_ref_no.required' => 'LOI Reference No. is required when Bid Status is Accepted / Awarded.',
            'loi_ref_no.unique' => 'This LOI Reference No. is already assigned to another record.',
            'loi_issue_date.required' => 'LOI Issue Date is required when Bid Status is Accepted / Awarded.',
            'loi_issue_date.after_or_equal' => 'LOI Issue Date cannot be earlier than Award Date.',
            'work_order_no.unique' => 'This Contract / Work Order No. is already assigned to another record.',
            'existing_titles.*.required' => 'Document Title cannot be empty.',
            'letter_of_intent_file.mimes' => 'Only PDF, DOC, DOCX, JPEG, PNG, and ZIP files are allowed.',
            'letter_of_intent_file.max' => 'Maximum file size is 10 MB.',
            'documents.*.file.mimes' => 'Only PDF, DOC, DOCX, JPEG, PNG, and ZIP files are allowed.',
            'documents.*.file.max' => 'Maximum file size is 10 MB.',
            'new_documents.*.file.mimes' => 'Only PDF, DOC, DOCX, JPEG, PNG, and ZIP files are allowed.',
            'new_documents.*.file.max' => 'Maximum file size is 10 MB.',
            'replace_files.*.mimes' => 'Only PDF, DOC, DOCX, JPEG, PNG, and ZIP files are allowed.',
            'replace_files.*.max' => 'Maximum file size is 10 MB.',
        ];

        $validated = $request->validate($rules, $messages, $attributes);

        // Ensure Award Date >= Closing Date
        if ($isAccepted && !empty($validated['award_date']) && !empty($validated['closing_date'])) {
            $closingDay = Carbon::parse($validated['closing_date'])->startOfDay();
            $awardDay = Carbon::parse($validated['award_date'])->startOfDay();
            if ($awardDay->lt($closingDay)) {
                throw ValidationException::withMessages([
                    'award_date' => 'Award Date cannot be earlier than Closing Date (' . $closingDay->format('d-M-Y') . ').',
                ]);
            }
        }

        // If Award Value differs from Bid Amount, require Remarks explaining reason
        if ($isAccepted && isset($validated['awarded_amount'], $validated['bid_amount'])) {
            if (abs((float) $validated['awarded_amount'] - (float) $validated['bid_amount']) > 0.01 && trim((string) ($validated['remarks'] ?? '')) === '') {
                throw ValidationException::withMessages([
                    'remarks' => 'Award Value differs from Bid Amount — please explain the reason (e.g., discount or negotiation) in Remarks.',
                ]);
            }
        }

        return $validated;
    }

    private function fillRecordAttributes(Epad $epad, array $validated, Request $request, bool $isDraft, bool $isCreating): void
    {
        $refNo = strtoupper(trim($validated['ref_no']));
        $closingAt = !empty($validated['closing_date'])
            ? Carbon::parse($validated['closing_date'], 'Asia/Karachi')
            : now('Asia/Karachi');

        $epad->company_id = $validated['company_id'] ?? $epad->company_id;
        $epad->department_id = $validated['department_id'] ?? $epad->department_id;
        $epad->category = $validated['procurement_type'] ?? ($epad->category ?: 'Goods');
        $epad->procurement_method = $validated['procurement_method'] ?? ($epad->procurement_method ?: 'Petty Purchase');
        $epad->reference_no = $refNo;
        $epad->tender_no = $refNo;

        $desc = trim((string) ($validated['items_description'] ?? ''));
        $epad->title = $desc !== '' ? $desc : ('Draft ' . $refNo);
        $epad->description = $epad->title;

        $epad->closing_date = $closingAt;
        $epad->submission_deadline = $closingAt;
        $epad->opening_date = $closingAt;
        $epad->budget = isset($validated['bid_amount']) ? (float) $validated['bid_amount'] : 0;
        $epad->remarks = $validated['remarks'] ?? null;
        $epad->is_draft = $isDraft;

        $rawStatus = strtolower((string) $request->input('status', 'Under Evaluation / Pending'));
        if ($isDraft) {
            $epad->status = 'Draft';
            $epad->tender_outcome = 'in_progress';
        } elseif (str_contains($rawStatus, 'accept') || str_contains($rawStatus, 'award')) {
            $epad->status = 'Accepted / Awarded';
            $epad->tender_outcome = 'won';
            $epad->award_date = $validated['award_date'] ?? $epad->award_date;
            $epad->award_letter_date = $validated['award_date'] ?? $epad->award_letter_date;
            $epad->awarded_amount = $validated['awarded_amount'] ?? ($validated['bid_amount'] ?? 0);
            $epad->letter_of_intent_ref = $validated['loi_ref_no'] ?? $epad->letter_of_intent_ref;
            $epad->letter_of_intent_date = $validated['loi_issue_date'] ?? $epad->letter_of_intent_date;
            $epad->work_order_no = $validated['work_order_no'] ?? null;
            $epad->contract_no = $validated['work_order_no'] ?? null;
        } elseif (str_contains($rawStatus, 'reject') || str_contains($rawStatus, 'disqualif')) {
            $epad->status = 'Rejected / Disqualified';
            $epad->tender_outcome = 'lost';
            $epad->award_date = null;
            $epad->awarded_amount = null;
            $epad->letter_of_intent_ref = null;
            $epad->letter_of_intent_date = null;
            $epad->work_order_no = null;
        } else {
            $epad->status = 'Under Evaluation / Pending';
            $epad->tender_outcome = 'in_progress';
            $epad->award_date = null;
            $epad->awarded_amount = null;
            $epad->letter_of_intent_ref = null;
            $epad->letter_of_intent_date = null;
            $epad->work_order_no = null;
        }

        $epad->tender_type = 'epad';
        $epad->bidding_procedure = 'single_stage_one_envelope';
        $epad->is_fully_processed = !$isDraft;

        if ($isCreating) {
            $epad->created_by = Auth::id() ?? 1;
        }
        $epad->updated_by = Auth::id() ?? 1;
    }

    private function handleNewDocumentUploads(Request $request, Epad $epad): void
    {
        $userId = Auth::id();

        // Multi-row uploads from Create (`documents[]`) or Edit (`new_documents[]`)
        foreach (['documents', 'new_documents'] as $bagKey) {
            $entries = $request->input($bagKey, []);
            $filesBag = $request->file($bagKey, []);
            if (!is_array($filesBag)) {
                continue;
            }

            foreach ($filesBag as $idx => $fileArr) {
                $uploadedFile = $fileArr['file'] ?? null;
                if (!$uploadedFile || !$uploadedFile->isValid()) {
                    continue;
                }

                $origName = $uploadedFile->getClientOriginalName();
                $ext = strtoupper($uploadedFile->getClientOriginalExtension() ?: 'PDF');
                $sizeBytes = (int) $uploadedFile->getSize();
                $customTitle = trim((string) ($entries[$idx]['title'] ?? ''));
                $title = $customTitle !== '' ? $customTitle : pathinfo($origName, PATHINFO_FILENAME);

                $storedPath = $uploadedFile->store('epad_documents/' . $epad->id, 'public');

                EpadAttachment::create([
                    'epad_id' => $epad->id,
                    'title' => $title,
                    'file_name' => $origName,
                    'file_type' => $ext,
                    'file_size' => $sizeBytes,
                    'path' => $storedPath,
                    'uploaded_by' => $userId,
                ]);
            }
        }

        // Single dropzone upload fallback (`letter_of_intent_file`)
        if ($request->hasFile('letter_of_intent_file')) {
            $file = $request->file('letter_of_intent_file');
            if ($file && $file->isValid()) {
                $origName = $file->getClientOriginalName();
                $ext = strtoupper($file->getClientOriginalExtension() ?: 'PDF');
                $sizeBytes = (int) $file->getSize();
                $storedPath = $file->store('epad_documents/' . $epad->id, 'public');

                EpadAttachment::create([
                    'epad_id' => $epad->id,
                    'title' => $request->input('single_document_title', 'Letter of Intent (LOI)'),
                    'file_name' => $origName,
                    'file_type' => $ext,
                    'file_size' => $sizeBytes,
                    'path' => $storedPath,
                    'uploaded_by' => $userId,
                ]);
            }
        }

        $this->refreshLegacyLoiColumns($epad);
    }

    private function handleExistingAttachmentUpdates(Request $request, Epad $epad): void
    {
        $titles = $request->input('existing_titles', []);
        $replaceFiles = $request->file('replace_files', []);

        foreach ($epad->attachments as $attachment) {
            $changed = false;

            if (is_array($titles) && array_key_exists($attachment->id, $titles)) {
                $newTitle = trim((string) $titles[$attachment->id]);
                if ($newTitle !== '' && $newTitle !== $attachment->title) {
                    $attachment->title = $newTitle;
                    $changed = true;
                }
            }

            if (is_array($replaceFiles) && isset($replaceFiles[$attachment->id]) && $replaceFiles[$attachment->id]->isValid()) {
                $newFile = $replaceFiles[$attachment->id];
                if ($attachment->path && Storage::disk('public')->exists($attachment->path)) {
                    Storage::disk('public')->delete($attachment->path);
                }
                $storedPath = $newFile->store('epad_documents/' . $epad->id, 'public');
                $attachment->file_name = $newFile->getClientOriginalName();
                $attachment->file_type = strtoupper($newFile->getClientOriginalExtension() ?: 'PDF');
                $attachment->file_size = (int) $newFile->getSize();
                $attachment->path = $storedPath;
                $attachment->uploaded_by = Auth::id();
                $attachment->created_at = now();
                $changed = true;
            }

            if ($changed) {
                $attachment->save();
            }
        }
    }

    private function syncLegacyAttachment(Epad $epad): void
    {
        if (empty($epad->letter_of_intent_file)) {
            return;
        }
        if ($epad->attachments()->exists()) {
            return;
        }

        $path = $epad->letter_of_intent_file;
        $size = 0;
        if (Storage::disk('public')->exists($path)) {
            $size = (int) Storage::disk('public')->size($path);
        } elseif (file_exists(public_path('storage/' . $path))) {
            $size = (int) filesize(public_path('storage/' . $path));
        }

        EpadAttachment::create([
            'epad_id' => $epad->id,
            'title' => 'Letter of Intent (LOI)',
            'file_name' => basename($path),
            'file_type' => strtoupper(pathinfo($path, PATHINFO_EXTENSION) ?: 'PDF'),
            'file_size' => $size,
            'path' => $path,
            'uploaded_by' => $epad->created_by,
        ]);
    }

    private function refreshLegacyLoiColumns(Epad $epad): void
    {
        $epad->load('attachments');
        $first = $epad->primaryDocument();
        if ($first) {
            $epad->letter_of_intent_file = $first->path;
            $epad->has_letter_of_intent = true;
        } else {
            $epad->letter_of_intent_file = null;
            $epad->has_letter_of_intent = false;
        }
        $epad->saveQuietly();
    }

    private function generateNextRefNo(): string
    {
        $year = now('Asia/Karachi')->format('Y');
        $prefix = "EP-{$year}-";
        $latest = Epad::withTrashed()
            ->where('reference_no', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('reference_no');

        $nextNum = 9001;
        if ($latest && preg_match('/EP-\d{4}-(\d+)/i', $latest, $m)) {
            $nextNum = ((int) $m[1]) + 1;
        }

        $candidate = $prefix . str_pad((string) $nextNum, 4, '0', STR_PAD_LEFT);
        while (Epad::withTrashed()->where('reference_no', $candidate)->exists()) {
            $nextNum++;
            $candidate = $prefix . str_pad((string) $nextNum, 4, '0', STR_PAD_LEFT);
        }
        return $candidate;
    }
}
