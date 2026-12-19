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

<aside class="adv-sidebar no-print" aria-label="Advance Payment Navigation">
    <a href="{{ route('advance-payments.dashboard') }}" class="adv-side-pill tone-blue {{ $isDashboard ? 'is-active' : '' }}">
        <span class="adv-side-pill-ico"><i class="fa-solid fa-house"></i></span>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('advance-payments.register') }}" class="adv-side-pill tone-cyan {{ $isRegister ? 'is-active' : '' }}">
        <span class="adv-side-pill-ico"><i class="fa-solid fa-coins"></i></span>
        <span>Advance Register</span>
    </a>

    <a href="{{ route('advance-payments.ledger') }}" class="adv-side-pill tone-indigo {{ $isLedger ? 'is-active' : '' }}">
        <span class="adv-side-pill-ico"><i class="fa-solid fa-book-open"></i></span>
        <span>Ledger</span>
    </a>

    <a href="{{ route('advance-payments.receive-payment') }}" class="adv-side-pill tone-green {{ $isReceive ? 'is-active' : '' }}">
        <span class="adv-side-pill-ico"><i class="fa-solid fa-hand-holding-dollar"></i></span>
        <span>Receive Payment</span>
    </a>

    <a href="{{ route('advance-payments.history') }}" class="adv-side-pill tone-red {{ $isHistory ? 'is-active' : '' }}">
        <span class="adv-side-pill-ico"><i class="fa-solid fa-clock-rotate-left"></i></span>
        <span>Transaction History</span>
    </a>
</aside>
