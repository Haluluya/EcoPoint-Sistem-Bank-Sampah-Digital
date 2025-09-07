<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class TestAdminLogin extends Command
{
    protected $signature = 'test:admin-login';
    protected $description = 'Test admin login functionality';

    public function handle()
    {
        $this->info('🔍 Testing Admin Login Functionality...');
        $this->newLine();

        // 1. Check if admin user exists
        $admin = User::where('email', 'admin@ecopoint.com')->first();

        if (!$admin) {
            $this->error('❌ Admin user not found!');
            return 1;
        }

        $this->info('✅ Admin user found:');
        $this->line('   Name: ' . $admin->name);
        $this->line('   Email: ' . $admin->email);
        $this->line('   Role: ' . $admin->role);
        $this->newLine();

        // 2. Test password
        $passwordTest = Hash::check('password', $admin->password);
        if ($passwordTest) {
            $this->info('✅ Password verification: SUCCESS');
        } else {
            $this->error('❌ Password verification: FAILED');
        }

        // 3. Test isAdmin method
        if ($admin->isAdmin()) {
            $this->info('✅ isAdmin() method: SUCCESS');
        } else {
            $this->error('❌ isAdmin() method: FAILED');
        }

        // 4. Test database connection
        try {
            $userCount = User::count();
            $this->info('✅ Database connection: SUCCESS (' . $userCount . ' users total)');
        } catch (\Exception $e) {
            $this->error('❌ Database connection: FAILED - ' . $e->getMessage());
        }

        $this->newLine();
        $this->info('🎯 Login Test Summary:');
        $this->line('   URL: http://127.0.0.1:8000/login');
        $this->line('   Email: admin@ecopoint.com');
        $this->line('   Password: password');
        $this->line('   Expected: Should redirect to admin dashboard');

        return 0;
    }
}
