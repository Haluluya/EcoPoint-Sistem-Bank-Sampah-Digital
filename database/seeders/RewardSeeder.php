<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Reward;

class RewardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rewards = [
            [
                'name' => 'Voucher Belanja 50K',
                'description' => 'Voucher belanja di minimarket terdekat senilai Rp 50.000',
                'points_required' => 5000,
                'stock' => 100,
                'image' => null
            ],
            [
                'name' => 'Tas Belanja Ramah Lingkungan',
                'description' => 'Tas belanja dari bahan daur ulang yang tahan lama',
                'points_required' => 2000,
                'stock' => 50,
                'image' => null
            ],
            [
                'name' => 'Tumbler Eco-Friendly',
                'description' => 'Tumbler stainless steel 500ml untuk mengurangi sampah plastik',
                'points_required' => 3000,
                'stock' => 30,
                'image' => null
            ],
            [
                'name' => 'Bibit Tanaman Hias',
                'description' => 'Paket bibit tanaman hias untuk mempercantik rumah',
                'points_required' => 1500,
                'stock' => 75,
                'image' => null
            ],
            [
                'name' => 'Voucher Pulsa 25K',
                'description' => 'Voucher pulsa semua operator senilai Rp 25.000',
                'points_required' => 2500,
                'stock' => 200,
                'image' => null
            ],
            [
                'name' => 'Buku Panduan Daur Ulang',
                'description' => 'Buku lengkap tentang cara mendaur ulang sampah di rumah',
                'points_required' => 1000,
                'stock' => 60,
                'image' => null
            ],
            [
                'name' => 'Set Peralatan Makan Bambu',
                'description' => 'Set lengkap peralatan makan dari bambu ramah lingkungan',
                'points_required' => 4000,
                'stock' => 25,
                'image' => null
            ],
            [
                'name' => 'Voucher Belanja 100K',
                'description' => 'Voucher belanja di supermarket senilai Rp 100.000',
                'points_required' => 10000,
                'stock' => 20,
                'image' => null
            ],
            [
                'name' => 'Komposter Mini',
                'description' => 'Komposter ukuran mini untuk membuat pupuk organik di rumah',
                'points_required' => 6000,
                'stock' => 15,
                'image' => null
            ],
            [
                'name' => 'Merchandise EcoPoint',
                'description' => 'Paket merchandise EcoPoint (tote bag, sticker, pin)',
                'points_required' => 800,
                'stock' => 150,
                'image' => null
            ]
        ];

        foreach ($rewards as $reward) {
            Reward::create($reward);
        }
    }
}
