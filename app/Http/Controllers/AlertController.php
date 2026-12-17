<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    public function index()
    {
        // Get all pending appointments for the user
        $appointments = Appointment::where('status', 'Pending')
            ->where('user_id', auth()->id())
            ->with(['doctor', 'hospital'])
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();

        // Process appointments to show reminders
        $reminders = $this->getAppointmentReminders($appointments);

        return view('alerts', compact('reminders', 'appointments'));
    }

    /**
     * Get appointment reminders with severity and messages
     */
    private function getAppointmentReminders($appointments)
    {
        $now = Carbon::now();
        $reminders = [];

        foreach ($appointments as $appointment) {
            try {
                $appointmentDateTime = $this->parseAppointmentDateTime($appointment);
                
                // Skip if appointment is in the past
                if ($appointmentDateTime < $now) {
                    continue;
                }

                // Calculate time difference
                $hoursDiff = $now->diffInHours($appointmentDateTime);
                $minutesDiff = $now->diffInMinutes($appointmentDateTime);

                // Get severity and message based on time remaining
                $severity = $this->getSeverity($hoursDiff, $minutesDiff);
                $message = $this->getReminderMessage($appointment, $hoursDiff, $minutesDiff);

                $reminders[] = [
                    'appointment' => $appointment,
                    'severity' => $severity,
                    'message' => $message,
                    'hours_diff' => $hoursDiff,
                    'minutes_diff' => $minutesDiff,
                    'is_urgent' => in_array($severity, ['Critical', 'High']),
                ];

            } catch (\Exception $e) {
                \Log::error('Appointment reminder error: ' . $e->getMessage());
                continue;
            }
        }

        // Sort reminders by severity (Critical first)
        usort($reminders, function($a, $b) {
            $order = ['Critical' => 0, 'High' => 1, 'Medium' => 2, 'Info' => 3, 'Low' => 4];
            return ($order[$a['severity']] ?? 5) <=> ($order[$b['severity']] ?? 5);
        });

        return $reminders;
    }

    /**
     * Parse appointment date and time safely
     */
    private function parseAppointmentDateTime($appointment)
    {
        $dateStr = $appointment->appointment_date;
        $timeStr = $appointment->appointment_time;

        // Clean date
        if (strpos($dateStr, ' ') !== false) {
            $dateParts = explode(' ', $dateStr);
            $dateStr = $dateParts[0];
        }

        // Clean time
        if (strpos($timeStr, ' ') !== false) {
            $timeParts = explode(' ', $timeStr);
            $timeStr = end($timeParts);
        }

        if (substr_count($timeStr, ':') >= 2) {
            $timeParts = explode(':', $timeStr);
            $timeStr = $timeParts[0] . ':' . $timeParts[1];
        }

        return Carbon::parse($dateStr . ' ' . $timeStr);
    }

    /**
     * Get severity based on time until appointment
     */
    private function getSeverity($hoursDiff, $minutesDiff)
    {
        if ($minutesDiff <= 30) {
            return 'Critical';
        } elseif ($hoursDiff <= 1) {
            return 'Critical';
        } elseif ($hoursDiff <= 3) {
            return 'High';
        } elseif ($hoursDiff <= 6) {
            return 'Medium';
        } elseif ($hoursDiff <= 12) {
            return 'Info';
        } else {
            return 'Low';
        }
    }

    /**
     * Get appointment reminder message
     */
    private function getReminderMessage($appointment, $hoursDiff, $minutesDiff)
    {
        $doctorName = $appointment->doctor->name ?? 'N/A';
        $hospitalName = $appointment->hospital->name ?? 'N/A';
        
        // Clean time for display
        $timeStr = $appointment->appointment_time;
        if (strpos($timeStr, ' ') !== false) {
            $timeParts = explode(' ', $timeStr);
            $timeStr = end($timeParts);
        }
        if (substr_count($timeStr, ':') >= 2) {
            $timeParts = explode(':', $timeStr);
            $timeStr = $timeParts[0] . ':' . $timeParts[1];
        }
        $time = Carbon::parse($timeStr)->format('h:i A');
        $date = Carbon::parse($appointment->appointment_date)->format('l, d M Y');

        // Determine urgency based on time remaining
        if ($minutesDiff <= 30) {
            return "🚨 **URGENT - IMMEDIATE ACTION REQUIRED!**\n\n" .
                   "Your appointment with Dr. {$doctorName} is in LESS THAN 30 MINUTES!\n" .
                   "📍 Location: {$hospitalName}\n" .
                   "🕐 Time: Today at {$time}\n" .
                   "📋 Please leave NOW to avoid missing your appointment.";
        } elseif ($minutesDiff <= 60) {
            return "🚨 **URGENT:** Your appointment with Dr. {$doctorName} is in {$minutesDiff} minutes!\n" .
                   "📍 {$hospitalName}\n" .
                   "🕐 Today at {$time}\n" .
                   "📋 Please head to the hospital now.";
        } elseif ($hoursDiff <= 3) {
            return "⚠️ **HIGH PRIORITY:** You have an appointment with Dr. {$doctorName} in " . round($hoursDiff) . " hours!\n" .
                   "📍 {$hospitalName}\n" .
                   "🕐 Today at {$time}\n" .
                   "📋 Please prepare and plan your travel.";
        } elseif ($hoursDiff <= 6) {
            return "🔔 **REMINDER:** You have an appointment with Dr. {$doctorName} in " . round($hoursDiff) . " hours.\n" .
                   "📍 {$hospitalName}\n" .
                   "🕐 Today at {$time}\n" .
                   "📋 Please ensure you have all necessary documents.";
        } elseif ($hoursDiff <= 12) {
            return "📅 **REMINDER:** You have an appointment today at {$time} with Dr. {$doctorName}.\n" .
                   "📍 {$hospitalName}\n" .
                   "📋 Please arrive 15 minutes early.";
        } else {
            return "📅 **UPCOMING APPOINTMENT:**\n" .
                   "👨‍⚕️ Dr. {$doctorName}\n" .
                   "🏥 {$hospitalName}\n" .
                   "📅 {$date} at {$time}\n" .
                   "📋 Please be prepared with your medical records.";
        }
    }

    /**
     * Create an emergency alert (no database storage)
     * Just returns the alert data
     */
    public static function createEmergencyAlert($userId, $disease, $symptoms, $riskLevel, $message)
    {
        $symptomsText = is_array($symptoms) ? implode(', ', $symptoms) : (string) $symptoms;
        
        $severity = ($riskLevel === 'Critical') ? 'Critical' : 'High';
        
        $alertMessage = "🚨 **" . strtoupper($riskLevel) . " RISK ALERT**\n\n";
        $alertMessage .= "🩺 Condition: {$disease}\n";
        $alertMessage .= "📋 Symptoms: {$symptomsText}\n";
        $alertMessage .= "⚠️ Risk Level: {$riskLevel}\n\n";
        $alertMessage .= $message;

        return [
            'severity' => $severity,
            'message' => $alertMessage,
            'type' => 'emergency',
        ];
    }

    /**
     * Get unread count (no database, return 0)
     */
    public static function getUnreadCount($userId)
    {
        return 0;
    }

    /**
     * Mark as read (no database, just redirect)
     */
    public function markAsRead($id)
    {
        return redirect()->back()->with('info', 'Alert marked as read.');
    }

    /**
     * Mark all as read (no database, just redirect)
     */
    public function markAllAsRead()
    {
        return redirect()->back()->with('info', 'All alerts marked as read.');
    }
}