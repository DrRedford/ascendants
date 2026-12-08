<?php

use App\Models\Item;
use Database\Seeders\ItemSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

pest()->use(RefreshDatabase::class);

test('calling find gives you an activity', function () {
    $activity = Activities::find('goblin_cave');

    expect($activity->name)->toBe('Goblin Cave')
        ->and($activity->kind)->toBe('battle')
        ->and($activity->duration_minutes)->toBe(5)
        ->and($activity->xp['min'])->toBe(20)
        ->and($activity->xp['max'])->toBe(40)
        ->and($activity->loot_table)->toBeArray();

});

test('calling find with bad input gives exception', function () {
    Activities::find('doesnt_exist')->throws(Exception::class);
});

test('all activities between 2 and 10 minutes', function () {
    $activites = Activities::all();

    foreach ($activites as $activity) {
        expect($activity->duration_minutes)->toBeGreaterThanOrEqual(2)
            ->and($activity->duration_minutes)->toBeLessThanOrEqual(10);
    }
});

test('all loot_table items exist in seeder', function () {

    $this->seed(ItemSeeder::class);
    $activites = Activities::all();

    foreach ($activites as $activity) {
        foreach ($activity['loot_table'] as $loot) {
            expect(Item::find($loot['item']))->not->toBeNull();
        }
    }
});
