<!-- Consistent Quick Actions Card Across All Advance Payment Pages -->
<div class="adv-card no-print">
    <div class="adv-card-light-head">
        <div style="font-size: 0.92rem; font-weight: 800; color: #0e2443;">Quick Actions</div>
        <div style="font-size: 0.78rem; color: #64748b; font-weight: 600;">Direct shortcuts to register entries, recovery payments &amp; statements</div>
    </div>
    <div class="adv-card-body">
        <div class="adv-quick-actions">
            <a href="{{ route('advance-payments.register') }}#tx-form" class="adv-btn adv-btn-primary">
                <i class="fa-solid fa-plus" aria-hidden="true"></i>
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
                <i class="fa-solid fa-clock" aria-hidden="true"></i>
                Transaction History
            </a>
        </div>
    </div>
</div>
