@props([
    'label' => 'Folder',
    'meta' => '3 Berkas',
    'art' => 'ember',
    'files' => [],
    'width' => 320,
])

@php
    $uid = 'gf_' . substr(md5($label . $art), 0, 8);

    // Preset gradien seni cair untuk panel belakang dan thumbnail berkas
    $artGradients = [
        'aurora' => 'linear-gradient(135deg, #f4efe9 0%, #e9c2b8 20%, #c2433f 45%, #22395e 75%, #6f97c2 100%)',
        'ember' => 'linear-gradient(135deg, #16252c 0%, #3d5f68 25%, #a3201a 60%, #ef4a2b 85%, #ff8a5c 100%)',
        'dusk' => 'linear-gradient(135deg, #120c18 0%, #3e2850 30%, #8f6c9c 60%, #b3502f 85%, #fbe7d2 100%)',
        'glacier' => 'linear-gradient(135deg, #0f172a 0%, #1e3a8a 35%, #0284c7 70%, #38bdf8 100%)',
        'verdant' => 'linear-gradient(135deg, #064e3b 0%, #047857 35%, #10b981 70%, #34d399 100%)',
    ];

    $backArt = $artGradients[$art] ?? $artGradients['ember'];

    $backPath = 'M0 56A22 22 0 0 1 22 34L146 34C170 34 172 0 198 0L318 0A22 22 0 0 1 340 22L340 250A22 22 0 0 1 318 272L22 272A22 22 0 0 1 0 250Z';
    $frontPath = 'M0 22A22 22 0 0 1 22 0L118 0C144 0 146 32 172 32L318 32A22 22 0 0 1 340 54L340 176A22 22 0 0 1 318 198L22 198A22 22 0 0 1 0 176Z';
@endphp

<div
    x-data="{
        open: false,
        isHovered: false,
        activeCard: null,
        toggle() { this.open = !this.open; }
    }"
    @mouseenter="isHovered = true"
    @mouseleave="isHovered = false; activeCard = null"
    @click="toggle()"
    @keydown.enter.prevent="toggle()"
    @keydown.space.prevent="toggle()"
    role="button"
    tabindex="0"
    :aria-expanded="open"
    class="gf-root relative isolate w-full max-w-[340px] h-[310px] cursor-pointer select-none outline-none [-webkit-tap-highlight-color:transparent] focus-visible:rounded-3xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-600 transition-all duration-700 ease-[cubic-bezier(.2,.8,.2,1)]"
    :class="(open || isHovered) ? 'z-30' : 'z-10'"
