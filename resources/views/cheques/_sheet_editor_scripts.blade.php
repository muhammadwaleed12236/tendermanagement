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
            findingClosestMatch: false,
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
            selectedCombineBillIds: [],
            combineModal: {
                open: false,
                bills: [],
                companyName: '',
                departmentName: '',
                totalBillAmount: 0,
                tokenNumber: '',
                documentNumber: '',
                paymentDate: '',
                actualAmount: 0,
                taxMode: 'without_tax',
                matchedRowIndex: null,
                matchedAgprEntryId: null,
                searchingToken: false,
                lookupMessage: '',
            },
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
                r.combined_bill_ids = Array.isArray(r.combined_bill_ids) ? r.combined_bill_ids.map(x => Number(x)).filter(x => x > 0) : [];
                r.is_combined_match = Boolean(r.is_combined_match) || r.combined_bill_ids.length > 1;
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

            get unmatchedChequeRowsCount() {
                return (this.sheet1 || []).filter(r => !r.bill_id && Number(r.cheque_amount || 0) > 0).length;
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
                    if (data.resolved_department_id && (!this.departmentId || String(this.departmentId) !== String(data.resolved_department_id))) {
                        this.departmentId = String(data.resolved_department_id);
                    }
                    if (data.resolved_department_name) {
                        this.departmentName = data.resolved_department_name;
                    }
                    this.billsStatus = data.bills_status || [];
                    this.pendingBills = data.pending_bills || [];
                    this.clearedBills = data.cleared_bills || [];
                    if (data.advance_data) this.advanceSummary = data.advance_data;

                    const rows = data.cheque_rows || [];
                    if (replaceChequeRows && rows.length > 0) {
                        this.sheet1 = rows.map(r => this.sanitizeRow(r));
                        this.sheet2 = rows.map(r => this.sanitizeRow(r));
                        const matched = rows.filter(r => r.match_status === 'matched').length;
                        this.importNotice = `Loaded ${rows.length} cheque(s) for ${this.departmentName || this.costCenter}: ${matched} matched to Bills, ${this.pendingBills.length} bill(s) remain Pending.`;
                    }
                    this.recalculateLocalClosestSuggestions();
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

            taxFamilyForBill(bill) {
                if (!bill) return 'custom';
                if (bill.pol_table_type) return 'without_tax';
                const taxType = String(bill.tax_type || '').toLowerCase();
                const rate = Number(bill.gst_rate || 0);
                const gstAmt = Number(bill.gst_amount || 0);
                const hasTax = gstAmt > 0 || (Number(bill.bill_amount || 0) > Number(bill.gross_amount || 0) + 0.5 && Number(bill.gross_amount || 0) > 0);
                if (taxType === 'gst_18' || (Math.abs(rate - 18) < 0.5 && (hasTax || taxType !== 'without_tax'))) {
                    return 'gst';
                }
                if (taxType === 'sst_15' || (Math.abs(rate - 15) < 0.5 && (hasTax || taxType !== 'without_tax'))) {
                    return 'sst';
                }
                if (rate <= 0 && !hasTax && (taxType === 'without_tax' || taxType === 'none' || !taxType)) {
                    return 'without_tax';
                }
                return 'custom';
            },

            pickBestModeForBillAndChequeJs(bill, chequeAmount) {
                const billAmt = this.erpRound(bill.bill_amount);
                const chq = this.erpRound(chequeAmount);
                const fam = this.taxFamilyForBill(bill);
                let modes = ['without_tax', 'gst_18_20', 'gst_18_80', 'gst_18_100', 'sst_15_20', 'sst_15_80', 'sst_15_100'];
                if (fam === 'gst') modes = ['gst_18_20', 'gst_18_80', 'gst_18_100'];
                else if (fam === 'sst') modes = ['sst_15_20', 'sst_15_80', 'sst_15_100'];
                else if (fam === 'without_tax') modes = ['without_tax'];

                let bestMode = modes[0];
                let bestExp = billAmt;
                let bestDiff = Infinity;
                modes.forEach(m => {
                    const exp = this.calcExpectedCheque(billAmt, m);
                    const d = Math.abs(exp - chq);
                    if (d < bestDiff) {
                        bestDiff = d;
                        bestMode = m;
                        bestExp = exp;
                    }
                });
                return { mode: bestMode, expected: bestExp, diff: bestDiff };
            },

            onRowBillLinkChange(row, rowIdx = null) {
                const bill = (this.billsStatus || []).find(b => String(b.id) === String(row.bill_id));
                row.combined_bill_ids = [];
                row.is_combined_match = false;
                if (!bill) {
                    row.matched_bill_number = null;
                    row.match_status = 'unmatched';
                    this.recalcFromFormula(row, true, rowIdx);
                    this.updateBillStatusBadges();
                    this.recalculateLocalClosestSuggestions();
                    return;
                }
                row.bill_amount = this.erpRound(bill.bill_amount);
                row.matched_bill_number = bill.bill_number;
                row.match_status = 'matched';
                row.suggested_bill = null;
                if (bill.company_name) row.company_name = bill.company_name;

                const best = this.pickBestModeForBillAndChequeJs(bill, row.cheque_amount);
                row.tax_mode = best.mode;
                this.recalcFromFormula(row, true, rowIdx);
                this.updateBillStatusBadges();
                this.recalculateLocalClosestSuggestions();
            },

            syncSheet2FromSheet1Row(s1Row, rowIdx = null) {
                if (!s1Row || !Array.isArray(this.sheet2)) return;
                let targetIdx = -1;
                if (s1Row.agpr_entry_id) {
                    targetIdx = this.sheet2.findIndex(r => String(r.agpr_entry_id || '') === String(s1Row.agpr_entry_id));
                }
                if (targetIdx < 0 && rowIdx !== null && rowIdx >= 0 && rowIdx < this.sheet2.length) {
                    targetIdx = rowIdx;
                }
                if (targetIdx < 0) {
                    targetIdx = this.sheet1.indexOf(s1Row);
                }
                if (targetIdx < 0 || targetIdx >= this.sheet2.length) return;

                const s2 = this.sheet2[targetIdx];
                const sharedKeys = [
                    'bill_id', 'combined_bill_ids', 'is_combined_match', 'matched_bill_number', 'cost_center', 'department_name',
                    'company_name', 'token_number', 'document_number', 'cheque_date',
                    'tax_mode', 'sst_deduction_mode', 'cheque_amount', 'bill_amount',
                    'expected_cheque', 'agpr_purchased_gst', 'agpr_purchased_itax',
                    'vendor_gst_difference', 'agpr_repaired_sst', 'agpr_repaired_itax',
                    'sst_difference', 'match_status'
                ];
                sharedKeys.forEach(k => {
                    if (s1Row[k] !== undefined) s2[k] = s1Row[k];
                });
                this.recalcOfficeRow(s2);
            },

            isBillSelectedForCombine(billId) {
                return (this.selectedCombineBillIds || []).includes(String(billId));
            },

            toggleBillForCombine(billId) {
                const key = String(billId);
                if (this.isBillSelectedForCombine(key)) {
                    this.selectedCombineBillIds = this.selectedCombineBillIds.filter(id => id !== key);
                } else {
                    this.selectedCombineBillIds = [...this.selectedCombineBillIds, key];
                }
            },

            toggleSelectAllPendingCombine(checked) {
                if (checked) {
                    this.selectedCombineBillIds = (this.pendingBills || []).map(b => String(b.id));
                } else {
                    this.selectedCombineBillIds = [];
                }
            },

            get selectedCombineBills() {
                const selectedSet = new Set(this.selectedCombineBillIds || []);
                return (this.pendingBills || []).filter(b => selectedSet.has(String(b.id)));
            },

            get selectedCombineTotal() {
                return this.erpRound((this.selectedCombineBills || []).reduce((acc, b) => acc + this.erpRound(b.bill_amount), 0));
            },

            get combineAvailableAgprRows() {
                const stopSet = new Set(['m', 's', 'ms', 'enterprises', 'enterprise', 'traders', 'trader', 'services', 'service', 'petroleum', 'petrolium', 'and', 'co', 'company', 'pvt', 'ltd', 'corporation', 'corp', 'inc']);
                const normCo = (s) => {
                    const t = String(s || '').toLowerCase().replace(/\bm\s*\/\s*s\b/gi, ' ').replace(/[^a-z0-9\s]/g, ' ').split(/\s+/).filter(Boolean);
                    const f = t.filter(w => !stopSet.has(w));
                    return (f.length > 0 ? f : t).join('');
                };
                const targetCo = normCo(this.combineModal.companyName);
                const list = [];
                (this.sheet1 || []).forEach((row, idx) => {
                    if (row.bill_id || (Array.isArray(row.combined_bill_ids) && row.combined_bill_ids.length > 0)) return;
                    if (Number(row.cheque_amount || 0) <= 0 && !(row.token_number || '').trim()) return;
                    const rCo = normCo(row.company_name);
                    const same = !targetCo || !rCo || rCo === targetCo || rCo.includes(targetCo) || targetCo.includes(rCo);
                    if (same) list.push({ idx, row });
                });
                return list;
            },

            get combineExpectedAmount() {
                return this.calcExpectedCheque(this.combineModal.totalBillAmount || 0, this.combineModal.taxMode || 'without_tax');
            },

            normBillHead(bill) {
                if (!bill) return '';
                const k = String(bill.account_head_key ?? '').trim();
                if (k) return k;
                return String(bill.account_head_label ?? '').toLowerCase().replace(/[^a-z0-9\s]/g, ' ').replace(/\s+/g, ' ').trim();
            },

            get combinePrimaryHead() {
                const bills = this.combineModal.bills || [];
                if (bills.length === 0) return { key: '', label: '-' };
                const counts = {};
                const labels = {};
                bills.forEach(b => {
                    const k = this.normBillHead(b);
                    counts[k] = (counts[k] || 0) + 1;
                    if (!labels[k]) labels[k] = b.account_head_label || 'Standard / General';
                });
                let bestKey = this.normBillHead(bills[0]);
                let bestCount = -1;
                bills.forEach(b => {
                    const k = this.normBillHead(b);
                    if (counts[k] > bestCount) {
                        bestCount = counts[k];
                        bestKey = k;
                    }
                });
                return { key: bestKey, label: labels[bestKey] || 'Standard / General' };
            },

            isBillHeadMismatched(bill) {
                const bills = this.combineModal.bills || [];
                if (bills.length < 2) return false;
                return this.normBillHead(bill) !== this.combinePrimaryHead.key;
            },

            get combineHasHeadMismatch() {
                const bills = this.combineModal.bills || [];
                if (bills.length < 2) return false;
                const primaryKey = this.combinePrimaryHead.key;
                return bills.some(b => this.normBillHead(b) !== primaryKey);
            },

            removeBillFromCombineModal(billId) {
                const sid = String(billId);
                this.combineModal.bills = (this.combineModal.bills || []).filter(b => String(b.id) !== sid);
                this.selectedCombineBillIds = (this.selectedCombineBillIds || []).filter(id => String(id) !== sid);
                if (this.combineModal.bills.length === 0) {
                    this.combineModal.open = false;
                    return;
                }
                const totalBillAmt = this.erpRound(this.combineModal.bills.reduce((acc, b) => acc + this.erpRound(b.bill_amount), 0));
                this.combineModal.totalBillAmount = totalBillAmt;
                if (this.combineModal.matchedRowIndex === null && !this.combineModal.matchedAgprEntryId) {
                    this.combineModal.actualAmount = this.calcExpectedCheque(totalBillAmt, this.combineModal.taxMode || 'without_tax');
                }
            },

            get combineDifferenceInfo() {
                if (this.combineHasHeadMismatch) {
                    return {
                        matched: false,
                        mismatch: true,
                        label: `Different Head — Only "${this.combinePrimaryHead.label}" allowed`
                    };
                }
                const billTot = this.erpRound(this.combineModal.totalBillAmount || 0);
                const actual = this.erpRound(this.combineModal.actualAmount || 0);
                const expected = this.erpRound(this.combineExpectedAmount || billTot);
                const diffExp = this.erpRound(actual - expected);
                const absExp = Math.abs(diffExp);
                if (actual <= 0) {
                    return { matched: false, label: 'Enter Actual Payment Amount to verify' };
                }
                if (absExp <= 2) {
                    return {
                        matched: true,
                        label: `Difference: Rs. ${this.fmt(absExp)} (Amount Matched)`
                    };
                }
                return {
                    matched: absExp <= Math.max(25, Math.round(expected * 0.02)),
                    label: `Difference: Rs. ${this.fmt(absExp)} (Est: Rs. ${this.fmt(expected)} vs Bill Rs. ${this.fmt(billTot)})`
                };
            },

            async openCombineBillsModal() {
                const bills = this.selectedCombineBills;
                if (bills.length < 2) {
                    await window.erpPopup.warning('Please select at least 2 pending bills to combine under one payment.');
                    return;
                }

                const stopSet = new Set(['m', 's', 'ms', 'enterprises', 'enterprise', 'traders', 'trader', 'services', 'service', 'petroleum', 'petrolium', 'and', 'co', 'company', 'pvt', 'ltd', 'corporation', 'corp', 'inc']);
                const normCo = (s) => {
                    const t = String(s || '').toLowerCase().replace(/\bm\s*\/\s*s\b/gi, ' ').replace(/[^a-z0-9\s]/g, ' ').split(/\s+/).filter(Boolean);
                    const f = t.filter(w => !stopSet.has(w));
                    return (f.length > 0 ? f : t).join('');
                };
                const firstKey = normCo(bills[0].company_name);
                const mixedCompany = bills.some(b => {
                    const k = normCo(b.company_name);
                    return firstKey && k && k !== firstKey && !k.includes(firstKey) && !firstKey.includes(k);
                });
                if (mixedCompany) {
                    await window.erpPopup.warning('Please select bills belonging to the same Company / Vendor to combine into one payment.');
                    return;
                }

                const totalBillAmt = this.erpRound(bills.reduce((acc, b) => acc + this.erpRound(b.bill_amount), 0));
                const firstFam = this.taxFamilyForBill(bills[0]);
                let initTaxMode = 'without_tax';
                if (firstFam === 'gst') initTaxMode = 'gst_18_20';
                else if (firstFam === 'sst') initTaxMode = 'sst_15_20';

                this.combineModal = {
                    open: true,
                    bills: bills.map(b => ({ ...b })),
                    companyName: bills[0].company_name || this.defaultCompany,
                    departmentName: bills[0].department_name || this.departmentName || '-',
                    totalBillAmount: totalBillAmt,
                    tokenNumber: '',
                    documentNumber: '',
                    paymentDate: this.entryDate || new Date().toISOString().slice(0, 10),
                    actualAmount: this.calcExpectedCheque(totalBillAmt, initTaxMode),
                    taxMode: initTaxMode,
                    matchedRowIndex: null,
                    matchedAgprEntryId: null,
                    searchingToken: false,
                    lookupMessage: '',
                };

                const avail = this.combineAvailableAgprRows;
                if (avail.length === 1) {
                    this.fillCombineFromSheetRow(avail[0].idx);
                }
            },

            closeCombineModal() {
                this.combineModal.open = false;
            },

            fillCombineFromSheetRow(rowIdx) {
                const r = this.sheet1[rowIdx];
                if (!r) return;
                this.combineModal.matchedRowIndex = rowIdx;
                this.combineModal.matchedAgprEntryId = r.agpr_entry_id || null;
                this.combineModal.tokenNumber = r.token_number || '';
                this.combineModal.documentNumber = r.document_number || '';
                if (r.cheque_date) this.combineModal.paymentDate = r.cheque_date;
                if (Number(r.cheque_amount || 0) > 0) {
                    this.combineModal.actualAmount = this.erpRound(r.cheque_amount);
                }
                const best = this.pickBestModeForBillAndChequeJs(
                    Object.assign({}, this.combineModal.bills[0], { bill_amount: this.combineModal.totalBillAmount }),
                    this.combineModal.actualAmount
                );
                if (best && best.mode) this.combineModal.taxMode = best.mode;
                this.combineModal.lookupMessage = `Linked Cheque Row #${rowIdx + 1} (Token #${r.token_number || '-'}).`;
            },

            async lookupAgprTokenForCombine() {
                const tok = String(this.combineModal.tokenNumber || '').trim();
                if (!tok) {
                    this.combineModal.lookupMessage = 'Enter a Token # first.';
                    return;
                }
                const normTok = (t) => String(t || '').trim().toLowerCase().replace(/\s+/g, '').replace(/^0+/, '') || '';
                const key = normTok(tok);

                // First search loaded Sheet-1 rows
                const localIdx = (this.sheet1 || []).findIndex(r => normTok(r.token_number) === key || normTok(r.document_number) === key);
                if (localIdx >= 0) {
                    this.fillCombineFromSheetRow(localIdx);
                    return;
                }

                this.combineModal.searchingToken = true;
                this.combineModal.lookupMessage = '';
                try {
                    const params = new URLSearchParams({ token_number: tok });
                    if (this.departmentId) params.set('department_id', this.departmentId);
                    if (this.costCenter) params.set('cost_center', this.costCenter);
                    if (this.combineModal.companyName) params.set('company_name', this.combineModal.companyName);
                    const res = await fetch(`{{ route('cheques.lookup-token') }}?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    if (data.ok && data.entry) {
                        this.combineModal.tokenNumber = data.entry.token_number || tok;
                        this.combineModal.documentNumber = data.entry.document_number || '';
                        if (data.entry.cheque_date) this.combineModal.paymentDate = data.entry.cheque_date;
                        if (Number(data.entry.cheque_amount || 0) > 0) {
                            this.combineModal.actualAmount = this.erpRound(data.entry.cheque_amount);
                        }
                        this.combineModal.matchedAgprEntryId = data.entry.agpr_entry_id || null;
                        this.combineModal.matchedRowIndex = null;
                        this.combineModal.lookupMessage = `Found Cheque Entry: Token #${data.entry.token_number}, Amt Rs. ${this.fmt(data.entry.cheque_amount)}.`;
                    } else {
                        this.combineModal.matchedAgprEntryId = null;
                        this.combineModal.matchedRowIndex = null;
                        this.combineModal.lookupMessage = data.message || 'Not found in imported cheque pool — manual entry ready.';
                    }
                } catch (e) {
                    this.combineModal.lookupMessage = 'Could not look up token — enter Payment Date & Amount manually.';
                } finally {
                    this.combineModal.searchingToken = false;
                }
            },

            async confirmCombinedPayment() {
                if (this.combineHasHeadMismatch) {
                    await window.erpPopup.warning(`Different Head of Account detected! Only bills sharing the same Head of Account (${this.combinePrimaryHead.label}) can be combined. Please remove the red-highlighted bill(s) first.`);
                    return;
                }
                const bills = this.combineModal.bills || [];
                const tok = String(this.combineModal.tokenNumber || '').trim();
                const payDate = String(this.combineModal.paymentDate || '').trim();
                const actualAmt = this.erpRound(this.combineModal.actualAmount || 0);

                if (bills.length < 2) {
                    await window.erpPopup.warning('Please select at least 2 bills to combine.');
                    return;
                }
                if (!tok) {
                    await window.erpPopup.warning('Payment / Token No. is required.');
                    return;
                }
                if (!payDate) {
                    await window.erpPopup.warning('Payment Date is required.');
                    return;
                }
                if (actualAmt <= 0) {
                    await window.erpPopup.warning('Please enter a valid Actual Payment Amount greater than 0.');
                    return;
                }

                const combinedIds = bills.map(b => Number(b.id));
                const combinedNums = bills.map(b => b.bill_number).join(', ');
                const totalBillAmt = this.erpRound(bills.reduce((acc, b) => acc + this.erpRound(b.bill_amount), 0));
                const docNo = String(this.combineModal.documentNumber || '').trim() || `DOC-${tok}`;
                const mode = this.normalizeTaxMode(this.combineModal.taxMode);

                // Pick target Sheet-1 row: explicit matchedRowIndex, or matching token row, or empty placeholder row, else new row
                let targetIdx = this.combineModal.matchedRowIndex;
                if (targetIdx === null || targetIdx === undefined || !this.sheet1[targetIdx]) {
                    const normTok = (t) => String(t || '').trim().toLowerCase().replace(/\s+/g, '').replace(/^0+/, '') || '';
                    targetIdx = (this.sheet1 || []).findIndex(r => !r.bill_id && normTok(r.token_number) === normTok(tok));
                    if (targetIdx < 0) {
                        targetIdx = (this.sheet1 || []).findIndex(r =>
                            !r.bill_id
                            && !(r.combined_bill_ids && r.combined_bill_ids.length)
                            && !(r.token_number || '').trim()
                            && !(r.document_number || '').trim()
                            && Number(r.cheque_amount || 0) === 0
                            && Number(r.bill_amount || 0) === 0
                        );
                    }
                }

                let targetRow;
                if (targetIdx >= 0 && this.sheet1[targetIdx]) {
                    targetRow = this.sheet1[targetIdx];
                } else {
                    this.addBothRows();
                    targetIdx = this.sheet1.length - 1;
                    targetRow = this.sheet1[targetIdx];
                }

                targetRow.bill_id = combinedIds[0];
                targetRow.combined_bill_ids = combinedIds;
                targetRow.is_combined_match = true;
                targetRow.matched_bill_number = combinedNums;
                targetRow.agpr_entry_id = this.combineModal.matchedAgprEntryId || targetRow.agpr_entry_id || null;
                targetRow.cost_center = targetRow.cost_center || this.costCenter || (bills[0].cost_center || '');
                targetRow.department_name = targetRow.department_name || this.departmentName || (bills[0].department_name || '');
                targetRow.company_name = this.combineModal.companyName || targetRow.company_name;
                targetRow.token_number = tok;
                targetRow.document_number = docNo;
                targetRow.cheque_date = payDate;
                targetRow.tax_mode = mode;
                targetRow.cheque_amount = actualAmt;
                targetRow.bill_amount = totalBillAmt;
                targetRow.match_status = 'matched';
                targetRow.suggested_bill = null;

                this.recalcFromFormula(targetRow, true, targetIdx);
                this.updateBillStatusBadges();
                this.recalculateLocalClosestSuggestions();
                this.selectedCombineBillIds = [];
                this.combineModal.open = false;
                this.importNotice = `Combined ${bills.length} bills (#${combinedNums}) matched to Payment (Token #${tok}, Rs. ${this.fmt(actualAmt)}).`;
            },

            unmatchBillRow(billId) {
                const targetId = String(billId);
                (this.sheet1 || []).forEach((r, idx) => {
                    const cIds = Array.isArray(r.combined_bill_ids) ? r.combined_bill_ids.map(x => String(x)) : [];
                    if (String(r.bill_id || '') === targetId || cIds.includes(targetId)) {
                        r.bill_id = '';
                        r.combined_bill_ids = [];
                        r.is_combined_match = false;
                        r.matched_bill_number = null;
                        r.match_status = 'unmatched';
                        this.recalcFromFormula(r, true, idx);
                    }
                });
                this.updateBillStatusBadges();
                this.recalculateLocalClosestSuggestions();
            },

            async findAndConfirmClosestMatch(opts = {}) {
                if (this.findingClosestMatch) return;
                const { rowIndex = null, billId = null, matchAll = false } = opts;

                if (!this.pendingBills || this.pendingBills.length === 0) {
                    await window.erpPopup.info('No Pending Bills remain for this Department.');
                    return;
                }
                if (this.unmatchedChequeRowsCount === 0) {
                    await window.erpPopup.warning('All Cheque rows in Sheet-1 are already matched to a Bill.');
                    return;
                }

                this.findingClosestMatch = true;
                try {
                    const res = await fetch(`{{ route('cheques.find-closest-matches') }}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        body: JSON.stringify({
                            department_id: this.departmentId || null,
                            cost_center: this.costCenter || null,
                            department_name: this.departmentName || null,
                            target_row_index: rowIndex,
                            target_bill_id: billId,
                            sheet1_rows: this.sheet1 || [],
                        }),
                    });

                    const data = await res.json();
                    if (!res.ok || !data.ok) {
                        throw new Error(data.message || 'Unable to search closest pending bill on backend.');
                    }
                    const matches = Array.isArray(data.matches) ? data.matches : [];
                    if (matches.length === 0) {
                        await window.erpPopup.warning('Could not find any available unmatched cheque or pending bill to pair.');
                        return;
                    }

                    const details = matches.map(m => {
                        const coWarn = m.same_company ? '' : ' [Verify Company!]';
                        return `Bill #${m.bill_number} (${m.company_name}, Rs. ${this.fmt(m.bill_amount)}) <-> Tok #${m.token_number || '-'} (Chq: Rs. ${this.fmt(m.cheque_amount)}) • ${m.tax_mode_label} • Variance: Rs. ${this.fmt(m.variance)}${coWarn}`;
                    });

                    const msg = matches.length === 1
                        ? `Cheque Rs. ${this.fmt(matches[0].cheque_amount)} did not auto-match Bill #${matches[0].bill_number} (Rs. ${this.fmt(matches[0].bill_amount)}) due to slight tax variance (${matches[0].tax_mode_label}, Est: Rs. ${this.fmt(matches[0].expected_cheque)}). Confirm matching this Pending Bill & applying taxes?`
                        : `Found ${matches.length} Pending Bill(s) with slight tax variance against unmatched Cheque(s). Confirm matching all of them and applying SST/GST taxes?`;

                    const choice = await window.erpPopup.show({
                        variant: 'success',
                        title: matches.length > 1 ? `Match ${matches.length} Pending Bills (Closest)` : `Match Pending Bill #${matches[0].bill_number}`,
                        message: msg,
                        details,
                        showCancel: true,
                        confirmText: matches.length > 1 ? `Match & Apply (${matches.length})` : 'Yes, Match & Apply',
                        cancelText: 'Cancel',
                    });

                    if (!choice.confirmed) return;

                    matches.forEach(m => {
                        const target = this.sheet1[m.row_index];
                        if (!target) return;
                        target.bill_id = m.bill_id;
                        target.matched_bill_number = m.bill_number;
                        target.company_name = m.company_name || target.company_name;
                        target.bill_amount = this.erpRound(m.bill_amount);
                        target.tax_mode = this.normalizeTaxMode(m.tax_mode);
                        target.match_status = 'matched';
                        target.match_source = 'closest_confirmed';
                        target.suggested_bill = null;
                        this.recalcFromFormula(target, true, m.row_index);
                    });

                    this.updateBillStatusBadges();
                    this.recalculateLocalClosestSuggestions();
                    this.importNotice = `Matched ${matches.length} pending bill(s) & applied GST/SST formulas — Remaining Pending Bills: ${this.pendingBills.length}.`;
                } catch (err) {
                    await window.erpPopup.warning(err.message || 'Failed finding closest pending bill match.');
                } finally {
                    this.findingClosestMatch = false;
                }
            },

            recalculateLocalClosestSuggestions() {
                const pendingIds = new Set((this.pendingBills || []).map(b => String(b.id)));
                const pendingList = (this.billsStatus || []).filter(b => pendingIds.has(String(b.id)));
                const unmatchedIdxs = [];
                (this.sheet1 || []).forEach((r, idx) => {
                    r.suggested_bill = null;
                    const hasLinkedBill = Boolean(r.bill_id) || (Array.isArray(r.combined_bill_ids) && r.combined_bill_ids.length > 0);
                    if (!hasLinkedBill && Number(r.cheque_amount || 0) > 0) unmatchedIdxs.push(idx);
                });
                (this.billsStatus || []).forEach(b => { b.suggested_cheque = null; });

                if (pendingList.length === 0 || unmatchedIdxs.length === 0) return;

                const normCo = s => String(s || '').toLowerCase().replace(/\bm\s*\/\s*s\b/gi, '').replace(/[^a-z0-9\s]/g, ' ').replace(/\b(m|s|ms|enterprises|enterprise|traders|trader|services|service|petroleum|and|co|company|pvt|ltd)\b/g, '').replace(/\s+/g, '');
                const candidates = [];
                unmatchedIdxs.forEach(idx => {
                    const row = this.sheet1[idx];
                    const rCo = normCo(row.company_name);
                    pendingList.forEach(bill => {
                        const bCo = normCo(bill.company_name);
                        const sameCo = !rCo || !bCo || rCo === bCo || rCo.includes(bCo) || bCo.includes(rCo);
                        const best = this.pickBestModeForBillAndChequeJs(bill, row.cheque_amount);
                        candidates.push({
                            idx,
                            bill,
                            sameCo: sameCo ? 1 : 0,
                            ratio: best.diff / Math.max(1, best.expected),
                            best,
                        });
                    });
                });
                candidates.sort((a, b) => (b.sameCo - a.sameCo) || (a.ratio - b.ratio) || (a.best.diff - b.best.diff));
                const usedR = new Set(), usedB = new Set();
                candidates.forEach(c => {
                    if (usedR.has(c.idx) || usedB.has(String(c.bill.id))) return;
                    usedR.add(c.idx);
                    usedB.add(String(c.bill.id));
                    this.sheet1[c.idx].suggested_bill = {
                        bill_id: c.bill.id,
                        bill_number: c.bill.bill_number,
                        tax_mode: c.best.mode,
                        variance: c.best.diff,
                    };
                    c.bill.suggested_cheque = {
                        row_index: c.idx,
                        token_number: this.sheet1[c.idx].token_number,
                        cheque_amount: this.sheet1[c.idx].cheque_amount,
                        variance: c.best.diff,
                    };
                });
            },

            updateBillStatusBadges() {
                const usedBillMap = {};
                this.sheet1.forEach(r => {
                    const cIds = Array.isArray(r.combined_bill_ids) && r.combined_bill_ids.length > 0
                        ? r.combined_bill_ids.map(x => String(x))
                        : (r.bill_id ? [String(r.bill_id)] : []);
                    const isCombined = cIds.length > 1;
                    cIds.forEach(bid => {
                        usedBillMap[bid] = { row: r, isCombined };
                    });
                });
                this.billsStatus.forEach(b => {
                    const hit = usedBillMap[String(b.id)];
                    if (hit) {
                        b.reconcile_status = 'matched';
                        b.is_combined_match = hit.isCombined;
                        b.matched_document_number = hit.row.document_number;
                        b.matched_token_number = hit.row.token_number;
                        b.matched_cheque_amount = this.erpRound(hit.row.cheque_amount);
                    } else if (b.cleared_by_cheque) {
                        b.reconcile_status = 'cleared';
                    } else {
                        b.reconcile_status = 'pending';
                        b.is_combined_match = false;
                        b.matched_document_number = null;
                        b.matched_token_number = null;
                        b.matched_cheque_amount = null;
                    }
                });
                // Sort highlighted Pending Bills FIRST at top
                const rank = { pending: 0, matched: 1, cleared: 2 };
                this.billsStatus.sort((a, b) => ((rank[a.reconcile_status] ?? 9) - (rank[b.reconcile_status] ?? 9)) || (Number(b.id) - Number(a.id)));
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

            recalcFromFormula(row, syncSheet2 = true, rowIdx = null) {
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

                // Keep Sheet-2 values synced automatically
                this.recalcOfficeRow(row);
                if (syncSheet2) {
                    this.syncSheet2FromSheet1Row(row, rowIdx);
                }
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
                    this.recalculateLocalClosestSuggestions();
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
                    this.recalculateLocalClosestSuggestions();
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
                else { this.sheet1 = []; this.updateBillStatusBadges(); this.recalculateLocalClosestSuggestions(); }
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
                    entry_date: this.entryDate || '',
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

            async submitForm(mode) {
                const seenTok = {};
                const dupMsgs = [];
                const stopSet = new Set(['m', 's', 'ms', 'enterprises', 'enterprise', 'traders', 'trader', 'services', 'service', 'petroleum', 'petrolium', 'and', 'co', 'company', 'pvt', 'ltd', 'corporation', 'corp', 'inc']);
                const normCo = (name) => {
                    const tokens = String(name || '').toLowerCase().trim().replace(/\bm\s*\/\s*s\b/gi, ' ').replace(/[^a-z0-9\s]/g, ' ').split(/\s+/).filter(Boolean);
                    const filt = tokens.filter(t => !stopSet.has(t));
                    return (filt.length > 0 ? filt : tokens).join('');
                };
                (this.sheet1 || []).forEach((r, idx) => {
                    const rawTok = String(r.token_number || '').trim();
                    const tokKey = rawTok && rawTok !== '-' ? (/^\d+$/.test(rawTok.replace(/\s+/g, '')) ? (rawTok.replace(/\s+/g, '').replace(/^0+/, '') || '0') : rawTok.toLowerCase().replace(/\s+/g, '')) : '';
                    const compKey = normCo(r.company_name || '');
                    if (!tokKey || !compKey) return;
                    if (!seenTok[tokKey]) seenTok[tokKey] = [];
                    const dupPrev = seenTok[tokKey].find(p => p.compKey === compKey || (p.compKey.length >= 4 && compKey.includes(p.compKey)) || (compKey.length >= 4 && p.compKey.includes(compKey)));
                    if (dupPrev) {
                        dupMsgs.push(`Duplicate Token #${rawTok} for vendor "${r.company_name}" (Row #${idx + 1} matches Row #${dupPrev.idx + 1}).`);
                    }
                    seenTok[tokKey].push({ idx, compKey });
                });
                if (dupMsgs.length > 0) {
                    await window.erpPopup.error(dupMsgs.length === 1 ? dupMsgs[0] : 'Duplicate token found on Sheet-1 rows:', {
                        title: 'Duplicate Token Error',
                        details: dupMsgs.length > 1 ? dupMsgs : [],
                        confirmText: 'OK',
                    });
                    return;
                }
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
