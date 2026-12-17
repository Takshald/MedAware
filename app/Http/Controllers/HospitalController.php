<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use App\Models\Doctor;
use Illuminate\Http\Request;

class HospitalController extends Controller
{
    public function index(Request $request)
    {
        $query = Hospital::query();
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('address', 'LIKE', "%{$search}%")
                  ->orWhere('city', 'LIKE', "%{$search}%");
            });
        }
        
        $hospitals = $query->paginate(9);
        
        return view('hospitals', compact('hospitals'));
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

    public function show($id)
    {
        $hospital = Hospital::findOrFail($id);
        return view('hospital-detail', compact('hospital'));
    }
}