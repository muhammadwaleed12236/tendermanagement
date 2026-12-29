<x-app-layout>
    <style>
        .dw-shell {
            font-family: var(--erp-font-family, 'Inter', system-ui, sans-serif);
            background: linear-gradient(180deg, #E2EEFB 0%, #F5F8FE 55%, #E7F1FC 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 20px 44px;
            color: #0B2863;
        }
        .dw-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            box-sizing: border-box;
            font-style: normal !important;
        }
        .dw-wrap {
            max-width: 1420px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .dw-banner {
            border-radius: 14px;
            border: 2px solid #FFFFFF;
            background: linear-gradient(95deg, #0052B4 0%, #0866D9 52%, #0EA5E9 100%);
            padding: 16px 22px;
            color: #FFFFFF;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            box-shadow: 0 8px 22px rgba(0, 82, 180, 0.22);
        }
        .dw-card {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(21, 101, 192, 0.11);
        }
        .dw-sec-bar {
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            min-height: 44px;
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            justify-content: space-between;
            gap: 8px;
        }
        .dw-tab-group {
            display: flex;
            align-items: stretch;
        }
        .dw-curved-tab {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 8px 16px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 800;
        }
        .dw-slots-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            padding: 16px;
        }
        @media (max-width: 820px) {
            .dw-slots-grid { grid-template-columns: 1fr; }
        }
        .dw-slot-card {
            border: 2px solid #93C5FD;
            border-radius: 12px;
            background: linear-gradient(180deg, #FFFFFF 0%, #F8FBFF 100%);
            padding: 14px 16px;
            cursor: pointer;
            transition: all 0.18s ease;
            display: flex;
            flex-direction: column;
            gap: 10px;
            position: relative;
        }
        .dw-slot-card:hover {
            border-color: #0866D9;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(8, 102, 217, 0.14);
        }
        .dw-slot-card.is-target {
            border-color: #0866D9;
            background: linear-gradient(180deg, #EFF6FF 0%, #DBEAFE 100%);
            box-shadow: 0 0 0 3px rgba(8, 102, 217, 0.18), 0 10px 22px rgba(8, 102, 217, 0.15);
        }
        .dw-mod-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }
        @media (max-width: 1080px) {
            .dw-mod-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 640px) {
            .dw-mod-grid { grid-template-columns: 1fr; }
        }
        .dw-mod-btn {
            text-align: left;
            border: 1.5px solid #BFDBFE;
            border-radius: 12px;
            background: #FFFFFF;
            padding: 12px 14px;
            cursor: pointer;
            transition: all 0.16s ease;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            position: relative;
        }
        .dw-mod-btn:hover {
            border-color: #0866D9;
            background: #F5F9FF;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(8, 102, 217, 0.12);
        }
        .dw-mod-btn.is-selected {
            border-color: #16A34A;
            background: #F0FDF4;
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.14);
        }
    </style>

    <div class="dw-shell"
         x-data="dashboardWidgetsEditor({
            slots: {{ Js::from($selectedKeys) }},
            catalog: {{ Js::from($catalog) }}
         })">
        <div class="dw-wrap">
            <!-- Top Banner -->
            <div class="dw-banner">
                <div class="flex items-center gap-3.5">
                    <span class="w-12 h-12 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center shrink-0">
                        <x-master-icon type="system_settings" :size="34" />
                    </span>
                    <div>
                        <h1 class="text-[20px] font-extrabold tracking-tight text-white m-0">Dashboard Bottom 4 Boxes Setup</h1>
                        <p class="text-[12.5px] font-medium text-sky-100 m-0 mt-0.5">
                            Choose any 4 modules from the software navigation to display inside the Dashboard Recent Activity 2x2 Grid (Strictly 4 Boxes — Never a 5th Box).
                        </p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('settings.color-theme') }}" class="px-3.5 py-2 rounded-lg bg-white/15 hover:bg-white/25 border border-white/30 text-white text-xs font-bold no-underline inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-palette"></i>
                        <span>Color Theme</span>
                    </a>
                    <a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-lg bg-white text-[#0866D9] text-xs font-extrabold no-underline inline-flex items-center gap-1.5 shadow-sm hover:bg-blue-50">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Back to Dashboard</span>
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs font-bold flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-sm"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="px-4 py-3 rounded-xl bg-rose-50 border border-rose-300 text-rose-700 text-xs font-bold flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-sm"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <!-- Active 4 Dashboard Slots Form -->
            <div class="dw-card">
                <div class="dw-sec-bar">
                    <div class="dw-tab-group">
                        <div class="dw-curved-tab">
                            <i class="fa-solid fa-table-cells-large"></i>
                            <span>Active 4 Dashboard Boxes (2x2 Layout Preview)</span>
                        </div>
                        <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
                        </svg>
                    </div>
                    <div class="px-4 py-2 flex items-center gap-2">
                        <span class="px-3 py-1 rounded-full bg-emerald-50 border border-emerald-300 text-emerald-800 text-[11.5px] font-extrabold">
                            <i class="fa-solid fa-shield-halved mr-1"></i> Strictly 4 Boxes Enforced (Slots 01 – 04)
                        </span>
                    </div>
                </div>

                <form method="POST" action="{{ route('settings.dashboard-widgets.save') }}" class="m-0">
                    @csrf
                    <div class="px-4 pt-3.5 text-[12.5px] font-semibold text-slate-600 flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-1 rounded-md bg-blue-50 text-[#0866D9] border border-blue-200 font-extrabold">
                            Step 1:
                        </span>
                        <span>Click any of the 4 Box Slots below to select it as your target slot, then click any module from the Navigation Catalog below.</span>
                    </div>

                    <div class="dw-slots-grid">
                        <template x-for="(key, idx) in slots" :key="'slot-' + idx">
                            <div class="dw-slot-card"
                                 :class="{ 'is-target': activeSlot === idx }"
                                 @click="activeSlot = idx">
                                <input type="hidden" name="widgets[]" :value="key">

                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-[#0866D9] text-white"
                                              x-text="'Box 0' + (idx + 1) + (idx < 2 ? ' (Top Row)' : ' (Bottom Row)')"></span>
                                        <span class="text-[11px] font-bold text-slate-500" x-text="catalog[key]?.group || ''"></span>
                                    </div>

                                    <div class="flex items-center gap-1" @click.stop>
                                        <button type="button"
                                                @click="moveSlot(idx, -1)"
                                                :disabled="idx === 0"
                                                class="w-7 h-7 rounded-lg bg-white border border-slate-200 text-[#0B2863] disabled:opacity-40 cursor-pointer flex items-center justify-center text-xs"
                                                title="Move Backward">
                                            <i class="fa-solid fa-arrow-left"></i>
                                        </button>
                                        <button type="button"
                                                @click="moveSlot(idx, 1)"
                                                :disabled="idx === 3"
                                                class="w-7 h-7 rounded-lg bg-white border border-slate-200 text-[#0B2863] disabled:opacity-40 cursor-pointer flex items-center justify-center text-xs"
                                                title="Move Forward">
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <span class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#0052B4] to-[#0866D9] text-white flex items-center justify-center text-lg shadow shrink-0">
                                        <i :class="catalog[key]?.icon || 'fa-solid fa-cube'"></i>
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <div class="text-[14.5px] font-extrabold text-[#0B2863] truncate" x-text="catalog[key]?.title || key"></div>
                                        <div class="text-[11.5px] font-medium text-slate-600 line-clamp-2" x-text="catalog[key]?.description || ''"></div>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-extrabold shrink-0"
                                          :class="activeSlot === idx ? 'bg-[#0866D9] text-white' : 'bg-blue-50 text-[#0866D9] border border-blue-200'"
                                          x-text="activeSlot === idx ? 'Target Selected' : 'Click To Change'"></span>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="px-4 py-3 bg-[#F5F8FE] border-t border-[#BFD7F4] flex flex-wrap items-center justify-between gap-3">
                        <div class="text-[12px] font-bold text-[#0B2863]">
                            Currently Editing: <span class="text-[#0866D9]" x-text="'Box 0' + (activeSlot + 1) + ' — ' + (catalog[slots[activeSlot]]?.title || '')"></span>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5">
                            <button type="submit"
                                    form="dwResetForm"
                                    class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 text-xs font-bold inline-flex items-center gap-1.5 cursor-pointer hover:bg-slate-100">
                                <i class="fa-solid fa-rotate-left text-[#0866D9]"></i>
                                <span>Restore Default 4 Boxes</span>
                            </button>

                            <button type="submit"
                                    class="px-5 py-2 rounded-lg bg-[#0866D9] hover:bg-[#0052B4] border-0 text-white text-xs font-extrabold inline-flex items-center gap-2 cursor-pointer shadow">
                                <i class="fa-solid fa-floppy-disk"></i>
                                <span>Save Dashboard 4 Boxes</span>
                            </button>
                        </div>
                    </div>
                </form>

                <form id="dwResetForm" method="POST" action="{{ route('settings.dashboard-widgets.reset') }}" class="hidden">
                    @csrf
                </form>
            </div>

            <!-- Complete Navigation Module Picker -->
            <div class="dw-card">
                <div class="dw-sec-bar">
                    <div class="dw-tab-group">
                        <div class="dw-curved-tab">
                            <i class="fa-solid fa-compass"></i>
                            <span>Complete Navigation Catalog (Assign Any Module to Box 01–04)</span>
                        </div>
                        <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
                        </svg>
                    </div>

                    <div class="px-4 py-2 flex items-center gap-2">
                        <input type="text"
                               x-model="search"
                               placeholder="Search module..."
                               class="px-3 py-1.5 rounded-lg border border-blue-200 bg-white text-xs font-semibold text-[#0B2863] focus:outline-none focus:border-[#0866D9]">
                    </div>
                </div>

                <div class="p-4 space-y-5">
                    @foreach($groupedCatalog as $groupName => $items)
                        <div>
                            <div class="text-[12.5px] font-extrabold text-[#0B2863] mb-2.5 pb-1 border-b border-blue-100 flex items-center justify-between">
                                <span><i class="fa-solid fa-folder-open text-[#0866D9] mr-1.5"></i>{{ $groupName }}</span>
                                <span class="text-[11px] font-bold text-slate-500">{{ count($items) }} Modules</span>
                            </div>

                            <div class="dw-mod-grid">
                                @foreach($items as $item)
                                    <button type="button"
                                            x-show="!search || {{ Js::from(strtolower($item['title'] . ' ' . $item['group'] . ' ' . $item['description'])) }}.includes(search.toLowerCase())"
                                            @click="assignModule('{{ $item['key'] }}')"
                                            :class="{ 'is-selected': slots.includes('{{ $item['key'] }}') }"
                                            class="dw-mod-btn">
                                        <span class="w-10 h-10 rounded-xl flex items-center justify-center text-sm shrink-0"
                                              :class="slots.includes('{{ $item['key'] }}') ? 'bg-emerald-600 text-white' : 'bg-blue-50 text-[#0866D9] border border-blue-200'">
                                            <i class="{{ $item['icon'] }}"></i>
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="text-[13px] font-extrabold text-[#0B2863] truncate">{{ $item['title'] }}</span>
                                                <template x-if="slots.indexOf('{{ $item['key'] }}') !== -1">
                                                    <span class="px-2 py-0.5 rounded-full bg-emerald-600 text-white text-[10px] font-extrabold shrink-0"
                                                          x-text="'Box 0' + (slots.indexOf('{{ $item['key'] }}') + 1)"></span>
                                                </template>
                                            </div>
                                            <div class="text-[11px] font-medium text-slate-600 mt-0.5 leading-snug">
                                                {{ $item['description'] }}
                                            </div>
                                        </div>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <script>
        function dashboardWidgetsEditor(cfg) {
            return {
                slots: (cfg.slots || []).slice(0, 4),
                catalog: cfg.catalog || {},
                activeSlot: 0,
                search: '',

                assignModule(key) {
                    const existingIdx = this.slots.indexOf(key);
                    if (existingIdx === this.activeSlot) {
                        return;
                    }
                    const next = [...this.slots];
                    if (existingIdx !== -1) {
                        // Swap slots so all 4 boxes stay distinct & strictly 4 slots
                        const prevKey = next[this.activeSlot];
                        next[this.activeSlot] = key;
                        next[existingIdx] = prevKey;
                    } else {
                        next[this.activeSlot] = key;
                    }
                    this.slots = next.slice(0, 4);
                },

                moveSlot(idx, delta) {
                    const target = idx + delta;
                    if (target < 0 || target > 3) return;
                    const next = [...this.slots];
                    const tmp = next[idx];
                    next[idx] = next[target];
                    next[target] = tmp;
                    this.slots = next;
                    this.activeSlot = target;
                },
            };
        }
    </script>
</x-app-layout>
