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
            ['title' => 'Berita'],
            ['title' => 'Teknologi'],
            ['title' => 'Edukasi'],
            ['title' => 'Gosip'],
            ['title' => 'Politik'],
            ['title' => 'Ekonomi & Bisnis'],
            ['title' => 'Olahraga'],
            ['title' => 'Kesehatan'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['title' => $category['title']],
                $category
            );
        }
    }
}
