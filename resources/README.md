# Panduan Arsitektur & Struktur Folder `resources/`

Dokumen ini menjelaskan struktur direktori standar industri pada folder `resources/` untuk proyek **Portfolio Achmad Alfi Maksum (Laravel 13 + Tailwind CSS v4 + React 19 + TypeScript)**.

---

## 📁 Gambaran Umum Hirarki Direktori

```text
resources/
├── css/
│   └── app.css                      # Entrypoint styling Tailwind CSS v4 (@theme & design tokens)
├── js/
│   ├── app.js                       # Main frontend script entrypoint
│   ├── bootstrap.tsx                # Registry & hydrator mounting komponen React ke DOM Blade
│   ├── components/
│   │   ├── features/                # Komponen React tingkat fitur/domain (Business Widgets)
│   │   │   ├── portfolio/
│   │   │   │   └── PortfolioFoldersShowcase.tsx
│   │   │   └── skills/
│   │   │       └── SkillsIconFolders.tsx
│   │   └── ui/                      # Komponen React dasar & reusable (UI Primitives)
│   │       ├── glass-folder-cards.tsx
│   │       └── icon-folder.tsx
│   └── types/                       # Definisi antarmuka TypeScript (Data Contracts)
│       ├── index.ts
│       └── portfolio.ts             # Interface Project, Skill, Profile, Experience, Certificate
└── views/
    ├── index.blade.php              # Halaman utama (Landing Page Entrypoint)
    ├── layouts/                     # Master layout & kerangka halaman
    │   ├── guest.blade.php          # Layout utama pengunjung (Head, Body, SEO, Ambient Orbs)
    │   └── partials/                # Potongan antarmuka global layout
    │       ├── navbar.blade.php     # Floating Pill Capsule Navbar (Glassmorphic)
    │       └── footer.blade.php     # Footer penutup portofolio
    ├── sections/                    # Modul section halaman portofolio (Domain Sections)
    │   ├── hero/                    # Hero section, monogram watermark, & status ketersediaan
    │   ├── about/                   # Profil naratif & bento stats counter
    │   ├── skills/                  # Etalase keahlian & ikon interaktif (React wrapper)
    │   ├── projects/                # Proyek unggulan (Spotlight) & Bento Grid filterable
    │   ├── journey/                 # Timeline perjalanan pendidikan & organisasi (Tab filters)
    │   ├── certificates/            # Sertifikasi & lisensi profesional
    │   └── contact/                 # Formulir kontak & kanal direct message
    └── components/                  # Komponen Blade reusable
        ├── ui/                      # Komponen atomik Blade standar (badge, button)
        ├── badges/                  # Legacy wrapper (kompatibilitas)
        └── buttons/                 # Legacy wrapper (kompatibilitas)
```

---

## 1. Direktori `resources/views/` (Blade Templates)

### A. `layouts/` & `layouts/partials/`
- **`layouts/guest.blade.php`**: Master layout HTML5. Mengelola metadata SEO, Google Fonts (*Plus Jakarta Sans* & *Space Grotesk*), asset bundler `@vite`, skrip Alpine.js, ambient animated glow orbs, dan Intersection Observer untuk animasi scroll.
- **`layouts/partials/navbar.blade.php`**: Navigasi kapsul melayang (*Floating Pill Navbar*) dengan efek *Glassmorphism*. Dilengkapi animasi menyusut menjadi ikon monogram saat di-scroll dan melebar kembali saat di-hover/disentuh.
- **`layouts/partials/footer.blade.php`**: Komponen footer portofolio lengkap dengan copyright, tautan cepat, dan identitas pengembang.

