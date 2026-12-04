<x-app-layout>
    <style>
        .usrf-shell { background-color: #ecf2f8; min-height: calc(100vh - 64px); padding: 24px 28px 44px; color: #0e2443; }
        .usrf-container { max-width: 980px; margin: 0 auto; display: flex; flex-direction: column; gap: 20px; }
        .usrf-header-row { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 16px; }
        .usrf-breadcrumb { display: flex; align-items: center; gap: 7px; font-size: 0.78rem; font-weight: 700; color: #64748b; margin-bottom: 5px; }
        .usrf-breadcrumb a { color: #1f62d6; text-decoration: none; }
        .usrf-title { font-size: 1.6rem; font-weight: 800; color: #0e2443; margin: 0; line-height: 1.2; }
        .usrf-sub { font-size: 0.875rem; color: #5b6b82; margin: 4px 0 0; }
        .usrf-card { background: #ffffff; border: 1px solid #d5e0ec; border-radius: 12px; box-shadow: 0 4px 14px rgba(14, 36, 67, 0.05); padding: 20px 22px; }
        .usrf-sec-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; padding-bottom: 12px; margin-bottom: 16px; border-bottom: 1px solid #e2e8f0; }
        .usrf-num { width: 26px; height: 26px; border-radius: 9999px; background: #e8f1ff; color: #1f62d6; font-size: 0.76rem; font-weight: 800; display: inline-flex; align-items: center; justify-content: center; }
        .usrf-label { display: block; font-size: 0.74rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.03em; color: #0e2443; margin-bottom: 5px; }
        .usrf-input, .usrf-select { width: 100%; height: 38px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.82rem; color: #0e2443; outline: none; background: #ffffff; }
        .usrf-input:focus, .usrf-select:focus { border-color: #1f62d6; box-shadow: 0 0 0 3px rgba(31, 98, 214, 0.14); }
        .usrf-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; height: 38px; padding: 0 16px; border-radius: 8px; font-size: 0.82rem; font-weight: 700; text-decoration: none; cursor: pointer; border: 1px solid transparent; }
        .usrf-btn-white { background: #ffffff; border-color: #cfd9e6; color: #0e2443; }
        .usrf-btn-primary { background: #1f62d6; border-color: #1a54bd; color: #ffffff; box-shadow: 0 2px 6px rgba(31, 98, 214, 0.24); }
        .usrf-btn-primary:hover { background: #1851b5; }
    </style>

    <div class="usrf-shell">
        <div class="usrf-container">

            <div class="usrf-header-row">
                <div>
                    <div class="usrf-breadcrumb">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                        <span>/</span>
                        <a href="{{ route('users.index') }}">Users &amp; Roles</a>
                        <span>/</span>
                        <span style="color: #0e2443;">Edit User</span>
                    </div>
                    <h1 class="usrf-title">Edit User: {{ $user->name }}</h1>
                    <p class="usrf-sub">Update role assignment, adjust module permissions, or toggle account status.</p>
                </div>
                <a href="{{ route('users.index') }}" class="usrf-btn usrf-btn-white">&larr; Back to Users</a>
            </div>

            <form method="POST" action="{{ route('users.update', $user) }}" style="display: flex; flex-direction: column; gap: 18px;">
                @csrf
                @method('PUT')

                <!-- Card 1 -->
                <div class="usrf-card">
                    <div class="usrf-sec-head">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span class="usrf-num">1</span>
                            <div>
                                <div style="font-size: 0.88rem; font-weight: 800; color: #0e2443; text-transform: uppercase;">User Identity &amp; Authentication</div>
                                <div style="font-size: 0.74rem; color: #5b6b82;">Leave password blank to keep current password unchanged</div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="usrf-label">Full Name <span style="color: #be123c;">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="usrf-input">
                            @error('name')<span style="font-size: 0.74rem; color: #be123c; margin-top: 3px; display: block;">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="usrf-label">Email Address <span style="color: #be123c;">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="usrf-input">
                            @error('email')<span style="font-size: 0.74rem; color: #be123c; margin-top: 3px; display: block;">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="usrf-label">New Password (Optional)</label>
                            <input type="password" name="password" placeholder="Leave empty to keep current password" class="usrf-input">
                            @error('password')<span style="font-size: 0.74rem; color: #be123c; margin-top: 3px; display: block;">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="usrf-label">Confirm New Password</label>
                            <input type="password" name="password_confirmation" placeholder="Re-type new password" class="usrf-input">
                        </div>
                        <div>
                            <label class="usrf-label">Assigned Company / Organization</label>
                            <input type="text" name="company_name" value="{{ old('company_name', $user->company_name) }}" class="usrf-input">
                        </div>
                        <div>
                            <label class="usrf-label">Mobile / Contact Number</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="usrf-input">
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="usrf-card">
                    <div class="usrf-sec-head">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span class="usrf-num">2</span>
                            <div>
                                <div style="font-size: 0.88rem; font-weight: 800; color: #0e2443; text-transform: uppercase;">Role &amp; Access Level</div>
                                <div style="font-size: 0.74rem; color: #5b6b82;">Current role: <strong style="color: #1f62d6;">{{ $user->getRoleDisplayName() }}</strong></div>
                            </div>
                        </div>

                        <div style="display: flex; align-items: center; gap: 8px;">
                            <label style="font-size: 0.76rem; font-weight: 800; color: #0e2443;">Account Status:</label>
                            <select name="status" class="usrf-select" style="width: auto; height: 34px;">
                                <option value="active" {{ old('status', $user->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $user->status) === 'inactive' ? 'selected' : '' }}>Inactive / Suspended</option>
                            </select>
                            @error('status')<span style="font-size: 0.74rem; color: #be123c;">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($roles as $key => $roleData)
                            <label class="flex items-start p-3.5 rounded-xl border {{ old('role', $user->role) === $key ? 'border-blue-500 bg-blue-50/50' : 'border-slate-200 bg-slate-50/60' }} hover:border-blue-400 cursor-pointer transition">
                                <input type="radio" name="role" value="{{ $key }}" {{ old('role', $user->role) === $key ? 'checked' : '' }} onchange="onRoleChanged('{{ $key }}')" class="mt-0.5 text-blue-600 focus:ring-blue-500 border-slate-300">
                                <div class="ms-3 flex-1">
                                    <div class="flex items-center gap-2">
                                        <span style="font-weight: 800; font-size: 0.82rem; color: #0e2443;">{{ $roleData['name'] }}</span>
                                        <span style="padding: 1px 7px; border-radius: 6px; font-size: 0.66rem; font-weight: 800; background: #e8f1ff; color: #1f62d6;">{{ strtoupper($key) }}</span>
                                    </div>
                                    <p style="font-size: 0.74rem; color: #5b6b82; margin: 4px 0 0;">{{ $roleData['description'] }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('role')<span style="font-size: 0.74rem; color: #be123c; margin-top: 6px; display: block;">{{ $message }}</span>@enderror
                </div>

                <!-- Card 3 -->
                <div class="usrf-card">
                    <div class="usrf-sec-head">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span class="usrf-num">3</span>
                            <div>
                                <div style="font-size: 0.88rem; font-weight: 800; color: #0e2443; text-transform: uppercase;">Module Permissions</div>
                                <div style="font-size: 0.74rem; color: #5b6b82;">Checked permissions are active for this user account</div>
                            </div>
                        </div>

                        <div style="display: flex; align-items: center; gap: 6px;">
                            <button type="button" onclick="selectAllPermissions(true)" class="usrf-btn usrf-btn-white" style="height: 30px; padding: 0 10px; font-size: 0.74rem;">Check All</button>
                            <button type="button" onclick="selectAllPermissions(false)" class="usrf-btn usrf-btn-white" style="height: 30px; padding: 0 10px; font-size: 0.74rem;">Uncheck All</button>
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        @foreach($permissionGroups as $groupName => $perms)
                            <div style="padding: 12px 14px; border-radius: 10px; border: 1px solid #d5e0ec; background: #f8fafd;">
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                                    <span style="font-size: 0.76rem; font-weight: 800; text-transform: uppercase; color: #0e2443;">{{ $groupName }}</span>
                                    <button type="button" onclick="toggleGroupCheckboxes('{{ Str::slug($groupName) }}')" style="font-size: 0.72rem; font-weight: 700; color: #1f62d6; border: none; background: transparent; cursor: pointer;">Toggle Group</button>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 group-container-{{ Str::slug($groupName) }}">
                                    @foreach($perms as $permKey => $permLabel)
                                        @php
                                            $isChecked = false;
                                            if (is_array(old('custom_permissions'))) {
                                                $isChecked = in_array($permKey, old('custom_permissions'));
                                            } elseif ($user->isAdmin()) {
                                                $isChecked = true;
                                            } elseif (is_array($user->custom_permissions)) {
                                                $isChecked = in_array($permKey, $user->custom_permissions);
                                            } else {
                                                $isChecked = in_array($permKey, $rolePermissions);
                                            }
                                        @endphp
                                        <label class="flex items-start gap-2 p-2 rounded-lg bg-white border border-slate-200 hover:border-blue-300 cursor-pointer transition">
                                            <input type="checkbox" name="custom_permissions[]" value="{{ $permKey }}" class="perm-checkbox mt-0.5 text-blue-600 focus:ring-blue-500 border-slate-300 rounded" {{ $isChecked ? 'checked' : '' }}>
                                            <div class="flex-1 leading-tight">
                                                <div style="font-size: 0.76rem; font-weight: 700; color: #0e2443;">{{ $permLabel }}</div>
                                                <div style="font-size: 0.66rem; font-family: monospace; color: #64748b; margin-top: 2px;">{{ $permKey }}</div>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Footer Bar -->
                <div class="usrf-card" style="padding: 14px 20px; display: flex; align-items: center; justify-content: space-between;">
                    <a href="{{ route('users.index') }}" class="usrf-btn usrf-btn-white">Cancel &amp; Return</a>
                    <button type="submit" class="usrf-btn usrf-btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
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
        function onRoleChanged(roleKey) {
            if (roleKey === 'admin') {
                selectAllPermissions(true);
            }
        }
    </script>
</x-app-layout>
