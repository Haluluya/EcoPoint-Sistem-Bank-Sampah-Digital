@extends('layouts.app')

@section('title', 'Edit Bank Sampah - EcoPoint')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Hero Header -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-green-600 via-emerald-600 to-teal-600 p-8 mb-8">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"%3E%3Cg fill-opacity="0.1"%3E%3Cpolygon fill="%23ffffff" points="50 0 60 40 100 50 60 60 50 100 40 60 0 50 40 40"/%3E%3C/g%3E%3C/svg%3E')] opacity-20"></div>
        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white/10 rounded-full blur-2xl animate-pulse"></div>
        <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-32 h-32 bg-white/10 rounded-full blur-3xl animate-float-reverse"></div>
        
        <div class="relative z-10">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-white mb-2">Edit Bank Sampah</h1>
                    <p class="text-emerald-100 text-lg">Perbarui informasi bank sampah</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('waste-banks.show', $wasteBank) }}" class="btn-gradient-secondary flex items-center">
                        <i class="fas fa-eye mr-2"></i>
                        Lihat Detail
                    </a>
                    <a href="{{ route('waste-banks.index') }}" class="btn-gradient-secondary flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('waste-banks.update', $wasteBank) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Form -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Basic Information -->
                <div class="card-glass rounded-2xl p-6 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-500/10 to-emerald-500/10 rounded-full blur-2xl"></div>
                    <div class="relative z-10">
                        <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                            <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-emerald-500 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-info text-white text-sm"></i>
                            </div>
                            Informasi Dasar
                        </h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Name -->
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nama Bank Sampah <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       name="name" 
                                       id="name" 
                                       value="{{ old('name', $wasteBank->name) }}"
                                       required
                                       class="w-full rounded-xl border-gray-200 bg-white/50 backdrop-blur-sm shadow-sm focus:border-green-500 focus:ring-green-500"
                                       placeholder="Nama bank sampah...">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div>
                                <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nomor Telepon <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="tel" 
                                           name="phone" 
                                           id="phone" 
                                           value="{{ old('phone', $wasteBank->phone) }}"
                                           required
                                           class="w-full rounded-xl border-gray-200 bg-white/50 backdrop-blur-sm shadow-sm focus:border-green-500 focus:ring-green-500 pl-10"
                                           placeholder="08123456789">
                                    <i class="fas fa-phone absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                </div>
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Email
                                </label>
                                <div class="relative">
                                    <input type="email" 
                                           name="email" 
                                           id="email" 
                                           value="{{ old('email', $wasteBank->email) }}"
                                           class="w-full rounded-xl border-gray-200 bg-white/50 backdrop-blur-sm shadow-sm focus:border-green-500 focus:ring-green-500 pl-10"
                                           placeholder="email@example.com">
                                    <i class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                </div>
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Manager -->
                            <div>
                                <label for="manager_name" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nama Pengelola <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="text" 
                                           name="manager_name" 
                                           id="manager_name" 
                                           value="{{ old('manager_name', $wasteBank->manager_name) }}"
                                           required
                                           class="w-full rounded-xl border-gray-200 bg-white/50 backdrop-blur-sm shadow-sm focus:border-green-500 focus:ring-green-500 pl-10"
                                           placeholder="Nama pengelola...">
                                    <i class="fas fa-user absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                </div>
                                @error('manager_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="mt-6">
                            <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">
                                Alamat Lengkap <span class="text-red-500">*</span>
                            </label>
                            <textarea name="address" 
                                      id="address" 
                                      rows="3"
                                      required
                                      class="w-full rounded-xl border-gray-200 bg-white/50 backdrop-blur-sm shadow-sm focus:border-green-500 focus:ring-green-500"
                                      placeholder="Alamat lengkap bank sampah...">{{ old('address', $wasteBank->address) }}</textarea>
                            @error('address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mt-6">
                            <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                                Deskripsi
                            </label>
                            <textarea name="description" 
                                      id="description" 
                                      rows="4"
                                      class="w-full rounded-xl border-gray-200 bg-white/50 backdrop-blur-sm shadow-sm focus:border-green-500 focus:ring-green-500"
                                      placeholder="Deskripsi bank sampah...">{{ old('description', $wasteBank->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Location & Coordinates -->
                <div class="card-glass rounded-2xl p-6 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-500/10 to-green-500/10 rounded-full blur-2xl"></div>
                    <div class="relative z-10">
                        <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-green-500 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-map-marker-alt text-white text-sm"></i>
                            </div>
                            Lokasi & Koordinat
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Latitude -->
                            <div>
                                <label for="latitude" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Latitude <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="number" 
                                           name="latitude" 
                                           id="latitude" 
                                           step="any"
                                           value="{{ old('latitude', $wasteBank->latitude) }}"
                                           required
                                           class="w-full rounded-xl border-gray-200 bg-white/50 backdrop-blur-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 pl-10"
                                           placeholder="-6.2088">
                                    <i class="fas fa-crosshairs absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                </div>
                                @error('latitude')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Longitude -->
                            <div>
                                <label for="longitude" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Longitude <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="number" 
                                           name="longitude" 
                                           id="longitude" 
                                           step="any"
                                           value="{{ old('longitude', $wasteBank->longitude) }}"
                                           required
                                           class="w-full rounded-xl border-gray-200 bg-white/50 backdrop-blur-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 pl-10"
                                           placeholder="106.8456">
                                    <i class="fas fa-crosshairs absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                </div>
                                @error('longitude')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="button" 
                                    id="getLocationBtn"
                                    class="btn-gradient-primary text-sm">
                                <i class="fas fa-crosshairs mr-2"></i>
                                Dapatkan Lokasi Saat Ini
                            </button>
                        </div>

                        <!-- Mini Map Preview -->
                        <div class="mt-6">
                            <div id="map" class="h-64 rounded-xl border border-gray-200 bg-gray-100"></div>
                        </div>
                    </div>
                </div>

                <!-- Operating Hours -->
                <div class="card-glass rounded-2xl p-6 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-500/10 to-blue-500/10 rounded-full blur-2xl"></div>
                    <div class="relative z-10">
                        <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                            <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-blue-500 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-clock text-white text-sm"></i>
                            </div>
                            Jam Operasional
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Open Time -->
                            <div>
                                <label for="open_time" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Jam Buka <span class="text-red-500">*</span>
                                </label>
                                <input type="time" 
                                       name="open_time" 
                                       id="open_time" 
                                       value="{{ old('open_time', $wasteBank->open_time) }}"
                                       required
                                       class="w-full rounded-xl border-gray-200 bg-white/50 backdrop-blur-sm shadow-sm focus:border-purple-500 focus:ring-purple-500">
                                @error('open_time')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Close Time -->
                            <div>
                                <label for="close_time" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Jam Tutup <span class="text-red-500">*</span>
                                </label>
                                <input type="time" 
                                       name="close_time" 
                                       id="close_time" 
                                       value="{{ old('close_time', $wasteBank->close_time) }}"
                                       required
                                       class="w-full rounded-xl border-gray-200 bg-white/50 backdrop-blur-sm shadow-sm focus:border-purple-500 focus:ring-purple-500">
                                @error('close_time')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Operating Days -->
                        <div class="mt-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">
                                Hari Operasional <span class="text-red-500">*</span>
                            </label>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                @php
                                    $days = [
                                        'senin' => 'Senin',
                                        'selasa' => 'Selasa', 
                                        'rabu' => 'Rabu',
                                        'kamis' => 'Kamis',
                                        'jumat' => 'Jumat',
                                        'sabtu' => 'Sabtu',
                                        'minggu' => 'Minggu'
                                    ];
                                    $operatingDays = old('operating_days', $wasteBank->operating_days ? json_decode($wasteBank->operating_days, true) : []);
                                @endphp
                                @foreach($days as $value => $label)
                                <label class="flex items-center p-3 rounded-xl bg-white/30 hover:bg-white/50 cursor-pointer transition-colors duration-200">
                                    <input type="checkbox" 
                                           name="operating_days[]" 
                                           value="{{ $value }}"
                                           {{ in_array($value, $operatingDays) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-purple-600 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                                    <span class="ml-2 text-sm font-medium text-gray-700">{{ $label }}</span>
                                </label>
                                @endforeach
                            </div>
                            @error('operating_days')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Image Upload -->
                <div class="card-glass rounded-2xl p-6 mb-6 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-orange-500/10 to-red-500/10 rounded-full blur-2xl"></div>
                    <div class="relative z-10">
                        <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                            <div class="w-8 h-8 bg-gradient-to-br from-orange-500 to-red-500 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-image text-white text-sm"></i>
                            </div>
                            Foto Bank Sampah
                        </h2>

                        @if($wasteBank->image)
                        <div class="mb-4">
                            <p class="text-sm text-gray-600 mb-2">Foto Saat Ini:</p>
                            <img src="{{ Storage::url($wasteBank->image) }}" alt="{{ $wasteBank->name }}" class="w-full h-48 object-cover rounded-xl">
                        </div>
                        @endif

                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl bg-white/30 backdrop-blur-sm hover:bg-white/50 transition-colors duration-200">
                            <div class="space-y-1 text-center">
                                <i class="fas fa-cloud-upload-alt text-3xl text-gray-400"></i>
                                <div class="text-sm text-gray-600">
                                    <label for="image" class="relative cursor-pointer rounded-md font-medium text-orange-600 hover:text-orange-500">
                                        <span>{{ $wasteBank->image ? 'Ganti foto' : 'Upload foto' }}</span>
                                        <input id="image" name="image" type="file" class="sr-only" accept="image/*">
                                    </label>
                                </div>
                                <p class="text-xs text-gray-500">PNG, JPG hingga 10MB</p>
                            </div>
                        </div>
                        @error('image')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Status & Statistics -->
                <div class="card-glass rounded-2xl p-6 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-green-500/10 to-blue-500/10 rounded-full blur-2xl"></div>
                    <div class="relative z-10">
                        <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                            <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-blue-500 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-chart-bar text-white text-sm"></i>
                            </div>
                            Status & Info
                        </h2>

                        <!-- Status -->
                        <div class="mb-6">
                            <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select name="status" 
                                    id="status" 
                                    required
                                    class="w-full rounded-xl border-gray-200 bg-white/50 backdrop-blur-sm shadow-sm focus:border-green-500 focus:ring-green-500">
                                <option value="active" {{ old('status', $wasteBank->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="inactive" {{ old('status', $wasteBank->status) === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                                <option value="maintenance" {{ old('status', $wasteBank->status) === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Statistics -->
                        <div class="space-y-4">
                            <div class="flex justify-between items-center p-3 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl">
                                <span class="text-sm text-gray-600">Total Transaksi:</span>
                                <span class="text-sm font-bold text-gray-900">{{ $wasteBank->transactions->count() ?? 0 }}</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-gradient-to-r from-blue-50 to-cyan-50 rounded-xl">
                                <span class="text-sm text-gray-600">Nasabah Aktif:</span>
                                <span class="text-sm font-bold text-gray-900">{{ $wasteBank->transactions->pluck('user_id')->unique()->count() ?? 0 }}</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl">
                                <span class="text-sm text-gray-600">Dibuat:</span>
                                <span class="text-sm font-bold text-gray-900">{{ $wasteBank->created_at->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="mt-8 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="{{ route('waste-banks.show', $wasteBank) }}" 
                   class="btn-gradient-secondary">
                    <i class="fas fa-eye mr-2"></i>
                    Lihat Detail
                </a>
                <a href="{{ route('waste-banks.index') }}" 
                   class="btn-gradient-secondary">
                    <i class="fas fa-times mr-2"></i>
                    Batal
                </a>
            </div>
            <button type="submit" 
                    class="btn-gradient-primary">
                <i class="fas fa-save mr-2"></i>
                Update Bank Sampah
            </button>
        </div>
    </form>
</div>

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize map
    const lat = {{ $wasteBank->latitude ?? -6.2088 }};
    const lng = {{ $wasteBank->longitude ?? 106.8456 }};
    
    const map = L.map('map').setView([lat, lng], 15);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    let marker = L.marker([lat, lng]).addTo(map);
    
    // Update marker when coordinates change
    function updateMarker() {
        const newLat = parseFloat(document.getElementById('latitude').value);
        const newLng = parseFloat(document.getElementById('longitude').value);
        
        if (!isNaN(newLat) && !isNaN(newLng)) {
            marker.setLatLng([newLat, newLng]);
            map.setView([newLat, newLng], 15);
        }
    }
    
    document.getElementById('latitude').addEventListener('change', updateMarker);
    document.getElementById('longitude').addEventListener('change', updateMarker);
    
    // Click to set location
    map.on('click', function(e) {
        const lat = e.latlng.lat;
        const lng = e.latlng.lng;
        
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;
        
        marker.setLatLng([lat, lng]);
    });
    
    // Get current location
    document.getElementById('getLocationBtn').addEventListener('click', function() {
        if (navigator.geolocation) {
            this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengambil lokasi...';
            
            navigator.geolocation.getCurrentPosition((position) => {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                
                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;
                
                marker.setLatLng([lat, lng]);
                map.setView([lat, lng], 15);
                
                this.innerHTML = '<i class="fas fa-crosshairs mr-2"></i>Dapatkan Lokasi Saat Ini';
            }, (error) => {
                alert('Gagal mendapatkan lokasi: ' + error.message);
                this.innerHTML = '<i class="fas fa-crosshairs mr-2"></i>Dapatkan Lokasi Saat Ini';
            });
        } else {
            alert('Geolocation tidak didukung oleh browser ini.');
        }
    });
    
    // Image preview
    const imageInput = document.getElementById('image');
    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.querySelector('.border-dashed');
                preview.innerHTML = `
                    <div class="text-center">
                        <img src="${e.target.result}" alt="Preview" class="max-h-32 rounded-lg mx-auto mb-2">
                        <p class="text-sm text-gray-600">${file.name}</p>
                    </div>
                `;
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>
@endpush
@endsection
