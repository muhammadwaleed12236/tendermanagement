@php
    $sbUser = Auth::user();
    $sbTendersCreate = $sbUser && $sbUser->hasAnyPermission(['tenders.create', 'tenders.manage']);
    $sbTendersView = $sbUser && $sbUser->hasAnyPermission(['tenders.view', 'tenders.create', 'tenders.manage']);
    $sbTsp = $sbUser && $sbUser->hasPermission('tsp.manage');
    $sbTendersAny = $sbTendersView || $sbTsp;

    $sbEpadsView = $sbUser && $sbUser->hasAnyPermission(['epads.view', 'epads.manage']);
    $sbEpadsManage = $sbUser && $sbUser->hasPermission('epads.manage');

    $sbBillsView = $sbUser && $sbUser->hasAnyPermission(['bills.view', 'bills.create', 'bills.edit', 'bills.status', 'bills.delete']);
    $sbBillsCreate = $sbUser && $sbUser->hasPermission('bills.create');
    $sbPolCreate = $sbUser && $sbUser->hasAnyPermission(['bills.create', 'bills.fuel_rates']);
    $sbFuelRates = $sbUser && $sbUser->hasPermission('bills.fuel_rates');
    $sbBillingLedger = $sbUser && $sbUser->hasAnyPermission(['bills.ledger', 'bills.view']);
    $sbCheques = $sbUser && $sbUser->hasAnyPermission(['cheques.view', 'cheques.create', 'cheques.delete']);
    $sbDepts = $sbUser && $sbUser->hasAnyPermission(['departments.view', 'departments.manage']);
    $sbProducts = $sbUser && $sbUser->hasAnyPermission(['products.view', 'products.manage']);
    $sbBillingAny = $sbBillsCreate || $sbPolCreate || $sbBillsView || $sbFuelRates || $sbCheques || $sbBillingLedger;

    $sbExpenses = $sbUser && $sbUser->hasAnyPermission(['finance.expenses', 'finance.expenses.view', 'finance.view']);
    $sbBanks = $sbUser && $sbUser->hasAnyPermission(['finance.banks', 'finance.banks.addedit', 'finance.bankvaults.view', 'finance.vaults.addedit', 'finance.bankvaults.transactions', 'finance.view']);
    $sbBudgetAny = $sbDepts || $sbExpenses || $sbBanks;

    $sbCompanies = $sbUser && $sbUser->hasAnyPermission(['companies.view', 'companies.manage']);
    $sbLetterheads = $sbUser && $sbUser->hasAnyPermission(['letterheads.manage', 'companies.manage']);
    $sbBillSerials = $sbUser && $sbUser->hasPermission('bill_serials.manage');
    $sbUsers = $sbUser && $sbUser->hasAnyPermission(['users.view', 'users.manage']);
    $sbActivityLogs = $sbUser && $sbUser->hasPermission('activity_logs.view');
    $sbMasterAny = $sbCompanies || $sbLetterheads || $sbBillSerials || $sbUsers || $sbActivityLogs;

    $sbAdvance = $sbUser && !$sbUser->isVendor() && $sbUser->hasAnyPermission(['advance_payments.view', 'advance_payments.manage']);
    $sbTodos = $sbUser && $sbUser->hasAnyPermission(['todos.view', 'todos.manage']);
    $sbPendingTodosCount = $sbTodos ? \App\Models\Todo::pending()->count() : 0;
    $sbCanColorTheme = $sbUser && $sbUser->hasPermission('settings.color_theme');
    $sbCanFontSystem = $sbUser && $sbUser->hasPermission('settings.font_system');
    $sbCanBackup = $sbUser && $sbUser->hasPermission('settings.backup');
    $sbCanCompanyProfile = $sbUser && $sbUser->hasPermission('company.profile');

    $activeTenderGroup = (request()->routeIs('tenders.*') && request('tender_type') !== 'epad' && request('type') !== 'epad') || request()->routeIs('tsp.*');
    $activeEpadsGroup = request()->routeIs('epads.*');
    $activeBillingGroup = request()->routeIs('bills.*') || request()->routeIs('fuel-rates.*') || request()->routeIs('cheques.*') || request()->routeIs('departments.*') || request()->routeIs('products.*') || request()->routeIs('department-billing-ledger.*');
    $activeBudgetGroup = request()->routeIs('department-budgets.*') || request()->routeIs('releases.*') || request()->routeIs('expenses.module.*') || request()->routeIs('banks.*') || request()->routeIs('finance.*');
    $activeMasterGroup = request()->routeIs('companies.*') || request()->routeIs('bill-serials.*') || request()->routeIs('users.*') || request()->routeIs('roles.*') || request()->routeIs('activity-logs.*');
    $activeAdvanceGroup = request()->routeIs('advance-payments.*');
    $activeSettingsGroup = request()->routeIs('settings.*') || request()->routeIs('system.backup.*') || request()->routeIs('company.profile') || request()->routeIs('profile.*');
@endphp

<!-- Mobile Sidebar Backdrop -->
<div x-show="sidebarOpen"
     @click="sidebarOpen = false"
     class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px] z-40 lg:hidden no-print print:hidden"
     style="display:none;"></div>

