<x-app-layout>
    <style>
        .rol-shell {
            background-color: #ecf2f8;
            min-height: calc(100vh - 64px);
            padding: 24px 28px 44px;
            color: #0e2443;
        }
        .rol-container {
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .rol-header-row {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
        }
        .rol-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 5px;
        }
        .rol-breadcrumb a { color: #1f62d6; text-decoration: none; }
        .rol-title {
            font-size: 1.65rem;
            font-weight: 800;
            color: #0e2443;
            letter-spacing: -0.02em;
            margin: 0;
            line-height: 1.2;
        }
        .rol-subtitle {
            font-size: 0.875rem;
            color: #5b6b82;
            margin: 4px 0 0;
        }
        .rol-btn {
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
        }
        .rol-btn-white { background: #ffffff; border-color: #cfd9e6; color: #0e2443; }
        .rol-btn-white:hover { background: #f8fafd; border-color: #93c5fd; color: #1f62d6; }
        .rol-btn-primary { background: #1f62d6; border-color: #1a54bd; color: #ffffff; box-shadow: 0 2px 6px rgba(31, 98, 214, 0.24); }
        .rol-btn-primary:hover { background: #1851b5; }

        .rol-cards-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }
        @media (max-width: 960px) { .rol-cards-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 600px) { .rol-cards-grid { grid-template-columns: 1fr; } }

        .rol-overview-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-bottom: 3px solid #1f62d6;
            border-radius: 12px;
            padding: 16px 18px;
            box-shadow: 0 3px 10px rgba(14, 36, 67, 0.05);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 12px;
        }
        .rol-matrix-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(14, 36, 67, 0.05);
            overflow: hidden;
        }
        .rol-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.78rem;
        }
        .rol-table thead tr {
            background-color: #0e2443;
            color: #ffffff;
        }
        .rol-table thead th {
            padding: 12px 14px;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #ffffff;
        }
        .rol-table tbody td {
            padding: 10px 14px;
            border-bottom: 1px solid #e6edf5;
        }
    </style>

    <div class="rol-shell">
        <div class="rol-container">

            <!-- Header -->
            <div class="rol-header-row">
                <div>
                    <div class="rol-breadcrumb">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                        <span>/</span>
                        <a href="{{ route('users.index') }}">Users &amp; Roles</a>
                        <span>/</span>
                        <span style="color: #0e2443;">Permissions Matrix</span>
                    </div>
                    <h1 class="rol-title">Role &amp; Permission Management Matrix</h1>
                    <p class="rol-subtitle">Review and configure default access privileges for every system role across all modules.</p>
                </div>

                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('activity_logs.view'))
                        <a href="{{ route('activity-logs.index') }}" class="rol-btn rol-btn-white">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Activity Logs</span>
                        </a>
                    @endif
                    <a href="{{ route('users.index') }}" class="rol-btn rol-btn-primary">
                        <span>&larr; Manage Users</span>
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; border-radius: 10px; padding: 12px 16px; font-weight: 700; font-size: 0.85rem;">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Role Overview Cards -->
            <div class="rol-cards-grid">
                @foreach($roles as $key => $roleData)
                    <div class="rol-overview-card">
                        <div>
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                                <span style="font-size: 0.94rem; font-weight: 800; color: #0e2443;">{{ $roleData['name'] }}</span>
                                <span style="padding: 2px 8px; border-radius: 9999px; font-size: 0.68rem; font-weight: 800; background: #e8f1ff; color: #1f62d6;">
                                    {{ strtoupper($key) }}
                                </span>
                            </div>
                            <p style="font-size: 0.78rem; color: #5b6b82; margin: 8px 0 0; line-height: 1.45;">
                                {{ $roleData['description'] }}
                            </p>
                        </div>
                        <div style="padding-top: 10px; border-top: 1px solid #e6edf5; display: flex; align-items: center; justify-content: space-between; font-size: 0.76rem;">
                            <span style="color: #64748b; font-weight: 600;">Assigned Members:</span>
                            <span style="padding: 2px 9px; border-radius: 6px; background: #f1f6fb; border: 1px solid #d5e0ec; font-weight: 800; font-family: monospace; color: #0e2443;">
                                {{ $roleCounts[$key] ?? 0 }} Users
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Role Permissions Matrix Form -->
            <div class="rol-matrix-card">
                <div style="background: #f8fafd; border-bottom: 1px solid #e2e8f0; padding: 16px 20px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px;">
                    <div>
                        <h2 style="font-size: 1.02rem; font-weight: 800; color: #0e2443; margin: 0;">Role Permissions Matrix</h2>
                        <p style="font-size: 0.78rem; color: #5b6b82; margin: 2px 0 0;">Toggle permissions for each operational role (Administrator always retains full access).</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('roles.update-permissions') }}">
                    @csrf

                    <div style="overflow-x: auto;">
                        <table class="rol-table">
                            <thead>
                                <tr>
                                    <th style="width: 280px;">Module &amp; Permission</th>
                                    @foreach($roles as $key => $roleData)
                                        <th style="text-align: center; white-space: nowrap;">
                                            <div>{{ $roleData['name'] }}</div>
                                            <div style="font-size: 0.66rem; font-weight: 500; color: #93c5fd; text-transform: lowercase;">{{ $key }}</div>
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($permissionGroups as $groupName => $perms)
                                    <tr style="background: #eef4fc;">
                                        <td colspan="{{ count($roles) + 1 }}" style="padding: 9px 14px; font-size: 0.74rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em; color: #0e2443;">
                                            {{ $groupName }}
                                        </td>
                                    </tr>

                                    @foreach($perms as $permKey => $permLabel)
                                        <tr style="background: #ffffff;">
                                            <td style="border-right: 1px solid #e6edf5;">
                                                <div style="font-weight: 700; color: #0e2443;">{{ $permLabel }}</div>
                                                <div style="font-size: 0.68rem; color: #64748b; font-family: monospace;">{{ $permKey }}</div>
                                            </td>

                                            @foreach($roles as $roleKey => $roleData)
                                                @php
                                                    $isAllowed = in_array($permKey, $rolePermissionsMap[$roleKey] ?? []);
                                                @endphp
                                                <td style="text-align: center; border-right: 1px solid #e6edf5;">
                                                    @if($roleKey === 'admin')
                                                        <span style="display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; border-radius: 9999px; background: #ecfdf5; color: #059669; font-weight: 800;" title="Administrator has all permissions">&#10003;</span>
                                                    @else
                                                        <input type="checkbox"
                                                               name="role_permissions[{{ $roleKey }}][]"
                                                               value="{{ $permKey }}"
                                                               {{ $isAllowed ? 'checked' : '' }}
                                                               style="width: 15px; height: 15px; accent-color: #1f62d6; cursor: pointer;">
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div style="padding: 14px 20px; background: #f8fafd; border-top: 1px solid #d5e0ec; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px;">
                        <span style="font-size: 0.78rem; font-weight: 600; color: #5b6b82;">Changes apply to role holders immediately upon saving.</span>
                        <button type="submit" class="rol-btn rol-btn-primary">
                            <span>Save Role Permissions Matrix</span>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