>
    <!-- SVG Defs untuk ClipPath Vector Akurat -->
    <svg class="sr-only" aria-hidden="true">
        <defs>
            <clipPath id="clip-back-{{ $uid }}">
                <path d="{{ $backPath }}" />
            </clipPath>
            <clipPath id="clip-front-{{ $uid }}">
                <path d="{{ $frontPath }}" />
            </clipPath>
        </defs>
    </svg>

    <!-- Ambient Shadow Aura -->
    <div
        class="pointer-events-none absolute left-[10%] right-[10%] bottom-4 -z-10 h-[100px] rounded-full blur-2xl transition-all duration-500"
        :class="open ? 'opacity-70 scale-110 bg-blue-500/25' : (isHovered ? 'opacity-50 scale-105 bg-blue-400/20' : 'opacity-25 bg-slate-400/15')"
    ></div>

    <!-- Back Panel Folder -->
    <div
        class="absolute left-0 top-0 w-[340px] h-[272px] rounded-[22px] overflow-hidden shadow-lg shadow-blue-900/5 transition-transform duration-700 ease-[cubic-bezier(.2,.8,.2,1)]"
        style="clip-path: url(#clip-back-{{ $uid }}); -webkit-clip-path: url(#clip-back-{{ $uid }});"
        :style="open ? 'transform: translateY(-8px);' : (isHovered ? 'transform: translateY(-4px);' : 'none')"
    >
        <!-- Generated Liquid Surface Artwork Background -->
        <div
            class="absolute inset-0 w-full h-full opacity-90 transition-all duration-700"
            style="background: {{ $backArt }}; filter: saturate(1.15) contrast(1.05);"
        ></div>

        <!-- Glossy Specular Surface Layer -->
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-white/25 via-transparent to-black/20"></div>

        <!-- Back Edge Vector Rim -->
        <svg class="pointer-events-none absolute inset-0 w-[340px] h-[272px] overflow-visible" aria-hidden="true">
            <path d="{{ $backPath }}" fill="none" stroke="rgba(255, 255, 255, 0.55)" stroke-width="1.5" />
        </svg>
    </div>

    <!-- Middle Layer: File Sheets (Berkas Dokumen) -->
    <div class="absolute inset-0 z-15 pointer-events-none" style="clip-path: inset(-300px -300px 15px -300px);">
        @foreach ($files as $idx => $file)
            @php
                $fileArt = $artGradients[$file['art'] ?? 'aurora'] ?? $artGradients['aurora'];
                $isTargetBlank = !str_starts_with($file['href'] ?? '#', '#');
            @endphp
            <div
                class="absolute left-[34px] top-[96px] w-[272px] h-[184px] rounded-[16px] overflow-hidden shadow-xl shadow-slate-900/20 border border-black/5 bg-white transition-all duration-700 ease-[cubic-bezier(.2,.8,.2,1)]"
                :style="open ? (
                    {{ $idx }} === 0
                        ? (activeCard === 0 ? 'transform: translate(-76px, -114px) rotate(-8deg) scale(1.04); z-index: 28;' : 'transform: translate(-72px, -98px) rotate(-6.5deg); z-index: 22;')
                        : ({{ $idx }} === 1
                            ? (activeCard === 1 ? 'transform: translate(0px, -132px) rotate(0deg) scale(1.04); z-index: 28;' : 'transform: translate(0px, -114px) rotate(0deg); z-index: 24;')
                            : (activeCard === 2 ? 'transform: translate(76px, -114px) rotate(8deg) scale(1.04); z-index: 28;' : 'transform: translate(72px, -98px) rotate(6.5deg); z-index: 22;')
                        )
                ) : (
                    isHovered
                        ? (
                            {{ $idx }} === 0
                                ? 'transform: translate(-10px, -24px) rotate(-2deg); z-index: {{ 10 + $idx }};'
                                : ({{ $idx }} === 1
                                    ? 'transform: translate(0px, -32px) rotate(0deg); z-index: {{ 10 + $idx }};'
                                    : 'transform: translate(10px, -24px) rotate(2deg); z-index: {{ 10 + $idx }};'
                                )
                        )
                        : 'transform: translate(0px, {{ -($idx * 6) }}px) rotate(0deg); z-index: {{ 10 + $idx }};'
                )"
                style="transform-origin: 50% 100%; transition-delay: {{ $idx * 40 }}ms;"
            >
                <a
                    href="{{ $file['href'] ?? '#' }}"
                    @if ($isTargetBlank) target="_blank" rel="noopener noreferrer" @endif
                    @click.stop
                    @mouseenter="activeCard = {{ $idx }}"
                    @mouseleave="activeCard = null"
                    class="block w-full h-full relative cursor-pointer pointer-events-auto group/card"
                >
                    <!-- Art / Texture Background on Sheet Header -->
                    <div
                        class="absolute inset-0 h-full w-full opacity-90 transition-opacity group-hover/card:opacity-100"
                        style="background: {{ $fileArt }};"
                    ></div>

                    <!-- Dark Gradient Overlay for Legibility -->
                    <div class="absolute inset-0 bg-gradient-to-b from-black/65 via-black/30 to-black/80"></div>

                    <!-- File Content -->
                    <div class="relative p-3.5 flex flex-col justify-between h-full text-white">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="text-[12.5px] font-bold tracking-tight text-white group-hover/card:text-blue-200 transition-colors line-clamp-1">
                                    {{ $file['name'] ?? 'Berkas' }}
                                </span>
                                <span class="text-[10px] font-mono px-1.5 py-0.5 rounded-sm bg-white/20 text-white/90 whitespace-nowrap">
                                    Lihat &rarr;
                                </span>
                            </div>
                            <p class="text-[10.5px] font-mono text-white/80 line-clamp-2 leading-relaxed">
                                {{ $file['meta'] ?? '' }}
                            </p>
                        </div>

                        <!-- Card Footer Decorative Bar -->
                        <div class="flex items-center justify-between pt-2 border-t border-white/20 text-[10px] text-white/70">
                            <span class="flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                Dokumen Aktif
                            </span>
                            <span class="font-mono text-[9px] uppercase tracking-wider text-white/90 font-semibold group-hover/card:underline">
                                Buka Link
                            </span>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <!-- Front Glass Pocket Panel (3D Hinge Tilt) -->
    <div
        class="gf-front absolute left-0 top-[74px] w-[340px] h-[198px] z-25 overflow-hidden backdrop-blur-2xl backdrop-saturate-150 transition-all duration-700 ease-[cubic-bezier(.2,.8,.2,1)]"
        style="clip-path: url(#clip-front-{{ $uid }}); -webkit-clip-path: url(#clip-front-{{ $uid }}); transform-origin: 50% 100%;"
        :style="open
            ? 'transform: perspective(760px) rotateX(-24deg);'
            : (isHovered ? 'transform: perspective(760px) rotateX(-12deg);' : 'transform: perspective(760px) rotateX(0deg);')"
    >
        <!-- Frosted Glass Tint Material -->
        <div class="absolute inset-0 bg-gradient-to-b from-white/45 via-white/75 to-white/95"></div>

        <!-- Specular Highlight Overlay -->
        <div class="pointer-events-none absolute inset-0 bg-radial from-white/60 via-transparent to-blue-100/20"></div>

        <!-- Front Rim Vector Highlight Stroke -->
        <svg class="pointer-events-none absolute inset-0 w-[340px] h-[198px] overflow-visible" aria-hidden="true">
            <path d="{{ $frontPath }}" fill="none" stroke="rgba(255, 255, 255, 0.9)" stroke-width="2.2" />
        </svg>

        <!-- Folder Front Content & Label -->
        <div class="relative px-5 pt-8 pb-4 flex flex-col justify-between h-full">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                    <span class="text-[11px] font-mono uppercase tracking-wider text-blue-700 font-semibold">
                        {{ $meta }}
                    </span>
                </div>
                <h3 class="font-display font-bold text-lg text-slate-900 tracking-tight leading-snug">
                    {{ $label }}
                </h3>
            </div>

            <!-- Bottom Action Status Indicator -->
            <div class="flex items-center justify-between pt-2 border-t border-slate-200/60">
                <span class="text-xs font-medium text-slate-500 flex items-center gap-1.5">
                    <span class="inline-block transition-transform duration-300" :class="open ? 'rotate-180' : ''">
                        &darr;
                    </span>
                    <span x-text="open ? 'Klik untuk menutup folder' : 'Sentuh / klik untuk membuka'"></span>
                </span>
                <span
                    class="text-[11px] font-semibold px-2.5 py-1 rounded-full border transition-all duration-200"
                    :class="open
                        ? 'bg-blue-600 text-white border-blue-600 shadow-sm'
                        : 'bg-white/80 text-blue-700 border-blue-200 shadow-xs'"
                    x-text="open ? 'Tutup' : 'Buka'"
                ></span>
            </div>
        </div>
    </div>
</div>

