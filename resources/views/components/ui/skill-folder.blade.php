@props([
    'title' => 'Keahlian',
    'skills' => [],
    'spread' => 58,
])

@php
    // Normalisasi skills jika berupa Collection atau array of objects
    $skillNames = collect($skills)->map(function ($item) {
        return is_string($item) ? $item : ($item->name ?? '');
    })->filter()->values()->all();

    // Mapping prioritas fan icons berdasarkan kategori
    $priorityMap = [
        'Web Development' => ['Laravel 13', 'Livewire 3', 'TailwindCSS', 'Alpine.js', 'Filament v3'],
        'Website' => ['Laravel 13', 'Livewire 3', 'TailwindCSS', 'Alpine.js', 'Filament v3'],
        'Mobile Development' => ['Flutter', 'Dart', 'Kotlin'],
        'Mobile' => ['Flutter', 'Dart', 'Kotlin'],
        'Mobile App' => ['Flutter', 'Dart', 'Kotlin'],
        'UI/UX & Desain' => ['Figma', 'Photoshop', 'CorelDRAW', 'Canva'],
        'Database & Data' => ['PostgreSQL 15', 'MySQL', 'Pentaho (ETL)', 'DBeaver'],
        'Jaringan' => ['MikroTik', 'TCP/IP', 'VLAN', 'Subnetting', 'Fiber Optic (Fusion Splicer)'],
        'Soft Skills' => ['Leadership', 'Koordinasi Tim', 'Problem Solving'],
    ];

    $priorities = $priorityMap[$title] ?? [];
    $fanSkills = [];

    // Ambil skill berprioritas tinggi terlebih dahulu
    foreach ($priorities as $pName) {
        foreach ($skillNames as $sName) {
            if (stripos($sName, $pName) !== false || stripos($pName, $sName) !== false) {
                if (!in_array($sName, $fanSkills)) {
                    $fanSkills[] = $sName;
                    break;
                }
            }
        }
    }

    // Jika slot belum mencapai maksimal 5, tambahkan skill lainnya
    foreach ($skillNames as $sName) {
        if (count($fanSkills) < 5 && !in_array($sName, $fanSkills)) {
            $fanSkills[] = $sName;
        }
    }

    if (empty($fanSkills) && !empty($skillNames)) {
        $fanSkills = array_slice($skillNames, 0, 5);
    }

    $count = count($fanSkills);
    $rotStep = $count > 1 ? 24 / ($count - 1) : 0;
@endphp

<div
    x-data="{
        isOpen: false,
        isHovered: false,
        activeIcon: null,
        toggle() { this.isOpen = !this.isOpen; }
    }"
    @mouseenter="isHovered = true"
    @mouseleave="isHovered = false; activeIcon = null"
    @click="toggle()"
    @keydown.enter.prevent="toggle()"
    @keydown.space.prevent="toggle()"
    role="button"
    tabindex="0"
    :aria-expanded="isOpen"
    class="icon-folder-root relative isolate h-[320px] w-full max-w-[420px] cursor-pointer select-none outline-none [-webkit-tap-highlight-color:transparent] focus-visible:rounded-3xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-600 transition-all duration-700 ease-[cubic-bezier(.2,.8,.2,1)]"
    :class="isHovered || isOpen ? '-translate-y-2 scale-[1.02] z-30' : 'z-10'"