<div x-data="erpSidebarFlyout()"
     @keydown.escape.window="closeFlyout()"
     @click.window="handleWindowClick($event)"
     class="contents">

    <!-- Left Vertical Navigation Sidebar -->
    <aside class="erp-sidebar no-print print:hidden"
           x-ref="sidebarAside"
           :class="{ 'is-collapsed': sidebarCollapsed, 'is-mobile-open': sidebarOpen }">

        <!-- Glowing Architectural Skyline Layer at Bottom of Sidebar -->
        <div class="erp-sidebar-skyline" x-show="!sidebarCollapsed" aria-hidden="true">
            <img src="{{ asset('images/sidebar-building-glow.png') }}" alt="">
        </div>

        <div class="erp-sidebar-scroll">
            @auth
                <!-- 1. Dashboard -->
                <a href="{{ route('dashboard') }}"
                   title="Dashboard"
                   class="erp-nav-item {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                    <span class="erp-nav-ico"><i class="fa-solid fa-house"></i></span>
                    <span class="erp-nav-label">Dashboard</span>
                </a>

                <!-- 2. Tender Management -->
                @if($sbTendersAny)
                    <button type="button"
                            title="Tender Management"
                            @click.stop="toggleFlyout('tender', $el)"
                            :class="{ 'is-flyout-open': openGroup === 'tender' }"
                            class="erp-nav-item {{ $activeTenderGroup ? 'is-active' : '' }}">
                        <span class="erp-nav-ico"><i class="fa-solid fa-file-contract"></i></span>
                        <span class="erp-nav-label">Tender Management</span>
                        <i class="fa-solid fa-chevron-right erp-nav-chev" :style="openGroup === 'tender' ? 'transform:translateX(2px);color:#fff;' : ''"></i>
                    </button>
                @endif

                <!-- 3. e-PADS 2.0 Management -->
                @if($sbEpadsView)
                    <button type="button"
                            title="e-PADS 2.0 Management"
                            @click.stop="toggleFlyout('epads', $el)"
                            :class="{ 'is-flyout-open': openGroup === 'epads' }"
                            class="erp-nav-item {{ $activeEpadsGroup ? 'is-active' : '' }}">
                        <span class="erp-nav-ico"><i class="fa-solid fa-desktop"></i></span>
                        <span class="erp-nav-label">e-PADS 2.0 Management</span>
                        <span class="erp-nav-pill is-rose">EPAD</span>
                        <i class="fa-solid fa-chevron-right erp-nav-chev" :style="openGroup === 'epads' ? 'transform:translateX(2px);color:#fff;' : ''"></i>
                    </button>
                @endif

                <!-- 4. Billing & Cheques -->
                @if($sbBillingAny)
                    <button type="button"
                            title="Billing & Cheques"
                            @click.stop="toggleFlyout('billing', $el)"
                            :class="{ 'is-flyout-open': openGroup === 'billing' }"
                            class="erp-nav-item {{ $activeBillingGroup ? 'is-active' : '' }}">
                        <span class="erp-nav-ico"><i class="fa-solid fa-wallet"></i></span>
                        <span class="erp-nav-label">Billing &amp; Cheques</span>
                        <i class="fa-solid fa-chevron-right erp-nav-chev" :style="openGroup === 'billing' ? 'transform:translateX(2px);color:#fff;' : ''"></i>
                    </button>
                @endif

                <!-- 5. Budget & Finance -->
                @if($sbBudgetAny)
                    <button type="button"
                            title="Budget & Finance"
                            @click.stop="toggleFlyout('budget', $el)"
                            :class="{ 'is-flyout-open': openGroup === 'budget' }"
                            class="erp-nav-item {{ $activeBudgetGroup ? 'is-active' : '' }}">
                        <span class="erp-nav-ico"><i class="fa-solid fa-coins"></i></span>
                        <span class="erp-nav-label">Budget &amp; Finance</span>
                        <i class="fa-solid fa-chevron-right erp-nav-chev" :style="openGroup === 'budget' ? 'transform:translateX(2px);color:#fff;' : ''"></i>
                    </button>
                @endif

                <!-- 6. Master Data Management -->
                @if($sbMasterAny)
                    <button type="button"
                            title="Master Data Management"
                            @click.stop="toggleFlyout('master', $el)"
                            :class="{ 'is-flyout-open': openGroup === 'master' }"
                            class="erp-nav-item {{ $activeMasterGroup ? 'is-active' : '' }}">
                        <span class="erp-nav-ico"><i class="fa-solid fa-gear"></i></span>
                        <span class="erp-nav-label">Master Data Management</span>
                        <i class="fa-solid fa-chevron-right erp-nav-chev" :style="openGroup === 'master' ? 'transform:translateX(2px);color:#fff;' : ''"></i>
                    </button>
                @endif

                <!-- 7. Advance Payment (Submenu Popover matching Reference) -->
                @if($sbAdvance)
                    <button type="button"
                            title="Advance Payment"
                            @click.stop="toggleFlyout('advance', $el)"
                            :class="{ 'is-flyout-open': openGroup === 'advance' }"
                            class="erp-nav-item {{ $activeAdvanceGroup ? 'is-active' : '' }}">
                        <span class="erp-nav-ico"><i class="fa-solid fa-money-bill-transfer"></i></span>
                        <span class="erp-nav-label">Advance Payment</span>
                        <i class="fa-solid fa-chevron-right erp-nav-chev" :style="openGroup === 'advance' ? 'transform:translateX(2px);color:#fff;' : ''"></i>
                    </button>
                @endif

                <!-- 8. To-Do List -->
                @if($sbTodos)
                    <a href="{{ route('todos.index') }}"
                       title="To-Do List"
                       class="erp-nav-item {{ request()->routeIs('todos.*') ? 'is-active' : '' }}">
                        <span class="erp-nav-ico"><i class="fa-solid fa-calendar-check"></i></span>
                        <span class="erp-nav-label">To-Do List</span>
                        @if($sbPendingTodosCount > 0)
                            <span class="erp-nav-pill is-amber">{{ str_pad((string) $sbPendingTodosCount, 2, '0', STR_PAD_LEFT) }}</span>
                        @endif
                    </a>
                @endif

                <!-- 9. System Settings -->
                <button type="button"
                        title="System Settings"
                        @click.stop="toggleFlyout('settings', $el)"
                        :class="{ 'is-flyout-open': openGroup === 'settings' }"
                        class="erp-nav-item {{ $activeSettingsGroup ? 'is-active' : '' }}">
                    <span class="erp-nav-ico"><i class="fa-solid fa-sliders"></i></span>
                    <span class="erp-nav-label">System Settings</span>
                    <i class="fa-solid fa-chevron-right erp-nav-chev" :style="openGroup === 'settings' ? 'transform:translateX(2px);color:#fff;' : ''"></i>
                </button>
            @endauth
        </div>

        <!-- Bottom Compact Quick Info Footer inside Sidebar -->
        <div class="erp-sidebar-footer" x-show="!sidebarCollapsed">
            <a href="{{ route('company.profile') }}" class="erp-sidebar-firm-card no-underline">
                <span class="erp-firm-dot"></span>
                <div class="min-w-0 flex-1">
                    <div class="text-[11.5px] font-bold text-white truncate">Al-Madina Enterprises</div>
                    <div class="text-[10px] font-medium text-sky-200 truncate">ERP System v2.0</div>
                </div>
                <i class="fa-solid fa-chevron-right text-[10px] text-sky-300"></i>
            </a>
        </div>
    </aside>

    <!-- Floating Right-Side Submenu Card Popovers (Exact Blue & White Reference Design) -->
    @auth
        {{-- 1. TENDER MANAGEMENT POPOVER --}}
        @if($sbTendersAny)
            <template x-if="openGroup === 'tender'">
                <div data-flyout="tender"
                     class="erp-flyout-card no-print print:hidden"
                     :style="{ top: flyoutTop + 'px', left: flyoutLeft, right: flyoutRight }">
                <div class="erp-flyout-head">
                    <svg class="erp-flyout-waves" viewBox="0 0 220 64" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M55,64 C115,38 155,14 220,0 L220,64 Z" fill="#0EA5E9" fill-opacity="0.32"/>
                        <path d="M105,64 C150,42 185,20 220,10 L220,64 Z" fill="#38BDF8" fill-opacity="0.26"/>
                    </svg>
                    <div class="erp-flyout-head-left">
                        <span class="erp-flyout-head-ico">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="4" y="3" width="16" height="18" rx="2.5"/><path d="M8 8h8M8 12h8M8 16h5" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <span class="erp-flyout-head-title">Tender Management</span>
                    </div>
                    <button type="button" @click="closeFlyout()" class="erp-flyout-close" aria-label="Close menu">&times;</button>
                </div>
                <div class="erp-flyout-body">
                    @if($sbTendersCreate)
                        <a href="{{ route('tenders.create') }}" class="erp-flyout-item {{ request()->routeIs('tenders.create') && request('type') !== 'epad' ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Create New Tender</span>
                        </a>
                    @endif
                    @if($sbTendersView)
                        <a href="{{ route('tenders.index') }}" class="erp-flyout-item {{ request()->routeIs('tenders.index') && request('tender_type') !== 'epad' ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V2.5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1V4"/><path d="M8.5 9.5h1M12 9.5h4M8.5 13.5h1M12 13.5h4M8.5 17.5h1M12 17.5h4"/>
                                </svg>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Tender Register</span>
                        </a>
                        <a href="{{ route('tenders.reports') }}" class="erp-flyout-item {{ request()->routeIs('tenders.reports') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h7"/><path d="M14 2v6h6M8 10h6M8 14h4"/><circle cx="17.5" cy="17.5" r="3.5" fill="currentColor" stroke="none"/><path d="M16 17.5l1 1 2-2" stroke="#FFFFFF" stroke-width="1.8"/>
                                </svg>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Tender &amp; Contract Management</span>
                        </a>
                    @endif
                    @if($sbTsp)
                        <a href="{{ route('tsp.dashboard') }}" class="erp-flyout-item {{ request()->routeIs('tsp.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 4h2.5l2.2 10.5h10.8l2-7.5H6.5"/><circle cx="9" cy="19" r="1.6" fill="currentColor"/><circle cx="18" cy="19" r="1.6" fill="currentColor"/>
                                </svg>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Tender Sales &amp; Purchase</span>
                        </a>
                    @endif
                </div>
                </div>
            </template>
        @endif

        {{-- 2. e-PADS 2.0 MANAGEMENT POPOVER --}}
        @if($sbEpadsView)
            <template x-if="openGroup === 'epads'">
                <div data-flyout="epads"
                     class="erp-flyout-card no-print print:hidden"
                     :style="{ top: flyoutTop + 'px', left: flyoutLeft, right: flyoutRight }">
                <div class="erp-flyout-head">
                    <svg class="erp-flyout-waves" viewBox="0 0 220 64" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M55,64 C115,38 155,14 220,0 L220,64 Z" fill="#0EA5E9" fill-opacity="0.32"/>
                        <path d="M105,64 C150,42 185,20 220,10 L220,64 Z" fill="#38BDF8" fill-opacity="0.26"/>
                    </svg>
                    <div class="erp-flyout-head-left">
                        <span class="erp-flyout-head-ico">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/><path d="M9.5 10l2 2 3.5-4"/>
                            </svg>
                        </span>
                        <span class="erp-flyout-head-title">e-PADS 2.0 Management</span>
                    </div>
                    <button type="button" @click="closeFlyout()" class="erp-flyout-close" aria-label="Close menu">&times;</button>
                </div>
                <div class="erp-flyout-body">
                    @if($sbEpadsManage)
                        <a href="{{ route('epads.create') }}" class="erp-flyout-item {{ request()->routeIs('epads.create') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Create e-PADS</span>
                        </a>
                    @endif
                    <a href="{{ route('epads.index') }}" class="erp-flyout-item {{ request()->routeIs('epads.index') || request()->routeIs('epads.reports') || request()->routeIs('epads.show') || request()->routeIs('epads.edit') ? 'is-sub-active' : '' }}">
                        <span class="erp-flyout-ico">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="12 3 21 8 12 13 3 8 12 3"/><path d="M3 12.5l9 5 9-5"/><path d="M3 17l9 5 9-5"/>
                            </svg>
                        </span>
                        <span class="erp-flyout-sep"></span>
                        <span class="erp-flyout-label">e-PADS Records &amp; Reports</span>
                    </a>
                </div>
                </div>
            </template>
        @endif

        {{-- 3. BILLING & CHEQUES POPOVER (All 9 Items matching Image 4) --}}
        @if($sbBillingAny)
            <template x-if="openGroup === 'billing'">
                <div data-flyout="billing"
                     class="erp-flyout-card is-wide no-print print:hidden"
                     :style="{ top: flyoutTop + 'px', left: flyoutLeft, right: flyoutRight }">
                <div class="erp-flyout-head">
                    <svg class="erp-flyout-waves" viewBox="0 0 220 64" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M55,64 C115,38 155,14 220,0 L220,64 Z" fill="#0EA5E9" fill-opacity="0.32"/>
                        <path d="M105,64 C150,42 185,20 220,10 L220,64 Z" fill="#38BDF8" fill-opacity="0.26"/>
                    </svg>
                    <div class="erp-flyout-head-left">
                        <span class="erp-flyout-head-ico">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="5" width="20" height="14" rx="3"/><path d="M15 12h7"/><circle cx="17.5" cy="12" r="1.2" fill="currentColor"/>
                            </svg>
                        </span>
                        <span class="erp-flyout-head-title">Billing &amp; Cheques</span>
                    </div>
                    <button type="button" @click="closeFlyout()" class="erp-flyout-close" aria-label="Close menu">&times;</button>
                </div>
                <div class="erp-flyout-body is-compact">
                    @if($sbBillsCreate)
                        <a href="{{ route('bills.create') }}" class="erp-flyout-item {{ request()->routeIs('bills.create') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h7"/><path d="M14 2v6h6M8 9h4M8 13h4"/><circle cx="17.5" cy="17.5" r="3.8" fill="currentColor" stroke="none"/><path d="M17.5 15.6v3.8M15.6 17.5h3.8" stroke="#FFFFFF" stroke-width="1.8"/>
                                </svg>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Create New Bill</span>
                        </a>
                    @endif
                    @if($sbPolCreate)
                        <a href="{{ route('bills.create-pol') }}" class="erp-flyout-item {{ request()->routeIs('bills.create-pol') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M4 5a2 2 0 0 1 2-2h7a2 2 0 0 1 2 2v15h1.5v1.5H2.5V20H4V5zm2.5 1v4.5h6V6h-6zM17 6l3 2.8v6.7a2 2 0 1 1-4 0V11h-1v-1.5h1.5A1.5 1.5 0 0 1 18 11v4.5a.5.5 0 0 0 1 0V9.5L17 7.6V6z"/>
                                </svg>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Create New POL Bill</span>
                        </a>
                    @endif
                    @if($sbBillsView)
                        <a href="{{ route('bills.daily-report') }}" class="erp-flyout-item {{ request()->routeIs('bills.daily-report*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor">
                                    <rect x="4" y="13" width="3.8" height="7" rx="1"/><rect x="10" y="9" width="3.8" height="11" rx="1"/><rect x="16" y="4" width="3.8" height="16" rx="1"/>
                                </svg>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Daily Billing Report</span>
                        </a>
                        <a href="{{ route('bills.ready-to-print') }}" class="erp-flyout-item {{ request()->routeIs('bills.ready-to-print*') || request()->routeIs('bills.bulk-print') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M6 9V3h12v6"/><rect x="3" y="9" width="18" height="8" rx="2"/><rect x="6" y="14" width="12" height="7" fill="#E0F2FE" stroke="currentColor"/><circle cx="17.5" cy="12" r="1" fill="currentColor"/>
                                </svg>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Ready To Print Invoice &amp; Bill Queue</span>
                        </a>
                    @endif
                    @if($sbFuelRates)
                        <a href="{{ route('fuel-rates.index') }}" class="erp-flyout-item {{ request()->routeIs('fuel-rates.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 17l7.5-7.5 3.5-1.5 4.5-3.5 1.2 1.2-3.2 4.2-3.5 1.5L7 19.5a2 2 0 0 1-3-2.5z"/><path d="M19.5 14.5s2.5 2.7 2.5 4.3a2.5 2.5 0 0 1-5 0c0-1.6 2.5-4.3 2.5-4.3z" fill="currentColor" stroke="none"/>
                                </svg>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Daily Fuel Rates</span>
                        </a>
                    @endif
                    @if($sbCheques)
                        <a href="{{ route('cheques.index') }}" class="erp-flyout-item {{ request()->routeIs('cheques.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="7" width="18" height="12" rx="2"/><path d="M5 12h7M5 15h9"/><path d="M20.5 3.5l-7 7-1 3 3-1 7-7-2-2z" fill="#E0F2FE"/>
                                </svg>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Cheque Details</span>
                        </a>
                    @endif
                    @if($sbDepts)
                        <a href="{{ route('departments.index') }}" class="erp-flyout-item {{ request()->routeIs('departments.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 20h18"/><path d="M5 20V8h4v12M10 20V4h4v16M15 20v-9h4v9"/><path d="M11.5 7.5h1M11.5 10.5h1M11.5 13.5h1M6.5 11h1M6.5 14h1M16.5 14h1"/>
                                </svg>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Create Departments &amp; Cost Centre</span>
                        </a>
                    @endif
                    @if($sbProducts)
                        <a href="{{ route('products.index') }}" class="erp-flyout-item {{ request()->routeIs('products.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round">
                                    <path d="M12 2.5l8 4.5v10l-8 4.5-8-4.5V7l8-4.5z"/><path d="M12 21.5V11.5M12 11.5l8-4.5M12 11.5L4 7"/>
                                </svg>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Product &amp; Item Catalogue</span>
                        </a>
                    @endif
                    @if($sbBillingLedger)
                        <a href="{{ route('department-billing-ledger.index') }}" class="erp-flyout-item {{ request()->routeIs('department-billing-ledger.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M9 4v16"/>
                                </svg>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Department Billing Ledger Directory</span>
                        </a>
                    @endif
                </div>
                </div>
            </template>
        @endif

        {{-- 4. BUDGET & FINANCE POPOVER (Image 5) --}}
        @if($sbBudgetAny)
            <template x-if="openGroup === 'budget'">
                <div data-flyout="budget"
                     class="erp-flyout-card no-print print:hidden"
                     :style="{ top: flyoutTop + 'px', left: flyoutLeft, right: flyoutRight }">
                <div class="erp-flyout-head">
                    <svg class="erp-flyout-waves" viewBox="0 0 220 64" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M55,64 C115,38 155,14 220,0 L220,64 Z" fill="#0EA5E9" fill-opacity="0.32"/>
                        <path d="M105,64 C150,42 185,20 220,10 L220,64 Z" fill="#38BDF8" fill-opacity="0.26"/>
                    </svg>
                    <div class="erp-flyout-head-left">
                        <span class="erp-flyout-head-ico">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor">
                                <ellipse cx="9.5" cy="6.5" rx="6.5" ry="2.5"/><path d="M3 9.5v2.3c0 1.4 2.9 2.5 6.5 2.5s6.5-1.1 6.5-2.5V9.5c-1.4 1.1-3.8 1.7-6.5 1.7S4.4 10.6 3 9.5zm0 4.8v2.3c0 1.4 2.9 2.5 6.5 2.5s6.5-1.1 6.5-2.5v-2.3c-1.4 1.1-3.8 1.7-6.5 1.7S4.4 15.4 3 14.3z"/>
                            </svg>
                        </span>
                        <span class="erp-flyout-head-title">Budget &amp; Finance</span>
                    </div>
                    <button type="button" @click="closeFlyout()" class="erp-flyout-close" aria-label="Close menu">&times;</button>
                </div>
                <div class="erp-flyout-body">
                    @if($sbDepts)
                        <a href="{{ route('department-budgets.index') }}" class="erp-flyout-item {{ request()->routeIs('department-budgets.*') || request()->routeIs('releases.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round">
                                    <ellipse cx="8" cy="6" rx="5" ry="2"/><path d="M3 9v3c0 1.1 2.2 2 5 2M3 12v3c0 1.1 2.2 2 5 2"/><rect x="12.5" y="10" width="8.5" height="11" rx="1.5" fill="#E0F2FE"/><path d="M14.5 13h4.5M14.5 16h1M17.5 16h1M14.5 18.5h1M17.5 18.5h1" stroke-linecap="round"/>
                                </svg>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Department Budget Allocations</span>
                        </a>
                    @endif
                    @if($sbExpenses)
                        <a href="{{ route('expenses.module.dashboard') }}" class="erp-flyout-item {{ request()->routeIs('expenses.module.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="4" y="4" width="12" height="16" rx="2"/><path d="M8 4V2.5h4V4M7 9l1.2 1.2 2.2-2.2M7 14l1.2 1.2 2.2-2.2"/><circle cx="17.5" cy="16.5" r="3.2" fill="#E0F2FE"/><circle cx="17.5" cy="16.5" r="1.2" fill="currentColor" stroke="none"/>
                                </svg>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Operational Expenses</span>
                        </a>
                    @endif
                    @if($sbBanks)
                        <a href="{{ route('banks.index') }}" class="erp-flyout-item {{ request()->routeIs('banks.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2.5L3 7.5V9.5h18V7.5L12 2.5zM5.5 11v7H8v-7H5.5zm5.25 0v7h2.5v-7h-2.5zM16 11v7h2.5v-7H16zM3 19.5V21.5h18v-2H3z"/>
                                </svg>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Bank Account Details</span>
                        </a>
                    @endif
                </div>
                </div>
            </template>
        @endif

        {{-- 5. MASTER DATA MANAGEMENT POPOVER (Image 6) --}}
        @if($sbMasterAny)
            <template x-if="openGroup === 'master'">
                <div data-flyout="master"
                     class="erp-flyout-card no-print print:hidden"
                     :style="{ top: flyoutTop + 'px', left: flyoutLeft, right: flyoutRight }">
                <div class="erp-flyout-head">
                    <svg class="erp-flyout-waves" viewBox="0 0 220 64" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M55,64 C115,38 155,14 220,0 L220,64 Z" fill="#0EA5E9" fill-opacity="0.32"/>
                        <path d="M105,64 C150,42 185,20 220,10 L220,64 Z" fill="#38BDF8" fill-opacity="0.26"/>
                    </svg>
                    <div class="erp-flyout-head-left">
                        <span class="erp-flyout-head-ico">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M19.4 13a7.9 7.9 0 0 0 .1-1 7.9 7.9 0 0 0-.1-1l2.1-1.6a.5.5 0 0 0 .1-.6l-2-3.5a.5.5 0 0 0-.6-.2l-2.5 1a7.4 7.4 0 0 0-1.7-1l-.4-2.6a.5.5 0 0 0-.5-.4h-4a.5.5 0 0 0-.5.4l-.4 2.6a7.4 7.4 0 0 0-1.7 1l-2.5-1a.5.5 0 0 0-.6.2l-2 3.5a.5.5 0 0 0 .1.6L4.6 11a7.9 7.9 0 0 0-.1 1c0 .3 0 .7.1 1l-2.1 1.6a.5.5 0 0 0-.1.6l2 3.5a.5.5 0 0 0 .6.2l2.5-1c.5.4 1.1.7 1.7 1l.4 2.6a.5.5 0 0 0 .5.4h4a.5.5 0 0 0 .5-.4l.4-2.6c.6-.3 1.2-.6 1.7-1l2.5 1a.5.5 0 0 0 .6-.2l2-3.5a.5.5 0 0 0-.1-.6L19.4 13zM12 15.5A3.5 3.5 0 1 1 12 8.5a3.5 3.5 0 0 1 0 7z"/>
                            </svg>
                        </span>
                        <span class="erp-flyout-head-title">Master Data Management</span>
                    </div>
                    <button type="button" @click="closeFlyout()" class="erp-flyout-close" aria-label="Close menu">&times;</button>
                </div>
                <div class="erp-flyout-body">
                    @if($sbCompanies)
                        <a href="{{ route('companies.index') }}" class="erp-flyout-item {{ request()->routeIs('companies.index') || request()->routeIs('companies.invoice-gallery') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round">
                                    <path d="M2 20h20M4 20V10h4v10M9 20V4h6v16M16 20V8h4v12"/><path d="M11 7h2M11 10h2M11 13h2" stroke-linecap="round"/>
                                </svg>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Bidding Companies</span>
                        </a>
                    @endif
                    @if($sbLetterheads)
                        <a href="{{ route('companies.letterheads') }}" class="erp-flyout-item {{ request()->routeIs('companies.letterhead*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="5" width="13" height="14" rx="2"/><path d="M6 9h7M6 15c1.5-2 3.5-2 5 0M15.5 14.5l5.5-5.5 1.8 1.8-5.5 5.5-2.5.7.7-2.5z" fill="#E0F2FE"/>
                                </svg>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Official Letter Heads</span>
                        </a>
                    @endif
                    @if($sbBillSerials)
                        <a href="{{ route('bill-serials.index') }}" class="erp-flyout-item {{ request()->routeIs('bill-serials.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round">
                                    <rect x="5" y="3" width="14" height="18" rx="2"/><text x="12" y="9" text-anchor="middle" font-size="5.5" font-weight="900" fill="currentColor" stroke="none">TAX</text><path d="M8 13h8M8 16.5h6"/>
                                </svg>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Invoice Number Management</span>
                        </a>
                    @endif
                    @if($sbUsers)
                        <a href="{{ route('users.index') }}" class="erp-flyout-item {{ request()->routeIs('users.*') || request()->routeIs('roles.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor">
                                    <circle cx="12" cy="8.5" r="3"/><path d="M7.5 19.5c0-2.5 2-4.5 4.5-4.5s4.5 2 4.5 4.5v.5h-9v-.5z"/><circle cx="5.5" cy="10.5" r="2.2"/><path d="M2 19c0-1.9 1.5-3.4 3.4-3.4.6 0 1.2.1 1.7.4-.6.9-1 2-1.1 3.3H2z"/><circle cx="18.5" cy="10.5" r="2.2"/><path d="M22 19h-4c-.1-1.3-.5-2.4-1.1-3.3.5-.3 1.1-.4 1.7-.4 1.9 0 3.4 1.5 3.4 3.7z"/>
                                </svg>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Users &amp; Permissions</span>
                        </a>
                    @endif
                    @if($sbActivityLogs)
                        <a href="{{ route('activity-logs.index') }}" class="erp-flyout-item {{ request()->routeIs('activity-logs.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="4" y="4" width="12" height="16" rx="2"/><path d="M8 4V2.5h4V4M7 9h5M7 13h4"/><circle cx="17.5" cy="16.5" r="3.8" fill="#E0F2FE"/><path d="M17.5 14.8v1.8l1.2.8"/>
                                </svg>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Users Activity Logs</span>
                        </a>
                    @endif
                </div>
                </div>
            </template>
        @endif

        {{-- 6. ADVANCE PAYMENT POPOVER (All 5 Items matching Image 1) --}}
        @if($sbAdvance)
            <template x-if="openGroup === 'advance'">
                <div data-flyout="advance"
                     class="erp-flyout-card no-print print:hidden"
                     :style="{ top: flyoutTop + 'px', left: flyoutLeft, right: flyoutRight }">
                <div class="erp-flyout-head">
                    <svg class="erp-flyout-waves" viewBox="0 0 220 64" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M55,64 C115,38 155,14 220,0 L220,64 Z" fill="#0EA5E9" fill-opacity="0.32"/>
                        <path d="M105,64 C150,42 185,20 220,10 L220,64 Z" fill="#38BDF8" fill-opacity="0.26"/>
                    </svg>
                    <div class="erp-flyout-head-left">
                        <span class="erp-flyout-head-ico">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round">
                                <rect x="3" y="6" width="14" height="10" rx="2"/><path d="M7 16v2a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V10a2 2 0 0 0-2-2h-2"/><circle cx="10" cy="11" r="2" fill="currentColor" stroke="none"/>
                            </svg>
                        </span>
                        <span class="erp-flyout-head-title">Advance Payment</span>
                    </div>
                    <button type="button" @click="closeFlyout()" class="erp-flyout-close" aria-label="Close menu">&times;</button>
                </div>
                <div class="erp-flyout-body">
                    <a href="{{ route('advance-payments.dashboard') }}" class="erp-flyout-item {{ request()->routeIs('advance-payments.dashboard') ? 'is-sub-active' : '' }}">
                        <span class="erp-flyout-ico">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round">
                                <rect x="6" y="3" width="15" height="9" rx="1.5" fill="#E0F2FE"/><circle cx="13.5" cy="7.5" r="2.8" fill="currentColor" stroke="none"/><text x="13.5" y="9" text-anchor="middle" font-size="4.6" font-weight="900" fill="#FFFFFF" stroke="none">Rs</text><path d="M3 15.5h4l4 1.8h6.5a1.5 1.5 0 0 1 0 3H9.5l-4-1.3H3v-3.5z" fill="currentColor" stroke="none"/>
                            </svg>
                        </span>
                        <span class="erp-flyout-sep"></span>
                        <span class="erp-flyout-label">Advance Payment Management</span>
                    </a>
                    <a href="{{ route('advance-payments.register') }}" class="erp-flyout-item {{ request()->routeIs('advance-payments.register*') ? 'is-sub-active' : '' }}">
                        <span class="erp-flyout-ico">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V2.5h6V4"/><path d="M8 10l1.2 1.2 2-2M13 10.5h3.5M8 15l1.2 1.2 2-2M13 15.5h3.5"/>
                            </svg>
                        </span>
                        <span class="erp-flyout-sep"></span>
                        <span class="erp-flyout-label">Advance Register</span>
                    </a>
                    <a href="{{ route('advance-payments.ledger') }}" class="erp-flyout-item {{ request()->routeIs('advance-payments.ledger*') ? 'is-sub-active' : '' }}">
                        <span class="erp-flyout-ico">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round">
                                <path d="M12 5.5c-2.2-1.5-5.5-1.5-8.5-.5v13.5c3-1 6.3-1 8.5.5M12 5.5c2.2-1.5 5.5-1.5 8.5-.5v13.5c-3-1-6.3-1-8.5.5M12 5.5V19"/><path d="M6 9h3.5M6 12h3.5M14.5 9H18M14.5 12H18" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <span class="erp-flyout-sep"></span>
                        <span class="erp-flyout-label">Ledger</span>
                    </a>
                    <a href="{{ route('advance-payments.receive-payment') }}" class="erp-flyout-item {{ request()->routeIs('advance-payments.receive-payment*') ? 'is-sub-active' : '' }}">
                        <span class="erp-flyout-ico">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                <circle cx="14.5" cy="7.5" r="4.5" fill="#E0F2FE"/><text x="14.5" y="9.2" text-anchor="middle" font-size="5.5" font-weight="900" fill="currentColor" stroke="none">Rs</text><path d="M3 15.5h4.5l4 1.8h6a1.5 1.5 0 0 1 0 3H9.5l-4-1.3H3v-3.5z" fill="currentColor" stroke="none"/>
                            </svg>
                        </span>
                        <span class="erp-flyout-sep"></span>
                        <span class="erp-flyout-label">Received Payment</span>
                    </a>
                    <a href="{{ route('advance-payments.history') }}" class="erp-flyout-item {{ request()->routeIs('advance-payments.history*') ? 'is-sub-active' : '' }}">
                        <span class="erp-flyout-ico">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 11a8 8 0 0 0-14.5-4.5M4 4v3.5h3.5M4 13a8 8 0 0 0 14.5 4.5M20 20v-3.5h-3.5"/><ellipse cx="12" cy="10" rx="3.2" ry="1.3" fill="currentColor" stroke="none"/><path d="M8.8 12.2v1.6c0 .7 1.4 1.3 3.2 1.3s3.2-.6 3.2-1.3v-1.6" stroke-width="1.8"/>
                            </svg>
                        </span>
                        <span class="erp-flyout-sep"></span>
                        <span class="erp-flyout-label">Transaction History</span>
                    </a>
                </div>
                </div>
            </template>
        @endif

        {{-- 7. SYSTEM SETTINGS POPOVER --}}
        <template x-if="openGroup === 'settings'">
            <div data-flyout="settings"
                 class="erp-flyout-card no-print print:hidden"
                 :style="{ top: flyoutTop + 'px', left: flyoutLeft, right: flyoutRight }">
            <div class="erp-flyout-head">
                <svg class="erp-flyout-waves" viewBox="0 0 220 64" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M55,64 C115,38 155,14 220,0 L220,64 Z" fill="#0EA5E9" fill-opacity="0.32"/>
                    <path d="M105,64 C150,42 185,20 220,10 L220,64 Z" fill="#38BDF8" fill-opacity="0.26"/>
                </svg>
                <div class="erp-flyout-head-left">
                    <span class="erp-flyout-head-ico">
                        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/>
                        </svg>
                    </span>
                    <span class="erp-flyout-head-title">System Settings</span>
                </div>
                <button type="button" @click="closeFlyout()" class="erp-flyout-close" aria-label="Close menu">&times;</button>
            </div>
            <div class="erp-flyout-body">
                @if($sbCanColorTheme || ($sbUser && $sbUser->isAdmin()))
                    <a href="{{ route('settings.color-theme') }}"
                       class="erp-flyout-item {{ request()->routeIs('settings.color-theme*') ? 'is-sub-active' : '' }}"
                       @if(!$sbCanColorTheme) style="opacity:0.72;" title="Frozen for 2nd Admin unless allowed by Primary System Admin" @endif>
                        <span class="erp-flyout-ico">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 3a9 9 0 0 0 0 18 2 2 0 0 0 2-2v-1a1.5 1.5 0 0 1 1.5-1.5H17a4 4 0 0 0 4-4A9 9 0 0 0 12 3z"/><circle cx="7.5" cy="10.5" r="1.2" fill="currentColor"/><circle cx="11" cy="7.5" r="1.2" fill="currentColor"/><circle cx="15.5" cy="8.5" r="1.2" fill="currentColor"/>
                            </svg>
                        </span>
                        <span class="erp-flyout-sep"></span>
                        <span class="erp-flyout-label">Color Theme Setting</span>
                        @if(!$sbCanColorTheme)
                            <i class="fa-solid fa-lock text-xs text-amber-600 ml-auto shrink-0"></i>
                        @endif
                    </a>
                @endif
                @if($sbCanFontSystem || ($sbUser && $sbUser->isAdmin()))
                    <a href="{{ route('settings.font-system') }}"
                       class="erp-flyout-item {{ request()->routeIs('settings.font-system*') ? 'is-sub-active' : '' }}"
                       @if(!$sbCanFontSystem) style="opacity:0.72;" title="Frozen for 2nd Admin unless allowed by Primary System Admin" @endif>
                        <span class="erp-flyout-ico">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor">
                                <text x="12" y="16.5" text-anchor="middle" font-size="13.5" font-weight="900">Aa</text>
                            </svg>
                        </span>
                        <span class="erp-flyout-sep"></span>
                        <span class="erp-flyout-label">Font System Setting</span>
                        @if(!$sbCanFontSystem)
                            <i class="fa-solid fa-lock text-xs text-amber-600 ml-auto shrink-0"></i>
                        @endif
                    </a>
                @endif
                @if($sbCanBackup)
                    <a href="{{ route('system.backup.index') }}" class="erp-flyout-item {{ request()->routeIs('system.backup.*') ? 'is-sub-active' : '' }}">
                        <span class="erp-flyout-ico">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <ellipse cx="12" cy="6" rx="7" ry="2.6"/><path d="M5 6v6c0 1.4 3.1 2.6 7 2.6s7-1.2 7-2.6V6M5 12v6c0 1.4 3.1 2.6 7 2.6s7-1.2 7-2.6v-6"/>
                            </svg>
                        </span>
                        <span class="erp-flyout-sep"></span>
                        <span class="erp-flyout-label">Complete Data Backup</span>
                    </a>
                @endif
                @if($sbCanCompanyProfile)
                    <a href="{{ route('company.profile') }}" class="erp-flyout-item {{ request()->routeIs('company.profile') ? 'is-sub-active' : '' }}">
                        <span class="erp-flyout-ico">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round">
                                <path d="M12 2l7 3v6c0 5-3 9.2-7 11-4-1.8-7-6-7-11V5l7-3z"/><path d="M9 12h6M12 9v6"/>
                            </svg>
                        </span>
                        <span class="erp-flyout-sep"></span>
                        <span class="erp-flyout-label">Company Profile</span>
                    </a>
                @endif
                <a href="{{ route('profile.edit') }}" class="erp-flyout-item {{ request()->routeIs('profile.*') ? 'is-sub-active' : '' }}">
                    <span class="erp-flyout-ico">
                        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="4" y="3" width="16" height="18" rx="2"/><circle cx="12" cy="9.5" r="2.5"/><path d="M8 17c.8-2 2.2-3 4-3s3.2 1 4 3" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="erp-flyout-sep"></span>
                    <span class="erp-flyout-label">My Profile Overview</span>
                </a>
            </div>
            </div>
        </template>
    @endauth
