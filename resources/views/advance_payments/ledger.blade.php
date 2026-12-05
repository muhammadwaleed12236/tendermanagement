<x-app-layout>
    <style>
        .adv-stmt-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px;
            background: #f8fafd;
            border: 1px solid #d5e0ec;
            border-radius: 10px;
            padding: 14px 18px;
            margin: 18px 0;
        }
        .adv-stmt-meta-lbl {
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            color: #64748b;
        }
        .adv-stmt-meta-val {
            font-size: 0.92rem;
            font-weight: 700;
            color: #0e2443;
            margin-top: 2px;
            word-break: break-word;
        }
        .adv-stamp-block {
            display: flex;
            justify-content: flex-end;
            margin-top: 26px;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .adv-stamp-inner {
            text-align: center;
            min-width: 190px;
        }
        .adv-summary-group {
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .adv-btn-whatsapp {
            background: #16a34a;
            border-color: #15803d;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(22, 163, 74, 0.24);
        }
        .adv-btn-whatsapp:hover {
            background: #15803d;
        }
        .adv-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 60;
            background: rgba(14, 36, 67, 0.55);
            backdrop-filter: blur(2px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .adv-mode-tabs {
            display: inline-flex;
            gap: 6px;
            background: #f1f5f9;
            padding: 4px;
            border-radius: 9px;
            border: 1px solid #d5e0ec;
            margin-bottom: 16px;
        }
        .adv-mode-tab {
            padding: 7px 14px;
            border-radius: 7px;
            font-size: 0.8rem;
            font-weight: 700;
            border: none;
            cursor: pointer;
            background: transparent;
            color: #475569;
        }
        .adv-mode-tab.is-active {
            background: #132c52;
            color: #ffffff;
        }
    </style>

    <div class="adv-shell" x-data="ledgerPageApp({{ $errors->any() && old('_form_type') === 'new_ledger' ? 'true' : 'false' }}, @js(old('ledger_mode', 'new')))">
        <div class="adv-container">
            @include('advance_payments._styles_and_tabs', [
                'pageTitle' => 'Customer Advance Ledger',
                'pageSubtitle' => 'Chronological debit/credit account statement with running balance, print sheet, and Excel export.'
            ])

            <div class="adv-module-layout">
                @include('advance_payments._sidebar')

                <div class="adv-main-content">
                    @include('advance_payments._quick_actions')

                    <!-- 1. Search Customer Statement & Ledger Actions Card (Hidden on Print) -->
            <div class="adv-card no-print">
                <div class="adv-card-head">
                    <div class="adv-card-head-title">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span>Customer Ledger Accounts &amp; Statement Search</span>
                    </div>
                    @if($canWrite)
                        <button type="button" @click="openNewLedger()" class="adv-btn adv-btn-primary" style="height: 34px; font-size: 0.8rem;">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                            New Ledger
                        </button>
                    @endif
                </div>
                <div class="adv-card-body">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 16px; align-items: end;">
                        <!-- Filter Ledger Table -->
                        <form method="GET" action="{{ route('advance-payments.ledger') }}" style="display: flex; flex-wrap: wrap; align-items: flex-end; gap: 10px;">
                            <div style="flex: 1 1 220px;">
                                <label for="ledger_list_search" class="adv-label">Filter Ledger List</label>
                                <input id="ledger_list_search" type="text" name="search" value="{{ $search }}" placeholder="Search customer, department, or code..." class="adv-input">
                            </div>
                            <button type="submit" class="adv-btn adv-btn-navy" style="height: 40px;">
                                Search Ledgers
                            </button>
                            @if($search !== '' || $selectedCustomer)
                                <a href="{{ route('advance-payments.ledger') }}" class="adv-btn adv-btn-outline" style="height: 40px;">
                                    Show All
                                </a>
                            @endif
                        </form>

                        <!-- Quick Open Customer Statement -->
                        <form method="GET" action="{{ route('advance-payments.ledger') }}" style="display: flex; flex-wrap: wrap; align-items: flex-end; gap: 10px;">
                            <div style="flex: 1 1 240px;">
                                <label for="ledger_customer_id" class="adv-label">Open Customer Statement</label>
                                <select id="ledger_customer_id" name="customer_id" class="adv-select" required>
                                    <option value="">-- Choose a Customer to View Statement --</option>
                                    @foreach($customers as $c)
                                        @php $p = $c['profile']; @endphp
                                        <option value="{{ $p['id'] }}" {{ $selectedCustomer && $selectedCustomer->id === $p['id'] ? 'selected' : '' }}>
                                            {{ $p['name'] }} ({{ $p['department'] }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="adv-btn adv-btn-primary" style="height: 40px;">
                                View Statement
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            @if(!$selectedCustomer || !$ledger)
                <!-- 2. Unified Ledgers Listing Table (Matches Dashboard Customer-Wise Advance Balances) -->
                <div class="adv-card">
                    <div class="adv-card-head">
                        <div class="adv-card-head-title">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            <span>Active Advance Ledgers</span>
                        </div>
                        <span style="font-size: 0.78rem; color: #cbd5e1; font-weight: 700;">
                            {{ $ledgerAccounts->count() }} {{ \Illuminate\Support\Str::plural('Ledger', $ledgerAccounts->count()) }}
                        </span>
                    </div>

                    <div class="adv-table-wrap">
                        <table class="adv-table">
                            <thead>
                                <tr>
                                    <th>Customer Name</th>
                                    <th>Department</th>
                                    <th>Mobile</th>
                                    <th style="text-align: center;">Entries</th>
                                    <th>Last Activity</th>
                                    <th style="text-align: right;">Total Debit</th>
                                    <th style="text-align: right;">Total Credit</th>
                                    <th style="text-align: right;">Net Outstanding</th>
                                    <th style="text-align: right;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ledgerAccounts as $row)
                                    <tr>
                                        <td style="font-weight: 700; color: #0e2443;">{{ $row['profile']['name'] }}</td>
                                        <td style="font-size: 0.82rem; color: #5b6b82;">{{ $row['profile']['department'] }}</td>
                                        <td style="font-size: 0.82rem; color: #475569;">{{ $row['profile']['mobile'] }}</td>
                                        <td style="text-align: center; font-weight: 700;">{{ $row['tx_count'] }}</td>
                                        <td style="white-space: nowrap; font-size: 0.8rem; color: #475569;">
                                            {{ $row['last_date'] ? $row['last_date']->format('d-M-Y') : '-' }}
                                        </td>
                                        <td style="text-align: right; white-space: nowrap;" class="adv-debit">PKR {{ number_format($row['total_debit'], 2) }}</td>
                                        <td style="text-align: right; white-space: nowrap;" class="adv-credit">PKR {{ number_format($row['total_credit'], 2) }}</td>
                                        <td style="text-align: right; white-space: nowrap;" class="adv-balance">PKR {{ number_format($row['balance'], 2) }}</td>
                                        <td style="text-align: right; white-space: nowrap;">
                                            <div style="display: inline-flex; align-items: center; gap: 6px;">
                                                <a href="{{ route('advance-payments.ledger', ['customer_id' => $row['profile']['id']]) }}" class="adv-btn-edit-sm" style="text-decoration: none; display: inline-flex; align-items: center;">
                                                    View Ledger
                                                </a>
                                                <a href="{{ route('advance-payments.ledger.print', ['customer_id' => $row['profile']['id']]) }}" target="_blank" class="adv-btn adv-btn-outline" style="height: 30px; padding: 0 10px; font-size: 0.76rem;">
                                                    PDF
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" style="text-align: center; padding: 48px 20px; color: #64748b;">
                                            <div style="font-size: 1rem; font-weight: 800; color: #0e2443; margin-bottom: 6px;">
                                                {{ $search !== '' ? 'No ledgers matched "' . e($search) . '"' : 'No Ledger Accounts Found' }}
                                            </div>
                                            <p style="font-size: 0.85rem; max-width: 460px; margin: 0 auto 14px;">
                                                Use <strong>New Ledger</strong> to open a customer advance ledger or select an existing customer above.
                                            </p>
                                            @if($canWrite)
                                                <button type="button" @click="openNewLedger()" class="adv-btn adv-btn-primary">
                                                    + New Ledger
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <!-- 2. Print, WhatsApp, Company & Export Actions Bar (Hidden on Print) -->
                <div class="no-print" style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px;">
                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px;">
                        <a href="{{ route('advance-payments.ledger') }}" class="adv-btn adv-btn-outline">
                            &larr; All Ledgers
                        </a>
                        <a href="{{ route('advance-payments.register', ['customer_id' => $selectedCustomer->id]) }}#tx-form" class="adv-btn adv-btn-outline">
                            + Add Advance Entry
                        </a>
                        <a href="{{ route('advance-payments.receive-payment', ['customer_id' => $selectedCustomer->id]) }}" class="adv-btn adv-btn-outline">
                            Receive Payment
                        </a>
                    </div>

                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 10px;">
                        <!-- Dynamic Associated Company Switcher for Statement Branding & Stamp -->
                        <form method="GET" action="{{ route('advance-payments.ledger') }}" style="display: inline-flex; align-items: center; gap: 6px;">
                            <input type="hidden" name="customer_id" value="{{ $selectedCustomer->id }}">
                            <label for="ledger_company_id" style="font-size: 0.74rem; font-weight: 800; color: #475569; text-transform: uppercase;">Company:</label>
                            <select id="ledger_company_id" name="company_id" onchange="this.form.submit()" class="adv-select" style="height: 38px; width: auto; min-width: 210px; font-weight: 700;">
                                @foreach($companies as $comp)
                                    <option value="{{ $comp->id }}" {{ $businessCompany && $businessCompany->id === $comp->id ? 'selected' : '' }}>
                                        {{ $comp->company_name }}
                                    </option>
                                @endforeach
                            </select>
                        </form>

                        <a href="{{ route('advance-payments.ledger.print', ['customer_id' => $selectedCustomer->id, 'company_id' => $businessCompany?->id, 'autoprint' => 1]) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="adv-btn adv-btn-emerald">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            Print Ledger Statement
                        </a>

                        <button type="button" onclick="sendStatementToWhatsApp()" class="adv-btn adv-btn-whatsapp">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.26-1.38c1.45.79 3.08 1.21 4.78 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.79 14.08c-.24.68-1.42 1.3-1.97 1.38-.5.07-1.13.1-1.82-.12-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.38-.15-.2-1.18-1.57-1.18-3 0-1.43.75-2.13 1.01-2.42.27-.29.58-.36.77-.36.19 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.82 2 .89 2.15.07.15.12.32.02.52-.1.2-.15.32-.29.49-.15.17-.3.38-.43.51-.15.15-.3.31-.13.6.17.29.75 1.24 1.61 2.01 1.11.99 2.04 1.3 2.33 1.45.29.15.46.12.63-.07.17-.2.73-.85.92-1.14.19-.29.39-.24.66-.15.27.1 1.71.81 2 .95.29.15.49.22.56.34.07.12.07.7-.17 1.38z"/>
                            </svg>
                            Send to WhatsApp
                        </button>

                        <a href="{{ route('advance-payments.ledger.export', ['customer_id' => $selectedCustomer->id, 'company_id' => $businessCompany?->id]) }}" class="adv-btn adv-btn-navy">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Export to Excel
                        </a>
                    </div>
                </div>

                <div id="whatsapp-alert" class="adv-alert-error no-print" style="display: none;">
                    <span id="whatsapp-alert-text"></span>
                </div>

                <!-- 3. Printable Ledger Account Statement -->
                <div class="adv-card">
                    <div style="padding: 24px 28px;">
                        @include('advance_payments._ledger_statement_body')
                    </div>
                </div>

                <script>
                    function normalizeWhatsAppPhone(raw) {
                        const text = String(raw || '').trim();
                        if (!text || text === '-' || text.toLowerCase() === 'n/a') {
                            return null;
                        }
                        let cleaned = text.replace(/[^0-9+]/g, '');
                        if (cleaned.startsWith('00')) {
                            cleaned = cleaned.slice(2);
                        } else if (cleaned.startsWith('+')) {
                            cleaned = cleaned.slice(1);
                        }
                        cleaned = cleaned.replace(/\D/g, '');
                        if (!cleaned || cleaned.length < 7) {
                            return null;
                        }
                        if (cleaned.startsWith('0') && cleaned.length >= 10 && cleaned.length <= 11) {
                            cleaned = '92' + cleaned.slice(1);
                        } else if (cleaned.startsWith('3') && cleaned.length === 10) {
                            cleaned = '92' + cleaned;
                        }
                        if (cleaned.length < 10 || cleaned.length > 15) {
                            return null;
                        }
                        return cleaned;
                    }

                    function sendStatementToWhatsApp() {
                        const alertBox = document.getElementById('whatsapp-alert');
                        const alertText = document.getElementById('whatsapp-alert-text');
                        const rawPhone = @js($customerProfile['mobile'] ?? '');
                        const customerName = @js($customerProfile['name'] ?? 'Customer');
                        const companyName = @js($businessName);
                        const totalDebit = @js(number_format($ledger['total_debit'], 2));
                        const totalCredit = @js(number_format($ledger['total_credit'], 2));
                        const netOutstanding = @js(number_format($ledger['net_outstanding'], 2));
                        const generatedDate = @js(now()->format('d-M-Y'));

                        const normalized = normalizeWhatsAppPhone(rawPhone);
                        if (!normalized) {
                            alertText.textContent = 'No valid mobile number is saved for ' + customerName + '. Please update the customer contact number before opening WhatsApp.';
                            alertBox.style.display = 'block';
                            alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                            return;
                        }

                        alertBox.style.display = 'none';

                        const message = [
                            'Assalam-o-Alaikum ' + customerName + ',',
                            '',
                            'Please find your Advance Payment Ledger Statement summary from ' + companyName + ' (as of ' + generatedDate + '):',
                            '- Total Advance (Debit): PKR ' + totalDebit,
                            '- Total Returned / Paid (Credit): PKR ' + totalCredit,
                            '- Net Outstanding Balance: PKR ' + netOutstanding,
                            '',
                            'Thank you.'
                        ].join('\n');

                        const waUrl = 'https://wa.me/' + normalized + '?text=' + encodeURIComponent(message);
                        window.open(waUrl, '_blank', 'noopener,noreferrer');
                    }
                </script>
            @endif
                </div>
            </div>
        </div>

        <!-- New Ledger Modal -->
        @if($canWrite)
            <div x-show="newLedgerOpen"
                 x-cloak
                 class="adv-modal-overlay no-print"
                 @keydown.escape.window="newLedgerOpen = false">
                <div @click.outside="newLedgerOpen = false" class="adv-card" style="width: 100%; max-width: 680px; max-height: 90vh; display: flex; flex-direction: column;">
                    <div class="adv-card-head">
                        <div class="adv-card-head-title">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/></svg>
                            <span>Add New Customer Ledger</span>
                        </div>
                        <button type="button" @click="newLedgerOpen = false" style="background: none; border: none; color: #ffffff; font-size: 1.3rem; cursor: pointer;">&times;</button>
                    </div>

                    <form method="POST" action="{{ route('advance-payments.ledger.store') }}" class="adv-card-body" style="overflow-y: auto;">
                        @csrf
                        <input type="hidden" name="_form_type" value="new_ledger">
                        <input type="hidden" name="ledger_mode" :value="ledgerMode">

                        <div class="adv-mode-tabs">
                            <button type="button" class="adv-mode-tab" :class="ledgerMode === 'new' ? 'is-active' : ''" @click="ledgerMode = 'new'">
                                Create New Customer Ledger
                            </button>
                            <button type="button" class="adv-mode-tab" :class="ledgerMode === 'existing' ? 'is-active' : ''" @click="ledgerMode = 'existing'">
                                Link Existing Customer
                            </button>
                        </div>

                        <div x-show="ledgerMode === 'existing'" style="margin-bottom: 16px;">
                            <label for="nl_department_id" class="adv-label">Select Existing Customer / Department <span class="adv-req">*</span></label>
                            <select id="nl_department_id" name="department_id" class="adv-select" :disabled="ledgerMode !== 'existing'" :required="ledgerMode === 'existing'">
                                <option value="">-- Select Customer / Department --</option>
                                @foreach($customers as $c)
                                    @php $p = $c['profile']; @endphp
                                    <option value="{{ $p['id'] }}" {{ (string) old('department_id') === (string) $p['id'] ? 'selected' : '' }}>
                                        {{ $p['name'] }} ({{ $p['department'] }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div x-show="ledgerMode === 'new'" class="adv-form-grid-2" style="margin-bottom: 16px;">
                            <div>
                                <label for="nl_customer_name" class="adv-label">Customer / Ledger Name <span class="adv-req">*</span></label>
                                <input id="nl_customer_name" type="text" name="customer_name" value="{{ old('customer_name') }}" placeholder="e.g. Accountant General Pakistan Revenue" class="adv-input" :disabled="ledgerMode !== 'new'" :required="ledgerMode === 'new'">
                            </div>
                            <div>
                                <label for="nl_cost_center_code" class="adv-label">Cost Center Code</label>
                                <input id="nl_cost_center_code" type="text" name="cost_center_code" value="{{ old('cost_center_code') }}" maxlength="20" placeholder="Optional (auto-generated if blank)" class="adv-input" :disabled="ledgerMode !== 'new'">
                            </div>
                            <div>
                                <label for="nl_department_title" class="adv-label">Department / Office Title</label>
                                <input id="nl_department_title" type="text" name="department_title" value="{{ old('department_title') }}" placeholder="Official department or office description" class="adv-input" :disabled="ledgerMode !== 'new'">
                            </div>
                            <div>
                                <label for="nl_mobile" class="adv-label">Mobile Number</label>
                                <input id="nl_mobile" type="text" name="mobile" value="{{ old('mobile') }}" placeholder="e.g. 0300-1234567" class="adv-input" :disabled="ledgerMode !== 'new'">
                            </div>
                            <div>
                                <label for="nl_contact_person" class="adv-label">Contact Person</label>
                                <input id="nl_contact_person" type="text" name="contact_person" value="{{ old('contact_person') }}" placeholder="Focal person name" class="adv-input" :disabled="ledgerMode !== 'new'">
                            </div>
                            <div>
                                <label for="nl_city" class="adv-label">City / Address</label>
                                <input id="nl_city" type="text" name="city" value="{{ old('city') }}" placeholder="e.g. Islamabad / Karachi" class="adv-input" :disabled="ledgerMode !== 'new'">
                            </div>
                        </div>

                        <div class="adv-form-grid-2" style="border-top: 1px solid #e2e8f0; padding-top: 16px;">
                            <div>
                                <label for="nl_company_id" class="adv-label">Associated Company (Stamp &amp; Branding)</label>
                                <select id="nl_company_id" name="company_id" class="adv-select">
                                    @foreach($companies as $comp)
                                        <option value="{{ $comp->id }}" {{ (string) old('company_id', $businessCompany?->id) === (string) $comp->id ? 'selected' : '' }}>
                                            {{ $comp->company_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="nl_transaction_type" class="adv-label">Opening Entry Type <span class="adv-req">*</span></label>
                                <select id="nl_transaction_type" name="transaction_type" required class="adv-select">
                                    <option value="debit" {{ old('transaction_type', 'debit') === 'debit' ? 'selected' : '' }}>Advance Given (Debit)</option>
                                    <option value="credit" {{ old('transaction_type') === 'credit' ? 'selected' : '' }}>Advance Returned (Credit)</option>
                                </select>
                            </div>
                            <div>
                                <label for="nl_amount" class="adv-label">Opening Amount (PKR)</label>
                                <input id="nl_amount" type="number" name="amount" step="0.01" min="0" value="{{ old('amount', '0.00') }}" placeholder="0.00" class="adv-input">
                            </div>
                            <div>
                                <label for="nl_date" class="adv-label">Opening Date <span class="adv-req">*</span></label>
                                <input id="nl_date" type="date" name="transaction_date" required value="{{ old('transaction_date', now()->toDateString()) }}" class="adv-input">
                            </div>
                        </div>

                        <div style="margin-top: 14px;">
                            <label for="nl_description" class="adv-label">Description / Remarks</label>
                            <input id="nl_description" type="text" name="description" maxlength="1000" value="{{ old('description') }}" placeholder="Opening Ledger Account (leave blank for default)" class="adv-input">
                        </div>

                        <div style="margin-top: 20px; display: flex; justify-content: flex-end; gap: 10px;">
                            <button type="button" @click="newLedgerOpen = false" class="adv-btn adv-btn-outline">Cancel</button>
                            <button type="submit" class="adv-btn adv-btn-primary">Save Ledger</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <script>
        function ledgerPageApp(initialOpen, initialMode) {
            return {
                newLedgerOpen: Boolean(initialOpen),
                ledgerMode: initialMode || 'new',
                openNewLedger() {
                    this.newLedgerOpen = true;
                }
            };
        }
    </script>
</x-app-layout>
