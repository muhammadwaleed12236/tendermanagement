<x-app-layout>
    <div class="adv-shell">
        <div class="adv-container">
            @include('advance_payments._styles_and_tabs', [
                'breadcrumbs' => ['Advance Payment Management']
            ])

            <div class="adv-layout">
                @include('advance_payments._sidebar')

                <div class="adv-main">
                    {{-- Top 4 Executive KPI Cards (Lock PDF Wave Cards + Larger FA Icons + 2-Digit Padded Counts) --}}
                    <div class="adv-kpi-grid">
                        <div class="adv-kpi-card adv-kpi-blue">
                            <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                            <div class="adv-kpi-icon">
                                <i class="fa-solid fa-coins"></i>
                            </div>
                            <div class="adv-kpi-body">
                                <div class="adv-kpi-lbl">Total Outstanding</div>
                                <div class="adv-kpi-val">PKR {{ number_format($stats['totalOutstanding'], 2) }}</div>
                                <div class="adv-kpi-sub">Net Debit Minus Credit Balance</div>
                            </div>
                        </div>

                        <div class="adv-kpi-card adv-kpi-green">
                            <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                            <div class="adv-kpi-icon">
                                <i class="fa-solid fa-hand-holding-dollar"></i>
                            </div>
                            <div class="adv-kpi-body">
                                <div class="adv-kpi-lbl">Today's Recovery</div>
                                <div class="adv-kpi-val" style="color:#15803D;">PKR {{ number_format($stats['todaysRecovery'], 2) }}</div>
                                <div class="adv-kpi-sub">{{ $stats['todaysRecoveryCount'] }} recovery {{ \Illuminate\Support\Str::plural('entry', $stats['todaysRecoveryCount']) }} today</div>
                            </div>
                        </div>

                        <div class="adv-kpi-card adv-kpi-purple">
                            <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                            <div class="adv-kpi-icon">
                                <i class="fa-solid fa-users"></i>
                            </div>
                            <div class="adv-kpi-body">
                                <div class="adv-kpi-lbl">Total Customers</div>
                                <div class="adv-kpi-val" style="color:#5B21B6;font-size:24px;">{{ str_pad((string) $stats['totalCustomers'], 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="adv-kpi-sub">Customers With Advance Activity</div>
                            </div>
                        </div>

                        <div class="adv-kpi-card adv-kpi-amber">
                            <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                            <div class="adv-kpi-icon">
                                <i class="fa-solid fa-building-columns"></i>
                            </div>
                            <div class="adv-kpi-body">
                                <div class="adv-kpi-lbl">Total Departments</div>
                                <div class="adv-kpi-val" style="color:#C2410C;font-size:24px;">{{ str_pad((string) $stats['totalDepartments'], 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="adv-kpi-sub">Represented Master Departments</div>
                            </div>
                        </div>
                    </div>

                    {{-- Recent Advance Transactions Panel (Lock PDF Curved Tab + Separated Table + ERP Pagination) --}}
                    <div class="adv-panel">
                        <div class="adv-panel-head">
                            <div class="adv-tab-group">
                                <h2 class="adv-panel-title">
                                    <span class="adv-tab-ico"><i class="fa-solid fa-calendar-check"></i></span>
                                    <span>Recent Advance Transactions</span>
                                </h2>
                                <svg class="adv-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                            <div class="adv-panel-actions">
                                <a href="{{ route('advance-payments.history') }}" class="adv-btn adv-btn-red adv-btn-sm">
                                    <i class="fa-solid fa-clock-rotate-left"></i>
                                    <span>View Full History &rarr;</span>
                                </a>
                            </div>
                        </div>

                        <div class="adv-panel-body">
                            <div class="adv-table-wrap">
                                <table class="adv-table adv-table-compact">
                                    <thead>
                                        <tr>
                                            <th style="width:44px;white-space:nowrap;">Sr. No.</th>
                                            <th style="width:78px;">Date</th>
                                            <th>Contact Person</th>
                                            <th style="width:94px;">Contact No.</th>
                                            <th style="width:72px;">Cost Centre</th>
                                            <th>Department Name</th>
                                            <th style="width:88px;">Ref. / Batch #</th>
                                            <th>Description &amp; Remarks</th>
                                            <th style="width:76px;">Debit (PKR)</th>
                                            <th style="width:76px;">Credit (PKR)</th>
                                            <th style="width:84px;">Outstanding (PKR)</th>
                                            <th style="width:54px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentTransactions as $idx => $tx)
                                            @php
                                                $sn = ($recentTransactions->currentPage() - 1) * $recentTransactions->perPage() + $idx + 1;
                                                $detailUrl = $tx->entry_source === \App\Models\AdvanceTransaction::SOURCE_RECEIVE_PAYMENT
                                                    ? route('advance-payments.receive-payment.show', $tx->id)
                                                    : route('advance-payments.transactions.show', $tx->id);
                                                $txRefLink = \App\Models\AdvanceTransaction::resolveReferenceLink($tx);
                                            @endphp
                                            <tr>
                                                <td style="font-weight:700;white-space:nowrap;">{{ str_pad((string) $sn, 2, '0', STR_PAD_LEFT) }}</td>
                                                <td style="white-space:nowrap;">{{ $tx->transaction_date ? $tx->transaction_date->format('d-M-Y') : '-' }}</td>
                                                <td style="font-weight:700;color:#0B2863;">{{ $tx->display_contact_person }}</td>
                                                <td style="white-space:nowrap;">{{ $tx->display_contact_no }}</td>
                                                <td style="font-weight:700;color:#0052B4;">{{ $tx->display_cost_centre }}</td>
                                                <td>{{ $tx->department?->name ?: '-' }}</td>
                                                <td>
                                                    @if($txRefLink)
                                                        <a href="{{ $txRefLink['url'] }}" title="{{ $txRefLink['title'] }}" style="display:inline-flex;align-items:center;gap:4px;padding:2px 7px;border-radius:999px;background:#EFF6FF;border:1px solid #93C5FD;color:#0866D9;font-weight:800;font-size:10.5px;text-decoration:none;white-space:nowrap;">
                                                            <span>{{ $txRefLink['label'] }}</span>
                                                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:8.5px;"></i>
                                                        </a>
                                                    @else
                                                        {{ $tx->reference_no ?: '-' }}
                                                    @endif
                                                </td>
                                                <td style="text-align:left;">
                                                    {{ $tx->description }}
                                                    @if($tx->remarks)
                                                        <div style="font-size:10.5px;color:#475569;font-weight:600;margin-top:2px;">{{ $tx->remarks }}</div>
                                                    @endif
                                                </td>
                                                <td class="adv-num adv-debit">{{ number_format($tx->debit_value, 2) }}</td>
                                                <td class="adv-num adv-credit">{{ number_format($tx->credit_value, 2) }}</td>
                                                <td class="adv-num adv-balance">{{ number_format($tx->outstanding_value, 2) }}</td>
                                                <td style="white-space:nowrap;">
                                                    <div style="display:inline-flex;align-items:center;gap:5px;">
                                                        <a href="{{ $detailUrl }}" class="adv-icon-action adv-act-view" title="View Details">
                                                            <i class="fa-solid fa-eye"></i>
                                                        </a>
                                                        @if($tx->attachment_path)
                                                            <a href="{{ route('advance-payments.transactions.attachment', $tx->id) }}" target="_blank" class="adv-icon-action adv-act-doc" title="View Attachment">
                                                                <i class="fa-solid fa-paperclip"></i>
                                                            </a>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="12" style="text-align:center;padding:34px;color:#64748b;">
                                                    No advance transactions recorded yet. Use <strong>Advance Register</strong> to create an entry.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div style="margin-top: 12px;">
                                <x-erp-pagination :paginator="$recentTransactions" label="entries" />
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
