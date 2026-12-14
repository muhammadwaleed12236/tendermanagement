<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .ad-page,
        .ad-page * {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .ad-page {
            background: #F4F7FB;
            min-height: calc(100vh - 64px);
            padding: 18px 20px 40px;
        }
        .ad-container {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        /* Header Banner */
        .ad-banner {
            background: linear-gradient(120deg, #FFFFFF 0%, #EFF5FF 65%, #DBEAFE 100%);
            border: 1.5px solid #BFDBFE;
            border-radius: 14px;
            padding: 14px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        }
        .ad-banner-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .ad-banner-icon {
            width: 44px;
            height: 44px;
            border-radius: 11px;
            background: linear-gradient(145deg, #1E78F0 0%, #0D52C9 100%);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .ad-title {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            color: #0B2863;
            line-height: 1.2;
        }
        .ad-subtitle {
            margin: 2px 0 0;
            font-size: 12.5px;
            font-weight: 500;
            color: #475569;
        }
        .ad-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 37px;
            padding: 0 15px;
            border-radius: 9px;
            background: #FFFFFF;
            border: 1px solid #BFD7F5;
            color: #0B2863;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
        }
        .ad-back-btn:hover { background: #EFF6FF; }

        /* Summary Strip */
        .ad-summary-card {
            background: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.03);
        }
        .ad-summary-head {
            background: #EFF5FF;
            border-bottom: 1px solid #DBEAFE;
            padding: 8px 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13.5px;
            font-weight: 700;
            color: #0B2863;
        }
        .ad-summary-grid {
            display: grid;
            grid-template-columns: 0.9fr 1.1fr 1.6fr 1.1fr 0.75fr;
            gap: 12px;
            padding: 12px 16px;
            align-items: center;
        }
        @media (max-width: 980px) {
            .ad-summary-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 560px) {
            .ad-summary-grid { grid-template-columns: 1fr; }
        }
        .ad-sum-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-right: 10px;
            border-right: 1px solid #E2E8F0;
        }
        .ad-sum-item:last-child { border-right: none; padding-right: 0; }
        .ad-sum-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #EFF6FF;
            color: #1565C0;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .ad-sum-label { font-size: 11px; font-weight: 600; color: #64748B; }
        .ad-sum-val   { font-size: 12.5px; font-weight: 700; color: #0B2863; line-height: 1.3; }
        .ad-status-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 10px;
            background: #ECFDF5;
            border: 1px solid #86EFAC;
            color: #14532D;
            font-weight: 800;
            font-size: 13px;
        }

        /* 4-TAB BAR (Always Visible) */
        .ad-tabs-bar {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
        }
        @media (max-width: 900px) {
            .ad-tabs-bar { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 520px) {
            .ad-tabs-bar { grid-template-columns: 1fr; }
        }
        .ad-tab-btn {
            position: relative;
            height: 46px;
            border-radius: 11px;
            border: 1.5px solid #CBD5E1;
            background: #FFFFFF;
            color: #0B2863;
            font-size: 13.5px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .ad-tab-loi-idle      { background: #EFF6FF; border-color: #BFDBFE; color: #0B2863; }
        .ad-tab-ps-idle       { background: #ECFDF5; border-color: #A7F3D0; color: #064E3B; }
        .ad-tab-award-idle    { background: #FFF7ED; border-color: #FED7AA; color: #7C2D12; }
        .ad-tab-contract-idle { background: #FAF5FF; border-color: #DDD6FE; color: #4C1D95; }

        .ad-tab-btn.active-loi {
            background: linear-gradient(180deg, #0D8A38 0%, #046B27 100%);
            border-color: #03541E;
            color: #FFFFFF;
            box-shadow: 0 5px 14px rgba(4, 107, 39, 0.25);
        }
        .ad-tab-btn.active-ps {
            background: linear-gradient(180deg, #A50D38 0%, #83072A 100%);
            border-color: #6E0522;
            color: #FFFFFF;
            box-shadow: 0 5px 14px rgba(131, 7, 42, 0.25);
        }
        .ad-tab-btn.active-award {
            background: linear-gradient(180deg, #DB0B6B 0%, #B30656 100%);
            border-color: #930446;
            color: #FFFFFF;
            box-shadow: 0 5px 14px rgba(179, 6, 86, 0.25);
        }
        .ad-tab-btn.active-contract {
            background: linear-gradient(180deg, #7E22CE 0%, #5B0F9E 100%);
            border-color: #4C0B85;
            color: #FFFFFF;
            box-shadow: 0 5px 14px rgba(91, 15, 158, 0.25);
        }

        /* 2-Column Workspace */
        .ad-workspace {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(300px, 0.9fr);
            gap: 16px;
            align-items: start;
        }
        @media (max-width: 960px) {
            .ad-workspace { grid-template-columns: 1fr; }
        }
        .ad-panel {
            background: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        }
        .ad-panel-head {
            background: #EFF5FF;
            border-bottom: 1.5px solid #DBEAFE;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .ad-panel-head-purple {
            background: linear-gradient(90deg, #6B21A8 0%, #581C87 100%);
            border-bottom: none;
            color: #FFFFFF;
        }
        .ad-panel-head-badge {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .ad-panel-body {
            padding: 16px 18px;
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .ad-form-row-3 {
            display: grid;
            grid-template-columns: 1.25fr 1fr 0.9fr;
            gap: 12px;
        }
        .ad-form-row-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
        @media (max-width: 680px) {
            .ad-form-row-3, .ad-form-row-2 { grid-template-columns: 1fr; }
        }
        .ad-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #0B2863;
            margin-bottom: 5px;
        }
        .ad-req { color: #DC2626; }
        .ad-input,
        .ad-select,
        .ad-textarea {
            width: 100%;
            background: #FFFFFF;
            border: 1px solid #C5DAF4;
            border-radius: 8px;
            padding: 0 11px;
            font-size: 13px;
            font-weight: 600;
            color: #0F172A;
            outline: none;
        }
        .ad-input, .ad-select { height: 38px; }
        .ad-textarea { padding: 9px 11px; resize: vertical; }
        .ad-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' viewBox='0 0 24 24' stroke='%230B2863' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            padding-right: 30px;
        }

        /* Rich Text Toolbar & Editor */
        .ad-editor-wrap {
            border: 1px solid #C5DAF4;
            border-radius: 10px;
            overflow: hidden;
            background: #FFFFFF;
        }
        .ad-editor-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 4px;
            padding: 7px 10px;
            background: #F8FAFC;
            border-bottom: 1px solid #E2E8F0;
        }
        .ad-tb-btn {
            min-width: 28px;
            height: 28px;
            padding: 0 7px;
            border: 1px solid transparent;
            border-radius: 6px;
            background: transparent;
            color: #1E293B;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }
        .ad-tb-btn:hover { background: #E2E8F0; }
        .ad-editor-area {
            min-height: 270px;
            padding: 14px 16px;
            font-size: 13px;
            line-height: 1.55;
            color: #0F172A;
            outline: none;
        }

        /* Radio Type Pills */
        .ad-radio-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .ad-radio-pill {
            flex: 1;
            height: 38px;
            padding: 0 12px;
            border-radius: 8px;
            border: 1.5px solid #CBD5E1;
            background: #FFFFFF;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            cursor: pointer;
        }
        .ad-radio-pill.selected {
            background: #EFF6FF;
            border-color: #2563EB;
            color: #0B2863;
            font-weight: 700;
        }

        /* Right Summary KV List */
        .ad-detail-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 7px 0;
            border-bottom: 1px solid #F1F5F9;
            font-size: 12.5px;
        }
        .ad-detail-row:last-child { border-bottom: none; }
        .ad-detail-key { font-weight: 600; color: #475569; }
        .ad-detail-val { font-weight: 700; color: #0B2863; text-align: right; }
        .ad-badge-blue   { padding: 3px 9px; border-radius: 6px; background: #DBEAFE; color: #1E40AF; }
        .ad-badge-green  { padding: 3px 9px; border-radius: 6px; background: #DCFCE7; color: #166534; }
        .ad-badge-amber  { padding: 3px 9px; border-radius: 6px; background: #FEF3C7; color: #92400E; }
        .ad-badge-rose   { padding: 3px 9px; border-radius: 6px; background: #FCE7F3; color: #9D174D; }
        .ad-badge-purple { padding: 3px 9px; border-radius: 6px; background: #F3E8FF; color: #6B21A8; }

        /* Dropzone */
        .ad-dropzone {
            border: 1.5px dashed #93C5FD;
            border-radius: 10px;
            background: #F8FAFC;
            padding: 18px 14px;
            text-align: center;
            cursor: pointer;
            display: block;
        }
        .ad-dropzone:hover { background: #EFF6FF; }

        /* Right Action Footer */
        .ad-action-bar {
            display: grid;
            grid-template-columns: 1fr 1.15fr 1.15fr;
            gap: 8px;
        }
        .ad-btn-preview {
            height: 40px;
            border-radius: 9px;
            background: #FFFFFF;
            border: 1px solid #C5DAF4;
            color: #0B2863;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            cursor: pointer;
            text-decoration: none;
        }
        .ad-btn-save {
            height: 40px;
            border-radius: 9px;
            background: linear-gradient(180deg, #1D75F0 0%, #0C52C9 100%);
            border: 1px solid #0B4AB8;
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            cursor: pointer;
        }
        .ad-btn-print {
            height: 40px;
            border-radius: 9px;
            background: linear-gradient(180deg, #15803D 0%, #166534 100%);
            border: 1px solid #14532D;
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            text-decoration: none;
        }

        /* Preview Modal */
        .ad-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 100;
            padding: 20px;
        }
        .ad-modal-backdrop.open { display: flex; }
        .ad-modal-card {
            width: 100%;
            max-width: 780px;
            max-height: 88vh;
            background: #FFFFFF;
            border-radius: 14px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 24px 48px rgba(15, 23, 42, 0.25);
        }
    </style>

    @php
        $vendorDisplay = $tender->company ? ($tender->company->company_name ?: $tender->company->name) : 'Al Madina Enterprises';
        $deptDisplay = $tender->department ? $tender->department->name : 'P&D Department, Govt. of Sindh';
        $tNo = $tender->effective_tender_no;
        $psRef = 'PS/' . $tNo;
        $loiRefDefault = old('letter_of_intent_ref', $tender->letter_of_intent_ref ?: ('LOI/' . $tNo));
        $loiDateDefault = old('letter_of_intent_date', optional($tender->letter_of_intent_date)->format('Y-m-d') ?: now()->format('Y-m-d'));
        $loiDueDefault = $tender->loi_response_due ? $tender->loi_response_due->format('d-M-Y') : \Carbon\Carbon::parse($loiDateDefault)->addDays(7)->format('d-M-Y');

        $defaultLoiBody = "<strong><u>Subject: Letter of Intent (LOI) &ndash; {$tender->title}</u></strong><br><br>"
            . "Dear Sir,<br><br>"
            . "This is to inform you that your bid for the subject tender has been found responsive and is hereby accepted in principle by the Procuring Agency.<br><br>"
            . "You are, therefore, requested to furnish the Performance Security (as per the tender conditions) within 07 (Seven) days of the issuance of this Letter of Intent, for the formal award of contract.<br><br>"
            . "The contract shall be issued upon receipt and verification of the required Performance Security.<br><br>"
            . "Yours faithfully,<br><br>"
            . "<strong>(Authorized Signatory)</strong><br>Procuring Department";

        $awardRefDefault = old('award_letter_ref', $tender->award_letter_ref ?: ('AWD/' . $tNo));
        $awardDateDefault = old('award_letter_date', optional($tender->award_letter_date)->format('Y-m-d') ?: now()->format('Y-m-d'));
        $awardStartDefault = old('award_start_date', optional($tender->award_start_date)->format('Y-m-d') ?: now()->addDays(6)->format('Y-m-d'));
        $awardDaysDefault = (int) old('award_completion_days', $tender->award_completion_days ?: 90);

        $defaultAwardBody = "<strong><u>Subject: Award of Contract &ndash; Tender No. {$tNo}</u></strong><br><br>"
            . "Dear Sir,<br><br>"
            . "Reference to your bid for the subject tender and the submission of the required Performance Security / Bank Guarantee, we are pleased to inform you that the contract for <strong>\"{$tender->title}\"</strong> is hereby awarded to <strong>M/s {$vendorDisplay}</strong>, on the terms and conditions as per the tender documents and your financial proposal.<br><br>"
            . "You are directed to commence the supply / execution of the work in accordance with the contract conditions and within the stipulated time.<br><br>"
            . "Please acknowledge receipt of this Award Letter.<br><br>"
            . "Yours faithfully,<br><br>"
            . "<strong>(Authorized Signatory)</strong><br>{$deptDisplay}";

        $psType = old('performance_security_type', $tender->performance_security_type ?: 'pay_order');
        $psAmount = (float) old('performance_security_amount', $tender->performance_security_amount ?: 0);
        $psDate = old('performance_security_date', optional($tender->performance_security_date)->format('Y-m-d') ?: now()->format('Y-m-d'));

        $contractNoDefault = old('contract_no', $tender->contract_no ?: ('CON/' . $tNo));
        $contractDateDefault = old('contract_date', optional($tender->contract_date)->format('Y-m-d') ?: now()->format('Y-m-d'));
        $contractValueDefault = old('contract_value', $tender->contract_value ?: ($tender->awarded_amount ?: ($tender->budget ?: 0)));
        $contractStartDefault = old('contract_commencement_date', optional($tender->contract_commencement_date)->format('Y-m-d') ?: $awardStartDefault);
        $contractEndDefault = old('contract_completion_date', optional($tender->contract_completion_date)->format('Y-m-d') ?: \Carbon\Carbon::parse($contractStartDefault)->addDays($awardDaysDefault)->format('Y-m-d'));
    @endphp

    <div class="ad-page">
        <div class="ad-container">

            {{-- TOP BANNER --}}
            <div class="ad-banner">
                <div class="ad-banner-left">
                    <div class="ad-banner-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm7 1.5L18.5 9H13V3.5z"/></svg>
                    </div>
                    <div>
                        <h1 class="ad-title">Award Documents (Tender: {{ $tNo }})</h1>
                        <p class="ad-subtitle">Create, manage and print official letters, performance security, and contract details for the awarded tender.</p>
                    </div>
                </div>

                <div style="display:flex; align-items:center; gap:9px; flex-wrap:wrap;">
                    <a href="{{ route('tenders.reports') }}" class="ad-back-btn">&larr; Back to Tender &amp; Contract Management</a>
                    <a href="{{ route('tenders.index') }}" class="ad-back-btn">Tender Register</a>
                </div>
            </div>

            @if(session('success'))
                <div style="background:#ECFDF5; border:1px solid #86EFAC; color:#14532D; padding:11px 16px; border-radius:10px; font-size:13px; font-weight:600;">
                    {{ session('success') }}
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div style="background:#FEF2F2; border:1px solid #FECACA; color:#991B1B; padding:11px 16px; border-radius:10px; font-size:12.5px; font-weight:600;">
                    <ul style="margin:0; padding-left:18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- TENDER INFORMATION SUMMARY STRIP --}}
            <div class="ad-summary-card">
                <div class="ad-summary-head">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="#1565C0"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                    <span>Tender Information</span>
                </div>
                <div class="ad-summary-grid">
                    <div class="ad-sum-item">
                        <div class="ad-sum-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M7 2v2H5a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2V2h-2v2H9V2H7z"/></svg></div>
                        <div>
                            <div class="ad-sum-label">Tender No.</div>
                            <div class="ad-sum-val">{{ $tNo }}</div>
                        </div>
                    </div>

                    <div class="ad-sum-item">
                        <div class="ad-sum-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6z"/></svg></div>
                        <div>
                            <div class="ad-sum-label">Reference Code</div>
                            <div class="ad-sum-val">{{ $tender->reference_no ?: $tNo }}</div>
                        </div>
                    </div>

                    <div class="ad-sum-item">
                        <div class="ad-sum-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg></div>
                        <div>
                            <div class="ad-sum-label">Tender Title / Description</div>
                            <div class="ad-sum-val">{{ Str::limit($tender->title, 55) }}</div>
                        </div>
                    </div>

                    <div class="ad-sum-item">
                        <div class="ad-sum-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M3 21h18v-2h-2V5a1 1 0 0 0-1-1H6a1 1 0 0 0-1 1v14H3v2z"/></svg></div>
                        <div>
                            <div class="ad-sum-label">Department / Agency</div>
                            <div class="ad-sum-val">{{ $deptDisplay }}</div>
                        </div>
                    </div>

                    <div class="ad-status-pill">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M19 4h-2V3a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v1H5a1 1 0 0 0-1 1v2a5 5 0 0 0 4 4.9A5.01 5.01 0 0 0 11 14.9V18H8a1 1 0 0 0-1 1v2h10v-2a1 1 0 0 0-1-1h-3v-3.1a5.01 5.01 0 0 0 3-3A5 5 0 0 0 20 7V5a1 1 0 0 0-1-1z"/></svg>
                        <div>
                            <div style="font-size:10px; font-weight:600;">Status</div>
                            <div>{{ $tender->isWon() ? 'Awarded' : ucfirst(str_replace('_', ' ', $tender->tender_outcome ?: $tender->status)) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 4 NAVIGATION TABS (ALWAYS VISIBLE) --}}
            <div class="ad-tabs-bar">
                <button type="button" onclick="adSwitchTab('loi')" id="tabBtn-loi"
                        class="ad-tab-btn {{ $activeTab === 'loi' ? 'active-loi' : 'ad-tab-loi-idle' }}">
                    <span>Letter of Intent (LOI)</span>
                </button>
                <button type="button" onclick="adSwitchTab('performance-security')" id="tabBtn-performance-security"
                        class="ad-tab-btn {{ $activeTab === 'performance-security' ? 'active-ps' : 'ad-tab-ps-idle' }}">
                    <span>Performance Security</span>
                </button>
                <button type="button" onclick="adSwitchTab('award-letter')" id="tabBtn-award-letter"
                        class="ad-tab-btn {{ $activeTab === 'award-letter' ? 'active-award' : 'ad-tab-award-idle' }}">
                    <span>Award Letter</span>
                </button>
                <button type="button" onclick="adSwitchTab('contract-details')" id="tabBtn-contract-details"
                        class="ad-tab-btn {{ $activeTab === 'contract-details' ? 'active-contract' : 'ad-tab-contract-idle' }}">
                    <span>Contract Details</span>
                </button>
            </div>

            {{-- ======================================================== --}}
            {{-- TAB 1: LETTER OF INTENT (LOI)                             --}}
            {{-- ======================================================== --}}
            <div id="tabPane-loi" style="display: {{ $activeTab === 'loi' ? 'block' : 'none' }};">
                <form method="POST" action="{{ route('tenders.award-documents.loi', $tender) }}" enctype="multipart/form-data" onsubmit="document.getElementById('loiBodyHidden').value = document.getElementById('loiEditor').innerHTML;">
                    @csrf
                    <div class="ad-workspace">
                        <div class="ad-panel">
                            <div class="ad-panel-head">
                                <div class="ad-panel-head-badge" style="background:#DBEAFE; color:#1D4ED8;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6z"/></svg>
                                </div>
                                <div>
                                    <div style="font-size:15px; font-weight:800; color:#0B2863;">Letter of Intent (LOI)</div>
                                    <div style="font-size:11.5px; font-weight:500; color:#475569;">Generate and print Letter of Intent (LOI) for the successful bidder.</div>
                                </div>
                            </div>

                            <div class="ad-panel-body">
                                <div class="ad-form-row-3">
                                    <div>
                                        <label class="ad-label">To (Company Name) <span class="ad-req">*</span></label>
                                        <select name="loi_company_id" id="loiCompanySelect" class="ad-select" onchange="document.getElementById('loiVendorSummary').textContent = this.options[this.selectedIndex].text;">
                                            @foreach($companies as $comp)
                                                @php $cName = $comp->company_name ?: $comp->name; @endphp
                                                <option value="{{ $comp->id }}" {{ (int) old('loi_company_id', $tender->loi_company_id ?: $tender->company_id) === (int) $comp->id ? 'selected' : '' }}>
                                                    {{ $cName }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="ad-label">Letter No. <span class="ad-req">*</span></label>
                                        <input type="text" name="letter_of_intent_ref" value="{{ $loiRefDefault }}" class="ad-input" required>
                                    </div>
                                    <div>
                                        <label class="ad-label">Date <span class="ad-req">*</span></label>
                                        <input type="date" name="letter_of_intent_date" id="loiDateInput" value="{{ $loiDateDefault }}" class="ad-input" required onchange="adUpdateLoiDates(this.value)">
                                    </div>
                                </div>

                                <div>
                                    <label class="ad-label">Subject <span class="ad-req">*</span></label>
                                    <input type="text" name="loi_subject" value="{{ old('loi_subject', $tender->loi_subject ?: ('Letter of Intent (LOI) — ' . $tender->title)) }}" class="ad-input" required>
                                </div>

                                <div class="ad-editor-wrap">
                                    <div class="ad-editor-toolbar">
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('bold')" title="Bold"><b>B</b></button>
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('italic')" title="Italic"><i>I</i></button>
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('underline')" title="Underline"><u>U</u></button>
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('justifyLeft')">Left</button>
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('justifyCenter')">Center</button>
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('justifyRight')">Right</button>
                                    </div>
                                    <div id="loiEditor" class="ad-editor-area" contenteditable="true">{!! old('loi_body', $tender->loi_body ?: $defaultLoiBody) !!}</div>
                                    <textarea name="loi_body" id="loiBodyHidden" style="display:none;"></textarea>
                                </div>
                            </div>
                        </div>

                        <div style="display:flex; flex-direction:column; gap:14px;">
                            <div class="ad-panel">
                                <div class="ad-panel-head" style="padding:10px 15px;">
                                    <span style="font-size:14px; font-weight:800; color:#0B2863;">Letter Details</span>
                                </div>
                                <div class="ad-panel-body" style="gap:4px; padding:12px 15px;">
                                    <div class="ad-detail-row"><span class="ad-detail-key">Letter Type</span><span class="ad-detail-val ad-badge-blue">Letter of Intent (LOI)</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Tender No.</span><span class="ad-detail-val">{{ $tNo }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Awarded Vendor</span><span class="ad-detail-val" id="loiVendorSummary">{{ $tender->loiCompany ? ($tender->loiCompany->company_name ?: $tender->loiCompany->name) : $vendorDisplay }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Issue Date</span><span class="ad-detail-val" id="loiIssueSummary">{{ \Carbon\Carbon::parse($loiDateDefault)->format('d-M-Y') }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Response Due (Security)</span><span class="ad-detail-val ad-badge-amber" id="loiDueSummary">{{ $loiDueDefault }} (7 Days)</span></div>
                                </div>
                            </div>

                            <div class="ad-panel">
                                <div class="ad-panel-head" style="padding:10px 15px;">
                                    <span style="font-size:13.5px; font-weight:800; color:#0B2863;">Attachments (Optional)</span>
                                </div>
                                <div class="ad-panel-body" style="padding:12px 15px;">
                                    <label class="ad-dropzone">
                                        <input type="file" name="letter_of_intent_file" style="display:none;" onchange="document.getElementById('loiFileTxt').textContent = this.files[0] ? this.files[0].name : ''">
                                        <div style="font-size:12.5px; font-weight:700; color:#1565C0;">Drag &amp; drop files here or Click to Upload</div>
                                        <div id="loiFileTxt" style="font-size:11px; color:#64748B; margin-top:4px;">{{ $tender->letter_of_intent_file ? basename($tender->letter_of_intent_file) : 'Supports PDF, DOCX, JPG, PNG (Max 10 MB)' }}</div>
                                    </label>
                                </div>
                            </div>

                            <div class="ad-action-bar">
                                <button type="button" class="ad-btn-preview" onclick="adOpenPreview('Letter of Intent (LOI)', document.getElementById('loiEditor').innerHTML)">Preview</button>
                                <button type="submit" class="ad-btn-save">Save Record</button>
                                <a href="{{ route('tenders.award-documents.print', ['tender' => $tender->id, 'tab' => 'loi']) }}" target="_blank" class="ad-btn-print">Print / PDF</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- ======================================================== --}}
            {{-- TAB 2: PERFORMANCE SECURITY                               --}}
            {{-- ======================================================== --}}
            <div id="tabPane-performance-security" style="display: {{ $activeTab === 'performance-security' ? 'block' : 'none' }};">
                <form method="POST" action="{{ route('tenders.award-documents.ps', $tender) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="ad-workspace">
                        <div class="ad-panel">
                            <div class="ad-panel-head">
                                <div class="ad-panel-head-badge" style="background:#FCE7F3; color:#9F1239;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2 4 5v6.09c0 5.05 3.41 9.76 8 10.91 4.59-1.15 8-5.86 8-10.91V5l-8-3z"/></svg>
                                </div>
                                <div>
                                    <div style="font-size:15px; font-weight:800; color:#0B2863;">Performance Security &ndash; Pay Order / Bank Guarantee Details</div>
                                    <div style="font-size:11.5px; font-weight:500; color:#475569;">Record the Pay Order or Bank Guarantee details for Performance Security.</div>
                                </div>
                            </div>

                            <div class="ad-panel-body">
                                <div class="ad-form-row-3">
                                    <div>
                                        <label class="ad-label">Security Type <span class="ad-req">*</span></label>
                                        <div class="ad-radio-group">
                                            <label class="ad-radio-pill {{ $psType === 'pay_order' ? 'selected' : '' }}" id="psRadioPO">
                                                <input type="radio" name="performance_security_type" value="pay_order" {{ $psType === 'pay_order' ? 'checked' : '' }} onchange="adTogglePsType('pay_order')">
                                                <span>Pay Order</span>
                                            </label>
                                            <label class="ad-radio-pill {{ $psType === 'bank_guarantee' ? 'selected' : '' }}" id="psRadioBG">
                                                <input type="radio" name="performance_security_type" value="bank_guarantee" {{ $psType === 'bank_guarantee' ? 'checked' : '' }} onchange="adTogglePsType('bank_guarantee')">
                                                <span>Bank Guarantee</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="ad-label" id="psNoLabel">{{ $psType === 'bank_guarantee' ? 'Guarantee No.' : 'Pay Order No.' }} <span class="ad-req">*</span></label>
                                        <input type="text" name="performance_certificate_no" value="{{ old('performance_certificate_no', $tender->performance_certificate_no ?: ('PO-' . rand(100000, 999999))) }}" class="ad-input" required>
                                    </div>
                                    <div>
                                        <label class="ad-label" id="psDateLabel">{{ $psType === 'bank_guarantee' ? 'Issue Date' : 'Pay Order Date' }} <span class="ad-req">*</span></label>
                                        <input type="date" name="performance_security_date" value="{{ $psDate }}" class="ad-input" required>
                                    </div>
                                </div>

                                <div class="ad-form-row-3">
                                    <div>
                                        <label class="ad-label">Issuing Bank <span class="ad-req">*</span></label>
                                        <select name="performance_security_bank" class="ad-select" required>
                                            @php $savedBank = old('performance_security_bank', $tender->performance_security_bank ?: 'Habib Bank Limited (HBL)'); @endphp
                                            @foreach(['Habib Bank Limited (HBL)', 'National Bank of Pakistan (NBP)', 'Meezan Bank Limited', 'MCB Bank Limited', 'United Bank Limited (UBL)', 'Allied Bank Limited (ABL)', 'Bank Alfalah Limited', 'Askari Bank Limited'] as $bankName)
                                                <option value="{{ $bankName }}" {{ $savedBank === $bankName ? 'selected' : '' }}>{{ $bankName }}</option>
                                            @endforeach
                                            @foreach($bankAccounts as $acct)
                                                @if(!in_array($acct->bank_name, ['Habib Bank Limited (HBL)', 'National Bank of Pakistan (NBP)', 'Meezan Bank Limited', 'MCB Bank Limited', 'United Bank Limited (UBL)', 'Allied Bank Limited (ABL)', 'Bank Alfalah Limited', 'Askari Bank Limited'], true))
                                                    <option value="{{ $acct->bank_name }}" {{ $savedBank === $acct->bank_name ? 'selected' : '' }}>{{ $acct->bank_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="ad-label">Branch <span class="ad-req">*</span></label>
                                        <input type="text" name="performance_security_branch" value="{{ old('performance_security_branch', $tender->performance_security_branch ?: 'Main Branch, Karachi') }}" class="ad-input" required>
                                    </div>
                                    <div>
                                        <label class="ad-label">Amount (PKR) <span class="ad-req">*</span></label>
                                        <input type="number" step="0.01" name="performance_security_amount" id="psAmountInput" value="{{ $psAmount }}" class="ad-input" required oninput="document.getElementById('psAmountSummary').textContent = 'PKR ' + (parseFloat(this.value) || 0).toLocaleString('en-US');">
                                    </div>
                                </div>

                                <div id="psExpiryWrap" style="display: {{ $psType === 'bank_guarantee' ? 'block' : 'none' }};">
                                    <label class="ad-label">Bank Guarantee Expiry Date <span class="ad-req">*</span></label>
                                    <input type="date" name="performance_security_expiry_date" value="{{ old('performance_security_expiry_date', optional($tender->performance_security_expiry_date)->format('Y-m-d')) }}" class="ad-input">
                                </div>

                                <div>
                                    <label class="ad-label">In Favour of (Beneficiary) <span class="ad-req">*</span></label>
                                    <input type="text" name="performance_security_beneficiary" value="{{ old('performance_security_beneficiary', $tender->performance_security_beneficiary ?: $deptDisplay) }}" class="ad-input" required>
                                </div>

                                <div>
                                    <label class="ad-label">Remarks (Optional)</label>
                                    <textarea name="performance_security_remarks" rows="2" placeholder="e.g. Performance Security against Tender No. {{ $tNo }}..." class="ad-textarea">{{ old('performance_security_remarks', $tender->performance_security_remarks) }}</textarea>
                                </div>

                                <div>
                                    <label class="ad-label">Attachment (Pay Order / Bank Guarantee Scan) <span class="ad-req">*</span></label>
                                    <label class="ad-dropzone">
                                        <input type="file" name="performance_security_file" style="display:none;" onchange="document.getElementById('psFileTxt').textContent = this.files[0] ? this.files[0].name : ''">
                                        <div style="font-size:12.5px; font-weight:700; color:#1565C0;">Drag &amp; drop Pay Order here or Click to Upload</div>
                                        <div id="psFileTxt" style="font-size:11px; color:#64748B; margin-top:4px;">{{ $tender->performance_security_file ? basename($tender->performance_security_file) : 'Supports PDF, JPG, PNG (Max 10 MB)' }}</div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div style="display:flex; flex-direction:column; gap:14px;">
                            <div class="ad-panel">
                                <div class="ad-panel-head" style="padding:10px 15px;">
                                    <span style="font-size:14px; font-weight:800; color:#0B2863;">Security Details</span>
                                </div>
                                <div class="ad-panel-body" style="gap:4px; padding:12px 15px;">
                                    <div class="ad-detail-row"><span class="ad-detail-key">Security Type</span><span class="ad-detail-val ad-badge-blue" id="psTypeSummary">{{ $psType === 'bank_guarantee' ? 'Bank Guarantee' : 'Pay Order' }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Security Reference</span><span class="ad-detail-val">{{ $psRef }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Tender No.</span><span class="ad-detail-val">{{ $tNo }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Awarded Vendor</span><span class="ad-detail-val">{{ $vendorDisplay }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Security Amount</span><span class="ad-detail-val ad-badge-green" id="psAmountSummary">PKR {{ number_format($psAmount, 0) }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Response Due</span><span class="ad-detail-val ad-badge-amber">{{ $loiDueDefault }} (7 Days)</span></div>
                                </div>
                            </div>

                            <div class="ad-action-bar">
                                <button type="button" class="ad-btn-preview" onclick="adOpenPreview('Performance Security Details', '<p><strong>Security Reference:</strong> {{ $psRef }}</p><p><strong>Type:</strong> ' + document.getElementById('psTypeSummary').textContent + '</p><p><strong>Amount:</strong> ' + document.getElementById('psAmountSummary').textContent + '</p><p><strong>Beneficiary:</strong> {{ e($tender->performance_security_beneficiary ?: $deptDisplay) }}</p>')">Preview</button>
                                <button type="submit" class="ad-btn-save">Save Details</button>
                                <a href="{{ route('tenders.award-documents.print', ['tender' => $tender->id, 'tab' => 'performance-security']) }}" target="_blank" class="ad-btn-print">Print / PDF</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- ======================================================== --}}
            {{-- TAB 3: AWARD LETTER                                       --}}
            {{-- ======================================================== --}}
            <div id="tabPane-award-letter" style="display: {{ $activeTab === 'award-letter' ? 'block' : 'none' }};">
                <form method="POST" action="{{ route('tenders.award-documents.award', $tender) }}" enctype="multipart/form-data" onsubmit="document.getElementById('awardBodyHidden').value = document.getElementById('awardEditor').innerHTML;">
                    @csrf
                    <div class="ad-workspace">
                        <div class="ad-panel">
                            <div class="ad-panel-head">
                                <div class="ad-panel-head-badge" style="background:#FCE7F3; color:#BE185D;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M19 4h-2V3a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v1H5a1 1 0 0 0-1 1v2a5 5 0 0 0 4 4.9A5.01 5.01 0 0 0 11 14.9V18H8a1 1 0 0 0-1 1v2h10v-2a1 1 0 0 0-1-1h-3v-3.1a5.01 5.01 0 0 0 3-3A5 5 0 0 0 20 7V5a1 1 0 0 0-1-1z"/></svg>
                                </div>
                                <div>
                                    <div style="font-size:15px; font-weight:800; color:#0B2863;">Award Letter</div>
                                    <div style="font-size:11.5px; font-weight:500; color:#475569;">Generate and print Award Letter for the successful bidder.</div>
                                </div>
                            </div>

                            <div class="ad-panel-body">
                                <div class="ad-form-row-3">
                                    <div>
                                        <label class="ad-label">To (Company Name) <span class="ad-req">*</span></label>
                                        <select name="award_company_id" class="ad-select" onchange="document.getElementById('awardVendorSummary').textContent = this.options[this.selectedIndex].text;">
                                            @foreach($companies as $comp)
                                                @php $cName = $comp->company_name ?: $comp->name; @endphp
                                                <option value="{{ $comp->id }}" {{ (int) old('award_company_id', $tender->award_company_id ?: $tender->company_id) === (int) $comp->id ? 'selected' : '' }}>
                                                    {{ $cName }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="ad-label">Letter No. <span class="ad-req">*</span></label>
                                        <input type="text" name="award_letter_ref" value="{{ $awardRefDefault }}" class="ad-input" required>
                                    </div>
                                    <div>
                                        <label class="ad-label">Date <span class="ad-req">*</span></label>
                                        <input type="date" name="award_letter_date" value="{{ $awardDateDefault }}" class="ad-input" required>
                                    </div>
                                </div>

                                <div class="ad-form-row-3">
                                    <div style="grid-column: span 1;">
                                        <label class="ad-label">Contract Start Date</label>
                                        <input type="date" name="award_start_date" value="{{ $awardStartDefault }}" class="ad-input">
                                    </div>
                                    <div>
                                        <label class="ad-label">Completion Period (Days)</label>
                                        <input type="number" min="1" name="award_completion_days" value="{{ $awardDaysDefault }}" class="ad-input" oninput="document.getElementById('awardDaysSummary').textContent = (this.value || 90) + ' Days';">
                                    </div>
                                    <div>
                                        <label class="ad-label">Subject <span class="ad-req">*</span></label>
                                        <input type="text" name="award_subject" value="{{ old('award_subject', $tender->award_subject ?: ('Award of Contract — Tender No. ' . $tNo)) }}" class="ad-input" required>
                                    </div>
                                </div>

                                <div class="ad-editor-wrap">
                                    <div class="ad-editor-toolbar">
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('bold')"><b>B</b></button>
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('italic')"><i>I</i></button>
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('underline')"><u>U</u></button>
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('justifyLeft')">Left</button>
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('justifyCenter')">Center</button>
                                        <button type="button" class="ad-tb-btn" onclick="document.execCommand('justifyRight')">Right</button>
                                    </div>
                                    <div id="awardEditor" class="ad-editor-area" contenteditable="true">{!! old('award_body', $tender->award_body ?: $defaultAwardBody) !!}</div>
                                    <textarea name="award_body" id="awardBodyHidden" style="display:none;"></textarea>
                                </div>
                            </div>
                        </div>

                        <div style="display:flex; flex-direction:column; gap:14px;">
                            <div class="ad-panel">
                                <div class="ad-panel-head" style="padding:10px 15px;">
                                    <span style="font-size:14px; font-weight:800; color:#0B2863;">Letter Details</span>
                                </div>
                                <div class="ad-panel-body" style="gap:4px; padding:12px 15px;">
                                    <div class="ad-detail-row"><span class="ad-detail-key">Letter Type</span><span class="ad-detail-val ad-badge-rose">Award Letter</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Tender No.</span><span class="ad-detail-val">{{ $tNo }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Awarded Vendor</span><span class="ad-detail-val" id="awardVendorSummary">{{ $tender->awardCompany ? ($tender->awardCompany->company_name ?: $tender->awardCompany->name) : $vendorDisplay }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">LOI Reference</span><span class="ad-detail-val">{{ $loiRefDefault }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Security Reference</span><span class="ad-detail-val">{{ $psRef }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Award Date</span><span class="ad-detail-val">{{ \Carbon\Carbon::parse($awardDateDefault)->format('d-M-Y') }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Contract Start Date</span><span class="ad-detail-val">{{ \Carbon\Carbon::parse($awardStartDefault)->format('d-M-Y') }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Completion Period</span><span class="ad-detail-val ad-badge-amber" id="awardDaysSummary">{{ $awardDaysDefault }} Days</span></div>
                                </div>
                            </div>

                            <div class="ad-panel">
                                <div class="ad-panel-head" style="padding:10px 15px;">
                                    <span style="font-size:13.5px; font-weight:800; color:#0B2863;">Attachments (Optional)</span>
                                </div>
                                <div class="ad-panel-body" style="padding:12px 15px;">
                                    <label class="ad-dropzone">
                                        <input type="file" name="award_letter_file" style="display:none;" onchange="document.getElementById('awardFileTxt').textContent = this.files[0] ? this.files[0].name : ''">
                                        <div style="font-size:12.5px; font-weight:700; color:#1565C0;">Drag &amp; drop files here or Click to Upload</div>
                                        <div id="awardFileTxt" style="font-size:11px; color:#64748B; margin-top:4px;">{{ $tender->award_letter_file ? basename($tender->award_letter_file) : 'Supports PDF, DOCX, JPG, PNG (Max 10 MB)' }}</div>
                                    </label>
                                </div>
                            </div>

                            <div class="ad-action-bar">
                                <button type="button" class="ad-btn-preview" onclick="adOpenPreview('Award Letter', document.getElementById('awardEditor').innerHTML)">Preview</button>
                                <button type="submit" name="action" value="issue" class="ad-btn-save">Save Record</button>
                                <a href="{{ route('tenders.award-documents.print', ['tender' => $tender->id, 'tab' => 'award-letter']) }}" target="_blank" class="ad-btn-print">Print / PDF</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- ======================================================== --}}
            {{-- TAB 4: CONTRACT DETAILS                                   --}}
            {{-- ======================================================== --}}
            <div id="tabPane-contract-details" style="display: {{ $activeTab === 'contract-details' ? 'block' : 'none' }};">
                <form method="POST" action="{{ route('tenders.award-documents.contract', $tender) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="ad-workspace">
                        <div class="ad-panel" style="border-color:#D8B4FE;">
                            <div class="ad-panel-head ad-panel-head-purple">
                                <div class="ad-panel-head-badge" style="background:rgba(255,255,255,0.2); color:#FFFFFF;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm2 10h8v2H8v-2z"/></svg>
                                </div>
                                <div>
                                    <div style="font-size:15px; font-weight:800; color:#FFFFFF;">Contract Details</div>
                                    <div style="font-size:11.5px; font-weight:500; color:#F3E8FF;">Record the contract / work order details after award of contract.</div>
                                </div>
                            </div>

                            <div class="ad-panel-body">
                                <div class="ad-form-row-3">
                                    <div>
                                        <label class="ad-label">Contract No. <span class="ad-req">*</span></label>
                                        <input type="text" name="contract_no" id="conNoInput" value="{{ $contractNoDefault }}" class="ad-input" required oninput="document.getElementById('conNoSummary').textContent = this.value;">
                                    </div>
                                    <div>
                                        <label class="ad-label">Contract Date <span class="ad-req">*</span></label>
                                        <input type="date" name="contract_date" value="{{ $contractDateDefault }}" class="ad-input" required>
                                    </div>
                                    <div>
                                        <label class="ad-label">Contract Value (PKR) <span class="ad-req">*</span></label>
                                        <input type="number" step="0.01" name="contract_value" value="{{ $contractValueDefault }}" class="ad-input" required oninput="document.getElementById('conValSummary').textContent = 'PKR ' + (parseFloat(this.value) || 0).toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2});">
                                    </div>
                                </div>

                                <div class="ad-form-row-3">
                                    <div>
                                        <label class="ad-label">Contract Type <span class="ad-req">*</span></label>
                                        @php $cType = old('contract_type', $tender->contract_type ?: 'Supply & Installation'); @endphp
                                        <select name="contract_type" class="ad-select" required>
                                            @foreach(['Supply & Installation', 'Supply Only', 'Civil Works', 'Maintenance & Repair', 'Consultancy / Services'] as $ct)
                                                <option value="{{ $ct }}" {{ $cType === $ct ? 'selected' : '' }}>{{ $ct }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="ad-label">Commencement Date <span class="ad-req">*</span></label>
                                        <input type="date" name="contract_commencement_date" value="{{ $contractStartDefault }}" class="ad-input" required>
                                    </div>
                                    <div>
                                        <label class="ad-label">Completion Date <span class="ad-req">*</span></label>
                                        <input type="date" name="contract_completion_date" value="{{ $contractEndDefault }}" class="ad-input" required>
                                    </div>
                                </div>

                                <div>
                                    <label class="ad-label">Contract Title / Description <span class="ad-req">*</span></label>
                                    <input type="text" name="contract_title" value="{{ old('contract_title', $tender->contract_title ?: $tender->title) }}" class="ad-input" required>
                                </div>

                                <div>
                                    <label class="ad-label">Contract Terms (Optional)</label>
                                    <textarea name="contract_terms" rows="2" placeholder="e.g. Delivery, Installation, Warranty, Payment Terms, etc." class="ad-textarea">{{ old('contract_terms', $tender->contract_terms) }}</textarea>
                                </div>

                                <div>
                                    <label class="ad-label">Attachments (Contract Document, Agreement, etc.)</label>
                                    <label class="ad-dropzone">
                                        <input type="file" name="contract_file" style="display:none;" onchange="document.getElementById('conFileTxt').textContent = this.files[0] ? this.files[0].name : ''">
                                        <div style="font-size:12.5px; font-weight:700; color:#1565C0;">Drag &amp; drop files here or Click to Upload</div>
                                        <div id="conFileTxt" style="font-size:11px; color:#64748B; margin-top:4px;">{{ $tender->contract_file ? basename($tender->contract_file) : 'Supports PDF, DOCX, JPG, PNG (Max 10 MB)' }}</div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div style="display:flex; flex-direction:column; gap:14px;">
                            <div class="ad-panel" style="border-color:#D8B4FE;">
                                <div class="ad-panel-head ad-panel-head-purple" style="padding:10px 15px;">
                                    <span style="font-size:14px; font-weight:800; color:#FFFFFF;">Contract Summary</span>
                                </div>
                                <div class="ad-panel-body" style="gap:4px; padding:12px 15px;">
                                    <div class="ad-detail-row"><span class="ad-detail-key">Tender No.</span><span class="ad-detail-val">{{ $tNo }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Awarded Vendor</span><span class="ad-detail-val">{{ $vendorDisplay }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Award Date</span><span class="ad-detail-val">{{ \Carbon\Carbon::parse($awardDateDefault)->format('d-M-Y') }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Contract No.</span><span class="ad-detail-val ad-badge-purple" id="conNoSummary">{{ $contractNoDefault }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Contract Value</span><span class="ad-detail-val ad-badge-green" id="conValSummary">PKR {{ number_format((float) $contractValueDefault, 2) }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Contract Period</span><span class="ad-detail-val ad-badge-amber">{{ \Carbon\Carbon::parse($contractStartDefault)->diffInDays(\Carbon\Carbon::parse($contractEndDefault)) }} Days</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Start Date</span><span class="ad-detail-val">{{ \Carbon\Carbon::parse($contractStartDefault)->format('d-M-Y') }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Completion Date</span><span class="ad-detail-val">{{ \Carbon\Carbon::parse($contractEndDefault)->format('d-M-Y') }}</span></div>
                                    <div class="ad-detail-row"><span class="ad-detail-key">Performance Security</span><span class="ad-detail-val ad-badge-purple">PKR {{ number_format($psAmount, 0) }}</span></div>
                                </div>
                            </div>

                            <div class="ad-action-bar">
                                <button type="button" class="ad-btn-preview" onclick="adOpenPreview('Contract Details Summary', '<p><strong>Contract No.:</strong> ' + document.getElementById('conNoSummary').textContent + '</p><p><strong>Vendor:</strong> {{ e($vendorDisplay) }}</p><p><strong>Value:</strong> ' + document.getElementById('conValSummary').textContent + '</p><p><strong>Title:</strong> {{ e($tender->contract_title ?: $tender->title) }}</p>')">Preview</button>
                                <button type="submit" class="ad-btn-save">Save Record</button>
                                <a href="{{ route('tenders.award-documents.print', ['tender' => $tender->id, 'tab' => 'contract-details']) }}" target="_blank" class="ad-btn-print">Print / PDF</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>

    {{-- DOCUMENT PREVIEW MODAL --}}
    <div id="adPreviewModal" class="ad-modal-backdrop" onclick="if(event.target===this)this.classList.remove('open')">
        <div class="ad-modal-card">
            <div style="background:linear-gradient(90deg,#0052B4,#0866D9); color:#FFFFFF; padding:13px 18px; display:flex; align-items:center; justify-content:space-between;">
                <span id="adPreviewTitle" style="font-weight:700; font-size:15px;">Document Preview</span>
                <button type="button" onclick="document.getElementById('adPreviewModal').classList.remove('open')" style="border:none;background:none;color:#FFFFFF;font-size:20px;cursor:pointer;">&times;</button>
            </div>
            <div id="adPreviewContent" style="padding:22px; overflow-y:auto; font-size:13.5px; line-height:1.65; color:#0F172A;"></div>
        </div>
    </div>

    <script>
        function adSwitchTab(tab) {
            var tabs = ['loi', 'performance-security', 'award-letter', 'contract-details'];
            var idleClasses = {
                'loi': 'ad-tab-loi-idle',
                'performance-security': 'ad-tab-ps-idle',
                'award-letter': 'ad-tab-award-idle',
                'contract-details': 'ad-tab-contract-idle'
            };
            var activeClasses = {
                'loi': 'active-loi',
                'performance-security': 'active-ps',
                'award-letter': 'active-award',
                'contract-details': 'active-contract'
            };

            tabs.forEach(function (t) {
                var btn = document.getElementById('tabBtn-' + t);
                var pane = document.getElementById('tabPane-' + t);
                if (t === tab) {
                    btn.className = 'ad-tab-btn ' + activeClasses[t];
                    pane.style.display = 'block';
                } else {
                    btn.className = 'ad-tab-btn ' + idleClasses[t];
                    pane.style.display = 'none';
                }
            });

            if (history.replaceState) {
                var url = new URL(window.location.href);
                url.searchParams.set('tab', tab);
                history.replaceState(null, '', url.toString());
            }
        }

        function adTogglePsType(val) {
            var isBg = val === 'bank_guarantee';
            document.getElementById('psRadioPO').classList.toggle('selected', !isBg);
            document.getElementById('psRadioBG').classList.toggle('selected', isBg);
            document.getElementById('psNoLabel').innerHTML = (isBg ? 'Guarantee No.' : 'Pay Order No.') + ' <span class="ad-req">*</span>';
            document.getElementById('psDateLabel').innerHTML = (isBg ? 'Issue Date' : 'Pay Order Date') + ' <span class="ad-req">*</span>';
            document.getElementById('psExpiryWrap').style.display = isBg ? 'block' : 'none';
            document.getElementById('psTypeSummary').textContent = isBg ? 'Bank Guarantee' : 'Pay Order';
        }

        function adUpdateLoiDates(val) {
            if (!val) return;
            var dt = new Date(val + 'T00:00:00');
            if (isNaN(dt.getTime())) return;
            var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
            var fmt = function (d) { return String(d.getDate()).padStart(2, '0') + '-' + months[d.getMonth()] + '-' + d.getFullYear(); };
            document.getElementById('loiIssueSummary').textContent = fmt(dt);
            dt.setDate(dt.getDate() + 7);
            document.getElementById('loiDueSummary').textContent = fmt(dt) + ' (7 Days)';
        }

        function adOpenPreview(title, html) {
            document.getElementById('adPreviewTitle').textContent = title;
            document.getElementById('adPreviewContent').innerHTML = html;
            document.getElementById('adPreviewModal').classList.add('open');
        }
    </script>
</x-app-layout>
