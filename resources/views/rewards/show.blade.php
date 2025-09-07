@extends('layouts.app')

@section('title', 'Detail Reward - EcoPoint')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('rewards.index') }}" class="inline-flex items-center text-green-600 hover:text-green-500 font-medium">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Katalog Reward
        </a>
    </div>

    <!-- Reward Detail Card -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="md:flex">
            <!-- Image Section -->
            <div class="md:w-1/2">
                <div class="relative h-80 md:h-full bg-gradient-to-br from-green-100 to-emerald-100 flex items-center justify-center">
                    @if($reward->image)
                        <img src="{{ asset('storage/' . $reward->image) }}" alt="{{ $reward->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="text-center">
                            <i class="fas fa-gift text-6xl text-green-300 mb-4"></i>
                            <p class="text-green-600 font-medium">{{ $reward->name }}</p>
                        </div>
                    @endif
                    
                    <!-- Stock Badge -->
                    <div class="absolute top-4 right-4">
                        @if($reward->stock > 0)
                            <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-medium">
                                <i class="fas fa-check-circle mr-1"></i> Tersedia
                            </span>
                        @else
                            <span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm font-medium">
                                <i class="fas fa-times-circle mr-1"></i> Habis
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Content Section -->
            <div class="md:w-1/2 p-8">
                <div class="h-full flex flex-col">
                    <!-- Header -->
                    <div class="mb-6">
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $reward->name }}</h1>
                        <div class="flex items-center space-x-4 text-sm text-gray-600">
                            <span class="flex items-center">
                                <i class="fas fa-coins text-yellow-500 mr-1"></i>
                                {{ number_format($reward->points_required) }} Poin
                            </span>
                            <span class="flex items-center">
                                <i class="fas fa-box text-blue-500 mr-1"></i>
                                Stok: {{ $reward->stock }}
                            </span>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-8 flex-grow">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Deskripsi</h3>
                        <div class="text-gray-700 leading-relaxed">
                            {!! nl2br(e($reward->description)) !!}
                        </div>
                    </div>

                    <!-- User Points Status -->
                    @auth
                        <div class="mb-6 p-4 bg-gray-50 rounded-xl">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-600">Poin Anda saat ini:</p>
                                    <p class="text-xl font-bold text-green-600">{{ number_format(auth()->user()->points_balance) }} Poin</p>
                                </div>
                                <div class="text-right">
                                    @if(auth()->user()->points_balance >= $reward->points_required)
                                        <p class="text-sm text-green-600 font-medium">
                                            <i class="fas fa-check-circle mr-1"></i> Poin mencukupi
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            Sisa: {{ number_format(auth()->user()->points_balance - $reward->points_required) }} poin
                                        </p>
                                    @else
                                        <p class="text-sm text-red-600 font-medium">
                                            <i class="fas fa-times-circle mr-1"></i> Poin tidak mencukupi
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            Kurang: {{ number_format($reward->points_required - auth()->user()->points_balance) }} poin
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endauth

                    <!-- Action Buttons -->
                    <div class="space-y-3">
                        @auth
                            @if(auth()->user()->points_balance >= $reward->points_required && $reward->stock > 0)
                                <form method="POST" action="{{ route('rewards.redeem', $reward) }}" class="w-full">
                                    @csrf
                                    <button type="submit" 
                                            onclick="return confirm('Apakah Anda yakin ingin menukar {{ $reward->points_required }} poin untuk {{ $reward->name }}?')"
                                            class="w-full bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-bold py-4 px-6 rounded-xl transition-all duration-200 transform hover:scale-105 shadow-lg hover:shadow-xl">
                                        <i class="fas fa-exchange-alt mr-2"></i>
                                        Tukar Sekarang ({{ number_format($reward->points_required) }} Poin)
                                    </button>
                                </form>
                            @else
                                <button disabled class="w-full bg-gray-300 text-gray-500 font-bold py-4 px-6 rounded-xl cursor-not-allowed">
                                    @if($reward->stock <= 0)
                                        <i class="fas fa-times-circle mr-2"></i> Stok Habis
                                    @else
                                        <i class="fas fa-coins mr-2"></i> Poin Tidak Mencukupi
                                    @endif
                                </button>
                            @endif
                            
                            <a href="{{ route('rewards.my-redemptions') }}" class="block text-center bg-blue-50 hover:bg-blue-100 text-blue-600 font-medium py-3 px-6 rounded-xl transition-colors">
                                <i class="fas fa-history mr-2"></i>
                                Lihat Riwayat Penukaran
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="block text-center bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-4 px-6 rounded-xl transition-colors">
                                <i class="fas fa-sign-in-alt mr-2"></i>
                                Login untuk Menukar
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Rewards -->
    @if($relatedRewards && $relatedRewards->count() > 0)
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Reward Lainnya</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($relatedRewards as $relatedReward)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                        <div class="h-48 bg-gradient-to-br from-green-100 to-emerald-100 flex items-center justify-center">
                            @if($relatedReward->image)
                                <img src="{{ asset('storage/' . $relatedReward->image) }}" alt="{{ $relatedReward->name }}" class="w-full h-full object-cover">
                            @else
                                <i class="fas fa-gift text-4xl text-green-300"></i>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="font-bold text-gray-900 mb-2">{{ $relatedReward->name }}</h3>
                            <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ Str::limit($relatedReward->description, 80) }}</p>
                            <div class="flex items-center justify-between">
                                <span class="text-green-600 font-bold">
                                    <i class="fas fa-coins mr-1"></i>{{ number_format($relatedReward->points_required) }}
                                </span>
                                <a href="{{ route('rewards.show', $relatedReward) }}" class="text-blue-600 hover:text-blue-500 font-medium text-sm">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
