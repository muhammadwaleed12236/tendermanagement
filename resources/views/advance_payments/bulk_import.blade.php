<x-app-layout>
    <div class="adv-shell" x-data="{ fileName: '' }">
        <div class="adv-container">
            @include('advance_payments._styles_and_tabs', [
                'breadcrumbs' => ['Advance Payment Management', 'Bulk Import – Advance Register']
            ])

            <div class="adv-layout">
                @include('advance_payments._sidebar')

                <div class="adv-main">
                    <div class="adv-panel">
                        <div class="adv-panel-head">
                            <h2 class="adv-panel-title">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                <span>Bulk Import &ndash; Advance Register</span>
                            </h2>
                            <a href="{{ route('advance-payments.register') }}" class="adv-btn adv-btn-white adv-btn-sm">&larr; Back to Register</a>
                        </div>

                        <form method="POST" action="{{ route('advance-payments.bulk-import.store') }}" enctype="multipart/form-data" class="adv-panel-body" style="display:flex;flex-direction:column;gap:16px;">
                            @csrf

                            {{-- Guided 3-Step Stepper (Figure 5) --}}
                            <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;padding:12px 16px;">
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <span style="width:28px;height:28px;border-radius:999px;background:#0b6ef6;color:#fff;font-weight:800;font-size:0.85rem;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">1</span>
                                    <div><div style="font-weight:800;font-size:0.85rem;">Download Template</div><div style="font-size:0.72rem;color:#475569;">Get the Excel template with the required format.</div></div>
                                </div>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <span style="width:28px;height:28px;border-radius:999px;background:#0b6ef6;color:#fff;font-weight:800;font-size:0.85rem;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">2</span>
                                    <div><div style="font-weight:800;font-size:0.85rem;">Prepare Data</div><div style="font-size:0.72rem;color:#475569;">Fill in your advance records in the template.</div></div>
                                </div>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <span style="width:28px;height:28px;border-radius:999px;background:#0b6ef6;color:#fff;font-weight:800;font-size:0.85rem;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">3</span>
                                    <div><div style="font-weight:800;font-size:0.85rem;">Upload &amp; Import</div><div style="font-size:0.72rem;color:#475569;">Upload the completed file to import the data.</div></div>
                                </div>
                            </div>

                            {{-- Dropzone & Import Instructions Split --}}
                            <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;">
                                <div style="border:2px dashed #93c5fd;border-radius:10px;background:#f8fbff;padding:28px 20px;text-align:center;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;">
                                    <svg width="46" height="46" fill="none" stroke="#0b6ef6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                    <div style="font-size:1rem;font-weight:800;color:#0e2443;">Drag &amp; Drop Excel File Here</div>
                                    <div style="font-size:0.8rem;color:#64748b;">or</div>
                                    <label class="adv-btn adv-btn-blue" style="cursor:pointer;">
                                        <span>Choose File</span>
                                        <input type="file" name="excel_file" accept=".xlsx,.xls,.csv" required style="display:none;" @change="fileName = $event.target.files[0]?.name || ''">
                                    </label>
                                    <div x-show="fileName" style="font-size:0.8rem;font-weight:800;color:#15803d;" x-text="'Selected: ' + fileName"></div>
                                    <div style="font-size:0.75rem;color:#475569;">Supported File: <strong>.xlsx, .xls</strong> &nbsp;|&nbsp; Max Size: <strong>5 MB</strong></div>
                                </div>

                                <div style="border:1px solid #d5e2f2;border-radius:10px;background:#f8fbff;overflow:hidden;">
                                    <div style="background:#e8f1ff;padding:10px 14px;border-bottom:1px solid #cfe0f5;font-weight:800;font-size:0.9rem;color:#092556;display:flex;align-items:center;gap:8px;">
                                        <span style="width:20px;height:20px;border-radius:999px;background:#0b6ef6;color:#fff;font-size:0.75rem;display:inline-flex;align-items:center;justify-content:center;">i</span>
                                        <span>Import Instructions</span>
                                    </div>
                                    <div style="padding:14px 16px;display:flex;flex-direction:column;gap:9px;font-size:0.8rem;color:#1e293b;">
                                        <div>&#10004; Download the sample template and use the same format.</div>
                                        <div>&#10004; Mandatory columns: <strong>Date, Contact Person, Cost Centre, Department Name, Description, Debit Amount, Credit Amount</strong>.</div>
                                        <div>&#10004; Date format: <strong>DD-MMM-YYYY</strong> (e.g. 05-Dec-2026).</div>
                                        <div>&#10004; Amount should be numeric only (e.g. 12121.00).</div>
                                        <div>&#10004; Do not change the column names or order in the template.</div>
                                    </div>
                                </div>
                            </div>

                            <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;padding-top:10px;border-top:1px solid #e2e8f0;">
                                <a href="{{ route('advance-payments.bulk-import.template') }}" class="adv-btn" style="background:#ecfdf5;border-color:#86efac;color:#065f46;">
                                    Download Sample Template
                                </a>
                                <div style="display:flex;gap:10px;">
                                    <button type="submit" class="adv-btn adv-btn-green">Import</button>
                                    <a href="{{ route('advance-payments.register') }}" class="adv-btn adv-btn-white">&times; Cancel</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
