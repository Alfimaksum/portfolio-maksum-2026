@php
    // Fallback data jika database skills masih kosong
    $defaultSkills = [
        'Web Development' => [
            'Laravel 13',
            'Livewire 3',
            'TailwindCSS',
            'Alpine.js',
            'Filament v3',
            'PHP 8.3',
            'JavaScript',
            'HTML/CSS',
        ],
        'Mobile Development' => ['Flutter', 'Dart', 'Kotlin'],
        'UI/UX & Desain' => ['Figma', 'Photoshop', 'CorelDRAW', 'Canva'],
        'Database & Data' => ['PostgreSQL 15', 'MySQL', 'Pentaho (ETL)', 'DBeaver'],
        'Jaringan' => ['MikroTik', 'TCP/IP', 'VLAN', 'Subnetting', 'Fiber Optic (Fusion Splicer)'],
        'Soft Skills' => ['Leadership', 'Koordinasi Tim', 'Problem Solving'],
    ];

    $groupedSkills = [];
    if (isset($skills) && count($skills) > 0) {
        foreach ($skills as $s) {
            $cat = $s->category ?? 'Lainnya';
            $groupedSkills[$cat][] = $s->name ?? $s;
        }
    } else {
        $groupedSkills = $defaultSkills;
    }

    $categories = array_keys($groupedSkills);
@endphp

<section 
    id="skills" 
    class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative"
    x-data="{ activeTab: 'all' }"
>
    <!-- Section Header (Editorial Style) -->
    <div class="text-center max-w-3xl mx-auto mb-14">
        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-blue-50/90 border border-blue-200/80 text-blue-700 text-xs font-semibold tracking-wide uppercase mb-4 shadow-xs">
            <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span>
            <span>Keahlian & Perangkat Kerja</span>
        </div>
        <h2 class="font-display font-extrabold text-3xl sm:text-5xl text-slate-900 tracking-tight leading-tight">
            Keahlian & <span class="blue-gradient-text">Toolkit Kreatif</span>
        </h2>
        <p class="text-slate-600 mt-4 text-base sm:text-lg leading-relaxed">
            Penguasaan mendalam dalam arsitektur perangkat lunak, sistem basis data, jaringan komputer, serta desain visual & UI/UX yang dikemas dalam map kaca interaktif.
        </p>
    </div>

    <!-- Category Filter Tabs (Alpine.js) -->
    <div class="flex flex-wrap items-center justify-center gap-2 mb-14">
        <button
            type="button"
            @click="activeTab = 'all'"
            class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 flex items-center gap-2 cursor-pointer select-none"
            :class="activeTab === 'all'
                ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25 -translate-y-0.5'
                : 'bg-white/85 backdrop-blur-md text-slate-700 hover:text-blue-600 border border-slate-200 hover:border-blue-300 shadow-xs'"
        >
            <span>Semua Toolkit</span>
            <span
                class="text-xs px-2 py-0.5 rounded-full font-mono transition-colors"
                :class="activeTab === 'all' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'"
            >
                {{ count($categories) }}
            </span>
        </button>

        @foreach ($categories as $cat)
            @php $count = count($groupedSkills[$cat] ?? []); @endphp
            <button
                type="button"
                @click="activeTab = '{{ $cat }}'"
                class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 flex items-center gap-2 cursor-pointer select-none"
                :class="activeTab === '{{ $cat }}'
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25 -translate-y-0.5'
                    : 'bg-white/85 backdrop-blur-md text-slate-700 hover:text-blue-600 border border-slate-200 hover:border-blue-300 shadow-xs'"
            >
                <span>{{ $cat }}</span>
                <span
                    class="text-xs px-2 py-0.5 rounded-full font-mono transition-colors"
                    :class="activeTab === '{{ $cat }}' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'"
                >
                    {{ $count }}
                </span>
            </button>
        @endforeach
    </div>

    <!-- Grid of Blade Skill Folders -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 justify-items-center items-end max-w-7xl mx-auto">
        @foreach ($categories as $cat)
            @php $catSkills = $groupedSkills[$cat] ?? []; @endphp
            <div
                x-show="activeTab === 'all' || activeTab === '{{ $cat }}'"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                class="flex flex-col items-center w-full max-w-[420px]"
            >
                <x-ui.skill-folder :title="$cat" :skills="$catSkills" :spread="58" />
            </div>
        @endforeach
    </div>
</section>
