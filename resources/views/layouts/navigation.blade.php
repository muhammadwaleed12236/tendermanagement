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

<!-- Executive Top Header Bar (Clean Royal Navy-Blue Chrome) -->
<header class="erp-topbar no-print print:hidden">
    <div class="erp-topbar-inner">
        <!-- Left: Sidebar Toggle + Corporate Brand -->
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
                    <span class="erp-brand-sep">|</span>
                    <span class="erp-brand-erp">ERP</span>
                </span>
            </a>
        </div>

        <!-- Right: Live Date, Live Time, Notifications, Settings & Admin Profile -->
        <div class="erp-topbar-right">
            <!-- Live Date Pill -->
            <div class="erp-clock-pill hidden md:inline-flex" title="Current Date">
                <span class="erp-clock-ico"><i class="fa-regular fa-calendar-days"></i></span>
                <span id="erpLiveDate">{{ $pktNow->format('l, d F Y') }}</span>
            </div>

            <!-- Live Time Pill -->
            <div class="erp-clock-pill hidden sm:inline-flex" title="Pakistan Standard Time">
                <span class="erp-clock-ico"><i class="fa-regular fa-clock"></i></span>
                <span id="erpLiveTime">{{ $pktNow->format('h:i A') }}</span>
            </div>

            @auth
                <!-- Notification Bell -->
                <div class="relative" x-data="{ notifOpen: false }">
                    <button type="button"
                            @click="notifOpen = !notifOpen"
                            class="erp-top-icon-btn"
                            title="Notifications"
                            aria-label="Notifications">
                        <i class="fa-solid fa-bell"></i>
                        @if($userUnreadCount > 0)
                            <span class="erp-notif-count">{{ $userUnreadCount > 99 ? '99+' : str_pad((string) $userUnreadCount, 2, '0', STR_PAD_LEFT) }}</span>
                        @endif
                    </button>

                    <!-- Notifications Dropdown -->
                    <div x-show="notifOpen"
                         @click.outside="notifOpen = false"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="erp-top-dropdown erp-notif-dropdown"
                         style="display:none;">
                        <div class="erp-top-dd-head">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-bell text-sky-300"></i>
                                <span>Notifications</span>
                                @if($userUnreadCount > 0)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-500 text-white">{{ str_pad((string) $userUnreadCount, 2, '0', STR_PAD_LEFT) }} New</span>
                                @endif
                            </div>
                            @if($userUnreadCount > 0)
                                <form action="{{ route('notifications.mark-all-read') }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-[11px] font-bold text-sky-300 hover:text-white bg-transparent border-0 cursor-pointer">Mark All Read</button>
                                </form>
                            @endif
                        </div>

                        <div class="divide-y divide-slate-100 max-h-80 overflow-y-auto">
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
                                    <button type="submit" class="w-full text-left block px-4 py-3 hover:bg-blue-50/60 transition border-0 bg-transparent cursor-pointer {{ $unread ? 'bg-sky-50/50' : '' }}">
                                        <div class="flex items-start gap-2.5">
                                            <span style="width:8px;height:8px;border-radius:999px;background:{{ $dotCls }};margin-top:5px;flex-shrink:0;"></span>
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center justify-between gap-2">
                                                    <span class="text-xs font-bold text-slate-900 truncate">{{ $itemData['title'] ?? 'System Alert' }}</span>
                                                    <span class="text-[10px] text-slate-400 shrink-0">{{ $item->created_at->diffForHumans() }}</span>
                                                </div>
                                                <p class="text-[11px] text-slate-600 line-clamp-2 mt-0.5 mb-0">{{ $itemData['message'] ?? '' }}</p>
                                            </div>
                                        </div>
                                    </button>
                                </form>
                            @empty
                                <div class="p-6 text-center text-slate-400 text-xs font-semibold">
                                    <i class="fa-regular fa-bell-slash text-2xl mb-2 block text-slate-300"></i>
                                    No Notifications Yet
                                </div>
                            @endforelse
                        </div>

                        <div class="p-2.5 bg-slate-50 border-t border-slate-100 text-center">
                            <a href="{{ route('notifications.index') }}" class="text-xs font-bold text-[#0866D9] hover:underline no-underline">
                                View All Notifications <i class="fa-solid fa-chevron-right text-[10px] ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Settings Quick Gear Icon -->
                @if($navUser->isAdmin() || $navUser->hasPermission('users.manage'))
                    <a href="{{ route('settings.color-theme') }}" class="erp-top-icon-btn" title="Color Theme &amp; System Settings" aria-label="Settings">
                        <i class="fa-solid fa-gear"></i>
                    </a>
                @endif

                <!-- Admin / User Profile Dropdown (Matching My Profile Overview Reference) -->
                <div class="relative" x-data="{ profileOpen: false, appearanceOpen: false }">
                    <button type="button"
                            @click="profileOpen = !profileOpen"
                            class="erp-user-pill"
                            aria-label="User Menu">
                        <span class="erp-user-avatar">
                            @if($userAvatarUrl)
                                <img src="{{ $userAvatarUrl }}" alt="{{ $navUser->name }}" class="w-full h-full object-cover rounded-full">
                            @else
                                <span>{{ $userInitials ?: 'A' }}</span>
                            @endif
                        </span>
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

                        <div class="p-2 space-y-0.5">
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

                            @if($navUser->isAdmin() || $navUser->hasPermission('users.manage'))
                                <button type="button"
                                        @click="appearanceOpen = !appearanceOpen"
                                        class="erp-prof-dd-item w-full border-0 bg-transparent cursor-pointer">
                                    <i class="fa-solid fa-palette"></i>
                                    <span class="flex-1 text-left">Appearance</span>
                                    <i class="fa-solid fa-chevron-right text-[10px] transition-transform" :class="{ 'rotate-90': appearanceOpen }"></i>
                                </button>
                                <div x-show="appearanceOpen" style="display:none;" class="pl-8 pr-2 py-1 space-y-1">
                                    <a href="{{ route('settings.color-theme') }}" class="block px-2.5 py-1.5 rounded-lg text-[12px] font-semibold text-[#0B2863] hover:bg-blue-50 no-underline">Color Theme Setting</a>
                                    <a href="{{ route('settings.font-system') }}" class="block px-2.5 py-1.5 rounded-lg text-[12px] font-semibold text-[#0B2863] hover:bg-blue-50 no-underline">Font System Setting</a>
                                </div>
                            @endif

                            <a href="{{ route('company.profile') }}"
                               class="erp-prof-dd-item {{ request()->routeIs('company.profile') ? 'is-active' : '' }}">
                                <i class="fa-solid fa-building"></i>
                                <span>Company Profile</span>
                            </a>

                            @if($navUser->isAdmin() || $navUser->hasPermission('activity_logs.view'))
                                <a href="{{ route('activity-logs.index') }}"
                                   class="erp-prof-dd-item {{ request()->routeIs('activity-logs.*') ? 'is-active' : '' }}">
                                    <i class="fa-solid fa-clipboard-list"></i>
                                    <span>Activity Log</span>
                                </a>
                            @endif

                            @if($navUser->isAdmin() || $navUser->hasPermission('users.manage'))
                                <a href="{{ route('system.backup.index') }}"
                                   class="erp-prof-dd-item {{ request()->routeIs('system.backup.*') ? 'is-active' : '' }}">
                                    <i class="fa-solid fa-sliders"></i>
                                    <span>Backup &amp; Settings</span>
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
    <div class="erp-topbar-strip"></div>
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
