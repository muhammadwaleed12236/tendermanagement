<x-app-layout>
    <style>
        .pl-shell {
            font-family: var(--erp-font-family, 'Inter', system-ui, sans-serif);
            background: linear-gradient(180deg, #E2EEFB 0%, #F5F8FE 55%, #E7F1FC 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 20px 44px;
            color: #0B2863;
        }
        .pl-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            box-sizing: border-box;
            font-style: normal !important;
        }
        .pl-wrap {
            max-width: 1380px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .pl-banner {
            border-radius: 14px;
            border: 2px solid #FFFFFF;
            background: linear-gradient(95deg, #0052B4 0%, #0866D9 52%, #0EA5E9 100%);
            padding: 14px 20px;
            color: #FFFFFF;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 6px 20px rgba(0, 82, 180, 0.20);
        }
        .pl-card {
            background: #FFFFFF;
            border: 2px solid var(--erp-border, #1565C0);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 5px 16px rgba(21, 101, 192, 0.10);
        }
        .pl-sec-bar {
            background: var(--erp-section-bg, #F5F8FE);
            border-bottom: 2px solid var(--erp-border, #1565C0);
            min-height: 44px;
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }
        .pl-tab-group {
            display: inline-flex;
            align-items: stretch;
        }
        .pl-curved-tab {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 8px 18px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 800;
        }
        .pl-curved-tab-cap {
            display: block;
            width: 28px;
            height: 44px;
            flex-shrink: 0;
        }
        .pl-lang-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }
        @media (max-width: 760px) {
            .pl-lang-grid { grid-template-columns: minmax(0, 1fr); }
        }
        .pl-lang-card {
            position: relative;
            border: 2px solid #C9E1FF;
            border-radius: 14px;
            background: #F8FBFF;
            padding: 18px;
            cursor: pointer;
            transition: all 0.18s ease;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .pl-lang-card:hover {
            border-color: var(--erp-primary, #0866D9);
            background: #F0F7FF;
            transform: translateY(-1px);
        }
        .pl-lang-card.is-selected {
            border-color: var(--erp-primary, #0866D9);
            background: #FFFFFF;
            box-shadow: 0 8px 22px rgba(8, 102, 217, 0.16);
        }
    </style>

    <div class="pl-shell" x-data="popupLanguageSettingsPage()">
        <div class="pl-wrap">
            <!-- Master Header Banner -->
            <div class="pl-banner erp-master-banner">
                <div class="flex items-center gap-3.5">
                    <span class="w-12 h-12 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center shrink-0">
                        <x-master-icon type="popup_language" :size="36" />
                    </span>
                    <div>
                        <h1 class="text-[20px] font-extrabold tracking-tight text-white m-0">Popup Language Setting</h1>
                        <p class="text-[12.5px] font-medium text-sky-100 m-0 mt-0.5">
                            Switch global software popups (Information, Success, Warning, Confirm Delete, Confirmation, Reminder &amp; Error) between English and Roman Urdu.
                        </p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-lg bg-white text-[#0866D9] text-xs font-extrabold no-underline inline-flex items-center gap-1.5 shadow-sm hover:bg-blue-50">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Back to Dashboard</span>
                    </a>
                </div>
            </div>

            @if(isset($errors) && $errors->any())
                <div class="px-4 py-3 rounded-xl bg-rose-50 border border-rose-300 text-rose-700 text-xs font-bold flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-sm"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <!-- Language Mode Selector -->
            <form method="POST" action="{{ route('settings.popup-language.save') }}" class="pl-card">
                @csrf
                <input type="hidden" name="language" :value="selectedLanguage">

                <div class="pl-sec-bar">
                    <div class="pl-tab-group">
                        <div class="pl-curved-tab">
                            <i class="fa-solid fa-language"></i>
                            <span>Software Global Popups Language Mode</span>
                        </div>
                        <svg class="pl-curved-tab-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
                        </svg>
                    </div>
                    <div class="px-4 py-2 flex items-center gap-2">
                        <span class="px-3 py-1 rounded-full text-[11.5px] font-extrabold border"
                              :class="savedLanguage === 'roman_ur' ? 'bg-emerald-50 border-emerald-300 text-emerald-800' : 'bg-blue-50 border-blue-300 text-[#0B2863]'">
                            <i class="fa-solid fa-circle-check mr-1"></i>
                            Currently Saved: <span x-text="savedLanguage === 'roman_ur' ? 'Roman Urdu' : 'English'"></span>
                        </span>
                    </div>
                </div>

                <div class="p-5 space-y-5">
                    <div class="px-4 py-3 rounded-xl bg-blue-50/80 border border-blue-200 text-[12.5px] text-[#0B2863] flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 font-semibold">
                            <i class="fa-solid fa-circle-info text-[#0866D9] text-base"></i>
                            <span>
                                <strong>Scope Note:</strong> This setting translates <strong>ONLY</strong> the 6 Global Software Popups &amp; Error Alerts across all modules. Bank Reminder popups, tables, forms, and reports stay untouched.
                            </span>
                        </div>
                    </div>

                    <div class="pl-lang-grid">
                        <!-- Option 1: English -->
                        <div @click="selectLanguage('en')"
                             class="pl-lang-card"
                             :class="{ 'is-selected': selectedLanguage === 'en' }">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="w-11 h-11 rounded-xl font-black text-sm flex items-center justify-center shadow-sm shrink-0"
                                          style="background: linear-gradient(135deg, #0052B4 0%, #0866D9 100%); color: #FFFFFF;">
                                        EN
                                    </span>
                                    <div>
                                        <div class="text-[15.5px] font-extrabold text-[#0B2863]">English (Default)</div>
                                        <div class="text-[12px] font-medium text-slate-600">Standard ERP alerts, confirmations &amp; validation popups</div>
                                    </div>
                                </div>
                                <span class="w-6 h-6 rounded-full border-2 flex items-center justify-center shrink-0"
                                      :class="selectedLanguage === 'en' ? 'border-[#0866D9] bg-[#0866D9] text-white' : 'border-slate-300 bg-white'">
                                    <i x-show="selectedLanguage === 'en'" class="fa-solid fa-check text-[11px]"></i>
                                </span>
                            </div>
                            <div class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-[12px] text-slate-700 leading-relaxed">
                                <span class="font-bold text-[#0B2863]">Example:</span>
                                "Are you sure you want to delete this record?" &rarr;
                                <span class="px-2 py-0.5 rounded bg-red-600 text-white text-[11px] font-bold">Delete</span>
                                <span class="px-2 py-0.5 rounded bg-white border border-slate-300 text-slate-700 text-[11px] font-bold">Cancel</span>
                            </div>
                        </div>

                        <!-- Option 2: Roman Urdu -->
                        <div @click="selectLanguage('roman_ur')"
                             class="pl-lang-card"
                             :class="{ 'is-selected': selectedLanguage === 'roman_ur' }">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="w-11 h-11 rounded-xl font-black text-sm flex items-center justify-center shadow-sm shrink-0"
                                          style="background: linear-gradient(135deg, #16A34A 0%, #059669 100%); color: #FFFFFF;">
                                        UR
                                    </span>
                                    <div>
                                        <div class="text-[15.5px] font-extrabold text-[#0B2863]">Roman Urdu</div>
                                        <div class="text-[12px] font-medium text-slate-600">Clear, easy-to-read Roman Urdu for all 6 software popups &amp; errors</div>
                                    </div>
                                </div>
                                <span class="w-6 h-6 rounded-full border-2 flex items-center justify-center shrink-0"
                                      :class="selectedLanguage === 'roman_ur' ? 'border-[#0866D9] bg-[#0866D9] text-white' : 'border-slate-300 bg-white'">
                                    <i x-show="selectedLanguage === 'roman_ur'" class="fa-solid fa-check text-[11px]"></i>
                                </span>
                            </div>
                            <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 px-3.5 py-2.5 text-[12px] text-slate-700 leading-relaxed">
                                <span class="font-bold text-emerald-900">Misal:</span>
                                "Kya aap waqai yeh record delete karna chahte hain?" &rarr;
                                <span class="px-2 py-0.5 rounded bg-red-600 text-white text-[11px] font-bold">Delete Karen</span>
                                <span class="px-2 py-0.5 rounded bg-white border border-slate-300 text-slate-700 text-[11px] font-bold">Mansookh</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-200">
                        <div class="text-[12.5px] font-semibold text-slate-600">
                            Selected Mode:
                            <span class="font-extrabold text-[#0866D9]" x-text="selectedLanguage === 'roman_ur' ? 'Roman Urdu' : 'English'"></span>
                            <span x-show="selectedLanguage !== savedLanguage" class="ml-2 px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold">
                                Unsaved Change — Click Save to Apply Globally
                            </span>
                        </div>
                        <button type="submit"
                                style="background: linear-gradient(95deg, #0052B4 0%, #0866D9 100%); color: #FFFFFF;"
                                class="px-6 py-2.5 rounded-xl hover:opacity-95 text-[13px] font-extrabold shadow-md inline-flex items-center gap-2 cursor-pointer border-0">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Save Language Setting</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function popupLanguageSettingsPage() {
            return {
                savedLanguage: @json($currentLanguage),
                selectedLanguage: @json($currentLanguage),
                selectLanguage(lang) {
                    this.selectedLanguage = lang === 'roman_ur' ? 'roman_ur' : 'en';
                }
            };
        }
    </script>
</x-app-layout>
