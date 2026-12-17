<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'user_id',
        'doctor_id',
        'hospital_id',
        'disease_id',  // Add this
        'appointment_date',
        'appointment_time',
        'reason',
        'status'
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'appointment_time' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function disease()
    {
        return $this->belongsTo(Disease::class);
    }

    // Accessor for formatted date
    public function getFormattedDateAttribute()
    {
        return $this->appointment_date->format('M d, Y');
    }

    // Accessor for formatted time
    public function getFormattedTimeAttribute()
    {
        return $this->appointment_time->format('h:i A');
    }

    // Status badge color
    public function getStatusColorAttribute()
    {
        return [
            'Pending' => 'bg-yellow-100 text-yellow-700',
            'Approved' => 'bg-blue-100 text-blue-700',
            'Completed' => 'bg-green-100 text-green-700',
            'Cancelled' => 'bg-red-100 text-red-700',
            'Rescheduled' => 'bg-purple-100 text-purple-700',
        ][$this->status] ?? 'bg-gray-100 text-gray-700';
    }
}