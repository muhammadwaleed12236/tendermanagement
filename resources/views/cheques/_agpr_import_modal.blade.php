{{-- AGPR Bulk Import Modal (Matches Department Budget Allocation Bulk Paste UX + Strict 9 AGPR Columns) --}}
<div x-data="agprBulkImporter({ autoOpen: {{ request()->boolean('open_agpr') ? 'true' : 'false' }} })"
     x-on:open-agpr-import-modal.window="openModal()"
     x-cloak>
    <template x-if="isOpen">
        <div style="position:fixed;inset:0;z-index:9999;background:rgba(15,23,42,0.58);backdrop-filter:blur(3px);display:flex;align-items:center;justify-content:center;padding:16px;">
            <div @click.outside="closeModal()" style="width:100%;max-width:1180px;max-height:92vh;background:#ffffff;border:2px solid #1565C0;border-radius:16px;box-shadow:0 24px 60px rgba(11,40,99,0.32);display:flex;flex-direction:column;overflow:hidden;">
                <!-- Modal Header Bar -->
                <div style="background:linear-gradient(90deg,#062A6A 0%,#0866D9 100%);color:#ffffff;padding:13px 18px;display:flex;align-items:center;justify-content:space-between;gap:12px;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <span style="width:34px;height:34px;border-radius:10px;background:rgba(255,255,255,0.18);border:1px solid rgba(255,255,255,0.35);display:inline-flex;align-items:center;justify-content:center;font-size:15px;">
                            <i class="fa-solid fa-file-import"></i>
                        </span>
                        <div>
                            <div style="font-size:15px;font-weight:800;line-height:1.2;">Bulk Import AGPR Cheques (Data From AGPR)</div>
                            <div style="font-size:11.5px;color:#dbeafe;margin-top:2px;">Paste Excel rows or upload spreadsheet &mdash; auto-extracts 9 AGPR columns &amp; separates cheques by Department</div>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <a href="{{ route('cheques.agpr.template') }}" class="chq-btn chq-btn-light" style="padding:6px 12px;font-size:11.5px;">
                            <i class="fa-solid fa-download text-emerald-700"></i> Sample AGPR Excel
                        </a>
                        <button type="button" @click="closeModal()" style="width:32px;height:32px;border-radius:9px;background:rgba(255,255,255,0.18);border:1px solid rgba(255,255,255,0.4);color:#ffffff;font-size:18px;font-weight:800;cursor:pointer;line-height:1;">&times;</button>
                    </div>
                </div>

                <!-- Modal Body -->
                <div style="padding:16px 18px;overflow-y:auto;display:flex;flex-direction:column;gap:14px;background:#F8FAFC;">
                    <!-- Feedback Alerts -->
                    <template x-if="errorMsg">
                        <div style="padding:10px 14px;border-radius:9px;background:#FFF1F2;border:1.5px solid #FDA4AF;color:#9F1239;font-size:12.5px;font-weight:700;display:flex;align-items:center;justify-content:space-between;">
                            <span x-text="errorMsg"></span>
                            <button type="button" @click="errorMsg=''" style="background:none;border:none;font-size:16px;font-weight:900;cursor:pointer;color:#9F1239;">&times;</button>
                        </div>
                    </template>
                    <template x-if="noticeMsg">
                        <div style="padding:10px 14px;border-radius:9px;background:#ECFDF5;border:1.5px solid #6EE7B7;color:#065F46;font-size:12.5px;font-weight:700;display:flex;align-items:center;justify-content:space-between;">
                            <span x-text="noticeMsg"></span>
                            <button type="button" @click="noticeMsg=''" style="background:none;border:none;font-size:16px;font-weight:900;cursor:pointer;color:#065F46;">&times;</button>
                        </div>
                    </template>

                    <!-- Input Grid: Paste from Excel (Left) + Upload / Format Spec (Right) -->
                    <div style="display:grid;grid-template-columns:minmax(0,1.7fr) minmax(0,1fr);gap:14px;">
                        <div style="background:#FFFFFF;border:1.5px solid #BFDBFE;border-radius:12px;padding:12px;">
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                                <label style="font-size:12.5px;font-weight:800;color:#0B2863;">
                                    <i class="fa-solid fa-paste text-blue-600 mr-1"></i> Paste AGPR Rows Directly From Excel (Ctrl+V)
                                </label>
                                <div style="display:flex;gap:6px;">
                                    <button type="button" @click="parseRawText()" :disabled="parsing" class="chq-btn chq-btn-blue" style="padding:4px 10px;font-size:11px;">
                                        <i class="fa-solid fa-wand-magic-sparkles"></i> <span x-text="parsing ? 'Parsing...' : 'Parse Pasted Data'"></span>
                                    </button>
                                    <button type="button" @click="clearInput()" class="chq-btn chq-btn-gray" style="padding:4px 10px;font-size:11px;">Clear</button>
                                </div>
                            </div>
                            <textarea x-model="rawText"
                                      @paste="setTimeout(() => parseRawText(), 60)"
                                      rows="6"
                                      placeholder="Copy rows from Excel sheet 'Data from AGPR' and paste here (Ctrl+V)...&#10;Columns: Company Name | Token Number | Document #. | Cheque Date | Cheque Amount | Bill Amount | Cost Ctr | Department Name | STATUS"
                                      style="width:100%;border:1.5px solid #93C5FD;border-radius:9px;padding:10px;font-size:12px;font-family:monospace;line-height:1.45;background:#F8FBFF;color:#0F172A;resize:vertical;"></textarea>
                        </div>

                        <div style="background:#FFFFFF;border:1.5px solid #BFDBFE;border-radius:12px;padding:12px;display:flex;flex-direction:column;justify-content:space-between;gap:10px;">
                            <div>
                                <div style="font-size:12.5px;font-weight:800;color:#0B2863;margin-bottom:6px;">
                                    <i class="fa-solid fa-file-excel text-emerald-600 mr-1"></i> Or Upload AGPR Excel / CSV File
                                </div>
                                <label style="display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;padding:12px;border:2px dashed #60A5FA;border-radius:10px;background:#EFF6FF;cursor:pointer;text-align:center;">
                                    <i class="fa-solid fa-cloud-arrow-up text-blue-700" style="font-size:20px;"></i>
                                    <span style="font-size:12px;font-weight:800;color:#0B2863;" x-text="uploadedFileName ? uploadedFileName : 'Click to Upload .xlsx / .xls / .csv'"></span>
                                    <input type="file" accept=".xlsx,.xls,.csv" style="display:none;" @change="uploadAgprFile($event)">
                                </label>
                            </div>

                            <div style="background:#F8FBFF;border:1px solid #DBEAFE;border-radius:9px;padding:9px 10px;font-size:11px;color:#334155;">
                                <div style="font-weight:800;color:#0052B4;margin-bottom:4px;">Required Data from AGPR Fields (9):</div>
                                <div style="line-height:1.5;font-weight:600;">
                                    Company Name &bull; Token Number &bull; Document #. &bull; Cheque Date &bull; Cheque Amount &bull; Bill Amount (optional) &bull; Cost Ctr &bull; Department Name &bull; STATUS (Purchase / Repair)
                                </div>
                            </div>

                            <div style="display:flex;flex-direction:column;gap:5px;font-size:11.5px;font-weight:700;color:#0F172A;">
                                <label style="display:inline-flex;align-items:center;gap:7px;cursor:pointer;">
                                    <input type="checkbox" x-model="autoCreateDepts" style="width:15px;height:15px;accent-color:#0866D9;">
                                    <span>Auto-create missing Departments by Cost Ctr</span>
                                </label>
                                <label style="display:inline-flex;align-items:center;gap:7px;cursor:pointer;">
                                    <input type="checkbox" x-model="skipDuplicates" style="width:15px;height:15px;accent-color:#0866D9;">
                                    <span>Skip duplicate Document # + Token + Date</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Auto-Separated Department Groups Preview -->
                    <template x-if="deptGroups.length > 0">
                        <div style="background:#FFFFFF;border:1.5px solid #93C5FD;border-radius:12px;padding:10px 12px;">
                            <div style="font-size:12px;font-weight:800;color:#0B2863;margin-bottom:8px;">
                                <i class="fa-solid fa-sitemap text-blue-700 mr-1"></i>
                                Auto-Separated Departments (<span x-text="deptGroups.length"></span> Departments, <span x-text="validRows.length"></span> Valid Cheques)
                            </div>
                            <div style="display:flex;flex-wrap:wrap;gap:8px;">
                                <template x-for="g in deptGroups" :key="g.cost_center + g.department_name">
                                    <div style="padding:6px 11px;border-radius:9px;background:#EFF6FF;border:1px solid #93C5FD;font-size:11.5px;font-weight:800;color:#0B2863;display:inline-flex;align-items:center;gap:7px;">
                                        <span style="padding:2px 6px;border-radius:6px;background:#0866D9;color:#ffffff;font-size:10.5px;" x-text="g.cost_center || 'N/A'"></span>
                                        <span x-text="g.department_name"></span>
                                        <span style="padding:1px 7px;border-radius:9999px;background:#DCFCE7;color:#15803D;font-size:10.5px;" x-text="g.count + ' Chq'"></span>
                                        <span style="color:#475569;font-size:11px;" x-text="'Rs. ' + fmt(g.total_cheque_amount)"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>

                    <!-- Parsed Rows Preview Table -->
                    <div style="background:#FFFFFF;border:1.5px solid #93C5FD;border-radius:12px;overflow:hidden;">
                        <div style="background:#F1F5F9;border-bottom:1.5px solid #CBD5E1;padding:8px 12px;display:flex;align-items:center;justify-content:space-between;">
                            <span style="font-size:12.5px;font-weight:800;color:#0B2863;">
                                Parsed AGPR Preview Table (<span x-text="rows.length"></span> Rows)
                            </span>
                            <span style="font-size:11.5px;font-weight:700;color:#475569;" x-show="rows.length > 0">
                                Total Cheque Amount: <strong style="color:#0866D9;">Rs. <span x-text="fmt(totalChequeAmt)"></span></strong>
                            </span>
                        </div>
                        <div class="tr-table-wrap" style="max-height:260px;overflow:auto;">
                            <table class="chq-table-navy" style="font-size:11.5px;">
                                <thead>
                                    <tr>
                                        <th style="width:52px;white-space:nowrap;">Sr. No.</th>
                                        <th>Cost Ctr</th>
                                        <th>Department Name</th>
                                        <th>Company Name</th>
                                        <th>Token #</th>
                                        <th>Document #.</th>
                                        <th>Cheque Date</th>
                                        <th>Cheque Amount</th>
                                        <th>Bill Amount</th>
                                        <th>STATUS</th>
                                        <th>Match State</th>
                                        <th style="width:56px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(r, idx) in rows" :key="idx">
                                        <tr :style="r.error ? 'background:#FFF1F2;' : (r.is_duplicate ? 'background:#FFFBEB;' : '')">
                                            <td style="font-weight:800;" x-text="String(idx + 1).padStart(2, '0')"></td>
                                            <td><input type="text" x-model="r.cost_center" class="chq-grid-input" style="min-width:74px;font-weight:800;text-transform:uppercase;"></td>
                                            <td><input type="text" x-model="r.department_name" class="chq-grid-input" style="min-width:155px;"></td>
                                            <td><input type="text" x-model="r.company_name" class="chq-grid-input" style="min-width:140px;font-weight:700;"></td>
                                            <td><input type="text" x-model="r.token_number" class="chq-grid-input" style="min-width:70px;font-family:monospace;"></td>
                                            <td><input type="text" x-model="r.document_number" class="chq-grid-input" style="min-width:95px;font-family:monospace;font-weight:800;"></td>
                                            <td><input type="date" x-model="r.cheque_date" class="chq-grid-input" style="min-width:112px;"></td>
                                            <td><input type="number" step="1" x-model.number="r.cheque_amount" class="chq-grid-input" style="min-width:88px;text-align:right;font-weight:800;"></td>
                                            <td>
                                                <input type="number" step="1" x-model.number="r.bill_amount" placeholder="Pending Match" class="chq-grid-input" style="min-width:88px;text-align:right;">
                                            </td>
                                            <td><input type="text" x-model="r.agpr_status" placeholder="-" class="chq-grid-input" style="min-width:74px;"></td>
                                            <td>
                                                <template x-if="r.error">
                                                    <span style="padding:2px 7px;border-radius:9999px;background:#FEE2E2;color:#B91C1C;font-size:10.5px;font-weight:800;" x-text="r.error"></span>
                                                </template>
                                                <template x-if="!r.error && r.is_duplicate">
                                                    <span style="padding:2px 7px;border-radius:9999px;background:#FEF3C7;color:#92400E;font-size:10.5px;font-weight:800;">Duplicate</span>
                                                </template>
                                                <template x-if="!r.error && !r.is_duplicate">
                                                    <span style="padding:2px 7px;border-radius:9999px;background:#DCFCE7;color:#15803D;font-size:10.5px;font-weight:800;" x-text="r.department_matched ? 'Dept Linked' : 'New Group'"></span>
                                                </template>
                                            </td>
                                            <td>
                                                <button type="button" @click="removeRow(idx)" class="tr-act-btn tr-act-delete" title="Remove">
                                                    <i class="fa-solid fa-xmark text-[11px]"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                    <template x-if="rows.length === 0">
                                        <tr>
                                            <td colspan="12" style="padding:24px;color:#64748b;font-weight:600;">
                                                Paste rows copied from AGPR Excel above or upload a spreadsheet to preview &amp; group cheques by Department.
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div style="background:#EFF6FF;border-top:1.5px solid #BFDBFE;padding:12px 18px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;">
                    <div style="font-size:12px;font-weight:700;color:#0B2863;">
                        Valid Ready to Import: <span style="color:#15803D;font-weight:900;" x-text="validRows.length"></span> Cheques across <span x-text="deptGroups.length"></span> Department(s)
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <button type="button" @click="closeModal()" class="chq-btn chq-btn-light" style="padding:8px 16px;">Cancel</button>
                        <button type="button" @click="submitImport()" :disabled="saving || validRows.length === 0" class="chq-btn chq-btn-green" style="padding:8px 20px;">
                            <i class="fa-solid fa-check-double"></i>
                            <span x-text="saving ? 'Importing & Grouping...' : 'Import & Separate by Department'"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>

