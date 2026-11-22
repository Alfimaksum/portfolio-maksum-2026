# 🌟 Portofolio Profesional & Sentra Bisnis Digital — Achmad Alfi Maksum

> **Platform Portofolio Berstandar Industri & Panel CMS Terintegrasi**  
> Dibangun dengan **Laravel 13**, **Tailwind CSS v4**, **React 19**, **TypeScript**, **Filament v3**, dan **Alpine.js**.

---

## 🚀 Gambaran Proyek

Repositori ini memuat kode sumber situs web portofolio personal dan sentra bisnis digital milik **Achmad Alfi Maksum** (Mahasiswa D-IV Sistem Informasi Bisnis, Politeknik Negeri Malang). Dirancang dengan estetika *White & Blue Glassmorphism*, situs ini menggabungkan performa server-side rendering Laravel dengan interaktivitas micro-interactions React 19 dan Alpine.js.

### Fitur Utama:
1. **Dynamic Glass Pill Navbar**:
   - Berbentuk kapsul melayang (*floating pill*) dengan material kaca buram (*glassmorphic blur*).
   - Animasi otomatis menyusut (*scroll collapse*) menjadi ikon monogram `[ A ]` saat halaman di-scroll ke bawah.
   - Melebar kembali (*spring expand*) dengan kurva fisika halus saat kursor mengarah padanya (*hover*) atau saat disentuh di perangkat mobile.
2. **Sentra Bisnis & Arsip Profesional (React 3D Glass Folders)**:
   - Folder kaca 3D interaktif yang menyajikan 3 lini bisnis nyata:
     - **Folder 1**: *Katalog Apparel MAKSUNIT* (Pemesanan Work Jacket TI Batch 1, Workshirt SIB, Kaos Ranting Wonosari via WhatsApp/Instagram).
     - **Folder 2**: *Jasa & Rate Card Freelance* (Konsultasi Pembuatan Website Laravel & Audit UI/UX Figma).
     - **Folder 3**: *Berkas HRD & Riset UX* (Akses unduhan CV Resmi, Transkrip Akademik, dan Laporan Evaluasi SIAKAD).
3. **Etalase Toolkit Keahlian (React Icon Folders)**:
   - Saku folder aplikasi interaktif dengan animasi logo menyembul keluar saat hover.
   - Dilengkapi logo SVG resmi (*Simple Icons*) dan pemisahan tegas antara keahlian *Web Development*, *Mobile Development*, *UI/UX & Desain*, *Database & Data*, *Jaringan*, serta *Soft Skills*.
4. **Showcase Proyek Asimetris (Bento Grid Layout)**:
   - Menampilkan proyek unggulan (*Spotlight Project*) serta kartu proyek asimetris dinamis.
   - Sistem filter kategori seketika (*real-time filter*) berbasis Alpine.js dan modal lightbox detail proyek beranimasi halus.
5. **Linimasa Perjalanan Akademik & Organisasi**:
   - Tab filter rekam jejak formal di SMK Telkom Malang, D-IV Sistem Informasi Bisnis Polinema, serta kepengurusan HMTI.
6. **Panel Administrasi CMS Penuh (Filament v3)**:
   - Dashboard pengelolaan konten di `/admin` untuk memodifikasi biodata, proyek, keahlian, riwayat, dan membaca pesan kontak tanpa menyentuh kode.

---

## 📁 Peta Arsitektur Direktori Proyek

Seluruh folder utama di dalam proyek ini telah dilengkapi dengan dokumentasi arsitektur spesifik:

