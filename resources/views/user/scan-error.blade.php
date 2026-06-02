<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Tidak Valid - VegiePack</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        vegie: { 400: '#66bb6a', 500: '#4caf50', 600: '#2e7d52', 700: '#1b5e37', 800: '#0f3d25', 900: '#082318', 950: '#041209' }
                    },
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui'] }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
</head>
<body class="min-h-screen bg-vegie-900 flex items-center justify-center p-4"
      style="background-image:radial-gradient(rgba(125,222,154,0.04) 1px,transparent 1px);background-size:24px 24px;">

    <div class="w-full max-w-xs text-center">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-vegie-800 border border-red-800/50 flex items-center justify-center mb-4">
            @if(($icon ?? '') === 'expired')
                <i data-lucide="clock-x" class="w-8 h-8 text-amber-400"></i>
            @else
                <i data-lucide="scan-line" class="w-8 h-8 text-red-400"></i>
            @endif
        </div>

        <h1 class="text-white font-bold text-xl mb-2">QR Code Tidak Valid</h1>
        <p class="text-red-300 text-sm bg-red-900/30 border border-red-800/40 rounded-xl px-4 py-3 mb-6">
            {{ $message ?? 'QR Code ini tidak dapat digunakan.' }}
        </p>

        <div class="bg-vegie-800/50 rounded-xl p-4 border border-vegie-700/30">
            <div class="flex items-center gap-2 justify-center mb-2">
                <div class="w-6 h-6 rounded-lg bg-vegie-700 flex items-center justify-center">
                    <i data-lucide="leaf" class="w-3.5 h-3.5 text-green-400"></i>
                </div>
                <span class="text-white font-bold text-sm">VegiePack</span>
            </div>
            <p class="text-vegie-500 text-xs">Hubungi admin untuk mendapatkan QR Code yang valid.</p>
        </div>
    </div>

    <script>document.addEventListener('DOMContentLoaded', () => lucide.createIcons());</script>
</body>
</html>
