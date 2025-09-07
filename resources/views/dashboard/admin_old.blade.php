@extends('layouts.app')

@section('title', 'Dashboard Admin - EcoPoint')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Hero Header -->
    <div class="relative overflow-hidden bg-gradient-to-r from-green-600 via-green-500 to-emerald-500 rounded-2xl p-6 mb-6 text-white">
        <div class="absolute inset-0 bg-black/10"></div>
        <div class="absolute top-0 right-0 transform translate-x-12 -translate-y-6">
            <div class="w-40 h-40 rounded-full bg-white/10 blur-3xl"></div>
        </div>
        <div class="relative z-10">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold mb-2">Dashboard Admin</h1>
                    <p class="text-white/90 text-base">Selamat datang kembali, {{ auth()->user()->name }}!</p>
                    <p class="text-white/80 text-sm mt-2">{{ now()->format('l, d F Y') }}</p>
                </div>
                <div class="hidden md:block">
                    <div class="w-20 h-20 relative">
                        <div class="absolute inset-0 rounded-full bg-white/20 animate-pulse"></div>
                        <div class="absolute inset-3 rounded-full bg-white/30 flex items-center justify-center">
                            <i class="fas fa-chart-line text-2xl text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Users -->
        <div class="card-glass card-shadow-hover rounded-xl p-6 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 bg-blue-500/10 rounded-full blur-xl"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center shadow-lg">
                        <i class="fas fa-users text-white text-base"></i>
                    </div>
                    <div class="text-blue-500 text-sm font-medium bg-blue-50 px-3 py-1.5 rounded-lg">
                        +12%
                    </div>
                </div>
                <div class="space-y-2">
                    <p class="text-xl font-bold text-gray-900">{{ number_format($totalUsers) }}</p>
                    <p class="text-sm text-gray-600 font-medium">Total Nasabah</p>
                    <p class="text-xs text-gray-500">Pengguna terdaftar</p>
                </div>
            </div>
        </div>

        <!-- Total Transactions -->
        <div class="card-glass card-shadow-hover rounded-xl p-3 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 bg-green-500/10 rounded-full blur-xl"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center shadow-lg">
                        <i class="fas fa-exchange-alt text-white text-sm"></i>
                    </div>
                    <div class="text-green-500 text-xs font-medium bg-green-50 px-2 py-1 rounded-md">
                        +24%
                    </div>
                </div>
                <div class="space-y-1">
                    <p class="text-xl font-bold text-gray-900">{{ number_format($totalTransactions) }}</p>
                    <p class="text-sm text-gray-600 font-medium">Total Transaksi</p>
                    <p class="text-xs text-gray-500">Semua waktu</p>
                </div>
            </div>
        </div>

        <!-- Total Waste Banks -->
        <div class="card-glass card-shadow-hover rounded-xl p-3 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 bg-yellow-500/10 rounded-full blur-xl"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-lg flex items-center justify-center shadow-lg">
                        <i class="fas fa-map-marker-alt text-white text-sm"></i>
                    </div>
                    <div class="text-yellow-600 text-xs font-medium bg-yellow-50 px-2 py-1 rounded-md">
                        +8%
                    </div>
                </div>
                <div class="space-y-1">
                    <p class="text-xl font-bold text-gray-900">{{ number_format($totalWasteBanks) }}</p>
                    <p class="text-sm text-gray-600 font-medium">Bank Sampah</p>
                    <p class="text-xs text-gray-500">Lokasi aktif</p>
                </div>
            </div>
        </div>

        <!-- Total Points -->
        <div class="card-glass card-shadow-hover rounded-xl p-3 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 bg-purple-500/10 rounded-full blur-xl"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center shadow-lg">
                        <i class="fas fa-coins text-white text-sm"></i>
                    </div>
                    <div class="text-purple-500 text-xs font-medium bg-purple-50 px-2 py-1 rounded-md">
                        +18%
                    </div>
                </div>
                <div class="space-y-1">
                    <p class="text-xl font-bold text-gray-900">{{ number_format($totalPoints) }}</p>
                    <p class="text-sm text-gray-600 font-medium">Total Poin</p>
                    <p class="text-xs text-gray-500">Poin dihasilkan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Analytics -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 mb-2">
        <!-- Monthly Transactions Chart -->
        <div class="card-glass rounded-xl p-3 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-blue-500/10 to-green-500/10 rounded-full blur-2xl"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-gray-900">Transaksi Bulanan</h3>
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-green-500 rounded-lg flex items-center justify-center shadow-md">
                        <i class="fas fa-chart-line text-white text-xs"></i>
                    </div>
                </div>
                <div class="bg-white/60 backdrop-blur-sm rounded-lg p-3">
                    <canvas id="monthlyChart" width="400" height="180"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Users -->
        <div class="card-glass rounded-xl p-3 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-purple-500/10 to-pink-500/10 rounded-full blur-2xl"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-gray-900">Top Nasabah</h3>
                    <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center shadow-md">
                        <i class="fas fa-trophy text-white text-xs"></i>
                    </div>
                </div>
                <div class="space-y-3">
                    @foreach($topUsers as $index => $user)
                        <div class="flex items-center justify-between p-3 bg-white/40 backdrop-blur-sm rounded-lg border border-white/20 hover:bg-white/60 transition-all duration-300">
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-yellow-400 to-orange-500 text-white flex items-center justify-center text-xs font-bold shadow-md">
                                    {{ $index + 1 }}
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-semibold text-gray-900">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-600">{{ $user->email }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-green-600">{{ number_format($user->points_balance) }}</p>
                                <p class="text-xs text-gray-500">poin</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="card-glass rounded-xl overflow-hidden relative">
        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-indigo-500/10 to-blue-500/10 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <div class="px-3 py-3 border-b border-white/20 bg-white/30 backdrop-blur-sm">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold text-gray-900">Transaksi Terbaru</h3>
                    <div class="w-8 h-8 bg-gradient-to-br from-indigo-500 to-blue-500 rounded-lg flex items-center justify-center shadow-md">
                        <i class="fas fa-clock text-white text-xs"></i>
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-white/20 backdrop-blur-sm">
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Nasabah</th>
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Bank Sampah</th>
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Tanggal</th>
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Berat</th>
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Poin</th>
                            <th class="px-3 py-2 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @foreach($recentTransactions as $transaction)
                            <tr class="hover:bg-white/20 transition-all duration-300">
                                <td class="px-3 py-2 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center shadow-lg">
                                            <span class="text-white text-xs font-bold">{{ substr($transaction->user->name, 0, 1) }}</span>
                                        </div>
                                        <div class="ml-3">
                                            <div class="text-sm font-semibold text-gray-900">{{ $transaction->user->name }}</div>
                                            <div class="text-xs text-gray-600">{{ $transaction->user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-2 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $transaction->wasteBank->name }}</div>
                                </td>
                                <td class="px-3 py-2 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $transaction->date->format('d/m/Y') }}</div>
                                    <div class="text-xs text-gray-600">{{ $transaction->date->format('H:i') }}</div>
                                </td>
                                <td class="px-3 py-2 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-gray-900">{{ number_format($transaction->total_weight, 2) }} kg</div>
                                </td>
                                <td class="px-3 py-2 whitespace-nowrap">
                                    <div class="text-sm font-bold text-green-600">{{ number_format($transaction->points) }}</div>
                                </td>
                                <td class="px-3 py-2 whitespace-nowrap">
                                    <span class="status-badge status-{{ $transaction->status }}">
                                        {{ ucfirst($transaction->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Monthly transactions chart with modern styling
    const ctx = document.getElementById('monthlyChart').getContext('2d');
    const monthlyData = @json($monthlyData);
    
    const labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const data = new Array(12).fill(0);
    
    monthlyData.forEach(item => {
        data[item.month - 1] = item.count;
    });
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Transaksi',
                data: data,
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#3B82F6',
                pointBorderColor: '#FFFFFF',
                pointBorderWidth: 3,
                pointRadius: 6,
                pointHoverRadius: 8,
                pointHoverBackgroundColor: '#1D4ED8',
                pointHoverBorderColor: '#FFFFFF',
                pointHoverBorderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    grid: {
                        color: 'rgba(156, 163, 175, 0.2)',
                        borderColor: 'rgba(156, 163, 175, 0.3)'
                    },
                    ticks: {
                        color: '#6B7280',
                        font: {
                            size: 12,
                            weight: 500
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(156, 163, 175, 0.2)',
                        borderColor: 'rgba(156, 163, 175, 0.3)'
                    },
                    ticks: {
                        color: '#6B7280',
                        font: {
                            size: 12,
                            weight: 500
                        }
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            },
            elements: {
                line: {
                    tension: 0.4
                }
            }
        }
    });
});
</script>
@endpush
@endsection
