<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Absen VegiePack</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        vegie: {
                            50: '#e8f5e9', 200: '#a5d6a7', 300: '#81c784',
                            400: '#66bb6a', 500: '#4caf50', 600: '#2e7d52',
                            700: '#1b5e37', 800: '#0f3d25', 900: '#082318', 950: '#041209',
                        }
                    },
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'] },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-out',
                        'slide-up': 'slideUp 0.5s ease-out',
                        'ping-slow': 'ping 2s cubic-bezier(0, 0, 0.2, 1) infinite',
                        'bounce-in': 'bounceIn 0.6s ease-out',
                    },
                    keyframes: {
                        fadeIn: { '0%': { opacity: 0 }, '100%': { opacity: 1 } },
                        slideUp: { '0%': { opacity: 0, transform: 'translateY(20px)' }, '100%': { opacity: 1, transform: 'translateY(0)' } },
                        bounceIn: { '0%': { transform: 'scale(0.8)', opacity: 0 }, '60%': { transform: 'scale(1.05)' }, '100%': { transform: 'scale(1)', opacity: 1 } },
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* Animated gradient orbs */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
            opacity: 0.15;
        }

        .glass {
            background: rgba(15, 61, 37, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(46, 125, 82, 0.4);
        }

        .btn-main {
            background: linear-gradient(135deg, #7dde9a 0%, #4caf50 60%, #2e7d52 100%);
            color: #041209;
            font-weight: 700;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        .btn-main::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, transparent 100%);
            opacity: 0;
            transition: opacity 0.2s;
        }
        .btn-main:hover::after { opacity: 1; }
        .btn-main:hover { transform: translateY(-2px); box-shadow: 0 8px 32px rgba(125,222,154,0.4); }
        .btn-main:active { transform: translateY(0); }
        .btn-main:disabled { opacity: 0.5; cursor: not-allowed; transform: none; box-shadow: none; }

        .input-field {
            background: rgba(8, 35, 24, 0.6);
            border: 1px solid rgba(46, 125, 82, 0.4);
            color: white;
            transition: all 0.2s;
        }
        .input-field:focus {
            border-color: #7dde9a;
            outline: none;
            box-shadow: 0 0 0 3px rgba(125, 222, 154, 0.1);
        }
        .input-field::placeholder { color: rgba(102, 187, 106, 0.4); }

        /* GPS indicator */
        .gps-ring {
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            border: 2px solid #7dde9a;
            animation: ping 2s ease-out infinite;
        }
    </style>
</head>
<body class="min-h-screen bg-vegie-900 flex items-center justify-center p-4 relative overflow-hidden">

    {{-- Background orbs --}}
    <div class="orb w-96 h-96 bg-green-600" style="top:-10%;right:-10%"></div>
    <div class="orb w-64 h-64 bg-emerald-700" style="bottom:10%;left:-5%"></div>

    {{-- Dot grid --}}
    <div class="fixed inset-0 pointer-events-none"
         style="background-image:radial-gradient(rgba(125,222,154,0.06) 1px,transparent 1px);background-size:24px 24px;"></div>

    {{-- ── CARD ──────────────────────────────────────────────── --}}
    <div class="w-full max-w-sm relative z-10">

        {{-- Logo --}}
        <div class="text-center mb-6 animate-fade-in">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-vegie-800 border border-vegie-600 flex items-center justify-center mb-3 shadow-lg">
                <i data-lucide="leaf" class="w-7 h-7 text-green-400"></i>
            </div>
            <h1 class="text-white font-bold text-lg">VegiePack</h1>
            <p class="text-vegie-400 text-xs uppercase tracking-widest">Fresh Efficiency</p>
        </div>

        <div class="glass rounded-3xl p-6 shadow-2xl animate-slide-up">

            {{-- Type badge --}}
            <div class="flex items-center justify-between mb-5">
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full {{ $qrCode->type === 'check_in' ? 'bg-blue-400' : 'bg-purple-400' }} animate-pulse"></div>
                    <span class="text-xs uppercase tracking-widest font-semibold {{ $qrCode->type === 'check_in' ? 'text-blue-300' : 'text-purple-300' }}">
                        {{ $typeLabel }}
                    </span>
                </div>
                <div class="flex items-center gap-1.5 bg-vegie-900/60 px-3 py-1.5 rounded-full">
                    <i data-lucide="clock" class="w-3 h-3 text-vegie-400"></i>
                    <span class="text-vegie-300 text-xs font-mono" id="liveTime">--:--:--</span>
                </div>
            </div>

            <h2 class="text-white font-bold text-2xl mb-1">Absen Sekarang</h2>
            <p class="text-vegie-400 text-sm mb-5">
                {{ now()->isoFormat('dddd, D MMMM Y') }}
            </p>

            {{-- ID Input --}}
            <div class="mb-4">
                <label class="block text-vegie-300 text-xs mb-2 uppercase tracking-wide font-medium">ID Karyawan</label>
                <input type="text" id="employeeId"
                       placeholder="Contoh: VP-001"
                       autocomplete="off"
                       class="input-field w-full rounded-xl px-4 py-3 text-sm font-mono uppercase tracking-wide">
            </div>

            {{-- GPS Status --}}
            <div id="gpsStatus" class="mb-4 p-3 rounded-xl border border-vegie-700/50 bg-vegie-900/40">
                <div class="flex items-center gap-2">
                    <div class="relative flex-shrink-0">
                        <div class="w-7 h-7 rounded-full bg-vegie-800 flex items-center justify-center" id="gpsIconWrap">
                            <i data-lucide="map-pin" class="w-4 h-4 text-vegie-500" id="gpsIcon"></i>
                        </div>
                    </div>
                    <div class="flex-1">
                        <p class="text-vegie-300 text-xs font-medium" id="gpsText">Mendeteksi lokasi GPS...</p>
                        <p class="text-vegie-600 text-xs" id="gpsCoords"></p>
                    </div>
                    <button onclick="retryGps()" id="retryBtn" class="hidden text-xs text-green-400 hover:text-green-300 transition-colors">
                        Coba Lagi
                    </button>
                </div>
            </div>

            {{-- Submit Button --}}
            <button id="submitBtn" onclick="submitAttendance()"
                    disabled
                    class="btn-main w-full py-3.5 rounded-xl text-sm flex items-center justify-center gap-2">
                <i data-lucide="loader" class="w-4 h-4 animate-spin" id="btnIcon"></i>
                <span id="btnText">Mendeteksi Lokasi...</span>
            </button>

            {{-- Result --}}
            <div id="resultBox" class="hidden mt-4"></div>

            {{-- Info --}}
            <div class="mt-5 pt-4 border-t border-vegie-800/60 flex items-center gap-2">
                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-vegie-600 flex-shrink-0"></i>
                <p class="text-vegie-600 text-xs">Lokasi Anda akan diverifikasi untuk keamanan absensi.</p>
            </div>

        </div>

        {{-- QR expiry note --}}
        <p class="text-center text-vegie-600 text-xs mt-4">
            QR berlaku hingga {{ $qrCode->expires_at->format('H:i') }} ·
            {{ $qrCode->valid_date->format('d/m/Y') }}
        </p>
    </div>

    <script>
        const TOKEN = '{{ $token }}';
        const PROCESS_URL = '{{ route("user.process") }}';
        const CSRF = document.querySelector('meta[name="csrf-token"]').content;

        let userLat = null, userLng = null;
        let gpsReady = false;

        // ── LIVE CLOCK ──────────────────────────────────────────
        function updateClock() {
            const now = new Date();
            document.getElementById('liveTime').textContent =
                now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        }
        updateClock();
        setInterval(updateClock, 1000);

        // ── GPS DETECTION ────────────────────────────────────────
        function initGps() {
            if (!navigator.geolocation) {
                setGpsStatus('error', 'GPS tidak didukung di browser ini.', true);
                enableSubmit();
                return;
            }

            navigator.geolocation.getCurrentPosition(
                function(pos) {
                    userLat = pos.coords.latitude;
                    userLng = pos.coords.longitude;
                    gpsReady = true;

                    const acc = Math.round(pos.coords.accuracy);
                    setGpsStatus('success', `Lokasi terdeteksi (±${acc}m)`, false);
                    document.getElementById('gpsCoords').textContent =
                        `${userLat.toFixed(5)}, ${userLng.toFixed(5)}`;
                    enableSubmit();
                },
                function(err) {
                    const msgs = {
                        1: 'Izin lokasi ditolak.',
                        2: 'Lokasi tidak tersedia.',
                        3: 'Timeout mendeteksi lokasi.',
                    };
                    setGpsStatus('error', msgs[err.code] || 'Gagal mendapatkan lokasi.', true);
                    // Still allow submit without GPS (server will decide)
                    enableSubmit();
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
            );
        }

        function retryGps() {
            document.getElementById('retryBtn').classList.add('hidden');
            setGpsStatus('loading', 'Mendeteksi ulang lokasi...', false);
            initGps();
        }

        function setGpsStatus(state, text, showRetry) {
            const wrap = document.getElementById('gpsIconWrap');
            const icon = document.getElementById('gpsIcon');
            const textEl = document.getElementById('gpsText');
            const retry = document.getElementById('retryBtn');
            const box = document.getElementById('gpsStatus');

            textEl.textContent = text;
            showRetry ? retry.classList.remove('hidden') : retry.classList.add('hidden');

            wrap.className = 'w-7 h-7 rounded-full flex items-center justify-center ' + {
                loading: 'bg-vegie-800',
                success: 'bg-green-900',
                error: 'bg-amber-900',
                warning: 'bg-yellow-900',
            }[state];

            const iconNames = { loading: 'loader', success: 'map-pin', error: 'map-pin-off', warning: 'alert-triangle' };
            const iconColors = { loading: 'text-vegie-400 animate-spin', success: 'text-green-400', error: 'text-amber-400', warning: 'text-yellow-400' };

            icon.setAttribute('data-lucide', iconNames[state]);
            icon.className = `w-4 h-4 ${iconColors[state]}`;
            lucide.createIcons();

            box.className = 'mb-4 p-3 rounded-xl border ' + {
                loading: 'border-vegie-700/50 bg-vegie-900/40',
                success: 'border-green-800/50 bg-green-900/20',
                error: 'border-amber-800/50 bg-amber-900/20',
                warning: 'border-yellow-800/50 bg-yellow-900/20',
            }[state];

            textEl.className = 'text-xs font-medium ' + {
                loading: 'text-vegie-300',
                success: 'text-green-300',
                error: 'text-amber-300',
                warning: 'text-yellow-300',
            }[state];
        }

        function enableSubmit() {
            const btn = document.getElementById('submitBtn');
            btn.disabled = false;
            document.getElementById('btnIcon').setAttribute('data-lucide', 'fingerprint');
            document.getElementById('btnText').textContent = 'Konfirmasi Absen';
            lucide.createIcons();
        }

        // ── SUBMIT ATTENDANCE ────────────────────────────────────
       async function submitAttendance() {
    const empId = document.getElementById('employeeId').value.trim();

    if (!empId) {
        showResult('error', 'Masukkan ID Karyawan Anda terlebih dahulu.');
        document.getElementById('employeeId').focus();
        return;
    }

    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    document.getElementById('btnIcon').setAttribute('data-lucide', 'loader');
    document.getElementById('btnIcon').className = 'w-4 h-4 animate-spin';
    document.getElementById('btnText').textContent = 'Memproses...';
    lucide.createIcons();

    try {
        const res = await fetch(PROCESS_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                token: TOKEN,
                employee_id_input: empId,
                latitude: userLat,
                longitude: userLng,
            })
        });

        // 1. Cek apakah responnya tidak OK (Status 400, 422, 500, dll)
        if (!res.ok) {
            let errorMessage = `Server Error (${res.status})`;
            try {
                // Coba ambil pesan error JSON dari Laravel jika ada
                const errorData = await res.json();
                errorMessage = errorData.message || errorMessage;
            } catch (e) {
                // Jika server mengirim error HTML (seperti view not found / query exception)
                errorMessage = `Terjadi kesalahan sistem (${res.status}): Silakan hubungi admin atau cek log Laravel.`;
            }
            throw new Error(errorMessage);
        }

        const data = await res.json();

        if (data.success) {
            showResult('success', data.message, data.data);
            document.getElementById('employeeId').disabled = true;
            btn.style.display = 'none';
        } else {
            showResult('error', data.message, null, data.distance, data.max_radius);
            resetButton(btn, 'fingerprint', 'Konfirmasi Absen');
        }
    } catch (err) {
        // JIKA TERJADI ERROR JARINGAN ATAU EROR YANG DI-THROW DI ATAS
        console.error("Debug Absen Error:", err);

        // Menyusun pesan error super lengkap
        let pesanLengkap = `[CATCH ERROR]\n`;
        pesanLengkap += `Nama Error: ${err.name}\n`;
        pesanLengkap += `Pesan/Sistem info:\n${err.message}\n`;
        
        if (err.stack) {
            // Mengambil 2 baris pertama dari stack trace untuk mengetahui file javascript yang error
            const stackLines = err.stack.split('\n').slice(0, 3).join('\n');
            pesanLengkap += `\n[Stack Trace Javasript]:\n${stackLines}`;
        }

        // Tampilkan semua string informasi ini ke fungsi showResult Anda
        showResult('error', pesanLengkap);
        
        resetButton(btn, 'fingerprint', 'Coba Lagi');
    }
}

