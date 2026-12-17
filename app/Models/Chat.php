<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $table = 'chats';

    protected $fillable = [
        'user_id',
        'session_id',
        'message',
        'response',
        'message_type',
        'disease',
        'risk_level',
        'confidence',
        'emergency',
        'metadata',
    ];

    protected $casts = [
        'emergency' => 'boolean',
        'confidence' => 'integer',
        'metadata' => 'array',
        'created_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function healthLog()
    {
        return $this->hasOne(HealthLog::class);
    }

    // Scopes
    public function scopeUserChats($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeBotMessages($query)
    {
        return $query->where('message_type', 'bot');
    }

    public function scopeUserMessages($query)
    {
        return $query->where('message_type', 'user');
    }

    public function scopeEmergency($query)
    {
        return $query->where('emergency', true);
    }

    public function scopeHighRisk($query)
    {
        return $query->whereIn('risk_level', ['High', 'Critical']);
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

    public function getResponseDataAttribute()
    {
        return json_decode($this->response, true) ?? [];
    }

    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('d M Y, h:i A');
    }
}