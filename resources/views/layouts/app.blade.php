<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($siteSettings['company_name'] ?? 'CV Natusi') . ' — ' . ($homeId->hero_title ?? 'Mengenal Solusi Bisnis Natusi'))</title>

    {{-- Google Fonts: Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        {{-- Fallback otomatis jika npm run build belum dijalankan --}}
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        },
                        colors: {
                            natusi: {
                                950: '#071128',
                                900: '#0D1E45',
                                800: '#16316E',
                                700: '#1E4396',
                                600: '#2563EB',
                                brand: '#C84B31',
                                light: '#F4F7FC',
                                navy: '#091843',
                            }
                        }
                    }
                }
            }
        </script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @endif

    <style>
        [x-cloak] { display: none !important; }

        @keyframes marquee-right {
            0% {
                transform: translateX(-50%);
            }
            100% {
                transform: translateX(0%);
            }
        }

        .animate-marquee-right {
            display: flex;
            width: max-content;
            animation: marquee-right 28s linear infinite;
            will-change: transform;
        }

        .animate-marquee-right:hover {
            animation-play-state: paused;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body x-data="{ lang: '{{ $siteSettings['default_lang'] ?? 'ID' }}', contactModal: false, eduModal: false, selectedEduProgram: '' }" class="font-sans antialiased bg-white text-slate-800 selection:bg-blue-600 selection:text-white">

    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

</body>
</html>
