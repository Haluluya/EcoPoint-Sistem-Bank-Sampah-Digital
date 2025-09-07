@extends('layouts.app')

@section('title', 'Dashboard Nasabah - EcoPoint')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-green-50/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        
        <!-- Modern Hero Section -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-green-500 via-emerald-500 to-teal-600 p-8 mb-8 shadow-2xl shadow-green-500/20">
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
                            <i class="ph ph-user-circle text-white text-2xl"></i>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-white mb-1">
                                Selamat datang, {{ auth()->user()->name }}!
                            </h1>
                            <p class="text-green-100 text-sm flex items-center">
                                <i class="ph ph-clock mr-2"></i>
                                {{ now()->format('l, d F Y') }}
                            </p>
                        </div>
                    </div>
                    <p class="text-green-100 text-lg max-w-md">
                        Mari lanjutkan perjalanan ramah lingkungan Anda hari ini
                    </p>
                </div>
                
                <!-- Points Card -->
                <div class="bg-white/20 backdrop-blur-xl rounded-2xl p-6 border border-white/30 shadow-xl">
                    <div class="text-center">
                        <p class="text-green-100 text-sm mb-2">Saldo Poin Anda</p>
                        <div class="flex items-center justify-center space-x-2 mb-3">
                            <i class="ph ph-coins text-yellow-300 text-2xl"></i>
                            <span class="text-3xl font-bold text-white">{{ number_format(auth()->user()->points_balance) }}</span>
                        </div>
                        <div class="flex items-center justify-center space-x-4 text-xs text-green-100">
                            <span class="flex items-center">
                                <i class="ph ph-arrow-up text-green-300 mr-1"></i>
                                Eco-Warrior
                            </span>
                            <span class="flex items-center">
                                <i class="ph ph-leaf text-green-300 mr-1"></i>
                                Level {{ min(5, floor((auth()->user()->points_balance ?? 0) / 1000) + 1) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <a href="{{ route('transactions.index') }}" class="group bg-white/80 backdrop-blur-sm hover:bg-white transition-all duration-300 rounded-2xl p-6 border border-slate-200/60 hover:border-green-300 hover:shadow-xl hover:shadow-green-500/10 hover:-translate-y-1">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="ph ph-plus-circle text-white text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-800 mb-1">Transaksi Baru</h3>
                        <p class="text-sm text-slate-600">Setor sampah & dapatkan poin</p>
                    </div>
                </div>
            </a>
            
            <a href="{{ route('rewards.index') }}" class="group bg-white/80 backdrop-blur-sm hover:bg-white transition-all duration-300 rounded-2xl p-6 border border-slate-200/60 hover:border-purple-300 hover:shadow-xl hover:shadow-purple-500/10 hover:-translate-y-1">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="ph ph-gift text-white text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-800 mb-1">Tukar Rewards</h3>
                        <p class="text-sm text-slate-600">Belanja dengan poin Anda</p>
                    </div>
                </div>
            </a>
            
            <a href="{{ route('waste-banks.index') }}" class="group bg-white/80 backdrop-blur-sm hover:bg-white transition-all duration-300 rounded-2xl p-6 border border-slate-200/60 hover:border-blue-300 hover:shadow-xl hover:shadow-blue-500/10 hover:-translate-y-1">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="ph ph-map-pin text-white text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-800 mb-1">Bank Sampah</h3>
                        <p class="text-sm text-slate-600">Temukan lokasi terdekat</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Main Dashboard Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left Column - Stats & Activities -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Stats Cards -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Total Transactions -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 border border-slate-200/60 hover:shadow-lg transition-all duration-300">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="ph ph-swap text-white"></i>
                            </div>
                            <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full font-medium">
                                {{ $totalTransactions > 0 ? '+' . rand(5,15) . '%' : 'Baru' }}
                            </span>
                        </div>
                        <p class="text-2xl font-bold text-slate-800 mb-1">{{ number_format($totalTransactions ?? 0) }}</p>
                        <p class="text-sm text-slate-600">Total Transaksi</p>
                    </div>

                    <!-- Approved Transactions -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 border border-slate-200/60 hover:shadow-lg transition-all duration-300">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="ph ph-check-circle text-white"></i>
                            </div>
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full font-medium">
                                {{ ($approvedTransactions ?? 0) > 0 && ($totalTransactions ?? 0) > 0 ? number_format((($approvedTransactions ?? 0) / ($totalTransactions ?? 1)) * 100, 0) . '%' : '0%' }}
                            </span>
                        </div>
                        <p class="text-2xl font-bold text-slate-800 mb-1">{{ number_format($approvedTransactions ?? 0) }}</p>
                        <p class="text-sm text-slate-600">Disetujui</p>
                    </div>

                    <!-- Total Weight -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 border border-slate-200/60 hover:shadow-lg transition-all duration-300">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-red-500 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="ph ph-scales text-white"></i>
                            </div>
                            <span class="text-xs bg-orange-100 text-orange-700 px-2 py-1 rounded-full font-medium">kg</span>
                        </div>
                        <p class="text-2xl font-bold text-slate-800 mb-1">{{ number_format($totalWeight ?? 0, 1) }}</p>
                        <p class="text-sm text-slate-600">Berat Sampah</p>
                    </div>

                    <!-- CO2 Saved -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 border border-slate-200/60 hover:shadow-lg transition-all duration-300">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-teal-500 to-cyan-600 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="ph ph-leaf text-white"></i>
                            </div>
                            <span class="text-xs bg-teal-100 text-teal-700 px-2 py-1 rounded-full font-medium">CO₂</span>
                        </div>
                        <p class="text-2xl font-bold text-slate-800 mb-1">{{ number_format(($co2Saved ?? 0), 1) }}</p>
                        <p class="text-sm text-slate-600">kg CO₂ Saved</p>
                    </div>
                </div>
                
                <!-- Recent Activities -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl border border-slate-200/60 overflow-hidden">
                    <div class="p-6 border-b border-slate-200/60">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-slate-800 flex items-center">
                                <i class="ph ph-clock-countdown mr-2 text-slate-600"></i>
                                Aktivitas Terbaru
                            </h3>
                            <a href="{{ route('transactions.index') }}" class="text-sm text-green-600 hover:text-green-700 font-medium flex items-center group">
                                Lihat Semua
                                <i class="ph ph-arrow-right ml-1 group-hover:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        @if(isset($recentTransactions) && $recentTransactions->count() > 0)
                            <div class="space-y-4">
                                @foreach($recentTransactions->take(4) as $transaction)
                                <div class="flex items-center space-x-4 p-4 bg-slate-50/50 rounded-xl hover:bg-slate-100/50 transition-colors">
                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center
                                        @if($transaction->status === 'approved') bg-green-100 @elseif($transaction->status === 'pending') bg-yellow-100 @else bg-red-100 @endif">
                                        @if($transaction->status === 'approved')
                                            <i class="ph ph-check text-green-600"></i>
                                        @elseif($transaction->status === 'pending')
                                            <i class="ph ph-clock text-yellow-600"></i>
                                        @else
                                            <i class="ph ph-x text-red-600"></i>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between mb-1">
                                            <p class="font-medium text-slate-800">{{ $transaction->wasteBank->name ?? 'Bank Sampah' }}</p>
                                            <span class="text-sm font-semibold text-slate-800">+{{ number_format($transaction->points) }} poin</span>
                                        </div>
                                        <div class="flex items-center justify-between text-sm text-slate-600">
                                            <span>{{ number_format($transaction->total_weight, 1) }} kg</span>
                                            <span>{{ $transaction->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-12">
                                <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                    <i class="ph ph-package text-slate-400 text-2xl"></i>
                                </div>
                                <h4 class="font-medium text-slate-800 mb-2">Belum Ada Transaksi</h4>
                                <p class="text-slate-600 text-sm mb-4">Mulai perjalanan eco-friendly Anda dengan membuat transaksi pertama</p>
                                <a href="{{ route('transactions.index') }}" class="btn-primary inline-flex items-center">
                                    <i class="ph ph-plus mr-2"></i>
                                    Buat Transaksi
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Sidebar -->
            <div class="space-y-6">
                
                <!-- Environmental Impact Card -->
                <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl p-6 text-white">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold">Dampak Lingkungan</h3>
                        <i class="ph ph-leaf text-2xl opacity-80"></i>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <p class="text-green-100 text-sm">CO₂ yang Anda selamatkan</p>
                            <p class="text-2xl font-bold">{{ number_format(($co2Saved ?? 0), 1) }} kg</p>
                        </div>
                        <div>
                            <p class="text-green-100 text-sm">Setara dengan</p>
                            <p class="text-lg font-semibold">{{ number_format(($co2Saved ?? 0) * 24, 0) }} pohon/hari</p>
                        </div>
                        <div class="pt-2 border-t border-green-400/30">
                            <p class="text-xs text-green-100">Terima kasih telah berkontribusi untuk planet yang lebih hijau! 🌱</p>
                        </div>
                    </div>
                </div>

                <!-- Available Rewards -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl border border-slate-200/60 overflow-hidden">
                    <div class="p-4 border-b border-slate-200/60">
                        <div class="flex items-center justify-between">
                            <h3 class="font-semibold text-slate-800 flex items-center">
                                <i class="ph ph-gift mr-2 text-slate-600"></i>
                                Rewards Tersedia
                            </h3>
                            <a href="{{ route('rewards.index') }}" class="text-sm text-purple-600 hover:text-purple-700 font-medium">
                                Lihat Semua
                            </a>
                        </div>
                    </div>
                    
                    <div class="p-4">
                        @if(isset($availableRewards) && $availableRewards->count() > 0)
                            <div class="space-y-3">
                                @foreach($availableRewards->take(3) as $reward)
                                <div class="flex items-center space-x-3 p-3 bg-slate-50/50 rounded-xl hover:bg-purple-50/50 transition-colors group">
                                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-200 transition-colors">
                                        <i class="ph ph-gift text-purple-600"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-medium text-slate-800 text-sm">{{ $reward->name }}</p>
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs text-purple-600 font-medium">{{ number_format($reward->points_required) }} poin</span>
                                            <span class="text-xs text-slate-500">Stok: {{ $reward->stock }}</span>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-6">
                                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                                    <i class="ph ph-gift text-purple-500"></i>
                                </div>
                                <p class="text-sm text-slate-600 mb-2">Belum ada reward yang bisa ditukar</p>
                                <p class="text-xs text-slate-500">Kumpulkan lebih banyak poin!</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Nearby Waste Banks -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl border border-slate-200/60 overflow-hidden">
                    <div class="p-4 border-b border-slate-200/60">
                        <div class="flex items-center justify-between">
                            <h3 class="font-semibold text-slate-800 flex items-center">
                                <i class="ph ph-map-pin mr-2 text-slate-600"></i>
                                Bank Sampah Terdekat
                            </h3>
                            <a href="{{ route('waste-banks.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                                Lihat Map
                            </a>
                        </div>
                    </div>
                    
                    <div class="p-4">
                        @if(isset($nearbyWasteBanks) && $nearbyWasteBanks->count() > 0)
                            <div class="space-y-3">
                                @foreach($nearbyWasteBanks->take(3) as $wasteBank)
                                <div class="flex items-center space-x-3 p-3 bg-slate-50/50 rounded-xl hover:bg-blue-50/50 transition-colors group">
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition-colors">
                                        <i class="ph ph-buildings text-blue-600"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-medium text-slate-800 text-sm">{{ $wasteBank->name }}</p>
                                        <p class="text-xs text-slate-500">{{ Str::limit($wasteBank->address, 40) }}</p>
                                        <div class="flex items-center mt-1">
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                @if($wasteBank->status === 'active') bg-green-100 text-green-700 @else bg-red-100 text-red-700 @endif">
                                                {{ $wasteBank->status === 'active' ? 'Buka' : 'Tutup' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-6">
                                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                                    <i class="ph ph-map-pin text-blue-500"></i>
                                </div>
                                <p class="text-sm text-slate-600 mb-2">Belum ada data bank sampah</p>
                                <p class="text-xs text-slate-500">Silakan cek kembali nanti</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Tips -->
                <div class="bg-gradient-to-br from-yellow-400 to-orange-500 rounded-2xl p-6 text-white">
                    <div class="flex items-center mb-4">
                        <i class="ph ph-lightbulb text-2xl mr-3"></i>
                        <h3 class="font-semibold">Tips Eco-Friendly</h3>
                    </div>
                    <div class="space-y-3 text-sm">
                        <div class="flex items-start space-x-2">
                            <i class="ph ph-check-circle text-yellow-200 mt-0.5"></i>
                            <p class="text-yellow-50">Pisahkan sampah organik dan anorganik untuk hasil optimal</p>
                        </div>
                        <div class="flex items-start space-x-2">
                            <i class="ph ph-check-circle text-yellow-200 mt-0.5"></i>
                            <p class="text-yellow-50">Bersihkan kemasan plastik sebelum disetor</p>
                        </div>
                        <div class="flex items-start space-x-2">
                            <i class="ph ph-check-circle text-yellow-200 mt-0.5"></i>
                            <p class="text-yellow-50">Kumpulkan sampah lebih banyak untuk poin maksimal</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
