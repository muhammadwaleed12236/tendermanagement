@component('cheques._layout', [
    'title' => 'Pending Bills Report — Awaiting AGPR Cheque',
    'subtitle' => 'Bills Issued & Verified Yet Pending Cheque Release (Kept Separate From Sheet-1 & Sheet-2)',
    'backUrl' => route('cheques.list'),
    'backLabel' => 'Back to Cheque List',
])
    @slot('headerRight')
        <a href="{{ route('cheques.reports.pending-bills.export', request()->query()) }}" class="chq-btn chq-btn-green" style="padding:7px 14px;font-size:12px;">
            <i class="fa-solid fa-file-excel"></i> Export Pending Bills Excel
        </a>
        <button type="button" onclick="window.print()" class="chq-btn chq-btn-light" style="padding:7px 14px;font-size:12px;">
            <i class="fa-solid fa-print text-blue-700"></i> Print / Send to Company
        </button>
    @endslot

    <!-- KPI Row -->
    <div class="chq-kpi-row-4">
        <div class="chq-wave-kpi" style="border-color:#DC2626;background:linear-gradient(180deg,#FFFFFF 0%,#FEF0F0 100%);">
            <div class="chq-wave-kpi-icon" style="order:0;background:#DC2626;border-bottom-color:#7f1d1d;">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div class="chq-wave-kpi-body">
                <div class="chq-wave-kpi-label" style="color:#991B1B;">Pending Bills</div>
                <div class="chq-wave-kpi-val" style="color:#B91C1C;">{{ str_pad((string) $summary['count'], 2, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>

        <div class="chq-wave-kpi" style="border-color:#EA580C;background:linear-gradient(180deg,#FFFFFF 0%,#FFF2E8 100%);">
            <div class="chq-wave-kpi-icon" style="order:0;background:#EA580C;border-bottom-color:#9a3412;">
                <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>
            <div class="chq-wave-kpi-body">
                <div class="chq-wave-kpi-label" style="color:#9A3412;">Total Pending Amount</div>
                <div class="chq-wave-kpi-val" style="color:#9A3412;">Rs. {{ number_format($summary['total_amount'], 0) }}</div>
            </div>
        </div>

        <div class="chq-wave-kpi" style="border-color:#1565C0;background:linear-gradient(180deg,#FFFFFF 0%,#EAF2FD 100%);">
            <div class="chq-wave-kpi-icon" style="order:0;background:#1565C0;border-bottom-color:#07255e;">
                <i class="fa-solid fa-building-columns"></i>
            </div>
            <div class="chq-wave-kpi-body">
                <div class="chq-wave-kpi-label" style="color:#173870;">Departments</div>
                <div class="chq-wave-kpi-val" style="color:#0B2863;">{{ str_pad((string) $pendingBills->pluck('department_name')->unique()->count(), 2, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>

        <div class="chq-wave-kpi" style="border-color:#7C3AED;background:linear-gradient(180deg,#FFFFFF 0%,#F3EEFF 100%);">
            <div class="chq-wave-kpi-icon" style="order:0;background:#7C3AED;border-bottom-color:#4c1d95;">
                <i class="fa-solid fa-briefcase"></i>
            </div>
            <div class="chq-wave-kpi-body">
                <div class="chq-wave-kpi-label" style="color:#5B21B6;">Companies</div>
                <div class="chq-wave-kpi-val" style="color:#4C1D95;">{{ str_pad((string) $pendingBills->pluck('company_name')->unique()->count(), 2, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="chq-section-card no-print">
        <div class="chq-section-bar">
            <div class="chq-tab-wrap">
                <div class="chq-tab-pill is-blue">
                    <span class="chq-tab-ico"><i class="fa-solid fa-filter"></i></span>
                    <span>Filter Pending Bills</span>
                </div>
                <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                </svg>
            </div>
        </div>
        <div class="chq-card-body">
            <form method="GET" action="{{ route('cheques.reports.pending-bills') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px;align-items:end;">
                <div>
                    <label class="chq-label">Department</label>
                    <select name="department_id" class="chq-input">
                        <option value="">All Departments</option>
                        @foreach($departments as $d)
                            <option value="{{ $d->id }}" {{ (string) request('department_id') === (string) $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="chq-label">Cost Centre</label>
                    <select name="cost_center" class="chq-input">
                        <option value="">All Cost Centres</option>
                        @foreach($costCenters as $cc)
                            <option value="{{ $cc }}" {{ request('cost_center') === $cc ? 'selected' : '' }}>{{ $cc }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="chq-label">Company</label>
                    <select name="company_name" class="chq-input">
                        <option value="">All Companies</option>
                        @foreach($companies as $c)
                            <option value="{{ $c->company_name }}" {{ request('company_name') === $c->company_name ? 'selected' : '' }}>{{ $c->company_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="chq-btn chq-btn-blue" style="height:36px;flex:1;"><i class="fa-solid fa-magnifying-glass"></i> Filter</button>
                    <a href="{{ route('cheques.reports.pending-bills') }}" class="chq-btn chq-btn-light" style="height:36px;flex:1;">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Pending Bills Table -->
    <div class="chq-section-card">
        <div class="chq-section-bar">
            <div class="chq-tab-wrap">
                <div class="chq-tab-pill is-blue">
                    <span class="chq-tab-ico"><i class="fa-solid fa-file-invoice"></i></span>
                    <span>Pending Bills (Cheque Not Yet Received)</span>
                </div>
                <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                </svg>
            </div>
            <span style="font-size:11.5px;font-weight:800;background:#FEE2E2;border:1px solid #FCA5A5;color:#B91C1C;padding:3px 11px;border-radius:9999px;">
                {{ number_format($summary['count']) }} Pending Bills
            </span>
        </div>

        <div class="chq-card-body">
            <div class="tr-table-wrap">
                <table class="chq-table-navy">
                    <thead>
                        <tr>
                            <th style="width:62px;white-space:nowrap;">Sr. No.</th>
                            <th>Bill No.</th>
                            <th>Cost Centre</th>
                            <th>Department Name</th>
                            <th>Company Name</th>
                            <th>Tax Mode</th>
                            <th>Bill Date</th>
                            <th>Bill Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingBills as $idx => $b)
                            <tr>
                                <td style="font-weight:700;color:#475569;">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                <td style="font-weight:800;color:#0866D9;">#{{ $b['bill_number'] }}</td>
                                <td style="font-weight:700;">{{ $b['cost_center'] }}</td>
                                <td style="font-weight:700;color:#0F172A;">{{ $b['department_name'] }}</td>
                                <td style="font-weight:700;">{{ $b['company_name'] }}</td>
                                <td>{{ strtoupper(str_replace('_', ' ', $b['tax_type'])) }}{{ $b['gst_rate'] > 0 ? ' (' . $b['gst_rate'] . '%)' : '' }}</td>
                                <td>{{ $b['invoice_date'] }}</td>
                                <td style="font-weight:800;">Rs. {{ number_format(round($b['bill_amount'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                <td>
                                    <span style="display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:9999px;background:#FEE2E2;color:#B91C1C;font-size:11px;font-weight:800;">Pending Cheque</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" style="padding:28px;color:#15803D;font-weight:700;">All bills for this filter have received cheques! Zero pending bills.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="7">Total Pending Bills ({{ number_format($summary['count']) }})</td>
                            <td class="chq-net-cell">Rs. {{ number_format(round($summary['total_amount'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endcomponent
