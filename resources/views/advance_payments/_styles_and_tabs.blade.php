@php
    $breadcrumbs = $breadcrumbs ?? ['Advance Payment Management'];
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

<style>
    /* =========================================================================
       LOCKED GLOBAL MASTER DESIGN SYSTEM + ADVANCE PAYMENT MODULE
       Font Family: Inter | Strict No-Italic Policy | Curved-Tab + Wave Cards
       ========================================================================= */
    .adv-shell {
        font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        font-style: normal;
        background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 50%, #dcebfa 100%);
        min-height: calc(100vh - 64px);
        padding: 16px 22px 44px;
        color: #0B2863;
        overflow-x: clip;
    }
    .adv-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands),
    .adv-shell *::before,
    .adv-shell *::after {
        box-sizing: border-box;
        font-style: normal !important;
    }
    .adv-shell i[class*="fa-"] { line-height: 1; }

    .adv-container {
        max-width: 1460px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .adv-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
        font-size: 12.5px;
        font-weight: 700;
        color: #475569;
    }
    .adv-breadcrumb a { color: #0052B4; text-decoration: none; font-weight: 700; }
    .adv-breadcrumb a:hover { text-decoration: underline; }

    /* Top Master Header Banner matching Software Lock PDF Royal Blue Pattern + Uploaded Coins Artwork */
    .adv-masthead {
        width: 100%;
        min-height: 94px;
        padding: 16px 24px;
        border-radius: 14px;
        border: 2px solid #FFFFFF;
        background: linear-gradient(90deg, #00449E 0%, #065AC7 55%, #0866D9 100%);
        box-shadow: 0 8px 22px rgba(0, 65, 130, 0.20);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        position: relative;
        overflow: hidden;
    }
    .adv-masthead::after {
        content: "";
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        width: 390px;
        max-width: 46%;
        background-image: url("{{ asset('images/advance-payment-coins.jpg') }}");
        background-position: right center;
        background-repeat: no-repeat;
        background-size: cover;
        -webkit-mask-image: linear-gradient(90deg, transparent 0%, rgba(0, 0, 0, 0.55) 24%, #000000 50%);
        mask-image: linear-gradient(90deg, transparent 0%, rgba(0, 0, 0, 0.55) 24%, #000000 50%);
        pointer-events: none;
        z-index: 1;
    }
    .adv-masthead-left {
        display: flex;
        align-items: center;
        gap: 15px;
        position: relative;
        z-index: 2;
        max-width: 70%;
    }
    .adv-masthead-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: linear-gradient(180deg, #FFFFFF 0%, #EFF6FF 100%);
        color: #0866D9;
        border: 1.5px solid #BFDBFE;
        border-bottom: 3px solid #93C5FD;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        box-shadow: 0 6px 14px rgba(0, 29, 74, 0.28);
        flex-shrink: 0;
    }
    .adv-masthead-divider {
        width: 2px;
        height: 44px;
        background: rgba(255, 255, 255, 0.55);
        flex-shrink: 0;
    }
    .adv-masthead-title {
        margin: 0;
        font-size: 22px;
        font-weight: 800;
        color: #FFFFFF;
        line-height: 1.2;
        letter-spacing: -0.01em;
        text-shadow: 0 1px 3px rgba(0, 29, 74, 0.25);
    }
    .adv-masthead-sub {
        margin: 3px 0 0;
        font-size: 13px;
        color: #E3F2FD;
        font-weight: 600;
    }

    .adv-alert-success {
        background: #ECFDF5;
        border: 1.5px solid #86EFAC;
        color: #065F46;
        border-radius: 12px;
        padding: 11px 16px;
        font-weight: 700;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 9px;
    }
    .adv-alert-error {
        background: #FFF1F2;
        border: 1.5px solid #FDA4AF;
        color: #9F1239;
        border-radius: 12px;
        padding: 11px 16px;
        font-weight: 700;
        font-size: 13px;
    }

    /* Top Horizontal Merged Segmented Navigation Bar with Sliding Round Active Pill */
    .adv-layout { display: flex; flex-direction: column; align-items: stretch; gap: 16px; }
    .adv-sidebar {
        position: relative;
        width: 100%;
        background: #F4F8FF;
        border: 2px solid #1565C0;
        border-radius: 15px;
        padding: 5px;
        display: flex;
        flex-direction: row;
        flex-wrap: nowrap;
        align-items: center;
        gap: 0px;
        overflow-x: auto;
        scrollbar-width: none;
        box-shadow: inset 0 2px 6px rgba(15, 45, 95, 0.08), 0 4px 14px rgba(21, 101, 192, 0.11);
    }
    .adv-sidebar::-webkit-scrollbar { display: none; }

    .adv-tab-slider {
        position: absolute;
        top: 5px;
        bottom: 5px;
        left: 0;
        width: 0;
        border-radius: 9999px;
        z-index: 1;
        pointer-events: none;
        opacity: 0;
        transition: transform 0.34s cubic-bezier(0.22, 1, 0.36, 1), width 0.34s cubic-bezier(0.22, 1, 0.36, 1), background 0.25s ease, box-shadow 0.25s ease;
    }
    .adv-tab-slider.slider-blue   { background: linear-gradient(135deg, #00449E 0%, #0866D9 100%); box-shadow: 0 4px 12px rgba(0, 82, 180, 0.30), inset 0 1px 0 rgba(255, 255, 255, 0.32); }
    .adv-tab-slider.slider-cyan   { background: linear-gradient(135deg, #0369A1 0%, #0284C7 100%); box-shadow: 0 4px 12px rgba(2, 132, 199, 0.30), inset 0 1px 0 rgba(255, 255, 255, 0.32); }
    .adv-tab-slider.slider-indigo { background: linear-gradient(135deg, #B45309 0%, #D97706 100%); box-shadow: 0 4px 12px rgba(180, 83, 9, 0.30), inset 0 1px 0 rgba(255, 255, 255, 0.32); }
    .adv-tab-slider.slider-green  { background: linear-gradient(135deg, #047857 0%, #16A34A 100%); box-shadow: 0 4px 12px rgba(22, 163, 74, 0.30), inset 0 1px 0 rgba(255, 255, 255, 0.32); }
    .adv-tab-slider.slider-red    { background: linear-gradient(135deg, #B91C1C 0%, #DC2626 100%); box-shadow: 0 4px 12px rgba(220, 38, 38, 0.30), inset 0 1px 0 rgba(255, 255, 255, 0.32); }

    .adv-side-pill {
        position: relative;
        z-index: 2;
        flex: 1 1 0;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 8px 14px;
        border-radius: 9999px;
        background: transparent;
        border: none;
        color: #0B2863;
        font-size: 13.5px;
        font-weight: 700;
        letter-spacing: 0.01em;
        text-decoration: none;
        white-space: nowrap;
        box-shadow: none;
        transition: color 0.22s ease;
    }
    .adv-side-pill-ico {
        width: 30px;
        height: 30px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13.5px;
        flex-shrink: 0;
        box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.72), 0 1px 2px rgba(15, 45, 95, 0.08);
        transition: background 0.22s ease, color 0.22s ease, border-color 0.22s ease;
    }
    .adv-side-pill.tone-blue .adv-side-pill-ico    { background: #DBEAFE; color: #0052B4; border: 1px solid #BFDBFE; }
    .adv-side-pill.tone-cyan .adv-side-pill-ico    { background: #E0F2FE; color: #0284C7; border: 1px solid #BAE6FD; }
    .adv-side-pill.tone-indigo .adv-side-pill-ico  { background: #FEF3C7; color: #D97706; border: 1px solid #FDE68A; }
    .adv-side-pill.tone-green .adv-side-pill-ico   { background: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0; }
    .adv-side-pill.tone-red .adv-side-pill-ico     { background: #FEE2E2; color: #DC2626; border: 1px solid #FECACA; }

    .adv-side-pill:not(.is-active):hover {
        color: #0052B4;
    }
    .adv-side-pill:not(.is-active).tone-cyan:hover   { color: #0369A1; }
    .adv-side-pill:not(.is-active).tone-indigo:hover { color: #B45309; }
    .adv-side-pill:not(.is-active).tone-green:hover  { color: #047857; }
    .adv-side-pill:not(.is-active).tone-red:hover    { color: #B91C1C; }

    .adv-sidebar:not(.has-slider) .adv-side-pill.is-active.tone-blue   { background: linear-gradient(135deg, #00449E 0%, #0866D9 100%); box-shadow: 0 4px 12px rgba(0, 82, 180, 0.30); }
    .adv-sidebar:not(.has-slider) .adv-side-pill.is-active.tone-cyan   { background: linear-gradient(135deg, #0369A1 0%, #0284C7 100%); box-shadow: 0 4px 12px rgba(2, 132, 199, 0.30); }
    .adv-sidebar:not(.has-slider) .adv-side-pill.is-active.tone-indigo { background: linear-gradient(135deg, #B45309 0%, #D97706 100%); box-shadow: 0 4px 12px rgba(180, 83, 9, 0.30); }
    .adv-sidebar:not(.has-slider) .adv-side-pill.is-active.tone-green  { background: linear-gradient(135deg, #047857 0%, #16A34A 100%); box-shadow: 0 4px 12px rgba(22, 163, 74, 0.30); }
    .adv-sidebar:not(.has-slider) .adv-side-pill.is-active.tone-red    { background: linear-gradient(135deg, #B91C1C 0%, #DC2626 100%); box-shadow: 0 4px 12px rgba(220, 38, 38, 0.30); }
    .adv-side-pill.is-active {
        color: #FFFFFF;
    }
    .adv-side-pill.is-active .adv-side-pill-ico {
        background: rgba(255, 255, 255, 0.22);
        border-color: rgba(255, 255, 255, 0.36);
        color: #FFFFFF;
        box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.28);
    }

    .adv-main { width: 100%; flex: 1 1 auto; min-width: 0; display: flex; flex-direction: column; gap: 16px; }

    /* Lock PDF Curved-Tab Section Card (2px solid #1565C0) */
    .adv-panel {
        background: #FFFFFF;
        border: 2px solid #1565C0;
        border-radius: 14px;
        box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11);
        overflow: hidden;
    }
    .adv-panel-head {
        display: flex;
        flex-wrap: wrap;
        align-items: stretch;
        justify-content: space-between;
        gap: 10px;
        background: #F5F8FE;
        border-bottom: 2px solid #1565C0;
        min-height: 48px;
        padding-right: 16px;
    }
    .adv-tab-group { display: flex; align-items: stretch; flex: 0 0 auto; max-width: 100%; }
    .adv-panel-title {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
        color: #FFFFFF;
        font-size: 14.5px;
        font-weight: 700;
        padding: 7px 14px;
        min-width: 245px;
        white-space: nowrap;
    }
    .adv-tab-ico {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #FFFFFF;
        color: #0866D9;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 16px;
        box-shadow: 0 1px 4px rgba(0, 38, 100, 0.16);
    }
    .adv-curved-cap {
        width: 34px;
        height: auto;
        min-height: 48px;
        flex-shrink: 0;
        display: block;
        margin-left: -1px;
    }
    .adv-panel-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        padding: 6px 0;
    }
    .adv-panel-body { padding: 14px 16px 16px; }

    /* Lock PDF Curved-Wave KPI Summary Cards */
    .adv-kpi-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 13px; }
    .adv-kpi-card {
        position: relative;
        overflow: hidden;
        border-radius: 18px;
        padding: 14px 14px 22px;
        display: flex;
        align-items: center;
        gap: 12px;
        border: 2px solid #93C5FD;
        min-height: 98px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.07);
        min-width: 0;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .adv-kpi-card:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(15, 23, 42, 0.11); }
    .adv-kpi-wave {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        width: 100%;
        height: 24px;
        pointer-events: none;
        z-index: 1;
    }
    .adv-kpi-blue   { background: #EAF3FF; border-color: #60A5FA; color: #0B2863; }
    .adv-kpi-blue   .adv-kpi-icon { background: #1D4ED8; border-bottom: 4px solid #07255e; box-shadow: 0 8px 18px rgba(29, 78, 216, 0.35); }
    .adv-kpi-blue   .adv-kpi-wave { color: #1D4ED8; }
    .adv-kpi-green  { background: #E9FBF0; border-color: #4ADE80; color: #14532D; }
    .adv-kpi-green  .adv-kpi-icon { background: #16A34A; border-bottom: 4px solid #064e3b; box-shadow: 0 8px 18px rgba(22, 163, 74, 0.35); }
    .adv-kpi-green  .adv-kpi-wave { color: #16A34A; }
    .adv-kpi-purple { background: #F4ECFF; border-color: #A855F7; color: #4C1D95; }
    .adv-kpi-purple .adv-kpi-icon { background: #7C3AED; border-bottom: 4px solid #4c1d95; box-shadow: 0 8px 18px rgba(124, 58, 237, 0.35); }
    .adv-kpi-purple .adv-kpi-wave { color: #7C3AED; }
    .adv-kpi-amber  { background: #FFF7ED; border-color: #FB923C; color: #9A3412; }
    .adv-kpi-amber  .adv-kpi-icon { background: #EA580C; border-bottom: 4px solid #9a3412; box-shadow: 0 8px 18px rgba(234, 88, 12, 0.35); }
    .adv-kpi-amber  .adv-kpi-wave { color: #EA580C; }

    .adv-kpi-icon {
        position: relative;
        z-index: 2;
        width: 50px;
        height: 50px;
        border-radius: 14px;
        border-top: 1.5px solid rgba(255, 255, 255, 0.4);
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
        box-shadow: 0 6px 14px rgba(15, 23, 42, 0.22), inset 0 -3px 0 rgba(0, 0, 0, 0.18);
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .adv-kpi-card:hover .adv-kpi-icon {
        transform: scale(1.08) rotate(-4deg);
    }
    .adv-kpi-body {
        position: relative;
        z-index: 2;
        min-width: 0;
        flex: 1;
        text-align: center;
    }
    .adv-kpi-lbl { font-size: 13.5px; font-weight: 700; line-height: 1.2; }
    .adv-kpi-val { font-size: clamp(16px, 1.32vw, 20px); font-weight: 800; line-height: 1.2; margin-top: 3px; font-variant-numeric: tabular-nums; }
    .adv-kpi-sub { font-size: 11px; font-weight: 600; opacity: 0.85; margin-top: 3px; }

    /* Filters Bar */
    .adv-filter-bar {
        display: flex; flex-wrap: wrap; align-items: flex-end; gap: 10px;
        padding: 12px 14px; background: #F4F8FF; border: 1.5px solid #B6D4F6; border-radius: 12px;
    }
    .adv-filter-col { flex: 1 1 140px; min-width: 125px; }
    .adv-label { display: block; font-size: 12px; font-weight: 700; color: #0B2863; margin-bottom: 5px; }
    .adv-label .req { color: #DC2626; }
    .adv-filter-bar > div { min-width: 0; }
    .adv-input, .adv-select, .adv-textarea {
        width: 100% !important; min-width: 0 !important; max-width: 100% !important; box-sizing: border-box !important;
        background: #FFFFFF; border: 1.5px solid #9DC0EC; border-radius: 8px;
        font-size: 12.5px; font-weight: 600; color: #0F172A; padding: 7px 10px; height: 38px; outline: none;
    }
    .adv-input:focus, .adv-select:focus, .adv-textarea:focus {
        border-color: #1565C0; box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.14);
    }
    .adv-select {
        overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
        padding: 0 24px 0 10px; line-height: 36px; font-weight: 600;
    }
    .adv-textarea { height: auto; min-height: 78px; resize: vertical; }

    /* Input with Left Icon */
    .adv-input-ico-wrap { position: relative; }
    .adv-input-ico-wrap i {
        position: absolute; left: 11px; top: 50%; transform: translateY(-50%);
        color: #0052B4; font-size: 14px; pointer-events: none;
    }
    .adv-input-ico-wrap .adv-input { padding-left: 34px; }

    /* Buttons matching Software Theme + Larger Icons */
    .adv-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 7px;
        height: 37px; padding: 0 15px; border-radius: 9px; font-size: 12.5px; font-weight: 700;
        text-decoration: none; border: 1px solid transparent; cursor: pointer; white-space: nowrap; transition: all 0.14s ease;
    }
    .adv-btn i { font-size: 14px; }
    .adv-btn-green { background: #16A34A; color: #FFFFFF; border-color: #15803D; }
    .adv-btn-green:hover { background: #15803D; }
    .adv-btn-purple { background: #7C3AED; color: #FFFFFF; border-color: #6D28D9; }
    .adv-btn-purple:hover { background: #6D28D9; }
    .adv-btn-blue { background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%); color: #FFFFFF; border-color: #00449E; }
    .adv-btn-blue:hover { filter: brightness(1.06); }
    .adv-btn-orange { background: #F97316; color: #FFFFFF; border-color: #EA580C; }
    .adv-btn-orange:hover { background: #EA580C; }
    .adv-btn-red { background: #DC2626; color: #FFFFFF; border-color: #B91C1C; }
    .adv-btn-red:hover { background: #B91C1C; }
    .adv-btn-white { background: #FFFFFF; color: #0B2863; border: 1.5px solid #9DC0EC; }
    .adv-btn-white:hover { background: #EFF6FF; border-color: #1565C0; }
    .adv-btn-sm { height: 32px; padding: 0 12px; font-size: 12px; border-radius: 8px; }

    /* Lock PDF Rounded Separated Center Table — Zero Horizontal Scrollbar */
    .adv-table-wrap {
        width: 100%;
        border: 1.5px solid #B6D4F6;
        border-radius: 12px;
        padding: 5px;
        background: #FFFFFF;
        overflow-x: hidden;
    }
    .adv-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 2px;
        table-layout: auto;
    }
    .adv-table thead th {
        background: #D6E7FA;
        color: #0B2863;
        font-size: 11.5px;
        font-weight: 700;
        padding: 7px 6px;
        text-align: center;
        white-space: normal;
        line-height: 1.2;
        border-radius: 7px;
        border: 1px solid #BBD6F2;
        vertical-align: middle;
    }
    .adv-table tbody td {
        background: #FFFFFF;
        padding: 7px 6px;
        border: 1px solid #E3F2FD;
        border-radius: 7px;
        font-size: 11.5px;
        line-height: 1.28;
        font-weight: 500;
        color: #111827;
        text-align: center;
        vertical-align: middle;
        overflow-wrap: anywhere;
    }
    .adv-table-compact thead th {
        font-size: 11px;
        padding: 6px 4px;
    }
    .adv-table-compact tbody td {
        font-size: 11px;
        padding: 6px 4px;
    }
    .adv-table-history thead th {
        font-size: 10.5px;
        padding: 6px 3px;
    }
    .adv-table-history tbody td {
        font-size: 10.5px;
        padding: 6px 3px;
    }
    .adv-table-history .adv-pill-credit,
    .adv-table-history .adv-pill-debit {
        font-size: 10px;
        padding: 2px 7px;
    }
    .adv-table-history .adv-icon-action {
        width: 26px;
        height: 26px;
        font-size: 11.5px;
    }
    .adv-table tbody tr:hover td { background: #F4F9FF; }
    .adv-num { text-align: center !important; font-variant-numeric: tabular-nums; font-weight: 700; white-space: nowrap; }
    .adv-debit { color: #DC2626 !important; font-weight: 700 !important; }
    .adv-credit { color: #15803D !important; font-weight: 700 !important; }
    .adv-balance { color: #0B2863 !important; font-weight: 800 !important; }

    .adv-pill-credit { display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 999px; background: #DCFCE7; color: #15803D; border: 1px solid #86EFAC; font-size: 11.5px; font-weight: 700; white-space: nowrap; }
    .adv-pill-debit  { display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 999px; background: #DBEAFE; color: #0052B4; border: 1px solid #93C5FD; font-size: 11.5px; font-weight: 700; white-space: nowrap; }

    /* Lock PDF Pastel Circular Action Buttons */
    .adv-icon-action {
        width: 31px;
        height: 31px;
        border-radius: 50%;
        border: 1px solid transparent;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13.5px;
        cursor: pointer;
        text-decoration: none;
        transition: transform 0.12s ease, filter 0.12s ease;
    }
    .adv-icon-action:hover { transform: scale(1.08); filter: brightness(0.95); }
    .adv-act-view { background: #DCFCE7 !important; color: #15803D !important; border-color: #86EFAC !important; }
    .adv-act-edit { background: #FEF9C3 !important; color: #B45309 !important; border-color: #FDE047 !important; }
    .adv-act-del  { background: #FEE2E2 !important; color: #DC2626 !important; border-color: #FCA5A5 !important; }
    .adv-act-doc  { background: #F3E8FF !important; color: #7C3AED !important; border-color: #D8B4FE !important; }

    .adv-footer-strip {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px;
        margin-top: 12px; padding-top: 6px;
    }
    .adv-totals-pills { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
    .adv-tot-chip { padding: 7px 14px; border-radius: 9px; font-size: 12.5px; font-weight: 800; border: 1.5px solid #CBD5E1; }
    .adv-tot-debit { background: #FFF1F2; border-color: #FDA4AF; color: #B91C1C; }
    .adv-tot-credit { background: #ECFDF5; border-color: #86EFAC; color: #15803D; }
    .adv-tot-out { background: #EFF6FF; border-color: #93C5FD; color: #0052B4; }

    @media (max-width: 1240px) {
        .adv-layout { flex-direction: column; }
        .adv-sidebar { width: 100%; flex-wrap: wrap; }
        .adv-side-pill { flex: 1 1 170px; }
        .adv-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .adv-masthead-left { max-width: 100%; }
    }
    @media (max-width: 600px) {
        .adv-shell { padding: 12px; }
        .adv-kpi-grid { grid-template-columns: 1fr; }
    }
    @media print {
        .no-print, nav, header, .adv-sidebar, .adv-masthead, .adv-breadcrumb { display: none !important; }
        .adv-shell { background: #FFFFFF !important; padding: 0 !important; }
        .adv-panel { box-shadow: none !important; border: none !important; }
    }
</style>

<div class="adv-breadcrumb no-print">
    <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house" style="margin-right:4px;"></i>Dashboard</a>
    <span style="color:#94A3B8;">/</span>
    <a href="{{ route('advance-payments.dashboard') }}">Advance Payment Management</a>
    @foreach($breadcrumbs as $crumb)
        @if($crumb !== 'Advance Payment Management')
            <span style="color:#94A3B8;">/</span>
            <span style="color:#0B2863;">{{ $crumb }}</span>
        @endif
    @endforeach
</div>

<div class="adv-masthead no-print">
    <div class="adv-masthead-left">
        <div class="adv-masthead-icon" aria-hidden="true">
            <x-master-icon type="advance_payment" />
        </div>
        <div class="adv-masthead-divider" aria-hidden="true"></div>
        <div>
            <h1 class="adv-masthead-title">Advance Payment Management</h1>
            <p class="adv-masthead-sub">Manage Customer Advances, Payments &amp; Ledger Records</p>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="adv-alert-success no-print">
        <i class="fa-solid fa-circle-check" style="font-size:17px;"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif
@if(session('error'))
    <div class="adv-alert-error no-print">
        <i class="fa-solid fa-circle-exclamation" style="margin-right:6px;font-size:16px;"></i>{{ session('error') }}
    </div>
@endif
@if($errors->any())
    <div class="adv-alert-error no-print">
        @foreach($errors->all() as $err)
            <div><i class="fa-solid fa-circle-exclamation" style="margin-right:6px;"></i>{{ $err }}</div>
        @endforeach
    </div>
@endif

@php
    $advDeptDir = \App\Models\Department::orderBy('name')
        ->get(['id', 'name', 'code', 'head_of_department', 'contact_no'])
        ->map(fn ($d) => [
            'department_id' => (string) $d->id,
            'department_name' => (string) $d->name,
            'cost_centre' => (string) ($d->code ?? ''),
            'contact_person' => (string) ($d->head_of_department ?: $d->name),
            'contact_no' => (string) ($d->contact_no ?? ''),
        ]);

    $advTxDir = \App\Models\AdvanceTransaction::with('department:id,name,code,head_of_department,contact_no')
        ->latest('id')
        ->limit(200)
        ->get()
        ->map(fn ($t) => [
            'department_id' => (string) ($t->department_id ?? ''),
            'department_name' => (string) ($t->department?->name ?? ''),
            'cost_centre' => (string) ($t->cost_centre ?: ($t->department?->code ?? '')),
            'contact_person' => (string) ($t->contact_person ?: ($t->department?->head_of_department ?: ($t->department?->name ?? ''))),
            'contact_no' => (string) ($t->contact_no ?: ($t->department?->contact_no ?? '')),
        ]);

    $advCascadeDirectory = $advTxDir->concat($advDeptDir)->values();
@endphp

<script>
    (function () {
        if (window.__advCascadeInit) return;
        window.__advCascadeInit = true;
        const ADV_DIRECTORY = @json($advCascadeDirectory);

        function setFieldValue(el, val) {
            if (!el || !val) return;
            const target = String(val).trim();
            if (!target) return;

            if (el.tagName === 'SELECT') {
                const lower = target.toLowerCase();
                let found = Array.from(el.options).find(o => o.value.trim().toLowerCase() === lower);
                if (!found) {
                    const opt = document.createElement('option');
                    opt.value = target;
                    opt.textContent = target;
                    el.appendChild(opt);
                } else {
                    el.value = found.value;
                    return;
                }
            }
            el.value = target;
        }

        function attachCascade(form) {
            const cpEl = form.querySelector('[name="filter_contact_person"]');
            const cnEl = form.querySelector('[name="filter_contact_no"]');
            const ccEl = form.querySelector('[name="filter_cost_centre"]');
            const dpEl = form.querySelector('[name="customer_id"], [name="filter_department_id"]');
            if (!cpEl && !cnEl && !ccEl && !dpEl) return;

            function findMatch(field, val) {
                const v = String(val || '').trim().toLowerCase();
                if (!v) return null;
                return ADV_DIRECTORY.find(r => String(r[field] || '').trim().toLowerCase() === v)
                    || ADV_DIRECTORY.find(r => String(r[field] || '').trim().toLowerCase().includes(v));
            }

            function applyRec(rec, except) {
                if (!rec) return;
                if (except !== 'cp' && cpEl && rec.contact_person) setFieldValue(cpEl, rec.contact_person);
                if (except !== 'cn' && cnEl && rec.contact_no) setFieldValue(cnEl, rec.contact_no);
                if (except !== 'cc' && ccEl && rec.cost_centre) setFieldValue(ccEl, rec.cost_centre);
                if (except !== 'dp' && dpEl && rec.department_id) setFieldValue(dpEl, rec.department_id);
            }

            cpEl?.addEventListener('change', () => applyRec(findMatch('contact_person', cpEl.value), 'cp'));
            ccEl?.addEventListener('change', () => applyRec(findMatch('cost_centre', ccEl.value), 'cc'));
            dpEl?.addEventListener('change', () => applyRec(findMatch('department_id', dpEl.value), 'dp'));
            cnEl?.addEventListener('change', () => applyRec(findMatch('contact_no', cnEl.value), 'cn'));
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('form.adv-cascade-form').forEach(attachCascade);
        });
    })();
</script>
