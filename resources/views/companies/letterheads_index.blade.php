<x-app-layout>
    <style>
        .lh-shell {
            background-color: #ecf2f8;
            min-height: calc(100vh - 64px);
            padding: 24px 28px 48px;
            color: #0e2443;
        }
        .lh-container {
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 22px;
        }
        .lh-header-row {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
        }
        .lh-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 6px;
        }
        .lh-breadcrumb a {
            color: #1f62d6;
            text-decoration: none;
        }
        .lh-breadcrumb a:hover {
            text-decoration: underline;
        }
        .lh-title {
            font-size: 1.65rem;
            font-weight: 800;
            color: #0e2443;
            letter-spacing: -0.02em;
            margin: 0;
            line-height: 1.2;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .lh-subtitle {
            font-size: 0.875rem;
            color: #5b6b82;
            margin: 5px 0 0 0;
        }

        /* 3 Summary Cards (Matched to Department & Cost Centers Design System) */
        .lh-stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }
        @media (max-width: 960px) {
            .lh-stats-grid {
                grid-template-columns: 1fr;
            }
        }
        .lh-summary-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-bottom: 3.5px solid #1f62d6;
            border-radius: 12px;
            padding: 18px 22px;
            min-height: 128px;
            box-shadow: 0 4px 14px rgba(14, 36, 67, 0.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .lh-summary-card.is-navy { border-bottom-color: #0e2443; }
        .lh-summary-card.is-teal { border-bottom-color: #059669; }
        .lh-summary-left {
            display: flex;
            align-items: center;
            gap: 16px;
            min-width: 0;
        }
        .lh-summary-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background-color: #1f62d6;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(31, 98, 214, 0.25);
            flex-shrink: 0;
        }
        .lh-summary-icon.is-navy {
            background-color: #132c52;
            box-shadow: 0 4px 10px rgba(14, 36, 67, 0.22);
        }
        .lh-summary-icon.is-teal {
            background-color: #059669;
            box-shadow: 0 4px 10px rgba(5, 150, 105, 0.22);
        }
        .lh-summary-label {
            font-size: 0.84rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #0e2443;
        }
        .lh-summary-count {
            font-size: 2.05rem;
            font-weight: 800;
            color: #0e2443;
            line-height: 1.05;
            margin: 4px 0 3px;
        }
        .lh-summary-sub {
            font-size: 0.84rem;
            font-weight: 600;
            color: #475569;
        }
        .lh-ring-wrap {
            position: relative;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .lh-ring-text {
            position: absolute;
            font-size: 0.8rem;
            font-weight: 800;
            color: #0e2443;
        }

        /* Full-Width One-Company-Per-Row Letterhead Card */
        .lh-company-list {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        .lh-company-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-left: 4px solid #1f62d6;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(14, 36, 67, 0.06);
            overflow: hidden;
        }
        .lh-company-card.accent-navy { border-left-color: #132c52; }
        .lh-company-card.accent-teal { border-left-color: #0d9488; }
        .lh-company-card.accent-indigo { border-left-color: #4f46e5; }

        .lh-card-head {
            background: #f8fafd;
            border-bottom: 1px solid #e2e8f0;
            padding: 16px 22px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .lh-card-identity {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }
        .lh-company-index {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 3px 9px;
            border-radius: 9999px;
            background: #e8f1ff;
            color: #1f62d6;
            font-size: 0.74rem;
            font-weight: 800;
            flex-shrink: 0;
        }
        .lh-company-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            color: #ffffff;
            font-size: 0.86rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .lh-company-name {
            font-size: 1.12rem;
            font-weight: 800;
            color: #0e2443;
            margin: 0;
            line-height: 1.25;
        }
        .lh-default-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 9999px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-size: 0.72rem;
            font-weight: 800;
        }
        .lh-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 38px;
            padding: 0 16px;
            background-color: #1f62d6;
            border: 1px solid #1a54bd;
            border-radius: 8px;
            color: #ffffff;
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 2px 6px rgba(31, 98, 214, 0.24);
            transition: background-color 0.15s ease;
            white-space: nowrap;
        }
        .lh-btn-primary:hover {
            background-color: #1851b5;
        }

        /* Side-by-Side Dual Template Previews */
        .lh-previews-grid {
            padding: 20px 22px 24px;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
            background: #ffffff;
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

            <!-- Unified Page Header (Buttons Removed Per Specification) -->
            <div class="lh-header-row">
                <div>
                    <div class="lh-breadcrumb">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                        <span>/</span>
                        <span>Master Data Management</span>
                        <span>/</span>
                        <span style="color: #0e2443;">Official Letterheads</span>
                    </div>
                    <h1 class="lh-title">
                        <svg width="26" height="26" style="color: #1f62d6;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Official Company Letterhead Templates</span>
                    </h1>
                    <p class="lh-subtitle">
                        Review each company's official blank letterhead and invoice/quotation table template, or customize margins and body layout.
                    </p>
                </div>
            </div>

            <!-- 3 Summary Cards (Matched to Department & Cost Centers Card Design) -->
            <div class="lh-stats-grid">
                <div class="lh-summary-card">
                    <div class="lh-summary-left">
                        <div class="lh-summary-icon">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <div>
                            <div class="lh-summary-label">Total Companies</div>
                            <div class="lh-summary-count">{{ str_pad((string) $totalCount, 2, '0', STR_PAD_LEFT) }}</div>
                            <div class="lh-summary-sub">Configured in System</div>
                        </div>
                    </div>
                    <div class="lh-ring-wrap">
                        <svg width="60" height="60" viewBox="0 0 60 60" style="transform: rotate(-90deg);">
                            <circle cx="30" cy="30" r="{{ $ringRadius }}" fill="none" stroke="#dbeafe" stroke-width="5.5" />
                            <circle cx="30" cy="30" r="{{ $ringRadius }}" fill="none" stroke="#1f62d6" stroke-width="5.5"
                                    stroke-dasharray="{{ $ringCirc }}" stroke-dashoffset="{{ $totalOffset }}" stroke-linecap="round" />
                        </svg>
                        <span class="lh-ring-text">{{ $totalPct }}%</span>
                    </div>
                </div>

                <div class="lh-summary-card is-navy">
                    <div class="lh-summary-left">
                        <div class="lh-summary-icon is-navy">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <div class="lh-summary-label">Custom Letterheads</div>
                            <div class="lh-summary-count">{{ str_pad((string) $customCount, 2, '0', STR_PAD_LEFT) }}</div>
                            <div class="lh-summary-sub">Uploaded Header / Footer</div>
                        </div>
                    </div>
                    <div class="lh-ring-wrap">
                        <svg width="60" height="60" viewBox="0 0 60 60" style="transform: rotate(-90deg);">
                            <circle cx="30" cy="30" r="{{ $ringRadius }}" fill="none" stroke="#e2e8f0" stroke-width="5.5" />
                            <circle cx="30" cy="30" r="{{ $ringRadius }}" fill="none" stroke="#0e2443" stroke-width="5.5"
                                    stroke-dasharray="{{ $ringCirc }}" stroke-dashoffset="{{ $customOffset }}" stroke-linecap="round" />
                        </svg>
                        <span class="lh-ring-text">{{ $customPct }}%</span>
                    </div>
                </div>

                <div class="lh-summary-card is-teal">
                    <div class="lh-summary-left">
                        <div class="lh-summary-icon is-teal">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <div class="lh-summary-label">System Default Layout</div>
                            <div class="lh-summary-count">{{ str_pad((string) $defaultCount, 2, '0', STR_PAD_LEFT) }}</div>
                            <div class="lh-summary-sub">Standard Typographic Format</div>
                        </div>
                    </div>
                    <div class="lh-ring-wrap">
                        <svg width="60" height="60" viewBox="0 0 60 60" style="transform: rotate(-90deg);">
                            <circle cx="30" cy="30" r="{{ $ringRadius }}" fill="none" stroke="#d1fae5" stroke-width="5.5" />
                            <circle cx="30" cy="30" r="{{ $ringRadius }}" fill="none" stroke="#059669" stroke-width="5.5"
                                    stroke-dasharray="{{ $ringCirc }}" stroke-dashoffset="{{ $defaultOffset }}" stroke-linecap="round" />
                        </svg>
                        <span class="lh-ring-text">{{ $defaultPct }}%</span>
                    </div>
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

                    <section class="lh-company-card {{ $cardAccent }}" data-company-card="{{ $comp->id }}">
                        <!-- Simplified Company Card Header -->
                        <div class="lh-card-head">
                            <div class="lh-card-identity">
                                <span class="lh-company-index">#{{ $idx + 1 }}</span>
                                <div class="lh-company-avatar" style="background-color: {{ $avatarBg }};">{{ $initials }}</div>
                                <h2 class="lh-company-name">{{ $comp->company_name }}</h2>
                                @if($comp->is_default)
                                    <span class="lh-default-badge">Primary Default</span>
                                @endif
                            </div>

                            <a href="{{ route('companies.letterhead', $comp) }}" class="lh-btn-primary">
                                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                <span>Customize Letterhead &amp; Body &rarr;</span>
                            </a>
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
                                                    @if($comp->letterhead_type === 'header_footer' && $comp->header_image_url)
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
                                                    @if($comp->letterhead_type === 'header_footer' && $comp->footer_image_url)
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
                                                    @if($comp->letterhead_type === 'header_footer' && $comp->header_image_url)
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
                                                    @if($comp->letterhead_type === 'header_footer' && $comp->footer_image_url)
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
