<?php

namespace Database\Seeders;

use App\Models\Element;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ElementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Element::insert([
           ['name' => 'fire'],
           ['name' => 'water'],
           ['name' => 'earth'],
           ['name' => 'air'],
        ]);
    }
}
