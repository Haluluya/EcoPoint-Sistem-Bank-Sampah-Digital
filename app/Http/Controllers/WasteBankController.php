<?php

namespace App\Http\Controllers;

use App\Models\WasteBank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WasteBankController extends Controller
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
        $query = WasteBank::with(['transactions' => function ($q) {
            $q->where('status', 'approved');
        }]);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Location filter
        if ($request->filled('location')) {
            $query->where('address', 'like', "%{$request->get('location')}%");
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        // Sort by
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');

        if ($sortBy === 'transactions_count') {
            $query->withCount(['transactions' => function ($q) {
                $q->where('status', 'approved');
            }])->orderBy('transactions_count', $sortOrder);
        } else {
            $query->orderBy($sortBy, $sortOrder);
        }

        $wasteBanks = $query->paginate(12)->appends($request->query());

        // Statistics for dashboard
        $stats = [
            'total' => WasteBank::count(),
            'active' => WasteBank::where('status', 'active')->count(),
            'inactive' => WasteBank::where('status', 'inactive')->count(),
            'transactions_total' => WasteBank::withSum(['transactions' => function ($q) {
                $q->where('status', 'approved');
            }], 'points')->get()->sum('transactions_sum_points'),
        ];

        // Get unique locations for filter
        $locations = WasteBank::selectRaw('
            TRIM(SUBSTRING_INDEX(address, ",", -1)) as location
        ')
            ->distinct()
            ->pluck('location')
            ->filter()
            ->sort()
            ->values();

        return view('waste-banks.index', compact('wasteBanks', 'stats', 'locations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('waste-banks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:waste_banks',
            'address' => 'required|string|max:500',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'manager_name' => 'nullable|string|max:255',
            'operating_hours' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'status' => 'required|in:active,inactive',
        ]);

        $wasteBank = WasteBank::create($validatedData);

        return redirect()
            ->route('waste-banks.show', $wasteBank)
            ->with('success', 'Bank sampah berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(WasteBank $wasteBank)
    {
        $wasteBank->load([
            'transactions' => function ($query) {
                $query->with(['user', 'details.wasteCategory'])
                    ->latest()
                    ->limit(10);
            }
        ]);

        // Statistics
        $stats = [
            'total_transactions' => $wasteBank->transactions()->where('status', 'approved')->count(),
            'total_points' => $wasteBank->transactions()->where('status', 'approved')->sum('points'),
            'total_weight' => $wasteBank->transactions()->where('status', 'approved')->sum('total_weight'),
            'active_users' => $wasteBank->transactions()
                ->where('status', 'approved')
                ->distinct('user_id')
                ->count('user_id'),
            'monthly_transactions' => $wasteBank->transactions()
                ->where('status', 'approved')
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->count(),
            'monthly_points' => $wasteBank->transactions()
                ->where('status', 'approved')
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->sum('points'),
        ];

        // Chart data for last 12 months
        $chartData = collect(range(11, 0))->map(function ($monthsBack) use ($wasteBank) {
            $date = now()->subMonths($monthsBack);
            return [
                'month' => $date->format('M Y'),
                'transactions' => $wasteBank->transactions()
                    ->where('status', 'approved')
                    ->whereMonth('date', $date->month)
                    ->whereYear('date', $date->year)
                    ->count(),
                'points' => $wasteBank->transactions()
                    ->where('status', 'approved')
                    ->whereMonth('date', $date->month)
                    ->whereYear('date', $date->year)
                    ->sum('points'),
            ];
        });

        return view('waste-banks.show', compact('wasteBank', 'stats', 'chartData'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WasteBank $wasteBank)
    {
        return view('waste-banks.edit', compact('wasteBank'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WasteBank $wasteBank)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:waste_banks,name,' . $wasteBank->id,
            'address' => 'required|string|max:500',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'manager_name' => 'nullable|string|max:255',
            'operating_hours' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'status' => 'required|in:active,inactive',
        ]);

        $wasteBank->update($validatedData);

        return redirect()
            ->route('waste-banks.show', $wasteBank)
            ->with('success', 'Bank sampah berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WasteBank $wasteBank)
    {
        // Check if bank has transactions
        if ($wasteBank->transactions()->exists()) {
            return redirect()
                ->route('waste-banks.index')
                ->with('error', 'Bank sampah tidak dapat dihapus karena memiliki riwayat transaksi.');
        }

        $wasteBank->delete();

        return redirect()
            ->route('waste-banks.index')
            ->with('success', 'Bank sampah berhasil dihapus!');
    }

    /**
     * Get waste banks for map view
     */
    public function map()
    {
        $wasteBanks = WasteBank::where('status', 'active')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->with(['transactions' => function ($q) {
                $q->where('status', 'approved');
            }])
            ->get();

        return view('waste-banks.map', compact('wasteBanks'));
    }

    /**
     * API endpoint for map markers
     */
    public function mapData()
    {
        $wasteBanks = WasteBank::where('status', 'active')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->withCount(['transactions' => function ($q) {
                $q->where('status', 'approved');
            }])
            ->get()
            ->map(function ($bank) {
                return [
                    'id' => $bank->id,
                    'name' => $bank->name,
                    'address' => $bank->address,
                    'latitude' => (float) $bank->latitude,
                    'longitude' => (float) $bank->longitude,
                    'phone' => $bank->phone,
                    'operating_hours' => $bank->operating_hours,
                    'transactions_count' => $bank->transactions_count,
                    'url' => route('waste-banks.show', $bank),
                ];
            });

        return response()->json($wasteBanks);
    }

    /**
     * Toggle status
     */
    public function toggleStatus(WasteBank $wasteBank)
    {
        $wasteBank->update([
            'status' => $wasteBank->status === 'active' ? 'inactive' : 'active'
        ]);

        $status = $wasteBank->status === 'active' ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->back()
            ->with('success', "Bank sampah berhasil {$status}!");
    }
}