### B. `sections/` (Modul Konten Portofolio)
Setiap section portofolio dipisahkan ke dalam foldernya masing-masing:
1. **`hero/`**: Halaman pembuka dengan tipografi editorial raksasa, badge availability, dan call-to-action utama.
2. **`about/`**: Filosofi rekayasa dan modul `stats-counter.blade.php` (Bento metrics).
3. **`skills/`**: Kontainer `<div id="skills-icon-folders-root">` yang dihidrasi oleh komponen React `SkillsIconFolders`.
4. **`projects/`**: Berisi `spotlight.blade.php` (proyek unggulan utama) dan `project-card.blade.php` (kartu proyek asimetris).
5. **`journey/`**: Berisi `phase-tab.blade.php` (pills tab filter Alpine.js) dan timeline vertikal rekam jejak.
6. **`certificates/`**: Etalase lisensi keahlian dan sertifikat yang dapat diverifikasi.
7. **`contact/`**: Berisi `form.blade.php` (formulir pengiriman pesan aman dengan proteksi CSRF) dan `social-info.blade.php` (kanal kontak langsung).

### C. `components/ui/`
Menyimpan komponen atomik Blade untuk konsistensi UI:
- **`badge.blade.php`**: Tag kapsul pill status/teknologi.
- **`button.blade.php`**: Tombol aksi primer/sekunder dengan elevasi dan shadow modern.

---

## 2. Direktori `resources/js/` (React + TypeScript)

### A. `bootstrap.tsx`
Berfungsi sebagai **Component Registry & DOM Hydrator**. File ini mendeteksi keberadaan elemen root di Blade (seperti `#portfolio-folders-root` dan `#skills-icon-folders-root`), mem-parse atribut `data-*` JSON dari Laravel, dan me-mount React Root secara aman dengan fallback data.

### B. `components/ui/`
Komponen visual murni (*headless / presentational UI*):
- **`glass-folder-cards.tsx`**: Folder kaca 3D interaktif berkonsep *tone="light"* untuk arsip bisnis dan katalog karya.
- **`icon-folder.tsx`**: Folder aplikasi dengan animasi ikon menyembul saat hover, tag skill, dan deretan mini-ikon.

### C. `components/features/`
Komponen tingkat bisnis/fitur yang menghubungkan data Laravel dengan interaksi pengguna:
- **`portfolio/PortfolioFoldersShowcase.tsx`**: Sentra bisnis & etalase berkas profesional (Katalog Apparel, Jasa Freelance Web/Mobile, Berkas Karir).
- **`skills/SkillsIconFolders.tsx`**: Etalase toolkit teknologi interaktif yang terkelompok berdasarkan kategori (Web Dev, Mobile Dev, UI/UX, Data, Jaringan, Soft Skills).

### D. `types/`
Kontrak tipe data TypeScript (`portfolio.ts`) yang memetakan model Eloquent Laravel (`Project`, `Skill`, `Profile`, `Experience`, `Certificate`) untuk mencegah error `any` dan memastikan *type-safety* saat kompilasi.

---

## 3. Direktori `resources/css/` (Tailwind CSS v4)

- **`app.css`**: Dikonfigurasi dengan Tailwind CSS v4 menggunakan `@theme`.
- Berisi variabel semantik:
  - `--color-background`: `#f8fafc` (Slate 50)
  - `--color-foreground`: `#0f172a` (Slate 900)
  - `--color-brand-50` hingga `--color-brand-900`: Palet biru modern (*White & Blue Theme*).

---

## 🛠️ Panduan Menambah Fitur Baru

1. **Menambah Section Baru pada Halaman Depan**:
   - Buat folder di `resources/views/sections/[nama-fitur]/index.blade.php`.
   - Sertakan ke dalam `resources/views/index.blade.php` menggunakan `@include('sections.[nama-fitur].index')`.
2. **Menambah Komponen Interaktif React Baru**:
   - Buat komponen di `resources/js/components/features/[nama-fitur]/[NamaKomponen].tsx`.
   - Daftarkan fungsi mounting di `resources/js/bootstrap.ts`.
   - Pasang tag penampung `<div id="[nama-fitur]-root" data-*="..."></div>` pada Blade.
   - Jalankan `npm run build` untuk mengompilasi bundel Vite.
