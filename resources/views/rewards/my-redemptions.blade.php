@extends('layouts.app')

@section('title', 'Riwayat Penukaran - EcoPoint')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Hero Header -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600 p-8 mb-8">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"%3E%3Cg fill-opacity="0.1"%3E%3Cpolygon fill="%23ffffff" points="50 0 60 40 100 50 60 60 50 100 40 60 0 50 40 40"/%3E%3C/g%3E%3C/svg%3E')] opacity-20"></div>
        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white/10 rounded-full blur-2xl animate-pulse"></div>
        <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-32 h-32 bg-white/10 rounded-full blur-3xl animate-float-reverse"></div>
        
        <div class="relative z-10">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-white mb-2">Riwayat Penukaran</h1>
                    <p class="text-purple-100 text-lg">Lihat semua reward yang telah Anda tukar</p>
                </div>
                <div class="mt-6 sm:mt-0">
                    <a href="{{ route('rewards.index') }}" class="btn-gradient-secondary flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali ke Katalog
                    </a>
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
                        <i class="fas fa-exchange-alt text-white text-xl"></i>
                    </div>
                    <div class="text-blue-500 text-sm font-medium bg-blue-50 px-2 py-1 rounded-lg">
                        Total
                    </div>
                </div>
                <div class="space-y-1">
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($redemptions->count()) }}</p>
                    <p class="text-sm text-gray-600 font-medium">Total Penukaran</p>
                    <p class="text-xs text-gray-500">Semua status</p>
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
                        Selesai
                    </div>
                </div>
                <div class="space-y-1">
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($redemptions->where('status', 'completed')->count()) }}</p>
                    <p class="text-sm text-gray-600 font-medium">Berhasil</p>
                    <p class="text-xs text-gray-500">Reward diterima</p>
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
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($redemptions->where('status', 'pending')->count()) }}</p>
                    <p class="text-sm text-gray-600 font-medium">Menunggu</p>
                    <p class="text-xs text-gray-500">Sedang diproses</p>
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
                        Poin
                    </div>
                </div>
                <div class="space-y-1">
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($redemptions->sum('points_used')) }}</p>
                    <p class="text-sm text-gray-600 font-medium">Poin Terpakai</p>
                    <p class="text-xs text-gray-500">Total poin</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Redemptions List -->
    <div class="card-glass rounded-2xl overflow-hidden relative">
        <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-br from-indigo-500/10 to-purple-500/10 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <div class="px-6 py-5 bg-white/30 backdrop-blur-sm border-b border-white/20">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center">
                        <div class="w-8 h-8 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-history text-white text-sm"></i>
                        </div>
                        Riwayat Penukaran Anda
                    </h3>
                </div>
            </div>

            @forelse($redemptions as $redemption)
                <div class="p-6 border-b border-white/10 hover:bg-white/20 transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-gift text-white text-xl"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900">{{ $redemption->reward->name }}</h4>
                                <p class="text-sm text-gray-600">{{ $redemption->reward->description }}</p>
                                <div class="flex items-center space-x-4 mt-2">
                                    <span class="text-xs text-gray-500">
                                        <i class="fas fa-calendar mr-1"></i>
                                        {{ $redemption->created_at->format('d M Y, H:i') }}
                                    </span>
                                    <span class="text-xs text-purple-600 font-semibold">
                                        <i class="fas fa-coins mr-1"></i>
                                        {{ number_format($redemption->points_used) }} poin
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="status-badge status-{{ $redemption->status }}">
                                {{ ucfirst($redemption->status) }}
                            </span>
                            @if($redemption->status === 'completed')
                                <p class="text-xs text-gray-500 mt-2">
                                    <i class="fas fa-check mr-1"></i>
                                    Selesai: {{ $redemption->updated_at->format('d M Y') }}
                                </p>
                            @elseif($redemption->status === 'pending')
                                <p class="text-xs text-gray-500 mt-2">
                                    <i class="fas fa-clock mr-1"></i>
                                    Menunggu konfirmasi admin
                                </p>
                            @elseif($redemption->status === 'rejected')
                                <p class="text-xs text-red-500 mt-2">
                                    <i class="fas fa-times mr-1"></i>
                                    {{ $redemption->notes ?? 'Ditolak oleh admin' }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center">
                    <div class="w-24 h-24 bg-gray-100 rounded-3xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-gift text-4xl text-gray-400"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum Ada Penukaran</h3>
                    <p class="text-gray-500 mb-6">Anda belum pernah menukar reward. Mulai kumpulkan poin dan tukar dengan reward menarik!</p>
                    <a href="{{ route('rewards.index') }}" class="btn-gradient-primary inline-flex items-center">
                        <i class="fas fa-gift mr-2"></i>
                        Lihat Katalog Reward
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    @if($redemptions->count() > 0)
        <!-- Pagination -->
        <div class="mt-8">
            {{ $redemptions->links() }}
        </div>
    @endif
</div>
@endsection
