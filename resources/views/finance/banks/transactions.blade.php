<x-app-layout>
    <div class="bnk-shell" x-data="{
        showTxnAmt: false,
        showTrfAmt: false,
        filterOpen: {{ (request('filter_type') || request('filter_account') || request('date_from') || request('date_to')) ? 'true' : 'false' }},
        viewTxn: null,
    }">
        <div class="bnk-container">

            @include('finance.banks.partials.header_tabs', [
                'pageTitle' => 'Bank Accounts & Vaults',
                'pageSubtitle' => 'Record deposits, withdrawals, atomic inter-account transfers & view transaction register',
                'activeTab' => 'transactions',
                'isUnlocked' => $isUnlocked,
                'unlockRemaining' => $unlockRemaining,
            ])

            {{-- TOP CURVED BANNER STRIP --}}
            <div class="bnk-lock-card">
                <div class="bnk-lock-strip">
                    <div class="bnk-tab-group">
                        <div class="bnk-section-tab" style="min-width:260px;">
                            <span class="bnk-tab-ico"><i class="fa-solid fa-right-left"></i></span>
                            <span>Transactions &amp; Funds Transfer</span>
                        </div>
                        <svg class="bnk-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>
                    <div class="bnk-strip-right" style="font-size:12.5px;font-weight:700;color:#0B2863;">
                        <i class="fa-solid fa-shield-halved" style="color:#0052B4;"></i>
                        <span>All transfers execute atomically with running balance integrity</span>
                    </div>
                </div>

                {{-- FORMS GRID (Left Add Transaction | Right Funds Transfer + 4 Today Summary Cards) --}}
                <div style="padding:16px 18px;" class="bnk-split-txn">

                    {{-- LEFT: ADD TRANSACTION CARD --}}
                    <div class="bnk-lock-card" style="border-width:1.5px;">
                        <div class="bnk-lock-strip" style="min-height:42px;">
                            <div class="bnk-tab-group">
                                <div class="bnk-section-tab" style="min-width:185px;font-size:13.5px;">
                                    <span class="bnk-tab-ico" style="width:28px;height:28px;font-size:13px;"><i class="fa-solid fa-file-circle-plus"></i></span>
                                    <span>Add Transaction</span>
                                </div>
                                <svg class="bnk-curved-cap" style="min-height:42px;" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('banks.transactions.store') }}" id="addTxnForm" style="padding:16px;display:flex;flex-direction:column;gap:11px;">
                            @csrf
                            <div class="bnk-form-row">
                                <label class="bnk-form-lbl">Transaction Type <span class="req">*</span></label>
                                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                                    <label style="display:inline-flex;align-items:center;gap:5px;font-size:12px;font-weight:700;color:#15803D;padding:4px 9px;border-radius:999px;background:#DCFCE7;border:1px solid #86EFAC;cursor:pointer;">
                                        <input type="radio" name="txn_type" value="deposit" checked style="accent-color:#16A34A;">
                                        <span>Deposit (Receipt)</span>
                                    </label>
                                    <label style="display:inline-flex;align-items:center;gap:5px;font-size:12px;font-weight:700;color:#991B1B;padding:4px 9px;border-radius:999px;background:#FEE2E2;border:1px solid #FCA5A5;cursor:pointer;">
                                        <input type="radio" name="txn_type" value="withdrawal" style="accent-color:#DC2626;">
                                        <span>Withdrawal (Payment)</span>
                                    </label>
                                </div>
                            </div>

                            <div class="bnk-form-row">
                                <label class="bnk-form-lbl">Account / Vault <span class="req">*</span></label>
                                <select name="bank_account_id" required class="bnk-select">
                                    <option value="">Select Bank Account / Vault</option>
                                    @foreach($activeAccounts as $acc)
                                        <option value="{{ $acc->id }}">{{ $acc->bank_name }} &ndash; {{ $acc->account_title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="bnk-form-row">
                                <label class="bnk-form-lbl">Transaction Date <span class="req">*</span></label>
                                <input type="date" name="transaction_date" value="{{ date('Y-m-d') }}" required class="bnk-input">
                            </div>

                            <div class="bnk-form-row">
                                <label class="bnk-form-lbl">Amount <span class="req">*</span></label>
                                <div style="position:relative;">
                                    <input :type="showTxnAmt ? 'number' : 'password'" step="0.01" min="0.01" name="amount" required placeholder="Enter Amount" class="bnk-input" style="padding-right:36px;">
                                    <button type="button" @click="showTxnAmt = !showTxnAmt" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;color:#475569;cursor:pointer;">
                                        <i class="fa-regular" :class="showTxnAmt ? 'fa-eye' : 'fa-eye-slash'"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="bnk-form-row">
                                <label class="bnk-form-lbl">Reference No.</label>
                                <input type="text" name="reference_no" placeholder="Enter Cheque / Transaction No." class="bnk-input">
                            </div>

                            <div class="bnk-form-row" style="align-items:start;">
                                <label class="bnk-form-lbl" style="padding-top:8px;">Description <span class="req">*</span></label>
                                <textarea name="description" rows="2" required placeholder="Enter Description / Remarks" class="bnk-textarea"></textarea>
                            </div>

                            <div style="display:flex;align-items:center;gap:8px;padding-top:6px;border-top:1px solid #E2E8F0;flex-wrap:wrap;">
                                <button type="submit" class="bnk-btn bnk-btn-green">
                                    <i class="fa-solid fa-floppy-disk"></i><span>Save</span>
                                </button>
                                <button type="button" onclick="document.getElementById('addTxnForm').reset()" class="bnk-btn bnk-btn-outline">
                                    <i class="fa-solid fa-rotate"></i><span>Clear</span>
                                </button>
                                <a href="{{ route('banks.transactions') }}" class="bnk-btn bnk-btn-red-outline">
                                    <i class="fa-solid fa-xmark"></i><span>Cancel</span>
                                </a>
                            </div>
                        </form>
                    </div>

                    {{-- RIGHT STACK: FUNDS TRANSFER + 4 TODAY SUMMARY CARDS --}}
                    <div style="display:flex;flex-direction:column;gap:14px;">
                        <div class="bnk-lock-card" style="border-width:1.5px;">
                            <div class="bnk-lock-strip" style="min-height:42px;">
                                <div class="bnk-tab-group">
                                    <div class="bnk-section-tab" style="min-width:290px;font-size:13.5px;">
                                        <span class="bnk-tab-ico" style="width:28px;height:28px;font-size:13px;"><i class="fa-solid fa-money-bill-transfer"></i></span>
                                        <span>Funds Transfer (Between Accounts / Vaults)</span>
                                    </div>
                                    <svg class="bnk-curved-cap" style="min-height:42px;" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('banks.transfer') }}" style="padding:16px;display:flex;flex-direction:column;gap:12px;">
                                @csrf
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                                    <div>
                                        <label class="bnk-form-lbl" style="display:block;margin-bottom:5px;">From Account / Vault <span style="color:#DC2626;">*</span></label>
                                        <select name="from_account_id" required class="bnk-select">
                                            <option value="">Select Source Account / Vault</option>
                                            @foreach($activeAccounts as $acc)
                                                <option value="{{ $acc->id }}">{{ $acc->bank_name }} &ndash; {{ $acc->account_title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="bnk-form-lbl" style="display:block;margin-bottom:5px;">To Account / Vault <span style="color:#DC2626;">*</span></label>
                                        <select name="to_account_id" required class="bnk-select">
                                            <option value="">Select Destination Account / Vault</option>
                                            @foreach($activeAccounts as $acc)
                                                <option value="{{ $acc->id }}">{{ $acc->bank_name }} &ndash; {{ $acc->account_title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div style="display:grid;grid-template-columns:170px 180px 1fr auto;gap:10px;align-items:end;">
                                    <div>
                                        <label class="bnk-form-lbl" style="display:block;margin-bottom:5px;">Transfer Date <span style="color:#DC2626;">*</span></label>
                                        <input type="date" name="transfer_date" value="{{ date('Y-m-d') }}" required class="bnk-input">
                                    </div>
                                    <div>
                                        <label class="bnk-form-lbl" style="display:block;margin-bottom:5px;">Amount <span style="color:#DC2626;">*</span></label>
                                        <div style="position:relative;">
                                            <input :type="showTrfAmt ? 'number' : 'password'" step="0.01" min="0.01" name="amount" required placeholder="Enter Amount" class="bnk-input" style="padding-right:36px;">
                                            <button type="button" @click="showTrfAmt = !showTrfAmt" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;color:#475569;cursor:pointer;">
                                                <i class="fa-regular" :class="showTrfAmt ? 'fa-eye' : 'fa-eye-slash'"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="bnk-form-lbl" style="display:block;margin-bottom:5px;">Description</label>
                                        <input type="text" name="description" placeholder="Enter Transfer Remarks" class="bnk-input">
                                    </div>
                                    <button type="submit" class="bnk-btn bnk-btn-blue" style="height:38px;">
                                        <i class="fa-solid fa-up-down"></i>
                                        <span>Transfer Funds</span>
                                    </button>
                                </div>
                            </form>
                        </div>

                        {{-- 4 Today Summary Cards --}}
                        <div class="bnk-kpi-4">
                            <div class="bnk-wave-kpi kpi-blue">
                                <div class="bnk-wave-ico"><i class="fa-solid fa-building-columns"></i></div>
                                <div class="bnk-wave-body">
                                    <div class="bnk-wave-lbl">Today Deposits</div>
                                    <div class="bnk-wave-val">
                                        <span>{{ $isUnlocked ? 'Rs. ' . number_format($todayDeposits, 2) : 'Rs. *******' }}</span>
                                        @if(!$isUnlocked)<button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn"><i class="fa-regular fa-eye-slash"></i></button>@endif
                                    </div>
                                </div>
                                <svg class="bnk-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                            </div>

                            <div class="bnk-wave-kpi kpi-red">
                                <div class="bnk-wave-ico"><i class="fa-solid fa-right-left"></i></div>
                                <div class="bnk-wave-body">
                                    <div class="bnk-wave-lbl">Today Withdrawals</div>
                                    <div class="bnk-wave-val" style="color:#B91C1C;">
                                        <span>{{ $isUnlocked ? 'Rs. ' . number_format($todayWithdrawals, 2) : 'Rs. *******' }}</span>
                                        @if(!$isUnlocked)<button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn"><i class="fa-regular fa-eye-slash"></i></button>@endif
                                    </div>
                                </div>
                                <svg class="bnk-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                            </div>

                            <div class="bnk-wave-kpi kpi-green">
                                <div class="bnk-wave-ico"><i class="fa-solid fa-arrow-right-arrow-left"></i></div>
                                <div class="bnk-wave-body">
                                    <div class="bnk-wave-lbl">Today Transfers</div>
                                    <div class="bnk-wave-val" style="color:#15803D;">
                                        <span>{{ $isUnlocked ? 'Rs. ' . number_format($todayTransfers, 2) : 'Rs. *******' }}</span>
                                        @if(!$isUnlocked)<button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn"><i class="fa-regular fa-eye-slash"></i></button>@endif
                                    </div>
                                </div>
                                <svg class="bnk-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                            </div>

                            <div class="bnk-wave-kpi kpi-purple">
                                <div class="bnk-wave-ico"><i class="fa-solid fa-calendar-check"></i></div>
                                <div class="bnk-wave-body">
                                    <div class="bnk-wave-lbl">Total Transactions</div>
                                    <div class="bnk-wave-val" style="color:#6D28D9;font-size:21px;">
                                        {{ str_pad((string) $totalTxnCount, 2, '0', STR_PAD_LEFT) }}
                                    </div>
                                </div>
                                <svg class="bnk-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TRANSACTIONS REGISTER CARD --}}
            <div class="bnk-lock-card">
                <div class="bnk-lock-strip">
                    <div class="bnk-tab-group">
                        <div class="bnk-section-tab">
                            <span class="bnk-tab-ico"><i class="fa-solid fa-table-list"></i></span>
                            <span>Transactions Register</span>
                        </div>
                        <svg class="bnk-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>

                    <form method="GET" action="{{ route('banks.transactions') }}" class="bnk-strip-right">
                        <div style="position:relative;">
                            <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:#64748B;font-size:12px;"></i>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Account, Ref. No., Description..." class="bnk-input" style="height:34px;width:270px;padding-left:30px;font-size:12.5px;">
                        </div>
                        <button type="button" @click="filterOpen = !filterOpen" class="bnk-btn bnk-btn-blue" style="height:34px;padding:0 11px;" title="Toggle Filters">
                            <i class="fa-solid fa-filter"></i>
                        </button>
                    </form>
                </div>

                <form method="GET" action="{{ route('banks.transactions') }}" x-show="filterOpen" x-cloak style="padding:12px 16px;background:#F8FBFF;border-bottom:1.5px solid #B6D4F6;display:flex;flex-wrap:wrap;align-items:flex-end;gap:10px;">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <div>
                        <label class="bnk-form-lbl" style="display:block;margin-bottom:3px;font-size:11.5px;">Type</label>
                        <select name="filter_type" class="bnk-select" style="height:35px;width:150px;">
                            <option value="">All Types</option>
                            <option value="deposit" {{ request('filter_type') === 'deposit' ? 'selected' : '' }}>Deposit</option>
                            <option value="withdrawal" {{ request('filter_type') === 'withdrawal' ? 'selected' : '' }}>Withdrawal</option>
                            <option value="transfer" {{ request('filter_type') === 'transfer' ? 'selected' : '' }}>Transfer</option>
                        </select>
                    </div>
                    <div>
                        <label class="bnk-form-lbl" style="display:block;margin-bottom:3px;font-size:11.5px;">Account / Vault</label>
                        <select name="filter_account" class="bnk-select" style="height:35px;width:220px;">
                            <option value="">All Accounts &amp; Vaults</option>
                            @foreach($allAccounts as $acc)
                                <option value="{{ $acc->id }}" {{ (string) request('filter_account') === (string) $acc->id ? 'selected' : '' }}>{{ $acc->bank_name }} &ndash; {{ $acc->account_title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="bnk-form-lbl" style="display:block;margin-bottom:3px;font-size:11.5px;">From Date</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="bnk-input" style="height:35px;">
                    </div>
                    <div>
                        <label class="bnk-form-lbl" style="display:block;margin-bottom:3px;font-size:11.5px;">To Date</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="bnk-input" style="height:35px;">
                    </div>
                    <button type="submit" class="bnk-btn bnk-btn-blue" style="height:35px;">Apply</button>
                    <a href="{{ route('banks.transactions') }}" class="bnk-btn bnk-btn-outline" style="height:35px;">Reset</a>
                </form>

                <div class="bnk-table-wrap">
                    <div class="bnk-table-outer">
                        <table class="bnk-table">
                            <thead>
                                <tr>
                                    <th style="white-space:nowrap;">Sr. No.</th>
                                    <th>Date</th>
                                    <th>Transaction Type</th>
                                    <th>Account / Vault</th>
                                    <th>Reference No.</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Balance</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $idx => $t)
                                    @php
                                        $sr = $transactions->firstItem() + $idx;
                                        $isTrf = in_array($t->category, ['transfer_in', 'transfer_out'], true);
                                        $isDep = !$isTrf && $t->type === 'credit';
                                        $badgeCls = $isTrf ? 'bnk-badge-transfer' : ($isDep ? 'bnk-badge-deposit' : 'bnk-badge-withdraw');
                                        $badgeTxt = $isTrf ? 'Transfer' : ($isDep ? 'Deposit' : 'Withdrawal');
                                        $accName = $t->bankAccount ? ($t->bankAccount->is_vault ? 'Vault – ' . $t->bankAccount->account_title : $t->bankAccount->bank_name . ' – ' . $t->bankAccount->account_title) : '—';
                                    @endphp
                                    <tr>
                                        <td style="font-weight:700;">{{ str_pad((string) $sr, 2, '0', STR_PAD_LEFT) }}</td>
                                        <td style="white-space:nowrap;">{{ $t->transaction_date ? $t->transaction_date->format('d-m-Y') : '—' }}</td>
                                        <td><span class="bnk-badge {{ $badgeCls }}">{{ $badgeTxt }}</span></td>
                                        <td style="font-weight:700;color:#0B2863;">{{ $accName }}</td>
                                        <td style="font-family:monospace !important;font-weight:700;">{{ $t->reference_no ?: $t->transaction_no }}</td>
                                        <td>{{ $t->description ?: '—' }}</td>
                                        <td style="font-weight:700;">
                                            @if($isUnlocked)
                                                Rs. {{ number_format($t->amount, 2) }}
                                            @else
                                                Rs. ******* <button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn"><i class="fa-regular fa-eye-slash"></i></button>
                                            @endif
                                        </td>
                                        <td style="font-weight:700;color:#0B2863;">
                                            @if($isUnlocked)
                                                Rs. {{ number_format($t->balance_after, 2) }}
                                            @else
                                                Rs. ******* <button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn"><i class="fa-regular fa-eye-slash"></i></button>
                                            @endif
                                        </td>
                                        <td style="white-space:nowrap;">
                                            <div style="display:inline-flex;align-items:center;gap:6px;">
                                                <button type="button"
                                                        @click="viewTxn = @js([
                                                            'ref' => $t->reference_no ?: $t->transaction_no,
                                                            'date' => $t->transaction_date ? $t->transaction_date->format('d-m-Y') : '-',
                                                            'type' => $badgeTxt,
                                                            'account' => $accName,
                                                            'desc' => $t->description ?: '-',
                                                            'amount' => $isUnlocked ? ('Rs. ' . number_format($t->amount, 2)) : 'Rs. ********',
                                                            'balance' => $isUnlocked ? ('Rs. ' . number_format($t->balance_after, 2)) : 'Rs. ********',
                                                            'user' => $t->user?->name ?? 'System',
                                                        ])"
                                                        class="bnk-circle-act bnk-circle-view" title="View Details">
                                                    <i class="fa-solid fa-eye"></i>
                                                </button>
                                                @if($t->bankAccount)
                                                    <a href="{{ route('banks.statement', $t->bankAccount) }}" class="bnk-circle-act bnk-circle-doc" title="Account Statement">
                                                        <i class="fa-solid fa-file-lines"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="9" style="padding:30px;color:#64748B;">No transactions recorded yet. Record a Deposit, Withdrawal, or Funds Transfer above.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($transactions->total() > 0)
                    <div style="padding:8px 16px 16px;">
                        <x-erp-pagination :paginator="$transactions" label="transactions" />
                    </div>
                @endif
            </div>
        </div>

        {{-- Transaction Details Quick View Modal --}}
        <div x-show="viewTxn !== null" x-cloak class="bnk-modal-backdrop is-open" @click.self="viewTxn = null">
            <div class="bnk-lock-card" style="width:100%;max-width:460px;">
                <div class="bnk-lock-strip">
                    <div class="bnk-tab-group">
                        <div class="bnk-section-tab" style="min-width:200px;">
                            <span class="bnk-tab-ico"><i class="fa-solid fa-receipt"></i></span>
                            <span>Transaction Details</span>
                        </div>
                        <svg class="bnk-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>
                    <button type="button" @click="viewTxn = null" style="background:none;border:none;font-size:20px;color:#475569;cursor:pointer;">&times;</button>
                </div>
                <div style="padding:18px;display:flex;flex-direction:column;gap:10px;font-size:13px;" x-show="viewTxn">
                    <div><strong>Reference No.:</strong> <span x-text="viewTxn?.ref"></span></div>
                    <div><strong>Date:</strong> <span x-text="viewTxn?.date"></span></div>
                    <div><strong>Type:</strong> <span x-text="viewTxn?.type"></span></div>
                    <div><strong>Account / Vault:</strong> <span x-text="viewTxn?.account"></span></div>
                    <div><strong>Amount:</strong> <span x-text="viewTxn?.amount"></span></div>
                    <div><strong>Running Balance:</strong> <span x-text="viewTxn?.balance"></span></div>
                    <div><strong>Description:</strong> <span x-text="viewTxn?.desc"></span></div>
                    <div><strong>Recorded By:</strong> <span x-text="viewTxn?.user"></span></div>
                </div>
                <div style="padding:12px 18px;background:#F5F8FE;border-top:1px solid #B6D4F6;text-align:right;">
                    <button type="button" @click="viewTxn = null" class="bnk-btn bnk-btn-blue">Close</button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
