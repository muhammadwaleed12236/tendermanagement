<x-app-layout>
    <style>
        /* =========================================================================
           LOCKED GLOBAL MASTER DESIGN SYSTEM + READY-TO-PRINT QUEUE
           Font Family: Inter (Strict No-Italic Policy)
           ========================================================================= */
        .rtp-page {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-style: normal;
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 52%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 16px 16px 34px;
            color: #0b2863;
            overflow-x: clip;
            box-sizing: border-box;
        }

        .rtp-page *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands),
        .rtp-page *::before,
        .rtp-page *::after {
            box-sizing: border-box;
            font-style: normal !important;
        }

        .rtp-page i[class*="fa-"] {
            box-sizing: border-box;
            line-height: 1;
        }

        .rtp-shell {
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .rtp-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 700;
            color: #1E40AF;
        }

        .rtp-breadcrumb a {
            color: #1565C0;
            text-decoration: none;
        }
        .rtp-breadcrumb a:hover { text-decoration: underline; }

        /* Lock PDF Master Header Banner */
        .rtp-master-banner {
            width: 100%;
            min-height: 84px;
            padding: 14px 22px;
            border-radius: 14px;
            border: 2px solid #ffffff;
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

        .rtp-banner-waves {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }

        .rtp-header-left {
            display: flex;
            align-items: center;
            gap: 14px;
            position: relative;
            z-index: 3;
        }

        .rtp-header-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: #FFFFFF;
            border: 1.5px solid #DBEAFE;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #0052B4;
            font-size: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.14);
        }

        .rtp-banner-divider {
            width: 2px;
            height: 38px;
            background: rgba(255, 255, 255, 0.55);
            flex-shrink: 0;
        }

        .rtp-title {
            font-size: 21px;
            font-weight: 800;
            color: #FFFFFF;
            margin: 0;
            line-height: 1.2;
        }

        .rtp-subtitle {
            font-size: 12px;
            font-weight: 500;
            color: #DCEEFF;
            margin: 2px 0 0;
        }

        .rtp-bulk-btn {
            position: relative;
            z-index: 3;
            background: #FFFFFF;
            color: #0B2863;
            border: 1.5px solid rgba(255, 255, 255, 0.95);
            border-radius: 10px;
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(0, 35, 85, 0.20);
            transition: all 0.15s ease;
        }

        .rtp-bulk-btn:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }

        .rtp-bulk-btn:not(:disabled):hover {
            background: #EFF6FF;
            transform: translateY(-1px);
        }

        /* Scrollable Company Tabs Strip */
        .rtp-tabs-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #FFFFFF;
            border: 1.5px solid #B6D4F6;
            border-radius: 14px;
            padding: 8px 10px;
            box-shadow: 0 2px 8px rgba(15, 41, 74, 0.05);
        }

        .rtp-scroll-arrow {
            width: 32px;
            height: 36px;
            border-radius: 9px;
            border: 1.5px solid #C5DDF7;
            background: #F8FBFF;
            color: #0B2863;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
        }

        .rtp-tabs-track {
            display: flex;
            align-items: center;
            gap: 8px;
            overflow-x: auto;
            scrollbar-width: none;
            flex: 1;
        }
        .rtp-tabs-track::-webkit-scrollbar { display: none; }

        .rtp-tab-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 13px;
            border-radius: 10px;
            border: 1.5px solid #CBD5E1;
            background: #F8FAFC;
            color: #0F172A;
            font-size: 12.5px;
            font-weight: 700;
            white-space: nowrap;
            cursor: pointer;
            transition: all 0.14s ease;
        }

        .rtp-tab-pill.active {
            background: #FFFFFF;
            border-color: #1565C0;
            color: #0B2863;
            box-shadow: 0 2px 8px rgba(21, 101, 192, 0.15);
        }

        .rtp-tab-badge {
            padding: 2px 9px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 800;
            background: #16A34A;
            color: #FFFFFF;
        }

        .rtp-tab-pill.active .rtp-tab-badge {
            background: #0866D9;
        }

        /* 2-Column Company Cards (Lock PDF Curved Header Style) */
        .rtp-cards-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
        }

        @media (min-width: 1024px) {
            .rtp-cards-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        .rtp-company-card {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.10);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .rtp-section-bar {
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            min-height: 42px;
        }

        .rtp-tab-left {
            display: flex;
            align-items: stretch;
        }

        .rtp-curved-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 800;
            white-space: nowrap;
        }

        .rtp-curved-tab-cap {
            width: 24px;
            height: 42px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }

        .rtp-card-body {
            padding: 15px;
            display: flex;
            gap: 16px;
            flex: 1;
        }

        @media (max-width: 639px) {
            .rtp-card-body { flex-direction: column; }
        }

        .rtp-thumb-col {
            width: 140px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .rtp-thumb-box {
            border: 1.5px solid #B6D4F6;
            border-radius: 10px;
            background: #FFFFFF;
            padding: 0;
            text-align: left;
            box-shadow: 0 3px 10px rgba(15, 41, 74, 0.08);
            overflow: hidden;
            aspect-ratio: 210 / 268;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
        }

        .rtp-thumb-box.is-clickable {
            cursor: pointer;
        }

        .rtp-thumb-box.is-clickable:hover {
            transform: translateY(-2px);
            border-color: #0866D9;
            box-shadow: 0 6px 16px rgba(8, 102, 217, 0.16);
        }

        .rtp-mini-hdr img,
        .rtp-mini-ftr img {
            width: 100%;
            height: auto;
            display: block;
            object-fit: contain;
        }

        .rtp-mini-body {
            flex: 1;
            padding: 5px 7px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: #FFFFFF;
            min-height: 0;
        }

        .rtp-mini-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
            font-size: 6px;
            color: #334155;
        }

        .rtp-mini-table th {
            background: #E3F2FD;
            color: #0B2863;
            font-weight: 800;
            padding: 2px 3px;
            border: 0.5px solid #BFDBFE;
            text-align: center;
        }

        .rtp-mini-table td {
            padding: 2px 3px;
            border: 0.5px solid #E2E8F0;
        }

        .rtp-bills-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
            max-height: 212px;
            overflow-y: auto;
            padding-right: 4px;
        }

        .rtp-print-now-btn {
            background: linear-gradient(180deg, #1E7BE5 0%, #0866D9 100%);
            color: #FFFFFF !important;
            border: 1px solid #0052B4;
            border-radius: 7px;
            padding: 5px 10px;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(8, 102, 217, 0.24);
            transition: filter 0.14s ease, transform 0.12s ease;
            white-space: nowrap;
        }

        .rtp-print-now-btn:hover {
            filter: brightness(0.94);
            transform: translateY(-0.5px);
        }

        .rtp-bill-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 6px 8px;
            border-radius: 8px;
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            transition: background-color 0.12s ease;
        }

        .rtp-bill-row:hover {
            background: #F5F9FF;
            border-color: #DBEAFE;
        }

        .rtp-card-footer {
            padding: 9px 14px;
            background: #F8FBFF;
            border-top: 1.5px solid #E3F2FD;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 11.5px;
            font-weight: 700;
            color: #334155;
        }
    </style>

    <div class="rtp-page">
        <div class="rtp-shell">
            @if (session('error'))
                <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs font-bold text-red-800 shadow-sm flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-red-600"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Breadcrumb (Clickable Spec Rule) -->
            <div class="rtp-breadcrumb">
                <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house mr-1"></i>Dashboard</a>
                <span class="text-slate-400">/</span>
                <a href="{{ route('bills.daily-report') }}">Billing</a>
                <span class="text-slate-400">/</span>
                <span class="text-[#0B2863]">Ready-to-Print Invoice Center</span>
            </div>

            <!-- Lock PDF Master Header Banner -->
            <div class="rtp-master-banner">
                <svg class="rtp-banner-waves" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5" fill-opacity="0.60" />
                    <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6" fill-opacity="0.45" />
                </svg>

                <div class="rtp-header-left">
                    <div class="rtp-header-icon" aria-hidden="true">
                        <x-master-icon type="ready_print" />
                    </div>
                    <div class="rtp-banner-divider"></div>
                    <div>
                        <h1 class="rtp-title">Ready-to-Print Invoice &amp; Bill Queue</h1>
                        <p class="rtp-subtitle">Select a company filter or click any ready bill head description to preview and print directly.</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 relative z-10">
                    <button type="button" onclick="toggleSelectAllReady()" class="px-3 py-2 rounded-lg bg-white/15 border border-white/40 text-white text-xs font-bold hover:bg-white/25 cursor-pointer">
                        <i class="fa-solid fa-square-check mr-1"></i> Select All Ready ({{ $totalPrintReadyCount }})
                    </button>
                    <button type="button" id="bulk_print_btn" onclick="openBulkConfirmModal()" disabled class="rtp-bulk-btn">
                        <i class="fa-solid fa-print text-blue-700"></i>
                        <span>Print All Selected (<span id="selected_count_label">0</span> Bills)</span>
                    </button>
                </div>
            </div>

            <!-- Scrollable Horizontal Company Filter Tabs -->
            <div class="rtp-tabs-wrap">
                <button type="button" onclick="scrollCompanyTabs(-220)" class="rtp-scroll-arrow" title="Scroll Left">
                    <i class="fa-solid fa-chevron-left text-xs"></i>
                </button>
                <div id="rtp_tabs_track" class="rtp-tabs-track">
                    <button type="button" onclick="filterCompanyCards('all', this)"
                            class="rtp-tab-pill {{ $selectedCompanyId === 'all' ? 'active' : '' }}">
                        <span>All Companies</span>
                        <span class="rtp-tab-badge">{{ $totalPrintReadyCount }} Print Ready</span>
                    </button>
                    @foreach($companyCards as $card)
                        @php $co = $card['company']; @endphp
                        <button type="button" onclick="filterCompanyCards('{{ $co->id }}', this)"
                                class="rtp-tab-pill {{ (string) $selectedCompanyId === (string) $co->id ? 'active' : '' }}">
                            <span>{{ $co->company_name }}</span>
                            <span class="rtp-tab-badge">{{ $card['ready_count'] }} Print Ready</span>
                        </button>
                    @endforeach
                </div>
                <button type="button" onclick="scrollCompanyTabs(220)" class="rtp-scroll-arrow" title="Scroll Right">
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </button>
            </div>

            <!-- 2-Column Company Cards Grid -->
            <div class="rtp-cards-grid" id="rtp_cards_grid">
                @forelse($companyCards as $card)
                    @php
                        $co = $card['company'];
                        $readyFirst = $card['bills']->first(fn ($b) => !in_array(strtolower((string) $b->status), ['printed', 'paid'], true));
                        $previewTarget = $readyFirst ?: $card['bills']->first();
                        $hasReadyBills = ($card['ready_count'] ?? 0) > 0;
                        $hasPrintedBills = ($card['printed_count'] ?? 0) > 0;
                        $templateResolver = app(\App\Services\CompanyTemplateResolver::class);
                        $coKey = $templateResolver->resolveCompanyKey($co);
                        $officialLh = $coKey ? (\App\Services\CompanyTemplateResolver::OFFICIAL_LETTERHEADS[$coKey] ?? null) : null;
                        $officialStamp = $coKey ? (\App\Services\CompanyTemplateResolver::OFFICIAL_STAMPS[$coKey] ?? null) : null;
                        $miniHeaderUrl = !empty($officialLh['header_image']) ? asset($officialLh['header_image']) : $co->header_image_url;
                        $miniFooterUrl = !empty($officialLh['footer_image']) ? asset($officialLh['footer_image']) : $co->footer_image_url;
                        $miniStampUrl = !empty($officialStamp['image']) ? asset($officialStamp['image']) : null;
                        $previewAmt = $previewTarget ? (float) ($previewTarget->net_amount ?: $previewTarget->gross_amount) : 0;
                    @endphp
                    <div class="rtp-company-card"
                         data-company-card="{{ $co->id }}"
                         data-has-ready="{{ $hasReadyBills ? '1' : '0' }}"
                         data-view-mode="{{ $hasReadyBills ? 'ready' : 'printed' }}">
                        <!-- Curved Header Bar -->
                        <div class="rtp-section-bar">
                            <div class="rtp-tab-left">
                                <div class="rtp-curved-tab">
                                    <i class="fa-solid fa-building"></i>
                                    <span>{{ $co->company_name }}</span>
                                    @if($co->is_default)
                                        <span class="ml-1 px-2 py-0.5 rounded-full bg-white text-[#0B2863] text-[10px] font-extrabold uppercase">PRIMARY</span>
                                    @endif
                                </div>
                                <svg class="rtp-curved-tab-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                    <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                                </svg>
                            </div>
                            <div class="px-3 flex items-center text-[11px] font-extrabold text-blue-800">
                                {{ $card['total_count'] }} {{ Str::plural('Bill', $card['total_count']) }}
                            </div>
                        </div>

                        <div class="rtp-card-body">
                            <!-- Left Live Miniature Document Preview & Ready Preview Button -->
                            <div class="rtp-thumb-col">
                                <div class="rtp-thumb-box {{ $previewTarget ? 'is-clickable' : '' }}"
                                     @if($previewTarget) onclick="openPreviewWithCardMode('{{ route('bills.invoice-design', $previewTarget) }}', {{ $co->id }})" title="Click to open live Print Studio preview" @endif>
                                    @if($miniHeaderUrl)
                                        <div class="rtp-mini-hdr">
                                            <img src="{{ $miniHeaderUrl }}" alt="{{ $co->company_name }} Header">
                                        </div>
                                    @elseif($coKey === 'al_mehran_enterprises')
                                        <div style="padding:5px 6px 4px;border-bottom:2px solid #3b0d0c;display:flex;align-items:center;justify-content:space-between;background:#fff;">
                                            <div style="font-size:6.5px;font-weight:900;color:#111827;line-height:1.1;">AL-MEHRAN<br><span style="font-size:4.5px;color:#3b0d0c;letter-spacing:0.6px;">ENTERPRISES</span></div>
                                            <div style="font-size:4.2px;font-weight:700;color:#475569;text-align:right;">Govt. Contractor</div>
                                        </div>
                                    @elseif($coKey === 'noble_traders')
                                        <div style="padding:5px 6px 4px;border-bottom:1.5px solid #1e3a8a;display:flex;align-items:baseline;justify-content:space-between;background:#fff;">
                                            <div style="font-size:7px;font-weight:900;color:#0f2454;">NOBLE <span style="font-weight:700;color:#111827;">Traders</span></div>
                                            <div style="font-size:4px;font-weight:700;color:#475569;">Order Suppliers</div>
                                        </div>
                                    @else
                                        <div style="padding:5px 6px 4px;border-bottom:2px solid #0866D9;background:#F8FBFF;">
                                            <div style="font-size:6.5px;font-weight:900;color:#0B2863;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $co->company_name }}</div>
                                        </div>
                                    @endif

                                    <div class="rtp-mini-body">
                                        <div>
                                            @php
                                                $miniDocBadge = match($coKey) {
                                                    'al_mehran_gasoline' => 'FUEL / POL BILL',
                                                    'noble_traders', 'comzon' => 'INVOICE',
                                                    default => 'BILL / CASH MEMO',
                                                };
                                                $miniTaxText = '';
                                                if ($previewTarget) {
                                                    $mtInfo = app(\App\Services\CompanyTemplateResolver::class)->resolveTaxConfiguration($previewTarget);
                                                    $miniTaxText = $coKey === 'al_mehran_gasoline' ? '0% Exempt' : ($mtInfo['short_label'] ?? '0%');
                                                }
                                            @endphp
                                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:3px;gap:3px;">
                                                <span style="font-size:5.5px;font-weight:900;color:#0866D9;letter-spacing:0.03em;border:{{ $coKey === 'al_madina' ? '1px solid #0866D9;border-radius:999px;padding:1px 4px;' : 'none' }}">{{ $miniDocBadge }}</span>
                                                <span style="font-size:5.5px;font-weight:800;color:#0F172A;">{{ $previewTarget ? '#' . $previewTarget->bill_number : '#—' }} @if($miniTaxText) &bull; {{ $miniTaxText }} @endif</span>
                                            </div>
                                            <div style="font-size:5px;font-weight:600;color:#475569;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                                {{ ($previewTarget?->department?->name ?: $previewTarget?->department_name) ? Str::limit($previewTarget?->department?->name ?: $previewTarget?->department_name, 26) : 'Department Billing Invoice' }}
                                            </div>

                                            <table class="rtp-mini-table">
                                                <thead>
                                                    <tr>
                                                        <th style="width:18%;">Sr</th>
                                                        <th style="text-align:left;">Particulars</th>
                                                        <th style="width:30%;">Amt</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if($previewTarget && $previewTarget->items->count() > 0)
                                                        @foreach($previewTarget->items->take(3) as $mi => $mItem)
                                                            <tr>
                                                                <td style="text-align:center;">0{{ $mi + 1 }}</td>
                                                                <td style="max-width:52px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $mItem->item_name }}</td>
                                                                <td style="text-align:right;font-weight:700;">{{ number_format((float) $mItem->quantity * (float) $mItem->unit_price, 0) }}</td>
                                                            </tr>
                                                        @endforeach
                                                    @else
                                                        <tr>
                                                            <td style="text-align:center;">01</td>
                                                            <td>Supply / Services</td>
                                                            <td style="text-align:right;font-weight:700;">{{ $previewAmt > 0 ? number_format((float) round($previewAmt, 0, PHP_ROUND_HALF_UP), 0) : '0' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="text-align:center;">02</td>
                                                            <td style="color:#94A3B8;">Line Item...</td>
                                                            <td style="text-align:right;color:#94A3B8;">&mdash;</td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>

                                        <div style="margin-top:4px;padding-top:3px;border-top:1px solid #CBD5E1;display:flex;align-items:flex-end;justify-content:space-between;gap:4px;">
                                            <div style="font-size:5.5px;font-weight:800;color:#0B2863;">
                                                Total: {{ $previewTarget ? number_format($previewAmt, 0) : '0' }}
                                            </div>
                                            @if($miniStampUrl)
                                                <img src="{{ $miniStampUrl }}" alt="Stamp" style="height:16px;width:auto;opacity:0.85;object-fit:contain;">
                                            @else
                                                <span style="font-size:4.8px;font-weight:700;color:#64748B;border-top:0.5px solid #94A3B8;padding-top:1px;">Signatory</span>
                                            @endif
                                        </div>
                                    </div>

                                    @if($miniFooterUrl)
                                        <div class="rtp-mini-ftr">
                                            <img src="{{ $miniFooterUrl }}" alt="{{ $co->company_name }} Footer">
                                        </div>
                                    @else
                                        <div style="height:4px;background:linear-gradient(90deg,#0052B4 0%,#0866D9 100%);"></div>
                                    @endif
                                </div>
                                @if($readyFirst)
                                    <a href="javascript:void(0)"
                                       onclick="openPreviewWithCardMode('{{ route('bills.invoice-design', $readyFirst) }}', {{ $co->id }})"
                                       class="w-full py-1.5 px-2 rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 text-[#0B2863] text-[11px] font-bold text-center no-underline inline-flex items-center justify-center gap-1.5">
                                        <i class="fa-solid fa-eye text-blue-700"></i>
                                        <span>Ready Preview</span>
                                    </a>
                                @else
                                    <span class="w-full py-1.5 px-2 rounded-lg border border-slate-200 bg-slate-50 text-slate-400 text-[11px] font-bold text-center inline-flex items-center justify-center gap-1">
                                        <i class="fa-solid fa-eye-slash"></i>
                                        <span>None Ready</span>
                                    </span>
                                @endif
                            </div>

                            <!-- Right Bills List -->
                            <div class="flex-1 min-w-0 flex flex-col gap-1.5">
                                <div class="text-[11.5px] font-bold text-slate-600 pb-1 border-b border-slate-100 flex flex-wrap items-center gap-x-2">
                                    <span>Vendor #: <strong class="text-slate-900">{{ $co->vendor_no ?: ($co->vendor_ag_sindh ?: '—') }}</strong></span>
                                    <span class="text-slate-300">|</span>
                                    <span>NTN: <strong class="text-slate-900">{{ $co->ntn ?: '—' }}</strong></span>
                                </div>

                                <div class="rtp-bills-list" data-card-list="{{ $co->id }}">
                                    @forelse($card['bills'] as $b)
                                        @php
                                            $bAmt = (float) ($b->net_amount ?: $b->gross_amount);
                                            $isPrinted = in_array(strtolower((string) $b->status), ['printed', 'paid'], true);
                                            $bHead = strtoupper($b->head_description_display ?: ($b->head_of_account ?: 'Procurement'));
                                            $hideInitially = $hasReadyBills && $isPrinted;
                                        @endphp
                                        <div class="rtp-bill-row"
                                             data-bill-row-id="{{ $b->id }}"
                                             data-row-kind="{{ $isPrinted ? 'printed' : 'ready' }}"
                                             @if($hideInitially) style="display:none;" @endif>
                                            <div class="flex items-center gap-2 min-w-0 flex-1">
                                                @if(!$isPrinted)
                                                    <input type="checkbox"
                                                           class="rtp-bill-check w-3.5 h-3.5 accent-blue-600 cursor-pointer shrink-0"
                                                           value="{{ $b->id }}"
                                                           data-bill-no="{{ $b->bill_number }}"
                                                           data-company-name="{{ $co->company_name }}"
                                                           onchange="updateSelectionCount()">
                                                @else
                                                    <span class="w-3.5 h-3.5 inline-flex items-center justify-center text-emerald-600 text-[10px] shrink-0">
                                                        <i class="fa-solid fa-circle-check"></i>
                                                    </span>
                                                @endif

                                                <a href="javascript:void(0)"
                                                   onclick="openPreviewWithCardMode('{{ route('bills.invoice-design', $b) }}', {{ $co->id }})"
                                                   class="text-[11.5px] font-bold text-[#0B2863] hover:text-blue-700 truncate no-underline"
                                                   title="{{ $bHead }} — Bill #{{ $b->bill_number }}">
                                                    {{ Str::limit($bHead, 26) }} &mdash; <span class="font-extrabold text-blue-700">Bill #{{ $b->bill_number }}</span>
                                                </a>
                                            </div>

                                            <div class="flex items-center gap-2 shrink-0">
                                                <span class="text-[11.5px] font-extrabold text-slate-900 tabular-nums">
                                                    PKR {{ number_format($bAmt, 0) }}
                                                </span>

                                                @if(!$isPrinted)
                                                    <button type="button"
                                                            onclick="confirmSinglePrintNow({{ $b->id }}, @js($b->bill_number), '{{ route('bills.invoice-design', $b) }}', {{ $co->id }})"
                                                            class="rtp-print-now-btn">
                                                        <i class="fa-solid fa-print text-[10px]"></i>
                                                        <span>Print Now</span>
                                                    </button>
                                                @else
                                                    <button type="button"
                                                            onclick="openReprintModal({{ $b->id }}, @js($b->bill_number), '{{ route('bills.invoice-design', $b) }}', {{ $co->id }})"
                                                            class="px-2.5 py-1 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-700 text-[10.5px] font-bold inline-flex items-center gap-1 border border-slate-300 cursor-pointer"
                                                            title="Click to Reprint with Reason (Marked DUPLICATE)">
                                                        <span>Printed</span> <i class="fa-solid fa-check text-emerald-600 text-[9px]"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    @empty
                                        <div class="py-4 text-center text-xs font-semibold text-slate-400">
                                            No bills in queue for this company.
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer (Real Database Counts + Inline Ready/Printed Toggle + Print Mode Switch) -->
                        <div class="rtp-card-footer">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-file-lines text-blue-700"></i>
                                @if($hasReadyBills)
                                    <button type="button"
                                            id="card_ready_toggle_{{ $co->id }}"
                                            onclick="setCardBillViewMode({{ $co->id }}, 'ready')"
                                            class="bg-transparent border-0 p-0 text-inherit font-inherit cursor-pointer"
                                            style="font-weight:800;">{{ $card['ready_count'] }} Pending Print</button>
                                @else
                                    <span>{{ $card['ready_count'] }} Pending Print</span>
                                @endif
                                <span class="text-slate-300">&bull;</span>
                                @if($hasReadyBills && $hasPrintedBills)
                                    <button type="button"
                                            id="card_printed_toggle_{{ $co->id }}"
                                            onclick="toggleCardPrintedBills({{ $co->id }})"
                                            class="bg-transparent border-0 p-0 text-emerald-700 font-inherit cursor-pointer hover:underline"
                                            title="Click to view Printed bills in this card">{{ $card['printed_count'] }} Printed</button>
                                @else
                                    <span class="text-emerald-700">{{ $card['printed_count'] }} Printed</span>
                                @endif
                            </div>

                            <div class="flex items-center gap-1.5">
                                <i class="fa-solid fa-print text-slate-500"></i>
                                <span>Print Mode:</span>
                                <select id="card_print_mode_{{ $co->id }}" class="rounded-md border border-blue-200 bg-white px-2 py-0.5 text-[11px] font-extrabold text-[#0B2863] cursor-pointer">
                                    <option value="letterhead" selected>Print Graphics</option>
                                    <option value="body_only">Body Only</option>
                                </select>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="lg:col-span-2 bg-white border-2 border-[#1565C0] rounded-2xl p-10 text-center text-sm font-bold text-slate-500">
                        No bills available in the print queue yet.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Bulk Print Confirmation Modal -->
    <div id="rtp_bulk_modal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs items-center justify-center p-4">
        <div class="bg-white border-2 border-[#1565C0] rounded-2xl max-w-md w-full overflow-hidden shadow-2xl">
            <div style="background:linear-gradient(90deg,#0052B4 0%,#0866D9 100%);color:#FFFFFF;padding:12px 18px;display:flex;align-items:center;justify-content:space-between;">
                <div class="flex items-center gap-2 font-bold text-sm">
                    <i class="fa-solid fa-print"></i>
                    <span>Confirm Bulk Print Queue</span>
                </div>
                <button type="button" onclick="closeBulkConfirmModal()" style="width:28px;height:28px;border-radius:7px;background:rgba(255,255,255,0.22);border:1px solid rgba(255,255,255,0.55);color:#FFFFFF;font-size:16px;font-weight:800;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;">&times;</button>
            </div>
            <div class="p-5 space-y-3 text-xs text-slate-700">
                <p class="font-semibold text-slate-800">You are about to open combined print sheets (one invoice per page):</p>
                <div class="grid grid-cols-2 gap-2.5">
                    <div class="rounded-xl bg-blue-50 border border-blue-200 p-3 text-center">
                        <div class="text-[10px] font-extrabold uppercase text-blue-700">Selected Bills / Pages</div>
                        <div id="bulk_summary_bills" class="text-lg font-black text-[#0B2863]">0</div>
                    </div>
                    <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-3 text-center">
                        <div class="text-[10px] font-extrabold uppercase text-emerald-700">Companies</div>
                        <div id="bulk_summary_companies" class="text-lg font-black text-emerald-800">0</div>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeBulkConfirmModal()" class="px-4 py-2 rounded-lg border border-slate-300 bg-slate-50 font-bold text-slate-700 cursor-pointer">Cancel</button>
                    <button type="button" onclick="launchBulkPrint()" class="px-4 py-2 rounded-lg bg-[#0866D9] text-white font-bold cursor-pointer">Open Bulk Print Sheets</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Reprint Reason Modal -->
    <div id="rtp_reprint_modal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs items-center justify-center p-4">
        <div class="bg-white border-2 border-[#1565C0] rounded-2xl max-w-md w-full overflow-hidden shadow-2xl">
            <div style="background:linear-gradient(90deg,#0052B4 0%,#0866D9 100%);color:#FFFFFF;padding:12px 18px;display:flex;align-items:center;justify-content:space-between;">
                <div class="flex items-center gap-2 font-bold text-sm">
                    <i class="fa-solid fa-copy"></i>
                    <span>Reprint Printed Bill #<span id="reprint_bill_no_lbl"></span></span>
                </div>
                <button type="button" onclick="closeReprintModal()" style="width:28px;height:28px;border-radius:7px;background:rgba(255,255,255,0.22);border:1px solid rgba(255,255,255,0.55);color:#FFFFFF;font-size:16px;font-weight:800;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;">&times;</button>
            </div>
            <div class="p-5 space-y-3 text-xs">
                <p class="font-semibold text-slate-700">This bill is already marked Printed. Please enter a reprint reason. The duplicate copy will display a <strong>DUPLICATE</strong> watermark.</p>
                <input type="text" id="reprint_reason_input" placeholder="e.g. Damaged hardcopy / Departmental audit copy"
                       class="w-full h-9 rounded-lg border border-slate-300 px-3 text-xs font-semibold text-slate-900 focus:outline-none focus:border-blue-600">
                <div id="reprint_err" class="hidden text-red-600 font-bold"></div>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeReprintModal()" class="px-4 py-2 rounded-lg border border-slate-300 bg-slate-50 font-bold text-slate-700 cursor-pointer">Cancel</button>
                    <button type="button" onclick="submitReprintReason()" class="px-4 py-2 rounded-lg bg-[#0866D9] text-white font-bold cursor-pointer">Open Duplicate Preview</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let activeReprintCtx = null;

        function scrollCompanyTabs(px) {
            document.getElementById('rtp_tabs_track')?.scrollBy({ left: px, behavior: 'smooth' });
        }

        function setCardBillViewMode(companyId, mode) {
            const card = document.querySelector('.rtp-company-card[data-company-card="' + companyId + '"]');
            if (!card || card.dataset.hasReady !== '1') return;

            card.dataset.viewMode = mode;
            const list = card.querySelector('[data-card-list="' + companyId + '"]');
            if (list) {
                list.querySelectorAll('.rtp-bill-row[data-row-kind]').forEach(row => {
                    const show = row.dataset.rowKind === mode;
                    row.style.display = show ? 'flex' : 'none';
                });
                list.scrollTop = 0;
            }

            const readyBtn = document.getElementById('card_ready_toggle_' + companyId);
            const printedBtn = document.getElementById('card_printed_toggle_' + companyId);
            if (readyBtn) readyBtn.style.fontWeight = (mode === 'ready') ? '800' : '600';
            if (printedBtn) {
                printedBtn.style.fontWeight = (mode === 'printed') ? '800' : '';
                printedBtn.style.textDecoration = (mode === 'printed') ? 'underline' : '';
            }
        }

        function toggleCardPrintedBills(companyId) {
            const card = document.querySelector('.rtp-company-card[data-company-card="' + companyId + '"]');
            if (!card) return;
            const nextMode = (card.dataset.viewMode === 'printed') ? 'ready' : 'printed';
            setCardBillViewMode(companyId, nextMode);
        }

        function filterCompanyCards(companyId, btnEl) {
            document.querySelectorAll('#rtp_tabs_track .rtp-tab-pill').forEach(p => p.classList.remove('active'));
            btnEl?.classList.add('active');

            document.querySelectorAll('#rtp_cards_grid .rtp-company-card').forEach(card => {
                if (companyId === 'all' || card.dataset.companyCard === String(companyId)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function getSelectedChecks() {
            return Array.from(document.querySelectorAll('.rtp-bill-check:checked'));
        }

        function updateSelectionCount() {
            const selected = getSelectedChecks();
            const countEl = document.getElementById('selected_count_label');
            const btn = document.getElementById('bulk_print_btn');
            if (countEl) countEl.textContent = selected.length;
            if (btn) btn.disabled = selected.length === 0;
        }

        function toggleSelectAllReady() {
            const checks = Array.from(document.querySelectorAll('.rtp-bill-check'));
            if (!checks.length) return;
            const anyUnchecked = checks.some(c => !c.checked);
            checks.forEach(c => { c.checked = anyUnchecked; });
            updateSelectionCount();
        }

        function openPreviewWithCardMode(baseUrl, companyId) {
            const mode = document.getElementById(`card_print_mode_${companyId}`)?.value || 'letterhead';
            const url = new URL(baseUrl, window.location.origin);
            if (mode === 'body_only') url.searchParams.set('print_mode', 'body_only');
            window.location.href = url.toString();
        }

        function confirmSinglePrintNow(billId, billNo, studioUrl, companyId) {
            const mode = document.getElementById(`card_print_mode_${companyId}`)?.value || 'letterhead';
            const url = new URL(studioUrl, window.location.origin);
            if (mode === 'body_only') url.searchParams.set('print_mode', 'body_only');
            url.searchParams.set('auto_print', '1');
            window.location.href = url.toString();
        }

        function openBulkConfirmModal() {
            const selected = getSelectedChecks();
            if (!selected.length) return;
            const companies = new Set(selected.map(c => c.dataset.companyName));
            document.getElementById('bulk_summary_bills').textContent = selected.length;
            document.getElementById('bulk_summary_companies').textContent = companies.size;
            const m = document.getElementById('rtp_bulk_modal');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }

        function closeBulkConfirmModal() {
            const m = document.getElementById('rtp_bulk_modal');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }

        function launchBulkPrint() {
            const ids = getSelectedChecks().map(c => c.value).join(',');
            closeBulkConfirmModal();
            window.location.href = `{{ route('bills.bulk-print') }}?ids=${encodeURIComponent(ids)}`;
        }

        function openReprintModal(billId, billNo, studioUrl, companyId) {
            activeReprintCtx = { billId, billNo, studioUrl, companyId };
            document.getElementById('reprint_bill_no_lbl').textContent = billNo;
            document.getElementById('reprint_reason_input').value = '';
            document.getElementById('reprint_err').classList.add('hidden');
            const m = document.getElementById('rtp_reprint_modal');
            m.classList.remove('hidden');
            m.classList.add('flex');
            document.getElementById('reprint_reason_input').focus();
        }

        function closeReprintModal() {
            const m = document.getElementById('rtp_reprint_modal');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }

        async function submitReprintReason() {
            if (!activeReprintCtx) return;
            const reason = document.getElementById('reprint_reason_input').value.trim();
            const errEl = document.getElementById('reprint_err');
            if (reason.length < 3) {
                errEl.textContent = 'Please enter a valid reprint reason (at least 3 characters).';
                errEl.classList.remove('hidden');
                return;
            }
            try {
                const res = await fetch(`/bills/${activeReprintCtx.billId}/mark-printed`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ reprint_reason: reason })
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Unable to log reprint.');

                const mode = document.getElementById(`card_print_mode_${activeReprintCtx.companyId}`)?.value || 'letterhead';
                const url = new URL(activeReprintCtx.studioUrl, window.location.origin);
                if (mode === 'body_only') url.searchParams.set('print_mode', 'body_only');
                url.searchParams.set('duplicate', '1');
                closeReprintModal();
                window.location.href = url.toString();
            } catch (e) {
                errEl.textContent = e.message;
                errEl.classList.remove('hidden');
            }
        }
    </script>
</x-app-layout>
