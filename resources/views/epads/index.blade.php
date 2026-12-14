<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .ep-page,
        .ep-page * {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .ep-page {
            background: #F4F7FB;
            min-height: calc(100vh - 64px);
            padding: 16px 18px 32px;
        }
        .ep-shell {
            max-width: 1320px;
            margin: 0 auto;
            background: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
        }

        /* Master Layered Blue-Wave Header Banner */
        .ep-banner {
            position: relative;
            overflow: hidden;
            background: linear-gradient(105deg, #003A9B 0%, #0052B4 58%, #0284C7 100%);
            padding: 14px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .ep-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            width: 380px;
            opacity: 0.35;
            pointer-events: none;
        }
        .ep-banner-left {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 2;
        }
        .ep-banner-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.16);
            border: 1.5px solid rgba(255, 255, 255, 0.42);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .ep-banner-title {
            margin: 0;
            font-size: 21px;
            font-weight: 800;
            color: #FFFFFF;
            line-height: 1.2;
        }
        .ep-banner-sub {
            margin: 2px 0 0;
            font-size: 12px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.88);
        }
        .ep-btn-create {
            position: relative;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 36px;
            padding: 0 16px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.14);
            border: 1.5px solid rgba(255, 255, 255, 0.52);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: background 0.15s ease;
            white-space: nowrap;
        }
        .ep-btn-create:hover {
            background: rgba(255, 255, 255, 0.24);
            color: #FFFFFF;
        }

        .ep-body {
            padding: 16px 18px 18px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        /* 6 KPI Summary Cards */
        .ep-kpi-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 10px;
        }
        .ep-kpi-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            border: 1px solid #E2E8F0;
            text-decoration: none;
            transition: transform 0.14s ease, box-shadow 0.14s ease;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }
        .ep-kpi-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(15, 23, 42, 0.08);
        }
        .ep-kpi-card.is-active {
            outline: 2px solid #0052B4;
            outline-offset: 1px;
        }
        .ep-kpi-blue { background: linear-gradient(135deg, #EFF6FF 0%, #FFFFFF 100%); border-color: #93C5FD; }
        .ep-kpi-green { background: linear-gradient(135deg, #ECFDF5 0%, #FFFFFF 100%); border-color: #86EFAC; }
        .ep-kpi-amber { background: linear-gradient(135deg, #FFFBEB 0%, #FFFFFF 100%); border-color: #FCD34D; }
        .ep-kpi-red { background: linear-gradient(135deg, #FEF2F2 0%, #FFFFFF 100%); border-color: #FCA5A5; }
        .ep-kpi-purple { background: linear-gradient(135deg, #F5F3FF 0%, #FFFFFF 100%); border-color: #C4B5FD; }
        .ep-kpi-teal { background: linear-gradient(135deg, #ECFEFF 0%, #FFFFFF 100%); border-color: #67E8F9; }

        .ep-kpi-icon {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            flex-shrink: 0;
        }
        .ep-kpi-blue .ep-kpi-icon { background: linear-gradient(135deg, #1D4ED8 0%, #0284C7 100%); }
        .ep-kpi-green .ep-kpi-icon { background: linear-gradient(135deg, #16A34A 0%, #22C55E 100%); }
        .ep-kpi-amber .ep-kpi-icon { background: linear-gradient(135deg, #D97706 0%, #F59E0B 100%); }
        .ep-kpi-red .ep-kpi-icon { background: linear-gradient(135deg, #DC2626 0%, #EF4444 100%); }
        .ep-kpi-purple .ep-kpi-icon { background: linear-gradient(135deg, #6D28D9 0%, #8B5CF6 100%); }
        .ep-kpi-teal .ep-kpi-icon { background: linear-gradient(135deg, #0E7490 0%, #06B6D4 100%); }

        .ep-kpi-label {
            font-size: 11px;
            font-weight: 700;
            color: #334155;
            line-height: 1.25;
        }
        .ep-kpi-val {
            font-size: 21px;
            font-weight: 800;
            line-height: 1.15;
            margin-top: 2px;
        }
        .ep-kpi-blue .ep-kpi-val { color: #0F172A; }
        .ep-kpi-green .ep-kpi-val { color: #166534; }
        .ep-kpi-amber .ep-kpi-val { color: #B45309; }
        .ep-kpi-red .ep-kpi-val { color: #B91C1C; }
        .ep-kpi-purple .ep-kpi-val { color: #1E1B4B; }
        .ep-kpi-teal .ep-kpi-val { color: #0F172A; font-size: 18px; }

        /* Curved-Tab Section Card */
        .ep-section {
            border: 1.5px solid #BFDBFE;
            border-radius: 12px;
            background: #FFFFFF;
            overflow: visible;
        }
        .ep-section-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #EFF5FF;
            border-bottom: 1.5px solid #BFDBFE;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            min-height: 38px;
            padding-right: 12px;
        }
        .ep-section-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 700;
            padding: 8px 28px 8px 16px;
            border-top-left-radius: 10px;
            border-bottom-right-radius: 26px;
        }

        /* Filter Form */
        .ep-filter-body {
            padding: 12px 14px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .ep-filter-row {
            display: grid;
            grid-template-columns: 1.25fr 1.25fr 1fr 1fr 0.95fr 0.95fr;
            gap: 10px;
        }
        .ep-field label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            color: #1E293B;
            margin-bottom: 4px;
        }
        .ep-input,
        .ep-select {
            width: 100%;
            height: 34px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            padding: 0 10px;
            font-size: 12.5px;
            font-weight: 500;
            color: #0F172A;
            background-color: #FFFFFF;
            outline: none;
        }
        .ep-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            padding-right: 28px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23334155' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 9px center;
            cursor: pointer;
        }
        .ep-input:focus,
        .ep-select:focus {
            border-color: #0052B4;
            box-shadow: 0 0 0 3px rgba(0, 82, 180, 0.12);
        }

        .ep-search-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .ep-search-wrap {
            position: relative;
            flex: 1;
        }
        .ep-search-wrap svg {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748B;
            pointer-events: none;
        }
        .ep-search-input {
            width: 100%;
            height: 35px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            padding: 0 12px 0 34px;
            font-size: 12.5px;
            color: #0F172A;
            outline: none;
        }
        .ep-search-input:focus {
            border-color: #0052B4;
            box-shadow: 0 0 0 3px rgba(0, 82, 180, 0.12);
        }
        .ep-btn-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 35px;
            padding: 0 18px;
            border-radius: 7px;
            border: 1px solid #CBD5E1;
            background: #F8FAFC;
            color: #0F172A;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }
        .ep-btn-reset:hover { background: #E2E8F0; }
        .ep-btn-search {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 35px;
            padding: 0 22px;
            border-radius: 7px;
            border: none;
            background: linear-gradient(180deg, #1E6BE3 0%, #0052B4 100%);
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(0, 82, 180, 0.22);
        }
        .ep-btn-search:hover { background: linear-gradient(180deg, #1D5ED6 0%, #004396 100%); }

        /* Export Dropdown Button */
        .ep-export-wrap {
            position: relative;
        }
        .ep-btn-export {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 30px;
            padding: 0 14px;
            border-radius: 7px;
            border: 1px solid #15803D;
            background: linear-gradient(180deg, #22C55E 0%, #16A34A 100%);
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
        }
        .ep-export-menu {
            position: absolute;
            right: 0;
            top: calc(100% + 5px);
            width: 190px;
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            border-radius: 9px;
            box-shadow: 0 12px 26px rgba(15, 23, 42, 0.14);
            padding: 5px;
            z-index: 40;
        }
        .ep-export-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            color: #1E293B;
            text-decoration: none;
        }
        .ep-export-item:hover {
            background: #EFF6FF;
            color: #0052B4;
        }

        /* Locked Record List Table */
        .ep-table-wrap {
            padding: 12px 14px 14px;
        }
        .ep-table-scroll {
            overflow-x: auto;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
        }
        .ep-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1060px;
        }
        .ep-table thead th {
            background: #E3F2FD;
            color: #111827;
            font-size: 12px;
            font-weight: 700;
            padding: 8px 9px;
            border: 1px solid #CBD5E1;
            text-align: center;
            vertical-align: middle;
            line-height: 1.25;
        }
        .ep-table tbody td {
            background: #FFFFFF;
            color: #111827;
            font-size: 12px;
            font-weight: 500;
            padding: 8px 9px;
            border: 1px solid #CBD5E1;
            vertical-align: middle;
        }
        .ep-table tbody tr:hover td {
            background: #F8FAFC;
        }
        .ep-ref-link {
            color: #0B5ED7;
            font-weight: 700;
            text-decoration: underline;
            text-underline-offset: 2px;
            white-space: nowrap;
        }
        .ep-ref-link:hover { color: #003A9B; }

        /* Document link & icon in column 9 */
        .ep-doc-cell {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            justify-content: center;
        }
        .ep-doc-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 2px 5px;
            border-radius: 4px;
            font-size: 9.5px;
            font-weight: 800;
            color: #FFFFFF;
            letter-spacing: 0.02em;
        }
        .ep-doc-pdf { background: #DC2626; }
        .ep-doc-zip { background: #D97706; }
        .ep-doc-doc { background: #2563EB; }
        .ep-doc-name {
            color: #0B5ED7;
            font-weight: 600;
            font-size: 11.5px;
            text-decoration: underline;
            max-width: 105px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            display: inline-block;
        }
        .ep-doc-dl {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #0284C7;
            width: 22px;
            height: 22px;
            border-radius: 5px;
        }
        .ep-doc-dl:hover { background: #E0F2FE; }

        /* Status Badges */
        .ep-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.2;
            white-space: nowrap;
        }
        .ep-st-accepted { background: #ECFDF5; color: #166534; border: 1px solid #86EFAC; }
        .ep-st-pending { background: #FFFBEB; color: #B45309; border: 1px solid #FDE68A; }
        .ep-st-rejected { background: #FEF2F2; color: #B91C1C; border: 1px solid #FECACA; }
        .ep-st-draft { background: #EEF2FF; color: #3730A3; border: 1px solid #C7D2FE; }

        /* Circular Action Buttons (Locked Global Standard) */
        .ep-actions-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .ep-act-btn {
            width: 28px;
            height: 28px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.12s ease;
        }
        .ep-act-btn:hover { transform: scale(1.06); }
        .ep-act-view { background: #E8F5E9; color: #2E7D32; border-color: #C8E6C9; }
        .ep-act-edit { background: #FFF8E1; color: #F57F17; border-color: #FFECB3; }
        .ep-act-del { background: #FFEBEE; color: #C62828; border-color: #FFCDD2; }

        /* Pagination Bar (Locked Page 12 Design) */
        .ep-pagi-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 12px;
        }
        .ep-pagi-info {
            font-size: 12.5px;
            font-weight: 500;
            color: #334155;
        }
        .ep-pagi-btns {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .ep-pg-btn {
            min-width: 30px;
            height: 30px;
            padding: 0 8px;
            border-radius: 6px;
            border: 1px solid #CBD5E1;
            background: #FFFFFF;
            color: #1E293B;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }
        .ep-pg-btn:hover:not(.is-disabled):not(.is-active) { background: #F1F5F9; }
        .ep-pg-btn.is-active {
            background: #1565C0;
            border-color: #1565C0;
            color: #FFFFFF;
        }
        .ep-pg-btn.is-disabled {
            color: #94A3B8;
            background: #F8FAFC;
            pointer-events: none;
        }

        .ep-alert {
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
        }
        .ep-alert-ok { background: #ECFDF5; border: 1px solid #86EFAC; color: #166534; }
        .ep-alert-err { background: #FEF2F2; border: 1px solid #FCA5A5; color: #991B1B; }

        @media (max-width: 1180px) {
            .ep-kpi-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .ep-filter-row { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (max-width: 680px) {
            .ep-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .ep-filter-row { grid-template-columns: 1fr; }
            .ep-search-row { flex-direction: column; align-items: stretch; }
        }
    </style>

    <div class="ep-page" x-data="{ exportOpen: false }">
        <div class="ep-shell">

            <!-- Master Layered Blue-Wave Banner -->
            <div class="ep-banner">
                <svg class="ep-banner-wave" viewBox="0 0 400 110" preserveAspectRatio="none">
                    <path d="M90,110 C170,40 250,95 400,15 L400,110 Z" fill="#38BDF8" opacity="0.45"/>
                    <path d="M160,110 C240,55 310,85 400,35 L400,110 Z" fill="#FFFFFF" opacity="0.22"/>
                </svg>
                <div class="ep-banner-left">
                    <div class="ep-banner-icon">
                        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="ep-banner-title">e-PADS Procurement Records</h1>
                        <p class="ep-banner-sub">Manage, search and track all e-PADS bid submissions</p>
                    </div>
                </div>
                @if($canEdit)
                    <a href="{{ route('epads.create') }}" class="ep-btn-create">
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        <span>Create e-PADS</span>
                    </a>
                @endif
            </div>

            <div class="ep-body">
                @if(session('success'))
                    <div class="ep-alert ep-alert-ok">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="ep-alert ep-alert-err">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="ep-alert ep-alert-err">{{ $errors->first() }}</div>
                @endif

                <!-- 6 KPI Summary Cards (All Filtered Records) -->
                <div class="ep-kpi-grid">
                    <a href="{{ route('epads.index', array_filter(request()->except(['card_filter', 'page']))) }}"
                       class="ep-kpi-card ep-kpi-blue {{ empty($cardFilter) ? '' : '' }}">
                        <div class="ep-kpi-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2L2 7l10 5 10-5-10-5zM2 12l10 5 10-5M2 17l10 5 10-5"/></svg>
                        </div>
                        <div>
                            <div class="ep-kpi-label">Total EPADS<br>Records</div>
                            <div class="ep-kpi-val">{{ $stats['total_count'] }}</div>
                        </div>
                    </a>

                    <a href="{{ route('epads.index', array_merge(request()->except('page'), ['card_filter' => $cardFilter === 'accepted' ? null : 'accepted'])) }}"
                       class="ep-kpi-card ep-kpi-green {{ $cardFilter === 'accepted' ? 'is-active' : '' }}">
                        <div class="ep-kpi-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <div class="ep-kpi-label">Accepted /<br>Awarded</div>
                            <div class="ep-kpi-val">{{ $stats['accepted_count'] }}</div>
                        </div>
                    </a>

                    <a href="{{ route('epads.index', array_merge(request()->except('page'), ['card_filter' => $cardFilter === 'under_evaluation' ? null : 'under_evaluation'])) }}"
                       class="ep-kpi-card ep-kpi-amber {{ $cardFilter === 'under_evaluation' ? 'is-active' : '' }}">
                        <div class="ep-kpi-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                        </div>
                        <div>
                            <div class="ep-kpi-label">Under<br>Evaluation</div>
                            <div class="ep-kpi-val">{{ $stats['under_eval_count'] }}</div>
                        </div>
                    </a>

                    <a href="{{ route('epads.index', array_merge(request()->except('page'), ['card_filter' => $cardFilter === 'rejected' ? null : 'rejected'])) }}"
                       class="ep-kpi-card ep-kpi-red {{ $cardFilter === 'rejected' ? 'is-active' : '' }}">
                        <div class="ep-kpi-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M15 9l-6 6M9 9l6 6"/></svg>
                        </div>
                        <div>
                            <div class="ep-kpi-label">Rejected /<br>Disqualified</div>
                            <div class="ep-kpi-val">{{ $stats['rejected_count'] }}</div>
                        </div>
                    </a>

                    <a href="{{ route('epads.index', array_merge(request()->except('page'), ['card_filter' => $cardFilter === 'pending_docs' ? null : 'pending_docs'])) }}"
                       class="ep-kpi-card ep-kpi-purple {{ $cardFilter === 'pending_docs' ? 'is-active' : '' }}">
                        <div class="ep-kpi-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/><path stroke-linecap="round" d="M9 13h6m-6 4h4"/></svg>
                        </div>
                        <div>
                            <div class="ep-kpi-label">Documents<br>Pending</div>
                            <div class="ep-kpi-val">{{ $stats['pending_docs_count'] }}</div>
                        </div>
                    </a>

                    <div class="ep-kpi-card ep-kpi-teal">
                        <div class="ep-kpi-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><ellipse cx="12" cy="6" rx="7" ry="3"/><path d="M5 6v6c0 1.657 3.134 3 7 3s7-1.343 7-3V6M5 12v6c0 1.657 3.134 3 7 3s7-1.343 7-3v-6"/></svg>
                        </div>
                        <div>
                            <div class="ep-kpi-label">Total Bid Amount<br>(PKR)</div>
                            <div class="ep-kpi-val">{{ number_format($stats['total_bid_amount'], 0) }}</div>
                        </div>
                    </div>
                </div>

                <!-- Search & Filter Curved Section -->
                <div class="ep-section">
                    <div class="ep-section-bar">
                        <div class="ep-section-tab">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                            <span>Search &amp; Filter</span>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('epads.index') }}" class="ep-filter-body">
                        @if($cardFilter)
                            <input type="hidden" name="card_filter" value="{{ $cardFilter }}">
                        @endif
                        <div class="ep-filter-row">
                            <div class="ep-field">
                                <label>Vendor Name</label>
                                <select name="vendor_id" class="ep-select">
                                    <option value="">-- All Vendors --</option>
                                    @foreach($companies as $company)
                                        <option value="{{ $company->id }}" {{ (string) request('vendor_id') === (string) $company->id ? 'selected' : '' }}>
                                            {{ $company->company_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="ep-field">
                                <label>Department Name</label>
                                <select name="department_id" class="ep-select">
                                    <option value="">-- All Departments --</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ (string) request('department_id') === (string) $dept->id ? 'selected' : '' }}>
                                            {{ $dept->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="ep-field">
                                <label>Procurement Type</label>
                                <select name="procurement_type" class="ep-select">
                                    <option value="">-- All Types --</option>
                                    @foreach($procurementFilterOptions as $pt)
                                        <option value="{{ $pt }}" {{ request('procurement_type') === $pt ? 'selected' : '' }}>{{ $pt }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="ep-field">
                                <label>Bid Status</label>
                                <select name="status" class="ep-select">
                                    <option value="">-- All Status --</option>
                                    <option value="Under Evaluation / Pending" {{ request('status') === 'Under Evaluation / Pending' ? 'selected' : '' }}>Under Evaluation / Pending</option>
                                    <option value="Accepted / Awarded" {{ request('status') === 'Accepted / Awarded' ? 'selected' : '' }}>Accepted / Awarded</option>
                                    <option value="Rejected / Disqualified" {{ request('status') === 'Rejected / Disqualified' ? 'selected' : '' }}>Rejected / Disqualified</option>
                                    <option value="Draft" {{ request('status') === 'Draft' ? 'selected' : '' }}>Draft</option>
                                </select>
                            </div>

                            <div class="ep-field">
                                <label>From Date</label>
                                <input type="date" name="date_from" value="{{ request('date_from') }}" class="ep-input">
                            </div>

                            <div class="ep-field">
                                <label>To Date</label>
                                <input type="date" name="date_to" value="{{ request('date_to') }}" class="ep-input">
                            </div>
                        </div>

                        <div class="ep-search-row">
                            <div class="ep-search-wrap">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
                                <input type="text" name="search" value="{{ request('search') }}" class="ep-search-input"
                                       placeholder="Search by Ref. No. / Bid ID / Vendor / Department / Keywords...">
                            </div>
                            <a href="{{ route('epads.index') }}" class="ep-btn-reset">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                <span>Reset</span>
                            </a>
                            <button type="submit" class="ep-btn-search">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
                                <span>Search</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- e-PADS Record List Curved Section -->
                <div class="ep-section">
                    <div class="ep-section-bar">
                        <div class="ep-section-tab">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                            <span>e-PADS Record List</span>
                        </div>

                        <div class="ep-export-wrap" @click.outside="exportOpen = false">
                            <button type="button" class="ep-btn-export" @click="exportOpen = !exportOpen">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span>Export</span>
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div class="ep-export-menu" x-show="exportOpen" x-cloak style="display:none;">
                                <a href="{{ route('epads.export', array_merge(request()->query(), ['format' => 'xlsx'])) }}" class="ep-export-item">
                                    <span>Excel (.xlsx)</span>
                                </a>
                                <a href="{{ route('epads.export', array_merge(request()->query(), ['format' => 'csv'])) }}" class="ep-export-item">
                                    <span>CSV (.csv)</span>
                                </a>
                                <a href="{{ route('epads.export', array_merge(request()->query(), ['format' => 'pdf'])) }}" target="_blank" class="ep-export-item">
                                    <span>PDF / Print (A4)</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="ep-table-wrap">
                        <div class="ep-table-scroll">
                            <table class="ep-table">
                                <thead>
                                    <tr>
                                        <th style="width:42px;">#</th>
                                        <th style="width:118px;">e-PADS Ref. /<br>Bid ID</th>
                                        <th style="width:135px;">Vendor Name</th>
                                        <th style="width:125px;">Department Name</th>
                                        <th style="width:105px;">Procurement<br>Type</th>
                                        <th style="min-width:210px;">Items / Work Description</th>
                                        <th style="width:105px;">Bid Amount<br>(PKR)</th>
                                        <th style="width:115px;">Closing Date &amp;<br>Time</th>
                                        <th style="width:148px;">Documents</th>
                                        <th style="width:130px;">Bid Status</th>
                                        <th style="width:112px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($epads as $idx => $epad)
                                        @php
                                            $rowNum = ($epads->firstItem() ?? 1) + $idx;
                                            $closing = $epad->displayClosingDate();
                                            $primaryDoc = $epad->primaryDocument();
                                            $extraDocsCount = max(0, $epad->attachments->count() - 1);
                                            $ext = $primaryDoc ? strtoupper($primaryDoc->file_type) : ($epad->letter_of_intent_file ? strtoupper(pathinfo($epad->letter_of_intent_file, PATHINFO_EXTENSION) ?: 'PDF') : '');
                                            $badgeCls = $ext === 'ZIP' ? 'ep-doc-zip' : (in_array($ext, ['DOC', 'DOCX']) ? 'ep-doc-doc' : 'ep-doc-pdf');
                                        @endphp
                                        <tr>
                                            <td style="text-align:center; font-weight:700;">{{ $rowNum }}</td>
                                            <td style="text-align:center;">
                                                <a href="{{ route('epads.show', $epad) }}" class="ep-ref-link">
                                                    {{ $epad->displayRefNo() }}
                                                </a>
                                            </td>
                                            <td style="text-align:center; font-weight:600;">{{ $epad->vendor_name }}</td>
                                            <td style="text-align:center;">{{ $epad->department?->name ?: '—' }}</td>
                                            <td style="text-align:center;">
                                                <div style="font-weight:700; color:#0F172A;">{{ $epad->category ?: '—' }}</div>
                                                @if(!empty($epad->procurement_method) && $epad->procurement_method !== $epad->category)
                                                    <div style="font-size:10.5px; color:#64748B;">{{ $epad->procurement_method }}</div>
                                                @endif
                                            </td>
                                            <td style="text-align:left; line-height:1.35;">{{ \Illuminate\Support\Str::limit($epad->items_description ?: '—', 95) }}</td>
                                            <td style="text-align:center; font-weight:800; color:#0F172A;">{{ number_format((float) ($epad->budget ?? 0), 0) }}</td>
                                            <td style="text-align:center; white-space:nowrap;">
                                                @if($closing)
                                                    <div style="font-weight:600;">{{ $closing->format('d-M-Y') }}</div>
                                                    <div style="font-size:11px; color:#475569;">{{ $closing->format('h:i A') }}</div>
                                                @else
                                                    —
                                                @endif
                                            </td>
                                            <td style="text-align:center;">
                                                @if($primaryDoc)
                                                    <div class="ep-doc-cell">
                                                        <span class="ep-doc-badge {{ $badgeCls }}">{{ $ext ?: 'PDF' }}</span>
                                                        <a href="{{ route('epads.attachments.view', [$epad, $primaryDoc]) }}" target="_blank" class="ep-doc-name" title="{{ $primaryDoc->file_name }}">
                                                            {{ $primaryDoc->file_name }}
                                                        </a>
                                                        <a href="{{ route('epads.attachments.download', [$epad, $primaryDoc]) }}" class="ep-doc-dl" title="Download {{ $primaryDoc->file_name }}">
                                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V3"/></svg>
                                                        </a>
                                                    </div>
                                                    @if($extraDocsCount > 0)
                                                        <div style="font-size:10.5px; color:#0B5ED7; font-weight:600; margin-top:2px;">+{{ $extraDocsCount }} more file(s)</div>
                                                    @endif
                                                @elseif(!empty($epad->letter_of_intent_file))
                                                    <div class="ep-doc-cell">
                                                        <span class="ep-doc-badge {{ $badgeCls }}">{{ $ext ?: 'PDF' }}</span>
                                                        <a href="{{ route('epads.download-loi', $epad) }}" class="ep-doc-name">{{ basename($epad->letter_of_intent_file) }}</a>
                                                        <a href="{{ route('epads.download-loi', $epad) }}" class="ep-doc-dl" title="Download Document">
                                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V3"/></svg>
                                                        </a>
                                                    </div>
                                                @else
                                                    <span style="font-size:11px; color:#94A3B8; font-weight:600;">No Document</span>
                                                @endif
                                            </td>
                                            <td style="text-align:center;">
                                                @if($epad->isDraft())
                                                    <span class="ep-status-pill ep-st-draft">
                                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                        <span>Draft</span>
                                                    </span>
                                                @elseif($epad->isAccepted())
                                                    <span class="ep-status-pill ep-st-accepted">
                                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                        <span>Accepted /<br>Awarded</span>
                                                    </span>
                                                @elseif($epad->isRejected())
                                                    <span class="ep-status-pill ep-st-rejected">
                                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                        <span>Rejected /<br>Disqualified</span>
                                                    </span>
                                                @else
                                                    <span class="ep-status-pill ep-st-pending">
                                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                                                        <span>Under<br>Evaluation</span>
                                                    </span>
                                                @endif
                                            </td>
                                            <td style="text-align:center;">
                                                <div class="ep-actions-wrap">
                                                    <a href="{{ route('epads.show', $epad) }}" class="ep-act-btn ep-act-view" title="View Record Details">
                                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                                    </a>
                                                    @if($canEdit)
                                                        <a href="{{ route('epads.edit', $epad) }}" class="ep-act-btn ep-act-edit" title="Edit Record">
                                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 113 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                                        </a>
                                                    @endif
                                                    @if($canDelete)
                                                        <form method="POST" action="{{ route('epads.destroy', $epad) }}" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete record {{ $epad->displayRefNo() }}? It will be archived safely.');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="ep-act-btn ep-act-del" title="Delete Record">
                                                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18m-2 0v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="11" style="text-align:center; padding:28px; color:#64748B; font-weight:600;">
                                                No e-PADS procurement records match your filter criteria.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination Footer (5 per page, Locked Page 12 style) -->
                        <div class="ep-pagi-bar">
                            <div class="ep-pagi-info">
                                @if($epads->total() > 0)
                                    Showing {{ $epads->firstItem() }} to {{ $epads->lastItem() }} of {{ $epads->total() }} records
                                @else
                                    Showing 0 records
                                @endif
                            </div>
                            @if($epads->lastPage() > 1)
                                @php
                                    $cur = $epads->currentPage();
                                    $last = $epads->lastPage();
                                    $startPg = max(1, $cur - 2);
                                    $endPg = min($last, $cur + 2);
                                @endphp
                                <div class="ep-pagi-btns">
                                    <a href="{{ $epads->url(1) }}" class="ep-pg-btn {{ $epads->onFirstPage() ? 'is-disabled' : '' }}" title="First">&laquo;</a>
                                    <a href="{{ $epads->previousPageUrl() ?: '#' }}" class="ep-pg-btn {{ $epads->onFirstPage() ? 'is-disabled' : '' }}" title="Previous">&lsaquo;</a>
                                    @for($p = $startPg; $p <= $endPg; $p++)
                                        <a href="{{ $epads->url($p) }}" class="ep-pg-btn {{ $p === $cur ? 'is-active' : '' }}">{{ $p }}</a>
                                    @endfor
                                    <a href="{{ $epads->nextPageUrl() ?: '#' }}" class="ep-pg-btn {{ !$epads->hasMorePages() ? 'is-disabled' : '' }}" title="Next">&rsaquo;</a>
                                    <a href="{{ $epads->url($last) }}" class="ep-pg-btn {{ !$epads->hasMorePages() ? 'is-disabled' : '' }}" title="Last">&raquo;</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
