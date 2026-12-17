@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-emerald-50/50 via-white to-cyan-50/50 py-6 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">

        {{-- Welcome Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100/80 p-5 mb-6 backdrop-blur-sm">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                        <span>👋</span> Welcome, {{ Auth::user()->name }}
                    </h1>
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-1 mt-1.5 text-sm text-gray-500">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            {{ now()->format('l, F j, Y') }}
                        </span>
                        <span class="flex items-center gap-1.5 bg-emerald-50 text-emerald-700 px-2.5 py-0.5 rounded-full text-xs font-medium">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                            </span>
                            Season: <span class="font-semibold" id="currentSeasonDisplay">{{ $seasonLabels[$currentSeason] ?? 'General' }}</span>
                        </span>
                    </div>
                </div>
                <a href="{{ route('profile.edit') }}" 
                   class="inline-flex items-center px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition-all shadow-sm hover:shadow-md">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Edit Profile
                </a>
            </div>
        </div>

        {{-- Stats Grid --}}
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 md:gap-5 mb-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 transition-all hover:shadow-md hover:border-emerald-100">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-500">Appointments</span>
                    <span class="text-2xl">📅</span>
                </div>
                <p class="text-3xl font-bold text-gray-800 mt-1.5">{{ $appointmentsCount ?? 0 }}</p>
                <p class="text-xs text-gray-400 mt-0.5">Total scheduled</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 transition-all hover:shadow-md hover:border-emerald-100">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-500">Health Score</span>
                    <span class="text-2xl">💚</span>
                </div>
                <p class="text-3xl font-bold text-emerald-600 mt-1.5">{{ $healthScore ?? 85 }}%</p>
                <div class="w-full bg-gray-100 rounded-full h-2 mt-2 overflow-hidden">
                    <div class="bg-emerald-500 h-2 rounded-full transition-all duration-700 ease-out" style="width: {{ $healthScore ?? 85 }}%;"></div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 transition-all hover:shadow-md hover:border-emerald-100">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-500">Hospitals</span>
                    <span class="text-2xl">🏥</span>
                </div>
                <p class="text-3xl font-bold text-gray-800 mt-1.5">{{ $hospitalCount ?? 0 }}</p>
                <p class="text-xs text-gray-400 mt-0.5">Nearby network</p>
            </div>
        </div>

        {{-- Disease Awareness Library --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100/80 p-5 mb-6">
            <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2.5">
                        <span>🦠</span> Disease Awareness 
                        <span class="text-sm font-normal text-gray-400 ml-1" id="diseaseCountMessage">Loading...</span>
                    </h2>
                </div>
                <div class="flex flex-wrap gap-1.5" id="categoryButtons">
                    <button onclick="filterDiseases('all')" class="category-btn px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-medium hover:bg-emerald-700 transition-all">📋 All</button>
                    @foreach($categories as $category)
                        <button onclick="filterDiseases('{{ $category }}')" class="category-btn px-3 py-1.5 rounded-lg bg-gray-100 text-gray-700 text-xs font-medium hover:bg-gray-200 transition-all">
                            {{ ucfirst($category) }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Season Filter --}}
            <div class="flex flex-wrap items-center gap-2 mb-4 pb-3 border-b border-gray-100">
                <span class="text-xs font-medium text-gray-400 uppercase tracking-wider mr-1">Season:</span>
                <button onclick="filterBySeason('all', this)" class="season-btn px-3.5 py-1.5 rounded-lg bg-gray-100 text-gray-700 text-xs font-medium hover:bg-gray-200 transition-all" data-season="all">All</button>
                <button onclick="filterBySeason('general', this)" class="season-btn px-3.5 py-1.5 rounded-lg bg-gray-100 text-gray-700 text-xs font-medium hover:bg-gray-200 transition-all" data-season="general">📋 General</button>
                <button onclick="filterBySeason('winter', this)" class="season-btn px-3.5 py-1.5 rounded-lg bg-gray-100 text-gray-700 text-xs font-medium hover:bg-gray-200 transition-all" data-season="winter">❄️ Winter</button>
                <button onclick="filterBySeason('summer', this)" class="season-btn px-3.5 py-1.5 rounded-lg bg-gray-100 text-gray-700 text-xs font-medium hover:bg-gray-200 transition-all" data-season="summer">☀️ Summer</button>
                <button onclick="filterBySeason('monsoon', this)" class="season-btn px-3.5 py-1.5 rounded-lg bg-gray-100 text-gray-700 text-xs font-medium hover:bg-gray-200 transition-all" data-season="monsoon">🌧️ Monsoon</button>
                <button onclick="filterBySeason('post-monsoon', this)" class="season-btn px-3.5 py-1.5 rounded-lg bg-gray-100 text-gray-700 text-xs font-medium hover:bg-gray-200 transition-all" data-season="post-monsoon">🌤️ Post-Monsoon</button>
            </div>

            {{-- Search Bar --}}
            <div class="mb-4">
                <input type="text" 
                       id="searchInput" 
                       placeholder="🔍 Search diseases by name, symptoms, or category..." 
                       class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition">
            </div>

            {{-- Disease Cards Grid --}}
            <div id="diseaseCards" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <div class="col-span-full text-center py-8">
                    <div class="text-4xl mb-2">⏳</div>
                    <p class="text-gray-500">Loading diseases...</p>
                </div>
            </div>

            {{-- Show More Button --}}
            <div id="showMoreContainer" class="text-center mt-5 hidden">
                <button onclick="showAllDiseases()" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-all shadow-sm text-sm font-medium">
                    Show All Diseases
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Disease Popup Modal --}}
<div id="diseasePopup" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden items-center justify-center z-50 p-4 transition-opacity duration-300">
    <div class="bg-white rounded-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-white/20 animate-fade-up">
        <div class="sticky top-0 bg-white/95 backdrop-blur-sm border-b border-gray-100 px-6 py-4 flex justify-between items-center z-10">
            <h2 id="popupTitle" class="text-2xl font-bold text-gray-800">Disease Name</h2>
            <button onclick="closeDiseasePopup()" class="text-gray-400 hover:text-gray-600 transition-colors p-1 rounded-full hover:bg-gray-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="p-6 space-y-5">
            {{-- Badges --}}
            <div class="flex flex-wrap gap-2">
                <span id="popupSeason" class="inline-block px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700"></span>
                <span id="popupCategory" class="inline-block px-3 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700"></span>
                <span id="popupSeverity" class="inline-block px-3 py-1 rounded-full text-xs font-medium"></span>
            </div>

            {{-- Description --}}
            <div>
                <h4 class="font-semibold text-gray-700 flex items-center gap-2 text-sm uppercase tracking-wider">📝 Description</h4>
                <p id="popupDescription" class="text-gray-600 mt-1.5 leading-relaxed"></p>
            </div>

            {{-- Serious Warning --}}
            <div id="seriousWarning" class="hidden bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                <div class="flex items-start gap-3">
                    <span class="text-xl">⚠️</span>
                    <div>
                        <p class="text-sm font-bold text-red-800">SERIOUS CONDITION</p>
                        <p id="seriousMessage" class="text-sm text-red-700 mt-0.5"></p>
                    </div>
                </div>
            </div>

            {{-- Symptoms --}}
            <div>
                <h4 class="font-semibold text-gray-700 flex items-center gap-2 text-sm uppercase tracking-wider">🩺 Symptoms</h4>
                <ul id="popupSymptoms" class="list-disc list-inside text-gray-600 mt-1.5 space-y-0.5"></ul>
            </div>

            {{-- Precautions --}}
            <div>
                <h4 class="font-semibold text-gray-700 flex items-center gap-2 text-sm uppercase tracking-wider">🛡️ Precautions</h4>
                <ul id="popupPrecautions" class="list-disc list-inside text-gray-600 mt-1.5 space-y-0.5"></ul>
            </div>

            {{-- Medicines --}}
            <div>
                <h4 class="font-semibold text-gray-700 flex items-center gap-2 text-sm uppercase tracking-wider">💊 Medicines</h4>
                <ul id="popupMedicines" class="list-disc list-inside text-gray-600 mt-1.5 space-y-0.5"></ul>
            </div>

            {{-- Doctor Advice --}}
            <div>
                <h4 class="font-semibold text-gray-700 flex items-center gap-2 text-sm uppercase tracking-wider">🏥 When to See a Doctor</h4>
                <p id="popupDoctorAdvice" class="text-gray-600 mt-1.5 leading-relaxed"></p>
            </div>

            {{-- Urgent Care --}}
            <div id="urgentDoctorAdvice" class="hidden bg-red-600 text-white p-4 rounded-lg">
                <div class="flex items-center gap-3">
                    <span class="text-2xl">🚨</span>
                    <div>
                        <p class="font-bold">CONSULT A DOCTOR IMMEDIATELY</p>
                        <p class="text-sm opacity-90">This condition requires urgent medical attention.</p>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="border-t border-gray-100 pt-5 flex flex-wrap gap-3">
                <button onclick="closeDiseasePopup()" class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all text-sm font-medium flex-1 sm:flex-none">
                    Close
                </button>
                <button onclick="closeDiseasePopup(); window.location.href='{{ route('appointments') }}'" 
                        class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-all shadow-sm text-sm font-medium flex-1 sm:flex-none">
                    Book Appointment
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// ============================================================
// STATE MANAGEMENT
// ============================================================
const state = {
    diseases: [],
    currentCategory: 'all',
    currentSeason: '{{ $currentSeason }}',
    showAll: false,
    isLoading: false,
    error: null
};

// ============================================================
// FETCH DISEASES FROM DATABASE
// ============================================================
async function fetchDiseases() {
    if (state.isLoading) return;
    state.isLoading = true;
    
    try {
        console.log('🦠 Fetching diseases from database...');
        const response = await fetch('/diseases');
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        console.log('📊 API Response:', data);
        
        if (data.success) {
            state.diseases = data.data;
            console.log(`✅ Loaded ${state.diseases.length} diseases from database`);
            return state.diseases;
        } else {
            throw new Error(data.message || 'Failed to fetch diseases');
        }
    } catch (error) {
        console.error('❌ Error fetching diseases:', error);
        state.error = error.message;
        return [];
    } finally {
        state.isLoading = false;
    }
}

// ============================================================
// RENDER DISEASES
// ============================================================
function renderDiseases(filtered, showAllFlag = false) {
    const container = document.getElementById('diseaseCards');
    const showMoreBtn = document.getElementById('showMoreContainer');
    const countMsg = document.getElementById('diseaseCountMessage');

    if (!container) return;

    if (state.error) {
        container.innerHTML = `
            <div class="col-span-full text-center py-8">
                <div class="text-5xl mb-3">⚠️</div>
                <p class="text-red-500 font-medium">Error loading diseases</p>
                <p class="text-sm text-gray-400 mt-1">${state.error}</p>
                <button onclick="location.reload()" class="mt-3 px-4 py-1.5 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm">
                    Retry
                </button>
            </div>
        `;
        if (showMoreBtn) showMoreBtn.classList.add('hidden');
        if (countMsg) countMsg.textContent = 'Error loading diseases';
        return;
    }

    if (!filtered || filtered.length === 0) {
        if (state.isLoading) {
            container.innerHTML = `
                <div class="col-span-full text-center py-8">
                    <div class="text-4xl mb-2">⏳</div>
                    <p class="text-gray-500">Loading diseases...</p>
                </div>
            `;
        } else {
            container.innerHTML = `
                <div class="col-span-full text-center py-8">
                    <div class="text-5xl mb-3">📂</div>
                    <p class="text-gray-500">No diseases found.</p>
                    <p class="text-sm text-gray-400 mt-1">Try adjusting your filters.</p>
                </div>
            `;
        }
        if (showMoreBtn) showMoreBtn.classList.add('hidden');
        if (countMsg) countMsg.textContent = 'No diseases found';
        return;
    }

    let display = filtered;
    let showMore = false;
    if (!showAllFlag && filtered.length > 12) {
        display = filtered.slice(0, 12);
        showMore = true;
    }

    if (countMsg) {
        countMsg.textContent = showAllFlag
            ? `Showing all ${filtered.length} diseases`
            : filtered.length > 12
                ? `Showing 12 of ${filtered.length} diseases`
                : `Showing ${filtered.length} diseases`;
    }

    if (showMoreBtn) {
        showMoreBtn.classList.toggle('hidden', !(showMore && !showAllFlag));
    }

    const fragment = document.createDocumentFragment();
    const seasonColor = { 
        winter: 'bg-blue-50 text-blue-700', 
        summer: 'bg-orange-50 text-orange-700', 
        monsoon: 'bg-green-50 text-green-700', 
        'post-monsoon': 'bg-teal-50 text-teal-700',
        general: 'bg-gray-50 text-gray-700' 
    };
    const severityColor = { 
        mild: 'bg-green-50 text-green-700', 
        moderate: 'bg-yellow-50 text-yellow-700', 
        critical: 'bg-red-50 text-red-700' 
    };
    const severityLabel = { 
        mild: '🟢 Mild', 
        moderate: '🟡 Moderate', 
        critical: '🔴 Critical' 
    };

    display.forEach(d => {
        const card = document.createElement('div');
        card.className = 'group bg-white rounded-lg border border-gray-100/80 shadow-sm hover:shadow-md hover:border-emerald-200 transition-all duration-200 cursor-pointer p-4';
        card.onclick = () => openDiseasePopup(d.id);

        const symptoms = d.symptoms ? d.symptoms.split('|').filter(s => s.trim()) : [];
        const hasSymptoms = symptoms.length > 0;

        card.innerHTML = `
            <div class="flex items-start justify-between gap-2">
                <div class="flex-1 min-w-0">
                    <span class="text-2xl">${d.icon || '📋'}</span>
                    <h3 class="font-bold text-gray-800 text-base mt-0.5 truncate">${d.name}</h3>
                    <p class="text-xs text-gray-400 capitalize">${d.season || 'general'}</p>
                </div>
                <div class="flex flex-col items-end gap-0.5 flex-shrink-0">
                    <span class="text-xs px-2 py-0.5 rounded-full ${seasonColor[d.season] || 'bg-gray-50 text-gray-700'} font-medium">${d.season || 'general'}</span>
                    <span class="text-xs px-2 py-0.5 rounded-full ${severityColor[d.severity] || 'bg-gray-50 text-gray-700'} font-medium">${severityLabel[d.severity] || d.severity}</span>
                </div>
            </div>
            <p class="text-gray-500 text-sm mt-2 line-clamp-2">${d.description ? d.description.substring(0, 80) + '...' : 'No description available'}</p>
            <div class="mt-2 flex flex-wrap gap-1">
                <span class="text-xs px-2 py-0.5 bg-gray-100 text-gray-600 rounded-full">${d.category || 'general'}</span>
                ${d.severity === 'critical' ? '<span class="text-xs px-2 py-0.5 bg-red-500 text-white rounded-full">🚨 Urgent</span>' : ''}
                ${hasSymptoms ? '<span class="text-xs px-2 py-0.5 bg-blue-100 text-blue-600 rounded-full">🩺</span>' : ''}
            </div>
        `;
        fragment.appendChild(card);
    });

    container.innerHTML = '';
    container.appendChild(fragment);
}

// ============================================================
// FILTER FUNCTIONS
// ============================================================
function filterDiseases(category) {
    state.currentCategory = category;
    state.showAll = false;
    
    document.querySelectorAll('.category-btn').forEach(btn => {
        btn.classList.remove('bg-emerald-600', 'text-white');
        btn.classList.add('bg-gray-100', 'text-gray-700');
    });
    if (event && event.target) {
        event.target.classList.remove('bg-gray-100', 'text-gray-700');
        event.target.classList.add('bg-emerald-600', 'text-white');
    }
    applyFilters();
}

function filterBySeason(season, btn) {
    state.currentSeason = season;
    state.showAll = false;
    
    document.querySelectorAll('.season-btn').forEach(b => {
        b.classList.remove('bg-emerald-600', 'text-white');
        b.classList.add('bg-gray-100', 'text-gray-700');
    });
    if (btn) {
        btn.classList.remove('bg-gray-100', 'text-gray-700');
        btn.classList.add('bg-emerald-600', 'text-white');
    }
    applyFilters();
}

function applyFilters() {
    if (!state.diseases || state.diseases.length === 0) {
        renderDiseases([], false);
        return;
    }
    
    let filtered = [...state.diseases];
    if (state.currentSeason !== 'all') {
        filtered = filtered.filter(d => d.season === state.currentSeason);
    }
    if (state.currentCategory !== 'all') {
        filtered = filtered.filter(d => d.category === state.currentCategory);
    }
    renderDiseases(filtered, state.showAll);
}

function showAllDiseases() {
    state.showAll = true;
    applyFilters();
}

function filterByCurrentSeason() {
    const season = '{{ $currentSeason }}';
    state.currentSeason = season;
    state.currentCategory = 'all';
    state.showAll = false;
    
    document.querySelectorAll('.season-btn').forEach(b => {
        b.classList.remove('bg-emerald-600', 'text-white');
        b.classList.add('bg-gray-100', 'text-gray-700');
        if (b.dataset.season === state.currentSeason) {
            b.classList.remove('bg-gray-100', 'text-gray-700');
            b.classList.add('bg-emerald-600', 'text-white');
        }
    });
    
    document.querySelectorAll('.category-btn').forEach(b => {
        b.classList.remove('bg-emerald-600', 'text-white');
        b.classList.add('bg-gray-100', 'text-gray-700');
        if (b.textContent.trim() === '📋 All') {
            b.classList.remove('bg-gray-100', 'text-gray-700');
            b.classList.add('bg-emerald-600', 'text-white');
        }
    });
    
    applyFilters();
}

// ============================================================
// SEARCH FUNCTION
// ============================================================
function searchDiseases(query) {
    if (!query || query.trim() === '') {
        applyFilters();
        return;
    }
    
    const searchTerm = query.toLowerCase().trim();
    let filtered = [...state.diseases];
    
    if (state.currentSeason !== 'all') {
        filtered = filtered.filter(d => d.season === state.currentSeason);
    }
    
    if (state.currentCategory !== 'all') {
        filtered = filtered.filter(d => d.category === state.currentCategory);
    }
    
    filtered = filtered.filter(d => 
        d.name.toLowerCase().includes(searchTerm) ||
        (d.description && d.description.toLowerCase().includes(searchTerm)) ||
        (d.category && d.category.toLowerCase().includes(searchTerm)) ||
        (d.symptoms && d.symptoms.toLowerCase().includes(searchTerm)) ||
        (d.specialization && d.specialization.toLowerCase().includes(searchTerm))
    );
    
    renderDiseases(filtered, true);
}

// ============================================================
// POPUP FUNCTIONS
// ============================================================
function openDiseasePopup(id) {
    const d = state.diseases.find(x => x.id === id);
    if (!d) return;

    const popup = document.getElementById('diseasePopup');
    if (!popup) return;

    document.getElementById('popupTitle').textContent = (d.icon || '📋') + ' ' + d.name;
    document.getElementById('popupSeason').textContent = 'Season: ' + (d.season ? d.season.charAt(0).toUpperCase() + d.season.slice(1) : 'General');
    document.getElementById('popupCategory').textContent = d.category || 'General';

    const severityEl = document.getElementById('popupSeverity');
    const severityColor = { mild: 'bg-green-100 text-green-700', moderate: 'bg-yellow-100 text-yellow-700', critical: 'bg-red-100 text-red-700' };
    const severityLabel = { mild: '🟢 Mild', moderate: '🟡 Moderate', critical: '🔴 Critical - Seek Medical Help' };
    severityEl.textContent = severityLabel[d.severity] || d.severity || 'Unknown';
    severityEl.className = `inline-block px-3 py-1 rounded-full text-xs font-medium ${severityColor[d.severity] || 'bg-gray-100 text-gray-700'}`;

    document.getElementById('popupDescription').textContent = d.description || 'No description available.';

    const warn = document.getElementById('seriousWarning');
    const warnMsg = document.getElementById('seriousMessage');
    if (d.severity === 'critical') {
        warn.classList.remove('hidden');
        warnMsg.textContent = 'This is a serious condition that requires immediate medical attention.';
    } else {
        warn.classList.add('hidden');
    }

    const urgent = document.getElementById('urgentDoctorAdvice');
    urgent.classList.toggle('hidden', d.severity !== 'critical');

    const symptomList = document.getElementById('popupSymptoms');
    if (d.symptoms) {
        const symptoms = d.symptoms.split('|').filter(s => s.trim());
        symptomList.innerHTML = symptoms.length ? symptoms.map(x => `<li>${x.trim()}</li>`).join('') : '<li>No symptoms listed</li>';
    } else {
        symptomList.innerHTML = '<li>No symptoms listed</li>';
    }

    const precautionList = document.getElementById('popupPrecautions');
    if (d.precautions) {
        const precautions = d.precautions.split('|').filter(p => p.trim());
        precautionList.innerHTML = precautions.length ? precautions.map(x => `<li>${x.trim()}</li>`).join('') : '<li>No precautions listed</li>';
    } else {
        precautionList.innerHTML = '<li>No precautions listed</li>';
    }

    const medicineList = document.getElementById('popupMedicines');
    if (d.medicines) {
        const medicines = d.medicines.split('|').filter(m => m.trim());
        medicineList.innerHTML = medicines.length ? medicines.map(x => `<li>${x.trim()}</li>`).join('') : '<li>No medicines listed</li>';
    } else {
        medicineList.innerHTML = '<li>No medicines listed</li>';
    }

    document.getElementById('popupDoctorAdvice').textContent = d.doctor_advice || 'Consult a healthcare professional if symptoms persist.';

    popup.classList.remove('hidden');
    popup.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeDiseasePopup() {
    const popup = document.getElementById('diseasePopup');
    if (popup) {
        popup.classList.add('hidden');
        popup.classList.remove('flex');
        document.body.style.overflow = '';
    }
}

// ============================================================
// INITIALIZE
// ============================================================
document.addEventListener('DOMContentLoaded', async function() {
    console.log('🦠 Initializing dashboard...');
    
    const diseases = await fetchDiseases();
    
    if (diseases && diseases.length > 0) {
        const currentSeason = '{{ $currentSeason }}';
        document.querySelectorAll('.season-btn').forEach(b => {
            b.classList.remove('bg-emerald-600', 'text-white');
            b.classList.add('bg-gray-100', 'text-gray-700');
            if (b.dataset.season === currentSeason) {
                b.classList.remove('bg-gray-100', 'text-gray-700');
                b.classList.add('bg-emerald-600', 'text-white');
            }
        });
        
        applyFilters();
        console.log(`✅ Dashboard ready with ${state.diseases.length} diseases`);
    } else {
        console.warn('⚠️ No diseases found or error loading');
        renderDiseases([], false);
    }

    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchDiseases(e.target.value);
            }, 300);
        });
    }

    const popup = document.getElementById('diseasePopup');
    if (popup) {
        popup.addEventListener('click', function(e) {
            if (e.target === this) closeDiseasePopup();
        });
    }
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeDiseasePopup();
    if ((e.ctrlKey && e.key === 'f') || e.key === '/') {
        e.preventDefault();
        const searchInput = document.getElementById('searchInput');
        if (searchInput) { searchInput.focus(); searchInput.select(); }
    }
});

window.filterDiseases = filterDiseases;
window.filterBySeason = filterBySeason;
window.filterByCurrentSeason = filterByCurrentSeason;
window.showAllDiseases = showAllDiseases;
window.searchDiseases = searchDiseases;
window.openDiseasePopup = openDiseasePopup;
window.closeDiseasePopup = closeDiseasePopup;
</script>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
@keyframes fade-up {
    from { opacity:0; transform:translateY(20px) scale(0.98); }
    to { opacity:1; transform:translateY(0) scale(1); }
}
.animate-fade-up {
    animation: fade-up 0.2s ease-out forwards;
}
</style>
@endsection