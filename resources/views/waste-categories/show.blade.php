@extends('layouts.app')

@section('title', $wasteCategory->name . ' - EcoPoint')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <a href="{{ route('waste-categories.index') }}" 
                   class="p-2 text-gray-600 hover:text-gray-900 rounded-lg mr-4">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                        <i class="{{ $wasteCategory->icon ?? 'fas fa-recycle' }} text-blue-600 mr-3"></i>
                        {{ $wasteCategory->name }}
                    </h1>
                    <p class="text-gray-600 mt-1">Detail kategori sampah dan statistik penggunaan</p>
                </div>
            </div>
            @if(auth()->user()->isAdmin())
                <div class="flex space-x-3">
                    <a href="{{ route('waste-categories.edit', $wasteCategory) }}" 
                       class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors">
                        <i class="fas fa-edit mr-2"></i>Edit Kategori
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-dollar-sign text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Harga per KG</p>
                    <p class="text-2xl font-semibold text-gray-900">Rp {{ number_format($wasteCategory->price_per_kg, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-exchange-alt text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Transaksi</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_transactions'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-weight text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Berat</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['total_weight'] ?? 0, 1) }} kg</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-coins text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Points</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['total_points'] ?? 0, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Information -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Category Details -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Informasi Kategori</h2>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-2">Nama Kategori</label>
                        <p class="text-lg text-gray-900">{{ $wasteCategory->name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-2">Harga per Kilogram</label>
                        <p class="text-lg text-gray-900">Rp {{ number_format($wasteCategory->price_per_kg, 0, ',', '.') }}</p>
                    </div>

                    @if($wasteCategory->description)
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-2">Deskripsi</label>
                            <p class="text-gray-900">{{ $wasteCategory->description }}</p>
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-2">Icon</label>
                        <div class="flex items-center">
                            <i class="{{ $wasteCategory->icon ?? 'fas fa-recycle' }} text-2xl text-blue-600 mr-3"></i>
                            <span class="text-gray-900">{{ $wasteCategory->icon ?? 'fas fa-recycle' }}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-2">ID Kategori</label>
                            <p class="text-gray-900">#{{ $wasteCategory->id }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-2">Dibuat</label>
                            <p class="text-gray-900">{{ $wasteCategory->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="space-y-6">
            <!-- Usage Statistics -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistik Penggunaan</h3>
                
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Rata-rata Berat</span>
                        <span class="font-semibold">{{ number_format($stats['avg_weight'] ?? 0, 2) }} kg</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Points per KG</span>
                        <span class="font-semibold">{{ number_format($wasteCategory->price_per_kg, 0, ',', '.') }}</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Status</span>
                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">Aktif</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            @if(auth()->user()->isAdmin())
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Aksi Cepat</h3>
                    
                    <div class="space-y-3">
                        <a href="{{ route('waste-categories.edit', $wasteCategory) }}" 
                           class="w-full flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-edit mr-2"></i>Edit Kategori
                        </a>
                        
                        <a href="{{ route('transactions.index', ['category' => $wasteCategory->id]) }}" 
                           class="w-full flex items-center justify-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                            <i class="fas fa-list mr-2"></i>Lihat Transaksi
                        </a>
                        
                        <form action="{{ route('waste-categories.destroy', $wasteCategory) }}" method="POST" class="w-full">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Yakin ingin menghapus kategori ini? Tindakan ini tidak dapat dibatalkan.')"
                                    class="w-full flex items-center justify-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                                <i class="fas fa-trash mr-2"></i>Hapus Kategori
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
