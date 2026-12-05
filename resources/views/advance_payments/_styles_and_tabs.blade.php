<style>
    .adv-shell {
        background-color: #ecf2f8;
        min-height: calc(100vh - 64px);
        padding: 24px 28px 44px;
        color: #0e2443;
    }
    .adv-container {
        max-width: 1440px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .adv-header-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
    }
    .adv-breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.78rem;
        font-weight: 700;
        color: #64748b;
        margin-bottom: 4px;
    }
    .adv-back-link {
        color: #0e2443;
        text-decoration: none;
        font-weight: 700;
    }
    .adv-back-link:hover { color: #1f62d6; }
    .adv-title {
        font-size: 1.6rem;
        font-weight: 800;
        color: #0e2443;
        letter-spacing: -0.02em;
        margin: 0;
        line-height: 1.2;
    }
    .adv-subtitle {
        font-size: 0.875rem;
        color: #5b6b82;
        margin: 4px 0 0;
    }
    .adv-subnav {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        background: #ffffff;
        border: 1px solid #d5e0ec;
        border-radius: 12px;
        padding: 5px;
        box-shadow: 0 2px 8px rgba(14, 36, 67, 0.04);
    }
    .adv-subnav-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        height: 36px;
        padding: 0 14px;
        border-radius: 8px;
        font-size: 0.82rem;
        font-weight: 700;
        color: #475569;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .adv-subnav-link:hover {
        background: #f1f6fb;
        color: #0e2443;
    }
    .adv-subnav-link.is-active {
        background: #132c52;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(14, 36, 67, 0.22);
    }
    .adv-alert-success {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        border-radius: 10px;
        padding: 12px 16px;
        font-weight: 600;
        font-size: 0.88rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        box-shadow: 0 2px 6px rgba(16, 185, 129, 0.08);
    }
    .adv-alert-error {
        background: #fff1f2;
        border: 1px solid #fecdd3;
        color: #9f1239;
        border-radius: 10px;
        padding: 12px 16px;
        font-weight: 600;
        font-size: 0.88rem;
        box-shadow: 0 2px 6px rgba(244, 63, 94, 0.08);
    }
    .adv-kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }
    @media (max-width: 1120px) {
        .adv-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
        .adv-kpi-grid { grid-template-columns: 1fr; }
    }
    .adv-kpi-card {
        background: #ffffff;
        border: 1px solid #d5e0ec;
        border-radius: 14px;
        padding: 18px 20px;
        box-shadow: 0 4px 14px rgba(14, 36, 67, 0.05);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }
    .adv-kpi-navy { border-bottom: 4px solid #132c52; }
    .adv-kpi-emerald { border-bottom: 4px solid #059669; }
    .adv-kpi-blue { border-bottom: 4px solid #1f62d6; }
    .adv-kpi-indigo { border-bottom: 4px solid #6366f1; }
    .adv-kpi-label {
        font-size: 0.74rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #5b6b82;
    }
    .adv-dash-kpi-card .adv-kpi-label {
        font-size: 1rem;
        line-height: 1.3;
    }
    .adv-kpi-value {
        font-size: 1.55rem;
        font-weight: 800;
        color: #0e2443;
        margin-top: 6px;
        line-height: 1.15;
        font-variant-numeric: tabular-nums;
    }
    .adv-kpi-sub {
        font-size: 0.78rem;
        font-weight: 600;
        color: #64748b;
        margin-top: 5px;
    }
    .adv-kpi-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .adv-card {
        background: #ffffff;
        border: 1px solid #d5e0ec;
        border-radius: 14px;
        box-shadow: 0 6px 18px rgba(14, 36, 67, 0.05);
        overflow: hidden;
    }
    .adv-card-head {
        background: #132c52;
        color: #ffffff;
        padding: 13px 20px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .adv-card-head-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.92rem;
        font-weight: 800;
        letter-spacing: 0.01em;
    }
    .adv-card-light-head {
        background: #f8fafd;
        border-bottom: 1px solid #e2e8f0;
        padding: 14px 20px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .adv-card-body {
        padding: 20px 22px;
    }
    .adv-form-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px 22px;
    }
    @media (max-width: 768px) {
        .adv-form-grid-2 { grid-template-columns: 1fr; }
    }
    .adv-label {
        display: block;
        font-size: 0.76rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #0e2443;
        margin-bottom: 6px;
    }
    .adv-req { color: #e11d48; margin-left: 2px; }
    .adv-input, .adv-select {
        width: 100%;
        height: 40px;
        padding: 0 13px;
        background-color: #ffffff;
        border: 1px solid #cfd9e6;
        border-radius: 8px;
        font-size: 0.875rem;
        color: #0f172a;
        outline: none;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    }
    .adv-input[readonly] {
        background-color: #f1f6fb;
        color: #334155;
        font-weight: 700;
        cursor: not-allowed;
    }
    .adv-select {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.75' d='M6 8l4 4 4-4'/%3E%3C/svg%3E");
        background-position: right 0.65rem center;
        background-repeat: no-repeat;
        background-size: 1.15em 1.15em;
        padding-right: 2.2rem;
    }
    .adv-input:focus, .adv-select:focus {
        border-color: #1f62d6;
        box-shadow: 0 0 0 3px rgba(31, 98, 214, 0.14);
    }
    .adv-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 38px;
        padding: 0 16px;
        border-radius: 8px;
        font-size: 0.83rem;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid transparent;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .adv-btn-primary {
        background: #1f62d6;
        border-color: #1a54bd;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(31, 98, 214, 0.25);
    }
    .adv-btn-primary:hover { background: #1851b5; }
    .adv-btn-navy {
        background: #132c52;
        border-color: #0e2443;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(14, 36, 67, 0.2);
    }
    .adv-btn-navy:hover { background: #0e2443; }
    .adv-btn-emerald {
        background: #059669;
        border-color: #047857;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(5, 150, 105, 0.22);
    }
    .adv-btn-emerald:hover { background: #047857; }
    .adv-btn-amber {
        background: #d97706;
        border-color: #b45309;
        color: #ffffff;
    }
    .adv-btn-amber:hover { background: #b45309; }
    .adv-btn-red {
        background: #dc2626;
        border-color: #b91c1c;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(220, 38, 38, 0.25);
    }
    .adv-btn-red:hover { background: #b91c1c; }

    /* Dedicated Advance Payment Sidebar + Workspace Layout */
    .adv-module-layout {
        display: grid;
        grid-template-columns: 320px minmax(0, 1fr);
        align-items: start;
        gap: 26px;
        width: 100%;
    }
    .adv-sidebar {
        width: 320px;
        background: #ffffff;
        border: 1px solid #d5e0ec;
        border-radius: 16px;
        box-shadow: 0 8px 22px rgba(14, 36, 67, 0.07);
        overflow: hidden;
        position: sticky;
        top: 84px;
        align-self: start;
        max-height: calc(100vh - 108px);
        padding: 0;
    }
    .adv-sidebar-nav {
        padding: 16px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        overflow-y: auto;
        max-height: calc(100vh - 108px);
        scrollbar-width: thin;
    }
    .adv-side-link {
        display: flex;
        align-items: center;
        gap: 13px;
        width: 100%;
        min-height: 58px;
        padding: 12px 15px;
        border-radius: 12px;
        background: var(--adv-side-color, #132c52);
        border: 1px solid var(--adv-side-border, var(--adv-side-color, #0e2443));
        border-bottom-width: 3px;
        color: #ffffff;
        font-size: 0.9rem;
        font-weight: 800;
        line-height: 1.25;
        text-decoration: none;
        transition: all 0.16s ease;
        box-shadow: 0 4px 10px rgba(14, 36, 67, 0.16);
        min-width: 0;
        overflow-wrap: anywhere;
    }
    .adv-side-link:hover {
        background: var(--adv-side-hover, var(--adv-side-color, #193b6e));
        transform: translateY(-1px);
        box-shadow: 0 8px 16px rgba(14, 36, 67, 0.22);
    }
    .adv-side-link.is-active {
        background: var(--adv-side-active, var(--adv-side-color, #1f62d6));
        border-color: var(--adv-side-active, var(--adv-side-color, #1a54bd));
        border-bottom-color: rgba(9, 24, 48, 0.55);
        box-shadow: 0 8px 18px rgba(14, 36, 67, 0.28), inset 0 0 0 1px rgba(255, 255, 255, 0.26);
    }
    .adv-side-dashboard {
        --adv-side-color: #132c52;
        --adv-side-border: #0e2443;
        --adv-side-hover: #193b6e;
        --adv-side-active: #0e2443;
    }
    .adv-side-register {
        --adv-side-color: #1f62d6;
        --adv-side-border: #1a54bd;
        --adv-side-hover: #1851b5;
        --adv-side-active: #1646a3;
    }
    .adv-side-ledger {
        --adv-side-color: #b45309;
        --adv-side-border: #92400e;
        --adv-side-hover: #9a4a08;
        --adv-side-active: #92400e;
    }
    .adv-side-receive {
        --adv-side-color: #047857;
        --adv-side-border: #065f46;
        --adv-side-hover: #059669;
        --adv-side-active: #065f46;
    }
    .adv-side-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.16);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .adv-side-icon svg { width: 19px; height: 19px; }
    .adv-side-link.is-active .adv-side-icon {
        background: rgba(255, 255, 255, 0.24);
    }
    .adv-side-label {
        flex: 1 1 0;
        min-width: 0;
        overflow-wrap: anywhere;
    }
    .adv-main-content {
        flex: 1 1 0;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    @media (max-width: 980px) {
        .adv-module-layout {
            grid-template-columns: 1fr;
        }
        .adv-sidebar {
            width: 100%;
            flex: none;
            position: static;
            max-height: none;
        }
        .adv-sidebar-nav {
            display: flex;
            flex-direction: column;
            max-height: none;
            overflow-y: visible;
        }
    }

    /* Tender Details 3D Summary Cards Design for Advance Dashboard */
    .adv-shell .stat-card-3d-wrap {
        position: relative;
        transition: all 0.25s ease;
    }
    .adv-shell .stat-card-3d-wrap:hover {
        transform: translateY(-3px);
    }
    .adv-shell .stat-card-3d {
        position: relative;
        background: #ffffff;
        border-radius: 1.45rem;
        transition: all 0.25s ease;
    }
    .adv-shell .stat-card-vertical {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: space-between;
        text-align: center;
        min-height: 164px;
        padding: 1.2rem 0.9rem;
    }
    .adv-shell .stat-candy-icon {
        margin: 0 auto 0.55rem auto;
        width: 2.9rem;
        height: 2.9rem;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: #ffffff;
    }
    .adv-shell .stat-card-label {
        text-align: center;
        width: 100%;
        margin-bottom: 0.3rem;
        font-size: 0.92rem;
        font-weight: 900;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        display: block;
    }
    .adv-shell .stat-card-value {
        display: block;
        text-align: center;
        width: 100%;
        font-size: clamp(1.1rem, 1.45vw, 1.55rem);
        font-weight: 900;
        color: #1c1917;
        line-height: 1.2;
        margin: 0.2rem 0;
        font-variant-numeric: tabular-nums;
    }
    .adv-shell .stat-card-sub {
        font-size: 0.78rem;
        color: #64748b;
        font-weight: 600;
        text-align: center;
        width: 100%;
    }
    .adv-shell .stat-card-navy { border: 2.5px solid #2B2D4B; border-bottom: 6px solid #141525; box-shadow: 0 14px 28px -6px rgba(43, 45, 75, 0.22); }
    .adv-shell .stat-card-green { border: 2.5px solid #0d9467; border-bottom: 6px solid #064e3b; box-shadow: 0 14px 28px -6px rgba(13, 148, 103, 0.22); }
    .adv-shell .stat-card-blue { border: 2.5px solid #0056d2; border-bottom: 6px solid #07255e; box-shadow: 0 14px 28px -6px rgba(0, 86, 210, 0.22); }
    .adv-shell .stat-card-cyan { border: 2.5px solid #0284c7; border-bottom: 6px solid #0369a1; box-shadow: 0 14px 28px -6px rgba(2, 132, 199, 0.22); }
    .adv-shell .candy-icon-navy { background: #2B2D4B; border-top: 1.5px solid rgba(255,255,255,0.3); border-bottom: 3.5px solid #141525; box-shadow: 0 8px 16px rgba(43, 45, 75, 0.35); }
    .adv-shell .candy-icon-green { background: #0d9467; border-top: 1.5px solid rgba(255,255,255,0.4); border-bottom: 3.5px solid #064e3b; box-shadow: 0 8px 16px rgba(13, 148, 103, 0.35); }
    .adv-shell .candy-icon-blue { background: #0056d2; border-top: 1.5px solid rgba(255,255,255,0.4); border-bottom: 3.5px solid #07255e; box-shadow: 0 8px 16px rgba(0, 86, 210, 0.35); }
    .adv-shell .candy-icon-cyan { background: #0284c7; border-top: 1.5px solid rgba(255,255,255,0.4); border-bottom: 3.5px solid #0369a1; box-shadow: 0 8px 16px rgba(2, 132, 199, 0.35); }
    .adv-shell .stat-card-navy .stat-card-label { color: #2B2D4B; }
    .adv-shell .stat-card-green .stat-card-label { color: #0d9467; }
    .adv-shell .stat-card-blue .stat-card-label { color: #0056d2; }
    .adv-shell .stat-card-cyan .stat-card-label { color: #0284c7; }
    .adv-btn-outline {
        background: #ffffff;
        border-color: #cfd9e6;
        color: #0e2443;
    }
    .adv-btn-outline:hover {
        background: #f8fafd;
        border-color: #93c5fd;
        color: #1f62d6;
    }
    .adv-btn-danger-sm {
        height: 30px;
        padding: 0 10px;
        background: #fff1f2;
        border: 1px solid #fecdd3;
        color: #be123c;
        border-radius: 7px;
        font-size: 0.76rem;
        font-weight: 700;
        cursor: pointer;
    }
    .adv-btn-danger-sm:hover { background: #ffe4e6; }
    .adv-btn-edit-sm {
        height: 30px;
        padding: 0 10px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #1d4ed8;
        border-radius: 7px;
        font-size: 0.76rem;
        font-weight: 700;
        cursor: pointer;
    }
    .adv-btn-edit-sm:hover { background: #dbeafe; }
    .adv-table-wrap {
        width: 100%;
        overflow-x: auto;
    }
    .adv-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.85rem;
    }
    .adv-table thead th {
        background: #f1f6fb;
        color: #0e2443;
        font-size: 0.74rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 12px 16px;
        border-bottom: 1.5px solid #d5e0ec;
        white-space: nowrap;
        text-align: left;
    }
    .adv-table tbody td {
        padding: 12px 16px;
        border-bottom: 1px solid #eef2f7;
        color: #1e293b;
        vertical-align: middle;
    }
    .adv-table tbody tr:hover {
        background: #f8fafd;
    }
    .adv-table tbody td.adv-debit,
    .adv-table tfoot td.adv-debit,
    .adv-debit {
        color: #b91c1c !important;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }
    .adv-table tbody td.adv-credit,
    .adv-table tfoot td.adv-credit,
    .adv-credit {
        color: #15803d !important;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }
    .adv-table tbody td.adv-balance,
    .adv-table tfoot td.adv-balance,
    .adv-balance {
        color: #0e2443 !important;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }
    .adv-table-compact th,
    .adv-table-compact td {
        padding: 10px 11px !important;
        font-size: 0.8rem;
    }
    .adv-dash-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.3fr) minmax(0, 0.9fr);
        gap: 20px;
    }
    @media (max-width: 1120px) {
        .adv-dash-grid {
            grid-template-columns: 1fr;
        }
    }
    .adv-quick-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }
    @media print {
        @page {
            size: A4 portrait;
            margin: 12mm 11mm 14mm 11mm;
        }
        html, body, body > div {
            background: #ffffff !important;
            min-height: auto !important;
            display: block !important;
            margin: 0 !important;
            padding: 0 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .no-print, .print\:hidden, nav, header, .nav-top-bar, .nav-tier2-bar {
            display: none !important;
        }
        .adv-shell {
            background: #ffffff !important;
            padding: 0 !important;
            min-height: auto !important;
        }
        .adv-container {
            max-width: 100% !important;
            display: block !important;
        }
        .adv-module-layout,
        .adv-main-content {
            display: block !important;
            width: 100% !important;
        }
        .adv-sidebar {
            display: none !important;
        }
        .adv-card {
            box-shadow: none !important;
            border: none !important;
            border-radius: 0 !important;
            overflow: visible !important;
        }
        .adv-table-wrap {
            overflow: visible !important;
        }
        .adv-table thead {
            display: table-header-group;
        }
        .adv-table tbody tr {
            break-inside: avoid;
            page-break-inside: avoid;
        }
    }
</style>

<div class="adv-header-bar no-print">
    <div>
        <div class="adv-breadcrumb">
            <a href="{{ route('dashboard') }}" class="adv-back-link">&larr; Main Dashboard</a>
            <span>&bull;</span>
            <span>Advance Payment Module</span>
        </div>
        <h1 class="adv-title">{{ $pageTitle ?? 'Advance Payment' }}</h1>
        @if(!empty($pageSubtitle))
            <p class="adv-subtitle">{{ $pageSubtitle }}</p>
        @endif
    </div>
</div>

@if(session('success'))
    <div class="adv-alert-success no-print">
        <div style="display: flex; align-items: center; gap: 10px;">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    </div>
@endif

@if($errors->any())
    <div class="adv-alert-error no-print">
        <div style="font-weight: 800; margin-bottom: 4px;">Please fix the following issues:</div>
        <ul style="margin: 0; padding-left: 18px;">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif
