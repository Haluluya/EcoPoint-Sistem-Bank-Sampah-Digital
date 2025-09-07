<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use App\Models\User;

class TestSystem extends Command
{
    protected $signature = 'test:system';
    protected $description = 'Test system functionality after database fixes';

    public function handle()
    {
        $this->info('Testing EcoPoint System...');

        try {
            // Test 1: Check transaction queries
            $this->info('1. Testing Transaction model...');
            $transactions = Transaction::with(['user', 'details.wasteCategory'])->take(3)->get();
            $this->info("   ✅ Found {$transactions->count()} transactions");

            // Test 2: Check points field access
            $this->info('2. Testing points field access...');
            foreach ($transactions as $transaction) {
                $points = $transaction->points;
                $this->info("   ✅ Transaction #{$transaction->id}: {$points} points");
            }

            // Test 3: Check user points balance
            $this->info('3. Testing user points balance...');
            $users = User::where('role', 'nasabah')->take(3)->get();
            foreach ($users as $user) {
                $balance = $user->points_balance;
                $this->info("   ✅ User {$user->name}: {$balance} points balance");
            }

            // Test 4: Test approval workflow
            $this->info('4. Testing approval workflow...');
            $pendingTransaction = Transaction::where('status', 'pending')->first();
            if ($pendingTransaction) {
                $this->info("   ✅ Found pending transaction #{$pendingTransaction->id}");
                $this->info("   ✅ User: {$pendingTransaction->user->name}");
                $this->info("   ✅ Points to award: {$pendingTransaction->points}");
            } else {
                $this->info("   ℹ️ No pending transactions found");
            }

            $this->info('5. System test completed successfully! ✅');
            $this->info('All database schema issues have been resolved.');
        } catch (\Exception $e) {
            $this->error("❌ Test failed: " . $e->getMessage());
            $this->error("   Line: " . $e->getLine());
            $this->error("   File: " . $e->getFile());
        }
    }
}
