<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Alert;
use App\Models\Hospital;
use App\Models\HealthLog;
use App\Models\Disease;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Stats
        $appointmentsCount = Appointment::where('user_id', $user->id)->count();
        
        // Fix: Alert doesn't have user_id, get all alerts or modify as needed
       // $alertsCount = Alert::count(); // Get all alerts
        // OR if you want alerts for the user, you need to add user_id column to alerts table
        // $alertsCount = Alert::where('user_id', $user->id)->where('read', false)->count();
        
        $hospitalCount = Hospital::count();

        // Recent activities
        $recentActivities = HealthLog::latest()
            ->where('user_id', $user->id)
            ->take(5)
            ->get(); // Add ->get() to execute the query

        // Upcoming appointments
        $upcomingAppointments = Appointment::where('user_id', $user->id)
            ->whereDate('appointment_date', '>=', today())
            ->orderBy('appointment_date')
            ->take(5)
            ->get(); // Add ->get() to execute the query

        // Health score (you can implement better logic here)
        $healthScore = 90;

        // ============================================================
        // DISEASE DATA FOR THE DISEASE AWARENESS SECTION
        // ============================================================
        
        // Get all diseases from database
        $diseases = Disease::orderBy('name')->get();
        
        // Get unique categories for filtering
        $categories = Disease::select('category')
            ->distinct()
            ->whereNotNull('category')
            ->orderBy('category')
            ->pluck('category');

        // Get current season based on month
        $month = now()->month;
        if ($month >= 3 && $month <= 5) {
            $currentSeason = 'summer';
        } elseif ($month >= 6 && $month <= 9) {
            $currentSeason = 'monsoon';
        } elseif ($month >= 10 && $month <= 11) {
            $currentSeason = 'post-monsoon';
        } else {
            $currentSeason = 'winter';
        }

        // Season labels for display
        $seasonLabels = [
            'winter' => 'Winter ❄️',
            'summer' => 'Summer ☀️',
            'monsoon' => 'Monsoon 🌧️',
            'post-monsoon' => 'Post-Monsoon 🌤️',
            'general' => 'General 📋'
        ];

        return view('dashboard', compact(
            'appointmentsCount',
            //'alertsCount',
            'hospitalCount',
            'recentActivities',
            'upcomingAppointments',
            'healthScore',
            'diseases',
            'categories',
            'currentSeason',
            'seasonLabels'
        ));
    }
}