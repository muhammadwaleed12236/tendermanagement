@component('cheques._layout', ['title' => 'Cheque Summary Report – Cost Centre & Department Wise (Page 5)'])
    <!-- 5 Top KPIs -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
        <div class="chq-kpi" style="background: linear-gradient(135deg, #eff6ff 0%, #ffffff 100%); border-color: #bfdbfe;">
            <div class="text-[11px] font-bold text-blue-700 uppercase">Total Batches</div>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($grand['total_batches']) }}</div>
        </div>
        <div class="chq-kpi" style="background: linear-gradient(135deg, #eef2ff 0%, #ffffff 100%); border-color: #c7d2fe;">
            <div class="text-[11px] font-bold text-indigo-700 uppercase">Total Cheques</div>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($grand['total_cheques']) }}</div>
        </div>
        <div class="chq-kpi" style="background: linear-gradient(135deg, #ecfdf5 0%, #ffffff 100%); border-color: #a7f3d0;">
            <div class="text-[11px] font-bold text-emerald-700 uppercase">Total Bill Amount</div>
            <div class="text-lg font-black text-slate-900 mt-1">Rs. {{ number_format($grand['total_bill_amount'], 0) }}</div>
        </div>
        <div class="chq-kpi" style="background: linear-gradient(135deg, #fff1f2 0%, #ffffff 100%); border-color: #fecdd3;">
            <div class="text-[11px] font-bold text-rose-700 uppercase">Total Deduction</div>
            <div class="text-lg font-black text-rose-700 mt-1">Rs. {{ number_format($grand['total_deduction'], 0) }}</div>
        </div>
        <div class="chq-kpi" style="background: linear-gradient(135deg, #fefce8 0%, #ffffff 100%); border-color: #fde047;">
            <div class="text-[11px] font-bold text-amber-800 uppercase">Balance Amount</div>
            <div class="text-lg font-black {{ $grand['balance_amount'] < 0 ? 'text-rose-700' : 'text-emerald-800' }} mt-1">Rs. {{ number_format($grand['balance_amount'], 0) }}</div>
        </div>
    </div>

    <!-- Filter & Group By Bar -->
    <div class="chq-card p-4 no-print">
        <form method="GET" action="{{ route('cheques.reports.summary') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-7 gap-3 items-end">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">From Date</label>
                <input type="date" name="from_date" value="{{ request('from_date') }}" class="w-full rounded-lg border-slate-300 text-xs font-semibold">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">To Date</label>
                <input type="date" name="to_date" value="{{ request('to_date') }}" class="w-full rounded-lg border-slate-300 text-xs font-semibold">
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
                <label class="block text-xs font-bold text-slate-700 mb-1">Group By</label>
                <select name="group_by" class="w-full rounded-lg border-slate-300 text-xs font-bold text-indigo-900">
                    <option value="cost_center_department" {{ $groupBy === 'cost_center_department' ? 'selected' : '' }}>Cost Centre &amp; Department</option>
                    <option value="cost_center" {{ $groupBy === 'cost_center' ? 'selected' : '' }}>Cost Centre Only</option>
                    <option value="department" {{ $groupBy === 'department' ? 'selected' : '' }}>Department Only</option>
                </select>
            </div>
            <div class="lg:col-span-2 flex items-center gap-2">
                <button type="submit" class="chq-btn chq-btn-navy">Generate Summary</button>
                <a href="{{ route('cheques.reports.summary') }}" class="chq-btn chq-btn-light">Reset</a>
            </div>
        </form>
    </div>

    <!-- Consolidated Summary Table ONLY (No Extra Detail Table Below) -->
    <div class="chq-card overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-extrabold text-slate-900 uppercase">Consolidated Summary &mdash; {{ str_replace('_', ' ', ucwords($groupBy, '_')) }}</h2>
                <p class="text-xs text-slate-500">Totals derived from Department Copy (Sheet-1) and Advance Payment module balances.</p>
            </div>
            <span class="text-xs font-bold text-slate-600">{{ count($rows) }} Groups</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full chq-table-navy">
                <thead>
                    <tr>
                        <th class="text-center w-12">S.#</th>
                        <th class="text-left">Cost Centre</th>
                        <th class="text-left">Department Name</th>
                        <th class="text-center">Total Batches</th>
                        <th class="text-center">Total Cheques</th>
                        <th class="text-right">Total Bill Amount</th>
                        <th class="text-right">Total Deduction</th>
                        <th class="text-right">Online Payment</th>
                        <th class="text-right">Net Payable (Dept)</th>
                        <th class="text-right">Advance Payment</th>
                        <th class="text-right">Balance Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $idx => $r)
                        <tr class="hover:bg-slate-50">
                            <td class="text-center font-bold">{{ $idx + 1 }}</td>
                            <td class="font-semibold text-slate-700">{{ $r['cost_center'] }}</td>
                            <td class="font-bold text-slate-900">{{ $r['department_name'] }}</td>
                            <td class="text-center font-bold">{{ $r['batch_count'] }}</td>
                            <td class="text-center font-bold">{{ $r['cheques_count'] }}</td>
                            <td class="text-right font-semibold">Rs. {{ number_format($r['bill_amount'], 2) }}</td>
                            <td class="text-right text-rose-700 font-semibold">Rs. {{ number_format($r['total_deduction'], 2) }}</td>
                            <td class="text-right">Rs. {{ number_format($r['online_payment'], 2) }}</td>
                            <td class="text-right chq-net-cell">Rs. {{ number_format($r['net_payable'], 2) }}</td>
                            <td class="text-right text-cyan-700 font-bold">Rs. {{ number_format($r['advance_payment'], 2) }}</td>
                            <td class="text-right font-black {{ $r['balance_amount'] < 0 ? 'text-rose-700' : 'text-emerald-800' }}">Rs. {{ number_format($r['balance_amount'], 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="py-8 text-center text-slate-400 font-semibold">No cheque summary data found for the selected filters.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-left">Grand Total</td>
                        <td class="text-center">{{ number_format($grand['total_batches']) }}</td>
                        <td class="text-center">{{ number_format($grand['total_cheques']) }}</td>
                        <td class="text-right">Rs. {{ number_format($grand['total_bill_amount'], 2) }}</td>
                        <td class="text-right text-rose-700">Rs. {{ number_format($grand['total_deduction'], 2) }}</td>
                        <td class="text-right">Rs. {{ number_format($grand['online_payment'], 2) }}</td>
                        <td class="text-right chq-net-cell">Rs. {{ number_format($grand['net_payable'], 2) }}</td>
                        <td class="text-right text-cyan-800">Rs. {{ number_format($grand['advance_payment'], 2) }}</td>
                        <td class="text-right">Rs. {{ number_format($grand['balance_amount'], 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Bottom 5 Action Buttons -->
    <div class="chq-card p-4 no-print flex flex-wrap items-center justify-between gap-2.5">
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" onclick="window.print()" class="chq-btn chq-btn-navy">Print Summary</button>
            <a href="{{ route('cheques.reports.summary.export', request()->query()) }}" class="chq-btn chq-btn-green">Export to Excel</a>
            <button type="button" onclick="window.print()" class="chq-btn chq-btn-rose">Export to PDF</button>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('cheques.reports.summary', ['group_by' => 'cost_center']) }}" class="chq-btn chq-btn-blue">Cost Centre Report</a>
            <a href="{{ route('cheques.reports.summary', ['group_by' => 'department']) }}" class="chq-btn chq-btn-indigo">Department Report</a>
        </div>
    </div>
@endcomponent