<script>
    function agprBulkImporter(opts = {}) {
        return {
            isOpen: !!opts.autoOpen,
            rawText: '',
            uploadedFileName: '',
            rows: [],
            deptGroups: [],
            parsing: false,
            saving: false,
            errorMsg: '',
            noticeMsg: '',
            autoCreateDepts: false,
            skipDuplicates: true,

            openModal() {
                this.isOpen = true;
                this.errorMsg = '';
            },
            closeModal() {
                this.isOpen = false;
            },
            clearInput() {
                this.rawText = '';
                this.uploadedFileName = '';
                this.rows = [];
                this.deptGroups = [];
                this.errorMsg = '';
                this.noticeMsg = '';
            },
            get validRows() {
                return this.rows.filter(r => !r.error);
            },
            get totalChequeAmt() {
                return this.validRows.reduce((s, r) => s + (Number(r.cheque_amount) || 0), 0);
            },
            fmt(n) {
                const v = Number(n || 0);
                const r = v < 0 ? -Math.round(Math.abs(v)) : Math.round(v);
                return r.toLocaleString('en-PK', { maximumFractionDigits: 0 });
            },
            removeRow(idx) {
                this.rows.splice(idx, 1);
                this.rebuildGroups();
            },
            rebuildGroups() {
                const map = {};
                this.validRows.forEach(r => {
                    const key = (r.cost_center || '').toUpperCase() + '||' + (r.resolved_department_name || r.department_name || '');
                    if (!map[key]) {
                        map[key] = {
                            cost_center: r.cost_center || 'N/A',
                            department_name: r.resolved_department_name || r.department_name || 'Unassigned',
                            count: 0,
                            total_cheque_amount: 0,
                        };
                    }
                    map[key].count++;
                    map[key].total_cheque_amount += Number(r.cheque_amount) || 0;
                });
                this.deptGroups = Object.values(map);
            },
            async parseRawText() {
                if (!this.rawText.trim()) return;
                this.parsing = true;
                this.errorMsg = '';
                this.noticeMsg = '';
                try {
                    const res = await fetch(`{{ route('cheques.agpr.parse') }}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ raw_text: this.rawText }),
                    });
                    const data = await res.json();
                    if (!res.ok || !data.ok) {
                        throw new Error(data.message || 'Unable to parse pasted AGPR data.');
                    }
                    this.rows = data.rows || [];
                    this.deptGroups = data.department_groups || [];
                } catch (e) {
                    this.errorMsg = e.message || 'Parse error.';
                } finally {
                    this.parsing = false;
                }
            },
            async uploadAgprFile(event) {
                const file = event.target.files[0];
                if (!file) return;
                this.parsing = true;
                this.uploadedFileName = file.name;
                this.errorMsg = '';
                this.noticeMsg = '';
                try {
                    const fd = new FormData();
                    fd.append('excel_file', file);
                    fd.append('_token', '{{ csrf_token() }}');
                    const res = await fetch(`{{ route('cheques.agpr.parse') }}`, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json' },
                        body: fd,
                    });
                    const data = await res.json();
                    if (!res.ok || !data.ok) {
                        throw new Error(data.message || 'Unable to read uploaded file.');
                    }
                    this.rows = data.rows || [];
                    this.deptGroups = data.department_groups || [];
                } catch (e) {
                    this.errorMsg = e.message || 'Upload parse failed.';
                } finally {
                    this.parsing = false;
                    event.target.value = '';
                }
            },
            async submitImport() {
                if (this.validRows.length === 0) return;
                this.saving = true;
                this.errorMsg = '';
                try {
                    const res = await fetch(`{{ route('cheques.agpr.store') }}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            rows_json: JSON.stringify(this.validRows),
                            auto_create_departments: this.autoCreateDepts,
                            skip_duplicates: this.skipDuplicates,
                        }),
                    });
                    const data = await res.json();
                    if (!res.ok || !data.ok) {
                        throw new Error(data.message || 'Failed to save AGPR cheques.');
                    }
                    this.noticeMsg = data.message;
                    window.location.href = `{{ route('cheques.list') }}`;
                } catch (e) {
                    this.errorMsg = e.message || 'Save error.';
                } finally {
                    this.saving = false;
                }
            },
        };
    }
</script>
