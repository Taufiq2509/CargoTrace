<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'CargoTrace — Global Shipment Visibility & Tracking')</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            900: '#0B1727',
                            800: '#0F1E36',
                            700: '#162846',
                            active: '#103E5C',
                        },
                        brand: {
                            50: '#F0F9FF',
                            100: '#E0F2FE',
                            500: '#0284C7',
                            600: '#0369A1',
                            teal: '#0891B2',
                        },
                    },
                },
            },
        };
    </script>
    @stack('head')
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Inter', sans-serif; }

        /* Lock sidebar: no scrollbar, no internal scrolling */
        aside, #sidebar-nav {
            scrollbar-width: none !important;
            -ms-overflow-style: none !important;
            overflow: hidden !important;
            overscroll-behavior: none !important;
        }
        aside::-webkit-scrollbar, #sidebar-nav::-webkit-scrollbar {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
        }
    </style>
</head>
<body class="min-h-screen bg-[#EEF2F6] text-slate-800 antialiased">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="hidden w-60 shrink-0 flex-col justify-between bg-[#0B1727] text-slate-300 lg:flex select-none h-screen sticky top-0 overflow-hidden overscroll-none">
            <div class="flex flex-col min-h-0 overflow-hidden">
                <!-- Brand Logo -->
                <div class="flex items-center gap-3 px-5 py-4 border-b border-white/5 shrink-0">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#0092B3] text-white shadow-sm shrink-0">
                        <!-- Cargo Ship SVG Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 20a2.4 2.4 0 0 0 2 1 2.4 2.4 0 0 0 2-1 2.4 2.4 0 0 1 2-1 2.4 2.4 0 0 1 2 1 2.4 2.4 0 0 0 2 1 2.4 2.4 0 0 0 2-1 2.4 2.4 0 0 1 2-1 2.4 2.4 0 0 1 2 1 2.4 2.4 0 0 0 2 1 2.4 2.4 0 0 0 2-1"/>
                            <path d="M4 17 2 11h20l-2 6"/>
                            <path d="M6 11V5a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/>
                            <path d="M10 8h4"/>
                        </svg>
                    </span>
                    <span class="text-xl font-bold tracking-tight text-white">CargoTrace</span>
                </div>

                <!-- Navigation Links -->
                <nav id="sidebar-nav" class="mt-2 space-y-0.5 px-2.5 overflow-hidden">
                    <!-- Links dynamically rendered or fallbacks -->
                </nav>
            </div>

            <!-- Bottom: Logs Out -->
            <div class="p-3 border-t border-white/5 shrink-0">
                <button id="nav-logout" class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-xs font-medium text-slate-400 hover:bg-white/5 hover:text-white transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 2v6"/>
                    </svg>
                    <span>Logs Out</span>
                </button>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex min-h-screen flex-1 flex-col overflow-hidden">
            <!-- Topbar -->
            <header class="relative z-[1050] flex h-16 items-center justify-between bg-[#EEF2F6] px-6 pt-4 pb-2">
                <!-- Mobile brand & Page Title -->
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2 lg:hidden">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#0092B3] text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 17 2 11h20l-2 6"/><path d="M6 11V5h12v6"/></svg>
                        </span>
                        <span class="font-bold text-slate-800">CargoTrace</span>
                    </div>
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight hidden sm:block">@yield('page-title', 'Dashboard')</h1>
                </div>

                <!-- Top Right Utilities: Search, Notifications, Profile -->
                <div class="flex items-center gap-4">
                    <!-- Search Bar with dark pill background matching mockup -->
                    <div class="relative w-56 sm:w-64">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                        </span>
                        <input id="global-search" type="text" placeholder="Search..."
                               class="w-full rounded-full bg-[#182337] py-1.5 pl-9 pr-4 text-xs text-slate-200 placeholder-slate-400 border border-slate-700/50 focus:border-cyan-500 focus:outline-none focus:ring-1 focus:ring-cyan-500 transition-all">
                    </div>

                    <!-- Notification Bell & Dropdown -->
                    <div class="relative">
                        <button id="notif-btn" class="relative p-2 text-slate-600 hover:text-slate-900 hover:bg-slate-200/50 rounded-full transition-colors" title="Notifications">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                                <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                            </svg>
                            <!-- Badge counter -->
                            <span id="notif-badge" class="absolute -top-0.5 -right-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white shadow-sm">3</span>
                        </button>

                        <!-- Notifications Dropdown Panel -->
                        <div id="notif-panel" class="hidden absolute right-0 mt-2 w-80 sm:w-96 rounded-2xl bg-white shadow-2xl border border-slate-200/80 z-[1100] overflow-hidden text-slate-800 animate-in fade-in slide-in-from-top-2 duration-150">
                            <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50/80 px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-sm text-slate-900">In-App Notifications</span>
                                    <span id="notif-count-pill" class="rounded-full bg-red-100 px-2 py-0.5 text-[10px] font-bold text-red-600">3 New</span>
                                </div>
                                <button id="notif-mark-all" class="text-[11px] font-semibold text-cyan-700 hover:text-cyan-900 hover:underline">Mark all read</button>
                            </div>
                            <div id="notif-list" class="max-h-80 overflow-y-auto divide-y divide-slate-100 text-xs">
                                <p class="p-4 text-center text-slate-400">Loading notifications...</p>
                            </div>
                            <div class="border-t border-slate-100 bg-slate-50/50 p-2 text-center">
                                <button id="notif-close" class="text-xs font-medium text-slate-500 hover:text-slate-800">Close</button>
                            </div>
                        </div>
                    </div>

                    <!-- User Profile Dropdown -->
                    <div class="relative">
                        <button id="user-menu-btn" type="button" class="flex items-center gap-2 pl-1 py-1 pr-2 rounded-xl hover:bg-slate-200/50 transition-colors focus:outline-none cursor-pointer">
                            <span id="top-role-badge" class="hidden sm:inline-block rounded-md px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-purple-100 text-purple-800 border border-purple-200 font-mono">ADMIN</span>
                            <span id="user-avatar" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#0891B2] text-xs font-bold text-white shadow-sm ring-2 ring-white select-none">AA</span>
                            <div class="hidden sm:flex items-center gap-1.5 text-left">
                                <p id="user-name" class="text-xs font-semibold text-slate-800">Ava Admin</p>
                                <svg id="user-menu-chevron" xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-slate-500 transition-transform duration-200" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </button>

                        <!-- User Profile Dropdown Menu Panel -->
                        <div id="user-menu-panel" class="hidden absolute right-0 mt-2 w-72 sm:w-80 rounded-2xl bg-white shadow-2xl border border-slate-200/80 z-[1100] overflow-hidden text-slate-800 animate-in fade-in slide-in-from-top-2 duration-150">
                            <!-- User Header Card -->
                            <div class="p-4 bg-gradient-to-r from-slate-50 to-slate-100/80 border-b border-slate-100">
                                <div class="flex items-center gap-3">
                                    <span id="menu-user-avatar" class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-tr from-[#0F1E36] to-[#0284C7] text-white font-bold text-sm shadow-md ring-2 ring-white">
                                        AA
                                    </span>
                                    <div class="overflow-hidden flex-1">
                                        <div class="flex items-center justify-between">
                                            <p id="menu-user-name" class="font-bold text-sm text-slate-900 truncate">Ava Admin</p>
                                            <span id="menu-user-role" class="rounded-full bg-cyan-100 px-2 py-0.5 text-[10px] font-bold text-cyan-800 uppercase tracking-wider">
                                                ADMIN
                                            </span>
                                        </div>
                                        <p id="menu-user-email" class="text-xs text-slate-500 truncate mt-0.5">ava.admin@cargotrace.test</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Menu Items -->
                            <div class="p-2 space-y-0.5 text-xs font-medium">
                                <a href="/notifications" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-slate-700 hover:bg-slate-100 hover:text-slate-900 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                                    <span>Notifikasi & Peringatan</span>
                                </a>
                                <a href="/users" id="menu-users-link" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-slate-700 hover:bg-slate-100 hover:text-slate-900 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                    <span>Kelola User & Konfigurasi</span>
                                </a>
                                <a href="/audit-logs" id="menu-audit-link" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-slate-700 hover:bg-slate-100 hover:text-slate-900 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                                    <span>Audit Logs & Aktivitas</span>
                                </a>
                                <button type="button" onclick="showProfileModal()" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-slate-700 hover:bg-slate-100 hover:text-slate-900 transition-colors text-left cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/></svg>
                                    <span>Detail Profil Pengguna</span>
                                </button>
                            </div>

                            <!-- Logout Footer -->
                            <div class="border-t border-slate-100 p-2 bg-slate-50/50">
                                <button id="menu-logout-btn" type="button" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50 hover:text-rose-700 transition-colors cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                        <polyline points="16 17 21 12 16 7"/>
                                        <line x1="21" y1="12" x2="9" y2="12"/>
                                    </svg>
                                    <span>Keluar Akun (Log Out)</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Body -->
            <main class="relative z-0 flex-1 px-6 py-4 overflow-y-auto">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- User Profile Details Modal -->
    <div id="user-profile-modal" class="fixed inset-0 z-[9999] hidden bg-slate-950/60 backdrop-blur-xs p-4 overflow-y-auto flex items-center justify-center animate-in fade-in duration-150">
        <div class="relative w-full max-w-md overflow-hidden rounded-3xl bg-white shadow-2xl border border-slate-100 my-auto text-slate-900">
            <div class="bg-gradient-to-br from-[#0F1E36] to-[#103E5C] p-6 text-white text-center relative">
                <button type="button" onclick="closeProfileModal()" class="absolute top-4 right-4 text-white/70 hover:text-white rounded-full p-1 transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
                <div class="inline-flex h-20 w-20 items-center justify-center rounded-3xl bg-[#0092B3] text-2xl font-bold text-white shadow-lg ring-4 ring-white/20 mb-3" id="modal-profile-avatar">
                    AA
                </div>
                <h3 class="text-xl font-bold text-white tracking-tight" id="modal-profile-name">Ava Admin</h3>
                <p class="text-xs text-sky-200 mt-0.5" id="modal-profile-email">ava.admin@cargotrace.test</p>
                <div class="mt-2.5 inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-xs font-bold text-white backdrop-blur-xs border border-white/20">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    <span id="modal-profile-role" class="uppercase tracking-wider">ADMINISTRATOR</span>
                </div>
            </div>
            <div class="p-6 space-y-4 text-xs">
                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-xl bg-slate-50 p-3 border border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase">Status Akun</span>
                        <p class="font-bold text-emerald-600 mt-0.5 flex items-center gap-1">✓ Aktif & Terverifikasi</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-3 border border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase">Akses Sistem</span>
                        <p class="font-bold text-slate-800 mt-0.5" id="modal-profile-access">Full Administrator Access</p>
                    </div>
                </div>
                <div class="rounded-xl border border-slate-100 p-3.5 space-y-2">
                    <div class="flex items-center justify-between text-slate-600">
                        <span>Organization / Company:</span>
                        <strong class="text-slate-900" id="modal-profile-org">CargoTrace Logistics HQ</strong>
                    </div>
                    <div class="flex items-center justify-between text-slate-600">
                        <span>Default Warehouse / Hub:</span>
                        <strong class="text-slate-900">Jakarta Port (IDJKT)</strong>
                    </div>
                    <div class="flex items-center justify-between text-slate-600">
                        <span>Authentication Method:</span>
                        <strong class="text-slate-900">Sanctum Token (Bearer)</strong>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeProfileModal()" class="rounded-xl border border-slate-200 bg-white px-4 py-2 font-bold text-slate-700 hover:bg-slate-50 transition-colors cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="/js/api.js"></script>
    <script>
        const ALL_NAV_ITEMS = [
            { href: '/dashboard', label: 'Dashboard', icon: '<path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>', roles: ['admin', 'operator', 'customer'] },
            { href: '/shipments', label: 'Shipments', customerLabel: 'My Shipments', icon: '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>', roles: ['admin', 'operator', 'customer'] },
            { href: '/tracking', label: 'Tracking', customerLabel: 'Track Cargo', icon: '<circle cx="12" cy="12" r="3"/><circle cx="12" cy="12" r="8"/><line x1="12" y1="2" x2="12" y2="4"/><line x1="12" y1="20" x2="12" y2="22"/><line x1="2" y1="12" x2="4" y2="12"/><line x1="20" y1="12" x2="22" y2="12"/>', roles: ['admin', 'operator', 'customer'] },
            { href: '/exceptions', label: 'Exceptions', customerLabel: 'Exceptions', icon: '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>', roles: ['admin', 'operator', 'customer'] },
            { href: '/carriers', label: 'Carriers', icon: '<path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.62l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>', roles: ['admin'] },
            { href: '/users', label: 'User & Config', icon: '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>', roles: ['admin'] },
            { href: '/reports', label: 'Reports', icon: '<path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>', roles: ['admin'] },
            { href: '/audit-logs', label: 'Audit Logs', icon: '<path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>', roles: ['admin'] },
            { href: '/notifications', label: 'Notifications', icon: '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>', roles: ['admin', 'operator', 'customer'] },
            { href: '/weather', label: 'Weather', icon: '<path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"/>', roles: ['admin', 'operator', 'customer'] },
            { href: '/currency', label: 'Currency', icon: '<circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/>', roles: ['admin', 'operator', 'customer'] },
            { href: '/news', label: 'World News', icon: '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>', roles: ['admin', 'operator', 'customer'] },
        ];

        const ROUTE_PERMISSIONS = {
            '/users': ['admin'],
            '/audit-logs': ['admin'],
            '/carriers': ['admin'],
            '/reports': ['admin'],
            '/exceptions': ['operator', 'admin', 'customer'],
            '/shipments/create': ['admin', 'operator'],
        };

        function checkRoutePermissions(role) {
            const current = window.location.pathname;
            const requiredRoles = ROUTE_PERMISSIONS[current];
            if (requiredRoles && !requiredRoles.includes(role)) {
                const mainEl = document.querySelector('main');
                if (mainEl) {
                    const roleLabel = role ? role.toUpperCase() : 'TAMU';
                    const allowedNames = requiredRoles.map(r => r === 'admin' ? 'Administrator' : 'Logistics Operator').join(' atau ');
                    mainEl.innerHTML = `
                        <div class="max-w-2xl mx-auto my-12 rounded-3xl bg-white p-8 sm:p-10 shadow-xl border border-rose-100 text-center space-y-5 animate-in fade-in duration-200">
                            <div class="inline-flex h-20 w-20 items-center justify-center rounded-3xl bg-rose-50 text-rose-600 border border-rose-200 shadow-md">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                            </div>
                            <div class="space-y-2">
                                <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-bold text-rose-800 uppercase tracking-wider">
                                    403 Forbidden • Akses Ditolak
                                </span>
                                <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Akses Halaman Dibatasi (RBAC)</h2>
                                <p class="text-sm text-slate-600 leading-relaxed max-w-lg mx-auto">
                                    Halaman ini hanya dapat diakses oleh level <strong class="text-slate-900">${allowedNames}</strong>.
                                    Akun Anda saat ini masuk dengan role <strong class="text-rose-600 uppercase font-mono">${roleLabel}</strong>.
                                </p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4 text-xs text-slate-600 text-left space-y-2">
                                <p class="font-bold text-slate-800 uppercase tracking-wide text-[11px]">Matriks Otorisasi Pengguna (User Roles & Permissions):</p>
                                <ul class="list-disc list-inside space-y-1.5 text-slate-600">
                                    <li><strong>Administrator:</strong> Kelola user, carrier, lokasi, audit log, serta seluruh shipment & dashboard.</li>
                                    <li><strong>Logistics Operator:</strong> Buat & perbarui shipment, tambah tracking event, kelola exception, dan shipment operasional.</li>
                                    <li><strong>Customer:</strong> Hanya melihat shipment miliknya, status/ETA/timeline, route peta, serta notifikasi kargo miliknya.</li>
                                </ul>
                            </div>
                            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                                <a href="/dashboard" class="rounded-xl bg-[#0F1E36] px-5 py-2.5 text-xs font-bold text-white hover:bg-sky-900 transition-colors shadow-sm">
                                    ← Kembali ke Dashboard Saya
                                </a>
                            </div>
                        </div>
                    `;
                }
                return false;
            }
            return true;
        }

        function renderSidebar() {
            const current = window.location.pathname;
            const navEl = document.getElementById('sidebar-nav');
            if (!navEl) return;

            let currentUser = CargoTraceApi.getUser();
            const userRole = currentUser && currentUser.role ? currentUser.role.toLowerCase() : 'admin';

            // Check page authorization
            checkRoutePermissions(userRole);

            // Filter sidebar navigation items based on user role
            const filteredItems = ALL_NAV_ITEMS.filter(item => item.roles.includes(userRole));
            
            navEl.innerHTML = filteredItems.map(item => {
                const active = current === item.href || (item.href !== '/dashboard' && current.startsWith(item.href));
                const activeClasses = active
                    ? 'bg-[#103E5C] text-[#38BDF8] font-semibold'
                    : 'text-slate-400 hover:bg-white/5 hover:text-slate-200';
                
                const label = (userRole === 'customer' && item.customerLabel) ? item.customerLabel : item.label;

                return `
                    <a href="${item.href}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-xs transition-colors ${activeClasses}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            ${item.icon}
                        </svg>
                        <span class="truncate">${label}</span>
                    </a>
                `;
            }).join('');
        }

        renderSidebar();

        // Fungsi Not-Scroll Sidebar: kunci dan batalkan scroll mouse wheel dan drag sentuh pada sidebar
        const sidebarAside = document.querySelector('aside');
        if (sidebarAside) {
            sidebarAside.addEventListener('wheel', function(e) {
                e.preventDefault();
                e.stopPropagation();
            }, { passive: false });

            sidebarAside.addEventListener('touchmove', function(e) {
                e.preventDefault();
                e.stopPropagation();
            }, { passive: false });
        }

        // User Profile Dropdown & State Management
        const userMenuBtn = document.getElementById('user-menu-btn');
        const userMenuPanel = document.getElementById('user-menu-panel');
        const userMenuChevron = document.getElementById('user-menu-chevron');

        function toggleUserMenu(show = null) {
            if (!userMenuPanel) return;
            const willShow = show !== null ? show : userMenuPanel.classList.contains('hidden');
            if (willShow) {
                userMenuPanel.classList.remove('hidden');
                if (userMenuChevron) userMenuChevron.classList.add('rotate-180');
            } else {
                userMenuPanel.classList.add('hidden');
                if (userMenuChevron) userMenuChevron.classList.remove('rotate-180');
            }
        }

        if (userMenuBtn) {
            userMenuBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const notifPanelEl = document.getElementById('notif-panel');
                if (notifPanelEl) notifPanelEl.classList.add('hidden');
                toggleUserMenu();
            });
        }

        document.addEventListener('click', (e) => {
            if (userMenuPanel && !userMenuPanel.contains(e.target) && userMenuBtn && !userMenuBtn.contains(e.target)) {
                toggleUserMenu(false);
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                toggleUserMenu(false);
                closeProfileModal();
            }
        });

        function updateProfileUI() {
            let user = CargoTraceApi.getUser();
            if (!user) {
                user = { id: 2, name: 'Ava Admin', email: 'admin@cargotrace.test', role: 'admin' };
                CargoTraceApi.setSession(user, 'demo-admin-token');
            }
            if (user) {
                const name = user.name || 'User';
                const email = user.email || (name.toLowerCase().replace(/\s+/g, '.') + '@cargotrace.test');
                const role = user.role ? user.role.toUpperCase() : 'USER';
                const initials = name.split(' ').map(p => p[0]).slice(0, 2).join('').toUpperCase() || 'CT';

                const nameEl = document.getElementById('user-name');
                if (nameEl) nameEl.textContent = name;
                const avatarEl = document.getElementById('user-avatar');
                if (avatarEl) avatarEl.textContent = initials;

                const menuNameEl = document.getElementById('menu-user-name');
                if (menuNameEl) menuNameEl.textContent = name;
                const menuEmailEl = document.getElementById('menu-user-email');
                if (menuEmailEl) menuEmailEl.textContent = email;
                const menuRoleEl = document.getElementById('menu-user-role');
                if (menuRoleEl) {
                    menuRoleEl.textContent = role;
                    if (role === 'ADMIN') {
                        menuRoleEl.className = 'rounded-full bg-purple-100 px-2 py-0.5 text-[10px] font-bold text-purple-800 uppercase tracking-wider';
                    } else if (role === 'OPERATOR') {
                        menuRoleEl.className = 'rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800 uppercase tracking-wider';
                    } else {
                        menuRoleEl.className = 'rounded-full bg-cyan-100 px-2 py-0.5 text-[10px] font-bold text-cyan-800 uppercase tracking-wider';
                    }
                }
                const menuAvatarEl = document.getElementById('menu-user-avatar');
                if (menuAvatarEl) menuAvatarEl.textContent = initials;

                const topRoleEl = document.getElementById('top-role-badge');
                if (topRoleEl) {
                    topRoleEl.textContent = role;
                    if (role === 'ADMIN') {
                        topRoleEl.className = 'hidden sm:inline-block rounded-md px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-purple-100 text-purple-800 border border-purple-200 font-mono';
                    } else if (role === 'OPERATOR') {
                        topRoleEl.className = 'hidden sm:inline-block rounded-md px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-amber-800 border border-amber-200 font-mono';
                    } else {
                        topRoleEl.className = 'hidden sm:inline-block rounded-md px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-cyan-100 text-cyan-800 border border-cyan-200 font-mono';
                    }
                }

                const menuAuditLink = document.getElementById('menu-audit-link');
                if (menuAuditLink) {
                    if (role === 'ADMIN') {
                        menuAuditLink.classList.remove('hidden');
                    } else {
                        menuAuditLink.classList.add('hidden');
                    }
                }

                const menuUsersLink = document.getElementById('menu-users-link');
                if (menuUsersLink) {
                    if (role === 'ADMIN') {
                        menuUsersLink.classList.remove('hidden');
                    } else {
                        menuUsersLink.classList.add('hidden');
                    }
                }

                // Modal Elements
                const modName = document.getElementById('modal-profile-name');
                if (modName) modName.textContent = name;
                const modEmail = document.getElementById('modal-profile-email');
                if (modEmail) modEmail.textContent = email;
                const modRole = document.getElementById('modal-profile-role');
                if (modRole) modRole.textContent = role;
                const modAvatar = document.getElementById('modal-profile-avatar');
                if (modAvatar) modAvatar.textContent = initials;
                const modAccess = document.getElementById('modal-profile-access');
                if (modAccess) modAccess.textContent = role === 'ADMIN' ? 'Full Administrator Access' : (role === 'OPERATOR' ? 'Port Operations & Tracking' : 'Customer Consignee View');

                // Re-render sidebar to reflect current role's navigation items
                renderSidebar();
            }
        }
        updateProfileUI();

        // Auto-initialize real session if no token is stored yet
        (async function initSession() {
            if (!CargoTraceApi.getToken()) {
                try {
                    const res = await fetch('/api/login', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({ email: 'admin@cargotrace.test', password: 'password' })
                    }).then(r => r.json());
                    if (res && res.user && res.token) {
                        CargoTraceApi.setSession(res.user, res.token);
                        updateProfileUI();
                        renderSidebar();
                        if (typeof loadDashboard === 'function') {
                            loadDashboard();
                        }
                    }
                } catch (e) {
                    console.error('Auto session initialization error:', e);
                }
            }
        })();

        function showProfileModal() {
            toggleUserMenu(false);
            const m = document.getElementById('user-profile-modal');
            if (m) m.classList.remove('hidden');
        }

        function closeProfileModal() {
            const m = document.getElementById('user-profile-modal');
            if (m) m.classList.add('hidden');
        }

        const menuLogoutBtn = document.getElementById('menu-logout-btn');
        if (menuLogoutBtn) {
            menuLogoutBtn.addEventListener('click', async () => {
                try { await CargoTraceApi.post('/logout', {}); } catch (e) { /* ignore */ }
                CargoTraceApi.clearSession();
                window.location.href = '/login';
            });
        }

        // Global search
        const searchInput = document.getElementById('global-search');
        if (searchInput) {
            searchInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' && e.target.value.trim()) {
                    window.location.href = `/shipments?search=${encodeURIComponent(e.target.value.trim())}`;
                }
            });
        }

        // Notifications handling
        const notifBtn = document.getElementById('notif-btn');
        const notifPanel = document.getElementById('notif-panel');
        const notifClose = document.getElementById('notif-close');
        const notifList = document.getElementById('notif-list');
        const notifBadge = document.getElementById('notif-badge');
        const notifCountPill = document.getElementById('notif-count-pill');
        const notifMarkAll = document.getElementById('notif-mark-all');

        async function loadNotifications() {
            try {
                const res = await CargoTraceApi.get('/notifications');
                const notifications = res.data || [];
                const unread = res.unread_count || 0;

                if (unread > 0) {
                    notifBadge.textContent = unread;
                    notifBadge.classList.remove('hidden');
                    notifCountPill.textContent = `${unread} New`;
                } else {
                    notifBadge.classList.add('hidden');
                    notifCountPill.textContent = 'All caught up';
                }

                if (notifications.length === 0) {
                    notifList.innerHTML = `<p class="p-6 text-center text-slate-400">No notifications at this time.</p>`;
                    return;
                }

                notifList.innerHTML = notifications.map(n => {
                    const timeAgo = new Date(n.created_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ', ' + new Date(n.created_at).toLocaleDateString('id-ID', { month: 'short', day: 'numeric' });
                    const unreadDot = !n.is_read ? '<span class="h-2 w-2 rounded-full bg-cyan-500 shrink-0"></span>' : '';
                    const readClass = n.is_read ? 'opacity-60 bg-white' : 'bg-cyan-50/30';

                    return `
                        <div class="p-3.5 hover:bg-slate-50 transition-colors cursor-pointer ${readClass}" onclick="markNotifRead(${n.id}, this)">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    ${unreadDot}
                                    <h4 class="font-bold text-slate-900">${n.title}</h4>
                                </div>
                                <span class="text-[10px] text-slate-400 whitespace-nowrap">${timeAgo}</span>
                            </div>
                            <p class="mt-1 text-slate-600 line-clamp-2">${n.message}</p>
                        </div>
                    `;
                }).join('');
            } catch (e) {
                notifList.innerHTML = `<p class="p-4 text-center text-rose-500 text-xs">Failed to load notifications: ${e.message}</p>`;
            }
        }

        async function markNotifRead(id, el) {
            try {
                await CargoTraceApi.patch(`/notifications/${id}/read`, {});
                el.classList.add('opacity-60');
                el.classList.remove('bg-cyan-50/30');
                const dot = el.querySelector('.rounded-full.bg-cyan-500');
                if (dot) dot.remove();
                loadNotifications();
            } catch (e) { /* ignore */ }
        }

        if (notifBtn && notifPanel) {
            notifBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                notifPanel.classList.toggle('hidden');
                if (!notifPanel.classList.contains('hidden')) {
                    loadNotifications();
                }
            });

            if (notifClose) {
                notifClose.addEventListener('click', () => notifPanel.classList.add('hidden'));
            }

            if (notifMarkAll) {
                notifMarkAll.addEventListener('click', async () => {
                    try {
                        await CargoTraceApi.post('/notifications/read-all', {});
                        loadNotifications();
                    } catch (e) { /* ignore */ }
                });
            }

            document.addEventListener('click', (e) => {
                if (!notifPanel.contains(e.target) && e.target !== notifBtn) {
                    notifPanel.classList.add('hidden');
                }
            });

            // Initial badge fetch
            loadNotifications();
        }

        // Logout
        document.getElementById('nav-logout').addEventListener('click', async () => {
            try { await CargoTraceApi.post('/logout', {}); } catch (e) { /* ignore */ }
            CargoTraceApi.clearSession();
            window.location.href = '/login';
        });
    </script>
    @stack('scripts')
</body>
</html>
