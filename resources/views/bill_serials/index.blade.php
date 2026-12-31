<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        [x-cloak] { display: none !important; }

        .bsn-shell,
        .bsn-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .bsn-shell i[class*="fa-"] { box-sizing: border-box; line-height: 1; }

        .bsn-shell {
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 50%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 20px 44px;
            color: #0B2863;
            overflow-x: clip;
        }
        .bsn-container {
            max-width: 1420px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .bsn-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
        }
        .bsn-breadcrumb a { color: #0052B4; text-decoration: none; }
        .bsn-breadcrumb a:hover { text-decoration: underline; }

        .bsn-alert-success {
            background: #ECFDF5;
            border: 1.5px solid #86EFAC;
            color: #14532D;
            border-radius: 11px;
            padding: 11px 16px;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .bsn-alert-error {
            background: #FEF2F2;
            border: 1.5px solid #FCA5A5;
            color: #991B1B;
            border-radius: 11px;
            padding: 11px 16px;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        /* Lock PDF Master Header Banner */
        .bsn-banner {
            width: 100%;
            min-height: 92px;
            padding: 16px 22px;
            border-radius: 14px;
            border: 2px solid #FFFFFF;
            background: linear-gradient(90deg, #0052B4 0%, #0066CC 52%, #0073E6 100%);
            box-shadow: 0 4px 12px rgba(0, 65, 130, 0.16);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .bsn-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }
        .bsn-banner-left {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 3;
            min-width: 0;
            flex: 1 1 320px;
        }
        .bsn-banner-icon {
            width: 48px;
            height: 48px;
            border-radius: 11px;
            background: #FFFFFF;
            border: 1.5px solid #DBEAFE;
            color: #0052B4;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 22px;
            box-shadow: 0 2px 8px rgba(0, 35, 85, 0.18);
        }
        .bsn-banner-divider {
            width: 2px;
            height: 44px;
            background: rgba(255, 255, 255, 0.65);
            margin: 0 15px;
            flex-shrink: 0;
        }
        .bsn-title { margin: 0; font-size: 22px; font-weight: 700; color: #FFFFFF; line-height: 28px; }
        .bsn-subtitle { margin: 2px 0 0; font-size: 13px; font-weight: 400; color: #E3F2FD; line-height: 18px; }
        .bsn-banner-actions { display: flex; align-items: center; gap: 10px; position: relative; z-index: 5; flex-wrap: wrap; }
        .bsn-total-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 37px;
            padding: 0 14px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.16);
            border: 1.5px solid rgba(255, 255, 255, 0.4);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 700;
        }
        .bsn-banner-cta {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 37px;
            padding: 0 15px;
            border-radius: 10px;
            background: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            color: #0052B4;
            font-size: 12.5px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.16);
        }
        .bsn-banner-cta:hover { background: #EFF6FF; }

        /* 4 Lock PDF Wave KPI Cards */
        .bsn-kpi-4 { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
        .bsn-kpi-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
        @media (max-width: 1220px) { .bsn-kpi-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 680px) { .bsn-kpi-4, .bsn-kpi-3 { grid-template-columns: 1fr; } }

        .bsn-wave-kpi {
            position: relative;
            overflow: hidden;
            background: #EFF6FF;
            border: 1.5px solid #93C5FD;
            border-radius: 16px;
            padding: 15px 15px 22px;
            display: flex;
            align-items: center;
            gap: 14px;
            min-height: 98px;
            box-shadow: 0 6px 16px rgba(15, 41, 74, 0.08);
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease;
        }
        .bsn-wave-kpi:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(15, 41, 74, 0.12);
        }
        .bsn-wave-kpi.kpi-blue   { background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%); border-color: #93C5FD; --kw-icon: #1D4ED8; --kw-icon-bot: #07255E; --kw-icon-shadow: rgba(29, 78, 216, 0.35); --kw-w1: #CFE2FF; --kw-w2: #B6D4FE; }
        .bsn-wave-kpi.kpi-green  { background: linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 100%); border-color: #86EFAC; --kw-icon: #16A34A; --kw-icon-bot: #064E3B; --kw-icon-shadow: rgba(22, 163, 74, 0.35); --kw-w1: #C6F6D5; --kw-w2: #A7F3D0; }
        .bsn-wave-kpi.kpi-purple { background: linear-gradient(135deg, #F5F3FF 0%, #EDE9FE 100%); border-color: #C4B5FD; --kw-icon: #7C3AED; --kw-icon-bot: #4C1D95; --kw-icon-shadow: rgba(124, 58, 237, 0.35); --kw-w1: #E4DAFE; --kw-w2: #D8CCFE; }
        .bsn-wave-kpi.kpi-amber  { background: linear-gradient(135deg, #FFF7ED 0%, #FFEDD5 100%); border-color: #FDBA74; --kw-icon: #EA580C; --kw-icon-bot: #9A3412; --kw-icon-shadow: rgba(234, 88, 12, 0.35); --kw-w1: #FDE2BE; --kw-w2: #FDD39E; }

        .bsn-wave-ico {
            position: relative;
            z-index: 2;
            width: 50px;
            height: 50px;
            border-radius: 15px;
            background: var(--kw-icon);
            border-top: 1.5px solid rgba(255, 255, 255, 0.45);
            border-bottom: 4px solid var(--kw-icon-bot, #07255E);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
            box-shadow: 0 8px 18px var(--kw-icon-shadow, rgba(29, 78, 216, 0.35));
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .bsn-wave-kpi:hover .bsn-wave-ico {
            transform: scale(1.08) rotate(-4deg);
        }
        .bsn-wave-body { position: relative; z-index: 2; min-width: 0; flex: 1 1 auto; text-align: center; padding-right: 6px; }
        .bsn-wave-lbl { font-size: 14px; font-weight: 700; color: #1E293B; line-height: 18px; }
        .bsn-wave-val { font-size: 25px; font-weight: 800; color: #0B2863; line-height: 30px; margin-top: 3px; font-variant-numeric: tabular-nums; }
        .bsn-wave-svg { position: absolute; left: 0; right: 0; bottom: 0; width: 100%; height: 26px; pointer-events: none; z-index: 1; }

        /* Lock PDF Curved-Tab Section Card */
        .bsn-lock-card {
            border: 2px solid #1565C0;
            border-radius: 14px;
            background: #FFFFFF;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11);
            display: flex;
            flex-direction: column;
        }
        .bsn-lock-strip {
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            justify-content: space-between;
            gap: 10px;
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            min-height: 48px;
            padding-right: 16px;
        }
        .bsn-tab-group { display: flex; align-items: stretch; flex: 0 0 auto; }
        .bsn-section-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 700;
            padding: 7px 14px;
            min-width: 245px;
            white-space: nowrap;
        }
        .bsn-tab-ico {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #FFFFFF;
            color: #0866D9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 15px;
            box-shadow: 0 1px 4px rgba(0, 38, 100, 0.16);
        }
        .bsn-curved-cap { width: 34px; min-height: 48px; flex-shrink: 0; display: block; margin-left: -1px; }
        .bsn-strip-right { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; padding: 6px 0; }

        /* Full-Width Search & Filter Bar */
        .bsn-filter-bar {
            width: 100%;
            padding: 12px 16px;
            background: #F8FBFF;
            border-bottom: 1.5px solid #D5E5F7;
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 12px;
        }
        .bsn-filter-group {
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }
        .bsn-fg-company { flex: 1.5 1 215px; }
        .bsn-fg-range { flex: 2.2 1 320px; }
        .bsn-fg-status { flex: 1 1 140px; }
        .bsn-fg-rows { flex: 0.75 1 105px; }
        .bsn-fg-reset { flex: 0 0 auto; }
        .bsn-filter-group .bsn-select,
        .bsn-filter-group .bsn-input { width: 100%; }
        .bsn-filter-lbl { font-size: 11.5px; font-weight: 800; color: #0B2863; }
        .bsn-input, .bsn-select {
            height: 36px;
            padding: 0 11px;
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 700;
            color: #0B2863;
            outline: none;
        }
        .bsn-select {
            padding-right: 30px !important;
            -webkit-appearance: none !important;
            appearance: none !important;
            background: #FFFFFF url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='none' viewBox='0 0 24 24' stroke='%230B2863' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E") no-repeat right 9px center !important;
        }
        .bsn-input:focus, .bsn-select:focus { border-color: #1565C0; box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.14); }

        .bsn-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 36px;
            padding: 0 14px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1.5px solid transparent;
            white-space: nowrap;
        }
        .bsn-btn-blue { background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%); color: #FFFFFF; border-color: #0052B4; }
        .bsn-btn-green { background: #16A34A; color: #FFFFFF; border-color: #15803D; }
        .bsn-btn-navy { background: #0F294A; color: #FFFFFF; border-color: #0B2863; }
        .bsn-btn-red { background: #DC2626; color: #FFFFFF; border-color: #B91C1C; }
        .bsn-btn-red:hover { background: #B91C1C; }
        .bsn-btn-outline { background: #FFFFFF; color: #0B2863; border-color: #9DC0EC; }
        .bsn-btn-outline:hover { background: #EFF6FF; }
        .bsn-chk { width: 16px; height: 16px; accent-color: #0052B4; cursor: pointer; vertical-align: middle; margin: 0; }

        /* Lock PDF Rounded Separated Center Table */
        .bsn-table-wrap { padding: 14px 16px; }
        .bsn-table-outer {
            border: 1.5px solid #B6D4F6;
            border-radius: 12px;
            padding: 6px;
            background: #FFFFFF;
            overflow-x: auto;
        }
        .bsn-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 3px;
            font-size: 12.5px;
        }
        .bsn-table th {
            background: #D6E7FA;
            color: #0B2863;
            font-weight: 700;
            font-size: 12px;
            text-align: center;
            padding: 9px 10px;
            border-radius: 7px;
            border: 1px solid #BBD6F2;
            vertical-align: middle;
            white-space: nowrap;
        }
        .bsn-table td {
            background: #FFFFFF;
            color: #111827;
            font-weight: 600;
            text-align: center;
            padding: 9px 10px;
            border: 1px solid #E3F2FD;
            border-radius: 6px;
            vertical-align: middle;
        }
        .bsn-table tbody tr:hover td { background: #F5F9FF; }

        /* Status Pills matching Spec Screenshot */
        .bsn-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 12px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            white-space: nowrap;
        }
        .bsn-pill-frozen { background: #16A34A; color: #FFFFFF; }
        .bsn-pill-free   { background: #0284C7; color: #FFFFFF; }
        .bsn-pill-dup    { background: #DC2626; color: #FFFFFF; }

        .bsn-circle-del {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: none;
            background: #FEE2E2;
            color: #DC2626;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .bsn-circle-del:hover { filter: brightness(0.95); }

        /* Bottom Info Banner & Controls */
        .bsn-info-banner {
            margin: 0 16px 14px;
            padding: 10px 14px;
            border-radius: 10px;
            background: #ECFDF5;
            border: 1.5px solid #86EFAC;
            color: #14532D;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 12.5px;
            font-weight: 600;
        }
        .bsn-pag-footer {
            padding: 10px 16px 14px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border-top: 1px solid #E2ECF7;
        }

        /* Screen 1 Import & Preview Modal */
        .bsn-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 60;
            background: rgba(11, 40, 99, 0.58);
            backdrop-filter: blur(2px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .bsn-modal-dialog {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 16px;
            width: 100%;
            max-width: 960px;
            max-height: calc(100vh - 30px);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 0 24px 50px rgba(11, 40, 99, 0.30);
        }
        .bsn-modal-head {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            padding: 14px 20px;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-shrink: 0;
        }
        .bsn-modal-body {
            padding: 16px 20px;
            overflow-y: auto;
            background: #F4F8FF;
            display: flex;
            flex-direction: column;
            gap: 14px;
            flex: 1 1 auto;
            min-height: 0;
        }
        .bsn-modal-body > * {
            flex-shrink: 0 !important;
        }
        .bsn-paste-area {
            width: 100%;
            min-height: 112px;
            padding: 10px 12px;
            border: 1.5px solid #9DC0EC;
            border-radius: 9px;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace !important;
            font-size: 13px;
            font-weight: 600;
            color: #0B2863;
            background: #FFFFFF;
            resize: vertical;
            outline: none;
        }
        .bsn-paste-area:focus { border-color: #1565C0; box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.14); }
        @media print {
            .no-print, nav, header { display: none !important; }
            .bsn-shell { background: #FFFFFF !important; padding: 0 !important; }
            .bsn-lock-card { border: 1px solid #334155 !important; box-shadow: none !important; }
        }
    </style>

    <script>
        window.__bsnConfig = {
            companiesCount: {{ (int) $totalCompanies }},
            initialCompanyId: {{ (int) $selectedModalCompanyId }},
            billOnlyCompanyIds: @json($billOnlyCompanyIds ?? []),
            pageIds: @json($records->pluck('id')->map(fn ($id) => (string) $id)->values()->all()),
            initialStats: { total: {{ (int) $modalCompTotal }}, available: {{ (int) $modalCompAvail }}, used: {{ (int) $modalCompUsed }} },
            statsUrl: '{{ route('bill-serials.company-stats', [], false) }}',
            parseUrl: '{{ route('bill-serials.parse', [], false) }}',
            csrfToken: '{{ csrf_token() }}'
        };

        window.confirmDeleteBsn = function (formId, billNo) {
            const msg = 'Remove serial entry for Bill No. "' + billNo + '" from registry? (Note: Existing Bills are never deleted.)';
            window.openConfirmDeleteModal(msg, function () {
                document.getElementById(formId)?.submit();
            });
        };

        window.billSerialManager = function (cfg) {
            cfg = cfg || window.__bsnConfig || {};
            return {
                importOpen: false,
                singleOpen: false,
                fullPreviewOpen: false,
                parsing: false,
                selectedCompanyId: String(cfg.initialCompanyId || ''),
                singleCompanyId: String(cfg.initialCompanyId || ''),
                singleBillNo: '',
                singleSerialNo: '',
                singleStats: { ...(cfg.initialStats || { total: 0, available: 0, used: 0 }) },
                singleCheckStatus: 'idle',
                singleCheckMessage: '',
                billOnlyCompanyIds: (cfg.billOnlyCompanyIds || []).map(String),
                pageIds: (cfg.pageIds || []).map(String),
                selectedIds: [],
                companyStats: { ...(cfg.initialStats || { total: 0, available: 0, used: 0 }) },
                rawText: '',
                previewRows: [],
                schemaErrorText: '',
                parsedSummary: { total: 0, valid: 0, duplicates: 0, schema_errors: 0 },

                isBillOnlyCompany() {
                    return this.billOnlyCompanyIds.includes(String(this.selectedCompanyId));
                },

                isSingleBillOnly() {
                    return this.billOnlyCompanyIds.includes(String(this.singleCompanyId));
                },

                openSingleModal() {
                    this.importOpen = false;
                    this.singleOpen = true;
                    this.singleCheckStatus = 'idle';
                    this.singleCheckMessage = '';
                    this.fetchSingleStats();
                },

                onSingleCompanyChange() {
                    if (this.isSingleBillOnly()) {
                        this.singleSerialNo = '';
                    }
                    this.fetchSingleStats();
                    this.checkSingleAvailability();
                },

                async fetchSingleStats() {
                    if (!this.singleCompanyId) return;
                    try {
                        const res = await fetch(cfg.statsUrl + '?company_id=' + encodeURIComponent(this.singleCompanyId), {
                            headers: { 'Accept': 'application/json' },
                            credentials: 'same-origin'
                        });
                        if (res.ok) {
                            this.singleStats = await res.json();
                        }
                    } catch (e) {
                        console.error(e);
                    }
                },

                async checkSingleAvailability() {
                    const b = (this.singleBillNo || '').trim();
                    const s = (this.singleSerialNo || '').trim();
                    const billOnly = this.isSingleBillOnly();
                    if (!b || (!billOnly && !s)) {
                        this.singleCheckStatus = 'idle';
                        this.singleCheckMessage = '';
                        return;
                    }
                    const rawLine = billOnly ? b : (b + '\t' + s);
                    try {
                        const res = await fetch(cfg.parseUrl, {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': cfg.csrfToken
                            },
                            body: JSON.stringify({
                                raw_text: rawLine,
                                company_id: this.singleCompanyId
                            })
                        });
                        if (res.ok) {
                            const data = await res.json();
                            const row = (data.rows || [])[0];
                            if (!row) {
                                this.singleCheckStatus = 'idle';
                                return;
                            }
                            if (row.status === 'free' && !row.schema_error) {
                                this.singleCheckStatus = 'free';
                                this.singleCheckMessage = 'Available — Ready to Save.';
                            } else {
                                this.singleCheckStatus = 'blocked';
                                this.singleCheckMessage = row.reason || 'Already used, duplicate, or locked.';
                            }
                        } else if (res.status === 419) {
                            this.singleCheckStatus = 'blocked';
                            this.singleCheckMessage = 'Session expired. Please refresh the page and try again.';
                        }
                    } catch (e) {
                        console.error(e);
                    }
                },

                toggleSelectAll(checked) {
                    this.selectedIds = checked ? [...this.pageIds] : [];
                },

                confirmBulkDelete() {
                    if (this.selectedIds.length === 0) return;
                    const msg = 'Remove ' + this.selectedIds.length + ' selected record(s) from the visible list? They will remain permanently locked in backend so deleted/used numbers cannot be re-imported, and existing Bills are never deleted.';
                    const submitBulk = () => {
                        const container = document.getElementById('bsnBulkDeleteInputs');
                        const form = document.getElementById('bsnBulkDeleteForm');
                        if (!container || !form) return;
                        container.innerHTML = '';
                        this.selectedIds.forEach((id) => {
                            const inp = document.createElement('input');
                            inp.type = 'hidden';
                            inp.name = 'ids[]';
                            inp.value = id;
                            container.appendChild(inp);
                        });
                        form.submit();
                    };
                    window.openConfirmDeleteModal(msg, submitBulk);
                },

                openImportModal() {
                    this.singleOpen = false;
                    this.importOpen = true;
                    this.fetchCompanyStats();
                },

                onCompanyChange() {
                    this.fetchCompanyStats();
                    if (this.rawText.trim()) {
                        this.parseLines();
                    }
                },

                clearPaste() {
                    this.rawText = '';
                    this.previewRows = [];
                    this.schemaErrorText = '';
                    this.parsedSummary = { total: 0, valid: 0, duplicates: 0, schema_errors: 0 };
                },

                async fetchCompanyStats() {
                    if (!this.selectedCompanyId) return;
                    try {
                        const res = await fetch(cfg.statsUrl + '?company_id=' + encodeURIComponent(this.selectedCompanyId), {
                            headers: { 'Accept': 'application/json' },
                            credentials: 'same-origin'
                        });
                        if (res.ok) {
                            this.companyStats = await res.json();
                        }
                    } catch (e) {
                        console.error(e);
                    }
                },

                async parseLines() {
                    if (!this.rawText.trim()) {
                        this.previewRows = [];
                        this.schemaErrorText = '';
                        this.parsedSummary = { total: 0, valid: 0, duplicates: 0, schema_errors: 0 };
                        return;
                    }
                    this.parsing = true;
                    this.schemaErrorText = '';
                    try {
                        const res = await fetch(cfg.parseUrl, {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': cfg.csrfToken
                            },
                            body: JSON.stringify({
                                raw_text: this.rawText,
                                company_id: this.selectedCompanyId
                            })
                        });
                        if (res.ok) {
                            const data = await res.json();
                            this.previewRows = data.rows || [];
                            this.parsedSummary = {
                                total: data.total || 0,
                                valid: data.valid || 0,
                                duplicates: data.duplicates || 0,
                                schema_errors: data.schema_errors || 0
                            };
                            if ((data.schema_errors || 0) > 0) {
                                const firstErr = this.previewRows.find(r => r.schema_error);
                                this.schemaErrorText = (firstErr && firstErr.reason) ? firstErr.reason : 'Column mismatch detected. Check column count before importing.';
                            }
                        } else {
                            this.schemaErrorText = res.status === 419
                                ? 'Session expired (419). Please reload the page and try again.'
                                : 'Unable to parse pasted lines (HTTP ' + res.status + ').';
                        }
                    } catch (e) {
                        console.error(e);
                        this.schemaErrorText = 'Network error while validating pasted rows.';
                    } finally {
                        this.parsing = false;
                    }
                }
            };
        };

        document.addEventListener('alpine:init', function () {
            if (window.Alpine && typeof window.Alpine.data === 'function') {
                window.Alpine.data('billSerialManager', window.billSerialManager);
            }
        });
    </script>

    <div class="bsn-shell" x-data="billSerialManager(window.__bsnConfig)">
        <div class="bsn-container">

            <!-- Breadcrumb -->
            <div class="bsn-breadcrumb no-print">
                <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house" style="margin-right:4px;"></i>Dashboard</a>
                <span>/</span>
                <span>Master Data Management</span>
                <span>/</span>
                <span style="color: #0B2863;">Invoice Number Management</span>
            </div>

            <!-- Alerts -->
            @if(session('success'))
                <div class="bsn-alert-success no-print">
                    <span><i class="fa-solid fa-circle-check" style="margin-right:6px;"></i>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="border:none;background:none;font-size:18px;cursor:pointer;color:#14532D;">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div class="bsn-alert-error no-print">
                    <span><i class="fa-solid fa-circle-exclamation" style="margin-right:6px;"></i>{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="border:none;background:none;font-size:18px;cursor:pointer;color:#991B1B;">&times;</button>
                </div>
            @endif

            <!-- 1. Lock PDF Master Header Banner -->
            <div class="bsn-banner">
                <svg class="bsn-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                    <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#38BDF8" fill-opacity="0.24"/>
                </svg>

                <div class="bsn-banner-left">
                    <div class="bsn-banner-icon" aria-hidden="true">
                        <x-master-icon type="bill_serials" />
                    </div>
                    <div class="bsn-banner-divider" aria-hidden="true"></div>
                    <div style="min-width: 0;">
                        <h1 class="bsn-title">Bill &amp; Serial Number Management</h1>
                        <p class="bsn-subtitle">View, Track and Manage Bill Numbers and Serial Numbers for Your Companies</p>
                    </div>
                </div>

                <div class="bsn-banner-actions no-print">
                    <div class="bsn-total-badge">
                        <i class="fa-solid fa-shield-check"></i>
                        <span>Total Records: {{ number_format($totalRecords) }}</span>
                    </div>
                    <button type="button" @click.stop="openSingleModal()" class="bsn-banner-cta" style="background:#ECFDF5;border-color:#86EFAC;color:#15803D;">
                        <i class="fa-solid fa-plus"></i>
                        <span>Add Single</span>
                    </button>
                    <button type="button" @click.stop="openImportModal()" class="bsn-banner-cta">
                        <i class="fa-solid fa-file-import"></i>
                        <span>+ Import / Paste from Excel</span>
                    </button>
                </div>
            </div>

            <!-- 2. 4 Lock PDF Wave Summary KPI Cards (Screen 2) -->
            <div class="bsn-kpi-4 no-print">
                <div class="bsn-wave-kpi kpi-blue">
                    <div class="bsn-wave-ico"><i class="fa-solid fa-building"></i></div>
                    <div class="bsn-wave-body">
                        <div class="bsn-wave-lbl">Total Companies</div>
                        <div class="bsn-wave-val">{{ str_pad((string) $totalCompanies, 2, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <svg class="bsn-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                </div>

                <div class="bsn-wave-kpi kpi-green">
                    <div class="bsn-wave-ico"><i class="fa-solid fa-circle-check"></i></div>
                    <div class="bsn-wave-body">
                        <div class="bsn-wave-lbl">Frozen Numbers</div>
                        <div class="bsn-wave-val" style="color:#15803D;">{{ str_pad((string) $frozenCount, 2, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <svg class="bsn-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                </div>

                <div class="bsn-wave-kpi kpi-purple">
                    <div class="bsn-wave-ico"><i class="fa-solid fa-lock"></i></div>
                    <div class="bsn-wave-body">
                        <div class="bsn-wave-lbl">Used Numbers</div>
                        <div class="bsn-wave-val" style="color:#6D28D9;">{{ str_pad((string) $usedCount, 2, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <svg class="bsn-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                </div>

                <div class="bsn-wave-kpi kpi-amber">
                    <div class="bsn-wave-ico"><i class="fa-solid fa-clock"></i></div>
                    <div class="bsn-wave-body">
                        <div class="bsn-wave-lbl">Available Numbers</div>
                        <div class="bsn-wave-val" style="color:#C2410C;">{{ str_pad((string) $availableCount, 2, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <svg class="bsn-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                </div>
            </div>

            <!-- 3. Lock PDF Curved-Tab Data Registry -->
            <div class="bsn-lock-card">
                <div class="bsn-lock-strip">
                    <div class="bsn-tab-group">
                        <div class="bsn-section-tab">
                            <span class="bsn-tab-ico"><i class="fa-solid fa-hashtag"></i></span>
                            <span>Bill &amp; Serial Number Data</span>
                        </div>
                        <svg class="bsn-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
                        </svg>
                    </div>

                    <div class="bsn-strip-right no-print">
                        <button type="button" x-show="selectedIds.length > 0" x-cloak @click="confirmBulkDelete()" class="bsn-btn bsn-btn-red">
                            <i class="fa-solid fa-trash-can"></i>
                            <span>Delete Selected (<span x-text="selectedIds.length"></span>)</span>
                        </button>
                        <a href="{{ route('bill-serials.index') }}" class="bsn-btn bsn-btn-blue">
                            <i class="fa-solid fa-arrows-rotate"></i>
                            <span>Refresh</span>
                        </a>
                        <a href="{{ route('bill-serials.export', request()->query()) }}" class="bsn-btn bsn-btn-green">
                            <i class="fa-solid fa-file-excel"></i>
                            <span>Export to Excel</span>
                        </a>
                        <button type="button" onclick="window.print()" class="bsn-btn bsn-btn-navy">
                            <i class="fa-solid fa-print"></i>
                            <span>Print Report</span>
                        </button>
                    </div>
                </div>

                <!-- Full-Width Search & Filter Bar -->
                <form method="GET" action="{{ route('bill-serials.index', [], false) }}" class="bsn-filter-bar no-print">
                    <div class="bsn-filter-group bsn-fg-company">
                        <label class="bsn-filter-lbl">Select Company:</label>
                        <select name="company_id" onchange="this.form.submit()" class="bsn-select">
                            <option value="">All Companies</option>
                            @foreach($companies as $comp)
                                <option value="{{ $comp->id }}" {{ (string) $companyId === (string) $comp->id ? 'selected' : '' }}>
                                    {{ $comp->company_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="bsn-filter-group bsn-fg-range">
                        <label class="bsn-filter-lbl">Bill No. Range:</label>
                        <div style="display:flex;align-items:center;gap:8px;width:100%;">
                            <input type="text" name="bill_from" value="{{ $billFrom }}" placeholder="From (e.g. 1001)" class="bsn-input" style="flex:1 1 0;min-width:95px;">
                            <span style="font-size:12px;font-weight:700;color:#475569;flex-shrink:0;">to</span>
                            <input type="text" name="bill_to" value="{{ $billTo }}" placeholder="To (e.g. 1010)" class="bsn-input" style="flex:1 1 0;min-width:95px;">
                            <button type="submit" class="bsn-btn bsn-btn-blue" style="flex-shrink:0;">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <span>Search</span>
                            </button>
                        </div>
                    </div>

                    <div class="bsn-filter-group bsn-fg-status">
                        <label class="bsn-filter-lbl">Status:</label>
                        <select name="status" onchange="this.form.submit()" class="bsn-select">
                            <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Status</option>
                            <option value="free" {{ $status === 'free' ? 'selected' : '' }}>Free</option>
                            <option value="frozen" {{ $status === 'frozen' ? 'selected' : '' }}>Frozen</option>
                        </select>
                    </div>

                    <div class="bsn-filter-group bsn-fg-rows">
                        <label class="bsn-filter-lbl">Rows Per Page:</label>
                        <select name="per_page" onchange="this.form.submit()" class="bsn-select">
                            @foreach([10, 25, 50, 100] as $sz)
                                <option value="{{ $sz }}" {{ $perPage === $sz ? 'selected' : '' }}>{{ $sz }}</option>
                            @endforeach
                        </select>
                    </div>

                    @if($companyId || $billFrom !== '' || $billTo !== '' || $status !== 'all')
                        <div class="bsn-filter-group bsn-fg-reset">
                            <a href="{{ route('bill-serials.index', [], false) }}" class="bsn-btn bsn-btn-outline" style="color:#DC2626;border-color:#FCA5A5;">
                                <i class="fa-solid fa-rotate-left"></i>
                                <span>Reset Filters</span>
                            </a>
                        </div>
                    @endif
                </form>

                <!-- Data Table -->
                <form id="bsnBulkDeleteForm" method="POST" action="{{ route('bill-serials.bulk-destroy') }}" style="display:none;">
                    @csrf
                    @method('DELETE')
                    <div id="bsnBulkDeleteInputs"></div>
                </form>
                <div class="bsn-table-wrap">
                    <div class="bsn-table-outer">
                        <table class="bsn-table">
                            <thead>
                                <tr>
                                    <th style="width:42px;white-space:nowrap;" class="no-print">
                                        <input type="checkbox"
                                               id="bsnSelectAll"
                                               class="bsn-chk"
                                               :checked="pageIds.length > 0 && selectedIds.length === pageIds.length"
                                               @change="toggleSelectAll($event.target.checked)"
                                               title="Select All Rows">
                                    </th>
                                    <th style="width:68px;white-space:nowrap;">Sr. No.</th>
                                    <th>Company</th>
                                    <th>Bill No.</th>
                                    <th>Serial No.</th>
                                    <th>Status</th>
                                    <th>Freeze Date</th>
                                    <th>Used In Bill</th>
                                    <th>Remarks</th>
                                    <th style="width:70px;" class="no-print">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($records as $idx => $rec)
                                    @php
                                        $rowNum = ($records->firstItem() ?? 1) + $idx;
                                        $isFrozen = $rec->status === 'frozen';
                                    @endphp
                                    <tr>
                                        <td class="no-print">
                                            <input type="checkbox"
                                                   class="bsn-chk bsn-row-chk"
                                                   value="{{ $rec->id }}"
                                                   x-model="selectedIds"
                                                   aria-label="Select Bill No. {{ $rec->bill_no }}">
                                        </td>
                                        <td style="color:#475569;font-weight:700;">{{ str_pad((string) $rowNum, 2, '0', STR_PAD_LEFT) }}</td>
                                        <td style="font-weight:700;color:#0B2863;">{{ $rec->company?->company_name ?? '-' }}</td>
                                        <td style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-weight:800;">{{ $rec->bill_no }}</td>
                                        <td style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-weight:700;">{{ $rec->serial_no ?: '-' }}</td>
                                        <td>
                                            @if($isFrozen)
                                                <span class="bsn-pill bsn-pill-frozen">
                                                    <i class="fa-solid fa-check"></i> Frozen
                                                </span>
                                            @else
                                                <span class="bsn-pill bsn-pill-free">
                                                    <i class="fa-solid fa-circle" style="font-size:8px;"></i> Free
                                                </span>
                                            @endif
                                        </td>
                                        <td style="white-space:nowrap;">{{ $rec->freeze_date ? $rec->freeze_date->format('d-m-Y h:i A') : '-' }}</td>
                                        <td style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-weight:700; color:#0052B4;">
                                            {{ $rec->used_in_bill ?: '-' }}
                                        </td>
                                        <td style="color:{{ $isFrozen ? '#15803D' : '#0284C7' }};font-weight:700;">
                                            {{ $rec->remarks ?: ($isFrozen ? 'Auto Locked' : 'Available') }}
                                        </td>
                                        <td class="no-print">
                                            <form id="del-bsn-{{ $rec->id }}" method="POST" action="{{ route('bill-serials.destroy', $rec) }}" style="margin:0;display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                        onclick="confirmDeleteBsn('del-bsn-{{ $rec->id }}', '{{ $rec->bill_no }}')"
                                                        class="bsn-circle-del"
                                                        title="Delete Record (Locked in Backend)">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" style="padding:38px 16px;color:#64748B;">
                                            <div style="font-size:32px;color:#1D4ED8;margin-bottom:8px;"><i class="fa-solid fa-hashtag"></i></div>
                                            <div style="font-size:15px;font-weight:800;color:#0B2863;">No Bill &amp; Serial Number Records Found</div>
                                            <div style="font-size:12.5px;margin-top:4px;">Click <strong>"Add Single"</strong> or <strong>"+ Import / Paste from Excel"</strong> above to add numbers for any company.</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pagination & Go to Page Bar -->
                <div class="bsn-pag-footer no-print">
                    <div style="flex:1 1 auto;">
                        <x-erp-pagination :paginator="$records" label="records" />
                    </div>
                    @if($records->lastPage() > 1)
                        <form method="GET" action="{{ route('bill-serials.index') }}" style="display:flex;align-items:center;gap:6px;margin:0;">
                            @if($companyId)<input type="hidden" name="company_id" value="{{ $companyId }}">@endif
                            @if($billFrom !== '')<input type="hidden" name="bill_from" value="{{ $billFrom }}">@endif
                            @if($billTo !== '')<input type="hidden" name="bill_to" value="{{ $billTo }}">@endif
                            @if($status !== 'all')<input type="hidden" name="status" value="{{ $status }}">@endif
                            <input type="hidden" name="per_page" value="{{ $perPage }}">
                            <span style="font-size:12px;font-weight:700;color:#475569;">Go to Page:</span>
                            <input type="number" name="page" min="1" max="{{ $records->lastPage() }}" value="{{ $records->currentPage() }}" class="bsn-input" style="width:68px;height:32px;text-align:center;">
                            <button type="submit" class="bsn-btn bsn-btn-blue" style="height:32px;padding:0 12px;">Go</button>
                        </form>
                    @endif
                </div>

                <!-- Bottom Info Banner -->
                <div class="bsn-info-banner no-print">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <span style="width:28px;height:28px;border-radius:50%;background:#16A34A;color:#FFFFFF;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fa-solid fa-info"></i>
                        </span>
                        <span>Once a Bill is generated, both Bill No. and Serial No. will be permanently locked and cannot be used again in any other bill.</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <button type="button" onclick="window.print()" class="bsn-btn bsn-btn-blue" style="height:34px;">
                            <i class="fa-solid fa-print"></i><span>Print Report</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================================================================
             SCREEN 1 MODAL: IMPORT & PREVIEW BILL / SERIAL NUMBERS FROM EXCEL
             ================================================================== -->
        <div x-show="importOpen" x-cloak @click.self="importOpen = false" class="bsn-modal-backdrop" :style="{ display: importOpen ? 'flex' : 'none' }">
            <div class="bsn-modal-dialog">
                <div class="bsn-modal-head">
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div class="bsn-banner-icon" style="width:42px;height:42px;font-size:19px;">
                            <i class="fa-solid fa-file-invoice"></i>
                        </div>
                        <div>
                            <h3 style="margin:0;font-size:17px;font-weight:800;">Bill &amp; Serial Number Management</h3>
                            <p style="margin:2px 0 0;font-size:12px;color:#E3F2FD;">Manage Bill Numbers and Serial Numbers for Your Companies</p>
                        </div>
                    </div>
                    <button type="button" @click="importOpen = false"
                            style="width:34px;height:34px;border-radius:8px;border:1px solid rgba(255,255,255,0.35);background:rgba(255,255,255,0.16);color:#FFFFFF;font-size:18px;cursor:pointer;">&times;</button>
                </div>

                <form method="POST" action="{{ route('bill-serials.store', [], false) }}" style="display:flex;flex-direction:column;overflow:hidden;flex:1 1 auto;">
                    @csrf
                    <div class="bsn-modal-body">
                        <!-- Company Selector + Total Companies badge -->
                        <div style="background:#FFFFFF;border:1.5px solid #9DC0EC;border-radius:12px;padding:11px 14px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;">
                            <div style="display:flex;align-items:center;gap:10px;flex:1 1 320px;">
                                <label style="font-size:13px;font-weight:800;color:#0B2863;white-space:nowrap;">Select Company:</label>
                                <select name="company_id" x-model="selectedCompanyId" @change="onCompanyChange()" class="bsn-select" style="flex:1;min-width:220px;" required>
                                    @foreach($companies as $comp)
                                        <option value="{{ $comp->id }}">{{ $comp->company_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <span style="display:inline-flex;align-items:center;gap:7px;padding:6px 13px;border-radius:9px;background:#0052B4;color:#FFFFFF;font-size:12.5px;font-weight:700;">
                                <i class="fa-solid fa-building"></i>
                                <span>Total Companies: {{ $totalCompanies }}</span>
                            </span>
                        </div>

                        <!-- 3 Company KPI Cards (Screen 1) -->
                        <div class="bsn-kpi-3">
                            <div class="bsn-wave-kpi kpi-blue" style="min-height:80px;padding:11px 14px;">
                                <div class="bsn-wave-ico" style="width:40px;height:40px;font-size:17px;"><i class="fa-solid fa-file-lines"></i></div>
                                <div class="bsn-wave-body">
                                    <div class="bsn-wave-lbl">Total Bill Numbers</div>
                                    <div class="bsn-wave-val" style="font-size:20px;" x-text="companyStats.total.toLocaleString()"></div>
                                </div>
                                <svg class="bsn-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                            </div>
                            <div class="bsn-wave-kpi kpi-green" style="min-height:80px;padding:11px 14px;">
                                <div class="bsn-wave-ico" style="width:40px;height:40px;font-size:17px;"><i class="fa-solid fa-check"></i></div>
                                <div class="bsn-wave-body">
                                    <div class="bsn-wave-lbl">Available Numbers</div>
                                    <div class="bsn-wave-val" style="font-size:20px;color:#15803D;" x-text="companyStats.available.toLocaleString()"></div>
                                </div>
                                <svg class="bsn-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                            </div>
                            <div class="bsn-wave-kpi kpi-purple" style="min-height:80px;padding:11px 14px;">
                                <div class="bsn-wave-ico" style="width:40px;height:40px;font-size:17px;"><i class="fa-solid fa-lock"></i></div>
                                <div class="bsn-wave-body">
                                    <div class="bsn-wave-lbl">Used Numbers</div>
                                    <div class="bsn-wave-val" style="font-size:20px;color:#6D28D9;" x-text="companyStats.used.toLocaleString()"></div>
                                </div>
                                <svg class="bsn-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                            </div>
                        </div>

                        <!-- Paste from Excel Card -->
                        <div class="bsn-lock-card">
                            <div class="bsn-lock-strip" style="min-height:40px;">
                                <div class="bsn-tab-group">
                                    <div class="bsn-section-tab" style="font-size:13px;padding:5px 12px;min-width:210px;">
                                        <span class="bsn-tab-ico" style="width:26px;height:26px;font-size:12px;"><i class="fa-solid fa-clipboard-list"></i></span>
                                        <span>Paste from Excel</span>
                                    </div>
                                    <svg class="bsn-curved-cap" style="min-height:40px;" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                                </div>
                                <div class="bsn-strip-right" style="font-size:11.5px;font-weight:600;color:#475569;">
                                    <span x-text="isBillOnlyCompany() ? 'Copy Bill No. column only from Excel and paste here (Single column — No Serial No.)' : 'Copy Bill No. and Serial No. columns from Excel and paste here (2 columns, Tab separated)'"></span>
                                    <button type="button" @click="clearPaste()" x-show="rawText.length > 0 || previewRows.length > 0" class="bsn-btn bsn-btn-outline" style="height:28px;padding:0 10px;font-size:11.5px;color:#DC2626;border-color:#FCA5A5;">
                                        <i class="fa-solid fa-eraser"></i>
                                        <span>Clear</span>
                                    </button>
                                </div>
                            </div>

                            <div style="padding:12px 14px;display:grid;grid-template-columns:minmax(0,1fr) 265px;gap:12px;align-items:stretch;">
                                <textarea name="raw_text"
                                          x-model="rawText"
                                          :placeholder="isBillOnlyCompany() ? '90339\n90347\n90358\n90364' : '1001\t5001\n1002\t5002\n1003\t5003\n1004\t5004'"
                                          class="bsn-paste-area"
                                          style="min-height:118px;"
                                          required></textarea>

                                <div style="display:flex;flex-direction:column;justify-content:space-between;gap:10px;min-height:118px;">
                                    <div style="background:#EFF6FF;border:1.5px solid #93C5FD;border-radius:10px;padding:10px 12px;text-align:center;">
                                        <div style="font-size:12.5px;font-weight:800;color:#0052B4;"><i class="fa-solid fa-circle-info" style="margin-right:4px;"></i>Format Guide:</div>
                                        <div style="font-size:12px;font-weight:700;color:#0B2863;margin-top:4px;" x-text="isBillOnlyCompany() ? 'Bill No. (1 Column Only)' : 'Bill No. \\t Serial No. (2 Columns)'"></div>
                                        <div style="font-size:11px;color:#475569;margin-top:2px;line-height:1.35;" x-text="isBillOnlyCompany() ? '(One Bill No. per line — No Sales Tax Serial)' : '(Separate with Tab, Comma or Space)'"></div>
                                    </div>
                                    <div style="display:grid;grid-template-columns:minmax(0,1fr) auto;gap:8px;flex-shrink:0;">
                                        <button type="button" @click="parseLines()" class="bsn-btn bsn-btn-blue" style="width:100%;height:38px;" :disabled="parsing">
                                            <i class="fa-solid fa-table"></i>
                                            <span x-text="parsing ? 'Parsing...' : 'Load from Excel'"></span>
                                        </button>
                                        <button type="button" @click="clearPaste()" class="bsn-btn bsn-btn-outline" style="height:38px;padding:0 13px;color:#DC2626;border-color:#FCA5A5;" title="Clear pasted text & preview">
                                            <i class="fa-solid fa-trash-can"></i>
                                            <span>Clear</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div x-show="schemaErrorText !== ''" x-cloak style="background:#FEF2F2;border:1.5px solid #FCA5A5;color:#991B1B;border-radius:10px;padding:10px 14px;display:flex;align-items:center;gap:9px;font-size:12.5px;font-weight:700;">
                            <i class="fa-solid fa-triangle-exclamation" style="font-size:15px;"></i>
                            <span x-text="schemaErrorText"></span>
                        </div>

                        <!-- Preview Table + Freeze Used Numbers Info Card -->
                        <div style="display:grid;grid-template-columns:minmax(0,1fr) 250px;gap:12px;align-items:stretch;">
                            <div class="bsn-lock-card">
                                <div class="bsn-lock-strip" style="min-height:40px;">
                                    <div class="bsn-tab-group">
                                        <div class="bsn-section-tab" style="font-size:13px;padding:5px 12px;min-width:170px;">
                                            <span class="bsn-tab-ico" style="width:26px;height:26px;font-size:12px;"><i class="fa-solid fa-eye"></i></span>
                                            <span>Preview</span>
                                        </div>
                                        <svg class="bsn-curved-cap" style="min-height:40px;" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                                    </div>
                                    <div class="bsn-strip-right">
                                        <span x-show="parsedSummary.total > 0" style="font-size:11.5px;font-weight:700;color:#0B2863;">
                                            <span x-text="parsedSummary.valid + ' Free'"></span> &bull;
                                            <span style="color:#DC2626;" x-text="parsedSummary.duplicates + ' Blocked'"></span>
                                        </span>
                                        <button type="button" @click.stop="fullPreviewOpen = true" :disabled="previewRows.length === 0" class="bsn-btn bsn-btn-blue" style="height:29px;padding:0 11px;font-size:11.5px;">
                                            <i class="fa-solid fa-eye"></i><span>View</span>
                                        </button>
                                    </div>
                                </div>

                                <div style="padding:10px;max-height:190px;overflow-y:auto;">
                                    <table class="bsn-table" style="font-size:12px;">
                                        <thead>
                                            <tr>
                                                <th style="width:68px;white-space:nowrap;">Sr. No.</th>
                                                <th>Bill No.</th>
                                                <th>Serial No.</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template x-if="previewRows.length === 0">
                                                <tr>
                                                    <td colspan="4" style="padding:18px;color:#64748B;">Paste numbers above and click <strong>"Load from Excel"</strong> to preview.</td>
                                                </tr>
                                            </template>
                                            <template x-for="row in previewRows" :key="row.row_no">
                                                <tr>
                                                    <td x-text="row.row_no"></td>
                                                    <td style="font-family: ui-monospace, monospace;" x-text="row.bill_no"></td>
                                                    <td style="font-family: ui-monospace, monospace;" x-text="row.serial_no || '-'"></td>
                                                    <td>
                                                        <span class="bsn-pill"
                                                              :class="row.status === 'free' ? 'bsn-pill-frozen' : 'bsn-pill-dup'"
                                                              :title="row.reason">
                                                            <i class="fa-solid" :class="row.status === 'free' ? 'fa-check' : 'fa-ban'"></i>
                                                            <span x-text="row.status === 'free' ? 'Free' : 'Duplicate / Used'"></span>
                                                        </span>
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Freeze Used Numbers Green Info Card -->
                            <div style="background:#ECFDF5;border:1.5px solid #86EFAC;border-radius:14px;padding:14px 16px;display:flex;flex-direction:column;justify-content:center;gap:8px;">
                                <div style="display:flex;align-items:center;gap:9px;color:#15803D;font-size:15px;font-weight:800;">
                                    <span style="width:32px;height:32px;border-radius:9px;background:#16A34A;color:#FFFFFF;display:inline-flex;align-items:center;justify-content:center;">
                                        <i class="fa-solid fa-lock"></i>
                                    </span>
                                    <span>Freeze Used Numbers</span>
                                </div>
                                <div style="font-size:12.5px;color:#14532D;font-weight:600;line-height:1.45;">
                                    Once the bill is generated or saved, both <strong>Bill No.</strong> and <strong>Serial No.</strong> will be permanently locked and cannot be used again.
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Blue Notice -->
                        <div style="background:#EFF6FF;border:1.5px solid #93C5FD;border-radius:10px;padding:10px 14px;display:flex;align-items:center;gap:10px;font-size:12.5px;font-weight:600;color:#0B2863;">
                            <span style="width:26px;height:26px;border-radius:50%;background:#1D4ED8;color:#FFFFFF;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="fa-solid fa-info"></i>
                            </span>
                            <span>Duplicate numbers will be detected and blocked automatically. All used numbers will be frozen to prevent reuse.</span>
                        </div>
                    </div>

                    <div style="background:#FFFFFF;border-top:1.5px solid #D5E5F7;padding:12px 20px;display:flex;justify-content:flex-end;gap:10px;">
                        <button type="submit" class="bsn-btn bsn-btn-green" :disabled="(previewRows.length > 0 && parsedSummary.valid === 0) || parsedSummary.schema_errors > 0">
                            <i class="fa-solid fa-check"></i><span>Confirm &amp; Save</span>
                        </button>
                        <button type="button" @click="importOpen = false" class="bsn-btn bsn-btn-outline">
                            <i class="fa-solid fa-xmark"></i><span>Cancel</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Full Expanded Preview Modal -->
        <div x-show="fullPreviewOpen" x-cloak @click.self="fullPreviewOpen = false" class="bsn-modal-backdrop" style="z-index:70;" :style="{ display: fullPreviewOpen ? 'flex' : 'none' }">
            <div class="bsn-modal-dialog" style="max-width:780px;">
                <div class="bsn-modal-head">
                    <h3 style="margin:0;font-size:16px;font-weight:800;"><i class="fa-solid fa-eye" style="margin-right:8px;"></i>Full Excel Import Preview</h3>
                    <button type="button" @click="fullPreviewOpen = false"
                            style="width:32px;height:32px;border-radius:8px;border:1px solid rgba(255,255,255,0.35);background:rgba(255,255,255,0.16);color:#FFFFFF;font-size:18px;cursor:pointer;">&times;</button>
                </div>
                <div class="bsn-modal-body" style="max-height:70vh;">
                    <div class="bsn-table-outer">
                        <table class="bsn-table">
                            <thead>
                                <tr>
                                    <th style="width:68px;white-space:nowrap;">Sr. No.</th>
                                    <th>Bill No.</th>
                                    <th>Serial No.</th>
                                    <th>Status</th>
                                    <th>Validation Note</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="row in previewRows" :key="'fp-' + row.row_no">
                                    <tr>
                                        <td x-text="row.row_no"></td>
                                        <td style="font-family: ui-monospace, monospace;" x-text="row.bill_no"></td>
                                        <td style="font-family: ui-monospace, monospace;" x-text="row.serial_no || '-'"></td>
                                        <td>
                                            <span class="bsn-pill" :class="row.status === 'free' ? 'bsn-pill-frozen' : 'bsn-pill-dup'" x-text="row.status === 'free' ? 'Free' : 'Duplicate / Used'"></span>
                                        </td>
                                        <td x-text="row.reason"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div style="background:#FFFFFF;border-top:1.5px solid #D5E5F7;padding:10px 18px;display:flex;justify-content:flex-end;">
                    <button type="button" @click="fullPreviewOpen = false" class="bsn-btn bsn-btn-blue">Close Preview</button>
                </div>
            </div>
        </div>

        <!-- ==================================================================
             SCREEN 3 MODAL: ADD SINGLE BILL & SERIAL NUMBER
             ================================================================== -->
        <div x-show="singleOpen" x-cloak @click.self="singleOpen = false" class="bsn-modal-backdrop" style="z-index:65;" :style="{ display: singleOpen ? 'flex' : 'none' }">
            <div class="bsn-modal-dialog" style="max-width:560px;">
                <div class="bsn-modal-head">
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div class="bsn-banner-icon" style="width:40px;height:40px;font-size:18px;">
                            <i class="fa-solid fa-hashtag"></i>
                        </div>
                        <div>
                            <h3 style="margin:0;font-size:16.5px;font-weight:800;">Add Single Bill &amp; Serial Number</h3>
                            <p style="margin:2px 0 0;font-size:12px;color:#E3F2FD;">Add an individual Bill No. (and Serial No. when applicable)</p>
                        </div>
                    </div>
                    <button type="button" @click="singleOpen = false"
                            style="width:32px;height:32px;border-radius:8px;border:1px solid rgba(255,255,255,0.35);background:rgba(255,255,255,0.16);color:#FFFFFF;font-size:18px;cursor:pointer;">&times;</button>
                </div>

                <form method="POST" action="{{ route('bill-serials.store-single', [], false) }}" style="display:flex;flex-direction:column;overflow:hidden;">
                    @csrf
                    <div class="bsn-modal-body" style="gap:12px;">
                        <div class="bsn-filter-group">
                            <label class="bsn-filter-lbl" for="single_company_select">Select Company <span style="color:#DC2626;">*</span></label>
                            <select id="single_company_select" name="company_id" x-model="singleCompanyId" @change="onSingleCompanyChange()" class="bsn-select" style="width:100%;" required>
                                @foreach($companies as $comp)
                                    <option value="{{ $comp->id }}">{{ $comp->company_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;background:#EFF6FF;border:1.5px solid #BFDBFE;border-radius:10px;padding:9px 12px;text-align:center;">
                            <div>
                                <div style="font-size:11px;font-weight:700;color:#475569;">Total</div>
                                <div style="font-size:15px;font-weight:800;color:#0B2863;" x-text="(singleStats.total || 0).toLocaleString()"></div>
                            </div>
                            <div style="border-left:1px solid #BFDBFE;border-right:1px solid #BFDBFE;">
                                <div style="font-size:11px;font-weight:700;color:#475569;">Available</div>
                                <div style="font-size:15px;font-weight:800;color:#15803D;" x-text="(singleStats.available || 0).toLocaleString()"></div>
                            </div>
                            <div>
                                <div style="font-size:11px;font-weight:700;color:#475569;">Used</div>
                                <div style="font-size:15px;font-weight:800;color:#6D28D9;" x-text="(singleStats.used || 0).toLocaleString()"></div>
                            </div>
                        </div>

                        <div :style="{ display: 'grid', gap: '12px', gridTemplateColumns: isSingleBillOnly() ? 'minmax(0, 1fr)' : 'repeat(2, minmax(0, 1fr))' }">
                            <div class="bsn-filter-group">
                                <label class="bsn-filter-lbl" for="single_bill_no_input">Bill No. <span style="color:#DC2626;">*</span></label>
                                <input id="single_bill_no_input" type="text" name="bill_no" x-model="singleBillNo"
                                       @input.debounce.250ms="checkSingleAvailability()"
                                       placeholder="e.g. 93370"
                                       class="bsn-input" style="width:100%;font-family:ui-monospace,monospace;" required>
                            </div>

                            <div class="bsn-filter-group" x-show="!isSingleBillOnly()">
                                <label class="bsn-filter-lbl" for="single_serial_no_input">Serial No. <span style="color:#DC2626;">*</span></label>
                                <input id="single_serial_no_input" type="text" name="serial_no" x-model="singleSerialNo"
                                       :required="!isSingleBillOnly()"
                                       @input.debounce.250ms="checkSingleAvailability()"
                                       placeholder="e.g. 5001"
                                       class="bsn-input" style="width:100%;font-family:ui-monospace,monospace;">
                            </div>
                        </div>

                        <div x-show="isSingleBillOnly()" x-cloak style="background:#EFF6FF;border:1.5px solid #93C5FD;border-radius:9px;padding:8px 12px;font-size:12px;font-weight:700;color:#1D4ED8;display:flex;align-items:center;gap:8px;">
                            <i class="fa-solid fa-circle-info"></i>
                            <span>Al-Mehran Gasoline uses Bill No. only — Serial No. is not applicable.</span>
                        </div>

                        <div x-show="singleCheckStatus === 'free'" x-cloak style="background:#ECFDF5;border:1.5px solid #86EFAC;border-radius:9px;padding:8px 12px;font-size:12px;font-weight:700;color:#15803D;display:flex;align-items:center;gap:8px;">
                            <i class="fa-solid fa-circle-check"></i>
                            <span x-text="singleCheckMessage"></span>
                        </div>

                        <div x-show="singleCheckStatus === 'blocked'" x-cloak style="background:#FEF2F2;border:1.5px solid #FCA5A5;border-radius:9px;padding:8px 12px;font-size:12px;font-weight:700;color:#991B1B;display:flex;align-items:center;gap:8px;">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span x-text="singleCheckMessage"></span>
                        </div>
                    </div>

                    <div style="background:#FFFFFF;border-top:1.5px solid #D5E5F7;padding:12px 18px;display:flex;justify-content:flex-end;gap:10px;">
                        <button type="submit" class="bsn-btn bsn-btn-green" :disabled="singleCheckStatus === 'blocked' || !singleBillNo.trim() || (!isSingleBillOnly() && !singleSerialNo.trim())">
                            <i class="fa-solid fa-check"></i><span>Save Entry</span>
                        </button>
                        <button type="button" @click="singleOpen = false" class="bsn-btn bsn-btn-outline">
                            <i class="fa-solid fa-xmark"></i><span>Cancel</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
