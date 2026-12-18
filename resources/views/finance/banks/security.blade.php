<x-app-layout>
    <div class="bnk-shell">
        <div class="bnk-container">

            @include('finance.banks.partials.header_tabs', [
                'pageTitle' => 'Bank Accounts & Vaults',
                'pageSubtitle' => 'Role-Based Access Control (RBAC), balance password lock & data protection matrix',
                'activeTab' => 'security',
                'isUnlocked' => $isUnlocked,
                'unlockRemaining' => $unlockRemaining,
            ])

            {{-- Balance Privacy Control Card --}}
            <div class="bnk-security-strip">
                <div style="display:flex;align-items:center;gap:10px;font-size:13px;font-weight:700;color:#0B2863;">
                    <i class="fa-solid {{ $isUnlocked ? 'fa-lock-open' : 'fa-lock' }}" style="color:{{ $isUnlocked ? '#16A34A' : '#0052B4' }};font-size:17px;"></i>
                    <span>Current Session Status: <strong>{{ $isUnlocked ? 'Unlocked (' . ceil($unlockRemaining / 60) . ' min remaining)' : 'Locked (Amounts Hidden)' }}</strong></span>
                </div>
                <div style="display:flex;gap:8px;">
                    @if($isUnlocked)
                        <form method="POST" action="{{ route('banks.lock') }}">
                            @csrf
                            <button type="submit" class="bnk-btn bnk-btn-red"><i class="fa-solid fa-eye-slash"></i><span>Lock &amp; Hide Balances Now</span></button>
                        </form>
                    @else
                        <button type="button" onclick="openUnlockBalanceModal()" class="bnk-btn bnk-btn-blue"><i class="fa-solid fa-key"></i><span>Unlock via Password</span></button>
                    @endif
                </div>
            </div>

            {{-- Permission Matrix Table (PDF Section 9.2) --}}
            <div class="bnk-lock-card">
                <div class="bnk-lock-strip">
                    <div class="bnk-tab-group">
                        <div class="bnk-section-tab" style="min-width:260px;">
                            <span class="bnk-tab-ico"><i class="fa-solid fa-user-shield"></i></span>
                            <span>Security &amp; Permission Matrix</span>
                        </div>
                        <svg class="bnk-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>
                </div>

                <div class="bnk-table-wrap">
                    <div class="bnk-table-outer">
                        <table class="bnk-table">
                            <thead>
                                <tr>
                                    <th>Permission</th>
                                    <th>Admin</th>
                                    <th>Accounts Manager</th>
                                    <th>Accountant</th>
                                    <th>Vault Custodian</th>
                                    <th>Viewer / Auditor</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach([
                                    ['View Register', 'Yes', 'Yes', 'Yes', 'Own Vault', 'Yes'],
                                    ['Add / Edit Account', 'Yes', 'Yes', 'No', 'No', 'No'],
                                    ['Delete / Inactive', 'Yes', 'No', 'No', 'No', 'No'],
                                    ['Add Transaction', 'Yes', 'Yes', 'Yes', 'Own Vault', 'No'],
                                    ['Funds Transfer', 'Yes', 'Yes', 'Up to Limit', 'No', 'No'],
                                    ['Show Balance (Password Verified)', 'Yes', 'Yes', 'If Permitted', 'Own Vault', 'If Permitted'],
                                    ['Reports / Export', 'Yes', 'Yes', 'Limited', 'No', 'Yes'],
                                    ['Audit Logs', 'Yes', 'View Only', 'No', 'No', 'View Only'],
                                ] as $row)
                                    <tr>
                                        <td style="font-weight:700;color:#0B2863;">{{ $row[0] }}</td>
                                        @for($i = 1; $i <= 5; $i++)
                                            <td>
                                                @if($row[$i] === 'Yes')
                                                    <span class="bnk-badge bnk-badge-active"><i class="fa-solid fa-check"></i> Yes</span>
                                                @elseif($row[$i] === 'No')
                                                    <span class="bnk-badge bnk-badge-inactive">No</span>
                                                @else
                                                    <span class="bnk-badge" style="background:#EFF6FF;color:#1D4ED8;border-color:#93C5FD;">{{ $row[$i] }}</span>
                                                @endif
                                            </td>
                                        @endfor
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
