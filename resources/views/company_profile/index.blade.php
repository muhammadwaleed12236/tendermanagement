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
            border-radius: 14px;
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
            border-radius: 14px;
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
            border-radius: 10px;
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
            border-radius: 14px;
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

    <div class="cp-shell" x-data="{ clientQuery: '', editModal: null }">
        <div class="cp-wrap">

            @if(session('success'))
                <div class="px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs font-bold flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="px-4 py-3 rounded-xl bg-rose-50 border border-rose-300 text-rose-800 text-xs font-bold space-y-1">
                    @foreach($errors->all() as $err)
                        <div><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <!-- Corporate Master Header -->
            <div class="cp-banner">
                <div class="flex items-center gap-4 min-w-0">
                    <div class="w-16 h-16 rounded-xl bg-white p-2 flex items-center justify-center shadow shrink-0">
                        @if(file_exists(public_path('images/ame-logo.png')))
                            <img src="{{ asset('images/ame-logo.png') }}" alt="AME Logo" class="max-h-full max-w-full object-contain">
                        @else
                            <span class="text-xl font-black text-[#0B2863]">ame</span>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-2xl font-extrabold m-0">{{ $profile['name'] }}</h1>
                            <span class="px-2.5 py-0.5 rounded-lg bg-amber-400 text-[#0B2863] text-[11px] font-extrabold">Established 2004</span>
                        </div>
                        <p class="text-sm text-sky-100 font-semibold mt-0.5 mb-0">{{ $profile['tagline'] }} &bull; {{ implode(' | ', $profile['cities']) }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    @if(!empty($canEditProfile))
                        <button type="button" @click="editModal = 'header_tax'" class="px-3.5 py-2 rounded-lg bg-amber-400 hover:bg-amber-300 text-[#0B2863] text-xs font-extrabold border-0 cursor-pointer inline-flex items-center gap-1.5 shadow">
                            <i class="fa-solid fa-pen-to-square"></i> Edit Header &amp; Tax
                        </button>
                    @endif
                    <a href="{{ route('company.profile.official') }}" target="_blank" class="px-4 py-2 rounded-lg bg-[#DC2626] hover:bg-red-700 text-white text-xs font-bold no-underline inline-flex items-center gap-2 shadow">
                        <i class="fa-solid fa-file-pdf"></i> Official Profile PDF
                    </a>
                    <a href="{{ route('company.profile.download') }}" class="px-3.5 py-2 rounded-lg bg-[#0F2C6B] hover:bg-[#081F4E] text-white text-xs font-bold no-underline inline-flex items-center gap-1.5 border border-sky-400/40 shadow" title="Download {{ $pdfMeta['filename'] ?? 'Company Profile PDF' }}">
                        <i class="fa-solid fa-download"></i> Download PDF
                    </a>
                    @if(!empty($canEditProfile))
                        <button type="button" @click="editModal = 'upload_pdf'" class="px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold border-0 cursor-pointer inline-flex items-center gap-1.5 shadow" title="Upload Updated Profile PDF">
                            <i class="fa-solid fa-cloud-arrow-up"></i> Upload PDF
                        </button>
                    @endif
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
                    <span class="cp-kpi-ico"><i class="fa-solid fa-sitemap"></i></span>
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
                        @if(!empty($canEditProfile))
                            <div class="px-3 flex items-center">
                                <button type="button" @click="editModal = 'overview'" class="px-3 py-1 rounded-lg bg-[#EFF6FF] hover:bg-blue-100 text-[#0866D9] border border-[#93C5FD] text-[11.5px] font-extrabold cursor-pointer inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </button>
                            </div>
                        @endif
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
                        @if(!empty($canEditProfile))
                            <div class="px-3 flex items-center">
                                <button type="button" @click="editModal = 'contact_keypoints'" class="px-3 py-1 rounded-lg bg-[#EFF6FF] hover:bg-blue-100 text-[#0866D9] border border-[#93C5FD] text-[11.5px] font-extrabold cursor-pointer inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </button>
                            </div>
                        @endif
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
                    @if(!empty($canEditProfile))
                        <div class="px-4 flex items-center">
                            <button type="button" @click="editModal = 'services'" class="px-3 py-1 rounded-lg bg-[#EFF6FF] hover:bg-blue-100 text-[#0866D9] border border-[#93C5FD] text-[11.5px] font-extrabold cursor-pointer inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-pen-to-square"></i> Edit Services
                            </button>
                        </div>
                    @endif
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
                    <div class="px-4 flex items-center gap-2">
                        <input type="text" x-model="clientQuery" placeholder="Filter Client Department..." class="px-3 py-1.5 rounded-lg border border-[#9DC0EC] text-xs font-semibold w-56 focus:outline-none">
                        @if(!empty($canEditProfile))
                            <button type="button" @click="editModal = 'clients'" class="px-3 py-1.5 rounded-lg bg-[#EFF6FF] hover:bg-blue-100 text-[#0866D9] border border-[#93C5FD] text-[11.5px] font-extrabold cursor-pointer inline-flex items-center gap-1.5 shrink-0">
                                <i class="fa-solid fa-pen-to-square"></i> Edit Clients
                            </button>
                        @endif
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

            <!-- Section-Wise Company Profile Edit Modal (P22) -->
            @if(!empty($canEditProfile))
                <div x-show="editModal !== null" x-cloak style="position:fixed;inset:0;z-index:80;background:rgba(15,23,42,0.58);backdrop-filter:blur(4px);">
                    <div @click.self="editModal = null" style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;padding:16px;box-sizing:border-box;">
                    <div @click.stop style="width:100%;max-width:680px;max-height:90vh;background:#FFFFFF;border:2px solid #1565C0;border-radius:16px;overflow:hidden;box-shadow:0 24px 48px rgba(0,30,80,0.3);display:flex;flex-direction:column;">
                        <div style="background:linear-gradient(90deg,#0052B4 0%,#0866D9 100%);color:#FFFFFF;padding:13px 18px;display:flex;align-items:center;justify-content:space-between;">
                            <div style="font-size:15px;font-weight:800;display:flex;align-items:center;gap:8px;">
                                <i class="fa-solid fa-pen-to-square"></i>
                                <span x-text="editModal === 'header_tax' ? 'Edit Company Header & Tax Registration' : (editModal === 'overview' ? 'Edit Corporate Overview, Vision & Mission' : (editModal === 'contact_keypoints' ? 'Edit Proprietor, Contact Details & Key Points' : (editModal === 'services' ? 'Edit Services & Supply Portfolio' : (editModal === 'upload_pdf' ? 'Upload Updated Company Profile PDF' : 'Edit Clients Directory'))))"></span>
                            </div>
                            <button type="button" @click="editModal = null" style="background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.4);color:#fff;width:30px;height:30px;border-radius:8px;cursor:pointer;font-size:16px;">&times;</button>
                        </div>

                        <div style="padding:18px;overflow-y:auto;flex:1;">
                            <!-- Form 1: Header & Tax -->
                            <form x-show="editModal === 'header_tax'" method="POST" action="{{ route('company.profile.update-section') }}" class="space-y-3">
                                @csrf
                                <input type="hidden" name="section" value="header_tax">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Company Name</label>
                                        <input type="text" name="name" value="{{ $profile['name'] }}" required class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Established</label>
                                        <input type="text" name="established" value="{{ $profile['established'] }}" required class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Main Tagline</label>
                                        <input type="text" name="tagline" value="{{ $profile['tagline'] }}" required class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Operating Cities (comma or | separated)</label>
                                        <input type="text" name="cities_text" value="{{ implode(', ', $profile['cities']) }}" required class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-extrabold text-[#0B2863] mb-1">FBR NTN</label>
                                        <input type="text" name="ntn" value="{{ $profile['ntn'] }}" required class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-extrabold text-[#0B2863] mb-1">GST / STRN</label>
                                        <input type="text" name="gst" value="{{ $profile['gst'] }}" required class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-extrabold text-[#0B2863] mb-1">SRB Registration</label>
                                        <input type="text" name="srb" value="{{ $profile['srb'] }}" required class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">
                                    </div>
                                </div>
                                <div class="flex justify-end gap-2 pt-3 border-t border-slate-200">
                                    <button type="button" @click="editModal = null" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-bold cursor-pointer">Cancel</button>
                                    <button type="submit" class="px-4 py-2 rounded-lg border-0 bg-[#16A34A] text-white text-xs font-bold cursor-pointer">Save Changes</button>
                                </div>
                            </form>

                            <!-- Form 2: Corporate Overview -->
                            <form x-show="editModal === 'overview'" method="POST" action="{{ route('company.profile.update-section') }}" class="space-y-3">
                                @csrf
                                <input type="hidden" name="section" value="overview">
                                <div>
                                    <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Certification / Status Badge</label>
                                    <input type="text" name="status_badge" value="{{ $profile['status_badge'] }}" required class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">
                                </div>
                                <div>
                                    <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Introduction</label>
                                    <textarea name="introduction" rows="3" required class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">{{ $profile['introduction'] }}</textarea>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Our Vision</label>
                                        <textarea name="vision" rows="3" required class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">{{ $profile['vision'] }}</textarea>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Our Mission</label>
                                        <textarea name="mission" rows="3" required class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">{{ $profile['mission'] }}</textarea>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Government License</label>
                                        <textarea name="license" rows="2" required class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">{{ $profile['license'] }}</textarea>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Achievement</label>
                                        <textarea name="achievement" rows="2" required class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">{{ $profile['achievement'] }}</textarea>
                                    </div>
                                </div>
                                <div class="flex justify-end gap-2 pt-3 border-t border-slate-200">
                                    <button type="button" @click="editModal = null" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-bold cursor-pointer">Cancel</button>
                                    <button type="submit" class="px-4 py-2 rounded-lg border-0 bg-[#16A34A] text-white text-xs font-bold cursor-pointer">Save Changes</button>
                                </div>
                            </form>

                            <!-- Form 3: Contact & Key Points -->
                            <form x-show="editModal === 'contact_keypoints'" method="POST" action="{{ route('company.profile.update-section') }}" class="space-y-3">
                                @csrf
                                <input type="hidden" name="section" value="contact_keypoints">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Proprietor</label>
                                        <input type="text" name="proprietor" value="{{ $profile['proprietor'] }}" required class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Primary Contact</label>
                                        <input type="text" name="phone_primary" value="{{ $profile['phone_primary'] }}" required class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Official Contact</label>
                                        <input type="text" name="phone_secondary" value="{{ $profile['phone_secondary'] }}" class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Official Email</label>
                                        <input type="text" name="email" value="{{ $profile['email'] }}" required class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Website Portal</label>
                                        <input type="text" name="website" value="{{ $profile['website'] }}" required class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Head Office Address</label>
                                        <input type="text" name="address" value="{{ $profile['address'] }}" required class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Key Institutional Strengths (One per line)</label>
                                    <textarea name="key_points_text" rows="5" required class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">{{ implode("\n", $profile['key_points']) }}</textarea>
                                </div>
                                <div class="flex justify-end gap-2 pt-3 border-t border-slate-200">
                                    <button type="button" @click="editModal = null" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-bold cursor-pointer">Cancel</button>
                                    <button type="submit" class="px-4 py-2 rounded-lg border-0 bg-[#16A34A] text-white text-xs font-bold cursor-pointer">Save Changes</button>
                                </div>
                            </form>

                            <!-- Form 4: Services Portfolio -->
                            <form x-show="editModal === 'services'" method="POST" action="{{ route('company.profile.update-section') }}" class="space-y-3">
                                @csrf
                                <input type="hidden" name="section" value="services">
                                <div>
                                    <label class="block text-xs font-extrabold text-[#0B2863] mb-1">General Order Supplies (One per line)</label>
                                    <textarea name="services_general_text" rows="5" required class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">{{ implode("\n", $profile['services_general']) }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Service Provider &amp; Engineering Works (One per line)</label>
                                    <textarea name="services_provider_text" rows="5" required class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">{{ implode("\n", $profile['services_provider']) }}</textarea>
                                </div>
                                <div class="flex justify-end gap-2 pt-3 border-t border-slate-200">
                                    <button type="button" @click="editModal = null" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-bold cursor-pointer">Cancel</button>
                                    <button type="submit" class="px-4 py-2 rounded-lg border-0 bg-[#16A34A] text-white text-xs font-bold cursor-pointer">Save Changes</button>
                                </div>
                            </form>

                            <!-- Form 5: Clients Directory -->
                            <form x-show="editModal === 'clients'" method="POST" action="{{ route('company.profile.update-section') }}" class="space-y-3">
                                @csrf
                                <input type="hidden" name="section" value="clients">
                                <div>
                                    <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Government &amp; Institutional Clients (One department per line)</label>
                                    <textarea name="clients_text" rows="10" required class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] text-xs font-semibold">{{ implode("\n", $profile['clients']) }}</textarea>
                                </div>
                                <div class="flex justify-end gap-2 pt-3 border-t border-slate-200">
                                    <button type="button" @click="editModal = null" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-bold cursor-pointer">Cancel</button>
                                    <button type="submit" class="px-4 py-2 rounded-lg border-0 bg-[#16A34A] text-white text-xs font-bold cursor-pointer">Save Changes</button>
                                </div>
                            </form>

                            <!-- Form 6: Upload Updated Company Profile PDF -->
                            <form x-show="editModal === 'upload_pdf'"
                                  method="POST"
                                  action="{{ route('company.profile.upload-pdf') }}"
                                  enctype="multipart/form-data"
                                  class="space-y-4"
                                  x-data="{ uploading: false, progress: 0, errMsg: '', fileName: '' }"
                                  @submit="
                                      const input = $el.querySelector('input[type=file]');
                                      const file = input?.files?.[0];
                                      if (!file) { $event.preventDefault(); errMsg = 'Please select a PDF file.'; return; }
                                      if (file.size <= 1500000) { uploading = true; return; }
                                      $event.preventDefault();
                                      uploading = true; errMsg = ''; progress = 5;
                                      (async () => {
                                          try {
                                              const chunkSize = 750 * 1024;
                                              const totalChunks = Math.ceil(file.size / chunkSize);
                                              const chunkId = 'cp_' + Date.now();
                                              const csrf = document.querySelector('meta[name=csrf-token]')?.content || '';
                                              for (let i = 0; i < totalChunks; i++) {
                                                  const slice = file.slice(i * chunkSize, (i + 1) * chunkSize);
                                                  const fd = new FormData();
                                                  fd.append('_token', csrf);
                                                  fd.append('chunk_id', chunkId);
                                                  fd.append('chunk_index', String(i));
                                                  fd.append('total_chunks', String(totalChunks));
                                                  fd.append('original_name', file.name);
                                                  fd.append('chunk_data', slice, 'chunk.bin');
                                                  const res = await fetch('{{ route('company.profile.upload-pdf') }}', { method: 'POST', headers: { 'Accept': 'application/json' }, body: fd });
                                                  const json = await res.json();
                                                  if (!res.ok || !json.ok) { throw new Error(json.message || 'Upload failed.'); }
                                                  progress = Math.round(((i + 1) / totalChunks) * 100);
                                              }
                                              await window.erpPopup.success('Updated Company Profile PDF uploaded successfully!');
                                              window.location.reload();
                                          } catch (e) {
                                              uploading = false;
                                              errMsg = e?.message || 'Unable to upload PDF. Please try again.';
                                          }
                                      })();
                                  ">
                                @csrf
                                <div class="p-3 rounded-xl bg-[#F8FBFF] border border-[#DCEBFA] text-xs space-y-1">
                                    <div class="font-bold text-[#0B2863]">Active Download File</div>
                                    <div class="flex flex-wrap items-center justify-between gap-2 text-slate-600">
                                        <span class="font-semibold"><i class="fa-solid fa-file-pdf text-rose-600 mr-1.5"></i>{{ $pdfMeta['filename'] ?? 'Al-Madina-Enterprises-Company-Profile.pdf' }}</span>
                                        <span class="text-[11px] font-bold">
                                            @if(!empty($pdfMeta['size'])) {{ $pdfMeta['size'] }} @endif
                                            @if(!empty($pdfMeta['is_custom']) && !empty($pdfMeta['updated_at'])) &bull; Updated {{ $pdfMeta['updated_at'] }} @endif
                                        </span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-extrabold text-[#0B2863] mb-1.5">Select Updated PDF</label>
                                    <input type="file"
                                           name="profile_pdf"
                                           accept="application/pdf,.pdf"
                                           required
                                           @change="fileName = $event.target.files[0]?.name || ''"
                                           class="w-full px-3 py-2 rounded-lg border border-[#9DC0EC] bg-white text-xs font-semibold cursor-pointer">
                                    <div class="text-[11px] text-slate-500 mt-1">Uploaded PDF replaces the file served by Download PDF.</div>
                                </div>

                                <div x-show="uploading" style="display:none;" class="space-y-1.5">
                                    <div class="text-xs font-bold text-[#0866D9]">Uploading PDF... <span x-show="progress > 0" x-text="progress + '%'"></span></div>
                                    <div class="w-full h-2 rounded-full bg-slate-200 overflow-hidden">
                                        <div class="h-full bg-[#16A34A] transition-all duration-150" :style="'width:' + (progress > 0 ? progress : 45) + '%'"></div>
                                    </div>
                                </div>

                                <div x-show="errMsg" style="display:none;" class="px-3 py-2 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold" x-text="errMsg"></div>

                                <div class="flex justify-end gap-2 pt-3 border-t border-slate-200">
                                    <button type="button" @click="editModal = null" :disabled="uploading" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-bold cursor-pointer">Cancel</button>
                                    <button type="submit" :disabled="uploading" class="px-4 py-2 rounded-lg border-0 bg-[#16A34A] text-white text-xs font-bold cursor-pointer inline-flex items-center gap-1.5">
                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                        <span>Save PDF</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
