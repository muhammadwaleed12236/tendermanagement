<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-black text-2xl text-stone-900 tracking-tight">
                    {{ __('EPADS 2.0 Management') }}
                </h2>
                <p class="text-xs text-stone-500 mt-0.5 font-medium">EPAD 2.0 E-Procurement</p>
            </div>
            <div class="flex items-center gap-2.5">
                <!-- + Create EPADS 2.0 Button -->
                <a href="{{ route('epads.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 text-white text-xs font-black rounded-xl shadow-xs transition hover:opacity-90" style="background-color: #1d4ed8 !important; color: #ffffff !important;">
                    <span>+ Create EPADS 2.0</span>
                </a>

                <!-- Export Button -->
                <a href="{{ route('epads.export', request()->all()) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-[#CBD5E1] text-xs font-bold rounded-xl shadow-2xs transition">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Export</span>
                </a>

                <!-- Filter Toggle Button -->
                <button type="button" @click="filterOpen = !filterOpen" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-[#CBD5E1] text-xs font-bold rounded-xl shadow-2xs transition">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    <span>Filter</span>
                </button>
            </div>
        </div>
    </x-slot>

    <!-- Custom CSS for 3D Cards & Theme matching exact client request -->
    <style>
        body, .min-h-screen, main {
            background-color: #E2E8F0 !important;
        }
        header.bg-\[\#fcfaf7\], header {
            background-color: #F8FAFC !important;
            border-bottom: 1px solid #CBD5E1 !important;
        }
        .filter-row-grid {
            display: grid;
            grid-template-columns: 2.2fr 1.3fr 1.5fr 1.5fr 1.5fr 1.3fr auto;
            gap: 0.65rem;
            align-items: end;
        }
        @media (max-width: 1024px) {
            .filter-row-grid {
                display: flex;
                flex-wrap: nowrap;
                overflow-x: auto;
                padding-bottom: 0.5rem;
            }
            .filter-row-grid > div {
                min-width: 140px;
                flex-shrink: 0;
            }
            .filter-row-grid > div:first-child {
                min-width: 200px;
            }
            .filter-row-grid > div:last-child {
                min-width: auto;
            }
        }
        .epad-card-wrap {
            position: relative;
            background: #ffffff;
            border-radius: 1.15rem;
            transition: all 0.22s cubic-bezier(0.34, 1.56, 0.64, 1);
            padding: 1.25rem 1.05rem;
            display: flex;
            flex-direction: column;
            text-align: center;
            justify-content: space-between;
            min-height: 135px;
            text-decoration: none;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }
        .epad-card-wrap:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 22px -4px rgba(15, 23, 42, 0.12);
        }
        .epad-card-label {
            font-size: 0.80rem !important;
            font-weight: 900 !important;
            letter-spacing: 0.05em !important;
            text-transform: uppercase !important;
            line-height: 1.25;
            display: block;
        }
        .epad-card-value {
            font-size: 1.35rem;
            font-weight: 900;
            line-height: 1.1;
        }
        .epad-card-sub {
            font-size: 0.68rem;
            font-weight: 500;
            color: #64748b;
            line-height: 1.2;
        }
        .candy-icon-box {
            width: 2.35rem;
            height: 2.35rem;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #ffffff;
        }

        /* 3D Borders & Shadow Themes matching Screenshot 03 */
        .card-theme-blue { border: 2px solid #2563eb; border-bottom: 4px solid #1d4ed8; }
        .card-theme-blue .epad-card-label { color: #1e40af; }
        .card-theme-blue .epad-card-value { color: #0f172a; }
        .candy-blue { background: #2563eb; border-top: 1.5px solid rgba(255,255,255,0.4); box-shadow: 0 4px 10px rgba(37, 99, 235, 0.35); }

        .card-theme-green { border: 2px solid #059669; border-bottom: 4px solid #047857; }
        .card-theme-green .epad-card-label { color: #065f46; }
        .card-theme-green .epad-card-value { color: #065f46; }
        .candy-green { background: #059669; border-top: 1.5px solid rgba(255,255,255,0.4); box-shadow: 0 4px 10px rgba(5, 150, 105, 0.35); }

        .card-theme-amber { border: 2px solid #d97706; border-bottom: 4px solid #b45309; }
        .card-theme-amber .epad-card-label { color: #92400e; }
        .card-theme-amber .epad-card-value { color: #92400e; }
        .candy-amber { background: #d97706; border-top: 1.5px solid rgba(255,255,255,0.4); box-shadow: 0 4px 10px rgba(217, 119, 6, 0.35); }

        .card-theme-rose { border: 2px solid #9f1239; border-bottom: 4px solid #881337; }
        .card-theme-rose .epad-card-label { color: #881337; }
        .card-theme-rose .epad-card-value { color: #881337; }
        .candy-rose { background: #9f1239; border-top: 1.5px solid rgba(255,255,255,0.4); box-shadow: 0 4px 10px rgba(159, 18, 57, 0.35); }

        .card-theme-teal { border: 2px solid #0284c7; border-bottom: 4px solid #0369a1; }
        .card-theme-teal .epad-card-label { color: #075985; }
        .card-theme-teal .epad-card-value { color: #0f172a; }
        .candy-teal { background: #0284c7; border-top: 1.5px solid rgba(255,255,255,0.4); box-shadow: 0 4px 10px rgba(2, 132, 199, 0.35); }

        .card-theme-indigo { border: 2px solid #1e40af; border-bottom: 4px solid #1e3a8a; }
        .card-theme-indigo .epad-card-label { color: #1e3a8a; }
        .card-theme-indigo .epad-card-value { color: #0f172a; }
        .candy-indigo { background: #1e40af; border-top: 1.5px solid rgba(255,255,255,0.4); box-shadow: 0 4px 10px rgba(30, 64, 175, 0.35); }

        .active-filter-ring {
            ring: 3px solid #1d4ed8;
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.35) !important;
        }
    </style>

    <div class="py-6 sm:py-8" x-data="{
        filterOpen: true,
        viewModalOpen: false,
        activeRecord: null,
        deleteModalOpen: false,
        deleteId: null,
        deleteRef: '',
        refModalOpen: false,
        refModalEpadId: null,
        refModalTitle: '',
        refModalValue: '',
        settingsModalOpen: false,
        openView(record) {
            this.activeRecord = record;
            this.viewModalOpen = true;
        },
        confirmDelete(id, ref) {
            this.deleteId = id;
            this.deleteRef = ref;
            this.deleteModalOpen = true;
        }
    }">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            <!-- Alerts -->
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-bold flex items-center justify-between shadow-2xs">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" @click="$el.parentElement.remove()" class="text-emerald-700 hover:text-emerald-950 font-black text-sm">✕</button>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs font-bold flex items-center justify-between shadow-2xs">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" @click="$el.parentElement.remove()" class="text-rose-700 hover:text-rose-950 font-black text-sm">✕</button>
                </div>
            @endif

            <!-- Sub-bar: Folder & Active Records matching Screenshot 03 -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 text-stone-800">
                    <svg class="w-5 h-5 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                    <span class="font-black text-sm sm:text-base tracking-tight text-stone-900">EPADS Petty Cash / RFQ / Awards & Reports</span>
                    <span class="px-2.5 py-0.5 rounded-lg text-xs font-black bg-blue-50 text-blue-800 border border-blue-200">
                        [{{ $stats['total_count'] }} Active {{ Str::plural('Record', $stats['total_count']) }}]
                    </span>
                </div>
            </div>

            <!-- 6 Stat Cards Matching Screenshot 03 Exactly -->
            @php
                $activeCard = request('card_filter');
            @endphp
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-3.5">
                <!-- Card 1: TOTAL EPAD RECORDS -->
                <a href="{{ route('epads.index', array_merge(request()->except(['card_filter', 'page']), ['card_filter' => 'total'])) }}" 
                   class="epad-card-wrap card-theme-blue group {{ $activeCard === 'total' ? 'active-filter-ring' : '' }}">
                    <span class="epad-card-label">TOTAL EPAD RECORDS</span>
                    <div class="flex items-center justify-between gap-2 my-3 px-1.5">
                        <div class="candy-icon-box candy-blue">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <span class="epad-card-value font-mono">{{ str_pad($stats['total_count'], 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full border-2 border-blue-200 bg-blue-50/80 flex items-center justify-center text-xs font-black text-blue-700 shrink-0">
                            100%
                        </div>
                    </div>
                    <span class="epad-card-sub truncate">All digital procurement entries</span>
                </a>

                <!-- Card 2: TOTAL ACCEPTED -->
                <a href="{{ route('epads.index', array_merge(request()->except(['card_filter', 'page']), ['card_filter' => 'accepted'])) }}" 
                   class="epad-card-wrap card-theme-green group {{ $activeCard === 'accepted' ? 'active-filter-ring' : '' }}">
                    <span class="epad-card-label">TOTAL ACCEPTED</span>
                    <div class="flex items-center justify-between gap-2 my-3 px-1.5">
                        <div class="candy-icon-box candy-green">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="epad-card-value font-mono text-emerald-700">{{ str_pad($stats['accepted_count'], 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full border-2 border-emerald-200 bg-emerald-50/80 flex items-center justify-center text-xs font-black text-emerald-700 shrink-0">
                            {{ $stats['accepted_pct'] }}%
                        </div>
                    </div>
                    <span class="epad-card-sub truncate">Awarded & accepted tenders</span>
                </a>

                <!-- Card 3: TOTAL UNDER EVALUATION -->
                <a href="{{ route('epads.index', array_merge(request()->except(['card_filter', 'page']), ['card_filter' => 'under_eval'])) }}" 
                   class="epad-card-wrap card-theme-amber group {{ $activeCard === 'under_eval' ? 'active-filter-ring' : '' }}">
                    <span class="epad-card-label">TOTAL UNDER EVALUATION</span>
                    <div class="flex items-center justify-between gap-2 my-3 px-1.5">
                        <div class="candy-icon-box candy-amber">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <span class="epad-card-value font-mono text-amber-700">{{ str_pad($stats['under_eval_count'], 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full border-2 border-amber-200 bg-amber-50/80 flex items-center justify-center text-xs font-black text-amber-700 shrink-0">
                            {{ $stats['under_eval_pct'] }}%
                        </div>
                    </div>
                    <span class="epad-card-sub truncate">Pending technical & financial review</span>
                </a>

                <!-- Card 4: TOTAL REJECTED -->
                <a href="{{ route('epads.index', array_merge(request()->except(['card_filter', 'page']), ['card_filter' => 'rejected'])) }}" 
                   class="epad-card-wrap card-theme-rose group {{ $activeCard === 'rejected' ? 'active-filter-ring' : '' }}">
                    <span class="epad-card-label">TOTAL REJECTED</span>
                    <div class="flex items-center justify-between gap-2 my-3 px-1.5">
                        <div class="candy-icon-box candy-rose">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </div>
                        <span class="epad-card-value font-mono text-rose-800">{{ str_pad($stats['rejected_count'], 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full border-2 border-rose-200 bg-rose-50/80 flex items-center justify-center text-xs font-black text-rose-800 shrink-0">
                            {{ $stats['rejected_pct'] }}%
                        </div>
                    </div>
                    <span class="epad-card-sub truncate">Disqualified & rejected</span>
                </a>

                <!-- Card 5: TOTAL DOCUMENTS PENDING -->
                <a href="{{ route('epads.index', array_merge(request()->except(['card_filter', 'page']), ['card_filter' => 'pending_docs'])) }}" 
                   class="epad-card-wrap card-theme-teal group {{ $activeCard === 'pending_docs' ? 'active-filter-ring' : '' }}">
                    <span class="epad-card-label">TOTAL DOCUMENTS PENDING</span>
                    <div class="flex items-center justify-between gap-2 my-3 px-1.5">
                        <div class="candy-icon-box candy-teal">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <span class="epad-card-value font-mono text-slate-800">{{ str_pad($stats['pending_docs_count'], 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full border-2 border-sky-200 bg-sky-50/80 flex items-center justify-center text-xs font-black text-sky-700 shrink-0">
                            {{ $stats['pending_docs_pct'] }}%
                        </div>
                    </div>
                    <span class="epad-card-sub truncate">Pending required documents</span>
                </a>

                <!-- Card 6: TOTAL BID AMOUNT -->
                <a href="{{ route('epads.index', array_merge(request()->except(['card_filter', 'page']), ['card_filter' => 'bid_amount'])) }}" 
                   class="epad-card-wrap card-theme-indigo group {{ $activeCard === 'bid_amount' ? 'active-filter-ring' : '' }}">
                    <span class="epad-card-label">TOTAL BID AMOUNT</span>
                    <div class="flex items-center justify-between gap-1.5 my-3 px-1.5">
                        <div class="candy-icon-box candy-indigo">
                            <span class="font-black text-xs font-mono">PKR</span>
                        </div>
                        <div class="min-w-0 flex-1 text-center">
                            <span class="epad-card-value font-mono text-xs sm:text-sm font-black text-stone-900">{{ number_format($stats['total_bid_amount'], 0) }}</span>
                        </div>
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full border-2 border-indigo-200 bg-indigo-50/80 flex items-center justify-center text-xs font-black text-indigo-700 shrink-0">
                            100%
                        </div>
                    </div>
                    <span class="epad-card-sub truncate">Cumulative submitted bids</span>
                </a>
            </div>

            <!-- Complete Filter Bar Matching Reference (Single Row, No Settings Icon) -->
            <div x-show="filterOpen" x-transition class="bg-white p-3.5 sm:p-4 rounded-2xl border border-[#CBD5E1] shadow-2xs">
                <form method="GET" action="{{ route('epads.index') }}" class="filter-row-grid">
                    @if(request('card_filter'))
                        <input type="hidden" name="card_filter" value="{{ request('card_filter') }}">
                    @endif

                    <!-- 1. SEARCH KEYWORDS -->
                    <div>
                        <label class="block text-[10px] font-black text-slate-700 uppercase tracking-wider mb-1">SEARCH KEYWORDS</label>
                        <div class="relative flex items-center">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input type="text" 
                                   name="search" 
                                   value="{{ request('search') }}" 
                                   placeholder="Search by Items, Ref #..." 
                                   class="w-full text-xs font-semibold rounded-xl border-[#CBD5E1] bg-white focus:border-blue-500 focus:ring-blue-500 py-2 pl-9 pr-3 text-slate-800 placeholder-slate-400 h-[38px]">
                        </div>
                    </div>

                    <!-- 2. DATE WISE -->
                    <div>
                        <label class="block text-[10px] font-black text-slate-700 uppercase tracking-wider mb-1">DATE WISE</label>
                        <input type="date" 
                               name="date_from" 
                               value="{{ request('date_from') }}" 
                               class="w-full text-xs font-semibold rounded-xl border-[#CBD5E1] bg-white focus:border-blue-500 focus:ring-blue-500 py-2 text-slate-800 h-[38px]">
                    </div>

                    <!-- 3. VENDOR NAME -->
                    <div>
                        <label class="block text-[10px] font-black text-slate-700 uppercase tracking-wider mb-1">VENDOR NAME</label>
                        <select name="company_id" class="w-full text-xs font-semibold rounded-xl border-[#CBD5E1] bg-white focus:border-blue-500 focus:ring-blue-500 py-2 text-slate-800 h-[38px]">
                            <option value="">All Vendors</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}" {{ (request('company_id') == $company->id || request('vendor_id') == $company->id) ? 'selected' : '' }}>
                                    {{ $company->company_name ?: $company->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 4. DEPARTMENT NAME -->
                    <div>
                        <label class="block text-[10px] font-black text-slate-700 uppercase tracking-wider mb-1">DEPARTMENT NAME</label>
                        <select name="department_id" class="w-full text-xs font-semibold rounded-xl border-[#CBD5E1] bg-white focus:border-blue-500 focus:ring-blue-500 py-2 text-slate-800 h-[38px]">
                            <option value="">All Departments</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }} {{ $dept->code ? '(' . $dept->code . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 5. PROCUREMENT TYPE -->
                    <div>
                        <label class="block text-[10px] font-black text-slate-700 uppercase tracking-wider mb-1">PROCUREMENT TYPE</label>
                        <select name="procurement_type" class="w-full text-xs font-semibold rounded-xl border-[#CBD5E1] bg-white focus:border-blue-500 focus:ring-blue-500 py-2 text-slate-800 h-[38px]">
                            <option value="">All Types</option>
                            <option value="Open Competitive Bid." {{ request('procurement_type') === 'Open Competitive Bid.' ? 'selected' : '' }}>Open Competitive Bid.</option>
                            <option value="Petty Purchase" {{ request('procurement_type') === 'Petty Purchase' ? 'selected' : '' }}>Petty Purchase</option>
                            <option value="Request for Quotation" {{ request('procurement_type') === 'Request for Quotation' ? 'selected' : '' }}>Request for Quotation</option>
                        </select>
                    </div>

                    <!-- 6. STATUS -->
                    <div>
                        <label class="block text-[10px] font-black text-slate-700 uppercase tracking-wider mb-1">STATUS</label>
                        <select name="status" class="w-full text-xs font-semibold rounded-xl border-[#CBD5E1] bg-white focus:border-blue-500 focus:ring-blue-500 py-2 text-slate-800 h-[38px]">
                            <option value="">All Statuses</option>
                            <option value="Accepted / Awarded" {{ str_contains(request('status', ''), 'Accept') ? 'selected' : '' }}>Accepted / Awarded</option>
                            <option value="Under Evaluation / Pending" {{ (str_contains(request('status', ''), 'Evaluation') || str_contains(request('status', ''), 'Pending')) ? 'selected' : '' }}>Under Evaluation / Pending</option>
                            <option value="Rejected / Disqualified" {{ str_contains(request('status', ''), 'Reject') ? 'selected' : '' }}>Rejected / Disqualified</option>
                        </select>
                    </div>

                    <!-- 7. FILTER BUTTON -->
                    <div>
                        <button type="submit" 
                                class="w-full inline-flex items-center justify-center gap-2 px-6 h-[38px] text-white text-xs font-black rounded-xl transition shadow-xs whitespace-nowrap hover:opacity-90" 
                                style="background-color: #0f172a !important;color: #ffffff !important;padding: 9px 24px;">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                            <span>Filter</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- 11-Column Table Matching Screenshot 03 Exactly -->
            <div class="bg-white rounded-2xl border border-[#CBD5E1] shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-center border-collapse text-xs bg-white">
                        <thead>
                            <tr class="bg-[#0f172a] text-white font-extrabold uppercase tracking-wider text-[11px] border-b border-slate-800">
                                <th class="py-3.5 px-3 text-center w-12 border-r border-slate-700/80">#</th>
                                <th class="py-3.5 px-3 text-center min-w-[110px] border-r border-slate-700/80">REF #</th>
                                <th class="py-3.5 px-3.5 text-center min-w-[160px] border-r border-slate-700/80">VENDOR NAME</th>
                                <th class="py-3.5 px-3.5 text-center min-w-[170px] border-r border-slate-700/80">DEPARTMENT NAME</th>
                                <th class="py-3.5 px-3 text-center min-w-[140px] border-r border-slate-700/80">PROCUREMENT TYPE</th>
                                <th class="py-3.5 px-4 text-center min-w-[260px] border-r border-slate-700/80">ITEMS / WORK DESCRIPTION</th>
                                <th class="py-3.5 px-3.5 text-center min-w-[130px] border-r border-slate-700/80">CLOSING DATE & TIME</th>
                                <th class="py-3.5 px-3.5 text-center min-w-[120px] border-r border-slate-700/80">BID AMOUNT</th>
                                <th class="py-3.5 px-3 text-center min-w-[120px] border-r border-slate-700/80">STATUS</th>
                                <th class="py-3.5 px-3.5 text-center min-w-[160px] border-r border-slate-700/80">ATTACHMENT</th>
                                <th class="py-3.5 px-3 text-center min-w-[100px]">ACTION</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#CBD5E1] font-sans bg-white">
                            @forelse($epads as $index => $epad)
                                <tr class="bg-white hover:bg-slate-50 transition">
                                    <!-- 1. # -->
                                    <td class="py-3.5 px-3 text-center font-bold text-slate-500 font-mono border-r border-[#CBD5E1]">
                                        {{ str_pad($epads->firstItem() + $index, 2, '0', STR_PAD_LEFT) }}
                                    </td>

                                    <!-- 2. REF # -->
                                    <td class="py-3.5 px-3 text-center border-r border-[#CBD5E1]">
                                        @if(!empty($epad->reference_no))
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-mono font-bold bg-rose-100/90 text-rose-950 border border-rose-200">
                                                {{ $epad->reference_no }}
                                            </span>
                                        @else
                                            <button type="button" 
                                                    @click="refModalOpen = true; refModalEpadId = {{ $epad->id }}; refModalTitle = '{{ addslashes($epad->title) }}'; refModalValue = ''"
                                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold text-blue-600 bg-blue-50 border border-dashed border-blue-300 hover:bg-blue-100 transition"
                                                    title="Ref # is entered manually after bid submission. Click to enter.">
                                                <span>+ Add Ref #</span>
                                            </button>
                                        @endif
                                    </td>

                                    <!-- 3. VENDOR NAME -->
                                    <td class="py-3.5 px-3.5 text-center border-r border-[#CBD5E1]">
                                        <div class="font-extrabold text-slate-900 leading-tight text-center">
                                            {{ $epad->vendor_name }}
                                        </div>
                                    </td>

                                    <!-- 4. DEPARTMENT NAME (Plain text, tags removed) -->
                                    <td class="py-3.5 px-3.5 text-center border-r border-[#CBD5E1]">
                                        <div class="font-bold text-slate-800 leading-snug text-center">
                                            {{ $epad->department?->name ?: 'General Procurement' }}
                                        </div>
                                    </td>

                                    <!-- 5. PROCUREMENT TYPE -->
                                    <td class="py-3.5 px-3 text-center border-r border-[#CBD5E1]">
                                        @php
                                            $cat = $epad->category ?: 'Petty Purchase';
                                        @endphp
                                        @if($cat === 'Request for Quotation')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-indigo-50 text-indigo-800 border border-indigo-200 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                                Request for Quotation
                                            </span>
                                        @elseif($cat === 'Open Competitive Bid.')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-teal-50 text-teal-800 border border-teal-200 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                                                Open Competitive Bid.
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-100/80 text-amber-900 border border-amber-200 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                Petty Purchase
                                            </span>
                                        @endif
                                    </td>

                                    <!-- 6. ITEMS / WORK DESCRIPTION (Full text without ellipsis) -->
                                    <td class="py-3.5 px-4 text-center border-r border-[#CBD5E1]">
                                        <div class="font-extrabold text-slate-900 text-center whitespace-normal break-words leading-snug">
                                            {{ $epad->title }}
                                        </div>
                                        @if(!empty($epad->description) && $epad->description !== $epad->title)
                                            <div class="text-[11px] text-slate-500 mt-1 leading-normal text-center whitespace-normal break-words">
                                                {{ $epad->description }}
                                            </div>
                                        @endif
                                    </td>

                                    <!-- 7. CLOSING DATE & TIME (Closing time first, then date, then badge) -->
                                    <td class="py-3.5 px-3.5 text-center border-r border-[#CBD5E1]">
                                        @if($epad->closing_date)
                                            <div class="text-[10px] font-bold text-slate-500">
                                                Closing: {{ $epad->closing_date->format('h:i A') }}
                                            </div>
                                            <div class="font-extrabold text-slate-900 text-xs mt-0.5">
                                                {{ $epad->closing_date->format('d/m/Y') }}
                                            </div>
                                            @if(!$epad->closing_date->isFuture())
                                                <span class="text-[9px] font-bold text-slate-500 bg-slate-200 border border-slate-300 px-1.5 py-0.2 rounded mt-0.5 inline-block">
                                                    Expired
                                                </span>
                                            @else
                                                <span class="text-[9px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-1.5 py-0.2 rounded mt-0.5 inline-block">
                                                    Active
                                                </span>
                                            @endif
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>

                                    <!-- 8. BID AMOUNT (Centered) -->
                                    <td class="py-3.5 px-3.5 text-center border-r border-[#CBD5E1]">
                                        <div class="text-center">
                                            <div class="text-[10px] font-black text-slate-400 tracking-wider">PKR</div>
                                            <div class="font-black text-slate-900 text-sm font-mono leading-none">
                                                {{ number_format((float) $epad->budget, 0) }}
                                            </div>
                                        </div>
                                    </td>

                                    <!-- 9. STATUS -->
                                    <td class="py-3.5 px-3 text-center border-r border-[#CBD5E1]">
                                        @if($epad->isAccepted())
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-100/90 text-emerald-900 border border-emerald-300">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                                Accepted
                                            </span>
                                        @elseif($epad->isUnderEvaluation())
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-100/90 text-amber-900 border border-amber-300">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                                                Under Evaluation
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-rose-100/90 text-rose-900 border border-rose-300">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                                Rejected
                                            </span>
                                        @endif
                                    </td>

                                    <!-- 10. ATTACHMENT (Preview Modal Trigger) -->
                                    <td class="py-3.5 px-3.5 text-center border-r border-[#CBD5E1]">
                                        @if($epad->hasLoiAttachment())
                                            <a href="{{ asset('storage/' . $epad->letter_of_intent_file) }}" 
                                               target="_blank" 
                                               onclick="event.preventDefault(); openDocPreviewModal('{{ asset('storage/' . $epad->letter_of_intent_file) }}', '{{ addslashes($epad->reference_no ?: $epad->tender_no ?: 'EPADS Record') }} - Letter of Intent', '{{ route('epads.download-loi', $epad) }}', 'loi')"
                                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10.5px] font-bold bg-cyan-50 hover:bg-cyan-100 text-cyan-900 border border-cyan-200 transition shadow-2xs group cursor-pointer"
                                               title="Click to preview Letter of Intent (LOI)">
                                                <span>📄 LOI (Letter of Intent) ↗</span>
                                            </a>
                                        @else
                                            <span class="text-stone-400 text-xs font-semibold">-</span>
                                        @endif
                                    </td>

                                    <!-- 11. ACTION (View, Edit, Delete) -->
                                    <td class="py-3.5 px-3 text-center">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <!-- Action 1: View Details (Eye) -->
                                            <button type="button" 
                                                    @click="openView({{ json_encode([
                                                        'id' => $epad->id,
                                                        'ref' => $epad->reference_no ?: $epad->tender_no ?: 'N/A',
                                                        'vendor' => $epad->vendor_name,
                                                        'department' => $epad->department?->name ?: 'General Procurement',
                                                        'procurement_type' => $epad->category ?: 'Petty Purchase',
                                                        'title' => $epad->title,
                                                        'description' => $epad->description,
                                                        'closing_date' => $epad->closing_date ? $epad->closing_date->format('d/m/Y h:i A') : 'N/A',
                                                        'is_expired' => $epad->closing_date ? !$epad->closing_date->isFuture() : false,
                                                        'budget' => number_format((float) $epad->budget, 2),
                                                        'status' => $epad->status ?: 'Accepted / Awarded',
                                                        'has_loi' => $epad->hasLoiAttachment(),
                                                        'loi_url' => route('epads.download-loi', $epad),
                                                        'edit_url' => route('epads.edit', $epad),
                                                    ]) }})"
                                                    class="p-1.5 rounded-lg text-stone-500 hover:text-stone-900 hover:bg-stone-100 transition" 
                                                    title="View Details">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            </button>

                                            <!-- Action 2: Edit Record (Pencil) -->
                                            <a href="{{ route('epads.edit', $epad) }}" 
                                               class="p-1.5 rounded-lg text-stone-500 hover:text-blue-600 hover:bg-blue-50 transition" 
                                               title="Edit Record">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </a>

                                            <!-- Action 3: Delete Record (Trash) -->
                                            <button type="button" 
                                                    @click="confirmDelete({{ $epad->id }}, '{{ addslashes($epad->reference_no ?: $epad->title) }}')"
                                                    class="p-1.5 rounded-lg text-stone-500 hover:text-rose-600 hover:bg-rose-50 transition" 
                                                    title="Delete Record">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="p-12 text-center text-stone-500">
                                        <div class="max-w-sm mx-auto space-y-3">
                                            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto text-xl font-bold">📋</div>
                                            <div class="font-extrabold text-stone-900 text-sm">No EPADS 2.0 records found</div>
                                            <p class="text-xs text-stone-500">There are no digital e-procurement records matching the current filters.</p>
                                            <a href="{{ route('epads.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-xs font-black rounded-xl transition shadow-xs">
                                                + Create EPADS 2.0
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Table Pagination / Footer Matching Screenshot 03 -->
                <div class="p-4 bg-white border-t border-[#CBD5E1] flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500 font-semibold">
                    <div>
                        Showing {{ $epads->firstItem() ?? 0 }} to {{ $epads->lastItem() ?? 0 }} of {{ $epads->total() }} records
                    </div>
                    <div>
                        @if($epads->hasPages())
                            {{ $epads->links() }}
                        @else
                            <span>Page 1 of 1</span>
                        @endif
                    </div>
                </div>
            </div>

        </div>

        <!-- 1. View Details Modal -->
        <div x-show="viewModalOpen" 
             x-transition 
             class="fixed inset-0 z-50 bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-4" 
             style="display: none;">
            <div class="bg-white rounded-2xl shadow-2xl max-w-xl w-full overflow-hidden border border-stone-200" @click.away="viewModalOpen = false">
                <!-- Header -->
                <div class="px-6 py-4 bg-[#0f172a] text-white flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-orange-500 animate-pulse"></span>
                        <h3 class="text-sm font-extrabold tracking-tight">EPADS 2.0 Record Details</h3>
                    </div>
                    <button type="button" @click="viewModalOpen = false" class="text-stone-400 hover:text-white font-black text-sm">✕</button>
                </div>

                <!-- Body -->
                <template x-if="activeRecord">
                    <div class="p-6 space-y-4 text-xs">
                        <!-- Top Badges -->
                        <div class="flex items-center justify-between pb-3 border-b border-stone-100">
                            <div>
                                <span class="text-[10px] font-black text-stone-400 uppercase tracking-wider block">Reference / Bid ID</span>
                                <span class="font-mono text-sm font-black text-stone-900" x-text="activeRecord.ref"></span>
                            </div>
                            <div>
                                <span class="text-[10px] font-black text-stone-400 uppercase tracking-wider block text-right">Status</span>
                                <span class="px-2.5 py-1 rounded-full text-xs font-black inline-block mt-0.5"
                                      :class="activeRecord.status.includes('Accept') ? 'bg-emerald-100 text-emerald-800' : (activeRecord.status.includes('Reject') ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800')"
                                      x-text="activeRecord.status"></span>
                            </div>
                        </div>

                        <!-- 2-col metadata grid -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <span class="text-[10px] font-black text-stone-400 uppercase tracking-wider block">Vendor Name</span>
                                <p class="font-bold text-stone-800 text-xs mt-0.5" x-text="activeRecord.vendor"></p>
                            </div>
                            <div>
                                <span class="text-[10px] font-black text-stone-400 uppercase tracking-wider block">Department</span>
                                <p class="font-bold text-stone-800 text-xs mt-0.5" x-text="activeRecord.department"></p>
                            </div>
                            <div>
                                <span class="text-[10px] font-black text-stone-400 uppercase tracking-wider block">Procurement Type</span>
                                <p class="font-bold text-stone-800 text-xs mt-0.5" x-text="activeRecord.procurement_type"></p>
                            </div>
                            <div>
                                <span class="text-[10px] font-black text-stone-400 uppercase tracking-wider block">Bid Amount</span>
                                <p class="font-black text-stone-900 text-xs font-mono mt-0.5">
                                    <span class="text-[10px] text-stone-400 mr-0.5">PKR</span>
                                    <span x-text="activeRecord.budget"></span>
                                </p>
                            </div>
                            <div class="col-span-2">
                                <span class="text-[10px] font-black text-stone-400 uppercase tracking-wider block">Closing Date & Time</span>
                                <p class="font-bold text-stone-800 text-xs mt-0.5 flex items-center gap-1.5">
                                    <span x-text="activeRecord.closing_date"></span>
                                    <template x-if="activeRecord.is_expired">
                                        <span class="text-[9px] font-bold text-stone-500 bg-stone-100 px-1.5 py-0.2 rounded">Expired</span>
                                    </template>
                                </p>
                            </div>
                        </div>

                        <!-- Items Description -->
                        <div class="p-3 bg-stone-50 rounded-xl border border-stone-200">
                            <span class="text-[10px] font-black text-stone-500 uppercase tracking-wider block mb-1">Items / Work Description</span>
                            <p class="font-bold text-stone-900 text-xs" x-text="activeRecord.title"></p>
                            <template x-if="activeRecord.description && activeRecord.description !== activeRecord.title">
                                <p class="text-[11px] text-stone-600 mt-1 leading-relaxed" x-text="activeRecord.description"></p>
                            </template>
                        </div>

                        <!-- LOI Attachment Preview / Link -->
                        <div class="p-3 bg-stone-50 rounded-xl border border-stone-200 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-black text-stone-500 uppercase tracking-wider block">Letter of Intent (LOI) Attachment</span>
                                <template x-if="activeRecord.has_loi">
                                    <span class="text-emerald-700 font-bold text-[11px] flex items-center gap-1 mt-0.5">
                                        <span>✓ Document Uploaded & Available</span>
                                    </span>
                                </template>
                                <template x-if="!activeRecord.has_loi">
                                    <span class="text-stone-400 font-medium text-[11px] mt-0.5 block">No LOI file attached</span>
                                </template>
                            </div>
                            <template x-if="activeRecord.has_loi">
                                <a :href="activeRecord.loi_url" target="_blank" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg transition text-xs flex items-center gap-1 shadow-xs">
                                    <span>Download LOI</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                            </template>
                        </div>

                        <!-- Footer Actions -->
                        <div class="pt-3 border-t border-stone-100 flex items-center justify-between">
                            <button type="button" @click="viewModalOpen = false" class="px-4 py-2 bg-white border border-stone-200 hover:bg-stone-50 text-stone-700 font-bold rounded-xl transition text-xs shadow-2xs">
                                Close
                            </button>
                            <a :href="activeRecord.edit_url" class="px-5 py-2 bg-blue-700 hover:bg-blue-800 text-white font-black rounded-xl transition text-xs shadow-xs">
                                Edit Record
                            </a>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- 2. Delete Confirmation Modal -->
        <div x-show="deleteModalOpen" 
             x-transition 
             class="fixed inset-0 z-50 bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-4" 
             style="display: none;">
            <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden border border-stone-200" @click.away="deleteModalOpen = false">
                <form :action="'/epads/' + deleteId" method="POST">
                    @csrf
                    @method('DELETE')
                    
                    <div class="p-6 space-y-4 text-center">
                        <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto text-xl font-bold">
                            ⚠️
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-stone-900 tracking-tight">Delete EPADS 2.0 Record?</h3>
                            <p class="text-xs text-stone-500 mt-1">
                                Are you sure you want to delete e-Pads record <span class="font-mono font-bold text-stone-800" x-text="deleteRef"></span>? This action cannot be undone.
                            </p>
                        </div>
                        <div class="pt-2 flex items-center justify-center gap-3">
                            <button type="button" @click="deleteModalOpen = false" class="px-4 py-2 bg-white border border-stone-200 hover:bg-stone-50 text-stone-700 font-bold rounded-xl transition text-xs shadow-2xs">
                                Cancel
                            </button>
                            <button type="submit" class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white font-black rounded-xl transition text-xs shadow-xs">
                                Yes, Delete Record
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- 3. Quick Update Ref # Modal -->
        <div x-show="refModalOpen" 
             x-transition 
             class="fixed inset-0 z-50 bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-4" 
             style="display: none;">
            <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden border border-stone-200" @click.away="refModalOpen = false">
                <form :action="'/epads/' + refModalEpadId + '/ref'" method="POST">
                    @csrf
                    @method('PATCH')
                    
                    <div class="p-4 bg-stone-900 text-white flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-7 h-7 rounded-lg bg-orange-600 flex items-center justify-center text-white text-xs font-black">#</span>
                            <div>
                                <h3 class="text-sm font-bold tracking-tight">Enter Ref # for Submitted Bid</h3>
                                <p class="text-[11px] text-stone-300 truncate max-w-xs" x-text="refModalTitle"></p>
                            </div>
                        </div>
                        <button type="button" @click="refModalOpen = false" class="text-stone-400 hover:text-white font-bold text-sm">✕</button>
                    </div>

                    <div class="p-5 space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">
                                e-Pads Reference Number <span class="text-rose-600">*</span>
                            </label>
                            <input type="text" 
                                   name="reference_no" 
                                   x-model="refModalValue" 
                                   required 
                                   placeholder="e.g. EP-2026-9842" 
                                   class="w-full text-xs font-mono font-bold rounded-xl border-stone-200 focus:border-orange-500 focus:ring-orange-500 p-2.5">
                            <p class="text-[10px] text-stone-400 mt-1">Official Reference Number generated by e-Pads portal</p>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-2">
                            <button type="button" @click="refModalOpen = false" class="px-4 py-2 text-xs font-bold text-stone-600 hover:bg-stone-100 rounded-xl transition">
                                Cancel
                            </button>
                            <button type="submit" class="px-5 py-2 bg-orange-600 hover:bg-orange-700 text-white text-xs font-black rounded-xl shadow-xs transition">
                                Save Reference #
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    <!-- DOCUMENT / ATTACHMENT PREVIEW MODAL -->
    <div id="docPreviewModal" onclick="if(event.target === this) closeDocPreviewModal()" class="fixed inset-0 z-50 hidden items-center justify-center p-3 sm:p-6" style="background-color: rgba(28, 25, 23, 0.72); backdrop-filter: blur(4px);">
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-stone-200 shadow-2xl w-full max-w-4xl max-h-[92vh] flex flex-col overflow-hidden animate-in fade-in zoom-in-95 duration-150" onclick="event.stopPropagation()">
            <!-- Modal Header -->
            <div class="px-5 py-3.5 bg-stone-100/90 border-b border-stone-200 flex items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div id="docPreviewIconWrap" class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 bg-emerald-100 text-emerald-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <h3 id="docPreviewTitle" class="text-sm font-black text-stone-900 truncate">Document Preview</h3>
                        <p id="docPreviewSub" class="text-[11px] text-stone-500 font-medium truncate">Letter of Intent (LOI) Attachment</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a id="docPreviewNewTabLink" href="#" target="_blank" class="px-3 py-1.5 text-xs font-bold text-stone-700 hover:text-stone-900 bg-white hover:bg-stone-50 border border-stone-200 rounded-xl transition inline-flex items-center gap-1.5 shadow-2xs">
                        <span>Open in New Tab</span>
                        <span class="text-[11px]">↗</span>
                    </a>
                    <a id="docPreviewDownloadLink" href="#" download class="px-3 py-1.5 text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-xl transition inline-flex items-center gap-1.5 shadow-2xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Download</span>
                    </a>
                    <button type="button" onclick="closeDocPreviewModal()" class="w-8 h-8 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-600 hover:text-stone-900 flex items-center justify-center font-bold text-lg leading-none transition ml-1" title="Close Preview">&times;</button>
                </div>
            </div>

            <!-- Modal Content Body -->
            <div id="docPreviewContent" class="p-4 sm:p-6 overflow-y-auto flex-1 flex items-center justify-center bg-[#FCFAF7] min-h-[400px]">
                <!-- iframe / img / fallback content is dynamically injected here -->
            </div>
        </div>
    </div>

    <script>
        function openDocPreviewModal(url, title, downloadUrl, docType) {
            document.getElementById('docPreviewTitle').textContent = title || 'Document Preview';
            document.getElementById('docPreviewNewTabLink').href = url || '#';
            document.getElementById('docPreviewDownloadLink').href = downloadUrl || url || '#';

            const sub = document.getElementById('docPreviewSub');
            const iconWrap = document.getElementById('docPreviewIconWrap');
            const content = document.getElementById('docPreviewContent');

            iconWrap.className = 'w-8 h-8 rounded-lg flex items-center justify-center shrink-0 bg-emerald-100 text-emerald-700';

            const cleanUrl = url.split('?')[0].toLowerCase();
            if (cleanUrl.endsWith('.pdf')) {
                sub.textContent = 'PDF Document Preview';
                content.innerHTML = `<iframe src="${url}" class="w-full h-full min-h-[550px] sm:min-h-[640px] rounded-xl border border-stone-200 bg-white shadow-inner" style="min-height: 68vh; height: 68vh;"></iframe>`;
            } else if (cleanUrl.match(/\.(jpg|jpeg|png|webp|gif|svg)$/)) {
                sub.textContent = 'Image Document Preview';
                content.innerHTML = `<img src="${url}" class="max-h-[68vh] max-w-full rounded-xl object-contain shadow-md mx-auto border border-stone-200">`;
            } else {
                sub.textContent = 'Uploaded Attachment File';
                content.innerHTML = `
                    <div class="text-center py-12 px-4 space-y-4 max-w-md mx-auto bg-white p-6 rounded-2xl border border-stone-200 shadow-xs">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-stone-100 text-stone-700 flex items-center justify-center">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-black text-stone-900 text-sm">${title}</h4>
                            <p class="text-xs text-stone-500 mt-1">This file format is best viewed by opening directly in a new tab or downloading.</p>
                        </div>
                        <div class="flex items-center justify-center gap-2 pt-2">
                            <a href="${url}" target="_blank" class="px-4 py-2 bg-stone-900 hover:bg-stone-800 text-white rounded-xl text-xs font-bold transition inline-flex items-center gap-1.5 shadow-xs">
                                Open File ↗
                            </a>
                            <a href="${downloadUrl || url}" download class="px-4 py-2 bg-stone-100 hover:bg-stone-200 text-stone-800 rounded-xl text-xs font-bold transition inline-flex items-center gap-1.5">
                                Download
                            </a>
                        </div>
                    </div>
                `;
            }

            const modal = document.getElementById('docPreviewModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeDocPreviewModal() {
            const modal = document.getElementById('docPreviewModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDocPreviewModal();
            }
        });
    </script>

    </div>
</x-app-layout>