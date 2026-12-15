<?php

namespace App\Models;

use App\Enums\ActivityKind;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    /** @use HasFactory<\Database\Factories\ActivityFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'kind',
        'duration_minutes',
        'minimum_xp',
        'maximum_xp',
        'loot_rolls',
    ];

    protected $casts = [
        'kind' => ActivityKind::class,
    ];
}
