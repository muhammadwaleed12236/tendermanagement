@php
    $totalPctDb = round(($summary['db_bytes'] / $summary['total_bytes']) * 100, 1);
    $totalPctMod = round(($summary['mod_bytes'] / $summary['total_bytes']) * 100, 1);
    $totalPctOther = max(0, round(100 - $totalPctDb - $totalPctMod, 1));
    $ringC = 2 * pi() * 48;
@endphp

<x-app-layout>
    <style>
        .bk-shell {
            font-family: var(--erp-font-family, 'Inter', system-ui, sans-serif);
            background: linear-gradient(180deg, #E2EEFB 0%, #F5F8FE 55%, #E7F1FC 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 20px 42px;
            color: #0B2863;
        }
        .bk-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            box-sizing: border-box;
            font-style: normal !important;
        }
        .bk-wrap {
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .bk-banner {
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
        .bk-card {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 5px 16px rgba(21, 101, 192, 0.10);
        }
        .bk-sec-bar {
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            min-height: 42px;
            display: flex;
            align-items: stretch;
            justify-content: space-between;
        }
        .bk-curved-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 15px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 800;
            white-space: nowrap;
        }
        .bk-launcher-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }
        @media (max-width: 1180px) {
            .bk-launcher-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        .bk-launch-card {
            position: relative;
            overflow: hidden;
            background: linear-gradient(180deg, #FFFFFF 0%, #EAF0FA 100%);
            border: 2px solid #173870;
            border-radius: 20px;
            padding: 15px 14px 23px;
            display: flex;
            align-items: center;
            gap: 11px;
            min-height: 98px;
            text-decoration: none;
            color: #0B2863;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
            transition: transform 0.16s ease, box-shadow 0.16s ease;
        }
        .bk-launch-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.10);
        }
        .bk-launch-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 25px;
            pointer-events: none;
            z-index: 1;
        }
        .bk-launch-ico {
            position: relative;
            z-index: 2;
            width: 48px;
            height: 48px;
            border-radius: 14px;
            border-top: 1.5px solid rgba(255, 255, 255, 0.4);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .bk-launch-card:hover .bk-launch-ico {
            transform: scale(1.08) rotate(-4deg);
        }
        .bk-launch-body {
            position: relative;
            z-index: 2;
            flex: 1;
            min-width: 0;
            text-align: center;
        }
        .bk-launch-lbl { font-size: 13.5px; font-weight: 800; line-height: 1.25; }
        .bk-launch-sub { font-size: 11px; font-weight: 600; color: #0B2863; line-height: 1.25; margin-top: 3px; opacity: 0.88; }
        .bk-pal-navy { background: linear-gradient(180deg, #FFFFFF 0%, #EAF0FA 100%); border-color: #173870; }
        .bk-pal-navy .bk-launch-ico { background: #173870; border-bottom: 4px solid #0b1c3b; box-shadow: 0 8px 18px rgba(23, 56, 112, 0.35); }
        .bk-pal-navy .bk-launch-lbl { color: #173870; }

        .bk-pal-green { background: linear-gradient(180deg, #FFFFFF 0%, #EDF5E9 100%); border-color: #315D32; }
        .bk-pal-green .bk-launch-ico { background: #315D32; border-bottom: 4px solid #183219; box-shadow: 0 8px 18px rgba(49, 93, 50, 0.35); }
        .bk-pal-green .bk-launch-lbl { color: #315D32; }

        .bk-pal-orange { background: linear-gradient(180deg, #FFFFFF 0%, #FFF0DF 100%); border-color: #B94E00; }
        .bk-pal-orange .bk-launch-ico { background: #B94E00; border-bottom: 4px solid #6b2b00; box-shadow: 0 8px 18px rgba(185, 78, 0, 0.35); }
        .bk-pal-orange .bk-launch-lbl { color: #B94E00; }

        .bk-pal-purple { background: linear-gradient(180deg, #FFFFFF 0%, #F3E8FF 100%); border-color: #5900B8; }
        .bk-pal-purple .bk-launch-ico { background: #5900B8; border-bottom: 4px solid #300066; box-shadow: 0 8px 18px rgba(89, 0, 184, 0.35); }
        .bk-pal-purple .bk-launch-lbl { color: #5900B8; }
        .bk-grid-2 {
            display: grid;
            grid-template-columns: 1.35fr 1fr;
            gap: 14px;
            align-items: stretch;
        }
        .bk-grid-equal {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            align-items: stretch;
        }
        @media (max-width: 1040px) {
            .bk-grid-2, .bk-grid-equal { grid-template-columns: minmax(0, 1fr); }
        }
        .bk-table-wrap {
            border: 1.5px solid #9DC0EC;
            border-radius: 10px;
            overflow-x: auto;
            background: #FFFFFF;
        }
        .bk-table {
            width: 100%;
            border-collapse: collapse;
        }
        .bk-table thead th {
            background: #0866D9;
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 700;
            padding: 9px 10px;
            text-align: center;
            border-right: 1px solid rgba(255, 255, 255, 0.2);
            white-space: nowrap;
        }
        .bk-table thead th:last-child { border-right: 0; }
        .bk-table tbody td {
            padding: 8px 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0F172A;
            text-align: center;
            border-bottom: 1px solid #E5EEF9;
            border-right: 1px solid #EDF3FC;
        }
        .bk-table tbody td:last-child { border-right: 0; }
        .bk-table tbody tr:hover td { background: #EAF3FF; }
        .bk-table-compact thead th {
            padding: 7px 4px;
            font-size: 11px;
        }
        .bk-table-compact tbody td {
            padding: 6px 4px;
            font-size: 11px;
        }
        .bk-table-compact .bk-act-btn {
            width: 24px;
            height: 24px;
            border-radius: 6px;
            font-size: 10.5px;
        }
        .bk-input, .bk-select {
            width: 100%;
            height: 37px;
            padding: 0 11px;
            border: 1.5px solid #9DC0EC;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0F172A;
            background: #FFFFFF;
        }
        .bk-act-btn {
            width: 29px;
            height: 29px;
            border-radius: 7px;
            border: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: #FFFFFF;
            cursor: pointer;
            text-decoration: none;
        }
        /* Sleek Custom Rounded ERP Checkboxes Across Backup Module */
        .bk-chk {
            appearance: none;
            -webkit-appearance: none;
            width: 17px;
            height: 17px;
            border-radius: 5px;
            border: 1.5px solid var(--erp-input-border, #93C5FD);
            background: #FFFFFF;
            display: inline-grid;
            place-content: center;
            cursor: pointer;
            vertical-align: middle;
            flex-shrink: 0;
            transition: all 0.16s ease;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
            margin: 0;
        }
        .bk-chk:hover {
            border-color: var(--erp-primary, #0866D9);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--erp-primary, #0866D9) 14%, transparent);
        }
        .bk-chk::before {
            content: "";
            width: 10px;
            height: 10px;
            clip-path: polygon(14% 44%, 0 65%, 50% 100%, 100% 16%, 80% 0%, 43% 62%);
            transform: scale(0);
            transition: transform 0.14s ease-in-out;
            background-color: #FFFFFF;
        }
        .bk-chk:checked {
            background: linear-gradient(180deg, var(--erp-section-heading-bg, #1E88E5) 0%, var(--erp-primary, #0866D9) 100%);
            border-color: var(--erp-btn-border, #0052B4);
            box-shadow: 0 2px 5px color-mix(in srgb, var(--erp-primary, #0866D9) 28%, transparent);
        }
        .bk-chk:checked::before {
            transform: scale(1);
        }
        .bk-table thead th .bk-chk {
            width: 16px;
            height: 16px;
            border-radius: 4.5px;
            border: 1.5px solid rgba(255, 255, 255, 0.90);
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 1px 3px rgba(0, 20, 60, 0.22);
        }
        .bk-table thead th .bk-chk::before {
            background-color: var(--erp-primary, #0866D9);
        }
        .bk-table thead th .bk-chk:checked {
            background: #FFFFFF;
            border-color: #FFFFFF;
            box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.35);
        }
    </style>

    <div class="bk-shell" x-data="{ inspectOpen: false, inspectData: null, loadingInspect: false, selectedBackupIds: [], toggleAllBackups(ids, checked) { this.selectedBackupIds = checked ? ids.map(Number) : []; }, isAllBackupsSelected(ids) { return ids.length > 0 && ids.every(id => this.selectedBackupIds.includes(Number(id))); }, async openInspect(id) { this.inspectOpen = true; this.loadingInspect = true; try { const r = await fetch('/system/backup/inspect/' + id); this.inspectData = await r.json(); } finally { this.loadingInspect = false; } } }">
        <div class="bk-wrap">

            @if(session('success'))
                <div class="px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs font-bold flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="px-4 py-3 rounded-xl bg-rose-50 border border-rose-300 text-rose-800 text-xs font-bold flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                    <span>{{ session('error') }}</span>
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
            <div class="bk-banner">
                <div class="flex items-center gap-3.5">
                    <div class="erp-master-3d-ico" aria-hidden="true">
                        <x-master-icon type="data_backup" />
                    </div>
                    <div>
                        <h1 class="text-xl font-extrabold m-0">Data Backup, Export &amp; Safe Restore</h1>
                        <p class="text-xs text-sky-100 m-0">Atomic Snapshot Protection &bull; Full ZIP Bundles, SQL Dumps, Scheduled Backups &amp; Safe Restore</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-lg bg-white text-[#0B2863] text-xs font-bold no-underline inline-flex items-center gap-2 shadow-sm hover:bg-blue-50">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Back To Previous Screen</span>
                    </a>
                </div>
            </div>

            <!-- Page Navigation Strip (Pages 01 - 06) -->
            <div class="flex flex-wrap gap-2">
                @foreach([
                    ['dashboard', 'fa-solid fa-table-columns', 'Page 01: Backup Dashboard'],
                    ['create', 'fa-solid fa-database', 'Page 02: Create New Backup'],
                    ['export', 'fa-solid fa-file-export', 'Page 03: Export & Download'],
                    ['restore', 'fa-solid fa-rotate-left', 'Page 04: Safe Restore Data'],
                    ['schedule', 'fa-solid fa-calendar-check', 'Page 05: Automatic Schedule'],
                    ['history', 'fa-solid fa-clock-rotate-left', 'Page 06: History & Activity Log'],
                ] as [$pKey, $pIco, $pLabel])
                    <a href="{{ route('system.backup.index', ['page' => $pKey]) }}"
                       class="px-3.5 py-2 rounded-lg border text-xs font-bold no-underline inline-flex items-center gap-1.5 {{ $page === $pKey ? 'bg-[#0866D9] border-[#0866D9] text-white shadow' : 'bg-white border-[#9DC0EC] text-[#0B2863] hover:bg-blue-50' }}">
                        <i class="{{ $pIco }}"></i>
                        <span>{{ $pLabel }}</span>
                    </a>
                @endforeach
            </div>

            <!-- =================================================================
                 PAGE 01: MAIN BACKUP DASHBOARD
                 ================================================================= -->
            @if($page === 'dashboard')
                <!-- 4 Launcher Action Cards (Tender Register Lock PDF Curved-Wave Standard) -->
                <div class="bk-launcher-grid">
                    <a href="{{ route('system.backup.index', ['page' => 'create']) }}" class="bk-launch-card bk-pal-navy">
                        <span class="bk-launch-ico"><i class="fa-solid fa-database"></i></span>
                        <div class="bk-launch-body">
                            <div class="bk-launch-lbl">Create New Backup</div>
                            <div class="bk-launch-sub">Take full or module backup now</div>
                        </div>
                        <svg class="bk-launch-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C9D6F0" fill-opacity="0.65"/>
                            <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C9D6F0" fill-opacity="0.95"/>
                        </svg>
                    </a>
                    <a href="{{ route('system.backup.index', ['page' => 'export']) }}" class="bk-launch-card bk-pal-green">
                        <span class="bk-launch-ico"><i class="fa-solid fa-download"></i></span>
                        <div class="bk-launch-body">
                            <div class="bk-launch-lbl">Export &amp; Download</div>
                            <div class="bk-launch-sub">Download backup (.zip / .sql)</div>
                        </div>
                        <svg class="bk-launch-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C8DEC9" fill-opacity="0.65"/>
                            <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C8DEC9" fill-opacity="0.95"/>
                        </svg>
                    </a>
                    <a href="{{ route('system.backup.index', ['page' => 'restore']) }}" class="bk-launch-card bk-pal-orange">
                        <span class="bk-launch-ico"><i class="fa-solid fa-rotate-left"></i></span>
                        <div class="bk-launch-body">
                            <div class="bk-launch-lbl">Safe Restore Data</div>
                            <div class="bk-launch-sub">Restore state safely</div>
                        </div>
                        <svg class="bk-launch-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#F8D7B8" fill-opacity="0.65"/>
                            <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#F8D7B8" fill-opacity="0.95"/>
                        </svg>
                    </a>
                    <a href="{{ route('system.backup.index', ['page' => 'schedule']) }}" class="bk-launch-card bk-pal-purple">
                        <span class="bk-launch-ico"><i class="fa-solid fa-gear"></i></span>
                        <div class="bk-launch-body">
                            <div class="bk-launch-lbl">Automatic Backup</div>
                            <div class="bk-launch-sub">Daily schedule &amp; retention</div>
                        </div>
                        <svg class="bk-launch-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#E2CCFA" fill-opacity="0.65"/>
                            <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#E2CCFA" fill-opacity="0.95"/>
                        </svg>
                    </a>
                </div>

                <!-- Section & Module Management + Summary Stats -->
                <div class="bk-grid-2">
                    <div class="bk-card">
                        <div class="bk-sec-bar">
                            <div class="flex items-stretch">
                                <div class="bk-curved-tab"><i class="fa-solid fa-cubes"></i><span>Section &amp; Module Backup Management</span></div>
                                <svg width="24" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('system.backup.create') }}" class="p-4 space-y-3.5" x-data="{ selMods: {{ Js::from(array_keys($moduleStats)) }}, toggleAllMods(chk) { this.selMods = chk ? {{ Js::from(array_keys($moduleStats)) }} : []; } }">
                            @csrf
                            <input type="hidden" name="redirect_page" value="dashboard">
                            <input type="hidden" name="backup_type" value="module">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="text-xs font-extrabold text-[#0B2863]">1. Select Sections / Modules For Backup (<span x-text="selMods.length"></span> selected)</div>
                                <div class="flex items-center gap-2 text-[11px] font-bold">
                                    <button type="button" @click="toggleAllMods(true)" class="px-2 py-0.5 rounded bg-blue-50 text-[#0866D9] border border-blue-200 cursor-pointer">Select All</button>
                                    <button type="button" @click="toggleAllMods(false)" class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 border border-slate-200 cursor-pointer">Clear All</button>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach($moduleStats as $mKey => $mInfo)
                                    <label class="p-2.5 rounded-xl border border-[#C9E1FF] bg-[#F8FBFF] flex items-center justify-between gap-2 cursor-pointer hover:border-[#0866D9]" :class="selMods.includes('{{ $mKey }}') ? 'ring-1 ring-[#0866D9] bg-[#EFF6FF]' : 'opacity-70 bg-slate-50'">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <input type="checkbox" name="modules[]" value="{{ $mKey }}" x-model="selMods" class="bk-chk">
                                            <div class="min-w-0">
                                                <div class="text-xs font-bold text-[#0B2863] truncate">{{ $mInfo['label'] }}</div>
                                                <div class="text-[10.5px] text-slate-500">{{ $mInfo['table_count'] }} tables &bull; {{ number_format($mInfo['record_count']) }} rows &bull; {{ number_format($mInfo['file_count'] ?? 0) }} files</div>
                                            </div>
                                        </div>
                                        <span class="px-2 py-0.5 rounded bg-[#0866D9] text-white text-[10px] font-bold shrink-0">{{ $mInfo['est_size'] }}</span>
                                    </label>
                                @endforeach
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-200">
                                <div class="flex items-center gap-4 text-xs font-bold">
                                    <span>Select Format:</span>
                                    <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                        <input type="radio" name="format" value="zip" checked class="accent-[#0866D9]">
                                        <span>ZIP Bundle (DB + Uploads)</span>
                                        <span class="px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px]">Recommended</span>
                                    </label>
                                    <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                        <input type="radio" name="format" value="sql" class="accent-[#0866D9]">
                                        <span>SQL Dump (DB Only)</span>
                                    </label>
                                </div>

                                <button type="submit" class="px-4 py-2 rounded-lg bg-[#0866D9] hover:bg-[#0052B4] border-0 text-white text-xs font-extrabold cursor-pointer inline-flex items-center gap-2 shadow">
                                    <i class="fa-solid fa-bolt"></i> Create Selected Backup
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Backup Summary Statistics -->
                    <div class="bk-card">
                        <div class="bk-sec-bar">
                            <div class="flex items-stretch">
                                <div class="bk-curved-tab"><i class="fa-solid fa-chart-simple"></i><span>Backup Summary Statistics</span></div>
                                <svg width="24" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>

                        <div class="p-4 grid grid-cols-2 gap-3 text-xs">
                            <div class="p-3 rounded-xl bg-[#F8FBFF] border border-[#C9E1FF] flex items-center gap-2.5">
                                <span class="w-9 h-9 rounded-lg bg-[#0866D9] text-white flex items-center justify-center shrink-0"><i class="fa-solid fa-box-archive"></i></span>
                                <div class="min-w-0 flex-1 text-center">
                                    <div class="text-[11px] font-bold text-slate-500">Total Backups</div>
                                    <div class="text-base font-extrabold text-[#0B2863]">{{ str_pad((string) $summary['total_backups'], 2, '0', STR_PAD_LEFT) }}</div>
                                </div>
                            </div>
                            <div class="p-3 rounded-xl bg-[#F8FBFF] border border-[#C9E1FF] flex items-center gap-2.5">
                                <span class="w-9 h-9 rounded-lg bg-[#16A34A] text-white flex items-center justify-center shrink-0"><i class="fa-solid fa-calendar-day"></i></span>
                                <div class="min-w-0 flex-1 text-center">
                                    <div class="text-[11px] font-bold text-slate-500">Last Backup</div>
                                    <div class="text-xs font-extrabold text-[#0B2863] truncate">{{ $summary['last_backup'] }}</div>
                                </div>
                            </div>
                            <div class="p-3 rounded-xl bg-[#F8FBFF] border border-[#C9E1FF] flex items-center gap-2.5">
                                <span class="w-9 h-9 rounded-lg bg-[#0284C7] text-white flex items-center justify-center shrink-0"><i class="fa-solid fa-weight-hanging"></i></span>
                                <div class="min-w-0 flex-1 text-center">
                                    <div class="text-[11px] font-bold text-slate-500">Latest File Size</div>
                                    <div class="text-sm font-extrabold text-[#0B2863]">{{ $summary['latest_size'] }}</div>
                                </div>
                            </div>
                            <div class="p-3 rounded-xl bg-[#F8FBFF] border border-[#C9E1FF] flex items-center gap-2.5">
                                <span class="w-9 h-9 rounded-lg bg-[#7C3AED] text-white flex items-center justify-center shrink-0"><i class="fa-solid fa-hard-drive"></i></span>
                                <div class="min-w-0 flex-1 text-center">
                                    <div class="text-[11px] font-bold text-slate-500">Total Storage Used</div>
                                    <div class="text-sm font-extrabold text-[#0B2863]">{{ $summary['total_storage'] }}</div>
                                </div>
                            </div>
                            <div class="col-span-2 p-3 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between">
                                <span class="font-bold text-emerald-900 flex items-center gap-2"><i class="fa-solid fa-shield-check text-emerald-600"></i> Backup Health</span>
                                <strong class="text-emerald-700">100% Verified</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Backup History + Quick Automatic Backup Schedule -->
                <div class="bk-grid-2">
                    <div class="bk-card">
                        <div class="bk-sec-bar">
                            <div class="flex items-stretch">
                                <div class="bk-curved-tab"><i class="fa-solid fa-clock-rotate-left"></i><span>Backup History &amp; Export</span></div>
                                <svg width="24" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                            @php
                                $dashBackupIds = $allBackups->take(6)->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
                            @endphp
                            <div class="px-3 flex items-center gap-2.5">
                                <form method="POST" action="{{ route('system.backup.bulk-destroy') }}" data-confirm-delete="Are you sure you want to delete the selected backup archive(s)?" x-show="selectedBackupIds.length > 0" style="display:none;" class="m-0">
                                    @csrf
                                    @method('DELETE')
                                    <template x-for="bid in selectedBackupIds" :key="'dash-del-' + bid">
                                        <input type="hidden" name="backup_ids[]" :value="bid">
                                    </template>
                                    <button type="submit" class="px-2.5 py-1 rounded-md bg-[#DC2626] hover:bg-red-700 border-0 text-white text-[11px] font-bold cursor-pointer inline-flex items-center gap-1.5 shadow-sm">
                                        <i class="fa-solid fa-trash-can"></i>
                                        <span>Delete Selected (<span x-text="selectedBackupIds.length"></span>)</span>
                                    </button>
                                </form>
                                <a href="{{ route('system.backup.index', ['page' => 'history']) }}" class="text-xs font-bold text-[#0866D9] no-underline hover:underline">Full History &rarr;</a>
                            </div>
                        </div>

                        <div class="p-3.5">
                            <div class="bk-table-wrap">
                                <table class="bk-table bk-table-compact">
                                    <thead>
                                        <tr>
                                            <th style="width:32px;">
                                                <input type="checkbox" :checked="isAllBackupsSelected({{ Js::from($dashBackupIds) }})" @change="toggleAllBackups({{ Js::from($dashBackupIds) }}, $event.target.checked)" class="bk-chk" title="Select All">
                                            </th>
                                            <th>Sr.</th>
                                            <th>Backup File Name</th>
                                            <th>Date &amp; Time</th>
                                            <th>Size</th>
                                            <th>Type</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($allBackups->take(6) as $idx => $b)
                                            <tr>
                                                <td>
                                                    <input type="checkbox" value="{{ $b->id }}" x-model.number="selectedBackupIds" class="bk-chk" aria-label="Select backup {{ $b->name }}">
                                                </td>
                                                <td class="whitespace-nowrap">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                                <td class="text-left font-bold text-[#0B2863]">
                                                    <div style="max-width: 112px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $b->name }}">
                                                        {{ $b->name }}
                                                    </div>
                                                    @if($b->status === 'Failed')
                                                        <span class="mt-0.5 inline-block px-1 py-0.5 rounded bg-rose-100 text-rose-700 text-[9.5px] font-bold">Failed</span>
                                                    @endif
                                                </td>
                                                <td class="whitespace-nowrap" style="font-size: 10.5px;">{{ $b->created_at?->timezone('Asia/Karachi')->format('d-M-Y h:i A') }}</td>
                                                <td class="whitespace-nowrap">{{ $b->humanSize() }}</td>
                                                <td class="whitespace-nowrap"><span class="px-1.5 py-0.5 rounded-full bg-blue-100 text-[#0052B4] text-[10px] font-bold">{{ ucfirst($b->backup_type) }}</span></td>
                                                <td class="whitespace-nowrap">
                                                    <div class="inline-flex items-center gap-1">
                                                        @if($b->status !== 'Failed' && $b->file_path && file_exists($b->file_path) && (int) $b->file_size > 0)
                                                            <a href="{{ route('system.backup.download', $b) }}" class="bk-act-btn bg-[#16A34A]" title="Download"><i class="fa-solid fa-download"></i></a>
                                                        @endif
                                                        <button type="button" @click="openInspect({{ $b->id }})" class="bk-act-btn bg-[#0866D9]" title="Inspect"><i class="fa-solid fa-eye"></i></button>
                                                        <form method="POST" action="{{ route('system.backup.destroy', $b) }}" data-confirm-delete="Are you sure you want to delete this backup archive?" class="inline m-0">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="bk-act-btn bg-[#DC2626]" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="7" class="p-6 text-slate-400">No Backups Created Yet. Click "Create Selected Backup" Above To Generate Your First Snapshot.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Automatic Scheduled Backup Card -->
                    <div class="bk-card">
                        <div class="bk-sec-bar">
                            <div class="flex items-stretch">
                                <div class="bk-curved-tab"><i class="fa-solid fa-calendar-check"></i><span>Automatic Scheduled Backup</span></div>
                                <svg width="24" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('system.backup.schedule.save') }}" class="p-4 space-y-2.5 text-xs">
                            @csrf
                            <input type="hidden" name="schedule_id" value="{{ $defaultSchedule->id ?? '' }}">
                            <input type="hidden" name="name" value="{{ $defaultSchedule->name ?? 'Daily Full ERP Backup' }}">
                            <input type="hidden" name="backup_type" value="full">
                            <input type="hidden" name="redirect_page" value="dashboard">
                            <input type="hidden" name="zip_compression" value="1">
                            <input type="hidden" name="run_in_background" value="1">
                            <input type="hidden" name="notify_success" value="1">
                            <input type="hidden" name="notify_failure" value="1">

                            <div class="flex items-center justify-between p-2.5 rounded-lg bg-[#F5F8FE] border border-[#C9E1FF]">
                                <span class="font-bold text-[#0B2863]">Automatic Backup Status</span>
                                <label class="inline-flex items-center gap-1.5 font-extrabold text-emerald-700 cursor-pointer">
                                    <input type="checkbox" name="is_active" value="1" {{ ($defaultSchedule->is_active ?? true) ? 'checked' : '' }} class="bk-chk">
                                    <span>Enabled</span>
                                </label>
                            </div>

                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label class="block font-bold mb-1">Frequency</label>
                                    <select name="frequency" class="bk-select h-8">
                                        <option value="daily" {{ ($defaultSchedule->frequency ?? 'daily') === 'daily' ? 'selected' : '' }}>Daily</option>
                                        <option value="weekly" {{ ($defaultSchedule->frequency ?? '') === 'weekly' ? 'selected' : '' }}>Weekly</option>
                                        <option value="monthly" {{ ($defaultSchedule->frequency ?? '') === 'monthly' ? 'selected' : '' }}>Monthly</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold mb-1">Backup Time</label>
                                    <input type="text" name="run_time" value="{{ $defaultSchedule->run_time ?? '23:00' }}" class="bk-input h-8">
                                </div>
                                <div>
                                    <label class="block font-bold mb-1">Retention (Days)</label>
                                    <input type="number" name="retention_days" min="1" value="{{ $defaultSchedule->retention_days ?? 30 }}" class="bk-input h-8">
                                </div>
                                <div>
                                    <label class="block font-bold mb-1">Backup Target</label>
                                    <input type="text" name="storage_location" value="{{ $defaultSchedule->storage_location ?? 'Local Storage + Safe Vault' }}" class="bk-input h-8">
                                </div>
                            </div>

                            <button type="submit" class="w-full py-2 rounded-lg bg-[#16A34A] hover:bg-emerald-700 border-0 text-white text-xs font-extrabold cursor-pointer">
                                <i class="fa-solid fa-floppy-disk mr-1"></i> Save Settings
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Safe Restore Quick Panel + ZIP Structure Tree -->
                <div class="bk-grid-2">
                    <div class="bk-card">
                        <div class="bk-sec-bar">
                            <div class="flex items-stretch">
                                <div class="bk-curved-tab"><i class="fa-solid fa-shield-halved"></i><span>3. Safe Restore From Backup (No Overwrites / No Duplicates)</span></div>
                                <svg width="24" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('system.backup.restore') }}" class="p-4 space-y-3 text-xs">
                            @csrf
                            <input type="hidden" name="restore_mode" value="complete">
                            <div class="p-3 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 font-semibold flex items-start gap-2.5">
                                <i class="fa-solid fa-triangle-exclamation text-amber-600 text-base mt-0.5"></i>
                                <span><strong>Safety First:</strong> System automatically creates a pre-restore safety snapshot before truncating tables in a single atomic transaction so exact backup state is restored without duplicate primary keys.</span>
                            </div>

                            <div class="flex flex-wrap items-center gap-2.5">
                                <select name="backup_id" required class="bk-select flex-1">
                                    <option value="">-- Select Backup Snapshot --</option>
                                    @foreach($allBackups->where('status', 'Success') as $b)
                                        <option value="{{ $b->id }}">{{ $b->name }} ({{ $b->created_at?->timezone('Asia/Karachi')->format('d-M-Y h:i A') }} &bull; {{ $b->record_count }} rows)</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-5 py-2 rounded-lg bg-[#0866D9] hover:bg-[#0052B4] border-0 text-white font-extrabold cursor-pointer">
                                    <i class="fa-solid fa-rotate-left mr-1"></i> Restore Now
                                </button>
                            </div>
                            <label class="flex items-center gap-2 font-bold text-[#0B2863] cursor-pointer">
                                <input type="checkbox" name="confirm_safe_restore" value="1" required class="bk-chk">
                                <span>I understand an automatic fallback snapshot will be taken before restoring selected backup state.</span>
                            </label>
                        </form>
                    </div>

                    <div class="bk-card">
                        <div class="bk-sec-bar">
                            <div class="flex items-stretch">
                                <div class="bk-curved-tab"><i class="fa-solid fa-folder-tree"></i><span>PC Download Export Preview (.zip Contents)</span></div>
                                <svg width="24" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>

                        <div class="p-4 text-xs font-mono text-slate-700 space-y-1.5 bg-[#F8FBFF]">
                            <div class="font-bold text-[#0B2863]"><i class="fa-solid fa-file-zipper text-amber-500 mr-1.5"></i> AlMadinaERP_Backup_{{ now('Asia/Karachi')->format('Y-m-d') }}.zip</div>
                            <div class="pl-5"><i class="fa-solid fa-file-code text-[#0866D9] mr-1"></i> manifest.json (Metadata &amp; Table Counts)</div>
                            <div class="pl-5"><i class="fa-solid fa-folder-open text-amber-500 mr-1"></i> Documents/ (Structured Module Folders with Native PDF &amp; Excel Exports)</div>
                            <div class="pl-10 text-[11px] text-slate-600">Bills &amp; Invoices/ (.pdf Invoices, Challans, WCC + .xlsx Register + Attachments)</div>
                            <div class="pl-10 text-[11px] text-slate-600">Quotations/ (.pdf + .xlsx) &bull; Cheques/ (.xlsx Sheet-1/2 + .pdf Reports)</div>
                            <div class="pl-10 text-[11px] text-slate-600">Tenders/, e-PADS/, To-Do List/ (.pdf Award/LOI/Reports + .xlsx + Attachments)</div>
                            <div class="pl-10 text-[11px] text-slate-600">Departments &amp; Budgets/, Expenses &amp; Cash Flow/, Bank Accounts/, Advance Payments/, Master Data &amp; Firm Profiles/</div>
                            <div class="pl-5"><i class="fa-solid fa-folder-open text-amber-500 mr-1"></i> database/ (erp_snapshot.json &bull; erp_dump.sql)</div>
                            <div class="pl-5"><i class="fa-solid fa-folder-open text-amber-500 mr-1"></i> files/ &amp; files_public/ (Scoped uploaded documents for Safe Restore)</div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- =================================================================
                 PAGE 02: CREATE NEW BACKUP
                 ================================================================= -->
            @if($page === 'create')
                <div class="bk-card">
                    <div class="bk-sec-bar">
                        <div class="flex items-stretch">
                            <div class="bk-curved-tab"><i class="fa-solid fa-database"></i><span>Create New Backup</span></div>
                            <svg width="24" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('system.backup.create') }}" class="p-5 space-y-5" x-data="{ bType: 'full', createMods: {{ Js::from(array_keys($moduleStats)) }}, toggleAllCreateMods(chk) { this.createMods = chk ? {{ Js::from(array_keys($moduleStats)) }} : []; } }">
                        @csrf
                        <input type="hidden" name="redirect_page" value="history">

                        <!-- 4 Type Selector Cards -->
                        <div class="bk-launcher-grid">
                            @foreach([
                                ['full', '#0866D9', 'fa-solid fa-database', 'Full Database Backup', 'Backup all sections & modules'],
                                ['module', '#16A34A', 'fa-solid fa-cubes', 'Module-Wise Backup', 'Select specific modules'],
                                ['custom', '#F59E0B', 'fa-solid fa-list-check', 'Custom Backup', 'Choose sections manually'],
                                ['scheduled', '#7C3AED', 'fa-solid fa-clock', 'Scheduled Snapshot', 'Archive tagged snapshot'],
                            ] as [$tVal, $tCol, $tIco, $tLbl, $tSub])
                                <label class="bk-launch-card cursor-pointer" @click="if('{{ $tVal }}' === 'full' || '{{ $tVal }}' === 'scheduled'){ createMods = {{ Js::from(array_keys($moduleStats)) }}; }" :class="{ 'is-active ring-2 ring-[#0866D9]': bType === '{{ $tVal }}' }">
                                    <span class="bk-launch-ico" style="background:{{ $tCol }};"><i class="{{ $tIco }}"></i></span>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-xs font-extrabold text-[#0B2863]">{{ $tLbl }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $tSub }}</div>
                                    </div>
                                    <input type="radio" name="backup_type" value="{{ $tVal }}" x-model="bType" class="accent-[#0866D9] w-4 h-4 shrink-0 cursor-pointer">
                                </label>
                            @endforeach
                        </div>

                        <div class="bk-grid-equal">
                            <!-- Left: Configuration -->
                            <div class="rounded-xl border border-[#C9E1FF] p-4 space-y-3 text-xs bg-[#F8FBFF]">
                                <div class="font-extrabold text-sm text-[#0052B4] pb-2 border-b border-[#DCEBFA]"><i class="fa-solid fa-gear mr-1.5"></i> Backup Configuration</div>
                                <div>
                                    <label class="block font-bold mb-1">Backup Name <span class="text-rose-600">*</span></label>
                                    <input type="text" name="backup_name" value="AlMadinaERP_Backup_{{ now('Asia/Karachi')->format('Y-m-d_Hi') }}" class="bk-input">
                                </div>
                                <div>
                                    <label class="block font-bold mb-1">Backup Format</label>
                                    <div class="flex flex-wrap gap-4 py-1 font-bold">
                                        <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                            <input type="radio" name="format" value="zip" checked class="accent-[#0866D9]">
                                            <span>ZIP Bundle (Database + Documents + Uploads)</span>
                                        </label>
                                        <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                            <input type="radio" name="format" value="sql" class="accent-[#0866D9]">
                                            <span>SQL Dump (Database Only .sql)</span>
                                        </label>
                                    </div>
                                </div>
                                <input type="hidden" name="include_files" value="0">
                                <label class="flex items-center gap-2 font-bold cursor-pointer">
                                    <input type="checkbox" name="include_files" value="1" checked class="bk-chk">
                                    <span>Include Uploaded Files, Bills, Quotations, Cheques &amp; Attachments</span>
                                </label>
                                <div>
                                    <label class="block font-bold mb-1">Remarks</label>
                                    <textarea name="notes" rows="2" placeholder="Full ERP backup before system update..." class="w-full p-2.5 rounded-lg border border-[#9DC0EC] text-xs font-semibold"></textarea>
                                </div>
                            </div>

                            <!-- Right: Module Table -->
                            <div class="rounded-xl border border-[#C9E1FF] p-4 space-y-3 bg-white">
                                <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-[#DCEBFA]">
                                    <div class="font-extrabold text-sm text-[#0052B4]"><i class="fa-solid fa-table-list mr-1.5"></i> Select Sections / Modules For Backup (<span x-text="createMods.length"></span>)</div>
                                    <div class="flex items-center gap-1.5 text-[11px] font-bold">
                                        <button type="button" @click="toggleAllCreateMods(true)" class="px-2 py-0.5 rounded bg-blue-50 text-[#0866D9] border border-blue-200 cursor-pointer">All</button>
                                        <button type="button" @click="toggleAllCreateMods(false)" class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 border border-slate-200 cursor-pointer">None</button>
                                    </div>
                                </div>
                                <div class="bk-table-wrap">
                                    <table class="bk-table">
                                        <thead>
                                            <tr>
                                                <th style="width:40px;">Sel</th>
                                                <th class="text-left">Section / Module</th>
                                                <th>Tables</th>
                                                <th>Records</th>
                                                <th>Files</th>
                                                <th>Est. Size</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($moduleStats as $mKey => $mInfo)
                                                <tr>
                                                    <td><input type="checkbox" name="modules[]" value="{{ $mKey }}" x-model="createMods" class="bk-chk"></td>
                                                    <td class="text-left font-bold">{{ $mInfo['label'] }}</td>
                                                    <td>{{ str_pad((string) $mInfo['table_count'], 2, '0', STR_PAD_LEFT) }}</td>
                                                    <td>{{ number_format($mInfo['record_count']) }}</td>
                                                    <td>{{ number_format($mInfo['file_count'] ?? 0) }}</td>
                                                    <td class="font-bold text-[#0866D9] whitespace-nowrap">{{ $mInfo['est_size'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap justify-end gap-3 pt-2 border-t border-slate-200">
                            <a href="{{ route('system.backup.index', ['page' => 'dashboard']) }}" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 text-xs font-bold no-underline">Cancel</a>
                            <button type="submit" class="px-6 py-2.5 rounded-lg bg-[#16A34A] hover:bg-emerald-700 border-0 text-white text-xs font-extrabold cursor-pointer inline-flex items-center gap-2 shadow">
                                <i class="fa-solid fa-database"></i> Create Backup Now
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            <!-- =================================================================
                 PAGE 03: EXPORT & DOWNLOAD BACKUP
                 ================================================================= -->
            @if($page === 'export')
                @php
                    $exportBackupIds = $allBackups->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
                @endphp
                <div class="bk-card">
                    <div class="bk-sec-bar">
                        <div class="flex items-stretch">
                            <div class="bk-curved-tab"><i class="fa-solid fa-file-export"></i><span>Export &amp; Download Backup Files</span></div>
                            <svg width="24" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                        <div class="px-3 flex items-center gap-2">
                            <form method="POST" action="{{ route('system.backup.bulk-destroy') }}" data-confirm-delete="Are you sure you want to delete the selected backup archive(s)?" x-show="selectedBackupIds.length > 0" style="display:none;" class="m-0">
                                @csrf
                                @method('DELETE')
                                <template x-for="bid in selectedBackupIds" :key="'exp-del-' + bid">
                                    <input type="hidden" name="backup_ids[]" :value="bid">
                                </template>
                                <button type="submit" class="px-3 py-1 rounded-md bg-[#DC2626] hover:bg-red-700 border-0 text-white text-xs font-bold cursor-pointer inline-flex items-center gap-1.5 shadow-sm">
                                    <i class="fa-solid fa-trash-can"></i>
                                    <span>Delete Selected (<span x-text="selectedBackupIds.length"></span>)</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="p-4 space-y-4">
                        <div class="bk-table-wrap">
                            <table class="bk-table">
                                <thead>
                                    <tr>
                                        <th style="width:40px;">
                                            <input type="checkbox" :checked="isAllBackupsSelected({{ Js::from($exportBackupIds) }})" @change="toggleAllBackups({{ Js::from($exportBackupIds) }}, $event.target.checked)" class="bk-chk" title="Select All">
                                        </th>
                                        <th>Sr. No.</th>
                                        <th>Backup File Name</th>
                                        <th>Format</th>
                                        <th>Date &amp; Time</th>
                                        <th>Size</th>
                                        <th>Tables / Rows</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($allBackups as $idx => $b)
                                        <tr>
                                            <td>
                                                <input type="checkbox" value="{{ $b->id }}" x-model.number="selectedBackupIds" class="bk-chk" aria-label="Select backup {{ $b->name }}">
                                            </td>
                                            <td>{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                            <td class="text-left font-bold text-[#0B2863]">
                                                {{ $b->name }}
                                                @if($b->status === 'Failed')
                                                    <span class="ml-1.5 px-1.5 py-0.5 rounded bg-rose-100 text-rose-700 text-[10px] font-bold">Failed</span>
                                                @endif
                                            </td>
                                            <td><span class="px-2 py-0.5 rounded bg-blue-100 text-[#0052B4] text-[11px] font-bold">{{ strtoupper($b->format) }}</span></td>
                                            <td>{{ $b->created_at?->timezone('Asia/Karachi')->format('d-M-Y h:i A') }}</td>
                                            <td>{{ $b->humanSize() }}</td>
                                            <td>{{ $b->table_count }} tables / {{ number_format($b->record_count) }} rows</td>
                                            <td class="whitespace-nowrap">
                                                <div class="inline-flex items-center gap-1.5">
                                                    @if($b->status !== 'Failed' && $b->file_path && file_exists($b->file_path) && (int) $b->file_size > 0)
                                                        <a href="{{ route('system.backup.download', $b) }}" class="px-2.5 py-1 rounded-md bg-[#16A34A] text-white text-[11px] font-bold no-underline inline-flex items-center gap-1">
                                                            <i class="fa-solid fa-download"></i> Download PC
                                                        </a>
                                                    @endif
                                                    <button type="button" @click="openInspect({{ $b->id }})" class="bk-act-btn bg-[#0866D9]" title="View Details"><i class="fa-solid fa-eye"></i></button>
                                                    <form method="POST" action="{{ route('system.backup.destroy', $b) }}" data-confirm-delete="Are you sure you want to delete this backup archive?" class="inline m-0">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="bk-act-btn bg-[#DC2626]" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="8" class="p-6 text-slate-400">No backup files available yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            <!-- =================================================================
                 PAGE 04: SAFE RESTORE DATA
                 ================================================================= -->
            @if($page === 'restore')
                <div class="bk-card">
                    <div class="bk-sec-bar">
                        <div class="flex items-stretch">
                            <div class="bk-curved-tab"><i class="fa-solid fa-rotate-left"></i><span>Safe Restore Data</span></div>
                            <svg width="24" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('system.backup.restore') }}" enctype="multipart/form-data" class="p-5 space-y-4" x-data="{ rMode: 'complete' }">
                        @csrf
                        <div class="bk-launcher-grid">
                            @foreach([
                                ['complete', '#0866D9', 'Complete Restore', 'Restore full backup (all data & modules)'],
                                ['module', '#16A34A', 'Selected Modules Restore', 'Restore only selected modules'],
                                ['structure', '#F59E0B', 'Restore Table Data', 'Atomic transaction table replace'],
                                ['data', '#7C3AED', 'Restore Uploaded Archive', 'Upload .zip or .json from PC'],
                            ] as [$rmVal, $rmCol, $rmTitle, $rmDesc])
                                <label class="bk-launch-card cursor-pointer" :class="{ 'is-active': rMode === '{{ $rmVal }}' }">
                                    <span class="bk-launch-ico" style="background:{{ $rmCol }};"><i class="fa-solid fa-shield-halved"></i></span>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-xs font-extrabold text-[#0B2863]">{{ $rmTitle }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $rmDesc }}</div>
                                    </div>
                                    <input type="radio" name="restore_mode" value="{{ $rmVal }}" x-model="rMode" class="accent-[#0866D9]">
                                </label>
                            @endforeach
                        </div>

                        <div class="bk-grid-equal text-xs">
                            <div class="p-4 rounded-xl border border-[#C9E1FF] bg-[#F8FBFF] space-y-3">
                                <div class="font-extrabold text-sm text-[#0052B4]">Restore Configuration</div>
                                <div>
                                    <label class="block font-bold mb-1">Select Existing Server Backup</label>
                                    <select name="backup_id" class="bk-select">
                                        <option value="">-- Choose Saved Backup Archive --</option>
                                        @foreach($allBackups->where('status', 'Success') as $b)
                                            <option value="{{ $b->id }}">{{ $b->name }} ({{ $b->humanSize() }} &bull; {{ $b->record_count }} records)</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold mb-1">Or Browse Local Archive (.zip / .sql / .json)</label>
                                    <input type="file" name="backup_file" accept=".zip,.sql,.json" class="w-full text-xs p-1.5 bg-white border border-[#9DC0EC] rounded-lg">
                                </div>
                                <div x-show="rMode === 'module'" style="display:none;" class="space-y-1.5 pt-2 border-t border-slate-200" x-data="{ restMods: {{ Js::from(array_keys($moduleStats)) }} }">
                                    <div class="flex items-center justify-between">
                                        <div class="font-bold text-[#0B2863]">Select Modules To Restore:</div>
                                        <div class="flex gap-1.5 text-[10.5px]">
                                            <button type="button" @click="restMods = {{ Js::from(array_keys($moduleStats)) }}" class="px-1.5 py-0.5 rounded bg-blue-50 text-[#0866D9] border border-blue-200 cursor-pointer font-bold">All</button>
                                            <button type="button" @click="restMods = []" class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 border border-slate-200 cursor-pointer font-bold">None</button>
                                        </div>
                                    </div>
                                    @foreach($moduleStats as $mKey => $mInfo)
                                        <label class="flex items-center gap-2 font-semibold cursor-pointer">
                                            <input type="checkbox" name="modules[]" value="{{ $mKey }}" x-model="restMods" :disabled="rMode !== 'module'" class="bk-chk">
                                            <span>{{ $mInfo['label'] }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="p-4 rounded-xl border border-emerald-300 bg-emerald-50/70 space-y-2.5">
                                <div class="font-extrabold text-sm text-emerald-800"><i class="fa-solid fa-circle-check mr-1.5"></i> Restore Safety Checks</div>
                                <ul class="space-y-1.5 m-0 pl-0 list-none font-semibold text-emerald-900">
                                    <li><i class="fa-solid fa-check text-emerald-600 mr-1.5"></i> Auto-creates Pre-Restore Emergency Snapshot before execution</li>
                                    <li><i class="fa-solid fa-check text-emerald-600 mr-1.5"></i> Executes inside 1 Atomic DB Transaction (All-or-Nothing rollback on error)</li>
                                    <li><i class="fa-solid fa-check text-emerald-600 mr-1.5"></i> Clears target tables cleanly before insert (No duplicate primary keys)</li>
                                    <li><i class="fa-solid fa-check text-emerald-600 mr-1.5"></i> Preserves backup history &amp; active admin login session</li>
                                </ul>

                                <label class="flex items-center gap-2 p-2.5 bg-white rounded-lg border border-amber-300 text-[#0B2863] font-extrabold cursor-pointer mt-2">
                                    <input type="checkbox" name="confirm_safe_restore" value="1" required class="bk-chk">
                                    <span>I confirm Safe Restore (will snapshot current state first).</span>
                                </label>
                            </div>
                        </div>

                        <div class="flex justify-end gap-3 pt-2 border-t border-slate-200">
                            <a href="{{ route('system.backup.index', ['page' => 'dashboard']) }}" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 text-xs font-bold no-underline">Cancel</a>
                            <button type="submit" class="px-6 py-2.5 rounded-lg bg-[#16A34A] hover:bg-emerald-700 border-0 text-white text-xs font-extrabold cursor-pointer inline-flex items-center gap-2 shadow">
                                <i class="fa-solid fa-rotate-left"></i> Restore Now
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            <!-- =================================================================
                 PAGE 05: AUTOMATIC BACKUP SETTINGS
                 ================================================================= -->
            @if($page === 'schedule')
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                    <div class="bk-launch-card"><span class="bk-launch-ico" style="background:#0866D9;"><i class="fa-solid fa-list"></i></span><div><div class="text-[11px] font-bold text-slate-500">Total Schedules</div><div class="text-lg font-extrabold">{{ str_pad((string) $summary['total_schedules'], 2, '0', STR_PAD_LEFT) }}</div></div></div>
                    <div class="bk-launch-card"><span class="bk-launch-ico" style="background:#16A34A;"><i class="fa-solid fa-circle-check"></i></span><div><div class="text-[11px] font-bold text-slate-500">Active Schedules</div><div class="text-lg font-extrabold text-emerald-700">{{ str_pad((string) $summary['active_schedules'], 2, '0', STR_PAD_LEFT) }}</div></div></div>
                    <div class="bk-launch-card"><span class="bk-launch-ico" style="background:#F59E0B;"><i class="fa-solid fa-pause"></i></span><div><div class="text-[11px] font-bold text-slate-500">Paused Schedules</div><div class="text-lg font-extrabold text-amber-700">{{ str_pad((string) $summary['paused_schedules'], 2, '0', STR_PAD_LEFT) }}</div></div></div>
                    <div class="bk-launch-card"><span class="bk-launch-ico" style="background:#0284C7;"><i class="fa-solid fa-calendar-check"></i></span><div class="min-w-0"><div class="text-[11px] font-bold text-slate-500">Last Backup</div><div class="text-xs font-extrabold truncate">{{ $summary['last_backup'] }}</div></div></div>
                    <div class="bk-launch-card"><span class="bk-launch-ico" style="background:#7C3AED;"><i class="fa-solid fa-clock"></i></span><div class="min-w-0"><div class="text-[11px] font-bold text-slate-500">Retention Default</div><div class="text-sm font-extrabold">{{ $defaultSchedule->retention_days ?? 30 }} Days</div></div></div>
                </div>

                <div class="bk-grid-equal">
                    <div class="bk-card">
                        <div class="bk-sec-bar">
                            <div class="flex items-stretch">
                                <div class="bk-curved-tab"><i class="fa-solid fa-calendar-plus"></i><span>Create / Update Backup Schedule</span></div>
                                <svg width="24" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('system.backup.schedule.save') }}" class="p-4 space-y-3 text-xs">
                            @csrf
                            <input type="hidden" name="redirect_page" value="schedule">
                            <div>
                                <label class="block font-bold mb-1">Schedule Name <span class="text-rose-600">*</span></label>
                                <input type="text" name="name" required value="Daily Full ERP Backup" class="bk-input">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block font-bold mb-1">Backup Type</label>
                                    <select name="backup_type" class="bk-select">
                                        <option value="full">Full Database Backup</option>
                                        <option value="module">Selected Modules Backup</option>
                                        <option value="db_files">Database + Uploaded Files</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold mb-1">Frequency</label>
                                    <select name="frequency" class="bk-select">
                                        <option value="daily">Daily</option>
                                        <option value="weekly">Weekly</option>
                                        <option value="monthly">Monthly</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold mb-1">Run Time</label>
                                    <input type="text" name="run_time" value="23:00" class="bk-input">
                                </div>
                                <div>
                                    <label class="block font-bold mb-1">Retention Period (Days)</label>
                                    <input type="number" name="retention_days" value="30" min="1" class="bk-input">
                                </div>
                            </div>
                            <div>
                                <label class="block font-bold mb-1">Backup Location</label>
                                <input type="text" name="storage_location" value="Local Storage + Safe Cloud Vault" class="bk-input">
                            </div>
                            <div class="grid grid-cols-2 gap-2 font-semibold">
                                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="zip_compression" value="1" checked class="accent-[#0866D9]"> ZIP Compression</label>
                                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="run_in_background" value="1" checked class="accent-[#0866D9]"> Run In Background</label>
                                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="notify_success" value="1" checked class="accent-[#0866D9]"> Send Success Alert</label>
                                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="notify_failure" value="1" checked class="accent-[#0866D9]"> Send Failure Alert</label>
                            </div>
                            <button type="submit" class="px-5 py-2 rounded-lg bg-[#16A34A] hover:bg-emerald-700 border-0 text-white font-extrabold cursor-pointer">
                                <i class="fa-solid fa-floppy-disk mr-1"></i> Save Schedule
                            </button>
                        </form>
                    </div>

                    <div class="bk-card">
                        <div class="bk-sec-bar">
                            <div class="flex items-stretch">
                                <div class="bk-curved-tab"><i class="fa-solid fa-list-check"></i><span>Scheduled Backup List</span></div>
                                <svg width="24" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>

                        <div class="p-4">
                            <div class="bk-table-wrap">
                                <table class="bk-table">
                                    <thead>
                                        <tr>
                                            <th>Sr. No.</th>
                                            <th>Schedule Name</th>
                                            <th>Freq.</th>
                                            <th>Time</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($schedules as $idx => $sc)
                                            <tr>
                                                <td>{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                                <td class="text-left font-bold">{{ $sc->name }}</td>
                                                <td>{{ ucfirst($sc->frequency) }}</td>
                                                <td>{{ $sc->run_time }}</td>
                                                <td>
                                                    <span class="px-2 py-0.5 rounded-full text-[10.5px] font-bold {{ $sc->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                                        {{ $sc->is_active ? 'Active' : 'Paused' }}
                                                    </span>
                                                </td>
                                                <td class="whitespace-nowrap">
                                                    <div class="inline-flex gap-1.5">
                                                        <form method="POST" action="{{ route('system.backup.schedule.toggle', $sc) }}" class="inline m-0">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="bk-act-btn bg-[#0866D9]" title="Pause/Resume"><i class="fa-solid {{ $sc->is_active ? 'fa-pause' : 'fa-play' }}"></i></button>
                                                        </form>
                                                        <form method="POST" action="{{ route('system.backup.schedule.destroy', $sc) }}" data-confirm-delete="Are you sure you want to delete this backup schedule?" class="inline m-0">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="bk-act-btn bg-[#DC2626]" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="6" class="p-6 text-slate-400">No backup schedules configured yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- =================================================================
                 PAGE 06: BACKUP HISTORY & ACTIVITY LOG
                 ================================================================= -->
            @if($page === 'history')
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                    <div class="bk-launch-card"><span class="bk-launch-ico" style="background:#0866D9;"><i class="fa-solid fa-database"></i></span><div><div class="text-[11px] font-bold text-slate-500">Total Backups</div><div class="text-lg font-extrabold">{{ str_pad((string) $summary['total_backups'], 2, '0', STR_PAD_LEFT) }}</div></div></div>
                    <div class="bk-launch-card"><span class="bk-launch-ico" style="background:#16A34A;"><i class="fa-solid fa-circle-check"></i></span><div><div class="text-[11px] font-bold text-slate-500">Successful</div><div class="text-lg font-extrabold text-emerald-700">{{ str_pad((string) $summary['success_count'], 2, '0', STR_PAD_LEFT) }}</div></div></div>
                    <div class="bk-launch-card"><span class="bk-launch-ico" style="background:#DC2626;"><i class="fa-solid fa-circle-xmark"></i></span><div><div class="text-[11px] font-bold text-slate-500">Failed</div><div class="text-lg font-extrabold text-red-600">{{ str_pad((string) $summary['failed_count'], 2, '0', STR_PAD_LEFT) }}</div></div></div>
                    <div class="bk-launch-card"><span class="bk-launch-ico" style="background:#7C3AED;"><i class="fa-solid fa-hard-drive"></i></span><div><div class="text-[11px] font-bold text-slate-500">Total Storage</div><div class="text-sm font-extrabold">{{ $summary['total_storage'] }}</div></div></div>
                    <div class="bk-launch-card"><span class="bk-launch-ico" style="background:#0284C7;"><i class="fa-solid fa-calendar-days"></i></span><div class="min-w-0"><div class="text-[11px] font-bold text-slate-500">Latest Backup</div><div class="text-xs font-extrabold truncate">{{ $summary['last_backup'] }}</div></div></div>
                </div>

                <!-- Filters Bar -->
                <div class="bk-card">
                    <form method="GET" action="{{ route('system.backup.index') }}" class="p-3.5 grid grid-cols-1 sm:grid-cols-6 gap-2.5 items-end text-xs">
                        <input type="hidden" name="page" value="history">
                        <div>
                            <label class="block font-bold mb-1">From Date</label>
                            <input type="date" name="date_from" value="{{ $dateFrom }}" class="bk-input h-8">
                        </div>
                        <div>
                            <label class="block font-bold mb-1">To Date</label>
                            <input type="date" name="date_to" value="{{ $dateTo }}" class="bk-input h-8">
                        </div>
                        <div>
                            <label class="block font-bold mb-1">Backup Type</label>
                            <select name="backup_type" class="bk-select h-8">
                                <option value="">All Types</option>
                                <option value="full" {{ $filterType === 'full' ? 'selected' : '' }}>Full Database</option>
                                <option value="module" {{ $filterType === 'module' ? 'selected' : '' }}>Selected Modules</option>
                                <option value="safety_snapshot" {{ $filterType === 'safety_snapshot' ? 'selected' : '' }}>Safety Snapshot</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold mb-1">Status</label>
                            <select name="status" class="bk-select h-8">
                                <option value="">All Status</option>
                                <option value="Success" {{ $filterStatus === 'Success' ? 'selected' : '' }}>Success</option>
                                <option value="Failed" {{ $filterStatus === 'Failed' ? 'selected' : '' }}>Failed</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold mb-1">Search</label>
                            <input type="text" name="search" value="{{ $search }}" placeholder="Backup file name..." class="bk-input h-8">
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="px-3.5 py-2 rounded-lg bg-[#0866D9] text-white font-bold border-0 cursor-pointer flex-1">Search</button>
                            <a href="{{ route('system.backup.index', ['page' => 'history']) }}" class="px-3 py-2 rounded-lg bg-slate-100 border border-slate-300 text-slate-700 font-bold no-underline">Reset</a>
                        </div>
                    </form>
                </div>

                <!-- History Table -->
                @php
                    $histBackupIds = $backups->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
                @endphp
                <div class="bk-card">
                    <div class="bk-sec-bar">
                        <div class="flex items-stretch">
                            <div class="bk-curved-tab"><i class="fa-solid fa-database"></i><span>Backup History</span></div>
                            <svg width="24" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                        <div class="px-3 flex items-center gap-2">
                            <form method="POST" action="{{ route('system.backup.bulk-destroy') }}" data-confirm-delete="Are you sure you want to delete the selected backup archive(s)?" x-show="selectedBackupIds.length > 0" style="display:none;" class="m-0">
                                @csrf
                                @method('DELETE')
                                <template x-for="bid in selectedBackupIds" :key="'hist-del-' + bid">
                                    <input type="hidden" name="backup_ids[]" :value="bid">
                                </template>
                                <button type="submit" class="px-3 py-1 rounded-md bg-[#DC2626] hover:bg-red-700 border-0 text-white text-xs font-bold cursor-pointer inline-flex items-center gap-1.5 shadow-sm">
                                    <i class="fa-solid fa-trash-can"></i>
                                    <span>Delete Selected (<span x-text="selectedBackupIds.length"></span>)</span>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="bk-table-wrap">
                            <table class="bk-table">
                                <thead>
                                    <tr>
                                        <th style="width:40px;">
                                            <input type="checkbox" :checked="isAllBackupsSelected({{ Js::from($histBackupIds) }})" @change="toggleAllBackups({{ Js::from($histBackupIds) }}, $event.target.checked)" class="bk-chk" title="Select All">
                                        </th>
                                        <th>Sr. No.</th>
                                        <th>Backup File Name</th>
                                        <th>Backup Type</th>
                                        <th>Date &amp; Time</th>
                                        <th>Size</th>
                                        <th>Records</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($backups as $idx => $b)
                                        <tr>
                                            <td>
                                                <input type="checkbox" value="{{ $b->id }}" x-model.number="selectedBackupIds" class="bk-chk" aria-label="Select backup {{ $b->name }}">
                                            </td>
                                            <td>{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                            <td class="text-left font-bold text-[#0B2863]">{{ $b->name }}</td>
                                            <td>{{ ucwords(str_replace('_', ' ', $b->backup_type)) }}</td>
                                            <td>{{ $b->created_at?->timezone('Asia/Karachi')->format('d-M-Y h:i A') }}</td>
                                            <td>{{ $b->humanSize() }}</td>
                                            <td>{{ number_format($b->record_count) }}</td>
                                            <td>
                                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $b->status === 'Success' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-700' }}">
                                                    {{ $b->status }}
                                                </span>
                                            </td>
                                            <td class="whitespace-nowrap">
                                                <div class="inline-flex gap-1.5">
                                                    <button type="button" @click="openInspect({{ $b->id }})" class="bk-act-btn bg-[#0866D9]" title="Inspect"><i class="fa-solid fa-eye"></i></button>
                                                    @if($b->status !== 'Failed' && $b->file_path && file_exists($b->file_path) && (int) $b->file_size > 0)
                                                        <a href="{{ route('system.backup.download', $b) }}" class="bk-act-btn bg-[#16A34A]" title="Download"><i class="fa-solid fa-download"></i></a>
                                                    @endif
                                                    <form method="POST" action="{{ route('system.backup.destroy', $b) }}" data-confirm-delete="Are you sure you want to delete this backup archive?" class="inline m-0">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="bk-act-btn bg-[#DC2626]" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="9" class="p-6 text-slate-400">No Matching Backup Records Found.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Activity Log + Storage Donut Overview -->
                <div class="bk-grid-equal">
                    <div class="bk-card">
                        <div class="bk-sec-bar">
                            <div class="flex items-stretch">
                                <div class="bk-curved-tab"><i class="fa-solid fa-clipboard-list"></i><span>Activity Log (Backup &amp; Restore)</span></div>
                                <svg width="24" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>
                        <div class="p-4">
                            <div class="bk-table-wrap">
                                <table class="bk-table">
                                    <thead>
                                        <tr>
                                            <th>Sr. No.</th>
                                            <th>Date &amp; Time</th>
                                            <th>Activity</th>
                                            <th>User</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($backupLogs as $idx => $lg)
                                            <tr>
                                                <td>{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                                <td class="whitespace-nowrap">{{ $lg->created_at?->timezone('Asia/Karachi')->format('d-M-Y h:i A') }}</td>
                                                <td class="text-left">{{ $lg->description }}</td>
                                                <td>{{ $lg->user?->name ?? 'System' }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="4" class="p-5 text-slate-400">No backup/restore activity recorded yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="bk-card">
                        <div class="bk-sec-bar">
                            <div class="flex items-stretch">
                                <div class="bk-curved-tab"><i class="fa-solid fa-chart-pie"></i><span>Backup Storage Overview</span></div>
                                <svg width="24" height="42" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>
                        <div class="p-5 flex flex-wrap items-center justify-around gap-4">
                            <div class="relative w-36 h-36 flex items-center justify-center">
                                <svg width="136" height="136" viewBox="0 0 120 120" style="transform:rotate(-90deg);">
                                    <circle cx="60" cy="60" r="48" fill="none" stroke="#E2EEF9" stroke-width="16"/>
                                    <circle cx="60" cy="60" r="48" fill="none" stroke="#0866D9" stroke-width="16" stroke-dasharray="{{ number_format(($totalPctDb / 100) * $ringC, 2, '.', '') }} {{ number_format($ringC, 2, '.', '') }}"/>
                                    <circle cx="60" cy="60" r="48" fill="none" stroke="#16A34A" stroke-width="16" stroke-dasharray="{{ number_format(($totalPctMod / 100) * $ringC, 2, '.', '') }} {{ number_format($ringC, 2, '.', '') }}" stroke-dashoffset="-{{ number_format(($totalPctDb / 100) * $ringC, 2, '.', '') }}"/>
                                </svg>
                                <div class="absolute text-center">
                                    <div class="text-sm font-extrabold text-[#0B2863]">{{ $summary['total_storage'] }}</div>
                                    <div class="text-[10.5px] font-bold text-slate-500">Used</div>
                                </div>
                            </div>

                            <div class="space-y-2 text-xs font-bold">
                                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded bg-[#0866D9]"></span><span>Full Database Backups ({{ $totalPctDb }}%)</span></div>
                                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded bg-[#16A34A]"></span><span>Module Backups ({{ $totalPctMod }}%)</span></div>
                                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded bg-[#0EA5E9]"></span><span>Other / Safety Snapshots ({{ $totalPctOther }}%)</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Backup Archive Details Modal -->
        <div x-show="inspectOpen" style="display:none;" class="fixed inset-0 z-95 bg-slate-900/60 backdrop-blur-[2px] flex items-center justify-center p-4" @keydown.escape.window="inspectOpen = false">
            <div class="bg-white border-2 border-[#1565C0] rounded-2xl w-full max-w-xl overflow-hidden shadow-2xl" @click.outside="inspectOpen = false">
                <div class="px-5 py-3 bg-[#0866D9] text-white font-extrabold flex items-center justify-between">
                    <span><i class="fa-solid fa-file-zipper mr-2"></i> Backup Snapshot Details</span>
                    <button type="button" @click="inspectOpen = false" class="bg-transparent border-0 text-white text-xl cursor-pointer">&times;</button>
                </div>
                <div class="p-5 text-xs space-y-3 max-h-[75vh] overflow-y-auto">
                    <template x-if="loadingInspect">
                        <div class="p-6 text-center font-bold text-slate-500">Loading Archive Manifest...</div>
                    </template>
                    <template x-if="!loadingInspect && inspectData">
                        <div class="space-y-3">
                            <div class="grid grid-cols-2 gap-2 p-3 rounded-xl bg-[#F5F8FE] border border-[#C9E1FF]">
                                <div><span class="text-slate-500 block">Archive Name</span><strong x-text="inspectData.name"></strong></div>
                                <div><span class="text-slate-500 block">Created At</span><strong x-text="inspectData.created_at"></strong></div>
                                <div><span class="text-slate-500 block">Size &amp; Format</span><strong x-text="inspectData.size + ' (' + inspectData.format + ')'"></strong></div>
                                <div><span class="text-slate-500 block">Contents</span><strong x-text="inspectData.table_count + ' Tables / ' + inspectData.record_count + ' Rows'"></strong></div>
                            </div>
                            <div x-show="inspectData.entries && inspectData.entries.length">
                                <div class="font-bold text-[#0B2863] mb-1">Archive Entries (<span x-text="inspectData.total_files || inspectData.entries.length"></span> files):</div>
                                <div class="max-h-56 overflow-y-auto p-2.5 rounded-lg bg-slate-900 text-sky-200 font-mono text-[11px] space-y-0.5">
                                    <template x-for="e in inspectData.entries" :key="e">
                                        <div x-text="e"></div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
