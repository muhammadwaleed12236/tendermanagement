<script>
    function chequeBatchEditor(config) {
        return {
            isEdit: !!config.isEdit,
            batchId: config.batchId || null,
            settleAdvance: config.settleAdvance !== undefined ? !!config.settleAdvance : true,
            activeSheetView: 'combined',
            activeSheet: 'department_copy',
            showAgprSplit: false,
            showBillsPanel: true,
            reconciling: false,
            departmentId: config.departmentId ? String(config.departmentId) : '',
            costCenter: config.costCenter || '',
            departmentName: config.departmentName || '',
            entryDate: config.entryDate || new Date().toISOString().slice(0, 10),
            remarks: config.remarks || '',
            onlineFeePerCheque: Number(config.onlineFeePerCheque ?? 100),
            previousOsAmount: Number(config.previousOsAmount ?? 0),
            previousOsDate: config.previousOsDate || '',
            cashAdvanceAmount: Number(config.cashAdvanceAmount ?? 0),
            cashAdvanceDate: config.cashAdvanceDate || '',
            cashAdvanceEntries: Array.isArray(config.cashAdvanceEntries) && config.cashAdvanceEntries.length > 0
                ? config.cashAdvanceEntries.map(e => ({ amount: Number(e.amount ?? 0), date: e.date || '' }))
                : [{ amount: Number(config.cashAdvanceAmount ?? 0), date: config.cashAdvanceDate || '' }],
            paidAmount: Number(config.paidAmount ?? 0),
            paidAmountDate: config.paidAmountDate || '',
            defaultOtherRate: 5,
            defaultVendorRate: 4,
            defaultAoRate: 1,
            sheet1: Array.isArray(config.sheet1) ? config.sheet1 : [],
            sheet2: Array.isArray(config.sheet2) ? config.sheet2 : [],
            advanceSummary: config.advanceData || { total_debit: 0, total_credit: 0, net_advance: 0, by_department: [], rows: [] },
            billsStatus: (config.initialReconcile && Array.isArray(config.initialReconcile.bills_status)) ? config.initialReconcile.bills_status : [],
            pendingBills: (config.initialReconcile && Array.isArray(config.initialReconcile.pending_bills)) ? config.initialReconcile.pending_bills : [],
            clearedBills: (config.initialReconcile && Array.isArray(config.initialReconcile.cleared_bills)) ? config.initialReconcile.cleared_bills : [],
            importingSheet1: false,
            importingSheet2: false,
            importNotice: '',
            importError: '',
            departmentsMap: config.departmentsMap || {},
            costCenterToDeptId: config.costCenterToDeptId || {},
            defaultCompany: config.defaultCompany || 'Al-Madina Enterprises',

            init() {
                this.sheet1 = (this.sheet1 || []).map(r => this.sanitizeRow(r));
                this.sheet2 = (this.sheet2 || []).map(r => this.sanitizeRow(r));
                if (!this.isEdit && this.sheet1.length === 0) {
                    this.addRow('department_copy');
                }
                if (!this.isEdit && this.sheet2.length === 0) {
                    this.addRow('office_record');
                }
            },

            erpRound(v) {
                const n = Number(v) || 0;
                return n < 0 ? -Math.round(Math.abs(n)) : Math.round(n);
            },

            normalizeTaxMode(mode) {
                const m = String(mode || '').trim();
                if (m === 'gst_18' || m === 'gst_18_20') return 'gst_18_20';
                if (m === 'gst_18_80') return 'gst_18_80';
                if (m === 'gst_18_100') return 'gst_18_100';
                if (m === 'sst_15_20') return 'sst_15_20';
                if (m === 'sst_15_80') return 'sst_15_80';
                if (m === 'sst_15_100') return 'sst_15_100';
                return 'without_tax';
            },

            sanitizeRow(raw) {
                const r = Object.assign({}, raw || {});
                r.tax_mode = this.normalizeTaxMode(r.tax_mode);
                [
                    'cheque_amount', 'bill_amount', 'expected_cheque', 'gst_amount', 'itax_5_5_amount',
                    'sst_amount', 'itax_15_amount', 'agpr_purchased_gst', 'agpr_purchased_itax',
                    'vendor_gst_difference', 'agpr_repaired_sst', 'agpr_repaired_itax', 'sst_difference',
                    'xyz_commission', 'agpr_commission', 'dept_commission', 'contractor_commission',
                    'total_deduction', 'amount_to_paid_department', 'other_commission', 'our_commission',
                    'ao_commission', 'vendor_profit'
                ].forEach(k => {
                    if (r[k] !== undefined && r[k] !== null && r[k] !== '') {
                        r[k] = this.erpRound(r[k]);
                    }
                });
                return r;
            },

            normalizeCc(cc) {
                return String(cc || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
            },

            get matchedBillCount() {
                return (this.clearedBills || []).length;
            },

            get pendingBillsReportUrl() {
                const params = new URLSearchParams();
                if (this.departmentId) params.set('department_id', this.departmentId);
                if (this.costCenter) params.set('cost_center', this.costCenter);
                return `{{ route('cheques.reports.pending-bills') }}` + (params.toString() ? `?${params.toString()}` : '');
            },

            async selectAgprQueueDepartment(deptId, cc, deptName) {
                this.departmentId = deptId ? String(deptId) : '';
                this.costCenter = cc || '';
                this.departmentName = deptName || '';
                await this.loadDepartmentReconciliation(true);
            },

            async onDepartmentChange() {
                const info = this.departmentsMap[this.departmentId];
                if (info) {
                    this.costCenter = (info.cost_center || this.costCenter || '').toUpperCase();
                    this.departmentName = info.name || this.departmentName;
                }
                await this.loadDepartmentReconciliation(!this.isEdit);
            },

            async onCostCenterChange() {
                const rawKey = String(this.costCenter || '').trim().toUpperCase();
                const normKey = this.normalizeCc(rawKey);
                const mappedId = this.costCenterToDeptId[rawKey] || this.costCenterToDeptId[normKey];
                if (mappedId && String(mappedId) !== String(this.departmentId)) {
                    this.departmentId = String(mappedId);
                    const info = this.departmentsMap[this.departmentId];
                    if (info) {
                        this.departmentName = info.name || this.departmentName;
                        if (info.cost_center) this.costCenter = info.cost_center;
                    }
                }
                await this.loadDepartmentReconciliation(!this.isEdit);
            },

            async loadDepartmentReconciliation(replaceChequeRows = true) {
                if (!this.departmentId && !String(this.costCenter || '').trim()) {
                    await this.refreshAdvanceSummary();
                    return;
                }
                this.reconciling = true;
                this.importError = '';
                try {
                    const params = new URLSearchParams();
                    if (this.departmentId) params.set('department_id', this.departmentId);
                    if (this.costCenter) params.set('cost_center', this.costCenter);
                    if (this.departmentName) params.set('department_name', this.departmentName);
                    if (this.batchId) params.set('batch_id', this.batchId);

                    const res = await fetch(`{{ route('cheques.reconcile-data') }}?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!res.ok) throw new Error('Unable to load department reconciliation data.');
                    const data = await res.json();
                    this.billsStatus = data.bills_status || [];
                    this.pendingBills = data.pending_bills || [];
                    this.clearedBills = data.cleared_bills || [];
                    if (data.advance_data) this.advanceSummary = data.advance_data;

                    const rows = data.cheque_rows || [];
                    if (replaceChequeRows && rows.length > 0) {
                        this.sheet1 = rows.map(r => this.sanitizeRow(r));
                        this.sheet2 = rows.map(r => this.sanitizeRow(r));
                        const matched = rows.filter(r => r.match_status === 'matched').length;
                        this.importNotice = `Loaded ${rows.length} AGPR cheque(s) for ${this.departmentName || this.costCenter}: ${matched} matched to Bills, ${this.pendingBills.length} bill(s) remain Pending.`;
                    }
                } catch (e) {
                    this.importError = e.message || 'Failed loading reconciliation.';
                } finally {
                    this.reconciling = false;
                }
            },

            async refreshAdvanceSummary() {
                try {
                    const params = new URLSearchParams();
                    if (this.departmentId) params.set('department_id', this.departmentId);
                    if (this.costCenter) params.set('cost_center', this.costCenter);
                    if (this.batchId) params.set('batch_id', this.batchId);
                    const res = await fetch(`{{ route('cheques.advance-summary') }}?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (res.ok) this.advanceSummary = await res.json();
                } catch (e) {
                    console.warn('Advance summary fetch failed', e);
                }
            },

            newEmptyRow() {
                return {
                    bill_id: '',
                    agpr_entry_id: null,
                    cost_center: this.costCenter || '',
                    department_name: this.departmentName || '',
                    company_name: this.defaultCompany,
                    token_number: '',
                    document_number: '',
                    cheque_date: this.entryDate || new Date().toISOString().slice(0, 10),
                    tax_mode: 'without_tax',
                    sst_deduction_mode: '20',
                    cheque_amount: 0,
                    bill_amount: 0,
                    expected_cheque: 0,
                    gst_amount: 0,
                    itax_5_5_amount: 0,
                    sst_amount: 0,
                    itax_15_amount: 0,
                    agpr_purchased_gst: 0,
                    agpr_purchased_itax: 0,
                    vendor_gst_difference: 0,
                    agpr_repaired_sst: 0,
                    agpr_repaired_itax: 0,
                    sst_difference: 0,
                    xyz_commission: 0,
                    agpr_commission: 0,
                    dept_commission: 0,
                    contractor_commission: 0,
                    total_deduction: 0,
                    amount_to_paid_department: 0,
                    other_comm_rate: this.defaultOtherRate,
                    vendor_comm_rate: this.defaultVendorRate,
                    ao_comm_rate: this.defaultAoRate,
                    other_commission: 0,
                    our_commission: 0,
                    ao_commission: 0,
                    vendor_profit: 0,
                };
            },

            addBothRows() {
                this.sheet1.push(this.newEmptyRow());
                this.sheet2.push(this.newEmptyRow());
            },

            addRow(target = null) {
                const s = target || this.activeSheet;
                if (s === 'office_record') {
                    this.sheet2.push(this.newEmptyRow());
                } else {
                    this.sheet1.push(this.newEmptyRow());
                }
            },

            syncSheet2FromSheet1() {
                this.sheet2 = this.sheet1.map(r => Object.assign({}, r, {
                    cost_center: r.cost_center || this.costCenter || '',
                    department_name: r.department_name || this.departmentName || '',
                    other_comm_rate: r.other_comm_rate ?? this.defaultOtherRate,
                    vendor_comm_rate: r.vendor_comm_rate ?? this.defaultVendorRate,
                    ao_comm_rate: r.ao_comm_rate ?? this.defaultAoRate,
                }));
                this.applyOfficeRatesAll();
                this.importNotice = 'Synchronized all rows from Department Copy (Sheet-1) into Office Record (Sheet-2).';
            },

            onRowBillLinkChange(row) {
                const bill = (this.billsStatus || []).find(b => String(b.id) === String(row.bill_id));
                if (!bill) {
                    this.recalcFromFormula(row);
                    return;
                }
                row.bill_amount = this.erpRound(bill.bill_amount);
                if (bill.company_name) row.company_name = bill.company_name;
                const chq = this.erpRound(row.cheque_amount);
                const rate = Number(bill.gst_rate || 0);
                const declared = [];
                if (bill.tax_type === 'gst_18' || Math.abs(rate - 18) < 0.5) {
                    declared.push('gst_18_20', 'gst_18_80', 'gst_18_100');
                }
                if (bill.tax_type === 'sst_15' || Math.abs(rate - 15) < 0.5) {
                    declared.push('sst_15_20', 'sst_15_80', 'sst_15_100');
                }
                if ((bill.tax_type === 'without_tax' || !bill.tax_type) && rate <= 0) {
                    declared.push('without_tax');
                }

                // Choose matching tax mode across all 6+1 formulas automatically against Cheque Amount
                const modes = ['without_tax', 'gst_18_20', 'gst_18_80', 'gst_18_100', 'sst_15_20', 'sst_15_80', 'sst_15_100'];
                let bestMode = this.normalizeTaxMode(row.tax_mode);
                let bestScore = Infinity;
                modes.forEach(m => {
                    const exp = this.calcExpectedCheque(row.bill_amount, m);
                    const d = Math.abs(exp - chq) - (declared.includes(m) ? 0.25 : 0);
                    if (d < bestScore) { bestScore = d; bestMode = m; }
                });
                row.tax_mode = bestMode;
                this.recalcFromFormula(row);
                this.updateBillStatusBadges();
            },

            updateBillStatusBadges() {
                const usedBillMap = {};
                this.sheet1.forEach(r => {
                    if (r.bill_id) usedBillMap[String(r.bill_id)] = r;
                });
                this.billsStatus.forEach(b => {
                    if (usedBillMap[String(b.id)]) {
                        b.reconcile_status = 'matched';
                        b.matched_document_number = usedBillMap[String(b.id)].document_number;
                        b.matched_token_number = usedBillMap[String(b.id)].token_number;
                        b.matched_cheque_amount = this.erpRound(usedBillMap[String(b.id)].cheque_amount);
                    } else if (b.bill_status === 'paid') {
                        b.reconcile_status = 'cleared';
                    } else {
                        b.reconcile_status = 'pending';
                        b.matched_document_number = null;
                        b.matched_token_number = null;
                        b.matched_cheque_amount = null;
                    }
                });
                this.pendingBills = this.billsStatus.filter(b => b.reconcile_status === 'pending');
                this.clearedBills = this.billsStatus.filter(b => b.reconcile_status !== 'pending');
            },

            calcExpectedCheque(bill, mode) {
                const b = this.erpRound(bill);
                const m = this.normalizeTaxMode(mode);
                if (m === 'gst_18_20') return this.erpRound(b - (b / 1.18) * 0.18 * 0.20 - b * 0.055);
                if (m === 'gst_18_80') return this.erpRound(b - (b / 1.18) * 0.18 * 0.80 - b * 0.055);
                if (m === 'gst_18_100') return this.erpRound(b - (b / 1.18) * 0.18 - b * 0.055);
                if (m === 'sst_15_20') return this.erpRound(b - (b / 1.15) * 0.15 * 0.20 - b * 0.15);
                if (m === 'sst_15_80') return this.erpRound(b - (b / 1.15) * 0.15 * 0.80 - b * 0.15);
                if (m === 'sst_15_100') return this.erpRound(b - (b / 1.15) * 0.15 - b * 0.15);
                return b;
            },

            recalcFromFormula(row) {
                const chq = this.erpRound(row.cheque_amount);
                const bill = this.erpRound(row.bill_amount);
                const mode = this.normalizeTaxMode(row.tax_mode);
                row.tax_mode = mode;

                let gst18 = 0, i55 = 0, sst15 = 0, i15 = 0;
                let agprGst = 0, gstDiff = 0, agprSst = 0, sstDiff = 0;
                let dedPct = '20';

                if ((mode === 'gst_18_20' || mode === 'gst_18_80' || mode === 'gst_18_100') && bill > 0) {
                    gst18 = this.erpRound((bill / 1.18) * 0.18);
                    i55 = this.erpRound(bill * 0.055);
                    if (mode === 'gst_18_100') {
                        agprGst = gst18;
                        dedPct = '100';
                    } else if (mode === 'gst_18_80') {
                        agprGst = this.erpRound(gst18 * 0.80);
                        dedPct = '80';
                    } else {
                        agprGst = this.erpRound(gst18 * 0.20);
                        dedPct = '20';
                    }
                    gstDiff = this.erpRound(gst18 - agprGst);
                } else if ((mode === 'sst_15_20' || mode === 'sst_15_80' || mode === 'sst_15_100') && bill > 0) {
                    sst15 = this.erpRound((bill / 1.15) * 0.15);
                    i15 = this.erpRound(bill * 0.15);
                    if (mode === 'sst_15_100') {
                        agprSst = sst15;
                        dedPct = '100';
                    } else if (mode === 'sst_15_80') {
                        agprSst = this.erpRound(sst15 * 0.80);
                        dedPct = '80';
                    } else {
                        agprSst = this.erpRound(sst15 * 0.20);
                        dedPct = '20';
                    }
                    sstDiff = this.erpRound(sst15 - agprSst);
                }

                const agprComm = this.erpRound(chq * 0.05);
                const deptComm = this.erpRound(chq * 0.02);
                const contComm = this.erpRound(chq * 0.03);
                const totalVendorComm = this.erpRound(chq * 0.10);

                row.sst_deduction_mode = dedPct;
                row.gst_amount = gst18;
                row.itax_5_5_amount = i55;
                row.sst_amount = sst15;
                row.itax_15_amount = i15;
                row.agpr_purchased_gst = agprGst;
                row.agpr_purchased_itax = i55;
                row.vendor_gst_difference = gstDiff;
                row.agpr_repaired_sst = agprSst;
                row.agpr_repaired_itax = i15;
                row.sst_difference = sstDiff;
                row.agpr_commission = agprComm;
                row.dept_commission = deptComm;
                row.contractor_commission = contComm;
                row.xyz_commission = totalVendorComm;
                row.expected_cheque = bill > 0 ? this.calcExpectedCheque(bill, mode) : chq;

                const ded = this.erpRound(gst18 + i55 + sst15 + i15 + totalVendorComm);
                row.total_deduction = ded;
                row.amount_to_paid_department = this.erpRound(bill - ded);

                // Keep Sheet-2 values on the row updated cleanly too
                this.recalcOfficeRow(row);
            },

            recalcManualTotals(row) {
                const bill = this.erpRound(row.bill_amount);
                const ded = this.erpRound(
                    this.erpRound(row.gst_amount)
                    + this.erpRound(row.itax_5_5_amount)
                    + this.erpRound(row.itax_15_amount)
                    + this.erpRound(row.sst_amount)
                    + this.erpRound(row.xyz_commission)
                );
                row.total_deduction = ded;
                row.amount_to_paid_department = this.erpRound(bill - ded);
            },

            recalcOfficeRow(row) {
                const chq = this.erpRound(row.cheque_amount);
                const bill = this.erpRound(row.bill_amount);
                const oRate = parseFloat(row.other_comm_rate ?? this.defaultOtherRate) || 0;
                const vRate = parseFloat(row.vendor_comm_rate ?? this.defaultVendorRate) || 0;
                const aRate = parseFloat(row.ao_comm_rate ?? this.defaultAoRate) || 0;

                row.other_commission = this.erpRound(chq * (oRate / 100));
                row.our_commission = this.erpRound(bill * (vRate / 100));
                row.ao_commission = this.erpRound(chq * (aRate / 100));
                this.recalcOfficeProfitOnly(row);
            },

            recalcOfficeProfitOnly(row) {
                const sstDiff = this.erpRound(row.sst_difference);
                const gstDiff = this.erpRound(row.vendor_gst_difference);
                const vendComm = this.erpRound(row.our_commission);
                row.vendor_profit = this.erpRound(sstDiff + gstDiff + vendComm);
            },

            applyOfficeRatesAll() {
                this.sheet2.forEach(r => {
                    r.other_comm_rate = this.defaultOtherRate;
                    r.vendor_comm_rate = this.defaultVendorRate;
                    r.ao_comm_rate = this.defaultAoRate;
                    this.recalcOfficeRow(r);
                });
                this.importNotice = `Applied ${this.defaultOtherRate}% Other, ${this.defaultVendorRate}% Vendor, ${this.defaultAoRate}% AO across Office Record (Sheet-2).`;
            },

            focusRowInput(index, sheetName = null) {
                const s = sheetName || this.activeSheet;
                const el = document.getElementById(`chq-row-company-${s}-${index}`);
                if (el) { el.focus(); el.select(); }
            },

            removeRow(index, sheetName = null) {
                const s = sheetName || this.activeSheet;
                if (s === 'office_record') {
                    this.sheet2.splice(index, 1);
                } else {
                    this.sheet1.splice(index, 1);
                    this.updateBillStatusBadges();
                }
            },

            async clearActiveSheet(sheetName = null) {
                const s = sheetName || (this.activeSheetView === 'office_record' ? 'office_record' : 'department_copy');
                if (this.activeSheetView === 'combined' && !sheetName) {
                    const res = await window.erpPopup.warning('Clear all rows in BOTH Department Copy (Sheet-1) and Office Record (Sheet-2)?', {
                        showCancel: true,
                        confirmText: 'Clear Both',
                        cancelText: 'Cancel',
                    });
                    if (!res.confirmed) return;
                    this.sheet1 = [];
                    this.sheet2 = [];
                    this.updateBillStatusBadges();
                    return;
                }
                const sheetLabel = s === 'office_record' ? 'Office Record (Sheet-2)' : 'Department Copy (Sheet-1)';
                const res = await window.erpPopup.warning('Clear all rows in ' + sheetLabel + '?', {
                    showCancel: true,
                    confirmText: 'Clear Rows',
                    cancelText: 'Cancel',
                });
                if (!res.confirmed) return;
                if (s === 'office_record') this.sheet2 = [];
                else { this.sheet1 = []; this.updateBillStatusBadges(); }
            },

            sumRows(rows, field) {
                return this.erpRound(rows.reduce((acc, r) => acc + this.erpRound(r[field]), 0));
            },

            sheetTotals(sheetName) {
                const rows = sheetName === 'office_record' ? this.sheet2 : this.sheet1;
                return {
                    count: rows.length,
                    cheque_amount: this.sumRows(rows, 'cheque_amount'),
                    bill_amount: this.sumRows(rows, 'bill_amount'),
                    gst_amount: this.sumRows(rows, 'gst_amount'),
                    itax_5_5_amount: this.sumRows(rows, 'itax_5_5_amount'),
                    itax_15_amount: this.sumRows(rows, 'itax_15_amount'),
                    sst_amount: this.sumRows(rows, 'sst_amount'),
                    xyz_commission: this.sumRows(rows, 'xyz_commission'),
                    total_deduction: this.sumRows(rows, 'total_deduction'),
                    amount_to_paid_department: this.sumRows(rows, 'amount_to_paid_department'),
                };
            },

            get sheet2Totals() {
                const rows = this.sheet2;
                return {
                    count: rows.length,
                    cheque_amount: this.sumRows(rows, 'cheque_amount'),
                    bill_amount: this.sumRows(rows, 'bill_amount'),
                    sst_difference: this.sumRows(rows, 'sst_difference'),
                    vendor_gst_difference: this.sumRows(rows, 'vendor_gst_difference'),
                    other_commission: this.sumRows(rows, 'other_commission'),
                    our_commission: this.sumRows(rows, 'our_commission'),
                    ao_commission: this.sumRows(rows, 'ao_commission'),
                    vendor_profit: this.sumRows(rows, 'vendor_profit'),
                };
            },

            get firstCashAdvanceDate() {
                const found = (this.cashAdvanceEntries || []).find(e => Number(e.amount) > 0 && e.date);
                return found ? found.date : (this.cashAdvanceEntries?.[0]?.date || '');
            },

            addCashAdvanceEntry() {
                this.cashAdvanceEntries.push({ amount: 0, date: '' });
            },

            removeCashAdvanceEntry(idx) {
                if (this.cashAdvanceEntries.length <= 1) {
                    this.cashAdvanceEntries = [{ amount: 0, date: '' }];
                    return;
                }
                this.cashAdvanceEntries.splice(idx, 1);
            },

            get deptSummary() {
                const rows = this.sheet1;
                const count = rows.length;
                const bill = this.sumRows(rows, 'bill_amount');
                const ded = this.sumRows(rows, 'total_deduction');
                const netPayable = this.sumRows(rows, 'amount_to_paid_department');
                const online = this.erpRound(count * (parseFloat(this.onlineFeePerCheque) || 0));
                const afterOnline = this.erpRound(netPayable - online);
                const prevOs = this.erpRound(this.previousOsAmount);
                const adv = this.erpRound(this.advanceSummary?.net_advance);
                const cashAdv = this.erpRound((this.cashAdvanceEntries || []).reduce((acc, e) => acc + this.erpRound(e.amount), 0));
                const afterAdv = this.erpRound(afterOnline - prevOs - adv - cashAdv);
                const paid = this.erpRound(this.paidAmount);
                const finalBalance = this.erpRound(afterAdv - paid);
                return { count, bill, ded, netPayable, online, afterOnline, prevOs, adv, cashAdv, paid, finalBalance };
            },

            async uploadSheetExcel(event, targetSheet) {
                const file = event.target.files[0];
                if (!file) return;
                this.importError = '';
                this.importNotice = '';
                if (targetSheet === 'office_record') this.importingSheet2 = true;
                else this.importingSheet1 = true;

                try {
                    const fd = new FormData();
                    fd.append('excel_file', file);
                    fd.append('target_sheet', targetSheet);
                    fd.append('_token', '{{ csrf_token() }}');

                    const res = await fetch(`{{ route('cheques.import-sheet') }}`, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json' },
                        body: fd
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        const firstErr = data?.errors ? Object.values(data.errors).flat()[0] : (data?.message || 'Import failed.');
                        throw new Error(firstErr);
                    }

                    const importedRows = data.rows || [];
                    const currentArr = targetSheet === 'office_record' ? this.sheet2 : this.sheet1;
                    let shouldAppend = false;

                    if (currentArr.length > 0 && currentArr.some(r => (r.document_number || '').trim() !== '' || parseFloat(r.bill_amount) > 0)) {
                        const modeChoice = await window.erpPopup.warning(
                            `Existing rows found in ${targetSheet === 'office_record' ? 'Office Record (Sheet-2)' : 'Department Copy (Sheet-1)'}. Replace them with ${importedRows.length} imported rows or Append?`,
                            { showCancel: true, confirmText: 'Replace Rows', cancelText: 'Append Rows' }
                        );
                        if (modeChoice.action === 'close') return;
                        shouldAppend = !modeChoice.confirmed;
                    }

                    if (targetSheet === 'office_record') {
                        this.sheet2 = shouldAppend ? [...this.sheet2, ...importedRows] : importedRows;
                    } else {
                        this.sheet1 = shouldAppend ? [...this.sheet1, ...importedRows] : importedRows;
                        const s2Paired = Array.isArray(data.sheet2_rows) && data.sheet2_rows.length > 0
                            ? data.sheet2_rows
                            : importedRows.map(r => Object.assign({}, r, {
                                cost_center: r.cost_center || this.costCenter || '',
                                department_name: r.department_name || this.departmentName || '',
                                other_comm_rate: r.other_comm_rate ?? this.defaultOtherRate,
                                vendor_comm_rate: r.vendor_comm_rate ?? this.defaultVendorRate,
                                ao_comm_rate: r.ao_comm_rate ?? this.defaultAoRate,
                            }));
                        this.sheet2 = shouldAppend ? [...this.sheet2, ...s2Paired] : s2Paired;
                        if (data.meta) {
                            if (data.meta.previous_os_amount !== undefined) this.previousOsAmount = Number(data.meta.previous_os_amount) || 0;
                            if (data.meta.previous_os_date) this.previousOsDate = data.meta.previous_os_date;
                            if (Array.isArray(data.meta.cash_advance_entries) && data.meta.cash_advance_entries.length > 0) {
                                this.cashAdvanceEntries = data.meta.cash_advance_entries;
                            }
                            if (data.meta.paid_amount !== undefined) this.paidAmount = Number(data.meta.paid_amount) || 0;
                            if (data.meta.paid_amount_date) this.paidAmountDate = data.meta.paid_amount_date;
                        }
                    }

                    this.activeSheet = targetSheet;
                    if (this.activeSheetView !== 'combined') this.activeSheetView = targetSheet;
                    this.importNotice = `Imported ${importedRows.length} rows into ${targetSheet === 'office_record' ? 'Office Record (Sheet-2)' : 'Department Copy (Sheet-1)'}. Review values below and click ${this.isEdit ? 'Update Entry' : 'Save Entry'}.`;
                } catch (err) {
                    this.importError = err.message || 'Could not parse uploaded spreadsheet.';
                } finally {
                    this.importingSheet1 = false;
                    this.importingSheet2 = false;
                    event.target.value = '';
                }
            },

            fmt(n) {
                return this.erpRound(n).toLocaleString('en-PK', { maximumFractionDigits: 0 });
            },

            exportLiveExcel(exportType = 'combined') {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route('cheques.export-live') }}';
                form.style.display = 'none';
                const fields = {
                    _token: '{{ csrf_token() }}',
                    export_type: exportType || 'combined',
                    batch_id: this.batchId || '',
                    department_id: this.departmentId || '',
                    cost_center: this.costCenter || '',
                    department_name: this.departmentName || '',
                    online_fee_per_cheque: this.onlineFeePerCheque ?? 100,
                    previous_os_amount: this.previousOsAmount ?? 0,
                    previous_os_date: this.previousOsDate || '',
                    cash_advance_entries_json: JSON.stringify(this.cashAdvanceEntries || []),
                    paid_amount: this.paidAmount ?? 0,
                    paid_amount_date: this.paidAmountDate || '',
                    sheet1_items_json: JSON.stringify(this.sheet1 || []),
                    sheet2_items_json: JSON.stringify(this.sheet2 || []),
                };
                Object.entries(fields).forEach(([k, v]) => {
                    const inp = document.createElement('input');
                    inp.type = 'hidden';
                    inp.name = k;
                    inp.value = String(v);
                    form.appendChild(inp);
                });
                document.body.appendChild(form);
                form.submit();
                setTimeout(() => form.remove(), 1000);
            },

            submitForm(mode) {
                this.$refs.actionModeInput.value = mode;
                this.$refs.sheet1Input.value = JSON.stringify(this.sheet1);
                this.$refs.sheet2Input.value = JSON.stringify(this.sheet2);
                if (this.$refs.cashAdvanceEntriesInput) {
                    this.$refs.cashAdvanceEntriesInput.value = JSON.stringify(this.cashAdvanceEntries || []);
                }
                this.$refs.batchForm.submit();
            }
        };
    }
</script>
