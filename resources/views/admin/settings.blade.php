@extends('layouts.admin')

@section('title', 'Pengaturan Absensi - VegiePack')
@section('page-title', 'Pengaturan Absensi')

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endpush

@section('content')
<form action="{{ route('admin.settings.save') }}" method="POST" class="space-y-6 max-w-4xl">
    @csrf

    @if($errors->any())
    <div class="p-4 bg-red-900/30 border border-red-700/50 rounded-xl text-red-300 text-sm space-y-1">
        @foreach($errors->all() as $error)
        <p class="flex items-center gap-2"><i data-lucide="x-circle" class="w-3.5 h-3.5"></i> {{ $error }}</p>
        @endforeach
    </div>
    @endif

    {{-- ── JAM ABSEN ──────────────────────────────────────── --}}
    <div class="glass-card rounded-2xl p-6">
        <h3 class="text-white font-semibold mb-5 flex items-center gap-2">
            <i data-lucide="clock" class="w-4 h-4 text-green-400"></i>
            Pengaturan Waktu Absensi
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Absen Masuk --}}
            <div class="space-y-4">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-2 h-2 rounded-full bg-blue-400"></div>
                    <p class="text-blue-300 text-sm font-medium">Absen Masuk</p>
                </div>
                <div>
                    <label class="block text-vegie-400 text-xs mb-1.5 uppercase tracking-wide">Jam Mulai</label>
                    <input type="time" name="check_in_start"
                           value="{{ old('check_in_start', substr($settings->check_in_start, 0, 5)) }}"
                           class="w-full bg-vegie-900/60 border border-vegie-700 text-white rounded-xl px-4 py-3 text-sm font-mono focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500/30 transition-colors">
                </div>
                <div>
                    <label class="block text-vegie-400 text-xs mb-1.5 uppercase tracking-wide">Jam Akhir (Batas Absen)</label>
                    <input type="time" name="check_in_end"
                           value="{{ old('check_in_end', substr($settings->check_in_end, 0, 5)) }}"
                           class="w-full bg-vegie-900/60 border border-vegie-700 text-white rounded-xl px-4 py-3 text-sm font-mono focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500/30 transition-colors">
                </div>
            </div>

            {{-- Absen Pulang --}}
            <div class="space-y-4">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-2 h-2 rounded-full bg-purple-400"></div>
                    <p class="text-purple-300 text-sm font-medium">Absen Pulang</p>
                </div>
                <div>
                    <label class="block text-vegie-400 text-xs mb-1.5 uppercase tracking-wide">Jam Mulai</label>
                    <input type="time" name="check_out_start"
                           value="{{ old('check_out_start', substr($settings->check_out_start, 0, 5)) }}"
                           class="w-full bg-vegie-900/60 border border-vegie-700 text-white rounded-xl px-4 py-3 text-sm font-mono focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500/30 transition-colors">
                </div>
                <div>
                    <label class="block text-vegie-400 text-xs mb-1.5 uppercase tracking-wide">Jam Akhir</label>
                    <input type="time" name="check_out_end"
                           value="{{ old('check_out_end', substr($settings->check_out_end, 0, 5)) }}"
                           class="w-full bg-vegie-900/60 border border-vegie-700 text-white rounded-xl px-4 py-3 text-sm font-mono focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500/30 transition-colors">
                </div>
            </div>
        </div>

        {{-- Toleransi --}}
        <div class="mt-4 pt-4 border-t border-vegie-800">
            <label class="block text-vegie-400 text-xs mb-1.5 uppercase tracking-wide">Toleransi Keterlambatan</label>
            <div class="flex items-center gap-3">
                <input type="range" name="late_tolerance_minutes" id="toleranceRange"
                       value="{{ old('late_tolerance_minutes', $settings->late_tolerance_minutes) }}"
                       min="0" max="60" step="5"
                       class="flex-1 accent-green-500"
                       oninput="document.getElementById('toleranceVal').textContent = this.value">
                <div class="bg-vegie-900/60 border border-vegie-700 rounded-xl px-4 py-2 min-w-[80px] text-center">
                    <span class="text-white font-mono font-bold" id="toleranceVal">{{ $settings->late_tolerance_minutes }}</span>
                    <span class="text-vegie-400 text-xs ml-1">menit</span>
                </div>
            </div>
            <p class="text-vegie-500 text-xs mt-1">Karyawan masih dianggap tepat waktu dalam rentang toleransi ini.</p>
        </div>
    </div>

    {{-- ── GEOFENCING / LOKASI ─────────────────────────────── --}}
    <div class="glass-card rounded-2xl p-6">
        <h3 class="text-white font-semibold mb-2 flex items-center gap-2">
            <i data-lucide="map-pin" class="w-4 h-4 text-green-400"></i>
            Pengaturan Geofencing (Radius Lokasi)
        </h3>
        <p class="text-vegie-400 text-sm mb-5">Karyawan hanya bisa absen jika berada dalam radius yang ditentukan dari lokasi kantor.</p>

        {{-- Map --}}
        <div id="map" class="w-full h-64 rounded-xl overflow-hidden border border-vegie-700 mb-4"></div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-vegie-400 text-xs mb-1.5 uppercase tracking-wide">Nama Lokasi</label>
                <input type="text" name="location_name"
                       value="{{ old('location_name', $settings->location_name) }}"
                       placeholder="Contoh: Kantor Pusat Surabaya"
                       class="w-full bg-vegie-900/60 border border-vegie-700 text-white rounded-xl px-4 py-3 text-sm placeholder-vegie-600 focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500/30 transition-colors">
            </div>
            <div>
                <label class="block text-vegie-400 text-xs mb-1.5 uppercase tracking-wide">Latitude</label>
                <input type="text" name="location_lat" id="location_lat"
                       value="{{ old('location_lat', $settings->location_lat) }}"
                       placeholder="-7.257472"
                       class="w-full bg-vegie-900/60 border border-vegie-700 text-white rounded-xl px-4 py-3 text-sm font-mono placeholder-vegie-600 focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500/30 transition-colors">
            </div>
            <div>
                <label class="block text-vegie-400 text-xs mb-1.5 uppercase tracking-wide">Longitude</label>
                <input type="text" name="location_lng" id="location_lng"
                       value="{{ old('location_lng', $settings->location_lng) }}"
                       placeholder="112.752088"
                       class="w-full bg-vegie-900/60 border border-vegie-700 text-white rounded-xl px-4 py-3 text-sm font-mono placeholder-vegie-600 focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500/30 transition-colors">
            </div>
        </div>

        <div class="mt-4 flex items-center gap-4">
            <div class="flex-1">
                <label class="block text-vegie-400 text-xs mb-1.5 uppercase tracking-wide">Radius Absen (meter)</label>
                <div class="flex items-center gap-3">
                    <input type="range" id="radiusRange"
                           value="{{ $settings->location_radius_meters }}"
                           min="10" max="1000" step="10"
                           class="flex-1 accent-green-500"
                           oninput="updateRadius(this.value)">
                    <input type="number" name="location_radius_meters" id="radiusInput"
                           value="{{ old('location_radius_meters', $settings->location_radius_meters) }}"
                           min="10" max="5000"
                           class="w-24 bg-vegie-900/60 border border-vegie-700 text-white rounded-xl px-3 py-2 text-sm font-mono text-center focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500/30 transition-colors"
                           oninput="document.getElementById('radiusRange').value = this.value; updateCircle()">
                    <span class="text-vegie-400 text-sm">m</span>
                </div>
            </div>
            <button type="button" onclick="getMyLocation()"
                    class="btn-primary text-white text-sm px-4 py-3 rounded-xl flex items-center gap-2 mt-4">
                <i data-lucide="crosshair" class="w-4 h-4"></i>
                Lokasi Saya
            </button>
        </div>
    </div>

    {{-- ── SUBMIT ──────────────────────────────────────────── --}}
    <div class="flex justify-end gap-3">
        <a href="{{ route('admin.dashboard') }}"
           class="px-6 py-3 text-sm text-vegie-300 hover:text-white border border-vegie-700 hover:border-vegie-500 rounded-xl transition-colors">
            Batal
        </a>
        <button type="submit"
                class="btn-accent px-8 py-3 text-sm font-semibold rounded-xl flex items-center gap-2">
            <i data-lucide="save" class="w-4 h-4"></i>
            Simpan Pengaturan
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
    // ── MAP INITIALIZATION ──────────────────────────────────
    const defaultLat = {{ $settings->location_lat ?? -7.257472 }};
    const defaultLng = {{ $settings->location_lng ?? 112.752088 }};
    const defaultRadius = {{ $settings->location_radius_meters ?? 100 }};

    const map = L.map('map').setView([defaultLat, defaultLng], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    // Custom icon
    const greenIcon = L.divIcon({
        html: `<div style="background:#2e7d52;border:3px solid #7dde9a;width:20px;height:20px;border-radius:50%;box-shadow:0 0 12px rgba(125,222,154,0.5)"></div>`,
        className: '',
        iconAnchor: [10, 10],
    });

    let marker = L.marker([defaultLat, defaultLng], { icon: greenIcon, draggable: true }).addTo(map);
    let circle = L.circle([defaultLat, defaultLng], {
        radius: defaultRadius,
        color: '#7dde9a',
        fillColor: '#2e7d52',
        fillOpacity: 0.15,
        weight: 2,
        dashArray: '6,4'
    }).addTo(map);

    // Update inputs when marker dragged
    marker.on('dragend', function(e) {
        const pos = e.target.getLatLng();
        updateLatLng(pos.lat, pos.lng);
    });

    // Click on map to move marker
    map.on('click', function(e) {
        marker.setLatLng(e.latlng);
        circle.setLatLng(e.latlng);
        updateLatLng(e.latlng.lat, e.latlng.lng);
    });

    // Update when inputs change
    document.getElementById('location_lat').addEventListener('change', updateFromInputs);
    document.getElementById('location_lng').addEventListener('change', updateFromInputs);

    function updateLatLng(lat, lng) {
        document.getElementById('location_lat').value = lat.toFixed(7);
        document.getElementById('location_lng').value = lng.toFixed(7);
    }

    function updateFromInputs() {
        const lat = parseFloat(document.getElementById('location_lat').value);
        const lng = parseFloat(document.getElementById('location_lng').value);
        if (!isNaN(lat) && !isNaN(lng)) {
            marker.setLatLng([lat, lng]);
            circle.setLatLng([lat, lng]);
            map.setView([lat, lng]);
        }
    }

    function updateRadius(val) {
        document.getElementById('radiusInput').value = val;
        circle.setRadius(parseInt(val));
    }

    function updateCircle() {
        const val = document.getElementById('radiusInput').value;
        circle.setRadius(parseInt(val));
        document.getElementById('radiusRange').value = val;
    }

    function getMyLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(pos) {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                marker.setLatLng([lat, lng]);
                circle.setLatLng([lat, lng]);
                map.setView([lat, lng], 16);
                updateLatLng(lat, lng);
            }, function() {
                alert('Tidak dapat mengakses lokasi GPS. Pastikan izin lokasi diberikan.');
            });
        }
    }
</script>
@endpush
