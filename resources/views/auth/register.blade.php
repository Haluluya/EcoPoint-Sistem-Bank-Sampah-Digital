@extends('layouts.app')

@section('title', 'Register - EcoPoint')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-green-50/30 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-lg w-full">
        <!-- Modern Card Container -->
        <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-xl border border-slate-200/60 p-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="mx-auto w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg mb-6">
                    <i class="ph ph-recycle text-white text-2xl"></i>
                </div>
                <h1 class="text-2xl font-bold text-slate-800 mb-2">
                    Bergabung dengan EcoPoint
                </h1>
                <p class="text-slate-600">
                    Mulai perjalanan ramah lingkungan Anda hari ini
                </p>
            </div>
            
            <!-- Register Form -->
            <form action="{{ route('register') }}" method="POST" class="space-y-6">
                @csrf
                
                <!-- Name Field -->
                <div>
                    <label for="name" class="form-label">
                        <i class="ph ph-user mr-2"></i>
                        Nama Lengkap
                    </label>
                    <input 
                        id="name" 
                        name="name" 
                        type="text" 
                        autocomplete="name" 
                        required 
                        class="form-input @error('name') border-red-500 ring-red-200 @enderror" 
                        placeholder="Masukkan nama lengkap Anda"
                        value="{{ old('name') }}"
                    >
                    @error('name')
                        <div class="form-error">
                            <i class="ph ph-warning-circle mr-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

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
                        placeholder="Masukkan alamat email Anda"
                        value="{{ old('email') }}"
                    >
                    @error('email')
                        <div class="form-error">
                            <i class="ph ph-warning-circle mr-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Phone Field -->
                <div>
                    <label for="phone" class="form-label">
                        <i class="ph ph-phone mr-2"></i>
                        No. Telepon
                    </label>
                    <input 
                        id="phone" 
                        name="phone" 
                        type="tel" 
                        autocomplete="tel" 
                        class="form-input @error('phone') border-red-500 ring-red-200 @enderror" 
                        placeholder="Contoh: 08123456789"
                        value="{{ old('phone') }}"
                    >
                    @error('phone')
                        <div class="form-error">
                            <i class="ph ph-warning-circle mr-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Address Field -->
                <div>
                    <label for="address" class="form-label">
                        <i class="ph ph-map-pin mr-2"></i>
                        Alamat
                    </label>
                    <textarea 
                        id="address" 
                        name="address" 
                        rows="3" 
                        class="form-input @error('address') border-red-500 ring-red-200 @enderror" 
                        placeholder="Masukkan alamat lengkap Anda"
                    >{{ old('address') }}</textarea>
                    @error('address')
                        <div class="form-error">
                            <i class="ph ph-warning-circle mr-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Role Selection -->
                <div>
                    <label for="role" class="form-label">
                        <i class="ph ph-identification-badge mr-2"></i>
                        Daftar Sebagai
                    </label>
                    <select 
                        id="role" 
                        name="role" 
                        required 
                        class="form-input @error('role') border-red-500 ring-red-200 @enderror"
                    >
                        <option value="">Pilih peran Anda</option>
                        <option value="nasabah" {{ old('role') == 'nasabah' ? 'selected' : '' }}>
                            Nasabah - Saya ingin menyetor sampah
                        </option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                            Admin Bank Sampah - Saya mengelola bank sampah
                        </option>
                    </select>
                    @error('role')
                        <div class="form-error">
                            <i class="ph ph-warning-circle mr-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Password Fields Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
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
                                autocomplete="new-password" 
                                required 
                                class="form-input pr-12 @error('password') border-red-500 ring-red-200 @enderror" 
                                placeholder="Min. 8 karakter"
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

                    <!-- Confirm Password Field -->
                    <div>
                        <label for="password_confirmation" class="form-label">
                            <i class="ph ph-lock mr-2"></i>
                            Konfirmasi Password
                        </label>
                        <div class="relative">
                            <input 
                                id="password_confirmation" 
                                name="password_confirmation" 
                                type="password" 
                                autocomplete="new-password" 
                                required 
                                class="form-input pr-12" 
                                placeholder="Ulangi password"
                            >
                            <button 
                                type="button" 
                                onclick="togglePassword('password_confirmation')"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors"
                            >
                                <i class="ph ph-eye" id="password_confirmation-toggle"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Terms Agreement -->
                <div class="flex items-start space-x-3 p-4 bg-slate-50 rounded-xl">
                    <input 
                        id="terms" 
                        name="terms" 
                        type="checkbox" 
                        required
                        class="mt-1 w-4 h-4 text-green-600 bg-white border-slate-300 rounded focus:ring-green-500 focus:ring-2"
                    >
                    <label for="terms" class="text-sm text-slate-600">
                        Saya setuju dengan 
                        <a href="#" class="font-medium text-green-600 hover:text-green-700">Syarat & Ketentuan</a> 
                        dan 
                        <a href="#" class="font-medium text-green-600 hover:text-green-700">Kebijakan Privasi</a> 
                        EcoPoint
                    </label>
                </div>

                <!-- Register Button -->
                <button type="submit" class="btn-primary w-full group">
                    <i class="ph ph-user-plus mr-2 group-hover:scale-110 transition-transform"></i>
                    Daftar ke EcoPoint
                </button>

                <!-- Login Link -->
                <div class="text-center pt-4 border-t border-slate-200">
                    <p class="text-slate-600 text-sm">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="font-semibold text-green-600 hover:text-green-700 transition-colors ml-1">
                            Login sekarang
                        </a>
                    </p>
                </div>
            </form>
        </div>

        <!-- Benefits Footer -->
        <div class="mt-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
                <div class="bg-white/60 backdrop-blur-sm rounded-xl p-4 border border-slate-200/60">
                    <i class="ph ph-coins text-2xl text-green-500 mb-2"></i>
                    <h3 class="font-semibold text-slate-800 text-sm">Dapatkan Poin</h3>
                    <p class="text-xs text-slate-600">Tukar sampah jadi poin rewards</p>
                </div>
                <div class="bg-white/60 backdrop-blur-sm rounded-xl p-4 border border-slate-200/60">
                    <i class="ph ph-leaf text-2xl text-green-500 mb-2"></i>
                    <h3 class="font-semibold text-slate-800 text-sm">Ramah Lingkungan</h3>
                    <p class="text-xs text-slate-600">Bantu jaga kelestarian alam</p>
                </div>
                <div class="bg-white/60 backdrop-blur-sm rounded-xl p-4 border border-slate-200/60">
                    <i class="ph ph-users text-2xl text-green-500 mb-2"></i>
                    <h3 class="font-semibold text-slate-800 text-sm">Komunitas</h3>
                    <p class="text-xs text-slate-600">Bergabung dengan eco-warriors</p>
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

// Real-time password validation
document.getElementById('password').addEventListener('input', function() {
    const password = this.value;
    const confirmPassword = document.getElementById('password_confirmation').value;
    
    // Check password strength
    if (password.length >= 8) {
        this.classList.remove('border-red-500');
        this.classList.add('border-green-500');
    } else {
        this.classList.remove('border-green-500');
        this.classList.add('border-red-500');
    }
    
    // Check password match
    if (confirmPassword && password === confirmPassword) {
        document.getElementById('password_confirmation').classList.remove('border-red-500');
        document.getElementById('password_confirmation').classList.add('border-green-500');
    } else if (confirmPassword) {
        document.getElementById('password_confirmation').classList.remove('border-green-500');
        document.getElementById('password_confirmation').classList.add('border-red-500');
    }
});

document.getElementById('password_confirmation').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmPassword = this.value;
    
    if (password === confirmPassword) {
        this.classList.remove('border-red-500');
        this.classList.add('border-green-500');
    } else {
        this.classList.remove('border-green-500');
        this.classList.add('border-red-500');
    }
});
</script>
@endsection
