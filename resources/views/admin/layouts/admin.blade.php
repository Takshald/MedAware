<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') | MedAware</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body class="font-sans antialiased text-slate-800 bg-[#fafafa] min-h-screen overflow-x-hidden">

@php
    $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
@endphp

<div class="flex min-h-screen">

    {{-- ═══════════════════════════════════════════════════ --}}
    {{--  SIDEBAR — Deep slate with amber accents            --}}
    {{-- ═══════════════════════════════════════════════════ --}}
    <aside id="sidebar"
           class="fixed inset-y-0 left-0 z-40 w-64
                  bg-[#0f172a]
                  transform -translate-x-full lg:translate-x-0
                  transition-transform duration-300
                  flex flex-col">

        {{-- Logo --}}
        <div class="h-20 flex items-center px-5 border-b border-white/[0.06] flex-shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500
                            flex items-center justify-center
                            shadow-[0_4px_20px_rgba(245,158,11,0.4)]
                            group-hover:scale-105 transition-transform duration-300">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M4.5 12.5l3.5-3.5 3 3 5-5m-11 8.5h5v4.5h2v-4.5h5"/>
                    </svg>
                </div>
                <div class="leading-tight">
                    <p class="font-bold text-white text-base tracking-tight">MedAware</p>
                    <p class="text-[10px] uppercase tracking-[0.15em] text-amber-400/80 font-semibold">
                        Admin
                    </p>
                </div>
            </a>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-0.5 sidebar-nav">
            @php
                $navItems = [
                    ['route' => 'admin.dashboard',            'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'label' => 'Dashboard'],
                    ['route' => 'admin.users.index',          'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'label' => 'Users'],
                    ['route' => 'admin.hospitals.index',      'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'label' => 'Hospitals'],
                    ['route' => 'admin.diseases.index',       'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'label' => 'Diseases'],
                    ['route' => 'admin.appointments.index',   'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'label' => 'Appointments'],
                    ['route' => 'admin.chats.index',          'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z', 'label' => 'Chats'],
                    ['route' => 'admin.medical-uploads.index','icon' => 'M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12', 'label' => 'Medical Uploads'],
                    ['route' => 'admin.health-logs.index',    'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01', 'label' => 'Health Logs'],
                ];
            @endphp

            <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">
                Menu
            </p>

            @foreach($navItems as $item)
                @php
                    $isActive = request()->routeIs($item['route'])
                             || request()->routeIs(str_replace('.index', '.*', $item['route']));
                @endphp
                <a href="{{ route($item['route']) }}"
                   class="nav-item group {{ $isActive ? 'active' : '' }}">
                    <svg class="w-[18px] h-[18px] flex-shrink-0 transition-transform duration-200 group-hover:scale-110"
                         fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                    </svg>
                    <span class="truncate flex-1">{{ $item['label'] }}</span>
                    @if($isActive)
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- User Footer --}}
        <div class="border-t border-white/[0.06] p-3 flex-shrink-0">
            <div class="flex items-center gap-3 px-2 py-2 rounded-lg hover:bg-white/[0.04] transition-colors">
                <div class="relative flex-shrink-0">
                    <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-amber-400 to-orange-500
                                flex items-center justify-center text-white font-semibold text-sm">
                        {{ strtoupper(substr($currentAdmin->name ?? 'A', 0, 1)) }}
                    </div>
                    <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 bg-emerald-500 rounded-full border-2 border-[#0f172a]"></span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-[13px] font-semibold text-white truncate">
                        {{ $currentAdmin->name ?? 'Admin' }}
                    </p>
                    <p class="text-[11px] text-slate-400 truncate">{{ $currentAdmin->email ?? '' }}</p>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                            class="p-1.5 text-slate-500 hover:text-red-400 hover:bg-red-500/10 rounded-md transition"
                            title="Logout">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Mobile backdrop --}}
    <div id="sidebarBackdrop"
         class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-30 hidden lg:hidden"
         onclick="toggleSidebar()"></div>

    {{-- ═══════════════════════════════════════════════════ --}}
    {{--  MAIN CONTENT                                       --}}
    {{-- ═══════════════════════════════════════════════════ --}}
    <div class="flex-1 lg:ml-64 flex flex-col min-w-0">

        {{-- Topbar --}}
        <header class="h-16 bg-white border-b border-slate-200/80 sticky top-0 z-20
                       flex items-center px-4 sm:px-8 gap-4 flex-shrink-0">

            <button onclick="toggleSidebar()"
                    class="lg:hidden p-2 -ml-2 text-slate-600 hover:bg-slate-100 rounded-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <div class="flex-1 min-w-0">
                <h1 class="text-[15px] font-semibold text-slate-900 truncate">
                    @yield('page-title', 'Dashboard')
                </h1>
                <p class="text-xs text-slate-500 hidden sm:block truncate">
                    @yield('page-subtitle', 'Welcome back, ' . ($currentAdmin->name ?? 'Admin'))
                </p>
            </div>

            <div class="flex items-center gap-1.5 flex-shrink-0">

                <a href="{{ route('admin.dashboard') }}"
                   class="hidden sm:flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold
                          text-emerald-700 bg-emerald-50 rounded-md
                          border border-emerald-200">
                    <span class="relative flex h-1.5 w-1.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-emerald-500"></span>
                    </span>
                    Live
                </a>

                <button class="relative p-2 text-slate-500 hover:bg-slate-100 rounded-lg transition"
                        title="Notifications">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span class="absolute top-1.5 right-1.5 w-1.5 h-1.5 rounded-full bg-red-500"></span>
                </button>

                <a href="{{ url('/') }}" target="_blank"
                   class="p-2 text-slate-500 hover:bg-slate-100 rounded-lg transition" title="View Site">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 p-4 sm:p-8 min-w-0">

            @if(session('success'))
                <div class="mb-6 flex items-center gap-3 px-4 py-3
                            bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl shadow-sm animate-fade-up">
                    <div class="w-7 h-7 rounded-md bg-emerald-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium flex-1">{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 flex items-center gap-3 px-4 py-3
                            bg-red-50 border border-red-200 text-red-800 rounded-xl shadow-sm animate-fade-up">
                    <div class="w-7 h-7 rounded-md bg-red-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium flex-1">{{ session('error') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="px-8 py-5 text-center text-xs text-slate-400 border-t border-slate-200/80 bg-white">
            &copy; {{ date('Y') }} <span class="font-semibold text-slate-600">MedAware</span>. All rights reserved.
            <span class="mx-1">·</span>
            <span class="text-amber-600 font-medium">v1.0</span>
        </footer>
    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar  = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        sidebar.classList.toggle('-translate-x-full');
        backdrop.classList.toggle('hidden');
    }

    setTimeout(() => {
        document.querySelectorAll('.animate-fade-up').forEach(el => {
            el.style.transition = 'opacity 0.4s, transform 0.4s';
            el.style.opacity = '0';
            el.style.transform = 'translateY(-10px)';
            setTimeout(() => el.remove(), 400);
        });
    }, 5000);
</script>

<style>
    /* Sidebar nav */
    .nav-item {
        position: relative;
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 9px 12px;
        border-radius: 8px;
        font-size: 0.8125rem;
        font-weight: 500;
        color: #94a3b8;
        transition: all 0.15s ease;
    }

    .nav-item:hover {
        background: rgba(255, 255, 255, 0.04);
        color: #f1f5f9;
    }

    .nav-item.active {
        background: rgba(245, 158, 11, 0.12);
        color: #fbbf24;
    }

    .nav-item.active svg {
        color: #fbbf24;
    }

    .sidebar-nav::-webkit-scrollbar { width: 3px; }
    .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 999px; }
    .sidebar-nav::-webkit-scrollbar-track { background: transparent; }

    @keyframes fade-up {
        from { opacity: 0; transform: translateY(-8px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes slide-up {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-up  { animation: fade-up 0.3s ease-out; }
    .animate-slide-up { animation: slide-up 0.5s cubic-bezier(0.16, 1, 0.3, 1) backwards; }

    ::-webkit-scrollbar { width: 8px; height: 8px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 8px; }
    ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>

@stack('scripts')
</body>
</html>