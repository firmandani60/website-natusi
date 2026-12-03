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
    @endif
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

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

        .site-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 60;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem;
            background: rgb(2 6 23 / 72%);
            -webkit-backdrop-filter: blur(8px);
            backdrop-filter: blur(8px);
        }

        .site-modal-panel {
            display: flex;
            width: 100%;
            max-width: 36rem;
            max-height: min(92vh, 52rem);
            max-height: min(92dvh, 52rem);
            flex-direction: column;
            overflow: hidden;
            border: 1px solid rgb(255 255 255 / 70%);
            border-radius: 1.75rem;
            background: #fff;
            box-shadow: 0 30px 90px rgb(2 6 23 / 36%);
        }

        .site-modal-header {
            position: relative;
            flex-shrink: 0;
            overflow: hidden;
            padding: 1.25rem 1.25rem 1.35rem;
            color: #fff;
            background: linear-gradient(120deg, #0d1e45 0%, #1749ae 58%, #5865ed 100%);
        }

        .site-modal-header::after {
            position: absolute;
            top: -5rem;
            right: -2.5rem;
            width: 13rem;
            height: 13rem;
            border: 1px solid rgb(255 255 255 / 14%);
            border-radius: 9999px;
            background: rgb(255 255 255 / 7%);
            content: "";
            pointer-events: none;
        }

        .site-modal-form {
            display: flex;
            min-height: 0;
            flex: 1;
            flex-direction: column;
            overflow-y: auto;
            overscroll-behavior: contain;
        }

        .site-modal-fields {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            padding: 1.25rem;
        }

        .site-modal-label {
            display: block;
            margin-bottom: 0.4rem;
            color: #334155;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .site-modal-control {
            display: block;
            width: 100%;
            min-height: 2.875rem;
            border: 1px solid #dbe3ef;
            border-radius: 0.875rem;
            background: #f8fafc;
            padding: 0.7rem 0.9rem;
            color: #0f172a;
            font-size: 0.875rem;
            outline: none;
            transition: border-color 150ms ease, box-shadow 150ms ease, background-color 150ms ease;
        }

        .site-modal-control::placeholder {
            color: #94a3b8;
        }

        .site-modal-control:focus {
            border-color: #3b82f6;
            background: #fff;
            box-shadow: 0 0 0 4px rgb(59 130 246 / 13%);
        }

        textarea.site-modal-control {
            min-height: 6.5rem;
            resize: vertical;
        }

        input.site-modal-control[type="file"] {
            padding: 0.55rem;
            color: #64748b;
        }

        input.site-modal-control[type="file"]::file-selector-button {
            margin-right: 0.75rem;
            border: 0;
            border-radius: 0.625rem;
            background: #eaf1ff;
            padding: 0.55rem 0.75rem;
            color: #1d4ed8;
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
        }

        .site-modal-actions {
            position: sticky;
            bottom: 0;
            display: flex;
            flex-direction: column-reverse;
            gap: 0.625rem;
            border-top: 1px solid #e8edf5;
            background: rgb(255 255 255 / 96%);
            padding: 1rem 1.25rem;
            -webkit-backdrop-filter: blur(12px);
            backdrop-filter: blur(12px);
        }

        .site-modal-button {
            display: inline-flex;
            min-height: 2.875rem;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border-radius: 0.875rem;
            padding: 0.7rem 1.1rem;
            font-size: 0.875rem;
            font-weight: 700;
            outline: none;
            transition: background-color 150ms ease, border-color 150ms ease, color 150ms ease, box-shadow 150ms ease;
        }

        .site-modal-button:focus-visible {
            box-shadow: 0 0 0 4px rgb(59 130 246 / 20%);
        }

        .site-modal-button-secondary {
            border: 1px solid #dbe3ef;
            background: #fff;
            color: #475569;
        }

        .site-modal-button-secondary:hover {
            background: #f8fafc;
            color: #0f172a;
        }

        .site-modal-button-primary {
            background: #2454d1;
            color: #fff;
            box-shadow: 0 8px 18px rgb(37 99 235 / 20%);
        }

        .site-modal-button-primary:hover {
            background: #1d4ed8;
        }

        @media (min-width: 640px) {
            .site-modal-overlay {
                padding: 1.5rem;
            }

            .site-modal-header {
                padding: 1.5rem 1.75rem;
            }

            .site-modal-fields {
                padding: 1.5rem 1.75rem;
            }

            .site-modal-actions {
                flex-direction: row;
                justify-content: flex-end;
                padding: 1rem 1.75rem;
            }

            .site-modal-button {
                min-width: 7rem;
            }
        }
    </style>
</head>
<body x-data="{
    lang: @js($siteSettings['default_lang'] ?? 'ID'),
    contactModal: @js(request()->routeIs('home') && request()->query('contact') === '1'),
    eduModal: @js($errors->getBag('education')->any()),
    selectedEduProgram: @js(old('program', '')),
    selectedContactService: '',
    applicationModal: @js($errors->getBag('application')->any() && $applicationJob !== null),
    applicationFormAction: @js($applicationJob ? route('careers.apply', $applicationJob) : ''),
    applicationJobTitle: @js($applicationJob?->title ?? ''),
    init() {
        const savedLanguage = localStorage.getItem('natusi-language');
        if (savedLanguage === 'ID' || savedLanguage === 'EN') this.lang = savedLanguage;
        document.documentElement.lang = this.lang === 'EN' ? 'en' : 'id';
    },
    setLanguage(language) {
        this.lang = language;
        localStorage.setItem('natusi-language', language);
        document.documentElement.lang = language === 'EN' ? 'en' : 'id';
    }
}" class="font-sans antialiased bg-white text-slate-800 selection:bg-blue-600 selection:text-white">

    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

</body>
</html>
