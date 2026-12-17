<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .td-page,
        .td-page *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .td-page i[class*="fa-"] {
            box-sizing: border-box;
            line-height: 1;
        }

        .td-page {
            background: #F4F7FB;
            min-height: calc(100vh - 64px);
            padding: 18px 20px 36px;
        }

        .td-container {
            max-width: 1260px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* Master Header Banner (Locked PDF Standard matching Create New Tender) */
        .td-banner {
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

        .td-banner-waves {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }

        .td-banner-secretariat {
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
            .td-banner-secretariat {
                display: block;
            }
        }

        .td-banner-left {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 3;
            min-width: 0;
        }

        .td-banner-icon {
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

        .td-banner-divider {
            width: 2px;
            height: 44px;
            background: rgba(255, 255, 255, 0.65);
            margin: 0 16px;
            flex-shrink: 0;
        }

        .td-banner-title {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 28px;
            letter-spacing: -0.01em;
        }

        .td-banner-subtitle {
            margin: 2px 0 0;
            font-size: 13px;
            font-weight: 400;
            color: #E3F2FD;
            line-height: 18px;
        }

        .td-banner-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            position: relative;
            z-index: 3;
        }

        .td-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 36px;
            padding: 0 15px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.45);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.15s ease;
        }

        .td-back-btn:hover {
            background: rgba(255, 255, 255, 0.28);
        }

        /* Locked Curved Tab Card (Master PDF Pages 1-3) */
        .td-card {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11);
        }

        .td-card-strip {
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            min-height: 48px;
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            padding-right: 16px;
        }

        .td-tab-group {
            display: flex;
            align-items: stretch;
            min-width: 0;
        }

        .td-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 7px 14px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 15.5px;
            font-weight: 700;
            line-height: 22px;
            white-space: nowrap;
            width: 505px;
        }

        @media (min-width: 320px) and (max-width: 480px) {
            .td-tab {
                width: 505px;
            }
        }

        .td-tab-icon {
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
        .td-tab-icon i { font-size: 16px; color: #0866D9; }

        .td-curved-cap {
            width: 34px;
            height: auto;
            min-height: 48px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }

        .td-card-body {
            padding: 16px 18px;
        }

        /* Section 1 Key-Value Grid */
        .td-info-cols {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px 28px;
        }

        @media (max-width: 860px) {
            .td-info-cols {
                grid-template-columns: 1fr;
            }
        }

        .td-kv-list {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .td-kv-row {
            display: grid;
            grid-template-columns: 185px minmax(0, 1fr);
            gap: 10px;
            align-items: center;
        }

        @media (max-width: 540px) {
            .td-kv-row {
                grid-template-columns: 1fr;
                gap: 4px;
            }
        }

        .td-kv-label {
            font-size: 12.5px;
            font-weight: 700;
            color: #0B2863;
        }

        .td-kv-val {
            background: #F8FAFC;
            border: 1px solid #9DC0EC;
            border-radius: 8px;
            padding: 7px 11px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0F172A;
            line-height: 1.35;
            box-shadow: 0 1px 4px rgba(21, 101, 192, 0.06);
        }

        .td-input,
        .td-select {
            width: 100%;
            height: 34px;
            background: #FFFFFF;
            border: 1px solid #9DC0EC;
            border-radius: 8px;
            padding: 0 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0F172A;
            outline: none;
            box-shadow: 0 1px 4px rgba(21, 101, 192, 0.06);
        }

        .td-input[readonly] {
            background: #F8FAFC;
            color: #1E293B;
        }

        .td-input:focus,
        .td-select:focus {
            border-color: #1565C0;
            box-shadow: 0 0 0 2px rgba(21, 101, 192, 0.14);
        }

        .td-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' viewBox='0 0 24 24' stroke='%230B2863' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            padding-right: 30px;
            cursor: pointer;
            font-weight: 600;
        }
        .td-select option { font-weight: 600; }

        .td-file-row {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            background: #FFFFFF;
            border: 1px solid #9DC0EC;
            border-radius: 8px;
            padding: 3px 8px;
            min-height: 34px;
            cursor: pointer;
            box-shadow: 0 1px 4px rgba(21, 101, 192, 0.06);
            transition: background 0.15s ease, border-color 0.15s ease;
        }

        .td-file-row.has-file {
            background: #DCFCE7;
            border: 1.5px solid #22C55E;
            box-shadow: 0 2px 6px rgba(22, 163, 74, 0.12);
        }

        .td-file-input-hidden {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .td-file-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 6px;
            background: #EFF6FF;
            border: 1px solid #93C5FD;
            color: #1D4ED8;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .td-file-row.has-file .td-file-btn {
            background: #FFFFFF;
            border-color: #86EFAC;
            color: #15803D;
        }

        .td-file-name {
            font-size: 11.5px;
            font-weight: 600;
            color: #1565C0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            flex: 1;
            min-width: 0;
            text-align: right;
        }

        .td-file-row.has-file .td-file-name {
            color: #15803D;
            font-weight: 700;
        }

        .td-file-check {
            display: none;
            color: #16A34A;
            font-size: 14px;
            flex-shrink: 0;
        }

        .td-file-row.has-file .td-file-check {
            display: inline-flex;
        }

        .td-section-editing {
            outline: 2px solid #2563EB;
            outline-offset: 4px;
            border-radius: 10px;
        }

        /* Bid Security Layout */
        .td-bs-grid {
            display: grid;
            grid-template-columns: 248px 232px minmax(0, 1fr) 202px;
            gap: 14px;
            align-items: center;
        }

        @media (max-width: 1120px) {
            .td-bs-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 620px) {
            .td-bs-grid {
                grid-template-columns: 1fr;
            }
        }

        .td-rate-inline {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .td-rate-box {
            display: inline-flex;
            align-items: center;
            flex-wrap: nowrap;
            width: 108px;
            flex-shrink: 0;
            border: 1px solid #9DC0EC;
            border-radius: 8px;
            overflow: hidden;
            height: 34px;
            background: #FFFFFF;
            box-shadow: 0 1px 4px rgba(21, 101, 192, 0.06);
        }

        .td-rate-box input,
        .td-rate-box input:focus {
            min-width: 0;
            flex: 1 1 0%;
            width: auto;
            height: 100%;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            --tw-ring-shadow: 0 0 #0000 !important;
            padding: 0 10px;
            font-size: 13px;
            font-weight: 700;
            color: #0F172A;
            background: transparent;
        }

        .td-rate-unit {
            flex-shrink: 0;
            padding: 0 11px;
            height: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #F1F5F9;
            border-left: 1px solid #CBD5E1;
            font-size: 12.5px;
            font-weight: 700;
            color: #334155;
        }

        .td-info-note {
            margin-top: 8px;
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            border-radius: 8px;
            padding: 8px 10px;
            font-size: 11px;
            font-weight: 600;
            color: #1E40AF;
            line-height: 1.38;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .td-calc-green-box {
            background: #ECFDF5;
            border: 1px solid #86EFAC;
            border-radius: 10px;
            padding: 10px 14px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            min-height: 92px;
        }

        .td-bs-row {
            display: grid;
            grid-template-columns: 162px minmax(0, 1fr);
            gap: 8px;
            align-items: center;
        }

        .td-fee-row {
            display: grid;
            grid-template-columns: 128px minmax(0, 1fr);
            gap: 8px;
            align-items: center;
        }

        @media (max-width: 540px) {
            .td-bs-row,
            .td-fee-row {
                grid-template-columns: 1fr;
                gap: 4px;
            }
        }

        .td-inline-label {
            font-size: 11.5px;
            font-weight: 700;
            color: #0B2863;
            margin: 0;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .td-bs-icon-wrap {
            position: relative;
            width: 100%;
        }

        .td-bs-in-ico {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #0866D9;
            font-size: 12px;
            pointer-events: none;
        }

        .td-calc-title {
            font-size: 12px;
            font-weight: 700;
            color: #111827;
        }

        .td-calc-amount {
            font-size: 21px;
            font-weight: 800;
            color: #15803D;
            margin: 3px 0 2px;
        }

        .td-calc-sub {
            font-size: 11.5px;
            font-weight: 600;
            color: #374151;
        }

        .td-field-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #0B2863;
            margin-bottom: 4px;
        }

        .td-req {
            color: #DC2626;
        }

        .td-saved-panel {
            background: #ECFDF5;
            border: 1px solid #86EFAC;
            border-radius: 10px;
            padding: 12px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 10px;
            align-self: stretch;
        }

        .td-saved-panel.pending {
            background: #ECFDF5;
            border-color: #86EFAC;
        }

        .td-saved-badge {
            display: flex;
            align-items: flex-start;
            gap: 7px;
            font-size: 12px;
            font-weight: 700;
            color: #15803D;
            line-height: 1.35;
        }

        .td-saved-panel.pending .td-saved-badge {
            color: #15803D;
        }

        .td-bs-mid-input {
            height: 33px;
            text-align: center;
            border: 1px solid #9DC0EC;
            background: #FFFFFF;
            padding-left: 26px;
            padding-right: 10px;
            font-weight: 700;
        }

        .td-bs-mid-input[readonly] {
            background: #F8FAFC;
        }

        .td-edit-btn {
            width: 100%;
            height: 34px;
            border-radius: 8px;
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            color: #0B2863;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            cursor: pointer;
        }

        .td-edit-btn:hover {
            background: #F1F6FF;
            border-color: #93C5FD;
        }

        /* Tender Fee Layout */
        .td-fee-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr)) 202px;
            gap: 14px;
            align-items: stretch;
        }

        @media (max-width: 1120px) {
            .td-fee-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 620px) {
            .td-fee-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Footer */
        .td-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-top: 4px;
        }

        .td-btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 40px;
            padding: 0 18px;
            border-radius: 9px;
            background: #FFFFFF;
            border: 1px solid #C5DAF4;
            color: #0B2863;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .td-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 40px;
            padding: 0 22px;
            border-radius: 9px;
            background: linear-gradient(180deg, #1D75F0 0%, #0C52C9 100%);
            border: 1px solid #0B4AB8;
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(13, 82, 201, 0.25);
        }
    </style>

    @php
        $budgetVal = (float) old('budget', $tender->budget ?? 0);
        $rateVal = (float) old('bid_security_percentage', $tender->bid_security_percentage ?? ($budgetVal > 0 && $tender->bid_security_amount ? round(((float) $tender->bid_security_amount / $budgetVal) * 100, 2) : 2));
        $bidSecAmount = (float) old('bid_security_amount', $tender->bid_security_amount ?? round(($budgetVal * $rateVal) / 100, 2));
        $deadlineDate = $tender->submission_deadline ?: $tender->closing_date;
        $hasBidSecSaved = !empty($tender->bid_security_instrument_no) || !empty($tender->bid_security_file) || (float) ($tender->bid_security_amount ?? 0) > 0;
        $hasFeeSaved = (bool) $tender->is_tender_fee_paid || !empty($tender->tender_fee_ref_no) || !empty($tender->tender_fee_receipt_file);
    @endphp

    <div class="td-page">
        <div class="td-container">

            {{-- TOP MASTER HEADER BANNER (Locked PDF Standard) --}}
            <div class="td-banner">
                <svg class="td-banner-waves" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5"
                        fill-opacity="0.60" />
                    <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6"
                        fill-opacity="0.45" />
                </svg>

                <div class="td-banner-secretariat" aria-hidden="true">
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

                <div class="td-banner-left">
                    <div class="td-banner-icon" aria-hidden="true">
                        <svg width="34" height="34" viewBox="0 0 28 28" fill="none">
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
                    <div class="td-banner-divider" aria-hidden="true"></div>
                    <div style="min-width: 0;">
                        <h1 class="td-banner-title">Tender Details</h1>
                        <p class="td-banner-subtitle">Manage tender information, bid security (CDR / Pay Order) and fee
                            details.</p>
                    </div>
                </div>

                <div class="td-banner-actions">
                    <a href="{{ route('tenders.award-documents', $tender) }}" class="td-back-btn">
                        <span>Award Documents</span>
                    </a>
                    <a href="{{ route('tenders.reports') }}" class="td-back-btn">
                        <span>&larr; Back to Register</span>
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div
                    style="background:#ECFDF5; border:1px solid #86EFAC; color:#14532D; padding:11px 16px; border-radius:10px; font-size:13px; font-weight:600;">
                    {{ session('success') }}
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div
                    style="background:#FEF2F2; border:1px solid #FECACA; color:#991B1B; padding:12px 16px; border-radius:10px; font-size:12.5px; font-weight:600;">
                    <ul style="margin:0; padding-left:18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('tenders.bidding-prep.store', $tender) }}"
                enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:16px;">
                @csrf
                <input type="hidden" name="is_tender_fee_paid" id="tdIsFeePaid" value="1">
                <input type="hidden" name="bid_security_type" value="{{ $tender->bid_security_type ?: 'pay_order' }}">
                <input type="hidden" name="bid_security_status"
                    value="{{ $tender->bid_security_status ?: 'submitted' }}">

                {{-- SECTION 1: TENDER INFORMATION --}}
                <div class="td-card">
                    <div class="td-card-strip">
                        <div class="td-tab-group">
                            <div class="td-tab">
                                <span class="td-tab-icon" aria-hidden="true">
                                    <i class="fa-solid fa-file-lines"></i>
                                </span>
                                <span>Tender Information</span>
                            </div>
                            <svg class="td-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none"
                                aria-hidden="true">
                                <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="td-card-body">
                        <div class="td-info-cols">
                            <div class="td-kv-list">
                                <div class="td-kv-row">
                                    <div class="td-kv-label">Tender No.</div>
                                    <div class="td-kv-val">{{ $tender->effective_tender_no }}</div>
                                </div>
                                <div class="td-kv-row">
                                    <div class="td-kv-label">Reference Code</div>
                                    <div class="td-kv-val">{{ $tender->reference_no ?: $tender->effective_tender_no }}
                                    </div>
                                </div>
                                <div class="td-kv-row">
                                    <div class="td-kv-label">Tender Title / Description</div>
                                    <div class="td-kv-val">{{ $tender->title }}</div>
                                </div>
                                <div class="td-kv-row">
                                    <div class="td-kv-label">Department / Agency</div>
                                    <div class="td-kv-val">{{ $tender->department ? $tender->department->name : '—' }}
                                    </div>
                                </div>
                                <div class="td-kv-row">
                                    <div class="td-kv-label">Procurement Procedure</div>
                                    <div class="td-kv-val">
                                        {{ $tender->isTwoEnvelope() ? 'Single Stage 2E' : 'Single Stage 1E' }}</div>
                                </div>
                            </div>

                            <div class="td-kv-list">
                                <div class="td-kv-row">
                                    <div class="td-kv-label">Estimated Budget (PKR)</div>
                                    <div>
                                        <input type="number" step="0.01" name="budget" id="tdBudgetInput"
                                            value="{{ old('budget', $tender->budget) }}" class="td-input"
                                            oninput="tdRecalcBidSecurity()">
                                    </div>
                                </div>
                                <div class="td-kv-row">
                                    <div class="td-kv-label">Submission Date &amp; Time</div>
                                    <div class="td-kv-val">
                                        {{ $deadlineDate ? $deadlineDate->format('d-M-Y h:i A') : 'Not set' }}</div>
                                </div>
                                <div class="td-kv-row">
                                    <div class="td-kv-label">Tender Document (Optional)</div>
                                    <div class="td-file-row {{ !empty($tender->document_path) ? 'has-file' : '' }}" id="tdMainDocRow"
                                        onclick="if(!event.target.closest('label') && !event.target.closest('a')) document.getElementById('tdMainDocInput').click();">
                                        <input type="file" id="tdMainDocInput" name="document" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.zip" class="td-file-input-hidden"
                                            onclick="this.value=null;"
                                            onchange="tdOnFilePick(this, 'tdMainDocRow', 'tdMainDocName', 'No file uploaded')">
                                        <label for="tdMainDocInput" class="td-file-btn">
                                            <i class="fa-solid fa-paperclip" aria-hidden="true"></i>
                                            <span>Attach File</span>
                                        </label>
                                        <span id="tdMainDocName" class="td-file-name">
                                            {{ $tender->document_path ? basename($tender->document_path) : 'No file uploaded' }}
                                        </span>
                                        <i class="fa-solid fa-circle-check td-file-check" aria-hidden="true"></i>
                                    </div>
                                </div>
                                <div class="td-kv-row">
                                    <div class="td-kv-label">Remarks (Optional)</div>
                                    <div>
                                        <input type="text" name="description"
                                            value="{{ old('description', $tender->requirements ?: $tender->description) }}"
                                            placeholder="Any additional remarks..." class="td-input">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION 2: BID SECURITY / EARNEST MONEY DEPOSIT --}}
                <div class="td-card">
                    <div class="td-card-strip">
                        <div class="td-tab-group">
                            <div class="td-tab">
                                <span class="td-tab-icon" aria-hidden="true">
                                    <i class="fa-solid fa-shield-halved"></i>
                                </span>
                                <span>B. Bid Security / Earnest Money Deposit (CDR / Pay Order)</span>
                            </div>
                            <svg class="td-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none"
                                aria-hidden="true">
                                <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="td-card-body">
                        <div class="td-bs-grid">
                            <div>
                                <div class="td-rate-inline">
                                    <label for="tdSecRateInput" class="td-field-label" style="margin-bottom:0; white-space:nowrap;">Security Rate (%) <span class="td-req">*</span></label>
                                    <div class="td-rate-box">
                                        <input type="number" step="0.01" min="0" max="100"
                                            name="bid_security_percentage" id="tdSecRateInput" value="{{ $rateVal }}"
                                            oninput="tdRecalcBidSecurity()">
                                        <span class="td-rate-unit">%</span>
                                    </div>
                                </div>
                                <div class="td-info-note">
                                    <i class="fa-solid fa-circle-info" style="color:#1D4ED8; font-size:17px; flex-shrink:0;" aria-hidden="true"></i>
                                    <span>Bid Security Amount will be calculated automatically based on entered rate.</span>
                                </div>
                            </div>

                            <div class="td-calc-green-box">
                                <div class="td-calc-title">Calculated Bid Security Amount</div>
                                <div class="td-calc-amount" id="tdCalcAmountLabel">PKR
                                    {{ number_format($bidSecAmount, 0) }}</div>
                                <div class="td-calc-sub" id="tdCalcSubLabel">
                                    ({{ rtrim(rtrim(number_format($rateVal, 2), '0'), '.') }}% of
                                    {{ number_format($budgetVal, 0) }})</div>
                                <input type="hidden" name="bid_security_amount" id="tdBidSecAmountInput"
                                    value="{{ $bidSecAmount }}">
                            </div>

                            <div id="tdBidFieldsBlock" style="display:flex; flex-direction:column; gap:7px;">
                                <div class="td-bs-row">
                                    <label for="tdCdrNo" class="td-inline-label"><i class="fa-solid fa-file-invoice" style="color:#0866D9;" aria-hidden="true"></i><span>CDR / Pay Order No.</span><span class="td-req">*</span></label>
                                    <div class="td-bs-icon-wrap">
                                        <i class="fa-solid fa-hashtag td-bs-in-ico" aria-hidden="true"></i>
                                        <input type="text" name="bid_security_instrument_no" id="tdCdrNo"
                                            value="{{ old('bid_security_instrument_no', $tender->bid_security_instrument_no) }}"
                                            placeholder="e.g. CDR-998810" class="td-input td-bs-mid-input"
                                            {{ $hasBidSecSaved ? 'readonly' : '' }}>
                                    </div>
                                </div>
                                <div class="td-bs-row">
                                    <label for="tdDepositDate" class="td-inline-label"><i class="fa-regular fa-calendar-days" style="color:#0866D9;" aria-hidden="true"></i><span>Deposit Date</span><span class="td-req">*</span></label>
                                    <input type="date" name="bid_security_date" id="tdDepositDate"
                                        value="{{ old('bid_security_date', optional($tender->bid_security_date)->format('Y-m-d')) }}"
                                        class="td-input td-bs-mid-input" style="padding-left:10px;"
                                        {{ $hasBidSecSaved ? 'readonly' : '' }}>
                                </div>
                                <div class="td-bs-row">
                                    <label for="tdCdrFileInput" class="td-inline-label"><i class="fa-solid fa-paperclip" style="color:#0866D9;" aria-hidden="true"></i><span>Upload CDR / Pay Order</span><span class="td-req">*</span></label>
                                    <div class="td-file-row {{ !empty($tender->bid_security_file) ? 'has-file' : '' }}" id="tdCdrFileRow"
                                        onclick="if(!event.target.closest('label') && !event.target.closest('a')) document.getElementById('tdCdrFileInput').click();">
                                        <input type="file" id="tdCdrFileInput" name="bid_security_scan" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.zip" class="td-file-input-hidden"
                                            onclick="this.value=null;"
                                            onchange="tdOnFilePick(this, 'tdCdrFileRow', 'tdCdrFileName', 'No file selected')">
                                        <label for="tdCdrFileInput" class="td-file-btn">
                                            <i class="fa-solid fa-paperclip" aria-hidden="true"></i>
                                            <span>Upload File</span>
                                        </label>
                                        <span id="tdCdrFileName"
                                            class="td-file-name">{{ $tender->bid_security_file ? basename($tender->bid_security_file) : 'No file selected' }}</span>
                                        <i class="fa-solid fa-circle-check td-file-check" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="td-saved-panel {{ $hasBidSecSaved ? '' : 'pending' }}">
                                <div class="td-saved-badge">
                                    <i class="fa-solid fa-circle-check" style="font-size:16px; color:#15803D; margin-top:1px; flex-shrink:0;" aria-hidden="true"></i>
                                    <span id="tdBidPanelMsg">{{ $hasBidSecSaved ? 'Bid Security Details Saved Successfully!' : 'Complete Bid Security Details' }}</span>
                                </div>
                                <button type="button" id="tdBidEditBtn" onclick="tdToggleEditSection('bid')"
                                    class="td-edit-btn">
                                    <i class="fa-solid fa-pen-to-square" style="font-size:12px;" aria-hidden="true"></i>
                                    <span>Edit Details</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION 3: TENDER FEE DETAILS --}}
                <div class="td-card">
                    <div class="td-card-strip">
                        <div class="td-tab-group">
                            <div class="td-tab">
                                <span class="td-tab-icon" aria-hidden="true">
                                    <i class="fa-solid fa-receipt"></i>
                                </span>
                                <span>C. Tender Fee Details</span>
                            </div>
                            <svg class="td-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none"
                                aria-hidden="true">
                                <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="td-card-body">
                        <div class="td-fee-grid" id="tdFeeFieldsGrid">
                            <div style="display:flex; flex-direction:column; gap:10px; justify-content:center;">
                                <div class="td-fee-row">
                                    <label for="tdFeeAmount" class="td-inline-label"><span>Tender Fee (PKR)</span><span class="td-req">*</span></label>
                                    <input type="number" step="0.01" name="tender_fee_amount" id="tdFeeAmount"
                                        value="{{ old('tender_fee_amount', $tender->tender_fee_amount) }}"
                                        placeholder="e.g. 5000" class="td-input" {{ $hasFeeSaved ? 'readonly' : '' }}>
                                </div>
                                <div class="td-fee-row">
                                    <label for="tdFeeRefNo" class="td-inline-label"><span>Challan / Receipt No.</span><span class="td-req">*</span></label>
                                    <input type="text" name="tender_fee_ref_no" id="tdFeeRefNo"
                                        value="{{ old('tender_fee_ref_no', $tender->tender_fee_ref_no) }}"
                                        placeholder="e.g. BR-10256" class="td-input" {{ $hasFeeSaved ? 'readonly' : '' }}>
                                </div>
                            </div>

                            <div style="display:flex; flex-direction:column; gap:10px; justify-content:center;">
                                <div class="td-fee-row">
                                    <label for="tdFeePayMode" class="td-inline-label"><span>Fee Payment Mode</span><span class="td-req">*</span></label>
                                    <select name="tender_fee_payment_mode" id="tdFeePayMode" class="td-select"
                                        @if($hasFeeSaved) style="pointer-events:none; background:#F8FAFC;" @endif>
                                        @foreach(['bank_challan' => 'Bank Challan', 'pay_order' => 'Pay Order', 'cheque' => 'Cheque', 'online_transfer' => 'Online Transfer', 'cash' => 'Cash'] as $modeKey => $modeLabel)
                                            <option value="{{ $modeKey }}" {{ old('tender_fee_payment_mode', $tender->tender_fee_payment_mode ?: 'bank_challan') === $modeKey ? 'selected' : '' }}>{{ $modeLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="td-fee-row">
                                    <label for="tdFeeBankAcct" class="td-inline-label"><span>Bank Name</span><span class="td-req">*</span></label>
                                    <select name="tender_fee_bank_account_id" id="tdFeeBankAcct" class="td-select"
                                        @if($hasFeeSaved) style="pointer-events:none; background:#F8FAFC;" @endif>
                                        <option value="">Select Bank Account</option>
                                        @foreach($bankAccounts as $bank)
                                            <option value="{{ $bank->id }}" {{ (string) old('tender_fee_bank_account_id', $tender->tender_fee_bank_account_id) === (string) $bank->id ? 'selected' : '' }}>
                                                {{ $bank->bank_name }} ({{ $bank->account_number }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div style="display:flex; flex-direction:column; gap:10px; justify-content:center;">
                                <div class="td-fee-row">
                                    <label for="tdFeeDate" class="td-inline-label"><span>Payment Date</span><span class="td-req">*</span></label>
                                    <input type="date" name="tender_fee_date" id="tdFeeDate"
                                        value="{{ old('tender_fee_date', optional($tender->tender_fee_date)->format('Y-m-d')) }}"
                                        class="td-input" {{ $hasFeeSaved ? 'readonly' : '' }}>
                                </div>
                                <div class="td-fee-row">
                                    <label for="tdFeeFileInput" class="td-inline-label"><span>Upload Receipt</span><span class="td-req">*</span></label>
                                    <div class="td-file-row {{ !empty($tender->tender_fee_receipt_file) ? 'has-file' : '' }}" id="tdFeeFileRow"
                                        onclick="if(!event.target.closest('label') && !event.target.closest('a')) document.getElementById('tdFeeFileInput').click();">
                                        <input type="file" id="tdFeeFileInput" name="tender_fee_receipt" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.zip" class="td-file-input-hidden"
                                            onclick="this.value=null;"
                                            onchange="tdOnFilePick(this, 'tdFeeFileRow', 'tdFeeFileName', 'No file selected')">
                                        <label for="tdFeeFileInput" class="td-file-btn">
                                            <i class="fa-solid fa-paperclip" aria-hidden="true"></i>
                                            <span>Upload Receipt</span>
                                        </label>
                                        <span id="tdFeeFileName"
                                            class="td-file-name">{{ $tender->tender_fee_receipt_file ? basename($tender->tender_fee_receipt_file) : 'No file selected' }}</span>
                                        <i class="fa-solid fa-circle-check td-file-check" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="td-saved-panel {{ $hasFeeSaved ? '' : 'pending' }}">
                                <div class="td-saved-badge">
                                    <i class="fa-solid fa-circle-check" style="font-size:16px; color:#15803D; margin-top:1px; flex-shrink:0;" aria-hidden="true"></i>
                                    <span id="tdFeePanelMsg">{{ $hasFeeSaved ? 'Tender Fee Details Saved Successfully!' : 'Complete Fee Details' }}</span>
                                </div>
                                <button type="button" id="tdFeeEditBtn" onclick="tdToggleEditSection('fee')"
                                    class="td-edit-btn">
                                    <i class="fa-solid fa-pen-to-square" style="font-size:12px;" aria-hidden="true"></i>
                                    <span>Edit Details</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FOOTER ACTIONS --}}
                <div class="td-footer">
                    <a href="{{ route('tenders.reports') }}" class="td-btn-secondary">&larr; Back to Register</a>
                    <button type="submit" class="td-btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M17 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7l-4-4zm-5 16a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm3-10H5V5h10v4z" />
                        </svg>
                        <span>Update Tender</span>
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        function tdRecalcBidSecurity() {
            var budget = parseFloat(document.getElementById('tdBudgetInput').value) || 0;
            var rate = parseFloat(document.getElementById('tdSecRateInput').value) || 0;
            var amount = Math.round((budget * rate) / 100);
            document.getElementById('tdBidSecAmountInput').value = amount;
            document.getElementById('tdCalcAmountLabel').textContent = 'PKR ' + amount.toLocaleString('en-US');
            document.getElementById('tdCalcSubLabel').textContent = '(' + rate + '% of ' + budget.toLocaleString('en-US') + ')';
        }

        function tdOnFilePick(input, rowId, nameId, emptyText) {
            var row = document.getElementById(rowId);
            var label = document.getElementById(nameId);
            if (!input || !row || !label) return;
            var file = input.files && input.files[0];
            if (file) {
                var kb = Math.max(1, Math.round(file.size / 1024));
                var sizeLabel = kb >= 1024 ? (kb / 1024).toFixed(1) + ' MB' : kb + ' KB';
                label.textContent = file.name + ' (' + sizeLabel + ')';
                row.classList.add('has-file');
            } else {
                label.textContent = emptyText;
                row.classList.remove('has-file');
            }
        }

        function tdToggleEditSection(kind) {
            if (kind === 'bid') {
                var block = document.getElementById('tdBidFieldsBlock');
                var cdr = document.getElementById('tdCdrNo');
                var dt = document.getElementById('tdDepositDate');
                var msg = document.getElementById('tdBidPanelMsg');
                var rateInput = document.getElementById('tdSecRateInput');
                if (cdr) { cdr.removeAttribute('readonly'); cdr.style.background = '#FFFFFF'; }
                if (dt) { dt.removeAttribute('readonly'); dt.style.background = '#FFFFFF'; }
                if (block) {
                    block.classList.add('td-section-editing');
                    setTimeout(function () { block.classList.remove('td-section-editing'); }, 1800);
                }
                if (msg) msg.textContent = 'Editing Bid Security Details — click Update Tender to save.';
                if (cdr) cdr.focus();
                else if (rateInput) rateInput.focus();
            } else {
                var feeIds = ['tdFeeAmount', 'tdFeeRefNo', 'tdFeeDate'];
                feeIds.forEach(function (id) {
                    var el = document.getElementById(id);
                    if (el) { el.removeAttribute('readonly'); el.style.background = '#FFFFFF'; }
                });
                ['tdFeePayMode', 'tdFeeBankAcct'].forEach(function (id) {
                    var sel = document.getElementById(id);
                    if (sel) { sel.style.pointerEvents = 'auto'; sel.style.background = '#FFFFFF'; }
                });
                var grid = document.getElementById('tdFeeFieldsGrid');
                var fmsg = document.getElementById('tdFeePanelMsg');
                if (grid) {
                    grid.classList.add('td-section-editing');
                    setTimeout(function () { grid.classList.remove('td-section-editing'); }, 1800);
                }
                if (fmsg) fmsg.textContent = 'Editing Tender Fee Details — click Update Tender to save.';
                var amt = document.getElementById('tdFeeAmount');
                if (amt) amt.focus();
            }
        }
    </script>
</x-app-layout>