<?php

namespace App\Http\Controllers;

use App\Models\WasteCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WasteCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = WasteCategory::withCount('transactionDetails');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sort by
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');

        if ($sortBy === 'usage_count') {
            $query->orderBy('transaction_details_count', $sortOrder);
        } else {
            $query->orderBy($sortBy, $sortOrder);
        }

        $wasteCategories = $query->paginate(12)->appends($request->query());

        // Statistics
        $stats = [
            'total' => WasteCategory::count(),
            'avg_price' => WasteCategory::avg('price_per_kg'),
            'highest_price' => WasteCategory::max('price_per_kg'),
            'total_usage' => WasteCategory::withCount('transactionDetails')->get()->sum('transaction_details_count'),
        ];

        return view('waste-categories.index', compact('wasteCategories', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('waste-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:waste_categories',
            'price_per_kg' => 'required|numeric|min:0|max:999999.99',
            'icon' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:1000',
        ]);

        WasteCategory::create($validatedData);

        return redirect()
            ->route('waste-categories.index')
            ->with('success', 'Kategori sampah berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(WasteCategory $wasteCategory)
    {
        $wasteCategory->loadCount('transactionDetails');

        // Get transaction statistics
        $stats = [
            'total_transactions' => $wasteCategory->transactionDetails()->count(),
            'total_weight' => $wasteCategory->transactionDetails()->sum('weight'),
            'total_points' => $wasteCategory->transactionDetails()->sum('points'),
            'avg_weight' => $wasteCategory->transactionDetails()->avg('weight'),
        ];

        return view('waste-categories.show', compact('wasteCategory', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WasteCategory $wasteCategory)
    {
        return view('waste-categories.edit', compact('wasteCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WasteCategory $wasteCategory)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:waste_categories,name,' . $wasteCategory->id,
            'price_per_kg' => 'required|numeric|min:0|max:999999.99',
            'icon' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:1000',
        ]);

        $wasteCategory->update($validatedData);

        return redirect()
            ->route('waste-categories.show', $wasteCategory)
            ->with('success', 'Kategori sampah berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WasteCategory $wasteCategory)
    {
        // Check if category is being used in transactions
        if ($wasteCategory->transactionDetails()->count() > 0) {
            return redirect()
                ->back()
                ->with('error', 'Kategori sampah tidak dapat dihapus karena sedang digunakan dalam transaksi!');
        }

        $wasteCategory->delete();

        return redirect()
            ->route('waste-categories.index')
            ->with('success', 'Kategori sampah berhasil dihapus!');
    }
}
