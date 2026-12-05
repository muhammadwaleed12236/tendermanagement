<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/expenses-module.css') }}">

    <div class="dcc-shell"
         x-data="expenseForm('{{ $category }}', '{{ route('expenses.module.store', $category) }}', '{{ route('expenses.module.dashboard') }}', {{ request()->query('open_create') ? 'true' : 'false' }})"
         x-init="init()">
        <div class="dcc-container">

            @if(session('success'))
                <div class="dcc-alert-success">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="dcc-alert-error"><span>{{ session('error') }}</span></div>
            @endif
            @if($errors->any())
                <div class="dcc-alert-error">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9 9a1 1 0 012 0v4a1 1 0 11-2 0V9zm1-5a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"/></svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <!-- Header -->
            <div class="dcc-header-row">
                <div class="dcc-header-left">
                    <div class="dcc-breadcrumb">
                        <a href="{{ route('dashboard') }}">Main Dashboard</a>
                        <span>&bull;</span>
                        <a href="{{ route('expenses.module.dashboard') }}">Expenses</a>
                        <span>&bull;</span>
                        <span>{{ $meta['label'] }}</span>
                    </div>
                    <h1 class="dcc-title">{{ $meta['label'] }}</h1>
                    <p class="dcc-subtitle">{{ $meta['description'] }}</p>
                </div>
                <div class="dcc-summary-card" style="min-width: 220px;">
                    <div class="dcc-summary-body">
                        <div class="dcc-summary-icon">
                            @include('expenses_module.partials.icon', ['name' => $meta['icon'] ?? 'office'])
                        </div>
                        <div>
                            <div class="dcc-summary-label">TOTAL</div>
                            <div class="dcc-summary-count" style="font-size: 1.1rem;">PKR {{ number_format($totals['total'], 2) }}</div>
                            <div class="dcc-summary-sub">{{ $totals['count'] }} record{{ $totals['count'] === 1 ? '' : 's' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search + Filters -->
            <div class="dcc-card">
                <div class="dcc-card-body">
                    <form method="GET" action="{{ route('expenses.module.category', $category) }}" class="exp-filters">
                        <div class="exp-search">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="exp-input">
                        </div>
                        <select name="status" class="exp-select" onchange="this.form.submit()">
                            <option value="">All Statuses</option>
                            <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        <select name="payment_source" class="exp-select" onchange="this.form.submit()">
                            <option value="">All Sources</option>
                            @foreach($paymentSources as $ps)
                                <option value="{{ $ps }}" {{ request('payment_source') === $ps ? 'selected' : '' }}>{{ $ps }}</option>
                            @endforeach
                        </select>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="exp-input" title="From date">
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="exp-input" title="To date">
                        @if($category === 'department_daily_expenses')
                            <select name="department_id" class="exp-select" onchange="this.form.submit()">
                                <option value="">All Departments</option>
                                @foreach($departments as $d)
                                    <option value="{{ $d->id }}" {{ (string) request('department_id') === (string) $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                                @endforeach
                            </select>
                            <select name="cost_centre" class="exp-select" onchange="this.form.submit()">
                                <option value="">All Cost Centres</option>
                                @foreach($costCentres as $cc)
                                    <option value="{{ $cc->code }}" {{ request('cost_centre') === $cc->code ? 'selected' : '' }}>{{ $cc->code }}</option>
                                @endforeach
                            </select>
                        @endif
                        <button type="submit" class="exp-btn-outline">Filter</button>
                        <a href="{{ route('expenses.module.category', $category) }}" class="exp-btn-outline">Reset</a>
                        <button type="button" class="exp-btn-primary" @click="openCreate()">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                            <span>Create Expense</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Summary -->
            <div class="exp-stat-grid" style="grid-template-columns: repeat(3, minmax(0,1fr));">
                <div class="dcc-stat-card dcc-border-blue">
                    <div class="dcc-stat-main"><div class="dcc-stat-label">Total</div><div class="dcc-stat-val">PKR {{ number_format($totals['total'], 2) }}</div></div>
                </div>
                <div class="dcc-stat-card dcc-border-navy">
                    <div class="dcc-stat-main"><div class="dcc-stat-label">Paid</div><div class="dcc-stat-val">PKR {{ number_format($totals['paid'], 2) }}</div></div>
                </div>
                <div class="dcc-stat-card dcc-border-purple">
                    <div class="dcc-stat-main"><div class="dcc-stat-label">Pending</div><div class="dcc-stat-val">PKR {{ number_format($totals['pending'], 2) }}</div></div>
                </div>
            </div>

            <!-- Records table -->
            <div class="dcc-card">
                <div class="dcc-card-head">
                    <div class="dcc-card-title-row">
                        <div class="dcc-card-icon">@include('expenses_module.partials.icon', ['name' => $meta['icon'] ?? 'office'])</div>
                        <div><h2 class="dcc-card-title">{{ $meta['label'] }} Records</h2></div>
                    </div>
                </div>
                <div class="dcc-card-body" style="padding: 0;">
                    <div class="exp-table-wrap">
                        <table class="exp-table">
                            <thead>
                                <tr>
                                    @if($category !== 'credit_card_payments')
                                    <th>Form ID</th>
                                    <th>Date</th>
                                    @endif
                                    @if($category === 'home_expenses')
                                        <th>Expense Type</th><th>Paid To / Store</th><th>Household Member</th><th>Payment Source</th>
                                    @elseif($category === 'office_expenses')
                                        <th>Category</th><th>Payee / Vendor</th><th>Department / Office</th><th>Bill / Invoice #</th><th>Payment Source</th>
                                    @elseif($category === 'department_daily_expenses')
                                        <th>Cost Centre</th><th>Department</th><th>Payment Source</th>
                                    @elseif($category === 'credit_card_payments')
                                        <th>Card / Bank</th><th>Last 4</th><th>Payment Date</th><th>Due Date</th><th>Total Bill</th><th class="num">Paid</th><th class="num">Pending</th>
                                    @elseif($category === 'utilities')
                                        <th>Utility Type</th><th>Consumer #</th><th>Billing Month</th><th>Due Date</th><th>Bill Amount</th><th class="num">Paid</th><th>Payment Date</th><th>Payment Source</th>
                                    @endif
                                    @if(!in_array($category, ['credit_card_payments', 'utilities'], true))
                                        <th class="num">Amount (PKR)</th>
                                    @elseif($category === 'credit_card_payments')
                                        {{-- totals already shown --}}
                                    @elseif($category === 'utilities')
                                        <th class="num">Pending</th>
                                    @endif
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($expenses as $e)
                                    @php $m = $e->meta ?? []; @endphp
                                    <tr>
                                        @if($category !== 'credit_card_payments')
                                        <td><strong>{{ $e->voucher_no }}</strong></td>
                                        <td>{{ $e->expense_date ? $e->expense_date->format('M d, Y') : '-' }}</td>
                                        @endif

                                        @if($category === 'home_expenses')
                                            <td>{{ $m['expense_type'] ?? $e->title }}</td>
                                            <td>{{ $m['paid_to_store'] ?? $e->payee_name ?? '-' }}</td>
                                            <td>{{ $m['household_member'] ?? '-' }}</td>
                                            <td>{{ $e->payment_source ?: '-' }}</td>
                                        @elseif($category === 'office_expenses')
                                            <td>{{ $m['expense_category'] ?? '-' }}</td>
                                            <td>{{ $e->payee_name ?? '-' }}</td>
                                            <td>{{ $e->department?->name ?? ($m['department'] ?? '-') }}</td>
                                            <td>{{ $m['bill_invoice_number'] ?? '-' }}</td>
                                            <td>{{ $e->payment_source ?: '-' }}</td>
                                        @elseif($category === 'department_daily_expenses')
                                            <td>{{ $e->cost_centre ?? '-' }}</td>
                                            <td>{{ $e->department?->name ?? '-' }}</td>
                                            <td>{{ $e->payment_source ?: '-' }}</td>
                                        @elseif($category === 'credit_card_payments')
                                            <td><strong>{{ $m['card_name'] ?? $e->payee_name ?? '-' }}</strong></td>
                                            <td>**** {{ $m['card_last4'] ?? '----' }}</td>
                                            <td>{{ $e->expense_date ? $e->expense_date->format('M d, Y') : '-' }}</td>
                                            <td>{{ $e->due_date ? $e->due_date->format('M d, Y') : '-' }}</td>
                                            <td class="num">PKR {{ number_format($e->amount, 2) }}</td>
                                            <td class="num">PKR {{ number_format($e->paid_amount_value, 2) }}</td>
                                            <td class="num">PKR {{ number_format($e->pending_amount_value, 2) }}</td>
                                        @elseif($category === 'utilities')
                                            <td>{{ $m['utility_type'] ?? $e->title }}</td>
                                            <td>{{ $m['consumer_number'] ?? '-' }}</td>
                                            <td>{{ $m['billing_month'] ?? '-' }}</td>
                                            <td>{{ $e->due_date ? $e->due_date->format('M d, Y') : '-' }}</td>
                                            <td class="num">PKR {{ number_format($e->amount, 2) }}</td>
                                            <td class="num">PKR {{ number_format($e->paid_amount_value, 2) }}</td>
                                            <td>{{ !empty($m['payment_date']) ? \Carbon\Carbon::parse($m['payment_date'])->format('M d, Y') : '-' }}</td>
                                            <td>{{ $e->payment_source ?: '-' }}</td>
                                            <td class="num">PKR {{ number_format($e->pending_amount_value, 2) }}</td>
                                        @endif

                                        @if(!in_array($category, ['credit_card_payments', 'utilities'], true))
                                            <td class="num">PKR {{ number_format($e->amount, 2) }}</td>
                                        @endif

                                        <td style="max-width: 220px;">{{ \Illuminate\Support\Str::limit($e->description, 70) ?: '-' }}</td>
                                        <td>
                                            @if($e->status === 'paid')<span class="exp-badge exp-badge-paid">Paid</span>
                                            @elseif($e->status === 'cancelled')<span class="exp-badge exp-badge-cancelled">Cancelled</span>
                                            @else<span class="exp-badge exp-badge-pending">Pending</span>@endif
                                        </td>
                                        <td>
                                            <div class="exp-actions">
                                                <button type="button" class="exp-icon-btn" title="Edit" @click="openEdit({{ $e->id }})">
                                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                                </button>
                                                <form action="{{ route('expenses.module.destroy', [$category, $e->id]) }}" method="POST" onsubmit="return confirm('Delete this expense permanently?');" style="margin:0;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="exp-icon-btn" title="Delete" style="color:#be123c;">
                                                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="14" class="exp-empty">No records found. Click &ldquo;Create Expense&rdquo; to add one.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @if($expenses->hasPages())
                <div class="exp-pagination">{{ $expenses->links() }}</div>
            @endif

            @include('expenses_module.partials.expense_modal', [
                'category' => $category,
                'meta' => $meta,
                'departments' => $departments,
                'costCentres' => $costCentres,
                'paymentSources' => $paymentSources,
                'nextFormId' => $nextFormId,
            ])
        </div>
    </div>

    <script>
        function expenseForm(category, storeUrl, baseUrl, autoOpen) {
            return {
                open: false,
                isEdit: false,
                submitting: false,
                category: category,
                storeUrl: storeUrl,
                formAction: storeUrl,
                editBase: baseUrl,
                data: { meta: {}, status: 'paid', paid_amount: '', amount: '', description: '', payment_source: '', department_id: '', cost_centre: '', due_date: '', expense_date: '' },
                init() {
                    if (autoOpen) { this.openCreate(); }
                },
                blank() {
                    return { meta: {}, status: 'paid', paid_amount: '', amount: '', description: '', payment_source: '', department_id: '', cost_centre: '', due_date: '', expense_date: '', payment_date: '', voucher_no: '' };
                },
                openCreate() {
                    this.isEdit = false;
                    this.data = this.blank();
                    this.formAction = this.storeUrl;
                    this.open = true;
                },
                openEdit(id) {
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                    fetch('{{ url('/expenses-module') }}/' + this.category + '/' + id + '/edit', {
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }
                    })
                    .then(r => r.json())
                    .then(e => {
                        let meta = {};
                        try { meta = e.meta ? (typeof e.meta === 'string' ? JSON.parse(e.meta) : e.meta) : {}; } catch (err) { meta = {}; }
                        this.data = {
                            meta: meta,
                            status: e.status || 'paid',
                            paid_amount: e.paid_amount ?? '',
                            amount: e.amount ?? '',
                            description: e.description || '',
                            payment_source: e.payment_source || '',
                            department_id: e.department_id ? String(e.department_id) : '',
                            cost_centre: e.cost_centre || '',
                            due_date: e.due_date ? String(e.due_date).substring(0, 10) : '',
                            expense_date: e.expense_date ? String(e.expense_date).substring(0, 10) : '',
                            payment_date: meta.payment_date ? String(meta.payment_date).substring(0, 10) : (e.expense_date ? String(e.expense_date).substring(0, 10) : ''),
                            voucher_no: e.voucher_no || '',
                            payee_name: e.payee_name || '',
                        };
                        this.isEdit = true;
                        this.formAction = '{{ url('/expenses-module') }}/' + this.category + '/' + id;
                        this.open = true;
                    })
                    .catch(() => {});
                }
            };
        }
    </script>
</x-app-layout>
