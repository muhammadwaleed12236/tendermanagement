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
        @media (max-width: 1180px) {
            .cp-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 560px) {
            .cp-kpi-grid { grid-template-columns: minmax(0, 1fr); }
        }
        .cp-kpi-card {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            padding: 15px 14px 22px;
            display: flex;
            align-items: center;
            gap: 12px;
            border: 2px solid #173870;
            background: linear-gradient(180deg, #FFFFFF 0%, #EAF0FA 100%);
            min-height: 100px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .cp-kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.10);
        }
        .cp-kpi-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 26px;
            pointer-events: none;
            z-index: 1;
        }
        .cp-kpi-ico {
            position: relative;
            z-index: 2;
            width: 48px;
            height: 48px;
            border-radius: 14px;
            border-top: 1.5px solid rgba(255, 255, 255, 0.4);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            flex-shrink: 0;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .cp-kpi-card:hover .cp-kpi-ico {
            transform: scale(1.08) rotate(-4deg);
        }
        .cp-kpi-body {
            position: relative;
            z-index: 2;
            flex: 1;
            min-width: 0;
            text-align: center;
        }
        .cp-kpi-label {
            font-size: 13.5px;
            font-weight: 700;
            line-height: 1.25;
            margin-bottom: 3px;
        }
        .cp-kpi-val {
            font-size: clamp(16px, 1.3vw, 20px);
            font-weight: 800;
            line-height: 1.15;
            color: #111111;
            word-break: break-word;
        }
        .cp-pal-navy { background: linear-gradient(180deg, #FFFFFF 0%, #EAF0FA 100%); border-color: #173870; }
        .cp-pal-navy .cp-kpi-ico { background: #173870; border-bottom: 4px solid #0b1c3b; box-shadow: 0 8px 18px rgba(23, 56, 112, 0.35); }
        .cp-pal-navy .cp-kpi-label { color: #173870; }

        .cp-pal-green { background: linear-gradient(180deg, #FFFFFF 0%, #EDF5E9 100%); border-color: #315D32; }
        .cp-pal-green .cp-kpi-ico { background: #315D32; border-bottom: 4px solid #183219; box-shadow: 0 8px 18px rgba(49, 93, 50, 0.35); }
        .cp-pal-green .cp-kpi-label { color: #315D32; }

        .cp-pal-orange { background: linear-gradient(180deg, #FFFFFF 0%, #FFF0DF 100%); border-color: #B94E00; }
        .cp-pal-orange .cp-kpi-ico { background: #B94E00; border-bottom: 4px solid #6b2b00; box-shadow: 0 8px 18px rgba(185, 78, 0, 0.35); }
        .cp-pal-orange .cp-kpi-label { color: #B94E00; }

        .cp-pal-cyan { background: linear-gradient(180deg, #FFFFFF 0%, #E4F4F8 100%); border-color: #08718A; }
        .cp-pal-cyan .cp-kpi-ico { background: #08718A; border-bottom: 4px solid #044150; box-shadow: 0 8px 18px rgba(8, 113, 138, 0.35); }
        .cp-pal-cyan .cp-kpi-label { color: #08718A; }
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

            <!-- Statutory Registration KPI Cards (Tender Register Lock PDF Curved-Wave Standard) -->
            <div class="cp-kpi-grid">
                <div class="cp-kpi-card cp-pal-navy">
                    <span class="cp-kpi-ico"><i class="fa-solid fa-landmark"></i></span>
                    <div class="cp-kpi-body">
                        <div class="cp-kpi-label">FBR NTN Registration</div>
                        <div class="cp-kpi-val">{{ $profile['ntn'] }}</div>
                    </div>
                    <svg class="cp-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C9D6F0" fill-opacity="0.65"/>
                        <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C9D6F0" fill-opacity="0.95"/>
                    </svg>
                </div>
                <div class="cp-kpi-card cp-pal-green">
                    <span class="cp-kpi-ico"><i class="fa-solid fa-file-invoice"></i></span>
                    <div class="cp-kpi-body">
                        <div class="cp-kpi-label">Sales Tax (GST / STRN)</div>
                        <div class="cp-kpi-val">{{ $profile['gst'] }}</div>
                    </div>
                    <svg class="cp-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C8DEC9" fill-opacity="0.65"/>
                        <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C8DEC9" fill-opacity="0.95"/>
                    </svg>
                </div>
                <div class="cp-kpi-card cp-pal-orange">
                    <span class="cp-kpi-ico"><i class="fa-solid fa-receipt"></i></span>
                    <div class="cp-kpi-body">
                        <div class="cp-kpi-label">Sindh Revenue Board (SRB)</div>
                        <div class="cp-kpi-val">{{ $profile['srb'] }}</div>
                    </div>
                    <svg class="cp-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#F8D7B8" fill-opacity="0.65"/>
                        <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#F8D7B8" fill-opacity="0.95"/>
                    </svg>
                </div>
                <div class="cp-kpi-card cp-pal-cyan">
                    <span class="cp-kpi-ico"><i class="fa-solid fa-building-columns"></i></span>
                    <div class="cp-kpi-body">
                        <div class="cp-kpi-label">Active ERP Departments</div>
                        <div class="cp-kpi-val">{{ str_pad((string) $departmentsCount, 2, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <svg class="cp-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#BFE3EB" fill-opacity="0.65"/>
                        <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#BFE3EB" fill-opacity="0.95"/>
                    </svg>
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
