@extends('layouts.app')

@section('title', 'Edit Kategori Sampah - EcoPoint')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center">
            <a href="{{ route('waste-categories.index') }}" 
               class="p-2 text-gray-600 hover:text-gray-900 rounded-lg mr-4">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Edit Kategori Sampah</h1>
                <p class="text-gray-600 mt-1">Perbarui informasi kategori sampah: {{ $wasteCategory->name }}</p>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
        <form action="{{ route('waste-categories.update', $wasteCategory) }}" method="POST" class="p-8">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Kategori <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $wasteCategory->name) }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Contoh: Plastik, Kertas, Logam">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Price per KG -->
                <div>
                    <label for="price_per_kg" class="block text-sm font-medium text-gray-700 mb-2">
                        Harga per KG (Rp) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="price_per_kg" name="price_per_kg" value="{{ old('price_per_kg', $wasteCategory->price_per_kg) }}" 
                           min="0" max="999999.99" step="0.01" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="2000">
                    @error('price_per_kg')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Icon -->
                <div>
                    <label for="icon" class="block text-sm font-medium text-gray-700 mb-2">
                        Icon (FontAwesome class)
                    </label>
                    <input type="text" id="icon" name="icon" value="{{ old('icon', $wasteCategory->icon) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="fas fa-recycle">
                    @error('icon')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Contoh: fas fa-recycle, fas fa-newspaper, fas fa-coins</p>
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Deskripsi
                    </label>
                    <textarea id="description" name="description" rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Deskripsi detail tentang kategori sampah ini...">{{ old('description', $wasteCategory->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end mt-8 pt-6 border-t border-gray-200">
                <div class="flex space-x-3">
                    <a href="{{ route('waste-categories.show', $wasteCategory) }}" 
                       class="px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors">
                        <i class="fas fa-save mr-2"></i>Update Kategori
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
