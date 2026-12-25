<style>
    body.pol-mode-active #non-pol-items-wrap,
    body.pol-mode-active #non-pol-card2-head,
    body.pol-mode-active #quick-paste-panel,
    body.pol-mode-active #toggle-paste-btn,
    body.pol-mode-active #taxes-deductions-card {
        display: none !important;
    }
    body.pol-mode-active #pol-sheet-wrap {
        display: block !important;
    }
    .pol-col { display: none; }

    /* Remove browser spinner arrows inside POL table so numbers never clip */
    #pol-sheet-wrap input[type=number]::-webkit-outer-spin-button,
    #pol-sheet-wrap input[type=number]::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    #pol-sheet-wrap input[type=number] {
        -moz-appearance: textfield;
    }

    /* Lock PDF Separated POL Grid Table */
    .pol-grid-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 3px 3px;
        text-align: center;
        background: #FFFFFF;
    }

    .pol-grid-table thead th {
        background: #E3F2FD;
        color: #111827;
        font-size: 11.5px;
        font-weight: 700;
        padding: 8px 7px;
        border: 1px solid #C5DDF7;
        border-radius: 7px;
        text-align: center;
        vertical-align: middle;
        line-height: 1.25;
        white-space: nowrap;
    }

    .pol-grid-table thead th #pol_vtype_header_btn,
    .pol-grid-table thead th #pol_vtype_header_label,
    .pol-grid-table thead th #pol_vtype_header_btn i {
        color: inherit !important;
    }

    .pol-grid-table tbody tr {
        background: transparent;
        transition: background-color 0.12s ease;
    }

    .pol-grid-table tbody tr:hover td {
        background: #F5F9FF;
    }

    .pol-grid-table tbody td {
        background: #FFFFFF;
        padding: 6px 6px;
        border: 1px solid #D7E8FC;
        border-radius: 6px;
        vertical-align: middle;
        text-align: center;
    }

    .pol-grid-table tfoot tr.pol-total-row td {
        background: #DBEAFE;
        border: 1px solid #93C5FD;
        border-radius: 7px;
        padding: 8px 7px;
        font-size: 12.5px;
        font-weight: 800;
        color: #0B2863;
        text-align: center;
    }

    .pol-head-input {
        width: 100%;
        height: 34px;
        border: 1.5px solid #CBD5E1;
        border-radius: 8px;
        padding: 4px 10px;
        font-size: 12.5px;
        font-weight: 700;
        color: #0F172A;
        background: #ffffff;
        outline: none;
    }
    .pol-head-input:focus {
        border-color: #1565C0;
        box-shadow: 0 0 0 2.5px rgba(21, 101, 192, 0.14);
    }

    .pol-cell-input {
        width: 100%;
        height: 32px;
        border: 1px solid #CBD5E1;
        border-radius: 7px;
        padding: 3px 6px;
        font-size: 12px;
        font-weight: 600;
        color: #0F172A;
        text-align: center;
        background: #ffffff;
        outline: none;
    }
    .pol-cell-input:focus {
        border-color: #1565C0;
        box-shadow: 0 0 0 2px rgba(21, 101, 192, 0.12);
    }

    .pol-inline-header-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
        align-items: center;
    }
    @media (min-width: 768px) {
        .pol-inline-header-grid {
            grid-template-columns: 185px 215px minmax(280px, 1fr);
        }
    }

    .pol-cal-popover-box {
        position: fixed;
        z-index: 9999;
        width: 280px;
        background: #ffffff;
        border: 2px solid #1565C0;
        border-radius: 12px;
        box-shadow: 0 18px 36px rgba(11, 40, 99, 0.24);
        padding: 12px;
        font-size: 12px;
        user-select: none;
        font-family: 'Inter', sans-serif;
    }
    .pol-cal-weekdays {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 4px;
        text-align: center;
        font-size: 10px;
        font-weight: 800;
        color: #64748b;
        margin-bottom: 5px;
    }
    .pol-cal-grid-wrap {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 4px;
        text-align: center;
    }
    .pol-date-btn {
        white-space: nowrap !important;
        min-width: 96px !important;
    }
    .pol-vtype-opt:hover {
        background: #dbeafe !important;
        color: #0B2863 !important;
    }
    .pol-rate-input-cyan {
        border: 1.5px solid #06b6d4 !important;
        background: #ecfeff !important;
        color: #0e7490 !important;
        box-shadow: 0 0 0 2px rgba(6, 182, 212, 0.16);
    }
    .pol-cal-day {
        position: relative;
        height: 29px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 11.5px;
        border: none;
        background: transparent;
        cursor: pointer;
    }
    .pol-cal-day.valid:hover {
        background: #dbeafe;
        color: #1d4ed8;
    }
    .pol-cal-day.selected {
        background: #1565C0 !important;
        color: #ffffff !important;
    }
    .pol-cal-day.frozen {
        background: #e2e8f0;
        color: #64748b;
        cursor: not-allowed;
        background-image: linear-gradient(-35deg, transparent 46%, #94a3b8 48%, #94a3b8 52%, transparent 54%);
    }
    .pol-cal-day.future-disabled {
        background: #f8fafc;
        color: #cbd5e1;
        cursor: not-allowed;
    }
    .pol-cal-lock {
        position: absolute;
        top: 1px;
        right: 1px;
        width: 8px;
        height: 8px;
        color: #475569;
    }
</style>

@php
    $polFuelSettings = \App\Models\FuelRate::getSettings();
@endphp
<script>
    const fuelLookupUrl = @json(route('fuel-rates.lookup'));
    let polWeeklyOffDays = @json($polFuelSettings['weekly_off_days'] ?? ['Saturday', 'Sunday']);
    let polExcludeHolidays = {{ !empty($polFuelSettings['exclude_holidays_from_billing']) ? 'true' : 'false' }};
    let polAutoMarkOffDays = {{ !empty($polFuelSettings['auto_mark_off_days']) ? 'true' : 'false' }};
    let prevNonPolTaxState = null;
    let polRowSeq = 0;
    const polMonthCache = {};
    let activeCalDateInput = null;
    let activeCalYear = new Date().getFullYear();
    let activeCalMonth = new Date().getMonth();
    let activeAccTr = null;

    function escapeHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, m => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' }[m]));
    }

    function isAlMehranCompanySelected() {
        const wrap = document.getElementById('pol-sheet-wrap');
        if (wrap && wrap.dataset.standalonePol === '1') return true;
        const select = document.getElementById('company_select');
        if (!select) return false;
        const opt = select.options[select.selectedIndex];
        if (!opt) return false;
        const tplKey = (opt.getAttribute('data-template-key') || '').toLowerCase();
        const coName = (opt.getAttribute('data-name') || opt.textContent || '').toLowerCase();
        return tplKey === 'al_mehran_gasoline' || (coName.includes('mehran') && (coName.includes('gasoline') || coName.includes('petrol') || coName.includes('pol')));
    }

    function toggleInactivePanelInputs(polActive) {
        const nonPolWrap = document.getElementById('non-pol-items-wrap');
        const polWrap = document.getElementById('pol-sheet-wrap');
        if (nonPolWrap) {
            nonPolWrap.querySelectorAll('input, select, textarea').forEach(el => {
                el.disabled = polActive;
            });
        }
        if (polWrap) {
            polWrap.querySelectorAll('input, select, textarea').forEach(el => {
                el.disabled = !polActive;
            });
        }
    }

    function syncPolHeaderMirrors() {
        const vNo = (document.getElementById('company_vendor_no')?.value || '').trim() || '—';
        const vType = (document.getElementById('company_vendor_type')?.value || '').trim() || '—';
        const ntn = (document.getElementById('company_ntn')?.value || '').trim() || '—';
        const billNoEl = document.querySelector('input[name="bill_number"]');
        const ccInput = document.getElementById('cost_center_input');
        const deptSelect = document.getElementById('department_select');

        const elVNo = document.getElementById('pol_sheet_vendor_no');
        const elVType = document.getElementById('pol_sheet_vendor_type');
        const elNtn = document.getElementById('pol_sheet_ntn');
        const inlineBill = document.getElementById('pol_inline_bill_no');
        const inlineCc = document.getElementById('pol_inline_cost_center');
        const inlineOrg = document.getElementById('pol_inline_org_name');

        if (elVNo) elVNo.textContent = vNo;
        if (elVType) elVType.textContent = vType;
        if (elNtn) elNtn.textContent = ntn;
        if (inlineBill && billNoEl && document.activeElement !== inlineBill) inlineBill.value = billNoEl.value;
        if (inlineCc && ccInput && document.activeElement !== inlineCc) inlineCc.value = ccInput.value;

        if (inlineOrg && deptSelect && document.activeElement !== inlineOrg) {
            const opt = deptSelect.options[deptSelect.selectedIndex];
            inlineOrg.value = (opt && opt.value) ? (opt.getAttribute('data-name') || opt.textContent.trim()) : '';
        }
    }

    function applyTaxLockForPol(polActive) {
        const taxTypeEl = document.getElementById('tax_type_select');
        const gstRateEl = document.getElementById('gst_rate');
        const gstAmtEl = document.getElementById('gst_amount');
        const dedRateEl = document.getElementById('deduction_rate');
        const dedAmtEl = document.getElementById('tax_deduction');

        if (!gstRateEl || !gstAmtEl) return;

        if (polActive) {
            if (!prevNonPolTaxState) {
                prevNonPolTaxState = {
                    taxType: taxTypeEl ? taxTypeEl.value : 'gst_18',
                    gstRate: gstRateEl.value,
                    dedRate: dedRateEl ? dedRateEl.value : '0',
                    dedAmt: dedAmtEl ? dedAmtEl.value : '0',
                };
            }
            if (taxTypeEl) taxTypeEl.value = 'without_tax';
            gstRateEl.value = '0';
            gstAmtEl.value = '0.00';
            if (dedRateEl) dedRateEl.value = '0';
            if (dedAmtEl) dedAmtEl.value = '0';
        } else {
            if (prevNonPolTaxState) {
                if (taxTypeEl) taxTypeEl.value = prevNonPolTaxState.taxType;
                gstRateEl.value = prevNonPolTaxState.gstRate;
                if (dedRateEl) dedRateEl.value = prevNonPolTaxState.dedRate;
                if (dedAmtEl) dedAmtEl.value = prevNonPolTaxState.dedAmt;
                prevNonPolTaxState = null;
            }
        }
        if (typeof calcTotals === 'function') calcTotals();
    }

    function syncPolMode() {
        const polActive = isAlMehranCompanySelected();
        document.body.classList.toggle('pol-mode-active', polActive);
        toggleInactivePanelInputs(polActive);

        if (polActive) {
            ensureInitialPolRows();
            syncPolHeaderMirrors();
            updatePolPeriodBanner();
        }
        applyTaxLockForPol(polActive);
    }

    function ensureInitialPolRows() {
        const tbody = document.getElementById('pol-items-body');
        if (!tbody || tbody.querySelectorAll('tr.pol-item-row').length > 0) return;

        const wrap = document.getElementById('pol-sheet-wrap');
        let seed = [];
        try {
            seed = JSON.parse(wrap?.dataset?.initialPolItems || '[]');
        } catch (e) { seed = []; }

        if (Array.isArray(seed) && seed.length > 0) {
            seed.forEach(item => addPolRow(item));
            const firstVt = seed[0].vehicle_type;
            if (firstVt) selectGlobalPolVehicleType(firstVt, true);
        } else {
            addPolRow({ item_date: '', amount: '', auto_fetched: false });
        }
        recalcPolTableTotals();
    }

    function togglePolVehicleMenu(e) {
        e.stopPropagation();
        document.getElementById('pol_vtype_menu')?.classList.toggle('hidden');
    }

    function selectGlobalPolVehicleType(val, silentMenu = false) {
        const hiddenGlobal = document.getElementById('pol_global_vehicle_type');
        const label = document.getElementById('pol_vtype_header_label');
        const menu = document.getElementById('pol_vtype_menu');
        if (hiddenGlobal) hiddenGlobal.value = val;
        if (label) label.textContent = val === 'Vehicle #.' ? 'Vehicle #' : val;
        if (menu && !silentMenu) menu.classList.add('hidden');

        document.querySelectorAll('#pol-items-body tr.pol-item-row').forEach(tr => {
            const hidden = tr.querySelector('.pol-vtype-hidden');
            if (hidden) hidden.value = val;
            syncPolRowDescription(tr);
        });
    }

    function formatIsoToDmyShort(iso) {
        if (!iso || !/^\d{4}-\d{2}-\d{2}$/.test(iso)) return 'Select Date';
        const [y, m, d] = iso.split('-');
        return `${d}-${m}-${y.slice(2)}`;
    }

    function formatIsoToDmyFull(iso) {
        if (!iso || !/^\d{4}-\d{2}-\d{2}$/.test(iso)) return iso;
        const [y, m, d] = iso.split('-');
        return `${d}-${m}-${y}`;
    }

    function formatTwoDigitQty(qtyVal) {
        const q = parseFloat(qtyVal) || 0;
        const fixed = q.toFixed(3);
        const [intPart, decPart] = fixed.split('.');
        return `${intPart.padStart(2, '0')}.${decPart}`;
    }

    function applyRowFuelColumnVisibility(tr) {
        const fuel = tr.querySelector('.pol-fuel-hidden')?.value || 'Premier';
        const pInput = tr.querySelector('.pol-premier-input');
        const dInput = tr.querySelector('.pol-diesel-input');
        const dbP = tr.dataset.dbPremier || '';
        const dbD = tr.dataset.dbDiesel || '';

        if (fuel === 'Diesel') {
            if (pInput) {
                pInput.value = '';
                pInput.placeholder = '-';
                pInput.readOnly = true;
                pInput.style.color = '#64748b';
            }
            if (dInput) {
                if (!dInput.value && dbD) dInput.value = dbD;
                dInput.placeholder = '-';
                dInput.readOnly = false;
                dInput.style.color = '#0F172A';
            }
        } else {
            if (dInput) {
                dInput.value = '';
                dInput.placeholder = '-';
                dInput.readOnly = true;
                dInput.style.color = '#64748b';
            }
            if (pInput) {
                if (!pInput.value && dbP) pInput.value = dbP;
                pInput.placeholder = '-';
                pInput.readOnly = false;
                pInput.style.color = '#0F172A';
            }
        }
    }

    function addPolRow(data = {}) {
        const tbody = document.getElementById('pol-items-body');
        if (!tbody) return;
        const idx = polRowSeq++;
        const globalVt = document.getElementById('pol_global_vehicle_type')?.value || 'Vehicle #.';
        const isoDate = data.item_date || '';
        const vt = data.vehicle_type || globalVt;
        const vNo = data.vehicle_no || '';
        const fuelType = data.fuel_type || 'Premier';
        const amount = data.amount !== undefined && data.amount !== '' ? data.amount : '';
        const qty = data.quantity !== undefined && data.quantity !== '' ? data.quantity : '';
        const rate = data.unit_price !== undefined && data.unit_price !== '' ? data.unit_price : '';
        const pRate = data.premier_rate !== undefined && data.premier_rate !== '' ? data.premier_rate : '';
        const dRate = data.diesel_rate !== undefined && data.diesel_rate !== '' ? data.diesel_rate : '';
        const oil = data.oil_amount || '';
        const brake = data.brake_oil_amount || '';
        const acc = data.accessories_amount || '';
        const autoFetched = !!data.auto_fetched;
        const activeRateCls = autoFetched ? 'pol-rate-input-cyan' : '';

        const tr = document.createElement('tr');
        tr.className = 'pol-item-row';
        tr.dataset.dbPremier = pRate;
        tr.dataset.dbDiesel = dRate;
        tr.innerHTML = `
            <td>
                <input type="hidden" name="items[${idx}][item_date]" value="${escapeHtml(isoDate)}" class="pol-date-iso">
                <input type="hidden" name="items[${idx}][item_name]" value="${escapeHtml(data.item_name || '')}" class="pol-desc-hidden">
                <input type="hidden" name="items[${idx}][unit]" value="Ltrs">
                <input type="hidden" name="items[${idx}][vehicle_type]" value="${escapeHtml(vt)}" class="pol-vtype-hidden">
                <button type="button" onclick="openPolCalendar(this)" class="pol-date-btn"
                        style="padding:5px 9px;border-radius:7px;border:1.5px solid ${isoDate ? '#1565C0' : '#9DC0EC'};background:#FFFFFF;color:#0F172A;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                    <span class="pol-date-txt">${formatIsoToDmyShort(isoDate)}</span>
                    <i class="fa-regular fa-calendar text-blue-600 text-[11px]"></i>
                </button>
                <div class="pol-date-warn text-[10px] text-rose-600 font-bold mt-0.5 hidden"></div>
            </td>
            <td>
                <input type="text" name="items[${idx}][vehicle_no]" value="${escapeHtml(vNo)}"
                       oninput="syncPolRowDescription(this.closest('tr')); checkPolDuplicates();"
                       class="pol-cell-input pol-vno-input" placeholder="e.g. GS-1234">
            </td>
            <td>
                <input type="number" step="0.01" min="0" value="${amount}"
                       oninput="onPolAmountOrRateChange(this.closest('tr')); checkPolDuplicates();"
                       class="pol-cell-input pol-fuel-amt-input" placeholder="-">
            </td>
            <td>
                <div style="display:inline-flex;align-items:center;gap:4px;white-space:nowrap;">
                    <input type="number" step="0.001" min="0" name="items[${idx}][quantity]" value="${qty}"
                           oninput="onPolQtyDirectChange(this.closest('tr'))"
                           class="pol-cell-input pol-qty-input" style="width:74px;" placeholder="00.000">
                    <span style="font-size:11px;font-weight:700;color:#1e293b;">Ltrs.</span>
                </div>
            </td>
            <td>
                <div style="display:inline-flex;align-items:center;gap:4px;">
                    <input type="number" step="0.01" min="0" name="items[${idx}][unit_price]" value="${rate}"
                           oninput="onPolAmountOrRateChange(this.closest('tr'))"
                           class="pol-cell-input pol-rate-input ${activeRateCls}" style="width:76px;" placeholder="-">
                    <button type="button" onclick="toggleRowFuelMode(this.closest('tr'))" title="Toggle Premier / Diesel rate"
                            style="padding:3px 6px;border-radius:5px;border:1px solid #9DC0EC;background:#EFF6FF;font-size:10px;font-weight:800;color:#1565C0;cursor:pointer;">
                        <input type="hidden" name="items[${idx}][fuel_type]" value="${fuelType}" class="pol-fuel-hidden">
                        <span class="pol-fuel-badge-txt">${fuelType === 'Diesel' ? 'D' : 'P'}</span>
                    </button>
                </div>
            </td>
            <td>
                <input type="number" step="0.01" min="0" name="items[${idx}][premier_rate]" value="${fuelType === 'Premier' ? pRate : ''}"
                       oninput="syncDailyRatesFromInput(this.closest('tr'), 'Premier')"
                       class="pol-cell-input pol-premier-input" style="border-color:transparent;" placeholder="-">
            </td>
            <td>
                <input type="number" step="0.01" min="0" name="items[${idx}][diesel_rate]" value="${fuelType === 'Diesel' ? dRate : ''}"
                       oninput="syncDailyRatesFromInput(this.closest('tr'), 'Diesel')"
                       class="pol-cell-input pol-diesel-input" style="border-color:transparent;" placeholder="-">
            </td>
            <td>
                <input type="number" step="0.01" min="0" name="items[${idx}][oil_amount]" value="${oil}"
                       oninput="recalcPolTableTotals()" class="pol-cell-input pol-oil-input" style="border-color:transparent;" placeholder="-">
            </td>
            <td>
                <input type="number" step="0.01" min="0" name="items[${idx}][brake_oil_amount]" value="${brake}"
                       oninput="recalcPolTableTotals()" class="pol-cell-input pol-brake-input" style="border-color:transparent;" placeholder="-">
            </td>
            <td>
                <div style="display:inline-flex;align-items:center;gap:4px;width:100%;">
                    <input type="number" step="0.01" min="0" name="items[${idx}][accessories_amount]" value="${acc}"
                           oninput="recalcPolTableTotals()" class="pol-cell-input pol-acc-input" style="border-color:transparent;" placeholder="-">
                    <button type="button" onclick="openPolAccPopover(this)" title="Accessories Breakdown (Oil/Air/Diesel Filter)"
                            style="width:24px;height:24px;border-radius:6px;border:1px solid #CBD5E1;background:#F8FAFC;color:#1565C0;font-size:10px;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;flex-shrink:0;">
                        <i class="fa-solid fa-sliders"></i>
                    </button>
                </div>
            </td>
            <td>
                <button type="button" onclick="removePolRow(this)" class="tr-act-btn tr-act-delete" title="Remove Row">
                    <i class="fa-regular fa-trash-can text-[13px]"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
        applyRowFuelColumnVisibility(tr);
        syncPolRowDescription(tr);
        toggleInactivePanelInputs(isAlMehranCompanySelected());
        recalcPolTableTotals();
    }

    function removePolRow(btn) {
        const tbody = document.getElementById('pol-items-body');
        if (!tbody) return;
        const rows = tbody.querySelectorAll('tr.pol-item-row');
        if (rows.length <= 1) {
            const tr = btn.closest('tr.pol-item-row');
            if (tr) {
                tr.querySelector('.pol-vno-input').value = '';
                tr.querySelector('.pol-fuel-amt-input').value = '';
                tr.querySelector('.pol-qty-input').value = '';
                tr.querySelector('.pol-oil-input').value = '';
                tr.querySelector('.pol-brake-input').value = '';
                tr.querySelector('.pol-acc-input').value = '';
                syncPolRowDescription(tr);
                recalcPolTableTotals();
            }
            return;
        }
        btn.closest('tr').remove();
        updatePolPeriodBanner();
        checkPolDuplicates();
        recalcPolTableTotals();
    }

    function toggleRowFuelMode(tr) {
        const h = tr.querySelector('.pol-fuel-hidden');
        const txt = tr.querySelector('.pol-fuel-badge-txt');
        if (!h) return;
        h.value = h.value === 'Diesel' ? 'Premier' : 'Diesel';
        if (txt) txt.textContent = h.value === 'Diesel' ? 'D' : 'P';
        onPolFuelSwitch(tr);
    }

    function syncPolRowDescription(tr) {
        const vt = tr.querySelector('.pol-vtype-hidden')?.value || 'Vehicle #.';
        const vNo = (tr.querySelector('.pol-vno-input')?.value || '').trim();
        const fuel = tr.querySelector('.pol-fuel-hidden')?.value || 'Premier';
        const dt = tr.querySelector('.pol-date-iso')?.value || '';
        const accDetail = tr.dataset.accDetail ? ` | ${tr.dataset.accDetail}` : '';
        const desc = [vt, vNo, `(${fuel}${dt ? ' - ' + formatIsoToDmyFull(dt) : ''})${accDetail}`].filter(Boolean).join(' ');
        const descEl = tr.querySelector('.pol-desc-hidden');
        if (descEl) descEl.value = desc;
    }

    function onPolAmountOrRateChange(tr) {
        const amt = parseFloat(tr.querySelector('.pol-fuel-amt-input')?.value);
        const rate = parseFloat(tr.querySelector('.pol-rate-input')?.value);
        const qtyEl = tr.querySelector('.pol-qty-input');
        if (qtyEl && !isNaN(amt) && amt >= 0 && !isNaN(rate) && rate > 0) {
            qtyEl.value = (amt / rate).toFixed(3);
        }
        recalcPolTableTotals();
    }

    function onPolQtyDirectChange(tr) {
        const qty = parseFloat(tr.querySelector('.pol-qty-input')?.value);
        const rate = parseFloat(tr.querySelector('.pol-rate-input')?.value);
        const amtEl = tr.querySelector('.pol-fuel-amt-input');
        if (amtEl && !isNaN(qty) && !isNaN(rate) && rate > 0) {
            amtEl.value = (qty * rate).toFixed(2);
        }
        recalcPolTableTotals();
    }

    function onPolFuelSwitch(tr) {
        const fuel = tr.querySelector('.pol-fuel-hidden')?.value || 'Premier';
        applyRowFuelColumnVisibility(tr);
        const pRate = parseFloat(tr.dataset.dbPremier || tr.querySelector('.pol-premier-input')?.value);
        const dRate = parseFloat(tr.dataset.dbDiesel || tr.querySelector('.pol-diesel-input')?.value);
        const rateEl = tr.querySelector('.pol-rate-input');
        if (rateEl) {
            if (fuel === 'Diesel' && !isNaN(dRate) && dRate > 0) rateEl.value = dRate.toFixed(2);
            else if (fuel === 'Premier' && !isNaN(pRate) && pRate > 0) rateEl.value = pRate.toFixed(2);
        }
        syncPolRowDescription(tr);
        onPolAmountOrRateChange(tr);
    }

    function syncDailyRatesFromInput(tr, colFuel) {
        if (colFuel === 'Premier') tr.dataset.dbPremier = tr.querySelector('.pol-premier-input')?.value || '';
        if (colFuel === 'Diesel') tr.dataset.dbDiesel = tr.querySelector('.pol-diesel-input')?.value || '';
        onPolFuelSwitch(tr);
    }

    function checkPolDuplicates() {
        const seen = new Set();
        let hasDup = false;
        document.querySelectorAll('#pol-items-body tr.pol-item-row').forEach(tr => {
            const dt = tr.querySelector('.pol-date-iso')?.value || '';
            const vNo = (tr.querySelector('.pol-vno-input')?.value || '').trim().toLowerCase();
            const amt = parseFloat(tr.querySelector('.pol-fuel-amt-input')?.value) || 0;
            if (dt && vNo && amt > 0) {
                const key = `${dt}|${vNo}|${amt.toFixed(2)}`;
                if (seen.has(key)) hasDup = true;
                seen.add(key);
            }
        });
        document.getElementById('pol_dup_warning')?.classList.toggle('hidden', !hasDup);
    }

    function recalcPolTableTotals() {
        let sumAmt = 0, sumQty = 0, sumOil = 0, sumBrake = 0, sumAcc = 0;
        document.querySelectorAll('#pol-items-body tr.pol-item-row').forEach(tr => {
            const amt = parseFloat(tr.querySelector('.pol-fuel-amt-input')?.value) || 0;
            const qty = parseFloat(tr.querySelector('.pol-qty-input')?.value) || 0;
            const rate = parseFloat(tr.querySelector('.pol-rate-input')?.value) || 0;
            const oil = parseFloat(tr.querySelector('.pol-oil-input')?.value) || 0;
            const brake = parseFloat(tr.querySelector('.pol-brake-input')?.value) || 0;
            const acc = parseFloat(tr.querySelector('.pol-acc-input')?.value) || 0;
            sumAmt += (amt > 0 ? amt : (qty * rate));
            sumQty += qty;
            sumOil += oil;
            sumBrake += brake;
            sumAcc += acc;
        });

        const fmtDash = (v, suffix = '/-') => v > 0 ? Number(v).toLocaleString('en-PK', { maximumFractionDigits: 2 }) + suffix : '-';
        const cAmt = document.getElementById('pol_total_amount_cell');
        const cQty = document.getElementById('pol_total_qty_cell');
        const cOil = document.getElementById('pol_total_oil_cell');
        const cBrake = document.getElementById('pol_total_brake_cell');
        const cAcc = document.getElementById('pol_total_acc_cell');
        const grandPill = document.getElementById('pol_grand_total_pill');

        if (cAmt) cAmt.textContent = fmtDash(sumAmt, '/-');
        if (cQty) cQty.textContent = formatTwoDigitQty(sumQty) + ' Ltrs.';
        if (cOil) cOil.textContent = fmtDash(sumOil);
        if (cBrake) cBrake.textContent = fmtDash(sumBrake);
        if (cAcc) cAcc.textContent = fmtDash(sumAcc);

        const grandTotal = sumAmt + sumOil + sumBrake + sumAcc;
        if (grandPill) {
            grandPill.textContent = 'PKR ' + Number(grandTotal).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        if (isAlMehranCompanySelected() && typeof calcTotals === 'function') {
            calcTotals();
        }
    }

    window.calcTotals = function() {
        let gross = 0;
        if (isAlMehranCompanySelected()) {
            document.querySelectorAll('#pol-items-body tr.pol-item-row').forEach(tr => {
                const qty = parseFloat(tr.querySelector('.pol-qty-input')?.value) || 0;
                const rate = parseFloat(tr.querySelector('.pol-rate-input')?.value) || 0;
                const amt = parseFloat(tr.querySelector('.pol-fuel-amt-input')?.value) || 0;
                const oil = parseFloat(tr.querySelector('.pol-oil-input')?.value) || 0;
                const brake = parseFloat(tr.querySelector('.pol-brake-input')?.value) || 0;
                const acc = parseFloat(tr.querySelector('.pol-acc-input')?.value) || 0;
                gross += (amt > 0 ? amt : (qty * rate)) + oil + brake + acc;
            });
        } else {
            document.querySelectorAll('#items-body .item-row').forEach(tr => {
                const qty = parseFloat(tr.querySelector('.item-qty')?.value) || 0;
                const price = parseFloat(tr.querySelector('.item-price')?.value) || 0;
                gross += qty * price;
            });
        }
        if (typeof currentGross !== 'undefined') currentGross = gross;

        let gstAmount = 0;
        const gstRateInput = document.getElementById('gst_rate');
        const gstAmountInput = document.getElementById('gst_amount');
        if (isAlMehranCompanySelected()) {
            if (gstRateInput) gstRateInput.value = '0';
            if (gstAmountInput) gstAmountInput.value = '0.00';
            gstAmount = 0;
        } else if (typeof lastGstSource !== 'undefined' && lastGstSource === 'amount') {
            gstAmount = parseFloat(gstAmountInput?.value) || 0;
            if (gross > 0 && document.activeElement === gstAmountInput && gstRateInput) {
                gstRateInput.value = ((gstAmount / gross) * 100).toFixed(2);
            }
        } else {
            const gstRate = parseFloat(gstRateInput?.value) || 0;
            gstAmount = (gross * gstRate) / 100;
            if (gstAmountInput && document.activeElement !== gstAmountInput) {
                gstAmountInput.value = gstAmount.toFixed(2);
            }
        }

        let deduction = 0;
        const dedRateInput = document.getElementById('deduction_rate');
        const dedAmountInput = document.getElementById('tax_deduction');
        if (isAlMehranCompanySelected()) {
            if (dedRateInput) dedRateInput.value = '0';
            if (dedAmountInput) dedAmountInput.value = '0';
            deduction = 0;
        } else if (typeof lastDeductionSource !== 'undefined' && lastDeductionSource === 'rate') {
            const dedRate = parseFloat(dedRateInput?.value) || 0;
            deduction = (gross * dedRate) / 100;
            if (dedAmountInput && document.activeElement !== dedAmountInput) {
                dedAmountInput.value = deduction.toFixed(2);
            }
        } else {
            deduction = parseFloat(dedAmountInput?.value) || 0;
            if (gross > 0 && document.activeElement === dedAmountInput && dedRateInput) {
                dedRateInput.value = ((deduction / gross) * 100).toFixed(2);
            }
        }

        const net = Math.max(0, gross + gstAmount - deduction);
        const setMoney = (id, prefix, val) => {
            const el = document.getElementById(id);
            if (el) el.textContent = prefix + val.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        };
        setMoney('gst_badge_val', '+ PKR ', gstAmount);
        setMoney('summary_gst_display', '+ PKR ', gstAmount);
        setMoney('gst_display', '+ PKR ', gstAmount);
        setMoney('deduction_badge_val', '- PKR ', deduction);
        setMoney('summary_deduction_display', '- PKR ', deduction);
        setMoney('deduction_display', '- PKR ', deduction);
        setMoney('subtotal_display', 'PKR ', gross);
        setMoney('net_display', 'PKR ', net);

        if (typeof checkBudgetCompliance === 'function') checkBudgetCompliance(net);
    };

    function updatePolPeriodBanner() {
        const labelEl = document.getElementById('pol_period_label');
        if (!labelEl) return;
        const dates = [];
        document.querySelectorAll('#pol-items-body .pol-date-iso').forEach(inp => {
            if (inp.value) dates.push(inp.value);
        });
        if (dates.length === 0) {
            const invDate = document.querySelector('input[name="invoice_date"]')?.value;
            if (invDate) dates.push(invDate);
        }
        if (dates.length === 0) {
            labelEl.textContent = 'Bill for the Month of ' + new Date().toLocaleString('en-US', { month: 'long', year: 'numeric' }).replace(' ', '-');
            return;
        }
        dates.sort();
        const fmtYm = (iso) => {
            const dt = new Date(iso + 'T00:00:00');
            return dt.toLocaleString('en-US', { month: 'long' }) + '-' + dt.getFullYear();
        };
        const a = fmtYm(dates[0]);
        const b = fmtYm(dates[dates.length - 1]);
        labelEl.textContent = a === b ? `Bill for the Month of ${a}` : `Bill for the Month of ${a} to ${b}`;
    }

    async function loadMonthSchedule(ym) {
        if (polMonthCache[ym]) return polMonthCache[ym];
        try {
            const res = await fetch(`${fuelLookupUrl}?month=${encodeURIComponent(ym)}`, { headers: { 'Accept': 'application/json' } });
            if (res.ok) {
                const json = await res.json();
                if (Array.isArray(json.weekly_off_days)) polWeeklyOffDays = json.weekly_off_days;
                if (typeof json.exclude_holidays_from_billing === 'boolean') polExcludeHolidays = json.exclude_holidays_from_billing;
                if (typeof json.auto_mark_off_days === 'boolean') polAutoMarkOffDays = json.auto_mark_off_days;
                polMonthCache[ym] = json.dates || {};
                return polMonthCache[ym];
            }
        } catch (e) { console.warn('Month schedule load failed', e); }
        return {};
    }

    async function openPolCalendar(btn) {
        const tr = btn.closest('tr');
        activeCalDateInput = tr.querySelector('.pol-date-iso');
        const currentIso = activeCalDateInput?.value;
        if (currentIso && /^\d{4}-\d{2}-\d{2}$/.test(currentIso)) {
            const [y, m] = currentIso.split('-').map(Number);
            activeCalYear = y;
            activeCalMonth = m - 1;
        } else {
            const now = new Date();
            activeCalYear = now.getFullYear();
            activeCalMonth = now.getMonth();
        }

        const pop = document.getElementById('pol-calendar-popover');
        const rect = btn.getBoundingClientRect();
        pop.style.left = Math.min(window.innerWidth - 292, Math.max(12, rect.left)) + 'px';
        if (rect.bottom + 295 > window.innerHeight && rect.top > 300) {
            pop.style.top = Math.max(12, rect.top - 290) + 'px';
        } else {
            pop.style.top = Math.max(12, Math.min(window.innerHeight - 296, rect.bottom + 6)) + 'px';
        }
        pop.classList.remove('hidden');
        await renderPolCalendar();
    }

    async function shiftPolCalendarMonth(delta) {
        activeCalMonth += delta;
        if (activeCalMonth < 0) { activeCalMonth = 11; activeCalYear--; }
        if (activeCalMonth > 11) { activeCalMonth = 0; activeCalYear++; }
        await renderPolCalendar();
    }

    async function renderPolCalendar() {
        const titleEl = document.getElementById('pol_cal_month_title');
        const gridEl = document.getElementById('pol_cal_grid');
        if (!titleEl || !gridEl) return;

        const dtFirst = new Date(activeCalYear, activeCalMonth, 1);
        const ym = `${activeCalYear}-${String(activeCalMonth + 1).padStart(2, '0')}`;
        titleEl.textContent = dtFirst.toLocaleString('en-US', { month: 'long', year: 'numeric' });
        const monthMap = await loadMonthSchedule(ym);

        const todayObj = new Date();
        const todayIso = `${todayObj.getFullYear()}-${String(todayObj.getMonth() + 1).padStart(2, '0')}-${String(todayObj.getDate()).padStart(2, '0')}`;
        const startDow = dtFirst.getDay();
        const daysInMonth = new Date(activeCalYear, activeCalMonth + 1, 0).getDate();
        const selectedIso = activeCalDateInput?.value || '';

        let html = '';
        for (let i = 0; i < startDow; i++) {
            html += `<div class="pol-cal-day"></div>`;
        }

        const lockSvg = `<svg class="pol-cal-lock" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>`;

        for (let d = 1; d <= daysInMonth; d++) {
            const iso = `${ym}-${String(d).padStart(2, '0')}`;
            const dayObj = new Date(activeCalYear, activeCalMonth, d);
            const dayName = dayObj.toLocaleString('en-US', { weekday: 'long' });
            const isWeeklyOff = polAutoMarkOffDays && Array.isArray(polWeeklyOffDays) && polWeeklyOffDays.includes(dayName);
            const rec = monthMap[iso] || null;
            const isHoliday = rec && !!rec.is_holiday;
            const isFuture = iso > todayIso;
            const frozen = polExcludeHolidays && (isWeeklyOff || isHoliday);
            const isSel = selectedIso === iso;

            if (isFuture) {
                html += `<div class="pol-cal-day future-disabled" title="Future date disabled">${d}</div>`;
            } else if (frozen) {
                html += `<div class="pol-cal-day frozen" title="${isHoliday ? 'Holiday (Frozen)' : dayName + ' Weekly Off (Frozen)'}">${d}${lockSvg}</div>`;
            } else {
                html += `<button type="button" onclick="selectPolCalendarDate('${iso}')" class="pol-cal-day valid ${isSel ? 'selected' : ''}">${d}</button>`;
            }
        }
        gridEl.innerHTML = html;
    }

    async function selectPolCalendarDate(iso) {
        document.getElementById('pol-calendar-popover')?.classList.add('hidden');
        if (!activeCalDateInput) return;

        const tr = activeCalDateInput.closest('tr');
        activeCalDateInput.value = iso;
        const btn = tr.querySelector('.pol-date-btn');
        const btnTxt = tr.querySelector('.pol-date-txt');
        if (btnTxt) btnTxt.textContent = formatIsoToDmyShort(iso);
        else if (btn) btn.textContent = formatIsoToDmyShort(iso);
        if (btn) {
            btn.style.borderColor = '#1565C0';
            btn.style.background = '#EFF6FF';
        }
        syncPolRowDescription(tr);
        updatePolPeriodBanner();
        checkPolDuplicates();
        await fetchPolDateRate(tr, iso);
    }

    async function fetchPolDateRate(tr, iso) {
        const warnEl = tr.querySelector('.pol-date-warn');
        const rateEl = tr.querySelector('.pol-rate-input');
        const callout = document.getElementById('pol_rate_callout');
        const calloutBadge = document.getElementById('pol_rate_callout_badge');
        const calloutTitle = document.getElementById('pol_rate_callout_title');
        const calloutSub = document.getElementById('pol_rate_callout_sub');
        if (warnEl) warnEl.classList.add('hidden');

        try {
            const res = await fetch(`${fuelLookupUrl}?date=${encodeURIComponent(iso)}`, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            if (!data.valid || data.frozen || (data.premier_rate === null && data.diesel_rate === null)) {
                if (warnEl) {
                    warnEl.textContent = data.reason || 'Is date ka rate maujood nahi';
                    warnEl.classList.remove('hidden');
                }
                if (rateEl) rateEl.classList.remove('pol-rate-input-cyan');
                if (callout && calloutBadge && calloutTitle && calloutSub) {
                    callout.classList.remove('hidden');
                    calloutBadge.style.background = '#FEE2E2';
                    calloutBadge.style.color = '#DC2626';
                    calloutBadge.style.borderColor = '#FECACA';
                    calloutBadge.textContent = 'Missing';
                    calloutTitle.innerHTML = '<i class="fa-solid fa-circle-exclamation text-red-600"></i> <span>Is date ka rate maujood nahi</span>';
                    calloutSub.textContent = `${data.reason || 'No database fuel rate configured'} (${formatIsoToDmyFull(iso)})`;
                }
                return;
            }
            tr.dataset.dbPremier = data.premier_rate !== null ? Number(data.premier_rate).toFixed(2) : '';
            tr.dataset.dbDiesel = data.diesel_rate !== null ? Number(data.diesel_rate).toFixed(2) : '';
            onPolFuelSwitch(tr);
            if (rateEl) rateEl.classList.add('pol-rate-input-cyan');

            if (callout && calloutBadge && calloutTitle && calloutSub) {
                callout.classList.remove('hidden');
                calloutBadge.style.background = '#DCFCE7';
                calloutBadge.style.color = '#15803D';
                calloutBadge.style.borderColor = '#BBF7D0';
                calloutBadge.textContent = 'Auto';
                calloutTitle.innerHTML = '<i class="fa-solid fa-database text-blue-600"></i> <span>Rate Auto-Fetched from Database</span>';
                const used = tr.querySelector('.pol-rate-input')?.value || data.premier_rate || '0';
                calloutSub.textContent = `Rate database se liya gaya: ${used} (${formatIsoToDmyFull(iso)})`;
            }
        } catch (e) { console.error('Fuel rate lookup failed', e); }
    }

    function openPolAccPopover(btn) {
        activeAccTr = btn.closest('tr');
        if (!activeAccTr) return;
        const pop = document.getElementById('pol-acc-popover');
        document.getElementById('pol_acc_oil_filter').value = activeAccTr.dataset.accOil || '';
        document.getElementById('pol_acc_air_filter').value = activeAccTr.dataset.accAir || '';
        document.getElementById('pol_acc_diesel_filter').value = activeAccTr.dataset.accDiesel || '';
        const sum = (parseFloat(activeAccTr.dataset.accOil) || 0) + (parseFloat(activeAccTr.dataset.accAir) || 0) + (parseFloat(activeAccTr.dataset.accDiesel) || 0);
        document.getElementById('pol_acc_sum_label').textContent = 'PKR ' + sum.toFixed(2);

        const rect = btn.getBoundingClientRect();
        pop.style.left = Math.min(window.innerWidth - 270, Math.max(12, rect.right - 255)) + 'px';
        pop.style.top = Math.min(window.innerHeight - 210, rect.bottom + 6) + 'px';
        pop.classList.remove('hidden');
    }

    function closePolAccPopover() {
        document.getElementById('pol-acc-popover')?.classList.add('hidden');
    }

    function applyPolAccBreakdown() {
        if (!activeAccTr) return;
        const f1 = parseFloat(document.getElementById('pol_acc_oil_filter')?.value) || 0;
        const f2 = parseFloat(document.getElementById('pol_acc_air_filter')?.value) || 0;
        const f3 = parseFloat(document.getElementById('pol_acc_diesel_filter')?.value) || 0;
        const sum = f1 + f2 + f3;
        activeAccTr.dataset.accOil = f1 || '';
        activeAccTr.dataset.accAir = f2 || '';
        activeAccTr.dataset.accDiesel = f3 || '';
        const parts = [];
        if (f1 > 0) parts.push(`Oil Filter: ${f1}`);
        if (f2 > 0) parts.push(`Air Filter: ${f2}`);
        if (f3 > 0) parts.push(`Diesel Filter: ${f3}`);
        activeAccTr.dataset.accDetail = parts.join(', ');

        document.getElementById('pol_acc_sum_label').textContent = 'PKR ' + sum.toFixed(2);
        const accInput = activeAccTr.querySelector('.pol-acc-input');
        if (accInput) accInput.value = sum > 0 ? sum.toFixed(2) : '';
        syncPolRowDescription(activeAccTr);
        recalcPolTableTotals();
    }

    function handlePolPrintButton() {
        const editPrintUrl = @json(isset($bill) && $bill->exists && $bill->status === 'approved' ? route('bills.invoice-design', $bill) : null);
        if (editPrintUrl) {
            window.open(editPrintUrl, '_blank');
            return;
        }
        const form = document.getElementById('bill-form');
        if (!form) return;
        const statusInput = document.getElementById('bill_status_input');
        if (statusInput) statusInput.value = 'approved';
        let afterInput = document.getElementById('after_action_input');
        if (!afterInput) {
            afterInput = document.createElement('input');
            afterInput.type = 'hidden';
            afterInput.name = 'after_action';
            afterInput.id = 'after_action_input';
            form.appendChild(afterInput);
        }
        afterInput.value = 'print_studio';
        form.requestSubmit();
    }

    function syncOrganizationBadgeFromDept() {
        const deptSelect = document.getElementById('department_select');
        const orgEl = document.getElementById('organization_resolved_text');
        if (!deptSelect) return;
        const opt = deptSelect.options[deptSelect.selectedIndex];
        if (orgEl) {
            orgEl.textContent = (opt && opt.value) ? (opt.getAttribute('data-cost-center') || opt.getAttribute('data-name') || '—') : 'Select department or enter Cost Centre';
        }
        syncPolHeaderMirrors();
    }

    function syncDepartmentFromCostCenter(typedCode) {
        const deptSelect = document.getElementById('department_select');
        if (!deptSelect) return;
        const clean = (typedCode || '').trim().toLowerCase();
        if (!clean) {
            syncOrganizationBadgeFromDept();
            return;
        }
        for (let i = 0; i < deptSelect.options.length; i++) {
            const opt = deptSelect.options[i];
            const code = (opt.getAttribute('data-code') || '').trim().toLowerCase();
            const cc = (opt.getAttribute('data-cost-center') || '').trim().toLowerCase();
            if ((code && code === clean) || (cc && cc === clean)) {
                if (deptSelect.selectedIndex !== i) {
                    deptSelect.selectedIndex = i;
                    if (typeof updateDepartmentDetails === 'function') updateDepartmentDetails();
                }
                syncOrganizationBadgeFromDept();
                return;
            }
        }
    }

    function syncDepartmentFromOrgSearch(typedName) {
        const deptSelect = document.getElementById('department_select');
        if (!deptSelect) return;
        const clean = (typedName || '').trim().toLowerCase();
        if (!clean) return;
        for (let i = 0; i < deptSelect.options.length; i++) {
            const opt = deptSelect.options[i];
            const dName = (opt.getAttribute('data-name') || '').trim().toLowerCase();
            if (dName && dName === clean) {
                if (deptSelect.selectedIndex !== i) {
                    deptSelect.selectedIndex = i;
                    if (typeof updateDepartmentDetails === 'function') updateDepartmentDetails();
                }
                const cc = opt.getAttribute('data-cost-center') || opt.getAttribute('data-code') || '';
                const ccMain = document.getElementById('cost_center_input');
                const inlineCc = document.getElementById('pol_inline_cost_center');
                if (cc) {
                    if (ccMain) ccMain.value = cc;
                    if (inlineCc) inlineCc.value = cc;
                }
                return;
            }
        }
    }

    document.addEventListener('click', function(e) {
        const pop = document.getElementById('pol-calendar-popover');
        if (pop && !pop.classList.contains('hidden')) {
            if (!pop.contains(e.target) && !e.target.closest('.pol-date-btn')) {
                pop.classList.add('hidden');
            }
        }
        const vMenu = document.getElementById('pol_vtype_menu');
        if (vMenu && !vMenu.classList.contains('hidden')) {
            if (!vMenu.contains(e.target) && !e.target.closest('#pol_vtype_header_btn')) {
                vMenu.classList.add('hidden');
            }
        }
        const accPop = document.getElementById('pol-acc-popover');
        if (accPop && !accPop.classList.contains('hidden')) {
            if (!accPop.contains(e.target) && !e.target.closest('[onclick*="openPolAccPopover"]')) {
                accPop.classList.add('hidden');
            }
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('company_select')?.addEventListener('change', () => setTimeout(syncPolMode, 30));
        document.getElementById('company_vendor_no')?.addEventListener('input', syncPolHeaderMirrors);
        document.getElementById('company_vendor_type')?.addEventListener('change', syncPolHeaderMirrors);
        document.getElementById('company_ntn')?.addEventListener('input', syncPolHeaderMirrors);

        const billNoMain = document.querySelector('input[name="bill_number"]');
        const inlineBill = document.getElementById('pol_inline_bill_no');
        if (billNoMain && inlineBill) {
            billNoMain.addEventListener('input', () => { inlineBill.value = billNoMain.value; });
            inlineBill.addEventListener('input', () => { billNoMain.value = inlineBill.value; });
        }

        const ccMain = document.getElementById('cost_center_input');
        const inlineCc = document.getElementById('pol_inline_cost_center');
        if (ccMain && inlineCc) {
            ccMain.addEventListener('input', function() {
                inlineCc.value = this.value;
                syncDepartmentFromCostCenter(this.value);
            });
            inlineCc.addEventListener('input', function() {
                ccMain.value = this.value;
                syncDepartmentFromCostCenter(this.value);
            });
        }

        document.getElementById('pol_inline_org_name')?.addEventListener('input', function() {
            syncDepartmentFromOrgSearch(this.value);
        });

        document.getElementById('department_select')?.addEventListener('change', syncOrganizationBadgeFromDept);
        document.querySelector('input[name="invoice_date"]')?.addEventListener('change', updatePolPeriodBanner);

        syncPolMode();
        syncOrganizationBadgeFromDept();
    });
</script>
