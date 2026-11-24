@php
    $whatsappNumber = '6285852377736';

    // 1. Folder 1: Katalog Apparel MAKSUNIT (Komersial & Pemesanan Baju)
    $apparelFiles = [
        [
            'name' => 'Work Jacket TI (Batch 1)',
            'meta' => 'American Drill & Bordir Emas • Pre-Order',
            'art' => 'ember',
            'href' => "https://wa.me/{$whatsappNumber}?text=Halo%20Alfi,%20saya%20tertarik%20dengan%20Work%20Jacket%20TI%20MAKSUNIT",
        ],
        [
            'name' => 'Workshirt SIB & Tek. Kimia',
            'meta' => 'Kemeja Bordir Kustom Komunitas Kampus',
            'art' => 'dusk',
            'href' => "https://wa.me/{$whatsappNumber}?text=Halo%20Alfi,%20saya%20ingin%20konsultasi%20pembuatan%20Workshirt%20Kustom%20MAKSUNIT",
        ],
        [
            'name' => 'Kaos Ranting Wonosari',
            'meta' => 'Cotton Combed 30s & Sablon Plastisol',
            'art' => 'verdant',
            'href' => "https://wa.me/{$whatsappNumber}?text=Halo%20Alfi,%20saya%20tertarik%20dengan%20Kaos%20Ranting%20Wonosari%20MAKSUNIT",
        ],
    ];

    // 2. Folder 2: Jasa & Rate Card Freelance (Konsultasi Layanan Klien)
    $freelanceFiles = [
        [
            'name' => 'Web & Landing Page Laravel',
            'meta' => 'TALL Stack, Full-Stack, Cepat & Responsif',
            'art' => 'glacier',
            'href' => "https://wa.me/{$whatsappNumber}?text=Halo%20Alfi,%20saya%20ingin%20konsultasi%20proyek%20Website/Landing%20Page%20Laravel",
        ],
        [
            'name' => 'UI/UX Design & Audit Figma',
            'meta' => 'Design System, Wireframe & SUS Usability',
            'art' => 'aurora',
            'href' => "https://wa.me/{$whatsappNumber}?text=Halo%20Alfi,%20saya%20ingin%20konsultasi%20desain%20UI/UX%20dan%20Audit%20Figma",
        ],
        [
            'name' => 'Graphic & Apparel Branding',
            'meta' => 'Desain Poster, Identitas Merek & Merchandise',
            'art' => 'ember',
            'href' => "https://wa.me/{$whatsappNumber}?text=Halo%20Alfi,%20saya%20ingin%20konsultasi%20jasa%20Desain%20Grafis%20dan%20Apparel%20Branding",
        ],
    ];

    // 3. Folder 3: Berkas HRD & Riset UX (Kredensial Profesional & Rekrutmen)
    $cvHref = !empty($profile->cv_file_path)
        ? asset('storage/' . $profile->cv_file_path)
        : "https://wa.me/{$whatsappNumber}?text=Halo%20Alfi,%20saya%20HRD/Rekruter,%20bolehkah%20saya%20meminta%20berkas%20Curriculum%20Vitae%20(CV)%20terbaru?";

    $hrdFiles = [
        [
            'name' => 'Curriculum Vitae (PDF)',
            'meta' => 'Profil Karir, Pengalaman & Kontak Terkini',
            'art' => 'glacier',
            'href' => $cvHref,
        ],
        [
            'name' => 'Dokumen Riset SUS SIAKAD',
            'meta' => 'Studi Kasus Usability Polinema (N=30)',
            'art' => 'aurora',
            'href' => "https://wa.me/{$whatsappNumber}?text=Halo%20Alfi,%20saya%20tertarik%20membaca/meninjau%20Dokumen%20Lengkap%20Riset%20SUS%20SIAKAD%20Polinema",
        ],
        [
            'name' => 'Sertifikat PKL & HMTI',
            'meta' => 'Arsip Pengalaman & Sertifikasi Industri',
            'art' => 'dusk',
            'href' => '#certificates',
        ],
    ];
@endphp

<section id="business-hub" class="relative w-full py-20 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto overflow-hidden">
    <!-- Background Decorative Mesh & Glow -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[48rem] h-[28rem] bg-gradient-to-r from-blue-300/15 via-indigo-200/15 to-sky-300/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

    <!-- Header Section (Commercial & Career Purpose) -->
    <div class="text-center max-w-3xl mx-auto mb-16">
        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/80 backdrop-blur-md border border-blue-200 text-blue-700 font-mono text-xs uppercase tracking-wider font-semibold mb-4 shadow-xs">
            <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span>
            <span>Sentra Bisnis, Katalog Apparel & Berkas Karir</span>
        </div>
        <h2 class="font-display font-extrabold text-3xl sm:text-5xl text-slate-900 tracking-tight leading-tight">
            Sentra Bisnis & <span class="blue-gradient-text">Arsip Profesional</span>
        </h2>
        <p class="text-slate-600 mt-4 text-base sm:text-lg leading-relaxed">
            Sentuh dan bentangkan map kaca untuk mengakses katalog pakaian MAKSUNIT, paket konsultasi freelance (Web, UI/UX, Graphic Design) langsung ke WhatsApp, serta berkas kredensial resmi untuk keperluan rekrutmen.
        </p>
    </div>

    <!-- 3 Glass Folder Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 lg:gap-8 justify-items-center items-end max-w-6xl mx-auto pt-6">
        <!-- Folder 1: Apparel Catalog -->
        <div class="flex flex-col items-center w-full">
            <x-ui.glass-folder
                label="Katalog Apparel MAKSUNIT"
                meta="3 Lini Apparel • Order via WA/IG"
                art="ember"
                :files="$apparelFiles"
            />
        </div>

        <!-- Folder 2: Freelance Services -->
        <div class="flex flex-col items-center w-full">
            <x-ui.glass-folder
                label="Jasa & Rate Card Freelance"
                meta="3 Layanan Jasa • Direct WA"
                art="glacier"
                :files="$freelanceFiles"
            />
        </div>

        <!-- Folder 3: HRD & Usability Documents -->
        <div class="flex flex-col items-center w-full">
            <x-ui.glass-folder
                label="Berkas HRD & Riset UX"
                meta="3 Dokumen Resmi • Download & Akses"
                art="dusk"
                :files="$hrdFiles"
            />
        </div>
    </div>
</section>

