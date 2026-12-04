<x-app-layout>
    <style>
        .usr-shell {
            background-color: #ecf2f8;
            min-height: calc(100vh - 64px);
            padding: 24px 28px 44px;
            color: #0e2443;
        }
        .usr-container {
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .usr-header-row {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
        }
        .usr-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 5px;
        }
        .usr-breadcrumb a {
            color: #1f62d6;
            text-decoration: none;
        }
        .usr-breadcrumb a:hover { text-decoration: underline; }
        .usr-title {
            font-size: 1.65rem;
            font-weight: 800;
            color: #0e2443;
            letter-spacing: -0.02em;
            margin: 0;
            line-height: 1.2;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .usr-subtitle {
            font-size: 0.875rem;
            color: #5b6b82;
            margin: 4px 0 0;
        }
        .usr-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .usr-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 38px;
            padding: 0 15px;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s ease;
            white-space: nowrap;
        }
        .usr-btn-white {
            background: #ffffff;
            border-color: #cfd9e6;
            color: #0e2443;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .usr-btn-white:hover {
            background: #f8fafd;
            border-color: #93c5fd;
            color: #1f62d6;
        }
        .usr-btn-navy {
            background: #132c52;
            border-color: #0e2443;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(14, 36, 67, 0.2);
        }
        .usr-btn-navy:hover { background: #0e2443; }
        .usr-btn-primary {
            background: #1f62d6;
            border-color: #1a54bd;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(31, 98, 214, 0.24);
        }
        .usr-btn-primary:hover { background: #1851b5; }

        /* 4 Summary Cards (Department & Cost Centers Style) */
        .usr-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }
        @media (max-width: 1024px) { .usr-stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 560px) { .usr-stats-grid { grid-template-columns: 1fr; } }
        .usr-stat-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-bottom: 3.5px solid #1f62d6;
            border-radius: 12px;
            padding: 16px 18px;
            box-shadow: 0 4px 14px rgba(14, 36, 67, 0.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .usr-stat-card.is-green { border-bottom-color: #059669; }
        .usr-stat-card.is-navy { border-bottom-color: #0e2443; }
        .usr-stat-card.is-indigo { border-bottom-color: #4f46e5; }
        .usr-stat-label {
            font-size: 0.78rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #5b6b82;
        }
        .usr-stat-val {
            font-size: 1.75rem;
            font-weight: 800;
            color: #0e2443;
            line-height: 1.1;
            margin: 5px 0 3px;
        }
        .usr-stat-sub {
            font-size: 0.78rem;
            font-weight: 600;
            color: #475569;
        }
        .usr-stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 11px;
            background: #e8f1ff;
            border: 1px solid #bfdbfe;
            color: #1f62d6;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .usr-stat-icon.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #059669; }
        .usr-stat-icon.is-navy { background: #eef2f7; border-color: #cbd5e1; color: #0e2443; }
        .usr-stat-icon.is-indigo { background: #eef2ff; border-color: #c7d2fe; color: #4338ca; }

        /* Main Table Section Card */
        .usr-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(14, 36, 67, 0.05);
            overflow: hidden;
        }
        .usr-card-head {
            background: #f8fafd;
            border-bottom: 1px solid #e2e8f0;
            padding: 16px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .usr-filter-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .usr-search-wrap {
            position: relative;
            width: 240px;
            max-width: 100%;
        }
        .usr-search-input {
            width: 100%;
            height: 36px;
            padding: 0 12px 0 34px !important;
            border: 1px solid #cfd9e6 !important;
            border-radius: 8px !important;
            font-size: 0.8rem;
            color: #0e2443;
            background: #ffffff;
            outline: none;
        }
        .usr-search-input:focus {
            border-color: #1f62d6 !important;
            box-shadow: 0 0 0 3px rgba(31, 98, 214, 0.14);
        }
        .usr-select {
            height: 36px;
            padding: 0 30px 0 10px !important;
            border: 1px solid #cfd9e6 !important;
            border-radius: 8px !important;
            font-size: 0.8rem;
            font-weight: 600;
            color: #0e2443;
            background-color: #ffffff;
        }

        /* Navy Header Data Table */
        .usr-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        .usr-table thead tr {
            background-color: #0e2443;
            color: #ffffff;
        }
        .usr-table thead th {
            padding: 12px 14px;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #ffffff;
            white-space: nowrap;
        }
        .usr-table tbody tr:nth-child(odd) { background: #ffffff; }
        .usr-table tbody tr:nth-child(even) { background: #f8fafd; }
        .usr-table tbody tr:hover { background: #f1f6fc; }
        .usr-table tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid #e6edf5;
            font-size: 0.82rem;
            color: #1e293b;
            vertical-align: middle;
        }

        .usr-avatar {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #132c52;
            color: #ffffff;
            font-weight: 800;
            font-size: 0.82rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .usr-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 9999px;
            font-size: 0.72rem;
            font-weight: 700;
        }
        .usr-pill-active { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .usr-pill-inactive { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
        .usr-pill-blue { background: #e8f1ff; color: #1f62d6; border: 1px solid #bfdbfe; }
        .usr-pill-navy { background: #eef2f7; color: #0e2443; border: 1px solid #cbd5e1; }
        .usr-pill-amber { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }

        /* Compact Icon-Only Actions */
        .usr-icon-btn {
            width: 28px;
            height: 28px;
            border-radius: 7px;
            border: 1px solid #d5e0ec;
            background: #ffffff;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .usr-icon-btn:hover {
            border-color: #93c5fd;
            background: #eff6ff;
            color: #1f62d6;
        }
        .usr-icon-btn-danger:hover {
            border-color: #fecdd3;
            background: #fff1f2;
            color: #be123c;
        }
    </style>

    <div class="usr-shell">
        <div class="usr-container">

            <!-- Unified Page Header -->
            <div class="usr-header-row">
                <div>
                    <div class="usr-breadcrumb">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                        <span>/</span>
                        <span>Master Data Management</span>
                        <span>/</span>
                        <span style="color: #0e2443;">Users &amp; Roles</span>
                    </div>
                    <h1 class="usr-title">
                        <svg width="26" height="26" style="color: #1f62d6;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>User Accounts &amp; Role Permissions</span>
                    </h1>
                    <p class="usr-subtitle">
                        Manage team members, assign operational roles, customize fine-grained permissions, and monitor account status.
                    </p>
                </div>

                <div class="usr-actions">
                    @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('activity_logs.view'))
                        <a href="{{ route('activity-logs.index') }}" class="usr-btn usr-btn-white">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>View Activity Logs</span>
                        </a>
                    @endif
                    <a href="{{ route('roles.index') }}" class="usr-btn usr-btn-navy">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>Role Permissions Matrix</span>
                    </a>
                    <a href="{{ route('users.create') }}" id="btn_add_new_user" class="usr-btn usr-btn-primary">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        <span>+ Add New User</span>
                    </a>
                </div>
            </div>

            <!-- Alerts -->
            @if(session('success'))
                <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; border-radius: 10px; padding: 12px 16px; font-weight: 700; font-size: 0.85rem;">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div style="background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 10px; padding: 12px 16px; font-weight: 700; font-size: 0.85rem;">
                    {{ session('error') }}
                </div>
            @endif

            <!-- 4 Dynamic KPI Summary Cards -->
            <div class="usr-stats-grid">
                <div class="usr-stat-card">
                    <div>
                        <div class="usr-stat-label">Total Accounts</div>
                        <div class="usr-stat-val">{{ str_pad((string) $totalUsers, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="usr-stat-sub">Registered system users</div>
                    </div>
                    <div class="usr-stat-icon">
                        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                </div>

                <div class="usr-stat-card is-green">
                    <div>
                        <div class="usr-stat-label" style="color: #047857;">Active Users</div>
                        <div class="usr-stat-val" style="color: #059669;">{{ str_pad((string) $activeUsers, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="usr-stat-sub">Can authenticate &amp; operate</div>
                    </div>
                    <div class="usr-stat-icon is-green">
                        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>

                <div class="usr-stat-card is-navy">
                    <div>
                        <div class="usr-stat-label" style="color: #0e2443;">Admins &amp; Managers</div>
                        <div class="usr-stat-val">{{ str_pad((string) $adminUsers, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="usr-stat-sub">Elevated administrative access</div>
                    </div>
                    <div class="usr-stat-icon is-navy">
                        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                </div>

                <div class="usr-stat-card is-indigo">
                    <div>
                        <div class="usr-stat-label" style="color: #4338ca;">Operational Staff</div>
                        <div class="usr-stat-val" style="color: #4338ca;">{{ str_pad((string) $staffUsers, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="usr-stat-sub">Accountants, Operators, Auditors</div>
                    </div>
                    <div class="usr-stat-icon is-indigo">
                        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                </div>
            </div>

            <!-- Users Registry Card -->
            <div class="usr-card">
                <div class="usr-card-head">
                    <div>
                        <h2 style="font-size: 1.02rem; font-weight: 800; color: #0e2443; margin: 0;">Team Members &amp; Assigned Roles</h2>
                        <p style="font-size: 0.78rem; color: #5b6b82; margin: 2px 0 0;">Filter by operational role, account status, or search user credentials</p>
                    </div>

                    <form method="GET" action="{{ route('users.index') }}" class="usr-filter-row">
                        <div class="usr-search-wrap">
                            <svg style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); width: 15px; height: 15px; color: #7b8ba1; pointer-events: none;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Name, Email, Phone..." class="usr-search-input">
                        </div>

                        <select name="role" onchange="this.form.submit()" class="usr-select">
                            <option value="">All Roles</option>
                            @foreach($roles as $key => $roleData)
                                <option value="{{ $key }}" {{ request('role') === $key ? 'selected' : '' }}>{{ $roleData['name'] }}</option>
                            @endforeach
                        </select>

                        <select name="status" onchange="this.form.submit()" class="usr-select">
                            <option value="">All Statuses</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active Only</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive Only</option>
                        </select>

                        <button type="submit" class="usr-btn usr-btn-navy" style="height: 36px; padding: 0 13px;">Filter</button>

                        @if(request('search') || request('role') || request('status'))
                            <a href="{{ route('users.index') }}" class="usr-btn usr-btn-white" style="height: 36px; padding: 0 12px; color: #be123c;">Reset</a>
                        @endif
                    </form>
                </div>

                <div style="overflow-x: auto;">
                    <table class="usr-table">
                        <thead>
                            <tr>
                                <th style="text-align: center; width: 48px;">#</th>
                                <th>User / Contact Details</th>
                                <th>Assigned Role</th>
                                <th>Permissions Status</th>
                                <th style="text-align: center;">Account Status</th>
                                <th>Last Login</th>
                                <th style="text-align: center; width: 96px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $index => $u)
                                @php
                                    $badge = $u->getRoleBadge();
                                @endphp
                                <tr>
                                    <td style="text-align: center; font-weight: 700; color: #64748b;">
                                        {{ $users->firstItem() + $index }}
                                    </td>

                                    <td>
                                        <div style="display: flex; align-items: center; gap: 11px;">
                                            <div class="usr-avatar">{{ strtoupper(substr($u->name, 0, 1)) }}</div>
                                            <div>
                                                <div style="font-weight: 800; color: #0e2443; font-size: 0.86rem; display: flex; align-items: center; gap: 6px;">
                                                    <span>{{ $u->name }}</span>
                                                    @if($u->id === Auth::id())
                                                        <span class="usr-pill usr-pill-blue" style="padding: 1px 7px; font-size: 0.66rem;">You</span>
                                                    @endif
                                                </div>
                                                <div style="font-size: 0.75rem; color: #5b6b82; font-family: monospace;">{{ $u->email }}</div>
                                                @if($u->company_name)
                                                    <div style="font-size: 0.72rem; color: #1f62d6; font-weight: 700; margin-top: 1px;">{{ $u->company_name }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold border {{ $badge['badge'] }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}"></span>
                                            <span>{{ $badge['name'] }}</span>
                                        </span>
                                        <div style="font-size: 0.7rem; color: #64748b; margin-top: 3px; max-width: 240px;">{{ $badge['description'] }}</div>
                                    </td>

                                    <td>
                                        @if($u->isAdmin())
                                            <span class="usr-pill usr-pill-blue">Full System Access</span>
                                        @elseif(!empty($u->custom_permissions))
                                            <span class="usr-pill usr-pill-amber" title="{{ implode(', ', $u->custom_permissions) }}">
                                                Custom Overrides ({{ count($u->custom_permissions) }})
                                            </span>
                                        @else
                                            <span class="usr-pill usr-pill-navy">Standard Role Defaults</span>
                                        @endif
                                    </td>

                                    <td style="text-align: center;">
                                        @if($u->isActive())
                                            <span class="usr-pill usr-pill-active">
                                                <span style="width: 6px; height: 6px; border-radius: 9999px; background: #10b981;"></span>
                                                <span>Active</span>
                                            </span>
                                        @else
                                            <span class="usr-pill usr-pill-inactive">
                                                <span style="width: 6px; height: 6px; border-radius: 9999px; background: #94a3b8;"></span>
                                                <span>Inactive</span>
                                            </span>
                                        @endif
                                    </td>

                                    <td style="font-family: monospace; font-size: 0.75rem; color: #475569;">
                                        @if($u->last_login_at)
                                            <div style="font-weight: 700; color: #0e2443;">{{ $u->last_login_at->format('d-M-y h:i A') }}</div>
                                            <div style="font-size: 0.68rem; color: #64748b; font-family: sans-serif;">{{ $u->last_login_ip ?: 'Local' }} &bull; {{ $u->last_login_at->diffForHumans() }}</div>
                                        @else
                                            <span style="color: #94a3b8;">Never logged in</span>
                                        @endif
                                    </td>

                                    <td style="text-align: center; white-space: nowrap;">
                                        <div style="display: inline-flex; align-items: center; gap: 6px;">
                                            <a href="{{ route('users.edit', $u) }}" class="usr-icon-btn" title="Edit User">
                                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </a>

                                            @if($u->id !== Auth::id())
                                                <form method="POST" action="{{ route('users.destroy', $u) }}"
                                                      onsubmit="return confirm('Are you sure you want to delete user account [{{ $u->name }}]? This action cannot be undone.');"
                                                      style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="usr-icon-btn usr-icon-btn-danger" title="Delete User">
                                                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="padding: 36px 16px; text-align: center; color: #64748b; font-size: 0.85rem;">
                                        No users matching criteria found. Click "+ Add New User" above to register team members.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($users->hasPages() || $users->total() > 0)
                    <div style="padding: 13px 20px; border-top: 1px solid #e2e8f0; background: #f8fafd; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px;">
                        <div style="font-size: 0.78rem; font-weight: 700; color: #475569;">
                            Showing {{ $users->firstItem() ?? 0 }}&ndash;{{ $users->lastItem() ?? 0 }} of {{ number_format($users->total()) }} user account(s)
                        </div>
                        <div>
                            {{ $users->withQueryString()->links() }}
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
