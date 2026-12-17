@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-emerald-50/50 via-white to-cyan-50/50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">

        <!-- ========================================= -->
        <!-- BREADCRUMB & HEADER -->
        <!-- ========================================= -->
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
            <a href="{{ route('hospitals') }}" class="hover:text-emerald-600 transition">🏥 Hospitals</a>
            <span class="text-gray-300">›</span>
            <span class="text-emerald-600 font-medium">{{ $hospital->name }}</span>
            <span class="text-gray-300">›</span>
            <span class="text-gray-700">Doctors</span>
        </nav>

        <!-- ========================================= -->
        <!-- PAGE HEADER -->
        <!-- ========================================= -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                    <span class="text-4xl">👨‍⚕️</span>
                    <span>Doctors at</span>
                    <span class="text-emerald-600">{{ $hospital->name }}</span>
                </h1>
                <div class="flex items-center gap-4 mt-2">
                    <span class="text-sm text-gray-500 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        {{ $doctors->total() }} doctors available
                    </span>
                    <span class="text-sm text-gray-500 flex items-center gap-1.5">
                        🏙️ {{ $hospital->city ?? 'Location' }}
                    </span>
                </div>
            </div>
            <a href="{{ route('hospitals') }}" 
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 hover:border-gray-300 transition shadow-sm">
                ← Back to Hospitals
            </a>
        </div>

        <!-- ========================================= -->
        <!-- HOSPITAL INFO CARD -->
        <!-- ========================================= -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8 hover:shadow-md transition">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-xl flex-shrink-0">
                        📍
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Address</p>
                        <p class="text-sm text-gray-700 mt-0.5">{{ $hospital->address ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-xl flex-shrink-0">
                        🏙️
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">City</p>
                        <p class="text-sm text-gray-700 mt-0.5">{{ $hospital->city ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center text-xl flex-shrink-0">
                        📞
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Phone</p>
                        <p class="text-sm text-gray-700 mt-0.5">{{ $hospital->phone ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-xl flex-shrink-0">
                        🛏️
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Available Beds</p>
                        <div class="flex items-center gap-3 mt-0.5">
                            <span class="text-sm font-semibold text-emerald-600">ICU: {{ $hospital->icu_beds ?? 0 }}</span>
                            <span class="text-sm font-semibold text-blue-600">General: {{ $hospital->general_beds ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================= -->
        <!-- DOCTORS GRID -->
        <!-- ========================================= -->
        @if($doctors->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach($doctors as $doctor)
                    <div class="group bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                        <div class="p-5">
                            <div class="flex items-start gap-4">
                                <!-- Doctor Avatar -->
                                <div class="relative flex-shrink-0">
                                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-emerald-400 to-cyan-500 flex items-center justify-center text-white text-2xl font-bold shadow-lg shadow-emerald-200/50">
                                        {{ strtoupper(substr($doctor->name, 0, 1)) }}
                                    </div>
                                    <div class="absolute -bottom-0.5 -right-0.5 w-5 h-5 bg-emerald-500 rounded-full border-2 border-white flex items-center justify-center">
                                        <span class="text-[8px] text-white">✓</span>
                                    </div>
                                </div>

                                <!-- Doctor Info -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="text-lg font-bold text-gray-800 group-hover:text-emerald-600 transition">
                                            Dr. {{ $doctor->name }}
                                        </h3>
                                    </div>
                                    <p class="text-sm font-medium text-emerald-600">{{ $doctor->specialization }}</p>
                                    
                                    <div class="mt-2.5 flex flex-wrap items-center gap-x-3 gap-y-1.5 text-xs text-gray-500">
                                        <span class="flex items-center gap-1.5 bg-gray-50 px-2.5 py-1 rounded-full">
                                            ⭐ {{ $doctor->experience ?? 0 }} years
                                        </span>
                                        <span class="flex items-center gap-1.5 bg-gray-50 px-2.5 py-1 rounded-full">
                                            📞 {{ $doctor->phone ?? 'N/A' }}
                                        </span>
                                    </div>

                                    <!-- Availability Badge -->
                                    <div class="mt-2.5">
                                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            <span class="relative flex h-2 w-2">
                                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                            </span>
                                            Available for appointments
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="mt-5 pt-4 border-t border-gray-100 flex gap-2.5">
                                <a href="{{ route('appointments') }}?doctor_id={{ $doctor->id }}" 
                                   class="flex-1 bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-700 hover:to-emerald-600 text-white text-center px-4 py-2.5 rounded-xl text-sm font-medium transition shadow-sm hover:shadow-md">
                                    📅 Book Appointment
                                </a>
                                <button onclick="viewDoctorProfile({{ $doctor->id }})" 
                                        class="px-4 py-2.5 border-2 border-gray-200 text-gray-600 hover:border-emerald-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl text-sm font-medium transition">
                                    📋 Profile
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- ========================================= -->
            <!-- PAGINATION -->
            <!-- ========================================= -->
            @if($doctors->hasPages())
                <div class="mt-8 bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
                    {{ $doctors->links() }}
                </div>
            @endif

        @else
            <!-- ========================================= -->
            <!-- EMPTY STATE -->
            <!-- ========================================= -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-16 text-center">
                <div class="w-24 h-24 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-4 text-5xl">
                    👨‍⚕️
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">No Doctors Found</h3>
                <p class="text-gray-500 max-w-md mx-auto mb-6">
                    No doctors are currently available at {{ $hospital->name }}. 
                    Please check back later or try another hospital.
                </p>
                <a href="{{ route('hospitals') }}" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-xl font-medium transition shadow-sm hover:shadow-md">
                    ← Back to Hospitals
                </a>
            </div>
        @endif

        <!-- ========================================= -->
        <!-- STATISTICS SECTION -->
        <!-- ========================================= -->
        @if($doctors->count() > 0)
            <div class="mt-8 grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center hover:shadow-md transition">
                    <div class="text-2xl font-bold text-emerald-600">{{ $doctors->total() }}</div>
                    <p class="text-xs text-gray-500 font-medium mt-1">Total Doctors</p>
                    <div class="w-full h-0.5 bg-emerald-100 mt-2"></div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center hover:shadow-md transition">
                    <div class="text-2xl font-bold text-blue-600">
                        {{ $doctors->where('experience', '>=', 10)->count() }}
                    </div>
                    <p class="text-xs text-gray-500 font-medium mt-1">10+ Years Experience</p>
                    <div class="w-full h-0.5 bg-blue-100 mt-2"></div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center hover:shadow-md transition">
                    <div class="text-2xl font-bold text-purple-600">
                        {{ $doctors->where('experience', '>=', 5)->where('experience', '<', 10)->count() }}
                    </div>
                    <p class="text-xs text-gray-500 font-medium mt-1">5-10 Years Experience</p>
                    <div class="w-full h-0.5 bg-purple-100 mt-2"></div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center hover:shadow-md transition">
                    <div class="text-2xl font-bold text-amber-600">
                        {{ $doctors->where('experience', '<', 5)->count() }}
                    </div>
                    <p class="text-xs text-gray-500 font-medium mt-1">Less Than 5 Years</p>
                    <div class="w-full h-0.5 bg-amber-100 mt-2"></div>
                </div>
            </div>
        @endif

        <!-- ========================================= -->
        <!-- QUICK ACTION BUTTONS -->
        <!-- ========================================= -->
       

        <!-- ========================================= -->
        <!-- FOOTER -->
        <!-- ========================================= -->
        <div class="mt-10 text-center">
            <p class="text-xs text-gray-400">🩺 MedAware — Your Health Companion</p>
        </div>
    </div>
</div>

<script>
function viewDoctorProfile(doctorId) {
    // You can implement doctor profile modal or redirect
    alert('Doctor profile view coming soon! ID: ' + doctorId);
}
</script>
@endsection

@push('styles')
<style>
    /* Pagination Styling */
    .pagination {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.375rem;
    }
    .pagination .page-item {
        list-style: none;
    }
    .pagination .page-link {
        padding: 0.5rem 1rem;
        border-radius: 0.75rem;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.2s;
        border: 1px solid #e5e7eb;
        background: white;
        color: #374151;
    }
    .pagination .page-link:hover {
        background: #ecfdf5;
        border-color: #6ee7b7;
        color: #059669;
        transform: translateY(-1px);
    }
    .pagination .active .page-link {
        background: linear-gradient(to right, #059669, #10b981);
        color: white;
        border-color: #059669;
        box-shadow: 0 4px 6px -1px rgba(5, 150, 105, 0.2);
    }
    .pagination .active .page-link:hover {
        background: #047857;
        transform: translateY(-1px);
    }
    .pagination .disabled .page-link {
        opacity: 0.5;
        cursor: not-allowed;
    }
    .pagination .disabled .page-link:hover {
        background: white;
        border-color: #e5e7eb;
        color: #374151;
        transform: none;
    }

    /* Smooth animations */
    .transition-all {
        transition-property: all;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 300ms;
    }

    /* Hover card effects */
    .group:hover .group-hover\:scale-110 {
        transform: scale(1.1);
    }

    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }
    ::-webkit-scrollbar-thumb {
        background: #c1c7cd;
        border-radius: 3px;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: #a0a7ae;
    }
</style>
@endpush