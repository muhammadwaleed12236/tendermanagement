<style>
    .pol-col { display: none; }
    body.pol-mode-active .pol-col { display: table-cell; }
    body.pol-mode-active .non-pol-hint { display: none; }
    body.pol-mode-active #items-table { min-width: 1280px !important; }
    body.pol-mode-active #pol-mode-banner {
        background: #ecfeff !important;
        border: 1.5px solid #22d3ee !important;
        color: #164e63 !important;
    }
    body.pol-mode-active #pol-mode-banner a {
        background: #0e7490 !important;
        color: #ffffff !important;
        border: 1px solid #0891b2 !important;
    }
    body.pol-mode-active #pol-mode-banner a:hover {
        background: #155e75 !important;
    }
    body.pol-mode-active th.pol-col {
        background: #ecfeff !important;
        color: #164e63 !important;
        white-space: nowrap;
    }
    body.pol-mode-active .pol-extras-grid {
        display: flex !important;
        gap: 4px !important;
        width: 196px !important;
    }
    body.pol-mode-active .pol-oil-amt,
    body.pol-mode-active .pol-brake-amt,
    body.pol-mode-active .pol-acc-amt {
        flex: 1 1 0 !important;
        min-width: 0 !important;
        width: 60px !important;
        padding: 4px 5px !important;
    }
    body.pol-mode-active .item-price {
        min-width: 96px;
    }
    .pol-frozen-warn {
        font-size: 10px;
        font-weight: 700;
        color: #b91c1c;
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 6px;
        padding: 2px 6px;
        margin-top: 3px;
        display: inline-block;
    }
    .pol-rate-pill {
        font-size: 10px;
        font-weight: 700;
        color: #065f46;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        border-radius: 6px;
        padding: 2px 6px;
        margin-top: 3px;
        display: inline-block;
    }
</style>

