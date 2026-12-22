@php
    $initialChequeAmount = old('cheque_amount', isset($bill) ? $bill->cheque_amount : '');
@endphp

<!-- Account Head One-Bill Limit Exceeded Non-Blocking Warning -->
<div id="bill-limit-warning-box" class="hidden mt-2.5 rounded-xl border-2 border-red-400 bg-red-50 px-3 py-2.5 text-xs text-red-900 shadow-xs">
    <div class="flex items-start gap-2.5">
        <span class="w-7 h-7 rounded-lg bg-red-600 text-white inline-flex items-center justify-center text-sm shrink-0 mt-0.5">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </span>
        <div class="min-w-0 flex-1">
            <div class="font-extrabold text-red-700 text-[12.5px] leading-tight">BILL LIMIT EXCEEDED!</div>
            <div id="bill-limit-warning-msg" class="text-[11.5px] font-semibold text-red-800 mt-0.5 leading-snug">
                The entered bill amount exceeds the allowed maximum one bill limit for this Account Head. Saving is still permitted.
            </div>
        </div>
    </div>
</div>

<!-- Optional Department Commission (Calculated Separately; Never Added to Invoice Total) -->
<div id="commission-preview-box" class="hidden mt-2.5 rounded-xl border border-[#9DC0EC] bg-[#F5F8FE] px-3 py-2.5 text-xs">
    <div class="flex flex-wrap items-center justify-between gap-2 pb-2 mb-2 border-b border-[#D5E5F7]">
        <div class="flex items-center gap-2 font-extrabold text-[#0B2863]">
            <span class="w-6 h-6 rounded-md bg-[#0866D9] text-white inline-flex items-center justify-center text-[11px]">
                <i class="fa-solid fa-coins"></i>
            </span>
            <span>Commission (Calculated)</span>
        </div>
        <span id="comm-status-pill" class="px-2 py-0.5 rounded-full text-[10.5px] font-bold bg-blue-100 text-[#0052B4]">
            Auto
        </span>
    </div>

    <div id="comm-cheque-input-wrap" class="hidden mb-2">
        <label class="block text-[11px] font-bold text-[#0B2863] mb-1" for="bill_cheque_amount_input">
            Cheque Amount (Rs.) <span class="text-[10px] font-medium text-slate-500">(Optional &ndash; Leave blank if pending)</span>
        </label>
        <input type="number"
               step="0.01"
               min="0"
               name="cheque_amount"
               id="bill_cheque_amount_input"
               value="{{ $initialChequeAmount }}"
               oninput="if(typeof calcTotals === 'function') calcTotals();"
               placeholder="Enter Cheque Amount to compute commission..."
               class="w-full h-8 px-2.5 rounded-lg border border-[#9DC0EC] bg-white text-xs font-bold text-[#0B2863] focus:outline-none">
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-[11.5px]">
        <div>
            <span class="text-slate-500 font-semibold block">Commission Basis</span>
            <strong id="comm-basis-display" class="text-[#0B2863]">Bill Amount</strong>
        </div>
        <div>
            <span class="text-slate-500 font-semibold block">Configured Rate</span>
            <strong id="comm-rate-display" class="text-[#0B2863]">0%</strong>
        </div>
        <div class="col-span-2 sm:col-span-1">
            <span class="text-slate-500 font-semibold block">Commission Amount</span>
            <strong id="comm-amount-display" class="text-[#0866D9] text-[13px] font-extrabold">Rs. 0.00</strong>
        </div>
    </div>
</div>

