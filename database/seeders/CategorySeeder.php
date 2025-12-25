<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
            [
                'name' => 'Politik',
                'description' => 'Berita seputar politik dalam dan luar negeri'
            ],
            [
                'name' => 'Ekonomi',
                'description' => 'Berita ekonomi, bisnis, dan keuangan'
            ],
            [
                'name' => 'Olahraga',
                'description' => 'Berita olahraga nasional dan internasional'
            ],
            [
                'name' => 'Teknologi',
                'description' => 'Berita teknologi, gadget, dan inovasi'
            ],
            [
                'name' => 'Hiburan',
                'description' => 'Berita hiburan, selebriti, dan lifestyle'
            ],
            [
                'name' => 'Kesehatan',
                'description' => 'Berita kesehatan dan gaya hidup sehat'
            ],
            [
                'name' => 'Pendidikan',
                'description' => 'Berita pendidikan dan dunia akademis'
            ],
            [
                'name' => 'Internasional',
                'description' => 'Berita internasional dan hubungan luar negeri'
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
