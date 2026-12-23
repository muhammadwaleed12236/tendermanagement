<x-app-layout>
    <style>
        .ts-shell {
            font-family: var(--erp-font-family, 'Inter', system-ui, sans-serif);
            background: linear-gradient(180deg, #E2EEFB 0%, #F5F8FE 55%, #E7F1FC 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 20px 42px;
            color: #0B2863;
        }
        .ts-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            box-sizing: border-box;
            font-style: normal !important;
        }
        .ts-wrap {
            max-width: 1420px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .ts-banner {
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
        .ts-page-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .ts-page-tab {
            padding: 7px 14px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            border: 1.5px solid #9DC0EC;
            background: #FFFFFF;
            color: #0B2863;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: all 0.16s ease;
        }
        .ts-page-tab.is-active {
            background: #0866D9;
            border-color: #0866D9;
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(8, 102, 217, 0.25);
        }
        .ts-grid {
            display: grid;
            grid-template-columns: 235px minmax(0, 1fr);
            gap: 16px;
            align-items: start;
        }
        @media (max-width: 980px) {
            .ts-grid { grid-template-columns: minmax(0, 1fr); }
        }
        .ts-card {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 5px 16px rgba(21, 101, 192, 0.10);
        }
        .ts-sec-bar {
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            min-height: 42px;
            display: flex;
            align-items: stretch;
            justify-content: space-between;
        }
        .ts-curved-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 800;
        }
        .ts-mod-link {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 9px 11px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 700;
            color: #0B2863;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .ts-mod-link:hover { background: #EBF3FE; }
        .ts-mod-link.is-active {
            background: #0866D9;
            color: #FFFFFF;
            box-shadow: 0 3px 10px rgba(8, 102, 217, 0.25);
        }
        .ts-main-split {
            display: grid;
            grid-template-columns: 1.25fr 1fr;
            gap: 14px;
            align-items: start;
        }
        @media (max-width: 1120px) {
            .ts-main-split { grid-template-columns: minmax(0, 1fr); }
        }
        .ts-color-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            padding: 10px 12px;
            background: #F5F8FE;
            border-bottom: 1.5px solid #C9E1FF;
        }
        .ts-ctab-btn {
            padding: 5px 11px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid #BFD7F4;
            background: #FFFFFF;
            color: #0B2863;
            cursor: pointer;
        }
        .ts-ctab-btn.is-active {
            background: #0866D9;
            border-color: #0866D9;
            color: #FFFFFF;
        }
        .ts-color-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 6px 10px;
            border-radius: 9px;
            background: #F8FBFF;
            border: 1px solid #DCEBFA;
            font-size: 12px;
        }
        .ts-hex-wrap {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .ts-hex-input {
            width: 82px;
            height: 28px;
            padding: 0 6px;
            border: 1.5px solid #9DC0EC;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 700;
            font-family: monospace;
            text-align: center;
            color: #0F172A;
            background: #FFFFFF;
        }
        .ts-preset-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 8px;
        }
        @media (max-width: 780px) {
            .ts-preset-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        }
        .ts-preset-card {
            border: 2px solid #C9E1FF;
            border-radius: 10px;
            padding: 8px 6px;
            text-align: center;
            background: #FFFFFF;
            cursor: pointer;
            transition: transform 0.16s ease, border-color 0.16s ease;
        }
        .ts-preset-card:hover { transform: translateY(-2px); border-color: #0866D9; }
        .ts-preset-card.is-selected { border-color: #0866D9; background: #EFF6FF; box-shadow: 0 4px 12px rgba(8, 102, 217, 0.20); }
    </style>

    <div class="ts-shell"
         x-data="colorThemeManager({
            page: '{{ $page }}',
            selectedModule: '{{ $selectedModule }}',
            initialColors: {{ Js::from($currentColors) }},
            savedColors: {{ Js::from($currentColors) }},
            defaults: {{ Js::from($defaults) }},
            predefined: {{ Js::from($predefined) }},
            modulesList: {{ Js::from($modules) }}
         })">
        <div class="ts-wrap">

            @if(!empty($isFrozenForUser))
                <div class="px-4 py-3 rounded-xl bg-rose-50 border-2 border-rose-300 text-rose-800 text-xs font-extrabold flex items-center gap-2.5">
                    <i class="fa-solid fa-lock text-rose-600 text-base"></i>
                    <span>Frozen for 2nd Administrator: Primary System Administrator must enable &ldquo;Color Theme Setting&rdquo; under Users &amp; Permissions &rarr; System Settings before theme changes can be saved.</span>
                </div>
            @endif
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

            <!-- Master Banner -->
            <div class="ts-banner">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-white/15 border border-white/40 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-palette"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-extrabold m-0">Color Theme Setting</h1>
                        <p class="text-xs text-sky-100 m-0">Complete Global &amp; Module-Wise Color Customization With Live Preview &amp; Default Restore</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full bg-white/15 border border-white/35 text-xs font-bold">Page: 0{{ $page }} / 04</span>
                    <a href="{{ route('settings.font-system') }}" class="px-3.5 py-2 rounded-lg bg-white text-[#0B2863] text-xs font-bold no-underline inline-flex items-center gap-1.5 shadow-sm hover:bg-blue-50">
                        <i class="fa-solid fa-font text-[#0866D9]"></i> Font System Setting
                    </a>
                </div>
            </div>

            <!-- 4-Page Selector Navigation -->
            <div class="ts-page-tabs">
                <a href="{{ route('settings.color-theme', ['page' => '1', 'module' => $selectedModule]) }}" class="ts-page-tab {{ $page === '1' ? 'is-active' : '' }}">
                    <i class="fa-solid fa-sliders"></i> Page 01: Complete Theme Setting
                </a>
                <a href="{{ route('settings.color-theme', ['page' => '2', 'module' => $selectedModule === '_global' ? 'purchase' : $selectedModule]) }}" class="ts-page-tab {{ $page === '2' ? 'is-active' : '' }}">
                    <i class="fa-solid fa-cubes"></i> Page 02: Module-Wise Theme
                </a>
                <a href="{{ route('settings.color-theme', ['page' => '3']) }}" class="ts-page-tab {{ $page === '3' ? 'is-active' : '' }}">
                    <i class="fa-solid fa-bolt"></i> Page 03: Global Theme Quick Apply
                </a>
                <a href="{{ route('settings.color-theme', ['page' => '4']) }}" class="ts-page-tab {{ $page === '4' ? 'is-active' : '' }}">
                    <i class="fa-solid fa-rotate-left"></i> Page 04: Restore Default Theme
                </a>
            </div>

            <div class="ts-grid">
                <!-- Left Modules List -->
                <div class="ts-card">
                    <div class="ts-sec-bar">
                        <div class="flex items-stretch">
                            <div class="ts-curved-tab"><i class="fa-solid fa-layer-group"></i><span>Modules</span></div>
                            <svg width="22" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div class="p-2.5 space-y-1">
                        <a href="{{ route('settings.color-theme', ['page' => $page === '2' ? '1' : $page, 'module' => '_global']) }}"
                           class="ts-mod-link {{ $selectedModule === '_global' ? 'is-active' : '' }}">
                            <i class="fa-solid fa-globe"></i>
                            <span class="flex-1">All Modules (Global)</span>
                        </a>

                        @foreach($modules as $mKey => $mMeta)
                            <a href="{{ route('settings.color-theme', ['page' => '2', 'module' => $mKey]) }}"
                               class="ts-mod-link {{ $selectedModule === $mKey ? 'is-active' : '' }}">
                                <i class="{{ $mMeta['icon'] }}"></i>
                                <span class="flex-1 truncate">{{ $mMeta['label'] }}</span>
                                @if(in_array($mKey, $configuredModules, true))
                                    <span class="w-2 h-2 rounded-full bg-emerald-400" title="Custom module theme active"></span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Right Main Content Area -->
                <div>
                    @if($page !== '4')
                        <form method="POST" action="{{ route('settings.color-theme.save') }}" class="space-y-4">
                            @csrf
                            <input type="hidden" name="redirect_page" value="{{ $page }}">
                            <input type="hidden" name="apply_type" :value="applyType">
                            <input type="hidden" name="module_id" :value="moduleId">

                            <!-- Scope Header Bar -->
                            <div class="ts-card">
                                <div class="ts-sec-bar">
                                    <div class="flex items-stretch">
                                        <div class="ts-curved-tab">
                                            <i class="fa-solid fa-swatchbook"></i>
                                            @if($page === '2')
                                                <span>Module Wise Color Theme Setting</span>
                                            @elseif($page === '3')
                                                <span>Global Theme Setting (Quick Apply)</span>
                                            @else
                                                <span>Theme Setting &ndash; Global / Module Wise</span>
                                            @endif
                                        </div>
                                        <svg width="24" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                                    </div>
                                    <div class="px-3 flex items-center text-[11px] font-bold text-[#0052B4]">
                                        Priority: Module &rarr; Global &rarr; System Default
                                    </div>
                                </div>

                                <div class="p-4 flex flex-wrap items-center justify-between gap-4">
                                    @if($page === '1')
                                        <div class="flex flex-wrap items-center gap-4 text-xs font-bold">
                                            <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                                <input type="radio" value="global" x-model="applyType" @change="moduleId = '_global'" class="accent-[#0866D9]">
                                                <span>Complete Software (Global)</span>
                                            </label>
                                            <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                                <input type="radio" value="module" x-model="applyType" class="accent-[#0866D9]">
                                                <span>Module Wise</span>
                                            </label>
                                        </div>

                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-bold text-slate-600">Select Module:</span>
                                            <select x-model="moduleId"
                                                    @change="applyType = (moduleId === '_global' ? 'global' : 'module'); window.location.href='{{ route('settings.color-theme') }}?page=' + (moduleId === '_global' ? '1' : '2') + '&module=' + moduleId"
                                                    class="px-3 py-1.5 rounded-lg border border-[#9DC0EC] text-xs font-bold text-[#0B2863] bg-white">
                                                <option value="_global">All Modules (Global)</option>
                                                @foreach($modules as $mKey => $mMeta)
                                                    <option value="{{ $mKey }}">{{ $mMeta['label'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @elseif($page === '2')
                                        <div class="flex flex-wrap items-center gap-3">
                                            <span class="text-xs font-bold text-[#0B2863]">Select Module:</span>
                                            <select onchange="window.location.href='{{ route('settings.color-theme') }}?page=2&module=' + this.value"
                                                    class="px-3 py-1.5 rounded-lg border border-[#9DC0EC] text-xs font-bold text-[#0B2863] bg-white">
                                                @foreach($modules as $mKey => $mMeta)
                                                    <option value="{{ $mKey }}" {{ $selectedModule === $mKey ? 'selected' : '' }}>{{ $mMeta['label'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-4 text-xs font-bold">
                                            <span>Apply Scope:</span>
                                            <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                                <input type="radio" name="sub_pages_scope" value="0" {{ !$applyAllSubPages ? 'checked' : '' }} class="accent-[#0866D9]">
                                                <span>This Module Only</span>
                                            </label>
                                            <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                                <input type="radio" name="sub_pages_scope" value="1" {{ $applyAllSubPages ? 'checked' : '' }} class="accent-[#0866D9]">
                                                <span>All Sub Pages Of This Module</span>
                                            </label>
                                        </div>
                                    @else
                                        <div class="flex flex-wrap items-center gap-5 text-xs font-bold">
                                            <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                                <input type="radio" name="global_apply_scope" value="global" @change="applyType = 'global'" checked class="accent-[#0866D9]">
                                                <span>All Modules (Complete Software)</span>
                                            </label>
                                            <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                                <input type="radio" name="global_apply_scope" value="selected_modules" @change="applyType = 'selected_modules'" class="accent-[#0866D9]">
                                                <span>Selected Modules</span>
                                            </label>
                                        </div>
                                        <div x-show="applyType === 'selected_modules'" style="display:none;" class="w-full flex flex-wrap gap-2.5 pt-2 border-t border-slate-200 text-xs font-bold">
                                            @foreach($modules as $mKey => $mMeta)
                                                <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#F5F8FE] border border-[#C9E1FF] cursor-pointer">
                                                    <input type="checkbox" name="selected_modules[]" value="{{ $mKey }}" class="accent-[#0866D9]">
                                                    <span>{{ $mMeta['label'] }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Predefined Theme Swatches (1-Click Quick Apply) -->
                            <div class="ts-card p-4 space-y-2.5">
                                <div class="text-xs font-extrabold text-[#0B2863] flex items-center gap-2">
                                    <i class="fa-solid fa-brush text-[#0866D9]"></i>
                                    <span>Predefined Themes (One-Click Apply)</span>
                                </div>
                                <div class="ts-preset-grid">
                                    @foreach($predefined as $pKey => $pMeta)
                                        <button type="button"
                                                @click="applyPreset('{{ $pKey }}')"
                                                class="ts-preset-card"
                                                :class="{ 'is-selected': colors.active_preset === '{{ $pKey }}' }">
                                            <div class="w-full h-5 rounded-md mb-1.5 border border-black/10" style="background:{{ $pMeta['swatch'] }};"></div>
                                            <div class="w-full h-2.5 rounded-sm mb-1.5" style="background:{{ $pMeta['soft'] }};"></div>
                                            <div class="text-[11px] font-bold text-[#0B2863] truncate">{{ $pMeta['name'] }}</div>
                                        </button>
                                    @endforeach
                                </div>
                                <input type="hidden" name="colors[active_preset]" :value="colors.active_preset || 'blue'">
                            </div>

                            <!-- Color Controls + Real-Time Live Preview -->
                            <div class="ts-main-split">
                                <!-- Left: Complete 7-Tab Color Pickers -->
                                <div class="ts-card">
                                    <div class="ts-sec-bar">
                                        <div class="flex items-stretch">
                                            <div class="ts-curved-tab"><i class="fa-solid fa-sliders"></i><span>Color Configuration</span></div>
                                            <svg width="22" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                                        </div>
                                    </div>

                                    <div class="ts-color-tabs">
                                        <button type="button" @click="cTab = 'layout'" class="ts-ctab-btn" :class="{ 'is-active': cTab === 'layout' }">Page &amp; Layout</button>
                                        <button type="button" @click="cTab = 'headings'" class="ts-ctab-btn" :class="{ 'is-active': cTab === 'headings' }">Headings</button>
                                        <button type="button" @click="cTab = 'tables'" class="ts-ctab-btn" :class="{ 'is-active': cTab === 'tables' }">Tables</button>
                                        <button type="button" @click="cTab = 'buttons'" class="ts-ctab-btn" :class="{ 'is-active': cTab === 'buttons' }">Buttons</button>
                                        <button type="button" @click="cTab = 'text'" class="ts-ctab-btn" :class="{ 'is-active': cTab === 'text' }">Text &amp; Links</button>
                                        <button type="button" @click="cTab = 'cards'" class="ts-ctab-btn" :class="{ 'is-active': cTab === 'cards' }">Cards</button>
                                        <button type="button" @click="cTab = 'other'" class="ts-ctab-btn" :class="{ 'is-active': cTab === 'other' }">Other UI</button>
                                    </div>

                                    <div class="p-3.5 space-y-2 max-h-[380px] overflow-y-auto">
                                        <template x-for="field in activeFields" :key="field.key">
                                            <div class="ts-color-row">
                                                <span class="font-bold text-[#0B2863]" x-text="field.label"></span>
                                                <div class="ts-hex-wrap">
                                                    <input type="color" x-model="colors[field.key]" class="w-8 h-7 p-0 border border-slate-300 rounded cursor-pointer bg-transparent">
                                                    <input type="text"
                                                           x-model="colors[field.key]"
                                                           maxlength="7"
                                                           class="ts-hex-input">
                                                </div>
                                            </div>
                                        </template>

                                        <!-- Emit hidden inputs for ALL colors so switching tabs never drops unselected keys -->
                                        <template x-for="k in Object.keys(colors).filter(k => k !== 'active_preset')" :key="'hid-' + k">
                                            <input type="hidden" :name="'colors[' + k + ']'" :value="colors[k]">
                                        </template>
                                    </div>
                                </div>

                                <!-- Right: Live Preview (Immediate Reaction) -->
                                <div class="ts-card">
                                    <div class="ts-sec-bar">
                                        <div class="flex items-stretch">
                                            <div class="ts-curved-tab"><i class="fa-solid fa-eye"></i><span>Live Preview</span></div>
                                            <svg width="22" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                                        </div>
                                        <div class="px-3 flex items-center text-[11px] font-bold text-[#0866D9]" x-text="selectedModuleLabel"></div>
                                    </div>

                                    <div class="p-4 transition-colors" :style="'background:' + colors.page_bg">
                                        <div class="rounded-xl p-3 border space-y-3" :style="'background:' + colors.card_bg + ';border-color:' + colors.card_border">
                                            <!-- Sample Master Heading -->
                                            <div class="px-3 py-2 rounded-lg font-extrabold text-sm flex items-center justify-between"
                                                 :style="'background:' + colors.top_main_heading + ';color:' + colors.main_heading_color">
                                                <span><i class="fa-solid fa-file-invoice mr-1.5"></i> Sample Page Heading</span>
                                                <span class="text-[11px] opacity-90" x-text="selectedModuleLabel"></span>
                                            </div>

                                            <!-- Sample Section Heading -->
                                            <div class="px-2.5 py-1.5 rounded-md text-xs font-bold"
                                                 :style="'background:' + colors.section_bg + ';color:' + colors.heading_text">
                                                Section Heading Bar Preview
                                            </div>

                                            <!-- 3 Sample KPI Cards -->
                                            <div class="grid grid-cols-3 gap-2 text-center">
                                                <div class="p-2 rounded-lg border" :style="'background:' + colors.card_bg + ';border-color:' + colors.card_border">
                                                    <div class="text-[11px] font-bold" :style="'color:' + colors.card_desc">Total</div>
                                                    <div class="text-sm font-extrabold" :style="'color:' + colors.summary_number">12,500</div>
                                                </div>
                                                <div class="p-2 rounded-lg border" :style="'background:' + colors.card_bg + ';border-color:' + colors.card_border">
                                                    <div class="text-[11px] font-bold" :style="'color:' + colors.card_desc">Purchase</div>
                                                    <div class="text-sm font-extrabold" :style="'color:' + colors.summary_number">5,000</div>
                                                </div>
                                                <div class="p-2 rounded-lg border" :style="'background:' + colors.card_bg + ';border-color:' + colors.card_border">
                                                    <div class="text-[11px] font-bold" :style="'color:' + colors.card_desc">Payment</div>
                                                    <div class="text-sm font-extrabold" :style="'color:' + colors.summary_number">7,500</div>
                                                </div>
                                            </div>

                                            <!-- Sample Action Buttons -->
                                            <div class="flex flex-wrap gap-1.5 text-[11px] font-bold">
                                                <span class="px-2.5 py-1 rounded text-white" :style="'background:' + colors.btn_save">+ Save</span>
                                                <span class="px-2.5 py-1 rounded text-white" :style="'background:' + colors.btn_edit">Edit</span>
                                                <span class="px-2.5 py-1 rounded text-white" :style="'background:' + colors.btn_view">View</span>
                                                <span class="px-2.5 py-1 rounded text-white" :style="'background:' + colors.btn_print">Print</span>
                                                <span class="px-2.5 py-1 rounded text-white" :style="'background:' + colors.btn_pdf">PDF</span>
                                                <span class="px-2.5 py-1 rounded text-white" :style="'background:' + colors.btn_delete">Delete</span>
                                            </div>

                                            <!-- Sample Table -->
                                            <div class="rounded-lg overflow-hidden border" :style="'border-color:' + colors.table_border">
                                                <table class="w-full border-collapse text-[11.5px] text-center">
                                                    <thead>
                                                        <tr>
                                                            <th class="p-1.5" :style="'background:' + colors.table_header_bg + ';color:' + colors.table_header_text">Sr. No.</th>
                                                            <th class="p-1.5" :style="'background:' + colors.table_header_bg + ';color:' + colors.table_header_text">Description</th>
                                                            <th class="p-1.5" :style="'background:' + colors.table_header_bg + ';color:' + colors.table_header_text">Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td class="p-1.5 border-b" :style="'background:' + colors.table_body_bg + ';color:' + colors.table_body_text + ';border-color:' + colors.table_border">01</td>
                                                            <td class="p-1.5 border-b" :style="'background:' + colors.table_body_bg + ';color:' + colors.table_body_text + ';border-color:' + colors.table_border">Sample Item - 01</td>
                                                            <td class="p-1.5 border-b font-bold" :style="'background:' + colors.table_body_bg + ';color:' + colors.table_body_text + ';border-color:' + colors.table_border">5,000.00</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="p-1.5 border-b" :style="'background:' + colors.table_row_hover + ';color:' + colors.table_body_text + ';border-color:' + colors.table_border">02</td>
                                                            <td class="p-1.5 border-b" :style="'background:' + colors.table_row_hover + ';color:' + colors.table_body_text + ';border-color:' + colors.table_border">Sample Item - 02</td>
                                                            <td class="p-1.5 border-b font-bold" :style="'background:' + colors.table_row_hover + ';color:' + colors.table_body_text + ';border-color:' + colors.table_border">7,500.00</td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <td colspan="2" class="p-1.5 font-extrabold text-right" :style="'background:' + colors.table_total_bg + ';color:' + colors.table_total_text">Total</td>
                                                            <td class="p-1.5 font-extrabold" :style="'background:' + colors.table_total_bg + ';color:' + colors.table_total_text">12,500.00</td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom Action Bar -->
                            <div class="ts-card p-3.5 flex flex-wrap items-center justify-between gap-3">
                                <span class="text-xs font-semibold text-slate-600">
                                    <i class="fa-solid fa-circle-info text-[#0866D9] mr-1"></i> Color settings persist cleanly in database without altering Font System settings.
                                </span>

                                <div class="flex flex-wrap items-center gap-2.5">
                                    <button type="submit" @if(!empty($isFrozenForUser)) disabled style="opacity:0.48;cursor:not-allowed;" title="Frozen for 2nd Admin" @endif class="ts-btn-primary px-5 py-2 rounded-lg bg-[#0866D9] hover:bg-[#0052B4] text-white text-xs font-extrabold border-0 cursor-pointer inline-flex items-center gap-2">
                                        <i class="fa-solid {{ !empty($isFrozenForUser) ? 'fa-lock' : 'fa-floppy-disk' }}"></i>
                                        <span>{{ $page === '3' ? 'Apply To All Modules' : ($page === '2' ? 'Save Module Theme' : 'Save Theme') }}</span>
                                    </button>
                                    <button type="button" @click="resetUnsaved()" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 text-xs font-bold cursor-pointer hover:bg-slate-100">
                                        <i class="fa-solid fa-arrow-rotate-left mr-1"></i> Reset
                                    </button>
                                    <a href="{{ route('settings.color-theme', ['page' => '4']) }}" class="px-4 py-2 rounded-lg bg-slate-100 border border-slate-300 text-[#0B2863] text-xs font-bold no-underline">
                                        <i class="fa-solid fa-rotate mr-1"></i> Restore Default
                                    </a>
                                </div>
                            </div>
                        </form>
                    @else
                        <!-- PAGE 04: RESTORE DEFAULT THEME SETTING -->
                        <div class="ts-card">
                            <div class="ts-sec-bar">
                                <div class="flex items-stretch">
                                    <div class="ts-curved-tab"><i class="fa-solid fa-rotate-left"></i><span>Restore Default Theme Setting</span></div>
                                    <svg width="24" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('settings.color-theme.restore') }}" class="p-5 space-y-5">
                                @csrf
                                <div class="rounded-xl bg-[#EAF3FE] border border-[#9DC0EC] p-3.5 flex items-center gap-3 text-xs font-semibold text-[#0B2863]">
                                    <span class="w-7 h-7 rounded-full bg-[#0866D9] text-white flex items-center justify-center shrink-0 font-bold">i</span>
                                    <span><strong>System Default Theme:</strong> This restores the approved Al-Madina ERP Blue &amp; White theme across all modules while backing up your current custom settings.</span>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div class="rounded-xl border border-[#C9E1FF] overflow-hidden">
                                        <div class="px-3.5 py-2.5 bg-[#0866D9] text-white text-xs font-extrabold">Default Theme Configuration</div>
                                        <div class="p-3 space-y-1.5 text-xs">
                                            <div class="flex justify-between py-1 border-b border-slate-100"><span>Theme Name</span><strong>Al-Madina ERP (Default Blue &amp; White)</strong></div>
                                            <div class="flex justify-between py-1 border-b border-slate-100"><span>Primary Blue</span><strong>#0866D9</strong></div>
                                            <div class="flex justify-between py-1 border-b border-slate-100"><span>Secondary / Section BG</span><strong>#E3F2FD</strong></div>
                                            <div class="flex justify-between py-1 border-b border-slate-100"><span>Page Background</span><strong>#F5F8FE</strong></div>
                                            <div class="flex justify-between py-1 border-b border-slate-100"><span>Card Background</span><strong>#FFFFFF</strong></div>
                                            <div class="flex justify-between py-1 border-b border-slate-100"><span>Card Border</span><strong>#C9E1FF</strong></div>
                                            <div class="flex justify-between py-1"><span>Table Border</span><strong>#1565C0</strong></div>
                                        </div>
                                    </div>

                                    <div class="rounded-xl border border-[#C9E1FF] bg-amber-50/70 p-4 flex flex-col justify-between gap-4">
                                        <div class="space-y-2">
                                            <div class="text-sm font-extrabold text-amber-800 flex items-center gap-2">
                                                <i class="fa-solid fa-triangle-exclamation text-amber-600"></i> Confirmation Required
                                            </div>
                                            <p class="text-xs font-semibold text-amber-900 m-0 leading-relaxed">
                                                Are you sure you want to restore the default theme settings? This will replace custom global &amp; module color overrides with the system default theme.
                                            </p>
                                        </div>

                                        <label class="flex items-center gap-2 text-xs font-extrabold text-[#0B2863] cursor-pointer bg-white p-3 rounded-lg border border-amber-300">
                                            <input type="checkbox" name="confirm_restore" value="1" required class="w-4 h-4 accent-[#0866D9]">
                                            <span>I confirm to restore the default theme for all modules.</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="flex justify-end gap-3 pt-2 border-t border-slate-200">
                                    <a href="{{ route('settings.color-theme', ['page' => '1']) }}" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 text-xs font-bold no-underline">Cancel</a>
                                    <button type="submit" @if(!empty($isFrozenForUser)) disabled style="opacity:0.48;cursor:not-allowed;" title="Frozen for 2nd Admin" @endif class="ts-btn-primary px-5 py-2 rounded-lg bg-[#0866D9] hover:bg-[#0052B4] border-0 text-white text-xs font-extrabold cursor-pointer inline-flex items-center gap-2">
                                        <i class="fa-solid {{ !empty($isFrozenForUser) ? 'fa-lock' : 'fa-rotate-left' }}"></i> Restore Default Theme
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        function colorThemeManager(cfg) {
            const tabFields = {
                layout: [
                    { key: 'top_main_heading', label: 'Top Main Heading (Header)' },
                    { key: 'page_bg', label: 'Page Background' },
                    { key: 'card_bg', label: 'Card Background' },
                    { key: 'section_bg', label: 'Section Background' },
                    { key: 'border_line', label: 'Border / Line Color' },
                ],
                headings: [
                    { key: 'main_heading_color', label: 'Main Heading Text Color' },
                    { key: 'section_heading_bg', label: 'Section Heading BG' },
                    { key: 'section_heading_text', label: 'Section Heading Text' },
                    { key: 'heading_text', label: 'Heading Text Color' },
                    { key: 'subsection_heading_color', label: 'Subsection Heading Color' },
                ],
                tables: [
                    { key: 'table_header_bg', label: 'Table Header Background' },
                    { key: 'table_header_text', label: 'Table Header Text' },
                    { key: 'table_body_bg', label: 'Table Body Background' },
                    { key: 'table_body_text', label: 'Table Body Text' },
                    { key: 'table_border', label: 'Table Border / Grid Line' },
                    { key: 'table_row_hover', label: 'Table Row Hover' },
                    { key: 'table_total_bg', label: 'Table Total Row BG' },
                    { key: 'table_total_text', label: 'Table Total Row Text' },
                ],
                buttons: [
                    { key: 'btn_primary', label: 'Primary Button' },
                    { key: 'btn_secondary', label: 'Secondary Button' },
                    { key: 'btn_save', label: 'Save / Add Button' },
                    { key: 'btn_edit', label: 'Edit / Update Button' },
                    { key: 'btn_delete', label: 'Delete Button' },
                    { key: 'btn_view', label: 'View Button' },
                    { key: 'btn_print', label: 'Print Button' },
                    { key: 'btn_pdf', label: 'PDF Button' },
                    { key: 'btn_import', label: 'Import Button' },
                    { key: 'btn_export', label: 'Export Excel Button' },
                    { key: 'btn_document', label: 'Document Button' },
                    { key: 'btn_cancel', label: 'Cancel / Reset Button' },
                    { key: 'btn_hover', label: 'Button Hover Color' },
                ],
                text: [
                    { key: 'normal_text', label: 'Normal Text' },
                    { key: 'label_text', label: 'Label Text' },
                    { key: 'placeholder_text', label: 'Placeholder Text' },
                    { key: 'accent_link', label: 'Accent / Link Color' },
                    { key: 'icon_color', label: 'Icon Color' },
                ],
                cards: [
                    { key: 'card_border', label: 'Card Border' },
                    { key: 'card_heading', label: 'Card Heading' },
                    { key: 'card_desc', label: 'Card Description' },
                    { key: 'summary_number', label: 'Summary Number' },
                    { key: 'summary_icon', label: 'Summary Icon' },
                ],
                other: [
                    { key: 'success_color', label: 'Success Color' },
                    { key: 'warning_color', label: 'Warning Color' },
                    { key: 'danger_color', label: 'Danger Color' },
                    { key: 'info_color', label: 'Information Color' },
                    { key: 'input_bg', label: 'Input Background' },
                    { key: 'input_border', label: 'Input Border' },
                    { key: 'input_focus_border', label: 'Input Focus Border' },
                ],
            };

            return {
                applyType: cfg.page === '2' ? 'module' : 'global',
                moduleId: cfg.selectedModule || '_global',
                cTab: 'layout',
                colors: { ...cfg.initialColors },

                get activeFields() {
                    return tabFields[this.cTab] || tabFields.layout;
                },

                get selectedModuleLabel() {
                    if (this.moduleId === '_global') return 'Global Scope';
                    return (cfg.modulesList[this.moduleId]?.label) || this.moduleId;
                },

                applyPreset(key) {
                    const p = cfg.predefined[key];
                    if (!p) return;
                    this.colors = { ...this.colors, ...p.colors, active_preset: key };
                },

                resetUnsaved() {
                    this.colors = { ...cfg.savedColors };
                }
            };
        }
    </script>
</x-app-layout>
