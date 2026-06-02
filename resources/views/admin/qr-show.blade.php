@extends('layouts.admin')

@section('title', 'QR Code - VegiePack Absensi')
@section('page-title', 'QR Code ' . ($qrCode->type === 'check_in' ? 'Absen Masuk' : 'Absen Pulang'))

@section('content')
<div class="max-w-2xl">

    @if(session('success'))
    <div class="mb-6 p-3 bg-green-900/50 border border-green-700/50 rounded-xl flex items-center gap-2 text-green-300 text-sm animate-slide-up">
        <i data-lucide="check-circle" class="w-4 h-4"></i>
        {{ session('success') }}
    </div>
    @endif

    <div class="glass-card rounded-2xl p-8 text-center">

        {{-- Header --}}
        <div class="flex items-center justify-center gap-3 mb-6">
            <div class="w-12 h-12 rounded-xl {{ $qrCode->type === 'check_in' ? 'bg-blue-900' : 'bg-purple-900' }} flex items-center justify-center">
                <i data-lucide="{{ $qrCode->type === 'check_in' ? 'log-in' : 'log-out' }}"
                   class="w-6 h-6 {{ $qrCode->type === 'check_in' ? 'text-blue-300' : 'text-purple-300' }}"></i>
            </div>
            <div class="text-left">
                <h2 class="text-white font-bold text-xl">
                    {{ $qrCode->type === 'check_in' ? 'Absen Masuk' : 'Absen Pulang' }}
                </h2>
                <p class="text-vegie-400 text-sm">{{ $qrCode->valid_date->format('d MMMM Y') }}</p>
            </div>
        </div>

        {{-- QR Code Image --}}
        <div class="relative inline-block mb-6">
            {{-- Glow ring --}}
            <div class="absolute inset-0 rounded-2xl {{ $qrCode->type === 'check_in' ? 'bg-blue-500' : 'bg-purple-500' }} opacity-10 blur-xl scale-110"></div>

            <div class="relative bg-white p-4 rounded-2xl shadow-vegie-lg inline-block">
                <img src="{{ $qrImageUrl }}"
                     alt="QR Code Absensi"
                     class="w-60 h-60"
                     id="qrImage">
            </div>

            {{-- Status badge --}}
            @if($qrCode->isValid())
            <div class="absolute -top-2 -right-2 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded-full flex items-center gap-1 shadow">
                <div class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></div>
                AKTIF
            </div>
            @else
            <div class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                EXPIRED
            </div>
            @endif
        </div>

        {{-- Info --}}
        <div class="grid grid-cols-2 gap-3 mb-6 text-left">
            <div class="bg-vegie-900/60 rounded-xl p-3">
                <p class="text-vegie-500 text-xs mb-1">Berlaku Sampai</p>
                <p class="text-white text-sm font-mono font-bold">{{ $qrCode->expires_at->format('H:i') }}</p>
                <p class="text-vegie-400 text-xs">{{ $qrCode->expires_at->format('d/m/Y') }}</p>
            </div>
            <div class="bg-vegie-900/60 rounded-xl p-3">
                <p class="text-vegie-500 text-xs mb-1">Waktu Tersisa</p>
                <p class="text-white text-sm font-mono font-bold" id="countdown">
                    @if($qrCode->expires_at->isFuture())
                        Menghitung...
                    @else
                        Kadaluarsa
                    @endif
                </p>
            </div>
        </div>

        {{-- Token info --}}
        <div class="bg-vegie-900/60 rounded-xl p-3 mb-6 flex items-center gap-2">
            <i data-lucide="link" class="w-4 h-4 text-vegie-500 flex-shrink-0"></i>
            <p class="text-vegie-400 text-xs font-mono truncate flex-1">{{ $scanUrl }}</p>
            <button onclick="copyLink()" class="text-green-400 hover:text-green-300 transition-colors flex-shrink-0">
                <i data-lucide="copy" class="w-4 h-4" id="copyIcon"></i>
            </button>
        </div>

        {{-- Actions --}}
        <div class="flex gap-3">
            <form action="{{ route('admin.qr.generate') }}" method="POST" class="flex-1">
                @csrf
                <input type="hidden" name="type" value="{{ $qrCode->type }}">
                <button type="submit"
                        class="w-full btn-primary text-white text-sm font-medium py-3 px-4 rounded-xl flex items-center justify-center gap-2">
                    <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    Regenerate QR
                </button>
            </form>
            <button onclick="printQr()"
                    class="flex-1 border border-vegie-700 text-vegie-300 hover:text-white hover:border-vegie-500 text-sm font-medium py-3 px-4 rounded-xl transition-colors flex items-center justify-center gap-2">
                <i data-lucide="printer" class="w-4 h-4"></i>
                Print QR
            </button>
            <a href="{{ route('admin.dashboard') }}"
               class="px-4 py-3 border border-vegie-700 text-vegie-300 hover:text-white rounded-xl transition-colors flex items-center">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    // ── COUNTDOWN TIMER ─────────────────────────────────────
    const expiresAt = new Date('{{ $qrCode->expires_at->toIso8601String() }}');

    function updateCountdown() {
        const now = new Date();
        const diff = expiresAt - now;

        if (diff <= 0) {
            document.getElementById('countdown').textContent = 'Kadaluarsa';
            document.getElementById('countdown').className = 'text-red-400 text-sm font-mono font-bold';
            return;
        }

        const h = Math.floor(diff / 3600000);
        const m = Math.floor((diff % 3600000) / 60000);
        const s = Math.floor((diff % 60000) / 1000);

        document.getElementById('countdown').textContent =
            `${h.toString().padStart(2,'0')}:${m.toString().padStart(2,'0')}:${s.toString().padStart(2,'0')}`;
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);

    // ── COPY LINK ───────────────────────────────────────────
    function copyLink() {
        navigator.clipboard.writeText('{{ $scanUrl }}').then(() => {
            const icon = document.getElementById('copyIcon');
            icon.setAttribute('data-lucide', 'check');
            lucide.createIcons();
            setTimeout(() => {
                icon.setAttribute('data-lucide', 'copy');
                lucide.createIcons();
            }, 2000);
        });
    }

    // ── PRINT ───────────────────────────────────────────────
    function printQr() {
        const win = window.open('', '_blank');
        const typeLabel = '{{ $qrCode->type === "check_in" ? "Absen Masuk" : "Absen Pulang" }}';
        const date = '{{ $qrCode->valid_date->format("d/m/Y") }}';
        const expire = '{{ $qrCode->expires_at->format("H:i") }}';

        win.document.write(`
            <html><head><title>QR Absensi VegiePack</title>
            <style>
                body { font-family: sans-serif; text-align: center; padding: 40px; background: #fff; }
                .logo { font-size: 22px; font-weight: 800; color: #1b5e37; margin-bottom: 4px; }
                .sub { font-size: 12px; color: #2e7d52; letter-spacing: 0.2em; margin-bottom: 24px; text-transform: uppercase; }
                img { width: 280px; height: 280px; border: 3px solid #1b5e37; border-radius: 16px; padding: 12px; }
                .type { font-size: 18px; font-weight: 700; color: #1b5e37; margin-top: 16px; }
                .info { font-size: 13px; color: #666; margin-top: 4px; }
            </style></head>
            <body>
                <div class="logo">🥬 VegiePack</div>
                <div class="sub">Fresh Efficiency</div>
                <img src="${document.getElementById('qrImage').src}" alt="QR Code">
                <div class="type">${typeLabel}</div>
                <div class="info">Berlaku: ${date} s/d jam ${expire}</div>
                <script>window.onload = () => window.print();<\/script>
            </body></html>
        `);
        win.document.close();
    }
</script>
@endpush
