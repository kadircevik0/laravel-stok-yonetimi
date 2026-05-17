<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create(['ad' => 'Elektronik']);
        Category::create(['ad' => 'Giyim']);
        Category::create(['ad' => 'Kitap']);
        Category::create(['ad' => 'Ev ve Yaşam']);
    
    }
}
