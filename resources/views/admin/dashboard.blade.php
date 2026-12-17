@extends('admin.layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Real-time analytics of your platform')

@section('content')

@php
    // ═══════════════════════════════════════════════
    // DATA PREP (core logic unchanged)
    // ═══════════════════════════════════════════════
    $primaryCards = [
        [
            'label'  => 'Total Users',
            'value'  => $stats['totalUsers'] ?? 0,
            'change' => $stats['usersChange'] ?? '+0%',
            'icon'   => 'users',
            'color'  => 'blue',
            'route'  => 'admin.users.index',
            'spark'  => [12, 18, 15, 22, 20, 28, 32, 30, 35],
            'desc'   => 'Registered accounts',
        ],
        [
            'label'  => 'Hospitals',
            'value'  => $stats['totalHospitals'] ?? 0,
            'change' => $stats['hospitalsChange'] ?? '+0%',
            'icon'   => 'hospital',
            'color'  => 'emerald',
            'route'  => 'admin.hospitals.index',
            'spark'  => [5, 8, 12, 10, 15, 18, 22, 20, 25],
            'desc'   => 'Partner facilities',
        ],
        [
            'label'  => 'Diseases',
            'value'  => $stats['totalDiseases'] ?? 0,
            'change' => $stats['diseasesChange'] ?? '+0%',
            'icon'   => 'virus',
            'color'  => 'violet',
            'route'  => 'admin.diseases.index',
            'spark'  => [40, 45, 42, 50, 48, 55, 60, 58, 65],
            'desc'   => 'Tracked conditions',
        ],
        [
            'label'  => 'Appointments',
            'value'  => $stats['totalAppointments'] ?? 0,
            'change' => $stats['appointmentsChange'] ?? '+0%',
            'icon'   => 'calendar',
            'color'  => 'amber',
            'route'  => 'admin.appointments.index',
            'spark'  => [8, 12, 10, 18, 15, 22, 20, 28, 25],
            'desc'   => 'Scheduled visits',
        ],
    ];

    $theme = [
        'blue'    => ['from' => 'from-blue-500',    'to' => 'to-blue-600',    'text' => 'text-blue-600',    'stroke' => '#3b82f6', 'rgb' => '59, 130, 246',  'bg' => 'bg-blue-50'],
        'emerald' => ['from' => 'from-emerald-500', 'to' => 'to-emerald-600', 'text' => 'text-emerald-600', 'stroke' => '#10b981', 'rgb' => '16, 185, 129',  'bg' => 'bg-emerald-50'],
        'violet'  => ['from' => 'from-violet-500',  'to' => 'to-violet-600',  'text' => 'text-violet-600',  'stroke' => '#8b5cf6', 'rgb' => '139, 92, 246',  'bg' => 'bg-violet-50'],
        'amber'   => ['from' => 'from-amber-500',   'to' => 'to-amber-600',   'text' => 'text-amber-600',   'stroke' => '#f59e0b', 'rgb' => '245, 158, 11',  'bg' => 'bg-amber-50'],
    ];

    $miniCards = [
        ['label' => 'Chats',           'value' => $stats['totalChats'] ?? 0,      'icon' => 'chat',     'route' => 'admin.chats.index',           'from' => 'from-sky-500',    'to' => 'to-sky-600',    'rgb' => '14, 165, 233'],
        ['label' => 'Medical Uploads', 'value' => $stats['totalUploads'] ?? 0,    'icon' => 'upload',   'route' => 'admin.medical-uploads.index', 'from' => 'from-fuchsia-500', 'to' => 'to-fuchsia-600', 'rgb' => '217, 70, 239'],
        ['label' => 'Health Logs',     'value' => $stats['totalHealthLogs'] ?? 0, 'icon' => 'activity', 'route' => 'admin.health-logs.index',     'from' => 'from-rose-500',   'to' => 'to-rose-600',   'rgb' => '244, 63, 94'],
        ['label' => 'Active Today',    'value' => $stats['activeToday'] ?? 0,     'icon' => 'bolt',     'route' => 'admin.users.index',           'from' => 'from-orange-500', 'to' => 'to-orange-600', 'rgb' => '249, 115, 22'],
    ];

    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
