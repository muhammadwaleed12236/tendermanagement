<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
                'hubIcon' => 'fa-solid fa-chart-column',
            ])

            {{-- Locked Curved-Tab Container (2px solid #1565C0 Blue Border) --}}
            <div class="exp-lock-card">
                <div class="exp-lock-strip">
                    <div class="exp-lock-tab-group">
                        <div class="exp-lock-tab">
                            <span class="exp-lock-tab-ico" aria-hidden="true">
                                <i class="fa-solid fa-chart-column"></i>
                            </span>
                            <span>Dynamic Cost Center Summary</span>
                        </div>
                        <svg class="exp-lock-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>

                    <div class="exp-lock-strip-right">
                        <span class="exp-badge exp-badge-blue" style="padding:5px 12px;font-size:12px;">
                            <i class="fa-regular fa-calendar"></i>
                            <span>As of: {{ $asOfDisplay }}</span>
                        </span>
                    </div>
                </div>

                {{-- Filter & Export Toolbar --}}
                <form method="GET" action="{{ route('expenses.module.cost-center-summary') }}" style="padding:14px 18px;background:#F8FBFF;border-bottom:1.5px solid #B6D4F6;display:flex;flex-wrap:wrap;align-items:flex-end;gap:12px;">
                    <div style="flex:1 1 220px;">
                        <label class="exp-label" style="display:block;margin-bottom:4px;">Cost Centre</label>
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

                    <div style="width:170px;">
                        <label class="exp-label" style="display:block;margin-bottom:4px;">As of Date</label>
                        <input type="date" name="as_of_date" value="{{ $asOfDate }}" class="exp-input" onchange="this.form.submit()">
                    </div>

                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                        <button type="submit" class="exp-btn-primary">
                            <i class="fa-solid fa-filter"></i>
                            <span>Apply Filter</span>
                        </button>
                        <a href="{{ route('expenses.module.cost-center-summary') }}" class="exp-btn-outline">
                            <i class="fa-solid fa-rotate-left"></i>
                            <span>Reset</span>
                        </a>
                        <a href="{{ $printUrl }}" target="_blank" class="exp-btn-navy">
                            <i class="fa-solid fa-print"></i>
                            <span>Print View</span>
                        </a>
                        <a href="{{ $exportUrl }}" class="exp-btn-primary" style="background:#087A20;border-color:#066119;">
                            <i class="fa-solid fa-file-excel"></i>
                            <span>Export</span>
                        </a>
                    </div>
                </form>

                {{-- 3 Locked Curved-Wave Summary Cards --}}
                <div style="padding:16px 18px 4px;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;">
                    <div class="exp-wave-kpi kpi-green">
                        <div class="exp-wave-kpi-ico" aria-hidden="true">
                            <i class="fa-solid fa-coins"></i>
                        </div>
                        <div class="exp-wave-kpi-body">
                            <div class="exp-wave-kpi-lbl">Total Credit</div>
                            <div class="exp-wave-kpi-val" style="color:#15803D;">{{ number_format($totalCredit, 2) }}</div>
                            <div class="exp-wave-kpi-sub">Selected CC Inflows</div>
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
                            <div class="exp-wave-kpi-lbl">Total Debit</div>
                            <div class="exp-wave-kpi-val" style="color:#991B1B;">{{ number_format($totalDebit, 2) }}</div>
                            <div class="exp-wave-kpi-sub">Selected CC Outflows</div>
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
                            <div class="exp-wave-kpi-lbl">Total Net Balance</div>
                            <div class="exp-wave-kpi-val">{{ number_format($netBalance, 2) }}</div>
                            <div class="exp-wave-kpi-sub">Credit &minus; Debit Balance</div>
                        </div>
                        <svg class="exp-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-wave)"/>
                            <path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-wave2)" fill-opacity="0.7"/>
                        </svg>
                    </div>
                </div>

                {{-- Locked Sortable Cost Center Transaction Table --}}
                <div class="exp-lock-table-wrap">
                    <div class="exp-lock-table-outer">
                        <table class="exp-lock-table">
                            <thead>
                                <tr>
                                    <th style="width:66px;">S.N&deg;</th>
                                    <th><a href="{{ $sortLink('date_raw') }}" style="color:inherit;text-decoration:none;">Date <i class="fa-solid fa-sort" style="font-size:10px;opacity:0.7;"></i></a></th>
                                    <th><a href="{{ $sortLink('cost_centre') }}" style="color:inherit;text-decoration:none;">Cost Center <i class="fa-solid fa-sort" style="font-size:10px;opacity:0.7;"></i></a></th>
                                    <th><a href="{{ $sortLink('department_name') }}" style="color:inherit;text-decoration:none;">Department <i class="fa-solid fa-sort" style="font-size:10px;opacity:0.7;"></i></a></th>
                                    <th><a href="{{ $sortLink('description') }}" style="color:inherit;text-decoration:none;">Description / Particulars <i class="fa-solid fa-sort" style="font-size:10px;opacity:0.7;"></i></a></th>
                                    <th><a href="{{ $sortLink('credit') }}" style="color:inherit;text-decoration:none;">Credit (Rs.) <i class="fa-solid fa-sort" style="font-size:10px;opacity:0.7;"></i></a></th>
                                    <th><a href="{{ $sortLink('debit') }}" style="color:inherit;text-decoration:none;">Debit (Rs.) <i class="fa-solid fa-sort" style="font-size:10px;opacity:0.7;"></i></a></th>
                                    <th><a href="{{ $sortLink('balance') }}" style="color:inherit;text-decoration:none;">Balance <i class="fa-solid fa-sort" style="font-size:10px;opacity:0.7;"></i></a></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rows as $idx => $row)
                                    <tr>
                                        <td style="font-weight:700;">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                        <td style="white-space:nowrap;">{{ $row['date_formatted'] }}</td>
                                        <td><span class="exp-badge exp-badge-blue">{{ $row['cost_centre'] }}</span></td>
                                        <td><strong>{{ $row['department_name'] }}</strong></td>
                                        <td>{{ $row['description'] }}</td>
                                        <td style="color:#15803D;font-weight:700;font-variant-numeric:tabular-nums;">{{ number_format($row['credit'], 2) }}</td>
                                        <td style="color:#991B1B;font-weight:600;font-variant-numeric:tabular-nums;">{{ number_format($row['debit'], 2) }}</td>
                                        <td style="font-weight:800;color:#0B2863;background:#F0F7FF;font-variant-numeric:tabular-nums;">{{ number_format($row['balance'], 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="exp-empty">No Cost Center cash flow transactions match the current filter. Paid expenses and inflows populate here automatically.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5" style="text-align:right;background:#0052B4;color:#FFFFFF;font-weight:800;padding-right:16px;">TOTAL</td>
                                    <td style="background:#DCFCE7;color:#14532D;font-weight:800;font-variant-numeric:tabular-nums;">{{ number_format($totalCredit, 2) }}</td>
                                    <td style="background:#FEE2E2;color:#991B1B;font-weight:800;font-variant-numeric:tabular-nums;">{{ number_format($totalDebit, 2) }}</td>
                                    <td style="background:#DBEAFE;color:#0B2863;font-weight:800;font-variant-numeric:tabular-nums;">{{ number_format($netBalance, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
