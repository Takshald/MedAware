<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Disease;
use Illuminate\Http\Request;

class DiseaseController extends Controller
{
    public function index(Request $request)
    {
        $query = Disease::query();

        // Search functionality across important fields
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('specialization', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('symptoms', 'like', "%{$search}%");
        }

        $diseases = $query->latest()->paginate(10);
        
        return view('admin.diseases.index', compact('diseases'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'specialization' => 'nullable|string|max:100',
            'category' => 'nullable|string|max:50',
            'season' => 'nullable|in:winter,summer,monsoon,general',
            'severity' => 'nullable|in:mild,moderate,critical',
            'description' => 'nullable|string',
            'symptoms' => 'nullable|string',
            'precautions' => 'nullable|string',
            'medicines' => 'nullable|string',
            'doctor_advice' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
        ]);

        // Default values for enum if not provided
        $data = $request->all();
        $data['season'] = $request->season ?? 'general';
        $data['severity'] = $request->severity ?? 'moderate';

        Disease::create($data);

        return redirect()->route('admin.diseases.index')->with('success', 'Disease added successfully.');
    }

    public function update(Request $request, $id)
    {
        $disease = Disease::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:150',
            'specialization' => 'nullable|string|max:100',
            'category' => 'nullable|string|max:50',
            'season' => 'nullable|in:winter,summer,monsoon,general',
            'severity' => 'nullable|in:mild,moderate,critical',
            'description' => 'nullable|string',
            'symptoms' => 'nullable|string',
            'precautions' => 'nullable|string',
            'medicines' => 'nullable|string',
            'doctor_advice' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
        ]);

        $disease->update($request->all());

        return redirect()->route('admin.diseases.index')->with('success', 'Disease updated successfully.');
    }

    public function destroy($id)
    {
        $disease = Disease::findOrFail($id);
        $disease->delete();

        return redirect()->route('admin.diseases.index')->with('success', 'Disease deleted successfully.');
    }
}