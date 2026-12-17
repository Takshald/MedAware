<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicalUpload extends Model
{
    protected $table = 'medical_uploads';

    protected $fillable = [
        'user_id',
        'file_name',
        'original_name',
        'file_path',
        'file_type',
        'mime_type',  // Make sure this matches your database column
        'file_size',
        'description'
    ];

    protected $casts = [
        'file_size' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getSizeForHumansAttribute(): string
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function getIconAttribute(): string
    {
        $mime = $this->mime_type;
        if (str_contains($mime, 'pdf')) return '📄';
        if (str_contains($mime, 'image')) return '🖼️';
        if (str_contains($mime, 'word') || str_contains($mime, 'document')) return '📝';
        if (str_contains($mime, 'text')) return '📃';
        return '📎';
    }

    public function getColorAttribute(): string
    {
        $mime = $this->mime_type;
        if (str_contains($mime, 'pdf')) return 'border-red-200 bg-red-50';
        if (str_contains($mime, 'image')) return 'border-purple-200 bg-purple-50';
        if (str_contains($mime, 'word') || str_contains($mime, 'document')) return 'border-blue-200 bg-blue-50';
        if (str_contains($mime, 'text')) return 'border-gray-200 bg-gray-50';
        return 'border-gray-200 bg-gray-50';
    }
}