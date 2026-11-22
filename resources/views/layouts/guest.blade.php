<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $profile->name ?? 'Achmad Alfi Maksum' }} — Portofolio Profesional</title>
    <meta name="description" content="{{ $profile->headline ?? 'Full-Stack Web Developer & Desainer Visual' }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (CDN with modern light blue agency theme) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        display: ['"Space Grotesk"', 'sans-serif']
                    }
                }
            }
        }
    </script>

    @viteReactRefresh
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <!-- Alpine.js Intersect Plugin & Alpine.js Core -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        ::selection {
            background-color: #2563eb;
            color: #ffffff;
        }

        /* Custom Modern Smooth Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #93c5fd;
            border-radius: 9999px;
            border: 2px solid #f1f5f9;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #2563eb;
        }

        .blue-gradient-text {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 50%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .bg-grid-pattern {
            background-size: 40px 40px;
            background-image: 
                linear-gradient(to right, rgba(37, 99, 235, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(37, 99, 235, 0.04) 1px, transparent 1px);
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.85);
        }

        /* Ambient Floating Mesh Glow Animation */
        @keyframes orbFloatA {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            50% { transform: translate(30px, -20px) scale(1.08); }
        }
        @keyframes orbFloatB {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            50% { transform: translate(-25px, 25px) scale(0.95); }
        }
        @keyframes orbFloatC {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            50% { transform: translate(20px, 30px) scale(1.05); }
        }
        .animate-orb-a {
            animation: orbFloatA 14s ease-in-out infinite;
        }
        .animate-orb-b {
            animation: orbFloatB 18s ease-in-out infinite;
        }
        .animate-orb-c {
            animation: orbFloatC 16s ease-in-out infinite;
        }

        /* Global Scroll Reveal Micro-Interactions */
        .reveal-on-scroll {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .reveal-on-scroll.is-revealed {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased selection:bg-blue-600 selection:text-white min-h-screen relative overflow-x-hidden flex flex-col justify-between">

    <!-- Subtle Technical Grid & Ambient Animated Glow Orbs -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden bg-grid-pattern" aria-hidden="true">
        <div class="absolute -top-32 left-1/4 w-[42rem] h-[42rem] bg-linear-to-br bg-gradient-to-br from-blue-400/15 via-sky-300/10 to-transparent rounded-full blur-3xl animate-orb-a"></div>
        <div class="absolute top-1/3 -right-32 w-[38rem] h-[38rem] bg-linear-to-bl bg-gradient-to-bl from-indigo-300/15 via-blue-200/10 to-transparent rounded-full blur-3xl animate-orb-b"></div>
        <div class="absolute bottom-10 left-10 w-[36rem] h-[36rem] bg-linear-to-tr bg-gradient-to-tr from-sky-400/10 via-blue-100/20 to-transparent rounded-full blur-3xl animate-orb-c"></div>
    </div>

    <!-- Sticky Navigation (Floating Pill Capsule) -->
    @include('layouts.partials.navbar')

    <!-- Toast Notification Container -->
    <div 
        x-data="{ show: {{ session('success') ? 'true' : 'false' }} }" 
        x-show="show" 
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-2 scale-95"
        class="fixed bottom-6 right-6 z-50 max-w-md w-full px-4"
    >
        <div class="p-4 rounded-2xl bg-white/95 border border-blue-200 shadow-xl shadow-blue-500/10 backdrop-blur-md flex items-start gap-3.5">
            <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center shrink-0 mt-0.5">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <div class="flex-1">
                <p class="text-xs font-mono uppercase text-blue-600 tracking-wider font-semibold">Pesan Berhasil Terkirim</p>
                <p class="text-sm text-slate-700 mt-0.5 leading-snug">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg transition-colors" aria-label="Tutup Notifikasi">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Main Content Slot -->
    <main class="relative z-10 flex-grow">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    <!-- Footer -->
    @include('layouts.partials.footer')

    <!-- Floating Quick-Action Dock & Back-to-Top (Product Landing Page Feature) -->
    <div 
        x-data="{ showDock: false }" 
        @scroll.window="showDock = (window.pageYOffset > 350)"
        x-show="showDock"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-8 scale-90"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-8 scale-90"
        class="fixed bottom-6 left-1/2 -translate-x-1/2 z-40 max-w-fit px-4"
    >
        <div class="px-4 py-2 rounded-full bg-white/85 backdrop-blur-2xl border border-white/90 shadow-2xl shadow-blue-500/20 flex items-center gap-2 sm:gap-3 text-xs font-semibold text-slate-700">
            <a href="#home" class="px-2.5 py-1 rounded-full hover:bg-blue-50 hover:text-blue-600 transition duration-200 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                <span>Beranda</span>
            </a>
            <span class="text-slate-300">•</span>
            <a href="#projects" class="px-2.5 py-1 rounded-full hover:bg-blue-50 hover:text-blue-600 transition duration-200">
                <span>Portofolio</span>
            </a>
            <span class="text-slate-300">•</span>
            <a href="#skills" class="hidden sm:inline px-2.5 py-1 rounded-full hover:bg-blue-50 hover:text-blue-600 transition duration-200">
                <span>Keahlian</span>
            </a>
            <span class="hidden sm:inline text-slate-300">•</span>
            <a href="#contact" class="px-2.5 py-1 rounded-full hover:bg-blue-50 hover:text-blue-600 transition duration-200">
                <span>Kontak</span>
            </a>
            <div class="h-4 w-px bg-slate-200 mx-0.5"></div>
            <button 
                @click="window.scrollTo({ top: 0, behavior: 'smooth' })" 
                class="w-7 h-7 rounded-full bg-blue-600 text-white flex items-center justify-center hover:bg-blue-700 shadow-md shadow-blue-500/30 transition hover:scale-105 active:scale-95"
                aria-label="Kembali ke Bagian Atas"
                title="Kembali ke Atas"
            >
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Global Scroll Reveal Observer Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-revealed');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.08,
                rootMargin: '0px 0px -40px 0px'
            });

            document.querySelectorAll('.reveal-on-scroll').forEach(el => observer.observe(el));
        });
    </script>
</body>
</html>
