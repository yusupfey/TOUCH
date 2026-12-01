<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Outerwear', 'slug' => 'outerwear', 'sort_order' => 1],
            ['name' => 'Kemeja', 'slug' => 'kemeja', 'sort_order' => 2],
            ['name' => 'Kaos', 'slug' => 'kaos', 'sort_order' => 3],
            ['name' => 'Celana', 'slug' => 'celana', 'sort_order' => 4],
            ['name' => 'Konveksi', 'slug' => 'konveksi', 'sort_order' => 5],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
