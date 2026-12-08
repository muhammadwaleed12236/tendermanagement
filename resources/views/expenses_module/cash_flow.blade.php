<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/expenses-module.css') }}">

    @php
        $queryStr = http_build_query(request()->only(['search', 'date_from', 'date_to', 'cost_centre', 'department_id', 'entry_type', 'col_sn', 'col_date', 'col_cc', 'col_dept', 'col_desc']));
        $printUrl = route('expenses.module.cash-flow.print') . ($queryStr ? '?' . $queryStr : '');
        $exportUrl = route('expenses.module.cash-flow.export') . ($queryStr ? '?' . $queryStr : '');
    @endphp

    <div class="dcc-shell" x-data="{ creditModalOpen: false }">
        <div class="dcc-container">

            @if(session('success'))
                <div class="dcc-alert-success"><span>{{ session('success') }}</span></div>
            @endif
            @if(session('error'))
                <div class="dcc-alert-error"><span>{{ session('error') }}</span></div>
            @endif

            @include('expenses_module.partials.hub_nav', [
                'hubTitle' => 'Expenditure & Cash Flow Tracker',
                'hubSubtitle' => 'Master chronological cashbook with credits, debits & real-time running balance',
            ])

            {{-- Main Tracker Card matching PDF 1 Page 5 --}}
            <div class="dcc-card" style="padding:20px;gap:16px;">
                {{-- Header Row --}}
                <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">
                    <div>
                        <h2 style="margin:0;font-size:1.35rem;font-weight:800;color:#111827;letter-spacing:0.01em;">EXPENDITURE &amp; CASH FLOW TRACKER</h2>
                        <div style="font-size:0.82rem;color:#64748b;font-style:italic;margin-top:2px;">Detailed Record of Credits, Debits, and Real-Time Balance</div>
                    </div>
                    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
                        <button type="button" @click="creditModalOpen = true" class="exp-btn-primary" style="background:#087A20;border-color:#066119;">
                            + Record Inflow (Credit)
                        </button>
                        <a href="{{ $printUrl }}" target="_blank" class="exp-btn-outline exp-btn-sm">Print View</a>
                        <a href="{{ $exportUrl }}" class="exp-btn-navy exp-btn-sm">Export Excel</a>
                    </div>
                </div>

                {{-- Top 3 Summary KPI Cards (PDF 1 Page 5) --}}
                <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;">
                    <div style="border:1px solid #cbd5e1;border-radius:10px;overflow:hidden;box-shadow:0 3px 8px rgba(15,23,42,0.05);">
                        <div style="background:#4b7bec;color:#ffffff;text-align:center;padding:7px;font-size:0.78rem;font-weight:800;letter-spacing:0.03em;">TOTAL CREDIT (INFLOW)</div>
                        <div style="background:#f0fdf4;padding:12px;text-align:center;font-size:1.4rem;font-weight:800;color:#065f46;font-variant-numeric:tabular-nums;">
                            {{ number_format($totalCredit, 2) }} <span style="color:#16a34a;">&uarr;</span>
                        </div>
                    </div>

                    <div style="border:1px solid #cbd5e1;border-radius:10px;overflow:hidden;box-shadow:0 3px 8px rgba(15,23,42,0.05);">
                        <div style="background:#c0392b;color:#ffffff;text-align:center;padding:7px;font-size:0.78rem;font-weight:800;letter-spacing:0.03em;">TOTAL DEBIT (OUTFLOW)</div>
                        <div style="background:#fff1f2;padding:12px;text-align:center;font-size:1.4rem;font-weight:800;color:#991b1b;font-variant-numeric:tabular-nums;">
                            {{ number_format($totalDebit, 2) }} <span style="color:#dc2626;">&darr;</span>
                        </div>
                    </div>

                    <div style="border:1px solid #cbd5e1;border-radius:10px;overflow:hidden;box-shadow:0 3px 8px rgba(15,23,42,0.05);">
                        <div style="background:#2f3640;color:#ffffff;text-align:center;padding:7px;font-size:0.78rem;font-weight:800;letter-spacing:0.03em;">CURRENT BALANCE</div>
                        <div style="background:#f8fafc;padding:12px;text-align:center;font-size:1.4rem;font-weight:800;color:#0f172a;font-variant-numeric:tabular-nums;">
                            {{ number_format($currentBalance, 2) }}
                        </div>
                    </div>
                </div>

                {{-- Global Search & Filter Toolbar --}}
                <form method="GET" action="{{ route('expenses.module.cash-flow') }}" id="cf-filter-form" style="display:flex;flex-wrap:wrap;align-items:flex-end;gap:10px;background:#f8fafd;border:1px solid #e2e8f0;border-radius:10px;padding:12px 14px;">
                    <div style="flex:1 1 200px;">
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
                    <div style="display:flex;gap:6px;">
                        <button type="submit" class="exp-btn-primary">Filter</button>
                        <a href="{{ route('expenses.module.cash-flow') }}" class="exp-btn-outline">Reset</a>
                    </div>
                </form>

                {{-- Chronological Cash Flow Table with Column-Level Filters & Highlighted Credits (PDF 1 Page 5) --}}
                <div class="exp-table-wrap">
                    <table class="exp-table" style="border:1px solid #cbd5e1;">
                        <thead>
                            <tr style="background:#111827;color:#ffffff;">
                                <th style="background:#111827;color:#ffffff;text-align:center;width:64px;">S.No.</th>
                                <th style="background:#111827;color:#ffffff;">Date</th>
                                <th style="background:#111827;color:#ffffff;">Cost Center</th>
                                <th style="background:#111827;color:#ffffff;">Department</th>
                                <th style="background:#111827;color:#ffffff;">Description / Particulars</th>
                                <th class="num" style="background:#111827;color:#ffffff;">Credit (Inflow) (+)</th>
                                <th class="num" style="background:#111827;color:#ffffff;">Debit (Outflow) (-)</th>
                                <th class="num" style="background:#111827;color:#ffffff;">Balance</th>
                            </tr>
                            {{-- Column-Level Inline Filter Row --}}
                            <tr style="background:#f1f5f9;">
                                <th style="padding:4px;"><input form="cf-filter-form" type="text" name="col_sn" value="{{ request('col_sn') }}" placeholder="#" class="exp-input" style="height:28px;font-size:0.72rem;text-align:center;"></th>
                                <th style="padding:4px;"><input form="cf-filter-form" type="text" name="col_date" value="{{ request('col_date') }}" placeholder="Filter date" class="exp-input" style="height:28px;font-size:0.72rem;"></th>
                                <th style="padding:4px;"><input form="cf-filter-form" type="text" name="col_cc" value="{{ request('col_cc') }}" placeholder="Filter CC" class="exp-input" style="height:28px;font-size:0.72rem;"></th>
                                <th style="padding:4px;"><input form="cf-filter-form" type="text" name="col_dept" value="{{ request('col_dept') }}" placeholder="Filter dept" class="exp-input" style="height:28px;font-size:0.72rem;"></th>
                                <th style="padding:4px;"><input form="cf-filter-form" type="text" name="col_desc" value="{{ request('col_desc') }}" placeholder="Filter particulars..." class="exp-input" style="height:28px;font-size:0.72rem;"></th>
                                <th colspan="3" style="padding:4px;text-align:right;">
                                    <button form="cf-filter-form" type="submit" class="exp-btn-outline exp-btn-sm" style="height:28px;">Apply Col Filters</button>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rows as $row)
                                @php $isCredit = $row['credit'] > 0; @endphp
                                <tr>
                                    <td style="text-align:center;font-weight:700;">{{ $row['sn'] }}</td>
                                    <td style="white-space:nowrap;">{{ $row['date_formatted'] }}</td>
                                    <td><span class="exp-badge exp-badge-blue">{{ $row['cost_centre'] }}</span></td>
                                    <td><strong>{{ $row['department_name'] }}</strong></td>
                                    <td>{{ $row['description'] }}</td>
                                    <td class="num" style="font-variant-numeric:tabular-nums;font-weight:700;{{ $isCredit ? 'background:#fde68a;color:#78350f;' : 'color:#64748b;' }}">
                                        {{ number_format($row['credit'], 2) }}
                                    </td>
                                    <td class="num" style="font-variant-numeric:tabular-nums;font-weight:600;color:#0f172a;">
                                        {{ number_format($row['debit'], 2) }}
                                    </td>
                                    <td class="num" style="font-variant-numeric:tabular-nums;font-weight:800;color:#0e2443;">
                                        {{ number_format($row['balance'], 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="exp-empty">No chronological Cash Flow entries recorded yet. Paid expenses log Debits automatically; use <strong>+ Record Inflow (Credit)</strong> for advances/credits.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if(!empty($rows))
                        <tfoot>
                            <tr style="background:#f8fafc;font-weight:800;border-top:2px solid #111827;">
                                <td colspan="5" style="text-align:right;padding:10px 14px;">TOTALS</td>
                                <td class="num" style="color:#065f46;font-variant-numeric:tabular-nums;">{{ number_format($totalCredit, 2) }}</td>
                                <td class="num" style="color:#991b1b;font-variant-numeric:tabular-nums;">{{ number_format($totalDebit, 2) }}</td>
                                <td class="num" style="color:#0e2443;font-variant-numeric:tabular-nums;">{{ number_format($currentBalance, 2) }}</td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div>

        </div>

        {{-- Modal: Record Inflow (Credit) --}}
        <div x-show="creditModalOpen" x-cloak x-transition.opacity class="exp-modal-overlay" @click.self="creditModalOpen = false">
            <div class="exp-modal exp-modal-sm" x-transition>
                <form method="POST" action="{{ route('expenses.module.cash-flow.credit') }}">
                    @csrf
                    <div class="exp-modal-head" style="background:linear-gradient(135deg,#054d14 0%,#087A20 100%);">
                        <h3 class="exp-modal-title">Record Cash Inflow / Advance Credit</h3>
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
                                <select name="department_id" class="exp-select">
                                    <option value="">-- Optional --</option>
                                    @foreach($departments as $d)
                                        <option value="{{ $d->id }}">{{ $d->name }} ({{ $d->code }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="exp-form-row">
                                <label class="exp-label">Cost Center</label>
                                <input type="text" name="cost_centre" placeholder="e.g. KA-8914" class="exp-input">
                            </div>
                            <div class="exp-form-row">
                                <label class="exp-label">Credit Amount (PKR) <span class="req">*</span></label>
                                <input type="number" step="0.01" min="0.01" name="amount" required placeholder="100000.00" class="exp-input">
                            </div>
                            <div class="exp-form-row">
                                <label class="exp-label">Payment Source</label>
                                <input type="text" name="payment_source" value="Advance / Bank Inflow" class="exp-input">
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
                        <button type="submit" class="exp-btn-primary" style="background:#087A20;border-color:#066119;">Save Credit Entry</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
