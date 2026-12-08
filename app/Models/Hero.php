<?php

namespace App\Models;

use App\Enums\Elements;
use App\Enums\HeroStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Hero extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'user_id',
        'primary_element',
        'xp',
        'level',
        'status',
    ];

    protected $casts = [
        'primary_element' => Elements::class,
        'status' => HeroStatus::class,
    ];

    public function User(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
