<x-app-layout>
    @php
        $kpiTotalTenders = $totalCount ?? ($totalTenderCreated ?? 0);
        $kpiInterested = $totalInterested ?? 0;
        $kpiNotInterested = $totalNotInterested ?? 0;
        $kpiInProcess = $inProgressCount ?? ($totalActiveTender ?? 0);

        $eventSource = isset($calendarTenders) ? $calendarTenders : collect($tenders->items());
        $calendarEvents = $eventSource->flatMap(function ($tender) {
            $items = [];
            $subDate = $tender->isEpad() ? ($tender->closing_date ?: $tender->submission_deadline) : $tender->submission_deadline;
            if ($subDate) {
                $items[] = [
                    'id' => $tender->id,
                    'tender_no' => $tender->effective_tender_no,
                    'title' => $tender->title,
                    'dept' => $tender->department ? $tender->department->name : 'General Procurement',
                    'type' => 'Submission',
                    'channel' => $tender->isEpad() ? 'Online – EPADS' : 'Paper Tender',
                    'date_iso' => $subDate->format('Y-m-d'),
                    'date_human' => $subDate->format('d M Y'),
                    'url' => route('tenders.edit', $tender),
                    'prep_url' => route('tenders.bidding-prep', $tender),
                    'is_done' => $tender->isWon() || $tender->isLost() || $tender->isNotInterested(),
                ];
            }
            $openDate = $tender->isTwoEnvelope()
                ? ($tender->technical_opening_date ?: $tender->opening_date)
                : $tender->opening_date;
            if ($openDate) {
                $items[] = [
                    'id' => $tender->id,
                    'tender_no' => $tender->effective_tender_no,
                    'title' => $tender->title,
                    'dept' => $tender->department ? $tender->department->name : 'General Procurement',
                    'type' => 'Bid Opening',
                    'channel' => $tender->isEpad() ? 'Online – EPADS' : 'Paper Tender',
                    'date_iso' => $openDate->format('Y-m-d'),
                    'date_human' => $openDate->format('d M Y'),
                    'url' => route('tenders.edit', $tender),
                    'prep_url' => route('tenders.bidding-prep', $tender),
                    'is_done' => $tender->isWon() || $tender->isLost() || $tender->isNotInterested(),
                ];
            }
            return $items;
        })->sortBy('date_iso')->values();
    @endphp

    <style>
        /* =========================================================================
           LOCKED GLOBAL MASTER DESIGN SYSTEM + TENDER REGISTER (SRS-TMS-001)
           Font Family: Inter (Strict No-Italic Policy)
           ========================================================================= */
        .tr-page {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-style: normal;
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 50%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 20px 16px 36px;
            color: #0b2863;
            overflow-x: clip;
            box-sizing: border-box;
        }

        .tr-page *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands),
        .tr-page *::before,
        .tr-page *::after {
            box-sizing: border-box;
            font-style: normal !important;
        }
        .tr-page i[class*="fa-"] {
            box-sizing: border-box;
            line-height: 1;
        }

        .tr-shell {
            max-width: 1260px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .tr-main-card {
            background: #ffffff;
            border: 1.5px solid #cbddf4;
            border-radius: 18px;
            padding: 20px 22px;
            box-shadow: 0 8px 28px rgba(11, 40, 99, 0.08);
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* Flash Alerts */
        .tr-alert {
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .tr-alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .tr-alert-info {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
        }

        /* Master Header Banner (Locked PDF Standard matching Create New Tender) */
        .tr-master-banner {
            width: 100%;
            min-height: 92px;
            padding: 16px 24px;
            border-radius: 14px;
            border: 2px solid #ffffff;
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

        .tr-banner-waves {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }

        .tr-banner-secretariat {
            display: none;
            position: absolute;
            right: 22px;
            bottom: 0;
            z-index: 1;
            opacity: 0.22;
            pointer-events: none;
            line-height: 0;
        }

        @media (min-width: 768px) {
            .tr-banner-secretariat {
                display: block;
            }
        }

        .tr-header-left {
            display: flex;
            align-items: center;
            min-width: 0;
            position: relative;
            z-index: 3;
        }

        .tr-header-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #FF9800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
        }

        .tr-banner-divider {
            width: 2px;
            height: 44px;
            background: rgba(255, 255, 255, 0.65);
            margin: 0 16px;
            flex-shrink: 0;
        }

        .tr-title {
            font-size: 22px;
            font-weight: 700;
            color: #FFFFFF;
            margin: 0;
            line-height: 28px;
            letter-spacing: -0.01em;
        }

        .tr-subtitle {
            font-size: 13px;
            font-weight: 400;
            color: #E3F2FD;
            margin: 2px 0 0;
            line-height: 18px;
        }

        .tr-header-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            position: relative;
            z-index: 3;
        }

        .tr-btn-secondary {
            background: #ffffff;
            border: 1.5px solid rgba(255, 255, 255, 0.9);
            color: #0b2863;
            border-radius: 9px;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(0, 35, 85, 0.16);
            transition: all 0.15s ease;
        }

        .tr-btn-secondary:hover {
            background: #EFF6FF;
            transform: translateY(-1px);
        }

        .tr-btn-primary {
            background: linear-gradient(180deg, #FF9800 0%, #F57C00 100%);
            border: 1.5px solid rgba(255, 255, 255, 0.85);
            color: #ffffff;
            border-radius: 9px;
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            box-shadow: 0 3px 10px rgba(0, 35, 85, 0.22);
            transition: all 0.15s ease;
        }

        .tr-btn-primary:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
        }

        /* 5 KPI Summary Cards — Locked Master PDF Curved Wave Standard (Sidebar-Aware Grid) */
        .tr-kpi-grid {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 13px;
        }

        @media (min-width: 640px) {
            .tr-kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (min-width: 900px) {
            .tr-kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (min-width: 1024px) {
            .tr-kpi-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }
        @media (min-width: 1024px) and (max-width: 1480px) {
            .tr-kpi-grid {
                gap: 12px;
            }
            .tr-kpi-card {
                padding: 13px 13px 20px !important;
                gap: 11px !important;
                border-radius: 18px !important;
            }
        }

        .tr-kpi-card {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            padding: 14px 13px 22px;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 2px solid #5900B8;
            background: #FFFFFF;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
            min-height: 100px;
        }

        .tr-kpi-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 26px;
            pointer-events: none;
            z-index: 1;
        }

        /* 07. Midnight Navy */
        .tr-kpi-blue {
            background: linear-gradient(180deg, #FFFFFF 0%, #EAF0FA 100%);
            border-color: #173870;
        }
        .tr-kpi-blue .tr-kpi-icon-box {
            background: #173870;
            border-bottom: 4px solid #0b1c3b;
            box-shadow: 0 8px 18px rgba(23, 56, 112, 0.35);
        }
        .tr-kpi-blue .tr-kpi-label { color: #173870; }

        /* 10. Forest Green */
        .tr-kpi-green {
            background: linear-gradient(180deg, #FFFFFF 0%, #EDF5E9 100%);
            border-color: #315D32;
        }
        .tr-kpi-green .tr-kpi-icon-box {
            background: #315D32;
            border-bottom: 4px solid #183219;
            box-shadow: 0 8px 18px rgba(49, 93, 50, 0.35);
        }
        .tr-kpi-green .tr-kpi-label { color: #315D32; }

        /* Premium Orange */
        .tr-kpi-orange {
            background: linear-gradient(180deg, #FFFFFF 0%, #FFF0DF 100%);
            border-color: #B94E00;
        }
        .tr-kpi-orange .tr-kpi-icon-box {
            background: #B94E00;
            border-bottom: 4px solid #6b2b00;
            box-shadow: 0 8px 18px rgba(185, 78, 0, 0.35);
        }
        .tr-kpi-orange .tr-kpi-label { color: #B94E00; }

        /* 05. Burgundy */
        .tr-kpi-red {
            background: linear-gradient(180deg, #FFFFFF 0%, #FCEBF0 100%);
            border-color: #881E3F;
        }
        .tr-kpi-red .tr-kpi-icon-box {
            background: #881E3F;
            border-bottom: 4px solid #4c0d21;
            box-shadow: 0 8px 18px rgba(136, 30, 63, 0.35);
        }
        .tr-kpi-red .tr-kpi-label { color: #881E3F; }

        /* 01. Royal Purple */
        .tr-kpi-purple {
            background: linear-gradient(180deg, #FFFFFF 0%, #F3E8FF 100%);
            border-color: #5900B8;
        }
        .tr-kpi-purple .tr-kpi-icon-box {
            background: #5900B8;
            border-bottom: 4px solid #300066;
            box-shadow: 0 8px 18px rgba(89, 0, 184, 0.35);
        }
        .tr-kpi-purple .tr-kpi-label { color: #5900B8; }

        .tr-kpi-icon-box {
            position: relative;
            z-index: 2;
            width: 44px;
            height: 44px;
            border-radius: 13px;
            border-top: 1.5px solid rgba(255, 255, 255, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #FFFFFF;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.28);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .tr-kpi-card:hover .tr-kpi-icon-box {
            transform: scale(1.08) rotate(-4deg);
        }

        .tr-kpi-icon-box i {
            font-size: 24px;
            color: #FFFFFF;
        }

        .tr-kpi-icon-box svg {
            width: 25px;
            height: 25px;
            color: #FFFFFF;
        }

        .tr-kpi-content {
            position: relative;
            z-index: 2;
            flex: 1;
            min-width: 0;
            text-align: center;
        }

        .tr-kpi-label {
            font-size: 13.5px;
            font-weight: 700;
            line-height: 1.25;
            margin-bottom: 3px;
        }

        .tr-kpi-val {
            font-size: 25px;
            font-weight: 800;
            line-height: 1.08;
            color: #111111;
        }

        .tr-kpi-desc {
            font-size: 10.5px;
            font-weight: 600;
            line-height: 1.25;
            color: #0b2863;
            margin-top: 3px;
        }

        /* Search & Multi-Criteria Filter Bar */
        .tr-filter-bar {
            display: grid;
            grid-template-columns: 1fr;
            gap: 8px;
            align-items: center;
        }

        @media (min-width: 768px) {
            .tr-filter-bar {
                grid-template-columns: 1.8fr 1fr 1fr;
            }
        }

        @media (min-width: 1120px) {
            .tr-filter-bar {
                grid-template-columns: minmax(150px, 1.45fr) minmax(110px, 0.9fr) minmax(100px, 0.85fr) minmax(190px, 1.15fr) auto auto auto;
            }
        }

        .tr-filter-field {
            position: relative;
            display: flex;
            align-items: center;
        }

        .tr-filter-icon {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            color: #0b2863;
            pointer-events: none;
            display: inline-flex;
            z-index: 2;
        }

        .tr-select-chevron {
            position: absolute;
            right: 11px;
            top: 50%;
            transform: translateY(-50%);
            color: #0b2863;
            pointer-events: none;
            display: inline-flex;
            z-index: 2;
        }

        .tr-filter-input,
        .tr-filter-select {
            width: 100%;
            height: 40px;
            background: #ffffff;
            border: 1.5px solid #9DC0EC;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0b2863;
            padding: 0 12px;
            box-shadow: 0 2px 5px rgba(21, 101, 192, 0.06);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .tr-filter-select {
            appearance: none !important;
            -webkit-appearance: none !important;
            background-image: none !important;
            padding-left: 34px;
            padding-right: 32px;
            cursor: pointer;
            font-weight: 600;
        }
        .tr-filter-select option { font-weight: 600; }

        .tr-filter-input-pl {
            padding-left: 34px;
        }

        .tr-filter-input::placeholder {
            color: #4f6b95;
            font-weight: 500;
        }

        .tr-filter-input:focus,
        .tr-filter-select:focus {
            outline: none;
            border-color: #1565C0;
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.14);
        }

        /* Custom downward flush-aligned filter dropdowns */
        .tr-cselect { position: relative; width: 100%; }
        .tr-cselect-btn {
            width: 100%;
            height: 40px;
            background: #ffffff;
            border: 1.5px solid #9DC0EC;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0b2863;
            padding: 0 30px 0 34px;
            box-shadow: 0 2px 5px rgba(21, 101, 192, 0.06);
            display: flex;
            align-items: center;
            justify-content: flex-start;
            text-align: left;
            cursor: pointer;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .tr-cselect-btn span.tr-cselect-text {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            display: block;
            width: 100%;
        }
        .tr-cselect.open .tr-cselect-btn,
        .tr-cselect-btn:focus {
            outline: none;
            border-color: #1565C0;
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.14);
        }
        .tr-cselect-menu {
            display: none;
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            min-width: 100%;
            width: max-content;
            max-width: 340px;
            max-height: 270px;
            overflow-y: auto;
            background: #FFFFFF;
            border: 1.5px solid #7CA9E6;
            border-radius: 8px;
            box-shadow: 0 10px 24px rgba(15, 41, 74, 0.18);
            padding: 4px 0;
            z-index: 80;
        }
        .tr-cselect.open .tr-cselect-menu { display: block; }
        .tr-cselect-opt {
            display: block;
            width: 100%;
            text-align: left;
            padding: 7px 12px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0F172A;
            background: transparent;
            border: none;
            cursor: pointer;
            white-space: nowrap;
        }
        .tr-cselect-opt:hover { background: #EFF6FF; color: #0B2863; }
        .tr-cselect-opt.is-selected { background: #0A58CA; color: #FFFFFF; }

        .tr-date-range-wrap {
            display: flex;
            align-items: center;
            height: 40px;
            background: #ffffff;
            border: 1.5px solid #c7d9f2;
            border-radius: 10px;
            padding: 0 10px;
            gap: 5px;
            box-shadow: 0 1px 4px rgba(11, 40, 99, 0.04);
        }

        .tr-date-mini {
            border: none;
            background: transparent;
            font-size: 11px;
            font-weight: 600;
            color: #0b2863;
            padding: 0;
            width: 100%;
            min-width: 0;
        }

        .tr-date-mini:focus {
            outline: none;
        }

        .tr-btn-search {
            height: 40px;
            padding: 0 18px;
            border-radius: 10px;
            background: linear-gradient(180deg, #1a6ef2 0%, #0866D9 100%);
            border: 1px solid #0052B4;
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(11, 81, 204, 0.25);
        }

        .tr-btn-search:hover {
            filter: brightness(1.06);
        }

        .tr-btn-reset {
            height: 40px;
            padding: 0 16px;
            border-radius: 10px;
            background: #eff5fd;
            border: 1.5px solid #c7d9f2;
            color: #0b2863;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            text-decoration: none;
        }

        .tr-btn-reset:hover {
            background: #e3eefb;
        }

        /* =========================================================================
           LOCKED GLOBAL MASTER TABLE DESIGN (Master PDF Pages 4-5)
           Outer Rounded Frame + Rounded Header Cells (#E3F2FD) + White Data Cells
           ========================================================================= */
        .tr-table-wrap {
            display: none;
            border: 1.5px solid #5B9BD5;
            border-radius: 14px;
            padding: 5px;
            overflow-x: auto;
            scrollbar-width: thin;
            scrollbar-color: #0866D9 #EAF2FD;
            background: #FFFFFF;
            box-shadow: 0 2px 8px rgba(15, 41, 74, 0.05);
        }

        .tr-mobile-cards {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        @media (min-width: 1120px) {
            .tr-table-wrap {
                display: block;
            }

            .tr-mobile-cards {
                display: none;
            }
        }

        .tr-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 3px 3px;
            text-align: center;
            background: #FFFFFF;
        }

        .tr-table thead tr {
            background: transparent;
            color: #111827;
        }

        .tr-table th {
            background: #E3F2FD;
            padding: 8px 8px;
            font-size: 12px;
            font-weight: 600;
            color: #111827;
            text-align: center;
            border: 1px solid #C5DDF7;
            border-radius: 7px;
            line-height: 1.25;
            white-space: nowrap;
        }

        .tr-table tbody tr {
            background: transparent;
            transition: background-color 0.12s ease;
        }

        .tr-table tbody tr:hover td {
            background: #F5F9FF;
        }

        .tr-table td {
            background: #FFFFFF;
            padding: 8px 9px;
            font-size: 12.5px;
            font-weight: 400;
            color: #111111;
            text-align: center;
            border: 1px solid #E3F2FD;
            border-radius: 6px;
            vertical-align: middle;
        }

        .tr-tender-link {
            color: #0866D9;
            font-weight: 600;
            text-decoration: none;
        }

        /* Status Pills */
        .tr-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid transparent;
            cursor: pointer;
            transition: transform 0.1s ease, box-shadow 0.15s ease;
            white-space: nowrap;
        }

        .tr-status-pill:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 6px rgba(11, 40, 99, 0.12);
        }

        .tr-pill-interested {
            background: #DCFCE7;
            border-color: #86efac;
            color: #15803d;
        }

        .tr-pill-not-interested {
            background: #fee2e2;
            border-color: #fca5a5;
            color: #dc2626;
        }

        .tr-pill-pending {
            background: #E3F2FD;
            border-color: #93c5fd;
            color: #0866D9;
        }

        /* =========================================================================
           LOCKED CIRCULAR ACTION BUTTONS (Master PDF Page 12)
           View: Dark Green on Light Green Circle | Edit: Dark Yellow on Light Yellow Circle
           Delete: Dark Red on Light Red Circle
           ========================================================================= */
        .tr-action-group {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }

        .tr-act-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.12s ease, filter 0.12s ease;
        }

        .tr-act-btn:hover {
            transform: scale(1.07);
            filter: brightness(0.95);
        }

        .tr-act-view {
            background: #DCFCE7;
            color: #15803D;
        }

        .tr-act-edit {
            background: #FEF9C3;
            color: #B45309;
        }

        .tr-act-delete {
            background: #FEE2E2;
            color: #DC2626;
        }

        /* =========================================================================
           LOCKED PAGINATION DESIGN (Master PDF Page 12)
           ========================================================================= */
        .tr-table-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 14px;
            background: #F8FBFF;
            border: 1.5px solid #E3F2FD;
            border-radius: 10px;
        }

        .tr-entries-text {
            font-size: 13px;
            font-weight: 700;
            color: #111827;
        }

        .tr-pagination-bar {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .tr-page-btn {
            min-width: 30px;
            height: 30px;
            padding: 0 8px;
            border-radius: 7px;
            border: 1px solid #d0e0f5;
            background: #ffffff;
            color: #0b2863;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .tr-page-btn:hover {
            background: #eef5fe;
        }

        .tr-page-btn.is-active {
            background: #0866D9;
            border-color: #0866D9;
            color: #ffffff;
        }

        .tr-page-btn.is-disabled {
            opacity: 0.45;
            pointer-events: none;
        }

        /* =========================================================================
           MODULE 4: TENDER CALENDAR & DEADLINE TRACKER (Locked Curved Tab Header)
           ========================================================================= */
        .tr-cal-card {
            background: #F5F8FE;
            border: 2px solid #1565C0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.08);
        }

        .tr-cal-topbar {
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            min-height: 48px;
            padding-right: 16px;
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            gap: 12px;
        }

        .tr-cal-tab-group {
            display: flex;
            align-items: stretch;
            min-width: 0;
        }

        .tr-cal-curved-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 7px 14px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 16px;
            font-weight: 700;
            line-height: 22px;
            white-space: nowrap;
        }

        .tr-cal-tab-circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #FFFFFF;
            color: #0866D9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 16px;
        }

        .tr-cal-curved-cap {
            width: 34px;
            height: auto;
            min-height: 48px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }

        .tr-cal-viewall {
            align-self: center;
            background: #ffffff;
            color: #0b2863;
            border: 1.5px solid #BBD7F6;
            border-radius: 8px;
            padding: 6px 13px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .tr-cal-viewall:hover {
            background: #E3F2FD;
            border-color: #1565C0;
        }

        .tr-cal-body {
            padding: 16px 18px;
            display: grid;
            grid-template-columns: 1fr;
            gap: 18px;
            background: #F5F8FE;
        }

        @media (min-width: 960px) {
            .tr-cal-body {
                grid-template-columns: 1fr 1.65fr;
            }
        }

        .tr-cal-left {
            background: #ffffff;
            border: 1px solid #d5e4f7;
            border-radius: 12px;
            padding: 12px 14px;
        }

        .tr-cal-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .tr-cal-nav-btn {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            border: 1px solid #d5e4f7;
            background: #f4f8fe;
            color: #0b2863;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .tr-cal-weekdays,
        .tr-cal-days {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
            text-align: center;
        }

        .tr-cal-weekdays span {
            font-size: 11px;
            font-weight: 700;
            color: #0b2863;
            padding: 4px 0;
        }

        .tr-cal-weekdays span.is-wknd {
            color: #dc2626;
        }

        .tr-cal-day {
            height: 30px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            color: #0b2863;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.1s ease;
        }

        .tr-cal-day:hover {
            background: #eff6ff;
        }

        .tr-cal-day.is-overdue {
            background: #fee2e2;
            color: #b91c1c;
        }

        .tr-cal-day.is-urgent {
            background: #ffedd5;
            color: #c2410c;
        }

        .tr-cal-day.is-upcoming {
            background: #0866D9;
            color: #ffffff;
        }

        .tr-cal-day.is-done {
            background: #dcfce7;
            color: #15803d;
        }

        .tr-cal-day.is-selected {
            outline: 2px solid #0b2863;
            outline-offset: 1px;
        }

        .tr-cal-right {
            background: #ffffff;
            border: 1px solid #d5e4f7;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 10px;
            overflow: hidden;
        }

        #calDeadlinesFeed{
            padding: 0px 16px 12px 16px;
        }

        .tr-deadline-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #e7effa;
        }

        .tr-deadline-row:last-child {
            border-bottom: none;
        }

        .tr-date-badge {
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-width: 118px;
        }

        .tr-badge-overdue {
            background: #fee2e2;
            color: #b91c1c;
        }

        .tr-badge-urgent {
            background: #ffedd5;
            color: #c2410c;
        }

        .tr-badge-upcoming {
            background: #e0ecfe;
            color: #0866D9;
        }

        .tr-badge-done {
            background: #dcfce7;
            color: #15803d;
        }

        .tr-cal-legend {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 18px;
            padding-top: 8px;
            border-top: 1px solid #e7effa;
            font-size: 11.5px;
            font-weight: 600;
            color: #0b2863;
        }

        .tr-legend-dot {
            width: 9px;
            height: 9px;
            border-radius: 9999px;
            display: inline-block;
            margin-right: 5px;
        }

        /* =========================================================================
           MODALS (INTEREST SELECTION, REMINDER POPUP, DELETE)
           ========================================================================= */
        .tr-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 60;
            background: rgba(11, 30, 68, 0.55);
            backdrop-filter: blur(2px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .tr-modal-backdrop.is-hidden {
            display: none !important;
        }
        .tr-view-box {
            width: 100%;
            max-width: 1020px;
            max-height: 92vh;
            background: #F4F7FB;
            border-radius: 16px;
            border: 2px solid #1565C0;
            box-shadow: 0 24px 54px rgba(15, 23, 42, 0.28);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .tr-view-head {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            padding: 13px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-weight: 700;
            font-size: 15px;
        }
        .tr-view-scroll {
            padding: 16px 18px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .tr-view-strip {
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            border-radius: 12px;
            padding: 12px 16px;
            display: grid;
            grid-template-columns: 0.9fr 1.6fr 1.3fr auto;
            gap: 14px;
            align-items: center;
        }
        .tr-view-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            align-items: stretch;
        }
        @media (max-width: 820px) {
            .tr-view-strip, .tr-view-grid { grid-template-columns: 1fr; }
        }
        .tr-view-card {
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .tr-view-card-head {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            padding: 9px 14px;
            font-size: 13.5px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .tr-view-kv {
            width: 100%;
            border-collapse: collapse;
        }
        .tr-view-kv td {
            padding: 7px 12px;
            border-bottom: 1px solid #EEF2F7;
            font-size: 12px;
            vertical-align: middle;
        }
        .tr-view-kv tr:last-child td { border-bottom: none; }
        .tr-view-kv td:first-child { color: #334155; font-weight: 600; width: 45%; }
        .tr-view-kv td:last-child { color: #0F172A; font-weight: 700; }
        .tr-view-mini-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            padding: 12px;
        }
        .tr-view-mini {
            background: #F8FBFF;
            border: 1px solid #BFDBFE;
            border-radius: 9px;
            padding: 9px 10px;
            text-align: center;
        }

        .tr-interest-modal {
            background: #ffffff;
            border-radius: 16px;
            width: 100%;
            max-width: 470px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(11, 30, 68, 0.35);
        }

        .tr-interest-head {
            background: linear-gradient(90deg, #0866D9 0%, #0052B4 100%);
            padding: 13px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #ffffff;
        }

        .tr-interest-body {
            padding: 22px 24px 18px;
            text-align: center;
        }

        .tr-interest-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-top: 18px;
        }

        .tr-choice-green {
            background: #dcfce7;
            border: 1.5px solid #22c55e;
            border-radius: 12px;
            padding: 16px 12px;
            width: 100%;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: transform 0.12s ease;
        }

        .tr-choice-green:hover {
            transform: translateY(-2px);
            background: #d1fae5;
        }

        .tr-choice-red {
            background: #fee2e2;
            border: 1.5px solid #f87171;
            border-radius: 12px;
            padding: 16px 12px;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: transform 0.12s ease;
        }

        .tr-choice-red:hover {
            transform: translateY(-2px);
            background: #fecaca;
        }

        .tr-reminder-modal {
            background: #ffffff;
            border-radius: 18px;
            width: 100%;
            max-width: 560px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.45);
        }

        .tr-reminder-head {
            background: #9f1239;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #ffffff;
        }

        .tr-reminder-summary {
            background: #eaf3fe;
            border-radius: 12px;
            padding: 16px 18px;
            margin-top: 16px;
        }
    </style>

    <div class="tr-page">
        <div class="tr-shell">

            @if(session('success'))
                <div class="tr-alert tr-alert-success">
                    <div style="display:flex; align-items:center; gap:8px;">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()"
                        style="background:none;border:none;font-size:18px;cursor:pointer;color:#065f46;">&times;</button>
                </div>
            @endif

            @if(session('info'))
                <div class="tr-alert tr-alert-info">
                    <div style="display:flex; align-items:center; gap:8px;">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                clip-rule="evenodd" />
                        </svg>
                        <span>{{ session('info') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()"
                        style="background:none;border:none;font-size:18px;cursor:pointer;color:#1e40af;">&times;</button>
                </div>
            @endif
            <!-- 1. Master Header Banner (Locked PDF Standard) & Navigation Controls -->
            <div class="tr-master-banner">
                <svg class="tr-banner-waves" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5"
                        fill-opacity="0.60" />
                    <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6"
                        fill-opacity="0.45" />
                </svg>

                <div class="tr-banner-secretariat" aria-hidden="true">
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
                        <path d="M114 86V78C114 74.8 116.7 72.5 120 72.5C123.3 72.5 126 74.8 126 78V86H114Z"
                            fill="#0066CC" />
                        <rect x="38" y="54" width="46" height="32" fill="#FFFFFF" fill-opacity="0.92" />
                        <rect x="36" y="51" width="48" height="3" fill="#FFFFFF" />
                        <rect x="156" y="54" width="46" height="32" fill="#FFFFFF" fill-opacity="0.92" />
                        <rect x="156" y="51" width="48" height="3" fill="#FFFFFF" />
                    </svg>
                </div>

                <div class="tr-header-left">
                    <div class="tr-header-icon" aria-hidden="true">
                        <x-master-icon type="tender_register" />
                    </div>
                    <div class="tr-banner-divider" aria-hidden="true"></div>
                    <div style="min-width: 0;">
                        <h1 class="tr-title">Tender Register</h1>
                        <p class="tr-subtitle">View &amp; Manage All Tenders</p>
                    </div>
                </div>

                <div class="tr-header-actions">
                    <a href="{{ route('tenders.reports') }}" class="tr-btn-secondary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <rect x="3" y="13" width="4" height="7" rx="1" fill="#f59e0b" />
                            <rect x="10" y="9" width="4" height="11" rx="1" fill="#f59e0b" />
                            <rect x="17" y="4" width="4" height="16" rx="1" fill="#f59e0b" />
                        </svg>
                        <span>Tender Management</span>
                    </a>

                    @if(Auth::check() && Auth::user()->isAdmin())
                        <a href="{{ route('tenders.create') }}" class="tr-btn-primary">
                            <i class="fa-solid fa-plus" style="font-size:14.5px;" aria-hidden="true"></i>
                            <span>Create New Tender</span>
                        </a>
                    @endif
                </div>
            </div>
            <!-- ================================================================
                 MODULE 1: TENDER REGISTER DASHBOARD CARD
                 ================================================================ -->
            <div class="tr-main-card">



                <!-- 2. Four KPI Summary Cards (Locked Master PDF Curved Wave Design) -->
                <div class="tr-kpi-grid">
                    <!-- Total Tenders (07. Midnight Navy) -->
                    <div class="tr-kpi-card tr-kpi-blue">
                        <div class="tr-kpi-icon-box" aria-hidden="true">
                            <i class="fa-solid fa-file-lines"></i>
                        </div>
                        <div class="tr-kpi-content">
                            <div class="tr-kpi-label">Total Tenders</div>
                            <div class="tr-kpi-val">{{ str_pad((string) ($kpiTotalTenders ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                            <div class="tr-kpi-desc">All Registered</div>
                        </div>
                        <svg class="tr-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C9D6F0" fill-opacity="0.65"/>
                            <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C9D6F0" fill-opacity="0.95"/>
                        </svg>
                    </div>

                    <!-- Interested (10. Forest Green) -->
                    <div class="tr-kpi-card tr-kpi-green">
                        <div class="tr-kpi-icon-box" aria-hidden="true">
                            <i class="fa-solid fa-thumbs-up"></i>
                        </div>
                        <div class="tr-kpi-content">
                            <div class="tr-kpi-label">Interested</div>
                            <div class="tr-kpi-val">{{ str_pad((string) ($kpiInterested ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                            <div class="tr-kpi-desc">Marked Interested</div>
                        </div>
                        <svg class="tr-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C8DEC9" fill-opacity="0.65"/>
                            <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C8DEC9" fill-opacity="0.95"/>
                        </svg>
                    </div>

                    <!-- Not Interested (05. Burgundy) -->
                    <div class="tr-kpi-card tr-kpi-red">
                        <div class="tr-kpi-icon-box" aria-hidden="true">
                            <i class="fa-solid fa-circle-xmark"></i>
                        </div>
                        <div class="tr-kpi-content">
                            <div class="tr-kpi-label">Not Interested</div>
                            <div class="tr-kpi-val">{{ str_pad((string) ($kpiNotInterested ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                            <div class="tr-kpi-desc">Skipped / Declined</div>
                        </div>
                        <svg class="tr-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#F3C5D2" fill-opacity="0.65"/>
                            <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#F3C5D2" fill-opacity="0.95"/>
                        </svg>
                    </div>

                    <!-- In Process (Premium Orange) -->
                    <div class="tr-kpi-card tr-kpi-orange">
                        <div class="tr-kpi-icon-box" aria-hidden="true">
                            <i class="fa-solid fa-hourglass-half"></i>
                        </div>
                        <div class="tr-kpi-content">
                            <div class="tr-kpi-label">In Process</div>
                            <div class="tr-kpi-val">{{ str_pad((string) ($kpiInProcess ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                            <div class="tr-kpi-desc">Active Progress</div>
                        </div>
                        <svg class="tr-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#F8D7B8" fill-opacity="0.65"/>
                            <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#F8D7B8" fill-opacity="0.95"/>
                        </svg>
                    </div>
                </div>

                <!-- 3. Search & Multi-Criteria Filtering Bar -->
                <form method="GET" action="{{ route('tenders.index') }}" class="tr-filter-bar">
                    <!-- Keyword Search -->
                    <div class="tr-filter-field">
                        <span class="tr-filter-icon">
                            <i class="fa-solid fa-magnifying-glass" style="font-size:14.5px;" aria-hidden="true"></i>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search by Tender No., Reference, Title or Department..."
                            class="tr-filter-input tr-filter-input-pl">
                    </div>

                    @php
                        $selDeptObj = $departments->firstWhere('id', request('department_id'));
                        $selDeptLabel = $selDeptObj ? $selDeptObj->name : 'All Departments';
                        $statusOpts = [
                            '' => 'All Status',
                            'interested' => 'Interested',
                            'not_interested' => 'Not Interested',
                            'pending' => 'Select Interest (Pending)',
                            'in_process' => 'In Process',
                            'won' => 'Awarded / Won',
                            'lost' => 'Not Awarded',
                            'draft' => 'Draft',
                            'single_stage_one_envelope' => 'Single Stage 1E',
                            'single_stage_two_envelope' => 'Single Stage 2E',
                        ];
                        $curStatusVal = (string) request('status', '');
                        $selStatusLabel = $statusOpts[$curStatusVal] ?? 'All Status';
                    @endphp

                    <!-- Department Dropdown -->
                    <div class="tr-filter-field">
                        <div class="tr-cselect" id="trDeptDropdown">
                            <input type="hidden" name="department_id" id="trDeptInput" value="{{ request('department_id') }}">
                            <span class="tr-filter-icon">
                                <i class="fa-solid fa-building" style="font-size:13.5px;" aria-hidden="true"></i>
                            </span>
                            <button type="button" class="tr-cselect-btn" onclick="trToggleCSelect('trDeptDropdown')" aria-haspopup="listbox" aria-expanded="false">
                                <span class="tr-cselect-text" id="trDeptLabel">{{ $selDeptLabel }}</span>
                            </button>
                            <span class="tr-select-chevron" aria-hidden="true">
                                <i class="fa-solid fa-chevron-down" style="font-size:13.5px;" aria-hidden="true"></i>
                            </span>
                            <div class="tr-cselect-menu" role="listbox">
                                <button type="button" class="tr-cselect-opt {{ !request('department_id') ? 'is-selected' : '' }}" onclick="trPickCSelect('trDeptDropdown', 'trDeptInput', 'trDeptLabel', '', 'All Departments', this)">All Departments</button>
                                @foreach($departments as $dept)
                                    <button type="button" class="tr-cselect-opt {{ (string) request('department_id') === (string) $dept->id ? 'is-selected' : '' }}" onclick="trPickCSelect('trDeptDropdown', 'trDeptInput', 'trDeptLabel', '{{ $dept->id }}', {{ Js::from($dept->name) }}, this)">{{ $dept->name }}</button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Status Dropdown -->
                    <div class="tr-filter-field">
                        <div class="tr-cselect" id="trStatusDropdown">
                            <input type="hidden" name="status" id="trStatusInput" value="{{ $curStatusVal }}">
                            <span class="tr-filter-icon">
                                <i class="fa-solid fa-circle-check" style="font-size:13.5px;" aria-hidden="true"></i>
                            </span>
                            <button type="button" class="tr-cselect-btn" onclick="trToggleCSelect('trStatusDropdown')" aria-haspopup="listbox" aria-expanded="false">
                                <span class="tr-cselect-text" id="trStatusLabel">{{ $selStatusLabel }}</span>
                            </button>
                            <span class="tr-select-chevron" aria-hidden="true">
                                <i class="fa-solid fa-chevron-down" style="font-size:13.5px;" aria-hidden="true"></i>
                            </span>
                            <div class="tr-cselect-menu" role="listbox">
                                @foreach($statusOpts as $sKey => $sLbl)
                                    <button type="button" class="tr-cselect-opt {{ $curStatusVal === $sKey ? 'is-selected' : '' }}" onclick="trPickCSelect('trStatusDropdown', 'trStatusInput', 'trStatusLabel', '{{ $sKey }}', {{ Js::from($sLbl) }}, this)">{{ $sLbl }}</button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Date Range Picker (From Date - To Date) -->
                    <div class="tr-date-range-wrap" title="Filter Submission Date Range (From Date - To Date)">
                        <i class="fa-solid fa-calendar-days" style="color:#0b2863; flex-shrink:0; font-size:14.5px;" aria-hidden="true"></i>
                        <input type="text" onfocus="this.type='date'" onblur="if(!this.value)this.type='text'"
                            name="from_date" value="{{ request('from_date') }}" placeholder="From Date"
                            class="tr-date-mini" aria-label="From Date">
                        <span style="color:#64748b; font-size:11px;">-</span>
                        <input type="text" onfocus="this.type='date'" onblur="if(!this.value)this.type='text'"
                            name="to_date" value="{{ request('to_date') }}" placeholder="To Date" class="tr-date-mini"
                            aria-label="To Date">
                    </div>

                    <!-- Search Button -->
                    <button type="submit" class="tr-btn-search">
                        <i class="fa-solid fa-magnifying-glass" style="font-size:13.5px;" aria-hidden="true"></i>
                        <span>Search</span>
                    </button>

                    <!-- Reset Button -->
                    <a href="{{ route('tenders.index') }}" class="tr-btn-reset">
                        <i class="fa-solid fa-rotate-left" style="font-size:13.5px;" aria-hidden="true"></i>
                        <span>Reset</span>
                    </a>

                    @if(Auth::check() && Auth::user()->isAdmin() && $tenders->count() > 0)
                        <button type="button"
                                class="erp-bulk-del-btn"
                                style="height:40px;"
                                data-erp-bulk-btn
                                data-target="#tendersRegisterTable"
                                data-action="{{ route('tenders.bulk-destroy') }}"
                                data-label="tender(s)">
                            <i class="fa-solid fa-trash-can"></i>
                            <span class="erp-bulk-btn-label">Bulk Delete</span>
                        </button>
                    @endif
                </form>

                <!-- 4. Desktop 9-Column Register Table (Locked Master PDF Styling) -->
                <div class="tr-table-wrap">
                    <table id="tendersRegisterTable" class="tr-table">
                        <thead>
                            <tr>
                                @if(Auth::check() && Auth::user()->isAdmin() && $tenders->count() > 0)
                                    <th class="erp-bulk-cell" style="display:none;width:40px;">
                                        <input type="checkbox" class="erp-bulk-chk erp-bulk-master" title="Select All">
                                    </th>
                                @endif
                                <th style="white-space: nowrap;">Sr. No.</th>
                                <th style="white-space: nowrap;">Tender No.</th>
                                <th style="white-space: nowrap;">Reference Code</th>
                                <th style="white-space: nowrap;">Tender Title /<br>Description</th>
                                <th style="white-space: nowrap;">Department /<br>Agency</th>
                                <th style="white-space: nowrap;">Estimated Budget<br>(PKR)</th>
                                <th style="white-space: nowrap;">Submission<br>Date</th>
                                <th style="white-space: nowrap;">Interest<br>Status</th>
                                <th style="white-space: nowrap;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tenders as $index => $tender)
                                @php
                                    $subDate = $tender->isEpad() ? ($tender->closing_date ?: $tender->submission_deadline) : $tender->submission_deadline;
                                    $statusUrl = route('tenders.interest-status', $tender);
                                    $rowNum = str_pad((string) ($tenders->firstItem() + $index), 2, '0', STR_PAD_LEFT);
                                    $refDisplay = ($tender->reference_no && $tender->reference_no !== $tender->tender_no)
                                        ? $tender->reference_no
                                        : ($tender->tender_no ?: '-');

                                    $is2E = $tender->isTwoEnvelope();
                                    $isWon = $tender->isWon();
                                    $isLost = $tender->isLost();
                                    $isCancelled = ($tender->status === 'cancelled' || $tender->tender_outcome === 'cancelled');
                                    $awardVal = $tender->contract_value ?: $tender->awarded_amount;
                                    if ($isWon && !$awardVal) $awardVal = $tender->budget;
                                    $tenderFee = (float) ($tender->tender_fee_amount ?? 0);
                                    $bidSecVal = (float) ($tender->bid_security_amount ?? 0);
                                    $bidSecStatus = strtolower((string) ($tender->bid_security_status ?? 'submitted'));
                                    $perfSecVal = (float) ($tender->performance_security_amount ?? 0);
                                    $perfSecStatus = strtolower((string) ($tender->performance_security_status ?? 'no_fees'));
                                    $hasLoiDoc = $tender->hasLoiDocument() || (bool) $tender->has_letter_of_intent || !empty($tender->letter_of_intent_ref);
                                    $hasPerfDoc = $tender->hasPerformanceSecurityDocument() || $perfSecVal > 0 || !empty($tender->performance_certificate_no);
                                    $hasAwardDoc = $tender->hasAwardLetterDocument() || (bool) $tender->has_award_letter || !empty($tender->award_letter_ref);
                                    $latestBill = $tender->bills->sortByDesc('id')->first();
                                    $invNumber = $latestBill ? $latestBill->bill_number : null;
                                    $invAmount = $latestBill ? (float) ($latestBill->net_amount ?: $latestBill->gross_amount) : 0.0;
                                    $invDate = $latestBill && $latestBill->invoice_date
                                        ? $latestBill->invoice_date->format('d-M-Y')
                                        : ($latestBill && $latestBill->created_at ? $latestBill->created_at->format('d-M-Y') : '—');
                                    $invStatus = $latestBill
                                        ? ($tender->invoice_billing_status ?: ($latestBill->status === 'approved' ? 'generated' : 'pending'))
                                        : '';
                                    $createBillUrl = route('bills.create', array_filter([
                                        'tender_id' => $tender->id,
                                        'department_id' => $tender->department_id,
                                        'company_id' => $tender->company_id,
                                    ]));
                                    $billViewUrl = $latestBill ? route('bills.invoice-design', $latestBill) : null;
                                    $billEditUrl = $latestBill ? route('bills.edit', $latestBill) : null;
                                    $cStart = $tender->contract_commencement_date ?: $tender->award_start_date;
                                    $cEnd = $tender->contract_completion_date ?: ($cStart && $tender->award_completion_days ? $cStart->copy()->addDays((int) $tender->award_completion_days) : null);
                                    $cDuration = $cStart && $cEnd ? ($cStart->diffInDays($cEnd) . ' Days') : ($tender->award_completion_days ? ($tender->award_completion_days . ' Days') : '—');
                                    $trViewPayload = [
                                        'tender_no' => $tender->effective_tender_no,
                                        'title' => $tender->title ?: ($tender->description ?: '—'),
                                        'department' => $tender->department ? $tender->department->name : '—',
                                        'procedure' => 'Single Stage - ' . ($is2E ? '2E' : '1E'),
                                        'award_val' => ($awardVal && (float) $awardVal > 0) ? number_format((float) $awardVal, 2) : '0.00',
                                        'tender_fee' => number_format($tenderFee, 2),
                                        'tender_fee_status' => $tenderFee > 0 ? ($tender->is_tender_fee_paid ? 'Paid' : 'Unpaid') : 'No Fee',
                                        'budget' => !empty($tender->budget) ? number_format((float) $tender->budget, 2) : '0.00',
                                        'bid_security' => number_format($bidSecVal, 2),
                                        'bid_security_status' => $bidSecVal > 0 ? (in_array($bidSecStatus, ['released_returned', 'refunded', 'released'], true) ? 'Refunded' : 'Active') : 'No Fee',
                                        'perf_security' => number_format($perfSecVal, 2),
                                        'perf_security_status' => $perfSecVal > 0 ? (in_array($perfSecStatus, ['released_returned', 'released'], true) ? 'Released' : 'Active') : 'No Fees',
                                        'status_label' => $isWon ? 'Awarded' : ($isLost ? 'Not Awarded' : ($isCancelled ? 'Cancelled' : ($tender->isInterested() ? 'Interested' : ($tender->isNotInterested() ? 'Not Interested' : 'Pending')))),
                                        'loi_date' => $tender->letter_of_intent_date ? $tender->letter_of_intent_date->format('d-M-Y') : '—',
                                        'wo_date' => $tender->work_order_date ? $tender->work_order_date->format('d-M-Y') : ($tender->award_letter_date ? $tender->award_letter_date->format('d-M-Y') : ($subDate ? $subDate->format('d-M-Y') : '—')),
                                        'start_date' => $cStart ? $cStart->format('d-M-Y') : '—',
                                        'end_date' => $cEnd ? $cEnd->format('d-M-Y') : '—',
                                        'duration' => $cDuration,
                                        'has_bill' => (bool) $latestBill,
                                        'inv_no' => $invNumber ?: '—',
                                        'inv_date' => $invNumber ? ($invDate ?: '—') : '—',
                                        'inv_amount' => $invNumber ? ('PKR ' . number_format($invAmount, 2)) : '—',
                                        'inv_status' => $invNumber ? ucfirst($invStatus) : 'Not Created',
                                        'inv_status_key' => $invStatus,
                                        'create_bill_url' => $createBillUrl,
                                        'bill_view_url' => $billViewUrl,
                                        'bill_edit_url' => $billEditUrl,
                                        'show_url' => $isWon
                                            ? route('tenders.award-documents', ['tender' => $tender->id, 'tab' => (!empty($tender->contract_no) || $tender->hasContractDocument()) ? 'contract-details' : 'loi'])
                                            : route('tenders.bidding-prep', $tender),
                                        'print_url' => $isWon
                                            ? route('tenders.award-documents.print', ['tender' => $tender->id, 'tab' => (!empty($tender->contract_no) || $tender->hasContractDocument()) ? 'contract-details' : 'award-letter'])
                                            : route('tenders.download-document', ['tender' => $tender->id, 'type' => 'document', 'inline' => 1]),
                                        'docs' => array_values(array_filter([
                                            !empty($tender->document_path) ? [
                                                'name' => 'Tender Document',
                                                'form_url' => route('tenders.bidding-prep', $tender),
                                                'view_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'document', 'inline' => 1]),
                                                'download_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'document']),
                                            ] : null,
                                            !empty($tender->tender_fee_receipt_file) ? [
                                                'name' => 'Tender Fee Receipt',
                                                'form_url' => route('tenders.bidding-prep', $tender),
                                                'view_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'fee_receipt', 'inline' => 1]),
                                                'download_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'fee_receipt']),
                                            ] : null,
                                            ($tender->hasBidSecurityDocument() || !empty($tender->bid_security_instrument_no)) ? [
                                                'name' => 'Bid Security',
                                                'form_url' => route('tenders.bidding-prep', $tender),
                                                'view_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'bid_security', 'inline' => 1]),
                                                'download_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'bid_security']),
                                            ] : null,
                                            ($tender->hasLoiDocument() || (bool) $tender->has_letter_of_intent) ? [
                                                'name' => 'Letter of Intent',
                                                'form_url' => route('tenders.award-documents', ['tender' => $tender->id, 'tab' => 'loi']),
                                                'view_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'loi', 'inline' => 1]),
                                                'download_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'loi']),
                                            ] : null,
                                            ($tender->hasPerformanceSecurityDocument() || $tender->isPerformanceSecurityPaid() || !empty($tender->performance_certificate_no)) ? [
                                                'name' => 'Performance Security',
                                                'form_url' => route('tenders.award-documents', ['tender' => $tender->id, 'tab' => 'performance-security']),
                                                'view_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'performance_security', 'inline' => 1]),
                                                'download_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'performance_security']),
                                            ] : null,
                                            ($tender->hasAwardLetterDocument() || (bool) $tender->has_award_letter) ? [
                                                'name' => 'Award Letter',
                                                'form_url' => route('tenders.award-documents', ['tender' => $tender->id, 'tab' => 'award-letter']),
                                                'view_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'award', 'inline' => 1]),
                                                'download_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'award']),
                                            ] : null,
                                            ($tender->hasContractDocument() || !empty($tender->contract_no)) ? [
                                                'name' => 'Contract Details',
                                                'form_url' => route('tenders.award-documents', ['tender' => $tender->id, 'tab' => 'contract-details']),
                                                'view_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'contract', 'inline' => 1]),
                                                'download_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'contract']),
                                            ] : null,
                                        ])),
                                    ];
                                    $trViewPayloads[$tender->id] = $trViewPayload;
                                    $trRemPayload = [
                                        'id' => $tender->id,
                                        'title' => $tender->title,
                                        'tender_no' => $tender->effective_tender_no,
                                        'department' => $tender->department ? $tender->department->name : '-',
                                        'submission_date' => $subDate ? $subDate->format('d M Y, h:i A') : 'Not Set',
                                        'submission_type' => $tender->isEpad() ? 'Online – EPADS' : 'Manual Submission',
                                        'is_closed' => $subDate ? $subDate->isPast() : false,
                                        'detail_url' => route('tenders.show', $tender),
                                        'open_url' => $isWon ? route('tenders.show', $tender) : route('tenders.bidding-prep', $tender),
                                    ];
                                @endphp
                                <tr>
                                    @if(Auth::check() && Auth::user()->isAdmin() && $tenders->count() > 0)
                                        <td class="erp-bulk-cell" style="display:none;">
                                            <input type="checkbox" class="erp-bulk-chk erp-bulk-row" value="{{ $tender->id }}">
                                        </td>
                                    @endif
                                    <!-- 1. S. No. (01, 02, 03) -->
                                    <td style="text-align: center; font-weight: 500;">
                                        {{ $rowNum }}
                                    </td>

                                    <!-- 2. Tender No. -->
                                    <td style="text-align: center;">
                                        <span class="tr-tender-link">
                                            {{ $tender->effective_tender_no }}
                                        </span>
                                        @if($tender->isEpad())
                                            <div style="margin-top:3px;">
                                                <span
                                                    style="padding:1px 6px; border-radius:4px; font-size:9.5px; font-weight:700; background:#ffe4e6; color:#9f1239;">EPADS</span>
                                            </div>
                                        @elseif($tender->status === 'draft')
                                            <div style="margin-top:3px;">
                                                <span
                                                    style="padding:1px 6px; border-radius:4px; font-size:9.5px; font-weight:700; background:#fef3c7; color:#b45309;">DRAFT</span>
                                            </div>
                                        @endif
                                    </td>

                                    <!-- 3. Reference Code -->
                                    <td style="text-align: center;">
                                        {{ $refDisplay }}
                                    </td>

                                    <!-- 4. Tender Title / Description -->
                                    <td style="text-align: center; line-height: 1.38;">
                                        <a href="{{ route('tenders.show', $tender) }}"
                                            style="color:#111111; text-decoration:none; display:block; font-weight:500;">
                                            {{ $tender->title }}
                                        </a>
                                    </td>

                                    <!-- 5. Department / Agency -->
                                    <td style="text-align: center; line-height: 1.35;">
                                        {{ $tender->department ? $tender->department->name : '-' }}
                                    </td>

                                    <!-- 6. Estimated Budget (PKR) -->
                                    <td style="text-align: center; font-weight: 500;">
                                        {{ $tender->budget ? number_format((float) $tender->budget, 0) : '-' }}
                                    </td>

                                    <!-- 7. Submission Date -->
                                    <td style="text-align: center; line-height: 1.35;">
                                        @if($subDate)
                                            <button type="button"
                                                    onclick='window.openTenderDeadlineReminder(@json($trRemPayload))'
                                                    title="View Tender Deadline Reminder"
                                                    style="background:transparent;border:none;padding:0;cursor:pointer;text-align:center;line-height:1.35;">
                                                <div style="color:#0B2863;font-weight:700;">{{ $subDate->format('d-M-Y') }}</div>
                                                <div style="font-size:11.5px; color:#374151;">{{ $subDate->format('h:i A') }}</div>
                                            </button>
                                        @else
                                            <span>-</span>
                                        @endif
                                    </td>

                                    <!-- 8. Interest Status -->
                                    <td style="text-align: center;">
                                        @if($tender->isNotInterested())
                                            <button type="button"
                                                onclick="openInterestModal('{{ $statusUrl }}', '{{ addslashes($tender->effective_tender_no) }}')"
                                                class="tr-status-pill tr-pill-not-interested">
                                                <svg width="14" height="14" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                <span>Not Interested</span>
                                            </button>
                                        @elseif($tender->isInterested())
                                            <button type="button"
                                                onclick="openInterestModal('{{ $statusUrl }}', '{{ addslashes($tender->effective_tender_no) }}')"
                                                class="tr-status-pill tr-pill-interested">
                                                <svg width="14" height="14" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                <span>Interested</span>
                                            </button>
                                        @else
                                            <button type="button"
                                                onclick="openInterestModal('{{ $statusUrl }}', '{{ addslashes($tender->effective_tender_no) }}')"
                                                class="tr-status-pill tr-pill-pending">
                                                <span>Select Interest</span>
                                            </button>
                                        @endif
                                    </td>

                                    <!-- 9. Action (Locked Circular Action Buttons: Green Eye, Yellow Edit, Red Delete) -->
                                    <td style="text-align: center;">
                                        <div class="tr-action-group">
                                            <button type="button" onclick="trOpenViewModal(this)"
                                                data-view='@json($trViewPayload)'
                                                class="tr-act-btn tr-act-view"
                                                title="View Tender / Contract Details">
                                                <i class="fa-solid fa-eye" style="font-size:13.5px;" aria-hidden="true"></i>
                                            </button>
                                            @if(Auth::check() && Auth::user()->isAdmin())
                                                <a href="{{ route('tenders.edit', $tender) }}" class="tr-act-btn tr-act-edit"
                                                    title="Edit Tender">
                                                    <i class="fa-solid fa-pen" style="font-size:13.5px;" aria-hidden="true"></i>
                                                </a>
                                                <button type="button"
                                                    onclick="openDeleteTenderModal('{{ route('tenders.destroy', $tender) }}', '{{ addslashes($tender->effective_tender_no) }}')"
                                                    class="tr-act-btn tr-act-delete" title="Delete Tender">
                                                    <i class="fa-solid fa-trash" style="font-size:13.5px;" aria-hidden="true"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td data-base-colspan="9" colspan="9" style="padding: 40px 16px; text-align: center; color: #4f6b95;">
                                        <div style="font-size: 14px; font-weight: 700; color: #0b2863;">No tenders found
                                        </div>
                                        <div style="font-size: 12px; margin-top: 4px;">Click "Create New Tender" to register
                                            your first tender.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Mobile & Tablet Responsive Cards (< 1120px) -->
                <div class="tr-mobile-cards">
                    @forelse($tenders as $index => $tender)
                        @php
                            $subDate = $tender->isEpad() ? ($tender->closing_date ?: $tender->submission_deadline) : $tender->submission_deadline;
                            $statusUrl = route('tenders.interest-status', $tender);
                            $rowNum = str_pad((string) ($tenders->firstItem() + $index), 2, '0', STR_PAD_LEFT);
                        @endphp
                        <div
                            style="border: 1.5px solid #E3F2FD; border-radius: 14px; padding: 14px; background: #ffffff; display: flex; flex-direction: column; gap: 10px;">
                            <div
                                style="display:flex; align-items:center; justify-content:space-between; gap:8px; flex-wrap:wrap;">
                                <div style="display:flex; align-items:center; gap:8px;">
                                    <span
                                        style="padding:2px 8px; border-radius:6px; background:#E3F2FD; color:#0866D9; font-size:11px; font-weight:700;">{{ $rowNum }}</span>
                                    <span class="tr-tender-link"
                                        style="font-size:13px;">{{ $tender->effective_tender_no }}</span>
                                </div>
                                <span style="font-size:12px; font-weight:700; color:#111111;">PKR
                                    {{ $tender->budget ? number_format((float) $tender->budget, 0) : '-' }}</span>
                            </div>

                            <div style="font-size:13.5px; font-weight:600; color:#111111;">{{ $tender->title }}</div>

                            <div
                                style="display:grid; grid-template-columns:1fr 1fr; gap:8px; background:#F8FBFF; border:1px solid #E3F2FD; border-radius:10px; padding:10px; font-size:12px;">
                                <div>
                                    <div style="font-size:10px; font-weight:700; color:#526c94;">
                                        Department</div>
                                    <div style="font-weight:600;">
                                        {{ $tender->department ? $tender->department->name : '-' }}</div>
                                </div>
                                <div>
                                    <div style="font-size:10px; font-weight:700; color:#526c94;">
                                        Submission</div>
                                    <div style="font-weight:600;">{{ $subDate ? $subDate->format('d-M-Y h:i A') : '-' }}
                                    </div>
                                </div>
                            </div>

                            <div
                                style="display:flex; align-items:center; justify-content:space-between; gap:8px; flex-wrap:wrap;">
                                <button type="button"
                                    onclick="openInterestModal('{{ $statusUrl }}', '{{ addslashes($tender->effective_tender_no) }}')"
                                    class="tr-status-pill {{ $tender->isNotInterested() ? 'tr-pill-not-interested' : ($tender->isInterested() ? 'tr-pill-interested' : 'tr-pill-pending') }}">
                                    <span>{{ $tender->isNotInterested() ? 'Not Interested' : ($tender->isInterested() ? 'Interested' : 'Select Interest') }}</span>
                                </button>

                                <div class="tr-action-group">
                                    @php $trMobPayload = $trViewPayloads[$tender->id] ?? []; @endphp
                                    <button type="button" onclick="trOpenViewModal(this)"
                                        data-view='@json($trMobPayload)'
                                        class="tr-act-btn tr-act-view" title="View"><i class="fa-solid fa-eye" style="font-size:13.5px;" aria-hidden="true"></i></button>
                                    @if(Auth::check() && Auth::user()->isAdmin())
                                        <a href="{{ route('tenders.edit', $tender) }}" class="tr-act-btn tr-act-edit"
                                            title="Edit"><i class="fa-solid fa-pen" style="font-size:13.5px;" aria-hidden="true"></i></a>
                                        <button type="button"
                                            onclick="openDeleteTenderModal('{{ route('tenders.destroy', $tender) }}', '{{ addslashes($tender->effective_tender_no) }}')"
                                            class="tr-act-btn tr-act-delete" title="Delete"><i class="fa-solid fa-trash" style="font-size:13.5px;" aria-hidden="true"></i></button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div style="text-align:center; padding: 28px; color: #4f6b95; font-size: 13px; font-weight: 600;">No
                            tenders found.</div>
                    @endforelse
                </div>

                <!-- 5. Table Footer Counter & Locked Pagination Bar -->
                <x-erp-pagination :paginator="$tenders" label="entries" />
            </div>

            <!-- ================================================================
                 MODULE 4: TENDER CALENDAR & DEADLINE TRACKER
                 ================================================================ -->
            <div class="tr-cal-card">
                <div class="tr-cal-topbar">
                    <div class="tr-cal-tab-group">
                        <div class="tr-cal-curved-tab">
                            <span class="tr-cal-tab-circle" aria-hidden="true">
                                <i class="fa-solid fa-calendar-days"></i>
                            </span>
                            <span>Tender Calendar &amp; Deadline Tracker</span>
                        </div>
                        <svg class="tr-cal-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"></path>
                        </svg>
                    </div>
                    <a href="{{ route('tenders.index') }}" class="tr-cal-viewall">
                        <span>View All Tenders</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <div class="tr-cal-body">
                    <!-- Left Panel: Monthly Calendar Grid -->
                    <div class="tr-cal-left">
                        <div class="tr-cal-nav">
                            <button type="button" id="calPrevBtn" class="tr-cal-nav-btn"
                                aria-label="Previous Month">&lsaquo;</button>
                            <span id="calMonthTitle" style="font-size:15px; font-weight:800; color:#0b2863;"></span>
                            <button type="button" id="calNextBtn" class="tr-cal-nav-btn"
                                aria-label="Next Month">&rsaquo;</button>
                        </div>
                        <div class="tr-cal-weekdays">
                            <span
                                class="is-wknd">Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span
                                class="is-wknd">Sat</span>
                        </div>
                        <div id="calDaysGrid" class="tr-cal-days"></div>
                    </div>

                    <!-- Right Panel: Upcoming Tender Deadlines Feed -->
                    <div class="tr-cal-right">
                        <div>
                            <div
                                style="display:flex;align-items:center;justify-content:space-between;gap:8px;padding: 12px 16px 8px 16px;border-bottom:1px solid #e7effa; background:#D6E7FA; ">
                                <div
                                    style="display:flex; align-items:center; gap:8px; font-size:14.5px; font-weight:800; color:#0b2863;">
                                    <i class="fa-solid fa-clock" style="font-size:14.5px;" aria-hidden="true"></i>
                                    <span>Upcoming Tender Deadlines</span>
                                </div>
                                <button type="button" id="calClearDateBtn" onclick="clearCalendarDateFilter()"
                                    style="display:none;background:#e0ecfe;border:none;color:#0866D9;font-size:11px;font-weight:700;padding:3px 9px;border-radius:6px;cursor:pointer;">Show
                                    All</button>
                            </div>
                            <div id="calDeadlinesFeed"></div>
                        </div>

                        <div class="tr-cal-legend">
                            <span><i class="tr-legend-dot" style="background:#dc2626;"></i>Overdue</span>
                            <span><i class="tr-legend-dot" style="background:#f59e0b;"></i>Due in 1–3 Days</span>
                            <span><i class="tr-legend-dot" style="background:#0866D9;"></i>Upcoming</span>
                            <span><i class="tr-legend-dot" style="background:#16a34a;"></i>Completed</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- =========================================================================
         MODULE 3: TENDER INTEREST SELECTION MODAL (Posts Interested / Not Interested)
         ========================================================================= -->
    <div id="interestSelectionModal" class="tr-modal-backdrop is-hidden" role="dialog" aria-modal="true"
        aria-labelledby="interestModalTitle">
        <div class="tr-interest-modal">
            <div class="tr-interest-head">
                <div style="display:flex; align-items:center; gap:8px; font-size:15px; font-weight:700;">
                    <i class="fa-solid fa-file-lines" style="font-size:16px;" aria-hidden="true"></i>
                    <span id="interestModalTitle">Tender Interest Selection</span>
                </div>
                <button type="button" onclick="closeInterestModal()"
                    style="background:none;border:none;color:#ffffff;font-size:20px;line-height:1;cursor:pointer;"
                    aria-label="Close modal">&times;</button>
            </div>

            <div class="tr-interest-body">
                <div
                    style="width:44px; height:44px; border-radius:9999px; background:#0866D9; color:#ffffff; display:inline-flex; align-items:center; justify-content:center; font-size:22px; font-weight:800; margin-bottom:10px;">
                    i</div>
                <div style="font-size:17px; font-weight:800; color:#0b2863;">Are You Interested in This Tender?</div>
                <div style="font-size:13px; color:#264579; margin-top:4px;">Please select your option to proceed: <span
                        id="interestTenderRef" style="font-weight:700;"></span></div>

                <div class="tr-interest-grid">
                    <!-- Interested -->
                    <form id="interestYesForm" method="POST" action="" style="margin:0;">
                        @csrf
                        <input type="hidden" name="status" value="interested">
                        <button type="submit" class="tr-choice-green">
                            <span
                                style="width:32px; height:32px; border-radius:9999px; background:#16a34a; color:#ffffff; display:inline-flex; align-items:center; justify-content:center;">
                                <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </span>
                            <span style="font-size:15px; font-weight:800; color:#15803d;">Interested</span>
                            <span style="font-size:12px; font-weight:600; color:#166534;">Continue to details</span>
                        </button>
                    </form>

                    <!-- Not Interested -->
                    <form id="interestNotForm" method="POST" action=""
                        data-confirm="Mark this tender as Not Interested?" data-confirm-variant="confirm" style="margin:0;">
                        @csrf
                        <input type="hidden" name="status" value="not_interested">
                        <button type="submit" class="tr-choice-red">
                            <span
                                style="width:32px; height:32px; border-radius:9999px; background:#dc2626; color:#ffffff; display:inline-flex; align-items:center; justify-content:center;">
                                <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </span>
                            <span style="font-size:15px; font-weight:800; color:#dc2626;">Not Interested</span>
                            <span style="font-size:12px; font-weight:600; color:#b91c1c;">Delete tender</span>
                        </button>
                    </form>
                </div>

                <div style="display:flex; justify-content:flex-end; margin-top:16px;">
                    <button type="button" onclick="closeInterestModal()"
                        style="padding:7px 14px; border-radius:8px; background:#eef4fc; border:1px solid #cbddf4; color:#0b2863; font-size:12.5px; font-weight:700; cursor:pointer;">
                        &times; Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =========================================================================
         MODULE 5: AUTOMATED TENDER DEADLINE REMINDER POPUP (Crimson Theme)
         ========================================================================= -->
    <div id="deadlineReminderModal" class="tr-modal-backdrop is-hidden" role="dialog" aria-modal="true"
        aria-labelledby="reminderModalTitle">
        <div class="tr-reminder-modal">
            <div class="tr-reminder-head">
                <div style="display:flex; align-items:center; gap:10px; font-size:18px; font-weight:800;">
                    <i class="fa-solid fa-clipboard-check" style="font-size:19px;" aria-hidden="true"></i>
                    <span id="reminderModalTitle">Tender Deadline Reminder</span>
                    <span id="remCounterBadge"
                        style="display:none;font-size:11px;font-weight:700;background:rgba(255,255,255,0.2);padding:2px 8px;border-radius:9999px;"></span>
                </div>
                <button type="button" onclick="dismissReminderModal()"
                    style="background:none;border:none;color:#ffffff;font-size:22px;line-height:1;cursor:pointer;"
                    aria-label="Close reminder">&times;</button>
            </div>

            <div style="padding: 20px 24px 22px;">
                <div style="display:flex; align-items:center; gap:16px;">
                    <div
                        style="width:68px; height:68px; border-radius:9999px; background:#fce7f3; display:flex; align-items:center; justify-content:center; flex-shrink:0; position:relative;">
                        <svg width="36" height="36" fill="none" viewBox="0 0 24 24">
                            <rect x="4" y="5" width="16" height="15" rx="2.5" fill="#ffffff" stroke="#9f1239"
                                stroke-width="1.8" />
                            <path d="M4 9.5h16" stroke="#9f1239" stroke-width="4" />
                            <circle cx="17.5" cy="17.5" r="4.5" fill="#9f1239" />
                            <path d="M15.8 17.5l1.1 1.1 2.2-2.2" stroke="#ffffff" stroke-width="1.6"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div>
                        <div style="font-size:20px; font-weight:800; color:#0f172a; line-height:1.2;">Your Tender
                            Submission Deadline is Approaching!</div>
                        <div style="font-size:13px; color:#334155; margin-top:4px;">Prepare and submit your tender
                            before the closing date.</div>
                    </div>
                </div>

                <div class="tr-reminder-summary">
                    <div style="display:grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap:12px;">
                        <div>
                            <div style="font-size:11.5px; color:#334155; font-weight:600;">Tender Title</div>
                            <div id="remTitle"
                                style="font-size:13.5px; font-weight:800; color:#0f172a; margin-top:2px;">-</div>
                        </div>
                        <div>
                            <div style="font-size:11.5px; color:#334155; font-weight:600;">Submission Date</div>
                            <div id="remDate" style="font-size:14px; font-weight:800; color:#9f1239; margin-top:2px;">-
                            </div>
                        </div>
                        <div>
                            <div style="font-size:11.5px; color:#334155; font-weight:600;">Department</div>
                            <div id="remDept" style="font-size:13.5px; font-weight:800; color:#0f172a; margin-top:2px;">
                                -</div>
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns: 1fr 2fr; gap:12px; margin-top:12px;">
                        <div>
                            <div style="font-size:11.5px; color:#334155; font-weight:600;">Tender No.</div>
                            <div id="remNo" style="font-size:14px; font-weight:800; color:#0f172a; margin-top:2px;">-
                            </div>
                        </div>
                        <div>
                            <div style="font-size:11.5px; color:#334155; font-weight:600;">Submission Type</div>
                            <div
                                style="display:flex;align-items:center;gap:6px;font-size:13.5px;font-weight:800;color:#0f172a;margin-top:2px;">
                                <svg width="16" height="16" fill="none" stroke="#475569" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9"
                                        d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <span id="remType">-</span>
                            </div>
                        </div>
                    </div>

                    <label
                        style="display:inline-flex; align-items:center; gap:8px; margin-top:14px; font-size:13px; font-weight:600; color:#0f172a; cursor:pointer;">
                        <input type="checkbox" id="remCheckbox" checked onchange="saveReminderPref()"
                            style="accent-color:#9f1239; width:16px; height:16px;">
                        <span>Remind me 1 day before</span>
                    </label>
                </div>

                <div
                    style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px; margin-top:18px;">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <a id="remViewBtn" href="#"
                            style="padding:9px 18px; border-radius:9px; border:1.5px solid #9f1239; background:#ffffff; color:#9f1239; font-size:13.5px; font-weight:800; text-decoration:none;">View
                            Details</a>
                        <a id="remOpenBtn" href="#"
                            style="padding:9px 20px; border-radius:9px; border:1.5px solid #9f1239; background:#9f1239; color:#ffffff; font-size:13.5px; font-weight:800; text-decoration:none;">Open
                            Tender</a>
                    </div>
                    <div
                        style="display:flex; align-items:center; gap:12px; font-size:13px; font-weight:700; color:#9f1239;">
                        <button type="button" onclick="dismissReminderModal()"
                            style="background:none;border:none;color:#9f1239;font-weight:700;cursor:pointer;">Dismiss</button>
                        <span style="color:#cbd5e1;">|</span>
                        <button type="button" onclick="snoozeReminderModal()"
                            style="background:none;border:none;color:#9f1239;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:4px;">
                            <i class="fa-solid fa-clock" style="font-size:13.5px;" aria-hidden="true"></i>
                            <span>Snooze</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- =========================================================================
         TENDER / CONTRACT DETAILS (VIEW) MODAL (Same as Tender & Contract Management)
         ========================================================================= -->
    <div id="trViewModal" class="tr-modal-backdrop is-hidden" role="dialog" aria-modal="true"
        onclick="if(event.target===this)this.classList.add('is-hidden')">
        <div class="tr-view-box">
            <div class="tr-view-head">
                <span style="display:inline-flex; align-items:center; gap:9px;">
                    <i class="fa-solid fa-eye" style="font-size:15px;" aria-hidden="true"></i>
                    <span>Tender / Contract Details (View)</span>
                </span>
                <div style="display:inline-flex; align-items:center; gap:8px;">
                    <a id="trVFullLink" href="#" style="height:31px; padding:0 12px; font-size:12px; border-radius:8px; background:#FFFFFF; color:#0B2863; font-weight:700; display:inline-flex; align-items:center; gap:5px; text-decoration:none;">
                        <i class="fa-solid fa-up-right-from-square" aria-hidden="true"></i>
                        <span>Full Details</span>
                    </a>
                    <button type="button" onclick="window.print()" style="height:31px; padding:0 12px; font-size:12px; border-radius:8px; background:#FFFFFF; color:#0B2863; font-weight:700; border:none; display:inline-flex; align-items:center; gap:5px; cursor:pointer;">
                        <i class="fa-solid fa-print" aria-hidden="true"></i>
                        <span>Print</span>
                    </button>
                    <a id="trVPdfLink" href="#" target="_blank" style="height:31px; padding:0 12px; font-size:12px; border-radius:8px; background:#DC2626; color:#FFFFFF; font-weight:700; display:inline-flex; align-items:center; gap:5px; text-decoration:none;">
                        <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                        <span>PDF</span>
                    </a>
                    <button type="button" onclick="document.getElementById('trViewModal').classList.add('is-hidden')" style="height:31px; padding:0 12px; font-size:12px; border-radius:8px; background:#FFFFFF; color:#0B2863; font-weight:700; border:none; display:inline-flex; align-items:center; gap:5px; cursor:pointer;">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                        <span>Close</span>
                    </button>
                </div>
            </div>

            <div class="tr-view-scroll">
                <div class="tr-view-strip">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <span style="width:36px; height:36px; border-radius:9px; background:#EFF6FF; color:#0866D9; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;"><i class="fa-solid fa-file-lines"></i></span>
                        <div>
                            <div style="font-size:11px; color:#64748B; font-weight:700;">Tender No.</div>
                            <div id="trVTenderNo" style="font-size:14.5px; color:#0B2863; font-weight:800;">—</div>
                        </div>
                    </div>
                    <div style="display:flex; align-items:center; gap:10px; border-left:1px solid #E2E8F0; padding-left:12px;">
                        <span style="width:36px; height:36px; border-radius:9px; background:#EFF6FF; color:#0866D9; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;"><i class="fa-solid fa-layer-group"></i></span>
                        <div>
                            <div style="font-size:11px; color:#64748B; font-weight:700;">Tender Description</div>
                            <div id="trVTitle" style="font-size:13px; color:#0F172A; font-weight:700;">—</div>
                        </div>
                    </div>
                    <div style="display:flex; align-items:center; gap:10px; border-left:1px solid #E2E8F0; padding-left:12px;">
                        <span style="width:36px; height:36px; border-radius:9px; background:#EFF6FF; color:#0866D9; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;"><i class="fa-solid fa-building-columns"></i></span>
                        <div>
                            <div style="font-size:11px; color:#64748B; font-weight:700;">Department / Organization</div>
                            <div id="trVDept" style="font-size:13px; color:#0F172A; font-weight:700;">—</div>
                        </div>
                    </div>
                    <div style="padding:7px 14px; border-radius:10px; background:#DCFCE7; border:1px solid #86EFAC; color:#15803D; font-weight:800; font-size:13px; display:inline-flex; align-items:center; gap:7px; white-space:nowrap;">
                        <i class="fa-solid fa-trophy"></i>
                        <span id="trVStatusText">Pending</span>
                    </div>
                </div>

                <div class="tr-view-grid">
                    <div class="tr-view-card">
                        <div class="tr-view-card-head"><i class="fa-solid fa-circle-info"></i><span>Key Information</span></div>
                        <table class="tr-view-kv">
                            <tbody>
                                <tr><td>Tender No.</td><td id="trVKvNo">—</td></tr>
                                <tr><td>Tender Description</td><td id="trVKvTitle">—</td></tr>
                                <tr><td>Department / Organization</td><td id="trVKvDept">—</td></tr>
                                <tr><td>Tender Type</td><td id="trVKvProc">—</td></tr>
                                <tr><td>Contract / Work Order Value</td><td id="trVKvAward">—</td></tr>
                                <tr><td>Tender Fee</td><td id="trVKvFee">—</td></tr>
                                <tr><td>Budget (PKR)</td><td id="trVKvBudget">—</td></tr>
                                <tr><td>Bid Security (CDR / PO)</td><td id="trVKvBidSec">—</td></tr>
                                <tr><td>Performance Security</td><td id="trVKvPerfSec">—</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div style="display:flex; flex-direction:column; gap:14px;">
                        <div class="tr-view-card">
                            <div class="tr-view-card-head"><i class="fa-solid fa-calendar-check"></i><span>Status &amp; Dates</span></div>
                            <table class="tr-view-kv">
                                <tbody>
                                    <tr><td>Tender Status</td><td id="trVKvStatus">—</td></tr>
                                    <tr><td>Award / LOI Date</td><td id="trVKvLoiDate">—</td></tr>
                                    <tr><td>Submission / Work Order Date</td><td id="trVKvWoDate">—</td></tr>
                                    <tr><td>Contract Start Date</td><td id="trVKvStartDate">—</td></tr>
                                    <tr><td>Contract End Date</td><td id="trVKvEndDate">—</td></tr>
                                    <tr><td>Contract Duration</td><td id="trVKvDuration">—</td></tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="tr-view-card">
                            <div class="tr-view-card-head"><i class="fa-solid fa-sack-dollar"></i><span>Tender Amounts (PKR)</span></div>
                            <div class="tr-view-mini-grid">
                                <div class="tr-view-mini">
                                    <div style="font-size:11px; color:#64748B; font-weight:700;">Tender Fee</div>
                                    <div id="trVMiniFee" style="font-size:14.5px; color:#0B2863; font-weight:800; margin-top:2px;">0.00</div>
                                </div>
                                <div class="tr-view-mini">
                                    <div style="font-size:11px; color:#64748B; font-weight:700;">Work Order / Award</div>
                                    <div id="trVMiniAward" style="font-size:14.5px; color:#0B2863; font-weight:800; margin-top:2px;">0.00</div>
                                </div>
                                <div class="tr-view-mini">
                                    <div style="font-size:11px; color:#64748B; font-weight:700;">Budget (PKR)</div>
                                    <div id="trVMiniBudget" style="font-size:14.5px; color:#0B2863; font-weight:800; margin-top:2px;">0.00</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tr-view-grid">
                    <div class="tr-view-card">
                        <div class="tr-view-card-head"><i class="fa-solid fa-paperclip"></i><span>Documents</span></div>
                        <div style="padding:10px;">
                            <table class="tr-table" style="min-width:0;">
                                <thead>
                                    <tr>
                                        <th style="white-space:nowrap;">Sr. No.</th>
                                        <th>Document Name</th>
                                        <th style="width:175px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="trVDocsBody"></tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tr-view-card">
                        <div class="tr-view-card-head"><i class="fa-solid fa-receipt"></i><span>Invoice / Billing Summary</span></div>
                        <div style="padding:10px;">
                            <table class="tr-table" style="min-width:0;">
                                <thead>
                                    <tr>
                                        <th>Invoice No.</th>
                                        <th>Invoice Date</th>
                                        <th>Invoice Amount (PKR)</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="trVInvBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- =========================================================================
         DELETE CONFIRMATION MODAL
         ========================================================================= -->
    <div id="deleteTenderModal" class="tr-modal-backdrop is-hidden" role="dialog" aria-modal="true">
        <div
            style="background:#ffffff; border-radius:16px; border:1px solid #cbddf4; box-shadow:0 20px 50px rgba(11,30,68,0.3); max-width:420px; width:100%; padding:22px;">
            <div style="display:flex; align-items:flex-start; gap:12px;">
                <div
                    style="width:40px; height:40px; border-radius:10px; background:#fee2e2; color:#dc2626; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <i class="fa-solid fa-trash" style="font-size:17px;" aria-hidden="true"></i>
                </div>
                <div>
                    <h3 style="font-size:16px; font-weight:800; color:#0b2863; margin:0;">Delete Tender</h3>
                    <p style="font-size:12.5px; color:#475569; margin:6px 0 0;">
                        Are you sure you want to delete tender <strong id="deleteTenderLabel"
                            style="color:#0b2863;"></strong>? This action cannot be undone.
                    </p>
                </div>
            </div>
            <div
                style="display:flex; align-items:center; justify-content:flex-end; gap:8px; padding-top:14px; margin-top:14px; border-top:1px solid #e2ecf8;">
                <button type="button" onclick="closeDeleteTenderModal()"
                    style="padding:8px 16px; font-size:12.5px; font-weight:700; color:#0b2863; background:#f1f5f9; border:none; border-radius:8px; cursor:pointer;">
                    Cancel
                </button>
                <form id="deleteTenderForm" method="POST" action="" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        style="padding:8px 16px; font-size:12.5px; font-weight:700; color:#ffffff; background:#dc2626; border:none; border-radius:8px; cursor:pointer;">
                        Yes, Delete Tender
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openDeleteTenderModal(actionUrl, tenderLabel) {
            const form = document.getElementById('deleteTenderForm');
            if (typeof window.openConfirmDeleteModal === 'function' && form) {
                form.action = actionUrl;
                window.openConfirmDeleteModal('Are you sure you want to delete this record?', function () {
                    form.submit();
                });
                return;
            }
            document.getElementById('deleteTenderForm').action = actionUrl;
            document.getElementById('deleteTenderLabel').textContent = tenderLabel || 'this tender';
            document.getElementById('deleteTenderModal').classList.remove('is-hidden');
        }
        function closeDeleteTenderModal() {
            document.getElementById('deleteTenderModal').classList.add('is-hidden');
        }

        function trOpenViewModal(btn) {
            var d = JSON.parse(btn.getAttribute('data-view') || '{}');
            document.getElementById('trVTenderNo').textContent = d.tender_no || '—';
            document.getElementById('trVTitle').textContent = d.title || '—';
            document.getElementById('trVDept').textContent = d.department || '—';
            document.getElementById('trVStatusText').textContent = d.status_label || 'Pending';
            document.getElementById('trVFullLink').href = d.show_url || '#';
            document.getElementById('trVPdfLink').href = d.print_url || '#';

            document.getElementById('trVKvNo').textContent = d.tender_no || '—';
            document.getElementById('trVKvTitle').textContent = d.title || '—';
            document.getElementById('trVKvDept').textContent = d.department || '—';
            document.getElementById('trVKvProc').textContent = d.procedure || '—';
            document.getElementById('trVKvAward').textContent = 'PKR ' + (d.award_val || '0.00');
            document.getElementById('trVKvFee').textContent = 'PKR ' + (d.tender_fee || '0.00') + ' (' + (d.tender_fee_status || 'No Fee') + ')';
            document.getElementById('trVKvBudget').textContent = 'PKR ' + (d.budget || '0.00');
            document.getElementById('trVKvBidSec').textContent = 'PKR ' + (d.bid_security || '0.00') + ' (' + (d.bid_security_status || '-') + ')';
            document.getElementById('trVKvPerfSec').textContent = 'PKR ' + (d.perf_security || '0.00') + ' (' + (d.perf_security_status || '-') + ')';

            document.getElementById('trVKvStatus').textContent = d.status_label || 'Pending';
            document.getElementById('trVKvLoiDate').textContent = d.loi_date || '—';
            document.getElementById('trVKvWoDate').textContent = d.wo_date || '—';
            document.getElementById('trVKvStartDate').textContent = d.start_date || '—';
            document.getElementById('trVKvEndDate').textContent = d.end_date || '—';
            document.getElementById('trVKvDuration').textContent = d.duration || '—';

            document.getElementById('trVMiniFee').textContent = d.tender_fee || '0.00';
            document.getElementById('trVMiniAward').textContent = d.award_val || '0.00';
            document.getElementById('trVMiniBudget').textContent = d.budget || '0.00';

            var docStyles = {
                'Tender Document': { bg: '#E0F2FE', border: '#38BDF8', color: '#0369A1', icon: 'fa-solid fa-file-lines' },
                'Tender Fee Receipt': { bg: '#CCFBF1', border: '#2DD4BF', color: '#0F766E', icon: 'fa-solid fa-receipt' },
                'Bid Security': { bg: '#DBEAFE', border: '#60A5FA', color: '#1D4ED8', icon: 'fa-solid fa-shield-halved' },
                'Performance Security': { bg: '#DCFCE7', border: '#4ADE80', color: '#15803D', icon: 'fa-solid fa-circle-check' },
                'Letter of Intent': { bg: '#FEF3C7', border: '#FBBF24', color: '#B45309', icon: 'fa-solid fa-file-signature' },
                'Award Letter': { bg: '#FCE7F3', border: '#F472B6', color: '#BE185D', icon: 'fa-solid fa-award' },
                'Contract Details': { bg: '#EDE9FE', border: '#A78BFA', color: '#5B21B6', icon: 'fa-solid fa-file-contract' }
            };
            var docsBody = document.getElementById('trVDocsBody');
            docsBody.innerHTML = '';
            var docList = d.docs || [];
            if (!docList.length) {
                docsBody.innerHTML = '<tr><td colspan="3" style="padding:14px; color:#64748B; font-weight:600;">No documents uploaded yet.</td></tr>';
            } else {
                docList.forEach(function (doc, idx) {
                    var st = docStyles[doc.name] || { bg: '#EFF6FF', border: '#93C5FD', color: '#0866D9', icon: 'fa-solid fa-file' };
                    var tr = document.createElement('tr');
                    tr.innerHTML = '<td>' + String(idx + 1).padStart(2, '0') + '</td>' +
                        '<td><a href="' + doc.view_url + '" target="_blank" title="Open ' + doc.name + ' Viewer" style="display:flex; width:100%; align-items:center; justify-content:center; gap:6px; padding:5px 12px; border-radius:6px; background:' + st.bg + '; border:1px solid ' + st.border + '; color:' + st.color + ' !important; font-size:11.5px; font-weight:700; font-style:normal !important; white-space:nowrap; text-decoration:none; box-sizing:border-box;"><i class="' + st.icon + '" style="color:' + st.color + ' !important;"></i><span style="color:' + st.color + ' !important; font-style:normal !important;">' + doc.name + '</span></a></td>' +
                        '<td><div style="display:inline-flex; gap:5px; justify-content:center;">' +
                        '<a href="' + doc.view_url + '" target="_blank" title="View Document" style="padding:3px 9px; border-radius:6px; background:#EFF6FF; border:1px solid #93C5FD; color:#1D4ED8; font-size:11px; font-weight:700; text-decoration:none;"><i class="fa-solid fa-eye"></i> View</a>' +
                        '<a href="' + doc.download_url + '" download style="padding:3px 9px; border-radius:6px; background:#ECFDF5; border:1px solid #86EFAC; color:#15803D; font-size:11px; font-weight:700; text-decoration:none;"><i class="fa-solid fa-download"></i></a>' +
                        '<a href="' + doc.form_url + '" title="Edit / Upload Document" style="padding:3px 8px; border-radius:6px; background:#FEF3C7; border:1px solid #FBBF24; color:#B45309; font-size:11px; font-weight:700; text-decoration:none;"><i class="fa-solid fa-pen"></i></a>' +
                        '</div></td>';
                    docsBody.appendChild(tr);
                });
            }

            var invBody = document.getElementById('trVInvBody');
            if (d.has_bill) {
                invBody.innerHTML = '<tr>' +
                    '<td style="font-weight:700; color:#0B2863;">#' + (d.inv_no || '—') + '</td>' +
                    '<td>' + (d.inv_date || '—') + '</td>' +
                    '<td style="font-weight:700;">' + (d.inv_amount || '—') + '</td>' +
                    '<td><span style="padding:3px 9px; border-radius:999px; background:#DCFCE7; color:#15803D; font-size:11px; font-weight:700;">' + (d.inv_status || 'Generated') + '</span></td>' +
                    '<td><div style="display:inline-flex; gap:5px; justify-content:center;">' +
                    '<a href="' + d.bill_view_url + '" style="padding:3px 9px; border-radius:6px; background:#EFF6FF; border:1px solid #93C5FD; color:#1D4ED8; font-size:11px; font-weight:700; text-decoration:none;"><i class="fa-solid fa-eye"></i> View</a>' +
                    '<a href="' + d.bill_edit_url + '" style="padding:3px 9px; border-radius:6px; background:#FEF3C7; border:1px solid #FBBF24; color:#B45309; font-size:11px; font-weight:700; text-decoration:none;"><i class="fa-solid fa-pen"></i> Edit Bill</a>' +
                    '</div></td>' +
                    '</tr>';
            } else {
                invBody.innerHTML = '<tr>' +
                    '<td colspan="4" style="padding:12px; color:#64748B; font-weight:600;">No standard bill created for this tender yet.</td>' +
                    '<td style="padding:12px;"><a href="' + (d.create_bill_url || '#') + '" style="display:inline-flex; align-items:center; gap:5px; padding:4px 10px; border-radius:6px; background:#EFF6FF; border:1px solid #93C5FD; color:#1D4ED8; font-size:11px; font-weight:700; text-decoration:none;"><i class="fa-solid fa-plus"></i> Create Bill</a></td>' +
                    '</tr>';
            }

            document.getElementById('trViewModal').classList.add('is-hidden');
            document.getElementById('trViewModal').classList.remove('is-hidden');
        }

        function openInterestModal(statusPostUrl, tenderNo) {
            document.getElementById('interestYesForm').action = statusPostUrl;
            document.getElementById('interestNotForm').action = statusPostUrl;
            document.getElementById('interestTenderRef').textContent = tenderNo ? '(' + tenderNo + ')' : '';
            document.getElementById('interestSelectionModal').classList.remove('is-hidden');
        }
        function closeInterestModal() {
            document.getElementById('interestSelectionModal').classList.add('is-hidden');
        }

        const calendarEvents = @json($calendarEvents);
        let calCursor = new Date();
        calCursor.setDate(1);
        let selectedCalDate = null;

        function classifyEventStatus(ev) {
            if (ev.is_done) return 'done';
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            const evDate = new Date(ev.date_iso + 'T00:00:00');
            const diffDays = Math.round((evDate - today) / 86400000);
            if (diffDays < 0) return 'overdue';
            if (diffDays <= 3) return 'urgent';
            return 'upcoming';
        }

        function toggleCalendarDateFilter(iso) {
            selectedCalDate = (selectedCalDate === iso) ? null : iso;
            renderCalendarTracker();
        }
        function clearCalendarDateFilter() {
            selectedCalDate = null;
            renderCalendarTracker();
        }

        function renderCalendarTracker() {
            const titleEl = document.getElementById('calMonthTitle');
            const gridEl = document.getElementById('calDaysGrid');
            const feedEl = document.getElementById('calDeadlinesFeed');
            const clearBtn = document.getElementById('calClearDateBtn');
            if (!titleEl || !gridEl || !feedEl) return;

            const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
            const year = calCursor.getFullYear();
            const month = calCursor.getMonth();
            titleEl.textContent = monthNames[month] + ' ' + year;

            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();

            const dayStatusMap = {};
            calendarEvents.forEach(ev => {
                dayStatusMap[ev.date_iso] = classifyEventStatus(ev);
            });

            let html = '';
            for (let i = 0; i < firstDay; i++) {
                html += '<div></div>';
            }
            for (let d = 1; d <= daysInMonth; d++) {
                const iso = year + '-' + String(month + 1).padStart(2, '0') + '-' + String(d).padStart(2, '0');
                const st = dayStatusMap[iso];
                const cls = (st ? ('is-' + st) : '') + (selectedCalDate === iso ? ' is-selected' : '');
                html += `<div class="tr-cal-day ${cls}" onclick="toggleCalendarDateFilter('${iso}')">${d}</div>`;
            }
            gridEl.innerHTML = html;

            const filteredList = selectedCalDate
                ? calendarEvents.filter(ev => ev.date_iso === selectedCalDate)
                : calendarEvents.slice(0, 4);

            if (clearBtn) clearBtn.style.display = selectedCalDate ? 'inline-block' : 'none';

            if (!filteredList.length) {
                feedEl.innerHTML = '<div style="padding:20px 0; text-align:center; font-size:12.5px; color:#526c94;">No scheduled submission or bid-opening deadlines found.</div>';
            } else {
                feedEl.innerHTML = filteredList.map(ev => {
                    const st = classifyEventStatus(ev);
                    const badgeCls = 'tr-badge-' + st;
                    return `
                        <div class="tr-deadline-row">
                            <div style="display:flex; align-items:center; gap:12px; min-width:0; flex:1;">
                                <span class="tr-date-badge ${badgeCls}">
                                    <i class="fa-solid fa-calendar-days" style="font-size:13.5px;" aria-hidden="true"></i>
                                    <span>${ev.date_human}</span>
                                </span>
                                <div style="min-width:0;">
                                    <div style="font-size:13px; font-weight:700; color:#0b2863; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${ev.type} – ${ev.title}</div>
                                    <div style="font-size:11.5px; color:#526c94;">${ev.dept}</div>
                                </div>
                            </div>
                            <div style="display:flex; align-items:center; gap:10px; flex-shrink:0;">
                                <span class="tr-date-badge ${badgeCls}" style="min-width:auto; justify-content:center; padding:4px 10px;">${ev.type}</span>
                                <a href="${ev.url}" style="color:#0b2863; display:inline-flex;" title="Open Tender">
                                    <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:14.5px;" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    `;
                }).join('');
            }
        }

        let urgentQueue = [];
        let urgentCursor = 0;

        function renderReminderItem(idx) {
            const ev = urgentQueue[idx];
            if (!ev) return;
            document.getElementById('remTitle').textContent = ev.title;
            document.getElementById('remDate').textContent = ev.date_human;
            document.getElementById('remDept').textContent = ev.dept;
            document.getElementById('remNo').textContent = ev.tender_no;
            document.getElementById('remType').textContent = ev.channel;
            document.getElementById('remViewBtn').href = ev.url;
            document.getElementById('remOpenBtn').href = ev.prep_url;
            const badge = document.getElementById('remCounterBadge');
            if (badge) {
                if (urgentQueue.length > 1) {
                    badge.textContent = `${idx + 1} of ${urgentQueue.length}`;
                    badge.style.display = 'inline-block';
                } else {
                    badge.style.display = 'none';
                }
            }
        }

        function saveReminderPref() {
            const cb = document.getElementById('remCheckbox');
            try { localStorage.setItem('tenderRemind1DayBefore', cb && cb.checked ? '1' : '0'); } catch (e) { }
        }

        function dismissReminderModal() {
            if (urgentCursor + 1 < urgentQueue.length) {
                urgentCursor++;
                renderReminderItem(urgentCursor);
                return;
            }
            document.getElementById('deadlineReminderModal').classList.add('is-hidden');
            try { sessionStorage.setItem('tenderReminderDismissed', '1'); } catch (e) { }
        }

        function snoozeReminderModal() {
            document.getElementById('deadlineReminderModal').classList.add('is-hidden');
            try { localStorage.setItem('tenderReminderSnoozeUntil', String(Date.now() + 4 * 3600 * 1000)); } catch (e) { }
        }

        function maybeShowDeadlineReminder() {
            try {
                if (sessionStorage.getItem('tenderReminderDismissed') === '1') return;
                const snoozeUntil = parseInt(localStorage.getItem('tenderReminderSnoozeUntil') || '0', 10);
                if (snoozeUntil && Date.now() < snoozeUntil) return;
                const pref = localStorage.getItem('tenderRemind1DayBefore');
                const cb = document.getElementById('remCheckbox');
                if (cb && pref !== null) cb.checked = (pref === '1');
            } catch (e) { }

            urgentQueue = calendarEvents.filter(ev => {
                if (ev.type !== 'Submission' || ev.is_done) return false;
                const st = classifyEventStatus(ev);
                return st === 'urgent' || st === 'overdue';
            });
            if (!urgentQueue.length) return;
            urgentCursor = 0;
            renderReminderItem(0);
            document.getElementById('deadlineReminderModal').classList.remove('is-hidden');
        }

        document.getElementById('calPrevBtn')?.addEventListener('click', () => {
            calCursor.setMonth(calCursor.getMonth() - 1);
            renderCalendarTracker();
        });
        document.getElementById('calNextBtn')?.addEventListener('click', () => {
            calCursor.setMonth(calCursor.getMonth() + 1);
            renderCalendarTracker();
        });

        function trToggleCSelect(id) {
            document.querySelectorAll('.tr-cselect.open').forEach(function (el) {
                if (el.id !== id) {
                    el.classList.remove('open');
                    var b = el.querySelector('.tr-cselect-btn');
                    if (b) b.setAttribute('aria-expanded', 'false');
                }
            });
            var wrap = document.getElementById(id);
            if (!wrap) return;
            var isOpen = wrap.classList.toggle('open');
            var btn = wrap.querySelector('.tr-cselect-btn');
            if (btn) btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }

        function trPickCSelect(dropId, inputId, labelId, val, text, optBtn) {
            var wrap = document.getElementById(dropId);
            document.getElementById(inputId).value = val;
            document.getElementById(labelId).textContent = text;
            if (wrap) {
                wrap.querySelectorAll('.tr-cselect-opt').forEach(function (o) { o.classList.remove('is-selected'); });
                if (optBtn) optBtn.classList.add('is-selected');
                wrap.classList.remove('open');
                var btn = wrap.querySelector('.tr-cselect-btn');
                if (btn) btn.setAttribute('aria-expanded', 'false');
            }
        }

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.tr-cselect')) {
                document.querySelectorAll('.tr-cselect.open').forEach(function (el) {
                    el.classList.remove('open');
                    var b = el.querySelector('.tr-cselect-btn');
                    if (b) b.setAttribute('aria-expanded', 'false');
                });
            }
        });

        window.addEventListener('DOMContentLoaded', () => {
            renderCalendarTracker();
            maybeShowDeadlineReminder();
        });
    </script>
</x-app-layout>