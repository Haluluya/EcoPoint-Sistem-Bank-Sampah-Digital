@extends('layouts.app')

@section('title', 'Transaksi Baru - EcoPoint')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center space-x-4 mb-4">
            <a href="{{ route('transactions.index') }}" 
               class="inline-flex items-center text-gray-600 hover:text-gray-900 transition-colors duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Kembali
            </a>
        </div>
        <h1 class="text-3xl font-bold text-gray-900">Transaksi Baru</h1>
        <p class="text-gray-600 mt-1">Setor sampah dan dapatkan poin reward</p>
    </div>

    <form action="{{ route('transactions.store') }}" method="POST" id="transactionForm">
        @csrf
        
        <!-- Transaction Info -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-6">Informasi Transaksi</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Waste Bank -->
                <div>
                    <label for="waste_bank_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Bank Sampah <span class="text-red-500">*</span>
                    </label>
            <select name="waste_bank_id" id="waste_bank_id" required 
                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                        <option value="">Pilih Bank Sampah</option>
                        @foreach($wasteBanks as $wasteBank)
                            <option value="{{ $wasteBank->id }}" {{ old('waste_bank_id') == $wasteBank->id ? 'selected' : '' }}>
                                {{ $wasteBank->name }} - {{ $wasteBank->address }}
                            </option>
                        @endforeach
                    </select>
                    @error('waste_bank_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date -->
                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Transaksi <span class="text-red-500">*</span>
                    </label>
              <input type="date" name="date" id="date" value="{{ old('date', date('Y-m-d')) }}" 
                  max="{{ date('Y-m-d') }}" required
                  class="w-full rounded-xl border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                    @error('date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Waste Items -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-semibold text-gray-900">Detail Sampah</h2>
                <button type="button" id="addItem" 
                        class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-xl transition-colors duration-200 text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Tambah Item
                </button>
            </div>

            <div id="wasteItems" class="space-y-4">
                <!-- Default Item -->
                <div class="waste-item border border-gray-200 rounded-xl p-4">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-medium text-gray-900">Item 1</h3>
                        <button type="button" class="remove-item text-red-600 hover:text-red-800 transition-colors duration-200 hidden">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Category -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Kategori Sampah <span class="text-red-500">*</span>
                            </label>
                            <select name="items[0][waste_category_id]" class="waste-category w-full rounded-xl border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($wasteCategories as $category)
                                    <option value="{{ $category->id }}" data-price="{{ $category->price_per_kg }}">
                                        {{ $category->name }} (Rp {{ number_format($category->price_per_kg) }}/kg)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Weight -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Berat (kg) <span class="text-red-500">*</span>
                            </label>
                <input type="number" name="items[0][weight]" step="0.1" min="0.1" max="1000" 
                    class="waste-weight w-full rounded-xl border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500" 
                                   placeholder="0.0" required>
                        </div>

                        <!-- Points Preview -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Estimasi Poin</label>
                            <div class="points-preview w-full px-4 py-3 bg-green-50 border border-green-200 rounded-xl text-green-800 font-semibold">
                                0 poin
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @error('items')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Summary -->
        <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-2xl border border-green-200 p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-900" id="totalItems">1</div>
                    <div class="text-sm text-gray-600">Total Item</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-900" id="totalWeight">0.0 kg</div>
                    <div class="text-sm text-gray-600">Total Berat</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-green-600" id="totalPoints">0 poin</div>
                    <div class="text-sm text-gray-600">Total Poin</div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex flex-col sm:flex-row gap-4 justify-end">
            <a href="{{ route('transactions.index') }}" 
               class="inline-flex justify-center items-center px-6 py-3 border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium rounded-xl transition-colors duration-200">
                Batal
            </a>
            <button type="submit" 
                    class="inline-flex justify-center items-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-xl transition-colors duration-200 shadow-sm hover:shadow-md">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Buat Transaksi
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let itemIndex = 0;
    
    // Add new waste item
    document.getElementById('addItem').addEventListener('click', function() {
        itemIndex++;
        const itemsContainer = document.getElementById('wasteItems');
        const newItem = createWasteItem(itemIndex);
        itemsContainer.insertAdjacentHTML('beforeend', newItem);
        updateSummary();
        updateRemoveButtons();
    });
    
    // Remove waste item
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-item')) {
            e.target.closest('.waste-item').remove();
            updateSummary();
            updateRemoveButtons();
            renumberItems();
        }
    });
    
    // Calculate points on change
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('waste-category') || e.target.classList.contains('waste-weight')) {
            updateItemPoints(e.target.closest('.waste-item'));
            updateSummary();
        }
    });
    
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('waste-weight')) {
            updateItemPoints(e.target.closest('.waste-item'));
            updateSummary();
        }
    });
    
    function createWasteItem(index) {
        return `
            <div class="waste-item border border-gray-200 rounded-xl p-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-gray-900">Item ${index + 1}</h3>
                    <button type="button" class="remove-item text-red-600 hover:text-red-800 transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Kategori Sampah <span class="text-red-500">*</span>
                        </label>
                        <select name="items[${index}][waste_category_id]" class="waste-category w-full rounded-xl border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($wasteCategories as $category)
                                <option value="{{ $category->id }}" data-price="{{ $category->price_per_kg }}">
                                    {{ $category->name }} (Rp {{ number_format($category->price_per_kg) }}/kg)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Berat (kg) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="items[${index}][weight]" step="0.1" min="0.1" max="1000" 
                               class="waste-weight w-full rounded-xl border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500" 
                               placeholder="0.0" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Estimasi Poin</label>
                        <div class="points-preview w-full px-4 py-3 bg-green-50 border border-green-200 rounded-xl text-green-800 font-semibold">
                            0 poin
                        </div>
                    </div>
                </div>
            </div>
        `;
    }
    
    function updateItemPoints(item) {
        const categorySelect = item.querySelector('.waste-category');
        const weightInput = item.querySelector('.waste-weight');
        const pointsPreview = item.querySelector('.points-preview');
        
        const selectedOption = categorySelect.options[categorySelect.selectedIndex];
        const price = selectedOption ? parseFloat(selectedOption.dataset.price) || 0 : 0;
        const weight = parseFloat(weightInput.value) || 0;
        const points = Math.floor(weight * price);
        
        pointsPreview.textContent = `${points.toLocaleString()} poin`;
    }
    
    function updateSummary() {
        const items = document.querySelectorAll('.waste-item');
        let totalWeight = 0;
        let totalPoints = 0;
        
        items.forEach(item => {
            const categorySelect = item.querySelector('.waste-category');
            const weightInput = item.querySelector('.waste-weight');
            
            const selectedOption = categorySelect.options[categorySelect.selectedIndex];
            const price = selectedOption ? parseFloat(selectedOption.dataset.price) || 0 : 0;
            const weight = parseFloat(weightInput.value) || 0;
            
            totalWeight += weight;
            totalPoints += Math.floor(weight * price);
        });
        
        document.getElementById('totalItems').textContent = items.length;
        document.getElementById('totalWeight').textContent = `${totalWeight.toFixed(1)} kg`;
        document.getElementById('totalPoints').textContent = `${totalPoints.toLocaleString()} poin`;
    }
    
    function updateRemoveButtons() {
        const items = document.querySelectorAll('.waste-item');
        items.forEach((item, index) => {
            const removeButton = item.querySelector('.remove-item');
            if (items.length > 1) {
                removeButton.classList.remove('hidden');
            } else {
                removeButton.classList.add('hidden');
            }
        });
    }
    
    function renumberItems() {
        const items = document.querySelectorAll('.waste-item');
        items.forEach((item, index) => {
            const title = item.querySelector('h3');
            title.textContent = `Item ${index + 1}`;
            
            // Update input names
            const categorySelect = item.querySelector('.waste-category');
            const weightInput = item.querySelector('.waste-weight');
            
            categorySelect.name = `items[${index}][waste_category_id]`;
            weightInput.name = `items[${index}][weight]`;
        });
        itemIndex = items.length - 1;
    }
    
    // Initialize
    updateSummary();
    updateRemoveButtons();
});
</script>
@endpush
@endsection
