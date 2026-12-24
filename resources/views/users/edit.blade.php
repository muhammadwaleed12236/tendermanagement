<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        .usrf-shell,
        .usrf-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .usrf-shell i[class*="fa-"] { box-sizing: border-box; line-height: 1; }

        .usrf-shell {
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 50%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 20px 44px;
            color: #0B2863;
        }
        .usrf-container { max-width: 1120px; margin: 0 auto; display: flex; flex-direction: column; gap: 16px; }
        .usrf-breadcrumb { display: flex; align-items: center; gap: 7px; font-size: 12.5px; font-weight: 700; color: #475569; }
        .usrf-breadcrumb a { color: #0052B4; text-decoration: none; }
        .usrf-breadcrumb a:hover { text-decoration: underline; }

        .usrf-banner {
            width: 100%; min-height: 90px; padding: 16px 22px; border-radius: 14px; border: 2px solid #FFFFFF;
            background: linear-gradient(90deg, #0052B4 0%, #0066CC 52%, #0073E6 100%);
            box-shadow: 0 4px 12px rgba(0, 65, 130, 0.16); position: relative; overflow: hidden;
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px;
        }
        .usrf-banner-wave { position: absolute; right: 0; top: 0; bottom: 0; width: 500px; max-width: 65%; pointer-events: none; z-index: 1; }
        .usrf-banner-left { display: flex; align-items: center; position: relative; z-index: 3; min-width: 0; flex: 1 1 320px; }
        .usrf-banner-icon {
            width: 48px; height: 48px; border-radius: 11px; background: #FFFFFF; color: #0052B4;
            border: 1.5px solid #DBEAFE;
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 22px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.16);
        }
        .usrf-banner-divider { width: 2px; height: 44px; background: rgba(255,255,255,0.65); margin: 0 15px; flex-shrink: 0; }
        .usrf-title { margin: 0; font-size: 21px; font-weight: 700; color: #FFFFFF; line-height: 27px; }
        .usrf-sub { margin: 2px 0 0; font-size: 13px; color: #E3F2FD; }

        .usrf-lock-card {
            border: 2px solid #1565C0; border-radius: 14px; background: #FFFFFF; overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11);
        }
        .usrf-lock-strip {
            display: flex; flex-wrap: wrap; align-items: stretch; justify-content: space-between; gap: 10px;
            background: #F5F8FE; border-bottom: 2px solid #1565C0; min-height: 48px; padding-right: 16px;
        }
        .usrf-tab-group { display: flex; align-items: stretch; flex: 0 0 auto; }
        .usrf-section-tab {
            display: inline-flex; align-items: center; gap: 10px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF; font-size: 14px; font-weight: 700; padding: 7px 14px; min-width: 280px; white-space: nowrap;
        }
        .usrf-tab-ico {
            width: 30px; height: 30px; border-radius: 50%; background: #FFFFFF; color: #0866D9;
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 13px; font-weight: 800;
        }
        .usrf-curved-cap { width: 34px; min-height: 48px; flex-shrink: 0; display: block; margin-left: -1px; }
        .usrf-strip-right { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; padding: 6px 0; }
        .usrf-body { padding: 18px 20px; }

        .usrf-label { display: block; font-size: 12px; font-weight: 800; letter-spacing: 0.01em; color: #0B2863; margin-bottom: 5px; }
        .usrf-input, .usrf-select {
            width: 100%; height: 39px; padding: 0 12px; border: 1.5px solid #9DC0EC; border-radius: 9px;
            font-size: 13px; font-weight: 600; color: #0F172A; outline: none; background: #FFFFFF;
        }
        .usrf-input:focus, .usrf-select:focus { border-color: #1565C0; box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.14); }
        .usrf-pwd-wrap { position: relative; }
        .usrf-pwd-eye { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #64748B; cursor: pointer; font-size: 14px; }
        .usrf-pwd-eye:hover { color: #0052B4; }

        .usrf-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 7px; height: 36px; padding: 0 15px;
            border-radius: 9px; font-size: 12.5px; font-weight: 700; text-decoration: none; cursor: pointer; border: 1.5px solid transparent;
        }
        .usrf-btn-white { background: #FFFFFF; border-color: #9DC0EC; color: #0B2863; }
        .usrf-btn-white:hover { background: #EFF6FF; }
        .usrf-btn-primary { background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%); border-color: #0052B4; color: #FFFFFF; box-shadow: 0 2px 6px rgba(0,82,180,0.25); }
        .usrf-btn-primary:hover { filter: brightness(1.06); }

        .usrf-role-card {
            display: flex; align-items: flex-start; gap: 11px; padding: 13px 14px; border-radius: 12px;
            border: 1.5px solid #D5E5F7; background: #F8FBFF; cursor: pointer; transition: all 0.14s ease;
        }
        .usrf-role-card:hover { border-color: #1565C0; background: #EFF6FF; }
        .usrf-role-card.is-selected,
        .usrf-role-card:has(input[type="radio"]:checked) {
            border-color: #1565C0;
            background: #EFF6FF;
            box-shadow: 0 0 0 2px rgba(21, 101, 192, 0.16);
        }
        .usrf-role-ico {
            width: 38px; height: 38px; border-radius: 10px; background: #DBEAFE; color: #0052B4;
            display: inline-flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;
        }

        .usrf-perm-group { padding: 13px 15px; border-radius: 12px; border: 1.5px solid #B6D4F6; background: #F8FBFF; }
        .usrf-perm-item {
            display: flex; align-items: flex-start; gap: 9px; padding: 9px 11px; border-radius: 9px;
            background: #FFFFFF; border: 1.5px solid #D5E5F7; cursor: pointer; transition: border-color 0.14s ease;
        }
        .usrf-perm-item:hover { border-color: #1565C0; }
        .usrf-perm-item.is-sensitive { background: #EFF6FF; border-color: #93C5FD; }
    </style>

    @php
        $roleIcons = [
            'admin' => 'fa-user-tie',
            'manager' => 'fa-gears',
            'accountant' => 'fa-coins',
            'operator' => 'fa-desktop',
            'auditor' => 'fa-file-circle-check',
            'vendor' => 'fa-handshake',
        ];
        $groupIcons = [
            'Dashboard Sections' => 'fa-house',
            'Tender Management System' => 'fa-gavel',
            'EPADS 2.0 Management' => 'fa-bolt',
            'Bills & Invoices' => 'fa-file-invoice-dollar',
            'Cheques & AGPR Deductions' => 'fa-money-check-dollar',
            'Departments & Budget' => 'fa-building-columns',
            'Companies & Letterheads' => 'fa-building',
            'Products Catalog' => 'fa-cubes',
            'Finance, Expenses & Banks' => 'fa-coins',
            'Advance Payment Management' => 'fa-hand-holding-dollar',
            'To-Do List & Tasks' => 'fa-list-check',
            'System Settings' => 'fa-sliders',
            'User Management' => 'fa-users-gear',
            'Audit Trail & Activity Log' => 'fa-clipboard-list',
        ];
        $rolePermMap = [];
        foreach (array_keys($roles) as $rKey) {
            $rolePermMap[$rKey] = \App\Services\PermissionService::getPermissionsForRole($rKey);
        }
        $sensitiveBankKeys = [
            'finance.banks.addedit', 'finance.bankvaults.view', 'finance.vaults.addedit',
            'finance.bankvaults.transactions', 'finance.bankvaults.depositwithdraw',
            'finance.bankvaults.reports', 'finance.bankvaults.reverse', 'activity_logs.bankvaults',
        ];
    @endphp

    <div class="usrf-shell">
        <div class="usrf-container">

            <div class="usrf-breadcrumb">
                <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house" style="margin-right:4px;"></i>Dashboard</a>
                <span>/</span>
                <a href="{{ route('users.index') }}">Users &amp; Permissions</a>
                <span>/</span>
                <span style="color: #0B2863;">Edit User</span>
            </div>

            <div class="usrf-banner">
                <svg class="usrf-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                    <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#38BDF8" fill-opacity="0.24"/>
                </svg>

                <div class="usrf-banner-left">
                    <div class="usrf-banner-icon" aria-hidden="true"><i class="fa-solid fa-user-pen"></i></div>
                    <div class="usrf-banner-divider" aria-hidden="true"></div>
                    <div style="min-width:0;">
                        <h1 class="usrf-title">Edit User: {{ $user->name }}</h1>
                        <p class="usrf-sub">Update Role Assignment, Adjust Module Permissions or Toggle Account Status</p>
                    </div>
                </div>

                <div style="position:relative;z-index:3;">
                    <a href="{{ route('users.index') }}" class="usrf-btn usrf-btn-white">
                        <i class="fa-solid fa-arrow-left"></i><span>Back to Users</span>
                    </a>
                </div>
            </div>

            <form method="POST" action="{{ route('users.update', $user) }}" style="display:flex;flex-direction:column;gap:16px;">
                @csrf
                @method('PUT')
                <input type="hidden" name="custom_permissions_submitted" value="1">

                <!-- Section 1 -->
                <div class="usrf-lock-card">
                    <div class="usrf-lock-strip">
                        <div class="usrf-tab-group">
                            <div class="usrf-section-tab">
                                <span class="usrf-tab-ico">1</span>
                                <span>User Identity &amp; Authentication</span>
                            </div>
                            <svg class="usrf-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                        <div class="usrf-strip-right" style="font-size:12px;font-weight:600;color:#475569;">
                            Leave password blank to keep current password unchanged
                        </div>
                    </div>

                    <div class="usrf-body">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="usrf-label">Full Name <span style="color:#DC2626;">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="usrf-input">
                                @error('name')<span style="font-size:11.5px;color:#DC2626;margin-top:3px;display:block;font-weight:700;">{{ $message }}</span>@enderror
                            </div>
                            <div>
                                <label class="usrf-label">Email Address <span style="color:#DC2626;">*</span></label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="usrf-input">
                                @error('email')<span style="font-size:11.5px;color:#DC2626;margin-top:3px;display:block;font-weight:700;">{{ $message }}</span>@enderror
                            </div>
                            <div>
                                <label class="usrf-label">New Password (Optional)</label>
                                <div class="usrf-pwd-wrap">
                                    <input type="password" id="edit_pwd" name="password" placeholder="Leave empty to keep current password" class="usrf-input" style="padding-right:36px;">
                                    <button type="button" onclick="togglePwd('edit_pwd', this)" class="usrf-pwd-eye"><i class="fa-regular fa-eye"></i></button>
                                </div>
                                @error('password')<span style="font-size:11.5px;color:#DC2626;margin-top:3px;display:block;font-weight:700;">{{ $message }}</span>@enderror
                            </div>
                            <div>
                                <label class="usrf-label">Confirm New Password</label>
                                <div class="usrf-pwd-wrap">
                                    <input type="password" id="edit_pwd_confirm" name="password_confirmation" placeholder="Re-type new password" class="usrf-input" style="padding-right:36px;">
                                    <button type="button" onclick="togglePwd('edit_pwd_confirm', this)" class="usrf-pwd-eye"><i class="fa-regular fa-eye"></i></button>
                                </div>
                            </div>
                            <div>
                                <label class="usrf-label">Assigned Company / Organization</label>
                                <input type="text" name="company_name" value="{{ old('company_name', $user->company_name) }}" class="usrf-input">
                            </div>
                            <div>
                                <label class="usrf-label">Phone / Contact Number</label>
                                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="usrf-input">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2 -->
                <div class="usrf-lock-card">
                    <div class="usrf-lock-strip">
                        <div class="usrf-tab-group">
                            <div class="usrf-section-tab">
                                <span class="usrf-tab-ico">2</span>
                                <span>Role &amp; Access Level</span>
                            </div>
                            <svg class="usrf-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>

                        <div class="usrf-strip-right">
                            <label style="font-size:12px;font-weight:800;color:#0B2863;">Account Status:</label>
                            <select name="status" class="usrf-select" style="width:auto;height:34px;">
                                <option value="active" {{ old('status', $user->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $user->status) === 'inactive' ? 'selected' : '' }}>Inactive / Suspended</option>
                            </select>
                            @error('status')<span style="font-size:11.5px;color:#DC2626;font-weight:700;">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="usrf-body">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($roles as $key => $roleData)
                                <label class="usrf-role-card {{ old('role', $user->role) === $key ? 'is-selected' : '' }}">
                                    <input type="radio" name="role" value="{{ $key }}" {{ old('role', $user->role) === $key ? 'checked' : '' }} onchange="onRoleChanged('{{ $key }}')" style="margin-top:4px;accent-color:#1565C0;">
                                    <span class="usrf-role-ico"><i class="fa-solid {{ $roleIcons[$key] ?? 'fa-user' }}"></i></span>
                                    <div style="flex:1;min-width:0;">
                                        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                                            <span style="font-weight:800;font-size:13.5px;color:#0B2863;">{{ $roleData['name'] }}</span>
                                            <span style="padding:1px 8px;border-radius:999px;font-size:10.5px;font-weight:800;background:#DBEAFE;color:#1D4ED8;">{{ ucwords(str_replace('_', ' ', $key)) }}</span>
                                        </div>
                                        <p style="font-size:12px;color:#475569;margin:4px 0 0;line-height:1.4;">{{ $roleData['description'] }}</p>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        @error('role')<span style="font-size:11.5px;color:#DC2626;margin-top:6px;display:block;font-weight:700;">{{ $message }}</span>@enderror
                    </div>
                </div>

                <!-- Section 3 -->
                <div class="usrf-lock-card">
                    <div class="usrf-lock-strip">
                        <div class="usrf-tab-group">
                            <div class="usrf-section-tab">
                                <span class="usrf-tab-ico">3</span>
                                <span>Module Permissions</span>
                            </div>
                            <svg class="usrf-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>

                        <div class="usrf-strip-right">
                            <button type="button" onclick="selectAllPermissions(true)" class="usrf-btn usrf-btn-white" style="height:32px;padding:0 11px;font-size:12px;">
                                <i class="fa-solid fa-square-check" style="color:#1565C0;"></i><span>Check All</span>
                            </button>
                            <button type="button" onclick="selectAllPermissions(false)" class="usrf-btn usrf-btn-white" style="height:32px;padding:0 11px;font-size:12px;">
                                <i class="fa-regular fa-square" style="color:#64748B;"></i><span>Uncheck All</span>
                            </button>
                        </div>
                    </div>

                    <div class="usrf-body" style="display:flex;flex-direction:column;gap:12px;">
                        @foreach($permissionGroups as $groupName => $perms)
                            @continue($groupName === 'System Settings')
                            <div class="usrf-perm-group">
                                <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:8px;margin-bottom:10px;">
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        <span style="width:28px;height:28px;border-radius:7px;background:#DBEAFE;color:#0052B4;display:inline-flex;align-items:center;justify-content:center;font-size:13px;">
                                            <i class="fa-solid {{ $groupIcons[$groupName] ?? 'fa-shield-halved' }}"></i>
                                        </span>
                                        <span style="font-size:13px;font-weight:800;color:#0B2863;">{{ $groupName }}</span>
                                        @if(str_contains($groupName, 'Finance'))
                                            <span style="padding:2px 10px;border-radius:999px;font-size:11px;font-weight:700;background:#DCFCE7;color:#15803D;border:1px solid #86EFAC;">
                                                <i class="fa-solid fa-shield-check" style="margin-right:4px;"></i>Bank Accounts &amp; Vaults Security Included
                                            </span>
                                        @endif
                                    </div>
                                    <button type="button" onclick="toggleGroupCheckboxes('{{ Str::slug($groupName) }}')"
                                            style="font-size:11.5px;font-weight:700;color:#0052B4;border:1px solid #93C5FD;background:#FFFFFF;padding:3px 10px;border-radius:999px;cursor:pointer;">
                                        Toggle Group
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 group-container-{{ Str::slug($groupName) }}">
                                    @foreach($perms as $permKey => $permLabel)
                                        @php
                                            $isChecked = false;
                                            if (is_array(old('custom_permissions'))) {
                                                $isChecked = in_array($permKey, old('custom_permissions'));
                                            } elseif ($user->isPrimaryAdmin()) {
                                                $isChecked = true;
                                            } elseif (is_array($user->custom_permissions)) {
                                                $isChecked = in_array($permKey, $user->custom_permissions);
                                            } elseif ($user->isSecondaryAdmin()) {
                                                $isChecked = !in_array($permKey, ['settings.color_theme', 'settings.font_system'], true);
                                            } else {
                                                $isChecked = in_array($permKey, $rolePermissions);
                                            }
                                            $isSens = in_array($permKey, $sensitiveBankKeys, true);
                                        @endphp
                                        <label class="usrf-perm-item {{ $isSens ? 'is-sensitive' : '' }}">
                                            <input type="checkbox" name="custom_permissions[]" value="{{ $permKey }}" class="perm-checkbox mt-0.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500" {{ $isChecked ? 'checked' : '' }}>
                                            <div class="flex-1 leading-tight">
                                                <div style="font-size:12.5px;font-weight:700;color:#0B2863;">{{ $permLabel }}</div>
                                                <div style="font-size:11px;font-family:ui-monospace,monospace;color:#64748B;margin-top:2px;">{{ $permKey }}</div>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if(isset($permissionGroups['System Settings']))
                    @php
                        $sysSettingsPerms = $permissionGroups['System Settings'];
                    @endphp
                    <!-- Section 4: Dedicated System Settings Access Control -->
                    <div class="usrf-lock-card">
                        <div class="usrf-lock-strip">
                            <div class="usrf-tab-group">
                                <div class="usrf-section-tab">
                                    <span class="usrf-tab-ico">4</span>
                                    <span>System Settings</span>
                                </div>
                                <svg class="usrf-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                            <div class="usrf-strip-right">
                                <span style="padding:3px 11px;border-radius:999px;font-size:11px;font-weight:700;background:#FEF2F2;color:#B91C1C;border:1px solid #FCA5A5;">
                                    <i class="fa-solid fa-lock" style="margin-right:4px;"></i>2nd Admin: Color Theme &amp; Font Settings Frozen Unless Allowed
                                </span>
                                <button type="button" onclick="toggleGroupCheckboxes('system-settings')"
                                        style="font-size:11.5px;font-weight:700;color:#0052B4;border:1px solid #93C5FD;background:#FFFFFF;padding:4px 12px;border-radius:999px;cursor:pointer;">
                                    Toggle System Settings
                                </button>
                            </div>
                        </div>

                        <div class="usrf-body">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 group-container-system-settings">
                                @foreach($sysSettingsPerms as $permKey => $permLabel)
                                    @php
                                        $isChecked = false;
                                        if (is_array(old('custom_permissions'))) {
                                            $isChecked = in_array($permKey, old('custom_permissions'));
                                        } elseif ($user->isPrimaryAdmin()) {
                                            $isChecked = true;
                                        } elseif (is_array($user->custom_permissions)) {
                                            $isChecked = in_array($permKey, $user->custom_permissions);
                                        } elseif ($user->isSecondaryAdmin()) {
                                            $isChecked = !in_array($permKey, ['settings.color_theme', 'settings.font_system'], true);
                                        } else {
                                            $isChecked = in_array($permKey, $rolePermissions);
                                        }
                                        $isFreezeSensitive = in_array($permKey, ['settings.color_theme', 'settings.font_system'], true);
                                    @endphp
                                    <label class="usrf-perm-item {{ $isFreezeSensitive ? 'is-sensitive' : '' }}">
                                        <input type="checkbox" name="custom_permissions[]" value="{{ $permKey }}" class="perm-checkbox mt-0.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500" {{ $isChecked ? 'checked' : '' }}>
                                        <div class="flex-1 leading-tight">
                                            <div style="font-size:12.5px;font-weight:700;color:#0B2863;">{{ $permLabel }}</div>
                                            <div style="font-size:11px;font-family:ui-monospace,monospace;color:#64748B;margin-top:2px;">{{ $permKey }}</div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Footer Bar -->
                <div style="background:#FFFFFF;border:2px solid #1565C0;border-radius:14px;padding:13px 20px;display:flex;align-items:center;justify-content:space-between;gap:12px;">
                    <a href="{{ route('users.index') }}" class="usrf-btn usrf-btn-white">
                        <i class="fa-solid fa-xmark"></i><span>Cancel &amp; Return</span>
                    </a>
                    <button type="submit" class="usrf-btn usrf-btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i><span>Save Changes</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePwd(id, btn) {
            const input = document.getElementById(id);
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.innerHTML = show ? '<i class="fa-regular fa-eye-slash"></i>' : '<i class="fa-regular fa-eye"></i>';
        }
        function selectAllPermissions(check) {
            document.querySelectorAll('.perm-checkbox').forEach(cb => cb.checked = check);
        }
        function toggleGroupCheckboxes(slug) {
            const container = document.querySelector('.group-container-' + slug);
            if (container) {
                const boxes = container.querySelectorAll('.perm-checkbox');
                const anyUnchecked = Array.from(boxes).some(b => !b.checked);
                boxes.forEach(b => b.checked = anyUnchecked);
            }
        }
        const ROLE_PERM_DEFAULTS = @json($rolePermMap);
        function syncRoleCardSelection() {
            document.querySelectorAll('.usrf-role-card').forEach(card => {
                const radio = card.querySelector('input[type="radio"][name="role"]');
                card.classList.toggle('is-selected', Boolean(radio && radio.checked));
            });
        }
        const IS_PRIMARY_ADMIN_USER = {{ $user->isPrimaryAdmin() ? 'true' : 'false' }};
        const FROZEN_SECOND_ADMIN_PERMS = ['settings.color_theme', 'settings.font_system'];
        function onRoleChanged(roleKey) {
            syncRoleCardSelection();
            if (roleKey === 'admin') {
                if (IS_PRIMARY_ADMIN_USER) {
                    selectAllPermissions(true);
                } else {
                    document.querySelectorAll('.perm-checkbox').forEach(cb => {
                        cb.checked = !FROZEN_SECOND_ADMIN_PERMS.includes(cb.value);
                    });
                }
                return;
            }
            const allowed = ROLE_PERM_DEFAULTS[roleKey] || [];
            document.querySelectorAll('.perm-checkbox').forEach(cb => {
                cb.checked = allowed.includes(cb.value);
            });
        }
        document.addEventListener('DOMContentLoaded', syncRoleCardSelection);
    </script>
</x-app-layout>
