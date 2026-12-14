<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .tcm-page,
        .tcm-page * {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .tcm-page {
            background: #F4F7FB;
            min-height: calc(100vh - 64px);
            padding: 18px 20px 36px;
        }
        .tcm-container {
            max-width: 1460px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* Master Banner Header */
        .tcm-header-card {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #FFFFFF 0%, #EFF5FF 62%, #DBEAFE 100%);
            border: 1.5px solid #BFDBFE;
            border-radius: 14px;
            padding: 15px 22px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        }
        .tcm-header-left {
            display: flex;
            align-items: center;
            gap: 14px;
            position: relative;
            z-index: 2;
        }
        .tcm-header-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: linear-gradient(145deg, #1E78F0 0%, #0D52C9 100%);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 14px rgba(13, 82, 201, 0.25);
            flex-shrink: 0;
        }
        .tcm-header-title {
            margin: 0;
            font-size: 21px;
            font-weight: 800;
            color: #0B2863;
            line-height: 1.2;
            letter-spacing: -0.02em;
        }
        .tcm-header-sub {
            margin: 3px 0 0;
            font-size: 13px;
            font-weight: 500;
            color: #334155;
        }
        .tcm-header-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            position: relative;
            z-index: 2;
        }
        .tcm-btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 38px;
            padding: 0 15px;
            border-radius: 9px;
            background: #FFFFFF;
            border: 1px solid #BFD7F5;
            color: #0B2863;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(15, 23, 42, 0.04);
            transition: all 0.15s ease;
        }
        .tcm-btn-outline:hover {
            background: #F1F6FF;
            border-color: #93C5FD;
        }
        .tcm-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 38px;
            padding: 0 18px;
            border-radius: 9px;
            background: linear-gradient(180deg, #1D75F0 0%, #0C52C9 100%);
            border: 1px solid #0B4AB8;
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(13, 82, 201, 0.28);
            transition: all 0.15s ease;
        }
        .tcm-btn-primary:hover {
            filter: brightness(1.06);
        }

        /* Locked Global Master Curved Tab Section Container */
        .tcm-section-card {
            background: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            border-radius: 14px;
            overflow: visible;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }
        .tcm-section-strip {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            background: #EFF5FF;
            border-bottom: 1.5px solid #DBEAFE;
            padding-right: 16px;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }
        .tcm-section-tab {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 9px 30px 9px 16px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 700;
            border-top-left-radius: 12px;
            border-bottom-right-radius: 26px;
            box-shadow: 2px 2px 8px rgba(0, 82, 180, 0.18);
        }
        .tcm-section-tab-icon {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.22);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .tcm-section-body {
            padding: 14px 16px;
        }

        /* 6-Column KPI Grid */
        .tcm-kpi-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 12px;
        }
        @media (max-width: 1280px) {
            .tcm-kpi-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (max-width: 680px) {
            .tcm-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        /* KPI Cards (Row 1) with Curved Wave Accent */
        .tcm-kpi-card {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            padding: 13px 13px;
            display: flex;
            align-items: center;
            gap: 11px;
            border: 1.5px solid transparent;
            text-decoration: none;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }
        .tcm-kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(15, 23, 42, 0.08);
        }
        .tcm-kpi-wave {
            position: absolute;
            right: -12px;
            bottom: -14px;
            width: 78px;
            height: 54px;
            opacity: 0.28;
            pointer-events: none;
        }
        .tcm-kpi-blue   { background: #F0F6FF; border-color: #BFDBFE; }
        .tcm-kpi-green  { background: #EFFCF3; border-color: #BBF7D0; }
        .tcm-kpi-pink   { background: #FFF1F5; border-color: #FBCFE8; }
        .tcm-kpi-red    { background: #FEF2F2; border-color: #FECACA; }
        .tcm-kpi-indigo { background: #F3F2FF; border-color: #C7D2FE; }
        .tcm-kpi-rose   { background: #FFF5F5; border-color: #FED7D7; }

        .tcm-kpi-active {
            background: linear-gradient(135deg, #EC4899 0%, #D9266A 58%, #BE185D 100%) !important;
            border-color: #9D174D !important;
            box-shadow: 0 8px 18px rgba(217, 38, 106, 0.28) !important;
        }
        .tcm-kpi-active .tcm-kpi-title,
        .tcm-kpi-active .tcm-kpi-value,
        .tcm-kpi-active .tcm-kpi-sub {
            color: #FFFFFF !important;
        }
        .tcm-kpi-active .tcm-kpi-icon-circle {
            background: rgba(255, 255, 255, 0.22) !important;
            color: #FFFFFF !important;
            border-color: rgba(255, 255, 255, 0.35) !important;
        }

        .tcm-kpi-icon-circle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #FFFFFF;
        }
        .tcm-kpi-blue .tcm-kpi-icon-circle   { background: linear-gradient(145deg, #3B82F6, #1D4ED8); }
        .tcm-kpi-green .tcm-kpi-icon-circle  { background: linear-gradient(145deg, #22C55E, #15803D); }
        .tcm-kpi-pink .tcm-kpi-icon-circle   { background: linear-gradient(145deg, #EC4899, #BE185D); }
        .tcm-kpi-red .tcm-kpi-icon-circle    { background: linear-gradient(145deg, #EF4444, #B91C1C); }
        .tcm-kpi-indigo .tcm-kpi-icon-circle { background: linear-gradient(145deg, #6366F1, #4338CA); }
        .tcm-kpi-rose .tcm-kpi-icon-circle   { background: linear-gradient(145deg, #F43F5E, #BE123C); }

        .tcm-kpi-title {
            font-size: 12px;
            font-weight: 700;
            color: #1E293B;
            line-height: 1.2;
        }
        .tcm-kpi-blue .tcm-kpi-title   { color: #1E40AF; }
        .tcm-kpi-green .tcm-kpi-title  { color: #166534; }
        .tcm-kpi-pink .tcm-kpi-title   { color: #9D174D; }
        .tcm-kpi-red .tcm-kpi-title    { color: #991B1B; }
        .tcm-kpi-indigo .tcm-kpi-title { color: #3730A3; }
        .tcm-kpi-rose .tcm-kpi-title   { color: #9F1239; }

        .tcm-kpi-value {
            font-size: 24px;
            font-weight: 800;
            color: #0F172A;
            line-height: 1.1;
            margin: 2px 0;
        }
        .tcm-kpi-blue .tcm-kpi-value   { color: #0B2863; }
        .tcm-kpi-green .tcm-kpi-value  { color: #14532D; }
        .tcm-kpi-pink .tcm-kpi-value   { color: #831843; }
        .tcm-kpi-red .tcm-kpi-value    { color: #7F1D1D; }
        .tcm-kpi-indigo .tcm-kpi-value { color: #312E81; }
        .tcm-kpi-rose .tcm-kpi-value   { color: #881337; }

        .tcm-kpi-sub {
            font-size: 10.5px;
            font-weight: 600;
            color: #475569;
        }

        /* Row 2 Financial Cards */
        .tcm-fin-card {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            padding: 13px 13px;
            display: flex;
            align-items: center;
            gap: 11px;
            border: 1.5px solid transparent;
            text-decoration: none;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }
        .tcm-fin-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(15, 23, 42, 0.08);
        }
        .tcm-fin-blue  { background: #F0F6FF; border-color: #BFDBFE; }
        .tcm-fin-green { background: #EFFCF3; border-color: #BBF7D0; }
        .tcm-fin-purple { background: #F8F4FF; border-color: #DDD6FE; }
        .tcm-fin-active {
            border-color: #1565C0 !important;
            box-shadow: 0 0 0 2px rgba(21, 101, 192, 0.24);
        }
        .tcm-fin-icon-wrap {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .tcm-fin-blue .tcm-fin-icon-wrap  { background: #DBEAFE; color: #1D4ED8; }
        .tcm-fin-green .tcm-fin-icon-wrap { background: #DCFCE7; color: #15803D; }
        .tcm-fin-purple .tcm-fin-icon-wrap { background: #EDE9FE; color: #6D28D9; }
        .tcm-fin-label {
            font-size: 11.5px;
            font-weight: 700;
            line-height: 1.25;
        }
        .tcm-fin-blue .tcm-fin-label  { color: #1D4ED8; }
        .tcm-fin-green .tcm-fin-label { color: #15803D; }
        .tcm-fin-purple .tcm-fin-label { color: #6D28D9; }
        .tcm-fin-amount {
            font-size: 16px;
            font-weight: 800;
            color: #0B2863;
            line-height: 1.2;
            margin-top: 2px;
            white-space: nowrap;
        }
        .tcm-fin-sub {
            font-size: 10.5px;
            font-weight: 600;
            color: #475569;
            margin-top: 2px;
        }

        /* 6-Control Filter Bar */
        .tcm-filter-bar {
            display: grid;
            grid-template-columns: 1.75fr 1.1fr 0.9fr 1.25fr auto auto;
            gap: 10px;
            align-items: center;
        }
        @media (max-width: 1180px) {
            .tcm-filter-bar { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (max-width: 640px) {
            .tcm-filter-bar { grid-template-columns: 1fr; }
        }
        .tcm-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
            background: #FFFFFF;
            border: 1px solid #C5DAF4;
            border-radius: 10px;
            height: 41px;
            padding: 0 12px;
            box-shadow: 0 2px 5px rgba(15, 23, 42, 0.03);
        }
        .tcm-input-wrap svg.tcm-field-icon {
            color: #16489E;
            flex-shrink: 0;
            margin-right: 8px;
        }
        .tcm-input,
        .tcm-select {
            width: 100%;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            background: transparent;
            font-size: 13px;
            font-weight: 600;
            color: #0B2863;
            padding: 0;
        }
        .tcm-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' viewBox='0 0 24 24' stroke='%230B2863' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 2px center;
            padding-right: 22px;
            cursor: pointer;
        }
        .tcm-input::placeholder {
            color: #64748B;
            font-weight: 500;
        }
        .tcm-date-pair {
            display: flex;
            align-items: center;
            gap: 4px;
            width: 100%;
        }
        .tcm-date-pair input[type="date"] {
            width: 100%;
            min-width: 0;
            border: none;
            outline: none;
            background: transparent;
            font-size: 12px;
            font-weight: 600;
            color: #0B2863;
            padding: 0;
        }
        .tcm-btn-search {
            height: 41px;
            padding: 0 18px;
            border-radius: 10px;
            background: linear-gradient(180deg, #1D75F0 0%, #0C52C9 100%);
            border: 1px solid #0B4AB8;
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(13, 82, 201, 0.25);
        }
        .tcm-btn-reset {
            height: 41px;
            padding: 0 16px;
            border-radius: 10px;
            background: #FFFFFF;
            border: 1px solid #BDD3F0;
            color: #0B2863;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            text-decoration: none;
        }

        /* Register Tabs */
        .tcm-register-tabs {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 0;
        }
        .tcm-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 33px;
            padding: 0 14px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 700;
            border: 1px solid #BDD3F0;
            background: #FFFFFF;
            color: #0B2863;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .tcm-tab-btn.active {
            background: linear-gradient(180deg, #1D75F0 0%, #0C52C9 100%);
            border-color: #0B4AB8;
            color: #FFFFFF;
            box-shadow: 0 3px 8px rgba(13, 82, 201, 0.25);
        }

        /* LOCKED GLOBAL MASTER TABLE DESIGN */
        .tcm-table-wrap {
            width: 100%;
            overflow-x: auto;
        }
        .tcm-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1380px;
            background: #FFFFFF;
        }
        .tcm-table thead th {
            background: #E3F2FD;
            color: #111827;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
            padding: 11px 8px;
            border: 1px solid #CBD5E1;
            white-space: nowrap;
            vertical-align: middle;
        }
        .tcm-table tbody td {
            background: #FFFFFF;
            padding: 11px 8px;
            font-size: 12px;
            font-weight: 500;
            color: #1F2937;
            text-align: center;
            vertical-align: middle;
            border: 1px solid #E3F2FD;
        }
        .tcm-table tbody tr:hover td {
            background: #F8FBFF;
        }
        .tcm-td-left {
            text-align: left !important;
        }
        .tcm-cell-title {
            font-size: 12px;
            font-weight: 600;
            color: #0F172A;
            line-height: 1.35;
        }

        /* Procedure Pills */
        .tcm-proc-pill {
            display: inline-block;
            margin-top: 5px;
            padding: 2px 9px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 700;
        }
        .tcm-proc-1e { background: #DBEAFE; border: 1px solid #93C5FD; color: #1E40AF; }
        .tcm-proc-2e { background: #FEF3C7; border: 1px solid #FCD34D; color: #92400E; }

        /* Status Pills */
        .tcm-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            margin-top: 4px;
            white-space: nowrap;
        }
        .tcm-pill-green { background: #DCFCE7; border: 1px solid #86EFAC; color: #15803D; }
        .tcm-pill-blue  { background: #DBEAFE; border: 1px solid #93C5FD; color: #1D4ED8; }
        .tcm-pill-amber { background: #FEF3C7; border: 1px solid #FCD34D; color: #B45309; }
        .tcm-pill-red   { background: #FEE2E2; border: 1px solid #FCA5A5; color: #B91C1C; }
        .tcm-pill-gray  { background: #F1F5F9; border: 1px solid #CBD5E1; color: #475569; }

        /* Documents Grid */
        .tcm-docs-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(96px, 1fr));
            gap: 4px;
        }
        .tcm-doc-btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 6px;
            border-radius: 6px;
            font-size: 10.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            white-space: nowrap;
            transition: filter 0.15s ease;
        }
        .tcm-doc-btn:hover { filter: brightness(0.95); }
        .tcm-doc-bid   { background: #EFF6FF; border-color: #93C5FD; color: #1D4ED8; }
        .tcm-doc-loi   { background: #ECFDF5; border-color: #6EE7B7; color: #047857; }
        .tcm-doc-perf  { background: #FFF1F2; border-color: #FDA4AF; color: #9F1239; }
        .tcm-doc-award { background: #FDF2F8; border-color: #F9A8D4; color: #BE185D; }
        .tcm-doc-contract { background: #FAF5FF; border-color: #D8B4FE; color: #6B21A8; }
        .tcm-doc-disabled {
            background: #F8FAFC;
            border-color: #E2E8F0;
            color: #94A3B8;
        }
        .tcm-doc-pending-box {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 9px;
            border-radius: 8px;
            background: #F8FBFF;
            border: 1px solid #D5E4F8;
            color: #0B2863;
            font-size: 10.5px;
            font-weight: 600;
            text-align: left;
            line-height: 1.25;
            max-width: 195px;
        }

        /* Invoice Status Dropdown */
        .tcm-inv-wrap {
            position: relative;
            display: inline-block;
        }
        .tcm-inv-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 4px;
            border: 1px solid transparent;
        }
        .tcm-inv-generated {
            background: #16A34A;
            color: #FFFFFF;
            border-color: #15803D;
        }
        .tcm-inv-completed {
            background: #1565C0;
            color: #FFFFFF;
            border-color: #0D47A1;
        }
        .tcm-inv-menu {
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            margin-top: 4px;
            width: 130px;
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
            z-index: 50;
            padding: 4px;
            display: none;
        }
        .tcm-inv-menu.open { display: block; }
        .tcm-inv-opt {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 6px 9px;
            border: none;
            background: transparent;
            font-size: 12px;
            font-weight: 600;
            color: #0F172A;
            border-radius: 6px;
            cursor: pointer;
            text-align: left;
        }
        .tcm-inv-opt:hover { background: #EFF6FF; }

        /* LOCKED GLOBAL MASTER CIRCULAR ACTION BUTTONS */
        .tcm-action-group {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .tcm-circle-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.14s ease, filter 0.14s ease;
        }
        .tcm-circle-btn:hover {
            transform: translateY(-1px);
            filter: brightness(0.95);
        }
        .tcm-circle-view { background: #E8F5E9; border: 1px solid #A5D6A7; color: #2E7D32; }
        .tcm-circle-edit { background: #FFF8E1; border: 1px solid #FFE082; color: #F57F17; }
        .tcm-circle-doc  { background: #F3E5F5; border: 1px solid #CE93D8; color: #7B1FA2; }
        .tcm-circle-del  { background: #FFEBEE; border: 1px solid #EF9A9A; color: #C62828; }

        /* LOCKED PAGE 12 PAGINATION */
        .tcm-table-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 16px;
            background: #FFFFFF;
            border-top: 1px solid #E3F2FD;
            border-bottom-left-radius: 12px;
            border-bottom-right-radius: 12px;
            font-size: 12.5px;
            font-weight: 600;
            color: #334155;
        }
        .tcm-pagination {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .tcm-pg-btn {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 6px;
            border: 1px solid #D1D5DB;
            background: #FFFFFF;
            color: #374151;
            font-size: 12.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }
        .tcm-pg-btn:hover:not(.disabled):not(.active) {
            background: #EFF6FF;
            border-color: #93C5FD;
        }
        .tcm-pg-btn.active {
            background: #1565C0;
            border-color: #1565C0;
            color: #FFFFFF;
        }
        .tcm-pg-btn.disabled {
            color: #9CA3AF;
            background: #F9FAFB;
            pointer-events: none;
        }

        /* Bottom Status Flow Bar */
        .tcm-bottom-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .tcm-flow-card {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            background: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            border-radius: 12px;
            padding: 9px 16px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }
        .tcm-flow-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            font-weight: 700;
            color: #0B2863;
        }
        .tcm-flow-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            margin-top: 0;
        }
        .tcm-bottom-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        /* Quick Add Contract Modal */
        .tcm-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 100;
            padding: 16px;
        }
        .tcm-modal-backdrop.open { display: flex; }
        .tcm-modal-box {
            width: 100%;
            max-width: 520px;
            background: #FFFFFF;
            border-radius: 14px;
            border: 1.5px solid #BFDBFE;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.2);
            overflow: hidden;
        }
        .tcm-modal-head {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            padding: 13px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-weight: 700;
            font-size: 15px;
        }
        .tcm-modal-body {
            padding: 18px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        @media print {
            .tcm-no-print { display: none !important; }
            .tcm-page { background: #FFFFFF !important; padding: 0 !important; }
        }
    </style>

    @php
        $activeTab = request('record_type', 'all');
        $activeCardFilter = request('card_filter', '');
    @endphp

    <div class="tcm-page">
        <div class="tcm-container">

            @if(session('success'))
                <div style="background:#ECFDF5; border:1px solid #86EFAC; color:#14532D; padding:11px 16px; border-radius:10px; font-size:13px; font-weight:600; display:flex; align-items:center; justify-content:space-between;">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="border:none;background:none;font-size:18px;cursor:pointer;color:#14532D;">&times;</button>
                </div>
            @endif

            {{-- 1. TOP HEADER BANNER --}}
            <div class="tcm-header-card">
                <div class="tcm-header-left">
                    <div class="tcm-header-icon">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h7.1a6.5 6.5 0 0 1-.87-2H7a1 1 0 1 1 0-2h5.08a6.5 6.5 0 0 1 .4-1.5H7a1 1 0 1 1 0-2h6.52A6.5 6.5 0 0 1 18 11.5V8l-5-6H6zm7 1.5L16.5 7H13V3.5z"/>
                            <path d="M18 13a4.5 4.5 0 1 0 0 9 4.5 4.5 0 0 0 0-9zm2.03 3.47-2.25 2.5a.75.75 0 0 1-1.1.02l-1.15-1.15a.75.75 0 1 1 1.06-1.06l.6.6 1.72-1.91a.75.75 0 1 1 1.12 1z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="tcm-header-title">Tender &amp; Contract Management</h1>
                        <p class="tcm-header-sub">Manage interested tenders, awards, securities, contracts, invoices and payment status</p>
                    </div>
                </div>

                <div class="tcm-header-actions tcm-no-print">
                    <a href="{{ route('tenders.index') }}" class="tcm-btn-outline">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M10.7 19.3a1 1 0 0 1-1.4 0l-6-6a1 1 0 0 1 0-1.4l6-6a1 1 0 1 1 1.4 1.4L6.42 11.5H20a1 1 0 1 1 0 2H6.42l4.28 4.2a1 1 0 0 1 0 1.6z"/></svg>
                        <span>Tender Register</span>
                    </a>
                    <a href="{{ route('tenders.reports.export', request()->query()) }}" class="tcm-btn-outline">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3a1 1 0 0 1 1 1v8.59l2.3-2.3a1 1 0 1 1 1.4 1.42l-4 4a1 1 0 0 1-1.4 0l-4-4a1 1 0 1 1 1.4-1.42L11 12.59V4a1 1 0 0 1 1-1zm-7 14a1 1 0 0 1 1 1v1h12v-1a1 1 0 1 1 2 0v2a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-2a1 1 0 0 1 1-1z"/></svg>
                        <span>Export Report</span>
                    </a>
                    @if(Auth::check() && Auth::user()->isAdmin())
                        <button type="button" onclick="document.getElementById('tcmAddContractModal').classList.add('open')" class="tcm-btn-primary">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 4a1 1 0 0 1 1 1v6h6a1 1 0 1 1 0 2h-6v6a1 1 0 1 1-2 0v-6H5a1 1 0 1 1 0-2h6V5a1 1 0 0 1 1-1z"/></svg>
                            <span>Add Contract</span>
                        </button>
                    @endif
                </div>
            </div>

            {{-- 2. TENDER & WORKFLOW STATUS (6 KPI CARDS) --}}
            <div class="tcm-section-card">
                <div class="tcm-section-strip">
                    <div class="tcm-section-tab">
                        <span class="tcm-section-tab-icon">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M3 21h18v-2h-2V5a1 1 0 0 0-1-1h-5V2a1 1 0 0 0-1-1H6a1 1 0 0 0-1 1v17H3v2zm4-16h4v2H7V5zm0 4h4v2H7V9zm0 4h4v2H7v-2zm6-6h4v2h-4V7zm0 4h4v2h-4v-2zm0 4h4v2h-4v-2z"/></svg>
                        </span>
                        <span>Tender &amp; Workflow Status</span>
                    </div>
                </div>
                <div class="tcm-section-body">
                    <div class="tcm-kpi-grid">
                        <a href="{{ route('tenders.reports') }}" class="tcm-kpi-card tcm-kpi-blue {{ $activeCardFilter === '' ? '' : '' }}">
                            <div class="tcm-kpi-icon-circle">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm7 1.5L18.5 9H13V3.5zM8 12h8v1.8H8V12zm0 4h8v1.8H8V16z"/></svg>
                            </div>
                            <div>
                                <div class="tcm-kpi-title">Total Tenders</div>
                                <div class="tcm-kpi-value">{{ str_pad((string) ($totalCount ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="tcm-kpi-sub">All Listed Tenders</div>
                            </div>
                            <svg class="tcm-kpi-wave" viewBox="0 0 100 60" fill="none"><path d="M0 45 C30 15, 65 55, 100 20 L100 60 L0 60 Z" fill="#93C5FD"/></svg>
                        </a>

                        <a href="{{ route('tenders.reports', ['card_filter' => 'pending']) }}" class="tcm-kpi-card tcm-kpi-green {{ $activeCardFilter === 'pending' ? 'tcm-kpi-active' : '' }}">
                            <div class="tcm-kpi-icon-circle">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2h12v3a6 6 0 0 1-2.4 4.8L13.5 12l2.1 2.2A6 6 0 0 1 18 19v3H6v-3a6 6 0 0 1 2.4-4.8L10.5 12 8.4 9.8A6 6 0 0 1 6 5V2z"/></svg>
                            </div>
                            <div>
                                <div class="tcm-kpi-title">Pending Tender</div>
                                <div class="tcm-kpi-value">{{ str_pad((string) ($pendingCount ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="tcm-kpi-sub">Action Pending</div>
                            </div>
                            <svg class="tcm-kpi-wave" viewBox="0 0 100 60" fill="none"><path d="M0 45 C30 15, 65 55, 100 20 L100 60 L0 60 Z" fill="#86EFAC"/></svg>
                        </a>

                        <a href="{{ route('tenders.reports', ['card_filter' => 'won']) }}" class="tcm-kpi-card tcm-kpi-pink {{ in_array($activeCardFilter, ['won', 'awarded', ''], true) && $activeCardFilter === 'won' ? 'tcm-kpi-active' : ($activeCardFilter === '' ? 'tcm-kpi-active' : '') }}">
                            <div class="tcm-kpi-icon-circle">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M19 4h-2V3a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v1H5a1 1 0 0 0-1 1v2a5 5 0 0 0 4 4.9A5.01 5.01 0 0 0 11 14.9V18H8a1 1 0 0 0-1 1v2h10v-2a1 1 0 0 0-1-1h-3v-3.1a5.01 5.01 0 0 0 3-3A5 5 0 0 0 20 7V5a1 1 0 0 0-1-1z"/></svg>
                            </div>
                            <div>
                                <div class="tcm-kpi-title">Awarded Tender</div>
                                <div class="tcm-kpi-value">{{ str_pad((string) ($wonCount ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="tcm-kpi-sub">Won Contract</div>
                            </div>
                            <svg class="tcm-kpi-wave" viewBox="0 0 100 60" fill="none"><path d="M0 45 C30 15, 65 55, 100 20 L100 60 L0 60 Z" fill="#FFFFFF"/></svg>
                        </a>

                        <a href="{{ route('tenders.reports', ['card_filter' => 'lost']) }}" class="tcm-kpi-card tcm-kpi-red {{ $activeCardFilter === 'lost' ? 'tcm-kpi-active' : '' }}">
                            <div class="tcm-kpi-icon-circle">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm4.24 12.83-1.41 1.41L12 13.41l-2.83 2.83-1.41-1.41L10.59 12 7.76 9.17a1 1 0 1 1 1.41-1.41L12 10.59l2.83-2.83a1 1 0 1 1 1.41 1.41L13.41 12l2.83 2.83z"/></svg>
                            </div>
                            <div>
                                <div class="tcm-kpi-title">Not Awarded</div>
                                <div class="tcm-kpi-value">{{ str_pad((string) ($lostCount ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="tcm-kpi-sub">Unsuccessful Bid</div>
                            </div>
                            <svg class="tcm-kpi-wave" viewBox="0 0 100 60" fill="none"><path d="M0 45 C30 15, 65 55, 100 20 L100 60 L0 60 Z" fill="#FCA5A5"/></svg>
                        </a>

                        <a href="{{ route('tenders.reports', ['card_filter' => 'pending_docs']) }}" class="tcm-kpi-card tcm-kpi-indigo {{ $activeCardFilter === 'pending_docs' ? 'tcm-kpi-active' : '' }}">
                            <div class="tcm-kpi-icon-circle">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2 4 5v6.09c0 5.05 3.41 9.76 8 10.91 4.59-1.15 8-5.86 8-10.91V5l-8-3zm-1.2 13.2-3.3-3.3 1.4-1.4 1.9 1.9 4.3-4.3 1.4 1.4-5.7 5.7z"/></svg>
                            </div>
                            <div>
                                <div class="tcm-kpi-title">Pending Award Docs</div>
                                <div class="tcm-kpi-value">{{ str_pad((string) ($pendingDocsCount ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="tcm-kpi-sub">LOI / LOA Processing</div>
                            </div>
                            <svg class="tcm-kpi-wave" viewBox="0 0 100 60" fill="none"><path d="M0 45 C30 15, 65 55, 100 20 L100 60 L0 60 Z" fill="#A5B4FC"/></svg>
                        </a>

                        <a href="{{ route('tenders.reports', ['card_filter' => 'cancelled']) }}" class="tcm-kpi-card tcm-kpi-rose {{ $activeCardFilter === 'cancelled' ? 'tcm-kpi-active' : '' }}">
                            <div class="tcm-kpi-icon-circle">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm-6 10a6 6 0 0 1 9.35-4.97L7.03 15.35A5.97 5.97 0 0 1 6 12zm6 6a5.97 5.97 0 0 1-3.35-1.03l8.32-8.32A6 6 0 0 1 12 18z"/></svg>
                            </div>
                            <div>
                                <div class="tcm-kpi-title">Cancelled Tender</div>
                                <div class="tcm-kpi-value">{{ str_pad((string) ($cancelledCount ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="tcm-kpi-sub">Closed / Dropped</div>
                            </div>
                            <svg class="tcm-kpi-wave" viewBox="0 0 100 60" fill="none"><path d="M0 45 C30 15, 65 55, 100 20 L100 60 L0 60 Z" fill="#FDA4AF"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- 3. BIDDING & SECURITY FINANCIALS (6 FINANCIAL KPI CARDS) --}}
            <div class="tcm-section-card">
                <div class="tcm-section-strip">
                    <div class="tcm-section-tab">
                        <span class="tcm-section-tab-icon">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3C7.58 3 4 4.57 4 6.5S7.58 10 12 10s8-1.57 8-3.5S16.42 3 12 3z"/><path d="M4 9.5v3C4 14.43 7.58 16 12 16s8-1.57 8-3.5v-3c-1.72 1.24-4.66 2-8 2s-6.28-.76-8-2z"/></svg>
                        </span>
                        <span>Bidding &amp; Security Financials</span>
                    </div>
                </div>
                <div class="tcm-section-body">
                    <div class="tcm-kpi-grid">
                        <a href="{{ route('tenders.reports', ['card_filter' => 'awarded_value']) }}" class="tcm-fin-card tcm-fin-blue {{ $activeCardFilter === 'awarded_value' ? 'tcm-fin-active' : '' }}">
                            <div class="tcm-fin-icon-wrap">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><ellipse cx="9" cy="6" rx="5.5" ry="2.5"/><path d="M3.5 9v3c0 1.38 2.46 2.5 5.5 2.5s5.5-1.12 5.5-2.5V9c-1.18.88-3.22 1.4-5.5 1.4S4.68 9.88 3.5 9z"/><path d="M3.5 14.5v3c0 1.38 2.46 2.5 5.5 2.5s5.5-1.12 5.5-2.5v-3c-1.18.88-3.22 1.4-5.5 1.4s-4.32-.52-5.5-1.4z"/></svg>
                            </div>
                            <div>
                                <div class="tcm-fin-label">Awarded Value</div>
                                <div class="tcm-fin-amount">PKR {{ number_format((float) ($totalWonValue ?? 0), 0) }}</div>
                                <div class="tcm-fin-sub">Total Work Order</div>
                            </div>
                        </a>

                        <a href="{{ route('tenders.reports', ['card_filter' => 'tender_fees']) }}" class="tcm-fin-card tcm-fin-green {{ $activeCardFilter === 'tender_fees' ? 'tcm-fin-active' : '' }}">
                            <div class="tcm-fin-icon-wrap">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6l-4-4H6zm2 5h8v2H8V7zm0 4h8v2H8v-2zm0 4h5v2H8v-2z"/></svg>
                            </div>
                            <div>
                                <div class="tcm-fin-label">Tender Fees</div>
                                <div class="tcm-fin-amount">PKR {{ number_format((float) ($totalTenderFeesPaid ?? 0), 0) }}</div>
                                <div class="tcm-fin-sub">Paid Amount</div>
                            </div>
                        </a>

                        <a href="{{ route('tenders.reports', ['card_filter' => 'bid_security_paid']) }}" class="tcm-fin-card tcm-fin-blue {{ $activeCardFilter === 'bid_security_paid' ? 'tcm-fin-active' : '' }}">
                            <div class="tcm-fin-icon-wrap">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2 4 5v6.09c0 5.05 3.41 9.76 8 10.91 4.59-1.15 8-5.86 8-10.91V5l-8-3zm-1.2 13.2-3.3-3.3 1.4-1.4 1.9 1.9 4.3-4.3 1.4 1.4-5.7 5.7z"/></svg>
                            </div>
                            <div>
                                <div class="tcm-fin-label">Bid Security Paid</div>
                                <div class="tcm-fin-amount">PKR {{ number_format((float) ($totalBidSecuritySubmitted ?? 0), 0) }}</div>
                                <div class="tcm-fin-sub">Locked in CDRs / Bank Guarantees</div>
                            </div>
                        </a>

                        <a href="{{ route('tenders.reports', ['card_filter' => 'bid_security_refunded']) }}" class="tcm-fin-card tcm-fin-green {{ $activeCardFilter === 'bid_security_refunded' ? 'tcm-fin-active' : '' }}">
                            <div class="tcm-fin-icon-wrap">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 4V1L8 5l4 4V6a6 6 0 1 1-5.65 8H4.26A8 8 0 1 0 12 4z"/></svg>
                            </div>
                            <div>
                                <div class="tcm-fin-label">Bid Security Refunded</div>
                                <div class="tcm-fin-amount">PKR {{ number_format((float) ($totalBidSecurityReleased ?? 0), 0) }}</div>
                                <div class="tcm-fin-sub">Returned</div>
                            </div>
                        </a>

                        <a href="{{ route('tenders.reports', ['card_filter' => 'perf_security_paid']) }}" class="tcm-fin-card tcm-fin-blue {{ $activeCardFilter === 'perf_security_paid' ? 'tcm-fin-active' : '' }}">
                            <div class="tcm-fin-icon-wrap">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2 4 5v6.09c0 5.05 3.41 9.76 8 10.91 4.59-1.15 8-5.86 8-10.91V5l-8-3zm0 5.2 1.25 2.53 2.8.41-2.02 1.97.48 2.79L12 13.58 9.49 14.9l.48-2.79-2.02-1.97 2.8-.41L12 7.2z"/></svg>
                            </div>
                            <div>
                                <div class="tcm-fin-label">Performance Security Paid</div>
                                <div class="tcm-fin-amount">PKR {{ number_format((float) ($totalPerfSecurityPaid ?? 0), 0) }}</div>
                                <div class="tcm-fin-sub">Retention &amp; Guarantees</div>
                            </div>
                        </a>

                        <a href="{{ route('tenders.reports', ['card_filter' => 'perf_security_released']) }}" class="tcm-fin-card tcm-fin-green {{ $activeCardFilter === 'perf_security_released' ? 'tcm-fin-active' : '' }}">
                            <div class="tcm-fin-icon-wrap">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm4.7 8.3-5.4 5.4a1 1 0 0 1-1.4 0l-2.6-2.6a1 1 0 1 1 1.4-1.4l1.9 1.9 4.7-4.7a1 1 0 1 1 1.4 1.4z"/></svg>
                            </div>
                            <div>
                                <div class="tcm-fin-label">Performance Security Released</div>
                                <div class="tcm-fin-amount">PKR {{ number_format((float) ($totalPerfSecurityReleased ?? 0), 0) }}</div>
                                <div class="tcm-fin-sub">Released Guarantee</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            {{-- 4. 6-CONTROL SEARCH & FILTER BAR --}}
            <form method="GET" action="{{ route('tenders.reports') }}" class="tcm-filter-bar tcm-no-print">
                @if($activeCardFilter)
                    <input type="hidden" name="card_filter" value="{{ $activeCardFilter }}">
                @endif
                @if($activeTab !== 'all')
                    <input type="hidden" name="record_type" value="{{ $activeTab }}">
                @endif

                <div class="tcm-input-wrap">
                    <svg class="tcm-field-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M10 3a7 7 0 1 0 4.39 12.45l4.58 4.58a1 1 0 0 0 1.41-1.41l-4.58-4.58A7 7 0 0 0 10 3zm0 2a5 5 0 1 1 0 10 5 5 0 0 1 0-10z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" class="tcm-input" placeholder="Search by Tender No., Reference, Title or Department...">
                </div>

                <div class="tcm-input-wrap">
                    <select name="department_id" class="tcm-select">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ (string) request('department_id') === (string) $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="tcm-input-wrap">
                    <select name="status" class="tcm-select">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="won" {{ request('status') === 'won' ? 'selected' : '' }}>Awarded</option>
                        <option value="lost" {{ request('status') === 'lost' ? 'selected' : '' }}>Not Awarded</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div class="tcm-input-wrap">
                    <svg class="tcm-field-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h1V3a1 1 0 0 1 1-1zm12 7H5v10h14V9z"/></svg>
                    <div class="tcm-date-pair">
                        <input type="date" name="from_date" value="{{ request('from_date', request('date_from')) }}" title="From Date">
                        <span style="color:#64748B;">-</span>
                        <input type="date" name="to_date" value="{{ request('to_date', request('date_to')) }}" title="To Date">
                    </div>
                </div>

                <button type="submit" class="tcm-btn-search">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M10 3a7 7 0 1 0 4.39 12.45l4.58 4.58a1 1 0 0 0 1.41-1.41l-4.58-4.58A7 7 0 0 0 10 3zm0 2a5 5 0 1 1 0 10 5 5 0 0 1 0-10z"/></svg>
                    <span>Search</span>
                </button>

                <a href="{{ route('tenders.reports') }}" class="tcm-btn-reset">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 4V1L8 5l4 4V6a6 6 0 1 1-5.65 8H4.26A8 8 0 1 0 12 4z"/></svg>
                    <span>Reset</span>
                </a>
            </form>

            {{-- 5. CONTRACT & TENDER REGISTER (14-COLUMN TABLE) --}}
            <div class="tcm-section-card">
                <div class="tcm-section-strip">
                    <div class="tcm-section-tab">
                        <span class="tcm-section-tab-icon">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm7 1.5L18.5 9H13V3.5zM8 12h8v1.8H8V12zm0 4h8v1.8H8V16z"/></svg>
                        </span>
                        <span>Contract &amp; Tender Register</span>
                    </div>

                    <div class="tcm-register-tabs tcm-no-print">
                        <button type="button" onclick="tcmFilterTab('all', this)" class="tcm-tab-btn {{ $activeTab === 'all' ? 'active' : '' }}">
                            <span>All Records</span>
                        </button>
                        <button type="button" onclick="tcmFilterTab('tenders', this)" class="tcm-tab-btn {{ $activeTab === 'tenders' ? 'active' : '' }}">
                            <span>Tenders</span>
                        </button>
                        <button type="button" onclick="tcmFilterTab('contracts', this)" class="tcm-tab-btn {{ $activeTab === 'contracts' ? 'active' : '' }}">
                            <span>Contracts</span>
                        </button>
                    </div>
                </div>

                <div class="tcm-table-wrap">
                    <table class="tcm-table" id="tcmRegisterTable">
                        <thead>
                            <tr>
                                <th>S. No.</th>
                                <th>Vendor Name</th>
                                <th>Department Name</th>
                                <th>Tender Description</th>
                                <th>Tender No.</th>
                                <th>Work Order /<br>Award Value</th>
                                <th>Tender Fee</th>
                                <th>Budget<br>(PKR)</th>
                                <th>Bid Security<br>(CDR / PO)</th>
                                <th>Performance<br>Security</th>
                                <th>Documents</th>
                                <th>Invoice / Billing</th>
                                <th>Status<br>(Tender Status)</th>
                                <th class="tcm-no-print">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tenders as $index => $tender)
                                @php
                                    $serialNo = method_exists($tenders, 'firstItem') && $tenders->firstItem()
                                        ? $tenders->firstItem() + $index
                                        : $index + 1;

                                    $vendorName = $tender->company
                                        ? ($tender->company->company_name ?: $tender->company->name)
                                        : 'Al Madina Enterprises';
                                    $deptName = $tender->department ? $tender->department->name : 'Civil Works & Infrastructure Development';
                                    $is2E = $tender->isTwoEnvelope();

                                    $isWon = $tender->isWon();
                                    $isLost = $tender->isLost();
                                    $isCancelled = ($tender->status === 'cancelled' || $tender->tender_outcome === 'cancelled');

                                    $awardVal = $tender->contract_value ?: $tender->awarded_amount;
                                    if ($isWon && !$awardVal) {
                                        $awardVal = $tender->budget;
                                    }

                                    $tenderFee = (float) ($tender->tender_fee_amount ?? 0);
                                    $bidSecVal = (float) ($tender->bid_security_amount ?? 0);
                                    $bidSecStatus = strtolower((string) ($tender->bid_security_status ?? 'submitted'));
                                    $perfSecVal = (float) ($tender->performance_security_amount ?? 0);
                                    $perfSecStatus = strtolower((string) ($tender->performance_security_status ?? 'no_fees'));

                                    $hasBidDoc = $tender->hasBidSecurityDocument() || $bidSecVal > 0;
                                    $hasLoiDoc = $tender->hasLoiDocument() || (bool) $tender->has_letter_of_intent || !empty($tender->letter_of_intent_ref);
                                    $hasPerfDoc = $tender->hasPerformanceSecurityDocument() || $perfSecVal > 0 || !empty($tender->performance_certificate_no);
                                    $hasAwardDoc = $tender->hasAwardLetterDocument() || (bool) $tender->has_award_letter || !empty($tender->award_letter_ref);
                                    $hasAnyDoc = $hasBidDoc || $hasLoiDoc || $hasPerfDoc || $hasAwardDoc || $isWon;

                                    $latestBill = $tender->bills->sortByDesc('id')->first();
                                    $invNumber = $latestBill ? $latestBill->bill_number : ($isWon ? ('INV-' . str_pad((string) $tender->id, 6, '0', STR_PAD_LEFT)) : null);
                                    $invAmount = $latestBill ? (float) ($latestBill->net_amount ?: $latestBill->gross_amount) : (float) ($awardVal ?? 0);
                                    $invStatus = $tender->invoice_billing_status ?: ($latestBill && $latestBill->status === 'paid' ? 'completed' : 'generated');
                                @endphp
                                <tr data-record-kind="{{ $isWon ? 'contract' : 'tender' }}">
                                    <td style="font-weight:700; color:#0B2863;">{{ str_pad((string) $serialNo, 2, '0', STR_PAD_LEFT) }}</td>

                                    <td style="font-weight:600;">{{ $vendorName }}</td>

                                    <td>{{ $deptName }}</td>

                                    <td class="tcm-td-left" style="max-width: 220px;">
                                        <div class="tcm-cell-title">{{ Str::limit($tender->title ?: ($tender->description ?: '—'), 72) }}</div>
                                        <span class="tcm-proc-pill {{ $is2E ? 'tcm-proc-2e' : 'tcm-proc-1e' }}">
                                            Single Stage - {{ $is2E ? '2E' : '1E' }}
                                        </span>
                                    </td>

                                    <td style="font-weight:700; color:#0B2863;">{{ $tender->effective_tender_no }}</td>

                                    <td style="font-weight:700;">
                                        @if($awardVal && (float) $awardVal > 0)
                                            PKR<br>{{ number_format((float) $awardVal, 2) }}
                                        @else
                                            —
                                        @endif
                                    </td>

                                    <td>
                                        @if($tenderFee > 0)
                                            <div style="font-weight:600;">PKR {{ number_format($tenderFee, 2) }}</div>
                                            <span class="tcm-pill {{ $tender->is_tender_fee_paid ? 'tcm-pill-green' : 'tcm-pill-amber' }}">
                                                {{ $tender->is_tender_fee_paid ? 'Paid' : 'Unpaid' }}
                                            </span>
                                        @else
                                            <span style="color:#64748B;">No Fee</span>
                                        @endif
                                    </td>

                                    <td style="font-weight:600;">
                                        @if(!empty($tender->budget) && (float) $tender->budget > 0)
                                            PKR<br>{{ number_format((float) $tender->budget, 2) }}
                                        @else
                                            —
                                        @endif
                                    </td>

                                    <td>
                                        @if($bidSecVal > 0)
                                            <div style="font-weight:600;">PKR {{ number_format($bidSecVal, 2) }}</div>
                                            @if(in_array($bidSecStatus, ['released_returned', 'refunded', 'released'], true))
                                                <span class="tcm-pill tcm-pill-green">Refunded</span>
                                            @else
                                                <span class="tcm-pill tcm-pill-blue">Active</span>
                                            @endif
                                        @else
                                            <span style="color:#64748B;">No Fee</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($perfSecVal > 0)
                                            <div style="font-weight:600;">PKR {{ number_format($perfSecVal, 2) }}</div>
                                            @if(in_array($perfSecStatus, ['released_returned', 'released'], true))
                                                <span class="tcm-pill tcm-pill-green">Released</span>
                                            @else
                                                <span class="tcm-pill tcm-pill-blue">Active</span>
                                            @endif
                                        @else
                                            <span style="color:#64748B;">No Fees</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($hasAnyDoc)
                                            <div class="tcm-docs-grid">
                                                @if($tender->hasBidSecurityDocument())
                                                    <a href="{{ route('tenders.download-document', ['tender' => $tender->id, 'type' => 'bid_security']) }}" target="_blank" class="tcm-doc-btn tcm-doc-bid">
                                                        <span>Bid Security</span>
                                                    </a>
                                                @else
                                                    <a href="{{ route('tenders.bidding-prep', $tender) }}" class="tcm-doc-btn {{ $bidSecVal > 0 ? 'tcm-doc-bid' : 'tcm-doc-disabled' }}">
                                                        <span>Bid Security</span>
                                                    </a>
                                                @endif

                                                <a href="{{ route('tenders.award-documents', ['tender' => $tender->id, 'tab' => 'loi']) }}" class="tcm-doc-btn {{ $hasLoiDoc ? 'tcm-doc-loi' : 'tcm-doc-disabled' }}">
                                                    <span>Letter of Intent</span>
                                                </a>

                                                <a href="{{ route('tenders.award-documents', ['tender' => $tender->id, 'tab' => 'performance-security']) }}" class="tcm-doc-btn {{ $hasPerfDoc ? 'tcm-doc-perf' : 'tcm-doc-disabled' }}">
                                                    <span>Perf. Security</span>
                                                </a>

                                                <a href="{{ route('tenders.award-documents', ['tender' => $tender->id, 'tab' => 'award-letter']) }}" class="tcm-doc-btn {{ $hasAwardDoc ? 'tcm-doc-award' : 'tcm-doc-disabled' }}">
                                                    <span>Award Letter</span>
                                                </a>
                                            </div>
                                        @else
                                            <div class="tcm-doc-pending-box">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="#1B68DE" style="flex-shrink:0;"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm7 1.5L18.5 9H13V3.5z"/></svg>
                                                <span>Documents will appear after all are completed</span>
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        @if($invNumber)
                                            <div style="font-weight:700; color:#0B2863;">{{ $invNumber }}</div>
                                            <div style="font-size:11px; font-weight:600; color:#334155;">PKR {{ number_format($invAmount, 2) }}</div>
                                            <div class="tcm-inv-wrap tcm-no-print">
                                                <button type="button"
                                                        onclick="tcmToggleInvMenu(this)"
                                                        class="tcm-inv-btn {{ $invStatus === 'completed' ? 'tcm-inv-completed' : 'tcm-inv-generated' }}">
                                                    <span class="tcm-inv-label">{{ ucfirst($invStatus) }}</span>
                                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
                                                </button>
                                                <div class="tcm-inv-menu">
                                                    <button type="button" onclick="tcmSetInvoiceStatus({{ $tender->id }}, 'generated', this)" class="tcm-inv-opt">Generated</button>
                                                    <button type="button" onclick="tcmSetInvoiceStatus({{ $tender->id }}, 'completed', this)" class="tcm-inv-opt">Completed</button>
                                                </div>
                                            </div>
                                        @else
                                            <span style="color:#64748B;">—</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($isWon)
                                            <span class="tcm-pill tcm-pill-green">Awarded</span>
                                        @elseif($isLost)
                                            <span class="tcm-pill tcm-pill-red">Not Awarded</span>
                                        @elseif($isCancelled)
                                            <span class="tcm-pill tcm-pill-gray">Cancelled</span>
                                        @else
                                            <span class="tcm-pill tcm-pill-amber">Pending</span>
                                        @endif
                                    </td>

                                    <td class="tcm-no-print">
                                        <div class="tcm-action-group">
                                            <a href="{{ route('tenders.show', ['tender' => $tender->id, 'from' => 'reports']) }}" class="tcm-circle-btn tcm-circle-view" title="View Tender">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 5C6.5 5 2.1 8.4 1 12c1.1 3.6 5.5 7 11 7s9.9-3.4 11-7c-1.1-3.6-5.5-7-11-7zm0 11a4 4 0 1 1 0-8 4 4 0 0 1 0 8z"/></svg>
                                            </a>
                                            <a href="{{ route('tenders.bidding-prep', $tender) }}" class="tcm-circle-btn tcm-circle-edit" title="Edit Tender Details & Securities">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1 1 0 0 0 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                                            </a>
                                            <a href="{{ route('tenders.award-documents', $tender) }}" class="tcm-circle-btn tcm-circle-doc" title="Award Documents & Contract">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm7 1.5L18.5 9H13V3.5z"/></svg>
                                            </a>
                                            @if(Auth::check() && Auth::user()->isAdmin())
                                                <form method="POST" action="{{ route('tenders.destroy', $tender) }}" onsubmit="return confirm('Delete this tender record?');" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="tcm-circle-btn tcm-circle-del" title="Delete Record" style="border:1px solid #EF9A9A;">
                                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M9 3v1H4v2h16V4h-5V3H9zM6 8v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V8H6zm3 3h2v8H9v-8zm4 0h2v8h-2v-8z"/></svg>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="14" style="padding: 36px 16px; color: #0B2863; font-weight: 700;">
                                        No tender or contract records matched your current filters.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- LOCKED PAGE 12 PAGINATION FOOTER --}}
                <div class="tcm-table-footer">
                    <div>
                        @if(method_exists($tenders, 'firstItem') && $tenders->total() > 0)
                            Showing {{ $tenders->firstItem() }} to {{ $tenders->lastItem() }} of {{ $tenders->total() }} entries
                        @else
                            Showing {{ count($tenders) }} entries
                        @endif
                    </div>

                    @if(method_exists($tenders, 'lastPage') && $tenders->lastPage() >= 1)
                        <div class="tcm-pagination tcm-no-print">
                            <a href="{{ $tenders->onFirstPage() ? '#' : $tenders->url(1) }}" class="tcm-pg-btn {{ $tenders->onFirstPage() ? 'disabled' : '' }}">&laquo;</a>
                            <a href="{{ $tenders->previousPageUrl() ?: '#' }}" class="tcm-pg-btn {{ $tenders->onFirstPage() ? 'disabled' : '' }}">&lsaquo;</a>
                            @for($p = max(1, $tenders->currentPage() - 2); $p <= min($tenders->lastPage(), $tenders->currentPage() + 2); $p++)
                                <a href="{{ $tenders->url($p) }}" class="tcm-pg-btn {{ $p === $tenders->currentPage() ? 'active' : '' }}">{{ $p }}</a>
                            @endfor
                            <a href="{{ $tenders->nextPageUrl() ?: '#' }}" class="tcm-pg-btn {{ !$tenders->hasMorePages() ? 'disabled' : '' }}">&rsaquo;</a>
                            <a href="{{ !$tenders->hasMorePages() ? '#' : $tenders->url($tenders->lastPage()) }}" class="tcm-pg-btn {{ !$tenders->hasMorePages() ? 'disabled' : '' }}">&raquo;</a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- 6. BOTTOM STATUS FLOW & REPORT ACTIONS --}}
            <div class="tcm-bottom-bar tcm-no-print">
                <div class="tcm-flow-card">
                    <span class="tcm-flow-label">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="#1565C0"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                        <span>Status Flow:</span>
                    </span>
                    <span class="tcm-flow-pill tcm-pill-green">Awarded</span>
                    <span style="color:#0B2863; font-weight:700;">&rarr;</span>
                    <span class="tcm-flow-pill tcm-pill-blue">Invoice Generated</span>
                    <span style="color:#0B2863; font-weight:700;">&rarr;</span>
                    <span class="tcm-flow-pill tcm-pill-green">Completed</span>
                </div>

                <div class="tcm-bottom-actions">
                    <button type="button" onclick="window.print()" class="tcm-btn-outline">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="#1565C0"><path d="M6 3h12v4H6V3zm13 6H5a3 3 0 0 0-3 3v5h4v4h12v-4h4v-5a3 3 0 0 0-3-3zm-3 10H8v-5h8v5z"/></svg>
                        <span>Print</span>
                    </button>
                    <a href="{{ route('tenders.reports.export', request()->query()) }}" class="tcm-btn-outline">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="#1565C0"><path d="M12 3a1 1 0 0 1 1 1v8.59l2.3-2.3a1 1 0 1 1 1.4 1.42l-4 4a1 1 0 0 1-1.4 0l-4-4a1 1 0 1 1 1.4-1.42L11 12.59V4a1 1 0 0 1 1-1zm-7 14a1 1 0 0 1 1 1v1h12v-1a1 1 0 1 1 2 0v2a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-2a1 1 0 0 1 1-1z"/></svg>
                        <span>Download Report</span>
                    </a>
                    @if($wonTenders->isNotEmpty())
                        <a href="{{ route('tenders.award-documents', $wonTenders->first()) }}" class="tcm-btn-primary">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M10 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-8l-2-2z"/></svg>
                            <span>View All Documents</span>
                        </a>
                    @else
                        <a href="{{ route('tenders.reports', ['card_filter' => 'won']) }}" class="tcm-btn-primary">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M10 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-8l-2-2z"/></svg>
                            <span>View All Documents</span>
                        </a>
                    @endif
                </div>
            </div>

        </div>
    </div>

    {{-- QUICK ADD CONTRACT MODAL --}}
    @if(Auth::check() && Auth::user()->isAdmin())
        <div id="tcmAddContractModal" class="tcm-modal-backdrop tcm-no-print" onclick="if(event.target===this)this.classList.remove('open')">
            <div class="tcm-modal-box">
                <div class="tcm-modal-head">
                    <span>Add Contract / Award Workflow</span>
                    <button type="button" onclick="document.getElementById('tcmAddContractModal').classList.remove('open')" style="border:none;background:none;color:#FFFFFF;font-size:20px;cursor:pointer;">&times;</button>
                </div>
                <div class="tcm-modal-body">
                    <p style="margin:0; font-size:13px; color:#334155;">Choose an existing tender to open its <strong>Award Documents &amp; Contract Details</strong>, or create a new tender record.</p>
                    @if($allTenders->isNotEmpty())
                        <div>
                            <label style="display:block; font-size:12px; font-weight:700; color:#0B2863; margin-bottom:6px;">Select Tender for Contract / Award Docs</label>
                            <select id="tcmSelectTenderForContract" style="width:100%; height:40px; border:1px solid #C5DAF4; border-radius:9px; padding:0 12px; font-size:13px; font-weight:600; color:#0B2863;">
                                @foreach($allTenders as $optTender)
                                    <option value="{{ route('tenders.award-documents', ['tender' => $optTender->id, 'tab' => 'contract-details']) }}">
                                        {{ $optTender->effective_tender_no }} — {{ Str::limit($optTender->title, 55) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; padding-top:6px;">
                        <a href="{{ route('tenders.create', ['from' => 'reports']) }}" class="tcm-btn-outline">+ Create New Tender</a>
                        @if($allTenders->isNotEmpty())
                            <button type="button" onclick="window.location.href=document.getElementById('tcmSelectTenderForContract').value;" class="tcm-btn-primary">
                                Open Contract Details &rarr;
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <script>
        function tcmFilterTab(type, btn) {
            document.querySelectorAll('.tcm-tab-btn').forEach(function (el) { el.classList.remove('active'); });
            btn.classList.add('active');
            document.querySelectorAll('#tcmRegisterTable tbody tr[data-record-kind]').forEach(function (row) {
                var kind = row.getAttribute('data-record-kind');
                if (type === 'all') row.style.display = '';
                else if (type === 'contracts') row.style.display = (kind === 'contract') ? '' : 'none';
                else row.style.display = (kind === 'tender') ? '' : 'none';
            });
        }

        function tcmToggleInvMenu(btn) {
            document.querySelectorAll('.tcm-inv-menu.open').forEach(function (m) {
                if (m !== btn.nextElementSibling) m.classList.remove('open');
            });
            btn.nextElementSibling.classList.toggle('open');
        }

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.tcm-inv-wrap')) {
                document.querySelectorAll('.tcm-inv-menu.open').forEach(function (m) { m.classList.remove('open'); });
            }
        });

        function tcmSetInvoiceStatus(tenderId, status, optBtn) {
            var wrap = optBtn.closest('.tcm-inv-wrap');
            var btn = wrap.querySelector('.tcm-inv-btn');
            var label = btn.querySelector('.tcm-inv-label');
            wrap.querySelector('.tcm-inv-menu').classList.remove('open');

            fetch('/tenders/' + tenderId + '/invoice-status', {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status: status })
            }).then(function (r) { return r.json(); }).then(function (data) {
                if (data.success) {
                    label.textContent = data.label;
                    btn.classList.remove('tcm-inv-generated', 'tcm-inv-completed');
                    btn.classList.add(status === 'completed' ? 'tcm-inv-completed' : 'tcm-inv-generated');
                }
            });
        }
    </script>
</x-app-layout>
