<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthLog extends Model
{
    protected $table = 'health_logs';

    protected $fillable = [
        'user_id',
        'chat_id',
        'disease',
        'symptoms',
        'risk_level',
        'risk_score',
        'recommendation',
        'emergency',
        'status',
        'metadata',
    ];

    protected $casts = [
        'emergency' => 'boolean',
        'risk_score' => 'integer',
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function chat()
    {
        return $this->belongsTo(Chat::class);
    }

    // Scopes
    public function scopeCritical($query)
    {
        return $query->where('risk_level', 'Critical');
    }

    public function scopeHighRisk($query)
    {
        return $query->whereIn('risk_level', ['High', 'Critical']);
    }

    public function scopeEmergency($query)
    {
        return $query->where('emergency', true);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // Accessors
    public function getRiskColorAttribute()
    {
        return [
            'Low' => 'green',
            'Medium' => 'yellow',
            'High' => 'orange',
            'Critical' => 'red',
        ][$this->risk_level] ?? 'gray';
    }

    public function getRiskIconAttribute()
    {
        return [
            'Low' => '🟢',
            'Medium' => '🟡',
            'High' => '🟠',
            'Critical' => '🔴',
        ][$this->risk_level] ?? '⚪';
    }

    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('d M Y, h:i A');
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => 'bg-yellow-100 text-yellow-700',
            'reviewed' => 'bg-blue-100 text-blue-700',
            'resolved' => 'bg-green-100 text-green-700',
        ];
        return $badges[$this->status] ?? 'bg-gray-100 text-gray-700';
    }
}