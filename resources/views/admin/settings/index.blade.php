@extends('layouts.admin')

@section('title', 'Pengaturan Lokasi')

@section('content')
<div class="max-w-3xl">
    <h1 class="text-xl font-black text-on-surface mb-1">Pengaturan Lokasi Puskesmas</h1>
    <p class="text-sm text-muted mb-6">Koordinat ini digunakan untuk memverifikasi check-in pasien berbasis lokasi (geolokasi).</p>

    @if ($errors->any())
        <div class="mb-5 px-4 py-3 bg-red-50 text-red-600 rounded-xl text-sm font-medium border border-red-100">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-outline-variant/30">
        <form action="{{ route('admin.settings.update') }}" method="POST" id="location-form">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-bold text-on-surface mb-2" for="latitude">Latitude</label>
                    <input type="number" step="any" id="latitude" name="latitude" value="{{ $latitude }}"
                        placeholder="-6.123456"
                        class="w-full border-2 border-gray-100 rounded-xl px-4 py-3 text-sm focus:border-primary focus:ring-0 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-on-surface mb-2" for="longitude">Longitude</label>
                    <input type="number" step="any" id="longitude" name="longitude" value="{{ $longitude }}"
                        placeholder="108.123456"
                        class="w-full border-2 border-gray-100 rounded-xl px-4 py-3 text-sm focus:border-primary focus:ring-0 outline-none">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-bold text-on-surface mb-2" for="radius">Radius Toleransi (meter)</label>
                <input type="number" id="radius" name="radius" value="{{ $radius }}" min="50" max="10000"
                    class="w-full sm:w-1/2 border-2 border-gray-100 rounded-xl px-4 py-3 text-sm focus:border-primary focus:ring-0 outline-none">
                <p class="text-[11px] text-muted mt-1">Pasien dianggap "berada di area puskesmas" jika jaraknya dari koordinat di atas kurang dari radius ini.</p>
            </div>

            {{-- Map Picker (Leaflet, tanpa API key) --}}
            <div class="mb-6">
                <p class="text-xs font-bold text-on-surface mb-2">Pilih Titik di Peta</p>
                <div id="map" class="w-full h-72 rounded-2xl overflow-hidden border border-gray-200 z-0"></div>
                <p class="text-[11px] text-muted mt-1">Klik peta untuk menetapkan koordinat. Tandai merah = titik Puskesmas.</p>
            </div>

            <button type="submit"
                class="bg-[#16a34a] text-white px-8 py-3.5 rounded-full font-bold text-sm hover:bg-[#15803d] transition shadow-lg shadow-green-500/30">
                Simpan Pengaturan
            </button>
        </form>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
    #map { z-index: 0; }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const radiusInput = document.getElementById('radius');

    let lat = parseFloat(latInput.value) || -6.7263;
    let lng = parseFloat(lngInput.value) || 108.5520;

    const map = L.map('map').setView([lat, lng], 15);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    const marker = L.marker([lat, lng], { draggable: true }).addTo(map);

    function updateCircle() {
        map.eachLayer((layer) => {
            if (layer instanceof L.Circle) map.removeLayer(layer);
        });
        const r = parseInt(radiusInput.value) || 200;
        L.circle([lat, lng], { radius: r, color: '#16a34a', fillOpacity: 0.1 }).addTo(map);
    }

    function setPosition(newLat, newLng) {
        lat = newLat;
        lng = newLng;
        latInput.value = lat.toFixed(6);
        lngInput.value = lng.toFixed(6);
        marker.setLatLng([lat, lng]);
        updateCircle();
    }

    marker.on('dragend', () => {
        const p = marker.getLatLng();
        setPosition(p.lat, p.lng);
    });

    map.on('click', (e) => setPosition(e.latlng.lat, e.latlng.lng));

    radiusInput.addEventListener('input', updateCircle);

    updateCircle();
</script>
@endpush