@endphp

{{-- ═══════════════════════════════════════════════ --}}
{{--  HERO                                           --}}
{{-- ═══════════════════════════════════════════════ --}}
<div class="relative mb-6 overflow-hidden rounded-2xl
            bg-[#0f172a]
            shadow-[0_10px_40px_-15px_rgba(15,23,42,0.4)]">

    {{-- Decorative gradient orbs --}}
    <div class="absolute top-0 right-0 w-96 h-96 rounded-full bg-amber-500/10 blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-1/3 w-72 h-72 rounded-full bg-blue-500/10 blur-3xl pointer-events-none"></div>

    {{-- Grid pattern --}}
    <div class="absolute inset-0 opacity-[0.03] pointer-events-none"
         style="background-image: linear-gradient(rgba(255,255,255,1) 1px, transparent 1px),
                                    linear-gradient(90deg, rgba(255,255,255,1) 1px, transparent 1px);
                background-size: 40px 40px;"></div>

    <div class="relative p-6 sm:p-8 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">

        <div class="flex-1">
            <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-md
                        bg-amber-500/10 border border-amber-500/20 mb-4">
                <span class="relative flex h-1.5 w-1.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-amber-400"></span>
                </span>
                <span class="text-amber-400 text-[11px] font-semibold uppercase tracking-wider">
                    {{ $greeting }}, {{ Auth::guard('admin')->user()->name ?? 'Admin' }}
                </span>
            </div>

            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white tracking-tight leading-tight">
                Your command center
                <span class="inline-block animate-wave origin-bottom-right">👋</span>
            </h2>
            <p class="mt-2.5 text-slate-400 text-sm max-w-lg leading-relaxed">
                Everything's running smoothly. Here's what's happening at MedAware today.
            </p>

            <div class="flex flex-wrap gap-2 mt-5">
                <a href="{{ route('admin.users.index') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg
                          bg-amber-500 hover:bg-amber-400 text-slate-900
                          text-xs font-semibold tracking-wide
                          transition-colors duration-150">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add User
                </a>
                <a href="{{ route('admin.appointments.index') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg
                          bg-white/10 hover:bg-white/15 border border-white/10 text-white
                          text-xs font-semibold tracking-wide
                          transition-colors duration-150">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    View Appointments
                </a>
            </div>
        </div>

        <div class="flex items-center gap-4 sm:gap-6">
            {{-- Clock --}}
            <div class="hidden sm:flex flex-col items-end text-right
                        bg-white/[0.05] border border-white/[0.08]
                        rounded-xl px-4 py-3">
                <p class="text-white font-bold text-xl tabular-nums tracking-tight" id="liveClock">--:--:--</p>
                <p class="text-slate-400 text-[11px] mt-0.5">{{ now()->format('l, F j') }}</p>
            </div>

            {{-- 3D Cube (FIXED) --}}
            <div class="w-14 h-14 relative hidden sm:block" style="perspective: 400px;">
                <div class="cube-inner absolute inset-0">
                    @foreach(['front','back','right','left','top','bottom'] as $face)
                        <div class="cube-face cube-face-{{ $face }}
                                    bg-gradient-to-br from-amber-400 to-orange-500
                                    shadow-[0_0_15px_rgba(245,158,11,0.5)]">
                            <svg class="w-5 h-5 text-slate-900" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M9 12h6m-6 4h6M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8"/>
                            </svg>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════ --}}
{{--  PRIMARY STATS                                  --}}
{{-- ═══════════════════════════════════════════════ --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
    @foreach($primaryCards as $index => $card)
        @php
            $c = $theme[$card['color']] ?? $theme['blue'];
            $sparkPath = '';
            if (!empty($card['spark'])) {
                $max = max($card['spark']) ?: 1;
                $min = min($card['spark']);
                $range = ($max - $min) ?: 1;
                $points = [];
                foreach ($card['spark'] as $i => $v) {
                    $x = ($i / (count($card['spark']) - 1)) * 100;
                    $y = 40 - (($v - $min) / $range) * 34;
                    $points[] = round($x, 1) . ',' . round($y, 1);
                }
                $sparkPath = implode(' ', $points);
            }
            $isNegative = str_starts_with($card['change'], '-');
        @endphp

        <div class="tilt-card group relative animate-slide-up opacity-0"
             style="animation-delay: {{ $index * 60 }}ms; animation-fill-mode: forwards; perspective: 1200px;"
             data-tilt>

            <a href="{{ route($card['route']) }}"
               class="tilt-inner relative block bg-white rounded-xl overflow-hidden
                      border border-slate-200/80
                      shadow-[0_1px_3px_rgba(15,23,42,0.04)]
                      hover:shadow-[0_8px_24px_-8px_rgba(15,23,42,0.12)]
                      hover:border-slate-300
                      transition-all duration-300"
               style="transform-style: preserve-3d;">

                <div class="relative p-5">

                    {{-- Sparkline --}}
                    @if($sparkPath)
                        <svg class="absolute bottom-0 left-0 w-full h-16 opacity-[0.12] group-hover:opacity-[0.25] transition-opacity duration-300"
                             viewBox="0 0 100 40" preserveAspectRatio="none">
                            <defs>
                                <linearGradient id="spark-{{ $index }}" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="{{ $c['stroke'] }}" stop-opacity="0.9"/>
                                    <stop offset="100%" stop-color="{{ $c['stroke'] }}" stop-opacity="0"/>
                                </linearGradient>
                            </defs>
                            <polyline points="{{ $sparkPath }} 100,40 0,40" fill="url(#spark-{{ $index }})"/>
                            <polyline points="{{ $sparkPath }}" fill="none"
                                      stroke="{{ $c['stroke'] }}" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    @endif

                    <div class="relative" style="transform: translateZ(20px);">
                        <div class="flex items-start justify-between mb-5">
                            <div class="w-10 h-10 rounded-lg bg-gradient-to-br {{ $c['from'] }} {{ $c['to'] }}
                                        flex items-center justify-center
                                        shadow-[0_4px_12px_-2px_rgba({{ $c['rgb'] }},0.4)]
                                        group-hover:scale-105 transition-transform duration-200">
                                @if($card['icon'] === 'users')
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-5.13a4 4 0 11-8 0 4 4 0 018 0zm6 0a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                @elseif($card['icon'] === 'hospital')
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1"/>
                                    </svg>
                                @elseif($card['icon'] === 'virus')
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8a4 4 0 100 8 4 4 0 000-8zm0 0V4m0 16v-4M8 12H4m16 0h-4M6.3 6.3l2.8 2.8m5.8 5.8l2.8 2.8M6.3 17.7l2.8-2.8m5.8-5.8l2.8-2.8"/>
                                    </svg>
                                @else
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                @endif
                            </div>

                            <span class="inline-flex items-center gap-0.5 text-[11px] font-semibold px-1.5 py-0.5 rounded
                                         {{ $isNegative
                                            ? 'text-red-600 bg-red-50'
                                            : 'text-emerald-600 bg-emerald-50' }}">
                                <svg class="w-2.5 h-2.5 {{ $isNegative ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                                </svg>
                                {{ $card['change'] }}
                            </span>
                        </div>

                        <p class="text-3xl font-bold text-slate-900 tracking-tight tabular-nums leading-none"
                           data-count="{{ $card['value'] }}">0</p>
                        <p class="text-[13px] text-slate-600 mt-2 font-medium">{{ $card['label'] }}</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $card['desc'] }}</p>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

