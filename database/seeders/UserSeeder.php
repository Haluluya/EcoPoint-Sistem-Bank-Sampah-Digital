<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            // Admin users
            [
                'name' => 'Admin EcoPoint',
                'email' => 'admin@ecopoint.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '08123456789',
                'address' => 'Jl. Admin No. 1, Jakarta',
                'points_balance' => 0
            ],
            [
                'name' => 'Admin Bank Sampah',
                'email' => 'admin.bank@ecopoint.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '08123456790',
                'address' => 'Jl. Admin No. 2, Jakarta',
                'points_balance' => 0
            ],
            // Nasabah users
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'password' => Hash::make('password'),
                'role' => 'nasabah',
                'phone' => '08123456791',
                'address' => 'Jl. Mawar No. 10, Jakarta Selatan',
                'points_balance' => 2500
            ],
            [
                'name' => 'Siti Rahayu',
                'email' => 'siti@example.com',
                'password' => Hash::make('password'),
                'role' => 'nasabah',
                'phone' => '08123456792',
                'address' => 'Jl. Melati No. 20, Jakarta Timur',
                'points_balance' => 3800
            ],
            [
                'name' => 'Ahmad Wijaya',
                'email' => 'ahmad@example.com',
                'password' => Hash::make('password'),
                'role' => 'nasabah',
                'phone' => '08123456793',
                'address' => 'Jl. Kenanga No. 30, Jakarta Barat',
                'points_balance' => 1200
            ]
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
