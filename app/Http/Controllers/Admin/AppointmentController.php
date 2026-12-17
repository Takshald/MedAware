<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\User;
use App\Models\Hospital;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(['user', 'hospital']);

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('hospital', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $appointments = $query->latest()->paginate(10);
        
        // Fetch users and hospitals for the Add/Edit dropdowns
        $users = User::orderBy('name')->get();
        $hospitals = Hospital::orderBy('name')->get();
        
        return view('admin.appointments.index', compact('appointments', 'users', 'hospitals'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'hospital_id' => 'required|exists:hospitals,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        // Combine date and time for database storage (adjust based on your exact DB setup)
        $dateTime = $request->appointment_date . ' ' . $request->appointment_time;

        Appointment::create([
            'user_id' => $request->user_id,
            'hospital_id' => $request->hospital_id,
            'appointment_date' => $dateTime,
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

        return redirect()->route('admin.appointments.index')->with('success', 'Appointment booked successfully.');
    }

    public function update(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'hospital_id' => 'required|exists:hospitals,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        $dateTime = $request->appointment_date . ' ' . $request->appointment_time;

        $appointment->update([
            'user_id' => $request->user_id,
            'hospital_id' => $request->hospital_id,
            'appointment_date' => $dateTime,
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

        return redirect()->route('admin.appointments.index')->with('success', 'Appointment updated successfully.');
    }

    public function destroy($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();

        return redirect()->route('admin.appointments.index')->with('success', 'Appointment deleted successfully.');
    }
}