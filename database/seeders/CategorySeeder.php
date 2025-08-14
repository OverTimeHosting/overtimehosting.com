<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        Category::create(['name' => 'Hosting']);
        Category::create(['name' => 'Servers']);
        Category::create(['name' => 'Changes']);
        Category::create(['name' => 'Updates']);
        Category::create(['name' => 'Games']);
        Category::create(['name' => 'Products']);
        Category::create(['name' => 'Companies']);
    }
}
