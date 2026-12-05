<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configured Companies Cards</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 10mm;
        }
        * {
            box-sizing: border-box;
        }
        html, body {
            margin: 0;
            padding: 0;
            background: #ecf2f8;
            font-family: 'Plus Jakarta Sans', 'Inter', Arial, Helvetica, sans-serif;
            color: #0e2443;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .cmp-pdf-page {
            width: 100%;
            padding: 4px;
        }
        .cmp-pdf-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 2px solid #0e2443;
        }
        .cmp-pdf-title {
            font-size: 18px;
            font-weight: 800;
            color: #0e2443;
            margin: 0;
        }
        .cmp-pdf-sub {
            font-size: 11px;
            color: #5b6b82;
            font-weight: 600;
            margin-top: 2px;
        }
        .cmp-cards-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }
        .cmp-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 14px;
            padding: 15px 15px 13px;
            box-shadow: 0 3px 10px rgba(14, 36, 67, 0.05);
            display: flex;
            flex-direction: column;
            gap: 10px;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .cmp-border-blue { border-bottom: 3.5px solid #1f62d6; }
        .cmp-border-navy { border-bottom: 3.5px solid #0e2443; }
        .cmp-border-teal { border-bottom: 3.5px solid #0d9488; }
        .cmp-border-indigo { border-bottom: 3.5px solid #4f46e5; }
        .cmp-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }
        .cmp-card-id-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }
        .cmp-avatar {
            width: 34px;
            height: 34px;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 800;
            color: #ffffff;
            flex-shrink: 0;
            letter-spacing: 0.03em;
        }
        .cmp-card-name {
            font-size: 0.95rem;
            font-weight: 800;
            color: #0e2443;
            line-height: 1.25;
            margin: 0;
            word-break: break-word;
        }
        .cmp-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 9999px;
            font-size: 0.68rem;
            font-weight: 700;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .cmp-pill-default { background: #e8f1ff; color: #1f62d6; }
        .cmp-pill-active { background: #dcfce7; color: #15803d; }
        .cmp-pill-inactive { background: #fee2e2; color: #b91c1c; }
        .cmp-pill-dot { width: 5px; height: 5px; border-radius: 9999px; }
        .cmp-kv-row {
            font-size: 0.76rem;
            line-height: 1.45;
            color: #334155;
            word-break: break-word;
        }
        .cmp-kv-label {
            font-weight: 400;
            color: #475569;
        }
        .cmp-kv-val {
            font-weight: 600;
            color: #0e2443;
        }
        .cmp-section-heading {
            font-size: 0.76rem;
            font-weight: 800;
            color: #0e2443;
            margin-bottom: 4px;
        }
        .cmp-info-box {
            background: #f1f6fb;
            border: 1px solid #dce5f0;
            border-radius: 9px;
            padding: 8px 11px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
    </style>
</head>
<body>
    <div class="cmp-pdf-page">
        <div class="cmp-pdf-header">
            <div>
                <h1 class="cmp-pdf-title">Configured Companies</h1>
                <div class="cmp-pdf-sub">Bidding Companies &amp; Supplier Profiles Directory</div>
            </div>
            <div style="text-align: right; font-size: 10.5px; color: #475569; font-weight: 600;">
                <div>Total Companies: {{ $companies->count() }}</div>
                <div>Generated: {{ now()->format('d M, Y h:i A') }}</div>
            </div>
        </div>

        @php
            $accentCycle = ['cmp-border-blue', 'cmp-border-navy', 'cmp-border-teal', 'cmp-border-indigo'];
            $avatarColors = ['#1f62d6', '#7c3aed', '#0d9488', '#132c52', '#2563eb', '#059669'];
        @endphp

        <div class="cmp-cards-grid">
            @foreach($companies as $idx => $comp)
                @php
                    $words = preg_split('/[\s\-\/]+/', trim((string) $comp->company_name), -1, PREG_SPLIT_NO_EMPTY);
                    $initials = '';
                    foreach (array_slice($words, 0, 2) as $w) {
                        $initials .= strtoupper(mb_substr($w, 0, 1));
                    }
                    if ($initials === '') $initials = 'CO';
                    $borderCls = $accentCycle[$idx % count($accentCycle)];
                    $avatarBg = $avatarColors[$idx % count($avatarColors)];
                    $isInactive = strtolower((string) ($comp->status ?? 'active')) === 'inactive';
                @endphp
                <div class="cmp-card {{ $borderCls }}">
                    <div class="cmp-card-top">
                        <div class="cmp-card-id-wrap">
                            <div class="cmp-avatar" style="background-color: {{ $avatarBg }};">{{ $initials }}</div>
                            <h3 class="cmp-card-name">{{ $comp->company_name }}</h3>
                        </div>

                        @if($comp->is_default)
                            <span class="cmp-status-pill cmp-pill-default">
                                <span class="cmp-pill-dot" style="background: #1f62d6;"></span>
                                Primary Default
                            </span>
                        @elseif($isInactive)
                            <span class="cmp-status-pill cmp-pill-inactive">
                                <span class="cmp-pill-dot" style="background: #dc2626;"></span>
                                Inactive
                            </span>
                        @else
                            <span class="cmp-status-pill cmp-pill-active">
                                <span class="cmp-pill-dot" style="background: #16a34a;"></span>
                                Active
                            </span>
                        @endif
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 2px;">
                        <div class="cmp-kv-row">
                            <span class="cmp-kv-label">Contact No:</span>
                            <span class="cmp-kv-val">{{ $comp->contact_number ?: '-' }}</span>
                        </div>
                        <div class="cmp-kv-row">
                            <span class="cmp-kv-label">Email:</span>
                            <span class="cmp-kv-val">{{ $comp->email ?: '-' }}</span>
                        </div>
                    </div>

                    <div>
                        <div class="cmp-section-heading">FBR Registrations and Vendor Details:</div>
                        <div class="cmp-info-box">
                            <div class="cmp-kv-row"><span class="cmp-kv-label">NTN:</span> <span class="cmp-kv-val">{{ $comp->ntn ?: '-' }}</span></div>
                            <div class="cmp-kv-row"><span class="cmp-kv-label">GST:</span> <span class="cmp-kv-val">{{ $comp->gst ?: '-' }}</span></div>
                            <div class="cmp-kv-row"><span class="cmp-kv-label">SST:</span> <span class="cmp-kv-val">{{ $comp->sst ?: '-' }}</span></div>
                            <div class="cmp-kv-row"><span class="cmp-kv-label">Vendor AGPR:</span> <span class="cmp-kv-val">{{ $comp->vendor_no ?: '-' }}</span></div>
                            <div class="cmp-kv-row"><span class="cmp-kv-label">Vendor AG Sindh:</span> <span class="cmp-kv-val">{{ $comp->vendor_ag_sindh ?: '-' }}</span></div>
                        </div>
                    </div>

                    <div>
                        <div class="cmp-section-heading">Office / Business Address:</div>
                        <div class="cmp-info-box">
                            <div class="cmp-kv-row"><span class="cmp-kv-val" style="font-weight: 500;">{{ $comp->address ?: '-' }}</span></div>
                        </div>
                    </div>

                    <div>
                        <div class="cmp-section-heading">Bank Account Details:</div>
                        <div class="cmp-info-box">
                            <div class="cmp-kv-row"><span class="cmp-kv-label">Account Title:</span> <span class="cmp-kv-val">{{ $comp->account_title ?: '-' }}</span></div>
                            <div class="cmp-kv-row">
                                <span class="cmp-kv-label">Bank &amp; Branch:</span>
                                <span class="cmp-kv-val">
                                    @if($comp->bank_name || $comp->bank_branch_code)
                                        {{ $comp->bank_name ?: '' }}{{ $comp->bank_branch_code ? ($comp->bank_name ? ' (Br. ' . $comp->bank_branch_code . ')' : 'Br. ' . $comp->bank_branch_code) : '' }}
                                    @else
                                        -
                                    @endif
                                </span>
                            </div>
                            <div class="cmp-kv-row"><span class="cmp-kv-label">Account No:</span> <span class="cmp-kv-val">{{ $comp->account_no ?: '-' }}</span></div>
                            <div class="cmp-kv-row"><span class="cmp-kv-label">IBAN:</span> <span class="cmp-kv-val">{{ $comp->iban ?: '-' }}</span></div>
                            <div class="cmp-kv-row"><span class="cmp-kv-label">CNIC:</span> <span class="cmp-kv-val">{{ $comp->cnic ?: '-' }}</span></div>
                            @if($comp->ddo_code)
                                <div class="cmp-kv-row"><span class="cmp-kv-label">DDO Code:</span> <span class="cmp-kv-val">{{ $comp->ddo_code }}</span></div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
