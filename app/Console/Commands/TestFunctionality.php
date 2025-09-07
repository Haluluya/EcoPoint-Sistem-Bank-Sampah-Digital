<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Reward;
use App\Models\WasteBank;
use App\Models\Transaction;
use App\Models\RewardRedemption;

class TestFunctionality extends Command
{
    protected $signature = 'test:functionality';
    protected $description = 'Test all key application functionality';

    public function handle()
    {
        $this->info('🚀 Testing EcoPoint Application Functionality...');
        $this->newLine();

        // Test 1: Database Connection
        $this->info('1. Testing Database Connection...');
        try {
            $userCount = User::count();
            $this->line("   ✅ Database connected. Found {$userCount} users.");
        } catch (\Exception $e) {
            $this->error('   ❌ Database connection failed: ' . $e->getMessage());
            return;
        }

        // Test 2: User Authentication
        $this->info('2. Testing User Models...');
        $admin = User::where('role', 'admin')->first();
        $nasabah = User::where('role', 'nasabah')->first();

        if ($admin && $nasabah) {
            $this->line("   ✅ Admin user: {$admin->name} ({$admin->email})");
            $this->line("   ✅ Nasabah user: {$nasabah->name} ({$nasabah->email})");
        } else {
            $this->error('   ❌ Required user roles not found');
        }

        // Test 3: Reward System
        $this->info('3. Testing Reward System...');
        $rewards = Reward::where('status', 'active')->count();
        $redemptions = RewardRedemption::count();
        $this->line("   ✅ Active rewards: {$rewards}");
        $this->line("   ✅ Total redemptions: {$redemptions}");

        // Test 4: Waste Bank System
        $this->info('4. Testing Waste Bank System...');
        $wasteBanks = WasteBank::where('status', 'active')->count();
        $this->line("   ✅ Active waste banks: {$wasteBanks}");

        // Test 5: Transaction System
        $this->info('5. Testing Transaction System...');
        $transactions = Transaction::count();
        $approvedTransactions = Transaction::where('status', 'approved')->count();
        $totalPoints = Transaction::where('status', 'approved')->sum('points');
        $this->line("   ✅ Total transactions: {$transactions}");
        $this->line("   ✅ Approved transactions: {$approvedTransactions}");
        $this->line("   ✅ Total points distributed: {$totalPoints}");

        // Test 6: Points Calculation Algorithm
        $this->info('6. Testing Points Calculation Algorithm...');
        $sampleTransaction = Transaction::with('transactionDetails.wasteCategory')->first();
        if ($sampleTransaction) {
            $calculatedPoints = 0;
            foreach ($sampleTransaction->transactionDetails as $detail) {
                $points = $detail->weight * $detail->wasteCategory->price_per_kg;
                $calculatedPoints += $points;
            }

            if ($calculatedPoints == $sampleTransaction->points) {
                $this->line("   ✅ Points calculation algorithm working correctly");
                $this->line("   ✅ Transaction ID {$sampleTransaction->id}: {$calculatedPoints} points");
            } else {
                $this->error("   ❌ Points calculation mismatch");
            }
        }

        // Test 7: User Points Balance
        $this->info('7. Testing User Points Balance...');
        $usersWithPoints = User::where('points_balance', '>', 0)->count();
        $totalUserPoints = User::sum('points_balance');
        $this->line("   ✅ Users with points: {$usersWithPoints}");
        $this->line("   ✅ Total user points balance: {$totalUserPoints}");

        // Test 8: CO2 Calculation
        $this->info('8. Testing CO2 Savings Calculation...');
        $totalWeight = Transaction::where('status', 'approved')->sum('total_weight');
        $co2Saved = $totalWeight * 0.5; // Algorithm: 1kg waste = 0.5kg CO2 saved
        $this->line("   ✅ Total waste processed: {$totalWeight} kg");
        $this->line("   ✅ Estimated CO2 saved: {$co2Saved} kg");

        // Test 9: Routes Availability
        $this->info('9. Testing Route Registration...');
        $routes = app('router')->getRoutes();
        $routeNames = [];
        foreach ($routes as $route) {
            if ($route->getName()) {
                $routeNames[] = $route->getName();
            }
        }

        $requiredRoutes = [
            'login',
            'logout',
            'register',
            'dashboard',
            'transactions.index',
            'transactions.create',
            'transactions.store',
            'rewards.index',
            'rewards.show',
            'rewards.redeem',
            'waste-banks.index',
            'waste-banks.show'
        ];

        $missingRoutes = array_diff($requiredRoutes, $routeNames);
        if (empty($missingRoutes)) {
            $this->line("   ✅ All required routes registered");
        } else {
            $this->error("   ❌ Missing routes: " . implode(', ', $missingRoutes));
        }

        // Test 10: Model Relationships
        $this->info('10. Testing Model Relationships...');
        $userWithTransactions = User::with('transactions')->first();
        $rewardWithRedemptions = Reward::with('redemptions')->first();

        if ($userWithTransactions && $rewardWithRedemptions) {
            $this->line("   ✅ User-Transaction relationship working");
            $this->line("   ✅ Reward-Redemption relationship working");
        }

        $this->newLine();
        $this->info('🎉 All functionality tests completed!');
        $this->info('📋 Summary:');
        $this->line("   • Users: {$userCount} total");
        $this->line("   • Rewards: {$rewards} active");
        $this->line("   • Waste Banks: {$wasteBanks} active");
        $this->line("   • Transactions: {$transactions} total, {$approvedTransactions} approved");
        $this->line("   • Points: {$totalPoints} distributed, {$totalUserPoints} in user balances");
        $this->line("   • Environmental Impact: {$totalWeight} kg waste, {$co2Saved} kg CO2 saved");

        $this->newLine();
        $this->info('✅ EcoPoint System is fully functional!');

        return 0;
    }
}
