<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TestNasabahLogin extends Command
{
    protected $signature = 'test:nasabah-login';
    protected $description = 'Test nasabah login credentials';

    public function handle()
    {
        $this->info('🔐 Testing Nasabah Login Credentials...');
        $this->newLine();

        $nasabahUsers = User::where('role', 'nasabah')->get();

        if ($nasabahUsers->count() == 0) {
            $this->error('❌ No nasabah users found!');
            return;
        }

        $this->info("Found {$nasabahUsers->count()} nasabah users:");
        $this->newLine();

        foreach ($nasabahUsers as $user) {
            $this->line("👤 User: {$user->name}");
            $this->line("   📧 Email: {$user->email}");
            $this->line("   🏷️ Role: {$user->role}");
            $this->line("   🔑 Password hash: " . substr($user->password, 0, 30) . "...");

            // Test common passwords
            $passwords = ['password', '123456', 'nasabah123', 'ecopoint'];
            $found = false;

            foreach ($passwords as $password) {
                if (Hash::check($password, $user->password)) {
                    $this->line("   ✅ Password '{$password}': WORKS");
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                $this->line("   ❌ None of the common passwords work for this user");
            }

            $this->newLine();
        }

        // Show login URL
        $this->info('🌐 Login URL: http://127.0.0.1:8000/login');
        $this->info('📝 Try using the credentials shown above');
    }
}
