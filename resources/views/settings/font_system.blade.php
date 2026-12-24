<x-app-layout>
    <style>
        .fs-shell {
            font-family: var(--erp-font-family, 'Inter', system-ui, sans-serif);
            background: linear-gradient(180deg, #E2EEFB 0%, #F5F8FE 55%, #E7F1FC 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 20px 42px;
            color: #0B2863;
        }
        .fs-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            box-sizing: border-box;
            font-style: normal !important;
        }
        .fs-wrap {
            max-width: 1420px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .fs-banner {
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
        .fs-grid {
            display: grid;
            grid-template-columns: 235px minmax(0, 1fr);
            gap: 16px;
            align-items: start;
        }
        @media (max-width: 980px) {
            .fs-grid { grid-template-columns: minmax(0, 1fr); }
        }
        .fs-card {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 5px 16px rgba(21, 101, 192, 0.10);
        }
        .fs-sec-bar {
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            min-height: 42px;
            display: flex;
            align-items: stretch;
            justify-content: space-between;
        }
        .fs-curved-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 800;
        }
        .fs-select {
            width: 100%;
            height: 36px;
            padding: 0 10px;
            border: 1.5px solid #9DC0EC;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0F172A;
            background: #FFFFFF;
        }
    </style>

    <div class="fs-shell"
         x-data="{
            applyType: '{{ $page === '2' ? 'module' : 'global' }}',
            moduleId: '{{ $selectedModule }}',
            fonts: {{ Js::from($currentFonts) }},
            saved: {{ Js::from($currentFonts) }},
            uploadModalOpen: false,
            resetUnsaved() { this.fonts = { ...this.saved }; }
         }">
        <div class="fs-wrap">

            @if(!empty($isFrozenForUser))
                <div class="px-4 py-3 rounded-xl bg-rose-50 border-2 border-rose-300 text-rose-800 text-xs font-extrabold flex items-center gap-2.5">
                    <i class="fa-solid fa-lock text-rose-600 text-base"></i>
                    <span>Frozen for 2nd Administrator: Primary System Administrator must enable &ldquo;Font System Setting&rdquo; under Users &amp; Permissions &rarr; System Settings before font changes can be saved.</span>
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

            <!-- Master Header -->
            <div class="fs-banner">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-white/15 border border-white/40 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-font"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-extrabold m-0">Font System Setting</h1>
                        <p class="text-xs text-sky-100 m-0">Independent Typography Controls (Inter Default, Element Weights &amp; Pixel Sizes)</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full bg-white/15 border border-white/35 text-xs font-bold">Page: 0{{ $page }} / 04</span>
                    <a href="{{ route('settings.color-theme') }}" class="px-3.5 py-2 rounded-lg bg-white text-[#0B2863] text-xs font-bold no-underline inline-flex items-center gap-1.5 shadow-sm hover:bg-blue-50">
                        <i class="fa-solid fa-palette text-[#0866D9]"></i> Color Theme Setting
                    </a>
                </div>
            </div>

            <!-- 4 Page Switcher -->
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('settings.font-system', ['page' => '1', 'module' => $selectedModule]) }}" class="px-3.5 py-2 rounded-lg border text-xs font-bold no-underline {{ $page === '1' ? 'bg-[#0866D9] border-[#0866D9] text-white' : 'bg-white border-[#9DC0EC] text-[#0B2863]' }}">
                    <i class="fa-solid fa-sliders mr-1"></i> Page 01: Main Font Setting
                </a>
                <a href="{{ route('settings.font-system', ['page' => '2', 'module' => $selectedModule === '_global' ? 'purchase' : $selectedModule]) }}" class="px-3.5 py-2 rounded-lg border text-xs font-bold no-underline {{ $page === '2' ? 'bg-[#0866D9] border-[#0866D9] text-white' : 'bg-white border-[#9DC0EC] text-[#0B2863]' }}">
                    <i class="fa-solid fa-cubes mr-1"></i> Page 02: Module Wise
                </a>
                <a href="{{ route('settings.font-system', ['page' => '3']) }}" class="px-3.5 py-2 rounded-lg border text-xs font-bold no-underline {{ $page === '3' ? 'bg-[#0866D9] border-[#0866D9] text-white' : 'bg-white border-[#9DC0EC] text-[#0B2863]' }}">
                    <i class="fa-solid fa-bolt mr-1"></i> Page 03: Global Quick Apply
                </a>
                <a href="{{ route('settings.font-system', ['page' => '4']) }}" class="px-3.5 py-2 rounded-lg border text-xs font-bold no-underline {{ $page === '4' ? 'bg-[#0866D9] border-[#0866D9] text-white' : 'bg-white border-[#9DC0EC] text-[#0B2863]' }}">
                    <i class="fa-solid fa-rotate-left mr-1"></i> Page 04: Restore Default
                </a>
            </div>

            <div class="fs-grid">
                <!-- Modules Rail -->
                <div class="fs-card">
                    <div class="fs-sec-bar">
                        <div class="flex items-stretch">
                            <div class="fs-curved-tab"><i class="fa-solid fa-layer-group"></i><span>Modules</span></div>
                            <svg width="22" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div class="p-2.5 space-y-1">
                        <a href="{{ route('settings.font-system', ['page' => '1', 'module' => '_global']) }}"
                           class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-bold no-underline {{ $selectedModule === '_global' ? 'bg-[#0866D9] text-white' : 'text-[#0B2863] hover:bg-blue-50' }}">
                            <i class="fa-solid fa-globe"></i><span>All Modules (Global)</span>
                        </a>
                        @foreach($modules as $mKey => $mMeta)
                            <a href="{{ route('settings.font-system', ['page' => '2', 'module' => $mKey]) }}"
                               class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-bold no-underline {{ $selectedModule === $mKey ? 'bg-[#0866D9] text-white' : 'text-[#0B2863] hover:bg-blue-50' }}">
                                <i class="{{ $mMeta['icon'] }}"></i>
                                <span class="flex-1 truncate">{{ $mMeta['label'] }}</span>
                                @if(in_array($mKey, $configuredModules, true))
                                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Right Panel -->
                <div>
                    @if($page !== '4')
                        <form method="POST" action="{{ route('settings.font-system.save') }}" class="space-y-4">
                            @csrf
                            <input type="hidden" name="redirect_page" value="{{ $page }}">
                            <input type="hidden" name="apply_type" :value="applyType">
                            <input type="hidden" name="module_id" :value="moduleId">

                            <div class="fs-card">
                                <div class="fs-sec-bar">
                                    <div class="flex items-stretch">
                                        <div class="fs-curved-tab">
                                            <i class="fa-solid fa-font"></i>
                                            <span>{{ $page === '2' ? 'Module Wise Font Setting' : ($page === '3' ? 'Global Font Setting (Quick Apply)' : 'Font Setting – Global / Module Wise') }}</span>
                                        </div>
                                        <svg width="24" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                                    </div>
                                    <div class="px-3 flex items-center text-[11px] font-bold text-[#0052B4]">
                                        Strict No-Italic Policy &bull; Inter Standard
                                    </div>
                                </div>

                                <div class="p-4 space-y-4">
                                    @if($page === '2')
                                        <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-200">
                                            <div class="flex items-center gap-2 text-xs font-bold">
                                                <span>Select Module:</span>
                                                <select onchange="window.location.href='{{ route('settings.font-system') }}?page=2&module=' + this.value" class="fs-select w-52">
                                                    @foreach($modules as $mKey => $mMeta)
                                                        <option value="{{ $mKey }}" {{ $selectedModule === $mKey ? 'selected' : '' }}>{{ $mMeta['label'] }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="flex items-center gap-4 text-xs font-bold">
                                                <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                                    <input type="radio" name="sub_pages_scope" value="0" {{ !$applyAllSubPages ? 'checked' : '' }} class="accent-[#0866D9]">
                                                    <span>This Module Only</span>
                                                </label>
                                                <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                                    <input type="radio" name="sub_pages_scope" value="1" {{ $applyAllSubPages ? 'checked' : '' }} class="accent-[#0866D9]">
                                                    <span>All Sub Pages Of This Module</span>
                                                </label>
                                            </div>
                                        </div>
                                    @elseif($page === '3')
                                        <div class="flex flex-wrap items-center gap-5 pb-3 border-b border-slate-200 text-xs font-bold">
                                            <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                                <input type="radio" name="font_global_scope" value="global" @change="applyType = 'global'" checked class="accent-[#0866D9]">
                                                <span>All Modules (Complete Software)</span>
                                            </label>
                                            <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                                <input type="radio" name="font_global_scope" value="selected_modules" @change="applyType = 'selected_modules'" class="accent-[#0866D9]">
                                                <span>Selected Modules</span>
                                            </label>
                                        </div>
                                        <div x-show="applyType === 'selected_modules'" style="display:none;" class="flex flex-wrap gap-2 text-xs font-bold">
                                            @foreach($modules as $mKey => $mMeta)
                                                <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#F5F8FE] border border-[#C9E1FF] cursor-pointer">
                                                    <input type="checkbox" name="selected_modules[]" value="{{ $mKey }}" class="accent-[#0866D9]">
                                                    <span>{{ $mMeta['label'] }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    @endif

                                    <!-- Font Family & Base Font Size -->
                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                                        @if($page === '1')
                                            <div>
                                                <label class="block text-xs font-bold mb-1">Select Module</label>
                                                <select onchange="window.location.href='{{ route('settings.font-system') }}?page=' + (this.value === '_global' ? '1' : '2') + '&module=' + this.value" class="fs-select">
                                                    <option value="_global" {{ $selectedModule === '_global' ? 'selected' : '' }}>All Modules (Global)</option>
                                                    @foreach($modules as $mKey => $mMeta)
                                                        <option value="{{ $mKey }}" {{ $selectedModule === $mKey ? 'selected' : '' }}>{{ $mMeta['label'] }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        @endif

                                        <div>
                                            <div class="flex items-center justify-between gap-2 mb-1">
                                                <label class="block text-xs font-bold m-0">Font Family</label>
                                                @if(empty($isFrozenForUser))
                                                    <button type="button" @click="uploadModalOpen = true"
                                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-blue-50 hover:bg-blue-100 border border-[#93C5FD] text-[#0052B4] text-[10.5px] font-extrabold cursor-pointer">
                                                        <i class="fa-solid fa-plus"></i><span>Add Custom Font</span>
                                                    </button>
                                                @endif
                                            </div>
                                            <select name="fonts[font_family]" x-model="fonts.font_family" class="fs-select">
                                                @foreach($families as $fk => $fl)
                                                    <option value="{{ $fk }}">{{ $fl }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div>
                                            <label class="block text-xs font-bold mb-1">Base Font Size (px)</label>
                                            <select name="fonts[font_size]" x-model="fonts.font_size" class="fs-select">
                                                @foreach($sizes as $sz)
                                                    <option value="{{ $sz }}">{{ $sz }}px</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Independent Weight & Size Controls -->
                                    <div class="rounded-xl border border-[#C9E1FF] overflow-hidden">
                                        <table class="w-full border-collapse text-xs">
                                            <thead>
                                                <tr class="bg-[#EAF3FE] text-[#0B2863] border-b border-[#C9E1FF]">
                                                    <th class="p-2.5 text-left">Typography Element</th>
                                                    <th class="p-2.5 text-left">Font Weight</th>
                                                    <th class="p-2.5 text-left">Font Size (px)</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-slate-100">
                                                @foreach([
                                                    ['Main Heading', 'heading_weight', 'heading_size'],
                                                    ['Section Heading', 'section_heading_weight', 'section_heading_size'],
                                                    ['Table Heading', 'table_heading_weight', 'table_heading_size'],
                                                    ['Body Text', 'body_weight', 'body_size'],
                                                    ['Amount / Total', 'amount_weight', 'amount_size'],
                                                    ['Button Text', 'button_weight', 'button_size'],
                                                    ['Labels', 'label_weight', 'label_size'],
                                                ] as [$lbl, $wKey, $sKey])
                                                    <tr>
                                                        <td class="p-2.5 font-bold text-[#0B2863]">{{ $lbl }}</td>
                                                        <td class="p-2">
                                                            <select name="fonts[{{ $wKey }}]" x-model="fonts.{{ $wKey }}" class="fs-select h-8">
                                                                @foreach($weights as $wk => $wl)
                                                                    <option value="{{ $wk }}">{{ $wl }}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td class="p-2">
                                                            <select name="fonts[{{ $sKey }}]" x-model="fonts.{{ $sKey }}" class="fs-select h-8">
                                                                @foreach($sizes as $sz)
                                                                    <option value="{{ $sz }}">{{ $sz }}px</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Real-Time Live Typography Preview -->
                            <div class="fs-card">
                                <div class="fs-sec-bar">
                                    <div class="flex items-stretch">
                                        <div class="fs-curved-tab"><i class="fa-solid fa-eye"></i><span>Live Typography Preview</span></div>
                                        <svg width="22" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                                    </div>
                                </div>

                                <div class="p-4 space-y-3" :style="'font-family:' + fonts.font_family + ', Inter, sans-serif'">
                                    <div class="px-4 py-2.5 rounded-lg bg-[#0866D9] text-white" :style="'font-weight:' + fonts.heading_weight + ';font-size:' + fonts.heading_size + 'px'">
                                        Module Title / Page Heading Preview
                                    </div>

                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div class="px-3 py-1 rounded bg-[#E3F2FD] text-[#0B2863]" :style="'font-weight:' + fonts.section_heading_weight + ';font-size:' + fonts.section_heading_size + 'px'">
                                            Section Heading Preview
                                        </div>
                                        <div class="text-slate-600" :style="'font-weight:' + fonts.label_weight + ';font-size:' + fonts.label_size + 'px'">
                                            Form Field Label Example
                                        </div>
                                        <button type="button" class="px-3 py-1.5 rounded bg-[#0866D9] text-white border-0" :style="'font-weight:' + fonts.button_weight + ';font-size:' + fonts.button_size + 'px'">
                                            Save Changes Button
                                        </button>
                                    </div>

                                    <div class="rounded-lg border border-[#1565C0] overflow-hidden">
                                        <table class="w-full border-collapse text-center">
                                            <thead>
                                                <tr class="bg-[#0866D9] text-white" :style="'font-weight:' + fonts.table_heading_weight + ';font-size:' + fonts.table_heading_size + 'px'">
                                                    <th class="p-2">S. No.</th>
                                                    <th class="p-2">Description</th>
                                                    <th class="p-2">Quantity</th>
                                                    <th class="p-2">Rate</th>
                                                    <th class="p-2">Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody :style="'font-weight:' + fonts.body_weight + ';font-size:' + fonts.body_size + 'px'">
                                                <tr class="bg-[#F5F8FE] border-b border-[#C9E1FF]">
                                                    <td class="p-2">01</td>
                                                    <td class="p-2">Sample Item - 01</td>
                                                    <td class="p-2">5</td>
                                                    <td class="p-2">1,000.00</td>
                                                    <td class="p-2" :style="'font-weight:' + fonts.amount_weight + ';font-size:' + fonts.amount_size + 'px'">5,000.00</td>
                                                </tr>
                                                <tr class="bg-white border-b border-[#C9E1FF]">
                                                    <td class="p-2">02</td>
                                                    <td class="p-2">Sample Item - 02</td>
                                                    <td class="p-2">3</td>
                                                    <td class="p-2">2,500.00</td>
                                                    <td class="p-2" :style="'font-weight:' + fonts.amount_weight + ';font-size:' + fonts.amount_size + 'px'">7,500.00</td>
                                                </tr>
                                            </tbody>
                                            <tfoot>
                                                <tr class="bg-[#E3F2FD] text-[#0B2863]" :style="'font-weight:' + fonts.amount_weight + ';font-size:' + fonts.amount_size + 'px'">
                                                    <td colspan="4" class="p-2 text-right">Total</td>
                                                    <td class="p-2">12,500.00</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="fs-card p-3.5 flex flex-wrap items-center justify-between gap-3">
                                <span class="text-xs font-semibold text-slate-600"><i class="fa-solid fa-circle-info text-[#0866D9] mr-1"></i> Changing font settings leaves color themes intact.</span>
                                <div class="flex flex-wrap gap-2">
                                    <button type="submit" @if(!empty($isFrozenForUser)) disabled style="opacity:0.48;cursor:not-allowed;" title="Frozen for 2nd Admin" @endif class="px-5 py-2 rounded-lg bg-[#0866D9] hover:bg-[#0052B4] border-0 text-white text-xs font-extrabold cursor-pointer inline-flex items-center gap-2">
                                        <i class="fa-solid {{ !empty($isFrozenForUser) ? 'fa-lock' : 'fa-floppy-disk' }}"></i>
                                        <span>{{ $page === '3' ? 'Apply To All Modules' : 'Save Settings' }}</span>
                                    </button>
                                    <button type="button" @click="resetUnsaved()" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 text-xs font-bold cursor-pointer">
                                        <i class="fa-solid fa-arrow-rotate-left mr-1"></i> Reset
                                    </button>
                                    <a href="{{ route('settings.font-system', ['page' => '4']) }}" class="px-4 py-2 rounded-lg bg-slate-100 border border-slate-300 text-[#0B2863] text-xs font-bold no-underline">
                                        <i class="fa-solid fa-rotate mr-1"></i> Restore Default
                                    </a>
                                </div>
                            </div>
                        </form>
                    @else
                        <!-- PAGE 04: RESTORE DEFAULT FONT SETTING -->
                        <div class="fs-card">
                            <div class="fs-sec-bar">
                                <div class="flex items-stretch">
                                    <div class="fs-curved-tab"><i class="fa-solid fa-rotate-left"></i><span>Restore Default Font Setting</span></div>
                                    <svg width="24" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('settings.font-system.restore') }}" class="p-5 space-y-4">
                                @csrf
                                <div class="rounded-xl bg-amber-50 border border-amber-300 p-3.5 text-xs font-bold text-amber-900 flex items-center gap-2.5">
                                    <i class="fa-solid fa-triangle-exclamation text-amber-600 text-base"></i>
                                    <span>Are you sure you want to restore the default font settings? This will replace custom font settings with the standard Inter typography across all modules and pages.</span>
                                </div>

                                <div class="rounded-xl border border-[#C9E1FF] overflow-hidden">
                                    <div class="px-3.5 py-2.5 bg-[#0866D9] text-white text-xs font-extrabold">Default Font Configuration (System Standard)</div>
                                    <table class="w-full border-collapse text-xs text-center">
                                        <thead>
                                            <tr class="bg-[#EAF3FE] text-[#0B2863] border-b border-[#C9E1FF]">
                                                <th class="p-2">Element</th>
                                                <th class="p-2">Font Family</th>
                                                <th class="p-2">Font Weight</th>
                                                <th class="p-2">Font Size (px)</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100">
                                            <tr><td class="p-2 font-bold">Main Heading</td><td>Inter</td><td>Bold (700)</td><td>16px</td></tr>
                                            <tr><td class="p-2 font-bold">Section Heading</td><td>Inter</td><td>Semi Bold (600)</td><td>14px</td></tr>
                                            <tr><td class="p-2 font-bold">Table Heading</td><td>Inter</td><td>Semi Bold (600)</td><td>14px</td></tr>
                                            <tr><td class="p-2 font-bold">Body Text</td><td>Inter</td><td>Regular (400)</td><td>14px</td></tr>
                                            <tr><td class="p-2 font-bold">Amount / Total</td><td>Inter</td><td>Bold (700)</td><td>14px</td></tr>
                                            <tr><td class="p-2 font-bold">Button Text</td><td>Inter</td><td>Bold (700)</td><td>14px</td></tr>
                                            <tr><td class="p-2 font-bold">Labels</td><td>Inter</td><td>Medium (500)</td><td>14px</td></tr>
                                        </tbody>
                                    </table>
                                </div>

                                <label class="flex items-center gap-2 text-xs font-extrabold text-[#0B2863] cursor-pointer bg-[#F5F8FE] p-3 rounded-lg border border-[#9DC0EC]">
                                    <input type="checkbox" name="confirm_restore" value="1" required class="w-4 h-4 accent-[#0866D9]">
                                    <span>I confirm to restore the default font settings for all modules and pages.</span>
                                </label>

                                <div class="flex justify-end gap-3 pt-2 border-t border-slate-200">
                                    <a href="{{ route('settings.font-system', ['page' => '1']) }}" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 text-xs font-bold no-underline">Cancel</a>
                                    <button type="submit" @if(!empty($isFrozenForUser)) disabled style="opacity:0.48;cursor:not-allowed;" title="Frozen for 2nd Admin" @endif class="px-5 py-2 rounded-lg bg-[#0866D9] hover:bg-[#0052B4] border-0 text-white text-xs font-extrabold cursor-pointer inline-flex items-center gap-2">
                                        <i class="fa-solid {{ !empty($isFrozenForUser) ? 'fa-lock' : 'fa-rotate-left' }}"></i> Restore Default
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        @if(!empty($customFonts))
            <div class="fs-wrap" style="margin-top: 14px;">
                <div class="fs-card">
                    <div class="fs-sec-bar">
                        <div class="flex items-stretch">
                            <div class="fs-curved-tab"><i class="fa-solid fa-upload"></i><span>Uploaded Custom Fonts ({{ count($customFonts) }})</span></div>
                            <svg width="24" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                        @if(empty($isFrozenForUser))
                            <div class="px-3 flex items-center">
                                <button type="button" @click="uploadModalOpen = true" class="px-3 py-1.5 rounded-lg bg-[#0866D9] text-white border-0 text-xs font-bold cursor-pointer inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-plus"></i> Upload New Font
                                </button>
                            </div>
                        @endif
                    </div>
                    <div class="p-3.5 flex flex-wrap gap-2.5">
                        @foreach($customFonts as $cf)
                            <div class="inline-flex items-center gap-2.5 px-3 py-2 rounded-xl bg-[#F5F8FE] border border-[#9DC0EC]">
                                <span style="font-family: '{{ $cf['name'] }}', sans-serif; font-size: 13px; font-weight: 700; color: #0B2863;">
                                    {{ $cf['name'] }}
                                </span>
                                <span class="text-[10.5px] font-semibold text-slate-500">({{ $cf['original_name'] ?? basename($cf['file_path']) }})</span>
                                @if(empty($isFrozenForUser))
                                    <form method="POST" action="{{ route('settings.font-system.delete-font', $cf['slug']) }}" style="margin:0;">
                                        @csrf @method('DELETE')
                                        <button type="submit" title="Remove Custom Font" class="w-5 h-5 rounded-full bg-rose-100 text-rose-700 border-0 text-[11px] font-bold cursor-pointer flex items-center justify-center">&times;</button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <!-- Upload Custom Downloaded Font Modal -->
        <div x-show="uploadModalOpen"
             x-cloak
             @click.self="uploadModalOpen = false"
             class="fixed inset-0 z-50 bg-slate-900/55 backdrop-blur-sm flex items-center justify-center p-4"
             style="display:none;">
            <div class="bg-white rounded-2xl border-2 border-[#1565C0] shadow-2xl w-full max-w-md overflow-hidden">
                <div class="px-5 py-3.5 bg-gradient-to-r from-[#0052B4] to-[#0866D9] text-white flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <i class="fa-solid fa-font"></i>
                        <span class="font-extrabold text-sm">Upload Downloaded Custom Font</span>
                    </div>
                    <button type="button" @click="uploadModalOpen = false" class="bg-white/20 border-0 text-white w-7 h-7 rounded-full cursor-pointer font-bold">&times;</button>
                </div>
                <form method="POST" action="{{ route('settings.font-system.upload') }}" enctype="multipart/form-data" class="p-5 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Font Family Name</label>
                        <input type="text" name="font_name" placeholder="e.g. Montserrat or Century Gothic"
                               class="w-full h-9 px-3 rounded-lg border border-[#9DC0EC] text-xs font-semibold text-slate-900">
                        <p class="text-[11px] text-slate-500 mt-1 mb-0">Leave blank to auto-detect name from the font filename.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Downloaded Font File (.ttf, .otf, .woff, .woff2) <span class="text-rose-600">*</span></label>
                        <input type="file" name="font_file" accept=".ttf,.otf,.woff,.woff2" required
                               class="w-full text-xs text-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-[#9DC0EC] file:bg-[#EFF6FF] file:text-[#0052B4] file:font-bold">
                    </div>
                    <div class="flex justify-end gap-2 pt-2 border-t border-slate-200">
                        <button type="button" @click="uploadModalOpen = false" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 text-xs font-bold cursor-pointer">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#0866D9] text-white border-0 text-xs font-extrabold cursor-pointer inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-cloud-arrow-up"></i> Upload &amp; Add Font
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
