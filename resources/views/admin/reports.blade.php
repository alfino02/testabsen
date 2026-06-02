@extends('layouts.admin')

@section('title', 'Laporan Absensi - VegiePack')
@section('page-title', 'Laporan Absensi')

@section('content')
<div class="space-y-6">

    {{-- Filter --}}
    <div class="glass-card rounded-2xl p-5">
        <form method="GET" action="{{ route('admin.reports') }}" class="flex flex-wrap gap-3 items-end">
            <div>
                <label class="block text-vegie-400 text-xs mb-1 uppercase tracking-wide">Tanggal</label>
                <input type="date" name="date" value="{{ $date }}"
                       class="bg-vegie-900/60 border border-vegie-700 text-white rounded-xl px-4 py-2.5 text-sm focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500/30 transition-colors">
            </div>
            <div>
                <label class="block text-vegie-400 text-xs mb-1 uppercase tracking-wide">Karyawan</label>
                <select name="employee_id"
                        class="bg-vegie-900/60 border border-vegie-700 text-white rounded-xl px-4 py-2.5 text-sm focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500/30 transition-colors min-w-[180px]">
                    <option value="">Semua Karyawan</option>
                    @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" {{ $employeeId == $emp->id ? 'selected' : '' }}>
                        {{ $emp->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-primary text-white text-sm font-medium px-5 py-2.5 rounded-xl flex items-center gap-2">
                <i data-lucide="search" class="w-4 h-4"></i>
                Filter
            </button>
            @if($date !== today()->toDateString() || $employeeId)
            <a href="{{ route('admin.reports') }}" class="text-vegie-400 hover:text-white text-sm py-2.5 transition-colors flex items-center gap-1">
                <i data-lucide="x" class="w-3 h-3"></i> Reset
            </a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="glass-card rounded-2xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-white font-semibold flex items-center gap-2">
                <i data-lucide="calendar" class="w-4 h-4 text-green-400"></i>
                Data Absensi
                <span class="text-vegie-500 font-normal text-sm">
                    {{ \Carbon\Carbon::parse($date)->isoFormat('D MMMM Y') }}
                </span>
            </h3>
            <span class="text-vegie-400 text-sm">{{ $attendances->total() }} data</span>
        </div>

        @if($attendances->isEmpty())
        <div class="text-center py-16">
            <i data-lucide="calendar-x" class="w-12 h-12 text-vegie-700 mx-auto mb-3"></i>
            <p class="text-vegie-500">Tidak ada data absensi untuk filter ini</p>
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
                        <th class="text-left pb-3 font-medium">Terlambat</th>
                        <th class="text-left pb-3 font-medium">Jarak</th>
                        <th class="text-left pb-3 font-medium">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-vegie-800/50">
                    @foreach($attendances as $att)
                    <tr class="text-vegie-200 hover:bg-vegie-800/20 transition-colors">
                        <td class="py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-md bg-vegie-700 flex items-center justify-center text-xs font-bold text-green-300">
                                    {{ strtoupper(substr($att->employee->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-white text-sm font-medium">{{ $att->employee->name }}</p>
                                    <p class="text-vegie-500 text-xs font-mono">{{ $att->employee->employee_id }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3">
                            <span class="px-2 py-1 rounded-md text-xs font-medium {{ $att->type === 'check_in' ? 'bg-blue-900/50 text-blue-300' : 'bg-purple-900/50 text-purple-300' }}">
                                {{ $att->type_label }}
                            </span>
                        </td>
                        <td class="py-3 font-mono text-vegie-200 text-sm">{{ $att->time_recorded }}</td>
                        <td class="py-3">
                            @if($att->status === 'on_time')
                                <span class="text-green-400 text-xs flex items-center gap-1">
                                    <i data-lucide="check-circle" class="w-3 h-3"></i> Tepat Waktu
                                </span>
                            @elseif($att->status === 'late')
                                <span class="text-amber-400 text-xs flex items-center gap-1">
                                    <i data-lucide="clock" class="w-3 h-3"></i> Terlambat
                                </span>
                            @else
                                <span class="text-vegie-400 text-xs">-</span>
                            @endif
                        </td>
                        <td class="py-3">
                            @if($att->late_minutes > 0)
                                <span class="text-amber-400 text-xs font-mono">{{ $att->late_minutes }} mnt</span>
                            @else
                                <span class="text-vegie-600 text-xs">-</span>
                            @endif
                        </td>
                        <td class="py-3">
                            @if($att->distance_from_office !== null)
                                <span class="text-xs {{ $att->is_within_radius ? 'text-green-400' : 'text-red-400' }} flex items-center gap-1">
                                    <i data-lucide="{{ $att->is_within_radius ? 'map-pin' : 'map-pin-off' }}" class="w-3 h-3"></i>
                                    {{ $att->distance_from_office }}m
                                </span>
                            @else
                                <span class="text-vegie-600 text-xs">N/A</span>
                            @endif
                        </td>
                        <td class="py-3 font-mono text-vegie-500 text-xs">{{ $att->ip_address ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($attendances->hasPages())
        <div class="mt-4 pt-4 border-t border-vegie-800">
            {{ $attendances->appends(request()->query())->links('pagination::tailwind') }}
        </div>
        @endif
        @endif
    </div>

</div>
@endsection
