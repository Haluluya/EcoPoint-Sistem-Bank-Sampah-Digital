<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\WasteBank;

class WasteBankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $wasteBanks = [
            [
                'name' => 'Bank Sampah Bersih Sejahtera',
                'address' => 'Jl. Merdeka No. 123, Jakarta Pusat',
                'latitude' => -6.2088,
                'longitude' => 106.8456,
                'operating_hours' => '08:00 - 16:00 (Senin-Sabtu)',
                'contact' => '021-123-4567'
            ],
            [
                'name' => 'Bank Sampah Hijau Lestari',
                'address' => 'Jl. Sudirman No. 456, Jakarta Selatan',
                'latitude' => -6.2146,
                'longitude' => 106.8451,
                'operating_hours' => '07:00 - 15:00 (Senin-Jumat)',
                'contact' => '021-234-5678'
            ],
            [
                'name' => 'Bank Sampah Mandiri',
                'address' => 'Jl. Gatot Subroto No. 789, Jakarta Timur',
                'latitude' => -6.2297,
                'longitude' => 106.8576,
                'operating_hours' => '09:00 - 17:00 (Senin-Sabtu)',
                'contact' => '021-345-6789'
            ],
            [
                'name' => 'Bank Sampah Berkah',
                'address' => 'Jl. Thamrin No. 321, Jakarta Barat',
                'latitude' => -6.1944,
                'longitude' => 106.8229,
                'operating_hours' => '08:30 - 16:30 (Senin-Jumat)',
                'contact' => '021-456-7890'
            ],
            [
                'name' => 'Bank Sampah Cerdas',
                'address' => 'Jl. HR Rasuna Said No. 654, Jakarta Utara',
                'latitude' => -6.1754,
                'longitude' => 106.8272,
                'operating_hours' => '07:30 - 15:30 (Senin-Sabtu)',
                'contact' => '021-567-8901'
            ],
            [
                'name' => 'Bank Sampah Makmur',
                'address' => 'Jl. Casablanca No. 987, Bekasi',
                'latitude' => -6.2383,
                'longitude' => 106.9756,
                'operating_hours' => '08:00 - 16:00 (Senin-Sabtu)',
                'contact' => '021-678-9012'
            ],
            [
                'name' => 'Bank Sampah Sejahtera',
                'address' => 'Jl. Ahmad Yani No. 147, Depok',
                'latitude' => -6.4025,
                'longitude' => 106.7942,
                'operating_hours' => '09:00 - 17:00 (Senin-Jumat)',
                'contact' => '021-789-0123'
            ],
            [
                'name' => 'Bank Sampah Peduli',
                'address' => 'Jl. Margonda Raya No. 258, Tangerang',
                'latitude' => -6.1783,
                'longitude' => 106.6319,
                'operating_hours' => '07:00 - 15:00 (Senin-Sabtu)',
                'contact' => '021-890-1234'
            ],
            [
                'name' => 'Bank Sampah Harmoni',
                'address' => 'Jl. Bintaro No. 369, Bogor',
                'latitude' => -6.5971,
                'longitude' => 106.8060,
                'operating_hours' => '08:30 - 16:30 (Senin-Sabtu)',
                'contact' => '021-901-2345'
            ],
            [
                'name' => 'Bank Sampah Gemilang',
                'address' => 'Jl. Veteran No. 741, Karawang',
                'latitude' => -6.3014,
                'longitude' => 107.3061,
                'operating_hours' => '08:00 - 16:00 (Senin-Jumat)',
                'contact' => '021-012-3456'
            ]
        ];

        foreach ($wasteBanks as $wasteBank) {
            WasteBank::create($wasteBank);
        }
    }
}
