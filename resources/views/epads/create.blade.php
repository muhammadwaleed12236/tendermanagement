<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .epf-page,
        .epf-page *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .epf-page i[class*="fa-"] {
            box-sizing: border-box;
            line-height: 1;
        }
        .epf-page {
            background: #F4F7FB;
            min-height: calc(100vh - 64px);
            padding: 18px 20px 36px;
            --epf-tab-w: 410px;
        }
        .epf-shell {
            max-width: 1220px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* 1. MASTER HEADER BANNER (Locked PDF Standard) */
        .epf-banner {
            width: 100%;
            min-height: 92px;
            padding: 16px 24px;
            border-radius: 14px;
            border: 2px solid #FFFFFF;
            background: linear-gradient(90deg, #0052B4 0%, #0066CC 52%, #0073E6 100%);
            box-shadow: 0px 4px 12px rgba(0, 65, 130, 0.15);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .epf-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }
        .epf-banner-secretariat {
            display: none;
            position: absolute;
            right: 22px;
            bottom: 0;
            z-index: 1;
            opacity: 0.20;
            pointer-events: none;
            line-height: 0;
        }
        @media (min-width: 768px) {
            .epf-banner-secretariat { display: block; }
        }
        .epf-banner-left {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 3;
            min-width: 0;
        }
        .epf-banner-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #FF9800;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
        }
        .epf-banner-divider {
            width: 2px;
            height: 44px;
            background: rgba(255, 255, 255, 0.65);
            margin: 0 16px;
            flex-shrink: 0;
        }
        .epf-banner-title {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 28px;
            letter-spacing: -0.01em;
        }
        .epf-banner-sub {
            margin: 2px 0 0;
            font-size: 13px;
            font-weight: 400;
            color: #E3F2FD;
            line-height: 18px;
        }
        .epf-ref-pill {
            position: relative;
            z-index: 3;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 38px;
            padding: 0 16px;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.48);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: background 0.15s ease;
        }
        .epf-ref-pill:hover { background: rgba(255, 255, 255, 0.28); color: #FFFFFF; }

        .epf-body {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 14px;
            padding: 18px 20px 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.08);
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
            border: 1.5px solid #9DC0EC;
            border-radius: 8px;
            padding: 0 11px;
            font-size: 13px;
            font-weight: 500;
            color: #0F172A;
            background-color: #FFFFFF;
            outline: none;
            box-shadow: 0 2px 5px rgba(21, 101, 192, 0.06);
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
            font-weight: 600 !important;
        }
        .epf-select option { font-weight: 600; }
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
            border: 1.5px solid #9DC0EC;
            border-radius: 8px;
            overflow: hidden;
            background: #FFFFFF;
            box-shadow: 0 2px 5px rgba(21, 101, 192, 0.06);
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
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            --tw-ring-shadow: 0 0 #0000 !important;
            background: transparent !important;
            padding: 0 10px;
            font-size: 13.5px;
            font-weight: 700;
            color: #0F172A;
            min-width: 0;
        }
        .epf-amount-input:focus {
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            --tw-ring-shadow: 0 0 #0000 !important;
        }
        .epf-amount-preview {
            padding: 0 12px;
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
            white-space: nowrap;
        }

        /* Curved Tab Sub-Sections (Locked PDF Standard, Equal Width) */
        .epf-section {
            border: 2px solid #1565C0;
            border-radius: 14px;
            background: #FFFFFF;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11);
        }
        .epf-section-green {
            border-color: #16A34A;
            background: #F7FEE7;
        }
        .epf-section-bar {
            display: flex;
            align-items: stretch;
            gap: 10px;
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            min-height: 48px;
            padding-right: 14px;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .epf-section-bar-green {
            background: #ECFDF5;
            border-bottom: 1.5px solid #86EFAC;
        }
        .epf-section-bar-left {
            display: flex;
            align-items: stretch;
            gap: 10px;
            flex-wrap: wrap;
        }
        .epf-tab-group {
            display: flex;
            align-items: stretch;
            flex: 0 0 auto;
            max-width: 100%;
        }
        .epf-section-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 14.5px;
            font-weight: 700;
            line-height: 20px;
            padding: 7px 14px;
            width: var(--epf-tab-w, 410px);
            white-space: nowrap;
        }
        .epf-section-tab-green {
            background: linear-gradient(90deg, #15803D 0%, #16A34A 100%);
        }
        .epf-tab-ico {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #FFFFFF;
            color: #0866D9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 1px 4px rgba(0, 38, 100, 0.16);
        }
        .epf-section-tab-green .epf-tab-ico { color: #15803D; }
        .epf-tab-ico i { font-size: 16px; }
        .epf-tab-ico svg { width: 20px; height: 20px; display: block; }
        .epf-curved-cap {
            width: 34px;
            height: auto;
            min-height: 48px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }
        @media (max-width: 640px) {
            .epf-tab-group { width: 100%; }
            .epf-section-tab { width: auto; flex: 1; }
        }
        .epf-section-note {
            display: inline-flex;
            align-items: center;
            font-size: 12px;
            font-weight: 600;
            color: #334155;
            padding: 6px 0;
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
        .epf-dropzone.has-file {
            background: #ECFDF5;
            border: 1.8px solid #22C55E;
            box-shadow: 0 2px 8px rgba(22, 163, 74, 0.10);
        }
        .epf-doc-table-scroll {
            overflow-x: auto;
            border: 1.5px solid #5B9BD5;
            border-radius: 14px;
            padding: 5px;
            background: #FFFFFF;
            box-shadow: 0 2px 8px rgba(15, 41, 74, 0.05);
            scrollbar-width: thin;
            scrollbar-color: #0866D9 #EAF2FD;
        }
        .epf-doc-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 3px 3px;
            background: #FFFFFF;
        }
        .epf-doc-table th {
            background: #E3F2FD;
            color: #111827;
            font-size: 12px;
            font-weight: 600;
            padding: 8px 9px;
            border: 1px solid #C5DDF7;
            border-radius: 7px;
            text-align: center;
            white-space: nowrap;
            line-height: 1.22;
        }
        .epf-doc-table td {
            background: #FFFFFF;
            padding: 6px 9px;
            border: 1px solid #E3F2FD;
            border-radius: 6px;
            font-size: 12.5px;
            font-weight: 400;
            text-align: center;
            vertical-align: middle;
        }
        .epf-btn-sm {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 32px;
            padding: 0 13px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid #CBD5E1;
            background: #FFFFFF;
            color: #0F172A;
            text-decoration: none;
            align-self: center;
        }
        .epf-btn-sm-blue { background: linear-gradient(180deg, #1D75F0, #0C52C9); border-color: #0B4AB8; color: #FFFFFF; box-shadow: 0 2px 6px rgba(13, 82, 201, 0.2); }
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
            height: 40px;
            padding: 0 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.14s ease;
        }
        .epf-btn-cancel { background: #FFFFFF; border: 1.5px solid #CBD5E1; color: #0F172A; }
        .epf-btn-cancel:hover { background: #F1F5F9; }
        .epf-btn-draft { background: #EFF6FF; border: 1.5px solid #93C5FD; color: #0B2863; }
        .epf-btn-draft:hover { background: #DBEAFE; }
        .epf-btn-save {
            height: 40px;
            padding: 0 18px;
            border-radius: 10px;
            background: linear-gradient(180deg, #008A20 0%, #006614 100%);
            border: 1.5px solid #22C55E;
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 3px 9px rgba(0, 102, 20, 0.25);
        }
        .epf-btn-save:hover { filter: brightness(1.06); }
        .epf-btn-sep {
            width: 1.5px;
            height: 19px;
            background: rgba(255, 255, 255, 0.72);
            border-radius: 1px;
            flex-shrink: 0;
        }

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

            <!-- Master Header Banner (Locked PDF Standard) -->
            <div class="epf-banner">
                <svg class="epf-banner-wave" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5" fill-opacity="0.60" />
                    <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6" fill-opacity="0.45" />
                </svg>

                <div class="epf-banner-secretariat" aria-hidden="true">
                    <svg width="210" height="78" viewBox="0 0 240 86" fill="none">
                        <rect x="119" y="2" width="2" height="12" fill="#FFFFFF" />
                        <path d="M121 2.5H131L128.5 5.5L131 8.5H121V2.5Z" fill="#FFFFFF" />
                        <rect x="114" y="14" width="12" height="3.5" rx="1" fill="#FFFFFF" />
                        <path d="M98 34C98 22.5 107.8 16 120 16C132.2 16 142 22.5 142 34H98Z" fill="#FFFFFF" />
                        <rect x="93" y="34" width="54" height="5" rx="1" fill="#FFFFFF" fill-opacity="0.95" />
                        <polygon points="120,37 152,48 88,48" fill="#FFFFFF" />
                        <rect x="86" y="48" width="68" height="3" fill="#FFFFFF" />
                        <rect x="91" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="101" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="111" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="124" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="134" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="144" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="84" y="72" width="72" height="14" fill="#FFFFFF" />
                        <path d="M114 86V78C114 74.8 116.7 72.5 120 72.5C123.3 72.5 126 74.8 126 78V86H114Z" fill="#0066CC" />
                        <rect x="38" y="54" width="46" height="32" fill="#FFFFFF" fill-opacity="0.92" />
                        <rect x="36" y="51" width="48" height="3" fill="#FFFFFF" />
                        <rect x="156" y="54" width="46" height="32" fill="#FFFFFF" fill-opacity="0.92" />
                        <rect x="156" y="51" width="48" height="3" fill="#FFFFFF" />
                    </svg>
                </div>

                <div class="epf-banner-left">
                    <div class="epf-banner-icon" aria-hidden="true">
                        <svg width="31" height="31" viewBox="0 0 28 28" fill="none">
                            <path d="M6.5 4.5C6.5 3.67157 7.17157 3 8 3H16L21 8V22C21 22.8284 20.3284 23.5 19.5 23.5H8C7.17157 23.5 6.5 22.8284 6.5 22V4.5Z" fill="#FFFFFF" />
                            <path d="M16 3L21 8H17C16.4477 8 16 7.55228 16 7V3Z" fill="#FFE0B2" />
                            <rect x="9.5" y="10.5" width="7.5" height="1.8" rx="0.9" fill="#FF9800" />
                            <rect x="9.5" y="14" width="5.5" height="1.8" rx="0.9" fill="#FF9800" />
                            <circle cx="19.5" cy="19.5" r="5" fill="#FFFFFF" stroke="#FF9800" stroke-width="1.5" />
                            <path d="M17.3 19.5L18.9 21.1L21.9 18.1" stroke="#FF9800" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div class="epf-banner-divider" aria-hidden="true"></div>
                    <div>
                        <h1 class="epf-banner-title">Create e-PADS Procurement Record</h1>
                        <p class="epf-banner-sub">Maintain e-PADS Bid Submission, Evaluation Status &amp; Supporting Documents</p>
                    </div>
                </div>
                <a href="{{ route('epads.index') }}" @click.prevent="confirmCancel('{{ route('epads.index') }}')" class="epf-ref-pill">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7 7-7-7 7-7"/></svg>
                    <span>EPADS Records &amp; Reports</span>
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
                            <div class="epf-tab-group">
                                <div class="epf-section-tab">
                                    <span class="epf-tab-ico" aria-hidden="true"><i class="fa-solid fa-scale-balanced"></i></span>
                                    <span>Bid Status *</span>
                                </div>
                                <svg class="epf-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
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
                            <div class="epf-tab-group">
                                <div class="epf-section-tab epf-section-tab-green">
                                    <span class="epf-tab-ico" aria-hidden="true"><i class="fa-solid fa-trophy"></i></span>
                                    <span>Award Details</span>
                                </div>
                                <svg class="epf-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#16A34A"/></svg>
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
                            <div class="epf-tab-group">
                                <div class="epf-section-tab">
                                    <span class="epf-tab-ico" aria-hidden="true"><i class="fa-solid fa-paperclip"></i></span>
                                    <span>Letter of Intent (LOI) / Supporting Documents</span>
                                </div>
                                <svg class="epf-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                            <span class="epf-section-note">Upload Letter of Intent (LOI) or supporting documents.</span>
                        </div>
                        <button type="button" class="epf-btn-sm epf-btn-sm-blue" @click="addEmptyDocRow()">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 8v8m4-4H8"/></svg>
                            <span>Add Document Row</span>
                        </button>
                    </div>

                    <div class="epf-dropzone-wrap">
                        <input type="file" id="ep-drop-picker" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.zip" style="display:none;"
                               @change="handleDropFiles($event.target.files); $event.target.value=''">
                        <div class="epf-dropzone" :class="{ 'is-dragover': dragOver, 'has-file': docRows.length > 0 }"
                             @click="document.getElementById('ep-drop-picker').click()"
                             @dragover.prevent="dragOver = true"
                             @dragleave.prevent="dragOver = false"
                             @drop.prevent="dragOver = false; handleDropFiles($event.dataTransfer.files)">
                            <div style="display:inline-flex; align-items:center; gap:9px; font-size:14px; font-weight:700;"
                                 :style="{ color: docRows.length > 0 ? '#15803D' : '#0F172A' }">
                                <svg width="24" height="24" fill="none" :stroke="docRows.length > 0 ? '#16A34A' : '#0052B4'" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                <span x-text="docRows.length > 0 ? (docRows.length + ' File(s) Attached — Click or Drop More') : 'Drag & Drop Files Here or Click to Browse'"></span>
                            </div>
                            <div style="margin-top:4px; font-size:12px; color:#475569; font-weight:500;">
                                Accepted Formats: PDF, DOC, DOCX, JPEG, PNG, ZIP &nbsp;|&nbsp; Maximum File Size: 10 MB
                            </div>
                        </div>

                        <template x-if="docRows.length > 0">
                            <div class="epf-doc-table-scroll">
                                <table class="epf-doc-table">
                                    <thead>
                                        <tr>
                                            <th style="white-space:nowrap; text-align:center;">Sr. No.</th>
                                            <th style="width:260px;">Document Title *</th>
                                            <th>Select File<br>(PDF, DOC, DOCX, JPEG, PNG, ZIP)</th>
                                            <th style="width:100px; text-align:center;">Size</th>
                                            <th style="width:105px; text-align:center;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template x-for="(row, idx) in docRows" :key="row.key">
                                            <tr>
                                                <td style="text-align:center; font-weight:500;" x-text="idx + 1"></td>
                                                <td>
                                                    <input type="text" :name="`documents[${idx}][title]`" x-model="row.title" class="epf-input" style="height:32px;">
                                                </td>
                                                <td>
                                                    <div style="display:flex; align-items:center; gap:10px;">
                                                        <input type="file" :id="`ep-new-doc-file-${idx}`" :name="`documents[${idx}][file]`"
                                                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.zip" class="epf-input" style="height:32px; padding:4px 8px;"
                                                               @change="handleRowFileChange(idx, $event)">
                                                        <span x-show="row.fileName" style="font-size:12px; color:#0B5ED7; font-weight:600; white-space:nowrap;" x-text="row.fileName"></span>
                                                    </div>
                                                </td>
                                                <td style="text-align:center; color:#475569;" x-text="row.fileSizeText || '—'"></td>
                                                <td style="text-align:center;">
                                                    <button type="button" class="epf-btn-sm epf-btn-sm-red" @click="removeDocRow(idx)">
                                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18m-2 0v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                                                        <span>Remove</span>
                                                    </button>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Remarks Section -->
                <div class="epf-section">
                    <div class="epf-section-bar">
                        <div class="epf-section-bar-left">
                            <div class="epf-tab-group">
                                <div class="epf-section-tab">
                                    <span class="epf-tab-ico" aria-hidden="true"><i class="fa-solid fa-comment-dots"></i></span>
                                    <span>Remarks</span>
                                </div>
                                <svg class="epf-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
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
                        <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M15 9l-6 6M9 9l6 6"/></svg>
                        <span>Cancel</span>
                    </button>

                    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                        <button type="submit" name="action" value="draft" class="epf-btn epf-btn-draft">
                            <svg width="17" height="17" fill="none" stroke="#0052B4" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Save Draft</span>
                        </button>
                        <button type="submit" name="action" value="save" class="epf-btn-save" title="Save Record">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7l-4-4zm-5 16a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5zm3-10H6V5h9v4z"/></svg>
                            <span class="epf-btn-sep" aria-hidden="true"></span>
                            <span>Save Record</span>
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
