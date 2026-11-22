<div class="fixed top-3 sm:top-5 inset-x-0 z-50 flex justify-center px-3 sm:px-6 pointer-events-none">
    <header 
        x-data="{ 
            mobileMenu: false, 
            isScrolled: false, 
            isHovered: false,
            hoverTimeout: null,
            setHover(val) {
                if (this.hoverTimeout) clearTimeout(this.hoverTimeout);
                if (val) {
                    this.isHovered = true;
                } else {
                    this.hoverTimeout = setTimeout(() => {
                        this.isHovered = false;
                    }, 250);
                }
            },
            get isExpanded() {
                return !this.isScrolled || this.isHovered || this.mobileMenu;
            }
        }"
        @scroll.window="isScrolled = (window.pageYOffset > 50)"
        @mouseenter="setHover(true)"
        @mouseleave="setHover(false)"
        @click.outside="if (isScrolled) { isHovered = false; mobileMenu = false; }"
        class="pointer-events-auto transition-all duration-500 ease-[cubic-bezier(0.16,1,0.3,1)] relative select-none"
        :class="isExpanded ? 'w-full max-w-5xl' : 'w-[52px] max-w-[52px]'"
    >
        <!-- Glass Capsule Body -->
        <div 
            class="relative flex items-center rounded-full transition-all duration-500 ease-[cubic-bezier(0.16,1,0.3,1)] border shadow-xl overflow-hidden backdrop-blur-2xl"
            :class="isExpanded 
                ? 'w-full px-2.5 sm:px-4 py-1.5 sm:py-2.5 pr-2 sm:pr-4 justify-between bg-white/80 border-white/80 shadow-[0_8px_32px_0_rgba(37,99,235,0.08),inset_0_1px_1px_0_rgba(255,255,255,0.9)]' 
                : 'w-[52px] h-[52px] p-1.5 justify-center bg-white/85 border-white/95 shadow-xl shadow-blue-500/20 ring-2 ring-blue-500/20 hover:scale-105 active:scale-95 cursor-pointer'"
            @click="if (isScrolled && !isExpanded) { isHovered = true; }"
            :title="!isExpanded ? 'Klik atau arahkan kursor untuk membuka menu navigasi' : ''"
        >
            <!-- Shrunken Indicator Ping Dot -->
            <span 
                x-show="!isExpanded" 
                x-cloak 
                class="absolute top-1 right-1 flex h-2.5 w-2.5 pointer-events-none"
            >
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-blue-600"></span>
            </span>

            <!-- Brand Mark / Logo -->
            <a 
                href="#home" 
                @click="if (isScrolled && !isExpanded) { $event.preventDefault(); isHovered = true; }"
                class="group flex items-center gap-2 sm:gap-2.5 shrink-0"
                :class="isExpanded ? 'pl-0.5 sm:pl-1.5 pr-1 sm:pr-2' : ''"
            >
                <span class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-gradient-to-tr from-blue-600 via-blue-500 to-indigo-600 flex items-center justify-center text-white font-display font-bold text-sm shadow-md shadow-blue-500/30 group-hover:scale-105 transition duration-200 shrink-0">
                    {{ strtoupper(substr($profile->name ?? 'A', 0, 1)) }}
                </span>
                <span 
                    x-show="isExpanded" 
                    x-cloak
                    x-transition:enter="transition ease-out duration-300 delay-100"
                    x-transition:enter-start="opacity-0 -translate-x-2"
                    x-transition:enter-end="opacity-100 translate-x-0"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="font-display font-bold text-xs sm:text-base tracking-tight text-slate-900 group-hover:text-blue-600 transition duration-200 whitespace-nowrap"
                >
                    {{ $profile->name ?? 'Achmad Alfi Maksum' }}<span class="text-blue-600">.</span>
                </span>
            </a>

            <!-- Desktop Nav Links (Capsule Hover Pills with Icons) -->
            <nav 
                x-show="isExpanded" 
                x-cloak
                x-transition:enter="transition ease-out duration-300 delay-150"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="hidden md:flex items-center gap-0.5 lg:gap-1 shrink-0 whitespace-nowrap" 
                aria-label="Navigasi Utama"
            >
                <a href="#home" class="flex items-center gap-1.5 px-3 py-1.5 text-xs lg:text-sm font-semibold text-slate-600 hover:text-blue-600 hover:bg-blue-50/80 rounded-full transition duration-200">
                    <svg class="w-3.5 h-3.5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Beranda</span>
                </a>
                <a href="#about" class="flex items-center gap-1.5 px-3 py-1.5 text-xs lg:text-sm font-semibold text-slate-600 hover:text-blue-600 hover:bg-blue-50/80 rounded-full transition duration-200">
                    <svg class="w-3.5 h-3.5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>Tentang</span>
                </a>
                <a href="#skills" class="flex items-center gap-1.5 px-3 py-1.5 text-xs lg:text-sm font-semibold text-slate-600 hover:text-blue-600 hover:bg-blue-50/80 rounded-full transition duration-200">
                    <svg class="w-3.5 h-3.5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    <span>Keahlian</span>
                </a>
                <a href="#projects" class="flex items-center gap-1.5 px-3 py-1.5 text-xs lg:text-sm font-semibold text-slate-600 hover:text-blue-600 hover:bg-blue-50/80 rounded-full transition duration-200">
                    <svg class="w-3.5 h-3.5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <span>Portofolio</span>
                </a>
                <a href="#journey" class="flex items-center gap-1.5 px-3 py-1.5 text-xs lg:text-sm font-semibold text-slate-600 hover:text-blue-600 hover:bg-blue-50/80 rounded-full transition duration-200">
                    <svg class="w-3.5 h-3.5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                    </svg>
                    <span>Perjalanan</span>
                </a>
                @if(isset($certificates) && $certificates->isNotEmpty())
                    <a href="#certificates" class="flex items-center gap-1.5 px-3 py-1.5 text-xs lg:text-sm font-semibold text-slate-600 hover:text-blue-600 hover:bg-blue-50/80 rounded-full transition duration-200">
                        <svg class="w-3.5 h-3.5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                        <span>Sertifikat</span>
                    </a>
                @endif
            </nav>

            <!-- CTA & Mobile Toggle -->
            <div 
                x-show="isExpanded" 
                x-cloak
                x-transition:enter="transition ease-out duration-300 delay-150"
                x-transition:enter-start="opacity-0 translate-x-2"
                x-transition:enter-end="opacity-100 translate-x-0"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="flex items-center gap-1 sm:gap-1.5 shrink-0 whitespace-nowrap"
            >
                <a 
                    href="#contact" 
                    class="inline-flex items-center gap-1.5 px-3 sm:px-4 py-1.5 text-xs sm:text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-full shadow-md shadow-blue-500/25 hover:shadow-blue-500/40 hover:-translate-y-0.5 active:translate-y-0 transition duration-200"
                >
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    <span>Hubungi Saya</span>
                </a>

                <!-- Mobile Hamburger Toggle -->
                <button 
                    @click="mobileMenu = !mobileMenu"
                    type="button" 
                    class="md:hidden p-1.5 sm:p-2 rounded-full text-slate-700 hover:text-blue-600 hover:bg-blue-50/70 focus:outline-none transition duration-200"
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
            x-show="mobileMenu && isExpanded" 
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
            <a @click="mobileMenu = false; isHovered = false" href="#home" class="flex items-center gap-2.5 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/80 rounded-2xl transition duration-200">
                <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>Beranda</span>
            </a>
            <a @click="mobileMenu = false; isHovered = false" href="#about" class="flex items-center gap-2.5 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/80 rounded-2xl transition duration-200">
                <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span>Tentang Saya</span>
            </a>
            <a @click="mobileMenu = false; isHovered = false" href="#skills" class="flex items-center gap-2.5 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/80 rounded-2xl transition duration-200">
                <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                <span>Keahlian</span>
            </a>
            <a @click="mobileMenu = false; isHovered = false" href="#projects" class="flex items-center gap-2.5 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/80 rounded-2xl transition duration-200">
                <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <span>Portofolio Karya</span>
            </a>
            <a @click="mobileMenu = false; isHovered = false" href="#journey" class="flex items-center gap-2.5 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/80 rounded-2xl transition duration-200">
                <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                </svg>
                <span>Perjalanan</span>
            </a>
            @if(isset($certificates) && $certificates->isNotEmpty())
                <a @click="mobileMenu = false; isHovered = false" href="#certificates" class="flex items-center gap-2.5 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:text-blue-600 hover:bg-blue-50/80 rounded-2xl transition duration-200">
                    <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                    <span>Sertifikat</span>
                </a>
            @endif
            <a @click="mobileMenu = false; isHovered = false" href="#contact" class="mt-2 text-center px-4 py-2.5 text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-2xl shadow-md flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
                <span>Hubungi Saya</span>
            </a>
        </div>
    </header>
</div>
