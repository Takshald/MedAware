@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-emerald-50/50 via-white to-cyan-50/50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">

        <!-- ========================================= -->
        <!-- PAGE HEADER -->
        <!-- ========================================= -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">
                🏥 Nearby Hospitals
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Find healthcare facilities near you
            </p>
        </div>

        <!-- ========================================= -->
        <!-- SEARCH SECTION -->
        <!-- ========================================= -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-6">
            <form method="GET" action="{{ route('hospitals') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1 relative">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search by name, location, or specialty..."
                        class="w-full pl-4 pr-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition"
                    >
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition">
                        Search
                    </button>
                    @if(request('search'))
                        <a href="{{ route('hospitals') }}" class="border border-gray-300 hover:bg-gray-50 text-gray-600 px-6 py-2.5 rounded-lg text-sm font-medium transition">
                            Clear
                        </a>
                    @endif
                </div>
            </form>

            @if(request('search'))
                <div class="mt-3 text-sm text-gray-600">
                    Found <span class="font-semibold">{{ $hospitals->total() }}</span> hospital{{ $hospitals->total() > 1 ? 's' : '' }}
                    for "<span class="font-semibold">{{ request('search') }}</span>"
                </div>
            @endif
        </div>

        <!-- ========================================= -->
        <!-- HOSPITALS GRID -->
        <!-- ========================================= -->
        @if($hospitals->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($hospitals as $hospital)
                    @php
                        // Calculate distance if coordinates available
                        $distance = 'N/A';
                        if($hospital->latitude && $hospital->longitude && auth()->user()->latitude && auth()->user()->longitude) {
                            $lat1 = auth()->user()->latitude;
                            $lon1 = auth()->user()->longitude;
                            $lat2 = $hospital->latitude;
                            $lon2 = $hospital->longitude;
                            
                            $earthRadius = 6371;
                            $dLat = deg2rad($lat2 - $lat1);
                            $dLon = deg2rad($lon2 - $lon1);
                            $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
                            $c = 2 * atan2(sqrt($a), sqrt(1-$a));
                            $distance = round($earthRadius * $c, 1);
                        }
                    @endphp
                    
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition overflow-hidden">
                        <!-- Hospital Card -->
                        <div class="p-4">
                            <!-- Name & Distance -->
                            <div class="flex justify-between items-start">
                                <h2 class="text-lg font-bold text-gray-800">{{ $hospital->name }}</h2>
                                <span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-1 rounded-full whitespace-nowrap ml-2">
                                    🚶 {{ $distance !== 'N/A' ? $distance . ' km' : 'N/A' }}
                                </span>
                            </div>

                            <!-- Address -->
                            <div class="mt-2 text-sm text-gray-600 flex items-start gap-1.5">
                                <span class="text-emerald-500">📍</span>
                                <span>{{ $hospital->address ?? 'Address not available' }}</span>
                            </div>

                            <!-- City -->
                            @if($hospital->city)
                                <div class="mt-0.5 text-sm text-gray-500 pl-5">
                                    {{ $hospital->city }}
                                </div>
                            @endif

                            <!-- Phone -->
                            @if($hospital->phone)
                                <div class="mt-1.5 text-sm text-gray-600 flex items-center gap-1.5">
                                    <span class="text-emerald-500">📞</span>
                                    <span>{{ $hospital->phone }}</span>
                                </div>
                            @endif

                            <!-- Bed Availability -->
                            <div class="mt-3 grid grid-cols-2 gap-2">
                                <div class="bg-emerald-50 rounded-lg p-2 text-center">
                                    <p class="text-xs text-gray-500">ICU Beds</p>
                                    <p class="text-lg font-bold text-emerald-600">{{ $hospital->icu_beds ?? 0 }}</p>
                                    <p class="text-xs {{ ($hospital->icu_beds ?? 0) > 0 ? 'text-emerald-500' : 'text-red-500' }}">
                                        {{ ($hospital->icu_beds ?? 0) > 0 ? 'Available' : 'Full' }}
                                    </p>
                                </div>
                                <div class="bg-blue-50 rounded-lg p-2 text-center">
                                    <p class="text-xs text-gray-500">General Beds</p>
                                    <p class="text-lg font-bold text-blue-600">{{ $hospital->general_beds ?? 0 }}</p>
                                    <p class="text-xs {{ ($hospital->general_beds ?? 0) > 0 ? 'text-blue-500' : 'text-red-500' }}">
                                        {{ ($hospital->general_beds ?? 0) > 0 ? 'Available' : 'Full' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="mt-4 flex gap-2">
                                <a href="{{ route('appointments') }}?hospital_id={{ $hospital->id }}" 
                                   class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white text-center px-3 py-2 rounded-lg text-sm font-medium transition">
                                    Book Appointment
                                </a>
                                <a href="{{ route('doctors.byHospital', $hospital->id) }}" 
                                   class="flex-1 border border-emerald-600 text-emerald-600 hover:bg-emerald-600 hover:text-white text-center px-3 py-2 rounded-lg text-sm font-medium transition">
                                    View Doctors
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- ========================================= -->
            <!-- PAGINATION -->
            <!-- ========================================= -->
            @if($hospitals->hasPages())
                <div class="mt-8">
                    {{ $hospitals->appends(request()->query())->links() }}
                </div>
            @endif

        @else
            <!-- ========================================= -->
            <!-- EMPTY STATE -->
            <!-- ========================================= -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                <div class="text-5xl mb-4">🏥</div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">No Hospitals Found</h3>
                <p class="text-gray-500 mb-6">Try adjusting your search terms</p>
                <a href="{{ route('hospitals') }}" class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-lg font-medium transition">
                    Clear Search
                </a>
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
        border-radius: 0.5rem;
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
    }
    .pagination .active .page-link {
        background: #059669;
        color: white;
        border-color: #059669;
    }
    .pagination .active .page-link:hover {
        background: #047857;
    }
    .pagination .disabled .page-link {
        opacity: 0.5;
        cursor: not-allowed;
    }
    .pagination .disabled .page-link:hover {
        background: white;
        border-color: #e5e7eb;
        color: #374151;
    }
</style>
@endpush