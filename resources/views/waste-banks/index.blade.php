@extends('layouts.app')

@section('title', 'Bank Sampah - EcoPoint')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Hero Header -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 p-8 mb-8">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"%3E%3Cg fill-opacity="0.1"%3E%3Cpolygon fill="%23ffffff" points="50 0 60 40 100 50 60 60 50 100 40 60 0 50 40 40"/%3E%3C/g%3E%3C/svg%3E')] opacity-20"></div>
        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white/10 rounded-full blur-2xl animate-pulse"></div>
        <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-32 h-32 bg-white/10 rounded-full blur-3xl animate-float-reverse"></div>
        
        <div class="relative z-10">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-white mb-2">Bank Sampah</h1>
                    <p class="text-blue-100 text-lg">Kelola dan pantau jaringan bank sampah</p>
                </div>
                <div class="mt-6 sm:mt-0 flex items-center space-x-4">
                    <a href="{{ route('waste-banks.map') }}" 
                       class="btn-gradient-secondary flex items-center">
                        <i class="fas fa-map-marked-alt mr-2"></i>
                        Peta Lokasi
                    </a>
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('waste-banks.create') }}" 
                           class="btn-gradient-success flex items-center">
                            <i class="fas fa-plus mr-2"></i>
                            Tambah Bank Sampah
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="card-glass card-shadow-hover rounded-2xl p-6 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-20 h-20 bg-blue-500/10 rounded-full blur-xl"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-building text-white text-xl"></i>
                    </div>
                    <div class="text-blue-500 text-sm font-medium bg-blue-50 px-2 py-1 rounded-lg">
                        Total
                    </div>
                </div>
                <div class="space-y-1">
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['total']) }}</p>
                    <p class="text-sm text-gray-600 font-medium">Total Bank Sampah</p>
                    <p class="text-xs text-gray-500">Semua lokasi</p>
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
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['active']) }}</p>
                    <p class="text-sm text-gray-600 font-medium">Bank Aktif</p>
                    <p class="text-xs text-gray-500">Beroperasi</p>
                </div>
            </div>
        </div>

        <div class="card-glass card-shadow-hover rounded-2xl p-6 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-20 h-20 bg-yellow-500/10 rounded-full blur-xl"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-pause-circle text-white text-xl"></i>
                    </div>
                    <div class="text-yellow-600 text-sm font-medium bg-yellow-50 px-2 py-1 rounded-lg">
                        Tidak Aktif
                    </div>
                </div>
                <div class="space-y-1">
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['inactive']) }}</p>
                    <p class="text-sm text-gray-600 font-medium">Bank Tidak Aktif</p>
                    <p class="text-xs text-gray-500">Tutup sementara</p>
                </div>
            </div>
        </div>

        <div class="card-glass card-shadow-hover rounded-2xl p-6 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-20 h-20 bg-purple-500/10 rounded-full blur-xl"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-coins text-white text-xl"></i>
                    </div>
                    <div class="text-purple-500 text-sm font-medium bg-purple-50 px-2 py-1 rounded-lg">
                        Total
                    </div>
                </div>
                <div class="space-y-1">
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['transactions_total']) }}</p>
                    <p class="text-sm text-gray-600 font-medium">Total Poin</p>
                    <p class="text-xs text-gray-500">Poin dihasilkan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card-glass rounded-2xl p-6 mb-8 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-indigo-500/10 to-blue-500/10 rounded-full blur-2xl"></div>
        <div class="relative z-10">
            <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                <div class="w-8 h-8 bg-gradient-to-br from-indigo-500 to-blue-500 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-filter text-white text-sm"></i>
                </div>
                Filter & Pencarian
            </h3>
            <form method="GET" action="{{ route('waste-banks.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <!-- Search -->
                <div>
                    <label for="search" class="block text-sm font-semibold text-gray-700 mb-2">Cari</label>
                    <div class="relative">
                        <input type="text" name="search" id="search" value="{{ request('search') }}" 
                               placeholder="Nama, alamat, telepon..."
                               class="w-full rounded-xl border-gray-200 bg-white/50 backdrop-blur-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 pl-10">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                </div>

                <!-- Location -->
                <div>
                    <label for="location" class="block text-sm font-semibold text-gray-700 mb-2">Lokasi</label>
                    <select name="location" id="location" 
                            class="w-full rounded-xl border-gray-200 bg-white/50 backdrop-blur-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua Lokasi</option>
                        @foreach($locations as $location)
                            <option value="{{ $location }}" {{ request('location') === $location ? 'selected' : '' }}>
                                {{ $location }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                    <select name="status" id="status" 
                            class="w-full rounded-xl border-gray-200 bg-white/50 backdrop-blur-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>

                <!-- Sort By -->
                <div>
                    <label for="sort_by" class="block text-sm font-semibold text-gray-700 mb-2">Urutkan</label>
                    <select name="sort_by" id="sort_by" 
                            class="w-full rounded-xl border-gray-200 bg-white/50 backdrop-blur-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="name" {{ request('sort_by', 'name') === 'name' ? 'selected' : '' }}>Nama</option>
                        <option value="created_at" {{ request('sort_by') === 'created_at' ? 'selected' : '' }}>Tanggal Dibuat</option>
                        <option value="transactions_count" {{ request('sort_by') === 'transactions_count' ? 'selected' : '' }}>Jumlah Transaksi</option>
                    </select>
                    <input type="hidden" name="sort_order" value="{{ request('sort_order', 'asc') }}">
                </div>

                <!-- Actions -->
                <div class="flex items-end space-x-2">
                    <button type="submit" class="btn-gradient-primary flex items-center">
                        <i class="fas fa-search mr-2"></i>
                        Filter
                    </button>
                </button>
                <a href="{{ route('waste-banks.index') }}" 
                   class="px-4 py-2 border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium rounded-xl transition-colors duration-200">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Banks Grid -->
    @if($wasteBanks->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            @foreach($wasteBanks as $bank)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-200">
                    <!-- Header -->
                    <div class="p-6 pb-4">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center space-x-3 mb-2">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl flex items-center justify-center text-white">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900">{{ $bank->name }}</h3>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                            {{ $bank->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $bank->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            @if(auth()->user()->role === 'admin')
                                <div class="relative" x-data="{ open: false }">
                                    <button @click="open = !open" 
                                            class="p-2 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                        </svg>
                                    </button>
                                    
                                    <div x-show="open" @click.away="open = false" x-transition
                                         class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-200 py-1 z-10">
                                        <a href="{{ route('waste-banks.edit', $bank) }}" 
                                           class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                                            <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                            Edit
                                        </a>
                                        <form action="{{ route('waste-banks.toggle-status', $bank) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" 
                                                    class="flex items-center w-full px-4 py-2 text-sm text-left {{ $bank->status === 'active' ? 'text-red-700 hover:bg-red-50' : 'text-green-700 hover:bg-green-50' }} transition-colors duration-200">
                                                @if($bank->status === 'active')
                                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                    Nonaktifkan
                                                @else
                                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                    Aktifkan
                                                @endif
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Address -->
                        <div class="flex items-start space-x-2 text-sm text-gray-600 mb-3">
                            <svg class="w-4 h-4 mt-0.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span class="line-clamp-2">{{ $bank->address }}</span>
                        </div>

                        <!-- Contact Info -->
                        @if($bank->phone)
                            <div class="flex items-center space-x-2 text-sm text-gray-600 mb-3">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                <span>{{ $bank->phone }}</span>
                            </div>
                        @endif

                        @if($bank->operating_hours)
                            <div class="flex items-center space-x-2 text-sm text-gray-600 mb-4">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>{{ $bank->operating_hours }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Stats -->
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                        <div class="grid grid-cols-2 gap-4 text-center">
                            <div>
                                <p class="text-lg font-semibold text-gray-900">{{ $bank->transactions_count ?? 0 }}</p>
                                <p class="text-xs text-gray-600">Transaksi</p>
                            </div>
                            <div>
                                <p class="text-lg font-semibold text-green-600">{{ number_format($bank->transactions->sum('points')) }}</p>
                                <p class="text-xs text-gray-600">Total Poin</p>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="px-6 py-4 border-t border-gray-100">
                        <a href="{{ route('waste-banks.show', $bank) }}" 
                           class="inline-flex items-center justify-center w-full px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-xl transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $wasteBanks->links() }}
        </div>
    @else
        <div class="text-center py-12">
            <div class="w-24 h-24 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-4">
                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum ada bank sampah</h3>
            <p class="text-gray-600 mb-6">Mulai dengan menambahkan bank sampah pertama Anda.</p>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('waste-banks.create') }}" 
                   class="inline-flex items-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-xl transition-colors duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Tambah Bank Sampah
                </a>
            @endif
        </div>
    @endif
</div>
@endsection
