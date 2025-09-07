<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    protected $signature = 'user:create-admin';
    protected $description = 'Create admin user for EcoPoint';

    public function handle()
    {
        $this->info('Creating admin user...');

        // Delete existing admin if exists
        User::where('email', 'admin@ecopoint.com')->delete();

        // Create new admin
        $admin = User::create([
            'name' => 'Admin EcoPoint',
            'email' => 'admin@ecopoint.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '08123456789',
            'address' => 'Jl. Admin No. 1, Jakarta',
            'points_balance' => 0,
        ]);

        $this->info('✅ Admin user created successfully!');
        $this->line('Email: ' . $admin->email);
        $this->line('Password: password');
        $this->line('Role: ' . $admin->role);

        return 0;
    }
}
