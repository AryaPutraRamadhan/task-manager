<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Pekerjaan',   'color' => '#6366F1', 'description' => 'Tugas terkait pekerjaan'],
            ['name' => 'Personal',    'color' => '#EC4899', 'description' => 'Tugas pribadi'],
            ['name' => 'Belanja',     'color' => '#10B981', 'description' => 'Daftar belanja'],
            ['name' => 'Kesehatan',   'color' => '#F59E0B', 'description' => 'Kesehatan & olahraga'],
            ['name' => 'Belajar',     'color' => '#3B82F6', 'description' => 'Tugas belajar & kursus'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
