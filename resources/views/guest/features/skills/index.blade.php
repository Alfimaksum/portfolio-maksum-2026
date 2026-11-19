<section 
    id="skills" 
    x-data="{ 
        activeSkillCategory: 'all'
    }" 
    class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative"
>
    <!-- Section Header (Editorial Style) -->
    <div class="text-center max-w-2xl mx-auto mb-12">
        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/80 backdrop-blur-md border border-blue-200 text-blue-700 font-mono text-xs uppercase tracking-wider font-semibold mb-4 shadow-sm shadow-blue-500/5">
            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
            <span>Kemampuan Teknis & Perangkat Kerja</span>
        </div>
        <h2 class="font-display font-extrabold text-3xl sm:text-5xl text-slate-900 tracking-tight leading-tight">
            Keahlian & <span class="blue-gradient-text">Toolkit Kreatif</span>
        </h2>
        <p class="text-slate-600 mt-4 text-base sm:text-lg leading-relaxed">
            Penguasaan mendalam dalam arsitektur perangkat lunak, sistem basis data, jaringan komputer, serta desain visual & UI/UX.
        </p>
    </div>

    @php
        // Organize existing DB skills by category
        $groupedSkills = $skills->groupBy('category');

        $defaultCategories = [
            'Web & Mobile' => ['Laravel 13', 'PHP 8.3', 'PostgreSQL', 'Livewire', 'Alpine.js', 'Tailwind CSS', 'Flutter', 'RESTful API'],
            'Database & Data' => ['PostgreSQL 15', 'MySQL', 'Redis', 'Database Indexing', 'Schema Design', 'Eloquent ORM', 'Query Optimization', 'Migrations'],
            'Jaringan' => ['TCP/IP & Routing', 'MikroTik RouterOS', 'Cisco Packet Tracer', 'Network Security', 'VLAN Configuration', 'Server Deployment', 'DNS / HTTPS', 'Linux Administration'],
            'UI/UX & Desain' => ['Figma UI Design', 'Brand Identity', 'Apparel Design', 'Adobe Photoshop', 'Adobe Illustrator', 'Responsive Layouts', 'Visual Hierarchy', 'Fotografi'],
            'Soft Skills' => ['Leadership', 'Koordinasi Tim', 'Problem Solving', 'Task-based Usability Testing', 'Analytical Thinking'],
        ];

        $categoriesList = $groupedSkills->isNotEmpty() ? $groupedSkills->keys() : collect(array_keys($defaultCategories));
    @endphp

    <!-- Interactive Category Filter Tabs for Skills Explorer -->
    <div class="flex flex-wrap items-center justify-center gap-2 mb-12">
        <button 
            @click="activeSkillCategory = 'all'"
            type="button"
            class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200"
            :class="activeSkillCategory === 'all' ? 'bg-blue-600 text-white shadow-md shadow-blue-500/25 -translate-y-0.5' : 'bg-white/80 backdrop-blur-md text-slate-700 hover:text-blue-600 border border-slate-200 hover:border-blue-300'"
        >
            Semua Toolkit
        </button>

        @foreach($categoriesList as $cat)
            <button 
                @click="activeSkillCategory = '{{ $cat }}'"
                type="button"
                class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200"
                :class="activeSkillCategory === '{{ $cat }}' ? 'bg-blue-600 text-white shadow-md shadow-blue-500/25 -translate-y-0.5' : 'bg-white/80 backdrop-blur-md text-slate-700 hover:text-blue-600 border border-slate-200 hover:border-blue-300'"
            >
                {{ $cat }}
            </button>
        @endforeach
    </div>

    <!-- Skills Bento Grid with Reactive Filtering & Spotlight Hover -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 items-stretch">
        @if($groupedSkills->isNotEmpty())
            @foreach($groupedSkills as $categoryName => $catSkills)
                <div 
                    x-show="activeSkillCategory === 'all' || activeSkillCategory === '{{ $categoryName }}'"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="h-full"
                >
                    @include('guest.features.skills.skill-card', [
                        'category' => $categoryName,
                        'skills' => $catSkills,
                    ])
                </div>
            @endforeach
        @else
            @foreach($defaultCategories as $categoryName => $catSkillsList)
                <div 
                    x-show="activeSkillCategory === 'all' || activeSkillCategory === '{{ $categoryName }}'"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="h-full"
                >
                    @include('guest.features.skills.skill-card', [
                        'category' => $categoryName,
                        'skills' => $catSkillsList,
                    ])
                </div>
            @endforeach
        @endif
    </div>
</section>
