@php
    $user = Auth::user();
    $remCount = $activeReminderCount ?? 0;
    $queue = $triggerQueue ?? [];
@endphp

<div class="exp-hub-topbar" x-data="{ drawerOpen: false }">
    <div style="display:flex;align-items:center;gap:14px;flex:1 1 240px;min-width:0;">
        <button type="button"
                class="exp-hub-hamburger"
                style="flex-shrink:0;"
                @click="drawerOpen = !drawerOpen"
                title="Open Operational Expenses Navigation Menu"
                aria-label="Open Operational Expenses Navigation Menu">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <div style="min-width:0;">
            <h1 style="margin:0;font-size:1.3rem;font-weight:800;color:#0e2443;line-height:1.15;">
                {{ $hubTitle ?? 'Operational Expenses' }}
            </h1>
            <p style="margin:2px 0 0 0;font-size:0.78rem;color:#64748b;">
                {{ $hubSubtitle ?? 'Manage and track all types of operational expenses' }}
            </p>
        </div>
    </div>

    <div class="exp-hub-actions">
        <a href="{{ route('expenses.module.cost-center-summary') }}" class="exp-btn-outline exp-btn-sm" title="Dynamic Cost Center Summary">
            Cost Center Summary
        </a>
        <a href="{{ route('expenses.module.cash-flow') }}" class="exp-btn-outline exp-btn-sm" title="Expenditure & Cash Flow Tracker">
            Cash Flow Tracker
        </a>

        <button type="button"
                class="exp-bell-btn"
                title="Active Payment Reminders ({{ $remCount }})"
                @click="
                    const q = @js($queue);
                    if (q.length > 0) {
                        $dispatch('open-reminder-queue', { queue: q, index: 0 });
                    } else {
                        window.location.href = '{{ route('expenses.module.reminders') }}';
                    }
                ">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
            @if($remCount > 0)
                <span class="exp-bell-count">{{ $remCount }}</span>
            @endif
        </button>

        @if($user)
            <div style="display:flex;align-items:center;gap:9px;padding:4px 10px 4px 6px;border-radius:999px;background:#f8fafd;border:1px solid #d5e0ec;">
                <span style="width:28px;height:28px;border-radius:999px;background:#0e2443;color:#ffffff;font-size:0.74rem;font-weight:800;display:inline-flex;align-items:center;justify-content:center;">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </span>
                <div style="line-height:1.15;">
                    <div style="font-size:0.76rem;font-weight:800;color:#0e2443;">{{ $user->name }}</div>
                    <div style="font-size:0.65rem;font-weight:600;color:#64748b;">{{ $user->getRoleDisplayName() }}</div>
                </div>
            </div>
        @endif
    </div>

    <!-- Expense Module Slide Drawer -->
    <div x-show="drawerOpen"
         x-cloak
         x-transition
         @click.outside="drawerOpen = false"
         class="exp-hub-drawer">
        <div style="font-size:0.68rem;font-weight:800;text-transform:uppercase;color:#64748b;padding:4px 10px 6px;">
            Operational Expenses Hub
        </div>
        <a href="{{ route('expenses.module.dashboard') }}" class="exp-drawer-link {{ request()->routeIs('expenses.module.dashboard') ? 'is-active' : '' }}">
            <span>Operational Expenses Overview</span>
        </a>
        <a href="{{ route('expenses.module.cost-center-summary') }}" class="exp-drawer-link {{ request()->routeIs('expenses.module.cost-center-summary*') ? 'is-active' : '' }}">
            <span>Dynamic Cost Center Summary</span>
        </a>
        <a href="{{ route('expenses.module.cash-flow') }}" class="exp-drawer-link {{ request()->routeIs('expenses.module.cash-flow*') ? 'is-active' : '' }}">
            <span>Expenditure &amp; Cash Flow Tracker</span>
        </a>
        <a href="{{ route('expenses.module.reminders') }}" class="exp-drawer-link {{ request()->routeIs('expenses.module.reminders*') ? 'is-active' : '' }}">
            <span>All Payment Reminders</span>
        </a>
        <div style="border-top:1px solid #e2e8f0;margin:6px 0;padding-top:6px;font-size:0.68rem;font-weight:800;text-transform:uppercase;color:#64748b;padding-left:10px;">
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
