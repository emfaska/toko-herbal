<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $minuman = Category::where('slug', 'minuman-herbal')->first();
        $jamu = Category::where('slug', 'jamu')->first();
        $suplemen = Category::where('slug', 'suplemen-herbal')->first();

        $products = [
            [
                'category_id' => $minuman?->id,
                'name' => 'Teh Meniran Alami',
                'sku' => 'MIN-001',
                'description' => 'Teh daun meniran pilihan untuk kesehatan ginjal dan antibakteri alami.',
                'price' => 25000,
                'stock' => 50,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => $minuman?->id,
                'name' => 'Jahe Merah Instant',
                'sku' => 'MIN-002',
                'description' => 'Ekstrak jahe merah murni penghangat tubuh dan pereda tenggorokan.',
                'price' => 30000,
                'stock' => 40,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => $jamu?->id,
                'name' => 'Jamu Kunyit Asam Segar',
                'sku' => 'JAM-001',
                'description' => 'Jamu kunyit asam tradisional menjaga kebugaran tubuh.',
                'price' => 15000,
                'stock' => 30,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => $jamu?->id,
                'name' => 'Jamu Beras Kencur Premium',
                'sku' => 'JAM-002',
                'description' => 'Jamu beras kencur untuk menambah nafsu makan dan stamina.',
                'price' => 18000,
                'stock' => 25,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => $suplemen?->id,
                'name' => 'Habbatussauda Extra Propolis Capsule',
                'sku' => 'SUP-001',
                'description' => 'Kapsul jintan hitam kaya akan zat aktif imun imunitas tubuh.',
                'price' => 75000,
                'stock' => 100,
                'image' => null,
                'is_active' => true,
            ],
        ];

        foreach ($products as $prod) {
            if ($prod['category_id']) {
                Product::updateOrCreate(
                    ['sku' => $prod['sku']],
                    [
                        'category_id' => $prod['category_id'],
                        'name' => $prod['name'],
                        'slug' => Str::slug($prod['name']),
                        'description' => $prod['description'],
                        'price' => $prod['price'],
                        'stock' => $prod['stock'],
                        'image' => $prod['image'],
                        'is_active' => $prod['is_active'],
                    ]
                );
            }
        }
    }
}
