<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .td-page,
        .td-page * {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .td-page {
            background: #F4F7FB;
            min-height: calc(100vh - 64px);
            padding: 18px 20px 36px;
        }
        .td-container {
            max-width: 1220px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* Master Banner */
        .td-banner {
            background: linear-gradient(90deg, #0052B4 0%, #0A69DB 65%, #1976D2 100%);
            border-radius: 14px;
            padding: 14px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 6px 18px rgba(0, 82, 180, 0.22);
        }
        .td-banner-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .td-banner-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #FFFFFF;
            color: #0866D9;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .td-banner-title {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            color: #FFFFFF;
            line-height: 1.2;
        }
        .td-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 36px;
            padding: 0 15px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.15s ease;
        }
        .td-back-btn:hover { background: rgba(255, 255, 255, 0.25); }

        /* Curved Tab Card */
        .td-card {
            background: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        }
        .td-card-strip {
            background: #EFF5FF;
            border-bottom: 1.5px solid #DBEAFE;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-right: 16px;
        }
        .td-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 28px 8px 16px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
            border-bottom-right-radius: 26px;
        }
        .td-tab-icon {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .td-card-body {
            padding: 16px 18px;
        }

        /* Section 1 Key-Value Grid */
        .td-info-cols {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px 28px;
        }
        @media (max-width: 860px) {
            .td-info-cols { grid-template-columns: 1fr; }
        }
        .td-kv-list {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }
        .td-kv-row {
            display: grid;
            grid-template-columns: 185px minmax(0, 1fr);
            gap: 10px;
            align-items: center;
        }
        @media (max-width: 540px) {
            .td-kv-row { grid-template-columns: 1fr; gap: 4px; }
        }
        .td-kv-label {
            font-size: 12.5px;
            font-weight: 700;
            color: #0B2863;
        }
        .td-kv-val {
            background: #F8FAFC;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            padding: 7px 11px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0F172A;
            line-height: 1.35;
        }
        .td-input,
        .td-select {
            width: 100%;
            height: 36px;
            background: #FFFFFF;
            border: 1px solid #C5DAF4;
            border-radius: 8px;
            padding: 0 11px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0F172A;
            outline: none;
        }
        .td-input:focus,
        .td-select:focus {
            border-color: #1565C0;
            box-shadow: 0 0 0 2px rgba(21, 101, 192, 0.14);
        }
        .td-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' viewBox='0 0 24 24' stroke='%230B2863' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            padding-right: 30px;
            cursor: pointer;
        }
        .td-file-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            background: #FFFFFF;
            border: 1px solid #C5DAF4;
            border-radius: 8px;
            padding: 5px 10px;
            min-height: 36px;
        }
        .td-file-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 6px;
            background: #EFF6FF;
            border: 1px solid #93C5FD;
            color: #1D4ED8;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }
        .td-file-name {
            font-size: 11.5px;
            font-weight: 600;
            color: #1565C0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Bid Security Layout */
        .td-bs-grid {
            display: grid;
            grid-template-columns: 220px 245px minmax(0, 1fr) 210px;
            gap: 16px;
            align-items: stretch;
        }
        @media (max-width: 1060px) {
            .td-bs-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 620px) {
            .td-bs-grid { grid-template-columns: 1fr; }
        }
        .td-rate-box {
            display: flex;
            align-items: center;
            border: 1px solid #C5DAF4;
            border-radius: 8px;
            overflow: hidden;
            height: 36px;
            background: #FFFFFF;
        }
        .td-rate-box input {
            width: 100%;
            border: none !important;
            outline: none !important;
            padding: 0 10px;
            font-size: 13px;
            font-weight: 700;
            color: #0F172A;
        }
        .td-rate-unit {
            padding: 0 10px;
            height: 100%;
            display: flex;
            align-items: center;
            background: #F1F5F9;
            border-left: 1px solid #CBD5E1;
            font-size: 12.5px;
            font-weight: 700;
            color: #334155;
        }
        .td-info-note {
            margin-top: 8px;
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            border-radius: 8px;
            padding: 8px 10px;
            font-size: 11px;
            font-weight: 600;
            color: #1E40AF;
            line-height: 1.35;
        }
        .td-calc-green-box {
            background: #ECFDF5;
            border: 1.5px solid #86EFAC;
            border-radius: 10px;
            padding: 12px 14px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .td-calc-title {
            font-size: 12px;
            font-weight: 700;
            color: #166534;
        }
        .td-calc-amount {
            font-size: 23px;
            font-weight: 800;
            color: #15803D;
            margin: 4px 0 2px;
        }
        .td-calc-sub {
            font-size: 11.5px;
            font-weight: 600;
            color: #166534;
        }
        .td-field-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #0B2863;
            margin-bottom: 4px;
        }
        .td-req { color: #DC2626; }
        .td-saved-panel {
            background: #ECFDF5;
            border: 1.5px solid #86EFAC;
            border-radius: 10px;
            padding: 12px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 10px;
        }
        .td-saved-panel.pending {
            background: #FFFBEB;
            border-color: #FDE68A;
        }
        .td-saved-badge {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            font-weight: 700;
            color: #15803D;
            line-height: 1.3;
        }
        .td-saved-panel.pending .td-saved-badge { color: #B45309; }
        .td-edit-btn {
            width: 100%;
            height: 34px;
            border-radius: 8px;
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            color: #0B2863;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            cursor: pointer;
        }
        .td-edit-btn:hover { background: #F1F6FF; border-color: #93C5FD; }

        /* Tender Fee Layout */
        .td-fee-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr)) 210px;
            gap: 14px;
            align-items: stretch;
        }
        @media (max-width: 1020px) {
            .td-fee-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 620px) {
            .td-fee-grid { grid-template-columns: 1fr; }
        }

        /* Footer */
        .td-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-top: 4px;
        }
        .td-btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 40px;
            padding: 0 18px;
            border-radius: 9px;
            background: #FFFFFF;
            border: 1px solid #C5DAF4;
            color: #0B2863;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }
        .td-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 40px;
            padding: 0 22px;
            border-radius: 9px;
            background: linear-gradient(180deg, #1D75F0 0%, #0C52C9 100%);
            border: 1px solid #0B4AB8;
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(13, 82, 201, 0.25);
        }
    </style>

    @php
        $budgetVal = (float) old('budget', $tender->budget ?? 0);
        $rateVal = (float) old('bid_security_percentage', $tender->bid_security_percentage ?? ($budgetVal > 0 && $tender->bid_security_amount ? round(((float) $tender->bid_security_amount / $budgetVal) * 100, 2) : 2));
        $bidSecAmount = (float) old('bid_security_amount', $tender->bid_security_amount ?? round(($budgetVal * $rateVal) / 100, 2));
        $deadlineDate = $tender->submission_deadline ?: $tender->closing_date;
        $hasBidSecSaved = !empty($tender->bid_security_instrument_no) || !empty($tender->bid_security_file) || (float) ($tender->bid_security_amount ?? 0) > 0;
        $hasFeeSaved = (bool) $tender->is_tender_fee_paid || !empty($tender->tender_fee_ref_no) || !empty($tender->tender_fee_receipt_file);
    @endphp

    <div class="td-page">
        <div class="td-container">

            {{-- TOP BLUE BANNER --}}
            <div class="td-banner">
                <div class="td-banner-left">
                    <div class="td-banner-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm7 1.5L18.5 9H13V3.5zM8 12h8v1.8H8V12zm0 4h8v1.8H8V16z"/></svg>
                    </div>
                    <h1 class="td-banner-title">Tender Details</h1>
                </div>

                <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                    <a href="{{ route('tenders.award-documents', $tender) }}" class="td-back-btn">
                        <span>Award Documents</span>
                    </a>
                    <a href="{{ route('tenders.reports') }}" class="td-back-btn">
                        <span>&larr; Back to Register</span>
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div style="background:#ECFDF5; border:1px solid #86EFAC; color:#14532D; padding:11px 16px; border-radius:10px; font-size:13px; font-weight:600;">
                    {{ session('success') }}
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div style="background:#FEF2F2; border:1px solid #FECACA; color:#991B1B; padding:12px 16px; border-radius:10px; font-size:12.5px; font-weight:600;">
                    <ul style="margin:0; padding-left:18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('tenders.bidding-prep.store', $tender) }}" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:16px;">
                @csrf
                <input type="hidden" name="is_tender_fee_paid" id="tdIsFeePaid" value="1">
                <input type="hidden" name="bid_security_type" value="{{ $tender->bid_security_type ?: 'pay_order' }}">
                <input type="hidden" name="bid_security_status" value="{{ $tender->bid_security_status ?: 'submitted' }}">

                {{-- SECTION 1: TENDER INFORMATION --}}
                <div class="td-card">
                    <div class="td-card-strip">
                        <div class="td-tab">
                            <span class="td-tab-icon">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6z"/></svg>
                            </span>
                            <span>Tender Information</span>
                        </div>
                    </div>

                    <div class="td-card-body">
                        <div class="td-info-cols">
                            <div class="td-kv-list">
                                <div class="td-kv-row">
                                    <div class="td-kv-label">Tender No.</div>
                                    <div class="td-kv-val">{{ $tender->effective_tender_no }}</div>
                                </div>
                                <div class="td-kv-row">
                                    <div class="td-kv-label">Reference Code</div>
                                    <div class="td-kv-val">{{ $tender->reference_no ?: $tender->effective_tender_no }}</div>
                                </div>
                                <div class="td-kv-row">
                                    <div class="td-kv-label">Tender Title / Description</div>
                                    <div class="td-kv-val">{{ $tender->title }}</div>
                                </div>
                                <div class="td-kv-row">
                                    <div class="td-kv-label">Department / Agency</div>
                                    <div class="td-kv-val">{{ $tender->department ? $tender->department->name : '—' }}</div>
                                </div>
                                <div class="td-kv-row">
                                    <div class="td-kv-label">Procurement Procedure</div>
                                    <div class="td-kv-val">{{ $tender->isTwoEnvelope() ? 'Single Stage 2E' : 'Single Stage 1E' }}</div>
                                </div>
                            </div>

                            <div class="td-kv-list">
                                <div class="td-kv-row">
                                    <div class="td-kv-label">Estimated Budget (PKR)</div>
                                    <div>
                                        <input type="number" step="0.01" name="budget" id="tdBudgetInput" value="{{ old('budget', $tender->budget) }}" class="td-input" oninput="tdRecalcBidSecurity()">
                                    </div>
                                </div>
                                <div class="td-kv-row">
                                    <div class="td-kv-label">Submission Date &amp; Time</div>
                                    <div class="td-kv-val">{{ $deadlineDate ? $deadlineDate->format('d-M-Y h:i A') : 'Not set' }}</div>
                                </div>
                                <div class="td-kv-row">
                                    <div class="td-kv-label">Tender Document (Optional)</div>
                                    <div class="td-file-row">
                                        <label class="td-file-btn">
                                            <input type="file" name="document" style="display:none;" onchange="document.getElementById('tdMainDocName').textContent = this.files[0] ? this.files[0].name : ''">
                                            <span>Attach File</span>
                                        </label>
                                        <span id="tdMainDocName" class="td-file-name">
                                            {{ $tender->document_path ? basename($tender->document_path) : 'No file uploaded' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="td-kv-row">
                                    <div class="td-kv-label">Remarks (Optional)</div>
                                    <div>
                                        <input type="text" name="description" value="{{ old('description', $tender->requirements ?: $tender->description) }}" placeholder="Any additional remarks..." class="td-input">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION 2: BID SECURITY / EARNEST MONEY DEPOSIT --}}
                <div class="td-card">
                    <div class="td-card-strip">
                        <div class="td-tab">
                            <span class="td-tab-icon">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2 4 5v6.09c0 5.05 3.41 9.76 8 10.91 4.59-1.15 8-5.86 8-10.91V5l-8-3z"/></svg>
                            </span>
                            <span>B. Bid Security / Earnest Money Deposit (CDR / Pay Order)</span>
                        </div>
                    </div>

                    <div class="td-card-body">
                        <div class="td-bs-grid">
                            <div>
                                <label class="td-field-label">Security Rate (%) <span class="td-req">*</span></label>
                                <div style="display:flex; align-items:center; gap:8px;">
                                    <div class="td-rate-box" style="flex:1;">
                                        <input type="number" step="0.01" min="0" max="100" name="bid_security_percentage" id="tdSecRateInput" value="{{ $rateVal }}" oninput="tdRecalcBidSecurity()">
                                        <span class="td-rate-unit">%</span>
                                    </div>
                                </div>
                                <div class="td-info-note">
                                    Bid Security Amount will be calculated automatically based on entered rate.
                                </div>
                            </div>

                            <div class="td-calc-green-box">
                                <div class="td-calc-title">Calculated Bid Security Amount</div>
                                <div class="td-calc-amount" id="tdCalcAmountLabel">PKR {{ number_format($bidSecAmount, 0) }}</div>
                                <div class="td-calc-sub" id="tdCalcSubLabel">({{ rtrim(rtrim(number_format($rateVal, 2), '0'), '.') }}% of {{ number_format($budgetVal, 0) }})</div>
                                <input type="hidden" name="bid_security_amount" id="tdBidSecAmountInput" value="{{ $bidSecAmount }}">
                            </div>

                            <div style="display:flex; flex-direction:column; gap:9px;">
                                <div>
                                    <label class="td-field-label">CDR / Pay Order No. <span class="td-req">*</span></label>
                                    <input type="text" name="bid_security_instrument_no" id="tdCdrNo" value="{{ old('bid_security_instrument_no', $tender->bid_security_instrument_no) }}" placeholder="e.g. CDR-998810" class="td-input">
                                </div>
                                <div>
                                    <label class="td-field-label">Deposit Date <span class="td-req">*</span></label>
                                    <input type="date" name="bid_security_date" id="tdDepositDate" value="{{ old('bid_security_date', optional($tender->bid_security_date)->format('Y-m-d')) }}" class="td-input">
                                </div>
                                <div>
                                    <label class="td-field-label">Upload CDR / Pay Order <span class="td-req">*</span></label>
                                    <div class="td-file-row">
                                        <label class="td-file-btn">
                                            <input type="file" name="bid_security_scan" style="display:none;" onchange="document.getElementById('tdCdrFileName').textContent = this.files[0] ? this.files[0].name : ''">
                                            <span>Upload File</span>
                                        </label>
                                        <span id="tdCdrFileName" class="td-file-name">{{ $tender->bid_security_file ? basename($tender->bid_security_file) : 'No file selected' }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="td-saved-panel {{ $hasBidSecSaved ? '' : 'pending' }}">
                                <div class="td-saved-badge">
                                    <span>{{ $hasBidSecSaved ? 'Bid Security Details Saved Successfully!' : 'Complete Bid Security Details' }}</span>
                                </div>
                                <button type="button" onclick="document.getElementById('tdSecRateInput').focus();" class="td-edit-btn">
                                    <span>Edit Details</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION 3: TENDER FEE DETAILS --}}
                <div class="td-card">
                    <div class="td-card-strip">
                        <div class="td-tab">
                            <span class="td-tab-icon">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm2 10h8v2H8v-2z"/></svg>
                            </span>
                            <span>C. Tender Fee Details</span>
                        </div>
                    </div>

                    <div class="td-card-body">
                        <div class="td-fee-grid">
                            <div style="display:flex; flex-direction:column; gap:10px;">
                                <div>
                                    <label class="td-field-label">Tender Fee (PKR) <span class="td-req">*</span></label>
                                    <input type="number" step="0.01" name="tender_fee_amount" id="tdFeeAmount" value="{{ old('tender_fee_amount', $tender->tender_fee_amount) }}" placeholder="e.g. 5000" class="td-input">
                                </div>
                                <div>
                                    <label class="td-field-label">Challan / Receipt No. <span class="td-req">*</span></label>
                                    <input type="text" name="tender_fee_ref_no" value="{{ old('tender_fee_ref_no', $tender->tender_fee_ref_no) }}" placeholder="e.g. BR-10256" class="td-input">
                                </div>
                            </div>

                            <div style="display:flex; flex-direction:column; gap:10px;">
                                <div>
                                    <label class="td-field-label">Fee Payment Mode <span class="td-req">*</span></label>
                                    <select name="tender_fee_payment_mode" class="td-select">
                                        @foreach(['bank_challan' => 'Bank Challan', 'pay_order' => 'Pay Order', 'cheque' => 'Cheque', 'online_transfer' => 'Online Transfer', 'cash' => 'Cash'] as $modeKey => $modeLabel)
                                            <option value="{{ $modeKey }}" {{ old('tender_fee_payment_mode', $tender->tender_fee_payment_mode ?: 'bank_challan') === $modeKey ? 'selected' : '' }}>{{ $modeLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="td-field-label">Bank Name <span class="td-req">*</span></label>
                                    <select name="tender_fee_bank_account_id" class="td-select">
                                        <option value="">Select Bank Account</option>
                                        @foreach($bankAccounts as $bank)
                                            <option value="{{ $bank->id }}" {{ (string) old('tender_fee_bank_account_id', $tender->tender_fee_bank_account_id) === (string) $bank->id ? 'selected' : '' }}>
                                                {{ $bank->bank_name }} ({{ $bank->account_number }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div style="display:flex; flex-direction:column; gap:10px;">
                                <div>
                                    <label class="td-field-label">Payment Date <span class="td-req">*</span></label>
                                    <input type="date" name="tender_fee_date" value="{{ old('tender_fee_date', optional($tender->tender_fee_date)->format('Y-m-d')) }}" class="td-input">
                                </div>
                                <div>
                                    <label class="td-field-label">Upload Receipt <span class="td-req">*</span></label>
                                    <div class="td-file-row">
                                        <label class="td-file-btn">
                                            <input type="file" name="tender_fee_receipt" style="display:none;" onchange="document.getElementById('tdFeeFileName').textContent = this.files[0] ? this.files[0].name : ''">
                                            <span>Upload Receipt</span>
                                        </label>
                                        <span id="tdFeeFileName" class="td-file-name">{{ $tender->tender_fee_receipt_file ? basename($tender->tender_fee_receipt_file) : 'No file selected' }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="td-saved-panel {{ $hasFeeSaved ? '' : 'pending' }}">
                                <div class="td-saved-badge">
                                    <span>{{ $hasFeeSaved ? 'Tender Fee Details Saved Successfully!' : 'Complete Fee Details' }}</span>
                                </div>
                                <button type="button" onclick="document.getElementById('tdFeeAmount').focus();" class="td-edit-btn">
                                    <span>Edit Details</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FOOTER ACTIONS --}}
                <div class="td-footer">
                    <a href="{{ route('tenders.reports') }}" class="td-btn-secondary">&larr; Back to Register</a>
                    <button type="submit" class="td-btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7l-4-4zm-5 16a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm3-10H5V5h10v4z"/></svg>
                        <span>Update Tender</span>
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        function tdRecalcBidSecurity() {
            var budget = parseFloat(document.getElementById('tdBudgetInput').value) || 0;
            var rate = parseFloat(document.getElementById('tdSecRateInput').value) || 0;
            var amount = Math.round((budget * rate) / 100);
            document.getElementById('tdBidSecAmountInput').value = amount;
            document.getElementById('tdCalcAmountLabel').textContent = 'PKR ' + amount.toLocaleString('en-US');
            document.getElementById('tdCalcSubLabel').textContent = '(' + rate + '% of ' + budget.toLocaleString('en-US') + ')';
        }
    </script>
</x-app-layout>
