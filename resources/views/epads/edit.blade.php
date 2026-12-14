<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @php
        $initialStatus = old('status', $epad->canonicalStatusLabel() === 'Draft' ? 'Under Evaluation / Pending' : $epad->canonicalStatusLabel());
        $closingVal = old('closing_date', $epad->displayClosingDate()?->format('Y-m-d\TH:i') ?? now('Asia/Karachi')->format('Y-m-d\TH:i'));
        $awardDateVal = old('award_date', $epad->displayAwardDate()?->format('Y-m-d') ?? '');
        $loiDateVal = old('loi_issue_date', $epad->letter_of_intent_date ? \Carbon\Carbon::parse($epad->letter_of_intent_date)->format('Y-m-d') : '');
        $selectedCategory = old('procurement_type', in_array($epad->category, $procurementCategories, true) ? $epad->category : 'Goods');
        $selectedMethod = old('procurement_method', $epad->procurement_method ?: (in_array($epad->category, $procurementMethods, true) ? $epad->category : 'Petty Purchase'));
    @endphp

    <style>
        .epe-page,
        .epe-page * {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .epe-page {
            background: #F4F7FB;
            min-height: calc(100vh - 64px);
            padding: 18px 20px 36px;
        }
        .epe-shell {
            max-width: 1220px;
            margin: 0 auto;
            background: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
        }

        /* Master Layered Blue-Wave Banner */
        .epe-banner {
            position: relative;
            overflow: hidden;
            background: linear-gradient(105deg, #003A9B 0%, #0052B4 58%, #0284C7 100%);
            padding: 14px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .epe-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            width: 360px;
            opacity: 0.35;
            pointer-events: none;
        }
        .epe-banner-left {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 2;
        }
        .epe-banner-icon {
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
        .epe-banner-title {
            margin: 0;
            font-size: 21px;
            font-weight: 800;
            color: #FFFFFF;
            line-height: 1.2;
        }
        .epe-banner-sub {
            margin: 2px 0 0;
            font-size: 12px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.88);
        }
        .epe-ref-pill {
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

        .epe-body {
            padding: 16px 18px 20px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        /* Curved Tab Sections */
        .epe-section {
            border: 1.5px solid #BFDBFE;
            border-radius: 11px;
            background: #FFFFFF;
            overflow: hidden;
        }
        .epe-section-green {
            border-color: #86EFAC;
            background: #F4FBF6;
        }
        .epe-section-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #EFF5FF;
            border-bottom: 1.5px solid #BFDBFE;
            min-height: 36px;
            padding-right: 12px;
        }
        .epe-section-bar-green {
            background: #ECFDF5;
            border-bottom-color: #86EFAC;
        }
        .epe-section-bar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .epe-section-tab {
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
        .epe-section-tab-green {
            background: linear-gradient(90deg, #15803D 0%, #16A34A 100%);
        }

        .epe-sec-body { padding: 14px; display: flex; flex-direction: column; gap: 12px; }

        .epe-top-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
        }
        .epe-two-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
        .epe-award-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }

        .epe-field-with-icon {
            display: flex;
            align-items: flex-start;
            gap: 9px;
        }
        .epe-field-ico {
            width: 34px;
            height: 34px;
            margin-top: 20px;
            border-radius: 8px;
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            color: #0052B4;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .epe-field-ico-green {
            background: #ECFDF5;
            border-color: #86EFAC;
            color: #15803D;
        }
        .epe-field-inner { flex: 1; min-width: 0; }
        .epe-field-inner label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #0F172A;
            margin-bottom: 4px;
        }
        .epe-req { color: #DC2626; }
        .epe-input,
        .epe-select,
        .epe-textarea {
            width: 100%;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            padding: 0 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0F172A;
            background-color: #FFFFFF;
            outline: none;
        }
        .epe-input,
        .epe-select { height: 36px; }
        .epe-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            padding-right: 28px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23334155' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 9px center;
            cursor: pointer;
        }
        .epe-textarea {
            padding: 9px 11px;
            min-height: 60px;
            resize: vertical;
            line-height: 1.4;
        }
        .epe-input:focus,
        .epe-select:focus,
        .epe-textarea:focus {
            border-color: #0052B4;
            box-shadow: 0 0 0 3px rgba(0, 82, 180, 0.12);
        }

        .epe-amount-box {
            display: flex;
            align-items: center;
            height: 36px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            overflow: hidden;
            background: #FFFFFF;
        }
        .epe-pkr-tag {
            height: 100%;
            display: inline-flex;
            align-items: center;
            padding: 0 10px;
            background: #EFF6FF;
            border-right: 1px solid #CBD5E1;
            font-size: 12px;
            font-weight: 800;
            color: #1E3A8A;
        }
        .epe-amount-input {
            flex: 1;
            border: none;
            outline: none;
            padding: 0 10px;
            font-size: 13px;
            font-weight: 700;
            color: #0F172A;
            min-width: 0;
        }

        /* Status Radio Cards */
        .epe-status-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }
        .epe-status-card {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 9px 13px;
            border-radius: 8px;
            border: 1.5px solid #CBD5E1;
            cursor: pointer;
            font-size: 12.5px;
            font-weight: 700;
        }
        .epe-status-card input[type="radio"] { width: 16px; height: 16px; accent-color: #0052B4; }
        .epe-st-amber { background: #FFFBEB; border-color: #FDE68A; color: #78350F; }
        .epe-st-amber.is-selected { border-color: #D97706; box-shadow: 0 0 0 2px rgba(217, 119, 6, 0.2); }
        .epe-st-green { background: #ECFDF5; border-color: #86EFAC; color: #14532D; }
        .epe-st-green.is-selected { border-color: #16A34A; box-shadow: 0 0 0 2px rgba(22, 163, 74, 0.22); }
        .epe-st-red { background: #FEF2F2; border-color: #FECACA; color: #7F1D1D; }
        .epe-st-red.is-selected { border-color: #DC2626; box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.2); }

        /* Attached Documents Table */
        .epe-doc-table-wrap { padding: 12px 14px; overflow-x: auto; }
        .epe-doc-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #CBD5E1;
            min-width: 820px;
        }
        .epe-doc-table th {
            background: #E3F2FD;
            color: #111827;
            font-size: 12px;
            font-weight: 700;
            padding: 8px 10px;
            border: 1px solid #CBD5E1;
            text-align: left;
        }
        .epe-doc-table td {
            background: #FFFFFF;
            padding: 7px 10px;
            border: 1px solid #CBD5E1;
            font-size: 12.5px;
            vertical-align: middle;
        }
        .epe-doc-badge {
            display: inline-flex;
            padding: 2px 5px;
            border-radius: 4px;
            font-size: 9.5px;
            font-weight: 800;
            color: #FFFFFF;
            margin-right: 6px;
        }
        .epe-upload-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            height: 31px;
            padding: 0 10px;
            border-radius: 6px;
            border: 1.5px dashed #93C5FD;
            background: #EFF6FF;
            color: #0052B4;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }
        .epe-upload-btn:hover { background: #DBEAFE; }

        .epe-act-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            height: 28px;
            padding: 0 10px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }
        .epe-pill-view { background: #F8FAFC; border: 1px solid #CBD5E1; color: #0B5ED7; }
        .epe-pill-remove { background: #FEF2F2; border: 1px solid #FECACA; color: #B91C1C; }

        .epe-btn-add-doc {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            height: 28px;
            padding: 0 12px;
            border-radius: 6px;
            border: 1px solid #0052B4;
            background: #FFFFFF;
            color: #0052B4;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }
        .epe-btn-add-doc:hover { background: #EFF6FF; }

        /* Footer */
        .epe-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 4px;
            gap: 12px;
            flex-wrap: wrap;
        }
        .epe-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 37px;
            padding: 0 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }
        .epe-btn-cancel { background: #FFFFFF; border: 1.5px solid #CBD5E1; color: #0F172A; }
        .epe-btn-print { background: #FFFFFF; border: 1.5px solid #CBD5E1; color: #0F172A; }
        .epe-btn-update {
            background: linear-gradient(180deg, #1E6BE3 0%, #0052B4 100%);
            border: none;
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(0, 82, 180, 0.25);
        }

        .epe-alert { padding: 10px 14px; border-radius: 8px; font-size: 12.5px; font-weight: 600; }
        .epe-alert-ok { background: #ECFDF5; border: 1px solid #86EFAC; color: #166534; }
        .epe-alert-err { background: #FEF2F2; border: 1px solid #FCA5A5; color: #991B1B; }

        @media (max-width: 1100px) {
            .epe-top-grid,
            .epe-award-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 680px) {
            .epe-top-grid,
            .epe-two-grid,
            .epe-award-grid,
            .epe-status-grid { grid-template-columns: 1fr; }
        }
    </style>

    <div class="epe-page" x-data="{
        selectedStatus: @js($initialStatus),
        isDirty: false,
        newDocRows: [],
        replaceNames: {},
        get isAccepted() {
            return (this.selectedStatus || '').toLowerCase().includes('accept') || (this.selectedStatus || '').toLowerCase().includes('award');
        },
        addNewDocRow() {
            this.newDocRows.push({
                key: Date.now() + Math.random(),
                title: 'Supporting Document',
                pickedName: ''
            });
            this.isDirty = true;
        },
        removeNewDocRow(idx) {
            this.newDocRows.splice(idx, 1);
        },
        deleteAttachment(actionUrl, title) {
            if (!confirm('Are you sure you want to remove document \"' + title + '\"?')) return;
            const form = document.getElementById('ep-del-att-form');
            form.action = actionUrl;
            form.submit();
        },
        confirmCancel(url) {
            if (!this.isDirty || confirm('You have unsaved changes. Leave without saving?')) {
                window.location.href = url;
            }
        }
    }">
        <!-- Hidden Single Attachment Delete Form (avoids nested forms inside edit form) -->
        <form id="ep-del-att-form" method="POST" action="" style="display:none;">
            @csrf
            @method('DELETE')
        </form>

        <div class="epe-shell">

            <!-- Master Layered Blue-Wave Banner -->
            <div class="epe-banner">
                <svg class="epe-banner-wave" viewBox="0 0 400 110" preserveAspectRatio="none">
                    <path d="M90,110 C170,40 250,95 400,15 L400,110 Z" fill="#38BDF8" opacity="0.45"/>
                    <path d="M160,110 C240,55 310,85 400,35 L400,110 Z" fill="#FFFFFF" opacity="0.22"/>
                </svg>
                <div class="epe-banner-left">
                    <div class="epe-banner-icon">
                        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 113 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="epe-banner-title">Edit e-PADS Procurement Record</h1>
                        <p class="epe-banner-sub">Update existing e-PADS bid submission and award details</p>
                    </div>
                </div>
                <div class="epe-ref-pill">
                    e-PADS Ref. / Bid ID: {{ $epad->displayRefNo() }}
                </div>
            </div>

            <form method="POST" action="{{ route('epads.update', $epad) }}" enctype="multipart/form-data" class="epe-body" @input="isDirty = true" @change="isDirty = true">
                @csrf
                @method('PUT')

                @if(session('success'))
                    <div class="epe-alert epe-alert-ok">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="epe-alert epe-alert-err">
                        <strong>Please correct the following errors:</strong>
                        <ul style="margin:4px 0 0 18px; padding:0;">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Section 1: Procurement Information -->
                <div class="epe-section">
                    <div class="epe-section-bar">
                        <div class="epe-section-bar-left">
                            <div class="epe-section-tab">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/></svg>
                                <span>Procurement Information</span>
                            </div>
                        </div>
                        @if($epad->isDraft())
                            <span style="padding:3px 10px; border-radius:999px; background:#EEF2FF; color:#3730A3; border:1px solid #C7D2FE; font-size:11.5px; font-weight:700;">Currently Saved as Draft</span>
                        @endif
                    </div>

                    <div class="epe-sec-body">
                        <div class="epe-top-grid">
                            <div class="epe-field-with-icon">
                                <div class="epe-field-ico">
                                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <div class="epe-field-inner">
                                    <label>Vendor Name <span class="epe-req">*</span></label>
                                    <select name="company_id" class="epe-select">
                                        <option value="">-- Select Vendor --</option>
                                        @foreach($companies as $company)
                                            <option value="{{ $company->id }}" {{ (string) old('company_id', $epad->company_id) === (string) $company->id ? 'selected' : '' }}>
                                                {{ $company->company_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="epe-field-with-icon">
                                <div class="epe-field-ico">
                                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </div>
                                <div class="epe-field-inner">
                                    <label>Department Name <span class="epe-req">*</span></label>
                                    <select name="department_id" class="epe-select">
                                        <option value="">-- Select Department --</option>
                                        @foreach($departments as $dept)
                                            <option value="{{ $dept->id }}" {{ (string) old('department_id', $epad->department_id) === (string) $dept->id ? 'selected' : '' }}>
                                                {{ $dept->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="epe-field-with-icon">
                                <div class="epe-field-ico">
                                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2L2 7l10 5 10-5-10-5zM2 12l10 5 10-5M2 17l10 5 10-5"/></svg>
                                </div>
                                <div class="epe-field-inner">
                                    <label>Procurement Type <span class="epe-req">*</span></label>
                                    <select name="procurement_type" class="epe-select">
                                        @foreach($procurementCategories as $cat)
                                            <option value="{{ $cat }}" {{ $selectedCategory === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="epe-field-inner">
                                <label style="display:block; font-size:12px; font-weight:700; color:#0F172A; margin-bottom:4px;">Procurement Method <span class="epe-req">*</span></label>
                                <select name="procurement_method" class="epe-select">
                                    @foreach($procurementMethods as $method)
                                        <option value="{{ $method }}" {{ $selectedMethod === $method ? 'selected' : '' }}>{{ $method }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="epe-field-with-icon">
                                <div class="epe-field-ico">
                                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div class="epe-field-inner">
                                    <label>e-PADS Reference / Bid ID <span class="epe-req">*</span></label>
                                    <input type="text" name="ref_no" value="{{ old('ref_no', $epad->displayRefNo()) }}" class="epe-input" style="font-weight:700;">
                                </div>
                            </div>
                        </div>

                        <div class="epe-field-with-icon">
                            <div class="epe-field-ico" style="margin-top:18px;">
                                <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            </div>
                            <div class="epe-field-inner">
                                <label>Items / Work Description <span class="epe-req">*</span></label>
                                <textarea name="items_description" class="epe-textarea">{{ old('items_description', $epad->items_description) }}</textarea>
                            </div>
                        </div>

                        <div class="epe-two-grid">
                            <div class="epe-field-with-icon">
                                <div class="epe-field-ico">
                                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                </div>
                                <div class="epe-field-inner">
                                    <label>Closing Date &amp; Time <span class="epe-req">*</span></label>
                                    <input type="datetime-local" name="closing_date" value="{{ $closingVal }}" class="epe-input">
                                </div>
                            </div>

                            <div class="epe-field-with-icon">
                                <div class="epe-field-ico">
                                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><ellipse cx="12" cy="6" rx="7" ry="3"/><path d="M5 6v6c0 1.657 3.134 3 7 3s7-1.343 7-3V6M5 12v6c0 1.657 3.134 3 7 3s7-1.343 7-3v-6"/></svg>
                                </div>
                                <div class="epe-field-inner">
                                    <label>Bid Amount (PKR) <span class="epe-req">*</span></label>
                                    <div class="epe-amount-box">
                                        <span class="epe-pkr-tag">PKR</span>
                                        <input type="number" step="0.01" min="0" name="bid_amount"
                                               value="{{ old('bid_amount', number_format((float)($epad->budget ?? 0), 2, '.', '')) }}"
                                               class="epe-amount-input">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label style="display:block; font-size:12px; font-weight:700; color:#0F172A; margin-bottom:6px;">Bid Status <span class="epe-req">*</span></label>
                            <div class="epe-status-grid">
                                <label class="epe-status-card epe-st-amber" :class="{ 'is-selected': selectedStatus === 'Under Evaluation / Pending' }">
                                    <input type="radio" name="status" value="Under Evaluation / Pending" x-model="selectedStatus">
                                    <svg width="17" height="17" fill="none" stroke="#D97706" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                                    <span>Under Evaluation / Pending</span>
                                </label>

                                <label class="epe-status-card epe-st-green" :class="{ 'is-selected': selectedStatus === 'Accepted / Awarded' }">
                                    <input type="radio" name="status" value="Accepted / Awarded" x-model="selectedStatus">
                                    <svg width="17" height="17" fill="none" stroke="#16A34A" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <span>Accepted / Awarded</span>
                                </label>

                                <label class="epe-status-card epe-st-red" :class="{ 'is-selected': selectedStatus === 'Rejected / Disqualified' }">
                                    <input type="radio" name="status" value="Rejected / Disqualified" x-model="selectedStatus">
                                    <svg width="17" height="17" fill="none" stroke="#DC2626" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M15 9l-6 6M9 9l6 6"/></svg>
                                    <span>Rejected / Disqualified</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Conditional Award Details -->
                <div class="epe-section epe-section-green" x-show="isAccepted" x-cloak style="display:none;">
                    <div class="epe-section-bar epe-section-bar-green">
                        <div class="epe-section-bar-left">
                            <div class="epe-section-tab epe-section-tab-green">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-5-9a5 5 0 0010 0V5H7v7zm-3-5h3v4a3 3 0 01-3-3V7zm16 0h-3v4a3 3 0 003-3V7z"/></svg>
                                <span>Award Details</span>
                            </div>
                            <span style="font-size:12px; color:#334155;">Applicable when Bid Status is &ldquo;Accepted / Awarded&rdquo;</span>
                        </div>
                    </div>

                    <div class="epe-sec-body">
                        <div class="epe-award-grid">
                            <div class="epe-field-with-icon">
                                <div class="epe-field-ico epe-field-ico-green">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                </div>
                                <div class="epe-field-inner">
                                    <label>Award Date <span class="epe-req">*</span></label>
                                    <input type="date" name="award_date" value="{{ $awardDateVal }}" class="epe-input">
                                </div>
                            </div>

                            <div class="epe-field-with-icon">
                                <div class="epe-field-ico epe-field-ico-green">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><ellipse cx="12" cy="6" rx="7" ry="3"/><path d="M5 6v6c0 1.657 3.134 3 7 3s7-1.343 7-3V6M5 12v6c0 1.657 3.134 3 7 3s7-1.343 7-3v-6"/></svg>
                                </div>
                                <div class="epe-field-inner">
                                    <label>Award Value (PKR) <span class="epe-req">*</span></label>
                                    <input type="number" step="0.01" min="0" name="awarded_amount"
                                           value="{{ old('awarded_amount', $epad->awarded_amount !== null ? number_format((float)$epad->awarded_amount, 2, '.', '') : '') }}"
                                           class="epe-input" placeholder="e.g. 480000.00">
                                </div>
                            </div>

                            <div class="epe-field-with-icon">
                                <div class="epe-field-ico epe-field-ico-green">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div class="epe-field-inner">
                                    <label>LOI Reference No. <span class="epe-req">*</span></label>
                                    <input type="text" name="loi_ref_no" value="{{ old('loi_ref_no', $epad->letter_of_intent_ref) }}"
                                           class="epe-input" placeholder="e.g., LOI-PEC-2026-017">
                                </div>
                            </div>

                            <div class="epe-field-with-icon">
                                <div class="epe-field-ico epe-field-ico-green">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                </div>
                                <div class="epe-field-inner">
                                    <label>LOI Issue Date <span class="epe-req">*</span></label>
                                    <input type="date" name="loi_issue_date" value="{{ $loiDateVal }}" class="epe-input">
                                </div>
                            </div>
                        </div>

                        <div style="max-width:540px;">
                            <div class="epe-field-with-icon">
                                <div class="epe-field-ico epe-field-ico-green">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div class="epe-field-inner">
                                    <label>Contract / Work Order No.</label>
                                    <input type="text" name="work_order_no" value="{{ old('work_order_no', $epad->displayContractOrWorkOrder()) }}"
                                           class="epe-input" placeholder="e.g., WO-PEC-2026-045">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Attached Documents -->
                <div class="epe-section">
                    <div class="epe-section-bar">
                        <div class="epe-section-bar-left">
                            <div class="epe-section-tab">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                <span>Attached Documents</span>
                            </div>
                        </div>
                        <button type="button" class="epe-btn-add-doc" @click="addNewDocRow()">
                            <span>+ Add Document</span>
                        </button>
                    </div>

                    <div class="epe-doc-table-wrap">
                        <table class="epe-doc-table">
                            <thead>
                                <tr>
                                    <th style="width:42px; text-align:center;">#</th>
                                    <th style="width:260px;">Document Title <span class="epe-req">*</span></th>
                                    <th style="width:230px;">Current File</th>
                                    <th>Upload / Replace File (PDF, DOC, DOCX, ZIP)</th>
                                    <th style="width:170px; text-align:center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($epad->attachments as $idx => $att)
                                    @php
                                        $ext = strtoupper($att->file_type ?: 'PDF');
                                        $bg = $ext === 'ZIP' ? '#D97706' : (in_array($ext, ['DOC', 'DOCX']) ? '#2563EB' : '#DC2626');
                                    @endphp
                                    <tr>
                                        <td style="text-align:center; font-weight:700;">{{ $idx + 1 }}</td>
                                        <td>
                                            <input type="text" name="existing_titles[{{ $att->id }}]"
                                                   value="{{ old('existing_titles.' . $att->id, $att->title) }}"
                                                   class="epe-input" style="height:31px;">
                                        </td>
                                        <td>
                                            <span class="epe-doc-badge" style="background:{{ $bg }};">{{ $ext }}</span>
                                            <a href="{{ route('epads.attachments.view', [$epad, $att]) }}" target="_blank"
                                               style="color:#0B5ED7; font-weight:600; text-decoration:underline;">{{ $att->file_name }}</a>
                                            <span style="font-size:11px; color:#64748B;">({{ $att->formatted_size }})</span>
                                        </td>
                                        <td>
                                            <label class="epe-upload-btn">
                                                <input type="file" name="replace_files[{{ $att->id }}]" accept=".pdf,.doc,.docx,.zip" style="display:none;"
                                                       @change="replaceNames[{{ $att->id }}] = $event.target.files[0]?.name || ''">
                                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                                <span x-text="replaceNames[{{ $att->id }}] ? replaceNames[{{ $att->id }}] : 'Choose File / Replace'"></span>
                                            </label>
                                        </td>
                                        <td style="text-align:center;">
                                            <div style="display:inline-flex; gap:6px;">
                                                <a href="{{ route('epads.attachments.view', [$epad, $att]) }}" target="_blank" class="epe-act-pill epe-pill-view">
                                                    <span>View</span>
                                                </a>
                                                <button type="button" class="epe-act-pill epe-pill-remove"
                                                        @click="deleteAttachment('{{ route('epads.attachments.destroy', [$epad, $att]) }}', @js($att->title))">
                                                    <span>Remove</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr x-show="newDocRows.length === 0">
                                        <td colspan="5" style="text-align:center; padding:16px; color:#64748B; font-weight:600;">
                                            No documents uploaded yet. Click &ldquo;+ Add Document&rdquo; to attach files.
                                        </td>
                                    </tr>
                                @endforelse

                                <!-- Newly Added Document Rows -->
                                <template x-for="(row, rIdx) in newDocRows" :key="row.key">
                                    <tr>
                                        <td style="text-align:center; font-weight:700;" x-text="{{ $epad->attachments->count() }} + rIdx + 1"></td>
                                        <td>
                                            <input type="text" :name="`new_documents[${rIdx}][title]`" x-model="row.title" class="epe-input" style="height:31px;">
                                        </td>
                                        <td style="color:#64748B; font-size:12px;">
                                            <span x-text="row.pickedName ? row.pickedName : 'New Attachment'"></span>
                                        </td>
                                        <td>
                                            <label class="epe-upload-btn">
                                                <input type="file" :name="`new_documents[${rIdx}][file]`" accept=".pdf,.doc,.docx,.zip" style="display:none;"
                                                       @change="row.pickedName = $event.target.files[0]?.name || ''">
                                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                                <span x-text="row.pickedName ? 'Change File' : 'Choose File (Max 5 MB)'"></span>
                                            </label>
                                        </td>
                                        <td style="text-align:center;">
                                            <button type="button" class="epe-act-pill epe-pill-remove" @click="removeNewDocRow(rIdx)">Remove</button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Section 4: Remarks -->
                <div class="epe-section">
                    <div class="epe-section-bar">
                        <div class="epe-section-bar-left">
                            <div class="epe-section-tab">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                                <span>Remarks</span>
                            </div>
                        </div>
                    </div>
                    <div style="padding:12px 14px;">
                        <textarea name="remarks" class="epe-textarea" style="min-height:58px;"
                                  placeholder="Enter remarks, award notes, or evaluation instructions...">{{ old('remarks', $epad->remarks) }}</textarea>
                    </div>
                </div>

                <!-- Footer -->
                <div class="epe-footer">
                    <button type="button" class="epe-btn epe-btn-cancel" @click="confirmCancel('{{ route('epads.index') }}')">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M15 9l-6 6M9 9l6 6"/></svg>
                        <span>Cancel</span>
                    </button>

                    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                        <a href="{{ route('epads.show', $epad) }}?print=1" target="_blank" class="epe-btn epe-btn-print">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z"/></svg>
                            <span>Print</span>
                        </a>
                        <button type="submit" name="action" value="save" class="epe-btn epe-btn-update">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            <span>Update Record</span>
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
