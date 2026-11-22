@extends('layouts.guest')

@section('content')
    <div class="space-y-12 md:space-y-20">
        <!-- Hero Section (Interactive Landing Page Entry) -->
        @include('sections.hero.index')

        <!-- About Narrative Section -->
        <div class="reveal-on-scroll">
            @include('sections.about.index')
        </div>

        <!-- Skills Engineering Arsenal Section -->
        <div class="reveal-on-scroll">
            @include('sections.skills.index')
        </div>

        <!-- Featured Projects Showcase Section -->
        <div class="reveal-on-scroll">
            @include('sections.projects.index')
        </div>

        <!-- Journey & Academic Milestones Section -->
        <div class="reveal-on-scroll">
            @include('sections.journey.index')
        </div>

        <!-- Verified Certificates Section -->
        <div class="reveal-on-scroll">
            @include('sections.certificates.index')
        </div>

        <!-- Sentra Bisnis, Katalog Produk & Berkas Karir Section -->
        <div class="reveal-on-scroll" id="business-hub">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-2 text-center">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/80 backdrop-blur-xl border border-blue-200/80 text-blue-700 text-xs font-mono font-semibold shadow-sm mb-3">
                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                    <span>COMMERCE & PROFESSIONAL REPOSITORY</span>
                </div>
                <h2 class="font-display font-extrabold text-3xl sm:text-5xl text-slate-900 tracking-tight leading-tight">
                    Sentra Bisnis, Jasa Klien & <span class="blue-gradient-text">Arsip Karir</span>.
                </h2>
                <p class="text-slate-600 mt-3 text-base sm:text-lg max-w-2xl mx-auto leading-relaxed font-normal">
                    Eksplorasi folder kaca interaktif di bawah untuk memesan lini apparel MAKSUNIT, konsultasi pengembangan web & UI/UX, serta akses unduhan berkas kredensial resmi.
                </p>
            </div>
            <div id="portfolio-folders-root" data-projects='@json($projects)' data-profile='@json($profile)'></div>
        </div>

        <!-- Contact & Discussion Section -->
        <div class="reveal-on-scroll">
            @include('sections.contact.index')
        </div>
    </div>
@endsection