// Fungsi pembantu untuk mereset tombol agar kode di atas tidak terlalu panjang
function resetButton(btn, icon, text) {
    btn.disabled = false;
    document.getElementById('btnIcon').setAttribute('data-lucide', icon);
    document.getElementById('btnIcon').className = 'w-4 h-4';
    document.getElementById('btnText').textContent = text;
    lucide.createIcons();
}

        function showResult(type, message, data, distance, maxRadius) {
            const box = document.getElementById('resultBox');
            box.classList.remove('hidden');

            if (type === 'success') {
                box.innerHTML = `
                    <div class="bg-green-900/40 border border-green-700/50 rounded-2xl p-4 text-center animate-bounce-in">
                        <div class="w-14 h-14 bg-green-900 rounded-full flex items-center justify-center mx-auto mb-3 border-2 border-green-500">
                            <i data-lucide="check" class="w-7 h-7 text-green-400"></i>
                        </div>
                        <p class="text-green-300 font-bold text-base mb-1">Absen Berhasil!</p>
                        <p class="text-green-400 text-sm">${data?.employee_name ?? ''}</p>
                        <div class="mt-3 grid grid-cols-2 gap-2">
                            <div class="bg-green-950/50 rounded-lg p-2">
                                <p class="text-green-600 text-xs">Waktu</p>
                                <p class="text-green-300 font-mono font-bold">${data?.time ?? ''}</p>
                            </div>
                            <div class="bg-green-950/50 rounded-lg p-2">
                                <p class="text-green-600 text-xs">Status</p>
                                <p class="text-green-300 font-bold text-sm">${data?.status ?? ''}</p>
                            </div>
                        </div>
                    </div>
                `;
            } else if (distance !== undefined) {
                box.innerHTML = `
                    <div class="bg-red-900/30 border border-red-700/50 rounded-2xl p-4">
                        <div class="flex items-start gap-3">
                            <i data-lucide="map-pin-off" class="w-5 h-5 text-red-400 mt-0.5 flex-shrink-0"></i>
                            <div>
                                <p class="text-red-300 font-semibold text-sm mb-1">Di Luar Radius Absen</p>
                                <p class="text-red-400 text-xs">${message}</p>
                                <div class="mt-2 flex gap-3">
                                    <div class="text-center">
                                        <p class="text-red-300 font-mono font-bold">${distance}m</p>
                                        <p class="text-red-600 text-xs">Jarak Anda</p>
                                    </div>
                                    <div class="text-vegie-600">vs</div>
                                    <div class="text-center">
                                        <p class="text-green-400 font-mono font-bold">${maxRadius}m</p>
                                        <p class="text-vegie-600 text-xs">Maks. Radius</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            } else {
                box.innerHTML = `
                    <div class="bg-red-900/30 border border-red-700/50 rounded-2xl p-3 flex items-start gap-2">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-red-400 mt-0.5 flex-shrink-0"></i>
                        <p class="text-red-300 text-sm">${message}</p>
                    </div>
                `;
            }
            lucide.createIcons();
            box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        // ── Enter key submit ─────────────────────────────────────
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
            initGps();

            document.getElementById('employeeId').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') submitAttendance();
                this.value = this.value.toUpperCase();
            });
        });
    </script>
</body>
</html>
