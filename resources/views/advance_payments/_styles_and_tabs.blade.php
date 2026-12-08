@php
    $breadcrumbs = $breadcrumbs ?? ['Advance Payment Management'];
@endphp

<style>
    .adv-shell {
        background: linear-gradient(135deg, #e7f1fd 0%, #f5f9ff 60%, #e9f3fe 100%);
        min-height: calc(100vh - 64px);
        padding: 16px 24px 44px;
        color: #0e2443;
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;
    }
    .adv-container {
        max-width: 1480px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .adv-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        font-size: 0.78rem;
        font-weight: 700;
        color: #475569;
    }
    .adv-breadcrumb a { color: #0a58ca; text-decoration: none; font-weight: 700; }
    .adv-breadcrumb a:hover { text-decoration: underline; }

    /* Top Royal Sky Banner (matching all 15 reference screenshots) */
    .adv-masthead {
        background: linear-gradient(95deg, #ffffff 0%, #e9f3ff 52%, #b7d7fb 82%, #7bb5f8 100%);
        border: 1px solid #cbe0f8;
        border-radius: 12px;
        padding: 14px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        box-shadow: 0 6px 20px rgba(10, 61, 145, 0.08);
        position: relative;
        overflow: hidden;
    }
    .adv-masthead-left { display: flex; align-items: center; gap: 14px; position: relative; z-index: 2; }
    .adv-masthead-icon {
        width: 48px;
        height: 48px;
        border-radius: 11px;
        background: linear-gradient(135deg, #0066ff 0%, #0044b3 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 14px rgba(0, 82, 204, 0.28);
        flex-shrink: 0;
    }
    .adv-masthead-title { margin: 0; font-size: 1.42rem; font-weight: 800; color: #092556; line-height: 1.15; }
    .adv-masthead-sub { margin: 2px 0 0; font-size: 0.82rem; color: #3b5375; font-weight: 600; }
    .adv-masthead-art { display: flex; align-items: center; gap: 10px; opacity: 0.9; pointer-events: none; }

    .adv-alert-success {
        background: #ecfdf5; border: 1px solid #86efac; color: #065f46;
        border-radius: 10px; padding: 11px 16px; font-weight: 700; font-size: 0.86rem;
        display: flex; align-items: center; gap: 8px;
    }
    .adv-alert-error {
        background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239;
        border-radius: 10px; padding: 11px 16px; font-weight: 700; font-size: 0.86rem;
    }

    /* Two-column Workspace + Floating Left Pill Sidebar */
    .adv-layout { display: flex; align-items: flex-start; gap: 16px; }
    .adv-sidebar { width: 215px; flex-shrink: 0; display: flex; flex-direction: column; gap: 8px; position: sticky; top: 18px; }
    .adv-side-pill {
        display: flex; align-items: center; gap: 11px; padding: 11px 15px; border-radius: 10px;
        background: rgba(255, 255, 255, 0.94); border: 1px solid #d5e3f4;
        color: #0e2443; font-size: 0.86rem; font-weight: 700; text-decoration: none;
        box-shadow: 0 3px 8px rgba(14, 48, 108, 0.05); transition: all 0.15s ease;
    }
    .adv-side-pill:hover { background: #eff6ff; border-color: #93c5fd; color: #0047ab; transform: translateX(2px); }
    .adv-side-pill.is-active {
        background: linear-gradient(90deg, #0047b3 0%, #0077ff 100%);
        border-color: #0047b3; color: #ffffff;
        box-shadow: 0 6px 14px rgba(0, 102, 255, 0.25);
    }
    .adv-main { flex: 1 1 0; min-width: 0; display: flex; flex-direction: column; gap: 16px; }

    /* Main Panel Card + Royal Blue Header Bar */
    .adv-panel {
        background: #ffffff;
        border: 1px solid #d2e0f3;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(14, 48, 108, 0.08);
        overflow: hidden;
    }
    .adv-panel-head {
        background: linear-gradient(90deg, #003e9c 0%, #0063d1 100%);
        color: #ffffff;
        padding: 11px 18px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .adv-panel-title {
        display: flex; align-items: center; gap: 9px; margin: 0;
        font-size: 1.05rem; font-weight: 800; color: #ffffff;
    }
    .adv-panel-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
    .adv-panel-body { padding: 16px 18px; }

    /* KPI Strip (4 Equal Cards) */
    .adv-kpi-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
    .adv-kpi-card {
        border-radius: 10px; padding: 13px 15px; display: flex; align-items: center; gap: 12px;
        border: 1px solid #dbe7f5; box-shadow: 0 2px 8px rgba(14, 36, 67, 0.04); min-width: 0;
    }
    .adv-kpi-blue { background: linear-gradient(135deg, #f0f6ff 0%, #dbeafe 100%); border-color: #93c5fd; }
    .adv-kpi-green { background: linear-gradient(135deg, #effdf4 0%, #dcfce7 100%); border-color: #86efac; }
    .adv-kpi-purple { background: linear-gradient(135deg, #f8f3ff 0%, #ede9fe 100%); border-color: #d8b4fe; }
    .adv-kpi-amber { background: linear-gradient(135deg, #fff9ec 0%, #ffedd5 100%); border-color: #fed7aa; }

    .adv-kpi-icon {
        width: 44px; height: 44px; border-radius: 10px; color: #ffffff;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .adv-kpi-blue .adv-kpi-icon { background: linear-gradient(135deg, #0066ff, #0047b3); }
    .adv-kpi-green .adv-kpi-icon { background: linear-gradient(135deg, #22c55e, #15803d); }
    .adv-kpi-purple .adv-kpi-icon { background: linear-gradient(135deg, #7c3aed, #5b21b6); }
    .adv-kpi-amber .adv-kpi-icon { background: linear-gradient(135deg, #f97316, #c2410c); }
    .adv-kpi-lbl { font-size: 0.74rem; font-weight: 800; color: #1e3a5f; }
    .adv-kpi-val { font-size: 1.24rem; font-weight: 800; color: #0b2447; line-height: 1.2; font-variant-numeric: tabular-nums; }
    .adv-kpi-sub { font-size: 0.7rem; font-weight: 600; color: #475569; margin-top: 2px; }

    /* Filters Bar */
    .adv-filter-bar {
        display: flex; flex-wrap: wrap; align-items: flex-end; gap: 10px;
        padding: 12px 14px; background: #f8fbff; border: 1px solid #d5e3f4; border-radius: 10px;
    }
    .adv-filter-col { flex: 1 1 135px; min-width: 120px; }
    .adv-label { display: block; font-size: 0.73rem; font-weight: 800; color: #0e2443; margin-bottom: 4px; }
    .adv-label .req { color: #dc2626; }
    .adv-input, .adv-select, .adv-textarea {
        width: 100%; background: #ffffff; border: 1px solid #c6d6ea; border-radius: 7px;
        font-size: 0.82rem; font-weight: 600; color: #0f172a; padding: 7px 10px; height: 36px; outline: none;
    }
    .adv-input:focus, .adv-select:focus, .adv-textarea:focus {
        border-color: #0066ff; box-shadow: 0 0 0 3px rgba(0, 102, 255, 0.14);
    }
    .adv-select { appearance: auto; -webkit-appearance: auto; background-image: none !important; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; padding: 0 22px 0 8px; line-height: 34px; }
    .adv-textarea { height: auto; min-height: 76px; resize: vertical; }

    /* Buttons matching Screenshots */
    .adv-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        height: 36px; padding: 0 14px; border-radius: 7px; font-size: 0.8rem; font-weight: 800;
        text-decoration: none; border: 1px solid transparent; cursor: pointer; white-space: nowrap; transition: all 0.14s;
    }
    .adv-btn-green { background: #16a34a; color: #ffffff; border-color: #15803d; }
    .adv-btn-green:hover { background: #15803d; }
    .adv-btn-purple { background: #7c3aed; color: #ffffff; border-color: #6d28d9; }
    .adv-btn-purple:hover { background: #6d28d9; }
    .adv-btn-blue { background: #0b6ef6; color: #ffffff; border-color: #0759cf; }
    .adv-btn-blue:hover { background: #0759cf; }
    .adv-btn-orange { background: #f97316; color: #ffffff; border-color: #ea580c; }
    .adv-btn-orange:hover { background: #ea580c; }
    .adv-btn-red { background: #dc2626; color: #ffffff; border-color: #b91c1c; }
    .adv-btn-red:hover { background: #b91c1c; }
    .adv-btn-white { background: #ffffff; color: #0e2443; border-color: #cbd5e1; }
    .adv-btn-white:hover { background: #f1f5f9; }
    .adv-btn-sm { height: 28px; padding: 0 10px; font-size: 0.74rem; border-radius: 6px; }

    /* Data Grid Table matching Reference */
    .adv-table-wrap { width: 100%; overflow-x: auto; border: 1px solid #d5e2f2; border-radius: 9px; }
    .adv-table { width: 100%; border-collapse: collapse; min-width: 780px; }
    .adv-table thead th {
        background: #083d91; color: #ffffff; font-size: 0.75rem; font-weight: 800;
        padding: 10px 10px; text-align: left; white-space: nowrap; border-bottom: 2px solid #042964;
    }
    .adv-table tbody td {
        padding: 9px 10px; border-bottom: 1px solid #e6eef8; font-size: 0.8rem; color: #0f172a; vertical-align: middle;
    }
    .adv-table tbody tr:nth-child(even) { background: #f9fbff; }
    .adv-table tbody tr:hover { background: #eef5ff; }
    .adv-num { text-align: right; font-variant-numeric: tabular-nums; font-weight: 800; white-space: nowrap; }
    .adv-debit { color: #dc2626; font-weight: 800; }
    .adv-credit { color: #15803d; font-weight: 800; }
    .adv-balance { color: #0b2447; font-weight: 800; }

    .adv-pill-credit { display: inline-flex; padding: 2px 9px; border-radius: 999px; background: #16a34a; color: #fff; font-size: 0.71rem; font-weight: 800; white-space: nowrap; }
    .adv-pill-debit { display: inline-flex; padding: 2px 9px; border-radius: 999px; background: #0ea5e9; color: #fff; font-size: 0.71rem; font-weight: 800; white-space: nowrap; }

    .adv-icon-action {
        width: 28px; height: 28px; border-radius: 6px; border: none; color: #ffffff;
        display: inline-flex; align-items: center; justify-content: center; cursor: pointer; text-decoration: none;
    }
    .adv-act-view { background: #16a34a; }
    .adv-act-edit { background: #0b6ef6; }
    .adv-act-del { background: #dc2626; }
    .adv-act-doc { background: #0056b3; }

    .adv-footer-strip {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px;
        margin-top: 12px; padding-top: 10px;
    }
    .adv-totals-pills { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
    .adv-tot-chip { padding: 6px 14px; border-radius: 7px; font-size: 0.82rem; font-weight: 800; border: 1px solid #cbd5e1; }
    .adv-tot-debit { background: #fff1f2; border-color: #fecdd3; color: #b91c1c; }
    .adv-tot-credit { background: #ecfdf5; border-color: #a7f3d0; color: #15803d; }
    .adv-tot-out { background: #eff6ff; border-color: #bfdbfe; color: #0a3d91; }

    @media (max-width: 1120px) {
        .adv-layout { flex-direction: column; }
        .adv-sidebar { width: 100%; position: static; flex-direction: row; flex-wrap: wrap; }
        .adv-side-pill { flex: 1 1 160px; }
        .adv-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 600px) {
        .adv-shell { padding: 12px; }
        .adv-kpi-grid { grid-template-columns: 1fr; }
        .adv-masthead-art { display: none; }
    }
    @media print {
        .no-print, nav, header, .adv-sidebar, .adv-masthead, .adv-breadcrumb { display: none !important; }
        .adv-shell { background: #ffffff !important; padding: 0 !important; }
        .adv-panel { box-shadow: none !important; border: none !important; }
    }
</style>

<div class="adv-breadcrumb no-print">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span>/</span>
    <a href="{{ route('advance-payments.dashboard') }}">Advance Payment Management</a>
    @foreach($breadcrumbs as $crumb)
        @if($crumb !== 'Advance Payment Management')
            <span>/</span>
            <span style="color:#0e2443;">{{ $crumb }}</span>
        @endif
    @endforeach
</div>

<div class="adv-masthead no-print">
    <div class="adv-masthead-left">
        <div class="adv-masthead-icon">
            <svg width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <h1 class="adv-masthead-title">Advance Payment Management</h1>
            <p class="adv-masthead-sub">Manage customer advances, payments, and ledger records.</p>
        </div>
    </div>
    <div class="adv-masthead-art" aria-hidden="true">
        <div style="display:flex;align-items:flex-end;gap:4px;">
            <span style="width:20px;height:22px;border-radius:4px;background:linear-gradient(180deg,#fbbf24,#b45309);border:1px solid #fef08a;"></span>
            <span style="width:22px;height:32px;border-radius:4px;background:linear-gradient(180deg,#fde047,#ca8a04);border:1px solid #fef9c3;"></span>
            <span style="width:24px;height:44px;border-radius:4px;background:linear-gradient(180deg,#fcd34d,#92400e);border:1px solid #fef08a;"></span>
        </div>
        <div style="width:48px;height:42px;border-radius:7px;background:#0f2b5c;border:2px solid #93c5fd;padding:5px;display:grid;grid-template-columns:repeat(3,1fr);gap:3px;">
            <span style="background:#38bdf8;border-radius:2px;grid-column:span 3;height:8px;"></span>
            <span style="background:#cbd5e1;border-radius:1px;"></span>
            <span style="background:#cbd5e1;border-radius:1px;"></span>
            <span style="background:#f97316;border-radius:1px;"></span>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="adv-alert-success no-print">
        <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
        <span>{{ session('success') }}</span>
    </div>
@endif
@if(session('error'))
    <div class="adv-alert-error no-print">{{ session('error') }}</div>
@endif
@if($errors->any())
    <div class="adv-alert-error no-print">
        @foreach($errors->all() as $err)
            <div>&bull; {{ $err }}</div>
        @endforeach
    </div>
@endif
