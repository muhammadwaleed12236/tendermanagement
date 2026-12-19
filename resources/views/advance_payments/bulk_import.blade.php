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
                            <div class="adv-tab-group">
                                <h2 class="adv-panel-title">
                                    <span class="adv-tab-ico"><i class="fa-solid fa-file-arrow-up"></i></span>
                                    <span>Bulk Import &ndash; Advance Register</span>
                                </h2>
                                <svg class="adv-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                            <div class="adv-panel-actions">
                                <a href="{{ route('advance-payments.register') }}" class="adv-btn adv-btn-white adv-btn-sm">
                                    <i class="fa-solid fa-arrow-left"></i><span>Back to Register</span>
                                </a>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('advance-payments.bulk-import.store') }}" enctype="multipart/form-data" class="adv-panel-body" style="display:flex;flex-direction:column;gap:16px;">
                            @csrf

                            {{-- Guided 3-Step Stepper --}}
                            <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;background:#EFF6FF;border:1.5px solid #BFDBFE;border-radius:12px;padding:12px 16px;">
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <span style="width:32px;height:32px;border-radius:999px;background:#0052B4;color:#fff;font-weight:800;font-size:14px;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">1</span>
                                    <div><div style="font-weight:800;font-size:13.5px;">Download Template</div><div style="font-size:11.5px;color:#475569;">Get the Excel template with the required format.</div></div>
                                </div>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <span style="width:32px;height:32px;border-radius:999px;background:#0052B4;color:#fff;font-weight:800;font-size:14px;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">2</span>
                                    <div><div style="font-weight:800;font-size:13.5px;">Prepare Data</div><div style="font-size:11.5px;color:#475569;">Fill in your advance records in the template.</div></div>
                                </div>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <span style="width:32px;height:32px;border-radius:999px;background:#0052B4;color:#fff;font-weight:800;font-size:14px;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">3</span>
                                    <div><div style="font-weight:800;font-size:13.5px;">Upload &amp; Import</div><div style="font-size:11.5px;color:#475569;">Upload the completed file to import the data.</div></div>
                                </div>
                            </div>

                            {{-- Dropzone & Import Instructions Split --}}
                            <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;">
                                <div style="border:2px dashed #60A5FA;border-radius:12px;background:#F8FBFF;padding:28px 20px;text-align:center;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;">
                                    <i class="fa-solid fa-cloud-arrow-up" style="font-size:48px;color:#0052B4;"></i>
                                    <div style="font-size:16px;font-weight:800;color:#0B2863;">Drag &amp; Drop Excel File Here</div>
                                    <div style="font-size:13px;color:#64748B;">or</div>
                                    <label class="adv-btn adv-btn-blue" style="cursor:pointer;">
                                        <i class="fa-regular fa-folder-open"></i>
                                        <span>Choose File</span>
                                        <input type="file" name="excel_file" accept=".xlsx,.xls,.csv" required style="display:none;" @change="fileName = $event.target.files[0]?.name || ''">
                                    </label>
                                    <div x-show="fileName" style="font-size:13px;font-weight:800;color:#15803D;" x-text="'Selected: ' + fileName"></div>
                                    <div style="font-size:12px;color:#475569;">Supported File: <strong>.xlsx, .xls</strong> &nbsp;|&nbsp; Max Size: <strong>5 MB</strong></div>
                                </div>

                                <div style="border:1.5px solid #B6D4F6;border-radius:12px;background:#F8FBFF;overflow:hidden;">
                                    <div style="background:#E8F1FF;padding:11px 16px;border-bottom:1.5px solid #B6D4F6;font-weight:800;font-size:14px;color:#0B2863;display:flex;align-items:center;gap:8px;">
                                        <span style="width:24px;height:24px;border-radius:999px;background:#0052B4;color:#fff;font-size:12px;display:inline-flex;align-items:center;justify-content:center;"><i class="fa-solid fa-info"></i></span>
                                        <span>Import Instructions</span>
                                    </div>
                                    <div style="padding:14px 16px;display:flex;flex-direction:column;gap:10px;font-size:13px;color:#1E293B;">
                                        <div><i class="fa-solid fa-circle-check" style="color:#0052B4;margin-right:7px;"></i>Download the sample template and use the same format.</div>
                                        <div><i class="fa-solid fa-circle-check" style="color:#0052B4;margin-right:7px;"></i>Mandatory columns: <strong>Date, Contact Person, Cost Centre, Department Name, Description, Debit Amount, Credit Amount</strong>.</div>
                                        <div><i class="fa-solid fa-circle-check" style="color:#0052B4;margin-right:7px;"></i>Date format: <strong>DD-MMM-YYYY</strong> (e.g. 05-Dec-2026).</div>
                                        <div><i class="fa-solid fa-circle-check" style="color:#0052B4;margin-right:7px;"></i>Amount should be numeric only (e.g. 12121.00).</div>
                                        <div><i class="fa-solid fa-circle-check" style="color:#0052B4;margin-right:7px;"></i>Do not change the column names or order in the template.</div>
                                    </div>
                                </div>
                            </div>

                            <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;padding-top:12px;border-top:1.5px solid #E2EBF6;">
                                <a href="{{ route('advance-payments.bulk-import.template') }}" class="adv-btn" style="background:#ECFDF5;border:1.5px solid #86EFAC;color:#15803D;">
                                    <i class="fa-solid fa-file-excel" style="font-size:16px;"></i><span>Download Sample Template</span>
                                </a>
                                <div style="display:flex;gap:10px;">
                                    <button type="submit" class="adv-btn adv-btn-green">
                                        <i class="fa-solid fa-upload"></i><span>Import</span>
                                    </button>
                                    <a href="{{ route('advance-payments.register') }}" class="adv-btn adv-btn-white">
                                        <i class="fa-solid fa-xmark"></i><span>Cancel</span>
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
