@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-emerald-50/50 via-white to-cyan-50/50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">

        <!-- ========================================= -->
        <!-- PAGE HEADER -->
        <!-- ========================================= -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">
                📅 Book Appointment
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Schedule your appointment with trusted healthcare professionals
            </p>
        </div>

        <!-- ========================================= -->
        <!-- ALERT MESSAGES -->
        <!-- ========================================= -->
        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-lg flex items-center gap-3">
                <span class="text-xl">✅</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg flex items-center gap-3">
                <span class="text-xl">❌</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg">
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- ========================================= -->
        <!-- MAIN CONTENT - TWO COLUMN LAYOUT -->
        <!-- ========================================= -->
        <div class="grid lg:grid-cols-3 gap-6">

            <!-- ========================================= -->
            <!-- LEFT COLUMN - BOOKING FORM (2/3) -->
            <!-- ========================================= -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                        <span class="text-2xl">📋</span> Schedule New Appointment
                    </h2>

                    <form action="{{ route('appointments.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- DISEASE SELECTION -->
                        <div>
                            <label for="disease" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Disease / Condition <span class="text-red-500">*</span>
                            </label>
                            <select id="disease" name="disease_id" required
                                class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition @error('disease_id') border-red-500 @enderror">
                                <option value="">Select Disease / Condition</option>
                                @foreach($diseases ?? [] as $disease)
                                    <option value="{{ $disease->id }}" {{ old('disease_id') == $disease->id ? 'selected' : '' }}>
                                        {{ $disease->name }}
                                        @if(isset($disease->specialization))
                                            ({{ $disease->specialization }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-xs text-gray-400">Select your condition to find the right specialist</p>
                        </div>

                        <!-- HOSPITAL SELECTION -->
                        <div>
                            <label for="hospital" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Hospital <span class="text-red-500">*</span>
                            </label>
                            <select id="hospital" name="hospital_id" required
                                class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition @error('hospital_id') border-red-500 @enderror">
                                <option value="">Select Hospital</option>
                                @foreach($hospitals as $hospital)
                                    <option value="{{ $hospital->id }}" {{ old('hospital_id') == $hospital->id ? 'selected' : '' }}>
                                        {{ $hospital->name }} - {{ $hospital->city ?? 'Location' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- DOCTOR SELECTION -->
                        <div>
                            <label for="doctor" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Doctor <span class="text-red-500">*</span>
                            </label>
                            <select id="doctor" name="doctor_id" required
                                class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition @error('doctor_id') border-red-500 @enderror">
                                <option value="">Select Doctor</option>
                                @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}" data-specialization="{{ $doctor->specialization }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                        Dr. {{ $doctor->name }} - {{ $doctor->specialization }}
                                        ({{ $doctor->experience ?? 0 }} yrs)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- DATE & TIME -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="appointment_date" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                    Date <span class="text-red-500">*</span>
                                </label>
                                <input type="date" id="appointment_date" name="appointment_date" value="{{ old('appointment_date') }}" required min="{{ date('Y-m-d') }}"
                                    class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition @error('appointment_date') border-red-500 @enderror">
                            </div>

                            <div>
                                <label for="appointment_time" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                    Time <span class="text-red-500">*</span>
                                </label>
                                <input type="time" id="appointment_time" name="appointment_time" value="{{ old('appointment_time') }}" required
                                    class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition @error('appointment_time') border-red-500 @enderror">
                            </div>
                        </div>

                        <!-- REASON -->
                        <div>
                            <label for="reason" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Reason for Visit <span class="text-red-500">*</span>
                            </label>
                            <textarea id="reason" name="reason" rows="3" required placeholder="Briefly describe your symptoms or reason for visit..."
                                class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition resize-none @error('reason') border-red-500 @enderror">{{ old('reason') }}</textarea>
                        </div>

                        <!-- SUBMIT -->
                        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 rounded-lg transition shadow-sm hover:shadow-md">
                            📅 Book Appointment
                        </button>
                    </form>
                </div>
            </div>

            <!-- ========================================= -->
            <!-- RIGHT COLUMN - SIDEBAR (1/3) -->
            <!-- ========================================= -->
            <div class="space-y-4">
                <!-- Specialist Recommendation -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2 text-sm">
                        <span class="text-xl">👨‍⚕️</span> Specialist Finder
                    </h3>
                    <div id="specialist-info" class="mt-3 text-sm text-gray-600">
                        <p>Select a disease to see recommended specialists.</p>
                        <div class="mt-3 p-3 bg-purple-50 rounded-lg border border-purple-100 hidden" id="specialist-recommendation">
                            <p class="font-semibold text-purple-700 text-sm">Recommended Specialist:</p>
                            <p id="specialist-name" class="text-gray-800 font-medium mt-1"></p>
                        </div>
                    </div>
                </div>

                <!-- Quick Tips -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2 text-sm">
                        <span class="text-xl">💡</span> Quick Tips
                    </h3>
                    <ul class="mt-3 space-y-2 text-sm text-gray-600">
                        <li class="flex items-start gap-2">✓ Arrive 15 minutes early</li>
                        <li class="flex items-start gap-2">✓ Bring ID and insurance card</li>
                        <li class="flex items-start gap-2">✓ List your current medications</li>
                        <li class="flex items-start gap-2">✓ Write down your symptoms</li>
                    </ul>
                </div>

                <!-- Help -->
                <div class="bg-gradient-to-br from-emerald-50 to-cyan-50 rounded-2xl p-5 border border-emerald-100">
                    <div class="flex items-start gap-3">
                        <span class="text-2xl">🆘</span>
                        <div>
                            <h4 class="font-bold text-gray-800 text-sm">Need Help?</h4>
                            <p class="text-xs text-gray-600 mt-1">Contact our support team for assistance.</p>
                            <a href="#" class="inline-block mt-2 text-xs text-emerald-600 hover:text-emerald-700 font-semibold">
                                Contact Support →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================= -->
        <!-- MY APPOINTMENTS SECTION -->
        <!-- ========================================= -->
        <div class="mt-10">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">My Appointments</h2>
                    <p class="text-xs text-gray-500">View and manage your upcoming appointments</p>
                </div>
                <span class="text-xs bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full font-medium">
                    {{ $appointments->count() }} Total
                </span>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Hospital</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Doctor</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Date</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Time</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Status</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($appointments as $appointment)
                                <tr class="border-t border-gray-100 hover:bg-gray-50/50 transition">
                                    <td class="px-4 py-3 text-gray-800">
                                        {{ $appointment->hospital->name ?? 'N/A' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-gray-800">
                                            Dr. {{ $appointment->doctor->name ?? 'N/A' }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ $appointment->doctor->specialization ?? '' }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">
                                        {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">
                                        {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                                    </td>
                                    <td class="px-4 py-3">
                                        @php
    $statusKey = strtolower($appointment->status);
    $statusColors = [
        'pending' => 'bg-yellow-100 text-yellow-700',
        'approved' => 'bg-blue-100 text-blue-700', // Add this
        'confirmed' => 'bg-blue-100 text-blue-700',
        'completed' => 'bg-green-100 text-green-700',
        'cancelled' => 'bg-red-100 text-red-700',
    ];
    $color = $statusColors[$statusKey] ?? 'bg-gray-100 text-gray-700';
@endphp
                                        <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $color }}">
                                            {{ ucfirst($statusKey) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        {{-- Only show Cancel button if it's NOT completed (expired) and NOT already cancelled --}}
                                        @if(!in_array($statusKey, ['cancelled', 'completed']))
                                            <form action="{{ route('appointments.destroy', $appointment->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button onclick="return confirm('Cancel this appointment?')" class="text-red-600 hover:text-red-700 text-xs font-medium hover:underline">
                                                    Cancel
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-gray-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-10 text-center text-gray-500">
                                        <div class="text-4xl mb-2">📋</div>
                                        <p class="font-medium">No Appointments Found</p>
                                        <p class="text-xs mt-1">Book your first appointment using the form above</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const diseaseSelect = document.getElementById('disease');
    const hospitalSelect = document.getElementById('hospital');
    const doctorSelect = document.getElementById('doctor');
    const specialistInfo = document.getElementById('specialist-recommendation');
    const specialistName = document.getElementById('specialist-name');

    const diseaseSpecialistMap = @json($diseaseSpecialistMap ?? []);
    const allDoctors = @json($doctors);

    // =========================================
    // DISEASE SELECTION
    // =========================================
    diseaseSelect.addEventListener('change', function() {
        const diseaseId = this.value;
        const hospitalId = hospitalSelect.value;
        
        doctorSelect.innerHTML = '<option value="">Select Doctor</option>';

        if (diseaseId && diseaseSpecialistMap[diseaseId]) {
            const specialist = diseaseSpecialistMap[diseaseId];
            specialistInfo.classList.remove('hidden');
            specialistName.textContent = specialist;

            const filtered = allDoctors.filter(d => 
                d.specialization.toLowerCase().includes(specialist.toLowerCase()) ||
                d.specialization.toLowerCase().includes('general')
            );

            if (hospitalId) {
                const hospitalFiltered = filtered.filter(d => d.hospital_id == hospitalId);
                populateDoctors(hospitalFiltered.length ? hospitalFiltered : filtered);
            } else {
                populateDoctors(filtered);
            }
        } else {
            specialistInfo.classList.add('hidden');
            populateDoctors(allDoctors);
        }
    });

    // =========================================
    // HOSPITAL SELECTION
    // =========================================
    hospitalSelect.addEventListener('change', function() {
        const hospitalId = this.value;
        const diseaseId = diseaseSelect.value;

        doctorSelect.innerHTML = '<option value="">Select Doctor</option>';

        let filtered = allDoctors;
        if (hospitalId) {
            filtered = allDoctors.filter(d => d.hospital_id == hospitalId);
        }

        if (diseaseId && diseaseSpecialistMap[diseaseId]) {
            const specialist = diseaseSpecialistMap[diseaseId];
            filtered = filtered.filter(d => 
                d.specialization.toLowerCase().includes(specialist.toLowerCase()) ||
                d.specialization.toLowerCase().includes('general')
            );
        }

        populateDoctors(filtered);
    });

    // =========================================
    // HELPER FUNCTION
    // =========================================
    function populateDoctors(doctors) {
        if (doctors.length === 0) {
            doctorSelect.innerHTML = '<option value="">No Doctors Found</option>';
            return;
        }

        doctors.forEach(function(doctor) {
            const option = document.createElement('option');
            option.value = doctor.id;
            option.textContent = `Dr. ${doctor.name} - ${doctor.specialization} (${doctor.experience || 0} yrs)`;
            doctorSelect.appendChild(option);
        });
    }

    // =========================================
    // INITIAL LOAD
    // =========================================
    if (diseaseSelect.value) {
        diseaseSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endsection