<x-app-layout>
    <style>
        .cmp-shell {
            background-color: #ecf2f8;
            min-height: calc(100vh - 64px);
            padding: 24px 28px 44px;
            color: #0e2443;
        }
        .cmp-container {
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .cmp-alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            border-radius: 10px;
            padding: 12px 16px;
            font-weight: 600;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 2px 6px rgba(16, 185, 129, 0.08);
        }
        .cmp-alert-error {
            background: #fff1f2;
            border: 1px solid #fecdd3;
            color: #9f1239;
            border-radius: 10px;
            padding: 12px 16px;
            font-weight: 600;
            font-size: 0.875rem;
            box-shadow: 0 2px 6px rgba(244, 63, 94, 0.08);
        }
        /* Top Header + Summary Card (Matches Department & Cost Centers Alignment Exactly) */
        .cmp-header-row {
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            justify-content: space-between;
            gap: 16px;
        }
        .cmp-header-left {
            flex: 1 1 0;
            min-width: 0;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }
        .cmp-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 6px;
        }
        .cmp-breadcrumb a {
            color: #1f62d6;
            text-decoration: none;
        }
        .cmp-breadcrumb a:hover {
            text-decoration: underline;
        }
        .cmp-title {
            font-size: 1.6rem;
            font-weight: 800;
            color: #0e2443;
            letter-spacing: -0.02em;
            margin: 0;
            line-height: 1.2;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .cmp-subtitle {
            font-size: 0.875rem;
            color: #5b6b82;
            margin: 5px 0 0 0;
        }
        .cmp-summary-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-bottom: 3.5px solid #1f62d6;
            border-radius: 12px;
            padding: 18px 20px;
            flex: 0 0 calc(25% - 12px);
            width: calc(25% - 12px);
            min-height: 158px;
            box-shadow: 0 4px 14px rgba(14, 36, 67, 0.07);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        @media (max-width: 1180px) {
            .cmp-header-left { flex: 1 1 100%; }
            .cmp-summary-card {
                flex: 0 0 calc(50% - 8px);
                width: calc(50% - 8px);
                min-width: 260px;
            }
        }
        @media (max-width: 640px) {
            .cmp-summary-card {
                flex: 1 1 100%;
                width: 100%;
            }
        }
        .cmp-summary-label {
            font-size: 0.86rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #0e2443;
            text-align: center;
            margin-bottom: 12px;
        }
        .cmp-summary-body {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .cmp-summary-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background-color: #1f62d6;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(31, 98, 214, 0.25);
            flex-shrink: 0;
        }
        .cmp-summary-count {
            font-size: 2.15rem;
            font-weight: 800;
            color: #0e2443;
            line-height: 1;
            text-align: center;
        }
        .cmp-summary-sub {
            font-size: 0.85rem;
            color: #475569;
            font-weight: 600;
            margin-top: 5px;
            text-align: center;
        }
        .cmp-ring-wrap {
            position: relative;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .cmp-ring-text {
            position: absolute;
            font-size: 0.82rem;
            font-weight: 800;
            color: #0e2443;
        }

        /* Toolbar Row (Configured Companies + Quick Action Buttons + Search/Filter) */
        .cmp-toolbar-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 12px;
            padding: 12px 16px;
            box-shadow: 0 3px 10px rgba(14, 36, 67, 0.04);
        }
        .cmp-toolbar-left {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .cmp-toolbar-heading {
            font-size: 1rem;
            font-weight: 800;
            color: #0e2443;
            margin-right: 4px;
        }
        .cmp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 36px;
            padding: 0 13px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s ease;
            white-space: nowrap;
        }
        .cmp-btn-outline {
            background: #ffffff;
            border-color: #cfd9e6;
            color: #0e2443;
        }
        .cmp-btn-outline:hover {
            background: #f8fafd;
            border-color: #93c5fd;
            color: #1f62d6;
        }
        .cmp-btn-primary {
            background: #1f62d6;
            border-color: #1a54bd;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(31, 98, 214, 0.25);
        }
        .cmp-btn-primary:hover {
            background: #1851b5;
        }
        .cmp-btn-navy {
            background: #132c52;
            border-color: #0e2443;
            color: #ffffff;
        }
        .cmp-btn-navy:hover {
            background: #0e2443;
        }
        .cmp-badge-pill {
            padding: 2px 7px;
            border-radius: 9999px;
            font-size: 0.68rem;
            font-weight: 800;
            background: #e8f1ff;
            color: #1f62d6;
        }
        .cmp-search-wrap {
            position: relative;
            width: 240px;
            max-width: 100%;
        }
        .cmp-search-icon {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            width: 15px;
            height: 15px;
            color: #7b8ba1;
            pointer-events: none;
        }
        .cmp-search-input {
            width: 100%;
            height: 36px;
            padding: 0 12px 0 34px !important;
            background: #ffffff !important;
            border: 1px solid #cfd9e6 !important;
            border-radius: 8px !important;
            font-size: 0.82rem;
            color: #1e293b;
            outline: none;
        }
        .cmp-search-input:focus {
            border-color: #1f62d6 !important;
            box-shadow: 0 0 0 3px rgba(31, 98, 214, 0.14);
        }
        .cmp-select {
            height: 36px;
            padding: 0 32px 0 11px !important;
            background-color: #ffffff !important;
            border: 1px solid #cfd9e6 !important;
            border-radius: 8px !important;
            font-size: 0.82rem;
            font-weight: 600;
            color: #1e293b;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.75' d='M6 8l4 4 4-4'/%3E%3C/svg%3E") !important;
            background-position: right 0.55rem center !important;
            background-repeat: no-repeat !important;
            background-size: 1.15em 1.15em !important;
        }

        /* 3-Column Company Cards Grid (Matches Reference Image 1 Layout + Dept Card Styling) */
        .cmp-cards-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }
        @media (max-width: 1120px) {
            .cmp-cards-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 680px) {
            .cmp-cards-grid { grid-template-columns: 1fr; }
        }
        .cmp-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 14px;
            padding: 18px 18px 14px;
            box-shadow: 0 4px 14px rgba(14, 36, 67, 0.05);
            display: flex;
            flex-direction: column;
            gap: 12px;
            transition: box-shadow 0.15s ease, transform 0.15s ease;
        }
        .cmp-card:hover {
            box-shadow: 0 8px 22px rgba(14, 36, 67, 0.1);
        }
        .cmp-border-blue { border-bottom: 3.5px solid #1f62d6; }
        .cmp-border-navy { border-bottom: 3.5px solid #0e2443; }
        .cmp-border-teal { border-bottom: 3.5px solid #0d9488; }
        .cmp-border-indigo { border-bottom: 3.5px solid #4f46e5; }

        .cmp-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }
        .cmp-card-id-wrap {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }
        .cmp-avatar {
            width: 38px;
            height: 38px;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            font-weight: 800;
            color: #ffffff;
            flex-shrink: 0;
            letter-spacing: 0.03em;
        }
        .cmp-card-name {
            font-size: 1.02rem;
            font-weight: 800;
            color: #0e2443;
            line-height: 1.25;
            margin: 0;
            word-break: break-word;
        }
        .cmp-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 9999px;
            font-size: 0.72rem;
            font-weight: 700;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .cmp-pill-default { background: #e8f1ff; color: #1f62d6; }
        .cmp-pill-active { background: #dcfce7; color: #15803d; }
        .cmp-pill-inactive { background: #fee2e2; color: #b91c1c; }
        .cmp-pill-dot { width: 6px; height: 6px; border-radius: 9999px; }

        /* Required Label Normal Weight / Value Slightly Bold Rule */
        .cmp-kv-row {
            font-size: 0.82rem;
            line-height: 1.5;
            color: #334155;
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
            font-size: 0.82rem;
            font-weight: 800;
            color: #0e2443;
            margin-bottom: 5px;
        }
        .cmp-info-box {
            background: #f1f6fb;
            border: 1px solid #dce5f0;
            border-radius: 10px;
            padding: 10px 13px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .cmp-card-footer {
            margin-top: auto;
            padding-top: 8px;
            border-top: 1px solid #edf2f7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .cmp-icon-btn {
            width: 30px;
            height: 30px;
            border-radius: 7px;
            border: 1px solid #d5e0ec;
            background: #ffffff;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
            text-decoration: none;
        }
        .cmp-icon-btn:hover {
            border-color: #93c5fd;
            color: #1f62d6;
            background: #f8fafd;
        }
        .cmp-icon-btn-danger:hover {
            border-color: #fecdd3;
            color: #be123c;
            background: #fff1f2;
        }

        /* Modal Styling (Matching Image 2 Structure + Department & Cost Centers Theme) */
        .cmp-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 60;
            background: rgba(14, 36, 67, 0.58);
            backdrop-filter: blur(2px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .cmp-modal-dialog {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 16px;
            box-shadow: 0 24px 50px rgba(14, 36, 67, 0.24);
            width: 100%;
            max-width: 920px;
            max-height: calc(100vh - 32px);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .cmp-modal-head {
            background: #f8fafd;
            border-bottom: 1px solid #dce5f0;
            padding: 18px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .cmp-modal-head-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }
        .cmp-modal-head-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #e8f1ff;
            border: 1px solid #bfdbfe;
            color: #1f62d6;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .cmp-modal-title {
            font-size: 1.18rem;
            font-weight: 800;
            color: #0e2443;
            margin: 0;
            line-height: 1.25;
        }
        .cmp-modal-sub {
            font-size: 0.8rem;
            color: #5b6b82;
            margin: 3px 0 0;
            line-height: 1.35;
        }
        .cmp-modal-body {
            padding: 20px 24px;
            flex: 1 1 auto;
            min-height: 0;
            max-height: calc(100vh - 195px);
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #93b4dc #f1f6fb;
            display: flex;
            flex-direction: column;
            gap: 18px;
            background: #f8fbff;
        }
        .cmp-modal-body > * {
            flex-shrink: 0;
        }
        .cmp-modal-body::-webkit-scrollbar {
            width: 8px;
        }
        .cmp-modal-body::-webkit-scrollbar-track {
            background: #f1f6fb;
            border-radius: 9999px;
        }
        .cmp-modal-body::-webkit-scrollbar-thumb {
            background: #93b4dc;
            border-radius: 9999px;
            border: 2px solid #f1f6fb;
        }
        .cmp-modal-body::-webkit-scrollbar-thumb:hover {
            background: #1f62d6;
        }

        .cmp-form-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px 16px;
        }
        .cmp-disbursement-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            row-gap: 22px;
            column-gap: 16px;
        }
        .cmp-form-grid-4 {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px 12px;
        }
        .cmp-form-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px 16px;
        }
        @media (max-width: 820px) {
            .cmp-form-grid-4, .cmp-form-grid-3, .cmp-disbursement-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 560px) {
            .cmp-form-grid-4, .cmp-form-grid-3, .cmp-disbursement-grid, .cmp-form-grid-2 { grid-template-columns: 1fr; }
        }
        .cmp-field-label {
            display: block;
            font-size: 0.76rem;
            font-weight: 700;
            color: #0e2443;
            margin-bottom: 6px;
            line-height: 1.25;
        }
        .cmp-field-input, .cmp-field-select {
            width: 100%;
            height: 38px;
            padding: 0 12px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.82rem;
            color: #0f172a;
            outline: none;
            text-overflow: ellipsis;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .cmp-field-input:focus, .cmp-field-select:focus {
            border-color: #1f62d6;
            box-shadow: 0 0 0 3px rgba(31, 98, 214, 0.14);
        }
        .cmp-bank-box {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(14, 36, 67, 0.03);
        }
        .cmp-bank-head {
            background: #132C52;
            border-bottom: 1px solid #0d1f3c;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            font-size: 0.86rem;
            font-weight: 800;
            color: #ffffff;
        }
        .cmp-modal-footer {
            background: #f8fafd;
            border-top: 1px solid #dce5f0;
            padding: 14px 24px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
    </style>

    @php
        $initialFormMode = old('_form_mode', '');
    @endphp

    <div class="cmp-shell"
         x-data="{
            createModalOpen: {{ $initialFormMode === 'create' ? 'true' : 'false' }},
            editModalOpen: false,
            infoOpen: true,
            bankOpen: true,
            editInfoOpen: true,
            editBankOpen: true,
            pdfDownloading: false,
            editCompany: {
                id: null,
                company_name: '',
                vendor_no: '',
                vendor_ag_sindh: '',
                ntn: '',
                gst: '',
                sst: '',
                contact_number: '',
                email: '',
                address: '',
                invoice_template: 'navy_wave',
                body_style: 'corporate_navy',
                account_title: '',
                bank_name: '',
                bank_branch_code: '',
                account_no: '',
                iban: '',
                cnic: '',
                ddo_code: '',
                status: 'active',
                is_default: false
            },
            openCreate() {
                this.infoOpen = true;
                this.bankOpen = true;
                this.createModalOpen = true;
            },
            openEdit(comp) {
                this.editCompany = Object.assign({
                    vendor_ag_sindh: '',
                    account_title: '',
                    bank_name: '',
                    bank_branch_code: '',
                    account_no: '',
                    iban: '',
                    cnic: '',
                    ddo_code: '',
                    status: 'active'
                }, comp);
                if (!this.editCompany.invoice_template) this.editCompany.invoice_template = 'navy_wave';
                if (!this.editCompany.body_style) this.editCompany.body_style = 'corporate_navy';
                this.editInfoOpen = true;
                this.editBankOpen = true;
                this.editModalOpen = true;
            },
            async downloadCompaniesPdf() {
                const grid = document.querySelector('.cmp-cards-grid');
                if (!grid || !grid.querySelector('.cmp-card')) {
                    alert('No company cards are available to download.');
                    return;
                }
                if (this.pdfDownloading) return;
                if (!window.html2canvas || !window.jspdf || !window.jspdf.jsPDF) {
                    alert('The PDF library is still loading. Please try again in a moment.');
                    return;
                }

                this.pdfDownloading = true;
                const holder = document.createElement('div');

                try {
                    if (document.fonts && document.fonts.ready) {
                        await document.fonts.ready;
                    }

                    const cardWidth = 392;
                    const gap = 18;
                    const padding = 12;
                    const rowWidth = (cardWidth * 3) + (gap * 2);

                    holder.style.position = 'fixed';
                    holder.style.left = '-12000px';
                    holder.style.top = '0';
                    holder.style.width = (rowWidth + (padding * 2)) + 'px';
                    holder.style.background = '#ecf2f8';
                    holder.style.padding = padding + 'px';
                    holder.style.display = 'flex';
                    holder.style.flexDirection = 'column';
                    holder.style.gap = gap + 'px';
                    holder.style.zIndex = '-1';

                    const cards = Array.from(grid.querySelectorAll('.cmp-card')).map(card => card.cloneNode(true));
                    const rows = [];

                    for (let i = 0; i < cards.length; i += 3) {
                        const row = document.createElement('div');
                        row.style.display = 'flex';
                        row.style.alignItems = 'stretch';
                        row.style.gap = gap + 'px';
                        row.style.width = rowWidth + 'px';

                        cards.slice(i, i + 3).forEach(card => {
                            card.style.width = cardWidth + 'px';
                            card.style.maxWidth = cardWidth + 'px';
                            card.style.boxSizing = 'border-box';
                            row.appendChild(card);
                        });

                        holder.appendChild(row);
                        rows.push(row);
                    }

                    document.body.appendChild(holder);

                    const rowCanvases = [];
                    for (const row of rows) {
                        rowCanvases.push(await window.html2canvas(row, {
                            scale: 2,
                            backgroundColor: '#ecf2f8',
                            useCORS: true
                        }));
                    }

                    const pdf = new window.jspdf.jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
                    const pageWidth = pdf.internal.pageSize.getWidth();
                    const pageHeight = pdf.internal.pageSize.getHeight();
                    const margin = 8;
                    const contentWidth = pageWidth - (margin * 2);
                    const contentHeight = pageHeight - (margin * 2);
                    let cursorY = margin;

                    rowCanvases.forEach((canvas, index) => {
                        let drawWidth = contentWidth;
                        let drawHeight = (canvas.height * contentWidth) / canvas.width;

                        if (drawHeight > contentHeight) {
                            drawHeight = contentHeight;
                            drawWidth = (canvas.width * drawHeight) / canvas.height;
                        }

                        if (index > 0 && cursorY + drawHeight > pageHeight - margin) {
                            pdf.addPage();
                            cursorY = margin;
                        }

                        const imgData = canvas.toDataURL('image/jpeg', 0.95);
                        const offsetX = margin + ((contentWidth - drawWidth) / 2);
                        pdf.addImage(imgData, 'JPEG', offsetX, cursorY, drawWidth, drawHeight);
                        cursorY += drawHeight + 6;
                    });

                    const stamp = new Date().toISOString().slice(0, 10);
                    pdf.save('configured-companies-' + stamp + '.pdf');
                } catch (error) {
                    console.error(error);
                    alert('Unable to generate the PDF right now. Please try again.');
                } finally {
                    if (holder.parentNode) {
                        holder.parentNode.removeChild(holder);
                    }
                    this.pdfDownloading = false;
                }
            }
         }">
        <div class="cmp-container">

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="cmp-alert-success">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="cmp-alert-error">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="cmp-alert-error">
                    <div style="font-weight: 800; margin-bottom: 4px;">Please fix the following errors:</div>
                    <ul style="margin: 0; padding-left: 18px;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- 1. Top Header Row + Top-Right Summary Card (Aligned with Department & Cost Centers Page) -->
            <div class="cmp-header-row">
                <div class="cmp-header-left">
                    <div class="cmp-breadcrumb">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                        <span>/</span>
                        <span>Master Data Management</span>
                        <span>/</span>
                        <span style="color: #0e2443;">Bidding Companies</span>
                    </div>
                    <h1 class="cmp-title">
                        <svg width="26" height="26" style="color: #1f62d6;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>Companies &amp; Supplier Setup</span>
                    </h1>
                    <p class="cmp-subtitle">
                        Manage company profiles for tax registrations, official letterheads, invoice templates, and disbursement accounts.
                    </p>
                </div>

                @php
                    $ringRadius = 24;
                    $ringCircumference = round(2 * pi() * $ringRadius, 2);
                    $ringDashOffset = round($ringCircumference * (1 - ($activeTrackingPct / 100)), 2);
                @endphp
                <div class="cmp-summary-card">
                    <div class="cmp-summary-label">Total Companies</div>
                    <div class="cmp-summary-body">
                        <div class="cmp-summary-icon">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div>
                            <div class="cmp-summary-count">{{ str_pad((string) $totalCount, 2, '0', STR_PAD_LEFT) }}</div>
                            <div class="cmp-summary-sub">+{{ $thisMonthCount }} this month &bull; {{ $activeCount }} Active</div>
                        </div>
                        <div class="cmp-ring-wrap" title="{{ $activeTrackingPct }}% Active">
                            <svg width="60" height="60" viewBox="0 0 60 60" style="transform: rotate(-90deg);">
                                <circle cx="30" cy="30" r="{{ $ringRadius }}" fill="none" stroke="#e2e8f0" stroke-width="5.5" />
                                <circle cx="30" cy="30" r="{{ $ringRadius }}" fill="none" stroke="#1f62d6" stroke-width="5.5"
                                        stroke-dasharray="{{ $ringCircumference }}"
                                        stroke-dashoffset="{{ $ringDashOffset }}"
                                        stroke-linecap="round" />
                            </svg>
                            <span class="cmp-ring-text">{{ $activeTrackingPct }}%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Configured Companies Action Toolbar -->
            <div class="cmp-toolbar-row">
                <div class="cmp-toolbar-left">
                    <span class="cmp-toolbar-heading">Configured Companies</span>
                </div>

                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 10px;">
                    <button type="button" id="btn_open_add_company" @click="openCreate()" class="cmp-btn cmp-btn-primary">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        <span>+ Add Company</span>
                    </button>

                    <button type="button" id="btn_download_companies_pdf" @click="downloadCompaniesPdf()" class="cmp-btn cmp-btn-navy" :disabled="pdfDownloading" :style="pdfDownloading ? 'opacity: 0.7; cursor: wait;' : ''">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-6 4h6m-6-8h2"/></svg>
                        <span x-text="pdfDownloading ? 'Preparing PDF...' : 'Download PDF'"></span>
                    </button>

                    <a href="{{ route('companies.export') }}" id="btn_download_companies_report" class="cmp-btn cmp-btn-navy">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Download Excel</span>
                    </a>
                </div>
            </div>

            <!-- 3. Configured Company Cards Grid (3-Column Grid Matching Image 1) -->
            @if($companies->isEmpty())
                <div style="background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 14px; padding: 52px 24px; text-align: center;">
                    <div style="font-size: 1.05rem; font-weight: 800; color: #0e2443;">No Bidding Companies Found</div>
                    <p style="font-size: 0.875rem; color: #64748b; margin: 6px 0 16px;">Click "+ Add Company" above to register a bidding company profile.</p>
                    <button type="button" @click="openCreate()" class="cmp-btn cmp-btn-primary">+ Add Company</button>
                </div>
            @else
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
                            <!-- Card Top Header -->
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

                            <!-- Direct Contact Info (Normal label before ':', slightly bold value after ':') -->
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

                            <!-- Section 1: FBR Registrations and Vendor Details -->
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

                            <!-- Section 2: Office / Business Address -->
                            <div>
                                <div class="cmp-section-heading">Office / Business Address:</div>
                                <div class="cmp-info-box">
                                    <div class="cmp-kv-row"><span class="cmp-kv-val" style="font-weight: 500;">{{ $comp->address ?: '-' }}</span></div>
                                </div>
                            </div>

                            <!-- Section 3: Bank Account Details -->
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

                            <!-- Card Bottom Footer Actions -->
                            <div class="cmp-card-footer">
                                <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                    @if(!$comp->is_default)
                                        <form method="POST" action="{{ route('companies.set-default', $comp) }}" style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    style="height: 28px; padding: 0 10px; border-radius: 7px; border: 1px solid #bfdbfe; background: #eff6ff; color: #1d4ed8; font-size: 0.72rem; font-weight: 700; cursor: pointer;">
                                                Set Default
                                            </button>
                                        </form>
                                    @else
                                        <span style="font-size: 0.72rem; font-weight: 700; color: #1f62d6;">Default Billing Profile</span>
                                    @endif
                                </div>

                                <div style="display: flex; align-items: center; gap: 6px;">
                                    <button type="button"
                                            @click="openEdit({{ json_encode($comp) }})"
                                            class="cmp-icon-btn"
                                            title="Edit Company Details">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>

                                    <form method="POST"
                                          action="{{ route('companies.destroy', $comp) }}"
                                          onsubmit="return confirm('Delete this company profile?');"
                                          style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="cmp-icon-btn cmp-icon-btn-danger" title="Delete Company">
                                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination Bar (Matching Image 1 Bottom Footer) -->
                <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding: 6px 2px;">
                    <div style="font-size: 0.82rem; font-weight: 600; color: #475569;">
                        Showing {{ $companies->firstItem() ?? 0 }}&ndash;{{ $companies->lastItem() ?? 0 }} of {{ $companies->total() }} companies
                    </div>
                    <div>
                        {{ $companies->links() }}
                    </div>
                </div>
            @endif
        </div>

        <!-- ======================================================================
             ADD NEW COMPANY POPUP MODAL (Image 2 Layout + Task 2 Updated Fields)
             ====================================================================== -->
        <div x-show="createModalOpen"
             x-cloak
             class="cmp-modal-backdrop"
             style="display: none;">
            <div @click.outside="createModalOpen = false" class="cmp-modal-dialog">
                <div class="cmp-modal-head">
                    <div class="cmp-modal-head-left">
                        <div class="cmp-modal-head-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <div>
                            <h3 class="cmp-modal-title">Add New Company</h3>
                            <p class="cmp-modal-sub">Configure billing, tax registrations, invoice preferences, and disbursement account details</p>
                        </div>
                    </div>
                    <button type="button" @click="createModalOpen = false"
                            style="width: 34px; height: 34px; border-radius: 8px; border: 1px solid #d5e0ec; background: #ffffff; color: #475569; cursor: pointer; font-size: 1.1rem; line-height: 1; flex-shrink: 0;">
                        &times;
                    </button>
                </div>

                <form method="POST" action="{{ route('companies.store') }}" style="display: flex; flex-direction: column; overflow: hidden; flex: 1 1 auto; min-height: 0;">
                    @csrf
                    <input type="hidden" name="_form_mode" value="create">

                    <div class="cmp-modal-body">
                        <!-- Company Identification & Registration -->
                        <div class="cmp-bank-box">
                            <div class="cmp-bank-head" @click="infoOpen = !infoOpen">
                                <span style="display: flex; align-items: center; gap: 8px;">
                                    <svg width="16" height="16" style="color: #ffffff;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    <span>Company Identification &amp; Registration</span>
                                </span>
                                <svg width="15" height="15" :style="infoOpen ? 'transform: rotate(180deg);' : ''" style="transition: transform 0.15s;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                            </div>

                            <div x-show="infoOpen" style="padding: 18px 20px;">
                                <div class="cmp-form-grid-3">
                                    <div>
                                        <label for="add_company_name" class="cmp-field-label">Company Name <span style="color: #e11d48;">*</span></label>
                                        <input type="text" id="add_company_name" name="company_name" value="{{ old('company_name') }}" required
                                               placeholder="e.g. Al Madina Enterprises" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="add_vendor_no" class="cmp-field-label">Vendor No (AGPR)</label>
                                        <input type="text" id="add_vendor_no" name="vendor_no" value="{{ old('vendor_no') }}"
                                               placeholder="Vendor No AGPR" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="add_vendor_ag_sindh" class="cmp-field-label">Vendor No (AG Sindh)</label>
                                        <input type="text" id="add_vendor_ag_sindh" name="vendor_ag_sindh" value="{{ old('vendor_ag_sindh') }}"
                                               placeholder="Vendor No (AG Sindh)" class="cmp-field-input">
                                    </div>

                                    <div>
                                        <label for="add_ntn" class="cmp-field-label">NTN Number</label>
                                        <input type="text" id="add_ntn" name="ntn" value="{{ old('ntn') }}"
                                               placeholder="e.g. 4102388-1" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="add_gst" class="cmp-field-label">GST Number</label>
                                        <input type="text" id="add_gst" name="gst" value="{{ old('gst') }}"
                                               placeholder="e.g. STRN / GST Number" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="add_sst" class="cmp-field-label">SST Number (Sindh Tax)</label>
                                        <input type="text" id="add_sst" name="sst" value="{{ old('sst') }}"
                                               placeholder="e.g. S4102725-1" class="cmp-field-input">
                                    </div>

                                    <div>
                                        <label for="add_contact_number" class="cmp-field-label">Contact Phone</label>
                                        <input type="text" id="add_contact_number" name="contact_number" value="{{ old('contact_number') }}"
                                               placeholder="+92 300 0000000" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="add_email" class="cmp-field-label">Email (Optional)</label>
                                        <input type="email" id="add_email" name="email" value="{{ old('email') }}"
                                               placeholder="company@example.com" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="add_address" class="cmp-field-label">Office / Business Address</label>
                                        <input type="text" id="add_address" name="address" value="{{ old('address') }}"
                                               placeholder="Office address, city" class="cmp-field-input">
                                    </div>
                                </div>

                                <!-- Template Design Selectors -->
                                <div class="cmp-form-grid-2" style="margin-top: 16px; padding-top: 16px; border-top: 1px dashed #dce5f0;">
                                    <div>
                                        <label for="add_invoice_template" class="cmp-field-label">Sales Tax Invoice Pattern</label>
                                        <select id="add_invoice_template" name="invoice_template" class="cmp-field-select">
                                            @foreach($templateOptions as $tKey => $tOpt)
                                                <option value="{{ $tKey }}" {{ old('invoice_template', 'navy_wave') === $tKey ? 'selected' : '' }}>
                                                    {{ $tOpt['name'] }} ({{ $tOpt['badge'] }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label for="add_body_style" class="cmp-field-label">Quotation Body Table Style</label>
                                        <select id="add_body_style" name="body_style" class="cmp-field-select">
                                            @foreach($bodyStyleOptions as $bKey => $bOpt)
                                                <option value="{{ $bKey }}" {{ old('body_style', 'corporate_navy') === $bKey ? 'selected' : '' }}>
                                                    {{ $bOpt['name'] }} ({{ $bOpt['badge'] }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Account & Disbursement Details (Optional) -->
                        <div class="cmp-bank-box">
                            <div class="cmp-bank-head" @click="bankOpen = !bankOpen">
                                <span style="display: flex; align-items: center; gap: 8px;">
                                    <svg width="16" height="16" style="color: #ffffff;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                    <span>Account &amp; Disbursement Details (Optional)</span>
                                </span>
                                <svg width="15" height="15" :style="bankOpen ? 'transform: rotate(180deg);' : ''" style="transition: transform 0.15s;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                            </div>

                            <div x-show="bankOpen" style="padding: 18px 20px;">
                                <div class="cmp-disbursement-grid">
                                    <div>
                                        <label for="add_account_title" class="cmp-field-label">Account Title (Optional)</label>
                                        <input type="text" id="add_account_title" name="account_title" value="{{ old('account_title') }}"
                                               placeholder="e.g. Al Madina Enterprises" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="add_bank_name" class="cmp-field-label">Bank Name (Optional)</label>
                                        <input type="text" id="add_bank_name" name="bank_name" value="{{ old('bank_name') }}"
                                               placeholder="e.g. National Bank of Pakistan" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="add_bank_branch_code" class="cmp-field-label">Bank Branch Code (Optional)</label>
                                        <input type="text" id="add_bank_branch_code" name="bank_branch_code" value="{{ old('bank_branch_code') }}"
                                               placeholder="e.g. 0164" class="cmp-field-input">
                                    </div>

                                    <div>
                                        <label for="add_account_no" class="cmp-field-label">Account No. (Optional)</label>
                                        <input type="text" id="add_account_no" name="account_no" value="{{ old('account_no') }}"
                                               placeholder="e.g. 100234567891" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="add_iban" class="cmp-field-label">IBAN (Optional)</label>
                                        <input type="text" id="add_iban" name="iban" value="{{ old('iban') }}"
                                               placeholder="e.g. PK01NBBP0100234567892" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="add_cnic" class="cmp-field-label">CNIC Number (Optional)</label>
                                        <input type="text" id="add_cnic" name="cnic" value="{{ old('cnic') }}"
                                               placeholder="e.g. 42101-1234567-1" class="cmp-field-input">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="cmp-modal-footer">
                        <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 0.82rem; font-weight: 600; color: #0e2443; cursor: pointer;">
                            <input type="checkbox" name="is_default" value="1" {{ old('is_default') ? 'checked' : '' }} style="width: 15px; height: 15px; accent-color: #1f62d6;">
                            <span>Set as Primary Default Company for New Bills</span>
                        </label>

                        <div style="display: flex; align-items: center; gap: 10px;">
                            <button type="button" @click="createModalOpen = false" class="cmp-btn cmp-btn-outline">Cancel</button>
                            <button type="submit" class="cmp-btn cmp-btn-primary">
                                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Save Company Profile</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- ======================================================================
             EDIT COMPANY MODAL (Matches Add New Company Design & Layout)
             ====================================================================== -->
        <div x-show="editModalOpen"
             x-cloak
             class="cmp-modal-backdrop"
             style="display: none;">
            <div @click.outside="editModalOpen = false" class="cmp-modal-dialog">
                <div class="cmp-modal-head">
                    <div class="cmp-modal-head-left">
                        <div class="cmp-modal-head-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <div>
                            <h3 class="cmp-modal-title">Edit Company Details</h3>
                            <p class="cmp-modal-sub">Update billing, tax registrations, invoice preferences, and disbursement account details</p>
                        </div>
                    </div>
                    <button type="button" @click="editModalOpen = false"
                            style="width: 34px; height: 34px; border-radius: 8px; border: 1px solid #d5e0ec; background: #ffffff; color: #475569; cursor: pointer; font-size: 1.1rem; line-height: 1; flex-shrink: 0;">
                        &times;
                    </button>
                </div>

                <form :action="'{{ url('/companies') }}/' + editCompany.id" method="POST" style="display: flex; flex-direction: column; overflow: hidden; flex: 1 1 auto; min-height: 0;">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="ddo_code" :value="editCompany.ddo_code">

                    <div class="cmp-modal-body">
                        <div class="cmp-bank-box">
                            <div class="cmp-bank-head" @click="editInfoOpen = !editInfoOpen">
                                <span style="display: flex; align-items: center; gap: 8px;">
                                    <svg width="16" height="16" style="color: #ffffff;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    <span>Company Identification &amp; Registration</span>
                                </span>
                                <svg width="15" height="15" :style="editInfoOpen ? 'transform: rotate(180deg);' : ''" style="transition: transform 0.15s;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                            </div>

                            <div x-show="editInfoOpen" style="padding: 18px 20px;">
                                <div class="cmp-form-grid-3">
                                    <div>
                                        <label for="edit_company_name" class="cmp-field-label">Company Name <span style="color: #e11d48;">*</span></label>
                                        <input type="text" id="edit_company_name" name="company_name" x-model="editCompany.company_name" required placeholder="e.g. Al Madina Enterprises" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="edit_vendor_no" class="cmp-field-label">Vendor No (AGPR)</label>
                                        <input type="text" id="edit_vendor_no" name="vendor_no" x-model="editCompany.vendor_no" placeholder="Vendor No AGPR" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="edit_vendor_ag_sindh" class="cmp-field-label">Vendor No (AG Sindh)</label>
                                        <input type="text" id="edit_vendor_ag_sindh" name="vendor_ag_sindh" x-model="editCompany.vendor_ag_sindh" placeholder="Vendor No (AG Sindh)" class="cmp-field-input">
                                    </div>

                                    <div>
                                        <label for="edit_ntn" class="cmp-field-label">NTN Number</label>
                                        <input type="text" id="edit_ntn" name="ntn" x-model="editCompany.ntn" placeholder="e.g. 4102388-1" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="edit_gst" class="cmp-field-label">GST Number</label>
                                        <input type="text" id="edit_gst" name="gst" x-model="editCompany.gst" placeholder="e.g. STRN / GST Number" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="edit_sst" class="cmp-field-label">SST Number (Sindh Tax)</label>
                                        <input type="text" id="edit_sst" name="sst" x-model="editCompany.sst" placeholder="e.g. S4102725-1" class="cmp-field-input">
                                    </div>

                                    <div>
                                        <label for="edit_contact_number" class="cmp-field-label">Contact Phone</label>
                                        <input type="text" id="edit_contact_number" name="contact_number" x-model="editCompany.contact_number" placeholder="+92 300 0000000" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="edit_email" class="cmp-field-label">Email (Optional)</label>
                                        <input type="email" id="edit_email" name="email" x-model="editCompany.email" placeholder="company@example.com" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="edit_address" class="cmp-field-label">Office / Business Address</label>
                                        <input type="text" id="edit_address" name="address" x-model="editCompany.address" placeholder="Office address, city" class="cmp-field-input">
                                    </div>
                                </div>

                                <!-- Template Design Selectors -->
                                <div class="cmp-form-grid-2" style="margin-top: 16px; padding-top: 16px; border-top: 1px dashed #dce5f0;">
                                    <div>
                                        <label for="edit_invoice_template" class="cmp-field-label">Sales Tax Invoice Pattern</label>
                                        <select id="edit_invoice_template" name="invoice_template" x-model="editCompany.invoice_template" class="cmp-field-select">
                                            @foreach($templateOptions as $tKey => $tOpt)
                                                <option value="{{ $tKey }}">{{ $tOpt['name'] }} ({{ $tOpt['badge'] }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label for="edit_body_style" class="cmp-field-label">Quotation Body Table Style</label>
                                        <select id="edit_body_style" name="body_style" x-model="editCompany.body_style" class="cmp-field-select">
                                            @foreach($bodyStyleOptions as $bKey => $bOpt)
                                                <option value="{{ $bKey }}">{{ $bOpt['name'] }} ({{ $bOpt['badge'] }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="cmp-bank-box">
                            <div class="cmp-bank-head" @click="editBankOpen = !editBankOpen">
                                <span style="display: flex; align-items: center; gap: 8px;">
                                    <svg width="16" height="16" style="color: #ffffff;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                    <span>Account &amp; Disbursement Details (Optional)</span>
                                </span>
                                <svg width="15" height="15" :style="editBankOpen ? 'transform: rotate(180deg);' : ''" style="transition: transform 0.15s;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                            </div>

                            <div x-show="editBankOpen" style="padding: 18px 20px;">
                                <div class="cmp-disbursement-grid">
                                    <div>
                                        <label for="edit_account_title" class="cmp-field-label">Account Title (Optional)</label>
                                        <input type="text" id="edit_account_title" name="account_title" x-model="editCompany.account_title" placeholder="e.g. Al Madina Enterprises" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="edit_bank_name" class="cmp-field-label">Bank Name (Optional)</label>
                                        <input type="text" id="edit_bank_name" name="bank_name" x-model="editCompany.bank_name" placeholder="e.g. National Bank of Pakistan" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="edit_bank_branch_code" class="cmp-field-label">Bank Branch Code (Optional)</label>
                                        <input type="text" id="edit_bank_branch_code" name="bank_branch_code" x-model="editCompany.bank_branch_code" placeholder="e.g. 0164" class="cmp-field-input">
                                    </div>

                                    <div>
                                        <label for="edit_account_no" class="cmp-field-label">Account No. (Optional)</label>
                                        <input type="text" id="edit_account_no" name="account_no" x-model="editCompany.account_no" placeholder="e.g. 100234567891" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="edit_iban" class="cmp-field-label">IBAN (Optional)</label>
                                        <input type="text" id="edit_iban" name="iban" x-model="editCompany.iban" placeholder="e.g. PK01NBBP0100234567892" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="edit_cnic" class="cmp-field-label">CNIC Number (Optional)</label>
                                        <input type="text" id="edit_cnic" name="cnic" x-model="editCompany.cnic" placeholder="e.g. 42101-1234567-1" class="cmp-field-input">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="cmp-modal-footer">
                        <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 0.82rem; font-weight: 600; color: #0e2443; cursor: pointer;">
                            <input type="checkbox" name="is_default" value="1" x-model="editCompany.is_default" style="width: 15px; height: 15px; accent-color: #1f62d6;">
                            <span>Set as Primary Default Company for New Bills</span>
                        </label>

                        <div style="display: flex; align-items: center; gap: 10px;">
                            <button type="button" @click="editModalOpen = false" class="cmp-btn cmp-btn-outline">Cancel</button>
                            <button type="submit" class="cmp-btn cmp-btn-primary">
                                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Update Company Profile</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    </div>
</x-app-layout>
