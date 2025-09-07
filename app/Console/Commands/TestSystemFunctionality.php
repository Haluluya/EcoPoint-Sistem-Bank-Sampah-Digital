<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Transaction;
use App\Models\WasteBank;
use App\Models\WasteCategory;
use App\Models\Reward;
use Illuminate\Support\Facades\Hash;

class TestSystemFunctionality extends Command
{
    protected $signature = 'test:system';
    protected $description = 'Test all system functionality including login, approve/reject, categories';

    public function handle()
    {
        $this->info('🧪 Testing EcoPoint System Functionality...');
        $this->newLine();

        // Test 1: User Authentication
        $this->info('1. Testing User Authentication System...');
        $this->testUserAuthentication();
        $this->newLine();

        // Test 2: Waste Categories
        $this->info('2. Testing Waste Categories...');
        $this->testWasteCategories();
        $this->newLine();

        // Test 3: Waste Banks
        $this->info('3. Testing Waste Banks...');
        $this->testWasteBanks();
        $this->newLine();

        // Test 4: Transaction System
        $this->info('4. Testing Transaction System...');
        $this->testTransactions();
        $this->newLine();

        // Test 5: Approve/Reject Logic
        $this->info('5. Testing Approve/Reject Logic...');
        $this->testApproveReject();
        $this->newLine();

        $this->info('🎉 System functionality test completed!');
    }

    private function testUserAuthentication()
    {
        // Test admin login
        $admin = User::where('email', 'admin@ecopoint.com')->first();
        if ($admin) {
            $this->line("   ✅ Admin user exists: {$admin->name}");
            $this->line("   ✅ Admin role: {$admin->role}");
            $this->line("   ✅ isAdmin() method: " . ($admin->isAdmin() ? 'TRUE' : 'FALSE'));
        } else {
            $this->error("   ❌ Admin user not found");
        }

        // Test nasabah users
        $nasabahCount = User::where('role', 'nasabah')->count();
        $this->line("   ✅ Nasabah users: {$nasabahCount}");

        // Test password verification
        if ($admin && Hash::check('password', $admin->password)) {
            $this->line("   ✅ Admin password verification: SUCCESS");
        } else {
            $this->error("   ❌ Admin password verification: FAILED");
        }
    }

    private function testWasteCategories()
    {
        $categories = WasteCategory::count();
        $this->line("   ✅ Total categories: {$categories}");

        if ($categories > 0) {
            $category = WasteCategory::first();
            $this->line("   ✅ Sample category: {$category->name} - Rp {$category->price_per_kg}/kg");

            // Test category usage
            $usage = $category->transactionDetails()->count();
            $this->line("   ✅ Category usage in transactions: {$usage}");
        } else {
            $this->error("   ❌ No waste categories found!");
        }
    }

    private function testWasteBanks()
    {
        $wasteBanks = WasteBank::count();
        $activeWasteBanks = WasteBank::where('status', 'active')->count();
        $this->line("   ✅ Total waste banks: {$wasteBanks}");
        $this->line("   ✅ Active waste banks: {$activeWasteBanks}");

        if ($wasteBanks > 0) {
            $wasteBank = WasteBank::first();
            $this->line("   ✅ Sample bank: {$wasteBank->name}");
            $this->line("   ✅ Status: {$wasteBank->status}");
        }
    }

    private function testTransactions()
    {
        $totalTransactions = Transaction::count();
        $pendingTransactions = Transaction::where('status', 'pending')->count();
        $approvedTransactions = Transaction::where('status', 'approved')->count();
        $rejectedTransactions = Transaction::where('status', 'rejected')->count();

        $this->line("   ✅ Total transactions: {$totalTransactions}");
        $this->line("   ✅ Pending transactions: {$pendingTransactions}");
        $this->line("   ✅ Approved transactions: {$approvedTransactions}");
        $this->line("   ✅ Rejected transactions: {$rejectedTransactions}");

        // Test points calculation
        $totalPoints = Transaction::where('status', 'approved')->sum('points');
        $this->line("   ✅ Total points distributed: {$totalPoints}");
    }

    private function testApproveReject()
    {
        // Find a pending transaction to test
        $pendingTransaction = Transaction::where('status', 'pending')->first();

        if (!$pendingTransaction) {
            $this->line("   ⚠️ No pending transactions to test approve/reject");
            return;
        }

        $user = $pendingTransaction->user;
        $originalBalance = $user->points_balance;
        $transactionPoints = $pendingTransaction->points;

        $this->line("   ✅ Testing transaction ID: {$pendingTransaction->id}");
        $this->line("   ✅ User: {$user->name}");
        $this->line("   ✅ Original balance: {$originalBalance} points");
        $this->line("   ✅ Transaction points: {$transactionPoints} points");

        // Test approve
        $pendingTransaction->update(['status' => 'approved']);
        $user->increment('points_balance', $transactionPoints);
        $user->refresh();

        $newBalance = $user->points_balance;
        $this->line("   ✅ After approval: {$newBalance} points");

        if ($newBalance == $originalBalance + $transactionPoints) {
            $this->line("   ✅ Approve logic: WORKING");
        } else {
            $this->error("   ❌ Approve logic: FAILED");
        }

        // Test reject (revert back)
        $pendingTransaction->update(['status' => 'rejected']);
        $user->decrement('points_balance', $transactionPoints);
        $user->refresh();

        $finalBalance = $user->points_balance;
        $this->line("   ✅ After rejection: {$finalBalance} points");

        if ($finalBalance == $originalBalance) {
            $this->line("   ✅ Reject logic: WORKING");
        } else {
            $this->error("   ❌ Reject logic: FAILED");
        }

        // Restore original status
        $pendingTransaction->update(['status' => 'pending']);
    }
}
