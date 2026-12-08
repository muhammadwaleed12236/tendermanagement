<style>
    body.pol-mode-active #non-pol-items-wrap,
    body.pol-mode-active #quick-paste-panel,
    body.pol-mode-active #toggle-paste-btn {
        display: none !important;
    }
    body.pol-mode-active #pol-sheet-wrap {
        display: block !important;
    }
    .pol-col { display: none; }

    .pol-inline-header-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
        align-items: center;
    }
    @media (min-width: 768px) {
        .pol-inline-header-grid {
            grid-template-columns: 200px 230px minmax(260px, 1fr);
        }
    }
    .pol-cal-popover-box {
        position: fixed;
        z-index: 9999;
        width: 272px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        box-shadow: 0 18px 36px rgba(15, 23, 42, 0.22);
        padding: 12px;
        font-size: 12px;
        user-select: none;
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
        min-width: 84px !important;
    }
    .pol-fuel-select,
    #pol-sheet-wrap select,
    #company_select,
    #company_vendor_type {
        appearance: auto !important;
        -webkit-appearance: auto !important;
        background-image: none !important;
        padding-right: 20px !important;
    }
    .pol-rate-input {
        min-width: 84px !important;
    }
    .pol-premier-input,
    .pol-diesel-input {
        min-width: 78px !important;
        padding: 5px 6px !important;
    }
    .pol-rate-input-cyan {
        border: 1.5px solid #22d3ee !important;
        box-shadow: 0 0 0 3px rgba(34, 211, 238, 0.16) !important;
        background: #f0fdff !important;
        color: #0e7490 !important;
    }
    .pol-cal-day {
        position: relative;
        height: 28px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all .12s ease;
    }
    .pol-cal-day.valid {
        color: #1e293b;
        cursor: pointer;
    }
    .pol-cal-day.valid:hover {
        background: #dbeafe;
        color: #1d4ed8;
    }
    .pol-cal-day.selected {
        background: #2563eb !important;
        color: #ffffff !important;
    }
    .pol-cal-day.frozen {
        background: #e2e8f0;
        color: #64748b;
        cursor: not-allowed;
        background-image: linear-gradient(-35deg, transparent 46%, #94a3b8 48%, #94a3b8 52%, transparent 54%);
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

<script>
    const fuelLookupUrl = @json(route('fuel-rates.lookup'));
    let prevNonPolTaxState = null;
    let polRowSeq = 0;
    const polMonthCache = {};
    let activeCalDateInput = null;
    let activeCalYear = new Date().getFullYear();
    let activeCalMonth = new Date().getMonth(); // 0-indexed

    function isAlMehranCompanySelected() {
        const select = document.getElementById('company_select');
        if (!select) return false;
        const opt = select.options[select.selectedIndex];
        if (!opt) return false;
        const tplKey = (opt.getAttribute('data-template-key') || '').toLowerCase();
        const coName = (opt.getAttribute('data-name') || opt.textContent || '').toLowerCase();
        return tplKey === 'al_mehran_gasoline' || (coName.includes('mehran') && coName.includes('gasoline'));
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
        const vNo = document.getElementById('company_vendor_no')?.value || '30394476';
        const vType = document.getElementById('company_vendor_type')?.value || 'AGPR';
        const ntn = document.getElementById('company_ntn')?.value || '1423507-2';
        const billNoEl = document.querySelector('input[name="bill_number"]');
        const ccInput = document.getElementById('cost_center_input');
        const orgResolved = document.getElementById('organization_resolved_text')?.textContent || '';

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
        if (inlineOrg) inlineOrg.value = (orgResolved && orgResolved !== 'Select department or enter Cost Centre') ? orgResolved : '';
    }

    function applyTaxLockForPol(polActive) {
        const taxTypeEl = document.getElementById('tax_type_select');
        const gstRateEl = document.getElementById('gst_rate');
        const gstAmtEl = document.getElementById('gst_amount');
        const dedRateEl = document.getElementById('deduction_rate');
        const dedAmtEl = document.getElementById('tax_deduction');
        const taxLockBanner = document.getElementById('pol-tax-lock-badge');

        if (!gstRateEl || !gstAmtEl) return;

        const taxCard = gstRateEl.closest('.rounded-xl');
        const dedCard = dedAmtEl ? dedAmtEl.closest('.rounded-xl') : null;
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
            if (taxLockBanner) taxLockBanner.classList.remove('hidden');
            if (taxCard) taxCard.classList.add('opacity-60', 'pointer-events-none');
            if (dedCard) dedCard.classList.add('opacity-60', 'pointer-events-none');
        } else {
            if (taxLockBanner) taxLockBanner.classList.add('hidden');
            if (taxCard) taxCard.classList.remove('opacity-60', 'pointer-events-none');
            if (dedCard) dedCard.classList.remove('opacity-60', 'pointer-events-none');
            if (prevNonPolTaxState) {
                if (taxTypeEl) taxTypeEl.value = prevNonPolTaxState.taxType;
                gstRateEl.value = prevNonPolTaxState.gstRate;
                if (dedRateEl) dedRateEl.value = prevNonPolTaxState.dedRate;
                if (dedAmtEl) dedAmtEl.value = prevNonPolTaxState.dedAmt;
                prevNonPolTaxState = null;
            }
        }
        calcTotals();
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
            const globalSel = document.getElementById('pol_global_vehicle_type');
            if (globalSel && firstVt) globalSel.value = firstVt;
        } else {
            addPolRow({ item_date: '', amount: '', auto_fetched: false });
        }
        recalcPolTableTotals();
    }

    function formatIsoToDmyShort(iso) {
        if (!iso || !/^\d{4}-\d{2}-\d{2}$/.test(iso)) return 'Select Date';
        const [y, m, d] = iso.split('-');
        return `${d}-${m}-${y.slice(2)}`;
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
        tr.className = 'pol-item-row hover:bg-slate-50/70 transition';
        tr.innerHTML = `
            <td class="p-2 border-r border-slate-200 text-center relative">
                <input type="hidden" name="items[${idx}][item_date]" value="${escapeHtml(isoDate)}" class="pol-date-iso">
                <input type="hidden" name="items[${idx}][item_name]" value="${escapeHtml(data.item_name || '')}" class="pol-desc-hidden">
                <input type="hidden" name="items[${idx}][unit]" value="Ltrs">
                <input type="hidden" name="items[${idx}][vehicle_type]" value="${escapeHtml(vt)}" class="pol-vtype-hidden">
                <button type="button" onclick="openPolCalendar(this)" class="w-full px-2.5 py-1.5 rounded-md border ${isoDate ? 'border-blue-500 bg-blue-50/50 text-slate-900' : 'border-slate-300 bg-white text-slate-500'} font-mono text-xs font-bold hover:border-blue-600 transition text-center pol-date-btn">
                    ${formatIsoToDmyShort(isoDate)}
                </button>
                <div class="pol-date-warn text-[10px] text-rose-600 font-bold mt-0.5 hidden"></div>
            </td>
            <td class="p-2 border-r border-slate-200">
                <input type="text" name="items[${idx}][vehicle_no]" value="${escapeHtml(vNo)}" oninput="syncPolRowDescription(this.closest('tr'))" placeholder="${escapeHtml(vt)}" class="w-full rounded-md border-slate-300 text-xs font-mono py-1.5 px-2 text-center pol-vno-input">
            </td>
            <td class="p-2 border-r border-slate-200">
                <input type="number" step="0.01" min="0" value="${amount}" oninput="onPolAmountOrRateChange(this.closest('tr'), 'amount')" placeholder="-" class="w-full rounded-md border-slate-300 text-xs font-mono font-bold py-1.5 px-2 text-center pol-fuel-amt-input">
            </td>
            <td class="p-2 border-r border-slate-200">
                <div class="flex items-center justify-center gap-1">
                    <input type="number" step="0.001" min="0" name="items[${idx}][quantity]" value="${qty}" oninput="onPolQtyDirectChange(this.closest('tr'))" placeholder="0.000" class="w-20 rounded-md border-slate-300 text-xs font-mono font-bold py-1.5 px-1.5 text-center pol-qty-input">
                    <span class="text-[11px] font-semibold text-slate-600">Ltrs.</span>
                </div>
            </td>
            <td class="p-2 border-r border-slate-200 text-center">
                <div class="relative inline-flex flex-col items-center gap-1 w-full">
                    <div class="flex items-center gap-1 w-full justify-center">
                        <input type="number" step="0.01" min="0" name="items[${idx}][unit_price]" value="${rate}" oninput="onPolAmountOrRateChange(this.closest('tr'), 'rate')" placeholder="-" class="w-24 rounded-md border-slate-300 text-xs font-mono font-extrabold py-1.5 px-2 text-center pol-rate-input ${activeRateCls}">
                        <span class="pol-auto-badge ${autoFetched ? '' : 'hidden'} px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[9px] font-black uppercase">Auto</span>
                    </div>
                    <select name="items[${idx}][fuel_type]" onchange="onPolFuelSwitch(this.closest('tr'))" class="rounded border-slate-200 bg-slate-50 text-[10px] font-bold text-slate-700 py-0.5 px-1.5 pol-fuel-select">
                        <option value="Premier" ${fuelType === 'Premier' ? 'selected' : ''}>Premier</option>
                        <option value="Diesel" ${fuelType === 'Diesel' ? 'selected' : ''}>Diesel</option>
                    </select>
                </div>
            </td>
            <td class="p-2 border-r border-slate-200">
                <input type="number" step="0.01" min="0" name="items[${idx}][premier_rate]" value="${pRate}" oninput="syncDailyRatesFromInput(this.closest('tr'))" placeholder="-" class="w-full rounded-md border-slate-200 text-xs font-mono py-1.5 px-2 text-center pol-premier-input">
            </td>
            <td class="p-2 border-r border-slate-200">
                <input type="number" step="0.01" min="0" name="items[${idx}][diesel_rate]" value="${dRate}" oninput="syncDailyRatesFromInput(this.closest('tr'))" placeholder="-" class="w-full rounded-md border-slate-200 text-xs font-mono py-1.5 px-2 text-center pol-diesel-input">
            </td>
            <td class="p-2 border-r border-slate-200">
                <input type="number" step="0.01" min="0" name="items[${idx}][oil_amount]" value="${oil}" oninput="recalcPolTableTotals()" placeholder="-" class="w-full rounded-md border-slate-200 text-xs font-mono py-1.5 px-1.5 text-center pol-oil-input">
            </td>
            <td class="p-2 border-r border-slate-200">
                <input type="number" step="0.01" min="0" name="items[${idx}][brake_oil_amount]" value="${brake}" oninput="recalcPolTableTotals()" placeholder="-" class="w-full rounded-md border-slate-200 text-xs font-mono py-1.5 px-1.5 text-center pol-brake-input">
            </td>
            <td class="p-2 border-r border-slate-200">
                <input type="number" step="0.01" min="0" name="items[${idx}][accessories_amount]" value="${acc}" oninput="recalcPolTableTotals()" placeholder="-" class="w-full rounded-md border-slate-200 text-xs font-mono py-1.5 px-2 text-center pol-acc-input">
            </td>
            <td class="p-2 text-center">
                <button type="button" onclick="removePolRow(this)" class="text-slate-400 hover:text-rose-600 font-black text-base leading-none">&times;</button>
            </td>
        `;
        tbody.appendChild(tr);
        syncPolRowDescription(tr);
        toggleInactivePanelInputs(isAlMehranCompanySelected());
        recalcPolTableTotals();
    }

    function removePolRow(btn) {
        const tbody = document.getElementById('pol-items-body');
        if (!tbody) return;
        const rows = tbody.querySelectorAll('tr.pol-item-row');
        if (rows.length <= 1) return;
        btn.closest('tr').remove();
        updatePolPeriodBanner();
        recalcPolTableTotals();
    }

    function applyGlobalPolVehicleType(val) {
        document.querySelectorAll('#pol-items-body tr.pol-item-row').forEach(tr => {
            const hidden = tr.querySelector('.pol-vtype-hidden');
            const vNoInput = tr.querySelector('.pol-vno-input');
            if (hidden) hidden.value = val;
            if (vNoInput) vNoInput.placeholder = val;
            syncPolRowDescription(tr);
        });
    }

    function syncPolRowDescription(tr) {
        const vt = tr.querySelector('.pol-vtype-hidden')?.value || 'Vehicle #.';
        const vNo = (tr.querySelector('.pol-vno-input')?.value || '').trim();
        const fuel = tr.querySelector('.pol-fuel-select')?.value || 'Premier';
        const dt = tr.querySelector('.pol-date-iso')?.value || '';
        const desc = [vt, vNo, `(${fuel}${dt ? ' - ' + dt : ''})`].filter(Boolean).join(' ');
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
        const fuel = tr.querySelector('.pol-fuel-select')?.value || 'Premier';
        const pRate = parseFloat(tr.querySelector('.pol-premier-input')?.value);
        const dRate = parseFloat(tr.querySelector('.pol-diesel-input')?.value);
        const rateEl = tr.querySelector('.pol-rate-input');
        if (rateEl) {
            if (fuel === 'Diesel' && !isNaN(dRate) && dRate > 0) rateEl.value = dRate.toFixed(2);
            else if (!isNaN(pRate) && pRate > 0) rateEl.value = pRate.toFixed(2);
        }
        syncPolRowDescription(tr);
        onPolAmountOrRateChange(tr);
    }

    function syncDailyRatesFromInput(tr) {
        onPolFuelSwitch(tr);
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
            const effAmt = amt > 0 ? amt : (qty * rate);
            sumAmt += effAmt;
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

        if (cAmt) cAmt.textContent = fmtDash(sumAmt, '/-');
        if (cQty) cQty.textContent = sumQty.toFixed(3) + ' Ltrs.';
        if (cOil) cOil.textContent = fmtDash(sumOil);
        if (cBrake) cBrake.textContent = fmtDash(sumBrake);
        if (cAcc) cAcc.textContent = fmtDash(sumAcc);

        if (isAlMehranCompanySelected() && typeof calcTotals === 'function') {
            calcTotals();
        }
    }

    // Override calcTotals safely to read POL table when POL mode active, else #items-body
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
        currentGross = gross;

        let gstAmount = 0;
        const gstRateInput = document.getElementById('gst_rate');
        const gstAmountInput = document.getElementById('gst_amount');
        if (isAlMehranCompanySelected()) {
            if (gstRateInput) gstRateInput.value = '0';
            if (gstAmountInput) gstAmountInput.value = '0.00';
            gstAmount = 0;
        } else if (lastGstSource === 'amount') {
            gstAmount = parseFloat(gstAmountInput?.value) || 0;
            if (gross > 0 && document.activeElement === gstAmountInput) {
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
        } else if (lastDeductionSource === 'rate') {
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
        pop.style.left = Math.min(window.innerWidth - 284, Math.max(12, rect.left)) + 'px';
        if (rect.bottom + 285 > window.innerHeight && rect.top > 290) {
            pop.style.top = Math.max(12, rect.top - 282) + 'px';
        } else {
            pop.style.top = Math.max(12, Math.min(window.innerHeight - 290, rect.bottom + 6)) + 'px';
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

        const startDow = dtFirst.getDay();
        const daysInMonth = new Date(activeCalYear, activeCalMonth + 1, 0).getDate();
        const selectedIso = activeCalDateInput?.value || '';

        let html = '';
        for (let i = 0; i < startDow; i++) {
            html += `<div class="pol-cal-day text-slate-300"></div>`;
        }

        const lockSvg = `<svg class="pol-cal-lock" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>`;

        for (let d = 1; d <= daysInMonth; d++) {
            const iso = `${ym}-${String(d).padStart(2, '0')}`;
            const dow = new Date(activeCalYear, activeCalMonth, d).getDay();
            const isWeekend = (dow === 0 || dow === 6);
            const rec = monthMap[iso] || null;
            const isHoliday = rec && !!rec.is_holiday;
            const frozen = isWeekend || isHoliday;
            const isSel = selectedIso === iso;

            if (frozen) {
                html += `<div class="pol-cal-day frozen" title="${isHoliday ? 'Holiday (Frozen)' : 'Weekend (Frozen)'}">${d}${lockSvg}</div>`;
            } else {
                html += `<button type="button" onclick="selectPolCalendarDate('${iso}')" class="pol-cal-day valid ${isSel ? 'selected' : ''}">${d}</button>`;
            }
        }
        gridEl.innerHTML = html;
    }

    async function selectPolCalendarDate(iso) {
        const pop = document.getElementById('pol-calendar-popover');
        if (pop) pop.classList.add('hidden');
        if (!activeCalDateInput) return;

        const tr = activeCalDateInput.closest('tr');
        activeCalDateInput.value = iso;
        const btn = tr.querySelector('.pol-date-btn');
        if (btn) {
            btn.textContent = formatIsoToDmyShort(iso);
            btn.classList.remove('text-slate-500', 'border-slate-300');
            btn.classList.add('border-blue-500', 'bg-blue-50/50', 'text-slate-900');
        }
        syncPolRowDescription(tr);
        updatePolPeriodBanner();
        await fetchPolDateRate(tr, iso);
    }

    async function fetchPolDateRate(tr, iso) {
        const warnEl = tr.querySelector('.pol-date-warn');
        const rateEl = tr.querySelector('.pol-rate-input');
        const pEl = tr.querySelector('.pol-premier-input');
        const dEl = tr.querySelector('.pol-diesel-input');
        const autoBadge = tr.querySelector('.pol-auto-badge');
        if (warnEl) warnEl.classList.add('hidden');

        try {
            const res = await fetch(`${fuelLookupUrl}?date=${encodeURIComponent(iso)}`, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            if (!data.valid || data.frozen) {
                if (warnEl) {
                    warnEl.textContent = data.reason || 'Frozen Weekend/Holiday';
                    warnEl.classList.remove('hidden');
                }
                if (rateEl) rateEl.classList.remove('pol-rate-input-cyan');
                if (autoBadge) autoBadge.classList.add('hidden');
                return;
            }
            if (pEl) pEl.value = data.premier_rate !== null ? Number(data.premier_rate).toFixed(2) : '';
            if (dEl) dEl.value = data.diesel_rate !== null ? Number(data.diesel_rate).toFixed(2) : '';
            onPolFuelSwitch(tr);
            if (rateEl) rateEl.classList.add('pol-rate-input-cyan');
            if (autoBadge) autoBadge.classList.remove('hidden');
        } catch (e) { console.error('Fuel rate lookup failed', e); }
    }

    function syncOrganizationBadgeFromDept() {
        const deptSelect = document.getElementById('department_select');
        const orgEl = document.getElementById('organization_resolved_text');
        if (!deptSelect || !orgEl) return;
        const opt = deptSelect.options[deptSelect.selectedIndex];
        orgEl.textContent = (opt && opt.value) ? (opt.getAttribute('data-cost-center') || opt.getAttribute('data-name') || '—') : 'Select department or enter Cost Centre';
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
            if (code && code === clean) {
                if (deptSelect.selectedIndex !== i) {
                    deptSelect.selectedIndex = i;
                    if (typeof updateDepartmentDetails === 'function') updateDepartmentDetails();
                }
                syncOrganizationBadgeFromDept();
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

        document.getElementById('department_select')?.addEventListener('change', syncOrganizationBadgeFromDept);
        document.querySelector('input[name="invoice_date"]')?.addEventListener('change', updatePolPeriodBanner);

        syncPolMode();
        syncOrganizationBadgeFromDept();
    });
</script>
