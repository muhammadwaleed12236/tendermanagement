<x-guest-layout>
    <!-- Card Brand Header: Official AME Logo Badge | Al-Madina Enterprises (No ERP badge inside card) -->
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

    <!-- Portal Sign In Heading Row (White Padlock + Title + Subtitle) -->
    <div style="display:flex; align-items:center; gap:14px; margin-bottom:20px;">
        <!-- Crisp White Padlock Icon -->
        <div style="flex-shrink:0; display:flex; align-items:center; justify-content:center;">
            <svg width="36" height="38" viewBox="0 0 24 26" fill="none" xmlns="http://www.w3.org/2000/svg" style="filter:drop-shadow(0 2px 6px rgba(0,12,42,0.5));">
                <path d="M7.5 11V7.8C7.5 5.15 9.5 3 12 3C14.5 3 16.5 5.15 16.5 7.8V11" stroke="#ffffff" stroke-width="2.6" stroke-linecap="round"/>
                <rect x="4.5" y="10.5" width="15" height="12.5" rx="3" fill="#ffffff"/>
                <circle cx="12" cy="15.8" r="1.4" fill="#07225c"/>
                <rect x="11.2" y="16.2" width="1.6" height="3" rx="0.8" fill="#07225c"/>
            </svg>
        </div>

        <div>
            <h1 style="font-size:26px; font-weight:700; color:#ffffff; letter-spacing:-0.015em; line-height:1.15; margin:0;">
                Portal Sign In
            </h1>
            <p style="font-size:13px; font-weight:400; color:#e0ecff; margin-top:4px; line-height:1.35;">
                Enter your credentials to access system, billing &amp; reports.
            </p>
        </div>
    </div>

    @php
        $deactivatedNotice = session('account_deactivated')
            ?: ($errors->first('account_deactivated')
                ?: (request()->boolean('deactivated')
                    ? \App\Http\Middleware\EnsureUserIsActive::DEACTIVATED_MESSAGE
                    : null));
        $otherLoginErrors = collect($errors->getMessages())
            ->except(['account_deactivated'])
            ->flatten()
            ->values()
            ->all();
    @endphp

    <!-- Account Deactivated by System Admin Notice Banner -->
    @if ($deactivatedNotice)
        <div id="accountDeactivatedNoticeCard"
             role="alert"
             style="margin-bottom:15px; padding:12px 14px; border-radius:13px; background:linear-gradient(135deg, rgba(185,28,28,0.92) 0%, rgba(127,29,29,0.96) 100%); border:1.5px solid #FCA5A5; box-shadow:0 8px 22px rgba(220,38,38,0.45), inset 0 1px 0 rgba(255,255,255,0.22); color:#FFFFFF; display:flex; align-items:flex-start; gap:11px;">
            <span style="width:34px; height:34px; border-radius:10px; background:rgba(255,255,255,0.18); border:1px solid rgba(254,202,202,0.55); display:inline-flex; align-items:center; justify-content:center; flex-shrink:0; font-size:15px; color:#FFFFFF; margin-top:1px;">
                <i class="fa-solid fa-user-lock" aria-hidden="true"></i>
            </span>
            <div style="flex:1; min-width:0;">
                <div style="font-size:13px; font-weight:800; color:#FFFFFF; letter-spacing:0.01em; line-height:1.25;">
                    Account Deactivated by System Administrator
                </div>
                <div style="font-size:11.8px; font-weight:500; color:#FEE2E2; line-height:1.42; margin-top:3px;">
                    {{ $deactivatedNotice }}
                </div>
            </div>
        </div>
    @endif

    <!-- Session Status Banner -->
    @if (session('status'))
        <div style="margin-bottom:14px; padding:10px 12px; border-radius:10px; background:rgba(13,148,103,0.22); border:1px solid rgba(52,211,153,0.55); font-size:12px; font-weight:600; color:#a7f3d0; display:flex; align-items:center; gap:8px;">
            <svg width="16" height="16" fill="none" stroke="#34d399" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <!-- Validation Errors Banner (Vivid High-Contrast Red Alert — P23) -->
    @if (count($otherLoginErrors) > 0)
        <div style="margin-bottom:14px; padding:11px 14px; border-radius:11px; background:linear-gradient(135deg, #DC2626 0%, #B91C1C 100%); border:1.5px solid #FCA5A5; box-shadow:0 6px 18px rgba(220,38,38,0.52); font-size:12.5px; color:#FFFFFF;">
            <div style="font-weight:800; display:flex; align-items:center; gap:7px; margin-bottom:3px;">
                <svg width="17" height="17" fill="none" stroke="#FFFFFF" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.6" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Please check your credentials:</span>
            </div>
            <ul style="list-style:disc; padding-left:20px; margin:0; font-size:12px; font-weight:600; color:#FFFFFF;">
                @foreach ($otherLoginErrors as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Existing Functional Authentication Form -->
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Field 1: Username or Email -->
        <div style="margin-bottom:14px;">
            <label for="email" style="display:block; font-size:12px; font-weight:700; color:#ffffff; letter-spacing:0.01em; margin-bottom:7px;">
                Username or Email
            </label>
            <div style="position:relative; width:100%;">
                <!-- Blue User Silhouette Icon -->
                <span style="position:absolute; left:13px; top:50%; transform:translateY(-50%); pointer-events:none; display:flex; align-items:center; color:#0b3b96;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2.2c-3.87 0-8 1.94-8 4.8V20c0 .55.45 1 1 1h14c.55 0 1-.45 1-1v-1c0-2.86-4.13-4.8-8-4.8z"/>
                    </svg>
                </span>
                <input id="email"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       autocomplete="username"
                       placeholder="Enter username or email"
                       class="erp-login-input">
            </div>
        </div>

        <!-- Field 2: Password -->
        <div style="margin-bottom:15px;">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:7px;">
                <label for="password" style="font-size:12px; font-weight:700; color:#ffffff; letter-spacing:0.01em;">
                    Password
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="font-size:13px; font-weight:600; color:#38d2ff; text-decoration:none; transition:color 0.2s ease;" onmouseover="this.style.color='#99ebff'" onmouseout="this.style.color='#38d2ff'">
                        Forgot Password?
                    </a>
                @endif
            </div>

            <div style="position:relative; width:100%;">
                <!-- Blue Diagonal Key Icon -->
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
                       placeholder="Enter password"
                       class="erp-login-input">

                <!-- Eye Visibility Toggle -->
                <button type="button"
                        id="passwordToggleBtn"
                        onclick="togglePasswordVisibility()"
                        aria-label="Show or hide password"
                        title="Toggle password view"
                        style="position:absolute; right:11px; top:50%; transform:translateY(-50%); background:transparent; border:none; padding:4px; cursor:pointer; color:#0b3b96; display:flex; align-items:center;">
                    <i id="eyeIconOpen" class="fa-solid fa-eye" style="font-size:17px;" aria-hidden="true"></i>
                    <i id="eyeIconClosed" class="fa-solid fa-eye-slash hidden" style="font-size:17px;" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <!-- Additional Options: Remember Me (White Checkbox) + Safe & Secure Access (Golden Lock) -->
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:18px;">
            <label for="remember_me" style="display:inline-flex; align-items:center; gap:9px; cursor:pointer; user-select:none;">
                <input id="remember_me"
                       type="checkbox"
                       name="remember"
                       class="erp-remember-checkbox">
                <span style="font-size:13px; font-weight:500; color:#ffffff;">Remember me</span>
            </label>

            <span style="display:inline-flex; align-items:center; gap:6px; font-size:13px; font-weight:500; color:#ffffff;">
                <!-- Golden Lock Icon -->
                <svg width="16" height="17" viewBox="0 0 24 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7.5 11V7.8C7.5 5.15 9.5 3 12 3C14.5 3 16.5 5.15 16.5 7.8V11" stroke="#fbbf24" stroke-width="2.5" stroke-linecap="round"/>
                    <rect x="4.5" y="10.5" width="15" height="12.5" rx="3" fill="#f59e0b"/>
                    <circle cx="12" cy="16" r="1.4" fill="#78350f"/>
                    <rect x="11.2" y="16.4" width="1.6" height="2.6" rx="0.8" fill="#78350f"/>
                </svg>
                <span>Safe &amp; Secure Access</span>
            </span>
        </div>

        <!-- Submit Button: 3D Royal Blue Glossy Bevel -->
        <button type="submit" class="erp-signin-btn">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                <path d="M13 4h5a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-5" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round"/>
                <rect x="4" y="6" width="12" height="12" rx="2.5" fill="#ffffff" fill-opacity="0.18"/>
                <path d="M11 8l4 4-4 4M4 12h11" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>Sign In to Portal</span>
        </button>
    </form>

    <script>
        function togglePasswordVisibility() {
            const pwdInput = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeIconOpen');
            const eyeClosed = document.getElementById('eyeIconClosed');
            if (!pwdInput) return;

            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                pwdInput.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        }

        @if (!empty($deactivatedNotice))
        document.addEventListener('DOMContentLoaded', function () {
            if (window.erpPopup && typeof window.erpPopup.show === 'function') {
                window.erpPopup.show({
                    variant: 'error',
                    title: 'Account Deactivated',
                    message: @json($deactivatedNotice),
                    confirmText: 'Understood'
                });
            }
        });
        @endif
    </script>
</x-guest-layout>
