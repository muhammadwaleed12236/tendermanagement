<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @php
        $closing = $epad->displayClosingDate();
        $awardDate = $epad->displayAwardDate();
        $loiDate = $epad->letter_of_intent_date ? \Carbon\Carbon::parse($epad->letter_of_intent_date)->timezone('Asia/Karachi') : null;
        $createdAt = $epad->created_at ? $epad->created_at->copy()->timezone('Asia/Karachi') : null;
        $updatedAt = $epad->updated_at ? $epad->updated_at->copy()->timezone('Asia/Karachi') : null;
        $printedBy = auth()->user()?->name ?? 'Authorized User';
        $printedAt = now('Asia/Karachi')->format('d-M-Y h:i A');
    @endphp

    <style>
        .eps-page,
        .eps-page * {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .eps-page {
            background: #F4F7FB;
            min-height: calc(100vh - 64px);
            padding: 18px 20px 36px;
        }
        .eps-shell {
            max-width: 1160px;
            margin: 0 auto;
            background: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
        }

        /* Master Layered Blue-Wave Banner */
        .eps-banner {
            position: relative;
            overflow: hidden;
            background: linear-gradient(105deg, #003A9B 0%, #0052B4 58%, #0284C7 100%);
            padding: 14px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .eps-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            width: 360px;
            opacity: 0.35;
            pointer-events: none;
        }
        .eps-banner-left {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 2;
        }
        .eps-banner-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.16);
            border: 1.5px solid rgba(255, 255, 255, 0.42);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .eps-banner-title {
            margin: 0;
            font-size: 21px;
            font-weight: 800;
            color: #FFFFFF;
            line-height: 1.2;
        }
        .eps-banner-sub {
            margin: 2px 0 0;
            font-size: 12px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.88);
        }
        .eps-ref-pill {
            position: relative;
            z-index: 2;
            padding: 7px 14px;
            border-radius: 8px;
            background: rgba(2, 27, 74, 0.45);
            border: 1.5px solid rgba(255, 255, 255, 0.38);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .eps-body {
            padding: 16px 18px 20px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        /* Curved Tab Card */
        .eps-card {
            border: 1.5px solid #BFDBFE;
            border-radius: 11px;
            background: #FFFFFF;
            overflow: hidden;
        }
        .eps-card-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            background: #EFF5FF;
            border-bottom: 1.5px solid #BFDBFE;
            min-height: 36px;
            padding-right: 12px;
        }
        .eps-card-tab {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
            padding: 7px 26px 7px 14px;
            border-bottom-right-radius: 24px;
        }

        /* Procurement Strip */
        .eps-proc-strip {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            padding: 12px 14px;
            gap: 12px;
        }
        .eps-proc-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-right: 10px;
            border-right: 1px solid #E2E8F0;
        }
        .eps-proc-item:last-child { border-right: none; padding-right: 0; }
        .eps-proc-ico {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            color: #0052B4;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .eps-proc-lbl { font-size: 11px; font-weight: 600; color: #64748B; }
        .eps-proc-val { font-size: 13.5px; font-weight: 800; color: #0F172A; line-height: 1.25; }

        /* 2-Column Grids */
        .eps-two-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .eps-kv-table {
            width: 100%;
            border-collapse: collapse;
        }
        .eps-kv-table tr {
            border-bottom: 1px solid #E2E8F0;
        }
        .eps-kv-table tr:last-child { border-bottom: none; }
        .eps-kv-table td {
            padding: 9px 12px;
            font-size: 12.5px;
            vertical-align: middle;
        }
        .eps-kv-key {
            width: 175px;
            font-weight: 700;
            color: #0F172A;
            white-space: nowrap;
        }
        .eps-kv-colon {
            width: 16px;
            font-weight: 700;
            color: #475569;
            text-align: center;
        }
        .eps-kv-val {
            font-weight: 600;
            color: #0F172A;
            line-height: 1.4;
        }
        .eps-award-rows { background: #F4FBF6; }

        /* Status Pill */
        .eps-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 11px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            white-space: nowrap;
        }
        .eps-st-accepted { background: #DCFCE7; color: #166534; border: 1px solid #86EFAC; }
        .eps-st-pending { background: #FEF3C7; color: #B45309; border: 1px solid #FDE68A; }
        .eps-st-rejected { background: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA; }
        .eps-st-draft { background: #EEF2FF; color: #3730A3; border: 1px solid #C7D2FE; }

        /* Attached Documents Table */
        .eps-doc-wrap { padding: 12px 14px; overflow-x: auto; }
        .eps-doc-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #CBD5E1;
            min-width: 720px;
        }
        .eps-doc-table th {
            background: #E3F2FD;
            color: #111827;
            font-size: 12px;
            font-weight: 700;
            padding: 8px 10px;
            border: 1px solid #CBD5E1;
            text-align: left;
        }
        .eps-doc-table td {
            background: #FFFFFF;
            padding: 8px 10px;
            border: 1px solid #CBD5E1;
            font-size: 12.5px;
            color: #111827;
            vertical-align: middle;
        }
        .eps-doc-badge {
            display: inline-flex;
            padding: 2px 5px;
            border-radius: 4px;
            font-size: 9.5px;
            font-weight: 800;
            color: #FFFFFF;
            margin-right: 6px;
        }
        .eps-doc-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            height: 27px;
            padding: 0 11px;
            border-radius: 6px;
            border: 1px solid #CBD5E1;
            background: #F8FAFC;
            color: #0B5ED7;
            font-size: 11.5px;
            font-weight: 700;
            text-decoration: none;
        }
        .eps-doc-btn:hover { background: #EFF6FF; border-color: #93C5FD; }

        /* Remarks */
        .eps-remarks-box {
            padding: 12px 14px;
            font-size: 12.5px;
            color: #1E293B;
            line-height: 1.5;
            min-height: 78px;
        }

        /* Footer */
        .eps-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            padding-top: 4px;
        }
        .eps-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 37px;
            padding: 0 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }
        .eps-btn-back { background: #FFFFFF; border: 1.5px solid #CBD5E1; color: #0F172A; }
        .eps-btn-edit {
            background: linear-gradient(180deg, #1E6BE3 0%, #0052B4 100%);
            border: none;
            color: #FFFFFF;
            box-shadow: 0 3px 10px rgba(0, 82, 180, 0.22);
        }
        .eps-btn-print { background: #FFFFFF; border: 1.5px solid #CBD5E1; color: #0F172A; }
        .eps-btn-pdf { background: #FEF2F2; border: 1.5px solid #FCA5A5; color: #B91C1C; }

        .eps-print-meta { display: none; }

        @page { size: A4 portrait; margin: 12mm; }
        @media print {
            nav, header, .no-print, .eps-footer { display: none !important; }
            .eps-page { background: #FFFFFF !important; padding: 0 !important; min-height: auto !important; }
            .eps-shell { max-width: 100% !important; box-shadow: none !important; border: 1px solid #CBD5E1 !important; }
            .eps-print-meta {
                display: flex !important;
                justify-content: space-between;
                font-size: 10.5px;
                color: #475569;
                padding: 8px 14px;
                border-bottom: 1px solid #CBD5E1;
                background: #F8FAFC;
            }
            * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        }

        @media (max-width: 900px) {
            .eps-proc-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .eps-proc-item { border-right: none; }
            .eps-two-col { grid-template-columns: 1fr; }
        }
    </style>

    <div class="eps-page">
        <div class="eps-shell">

            <!-- Master Layered Blue-Wave Banner -->
            <div class="eps-banner">
                <svg class="eps-banner-wave" viewBox="0 0 400 110" preserveAspectRatio="none">
                    <path d="M90,110 C170,40 250,95 400,15 L400,110 Z" fill="#38BDF8" opacity="0.45"/>
                    <path d="M160,110 C240,55 310,85 400,35 L400,110 Z" fill="#FFFFFF" opacity="0.22"/>
                </svg>
                <div class="eps-banner-left">
                    <div class="eps-banner-icon">
                        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="eps-banner-title">e-PADS Record Details</h1>
                        <p class="eps-banner-sub">Complete procurement, bid and award information</p>
                    </div>
                </div>
                <div class="eps-ref-pill">
                    e-PADS Ref. / Bid ID: {{ $epad->displayRefNo() }}
                </div>
            </div>

            <!-- Print-Only Meta Header (A4 requirement: print date + user) -->
            <div class="eps-print-meta">
                <span><strong>Print Date:</strong> {{ $printedAt }} (PKT)</span>
                <span><strong>Printed By:</strong> {{ $printedBy }}</span>
            </div>

            <div class="eps-body">
                @if(session('success'))
                    <div class="no-print" style="padding:10px 14px; border-radius:8px; background:#ECFDF5; border:1px solid #86EFAC; color:#166534; font-size:12.5px; font-weight:600;">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Section 1: Procurement Details -->
                <div class="eps-card">
                    <div class="eps-card-bar">
                        <div class="eps-card-tab">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/></svg>
                            <span>Procurement Details</span>
                        </div>
                        <div>
                            @if($epad->isDraft())
                                <span class="eps-status-pill eps-st-draft">Draft</span>
                            @elseif($epad->isAccepted())
                                <span class="eps-status-pill eps-st-accepted">&#10003; Accepted / Awarded</span>
                            @elseif($epad->isRejected())
                                <span class="eps-status-pill eps-st-rejected">&#10005; Rejected / Disqualified</span>
                            @else
                                <span class="eps-status-pill eps-st-pending">Under Evaluation / Pending</span>
                            @endif
                        </div>
                    </div>

                    <div class="eps-proc-strip">
                        <div class="eps-proc-item">
                            <div class="eps-proc-ico">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <div class="eps-proc-lbl">Vendor Name</div>
                                <div class="eps-proc-val">{{ $epad->vendor_name }}</div>
                            </div>
                        </div>

                        <div class="eps-proc-item">
                            <div class="eps-proc-ico">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1"/></svg>
                            </div>
                            <div>
                                <div class="eps-proc-lbl">Department Name</div>
                                <div class="eps-proc-val">{{ $epad->department?->name ?: '—' }}</div>
                            </div>
                        </div>

                        <div class="eps-proc-item">
                            <div class="eps-proc-ico">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2L2 7l10 5 10-5-10-5zM2 12l10 5 10-5M2 17l10 5 10-5"/></svg>
                            </div>
                            <div>
                                <div class="eps-proc-lbl">Procurement Type &amp; Method</div>
                                <div class="eps-proc-val">
                                    {{ $epad->category ?: '—' }}
                                    @if(!empty($epad->procurement_method) && $epad->procurement_method !== $epad->category)
                                        <span style="font-size:11.5px; font-weight:600; color:#475569;">({{ $epad->procurement_method }})</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="eps-proc-item">
                            <div class="eps-proc-ico">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <div>
                                <div class="eps-proc-lbl">e-PADS Reference / Bid ID</div>
                                <div class="eps-proc-val">{{ $epad->displayRefNo() }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Bid Information + Award Details -->
                <div class="eps-two-col">
                    <div class="eps-card">
                        <div class="eps-card-bar">
                            <div class="eps-card-tab">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2"/></svg>
                                <span>Bid Information</span>
                            </div>
                        </div>
                        <table class="eps-kv-table">
                            <tr>
                                <td class="eps-kv-key">Items / Work Description</td>
                                <td class="eps-kv-colon">:</td>
                                <td class="eps-kv-val">{{ $epad->items_description ?: '—' }}</td>
                            </tr>
                            <tr>
                                <td class="eps-kv-key">Closing Date &amp; Time</td>
                                <td class="eps-kv-colon">:</td>
                                <td class="eps-kv-val">{{ $closing ? $closing->format('d-M-Y h:i A') : '—' }}</td>
                            </tr>
                            <tr>
                                <td class="eps-kv-key">Bid Amount (PKR)</td>
                                <td class="eps-kv-colon">:</td>
                                <td class="eps-kv-val" style="font-weight:800;">PKR &nbsp;{{ number_format((float)($epad->budget ?? 0), 0) }}</td>
                            </tr>
                            <tr>
                                <td class="eps-kv-key">Bid Status</td>
                                <td class="eps-kv-colon">:</td>
                                <td class="eps-kv-val">
                                    @if($epad->isDraft())
                                        <span class="eps-status-pill eps-st-draft">Draft</span>
                                    @elseif($epad->isAccepted())
                                        <span class="eps-status-pill eps-st-accepted">&#10003; Accepted / Awarded</span>
                                    @elseif($epad->isRejected())
                                        <span class="eps-status-pill eps-st-rejected">&#10005; Rejected / Disqualified</span>
                                    @else
                                        <span class="eps-status-pill eps-st-pending">Under Evaluation / Pending</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div class="eps-card">
                        <div class="eps-card-bar">
                            <div class="eps-card-tab">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-5-9a5 5 0 0010 0V5H7v7z"/></svg>
                                <span>Award Details</span>
                            </div>
                        </div>
                        @if($epad->isAccepted())
                            <table class="eps-kv-table eps-award-rows">
                                <tr>
                                    <td class="eps-kv-key">Award Date</td>
                                    <td class="eps-kv-colon">:</td>
                                    <td class="eps-kv-val">{{ $awardDate ? $awardDate->format('d-M-Y') : '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="eps-kv-key">Award Value (PKR)</td>
                                    <td class="eps-kv-colon">:</td>
                                    <td class="eps-kv-val" style="font-weight:800;">
                                        {{ $epad->awarded_amount !== null ? 'PKR ' . number_format((float)$epad->awarded_amount, 0) : '—' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="eps-kv-key">LOI Reference No.</td>
                                    <td class="eps-kv-colon">:</td>
                                    <td class="eps-kv-val">{{ $epad->letter_of_intent_ref ?: '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="eps-kv-key">LOI Issue Date</td>
                                    <td class="eps-kv-colon">:</td>
                                    <td class="eps-kv-val">{{ $loiDate ? $loiDate->format('d-M-Y') : '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="eps-kv-key">Contract / Work Order No.</td>
                                    <td class="eps-kv-colon">:</td>
                                    <td class="eps-kv-val">{{ $epad->displayContractOrWorkOrder() ?: '—' }}</td>
                                </tr>
                            </table>
                        @else
                            <div style="padding:36px 18px; text-align:center; color:#64748B; font-size:13px; font-weight:600; background:#F8FAFC; height:100%; display:flex; align-items:center; justify-content:center;">
                                Not Awarded Yet
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Section 3: Attached Documents -->
                <div class="eps-card">
                    <div class="eps-card-bar">
                        <div class="eps-card-tab">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                            <span>Attached Documents</span>
                        </div>
                    </div>
                    <div class="eps-doc-wrap">
                        <table class="eps-doc-table">
                            <thead>
                                <tr>
                                    <th style="width:42px; text-align:center;">#</th>
                                    <th>Document Title</th>
                                    <th>File Name</th>
                                    <th style="width:85px; text-align:center;">File Type</th>
                                    <th style="width:95px; text-align:center;">File Size</th>
                                    <th style="width:165px; text-align:center;">Uploaded On</th>
                                    <th class="no-print" style="width:190px; text-align:center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($epad->attachments as $idx => $att)
                                    @php
                                        $ext = strtoupper($att->file_type ?: 'PDF');
                                        $bg = $ext === 'ZIP' ? '#D97706' : (in_array($ext, ['DOC', 'DOCX']) ? '#2563EB' : '#DC2626');
                                        $upAt = $att->created_at ? $att->created_at->copy()->timezone('Asia/Karachi')->format('d-M-Y h:i A') : '—';
                                    @endphp
                                    <tr>
                                        <td style="text-align:center; font-weight:700;">{{ $idx + 1 }}</td>
                                        <td style="font-weight:700;">{{ $att->title }}</td>
                                        <td>
                                            <span class="eps-doc-badge" style="background:{{ $bg }};">{{ $ext }}</span>
                                            <a href="{{ route('epads.attachments.view', [$epad, $att]) }}" target="_blank"
                                               style="color:#0B5ED7; font-weight:600; text-decoration:underline;">{{ $att->file_name }}</a>
                                        </td>
                                        <td style="text-align:center; font-weight:600;">{{ $ext }}</td>
                                        <td style="text-align:center; font-weight:600;">{{ $att->formatted_size }}</td>
                                        <td style="text-align:center;">{{ $upAt }}</td>
                                        <td class="no-print" style="text-align:center;">
                                            <div style="display:inline-flex; gap:6px;">
                                                <a href="{{ route('epads.attachments.view', [$epad, $att]) }}" target="_blank" class="eps-doc-btn">View</a>
                                                <a href="{{ route('epads.attachments.download', [$epad, $att]) }}" class="eps-doc-btn">Download</a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" style="text-align:center; padding:16px; color:#64748B; font-weight:600;">
                                            No documents attached
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Section 4: Remarks + Record Information -->
                <div class="eps-two-col">
                    <div class="eps-card">
                        <div class="eps-card-bar">
                            <div class="eps-card-tab">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                                <span>Remarks</span>
                            </div>
                        </div>
                        <div class="eps-remarks-box">
                            {{ $epad->remarks ?: 'No remarks recorded.' }}
                        </div>
                    </div>

                    <div class="eps-card">
                        <div class="eps-card-bar">
                            <div class="eps-card-tab">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 16v-4M12 8h.01"/></svg>
                                <span>Record Information</span>
                            </div>
                        </div>
                        <table class="eps-kv-table">
                            <tr>
                                <td class="eps-kv-key">Created On</td>
                                <td class="eps-kv-colon">:</td>
                                <td class="eps-kv-val">{{ $createdAt ? $createdAt->format('d-M-Y h:i A') : '—' }}</td>
                            </tr>
                            <tr>
                                <td class="eps-kv-key">Created By</td>
                                <td class="eps-kv-colon">:</td>
                                <td class="eps-kv-val">{{ $epad->creator?->name ?: 'System' }}</td>
                            </tr>
                            <tr>
                                <td class="eps-kv-key">Last Updated On</td>
                                <td class="eps-kv-colon">:</td>
                                <td class="eps-kv-val">{{ $updatedAt ? $updatedAt->format('d-M-Y h:i A') : '—' }}</td>
                            </tr>
                            <tr>
                                <td class="eps-kv-key">Updated By</td>
                                <td class="eps-kv-colon">:</td>
                                <td class="eps-kv-val">{{ $epad->updater?->name ?: ($epad->creator?->name ?: 'System') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Footer Action Buttons -->
                <div class="eps-footer no-print">
                    <a href="{{ $backUrl ?? route('epads.index') }}" class="eps-btn eps-btn-back">
                        <span>&larr; Back to List</span>
                    </a>

                    <div style="display:flex; align-items:center; gap:9px; flex-wrap:wrap;">
                        @if($canEdit)
                            <a href="{{ route('epads.edit', $epad) }}" class="eps-btn eps-btn-edit">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 113 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                <span>Edit Record</span>
                            </a>
                        @endif
                        <button type="button" class="eps-btn eps-btn-print" onclick="printEpadRecord(@js($epad->displayRefNo()))">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z"/></svg>
                            <span>Print</span>
                        </button>
                        <button type="button" class="eps-btn eps-btn-pdf" onclick="printEpadRecord(@js($epad->displayRefNo()))" title="Print / Save as {{ $epad->displayRefNo() }}.pdf">
                            <span>PDF</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        function printEpadRecord(refNo) {
            const prevTitle = document.title;
            document.title = refNo || 'e-PADS-Record';
            window.print();
            setTimeout(function () { document.title = prevTitle; }, 500);
        }
    </script>

    @if(request()->boolean('print'))
        <script>
            window.addEventListener('load', function () {
                setTimeout(function () { printEpadRecord(@js($epad->displayRefNo())); }, 250);
            });
        </script>
    @endif
</x-app-layout>
