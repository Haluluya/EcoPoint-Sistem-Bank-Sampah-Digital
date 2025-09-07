@extends('layouts.app')

@section('title', 'Edit Reward - EcoPoint')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Hero Header -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-purple-600 via-pink-600 to-red-600 p-8 mb-8">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"%3E%3Cg fill-opacity="0.1"%3E%3Cpolygon fill="%23ffffff" points="50 0 60 40 100 50 60 60 50 100 40 60 0 50 40 40"/%3E%3C/g%3E%3C/svg%3E')] opacity-20"></div>
        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white/10 rounded-full blur-2xl animate-pulse"></div>
        <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-32 h-32 bg-white/10 rounded-full blur-3xl animate-float-reverse"></div>
        
        <div class="relative z-10">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-white mb-2">Edit Reward</h1>
                    <p class="text-pink-100 text-lg">Perbarui informasi reward</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('rewards.show', $reward) }}" class="btn-gradient-secondary flex items-center">
                        <i class="fas fa-eye mr-2"></i>
                        Lihat Detail
                    </a>
                    <a href="{{ route('rewards.index') }}" class="btn-gradient-secondary flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('rewards.update', $reward) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <!-- Basic Information -->
        <div class="card-glass rounded-2xl p-6 mb-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-500/10 to-pink-500/10 rounded-full blur-2xl"></div>
            <div class="relative z-10">
                <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                    <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-info text-white text-sm"></i>
                    </div>
                    Informasi Dasar
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Reward <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               value="{{ old('name', $reward->name) }}"
                               required
                               class="w-full rounded-xl border-gray-200 bg-white/50 backdrop-blur-sm shadow-sm focus:border-purple-500 focus:ring-purple-500"
                               placeholder="Nama reward...">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div>
                        <label for="category" class="block text-sm font-semibold text-gray-700 mb-2">
                            Kategori <span class="text-red-500">*</span>
                        </label>
                        <select name="category" 
                                id="category" 
                                required
                                class="w-full rounded-xl border-gray-200 bg-white/50 backdrop-blur-sm shadow-sm focus:border-purple-500 focus:ring-purple-500">
                            <option value="">Pilih Kategori</option>
                            <option value="elektronik" {{ old('category', $reward->category) === 'elektronik' ? 'selected' : '' }}>Elektronik</option>
                            <option value="voucher" {{ old('category', $reward->category) === 'voucher' ? 'selected' : '' }}>Voucher</option>
                            <option value="makanan" {{ old('category', $reward->category) === 'makanan' ? 'selected' : '' }}>Makanan & Minuman</option>
                            <option value="fashion" {{ old('category', $reward->category) === 'fashion' ? 'selected' : '' }}>Fashion</option>
                            <option value="kesehatan" {{ old('category', $reward->category) === 'kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                            <option value="rumah_tangga" {{ old('category', $reward->category) === 'rumah_tangga' ? 'selected' : '' }}>Rumah Tangga</option>
                            <option value="lainnya" {{ old('category', $reward->category) === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('category')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Points Required -->
                    <div>
                        <label for="points_required" class="block text-sm font-semibold text-gray-700 mb-2">
                            Poin Diperlukan <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" 
                                   name="points_required" 
                                   id="points_required" 
                                   value="{{ old('points_required', $reward->points_required) }}"
                                   required
                                   min="1"
                                   class="w-full rounded-xl border-gray-200 bg-white/50 backdrop-blur-sm shadow-sm focus:border-purple-500 focus:ring-purple-500 pl-10"
                                   placeholder="1000">
                            <i class="fas fa-coins absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        </div>
                        @error('points_required')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Stock -->
                    <div>
                        <label for="stock" class="block text-sm font-semibold text-gray-700 mb-2">
                            Stok <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" 
                                   name="stock" 
                                   id="stock" 
                                   value="{{ old('stock', $reward->stock) }}"
                                   required
                                   min="0"
                                   class="w-full rounded-xl border-gray-200 bg-white/50 backdrop-blur-sm shadow-sm focus:border-purple-500 focus:ring-purple-500 pl-10"
                                   placeholder="10">
                            <i class="fas fa-boxes absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        </div>
                        @error('stock')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div class="mt-6">
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                        Deskripsi <span class="text-red-500">*</span>
                    </label>
                    <textarea name="description" 
                              id="description" 
                              rows="4"
                              required
                              class="w-full rounded-xl border-gray-200 bg-white/50 backdrop-blur-sm shadow-sm focus:border-purple-500 focus:ring-purple-500"
                              placeholder="Deskripsi reward...">{{ old('description', $reward->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Image and Status -->
        <div class="card-glass rounded-2xl p-6 mb-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-500/10 to-purple-500/10 rounded-full blur-2xl"></div>
            <div class="relative z-10">
                <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-500 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-image text-white text-sm"></i>
                    </div>
                    Gambar & Status
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Current Image & New Image -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Gambar Reward
                        </label>
                        
                        @if($reward->image)
                        <div class="mb-4 p-4 bg-gray-50 rounded-xl">
                            <p class="text-sm text-gray-600 mb-2">Gambar Saat Ini:</p>
                            <img src="{{ Storage::url($reward->image) }}" alt="{{ $reward->name }}" class="w-32 h-32 object-cover rounded-lg">
                        </div>
                        @endif
                        
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl bg-white/30 backdrop-blur-sm hover:bg-white/50 transition-colors duration-200">
                            <div class="space-y-1 text-center">
                                <i class="fas fa-cloud-upload-alt text-4xl text-gray-400"></i>
                                <div class="flex text-sm text-gray-600">
                                    <label for="image" class="relative cursor-pointer rounded-md font-medium text-purple-600 hover:text-purple-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-purple-500">
                                        <span>{{ $reward->image ? 'Ganti gambar' : 'Upload file' }}</span>
                                        <input id="image" name="image" type="file" class="sr-only" accept="image/*">
                                    </label>
                                    <p class="pl-1">atau drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500">PNG, JPG, GIF hingga 10MB</p>
                            </div>
                        </div>
                        @error('image')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select name="status" 
                                id="status" 
                                required
                                class="w-full rounded-xl border-gray-200 bg-white/50 backdrop-blur-sm shadow-sm focus:border-purple-500 focus:ring-purple-500">
                            <option value="active" {{ old('status', $reward->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ old('status', $reward->status) === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <!-- Terms -->
                        <div class="mt-4">
                            <label for="terms" class="block text-sm font-semibold text-gray-700 mb-2">
                                Syarat & Ketentuan
                            </label>
                            <textarea name="terms" 
                                      id="terms" 
                                      rows="3"
                                      class="w-full rounded-xl border-gray-200 bg-white/50 backdrop-blur-sm shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                      placeholder="Syarat dan ketentuan penukaran...">{{ old('terms', $reward->terms) }}</textarea>
                            @error('terms')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Statistics -->
                        <div class="mt-6 p-4 bg-gradient-to-r from-green-50 to-blue-50 rounded-xl">
                            <h3 class="text-sm font-semibold text-gray-700 mb-3">Statistik</h3>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Total Ditukar:</span>
                                    <span class="text-sm font-semibold text-gray-900">{{ $reward->redemptions->count() ?? 0 }} kali</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Stok Tersisa:</span>
                                    <span class="text-sm font-semibold text-gray-900">{{ $reward->stock }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Dibuat:</span>
                                    <span class="text-sm font-semibold text-gray-900">{{ $reward->created_at->format('d M Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="{{ route('rewards.show', $reward) }}" 
                   class="btn-gradient-secondary">
                    <i class="fas fa-eye mr-2"></i>
                    Lihat Detail
                </a>
                <a href="{{ route('rewards.index') }}" 
                   class="btn-gradient-secondary">
                    <i class="fas fa-times mr-2"></i>
                    Batal
                </a>
            </div>
            <button type="submit" 
                    class="btn-gradient-primary">
                <i class="fas fa-save mr-2"></i>
                Update Reward
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Image preview functionality
    const imageInput = document.getElementById('image');
    const previewContainer = document.querySelector('.border-dashed');
    
    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewContainer.innerHTML = `
                    <div class="text-center">
                        <img src="${e.target.result}" alt="Preview" class="max-h-32 rounded-lg mx-auto mb-2">
                        <p class="text-sm text-gray-600">${file.name}</p>
                        <button type="button" onclick="clearImage()" class="text-xs text-red-600 hover:text-red-500 mt-1">
                            <i class="fas fa-times mr-1"></i>Hapus
                        </button>
                    </div>
                `;
            };
            reader.readAsDataURL(file);
        }
    });
    
    // Clear image function
    window.clearImage = function() {
        imageInput.value = '';
        previewContainer.innerHTML = `
            <div class="space-y-1 text-center">
                <i class="fas fa-cloud-upload-alt text-4xl text-gray-400"></i>
                <div class="flex text-sm text-gray-600">
                    <label for="image" class="relative cursor-pointer rounded-md font-medium text-purple-600 hover:text-purple-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-purple-500">
                        <span>Ganti gambar</span>
                        <input id="image" name="image" type="file" class="sr-only" accept="image/*">
                    </label>
                    <p class="pl-1">atau drag and drop</p>
                </div>
                <p class="text-xs text-gray-500">PNG, JPG, GIF hingga 10MB</p>
            </div>
        `;
    };
});
</script>
@endpush
@endsection
