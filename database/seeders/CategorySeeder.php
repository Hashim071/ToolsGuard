<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Washer'],
            ['name' => 'Impact Drill'],
            ['name' => 'Cutters'],
            ['name' => 'Handtools'],
            ['name' => 'Electric Blower'],
            ['name' => 'Demulation Hammer'],
            ['name' => 'Rotary Hammer'],
            ['name' => 'Powertools'],
            ['name' => 'Electric Drill'],
            ['name' => 'Cordless'],
            ['name' => 'Stationary'],
            ['name' => 'Angle Grinder'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
