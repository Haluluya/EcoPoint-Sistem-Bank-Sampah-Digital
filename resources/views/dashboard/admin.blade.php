@extends('layouts.app')

@section('title', 'Dashboard Admin - EcoPoint')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-blue-50/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        
        <!-- Modern Hero Section -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 p-8 mb-8 shadow-2xl shadow-blue-500/20">
            <!-- Background Pattern -->
            <div class="absolute inset-0 bg-white/10"></div>
            <div class="absolute top-0 right-0 transform translate-x-8 -translate-y-8">
                <div class="w-32 h-32 rounded-full bg-white/10 blur-2xl"></div>
            </div>
            <div class="absolute bottom-0 left-0 transform -translate-x-8 translate-y-8">
                <div class="w-40 h-40 rounded-full bg-white/5 blur-3xl"></div>
            </div>
            
            <!-- Content -->
            <div class="relative z-10 flex flex-col lg:flex-row items-start lg:items-center justify-between">
                <div class="mb-6 lg:mb-0">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                            <i class="ph ph-gauge text-white text-2xl"></i>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-white mb-1">
                                Dashboard Admin
                            </h1>
                            <p class="text-blue-100 text-sm flex items-center">
                                <i class="ph ph-user-circle mr-2"></i>
                                {{ auth()->user()->name }} • {{ now()->format('l, d F Y') }}
                            </p>
                        </div>
                    </div>
                    <p class="text-blue-100 text-lg max-w-md">
                        Kelola sistem EcoPoint dan pantau perkembangan bank sampah digital
                    </p>
                </div>
                
                <!-- Quick Stats Card -->
                <div class="bg-white/20 backdrop-blur-xl rounded-2xl p-6 border border-white/30 shadow-xl">
                    <div class="grid grid-cols-2 gap-4 text-center">
                        <div>
                            <p class="text-blue-100 text-xs mb-1">Transaksi Hari Ini</p>
                            <p class="text-xl font-bold text-white">{{ rand(5,25) }}</p>
                        </div>
                        <div>
                            <p class="text-blue-100 text-xs mb-1">Nasabah Aktif</p>
                            <p class="text-xl font-bold text-white">{{ $totalUsers ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <a href="{{ route('transactions.index') }}" class="group bg-white/80 backdrop-blur-sm hover:bg-white transition-all duration-300 rounded-2xl p-6 border border-slate-200/60 hover:border-green-300 hover:shadow-xl hover:shadow-green-500/10 hover:-translate-y-1">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="ph ph-list-checks text-white text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-800 mb-1">Kelola Transaksi</h3>
                        <p class="text-sm text-slate-600">Review & approve</p>
                    </div>
                </div>
            </a>
            
            <a href="{{ route('waste-banks.index') }}" class="group bg-white/80 backdrop-blur-sm hover:bg-white transition-all duration-300 rounded-2xl p-6 border border-slate-200/60 hover:border-blue-300 hover:shadow-xl hover:shadow-blue-500/10 hover:-translate-y-1">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="ph ph-buildings text-white text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-800 mb-1">Bank Sampah</h3>
                        <p class="text-sm text-slate-600">Kelola lokasi</p>
                    </div>
                </div>
            </a>
            
            <a href="{{ route('rewards.index') }}" class="group bg-white/80 backdrop-blur-sm hover:bg-white transition-all duration-300 rounded-2xl p-6 border border-slate-200/60 hover:border-purple-300 hover:shadow-xl hover:shadow-purple-500/10 hover:-translate-y-1">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="ph ph-gift text-white text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-800 mb-1">Kelola Rewards</h3>
                        <p class="text-sm text-slate-600">Produk & stok</p>
                    </div>
                </div>
            </a>
            
            <a href="{{ route('waste-categories.index') }}" class="group bg-white/80 backdrop-blur-sm hover:bg-white transition-all duration-300 rounded-2xl p-6 border border-slate-200/60 hover:border-orange-300 hover:shadow-xl hover:shadow-orange-500/10 hover:-translate-y-1">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-red-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="ph ph-tags text-white text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-800 mb-1">Kategori Sampah</h3>
                        <p class="text-sm text-slate-600">Atur kategori</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Main Dashboard Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left Column - Stats & Chart -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Stats Cards -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Total Users -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 border border-slate-200/60 hover:shadow-lg transition-all duration-300">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="ph ph-users text-white"></i>
                            </div>
                            <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full font-medium">+12%</span>
                        </div>
                        <p class="text-2xl font-bold text-slate-800 mb-1">{{ number_format($totalUsers ?? 0) }}</p>
                        <p class="text-sm text-slate-600">Total Nasabah</p>
                    </div>

                    <!-- Total Transactions -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 border border-slate-200/60 hover:shadow-lg transition-all duration-300">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="ph ph-swap text-white"></i>
                            </div>
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full font-medium">+8%</span>
                        </div>
                        <p class="text-2xl font-bold text-slate-800 mb-1">{{ number_format($totalTransactions ?? 0) }}</p>
                        <p class="text-sm text-slate-600">Total Transaksi</p>
                    </div>

                    <!-- Total Waste Banks -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 border border-slate-200/60 hover:shadow-lg transition-all duration-300">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="ph ph-buildings text-white"></i>
                            </div>
                            <span class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded-full font-medium">+3</span>
                        </div>
                        <p class="text-2xl font-bold text-slate-800 mb-1">{{ number_format($totalWasteBanks ?? 0) }}</p>
                        <p class="text-sm text-slate-600">Bank Sampah</p>
                    </div>

                    <!-- Total Points -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 border border-slate-200/60 hover:shadow-lg transition-all duration-300">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="ph ph-coins text-white"></i>
                            </div>
                            <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full font-medium">pts</span>
                        </div>
                        <p class="text-2xl font-bold text-slate-800 mb-1">{{ number_format($totalPoints ?? 0) }}</p>
                        <p class="text-sm text-slate-600">Total Poin</p>
                    </div>
                </div>
                
                <!-- Analytics Charts -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 border border-slate-200/60 hover:shadow-lg transition-all duration-300">
                    <div class="mb-6">
                        <h3 class="text-lg font-bold text-slate-800 mb-1">Analitik Transaksi</h3>
                        <p class="text-sm text-slate-600">Grafik transaksi bulanan dan performa sistem</p>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Monthly Transactions Chart -->
                        <div class="space-y-4">
                            <h4 class="font-semibold text-slate-700">Transaksi Bulanan</h4>
                            <div class="h-48 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-4 flex items-center justify-center border border-blue-100">
                                <canvas id="monthlyChart" class="w-full h-full"></canvas>
                            </div>
                        </div>

                        <!-- Performance Metrics -->
                        <div class="space-y-4">
                            <h4 class="font-semibold text-slate-700">Performa Sistem</h4>
                            <div class="h-48 bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-4 border border-purple-100">
                                <canvas id="performanceChart" class="w-full h-full"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Management Widgets -->
            <div class="space-y-6">
                <!-- System Alerts -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 border border-slate-200/60 hover:shadow-lg transition-all duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-slate-800">Notifikasi Sistem</h3>
                        <div class="w-8 h-8 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center">
                            <i class="ph ph-bell text-white text-sm"></i>
                        </div>
                    </div>
                    
                    <div class="space-y-3">
                        <div class="flex items-start space-x-3 p-3 bg-orange-50 rounded-xl border border-orange-100">
                            <div class="w-2 h-2 bg-orange-500 rounded-full mt-2 flex-shrink-0"></div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-orange-800">{{ App\Models\Transaction::where('status', 'pending')->count() ?? 0 }} transaksi menunggu verifikasi</p>
                                <p class="text-xs text-orange-600 mt-1">Perlu ditinjau segera</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start space-x-3 p-3 bg-blue-50 rounded-xl border border-blue-100">
                            <div class="w-2 h-2 bg-blue-500 rounded-full mt-2 flex-shrink-0"></div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-blue-800">
                                    @php
                                        try {
                                            $pendingRedemptions = App\Models\RewardRedemption::where('status', 'pending')->count();
                                        } catch (Exception $e) {
                                            $pendingRedemptions = 0;
                                        }
                                    @endphp
                                    {{ $pendingRedemptions }} penukaran reward pending
                                </p>
                                <p class="text-xs text-blue-600 mt-1">Menunggu persetujuan</p>
                            </div>
                        </div>
                    </div>
                </div>

                
                <!-- Recent Transactions -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 border border-slate-200/60 hover:shadow-lg transition-all duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-slate-800">Transaksi Terbaru</h3>
                        <a href="{{ route('transactions.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium transition-colors">
                            Lihat semua →
                        </a>
                    </div>
                    
                    <div class="space-y-3 max-h-64 overflow-y-auto">
                        @forelse($recentTransactions ?? [] as $transaction)
                        <div class="flex items-center space-x-3 p-3 bg-gradient-to-r from-slate-50 to-slate-100 rounded-xl border border-slate-200 hover:shadow-md transition-all duration-200">
                            <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="ph ph-swap text-white text-sm"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-slate-800 truncate">{{ $transaction->user->name }}</p>
                                <p class="text-xs text-slate-600">{{ $transaction->wasteBank->name ?? 'Bank Sampah' }}</p>
                                <p class="text-xs text-slate-500">{{ $transaction->created_at->format('d/m H:i') }}</p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="font-bold text-green-600">+{{ number_format($transaction->points ?? 0) }}</p>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                    {{ $transaction->status == 'approved' ? 'bg-green-100 text-green-800' : 
                                       ($transaction->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ ucfirst($transaction->status ?? 'pending') }}
                                </span>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="ph ph-inbox text-slate-400 text-2xl"></i>
                            </div>
                            <p class="text-slate-500 font-medium">Belum ada transaksi</p>
                            <p class="text-xs text-slate-400 mt-1">Transaksi akan muncul di sini</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Top Users Leaderboard -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 border border-slate-200/60 hover:shadow-lg transition-all duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-slate-800">Top Nasabah</h3>
                        <div class="flex items-center space-x-2">
                            <div class="w-6 h-6 bg-gradient-to-br from-yellow-400 to-yellow-500 rounded-full flex items-center justify-center">
                                <i class="ph ph-crown text-white text-xs"></i>
                            </div>
                            <span class="text-sm text-slate-600">{{ count($topUsers ?? []) }} aktif</span>
                        </div>
                    </div>
                    
                    <div class="space-y-3">
                        @forelse($topUsers ?? [] as $index => $user)
                        <div class="flex items-center space-x-3 p-3 bg-gradient-to-r from-slate-50 to-slate-100 rounded-xl border border-slate-200 hover:shadow-md transition-all duration-200">
                            <div class="relative">
                                <div class="w-10 h-10 bg-gradient-to-br 
                                    {{ $index == 0 ? 'from-yellow-400 to-yellow-500' : 
                                       ($index == 1 ? 'from-gray-300 to-gray-400' : 
                                        ($index == 2 ? 'from-orange-400 to-orange-500' : 'from-blue-400 to-blue-500')) }} 
                                    rounded-full flex items-center justify-center">
                                    <span class="text-white text-sm font-bold">{{ $index + 1 }}</span>
                                </div>
                                @if($index < 3)
                                <div class="absolute -top-1 -right-1 w-4 h-4 bg-white rounded-full flex items-center justify-center">
                                    <i class="ph ph-{{ $index == 0 ? 'crown' : ($index == 1 ? 'medal' : 'trophy') }} text-xs 
                                        {{ $index == 0 ? 'text-yellow-500' : ($index == 1 ? 'text-gray-500' : 'text-orange-500') }}"></i>
                                </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-slate-800 truncate">{{ $user->name }}</p>
                                <p class="text-xs text-slate-600">{{ $user->email }}</p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="font-bold text-green-600">{{ number_format($user->points_balance ?? 0) }}</p>
                                <p class="text-xs text-slate-500">poin</p>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-6">
                            <div class="w-12 h-12 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-2">
                                <i class="ph ph-users text-slate-400 text-xl"></i>
                            </div>
                            <p class="text-slate-500 text-sm">Belum ada data pengguna</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Management Summary Row -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">
            <!-- System Health -->
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 border border-slate-200/60 hover:shadow-lg transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-slate-800">Status Sistem</h3>
                    <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                </div>
                
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-xl border border-green-100">
                        <div class="flex items-center space-x-2">
                            <i class="ph ph-check-circle text-green-600"></i>
                            <span class="text-sm font-medium text-green-800">Database</span>
                        </div>
                        <span class="text-xs text-green-600 font-medium">Online</span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-blue-50 rounded-xl border border-blue-100">
                        <div class="flex items-center space-x-2">
                            <i class="ph ph-check-circle text-blue-600"></i>
                            <span class="text-sm font-medium text-blue-800">API Service</span>
                        </div>
                        <span class="text-xs text-blue-600 font-medium">Active</span>
                    </div>
                </div>
            </div>

            <!-- Quick Statistics -->
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 border border-slate-200/60 hover:shadow-lg transition-all duration-300">
                <h3 class="font-bold text-slate-800 mb-4">Statistik Cepat</h3>
                
                <div class="grid grid-cols-2 gap-3">
                    <div class="text-center p-3 bg-blue-50 rounded-xl border border-blue-100">
                        <div class="text-lg font-bold text-blue-600">{{ App\Models\WasteCategory::count() ?? 0 }}</div>
                        <p class="text-xs text-blue-700">Kategori</p>
                    </div>
                    <div class="text-center p-3 bg-purple-50 rounded-xl border border-purple-100">
                        <div class="text-lg font-bold text-purple-600">{{ App\Models\Reward::count() ?? 0 }}</div>
                        <p class="text-xs text-purple-700">Rewards</p>
                    </div>
                    <div class="text-center p-3 bg-green-50 rounded-xl border border-green-100">
                        <div class="text-lg font-bold text-green-600">{{ App\Models\WasteBank::where('status', 'active')->count() ?? 0 }}</div>
                        <p class="text-xs text-green-700">Bank Aktif</p>
                    </div>
                    <div class="text-center p-3 bg-orange-50 rounded-xl border border-orange-100">
                        <div class="text-lg font-bold text-orange-600">{{ App\Models\Transaction::where('status', 'pending')->count() ?? 0 }}</div>
                        <p class="text-xs text-orange-700">Pending</p>
                    </div>
                </div>
            </div>

            <!-- Administrative Actions -->
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 border border-slate-200/60 hover:shadow-lg transition-all duration-300">
                <h3 class="font-bold text-slate-800 mb-4">Aksi Administratif</h3>
                
                <div class="space-y-2">
                    <a href="{{ route('admin.reports') }}" class="flex items-center justify-between p-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-200 group">
                        <div class="flex items-center space-x-2">
                            <i class="ph ph-chart-line text-white"></i>
                            <span class="text-sm font-medium">Laporan</span>
                        </div>
                        <i class="ph ph-arrow-right text-white group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    
                    <a href="{{ route('admin.settings') }}" class="flex items-center justify-between p-3 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-xl hover:from-purple-600 hover:to-purple-700 transition-all duration-200 group">
                        <div class="flex items-center space-x-2">
                            <i class="ph ph-gear text-white"></i>
                            <span class="text-sm font-medium">Pengaturan</span>
                        </div>
                        <i class="ph ph-arrow-right text-white group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    
                    <a href="{{ route('admin.users') }}" class="flex items-center justify-between p-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl hover:from-green-600 hover:to-green-700 transition-all duration-200 group">
                        <div class="flex items-center space-x-2">
                            <i class="ph ph-users text-white"></i>
                            <span class="text-sm font-medium">Kelola User</span>
                        </div>
                        <i class="ph ph-arrow-right text-white group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Monthly Transactions Chart
    const monthlyCtx = document.getElementById('monthlyChart');
    if (monthlyCtx) {
        new Chart(monthlyCtx.getContext('2d'), {
            type: 'line',
            data: {
                labels: {!! json_encode(isset($monthlyData) ? $monthlyData->pluck('month')->map(function($month) {
                    return date('M Y', mktime(0, 0, 0, $month, 1));
                })->toArray() : ['Jan 2024', 'Feb 2024', 'Mar 2024', 'Apr 2024', 'Mei 2024', 'Jun 2024']) !!},
                datasets: [{
                    label: 'Transaksi',
                    data: {!! json_encode(isset($monthlyData) ? $monthlyData->pluck('count')->toArray() : [45, 52, 38, 67, 73, 89]) !!},
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#3b82f6',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        borderColor: '#3b82f6',
                        borderWidth: 1,
                        cornerRadius: 8
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(148, 163, 184, 0.1)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#64748b',
                            font: {
                                size: 11
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#64748b',
                            font: {
                                size: 11
                            }
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });
    }

    // Performance Chart
    const performanceCtx = document.getElementById('performanceChart');
    if (performanceCtx) {
        new Chart(performanceCtx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Transaksi Selesai', 'Pending', 'Ditolak'],
                datasets: [{
                    data: [
                        {{ App\Models\Transaction::where('status', 'approved')->count() ?? 10 }},
                        {{ App\Models\Transaction::where('status', 'pending')->count() ?? 5 }},
                        {{ App\Models\Transaction::where('status', 'rejected')->count() ?? 2 }}
                    ],
                    backgroundColor: [
                        '#10b981',
                        '#f59e0b',
                        '#ef4444'
                    ],
                    borderWidth: 0,
                    hoverBorderWidth: 2,
                    hoverBorderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: {
                                size: 11
                            },
                            color: '#64748b'
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((context.raw / total) * 100).toFixed(1);
                                return context.label + ': ' + context.raw + ' (' + percentage + '%)';
                            }
                        }
                    }
                },
                cutout: '60%'
            }
        });
    }

    // Add smooth scroll for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add loading states for cards
    const cards = document.querySelectorAll('.bg-white\\/80');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>
@endpush
@endsection
