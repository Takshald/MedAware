<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\Disease;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Exception; // Added for safe try/catch

class AppointmentController extends Controller
{
    public function index()
    {
        $doctors = Doctor::all();
        $hospitals = Hospital::all();
        $diseases = Disease::orderBy('name')->get();
        
        // =============================================
        // AUTO-EXPIRE LOGIC (BULLETPROOF)
        // =============================================
        $activeAppointments = Appointment::where('user_id', auth()->id())
            ->whereIn('status', ['Pending', 'Approved'])
            ->get();

        foreach ($activeAppointments as $apt) {
            
            // Ensure date and time are not null
            if (!empty($apt->appointment_date) && !empty($apt->appointment_time)) {
                
                try {
                    // Parse the date and time separately to avoid formatting errors
                    $datePart = Carbon::parse($apt->appointment_date);
                    $timePart = Carbon::parse($apt->appointment_time);
                    
                    // Combine them into one Carbon instance
                    $appointmentDateTime = $datePart->copy()->setTime(
                        $timePart->hour, 
                        $timePart->minute, 
                        $timePart->second
                    );
                    
                    if ($appointmentDateTime->isPast()) {
                        $apt->update(['status' => 'Completed']);
                    }
                } catch (Exception $e) {
                    // If parsing fails for any reason, just skip this appointment
                    continue;
                }
            }
        }
        // =============================================

        // Fetch the newly updated appointments list
        $appointments = Appointment::where('user_id', auth()->id())
            ->with(['doctor', 'hospital', 'disease'])
            ->latest()
            ->get();

        // Create disease-specialist mapping
        $diseaseSpecialistMap = [];
        foreach ($diseases as $disease) {
            if ($disease->specialization) {
                $diseaseSpecialistMap[$disease->id] = $disease->specialization;
            }
        }

        return view('appointments', compact(
            'doctors',
            'hospitals',
            'diseases',
            'appointments',
            'diseaseSpecialistMap'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'disease_id' => 'required|exists:diseases,id',
            'doctor_id' => 'required|exists:doctors,id',
            'hospital_id' => 'required|exists:hospitals,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'reason' => 'required|string|min:10'
        ]);

        Appointment::create([
            'user_id' => auth()->id(),
            'disease_id' => $request->disease_id,
            'doctor_id' => $request->doctor_id,
            'hospital_id' => $request->hospital_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'reason' => $request->reason,
            'status' => 'Pending'
        ]);

        return redirect()->back()
            ->with('success', 'Appointment Booked Successfully!');
    }

    public function destroy(Appointment $appointment)
    {
        if ($appointment->user_id !== auth()->id()) {
            return back()->with('error', 'Unauthorized action.');
        }

        $appointment->update(['status' => 'Cancelled']);

        return back()
            ->with('success', 'Appointment Cancelled Successfully');
    }

    // =============================================
    // GET DOCTORS BY HOSPITAL (ADD THIS METHOD)
    // =============================================
    public function getDoctorsByHospital($hospitalId)
    {
        $hospital = Hospital::findOrFail($hospitalId);
        $doctors = Doctor::where('hospital_id', $hospitalId)
            ->orderBy('name')
            ->paginate(10);
        
        return view('doctors', compact('hospital', 'doctors'));
    }

    // =============================================
    // GET DOCTORS BY HOSPITAL (AJAX - for dropdown)
    // =============================================
    public function getDoctors($hospitalId)
    {
        $doctors = Doctor::where('hospital_id', $hospitalId)
            ->select('id', 'name', 'specialization', 'experience')
            ->get();

        return response()->json($doctors);
    }

    // =============================================
    // GET DOCTORS BY DISEASE SPECIALIZATION
    // =============================================
    public function getDoctorsByDisease($diseaseId)
    {
        $disease = Disease::findOrFail($diseaseId);
        
        $doctors = Doctor::where('specialization', 'LIKE', "%{$disease->specialization}%")
            ->with('hospital')
            ->select('id', 'name', 'specialization', 'hospital_id', 'experience')
            ->orderBy('name')
            ->get();

        return response()->json($doctors);
    }
}