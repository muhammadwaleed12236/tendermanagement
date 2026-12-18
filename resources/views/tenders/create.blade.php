<x-app-layout>
    @php
        $isEdit = isset($tender) && $tender && $tender->exists;
        $isFromReports = request('from') === 'reports' || (str_contains(url()->previous(), 'reports') && !str_contains(url()->previous(), 'create'));
        $cancelUrl = $isFromReports ? route('tenders.reports') : route('tenders.index');
        $cancelLabel = 'Cancel & Return to Directory';

        $categoryOptions = [
            'Audio-Video & IT Systems',
            'Civil Works & Construction',
            'Medical & Healthcare Logistics',
            'Electrical & Power Systems',
        ];
        $selectedCategory = old('category', $isEdit ? ($tender->category ?: 'Audio-Video & IT Systems') : 'Audio-Video & IT Systems');
        if ($selectedCategory && !in_array($selectedCategory, $categoryOptions, true)) {
            $categoryOptions[] = $selectedCategory;
        }

        $hasExistingDoc = $isEdit && !empty($tender->document_path);
        $valProc = old('bidding_procedure', $isEdit ? ($tender->bidding_procedure ?: 'single_stage_one_envelope') : 'single_stage_one_envelope');
        $valDeptId = old('department_id', $isEdit ? $tender->department_id : '');
        $valTitle = old('title', $isEdit ? $tender->title : '');
        $valTenderNo = old('tender_no', $isEdit ? ($tender->tender_no ?: $tender->reference_no) : '');
        $valBudgetRaw = old('budget', $isEdit && $tender->budget !== null ? rtrim(rtrim(number_format((float) $tender->budget, 2, '.', ''), '0'), '.') : '');
        $valContact = old('contact_person', $isEdit ? $tender->contact_person : '');
        $valSub = old('submission_deadline', $isEdit && $tender->submission_deadline ? $tender->submission_deadline->format('Y-m-d\TH:i') : '');
        $valOpen = old('opening_date', $isEdit && $tender->opening_date ? $tender->opening_date->format('Y-m-d\TH:i') : '');
        $valTechOpen = old('technical_opening_date', $isEdit && $tender->technical_opening_date ? $tender->technical_opening_date->format('Y-m-d\TH:i') : '');
        $valFinOpen = old('financial_opening_date', $isEdit && $tender->financial_opening_date ? $tender->financial_opening_date->format('Y-m-d\TH:i') : '');
        $valReq = old('requirements', $isEdit ? ($tender->requirements ?: $tender->description) : '');
        $valCompanyId = old('company_id', $isEdit ? $tender->company_id : '');
    @endphp

    <style>
        /* =========================================================================
           LOCKED GLOBAL MASTER DESIGN SYSTEM + CREATE NEW TENDER SPECIFICATION
           Font Family: Inter (Strict No-Italic Policy)
           ========================================================================= */
        .tender-enterprise-page {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-style: normal;
            background: #eef4fc;
            min-height: calc(100vh - 64px);
            padding: 18px 16px 34px;
            color: #0b2863;
            overflow-x: clip;
            box-sizing: border-box;
        }

        .tender-enterprise-page *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands),
        .tender-enterprise-page *::before,
        .tender-enterprise-page *::after {
            box-sizing: border-box;
            font-style: normal !important;
        }
        .tender-enterprise-page i[class*="fa-"] {
            box-sizing: border-box;
            line-height: 1;
        }

        .tender-container {
            max-width: 1180px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        /* -------------------------------------------------------------------------
           MASTER HEADER BANNER (Locked PDF Pages 6-9)
           ------------------------------------------------------------------------- */
        .tender-master-banner {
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
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .tender-banner-waves {
            position: absolute;
            right: 0;
            bottom: 0;
            top: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }

        .tender-banner-left {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 3;
            min-width: 0;
        }

        .tender-banner-icon-box {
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

        .tender-banner-divider {
            width: 2px;
            height: 44px;
            background: rgba(255, 255, 255, 0.65);
            margin: 0 16px;
            flex-shrink: 0;
        }

        .tender-banner-title {
            font-family: 'Inter', sans-serif;
            font-weight: 700;
            font-size: 22px;
            line-height: 28px;
            letter-spacing: -0.01em;
            color: #FFFFFF;
            margin: 0;
        }

        .tender-banner-subtitle {
            font-family: 'Inter', sans-serif;
            font-weight: 400;
            font-size: 13px;
            line-height: 18px;
            color: #E3F2FD;
            margin: 2px 0 0;
        }

        .tender-banner-secretariat {
            display: none;
            position: absolute;
            right: 24px;
            bottom: 0;
            z-index: 2;
            pointer-events: none;
            line-height: 0;
        }

        @media (min-width: 768px) {
            .tender-banner-secretariat {
                display: block;
            }
        }

        /* Server Alert */
        .tender-error-alert {
            padding: 13px 16px;
            background: #fff1f2;
            border: 1.5px solid #fda4af;
            border-radius: 12px;
            color: #9f1239;
            font-size: 12.5px;
            font-weight: 600;
        }

        .tender-form {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        /* -------------------------------------------------------------------------
           MODE & PROCEDURE TOOLBAR
           ------------------------------------------------------------------------- */
        .tender-toolbar-card {
            background: #f5f8fe;
            border: 1.5px solid #cbddf4;
            border-radius: 12px;
            padding: 9px 20px;
            box-shadow: 0 2px 6px rgba(11, 40, 99, 0.03);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px 24px;
        }

        .tender-toolbar-group {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px 14px;
        }

        .tender-toolbar-label {
            font-size: 13px;
            font-weight: 700;
            color: #0b2863;
        }

        .tender-toolbar-divider {
            display: none;
            width: 1px;
            height: 24px;
            background: #c4d6ef;
        }

        @media (min-width: 768px) {
            .tender-toolbar-divider {
                display: block;
            }
        }

        .tender-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 6px 18px 6px 10px;
            border-radius: 9999px;
            font-size: 13px;
            line-height: 1.2;
            cursor: pointer;
            transition: all 0.15s ease;
            user-select: none;
        }

        .tender-pill-active {
            border: 1.5px solid #f59e0b;
            background: #FEF0DD;
            color: #0b2863;
            font-weight: 700;
            box-shadow: 0 1px 4px rgba(245, 158, 11, 0.16);
        }

        .tender-pill-inactive {
            border: 1.5px solid #bfd3ec;
            background: #ffffff;
            color: #1e3a6e;
            font-weight: 600;
        }

        .tender-pill-inactive:hover {
            background: #f5f9ff;
            border-color: #8fb1df;
        }

        .tender-radio-outer {
            width: 16px;
            height: 16px;
            border-radius: 9999px;
            background: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .tender-pill-active .tender-radio-outer {
            border: 2px solid #f59e0b;
        }

        .tender-pill-inactive .tender-radio-outer {
            border: 2px solid #9eb5d6;
        }

        .tender-radio-inner {
            width: 8px;
            height: 8px;
            border-radius: 9999px;
            display: block;
        }

        .tender-pill-active .tender-radio-inner {
            background-color: #f59e0b;
        }

        .tender-pill-inactive .tender-radio-inner {
            background-color: transparent;
        }

        /* -------------------------------------------------------------------------
           CURVED TAB SECTION HEADER CARDS (Locked PDF Pages 1-3 + Screenshot)
           ------------------------------------------------------------------------- */
        .tender-section-card {
            background: #ffffff;
            border: 2px solid #1565C0;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11);
            overflow: visible;
        }

        .tender-section-bar {
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            display: flex;
            align-items: stretch;
            min-height: 46px;
            overflow: hidden;
        }

        .tender-curved-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 6px 14px 6px 14px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 16px;
            font-weight: 700;
            line-height: 22px;
            letter-spacing: normal;
            white-space: nowrap;
            position: relative;
            width: 23.5%;
        }

        .tender-curved-tab-cap {
            width: 34px;
            height: 46px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }

        .tender-tab-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #FFFFFF;
            color: #0866D9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 15px;
        }
        .tender-tab-circle i { font-size: 15px; color: #0866D9; }

        .tender-section-body {
            padding: 16px 20px 18px;
            background: #FFFFFF;
            border-bottom-left-radius: 12px;
            border-bottom-right-radius: 12px;
        }

        /* Responsive Grids */
        .tender-grid-2 {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .tender-grid-3 {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
        }

        @media (min-width: 900px) {
            .tender-grid-2 {
                grid-template-columns: 1fr 1fr;
                gap: 28px;
            }

            .tender-grid-3 {
                grid-template-columns: repeat(3, 1fr);
                gap: 18px;
            }
        }

        .tender-col-stack {
            display: flex;
            flex-direction: column;
            gap: 13px;
            justify-content: space-evenly;
            min-width: 0;
        }

        .tender-inline-row {
            display: grid;
            grid-template-columns: 1fr;
            gap: 6px;
            align-items: center;
        }

        @media (min-width: 640px) {
            .tender-inline-row {
                grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr);
                gap: 12px;
            }

        }

        @media (min-width: 320px) and (max-width: 480px) {

            .tender-curved-tab {
                width: auto;
            }

        }

        /* Form Labels & Controls */
        .tender-label {
            display: block;
            color: #0b2863;
            font-size: 13px;
            line-height: 1.35;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .tender-inline-row .tender-label {
            margin-bottom: 0;
        }

        .tender-req {
            color: #e11d48;
            font-weight: 700;
        }

        .tender-opt {
            color: #264579;
            font-weight: 400;
        }

        .tender-input {
            width: 100%;
            min-width: 0;
            border: 2px solid #9DC0EC;
            background-color: #ffffff;
            color: #0b2863;
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            line-height: 1.4;
            font-weight: 500;
            padding: 0 12px;
            height: 38px;
            box-shadow: 0 2px 6px rgba(21, 101, 192, 0.08);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .tender-select-wrap {
            position: relative;
            width: 100%;
        }

        .tender-select-wrap select.tender-input,
        .tender-enterprise-page select {
            appearance: none !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            background-image: none !important;
            padding-right: 34px;
            cursor: pointer;
            font-weight: 600 !important;
        }
        .tender-enterprise-page select option { font-weight: 600; }

        .tender-select-chevron {
            position: absolute;
            right: 11px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
            color: #1e3a6e;
            display: inline-flex;
        }

        .tender-input-sm {
            height: 36px;
        }

        .tender-textarea {
            width: 100%;
            min-width: 0;
            border: 2px solid #9DC0EC;
            background-color: #ffffff;
            color: #0b2863;
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            line-height: 1.45;
            font-weight: 400;
            padding: 9px 12px 24px 12px;
            resize: vertical;
            box-shadow: 0 2px 6px rgba(21, 101, 192, 0.08);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .tender-input::placeholder,
        .tender-textarea::placeholder {
            color: #5d769e;
            font-weight: 400;
        }

        .tender-input:focus,
        .tender-textarea:focus {
            outline: none;
            border-color: #0866D9;
            box-shadow: 0 0 0 3px rgba(8, 102, 217, 0.14);
        }

        /* Textarea Counter */
        .tender-textarea-wrap {
            position: relative;
        }

        .tender-char-count {
            position: absolute;
            bottom: 7px;
            right: 12px;
            font-size: 11px;
            font-weight: 500;
            color: #4b6794;
            pointer-events: none;
            user-select: none;
            background: rgba(255, 255, 255, 0.92);
            padding: 0 3px;
            border-radius: 3px;
        }

        /* Input With Left/Right Icons & Custom Picker Popover */
        .tender-icon-field {
            position: relative;
            display: flex;
            align-items: center;
        }

        .tender-icon-left {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            color: #1e3a6e;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: none;
            padding: 0;
            z-index: 2;
        }

        .tender-icon-right {
            position: absolute;
            right: 11px;
            top: 50%;
            transform: translateY(-50%);
            color: #1e3a6e;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: none;
            padding: 0;
            cursor: pointer;
            z-index: 2;
        }

        .tender-input-pl {
            padding-left: 36px;
        }

        .tender-input-pr {
            padding-right: 36px;
        }

        .tender-dt-popover {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            z-index: 50;
            background: #ffffff;
            border: 1.5px solid #1565C0;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(11, 40, 99, 0.16);
            padding: 12px;
            width: 300px;
        }

        .tender-dt-pop-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-bottom: 10px;
        }

        /* Drop Zone & Progress & Selected File */
        .tender-dropzone {
            border: 2px dashed #8eb1e0;
            background: #f7faff;
            border-radius: 12px;
            min-height: 106px;
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .tender-dropzone:hover,
        .tender-dropzone.is-dragover {
            border-color: #0866D9;
            background: #edf4ff;
        }

        .tender-upload-progress {
            margin-top: 6px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            padding: 8px 12px;
        }

        .tender-upload-bar-track {
            width: 100%;
            height: 6px;
            border-radius: 9999px;
            background: #dbeafe;
            overflow: hidden;
            margin-top: 5px;
        }

        .tender-upload-bar-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #0052B4, #0866D9);
            transition: width 0.25s ease;
        }

        .tender-file-selected {
            padding: 14px;
            background: #ecfdf5;
            border: 1.5px solid #6ee7b7;
            border-radius: 12px;
            min-height: 106px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .is-hidden {
            display: none !important;
        }

        /* Inline Field Error */
        .tender-field-error {
            color: #e11d48;
            font-size: 11px;
            font-weight: 600;
            margin-top: 4px;
            display: block;
        }

        /* Footer Buttons */
        .tender-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 4px 0 8px;
        }

        .tender-footer-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }

        .tender-btn-secondary {
            background: transparent;
            border: 1.5px solid #9dbbe3;
            color: #1252b8;
            border-radius: 8px;
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 1px 3px rgba(11, 40, 99, 0.06);
            transition: all 0.15s ease;
        }

        .tender-btn-secondary:hover {
            background: #f3f8ff;
            border-color: #1565C0;
        }

        .tender-btn-primary {
            background: linear-gradient(180deg, #FFAB2E 0%, #FF9800 50%, #F57C00 100%);
            border: 1.5px solid #e67300;
            color: #ffffff;
            border-radius: 8px;
            padding: 9px 22px;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(245, 124, 0, 0.28);
            transition: all 0.15s ease;
        }

        .tender-btn-primary:hover {
            filter: brightness(1.04);
            box-shadow: 0 4px 14px rgba(245, 124, 0, 0.36);
        }
    </style>

    <div class="tender-enterprise-page">
        <div class="tender-container">

            <!-- =================================================================
                 1. MASTER HEADER BANNER (Locked PDF Standard: Layered Blue Waves)
                 ================================================================= -->
            <div class="tender-master-banner">
                <!-- Right-Side Layered SVG Bezier Waves -->
                <svg class="tender-banner-waves" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
                    <!-- Wave Layer 1: #1E88E5 (60% Opacity) -->
                    <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5"
                        fill-opacity="0.60" />
                    <!-- Wave Layer 2: #64B5F6 (45% Opacity) -->
                    <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6"
                        fill-opacity="0.45" />
                </svg>

                <div class="tender-banner-left">
                    <!-- Left Orange Icon Box (#FF9800, 48x48, Radius 10px, White Doc + Checkmark) -->
                    <div class="tender-banner-icon-box" aria-hidden="true">
                        <svg width="38" height="38" viewBox="0 0 28 28" fill="none">
                            <path
                                d="M6.5 4.5C6.5 3.67157 7.17157 3 8 3H16L21 8V22C21 22.8284 20.3284 23.5 19.5 23.5H8C7.17157 23.5 6.5 22.8284 6.5 22V4.5Z"
                                fill="#FFFFFF" />
                            <path d="M16 3L21 8H17C16.4477 8 16 7.55228 16 7V3Z" fill="#FFE0B2" />
                            <rect x="9.5" y="10.5" width="7.5" height="1.8" rx="0.9" fill="#FF9800" />
                            <rect x="9.5" y="14" width="5.5" height="1.8" rx="0.9" fill="#FF9800" />
                            <rect x="9.5" y="17.5" width="4" height="1.8" rx="0.9" fill="#FF9800" />
                            <circle cx="19.5" cy="19.5" r="5" fill="#FFFFFF" stroke="#FF9800" stroke-width="1.5" />
                            <path d="M17.3 19.5L18.9 21.1L21.9 18.1" stroke="#FF9800" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>

                    <!-- Vertical Divider (1px x 44px, White 35% Opacity, Margin 16px) -->
                    <div class="tender-banner-divider" aria-hidden="true"></div>

                    <div style="min-width: 0;">
                        <h1 class="tender-banner-title">{{ $isEdit ? 'Edit Tender' : 'Create New Tender' }}</h1>
                        <p class="tender-banner-subtitle">
                            {{ $isEdit ? 'Update official procurement details, schedule, requirements, and document information.' : 'Enter official procurement details, schedule, requirements, and document information.' }}
                        </p>
                    </div>
                </div>

                <!-- Right-Side White Flat Vector Secretariat / Capitol Illustration -->
                <div class="tender-banner-secretariat" aria-hidden="true">
                    <svg width="210" height="78" viewBox="0 0 240 86" fill="none">
                        <!-- Flagpole & Flag -->
                        <rect x="119" y="2" width="2" height="12" fill="#FFFFFF" />
                        <path d="M121 2.5H131L128.5 5.5L131 8.5H121V2.5Z" fill="#FFFFFF" />
                        <!-- Spire & Dome -->
                        <rect x="114" y="14" width="12" height="3.5" rx="1" fill="#FFFFFF" />
                        <path d="M98 34C98 22.5 107.8 16 120 16C132.2 16 142 22.5 142 34H98Z" fill="#FFFFFF" />
                        <!-- Drum & Portico Pediment -->
                        <rect x="93" y="34" width="54" height="5" rx="1" fill="#FFFFFF" fill-opacity="0.95" />
                        <polygon points="120,37 152,48 88,48" fill="#FFFFFF" />
                        <rect x="86" y="48" width="68" height="3" fill="#FFFFFF" />
                        <!-- Central Columns -->
                        <rect x="91" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="101" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="111" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="124" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="134" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="144" y="51" width="5" height="21" fill="#FFFFFF" />
                        <!-- Central Base & Arch Door -->
                        <rect x="84" y="72" width="72" height="14" fill="#FFFFFF" />
                        <path d="M114 86V78C114 74.8 116.7 72.5 120 72.5C123.3 72.5 126 74.8 126 78V86H114Z"
                            fill="#0066CC" />
                        <!-- Left & Right Wings -->
                        <rect x="38" y="54" width="46" height="32" fill="#FFFFFF" fill-opacity="0.92" />
                        <rect x="36" y="51" width="48" height="3" fill="#FFFFFF" />
                        <rect x="44" y="60" width="5" height="7" rx="1" fill="#0066CC" />
                        <rect x="54" y="60" width="5" height="7" rx="1" fill="#0066CC" />
                        <rect x="64" y="60" width="5" height="7" rx="1" fill="#0066CC" />
                        <rect x="74" y="60" width="5" height="7" rx="1" fill="#0066CC" />
                        <rect x="44" y="72" width="5" height="8" rx="1" fill="#0066CC" />
                        <rect x="54" y="72" width="5" height="8" rx="1" fill="#0066CC" />
                        <rect x="64" y="72" width="5" height="8" rx="1" fill="#0066CC" />
                        <rect x="74" y="72" width="5" height="8" rx="1" fill="#0066CC" />

                        <rect x="156" y="54" width="46" height="32" fill="#FFFFFF" fill-opacity="0.92" />
                        <rect x="156" y="51" width="48" height="3" fill="#FFFFFF" />
                        <rect x="161" y="60" width="5" height="7" rx="1" fill="#0066CC" />
                        <rect x="171" y="60" width="5" height="7" rx="1" fill="#0066CC" />
                        <rect x="181" y="60" width="5" height="7" rx="1" fill="#0066CC" />
                        <rect x="191" y="60" width="5" height="7" rx="1" fill="#0066CC" />
                        <rect x="161" y="72" width="5" height="8" rx="1" fill="#0066CC" />
                        <rect x="171" y="72" width="5" height="8" rx="1" fill="#0066CC" />
                        <rect x="181" y="72" width="5" height="8" rx="1" fill="#0066CC" />
                        <rect x="191" y="72" width="5" height="8" rx="1" fill="#0066CC" />
                    </svg>
                </div>
            </div>

            <!-- SERVER VALIDATION ERRORS -->
            @if (isset($errors) && $errors->any())
                <div class="tender-error-alert" role="alert">
                    <div style="display:flex; align-items:center; gap:6px; font-weight:700;">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd" />
                        </svg>
                        <span>Please correct the following errors:</span>
                    </div>
                    <ul style="margin: 6px 0 0 18px; padding: 0; list-style: disc;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- =================================================================
                 MAIN FORM
                 ================================================================= -->
            <form method="POST" action="{{ $isEdit ? route('tenders.update', $tender) : route('tenders.store') }}" enctype="multipart/form-data"
                id="tenderCreateForm" class="tender-form" novalidate>
                @csrf
                @if($isEdit)
                    @method('PUT')
                    <input type="hidden" name="status" value="{{ old('status', $tender->status ?: 'published') }}">
                    <input type="hidden" name="tender_outcome" value="{{ old('tender_outcome', $tender->tender_outcome ?: 'in_progress') }}">
                    <input type="hidden" name="from" value="{{ $isFromReports ? 'reports' : 'index' }}">
                @endif

                <!-- MODE & PROCEDURE BAR -->
                <div class="tender-toolbar-card">
                    <div class="tender-toolbar-group">
                        <span class="tender-toolbar-label">Mode:</span>
                        <label id="card_type_tender" class="tender-pill tender-pill-active" style="cursor: default;">
                            <span class="tender-radio-outer">
                                <span class="tender-radio-inner"></span>
                            </span>
                            <input type="hidden" name="tender_type" id="mode_tender_radio" value="{{ $isEdit ? ($tender->tender_type ?: 'tender') : 'tender' }}">
                            <span>Tender (Paper)</span>
                        </label>
                    </div>

                    <div class="tender-toolbar-divider"></div>

                    <div class="tender-toolbar-group" role="radiogroup" aria-label="Bidding Procedure">
                        <span class="tender-toolbar-label">Procedure:</span>
                        <label id="proc_1e_label" onclick="selectProcedure('single_stage_one_envelope')"
                            class="tender-pill {{ $valProc === 'single_stage_two_envelope' ? 'tender-pill-inactive' : 'tender-pill-active' }}">
                            <input type="radio" name="bidding_procedure" id="proc_1e_radio"
                                value="single_stage_one_envelope" {{ $valProc === 'single_stage_one_envelope' ? 'checked' : '' }}
                                class="is-hidden">
                            <span class="tender-radio-outer">
                                <span class="tender-radio-inner"></span>
                            </span>
                            <span>Single Stage 1E</span>
                        </label>

                        <label id="proc_2e_label" onclick="selectProcedure('single_stage_two_envelope')"
                            class="tender-pill {{ $valProc === 'single_stage_two_envelope' ? 'tender-pill-active' : 'tender-pill-inactive' }}">
                            <input type="radio" name="bidding_procedure" id="proc_2e_radio"
                                value="single_stage_two_envelope" {{ $valProc === 'single_stage_two_envelope' ? 'checked' : '' }}
                                class="is-hidden">
                            <span class="tender-radio-outer">
                                <span class="tender-radio-inner"></span>
                            </span>
                            <span>Single Stage 2E</span>
                        </label>
                    </div>
                </div>

                <!-- =============================================================
                     SECTION 1: GENERAL INFORMATION
                     ============================================================= -->
                <div class="tender-section-card">
                    <div class="tender-section-bar">
                        <div class="tender-curved-tab">
                            <span class="tender-tab-circle" aria-hidden="true">
                                <i class="fa-solid fa-circle-info"></i>
                            </span>
                            <span>General Information</span>
                        </div>
                        <svg class="tender-curved-tab-cap" viewBox="0 0 34 46" preserveAspectRatio="none"
                            aria-hidden="true">
                            <path d="M0,0 L0,46 C15,46 19,0 34,0 Z" fill="#0866D9"></path>
                        </svg>
                    </div>

                    <div class="tender-section-body">
                        <div class="tender-grid-2">
                            <!-- Left Column -->
                            <div class="tender-col-stack">
                                <div>
                                    <label for="input_department_id" class="tender-label">
                                        Procuring Department / Agency <span class="tender-req">*</span>
                                    </label>
                                    <div class="tender-select-wrap">
                                        <select name="department_id" id="input_department_id" required
                                            aria-required="true" class="tender-input">
                                            <option value="">-- Select Department / Agency --</option>
                                            @foreach($departments as $dept)
                                                <option value="{{ $dept->id }}" {{ (string) $valDeptId === (string) $dept->id ? 'selected' : '' }}>
                                                    {{ $dept->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <span class="tender-select-chevron" aria-hidden="true">
                                            <svg width="16" height="16" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                                    d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </span>
                                    </div>
                                    <span id="department_error" class="tender-field-error is-hidden"
                                        role="alert"></span>
                                    @error('department_id')<span
                                    class="tender-field-error">{{ $message }}</span>@enderror
                                </div>

                                <div>
                                    <label for="input_title" class="tender-label">
                                        Tender Description / Scope of Work <span class="tender-req">*</span>
                                    </label>
                                    <div class="tender-textarea-wrap">
                                        <textarea name="title" id="input_title" rows="3" required aria-required="true"
                                            maxlength="1000"
                                            placeholder="Enter tender description, scope of work and other details..."
                                            oninput="document.getElementById('title_count').textContent = this.value.length + ' / 1000'; showInlineError('title_error', '');"
                                            class="tender-textarea"
                                            style="min-height: 82px;">{{ $valTitle }}</textarea>
                                        <span id="title_count" class="tender-char-count">{{ strlen((string) $valTitle) }}
                                            / 1000</span>
                                    </div>
                                    <span id="title_error" class="tender-field-error is-hidden" role="alert"></span>
                                    @error('title')<span class="tender-field-error">{{ $message }}</span>@enderror
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="tender-col-stack">
                                <div>
                                    <div class="tender-inline-row">
                                        <label for="input_tender_no" class="tender-label">
                                            Tender # / Official Reference Code <span class="tender-req">*</span>
                                        </label>
                                        <input type="text" name="tender_no" id="input_tender_no"
                                            value="{{ $valTenderNo }}" placeholder="TND-2026-001" maxlength="255"
                                            autocomplete="off" required aria-required="true"
                                            oninput="showInlineError('tender_no_error', '');"
                                            onblur="this.value = this.value.trim();"
                                            class="tender-input tender-input-sm">
                                    </div>
                                    <span id="tender_no_error" class="tender-field-error is-hidden" role="alert"></span>
                                    @error('tender_no')<span class="tender-field-error">{{ $message }}</span>@enderror
                                </div>

                                <div>
                                    <div class="tender-inline-row">
                                        <label for="input_budget_display" class="tender-label">
                                            Estimated Budget (PKR) <span class="tender-req">*</span>
                                        </label>
                                        <div>
                                            <input type="hidden" name="budget" id="input_budget"
                                                value="{{ $valBudgetRaw }}">
                                            <input type="text" id="input_budget_display" inputmode="decimal"
                                                autocomplete="off" required aria-required="true"
                                                placeholder="12,500,000" value="{{ $valBudgetRaw }}"
                                                class="tender-input tender-input-sm">
                                        </div>
                                    </div>
                                    <span id="budget_error" class="tender-field-error is-hidden" role="alert"></span>
                                    @error('budget')<span class="tender-field-error">{{ $message }}</span>@enderror
                                </div>

                                <div>
                                    <label for="input_contact_person" class="tender-label">
                                        Contact Person (Name, Designation or Phone Number) <span
                                            class="tender-opt">(Optional)</span>
                                    </label>
                                    <div class="tender-icon-field">
                                        <span class="tender-icon-left" style="pointer-events: none;">
                                            <svg width="16" height="16" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </span>
                                        <input type="text" name="contact_person" id="input_contact_person"
                                            value="{{ $valContact }}" maxlength="150"
                                            placeholder="e.g. Engr. Tariq (XEN) - 0300-1234567"
                                            class="tender-input tender-input-pl">
                                    </div>
                                    @error('contact_person')<span
                                    class="tender-field-error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- =============================================================
                     SECTION 2: SCHEDULE & TIMELINE (PKT, DD-Mon-YYYY hh:mm AM/PM)
                     ============================================================= -->
                <div class="tender-section-card">
                    <div class="tender-section-bar">
                        <div class="tender-curved-tab">
                            <span class="tender-tab-circle" aria-hidden="true">
                                <i class="fa-solid fa-calendar-days"></i>
                            </span>
                            <span>Schedule &amp; Timeline</span>
                        </div>
                        <svg class="tender-curved-tab-cap" viewBox="0 0 34 46" preserveAspectRatio="none"
                            aria-hidden="true">
                            <path d="M0,0 L0,46 C15,46 19,0 34,0 Z" fill="#0866D9"></path>
                        </svg>
                    </div>

                    <div class="tender-section-body">
                        <!-- 1E Single Opening Date View -->
                        <div id="schedule_1e_container" class="tender-grid-2">
                            <div class="tender-dt-wrapper" data-target="input_submission_deadline">
                                <label for="display_submission_deadline" class="tender-label">
                                    Tender Submission Date &amp; Time <span class="tender-req">*</span>
                                </label>
                                <div class="tender-icon-field">
                                    <button type="button" onclick="toggleDtPopover('sub_1e', 'date')"
                                        class="tender-icon-left" style="cursor:pointer;"
                                        aria-label="Choose submission date">
                                        <svg width="16" height="16" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </button>
                                    <input type="hidden" name="submission_deadline" id="input_submission_deadline"
                                        value="{{ $valSub }}">
                                    <input type="text" id="display_submission_deadline" readonly
                                        onclick="toggleDtPopover('sub_1e', 'date')" placeholder="27-Aug-2026  11:30 AM"
                                        aria-required="true" class="tender-input tender-input-pl tender-input-pr"
                                        style="cursor:pointer;">
                                    <button type="button" onclick="toggleDtPopover('sub_1e', 'time')"
                                        class="tender-icon-right" aria-label="Choose submission time">
                                        <svg width="16" height="16" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </button>

                                    <div id="popover_sub_1e" class="tender-dt-popover is-hidden">
                                        <div class="tender-dt-pop-row">
                                            <div>
                                                <label class="tender-label"
                                                    style="font-size:11px;margin-bottom:3px;">Date</label>
                                                <input type="date" id="date_sub_1e" class="tender-input tender-input-sm"
                                                    onchange="syncDtFromParts('sub_1e', 'input_submission_deadline', 'display_submission_deadline', 'submission_error')">
                                            </div>
                                            <div>
                                                <label class="tender-label"
                                                    style="font-size:11px;margin-bottom:3px;">Time (PKT)</label>
                                                <input type="time" id="time_sub_1e" class="tender-input tender-input-sm"
                                                    onchange="syncDtFromParts('sub_1e', 'input_submission_deadline', 'display_submission_deadline', 'submission_error')">
                                            </div>
                                        </div>
                                        <div style="display:flex;justify-content:flex-end;gap:6px;">
                                            <button type="button"
                                                onclick="clearDtField('sub_1e', 'input_submission_deadline', 'display_submission_deadline')"
                                                class="tender-btn-secondary"
                                                style="padding:4px 10px;font-size:11.5px;">Clear</button>
                                            <button type="button" onclick="closeAllDtPopovers()"
                                                class="tender-btn-primary"
                                                style="padding:4px 12px;font-size:11.5px;">Done</button>
                                        </div>
                                    </div>
                                </div>
                                <span id="submission_error" class="tender-field-error is-hidden" role="alert"></span>
                                @error('submission_deadline')<span
                                class="tender-field-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="tender-dt-wrapper" data-target="input_opening_date">
                                <label for="display_opening_date" class="tender-label">
                                    Tender / Bid Opening Date (Technical &amp; Financial) <span
                                        class="tender-req">*</span>
                                </label>
                                <div class="tender-icon-field">
                                    <button type="button" onclick="toggleDtPopover('open_1e', 'date')"
                                        class="tender-icon-left" style="cursor:pointer;"
                                        aria-label="Choose opening date">
                                        <svg width="16" height="16" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </button>
                                    <input type="hidden" name="opening_date" id="input_opening_date"
                                        value="{{ $valOpen }}">
                                    <input type="text" id="display_opening_date" readonly
                                        onclick="toggleDtPopover('open_1e', 'date')" placeholder="27-Aug-2026  12:00 PM"
                                        aria-required="true" class="tender-input tender-input-pl tender-input-pr"
                                        style="cursor:pointer;">
                                    <button type="button" onclick="toggleDtPopover('open_1e', 'time')"
                                        class="tender-icon-right" aria-label="Choose opening time">
                                        <svg width="16" height="16" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </button>

                                    <div id="popover_open_1e" class="tender-dt-popover is-hidden">
                                        <div class="tender-dt-pop-row">
                                            <div>
                                                <label class="tender-label"
                                                    style="font-size:11px;margin-bottom:3px;">Date</label>
                                                <input type="date" id="date_open_1e"
                                                    class="tender-input tender-input-sm"
                                                    onchange="syncDtFromParts('open_1e', 'input_opening_date', 'display_opening_date', 'opening_error')">
                                            </div>
                                            <div>
                                                <label class="tender-label"
                                                    style="font-size:11px;margin-bottom:3px;">Time (PKT)</label>
                                                <input type="time" id="time_open_1e"
                                                    class="tender-input tender-input-sm"
                                                    onchange="syncDtFromParts('open_1e', 'input_opening_date', 'display_opening_date', 'opening_error')">
                                            </div>
                                        </div>
                                        <div style="display:flex;justify-content:flex-end;gap:6px;">
                                            <button type="button"
                                                onclick="clearDtField('open_1e', 'input_opening_date', 'display_opening_date')"
                                                class="tender-btn-secondary"
                                                style="padding:4px 10px;font-size:11.5px;">Clear</button>
                                            <button type="button" onclick="closeAllDtPopovers()"
                                                class="tender-btn-primary"
                                                style="padding:4px 12px;font-size:11.5px;">Done</button>
                                        </div>
                                    </div>
                                </div>
                                <span id="opening_error" class="tender-field-error is-hidden" role="alert"></span>
                                @error('opening_date')<span class="tender-field-error">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <!-- 2E Two Envelopes Opening Dates View -->
                        <div id="schedule_2e_container" class="is-hidden">
                            <div class="tender-grid-3">
                                <div class="tender-dt-wrapper">
                                    <label for="display_submission_deadline_2e" class="tender-label">
                                        Tender Submission Date &amp; Time <span class="tender-req">*</span>
                                    </label>
                                    <div class="tender-icon-field">
                                        <button type="button" onclick="toggleDtPopover('sub_2e', 'date')"
                                            class="tender-icon-left" style="cursor:pointer;"
                                            aria-label="Choose 2E submission date">
                                            <svg width="16" height="16" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </button>
                                        <input type="hidden" name="submission_deadline_2e"
                                            id="input_submission_deadline_2e" value="{{ $valSub }}">
                                        <input type="text" id="display_submission_deadline_2e" readonly
                                            onclick="toggleDtPopover('sub_2e', 'date')"
                                            placeholder="27-Aug-2026  11:30 AM"
                                            class="tender-input tender-input-pl tender-input-pr"
                                            style="cursor:pointer;">
                                        <button type="button" onclick="toggleDtPopover('sub_2e', 'time')"
                                            class="tender-icon-right" aria-label="Choose 2E submission time">
                                            <svg width="16" height="16" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </button>

                                        <div id="popover_sub_2e" class="tender-dt-popover is-hidden">
                                            <div class="tender-dt-pop-row">
                                                <div>
                                                    <label class="tender-label"
                                                        style="font-size:11px;margin-bottom:3px;">Date</label>
                                                    <input type="date" id="date_sub_2e"
                                                        class="tender-input tender-input-sm"
                                                        onchange="syncDtFromParts('sub_2e', 'input_submission_deadline_2e', 'display_submission_deadline_2e', 'submission_2e_error')">
                                                </div>
                                                <div>
                                                    <label class="tender-label"
                                                        style="font-size:11px;margin-bottom:3px;">Time (PKT)</label>
                                                    <input type="time" id="time_sub_2e"
                                                        class="tender-input tender-input-sm"
                                                        onchange="syncDtFromParts('sub_2e', 'input_submission_deadline_2e', 'display_submission_deadline_2e', 'submission_2e_error')">
                                                </div>
                                            </div>
                                            <div style="display:flex;justify-content:flex-end;gap:6px;">
                                                <button type="button"
                                                    onclick="clearDtField('sub_2e', 'input_submission_deadline_2e', 'display_submission_deadline_2e')"
                                                    class="tender-btn-secondary"
                                                    style="padding:4px 10px;font-size:11.5px;">Clear</button>
                                                <button type="button" onclick="closeAllDtPopovers()"
                                                    class="tender-btn-primary"
                                                    style="padding:4px 12px;font-size:11.5px;">Done</button>
                                            </div>
                                        </div>
                                    </div>
                                    <span id="submission_2e_error" class="tender-field-error is-hidden"
                                        role="alert"></span>
                                </div>

                                <div class="tender-dt-wrapper">
                                    <label for="display_technical_opening_date" class="tender-label">
                                        Technical Opening Date &amp; Time <span style="color:#d97706;">(Stage 1)</span>
                                    </label>
                                    <div class="tender-icon-field">
                                        <button type="button" onclick="toggleDtPopover('tech_2e', 'date')"
                                            class="tender-icon-left" style="cursor:pointer;"
                                            aria-label="Choose technical opening date">
                                            <svg width="16" height="16" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </button>
                                        <input type="hidden" name="technical_opening_date"
                                            id="input_technical_opening_date"
                                            value="{{ $valTechOpen }}">
                                        <input type="text" id="display_technical_opening_date" readonly
                                            onclick="toggleDtPopover('tech_2e', 'date')"
                                            placeholder="27-Aug-2026  12:00 PM"
                                            class="tender-input tender-input-pl tender-input-pr"
                                            style="cursor:pointer;">
                                        <button type="button" onclick="toggleDtPopover('tech_2e', 'time')"
                                            class="tender-icon-right" aria-label="Choose technical opening time">
                                            <svg width="16" height="16" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </button>

                                        <div id="popover_tech_2e" class="tender-dt-popover is-hidden">
                                            <div class="tender-dt-pop-row">
                                                <div>
                                                    <label class="tender-label"
                                                        style="font-size:11px;margin-bottom:3px;">Date</label>
                                                    <input type="date" id="date_tech_2e"
                                                        class="tender-input tender-input-sm"
                                                        onchange="syncDtFromParts('tech_2e', 'input_technical_opening_date', 'display_technical_opening_date')">
                                                </div>
                                                <div>
                                                    <label class="tender-label"
                                                        style="font-size:11px;margin-bottom:3px;">Time (PKT)</label>
                                                    <input type="time" id="time_tech_2e"
                                                        class="tender-input tender-input-sm"
                                                        onchange="syncDtFromParts('tech_2e', 'input_technical_opening_date', 'display_technical_opening_date')">
                                                </div>
                                            </div>
                                            <div style="display:flex;justify-content:flex-end;gap:6px;">
                                                <button type="button"
                                                    onclick="clearDtField('tech_2e', 'input_technical_opening_date', 'display_technical_opening_date')"
                                                    class="tender-btn-secondary"
                                                    style="padding:4px 10px;font-size:11.5px;">Clear</button>
                                                <button type="button" onclick="closeAllDtPopovers()"
                                                    class="tender-btn-primary"
                                                    style="padding:4px 12px;font-size:11.5px;">Done</button>
                                            </div>
                                        </div>
                                    </div>
                                    @error('technical_opening_date')<span
                                    class="tender-field-error">{{ $message }}</span>@enderror
                                </div>

                                <div class="tender-dt-wrapper">
                                    <label for="display_financial_opening_date" class="tender-label">
                                        Financial Opening Date &amp; Time <span style="color:#047857;">(Stage 2)</span>
                                    </label>
                                    <div class="tender-icon-field">
                                        <button type="button" onclick="toggleDtPopover('fin_2e', 'date')"
                                            class="tender-icon-left" style="cursor:pointer;"
                                            aria-label="Choose financial opening date">
                                            <svg width="16" height="16" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </button>
                                        <input type="hidden" name="financial_opening_date"
                                            id="input_financial_opening_date"
                                            value="{{ $valFinOpen }}">
                                        <input type="text" id="display_financial_opening_date" readonly
                                            onclick="toggleDtPopover('fin_2e', 'date')"
                                            placeholder="28-Aug-2026  12:00 PM"
                                            class="tender-input tender-input-pl tender-input-pr"
                                            style="cursor:pointer;">
                                        <button type="button" onclick="toggleDtPopover('fin_2e', 'time')"
                                            class="tender-icon-right" aria-label="Choose financial opening time">
                                            <svg width="16" height="16" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </button>

                                        <div id="popover_fin_2e" class="tender-dt-popover is-hidden">
                                            <div class="tender-dt-pop-row">
                                                <div>
                                                    <label class="tender-label"
                                                        style="font-size:11px;margin-bottom:3px;">Date</label>
                                                    <input type="date" id="date_fin_2e"
                                                        class="tender-input tender-input-sm"
                                                        onchange="syncDtFromParts('fin_2e', 'input_financial_opening_date', 'display_financial_opening_date')">
                                                </div>
                                                <div>
                                                    <label class="tender-label"
                                                        style="font-size:11px;margin-bottom:3px;">Time (PKT)</label>
                                                    <input type="time" id="time_fin_2e"
                                                        class="tender-input tender-input-sm"
                                                        onchange="syncDtFromParts('fin_2e', 'input_financial_opening_date', 'display_financial_opening_date')">
                                                </div>
                                            </div>
                                            <div style="display:flex;justify-content:flex-end;gap:6px;">
                                                <button type="button"
                                                    onclick="clearDtField('fin_2e', 'input_financial_opening_date', 'display_financial_opening_date')"
                                                    class="tender-btn-secondary"
                                                    style="padding:4px 10px;font-size:11.5px;">Clear</button>
                                                <button type="button" onclick="closeAllDtPopovers()"
                                                    class="tender-btn-primary"
                                                    style="padding:4px 12px;font-size:11.5px;">Done</button>
                                            </div>
                                        </div>
                                    </div>
                                    @error('financial_opening_date')<span
                                    class="tender-field-error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- =============================================================
                     SECTION 3: ELIGIBILITY & DOCUMENTATION
                     ============================================================= -->
                <div class="tender-section-card">
                    <div class="tender-section-bar">
                        <div class="tender-curved-tab">
                            <span class="tender-tab-circle" aria-hidden="true">
                                <i class="fa-solid fa-shield-halved"></i>
                            </span>
                            <span>Eligibility &amp; Documentation</span>
                        </div>
                        <svg class="tender-curved-tab-cap" viewBox="0 0 34 46" preserveAspectRatio="none"
                            aria-hidden="true">
                            <path d="M0,0 L0,46 C15,46 19,0 34,0 Z" fill="#0866D9"></path>
                        </svg>
                    </div>

                    <div class="tender-section-body">
                        <div class="tender-grid-2">
                            <!-- Vendor Eligibility -->
                            <div>
                                <label for="input_requirements" class="tender-label">
                                    Vendor Eligibility Criteria &amp; Compliance Requirements <span
                                        class="tender-req">*</span>
                                </label>
                                <div class="tender-textarea-wrap">
                                    <textarea name="requirements" id="input_requirements" rows="4" required
                                        aria-required="true" maxlength="500"
                                        placeholder="Enter eligibility criteria, compliance requirements and other terms..."
                                        oninput="document.getElementById('requirements_count').textContent = this.value.length + ' / 500'; showInlineError('requirements_error', '');"
                                        class="tender-textarea"
                                        style="min-height: 106px;">{{ $valReq }}</textarea>
                                    <span id="requirements_count"
                                        class="tender-char-count">{{ strlen((string) $valReq) }} / 500</span>
                                </div>
                                <span id="requirements_error" class="tender-field-error is-hidden" role="alert"></span>
                                @error('requirements')<span class="tender-field-error">{{ $message }}</span>@enderror
                            </div>

                            <!-- Tender Document Upload -->
                            <div>
                                <label for="tender_document_file" class="tender-label">
                                    Tender Document <span class="tender-req">*</span>
                                </label>

                                <div style="position: relative;">
                                    <input type="file" name="document" id="tender_document_file"
                                        accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.zip" class="sr-only" onclick="this.value=null"
                                        onchange="handleFileSelect(this)" aria-required="true">

                                    <!-- Empty Drop Zone -->
                                    <label for="tender_document_file" id="tender_file_empty_box"
                                        ondragover="event.preventDefault(); this.classList.add('is-dragover');"
                                        ondragleave="this.classList.remove('is-dragover');"
                                        ondrop="event.preventDefault(); this.classList.remove('is-dragover'); handleFileDrop(event);"
                                        class="tender-dropzone {{ $hasExistingDoc ? 'is-hidden' : '' }}">
                                        <svg width="32" height="32"
                                            style="color:#0866D9; margin-bottom:4px; pointer-events:none;" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9"
                                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M12 13v6m0-6l-2.5 2.5M12 13l2.5 2.5" />
                                        </svg>
                                        <div
                                            style="font-size:13px; font-weight:600; color:#0b2863; pointer-events:none;">
                                            Drag &amp; drop files here or <span
                                                style="color:#0866D9; font-weight:700;">click to upload</span>
                                        </div>
                                        <p style="font-size:11px; color:#4b6794; margin:3px 0 0; pointer-events:none;">
                                            Supports PDF, DOC, DOCX, JPEG, PNG, ZIP &bull; Max size 10 MB
                                        </p>
                                    </label>

                                    <!-- Upload Progress Bar -->
                                    <div id="tender_upload_progress_box" class="tender-upload-progress is-hidden">
                                        <div
                                            style="display:flex;justify-content:space-between;font-size:11.5px;font-weight:600;color:#0b2863;">
                                            <span>Preparing document...</span>
                                            <span id="tender_upload_pct">0%</span>
                                        </div>
                                        <div class="tender-upload-bar-track">
                                            <div id="tender_upload_bar" class="tender-upload-bar-fill"></div>
                                        </div>
                                    </div>

                                    <!-- Selected File Preview -->
                                    <div id="tender_file_selected_box" class="tender-file-selected {{ $hasExistingDoc ? '' : 'is-hidden' }}">
                                        <div style="display:flex; align-items:center; gap:10px; min-width:0; flex:1;">
                                            <div
                                                style="width:36px; height:36px; border-radius:8px; background:#d1fae5; color:#047857; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                                <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                            <div style="min-width:0; flex:1;">
                                                <div id="preview_filename"
                                                    style="font-size:13px; font-weight:700; color:#0f172a; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                                    {{ $hasExistingDoc ? basename($tender->document_path) : 'document.pdf' }}</div>
                                                <div id="preview_filesize"
                                                    style="font-size:11px; color:#475569; font-weight:500;">{{ $hasExistingDoc ? 'Existing Uploaded Document' : '0 KB' }}</div>
                                            </div>
                                        </div>
                                        <div
                                            style="display:flex; align-items:center; gap:6px; flex-wrap:wrap; flex-shrink:0;">
                                            @if($hasExistingDoc)
                                                <a id="existing_doc_download" href="{{ route('tenders.download-document', ['tender' => $tender->id, 'type' => 'document']) }}"
                                                    style="padding:6px 10px; background:#ffffff; border:1px solid #6ee7b7; border-radius:8px; color:#065f46; font-size:12px; font-weight:600; display:inline-flex; align-items:center; gap:4px; text-decoration:none;">
                                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                                    </svg>
                                                    <span>Download</span>
                                                </a>
                                            @else
                                                <button type="button" onclick="downloadSelectedFile()"
                                                    style="padding:6px 10px; background:#ffffff; border:1px solid #6ee7b7; border-radius:8px; color:#065f46; font-size:12px; font-weight:600; display:inline-flex; align-items:center; gap:4px; cursor:pointer;">
                                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                                    </svg>
                                                    <span>Download</span>
                                                </button>
                                            @endif
                                            <label for="tender_document_file"
                                                style="padding:6px 10px; background:#ffffff; border:1px solid #cbd5e1; border-radius:8px; color:#334155; font-size:12px; font-weight:600; cursor:pointer; display:inline-flex; align-items:center;">
                                                Change
                                            </label>
                                            <button type="button" onclick="removeSelectedFile()"
                                                style="padding:6px; background:transparent; border:none; color:#64748b; border-radius:8px; cursor:pointer;"
                                                title="Remove file" aria-label="Remove selected file">
                                                <svg width="16" height="16" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>

                                    <span id="tender_document_error" class="tender-field-error is-hidden"
                                        role="alert"></span>
                                    @error('document')<span class="tender-field-error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- =============================================================
                     SECTION 4: BIDDING DETAILS
                     ============================================================= -->
                <div class="tender-section-card">
                    <div class="tender-section-bar">
                        <div class="tender-curved-tab">
                            <span class="tender-tab-circle" aria-hidden="true">
                                <i class="fa-solid fa-gavel"></i>
                            </span>
                            <span>Bidding Details</span>
                        </div>
                        <svg class="tender-curved-tab-cap" viewBox="0 0 34 46" preserveAspectRatio="none"
                            aria-hidden="true">
                            <path d="M0,0 L0,46 C15,46 19,0 34,0 Z" fill="#0866D9"></path>
                        </svg>
                    </div>

                    <div class="tender-section-body">
                        <div class="tender-grid-2">
                            <div>
                                <label for="input_company_id" class="tender-label">
                                    Our Bidding Firm <span class="tender-req">*</span>
                                </label>
                                <div class="tender-select-wrap">
                                    <select name="company_id" id="input_company_id" class="tender-input">
                                        <option value="">-- Select Company (Optional) --</option>
                                        @foreach($companies as $comp)
                                            <option value="{{ $comp->id }}" {{ (string) $valCompanyId === (string) $comp->id ? 'selected' : '' }}>
                                                {{ $comp->company_name ?: $comp->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="tender-select-chevron" aria-hidden="true">
                                        <svg width="16" height="16" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </span>
                                </div>
                                @error('company_id')<span class="tender-field-error">{{ $message }}</span>@enderror
                            </div>

                            <div>
                                <label for="input_category" class="tender-label">
                                    Category <span class="tender-req">*</span>
                                </label>
                                <div class="tender-select-wrap" id="category_select_wrap">
                                    <select id="input_category_select" required aria-required="true"
                                        class="tender-input" onchange="handleCategoryChange(this.value)">
                                        @foreach($categoryOptions as $catOption)
                                            <option value="{{ $catOption }}" {{ $selectedCategory === $catOption ? 'selected' : '' }}>
                                                {{ $catOption }}
                                            </option>
                                        @endforeach
                                        <option value="__custom__">+ Add Custom Category...</option>
                                    </select>
                                    <span class="tender-select-chevron" aria-hidden="true">
                                        <svg width="16" height="16" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </span>
                                </div>
                                <input type="hidden" name="category" id="input_category" value="{{ $selectedCategory }}">
                                <div id="custom_category_wrap" class="is-hidden" style="margin-top:8px; display:flex; align-items:center; gap:8px;">
                                    <input type="text" id="input_category_custom" maxlength="100"
                                        placeholder="Enter custom category name (e.g. Stationery & Office Supplies)..."
                                        class="tender-input" oninput="syncCustomCategoryValue()">
                                    <button type="button" onclick="cancelCustomCategory()"
                                        style="height:38px; padding:0 12px; border-radius:8px; border:1.5px solid #9DC0EC; background:#F8FAFC; color:#0B2863; font-size:12px; font-weight:700; white-space:nowrap; cursor:pointer;"
                                        title="Back to preset categories">
                                        List
                                    </button>
                                </div>
                                @error('category')<span class="tender-field-error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- =============================================================
                     FOOTER ACTIONS: CANCEL, SAVE AS DRAFT, + CREATE TENDER
                     ============================================================= -->
                <div class="tender-footer">
                    <a href="{{ $cancelUrl }}" id="cancelReturnLink" class="tender-btn-secondary">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>{{ $cancelLabel }}</span>
                    </a>

                    <div class="tender-footer-actions">
                        <button type="submit" name="is_draft" value="1" formnovalidate onclick="isDraftSubmit = true;"
                            class="tender-btn-secondary">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                            </svg>
                            <span>Save as Draft</span>
                        </button>

                        <button type="submit" name="is_draft" value="0" onclick="isDraftSubmit = false;"
                            class="tender-btn-primary">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            <span>{{ $isEdit ? 'Update Tender' : 'Create Tender' }}</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        const IS_EDIT_MODE = @json($isEdit);
        const HAS_EXISTING_DOC = @json($hasExistingDoc);
        let selectedFileBlob = null;
        let isDraftSubmit = false;
        let formDirty = false;
        const MONTH_NAMES = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        function formatIsoToDisplay(isoStr) {
            if (!isoStr || !isoStr.includes('T')) return '';
            const [dPart, tPart] = isoStr.split('T');
            const [y, m, d] = dPart.split('-').map(Number);
            const [hhStr, mmStr] = tPart.split(':');
            if (!y || !m || !d) return '';
            let hh = parseInt(hhStr || '0', 10);
            const ampm = hh >= 12 ? 'PM' : 'AM';
            hh = hh % 12 || 12;
            const dayPad = String(d).padStart(2, '0');
            const hhPad = String(hh).padStart(2, '0');
            const mmPad = String(parseInt(mmStr || '0', 10)).padStart(2, '0');
            return `${dayPad}-${MONTH_NAMES[m - 1]}-${y}  ${hhPad}:${mmPad} ${ampm}`;
        }

        function initDtField(key, hiddenId, displayId) {
            const hiddenEl = document.getElementById(hiddenId);
            const displayEl = document.getElementById(displayId);
            const dateEl = document.getElementById('date_' + key);
            const timeEl = document.getElementById('time_' + key);
            if (!hiddenEl || !displayEl) return;
            if (hiddenEl.value) {
                const norm = hiddenEl.value.replace(' ', 'T').slice(0, 16);
                hiddenEl.value = norm;
                if (norm.includes('T')) {
                    const [dp, tp] = norm.split('T');
                    if (dateEl) dateEl.value = dp;
                    if (timeEl) timeEl.value = tp;
                    displayEl.value = formatIsoToDisplay(norm);
                }
            }
        }

        function closeAllDtPopovers() {
            document.querySelectorAll('.tender-dt-popover').forEach(p => p.classList.add('is-hidden'));
        }

        function toggleDtPopover(key, focusMode) {
            const pop = document.getElementById('popover_' + key);
            if (!pop) return;
            const wasOpen = !pop.classList.contains('is-hidden');
            closeAllDtPopovers();
            if (!wasOpen) {
                pop.classList.remove('is-hidden');
                const targetInput = document.getElementById((focusMode === 'time' ? 'time_' : 'date_') + key);
                if (targetInput) {
                    targetInput.focus();
                    if (typeof targetInput.showPicker === 'function') {
                        try { targetInput.showPicker(); } catch (e) { }
                    }
                }
            }
        }

        function syncDtFromParts(key, hiddenId, displayId, errId) {
            const dateEl = document.getElementById('date_' + key);
            const timeEl = document.getElementById('time_' + key);
            const hiddenEl = document.getElementById(hiddenId);
            const displayEl = document.getElementById(displayId);
            if (!dateEl || !timeEl || !hiddenEl || !displayEl) return;

            if (dateEl.value && !timeEl.value) {
                timeEl.value = '11:30';
            }
            if (dateEl.value && timeEl.value) {
                const iso = `${dateEl.value}T${timeEl.value.slice(0, 5)}`;
                hiddenEl.value = iso;
                displayEl.value = formatIsoToDisplay(iso);
                formDirty = true;
                if (errId) showInlineError(errId, '');
            }
        }

        function clearDtField(key, hiddenId, displayId) {
            const dateEl = document.getElementById('date_' + key);
            const timeEl = document.getElementById('time_' + key);
            const hiddenEl = document.getElementById(hiddenId);
            const displayEl = document.getElementById(displayId);
            if (dateEl) dateEl.value = '';
            if (timeEl) timeEl.value = '';
            if (hiddenEl) hiddenEl.value = '';
            if (displayEl) displayEl.value = '';
            closeAllDtPopovers();
        }

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.tender-dt-wrapper')) {
                closeAllDtPopovers();
            }
        });

        function selectProcedure(proc) {
            const rad1 = document.getElementById('proc_1e_radio');
            const rad2 = document.getElementById('proc_2e_radio');
            const lbl1 = document.getElementById('proc_1e_label');
            const lbl2 = document.getElementById('proc_2e_label');
            const box1 = document.getElementById('schedule_1e_container');
            const box2 = document.getElementById('schedule_2e_container');
            const subInput1 = document.getElementById('input_submission_deadline');
            const subInput2 = document.getElementById('input_submission_deadline_2e');

            if (proc === 'single_stage_one_envelope') {
                if (rad1) rad1.checked = true;
                if (lbl1) { lbl1.classList.add('tender-pill-active'); lbl1.classList.remove('tender-pill-inactive'); }
                if (lbl2) { lbl2.classList.add('tender-pill-inactive'); lbl2.classList.remove('tender-pill-active'); }
                if (box1) box1.classList.remove('is-hidden');
                if (box2) box2.classList.add('is-hidden');
                if (subInput2 && subInput1 && subInput2.value && !subInput1.value) {
                    subInput1.value = subInput2.value;
                    initDtField('sub_1e', 'input_submission_deadline', 'display_submission_deadline');
                }
            } else {
                if (rad2) rad2.checked = true;
                if (lbl2) { lbl2.classList.add('tender-pill-active'); lbl2.classList.remove('tender-pill-inactive'); }
                if (lbl1) { lbl1.classList.add('tender-pill-inactive'); lbl1.classList.remove('tender-pill-active'); }
                if (box1) box1.classList.add('is-hidden');
                if (box2) box2.classList.remove('is-hidden');
                if (subInput1 && subInput2 && subInput1.value && !subInput2.value) {
                    subInput2.value = subInput1.value;
                    initDtField('sub_2e', 'input_submission_deadline_2e', 'display_submission_deadline_2e');
                }
            }
        }

        function formatBudgetValue(raw) {
            const cleaned = String(raw || '').replace(/[^\d.]/g, '');
            if (!cleaned) return { display: '', raw: '' };
            const parts = cleaned.split('.');
            const intPart = parts[0].replace(/^0+(?=\d)/, '');
            const decPart = parts.length > 1 ? '.' + parts[1].slice(0, 2) : '';
            const formattedInt = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            return {
                display: formattedInt + decPart,
                raw: intPart + decPart
            };
        }

        function showInlineError(elId, msg) {
            const el = document.getElementById(elId);
            if (!el) return;
            if (msg) {
                el.textContent = msg;
                el.classList.remove('is-hidden');
            } else {
                el.textContent = '';
                el.classList.add('is-hidden');
            }
        }

        const budgetDisplayInput = document.getElementById('input_budget_display');
        const budgetHiddenInput = document.getElementById('input_budget');

        if (budgetDisplayInput && budgetHiddenInput) {
            const syncBudget = () => {
                const res = formatBudgetValue(budgetDisplayInput.value);
                budgetDisplayInput.value = res.display;
                budgetHiddenInput.value = res.raw;
                showInlineError('budget_error', '');
            };
            budgetDisplayInput.addEventListener('input', syncBudget);
            if (budgetDisplayInput.value) syncBudget();
        }

        const tenderForm = document.getElementById('tenderCreateForm');
        if (tenderForm) {
            tenderForm.addEventListener('input', () => { formDirty = true; });
            tenderForm.addEventListener('change', () => { formDirty = true; });
        }

        const cancelLink = document.getElementById('cancelReturnLink');
        if (cancelLink) {
            cancelLink.addEventListener('click', function (e) {
                if (formDirty) {
                    if (!confirm('Kya aap waqai bahar nikalna chahte hain?')) {
                        e.preventDefault();
                    }
                }
            });
        }

        document.getElementById('tenderCreateForm').addEventListener('submit', function (e) {
            const deptInput = document.getElementById('input_department_id');
            const titleInput = document.getElementById('input_title');
            const tenderNoInput = document.getElementById('input_tender_no');
            const reqInput = document.getElementById('input_requirements');
            const fileInput = document.getElementById('tender_document_file');
            const rad2 = document.getElementById('proc_2e_radio');
            const subInput1 = document.getElementById('input_submission_deadline');
            const subInput2 = document.getElementById('input_submission_deadline_2e');
            const openInput1 = document.getElementById('input_opening_date');

            if (tenderNoInput) {
                tenderNoInput.value = tenderNoInput.value.trim();
            }

            if (rad2 && rad2.checked && subInput2 && subInput1 && subInput2.value) {
                subInput1.value = subInput2.value;
            }

            ['department_error', 'title_error', 'tender_no_error', 'budget_error', 'submission_error', 'opening_error', 'submission_2e_error', 'requirements_error', 'tender_document_error']
                .forEach(id => showInlineError(id, ''));

            if (isDraftSubmit) {
                if ((!tenderNoInput || !tenderNoInput.value.trim()) && (!titleInput || !titleInput.value.trim())) {
                    e.preventDefault();
                    showInlineError('tender_no_error', 'Please enter at least a Reference Code or Tender Description for a draft.');
                    if (tenderNoInput) tenderNoInput.focus();
                }
                return;
            }

            let firstInvalidEl = null;
            const markInvalid = (el, errId, msg) => {
                showInlineError(errId, msg);
                if (!firstInvalidEl && el) firstInvalidEl = el;
            };

            if (!deptInput || !deptInput.value) {
                markInvalid(deptInput, 'department_error', 'Please select a Procuring Department / Agency.');
            }
            if (!tenderNoInput || !tenderNoInput.value.trim()) {
                markInvalid(tenderNoInput, 'tender_no_error', 'Tender # / Official Reference Code is required.');
            }
            if (!titleInput || !titleInput.value.trim()) {
                markInvalid(titleInput, 'title_error', 'Tender Description / Scope of Work is required.');
            }
            const budgetNum = parseFloat(budgetHiddenInput ? budgetHiddenInput.value : '0');
            if (!budgetHiddenInput || !budgetHiddenInput.value || isNaN(budgetNum) || budgetNum <= 0) {
                markInvalid(budgetDisplayInput, 'budget_error', 'Estimated Budget must be greater than 0.');
            }

            const now = new Date();
            const is2E = rad2 && rad2.checked;
            const activeSubHidden = is2E ? subInput2 : subInput1;
            const activeSubDisplay = document.getElementById(is2E ? 'display_submission_deadline_2e' : 'display_submission_deadline');
            const subErrId = is2E ? 'submission_2e_error' : 'submission_error';

            if (!activeSubHidden || !activeSubHidden.value) {
                markInvalid(activeSubDisplay, subErrId, 'Submission Deadline is required.');
            } else {
                const subDate = new Date(activeSubHidden.value);
                if (!IS_EDIT_MODE && subDate <= now) {
                    markInvalid(activeSubDisplay, subErrId, 'Submission Deadline must be in the future.');
                }
                if (!is2E) {
                    const openDisplay = document.getElementById('display_opening_date');
                    if (!openInput1 || !openInput1.value) {
                        markInvalid(openDisplay, 'opening_error', 'Bid Opening Date & Time is required.');
                    } else if (new Date(openInput1.value) < subDate) {
                        markInvalid(openDisplay, 'opening_error', 'Bid Opening Date & Time cannot be earlier than the Submission Deadline.');
                    }
                }
            }

            if (!reqInput || !reqInput.value.trim()) {
                markInvalid(reqInput, 'requirements_error', 'Vendor Eligibility Criteria & Compliance Requirements are required.');
            }
            if (!HAS_EXISTING_DOC && (!fileInput || !fileInput.files || !fileInput.files.length)) {
                markInvalid(document.getElementById('tender_file_empty_box'), 'tender_document_error', 'Tender Document upload is required.');
            }

            if (firstInvalidEl) {
                e.preventDefault();
                if (typeof firstInvalidEl.focus === 'function') firstInvalidEl.focus();
                firstInvalidEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });

        window.addEventListener('DOMContentLoaded', () => {
            initDtField('sub_1e', 'input_submission_deadline', 'display_submission_deadline');
            initDtField('open_1e', 'input_opening_date', 'display_opening_date');
            initDtField('sub_2e', 'input_submission_deadline_2e', 'display_submission_deadline_2e');
            initDtField('tech_2e', 'input_technical_opening_date', 'display_technical_opening_date');
            initDtField('fin_2e', 'input_financial_opening_date', 'display_financial_opening_date');

            const rad2 = document.getElementById('proc_2e_radio');
            if (rad2 && rad2.checked) {
                selectProcedure('single_stage_two_envelope');
            } else {
                selectProcedure('single_stage_one_envelope');
            }
        });

        // File Selection, Upload Progress & Validation (PDF, DOC, DOCX, JPEG, PNG, ZIP <= 10 MB)
        const TENDER_DOC_ALLOWED_EXT = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'zip'];
        const TENDER_DOC_MAX_BYTES = 10 * 1024 * 1024;

        function resetTenderFileBoxes(emptyBox, selectedBox, progressBox) {
            if (emptyBox) emptyBox.classList.remove('is-hidden');
            if (selectedBox) selectedBox.classList.add('is-hidden');
            if (progressBox) progressBox.classList.add('is-hidden');
        }

        function handleFileSelect(input) {
            const emptyBox = document.getElementById('tender_file_empty_box');
            const selectedBox = document.getElementById('tender_file_selected_box');
            const progressBox = document.getElementById('tender_upload_progress_box');
            const progressBar = document.getElementById('tender_upload_bar');
            const progressPct = document.getElementById('tender_upload_pct');
            const nameEl = document.getElementById('preview_filename');
            const sizeEl = document.getElementById('preview_filesize');

            if (input.files && input.files[0]) {
                const file = input.files[0];
                const ext = (file.name.split('.').pop() || '').toLowerCase();

                if (!TENDER_DOC_ALLOWED_EXT.includes(ext)) {
                    input.value = '';
                    resetTenderFileBoxes(emptyBox, selectedBox, progressBox);
                    showInlineError('tender_document_error', 'This file type is not supported.');
                    selectedFileBlob = null;
                    return;
                }
                if (file.size > TENDER_DOC_MAX_BYTES) {
                    input.value = '';
                    resetTenderFileBoxes(emptyBox, selectedBox, progressBox);
                    showInlineError('tender_document_error', 'File size exceeds 10 MB limit.');
                    selectedFileBlob = null;
                    return;
                }

                showInlineError('tender_document_error', '');
                selectedFileBlob = file;
                formDirty = true;

                nameEl.textContent = file.name;
                const sizeKb = (file.size / 1024).toFixed(1);
                const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
                sizeEl.textContent = file.size > 1048576 ? `${sizeMb} MB` : `${sizeKb} KB`;

                if (emptyBox) emptyBox.classList.add('is-hidden');
                if (progressBox && progressBar && progressPct) {
                    progressBox.classList.remove('is-hidden');
                    progressBar.style.width = '40%';
                    progressPct.textContent = '40%';
                    setTimeout(() => {
                        progressBar.style.width = '100%';
                        progressPct.textContent = '100%';
                    }, 120);
                    setTimeout(() => {
                        progressBox.classList.add('is-hidden');
                        if (selectedBox) selectedBox.classList.remove('is-hidden');
                    }, 340);
                } else if (selectedBox) {
                    selectedBox.classList.remove('is-hidden');
                }
            } else {
                resetTenderFileBoxes(emptyBox, selectedBox, progressBox);
                selectedFileBlob = null;
            }
        }

        function handleCategoryChange(val) {
            const customWrap = document.getElementById('custom_category_wrap');
            const customInput = document.getElementById('input_category_custom');
            const hiddenCat = document.getElementById('input_category');
            if (val === '__custom__') {
                if (customWrap) customWrap.classList.remove('is-hidden');
                if (hiddenCat) hiddenCat.value = customInput ? customInput.value.trim() : '';
                if (customInput) customInput.focus();
            } else {
                if (customWrap) customWrap.classList.add('is-hidden');
                if (hiddenCat) hiddenCat.value = val;
            }
        }

        function syncCustomCategoryValue() {
            const customInput = document.getElementById('input_category_custom');
            const hiddenCat = document.getElementById('input_category');
            if (hiddenCat && customInput) {
                hiddenCat.value = customInput.value.trim();
            }
        }

        function cancelCustomCategory() {
            const sel = document.getElementById('input_category_select');
            const customWrap = document.getElementById('custom_category_wrap');
            const customInput = document.getElementById('input_category_custom');
            const hiddenCat = document.getElementById('input_category');
            if (customWrap) customWrap.classList.add('is-hidden');
            if (customInput) customInput.value = '';
            if (sel) {
                sel.selectedIndex = 0;
                if (hiddenCat) hiddenCat.value = sel.value;
            }
        }

        function handleFileDrop(event) {
            const input = document.getElementById('tender_document_file');
            const dt = event.dataTransfer;
            if (!input || !dt || !dt.files || !dt.files.length) return;
            try { input.files = dt.files; } catch (err) { }
            handleFileSelect(input);
        }

        function removeSelectedFile() {
            const input = document.getElementById('tender_document_file');
            input.value = '';
            resetTenderFileBoxes(
                document.getElementById('tender_file_empty_box'),
                document.getElementById('tender_file_selected_box'),
                document.getElementById('tender_upload_progress_box')
            );
            showInlineError('tender_document_error', '');
            selectedFileBlob = null;
        }

        function downloadSelectedFile() {
            if (!selectedFileBlob) return;
            const fileUrl = URL.createObjectURL(selectedFileBlob);
            const a = document.createElement('a');
            a.href = fileUrl;
            a.download = selectedFileBlob.name;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            setTimeout(() => URL.revokeObjectURL(fileUrl), 1000);
        }
    </script>
</x-app-layout>