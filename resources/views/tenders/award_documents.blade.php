<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .ad-page,
        .ad-page * {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .ad-page {
            background: #F4F7FB;
            min-height: calc(100vh - 64px);
            padding: 18px 20px 40px;
        }
        .ad-container {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        /* Master Header Banner (Locked PDF Standard) */
        .ad-banner {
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
        .ad-banner-waves {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }
        .ad-banner-secretariat {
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
            .ad-banner-secretariat { display: block; }
        }
        .ad-banner-left {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 3;
            min-width: 0;
        }
        .ad-banner-icon {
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
        .ad-banner-divider {
            width: 1px;
            height: 44px;
            background: rgba(255, 255, 255, 0.35);
            margin: 0 16px;
            flex-shrink: 0;
        }
        .ad-title {
            margin: 0;
            font-size: 21px;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 27px;
            letter-spacing: -0.01em;
        }
        .ad-subtitle {
            margin: 2px 0 0;
            font-size: 13px;
            font-weight: 400;
            color: #E3F2FD;
            line-height: 18px;
        }
        .ad-banner-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
            position: relative;
            z-index: 3;
        }
        .ad-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 36px;
            padding: 0 15px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.45);
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.15s ease;
        }
        .ad-back-btn:hover { background: rgba(255, 255, 255, 0.28); }

        /* Locked Curved Tab Section Card (Master PDF Standard) */
        .ad-summary-card,
        .ad-panel {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.08);
        }
        .ad-curved-strip {
            background: #F5F8FE;
            border-bottom: 1.5px solid #C5DAF7;
            min-height: 48px;
            display: flex;
            align-items: stretch;
            justify-content: flex-start;
            gap: 8px;
            padding-right: 16px;
            flex-wrap: wrap;
        }
        .ad-curved-group {
            display: flex;
            align-items: stretch;
            min-width: 0;
            max-width: 100%;
        }
        .ad-curved-tab {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            padding: 7px 16px 7px 14px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 15px;
            font-weight: 700;
            line-height: 20px;
            white-space: nowrap;
        }
        .ad-curved-tab-wide {
            min-width: 245px;
        }
        .ad-curved-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #FFFFFF;
            color: #0866D9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 1px 4px rgba(0, 38, 100, 0.16);
        }
        .ad-curved-cap {
            width: 34px;
            height: auto;
            min-height: 48px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }
        .ad-curved-sub {
            display: flex;
            align-items: center;
            font-size: 12px;
            font-weight: 600;
            color: #334155;
            padding: 6px 0;
            min-width: 0;
        }
        .ad-summary-grid {
            display: grid;
            grid-template-columns: 0.9fr 1.1fr 1.6fr 1.1fr 0.78fr;
            gap: 12px;
            padding: 14px 16px;
            align-items: center;
        }
        @media (max-width: 980px) {
            .ad-summary-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 560px) {
            .ad-summary-grid { grid-template-columns: 1fr; }
        }
        .ad-sum-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding-right: 10px;
            border-right: 1px solid #E2E8F0;
        }
        .ad-sum-item:last-child { border-right: none; padding-right: 0; }
        .ad-sum-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #EEF4FF;
            color: #0052B4;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .ad-sum-label { font-size: 11px; font-weight: 700; color: #0B2863; }
        .ad-sum-val   { font-size: 12.5px; font-weight: 600; color: #1E293B; line-height: 1.3; }
        .ad-status-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border-radius: 10px;
            background: #F0FDF4;
            border: 1px solid #BBF7D0;
            color: #14532D;
            font-weight: 800;
            font-size: 13px;
        }
        .ad-status-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #DCFCE7;
            color: #16A34A;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* 4-TAB BAR (Always Visible) */
        .ad-tabs-tray {
            background: #FFFFFF;
            border: 1.5px solid #D8E4F8;
            border-radius: 13px;
            padding: 5px;
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.05);
            margin-bottom: 4px;
        }
        .ad-tabs-bar {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 8px;
        }
        @media (max-width: 900px) {
            .ad-tabs-bar { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 520px) {
            .ad-tabs-bar { grid-template-columns: 1fr; }
        }
        .ad-tab-btn {
            position: relative;
            height: 46px;
            border-radius: 10px;
            border: 1.5px solid #CBD5E1;
            background: #FFFFFF;
            color: #0B2863;
            font-size: 13.5px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .ad-tab-btn svg { flex-shrink: 0; }
        .ad-tab-loi-idle      { background: linear-gradient(180deg, #F8FBFF 0%, #EDF4FF 100%); border-color: #BFDBFE; color: #0B2863; }
        .ad-tab-loi-idle svg  { color: #0052B4; }
        .ad-tab-ps-idle       { background: linear-gradient(180deg, #F4FDF8 0%, #E8FAF0 100%); border-color: #A7F3D0; color: #064E3B; }
        .ad-tab-ps-idle svg   { color: #15803D; }
        .ad-tab-award-idle    { background: linear-gradient(180deg, #FFFDF7 0%, #FFF3E0 100%); border-color: #FED7AA; color: #7C2D12; }
        .ad-tab-award-idle svg{ color: #EA580C; }
        .ad-tab-contract-idle { background: linear-gradient(180deg, #FCF9FF 0%, #F3EBFF 100%); border-color: #DDD6FE; color: #4C1D95; }
        .ad-tab-contract-idle svg { color: #7E22CE; }

        .ad-tab-btn.active-loi,
        .ad-tab-btn.active-ps,
        .ad-tab-btn.active-award,
        .ad-tab-btn.active-contract {
            color: #FFFFFF;
        }
        .ad-tab-btn.active-loi svg,
        .ad-tab-btn.active-ps svg,
        .ad-tab-btn.active-award svg,
        .ad-tab-btn.active-contract svg {
            color: #FFFFFF;
        }
        .ad-tab-btn.active-loi::after,
        .ad-tab-btn.active-ps::after,
        .ad-tab-btn.active-award::after,
        .ad-tab-btn.active-contract::after {
            content: '';
            position: absolute;
            bottom: -9px;
            left: 50%;
            transform: translateX(-50%);
            border-left: 8px solid transparent;
            border-right: 8px solid transparent;
        }
        .ad-tab-btn.active-loi {
            background: linear-gradient(180deg, #0D8A38 0%, #046B27 100%);
            border-color: #03541E;
            box-shadow: 0 5px 14px rgba(4, 107, 39, 0.25);
        }
        .ad-tab-btn.active-loi::after { border-top: 8px solid #046B27; }
        .ad-tab-btn.active-ps {
            background: linear-gradient(180deg, #A50D38 0%, #83072A 100%);
            border-color: #6E0522;
            box-shadow: 0 5px 14px rgba(131, 7, 42, 0.25);
        }
        .ad-tab-btn.active-ps::after { border-top: 8px solid #83072A; }
        .ad-tab-btn.active-award {
            background: linear-gradient(180deg, #DB0B6B 0%, #B30656 100%);
            border-color: #930446;
            box-shadow: 0 5px 14px rgba(179, 6, 86, 0.25);
        }
        .ad-tab-btn.active-award::after { border-top: 8px solid #B30656; }
        .ad-tab-btn.active-contract {
            background: linear-gradient(180deg, #7E22CE 0%, #5B0F9E 100%);
            border-color: #4C0B85;
            box-shadow: 0 5px 14px rgba(91, 15, 158, 0.25);
        }
        .ad-tab-btn.active-contract::after { border-top: 8px solid #5B0F9E; }

        /* 2-Column Workspace */
        .ad-workspace {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(300px, 0.9fr);
            gap: 16px;
            align-items: start;
        }
        @media (max-width: 960px) {
            .ad-workspace { grid-template-columns: 1fr; }
        }
        .ad-panel-body {
            padding: 16px 18px;
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .ad-form-row-3 {
            display: grid;
            grid-template-columns: 1.25fr 1fr 0.9fr;
            gap: 12px;
        }
        .ad-form-row-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
        @media (max-width: 680px) {
            .ad-form-row-3, .ad-form-row-2 { grid-template-columns: 1fr; }
        }
        .ad-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #0B2863;
            margin-bottom: 5px;
        }
        .ad-req { color: #DC2626; }
        .ad-input,
        .ad-select,
        .ad-textarea {
            width: 100%;
            background: #FFFFFF;
            border: 1px solid #C5DAF4;
            border-radius: 8px;
            padding: 0 11px;
            font-size: 13px;
            font-weight: 600;
            color: #0F172A;
            outline: none;
        }
        .ad-input, .ad-select { height: 38px; }
        .ad-textarea { padding: 9px 11px; resize: vertical; }
        .ad-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' viewBox='0 0 24 24' stroke='%230B2863' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            padding-right: 30px;
        }

        /* Rich Text Toolbar & Editor */
        .ad-editor-wrap {
            border: 1px solid #C5DAF4;
            border-radius: 10px;
            overflow: hidden;
            background: #FFFFFF;
        }
        .ad-editor-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 4px;
            padding: 7px 10px;
            background: #F8FAFC;
            border-bottom: 1px solid #E2E8F0;
        }
        .ad-tb-btn {
            min-width: 28px;
            height: 28px;
            padding: 0 7px;
            border: 1px solid transparent;
            border-radius: 6px;
            background: transparent;
            color: #1E293B;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }
        .ad-tb-btn:hover { background: #E2E8F0; }
        .ad-editor-area {
            min-height: 270px;
            padding: 14px 16px;
            font-size: 13px;
            line-height: 1.55;
            color: #0F172A;
            outline: none;
        }

        /* Radio Type Pills */
        .ad-radio-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .ad-radio-pill {
            flex: 1;
            height: 38px;
            padding: 0 12px;
            border-radius: 8px;
            border: 1.5px solid #CBD5E1;
            background: #FFFFFF;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            cursor: pointer;
        }
        .ad-radio-pill.selected {
            background: #EFF6FF;
            border-color: #2563EB;
            color: #0B2863;
            font-weight: 700;
        }

        /* Right Summary KV List */
        .ad-detail-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 7px 0;
            border-bottom: 1px solid #F1F5F9;
            font-size: 12.5px;
        }
        .ad-detail-row:last-child { border-bottom: none; }
        .ad-detail-key { font-weight: 600; color: #475569; }
        .ad-detail-val { font-weight: 700; color: #0B2863; text-align: right; }
        .ad-badge-blue   { padding: 3px 9px; border-radius: 6px; background: #DBEAFE; color: #1E40AF; }
        .ad-badge-green  { padding: 3px 9px; border-radius: 6px; background: #DCFCE7; color: #166534; }
        .ad-badge-amber  { padding: 3px 9px; border-radius: 6px; background: #FEF3C7; color: #92400E; }
        .ad-badge-rose   { padding: 3px 9px; border-radius: 6px; background: #FCE7F3; color: #9D174D; }
        .ad-badge-purple { padding: 3px 9px; border-radius: 6px; background: #F3E8FF; color: #6B21A8; }

        /* Dropzone */
        .ad-dropzone {
            border: 1.5px dashed #93C5FD;
            border-radius: 10px;
            background: #F8FAFC;
            padding: 18px 14px;
            text-align: center;
            cursor: pointer;
            display: block;
        }
        .ad-dropzone:hover { background: #EFF6FF; }

        /* Right Action Footer */
        .ad-action-bar {
            display: grid;
            grid-template-columns: 0.95fr 1fr 1fr;
            gap: 8px;
        }
        .ad-btn-preview {
            height: 40px;
            border-radius: 10px;
            background: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            color: #0B2863;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
            transition: background 0.15s ease;
        }
        .ad-btn-preview:hover { background: #EFF6FF; }
        .ad-btn-save {
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(180deg, #008A20 0%, #006614 100%);
            border: 1.5px solid #22C55E;
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 0 10px;
            cursor: pointer;
            box-shadow: 0 3px 9px rgba(0, 102, 20, 0.25);
        }
        .ad-btn-save:hover { filter: brightness(1.06); }
        .ad-btn-print {
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(180deg, #C81414 0%, #8E0B0B 100%);
            border: 1.5px solid #EF4444;
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 0 10px;
            text-decoration: none;
            box-shadow: 0 3px 9px rgba(142, 11, 11, 0.25);
        }
        .ad-btn-print:hover { filter: brightness(1.06); }
        .ad-btn-sep {
            width: 1.5px;
            height: 19px;
            background: rgba(255, 255, 255, 0.72);
            border-radius: 1px;
            flex-shrink: 0;
        }

        /* Preview Modal */
        .ad-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 100;
            padding: 20px;
        }
        .ad-modal-backdrop.open { display: flex; }
        .ad-modal-card {
            width: 100%;
            max-width: 780px;
            max-height: 88vh;
            background: #FFFFFF;
            border-radius: 14px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 24px 48px rgba(15, 23, 42, 0.25);
        }
    </style>

    @php
        $vendorDisplay = $tender->company ? ($tender->company->company_name ?: $tender->company->name) : 'Al Madina Enterprises';
        $deptDisplay = $tender->department ? $tender->department->name : 'P&D Department, Govt. of Sindh';
        $tNo = $tender->effective_tender_no;
        $psRef = 'PS/' . $tNo;
        $loiRefDefault = old('letter_of_intent_ref', $tender->letter_of_intent_ref ?: ('LOI/' . $tNo));
        $loiDateDefault = old('letter_of_intent_date', optional($tender->letter_of_intent_date)->format('Y-m-d') ?: now()->format('Y-m-d'));
        $loiDueDefault = $tender->loi_response_due ? $tender->loi_response_due->format('d-M-Y') : \Carbon\Carbon::parse($loiDateDefault)->addDays(7)->format('d-M-Y');

        $defaultLoiBody = "<strong><u>Subject: Letter of Intent (LOI) &ndash; {$tender->title}</u></strong><br><br>"
            . "Dear Sir,<br><br>"
            . "This is to inform you that your bid for the subject tender has been found responsive and is hereby accepted in principle by the Procuring Agency.<br><br>"
            . "You are, therefore, requested to furnish the Performance Security (as per the tender conditions) within 07 (Seven) days of the issuance of this Letter of Intent, for the formal award of contract.<br><br>"
            . "The contract shall be issued upon receipt and verification of the required Performance Security.<br><br>"
            . "Yours faithfully,<br><br>"
            . "<strong>(Authorized Signatory)</strong><br>Procuring Department";

        $awardRefDefault = old('award_letter_ref', $tender->award_letter_ref ?: ('AWD/' . $tNo));
        $awardDateDefault = old('award_letter_date', optional($tender->award_letter_date)->format('Y-m-d') ?: now()->format('Y-m-d'));
        $awardStartDefault = old('award_start_date', optional($tender->award_start_date)->format('Y-m-d') ?: now()->addDays(6)->format('Y-m-d'));
        $awardDaysDefault = (int) old('award_completion_days', $tender->award_completion_days ?: 90);

        $defaultAwardBody = "<strong><u>Subject: Award of Contract &ndash; Tender No. {$tNo}</u></strong><br><br>"
            . "Dear Sir,<br><br>"
            . "Reference to your bid for the subject tender and the submission of the required Performance Security / Bank Guarantee, we are pleased to inform you that the contract for <strong>\"{$tender->title}\"</strong> is hereby awarded to <strong>M/s {$vendorDisplay}</strong>, on the terms and conditions as per the tender documents and your financial proposal.<br><br>"
            . "You are directed to commence the supply / execution of the work in accordance with the contract conditions and within the stipulated time.<br><br>"
            . "Please acknowledge receipt of this Award Letter.<br><br>"
            . "Yours faithfully,<br><br>"
            . "<strong>(Authorized Signatory)</strong><br>{$deptDisplay}";

        $psType = old('performance_security_type', $tender->performance_security_type ?: 'pay_order');
        $psAmount = (float) old('performance_security_amount', $tender->performance_security_amount ?: 0);
        $psDate = old('performance_security_date', optional($tender->performance_security_date)->format('Y-m-d') ?: now()->format('Y-m-d'));

        $contractNoDefault = old('contract_no', $tender->contract_no ?: ('CON/' . $tNo));
        $contractDateDefault = old('contract_date', optional($tender->contract_date)->format('Y-m-d') ?: now()->format('Y-m-d'));
        $contractValueDefault = old('contract_value', $tender->contract_value ?: ($tender->awarded_amount ?: ($tender->budget ?: 0)));
        $contractStartDefault = old('contract_commencement_date', optional($tender->contract_commencement_date)->format('Y-m-d') ?: $awardStartDefault);
        $contractEndDefault = old('contract_completion_date', optional($tender->contract_completion_date)->format('Y-m-d') ?: \Carbon\Carbon::parse($contractStartDefault)->addDays($awardDaysDefault)->format('Y-m-d'));
    @endphp

    <div class="ad-page">
        <div class="ad-container">

            {{-- TOP MASTER HEADER BANNER (Locked PDF Standard) --}}
            <div class="ad-banner">
                <svg class="ad-banner-waves" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5" fill-opacity="0.60" />
                    <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6" fill-opacity="0.45" />
                </svg>

                <div class="ad-banner-secretariat" aria-hidden="true">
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

                <div class="ad-banner-left">
                    <div class="ad-banner-icon" aria-hidden="true">
                        <svg width="32" height="32" viewBox="0 0 28 28" fill="none">
                            <path d="M6.5 4.5C6.5 3.67157 7.17157 3 8 3H16L21 8V22C21 22.8284 20.3284 23.5 19.5 23.5H8C7.17157 23.5 6.5 22.8284 6.5 22V4.5Z" fill="#FFFFFF" />
                            <path d="M16 3L21 8H17C16.4477 8 16 7.55228 16 7V3Z" fill="#FFE0B2" />
                            <rect x="9.5" y="10.5" width="7.5" height="1.8" rx="0.9" fill="#FF9800" />
                            <rect x="9.5" y="14" width="5.5" height="1.8" rx="0.9" fill="#FF9800" />
                            <rect x="9.5" y="17.5" width="4" height="1.8" rx="0.9" fill="#FF9800" />
                            <circle cx="19.5" cy="19.5" r="5" fill="#FFFFFF" stroke="#FF9800" stroke-width="1.5" />
                            <path d="M17.3 19.5L18.9 21.1L21.9 18.1" stroke="#FF9800" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div class="ad-banner-divider" aria-hidden="true"></div>
                    <div style="min-width: 0;">
                        <h1 class="ad-title">Award Documents (Tender: {{ $tNo }})</h1>
                        <p class="ad-subtitle">Create, manage and print official letters, performance security, and contract details for the awarded tender.</p>
                    </div>
                </div>

                <div class="ad-banner-actions">
                    <a href="{{ route('tenders.reports') }}" class="ad-back-btn">&larr; Back to Tender &amp; Contract Management</a>
                    <a href="{{ route('tenders.index') }}" class="ad-back-btn">Tender Register</a>
                </div>
            </div>

            @if(session('success'))
                <div style="background:#ECFDF5; border:1px solid #86EFAC; color:#14532D; padding:11px 16px; border-radius:10px; font-size:13px; font-weight:600;">
                    {{ session('success') }}
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div style="background:#FEF2F2; border:1px solid #FECACA; color:#991B1B; padding:11px 16px; border-radius:10px; font-size:12.5px; font-weight:600;">
                    <ul style="margin:0; padding-left:18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- TENDER INFORMATION SUMMARY STRIP --}}
            <div class="ad-summary-card">
                <div class="ad-curved-strip">
                    <div class="ad-curved-group">
                        <div class="ad-curved-tab ad-curved-tab-wide">
                            <span class="ad-curved-icon" aria-hidden="true">
                                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9.5"/><path d="M12 16v-4"/><circle cx="12" cy="8" r="0.8" fill="currentColor"/></svg>
                            </span>
                            <span>Tender Information</span>
                        </div>
                        <svg class="ad-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"></path>
                        </svg>
                    </div>
                </div>
                <div class="ad-summary-grid">
                    <div class="ad-sum-item">
                        <div class="ad-sum-icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4.5" width="18" height="16.5" rx="2.5"/><path d="M16 2.5v4M8 2.5v4M3 9.5h18"/></svg>
                        </div>
                        <div>
                            <div class="ad-sum-label">Tender No.</div>
                            <div class="ad-sum-val">{{ $tNo }}</div>
                        </div>
                    </div>

                    <div class="ad-sum-item">
                        <div class="ad-sum-icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2.5H6.5A2 2 0 0 0 4.5 4.5v15a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2V8z"/><polyline points="14 2.5 14 8 19.5 8"/><line x1="8.5" y1="13" x2="15.5" y2="13"/><line x1="8.5" y1="17" x2="13.5" y2="17"/></svg>
                        </div>
                        <div>
                            <div class="ad-sum-label">Reference Code</div>
                            <div class="ad-sum-val">{{ $tender->reference_no ?: $tNo }}</div>
                        </div>
                    </div>

                    <div class="ad-sum-item">
                        <div class="ad-sum-icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2.5 2 7.5 12 12.5 22 7.5 12 2.5"/><polyline points="2 12.5 12 17.5 22 12.5"/><polyline points="2 17.5 12 22.5 22 17.5"/></svg>
                        </div>
                        <div>
                            <div class="ad-sum-label">Tender Title / Description</div>
                            <div class="ad-sum-val">{{ Str::limit($tender->title, 55) }}</div>
                        </div>
                    </div>

                    <div class="ad-sum-item">
                        <div class="ad-sum-icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="1.5"/><path d="M9 21v-4h6v4M8 7.5h2M14 7.5h2M8 11.5h2M14 11.5h2"/></svg>
                        </div>
                        <div>
                            <div class="ad-sum-label">Department / Agency</div>
                            <div class="ad-sum-val">{{ $deptDisplay }}</div>
                        </div>
                    </div>

                    <div class="ad-status-pill">
                        <div class="ad-status-icon" aria-hidden="true">
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
                        </div>
                        <div>
                            <div style="font-size:10.5px; font-weight:700; color:#15803D;">Status</div>
                            <div style="color:#0F172A;">{{ $tender->isWon() ? 'Awarded' : ucfirst(str_replace('_', ' ', $tender->tender_outcome ?: $tender->status)) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 4 NAVIGATION TABS (ALWAYS VISIBLE) --}}
            <div class="ad-tabs-tray">
                <div class="ad-tabs-bar">
                    <button type="button" onclick="adSwitchTab('loi')" id="tabBtn-loi"
                            class="ad-tab-btn {{ $activeTab === 'loi' ? 'active-loi' : 'ad-tab-loi-idle' }}">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="8.5" r="5.5"/>
                            <path d="M12 6v2.5l1.5 1"/>
                            <path d="M8.5 13.5 7 21l5-2.5L17 21l-1.5-7.5"/>
                        </svg>
                        <span>Letter of Intent (LOI)</span>
                    </button>
                    <button type="button" onclick="adSwitchTab('performance-security')" id="tabBtn-performance-security"
                            class="ad-tab-btn {{ $activeTab === 'performance-security' ? 'active-ps' : 'ad-tab-ps-idle' }}">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 2.5 4.5 5.5v6c0 5.1 3.3 9.7 7.5 10.9 4.2-1.2 7.5-5.8 7.5-10.9v-6L12 2.5z"/>
                            <path d="m9 12 2.2 2.2 4-4.2"/>
                        </svg>
                        <span>Performance Security</span>
                    </button>
                    <button type="button" onclick="adSwitchTab('award-letter')" id="tabBtn-award-letter"
                            class="ad-tab-btn {{ $activeTab === 'award-letter' ? 'active-award' : 'ad-tab-award-idle' }}">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                            <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                            <path d="M7 21h10"/>
                            <path d="M12 15v6"/>
                            <path d="M17.5 3h-11v6.5a5.5 5.5 0 0 0 11 0V3z"/>
                        </svg>
                        <span>Award Letter</span>
                    </button>
                    <button type="button" onclick="adSwitchTab('contract-details')" id="tabBtn-contract-details"
                            class="ad-tab-btn {{ $activeTab === 'contract-details' ? 'active-contract' : 'ad-tab-contract-idle' }}">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 2.5H6a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8.5L14 2.5z"/>
                            <path d="M14 2.5v6h6"/>
                            <path d="M8 10.5h3.5M8 14h3.5"/>
                            <path d="m14.5 18.5 4.2-4.2a1.3 1.3 0 0 1 1.8 1.8l-4.2 4.2-2.4.6.6-2.4z"/>
                        </svg>
                        <span>Contract Details</span>
                    </button>
                </div>
            </div>

            {{-- ======================================================== --}}
            {{-- TAB 1: LETTER OF INTENT (LOI)                             --}}
            {{-- ======================================================== --}}
            <div id="tabPane-loi" style="display: {{ $activeTab === 'loi' ? 'block' : 'none' }};">
                <form method="POST" action="{{ route('tenders.award-documents.loi', $tender) }}" enctype="multipart/form-data" onsubmit="document.getElementById('loiBodyHidden').value = document.getElementById('loiEditor').innerHTML;">
                    @csrf
                    <div class="ad-workspace">
                        <div class="ad-panel">
                            <div class="ad-curved-strip">
                                <div class="ad-curved-group">
                                    <div class="ad-curved-tab">
                                        <span class="ad-curved-icon" aria-hidden="true">
                                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8.5" r="5.5"/><path d="M8.5 13.5 7 21l5-2.5L17 21l-1.5-7.5"/></svg>
                                        </span>
                                        <span>Letter of Intent (LOI)</span>
                                    </div>
                                    <svg class="ad-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                        <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"></path>
                                    </svg>
                                </div>
                                <div class="ad-curved-sub">Generate and print Letter of Intent (LOI) for the successful bidder.</div>
                            </div>

                            <div class="ad-panel-body">
                                <div class="ad-form-row-3">
                                    <div>
                                        <label class="ad-label">To (Company Name) <span class="ad-req">*</span></label>
                                        <select name="loi_company_id" id="loiCompanySelect" class="ad-select" onchange="document.getElementById('loiVendorSummary').textContent = this.options[this.selectedIndex].text;">
                                            @foreach($companies as $comp)
                                                @php $cName = $comp->company_name ?: $comp->name; @endphp
                                                <option value="{{ $comp->id }}" {{ (int) old('loi_company_id', $tender->loi_company_id ?: $tender->company_id) === (int) $comp->id ? 'selected' : '' }}>
                                                    {{ $cName }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="ad-label">Letter No. <span class="ad-req">*</span></label>
                                        <input type="text" name="letter_of_intent_ref" value="{{ $loiRefDefault }}" class="ad-input" required>
                                    </div>
                                    <div>
                                        <label class="ad-label">Date <span class="ad-req">*</span></label>
                                        <input type="date" name="letter_of_intent_date" id="loiDateInput" value="{{ $loiDateDefault }}" class="ad-input" required onchange="adUpdateLoiDates(this.value)">
                                    </div>
                                </div>

                                <div>
                                    <label class="ad-label">Subject <span class="ad-req">*</span></label>
                                    <input type="text" name="loi_subject" value="{{ old('loi_subject', $tender->loi_subject ?: ('Letter of Intent (LOI) — ' . $tender->title)) }}" class="ad-input" required>
                                </div>

                                <div class="ad-editor-wrap">
                                    <div class="ad-editor-toolbar">
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('bold')" title="Bold"><b>B</b></button>
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('italic')" title="Italic"><i>I</i></button>
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('underline')" title="Underline"><u>U</u></button>
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('justifyLeft')">Left</button>
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('justifyCenter')">Center</button>
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('justifyRight')">Right</button>
                                    </div>
                                    <div id="loiEditor" class="ad-editor-area" contenteditable="true">{!! old('loi_body', $tender->loi_body ?: $defaultLoiBody) !!}</div>
                                    <textarea name="loi_body" id="loiBodyHidden" style="display:none;"></textarea>
                                </div>
                            </div>
                        </div>

                        <div style="display:flex; flex-direction:column; gap:14px;">
                            <div class="ad-panel">
                                <div class="ad-curved-strip">
                                    <div class="ad-curved-group">
                                        <div class="ad-curved-tab">
                                            <span class="ad-curved-icon" aria-hidden="true">
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2.5H6a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8.5L14 2.5z"/><polyline points="14 2.5 14 8.5 20 8.5"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/></svg>
                                            </span>
                                            <span>Letter Details</span>
                                        </div>
                                        <svg class="ad-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ad-panel-body" style="gap:4px; padding:12px 15px;">
                                    <div class="ad-detail-row"><span class="ad-detail-key">Letter Type</span><span class="ad-detail-val ad-badge-blue">Letter of Intent (LOI)</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Tender No.</span><span class="ad-detail-val">{{ $tNo }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Awarded Vendor</span><span class="ad-detail-val" id="loiVendorSummary">{{ $tender->loiCompany ? ($tender->loiCompany->company_name ?: $tender->loiCompany->name) : $vendorDisplay }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Issue Date</span><span class="ad-detail-val" id="loiIssueSummary">{{ \Carbon\Carbon::parse($loiDateDefault)->format('d-M-Y') }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Response Due (Security)</span><span class="ad-detail-val ad-badge-amber" id="loiDueSummary">{{ $loiDueDefault }} (7 Days)</span></div>
                                </div>
                            </div>

                            <div class="ad-panel">
                                <div class="ad-curved-strip">
                                    <div class="ad-curved-group">
                                        <div class="ad-curved-tab">
                                            <span class="ad-curved-icon" aria-hidden="true">
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                                            </span>
                                            <span>Attachments (Optional)</span>
                                        </div>
                                        <svg class="ad-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ad-panel-body" style="padding:12px 15px;">
                                    <label class="ad-dropzone">
                                        <input type="file" name="letter_of_intent_file" style="display:none;" onchange="document.getElementById('loiFileTxt').textContent = this.files[0] ? this.files[0].name : ''">
                                        <div style="font-size:12.5px; font-weight:700; color:#1565C0;">Drag &amp; drop files here or Click to Upload</div>
                                        <div id="loiFileTxt" style="font-size:11px; color:#64748B; margin-top:4px;">{{ $tender->letter_of_intent_file ? basename($tender->letter_of_intent_file) : 'Supports PDF, DOCX, JPG, PNG (Max 10 MB)' }}</div>
                                    </label>
                                </div>
                            </div>

                            <div class="ad-action-bar">
                                <button type="button" class="ad-btn-preview" onclick="adOpenPreview('Letter of Intent (LOI)', document.getElementById('loiEditor').innerHTML)">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <span>Preview</span>
                                </button>
                                <button type="submit" class="ad-btn-save" title="Save Record">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7l-4-4zm-5 16a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5zm3-10H6V5h9v4z"/></svg>
                                    <span class="ad-btn-sep" aria-hidden="true"></span>
                                    <span>Save</span>
                                </button>
                                <a href="{{ route('tenders.award-documents.print', ['tender' => $tender->id, 'tab' => 'loi']) }}" target="_blank" class="ad-btn-print" title="Print / Download PDF">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 2h8l5 5v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1z" fill="#FFFFFF"/><path d="M14 2v5h5" fill="#FECACA"/><path d="M9.5 13.5c1-2.5 2.5-4 2.5-5.5s-.8-1-1 0c-.3 1.3.5 3.3 2.5 4.5 1.3.8 2.8.8 2.8 0s-1.5-.8-3.3 0c-2 .8-4.5 2-3.5 1z" stroke="#B91C1C" stroke-width="1.2" stroke-linecap="round"/><rect x="6.5" y="15.5" width="11" height="5" rx="1" fill="#B91C1C"/><text x="12" y="19.3" text-anchor="middle" font-size="4.4" font-weight="800" fill="#FFFFFF" font-family="Arial,sans-serif">PDF</text></svg>
                                    <span class="ad-btn-sep" aria-hidden="true"></span>
                                    <span>PDF</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- ======================================================== --}}
            {{-- TAB 2: PERFORMANCE SECURITY                               --}}
            {{-- ======================================================== --}}
            <div id="tabPane-performance-security" style="display: {{ $activeTab === 'performance-security' ? 'block' : 'none' }};">
                <form method="POST" action="{{ route('tenders.award-documents.ps', $tender) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="ad-workspace">
                        <div class="ad-panel">
                            <div class="ad-curved-strip">
                                <div class="ad-curved-group">
                                    <div class="ad-curved-tab">
                                        <span class="ad-curved-icon" aria-hidden="true">
                                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.5 4.5 5.5v6c0 5.1 3.3 9.7 7.5 10.9 4.2-1.2 7.5-5.8 7.5-10.9v-6L12 2.5z"/><path d="m9 12 2.2 2.2 4-4.2"/></svg>
                                        </span>
                                        <span>Performance Security</span>
                                    </div>
                                    <svg class="ad-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                        <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"></path>
                                    </svg>
                                </div>
                                <div class="ad-curved-sub">Record the Pay Order or Bank Guarantee details for Performance Security.</div>
                            </div>

                            <div class="ad-panel-body">
                                <div class="ad-form-row-3">
                                    <div>
                                        <label class="ad-label">Security Type <span class="ad-req">*</span></label>
                                        <div class="ad-radio-group">
                                            <label class="ad-radio-pill {{ $psType === 'pay_order' ? 'selected' : '' }}" id="psRadioPO">
                                                <input type="radio" name="performance_security_type" value="pay_order" {{ $psType === 'pay_order' ? 'checked' : '' }} onchange="adTogglePsType('pay_order')">
                                                <span>Pay Order</span>
                                            </label>
                                            <label class="ad-radio-pill {{ $psType === 'bank_guarantee' ? 'selected' : '' }}" id="psRadioBG">
                                                <input type="radio" name="performance_security_type" value="bank_guarantee" {{ $psType === 'bank_guarantee' ? 'checked' : '' }} onchange="adTogglePsType('bank_guarantee')">
                                                <span>Bank Guarantee</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="ad-label" id="psNoLabel">{{ $psType === 'bank_guarantee' ? 'Guarantee No.' : 'Pay Order No.' }} <span class="ad-req">*</span></label>
                                        <input type="text" name="performance_certificate_no" value="{{ old('performance_certificate_no', $tender->performance_certificate_no ?: ('PO-' . rand(100000, 999999))) }}" class="ad-input" required>
                                    </div>
                                    <div>
                                        <label class="ad-label" id="psDateLabel">{{ $psType === 'bank_guarantee' ? 'Issue Date' : 'Pay Order Date' }} <span class="ad-req">*</span></label>
                                        <input type="date" name="performance_security_date" value="{{ $psDate }}" class="ad-input" required>
                                    </div>
                                </div>

                                <div class="ad-form-row-3">
                                    <div>
                                        <label class="ad-label">Issuing Bank <span class="ad-req">*</span></label>
                                        <select name="performance_security_bank" class="ad-select" required>
                                            @php $savedBank = old('performance_security_bank', $tender->performance_security_bank ?: 'Habib Bank Limited (HBL)'); @endphp
                                            @foreach(['Habib Bank Limited (HBL)', 'National Bank of Pakistan (NBP)', 'Meezan Bank Limited', 'MCB Bank Limited', 'United Bank Limited (UBL)', 'Allied Bank Limited (ABL)', 'Bank Alfalah Limited', 'Askari Bank Limited'] as $bankName)
                                                <option value="{{ $bankName }}" {{ $savedBank === $bankName ? 'selected' : '' }}>{{ $bankName }}</option>
                                            @endforeach
                                            @foreach($bankAccounts as $acct)
                                                @if(!in_array($acct->bank_name, ['Habib Bank Limited (HBL)', 'National Bank of Pakistan (NBP)', 'Meezan Bank Limited', 'MCB Bank Limited', 'United Bank Limited (UBL)', 'Allied Bank Limited (ABL)', 'Bank Alfalah Limited', 'Askari Bank Limited'], true))
                                                    <option value="{{ $acct->bank_name }}" {{ $savedBank === $acct->bank_name ? 'selected' : '' }}>{{ $acct->bank_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="ad-label">Branch <span class="ad-req">*</span></label>
                                        <input type="text" name="performance_security_branch" value="{{ old('performance_security_branch', $tender->performance_security_branch ?: 'Main Branch, Karachi') }}" class="ad-input" required>
                                    </div>
                                    <div>
                                        <label class="ad-label">Amount (PKR) <span class="ad-req">*</span></label>
                                        <input type="number" step="0.01" name="performance_security_amount" id="psAmountInput" value="{{ $psAmount }}" class="ad-input" required oninput="document.getElementById('psAmountSummary').textContent = 'PKR ' + (parseFloat(this.value) || 0).toLocaleString('en-US');">
                                    </div>
                                </div>

                                <div id="psExpiryWrap" style="display: {{ $psType === 'bank_guarantee' ? 'block' : 'none' }};">
                                    <label class="ad-label">Bank Guarantee Expiry Date <span class="ad-req">*</span></label>
                                    <input type="date" name="performance_security_expiry_date" value="{{ old('performance_security_expiry_date', optional($tender->performance_security_expiry_date)->format('Y-m-d')) }}" class="ad-input">
                                </div>

                                <div>
                                    <label class="ad-label">In Favour of (Beneficiary) <span class="ad-req">*</span></label>
                                    <input type="text" name="performance_security_beneficiary" value="{{ old('performance_security_beneficiary', $tender->performance_security_beneficiary ?: $deptDisplay) }}" class="ad-input" required>
                                </div>

                                <div>
                                    <label class="ad-label">Remarks (Optional)</label>
                                    <textarea name="performance_security_remarks" rows="2" placeholder="e.g. Performance Security against Tender No. {{ $tNo }}..." class="ad-textarea">{{ old('performance_security_remarks', $tender->performance_security_remarks) }}</textarea>
                                </div>

                                <div>
                                    <label class="ad-label">Attachment (Pay Order / Bank Guarantee Scan) <span class="ad-req">*</span></label>
                                    <label class="ad-dropzone">
                                        <input type="file" name="performance_security_file" style="display:none;" onchange="document.getElementById('psFileTxt').textContent = this.files[0] ? this.files[0].name : ''">
                                        <div style="font-size:12.5px; font-weight:700; color:#1565C0;">Drag &amp; drop Pay Order here or Click to Upload</div>
                                        <div id="psFileTxt" style="font-size:11px; color:#64748B; margin-top:4px;">{{ $tender->performance_security_file ? basename($tender->performance_security_file) : 'Supports PDF, JPG, PNG (Max 10 MB)' }}</div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div style="display:flex; flex-direction:column; gap:14px;">
                            <div class="ad-panel">
                                <div class="ad-curved-strip">
                                    <div class="ad-curved-group">
                                        <div class="ad-curved-tab">
                                            <span class="ad-curved-icon" aria-hidden="true">
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.5 4.5 5.5v6c0 5.1 3.3 9.7 7.5 10.9 4.2-1.2 7.5-5.8 7.5-10.9v-6L12 2.5z"/><path d="m9 12 2.2 2.2 4-4.2"/></svg>
                                            </span>
                                            <span>Security Details</span>
                                        </div>
                                        <svg class="ad-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ad-panel-body" style="gap:4px; padding:12px 15px;">
                                    <div class="ad-detail-row"><span class="ad-detail-key">Security Type</span><span class="ad-detail-val ad-badge-blue" id="psTypeSummary">{{ $psType === 'bank_guarantee' ? 'Bank Guarantee' : 'Pay Order' }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Security Reference</span><span class="ad-detail-val">{{ $psRef }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Tender No.</span><span class="ad-detail-val">{{ $tNo }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Awarded Vendor</span><span class="ad-detail-val">{{ $vendorDisplay }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Security Amount</span><span class="ad-detail-val ad-badge-green" id="psAmountSummary">PKR {{ number_format($psAmount, 0) }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Response Due</span><span class="ad-detail-val ad-badge-amber">{{ $loiDueDefault }} (7 Days)</span></div>
                                </div>
                            </div>

                            <div class="ad-action-bar">
                                <button type="button" class="ad-btn-preview" onclick="adOpenPreview('Performance Security Details', '<p><strong>Security Reference:</strong> {{ $psRef }}</p><p><strong>Type:</strong> ' + document.getElementById('psTypeSummary').textContent + '</p><p><strong>Amount:</strong> ' + document.getElementById('psAmountSummary').textContent + '</p><p><strong>Beneficiary:</strong> {{ e($tender->performance_security_beneficiary ?: $deptDisplay) }}</p>')">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <span>Preview</span>
                                </button>
                                <button type="submit" class="ad-btn-save" title="Save Details">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7l-4-4zm-5 16a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5zm3-10H6V5h9v4z"/></svg>
                                    <span class="ad-btn-sep" aria-hidden="true"></span>
                                    <span>Save</span>
                                </button>
                                <a href="{{ route('tenders.award-documents.print', ['tender' => $tender->id, 'tab' => 'performance-security']) }}" target="_blank" class="ad-btn-print" title="Print / Download PDF">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 2h8l5 5v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1z" fill="#FFFFFF"/><path d="M14 2v5h5" fill="#FECACA"/><path d="M9.5 13.5c1-2.5 2.5-4 2.5-5.5s-.8-1-1 0c-.3 1.3.5 3.3 2.5 4.5 1.3.8 2.8.8 2.8 0s-1.5-.8-3.3 0c-2 .8-4.5 2-3.5 1z" stroke="#B91C1C" stroke-width="1.2" stroke-linecap="round"/><rect x="6.5" y="15.5" width="11" height="5" rx="1" fill="#B91C1C"/><text x="12" y="19.3" text-anchor="middle" font-size="4.4" font-weight="800" fill="#FFFFFF" font-family="Arial,sans-serif">PDF</text></svg>
                                    <span class="ad-btn-sep" aria-hidden="true"></span>
                                    <span>PDF</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- ======================================================== --}}
            {{-- TAB 3: AWARD LETTER                                       --}}
            {{-- ======================================================== --}}
            <div id="tabPane-award-letter" style="display: {{ $activeTab === 'award-letter' ? 'block' : 'none' }};">
                <form method="POST" action="{{ route('tenders.award-documents.award', $tender) }}" enctype="multipart/form-data" onsubmit="document.getElementById('awardBodyHidden').value = document.getElementById('awardEditor').innerHTML;">
                    @csrf
                    <div class="ad-workspace">
                        <div class="ad-panel">
                            <div class="ad-curved-strip">
                                <div class="ad-curved-group">
                                    <div class="ad-curved-tab">
                                        <span class="ad-curved-icon" aria-hidden="true">
                                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M7 21h10"/><path d="M12 15v6"/><path d="M17.5 3h-11v6.5a5.5 5.5 0 0 0 11 0V3z"/></svg>
                                        </span>
                                        <span>Award Letter</span>
                                    </div>
                                    <svg class="ad-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                        <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"></path>
                                    </svg>
                                </div>
                                <div class="ad-curved-sub">Generate and print Award Letter for the successful bidder.</div>
                            </div>

                            <div class="ad-panel-body">
                                <div class="ad-form-row-3">
                                    <div>
                                        <label class="ad-label">To (Company Name) <span class="ad-req">*</span></label>
                                        <select name="award_company_id" class="ad-select" onchange="document.getElementById('awardVendorSummary').textContent = this.options[this.selectedIndex].text;">
                                            @foreach($companies as $comp)
                                                @php $cName = $comp->company_name ?: $comp->name; @endphp
                                                <option value="{{ $comp->id }}" {{ (int) old('award_company_id', $tender->award_company_id ?: $tender->company_id) === (int) $comp->id ? 'selected' : '' }}>
                                                    {{ $cName }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="ad-label">Letter No. <span class="ad-req">*</span></label>
                                        <input type="text" name="award_letter_ref" value="{{ $awardRefDefault }}" class="ad-input" required>
                                    </div>
                                    <div>
                                        <label class="ad-label">Date <span class="ad-req">*</span></label>
                                        <input type="date" name="award_letter_date" value="{{ $awardDateDefault }}" class="ad-input" required>
                                    </div>
                                </div>

                                <div class="ad-form-row-3">
                                    <div style="grid-column: span 1;">
                                        <label class="ad-label">Contract Start Date</label>
                                        <input type="date" name="award_start_date" value="{{ $awardStartDefault }}" class="ad-input">
                                    </div>
                                    <div>
                                        <label class="ad-label">Completion Period (Days)</label>
                                        <input type="number" min="1" name="award_completion_days" value="{{ $awardDaysDefault }}" class="ad-input" oninput="document.getElementById('awardDaysSummary').textContent = (this.value || 90) + ' Days';">
                                    </div>
                                    <div>
                                        <label class="ad-label">Subject <span class="ad-req">*</span></label>
                                        <input type="text" name="award_subject" value="{{ old('award_subject', $tender->award_subject ?: ('Award of Contract — Tender No. ' . $tNo)) }}" class="ad-input" required>
                                    </div>
                                </div>

                                <div class="ad-editor-wrap">
                                    <div class="ad-editor-toolbar">
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('bold')"><b>B</b></button>
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('italic')"><i>I</i></button>
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('underline')"><u>U</u></button>
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('justifyLeft')">Left</button>
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('justifyCenter')">Center</button>
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('justifyRight')">Right</button>
                                    </div>
                                    <div id="awardEditor" class="ad-editor-area" contenteditable="true">{!! old('award_body', $tender->award_body ?: $defaultAwardBody) !!}</div>
                                    <textarea name="award_body" id="awardBodyHidden" style="display:none;"></textarea>
                                </div>
                            </div>
                        </div>

                        <div style="display:flex; flex-direction:column; gap:14px;">
                            <div class="ad-panel">
                                <div class="ad-curved-strip">
                                    <div class="ad-curved-group">
                                        <div class="ad-curved-tab">
                                            <span class="ad-curved-icon" aria-hidden="true">
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2.5H6a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8.5L14 2.5z"/><polyline points="14 2.5 14 8.5 20 8.5"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/></svg>
                                            </span>
                                            <span>Letter Details</span>
                                        </div>
                                        <svg class="ad-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ad-panel-body" style="gap:4px; padding:12px 15px;">
                                    <div class="ad-detail-row"><span class="ad-detail-key">Letter Type</span><span class="ad-detail-val ad-badge-rose">Award Letter</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Tender No.</span><span class="ad-detail-val">{{ $tNo }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Awarded Vendor</span><span class="ad-detail-val" id="awardVendorSummary">{{ $tender->awardCompany ? ($tender->awardCompany->company_name ?: $tender->awardCompany->name) : $vendorDisplay }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">LOI Reference</span><span class="ad-detail-val">{{ $loiRefDefault }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Security Reference</span><span class="ad-detail-val">{{ $psRef }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Award Date</span><span class="ad-detail-val">{{ \Carbon\Carbon::parse($awardDateDefault)->format('d-M-Y') }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Contract Start Date</span><span class="ad-detail-val">{{ \Carbon\Carbon::parse($awardStartDefault)->format('d-M-Y') }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Completion Period</span><span class="ad-detail-val ad-badge-amber" id="awardDaysSummary">{{ $awardDaysDefault }} Days</span></div>
                                </div>
                            </div>

                            <div class="ad-panel">
                                <div class="ad-curved-strip">
                                    <div class="ad-curved-group">
                                        <div class="ad-curved-tab">
                                            <span class="ad-curved-icon" aria-hidden="true">
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                                            </span>
                                            <span>Attachments (Optional)</span>
                                        </div>
                                        <svg class="ad-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ad-panel-body" style="padding:12px 15px;">
                                    <label class="ad-dropzone">
                                        <input type="file" name="award_letter_file" style="display:none;" onchange="document.getElementById('awardFileTxt').textContent = this.files[0] ? this.files[0].name : ''">
                                        <div style="font-size:12.5px; font-weight:700; color:#1565C0;">Drag &amp; drop files here or Click to Upload</div>
                                        <div id="awardFileTxt" style="font-size:11px; color:#64748B; margin-top:4px;">{{ $tender->award_letter_file ? basename($tender->award_letter_file) : 'Supports PDF, DOCX, JPG, PNG (Max 10 MB)' }}</div>
                                    </label>
                                </div>
                            </div>

                            <div class="ad-action-bar">
                                <button type="button" class="ad-btn-preview" onclick="adOpenPreview('Award Letter', document.getElementById('awardEditor').innerHTML)">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <span>Preview</span>
                                </button>
                                <button type="submit" name="action" value="issue" class="ad-btn-save" title="Save Record">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7l-4-4zm-5 16a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5zm3-10H6V5h9v4z"/></svg>
                                    <span class="ad-btn-sep" aria-hidden="true"></span>
                                    <span>Save</span>
                                </button>
                                <a href="{{ route('tenders.award-documents.print', ['tender' => $tender->id, 'tab' => 'award-letter']) }}" target="_blank" class="ad-btn-print" title="Print / Download PDF">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 2h8l5 5v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1z" fill="#FFFFFF"/><path d="M14 2v5h5" fill="#FECACA"/><path d="M9.5 13.5c1-2.5 2.5-4 2.5-5.5s-.8-1-1 0c-.3 1.3.5 3.3 2.5 4.5 1.3.8 2.8.8 2.8 0s-1.5-.8-3.3 0c-2 .8-4.5 2-3.5 1z" stroke="#B91C1C" stroke-width="1.2" stroke-linecap="round"/><rect x="6.5" y="15.5" width="11" height="5" rx="1" fill="#B91C1C"/><text x="12" y="19.3" text-anchor="middle" font-size="4.4" font-weight="800" fill="#FFFFFF" font-family="Arial,sans-serif">PDF</text></svg>
                                    <span class="ad-btn-sep" aria-hidden="true"></span>
                                    <span>PDF</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- ======================================================== --}}
            {{-- TAB 4: CONTRACT DETAILS                                   --}}
            {{-- ======================================================== --}}
            <div id="tabPane-contract-details" style="display: {{ $activeTab === 'contract-details' ? 'block' : 'none' }};">
                <form method="POST" action="{{ route('tenders.award-documents.contract', $tender) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="ad-workspace">
                        <div class="ad-panel">
                            <div class="ad-curved-strip">
                                <div class="ad-curved-group">
                                    <div class="ad-curved-tab">
                                        <span class="ad-curved-icon" aria-hidden="true">
                                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2.5H6a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8.5L14 2.5z"/><path d="M14 2.5v6h6"/><path d="M8 10.5h3.5M8 14h3.5"/><path d="m14.5 18.5 4.2-4.2a1.3 1.3 0 0 1 1.8 1.8l-4.2 4.2-2.4.6.6-2.4z"/></svg>
                                        </span>
                                        <span>Contract Details</span>
                                    </div>
                                    <svg class="ad-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                        <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"></path>
                                    </svg>
                                </div>
                                <div class="ad-curved-sub">Record the contract / work order details after award of contract.</div>
                            </div>

                            <div class="ad-panel-body">
                                <div class="ad-form-row-3">
                                    <div>
                                        <label class="ad-label">Contract No. <span class="ad-req">*</span></label>
                                        <input type="text" name="contract_no" id="conNoInput" value="{{ $contractNoDefault }}" class="ad-input" required oninput="document.getElementById('conNoSummary').textContent = this.value;">
                                    </div>
                                    <div>
                                        <label class="ad-label">Contract Date <span class="ad-req">*</span></label>
                                        <input type="date" name="contract_date" value="{{ $contractDateDefault }}" class="ad-input" required>
                                    </div>
                                    <div>
                                        <label class="ad-label">Contract Value (PKR) <span class="ad-req">*</span></label>
                                        <input type="number" step="0.01" name="contract_value" value="{{ $contractValueDefault }}" class="ad-input" required oninput="document.getElementById('conValSummary').textContent = 'PKR ' + (parseFloat(this.value) || 0).toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2});">
                                    </div>
                                </div>

                                <div class="ad-form-row-3">
                                    <div>
                                        <label class="ad-label">Contract Type <span class="ad-req">*</span></label>
                                        @php $cType = old('contract_type', $tender->contract_type ?: 'Supply & Installation'); @endphp
                                        <select name="contract_type" class="ad-select" required>
                                            @foreach(['Supply & Installation', 'Supply Only', 'Civil Works', 'Maintenance & Repair', 'Consultancy / Services'] as $ct)
                                                <option value="{{ $ct }}" {{ $cType === $ct ? 'selected' : '' }}>{{ $ct }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="ad-label">Commencement Date <span class="ad-req">*</span></label>
                                        <input type="date" name="contract_commencement_date" value="{{ $contractStartDefault }}" class="ad-input" required>
                                    </div>
                                    <div>
                                        <label class="ad-label">Completion Date <span class="ad-req">*</span></label>
                                        <input type="date" name="contract_completion_date" value="{{ $contractEndDefault }}" class="ad-input" required>
                                    </div>
                                </div>

                                <div>
                                    <label class="ad-label">Contract Title / Description <span class="ad-req">*</span></label>
                                    <input type="text" name="contract_title" value="{{ old('contract_title', $tender->contract_title ?: $tender->title) }}" class="ad-input" required>
                                </div>

                                <div>
                                    <label class="ad-label">Contract Terms (Optional)</label>
                                    <textarea name="contract_terms" rows="2" placeholder="e.g. Delivery, Installation, Warranty, Payment Terms, etc." class="ad-textarea">{{ old('contract_terms', $tender->contract_terms) }}</textarea>
                                </div>

                                <div>
                                    <label class="ad-label">Attachments (Contract Document, Agreement, etc.)</label>
                                    <label class="ad-dropzone">
                                        <input type="file" name="contract_file" style="display:none;" onchange="document.getElementById('conFileTxt').textContent = this.files[0] ? this.files[0].name : ''">
                                        <div style="font-size:12.5px; font-weight:700; color:#1565C0;">Drag &amp; drop files here or Click to Upload</div>
                                        <div id="conFileTxt" style="font-size:11px; color:#64748B; margin-top:4px;">{{ $tender->contract_file ? basename($tender->contract_file) : 'Supports PDF, DOCX, JPG, PNG (Max 10 MB)' }}</div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div style="display:flex; flex-direction:column; gap:14px;">
                            <div class="ad-panel">
                                <div class="ad-curved-strip">
                                    <div class="ad-curved-group">
                                        <div class="ad-curved-tab">
                                            <span class="ad-curved-icon" aria-hidden="true">
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2.5H6a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8.5L14 2.5z"/><polyline points="14 2.5 14 8.5 20 8.5"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/></svg>
                                            </span>
                                            <span>Contract Summary</span>
                                        </div>
                                        <svg class="ad-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ad-panel-body" style="gap:4px; padding:12px 15px;">
                                    <div class="ad-detail-row"><span class="ad-detail-key">Tender No.</span><span class="ad-detail-val">{{ $tNo }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Awarded Vendor</span><span class="ad-detail-val">{{ $vendorDisplay }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Award Date</span><span class="ad-detail-val">{{ \Carbon\Carbon::parse($awardDateDefault)->format('d-M-Y') }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Contract No.</span><span class="ad-detail-val ad-badge-purple" id="conNoSummary">{{ $contractNoDefault }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Contract Value</span><span class="ad-detail-val ad-badge-green" id="conValSummary">PKR {{ number_format((float) $contractValueDefault, 2) }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Contract Period</span><span class="ad-detail-val ad-badge-amber">{{ \Carbon\Carbon::parse($contractStartDefault)->diffInDays(\Carbon\Carbon::parse($contractEndDefault)) }} Days</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Start Date</span><span class="ad-detail-val">{{ \Carbon\Carbon::parse($contractStartDefault)->format('d-M-Y') }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Completion Date</span><span class="ad-detail-val">{{ \Carbon\Carbon::parse($contractEndDefault)->format('d-M-Y') }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Performance Security</span><span class="ad-detail-val ad-badge-purple">PKR {{ number_format($psAmount, 0) }}</span></div>
                                </div>
                            </div>

                            <div class="ad-action-bar">
                                <button type="button" class="ad-btn-preview" onclick="adOpenPreview('Contract Details Summary', '<p><strong>Contract No.:</strong> ' + document.getElementById('conNoSummary').textContent + '</p><p><strong>Vendor:</strong> {{ e($vendorDisplay) }}</p><p><strong>Value:</strong> ' + document.getElementById('conValSummary').textContent + '</p><p><strong>Title:</strong> {{ e($tender->contract_title ?: $tender->title) }}</p>')">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <span>Preview</span>
                                </button>
                                <button type="submit" class="ad-btn-save" title="Save Record">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7l-4-4zm-5 16a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5zm3-10H6V5h9v4z"/></svg>
                                    <span class="ad-btn-sep" aria-hidden="true"></span>
                                    <span>Save</span>
                                </button>
                                <a href="{{ route('tenders.award-documents.print', ['tender' => $tender->id, 'tab' => 'contract-details']) }}" target="_blank" class="ad-btn-print" title="Print / Download PDF">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 2h8l5 5v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1z" fill="#FFFFFF"/><path d="M14 2v5h5" fill="#FECACA"/><path d="M9.5 13.5c1-2.5 2.5-4 2.5-5.5s-.8-1-1 0c-.3 1.3.5 3.3 2.5 4.5 1.3.8 2.8.8 2.8 0s-1.5-.8-3.3 0c-2 .8-4.5 2-3.5 1z" stroke="#B91C1C" stroke-width="1.2" stroke-linecap="round"/><rect x="6.5" y="15.5" width="11" height="5" rx="1" fill="#B91C1C"/><text x="12" y="19.3" text-anchor="middle" font-size="4.4" font-weight="800" fill="#FFFFFF" font-family="Arial,sans-serif">PDF</text></svg>
                                    <span class="ad-btn-sep" aria-hidden="true"></span>
                                    <span>PDF</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>

    {{-- DOCUMENT PREVIEW MODAL --}}
    <div id="adPreviewModal" class="ad-modal-backdrop" onclick="if(event.target===this)this.classList.remove('open')">
        <div class="ad-modal-card">
            <div style="background:linear-gradient(90deg,#0052B4,#0866D9); color:#FFFFFF; padding:13px 18px; display:flex; align-items:center; justify-content:space-between;">
                <span id="adPreviewTitle" style="font-weight:700; font-size:15px;">Document Preview</span>
                <button type="button" onclick="document.getElementById('adPreviewModal').classList.remove('open')" style="border:none;background:none;color:#FFFFFF;font-size:20px;cursor:pointer;">&times;</button>
            </div>
            <div id="adPreviewContent" style="padding:22px; overflow-y:auto; font-size:13.5px; line-height:1.65; color:#0F172A;"></div>
        </div>
    </div>

    <script>
        function adSwitchTab(tab) {
            var tabs = ['loi', 'performance-security', 'award-letter', 'contract-details'];
            var idleClasses = {
                'loi': 'ad-tab-loi-idle',
                'performance-security': 'ad-tab-ps-idle',
                'award-letter': 'ad-tab-award-idle',
                'contract-details': 'ad-tab-contract-idle'
            };
            var activeClasses = {
                'loi': 'active-loi',
                'performance-security': 'active-ps',
                'award-letter': 'active-award',
                'contract-details': 'active-contract'
            };

            tabs.forEach(function (t) {
                var btn = document.getElementById('tabBtn-' + t);
                var pane = document.getElementById('tabPane-' + t);
                if (t === tab) {
                    btn.className = 'ad-tab-btn ' + activeClasses[t];
                    pane.style.display = 'block';
                } else {
                    btn.className = 'ad-tab-btn ' + idleClasses[t];
                    pane.style.display = 'none';
                }
            });

            if (history.replaceState) {
                var url = new URL(window.location.href);
                url.searchParams.set('tab', tab);
                history.replaceState(null, '', url.toString());
            }
        }

        function adTogglePsType(val) {
            var isBg = val === 'bank_guarantee';
            document.getElementById('psRadioPO').classList.toggle('selected', !isBg);
            document.getElementById('psRadioBG').classList.toggle('selected', isBg);
            document.getElementById('psNoLabel').innerHTML = (isBg ? 'Guarantee No.' : 'Pay Order No.') + ' <span class="ad-req">*</span>';
            document.getElementById('psDateLabel').innerHTML = (isBg ? 'Issue Date' : 'Pay Order Date') + ' <span class="ad-req">*</span>';
            document.getElementById('psExpiryWrap').style.display = isBg ? 'block' : 'none';
            document.getElementById('psTypeSummary').textContent = isBg ? 'Bank Guarantee' : 'Pay Order';
        }

        function adUpdateLoiDates(val) {
            if (!val) return;
            var dt = new Date(val + 'T00:00:00');
            if (isNaN(dt.getTime())) return;
            var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
            var fmt = function (d) { return String(d.getDate()).padStart(2, '0') + '-' + months[d.getMonth()] + '-' + d.getFullYear(); };
            document.getElementById('loiIssueSummary').textContent = fmt(dt);
            dt.setDate(dt.getDate() + 7);
            document.getElementById('loiDueSummary').textContent = fmt(dt) + ' (7 Days)';
        }

        function adOpenPreview(title, html) {
            document.getElementById('adPreviewTitle').textContent = title;
            document.getElementById('adPreviewContent').innerHTML = html;
            document.getElementById('adPreviewModal').classList.add('open');
        }
    </script>
</x-app-layout>
