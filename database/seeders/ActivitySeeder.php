<?php

namespace Database\Seeders;

use App\Enums\ActivityKind;
use App\Models\Activity;
use App\Models\Item;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Activity::create([
            'name' => 'Goblin Cave',
            'kind' => ActivityKind::BATTLE->value,
            'duration_minutes' => 5,
            'minimum_xp' => 20,
            'maximum_xp' => 40,
            'loot_rolls' => 1,
        ])->lootableItems()->attach([
            [
                'item_id' => Item::query()->whereSlug('rusty_dagger')->first()->id,
                'loot_weight' => 60,
                'minimum_quantity' => 1,
                'maximum_quantity' => 1,
            ],
            [
                'item_id' => Item::query()->whereSlug('goblin_ear')->first()->id,
                'loot_weight' => 40,
                'minimum_quantity' => 1,
                'maximum_quantity' => 1,
            ],
        ]);

        Activity::create([
            'name' => 'Forest Forage',
            'kind' => ActivityKind::LOOT->value,
            'duration_minutes' => 2,
            'minimum_xp' => 0,
            'maximum_xp' => 10,
            'loot_rolls' => 3,
        ])->lootableItems()->attach([
            [
                'item_id' => Item::query()->whereSlug('rusty_dagger')->first()->id,
                'loot_weight' => 60,
                'minimum_quantity' => 1,
                'maximum_quantity' => 1,
            ],
            [
                'item_id' => Item::query()->whereSlug('goblin_ear')->first()->id,
                'loot_weight' => 35,
                'minimum_quantity' => 1,
                'maximum_quantity' => 3,
            ],
            [
                'item_id' => Item::query()->whereSlug('rusty_sword')->first()->id,
                'loot_weight' => 5,
                'minimum_quantity' => 1,
                'maximum_quantity' => 1,
            ],
        ]);

        Activity::create([
            'name' => 'Training Grounds',
            'kind' => ActivityKind::TRAINING,
            'duration_minutes' => 9,
            'minimum_xp' => 50,
            'maximum_xp' => 70,
            'loot_rolls' => 0,
        ]);
    }
}
