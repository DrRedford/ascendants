<?php

return [
    'goblin_cave' => [
        'name' => 'Goblin Cave',
        'kind' => 'battle',
        'duration_minutes' => 5,
        'xp' => ['min' => 20, 'max' => 40],
        'loot_rolls' => 1,
        'loot_table' => [
            ['item' => 'rusty_dagger', 'weight' => 60, 'min' => 1, 'max' => 1],
            ['item' => 'goblin_ear',   'weight' => 40, 'min' => 1, 'max' => 3],
        ],
    ],
    'training_grounds' => [
        'name' => 'Training Grounds',
        'kind' => 'training',            // battle, training or loot
        'duration_minutes' => 9,
        'xp' => ['min' => 50, 'max' => 70],
        'loot_rolls' => 0,
        'loot_table' => [],
    ],
    'forest_forage' => [
        'name' => 'Forest Forage',
        'kind' => 'loot',            // battle, training or loot
        'duration_minutes' => 2,
        'xp' => ['min' => 0, 'max' => 10],
        'loot_rolls' => 3,
        'loot_table' => [
            ['item' => 'rusty_dagger', 'weight' => 60, 'min' => 1, 'max' => 1],
            ['item' => 'goblin_ear',   'weight' => 35, 'min' => 1, 'max' => 3],
            ['item' => 'rusty_sword',        'weight' => 5, 'min' => 1, 'max' => 1],
        ],
    ],
];
