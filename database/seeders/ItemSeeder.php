<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Item::insert([
            ['name' => 'Rusty Dagger', 'slug' => 'rusty_dagger'],
            ['name' => 'Goblin Ear', 'slug' => 'goblin_ear'],
            ['name' => 'Rusty Sword', 'slug' => 'rusty_sword'],
        ]);
    }
}
