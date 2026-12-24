<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="{{ asset('css/banks-module.css') }}">

@php
    $activeTab = $activeTab ?? 'overview';
    $isUnlocked = $isUnlocked ?? false;
    $unlockRemaining = $unlockRemaining ?? 0;
@endphp

{{-- 1. MASTER HEADER BANNER (Locked PDF Standard) --}}
<div class="bnk-banner">
    <svg class="bnk-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
        <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#38BDF8" fill-opacity="0.24"/>
    </svg>

    <div class="bnk-banner-secretariat" aria-hidden="true">
        <svg width="210" height="86" viewBox="0 0 240 90" fill="none">
            <path d="M120 12L120 6M120 12C100 12 86 24 84 42H156C154 24 140 12 120 12Z" stroke="#FFFFFF" stroke-width="2" fill="#FFFFFF" fill-opacity="0.2"/>
            <rect x="82" y="42" width="76" height="6" fill="#FFFFFF" />
            <rect x="88" y="51" width="5" height="21" fill="#FFFFFF" />
            <rect x="102" y="51" width="5" height="21" fill="#FFFFFF" />
            <rect x="118" y="51" width="5" height="21" fill="#FFFFFF" />
            <rect x="134" y="51" width="5" height="21" fill="#FFFFFF" />
            <rect x="144" y="51" width="5" height="21" fill="#FFFFFF" />
            <rect x="84" y="72" width="72" height="14" fill="#FFFFFF" />
            <path d="M114 86V78C114 74.8 116.7 72.5 120 72.5C123.3 72.5 126 74.8 126 78V86H114Z" fill="#0066CC" />
            <rect x="38" y="54" width="46" height="32" fill="#FFFFFF" fill-opacity="0.92" />
            <rect x="36" y="51" width="48" height="3" fill="#FFFFFF" />
            <rect x="156" y="54" width="46" height="32" fill="#FFFFFF" fill-opacity="0.92" />
            <rect x="156" y="51" width="48" height="3" fill="#FFFFFF" />
        </svg>
    </div>

    <div class="bnk-banner-left">
        <div class="bnk-banner-icon" aria-hidden="true">
            <i class="fa-solid fa-building-columns"></i>
        </div>
        <div class="bnk-banner-divider" aria-hidden="true"></div>
        <div style="min-width:0;">
            <h1 class="bnk-title">{{ $pageTitle ?? 'Bank Accounts & Vaults' }}</h1>
            <p class="bnk-subtitle">{{ $pageSubtitle ?? 'Manage commercial bank accounts, cash vaults, fund transfers, statements & security controls' }}</p>
        </div>
    </div>

    <div class="bnk-banner-actions">
        @if($activeTab === 'overview')
            <a href="{{ route('banks.reports.export', ['mode' => 'register']) }}" class="bnk-banner-btn">
                <i class="fa-solid fa-file-arrow-down"></i>
                <span>Export</span>
            </a>
        @endif
        <a href="{{ route('banks.security') }}" class="bnk-banner-btn">
            <i class="fa-solid fa-shield-halved"></i>
            <span>Security Settings</span>
        </a>
        @if($isUnlocked)
            <form method="POST" action="{{ route('banks.lock') }}" style="margin:0;">
                @csrf
                <button type="submit" class="bnk-banner-btn" style="background:#FEF2F2;border-color:#FCA5A5;color:#B91C1C;">
                    <i class="fa-solid fa-eye-slash"></i>
                    <span>Hide Balances ({{ ceil($unlockRemaining / 60) }}m)</span>
                </button>
            </form>
        @else
            <button type="button" onclick="openUnlockBalanceModal()" class="bnk-banner-btn">
                <i class="fa-solid fa-eye"></i>
                <span>Show Balance</span>
            </button>
        @endif
    </div>
</div>

{{-- 2. CONSISTENT TOP TAB NAVIGATION BAR (Single Row With Inline Filter) --}}
<style>
    .bnk-tabs-bar {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        flex-wrap: nowrap !important;
        width: 100% !important;
        gap: 6px !important;
        padding: 7px 10px !important;
        overflow-x: auto;
        scrollbar-width: none;
    }
    .bnk-tabs-bar::-webkit-scrollbar { display: none; }
    .bnk-tabs-bar .bnk-tab-pill {
        flex: 1 1 auto !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        text-align: center !important;
        padding: 7px 10px !important;
        font-size: 12px !important;
        gap: 6px !important;
        white-space: nowrap !important;
    }
    @media (max-width: 1120px) {
        .bnk-tabs-bar { flex-wrap: wrap !important; }
    }
