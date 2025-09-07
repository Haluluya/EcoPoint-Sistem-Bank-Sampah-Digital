<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;
use App\Models\WasteBank;
use App\Models\WasteCategory;
use App\Models\User;
use App\Models\Reward;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } else {
            return $this->nasabahDashboard();
        }
    }

    private function adminDashboard()
    {
        $totalUsers = User::where('role', 'nasabah')->count();
        $totalTransactions = Transaction::count();
        $totalWasteBanks = WasteBank::count();
        $totalPoints = Transaction::where('status', 'approved')->sum('points');

        // Recent transactions
        $recentTransactions = Transaction::with(['user', 'wasteBank'])
            ->latest()
            ->take(5)
            ->get();

        // Monthly transaction data for chart
        $monthlyData = Transaction::selectRaw('MONTH(date) as month, COUNT(*) as count')
            ->whereYear('date', Carbon::now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Top users by points
        $topUsers = User::where('role', 'nasabah')
            ->orderBy('points_balance', 'desc')
            ->take(5)
            ->get();

        return view('dashboard.admin', compact(
            'totalUsers',
            'totalTransactions',
            'totalWasteBanks',
            'totalPoints',
            'recentTransactions',
            'monthlyData',
            'topUsers'
        ));
    }

    private function nasabahDashboard()
    {
        $user = Auth::user();

        // User stats
        $totalTransactions = Transaction::where('user_id', $user->id)->count();
        $approvedTransactions = Transaction::where('user_id', $user->id)
            ->where('status', 'approved')
            ->count();
        $totalWeight = Transaction::where('user_id', $user->id)
            ->where('status', 'approved')
            ->sum('total_weight');

        // Recent transactions
        $recentTransactions = Transaction::with(['wasteBank', 'transactionDetails.wasteCategory'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        // Available rewards user can afford
        $availableRewards = Reward::where('points_required', '<=', $user->points_balance)
            ->where('stock', '>', 0)
            ->take(4)
            ->get();

        // Nearby waste banks
        $nearbyWasteBanks = WasteBank::take(5)->get();

        // CO2 saved calculation (rough estimate: 1kg waste = 0.5kg CO2 saved)
        $co2Saved = $totalWeight * 0.5;

        return view('dashboard.nasabah', compact(
            'totalTransactions',
            'approvedTransactions',
            'totalWeight',
            'co2Saved',
            'recentTransactions',
            'availableRewards',
            'nearbyWasteBanks'
        ));
    }
}
