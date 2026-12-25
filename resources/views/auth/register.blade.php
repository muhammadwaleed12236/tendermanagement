<x-guest-layout>
    <!-- 3D Claymorphic Elevated Register Card (Zero-Scroll Fit & Deep Tactile Shadows) -->
    <div class="clay-card-auth p-5 sm:p-6 space-y-3.5 my-auto relative">
        <!-- Top Funky Glossy Gradient Accent Bar -->
        <div class="h-2 w-full bg-gradient-to-r from-emerald-400 via-cyan-500 to-indigo-500 absolute top-0 inset-x-0"></div>

        <!-- Top Mascot & Register Branding -->
        <div class="text-center space-y-1.5 pt-1">
            <!-- 3D Holographic Mascot Badge (Compact, Elevated) -->
            <div class="mx-auto w-11 h-11 rounded-2xl flex items-center justify-center shrink-0 clay-float"
                 style="background: linear-gradient(135deg, #10b981 0%, #06b6d4 50%, #6366f1 100%); border: 2px solid rgba(255,255,255,0.85); border-bottom: 3.5px solid #059669; box-shadow: 0 14px 28px -4px rgba(16, 185, 129, 0.55), 0 4px 10px rgba(6, 182, 212, 0.3), inset 0 2px 3px rgba(255,255,255,0.85), inset 0 -2px 3px rgba(0,0,0,0.25);">
                <i class="fa-solid fa-user-plus text-white drop-shadow-md" style="font-size:11.5px;" aria-hidden="true"></i>
            </div>

            <div>
                <div class="inline-flex items-center gap-1.5">
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight text-slate-900">
                        Create Account
                    </h1>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black text-white" 
                          style="background: linear-gradient(135deg, #10b981 0%, #06b6d4 100%); box-shadow: 0 4px 10px rgba(16, 185, 129, 0.35);">
                        Portal Access
                    </span>
                </div>
                <p class="text-[11px] font-semibold text-slate-400 mt-0.5">
                    Register official user for Departmental Treasury Management
                </p>
            </div>
        </div>

        <!-- Validation Errors Banner -->
        @if ($errors->any())
            <div class="p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800 space-y-0.5 shadow-xs">
                <div class="font-extrabold flex items-center gap-1.5 text-rose-900 text-[11px]">
                    <i class="fa-solid fa-circle-exclamation text-rose-600 shrink-0" style="font-size:12px;" aria-hidden="true"></i>
                    <span>Please correct the errors:</span>
                </div>
                <ul class="list-disc list-inside text-[10px] font-medium pl-1 text-rose-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Registration Form -->
        <form method="POST" action="{{ route('register') }}" class="space-y-2.5">
            @csrf

            <!-- Full Name -->
            <div>
                <label for="name" class="block text-[11px] font-black text-slate-700 tracking-wider mb-0.5">
                    Full Name / Designation
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-user" style="font-size:13.5px;" aria-hidden="true"></i>
                    </span>
                    <input id="name" 
                           type="text" 
                           name="name" 
                           value="{{ old('name') }}" 
                           required 
                           autofocus 
                           autocomplete="name"
                           placeholder="Engr. Abdul Rehman"
                           class="clay-input w-full pl-9 pr-3.5 py-2 text-xs font-semibold text-slate-800 placeholder-slate-400 focus:outline-none">
                </div>
            </div>

            <!-- Email Field -->
            <div>
                <label for="email" class="block text-[11px] font-black text-slate-700 tracking-wider mb-0.5">
                    Official Email Address
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-envelope" style="font-size:13.5px;" aria-hidden="true"></i>
                    </span>
                    <input id="email" 
                           type="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           autocomplete="username"
                           placeholder="rehman@prowave.com"
                           class="clay-input w-full pl-9 pr-3.5 py-2 text-xs font-semibold text-slate-800 placeholder-slate-400 focus:outline-none">
                </div>
            </div>

            <!-- Password & Confirm Password (2-column layout to save vertical space!) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                <div>
                    <label for="password" class="block text-[11px] font-black text-slate-700 tracking-wider mb-0.5">
                        Password
                    </label>
                    <div class="relative">
                        <input id="password" 
                               type="password" 
                               name="password" 
                               required 
                               autocomplete="new-password"
                               placeholder="Min 8 chars"
                               class="clay-input w-full px-3 py-2 text-xs font-semibold text-slate-800 placeholder-slate-400 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-[11px] font-black text-slate-700 tracking-wider mb-0.5">
                        Confirm
                    </label>
                    <div class="relative">
                        <input id="password_confirmation" 
                               type="password" 
                               name="password_confirmation" 
                               required 
                               autocomplete="new-password"
                               placeholder="Re-enter"
                               class="clay-input w-full px-3 py-2 text-xs font-semibold text-slate-800 placeholder-slate-400 focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-1">
                <button type="submit" 
                        class="clay-btn-auth w-full py-2.5 px-4 text-center text-white text-xs font-black tracking-wide flex items-center justify-center gap-2 shadow-md cursor-pointer">
                    <span>Complete Registration</span>
                    <i class="fa-solid fa-arrow-right" style="font-size:12px;" aria-hidden="true"></i>
                </button>
            </div>
        </form>

        <!-- Footer: Already Registered Link -->
        <div class="text-center text-[11px] font-semibold text-slate-500 pt-2 border-t border-slate-100">
            Already have an account? 
            <a href="{{ route('login') }}" class="font-black text-indigo-600 hover:text-indigo-800 hover:underline">
                Sign In Instead &rarr;
            </a>
        </div>

    </div>
</x-guest-layout>