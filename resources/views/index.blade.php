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

        <!-- Sentra Bisnis, Jasa Klien & Arsip Karir Section -->
        <div class="reveal-on-scroll">
            @include('sections.archive.index')
        </div>

        <!-- Contact & Discussion Section -->
        <div class="reveal-on-scroll">
            @include('sections.contact.index')
        </div>
    </div>
@endsection
