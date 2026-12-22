<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/expenses-module.css') }}">

    @php
        $isDeptMode = !empty($isDepartmentScope);
        $queryStr = http_build_query(request()->only(['scope', 'search', 'date_from', 'date_to', 'cost_centre', 'department_id', 'entry_type']));
        $printUrl = route('expenses.module.cash-flow.print') . ($queryStr ? '?' . $queryStr : '');
        $exportUrl = route('expenses.module.cash-flow.export') . ($queryStr ? '?' . $queryStr : '');
        $resetUrl = $isDeptMode ? route('expenses.module.cash-flow', ['scope' => 'department']) : route('expenses.module.cash-flow');
        $pageTitle = $isDeptMode ? 'Department Daily Expenses' : 'Expenditure & Cash Flow Tracker';
        $pageSub = $isDeptMode ? 'Record Daily Department Expenses, Credits & Real-Time Cost Centre Balance' : 'Detailed Record of Credits, Debits, and Real-Time Balance';
    @endphp

    <div class="dcc-shell" x-data="{
        creditModalOpen: false,
        selectedDeptCostCentre: '',
        editCfModalOpen: false,
        editCfAction: '',
        editCfFormId: '',
        editCfDate: '',
        editCfDeptId: '',
        editCfCostCentre: '',
        editCfAmount: '',
        editCfSource: 'Cash',
        editCfRef: '',
        editCfDesc: '',
        openEditCfModal(row) {
            this.editCfAction = '/expenses-module/cash-flow/' + row.id;
            this.editCfFormId = row.form_id || '';
            this.editCfDate = row.date_raw || '';
            this.editCfDeptId = row.department_id ? String(row.department_id) : '';
            this.editCfCostCentre = (row.cost_centre && row.cost_centre !== '-') ? row.cost_centre : '';
            this.editCfAmount = row.credit > 0 ? row.credit : row.debit;
            this.editCfSource = row.payment_source || 'Cash';
            this.editCfRef = row.reference_no || '';
            this.editCfDesc = row.description || '';
            this.editCfModalOpen = true;
        }
    }">
        <div class="dcc-container">

            @if(session('success'))
                <div class="dcc-alert-success"><span><i class="fa-solid fa-circle-check" style="margin-right:6px;"></i>{{ session('success') }}</span></div>
            @endif
            @if(session('error'))
                <div class="dcc-alert-error"><span><i class="fa-solid fa-circle-exclamation" style="margin-right:6px;"></i>{{ session('error') }}</span></div>
            @endif

            @include('expenses_module.partials.hub_nav', [
                'hubTitle' => $pageTitle,
                'hubSubtitle' => $pageSub,
                'hubIcon' => $isDeptMode ? 'fa-solid fa-building-columns' : 'fa-solid fa-money-bill-transfer',
                'showDeptTools' => true,
            ])

            {{-- Locked Curved-Tab Card (2px solid #1565C0 Blue Border) --}}
            <div class="exp-lock-card">
                <div class="exp-lock-strip">
                    <div class="exp-lock-tab-group">
                        <div class="exp-lock-tab">
                            <span class="exp-lock-tab-ico" aria-hidden="true">
                                <i class="fa-solid {{ $isDeptMode ? 'fa-building' : 'fa-chart-simple' }}"></i>
                            </span>
                            <span>{{ $pageTitle }}</span>
                        </div>
                        <svg class="exp-lock-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>

                    <div class="exp-lock-strip-right">
                        @if($isDeptMode && !empty($canCreate))
                            <button type="button"
                                    @click="$dispatch('open-expense-create', { category: 'department_daily_expenses' })"
                                    class="exp-btn-primary"
                                    style="height:34px;font-size:12.5px;">
                                <i class="fa-solid fa-plus"></i>
                                <span>Add Daily Expense</span>
                            </button>
                        @endif
                        <button type="button" @click="creditModalOpen = true" class="exp-btn-primary" style="height:34px;font-size:12.5px;background:#087A20;border-color:#066119;">
                            <i class="fa-solid fa-plus"></i>
                            <span>Record Inflow (Credit)</span>
                        </button>
                        <a href="{{ $printUrl }}" target="_blank" class="exp-btn-outline" style="height:34px;font-size:12.5px;border-color:#9DC0EC;">
                            <i class="fa-solid fa-print"></i>
                            <span>Print View</span>
                        </a>
                        <a href="{{ $exportUrl }}" class="exp-btn-navy" style="height:34px;font-size:12.5px;">
                            <i class="fa-solid fa-file-excel"></i>
                            <span>Export Excel</span>
                        </a>
                    </div>
                </div>

                {{-- Top 3 Locked Curved-Wave KPI Cards (Ref: 2 Export Data.png) --}}
                <div style="padding:16px 18px 4px;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;">
                    <div class="exp-wave-kpi kpi-green">
                        <div class="exp-wave-kpi-ico" aria-hidden="true">
                            <i class="fa-solid fa-coins"></i>
                        </div>
                        <div class="exp-wave-kpi-body">
                            <div class="exp-wave-kpi-lbl">Total Credit (Inflow)</div>
                            <div class="exp-wave-kpi-val" style="color:#15803D;">{{ number_format($totalCredit, 2) }} <i class="fa-solid fa-arrow-up" style="font-size:15px;"></i></div>
                            <div class="exp-wave-kpi-sub">All Recorded Inflows</div>
                        </div>
                        <svg class="exp-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-wave)"/>
                            <path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-wave2)" fill-opacity="0.7"/>
                        </svg>
                    </div>

                    <div class="exp-wave-kpi kpi-maroon">
                        <div class="exp-wave-kpi-ico" style="background:#DC2626;" aria-hidden="true">
                            <i class="fa-solid fa-circle-arrow-down"></i>
                        </div>
                        <div class="exp-wave-kpi-body">
                            <div class="exp-wave-kpi-lbl">Total Debit (Outflow)</div>
                            <div class="exp-wave-kpi-val" style="color:#991B1B;">{{ number_format($totalDebit, 2) }} <i class="fa-solid fa-arrow-down" style="font-size:15px;"></i></div>
                            <div class="exp-wave-kpi-sub">All Paid Disbursements</div>
                        </div>
                        <svg class="exp-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-wave)"/>
                            <path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-wave2)" fill-opacity="0.7"/>
                        </svg>
                    </div>

                    <div class="exp-wave-kpi kpi-blue">
                        <div class="exp-wave-kpi-ico" aria-hidden="true">
                            <i class="fa-solid fa-scale-balanced"></i>
                        </div>
                        <div class="exp-wave-kpi-body">
                            <div class="exp-wave-kpi-lbl">Current Balance</div>
                            <div class="exp-wave-kpi-val">{{ number_format($currentBalance, 2) }}</div>
                            <div class="exp-wave-kpi-sub">Real-Time Ledger Balance</div>
                        </div>
                        <svg class="exp-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-wave)"/>
                            <path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-wave2)" fill-opacity="0.7"/>
                        </svg>
                    </div>
                </div>

                {{-- Single-Row Search & Filter Toolbar --}}
                <div style="padding:12px 18px 0;">
                    <form method="GET" action="{{ route('expenses.module.cash-flow') }}" id="cf-filter-form" class="exp-cf-filter-grid">
                        @if($isDeptMode)
                            <input type="hidden" name="scope" value="department">
                        @endif
                        <div>
                            <label class="exp-label" style="display:block;margin-bottom:3px;">Global Search</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search description, CC, reference..." class="exp-input">
                        </div>
                        <div>
                            <label class="exp-label" style="display:block;margin-bottom:3px;">From Date</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}" class="exp-input">
                        </div>
                        <div>
                            <label class="exp-label" style="display:block;margin-bottom:3px;">To Date</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}" class="exp-input">
                        </div>
                        <div>
                            <label class="exp-label" style="display:block;margin-bottom:3px;">Cost Center</label>
                            <select name="cost_centre" class="exp-select">
                                <option value="">All</option>
                                @foreach($costCentres as $cc)
                                    @if($cc->code)
                                        <option value="{{ $cc->code }}" {{ request('cost_centre') === $cc->code ? 'selected' : '' }}>{{ $cc->code }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="exp-label" style="display:block;margin-bottom:3px;">Department</label>
                            <select name="department_id" class="exp-select">
                                <option value="">All</option>
                                @foreach($departments as $d)
                                    <option value="{{ $d->id }}" {{ (string) request('department_id') === (string) $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="exp-label" style="display:block;margin-bottom:3px;">Type</label>
                            <select name="entry_type" class="exp-select">
                                <option value="">All</option>
                                <option value="credit" {{ request('entry_type') === 'credit' ? 'selected' : '' }}>Credit (Inflow)</option>
                                <option value="debit" {{ request('entry_type') === 'debit' ? 'selected' : '' }}>Debit (Outflow)</option>
                            </select>
                        </div>
                        <div style="display:flex;gap:6px;white-space:nowrap;">
                            <button type="submit" class="exp-btn-primary">
                                <i class="fa-solid fa-filter"></i><span>Filter</span>
                            </button>
                            <a href="{{ $resetUrl }}" class="exp-btn-outline">
                                <i class="fa-solid fa-rotate-left"></i><span>Reset</span>
                            </a>
                        </div>
                    </form>
                </div>

                {{-- Locked Ledger Table with Form ID & Actions --}}
                <div class="exp-lock-table-wrap">
                    <div class="exp-lock-table-outer">
                        <table class="exp-lock-table">
                            <thead>
                                <tr>
                                    <th style="width:92px;white-space:nowrap;">Form ID</th>
                                    <th>Date</th>
                                    <th>Cost Centre</th>
                                    <th>Department</th>
                                    <th>Description / Particulars</th>
                                    <th>Credit (Inflow)<br>(+)</th>
                                    <th>Debit (Outflow)<br>(-)</th>
                                    <th>Balance</th>
                                    <th style="width:116px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rows as $row)
                                    @php $isCredit = $row['credit'] > 0; @endphp
                                    <tr>
                                        <td style="font-weight:800;color:#0052B4;white-space:nowrap;">{{ $row['form_id'] }}</td>
                                        <td style="white-space:nowrap;">{{ $row['date_formatted'] }}</td>
                                        <td><span class="exp-badge exp-badge-blue">{{ $row['cost_centre'] }}</span></td>
                                        <td><strong>{{ $row['department_name'] }}</strong></td>
                                        <td style="text-align:left;">{{ $row['description'] }}</td>
                                        <td style="font-variant-numeric:tabular-nums;font-weight:800;{{ $isCredit ? 'background:#FDE68A;color:#78350F;' : 'color:#64748B;' }}">
                                            {{ number_format($row['credit'], 2) }}
                                        </td>
                                        <td style="font-variant-numeric:tabular-nums;font-weight:600;color:#991B1B;">
                                            {{ number_format($row['debit'], 2) }}
                                        </td>
                                        <td style="font-variant-numeric:tabular-nums;font-weight:800;color:#0B2863;background:#F0F7FF;">
                                            {{ number_format($row['balance'], 2) }}
                                        </td>
                                        <td style="white-space:nowrap;">
                                            <div class="exp-actions" style="justify-content:center;">
                                                @if(!empty($row['expense_id']))
                                                    @php
                                                        $eCat = $row['expense_category'] ?? 'department_daily_expenses';
                                                        $eId = $row['expense_id'];
                                                    @endphp
                                                    <a href="{{ route('expenses.module.print', [$eCat, $eId]) }}" target="_blank" class="exp-circle-act is-print" title="Print Voucher">
                                                        <i class="fa-solid fa-print"></i>
                                                    </a>
                                                    @if(!empty($canEdit))
                                                        <button type="button"
                                                                class="exp-circle-act is-edit"
                                                                title="Edit Entry"
                                                                @click="$dispatch('open-expense-edit', { category: '{{ $eCat }}', id: {{ $eId }} })">
                                                            <i class="fa-solid fa-pen"></i>
                                                        </button>
                                                    @endif
                                                    @if(!empty($canDelete))
                                                        @if(!empty($isAdmin))
                                                            <form id="del-cf-exp-{{ $row['id'] }}" action="{{ route('expenses.module.destroy', [$eCat, $eId]) }}" method="POST" style="margin:0;display:inline;">
                                                                @csrf
                                                                @method('DELETE')
                                                                @php
                                                                    $delPrompt = 'Are you sure you want to permanently delete ' . addslashes($row['form_id']) . '?';
                                                                    if (!empty($row['cancellation_reason'])) {
                                                                        $delPrompt .= ' User Cancellation Reason: "' . addslashes($row['cancellation_reason']) . '"';
                                                                    }
                                                                @endphp
                                                                <button type="button"
                                                                        class="exp-circle-act is-del"
                                                                        title="Delete Permanently (Admin)"
                                                                        onclick="const f=document.getElementById('del-cf-exp-{{ $row['id'] }}'); if (typeof window.openConfirmDeleteModal === 'function') { window.openConfirmDeleteModal('{{ $delPrompt }}', () => f.submit()); } else if (confirm('{{ $delPrompt }}')) { f.submit(); }">
                                                                    <i class="fa-solid fa-trash-can"></i>
                                                                </button>
                                                            </form>
                                                        @elseif(($row['expense_status'] ?? '') !== 'cancelled')
                                                            @if(($row['expense_status'] ?? '') === 'paid' || ($row['expense_paid'] ?? 0) > 0 || !empty($row['expense_frozen']))
                                                                <button type="button"
                                                                        class="exp-circle-act is-del"
                                                                        title="Reverse / Cancel Entry"
                                                                        onclick="openCfCancelModal('{{ route('expenses.module.cancel', [$eCat, $eId]) }}', '{{ addslashes($row['form_id']) }}')">
                                                                    <i class="fa-solid fa-trash-can"></i>
                                                                </button>
                                                            @else
                                                                <form id="del-cf-exp-{{ $row['id'] }}" action="{{ route('expenses.module.destroy', [$eCat, $eId]) }}" method="POST" style="margin:0;display:inline;">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="button"
                                                                            class="exp-circle-act is-del"
                                                                            title="Delete Entry"
                                                                            onclick="const f=document.getElementById('del-cf-exp-{{ $row['id'] }}'); if (typeof window.openConfirmDeleteModal === 'function') { window.openConfirmDeleteModal('Are you sure you want to delete {{ addslashes($row['form_id']) }}?', () => f.submit()); } else if (confirm('Delete {{ addslashes($row['form_id']) }}?')) { f.submit(); }">
                                                                        <i class="fa-solid fa-trash-can"></i>
                                                                    </button>
                                                                </form>
                                                            @endif
                                                        @endif
                                                    @endif
                                                @else
                                                    <a href="{{ $printUrl }}" target="_blank" class="exp-circle-act is-print" title="Print Statement">
                                                        <i class="fa-solid fa-print"></i>
                                                    </a>
                                                    @if(!empty($canEdit))
                                                        <button type="button"
                                                                class="exp-circle-act is-edit"
                                                                title="Edit Cash Flow Entry"
                                                                @click="openEditCfModal(@js($row))">
                                                            <i class="fa-solid fa-pen"></i>
                                                        </button>
                                                    @endif
                                                    @if(!empty($canDelete))
                                                        <form id="del-cf-row-{{ $row['id'] }}" action="{{ route('expenses.module.cash-flow.destroy', $row['id']) }}" method="POST" style="margin:0;display:inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button"
                                                                    class="exp-circle-act is-del"
                                                                    title="Delete Credit Entry"
                                                                    onclick="const f=document.getElementById('del-cf-row-{{ $row['id'] }}'); if (typeof window.openConfirmDeleteModal === 'function') { window.openConfirmDeleteModal('Are you sure you want to delete {{ addslashes($row['form_id']) }}?', () => f.submit()); } else if (confirm('Delete {{ addslashes($row['form_id']) }}?')) { f.submit(); }">
                                                                <i class="fa-solid fa-trash-can"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="exp-empty">No chronological Cash Flow entries recorded yet. Paid expenses log Debits automatically; use <strong>+ Record Inflow (Credit)</strong> for advances/credits.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if(!empty($rows))
                                <tfoot>
                                    <tr>
                                        <td colspan="5" style="text-align:right;background:#0052B4;color:#FFFFFF;padding-right:16px;">Totals</td>
                                        <td style="background:#DCFCE7;color:#14532D;font-variant-numeric:tabular-nums;">{{ number_format($totalCredit, 2) }}</td>
                                        <td style="background:#FEE2E2;color:#991B1B;font-variant-numeric:tabular-nums;">{{ number_format($totalDebit, 2) }}</td>
                                        <td style="background:#DBEAFE;color:#0B2863;font-variant-numeric:tabular-nums;">{{ number_format($currentBalance, 2) }}</td>
                                        <td style="background:#EEF5FF;"></td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>

        </div>

        {{-- Modal: Record Inflow (Credit) --}}
        <div x-show="creditModalOpen" x-cloak x-transition.opacity class="exp-modal-overlay" @click.self="creditModalOpen = false">
            <div class="exp-modal exp-modal-sm" x-transition>
                <form method="POST" action="{{ route('expenses.module.cash-flow.credit') }}">
                    @csrf
                    <div class="exp-modal-head" style="background:linear-gradient(135deg,#054D14 0%,#087A20 100%);">
                        <h3 class="exp-modal-title">
                            <i class="fa-solid fa-circle-plus"></i>
                            <span>Record Cash Inflow / Advance Credit</span>
                        </h3>
                        <button type="button" class="exp-modal-close" @click="creditModalOpen = false">&times;</button>
                    </div>
                    <div class="exp-modal-body">
                        <div class="exp-form-rows">
                            <div class="exp-form-row">
                                <label class="exp-label">Date <span class="req">*</span></label>
                                <input type="date" name="entry_date" value="{{ now()->toDateString() }}" required class="exp-input">
                            </div>
                            <div class="exp-form-row">
                                <label class="exp-label">Department</label>
                                <select name="department_id"
                                        class="exp-select"
                                        @change="const opt = $event.target.options[$event.target.selectedIndex]; selectedDeptCostCentre = opt ? (opt.dataset.code || '') : '';">
                                    <option value="" data-code="">-- Optional --</option>
                                    @foreach($departments as $d)
                                        <option value="{{ $d->id }}" data-code="{{ $d->code }}">{{ $d->name }} ({{ $d->code }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="exp-form-row">
                                <label class="exp-label">Cost Center</label>
                                <input type="text" name="cost_centre" x-model="selectedDeptCostCentre" placeholder="Auto-filled from Department" class="exp-input">
                            </div>
                            <div class="exp-form-row">
                                <label class="exp-label">Credit Amount (PKR) <span class="req">*</span></label>
                                <input type="number" step="0.01" min="0.01" name="amount" required placeholder="100000.00" class="exp-input">
                            </div>
                            <div class="exp-form-row">
                                <label class="exp-label">Payment Source</label>
                                <select name="payment_source" class="exp-select">
                                    <option value="Cash">Cash</option>
                                    <option value="Online">Online</option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                    <option value="Cheque">Cheque</option>
                                    <option value="Advance / Bank Inflow">Advance / Bank Inflow</option>
                                </select>
                            </div>
                            <div class="exp-form-row">
                                <label class="exp-label">Reference No.</label>
                                <input type="text" name="reference_no" placeholder="Cheque / Ref #" class="exp-input">
                            </div>
                            <div>
                                <label class="exp-label" style="display:block;margin-bottom:4px;">Description / Particulars <span class="req">*</span></label>
                                <textarea name="description" rows="2" required class="exp-textarea" placeholder="e.g. Advance Online Advance Payment Transfer"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="exp-modal-foot">
                        <button type="button" class="exp-btn-outline" @click="creditModalOpen = false">Cancel</button>
                        <button type="submit" class="exp-btn-primary" style="background:#087A20;border-color:#066119;">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Save Credit Entry</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        {{-- Modal: Edit Manual Cash Flow Entry --}}
        <div x-show="editCfModalOpen" x-cloak x-transition.opacity class="exp-modal-overlay" @click.self="editCfModalOpen = false">
            <div class="exp-modal exp-modal-sm" x-transition>
                <form method="POST" :action="editCfAction">
                    @csrf
                    @method('PUT')
                    <div class="exp-modal-head" style="background:linear-gradient(90deg,#0052B4 0%,#0866D9 100%);">
                        <h3 class="exp-modal-title">
                            <i class="fa-solid fa-pen-to-square"></i>
                            <span>Edit Cash Flow Entry (<span x-text="editCfFormId"></span>)</span>
                        </h3>
                        <button type="button" class="exp-modal-close" @click="editCfModalOpen = false">&times;</button>
                    </div>
                    <div class="exp-modal-body">
                        <div class="exp-form-rows">
                            <div class="exp-form-row">
                                <label class="exp-label">Date <span class="req">*</span></label>
                                <input type="date" name="entry_date" x-model="editCfDate" required class="exp-input">
                            </div>
                            <div class="exp-form-row">
                                <label class="exp-label">Department</label>
                                <select name="department_id" x-model="editCfDeptId" class="exp-select"
                                        @change="const opt = $event.target.options[$event.target.selectedIndex]; if (opt && opt.dataset.code) editCfCostCentre = opt.dataset.code;">
                                    <option value="" data-code="">-- Optional --</option>
                                    @foreach($departments as $d)
                                        <option value="{{ $d->id }}" data-code="{{ $d->code }}">{{ $d->name }} ({{ $d->code }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="exp-form-row">
                                <label class="exp-label">Cost Center</label>
                                <input type="text" name="cost_centre" x-model="editCfCostCentre" placeholder="Cost Centre" class="exp-input">
                            </div>
                            <div class="exp-form-row">
                                <label class="exp-label">Amount (PKR) <span class="req">*</span></label>
                                <input type="number" step="0.01" min="0.01" name="amount" x-model="editCfAmount" required class="exp-input">
                            </div>
                            <div class="exp-form-row">
                                <label class="exp-label">Payment Source</label>
                                <select name="payment_source" x-model="editCfSource" class="exp-select">
                                    <option value="Cash">Cash</option>
                                    <option value="Online">Online</option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                    <option value="Cheque">Cheque</option>
                                    <option value="Advance / Bank Inflow">Advance / Bank Inflow</option>
                                </select>
                            </div>
                            <div class="exp-form-row">
                                <label class="exp-label">Reference No.</label>
                                <input type="text" name="reference_no" x-model="editCfRef" placeholder="Cheque / Ref #" class="exp-input">
                            </div>
                            <div>
                                <label class="exp-label" style="display:block;margin-bottom:4px;">Description / Particulars <span class="req">*</span></label>
                                <textarea name="description" rows="2" required x-model="editCfDesc" class="exp-textarea"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="exp-modal-foot">
                        <button type="button" class="exp-btn-outline" @click="editCfModalOpen = false">Cancel</button>
                        <button type="submit" class="exp-btn-primary">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Update Entry</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Include Shared Expense Modal for + Add Daily Expense & Edit Actions --}}
    @include('expenses_module.partials.expense_modal', [
        'categories' => $categories ?? [],
        'departments' => $departments,
        'costCentres' => $costCentres,
        'paymentSources' => $paymentSources ?? [],
        'nextFormIds' => $nextFormIds ?? [],
        'dropdownConfig' => $dropdownConfig ?? [],
        'defaultCategory' => 'department_daily_expenses',
        'autoOpen' => false,
    ])

    {{-- Audited Cancel / Reversal Modal for Non-Admin Paid Entries --}}
    <div id="cfCancelModalOverlay" class="exp-modal-overlay hidden" style="display:none;z-index:99999;" onclick="if(event.target === this) closeCfCancelModal()">
        <div class="exp-modal-panel" style="max-width:480px;">
            <div class="exp-modal-head" style="background:linear-gradient(135deg,#B91C1C,#DC2626);">
                <div class="exp-modal-title"><i class="fa-solid fa-ban" style="margin-right:8px;"></i>Cancel / Reverse Paid Entry</div>
                <button type="button" class="exp-modal-close" onclick="closeCfCancelModal()">&times;</button>
            </div>
            <form id="cfCancelForm" method="POST">
                @csrf
                <div class="exp-modal-body">
                    <p style="font-size:12.5px;color:#475569;margin-top:0;">
                        Paid records require a valid cancellation reason before reversal. Enter your reason for <strong id="cfCancelVoucher"></strong>:
                    </p>
                    <label class="exp-label" style="display:block;margin-bottom:6px;">Cancellation Reason <span class="req">*</span></label>
                    <textarea name="cancellation_reason" id="cfCancelReason" rows="3" required minlength="3" class="exp-textarea" placeholder="Enter reason for deleting / reversing this entry..."></textarea>
                </div>
                <div class="exp-modal-foot">
                    <button type="button" class="exp-btn-outline" onclick="closeCfCancelModal()">Keep Record</button>
                    <button type="submit" class="exp-btn-primary" style="background:#DC2626;">Confirm Reversal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openCfCancelModal(actionUrl, voucherNo) {
            const ov = document.getElementById('cfCancelModalOverlay');
            document.getElementById('cfCancelForm').action = actionUrl;
            document.getElementById('cfCancelVoucher').textContent = voucherNo || '';
            document.getElementById('cfCancelReason').value = '';
            ov.classList.remove('hidden');
            ov.style.display = 'flex';
        }
        function closeCfCancelModal() {
            const ov = document.getElementById('cfCancelModalOverlay');
            ov.classList.add('hidden');
            ov.style.display = 'none';
        }
    </script>
</x-app-layout>
