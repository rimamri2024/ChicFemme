<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Category::create(['name' => 'Women', 'slug' => 'women']);
        \App\Models\Category::create(['name' => 'Girls', 'slug' => 'girls']);
        \App\Models\Category::create(['name' => 'Sports', 'slug' => 'sports']);
        \App\Models\Category::create(['name' => 'Accessoires', 'slug' => 'accessoires']);
    }
}
