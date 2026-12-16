<?php

namespace App\Models;

use App\Enums\ActivityKind;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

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

    //TODO: make a test for this to confirm its working :)
    public function lootableItems(): belongsToMany
    {
//        return $this->hasManyThrough(Item::class, 'lootable_items', 'activity_id', 'item_id', 'id', 'id')
//            ->withPivot('loot_weight', 'minimum_quantity', 'maximum_quantity');
        return $this->belongsToMany(Item::class)->withPivot(['loot_weight', 'minimum_quantity', 'maximum_quantity']);
    }
}
