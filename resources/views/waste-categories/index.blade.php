@extends('layouts.app')

@section('title', 'Kategori Sampah - EcoPoint')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header Section -->
    <div class="relative overflow-hidden bg-gradient-to-r from-blue-600 via-blue-500 to-indigo-500 rounded-3xl p-8 mb-8 text-white">
        <div class="absolute inset-0 bg-black/10"></div>
        <div class="absolute top-0 right-0 transform translate-x-16 -translate-y-8">
            <div class="w-64 h-64 rounded-full bg-white/10 blur-3xl"></div>
        </div>
        <div class="relative z-10">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold mb-2">Kategori Sampah</h1>
                    <p class="text-white/90 text-lg">Kelola kategori sampah dan harga per kilogram</p>
                </div>
                <div class="hidden md:block">
                    <div class="w-32 h-32 relative">
                        <div class="absolute inset-0 rounded-full bg-white/20 animate-pulse"></div>
                        <div class="absolute inset-4 rounded-full bg-white/30 flex items-center justify-center">
                            <i class="fas fa-tags text-white text-3xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-tags text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Kategori</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['total'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-dollar-sign text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Rata-rata Harga</p>
                    <p class="text-2xl font-semibold text-gray-900">Rp {{ number_format($stats['avg_price'] ?? 0, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-crown text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Harga Tertinggi</p>
                    <p class="text-2xl font-semibold text-gray-900">Rp {{ number_format($stats['highest_price'] ?? 0, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-chart-line text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Penggunaan</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_usage'] ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 mb-8">
        <div class="p-6">
            <form method="GET" action="{{ route('waste-categories.index') }}" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Cari kategori sampah..." 
                               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                    </div>
                </div>
                
                <div class="flex gap-2">
                    <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors">
                        <i class="fas fa-search mr-2"></i>Cari
                    </button>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('waste-categories.create') }}" 
                           class="px-6 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-colors">
                            <i class="fas fa-plus mr-2"></i>Tambah Kategori
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Categories Grid -->
    @if($wasteCategories->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            @foreach($wasteCategories as $category)
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300 group">
                    <div class="p-6">
                        <!-- Category Header -->
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-gradient-to-r from-blue-100 to-indigo-100 text-blue-600">
                                    <i class="{{ $category->icon ?? 'fas fa-recycle' }} text-xl"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $category->name }}</h3>
                                    <p class="text-sm text-gray-500">{{ $category->transaction_details_count ?? 0 }} transaksi</p>
                                </div>
                            </div>
                            @if(auth()->user()->isAdmin())
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('waste-categories.edit', $category) }}" 
                                       class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('waste-categories.destroy', $category) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                onclick="return confirm('Yakin ingin menghapus kategori ini?')"
                                                class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>

                        <!-- Price Display -->
                        <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl p-4 mb-4">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600 font-medium">Harga per KG</span>
                                <span class="text-2xl font-bold text-green-600">
                                    Rp {{ number_format($category->price_per_kg, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <!-- Description -->
                        @if($category->description)
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $category->description }}</p>
                        @endif

                        <!-- Actions -->
                        <div class="flex items-center justify-between">
                            <a href="{{ route('waste-categories.show', $category) }}" 
                               class="text-blue-600 hover:text-blue-700 font-medium text-sm flex items-center">
                                <i class="fas fa-eye mr-1"></i> Lihat Detail
                            </a>
                            <div class="text-xs text-gray-500">
                                ID: {{ $category->id }}
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="flex justify-center">
            {{ $wasteCategories->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-12 text-center">
            <div class="w-24 h-24 mx-auto mb-6 p-6 bg-gray-100 rounded-full">
                <i class="fas fa-tags text-gray-400 text-4xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum ada kategori sampah</h3>
            <p class="text-gray-600 mb-6">Mulai tambahkan kategori sampah untuk sistem bank sampah Anda.</p>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('waste-categories.create') }}" 
                   class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors">
                    <i class="fas fa-plus mr-2"></i>Tambah Kategori Pertama
                </a>
            @endif
        </div>
    @endif
</div>
@endsection
