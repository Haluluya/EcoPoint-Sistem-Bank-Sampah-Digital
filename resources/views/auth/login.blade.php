@extends('layouts.app')

@section('title', 'Login - EcoPoint')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-green-50/30 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full">
        <!-- Modern Card Container -->
        <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-xl border border-slate-200/60 p-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="mx-auto w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg mb-6">
                    <i class="ph ph-recycle text-white text-2xl"></i>
                </div>
                <h1 class="text-2xl font-bold text-slate-800 mb-2">
                    Selamat Datang Kembali
                </h1>
                <p class="text-slate-600">
                    Masuk ke akun EcoPoint Anda
                </p>
            </div>
            
            <!-- Login Form -->
            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf
                
                <!-- Email Field -->
                <div>
                    <label for="email" class="form-label">
                        <i class="ph ph-envelope mr-2"></i>
                        Email
                    </label>
                    <input 
                        id="email" 
                        name="email" 
                        type="email" 
                        autocomplete="email" 
                        required 
                        class="form-input @error('email') border-red-500 ring-red-200 @enderror" 
                        placeholder="Masukkan email Anda"
                        value="{{ old('email') }}"
                    >
                    @error('email')
                        <div class="form-error">
                            <i class="ph ph-warning-circle mr-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="form-label">
                        <i class="ph ph-lock mr-2"></i>
                        Password
                    </label>
                    <div class="relative">
                        <input 
                            id="password" 
                            name="password" 
                            type="password" 
                            autocomplete="current-password" 
                            required 
                            class="form-input pr-12 @error('password') border-red-500 ring-red-200 @enderror" 
                            placeholder="Masukkan password Anda"
                        >
                        <button 
                            type="button" 
                            onclick="togglePassword('password')"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors"
                        >
                            <i class="ph ph-eye" id="password-toggle"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="form-error">
                            <i class="ph ph-warning-circle mr-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input 
                            id="remember_me" 
                            name="remember" 
                            type="checkbox" 
                            class="w-4 h-4 text-green-600 bg-white border-slate-300 rounded focus:ring-green-500 focus:ring-2"
                        >
                        <label for="remember_me" class="ml-2 text-sm text-slate-600">
                            Ingat saya
                        </label>
                    </div>
                    <a href="#" class="text-sm font-medium text-green-600 hover:text-green-700 transition-colors">
                        Lupa password?
                    </a>
                </div>

                <!-- Login Button -->
                <button type="submit" class="btn-primary w-full group">
                    <i class="ph ph-sign-in mr-2 group-hover:translate-x-1 transition-transform"></i>
                    Masuk ke EcoPoint
                </button>

                <!-- Register Link -->
                <div class="text-center pt-4 border-t border-slate-200">
                    <p class="text-slate-600 text-sm">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="font-semibold text-green-600 hover:text-green-700 transition-colors ml-1">
                            Daftar sekarang
                        </a>
                    </p>
                </div>
            </form>
        </div>

        <!-- Features Footer -->
        <div class="mt-8 text-center">
            <div class="flex justify-center space-x-6 text-sm text-slate-500">
                <div class="flex items-center">
                    <i class="ph ph-shield-check mr-1 text-green-500"></i>
                    Aman & Terpercaya
                </div>
                <div class="flex items-center">
                    <i class="ph ph-leaf mr-1 text-green-500"></i>
                    Ramah Lingkungan
                </div>
                <div class="flex items-center">
                    <i class="ph ph-coins mr-1 text-green-500"></i>
                    Dapatkan Rewards
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Password Toggle -->
<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const toggle = document.getElementById(fieldId + '-toggle');
    
    if (field.type === 'password') {
        field.type = 'text';
        toggle.className = 'ph ph-eye-slash';
    } else {
        field.type = 'password';
        toggle.className = 'ph ph-eye';
    }
}
</script>
@endsection
