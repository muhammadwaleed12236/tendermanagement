<script>
    function chequeBatchEditor(config) {
        return {
            isEdit: !!config.isEdit,
            activeSheetView: 'combined',
            activeSheet: 'department_copy',
            departmentId: config.departmentId ? String(config.departmentId) : '',
            costCenter: config.costCenter || '',
            departmentName: config.departmentName || '',
            entryDate: config.entryDate || new Date().toISOString().slice(0, 10),
            remarks: config.remarks || '',
            sheet1: Array.isArray(config.sheet1) ? config.sheet1 : [],
            sheet2: Array.isArray(config.sheet2) ? config.sheet2 : [],
            advanceSummary: config.advanceData || { total_debit: 0, total_credit: 0, net_advance: 0, by_department: [], rows: [] },
            importingSheet1: false,
            importingSheet2: false,
            importNotice: '',
            importError: '',
            departmentsMap: config.departmentsMap || {},
            costCenterToDeptId: config.costCenterToDeptId || {},
            defaultCompany: config.defaultCompany || 'Al-Madina Enterprises',

            init() {
                if (!this.isEdit && this.sheet1.length === 0) {
                    this.addRow('department_copy');
                }
                if (!this.isEdit && this.sheet2.length === 0) {
                    this.addRow('office_record');
                }
            },

            onDepartmentChange() {
                const info = this.departmentsMap[this.departmentId];
                if (info) {
                    this.costCenter = (info.cost_center || this.costCenter || '').toUpperCase();
                    this.departmentName = info.name || this.departmentName;
                }
                this.refreshAdvanceSummary();
            },

            onCostCenterChange() {
                const rawKey = String(this.costCenter || '').trim().toUpperCase();
                const mappedId = this.costCenterToDeptId[rawKey];
                if (mappedId && String(mappedId) !== String(this.departmentId)) {
                    this.departmentId = String(mappedId);
                    const info = this.departmentsMap[this.departmentId];
                    if (info) {
                        this.departmentName = info.name || this.departmentName;
                        if (info.cost_center) {
                            this.costCenter = info.cost_center;
                        }
                    }
                }
                this.refreshAdvanceSummary();
            },

            async refreshAdvanceSummary() {
                try {
                    const params = new URLSearchParams();
                    if (this.departmentId) params.set('department_id', this.departmentId);
                    if (this.costCenter) params.set('cost_center', this.costCenter);
                    const res = await fetch(`{{ route('cheques.advance-summary') }}?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (res.ok) {
                        this.advanceSummary = await res.json();
                    }
                } catch (e) {
                    console.warn('Advance summary fetch failed', e);
                }
            },

            get currentRows() {
                return this.activeSheet === 'office_record' ? this.sheet2 : this.sheet1;
            },

            newEmptyRow() {
                return {
                    company_name: this.defaultCompany,
                    token_number: '',
                    document_number: '',
                    cheque_date: this.entryDate || new Date().toISOString().slice(0, 10),
                    cheque_amount: 0,
                    bill_amount: 0,
                    gst_amount: 0,
                    itax_5_5_amount: 0,
                    itax_15_amount: 0,
                    sst_amount: 0,
                    xyz_commission: 0,
                    total_deduction: 0,
                    amount_to_paid_department: 0,
                };
            },

            addRow(target = null) {
                const s = target || this.activeSheet;
                if (s === 'office_record') {
                    this.sheet2.push(this.newEmptyRow());
                } else {
                    this.sheet1.push(this.newEmptyRow());
                }
            },

            focusRowInput(index, sheetName = null) {
                const s = sheetName || this.activeSheet;
                const el = document.getElementById(`chq-row-company-${s}-${index}`);
                if (el) {
                    el.focus();
                    el.select();
                }
            },

            removeRow(index, sheetName = null) {
                const s = sheetName || this.activeSheet;
                if (s === 'office_record') {
                    this.sheet2.splice(index, 1);
                } else {
                    this.sheet1.splice(index, 1);
                }
            },

            clearActiveSheet(sheetName = null) {
                const s = sheetName || (this.activeSheetView === 'office_record' ? 'office_record' : 'department_copy');
                if (this.activeSheetView === 'combined' && !sheetName) {
                    if (!confirm('Clear all rows in BOTH Department Copy (Sheet-1) and Office Record (Sheet-2)?')) {
                        return;
                    }
                    this.sheet1 = [];
                    this.sheet2 = [];
                    return;
                }
                if (!confirm('Clear all rows in ' + (s === 'office_record' ? 'Office Record (Sheet-2)' : 'Department Copy (Sheet-1)') + '?')) {
                    return;
                }
                if (s === 'office_record') {
                    this.sheet2 = [];
                } else {
                    this.sheet1 = [];
                }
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

            recalcRow(row) {
                const bill = parseFloat(row.bill_amount) || 0;
                const gst = parseFloat(row.gst_amount) || 0;
                const i55 = parseFloat(row.itax_5_5_amount) || 0;
                const i15 = parseFloat(row.itax_15_amount) || 0;
                const sst = parseFloat(row.sst_amount) || 0;
                const comm = parseFloat(row.xyz_commission) || 0;
                const ded = Math.round((gst + i55 + i15 + sst + comm) * 100) / 100;
                row.total_deduction = ded;
                row.amount_to_paid_department = Math.max(0, Math.round((bill - ded) * 100) / 100);
            },

            sumRows(rows, field) {
                return rows.reduce((acc, r) => acc + (parseFloat(r[field]) || 0), 0);
            },

            get activeTotals() {
                const rows = this.currentRows;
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

            get deptSummary() {
                const rows = this.sheet1;
                const count = rows.length;
                const bill = this.sumRows(rows, 'bill_amount');
                const ded = this.sumRows(rows, 'total_deduction');
                const online = count * 100;
                const netPayable = this.sumRows(rows, 'amount_to_paid_department');
                const adv = parseFloat(this.advanceSummary?.net_advance) || 0;
                const balance = netPayable - adv;
                return { count, bill, ded, online, netPayable, adv, balance };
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
                        shouldAppend = !confirm(`Click OK to REPLACE existing ${targetSheet === 'office_record' ? 'Office Record (Sheet-2)' : 'Department Copy (Sheet-1)'} rows with ${importedRows.length} imported rows, or Cancel to APPEND them.`);
                    }

                    if (targetSheet === 'office_record') {
                        this.sheet2 = shouldAppend ? [...this.sheet2, ...importedRows] : importedRows;
                    } else {
                        this.sheet1 = shouldAppend ? [...this.sheet1, ...importedRows] : importedRows;
                    }

                    this.activeSheet = targetSheet;
                    if (this.activeSheetView !== 'combined') {
                        this.activeSheetView = targetSheet;
                    }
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
                return Number(n || 0).toLocaleString('en-PK', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            },

            submitForm(mode) {
                this.$refs.actionModeInput.value = mode;
                this.$refs.sheet1Input.value = JSON.stringify(this.sheet1);
                this.$refs.sheet2Input.value = JSON.stringify(this.sheet2);
                this.$refs.batchForm.submit();
            }
        };
    }
</script>
