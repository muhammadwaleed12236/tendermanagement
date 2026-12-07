<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <a href="{{ route('bills.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">&larr; Back to Bills</a>
                    <span class="text-slate-300">/</span>
                    <span class="text-xs font-bold text-slate-500">Al-Mehran Gasoline POL Engine</span>
                </div>
                <h2 class="font-extrabold text-2xl text-slate-900 leading-tight">
                    Al-Mahran Daily Fuel Rates &amp; Excel Importer
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Manage Premier &amp; Diesel daily rates, frozen weekends/holidays, and bulk Excel/CSV schedule uploads.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('fuel-rates.sample') }}" class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-bold rounded-xl shadow-2xs transition">
                    Download Sample CSV
                </a>
                <a href="{{ route('bills.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                    + Create POL Bill
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Summary Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="text-[11px] font-bold uppercase text-slate-500">Total Stored Rates</div>
                    <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($totalDays ?? 0) }}</div>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="text-[11px] font-bold uppercase text-slate-500">Frozen Holiday Entries</div>
                    <div class="text-2xl font-black text-amber-600 mt-1">{{ number_format($holidayCount ?? 0) }}</div>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="text-[11px] font-bold uppercase text-slate-500">Latest Premier Rate</div>
                    <div class="text-2xl font-black text-indigo-700 mt-1 font-mono">
                        {{ $latestRate && $latestRate->premier_rate !== null ? 'Rs. ' . number_format((float)$latestRate->premier_rate, 2) : '—' }}
                    </div>
                    <div class="text-[10px] text-slate-400 mt-0.5">{{ $latestRate?->rate_date?->format('d-m-Y') }}</div>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="text-[11px] font-bold uppercase text-slate-500">Latest Diesel Rate</div>
                    <div class="text-2xl font-black text-emerald-700 mt-1 font-mono">
                        {{ $latestRate && $latestRate->diesel_rate !== null ? 'Rs. ' . number_format((float)$latestRate->diesel_rate, 2) : '—' }}
                    </div>
                    <div class="text-[10px] text-slate-400 mt-0.5">{{ $latestRate?->rate_date?->format('d-m-Y') }}</div>
                </div>
            </div>

            <!-- Import Preview Confirmation Panel (Shown after Excel/CSV Parse) -->
            @if(!empty($previewRows))
                <div class="bg-white rounded-2xl border-2 border-indigo-400 shadow-md p-5 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900">Import Preview: {{ $previewStats['file_name'] ?? 'Schedule' }}</h3>
                            <p class="text-xs text-slate-500">Review parsed dates and duplicate conflicts before saving to database.</p>
                        </div>
                        <div class="flex flex-wrap gap-2 text-xs font-bold">
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700">Total Parsed: {{ $previewStats['total_parsed'] ?? count($previewRows) }}</span>
                            <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800">New Dates: {{ $previewStats['new_count'] ?? 0 }}</span>
                            <span class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800">Duplicates in DB: {{ $previewStats['duplicate_db_count'] ?? 0 }}</span>
                            <span class="px-2.5 py-1 rounded-lg bg-rose-100 text-rose-800">Warnings: {{ $previewStats['error_count'] ?? 0 }}</span>
                        </div>
                    </div>

                    @if(!empty($previewErrors))
                        <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-800 space-y-1">
                            <div class="font-bold">Parsing Warnings / Skipped Invalid Lines:</div>
                            @foreach(array_slice($previewErrors, 0, 8) as $err)
                                <div>&bull; {{ $err }}</div>
                            @endforeach
                        </div>
                    @endif

                    <div class="overflow-x-auto max-h-72 border border-slate-200 rounded-xl">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead class="bg-slate-50 sticky top-0 border-b border-slate-200 text-slate-700 font-bold uppercase">
                                <tr>
                                    <th class="p-2.5">Date</th>
                                    <th class="p-2.5">Day</th>
                                    <th class="p-2.5 text-right">Premier (Rs.)</th>
                                    <th class="p-2.5 text-right">Diesel (Rs.)</th>
                                    <th class="p-2.5">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach(array_slice($previewRows, 0, 120) as $pr)
                                    @php $carbonPr = \Carbon\Carbon::parse($pr['rate_date']); @endphp
                                    <tr class="hover:bg-slate-50">
                                        <td class="p-2.5 font-mono font-bold">{{ $carbonPr->format('d-m-Y') }}</td>
                                        <td class="p-2.5 text-slate-600">{{ $carbonPr->format('l') }}</td>
                                        <td class="p-2.5 text-right font-mono">{{ $pr['premier_rate'] !== null ? number_format($pr['premier_rate'], 2) : '—' }}</td>
                                        <td class="p-2.5 text-right font-mono">{{ $pr['diesel_rate'] !== null ? number_format($pr['diesel_rate'], 2) : '—' }}</td>
                                        <td class="p-2.5">
                                            @if(!empty($pr['is_holiday']) || $carbonPr->isWeekend())
                                                <span class="px-2 py-0.5 rounded bg-rose-100 text-rose-700 font-bold">Weekend/Holiday</span>
                                            @elseif(($pr['status'] ?? '') === 'duplicate_db')
                                                <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-bold">Duplicate (Existing in DB)</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 font-bold">New Rate</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2">
                        <form method="POST" action="{{ route('fuel-rates.import.confirm') }}" class="flex flex-wrap items-center gap-3">
                            @csrf
                            <label class="text-xs font-bold text-slate-700">If Date Already Exists:</label>
                            <select name="update_existing" class="text-xs font-semibold rounded-lg border-slate-300 py-1.5">
                                <option value="0" selected>Skip existing (Preserve Historical Rates)</option>
                                <option value="1">Overwrite existing dates</option>
                            </select>
                            <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                                Confirm &amp; Import Rates
                            </button>
                        </form>
                        <form method="POST" action="{{ route('fuel-rates.import.cancel') }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-white hover:bg-slate-100 text-slate-600 border border-slate-300 text-xs font-bold rounded-xl transition">
                                Cancel Preview
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <!-- Grid: Excel Importer & Single Rate Entry -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Excel / CSV Importer -->
                <form method="POST" action="{{ route('fuel-rates.import.parse') }}" enctype="multipart/form-data" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-4">
                    @csrf
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider">Bulk Excel / CSV Rate Importer</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Supports both flat tables (Date, Premier, Diesel) and the 12-month matrix Excel layout (XLSX / CSV).</p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Excel / CSV File <span class="text-rose-500">*</span></label>
                            <input type="file" name="rate_file" accept=".xlsx,.csv,.txt" required class="w-full text-xs border border-slate-300 rounded-xl p-1.5 bg-slate-50">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Matrix Year</label>
                            <input type="number" name="matrix_year" value="{{ $year ?: 2026 }}" min="2020" max="2040" class="w-full text-xs font-bold rounded-xl border-slate-300 py-2">
                        </div>
                    </div>
                    <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-black text-white text-xs font-bold rounded-xl shadow-xs transition">
                        Upload &amp; Preview Schedule
                    </button>
                </form>

                <!-- Add / Update Single Date Rate -->
                <form method="POST" action="{{ route('fuel-rates.store') }}" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-4">
                    @csrf
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider">Add / Update Date Rate</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Enter or override Premier &amp; Diesel rate for a specific date or mark it as a frozen holiday.</p>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 items-end">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Date</label>
                            <input type="date" name="rate_date" required value="{{ old('rate_date', now()->format('Y-m-d')) }}" class="w-full text-xs font-bold rounded-xl border-slate-300 py-2">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Premier Rate</label>
                            <input type="number" step="0.01" min="0" name="premier_rate" placeholder="253.17" class="w-full text-xs font-mono font-bold rounded-xl border-slate-300 py-2">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Diesel Rate</label>
                            <input type="number" step="0.01" min="0" name="diesel_rate" placeholder="257.08" class="w-full text-xs font-mono font-bold rounded-xl border-slate-300 py-2">
                        </div>
                        <div>
                            <label class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-700 py-2 cursor-pointer">
                                <input type="checkbox" name="is_holiday" value="1" class="rounded text-rose-600">
                                <span>Holiday</span>
                            </label>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="text" name="remarks" placeholder="Optional remarks (e.g. Working day / Gazetted Holiday)" class="flex-1 text-xs rounded-xl border-slate-300 py-2">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-xs transition shrink-0">
                            Save Rate
                        </button>
                    </div>
                </form>
            </div>

            <!-- Stored Rates Table -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3 bg-slate-50/70">
                    <div class="text-sm font-extrabold text-slate-900">Stored Fuel Rate Schedule</div>
                    <form method="GET" action="{{ route('fuel-rates.index') }}" class="flex flex-wrap items-center gap-2">
                        <select name="year" class="text-xs font-bold rounded-lg border-slate-300 py-1.5">
                            @foreach([2025, 2026, 2027] as $yr)
                                <option value="{{ $yr }}" {{ (int)$year === $yr ? 'selected' : '' }}>{{ $yr }}</option>
                            @endforeach
                        </select>
                        <select name="month" class="text-xs font-bold rounded-lg border-slate-300 py-1.5">
                            <option value="">All Months</option>
                            @for($m = 1; $m <= 12; $m++)
                                @php $mPad = str_pad($m, 2, '0', STR_PAD_LEFT); @endphp
                                <option value="{{ $mPad }}" {{ $month === $mPad ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($m)->format('F') }}</option>
                            @endfor
                        </select>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search date / remarks" class="text-xs rounded-lg border-slate-300 py-1.5">
                        <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white text-xs font-bold rounded-lg">Filter</button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase font-bold">
                            <tr>
                                <th class="p-3">Date</th>
                                <th class="p-3">Day</th>
                                <th class="p-3 text-right">Premier Rate / Ltr</th>
                                <th class="p-3 text-right">Diesel Rate / Ltr</th>
                                <th class="p-3">Status</th>
                                <th class="p-3">Remarks</th>
                                <th class="p-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($rates as $rate)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="p-3 font-mono font-bold text-slate-900">{{ $rate->rate_date->format('d-m-Y') }}</td>
                                    <td class="p-3 text-slate-600">{{ $rate->rate_date->format('l') }}</td>
                                    <td class="p-3 text-right font-mono font-bold text-indigo-700">
                                        {{ $rate->premier_rate !== null ? number_format((float)$rate->premier_rate, 2) . '/-' : '—' }}
                                    </td>
                                    <td class="p-3 text-right font-mono font-bold text-emerald-700">
                                        {{ $rate->diesel_rate !== null ? number_format((float)$rate->diesel_rate, 2) . '/-' : '—' }}
                                    </td>
                                    <td class="p-3">
                                        @if($rate->is_holiday || $rate->rate_date->isWeekend() || ($rate->premier_rate === null && $rate->diesel_rate === null))
                                            <span class="px-2 py-0.5 rounded bg-rose-100 text-rose-700 font-bold text-[10px]">Frozen</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 font-bold text-[10px]">Active</span>
                                        @endif
                                    </td>
                                    <td class="p-3 text-slate-500">{{ $rate->remarks ?: '—' }}</td>
                                    <td class="p-3 text-right">
                                        <form method="POST" action="{{ route('fuel-rates.destroy', $rate) }}" onsubmit="return confirm('Delete this rate entry?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-800 font-bold">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-8 text-center text-slate-400">No fuel rate rows found for this filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t border-slate-100">
                    {{ $rates->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
