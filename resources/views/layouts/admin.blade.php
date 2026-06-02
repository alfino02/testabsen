@extends('layouts.app')

@section('layout')
<div class="flex h-screen overflow-hidden dot-bg">

    {{-- ── SIDEBAR ────────────────────────────────────── --}}
    <aside class="w-64 flex-shrink-0 bg-vegie-950 border-r border-vegie-800 flex flex-col">

        {{-- Logo --}}
        <div class="p-6 border-b border-vegie-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-vegie-700 flex items-center justify-center">
                    <i data-lucide="leaf" class="w-5 h-5 text-green-300"></i>
                </div>
                <div>
                    <p class="font-bold text-white text-sm">VegiePack</p>
                    <p class="text-vegie-400 text-xs uppercase tracking-widest">Absensi</p>
                </div>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
            <p class="text-vegie-500 text-xs uppercase tracking-widest px-3 mb-3 mt-1">Menu Admin</p>

            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-vegie-200 text-sm {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                Dashboard
            </a>

            <a href="{{ route('admin.settings') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-vegie-200 text-sm {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
                <i data-lucide="settings" class="w-4 h-4"></i>
                Pengaturan Absensi
            </a>

            <a href="{{ route('admin.employees') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-vegie-200 text-sm {{ request()->routeIs('admin.employees*') ? 'active' : '' }}">
                <i data-lucide="users" class="w-4 h-4"></i>
                Data Karyawan
            </a>

            <a href="{{ route('admin.reports') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-vegie-200 text-sm {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                <i data-lucide="bar-chart-2" class="w-4 h-4"></i>
                Laporan Absensi
            </a>

            <div class="pt-4 border-t border-vegie-800 mt-4">
                <p class="text-vegie-500 text-xs uppercase tracking-widest px-3 mb-3">QR Code</p>

                <form action="{{ route('admin.qr.generate') }}" method="POST" class="px-1">
                    @csrf
                    <input type="hidden" name="type" value="check_in">
                    <button type="submit"
                        class="w-full btn-primary flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm font-medium text-white mb-2">
                        <i data-lucide="qr-code" class="w-4 h-4 text-green-300"></i>
                        Generate QR Masuk
                    </button>
                </form>

                <form action="{{ route('admin.qr.generate') }}" method="POST" class="px-1">
                    @csrf
                    <input type="hidden" name="type" value="check_out">
                    <button type="submit"
                        class="w-full btn-primary flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm font-medium text-white">
                        <i data-lucide="qr-code" class="w-4 h-4 text-yellow-300"></i>
                        Generate QR Pulang
                    </button>
                </form>
            </div>
        </nav>

        {{-- Footer --}}
        <div class="p-4 border-t border-vegie-800">
            <p class="text-vegie-600 text-xs text-center">Fresh Efficiency © {{ date('Y') }}</p>
        </div>
    </aside>

    {{-- ── MAIN CONTENT ──────────────────────────────── --}}
    <main class="flex-1 flex flex-col overflow-hidden">

        {{-- Topbar --}}
        <header class="h-16 border-b border-vegie-800 bg-vegie-950/80 backdrop-blur flex items-center px-6 justify-between flex-shrink-0">
            <div>
                <h1 class="text-white font-semibold text-lg">@yield('page-title', 'Dashboard')</h1>
                <p class="text-vegie-400 text-xs">{{ now()->isoFormat('dddd, D MMMM Y') }}</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-2 bg-vegie-800/50 px-3 py-1.5 rounded-lg">
                    <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
                    <span class="text-vegie-300 text-xs font-mono">{{ now()->format('H:i') }}</span>
                </div>
                <div class="w-8 h-8 rounded-lg bg-vegie-700 flex items-center justify-center">
                    <i data-lucide="shield-check" class="w-4 h-4 text-green-300"></i>
                </div>
            </div>
        </header>

        {{-- Flash messages --}}
        @if (session('success'))
        <div class="mx-6 mt-4 p-3 bg-green-900/50 border border-green-700/50 rounded-xl flex items-center gap-2 text-green-300 text-sm animate-slide-up">
            <i data-lucide="check-circle" class="w-4 h-4 flex-shrink-0"></i>
            {{ session('success') }}
        </div>
        @endif

        @if (session('error'))
        <div class="mx-6 mt-4 p-3 bg-red-900/50 border border-red-700/50 rounded-xl flex items-center gap-2 text-red-300 text-sm animate-slide-up">
            <i data-lucide="alert-circle" class="w-4 h-4 flex-shrink-0"></i>
            {{ session('error') }}
        </div>
        @endif

        {{-- Page content --}}
        <div class="flex-1 overflow-y-auto p-6 animate-fade-in">
            @yield('content')
        </div>
    </main>
</div>
@endsection
