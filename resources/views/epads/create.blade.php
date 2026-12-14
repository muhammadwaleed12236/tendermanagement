<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .epf-page,
        .epf-page * {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .epf-page {
            background: #F4F7FB;
            min-height: calc(100vh - 64px);
            padding: 18px 20px 36px;
        }
        .epf-shell {
            max-width: 1180px;
            margin: 0 auto;
            background: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
        }

        /* Master Layered Blue-Wave Banner */
        .epf-banner {
            position: relative;
            overflow: hidden;
            background: linear-gradient(105deg, #003A9B 0%, #0052B4 58%, #0284C7 100%);
            padding: 14px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .epf-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            width: 360px;
            opacity: 0.35;
            pointer-events: none;
        }
        .epf-banner-left {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 2;
        }
        .epf-banner-icon {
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
        .epf-banner-title {
            margin: 0;
            font-size: 21px;
            font-weight: 800;
            color: #FFFFFF;
            line-height: 1.2;
        }
        .epf-banner-sub {
            margin: 2px 0 0;
            font-size: 12px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.88);
        }
        .epf-ref-pill {
            position: relative;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.14);
            border: 1.5px solid rgba(255, 255, 255, 0.42);
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
        }

        .epf-body {
            padding: 18px 20px 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .epf-top-grid {
            display: grid;
            grid-template-columns: 1.15fr 1.15fr 0.85fr 1fr 0.95fr;
            gap: 12px;
        }
        .epf-two-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
        .epf-award-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }

        .epf-field label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: #0F172A;
            margin-bottom: 5px;
        }
        .epf-req { color: #DC2626; margin-left: 2px; }
        .epf-hint {
            margin-top: 4px;
            font-size: 11px;
            color: #64748B;
            line-height: 1.3;
        }
        .epf-input,
        .epf-select,
        .epf-textarea {
            width: 100%;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            padding: 0 11px;
            font-size: 13px;
            font-weight: 500;
            color: #0F172A;
            background-color: #FFFFFF;
            outline: none;
            transition: border-color 0.14s ease, box-shadow 0.14s ease;
        }
        .epf-input,
        .epf-select { height: 38px; }
        .epf-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            padding-right: 30px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23334155' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            cursor: pointer;
        }
        .epf-textarea {
            padding: 10px 12px;
            min-height: 76px;
            resize: vertical;
            line-height: 1.45;
        }
        .epf-input:focus,
        .epf-select:focus,
        .epf-textarea:focus {
            border-color: #0052B4;
            box-shadow: 0 0 0 3px rgba(0, 82, 180, 0.12);
        }

        /* Ref input with right pencil icon */
        .epf-icon-input-wrap {
            position: relative;
        }
        .epf-icon-input-wrap .epf-input { padding-right: 32px; font-weight: 700; }
        .epf-input-right-icon {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748B;
            pointer-events: none;
        }

        /* PKR Amount Input */
        .epf-amount-box {
            display: flex;
            align-items: center;
            height: 38px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            overflow: hidden;
            background: #FFFFFF;
        }
        .epf-amount-box:focus-within {
            border-color: #0052B4;
            box-shadow: 0 0 0 3px rgba(0, 82, 180, 0.12);
        }
        .epf-pkr-tag {
            height: 100%;
            display: inline-flex;
            align-items: center;
            padding: 0 11px;
            background: #EFF6FF;
            border-right: 1px solid #CBD5E1;
            font-size: 12px;
            font-weight: 800;
            color: #1E3A8A;
        }
        .epf-amount-input {
            flex: 1;
            border: none;
            outline: none;
            padding: 0 10px;
            font-size: 13.5px;
            font-weight: 700;
            color: #0F172A;
            min-width: 0;
        }
        .epf-amount-preview {
            padding: 0 12px;
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
            white-space: nowrap;
        }

        /* Curved Tab Sub-Sections */
        .epf-section {
            border: 1.5px solid #BFDBFE;
            border-radius: 10px;
            background: #FFFFFF;
            overflow: hidden;
        }
        .epf-section-green {
            border-color: #86EFAC;
            background: #F7FEE7;
        }
        .epf-section-bar {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #EFF5FF;
            border-bottom: 1.5px solid #BFDBFE;
            min-height: 36px;
            padding-right: 12px;
            justify-content: space-between;
        }
        .epf-section-bar-green {
            background: #ECFDF5;
            border-bottom: 1.5px solid #86EFAC;
        }
        .epf-section-bar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .epf-section-tab {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 700;
            padding: 7px 24px 7px 14px;
            border-bottom-right-radius: 24px;
        }
        .epf-section-tab-green {
            background: linear-gradient(90deg, #15803D 0%, #16A34A 100%);
        }
        .epf-section-note {
            font-size: 12px;
            font-weight: 500;
            color: #334155;
        }

        /* 3 Bid Status Radio Cards */
        .epf-status-grid {
            padding: 12px;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }
        .epf-status-card {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1.5px solid #CBD5E1;
            cursor: pointer;
            font-size: 13px;
            font-weight: 700;
            transition: all 0.14s ease;
            user-select: none;
        }
        .epf-status-card input[type="radio"] {
            width: 16px;
            height: 16px;
            accent-color: #0052B4;
            cursor: pointer;
        }
        .epf-st-amber { background: #FFFBEB; border-color: #FDE68A; color: #78350F; }
        .epf-st-amber.is-selected { border-color: #D97706; box-shadow: 0 0 0 2px rgba(217, 119, 6, 0.2); }
        .epf-st-green { background: #ECFDF5; border-color: #86EFAC; color: #14532D; }
        .epf-st-green.is-selected { border-color: #16A34A; box-shadow: 0 0 0 2px rgba(22, 163, 74, 0.22); }
        .epf-st-red { background: #FEF2F2; border-color: #FECACA; color: #7F1D1D; }
        .epf-st-red.is-selected { border-color: #DC2626; box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.2); }

        /* Dropzone + Multi-Document Table */
        .epf-dropzone-wrap {
            padding: 12px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .epf-dropzone {
            border: 1.8px dashed #93C5FD;
            border-radius: 10px;
            background: #F8FAFC;
            padding: 18px 16px;
            text-align: center;
            cursor: pointer;
            transition: background 0.15s ease, border-color 0.15s ease;
        }
        .epf-dropzone:hover,
        .epf-dropzone.is-dragover {
            background: #EFF6FF;
            border-color: #0052B4;
        }
        .epf-doc-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #CBD5E1;
        }
        .epf-doc-table th {
            background: #E3F2FD;
            color: #111827;
            font-size: 12px;
            font-weight: 700;
            padding: 7px 10px;
            border: 1px solid #CBD5E1;
            text-align: left;
        }
        .epf-doc-table td {
            background: #FFFFFF;
            padding: 7px 10px;
            border: 1px solid #CBD5E1;
            font-size: 12.5px;
            vertical-align: middle;
        }
        .epf-btn-sm {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            height: 30px;
            padding: 0 11px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid #CBD5E1;
            background: #FFFFFF;
            color: #0F172A;
            text-decoration: none;
        }
        .epf-btn-sm-blue { background: #EFF6FF; border-color: #93C5FD; color: #0052B4; }
        .epf-btn-sm-red { background: #FEF2F2; border-color: #FECACA; color: #B91C1C; }

        /* Footer Buttons */
        .epf-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 6px;
            gap: 12px;
            flex-wrap: wrap;
        }
        .epf-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 38px;
            padding: 0 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.14s ease;
        }
        .epf-btn-cancel { background: #FFFFFF; border: 1.5px solid #CBD5E1; color: #0F172A; }
        .epf-btn-cancel:hover { background: #F1F5F9; }
        .epf-btn-draft { background: #EFF6FF; border: 1.5px solid #93C5FD; color: #0F172A; }
        .epf-btn-draft:hover { background: #DBEAFE; }
        .epf-btn-save {
            background: linear-gradient(180deg, #1E6BE3 0%, #0052B4 100%);
            border: none;
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(0, 82, 180, 0.25);
        }
        .epf-btn-save:hover { background: linear-gradient(180deg, #1D5ED6 0%, #004396 100%); }

        .epf-errors {
            padding: 12px 14px;
            background: #FEF2F2;
            border: 1px solid #FCA5A5;
            border-radius: 9px;
            color: #991B1B;
            font-size: 12.5px;
        }
        .epf-errors ul { margin: 5px 0 0 18px; padding: 0; }

        @media (max-width: 1080px) {
            .epf-top-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .epf-award-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 680px) {
            .epf-top-grid,
            .epf-two-grid,
            .epf-award-grid,
            .epf-status-grid { grid-template-columns: 1fr; }
        }
    </style>

    <div class="epf-page" x-data="{
        selectedStatus: @js(old('status', 'Under Evaluation / Pending')),
        bidAmount: @js(old('bid_amount', '')),
        awardAmount: @js(old('awarded_amount', '')),
        isDirty: false,
        dragOver: false,
        docRows: [],
        get isAccepted() {
            return (this.selectedStatus || '').toLowerCase().includes('accept') || (this.selectedStatus || '').toLowerCase().includes('award');
        },
        get formattedBidAmount() {
            if (!this.bidAmount || isNaN(this.bidAmount)) return '0.00';
            return Number(this.bidAmount).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        },
        addEmptyDocRow() {
            this.docRows.push({
                key: Date.now() + Math.random(),
                title: this.docRows.length === 0 ? 'Letter of Intent (LOI)' : 'Supporting Document',
                fileName: '',
                fileSizeText: ''
            });
            this.isDirty = true;
        },
        removeDocRow(idx) {
            this.docRows.splice(idx, 1);
            this.isDirty = true;
        },
        handleDropFiles(files) {
            if (!files || !files.length) return;
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const idx = this.docRows.length;
                const defaultTitle = idx === 0 ? 'Letter of Intent (LOI)' : file.name.replace(/\.[^/.]+$/, '');
                const sizeText = file.size >= 1048576
                    ? (file.size / 1048576).toFixed(2) + ' MB'
                    : Math.max(1, Math.round(file.size / 1024)) + ' KB';
                this.docRows.push({
                    key: Date.now() + Math.random() + i,
                    title: defaultTitle,
                    fileName: file.name,
                    fileSizeText: sizeText,
                    pendingFile: file
                });
                this.$nextTick(() => {
                    const input = document.getElementById('ep-new-doc-file-' + idx);
                    if (input && typeof DataTransfer !== 'undefined') {
                        const dt = new DataTransfer();
                        dt.items.add(file);
                        input.files = dt.files;
                    }
                });
            }
            this.isDirty = true;
        },
        handleRowFileChange(idx, e) {
            const file = e.target.files && e.target.files[0];
            if (!file) return;
            this.docRows[idx].fileName = file.name;
            this.docRows[idx].fileSizeText = file.size >= 1048576
                ? (file.size / 1048576).toFixed(2) + ' MB'
                : Math.max(1, Math.round(file.size / 1024)) + ' KB';
            this.isDirty = true;
        },
        confirmCancel(url) {
            if (!this.isDirty || confirm('You have unsaved changes. Are you sure you want to leave without saving?')) {
                window.location.href = url;
            }
        }
    }">
        <div class="epf-shell">

            <!-- Master Layered Blue-Wave Banner -->
            <div class="epf-banner">
                <svg class="epf-banner-wave" viewBox="0 0 400 110" preserveAspectRatio="none">
                    <path d="M90,110 C170,40 250,95 400,15 L400,110 Z" fill="#38BDF8" opacity="0.45"/>
                    <path d="M160,110 C240,55 310,85 400,35 L400,110 Z" fill="#FFFFFF" opacity="0.22"/>
                </svg>
                <div class="epf-banner-left">
                    <div class="epf-banner-icon">
                        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="epf-banner-title">e-PADS Procurement Record</h1>
                        <p class="epf-banner-sub">Maintain bid submission and evaluation records</p>
                    </div>
                </div>
                <a href="{{ route('epads.index') }}" @click.prevent="confirmCancel('{{ route('epads.index') }}')" class="epf-ref-pill">
                    <span>&larr; EPADS Records &amp; Reports</span>
                </a>
            </div>

            <form method="POST" action="{{ route('epads.store') }}" enctype="multipart/form-data" class="epf-body" @input="isDirty = true" @change="isDirty = true">
                @csrf

                @if($errors->any())
                    <div class="epf-errors">
                        <strong>Please correct the following validation errors:</strong>
                        <ul>
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Row 1: Vendor, Department, Category, Method, Ref ID -->
                <div class="epf-top-grid">
                    <div class="epf-field">
                        <label>Vendor Name <span class="epf-req">*</span></label>
                        <select name="company_id" class="epf-select">
                            <option value="">-- Select Vendor --</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}" {{ (string) old('company_id') === (string) $company->id ? 'selected' : '' }}>
                                    {{ $company->company_name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="epf-hint">Select registered vendor / bidder from list</div>
                    </div>

                    <div class="epf-field">
                        <label>Department Name <span class="epf-req">*</span></label>
                        <select name="department_id" class="epf-select">
                            <option value="">-- Select Procuring Department --</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ (string) old('department_id') === (string) $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="epf-hint">Select the procuring government agency or department</div>
                    </div>

                    <div class="epf-field">
                        <label>Procurement Type <span class="epf-req">*</span></label>
                        <select name="procurement_type" class="epf-select">
                            @foreach($procurementCategories as $cat)
                                <option value="{{ $cat }}" {{ old('procurement_type', 'Goods') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                        <div class="epf-hint">Procurement category (Goods / Works / Services)</div>
                    </div>

                    <div class="epf-field">
                        <label>Procurement Method <span class="epf-req">*</span></label>
                        <select name="procurement_method" class="epf-select">
                            @foreach($procurementMethods as $method)
                                <option value="{{ $method }}" {{ old('procurement_method', 'Petty Purchase') === $method ? 'selected' : '' }}>{{ $method }}</option>
                            @endforeach
                        </select>
                        <div class="epf-hint">Select procurement / bidding procedure method</div>
                    </div>

                    <div class="epf-field">
                        <label>e-PADS Reference / Bid ID <span class="epf-req">*</span></label>
                        <div class="epf-icon-input-wrap">
                            <input type="text" name="ref_no" value="{{ old('ref_no', $suggestedRefNo) }}" class="epf-input" placeholder="e.g., EP-2026-9842">
                            <svg class="epf-input-right-icon" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </div>
                        <div class="epf-hint">Unique ID in format EP-YYYY-NNNN</div>
                    </div>
                </div>

                <!-- Row 2: Items / Work Description -->
                <div class="epf-field">
                    <label>Items / Work Description <span class="epf-req">*</span></label>
                    <textarea name="items_description" class="epf-textarea"
                              placeholder="e.g. Split Unit 2 Tone, T3 Compressor, with Stabilizer, Stand and Installation Charges including Transportation...">{{ old('items_description') }}</textarea>
                    <div class="epf-hint">Provide a detailed description of the items, materials, or scope of work as advertised in the tender notice.</div>
                </div>

                <!-- Row 3: Closing Date & Time + Bid Amount -->
                <div class="epf-two-grid">
                    <div class="epf-field">
                        <label>Closing Date &amp; Time <span class="epf-req">*</span></label>
                        <input type="datetime-local" name="closing_date"
                               value="{{ old('closing_date', now('Asia/Karachi')->format('Y-m-d\TH:i')) }}"
                               class="epf-input">
                        <div class="epf-hint">Official submission closing deadline on e-PADS (PKT)</div>
                    </div>

                    <div class="epf-field">
                        <label>Bid Amount (PKR) <span class="epf-req">*</span></label>
                        <div class="epf-amount-box">
                            <span class="epf-pkr-tag">PKR</span>
                            <input type="number" step="0.01" min="0" name="bid_amount" x-model="bidAmount"
                                   class="epf-amount-input" placeholder="e.g. 250000">
                            <span class="epf-amount-preview" x-text="formattedBidAmount">0.00</span>
                        </div>
                        <div class="epf-hint">Enter total submitted quotation / tender bid amount in PKR</div>
                    </div>
                </div>

                <!-- Bid Status Section -->
                <div class="epf-section">
                    <div class="epf-section-bar">
                        <div class="epf-section-bar-left">
                            <div class="epf-section-tab">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                                <span>Bid Status *</span>
                            </div>
                            <span class="epf-section-note">Is this bid accepted or rejected? (Evaluation Status)</span>
                        </div>
                    </div>

                    <div class="epf-status-grid">
                        <label class="epf-status-card epf-st-amber" :class="{ 'is-selected': selectedStatus === 'Under Evaluation / Pending' }">
                            <input type="radio" name="status" value="Under Evaluation / Pending" x-model="selectedStatus">
                            <svg width="17" height="17" fill="none" stroke="#D97706" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                            <span>Under Evaluation / Pending</span>
                        </label>

                        <label class="epf-status-card epf-st-green" :class="{ 'is-selected': selectedStatus === 'Accepted / Awarded' }">
                            <input type="radio" name="status" value="Accepted / Awarded" x-model="selectedStatus">
                            <svg width="17" height="17" fill="none" stroke="#16A34A" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            <span>Accepted / Awarded</span>
                        </label>

                        <label class="epf-status-card epf-st-red" :class="{ 'is-selected': selectedStatus === 'Rejected / Disqualified' }">
                            <input type="radio" name="status" value="Rejected / Disqualified" x-model="selectedStatus">
                            <svg width="17" height="17" fill="none" stroke="#DC2626" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M15 9l-6 6M9 9l6 6"/></svg>
                            <span>Rejected / Disqualified</span>
                        </label>
                    </div>
                </div>

                <!-- Conditional Award Details (Shown when Accepted / Awarded is selected) -->
                <div class="epf-section epf-section-green" x-show="isAccepted" x-cloak style="display:none;">
                    <div class="epf-section-bar epf-section-bar-green">
                        <div class="epf-section-bar-left">
                            <div class="epf-section-tab epf-section-tab-green">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-5-9a5 5 0 0010 0V5H7v7zm-3-5h3v4a3 3 0 01-3-3V7zm16 0h-3v4a3 3 0 003-3V7z"/></svg>
                                <span>Award Details</span>
                            </div>
                            <span class="epf-section-note">Applicable when Bid Status is &ldquo;Accepted / Awarded&rdquo;</span>
                        </div>
                    </div>

                    <div style="padding:12px; display:flex; flex-direction:column; gap:12px;">
                        <div class="epf-award-grid">
                            <div class="epf-field">
                                <label>Award Date <span class="epf-req">*</span></label>
                                <input type="date" name="award_date" value="{{ old('award_date') }}" class="epf-input">
                            </div>
                            <div class="epf-field">
                                <label>Award Value (PKR) <span class="epf-req">*</span></label>
                                <input type="number" step="0.01" min="0" name="awarded_amount" x-model="awardAmount"
                                       class="epf-input" placeholder="e.g. 480000.00">
                                <div class="epf-hint">If different from Bid Amount, state reason in Remarks</div>
                            </div>
                            <div class="epf-field">
                                <label>LOI Reference No. <span class="epf-req">*</span></label>
                                <input type="text" name="loi_ref_no" value="{{ old('loi_ref_no') }}"
                                       class="epf-input" placeholder="e.g., LOI-PEC-2026-017">
                            </div>
                            <div class="epf-field">
                                <label>LOI Issue Date <span class="epf-req">*</span></label>
                                <input type="date" name="loi_issue_date" value="{{ old('loi_issue_date') }}" class="epf-input">
                            </div>
                        </div>
                        <div style="max-width:540px;">
                            <div class="epf-field">
                                <label>Contract / Work Order No.</label>
                                <input type="text" name="work_order_no" value="{{ old('work_order_no') }}"
                                       class="epf-input" placeholder="e.g., WO-PEC-2026-045">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Documents Upload Section (Multiple Titled Documents + Drag & Drop, PDF/DOC/DOCX/ZIP up to 5MB) -->
                <div class="epf-section">
                    <div class="epf-section-bar">
                        <div class="epf-section-bar-left">
                            <div class="epf-section-tab">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                <span>Letter of Intent (LOI) / Supporting Documents</span>
                            </div>
                            <span class="epf-section-note">Upload Letter of Intent (LOI) once bid is accepted/awarded (or other supporting documents).</span>
                        </div>
                        <button type="button" class="epf-btn-sm epf-btn-sm-blue" @click="addEmptyDocRow()">
                            <span>+ Add Document Row</span>
                        </button>
                    </div>

                    <div class="epf-dropzone-wrap">
                        <input type="file" id="ep-drop-picker" multiple accept=".pdf,.doc,.docx,.zip" style="display:none;"
                               @change="handleDropFiles($event.target.files); $event.target.value=''">
                        <div class="epf-dropzone" :class="{ 'is-dragover': dragOver }"
                             @click="document.getElementById('ep-drop-picker').click()"
                             @dragover.prevent="dragOver = true"
                             @dragleave.prevent="dragOver = false"
                             @drop.prevent="dragOver = false; handleDropFiles($event.dataTransfer.files)">
                            <div style="display:inline-flex; align-items:center; gap:9px; color:#0F172A; font-size:14px; font-weight:700;">
                                <svg width="24" height="24" fill="none" stroke="#0052B4" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                <span>Drag &amp; Drop Files Here or Click to Browse</span>
                            </div>
                            <div style="margin-top:4px; font-size:12px; color:#475569; font-weight:500;">
                                Accepted Formats: PDF, DOC, DOCX, ZIP &nbsp;|&nbsp; Maximum File Size: 5 MB
                            </div>
                        </div>

                        <template x-if="docRows.length > 0">
                            <table class="epf-doc-table">
                                <thead>
                                    <tr>
                                        <th style="width:45px; text-align:center;">#</th>
                                        <th style="width:260px;">Document Title *</th>
                                        <th>Select File (PDF, DOC, DOCX, ZIP)</th>
                                        <th style="width:100px; text-align:center;">Size</th>
                                        <th style="width:95px; text-align:center;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(row, idx) in docRows" :key="row.key">
                                        <tr>
                                            <td style="text-align:center; font-weight:700;" x-text="idx + 1"></td>
                                            <td>
                                                <input type="text" :name="`documents[${idx}][title]`" x-model="row.title" class="epf-input" style="height:32px;">
                                            </td>
                                            <td>
                                                <div style="display:flex; align-items:center; gap:10px;">
                                                    <input type="file" :id="`ep-new-doc-file-${idx}`" :name="`documents[${idx}][file]`"
                                                           accept=".pdf,.doc,.docx,.zip" class="epf-input" style="height:32px; padding:4px 8px;"
                                                           @change="handleRowFileChange(idx, $event)">
                                                    <span x-show="row.fileName" style="font-size:12px; color:#0B5ED7; font-weight:600; white-space:nowrap;" x-text="row.fileName"></span>
                                                </div>
                                            </td>
                                            <td style="text-align:center; color:#475569; font-weight:600;" x-text="row.fileSizeText || '—'"></td>
                                            <td style="text-align:center;">
                                                <button type="button" class="epf-btn-sm epf-btn-sm-red" @click="removeDocRow(idx)">Remove</button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </template>
                    </div>
                </div>

                <!-- Remarks Section -->
                <div class="epf-section">
                    <div class="epf-section-bar">
                        <div class="epf-section-bar-left">
                            <div class="epf-section-tab">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                                <span>Remarks</span>
                            </div>
                        </div>
                    </div>
                    <div style="padding:12px;">
                        <textarea name="remarks" class="epf-textarea" style="min-height:62px;"
                                  placeholder="Optional notes or evaluation remarks...">{{ old('remarks') }}</textarea>
                    </div>
                </div>

                <!-- Footer Buttons -->
                <div class="epf-footer">
                    <button type="button" class="epf-btn epf-btn-cancel" @click="confirmCancel('{{ route('epads.index') }}')">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M15 9l-6 6M9 9l6 6"/></svg>
                        <span>Cancel</span>
                    </button>

                    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                        <button type="submit" name="action" value="draft" class="epf-btn epf-btn-draft">
                            <svg width="16" height="16" fill="none" stroke="#0052B4" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Save Draft</span>
                        </button>
                        <button type="submit" name="action" value="save" class="epf-btn epf-btn-save">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            <span>Save Record</span>
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
