<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Pemilik Kost') — koStay</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        kostay: {
                            primary: '#EAA75D',
                            primaryHover: '#D99346',
                            secondary: '#4E878C',
                            secondaryLight: '#6DA4A9',
                            tertiary: '#FBE6CD',
                            neutral: '#0D191B',
                            sidebarHover: '#152A2E',
                            sidebarActive: '#1A363B',
                            sidebarBorder: '#1E363A',
                            canvas: '#F6F7F5',
                            line: '#E6ECEB',
                            muted: '#5F7275',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-kostay-canvas text-kostay-neutral font-sans antialiased min-h-screen selection:bg-kostay-primary selection:text-kostay-neutral">

    <!-- Mobile Backdrop -->
    <div id="adminSidebarBackdrop" onclick="toggleAdminSidebar(false)" class="fixed inset-0 bg-kostay-neutral/60 backdrop-blur-xs z-40 hidden lg:hidden"></div>

    <!-- Fixed Left Sidebar (Dark Teal #0D191B) -->
    <aside id="adminSidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-kostay-neutral text-white border-r border-kostay-sidebarBorder flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out">
        <!-- Brand Header -->
        <div class="px-5 py-5 flex items-center justify-between border-b border-kostay-sidebarBorder/80">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-xl bg-kostay-primary flex items-center justify-center text-kostay-neutral shadow-md shadow-kostay-primary/20 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
                <div>
                    <span class="text-[17px] font-extrabold tracking-tight text-white leading-none block">koStay</span>
                    <span class="block text-[9.5px] font-bold text-kostay-primary tracking-[0.14em] uppercase mt-1">Modern Living</span>
                </div>
            </a>

            <button type="button" onclick="toggleAdminSidebar(false)" aria-label="Tutup menu" class="lg:hidden p-1.5 rounded-lg text-[#9DB2B5] hover:text-white hover:bg-kostay-sidebarHover cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Sidebar Navigation -->
        <nav class="flex-1 px-3.5 py-5 space-y-1 overflow-y-auto">
            <p class="px-3 pb-2 text-[10.5px] font-bold tracking-[0.12em] uppercase text-[#6D8689]">Menu Utama</p>

            @php
                $isDashboard = request()->routeIs('admin.dashboard');
                $isTenants = request()->routeIs('admin.tenants.*');
                $isFinance = request()->routeIs('admin.finance.*');
                $isComplaints = request()->routeIs('admin.complaints.*');
                $isProfile = request()->routeIs('admin.profile');
            @endphp

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition-all {{ $isDashboard ? 'bg-kostay-sidebarActive text-white font-semibold border border-kostay-secondary/40 shadow-xs' : 'text-[#A6BCBF] hover:bg-kostay-sidebarHover hover:text-kostay-tertiary border border-transparent font-medium' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[18px] h-[18px] {{ $isDashboard ? 'text-kostay-primary' : 'text-[#7F9A9D]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    <span>Dashboard</span>
                </span>
                @if ($isDashboard)
                    <span class="w-1.5 h-1.5 rounded-full bg-kostay-primary"></span>
                @endif
            </a>

            <a href="{{ route('admin.tenants.index') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition-all {{ $isTenants ? 'bg-kostay-sidebarActive text-white font-semibold border border-kostay-secondary/40 shadow-xs' : 'text-[#A6BCBF] hover:bg-kostay-sidebarHover hover:text-kostay-tertiary border border-transparent font-medium' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[18px] h-[18px] {{ $isTenants ? 'text-kostay-primary' : 'text-[#7F9A9D]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Data Penghuni</span>
                </span>
                @if ($isTenants)
                    <span class="w-1.5 h-1.5 rounded-full bg-kostay-primary"></span>
                @endif
            </a>

            <a href="{{ route('admin.finance.index') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition-all {{ $isFinance ? 'bg-kostay-sidebarActive text-white font-semibold border border-kostay-secondary/40 shadow-xs' : 'text-[#A6BCBF] hover:bg-kostay-sidebarHover hover:text-kostay-tertiary border border-transparent font-medium' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[18px] h-[18px] {{ $isFinance ? 'text-kostay-primary' : 'text-[#7F9A9D]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    <span>Keuangan</span>
                </span>
                @if ($isFinance)
                    <span class="w-1.5 h-1.5 rounded-full bg-kostay-primary"></span>
                @endif
            </a>

            <a href="{{ route('admin.complaints.index') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition-all {{ $isComplaints ? 'bg-kostay-sidebarActive text-white font-semibold border border-kostay-secondary/40 shadow-xs' : 'text-[#A6BCBF] hover:bg-kostay-sidebarHover hover:text-kostay-tertiary border border-transparent font-medium' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[18px] h-[18px] {{ $isComplaints ? 'text-kostay-primary' : 'text-[#7F9A9D]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                    <span>Keluhan</span>
                </span>
                @if (($waitingComplaintsCount ?? 0) > 0)
                    <span class="min-w-[20px] h-5 px-1.5 rounded-full text-[11px] font-bold inline-flex items-center justify-center bg-kostay-primary text-kostay-neutral">
                        {{ $waitingComplaintsCount }}
                    </span>
                @endif
            </a>

            <a href="{{ route('admin.profile') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition-all {{ $isProfile ? 'bg-kostay-sidebarActive text-white font-semibold border border-kostay-secondary/40 shadow-xs' : 'text-[#A6BCBF] hover:bg-kostay-sidebarHover hover:text-kostay-tertiary border border-transparent font-medium' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[18px] h-[18px] {{ $isProfile ? 'text-kostay-primary' : 'text-[#7F9A9D]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>Profil</span>
                </span>
                @if ($isProfile)
                    <span class="w-1.5 h-1.5 rounded-full bg-kostay-primary"></span>
                @endif
            </a>
        </nav>

        <!-- Sidebar Property Card & Logout -->
        <div class="px-3.5 py-4 border-t border-kostay-sidebarBorder space-y-3">
            <div class="rounded-xl bg-[#122427] border border-kostay-sidebarBorder p-3.5">
                <p class="text-[10px] font-bold tracking-[0.12em] uppercase text-[#6D8689]">Properti</p>
                <p class="text-xs font-bold text-kostay-tertiary mt-1 truncate">{{ $propertyInfo['name'] ?? 'koStay Kaliurang Residence' }}</p>
                <p class="text-[11px] text-[#8EA5A8] mt-0.5">
                    {{ $propertyInfo['total_rooms'] ?? 20 }} kamar &middot; {{ $propertyInfo['buildings'] ?? 'Gedung A & B' }}
                </p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-[#A6BCBF] hover:bg-kostay-sidebarHover hover:text-kostay-primary transition-colors cursor-pointer">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="lg:pl-64 min-h-screen flex flex-col">
        <!-- Sticky Topbar -->
        <header class="sticky top-0 z-30 h-16 bg-white/95 backdrop-blur border-b border-kostay-line px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            <!-- Left: Mobile Hamburger + Breadcrumb -->
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleAdminSidebar(true)" aria-label="Buka menu" class="lg:hidden p-2 rounded-xl border border-kostay-line text-kostay-neutral hover:bg-kostay-canvas cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-sm truncate">
                    <a href="{{ route('admin.dashboard') }}" class="text-kostay-muted hover:text-kostay-neutral transition-colors font-medium">koStay</a>
                    <span class="text-kostay-muted/50">/</span>
                    <span class="font-semibold text-kostay-neutral truncate">{{ $breadcrumbCurrent ?? 'Dashboard' }}</span>
                </nav>
            </div>

            <!-- Right: Notification Bell & Owner Profile -->
            <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                <!-- Notification Dropdown -->
                <div class="relative" id="notificationWrapper">
                    <button type="button" onclick="toggleNotificationMenu()" aria-label="Notifikasi" class="relative p-2 rounded-xl border border-transparent hover:border-kostay-line hover:bg-kostay-canvas text-kostay-neutral transition-colors cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        @if (count($notifications ?? []) > 0)
                            <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-kostay-primary ring-2 ring-white"></span>
                        @endif
                    </button>

                    <!-- Notification Panel -->
                    <div id="notificationDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-2xl border border-kostay-line shadow-xl shadow-kostay-neutral/10 overflow-hidden z-50">
                        <div class="px-4 py-3 border-b border-kostay-line flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-kostay-neutral">Notifikasi Terbaru</span>
                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-kostay-tertiary text-[#8A5011]">{{ count($notifications ?? []) }} baru</span>
                        </div>
                        <div class="divide-y divide-kostay-line max-h-72 overflow-y-auto">
                            @forelse ($notifications ?? [] as $item)
                                <a href="{{ $item['route'] }}" class="block px-4 py-3 hover:bg-kostay-canvas transition-colors">
                                    <div class="flex items-start gap-2.5">
                                        <span class="mt-1.5 w-2 h-2 rounded-full shrink-0 {{ $item['tone'] === 'danger' ? 'bg-rose-500' : 'bg-kostay-primary' }}"></span>
                                        <div class="min-w-0">
                                            <p class="text-xs font-semibold text-kostay-neutral">{{ $item['title'] }}</p>
                                            <p class="text-[11px] text-kostay-muted mt-0.5">{{ $item['detail'] }}</p>
                                            <p class="text-[10px] text-kostay-secondary font-medium mt-1">{{ $item['time'] }}</p>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <p class="px-4 py-6 text-center text-xs text-kostay-muted">Belum ada notifikasi baru.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="hidden sm:block h-6 w-px bg-kostay-line"></div>

                <!-- Owner Profile Info -->
                <a href="{{ route('admin.profile') }}" class="flex items-center gap-2.5 rounded-xl px-1.5 py-1 hover:bg-kostay-canvas transition-colors">
                    <div class="w-9 h-9 rounded-full bg-kostay-neutral text-kostay-tertiary flex items-center justify-center text-xs font-extrabold tracking-wide ring-2 ring-kostay-tertiary shrink-0">
                        {{ $ownerInitials ?? 'SW' }}
                    </div>
                    <div class="hidden sm:block text-left">
                        <p class="text-sm font-bold text-kostay-neutral leading-tight">{{ $ownerName ?? 'Ibu Sri Wahyuni' }}</p>
                        <p class="text-[11px] font-medium text-kostay-muted leading-tight mt-0.5">{{ $ownerRole ?? 'Pemilik Kost' }}</p>
                    </div>
                </a>
            </div>
        </header>

        <!-- Main Page Content -->
        <main class="flex-1 px-4 sm:px-6 lg:px-8 py-5 sm:py-6 max-w-[1400px] w-full mx-auto">
            @yield('content')
        </main>
    </div>

    <script>
        function toggleAdminSidebar(open) {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('adminSidebarBackdrop');
            if (!sidebar || !backdrop) return;

            if (open) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }

        function toggleNotificationMenu() {
            const menu = document.getElementById('notificationDropdown');
            if (!menu) return;
            menu.classList.toggle('hidden');
        }

        document.addEventListener('click', function (event) {
            const wrapper = document.getElementById('notificationWrapper');
            const menu = document.getElementById('notificationDropdown');
            if (wrapper && menu && !wrapper.contains(event.target)) {
                menu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
