<x-app-layout>
    <style>
        .cp-shell {
            font-family: var(--erp-font-family, 'Inter', system-ui, sans-serif);
            background: linear-gradient(180deg, #E2EEFB 0%, #F5F8FE 55%, #E7F1FC 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 20px 42px;
            color: #0B2863;
        }
        .cp-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            box-sizing: border-box;
            font-style: normal !important;
        }
        .cp-wrap {
            max-width: 1380px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .cp-banner {
            border-radius: 16px;
            border: 2px solid #FFFFFF;
            background: linear-gradient(95deg, #0052B4 0%, #0866D9 52%, #0EA5E9 100%);
            padding: 18px 24px;
            color: #FFFFFF;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            box-shadow: 0 8px 24px rgba(0, 82, 180, 0.20);
        }
        .cp-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }
        @media (max-width: 960px) {
            .cp-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        .cp-kpi-card {
            background: #FFFFFF;
            border: 1.5px solid #C9E1FF;
            border-radius: 14px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 4px 12px rgba(21, 101, 192, 0.08);
        }
        .cp-kpi-ico {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
            box-shadow: 0 5px 12px rgba(15, 23, 42, 0.16);
        }
        .cp-card {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(21, 101, 192, 0.10);
        }
        .cp-section-bar {
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            min-height: 44px;
        }
        .cp-curved-tab {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 7px 16px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 800;
        }
        .cp-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }
        @media (max-width: 960px) {
            .cp-grid-2 { grid-template-columns: minmax(0, 1fr); }
        }
    </style>

    <div class="cp-shell" x-data="{ clientQuery: '' }">
        <div class="cp-wrap">

            <!-- Corporate Master Header -->
            <div class="cp-banner">
                <div class="flex items-center gap-4 min-w-0">
                    <div class="w-16 h-16 rounded-2xl bg-white p-2 flex items-center justify-center shadow shrink-0">
                        @if(file_exists(public_path('images/ame-logo.png')))
                            <img src="{{ asset('images/ame-logo.png') }}" alt="AME Logo" class="max-h-full max-w-full object-contain">
                        @else
                            <span class="text-xl font-black text-[#0B2863]">ame</span>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-2xl font-extrabold m-0">{{ $profile['name'] }}</h1>
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-400 text-[#0B2863] text-[11px] font-extrabold">Established 2004</span>
                        </div>
                        <p class="text-sm text-sky-100 font-semibold mt-0.5 mb-0">{{ $profile['tagline'] }} &bull; {{ implode(' | ', $profile['cities']) }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('company.profile.download') }}" class="px-4 py-2 rounded-lg bg-[#DC2626] hover:bg-red-700 text-white text-xs font-bold no-underline inline-flex items-center gap-2 shadow">
                        <i class="fa-solid fa-file-pdf"></i> Official Profile PDF
                    </a>
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-lg bg-white text-[#0B2863] text-xs font-bold no-underline inline-flex items-center gap-2 shadow">
                        <i class="fa-solid fa-arrow-left"></i> Back To Dashboard
                    </a>
                </div>
            </div>

            <!-- Statutory Registration KPI Cards -->
            <div class="cp-kpi-grid">
                <div class="cp-kpi-card">
                    <span class="cp-kpi-ico" style="background:#0866D9;"><i class="fa-solid fa-landmark"></i></span>
                    <div>
                        <div class="text-xs font-bold text-slate-500">FBR NTN Registration</div>
                        <div class="text-lg font-extrabold text-[#0B2863]">{{ $profile['ntn'] }}</div>
                    </div>
                </div>
                <div class="cp-kpi-card">
                    <span class="cp-kpi-ico" style="background:#16A34A;"><i class="fa-solid fa-file-invoice"></i></span>
                    <div>
                        <div class="text-xs font-bold text-slate-500">Sales Tax (GST / STRN)</div>
                        <div class="text-lg font-extrabold text-[#0B2863]">{{ $profile['gst'] }}</div>
                    </div>
                </div>
                <div class="cp-kpi-card">
                    <span class="cp-kpi-ico" style="background:#F59E0B;"><i class="fa-solid fa-receipt"></i></span>
                    <div>
                        <div class="text-xs font-bold text-slate-500">Sindh Revenue Board (SRB)</div>
                        <div class="text-lg font-extrabold text-[#0B2863]">{{ $profile['srb'] }}</div>
                    </div>
                </div>
                <div class="cp-kpi-card">
                    <span class="cp-kpi-ico" style="background:#0284C7;"><i class="fa-solid fa-building-columns"></i></span>
                    <div>
                        <div class="text-xs font-bold text-slate-500">Active ERP Departments</div>
                        <div class="text-lg font-extrabold text-[#0B2863]">{{ str_pad((string) $departmentsCount, 2, '0', STR_PAD_LEFT) }}</div>
                    </div>
                </div>
            </div>

            <!-- Row 1: Introduction + Leadership & Contact -->
            <div class="cp-grid-2">
                <div class="cp-card">
                    <div class="cp-section-bar">
                        <div class="flex items-stretch">
                            <div class="cp-curved-tab"><i class="fa-solid fa-briefcase"></i><span>Corporate Overview &amp; Leadership</span></div>
                            <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div class="p-5 space-y-4">
                        <div class="px-3.5 py-2 rounded-lg bg-[#EFF6FF] border border-[#BFD7F4] text-xs font-extrabold text-[#0052B4]">
                            <i class="fa-solid fa-award mr-1.5 text-amber-500"></i> {{ $profile['status_badge'] }}
                        </div>
                        <p class="text-[13.5px] leading-relaxed text-slate-700 m-0">{{ $profile['introduction'] }}</p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                            <div class="p-3 rounded-xl bg-[#F8FBFF] border border-[#C9E1FF]">
                                <div class="text-xs font-extrabold text-[#0866D9] mb-1"><i class="fa-solid fa-eye mr-1"></i> Our Vision</div>
                                <p class="text-xs text-slate-600 m-0 leading-relaxed">{{ $profile['vision'] }}</p>
                            </div>
                            <div class="p-3 rounded-xl bg-[#F8FBFF] border border-[#C9E1FF]">
                                <div class="text-xs font-extrabold text-[#16A34A] mb-1"><i class="fa-solid fa-bullseye mr-1"></i> Our Mission</div>
                                <p class="text-xs text-slate-600 m-0 leading-relaxed">{{ $profile['mission'] }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="p-3 rounded-xl bg-amber-50/70 border border-amber-200">
                                <div class="text-xs font-extrabold text-amber-800 mb-1"><i class="fa-solid fa-certificate mr-1"></i> Government License</div>
                                <p class="text-xs text-slate-700 m-0 leading-relaxed">{{ $profile['license'] }}</p>
                            </div>
                            <div class="p-3 rounded-xl bg-emerald-50/70 border border-emerald-200">
                                <div class="text-xs font-extrabold text-emerald-800 mb-1"><i class="fa-solid fa-trophy mr-1"></i> Achievement</div>
                                <p class="text-xs text-slate-700 m-0 leading-relaxed">{{ $profile['achievement'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="cp-card">
                    <div class="cp-section-bar">
                        <div class="flex items-stretch">
                            <div class="cp-curved-tab"><i class="fa-solid fa-address-card"></i><span>Proprietor &amp; Key Contact Details</span></div>
                            <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div class="p-5 space-y-4">
                        <div class="p-4 rounded-xl bg-[#F5F8FE] border border-[#C9E1FF] space-y-2.5 text-[13px]">
                            <div class="flex justify-between gap-2 border-b border-[#E2EEFB] pb-2">
                                <span class="font-bold text-slate-500">Proprietor</span>
                                <strong class="text-[#0B2863]">{{ $profile['proprietor'] }}</strong>
                            </div>
                            <div class="flex justify-between gap-2 border-b border-[#E2EEFB] pb-2">
                                <span class="font-bold text-slate-500">Primary Contact</span>
                                <strong class="text-[#0B2863]">{{ $profile['phone_primary'] }}</strong>
                            </div>
                            <div class="flex justify-between gap-2 border-b border-[#E2EEFB] pb-2">
                                <span class="font-bold text-slate-500">Official Contact</span>
                                <strong class="text-[#0B2863]">{{ $profile['phone_secondary'] }}</strong>
                            </div>
                            <div class="flex justify-between gap-2 border-b border-[#E2EEFB] pb-2">
                                <span class="font-bold text-slate-500">Official Email</span>
                                <strong class="text-[#0866D9]">{{ $profile['email'] }}</strong>
                            </div>
                            <div class="flex justify-between gap-2 border-b border-[#E2EEFB] pb-2">
                                <span class="font-bold text-slate-500">Website Portal</span>
                                <strong class="text-[#0866D9]">{{ $profile['website'] }}</strong>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span class="font-bold text-slate-500 shrink-0">Head Office</span>
                                <strong class="text-[#0B2863] text-right">{{ $profile['address'] }}</strong>
                            </div>
                        </div>

                        <div>
                            <div class="text-xs font-extrabold text-[#0B2863] mb-2"><i class="fa-solid fa-star text-amber-500 mr-1.5"></i> Key Institutional Strengths</div>
                            <ul class="space-y-1.5 m-0 pl-0 list-none text-xs text-slate-700">
                                @foreach($profile['key_points'] as $pt)
                                    <li class="flex items-start gap-2">
                                        <i class="fa-solid fa-circle-check text-emerald-600 mt-0.5"></i>
                                        <span>{{ $pt }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 2: Services Range -->
            <div class="cp-card">
                <div class="cp-section-bar">
                    <div class="flex items-stretch">
                        <div class="cp-curved-tab"><i class="fa-solid fa-layer-group"></i><span>Services &amp; Supply Portfolio</span></div>
                        <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>
                </div>
                <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="p-4 rounded-xl bg-[#F8FBFF] border border-[#C9E1FF]">
                        <h3 class="text-sm font-extrabold text-[#0052B4] m-0 mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-boxes-stacked"></i> General Order Supplies
                        </h3>
                        <ul class="space-y-2 m-0 pl-0 list-none text-xs text-slate-700 font-medium">
                            @foreach($profile['services_general'] as $svc)
                                <li class="flex items-start gap-2">
                                    <i class="fa-solid fa-check text-[#0866D9] mt-0.5"></i>
                                    <span>{{ $svc }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="p-4 rounded-xl bg-[#F8FBFF] border border-[#C9E1FF]">
                        <h3 class="text-sm font-extrabold text-[#15803D] m-0 mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-screwdriver-wrench"></i> Service Provider &amp; Engineering Works
                        </h3>
                        <ul class="space-y-2 m-0 pl-0 list-none text-xs text-slate-700 font-medium">
                            @foreach($profile['services_provider'] as $svc)
                                <li class="flex items-start gap-2">
                                    <i class="fa-solid fa-check text-[#16A34A] mt-0.5"></i>
                                    <span>{{ $svc }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Row 3: Government & Institutional Clientele -->
            <div class="cp-card">
                <div class="cp-section-bar">
                    <div class="flex items-stretch">
                        <div class="cp-curved-tab"><i class="fa-solid fa-handshake"></i><span>Government &amp; Institutional Clients Directory</span></div>
                        <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>
                    <div class="px-4 flex items-center">
                        <input type="text" x-model="clientQuery" placeholder="Filter Client Department..." class="px-3 py-1.5 rounded-lg border border-[#9DC0EC] text-xs font-semibold w-56 focus:outline-none">
                    </div>
                </div>

                <div class="p-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2.5">
                    @foreach($profile['clients'] as $client)
                        <div x-show="!clientQuery || '{{ strtolower($client) }}'.includes(clientQuery.toLowerCase())"
                             class="px-3.5 py-2.5 rounded-xl bg-[#F8FBFF] border border-[#DCEBFA] flex items-center gap-2.5 text-xs font-bold text-[#0B2863]">
                            <i class="fa-solid fa-building-flag text-[#0866D9] shrink-0"></i>
                            <span>{{ $client }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
