<div class="fixed top-3 sm:top-5 inset-x-0 z-50 flex justify-center px-3 sm:px-6 pointer-events-none">
    <header 
        x-data="{ mobileMenu: false, isScrolled: false }"
        @scroll.window="isScrolled = (window.pageYOffset > 20)"
        class="pointer-events-auto w-full max-w-5xl rounded-full transition-all duration-300 relative"
    >
        <div 
            class="flex items-center justify-between px-3 sm:px-4 py-2 sm:py-2.5 rounded-full transition-all duration-300 border shadow-lg"
            :class="isScrolled 
                ? 'bg-white/92 backdrop-blur-2xl border-slate-200/90 shadow-xl shadow-blue-600/10' 
                : 'bg-white/80 backdrop-blur-xl border-white/80 shadow-lg shadow-slate-200/50'"
        >
            <!-- Brand Mark / Logo -->
            <a href="#home" class="group flex items-center gap-2.5 pl-1 sm:pl-1.5 pr-2">
                <span class="w-8 h-8 rounded-full bg-gradient-to-tr from-blue-600 via-blue-500 to-indigo-600 flex items-center justify-center text-white font-display font-bold text-sm shadow-md shadow-blue-500/25 group-hover:scale-105 transition duration-200">
                    {{ strtoupper(substr($profile->name ?? 'A', 0, 1)) }}
                </span>
                <span class="font-display font-bold text-sm sm:text-base tracking-tight text-slate-900 group-hover:text-blue-600 transition duration-200">
                    {{ $profile->name ?? 'Achmad Alfi Maksum' }}<span class="text-blue-600">.</span>
                </span>
            </a>

            <!-- Desktop Nav Links (Capsule Hover Pills) -->
            <nav class="hidden md:flex items-center gap-0.5 lg:gap-1" aria-label="Navigasi Utama">
                <a href="#home" class="px-3.5 py-1.5 text-xs lg:text-sm font-semibold text-slate-600 hover:text-blue-600 hover:bg-blue-50/70 rounded-full transition duration-200">Beranda</a>
                <a href="#about" class="px-3.5 py-1.5 text-xs lg:text-sm font-semibold text-slate-600 hover:text-blue-600 hover:bg-blue-50/70 rounded-full transition duration-200">Tentang</a>
                <a href="#skills" class="px-3.5 py-1.5 text-xs lg:text-sm font-semibold text-slate-600 hover:text-blue-600 hover:bg-blue-50/70 rounded-full transition duration-200">Keahlian</a>
                <a href="#projects" class="px-3.5 py-1.5 text-xs lg:text-sm font-semibold text-slate-600 hover:text-blue-600 hover:bg-blue-50/70 rounded-full transition duration-200">Portofolio</a>
                <a href="#journey" class="px-3.5 py-1.5 text-xs lg:text-sm font-semibold text-slate-600 hover:text-blue-600 hover:bg-blue-50/70 rounded-full transition duration-200">Perjalanan</a>
                @if(isset($certificates) && $certificates->isNotEmpty())
                    <a href="#certificates" class="px-3.5 py-1.5 text-xs lg:text-sm font-semibold text-slate-600 hover:text-blue-600 hover:bg-blue-50/70 rounded-full transition duration-200">Sertifikat</a>
                @endif
            </nav>

            <!-- CTA & Mobile Toggle -->
            <div class="flex items-center gap-1.5">
                <a 
                    href="#contact" 
                    class="inline-flex items-center gap-1.5 px-4 py-1.5 text-xs sm:text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-full shadow-md shadow-blue-500/25 hover:shadow-blue-500/40 hover:-translate-y-0.5 active:translate-y-0 transition duration-200"
                >
                    <span>Hubungi Saya</span>
                </a>

                <!-- Mobile Hamburger Toggle -->
                <button 
                    @click="mobileMenu = !mobileMenu"
                    type="button" 
                    class="md:hidden p-2 rounded-full text-slate-700 hover:text-blue-600 hover:bg-blue-50/70 focus:outline-none transition duration-200"
                    aria-label="Buka Menu Navigasi"
                >
                    <svg x-show="!mobileMenu" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                    <svg x-show="mobileMenu" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Floating Drawer (Pill Style) -->
        <div 
            x-show="mobileMenu" 
            x-cloak
            @click.away="mobileMenu = false"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-3 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 -translate-y-3 scale-95"
            class="md:hidden mt-2 p-3 bg-white/95 border border-slate-200/90 rounded-3xl shadow-2xl flex flex-col gap-1 backdrop-blur-2xl"
        >
            <a @click="mobileMenu = false" href="#home" class="px-4 py-2.5 text-sm font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/80 rounded-2xl transition duration-200">Beranda</a>
            <a @click="mobileMenu = false" href="#about" class="px-4 py-2.5 text-sm font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/80 rounded-2xl transition duration-200">Tentang Saya</a>
            <a @click="mobileMenu = false" href="#skills" class="px-4 py-2.5 text-sm font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/80 rounded-2xl transition duration-200">Keahlian</a>
            <a @click="mobileMenu = false" href="#projects" class="px-4 py-2.5 text-sm font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/80 rounded-2xl transition duration-200">Portofolio Karya</a>
            <a @click="mobileMenu = false" href="#journey" class="px-4 py-2.5 text-sm font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/80 rounded-2xl transition duration-200">Perjalanan</a>
            @if(isset($certificates) && $certificates->isNotEmpty())
                <a @click="mobileMenu = false" href="#certificates" class="px-4 py-2.5 text-sm font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/80 rounded-2xl transition duration-200">Sertifikat</a>
            @endif
        </div>
    </header>
</div>
