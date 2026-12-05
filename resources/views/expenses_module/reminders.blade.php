<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/expenses-module.css') }}">

    <div class="dcc-shell">
        <div class="dcc-container">
            <div class="dcc-header-row">
                <div class="dcc-header-left">
                    <div class="dcc-breadcrumb">
                        <a href="{{ route('dashboard') }}">Main Dashboard</a>
                        <span>&bull;</span>
                        <a href="{{ route('expenses.module.dashboard') }}">Expenses</a>
                        <span>&bull;</span>
                        <span>Upcoming Payment Reminders</span>
                    </div>
                    <h1 class="dcc-title">Upcoming Payment Reminders</h1>
                    <p class="dcc-subtitle">All unpaid &amp; scheduled items with due dates.</p>
                </div>
                <a href="{{ route('expenses.module.dashboard') }}" class="exp-btn-outline">&larr; Back to Dashboard</a>
            </div>

            <div class="dcc-card">
                <div class="dcc-card-body" style="padding: 0;">
                    <div class="exp-table-wrap">
                        <table class="exp-table">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Reference / Account</th>
                                    <th>Due Date</th>
                                    <th class="num">Amount</th>
                                    <th class="num">Paid</th>
                                    <th class="num">Pending</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reminders as $r)
                                    @php
                                        $overdue = $r->due_date && $r->due_date->isPast() && $r->status !== 'paid';
                                        $typeLabel = $categories[$r->module_category]['label'] ?? ucfirst(str_replace('_', ' ', $r->module_category));
                                    @endphp
                                    <tr>
                                        <td>{{ $typeLabel }}</td>
                                        <td>{{ $r->voucher_no }}@if($r->payee_name) &middot; {{ $r->payee_name }}@endif</td>
                                        <td>{{ $r->due_date ? $r->due_date->format('M d, Y') : '-' }}</td>
                                        <td class="num">PKR {{ number_format($r->amount, 2) }}</td>
                                        <td class="num">PKR {{ number_format($r->paid_amount_value, 2) }}</td>
                                        <td class="num">PKR {{ number_format($r->pending_amount_value, 2) }}</td>
                                        <td>
                                            @if($overdue)<span class="exp-badge exp-badge-overdue">Overdue</span>
                                            @elseif($r->status === 'paid')<span class="exp-badge exp-badge-paid">Paid</span>
                                            @elseif($r->status === 'cancelled')<span class="exp-badge exp-badge-cancelled">Cancelled</span>
                                            @else<span class="exp-badge exp-badge-pending">Pending</span>@endif
                                        </td>
                                        <td><a href="{{ route('expenses.module.category', $r->module_category) }}" class="exp-btn-outline" style="height:28px;padding:0 10px;font-size:0.72rem;">Open</a></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="8" class="exp-empty">No upcoming payment reminders.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @if($reminders->hasPages())
                <div class="exp-pagination">{{ $reminders->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
