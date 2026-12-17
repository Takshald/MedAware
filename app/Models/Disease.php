<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disease extends Model
{
    protected $table = 'diseases';

    protected $fillable = [
        'name',
        'specialization',
        'category',
        'season',
        'severity',
        'description',
        'symptoms',
        'precautions',
        'medicines',
        'doctor_advice',
        'icon'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}