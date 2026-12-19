<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        .rol-shell,
        .rol-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .rol-shell i[class*="fa-"] { box-sizing: border-box; line-height: 1; }

        .rol-shell {
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 50%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 20px 44px;
            color: #0B2863;
        }
        .rol-container { max-width: 1420px; margin: 0 auto; display: flex; flex-direction: column; gap: 16px; }
        .rol-breadcrumb { display: flex; align-items: center; gap: 7px; font-size: 12.5px; font-weight: 700; color: #475569; }
        .rol-breadcrumb a { color: #0052B4; text-decoration: none; }
        .rol-breadcrumb a:hover { text-decoration: underline; }

        .rol-banner {
            width: 100%; min-height: 90px; padding: 16px 22px; border-radius: 14px; border: 2px solid #FFFFFF;
            background: linear-gradient(90deg, #0052B4 0%, #0066CC 52%, #0073E6 100%);
            box-shadow: 0 4px 12px rgba(0, 65, 130, 0.16); position: relative; overflow: hidden;
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px;
        }
        .rol-banner-wave { position: absolute; right: 0; top: 0; bottom: 0; width: 520px; max-width: 65%; pointer-events: none; z-index: 1; }
        .rol-banner-left { display: flex; align-items: center; position: relative; z-index: 3; min-width: 0; flex: 1 1 320px; }
        .rol-banner-icon {
            width: 48px; height: 48px; border-radius: 11px; background: #FF9800; color: #FFFFFF;
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 22px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        .rol-banner-divider { width: 2px; height: 44px; background: rgba(255,255,255,0.65); margin: 0 15px; flex-shrink: 0; }
        .rol-title { margin: 0; font-size: 21px; font-weight: 700; color: #FFFFFF; line-height: 27px; }
        .rol-subtitle { margin: 2px 0 0; font-size: 13px; color: #E3F2FD; }

        .rol-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 7px; height: 36px; padding: 0 15px;
            border-radius: 9px; font-size: 12.5px; font-weight: 700; text-decoration: none; cursor: pointer; border: 1.5px solid transparent;
        }
        .rol-btn-white { background: #FFFFFF; border-color: #BFDBFE; color: #0B2863; }
        .rol-btn-white:hover { background: #EFF6FF; }
        .rol-btn-primary { background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%); border-color: #FFFFFF; color: #FFFFFF; box-shadow: 0 2px 8px rgba(0,82,180,0.25); }

        .rol-cards-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
        @media (max-width: 960px) { .rol-cards-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 600px) { .rol-cards-grid { grid-template-columns: 1fr; } }

        .rol-overview-card {
            position: relative; overflow: hidden; background: #FFFFFF; border: 1.5px solid #93C5FD; border-radius: 14px;
            padding: 15px 17px 18px; box-shadow: 0 4px 12px rgba(15, 41, 74, 0.06);
            display: flex; flex-direction: column; justify-content: space-between; gap: 12px;
        }
        .rol-lock-card {
            border: 2px solid #1565C0; border-radius: 14px; background: #FFFFFF; overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11);
        }
        .rol-lock-strip {
            display: flex; flex-wrap: wrap; align-items: stretch; justify-content: space-between; gap: 10px;
            background: #F5F8FE; border-bottom: 2px solid #1565C0; min-height: 48px; padding-right: 16px;
        }
        .rol-tab-group { display: flex; align-items: stretch; flex: 0 0 auto; }
        .rol-section-tab {
            display: inline-flex; align-items: center; gap: 10px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF; font-size: 14px; font-weight: 700; padding: 7px 14px; min-width: 255px; white-space: nowrap;
        }
        .rol-tab-ico {
            width: 32px; height: 32px; border-radius: 50%; background: #FFFFFF; color: #0866D9;
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 15px;
        }
        .rol-curved-cap { width: 34px; min-height: 48px; flex-shrink: 0; display: block; margin-left: -1px; }

        .rol-table-wrap { padding: 14px 16px; }
        .rol-table-outer { border: 1.5px solid #B6D4F6; border-radius: 12px; padding: 6px; background: #FFFFFF; overflow-x: auto; }
        .rol-table { width: 100%; border-collapse: separate; border-spacing: 3px; font-size: 12.5px; }
        .rol-table th {
            background: #D6E7FA; color: #0B2863; font-weight: 700; font-size: 12px; text-align: center;
            padding: 9px 10px; border-radius: 7px; border: 1px solid #BBD6F2; vertical-align: middle;
        }
        .rol-table td {
            background: #FFFFFF; color: #111827; font-weight: 500; text-align: center;
            padding: 9px 10px; border: 1px solid #E3F2FD; border-radius: 6px; vertical-align: middle;
        }
    </style>

    <div class="rol-shell">
        <div class="rol-container">

            <div class="rol-breadcrumb">
                <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house" style="margin-right:4px;"></i>Dashboard</a>
                <span>/</span>
                <a href="{{ route('users.index') }}">Users &amp; Permissions</a>
                <span>/</span>
                <span style="color: #0B2863;">Role Permissions Matrix</span>
            </div>

            <div class="rol-banner">
                <svg class="rol-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                    <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#38BDF8" fill-opacity="0.24"/>
                </svg>

                <div class="rol-banner-left">
                    <div class="rol-banner-icon" aria-hidden="true"><i class="fa-solid fa-shield-halved"></i></div>
                    <div class="rol-banner-divider" aria-hidden="true"></div>
                    <div style="min-width:0;">
                        <h1 class="rol-title">Role &amp; Permission Management Matrix</h1>
                        <p class="rol-subtitle">Review and configure default access privileges for every system role across all modules.</p>
                    </div>
                </div>

                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;position:relative;z-index:3;">
                    @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('activity_logs.view'))
                        <a href="{{ route('activity-logs.index') }}" class="rol-btn rol-btn-white">
                            <i class="fa-solid fa-clock-rotate-left" style="color:#0052B4;"></i><span>Activity Logs</span>
                        </a>
                    @endif
                    <a href="{{ route('users.index') }}" class="rol-btn rol-btn-primary">
                        <i class="fa-solid fa-arrow-left"></i><span>Manage Users</span>
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div style="background:#ECFDF5;border:1.5px solid #86EFAC;color:#14532D;border-radius:11px;padding:11px 16px;font-weight:700;font-size:13px;">
                    <i class="fa-solid fa-circle-check" style="margin-right:6px;"></i>{{ session('success') }}
                </div>
            @endif

            <!-- Role Overview Cards -->
            <div class="rol-cards-grid">
                @foreach($roles as $key => $roleData)
                    <div class="rol-overview-card">
                        <div style="position:relative;z-index:2;">
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                                <span style="font-size:14.5px;font-weight:800;color:#0B2863;">{{ $roleData['name'] }}</span>
                                <span style="padding:2px 9px;border-radius:999px;font-size:10.5px;font-weight:800;background:#DBEAFE;color:#1D4ED8;">{{ strtoupper($key) }}</span>
                            </div>
                            <p style="font-size:12px;color:#475569;margin:7px 0 0;line-height:1.45;">{{ $roleData['description'] }}</p>
                        </div>
                        <div style="position:relative;z-index:2;padding-top:10px;border-top:1px solid #D5E5F7;display:flex;align-items:center;justify-content:space-between;font-size:12px;">
                            <span style="color:#475569;font-weight:700;">Assigned Members:</span>
                            <span style="padding:2px 10px;border-radius:7px;background:#EFF6FF;border:1px solid #93C5FD;font-weight:800;color:#0052B4;">
                                {{ str_pad((string) ($roleCounts[$key] ?? 0), 2, '0', STR_PAD_LEFT) }} Users
                            </span>
                        </div>
                        <svg style="position:absolute;left:0;right:0;bottom:0;width:100%;height:24px;pointer-events:none;z-index:1;" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="#DBEAFE"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="#BFDBFE" fill-opacity="0.7"/></svg>
                    </div>
                @endforeach
            </div>

            <!-- Role Permissions Matrix Form -->
            <div class="rol-lock-card">
                <div class="rol-lock-strip">
                    <div class="rol-tab-group">
                        <div class="rol-section-tab">
                            <span class="rol-tab-ico"><i class="fa-solid fa-table-cells"></i></span>
                            <span>Role Permissions Matrix</span>
                        </div>
                        <svg class="rol-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>
                    <div style="display:flex;align-items:center;font-size:12px;font-weight:600;color:#475569;padding:6px 0;">
                        Toggle default permissions per role (Administrator always retains full access).
                    </div>
                </div>

                <form method="POST" action="{{ route('roles.update-permissions') }}">
                    @csrf

                    <div class="rol-table-wrap">
                        <div class="rol-table-outer">
                            <table class="rol-table">
                                <thead>
                                    <tr>
                                        <th style="width:280px;text-align:left;padding-left:12px;">Module &amp; Permission</th>
                                        @foreach($roles as $key => $roleData)
                                            <th style="white-space:nowrap;">
                                                <div>{{ $roleData['name'] }}</div>
                                                <div style="font-size:10.5px;font-weight:600;color:#1D4ED8;text-transform:lowercase;">{{ $key }}</div>
                                            </th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($permissionGroups as $groupName => $perms)
                                        <tr>
                                            <td colspan="{{ count($roles) + 1 }}" style="background:#EFF6FF;text-align:left;padding:9px 14px;font-size:12px;font-weight:800;text-transform:uppercase;color:#0052B4;">
                                                {{ $groupName }}
                                            </td>
                                        </tr>

                                        @foreach($perms as $permKey => $permLabel)
                                            <tr>
                                                <td style="text-align:left;padding-left:12px;">
                                                    <div style="font-weight:700;color:#0B2863;">{{ $permLabel }}</div>
                                                    <div style="font-size:11px;color:#64748B;font-family:ui-monospace,monospace;">{{ $permKey }}</div>
                                                </td>

                                                @foreach($roles as $roleKey => $roleData)
                                                    @php $isAllowed = in_array($permKey, $rolePermissionsMap[$roleKey] ?? []); @endphp
                                                    <td>
                                                        @if($roleKey === 'admin')
                                                            <span style="display:inline-flex;align-items:center;justify-content:center;width:24px;height:24px;border-radius:50%;background:#DCFCE7;color:#15803D;font-weight:800;" title="Administrator has all permissions"><i class="fa-solid fa-check"></i></span>
                                                        @else
                                                            <input type="checkbox"
                                                                   name="role_permissions[{{ $roleKey }}][]"
                                                                   value="{{ $permKey }}"
                                                                   {{ $isAllowed ? 'checked' : '' }}
                                                                   style="width:16px;height:16px;accent-color:#1565C0;cursor:pointer;">
                                                        @endif
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div style="padding:13px 20px;background:#F8FBFF;border-top:1.5px solid #D5E5F7;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;">
                        <span style="font-size:12.5px;font-weight:600;color:#475569;">Changes apply to role holders immediately upon saving.</span>
                        <button type="submit" class="rol-btn rol-btn-primary">
                            <i class="fa-solid fa-floppy-disk"></i><span>Save Role Permissions Matrix</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
