<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/expenses-module.css') }}">

    @php
        $queryStr = http_build_query(request()->only(['cost_centre', 'department_id', 'as_of_date', 'sort_by', 'sort_dir']));
        $printUrl = route('expenses.module.cost-center-summary.print') . ($queryStr ? '?' . $queryStr : '');
        $exportUrl = route('expenses.module.cost-center-summary.export') . ($queryStr ? '?' . $queryStr : '');

        $sortLink = function (string $col) use ($sortBy, $sortDir) {
            $nextDir = ($sortBy === $col && $sortDir === 'asc') ? 'desc' : 'asc';
            return route('expenses.module.cost-center-summary', array_merge(request()->query(), ['sort_by' => $col, 'sort_dir' => $nextDir]));
        };
    @endphp

    <div class="dcc-shell">
        <div class="dcc-container">

            @include('expenses_module.partials.hub_nav', [
                'hubTitle' => 'Dynamic Cost Center Summary',
                'hubSubtitle' => 'Isolate financial inflows, outflows, and net balances for a specific Cost Center and Department.',
            ])

            {{-- Main Cost Center Container matching PDF 1 Page 4 --}}
            <div class="dcc-card" style="overflow:hidden;border:1px solid #cbd5e1;">
                {{-- Top Dark Navy Banner --}}
                <div style="background:#0e2443;color:#ffffff;padding:14px 20px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        <h2 style="margin:0;font-size:1.15rem;font-weight:800;letter-spacing:0.03em;text-transform:uppercase;">DYNAMIC COST CENTER SUMMARY</h2>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.22);padding:5px 12px;border-radius:8px;font-size:0.8rem;font-weight:700;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>As of {{ $asOfDisplay }}</span>
                    </div>
                </div>

                {{-- Filter & Export Toolbar --}}
                <form method="GET" action="{{ route('expenses.module.cost-center-summary') }}" style="padding:14px 20px;background:#f8fafd;border-bottom:1px solid #e2e8f0;display:flex;flex-wrap:wrap;align-items:flex-end;gap:12px;">
                    <div style="flex:1 1 220px;">
                        <label class="exp-label" style="display:block;margin-bottom:4px;">Select / Enter Cost Center</label>
                        <input type="text"
                               name="cost_centre"
                               list="cc-master-options"
                               value="{{ $selectedCostCentre }}"
                               placeholder="All Cost Centers (e.g. KA-8914, CC-101)"
                               class="exp-input">
                        <datalist id="cc-master-options">
                            @foreach($costCentres as $cc)
                                @if($cc->code)
                                    <option value="{{ $cc->code }}">{{ $cc->code }} — {{ $cc->name }}</option>
                                @endif
                            @endforeach
                        </datalist>
                    </div>

                    <div style="flex:1 1 220px;">
                        <label class="exp-label" style="display:block;margin-bottom:4px;">Department</label>
                        <select name="department_id" class="exp-select" onchange="this.form.submit()">
                            <option value="">All Departments</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ (string) $selectedDepartmentId === (string) $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }}@if($dept->code) ({{ $dept->code }})@endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="width:165px;">
                        <label class="exp-label" style="display:block;margin-bottom:4px;">As of Date</label>
                        <input type="date" name="as_of_date" value="{{ $asOfDate }}" class="exp-input" onchange="this.form.submit()">
                    </div>

                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                        <button type="submit" class="exp-btn-primary">Apply Filter</button>
                        <a href="{{ route('expenses.module.cost-center-summary') }}" class="exp-btn-outline">Reset</a>
                        <a href="{{ $printUrl }}" target="_blank" class="exp-btn-navy">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            <span>Print View</span>
                        </a>
                        <a href="{{ $exportUrl }}" class="exp-btn-primary" style="background:#087A20;border-color:#066119;">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Export</span>
                        </a>
                    </div>
                </form>

                {{-- 3 Summary Cards: Selected CC Total Credit (Blue), Total Debit (Green), Net Balance (Purple) --}}
                <div style="padding:18px 20px;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;background:#ffffff;">
                    <div style="border:1.5px solid #93c5fd;border-radius:10px;overflow:hidden;">
                        <div style="background:#0755B8;color:#ffffff;padding:8px 12px;font-size:0.8rem;font-weight:800;display:flex;align-items:center;justify-content:center;gap:6px;">
                            <span>Selected CC Total Credit</span>
                        </div>
                        <div style="padding:14px 12px;text-align:center;font-size:1.5rem;font-weight:800;color:#0e2443;font-variant-numeric:tabular-nums;">
                            {{ number_format($totalCredit, 2) }}
                        </div>
                    </div>

                    <div style="border:1.5px solid #86efac;border-radius:10px;overflow:hidden;">
                        <div style="background:#087A20;color:#ffffff;padding:8px 12px;font-size:0.8rem;font-weight:800;display:flex;align-items:center;justify-content:center;gap:6px;">
                            <span>Selected CC Total Debit</span>
                        </div>
                        <div style="padding:14px 12px;text-align:center;font-size:1.5rem;font-weight:800;color:#0e2443;font-variant-numeric:tabular-nums;">
                            {{ number_format($totalDebit, 2) }}
                        </div>
                    </div>

                    <div style="border:1.5px solid #d8b4fe;border-radius:10px;overflow:hidden;">
                        <div style="background:#52008F;color:#ffffff;padding:8px 12px;font-size:0.8rem;font-weight:800;display:flex;align-items:center;justify-content:center;gap:6px;">
                            <span>Selected CC Net Balance</span>
                        </div>
                        <div style="padding:14px 12px;text-align:center;font-size:1.5rem;font-weight:800;color:#0e2443;font-variant-numeric:tabular-nums;">
                            {{ number_format($netBalance, 2) }}
                        </div>
                    </div>
                </div>

                {{-- Sortable Cost Center Transaction Table with TOTAL Footer --}}
                <div class="exp-table-wrap" style="padding:0 20px 20px;">
                    <table class="exp-table" style="border:1px solid #cbd5e1;border-radius:8px;overflow:hidden;">
                        <thead>
                            <tr style="background:#0e2443;color:#ffffff;">
                                <th style="background:#0e2443;color:#ffffff;text-align:center;width:62px;">S.N&deg;</th>
                                <th style="background:#0e2443;color:#ffffff;"><a href="{{ $sortLink('date_raw') }}" style="color:#ffffff;text-decoration:none;">Date &#8597;</a></th>
                                <th style="background:#0e2443;color:#ffffff;"><a href="{{ $sortLink('cost_centre') }}" style="color:#ffffff;text-decoration:none;">Cost Center &#8597;</a></th>
                                <th style="background:#0e2443;color:#ffffff;"><a href="{{ $sortLink('department_name') }}" style="color:#ffffff;text-decoration:none;">Department &#8597;</a></th>
                                <th style="background:#0e2443;color:#ffffff;"><a href="{{ $sortLink('description') }}" style="color:#ffffff;text-decoration:none;">Description / Particulars &#8597;</a></th>
                                <th class="num" style="background:#0e2443;color:#ffffff;"><a href="{{ $sortLink('credit') }}" style="color:#ffffff;text-decoration:none;">Credit (Rs.) &#8597;</a></th>
                                <th class="num" style="background:#0e2443;color:#ffffff;"><a href="{{ $sortLink('debit') }}" style="color:#ffffff;text-decoration:none;">Debit (Rs.) &#8597;</a></th>
                                <th class="num" style="background:#0e2443;color:#ffffff;"><a href="{{ $sortLink('balance') }}" style="color:#ffffff;text-decoration:none;">Balance &#8597;</a></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rows as $idx => $row)
                                <tr>
                                    <td style="text-align:center;font-weight:700;">{{ $idx + 1 }}</td>
                                    <td style="white-space:nowrap;">{{ $row['date_formatted'] }}</td>
                                    <td><span class="exp-badge exp-badge-blue">{{ $row['cost_centre'] }}</span></td>
                                    <td><strong>{{ $row['department_name'] }}</strong></td>
                                    <td>{{ $row['description'] }}</td>
                                    <td class="num" style="font-variant-numeric:tabular-nums;color:#0755B8;font-weight:700;">{{ number_format($row['credit'], 2) }}</td>
                                    <td class="num" style="font-variant-numeric:tabular-nums;color:#0e2443;font-weight:600;">{{ number_format($row['debit'], 2) }}</td>
                                    <td class="num" style="font-variant-numeric:tabular-nums;font-weight:800;color:#0e2443;">{{ number_format($row['balance'], 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="exp-empty">No Cost Center cash flow transactions match the current filter. Paid expenses and inflows populate here automatically.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr style="background:#0e2443;color:#ffffff;font-weight:800;">
                                <td colspan="5" style="text-align:right;padding:11px 14px;font-size:0.85rem;color:#ffffff;">TOTAL</td>
                                <td class="num" style="padding:11px 14px;background:#087A20;color:#ffffff;font-variant-numeric:tabular-nums;">{{ number_format($totalCredit, 2) }}</td>
                                <td class="num" style="padding:11px 14px;background:#b91c1c;color:#ffffff;font-variant-numeric:tabular-nums;">{{ number_format($totalDebit, 2) }}</td>
                                <td class="num" style="padding:11px 14px;background:#1e3a8a;color:#ffffff;font-variant-numeric:tabular-nums;">{{ number_format($netBalance, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
