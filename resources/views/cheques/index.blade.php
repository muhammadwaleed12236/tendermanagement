@component('cheques._layout', [
    'title' => 'Cheque Details & Deductions Registry',
    'subtitle' => 'Cheque Management Dashboard — Overview of all cheque entries & payment statistics',
    'periodLabel' => $periodLabel,
])
    <style>
        .chq-dash-split-50,
        .chq-dash-split-75 {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 16px;
        }
        @media (min-width: 1024px) {
            .chq-dash-split-50,
            .chq-dash-split-75 {
                grid-template-columns: minmax(0, 7fr) minmax(0, 5fr);
            }
        }
        .chq-qa-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 11px;
        }
        @media (min-width: 640px) {
            .chq-qa-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
        .chq-qa-tile {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 114px;
            border-radius: 13px;
            background: linear-gradient(180deg, #FFFFFF 0%, #E7F2FF 100%);
            border: 1.5px solid #93C5FD;
            border-bottom: 3.5px solid #3B82F6;
            color: #072A6E !important;
            text-decoration: none !important;
            font-size: 12.5px;
            letter-spacing: -0.015em;
            font-weight: 800;
            line-height: 1.25;
            text-align: center;
            padding: 13px 10px 11px;
            box-shadow: 0 5px 14px rgba(8, 102, 217, 0.14), inset 0 1.5px 0 #FFFFFF;
            transition: all 0.22s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .chq-qa-tile::before {
            content: '';
            position: absolute;
            top: 0;
            left: 8%;
            right: 8%;
            height: 40%;
            border-radius: 0 0 50% 50%;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.85) 0%, rgba(255, 255, 255, 0) 100%);
            pointer-events: none;
        }
        .chq-qa-tile:hover {
            transform: translateY(-3px);
            border-color: #0EA5E9;
            background: linear-gradient(180deg, #FFFFFF 0%, #D8ECFF 100%);
            box-shadow: 0 0 18px rgba(56, 189, 248, 0.45), 0 8px 18px rgba(8, 102, 217, 0.20);
        }
        .chq-qa-tile:active {
            transform: translateY(1px);
            border-bottom-width: 2px;
        }
        .chq-qa-icon {
            position: relative;
            z-index: 1;
            width: 46px;
            height: 46px;
            border-radius: 12px;
            color: #FFFFFF !important;
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-bottom-width: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            line-height: 1;
            flex-shrink: 0;
            transition: transform 0.24s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .chq-qa-icon::after {
            content: '';
            position: absolute;
            inset: 1px 1px auto 1px;
            height: 42%;
            border-radius: 10px 10px 50% 50%;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.30) 0%, rgba(255, 255, 255, 0) 100%);
            pointer-events: none;
        }
        .chq-qa-icon i {
            position: relative;
            z-index: 1;
            color: #FFFFFF !important;
            filter: drop-shadow(0 2px 3px rgba(15, 23, 42, 0.20));
        }
        .chq-qa-tile:hover .chq-qa-icon {
            transform: translateY(-3px) scale(1.10);
        }
        .chq-qa-label {
            position: relative;
            z-index: 1;
        }
        .chq-adv-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 13px 15px;
            border-radius: 10px;
            font-size: 14px;
            border: 1.5px solid transparent;
        }
        .chq-adv-label-wrap {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            font-size: 14px;
        }
        .chq-adv-ico {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #FFFFFF;
            border: 1px solid rgba(15, 23, 42, 0.12);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }
    </style>

    <!-- Lock PDF Gradient-Wave KPI Cards (All 7 in ONE Single Horizontal Row) -->
    <div class="chq-kpi-grid-7">
            <!-- 1. Total Batches -->
            <div class="chq-wave-kpi" style="border-color:#1565C0;background:linear-gradient(180deg,#FFFFFF 0%,#EAF2FD 100%);">
                <div class="chq-wave-kpi-body">
                    <div class="chq-wave-kpi-label" style="color:#173870;">Total Batches</div>
                    <div class="chq-wave-kpi-val" style="color:#0B2863;">{{ str_pad((string) $kpis['total_batches'], 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="chq-wave-kpi-sub">Registered Cheque Batches</div>
                </div>
                <div class="chq-wave-kpi-icon" style="background:#1565C0;border-bottom-color:#07255e;box-shadow:0 8px 18px rgba(21,101,192,0.35);">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <svg class="chq-wave-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C9DDF7" fill-opacity="0.65"/>
                    <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C9DDF7" fill-opacity="0.95"/>
                </svg>
            </div>

            <!-- 2. Total Cheques -->
            <div class="chq-wave-kpi" style="border-color:#0284C7;background:linear-gradient(180deg,#FFFFFF 0%,#E8F6FE 100%);">
                <div class="chq-wave-kpi-body">
                    <div class="chq-wave-kpi-label" style="color:#0369A1;">Total Cheques</div>
                    <div class="chq-wave-kpi-val" style="color:#0C4A6E;">{{ str_pad((string) $kpis['total_cheques'], 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="chq-wave-kpi-sub">Individual Cheque Entries</div>
                </div>
                <div class="chq-wave-kpi-icon" style="background:#0284C7;border-bottom-color:#0c4a6e;box-shadow:0 8px 18px rgba(2,132,199,0.35);">
                    <i class="fa-solid fa-money-check"></i>
                </div>
                <svg class="chq-wave-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#BAE6FD" fill-opacity="0.65"/>
                    <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#BAE6FD" fill-opacity="0.95"/>
                </svg>
            </div>

            <!-- 3. Total Bill Amount -->
            <div class="chq-wave-kpi" style="border-color:#059669;background:linear-gradient(180deg,#FFFFFF 0%,#E8F9F1 100%);">
                <div class="chq-wave-kpi-body">
                    <div class="chq-wave-kpi-label" style="color:#065F46;">Total Bill Amount</div>
                    <div class="chq-wave-kpi-val" style="color:#064E3B;">Rs. {{ number_format($kpis['total_bill_amount'], 0) }}</div>
                    <div class="chq-wave-kpi-sub">Gross Billed Total</div>
                </div>
                <div class="chq-wave-kpi-icon" style="background:#059669;border-bottom-color:#064e3b;box-shadow:0 8px 18px rgba(5,150,105,0.35);">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </div>
                <svg class="chq-wave-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#A7F3D0" fill-opacity="0.65"/>
                    <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#A7F3D0" fill-opacity="0.95"/>
                </svg>
            </div>

            <!-- 4. Total Deduction -->
            <div class="chq-wave-kpi" style="border-color:#EA580C;background:linear-gradient(180deg,#FFFFFF 0%,#FFF2E8 100%);">
                <div class="chq-wave-kpi-body">
                    <div class="chq-wave-kpi-label" style="color:#9A3412;">Total Deduction</div>
                    <div class="chq-wave-kpi-val" style="color:#9A3412;">Rs. {{ number_format($kpis['total_deduction'], 0) }}</div>
                    <div class="chq-wave-kpi-sub">Tax &amp; Commission Deducted</div>
                </div>
                <div class="chq-wave-kpi-icon" style="background:#EA580C;border-bottom-color:#9a3412;box-shadow:0 8px 18px rgba(234,88,12,0.35);">
                    <i class="fa-solid fa-percent"></i>
                </div>
                <svg class="chq-wave-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#FED7AA" fill-opacity="0.65"/>
                    <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#FED7AA" fill-opacity="0.95"/>
                </svg>
            </div>

            <!-- 5. Online Payment -->
            <div class="chq-wave-kpi" style="border-color:#0D9488;background:linear-gradient(180deg,#FFFFFF 0%,#E6F7F5 100%);">
                <div class="chq-wave-kpi-body">
                    <div class="chq-wave-kpi-label" style="color:#115E59;">Online Payment</div>
                    <div class="chq-wave-kpi-val" style="color:#134E4A;">Rs. {{ number_format($kpis['online_payment'], 0) }}</div>
                    <div class="chq-wave-kpi-sub">Transfer Fee Across Cheques</div>
                </div>
                <div class="chq-wave-kpi-icon" style="background:#0D9488;border-bottom-color:#115e59;box-shadow:0 8px 18px rgba(13,148,136,0.35);">
                    <i class="fa-solid fa-building-columns"></i>
                </div>
                <svg class="chq-wave-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#99F6E4" fill-opacity="0.65"/>
                    <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#99F6E4" fill-opacity="0.95"/>
                </svg>
            </div>

            <!-- 6. Advance Payment -->
            <div class="chq-wave-kpi" style="border-color:#7C3AED;background:linear-gradient(180deg,#FFFFFF 0%,#F3EEFF 100%);">
                <div class="chq-wave-kpi-body">
                    <div class="chq-wave-kpi-label" style="color:#5B21B6;">Advance Payment</div>
                    <div class="chq-wave-kpi-val" style="color:#4C1D95;">Rs. {{ number_format($kpis['advance_payment'], 0) }}</div>
                    <div class="chq-wave-kpi-sub">Cumulative Advance Ledger</div>
                </div>
                <div class="chq-wave-kpi-icon" style="background:#7C3AED;border-bottom-color:#4c1d95;box-shadow:0 8px 18px rgba(124,58,237,0.35);">
                    <i class="fa-solid fa-wallet"></i>
                </div>
                <svg class="chq-wave-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#DDD6FE" fill-opacity="0.65"/>
                    <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#DDD6FE" fill-opacity="0.95"/>
                </svg>
            </div>

            <!-- 7. Balance Amount -->
            <div class="chq-wave-kpi" style="border-color:#DC2626;background:linear-gradient(180deg,#FFFFFF 0%,#FEF0F0 100%);">
                <div class="chq-wave-kpi-body">
                    <div class="chq-wave-kpi-label" style="color:#991B1B;">Balance Amount</div>
                    <div class="chq-wave-kpi-val" style="color:#B91C1C;">Rs. {{ number_format($kpis['balance_amount'], 0) }}</div>
                    <div class="chq-wave-kpi-sub">Net Payable Minus Advance</div>
                </div>
                <div class="chq-wave-kpi-icon" style="background:#DC2626;border-bottom-color:#7f1d1d;box-shadow:0 8px 18px rgba(220,38,38,0.35);">
                    <i class="fa-solid fa-scale-balanced"></i>
                </div>
                <svg class="chq-wave-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#FECACA" fill-opacity="0.65"/>
                    <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#FECACA" fill-opacity="0.95"/>
                </svg>
            </div>
    </div>

    <!-- Row 2: Quick Actions (4 Single-Row Tiles) + Payment Trend (Bill Amount) -->
    <div class="chq-dash-split-50">
        <!-- Quick Actions -->
        <div class="chq-section-card">
            <div class="chq-section-bar">
                <div class="chq-tab-wrap">
                    <div class="chq-tab-pill is-blue">
                        <i class="fa-solid fa-bolt"></i>
                        <span>Quick Actions</span>
                    </div>
                    <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                    </svg>
                </div>
            </div>
            <div class="chq-card-body" style="display:flex;align-items:center;">
                <div class="chq-qa-grid" style="width:100%;">
                    <a href="{{ route('cheques.list', ['open_agpr' => 1]) }}" class="chq-qa-tile">
                        <span class="chq-qa-icon" style="background:linear-gradient(180deg,#1D7BF2 0%,#0866D9 100%);border-bottom-color:#053A99;box-shadow:0 7px 15px rgba(8,102,217,0.34),inset 0 1px 0 rgba(255,255,255,0.45);">
                            <i class="fa-solid fa-arrow-up-from-bracket"></i>
                        </span>
                        <span class="chq-qa-label">Bulk Import AGPR ({{ $kpis['agpr_pending_cheques'] ?? 0 }})</span>
                    </a>

                    <a href="{{ route('cheques.create') }}" class="chq-qa-tile">
                        <span class="chq-qa-icon" style="background:linear-gradient(180deg,#22C55E 0%,#16A34A 100%);border-bottom-color:#15803D;box-shadow:0 7px 15px rgba(22,163,74,0.34),inset 0 1px 0 rgba(255,255,255,0.45);">
                            <i class="fa-solid fa-plus"></i>
                        </span>
                        <span class="chq-qa-label">Create &amp; Reconcile</span>
                    </a>

                    <a href="{{ route('cheques.list') }}" class="chq-qa-tile">
                        <span class="chq-qa-icon" style="background:linear-gradient(180deg,#8B5CF6 0%,#7C3AED 100%);border-bottom-color:#5B21B6;box-shadow:0 7px 15px rgba(124,58,237,0.34),inset 0 1px 0 rgba(255,255,255,0.45);">
                            <i class="fa-solid fa-list-ul"></i>
                        </span>
                        <span class="chq-qa-label">Cheque Checklist</span>
                    </a>

                    <a href="{{ route('cheques.edit') }}" class="chq-qa-tile">
                        <span class="chq-qa-icon" style="background:linear-gradient(180deg,#06B6D4 0%,#0284C7 100%);border-bottom-color:#0369A1;box-shadow:0 7px 15px rgba(2,132,199,0.34),inset 0 1px 0 rgba(255,255,255,0.45);">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </span>
                        <span class="chq-qa-label">Edit Cheque Batch</span>
                    </a>

                    <a href="{{ route('cheques.reports.details') }}" class="chq-qa-tile">
                        <span class="chq-qa-icon" style="background:linear-gradient(180deg,#FFB020 0%,#F59E0B 100%);border-bottom-color:#D97706;box-shadow:0 7px 15px rgba(245,158,11,0.36),inset 0 1px 0 rgba(255,255,255,0.45);">
                            <i class="fa-solid fa-layer-group"></i>
                        </span>
                        <span class="chq-qa-label">Sheet-1 &amp; Sheet-2 Report</span>
                    </a>

                    <a href="{{ route('cheques.reports.pending-bills') }}" class="chq-qa-tile">
                        <span class="chq-qa-icon" style="background:linear-gradient(180deg,#F43F5E 0%,#DC2626 100%);border-bottom-color:#991B1B;box-shadow:0 7px 15px rgba(220,38,38,0.34),inset 0 1px 0 rgba(255,255,255,0.45);">
                            <i class="fa-solid fa-file-lines"></i>
                        </span>
                        <span class="chq-qa-label">Pending Bills ({{ $kpis['pending_bills_count'] ?? 0 }})</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Payment Trend (Bill Amount vs Net Payable) -->
        <div class="chq-section-card">
            <div class="chq-section-bar">
                <div class="chq-tab-wrap">
                    <div class="chq-tab-pill is-blue">
                        <i class="fa-solid fa-chart-column"></i>
                        <span>Payment Trend (Bill Amount)</span>
                    </div>
                    <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                    </svg>
                </div>
            </div>
            <div class="chq-card-body" style="padding-bottom:10px;">
                @php
                    $netTrendVals = $trendNetPayables ?? $trendChequeAmounts;
                    $maxChartVal = max(1, max($trendChequeAmounts ?: [0]), max($netTrendVals ?: [0]));
                    $barCount = max(1, count($trendLabels));
                    $svgW = 600;
                    $svgH = 160;
                    $padL = 54;
                    $padB = 26;
                    $padT = 22;
                    $plotW = $svgW - $padL - 18;
                    $plotH = $svgH - $padB - $padT;
                    $slotW = $plotW / $barCount;
                    $netLinePoints = [];
                @endphp

                <div style="width:100%;overflow-x:auto;">
                    <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" style="width:100%;height:152px;display:block;">
                        <defs>
                            <linearGradient id="chqBarGrad" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#3b82f6"/>
                                <stop offset="100%" stop-color="#1d4ed8"/>
                            </linearGradient>
                        </defs>

                        @for($g = 0; $g <= 4; $g++)
                            @php
                                $gy = $padT + ($plotH * $g / 4);
                                $gVal = $maxChartVal * (4 - $g) / 4;
                            @endphp
                            <line x1="{{ $padL }}" y1="{{ $gy }}" x2="{{ $svgW - 14 }}" y2="{{ $gy }}" stroke="#e2e8f0" stroke-dasharray="3,3" />
                            <text x="{{ $padL - 8 }}" y="{{ $gy + 4 }}" text-anchor="end" font-size="10" fill="#64748b" font-weight="600">{{ $gVal >= 1000 ? round($gVal / 1000, 1) . 'k' : round($gVal) }}</text>
                        @endfor

                        @foreach($trendLabels as $idx => $lbl)
                            @php
                                $val = (float) ($trendChequeAmounts[$idx] ?? 0);
                                $netVal = (float) ($netTrendVals[$idx] ?? 0);
                                $barW = min(54, max(22, $slotW * 0.44));
                                $barX = $padL + ($idx * $slotW) + (($slotW - $barW) / 2);
                                $barH = $maxChartVal > 0 ? (($val / $maxChartVal) * $plotH) : 0;
                                $barY = $padT + $plotH - $barH;
                                $cx = $padL + ($idx * $slotW) + ($slotW / 2);
                                $netY = $padT + $plotH - ($maxChartVal > 0 ? (($netVal / $maxChartVal) * $plotH) : 0);
                                $netLinePoints[] = round($cx, 1) . ',' . round($netY, 1);
                            @endphp

                            <rect x="{{ $barX }}" y="{{ $barY }}" width="{{ $barW }}" height="{{ max(3, $barH) }}" rx="4" fill="url(#chqBarGrad)" />
                            <text x="{{ $cx }}" y="{{ max(12, $barY - 5) }}" text-anchor="middle" font-size="9.5" fill="#1e3a8a" font-weight="800">
                                Rs. {{ $val >= 1000 ? number_format($val / 1000, 1) . 'k' : number_format($val, 0) }}
                            </text>
                            <text x="{{ $cx }}" y="{{ $svgH - 8 }}" text-anchor="middle" font-size="10.5" fill="#334155" font-weight="700">{{ $lbl }}</text>
                        @endforeach

                        @if(count($netLinePoints) > 1)
                            <polyline fill="none" stroke="#f59e0b" stroke-width="2.5" points="{{ implode(' ', $netLinePoints) }}" />
                        @endif
                        @foreach($netLinePoints as $pt)
                            @php [$px, $py] = explode(',', $pt); @endphp
                            <circle cx="{{ $px }}" cy="{{ $py }}" r="4.5" fill="#ffffff" stroke="#f59e0b" stroke-width="2.5" />
                        @endforeach
                    </svg>
                </div>

                <div style="display:flex;align-items:center;justify-content:center;gap:20px;margin-top:6px;font-size:11.5px;font-weight:700;">
                    <span style="display:inline-flex;align-items:center;gap:6px;color:#1d4ed8;">
                        <span style="width:12px;height:12px;border-radius:3px;background:#2563eb;display:inline-block;"></span>
                        Bill Amount
                    </span>
                    <span style="display:inline-flex;align-items:center;gap:6px;color:#d97706;">
                        <span style="width:14px;height:3px;background:#f59e0b;display:inline-block;position:relative;"></span>
                        Net Payable
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 3: Recent Cheque Entries (Lock PDF Separated Table) + Advance Payment Summary (Purple Curved Tab) -->
    <div class="chq-dash-split-75">
        <!-- Recent Cheque Entries -->
        <div class="chq-section-card">
            <div class="chq-section-bar">
                <div class="chq-tab-wrap">
                    <div class="chq-tab-pill is-blue">
                        <i class="fa-solid fa-clipboard-list"></i>
                        <span>Recent Cheque Entries</span>
                    </div>
                    <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                    </svg>
                </div>
                <a href="{{ route('cheques.list') }}" style="background:#FFFFFF;border:1.5px solid #9DC0EC;color:#0866D9;font-size:12px;font-weight:800;padding:4px 12px;border-radius:8px;text-decoration:none;">
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px] mr-1"></i>View All
                </a>
            </div>
            <div class="chq-card-body">
                <div class="tr-table-wrap">
                    <table class="chq-table-navy">
                        <thead>
                            <tr>
                                <th style="width:66px;white-space:nowrap;">Sr. No.</th>
                                <th>Batch No.</th>
                                <th>Cost Centre</th>
                                <th>Department Name</th>
                                <th>Entry Date</th>
                                <th>Cheques</th>
                                <th>Net Payable</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentBatches as $idx => $b)
                                @php $s = $b->sheetSummary('department_copy'); @endphp
                                <tr>
                                    <td class="font-bold text-slate-600">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                    <td class="font-extrabold">
                                        <a href="{{ route('cheques.batch.edit', $b) }}" style="color:#0866D9;text-decoration:none;">{{ $b->batch_no }}</a>
                                    </td>
                                    <td class="font-semibold text-slate-700">{{ $b->cost_center ?: '-' }}</td>
                                    <td class="font-bold text-[#0B2863]">{{ $b->department_name ?: ($b->department?->name ?? '-') }}</td>
                                    <td class="text-slate-600">{{ $b->entry_date?->format('d-m-Y') }}</td>
                                    <td class="font-extrabold">{{ str_pad((string) $s['count'], 2, '0', STR_PAD_LEFT) }}</td>
                                    <td class="chq-net-cell">Rs. {{ number_format($s['netPayable'], 0) }}</td>
                                    <td>
                                        @if(in_array($b->status, ['saved', 'completed', null], true))
                                            <span style="display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:9999px;background:#dcfce7;color:#166534;font-size:11px;font-weight:800;">
                                                <i class="fa-solid fa-check"></i> Completed
                                            </span>
                                        @else
                                            <span style="display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:9999px;background:#dbeafe;color:#1e40af;font-size:11px;font-weight:800;">
                                                <i class="fa-solid fa-spinner"></i> In Process
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" style="padding:28px;color:#64748b;font-weight:600;">No cheque batches created yet. Click <strong>New Cheque Entry</strong> to begin.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Advance Payment Summary (Purple Curved Tab) -->
        <div class="chq-section-card is-purple" style="display:flex;flex-direction:column;">
            <div class="chq-section-bar-purple">
                <div class="chq-tab-wrap">
                    <div class="chq-tab-pill is-purple">
                        <span class="chq-tab-ico"><i class="fa-solid fa-wallet"></i></span>
                        <span>Advance Payment Summary</span>
                    </div>
                    <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#7C3AED" />
                    </svg>
                </div>
            </div>
            <div class="chq-card-body" style="display:flex;flex-direction:column;gap:12px;justify-content:center;flex:1;">
                <div class="chq-adv-row" style="background:#eff6ff;border-color:#bfdbfe;">
                    <span class="chq-adv-label-wrap" style="color:#1e3a8a;">
                        <span class="chq-adv-ico" style="color:#0866D9;"><i class="fa-solid fa-pen-to-square"></i></span>
                        <span>Total Advance Payment</span>
                    </span>
                    <span style="font-weight:900;color:#0f172a;font-size:15.5px;">Rs. {{ number_format(round($advanceData['total_debit'], 0, PHP_ROUND_HALF_UP), 0) }}</span>
                </div>
                <div class="chq-adv-row" style="background:#ecfdf5;border-color:#a7f3d0;">
                    <span class="chq-adv-label-wrap" style="color:#065f46;">
                        <span class="chq-adv-ico" style="color:#059669;"><i class="fa-solid fa-file-invoice-dollar"></i></span>
                        <span>Adjusted in Cheque(s)</span>
                    </span>
                    <span style="font-weight:900;color:#047857;font-size:15.5px;">Rs. {{ number_format(round($advanceData['total_credit'], 0, PHP_ROUND_HALF_UP), 0) }}</span>
                </div>
                <div class="chq-adv-row" style="background:#fef9c3;border-color:#fde047;">
                    <span class="chq-adv-label-wrap" style="color:#854d0e;">
                        <span class="chq-adv-ico" style="color:#D97706;"><i class="fa-solid fa-scale-balanced"></i></span>
                        <span>Remaining Advance Payment</span>
                    </span>
                    <span style="font-weight:900;color:#dc2626;font-size:16px;">Rs. {{ number_format(round($advanceData['net_advance'], 0, PHP_ROUND_HALF_UP), 0) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 4: Department Wise Summary (Net Payable) + Key Information -->
    <div class="chq-dash-split-75">
        <!-- Department Wise Summary -->
        <div class="chq-section-card">
            <div class="chq-section-bar">
                <div class="chq-tab-wrap">
                    <div class="chq-tab-pill is-blue">
                        <i class="fa-solid fa-building-columns"></i>
                        <span>Department Wise Summary (Net Payable)</span>
                    </div>
                    <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                    </svg>
                </div>
                <a href="{{ route('cheques.reports.summary') }}" style="background:#FFFFFF;border:1.5px solid #9DC0EC;color:#0866D9;font-size:12px;font-weight:800;padding:4px 12px;border-radius:8px;text-decoration:none;">
                    <i class="fa-solid fa-chart-pie text-[10px] mr-1"></i>Summary Report
                </a>
            </div>
            <div class="chq-card-body">
                <div class="tr-table-wrap">
                    <table class="chq-table-navy">
                        <thead>
                            <tr>
                                <th style="width:66px;white-space:nowrap;">Sr. No.</th>
                                <th>Cost Centre</th>
                                <th>Department Name</th>
                                <th>Batches</th>
                                <th>Cheques</th>
                                <th>Net Payable (Rs.)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $totBat = 0; $totChq = 0; $totNet = 0; @endphp
                            @forelse($departmentSummary as $idx => $ds)
                                @php
                                    $totBat += $ds['batch_count'];
                                    $totChq += $ds['cheques_count'];
                                    $totNet += $ds['net'];
                                @endphp
                                <tr>
                                    <td class="font-bold text-slate-600">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                    <td class="font-bold text-slate-700">{{ $ds['cost_center'] }}</td>
                                    <td class="font-extrabold text-[#0B2863]">{{ $ds['department_name'] }}</td>
                                    <td class="font-bold">{{ str_pad((string) $ds['batch_count'], 2, '0', STR_PAD_LEFT) }}</td>
                                    <td class="font-bold">{{ str_pad((string) $ds['cheques_count'], 2, '0', STR_PAD_LEFT) }}</td>
                                    <td class="chq-net-cell">Rs. {{ number_format($ds['net'], 0) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="padding:26px;color:#64748b;font-weight:600;">No department cheque summaries recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if(count($departmentSummary) > 0)
                            <tfoot>
                                <tr>
                                    <td colspan="3">Total</td>
                                    <td>{{ str_pad((string) $totBat, 2, '0', STR_PAD_LEFT) }}</td>
                                    <td>{{ str_pad((string) $totChq, 2, '0', STR_PAD_LEFT) }}</td>
                                    <td>Rs. {{ number_format($totNet, 0) }}</td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        <!-- Key Information -->
        <div class="chq-section-card">
            <div class="chq-section-bar">
                <div class="chq-tab-wrap">
                    <div class="chq-tab-pill is-blue">
                        <i class="fa-solid fa-circle-info"></i>
                        <span>Key Information</span>
                    </div>
                    <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                    </svg>
                </div>
            </div>
            <div class="chq-card-body" style="display:flex;flex-direction:column;gap:12px;font-size:13px;color:#334155;">
                <div style="display:flex;align-items:flex-start;gap:9px;">
                    <i class="fa-solid fa-circle-check text-emerald-600 mt-0.5 text-sm"></i>
                    <span><strong>Online Payment (Cheque Fee)</strong> is calculated at <strong>Rs. 100</strong> per cheque across all Department Copy (Sheet-1) entries.</span>
                </div>
                <div style="display:flex;align-items:flex-start;gap:9px;">
                    <i class="fa-solid fa-circle-check text-emerald-600 mt-0.5 text-sm"></i>
                    <span><strong>Advance Payment</strong> is auto-fetched dynamically from the Advance Payment Ledger (Total Debit &minus; Total Credit).</span>
                </div>
                <div style="display:flex;align-items:flex-start;gap:9px;">
                    <i class="fa-solid fa-circle-check text-emerald-600 mt-0.5 text-sm"></i>
                    <span><strong>Balance Amount =</strong> Net Payable (Department Copy Sheet-1) &minus; Remaining Advance Payment.</span>
                </div>
                <div style="display:flex;align-items:flex-start;gap:9px;">
                    <i class="fa-solid fa-circle-check text-emerald-600 mt-0.5 text-sm"></i>
                    <span><strong>Two-Sheet System:</strong> Sheet-1 (<strong>Department Copy</strong>) and Sheet-2 (<strong>Office Record</strong>) can be imported &amp; edited independently.</span>
                </div>
            </div>
        </div>
    </div>
@endcomponent
