@extends('layouts.app')

@section('title', 'Laporan Sistem')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-slate-800 mb-2">Laporan Sistem</h1>
            <p class="text-slate-600">Analisis dan laporan komprehensif sistem EcoPoint</p>
        </div>

        <!-- Coming Soon Card -->
        <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-12 border border-slate-200/60 text-center">
            <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="ph ph-chart-line text-white text-3xl"></i>
            </div>
            
            <h2 class="text-2xl font-bold text-slate-800 mb-4">Fitur Laporan Segera Hadir</h2>
            <p class="text-slate-600 mb-8 max-w-md mx-auto">
                Halaman ini akan menampilkan laporan lengkap termasuk analitik transaksi, 
                performa sistem, dan insight bisnis.
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl mx-auto">
                <div class="p-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl border border-blue-200">
                    <i class="ph ph-chart-bar text-blue-600 text-2xl mb-3"></i>
                    <h3 class="font-semibold text-blue-800 mb-2">Laporan Transaksi</h3>
                    <p class="text-sm text-blue-700">Analisis transaksi harian, mingguan, dan bulanan</p>
                </div>
                
                <div class="p-6 bg-gradient-to-br from-green-50 to-green-100 rounded-xl border border-green-200">
                    <i class="ph ph-users text-green-600 text-2xl mb-3"></i>
                    <h3 class="font-semibold text-green-800 mb-2">Laporan Pengguna</h3>
                    <p class="text-sm text-green-700">Statistik pengguna dan aktivitas mereka</p>
                </div>
                
                <div class="p-6 bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl border border-purple-200">
                    <i class="ph ph-leaf text-purple-600 text-2xl mb-3"></i>
                    <h3 class="font-semibold text-purple-800 mb-2">Dampak Lingkungan</h3>
                    <p class="text-sm text-purple-700">Analisis kontribusi terhadap lingkungan</p>
                </div>
            </div>
            
            <div class="mt-8">
                <a href="{{ route('dashboard') }}" class="btn-primary">
                    <i class="ph ph-arrow-left mr-2"></i>
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
