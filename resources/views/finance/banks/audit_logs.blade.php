<x-app-layout>
    <div class="bnk-shell">
        <div class="bnk-container">

            @include('finance.banks.partials.header_tabs', [
                'pageTitle' => 'Bank Accounts & Vaults',
                'pageSubtitle' => 'Read-only immutable audit trail of all account, vault, transfer, unlock & export events',
                'activeTab' => 'audit_logs',
                'isUnlocked' => $isUnlocked,
                'unlockRemaining' => $unlockRemaining,
            ])

            <div class="bnk-lock-card">
                <div class="bnk-lock-strip">
                    <div class="bnk-tab-group">
                        <div class="bnk-section-tab" style="min-width:240px;">
                            <span class="bnk-tab-ico"><i class="fa-solid fa-clipboard-list"></i></span>
                            <span>Finance &amp; Bank Audit Logs</span>
                        </div>
                        <svg class="bnk-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>

                    <form method="GET" action="{{ route('banks.audit-logs') }}" class="bnk-strip-right">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search logs, user, action..." class="bnk-input" style="height:34px;width:210px;font-size:12.5px;">
                        <select name="action_filter" onchange="this.form.submit()" class="bnk-select" style="height:34px;width:160px;font-size:12.5px;">
                            <option value="">All Actions</option>
                            @foreach($actions as $act)
                                <option value="{{ $act }}" {{ request('action_filter') === $act ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $act)) }}</option>
                            @endforeach
                        </select>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="bnk-input" style="height:34px;width:140px;font-size:12px;">
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="bnk-input" style="height:34px;width:140px;font-size:12px;">
                        <button type="submit" class="bnk-btn bnk-btn-blue" style="height:34px;">Filter</button>
                        <a href="{{ route('banks.audit-logs') }}" class="bnk-btn bnk-btn-outline" style="height:34px;">Reset</a>
                    </form>
                </div>

                <div class="bnk-table-wrap">
                    <div class="bnk-table-outer">
                        <table class="bnk-table">
                            <thead>
                                <tr>
                                    <th style="white-space:nowrap;">Sr. No.</th>
                                    <th>Date &amp; Time</th>
                                    <th>User</th>
                                    <th>Role</th>
                                    <th>Action</th>
                                    <th>Description / Remarks</th>
                                    <th>IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($logs as $idx => $log)
                                    <tr>
                                        <td style="font-weight:700;">{{ str_pad((string) ($logs->firstItem() + $idx), 2, '0', STR_PAD_LEFT) }}</td>
                                        <td style="white-space:nowrap;">{{ $log->created_at ? $log->created_at->format('d-m-Y h:i A') : '—' }}</td>
                                        <td style="font-weight:700;color:#0B2863;">{{ $log->user?->name ?? 'System' }}</td>
                                        <td>{{ $log->user ? $log->user->getRoleDisplayName() : 'System' }}</td>
                                        <td><span class="bnk-badge bnk-badge-transfer">{{ ucwords(str_replace('_', ' ', $log->action)) }}</span></td>
                                        <td>{{ $log->description }}</td>
                                        <td style="font-family:monospace !important;">{{ $log->ip_address ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" style="padding:28px;color:#64748B;">No Finance audit log events recorded yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($logs->total() > 0)
                    <div style="padding:8px 16px 16px;">
                        <x-erp-pagination :paginator="$logs" label="audit entries" />
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
