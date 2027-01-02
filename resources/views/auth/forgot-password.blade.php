<x-guest-layout page-title="Al-Madina Enterprises | ERP — Forgot Password">
    <!-- Card Brand Header: Official AME Logo Badge | Al-Madina Enterprises -->
    <div style="display:flex; align-items:center; gap:15px; padding-bottom:16px;">
        <span class="ame-logo-badge" style="height:54px; padding:7px 14px; border-radius:13px; box-shadow:0 4px 12px rgba(0,10,35,0.45); flex-shrink:0;">
            <img src="{{ asset('images/ame-logo.png') }}" alt="AME Logo" style="height:38px; width:auto; display:block; object-fit:contain;">
        </span>
        <span style="width:1.5px; height:38px; background:rgba(255,255,255,0.68); border-radius:2px; flex-shrink:0;"></span>
        <span style="font-size:23px; font-weight:700; color:#ffffff; letter-spacing:-0.015em; line-height:1.15;">
            Al-Madina Enterprises
        </span>
    </div>

    <!-- Luminous Thin Horizontal Divider -->
    <div style="height:1.5px; width:100%; background:linear-gradient(90deg, transparent 0%, rgba(186,230,253,0.78) 22%, rgba(255,255,255,0.92) 50%, rgba(186,230,253,0.78) 78%, transparent 100%); margin-bottom:20px;"></div>

    <!-- Heading Row (White Envelope-Key Icon + Title + Subtitle) -->
    <div style="display:flex; align-items:center; gap:14px; margin-bottom:20px;">
        <div style="flex-shrink:0; display:flex; align-items:center; justify-content:center;">
            <svg width="38" height="38" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="filter:drop-shadow(0 2px 6px rgba(0,12,42,0.5));">
                <rect x="2.5" y="5" width="19" height="14" rx="3" fill="#ffffff"/>
                <path d="M3.5 6.8L12 13L20.5 6.8" stroke="#07225c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="18.2" cy="17.5" r="4.3" fill="#38bdf8" stroke="#ffffff" stroke-width="1.4"/>
                <path d="M16.7 17.5l1.1 1.1 2.2-2.2" stroke="#031a4a" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div>
            <h1 style="font-size:25px; font-weight:700; color:#ffffff; letter-spacing:-0.015em; line-height:1.15; margin:0;">
                Reset Password
            </h1>
            <p style="font-size:13px; font-weight:400; color:#e0ecff; margin-top:4px; line-height:1.38;">
                Enter your registered email to receive a secure password reset link.
            </p>
        </div>
    </div>

    <!-- Session Status Banner -->
    @if (session('status'))
        <div role="status" style="margin-bottom:16px; padding:12px 14px; border-radius:12px; background:linear-gradient(135deg, rgba(5,150,105,0.28) 0%, rgba(4,120,87,0.34) 100%); border:1.5px solid #34d399; box-shadow:0 6px 18px rgba(16,185,129,0.22); font-size:12.5px; font-weight:600; color:#d1fae5; display:flex; align-items:flex-start; gap:10px; line-height:1.45;">
            <svg width="18" height="18" fill="none" stroke="#34d399" viewBox="0 0 24 24" style="flex-shrink:0; margin-top:1px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <!-- High-Contrast Error Banner -->
    @if ($errors->any())
        <div role="alert" style="margin-bottom:16px; padding:12px 14px; border-radius:12px; background:linear-gradient(135deg, #DC2626 0%, #B91C1C 100%); border:1.5px solid #FCA5A5; box-shadow:0 6px 18px rgba(220,38,38,0.48); font-size:12.5px; color:#FFFFFF;">
            <div style="font-weight:800; display:flex; align-items:center; gap:7px; margin-bottom:4px;">
                <svg width="17" height="17" fill="none" stroke="#FFFFFF" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Unable to send reset link:</span>
            </div>
            <ul style="list-style:disc; padding-left:20px; margin:0; font-size:12px; font-weight:600; color:#FFFFFF; line-height:1.45;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" onsubmit="var b=this.querySelector('button[type=submit]'); if(b){ b.disabled=true; b.style.opacity='0.82'; var s=b.querySelector('.btn-label-txt'); if(s) s.textContent='Sending Reset Link...'; }">
        @csrf

        <!-- Email Input -->
        <div style="margin-bottom:18px;">
            <label for="email" style="display:block; font-size:12px; font-weight:700; color:#ffffff; letter-spacing:0.01em; margin-bottom:7px;">
                Registered Email Address
            </label>
            <div style="position:relative; width:100%;">
                <span style="position:absolute; left:13px; top:50%; transform:translateY(-50%); pointer-events:none; display:flex; align-items:center; color:#0b3b96;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                    </svg>
                </span>
                <input id="email"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       autocomplete="username"
                       placeholder="Enter your account email"
                       class="erp-login-input">
            </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="erp-signin-btn">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                <path d="M22 2L11 13" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M22 2L15 22L11 13L2 9L22 2Z" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" fill="rgba(255,255,255,0.16)"/>
            </svg>
            <span class="btn-label-txt">Email Password Reset Link</span>
        </button>

        <!-- Footer Navigation + Security Indicator -->
        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; margin-top:18px; padding-top:15px; border-top:1px solid rgba(186,230,253,0.22);">
            <a href="{{ route('login') }}"
               style="display:inline-flex; align-items:center; gap:7px; font-size:13px; font-weight:700; color:#38d2ff; text-decoration:none; transition:color 0.2s ease;"
               onmouseover="this.style.color='#99ebff'"
               onmouseout="this.style.color='#38d2ff'">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
                    <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Back to Sign In</span>
            </a>

            <span style="display:inline-flex; align-items:center; gap:6px; font-size:12.5px; font-weight:600; color:#dbeafe;">
                <svg width="15" height="16" viewBox="0 0 24 26" fill="none">
                    <path d="M7.5 11V7.8C7.5 5.15 9.5 3 12 3C14.5 3 16.5 5.15 16.5 7.8V11" stroke="#fbbf24" stroke-width="2.5" stroke-linecap="round"/>
                    <rect x="4.5" y="10.5" width="15" height="12.5" rx="3" fill="#f59e0b"/>
                    <circle cx="12" cy="16" r="1.4" fill="#78350f"/>
                    <rect x="11.2" y="16.4" width="1.6" height="2.6" rx="0.8" fill="#78350f"/>
                </svg>
                <span>60-Min Secure Token</span>
            </span>
        </div>
    </form>
</x-guest-layout>
