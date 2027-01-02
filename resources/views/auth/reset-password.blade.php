<x-guest-layout page-title="Al-Madina Enterprises | ERP — Reset Password">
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

    <!-- Heading Row -->
    <div style="display:flex; align-items:center; gap:14px; margin-bottom:18px;">
        <div style="flex-shrink:0; display:flex; align-items:center; justify-content:center;">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="filter:drop-shadow(0 2px 6px rgba(0,12,42,0.5));">
                <circle cx="8.5" cy="9.5" r="5" fill="#ffffff"/>
                <circle cx="8.5" cy="9.5" r="2" fill="#07225c"/>
                <path d="M12.3 12.8L20.5 21H17v-3h-3v-3l-2.6-2.2" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div>
            <h1 style="font-size:24px; font-weight:700; color:#ffffff; letter-spacing:-0.015em; line-height:1.15; margin:0;">
                Create New Password
            </h1>
            <p style="font-size:13px; font-weight:400; color:#e0ecff; margin-top:4px; line-height:1.35;">
                Set a strong new password to secure your ERP account.
            </p>
        </div>
    </div>

    <!-- Error Banner -->
    @if ($errors->any())
        <div role="alert" style="margin-bottom:14px; padding:11px 14px; border-radius:11px; background:linear-gradient(135deg, #DC2626 0%, #B91C1C 100%); border:1.5px solid #FCA5A5; box-shadow:0 6px 18px rgba(220,38,38,0.48); font-size:12.5px; color:#FFFFFF;">
            <div style="font-weight:800; display:flex; align-items:center; gap:7px; margin-bottom:3px;">
                <svg width="17" height="17" fill="none" stroke="#FFFFFF" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Please check the following errors:</span>
            </div>
            <ul style="list-style:disc; padding-left:20px; margin:0; font-size:12px; font-weight:600; color:#FFFFFF;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.store') }}" onsubmit="var b=this.querySelector('button[type=submit]'); if(b){ b.disabled=true; b.style.opacity='0.82'; var s=b.querySelector('.btn-label-txt'); if(s) s.textContent='Updating Password...'; }">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div style="margin-bottom:14px;">
            <label for="email" style="display:block; font-size:12px; font-weight:700; color:#ffffff; letter-spacing:0.01em; margin-bottom:6px;">
                Account Email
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
                       value="{{ old('email', $request->email) }}"
                       required
                       autofocus
                       autocomplete="username"
                       placeholder="Enter your email"
                       class="erp-login-input">
            </div>
        </div>

        <!-- New Password -->
        <div style="margin-bottom:14px;">
            <label for="password" style="display:block; font-size:12px; font-weight:700; color:#ffffff; letter-spacing:0.01em; margin-bottom:6px;">
                New Password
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
                       autocomplete="new-password"
                       placeholder="Minimum 8 characters"
                       class="erp-login-input">
                <button type="button"
                        onclick="toggleResetField('password', this)"
                        aria-label="Toggle new password visibility"
                        style="position:absolute; right:11px; top:50%; transform:translateY(-50%); background:transparent; border:none; padding:4px; cursor:pointer; color:#0b3b96; display:flex; align-items:center;">
                    <i class="fa-solid fa-eye" style="font-size:16px;" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <!-- Confirm New Password -->
        <div style="margin-bottom:18px;">
            <label for="password_confirmation" style="display:block; font-size:12px; font-weight:700; color:#ffffff; letter-spacing:0.01em; margin-bottom:6px;">
                Confirm New Password
            </label>
            <div style="position:relative; width:100%;">
                <span style="position:absolute; left:13px; top:50%; transform:translateY(-50%); pointer-events:none; display:flex; align-items:center; color:#0b3b96;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-1.1 14.9L7.4 12.4l1.4-1.4 2.1 2.1 4.9-4.9 1.4 1.4-6.3 6.3z"/>
                    </svg>
                </span>
                <input id="password_confirmation"
                       type="password"
                       name="password_confirmation"
                       required
                       autocomplete="new-password"
                       placeholder="Re-enter new password"
                       class="erp-login-input">
                <button type="button"
                        onclick="toggleResetField('password_confirmation', this)"
                        aria-label="Toggle confirm password visibility"
                        style="position:absolute; right:11px; top:50%; transform:translateY(-50%); background:transparent; border:none; padding:4px; cursor:pointer; color:#0b3b96; display:flex; align-items:center;">
                    <i class="fa-solid fa-eye" style="font-size:16px;" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="erp-signin-btn">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                <path d="M5 13l4 4L19 7" stroke="#ffffff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span class="btn-label-txt">Update Password &amp; Sign In</span>
        </button>

        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; margin-top:16px; padding-top:14px; border-top:1px solid rgba(186,230,253,0.22);">
            <a href="{{ route('login') }}"
               style="display:inline-flex; align-items:center; gap:7px; font-size:13px; font-weight:700; color:#38d2ff; text-decoration:none;"
               onmouseover="this.style.color='#99ebff'"
               onmouseout="this.style.color='#38d2ff'">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
                    <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Back to Sign In</span>
            </a>
            <span style="font-size:12px; font-weight:600; color:#dbeafe;">
                Encrypted Password Reset
            </span>
        </div>
    </form>

    <script>
        function toggleResetField(inputId, btn) {
            const el = document.getElementById(inputId);
            if (!el) return;
            const isHidden = el.type === 'password';
            el.type = isHidden ? 'text' : 'password';
            const icon = btn ? btn.querySelector('i') : null;
            if (icon) {
                icon.classList.toggle('fa-eye', !isHidden);
                icon.classList.toggle('fa-eye-slash', isHidden);
            }
        }
    </script>
</x-guest-layout>
