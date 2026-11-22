@php
    $featuredProject = $projects->firstWhere('is_featured', true) ?? $projects->first();
    $otherProjects = $featuredProject 
        ? $projects->reject(fn($p) => $p->id === $featuredProject->id)->values() 
        : $projects->values();

    $projectListData = $projects->map(function($p) {
        return [
            'id' => $p->id,
            'title' => $p->title,
            'slug' => $p->slug,
            'category' => $p->category,
            'role' => $p->role,
            'short_description' => $p->short_description,
            'detailed_description' => $p->detailed_description ?? $p->short_description,
            'tech_stack' => is_array($p->tech_stack) ? array_values($p->tech_stack) : [],
            'thumbnail_url' => $p->thumbnail_path ? asset('storage/' . $p->thumbnail_path) : null,
            'gallery_urls' => is_array($p->gallery_images) ? array_values(array_map(fn($img) => asset('storage/' . $img), array_filter($p->gallery_images))) : [],
            'github_url' => $p->github_url,
            'demo_url' => $p->demo_url,
            'is_featured' => (bool)$p->is_featured,
        ];
    });

    $counts = [
        'all' => $projects->count(),
        'web_mobile' => $projects->filter(fn($p) => in_array($p->category, ['Web Development', 'Mobile App']))->count(),
        'ui_ux' => $projects->filter(fn($p) => $p->category === 'UI/UX Design')->count(),
        'graphic' => $projects->filter(fn($p) => in_array($p->category, ['Graphic Design', 'Photography']))->count(),
    ];
@endphp

<section 
    id="projects" 
    x-data="{
        activeFilter: 'all',
        selectedProject: null,
        activeGalleryIndex: 0,
        projectsMap: {{ Js::from($projectListData->keyBy('id')) }},
        openModalById(id) {
            this.selectedProject = this.projectsMap[id] || null;
            this.activeGalleryIndex = 0;
            document.body.classList.add('overflow-hidden');
        },
        closeModal() {
            this.selectedProject = null;
            document.body.classList.remove('overflow-hidden');
        },
        matchesFilter(cat) {
            if (this.activeFilter === 'all') return true;
            if (this.activeFilter === 'Web & Mobile') {
                return cat === 'Web Development' || cat === 'Mobile App';
            }
            if (this.activeFilter === 'UI/UX Design') {
                return cat === 'UI/UX Design';
            }
            if (this.activeFilter === 'Graphic Design') {
                return cat === 'Graphic Design' || cat === 'Photography';
            }
            return cat === this.activeFilter;
        }
    }"
    class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative"
