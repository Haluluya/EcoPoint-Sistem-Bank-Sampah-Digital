<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use App\Models\WasteBank;
use App\Models\WasteCategory;
use Carbon\Carbon;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $nasabahUsers = User::where('role', 'nasabah')->get();
        $wasteBanks = WasteBank::all();
        $wasteCategories = WasteCategory::all();

        // Create 20 dummy transactions
        for ($i = 1; $i <= 20; $i++) {
            $user = $nasabahUsers->random();
            $wasteBank = $wasteBanks->random();
            $date = Carbon::now()->subDays(rand(1, 90));

            $transaction = Transaction::create([
                'user_id' => $user->id,
                'waste_bank_id' => $wasteBank->id,
                'date' => $date,
                'status' => ['pending', 'approved', 'rejected'][rand(0, 2)],
                'total_weight' => 0, // Will be calculated
                'points' => 0, // Will be calculated
            ]);

            // Add 1-3 transaction details per transaction
            $detailCount = rand(1, 3);
            $totalWeight = 0;
            $totalPoints = 0;

            for ($j = 0; $j < $detailCount; $j++) {
                $category = $wasteCategories->random();
                $weight = rand(1, 10) + (rand(0, 99) / 100); // Random weight between 1-10.99 kg
                $points = intval($weight * $category->price_per_kg);

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'waste_category_id' => $category->id,
                    'weight' => $weight,
                    'price' => $category->price_per_kg,
                    'points' => $points,
                ]);

                $totalWeight += $weight;
                $totalPoints += $points;
            }

            // Update transaction totals
            $transaction->update([
                'total_weight' => $totalWeight,
                'points' => $totalPoints,
            ]);

            // If transaction is approved, add points to user balance
            if ($transaction->status === 'approved') {
                $user->increment('points_balance', $totalPoints);
            }
        }
    }
}
