<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .tsp-page,
    .tsp-page * {
        font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
        font-style: normal !important;
        box-sizing: border-box;
    }
    .tsp-page {
        background: #F4F7FB;
        min-height: calc(100vh - 64px);
        padding: 16px 20px 36px;
    }
    .tsp-container {
        max-width: 1440px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    /* Master Banner Header */
    .tsp-banner {
        background: linear-gradient(90deg, #0052B4 0%, #0A69DB 65%, #1976D2 100%);
        border-radius: 14px;
        padding: 13px 20px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        box-shadow: 0 6px 18px rgba(0, 82, 180, 0.22);
    }
    .tsp-banner-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .tsp-banner-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .tsp-banner-title {
        margin: 0;
        font-size: 19px;
        font-weight: 800;
        color: #FFFFFF;
        line-height: 1.2;
    }
    .tsp-banner-sub {
        margin: 2px 0 0;
        font-size: 12px;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.88);
    }
    .tsp-banner-search {
        position: relative;
        min-width: 280px;
        flex: 0 1 340px;
    }
    .tsp-banner-search input {
        width: 100%;
        height: 37px;
        border-radius: 9px;
        border: none;
        padding: 0 36px 0 13px;
        font-size: 12.5px;
        font-weight: 600;
        color: #0F172A;
        background: #FFFFFF;
        outline: none;
    }
    .tsp-banner-search button {
        position: absolute;
        right: 9px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: none;
        color: #1565C0;
        cursor: pointer;
    }

    /* Module Sub-Navigation Strip */
    .tsp-subnav {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
        background: #FFFFFF;
        border: 1px solid #DBEAFE;
        border-radius: 11px;
        padding: 7px 10px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
    }
    .tsp-nav-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 32px;
        padding: 0 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #0B2863;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        text-decoration: none;
        transition: all 0.14s ease;
    }
    .tsp-nav-pill:hover { background: #EFF6FF; border-color: #93C5FD; }
    .tsp-nav-pill.active {
        background: linear-gradient(180deg, #1D75F0 0%, #0C52C9 100%);
        border-color: #0B4AB8;
        color: #FFFFFF;
        box-shadow: 0 3px 8px rgba(13, 82, 201, 0.25);
    }

    /* Filter Bar Card */
    .tsp-filter-bar {
        background: #FFFFFF;
        border: 1.5px solid #BFDBFE;
        border-radius: 12px;
        padding: 11px 14px;
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 10px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    }
    .tsp-f-group {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 155px;
        flex: 1 1 170px;
    }
    .tsp-f-label {
        font-size: 11px;
        font-weight: 700;
        color: #0B2863;
    }
    .tsp-input,
    .tsp-select,
    .tsp-textarea {
        width: 100%;
        height: 36px;
        background: #FFFFFF;
        border: 1px solid #C5DAF4;
        border-radius: 8px;
        padding: 0 10px;
        font-size: 12.5px;
        font-weight: 600;
        color: #0F172A;
        outline: none;
    }
    .tsp-textarea { height: auto; padding: 8px 10px; resize: vertical; }
    .tsp-select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' viewBox='0 0 24 24' stroke='%230B2863' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 9px center;
        padding-right: 28px;
        cursor: pointer;
    }

    /* Buttons */
    .tsp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        height: 36px;
        padding: 0 14px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 700;
        border: 1px solid transparent;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
    }
    .tsp-btn-blue   { background: linear-gradient(180deg, #1D75F0, #0C52C9); border-color: #0B4AB8; color: #FFFFFF; }
    .tsp-btn-green  { background: linear-gradient(180deg, #16A34A, #15803D); border-color: #166534; color: #FFFFFF; }
    .tsp-btn-purple { background: linear-gradient(180deg, #7C3AED, #5B21B6); border-color: #4C1D95; color: #FFFFFF; }
    .tsp-btn-red    { background: linear-gradient(180deg, #DC2626, #B91C1C); border-color: #991B1B; color: #FFFFFF; }
    .tsp-btn-white  { background: #FFFFFF; border-color: #CBD5E1; color: #0B2863; }
    .tsp-btn-white:hover { background: #EFF6FF; }

    /* KPI Row */
    .tsp-kpi-row-6 {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 10px;
    }
    .tsp-kpi-row-5 {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 10px;
    }
    @media (max-width: 1180px) {
        .tsp-kpi-row-6, .tsp-kpi-row-5 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
        .tsp-kpi-row-6, .tsp-kpi-row-5 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    .tsp-kpi-box {
        border-radius: 11px;
        padding: 12px 13px;
        color: #FFFFFF;
        display: flex;
        align-items: center;
        gap: 11px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
    }
    .tsp-kpi-1 { background: linear-gradient(135deg, #1E78F0, #0D52C9); }
    .tsp-kpi-2 { background: linear-gradient(135deg, #16A34A, #0E7C37); }
    .tsp-kpi-3 { background: linear-gradient(135deg, #7C3AED, #5B21B6); }
    .tsp-kpi-4 { background: linear-gradient(135deg, #F59E0B, #D97706); }
    .tsp-kpi-5 { background: linear-gradient(135deg, #0D9488, #0F766E); }
    .tsp-kpi-6 { background: linear-gradient(135deg, #0284C7, #0369A1); }
    .tsp-kpi-label { font-size: 11px; font-weight: 600; opacity: 0.94; line-height: 1.2; }
    .tsp-kpi-val   { font-size: 17px; font-weight: 800; line-height: 1.25; margin-top: 2px; white-space: nowrap; }

    /* Locked Curved Tab Card */
    .tsp-card {
        background: #FFFFFF;
        border: 1.5px solid #BFDBFE;
        border-radius: 13px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
    }
    .tsp-card-strip {
        background: #EFF5FF;
        border-bottom: 1.5px solid #DBEAFE;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding-right: 14px;
    }
    .tsp-curved-tab {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 26px 8px 15px;
        background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
        color: #FFFFFF;
        font-size: 13.5px;
        font-weight: 700;
        border-bottom-right-radius: 24px;
    }
    .tsp-curved-icon {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.22);
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    /* LOCKED GLOBAL MASTER TABLE DESIGN */
    .tsp-table-wrap { width: 100%; overflow-x: auto; }
    .tsp-table {
        width: 100%;
        border-collapse: collapse;
        background: #FFFFFF;
    }
    .tsp-table thead th {
        background: #E3F2FD;
        color: #111827;
        font-size: 12px;
        font-weight: 600;
        padding: 10px 9px;
        text-align: center;
        border: 1px solid #CBD5E1;
        white-space: nowrap;
    }
    .tsp-table thead th.left,
    .tsp-table tbody td.left { text-align: left; }
    .tsp-table thead th.right,
    .tsp-table tbody td.right,
    .tsp-table tfoot td.right { text-align: right; }
    .tsp-table tbody td {
        background: #FFFFFF;
        padding: 9px 9px;
        font-size: 12px;
        font-weight: 500;
        color: #1F2937;
        text-align: center;
        border: 1px solid #E3F2FD;
        vertical-align: middle;
    }
    .tsp-table tbody tr:hover td { background: #F8FBFF; }
    .tsp-table tfoot td {
        background: #E3F2FD;
        padding: 9px 10px;
        font-size: 12.5px;
        font-weight: 700;
        color: #0B2863;
        border: 1px solid #CBD5E1;
    }

    .tsp-pill-green { background: #DCFCE7; color: #14532D; border: 1px solid #86EFAC; padding: 3px 9px; border-radius: 6px; font-weight: 700; display: inline-block; }
    .tsp-pill-red   { background: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5; padding: 3px 9px; border-radius: 6px; font-weight: 700; display: inline-block; }
    .tsp-pill-blue  { background: #DBEAFE; color: #1E40AF; border: 1px solid #93C5FD; padding: 3px 9px; border-radius: 6px; font-weight: 700; display: inline-block; }

    /* Circular Action Buttons */
    .tsp-act-group { display: inline-flex; align-items: center; justify-content: center; gap: 5px; }
    .tsp-circle-btn {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        text-decoration: none;
    }
    .tsp-circle-view  { background: #E8F5E9; border: 1px solid #A5D6A7; color: #2E7D32; }
    .tsp-circle-edit  { background: #FFF8E1; border: 1px solid #FFE082; color: #F57F17; }
    .tsp-circle-del   { background: #FFEBEE; border: 1px solid #EF9A9A; color: #C62828; }
    .tsp-circle-print { background: #E3F2FD; border: 1px solid #90CAF9; color: #1565C0; }

    @media print {
        .tsp-no-print { display: none !important; }
        .tsp-page { background: #FFFFFF !important; padding: 0 !important; }
        .tsp-card { box-shadow: none !important; }
    }
</style>

{{-- TOP BANNER + SEARCH --}}
<div class="tsp-banner tsp-no-print">
    <div class="tsp-banner-left">
        <div class="tsp-banner-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M7 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM7.17 14.75l.9-1.63h7.45l3.58-6.49A1 1 0 0 0 20 4H5.21l-.94-2H1v2h2l3.6 7.59L5.25 14.03C4.52 15.37 5.48 17 7 17h12v-2H7z"/></svg>
        </div>
        <div>
            <h1 class="tsp-banner-title">{{ $pageTitle ?? 'Tender Sales & Purchase' }}</h1>
            @if(!empty($pageSubtitle))
                <p class="tsp-banner-sub">{{ $pageSubtitle }}</p>
            @endif
        </div>
    </div>

    <form method="GET" action="{{ $searchAction ?? route('tsp.dashboard') }}" class="tsp-banner-search">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ $searchPlaceholder ?? 'Search Tender No., Title, Department...' }}">
        <button type="submit" aria-label="Search">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.35-4.35"/></svg>
        </button>
    </form>
</div>

{{-- MODULE NAVIGATION STRIP --}}
<div class="tsp-subnav tsp-no-print">
    <a href="{{ route('tsp.dashboard') }}" class="tsp-nav-pill {{ request()->routeIs('tsp.dashboard') ? 'active' : '' }}">Tender Detail Dashboard</a>
    <a href="{{ route('tsp.purchases.index') }}" class="tsp-nav-pill {{ request()->routeIs('tsp.purchases.index') ? 'active' : '' }}">Purchase Register</a>
    <a href="{{ route('tsp.purchases.create') }}" class="tsp-nav-pill {{ request()->routeIs('tsp.purchases.create') || request()->routeIs('tsp.purchases.edit') ? 'active' : '' }}">+ Purchase Entry</a>
    <a href="{{ route('tsp.sales.index') }}" class="tsp-nav-pill {{ request()->routeIs('tsp.sales.index') || request()->routeIs('tsp.sales.show') ? 'active' : '' }}">Sales Register</a>
    <a href="{{ route('tsp.sales.create') }}" class="tsp-nav-pill {{ request()->routeIs('tsp.sales.create') || request()->routeIs('tsp.sales.edit') ? 'active' : '' }}">+ Sales Entry</a>
    <a href="{{ route('tsp.profitability') }}" class="tsp-nav-pill {{ request()->routeIs('tsp.profitability') ? 'active' : '' }}">Value Summary &amp; Profitability</a>
    <a href="{{ route('tsp.analysis') }}" class="tsp-nav-pill {{ request()->routeIs('tsp.analysis') ? 'active' : '' }}">Sales &amp; Purchase Analysis</a>
    <a href="{{ route('tsp.complete-report') }}" class="tsp-nav-pill {{ request()->routeIs('tsp.complete-report') ? 'active' : '' }}">Complete Report</a>
</div>

@if(session('success'))
    <div class="tsp-no-print" style="background:#ECFDF5; border:1px solid #86EFAC; color:#14532D; padding:10px 15px; border-radius:10px; font-size:12.5px; font-weight:700;">
        {{ session('success') }}
    </div>
@endif

@if(session('warning'))
    <div class="tsp-no-print" style="background:#FFFBEB; border:1px solid #FCD34D; color:#92400E; padding:10px 15px; border-radius:10px; font-size:12.5px; font-weight:700;">
        {{ session('warning') }}
    </div>
@endif

@if(session('error'))
    <div class="tsp-no-print" style="background:#FEF2F2; border:1px solid #FCA5A5; color:#991B1B; padding:10px 15px; border-radius:10px; font-size:12.5px; font-weight:700;">
        {{ session('error') }}
    </div>
@endif

@if(isset($errors) && $errors->any())
    <div class="tsp-no-print" style="background:#FEF2F2; border:1px solid #FCA5A5; color:#991B1B; padding:10px 15px; border-radius:10px; font-size:12.5px; font-weight:600;">
        <ul style="margin:0; padding-left:18px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
