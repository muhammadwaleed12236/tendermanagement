<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .tsp-page,
    .tsp-page *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
        font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
        font-style: normal !important;
        box-sizing: border-box;
    }
    .tsp-page i[class*="fa-"] {
        box-sizing: border-box;
        line-height: 1;
    }
    .tsp-page {
        background: #F4F7FB;
        min-height: calc(100vh - 64px);
        padding: 18px 20px 36px;
    }
    .tsp-container {
        max-width: 1440px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    /* 1. MASTER HEADER BANNER (Locked PDF Standard) */
    .tsp-banner {
        width: 100%;
        min-height: 92px;
        padding: 16px 24px;
        border-radius: 14px;
        border: 2px solid #FFFFFF;
        background: linear-gradient(90deg, #0052B4 0%, #0066CC 52%, #0073E6 100%);
        box-shadow: 0px 4px 12px rgba(0, 65, 130, 0.15);
        position: relative;
        overflow: hidden;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }
    .tsp-banner-waves {
        position: absolute;
        right: 0;
        top: 0;
        bottom: 0;
        width: 520px;
        max-width: 65%;
        pointer-events: none;
        z-index: 1;
    }
    .tsp-banner-secretariat {
        display: none;
        position: absolute;
        right: 22px;
        bottom: 0;
        z-index: 1;
        opacity: 0.20;
        pointer-events: none;
        line-height: 0;
    }
    @media (min-width: 900px) {
        .tsp-banner-secretariat { display: block; }
    }
    .tsp-banner-left {
        display: flex;
        align-items: center;
        position: relative;
        z-index: 3;
        min-width: 0;
    }
    .tsp-banner-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        background: #FF9800;
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
    }
    .tsp-banner-divider {
        width: 2px;
        height: 44px;
        background: rgba(255, 255, 255, 0.65);
        margin: 0 16px;
        flex-shrink: 0;
    }
    .tsp-banner-title {
        margin: 0;
        font-size: 21px;
        font-weight: 700;
        color: #FFFFFF;
        line-height: 27px;
        letter-spacing: -0.01em;
    }
    .tsp-banner-sub {
        margin: 2px 0 0;
        font-size: 13px;
        font-weight: 400;
        color: #E3F2FD;
        line-height: 18px;
    }
    .tsp-banner-search {
        position: relative;
        z-index: 3;
        min-width: 280px;
        flex: 0 1 350px;
    }
    .tsp-banner-search input {
        width: 100%;
        height: 38px;
        border-radius: 9px;
        border: 1px solid rgba(255, 255, 255, 0.85);
        padding: 0 38px 0 13px;
        font-size: 12.5px;
        font-weight: 600;
        color: #0F172A;
        background: rgba(255, 255, 255, 0.96);
        outline: none;
        box-shadow: 0 2px 8px rgba(0, 38, 100, 0.14);
    }
    .tsp-banner-search button {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: none;
        color: #0052B4;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
    }

    /* Module Sub-Navigation Strip (Evenly Stretched Left-to-Right, Zero Overflow at 1440px) */
    .tsp-subnav {
        display: flex;
        flex-wrap: nowrap;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        gap: 4px;
        background: #FFFFFF;
        border: 1.5px solid #BFDBFE;
        border-radius: 12px;
        padding: 6px 7px;
        box-shadow: 0 2px 8px rgba(21, 101, 192, 0.05);
        overflow-x: auto;
        scrollbar-width: none;
    }
    .tsp-subnav::-webkit-scrollbar { display: none; }
    .tsp-nav-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        flex: 1 1 auto;
        gap: 4px;
        height: 33px;
        padding: 0 6px;
        border-radius: 9px;
        font-size: 10.75px;
        letter-spacing: -0.015em;
        font-weight: 700;
        color: #0B2863;
        background: #F8FAFC;
        border: 1px solid #D1E2F8;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.14s ease;
    }
    .tsp-nav-pill svg { flex-shrink: 0; width: 13px; height: 13px; }
    .tsp-nav-pill:hover { background: #EFF6FF; border-color: #93C5FD; }
    .tsp-nav-pill.active {
        background: linear-gradient(180deg, #1D75F0 0%, #0C52C9 100%);
        border-color: #0B4AB8;
        color: #FFFFFF;
        box-shadow: 0 3px 9px rgba(13, 82, 201, 0.25);
    }

    /* Filter Bar Card */
    .tsp-filter-bar {
        background: #FFFFFF;
        border: 1.5px solid #BFDBFE;
        border-radius: 13px;
        padding: 12px 15px;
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
        font-size: 11.5px;
        font-weight: 700;
        color: #0B2863;
    }
    .tsp-input,
    .tsp-select,
    .tsp-textarea {
        width: 100%;
        height: 37px;
        background: #FFFFFF;
        border: 1.5px solid #9DC0EC;
        border-radius: 8px;
        padding: 0 10px;
        font-size: 12.5px;
        font-weight: 600;
        color: #0F172A;
        outline: none;
        box-shadow: 0 2px 5px rgba(21, 101, 192, 0.06);
    }
    .tsp-input:focus,
    .tsp-select:focus,
    .tsp-textarea:focus {
        border-color: #1D75F0;
        box-shadow: 0 0 0 3px rgba(29, 117, 240, 0.12);
    }
    .tsp-textarea { height: auto; padding: 8px 10px; resize: vertical; }
    .tsp-select,
    .tsp-page select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' viewBox='0 0 24 24' stroke='%230B2863' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 9px center;
        padding-right: 28px;
        cursor: pointer;
        font-weight: 600 !important;
    }
    .tsp-page select option { font-weight: 600; }

    /* Buttons (with crisp icons + Award Documents Save & PDF buttons) */
    .tsp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 38px;
        padding: 0 15px;
        border-radius: 9px;
        font-size: 12.5px;
        font-weight: 700;
        border: 1px solid transparent;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
        transition: filter 0.14s ease, background 0.14s ease;
    }
    .tsp-btn svg { flex-shrink: 0; }
    .tsp-btn:hover { filter: brightness(1.05); }
    .tsp-btn-sm { height: 32px; padding: 0 12px; font-size: 12px; border-radius: 8px; }
    .tsp-btn-blue   { background: linear-gradient(180deg, #1D75F0, #0C52C9); border-color: #0B4AB8; color: #FFFFFF; box-shadow: 0 2px 6px rgba(13, 82, 201, 0.22); }
    .tsp-btn-green  { background: linear-gradient(180deg, #16A34A, #15803D); border-color: #166534; color: #FFFFFF; box-shadow: 0 2px 6px rgba(21, 128, 61, 0.22); }
    .tsp-btn-purple { background: linear-gradient(180deg, #7C3AED, #5B21B6); border-color: #4C1D95; color: #FFFFFF; box-shadow: 0 2px 6px rgba(91, 33, 182, 0.22); }
    .tsp-btn-white  { background: #FFFFFF; border-color: #9DC0EC; color: #0B2863; box-shadow: 0 2px 5px rgba(21, 101, 192, 0.06); }
    .tsp-btn-white:hover { filter: none; background: #EFF6FF; border-color: #93C5FD; }
    .tsp-attach-has-file {
        background: #ECFDF5 !important;
        border: 1.5px solid #22C55E !important;
        color: #15803D !important;
    }

    /* Award-Documents Style Save & PDF Pill Buttons */
    .tsp-btn-save-doc {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 40px;
        padding: 0 16px;
        border-radius: 10px;
        background: linear-gradient(180deg, #008A20 0%, #006614 100%);
        border: 1.5px solid #22C55E;
        color: #FFFFFF;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
        box-shadow: 0 3px 9px rgba(0, 102, 20, 0.25);
    }
    .tsp-btn-save-doc:hover { filter: brightness(1.06); }
    .tsp-btn-pdf-doc {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 40px;
        padding: 0 16px;
        border-radius: 10px;
        background: linear-gradient(180deg, #C81414 0%, #8E0B0B 100%);
        border: 1.5px solid #EF4444;
        color: #FFFFFF;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
        box-shadow: 0 3px 9px rgba(142, 11, 11, 0.25);
    }
    .tsp-btn-pdf-doc:hover { filter: brightness(1.06); }
    .tsp-btn-sep {
        width: 1.5px;
        height: 19px;
        background: rgba(255, 255, 255, 0.72);
        border-radius: 1px;
        flex-shrink: 0;
    }

    /* 2. LOCKED CURVED WAVE KPI CARDS (Sidebar-Aware Balanced Grid) */
    .tsp-kpi-row-6 {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 13px;
    }
    .tsp-kpi-row-7 {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
    }
    .tsp-kpi-row-5 {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 13px;
    }
    @media (min-width: 1260px) {
        .tsp-kpi-row-7 { grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 9px; }
        .tsp-kpi-row-7 .tsp-kpi-box { padding: 12px 9px 20px; gap: 8px; }
        .tsp-kpi-row-7 .tsp-kpi-ico { width: 38px; height: 38px; border-radius: 11px; }
        .tsp-kpi-row-7 .tsp-kpi-ico i { font-size: 17px; }
        .tsp-kpi-row-7 .tsp-kpi-label { font-size: 11.5px; }
        .tsp-kpi-row-7 .tsp-kpi-val { font-size: 15px; }
    }
    @media (min-width: 1540px) {
        .tsp-kpi-row-6 { grid-template-columns: repeat(6, minmax(0, 1fr)); }
    }
    @media (min-width: 1380px) {
        .tsp-kpi-row-5 { grid-template-columns: repeat(5, minmax(0, 1fr)); }
    }
    @media (max-width: 760px) {
        .tsp-kpi-row-6, .tsp-kpi-row-7, .tsp-kpi-row-5 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 480px) {
        .tsp-kpi-row-6, .tsp-kpi-row-7, .tsp-kpi-row-5 { grid-template-columns: minmax(0, 1fr); }
    }
    .tsp-kpi-box {
        position: relative;
        overflow: hidden;
        border-radius: 20px;
        padding: 14px 13px 22px;
        display: flex;
        align-items: center;
        gap: 11px;
        border: 2px solid #5900B8;
        background: #F3E8FF;
        min-height: 98px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .tsp-kpi-box:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 16px rgba(15, 23, 42, 0.10);
    }
    .tsp-kpi-wave {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        width: 100%;
        height: 24px;
        pointer-events: none;
        z-index: 1;
    }
    .tsp-kpi-ico {
        position: relative;
        z-index: 2;
        width: 44px;
        height: 44px;
        border-radius: 14px;
        border-top: 1.5px solid rgba(255, 255, 255, 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: #FFFFFF;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.28);
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .tsp-kpi-box:hover .tsp-kpi-ico {
        transform: scale(1.08) rotate(-4deg);
    }
    .tsp-kpi-ico i { font-size: 22px; color: #FFFFFF; }
    .tsp-kpi-ico svg { width: 24px; height: 24px; display: block; }
    .tsp-kpi-body {
        position: relative;
        z-index: 2;
        flex: 1;
        min-width: 0;
        text-align: center;
    }
    .tsp-kpi-label { font-size: 14px; font-weight: 700; line-height: 1.2; margin-bottom: 3px; }
    .tsp-kpi-val   { font-size: 17px; font-weight: 800; color: #111111; line-height: 1.15; white-space: nowrap; }

    /* Lock PDF KPI Card Palettes */
    .tsp-kpi-1 { background: #EAF0FA; border-color: #173870; }
    .tsp-kpi-1 .tsp-kpi-ico { background: #173870; border-bottom: 4px solid #0b1c3b; box-shadow: 0 8px 18px rgba(23, 56, 112, 0.35); }
    .tsp-kpi-1 .tsp-kpi-label, .tsp-kpi-1 .tsp-kpi-wave { color: #173870; }

    .tsp-kpi-2 { background: #EDF5E9; border-color: #315D32; }
    .tsp-kpi-2 .tsp-kpi-ico { background: #315D32; border-bottom: 4px solid #183219; box-shadow: 0 8px 18px rgba(49, 93, 50, 0.35); }
    .tsp-kpi-2 .tsp-kpi-label, .tsp-kpi-2 .tsp-kpi-wave { color: #315D32; }

    .tsp-kpi-3 { background: #F3E8FF; border-color: #5900B8; }
    .tsp-kpi-3 .tsp-kpi-ico { background: #5900B8; border-bottom: 4px solid #300066; box-shadow: 0 8px 18px rgba(89, 0, 184, 0.35); }
    .tsp-kpi-3 .tsp-kpi-label, .tsp-kpi-3 .tsp-kpi-wave { color: #5900B8; }

    .tsp-kpi-4 { background: #FFF0DF; border-color: #B94E00; }
    .tsp-kpi-4 .tsp-kpi-ico { background: #B94E00; border-bottom: 4px solid #6b2b00; box-shadow: 0 8px 18px rgba(185, 78, 0, 0.35); }
    .tsp-kpi-4 .tsp-kpi-label, .tsp-kpi-4 .tsp-kpi-wave { color: #B94E00; }

    .tsp-kpi-5 { background: #E4F4F8; border-color: #08718A; }
    .tsp-kpi-5 .tsp-kpi-ico { background: #08718A; border-bottom: 4px solid #044150; box-shadow: 0 8px 18px rgba(8, 113, 138, 0.35); }
    .tsp-kpi-5 .tsp-kpi-label, .tsp-kpi-5 .tsp-kpi-wave { color: #08718A; }

    .tsp-kpi-6 { background: #FCEBF0; border-color: #881E3F; }
    .tsp-kpi-6 .tsp-kpi-ico { background: #881E3F; border-bottom: 4px solid #4c0d21; box-shadow: 0 8px 18px rgba(136, 30, 63, 0.35); }
    .tsp-kpi-6 .tsp-kpi-label, .tsp-kpi-6 .tsp-kpi-wave { color: #881E3F; }

    .tsp-kpi-7 { background: #FEF2F2; border-color: #DC2626; }
    .tsp-kpi-7 .tsp-kpi-ico { background: #DC2626; border-bottom: 4px solid #991B1B; box-shadow: 0 8px 18px rgba(220, 38, 38, 0.32); }
    .tsp-kpi-7 .tsp-kpi-label, .tsp-kpi-7 .tsp-kpi-wave { color: #B91C1C; }

    /* 3. LOCKED CURVED TAB CARD (Equal Width Per Page via --tsp-tab-w) */
    .tsp-card {
        background: #FFFFFF;
        border: 2px solid #1565C0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11);
    }
    .tsp-card-strip {
        background: #F5F8FE;
        border-bottom: 2px solid #1565C0;
        min-height: 48px;
        display: flex;
        flex-wrap: wrap;
        align-items: stretch;
        justify-content: space-between;
        gap: 8px;
        padding-right: 14px;
    }
    .tsp-tab-group {
        display: flex;
        align-items: stretch;
        flex: 0 0 auto;
        max-width: 100%;
    }
    .tsp-curved-tab {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 7px 14px;
        background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
        color: #FFFFFF;
        font-size: 14.5px;
        font-weight: 700;
        line-height: 20px;
        width: var(--tsp-tab-w, 340px);
        max-width: calc(100% - 34px);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    @media (max-width: 640px) {
        .tsp-tab-group { width: 100%; }
        .tsp-curved-tab { width: auto; flex: 1; max-width: none; }
    }
    .tsp-curved-icon {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #FFFFFF;
        color: #0866D9;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 1px 4px rgba(0, 38, 100, 0.16);
    }
    .tsp-curved-icon i { font-size: 17px; color: #0866D9; }
    .tsp-curved-icon svg { width: 20px; height: 20px; display: block; }
    .tsp-curved-cap {
        width: 34px;
        height: auto;
        min-height: 48px;
        flex-shrink: 0;
        display: block;
        margin-left: -1px;
    }
    .tsp-strip-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 5px 0;
        flex-wrap: wrap;
    }

    /* 4. LOCKED GLOBAL MASTER TABLE DESIGN (Matching Tender Register + /tenders/reports + Theme Scrollbar) */
    .tsp-table-outer {
        padding: 12px 14px 14px;
        background: #FFFFFF;
    }
    .tsp-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1.5px solid #5B9BD5;
        border-radius: 14px;
        padding: 5px;
        background: #FFFFFF;
        box-shadow: 0 2px 8px rgba(15, 41, 74, 0.05);
        scrollbar-width: thin;
        scrollbar-color: #0866D9 #EAF2FD;
    }
    .tsp-table-wrap::-webkit-scrollbar { height: 9px; width: 9px; }
    .tsp-table-wrap::-webkit-scrollbar-track {
        background: #EAF2FD;
        border-radius: 999px;
        border: 1px solid #CFE3FA;
    }
    .tsp-table-wrap::-webkit-scrollbar-thumb {
        background: linear-gradient(90deg, #1E6BE3 0%, #0866D9 100%);
        border-radius: 999px;
        border: 2px solid #EAF2FD;
    }
    .tsp-table-wrap::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(90deg, #0052B4 0%, #003A9B 100%);
    }
    .tsp-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 3px 3px;
        background: #FFFFFF;
    }
    .tsp-table-wide { min-width: 1120px; }
    .tsp-table thead th {
        background: #E3F2FD;
        color: #111827;
        font-size: 12px;
        font-weight: 600;
        padding: 10px 8px;
        text-align: center;
        border: 1px solid #C5DDF7;
        border-radius: 7px;
        white-space: nowrap;
        vertical-align: middle;
    }
    .tsp-table thead th.left,
    .tsp-table tbody td.left,
    .tsp-table thead th.right,
    .tsp-table tbody td.right,
    .tsp-table tfoot td,
    .tsp-table tfoot td.right { text-align: center !important; }
    .tsp-table.tsp-table-kv thead th.left,
    .tsp-table.tsp-table-kv tbody td.left { text-align: left !important; }
    .tsp-table.tsp-table-kv thead th.right,
    .tsp-table.tsp-table-kv tbody td.right,
    .tsp-table.tsp-table-kv tfoot td.right { text-align: right !important; }
    .tsp-table tbody td {
        background: #FFFFFF;
        padding: 9px 8px;
        font-size: 12px;
        font-weight: 400;
        color: #111111;
        text-align: center;
        border: 1px solid #E3F2FD;
        border-radius: 6px;
        vertical-align: middle;
    }
    .tsp-table tbody tr:hover td { background: #F5F9FF; }
    .tsp-table tfoot td {
        background: #E3F2FD;
        padding: 9px 10px;
        font-size: 12.5px;
        font-weight: 700;
        color: #0B2863;
        border: 1px solid #C5DDF7;
        border-radius: 6px;
    }

    .tsp-pill-green { background: #DCFCE7; color: #14532D; border: 1px solid #86EFAC; padding: 3px 9px; border-radius: 999px; font-weight: 600; font-size: 11.5px; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap; }
    .tsp-pill-red   { background: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5; padding: 3px 9px; border-radius: 999px; font-weight: 600; font-size: 11.5px; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap; }
    .tsp-pill-blue  { background: #DBEAFE; color: #1E40AF; border: 1px solid #93C5FD; padding: 3px 9px; border-radius: 999px; font-weight: 600; font-size: 11.5px; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap; }

    /* Locked Circular Action Buttons (Lock PDF Page 11) */
    .tsp-act-group { display: inline-flex; align-items: center; justify-content: center; gap: 6px; }
    .tsp-circle-btn {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        text-decoration: none;
        transition: transform 0.14s ease, box-shadow 0.14s ease;
    }
    .tsp-circle-btn svg { width: 15px; height: 15px; display: block; }
    .tsp-circle-btn:hover { transform: scale(1.08); box-shadow: 0 2px 6px rgba(15, 23, 42, 0.14); }
    .tsp-circle-view  { background: #DCFCE7; border: 1px solid #86EFAC; color: #15803D; }
    .tsp-circle-edit  { background: #FEF9C3; border: 1px solid #FDE047; color: #B45309; }
    .tsp-circle-del   { background: #FEE2E2; border: 1px solid #FCA5A5; color: #DC2626; }
    .tsp-circle-print { background: #E3F2FD; border: 1px solid #90CAF9; color: #1565C0; }

    @media print {
        .tsp-no-print { display: none !important; }
        .tsp-page { background: #FFFFFF !important; padding: 0 !important; }
        .tsp-card, .tsp-table-wrap { box-shadow: none !important; }
    }
</style>

{{-- TOP MASTER HEADER BANNER (Locked PDF Standard) + SEARCH --}}
<div class="tsp-banner tsp-no-print">
    <svg class="tsp-banner-waves" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
        <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5" fill-opacity="0.60" />
        <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6" fill-opacity="0.45" />
    </svg>

    <div class="tsp-banner-secretariat" aria-hidden="true">
        <svg width="210" height="78" viewBox="0 0 240 86" fill="none">
            <rect x="119" y="2" width="2" height="12" fill="#FFFFFF" />
            <path d="M121 2.5H131L128.5 5.5L131 8.5H121V2.5Z" fill="#FFFFFF" />
            <rect x="114" y="14" width="12" height="3.5" rx="1" fill="#FFFFFF" />
            <path d="M98 34C98 22.5 107.8 16 120 16C132.2 16 142 22.5 142 34H98Z" fill="#FFFFFF" />
            <rect x="93" y="34" width="54" height="5" rx="1" fill="#FFFFFF" fill-opacity="0.95" />
            <polygon points="120,37 152,48 88,48" fill="#FFFFFF" />
            <rect x="86" y="48" width="68" height="3" fill="#FFFFFF" />
            <rect x="91" y="51" width="5" height="21" fill="#FFFFFF" />
            <rect x="101" y="51" width="5" height="21" fill="#FFFFFF" />
            <rect x="111" y="51" width="5" height="21" fill="#FFFFFF" />
            <rect x="124" y="51" width="5" height="21" fill="#FFFFFF" />
            <rect x="134" y="51" width="5" height="21" fill="#FFFFFF" />
            <rect x="144" y="51" width="5" height="21" fill="#FFFFFF" />
            <rect x="84" y="72" width="72" height="14" fill="#FFFFFF" />
            <path d="M114 86V78C114 74.8 116.7 72.5 120 72.5C123.3 72.5 126 74.8 126 78V86H114Z" fill="#0066CC" />
            <rect x="38" y="54" width="46" height="32" fill="#FFFFFF" fill-opacity="0.92" />
            <rect x="36" y="51" width="48" height="3" fill="#FFFFFF" />
            <rect x="156" y="54" width="46" height="32" fill="#FFFFFF" fill-opacity="0.92" />
            <rect x="156" y="51" width="48" height="3" fill="#FFFFFF" />
        </svg>
    </div>

    <div class="tsp-banner-left">
        <div class="tsp-banner-icon" aria-hidden="true">
            <svg width="31" height="31" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="20" r="1.6" fill="#FFFFFF" stroke="none"/>
                <circle cx="17" cy="20" r="1.6" fill="#FFFFFF" stroke="none"/>
                <path d="M2 3h2.8l2.2 11.2a1.6 1.6 0 0 0 1.6 1.3h8.8a1.6 1.6 0 0 0 1.6-1.2L20.5 7H6"/>
            </svg>
        </div>
        <div class="tsp-banner-divider" aria-hidden="true"></div>
        <div style="min-width: 0;">
            <h1 class="tsp-banner-title">{{ $pageTitle ?? 'Tender Sales & Purchase' }}</h1>
            @if(!empty($pageSubtitle))
                <p class="tsp-banner-sub">{{ $pageSubtitle }}</p>
            @endif
        </div>
    </div>

    <form method="GET" action="{{ $searchAction ?? route('tsp.dashboard') }}" class="tsp-banner-search">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ $searchPlaceholder ?? 'Search Tender No., Title, Department...' }}">
        <button type="submit" aria-label="Search">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.35-4.35"/></svg>
        </button>
    </form>
</div>

{{-- MODULE NAVIGATION STRIP (All Tabs With Crisp Icons) --}}
<div class="tsp-subnav tsp-no-print">
    <a href="{{ route('tsp.dashboard') }}" class="tsp-nav-pill {{ request()->routeIs('tsp.dashboard') ? 'active' : '' }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
        <span>Tender Detail Dashboard</span>
    </a>
    <a href="{{ route('tsp.purchases.index') }}" class="tsp-nav-pill {{ request()->routeIs('tsp.purchases.index') ? 'active' : '' }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2h9l5 5v15a1 1 0 0 1-1 1H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z"/><path d="M14 2v6h6"/><path d="M8 13h8M8 17h5"/></svg>
        <span>Purchase Register</span>
    </a>
    <a href="{{ route('tsp.purchases.create') }}" class="tsp-nav-pill {{ request()->routeIs('tsp.purchases.create') || request()->routeIs('tsp.purchases.edit') ? 'active' : '' }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>
        <span>Purchase Entry</span>
    </a>
    <a href="{{ route('tsp.sales.index') }}" class="tsp-nav-pill {{ request()->routeIs('tsp.sales.index') || request()->routeIs('tsp.sales.show') ? 'active' : '' }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16l4-2 4 2 4-2 4 2V8l-6-6z"/><path d="M8 10h8M8 14h6"/></svg>
        <span>Sales Register</span>
    </a>
    <a href="{{ route('tsp.sales.create') }}" class="tsp-nav-pill {{ request()->routeIs('tsp.sales.create') || request()->routeIs('tsp.sales.edit') ? 'active' : '' }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>
        <span>Sales Entry</span>
    </a>
    <a href="{{ route('tsp.profitability') }}" class="tsp-nav-pill {{ request()->routeIs('tsp.profitability') ? 'active' : '' }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><path d="m7 14 4-4 4 3 5-6"/></svg>
        <span>Value Summary &amp; Profitability</span>
    </a>
    <a href="{{ route('tsp.analysis') }}" class="tsp-nav-pill {{ request()->routeIs('tsp.analysis') ? 'active' : '' }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20V10M10 20V4M16 20v-7M22 20h-19"/></svg>
        <span>Sales &amp; Purchase Analysis</span>
    </a>
    <a href="{{ route('tsp.complete-report') }}" class="tsp-nav-pill {{ request()->routeIs('tsp.complete-report') ? 'active' : '' }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
        <span>Complete Report</span>
    </a>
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
