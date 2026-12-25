<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Minuman Herbal',
                'description' => 'Berbagai pilihan minuman herbal segar dan kaya khasiat.',
                'is_active' => true,
            ],
            [
                'name' => 'Jamu',
                'description' => 'Jamu tradisional Indonesia dari bahan-bahan pilihan.',
                'is_active' => true,
            ],
            [
                'name' => 'Suplemen Herbal',
                'description' => 'Suplemen kesehatan alami untuk menjaga daya tahan tubuh.',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                    'is_active' => $cat['is_active'],
                ]
            );
        }
    }
}
