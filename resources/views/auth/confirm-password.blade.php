<x-guest-layout page-title="Al-Madina Enterprises | ERP — Confirm Password">
    <!-- Card Brand Header -->
    <div style="display:flex; align-items:center; gap:15px; padding-bottom:16px;">
        <span class="ame-logo-badge" style="height:54px; padding:7px 14px; border-radius:13px; box-shadow:0 4px 12px rgba(0,10,35,0.45); flex-shrink:0;">
            <img src="{{ asset('images/ame-logo.png') }}" alt="AME Logo" style="height:38px; width:auto; display:block; object-fit:contain;">
        </span>
        <span style="width:1.5px; height:38px; background:rgba(255,255,255,0.68); border-radius:2px; flex-shrink:0;"></span>
        <span style="font-size:23px; font-weight:700; color:#ffffff; letter-spacing:-0.015em; line-height:1.15;">
            Al-Madina Enterprises
        </span>
    </div>

    <div style="height:1.5px; width:100%; background:linear-gradient(90deg, transparent 0%, rgba(186,230,253,0.78) 22%, rgba(255,255,255,0.92) 50%, rgba(186,230,253,0.78) 78%, transparent 100%); margin-bottom:20px;"></div>

    <div style="display:flex; align-items:center; gap:14px; margin-bottom:18px;">
        <div style="flex-shrink:0; display:flex; align-items:center; justify-content:center;">
            <svg width="36" height="38" viewBox="0 0 24 26" fill="none" style="filter:drop-shadow(0 2px 6px rgba(0,12,42,0.5));">
                <path d="M7.5 11V7.8C7.5 5.15 9.5 3 12 3C14.5 3 16.5 5.15 16.5 7.8V11" stroke="#ffffff" stroke-width="2.6" stroke-linecap="round"/>
                <rect x="4.5" y="10.5" width="15" height="12.5" rx="3" fill="#ffffff"/>
                <circle cx="12" cy="15.8" r="1.4" fill="#07225c"/>
                <rect x="11.2" y="16.2" width="1.6" height="3" rx="0.8" fill="#07225c"/>
            </svg>
        </div>
        <div>
            <h1 style="font-size:24px; font-weight:700; color:#ffffff; letter-spacing:-0.015em; line-height:1.15; margin:0;">
                Confirm Security Check
            </h1>
            <p style="font-size:13px; font-weight:400; color:#e0ecff; margin-top:4px; line-height:1.35;">
                This is a protected action. Confirm your account password to continue.
            </p>
        </div>
    </div>

    @if ($errors->any())
        <div role="alert" style="margin-bottom:14px; padding:11px 14px; border-radius:11px; background:linear-gradient(135deg, #DC2626 0%, #B91C1C 100%); border:1.5px solid #FCA5A5; box-shadow:0 6px 18px rgba(220,38,38,0.48); font-size:12.5px; color:#FFFFFF;">
            @foreach ($errors->all() as $error)
                <div style="font-weight:600;">{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <div style="margin-bottom:18px;">
            <label for="password" style="display:block; font-size:12px; font-weight:700; color:#ffffff; margin-bottom:7px;">
                Password
            </label>
            <div style="position:relative; width:100%;">
                <span style="position:absolute; left:13px; top:50%; transform:translateY(-50%); pointer-events:none; display:flex; align-items:center; color:#0b3b96;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M15.6 3.5a4.9 4.9 0 0 0-4.65 6.45L3.8 17.1V20.5h3.4v-2h2.1v-2.1h2l1.8-1.8A4.9 4.9 0 1 0 15.6 3.5zm1.35 4.85a1.3 1.3 0 1 1 0-2.6 1.3 1.3 0 0 1 0 2.6z"/>
                    </svg>
                </span>
                <input id="password"
                       type="password"
                       name="password"
                       required
                       autocomplete="current-password"
                       placeholder="Enter your password"
                       class="erp-login-input">
            </div>
        </div>

        <button type="submit" class="erp-signin-btn">
            <span>Confirm &amp; Continue</span>
        </button>
    </form>
</x-guest-layout>
