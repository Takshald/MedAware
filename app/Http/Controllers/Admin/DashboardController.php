<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Admin;
use App\Models\Hospital;
use App\Models\Disease;
use App\Models\Appointment;
use App\Models\Chat;
use App\Models\MedicalUpload;
use App\Models\HealthLog;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Safe counts — wrap each in try/catch in case a table doesn't exist yet
        $stats = [
            'totalUsers'         => $this->safeCount(User::class),
            'totalAdmins'        => $this->safeCount(Admin::class),
            'totalHospitals'     => $this->safeCount(Hospital::class),
            'totalDiseases'      => $this->safeCount(Disease::class),
            'totalAppointments'  => $this->safeCount(Appointment::class),
            'totalChats'         => $this->safeCount(Chat::class),
            'totalUploads'       => $this->safeCount(MedicalUpload::class),
            'totalHealthLogs'    => $this->safeCount(HealthLog::class),
            'activeToday'        => $this->safeActiveToday(User::class),
        ];

        // Growth percentages (safe)
        $now = Carbon::now();
        $stats['usersChange']        = $this->safeGrowth(User::class, $now);
        $stats['hospitalsChange']    = $this->safeGrowth(Hospital::class, $now);
        $stats['diseasesChange']     = $this->safeGrowth(Disease::class, $now);
        $stats['appointmentsChange'] = $this->safeGrowth(Appointment::class, $now);

        // Chart data (safe)
        $days = collect(range(29, 0))->map(fn($i) => $now->copy()->subDays($i));
        $chartData = [
            'labels'       => $days->map(fn($d) => $d->format('M d'))->toArray(),
            'users'        => $this->safeChartSeries(User::class, $days),
            'appointments' => $this->safeChartSeries(Appointment::class, $days),
        ];

        // Role distribution — pull from ADMINS table (not users)
        $roleDistribution = [
            'labels' => ['Users', 'Admins'],
            'values' => [
                $stats['totalUsers'],
                $stats['totalAdmins'],
            ],
        ];

        // Recent items (safe)
        $recentUsers = $this->safeLatest(User::class, 5);
        $recentAppointments = $this->safeLatest(Appointment::class, 5, ['user', 'hospital']);

        return view('admin.dashboard', compact(
            'stats',
            'chartData',
            'roleDistribution',
            'recentUsers',
            'recentAppointments'
        ));
    }

    // ─── Helpers with graceful fallbacks ────────────────────────

    private function safeCount(string $model): int
    {
        try {
            return class_exists($model) ? $model::count() : 0;
        } catch (\Throwable $e) {
            return 0;
        }
    }

    private function safeActiveToday(string $model): int
    {
        try {
            return $model::whereDate('updated_at', today())->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    private function safeGrowth(string $model, Carbon $now): string
    {
        try {
            $current = $model::whereBetween('created_at', [$now->copy()->subDays(30), $now])->count();
            $previous = $model::whereBetween('created_at', [$now->copy()->subDays(60), $now->copy()->subDays(30)])->count();

            if ($previous === 0) {
                return $current > 0 ? '+100%' : '+0%';
            }
            $percent = round((($current - $previous) / $previous) * 100, 1);
            return ($percent >= 0 ? '+' : '') . $percent . '%';
        } catch (\Throwable $e) {
            return '+0%';
        }
    }

    private function safeChartSeries(string $model, $days): array
    {
        try {
            return $days->map(fn($d) => $model::whereDate('created_at', $d)->count())->toArray();
        } catch (\Throwable $e) {
            return array_fill(0, $days->count(), 0);
        }
    }

    private function safeLatest(string $model, int $limit, array $with = [])
    {
        try {
            if (!class_exists($model)) return collect();
            $q = $model::query();
            if (!empty($with)) {
                $q->with($with);
            }
            return $q->latest()->take($limit)->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }
}