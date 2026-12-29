@php
    $roleDisplay = $user->role === 'admin' ? 'Administrator' : ucwords(str_replace('_', ' ', (string) $user->role));
    $statusDisplay = ucfirst((string) ($user->status ?: 'active'));
    $avatarUrl = $user->avatarUrl();
    $initials = '';
    foreach (array_slice(preg_split('/\s+/', trim((string) $user->name)), 0, 2) as $p) {
        $initials .= strtoupper(mb_substr($p, 0, 1));
    }
    $notifPrefs = $user->notification_preferences ?? [
        'tender_deadlines' => true,
        'bill_alerts' => true,
        'task_reminders' => true,
        'backup_alerts' => true,
    ];
    $lastLoginDisplay = $user->last_login_at
        ? $user->last_login_at->timezone('Asia/Karachi')->format('d-M-Y, h:i A')
        : now('Asia/Karachi')->format('d-M-Y, h:i A');
@endphp

<x-app-layout>
    <style>
        .prof-shell {
            font-family: var(--erp-font-family, 'Inter', system-ui, sans-serif);
            background: linear-gradient(180deg, #E2EEFB 0%, #F5F8FE 52%, #E7F1FC 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 20px 42px;
            color: #0B2863;
        }
        .prof-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            box-sizing: border-box;
            font-style: normal !important;
        }
        .prof-container {
            max-width: 1220px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .prof-card {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(21, 101, 192, 0.12);
            overflow: hidden;
        }
        .prof-card-banner {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 52%, #0EA5E9 100%);
            padding: 14px 20px;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border-bottom: 2px solid #1565C0;
        }
        .prof-layout-grid {
            padding: 18px;
            display: grid;
            grid-template-columns: 260px minmax(0, 1fr);
            gap: 18px;
            align-items: start;
        }
        @media (max-width: 900px) {
            .prof-layout-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }
        .prof-left-rail {
            background: #F8FBFF;
            border: 1.5px solid #C9E1FF;
            border-radius: 14px;
            padding: 18px 14px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
        }
        .prof-avatar-ring {
            width: 108px;
            height: 108px;
            border-radius: 999px;
            border: 3px solid #0866D9;
            padding: 3px;
            background: #FFFFFF;
            box-shadow: 0 6px 16px rgba(8, 102, 217, 0.18);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .prof-tab-list {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .prof-tab-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 10px;
            border: 1px solid transparent;
            background: transparent;
            color: #0B2863;
            font-size: 13px;
            font-weight: 700;
            text-align: left;
            cursor: pointer;
            transition: all 0.18s ease;
        }
        .prof-tab-btn:hover:not(.is-active) {
            background: #E8F1FD;
            color: #0052B4;
        }
        .prof-tab-btn.is-active {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(8, 102, 217, 0.25);
        }
        .prof-tab-btn i {
            width: 18px;
            text-align: center;
            font-size: 14px;
        }
        .prof-right-panel {
            background: #FFFFFF;
            border: 1.5px solid #C9E1FF;
            border-radius: 14px;
            padding: 18px 20px;
        }
        .prof-pill-title {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 7px 16px;
            border-radius: 999px;
            background: #E6F0FF;
            border: 1px solid #BFD7F4;
            color: #0B2863;
            font-size: 15px;
            font-weight: 800;
        }
        .prof-overview-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 220px;
            gap: 20px;
            align-items: start;
            margin-top: 16px;
        }
        @media (max-width: 780px) {
            .prof-overview-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }
        .prof-info-table {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .prof-info-row {
            display: grid;
            grid-template-columns: 180px 14px minmax(0, 1fr);
            align-items: center;
            padding: 8px 12px;
            border-radius: 9px;
            background: #F4F8FE;
            border: 1px solid #E3EEF9;
            font-size: 13px;
        }
        .prof-info-row:nth-child(even) {
            background: #FFFFFF;
        }
        .prof-info-lbl {
            display: flex;
            align-items: center;
            gap: 9px;
            font-weight: 700;
            color: #0B2863;
        }
        .prof-info-lbl i {
            width: 16px;
            text-align: center;
            color: #0866D9;
        }
        .prof-info-val {
            font-weight: 700;
            color: #0F172A;
            word-break: break-word;
        }
        .prof-photo-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            padding: 16px;
            border-radius: 14px;
            background: #F8FBFF;
            border: 1.5px solid #C9E1FF;
        }
        .prof-big-avatar {
            width: 152px;
            height: 152px;
            border-radius: 999px;
            border: 4px solid #0866D9;
            padding: 4px;
            background: #FFFFFF;
            box-shadow: 0 8px 22px rgba(8, 102, 217, 0.22);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .prof-quick-info {
            margin-top: 18px;
            padding: 12px 16px;
            border-radius: 12px;
            background: #EAF3FE;
            border: 1.5px solid #9DC0EC;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .prof-input {
            width: 100%;
            height: 38px;
            padding: 0 12px;
            border: 1.5px solid #9DC0EC;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #0F172A;
            background: #FFFFFF;
        }
        .prof-input:focus {
            outline: none;
            border-color: #0866D9;
            box-shadow: 0 0 0 3px rgba(8, 102, 217, 0.14);
        }
    </style>

    <div class="prof-shell" x-data="{ tab: '{{ $activeTab }}', editing: {{ $errors->any() && $activeTab === 'overview' ? 'true' : 'false' }} }">
        <div class="prof-container">

            @if(session('success'))
                <div class="px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs font-bold flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('status') === 'password-updated')
                <div class="px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs font-bold flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>Password updated successfully.</span>
                </div>
            @endif
            @if($errors->any())
                <div class="px-4 py-3 rounded-xl bg-rose-50 border border-rose-300 text-rose-800 text-xs font-bold space-y-1">
                    @foreach($errors->all() as $err)
                        <div><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <!-- Main Unified Profile Card (Matching My Profile Overview Screenshot) -->
            <div class="prof-card">
                <div class="prof-card-banner">
                    <div class="flex items-center gap-3">
                        <span class="erp-master-3d-ico-sm" aria-hidden="true">
                            <x-master-icon type="my_profile" size="42" />
                        </span>
                        <div>
                            <h1 class="text-[18px] font-extrabold m-0 leading-tight">My Profile</h1>
                            <p class="text-[12px] text-sky-100 m-0">Personal Account Overview, Credentials &amp; Security Settings</p>
                        </div>
                    </div>

                    <a href="{{ route('dashboard') }}" class="px-3.5 py-1.5 rounded-lg bg-white text-[#0B2863] text-xs font-bold no-underline inline-flex items-center gap-1.5 shadow-sm hover:bg-blue-50">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Back To Dashboard</span>
                    </a>
                </div>

                <div class="prof-layout-grid">
                    <!-- Left Sub-Sidebar Profile Summary & Menu -->
                    <div class="prof-left-rail">
                        <div class="prof-avatar-ring">
                            @if($avatarUrl)
                                <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" class="w-full h-full object-cover rounded-full">
                            @else
                                <div class="w-full h-full rounded-full bg-gradient-to-br from-[#0052B4] to-[#0EA5E9] text-white flex items-center justify-center text-3xl font-extrabold">
                                    {{ $initials ?: 'A' }}
                                </div>
                            @endif
                        </div>

                        <div class="text-center">
                            <div class="text-[16px] font-extrabold text-[#0B2863]">{{ $user->name }}</div>
                            <div class="text-[13px] font-bold text-[#0866D9] mt-0.5">{{ $roleDisplay }}</div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[11.5px] font-bold mt-2 border border-emerald-200">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span>{{ $statusDisplay }}</span>
                            </span>
                        </div>

                        <div class="prof-tab-list">
                            <button type="button" @click="tab = 'overview'" class="prof-tab-btn" :class="{ 'is-active': tab === 'overview' }">
                                <i class="fa-solid fa-user"></i>
                                <span>Profile Overview</span>
                            </button>
                            <button type="button" @click="tab = 'password'" class="prof-tab-btn" :class="{ 'is-active': tab === 'password' }">
                                <i class="fa-solid fa-lock"></i>
                                <span>Change Password</span>
                            </button>
                            <button type="button" @click="tab = 'notifications'" class="prof-tab-btn" :class="{ 'is-active': tab === 'notifications' }">
                                <i class="fa-solid fa-bell"></i>
                                <span>Notification Settings</span>
                            </button>
                            <button type="button" @click="tab = 'activity'" class="prof-tab-btn" :class="{ 'is-active': tab === 'activity' }">
                                <i class="fa-solid fa-clock-rotate-left"></i>
                                <span>Activity Log</span>
                            </button>
                            <button type="button" @click="tab = 'security'" class="prof-tab-btn" :class="{ 'is-active': tab === 'security' }">
                                <i class="fa-solid fa-shield-halved"></i>
                                <span>Security</span>
                            </button>
                        </div>
                    </div>

                    <!-- Right Dynamic Tab Content Panel -->
                    <div class="prof-right-panel">

                        <!-- TAB 1: PROFILE OVERVIEW -->
                        <div x-show="tab === 'overview'">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="prof-pill-title">
                                    <i class="fa-solid fa-user text-[#0866D9]"></i>
                                    <span>Profile Overview</span>
                                </div>

                                <button type="button"
                                        @click="editing = !editing"
                                        class="px-4 py-2 rounded-lg text-xs font-bold inline-flex items-center gap-2 cursor-pointer transition border"
                                        :class="editing ? 'bg-slate-100 border-slate-300 text-slate-700' : 'bg-[#0866D9] border-[#0866D9] text-white hover:bg-[#0052B4]'">
                                    <i class="fa-solid" :class="editing ? 'fa-xmark' : 'fa-pen-to-square'"></i>
                                    <span x-text="editing ? 'Cancel Edit' : 'Edit Profile Details'"></span>
                                </button>
                            </div>

                            <div class="prof-overview-grid">
                                <!-- Info Readout OR Edit Form -->
                                <div>
                                    <div x-show="!editing" class="prof-info-table">
                                        <div class="prof-info-row">
                                            <span class="prof-info-lbl"><i class="fa-solid fa-user"></i> Full Name</span>
                                            <span class="font-bold text-slate-500">:</span>
                                            <span class="prof-info-val">{{ $user->name }}</span>
                                        </div>
                                        <div class="prof-info-row">
                                            <span class="prof-info-lbl"><i class="fa-solid fa-user-shield"></i> User Role</span>
                                            <span class="font-bold text-slate-500">:</span>
                                            <span class="prof-info-val">{{ $roleDisplay }}</span>
                                        </div>
                                        <div class="prof-info-row">
                                            <span class="prof-info-lbl"><i class="fa-solid fa-building"></i> Company Name</span>
                                            <span class="font-bold text-slate-500">:</span>
                                            <span class="prof-info-val">{{ $user->company_name ?: 'Al-Madina Enterprises' }}</span>
                                        </div>
                                        <div class="prof-info-row">
                                            <span class="prof-info-lbl"><i class="fa-solid fa-user-tie"></i> Designation</span>
                                            <span class="font-bold text-slate-500">:</span>
                                            <span class="prof-info-val">{{ $user->designation ?: 'Proprietor / CEO' }}</span>
                                        </div>
                                        <div class="prof-info-row">
                                            <span class="prof-info-lbl"><i class="fa-solid fa-phone"></i> Cell Number</span>
                                            <span class="font-bold text-slate-500">:</span>
                                            <span class="prof-info-val">{{ $user->phone ?: '+92 300 2216873' }}</span>
                                        </div>
                                        <div class="prof-info-row">
                                            <span class="prof-info-lbl"><i class="fa-solid fa-envelope"></i> Email Address</span>
                                            <span class="font-bold text-slate-500">:</span>
                                            <span class="prof-info-val">{{ $user->email }}</span>
                                        </div>
                                        <div class="prof-info-row">
                                            <span class="prof-info-lbl"><i class="fa-solid fa-calendar-days"></i> Company Established</span>
                                            <span class="font-bold text-slate-500">:</span>
                                            <span class="prof-info-val">{{ $user->company_established ?: '14-Jul-2004' }}</span>
                                        </div>
                                        <div class="prof-info-row">
                                            <span class="prof-info-lbl"><i class="fa-solid fa-right-to-bracket"></i> Last Login</span>
                                            <span class="font-bold text-slate-500">:</span>
                                            <span class="prof-info-val">{{ $lastLoginDisplay }}</span>
                                        </div>
                                        <div class="prof-info-row">
                                            <span class="prof-info-lbl"><i class="fa-solid fa-circle-check"></i> Account Status</span>
                                            <span class="font-bold text-slate-500">:</span>
                                            <span class="prof-info-val">
                                                <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold border border-emerald-200">
                                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                                    {{ $statusDisplay }}
                                                </span>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Editable Profile Details Form -->
                                    <form x-show="editing" method="POST" action="{{ route('profile.update') }}" style="display:none;" class="space-y-3 bg-[#F8FBFF] p-4 rounded-xl border border-[#C9E1FF]">
                                        @csrf
                                        @method('PATCH')
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                            <div>
                                                <label class="block text-xs font-bold text-[#0B2863] mb-1">Full Name <span class="text-rose-600">*</span></label>
                                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="prof-input">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-[#0B2863] mb-1">Designation</label>
                                                <input type="text" name="designation" value="{{ old('designation', $user->designation ?: 'Proprietor / CEO') }}" class="prof-input">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-[#0B2863] mb-1">Company Name</label>
                                                <input type="text" name="company_name" value="{{ old('company_name', $user->company_name ?: 'Al-Madina Enterprises') }}" class="prof-input">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-[#0B2863] mb-1">Company Established</label>
                                                <input type="text" name="company_established" value="{{ old('company_established', $user->company_established ?: '14-Jul-2004') }}" class="prof-input">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-[#0B2863] mb-1">Cell Number</label>
                                                <input type="text" name="phone" value="{{ old('phone', $user->phone ?: '+92 300 2216873') }}" class="prof-input">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-[#0B2863] mb-1">Email Address <span class="text-rose-600">*</span></label>
                                                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="prof-input">
                                            </div>
                                        </div>

                                        <div class="flex justify-end gap-2 pt-2">
                                            <button type="button" @click="editing = false" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 text-xs font-bold cursor-pointer">Cancel</button>
                                            <button type="submit" class="px-5 py-2 rounded-lg bg-[#0866D9] hover:bg-[#0052B4] border-0 text-white text-xs font-extrabold cursor-pointer inline-flex items-center gap-2">
                                                <i class="fa-solid fa-floppy-disk"></i> Save Profile
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <!-- Right Photo Card + Change Photo Upload -->
                                <div class="prof-photo-card">
                                    <div class="prof-big-avatar">
                                        @if($avatarUrl)
                                            <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" class="w-full h-full object-cover rounded-full">
                                        @else
                                            <div class="w-full h-full rounded-full bg-gradient-to-br from-[#0052B4] to-[#0EA5E9] text-white flex items-center justify-center text-5xl font-extrabold">
                                                {{ $initials ?: 'A' }}
                                            </div>
                                        @endif
                                    </div>

                                    <form method="POST" action="{{ route('profile.photo') }}" enctype="multipart/form-data" id="avatarUploadForm" class="w-full text-center">
                                        @csrf
                                        <label class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#0052B4] to-[#0866D9] text-white text-xs font-extrabold cursor-pointer shadow hover:opacity-95 transition">
                                            <i class="fa-solid fa-camera"></i>
                                            <span id="avatarUploadBtnText">Change Photo</span>
                                            <input type="file" name="avatar" id="avatarFileInput" accept="image/jpeg,image/png,image/webp,image/*" class="hidden" onchange="handleAvatarFileChange(this)">
                                        </label>
                                    </form>
                                    <span class="text-[11px] font-medium text-slate-500 text-center">JPG, PNG or WEBP (Max 4 MB)</span>
                                    <script>
                                        function handleAvatarFileChange(input) {
                                            const form = document.getElementById('avatarUploadForm');
                                            const labelText = document.getElementById('avatarUploadBtnText');
                                            const file = input?.files?.[0];
                                            if (!file || !form) return;
                                            if (labelText) labelText.textContent = 'Uploading...';
                                            // Resize large images client-side so uploads >1.5MB stay well under server 2MB limits
                                            if (file.size <= 1500000 || !file.type.startsWith('image/')) {
                                                form.submit();
                                                return;
                                            }
                                            const reader = new FileReader();
                                            reader.onload = function (ev) {
                                                const img = new Image();
                                                img.onload = function () {
                                                    const maxDim = 900;
                                                    let w = img.width, h = img.height;
                                                    if (w > maxDim || h > maxDim) {
                                                        const ratio = Math.min(maxDim / w, maxDim / h);
                                                        w = Math.round(w * ratio);
                                                        h = Math.round(h * ratio);
                                                    }
                                                    const canvas = document.createElement('canvas');
                                                    canvas.width = w;
                                                    canvas.height = h;
                                                    canvas.getContext('2d').drawImage(img, 0, 0, w, h);
                                                    canvas.toBlob(function (blob) {
                                                        if (blob) {
                                                            const compressed = new File([blob], (file.name || 'avatar').replace(/\.[^.]+$/, '') + '.jpg', { type: 'image/jpeg' });
                                                            const dt = new DataTransfer();
                                                            dt.items.add(compressed);
                                                            input.files = dt.files;
                                                        }
                                                        form.submit();
                                                    }, 'image/jpeg', 0.86);
                                                };
                                                img.onerror = function () { form.submit(); };
                                                img.src = ev.target.result;
                                            };
                                            reader.onerror = function () { form.submit(); };
                                            reader.readAsDataURL(file);
                                        }
                                    </script>
                                </div>
                            </div>

                            <!-- Quick Info Alert -->
                            <div class="prof-quick-info">
                                <span class="w-10 h-10 rounded-full bg-[#0866D9] text-white flex items-center justify-center text-lg shrink-0">
                                    <i class="fa-solid fa-info"></i>
                                </span>
                                <div>
                                    <div class="text-[14px] font-extrabold text-[#0B2863]">Quick Info</div>
                                    <div class="text-[12.5px] font-medium text-slate-600 mt-0.5">
                                        You can update your profile information, upload your photo, change password, and manage your account settings right from here.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TAB 2: CHANGE PASSWORD -->
                        <div x-show="tab === 'password'" style="display:none;">
                            <div class="prof-pill-title mb-4">
                                <i class="fa-solid fa-lock text-[#0866D9]"></i>
                                <span>Change Password</span>
                            </div>

                            <form method="POST" action="{{ route('password.update') }}" class="max-w-lg space-y-4">
                                @csrf
                                @method('PUT')
                                <div>
                                    <label class="block text-xs font-bold text-[#0B2863] mb-1">Current Password</label>
                                    <input type="password" name="current_password" autocomplete="current-password" required class="prof-input">
                                    @if($errors->updatePassword->has('current_password'))
                                        <p class="text-xs text-rose-600 font-bold mt-1">{{ $errors->updatePassword->first('current_password') }}</p>
                                    @endif
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-[#0B2863] mb-1">New Password</label>
                                    <input type="password" name="password" autocomplete="new-password" required class="prof-input">
                                    @if($errors->updatePassword->has('password'))
                                        <p class="text-xs text-rose-600 font-bold mt-1">{{ $errors->updatePassword->first('password') }}</p>
                                    @endif
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-[#0B2863] mb-1">Confirm New Password</label>
                                    <input type="password" name="password_confirmation" autocomplete="new-password" required class="prof-input">
                                </div>
                                <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#0866D9] hover:bg-[#0052B4] border-0 text-white text-xs font-extrabold cursor-pointer inline-flex items-center gap-2">
                                    <i class="fa-solid fa-key"></i> Update Password
                                </button>
                            </form>
                        </div>

                        <!-- TAB 3: NOTIFICATION SETTINGS -->
                        <div x-show="tab === 'notifications'" style="display:none;">
                            <div class="prof-pill-title mb-4">
                                <i class="fa-solid fa-bell text-[#0866D9]"></i>
                                <span>Notification Settings</span>
                            </div>

                            <form method="POST" action="{{ route('profile.notifications') }}" class="space-y-3 max-w-xl">
                                @csrf
                                <label class="flex items-center justify-between p-3 rounded-xl border border-[#C9E1FF] bg-[#F8FBFF] cursor-pointer">
                                    <div>
                                        <div class="text-xs font-extrabold text-[#0B2863]">Tender Submission Deadline Alerts</div>
                                        <div class="text-[11px] text-slate-500">Receive reminders before tender submission and bid security closing dates.</div>
                                    </div>
                                    <input type="checkbox" name="tender_deadlines" value="1" {{ !empty($notifPrefs['tender_deadlines']) ? 'checked' : '' }} class="w-4 h-4 accent-[#0866D9]">
                                </label>
                                <label class="flex items-center justify-between p-3 rounded-xl border border-[#C9E1FF] bg-[#F8FBFF] cursor-pointer">
                                    <div>
                                        <div class="text-xs font-extrabold text-[#0B2863]">Bill Limit &amp; Payment Alerts</div>
                                        <div class="text-[11px] text-slate-500">Notify when account head one-bill limit warnings or cheque alerts occur.</div>
                                    </div>
                                    <input type="checkbox" name="bill_alerts" value="1" {{ !empty($notifPrefs['bill_alerts']) ? 'checked' : '' }} class="w-4 h-4 accent-[#0866D9]">
                                </label>
                                <label class="flex items-center justify-between p-3 rounded-xl border border-[#C9E1FF] bg-[#F8FBFF] cursor-pointer">
                                    <div>
                                        <div class="text-xs font-extrabold text-[#0B2863]">To-Do Task Due Reminders</div>
                                        <div class="text-[11px] text-slate-500">Keep daily scheduled and overdue task counts highlighted.</div>
                                    </div>
                                    <input type="checkbox" name="task_reminders" value="1" {{ !empty($notifPrefs['task_reminders']) ? 'checked' : '' }} class="w-4 h-4 accent-[#0866D9]">
                                </label>
                                <label class="flex items-center justify-between p-3 rounded-xl border border-[#C9E1FF] bg-[#F8FBFF] cursor-pointer">
                                    <div>
                                        <div class="text-xs font-extrabold text-[#0B2863]">System Backup &amp; Security Alerts</div>
                                        <div class="text-[11px] text-slate-500">Get notified on scheduled ERP backups and restore operations.</div>
                                    </div>
                                    <input type="checkbox" name="backup_alerts" value="1" {{ !empty($notifPrefs['backup_alerts']) ? 'checked' : '' }} class="w-4 h-4 accent-[#0866D9]">
                                </label>
                                <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#0866D9] text-white text-xs font-extrabold border-0 cursor-pointer inline-flex items-center gap-2">
                                    <i class="fa-solid fa-floppy-disk"></i> Save Notification Preferences
                                </button>
                            </form>
                        </div>

                        <!-- TAB 5: ACTIVITY LOG -->
                        <div x-show="tab === 'activity'" style="display:none;">
                            <div class="flex items-center justify-between mb-4">
                                <div class="prof-pill-title">
                                    <i class="fa-solid fa-clock-rotate-left text-[#0866D9]"></i>
                                    <span>Recent Activity Log</span>
                                </div>
                                @if($user->hasPermission('activity_logs.view'))
                                    <a href="{{ route('activity-logs.index') }}" class="text-xs font-bold text-[#0866D9] hover:underline no-underline">View Full Audit Trail &rarr;</a>
                                @endif
                            </div>

                            <div class="border border-[#9DC0EC] rounded-xl overflow-hidden">
                                <table class="w-full border-collapse text-xs">
                                    <thead>
                                        <tr class="bg-[#EAF3FE] text-[#0B2863] border-b border-[#9DC0EC]">
                                            <th class="p-2.5 text-center">Date &amp; Time</th>
                                            <th class="p-2.5 text-center">Module</th>
                                            <th class="p-2.5 text-center">Action</th>
                                            <th class="p-2.5 text-left">Description</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentLogs as $log)
                                            <tr class="border-b border-slate-100 hover:bg-blue-50/50">
                                                <td class="p-2.5 text-center whitespace-nowrap">{{ $log->created_at?->timezone('Asia/Karachi')->format('d-M-Y h:i A') }}</td>
                                                <td class="p-2.5 text-center font-bold">{{ $log->module }}</td>
                                                <td class="p-2.5 text-center"><span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 font-bold">{{ ucfirst($log->action) }}</span></td>
                                                <td class="p-2.5 text-left">{{ $log->description }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="4" class="p-5 text-center text-slate-400 font-semibold">No recent activity records found.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- TAB 6: SECURITY -->
                        <div x-show="tab === 'security'" style="display:none;">
                            <div class="prof-pill-title mb-4">
                                <i class="fa-solid fa-shield-halved text-[#0866D9]"></i>
                                <span>Account Security</span>
                            </div>

                            <div class="space-y-4">
                                <div class="p-4 rounded-xl bg-[#F8FBFF] border border-[#C9E1FF] grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                    <div>
                                        <span class="text-slate-500 font-semibold block">Last Login Date &amp; Time</span>
                                        <strong class="text-[#0B2863] text-sm">{{ $lastLoginDisplay }}</strong>
                                    </div>
                                    <div>
                                        <span class="text-slate-500 font-semibold block">Last Login IP Address</span>
                                        <strong class="text-[#0B2863] text-sm">{{ $user->last_login_ip ?: request()->ip() }}</strong>
                                    </div>
                                </div>

                                <div class="p-4 rounded-xl bg-rose-50/70 border border-rose-200">
                                    <div class="text-sm font-extrabold text-rose-800">Session &amp; Account Control</div>
                                    <p class="text-xs text-rose-700 mt-1 mb-3">Ensure you keep your password strong and update it periodically from the Change Password tab.</p>
                                    <button type="button" @click="tab = 'password'" class="px-4 py-2 rounded-lg bg-[#0866D9] text-white text-xs font-bold border-0 cursor-pointer">
                                        Change Account Password
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
