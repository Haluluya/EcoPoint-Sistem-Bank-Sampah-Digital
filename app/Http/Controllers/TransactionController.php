<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\WasteBank;
use App\Models\WasteCategory;
use App\Models\User;
use Carbon\Carbon;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Transaction::with(['user', 'wasteBank', 'details.wasteCategory']);

        // Filter berdasarkan role
        if ($user->role === 'nasabah') {
            $query->where('user_id', $user->id);
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        // Filter berdasarkan bank sampah
        if ($request->filled('waste_bank_id')) {
            $query->where('waste_bank_id', $request->waste_bank_id);
        }

        $transactions = $query->latest('date')->paginate(10);
        $wasteBanks = WasteBank::all();

        return view('transactions.index', compact('transactions', 'wasteBanks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $wasteBanks = WasteBank::all();
        $wasteCategories = WasteCategory::all();

        return view('transactions.create', compact('wasteBanks', 'wasteCategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'waste_bank_id' => 'required|exists:waste_banks,id',
            'date' => 'required|date|before_or_equal:today',
            'items' => 'required|array|min:1',
            'items.*.waste_category_id' => 'required|exists:waste_categories,id',
            'items.*.weight' => 'required|numeric|min:0.1|max:1000',
        ]);

        DB::transaction(function () use ($request) {
            // Calculate totals
            $totalWeight = 0;
            $totalPoints = 0;

            foreach ($request->items as $item) {
                $category = WasteCategory::find($item['waste_category_id']);
                $weight = floatval($item['weight']);
                $points = intval($weight * $category->price_per_kg);

                $totalWeight += $weight;
                $totalPoints += $points;
            }

            // Create transaction
            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'waste_bank_id' => $request->waste_bank_id,
                'date' => $request->date,
                'status' => 'pending',
                'total_weight' => $totalWeight,
                'points' => $totalPoints,
            ]);

            // Create transaction details
            foreach ($request->items as $item) {
                $category = WasteCategory::find($item['waste_category_id']);
                $weight = floatval($item['weight']);
                $points = intval($weight * $category->price_per_kg);

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'waste_category_id' => $item['waste_category_id'],
                    'weight' => $weight,
                    'price' => $category->price_per_kg,
                    'points' => $points,
                ]);
            }
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dibuat dan sedang menunggu persetujuan admin.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        // Check authorization
        $user = Auth::user();
        if ($user->role === 'nasabah' && $transaction->user_id !== $user->id) {
            abort(403);
        }

        $transaction->load(['user', 'wasteBank', 'details.wasteCategory']);

        return view('transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        // Only admin can edit transactions
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $wasteBanks = WasteBank::all();
        $wasteCategories = WasteCategory::all();
        $transaction->load('details.wasteCategory');

        return view('transactions.edit', compact('transaction', 'wasteBanks', 'wasteCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        // Only admin can update transactions
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $oldStatus = $transaction->status;
        $transaction->update(['status' => $request->status]);

        // Get points value and ensure it's numeric
        $points = is_numeric($transaction->points) ? (int)$transaction->points : 0;

        // If approved, add points to user balance
        if ($request->status === 'approved' && $oldStatus !== 'approved' && $points > 0) {
            $transaction->user->increment('points_balance', $points);
        }

        // If rejected after being approved, deduct points
        if ($request->status === 'rejected' && $oldStatus === 'approved' && $points > 0) {
            $transaction->user->decrement('points_balance', $points);
        }

        // If changed from pending to approved, deduct points
        if ($request->status === 'pending' && $oldStatus === 'approved' && $points > 0) {
            $transaction->user->decrement('points_balance', $points);
        }

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Status transaksi berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        // Only admin can delete transactions
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        // If transaction was approved, deduct points from user
        if ($transaction->status === 'approved') {
            $points = is_numeric($transaction->points) ? (int)$transaction->points : 0;
            if ($points > 0) {
                $transaction->user->decrement('points_balance', $points);
            }
        }

        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}
