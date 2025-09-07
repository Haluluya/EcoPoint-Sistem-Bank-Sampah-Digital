<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\WasteCategory;

class WasteCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Plastik',
                'price_per_kg' => 1500,
                'icon' => '♻️',
                'description' => 'Botol plastik, kemasan makanan, dan sampah plastik lainnya'
            ],
            [
                'name' => 'Kertas',
                'price_per_kg' => 2000,
                'icon' => '📄',
                'description' => 'Kertas bekas, koran, majalah, kardus'
            ],
            [
                'name' => 'Logam',
                'price_per_kg' => 3000,
                'icon' => '🔩',
                'description' => 'Kaleng, besi bekas, aluminium'
            ],
            [
                'name' => 'Kaca',
                'price_per_kg' => 1000,
                'icon' => '🍾',
                'description' => 'Botol kaca, pecahan kaca yang aman'
            ],
            [
                'name' => 'Elektronik',
                'price_per_kg' => 5000,
                'icon' => '📱',
                'description' => 'Barang elektronik bekas, kabel, komponen'
            ]
        ];

        foreach ($categories as $category) {
            WasteCategory::create($category);
        }
    }
}
