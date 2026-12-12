@component('cheques._layout', [
    'title' => 'Cheque Details Report',
    'subtitle' => 'Two-Sheet Cheque & Deductions Reconciliation Report',
    'periodLabel' => $reportPeriod,
    'backUrl' => route('cheques.list'),
    'backLabel' => 'Back to Cheque List',
])
    <style>
        .chq-det-main-split {
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
        }
        .chq-det-panels-3 {
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
        }
        @media (min-width: 1180px) {
            .chq-det-main-split {
                grid-template-columns: 1fr 290px;
            }
        }
        @media (min-width: 900px) {
            .chq-det-panels-3 {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
    </style>

    <!-- Top Single-Row Filters -->
    <div class="chq-section-card no-print">
        <div class="chq-card-body">
            <form method="GET" action="{{ route('cheques.reports.details') }}" style="display:flex;flex-wrap:wrap;align-items:flex-end;gap:12px;">
                <div style="flex:1 1 190px;min-width:170px;">
                    <label class="chq-label">Batch No.</label>
                    <select name="batch_id" class="chq-input">
                        <option value="">All Batches (Combined)</option>
                        @foreach($allBatches as $b)
                            <option value="{{ $b->id }}" {{ (string) request('batch_id') === (string) $b->id ? 'selected' : '' }}>
                                {{ $b->batch_no }} &mdash; {{ $b->department_name ?: ($b->department?->name ?? 'General') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div style="flex:1 1 150px;min-width:140px;">
                    <label class="chq-label">Cost Centre</label>
                    <select name="cost_center" class="chq-input">
                        <option value="">All Cost Centres</option>
                        @foreach($costCenters as $cc)
                            <option value="{{ $cc }}" {{ request('cost_center') === $cc ? 'selected' : '' }}>{{ $cc }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="flex:1 1 160px;min-width:150px;">
                    <label class="chq-label">Department Name</label>
                    <select name="department_id" class="chq-input">
                        <option value="">All Departments</option>
                        @foreach($departments as $d)
                            <option value="{{ $d->id }}" {{ (string) request('department_id') === (string) $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="flex:0 0 auto;">
                    <label class="chq-label">Report Type</label>
                    <div style="display:inline-flex;align-items:center;gap:12px;height:35px;padding:0 12px;border-radius:6px;border:1px solid #cbd5e1;background:#f8fafc;font-size:12px;font-weight:700;white-space:nowrap;">
                        <label style="display:inline-flex;align-items:center;gap:5px;cursor:pointer;color:#0a3678;">
                            <input type="radio" name="report_type" value="department_copy" {{ $reportType === 'department_copy' ? 'checked' : '' }}>
                            <span>Department Copy (Sheet-1)</span>
                        </label>
                        <label style="display:inline-flex;align-items:center;gap:5px;cursor:pointer;color:#047857;">
                            <input type="radio" name="report_type" value="office_record" {{ $reportType === 'office_record' ? 'checked' : '' }}>
                            <span>Office Record (Sheet-2)</span>
                        </label>
                    </div>
                </div>
                <div style="flex:0 0 auto;">
                    <button type="submit" class="chq-btn chq-btn-blue" style="height:35px;">View Report</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Centered Navy Banner + Right Report Period Pill -->
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">
        <div style="flex:1;min-width:260px;background:linear-gradient(90deg,#093270 0%,#154ca0 100%);color:#ffffff;padding:11px 22px;border-radius:9px;text-align:center;box-shadow:0 4px 12px rgba(9,50,112,0.14);">
            <h2 style="margin:0;font-size:16px;font-weight:900;letter-spacing:0.03em;text-transform:uppercase;">
                {{ $reportType === 'office_record' ? 'CHEQUE DETAILS – OFFICE RECORD (SHEET-2)' : 'CHEQUE DETAILS – DEPARTMENT COPY (SHEET-1)' }}
            </h2>
        </div>

        <div style="background:#ffffff;border:1px solid #c9dcf5;border-radius:9px;padding:9px 16px;font-size:12px;font-weight:700;color:#334155;">
            <span style="color:#64748b;">Report Period:</span>
            <span style="color:#0a3678;font-weight:800;">{{ $reportPeriod }}</span>
        </div>
    </div>

    <!-- Main Split: Detailed Table (Left) + Report Information Card (Right) -->
    <div class="chq-det-main-split">
        <div class="chq-section-card">
            <div style="overflow-x:auto;">
                <table class="chq-table-navy">
                    <thead>
                        <tr>
                            <th style="text-align:center;">S.#</th>
                            <th style="text-align:left;">Company Name</th>
                            <th style="text-align:left;">Token #</th>
                            <th style="text-align:left;">Cheque #</th>
                            <th style="text-align:center;">Cheque Date</th>
                            <th style="text-align:right;">Cheque Amount</th>
                            <th style="text-align:right;">Bill Amount</th>
                            <th style="text-align:right;">18% GST</th>
                            <th style="text-align:right;">5.5% I.Tax</th>
                            <th style="text-align:right;">15% I.Tax</th>
                            <th style="text-align:right;">15% SST</th>
                            <th style="text-align:right;">Contractor Comm.</th>
                            <th style="text-align:right;">Total Deduction</th>
                            <th style="text-align:right;">Amount to be Paid</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $idx => $c)
                            <tr>
                                <td style="text-align:center;font-weight:700;">{{ $idx + 1 }}</td>
                                <td style="font-weight:700;color:#0f172a;">{{ $c->company_name }}</td>
                                <td style="font-family:monospace;font-weight:700;">{{ $c->token_number }}</td>
                                <td style="font-family:monospace;font-weight:800;color:#0a3678;">{{ $c->document_number }}</td>
                                <td style="text-align:center;">{{ $c->cheque_date?->format('d-m-Y') }}</td>
                                <td style="text-align:right;">{{ number_format((float)$c->cheque_amount, 2) }}</td>
                                <td style="text-align:right;font-weight:700;">{{ number_format((float)$c->bill_amount, 2) }}</td>
                                <td style="text-align:right;">{{ number_format((float)$c->gst_amount, 2) }}</td>
                                <td style="text-align:right;">{{ number_format((float)$c->itax_5_5_amount, 2) }}</td>
                                <td style="text-align:right;">{{ number_format((float)$c->itax_15_amount, 2) }}</td>
                                <td style="text-align:right;">{{ number_format((float)$c->sst_amount, 2) }}</td>
                                <td style="text-align:right;">{{ number_format((float)$c->xyz_commission, 2) }}</td>
                                <td style="text-align:right;font-weight:700;color:#be123c;">{{ number_format((float)$c->total_deduction, 2) }}</td>
                                <td class="chq-net-cell" style="text-align:right;">{{ number_format((float)$c->amount_to_paid_department, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="14" style="padding:28px;text-align:center;color:#94a3b8;font-weight:600;">
                                    No cheque records found in {{ $reportType === 'office_record' ? 'Office Record (Sheet-2)' : 'Department Copy (Sheet-1)' }} for this filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" style="text-align:left;background:#0a3678;color:#ffffff;">TOTAL ({{ $summary['count'] }} Cheques)</td>
                            <td style="text-align:right;background:#0a3678;color:#ffffff;">{{ number_format($summary['cheque_amount'], 2) }}</td>
                            <td style="text-align:right;background:#0a3678;color:#ffffff;">{{ number_format($summary['bill_amount'], 2) }}</td>
                            <td style="text-align:right;background:#0a3678;color:#ffffff;">{{ number_format($summary['gst_amount'], 2) }}</td>
                            <td style="text-align:right;background:#0a3678;color:#ffffff;">{{ number_format($summary['itax_5_5_amount'], 2) }}</td>
                            <td style="text-align:right;background:#0a3678;color:#ffffff;">{{ number_format($summary['itax_15_amount'], 2) }}</td>
                            <td style="text-align:right;background:#0a3678;color:#ffffff;">{{ number_format($summary['sst_amount'], 2) }}</td>
                            <td style="text-align:right;background:#0a3678;color:#ffffff;">{{ number_format($summary['xyz_commission'], 2) }}</td>
                            <td style="text-align:right;background:#0a3678;color:#fecdd3;">{{ number_format($summary['total_deduction'], 2) }}</td>
                            <td style="text-align:right;background:#0a3678;color:#fef08a;">{{ number_format($summary['amount_to_paid_department'], 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Right Report Information Card -->
        <div class="chq-section-card" style="align-self:start;">
            <div class="chq-section-bar">
                <div style="display:flex;align-items:center;gap:8px;">
                    <span class="chq-step-num">i</span>
                    <span>Report Information</span>
                </div>
            </div>
            <div class="chq-card-body" style="display:flex;flex-direction:column;gap:8px;font-size:12px;">
                <div style="display:flex;justify-content:space-between;padding-bottom:6px;border-bottom:1px solid #f1f5f9;">
                    <span style="color:#64748b;font-weight:600;">Batch No.:</span>
                    <span style="font-weight:800;color:#0d62d9;">{{ $selectedBatch?->batch_no ?? 'Combined' }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding-bottom:6px;border-bottom:1px solid #f1f5f9;">
                    <span style="color:#64748b;font-weight:600;">Cost Centre:</span>
                    <span style="font-weight:700;">{{ $selectedBatch?->cost_center ?? (request('cost_center') ?: 'All') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding-bottom:6px;border-bottom:1px solid #f1f5f9;">
                    <span style="color:#64748b;font-weight:600;">Department:</span>
                    <span style="font-weight:700;text-align:right;">{{ $selectedBatch?->department_name ?? ($selectedBatch?->department?->name ?? 'All Departments') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding-bottom:6px;border-bottom:1px solid #f1f5f9;">
                    <span style="color:#64748b;font-weight:600;">Sheet Mode:</span>
                    <span style="font-weight:700;">{{ $reportType === 'office_record' ? 'Office Record (S2)' : 'Dept Copy (S1)' }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding-bottom:6px;border-bottom:1px solid #f1f5f9;">
                    <span style="color:#64748b;font-weight:600;">Total Cheques:</span>
                    <span style="font-weight:800;">{{ $summary['count'] }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:#64748b;font-weight:600;">Generated On:</span>
                    <span style="font-weight:700;">{{ now()->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom 3 Equal Panels: Payment Summary | Advance Payment Details (Purple) | Key Logic (Applied) -->
    <div class="chq-det-panels-3">
        <!-- Payment Summary -->
        <div class="chq-section-card">
            <div class="chq-section-bar">
                <span>Payment Summary</span>
            </div>
            <div class="chq-card-body" style="display:flex;flex-direction:column;gap:8px;font-size:12.5px;">
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:#475569;font-weight:600;">Total Bill Amount:</span>
                    <span style="font-weight:800;">Rs. {{ number_format($summary['bill_amount'], 2) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:#475569;font-weight:600;">Total Deduction:</span>
                    <span style="font-weight:800;color:#be123c;">Rs. {{ number_format($summary['total_deduction'], 2) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:#475569;font-weight:600;">Online Payment (Rs. 100/chq):</span>
                    <span style="font-weight:800;">Rs. {{ number_format($summary['online_fee'], 2) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 10px;border-radius:7px;background:#fef9c3;border:1px solid #fde047;">
                    <span style="font-weight:800;color:#713f12;">Net Payable (Dept):</span>
                    <span style="font-weight:900;color:#713f12;">Rs. {{ number_format($summary['amount_to_paid_department'], 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Advance Payment Details (Purple Header) -->
        <div class="chq-section-card">
            <div class="chq-section-bar-purple">
                <span>Advance Payment Details</span>
            </div>
            <div class="chq-card-body" style="display:flex;flex-direction:column;gap:7px;font-size:12px;">
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:#475569;font-weight:600;">Advance Debit (Udhar):</span>
                    <span style="font-weight:800;color:#be123c;">Rs. {{ number_format($advanceData['total_debit'], 2) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:#475569;font-weight:600;">Advance Recovered (Credit):</span>
                    <span style="font-weight:800;color:#047857;">Rs. {{ number_format($advanceData['total_credit'], 2) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:#475569;font-weight:600;">Remaining Advance:</span>
                    <span style="font-weight:800;color:#6d28d9;">Rs. {{ number_format($advanceData['net_advance'], 2) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 10px;border-radius:7px;background:#fef9c3;border:1px solid #fde047;">
                    <span style="font-weight:800;color:#854d0e;">Final Balance Amount:</span>
                    <span style="font-weight:900;color:{{ $balanceAmount < 0 ? '#dc2626' : '#15803d' }};">Rs. {{ number_format($balanceAmount, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Key Logic (Applied) -->
        <div class="chq-section-card">
            <div class="chq-section-bar-navy">
                <span>Key Logic (Applied)</span>
            </div>
            <div class="chq-card-body" style="display:flex;flex-direction:column;gap:7px;font-size:12px;color:#334155;">
                <div><strong>1. Total Deduction:</strong> 18% GST + 5.5% I.Tax + 15% I.Tax + 15% SST + Contractor Comm.</div>
                <div><strong>2. Online Fee:</strong> Rs. 100 &times; Total Cheques.</div>
                <div><strong>3. Net Payable:</strong> Bill Amount &minus; Total Deduction.</div>
                <div><strong>4. Balance Amount:</strong> Net Payable &minus; Advance Payment.</div>
            </div>
        </div>
    </div>

    <!-- Bottom 5 Even Buttons -->
    <div class="no-print chq-bottom-5">
        <a href="{{ route('cheques.reports.details', array_merge(request()->query(), ['report_type' => 'department_copy', 'print' => 1])) }}" class="chq-btn chq-btn-green">Print Department Copy</a>
        <a href="{{ route('cheques.reports.details', array_merge(request()->query(), ['report_type' => 'office_record', 'print' => 1])) }}" class="chq-btn chq-btn-blue">Print Office Record</a>
        <button type="button" onclick="window.print()" class="chq-btn chq-btn-red">Export PDF</button>
        <a href="{{ route('cheques.reports.details.export', request()->query()) }}" class="chq-btn chq-btn-navy">Export Excel</a>
        <a href="{{ route('cheques.template') }}" class="chq-btn chq-btn-emerald">Download Excel Template</a>
    </div>

    @if(request()->boolean('print'))
        <script>window.addEventListener('DOMContentLoaded', () => setTimeout(() => window.print(), 300));</script>
    @endif
@endcomponent
