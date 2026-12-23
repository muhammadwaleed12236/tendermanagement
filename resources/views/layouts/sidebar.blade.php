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
    $sbSystemSettings = $sbUser && $sbUser->hasAnyPermission(['settings.color_theme', 'settings.font_system', 'settings.backup', 'users.manage']);
    $sbCanColorTheme = $sbUser && $sbUser->hasPermission('settings.color_theme');
    $sbCanFontSystem = $sbUser && $sbUser->hasPermission('settings.font_system');
    $sbCanBackup = $sbUser && $sbUser->hasPermission('settings.backup');
    $sbCanCompanyProfile = $sbUser && $sbUser->hasPermission('company.profile');

    $activeTenderGroup = (request()->routeIs('tenders.*') && request('tender_type') !== 'epad' && request('type') !== 'epad') || request()->routeIs('tsp.*');
    $activeEpadsGroup = request()->routeIs('epads.*');
    $activeBillingGroup = request()->routeIs('bills.*') || request()->routeIs('fuel-rates.*') || request()->routeIs('cheques.*') || request()->routeIs('departments.*') || request()->routeIs('products.*') || request()->routeIs('department-billing-ledger.*');
    $activeBudgetGroup = request()->routeIs('department-budgets.*') || request()->routeIs('releases.*') || request()->routeIs('expenses.module.*') || request()->routeIs('banks.*') || request()->routeIs('finance.*');
    $activeMasterGroup = request()->routeIs('companies.*') || request()->routeIs('bill-serials.*') || request()->routeIs('users.*') || request()->routeIs('roles.*') || request()->routeIs('activity-logs.*');
    $activeSettingsGroup = request()->routeIs('settings.*') || request()->routeIs('system.backup.*') || request()->routeIs('company.profile') || request()->routeIs('profile.*');

    $defaultAccordion = match (true) {
        $activeTenderGroup => 'tender',
        $activeEpadsGroup => 'epads',
        $activeBillingGroup => 'billing',
        $activeBudgetGroup => 'budget',
        $activeMasterGroup => 'master',
        $activeSettingsGroup => 'settings',
        default => '',
    };
@endphp

<!-- Mobile Sidebar Backdrop -->
<div x-show="sidebarOpen"
     @click="sidebarOpen = false"
     class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px] z-40 lg:hidden no-print print:hidden"
     style="display:none;"></div>

