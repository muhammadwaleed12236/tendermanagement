<x-app-layout>
    <style>
        /* =========================================================================
           LOCKED GLOBAL MASTER DESIGN SYSTEM + DEPARTMENTS & COST CENTERS
           Font Family: Inter (Strict No-Italic Policy)
           ========================================================================= */
        .dcc-shell {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-style: normal;
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 52%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 18px 36px;
            color: #0b2863;
            overflow-x: clip;
        }
        .dcc-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands),
        .dcc-shell *::before,
        .dcc-shell *::after {
            box-sizing: border-box;
            font-style: normal !important;
        }
        .dcc-container {
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        /* Lock PDF Master Header Banner */
        .dcc-master-banner {
            width: 100%;
            min-height: 86px;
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
        .dcc-banner-waves {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }
        .dcc-banner-secretariat {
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
            .dcc-banner-secretariat { display: block; }
        }
        .dcc-header-left {
            display: flex;
            align-items: center;
            gap: 14px;
            position: relative;
            z-index: 3;
        }
        .dcc-header-icon {
            width: 46px;
            height: 46px;
            border-radius: 11px;
            background: #FFFFFF;
            border: 1.5px solid #DBEAFE;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #0052B4;
            font-size: 20px;
            box-shadow: 0 2px 8px rgba(0, 35, 85, 0.18);
        }
        .dcc-banner-divider {
            width: 2px;
            height: 38px;
            background: rgba(255, 255, 255, 0.55);
            flex-shrink: 0;
        }
        .dcc-title {
            font-size: 21px;
            font-weight: 800;
            color: #FFFFFF;
            margin: 0;
            line-height: 1.2;
        }
        .dcc-subtitle {
            font-size: 12px;
            font-weight: 500;
            color: #DCEEFF;
            margin: 2px 0 0;
        }
        .dcc-header-right {
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
            z-index: 3;
        }
        .dcc-btn-primary-banner {
            background: linear-gradient(180deg, #FF9800 0%, #F57C00 100%);
            border: 1.5px solid rgba(255, 255, 255, 0.85);
            color: #ffffff;
            border-radius: 9px;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            box-shadow: 0 3px 10px rgba(0, 35, 85, 0.22);
        }
        .dcc-btn-white-banner {
            background: #ffffff;
            border: 1.5px solid rgba(255, 255, 255, 0.9);
            color: #0b2863;
            border-radius: 9px;
            padding: 9px 14px;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(0, 35, 85, 0.16);
        }

        /* Lock PDF Controls Row + TOTAL DEPARTMENTS Wave Card */
        .dcc-top-strip {
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
            align-items: stretch;
        }
        @media (min-width: 1024px) {
            .dcc-top-strip { grid-template-columns: 1fr 310px; }
        }
        .dcc-filter-card {
            background: #ffffff;
            border: 2px solid #1565C0;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.10);
            overflow: hidden;
        }
        .dcc-section-bar {
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            min-height: 40px;
        }
        .dcc-curved-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 800;
            white-space: nowrap;
        }
        .dcc-controls-bar {
            padding: 12px 14px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .dcc-search-wrap {
            position: relative;
            flex: 1;
            min-width: 220px;
        }
        .dcc-search-input {
            width: 100%;
            height: 38px;
            padding: 0 12px 0 34px;
            border: 1.5px solid #9DC0EC;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0F172A;
            background: #FFFFFF;
        }
        .dcc-select {
            height: 38px;
            padding: 0 28px 0 10px;
            border: 1.5px solid #9DC0EC;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 700;
            color: #0B2863;
            background: #FFFFFF;
        }
        .dcc-toggle-group {
            display: inline-flex;
            border: 1.5px solid #9DC0EC;
            border-radius: 9px;
            overflow: hidden;
            background: #F8FAFC;
        }
        .dcc-toggle-btn {
            height: 36px;
            width: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            background: transparent;
            color: #475569;
            cursor: pointer;
        }
        .dcc-toggle-btn.is-active {
            background: #0866D9;
            color: #FFFFFF;
        }

        /* Lock PDF Wave KPI Card (TOTAL DEPARTMENTS) */
        .dcc-summary-card {
            position: relative;
            overflow: hidden;
            border-radius: 18px;
            border: 2px solid #173870;
            background: linear-gradient(180deg, #FFFFFF 0%, #EAF0FA 100%);
            padding: 12px 16px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
        }
        .dcc-summary-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 22px;
            pointer-events: none;
            z-index: 1;
        }
        .dcc-summary-icon {
            position: relative;
            z-index: 2;
            width: 44px;
            height: 44px;
            border-radius: 14px;
            background: #173870;
            border-top: 1.5px solid rgba(255, 255, 255, 0.4);
            border-bottom: 4px solid #0b1c3b;
            box-shadow: 0 8px 18px rgba(23, 56, 112, 0.35);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .dcc-summary-card:hover .dcc-summary-icon {
            transform: scale(1.08) rotate(-4deg);
        }

        /* Carousel Cards */
        .dcc-cards-section { position: relative; }
        .dcc-cards-strip {
            display: flex;
            gap: 14px;
            overflow-x: auto;
            scrollbar-width: none;
            padding-bottom: 4px;
        }
        .dcc-cards-strip::-webkit-scrollbar { display: none; }
        .dcc-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
            gap: 14px;
        }
        .dcc-card {
            background: #ffffff;
            border: 2px solid #9DC0EC;
            border-bottom: 4px solid #1565C0;
            border-radius: 16px;
            padding: 14px 16px;
            box-shadow: 0 4px 12px rgba(15, 41, 74, 0.06);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 10px;
        }
        .dcc-card-carousel-item {
            flex: 0 0 calc(25% - 11px);
            min-width: 265px;
        }
        .dcc-border-purple { border-bottom-color: #7C3AED; }
        .dcc-border-navy { border-bottom-color: #0B2863; }
        .dcc-border-violet { border-bottom-color: #0D9488; }
        .dcc-carousel-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #ffffff;
            border: 1.5px solid #9DC0EC;
            color: #0B2863;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.12);
        }
        .dcc-carousel-arrow.left { left: -10px; }
        .dcc-carousel-arrow.right { right: -10px; }

        /* Lock PDF Separated Table (#E3F2FD Rounded Header Pills + Center Align) */
        .dcc-table-card {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 14px;
            padding: 12px;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.10);
            space-y: 12px;
        }
        .tr-table-wrap {
            border: 1.5px solid #5B9BD5;
            border-radius: 14px;
            padding: 5px;
            overflow-x: auto;
            background: #FFFFFF;
        }
        .dcc-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 3px 3px;
            text-align: center;
            min-width: 960px;
        }
        .dcc-table th {
            background: #E3F2FD;
            padding: 9px 8px;
            font-size: 12px;
            font-weight: 700;
            color: #111827;
            border: 1px solid #C5DDF7;
            border-radius: 7px;
            white-space: nowrap;
            text-align: center;
        }
        .dcc-table td {
            background: #FFFFFF;
            padding: 8px 8px;
            font-size: 12.5px;
            font-weight: 500;
            color: #111827;
            border: 1px solid #E3F2FD;
            border-radius: 6px;
            vertical-align: middle;
            text-align: center;
        }
        .dcc-table tbody tr:hover td { background: #F5F9FF; }

        /* Pastel Circular Action Icons */
        .tr-act-btn {
            width: 29px;
            height: 29px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.12s ease;
        }
        .tr-act-btn:hover { transform: scale(1.08); }
        .tr-act-view { background: #DCFCE7; color: #15803D; }
        .tr-act-edit { background: #FEF9C3; color: #B45309; }
        .tr-act-delete { background: #FEE2E2; color: #DC2626; }

        .dcc-table-footer {
            margin-top: 10px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 14px;
            background: #F8FBFF;
            border: 1.5px solid #E3F2FD;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 700;
            color: #0B2863;
        }
        .tr-pg-btn {
            min-width: 32px;
            height: 32px;
            padding: 0 9px;
            border-radius: 8px;
            border: 1px solid #C5DDF7;
            background: #FFFFFF;
            color: #0B2863;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }
        .tr-pg-btn.active { background: #0866D9; border-color: #0052B4; color: #FFFFFF; }
        .tr-pg-btn.disabled { opacity: 0.45; pointer-events: none; }
    </style>

    <div class="dcc-shell"
         x-data="{
            viewMode: 'list',
            totalCards: {{ $cardDepartments->count() }},
            scrollCarousel(dir) {
                const container = this.$refs.cardStrip;
                if (!container) return;
                container.scrollBy({ left: dir * container.clientWidth * 0.75, behavior: 'smooth' });
            }
         }">
        <div class="dcc-container">
            @if(session('success'))
                <div class="rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-800 flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i> <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs font-bold text-red-800 flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-red-600"></i> <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Lock PDF Master Header Banner -->
            <div class="dcc-master-banner">
                <svg class="dcc-banner-waves" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5" fill-opacity="0.60" />
                    <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6" fill-opacity="0.45" />
                </svg>
                <div class="dcc-banner-secretariat" aria-hidden="true">
                    <svg width="200" height="74" viewBox="0 0 240 86" fill="none">
                        <rect x="119" y="2" width="2" height="12" fill="#FFFFFF" />
                        <path d="M121 2.5H131L128.5 5.5L131 8.5H121V2.5Z" fill="#FFFFFF" />
                        <rect x="114" y="14" width="12" height="3.5" rx="1" fill="#FFFFFF" />
                        <path d="M98 34C98 22.5 107.8 16 120 16C132.2 16 142 22.5 142 34H98Z" fill="#FFFFFF" />
                        <rect x="93" y="34" width="54" height="5" rx="1" fill="#FFFFFF" fill-opacity="0.95" />
                        <polygon points="120,37 152,48 88,48" fill="#FFFFFF" />
                        <rect x="86" y="48" width="68" height="3" fill="#FFFFFF" />
                        <rect x="84" y="72" width="72" height="14" fill="#FFFFFF" />
                    </svg>
                </div>

                <div class="dcc-header-left">
                    <div class="dcc-header-icon"><x-master-icon type="departments" /></div>
                    <div class="dcc-banner-divider"></div>
                    <div>
                        <h1 class="dcc-title">Departments &amp; Cost Centers Details</h1>
                        <p class="dcc-subtitle">Manage Departmental Budget Allocations, Cost Centers &amp; Disbursement Tracking</p>
                    </div>
                </div>

                <div class="dcc-header-right">
                    <a href="{{ route('department-budgets.index') }}" class="dcc-btn-white-banner">
                        <i class="fa-solid fa-coins text-blue-700"></i>
                        <span>Budget Allocations</span>
                    </a>
                    @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('departments.manage'))
                        <a href="{{ route('departments.create') }}" class="dcc-btn-primary-banner">
                            <i class="fa-solid fa-plus"></i>
                            <span>Add Department</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Controls + TOTAL DEPARTMENTS Wave Card -->
            <div class="dcc-top-strip">
                <div class="dcc-filter-card">
                    <div class="dcc-section-bar">
                        <div class="flex items-stretch">
                            <div class="dcc-curved-tab"><i class="fa-solid fa-filter"></i> <span>Search &amp; Filter</span></div>
                            <svg width="24" height="40" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" /></svg>
                        </div>
                    </div>
                    <form method="GET" action="{{ route('departments.index') }}" class="dcc-controls-bar">
                        <input type="hidden" name="per_page" value="{{ $perPage }}">
                        <div class="dcc-search-wrap" style="position: relative;">
                            <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs" style="position: absolute; left: 13px; top: 50%; transform: translateY(-50%); pointer-events: none; z-index: 2;"></i>
                            <input type="text" name="search" value="{{ $search }}" placeholder="Search departments or cost center..." class="dcc-search-input" style="padding: 0 14px 0 38px;">
                        </div>

                        <select name="status" onchange="this.form.submit()" class="dcc-select">
                            <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Status: All Statuses</option>
                            <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Status: Active</option>
                            <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Status: Inactive</option>
                        </select>

                        <button type="submit" style="height:38px;padding:0 16px;border-radius:9px;background:#0866D9;color:#FFF;font-size:12.5px;font-weight:700;border:none;cursor:pointer;">
                            Search
                        </button>
                        @if($search !== '' || $status !== 'all')
                            <a href="{{ route('departments.index') }}" style="height:38px;padding:0 14px;border-radius:9px;background:#EFF5FD;border:1.5px solid #9DC0EC;color:#0B2863;font-size:12.5px;font-weight:700;display:inline-flex;align-items:center;text-decoration:none;">Reset</a>
                        @endif

                        <div class="dcc-toggle-group">
                            <button type="button" @click="viewMode = 'grid'" :class="viewMode === 'grid' ? 'is-active' : ''" class="dcc-toggle-btn" title="Card Grid View">
                                <i class="fa-solid fa-grip"></i>
                            </button>
                            <button type="button" @click="viewMode = 'list'" :class="viewMode === 'list' ? 'is-active' : ''" class="dcc-toggle-btn" title="List Table View">
                                <i class="fa-solid fa-list"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Lock PDF Wave Summary Card: TOTAL DEPARTMENTS -->
                <div class="dcc-summary-card">
                    <div class="dcc-summary-icon"><i class="fa-solid fa-users"></i></div>
                    <div style="position:relative;z-index:2;text-align:center;flex:1;">
                        <div style="font-size:13px;font-weight:800;color:#173870;">Total Departments</div>
                        <div style="font-size:24px;font-weight:900;color:#0b2863;line-height:1.1;margin-top:2px;">{{ str_pad((string) $totalDepartments, 2, '0', STR_PAD_LEFT) }}</div>
                        <div style="font-size:11px;font-weight:700;color:#475569;">{{ $activeDepartments }} Active tracking</div>
                    </div>
                    @php
                        $circumference = 2 * pi() * 22;
                        $dashOffset = $circumference * (1 - ($activeTrackingPct / 100));
                    @endphp
                    <div style="position:relative;z-index:2;width:54px;height:54px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="54" height="54" style="transform: rotate(-90deg);" viewBox="0 0 54 54">
                            <circle cx="27" cy="27" r="22" fill="none" stroke="#dbeafe" stroke-width="5"></circle>
                            <circle cx="27" cy="27" r="22" fill="none" stroke="#1565C0" stroke-width="5"
                                    stroke-dasharray="{{ round($circumference, 2) }}"
                                    stroke-dashoffset="{{ round($dashOffset, 2) }}"
                                    stroke-linecap="round"></circle>
                        </svg>
                        <span style="position:absolute;font-size:11px;font-weight:900;color:#0b2863;">{{ $activeTrackingPct }}%</span>
                    </div>
                    <svg class="dcc-summary-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C9D6F0" fill-opacity="0.65"/>
                        <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C9D6F0" fill-opacity="0.95"/>
                    </svg>
                </div>
            </div>

            <!-- Department Cards Carousel / Grid -->
            @if($cardDepartments->isNotEmpty())
                @php $borderThemes = ['', 'dcc-border-purple', 'dcc-border-navy', 'dcc-border-violet']; @endphp
                <div class="dcc-cards-section">
                    <button type="button" x-show="viewMode === 'list' && totalCards > 4" @click="scrollCarousel(-1)" class="dcc-carousel-arrow left">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>

                    <div x-ref="cardStrip" :class="viewMode === 'grid' ? 'dcc-cards-grid' : 'dcc-cards-strip'">
                        @foreach($cardDepartments as $idx => $dept)
                            @php $bClass = $borderThemes[$idx % count($borderThemes)]; @endphp
                            <div :class="viewMode === 'grid' ? 'dcc-card {{ $bClass }}' : 'dcc-card dcc-card-carousel-item {{ $bClass }}'">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="px-2.5 py-1 rounded-full bg-blue-50 border border-blue-200 text-blue-800 text-[11px] font-extrabold">
                                        Cost Center: {{ $dept->code }}
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $dept->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                        &bull; {{ ucfirst($dept->status) }}
                                    </span>
                                </div>

                                <h3 class="text-[14.5px] font-extrabold text-[#0B2863] m-0 leading-snug">
                                    <a href="{{ route('departments.show', $dept) }}" class="hover:text-blue-700 no-underline text-inherit">{{ $dept->name }}</a>
                                </h3>

                                <div class="text-[11.5px] text-slate-600 space-y-1">
                                    <div>Contact Person: <strong class="text-slate-900">{{ $dept->head_of_department ?: 'Unassigned' }}</strong></div>
                                    <div>Contact No: <strong class="text-slate-900">{{ $dept->contact_no ?: 'N/A' }}</strong></div>
                                    <div>Office Location: <strong class="text-slate-900">{{ $dept->city ?: 'N/A' }}</strong></div>
                                </div>

                                <div x-show="viewMode === 'grid'" class="pt-2 border-t border-slate-100 flex items-center justify-end gap-2">
                                    <a href="{{ route('departments.show', $dept) }}" class="tr-act-btn tr-act-view" title="View"><i class="fa-solid fa-eye text-[12px]"></i></a>
                                    @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('departments.manage'))
                                        <a href="{{ route('departments.edit', $dept) }}" class="tr-act-btn tr-act-edit" title="Edit"><i class="fa-solid fa-pen text-[11px]"></i></a>
                                        <form method="POST" action="{{ route('departments.destroy', $dept) }}"
                                              onsubmit="return window.confirmDelete(this, 'Delete department {{ addslashes($dept->name) }} and its budget allocations? Existing Bills will remain permanently preserved and locked.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="tr-act-btn tr-act-delete" title="Delete"><i class="fa-solid fa-trash-can text-[12px]"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" x-show="viewMode === 'list' && totalCards > 4" @click="scrollCarousel(1)" class="dcc-carousel-arrow right">
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </button>
                </div>
            @endif

            <!-- Lock PDF Separated Rounded Table -->
            <div x-show="viewMode === 'list'" class="dcc-table-card" style="margin-top: 18px; padding: 18px 20px;">
                @if((Auth::user()->isAdmin() || Auth::user()->hasPermission('departments.manage')) && $departments->count() > 0)
                    <div class="flex items-center justify-between gap-3" style="margin-bottom: 14px; padding: 4px 4px 10px 4px;">
                        <span class="text-[12px] font-bold text-[#0B2863]">Showing {{ $departments->count() }} department(s) on this page</span>
                        <button type="button"
                                class="erp-bulk-del-btn"
                                style="height:31px;padding:0 12px;font-size:11.5px;border-radius:8px;"
                                data-erp-bulk-btn
                                data-target="#departmentsListTable"
                                data-action="{{ route('departments.bulk-destroy') }}"
                                data-label="department(s)"
                                data-message="Delete the selected department(s) and their budget allocations? Existing Bills will remain permanently preserved and locked.">
                            <i class="fa-solid fa-trash-can"></i>
                            <span class="erp-bulk-btn-label">Bulk Delete</span>
                        </button>
                    </div>
                @endif
                <div class="tr-table-wrap">
                    <table id="departmentsListTable" class="dcc-table">
                        <thead>
                            <tr>
                                <th class="erp-bulk-cell" style="display:none;width:40px;">
                                    <input type="checkbox" class="erp-bulk-chk erp-bulk-master" title="Select All">
                                </th>
                                <th style="width:70px;white-space:nowrap;">Sr. No.</th>
                                <th>Cost Center</th>
                                <th>Department Name</th>
                                <th>Office Location</th>
                                <th>Contact Person</th>
                                <th>Contact No</th>
                                <th>Status</th>
                                <th style="width:120px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($departments as $index => $dept)
                                @php $sno = ($departments->currentPage() - 1) * $departments->perPage() + $index + 1; @endphp
                                <tr>
                                    <td class="erp-bulk-cell" style="display:none;">
                                        <input type="checkbox" class="erp-bulk-chk erp-bulk-row" value="{{ $dept->id }}">
                                    </td>
                                    <td class="font-bold text-slate-600">{{ str_pad((string) $sno, 2, '0', STR_PAD_LEFT) }}</td>
                                    <td class="font-extrabold text-[#0B2863]">{{ $dept->code }}</td>
                                    <td class="font-bold text-[#0B2863]">
                                        <a href="{{ route('departments.show', $dept) }}" class="hover:underline text-inherit no-underline">{{ $dept->name }}</a>
                                    </td>
                                    <td>{{ $dept->city ?: '-' }}</td>
                                    <td>{{ $dept->head_of_department ?: 'Unassigned' }}</td>
                                    <td>{{ $dept->contact_no ?: '-' }}</td>
                                    <td>
                                        <span class="px-3 py-1 rounded-full text-[11px] font-bold {{ $dept->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                            {{ ucfirst($dept->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="inline-flex items-center justify-center gap-1.5">
                                            <a href="{{ route('departments.show', $dept) }}" class="tr-act-btn tr-act-view" title="View Department">
                                                <i class="fa-solid fa-eye text-[12px]"></i>
                                            </a>
                                            @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('departments.manage'))
                                                <a href="{{ route('departments.edit', $dept) }}" class="tr-act-btn tr-act-edit" title="Edit Department">
                                                    <i class="fa-solid fa-pen text-[11px]"></i>
                                                </a>
                                                <form method="POST" action="{{ route('departments.destroy', $dept) }}"
                                                      onsubmit="return window.confirmDelete(this, 'Delete department {{ addslashes($dept->name) }} and its budget allocations? Existing Bills will remain permanently preserved and locked.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="tr-act-btn tr-act-delete" title="Delete Department">
                                                        <i class="fa-solid fa-trash-can text-[12px]"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td data-base-colspan="8" colspan="8" class="py-10 text-slate-500 font-semibold">No departments found matching your criteria.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Lock PDF Pagination Footer (Exact Tender Register Match) -->
                <div class="mt-3">
                    <x-erp-pagination :paginator="$departments" label="entries" />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