</style>
<div class="bnk-tabs-bar">
    <a href="{{ route('banks.index') }}" class="bnk-tab-pill {{ $activeTab === 'overview' ? 'is-active' : '' }}">
        <i class="fa-solid fa-building-columns"></i>
        <span>Bank Accounts &amp; Vaults</span>
    </a>
    <a href="{{ route('banks.manage', ['section' => 'bank']) }}" class="bnk-tab-pill {{ $activeTab === 'manage' ? 'is-active' : '' }}">
        <i class="fa-solid fa-square-plus"></i>
        <span>Add / Manage Bank</span>
    </a>
    <a href="{{ route('banks.manage', ['section' => 'vault']) }}" class="bnk-tab-pill {{ $activeTab === 'vaults' ? 'is-active' : '' }}">
        <i class="fa-solid fa-vault"></i>
        <span>Vaults (Cash)</span>
    </a>
    <a href="{{ route('banks.transactions') }}" class="bnk-tab-pill {{ $activeTab === 'transactions' ? 'is-active' : '' }}">
        <i class="fa-solid fa-right-left"></i>
        <span>Transactions &amp; Transfer</span>
    </a>
    <a href="{{ route('banks.reports') }}" class="bnk-tab-pill {{ $activeTab === 'reports' ? 'is-active' : '' }}">
        <i class="fa-solid fa-chart-column"></i>
        <span>Reports</span>
    </a>
    <a href="{{ route('banks.security') }}" class="bnk-tab-pill {{ $activeTab === 'security' ? 'is-active' : '' }}">
        <i class="fa-solid fa-shield-halved"></i>
        <span>Security</span>
    </a>
    <a href="{{ route('banks.audit-logs') }}" class="bnk-tab-pill {{ $activeTab === 'audit_logs' ? 'is-active' : '' }}">
        <i class="fa-solid fa-clipboard-list"></i>
        <span>Audit Logs</span>
    </a>
    <form method="GET" action="{{ route('banks.index') }}" style="margin:0;display:flex;align-items:center;flex-shrink:0;">
        <select name="filter_type" onchange="this.form.submit()" class="bnk-select" style="height:34px;min-width:136px;width:136px;font-size:12px;font-weight:700;border-radius:10px;border:1.5px solid #9DC0EC;background:#FFFFFF;color:#0B2863;padding-left:10px;padding-right:26px;">
            <option value="">All Accounts</option>
            <option value="bank" {{ request('filter_type') === 'bank' ? 'selected' : '' }}>Banks Only</option>
            <option value="vault" {{ request('filter_type') === 'vault' ? 'selected' : '' }}>Vaults Only</option>
        </select>
    </form>
</div>

@if(session('success'))
    <div class="bnk-alert-success">
        <span><i class="fa-solid fa-circle-check" style="margin-right:6px;"></i>{{ session('success') }}</span>
        <button type="button" onclick="this.parentElement.remove()" style="border:none;background:none;font-size:18px;cursor:pointer;color:#14532D;">&times;</button>
    </div>
@endif
@if(session('error'))
    <div class="bnk-alert-error">
        <span><i class="fa-solid fa-circle-exclamation" style="margin-right:6px;"></i>{{ session('error') }}</span>
        <button type="button" onclick="this.parentElement.remove()" style="border:none;background:none;font-size:18px;cursor:pointer;color:#991B1B;">&times;</button>
    </div>
@endif
@if($errors->any())
    <div class="bnk-alert-error" style="flex-direction:column;align-items:flex-start;gap:4px;">
        @foreach($errors->all() as $err)
            <div><i class="fa-solid fa-circle-exclamation" style="margin-right:6px;"></i>{{ $err }}</div>
        @endforeach
    </div>
@endif

{{-- Shared Password Verification Modal for Unlocking Balances --}}
<div id="bnkUnlockBackdrop" class="bnk-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="bnkUnlockTitle" onclick="if(event.target === this) closeUnlockBalanceModal()">
    <div class="bnk-lock-card" style="width:100%;max-width:430px;box-shadow:0 24px 48px rgba(15,23,42,0.34);">
        <div class="bnk-lock-strip">
            <div class="bnk-tab-group">
                <div class="bnk-section-tab" style="min-width:210px;">
                    <span class="bnk-tab-ico"><i class="fa-solid fa-shield-halved"></i></span>
                    <span id="bnkUnlockTitle">Verify Password to Show Balances</span>
                </div>
                <svg class="bnk-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
            </div>
            <button type="button" onclick="closeUnlockBalanceModal()" style="background:none;border:none;font-size:20px;color:#475569;cursor:pointer;">&times;</button>
        </div>

        <form method="POST" action="{{ route('banks.unlock') }}" style="padding:20px;display:flex;flex-direction:column;gap:14px;">
            @csrf
            <div style="font-size:13px;color:#334155;font-weight:500;line-height:1.5;">
                For security, all Bank Account &amp; Cash Vault balances remain hidden by default. Enter Main System Admin password to reveal balances for <strong>5 minutes</strong>.
            </div>
            <div>
                <label class="bnk-form-lbl" style="display:block;margin-bottom:6px;">Main Admin Security Password <span style="color:#DC2626;">*</span></label>
                <input type="password" name="password" id="bnkUnlockPwdInput" required placeholder="Enter Primary System Admin password" class="bnk-input">
            </div>
            <div style="display:flex;justify-content:flex-end;gap:9px;margin-top:4px;">
                <button type="button" onclick="closeUnlockBalanceModal()" class="bnk-btn bnk-btn-outline">Cancel</button>
                <button type="submit" class="bnk-btn bnk-btn-blue">
                    <i class="fa-solid fa-lock-open"></i>
                    <span>Verify &amp; Show Balances</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openUnlockBalanceModal() {
        const el = document.getElementById('bnkUnlockBackdrop');
        if (el) {
            el.classList.add('is-open');
            setTimeout(() => document.getElementById('bnkUnlockPwdInput')?.focus(), 50);
        }
    }
    function closeUnlockBalanceModal() {
        const el = document.getElementById('bnkUnlockBackdrop');
        if (el) el.classList.remove('is-open');
    }
    function confirmBankDelete(formId, label) {
        if (typeof window.openConfirmDeleteModal === 'function') {
            window.openConfirmDeleteModal('Are you sure you want to delete "' + label + '"?', function () {
                document.getElementById(formId)?.submit();
            });
        } else if (confirm('Are you sure you want to delete this record?')) {
            document.getElementById(formId)?.submit();
        }
    }
</script>