<script>
    const fuelLookupUrl = @json(route('fuel-rates.lookup'));
    let prevNonPolTaxState = null;

    function isAlMehranCompanySelected() {
        const select = document.getElementById('company_select');
        if (!select) return false;
        const opt = select.options[select.selectedIndex];
        if (!opt) return false;
        const tplKey = (opt.getAttribute('data-template-key') || '').toLowerCase();
        const coName = (opt.getAttribute('data-name') || opt.textContent || '').toLowerCase();
        return tplKey === 'al_mehran_gasoline' || (coName.includes('mehran') && coName.includes('gasoline'));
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
        const banner = document.getElementById('pol-mode-banner');
        if (banner) banner.classList.toggle('hidden', !polActive);

        document.querySelectorAll('#items-body .item-qty').forEach(el => {
            el.step = polActive ? '0.001' : '0.01';
            el.min = polActive ? '0.001' : '0.01';
        });

        applyTaxLockForPol(polActive);
        updatePolPeriodBanner();

        if (polActive) {
            document.querySelectorAll('#items-body .item-row').forEach(row => {
                syncPolItemDescription(row);
            });
        }
    }

    function updatePolPeriodBanner() {
        const labelEl = document.getElementById('pol_period_label');
        if (!labelEl) return;

        const dates = [];
        document.querySelectorAll('#items-body .pol-date-input').forEach(inp => {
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
        const parseYm = (dStr) => {
            const dt = new Date(dStr + 'T00:00:00');
            return dt.toLocaleString('en-US', { month: 'long' }) + '-' + dt.getFullYear();
        };
        const firstLabel = parseYm(dates[0]);
        const lastLabel = parseYm(dates[dates.length - 1]);
        labelEl.textContent = firstLabel === lastLabel
            ? `Bill for the Month of ${firstLabel}`
            : `Bill for the Month of ${firstLabel} to ${lastLabel}`;
    }

    async function lookupFuelRateForRow(dateInput) {
        const tr = dateInput.closest('tr');
        const dateVal = dateInput.value;
        const statusEl = tr.querySelector('.pol-rate-status');
        if (statusEl) statusEl.innerHTML = '';
        updatePolPeriodBanner();

        if (!dateVal) return;

        try {
            const res = await fetch(`${fuelLookupUrl}?date=${encodeURIComponent(dateVal)}`, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            const premierEl = tr.querySelector('.pol-premier-rate');
            const dieselEl = tr.querySelector('.pol-diesel-rate');

            if (!data.valid || data.frozen) {
                dateInput.classList.add('border-rose-500', 'bg-rose-50', 'text-rose-800');
                if (premierEl) premierEl.value = '';
                if (dieselEl) dieselEl.value = '';
                const priceEl = tr.querySelector('.item-price');
                if (priceEl) {
                    priceEl.value = '0';
                    calcRow(priceEl);
                }
                syncPolItemDescription(tr);
                if (statusEl) {
                    statusEl.innerHTML = `<span class="pol-frozen-warn">${escapeHtml(data.reason || 'Frozen Weekend/Holiday')}</span>`;
                }
                return;
            }

            dateInput.classList.remove('border-rose-500', 'bg-rose-50', 'text-rose-800');
            if (premierEl && data.premier_rate !== null) premierEl.value = Number(data.premier_rate).toFixed(2);
            if (dieselEl && data.diesel_rate !== null) dieselEl.value = Number(data.diesel_rate).toFixed(2);

            applyFuelTypeRateToRow(tr);
            if (statusEl) {
                statusEl.innerHTML = `<span class="pol-rate-pill">Auto: P ${Number(data.premier_rate || 0).toFixed(2)} | D ${Number(data.diesel_rate || 0).toFixed(2)}</span>`;
            }
        } catch (e) {
            console.error('Fuel rate lookup failed', e);
        }
    }

    function applyFuelTypeRateToRow(tr) {
        const fuelSel = tr.querySelector('.pol-fuel-select');
        const priceEl = tr.querySelector('.item-price');
        const premierEl = tr.querySelector('.pol-premier-rate');
        const dieselEl = tr.querySelector('.pol-diesel-rate');
        if (!fuelSel || !priceEl) return;

        const chosenFuel = fuelSel.value || 'Premier';
        const pRate = parseFloat(premierEl?.value);
        const dRate = parseFloat(dieselEl?.value);
        if (chosenFuel === 'Diesel' && !isNaN(dRate) && dRate > 0) {
            priceEl.value = dRate.toFixed(2);
        } else if (!isNaN(pRate) && pRate > 0) {
            priceEl.value = pRate.toFixed(2);
        }

        syncPolItemDescription(tr);
        calcRow(priceEl);
    }

    function syncPolItemDescription(tr) {
        if (!isAlMehranCompanySelected()) return;
        const nameInput = tr.querySelector('input[name*="[item_name]"]');
        const vType = tr.querySelector('.pol-vehicle-type')?.value || 'Vehicle #.';
        const vNo = (tr.querySelector('.pol-vehicle-no')?.value || '').trim();
        const fuel = tr.querySelector('.pol-fuel-select')?.value || 'Premier';
        const dt = tr.querySelector('.pol-date-input')?.value || '';

        if (nameInput && !nameInput.dataset.manualPolEdit) {
            const labelParts = [vType];
            if (vNo) labelParts.push(vNo);
            labelParts.push(`(${fuel}${dt ? ' - ' + dt : ''})`);
            nameInput.value = labelParts.join(' ');
        }

        const unitInput = tr.querySelector('.item-unit') || tr.querySelector('.unit-select');
        if (unitInput && unitInput.tagName === 'INPUT' && (!unitInput.value || unitInput.value === 'Nos')) {
            unitInput.value = 'Ltrs';
        }
    }

    // Extend row and total math safely to support POL Oil / Brake Oil / Accessories
    const _baseCalcRow = typeof calcRow === 'function' ? calcRow : null;
    window.calcRow = function(input) {
        const tr = input.closest('tr');
        if (!tr) return;
        const qty = parseFloat(tr.querySelector('.item-qty')?.value) || 0;
        const price = parseFloat(tr.querySelector('.item-price')?.value) || 0;
        const oil = parseFloat(tr.querySelector('.pol-oil-amt')?.value) || 0;
        const brakeOil = parseFloat(tr.querySelector('.pol-brake-amt')?.value) || 0;
        const acc = parseFloat(tr.querySelector('.pol-acc-amt')?.value) || 0;
        const total = (qty * price) + oil + brakeOil + acc;
        const totEl = tr.querySelector('.row-total');
        if (totEl) {
            totEl.textContent = total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
        calcTotals();
    };

    window.calcTotals = function() {
        let gross = 0;
        document.querySelectorAll('#items-body .item-row').forEach(tr => {
            const qty = parseFloat(tr.querySelector('.item-qty')?.value) || 0;
            const price = parseFloat(tr.querySelector('.item-price')?.value) || 0;
            const oil = parseFloat(tr.querySelector('.pol-oil-amt')?.value) || 0;
            const brakeOil = parseFloat(tr.querySelector('.pol-brake-amt')?.value) || 0;
            const acc = parseFloat(tr.querySelector('.pol-acc-amt')?.value) || 0;
            gross += (qty * price) + oil + brakeOil + acc;
        });
        currentGross = gross;

        let gstAmount = 0;
        const gstRateInput = document.getElementById('gst_rate');
        const gstAmountInput = document.getElementById('gst_amount');
        if (isAlMehranCompanySelected()) {
            gstRateInput.value = '0';
            gstAmountInput.value = '0.00';
            gstAmount = 0;
        } else if (lastGstSource === 'amount') {
            gstAmount = parseFloat(gstAmountInput.value) || 0;
            if (gross > 0 && document.activeElement === gstAmountInput) {
                gstRateInput.value = ((gstAmount / gross) * 100).toFixed(2);
            }
        } else {
            const gstRate = parseFloat(gstRateInput.value) || 0;
            gstAmount = (gross * gstRate) / 100;
            if (document.activeElement !== gstAmountInput) {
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
            const dedRate = parseFloat(dedRateInput.value) || 0;
            deduction = (gross * dedRate) / 100;
            if (document.activeElement !== dedAmountInput) {
                dedAmountInput.value = deduction.toFixed(2);
            }
        } else {
            deduction = parseFloat(dedAmountInput.value) || 0;
            if (gross > 0 && document.activeElement === dedAmountInput) {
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

        if (typeof checkBudgetCompliance === 'function') {
            checkBudgetCompliance(net);
        }
    };

    function syncOrganizationBadgeFromDept() {
        const deptSelect = document.getElementById('department_select');
        const orgEl = document.getElementById('organization_resolved_text');
        if (!deptSelect || !orgEl) return;
        const opt = deptSelect.options[deptSelect.selectedIndex];
        orgEl.textContent = (opt && opt.value) ? (opt.getAttribute('data-cost-center') || opt.getAttribute('data-name') || '—') : 'Select department or enter Cost Centre';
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

    function buildPolCellsHtml(idx) {
        return `
            <td class="p-2.5 pol-col min-w-[148px]">
                <input type="date" name="items[${idx}][item_date]" class="w-full text-[11px] rounded-lg border-slate-200 pol-date-input font-mono" onchange="lookupFuelRateForRow(this)">
                <div class="pol-rate-status"></div>
            </td>
            <td class="p-2.5 pol-col min-w-[175px]">
                <div class="flex flex-col gap-1">
                    <select name="items[${idx}][vehicle_type]" class="w-full text-[11px] rounded-lg border-slate-200 pol-vehicle-type font-semibold" onchange="syncPolItemDescription(this.closest('tr'))">
                        <option value="Vehicle #.">Vehicle #.</option>
                        <option value="Generator">Generator</option>
                        <option value="Motor Cycle">Motor Cycle</option>
                        <option value="CNG">CNG</option>
                        <option value="Different">Different</option>
                    </select>
                    <input type="text" name="items[${idx}][vehicle_no]" placeholder="Vehicle # / Label" class="w-full text-[11px] rounded-lg border-slate-200 pol-vehicle-no font-mono" oninput="syncPolItemDescription(this.closest('tr'))">
                </div>
            </td>
            <td class="p-2.5 pol-col min-w-[185px]">
                <div class="flex flex-col gap-1">
                    <select name="items[${idx}][fuel_type]" class="w-full text-[11px] rounded-lg border-slate-200 pol-fuel-select font-bold" onchange="applyFuelTypeRateToRow(this.closest('tr'))">
                        <option value="Premier">Premier</option>
                        <option value="Diesel">Diesel</option>
                    </select>
                    <div class="grid grid-cols-2 gap-1">
                        <input type="number" step="0.01" min="0" name="items[${idx}][premier_rate]" placeholder="Prem." class="w-full text-[10px] rounded border-slate-200 pol-premier-rate font-mono" oninput="applyFuelTypeRateToRow(this.closest('tr'))">
                        <input type="number" step="0.01" min="0" name="items[${idx}][diesel_rate]" placeholder="Dies." class="w-full text-[10px] rounded border-slate-200 pol-diesel-rate font-mono" oninput="applyFuelTypeRateToRow(this.closest('tr'))">
                    </div>
                </div>
            </td>
            <td class="p-2.5 pol-col min-w-[210px]">
                <div class="pol-extras-grid">
                    <input type="number" step="0.01" min="0" name="items[${idx}][oil_amount]" placeholder="Oil" class="w-full text-[10px] rounded border-slate-200 pol-oil-amt font-mono" oninput="calcRow(this)">
                    <input type="number" step="0.01" min="0" name="items[${idx}][brake_oil_amount]" placeholder="Brake" class="w-full text-[10px] rounded border-slate-200 pol-brake-amt font-mono" oninput="calcRow(this)">
                    <input type="number" step="0.01" min="0" name="items[${idx}][accessories_amount]" placeholder="Acc." class="w-full text-[10px] rounded border-slate-200 pol-acc-amt font-mono" oninput="calcRow(this)">
                </div>
            </td>
        `;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const companySelect = document.getElementById('company_select');
        if (companySelect) {
            companySelect.addEventListener('change', syncPolMode);
        }

        const costCenterInput = document.getElementById('cost_center_input');
        if (costCenterInput) {
            costCenterInput.addEventListener('input', function() {
                syncDepartmentFromCostCenter(this.value);
            });
        }

        const deptSelect = document.getElementById('department_select');
        if (deptSelect) {
            deptSelect.addEventListener('change', syncOrganizationBadgeFromDept);
        }

        const invDateInput = document.querySelector('input[name="invoice_date"]');
        if (invDateInput) {
            invDateInput.addEventListener('change', updatePolPeriodBanner);
        }

        syncPolMode();
        syncOrganizationBadgeFromDept();
    });
</script>
