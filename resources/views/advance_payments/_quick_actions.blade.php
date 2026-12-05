<!-- Consistent Quick Actions Card Across All Advance Payment Pages -->
<div class="adv-card no-print">
    <div class="adv-card-light-head">
        <div style="font-size: 0.92rem; font-weight: 800; color: #0e2443;">Quick Actions</div>
        <div style="font-size: 0.78rem; color: #64748b; font-weight: 600;">Direct shortcuts to register entries, recovery payments &amp; statements</div>
    </div>
    <div class="adv-card-body">
        <div class="adv-quick-actions">
            <a href="{{ route('advance-payments.register') }}#tx-form" class="adv-btn adv-btn-primary">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                New Advance Transaction
            </a>
            <a href="{{ route('advance-payments.register') }}" class="adv-btn adv-btn-navy">
                View Advance Register
            </a>
            <a href="{{ route('advance-payments.receive-payment') }}" class="adv-btn adv-btn-emerald">
                Receive Payment
            </a>
            <a href="{{ route('advance-payments.ledger') }}" class="adv-btn adv-btn-amber">
                View Ledger
            </a>
            <a href="{{ route('advance-payments.history') }}" class="adv-btn adv-btn-red">
                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Transaction History
            </a>
        </div>
    </div>
</div>
