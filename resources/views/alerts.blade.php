@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-emerald-50/50 via-white to-cyan-50/50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">

        <!-- ========================================= -->
        <!-- PAGE HEADER -->
        <!-- ========================================= -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                    <span class="text-4xl">📅</span>
                    Appointment Reminders
                </h1>
                <p class="text-sm text-gray-500 mt-1">Stay informed about your upcoming appointments</p>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-medium">
                    Total: {{ count($reminders) }}
                </span>
                <span class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-full text-sm font-medium">
                    Total Appointments: {{ $appointments->count() }}
                </span>
            </div>
        </div>

        <!-- ========================================= -->
        <!-- REMINDERS LIST -->
        <!-- ========================================= -->
        @if(count($reminders) > 0)
            <div class="space-y-4">
                @foreach($reminders as $reminder)
                    @php
                        $appointment = $reminder['appointment'];
                        $severity = $reminder['severity'];
                        $message = $reminder['message'];
                        $isUrgent = $reminder['is_urgent'];
                        
                        $severityColors = [
                            'Critical' => 'border-red-500 bg-red-50',
                            'High' => 'border-orange-500 bg-orange-50',
                            'Medium' => 'border-yellow-500 bg-yellow-50',
                            'Info' => 'border-blue-500 bg-blue-50',
                            'Low' => 'border-green-500 bg-green-50',
                        ];
                        $borderClass = $severityColors[$severity] ?? 'border-gray-300 bg-white';
                        
                        $icons = [
                            'Critical' => '🚨',
                            'High' => '⚠️',
                            'Medium' => '📌',
                            'Info' => 'ℹ️',
                            'Low' => '✅'
                        ];
                        $icon = $icons[$severity] ?? '📋';
                    @endphp
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition overflow-hidden">
                        <div class="border-l-4 {{ $borderClass }} p-5">
                            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-3">
                                <div class="flex items-start gap-3 flex-1 min-w-0">
                                    <span class="text-2xl flex-shrink-0">{{ $icon }}</span>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <h3 class="font-bold text-gray-800 text-sm sm:text-base">
                                                📅 Appointment Reminder
                                            </h3>
                                            <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                                @if($severity == 'Critical') bg-red-100 text-red-700
                                                @elseif($severity == 'High') bg-orange-100 text-orange-700
                                                @elseif($severity == 'Medium') bg-yellow-100 text-yellow-700
                                                @elseif($severity == 'Info') bg-blue-100 text-blue-700
                                                @else bg-green-100 text-green-700 @endif">
                                                {{ $severity }}
                                            </span>
                                            @if($isUrgent)
                                                <span class="bg-red-500 text-white text-[10px] px-2 py-0.5 rounded-full animate-pulse">URGENT</span>
                                            @endif
                                        </div>
                                        
                                        <div class="text-sm text-gray-700 mt-1 whitespace-pre-line leading-relaxed">
                                            {!! nl2br(e($message)) !!}
                                        </div>
                                        
                                        <div class="flex flex-wrap items-center gap-3 mt-2">
                                            <span class="text-xs text-emerald-600 font-medium">
                                                👨‍⚕️ Dr. {{ $appointment->doctor->name ?? 'N/A' }}
                                            </span>
                                            <span class="text-xs text-blue-600">
                                                🏥 {{ $appointment->hospital->name ?? 'N/A' }}
                                            </span>
                                            @if($appointment->appointment_date)
                                                <span class="text-xs text-gray-500">
                                                    📅 {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y') }}
                                                </span>
                                            @endif
                                            @if($appointment->appointment_time)
                                                <span class="text-xs text-gray-500">
                                                    🕐 {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                                                </span>
                                            @endif
                                            @if($reminder['hours_diff'] > 0)
                                                <span class="text-xs text-gray-400">
                                                    ⏰ {{ $reminder['hours_diff'] }} hours from now
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="mt-4 flex flex-wrap gap-2 pt-2 border-t border-gray-100">
                                @if($severity == 'Critical')
                                    <a href="{{ route('hospitals') }}" 
                                       class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm rounded-lg transition flex items-center gap-1">
                                        🏥 Find Hospital
                                    </a>
                                    <a href="{{ route('appointments') }}" 
                                       class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm rounded-lg transition flex items-center gap-1">
                                        📅 Book Appointment
                                    </a>
                                    <a href="tel:108" 
                                       class="px-4 py-2 bg-gray-700 hover:bg-gray-800 text-white text-sm rounded-lg transition flex items-center gap-1">
                                        🚨 Call 108
                                    </a>
                                @elseif($severity == 'High')
                                    <a href="{{ route('appointments') }}" 
                                       class="px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white text-sm rounded-lg transition flex items-center gap-1">
                                        👨‍⚕️ Consult Doctor
                                    </a>
                                    <a href="{{ route('chat') }}" 
                                       class="px-4 py-2 border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm rounded-lg transition flex items-center gap-1">
                                        💬 Chat with AI
                                    </a>
                                @else
                                    <a href="{{ route('appointments') }}" 
                                       class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg transition flex items-center gap-1">
                                        📋 View Appointments
                                    </a>
                                    <a href="https://www.google.com/maps/search/{{ urlencode($appointment->hospital->name ?? 'hospital') }}" 
                                       target="_blank"
                                       class="px-4 py-2 border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm rounded-lg transition flex items-center gap-1">
                                        🗺️ Get Directions
                                    </a>
                                    <a href="{{ route('chat') }}" 
                                       class="px-4 py-2 border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm rounded-lg transition flex items-center gap-1">
                                        💬 Chat with AI
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        @else
            <!-- ========================================= -->
            <!-- EMPTY STATE -->
            <!-- ========================================= -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                <div class="text-6xl mb-4">🎉</div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">All Clear!</h3>
                <p class="text-gray-500 max-w-md mx-auto mb-6">
                    You have no upcoming appointments. Your health is looking good!
                </p>
                <div class="flex flex-wrap gap-3 justify-center">
                    <a href="{{ route('chat') }}" 
                       class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-lg font-medium transition flex items-center gap-2">
                        💬 Check Your Health
                    </a>
                    <a href="{{ route('appointments') }}" 
                       class="inline-block border border-gray-300 hover:bg-gray-50 text-gray-700 px-6 py-2.5 rounded-lg font-medium transition flex items-center gap-2">
                        📅 Book Appointment
                    </a>
                </div>
            </div>
        @endif

        <!-- ========================================= -->
        <!-- QUICK STATS -->
        <!-- ========================================= -->
        @if(count($reminders) > 0)
            <div class="mt-8 grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
                    <div class="text-2xl font-bold text-red-600">
                        {{ collect($reminders)->where('severity', 'Critical')->count() }}
                    </div>
                    <div class="text-xs text-gray-500">Critical</div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
                    <div class="text-2xl font-bold text-orange-600">
                        {{ collect($reminders)->where('severity', 'High')->count() }}
                    </div>
                    <div class="text-xs text-gray-500">High Priority</div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
                    <div class="text-2xl font-bold text-blue-600">
                        {{ collect($reminders)->where('severity', 'Medium')->count() }}
                    </div>
                    <div class="text-xs text-gray-500">Medium</div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
                    <div class="text-2xl font-bold text-green-600">
                        {{ collect($reminders)->where('severity', 'Low')->count() + collect($reminders)->where('severity', 'Info')->count() }}
                    </div>
                    <div class="text-xs text-gray-500">Low Priority</div>
                </div>
            </div>
        @endif

        <!-- ========================================= -->
        <!-- FOOTER -->
        <!-- ========================================= -->
        <div class="mt-8 text-center">
            <p class="text-xs text-gray-400">🩺 MedAware — Your Health Companion</p>
        </div>

    </div>
</div>
@endsection

@push('styles')
<style>
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
    .animate-pulse {
        animation: pulse 1.5s ease-in-out infinite;
    }

    .hover\:shadow-md:hover {
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    .transition {
        transition: all 0.2s ease-in-out;
    }

    @media (max-width: 640px) {
        .flex-wrap {
            gap: 0.5rem;
        }
        .px-4 {
            padding-left: 1rem;
            padding-right: 1rem;
        }
        .text-sm {
            font-size: 0.75rem;
        }
        .grid-cols-2 {
            grid-template-columns: 1fr 1fr;
        }
    }

    .whitespace-pre-line {
        white-space: pre-line;
    }
</style>
@endpush