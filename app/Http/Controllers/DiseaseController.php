<?php

namespace App\Http\Controllers;

use App\Models\Disease;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DiseaseController extends Controller
{
    public function index(Request $request)
    {
        try {
            Log::info('DiseaseController@index called');
            
            $diseases = Disease::all();
            
            return response()->json([
                'success' => true,
                'data' => $diseases,
                'total' => $diseases->count()
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching diseases: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $disease = Disease::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $disease
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Disease not found'
            ], 404);
        }
    }

    public function getCategories()
    {
        try {
            $categories = Disease::select('category')
                ->distinct()
                ->whereNotNull('category')
                ->orderBy('category')
                ->pluck('category');

            return response()->json([
                'success' => true,
                'data' => $categories
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getSeasons()
    {
        try {
            $seasons = Disease::select('season')
                ->distinct()
                ->whereNotNull('season')
                ->orderBy('season')
                ->pluck('season');

            return response()->json([
                'success' => true,
                'data' => $seasons
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getCurrentSeason()
    {
        $month = now()->month;
        
        if ($month >= 3 && $month <= 5) {
            $season = 'summer';
        } elseif ($month >= 6 && $month <= 9) {
            $season = 'monsoon';
        } elseif ($month >= 10 && $month <= 11) {
            $season = 'post-monsoon';
        } else {
            $season = 'winter';
        }

        $seasonLabels = [
            'winter' => 'Winter ❄️',
            'summer' => 'Summer ☀️',
            'monsoon' => 'Monsoon 🌧️',
            'post-monsoon' => 'Post-Monsoon 🌤️',
            'general' => 'General 📋'
        ];

        return response()->json([
            'success' => true,
            'season' => $season,
            'label' => $seasonLabels[$season] ?? 'General'
        ]);
    }

    public function getSeasonalDiseases()
    {
        try {
            $month = now()->month;
            
            if ($month >= 3 && $month <= 5) {
                $season = 'summer';
            } elseif ($month >= 6 && $month <= 9) {
                $season = 'monsoon';
            } elseif ($month >= 10 && $month <= 11) {
                $season = 'post-monsoon';
            } else {
                $season = 'winter';
            }

            $diseases = Disease::where('season', $season)
                ->orWhere('season', 'general')
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'season' => $season,
                'data' => $diseases,
                'total' => $diseases->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}