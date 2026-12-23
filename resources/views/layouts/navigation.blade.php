@php
    $navUser = Auth::user();
    $userUnreadCount = $navUser ? $navUser->unreadNotifications()->count() : 0;
    $latestNotifs = $navUser ? $navUser->notifications()->latest()->limit(6)->get() : collect();
    $pktNow = now('Asia/Karachi');
    $userRoleLabel = $navUser ? ($navUser->role === 'admin' ? 'Administrator' : ucwords(str_replace('_', ' ', (string) $navUser->role))) : 'Guest';
    $userAvatarUrl = ($navUser && $navUser->avatar_path && file_exists(public_path('storage/' . $navUser->avatar_path)))
        ? asset('storage/' . $navUser->avatar_path)
        : null;
    $userInitials = '';
    if ($navUser) {
        $parts = preg_split('/\s+/', trim((string) $navUser->name));
        foreach (array_slice($parts, 0, 2) as $p) {
            $userInitials .= strtoupper(mb_substr($p, 0, 1));
        }
    }
@endphp

<!-- Executive Top Header Bar (Matching Portal Login Glossy Header + Sidebar Toggle + System Admin Menu) -->
<header class="erp-topbar no-print print:hidden">
    <div class="erp-topbar-inner">
        <!-- Left: Sidebar Hamburger Toggle + White AME Pill Logo + Corporate Title -->
        <div class="erp-topbar-left">
            <button type="button"
                    class="erp-sidebar-toggle"
                    @click="if (window.innerWidth >= 1024) { sidebarCollapsed = !sidebarCollapsed; localStorage.setItem('erp_sidebar_collapsed', sidebarCollapsed ? '1' : '0'); } else { sidebarOpen = !sidebarOpen; }"
                    title="Toggle Sidebar"
                    aria-label="Toggle Sidebar">
                <i class="fa-solid fa-bars"></i>
            </button>

            <a href="{{ route('dashboard') }}" class="erp-brand-link">
                <span class="erp-brand-logo-wrap">
                    @if(file_exists(public_path('images/ame-logo.png')))
                        <img src="{{ asset('images/ame-logo.png') }}" alt="AME" class="erp-brand-logo-img">
                    @else
                        <span class="erp-brand-fallback">ame</span>
                    @endif
                </span>
                <span class="erp-brand-title-group">
                    <span class="erp-brand-name">{{ ($navUser && $navUser->company_name) ? $navUser->company_name : 'Al-Madina Enterprises' }}</span>
                    <span class="erp-brand-sep" aria-hidden="true"></span>
                    <span class="erp-brand-erp">ERP</span>
                </span>
            </a>
        </div>

        <!-- Right: Exact Login Header Date & Time + System Admin Profile (With Notifications & Settings Inside) -->
        <div class="erp-topbar-right">
            <div class="erp-login-dt-group">
                <!-- Live Date (Asia/Karachi) -->
                <span class="erp-login-dt-item erp-login-dt-date-hide" title="Current Date">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="filter: drop-shadow(0 1px 2px rgba(0,0,0,0.35));" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="17" rx="3"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                        <rect x="7" y="13" width="2" height="2" fill="#ffffff" stroke="none"></rect>
                        <rect x="11" y="13" width="2" height="2" fill="#ffffff" stroke="none"></rect>
                        <rect x="15" y="13" width="2" height="2" fill="#ffffff" stroke="none"></rect>
                        <rect x="7" y="16.5" width="2" height="2" fill="#ffffff" stroke="none"></rect>
                        <rect x="11" y="16.5" width="2" height="2" fill="#ffffff" stroke="none"></rect>
                    </svg>
                    <span id="erpLiveDate">{{ $pktNow->format('l, d F Y') }}</span>
                </span>

                <span class="erp-brand-sep erp-login-dt-date-hide" aria-hidden="true"></span>

                <!-- Live Digital Clock (12-Hour Asia/Karachi) -->
                <span class="erp-login-dt-item" title="Pakistan Standard Time">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="filter: drop-shadow(0 1px 2px rgba(0,0,0,0.35));" aria-hidden="true">
                        <circle cx="12" cy="12" r="9.5"></circle>
                        <polyline points="12 6.8 12 12 15.6 13.8"></polyline>
                    </svg>
                    <span id="erpLiveTime">{{ $pktNow->format('h:i A') }}</span>
                </span>
            </div>

            @auth
                <!-- Admin / User Profile Dropdown (Houses Notifications & Settings inside System Admin) -->
                <div class="relative" x-data="{ profileOpen: false, notifPanelOpen: false, settingsPanelOpen: false }">
                    <button type="button"
                            @click="profileOpen = !profileOpen"
                            class="erp-user-pill relative"
                            aria-label="User Menu">
                        <span class="erp-user-avatar relative">
                            @if($userAvatarUrl)
                                <img src="{{ $userAvatarUrl }}" alt="{{ $navUser->name }}" class="w-full h-full object-cover rounded-full">
                            @else
                                <span>{{ $userInitials ?: 'A' }}</span>
                            @endif
                        </span>
                        @if($userUnreadCount > 0)
                            <span style="position:absolute;top:-4px;right:-4px;min-width:17px;height:17px;padding:0 4px;border-radius:999px;background:#EF4444;border:1.5px solid #042A76;color:#FFFFFF;font-size:9.5px;font-weight:800;display:inline-flex;align-items:center;justify-content:center;" title="{{ $userUnreadCount }} Unread Notifications">
                                {{ $userUnreadCount > 99 ? '99+' : str_pad((string) $userUnreadCount, 2, '0', STR_PAD_LEFT) }}
                            </span>
                        @endif
                        <span class="hidden sm:flex flex-col text-left leading-tight mr-0.5">
                            <span class="text-[12.5px] font-bold text-white truncate max-w-[130px]">{{ $navUser->name }}</span>
                            <span class="text-[10.5px] font-semibold text-sky-200 truncate">{{ $userRoleLabel }}</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-sky-200 transition-transform duration-200" :class="{ 'rotate-180': profileOpen }"></i>
                    </button>

                    <!-- Profile Menu Popover -->
                    <div x-show="profileOpen"
                         @click.outside="profileOpen = false"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="erp-top-dropdown erp-profile-dropdown"
                         style="display:none;">
                        <div class="erp-prof-dd-header">
                            <div class="erp-prof-dd-avatar">
                                @if($userAvatarUrl)
                                    <img src="{{ $userAvatarUrl }}" alt="{{ $navUser->name }}" class="w-full h-full object-cover rounded-full">
                                @else
                                    <span>{{ $userInitials ?: 'A' }}</span>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-[13.5px] font-extrabold text-[#0B2863] truncate">{{ $navUser->name }}</div>
                                <div class="text-[11.5px] font-semibold text-slate-500 truncate">{{ $userRoleLabel }}</div>
                            </div>
                        </div>

                        <div class="p-2 space-y-0.5 max-h-[75vh] overflow-y-auto">
                            <a href="{{ route('profile.edit', ['tab' => 'overview']) }}"
                               class="erp-prof-dd-item {{ request()->routeIs('profile.*') && request('tab', 'overview') === 'overview' ? 'is-active' : '' }}">
                                <i class="fa-solid fa-user"></i>
                                <span>My Profile</span>
                            </a>

                            <a href="{{ route('profile.edit', ['tab' => 'password']) }}"
                               class="erp-prof-dd-item {{ request()->routeIs('profile.*') && request('tab') === 'password' ? 'is-active' : '' }}">
                                <i class="fa-solid fa-lock"></i>
                                <span>Change Password</span>
                            </a>

                            <!-- Notifications Inside System Admin -->
                            <button type="button"
                                    @click="notifPanelOpen = !notifPanelOpen"
                                    class="erp-prof-dd-item w-full border-0 bg-transparent cursor-pointer">
                                <i class="fa-solid fa-bell"></i>
                                <span class="flex-1 text-left">Notifications</span>
                                @if($userUnreadCount > 0)
                                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-500 text-white">{{ str_pad((string) $userUnreadCount, 2, '0', STR_PAD_LEFT) }}</span>
                                @endif
                                <i class="fa-solid fa-chevron-right text-[10px] transition-transform" :class="{ 'rotate-90': notifPanelOpen }"></i>
                            </button>
                            <div x-show="notifPanelOpen" style="display:none;" class="mx-1.5 my-1 rounded-xl border border-[#C9E1FF] bg-[#F8FBFF] overflow-hidden">
                                <div class="px-3 py-1.5 bg-[#EAF3FE] border-b border-[#D4E4F8] flex items-center justify-between text-[11px] font-bold text-[#0B2863]">
                                    <span>Recent Alerts</span>
                                    @if($userUnreadCount > 0)
                                        <form action="{{ route('notifications.mark-all-read') }}" method="POST" class="inline m-0">
                                            @csrf
                                            <button type="submit" class="text-[10.5px] font-bold text-[#0866D9] hover:underline bg-transparent border-0 cursor-pointer">Mark All Read</button>
                                        </form>
                                    @endif
                                </div>
                                <div class="divide-y divide-slate-100 max-h-48 overflow-y-auto">
                                    @forelse($latestNotifs as $item)
                                        @php
                                            $itemData = $item->data;
                                            $unread = is_null($item->read_at);
                                            $lvl = $itemData['level'] ?? 'info';
                                            $dotCls = match($lvl) {
                                                'danger' => '#DC2626',
                                                'warning' => '#F59E0B',
                                                'success' => '#16A34A',
                                                default => '#0866D9',
                                            };
                                        @endphp
                                        <form action="{{ route('notifications.read', $item->id) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="w-full text-left block px-3 py-2 hover:bg-blue-50/70 transition border-0 bg-transparent cursor-pointer {{ $unread ? 'bg-sky-50/60' : '' }}">
                                                <div class="flex items-start gap-2">
                                                    <span style="width:7px;height:7px;border-radius:999px;background:{{ $dotCls }};margin-top:4px;flex-shrink:0;"></span>
                                                    <div class="flex-1 min-w-0">
                                                        <div class="text-[11px] font-bold text-slate-900 truncate">{{ $itemData['title'] ?? 'System Alert' }}</div>
                                                        <div class="text-[10px] text-slate-500 truncate">{{ $itemData['message'] ?? '' }}</div>
                                                    </div>
                                                </div>
                                            </button>
                                        </form>
                                    @empty
                                        <div class="px-3 py-3 text-center text-slate-400 text-[11px] font-semibold">No Notifications Yet</div>
                                    @endforelse
                                </div>
                                <div class="px-3 py-1.5 bg-white border-t border-slate-100 text-center">
                                    <a href="{{ route('notifications.index') }}" class="text-[11px] font-bold text-[#0866D9] hover:underline no-underline">
                                        View All Notifications <i class="fa-solid fa-chevron-right text-[9px] ml-0.5"></i>
                                    </a>
                                </div>
                            </div>

                            <!-- Settings Inside System Admin -->
                            @if($navUser->isAdmin() || $navUser->hasAnyPermission(['settings.color_theme', 'settings.font_system', 'settings.backup']))
                                <button type="button"
                                        @click="settingsPanelOpen = !settingsPanelOpen"
                                        class="erp-prof-dd-item w-full border-0 bg-transparent cursor-pointer {{ request()->routeIs('settings.*', 'system.backup.*') ? 'is-active' : '' }}">
                                    <i class="fa-solid fa-gear"></i>
                                    <span class="flex-1 text-left">System Settings</span>
                                    <i class="fa-solid fa-chevron-right text-[10px] transition-transform" :class="{ 'rotate-90': settingsPanelOpen }"></i>
                                </button>
                                <div x-show="settingsPanelOpen" style="display:none;" class="pl-8 pr-2 py-1 space-y-1">
                                    @if($navUser->hasPermission('settings.color_theme') || $navUser->isAdmin())
                                        <a href="{{ route('settings.color-theme') }}" class="flex items-center justify-between px-2.5 py-1.5 rounded-lg text-[12px] font-semibold text-[#0B2863] hover:bg-blue-50 no-underline">
                                            <span>Color Theme Setting</span>
                                            @if(!$navUser->hasPermission('settings.color_theme'))
                                                <i class="fa-solid fa-lock text-[10px] text-rose-500"></i>
                                            @endif
                                        </a>
                                    @endif
                                    @if($navUser->hasPermission('settings.font_system') || $navUser->isAdmin())
                                        <a href="{{ route('settings.font-system') }}" class="flex items-center justify-between px-2.5 py-1.5 rounded-lg text-[12px] font-semibold text-[#0B2863] hover:bg-blue-50 no-underline">
                                            <span>Font System Setting</span>
                                            @if(!$navUser->hasPermission('settings.font_system'))
                                                <i class="fa-solid fa-lock text-[10px] text-rose-500"></i>
                                            @endif
                                        </a>
                                    @endif
                                    @if($navUser->hasPermission('settings.backup'))
                                        <a href="{{ route('system.backup.index') }}" class="block px-2.5 py-1.5 rounded-lg text-[12px] font-semibold text-[#0B2863] hover:bg-blue-50 no-underline">Backup &amp; Restore</a>
                                    @endif
                                </div>
                            @endif

                            @if($navUser->hasPermission('company.profile'))
                                <a href="{{ route('company.profile') }}"
                                   class="erp-prof-dd-item {{ request()->routeIs('company.profile') ? 'is-active' : '' }}">
                                    <i class="fa-solid fa-building"></i>
                                    <span>Company Profile</span>
                                </a>
                            @endif

                            @if($navUser->isAdmin() || $navUser->hasPermission('activity_logs.view'))
                                <a href="{{ route('activity-logs.index') }}"
                                   class="erp-prof-dd-item {{ request()->routeIs('activity-logs.*') ? 'is-active' : '' }}">
                                    <i class="fa-solid fa-clipboard-list"></i>
                                    <span>Activity Log</span>
                                </a>
                            @endif

                            <a href="https://wa.me/923259385085" target="_blank" rel="noopener noreferrer" class="erp-prof-dd-item">
                                <i class="fa-solid fa-circle-question"></i>
                                <span>Help &amp; Support</span>
                            </a>

                            <div class="my-1 border-t border-slate-100"></div>

                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button type="submit" class="erp-prof-dd-item is-logout w-full border-0 bg-transparent cursor-pointer">
                                    <i class="fa-solid fa-right-from-bracket"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-lg bg-white text-[#0866D9] text-xs font-extrabold no-underline">Sign In</a>
            @endauth
        </div>
    </div>
</header>

<!-- Live Topbar Clock Ticker -->
<script>
    (function () {
        function updateErpTopClock() {
            const now = new Date();
            const dateEl = document.getElementById('erpLiveDate');
            const timeEl = document.getElementById('erpLiveTime');
            if (dateEl) {
                try {
                    const fmtDate = new Intl.DateTimeFormat('en-GB', {
                        timeZone: 'Asia/Karachi',
                        weekday: 'long',
                        day: '2-digit',
                        month: 'long',
                        year: 'numeric'
                    }).formatToParts(now);
                    const map = {};
                    fmtDate.forEach(p => map[p.type] = p.value);
                    dateEl.textContent = `${map.weekday}, ${map.day} ${map.month} ${map.year}`;
                } catch (e) {}
            }
            if (timeEl) {
                try {
                    timeEl.textContent = new Intl.DateTimeFormat('en-US', {
                        timeZone: 'Asia/Karachi',
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: true
                    }).format(now);
                } catch (e) {}
            }
        }
        updateErpTopClock();
        setInterval(updateErpTopClock, 15000);
    })();
</script>