<script>
    window.erpEvalCommissionAndLimit = function (netBill) {
        const deptSel = document.getElementById('department_select');
        const headSel = document.getElementById('budget_head_select');
        const deptOpt = deptSel?.options[deptSel.selectedIndex];
        const headOpt = headSel?.options[headSel.selectedIndex];

        // 1. Account Head One-Bill Limit Validation (Non-blocking warning!)
        const warnBox = document.getElementById('bill-limit-warning-box');
        const warnMsg = document.getElementById('bill-limit-warning-msg');
        const limitRaw = headOpt && headOpt.value ? headOpt.getAttribute('data-max-bill-limit') : '';
        const billLimit = parseFloat(limitRaw || '0') || 0;

        if (warnBox && warnMsg) {
            if (billLimit > 0 && netBill > billLimit) {
                warnMsg.textContent = `The bill amount (Rs. ${Number(netBill).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}) is greater than the allowed one bill limit (Rs. ${billLimit.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}) for this account head.`;
                warnBox.classList.remove('hidden');
            } else {
                warnBox.classList.add('hidden');
            }
        }

        // 2. Optional Department-Wise Commission Calculation
        const commBox = document.getElementById('commission-preview-box');
        const chequeWrap = document.getElementById('comm-cheque-input-wrap');
        const chequeIn = document.getElementById('bill_cheque_amount_input');
        const basisEl = document.getElementById('comm-basis-display');
        const rateEl = document.getElementById('comm-rate-display');
        const amtEl = document.getElementById('comm-amount-display');
        const pillEl = document.getElementById('comm-status-pill');

        if (!commBox || !deptOpt || !deptOpt.value) {
            commBox?.classList.add('hidden');
            return;
        }

        const commEnabled = deptOpt.getAttribute('data-comm-applicable') === '1';
        if (!commEnabled) {
            commBox.classList.add('hidden');
            return;
        }

        const commType = deptOpt.getAttribute('data-comm-type') || 'percentage';
        const commBasis = deptOpt.getAttribute('data-comm-basis') || 'bill_amount';
        const commRate = parseFloat(deptOpt.getAttribute('data-comm-rate') || '0') || 0;
        const commFixed = parseFloat(deptOpt.getAttribute('data-comm-fixed') || '0') || 0;

        if (commType === 'fixed') {
            if (commFixed <= 0) {
                commBox.classList.add('hidden');
                return;
            }
            commBox.classList.remove('hidden');
            chequeWrap?.classList.add('hidden');
            if (basisEl) basisEl.textContent = 'Fixed Amount';
            if (rateEl) rateEl.textContent = 'Fixed Fee';
            if (amtEl) amtEl.textContent = 'Rs. ' + commFixed.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            if (pillEl) {
                pillEl.textContent = 'Calculated';
                pillEl.className = 'px-2 py-0.5 rounded-full text-[10.5px] font-bold bg-emerald-100 text-emerald-800';
            }
            return;
        }

        if (commRate <= 0) {
            commBox.classList.add('hidden');
            return;
        }

        commBox.classList.remove('hidden');
        if (rateEl) rateEl.textContent = commRate.toFixed(2) + '%';

        if (commBasis === 'cheque_amount') {
            chequeWrap?.classList.remove('hidden');
            if (basisEl) basisEl.textContent = 'Cheque Amount';
            const chequeAmt = parseFloat(chequeIn?.value || '0') || 0;
            if (chequeAmt <= 0) {
                if (amtEl) amtEl.textContent = 'Pending / Not Calculated';
                if (pillEl) {
                    pillEl.textContent = 'Pending Cheque Amount';
                    pillEl.className = 'px-2 py-0.5 rounded-full text-[10.5px] font-bold bg-amber-100 text-amber-800';
                }
            } else {
                const cAmt = (chequeAmt * commRate) / 100;
                if (amtEl) amtEl.textContent = 'Rs. ' + cAmt.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                if (pillEl) {
                    pillEl.textContent = 'Calculated';
                    pillEl.className = 'px-2 py-0.5 rounded-full text-[10.5px] font-bold bg-emerald-100 text-emerald-800';
                }
            }
        } else {
            chequeWrap?.classList.add('hidden');
            if (basisEl) basisEl.textContent = 'Bill Amount';
            const cAmt = (netBill * commRate) / 100;
            if (amtEl) amtEl.textContent = 'Rs. ' + cAmt.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            if (pillEl) {
                pillEl.textContent = 'Calculated';
                pillEl.className = 'px-2 py-0.5 rounded-full text-[10.5px] font-bold bg-emerald-100 text-emerald-800';
            }
        }
    };
</script>