<!-- Left Vertical Navigation Sidebar -->
<aside class="erp-sidebar no-print print:hidden"
       :class="{ 'is-collapsed': sidebarCollapsed, 'is-mobile-open': sidebarOpen }"
       x-data="{ openGroup: '{{ $defaultAccordion }}' }">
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
                <div class="erp-nav-group">
                    <button type="button"
                            title="Tender Management"
                            @click="if (sidebarCollapsed) { sidebarCollapsed = false; localStorage.setItem('erp_sidebar_collapsed', '0'); openGroup = 'tender'; } else { openGroup = (openGroup === 'tender' ? '' : 'tender'); }"
                            class="erp-nav-item {{ $activeTenderGroup ? 'is-active' : '' }}">
                        <span class="erp-nav-ico"><i class="fa-solid fa-file-contract"></i></span>
                        <span class="erp-nav-label">Tender Management</span>
                        <i class="fa-solid fa-caret-right erp-nav-chev" :class="{ 'is-open': openGroup === 'tender' }"></i>
                    </button>

                    <div class="erp-subnav" x-show="openGroup === 'tender' && !sidebarCollapsed" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" style="{{ $activeTenderGroup ? '' : 'display:none;' }}">
                        @if($sbTendersCreate)
                            <a href="{{ route('tenders.create') }}" class="erp-sub-item {{ request()->routeIs('tenders.create') && request('type') !== 'epad' ? 'is-sub-active' : '' }}">
                                <i class="fa-solid fa-plus"></i>
                                <span>+ Create New Tender</span>
                            </a>
                        @endif
                        @if($sbTendersView)
                            <a href="{{ route('tenders.index') }}" class="erp-sub-item {{ request()->routeIs('tenders.index') && request('tender_type') !== 'epad' ? 'is-sub-active' : '' }}">
                                <i class="fa-solid fa-clipboard-list"></i>
                                <span>Tender Register</span>
                            </a>
                            <a href="{{ route('tenders.reports') }}" class="erp-sub-item {{ request()->routeIs('tenders.reports') ? 'is-sub-active' : '' }}">
                                <i class="fa-solid fa-award"></i>
                                <span>Tender &amp; Contract Mgmt</span>
                            </a>
                        @endif
                        @if($sbTsp)
                            <a href="{{ route('tsp.dashboard') }}" class="erp-sub-item {{ request()->routeIs('tsp.*') ? 'is-sub-active' : '' }}">
                                <i class="fa-solid fa-cart-shopping"></i>
                                <span>Tender Sales &amp; Purchase</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            <!-- 3. EPADS 2.0 Management -->
            @if($sbEpadsView)
                <div class="erp-nav-group">
                    <button type="button"
                            title="EPADS 2.0 Management"
                            @click="if (sidebarCollapsed) { sidebarCollapsed = false; localStorage.setItem('erp_sidebar_collapsed', '0'); openGroup = 'epads'; } else { openGroup = (openGroup === 'epads' ? '' : 'epads'); }"
                            class="erp-nav-item {{ $activeEpadsGroup ? 'is-active' : '' }}">
                        <span class="erp-nav-ico"><i class="fa-solid fa-laptop-code"></i></span>
                        <span class="erp-nav-label">EPADS 2.0 Management</span>
                        <span class="erp-nav-pill is-rose">EPAD</span>
                        <i class="fa-solid fa-caret-right erp-nav-chev" :class="{ 'is-open': openGroup === 'epads' }"></i>
                    </button>

                    <div class="erp-subnav" x-show="openGroup === 'epads' && !sidebarCollapsed" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" style="{{ $activeEpadsGroup ? '' : 'display:none;' }}">
                        @if($sbEpadsManage)
                            <a href="{{ route('epads.create') }}" class="erp-sub-item {{ request()->routeIs('epads.create') ? 'is-sub-active' : '' }}">
                                <i class="fa-solid fa-plus"></i>
                                <span>Create EPADS</span>
                            </a>
                        @endif
                        <a href="{{ route('epads.index') }}" class="erp-sub-item {{ request()->routeIs('epads.index') || request()->routeIs('epads.reports') || request()->routeIs('epads.show') || request()->routeIs('epads.edit') ? 'is-sub-active' : '' }}">
                            <i class="fa-solid fa-folder-open"></i>
                            <span>EPADS Records &amp; Reports</span>
                        </a>
                    </div>
                </div>
            @endif

            <!-- 4. Billing & Cheques -->
            @if($sbBillingAny)
                <div class="erp-nav-group">
                    <button type="button"
                            title="Billing & Cheques"
                            @click="if (sidebarCollapsed) { sidebarCollapsed = false; localStorage.setItem('erp_sidebar_collapsed', '0'); openGroup = 'billing'; } else { openGroup = (openGroup === 'billing' ? '' : 'billing'); }"
                            class="erp-nav-item {{ $activeBillingGroup ? 'is-active' : '' }}">
                        <span class="erp-nav-ico"><i class="fa-solid fa-file-invoice-dollar"></i></span>
                        <span class="erp-nav-label">Billing &amp; Cheques</span>
                        <i class="fa-solid fa-caret-right erp-nav-chev" :class="{ 'is-open': openGroup === 'billing' }"></i>
                    </button>

                    <div class="erp-subnav" x-show="openGroup === 'billing' && !sidebarCollapsed" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" style="{{ $activeBillingGroup ? '' : 'display:none;' }}">
                        @if($sbBillsCreate)
                            <a href="{{ route('bills.create') }}" class="erp-sub-item {{ request()->routeIs('bills.create') ? 'is-sub-active' : '' }}">
                                <i class="fa-solid fa-plus"></i>
                                <span>Create New Bill</span>
                            </a>
                        @endif
                        @if($sbPolCreate)
                            <a href="{{ route('bills.create-pol') }}" class="erp-sub-item {{ request()->routeIs('bills.create-pol') ? 'is-sub-active' : '' }}">
                                <i class="fa-solid fa-gas-pump"></i>
                                <span>Create New POL Bill</span>
                            </a>
                        @endif
                        @if($sbBillsView)
                            <a href="{{ route('bills.daily-report') }}" class="erp-sub-item {{ request()->routeIs('bills.daily-report*') ? 'is-sub-active' : '' }}">
                                <i class="fa-solid fa-chart-line"></i>
                                <span>Daily Billing Report</span>
                            </a>
                            <a href="{{ route('bills.ready-to-print') }}" class="erp-sub-item {{ request()->routeIs('bills.ready-to-print*') || request()->routeIs('bills.bulk-print') ? 'is-sub-active' : '' }}">
                                <i class="fa-solid fa-print"></i>
                                <span>Ready To Print Queue</span>
                            </a>
                        @endif
                        @if($sbFuelRates)
                            <a href="{{ route('fuel-rates.index') }}" class="erp-sub-item {{ request()->routeIs('fuel-rates.*') ? 'is-sub-active' : '' }}">
                                <i class="fa-solid fa-bolt"></i>
                                <span>Daily Fuel Rates</span>
                            </a>
                        @endif
                        @if($sbCheques)
                            <a href="{{ route('cheques.index') }}" class="erp-sub-item {{ request()->routeIs('cheques.*') ? 'is-sub-active' : '' }}">
                                <i class="fa-solid fa-money-check"></i>
                                <span>Cheque Details</span>
                            </a>
                        @endif
                        @if($sbDepts)
                            <a href="{{ route('departments.index') }}" class="erp-sub-item {{ request()->routeIs('departments.*') ? 'is-sub-active' : '' }}">
                                <i class="fa-solid fa-building-columns"></i>
                                <span>Departments &amp; Cost Centres</span>
                            </a>
                        @endif
                        @if($sbProducts)
                            <a href="{{ route('products.index') }}" class="erp-sub-item {{ request()->routeIs('products.*') ? 'is-sub-active' : '' }}">
                                <i class="fa-solid fa-cubes"></i>
                                <span>Product &amp; Item Catalog</span>
                            </a>
                        @endif
                        @if($sbBillingLedger)
                            <a href="{{ route('department-billing-ledger.index') }}" class="erp-sub-item {{ request()->routeIs('department-billing-ledger.*') ? 'is-sub-active' : '' }}">
                                <i class="fa-solid fa-book-open"></i>
                                <span>Department Billing Ledger</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            <!-- 5. Budget & Finance -->
            @if($sbBudgetAny)
                <div class="erp-nav-group">
                    <button type="button"
                            title="Budget & Finance"
                            @click="if (sidebarCollapsed) { sidebarCollapsed = false; localStorage.setItem('erp_sidebar_collapsed', '0'); openGroup = 'budget'; } else { openGroup = (openGroup === 'budget' ? '' : 'budget'); }"
                            class="erp-nav-item {{ $activeBudgetGroup ? 'is-active' : '' }}">
                        <span class="erp-nav-ico"><i class="fa-solid fa-coins"></i></span>
                        <span class="erp-nav-label">Budget &amp; Finance</span>
                        <i class="fa-solid fa-caret-right erp-nav-chev" :class="{ 'is-open': openGroup === 'budget' }"></i>
                    </button>

                    <div class="erp-subnav" x-show="openGroup === 'budget' && !sidebarCollapsed" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" style="{{ $activeBudgetGroup ? '' : 'display:none;' }}">
                        @if($sbDepts)
                            <a href="{{ route('department-budgets.index') }}" class="erp-sub-item {{ request()->routeIs('department-budgets.*') || request()->routeIs('releases.*') ? 'is-sub-active' : '' }}">
                                <i class="fa-solid fa-chart-pie"></i>
                                <span>Department Budget Allocations</span>
                            </a>
                        @endif
                        @if($sbExpenses)
                            <a href="{{ route('expenses.module.dashboard') }}" class="erp-sub-item {{ request()->routeIs('expenses.module.*') ? 'is-sub-active' : '' }}">
                                <i class="fa-solid fa-wallet"></i>
                                <span>Operational Expenses</span>
                            </a>
                        @endif
                        @if($sbBanks)
                            <a href="{{ route('banks.index') }}" class="erp-sub-item {{ request()->routeIs('banks.*') ? 'is-sub-active' : '' }}">
                                <i class="fa-solid fa-landmark"></i>
                                <span>Bank Accounts Details</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            <!-- 6. Master Data Management -->
            @if($sbMasterAny)
                <div class="erp-nav-group">
                    <button type="button"
                            title="Master Data Management"
                            @click="if (sidebarCollapsed) { sidebarCollapsed = false; localStorage.setItem('erp_sidebar_collapsed', '0'); openGroup = 'master'; } else { openGroup = (openGroup === 'master' ? '' : 'master'); }"
                            class="erp-nav-item {{ $activeMasterGroup ? 'is-active' : '' }}">
                        <span class="erp-nav-ico"><i class="fa-solid fa-database"></i></span>
                        <span class="erp-nav-label">Master Data Management</span>
                        <i class="fa-solid fa-caret-right erp-nav-chev" :class="{ 'is-open': openGroup === 'master' }"></i>
                    </button>

                    <div class="erp-subnav" x-show="openGroup === 'master' && !sidebarCollapsed" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" style="{{ $activeMasterGroup ? '' : 'display:none;' }}">
                        @if($sbCompanies)
                            <a href="{{ route('companies.index') }}" class="erp-sub-item {{ request()->routeIs('companies.index') || request()->routeIs('companies.invoice-gallery') ? 'is-sub-active' : '' }}">
                                <i class="fa-solid fa-building"></i>
                                <span>Bidding Companies</span>
                            </a>
                        @endif
                        @if($sbLetterheads)
                            <a href="{{ route('companies.letterheads') }}" class="erp-sub-item {{ request()->routeIs('companies.letterhead*') ? 'is-sub-active' : '' }}">
                                <i class="fa-solid fa-file-lines"></i>
                                <span>Official Letterheads</span>
                            </a>
                        @endif
                        @if($sbBillSerials)
                            <a href="{{ route('bill-serials.index') }}" class="erp-sub-item {{ request()->routeIs('bill-serials.*') ? 'is-sub-active' : '' }}">
                                <i class="fa-solid fa-hashtag"></i>
                                <span>Invoice Number Management</span>
                            </a>
                        @endif
                        @if($sbUsers)
                            <a href="{{ route('users.index') }}" class="erp-sub-item {{ request()->routeIs('users.*') || request()->routeIs('roles.*') ? 'is-sub-active' : '' }}">
                                <i class="fa-solid fa-users-gear"></i>
                                <span>Users &amp; Permissions</span>
                            </a>
                        @endif
                        @if($sbActivityLogs)
                            <a href="{{ route('activity-logs.index') }}" class="erp-sub-item {{ request()->routeIs('activity-logs.*') ? 'is-sub-active' : '' }}">
                                <i class="fa-solid fa-clock-rotate-left"></i>
                                <span>Users Activity Logs</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            <!-- 7. Advance Payment -->
            @if($sbAdvance)
                <a href="{{ route('advance-payments.dashboard') }}"
                   title="Advance Payment"
                   class="erp-nav-item {{ request()->routeIs('advance-payments.*') ? 'is-active' : '' }}">
                    <span class="erp-nav-ico"><i class="fa-solid fa-money-bill-transfer"></i></span>
                    <span class="erp-nav-label">Advance Payment</span>
                </a>
            @endif

            <!-- 8. To-Do List -->
            @if($sbTodos)
                <a href="{{ route('todos.index') }}"
                   title="To-Do List"
                   class="erp-nav-item {{ request()->routeIs('todos.*') ? 'is-active' : '' }}">
                    <span class="erp-nav-ico"><i class="fa-solid fa-list-check"></i></span>
                    <span class="erp-nav-label">To-Do List</span>
                    @if($sbPendingTodosCount > 0)
                        <span class="erp-nav-pill is-amber">{{ str_pad((string) $sbPendingTodosCount, 2, '0', STR_PAD_LEFT) }}</span>
                    @endif
                </a>
            @endif

            <!-- 9. System Settings & Profiles -->
            <div class="erp-nav-group">
                <button type="button"
                        title="Settings & Profiles"
                        @click="if (sidebarCollapsed) { sidebarCollapsed = false; localStorage.setItem('erp_sidebar_collapsed', '0'); openGroup = 'settings'; } else { openGroup = (openGroup === 'settings' ? '' : 'settings'); }"
                        class="erp-nav-item {{ $activeSettingsGroup ? 'is-active' : '' }}">
                    <span class="erp-nav-ico"><i class="fa-solid fa-sliders"></i></span>
                    <span class="erp-nav-label">System Settings</span>
                    <i class="fa-solid fa-caret-right erp-nav-chev" :class="{ 'is-open': openGroup === 'settings' }"></i>
                </button>

                <div class="erp-subnav" x-show="openGroup === 'settings' && !sidebarCollapsed" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" style="{{ $activeSettingsGroup ? '' : 'display:none;' }}">
                    @if($sbCanColorTheme || ($sbUser && $sbUser->isAdmin()))
                        <a href="{{ route('settings.color-theme') }}" class="erp-sub-item {{ request()->routeIs('settings.color-theme*') ? 'is-sub-active' : '' }}" @if(!$sbCanColorTheme) style="opacity:0.72;" title="Frozen for 2nd Admin unless allowed by Primary System Admin" @endif>
                            <i class="fa-solid fa-palette"></i>
                            <span>Color Theme Setting</span>
                            @if(!$sbCanColorTheme)
                                <i class="fa-solid fa-lock text-[10px] text-amber-300 ml-auto shrink-0"></i>
                            @endif
                        </a>
                    @endif
                    @if($sbCanFontSystem || ($sbUser && $sbUser->isAdmin()))
                        <a href="{{ route('settings.font-system') }}" class="erp-sub-item {{ request()->routeIs('settings.font-system*') ? 'is-sub-active' : '' }}" @if(!$sbCanFontSystem) style="opacity:0.72;" title="Frozen for 2nd Admin unless allowed by Primary System Admin" @endif>
                            <i class="fa-solid fa-font"></i>
                            <span>Font System Setting</span>
                            @if(!$sbCanFontSystem)
                                <i class="fa-solid fa-lock text-[10px] text-amber-300 ml-auto shrink-0"></i>
                            @endif
                        </a>
                    @endif
                    @if($sbCanBackup)
                        <a href="{{ route('system.backup.index') }}" class="erp-sub-item {{ request()->routeIs('system.backup.*') ? 'is-sub-active' : '' }}">
                            <i class="fa-solid fa-database"></i>
                            <span>Complete Data Backup</span>
                        </a>
                    @endif
                    @if($sbCanCompanyProfile)
                        <a href="{{ route('company.profile') }}" class="erp-sub-item {{ request()->routeIs('company.profile') ? 'is-sub-active' : '' }}">
                            <i class="fa-solid fa-building-shield"></i>
                            <span>Company Profile</span>
                        </a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="erp-sub-item {{ request()->routeIs('profile.*') ? 'is-sub-active' : '' }}">
                        <i class="fa-solid fa-id-badge"></i>
                        <span>My Profile Overview</span>
                    </a>
                </div>
            </div>
        @endauth
    </div>

    <!-- Bottom Compact Quick Info Footer inside Sidebar -->
    <div class="erp-sidebar-footer" x-show="!sidebarCollapsed">
        <a href="{{ route('company.profile') }}" class="erp-sidebar-firm-card no-underline">
            <span class="erp-firm-dot"></span>
            <div class="min-w-0 flex-1">
                <div class="text-[11.5px] font-bold text-white truncate">Al-Madina Enterprises</div>
                <div class="text-[10px] font-medium text-sky-200 truncate">Est. 2004 &bull; Verified ERP</div>
            </div>
            <i class="fa-solid fa-chevron-right text-[10px] text-sky-300"></i>
        </a>
    </div>
</aside>
