@props(['title' => 'Cheque Management Dashboard', 'periodLabel' => null])

<x-app-layout>
    <style>
        .chq-page-wrap {
            background: #f3f6fb;
            min-height: calc(100vh - 64px);
            padding: 18px 20px 36px;
        }
        .chq-topbar {
            background: linear-gradient(135deg, #0f294a 0%, #1b3b66 100%);
            color: #ffffff;
            border-radius: 12px;
            padding: 14px 20px;
            box-shadow: 0 6px 18px rgba(15, 41, 74, 0.14);
        }
        .chq-nav-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 11px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.88);
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            transition: all .15s ease;
            text-decoration: none;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .chq-nav-pill:hover {
            background: rgba(255, 255, 255, 0.18);
            color: #ffffff;
        }
        .chq-nav-pill.active {
            background: #ffffff;
            color: #0f294a;
            border-color: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }
        .chq-card {
            background: #ffffff;
            border: 1px solid #dbe4f0;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(15, 41, 74, 0.04);
        }
        .chq-kpi {
            border-radius: 11px;
            padding: 14px 16px;
            border: 1px solid #dbe4f0;
            background: #ffffff;
            transition: transform .15s ease;
        }
        .chq-kpi:hover { transform: translateY(-1px); }
        .chq-kpi-7 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
        @media (min-width: 768px) {
            .chq-kpi-7 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        }
        @media (min-width: 1280px) {
            .chq-kpi-7 { grid-template-columns: repeat(7, minmax(0, 1fr)); }
        }
        .chq-page-wrap select {
            appearance: auto;
            -webkit-appearance: auto;
            background-image: none !important;
            padding-right: 22px;
            white-space: nowrap;
        }
        .chq-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 800;
            color: #ffffff !important;
            text-decoration: none;
            border: none;
            cursor: pointer;
            white-space: nowrap;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.1);
            transition: filter .15s ease;
        }
        .chq-btn:hover { filter: brightness(0.92); }
        .chq-btn-green { background-color: #059669 !important; }
        .chq-btn-blue { background-color: #2563eb !important; }
        .chq-btn-purple { background-color: #7c3aed !important; }
        .chq-btn-orange { background-color: #ea580c !important; }
        .chq-btn-navy { background-color: #133158 !important; }
        .chq-btn-indigo { background-color: #4f46e5 !important; }
        .chq-btn-rose { background-color: #e11d48 !important; }
        .chq-btn-amber { background-color: #d97706 !important; }
        .chq-btn-slate { background-color: #1e293b !important; }
        .chq-btn-light {
            background-color: #e2e8f0 !important;
            color: #1e293b !important;
        }
        .chq-table-navy thead th {
            background: #133158;
            color: #ffffff;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.02em;
            padding: 10px 10px;
            border-right: 1px solid rgba(255,255,255,0.12);
            white-space: nowrap;
        }
        .chq-table-navy tbody td {
            padding: 8px 10px;
            font-size: 12.5px;
            border-bottom: 1px solid #e2e8f0;
            border-right: 1px solid #eef2f7;
            vertical-align: middle;
        }
        .chq-table-navy tfoot td {
            background: #eef4fc;
            font-weight: 800;
            padding: 10px;
            font-size: 12.5px;
            border-top: 2px solid #94a3b8;
        }
        .chq-net-cell {
            background: #fef9c3 !important;
            color: #713f12 !important;
            font-weight: 800;
        }
        @media print {
            .no-print, nav, header { display: none !important; }
            .chq-page-wrap { background: #ffffff !important; padding: 0 !important; }
            .chq-card { box-shadow: none !important; border-color: #cbd5e1 !important; }
            .chq-table-navy thead th {
                background: #133158 !important;
                color: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .chq-net-cell {
                background: #fef9c3 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>

    <div class="chq-page-wrap">
        <div class="max-w-[1480px] mx-auto space-y-5">
            <!-- Full-Width Cheque Header Bar (No Left Sidebar, No Al-Madina Hero Branding) -->
            <div class="chq-topbar no-print flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-white/15 border border-white/25 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div>
                        <h1 class="text-lg font-extrabold tracking-tight text-white leading-tight">{{ $title }}</h1>
                        <p class="text-[11px] text-sky-200 font-medium">Two-Sheet Excel Registry &bull; Department Copy (Sheet-1) &amp; Office Record (Sheet-2)</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('cheques.index') }}" class="chq-nav-pill {{ request()->routeIs('cheques.index') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('cheques.create') }}" class="chq-nav-pill {{ request()->routeIs('cheques.create') ? 'active' : '' }}">+ New Cheque Entry</a>
                    <a href="{{ route('cheques.edit') }}" class="chq-nav-pill {{ request()->routeIs('cheques.edit', 'cheques.batch.edit') ? 'active' : '' }}">Edit Entry</a>
                    <a href="{{ route('cheques.list') }}" class="chq-nav-pill {{ request()->routeIs('cheques.list') ? 'active' : '' }}">Cheque List</a>
                    <a href="{{ route('cheques.reports.details') }}" class="chq-nav-pill {{ request()->routeIs('cheques.reports.details') ? 'active' : '' }}">Details Report</a>
                    <a href="{{ route('cheques.reports.summary') }}" class="chq-nav-pill {{ request()->routeIs('cheques.reports.summary') ? 'active' : '' }}">Summary Report</a>

                    @if($periodLabel)
                        <span class="ml-1 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-400/20 border border-amber-300/40 text-amber-100 text-[11px] font-bold">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Period: {{ $periodLabel }}
                        </span>
                    @endif
                </div>
            </div>

            @if(session('success'))
                <div class="no-print px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-900 text-sm font-bold flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="no-print px-4 py-3 rounded-xl bg-rose-50 border border-rose-300 text-rose-900 text-sm font-semibold">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </div>
    </div>
</x-app-layout>
