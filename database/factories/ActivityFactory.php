<?php

namespace Database\Factories;

use App\Enums\ActivityKind;
use App\Models\Activity;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class ActivityFactory extends Factory
{
    protected $model = Activity::class;

    public function definition(): array
    {
        $min = $this->faker->numberBetween (1, 9);

        return [
            'name' => $this->faker->name(),
            'kind' => $this->faker->randomElement(collect(ActivityKind::cases())->map->value),
            'duration_minutes' => $this->faker->numberBetween (2, 10),
            'minimum_xp' => $min,
            'maximum_xp' => $this->faker->numberBetween($min, 10),
            'loot_rolls' => $this->faker->numberBetween(0, 10)
        ];
    }
}
