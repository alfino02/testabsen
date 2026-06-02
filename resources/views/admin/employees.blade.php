@extends('layouts.admin')

@section('title', 'Data Karyawan - VegiePack Absensi')
@section('page-title', 'Data Karyawan')

@section('content')
<div class="space-y-6">

    {{-- ── ADD EMPLOYEE FORM ──────────────────────────────── --}}
    <div class="glass-card rounded-2xl p-6">
        <h3 class="text-white font-semibold mb-4 flex items-center gap-2">
            <i data-lucide="user-plus" class="w-4 h-4 text-green-400"></i>
            Tambah Karyawan Baru
        </h3>

        <form action="{{ route('admin.employees.store') }}" method="POST">
            @csrf
            @if($errors->any())
            <div class="mb-4 p-3 bg-red-900/30 border border-red-700/50 rounded-xl text-red-300 text-sm">
                @foreach($errors->all() as $err)
                <p>• {{ $err }}</p>
                @endforeach
            </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <div>
                    <label class="block text-vegie-400 text-xs mb-1 uppercase tracking-wide">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           placeholder="Budi Santoso"
                           class="w-full bg-vegie-900/60 border border-vegie-700 text-white rounded-xl px-4 py-2.5 text-sm placeholder-vegie-600 focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500/30 transition-colors">
                </div>
                <div>
                    <label class="block text-vegie-400 text-xs mb-1 uppercase tracking-wide">ID Karyawan *</label>
                    <input type="text" name="employee_id" value="{{ old('employee_id') }}" required
                           placeholder="VP-001"
                           class="w-full bg-vegie-900/60 border border-vegie-700 text-white rounded-xl px-4 py-2.5 text-sm font-mono placeholder-vegie-600 focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500/30 transition-colors">
                </div>
                <div>
                    <label class="block text-vegie-400 text-xs mb-1 uppercase tracking-wide">Departemen</label>
                    <input type="text" name="department" value="{{ old('department') }}"
                           placeholder="Operasional"
                           class="w-full bg-vegie-900/60 border border-vegie-700 text-white rounded-xl px-4 py-2.5 text-sm placeholder-vegie-600 focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500/30 transition-colors">
                </div>
                <div>
                    <label class="block text-vegie-400 text-xs mb-1 uppercase tracking-wide">Jabatan</label>
                    <input type="text" name="position" value="{{ old('position') }}"
                           placeholder="Staff Gudang"
                           class="w-full bg-vegie-900/60 border border-vegie-700 text-white rounded-xl px-4 py-2.5 text-sm placeholder-vegie-600 focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500/30 transition-colors">
                </div>
                <div>
                    <label class="block text-vegie-400 text-xs mb-1 uppercase tracking-wide">&nbsp;</label>
                    <button type="submit"
                            class="w-full btn-accent text-sm font-semibold py-2.5 px-4 rounded-xl flex items-center justify-center gap-2">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        Tambah
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- ── EMPLOYEE TABLE ──────────────────────────────────── --}}
    <div class="glass-card rounded-2xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-white font-semibold flex items-center gap-2">
                <i data-lucide="users" class="w-4 h-4 text-green-400"></i>
                Daftar Karyawan
            </h3>
            <span class="text-vegie-400 text-sm">{{ $employees->total() }} karyawan</span>
        </div>

        @if($employees->isEmpty())
        <div class="text-center py-16">
            <i data-lucide="users" class="w-12 h-12 text-vegie-700 mx-auto mb-3"></i>
            <p class="text-vegie-500">Belum ada karyawan terdaftar</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-vegie-500 text-xs uppercase tracking-widest border-b border-vegie-800">
                        <th class="text-left pb-3 font-medium">Karyawan</th>
                        <th class="text-left pb-3 font-medium">ID</th>
                        <th class="text-left pb-3 font-medium">Departemen</th>
                        <th class="text-left pb-3 font-medium">Jabatan</th>
                        <th class="text-left pb-3 font-medium">Status Hari Ini</th>
                        <th class="text-right pb-3 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-vegie-800/50">
                    @foreach($employees as $emp)
                    <tr class="text-vegie-200 hover:bg-vegie-800/20 transition-colors">
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-vegie-700 flex items-center justify-center text-sm font-bold text-green-300">
                                    {{ strtoupper(substr($emp->name, 0, 1)) }}
                                </div>
                                <span class="text-white font-medium">{{ $emp->name }}</span>
                            </div>
                        </td>
                        <td class="py-3 font-mono text-vegie-300">{{ $emp->employee_id }}</td>
                        <td class="py-3 text-vegie-300">{{ $emp->department ?? '-' }}</td>
                        <td class="py-3 text-vegie-300">{{ $emp->position ?? '-' }}</td>
                        <td class="py-3">
                            @if($emp->today_checkin > 0)
                                <span class="flex items-center gap-1 text-green-400 text-xs">
                                    <i data-lucide="check-circle" class="w-3 h-3"></i> Hadir
                                </span>
                            @else
                                <span class="flex items-center gap-1 text-vegie-600 text-xs">
                                    <i data-lucide="minus-circle" class="w-3 h-3"></i> Belum Absen
                                </span>
                            @endif
                        </td>
                        <td class="py-3 text-right">
                            <form action="{{ route('admin.employees.destroy', $emp) }}" method="POST"
                                  onsubmit="return confirm('Hapus karyawan {{ $emp->name }}? Semua data absensi akan ikut terhapus.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-400 transition-colors p-1 rounded">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($employees->hasPages())
        <div class="mt-4 pt-4 border-t border-vegie-800 flex justify-center">
            {{ $employees->links('pagination::tailwind') }}
        </div>
        @endif
        @endif
    </div>

</div>
@endsection
