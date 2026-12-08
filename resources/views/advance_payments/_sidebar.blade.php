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
    <a href="{{ route('advance-payments.dashboard') }}" class="adv-side-pill {{ $isDashboard ? 'is-active' : '' }}">
        <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('advance-payments.register') }}" class="adv-side-pill {{ $isRegister ? 'is-active' : '' }}">
        <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
        <span>Advance Register</span>
    </a>

    <a href="{{ route('advance-payments.ledger') }}" class="adv-side-pill {{ $isLedger ? 'is-active' : '' }}">
        <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        <span>Ledger</span>
    </a>

    <a href="{{ route('advance-payments.receive-payment') }}" class="adv-side-pill {{ $isReceive ? 'is-active' : '' }}">
        <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span>Receive Payment</span>
    </a>

    <a href="{{ route('advance-payments.history') }}" class="adv-side-pill {{ $isHistory ? 'is-active' : '' }}">
        <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span>Transaction History</span>
    </a>
</aside>
