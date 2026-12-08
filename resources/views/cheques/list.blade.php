@component('cheques._layout', ['title' => 'Cheque Entry – Cheque Records (List)'])
    <!-- 5 Pastel KPIs -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
        <div class="chq-kpi" style="background: linear-gradient(135deg, #eff6ff 0%, #ffffff 100%); border-color: #bfdbfe;">
            <div class="text-[11px] font-bold text-blue-700 uppercase">Total Batches</div>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($kpis['total_batches']) }}</div>
        </div>
        <div class="chq-kpi" style="background: linear-gradient(135deg, #eef2ff 0%, #ffffff 100%); border-color: #c7d2fe;">
            <div class="text-[11px] font-bold text-indigo-700 uppercase">Total Cheques</div>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($kpis['total_cheques']) }}</div>
        </div>
        <div class="chq-kpi" style="background: linear-gradient(135deg, #ecfdf5 0%, #ffffff 100%); border-color: #a7f3d0;">
            <div class="text-[11px] font-bold text-emerald-700 uppercase">Total Bill Amount</div>
            <div class="text-lg font-black text-slate-900 mt-1">Rs. {{ number_format($kpis['total_bill'], 0) }}</div>
        </div>
        <div class="chq-kpi" style="background: linear-gradient(135deg, #fff1f2 0%, #ffffff 100%); border-color: #fecdd3;">
            <div class="text-[11px] font-bold text-rose-700 uppercase">Total Deduction</div>
            <div class="text-lg font-black text-rose-700 mt-1">Rs. {{ number_format($kpis['total_deduction'], 0) }}</div>
        </div>
        <div class="chq-kpi" style="background: linear-gradient(135deg, #fefce8 0%, #ffffff 100%); border-color: #fde047;">
            <div class="text-[11px] font-bold text-amber-800 uppercase">Amount to be Paid Dept.</div>
            <div class="text-lg font-black text-amber-950 mt-1">Rs. {{ number_format($kpis['total_net_payable'], 0) }}</div>
        </div>
    </div>

    <!-- 5-Filter Bar (Exact Order: Batch No., Cost Centre, Department Name, From Date, To Date) -->
    <div class="chq-card p-4 no-print">
        <form method="GET" action="{{ route('cheques.list') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-7 gap-3 items-end">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Batch No.</label>
                <input type="text" name="batch_no" value="{{ request('batch_no') }}" list="list-batch-opts" placeholder="CHQ-2026-..." class="w-full rounded-lg border-slate-300 text-xs font-semibold">
                <datalist id="list-batch-opts">
                    @foreach($batchOptions as $bo)
                        <option value="{{ $bo }}">
                    @endforeach
                </datalist>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Cost Centre</label>
                <select name="cost_center" class="w-full rounded-lg border-slate-300 text-xs font-semibold">
                    <option value="">All Cost Centres</option>
                    @foreach($costCenters as $cc)
                        <option value="{{ $cc }}" {{ request('cost_center') === $cc ? 'selected' : '' }}>{{ $cc }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Department Name</label>
                <select name="department_id" class="w-full rounded-lg border-slate-300 text-xs font-semibold">
                    <option value="">All Departments</option>
                    @foreach($departments as $d)
                        <option value="{{ $d->id }}" {{ (string) request('department_id') === (string) $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">From Date</label>
                <input type="date" name="from_date" value="{{ request('from_date') }}" class="w-full rounded-lg border-slate-300 text-xs font-semibold">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">To Date</label>
                <input type="date" name="to_date" value="{{ request('to_date') }}" class="w-full rounded-lg border-slate-300 text-xs font-semibold">
            </div>
            <div class="lg:col-span-2 flex items-center gap-2">
                <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-extrabold">Search</button>
                <a href="{{ route('cheques.list') }}" class="px-4 py-2 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold">Reset</a>
                <a href="{{ route('cheques.create') }}" class="ml-auto px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold">+ New Batch</a>
            </div>
        </form>
    </div>

    <!-- Batches Records Table -->
    <div class="chq-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full chq-table-navy">
                <thead>
                    <tr>
                        <th class="text-left">Batch No.</th>
                        <th class="text-left">Cost Centre</th>
                        <th class="text-left">Department Name</th>
                        <th class="text-center">Entry Date</th>
                        <th class="text-center">Total Cheques</th>
                        <th class="text-right">Bill Amount</th>
                        <th class="text-right">Total Deduction</th>
                        <th class="text-right">Amount to be Paid</th>
                        <th class="text-center">Status</th>
                        <th class="text-center no-print">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $pageCheques = 0; $pageBill = 0; $pageDed = 0; $pageNet = 0;
                    @endphp
                    @forelse($batches as $b)
                        @php
                            $s = $b->sheetSummary('department_copy');
                            $pageCheques += $s['count'];
                            $pageBill += $s['billAmt'];
                            $pageDed += $s['deduction'];
                            $pageNet += $s['netPayable'];
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="font-extrabold text-blue-700">
                                <a href="{{ route('cheques.reports.details', ['batch_id' => $b->id]) }}" class="hover:underline">{{ $b->batch_no }}</a>
                            </td>
                            <td class="font-semibold text-slate-700">{{ $b->cost_center ?: '-' }}</td>
                            <td class="font-bold text-slate-900">{{ $b->department_name ?: ($b->department?->name ?? '-') }}</td>
                            <td class="text-center">{{ $b->entry_date?->format('d M Y') }}</td>
                            <td class="text-center font-bold">{{ $s['count'] }}</td>
                            <td class="text-right font-semibold">Rs. {{ number_format($s['billAmt'], 2) }}</td>
                            <td class="text-right text-rose-700 font-semibold">Rs. {{ number_format($s['deduction'], 2) }}</td>
                            <td class="text-right chq-net-cell">Rs. {{ number_format($s['netPayable'], 2) }}</td>
                            <td class="text-center">
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">&#10003; Saved</span>
                            </td>
                            <td class="text-center whitespace-nowrap no-print">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('cheques.batch.edit', $b) }}" class="px-2 py-1 rounded bg-blue-100 hover:bg-blue-200 text-blue-800 text-[11px] font-bold">Edit</a>
                                    <a href="{{ route('cheques.reports.details', ['batch_id' => $b->id]) }}" class="px-2 py-1 rounded bg-emerald-100 hover:bg-emerald-200 text-emerald-800 text-[11px] font-bold">View</a>
                                    <a href="{{ route('cheques.reports.details', ['batch_id' => $b->id, 'print' => 1]) }}" class="px-2 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-800 text-[11px] font-bold">Print</a>
                                    <form method="POST" action="{{ route('cheques.batch.destroy', $b) }}" onsubmit="return confirm('Delete Batch {{ $b->batch_no }} permanently?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2 py-1 rounded bg-rose-100 hover:bg-rose-200 text-rose-800 text-[11px] font-bold">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-8 text-center text-slate-400 font-semibold">No cheque batch records found matching the active filters.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-left">Grand Total (All Matched Records)</td>
                        <td class="text-center">{{ number_format($kpis['total_cheques']) }}</td>
                        <td class="text-right">Rs. {{ number_format($kpis['total_bill'], 2) }}</td>
                        <td class="text-right text-rose-700">Rs. {{ number_format($kpis['total_deduction'], 2) }}</td>
                        <td class="text-right chq-net-cell">Rs. {{ number_format($kpis['total_net_payable'], 2) }}</td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if($batches->hasPages())
            <div class="px-5 py-3 border-t border-slate-200 bg-slate-50 no-print">
                {{ $batches->links() }}
            </div>
        @endif
    </div>

    <!-- Bottom Action Bar -->
    <div class="chq-card p-4 no-print flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('cheques.list.export', request()->query()) }}" class="chq-btn chq-btn-green">Export to Excel</a>
            <button type="button" onclick="window.print()" class="chq-btn chq-btn-rose">Export to PDF</button>
            <button type="button" onclick="window.print()" class="chq-btn chq-btn-slate">Print Report</button>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('cheques.reports.summary') }}" class="chq-btn chq-btn-indigo">Batch Summary</a>
            <a href="{{ route('cheques.backup') }}" class="chq-btn chq-btn-amber">Data Backup (.json)</a>
        </div>
    </div>
@endcomponent
