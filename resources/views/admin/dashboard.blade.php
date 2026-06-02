@extends('layouts.admin')

@section('title', 'Dashboard - VegiePack Absensi')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">

    {{-- ── STAT CARDS ──────────────────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        {{-- Total Karyawan --}}
        <div class="glass-card rounded-2xl p-5 animate-slide-up">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-vegie-400 text-xs uppercase tracking-widest mb-1">Total Karyawan</p>
                    <p class="text-3xl font-bold text-white">{{ $stats['total_employees'] }}</p>
                    <p class="text-vegie-400 text-xs mt-1">Karyawan aktif</p>
                </div>
                <div class="w-10 h-10 bg-vegie-700/60 rounded-xl flex items-center justify-center">
                    <i data-lucide="users" class="w-5 h-5 text-green-300"></i>
                </div>
            </div>
        </div>

        {{-- Hadir Hari Ini --}}
        <div class="glass-card rounded-2xl p-5 animate-slide-up" style="animation-delay:0.05s">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-vegie-400 text-xs uppercase tracking-widest mb-1">Hadir Hari Ini</p>
                    <p class="text-3xl font-bold text-white">{{ $stats['checked_in_today'] }}</p>
                    <p class="text-vegie-400 text-xs mt-1">Sudah absen masuk</p>
                </div>
                <div class="w-10 h-10 bg-blue-900/60 rounded-xl flex items-center justify-center">
                    <i data-lucide="user-check" class="w-5 h-5 text-blue-300"></i>
                </div>
            </div>
        </div>

        {{-- Terlambat --}}
        <div class="glass-card rounded-2xl p-5 animate-slide-up" style="animation-delay:0.1s">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-vegie-400 text-xs uppercase tracking-widest mb-1">Terlambat</p>
                    <p class="text-3xl font-bold text-white">{{ $stats['late_today'] }}</p>
                    <p class="text-vegie-400 text-xs mt-1">Melewati toleransi</p>
                </div>
                <div class="w-10 h-10 bg-amber-900/60 rounded-xl flex items-center justify-center">
                    <i data-lucide="clock-alert" class="w-5 h-5 text-amber-300"></i>
                </div>
            </div>
        </div>

        {{-- Pulang --}}
        <div class="glass-card rounded-2xl p-5 animate-slide-up" style="animation-delay:0.15s">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-vegie-400 text-xs uppercase tracking-widest mb-1">Sudah Pulang</p>
                    <p class="text-3xl font-bold text-white">{{ $stats['checked_out_today'] }}</p>
                    <p class="text-vegie-400 text-xs mt-1">Absen pulang hari ini</p>
                </div>
                <div class="w-10 h-10 bg-purple-900/60 rounded-xl flex items-center justify-center">
                    <i data-lucide="log-out" class="w-5 h-5 text-purple-300"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- ── QR STATUS + SETTINGS ────────────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        {{-- QR Status --}}
        <div class="glass-card rounded-2xl p-6">
            <h3 class="text-white font-semibold mb-4 flex items-center gap-2">
                <i data-lucide="qr-code" class="w-4 h-4 text-green-400"></i>
                Status QR Code Hari Ini
            </h3>

            <div class="space-y-3">
                {{-- QR Check In --}}
                <div class="bg-vegie-900/50 rounded-xl p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg {{ $activeQrCheckIn ? 'bg-green-900' : 'bg-vegie-800' }} flex items-center justify-center">
                            <i data-lucide="log-in" class="w-4 h-4 {{ $activeQrCheckIn ? 'text-green-400' : 'text-vegie-500' }}"></i>
                        </div>
                        <div>
                            <p class="text-white text-sm font-medium">QR Absen Masuk</p>
                            @if($activeQrCheckIn)
                                <p class="text-green-400 text-xs">Aktif hingga {{ $activeQrCheckIn->expires_at->format('H:i') }}</p>
                            @else
                                <p class="text-vegie-500 text-xs">Belum digenerate</p>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($activeQrCheckIn)
                            <a href="{{ route('admin.qr.show', $activeQrCheckIn->id) }}"
                               class="text-xs bg-green-900/50 text-green-400 px-3 py-1.5 rounded-lg border border-green-800 hover:bg-green-900 transition-colors">
                                Lihat QR
                            </a>
                        @endif
                        <form action="{{ route('admin.qr.generate') }}" method="POST">
                            @csrf
                            <input type="hidden" name="type" value="check_in">
                            <button class="text-xs bg-vegie-700 text-vegie-200 px-3 py-1.5 rounded-lg hover:bg-vegie-600 transition-colors">
                                {{ $activeQrCheckIn ? 'Regenerate' : 'Generate' }}
                            </button>
                        </form>
                    </div>
                </div>

                {{-- QR Check Out --}}
                <div class="bg-vegie-900/50 rounded-xl p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg {{ $activeQrCheckOut ? 'bg-yellow-900' : 'bg-vegie-800' }} flex items-center justify-center">
                            <i data-lucide="log-out" class="w-4 h-4 {{ $activeQrCheckOut ? 'text-yellow-400' : 'text-vegie-500' }}"></i>
                        </div>
                        <div>
                            <p class="text-white text-sm font-medium">QR Absen Pulang</p>
                            @if($activeQrCheckOut)
                                <p class="text-yellow-400 text-xs">Aktif hingga {{ $activeQrCheckOut->expires_at->format('H:i') }}</p>
                            @else
                                <p class="text-vegie-500 text-xs">Belum digenerate</p>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($activeQrCheckOut)
                            <a href="{{ route('admin.qr.show', $activeQrCheckOut->id) }}"
                               class="text-xs bg-yellow-900/50 text-yellow-400 px-3 py-1.5 rounded-lg border border-yellow-800 hover:bg-yellow-900 transition-colors">
                                Lihat QR
                            </a>
                        @endif
                        <form action="{{ route('admin.qr.generate') }}" method="POST">
                            @csrf
                            <input type="hidden" name="type" value="check_out">
                            <button class="text-xs bg-vegie-700 text-vegie-200 px-3 py-1.5 rounded-lg hover:bg-vegie-600 transition-colors">
                                {{ $activeQrCheckOut ? 'Regenerate' : 'Generate' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Settings Summary --}}
        <div class="glass-card rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-white font-semibold flex items-center gap-2">
                    <i data-lucide="clock" class="w-4 h-4 text-green-400"></i>
                    Pengaturan Aktif
                </h3>
                <a href="{{ route('admin.settings') }}" class="text-xs text-green-400 hover:text-green-300 transition-colors">Edit →</a>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="bg-vegie-900/50 rounded-xl p-3">
                    <p class="text-vegie-500 text-xs mb-1">Absen Masuk</p>
                    <p class="text-white text-sm font-semibold font-mono">
                        {{ \Carbon\Carbon::createFromTimeString($settings->check_in_start)->format('H:i') }} -
                        {{ \Carbon\Carbon::createFromTimeString($settings->check_in_end)->format('H:i') }}
                    </p>
                </div>
                <div class="bg-vegie-900/50 rounded-xl p-3">
                    <p class="text-vegie-500 text-xs mb-1">Absen Pulang</p>
                    <p class="text-white text-sm font-semibold font-mono">
                        {{ \Carbon\Carbon::createFromTimeString($settings->check_out_start)->format('H:i') }} -
                        {{ \Carbon\Carbon::createFromTimeString($settings->check_out_end)->format('H:i') }}
                    </p>
                </div>
                <div class="bg-vegie-900/50 rounded-xl p-3">
                    <p class="text-vegie-500 text-xs mb-1">Toleransi Terlambat</p>
                    <p class="text-white text-sm font-semibold">{{ $settings->late_tolerance_minutes }} menit</p>
                </div>
                <div class="bg-vegie-900/50 rounded-xl p-3">
                    <p class="text-vegie-500 text-xs mb-1">Radius Absen</p>
                    <p class="text-white text-sm font-semibold">{{ $settings->location_radius_meters }}m</p>
                </div>
            </div>

            @if($settings->location_lat && $settings->location_lng)
            <div class="mt-3 flex items-center gap-2 bg-vegie-900/50 rounded-xl p-3">
                <i data-lucide="map-pin" class="w-4 h-4 text-green-400 flex-shrink-0"></i>
                <div>
                    <p class="text-white text-xs font-medium">{{ $settings->location_name ?? 'Lokasi Terdaftar' }}</p>
                    <p class="text-vegie-500 text-xs font-mono">{{ $settings->location_lat }}, {{ $settings->location_lng }}</p>
                </div>
                <div class="ml-auto w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
            </div>
            @else
            <div class="mt-3 flex items-center gap-2 bg-amber-900/20 border border-amber-800/30 rounded-xl p-3">
                <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-400 flex-shrink-0"></i>
                <p class="text-amber-300 text-xs">Lokasi GPS belum dikonfigurasi. Absen tanpa validasi lokasi.</p>
            </div>
            @endif
        </div>
    </div>

    {{-- ── RECENT ATTENDANCE ───────────────────────────────── --}}
    <div class="glass-card rounded-2xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-white font-semibold flex items-center gap-2">
                <i data-lucide="activity" class="w-4 h-4 text-green-400"></i>
                Absensi Terkini Hari Ini
            </h3>
            <a href="{{ route('admin.reports') }}" class="text-xs text-green-400 hover:text-green-300 transition-colors">Lihat Semua →</a>
        </div>

        @if($recentAttendances->isEmpty())
        <div class="text-center py-12">
            <i data-lucide="inbox" class="w-12 h-12 text-vegie-700 mx-auto mb-3"></i>
            <p class="text-vegie-500">Belum ada absensi hari ini</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-vegie-500 text-xs uppercase tracking-widest border-b border-vegie-800">
                        <th class="text-left pb-3 font-medium">Karyawan</th>
                        <th class="text-left pb-3 font-medium">Tipe</th>
                        <th class="text-left pb-3 font-medium">Waktu</th>
                        <th class="text-left pb-3 font-medium">Status</th>
                        <th class="text-left pb-3 font-medium">Lokasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-vegie-800/50">
                    @foreach($recentAttendances as $att)
                    <tr class="text-vegie-200 hover:bg-vegie-800/20 transition-colors">
                        <td class="py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-lg bg-vegie-700 flex items-center justify-center text-xs font-bold text-green-300">
                                    {{ strtoupper(substr($att->employee->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-white text-sm font-medium">{{ $att->employee->name }}</p>
                                    <p class="text-vegie-500 text-xs">{{ $att->employee->employee_id }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3">
                            <span class="px-2 py-1 rounded-md text-xs font-medium {{ $att->type === 'check_in' ? 'bg-blue-900/50 text-blue-300' : 'bg-purple-900/50 text-purple-300' }}">
                                {{ $att->type_label }}
                            </span>
                        </td>
                        <td class="py-3 font-mono text-vegie-200">{{ $att->time_recorded }}</td>
                        <td class="py-3">
                            @if($att->status === 'on_time')
                                <span class="flex items-center gap-1 text-green-400 text-xs">
                                    <i data-lucide="check-circle" class="w-3 h-3"></i> Tepat Waktu
                                </span>
                            @elseif($att->status === 'late')
                                <span class="flex items-center gap-1 text-amber-400 text-xs">
                                    <i data-lucide="clock" class="w-3 h-3"></i> Terlambat {{ $att->late_minutes }}m
                                </span>
                            @endif
                        </td>
                        <td class="py-3">
                            @if($att->is_within_radius)
                                <span class="text-green-400 text-xs flex items-center gap-1">
                                    <i data-lucide="map-pin" class="w-3 h-3"></i>
                                    {{ $att->distance_from_office ? $att->distance_from_office.'m' : 'Dalam area' }}
                                </span>
                            @else
                                <span class="text-red-400 text-xs flex items-center gap-1">
                                    <i data-lucide="map-pin-off" class="w-3 h-3"></i> Luar area
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

</div>
@endsection
