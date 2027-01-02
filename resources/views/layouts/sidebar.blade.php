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
    $sbCanPopupLanguage = $sbUser && ($sbUser->isAdmin() || $sbUser->hasPermission('settings.popup_language'));
    $sbCanEmailSmtp = $sbUser && ($sbUser->isAdmin() || $sbUser->hasPermission('settings.email_smtp'));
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

        <!-- Al-Madina Corporate Building Fade Layer at Bottom of Sidebar -->
        <div class="erp-sidebar-skyline" x-show="!sidebarCollapsed" aria-hidden="true">
            <img src="{{ asset('images/almadina-building.jpg') }}" alt="Al-Madina Enterprises">
        </div>

        <div class="erp-sidebar-scroll">
            @auth
                <!-- 1. Dashboard -->
                <a href="{{ route('dashboard') }}"
                   title="Dashboard"
                   class="erp-nav-item {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                    <span class="erp-nav-ico"><x-master-icon type="dashboard" :size="28" /></span>
                    <span class="erp-nav-label">Dashboard</span>
                </a>

                <!-- 2. Tender Management -->
                @if($sbTendersAny)
                    <button type="button"
                            title="Tender Management"
                            @click.stop="toggleFlyout('tender', $el)"
                            :class="{ 'is-flyout-open': openGroup === 'tender' }"
                            class="erp-nav-item {{ $activeTenderGroup ? 'is-active' : '' }}">
                        <span class="erp-nav-ico"><x-master-icon type="tender_register" :size="28" /></span>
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
                        <span class="erp-nav-ico"><x-master-icon type="epads_records" :size="28" /></span>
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
                        <span class="erp-nav-ico"><x-master-icon type="billing_wallet" :size="28" /></span>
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
                        <span class="erp-nav-ico"><x-master-icon type="budget_finance" :size="28" /></span>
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
                        <span class="erp-nav-ico"><x-master-icon type="fuel_settings" :size="28" /></span>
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
                        <span class="erp-nav-ico"><x-master-icon type="advance_payment" :size="28" /></span>
                        <span class="erp-nav-label">Advance Payment</span>
                        <i class="fa-solid fa-chevron-right erp-nav-chev" :style="openGroup === 'advance' ? 'transform:translateX(2px);color:#fff;' : ''"></i>
                    </button>
                @endif

                <!-- 8. To-Do List -->
                @if($sbTodos)
                    <a href="{{ route('todos.index') }}"
                       title="To-Do List"
                       class="erp-nav-item {{ request()->routeIs('todos.*') ? 'is-active' : '' }}">
                        <span class="erp-nav-ico"><x-master-icon type="todos" :size="28" /></span>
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
                    <span class="erp-nav-ico"><x-master-icon type="system_settings" :size="28" /></span>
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
                            <i class="fa-solid fa-file-contract" aria-hidden="true"></i>
                        </span>
                        <span class="erp-flyout-head-title">Tender Management</span>
                    </div>
                    <button type="button" @click="closeFlyout()" class="erp-flyout-close" aria-label="Close menu"><svg width="11" height="11" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M2.5 2.5L9.5 9.5M9.5 2.5L2.5 9.5" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"/></svg></button>
                </div>
                <div class="erp-flyout-body">
                    @if($sbTendersCreate)
                        <a href="{{ route('tenders.create') }}" class="erp-flyout-item {{ request()->routeIs('tenders.create') && request('type') !== 'epad' ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <i class="fa-solid fa-circle-plus" aria-hidden="true"></i>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Create New Tender</span>
                        </a>
                    @endif
                    @if($sbTendersView)
                        <a href="{{ route('tenders.index') }}" class="erp-flyout-item {{ request()->routeIs('tenders.index') && request('tender_type') !== 'epad' ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <i class="fa-solid fa-clipboard-list" aria-hidden="true"></i>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Tender Register</span>
                        </a>
                        <a href="{{ route('tenders.reports') }}" class="erp-flyout-item {{ request()->routeIs('tenders.reports') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <i class="fa-solid fa-file-signature" aria-hidden="true"></i>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Tender &amp; Contract Management</span>
                        </a>
                    @endif
                    @if($sbTsp)
                        <a href="{{ route('tsp.dashboard') }}" class="erp-flyout-item {{ request()->routeIs('tsp.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>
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
                            <i class="fa-solid fa-desktop" aria-hidden="true"></i>
                        </span>
                        <span class="erp-flyout-head-title">e-PADS 2.0 Management</span>
                    </div>
                    <button type="button" @click="closeFlyout()" class="erp-flyout-close" aria-label="Close menu"><svg width="11" height="11" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M2.5 2.5L9.5 9.5M9.5 2.5L2.5 9.5" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"/></svg></button>
                </div>
                <div class="erp-flyout-body">
                    @if($sbEpadsManage)
                        <a href="{{ route('epads.create') }}" class="erp-flyout-item {{ request()->routeIs('epads.create') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <i class="fa-solid fa-circle-plus" aria-hidden="true"></i>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Create e-PADS</span>
                        </a>
                    @endif
                    <a href="{{ route('epads.index') }}" class="erp-flyout-item {{ request()->routeIs('epads.index') || request()->routeIs('epads.reports') || request()->routeIs('epads.show') || request()->routeIs('epads.edit') ? 'is-sub-active' : '' }}">
                        <span class="erp-flyout-ico">
                            <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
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
                            <i class="fa-solid fa-wallet" aria-hidden="true"></i>
                        </span>
                        <span class="erp-flyout-head-title">Billing &amp; Cheques</span>
                    </div>
                    <button type="button" @click="closeFlyout()" class="erp-flyout-close" aria-label="Close menu"><svg width="11" height="11" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M2.5 2.5L9.5 9.5M9.5 2.5L2.5 9.5" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"/></svg></button>
                </div>
                <div class="erp-flyout-body is-compact">
                    @if($sbBillsCreate)
                        <a href="{{ route('bills.create') }}" class="erp-flyout-item {{ request()->routeIs('bills.create') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <i class="fa-solid fa-file-invoice-dollar" aria-hidden="true"></i>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Create New Bill</span>
                        </a>
                    @endif
                    @if($sbPolCreate)
                        <a href="{{ route('bills.create-pol') }}" class="erp-flyout-item {{ request()->routeIs('bills.create-pol') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <i class="fa-solid fa-gas-pump" aria-hidden="true"></i>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Create New POL Bill</span>
                        </a>
                    @endif
                    @if($sbBillsView)
                        <a href="{{ route('bills.daily-report') }}" class="erp-flyout-item {{ request()->routeIs('bills.daily-report*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <i class="fa-solid fa-chart-column" aria-hidden="true"></i>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Daily Billing Report</span>
                        </a>
                        <a href="{{ route('bills.ready-to-print') }}" class="erp-flyout-item {{ request()->routeIs('bills.ready-to-print*') || request()->routeIs('bills.bulk-print') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <i class="fa-solid fa-print" aria-hidden="true"></i>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Ready To Print Invoice &amp; Bill Queue</span>
                        </a>
                    @endif
                    @if($sbFuelRates)
                        <a href="{{ route('fuel-rates.index') }}" class="erp-flyout-item {{ request()->routeIs('fuel-rates.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <i class="fa-solid fa-gauge-high" aria-hidden="true"></i>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Daily Fuel Rates</span>
                        </a>
                    @endif
                    @if($sbCheques)
                        <a href="{{ route('cheques.index') }}" class="erp-flyout-item {{ request()->routeIs('cheques.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <i class="fa-solid fa-money-check-dollar" aria-hidden="true"></i>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Cheque Details</span>
                        </a>
                    @endif
                    @if($sbDepts)
                        <a href="{{ route('departments.index') }}" class="erp-flyout-item {{ request()->routeIs('departments.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <i class="fa-solid fa-building" aria-hidden="true"></i>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Create Departments &amp; Cost Centre</span>
                        </a>
                    @endif
                    @if($sbProducts)
                        <a href="{{ route('products.index') }}" class="erp-flyout-item {{ request()->routeIs('products.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <i class="fa-solid fa-boxes-stacked" aria-hidden="true"></i>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Product &amp; Item Catalogue</span>
                        </a>
                    @endif
                    @if($sbBillingLedger)
                        <a href="{{ route('department-billing-ledger.index') }}" class="erp-flyout-item {{ request()->routeIs('department-billing-ledger.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <i class="fa-solid fa-book-open" aria-hidden="true"></i>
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
                            <i class="fa-solid fa-coins" aria-hidden="true"></i>
                        </span>
                        <span class="erp-flyout-head-title">Budget &amp; Finance</span>
                    </div>
                    <button type="button" @click="closeFlyout()" class="erp-flyout-close" aria-label="Close menu"><svg width="11" height="11" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M2.5 2.5L9.5 9.5M9.5 2.5L2.5 9.5" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"/></svg></button>
                </div>
                <div class="erp-flyout-body">
                    @if($sbDepts)
                        <a href="{{ route('department-budgets.index') }}" class="erp-flyout-item {{ request()->routeIs('department-budgets.*') || request()->routeIs('releases.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <i class="fa-solid fa-sack-dollar" aria-hidden="true"></i>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Department Budget Allocations</span>
                        </a>
                    @endif
                    @if($sbExpenses)
                        <a href="{{ route('expenses.module.dashboard') }}" class="erp-flyout-item {{ request()->routeIs('expenses.module.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <i class="fa-solid fa-receipt" aria-hidden="true"></i>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Operational Expenses</span>
                        </a>
                    @endif
                    @if($sbBanks)
                        <a href="{{ route('banks.index') }}" class="erp-flyout-item {{ request()->routeIs('banks.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <i class="fa-solid fa-building-columns" aria-hidden="true"></i>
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
                            <i class="fa-solid fa-gear" aria-hidden="true"></i>
                        </span>
                        <span class="erp-flyout-head-title">Master Data Management</span>
                    </div>
                    <button type="button" @click="closeFlyout()" class="erp-flyout-close" aria-label="Close menu"><svg width="11" height="11" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M2.5 2.5L9.5 9.5M9.5 2.5L2.5 9.5" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"/></svg></button>
                </div>
                <div class="erp-flyout-body">
                    @if($sbCompanies)
                        <a href="{{ route('companies.index') }}" class="erp-flyout-item {{ request()->routeIs('companies.index') || request()->routeIs('companies.invoice-gallery') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <i class="fa-solid fa-city" aria-hidden="true"></i>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Bidding Companies</span>
                        </a>
                    @endif
                    @if($sbLetterheads)
                        <a href="{{ route('companies.letterheads') }}" class="erp-flyout-item {{ request()->routeIs('companies.letterhead*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <i class="fa-solid fa-stamp" aria-hidden="true"></i>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Official Letter Heads</span>
                        </a>
                    @endif
                    @if($sbBillSerials)
                        <a href="{{ route('bill-serials.index') }}" class="erp-flyout-item {{ request()->routeIs('bill-serials.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <i class="fa-solid fa-list-ol" aria-hidden="true"></i>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Invoice Number Management</span>
                        </a>
                    @endif
                    @if($sbUsers)
                        <a href="{{ route('users.index') }}" class="erp-flyout-item {{ request()->routeIs('users.*') || request()->routeIs('roles.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <i class="fa-solid fa-users-gear" aria-hidden="true"></i>
                            </span>
                            <span class="erp-flyout-sep"></span>
                            <span class="erp-flyout-label">Users &amp; Permissions</span>
                        </a>
                    @endif
                    @if($sbActivityLogs)
                        <a href="{{ route('activity-logs.index') }}" class="erp-flyout-item {{ request()->routeIs('activity-logs.*') ? 'is-sub-active' : '' }}">
                            <span class="erp-flyout-ico">
                                <i class="fa-solid fa-clipboard-check" aria-hidden="true"></i>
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
                            <i class="fa-solid fa-hand-holding-dollar" aria-hidden="true"></i>
                        </span>
                        <span class="erp-flyout-head-title">Advance Payment</span>
                    </div>
                    <button type="button" @click="closeFlyout()" class="erp-flyout-close" aria-label="Close menu"><svg width="11" height="11" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M2.5 2.5L9.5 9.5M9.5 2.5L2.5 9.5" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"/></svg></button>
                </div>
                <div class="erp-flyout-body">
                    <a href="{{ route('advance-payments.dashboard') }}" class="erp-flyout-item {{ request()->routeIs('advance-payments.dashboard') ? 'is-sub-active' : '' }}">
                        <span class="erp-flyout-ico">
                            <i class="fa-solid fa-coins" aria-hidden="true"></i>
                        </span>
                        <span class="erp-flyout-sep"></span>
                        <span class="erp-flyout-label">Advance Payment Management</span>
                    </a>
                    <a href="{{ route('advance-payments.register') }}" class="erp-flyout-item {{ request()->routeIs('advance-payments.register*') ? 'is-sub-active' : '' }}">
                        <span class="erp-flyout-ico">
                            <i class="fa-solid fa-clipboard-check" aria-hidden="true"></i>
                        </span>
                        <span class="erp-flyout-sep"></span>
                        <span class="erp-flyout-label">Advance Register</span>
                    </a>
                    <a href="{{ route('advance-payments.ledger') }}" class="erp-flyout-item {{ request()->routeIs('advance-payments.ledger*') ? 'is-sub-active' : '' }}">
                        <span class="erp-flyout-ico">
                            <i class="fa-solid fa-book" aria-hidden="true"></i>
                        </span>
                        <span class="erp-flyout-sep"></span>
                        <span class="erp-flyout-label">Ledger</span>
                    </a>
                    <a href="{{ route('advance-payments.receive-payment') }}" class="erp-flyout-item {{ request()->routeIs('advance-payments.receive-payment*') ? 'is-sub-active' : '' }}">
                        <span class="erp-flyout-ico">
                            <i class="fa-solid fa-hand-holding-dollar" aria-hidden="true"></i>
                        </span>
                        <span class="erp-flyout-sep"></span>
                        <span class="erp-flyout-label">Received Payment</span>
                    </a>
                    <a href="{{ route('advance-payments.history') }}" class="erp-flyout-item {{ request()->routeIs('advance-payments.history*') ? 'is-sub-active' : '' }}">
                        <span class="erp-flyout-ico">
                            <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>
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
                        <i class="fa-solid fa-sliders" aria-hidden="true"></i>
                    </span>
                    <span class="erp-flyout-head-title">System Settings</span>
                </div>
                <button type="button" @click="closeFlyout()" class="erp-flyout-close" aria-label="Close menu"><svg width="11" height="11" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M2.5 2.5L9.5 9.5M9.5 2.5L2.5 9.5" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"/></svg></button>
            </div>
            <div class="erp-flyout-body">
                @if($sbCanColorTheme || ($sbUser && $sbUser->isAdmin()))
                    <a href="{{ route('settings.color-theme') }}"
                       class="erp-flyout-item {{ request()->routeIs('settings.color-theme*') ? 'is-sub-active' : '' }}"
                       @if(!$sbCanColorTheme) style="opacity:0.72;" title="Frozen for 2nd Admin unless allowed by Primary System Admin" @endif>
                        <span class="erp-flyout-ico">
                            <i class="fa-solid fa-palette" aria-hidden="true"></i>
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
                            <i class="fa-solid fa-font" aria-hidden="true"></i>
                        </span>
                        <span class="erp-flyout-sep"></span>
                        <span class="erp-flyout-label">Font System Setting</span>
                        @if(!$sbCanFontSystem)
                            <i class="fa-solid fa-lock text-xs text-amber-600 ml-auto shrink-0"></i>
                        @endif
                    </a>
                @endif
                @if($sbCanPopupLanguage)
                    <a href="{{ route('settings.popup-language') }}" class="erp-flyout-item {{ request()->routeIs('settings.popup-language*') ? 'is-sub-active' : '' }}">
                        <span class="erp-flyout-ico">
                            <i class="fa-solid fa-language" aria-hidden="true"></i>
                        </span>
                        <span class="erp-flyout-sep"></span>
                        <span class="erp-flyout-label">Popup Language Setting</span>
                    </a>
                @endif
                @if($sbCanEmailSmtp)
                    <a href="{{ route('settings.email-smtp') }}" class="erp-flyout-item {{ request()->routeIs('settings.email-smtp*') ? 'is-sub-active' : '' }}">
                        <span class="erp-flyout-ico">
                            <i class="fa-solid fa-envelope-circle-check" aria-hidden="true"></i>
                        </span>
                        <span class="erp-flyout-sep"></span>
                        <span class="erp-flyout-label">Email &amp; SMTP Setting</span>
                    </a>
                @endif
                @if(($sbUser && ($sbUser->isAdmin() || $sbUser->hasPermission('settings.dashboard_widgets'))))
                    <a href="{{ route('settings.dashboard-widgets') }}" class="erp-flyout-item {{ request()->routeIs('settings.dashboard-widgets*') ? 'is-sub-active' : '' }}">
                        <span class="erp-flyout-ico">
                            <i class="fa-solid fa-table-cells-large" aria-hidden="true"></i>
                        </span>
                        <span class="erp-flyout-sep"></span>
                        <span class="erp-flyout-label">Dashboard Widgets Setup</span>
                    </a>
                @endif
                @if($sbCanBackup)
                    <a href="{{ route('system.backup.index') }}" class="erp-flyout-item {{ request()->routeIs('system.backup.*') ? 'is-sub-active' : '' }}">
                        <span class="erp-flyout-ico">
                            <i class="fa-solid fa-database" aria-hidden="true"></i>
                        </span>
                        <span class="erp-flyout-sep"></span>
                        <span class="erp-flyout-label">Complete Data Backup</span>
                    </a>
                @endif
                @if($sbCanCompanyProfile)
                    <a href="{{ route('company.profile') }}" class="erp-flyout-item {{ request()->routeIs('company.profile') ? 'is-sub-active' : '' }}">
                        <span class="erp-flyout-ico">
                            <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                        </span>
                        <span class="erp-flyout-sep"></span>
                        <span class="erp-flyout-label">Company Profile</span>
                    </a>
                @endif
                <a href="{{ route('profile.edit') }}" class="erp-flyout-item {{ request()->routeIs('profile.*') ? 'is-sub-active' : '' }}">
                    <span class="erp-flyout-ico">
                        <i class="fa-solid fa-id-card" aria-hidden="true"></i>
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
