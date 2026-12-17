<?php

namespace App\Console\Commands;

use App\Models\Alert;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CheckAppointments extends Command
{
    protected $signature = 'appointments:check';
    protected $description = 'Check for today\'s appointments and create alerts';

    public function handle()
    {
        $today = Carbon::today()->toDateString();
        $now = Carbon::now();
        
        $this->info("Today's date: " . $today);
        $this->info("Current time: " . $now->toDateTimeString());
        
        // Get all pending appointments for today
        $appointments = Appointment::where('status', 'Pending')
            ->whereDate('appointment_date', $today)
            ->with(['user', 'doctor', 'hospital'])
            ->get();

        $this->info("Found " . $appointments->count() . " appointments for today");

        if ($appointments->count() > 0) {
            foreach ($appointments as $appointment) {
                $this->info("Appointment ID: {$appointment->id}");
                $this->info("  - Date: " . $appointment->appointment_date);
                $this->info("  - Time: " . $appointment->appointment_time);
                $this->info("  - Status: " . $appointment->status);
                $this->info("  - User ID: " . $appointment->user_id);
            }
        }

        $createdCount = 0;

        foreach ($appointments as $appointment) {
            try {
                // FIX: Extract time from the time field if it contains date
                $timeStr = $appointment->appointment_time;
                
                // If time field contains a full datetime, extract just the time
                if (strpos($timeStr, ' ') !== false) {
                    $timeParts = explode(' ', $timeStr);
                    // If it has a date and time, take the time part (second part)
                    if (count($timeParts) >= 2) {
                        $timeStr = $timeParts[1]; // Get the time part (19:26:00)
                    }
                }
                
                // Extract just the date from appointment_date if it contains time
                $dateStr = $appointment->appointment_date;
                if (strpos($dateStr, ' ') !== false) {
                    $dateParts = explode(' ', $dateStr);
                    $dateStr = $dateParts[0];
                }
                
                // Clean up time - remove seconds if present
                if (strpos($timeStr, ':') !== false) {
                    $timeParts = explode(':', $timeStr);
                    if (count($timeParts) >= 2) {
                        $timeStr = $timeParts[0] . ':' . $timeParts[1]; // Keep only HH:MM
                    }
                }
                
                $this->info("Parsing - Date: '{$dateStr}', Time: '{$timeStr}'");
                
                // Parse the appointment date and time
                $appointmentDateTime = Carbon::parse($dateStr . ' ' . $timeStr);
                $hoursDiff = $now->diffInHours($appointmentDateTime);
                
                $this->info("Appointment datetime: " . $appointmentDateTime->toDateTimeString());
                $this->info("Hours difference: " . $hoursDiff);
                
                // Only create alert if appointment is in the future
                if ($appointmentDateTime < $now) {
                    $this->info("Appointment {$appointment->id} is in the past, skipping");
                    continue;
                }

                // Check if alert already exists for this appointment
                $existingAlert = Alert::where('appointment_id', $appointment->id)
                    ->where('user_id', $appointment->user_id)
                    ->first();

                if ($existingAlert) {
                    $this->info("Alert already exists for appointment {$appointment->id}");
                    $newSeverity = $this->getSeverity($hoursDiff);
                    if ($existingAlert->severity !== $newSeverity) {
                        $existingAlert->update([
                            'message' => $this->getAlertMessage($appointment, $hoursDiff),
                            'severity' => $newSeverity
                        ]);
                        $createdCount++;
                        $this->info("Updated alert for appointment {$appointment->id}");
                    }
                    continue;
                }

                // Create new alert
                Alert::create([
                    'user_id' => $appointment->user_id,
                    'alert_type' => 'appointment_reminder',
                    'message' => $this->getAlertMessage($appointment, $hoursDiff),
                    'status' => 'Sent',
                    'severity' => $this->getSeverity($hoursDiff),
                    'appointment_id' => $appointment->id,
                ]);

                $createdCount++;
                $this->info("Created new alert for appointment {$appointment->id}");

            } catch (\Exception $e) {
                $this->error("Error processing appointment ID {$appointment->id}: " . $e->getMessage());
                $this->error("Date string: " . $appointment->appointment_date);
                $this->error("Time string: " . $appointment->appointment_time);
                Log::error("Appointment check error: " . $e->getMessage(), [
                    'appointment_id' => $appointment->id,
                    'date' => $appointment->appointment_date,
                    'time' => $appointment->appointment_time
                ]);
                continue;
            }
        }

        // Also check for appointments in the next 7 days
        $nextWeek = Carbon::today()->addDays(7)->toDateString();
        $futureAppointments = Appointment::where('status', 'Pending')
            ->whereDate('appointment_date', '>=', $today)
            ->whereDate('appointment_date', '<=', $nextWeek)
            ->whereDate('appointment_date', '!=', $today)
            ->with(['user', 'doctor', 'hospital'])
            ->get();

        $this->info("Found " . $futureAppointments->count() . " upcoming appointments");

        foreach ($futureAppointments as $appointment) {
            try {
                $existingAlert = Alert::where('appointment_id', $appointment->id)
                    ->where('user_id', $appointment->user_id)
                    ->first();

                if ($existingAlert) {
                    continue;
                }

                // Clean time for display
                $timeStr = $appointment->appointment_time;
                if (strpos($timeStr, ' ') !== false) {
                    $timeParts = explode(' ', $timeStr);
                    if (count($timeParts) >= 2) {
                        $timeStr = $timeParts[1];
                    }
                }
                if (strpos($timeStr, ':') !== false) {
                    $timeParts = explode(':', $timeStr);
                    if (count($timeParts) >= 2) {
                        $timeStr = $timeParts[0] . ':' . $timeParts[1];
                    }
                }

                Alert::create([
                    'user_id' => $appointment->user_id,
                    'alert_type' => 'upcoming_appointment',
                    'message' => "📅 You have an upcoming appointment with Dr. " . 
                        ($appointment->doctor->name ?? 'N/A') . 
                        " on " . Carbon::parse($appointment->appointment_date)->format('d M Y') .
                        " at " . Carbon::parse($timeStr)->format('h:i A'),
                    'status' => 'Sent',
                    'severity' => 'Info',
                    'appointment_id' => $appointment->id,
                ]);

                $createdCount++;
                $this->info("Created upcoming appointment alert for ID {$appointment->id}");

            } catch (\Exception $e) {
                $this->error("Error processing upcoming appointment ID {$appointment->id}: " . $e->getMessage());
                continue;
            }
        }

        $this->info("Created/Updated {$createdCount} appointment alerts.");
        return Command::SUCCESS;
    }

    private function getAlertMessage($appointment, $hoursDiff)
    {
        $doctorName = $appointment->doctor->name ?? 'N/A';
        $hospitalName = $appointment->hospital->name ?? 'N/A';
        $date = Carbon::parse($appointment->appointment_date)->format('d M Y');
        
        // Clean time for display
        $timeStr = $appointment->appointment_time;
        if (strpos($timeStr, ' ') !== false) {
            $timeParts = explode(' ', $timeStr);
            if (count($timeParts) >= 2) {
                $timeStr = $timeParts[1];
            }
        }
        if (strpos($timeStr, ':') !== false) {
            $timeParts = explode(':', $timeStr);
            if (count($timeParts) >= 2) {
                $timeStr = $timeParts[0] . ':' . $timeParts[1];
            }
        }
        $time = Carbon::parse($timeStr)->format('h:i A');

        if ($hoursDiff <= 1) {
            return "🚨 URGENT: Your appointment with Dr. {$doctorName} is in less than 1 hour! Please head to {$hospitalName} now.";
        } elseif ($hoursDiff <= 3) {
            return "⚠️ REMINDER: Your appointment with Dr. {$doctorName} is in " . round($hoursDiff) . " hours! Don't forget to go to {$hospitalName}.";
        } elseif ($hoursDiff <= 5) {
            return "🔔 REMINDER: You have an appointment with Dr. {$doctorName} in approximately " . round($hoursDiff) . " hours at {$hospitalName}.";
        } elseif ($hoursDiff <= 12) {
            return "📅 REMINDER: You have an appointment with Dr. {$doctorName} today at {$time} at {$hospitalName}.";
        } else {
            return "📅 Upcoming appointment with Dr. {$doctorName} on {$date} at {$time} at {$hospitalName}.";
        }
    }

    private function getSeverity($hoursDiff)
    {
        if ($hoursDiff <= 1) {
            return 'Critical';
        } elseif ($hoursDiff <= 3) {
            return 'High';
        } elseif ($hoursDiff <= 5) {
            return 'Medium';
        } else {
            return 'Info';
        }
    }
}