<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @php
        $initialStatus = old('status', $epad->canonicalStatusLabel() === 'Draft' ? 'Under Evaluation / Pending' : $epad->canonicalStatusLabel());
        $closingVal = old('closing_date', $epad->displayClosingDate()?->format('Y-m-d\TH:i') ?? now('Asia/Karachi')->format('Y-m-d\TH:i'));
        $awardDateVal = old('award_date', $epad->displayAwardDate()?->format('Y-m-d') ?? '');
        $loiDateVal = old('loi_issue_date', $epad->letter_of_intent_date ? \Carbon\Carbon::parse($epad->letter_of_intent_date)->format('Y-m-d') : '');
        $selectedCategory = old('procurement_type', in_array($epad->category, $procurementCategories, true) ? $epad->category : 'Goods');
        $selectedMethod = old('procurement_method', $epad->procurement_method ?: (in_array($epad->category, $procurementMethods, true) ? $epad->category : 'Petty Purchase'));
    @endphp

    <style>
        .epe-page,
        .epe-page *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .epe-page i[class*="fa-"] {
            box-sizing: border-box;
            line-height: 1;
        }
        .epe-page {
            background: #F4F7FB;
            min-height: calc(100vh - 64px);
            padding: 18px 20px 36px;
            --epe-tab-w: 295px;
        }
        .epe-shell {
            max-width: 1240px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* 1. MASTER HEADER BANNER (Locked PDF Standard) */
        .epe-banner {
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
        .epe-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }
        .epe-banner-secretariat {
            display: none;
            position: absolute;
            right: 22px;
            bottom: 0;
            z-index: 1;
            opacity: 0.20;
            pointer-events: none;
            line-height: 0;
        }
        @media (min-width: 768px) {
            .epe-banner-secretariat { display: block; }
        }
        .epe-banner-left {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 3;
            min-width: 0;
        }
        .epe-banner-icon {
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
        .epe-banner-divider {
            width: 2px;
            height: 44px;
            background: rgba(255, 255, 255, 0.65);
            margin: 0 16px;
            flex-shrink: 0;
        }
        .epe-banner-title {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 28px;
            letter-spacing: -0.01em;
        }
        .epe-banner-sub {
            margin: 2px 0 0;
            font-size: 13px;
            font-weight: 400;
            color: #E3F2FD;
            line-height: 18px;
        }
        .epe-banner-right {
            position: relative;
            z-index: 3;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .epe-ref-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 36px;
            padding: 0 14px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.45);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
        }
        .epe-ref-pill:hover { background: rgba(255, 255, 255, 0.28); color: #FFFFFF; }

        .epe-body {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* 2. LOCKED CURVED TAB SECTIONS (Equal Width) */
        .epe-section {
            border: 2px solid #1565C0;
            border-radius: 14px;
            background: #FFFFFF;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.08);
        }
        .epe-section-green {
            border-color: #16A34A;
            background: #F4FBF6;
        }
        .epe-section-bar {
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            gap: 12px;
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            min-height: 48px;
            padding-right: 14px;
            flex-wrap: wrap;
        }
        .epe-section-bar-green {
            background: #ECFDF5;
            border-bottom-color: #86EFAC;
        }
        .epe-section-bar-left {
            display: flex;
            align-items: stretch;
            gap: 12px;
            flex-wrap: wrap;
        }
        .epe-tab-group {
            display: flex;
            align-items: stretch;
            flex: 0 0 auto;
            max-width: 100%;
        }
        .epe-section-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 14.5px;
            font-weight: 700;
            line-height: 20px;
            padding: 7px 14px;
            width: var(--epe-tab-w, 295px);
            white-space: nowrap;
        }
        .epe-section-tab-green {
            background: linear-gradient(90deg, #15803D 0%, #16A34A 100%);
        }
        .epe-tab-ico {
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
        .epe-section-tab-green .epe-tab-ico { color: #15803D; }
        .epe-tab-ico i { font-size: 16px; }
        .epe-tab-ico svg { width: 20px; height: 20px; display: block; }
        .epe-curved-cap {
            width: 34px;
            height: auto;
            min-height: 48px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }
        @media (max-width: 640px) {
            .epe-tab-group { width: 100%; }
            .epe-section-tab { width: auto; flex: 1; }
        }

        .epe-sec-body { padding: 14px; display: flex; flex-direction: column; gap: 12px; }

        .epe-top-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
        }
        .epe-two-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
        .epe-award-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }

        .epe-field-with-icon {
            display: flex;
            align-items: flex-start;
            gap: 9px;
        }
        .epe-field-ico {
            width: 34px;
            height: 34px;
            margin-top: 20px;
            border-radius: 8px;
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            color: #0052B4;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .epe-field-ico-green {
            background: #ECFDF5;
            border-color: #86EFAC;
            color: #15803D;
        }
        .epe-field-inner { flex: 1; min-width: 0; }
        .epe-field-inner label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #0F172A;
            margin-bottom: 4px;
        }
        .epe-req { color: #DC2626; }
        .epe-input,
        .epe-select,
        .epe-textarea {
            width: 100%;
            border: 1.5px solid #9DC0EC;
            border-radius: 7px;
            padding: 0 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0F172A;
            background-color: #FFFFFF;
            outline: none;
            box-shadow: 0 2px 5px rgba(21, 101, 192, 0.06);
        }
        .epe-input,
        .epe-select { height: 36px; }
        .epe-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            padding-right: 28px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23334155' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 9px center;
            cursor: pointer;
            font-weight: 600 !important;
        }
        .epe-select option { font-weight: 600; }
        .epe-textarea {
            padding: 9px 11px;
            min-height: 60px;
            resize: vertical;
            line-height: 1.4;
        }
        .epe-input:focus,
        .epe-select:focus,
        .epe-textarea:focus {
            border-color: #0052B4;
            box-shadow: 0 0 0 3px rgba(0, 82, 180, 0.12);
        }

        .epe-amount-box {
            display: flex;
            align-items: center;
            height: 36px;
            border: 1.5px solid #9DC0EC;
            border-radius: 7px;
            overflow: hidden;
            background: #FFFFFF;
            box-shadow: 0 2px 5px rgba(21, 101, 192, 0.06);
        }
        .epe-amount-box:focus-within {
            border-color: #0052B4;
            box-shadow: 0 0 0 3px rgba(0, 82, 180, 0.12);
        }
        .epe-pkr-tag {
            height: 100%;
            display: inline-flex;
            align-items: center;
            padding: 0 10px;
            background: #EFF6FF;
            border-right: 1px solid #CBD5E1;
            font-size: 12px;
            font-weight: 800;
            color: #1E3A8A;
        }
        .epe-amount-input {
            flex: 1;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            --tw-ring-shadow: 0 0 #0000 !important;
            background: transparent !important;
            padding: 0 10px;
            font-size: 13px;
            font-weight: 700;
            color: #0F172A;
            min-width: 0;
        }
        .epe-amount-input:focus {
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            --tw-ring-shadow: 0 0 #0000 !important;
        }

        /* Status Radio Cards */
        .epe-status-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }
        .epe-status-card {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 9px 13px;
            border-radius: 8px;
            border: 1.5px solid #CBD5E1;
            cursor: pointer;
            font-size: 12.5px;
            font-weight: 700;
        }
        .epe-status-card input[type="radio"] { width: 16px; height: 16px; accent-color: #0052B4; }
        .epe-st-amber { background: #FFFBEB; border-color: #FDE68A; color: #78350F; }
        .epe-st-amber.is-selected { border-color: #D97706; box-shadow: 0 0 0 2px rgba(217, 119, 6, 0.2); }
        .epe-st-green { background: #ECFDF5; border-color: #86EFAC; color: #14532D; }
        .epe-st-green.is-selected { border-color: #16A34A; box-shadow: 0 0 0 2px rgba(22, 163, 74, 0.22); }
        .epe-st-red { background: #FEF2F2; border-color: #FECACA; color: #7F1D1D; }
        .epe-st-red.is-selected { border-color: #DC2626; box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.2); }

        /* Attached Documents Table (Locked PDF Rounded Style) */
        .epe-doc-table-wrap { padding: 12px 14px 14px; }
        .epe-doc-scroll {
            overflow-x: auto;
            border: 1.5px solid #5B9BD5;
            border-radius: 14px;
            padding: 5px;
            background: #FFFFFF;
            box-shadow: 0 2px 8px rgba(15, 41, 74, 0.05);
            scrollbar-width: thin;
            scrollbar-color: #0866D9 #EAF2FD;
        }
        .epe-doc-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 3px 3px;
            min-width: 820px;
            background: #FFFFFF;
        }
        .epe-doc-table th {
            background: #E3F2FD;
            color: #111827;
            font-size: 12px;
            font-weight: 600;
            padding: 8px 9px;
            border: 1px solid #C5DDF7;
            border-radius: 7px;
            text-align: center;
            white-space: nowrap;
            line-height: 1.22;
        }
        .epe-doc-table td {
            background: #FFFFFF;
            padding: 6px 9px;
            border: 1px solid #E3F2FD;
            border-radius: 6px;
            font-size: 12.5px;
            font-weight: 400;
            text-align: center;
            vertical-align: middle;
        }
        .epe-doc-badge {
            display: inline-flex;
            padding: 2px 5px;
            border-radius: 4px;
            font-size: 9.5px;
            font-weight: 800;
            color: #FFFFFF;
            margin-right: 6px;
        }
        .epe-upload-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            height: 31px;
            padding: 0 10px;
            border-radius: 6px;
            border: 1.5px dashed #93C5FD;
            background: #EFF6FF;
            color: #0052B4;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }
        .epe-upload-btn:hover { background: #DBEAFE; }
        .epe-upload-btn.has-file {
            background: #DCFCE7;
            border: 1.5px solid #22C55E;
            color: #15803D;
        }
        .epe-upload-btn.has-file:hover { background: #BBF7D0; }

        .epe-act-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            height: 28px;
            padding: 0 10px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }
        .epe-pill-view { background: #F8FAFC; border: 1px solid #CBD5E1; color: #0B5ED7; }
        .epe-pill-remove { background: #FEF2F2; border: 1px solid #FECACA; color: #B91C1C; }

        .epe-btn-add-doc {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 32px;
            padding: 0 13px;
            border-radius: 8px;
            border: 1px solid #0B4AB8;
            background: linear-gradient(180deg, #1D75F0, #0C52C9);
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            align-self: center;
            box-shadow: 0 2px 6px rgba(13, 82, 201, 0.2);
        }
        .epe-btn-add-doc:hover { filter: brightness(1.06); }

        /* Footer */
        .epe-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 4px;
            gap: 12px;
            flex-wrap: wrap;
        }
        .epe-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 40px;
            padding: 0 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }
        .epe-btn-cancel { background: #FFFFFF; border: 1.5px solid #CBD5E1; color: #0F172A; }
        .epe-btn-print { background: #FFFFFF; border: 1.5px solid #CBD5E1; color: #0B2863; }
        .epe-btn-update {
            height: 40px;
            padding: 0 18px;
            border-radius: 10px;
            background: linear-gradient(180deg, #008A20 0%, #006614 100%);
            border: 1.5px solid #22C55E;
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 3px 9px rgba(0, 102, 20, 0.25);
        }
        .epe-btn-update:hover { filter: brightness(1.06); }
        .epe-btn-sep {
            width: 1.5px;
            height: 19px;
            background: rgba(255, 255, 255, 0.72);
            border-radius: 1px;
            flex-shrink: 0;
        }

        .epe-alert { padding: 10px 14px; border-radius: 8px; font-size: 12.5px; font-weight: 600; }
        .epe-alert-ok { background: #ECFDF5; border: 1px solid #86EFAC; color: #166534; }
        .epe-alert-err { background: #FEF2F2; border: 1px solid #FCA5A5; color: #991B1B; }

        @media (max-width: 1100px) {
            .epe-top-grid,
            .epe-award-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 680px) {
            .epe-top-grid,
            .epe-two-grid,
            .epe-award-grid,
            .epe-status-grid { grid-template-columns: 1fr; }
        }
    </style>

    <div class="epe-page" x-data="epadsEditState(@js($initialStatus))">
        <!-- Hidden Single Attachment Delete Form (avoids nested forms inside edit form) -->
        <form id="ep-del-att-form" method="POST" action="" style="display:none;">
            @csrf
            @method('DELETE')
        </form>

        <div class="epe-shell">

            <!-- Master Header Banner (Locked PDF Standard) -->
            <div class="epe-banner">
                <svg class="epe-banner-wave" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5" fill-opacity="0.60" />
                    <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6" fill-opacity="0.45" />
                </svg>

                <div class="epe-banner-secretariat" aria-hidden="true">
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

                <div class="epe-banner-left">
                    <div class="epe-banner-icon" aria-hidden="true">
                        <svg width="31" height="31" viewBox="0 0 28 28" fill="none">
                            <path d="M6.5 4.5C6.5 3.67157 7.17157 3 8 3H16L21 8V22C21 22.8284 20.3284 23.5 19.5 23.5H8C7.17157 23.5 6.5 22.8284 6.5 22V4.5Z" fill="#FFFFFF" />
                            <path d="M16 3L21 8H17C16.4477 8 16 7.55228 16 7V3Z" fill="#FFE0B2" />
                            <rect x="9.5" y="10.5" width="7.5" height="1.8" rx="0.9" fill="#FF9800" />
                            <rect x="9.5" y="14" width="5.5" height="1.8" rx="0.9" fill="#FF9800" />
                            <circle cx="19.5" cy="19.5" r="5" fill="#FFFFFF" stroke="#FF9800" stroke-width="1.5" />
                            <path d="M17.3 19.5L18.9 21.1L21.9 18.1" stroke="#FF9800" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div class="epe-banner-divider" aria-hidden="true"></div>
                    <div>
                        <h1 class="epe-banner-title">Edit e-PADS Procurement Record</h1>
                        <p class="epe-banner-sub">Update existing e-PADS bid submission and award details</p>
                    </div>
                </div>
                <div class="epe-banner-right">
                    <span class="epe-ref-pill">e-PADS Ref.: {{ $epad->displayRefNo() }}</span>
                    <a href="{{ route('epads.index') }}" @click.prevent="confirmCancel('{{ route('epads.index') }}')" class="epe-ref-pill">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7 7-7-7 7-7"/></svg>
                        <span>EPADS Records &amp; Reports</span>
                    </a>
                </div>
            </div>

            <form method="POST" action="{{ route('epads.update', $epad) }}" enctype="multipart/form-data" class="epe-body" @input="isDirty = true" @change="isDirty = true">
                @csrf
                @method('PUT')

                @if(session('success'))
                    <div class="epe-alert epe-alert-ok">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="epe-alert epe-alert-err">
                        <strong>Please correct the following errors:</strong>
                        <ul style="margin:4px 0 0 18px; padding:0;">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Section 1: Procurement Information -->
                <div class="epe-section">
                    <div class="epe-section-bar">
                        <div class="epe-section-bar-left">
                            <div class="epe-tab-group">
                                <div class="epe-section-tab">
                                    <span class="epe-tab-ico" aria-hidden="true"><i class="fa-solid fa-building-columns"></i></span>
                                    <span>Procurement Information</span>
                                </div>
                                <svg class="epe-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>
                        @if($epad->isDraft())
                            <span style="align-self:center; padding:4px 12px; border-radius:999px; background:#EEF2FF; color:#3730A3; border:1px solid #C7D2FE; font-size:11.5px; font-weight:700;">Currently Saved as Draft</span>
                        @endif
                    </div>

                    <div class="epe-sec-body">
                        <div class="epe-top-grid">
                            <div class="epe-field-with-icon">
                                <div class="epe-field-ico">
                                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <div class="epe-field-inner">
                                    <label>Vendor Name <span class="epe-req">*</span></label>
                                    <select name="company_id" class="epe-select">
                                        <option value="">-- Select Vendor --</option>
                                        @foreach($companies as $company)
                                            <option value="{{ $company->id }}" {{ (string) old('company_id', $epad->company_id) === (string) $company->id ? 'selected' : '' }}>
                                                {{ $company->company_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="epe-field-with-icon">
                                <div class="epe-field-ico">
                                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </div>
                                <div class="epe-field-inner">
                                    <label>Department Name <span class="epe-req">*</span></label>
                                    <select name="department_id" class="epe-select">
                                        <option value="">-- Select Department --</option>
                                        @foreach($departments as $dept)
                                            <option value="{{ $dept->id }}" {{ (string) old('department_id', $epad->department_id) === (string) $dept->id ? 'selected' : '' }}>
                                                {{ $dept->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="epe-field-with-icon">
                                <div class="epe-field-ico">
                                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2L2 7l10 5 10-5-10-5zM2 12l10 5 10-5M2 17l10 5 10-5"/></svg>
                                </div>
                                <div class="epe-field-inner">
                                    <label>Procurement Type <span class="epe-req">*</span></label>
                                    <select name="procurement_type" class="epe-select">
                                        @foreach($procurementCategories as $cat)
                                            <option value="{{ $cat }}" {{ $selectedCategory === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="epe-field-inner">
                                <label style="display:block; font-size:12px; font-weight:700; color:#0F172A; margin-bottom:4px;">Procurement Method <span class="epe-req">*</span></label>
                                <select name="procurement_method" class="epe-select">
                                    @foreach($procurementMethods as $method)
                                        <option value="{{ $method }}" {{ $selectedMethod === $method ? 'selected' : '' }}>{{ $method }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="epe-field-with-icon">
                                <div class="epe-field-ico">
                                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div class="epe-field-inner">
                                    <label>e-PADS Reference / Bid ID <span class="epe-req">*</span></label>
                                    <input type="text" name="ref_no" value="{{ old('ref_no', $epad->displayRefNo()) }}" class="epe-input" style="font-weight:700;">
                                </div>
                            </div>
                        </div>

                        <div class="epe-field-with-icon">
                            <div class="epe-field-ico" style="margin-top:18px;">
                                <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            </div>
                            <div class="epe-field-inner">
                                <label>Items / Work Description <span class="epe-req">*</span></label>
                                <textarea name="items_description" class="epe-textarea">{{ old('items_description', $epad->items_description) }}</textarea>
                            </div>
                        </div>

                        <div class="epe-two-grid">
                            <div class="epe-field-with-icon">
                                <div class="epe-field-ico">
                                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                </div>
                                <div class="epe-field-inner">
                                    <label>Closing Date &amp; Time <span class="epe-req">*</span></label>
                                    <input type="datetime-local" name="closing_date" value="{{ $closingVal }}" class="epe-input">
                                </div>
                            </div>

                            <div class="epe-field-with-icon">
                                <div class="epe-field-ico">
                                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><ellipse cx="12" cy="6" rx="7" ry="3"/><path d="M5 6v6c0 1.657 3.134 3 7 3s7-1.343 7-3V6M5 12v6c0 1.657 3.134 3 7 3s7-1.343 7-3v-6"/></svg>
                                </div>
                                <div class="epe-field-inner">
                                    <label>Bid Amount (PKR) <span class="epe-req">*</span></label>
                                    <div class="epe-amount-box">
                                        <span class="epe-pkr-tag">PKR</span>
                                        <input type="number" step="0.01" min="0" name="bid_amount"
                                               value="{{ old('bid_amount', number_format((float)($epad->budget ?? 0), 2, '.', '')) }}"
                                               class="epe-amount-input">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label style="display:block; font-size:12px; font-weight:700; color:#0F172A; margin-bottom:6px;">Bid Status <span class="epe-req">*</span></label>
                            <div class="epe-status-grid">
                                <label class="epe-status-card epe-st-amber" :class="{ 'is-selected': selectedStatus === 'Under Evaluation / Pending' }">
                                    <input type="radio" name="status" value="Under Evaluation / Pending" x-model="selectedStatus">
                                    <svg width="17" height="17" fill="none" stroke="#D97706" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                                    <span>Under Evaluation / Pending</span>
                                </label>

                                <label class="epe-status-card epe-st-green" :class="{ 'is-selected': selectedStatus === 'Accepted / Awarded' }">
                                    <input type="radio" name="status" value="Accepted / Awarded" x-model="selectedStatus">
                                    <svg width="17" height="17" fill="none" stroke="#16A34A" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <span>Accepted / Awarded</span>
                                </label>

                                <label class="epe-status-card epe-st-red" :class="{ 'is-selected': selectedStatus === 'Rejected / Disqualified' }">
                                    <input type="radio" name="status" value="Rejected / Disqualified" x-model="selectedStatus">
                                    <svg width="17" height="17" fill="none" stroke="#DC2626" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M15 9l-6 6M9 9l6 6"/></svg>
                                    <span>Rejected / Disqualified</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Conditional Award Details -->
                <div class="epe-section epe-section-green" x-show="isAccepted" x-cloak style="display:none;">
                    <div class="epe-section-bar epe-section-bar-green">
                        <div class="epe-section-bar-left">
                            <div class="epe-tab-group">
                                <div class="epe-section-tab epe-section-tab-green">
                                    <span class="epe-tab-ico" aria-hidden="true"><i class="fa-solid fa-trophy"></i></span>
                                    <span>Award Details</span>
                                </div>
                                <svg class="epe-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#16A34A"/></svg>
                            </div>
                            <span style="align-self:center; font-size:12px; font-weight:600; color:#334155;">Applicable when Bid Status is &ldquo;Accepted / Awarded&rdquo;</span>
                        </div>
                    </div>

                    <div class="epe-sec-body">
                        <div class="epe-award-grid">
                            <div class="epe-field-with-icon">
                                <div class="epe-field-ico epe-field-ico-green">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                </div>
                                <div class="epe-field-inner">
                                    <label>Award Date <span class="epe-req">*</span></label>
                                    <input type="date" name="award_date" value="{{ $awardDateVal }}" class="epe-input">
                                </div>
                            </div>

                            <div class="epe-field-with-icon">
                                <div class="epe-field-ico epe-field-ico-green">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><ellipse cx="12" cy="6" rx="7" ry="3"/><path d="M5 6v6c0 1.657 3.134 3 7 3s7-1.343 7-3V6M5 12v6c0 1.657 3.134 3 7 3s7-1.343 7-3v-6"/></svg>
                                </div>
                                <div class="epe-field-inner">
                                    <label>Award Value (PKR) <span class="epe-req">*</span></label>
                                    <input type="number" step="0.01" min="0" name="awarded_amount"
                                           value="{{ old('awarded_amount', $epad->awarded_amount !== null ? number_format((float)$epad->awarded_amount, 2, '.', '') : '') }}"
                                           class="epe-input" placeholder="e.g. 480000.00">
                                    <div style="font-size:11px; color:#64748B; margin-top:4px; line-height:1.3;">If different from Bid Amount, state reason in Remarks</div>
                                </div>
                            </div>

                            <div class="epe-field-with-icon">
                                <div class="epe-field-ico epe-field-ico-green">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div class="epe-field-inner">
                                    <label>LOI Reference No. <span class="epe-req">*</span></label>
                                    <input type="text" name="loi_ref_no" value="{{ old('loi_ref_no', $epad->letter_of_intent_ref) }}"
                                           class="epe-input" placeholder="e.g., LOI-PEC-2026-017">
                                </div>
                            </div>

                            <div class="epe-field-with-icon">
                                <div class="epe-field-ico epe-field-ico-green">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                </div>
                                <div class="epe-field-inner">
                                    <label>LOI Issue Date <span class="epe-req">*</span></label>
                                    <input type="date" name="loi_issue_date" value="{{ $loiDateVal }}" class="epe-input">
                                </div>
                            </div>
                        </div>

                        <div style="max-width:540px;">
                            <div class="epe-field-with-icon">
                                <div class="epe-field-ico epe-field-ico-green">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div class="epe-field-inner">
                                    <label>Contract / Work Order No.</label>
                                    <input type="text" name="work_order_no" value="{{ old('work_order_no', $epad->displayContractOrWorkOrder()) }}"
                                           class="epe-input" placeholder="e.g., WO-PEC-2026-045">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Attached Documents -->
                <div class="epe-section">
                    <div class="epe-section-bar">
                        <div class="epe-section-bar-left">
                            <div class="epe-tab-group">
                                <div class="epe-section-tab">
                                    <span class="epe-tab-ico" aria-hidden="true"><i class="fa-solid fa-paperclip"></i></span>
                                    <span>Attached Documents</span>
                                </div>
                                <svg class="epe-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>
                        <button type="button" class="epe-btn-add-doc" @click="addNewDocRow()">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 8v8m4-4H8"/></svg>
                            <span>Add Document</span>
                        </button>
                    </div>

                    <div class="epe-doc-table-wrap">
                        <div class="epe-doc-scroll">
                        <table class="epe-doc-table">
                            <thead>
                                <tr>
                                    <th style="white-space:nowrap; text-align:center;">Sr. No.</th>
                                    <th style="width:260px;">Document Title <span class="epe-req">*</span></th>
                                    <th style="width:230px;">Current File</th>
                                    <th>Upload / Replace File<br>(PDF, DOC, DOCX, JPEG, PNG, ZIP)</th>
                                    <th style="width:170px; text-align:center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($epad->attachments as $idx => $att)
                                    @php
                                        $ext = strtoupper($att->file_type ?: 'PDF');
                                        $bg = $ext === 'ZIP' ? '#D97706' : (in_array($ext, ['DOC', 'DOCX']) ? '#2563EB' : '#DC2626');
                                    @endphp
                                    <tr>
                                        <td style="text-align:center; font-weight:700;">{{ $idx + 1 }}</td>
                                        <td>
                                            <input type="text" name="existing_titles[{{ $att->id }}]"
                                                   value="{{ old('existing_titles.' . $att->id, $att->title) }}"
                                                   class="epe-input" style="height:31px;">
                                        </td>
                                        <td>
                                            <div style="display:inline-flex; align-items:center; gap:7px; justify-content:center;">
                                                <x-doc-badge :ext="$ext" />
                                                <a href="{{ route('epads.attachments.view', [$epad, $att]) }}" target="_blank"
                                                   style="color:#0B5ED7; font-weight:600; text-decoration:underline;">{{ $att->file_name }}</a>
                                                <span style="font-size:11px; color:#64748B;">({{ $att->formatted_size }})</span>
                                            </div>
                                        </td>
                                        <td>
                                            <label class="epe-upload-btn" :class="{ 'has-file': !!replaceNames[{{ $att->id }}] }">
                                                <input type="file" name="replace_files[{{ $att->id }}]" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.zip" style="display:none;"
                                                       @change="replaceNames[{{ $att->id }}] = $event.target.files[0]?.name || ''">
                                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                                <span x-text="replaceNames[{{ $att->id }}] ? replaceNames[{{ $att->id }}] : 'Choose File / Replace'"></span>
                                            </label>
                                        </td>
                                        <td style="text-align:center;">
                                            <div style="display:inline-flex; gap:6px;">
                                                <a href="{{ route('epads.attachments.view', [$epad, $att]) }}" target="_blank" class="epe-act-pill epe-pill-view">
                                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                                    <span>View</span>
                                                </a>
                                                <button type="button" class="epe-act-pill epe-pill-remove"
                                                        data-url="{{ route('epads.attachments.destroy', [$epad, $att]) }}"
                                                        data-title="{{ $att->title }}"
                                                        @click="deleteAttachment($el.dataset.url, $el.dataset.title)">
                                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18m-2 0v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                                                    <span>Remove</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr x-show="newDocRows.length === 0">
                                        <td colspan="5" style="text-align:center; padding:16px; color:#64748B; font-weight:600;">
                                            No documents uploaded yet. Click &ldquo;+ Add Document&rdquo; to attach files.
                                        </td>
                                    </tr>
                                @endforelse

                                <!-- Newly Added Document Rows -->
                                <template x-for="(row, rIdx) in newDocRows" :key="row.key">
                                    <tr>
                                        <td style="text-align:center; font-weight:700;" x-text="{{ $epad->attachments->count() }} + rIdx + 1"></td>
                                        <td>
                                            <input type="text" :name="`new_documents[${rIdx}][title]`" x-model="row.title" class="epe-input" style="height:31px;">
                                        </td>
                                        <td style="color:#64748B; font-size:12px;">
                                            <span x-text="row.pickedName ? row.pickedName : 'New Attachment'"></span>
                                        </td>
                                        <td>
                                            <label class="epe-upload-btn" :class="{ 'has-file': !!row.pickedName }">
                                                <input type="file" :name="`new_documents[${rIdx}][file]`" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.zip" style="display:none;"
                                                       @change="row.pickedName = $event.target.files[0]?.name || ''">
                                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                                <span x-text="row.pickedName ? row.pickedName : 'Choose File (Max 10 MB)'"></span>
                                            </label>
                                        </td>
                                        <td style="text-align:center;">
                                            <button type="button" class="epe-act-pill epe-pill-remove" @click="removeNewDocRow(rIdx)">
                                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18m-2 0v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                                                <span>Remove</span>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>

                <!-- Section 4: Remarks -->
                <div class="epe-section">
                    <div class="epe-section-bar">
                        <div class="epe-section-bar-left">
                            <div class="epe-tab-group">
                                <div class="epe-section-tab">
                                    <span class="epe-tab-ico" aria-hidden="true"><i class="fa-solid fa-comment-dots"></i></span>
                                    <span>Remarks</span>
                                </div>
                                <svg class="epe-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>
                    </div>
                    <div style="padding:12px 14px;">
                        <textarea name="remarks" class="epe-textarea" style="min-height:58px;"
                                  placeholder="Enter remarks, award notes, or evaluation instructions...">{{ old('remarks', $epad->remarks) }}</textarea>
                    </div>
                </div>

                <!-- Footer -->
                <div class="epe-footer">
                    <button type="button" class="epe-btn epe-btn-cancel" @click="confirmCancel('{{ route('epads.index') }}')">
                        <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M15 9l-6 6M9 9l6 6"/></svg>
                        <span>Cancel</span>
                    </button>

                    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                        <a href="{{ route('epads.show', $epad) }}?print=1" target="_blank" class="epe-btn epe-btn-print">
                            <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z"/></svg>
                            <span>Print</span>
                        </a>
                        <button type="submit" name="action" value="save" class="epe-btn-update" title="Update Record">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7l-4-4zm-5 16a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5zm3-10H6V5h9v4z"/></svg>
                            <span class="epe-btn-sep" aria-hidden="true"></span>
                            <span>Update Record</span>
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>

    <script>
        window.epadsEditState = function (initialStatus) {
            return {
                selectedStatus: initialStatus || 'Under Evaluation / Pending',
                isDirty: false,
                newDocRows: [],
                replaceNames: {},
                get isAccepted() {
                    const s = (this.selectedStatus || '').toLowerCase();
                    return s.includes('accept') || s.includes('award');
                },
                addNewDocRow() {
                    this.newDocRows.push({
                        key: Date.now() + Math.random(),
                        title: 'Supporting Document',
                        pickedName: ''
                    });
                    this.isDirty = true;
                },
                removeNewDocRow(idx) {
                    this.newDocRows.splice(idx, 1);
                },
                deleteAttachment(actionUrl, title) {
                    const msg = 'Are you sure you want to delete this record?';
                    const submitDelete = function () {
                        const form = document.getElementById('ep-del-att-form');
                        if (form) {
                            form.action = actionUrl;
                            form.submit();
                        }
                    };
                    if (typeof window.openConfirmDeleteModal === 'function') {
                        window.openConfirmDeleteModal(msg, submitDelete);
                    } else if (confirm(msg)) {
                        submitDelete();
                    }
                },
                confirmCancel(url) {
                    if (!this.isDirty || confirm('You have unsaved changes. Leave without saving?')) {
                        window.location.href = url;
                    }
                }
            };
        };
    </script>
</x-app-layout>