</div>

<script>
    function erpSidebarFlyout() {
        return {
            openGroup: '',
            flyoutTop: 90,
            flyoutLeft: '280px',
            flyoutRight: 'auto',
            lastTriggerEl: null,

            init() {
                window.addEventListener('resize', () => {
                    if (this.openGroup && this.lastTriggerEl) {
                        this.positionFlyout(this.openGroup, this.lastTriggerEl);
                    }
                });
            },

            toggleFlyout(groupKey, triggerEl) {
                if (this.openGroup === groupKey) {
                    this.closeFlyout();
                    return;
                }
                const aside = this.$refs.sidebarAside;
                const asideRect = aside ? aside.getBoundingClientRect() : { right: 268 };
                const btnRect = triggerEl ? triggerEl.getBoundingClientRect() : { top: 120 };
                this.flyoutTop = Math.max(76, Math.round(btnRect.top - 90));
                if (window.innerWidth < 1024) {
                    this.flyoutLeft = '12px';
                    this.flyoutRight = '12px';
                } else {
                    this.flyoutLeft = Math.round(asideRect.right + 12) + 'px';
                    this.flyoutRight = 'auto';
                }
                this.openGroup = groupKey;
                this.lastTriggerEl = triggerEl;
                this.$nextTick(() => this.positionFlyout(groupKey, triggerEl));
            },

            positionFlyout(groupKey, triggerEl) {
                const panel = document.querySelector('[data-flyout="' + groupKey + '"]');
                const aside = this.$refs.sidebarAside;
                if (!panel || !aside || !triggerEl) return;

                const asideRect = aside.getBoundingClientRect();
                const btnRect = triggerEl.getBoundingClientRect();
                const panelHeight = panel.offsetHeight || 260;

                let topPos = Math.max(76, btnRect.top - 14);
                const maxTop = Math.max(76, window.innerHeight - panelHeight - 16);
                if (topPos > maxTop) topPos = maxTop;

                this.flyoutTop = Math.round(topPos);
                if (window.innerWidth < 1024) {
                    this.flyoutLeft = '12px';
                    this.flyoutRight = '12px';
                } else {
                    this.flyoutLeft = Math.round(asideRect.right + 12) + 'px';
                    this.flyoutRight = 'auto';
                }
            },

            handleWindowClick(event) {
                if (!this.openGroup) return;
                if (this.$refs.sidebarAside && this.$refs.sidebarAside.contains(event.target)) return;
                const activePanel = document.querySelector('[data-flyout="' + this.openGroup + '"]');
                if (activePanel && activePanel.contains(event.target)) return;
                this.closeFlyout();
            },

            closeFlyout() {
                this.openGroup = '';
            },
        };
    }
</script>
