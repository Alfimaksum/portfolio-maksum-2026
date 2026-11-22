@extends('layouts.guest')

@section('content')
    <div class="space-y-12 md:space-y-20">
        <!-- Hero Feature (Interactive Landing Page Entry) -->
        @include('guest.features.hero.index')

        <!-- About Narrative Feature -->
        <div class="reveal-on-scroll">
            @include('guest.features.about.index')
        </div>

        <!-- Skills Engineering Arsenal Feature -->
        <div class="reveal-on-scroll">
            @include('guest.features.skills.index')
        </div>

        <!-- Featured Projects Showcase Feature -->
        <div class="reveal-on-scroll">
            @include('guest.features.projects.index')
        </div>

        <!-- Journey & Academic Milestones Feature -->
        <div class="reveal-on-scroll">
            @include('guest.features.journey.index')
        </div>

        <!-- Verified Certificates Feature -->
        <div class="reveal-on-scroll">
            @include('guest.features.certificates.index')
        </div>

        <!-- Sentra Bisnis, Katalog Produk & Berkas Karir Feature -->
        <div class="reveal-on-scroll" id="business-hub">
            <div id="portfolio-folders-root" data-projects='@json($projects)' data-profile='@json($profile)'></div>
        </div>

        <!-- Contact & Discussion Feature -->
        <div class="reveal-on-scroll">
            @include('guest.features.contact.index')
        </div>
    </div>
@endsection

