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
                        <label class="chq-btn chq-btn-light" style="padding:6px 12px;font-size:11.5px;margin:0;cursor:pointer;">
                            <i class="fa-solid fa-file-excel text-emerald-700"></i>
                            <span x-text="uploadedFileName ? uploadedFileName : 'Import Excel File (.xlsx/.xls)'"></span>
                            <input type="file" accept=".xlsx,.xls" style="display:none;" @change="uploadAgprFile($event)">
                        </label>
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

                    <!-- Full-Width Paste from Excel Card -->
                    <div style="background:#FFFFFF;border:1.5px solid #BFDBFE;border-radius:12px;padding:12px;width:100%;">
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
                                  style="width:100%;border:1.5px solid #93C5FD;border-radius:9px;padding:10px;font-size:12px;font-family:'Inter',system-ui,sans-serif;line-height:1.45;background:#F8FBFF;color:#0F172A;resize:vertical;"></textarea>
                        <div style="display:flex;flex-wrap:wrap;align-items:center;gap:18px;margin-top:8px;padding-top:8px;border-top:1px solid #E2E8F0;font-size:11.5px;font-weight:700;color:#0F172A;">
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
                                            <td><input type="text" x-model="r.company_name" @input="recheckDuplicateTokens()" class="chq-grid-input" style="min-width:140px;font-weight:700;"></td>
                                            <td><input type="text" x-model="r.token_number" @input="recheckDuplicateTokens()" class="chq-grid-input" style="min-width:70px;font-weight:700;"></td>
                                            <td><input type="text" x-model="r.document_number" class="chq-grid-input" style="min-width:95px;font-weight:800;"></td>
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
                        <button type="button" @click="submitImport()" :disabled="saving || rows.length === 0" class="chq-btn chq-btn-green" style="padding:8px 20px;">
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
                this.recheckDuplicateTokens();
            },
            normCompanyKey(name) {
                const s = String(name || '').toLowerCase().trim()
                    .replace(/\bm\s*\/\s*s\b/gi, ' ')
                    .replace(/[^a-z0-9\s]/g, ' ');
                const stop = new Set(['m', 's', 'ms', 'enterprises', 'enterprise', 'traders', 'trader', 'services', 'service', 'petroleum', 'petrolium', 'and', 'co', 'company', 'pvt', 'ltd', 'corporation', 'corp', 'inc']);
                const tokens = s.split(/\s+/).filter(Boolean);
                const filtered = tokens.filter(t => !stop.has(t));
                return (filtered.length > 0 ? filtered : tokens).join('');
            },
            normTokenKey(token) {
                const t = String(token || '').trim();
                if (!t || t === '-') return '';
                const compact = t.toLowerCase().replace(/\s+/g, '');
                if (/^\d+$/.test(compact)) {
                    return compact.replace(/^0+/, '') || '0';
                }
                return compact;
            },
            recheckDuplicateTokens() {
                const seen = {};
                this.rows.forEach((r, idx) => {
                    const tk = this.normTokenKey(r.token_number);
                    const ck = this.normCompanyKey(r.company_name);
                    if (r.error && String(r.error).startsWith('Duplicate Token #') && r.source_db_duplicate_token !== true) {
                        r.error = null;
                        r.is_duplicate_token = false;
                        r.duplicate_reason = null;
                        r.is_duplicate = !!r.source_db_duplicate_doc;
                    }
                    if (!tk || !ck) return;
                    if (!seen[tk]) seen[tk] = [];
                    const prevMatch = seen[tk].find(p => p.ck === ck || (p.ck.length >= 4 && ck.includes(p.ck)) || (ck.length >= 4 && p.ck.includes(ck)));
                    if (prevMatch) {
                        r.is_duplicate = true;
                        r.is_duplicate_token = true;
                        r.duplicate_reason = `Duplicate Token #${r.token_number} for vendor "${r.company_name}" (same as Row #${prevMatch.idx + 1}).`;
                        r.error = `Duplicate Token #${r.token_number}`;
                    }
                    seen[tk].push({ idx, ck });
                });
                this.rebuildGroups();
            },
            annotateInitialRowFlags(rawRows) {
                return (rawRows || []).map(r => {
                    const isDbTokDup = r.duplicate_source === 'agpr_entries' || r.duplicate_source === 'cheques';
                    return Object.assign({}, r, {
                        source_db_duplicate_token: isDbTokDup,
                        source_db_duplicate_doc: !!r.is_duplicate && !r.is_duplicate_token,
                    });
                });
            },
            async notifyDuplicateTokens(dupItems, fallbackMsg = '') {
                const details = (dupItems || []).map(d => d.message || d.duplicate_reason || `Duplicate Token #${d.token_number || ''} (${d.company_name || ''})`).filter(Boolean);
                if (details.length === 0 && !fallbackMsg) return;
                const leadMsg = details.length === 1
                    ? details[0]
                    : (fallbackMsg || `Duplicate token found on ${details.length} row(s). Same vendor cannot have a duplicate Token #:`);
                this.errorMsg = leadMsg;
                await window.erpPopup.error(leadMsg, {
                    title: 'Duplicate Token Error',
                    details: details.length > 1 ? details : [],
                    confirmText: 'OK',
                });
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
                    this.rows = this.annotateInitialRowFlags(data.rows || []);
                    this.rebuildGroups();
                    if (Array.isArray(data.duplicate_tokens) && data.duplicate_tokens.length > 0) {
                        await this.notifyDuplicateTokens(data.duplicate_tokens);
                    }
                } catch (e) {
                    this.errorMsg = e.message || 'Parse error.';
                    await window.erpPopup.error(this.errorMsg, { title: 'Parse Error', confirmText: 'OK' });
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
                    this.rows = this.annotateInitialRowFlags(data.rows || []);
                    this.rebuildGroups();
                    if (Array.isArray(data.duplicate_tokens) && data.duplicate_tokens.length > 0) {
                        await this.notifyDuplicateTokens(data.duplicate_tokens);
                    }
                } catch (e) {
                    this.errorMsg = e.message || 'Upload parse failed.';
                    await window.erpPopup.error(this.errorMsg, { title: 'Upload Error', confirmText: 'OK' });
                } finally {
                    this.parsing = false;
                    event.target.value = '';
                }
            },
            async submitImport() {
                this.recheckDuplicateTokens();
                const dupRows = this.rows.filter(r => r.is_duplicate_token);
                if (dupRows.length > 0) {
                    await this.notifyDuplicateTokens(dupRows, `Duplicate token found on ${dupRows.length} row(s). Remove duplicate token rows before importing.`);
                    return;
                }
                if (this.validRows.length === 0) {
                    await window.erpPopup.error('No valid cheque rows to import. Please fix or remove rows marked with errors.', { title: 'Cannot Import', confirmText: 'OK' });
                    return;
                }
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
                        if (data.duplicate_token) {
                            await this.notifyDuplicateTokens(data.duplicates || [], data.message);
                            return;
                        }
                        throw new Error(data.message || 'Failed to save AGPR cheques.');
                    }
                    this.noticeMsg = data.message;
                    await window.erpPopup.success(data.message || 'AGPR cheques imported successfully.');
                    window.location.href = `{{ route('cheques.list') }}`;
                } catch (e) {
                    this.errorMsg = e.message || 'Save error.';
                    await window.erpPopup.error(this.errorMsg, { title: 'Import Error', confirmText: 'OK' });
                } finally {
                    this.saving = false;
                }
            },
        };
    }
</script>
