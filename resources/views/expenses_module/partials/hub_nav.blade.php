@php
    $hubIcon = $hubIcon ?? 'fa-solid fa-wallet';
    $showDeptTools = $showDeptTools ?? false;
@endphp

<div class="exp-master-banner" x-data="{ drawerOpen: false }">
    <div class="exp-master-banner-bg" aria-hidden="true">
        <svg class="exp-master-wave" viewBox="0 0 520 110" preserveAspectRatio="none">
            <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
            <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#38BDF8" fill-opacity="0.24"/>
        </svg>
        <div class="exp-master-secretariat">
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
    </div>

    <div class="exp-master-left">
        <button type="button"
                class="exp-banner-hamburger"
                @click="drawerOpen = !drawerOpen"
                title="Open Operational Expenses Navigation Menu"
                aria-label="Open Operational Expenses Navigation Menu">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="exp-master-icon" aria-hidden="true">
            <i class="{{ $hubIcon }}"></i>
        </div>
        <div class="exp-master-divider" aria-hidden="true"></div>
        <div style="min-width:0;">
            <h1 class="exp-master-title">{{ $hubTitle ?? 'Operational Expenses' }}</h1>
            <p class="exp-master-sub">{{ $hubSubtitle ?? 'Manage and track all types of operational expenses' }}</p>
        </div>
    </div>

    @if($showDeptTools)
        <div class="exp-master-actions">
            <a href="{{ route('expenses.module.category', 'department_daily_expenses') }}" class="exp-master-pill-btn" title="Department Daily Expenses Ledger">
                <i class="fa-solid fa-list-ul"></i>
                <span>Department Daily Ledger</span>
            </a>
            <a href="{{ route('expenses.module.cost-center-summary') }}" class="exp-master-pill-btn" title="Dynamic Cost Center Summary">
                <i class="fa-solid fa-chart-column"></i>
                <span>Cost Center Summary</span>
            </a>
            <a href="{{ route('expenses.module.cash-flow') }}" class="exp-master-pill-btn" title="Expenditure & Cash Flow Tracker">
                <i class="fa-solid fa-money-bill-transfer"></i>
                <span>Cash Flow Tracker</span>
            </a>
            <a href="{{ route('expenses.module.dashboard') }}" class="exp-master-ghost-btn" title="Back to Operational Expenses Overview">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Back to Dashboard</span>
            </a>
        </div>
    @endif

    <!-- Expense Module Slide Drawer (Downward) -->
    <div x-show="drawerOpen"
         x-cloak
         x-transition
         @click.outside="drawerOpen = false"
         class="exp-hub-drawer">
        <div style="font-size:11px;font-weight:800;text-transform:uppercase;color:#64748B;padding:4px 10px 6px;">
            Operational Expenses Hub
        </div>
        <a href="{{ route('expenses.module.dashboard') }}" class="exp-drawer-link {{ request()->routeIs('expenses.module.dashboard') ? 'is-active' : '' }}">
            <i class="fa-solid fa-gauge-high" style="width:16px;text-align:center;"></i>
            <span>Operational Expenses Overview</span>
        </a>
        <a href="{{ route('expenses.module.cost-center-summary') }}" class="exp-drawer-link {{ request()->routeIs('expenses.module.cost-center-summary*') ? 'is-active' : '' }}">
            <i class="fa-solid fa-chart-column" style="width:16px;text-align:center;"></i>
            <span>Dynamic Cost Center Summary</span>
        </a>
        <a href="{{ route('expenses.module.cash-flow') }}" class="exp-drawer-link {{ request()->routeIs('expenses.module.cash-flow*') ? 'is-active' : '' }}">
            <i class="fa-solid fa-money-bill-transfer" style="width:16px;text-align:center;"></i>
            <span>Expenditure &amp; Cash Flow Tracker</span>
        </a>
        <a href="{{ route('expenses.module.reminders') }}" class="exp-drawer-link {{ request()->routeIs('expenses.module.reminders*') ? 'is-active' : '' }}">
            <i class="fa-solid fa-bell" style="width:16px;text-align:center;"></i>
            <span>All Payment Reminders</span>
        </a>
        <div style="border-top:1px solid #E2E8F0;margin:6px 0;padding-top:6px;font-size:11px;font-weight:800;text-transform:uppercase;color:#64748B;padding-left:10px;">
            Five Expense Ledgers
        </div>
        @foreach(\App\Http\Controllers\ExpenseModuleController::CATEGORIES as $cKey => $cMeta)
            <a href="{{ route('expenses.module.category', $cKey) }}" class="exp-drawer-link {{ (request()->route('category') === $cKey) ? 'is-active' : '' }}">
                <span style="width:10px;height:10px;border-radius:999px;background:{{ $cMeta['color'] }};flex-shrink:0;"></span>
                <span>{{ $cMeta['label'] }}</span>
            </a>
        @endforeach
    </div>
</div>
