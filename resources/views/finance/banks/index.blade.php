<x-app-layout>
    <div class="bnk-shell" x-data="{ storageMode: 'cloud' }">
        <div class="bnk-container">

            @include('finance.banks.partials.header_tabs', [
                'pageTitle' => 'Bank Accounts & Vaults',
                'pageSubtitle' => 'Secure register of commercial bank accounts, cash vaults, daily liquidity & security controls',
                'activeTab' => 'overview',
                'isUnlocked' => $isUnlocked,
                'unlockRemaining' => $unlockRemaining,
            ])

            {{-- 1. FIVE LOCKED CURVED-WAVE KPI CARDS (Screen 1 Reference: Hidden by Default Unless Password Unlocked) --}}
            <div class="bnk-kpi-5">
                <div class="bnk-wave-kpi kpi-blue">
                    <div class="bnk-wave-ico"><i class="fa-solid fa-building-columns"></i></div>
                    <div class="bnk-wave-body">
                        <div class="bnk-wave-lbl">Total Bank Balance</div>
                        <div class="bnk-wave-val">
                            <span>{{ $isUnlocked ? 'Rs. ' . number_format($bankBalance, 2) : 'Rs. ********' }}</span>
                            @if(!$isUnlocked)
                                <button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn" title="Verify password to view"><i class="fa-regular fa-eye-slash"></i></button>
                            @endif
                        </div>
                    </div>
                    <svg class="bnk-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                </div>

                <div class="bnk-wave-kpi kpi-green">
                    <div class="bnk-wave-ico"><i class="fa-solid fa-coins"></i></div>
                    <div class="bnk-wave-body">
                        <div class="bnk-wave-lbl">Total Vault (Cash)</div>
                        <div class="bnk-wave-val" style="color:#15803D;">
                            <span>{{ $isUnlocked ? 'Rs. ' . number_format($cashBalance, 2) : 'Rs. ********' }}</span>
                            @if(!$isUnlocked)
                                <button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn" title="Verify password to view"><i class="fa-regular fa-eye-slash"></i></button>
                            @endif
                        </div>
                    </div>
                    <svg class="bnk-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                </div>

                <div class="bnk-wave-kpi kpi-amber">
                    <div class="bnk-wave-ico"><i class="fa-solid fa-arrow-right-arrow-left"></i></div>
                    <div class="bnk-wave-body">
                        <div class="bnk-wave-lbl">Today Inflow</div>
                        <div class="bnk-wave-val" style="color:#C2410C;">
                            <span>{{ $isUnlocked ? 'Rs. ' . number_format($todayInflow, 2) : 'Rs. ********' }}</span>
                            @if(!$isUnlocked)
                                <button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn" title="Verify password to view"><i class="fa-regular fa-eye-slash"></i></button>
                            @endif
                        </div>
                    </div>
                    <svg class="bnk-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                </div>

                <div class="bnk-wave-kpi kpi-red">
                    <div class="bnk-wave-ico"><i class="fa-solid fa-right-left"></i></div>
                    <div class="bnk-wave-body">
                        <div class="bnk-wave-lbl">Today Outflow</div>
                        <div class="bnk-wave-val" style="color:#B91C1C;">
                            <span>{{ $isUnlocked ? 'Rs. ' . number_format($todayOutflow, 2) : 'Rs. ********' }}</span>
                            @if(!$isUnlocked)
                                <button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn" title="Verify password to view"><i class="fa-regular fa-eye-slash"></i></button>
                            @endif
                        </div>
                    </div>
                    <svg class="bnk-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                </div>

                <div class="bnk-wave-kpi kpi-purple">
                    <div class="bnk-wave-ico"><i class="fa-solid fa-calculator"></i></div>
                    <div class="bnk-wave-body">
                        <div class="bnk-wave-lbl">Net Position</div>
                        <div class="bnk-wave-val" style="color:#6D28D9;">
                            <span>{{ $isUnlocked ? 'Rs. ' . number_format($netPosition, 2) : 'Rs. ********' }}</span>
                            @if(!$isUnlocked)
                                <button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn" title="Verify password to view"><i class="fa-regular fa-eye-slash"></i></button>
                            @endif
                        </div>
                    </div>
                    <svg class="bnk-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                </div>
            </div>

            {{-- 2. SECURITY VERIFICATION BANNER BAR --}}
            <div class="bnk-security-strip">
                <div style="display:flex;align-items:center;gap:10px;font-size:13px;font-weight:600;color:#0B2863;">
                    <span style="width:32px;height:32px;border-radius:8px;background:{{ $isUnlocked ? '#DCFCE7' : '#EFF6FF' }};color:{{ $isUnlocked ? '#15803D' : '#0052B4' }};display:inline-flex;align-items:center;justify-content:center;">
                        <i class="fa-solid {{ $isUnlocked ? 'fa-lock-open' : 'fa-lock' }}"></i>
                    </span>
                    @if($isUnlocked)
                        <span>Balances are temporarily visible after password verification (auto-hides in {{ ceil($unlockRemaining / 60) }} min).</span>
                    @else
                        <span>Amounts are hidden for security. Click <strong>"Show Balance"</strong> to view after password verification.</span>
                    @endif
                </div>
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                    @if($isUnlocked)
                        <form method="POST" action="{{ route('banks.lock') }}" style="margin:0;">
                            @csrf
                            <button type="submit" class="bnk-btn bnk-btn-red">
                                <i class="fa-solid fa-eye-slash"></i>
                                <span>Hide Balance</span>
                            </button>
                        </form>
                    @else
                        <button type="button" onclick="openUnlockBalanceModal()" class="bnk-btn bnk-btn-blue">
                            <i class="fa-solid fa-eye"></i>
                            <span>Show Balance</span>
                        </button>
                    @endif
                    <a href="{{ route('banks.security') }}" class="bnk-btn bnk-btn-outline">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>Security Settings</span>
                    </a>
                </div>
            </div>

            {{-- 3. LOCKED CURVED-TAB REGISTER: BANK ACCOUNTS & VAULTS REGISTER --}}
            <div class="bnk-lock-card">
                <div class="bnk-lock-strip">
                    <div class="bnk-tab-group">
                        <div class="bnk-section-tab">
                            <span class="bnk-tab-ico"><i class="fa-solid fa-building-columns"></i></span>
                            <span>Bank Accounts &amp; Vaults Register</span>
                        </div>
                        <svg class="bnk-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>

                    <div class="bnk-strip-right">
                        <form method="GET" action="{{ route('banks.index') }}" style="margin:0;">
                            <select name="filter_type" onchange="this.form.submit()" class="bnk-select" style="height:35px;min-width:165px;font-size:12.5px;">
                                <option value="">All Accounts &amp; Vaults</option>
                                <option value="bank" {{ request('filter_type') === 'bank' ? 'selected' : '' }}>Bank Accounts Only</option>
                                <option value="vault" {{ request('filter_type') === 'vault' ? 'selected' : '' }}>Cash Vaults Only</option>
                            </select>
                        </form>
                        <a href="{{ route('banks.manage', ['section' => 'bank']) }}" class="bnk-btn bnk-btn-green" style="height:35px;">
                            <i class="fa-solid fa-plus"></i>
                            <span>Add Bank Account</span>
                        </a>
                        <a href="{{ route('banks.manage', ['section' => 'vault']) }}" class="bnk-btn bnk-btn-blue" style="height:35px;">
                            <i class="fa-solid fa-plus"></i>
                            <span>Add Vault</span>
                        </a>
                        <a href="{{ route('banks.transactions') }}" class="bnk-btn bnk-btn-outline" style="height:35px;">
                            <i class="fa-solid fa-right-left"></i>
                            <span>Transfer Funds</span>
                        </a>
                        <a href="{{ route('banks.reports.export', ['mode' => 'register']) }}" class="bnk-btn bnk-btn-outline" style="height:35px;">
                            <i class="fa-solid fa-file-arrow-down"></i>
                            <span>Export</span>
                        </a>
                    </div>
                </div>

                <div class="bnk-table-wrap">
                    <div class="bnk-table-outer">
                        <table class="bnk-table">
                            <thead>
                                <tr>
                                    <th style="white-space:nowrap;">Sr. No.</th>
                                    <th>Type</th>
                                    <th>Account / Vault Name</th>
                                    <th>Bank Name / Location</th>
                                    <th>Account No.</th>
                                    <th>Opening Balance</th>
                                    <th>Current Balance</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($accounts as $idx => $acc)
                                    @php
                                        $editUrl = $acc->is_vault
                                            ? route('banks.manage', ['section' => 'vault', 'edit_vault' => $acc->id])
                                            : route('banks.manage', ['section' => 'bank', 'edit_bank' => $acc->id]);
                                        $delFormId = 'del-bank-' . $acc->id;
                                    @endphp
                                    <tr>
                                        <td style="font-weight:700;">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                        <td>
                                            @if($acc->is_vault)
                                                <span class="bnk-badge" style="background:#ECFDF5;color:#15803D;border-color:#86EFAC;">Vault (Cash)</span>
                                            @else
                                                <span class="bnk-badge" style="background:#EFF6FF;color:#1D4ED8;border-color:#93C5FD;">Bank Account</span>
                                            @endif
                                        </td>
                                        <td style="font-weight:700;color:#0B2863;">{{ $acc->account_title }}</td>
                                        <td style="font-weight:600;">{{ $acc->bank_name }}</td>
                                        <td style="font-family:monospace !important;font-weight:700;color:#334155;">{{ $acc->masked_account_number }}</td>
                                        <td style="font-weight:700;">
                                            @if($isUnlocked)
                                                Rs. {{ number_format($acc->opening_balance, 2) }}
                                            @else
                                                <span>Rs. ********</span>
                                                <button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn" title="Verify password"><i class="fa-regular fa-eye-slash"></i></button>
                                            @endif
                                        </td>
                                        <td style="font-weight:800;color:#0B2863;">
                                            @if($isUnlocked)
                                                Rs. {{ number_format($acc->current_balance, 2) }}
                                            @else
                                                <span>Rs. ********</span>
                                                <button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn" title="Verify password"><i class="fa-regular fa-eye-slash"></i></button>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="bnk-badge {{ $acc->status === 'active' ? 'bnk-badge-active' : 'bnk-badge-inactive' }}">
                                                {{ ucfirst($acc->status) }}
                                            </span>
                                        </td>
                                        <td style="white-space:nowrap;">
                                            <div style="display:inline-flex;align-items:center;justify-content:center;gap:6px;">
                                                <a href="{{ $editUrl }}" class="bnk-circle-act bnk-circle-edit" title="Edit">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                                <form id="{{ $delFormId }}" method="POST" action="{{ route('banks.destroy', $acc) }}" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" onclick="confirmBankDelete('{{ $delFormId }}', @js($acc->account_title))" class="bnk-circle-act bnk-circle-del" title="Delete">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                                <a href="{{ route('banks.statement', $acc) }}" class="bnk-circle-act bnk-circle-doc" title="Statement / Ledger">
                                                    <i class="fa-solid fa-file-lines"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" style="padding:32px;color:#64748B;font-weight:600;">No Bank Accounts or Cash Vaults configured yet. Click "+ Add Bank Account" or "+ Add Vault".</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- 4. SECURITY FEATURES (IMPLEMENTED) & DATA STORAGE STRATEGY PANELS --}}
            <div style="display:grid;grid-template-columns:1.1fr 1fr;gap:16px;" class="bnk-bottom-info-grid">
                <div class="bnk-lock-card">
                    <div class="bnk-lock-strip">
                        <div class="bnk-tab-group">
                            <div class="bnk-section-tab" style="min-width:250px;">
                                <span class="bnk-tab-ico"><i class="fa-solid fa-shield-halved"></i></span>
                                <span>Security Features (Implemented)</span>
                            </div>
                            <svg class="bnk-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>

                    <div style="padding:16px 18px;display:grid;grid-template-columns:1fr 1fr;gap:10px 16px;" class="bnk-sec-items-grid">
                        @foreach([
                            ['fa-regular fa-eye-slash', 'Hide / Show Balance (Password Verified)'],
                            ['fa-solid fa-shield-halved', 'Two-Factor Authentication (2FA)'],
                            ['fa-solid fa-users-gear', 'Role-Based Access & Permissions'],
                            ['fa-solid fa-lock', 'Auto Session Lock (Inactivity)'],
                            ['fa-regular fa-credit-card', 'Account Number Masking (****5678)'],
                            ['fa-solid fa-database', 'Data Encryption (At Rest & In Transit)'],
                            ['fa-solid fa-clipboard-list', 'Activity Logs (View, Add, Edit, Transfer)'],
                            ['fa-solid fa-arrows-rotate', 'Automatic Data Backup (Daily)'],
                        ] as [$ico, $lbl])
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;padding:9px 12px;border:1px solid #E2E8F0;border-radius:10px;background:#F8FBFF;">
                                <span style="display:flex;align-items:center;gap:9px;font-size:12.5px;font-weight:600;color:#0B2863;">
                                    <i class="{{ $ico }}" style="color:#0052B4;font-size:15px;width:18px;text-align:center;flex-shrink:0;"></i>
                                    <span>{{ $lbl }}</span>
                                </span>
                                <i class="fa-solid fa-circle-check" style="color:#16A34A;font-size:16px;flex-shrink:0;"></i>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bnk-lock-card">
                    <div class="bnk-lock-strip">
                        <div class="bnk-tab-group">
                            <div class="bnk-section-tab" style="min-width:270px;">
                                <span class="bnk-tab-ico"><i class="fa-solid fa-server"></i></span>
                                <span>Data Storage Strategy &mdash; Online or Offline?</span>
                            </div>
                            <svg class="bnk-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>

                    <div style="padding:16px 18px;display:grid;grid-template-columns:1fr 1fr;gap:14px;" class="bnk-storage-grid">
                        <div @click="storageMode = 'cloud'"
                             :class="storageMode === 'cloud' ? 'bnk-storage-card is-cloud' : 'bnk-storage-card'">
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:10px;">
                                <span style="display:inline-flex;align-items:center;gap:7px;font-size:13px;font-weight:800;color:#15803D;">
                                    <i class="fa-solid fa-cloud" style="font-size:15px;"></i>
                                    <span>Online (Cloud) &ndash; Recommended</span>
                                </span>
                                <i :class="storageMode === 'cloud' ? 'fa-solid fa-circle-check' : 'fa-regular fa-circle'"
                                   style="color:#16A34A;font-size:17px;flex-shrink:0;"></i>
                            </div>
                            <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:6px;font-size:12px;color:#1E293B;font-weight:600;">
                                <li style="display:flex;align-items:center;gap:7px;"><i class="fa-solid fa-check" style="color:#16A34A;"></i><span>Secure &amp; Encrypted Data</span></li>
                                <li style="display:flex;align-items:center;gap:7px;"><i class="fa-solid fa-check" style="color:#16A34A;"></i><span>Access from Multiple Locations</span></li>
                                <li style="display:flex;align-items:center;gap:7px;"><i class="fa-solid fa-check" style="color:#16A34A;"></i><span>Auto Backup &amp; Disaster Recovery</span></li>
                                <li style="display:flex;align-items:center;gap:7px;"><i class="fa-solid fa-check" style="color:#16A34A;"></i><span>Higher Availability &amp; Reliability</span></li>
                            </ul>
                        </div>

                        <div @click="storageMode = 'local'"
                             :class="storageMode === 'local' ? 'bnk-storage-card is-local' : 'bnk-storage-card'">
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:10px;">
                                <span style="display:inline-flex;align-items:center;gap:7px;font-size:13px;font-weight:800;color:#0B2863;">
                                    <i class="fa-solid fa-desktop" style="font-size:14px;"></i>
                                    <span>Offline (Local)</span>
                                </span>
                                <i :class="storageMode === 'local' ? 'fa-solid fa-circle-check' : 'fa-regular fa-circle'"
                                   style="color:#0052B4;font-size:17px;flex-shrink:0;"></i>
                            </div>
                            <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:6px;font-size:12px;color:#334155;font-weight:600;">
                                <li style="display:flex;align-items:center;gap:7px;"><i class="fa-solid fa-check" style="color:#0052B4;"></i><span>Works Without Internet</span></li>
                                <li style="display:flex;align-items:center;gap:7px;"><i class="fa-solid fa-check" style="color:#0052B4;"></i><span>Full Control In-House</span></li>
                                <li style="display:flex;align-items:center;gap:7px;"><i class="fa-solid fa-check" style="color:#0052B4;"></i><span>Manual Backup Required</span></li>
                                <li style="display:flex;align-items:center;gap:7px;"><i class="fa-solid fa-triangle-exclamation" style="color:#DC2626;"></i><span>Risk of Data Loss (Hardware)</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div style="background:#ECFDF5;border:1.5px solid #86EFAC;border-radius:12px;padding:11px 16px;text-align:center;font-size:13px;color:#14532D;font-weight:600;box-shadow:0 2px 8px rgba(22,163,74,0.08);">
                <i class="fa-solid fa-circle-check" style="color:#16A34A;margin-right:6px;"></i>
                <strong>Our Recommendation:</strong> Use a Cloud / Online setup with strong security (role-based access, encryption and daily backup).
            </div>

        </div>
    </div>

    <style>
        .bnk-storage-card {
            border-radius: 12px;
            padding: 14px 16px;
            border: 1.5px solid #CBD5E1;
            background: #F8FAFC;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .bnk-storage-card:hover {
            border-color: #93C5FD;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
        }
        .bnk-storage-card.is-cloud {
            border: 2px solid #16A34A;
            background: linear-gradient(180deg, #F0FDF4 0%, #DCFCE7 100%);
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.12);
        }
        .bnk-storage-card.is-local {
            border: 2px solid #0052B4;
            background: linear-gradient(180deg, #EFF6FF 0%, #DBEAFE 100%);
            box-shadow: 0 4px 12px rgba(0, 82, 180, 0.12);
        }
        @media (max-width: 960px) {
            .bnk-bottom-info-grid { grid-template-columns: 1fr !important; }
        }
        @media (max-width: 640px) {
            .bnk-sec-items-grid, .bnk-storage-grid { grid-template-columns: 1fr !important; }
        }
    </style>
</x-app-layout>
