@extends('layouts.app')

@section('title', 'Peta Bank Sampah - EcoPoint')

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Peta Bank Sampah</h1>
            <p class="text-gray-600 mt-1">Temukan lokasi bank sampah aktif di sekitar Anda</p>
        </div>
        <div class="mt-4 sm:mt-0 flex items-center gap-2">
            <a href="{{ route('waste-banks.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium rounded-xl transition-colors duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke Daftar
            </a>
        </div>
    </div>

    <!-- Map Container -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div id="wasteBankMap" class="h-[70vh] w-full"></div>
        <div class="p-4 border-t border-gray-100 flex items-center justify-between text-sm text-gray-600">
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-2"><span class="w-3 h-3 inline-block rounded-full bg-green-600"></span>Aktif</span>
                <span class="inline-flex items-center gap-2"><span class="w-3 h-3 inline-block rounded-full bg-gray-400"></span>Lokasi Anda</span>
            </div>
            <button id="locateBtn" class="inline-flex items-center px-3 py-1.5 border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium rounded-lg transition-colors duration-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v.01M12 12v.01M12 16v.01M4 12a8 8 0 0116 0M12 4a8 8 0 010 16"/></svg>
                Lokasi Saya
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async function () {
    console.log('Loading map...');
    
    // Check if Leaflet is loaded
    if (typeof L === 'undefined') {
        console.error('Leaflet library not loaded');
        return;
    }

    // Default center (Jakarta)
    const defaultCenter = [-6.200000, 106.816666];

    // Init map
    const map = L.map('wasteBankMap', { zoomControl: false }).setView(defaultCenter, 12);
    L.control.zoom({ position: 'topright' }).addTo(map);

    // Tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    console.log('Map initialized');

    // Marker icons
    const greenIcon = L.icon({
        iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [0, -28],
        shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
        shadowSize: [41, 41],
    });

    const youIcon = L.divIcon({
        className: 'you-marker',
        html: '<div style="width:14px;height:14px;background:#9ca3af;border:2px solid #fff;border-radius:9999px;box-shadow:0 0 0 2px rgba(0,0,0,.1)"></div>',
        iconSize: [14,14],
        iconAnchor: [7,7],
    });

    // Load banks
    try {
        console.log('Fetching waste banks data...');
        const apiUrl = @json(route('waste-banks.map-data'));
        console.log('API URL:', apiUrl);
        
        const res = await fetch(apiUrl);
        
        if (!res.ok) {
            throw new Error(`HTTP error! status: ${res.status}`);
        }
        
        const banks = await res.json();
        console.log('Received banks data:', banks);
        
        if (!Array.isArray(banks)) {
            throw new Error('Invalid data format received');
        }
        
        const group = L.featureGroup();

        banks.forEach((bank, index) => {
            console.log(`Processing bank ${index + 1}:`, bank);
            
            if (!bank.latitude || !bank.longitude) {
                console.warn(`Bank ${bank.name} missing coordinates`);
                return;
            }
            
            const marker = L.marker([bank.latitude, bank.longitude], { icon: greenIcon });
            const popup = `
                <div style="min-width:220px">
                    <div style="font-weight:600;color:#111827">${bank.name}</div>
                    <div style="color:#6b7280;font-size:12px;margin:.25rem 0 .5rem">${bank.address}</div>
                    <div style="display:flex;justify-content:space-between;align-items:center">
                        <a href="${bank.url}" style="color:#16a34a;font-weight:600;font-size:12px;text-decoration:none">Lihat detail →</a>
                        <span style="background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;border-radius:9999px;padding:2px 8px;font-size:11px">${bank.transactions_count || 0} transaksi</span>
                    </div>
                </div>`;
            marker.bindPopup(popup);
            marker.addTo(group);
        });

        if (banks.length > 0) {
            group.addTo(map);
            map.fitBounds(group.getBounds().pad(0.2));
            console.log(`Added ${banks.length} markers to map`);
        } else {
            console.warn('No banks with valid coordinates found');
        }
    } catch (e) {
        console.error('Error loading waste banks data:', e);
        
        // Show error message on map
        const errorDiv = document.createElement('div');
        errorDiv.innerHTML = `
            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000;">
                <h3 style="color: #dc2626; margin: 0 0 10px 0;">Gagal Memuat Data</h3>
                <p style="margin: 0; color: #6b7280;">Tidak dapat memuat data bank sampah. Silakan coba lagi nanti.</p>
            </div>
        `;
        document.getElementById('wasteBankMap').appendChild(errorDiv);
    }

    // Geolocate
    const locateBtn = document.getElementById('locateBtn');
    locateBtn.addEventListener('click', () => {
        if (!navigator.geolocation) {
            alert('Geolokasi tidak didukung browser.');
            return;
        }
        
        navigator.geolocation.getCurrentPosition((pos) => {
            const { latitude, longitude } = pos.coords;
            L.marker([latitude, longitude], { icon: youIcon }).addTo(map);
            map.setView([latitude, longitude], 14);
        }, () => {
            alert('Tidak dapat mengambil lokasi Anda.');
        });
    });
});
</script>
@endpush
@endsection
