<?php

namespace App\Http\Controllers;

use App\Models\Reward;
use App\Models\RewardRedemption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RewardController extends Controller
{
    public function __construct()
    {
        // Middleware added in routes
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Reward::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category', $request->get('category'));
        }

        // Points range filter
        if ($request->filled('min_points')) {
            $query->where('points_required', '>=', $request->get('min_points'));
        }
        if ($request->filled('max_points')) {
            $query->where('points_required', '<=', $request->get('max_points'));
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        // For non-admin users, only show active rewards
        if (Auth::user()->role !== 'admin') {
            $query->where('status', 'active');
        }

        // Sort by
        $sortBy = $request->get('sort_by', 'points_required');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $rewards = $query->paginate(12)->appends($request->query());

        // Get available categories for filter
        $categories = Reward::distinct('category')->pluck('category')->filter()->sort()->values();

        // User's current points
        $userPoints = Auth::user()->points_balance ?? 0;

        // Statistics for admin
        $stats = [];
        if (Auth::user()->role === 'admin') {
            $stats = [
                'total_rewards' => Reward::count(),
                'active_rewards' => Reward::where('status', 'active')->count(),
                'total_redemptions' => RewardRedemption::count(),
                'pending_redemptions' => RewardRedemption::where('status', 'pending')->count(),
            ];
        }

        return view('rewards.index', compact('rewards', 'categories', 'userPoints', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('rewards.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'points_required' => 'required|integer|min:1',
            'stock' => 'required|integer|min:0',
            'category' => 'required|string|max:100',
            'image_url' => 'nullable|url|max:500',
            'terms_conditions' => 'nullable|string|max:2000',
            'status' => 'required|in:active,inactive',
        ]);

        $reward = Reward::create($validatedData);

        return redirect()
            ->route('rewards.show', $reward)
            ->with('success', 'Reward berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Reward $reward)
    {
        // Load recent redemptions
        $reward->load([
            'redemptions' => function ($query) {
                $query->with('user')
                    ->latest()
                    ->limit(10);
            }
        ]);

        // Statistics
        $stats = [
            'total_redemptions' => $reward->redemptions()->count(),
            'pending_redemptions' => $reward->redemptions()->where('status', 'pending')->count(),
            'completed_redemptions' => $reward->redemptions()->where('status', 'completed')->count(),
            'total_points_redeemed' => $reward->redemptions()->where('status', 'completed')->count() * $reward->points_required,
        ];

        // Check if user can redeem
        $userPoints = Auth::user()->points_balance ?? 0;
        $canRedeem = $userPoints >= $reward->points_required &&
            $reward->stock > 0 &&
            $reward->status === 'active';

        // Get related rewards
        $relatedRewards = Reward::where('id', '!=', $reward->id)
            ->where('status', 'active')
            ->where('stock', '>', 0)
            ->limit(3)
            ->get();

        return view('rewards.show', compact('reward', 'stats', 'canRedeem', 'userPoints', 'relatedRewards'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reward $reward)
    {
        return view('rewards.edit', compact('reward'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reward $reward)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'points_required' => 'required|integer|min:1',
            'stock' => 'required|integer|min:0',
            'category' => 'required|string|max:100',
            'image_url' => 'nullable|url|max:500',
            'terms_conditions' => 'nullable|string|max:2000',
            'status' => 'required|in:active,inactive',
        ]);

        $reward->update($validatedData);

        return redirect()
            ->route('rewards.show', $reward)
            ->with('success', 'Reward berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reward $reward)
    {
        // Check if reward has redemptions
        if ($reward->redemptions()->exists()) {
            return redirect()
                ->route('rewards.index')
                ->with('error', 'Reward tidak dapat dihapus karena sudah ada yang melakukan penukaran.');
        }

        $reward->delete();

        return redirect()
            ->route('rewards.index')
            ->with('success', 'Reward berhasil dihapus!');
    }

    /**
     * Redeem a reward
     */
    public function redeem(Request $request, Reward $reward)
    {
        $user = Auth::user();

        // Validate redemption
        if ($user->points_balance < $reward->points_required) {
            return redirect()
                ->back()
                ->with('error', 'Poin Anda tidak mencukupi untuk menukar reward ini.');
        }

        if ($reward->stock <= 0) {
            return redirect()
                ->back()
                ->with('error', 'Stok reward ini sudah habis.');
        }

        if ($reward->status !== 'active') {
            return redirect()
                ->back()
                ->with('error', 'Reward ini sedang tidak tersedia.');
        }

        DB::transaction(function () use ($user, $reward) {
            // Create redemption record
            RewardRedemption::create([
                'user_id' => $user->id,
                'reward_id' => $reward->id,
                'points_used' => $reward->points_required,
                'status' => 'pending',
                'redemption_date' => now(),
            ]);

            // Decrease user points
            $user->points_balance -= $reward->points_required;
            $user->save();

            // Decrease reward stock
            $reward->decrement('stock');
        });

        return redirect()
            ->route('rewards.show', $reward)
            ->with('success', 'Penukaran reward berhasil! Silakan tunggu konfirmasi dari admin.');
    }

    /**
     * Show user's redemption history
     */
    public function myRedemptions()
    {
        $redemptions = RewardRedemption::with('reward')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('rewards.my-redemptions', compact('redemptions'));
    }

    /**
     * Admin: Manage all redemptions
     */
    public function redemptions(Request $request)
    {
        $query = RewardRedemption::with(['user', 'reward']);

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('redemption_date', '>=', $request->get('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('redemption_date', '<=', $request->get('date_to'));
        }

        $redemptions = $query->latest()->paginate(15)->appends($request->query());

        $stats = [
            'total' => RewardRedemption::count(),
            'pending' => RewardRedemption::where('status', 'pending')->count(),
            'completed' => RewardRedemption::where('status', 'completed')->count(),
            'cancelled' => RewardRedemption::where('status', 'cancelled')->count(),
        ];

        return view('rewards.redemptions', compact('redemptions', 'stats'));
    }

    /**
     * Admin: Update redemption status
     */
    public function updateRedemption(Request $request, RewardRedemption $redemption)
    {
        $request->validate([
            'status' => 'required|in:pending,completed,cancelled',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $oldStatus = $redemption->status;
        $newStatus = $request->get('status');

        DB::transaction(function () use ($redemption, $request, $oldStatus, $newStatus) {
            // If changing from pending to cancelled, refund points and increase stock
            if ($oldStatus === 'pending' && $newStatus === 'cancelled') {
                $redemption->user->increment('points_balance', $redemption->points_used);
                $redemption->reward->increment('stock');
            }

            // If changing from cancelled back to pending/completed, deduct points and decrease stock
            if ($oldStatus === 'cancelled' && in_array($newStatus, ['pending', 'completed'])) {
                if ($redemption->user->points_balance < $redemption->points_used) {
                    throw new \Exception('User does not have enough points to restore this redemption.');
                }
                $redemption->user->decrement('points_balance', $redemption->points_used);
                $redemption->reward->decrement('stock');
            }

            $redemption->update([
                'status' => $newStatus,
                'admin_notes' => $request->get('admin_notes'),
                'processed_at' => now(),
            ]);
        });

        return redirect()
            ->back()
            ->with('success', 'Status penukaran berhasil diperbarui!');
    }
}
