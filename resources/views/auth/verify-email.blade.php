<x-guest-layout page-title="Al-Madina Enterprises | ERP — Verify Email">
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
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" style="filter:drop-shadow(0 2px 6px rgba(0,12,42,0.5));">
                <rect x="2.5" y="5" width="19" height="14" rx="3" fill="#ffffff"/>
                <path d="M3.5 6.8L12 13L20.5 6.8" stroke="#07225c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div>
            <h1 style="font-size:24px; font-weight:700; color:#ffffff; letter-spacing:-0.015em; line-height:1.15; margin:0;">
                Verify Email Address
            </h1>
            <p style="font-size:13px; font-weight:400; color:#e0ecff; margin-top:4px; line-height:1.38;">
                Click the verification link sent to your email address to continue.
            </p>
        </div>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div role="status" style="margin-bottom:16px; padding:12px 14px; border-radius:12px; background:linear-gradient(135deg, rgba(5,150,105,0.28) 0%, rgba(4,120,87,0.34) 100%); border:1.5px solid #34d399; font-size:12.5px; font-weight:600; color:#d1fae5;">
            A new verification link has been sent to the email address associated with your account.
        </div>
    @endif

    <div style="display:flex; flex-direction:column; gap:12px; margin-top:12px;">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="erp-signin-btn">
                <span>Resend Verification Email</span>
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" style="text-align:center; padding-top:8px;">
            @csrf
            <button type="submit"
                    style="background:transparent; border:none; cursor:pointer; font-size:13px; font-weight:700; color:#38d2ff; text-decoration:none;"
                    onmouseover="this.style.color='#99ebff'"
                    onmouseout="this.style.color='#38d2ff'">
                Sign Out
            </button>
        </form>
    </div>
</x-guest-layout>