```text
portfolio-maksum-project-2026/
├── 📄 README.md                     # Panduan utama proyek (Dokumen ini)
├── 📁 app/                          # Logika bisnis backend, Model Eloquent, & CMS Filament
│   └── 📄 README.md                 # ➔ Buka app/README.md
├── 📁 bootstrap/                    # File inisialisasi framework Laravel
├── 📁 config/                       # File konfigurasi global Laravel
├── 📁 database/                     # Migrasi skema database, data seeders, & factories
│   └── 📄 README.md                 # ➔ Buka database/README.md
├── 📁 docs/                         # Pusat dokumentasi spesifikasi desain UI/UX
│   └── 📄 README.md                 # ➔ Buka docs/README.md
├── 📁 public/                       # Aset publik terkompilasi, gambar, & entrypoint HTTP
├── 📁 resources/                    # Template Blade, styling Tailwind CSS, & komponen React
│   └── 📄 README.md                 # ➔ Buka resources/README.md
├── 📁 routes/                       # Definisi perutean web publik & konsol CLI
│   └── 📄 README.md                 # ➔ Buka routes/README.md
└── 📁 tests/                        # Rangkaian pengujian E2E (Playwright) & PHPUnit
    └── 📄 README.md                 # ➔ Buka tests/README.md
```

---

## 🛠️ Tumpukan Teknologi (*Technology Stack*)

| Layer / Kategori | Teknologi yang Digunakan |
| :--- | :--- |
| **Backend Framework** | Laravel 13 (PHP 8.2+) |
| **Admin Panel / CMS** | Filament v3 (Livewire 3) |
| **Frontend Styling** | Tailwind CSS v4 (`@theme` design tokens) |
| **Interactive Widgets** | React 19, TypeScript, Lucide React, Simple Icons, Framer Motion |
| **Client Scripting** | Alpine.js v3 (dengan Plugin Intersect) |
| **Asset Bundler** | Vite 8 + `@vitejs/plugin-react` |
| **Database Engine** | SQLite (Pengembangan) / PostgreSQL / MySQL |
| **End-to-End Testing** | Playwright (Headless Chromium) |

---

## ⚙️ Panduan Instalasi & Menjalankan Proyek

### 1. Prasyarat Sistem
- **PHP** >= 8.2 (dengan ekstensi `pdo_sqlite`, `curl`, `mbstring`, `fileinfo`)
- **Composer** >= 2.x
- **Node.js** >= 20.x & **NPM** >= 10.x

### 2. Kloning Repositori & Instalasi Dependensi
```bash
# Kloning repositori GitHub
git clone https://github.com/Alfimaksum/portfolio-maksum-2026.git
cd portfolio-maksum-project-2026

# Install dependensi PHP (Composer)
composer install

# Install dependensi JavaScript (NPM)
npm install
```

### 3. Konfigurasi Lingkungan (`.env`)
```bash
# Salin file konfigurasi lingkungan
cp .env.example .env

# Generate Application Key
php artisan key:generate
```

### 4. Migrasi & Seeder Database
```bash
# Buat file database SQLite (jika belum ada)
touch database/database.sqlite

# Jalankan migrasi dan seeder data awal
php artisan migrate:fresh --seed
```

### 5. Kompilasi Aset Frontend & Menjalankan Server
```bash
# Kompilasi aset frontend produksi dengan Vite
npm run build

# Menjalankan server lokal Laravel
php artisan serve
```

Aplikasi sekarang dapat diakses melalui browser di:
- **Halaman Portofolio Publik**: `http://127.0.0.1:8000`
- **Panel Admin Filament**: `http://127.0.0.1:8000/admin`

---

## 🧪 Pengujian Otomatis (*Automated Tests*)

### Menjalankan Pengujian E2E Browser (Playwright)
*Pastikan server `php artisan serve` sedang aktif:*
```bash
# Menguji filter proyek & modal lightbox
node tests/e2e/test_filters.mjs

# Menguji hidrasi komponen React 3D GlassFolder
node tests/e2e/test_react_folders.mjs
```

### Menjalankan Pengujian PHPUnit Backend
```bash
php artisan test
```

---

## 👤 Pengembang

**Achmad Alfi Maksum**  
- **Peran**: Full-Stack Web Developer, UI/UX Specialist & Graphic Designer  
- **Almamater**: D-IV Sistem Informasi Bisnis, Politeknik Negeri Malang  
- **Email**: [alpimaksum788@gmail.com](mailto:alpimaksum788@gmail.com)  
- **GitHub**: [github.com/Alfimaksum](https://github.com/Alfimaksum)  

---

## 📄 Lisensi
Hak Cipta © 2026 Achmad Alfi Maksum. Seluruh hak cipta dilindungi undang-undang.