{{-- ═══════════════════════════════════════════════ --}}
{{--  MINI STATS                                    --}}
{{-- ═══════════════════════════════════════════════ --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
    @foreach($miniCards as $index => $card)
        <div class="tilt-card animate-slide-up opacity-0"
             style="animation-delay: {{ ($index + 4) * 60 }}ms; animation-fill-mode: forwards; perspective: 900px;"
             data-tilt>

            <a href="{{ route($card['route']) }}"
               class="tilt-inner group relative flex items-center gap-3
                      bg-white rounded-xl border border-slate-200/80
                      px-4 py-3
                      hover:border-slate-300 hover:shadow-sm
                      transition-all duration-200">

                <div class="w-9 h-9 rounded-lg bg-gradient-to-br {{ $card['from'] }} {{ $card['to'] }}
                            flex items-center justify-center flex-shrink-0
                            shadow-[0_3px_10px_-2px_rgba({{ $card['rgb'] }},0.4)]">
                    @if($card['icon'] === 'chat')
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                    @elseif($card['icon'] === 'upload')
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                    @elseif($card['icon'] === 'activity')
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12h4l3-9 4 18 3-9h4"/>
                        </svg>
                    @else
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    @endif
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-lg font-bold text-slate-900 tracking-tight tabular-nums leading-none"
                       data-count="{{ $card['value'] }}">0</p>
                    <p class="text-[11px] text-slate-500 truncate mt-1">{{ $card['label'] }}</p>
                </div>
            </a>
        </div>
    @endforeach
</div>

{{-- ═══════════════════════════════════════════════ --}}
{{--  CHARTS                                        --}}
{{-- ═══════════════════════════════════════════════ --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">

    {{-- Activity chart --}}
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200/80
                shadow-[0_1px_3px_rgba(15,23,42,0.04)]
                p-5 sm:p-6">

        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <div>
                <h3 class="font-semibold text-slate-900 text-[15px]">Platform Activity</h3>
                <p class="text-xs text-slate-500 mt-0.5">Users &amp; appointments over time</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-3 text-xs">
                    <span class="flex items-center gap-1.5 text-slate-600 font-medium">
                        <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                        Users
                    </span>
                    <span class="flex items-center gap-1.5 text-slate-600 font-medium">
                        <span class="w-2 h-2 rounded-full bg-violet-500"></span>
                        Appointments
                    </span>
                </div>
                <select id="chartRange"
                        class="text-xs border border-slate-200 bg-white rounded-md px-2 py-1.5 text-slate-700
                               hover:border-slate-300
                               focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <option value="7">7d</option>
                    <option value="30" selected>30d</option>
                    <option value="90">90d</option>
                </select>
            </div>
        </div>
        <div class="relative h-64">
            <canvas id="activityChart"></canvas>
        </div>
    </div>

    {{-- Doughnut --}}
    <div class="bg-white rounded-xl border border-slate-200/80
                shadow-[0_1px_3px_rgba(15,23,42,0.04)]
                p-5 sm:p-6">

        <div class="mb-5">
            <h3 class="font-semibold text-slate-900 text-[15px]">User Distribution</h3>
            <p class="text-xs text-slate-500 mt-0.5">By account type</p>
        </div>
        <div class="relative h-64 flex items-center justify-center">
            <canvas id="roleChart"></canvas>
            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                @php $total = array_sum($roleDistribution['values'] ?? [0]); @endphp
                <p class="text-2xl font-bold text-slate-900 tabular-nums">{{ number_format($total) }}</p>
                <p class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider mt-0.5">Total</p>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════ --}}
{{--  RECENT ACTIVITY                               --}}
{{-- ═══════════════════════════════════════════════ --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

    {{-- Recent Users --}}
    <div class="bg-white rounded-xl border border-slate-200/80
                shadow-[0_1px_3px_rgba(15,23,42,0.04)] overflow-hidden">

        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
            <h3 class="font-semibold text-slate-900 text-[15px]">Recent Users</h3>
            <a href="{{ route('admin.users.index') }}"
               class="text-xs font-semibold text-blue-600 hover:text-blue-700 transition flex items-center gap-1 group">
                View all
                <svg class="w-3 h-3 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        <div class="divide-y divide-slate-100 max-h-72 overflow-y-auto">
            @forelse($recentUsers ?? [] as $user)
                <div class="flex items-center gap-3 px-5 py-3 hover:bg-slate-50 transition-colors">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600
                                flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[13px] font-semibold text-slate-900 truncate">{{ $user->name }}</p>
                        <p class="text-[11px] text-slate-500 truncate">{{ $user->email }}</p>
                    </div>
                    <span class="text-[11px] text-slate-400 whitespace-nowrap">
                        {{ $user->created_at?->diffForHumans() ?? '—' }}
                    </span>
                </div>
            @empty
                <div class="text-center py-12">
                    <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <p class="text-sm text-slate-400">No recent users</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Recent Appointments --}}
    <div class="bg-white rounded-xl border border-slate-200/80
                shadow-[0_1px_3px_rgba(15,23,42,0.04)] overflow-hidden">

        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
            <h3 class="font-semibold text-slate-900 text-[15px]">Recent Appointments</h3>
            <a href="{{ route('admin.appointments.index') }}"
               class="text-xs font-semibold text-violet-600 hover:text-violet-700 transition flex items-center gap-1 group">
                View all
                <svg class="w-3 h-3 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        <div class="divide-y divide-slate-100 max-h-72 overflow-y-auto">
            @forelse($recentAppointments ?? [] as $apt)
                @php
                    $statusColors = [
                        'confirmed' => 'bg-emerald-50 text-emerald-700',
                        'pending'   => 'bg-amber-50 text-amber-700',
                        'cancelled' => 'bg-red-50 text-red-700',
                        'completed' => 'bg-blue-50 text-blue-700',
                    ];
                    $status = $apt->status ?? 'pending';
                @endphp
                <div class="flex items-center gap-3 px-5 py-3 hover:bg-slate-50 transition-colors">
                    <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-violet-500 to-purple-600
                                flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[13px] font-semibold text-slate-900 truncate">{{ $apt->user->name ?? 'N/A' }}</p>
                        <p class="text-[11px] text-slate-500 truncate">{{ $apt->hospital->name ?? 'N/A' }}</p>
                    </div>
                    <span class="text-[10px] px-2 py-0.5 rounded-md font-semibold uppercase tracking-wider
                                 {{ $statusColors[$status] ?? 'bg-slate-100 text-slate-600' }}">
                        {{ $status }}
                    </span>
                </div>
            @empty
                <div class="text-center py-12">
                    <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <p class="text-sm text-slate-400">No recent appointments</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    @keyframes wave {
        0%, 100% { transform: rotate(0deg); }
        25%      { transform: rotate(20deg); }
        75%      { transform: rotate(-10deg); }
    }
    .animate-wave { animation: wave 1.8s ease-in-out infinite; display: inline-block; }

    /* ── FIXED 3D CUBE ── */
    @keyframes cube-rotate {
        0%   { transform: rotateX(-20deg) rotateY(0deg); }
        100% { transform: rotateX(-20deg) rotateY(360deg); }
    }
    
    .cube-inner { 
        animation: cube-rotate 16s linear infinite; 
        transform-style: preserve-3d; 
        width: 100%;
        height: 100%;
    }
    
    .cube-face { 
        position: absolute; 
        width: 100%;      
        height: 100%;     
        border-radius: 8px; 
        backface-visibility: hidden; 
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cube-face-front  { transform: rotateY(0deg)   translateZ(32px); }
    .cube-face-back   { transform: rotateY(180deg) translateZ(32px); }
    .cube-face-right  { transform: rotateY(90deg)  translateZ(32px); }
    .cube-face-left   { transform: rotateY(-90deg) translateZ(32px); }
    .cube-face-top    { transform: rotateX(90deg)  translateZ(32px); }
    .cube-face-bottom { transform: rotateX(-90deg) translateZ(32px); }

    .tilt-inner { transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1); will-change: transform; }

    @media (prefers-reduced-motion: reduce) {
        .animate-wave, .cube-inner { animation: none !important; }
        .tilt-inner { transform: none !important; }
    }
</style>
@endpush

@push('scripts')
<script>
(function () {
    document.querySelectorAll('[data-count]').forEach(el => {
        const target = parseInt(el.dataset.count || '0', 10);
        const duration = 1200;
        const start = performance.now();
        function tick(now) {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 4);
            el.textContent = Math.round(target * eased).toLocaleString();
            if (progress < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    });

    const clock = document.getElementById('liveClock');
    if (clock) {
        const update = () => {
            const now = new Date();
            clock.textContent = now.toLocaleTimeString('en-US', {
                hour12: false, hour: '2-digit', minute: '2-digit', second: '2-digit'
            });
        };
        update();
        setInterval(update, 1000);
    }

    document.querySelectorAll('[data-tilt]').forEach(card => {
        const inner = card.querySelector('.tilt-inner');
        if (!inner) return;
        const MAX_TILT = 6;
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const cx = rect.width / 2;
            const cy = rect.height / 2;
            const rotY = ((x - cx) / cx) * MAX_TILT;
            const rotX = ((cy - y) / cy) * MAX_TILT;
            inner.style.transform = `perspective(1000px) rotateX(${rotX}deg) rotateY(${rotY}deg) translateZ(4px)`;
        });
        card.addEventListener('mouseleave', () => {
            inner.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) translateZ(0)';
        });
    });

    const chartData = @json($chartData ?? ['labels' => [], 'users' => [], 'appointments' => []]);
    const roleData  = @json($roleDistribution ?? ['labels' => [], 'values' => []]);

    const fallbackLabels = ['Day 1','Day 2','Day 3','Day 4','Day 5','Day 6','Day 7'];
    const labels      = Array.isArray(chartData.labels) && chartData.labels.length ? chartData.labels : fallbackLabels;
    const usersSeries = Array.isArray(chartData.users) && chartData.users.length ? chartData.users : [12,19,15,25,22,30,28];
    const apptSeries  = Array.isArray(chartData.appointments) && chartData.appointments.length ? chartData.appointments : [8,12,10,18,15,22,20];

    const activityCanvas = document.getElementById('activityChart');
    if (activityCanvas) {
        const ctx = activityCanvas.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(59, 130, 246, 0.2)');
        gradient.addColorStop(0.5, 'rgba(59, 130, 246, 0.03)');
        gradient.addColorStop(1, 'rgba(59, 130, 246, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Users',
                        data: usersSeries,
                        borderColor: '#3b82f6',
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.4,
                        borderWidth: 2.5,
                        pointRadius: 0,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#3b82f6',
                        pointHoverBorderColor: '#fff',
                        pointHoverBorderWidth: 2,
                    },
                    {
                        label: 'Appointments',
                        data: apptSeries,
                        borderColor: '#8b5cf6',
                        backgroundColor: 'rgba(139, 92, 246, 0.03)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 2.5,
                        pointRadius: 0,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#8b5cf6',
                        pointHoverBorderColor: '#fff',
                        pointHoverBorderWidth: 2,
                        borderDash: [5, 5],
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        padding: 10,
                        cornerRadius: 8,
                        titleFont: { size: 12, weight: '600' },
                        bodyFont: { size: 12 },
                        displayColors: true,
                        boxWidth: 8, boxHeight: 8, usePointStyle: true,
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#94a3b8', font: { size: 11 }, maxRotation: 0 }
                    },
                    y: {
                        grid: { color: 'rgba(148, 163, 184, 0.1)' },
                        ticks: { color: '#94a3b8', font: { size: 11 }, precision: 0 },
                        border: { display: false }
                    }
                }
            }
        });
    }

    const roleCanvas = document.getElementById('roleChart');
    if (roleCanvas) {
        const roleLabels = Array.isArray(roleData.labels) && roleData.labels.length ? roleData.labels : ['Users', 'Admins'];
        const roleValues = Array.isArray(roleData.values) && roleData.values.length ? roleData.values : [1, 1];

        new Chart(roleCanvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: roleLabels,
                datasets: [{
                    data: roleValues,
                    backgroundColor: ['#3b82f6', '#8b5cf6', '#10b981', '#f59e0b', '#ef4444'],
                    borderWidth: 0,
                    hoverOffset: 8,
                    spacing: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '76%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 8, boxHeight: 8, usePointStyle: true,
                            padding: 14, font: { size: 11, weight: '500' }, color: '#64748b'
                        }
                    },
                    tooltip: {
                        backgroundColor: '#0f172a', padding: 10, cornerRadius: 8,
                        displayColors: true, boxWidth: 8, boxHeight: 8, usePointStyle: true,
                    }
                }
            }
        });
    }
})();
</script>
@endpush