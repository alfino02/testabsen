<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'VegiePack Absensi')</title>

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        vegie: {
                            50:  '#e8f5e9',
                            100: '#c8e6c9',
                            200: '#a5d6a7',
                            300: '#81c784',
                            400: '#66bb6a',
                            500: '#4caf50',
                            600: '#2e7d52',  // brand mid
                            700: '#1b5e37',  // brand dark
                            800: '#0f3d25',  // card bg
                            900: '#082318',  // page bg
                            950: '#041209',
                        },
                        lime: {
                            accent: '#7dde9a',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    boxShadow: {
                        'vegie': '0 4px 24px rgba(8, 35, 24, 0.5)',
                        'vegie-lg': '0 8px 40px rgba(8, 35, 24, 0.7)',
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.4s ease-out',
                        'slide-up': 'slideUp 0.4s ease-out',
                        'pulse-ring': 'pulseRing 2s ease-out infinite',
                    },
                    keyframes: {
                        fadeIn: { '0%': { opacity: 0 }, '100%': { opacity: 1 } },
                        slideUp: { '0%': { opacity: 0, transform: 'translateY(16px)' }, '100%': { opacity: 1, transform: 'translateY(0)' } },
                        pulseRing: { '0%': { transform: 'scale(1)', opacity: 0.8 }, '100%': { transform: 'scale(1.5)', opacity: 0 } },
                    }
                }
            }
        }
    </script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">

    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #082318; }
        ::-webkit-scrollbar-thumb { background: #2e7d52; border-radius: 3px; }

        /* Noise texture overlay */
        .noise-overlay::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
            opacity: 0.4;
        }

        .glass-card {
            background: rgba(15, 61, 37, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(46, 125, 82, 0.3);
        }

        .btn-primary {
            background: linear-gradient(135deg, #2e7d52 0%, #1b5e37 100%);
            border: 1px solid rgba(125, 222, 154, 0.2);
            transition: all 0.2s;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #3a9963 0%, #2e7d52 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(46, 125, 82, 0.4);
        }

        .btn-accent {
            background: linear-gradient(135deg, #7dde9a 0%, #4caf50 100%);
            color: #082318;
            transition: all 0.2s;
        }
        .btn-accent:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(125, 222, 154, 0.4);
        }

        .sidebar-link:hover, .sidebar-link.active {
            background: rgba(46, 125, 82, 0.4);
            border-left: 3px solid #7dde9a;
        }
        .sidebar-link {
            border-left: 3px solid transparent;
            transition: all 0.2s;
        }

        /* Dot pattern BG */
        .dot-bg {
            background-image: radial-gradient(rgba(125, 222, 154, 0.07) 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>

    @stack('head')
</head>
<body class="h-full bg-vegie-900 text-white noise-overlay">

    @yield('layout')

    <script>
        // Init Lucide icons
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
        });
    </script>
    @stack('scripts')
</body>
</html>
