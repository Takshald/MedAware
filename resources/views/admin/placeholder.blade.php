@extends('admin.layouts.admin')

@section('title', $title ?? 'Admin Page')
@section('page-title', $title ?? 'Admin Page')
@section('page-subtitle', 'Coming Soon')

@section('content')

<div class="bg-white rounded-xl border border-slate-200/80 shadow-[0_1px_3px_rgba(15,23,42,0.04)] overflow-hidden">
    
    {{-- Page Header --}}
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-800">{{ $title ?? 'Admin Page' }}</h2>
            <p class="text-sm text-slate-500 mt-0.5">This module is currently under construction.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Dashboard
        </a>
    </div>

    {{-- Empty State --}}
    <div class="p-16 text-center">
        <div class="w-20 h-20 rounded-2xl bg-amber-50 border border-amber-100 flex items-center justify-center mx-auto mb-5 shadow-sm">
            <svg class="w-10 h-10 text-amber-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
            </svg>
        </div>
        <h3 class="text-lg font-bold text-slate-800 mb-1">Nothing to show here yet</h3>
        <p class="text-sm text-slate-500 mb-6 max-w-sm mx-auto">
            The <strong>{{ $title ?? 'Admin' }}</strong> section is wired up and working perfectly with the new layout, but it needs actual data to display.
        </p>
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#0f172a] text-white text-sm font-medium shadow-md">
            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
            Module Ready for Logic
        </div>
    </div>

</div>

@endsection