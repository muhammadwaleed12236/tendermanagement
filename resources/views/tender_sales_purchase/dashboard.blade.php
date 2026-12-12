<x-app-layout>
    <style>
        .tsp-page {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(180deg, #dcebfa 0%, #e9f2fc 45%, #f2f7fd 100%);
            min-height: calc(100vh - 64px);
            color: #0b2863;
            padding-bottom: 32px;
        }
        /* Top Royal-Blue Banner */
        .tsp-topbar {
            background: linear-gradient(90deg, #073888 0%, #0d4fb8 55%, #1262d6 100%);
            color: #ffffff;
            padding: 12px 24px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            box-shadow: 0 4px 14px rgba(7, 56, 136, 0.22);
        }
        .tsp-topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .tsp-topbar-title {
            font-size: 21px;
            font-weight: 800;
            margin: 0;
            letter-spacing: -0.01em;
        }
        .tsp-topbar-title span {
            font-weight: 500;
            opacity: 0.92;
        }
        .tsp-top-search {
            display: flex;
            align-items: center;
            background: #ffffff;
            border-radius: 10px;
            height: 38px;
            padding: 0 12px;
            width: 310px;
            max-width: 100%;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
        }
        .tsp-top-search input {
            width: 100%;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            font-size: 13px;
            font-weight: 600;
            color: #0b2863;
            background: transparent;
            padding: 0;
        }
        .tsp-top-search input::placeholder { color: #5b79b0; }

        .tsp-container {
            max-width: 1480px;
            margin: 0 auto;
            padding: 14px 20px 0 20px;
        }

        /* Selector & Action Toolbar */
        .tsp-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            margin-bottom: 12px;
        }
        .tsp-tender-select-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .tsp-tender-select-label {
            font-size: 14px;
            font-weight: 800;
            color: #0b2863;
        }
        .tsp-select {
            height: 38px;
            min-width: 300px;
            padding: 0 12px;
            border-radius: 9px;
            border: 1px solid #9ec0ed;
            background: #ffffff;
            color: #0b2863;
            font-size: 13.5px;
            font-weight: 700;
            box-shadow: 0 2px 6px rgba(11, 40, 99, 0.05);
        }
        .tsp-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 38px;
            padding: 0 15px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            box-shadow: 0 3px 8px rgba(11, 40, 99, 0.14);
            transition: filter 0.15s ease;
        }
        .tsp-btn:hover { filter: brightness(1.06); }
        .tsp-btn-blue { background: linear-gradient(180deg, #1d75f0 0%, #0b50c7 100%); color: #ffffff; }
        .tsp-btn-green { background: linear-gradient(180deg, #1ea32c 0%, #0f7d1c 100%); color: #ffffff; }
        .tsp-btn-purple { background: linear-gradient(180deg, #7c3aed 0%, #5b21b6 100%); color: #ffffff; }
        .tsp-btn-white { background: #ffffff; border-color: #bdd3f0; color: #0b2863; }

        /* Top Tender Info + Contact Grid */
        .tsp-info-grid {
            display: grid;
            grid-template-columns: 2.15fr 1fr;
            gap: 14px;
            margin-bottom: 14px;
        }
        @media (max-width: 1024px) {
            .tsp-info-grid { grid-template-columns: 1fr; }
        }
        .tsp-card {
            background: #ffffff;
            border: 1px solid #cbddf4;
            border-radius: 12px;
            box-shadow: 0 5px 14px rgba(11, 40, 99, 0.06);
            overflow: hidden;
        }
        .tsp-card-head-blue {
            background: linear-gradient(90deg, #0d4bb3 0%, #1665dc 100%);
            color: #ffffff;
            padding: 8px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            font-size: 13.5px;
            font-weight: 700;
        }
        .tsp-card-head-left {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        /* 6 Solid Gradient KPI Cards */
        .tsp-kpi-row {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }
        @media (max-width: 1280px) { .tsp-kpi-row { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 680px) { .tsp-kpi-row { grid-template-columns: repeat(2, minmax(0, 1fr)); } }

        .tsp-kpi-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            border-radius: 11px;
            color: #ffffff;
            box-shadow: 0 5px 14px rgba(11, 40, 99, 0.16);
        }
        .tsp-kpi-1 { background: linear-gradient(135deg, #1b74ef 0%, #0b4dc2 100%); }
        .tsp-kpi-2 { background: linear-gradient(135deg, #19a329 0%, #0c7a1a 100%); }
        .tsp-kpi-3 { background: linear-gradient(135deg, #7c2ae8 0%, #4c11a8 100%); }
        .tsp-kpi-4 { background: linear-gradient(135deg, #f97316 0%, #d95704 100%); }
        .tsp-kpi-5 { background: linear-gradient(135deg, #0891b2 0%, #0e6b85 100%); }
        .tsp-kpi-6 { background: linear-gradient(135deg, #0284c7 0%, #075985 100%); }
        .tsp-kpi-label { font-size: 12px; font-weight: 700; opacity: 0.95; }
        .tsp-kpi-val { font-size: 20px; font-weight: 800; line-height: 1.15; margin-top: 2px; }

        /* 4 Navigation Tabs */
        .tsp-tabs-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: -1px;
            position: relative;
            z-index: 2;
        }
        .tsp-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            border: 1px solid #b8d0ef;
            border-bottom: none;
            background: #eef5fe;
            color: #0b2863;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
        }
        .tsp-tab.active {
            background: linear-gradient(180deg, #1665dc 0%, #0d4bb3 100%);
            border-color: #0d4bb3;
            color: #ffffff;
        }

        /* Data Tables */
        .tsp-table {
            width: 100%;
            border-collapse: collapse;
        }
        .tsp-table thead th {
            background: #e3eefc;
            color: #0b2863;
            font-size: 12px;
            font-weight: 800;
            padding: 8px 10px;
            border-bottom: 1px solid #c5dbf5;
            text-align: center;
        }
        .tsp-table thead th.left, .tsp-table tbody td.left { text-align: left; }
        .tsp-table thead th.right, .tsp-table tbody td.right { text-align: right; }
        .tsp-table tbody td {
            padding: 7px 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0b2863;
            border-bottom: 1px solid #edf3fc;
            text-align: center;
        }
        .tsp-table tfoot td {
            padding: 8px 10px;
            font-size: 13px;
            font-weight: 800;
            color: #0b2863;
            background: #e9f2fc;
        }
        .tsp-pill-green {
            display: inline-block;
            background: #dcfce7;
            color: #0f6e2d;
            border: 1px solid #86efac;
            padding: 3px 12px;
            border-radius: 7px;
            font-weight: 800;
        }
        .tsp-pill-red {
            display: inline-block;
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fca5a5;
            padding: 3px 12px;
            border-radius: 7px;
            font-weight: 800;
        }

        /* Middle & Bottom Grids */
        .tsp-mid-grid {
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            gap: 14px;
            margin-bottom: 14px;
        }
        .tsp-bot-grid {
            display: grid;
            grid-template-columns: 1.25fr 0.75fr 0.9fr;
            gap: 14px;
        }
        @media (max-width: 1180px) {
            .tsp-mid-grid, .tsp-bot-grid { grid-template-columns: 1fr; }
        }
        .tsp-mini-btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 700;
            color: #ffffff;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }
        .tsp-mini-edit { background: #1d75f0; }
        .tsp-mini-del { background: #dc2626; }

        /* Comparison Bar Chart */
        .tsp-chart-area {
            padding: 14px 16px 12px 16px;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            gap: 36px;
            height: 205px;
            border-bottom: 2px solid #9ab9e6;
            margin: 10px 16px 6px 16px;
        }
        .tsp-bar-col {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            width: 110px;
        }
        .tsp-bar-val {
            font-size: 12px;
            font-weight: 800;
            color: #ffffff;
            text-align: center;
            padding-top: 8px;
        }
        .tsp-bar {
            width: 100%;
            border-top-left-radius: 7px;
            border-top-right-radius: 7px;
            min-height: 36px;
            box-shadow: 0 4px 10px rgba(11, 40, 99, 0.15);
        }
        .tsp-bar-blue { background: linear-gradient(180deg, #1b74ef 0%, #0b4dc2 100%); }
        .tsp-bar-green { background: linear-gradient(180deg, #1ea32c 0%, #0d791a 100%); }
        .tsp-chart-labels {
            display: flex;
            justify-content: center;
            gap: 36px;
            padding-bottom: 12px;
            font-size: 12.5px;
            font-weight: 800;
            color: #0b2863;
        }
        .tsp-chart-labels span { width: 110px; text-align: center; }

        @media print {
            .tsp-no-print { display: none !important; }
            .tsp-page { background: #ffffff !important; }
        }
    </style>

    <div class="tsp-page">
        {{-- TOP ROYAL-BLUE BAR --}}
        <div class="tsp-topbar">
            <div class="tsp-topbar-left">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2zM7.17 14.75l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49A1 1 0 0 0 20 4H5.21l-.94-2H1v2h2l3.6 7.59-1.35 2.44C4.52 15.37 5.48 17 7 17h12v-2H7.42c-.14 0-.25-.11-.25-.25z"/>
                </svg>
                <h1 class="tsp-topbar-title">Tender Sales &amp; Purchase <span>– Tender Detail &amp; Records</span></h1>
            </div>

            <form method="GET" action="{{ route('tsp.dashboard') }}" class="tsp-top-search tsp-no-print">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Tender No., Title, Department...">
                <button type="submit" style="background:none;border:none;color:#0b2863;cursor:pointer;display:flex;align-items:center;">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M10 3a7 7 0 1 0 4.39 12.45l4.58 4.58a1 1 0 0 0 1.41-1.41l-4.58-4.58A7 7 0 0 0 10 3zm0 2a5 5 0 1 1 0 10 5 5 0 0 1 0-10z"/></svg>
                </button>
            </form>
        </div>

        <div class="tsp-container">
            {{-- TENDER SELECTOR & TOOLBAR --}}
            <div class="tsp-toolbar tsp-no-print">
                <form method="GET" action="{{ route('tsp.dashboard') }}" class="tsp-tender-select-wrap">
                    <label for="tender_id" class="tsp-tender-select-label">Tender No.</label>
                    <select id="tender_id" name="tender_id" onchange="this.form.submit()" class="tsp-select">
                        @forelse($awardedTenders as $t)
                            <option value="{{ $t->id }}" {{ optional($selectedTender)->id === $t->id ? 'selected' : '' }}>
                                {{ $t->tender_no }} – {{ Str::limit($t->title, 42) }}
                            </option>
                        @empty
                            <option value="">No Awarded Tenders Found</option>
                        @endforelse
                    </select>
                </form>

                <a href="#purchase-section" class="tsp-btn tsp-btn-blue">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M7 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM7.17 14.75l.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03L20.85 5.6A1 1 0 0 0 20 4H5.21l-.94-2H1v2h2l3.6 7.59-1.35 2.44C4.52 15.37 5.48 17 7 17h12v-2H7z"/></svg>
                    <span>Purchase Entry</span>
                </a>
                <a href="#sales-section" class="tsp-btn tsp-btn-green">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M7 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM7.17 14.75l.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03L20.85 5.6A1 1 0 0 0 20 4H5.21l-.94-2H1v2h2l3.6 7.59-1.35 2.44C4.52 15.37 5.48 17 7 17h12v-2H7z"/></svg>
                    <span>Sales Entry</span>
                </a>
                <button type="button" onclick="window.print()" class="tsp-btn tsp-btn-purple">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M6 3h12v4H6V3zm13 6H5a3 3 0 0 0-3 3v5h4v4h12v-4h4v-5a3 3 0 0 0-3-3zm-3 10H8v-5h8v5z"/></svg>
                    <span>Print</span>
                </button>
                <a href="{{ route('tenders.reports') }}" class="tsp-btn tsp-btn-white">
                    <span>&larr; Back to List</span>
                </a>
            </div>

            {{-- TENDER DETAILS & DEPARTMENT CONTACT PERSON --}}
            <div class="tsp-info-grid">
                <div class="tsp-card">
                    <div class="tsp-card-head-blue">
                        <span class="tsp-card-head-left">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm7 1.5L18.5 9H13V3.5z"/></svg>
                            <span>Tender Details (Auto from Tender Management)</span>
                        </span>
                    </div>
                    <table class="tsp-table">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Tender No.</th>
                                <th class="left">Tender Title</th>
                                <th>Department Name</th>
                                <th>Award Date</th>
                                <th>Award Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>{{ $selectedTender->tender_no ?? '—' }}</td>
                                <td class="left">{{ $selectedTender->title ?? '—' }}</td>
                                <td>{{ $selectedTender->department->name ?? '—' }}</td>
                                <td>{{ $selectedTender && $selectedTender->award_date ? \Carbon\Carbon::parse($selectedTender->award_date)->format('d M Y') : '—' }}</td>
                                <td>
                                    <span class="tsp-pill-green">
                                        Rs. {{ number_format((float) ($selectedTender->award_value ?? $selectedTender->budget ?? 0), 0) }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="tsp-card">
                    <div class="tsp-card-head-blue">
                        <span class="tsp-card-head-left">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm0 2c-4.42 0-8 2.24-8 5v2h16v-2c0-2.76-3.58-5-8-5z"/></svg>
                            <span>Department / Contact Person</span>
                        </span>
                    </div>
                    <div style="padding: 12px 16px; font-size: 13px; font-weight: 700; display: grid; gap: 8px;">
                        <div style="display:flex; align-items:center; gap:10px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#1665dc"><path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm0 2c-4.42 0-8 2.24-8 5v2h16v-2c0-2.76-3.58-5-8-5z"/></svg>
                            <span style="min-width:110px;">Contact Person</span>
                            <span>: {{ $selectedTender->contact_person ?? ($selectedTender->department->contact_person ?? '—') }}</span>
                        </div>
                        <div style="display:flex; align-items:center; gap:10px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#1665dc"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/></svg>
                            <span style="min-width:110px;">Contact Number</span>
                            <span>: {{ $selectedTender->contact_number ?? ($selectedTender->department->contact_no ?? '—') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 6 SOLID GRADIENT KPI CARDS --}}
            <div class="tsp-kpi-row">
                <div class="tsp-kpi-box tsp-kpi-1">
                    <svg width="34" height="34" viewBox="0 0 24 24" fill="currentColor"><path d="M7 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM7.17 14.75l.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03L20.85 5.6A1 1 0 0 0 20 4H5.21l-.94-2H1v2h2l3.6 7.59-1.35 2.44C4.52 15.37 5.48 17 7 17h12v-2H7z"/></svg>
                    <div>
                        <div class="tsp-kpi-label">Total Purchase</div>
                        <div class="tsp-kpi-val">Rs. {{ number_format($totalPurchase, 0) }}</div>
                    </div>
                </div>

                <div class="tsp-kpi-box tsp-kpi-2">
                    <svg width="34" height="34" viewBox="0 0 24 24" fill="currentColor"><path d="M7 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM7.17 14.75l.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03L20.85 5.6A1 1 0 0 0 20 4H5.21l-.94-2H1v2h2l3.6 7.59-1.35 2.44C4.52 15.37 5.48 17 7 17h12v-2H7z"/></svg>
                    <div>
                        <div class="tsp-kpi-label">Total Sales (Supply)</div>
                        <div class="tsp-kpi-val">Rs. {{ number_format($totalSales, 0) }}</div>
                    </div>
                </div>

                <div class="tsp-kpi-box tsp-kpi-3">
                    <svg width="34" height="34" viewBox="0 0 24 24" fill="currentColor"><ellipse cx="12" cy="6" rx="7" ry="3"/><path d="M5 10v3c0 1.66 3.13 3 7 3s7-1.34 7-3v-3c-1.5 1.1-4.08 1.8-7 1.8S6.5 11.1 5 10z"/><path d="M5 16v3c0 1.66 3.13 3 7 3s7-1.34 7-3v-3c-1.5 1.1-4.08 1.8-7 1.8s-5.5-.7-7-1.8z"/></svg>
                    <div>
                        <div class="tsp-kpi-label">Vendor Payments</div>
                        <div class="tsp-kpi-val">Rs. {{ number_format($totalVendorPaid, 0) }}</div>
                    </div>
                </div>

                <div class="tsp-kpi-box tsp-kpi-4">
                    <svg width="34" height="34" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 10.41 3.3 3.3-1.42 1.41L11 13.24V7h2v5.41z"/></svg>
                    <div>
                        <div class="tsp-kpi-label">Remaining Payable</div>
                        <div class="tsp-kpi-val">Rs. {{ number_format($remainingPayable, 0) }}</div>
                    </div>
                </div>

                <div class="tsp-kpi-box tsp-kpi-5">
                    <svg width="34" height="34" viewBox="0 0 24 24" fill="currentColor"><path d="M4 19h4v-7H4v7zm6 0h4V5h-4v14zm6 0h4v-10h-4v10z"/></svg>
                    <div>
                        <div class="tsp-kpi-label">Gross Profit</div>
                        <div class="tsp-kpi-val">Rs. {{ number_format($grossProfit, 0) }}</div>
                    </div>
                </div>

                <div class="tsp-kpi-box tsp-kpi-6">
                    <svg width="34" height="34" viewBox="0 0 24 24" fill="currentColor"><path d="M7.5 11A3.5 3.5 0 1 0 7.5 4a3.5 3.5 0 0 0 0 7zm9 9a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7zM5.7 19.7 19.7 5.7l-1.4-1.4L4.3 18.3l1.4 1.4z"/></svg>
                    <div>
                        <div class="tsp-kpi-label">Profit Margin</div>
                        <div class="tsp-kpi-val">{{ $profitMargin !== null ? number_format($profitMargin, 2) . '%' : '-' }}</div>
                    </div>
                </div>
            </div>

            {{-- 4 SECTION TABS --}}
            <div class="tsp-tabs-bar tsp-no-print">
                <button type="button" class="tsp-tab active" onclick="tspSwitchView('all', this)">Purchase (Vendor Wise)</button>
                <button type="button" class="tsp-tab" onclick="tspSwitchView('sales', this)">Sales (Supply to Department)</button>
                <button type="button" class="tsp-tab" onclick="tspSwitchView('summary', this)">Tender Summary</button>
                <button type="button" class="tsp-tab" onclick="tspSwitchView('graphs', this)">Graphs (Sales &amp; Purchase)</button>
            </div>

            @php
                $firstPurchase = $purchases->first();
                $allPurchaseItems = $purchases->flatMap->items;
                $allPayments = $purchases->flatMap->payments;
                $allSalesItems = $sales->flatMap->items;
                $awardValue = (float) ($selectedTender->award_value ?? $selectedTender->budget ?? 0);
                $maxChartVal = max($totalPurchase, $totalSales, 1);
            @endphp

            {{-- MIDDLE ROW: PURCHASE ITEMS + PAYMENT DETAILS --}}
            <div class="tsp-mid-grid" id="purchase-section">
                <div class="tsp-card">
                    <div class="tsp-card-head-blue">
                        <span class="tsp-card-head-left">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M7 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM7.17 14.75l.9-1.63h7.45l3.58-6.49A1 1 0 0 0 20 4H5.21l-.94-2H1v2h2l3.6 7.59L5.25 14.03C4.52 15.37 5.48 17 7 17h12v-2H7z"/></svg>
                            <span>Purchase Items Details (Vendor / Shop Wise)</span>
                        </span>
                        <span style="font-size:11.5px; font-weight:600; opacity:0.95;">
                            Vendor: {{ $firstPurchase->vendor->name ?? '—' }}
                        </span>
                    </div>
                    <table class="tsp-table">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th class="left">Item Description</th>
                                <th>Qty</th>
                                <th>Unit</th>
                                <th class="right">Rate (Rs.)</th>
                                <th class="right">Amount (Rs.)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($allPurchaseItems as $idx => $item)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td class="left">{{ $item->description }}</td>
                                    <td>{{ number_format((float) $item->qty, 0) }}</td>
                                    <td>{{ $item->unit }}</td>
                                    <td class="right">{{ number_format((float) $item->rate, 0) }}</td>
                                    <td class="right">{{ number_format((float) $item->amount, 0) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" style="padding:20px;">No purchase items recorded for this tender yet.</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="right">Total Purchase Amount</td>
                                <td colspan="2" class="right"><span class="tsp-pill-green">Rs. {{ number_format($totalPurchase, 0) }}</span></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="tsp-card">
                    <div class="tsp-card-head-blue">
                        <span class="tsp-card-head-left">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 6H4V8h16v2z"/></svg>
                            <span>Payment Details (Against Purchase)</span>
                        </span>
                    </div>
                    <table class="tsp-table">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Payment Date</th>
                                <th>Mode of Payment</th>
                                <th>Cheque No.</th>
                                <th class="right">Amount (Rs.)</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($allPayments as $idx => $pay)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td>{{ $pay->payment_date ? $pay->payment_date->format('d M Y') : '—' }}</td>
                                    <td>{{ $pay->mode }}</td>
                                    <td>{{ $pay->ref_no ?: '—' }}</td>
                                    <td class="right">{{ number_format((float) $pay->amount, 0) }}</td>
                                    <td>{{ $pay->remarks ?: '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" style="padding:20px;">No vendor payments recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="right">Total Paid</td>
                                <td colspan="2" class="right"><span class="tsp-pill-green">Rs. {{ number_format($totalVendorPaid, 0) }}</span></td>
                            </tr>
                            <tr>
                                <td colspan="4" class="right">Remaining Amount</td>
                                <td colspan="2" class="right"><span class="tsp-pill-red">Rs. {{ number_format($remainingPayable, 0) }}</span></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- BOTTOM ROW: SALES ITEMS + TENDER SUMMARY + BAR CHART --}}
            <div class="tsp-bot-grid">
                <div class="tsp-card" id="sales-section">
                    <div class="tsp-card-head-blue">
                        <span class="tsp-card-head-left">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M7 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM7.17 14.75l.9-1.63h7.45l3.58-6.49A1 1 0 0 0 20 4H5.21l-.94-2H1v2h2l3.6 7.59L5.25 14.03C4.52 15.37 5.48 17 7 17h12v-2H7z"/></svg>
                            <span>Sales Items / Supply Details (To Department)</span>
                        </span>
                    </div>
                    <table class="tsp-table">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th class="left">Item Description</th>
                                <th>Qty</th>
                                <th>Unit</th>
                                <th class="right">Rate (Rs.)</th>
                                <th class="right">Amount (Rs.)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($allSalesItems as $idx => $sItem)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td class="left">{{ $sItem->description }}</td>
                                    <td>{{ number_format((float) $sItem->qty, 0) }}</td>
                                    <td>{{ $sItem->unit }}</td>
                                    <td class="right">{{ number_format((float) $sItem->rate, 0) }}</td>
                                    <td class="right">{{ number_format((float) $sItem->amount, 0) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" style="padding:20px;">No sales / supply items recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="right">Total Sales (Supply) Amount</td>
                                <td colspan="2" class="right"><span class="tsp-pill-green">Rs. {{ number_format($totalSales, 0) }}</span></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="tsp-card" id="summary-section">
                    <div class="tsp-card-head-blue">
                        <span class="tsp-card-head-left">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm7 1.5L18.5 9H13V3.5z"/></svg>
                            <span>Tender Wise Value Summary</span>
                        </span>
                    </div>
                    <table class="tsp-table">
                        <tbody>
                            <tr><td class="left">Award Value (Tender)</td><td class="right">Rs. {{ number_format($awardValue, 0) }}</td></tr>
                            <tr><td class="left">Total Purchase Cost</td><td class="right">Rs. {{ number_format($totalPurchase, 0) }}</td></tr>
                            <tr><td class="left">Total Sales (Supply)</td><td class="right">Rs. {{ number_format($totalSales, 0) }}</td></tr>
                            <tr><td class="left">Total Payment (Vendor)</td><td class="right">Rs. {{ number_format($totalVendorPaid, 0) }}</td></tr>
                            <tr><td class="left">Remaining Payable</td><td class="right">Rs. {{ number_format($remainingPayable, 0) }}</td></tr>
                            <tr style="background:#dcfce7;">
                                <td class="left" style="font-weight:800;">Gross Profit</td>
                                <td class="right" style="font-weight:800; color:#0f6e2d;">Rs. {{ number_format($grossProfit, 0) }}</td>
                            </tr>
                            <tr>
                                <td class="left" style="font-weight:800;">Profit Margin</td>
                                <td class="right" style="font-weight:800;">{{ $profitMargin !== null ? number_format($profitMargin, 2) . '%' : '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="tsp-card" id="graphs-section">
                    <div class="tsp-card-head-blue">
                        <span class="tsp-card-head-left">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M4 19h4v-7H4v7zm6 0h4V5h-4v14zm6 0h4v-10h-4v10z"/></svg>
                            <span>Sales &amp; Purchase Comparison (This Tender)</span>
                        </span>
                    </div>
                    <div class="tsp-chart-area">
                        <div class="tsp-bar-col">
                            <div class="tsp-bar tsp-bar-blue" style="height: {{ round(($totalPurchase / $maxChartVal) * 155) }}px;">
                                <div class="tsp-bar-val">Rs. {{ number_format($totalPurchase, 0) }}</div>
                            </div>
                        </div>
                        <div class="tsp-bar-col">
                            <div class="tsp-bar tsp-bar-green" style="height: {{ round(($totalSales / $maxChartVal) * 155) }}px;">
                                <div class="tsp-bar-val">Rs. {{ number_format($totalSales, 0) }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="tsp-chart-labels">
                        <span>Purchase</span>
                        <span>Sales</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function tspSwitchView(section, btn) {
            document.querySelectorAll('.tsp-tab').forEach(el => el.classList.remove('active'));
            btn.classList.add('active');
            const targetMap = {
                all: 'purchase-section',
                sales: 'sales-section',
                summary: 'summary-section',
                graphs: 'graphs-section'
            };
            const el = document.getElementById(targetMap[section]);
            if (el) el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    </script>
</x-app-layout>