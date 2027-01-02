@php
    $routeName = (string) (request()->route()?->getName() ?? '');
    $isDashboard = $routeName === 'advance-payments.dashboard';
    $isRegister = str_starts_with($routeName, 'advance-payments.register')
        || str_starts_with($routeName, 'advance-payments.transactions')
        || str_starts_with($routeName, 'advance-payments.bulk-import');
    $isLedger = str_starts_with($routeName, 'advance-payments.ledger');
    $isReceive = str_starts_with($routeName, 'advance-payments.receive-payment');
    $isHistory = str_starts_with($routeName, 'advance-payments.history');
@endphp

<nav class="adv-nav-dock no-print" id="advNavDock" aria-label="Advance Payment Navigation">
    <a href="{{ route('advance-payments.dashboard') }}" class="adv-tab-card {{ $isDashboard ? 'is-active' : '' }}">
        <span class="adv-tab-3d-glyph" aria-hidden="true">
            <x-master-icon type="dashboard" :size="38" />
        </span>
        <span class="adv-tab-text-group">
            <span class="adv-tab-label">Dashboard</span>
            <span class="adv-tab-sub">Overview &amp; KPIs</span>
        </span>
    </a>

    <a href="{{ route('advance-payments.register') }}" class="adv-tab-card {{ $isRegister ? 'is-active' : '' }}">
        <span class="adv-tab-3d-glyph" aria-hidden="true">
            <x-master-icon type="advance_payment" :size="38" />
        </span>
        <span class="adv-tab-text-group">
            <span class="adv-tab-label">Advance Register</span>
            <span class="adv-tab-sub">Opening &amp; Entries</span>
        </span>
    </a>

    <a href="{{ route('advance-payments.ledger') }}" class="adv-tab-card {{ $isLedger ? 'is-active' : '' }}">
        <span class="adv-tab-3d-glyph" aria-hidden="true">
            <x-master-icon type="billing_ledger" :size="38" />
        </span>
        <span class="adv-tab-text-group">
            <span class="adv-tab-label">Ledger</span>
            <span class="adv-tab-sub">Client Statement</span>
        </span>
    </a>

    <a href="{{ route('advance-payments.receive-payment') }}" class="adv-tab-card {{ $isReceive ? 'is-active' : '' }}">
        <span class="adv-tab-3d-glyph" aria-hidden="true">
            <x-master-icon type="receive_payment" :size="38" />
        </span>
        <span class="adv-tab-text-group">
            <span class="adv-tab-label">Receive Payment</span>
            <span class="adv-tab-sub">Recovery &amp; Vouchers</span>
        </span>
    </a>

    <a href="{{ route('advance-payments.history') }}" class="adv-tab-card {{ $isHistory ? 'is-active' : '' }}">
        <span class="adv-tab-3d-glyph" aria-hidden="true">
            <x-master-icon type="transaction_history" :size="38" />
        </span>
        <span class="adv-tab-text-group">
            <span class="adv-tab-label">Transaction History</span>
            <span class="adv-tab-sub">Complete Audit Log</span>
        </span>
    </a>
</nav>
