<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateTestNasabah extends Command
{
    protected $signature = 'create:test-nasabah';
    protected $description = 'Create a test nasabah user for login testing';

    public function handle()
    {
        $this->info('👤 Creating test nasabah user...');

        // Delete existing test user if exists
        User::where('email', 'test@nasabah.com')->delete();

        $user = User::create([
            'name' => 'Test Nasabah',
            'email' => 'test@nasabah.com',
            'phone' => '08123456789',
            'address' => 'Jl. Test No. 123',
            'role' => 'nasabah',
            'password' => Hash::make('password'),
            'points_balance' => 1000,
        ]);

        $this->info('✅ Test nasabah created successfully!');
        $this->newLine();
        $this->line('📧 Email: test@nasabah.com');
        $this->line('🔑 Password: password');
        $this->line('👤 Name: Test Nasabah');
        $this->line('🏷️ Role: nasabah');
        $this->line('💰 Points: 1000');
        $this->newLine();
        $this->info('🌐 Login at: http://127.0.0.1:8000/login');

        // Test password verification
        if (Hash::check('password', $user->password)) {
            $this->line('✅ Password verification: SUCCESS');
        } else {
            $this->error('❌ Password verification: FAILED');
        }
    }
}