>
    <!-- Ambient Radial Glow Aura -->
    <div
        class="pointer-events-none absolute left-[8%] right-[8%] top-8 -z-10 h-[210px] rounded-full blur-2xl transition-opacity duration-500"
        :class="isHovered || isOpen ? 'opacity-90 bg-gradient-to-r from-blue-400/30 via-indigo-400/25 to-sky-400/30' : 'opacity-40 bg-blue-300/20'"
    ></div>

    <!-- Back Panel (Tab Atas Kanan) -->
    <div
        class="absolute inset-x-0 bottom-0 top-[12px] rounded-[24px] bg-gradient-to-b from-blue-50/95 via-sky-50/80 to-blue-100/70 border border-blue-200/70 shadow-lg shadow-blue-500/5 overflow-hidden transition-all duration-500"
    >
        <!-- Tab folder visual di sisi kanan atas -->
        <div class="absolute top-0 right-0 w-[46%] h-8 bg-blue-100/90 border-b border-l border-blue-200/70 rounded-bl-2xl"></div>

        <!-- Subtle grid watermark pattern -->
        <div class="absolute inset-0 opacity-[0.04] bg-[radial-gradient(#1d4ed8_1px,transparent_1px)] [background-size:12px_12px] pointer-events-none"></div>
    </div>

    <!-- Fanned Out Icons Layer (Sembul ke Atas) -->
    <div class="pointer-events-none absolute inset-0" aria-hidden="true">
        @foreach ($fanSkills as $idx => $fSkill)
            @php
                $centerOffset = $idx - ($count - 1) / 2;
                $arcY = $centerOffset * $centerOffset * 7;
                $rotDeg = $centerOffset * $rotStep;
            @endphp
            <div
                class="absolute left-1/2 top-[38px] -ml-[46px] h-[92px] w-[92px] rounded-[22px] transition-all duration-700 ease-[cubic-bezier(.2,.8,.2,1)]"
                :style="isHovered || isOpen
                    ? 'transform: translate3d({{ $centerOffset * ($spread * 1.16) }}px, {{ $arcY - 6 }}px, 0) rotate({{ $rotDeg * 1.18 }}deg); z-index: ' + (activeIcon === '{{ $fSkill }}' ? 25 : {{ 10 + $idx }})
                    : 'transform: translate3d({{ $centerOffset * $spread }}px, {{ $arcY }}px, 0) rotate({{ $rotDeg }}deg); z-index: {{ 10 + $idx }}'"
                style="transition-delay: {{ $idx * 35 }}ms;"
            >
                <div
                    class="pointer-events-auto relative h-full w-full rounded-[inherit] transition-all duration-300 ease-[cubic-bezier(.2,.8,.2,1)]"
                    @mouseenter="activeIcon = '{{ $fSkill }}'"
                    @mouseleave="activeIcon = null"
                    :style="activeIcon === '{{ $fSkill }}'
                        ? 'transform: translateY(-26px) rotate(-{{ $rotDeg * 1.18 }}deg) scale(1.14); filter: drop-shadow(0 16px 24px rgba(37,99,235,0.3));'
                        : (activeIcon !== null ? 'scale(0.95); opacity: 0.85; filter: saturate(0.8);' : 'none')"
                >
                    <!-- Brand Icon Tile -->
                    <div class="h-full w-full rounded-[inherit] shadow-md shadow-blue-500/10 overflow-hidden ring-1 ring-white/60">
                        <x-ui.skill-icon :name="$fSkill" />
                    </div>

                    <!-- Floating Tooltip Pill on Hover -->
                    <div
                        class="pointer-events-none absolute bottom-full left-1/2 mb-2 -translate-x-1/2 whitespace-nowrap rounded-full border border-slate-200/90 bg-white/95 px-2.5 py-1 text-xs font-semibold text-slate-800 shadow-lg shadow-blue-500/10 backdrop-blur-md transition-all duration-250 ease-out"
                        x-show="activeIcon === '{{ $fSkill }}'"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                        x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                        style="display: none;"
                    >
                        {{ $fSkill }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Front Glass Pocket Panel -->
    <div
        class="absolute inset-x-0 bottom-0 h-[210px] rounded-b-[24px] rounded-tr-[24px] rounded-tl-[8px] overflow-hidden backdrop-blur-2xl backdrop-saturate-150 border border-white/90 shadow-xl shadow-blue-500/8 transition-all duration-500 ease-[cubic-bezier(.2,.8,.2,1)]"
        :class="isHovered || isOpen ? 'translate-y-1.5 bg-gradient-to-b from-white/95 via-white/90 to-blue-50/85' : 'bg-gradient-to-b from-white/92 via-white/85 to-blue-50/75'"
    >
        <!-- Glass Cutout Tab Accent on Left -->
        <div class="absolute top-0 left-0 w-[42%] h-7 bg-white/40 border-b border-r border-blue-100/60 rounded-br-2xl pointer-events-none"></div>

        <!-- Specular Glass Gradient Highlights -->
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-tr from-white/40 via-transparent to-blue-100/20"></div>

        <!-- Folder Title & Badges -->
        <div class="relative px-5 pt-6 pb-2">
            <div class="flex items-center justify-between mb-2">
                <h3 class="m-0 text-xl font-bold tracking-tight text-slate-900 font-display flex items-center gap-2">
                    <span>{{ $title }}</span>
                </h3>
                <span class="text-[11px] font-mono px-2 py-0.5 rounded-full bg-blue-50 border border-blue-100/80 text-blue-700 font-semibold">
                    {{ count($skillNames) }} Alat
                </span>
            </div>

            <!-- Tags List -->
            <div class="flex flex-wrap gap-1.5 max-h-[105px] overflow-hidden pt-1">
                @foreach ($skillNames as $tag)
                    <span
                        class="h-6 whitespace-nowrap rounded-full border px-2.5 py-0.5 text-xs font-mono font-medium leading-5 backdrop-blur-md transition-all duration-200"
                        :class="activeIcon && '{{ strtolower($tag) }}'.includes(activeIcon.toLowerCase())
                            ? 'bg-blue-600 text-white border-blue-600 scale-105 shadow-sm shadow-blue-500/20'
                            : 'bg-white/85 border-slate-200 text-slate-600'"
                    >
                        {{ $tag }}
                    </span>
                @endforeach
            </div>
        </div>

        <!-- Bottom Right Mini-Icons Indicator Pill -->
        <div
            class="absolute bottom-3.5 right-3.5 flex h-[34px] items-center gap-1.5 rounded-full border border-slate-200/80 bg-white/90 px-2 py-1 shadow-sm backdrop-blur-md"
            aria-hidden="true"
        >
            @foreach (array_slice($fanSkills, 0, 4) as $miniSkill)
                <div class="h-5 w-5 rounded-[5px] overflow-hidden shadow-xs ring-1 ring-slate-100 flex items-center justify-center">
                    <x-ui.skill-icon :name="$miniSkill" class="w-full h-full" />
                </div>
            @endforeach
            @if (count($fanSkills) > 4)
                <span class="text-[10px] font-mono font-bold text-slate-500 pl-0.5">
                    +{{ count($fanSkills) - 4 }}
                </span>
            @endif
        </div>
    </div>
</div>

