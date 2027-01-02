<x-app-layout>
    @php
        $hasBankTxns = $editingBank && $editingBank->transactions()->where('category', '!=', 'opening_balance')->exists();
        $hasVaultTxns = $editingVault && $editingVault->transactions()->where('category', '!=', 'opening_balance')->exists();
    @endphp

    <div class="bnk-shell" x-data="{
        activeSection: '{{ $focusSection }}',
        showBankOpen: false,
        showVaultOpen: false,
        bankFilterOpen: {{ request('status_bank') ? 'true' : 'false' }},
        vaultFilterOpen: {{ request('status_vault') ? 'true' : 'false' }},
    }">
        <div class="bnk-container">

            @include('finance.banks.partials.header_tabs', [
                'pageTitle' => 'Bank Accounts & Vaults',
                'pageSubtitle' => 'Add, edit, or deactivate commercial bank accounts and cash vaults',
                'activeTab' => $activeTab,
                'isUnlocked' => $isUnlocked,
                'unlockRemaining' => $unlockRemaining,
            ])

            @if($focusSection !== 'vault')
            {{-- ======================================================= --}}
            {{-- BANK ACCOUNT FORM + BANK ACCOUNTS REGISTER (5 ROWS/PG)  --}}
            {{-- ======================================================= --}}
            <div class="bnk-split-2">
                {{-- Left: Add / Edit Bank Account --}}
                <div class="bnk-lock-card">
                    <div class="bnk-lock-strip">
                        <div class="bnk-tab-group">
                            <div class="bnk-section-tab" style="min-width:210px;">
                                <span class="bnk-tab-ico"><i class="fa-solid fa-building-columns"></i></span>
                                <span>Add / Edit Bank Account</span>
                            </div>
                            <svg class="bnk-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>

                    <form method="POST"
                          action="{{ $editingBank ? route('banks.update', $editingBank) : route('banks.store') }}"
                          id="bankAccountForm"
                          style="padding:18px;display:flex;flex-direction:column;gap:12px;flex:1;">
                        @csrf
                        @if($editingBank) @method('PUT') @endif
                        <input type="hidden" name="entry_kind" value="bank">

                        <div class="bnk-form-row">
                            <label class="bnk-form-lbl">Account Name <span class="req">*</span></label>
                            <input type="text" name="account_title" required placeholder="Enter Account Name"
                                   value="{{ old('account_title', $editingBank->account_title ?? '') }}" class="bnk-input">
                        </div>

                        <div class="bnk-form-row">
                            <label class="bnk-form-lbl">Bank Name <span class="req">*</span></label>
                            <select name="bank_name" required class="bnk-select">
                                <option value="">Select Bank</option>
                                @foreach($commercialBanks as $bName)
                                    <option value="{{ $bName }}" {{ old('bank_name', $editingBank->bank_name ?? '') === $bName ? 'selected' : '' }}>{{ $bName }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="bnk-form-row">
                            <label class="bnk-form-lbl">Account Type <span class="req">*</span></label>
                            <select name="account_type" required class="bnk-select">
                                <option value="">Select Account Type</option>
                                <option value="current" {{ old('account_type', $editingBank->account_type ?? '') === 'current' ? 'selected' : '' }}>Current</option>
                                <option value="savings" {{ old('account_type', $editingBank->account_type ?? '') === 'savings' ? 'selected' : '' }}>Savings</option>
                                <option value="business" {{ old('account_type', $editingBank->account_type ?? '') === 'business' ? 'selected' : '' }}>Business</option>
                                <option value="escrow" {{ old('account_type', $editingBank->account_type ?? '') === 'escrow' ? 'selected' : '' }}>Tender / Project</option>
                                <option value="other" {{ old('account_type', $editingBank->account_type ?? '') === 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <div class="bnk-form-row">
                            <label class="bnk-form-lbl">Account Number <span class="req">*</span></label>
                            <input type="text" name="account_number" required placeholder="Enter Account Number"
                                   value="{{ old('account_number', $editingBank->account_number ?? '') }}" class="bnk-input">
                        </div>

                        <div class="bnk-form-row">
                            <label class="bnk-form-lbl">Branch / Location</label>
                            <input type="text" name="branch_name" placeholder="Enter Branch / Location"
                                   value="{{ old('branch_name', $editingBank->branch_name ?? '') }}" class="bnk-input">
                        </div>

                        <div class="bnk-form-row">
                            <label class="bnk-form-lbl">Opening Balance <span class="req">*</span></label>
                            <div style="position:relative;">
                                <input :type="showBankOpen ? 'number' : 'password'"
                                       step="0.01" min="0"
                                       name="opening_balance"
                                       {{ $hasBankTxns ? 'readonly' : 'required' }}
                                       placeholder="Enter Opening Balance"
                                       value="{{ old('opening_balance', $editingBank ? (string) $editingBank->opening_balance : '') }}"
                                       class="bnk-input" style="padding-right:36px;">
                                <button type="button" @click="showBankOpen = !showBankOpen"
                                        style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;color:#475569;cursor:pointer;"
                                        title="Toggle amount visibility">
                                    <i class="fa-solid" :class="showBankOpen ? 'fa-eye' : 'fa-eye-slash'"></i>
                                </button>
                            </div>
                        </div>
                        @if($hasBankTxns)
                            <div style="font-size:11px;font-weight:600;color:#B45309;padding-left:155px;">
                                <i class="fa-solid fa-lock"></i> Opening balance is locked after transactions exist.
                            </div>
                        @endif

                        <div class="bnk-form-row">
                            <label class="bnk-form-lbl">Status <span class="req">*</span></label>
                            <div style="display:flex;align-items:center;gap:14px;">
                                <label style="display:inline-flex;align-items:center;gap:6px;font-size:12.5px;font-weight:700;color:#15803D;cursor:pointer;padding:4px 10px;border-radius:999px;background:#DCFCE7;border:1px solid #86EFAC;">
                                    <input type="radio" name="status" value="active" {{ old('status', $editingBank->status ?? 'active') === 'active' ? 'checked' : '' }} style="accent-color:#16A34A;">
                                    <span>Active</span>
                                </label>
                                <label style="display:inline-flex;align-items:center;gap:6px;font-size:12.5px;font-weight:700;color:#475569;cursor:pointer;padding:4px 10px;border-radius:999px;background:#F1F5F9;border:1px solid #CBD5E1;">
                                    <input type="radio" name="status" value="inactive" {{ old('status', $editingBank->status ?? 'active') === 'inactive' ? 'checked' : '' }} style="accent-color:#475569;">
                                    <span>Inactive</span>
                                </label>
                            </div>
                        </div>

                        <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;padding-top:10px;margin-top:auto;border-top:1px solid #E2E8F0;">
                            @if(!$editingBank)
                                <button type="submit" class="bnk-btn bnk-btn-green">
                                    <i class="fa-solid fa-floppy-disk"></i><span>Save</span>
                                </button>
                                <button type="button" disabled class="bnk-btn bnk-btn-outline" style="opacity:0.45;cursor:not-allowed;">
                                    <i class="fa-solid fa-pen"></i><span>Update</span>
                                </button>
                            @else
                                <button type="button" disabled class="bnk-btn bnk-btn-green" style="opacity:0.45;cursor:not-allowed;">
                                    <i class="fa-solid fa-floppy-disk"></i><span>Save</span>
                                </button>
                                <button type="submit" class="bnk-btn bnk-btn-blue">
                                    <i class="fa-solid fa-pen"></i><span>Update</span>
                                </button>
                            @endif
                            <button type="button" onclick="document.getElementById('bankAccountForm').reset()" class="bnk-btn bnk-btn-outline">
                                <i class="fa-solid fa-rotate"></i><span>Clear</span>
                            </button>
                            <a href="{{ route('banks.manage', ['section' => 'bank']) }}" class="bnk-btn bnk-btn-red-outline">
                                <i class="fa-solid fa-xmark"></i><span>Cancel</span>
                            </a>
                        </div>
                    </form>
                </div>

                {{-- Right: Bank Accounts Register --}}
                <div class="bnk-lock-card">
                    <div class="bnk-lock-strip">
                        <div class="bnk-tab-group">
                            <div class="bnk-section-tab" style="min-width:220px;">
                                <span class="bnk-tab-ico"><i class="fa-solid fa-list-check"></i></span>
                                <span>Bank Accounts Register</span>
                            </div>
                            <svg class="bnk-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>

                        <div class="bnk-strip-right">
                            <form method="GET" action="{{ route('banks.manage') }}" style="display:flex;align-items:center;gap:8px;margin:0;">
                                <input type="hidden" name="section" value="bank">
                                <div style="position:relative;">
                                    <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:#64748B;font-size:12px;"></i>
                                    <input type="text" name="search_bank" value="{{ request('search_bank') }}" placeholder="Search Account / Bank..." class="bnk-input" style="height:34px;width:210px;padding-left:30px;font-size:12.5px;">
                                </div>
                                <button type="button" @click="bankFilterOpen = !bankFilterOpen" class="bnk-btn bnk-btn-blue" style="height:34px;padding:0 11px;" title="Filter Status">
                                    <i class="fa-solid fa-filter"></i>
                                </button>
                            </form>
                            @if(Auth::user()?->isAdmin() && !Auth::user()?->isSecondaryAdmin() && $bankAccounts->count() > 0)
                                <button type="button"
                                        class="erp-bulk-del-btn"
                                        style="height:34px;padding:0 11px;font-size:11.5px;border-radius:8px;"
                                        data-erp-bulk-btn
                                        data-target="#bankManageAccountsTable"
                                        data-action="{{ route('banks.bulk-destroy') }}"
                                        data-label="bank account(s)"
                                        data-message="Delete the selected bank account(s) along with their transaction history?">
                                    <i class="fa-solid fa-trash-can"></i>
                                    <span class="erp-bulk-btn-label">Bulk Delete</span>
                                </button>
                            @endif
                        </div>
                    </div>

                    <form method="GET" action="{{ route('banks.manage') }}" x-show="bankFilterOpen" x-cloak style="padding:10px 16px;background:#F8FBFF;border-bottom:1px solid #B6D4F6;display:flex;align-items:center;gap:10px;">
                        <input type="hidden" name="search_bank" value="{{ request('search_bank') }}">
                        <select name="status_bank" onchange="this.form.submit()" class="bnk-select" style="height:34px;width:160px;">
                            <option value="">All Statuses</option>
                            <option value="active" {{ request('status_bank') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status_bank') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        <a href="{{ route('banks.manage', ['section' => 'bank']) }}" class="bnk-btn bnk-btn-outline" style="height:34px;">Reset</a>
                    </form>

                    <div class="bnk-table-wrap" style="display:flex;flex-direction:column;flex:1;">
                        <div class="bnk-table-outer">
                            <table id="bankManageAccountsTable" class="bnk-table">
                                <thead>
                                    <tr>
                                        <th class="erp-bulk-cell" style="display:none;width:40px;">
                                            <input type="checkbox" class="erp-bulk-chk erp-bulk-master" title="Select All">
                                        </th>
                                        <th style="white-space:nowrap;">Sr. No.</th>
                                        <th>Account Name</th>
                                        <th>Bank Name</th>
                                        <th>Account No.</th>
                                        <th>Opening Balance</th>
                                        <th>Current Balance</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bankAccounts as $idx => $b)
                                        @php $delId = 'del-b-' . $b->id; @endphp
                                        <tr>
                                            <td class="erp-bulk-cell" style="display:none;">
                                                <input type="checkbox" class="erp-bulk-chk erp-bulk-row" value="{{ $b->id }}">
                                            </td>
                                            <td style="font-weight:700;">{{ str_pad((string) ($bankAccounts->firstItem() + $idx), 2, '0', STR_PAD_LEFT) }}</td>
                                            <td style="font-weight:700;color:#0B2863;">{{ $b->account_title }}</td>
                                            <td>
                                                <div style="display:inline-flex;align-items:center;gap:7px;justify-content:center;">
                                                    @include('expenses_module.partials.bank_logo', ['bankName' => $b->bank_name])
                                                    <span>{{ $b->bank_name }}</span>
                                                </div>
                                            </td>
                                            <td style="font-family:monospace !important;font-weight:700;">{{ $b->masked_account_number }}</td>
                                            <td>
                                                @if($isUnlocked)
                                                    Rs. {{ number_format($b->opening_balance, 2) }}
                                                @else
                                                    Rs. ******* <button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn"><i class="fa-solid fa-eye-slash"></i></button>
                                                @endif
                                            </td>
                                            <td style="font-weight:700;color:#0B2863;">
                                                @if($isUnlocked)
                                                    Rs. {{ number_format($b->current_balance, 2) }}
                                                @else
                                                    Rs. ******* <button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn"><i class="fa-solid fa-eye-slash"></i></button>
                                                @endif
                                            </td>
                                            <td><span class="bnk-badge {{ $b->status === 'active' ? 'bnk-badge-active' : 'bnk-badge-inactive' }}">{{ ucfirst($b->status) }}</span></td>
                                            <td style="white-space:nowrap;">
                                                <div style="display:inline-flex;align-items:center;gap:6px;">
                                                    <a href="{{ route('banks.manage', ['section' => 'bank', 'edit_bank' => $b->id]) }}" class="bnk-circle-act bnk-circle-edit" title="Edit Account">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </a>
                                                    <form id="{{ $delId }}" method="POST" action="{{ route('banks.destroy', $b) }}" style="display:inline;">
                                                        @csrf @method('DELETE')
                                                        <button type="button" onclick="confirmBankDelete('{{ $delId }}', @js($b->account_title))" class="bnk-circle-act bnk-circle-del" title="Delete Account">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td data-base-colspan="8" colspan="8" style="padding:28px;color:#64748B;">No bank accounts found.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if($bankAccounts->total() > 0)
                            <div style="padding:10px 4px 2px;margin-top:auto;">
                                <x-erp-pagination :paginator="$bankAccounts" label="accounts" />
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @else
            {{-- ======================================================= --}}
            {{-- CASH VAULT FORM + CASH VAULT REGISTER (3 ROWS/PAGE)     --}}
            {{-- ======================================================= --}}
            <div class="bnk-split-2">
                {{-- Left: Add / Edit Cash Vault --}}
                <div class="bnk-lock-card">
                    <div class="bnk-lock-strip">
                        <div class="bnk-tab-group">
                            <div class="bnk-section-tab" style="min-width:210px;">
                                <span class="bnk-tab-ico"><i class="fa-solid fa-vault"></i></span>
                                <span>Add / Edit Cash Vault</span>
                            </div>
                            <svg class="bnk-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>

                    <form method="POST"
                          action="{{ $editingVault ? route('banks.update', $editingVault) : route('banks.store') }}"
                          id="cashVaultForm"
                          style="padding:18px;display:flex;flex-direction:column;gap:12px;flex:1;">
                        @csrf
                        @if($editingVault) @method('PUT') @endif
                        <input type="hidden" name="entry_kind" value="vault">
                        <input type="hidden" name="account_type" value="petty_cash">

                        <div class="bnk-form-row">
                            <label class="bnk-form-lbl">Vault Name <span class="req">*</span></label>
                            <input type="text" name="account_title" required placeholder="Enter Vault Name"
                                   value="{{ old('account_title', $editingVault->account_title ?? '') }}" class="bnk-input">
                        </div>

                        <div class="bnk-form-row">
                            <label class="bnk-form-lbl">Location / Department <span class="req">*</span></label>
                            <select name="branch_name" required class="bnk-select">
                                <option value="">Select Department / Location</option>
                                @foreach($vaultLocations as $loc)
                                    <option value="{{ $loc }}" {{ old('branch_name', $editingVault->branch_name ?? '') === $loc ? 'selected' : '' }}>{{ $loc }}</option>
                                @endforeach
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->name }}" {{ old('branch_name', $editingVault->branch_name ?? '') === $dept->name ? 'selected' : '' }}>{{ $dept->name }} ({{ $dept->code }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="bnk-form-row">
                            <label class="bnk-form-lbl">Responsible Person</label>
                            <input type="text" name="responsible_person" placeholder="Enter Responsible Person"
                                   value="{{ old('responsible_person', $editingVault?->branch_code ?? '') }}" class="bnk-input">
                        </div>

                        <div class="bnk-form-row">
                            <label class="bnk-form-lbl">Opening Cash <span class="req">*</span></label>
                            <div style="position:relative;">
                                <input :type="showVaultOpen ? 'number' : 'password'"
                                       step="0.01" min="0"
                                       name="opening_balance"
                                       {{ $hasVaultTxns ? 'readonly' : 'required' }}
                                       placeholder="Enter Opening Cash"
                                       value="{{ old('opening_balance', $editingVault ? (string) $editingVault->opening_balance : '') }}"
                                       class="bnk-input" style="padding-right:36px;">
                                <button type="button" @click="showVaultOpen = !showVaultOpen"
                                        style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;color:#475569;cursor:pointer;"
                                        title="Toggle amount visibility">
                                    <i class="fa-solid" :class="showVaultOpen ? 'fa-eye' : 'fa-eye-slash'"></i>
                                </button>
                            </div>
                        </div>

                        <div class="bnk-form-row">
                            <label class="bnk-form-lbl">Status <span class="req">*</span></label>
                            <div style="display:flex;align-items:center;gap:14px;">
                                <label style="display:inline-flex;align-items:center;gap:6px;font-size:12.5px;font-weight:700;color:#15803D;cursor:pointer;padding:4px 10px;border-radius:999px;background:#DCFCE7;border:1px solid #86EFAC;">
                                    <input type="radio" name="status" value="active" {{ old('status', $editingVault->status ?? 'active') === 'active' ? 'checked' : '' }} style="accent-color:#16A34A;">
                                    <span>Active</span>
                                </label>
                                <label style="display:inline-flex;align-items:center;gap:6px;font-size:12.5px;font-weight:700;color:#475569;cursor:pointer;padding:4px 10px;border-radius:999px;background:#F1F5F9;border:1px solid #CBD5E1;">
                                    <input type="radio" name="status" value="inactive" {{ old('status', $editingVault->status ?? 'active') === 'inactive' ? 'checked' : '' }} style="accent-color:#475569;">
                                    <span>Inactive</span>
                                </label>
                            </div>
                        </div>

                        <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;padding-top:10px;margin-top:auto;border-top:1px solid #E2E8F0;">
                            @if(!$editingVault)
                                <button type="submit" class="bnk-btn bnk-btn-green">
                                    <i class="fa-solid fa-floppy-disk"></i><span>Save</span>
                                </button>
                                <button type="button" disabled class="bnk-btn bnk-btn-outline" style="opacity:0.45;cursor:not-allowed;">
                                    <i class="fa-solid fa-pen"></i><span>Update</span>
                                </button>
                            @else
                                <button type="button" disabled class="bnk-btn bnk-btn-green" style="opacity:0.45;cursor:not-allowed;">
                                    <i class="fa-solid fa-floppy-disk"></i><span>Save</span>
                                </button>
                                <button type="submit" class="bnk-btn bnk-btn-blue">
                                    <i class="fa-solid fa-pen"></i><span>Update</span>
                                </button>
                            @endif
                            <button type="button" onclick="document.getElementById('cashVaultForm').reset()" class="bnk-btn bnk-btn-outline">
                                <i class="fa-solid fa-rotate"></i><span>Clear</span>
                            </button>
                            <a href="{{ route('banks.manage', ['section' => 'vault']) }}" class="bnk-btn bnk-btn-red-outline">
                                <i class="fa-solid fa-xmark"></i><span>Cancel</span>
                            </a>
                        </div>
                    </form>
                </div>

                {{-- Right: Cash Vault Register --}}
                <div class="bnk-lock-card">
                    <div class="bnk-lock-strip">
                        <div class="bnk-tab-group">
                            <div class="bnk-section-tab" style="min-width:210px;">
                                <span class="bnk-tab-ico"><i class="fa-solid fa-coins"></i></span>
                                <span>Cash Vault Register</span>
                            </div>
                            <svg class="bnk-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>

                        <div class="bnk-strip-right">
                            <form method="GET" action="{{ route('banks.manage') }}" style="display:flex;align-items:center;gap:8px;margin:0;">
                                <input type="hidden" name="section" value="vault">
                                <div style="position:relative;">
                                    <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:#64748B;font-size:12px;"></i>
                                    <input type="text" name="search_vault" value="{{ request('search_vault') }}" placeholder="Search Vault..." class="bnk-input" style="height:34px;width:200px;padding-left:30px;font-size:12.5px;">
                                </div>
                                <button type="button" @click="vaultFilterOpen = !vaultFilterOpen" class="bnk-btn bnk-btn-blue" style="height:34px;padding:0 11px;" title="Filter Status">
                                    <i class="fa-solid fa-filter"></i>
                                </button>
                            </form>
                            @if(Auth::user()?->isAdmin() && !Auth::user()?->isSecondaryAdmin() && $cashVaults->count() > 0)
                                <button type="button"
                                        class="erp-bulk-del-btn"
                                        style="height:34px;padding:0 11px;font-size:11.5px;border-radius:8px;"
                                        data-erp-bulk-btn
                                        data-target="#cashManageVaultsTable"
                                        data-action="{{ route('banks.bulk-destroy') }}"
                                        data-label="cash vault(s)"
                                        data-message="Delete the selected cash vault(s) along with their transaction history?">
                                    <i class="fa-solid fa-trash-can"></i>
                                    <span class="erp-bulk-btn-label">Bulk Delete</span>
                                </button>
                            @endif
                        </div>
                    </div>

                    <form method="GET" action="{{ route('banks.manage') }}" x-show="vaultFilterOpen" x-cloak style="padding:10px 16px;background:#F8FBFF;border-bottom:1px solid #B6D4F6;display:flex;align-items:center;gap:10px;">
                        <input type="hidden" name="search_vault" value="{{ request('search_vault') }}">
                        <select name="status_vault" onchange="this.form.submit()" class="bnk-select" style="height:34px;width:160px;">
                            <option value="">All Statuses</option>
                            <option value="active" {{ request('status_vault') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status_vault') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        <a href="{{ route('banks.manage', ['section' => 'vault']) }}" class="bnk-btn bnk-btn-outline" style="height:34px;">Reset</a>
                    </form>

                    <div class="bnk-table-wrap" style="display:flex;flex-direction:column;flex:1;">
                        <div class="bnk-table-outer">
                            <table id="cashManageVaultsTable" class="bnk-table">
                                <thead>
                                    <tr>
                                        <th class="erp-bulk-cell" style="display:none;width:40px;">
                                            <input type="checkbox" class="erp-bulk-chk erp-bulk-master" title="Select All">
                                        </th>
                                        <th style="white-space:nowrap;">Sr. No.</th>
                                        <th>Vault Name</th>
                                        <th>Location /<br>Department</th>
                                        <th>Responsible<br>Person</th>
                                        <th>Opening Cash</th>
                                        <th>Current Cash</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($cashVaults as $idx => $v)
                                        @php $delVId = 'del-v-' . $v->id; @endphp
                                        <tr>
                                            <td class="erp-bulk-cell" style="display:none;">
                                                <input type="checkbox" class="erp-bulk-chk erp-bulk-row" value="{{ $v->id }}">
                                            </td>
                                            <td style="font-weight:700;">{{ str_pad((string) ($cashVaults->firstItem() + $idx), 2, '0', STR_PAD_LEFT) }}</td>
                                            <td style="font-weight:700;color:#0B2863;">
                                                <div style="display:inline-flex;align-items:center;gap:8px;justify-content:center;">
                                                    @include('expenses_module.partials.bank_logo', ['bankName' => $v->account_title ?: ($v->bank_name ?? '')])
                                                    <span>{{ $v->account_title }}</span>
                                                </div>
                                            </td>
                                            <td>{{ $v->branch_name ?: $v->bank_name }}</td>
                                            <td>{{ $v->responsible_person }}</td>
                                            <td>
                                                @if($isUnlocked)
                                                    Rs. {{ number_format($v->opening_balance, 2) }}
                                                @else
                                                    Rs. ******* <button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn"><i class="fa-solid fa-eye-slash"></i></button>
                                                @endif
                                            </td>
                                            <td style="font-weight:700;color:#0B2863;">
                                                @if($isUnlocked)
                                                    Rs. {{ number_format($v->current_balance, 2) }}
                                                @else
                                                    Rs. ******* <button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn"><i class="fa-solid fa-eye-slash"></i></button>
                                                @endif
                                            </td>
                                            <td><span class="bnk-badge {{ $v->status === 'active' ? 'bnk-badge-active' : 'bnk-badge-inactive' }}">{{ ucfirst($v->status) }}</span></td>
                                            <td style="white-space:nowrap;">
                                                <div style="display:inline-flex;align-items:center;gap:6px;">
                                                    <a href="{{ route('banks.manage', ['section' => 'vault', 'edit_vault' => $v->id]) }}" class="bnk-circle-act bnk-circle-edit" title="Edit Vault">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </a>
                                                    <form id="{{ $delVId }}" method="POST" action="{{ route('banks.destroy', $v) }}" style="display:inline;">
                                                        @csrf @method('DELETE')
                                                        <button type="button" onclick="confirmBankDelete('{{ $delVId }}', @js($v->account_title))" class="bnk-circle-act bnk-circle-del" title="Delete Vault">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td data-base-colspan="8" colspan="8" style="padding:28px;color:#64748B;">No cash vaults found.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if($cashVaults->total() > 0)
                            <div style="padding:10px 4px 2px;margin-top:auto;">
                                <x-erp-pagination :paginator="$cashVaults" label="vaults" />
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>