>
    <!-- Section Header (Editorial Style) -->
    <div class="text-center max-w-3xl mx-auto mb-12">
        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/80 backdrop-blur-md border border-blue-200 text-blue-700 font-mono text-xs uppercase tracking-wider font-semibold mb-4 shadow-sm shadow-blue-500/5">
            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
            <span>Karya Terpilih & Eksplorasi Digital</span>
        </div>
        <h2 class="font-display font-extrabold text-3xl sm:text-5xl text-slate-900 tracking-tight leading-tight">
            Portofolio Rekayasa & <span class="blue-gradient-text">Kreativitas Visual</span>
        </h2>
        <p class="text-slate-600 mt-4 text-base sm:text-lg leading-relaxed">
            Eksplorasi sistem web modern performa tinggi, aplikasi mobile Flutter, riset UI/UX berbasis SUS, serta manufaktur desain apparel MAKSUNIT.
        </p>
    </div>

    <!-- Interactive Category Filter Tabs (Alpine.js) -->
    <div class="flex flex-wrap items-center justify-center gap-2.5 mb-14">
        <button 
            @click="activeFilter = 'all'"
            type="button"
            class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 flex items-center gap-2"
            :class="activeFilter === 'all' ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25 -translate-y-0.5' : 'bg-white/80 backdrop-blur-md text-slate-700 hover:text-blue-600 border border-slate-200 hover:border-blue-300'"
        >
            <span>Semua Karya</span>
            <span class="text-xs px-2 py-0.5 rounded-full font-mono" :class="activeFilter === 'all' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'">
                {{ $counts['all'] }}
            </span>
        </button>

        <button 
            @click="activeFilter = 'Web & Mobile'"
            type="button"
            class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 flex items-center gap-2"
            :class="activeFilter === 'Web & Mobile' ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25 -translate-y-0.5' : 'bg-white/80 backdrop-blur-md text-slate-700 hover:text-blue-600 border border-slate-200 hover:border-blue-300'"
        >
            <span>💻 Web & Mobile</span>
            <span class="text-xs px-2 py-0.5 rounded-full font-mono" :class="activeFilter === 'Web & Mobile' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'">
                {{ $counts['web_mobile'] }}
            </span>
        </button>

        <button 
            @click="activeFilter = 'UI/UX Design'"
            type="button"
            class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 flex items-center gap-2"
            :class="activeFilter === 'UI/UX Design' ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25 -translate-y-0.5' : 'bg-white/80 backdrop-blur-md text-slate-700 hover:text-blue-600 border border-slate-200 hover:border-blue-300'"
        >
            <span>✨ UI/UX Design</span>
            <span class="text-xs px-2 py-0.5 rounded-full font-mono" :class="activeFilter === 'UI/UX Design' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'">
                {{ $counts['ui_ux'] }}
            </span>
        </button>

        <button 
            @click="activeFilter = 'Graphic Design'"
            type="button"
            class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 flex items-center gap-2"
            :class="activeFilter === 'Graphic Design' ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25 -translate-y-0.5' : 'bg-white/80 backdrop-blur-md text-slate-700 hover:text-blue-600 border border-slate-200 hover:border-blue-300'"
        >
            <span>🎨 Graphic & Apparel</span>
            <span class="text-xs px-2 py-0.5 rounded-full font-mono" :class="activeFilter === 'Graphic Design' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'">
                {{ $counts['graphic'] }}
            </span>
        </button>
    </div>

    <!-- Featured Spotlight Project (Filtered Dynamically) -->
    @if($featuredProject)
        <div 
            x-show="matchesFilter('{{ $featuredProject->category }}')" 
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-4"
            class="mb-12"
        >
            @include('sections.projects.spotlight', ['project' => $featuredProject])
        </div>
    @endif

    <!-- Asymmetric Bento Box Grid (Filterable Real-Time) -->
    @if($otherProjects->isNotEmpty())
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            @foreach($otherProjects as $index => $project)
                @php
                    $mod = $index % 4;
                    $spanClass = match($mod) {
                        0 => 'col-span-12 lg:col-span-7',
                        1 => 'col-span-12 lg:col-span-5',
                        2 => 'col-span-12 lg:col-span-5',
                        3 => 'col-span-12 lg:col-span-7',
                        default => 'col-span-12 lg:col-span-6',
                    };
                    $projectIndex = sprintf('%02d', $index + 1);
                    $isWide = in_array($mod, [0, 3]);
                @endphp
                <div 
                    x-show="matchesFilter('{{ $project->category }}')"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="flex flex-col transition-all duration-300"
                    :class="(activeFilter === 'UI/UX Design') ? 'col-span-12 lg:col-span-10 lg:col-start-2' : '{{ $spanClass }}'"
                >
                    @include('sections.projects.project-card', [
                        'project' => $project,
                        'indexNumber' => $projectIndex,
                        'isWide' => $isWide,
                    ])
                </div>
            @endforeach
        </div>
    @elseif(!$featuredProject && $projects->isEmpty())
        <div class="p-12 text-center bg-white/70 backdrop-blur-xl border border-dashed border-slate-300 rounded-3xl text-slate-500 shadow-sm">
            <p class="text-lg">Siap meluncurkan karya baru. Tambahkan portofolio Anda melalui <a href="{{ url('/admin/projects') }}" class="text-blue-600 underline font-semibold">Panel Admin</a>.</p>
        </div>
    @endif

    <!-- ================= INTERACTIVE PROJECT DETAIL & GALLERY LIGHTBOX MODAL ================= -->
    <div 
        x-show="selectedProject !== null" 
        x-cloak 
        @keydown.escape.window="closeModal()"
        class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-3 sm:p-6"
    >
        <!-- Frosted Dark Backdrop Blur -->
        <div 
            x-show="selectedProject !== null"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="closeModal()"
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-xl transition-opacity"
            aria-hidden="true"
        ></div>

        <!-- Modal Card Container -->
        <div 
            x-show="selectedProject !== null"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            @click.stop
            class="relative w-full max-w-4xl max-h-[92vh] overflow-y-auto rounded-[2.5rem] bg-white/95 backdrop-blur-2xl border border-white/90 shadow-2xl p-6 sm:p-10 z-10 space-y-6"
        >
            <!-- Modal Header Strip -->
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <span class="px-3.5 py-1 rounded-full text-xs font-mono font-semibold bg-blue-50 text-blue-700 border border-blue-200" x-text="selectedProject?.category"></span>
                    <template x-if="selectedProject?.is_featured">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-600 text-white shadow-sm">
                            ★ Unggulan
                        </span>
                    </template>
                </div>
                <!-- Close Button -->
                <button 
                    @click="closeModal()" 
                    class="w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center transition duration-200"
                    aria-label="Tutup Jendela Detail"
                >
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Lightbox Image Carousel (For Projects with Gallery Images) -->
            <template x-if="selectedProject?.gallery_urls && selectedProject.gallery_urls.length > 0">
                <div class="space-y-3">
                    <div class="relative w-full h-64 sm:h-96 rounded-2xl bg-slate-900 overflow-hidden flex items-center justify-center border border-slate-100 shadow-inner group">
                        <!-- Active Image -->
                        <img 
                            :src="selectedProject.gallery_urls[activeGalleryIndex]" 
                            :alt="selectedProject?.title" 
                            class="w-full h-full object-contain sm:object-cover transition duration-300"
                        >

                        <!-- Carousel Previous Button -->
                        <button 
                            @click="activeGalleryIndex = (activeGalleryIndex - 1 + selectedProject.gallery_urls.length) % selectedProject.gallery_urls.length"
                            type="button" 
                            class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/80 hover:bg-white text-slate-800 flex items-center justify-center shadow-lg transition backdrop-blur-md"
                            aria-label="Foto Sebelumnya"
                        >
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>

                        <!-- Carousel Next Button -->
                        <button 
                            @click="activeGalleryIndex = (activeGalleryIndex + 1) % selectedProject.gallery_urls.length"
                            type="button" 
                            class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/80 hover:bg-white text-slate-800 flex items-center justify-center shadow-lg transition backdrop-blur-md"
                            aria-label="Foto Berikutnya"
                        >
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>

                        <!-- Counter Pill -->
                        <div class="absolute bottom-3 right-3 px-3 py-1 rounded-full bg-black/60 backdrop-blur-md text-white text-xs font-mono">
                            <span x-text="activeGalleryIndex + 1"></span> / <span x-text="selectedProject.gallery_urls.length"></span> Foto
                        </div>
                    </div>

                    <!-- Thumbnails Strip -->
                    <div class="flex gap-2.5 overflow-x-auto pb-1 scrollbar-thin">
                        <template x-for="(imgUrl, idx) in selectedProject.gallery_urls" :key="idx">
                            <button 
                                @click="activeGalleryIndex = idx" 
                                type="button" 
                                class="relative w-16 h-16 sm:w-20 sm:h-20 rounded-xl overflow-hidden shrink-0 border-2 transition duration-200"
                                :class="activeGalleryIndex === idx ? 'border-blue-600 ring-2 ring-blue-500/30' : 'border-slate-200 opacity-60 hover:opacity-100'"
                            >
                                <img :src="imgUrl" alt="Thumbnail" class="w-full h-full object-cover">
                            </button>
                        </template>
                    </div>
                </div>
            </template>

            <!-- Single Hero Image (If no multi-image gallery) -->
            <template x-if="(!selectedProject?.gallery_urls || selectedProject.gallery_urls.length === 0) && selectedProject?.thumbnail_url">
                <div class="w-full h-56 sm:h-80 rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 shadow-inner">
                    <img :src="selectedProject.thumbnail_url" :alt="selectedProject?.title" class="w-full h-full object-cover">
                </div>
            </template>

            <!-- Title & Role -->
            <div class="space-y-2">
                <p class="text-xs sm:text-sm font-mono text-blue-600 font-bold tracking-tight">
                    Peran / Posisi: <span x-text="selectedProject?.role"></span>
                </p>
                <h3 class="font-display font-extrabold text-2xl sm:text-4xl text-slate-900 tracking-tight leading-tight" x-text="selectedProject?.title"></h3>
            </div>

            <!-- Detailed Description Narrative -->
            <div class="text-slate-600 text-sm sm:text-base leading-relaxed space-y-3 font-normal bg-slate-50/70 p-5 rounded-2xl border border-slate-100">
                <p x-text="selectedProject?.detailed_description || selectedProject?.short_description"></p>
            </div>

            <!-- Tech Stack List -->
            <template x-if="selectedProject?.tech_stack && selectedProject.tech_stack.length > 0">
                <div class="space-y-2 pt-1">
                    <p class="text-xs font-mono uppercase tracking-wider font-bold text-slate-500">Toolkit & Arsitektur Digunakan:</p>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="tech in selectedProject.tech_stack" :key="tech">
                            <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-mono font-semibold bg-white text-blue-700 border border-blue-200 shadow-sm" x-text="tech"></span>
                        </template>
                    </div>
                </div>
            </template>

            <!-- Modal Action Buttons Strip -->
            <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap gap-3">
                    <!-- Demo Link -->
                    <template x-if="selectedProject?.demo_url">
                        <a 
                            :href="selectedProject.demo_url" 
                            target="_blank" 
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 px-5 py-3 rounded-xl font-bold text-xs sm:text-sm text-white bg-blue-600 hover:bg-blue-700 shadow-md shadow-blue-500/25 transition duration-200"
                        >
                            <span>Buka Demo / Galeri</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </a>
                    </template>

                    <!-- GitHub Repository Link -->
                    <template x-if="selectedProject?.github_url">
                        <a 
                            :href="selectedProject.github_url" 
                            target="_blank" 
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 px-5 py-3 rounded-xl font-semibold text-xs sm:text-sm text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 hover:border-blue-400 hover:text-blue-600 transition duration-200 shadow-sm"
                        >
                            <svg class="w-4 h-4 fill-currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/>
                            </svg>
                            <span>Repositori GitHub</span>
                        </a>
                    </template>
                </div>

                <button 
                    @click="closeModal()" 
                    type="button" 
                    class="px-5 py-2.5 rounded-xl text-xs font-mono font-semibold text-slate-500 hover:text-slate-800 transition"
                >
                    Tutup (Esc)
                </button>
            </div>
        </div>
    </div>
</section>
