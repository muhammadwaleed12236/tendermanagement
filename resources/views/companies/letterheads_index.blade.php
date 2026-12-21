<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .lh-shell,
        .lh-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .lh-shell i[class*="fa-"] { box-sizing: border-box; line-height: 1; }
        .lh-shell {
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 50%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 20px 48px;
            color: #0B2863;
            overflow-x: clip;
        }
        .lh-container {
            max-width: 1420px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        .lh-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
        }
        .lh-breadcrumb a { color: #0052B4; text-decoration: none; }
        .lh-breadcrumb a:hover { text-decoration: underline; }

        /* Lock PDF Master Header Banner */
        .lh-banner {
            width: 100%;
            min-height: 92px;
            padding: 16px 22px;
            border-radius: 14px;
            border: 2px solid #FFFFFF;
            background: linear-gradient(90deg, #0052B4 0%, #0066CC 52%, #0073E6 100%);
            box-shadow: 0 4px 12px rgba(0, 65, 130, 0.16);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .lh-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }
        .lh-banner-secretariat {
            display: none;
            position: absolute;
            right: 22px;
            bottom: 0;
            z-index: 1;
            opacity: 0.20;
            pointer-events: none;
            line-height: 0;
        }
        @media (min-width: 768px) { .lh-banner-secretariat { display: block; } }
        .lh-banner-left {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 3;
            min-width: 0;
            flex: 1 1 320px;
        }
        .lh-banner-icon {
            width: 48px;
            height: 48px;
            border-radius: 11px;
            background: #FF9800;
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 22px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }
        .lh-banner-divider {
            width: 2px;
            height: 44px;
            background: rgba(255, 255, 255, 0.65);
            margin: 0 15px;
            flex-shrink: 0;
        }
        .lh-title { margin: 0; font-size: 22px; font-weight: 700; color: #FFFFFF; line-height: 28px; }
        .lh-subtitle { margin: 2px 0 0; font-size: 13px; font-weight: 400; color: #E3F2FD; line-height: 18px; }
        .lh-banner-actions { display: flex; align-items: center; gap: 9px; position: relative; z-index: 3; flex-wrap: wrap; }
        .lh-banner-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 37px;
            padding: 0 14px;
            border-radius: 10px;
            background: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            color: #0052B4;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.14);
        }
        .lh-banner-btn:hover { background: #EFF6FF; }

        /* 3 Lock PDF Wave KPI Cards */
        .lh-stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }
        @media (max-width: 960px) { .lh-stats-grid { grid-template-columns: 1fr; } }

        .lh-summary-card {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
            border: 1.5px solid #93C5FD;
            border-radius: 16px;
            padding: 16px 18px 20px;
            min-height: 110px;
            box-shadow: 0 6px 16px rgba(15, 41, 74, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease;
        }
        .lh-summary-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(15, 41, 74, 0.12);
        }
        .lh-summary-card.is-navy { background: linear-gradient(135deg, #F5F3FF 0%, #EDE9FE 100%); border-color: #C4B5FD; --lh-w1: #E4DAFE; --lh-w2: #D8CCFE; }
        .lh-summary-card.is-teal { background: linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 100%); border-color: #86EFAC; --lh-w1: #C6F6D5; --lh-w2: #A7F3D0; }
        .lh-summary-card:not(.is-navy):not(.is-teal) { --lh-w1: #CFE2FF; --lh-w2: #B6D4FE; }
        .lh-summary-left { position: relative; z-index: 2; display: flex; align-items: center; gap: 14px; min-width: 0; flex: 1 1 auto; }
        .lh-summary-left > div:last-child { flex: 1 1 auto; text-align: center; }
        .lh-summary-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background-color: #1D4ED8;
            border-top: 1.5px solid rgba(255, 255, 255, 0.4);
            border-bottom: 4px solid #07255e;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: 0 8px 18px rgba(29, 78, 216, 0.35);
            flex-shrink: 0;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .lh-summary-card:hover .lh-summary-icon {
            transform: scale(1.08) rotate(-4deg);
        }
        .lh-summary-icon.is-navy { background-color: #7C3AED; border-bottom-color: #4c1d95; box-shadow: 0 8px 18px rgba(124, 58, 237, 0.35); }
        .lh-summary-icon.is-teal { background-color: #16A34A; border-bottom-color: #064e3b; box-shadow: 0 8px 18px rgba(22, 163, 74, 0.35); }
        .lh-summary-label { font-size: 13px; font-weight: 700; color: #0B2863; line-height: 17px; }
        .lh-summary-count { font-size: 24px; font-weight: 800; color: #0B2863; line-height: 28px; margin: 2px 0; font-variant-numeric: tabular-nums; }
        .lh-summary-sub { font-size: 12px; font-weight: 600; color: #475569; }
        .lh-ring-wrap { position: relative; z-index: 2; width: 58px; height: 58px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .lh-ring-text { position: absolute; font-size: 12px; font-weight: 800; color: #0B2863; }
        .lh-wave-svg { position: absolute; left: 0; right: 0; bottom: 0; width: 100%; height: 28px; pointer-events: none; z-index: 1; }

        /* Full-Width Lock PDF Curved-Tab Company Cards */
        .lh-company-list { display: flex; flex-direction: column; gap: 20px; }
        .lh-company-card {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11);
            overflow: hidden;
        }
        .lh-lock-strip {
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
        .lh-lock-tab-group { display: flex; align-items: stretch; flex: 0 0 auto; max-width: 100%; }
        .lh-lock-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 14.5px;
            font-weight: 700;
            padding: 7px 16px;
            min-width: 280px;
            white-space: nowrap;
        }
        .lh-lock-tab-ico {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #FFFFFF;
            color: #0866D9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 13px;
            font-weight: 800;
            box-shadow: 0 1px 4px rgba(0, 38, 100, 0.16);
        }
        .lh-curved-cap { width: 34px; min-height: 48px; flex-shrink: 0; display: block; margin-left: -1px; }
        .lh-strip-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; padding: 6px 0; }
        .lh-default-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 11px;
            border-radius: 999px;
            background: #DBEAFE;
            border: 1px solid #93C5FD;
            color: #1D4ED8;
            font-size: 11.5px;
            font-weight: 700;
        }
        .lh-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 36px;
            padding: 0 15px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            border: 1px solid #0052B4;
            border-radius: 9px;
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 2px 6px rgba(0, 82, 180, 0.25);
            white-space: nowrap;
        }
        .lh-btn-primary:hover { filter: brightness(1.06); }

        /* Side-by-Side Dual Template Previews */
        .lh-previews-grid {
            padding: 18px 20px 22px;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
            background: #FFFFFF;
        }
        @media (max-width: 900px) {
            .lh-previews-grid {
                grid-template-columns: 1fr;
            }
        }
        .lh-preview-col {
            display: flex;
            flex-direction: column;
            gap: 10px;
            min-width: 0;
        }
        .lh-preview-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 8px 12px;
            background: #f1f6fb;
            border: 1px solid #d5e0ec;
            border-radius: 8px;
        }
        .lh-preview-label {
            font-size: 0.8rem;
            font-weight: 800;
            color: #0e2443;
            display: flex;
            align-items: center;
            gap: 7px;
        }
        .lh-preview-tag {
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 2px 8px;
            border-radius: 9999px;
            background: #ffffff;
            border: 1px solid #cfdceb;
            color: #1f62d6;
        }
        .lh-preview-viewport {
            width: 100%;
            aspect-ratio: 794 / 1123;
            position: relative;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(14, 36, 67, 0.08);
        }
        .lh-a4-stage {
            width: 794px;
            min-height: 1123px;
            position: absolute;
            top: 0;
            left: 0;
            transform-origin: top left;
            pointer-events: none;
            background: #ffffff;
        }
        .lh-a4-stage .orig-doc-wrap {
            width: 794px;
            min-height: 1123px;
        }
        .lh-a4-stage .lh-print-frame {
            width: 100%;
            min-height: 1123px;
        }

        /* Official Approved Template CSS (Scoped cleanly for Previews) */
        @include('bills.partials.company_original_templates_css')
    </style>

    @php
        $ringRadius = 24;
        $ringCirc = round(2 * pi() * $ringRadius, 2);
        $totalPct = $totalCount > 0 ? 100 : 0;
        $customPct = $totalCount > 0 ? (int) round(($customCount / $totalCount) * 100) : 0;
        $defaultCount = max(0, $totalCount - $customCount);
        $defaultPct = $totalCount > 0 ? (int) round(($defaultCount / $totalCount) * 100) : 0;
        $totalOffset = round($ringCirc * (1 - ($totalPct / 100)), 2);
        $customOffset = round($ringCirc * (1 - ($customPct / 100)), 2);
        $defaultOffset = round($ringCirc * (1 - ($defaultPct / 100)), 2);

        $accentClasses = ['', 'accent-navy', 'accent-teal', 'accent-indigo'];
        $avatarPalette = ['#1f62d6', '#132c52', '#0d9488', '#4f46e5', '#2563eb', '#059669'];
    @endphp

    <div class="lh-shell">
        <div class="lh-container">

            <!-- Breadcrumb -->
            <div class="lh-breadcrumb">
                <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house" style="margin-right:4px;"></i>Dashboard</a>
                <span>/</span>
                <span>Master Data Management</span>
                <span>/</span>
                <span style="color: #0B2863;">Official Letterheads</span>
            </div>

            <!-- Lock PDF Master Header Banner -->
            <div class="lh-banner">
                <svg class="lh-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                    <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#38BDF8" fill-opacity="0.24"/>
                </svg>

                <div class="lh-banner-secretariat" aria-hidden="true">
                    <svg width="210" height="86" viewBox="0 0 240 90" fill="none">
                        <path d="M120 12L120 6M120 12C100 12 86 24 84 42H156C154 24 140 12 120 12Z" stroke="#FFFFFF" stroke-width="2" fill="#FFFFFF" fill-opacity="0.2"/>
                        <rect x="82" y="42" width="76" height="6" fill="#FFFFFF" />
                        <rect x="88" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="102" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="118" y="51" width="5" height="21" fill="#FFFFFF" />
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

                <div class="lh-banner-left">
                    <div class="lh-banner-icon" aria-hidden="true">
                        <i class="fa-solid fa-file-signature"></i>
                    </div>
                    <div class="lh-banner-divider" aria-hidden="true"></div>
                    <div style="min-width: 0;">
                        <h1 class="lh-title">Official Company Letterhead Templates</h1>
                        <p class="lh-subtitle">Review each company's official blank letterhead and invoice/quotation table template, or customize margins and body layout.</p>
                    </div>
                </div>

                <div class="lh-banner-actions">
                    <a href="{{ route('companies.index') }}" class="lh-banner-btn">
                        <i class="fa-solid fa-building"></i>
                        <span>Bidding Companies</span>
                    </a>
                </div>
            </div>

            <!-- 3 Lock PDF Wave KPI Cards -->
            <div class="lh-stats-grid">
                <div class="lh-summary-card">
                    <div class="lh-summary-left">
                        <div class="lh-summary-icon">
                            <i class="fa-solid fa-building"></i>
                        </div>
                        <div>
                            <div class="lh-summary-label">Total Companies</div>
                            <div class="lh-summary-count">{{ str_pad((string) $totalCount, 2, '0', STR_PAD_LEFT) }}</div>
                            <div class="lh-summary-sub">Configured in System</div>
                        </div>
                    </div>
                    <div class="lh-ring-wrap">
                        <svg width="58" height="58" viewBox="0 0 60 60" style="transform: rotate(-90deg);">
                            <circle cx="30" cy="30" r="{{ $ringRadius }}" fill="none" stroke="#dbeafe" stroke-width="5.5" />
                            <circle cx="30" cy="30" r="{{ $ringRadius }}" fill="none" stroke="#1D4ED8" stroke-width="5.5"
                                    stroke-dasharray="{{ $ringCirc }}" stroke-dashoffset="{{ $totalOffset }}" stroke-linecap="round" />
                        </svg>
                        <span class="lh-ring-text">{{ $totalPct }}%</span>
                    </div>
                    <svg class="lh-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--lh-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--lh-w2)" fill-opacity="0.7"/></svg>
                </div>

                <div class="lh-summary-card is-navy">
                    <div class="lh-summary-left">
                        <div class="lh-summary-icon is-navy">
                            <i class="fa-solid fa-image"></i>
                        </div>
                        <div>
                            <div class="lh-summary-label">Custom Letterheads</div>
                            <div class="lh-summary-count">{{ str_pad((string) $customCount, 2, '0', STR_PAD_LEFT) }}</div>
                            <div class="lh-summary-sub">Uploaded Header / Footer</div>
                        </div>
                    </div>
                    <div class="lh-ring-wrap">
                        <svg width="58" height="58" viewBox="0 0 60 60" style="transform: rotate(-90deg);">
                            <circle cx="30" cy="30" r="{{ $ringRadius }}" fill="none" stroke="#e2e8f0" stroke-width="5.5" />
                            <circle cx="30" cy="30" r="{{ $ringRadius }}" fill="none" stroke="#7C3AED" stroke-width="5.5"
                                    stroke-dasharray="{{ $ringCirc }}" stroke-dashoffset="{{ $customOffset }}" stroke-linecap="round" />
                        </svg>
                        <span class="lh-ring-text">{{ $customPct }}%</span>
                    </div>
                    <svg class="lh-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--lh-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--lh-w2)" fill-opacity="0.7"/></svg>
                </div>

                <div class="lh-summary-card is-teal">
                    <div class="lh-summary-left">
                        <div class="lh-summary-icon is-teal">
                            <i class="fa-solid fa-file-invoice"></i>
                        </div>
                        <div>
                            <div class="lh-summary-label">System Default Layout</div>
                            <div class="lh-summary-count">{{ str_pad((string) $defaultCount, 2, '0', STR_PAD_LEFT) }}</div>
                            <div class="lh-summary-sub">Standard Typographic Format</div>
                        </div>
                    </div>
                    <div class="lh-ring-wrap">
                        <svg width="58" height="58" viewBox="0 0 60 60" style="transform: rotate(-90deg);">
                            <circle cx="30" cy="30" r="{{ $ringRadius }}" fill="none" stroke="#d1fae5" stroke-width="5.5" />
                            <circle cx="30" cy="30" r="{{ $ringRadius }}" fill="none" stroke="#16A34A" stroke-width="5.5"
                                    stroke-dasharray="{{ $ringCirc }}" stroke-dashoffset="{{ $defaultOffset }}" stroke-linecap="round" />
                        </svg>
                        <span class="lh-ring-text">{{ $defaultPct }}%</span>
                    </div>
                    <svg class="lh-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--lh-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--lh-w2)" fill-opacity="0.7"/></svg>
                </div>
            </div>

            <!-- Main Company Letterhead Cards (One Company Per Full Row) -->
            <div class="lh-company-list">
                @foreach($companies as $idx => $comp)
                    @php
                        $words = preg_split('/[\s\-\/]+/', trim((string) $comp->company_name), -1, PREG_SPLIT_NO_EMPTY);
                        $initials = '';
                        foreach (array_slice($words, 0, 2) as $w) {
                            $initials .= strtoupper(mb_substr($w, 0, 1));
                        }
                        if ($initials === '') {
                            $initials = 'CO';
                        }
                        $cardAccent = $accentClasses[$idx % count($accentClasses)];
                        $avatarBg = $avatarPalette[$idx % count($avatarPalette)];

                        $compResolution = $companyPreviews[$comp->id] ?? [];
                        $isOriginalTpl = !empty($compResolution['is_original_company_template']);

                        $tplData = [
                            'company' => $comp,
                            'bill' => $sampleSetup['bill'],
                            'resolution' => $compResolution,
                            'documentType' => 'invoice',
                            'items' => $sampleSetup['items'],
                            'grossTotal' => $sampleSetup['grossTotal'],
                            'gstRate' => $sampleSetup['gstRate'],
                            'taxDeduction' => $sampleSetup['taxDeduction'],
                            'vendorName' => $comp->company_name,
                            'vendorAddress' => $comp->address ?: 'Karachi, Pakistan',
                            'vendorPhone' => $comp->contact_number ?: '-',
                            'vendorNtn' => $comp->ntn ?: '-',
                            'vendorStrn' => $comp->gst ?: '-',
                            'vendorSst' => $comp->sst ?: '',
                            'vendorNo' => $comp->vendor_no ?: '-',
                            'customerName' => $sampleSetup['customerName'],
                            'customerAddress' => $sampleSetup['customerAddress'],
                            'customerDept' => $sampleSetup['customerDept'],
                            'vendorNum' => 1,
                        ];
                    @endphp

                    <section class="lh-company-card" data-company-card="{{ $comp->id }}">
                        <!-- Lock PDF Curved-Tab Company Strip -->
                        <div class="lh-lock-strip">
                            <div class="lh-lock-tab-group">
                                <div class="lh-lock-tab">
                                    <span class="lh-lock-tab-ico" style="background-color: {{ $avatarBg }}; color: #FFFFFF;">{{ $initials }}</span>
                                    <span>#{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }} &bull; {{ $comp->company_name }}</span>
                                </div>
                                <svg class="lh-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                    <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
                                </svg>
                            </div>

                            <div class="lh-strip-right">
                                @if($comp->is_default)
                                    <span class="lh-default-badge">
                                        <i class="fa-solid fa-star" style="font-size:10px;"></i> Primary Default
                                    </span>
                                @endif
                                <a href="{{ route('companies.letterhead', $comp) }}" class="lh-btn-primary">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                    <span>Customize Letterhead &amp; Body</span>
                                </a>
                            </div>
                        </div>

                        <!-- Two Side-by-Side A4 Template Previews -->
                        <div class="lh-previews-grid">

                            <!-- Preview 1: Blank Company Letterhead -->
                            <div class="lh-preview-col">
                                <div class="lh-preview-bar">
                                    <span class="lh-preview-label">
                                        <svg width="15" height="15" style="color: #1f62d6;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <span>Blank Company Letterhead</span>
                                    </span>
                                    <span class="lh-preview-tag">Official Header &amp; Footer</span>
                                </div>

                                <div class="lh-preview-viewport">
                                    <div class="lh-a4-stage" data-a4-stage>
                                        @if($isOriginalTpl)
                                            @include('bills.partials.company_original_templates', array_merge($tplData, ['blankPreview' => true]))
                                        @else
                                            <div style="width: 794px; min-height: 1123px; display: flex; flex-direction: column; justify-content: space-between; background: #ffffff; {{ ($comp->letterhead_type === 'full_page' && $comp->full_letterhead_image_url) ? 'background-image: url(' . $comp->full_letterhead_image_url . '); background-size: 100% 100%;' : '' }}">
                                                <div>
                                                    @if($comp->letterhead_type !== 'full_page' && $comp->header_image_url)
                                                        <img src="{{ $comp->header_image_url }}" alt="{{ $comp->company_name }} Header" style="width: 100%; height: auto; display: block;">
                                                    @elseif($comp->letterhead_type !== 'full_page')
                                                        <div style="padding: 32px 44px 18px; border-bottom: 3px double #0e2443; display: flex; justify-content: space-between; align-items: flex-start;">
                                                            <div>
                                                                <div style="font-size: 24px; font-weight: 900; color: #0e2443; text-transform: uppercase;">{{ $comp->company_name }}</div>
                                                                <div style="font-size: 11.5px; color: #475569; margin-top: 4px;">
                                                                    {{ $comp->address ?: 'Karachi, Pakistan' }}
                                                                    @if($comp->contact_number) &nbsp;|&nbsp; Tel: {{ $comp->contact_number }} @endif
                                                                </div>
                                                            </div>
                                                            <div style="text-align: right; font-size: 11px; color: #334155;">
                                                                @if($comp->ntn) <div><strong>NTN:</strong> {{ $comp->ntn }}</div> @endif
                                                                @if($comp->gst) <div><strong>STRN:</strong> {{ $comp->gst }}</div> @endif
                                                                @if($comp->vendor_no) <div><strong>Vendor #:</strong> {{ $comp->vendor_no }}</div> @endif
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div style="flex: 1;"></div>
                                                <div>
                                                    @if($comp->letterhead_type !== 'full_page' && $comp->footer_image_url)
                                                        <img src="{{ $comp->footer_image_url }}" alt="{{ $comp->company_name }} Footer" style="width: 100%; height: auto; display: block;">
                                                    @elseif($comp->letterhead_type !== 'full_page')
                                                        <div style="padding: 12px 44px; background: #0e2443; color: #ffffff; text-align: center; font-size: 11px; font-weight: 600;">
                                                            {{ $comp->company_name }} &nbsp;&bull;&nbsp; {{ $comp->address ?: 'Karachi, Pakistan' }}
                                                            @if($comp->email) &nbsp;&bull;&nbsp; {{ $comp->email }} @endif
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Preview 2: Company Template With Table -->
                            <div class="lh-preview-col">
                                <div class="lh-preview-bar">
                                    <span class="lh-preview-label">
                                        <svg width="15" height="15" style="color: #1f62d6;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                        <span>Company Template With Table</span>
                                    </span>
                                    <span class="lh-preview-tag">Invoice / Quotation Body</span>
                                </div>

                                <div class="lh-preview-viewport">
                                    <div class="lh-a4-stage" data-a4-stage>
                                        @if($isOriginalTpl)
                                            @include('bills.partials.company_original_templates', array_merge($tplData, ['blankPreview' => false]))
                                        @else
                                            <div style="width: 794px; min-height: 1123px; display: flex; flex-direction: column; justify-content: space-between; background: #ffffff; {{ ($comp->letterhead_type === 'full_page' && $comp->full_letterhead_image_url) ? 'background-image: url(' . $comp->full_letterhead_image_url . '); background-size: 100% 100%;' : '' }}">
                                                <div>
                                                    @if($comp->letterhead_type !== 'full_page' && $comp->header_image_url)
                                                        <img src="{{ $comp->header_image_url }}" alt="{{ $comp->company_name }} Header" style="width: 100%; height: auto; display: block;">
                                                    @elseif($comp->letterhead_type !== 'full_page')
                                                        <div style="padding: 32px 44px 18px; border-bottom: 3px double #0e2443; display: flex; justify-content: space-between; align-items: flex-start;">
                                                            <div>
                                                                <div style="font-size: 24px; font-weight: 900; color: #0e2443; text-transform: uppercase;">{{ $comp->company_name }}</div>
                                                                <div style="font-size: 11.5px; color: #475569; margin-top: 4px;">{{ $comp->address ?: 'Karachi, Pakistan' }}</div>
                                                            </div>
                                                            <div style="text-align: right;">
                                                                <div style="font-size: 19px; font-weight: 900; color: #1f62d6;">INVOICE</div>
                                                                <div style="font-size: 11px; color: #475569;">Ref: {{ $sampleSetup['bill']->bill_number }}</div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div style="flex: 1; padding: 28px 44px;">
                                                    <div style="display: flex; justify-content: space-between; margin-bottom: 18px; font-size: 12px;">
                                                        <div>
                                                            <div style="font-size: 10px; font-weight: 700; color: #64748b; text-transform: uppercase;">Addressed To:</div>
                                                            <div style="font-weight: 800; color: #0e2443;">{{ $sampleSetup['customerName'] }}</div>
                                                            <div style="color: #475569;">{{ $sampleSetup['customerAddress'] }}</div>
                                                        </div>
                                                        <div style="text-align: right; color: #334155;">
                                                            <div><strong>Date:</strong> {{ now()->format('d/m/Y') }}</div>
                                                            @if($comp->ntn) <div><strong>NTN:</strong> {{ $comp->ntn }}</div> @endif
                                                        </div>
                                                    </div>
                                                    <table style="width: 100%; border-collapse: collapse; font-size: 12px; margin-bottom: 18px;">
                                                        <thead>
                                                            <tr style="background: #0e2443; color: #ffffff;">
                                                                <th style="padding: 8px 10px; text-align: center; width: 46px;">S#</th>
                                                                <th style="padding: 8px 10px; text-align: left;">Particulars / Description</th>
                                                                <th style="padding: 8px 10px; text-align: center; width: 65px;">Unit</th>
                                                                <th style="padding: 8px 10px; text-align: center; width: 60px;">Qty</th>
                                                                <th style="padding: 8px 10px; text-align: right; width: 100px;">Rate</th>
                                                                <th style="padding: 8px 10px; text-align: right; width: 110px;">Amount</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($sampleSetup['items'] as $itemIdx => $sItem)
                                                                <tr style="border-bottom: 1px solid #e2e8f0;">
                                                                    <td style="padding: 8px 10px; text-align: center;">{{ $itemIdx + 1 }}</td>
                                                                    <td style="padding: 8px 10px;">{{ $sItem['name'] }}</td>
                                                                    <td style="padding: 8px 10px; text-align: center;">{{ $sItem['unit'] }}</td>
                                                                    <td style="padding: 8px 10px; text-align: center;">{{ number_format($sItem['qty']) }}</td>
                                                                    <td style="padding: 8px 10px; text-align: right;">{{ number_format($sItem['unit_price'], 2) }}</td>
                                                                    <td style="padding: 8px 10px; text-align: right; font-weight: 700;">{{ number_format($sItem['total_price'], 2) }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                    <div style="width: 260px; margin-left: auto; border: 1px solid #cbd5e1; border-radius: 6px; overflow: hidden; font-size: 12px;">
                                                        <div style="display: flex; justify-content: space-between; padding: 6px 10px; border-bottom: 1px solid #e2e8f0;">
                                                            <span>Sub Total</span>
                                                            <strong>PKR {{ number_format($sampleSetup['grossTotal'], 2) }}</strong>
                                                        </div>
                                                        <div style="display: flex; justify-content: space-between; padding: 6px 10px; border-bottom: 1px solid #e2e8f0;">
                                                            <span>GST ({{ $sampleSetup['gstRate'] }}%)</span>
                                                            <span>PKR {{ number_format($sampleSetup['gstAmount'], 2) }}</span>
                                                        </div>
                                                        <div style="display: flex; justify-content: space-between; padding: 8px 10px; background: #0e2443; color: #ffffff; font-weight: 800;">
                                                            <span>Grand Total</span>
                                                            <span>PKR {{ number_format($sampleSetup['grandTotal'], 2) }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    @if($comp->letterhead_type !== 'full_page' && $comp->footer_image_url)
                                                        <img src="{{ $comp->footer_image_url }}" alt="{{ $comp->company_name }} Footer" style="width: 100%; height: auto; display: block;">
                                                    @elseif($comp->letterhead_type !== 'full_page')
                                                        <div style="padding: 12px 44px; background: #0e2443; color: #ffffff; text-align: center; font-size: 11px; font-weight: 600;">
                                                            {{ $comp->company_name }} &nbsp;&bull;&nbsp; {{ $comp->address ?: 'Karachi, Pakistan' }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                        </div>
                    </section>
                @endforeach
            </div>

        </div>
    </div>

    <script>
        (function () {
            function scaleAllA4Stages() {
                document.querySelectorAll('[data-a4-stage]').forEach(function (stage) {
                    var parent = stage.parentElement;
                    if (!parent) return;
                    var w = parent.clientWidth;
                    if (w > 0) {
                        var scale = w / 794;
                        stage.style.transform = 'scale(' + scale + ')';
                    }
                });
            }

            document.addEventListener('DOMContentLoaded', scaleAllA4Stages);
            window.addEventListener('resize', scaleAllA4Stages);
            if (typeof ResizeObserver !== 'undefined') {
                var ro = new ResizeObserver(scaleAllA4Stages);
                document.addEventListener('DOMContentLoaded', function () {
                    document.querySelectorAll('.lh-preview-viewport').forEach(function (vp) {
                        ro.observe(vp);
                    });
                });
            }
            scaleAllA4Stages();
        })();
    </script>
</x-app-layout>
