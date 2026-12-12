<x-app-layout>
    @php
        $isFromReports = request('from') === 'reports' || (str_contains(url()->previous(), 'reports') && !str_contains(url()->previous(), 'create'));
        $cancelUrl = $isFromReports ? route('tenders.reports') : route('tenders.index');
        $cancelLabel = $isFromReports ? 'Cancel & Return to Tender Management' : 'Cancel & Return to Directory';
        $categoryOptions = [
            'Audio-Video & IT Systems',
            'Civil Works & Construction',
            'Medical & Healthcare Logistics',
            'Electrical & Power Systems',
        ];
        $selectedCategory = old('category', 'Audio-Video & IT Systems');
        if ($selectedCategory && !in_array($selectedCategory, $categoryOptions, true)) {
            $categoryOptions[] = $selectedCategory;
        }
    @endphp

    <style>
        /* =========================================================
           GLOBAL ENTERPRISE TENDER DESIGN SYSTEM (EXPLICIT CSS)
           ========================================================= */
        .tender-enterprise-page {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(180deg, #e9f2fc 0%, #f2f7fd 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 14px 32px;
            color: #0b2863;
            overflow-x: clip;
            box-sizing: border-box;
        }
        .tender-enterprise-page *,
        .tender-enterprise-page *::before,
        .tender-enterprise-page *::after {
            box-sizing: border-box;
        }
        .tender-container {
            max-width: 1160px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        /* Top Banner Header */
        .tender-banner-card {
            background: linear-gradient(125deg, #ffffff 0%, #f4f8fe 52%, #dcebfa 100%);
            border: 1px solid #cbddf4;
            border-radius: 16px;
            padding: 14px 22px;
            box-shadow: 0 3px 14px rgba(11, 40, 99, 0.05);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .tender-banner-rays {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
        }
        .tender-banner-ray-1 {
            position: absolute;
            top: -20px;
            right: 170px;
            width: 130px;
            height: 150px;
            background: rgba(255, 255, 255, 0.45);
            transform: skewX(-28deg);
        }
        .tender-banner-ray-2 {
            position: absolute;
            top: -20px;
            right: 70px;
            width: 75px;
            height: 150px;
            background: rgba(255, 255, 255, 0.32);
            transform: skewX(-28deg);
        }
        .tender-banner-left {
            display: flex;
            align-items: center;
            gap: 16px;
            position: relative;
            z-index: 2;
            min-width: 0;
        }
        .tender-banner-icon {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            background: linear-gradient(145deg, #ffad33 0%, #f57c00 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 3px 8px rgba(245, 124, 0, 0.28);
        }
        .tender-banner-title {
            font-size: 22px;
            font-weight: 700;
            color: #0b2863;
            margin: 0;
            line-height: 1.2;
            letter-spacing: -0.01em;
        }
        .tender-banner-subtitle {
            font-size: 13px;
            font-weight: 400;
            color: #264579;
            margin: 3px 0 0;
            line-height: 1.35;
        }
        .tender-banner-building {
            display: none;
            position: relative;
            z-index: 2;
            flex-shrink: 0;
            margin-right: -12px;
            margin-bottom: -14px;
            pointer-events: none;
        }
        @media (min-width: 768px) {
            .tender-banner-building {
                display: block;
            }
        }

        /* Server Error Box */
        .tender-error-alert {
            padding: 14px 16px;
            background: #fff1f2;
            border: 1px solid #fecdd3;
            border-radius: 12px;
            color: #9f1239;
            font-size: 12px;
            font-weight: 600;
        }

        /* Form Wrapper */
        .tender-form {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        /* Mode & Procedure Toolbar */
        .tender-toolbar-card {
            background: linear-gradient(180deg, #fafcff 0%, #f1f6fd 100%);
            border: 1px solid #cbddf4;
            border-radius: 12px;
            padding: 10px 22px;
            box-shadow: 0 2px 8px rgba(11, 40, 99, 0.03);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px 24px;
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

        /* Radio Pills */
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
            background: linear-gradient(180deg, #fffaf0 0%, #fef2d8 100%);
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

        /* Section Cards & Flush Royal-Blue Header Tabs */
        .tender-section-card {
            background: #ffffff;
            border: 1px solid #cbddf4;
            border-radius: 16px;
            box-shadow: 0 3px 12px rgba(11, 40, 99, 0.045);
            overflow: hidden;
        }
        .tender-section-header {
            background: linear-gradient(90deg, #dcebfa 0%, #ebf3fd 45%, #f7faff 100%);
            border-bottom: 1px solid #d5e4f7;
            display: flex;
            align-items: center;
        }
        .tender-section-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 24px 8px 16px;
            background: linear-gradient(180deg, #1b68de 0%, #0d4bb3 100%);
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: -0.01em;
            border-top-left-radius: 15px;
            border-bottom-left-radius: 0;
            border-top-right-radius: 9999px;
            border-bottom-right-radius: 9999px;
            box-shadow: 0 2px 6px rgba(13, 75, 179, 0.24);
        }
        .tender-info-badge {
            width: 20px;
            height: 20px;
            border-radius: 9999px;
            background: #ffffff;
            color: #1254c4;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 800;
            line-height: 1;
            flex-shrink: 0;
        }
        .tender-section-body {
            padding: 16px 20px 18px;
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
            gap: 14px;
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

        /* Form Labels & Inputs */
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
            border: 1px solid #bfd3ec;
            background-color: #ffffff;
            color: #0b2863;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.4;
            font-weight: 500;
            padding: 0 12px;
            height: 38px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .tender-input-sm {
            height: 36px;
        }
        .tender-textarea {
            width: 100%;
            min-width: 0;
            border: 1px solid #bfd3ec;
            background-color: #ffffff;
            color: #0b2863;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.45;
            font-weight: 400;
            padding: 9px 12px 24px 12px;
            resize: vertical;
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
            border-color: #1660d3;
            box-shadow: 0 0 0 3px rgba(22, 96, 211, 0.14);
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
            background: rgba(255, 255, 255, 0.9);
            padding: 0 3px;
            border-radius: 3px;
        }

        /* Input With Icons */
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
        }
        .tender-input-pl {
            padding-left: 36px;
        }
        .tender-input-pr {
            padding-right: 36px;
        }
        .tender-datetime-input::-webkit-calendar-picker-indicator {
            opacity: 0;
            position: absolute;
            right: 0;
            width: 36px;
            height: 100%;
            cursor: pointer;
        }

        /* Drop Zone & Selected File */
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
            border-color: #1660d3;
            background: #edf4ff;
        }
        .tender-file-selected {
            padding: 14px;
            background: #ecfdf5;
            border: 1px solid #6ee7b7;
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
            padding: 6px 0 12px;
        }
        .tender-footer-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }
        .tender-btn-secondary {
            background: #ffffff;
            border: 1px solid #9dbbe3;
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
            border-color: #1252b8;
        }
        .tender-btn-primary {
            background: linear-gradient(180deg, #ffab2e 0%, #f57c00 100%);
            border: 1px solid #e67300;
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
            background: linear-gradient(180deg, #ffb647 0%, #fb8c00 100%);
            box-shadow: 0 4px 14px rgba(245, 124, 0, 0.36);
        }
    </style>

    <div class="tender-enterprise-page">
        <div class="tender-container">

            <!-- TOP PAGE BANNER HEADER -->
            <div class="tender-banner-card">
                <div class="tender-banner-rays" aria-hidden="true">
                    <div class="tender-banner-ray-1"></div>
                    <div class="tender-banner-ray-2"></div>
                </div>

                <div class="tender-banner-left">
                    <div class="tender-banner-icon">
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                            <path d="M8 5.5C8 4.67157 8.67157 4 9.5 4H18.5L24 9.5V25.5C24 26.3284 23.3284 27 22.5 27H9.5C8.67157 27 8 26.3284 8 25.5V5.5Z" fill="#ffffff"/>
                            <path d="M18.5 4L24 9.5H19.5C18.9477 9.5 18.5 9.05228 18.5 8.5V4Z" fill="#ffd9a0"/>
                            <rect x="11" y="12" width="8" height="2" rx="1" fill="#f57c00"/>
                            <rect x="11" y="16" width="6" height="2" rx="1" fill="#f57c00"/>
                            <rect x="11" y="20" width="4.5" height="2" rx="1" fill="#f57c00"/>
                            <circle cx="22.5" cy="22.5" r="5.5" fill="#ffffff" stroke="#f57c00" stroke-width="1.5"/>
                            <path d="M22.5 19.8V25.2M19.8 22.5H25.2" stroke="#f57c00" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div style="min-width: 0;">
                        <h1 class="tender-banner-title">{{ __('Create New Tender') }}</h1>
                        <p class="tender-banner-subtitle">
                            Enter official procurement details, schedule, requirements, and document information.
                        </p>
                    </div>
                </div>

                <!-- Classical Capitol / Government Building Illustration -->
                <div class="tender-banner-building" aria-hidden="true">
                    <svg width="248" height="80" viewBox="0 0 260 88" fill="none">
                        <!-- Spire & Dome -->
                        <rect x="129" y="4" width="2" height="9" fill="#3a74cf"/>
                        <circle cx="130" cy="4" r="1.8" fill="#3a74cf"/>
                        <rect x="124" y="12" width="12" height="4" rx="1" fill="#6ca0e6"/>
                        <path d="M108 33C108 21.5 117.8 14 130 14C142.2 14 152 21.5 152 33H108Z" fill="#77a7e8"/>
                        <path d="M116 33C116 23.5 122 16 130 16C138 16 144 23.5 144 33" stroke="#d9e9fc" stroke-width="1.2"/>
                        <path d="M123 33C123 24 126 16 130 16C134 16 137 24 137 33" stroke="#d9e9fc" stroke-width="1.2"/>
                        <!-- Drum & Pediment -->
                        <rect x="103" y="33" width="54" height="6" rx="1" fill="#4b83d6"/>
                        <rect x="95" y="39" width="70" height="4" fill="#2c67c4"/>
                        <polygon points="130,36 162,48 98,48" fill="#5a90de"/>
                        <polygon points="130,39 154,46.5 106,46.5" fill="#d9e9fc"/>
                        <!-- Central Portico Columns -->
                        <rect x="96" y="48" width="68" height="3" fill="#245cb8"/>
                        <rect x="101" y="51" width="5" height="22" fill="#4f87d9"/>
                        <rect x="111" y="51" width="5" height="22" fill="#4f87d9"/>
                        <rect x="121" y="51" width="5" height="22" fill="#4f87d9"/>
                        <rect x="134" y="51" width="5" height="22" fill="#4f87d9"/>
                        <rect x="144" y="51" width="5" height="22" fill="#4f87d9"/>
                        <rect x="154" y="51" width="5" height="22" fill="#4f87d9"/>
                        <!-- Central Arch Door -->
                        <rect x="92" y="73" width="76" height="15" fill="#245cb8"/>
                        <path d="M124 88V79C124 75.7 126.7 73 130 73C133.3 73 136 75.7 136 79V88H124Z" fill="#dceafd"/>
                        <!-- Left Wing -->
                        <rect x="44" y="54" width="48" height="34" fill="#89b5ec"/>
                        <rect x="42" y="51" width="52" height="3.5" fill="#4b83d6"/>
                        <rect x="50" y="59" width="5" height="8" rx="1" fill="#1e53ab"/>
                        <rect x="60" y="59" width="5" height="8" rx="1" fill="#1e53ab"/>
                        <rect x="70" y="59" width="5" height="8" rx="1" fill="#1e53ab"/>
                        <rect x="80" y="59" width="5" height="8" rx="1" fill="#1e53ab"/>
                        <rect x="50" y="72" width="5" height="9" rx="1" fill="#1e53ab"/>
                        <rect x="60" y="72" width="5" height="9" rx="1" fill="#1e53ab"/>
                        <rect x="70" y="72" width="5" height="9" rx="1" fill="#1e53ab"/>
                        <rect x="80" y="72" width="5" height="9" rx="1" fill="#1e53ab"/>
                        <!-- Right Wing -->
                        <rect x="168" y="54" width="48" height="34" fill="#89b5ec"/>
                        <rect x="166" y="51" width="52" height="3.5" fill="#4b83d6"/>
                        <rect x="175" y="59" width="5" height="8" rx="1" fill="#1e53ab"/>
                        <rect x="185" y="59" width="5" height="8" rx="1" fill="#1e53ab"/>
                        <rect x="195" y="59" width="5" height="8" rx="1" fill="#1e53ab"/>
                        <rect x="205" y="59" width="5" height="8" rx="1" fill="#1e53ab"/>
                        <rect x="175" y="72" width="5" height="9" rx="1" fill="#1e53ab"/>
                        <rect x="185" y="72" width="5" height="9" rx="1" fill="#1e53ab"/>
                        <rect x="195" y="72" width="5" height="9" rx="1" fill="#1e53ab"/>
                        <rect x="205" y="72" width="5" height="9" rx="1" fill="#1e53ab"/>
                        <!-- Pixel Fade Edges -->
                        <rect x="24" y="68" width="4" height="4" fill="#89b5ec" opacity="0.6"/>
                        <rect x="30" y="74" width="4" height="4" fill="#5a90de" opacity="0.7"/>
                        <rect x="36" y="68" width="4" height="4" fill="#5a90de" opacity="0.75"/>
                        <rect x="36" y="80" width="4" height="4" fill="#2c67c4" opacity="0.8"/>
                        <rect x="220" y="68" width="4" height="4" fill="#5a90de" opacity="0.75"/>
                        <rect x="226" y="74" width="4" height="4" fill="#5a90de" opacity="0.7"/>
                        <rect x="232" y="68" width="4" height="4" fill="#89b5ec" opacity="0.6"/>
                        <rect x="220" y="80" width="4" height="4" fill="#2c67c4" opacity="0.8"/>
                    </svg>
                </div>
            </div>

            <!-- SERVER VALIDATION ERRORS -->
            @if (isset($errors) && $errors->any())
                <div class="tender-error-alert" role="alert">
                    <div style="display:flex; align-items:center; gap:6px; font-weight:700;">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                        <span>Please correct the following errors:</span>
                    </div>
                    <ul style="margin: 6px 0 0 18px; padding: 0; list-style: disc;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- MAIN FORM -->
            <form method="POST" action="{{ route('tenders.store') }}" enctype="multipart/form-data" id="tenderCreateForm" class="tender-form">
                @csrf

                <!-- MODE & PROCEDURE BAR -->
                <div class="tender-toolbar-card">
                    <div class="tender-toolbar-group">
                        <span class="tender-toolbar-label">Mode:</span>
                        <label id="card_type_tender" class="tender-pill tender-pill-active" style="cursor: default;">
                            <span class="tender-radio-outer">
                                <span class="tender-radio-inner"></span>
                            </span>
                            <input type="hidden" name="tender_type" id="mode_tender_radio" value="tender">
                            <span>Tender (Paper)</span>
                        </label>
                    </div>

                    <div class="tender-toolbar-divider"></div>

                    <div class="tender-toolbar-group">
                        <span class="tender-toolbar-label">Procedure:</span>
                        <label id="proc_1e_label" onclick="selectProcedure('single_stage_one_envelope')" class="tender-pill tender-pill-active">
                            <input type="radio" name="bidding_procedure" id="proc_1e_radio" value="single_stage_one_envelope"
                                   {{ old('bidding_procedure', 'single_stage_one_envelope') === 'single_stage_one_envelope' ? 'checked' : '' }} class="is-hidden">
                            <span class="tender-radio-outer">
                                <span class="tender-radio-inner"></span>
                            </span>
                            <span>Single Stage 1E</span>
                        </label>

                        <label id="proc_2e_label" onclick="selectProcedure('single_stage_two_envelope')" class="tender-pill tender-pill-inactive">
                            <input type="radio" name="bidding_procedure" id="proc_2e_radio" value="single_stage_two_envelope"
                                   {{ old('bidding_procedure') === 'single_stage_two_envelope' ? 'checked' : '' }} class="is-hidden">
                            <span class="tender-radio-outer">
                                <span class="tender-radio-inner"></span>
                            </span>
                            <span>Single Stage 2E</span>
                        </label>
                    </div>
                </div>

                <!-- ======================================================== -->
                <!-- SECTION 1: GENERAL INFORMATION                            -->
                <!-- ======================================================== -->
                <div class="tender-section-card">
                    <div class="tender-section-header">
                        <div class="tender-section-tab">
                            <span class="tender-info-badge">i</span>
                            <span>General Information</span>
                        </div>
                    </div>

                    <div class="tender-section-body">
                        <div class="tender-grid-2">
                            <!-- Left Column -->
                            <div class="tender-col-stack">
                                <div>
                                    <label for="input_department_id" class="tender-label">
                                        Procuring Department / Agency <span class="tender-req">*</span>
                                    </label>
                                    <select name="department_id" id="input_department_id" required aria-required="true" class="tender-input">
                                        <option value="">-- Choose Department / Client --</option>
                                        @foreach($departments as $dept)
                                            <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                                {{ $dept->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('department_id')<span class="tender-field-error">{{ $message }}</span>@enderror
                                </div>

                                <div>
                                    <label for="input_title" class="tender-label">
                                        Tender Description / Scope of Work <span class="tender-req">*</span>
                                    </label>
                                    <div class="tender-textarea-wrap">
                                        <textarea name="title" id="input_title" rows="3" required aria-required="true" maxlength="1000"
                                                  placeholder="Enter tender description, scope of work and other details..."
                                                  oninput="document.getElementById('title_count').textContent = this.value.length + ' / 1000';"
                                                  class="tender-textarea" style="min-height: 82px;">{{ old('title') }}</textarea>
                                        <span id="title_count" class="tender-char-count">{{ strlen(old('title', '')) }} / 1000</span>
                                    </div>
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
                                        <input type="text" name="tender_no" id="input_tender_no" value="{{ old('tender_no') }}"
                                               placeholder="TND-2026-001"
                                               maxlength="255" autocomplete="off" required aria-required="true"
                                               onblur="this.value = this.value.trim();"
                                               class="tender-input tender-input-sm">
                                    </div>
                                    @error('tender_no')<span class="tender-field-error">{{ $message }}</span>@enderror
                                </div>

                                <div>
                                    <div class="tender-inline-row">
                                        <label for="input_budget_display" class="tender-label">
                                            Estimated Budget (PKR) <span class="tender-req">*</span>
                                        </label>
                                        <div>
                                            <input type="hidden" name="budget" id="input_budget" value="{{ old('budget') }}">
                                            <input type="text" id="input_budget_display" inputmode="decimal" autocomplete="off" required aria-required="true"
                                                   placeholder="12,500,000"
                                                   value="{{ old('budget') }}"
                                                   class="tender-input tender-input-sm">
                                        </div>
                                    </div>
                                    <span id="budget_error" class="tender-field-error is-hidden" role="alert"></span>
                                    @error('budget')<span class="tender-field-error">{{ $message }}</span>@enderror
                                </div>

                                <div>
                                    <label for="input_contact_person" class="tender-label">
                                        Contact Person (Name, Designation or Phone Number) <span class="tender-opt">(Optional)</span>
                                    </label>
                                    <div class="tender-icon-field">
                                        <span class="tender-icon-left" style="pointer-events: none;">
                                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        </span>
                                        <input type="text" name="contact_person" id="input_contact_person" value="{{ old('contact_person') }}"
                                               maxlength="150"
                                               placeholder="e.g. Engr. Tariq (XEN) - 0300-1234567"
                                               class="tender-input tender-input-pl">
                                    </div>
                                    @error('contact_person')<span class="tender-field-error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ======================================================== -->
                <!-- SECTION 2: SCHEDULE & TIMELINE                            -->
                <!-- ======================================================== -->
                <div class="tender-section-card">
                    <div class="tender-section-header">
                        <div class="tender-section-tab">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Schedule &amp; Timeline</span>
                        </div>
                    </div>

                    <div class="tender-section-body">
                        <!-- 1E Single Opening Date View -->
                        <div id="schedule_1e_container" class="tender-grid-2">
                            <div>
                                <label for="input_submission_deadline" class="tender-label">
                                    Tender Submission Date &amp; Time <span class="tender-req">*</span>
                                </label>
                                <div class="tender-icon-field">
                                    <button type="button" onclick="openDateTimePicker('input_submission_deadline')" class="tender-icon-left" style="cursor:pointer;" aria-label="Select submission date">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </button>
                                    <input type="datetime-local" name="submission_deadline" id="input_submission_deadline" required aria-required="true"
                                           value="{{ old('submission_deadline') }}"
                                           class="tender-input tender-input-pl tender-input-pr tender-datetime-input">
                                    <button type="button" onclick="openDateTimePicker('input_submission_deadline')" class="tender-icon-right" aria-label="Select submission time">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </button>
                                </div>
                                <span id="submission_error" class="tender-field-error is-hidden" role="alert"></span>
                                @error('submission_deadline')<span class="tender-field-error">{{ $message }}</span>@enderror
                            </div>

                            <div>
                                <label for="input_opening_date" class="tender-label">
                                    Tender / Bid Opening Date (Technical &amp; Financial) <span class="tender-req">*</span>
                                </label>
                                <div class="tender-icon-field">
                                    <button type="button" onclick="openDateTimePicker('input_opening_date')" class="tender-icon-left" style="cursor:pointer;" aria-label="Select opening date">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </button>
                                    <input type="datetime-local" name="opening_date" id="input_opening_date" required aria-required="true"
                                           value="{{ old('opening_date') }}"
                                           class="tender-input tender-input-pl tender-input-pr tender-datetime-input">
                                    <button type="button" onclick="openDateTimePicker('input_opening_date')" class="tender-icon-right" aria-label="Select opening time">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </button>
                                </div>
                                <span id="opening_error" class="tender-field-error is-hidden" role="alert"></span>
                                @error('opening_date')<span class="tender-field-error">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <!-- 2E Two Envelopes Opening Dates View -->
                        <div id="schedule_2e_container" class="is-hidden">
                            <div class="tender-grid-3">
                                <div>
                                    <label for="input_submission_deadline_2e" class="tender-label">
                                        Tender Submission Date &amp; Time <span class="tender-req">*</span>
                                    </label>
                                    <div class="tender-icon-field">
                                        <button type="button" onclick="openDateTimePicker('input_submission_deadline_2e')" class="tender-icon-left" style="cursor:pointer;" aria-label="Select 2E submission date">
                                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </button>
                                        <input type="datetime-local" name="submission_deadline_2e" id="input_submission_deadline_2e"
                                               value="{{ old('submission_deadline') }}"
                                               class="tender-input tender-input-pl tender-input-pr tender-datetime-input">
                                        <button type="button" onclick="openDateTimePicker('input_submission_deadline_2e')" class="tender-icon-right" aria-label="Select 2E submission time">
                                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </button>
                                    </div>
                                    <span id="submission_2e_error" class="tender-field-error is-hidden" role="alert"></span>
                                </div>

                                <div>
                                    <label for="input_technical_opening_date" class="tender-label">
                                        Technical Opening Date &amp; Time <span style="color:#d97706;">(Stage 1)</span>
                                    </label>
                                    <div class="tender-icon-field">
                                        <button type="button" onclick="openDateTimePicker('input_technical_opening_date')" class="tender-icon-left" style="cursor:pointer;" aria-label="Select technical opening date">
                                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </button>
                                        <input type="datetime-local" name="technical_opening_date" id="input_technical_opening_date"
                                               value="{{ old('technical_opening_date') }}"
                                               class="tender-input tender-input-pl tender-input-pr tender-datetime-input">
                                        <button type="button" onclick="openDateTimePicker('input_technical_opening_date')" class="tender-icon-right" aria-label="Select technical opening time">
                                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </button>
                                    </div>
                                    @error('technical_opening_date')<span class="tender-field-error">{{ $message }}</span>@enderror
                                </div>

                                <div>
                                    <label for="input_financial_opening_date" class="tender-label">
                                        Financial Opening Date &amp; Time <span style="color:#047857;">(Stage 2)</span>
                                    </label>
                                    <div class="tender-icon-field">
                                        <button type="button" onclick="openDateTimePicker('input_financial_opening_date')" class="tender-icon-left" style="cursor:pointer;" aria-label="Select financial opening date">
                                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </button>
                                        <input type="datetime-local" name="financial_opening_date" id="input_financial_opening_date"
                                               value="{{ old('financial_opening_date') }}"
                                               class="tender-input tender-input-pl tender-input-pr tender-datetime-input">
                                        <button type="button" onclick="openDateTimePicker('input_financial_opening_date')" class="tender-icon-right" aria-label="Select financial opening time">
                                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </button>
                                    </div>
                                    @error('financial_opening_date')<span class="tender-field-error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ======================================================== -->
                <!-- SECTION 3: ELIGIBILITY & DOCUMENTATION                    -->
                <!-- ======================================================== -->
                <div class="tender-section-card">
                    <div class="tender-section-header">
                        <div class="tender-section-tab">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span>Eligibility &amp; Documentation</span>
                        </div>
                    </div>

                    <div class="tender-section-body">
                        <div class="tender-grid-2">
                            <!-- Vendor Eligibility -->
                            <div>
                                <label for="input_requirements" class="tender-label">
                                    Vendor Eligibility Criteria &amp; Compliance Requirements <span class="tender-req">*</span>
                                </label>
                                <div class="tender-textarea-wrap">
                                    <textarea name="requirements" id="input_requirements" rows="4" required aria-required="true" maxlength="500"
                                              placeholder="Enter eligibility criteria, compliance requirements and other terms..."
                                              oninput="document.getElementById('requirements_count').textContent = this.value.length + ' / 500';"
                                              class="tender-textarea" style="min-height: 106px;">{{ old('requirements') }}</textarea>
                                    <span id="requirements_count" class="tender-char-count">{{ strlen(old('requirements', '')) }} / 500</span>
                                </div>
                                @error('requirements')<span class="tender-field-error">{{ $message }}</span>@enderror
                            </div>

                            <!-- Tender Document Upload -->
                            <div>
                                <label for="tender_document_file" class="tender-label">
                                    Tender Document <span class="tender-req">*</span>
                                </label>

                                <div style="position: relative;">
                                    <input type="file" name="document" id="tender_document_file" accept=".pdf,.docx,.zip" class="sr-only" onclick="this.value=null" onchange="handleFileSelect(this)" required aria-required="true">

                                    <!-- Empty Drop Zone -->
                                    <label for="tender_document_file" id="tender_file_empty_box"
                                           ondragover="event.preventDefault(); this.classList.add('is-dragover');"
                                           ondragleave="this.classList.remove('is-dragover');"
                                           ondrop="event.preventDefault(); this.classList.remove('is-dragover'); handleFileDrop(event);"
                                           class="tender-dropzone">
                                        <svg width="32" height="32" style="color:#1660d3; margin-bottom:4px; pointer-events:none;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M12 13v6m0-6l-2.5 2.5M12 13l2.5 2.5"/>
                                        </svg>
                                        <div style="font-size:13px; font-weight:600; color:#0b2863; pointer-events:none;">
                                            Drag &amp; drop files here or <span style="color:#1660d3; font-weight:700; text-decoration:underline;">click to upload</span>
                                        </div>
                                        <p style="font-size:11px; color:#4b6794; margin:3px 0 0; pointer-events:none;">
                                            Supports PDF, DOCX, ZIP &bull; Max size 10 MB
                                        </p>
                                    </label>

                                    <span id="tender_document_error" class="tender-field-error is-hidden" role="alert"></span>
                                    @error('document')<span class="tender-field-error">{{ $message }}</span>@enderror

                                    <!-- Selected File Preview -->
                                    <div id="tender_file_selected_box" class="tender-file-selected is-hidden">
                                        <div style="display:flex; align-items:center; gap:10px; min-width:0; flex:1;">
                                            <div style="width:36px; height:36px; border-radius:8px; background:#d1fae5; color:#047857; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                                <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/></svg>
                                            </div>
                                            <div style="min-width:0; flex:1;">
                                                <div id="preview_filename" style="font-size:13px; font-weight:700; color:#0f172a; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">document.pdf</div>
                                                <div id="preview_filesize" style="font-size:11px; color:#475569; font-weight:500;">0 KB</div>
                                            </div>
                                        </div>
                                        <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap; flex-shrink:0;">
                                            <button type="button" onclick="downloadSelectedFile()" style="padding:6px 10px; background:#ffffff; border:1px solid #6ee7b7; border-radius:8px; color:#065f46; font-size:12px; font-weight:600; display:inline-flex; align-items:center; gap:4px; cursor:pointer;">
                                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                                <span>Download</span>
                                            </button>
                                            <label for="tender_document_file" style="padding:6px 10px; background:#ffffff; border:1px solid #cbd5e1; border-radius:8px; color:#334155; font-size:12px; font-weight:600; cursor:pointer; display:inline-flex; align-items:center;">
                                                Change
                                            </label>
                                            <button type="button" onclick="removeSelectedFile()" style="padding:6px; background:transparent; border:none; color:#64748b; border-radius:8px; cursor:pointer;" title="Remove file" aria-label="Remove selected file">
                                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ======================================================== -->
                <!-- SECTION 4: BIDDING DETAILS                                -->
                <!-- ======================================================== -->
                <div class="tender-section-card">
                    <div class="tender-section-header">
                        <div class="tender-section-tab">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>
                            <span>Bidding Details</span>
                        </div>
                    </div>

                    <div class="tender-section-body">
                        <div class="tender-grid-2">
                            <div>
                                <label for="input_company_id" class="tender-label">
                                    Our Bidding Firm <span class="tender-req">*</span>
                                </label>
                                <select name="company_id" id="input_company_id" class="tender-input">
                                    <option value="">-- Select Company (Optional) --</option>
                                    @foreach($companies as $comp)
                                        <option value="{{ $comp->id }}" {{ old('company_id') == $comp->id ? 'selected' : '' }}>
                                            {{ $comp->company_name ?: $comp->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('company_id')<span class="tender-field-error">{{ $message }}</span>@enderror
                            </div>

                            <div>
                                <label for="input_category" class="tender-label">
                                    Category <span class="tender-req">*</span>
                                </label>
                                <select name="category" id="input_category" required aria-required="true" class="tender-input">
                                    @foreach($categoryOptions as $catOption)
                                        <option value="{{ $catOption }}" {{ $selectedCategory === $catOption ? 'selected' : '' }}>
                                            {{ $catOption }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category')<span class="tender-field-error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ======================================================== -->
                <!-- FOOTER ACTIONS: CANCEL, SAVE DRAFT, CREATE TENDER         -->
                <!-- ======================================================== -->
                <div class="tender-footer">
                    <a href="{{ $cancelUrl }}" id="cancelReturnLink" class="tender-btn-secondary">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        <span>{{ $cancelLabel }}</span>
                    </a>

                    <div class="tender-footer-actions">
                        <button type="submit" name="is_draft" value="1" formnovalidate
                                onclick="isDraftSubmit = true;"
                                class="tender-btn-secondary">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            <span>Save as Draft</span>
                        </button>

                        <button type="submit" name="is_draft" value="0"
                                onclick="isDraftSubmit = false;"
                                class="tender-btn-primary">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                            <span>Create Tender</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        let selectedFileBlob = null;
        let selectedFileType = '';
        let isDraftSubmit = false;
        let formDirty = false;

        function selectProcedure(proc) {
            const rad1 = document.getElementById('proc_1e_radio');
            const rad2 = document.getElementById('proc_2e_radio');
            const lbl1 = document.getElementById('proc_1e_label');
            const lbl2 = document.getElementById('proc_2e_label');
            const box1 = document.getElementById('schedule_1e_container');
            const box2 = document.getElementById('schedule_2e_container');
            const subInput1 = document.getElementById('input_submission_deadline');
            const openInput1 = document.getElementById('input_opening_date');
            const subInput2 = document.getElementById('input_submission_deadline_2e');

            if (proc === 'single_stage_one_envelope') {
                if (rad1) rad1.checked = true;
                if (lbl1) { lbl1.classList.add('tender-pill-active'); lbl1.classList.remove('tender-pill-inactive'); }
                if (lbl2) { lbl2.classList.add('tender-pill-inactive'); lbl2.classList.remove('tender-pill-active'); }
                if (box1) box1.classList.remove('is-hidden');
                if (box2) box2.classList.add('is-hidden');
                if (subInput1) subInput1.required = true;
                if (openInput1) openInput1.required = true;
                if (subInput2) subInput2.required = false;
                if (subInput2 && subInput1 && subInput2.value && !subInput1.value) subInput1.value = subInput2.value;
            } else {
                if (rad2) rad2.checked = true;
                if (lbl2) { lbl2.classList.add('tender-pill-active'); lbl2.classList.remove('tender-pill-inactive'); }
                if (lbl1) { lbl1.classList.add('tender-pill-inactive'); lbl1.classList.remove('tender-pill-active'); }
                if (box1) box1.classList.add('is-hidden');
                if (box2) box2.classList.remove('is-hidden');
                if (subInput1) subInput1.required = false;
                if (openInput1) openInput1.required = false;
                if (subInput2) subInput2.required = true;
                if (subInput1 && subInput2 && subInput1.value && !subInput2.value) subInput2.value = subInput1.value;
            }
        }

        function openDateTimePicker(inputId) {
            const el = document.getElementById(inputId);
            if (!el) return;
            el.focus();
            if (typeof el.showPicker === 'function') {
                try {
                    el.showPicker();
                } catch (e) {
                    // Fallback to native focus
                }
            }
        }

        // Budget comma-formatting synced to hidden numeric `budget` field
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

        // Track dirty state for Cancel confirmation
        const tenderForm = document.getElementById('tenderCreateForm');
        if (tenderForm) {
            tenderForm.addEventListener('input', () => { formDirty = true; });
            tenderForm.addEventListener('change', () => { formDirty = true; });
        }

        const cancelLink = document.getElementById('cancelReturnLink');
        if (cancelLink) {
            cancelLink.addEventListener('click', function(e) {
                if (formDirty) {
                    if (!confirm('Kya aap waqai bahar nikalna chahte hain?')) {
                        e.preventDefault();
                    }
                }
            });
        }

        // Synchronize 1E/2E deadlines and run client-side validations on Create Tender
        document.getElementById('tenderCreateForm').addEventListener('submit', function(e) {
            const rad2 = document.getElementById('proc_2e_radio');
            const subInput1 = document.getElementById('input_submission_deadline');
            const subInput2 = document.getElementById('input_submission_deadline_2e');
            const openInput1 = document.getElementById('input_opening_date');
            const tenderNoInput = document.getElementById('input_tender_no');

            if (tenderNoInput) {
                tenderNoInput.value = tenderNoInput.value.trim();
            }

            if (rad2 && rad2.checked && subInput2 && subInput1 && subInput2.value) {
                subInput1.value = subInput2.value;
            }

            showInlineError('budget_error', '');
            showInlineError('submission_error', '');
            showInlineError('opening_error', '');
            showInlineError('submission_2e_error', '');

            if (isDraftSubmit) {
                return;
            }

            const budgetNum = parseFloat(budgetHiddenInput ? budgetHiddenInput.value : '0');
            if (!budgetHiddenInput || !budgetHiddenInput.value || isNaN(budgetNum) || budgetNum <= 0) {
                e.preventDefault();
                showInlineError('budget_error', 'Estimated Budget 0 se zyada hona chahiye.');
                if (budgetDisplayInput) budgetDisplayInput.focus();
                return;
            }

            const now = new Date();
            const is2E = rad2 && rad2.checked;
            const activeSubInput = is2E ? subInput2 : subInput1;

            if (activeSubInput && activeSubInput.value) {
                const subDate = new Date(activeSubInput.value);
                if (subDate <= now) {
                    e.preventDefault();
                    showInlineError(is2E ? 'submission_2e_error' : 'submission_error', 'Submission ka waqt mustaqbil me hona chahiye.');
                    activeSubInput.focus();
                    return;
                }
                if (!is2E && openInput1 && openInput1.value) {
                    const openDate = new Date(openInput1.value);
                    if (openDate < subDate) {
                        e.preventDefault();
                        showInlineError('opening_error', 'Bid Opening ka waqt Submission ke waqt se pehle nahi ho sakta.');
                        openInput1.focus();
                        return;
                    }
                }
            }
        });

        window.addEventListener('DOMContentLoaded', () => {
            const rad2 = document.getElementById('proc_2e_radio');
            if (rad2 && rad2.checked) {
                selectProcedure('single_stage_two_envelope');
            } else {
                selectProcedure('single_stage_one_envelope');
            }
        });

        // File Selection & Preview Handling (PDF / DOCX / ZIP, max 10 MB)
        const TENDER_DOC_ALLOWED_EXT = ['pdf', 'docx', 'zip'];
        const TENDER_DOC_MAX_BYTES = 10 * 1024 * 1024;

        function tenderDocError(msg) {
            showInlineError('tender_document_error', msg || '');
        }

        function resetTenderFileBoxes(emptyBox, selectedBox) {
            if (emptyBox) emptyBox.classList.remove('is-hidden');
            if (selectedBox) selectedBox.classList.add('is-hidden');
        }

        function handleFileSelect(input) {
            const emptyBox = document.getElementById('tender_file_empty_box');
            const selectedBox = document.getElementById('tender_file_selected_box');
            const nameEl = document.getElementById('preview_filename');
            const sizeEl = document.getElementById('preview_filesize');

            if (input.files && input.files[0]) {
                const file = input.files[0];
                const ext = (file.name.split('.').pop() || '').toLowerCase();

                if (!TENDER_DOC_ALLOWED_EXT.includes(ext)) {
                    input.value = '';
                    resetTenderFileBoxes(emptyBox, selectedBox);
                    tenderDocError('Yeh file type supported nahi hai.');
                    selectedFileBlob = null;
                    return;
                }
                if (file.size > TENDER_DOC_MAX_BYTES) {
                    input.value = '';
                    resetTenderFileBoxes(emptyBox, selectedBox);
                    tenderDocError('File ka size 10 MB se zyada hai.');
                    selectedFileBlob = null;
                    return;
                }

                tenderDocError('');
                selectedFileBlob = file;
                selectedFileType = file.type || ext;
                formDirty = true;

                nameEl.textContent = file.name;
                const sizeKb = (file.size / 1024).toFixed(1);
                const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
                sizeEl.textContent = file.size > 1048576 ? `${sizeMb} MB` : `${sizeKb} KB`;

                if (emptyBox) emptyBox.classList.add('is-hidden');
                if (selectedBox) selectedBox.classList.remove('is-hidden');
            } else {
                resetTenderFileBoxes(emptyBox, selectedBox);
                selectedFileBlob = null;
            }
        }

        function handleFileDrop(event) {
            const input = document.getElementById('tender_document_file');
            const dt = event.dataTransfer;
            if (!input || !dt || !dt.files || !dt.files.length) return;
            try { input.files = dt.files; } catch (err) { /* ignore */ }
            handleFileSelect(input);
        }

        function removeSelectedFile() {
            const input = document.getElementById('tender_document_file');
            input.value = '';
            const emptyBox = document.getElementById('tender_file_empty_box');
            const selectedBox = document.getElementById('tender_file_selected_box');
            resetTenderFileBoxes(emptyBox, selectedBox);
            tenderDocError('');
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