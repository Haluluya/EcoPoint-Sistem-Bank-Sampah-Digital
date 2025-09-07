@extends('layouts.app')

@section('title', 'Dashboard Nasabah - EcoPoint')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
    <!-- Compact Hero Section -->
    <div class="relative overflow-hidden rounded-xl bg-gradient-to-r from-green-500 to-emerald-600 p-4 mb-4">
        <div class="absolute inset-0 bg-white/10"></div>
        <div class="relative z-10 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">Dashboard Nasabah</h1>
                <p class="text-green-100 text-sm">{{ auth()->user()->name }}</p>
            </div>
            <div class="text-right">
                <p class="text-green-200 text-xs">Saldo Poin</p>
                <p class="text-white text-xl font-bold">{{ number_format(auth()->user()->points_balance) }}</p>
            </div>
        </div>
    </div>

    <!-- Main Dashboard Grid - 2 Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-4">
        
        <!-- Left Column - Stats & Quick Actions -->
        <div class="lg:col-span-2 space-y-4">
            
            <!-- Stats Cards - Compact 4 columns -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                <!-- Total Transactions -->
                <div class="card-glass rounded-lg p-3">
                    <div class="flex items-center mb-2">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center mr-2">
                            <i class="fas fa-exchange-alt text-white text-xs"></i>
                        </div>
                        <span class="text-xs text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded">
                            {{ $totalTransactions > 0 ? '+' . rand(5,15) . '%' : 'New' }}
                        </span>
                    </div>
                    <p class="text-lg font-bold text-gray-900">{{ number_format($totalTransactions) }}</p>
                    <p class="text-xs text-gray-600">Total Transaksi</p>
                </div>

                <!-- Approved Transactions -->
                <div class="card-glass rounded-lg p-3">
                    <div class="flex items-center mb-2">
                        <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center mr-2">
                            <i class="fas fa-check-circle text-white text-xs"></i>
                        </div>
                        <span class="text-xs text-green-600 bg-green-50 px-1.5 py-0.5 rounded">
                            {{ $approvedTransactions > 0 ? number_format(($approvedTransactions / $totalTransactions) * 100, 0) . '%' : '0%' }}
                        </span>
                    </div>
                    <p class="text-lg font-bold text-gray-900">{{ number_format($approvedTransactions) }}</p>
                    <p class="text-xs text-gray-600">Transaksi Disetujui</p>
                </div>

                <!-- Total Weight -->
                <div class="card-glass rounded-lg p-3">
                    <div class="flex items-center mb-2">
                        <div class="w-8 h-8 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-lg flex items-center justify-center mr-2">
                            <i class="fas fa-weight text-white text-xs"></i>
                        </div>
                        <span class="text-xs text-yellow-600 bg-yellow-50 px-1.5 py-0.5 rounded">kg</span>
                    </div>
                    <p class="text-lg font-bold text-gray-900">{{ number_format($totalWeight, 1) }}</p>
                    <p class="text-xs text-gray-600">Total Sampah</p>
                </div>

                <!-- Points Balance -->
                <div class="card-glass rounded-lg p-3">
                    <div class="flex items-center mb-2">
                        <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg flex items-center justify-center mr-2">
                            <i class="fas fa-coins text-white text-xs"></i>
                        </div>
                        <span class="text-xs text-purple-600 bg-purple-50 px-1.5 py-0.5 rounded">pts</span>
                    </div>
                    <p class="text-lg font-bold text-gray-900">{{ number_format(auth()->user()->points_balance) }}</p>
                    <p class="text-xs text-gray-600">Saldo Poin</p>
                </div>
            </div>

            <!-- Quick Actions - Compact Horizontal -->
            <div class="card-glass rounded-lg p-4">
                <h3 class="text-base font-bold text-gray-900 mb-3">Aksi Cepat</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <a href="{{ route('transactions.create') }}" class="flex items-center p-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg hover:from-green-600 hover:to-green-700 transition-all text-sm">
                        <i class="fas fa-plus-circle mr-2"></i>
                        Transaksi Baru
                    </a>
                    <a href="{{ route('rewards.index') }}" class="flex items-center p-3 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-lg hover:from-purple-600 hover:to-purple-700 transition-all text-sm">
                        <i class="fas fa-gift mr-2"></i>
                        Tukar Poin
                    </a>
                    <a href="{{ route('waste-banks.index') }}" class="flex items-center p-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all text-sm">
                        <i class="fas fa-map-marker-alt mr-2"></i>
                        Bank Sampah
                    </a>
                </div>
            </div>
        </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-2 mb-1">
        <!-- Available Rewards -->
        <div class="card-glass rounded-xl p-3 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-purple-500/10 to-pink-500/10 rounded-full blur-2xl"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-base font-bold text-gray-900 flex items-center">
                        <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-gift text-white text-xs"></i>
                        </div>
                        Reward Tersedia
                    </h3>
                    <span class="text-xs text-purple-600 bg-purple-50 px-2 py-1 rounded-lg font-medium">
                        {{ count($availableRewards) }} tersedia
                    </span>
                </div>
                <div class="space-y-4 max-h-80 overflow-y-auto custom-scrollbar">
                    @forelse($availableRewards as $reward)
                    <div class="flex items-center justify-between p-3 bg-white/50 backdrop-blur-sm rounded-lg border border-white/20 hover:bg-white/70 transition-all duration-300">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-lg flex items-center justify-center shadow-lg">
                                <i class="fas fa-star text-white text-sm"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-semibold text-gray-900">{{ $reward->name }}</p>
                                <p class="text-xs text-gray-600">{{ number_format($reward->points_required) }} poin</p>
                            </div>
                        </div>
                        <a href="{{ route('rewards.show', $reward) }}" class="btn-gradient-primary text-xs px-3 py-1">
                            Tukar
                        </a>
                    </div>
                @empty
                    <div class="text-center py-6 text-gray-500">
                        <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-gift text-lg text-gray-400"></i>
                        </div>
                        <p class="text-sm font-medium">Kumpulkan lebih banyak poin</p>
                        <p class="text-xs">untuk menukar reward menarik!</p>
                    </div>
                @endforelse
            </div>
            <div class="mt-3 pt-3 border-t border-white/20">
                <a href="{{ route('rewards.index') }}" class="text-purple-600 hover:text-purple-500 text-xs font-medium flex items-center">
                    Lihat semua reward 
                    <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Nearby Waste Banks -->
    <div class="card-glass rounded-xl p-3 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-blue-500/10 to-green-500/10 rounded-full blur-2xl"></div>
        <div class="relative z-10">
            <div class="flex items-center justify-between mb-3">
        
        <!-- Right Column - Sidebar Content -->
        <div class="space-y-4">
            <!-- Rewards Available -->
            <div class="card-glass rounded-lg p-4">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-base font-bold text-gray-900 flex items-center">
                        <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-gift text-white text-xs"></i>
                        </div>
                        Reward Tersedia
                    </h3>
                    <span class="text-xs text-purple-600 bg-purple-50 px-2 py-1 rounded">{{ count($availableRewards) }}</span>
                </div>
                <div class="space-y-2 max-h-48 overflow-y-auto">
                    @foreach($availableRewards->take(3) as $reward)
                    <div class="p-2 bg-white/50 rounded-lg border">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $reward->name }}</p>
                                <p class="text-xs text-gray-600">{{ number_format($reward->points_required) }} poin</p>
                            </div>
                            <div class="text-right">
                                @if(auth()->user()->points_balance >= $reward->points_required)
                                    <span class="text-xs text-green-600 bg-green-50 px-2 py-1 rounded">Bisa tukar</span>
                                @else
                                    <span class="text-xs text-gray-500 bg-gray-50 px-2 py-1 rounded">Belum cukup</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="mt-3 pt-3 border-t">
                    <a href="{{ route('rewards.index') }}" class="text-purple-600 hover:text-purple-500 text-xs font-medium flex items-center justify-center">
                        Lihat semua reward
                        <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </a>
                </div>
            </div>

            <!-- Nearby Waste Banks -->
            <div class="card-glass rounded-lg p-4">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-base font-bold text-gray-900 flex items-center">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-green-500 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-map-marker-alt text-white text-xs"></i>
                        </div>
                        Bank Sampah Terdekat
                    </h3>
                    <span class="text-xs text-blue-600 bg-blue-50 px-2 py-1 rounded">{{ count($nearbyWasteBanks) }} lokasi</span>
                </div>
                <div class="space-y-2 max-h-48 overflow-y-auto">
                    @foreach($nearbyWasteBanks->take(3) as $wasteBank)
                    <div class="p-2 bg-white/50 rounded-lg border">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h4 class="text-sm font-semibold text-gray-900">{{ $wasteBank->name }}</h4>
                                <p class="text-xs text-gray-600 flex items-center mt-1">
                                    <i class="fas fa-map-pin w-3 h-3 mr-1 text-gray-400"></i>
                                    {{ Str::limit($wasteBank->address, 25) }}
                                </p>
                                <p class="text-xs text-gray-500 flex items-center">
                                    <i class="fas fa-clock w-3 h-3 mr-1 text-gray-400"></i>
                                    {{ $wasteBank->operating_hours }}
                                </p>
                            </div>
                            <a href="{{ route('waste-banks.show', $wasteBank) }}" class="text-xs text-blue-600 hover:text-blue-500 px-2 py-1 bg-blue-50 rounded">
                                Detail
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="mt-3 pt-3 border-t">
                    <a href="{{ route('waste-banks.index') }}" class="text-blue-600 hover:text-blue-500 text-xs font-medium flex items-center justify-center">
                        Lihat semua bank sampah 
                        <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Section - Recent Transactions -->
    <div class="card-glass rounded-lg p-4">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-900">Transaksi Terbaru</h3>
            <a href="{{ route('transactions.index') }}" class="text-sm text-blue-600 hover:text-blue-500">Lihat semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-2 text-gray-600">Tanggal</th>
                        <th class="text-left py-2 text-gray-600">Bank Sampah</th>
                        <th class="text-left py-2 text-gray-600">Berat</th>
                        <th class="text-left py-2 text-gray-600">Poin</th>
                        <th class="text-left py-2 text-gray-600">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentTransactions as $transaction)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-3">{{ $transaction->date->format('d/m/Y') }}</td>
                        <td class="py-3">{{ $transaction->wasteBank->name }}</td>
                        <td class="py-3">{{ number_format($transaction->weight, 1) }} kg</td>
                        <td class="py-3 font-semibold text-green-600">{{ number_format($transaction->points) }}</td>
                        <td class="py-3">
                            <span class="px-2 py-1 rounded text-xs status-badge status-{{ $transaction->status }}">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-2xl text-gray-400 mb-2 block"></i>
                            Belum ada transaksi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
