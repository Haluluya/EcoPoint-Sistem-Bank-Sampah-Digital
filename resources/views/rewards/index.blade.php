@extends('layouts.app')

@section('title', 'Katalog Reward - EcoPoint')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Hero Header -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-purple-600 via-pink-600 to-red-600 p-8 mb-8">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"%3E%3Cg fill-opacity="0.1"%3E%3Cpolygon fill="%23ffffff" points="50 0 60 40 100 50 60 60 50 100 40 60 0 50 40 40"/%3E%3C/g%3E%3C/svg%3E')] opacity-20"></div>
        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white/10 rounded-full blur-2xl animate-pulse"></div>
        <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-32 h-32 bg-white/10 rounded-full blur-3xl animate-float-reverse"></div>
        
        <div class="relative z-10">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-white mb-2">Katalog Reward</h1>
                    <p class="text-pink-100 text-lg">Tukar poin Anda dengan berbagai reward menarik</p>
                </div>
                <div class="mt-6 sm:mt-0 flex flex-col sm:flex-row items-center space-y-3 sm:space-y-0 sm:space-x-4">
                    <!-- User Points Display -->
                    <div class="bg-white/20 backdrop-blur-sm border border-white/30 text-white px-6 py-4 rounded-2xl shadow-lg min-w-[200px]">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-yellow-400 rounded-full flex items-center justify-center shadow-lg">
                                <i class="fas fa-coins text-yellow-800 text-lg"></i>
                            </div>
                            <div class="flex-1">
                                <div class="text-xs text-white/80 uppercase tracking-wide">Poin Anda</div>
                                <div class="font-bold text-xl text-yellow-100">{{ number_format(Auth::user()->points_balance ?? 0) }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('rewards.my-redemptions') }}" 
                       class="bg-white/20 backdrop-blur-sm border border-white/30 text-white px-6 py-4 rounded-2xl shadow-lg hover:bg-white/30 transition-all duration-300 flex items-center space-x-3 min-w-[200px] group">
                        <div class="w-10 h-10 bg-gray-600 rounded-full flex items-center justify-center shadow-lg group-hover:bg-gray-500 transition-colors">
                            <i class="fas fa-history text-white text-lg"></i>
                        </div>
                        <div class="flex-1">
                            <div class="text-xs text-white/80 uppercase tracking-wide">Riwayat</div>
                            <div class="font-bold text-lg text-white">Penukaran</div>
                        </div>
                    </a>
                    
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('rewards.create') }}" 
                           class="bg-white/20 backdrop-blur-sm border border-white/30 text-white px-6 py-4 rounded-2xl shadow-lg hover:bg-white/30 transition-all duration-300 flex items-center space-x-3 min-w-[200px] group">
                            <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center shadow-lg group-hover:bg-green-500 transition-colors">
                                <i class="fas fa-plus text-white text-lg"></i>
                            </div>
                            <div class="flex-1">
                                <div class="text-xs text-white/80 uppercase tracking-wide">Tambah</div>
                                <div class="font-bold text-lg text-white">Reward</div>
                            </div>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Statistics -->
    @if(auth()->user()->role === 'admin' && !empty($stats))
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="card-glass card-shadow-hover rounded-2xl p-6 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-20 h-20 bg-blue-500/10 rounded-full blur-xl"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-gift text-white text-xl"></i>
                        </div>
                        <div class="text-blue-500 text-sm font-medium bg-blue-50 px-2 py-1 rounded-lg">
                            Total
                        </div>
                    </div>
                    <div class="space-y-1">
                        <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['total_rewards']) }}</p>
                        <p class="text-sm text-gray-600 font-medium">Total Reward</p>
                        <p class="text-xs text-gray-500">Semua kategori</p>
                    </div>
                </div>
            </div>

            <div class="card-glass card-shadow-hover rounded-2xl p-6 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-20 h-20 bg-green-500/10 rounded-full blur-xl"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-check-circle text-white text-xl"></i>
                        </div>
                        <div class="text-green-500 text-sm font-medium bg-green-50 px-2 py-1 rounded-lg">
                            Aktif
                        </div>
                    </div>
                    <div class="space-y-1">
                        <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['active_rewards']) }}</p>
                        <p class="text-sm text-gray-600 font-medium">Reward Aktif</p>
                        <p class="text-xs text-gray-500">Dapat ditukar</p>
                    </div>
                </div>
            </div>

            <div class="card-glass card-shadow-hover rounded-2xl p-6 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-20 h-20 bg-purple-500/10 rounded-full blur-xl"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-exchange-alt text-white text-xl"></i>
                        </div>
                        <div class="text-purple-500 text-sm font-medium bg-purple-50 px-2 py-1 rounded-lg">
                            Sukses
                        </div>
                    </div>
                    <div class="space-y-1">
                        <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['total_redemptions']) }}</p>
                        <p class="text-sm text-gray-600 font-medium">Total Penukaran</p>
                        <p class="text-xs text-gray-500">Berhasil ditukar</p>
                    </div>
                </div>
            </div>

            <div class="card-glass card-shadow-hover rounded-2xl p-6 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-20 h-20 bg-yellow-500/10 rounded-full blur-xl"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-clock text-white text-xl"></i>
                        </div>
                        <div class="text-yellow-600 text-sm font-medium bg-yellow-50 px-2 py-1 rounded-lg">
                            Pending
                        </div>
                    </div>
                    <div class="space-y-1">
                        <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['pending_redemptions']) }}</p>
                        <p class="text-sm text-gray-600 font-medium">Menunggu Konfirmasi</p>
                        <p class="text-xs text-gray-500">Perlu diproses</p>
                    </div>
                </div>
            </div>
            </div>
        </div>
    @endif

    <!-- Filters -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <form method="GET" action="{{ route('rewards.index') }}" class="grid grid-cols-1 md:grid-cols-6 gap-4">
            <!-- Search -->
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Cari</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" 
                       placeholder="Nama reward..."
                       class="w-full rounded-xl border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
            </div>

            <!-- Category -->
            <div>
                <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                <select name="category" id="category" 
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>
                            {{ ucfirst($category) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Min Points -->
            <div>
                <label for="min_points" class="block text-sm font-medium text-gray-700 mb-2">Min. Poin</label>
                <input type="number" name="min_points" id="min_points" value="{{ request('min_points') }}" 
                       min="0" placeholder="0"
                       class="w-full rounded-xl border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
            </div>

            <!-- Max Points -->
            <div>
                <label for="max_points" class="block text-sm font-medium text-gray-700 mb-2">Max. Poin</label>
                <input type="number" name="max_points" id="max_points" value="{{ request('max_points') }}" 
                       min="0" placeholder="999999"
                       class="w-full rounded-xl border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
            </div>

            <!-- Sort By -->
            <div>
                <label for="sort_by" class="block text-sm font-medium text-gray-700 mb-2">Urutkan</label>
                <select name="sort_by" id="sort_by" 
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                    <option value="points_required" {{ request('sort_by', 'points_required') === 'points_required' ? 'selected' : '' }}>Poin</option>
                    <option value="name" {{ request('sort_by') === 'name' ? 'selected' : '' }}>Nama</option>
                    <option value="created_at" {{ request('sort_by') === 'created_at' ? 'selected' : '' }}>Tanggal</option>
                </select>
                <input type="hidden" name="sort_order" value="{{ request('sort_order', 'asc') }}">
            </div>

            <!-- Actions -->
            <div class="flex items-end space-x-2">
                <button type="submit" 
                        class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-xl transition-colors duration-200">
                    Filter
                </button>
                <a href="{{ route('rewards.index') }}" 
                   class="px-4 py-2 border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium rounded-xl transition-colors duration-200">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Rewards Grid -->
    @if($rewards->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
            @foreach($rewards as $reward)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-200">
                    <!-- Image -->
                    <div class="h-48 bg-gradient-to-br from-green-100 to-emerald-100 flex items-center justify-center relative">
                        @if($reward->image_url)
                            <img src="{{ $reward->image_url }}" alt="{{ $reward->name }}" 
                                 class="w-full h-full object-cover">
                        @else
                            <div class="text-center">
                                <svg class="w-16 h-16 mx-auto text-green-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                <p class="text-green-600 font-medium">{{ $reward->category }}</p>
                            </div>
                        @endif
                        
                        <!-- Status Badge -->
                        @if($reward->status !== 'active')
                            <div class="absolute top-3 left-3">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    Tidak Aktif
                                </span>
                            </div>
                        @endif

                        <!-- Stock Badge -->
                        @if($reward->stock <= 0)
                            <div class="absolute top-3 right-3">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    Habis
                                </span>
                            </div>
                        @elseif($reward->stock <= 5)
                            <div class="absolute top-3 right-3">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    Terbatas
                                </span>
                            </div>
                        @endif
                    </div>

                    <!-- Content -->
                    <div class="p-6">
                        <div class="mb-4">
                            <h3 class="text-lg font-semibold text-gray-900 mb-1">{{ $reward->name }}</h3>
                            <p class="text-sm text-gray-600 line-clamp-2">{{ $reward->description }}</p>
                        </div>

                        <!-- Points Required -->
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-2">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                <span class="text-lg font-bold text-green-600">{{ number_format($reward->points_required) }} poin</span>
                            </div>
                            <span class="text-sm text-gray-500">Stok: {{ $reward->stock }}</span>
                        </div>

                        <!-- Action Button -->
                        <div class="space-y-2">
                            <a href="{{ route('rewards.show', $reward) }}" 
                               class="inline-flex items-center justify-center w-full px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-xl transition-colors duration-200">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                Lihat Detail
                            </a>

                            <!-- Quick Redeem for eligible rewards -->
                            @if($userPoints >= $reward->points_required && $reward->stock > 0 && $reward->status === 'active' && auth()->user()->role !== 'admin')
                                <form action="{{ route('rewards.redeem', $reward) }}" method="POST" class="inline w-full">
                                    @csrf
                                    <button type="submit" 
                                            onclick="return confirm('Apakah Anda yakin ingin menukar {{ $reward->points_required }} poin dengan {{ $reward->name }}?')"
                                            class="inline-flex items-center justify-center w-full px-4 py-2 border border-green-600 hover:bg-green-50 text-green-600 font-medium rounded-xl transition-colors duration-200">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                        </svg>
                                        Tukar Sekarang
                                    </button>
                                </form>
                            @elseif(auth()->user()->role !== 'admin')
                                <div class="text-center py-2">
                                    @if($userPoints < $reward->points_required)
                                        <span class="text-sm text-red-600">Poin tidak mencukupi</span>
                                    @elseif($reward->stock <= 0)
                                        <span class="text-sm text-gray-600">Stok habis</span>
                                    @else
                                        <span class="text-sm text-gray-600">Tidak tersedia</span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $rewards->links() }}
        </div>
    @else
        <div class="text-center py-12">
            <div class="w-24 h-24 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-4">
                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum ada reward tersedia</h3>
            <p class="text-gray-600 mb-6">Reward akan segera hadir. Tetap kumpulkan poin Anda!</p>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('rewards.create') }}" 
                   class="inline-flex items-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-xl transition-colors duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Tambah Reward Pertama
                </a>
            @endif
        </div>
    @endif
</div>
@endsection
