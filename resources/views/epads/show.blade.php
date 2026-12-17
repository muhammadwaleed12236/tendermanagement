<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @php
        $closing = $epad->displayClosingDate();
        $awardDate = $epad->displayAwardDate();
        $loiDate = $epad->letter_of_intent_date ? \Carbon\Carbon::parse($epad->letter_of_intent_date)->timezone('Asia/Karachi') : null;
        $createdAt = $epad->created_at ? $epad->created_at->copy()->timezone('Asia/Karachi') : null;
        $updatedAt = $epad->updated_at ? $epad->updated_at->copy()->timezone('Asia/Karachi') : null;
        $printedBy = auth()->user()?->name ?? 'Authorized User';
        $printedAt = now('Asia/Karachi')->format('d-M-Y h:i A');
    @endphp

    <style>
        .eps-page,
        .eps-page *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .eps-page i[class*="fa-"] {
            box-sizing: border-box;
            line-height: 1;
        }
        .eps-page {
            background: #F4F7FB;
            min-height: calc(100vh - 64px);
            padding: 18px 20px 36px;
            --eps-tab-w: 275px;
        }
        .eps-shell {
            max-width: 1220px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* 1. MASTER HEADER BANNER (Locked PDF Standard) */
        .eps-banner {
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
        .eps-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }
        .eps-banner-secretariat {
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
            .eps-banner-secretariat { display: block; }
        }
        .eps-banner-left {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 3;
            min-width: 0;
        }
        .eps-banner-icon {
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
        .eps-banner-divider {
            width: 2px;
            height: 44px;
            background: rgba(255, 255, 255, 0.65);
            margin: 0 16px;
            flex-shrink: 0;
        }
        .eps-banner-title {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 28px;
            letter-spacing: -0.01em;
        }
        .eps-banner-sub {
            margin: 2px 0 0;
            font-size: 13px;
            font-weight: 400;
            color: #E3F2FD;
            line-height: 18px;
        }
        .eps-banner-right {
            position: relative;
            z-index: 3;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .eps-ref-pill {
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
        .eps-ref-pill:hover { background: rgba(255, 255, 255, 0.28); color: #FFFFFF; }

        .eps-body {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* 2. LOCKED CURVED TAB CARD (Equal Width) */
        .eps-card {
            border: 2px solid #1565C0;
            border-radius: 14px;
            background: #FFFFFF;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.08);
        }
        .eps-card-bar {
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            gap: 10px;
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            min-height: 48px;
            padding-right: 14px;
        }
        .eps-tab-group {
            display: flex;
            align-items: stretch;
            flex: 0 0 auto;
            max-width: 100%;
        }
        .eps-card-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 14.5px;
            font-weight: 700;
            line-height: 20px;
            padding: 7px 14px;
            width: var(--eps-tab-w, 275px);
            white-space: nowrap;
        }
        .eps-tab-ico {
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
        .eps-tab-ico i { font-size: 16px; color: #0866D9; }
        .eps-tab-ico svg { width: 20px; height: 20px; display: block; }
        .eps-curved-cap {
            width: 34px;
            height: auto;
            min-height: 48px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }
        @media (max-width: 640px) {
            .eps-tab-group { width: 100%; }
            .eps-card-tab { width: auto; flex: 1; }
        }

        /* Procurement Strip */
        .eps-proc-strip {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            padding: 14px 16px;
            gap: 12px;
        }
        .eps-proc-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding-right: 10px;
            border-right: 1px solid #E2E8F0;
        }
        .eps-proc-item:last-child { border-right: none; padding-right: 0; }
        .eps-proc-ico {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #EEF4FF;
            border: 1px solid #C5DDF7;
            color: #0866D9;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .eps-proc-ico i { font-size: 19px; color: #0866D9; }
        .eps-proc-ico svg { width: 22px; height: 22px; display: block; }
        .eps-proc-lbl { font-size: 12px; font-weight: 700; color: #0B2863; margin-bottom: 2px; }
        .eps-proc-val { font-size: 15px; font-weight: 800; color: #0F172A; line-height: 1.25; }

        /* 2-Column Grids */
        .eps-two-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .eps-kv-table {
            width: 100%;
            border-collapse: collapse;
        }
        .eps-kv-table tr {
            border-bottom: 1px solid #E2E8F0;
        }
        .eps-kv-table tr:last-child { border-bottom: none; }
        .eps-kv-table td {
            padding: 9px 12px;
            font-size: 12.5px;
            vertical-align: middle;
        }
        .eps-kv-key {
            width: 175px;
            font-weight: 700;
            color: #0F172A;
            white-space: nowrap;
        }
        .eps-kv-colon {
            width: 16px;
            font-weight: 700;
            color: #475569;
            text-align: center;
        }
        .eps-kv-val {
            font-weight: 600;
            color: #0F172A;
            line-height: 1.4;
        }
        .eps-award-rows { background: #F4FBF6; }

        /* Status Pill */
        .eps-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 11px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            white-space: nowrap;
        }
        .eps-st-accepted { background: #DCFCE7; color: #166534; border: 1px solid #86EFAC; }
        .eps-st-pending { background: #FEF3C7; color: #B45309; border: 1px solid #FDE68A; }
        .eps-st-rejected { background: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA; }
        .eps-st-draft { background: #EEF2FF; color: #3730A3; border: 1px solid #C7D2FE; }

        /* Attached Documents Table (Locked PDF Rounded Style) */
        .eps-doc-wrap { padding: 12px 14px 14px; }
        .eps-doc-scroll {
            overflow-x: auto;
            border: 1.5px solid #5B9BD5;
            border-radius: 14px;
            padding: 5px;
            background: #FFFFFF;
            box-shadow: 0 2px 8px rgba(15, 41, 74, 0.05);
            scrollbar-width: thin;
            scrollbar-color: #0866D9 #EAF2FD;
        }
        .eps-doc-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 3px 3px;
            min-width: 720px;
            background: #FFFFFF;
        }
        .eps-doc-table th {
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
        .eps-doc-table td {
            background: #FFFFFF;
            padding: 7px 9px;
            border: 1px solid #E3F2FD;
            border-radius: 6px;
            font-size: 12.5px;
            font-weight: 400;
            color: #111111;
            text-align: center;
            vertical-align: middle;
        }
        .eps-doc-badge {
            display: inline-flex;
            padding: 2px 5px;
            border-radius: 4px;
            font-size: 9.5px;
            font-weight: 800;
            color: #FFFFFF;
            margin-right: 6px;
        }
        .eps-doc-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            height: 27px;
            padding: 0 11px;
            border-radius: 6px;
            border: 1px solid #CBD5E1;
            background: #F8FAFC;
            color: #0B5ED7;
            font-size: 11.5px;
            font-weight: 700;
            text-decoration: none;
        }
        .eps-doc-btn:hover { background: #EFF6FF; border-color: #93C5FD; }

        /* Remarks */
        .eps-remarks-box {
            padding: 12px 14px;
            font-size: 12.5px;
            color: #1E293B;
            line-height: 1.5;
            min-height: 78px;
        }

        /* Footer */
        .eps-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            padding-top: 4px;
        }
        .eps-btn {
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
        .eps-btn-back { background: #FFFFFF; border: 1.5px solid #CBD5E1; color: #0B2863; }
        .eps-btn-back:hover { background: #EFF6FF; }
        .eps-btn-edit {
            background: linear-gradient(180deg, #1E6BE3 0%, #0052B4 100%);
            border: 1px solid #0B4AB8;
            color: #FFFFFF;
            box-shadow: 0 3px 10px rgba(0, 82, 180, 0.22);
        }
        .eps-btn-print { background: #FFFFFF; border: 1.5px solid #BFDBFE; color: #0B2863; }
        .eps-btn-print:hover { background: #EFF6FF; }
        .eps-btn-pdf {
            height: 40px;
            padding: 0 16px;
            border-radius: 10px;
            background: linear-gradient(180deg, #C81414 0%, #8E0B0B 100%);
            border: 1.5px solid #EF4444;
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 3px 9px rgba(142, 11, 11, 0.25);
        }
        .eps-btn-pdf:hover { filter: brightness(1.06); }
        .eps-btn-sep {
            width: 1.5px;
            height: 19px;
            background: rgba(255, 255, 255, 0.72);
            border-radius: 1px;
            flex-shrink: 0;
        }

        .eps-print-meta { display: none; }

        @page { size: A4 portrait; margin: 12mm; }
        @media print {
            nav, header, .no-print, .eps-footer { display: none !important; }
            .eps-page { background: #FFFFFF !important; padding: 0 !important; min-height: auto !important; }
            .eps-shell { max-width: 100% !important; box-shadow: none !important; border: 1px solid #CBD5E1 !important; }
            .eps-print-meta {
                display: flex !important;
                justify-content: space-between;
                font-size: 10.5px;
                color: #475569;
                padding: 8px 14px;
                border-bottom: 1px solid #CBD5E1;
                background: #F8FAFC;
            }
            * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        }

        @media (max-width: 900px) {
            .eps-proc-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .eps-proc-item { border-right: none; }
            .eps-two-col { grid-template-columns: 1fr; }
        }
    </style>

    <div class="eps-page">
        <div class="eps-shell">

            <!-- Master Header Banner (Locked PDF Standard) -->
            <div class="eps-banner">
                <svg class="eps-banner-wave" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5" fill-opacity="0.60" />
                    <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6" fill-opacity="0.45" />
                </svg>

                <div class="eps-banner-secretariat" aria-hidden="true">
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

                <div class="eps-banner-left">
                    <div class="eps-banner-icon" aria-hidden="true">
                        <svg width="31" height="31" viewBox="0 0 28 28" fill="none">
                            <path d="M6.5 4.5C6.5 3.67157 7.17157 3 8 3H16L21 8V22C21 22.8284 20.3284 23.5 19.5 23.5H8C7.17157 23.5 6.5 22.8284 6.5 22V4.5Z" fill="#FFFFFF" />
                            <path d="M16 3L21 8H17C16.4477 8 16 7.55228 16 7V3Z" fill="#FFE0B2" />
                            <rect x="9.5" y="10.5" width="7.5" height="1.8" rx="0.9" fill="#FF9800" />
                            <rect x="9.5" y="14" width="5.5" height="1.8" rx="0.9" fill="#FF9800" />
                            <circle cx="19.5" cy="19.5" r="5" fill="#FFFFFF" stroke="#FF9800" stroke-width="1.5" />
                            <path d="M17.3 19.5L18.9 21.1L21.9 18.1" stroke="#FF9800" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div class="eps-banner-divider" aria-hidden="true"></div>
                    <div>
                        <h1 class="eps-banner-title">e-PADS Record Details</h1>
                        <p class="eps-banner-sub">Complete procurement, bid and award information</p>
                    </div>
                </div>
                <div class="eps-banner-right">
                    <span class="eps-ref-pill">Ref. / Bid ID: {{ $epad->displayRefNo() }}</span>
                    <a href="{{ $backUrl ?? route('epads.index') }}" class="eps-ref-pill no-print">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7 7-7-7 7-7"/></svg>
                        <span>EPADS Records</span>
                    </a>
                </div>
            </div>

            <!-- Print-Only Meta Header (A4 requirement: print date + user) -->
            <div class="eps-print-meta">
                <span><strong>Print Date:</strong> {{ $printedAt }} (PKT)</span>
                <span><strong>Printed By:</strong> {{ $printedBy }}</span>
            </div>

            <div class="eps-body">
                @if(session('success'))
                    <div class="no-print" style="padding:10px 14px; border-radius:8px; background:#ECFDF5; border:1px solid #86EFAC; color:#166534; font-size:12.5px; font-weight:600;">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Section 1: Procurement Details -->
                <div class="eps-card">
                    <div class="eps-card-bar">
                        <div class="eps-tab-group">
                            <div class="eps-card-tab">
                                <span class="eps-tab-ico" aria-hidden="true"><i class="fa-solid fa-building-columns"></i></span>
                                <span>Procurement Details</span>
                            </div>
                            <svg class="eps-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                        <div style="align-self:center;">
                            @if($epad->isDraft())
                                <span class="eps-status-pill eps-st-draft">Draft</span>
                            @elseif($epad->isAccepted())
                                <span class="eps-status-pill eps-st-accepted">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="#15803D" aria-hidden="true"><path fill-rule="evenodd" clip-rule="evenodd" d="M5 3a1 1 0 0 0-1 1v2a5 5 0 0 0 4 4.9 6.02 6.02 0 0 0 3 3.9V18H8.5a1.5 1.5 0 0 0-1.5 1.5V21h10v-1.5A1.5 1.5 0 0 0 15.5 18H13v-3.2a6.02 6.02 0 0 0 3-3.9A5 5 0 0 0 20 6V4a1 1 0 0 0-1-1H5zm0 2h2v3.9A3.001 3.001 0 0 1 5 6V5zm14 0v1a3.001 3.001 0 0 1-2 2.9V5h2zm-7 .4 1.02 2.07 2.28.33-1.65 1.61.39 2.27L12 10.6l-2.04 1.08.39-2.27L8.7 7.8l2.28-.33L12 5.4z"/></svg>
                                    <span>Accepted / Awarded</span>
                                </span>
                            @elseif($epad->isRejected())
                                <span class="eps-status-pill eps-st-rejected">&#10005; Rejected / Disqualified</span>
                            @else
                                <span class="eps-status-pill eps-st-pending">Under Evaluation / Pending</span>
                            @endif
                        </div>
                    </div>

                    <div class="eps-proc-strip">
                        <div class="eps-proc-item">
                            <div class="eps-proc-ico" aria-hidden="true">
                                <i class="fa-solid fa-users"></i>
                            </div>
                            <div>
                                <div class="eps-proc-lbl">Vendor Name</div>
                                <div class="eps-proc-val">{{ $epad->vendor_name }}</div>
                            </div>
                        </div>

                        <div class="eps-proc-item">
                            <div class="eps-proc-ico" aria-hidden="true">
                                <i class="fa-solid fa-building"></i>
                            </div>
                            <div>
                                <div class="eps-proc-lbl">Department Name</div>
                                <div class="eps-proc-val">{{ $epad->department?->name ?: '—' }}</div>
                            </div>
                        </div>

                        <div class="eps-proc-item">
                            <div class="eps-proc-ico" aria-hidden="true">
                                <i class="fa-solid fa-layer-group"></i>
                            </div>
                            <div>
                                <div class="eps-proc-lbl">Procurement Type &amp; Method</div>
                                <div class="eps-proc-val">
                                    {{ $epad->category ?: '—' }}
                                    @if(!empty($epad->procurement_method) && $epad->procurement_method !== $epad->category)
                                        <span style="font-size:11.5px; font-weight:600; color:#475569;">({{ $epad->procurement_method }})</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="eps-proc-item">
                            <div class="eps-proc-ico" aria-hidden="true">
                                <i class="fa-solid fa-file-lines"></i>
                            </div>
                            <div>
                                <div class="eps-proc-lbl">e-PADS Reference / Bid ID</div>
                                <div class="eps-proc-val">{{ $epad->displayRefNo() }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Bid Information + Award Details -->
                <div class="eps-two-col">
                    <div class="eps-card">
                        <div class="eps-card-bar">
                            <div class="eps-tab-group">
                                <div class="eps-card-tab">
                                    <span class="eps-tab-ico" aria-hidden="true"><i class="fa-solid fa-scale-balanced"></i></span>
                                    <span>Bid Information</span>
                                </div>
                                <svg class="eps-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>
                        <table class="eps-kv-table">
                            <tr>
                                <td class="eps-kv-key">Items / Work Description</td>
                                <td class="eps-kv-colon">:</td>
                                <td class="eps-kv-val">{{ $epad->items_description ?: '—' }}</td>
                            </tr>
                            <tr>
                                <td class="eps-kv-key">Closing Date &amp; Time</td>
                                <td class="eps-kv-colon">:</td>
                                <td class="eps-kv-val">{{ $closing ? $closing->format('d-M-Y h:i A') : '—' }}</td>
                            </tr>
                            <tr>
                                <td class="eps-kv-key">Bid Amount (PKR)</td>
                                <td class="eps-kv-colon">:</td>
                                <td class="eps-kv-val" style="font-weight:800;">PKR &nbsp;{{ number_format((float)($epad->budget ?? 0), 0) }}</td>
                            </tr>
                            <tr>
                                <td class="eps-kv-key">Bid Status</td>
                                <td class="eps-kv-colon">:</td>
                                <td class="eps-kv-val">
                                    @if($epad->isDraft())
                                        <span class="eps-status-pill eps-st-draft">Draft</span>
                                    @elseif($epad->isAccepted())
                                        <span class="eps-status-pill eps-st-accepted">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="#15803D" aria-hidden="true"><path fill-rule="evenodd" clip-rule="evenodd" d="M5 3a1 1 0 0 0-1 1v2a5 5 0 0 0 4 4.9 6.02 6.02 0 0 0 3 3.9V18H8.5a1.5 1.5 0 0 0-1.5 1.5V21h10v-1.5A1.5 1.5 0 0 0 15.5 18H13v-3.2a6.02 6.02 0 0 0 3-3.9A5 5 0 0 0 20 6V4a1 1 0 0 0-1-1H5zm0 2h2v3.9A3.001 3.001 0 0 1 5 6V5zm14 0v1a3.001 3.001 0 0 1-2 2.9V5h2zm-7 .4 1.02 2.07 2.28.33-1.65 1.61.39 2.27L12 10.6l-2.04 1.08.39-2.27L8.7 7.8l2.28-.33L12 5.4z"/></svg>
                                            <span>Accepted / Awarded</span>
                                        </span>
                                    @elseif($epad->isRejected())
                                        <span class="eps-status-pill eps-st-rejected">&#10005; Rejected / Disqualified</span>
                                    @else
                                        <span class="eps-status-pill eps-st-pending">Under Evaluation / Pending</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div class="eps-card">
                        <div class="eps-card-bar">
                            <div class="eps-tab-group">
                                <div class="eps-card-tab">
                                    <span class="eps-tab-ico" aria-hidden="true"><i class="fa-solid fa-trophy"></i></span>
                                    <span>Award Details</span>
                                </div>
                                <svg class="eps-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>
                        @if($epad->isAccepted())
                            <table class="eps-kv-table eps-award-rows">
                                <tr>
                                    <td class="eps-kv-key">Award Date</td>
                                    <td class="eps-kv-colon">:</td>
                                    <td class="eps-kv-val">{{ $awardDate ? $awardDate->format('d-M-Y') : '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="eps-kv-key">Award Value (PKR)</td>
                                    <td class="eps-kv-colon">:</td>
                                    <td class="eps-kv-val" style="font-weight:800;">
                                        {{ $epad->awarded_amount !== null ? 'PKR ' . number_format((float)$epad->awarded_amount, 0) : '—' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="eps-kv-key">LOI Reference No.</td>
                                    <td class="eps-kv-colon">:</td>
                                    <td class="eps-kv-val">{{ $epad->letter_of_intent_ref ?: '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="eps-kv-key">LOI Issue Date</td>
                                    <td class="eps-kv-colon">:</td>
                                    <td class="eps-kv-val">{{ $loiDate ? $loiDate->format('d-M-Y') : '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="eps-kv-key">Contract / Work Order No.</td>
                                    <td class="eps-kv-colon">:</td>
                                    <td class="eps-kv-val">{{ $epad->displayContractOrWorkOrder() ?: '—' }}</td>
                                </tr>
                            </table>
                        @else
                            <div style="padding:36px 18px; text-align:center; color:#64748B; font-size:13px; font-weight:600; background:#F8FAFC; height:100%; display:flex; align-items:center; justify-content:center;">
                                Not Awarded Yet
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Section 3: Attached Documents -->
                <div class="eps-card">
                    <div class="eps-card-bar">
                        <div class="eps-tab-group">
                            <div class="eps-card-tab">
                                <span class="eps-tab-ico" aria-hidden="true"><i class="fa-solid fa-paperclip"></i></span>
                                <span>Attached Documents</span>
                            </div>
                            <svg class="eps-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div class="eps-doc-wrap">
                        <div class="eps-doc-scroll">
                        <table class="eps-doc-table">
                            <thead>
                                <tr>
                                    <th style="white-space:nowrap; text-align:center;">Sr. No.</th>
                                    <th>Document Title</th>
                                    <th>File Name</th>
                                    <th style="width:85px; text-align:center;">File Type</th>
                                    <th style="width:95px; text-align:center;">File Size</th>
                                    <th style="width:165px; text-align:center;">Uploaded On</th>
                                    <th class="no-print" style="width:190px; text-align:center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($epad->attachments as $idx => $att)
                                    @php
                                        $ext = strtoupper($att->file_type ?: 'PDF');
                                        $bg = $ext === 'ZIP' ? '#D97706' : (in_array($ext, ['DOC', 'DOCX']) ? '#2563EB' : '#DC2626');
                                        $upAt = $att->created_at ? $att->created_at->copy()->timezone('Asia/Karachi')->format('d-M-Y h:i A') : '—';
                                    @endphp
                                    <tr>
                                        <td style="text-align:center; font-weight:700;">{{ $idx + 1 }}</td>
                                        <td style="font-weight:700;">{{ $att->title }}</td>
                                        <td>
                                            <div style="display:inline-flex; align-items:center; gap:7px; justify-content:center;">
                                                <x-doc-badge :ext="$ext" />
                                                <a href="{{ route('epads.attachments.view', [$epad, $att]) }}" target="_blank"
                                                   style="color:#0B5ED7; font-weight:600; text-decoration:underline;">{{ $att->file_name }}</a>
                                            </div>
                                        </td>
                                        <td style="text-align:center; font-weight:600;">{{ $ext }}</td>
                                        <td style="text-align:center; font-weight:600;">{{ $att->formatted_size }}</td>
                                        <td style="text-align:center;">{{ $upAt }}</td>
                                        <td class="no-print" style="text-align:center;">
                                            <div style="display:inline-flex; gap:6px;">
                                                <a href="{{ route('epads.attachments.view', [$epad, $att]) }}" target="_blank" class="eps-doc-btn">
                                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                                    <span>View</span>
                                                </a>
                                                <a href="{{ route('epads.attachments.download', [$epad, $att]) }}" class="eps-doc-btn">
                                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V3"/></svg>
                                                    <span>Download</span>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" style="text-align:center; padding:16px; color:#64748B; font-weight:600;">
                                            No documents attached
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>

                <!-- Section 4: Remarks + Record Information -->
                <div class="eps-two-col">
                    <div class="eps-card">
                        <div class="eps-card-bar">
                            <div class="eps-tab-group">
                                <div class="eps-card-tab">
                                    <span class="eps-tab-ico" aria-hidden="true"><i class="fa-solid fa-comment-dots"></i></span>
                                    <span>Remarks</span>
                                </div>
                                <svg class="eps-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>
                        <div class="eps-remarks-box">
                            {{ $epad->remarks ?: 'No remarks recorded.' }}
                        </div>
                    </div>

                    <div class="eps-card">
                        <div class="eps-card-bar">
                            <div class="eps-tab-group">
                                <div class="eps-card-tab">
                                    <span class="eps-tab-ico" aria-hidden="true"><i class="fa-solid fa-circle-info"></i></span>
                                    <span>Record Information</span>
                                </div>
                                <svg class="eps-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>
                        <table class="eps-kv-table">
                            <tr>
                                <td class="eps-kv-key">Created On</td>
                                <td class="eps-kv-colon">:</td>
                                <td class="eps-kv-val">{{ $createdAt ? $createdAt->format('d-M-Y h:i A') : '—' }}</td>
                            </tr>
                            <tr>
                                <td class="eps-kv-key">Created By</td>
                                <td class="eps-kv-colon">:</td>
                                <td class="eps-kv-val">{{ $epad->creator?->name ?: 'System' }}</td>
                            </tr>
                            <tr>
                                <td class="eps-kv-key">Last Updated On</td>
                                <td class="eps-kv-colon">:</td>
                                <td class="eps-kv-val">{{ $updatedAt ? $updatedAt->format('d-M-Y h:i A') : '—' }}</td>
                            </tr>
                            <tr>
                                <td class="eps-kv-key">Updated By</td>
                                <td class="eps-kv-colon">:</td>
                                <td class="eps-kv-val">{{ $epad->updater?->name ?: ($epad->creator?->name ?: 'System') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Footer Action Buttons -->
                <div class="eps-footer no-print">
                    <a href="{{ $backUrl ?? route('epads.index') }}" class="eps-btn eps-btn-back">
                        <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7 7-7-7 7-7"/></svg>
                        <span>Back to List</span>
                    </a>

                    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                        @if($canEdit)
                            <a href="{{ route('epads.edit', $epad) }}" class="eps-btn eps-btn-edit">
                                <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 113 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                <span>Edit Record</span>
                            </a>
                        @endif
                        <button type="button" class="eps-btn eps-btn-print" onclick="printEpadRecord(@js($epad->displayRefNo()))">
                            <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z"/></svg>
                            <span>Print</span>
                        </button>
                        <button type="button" class="eps-btn-pdf" onclick="printEpadRecord(@js($epad->displayRefNo()))" title="Print / Save as {{ $epad->displayRefNo() }}.pdf">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 2h8l5 5v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1z" fill="#FFFFFF"/><path d="M14 2v5h5" fill="#FECACA"/><path d="M9.5 13.5c1-2.5 2.5-4 2.5-5.5s-.8-1-1 0c-.3 1.3.5 3.3 2.5 4.5 1.3.8 2.8.8 2.8 0s-1.5-.8-3.3 0c-2 .8-4.5 2-3.5 1z" stroke="#B91C1C" stroke-width="1.2" stroke-linecap="round"/><rect x="6.5" y="15.5" width="11" height="5" rx="1" fill="#B91C1C"/><text x="12" y="19.3" text-anchor="middle" font-size="4.4" font-weight="800" fill="#FFFFFF" font-family="Arial,sans-serif">PDF</text></svg>
                            <span class="eps-btn-sep" aria-hidden="true"></span>
                            <span>PDF</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        function printEpadRecord(refNo) {
            const prevTitle = document.title;
            document.title = refNo || 'e-PADS-Record';
            window.print();
            setTimeout(function () { document.title = prevTitle; }, 500);
        }
    </script>

    @if(request()->boolean('print'))
        <script>
            window.addEventListener('load', function () {
                setTimeout(function () { printEpadRecord(@js($epad->displayRefNo())); }, 250);
            });
        </script>
    @endif
</x-app-layout>
