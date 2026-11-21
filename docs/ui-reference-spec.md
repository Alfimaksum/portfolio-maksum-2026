# Spesifikasi Desain Antarmuka (UI/UX Reference Specification)
**Proyek:** Portofolio Profesional Achmad Alfi Maksum  
**Framework:** Laravel 13 + Tailwind CSS v4 + Alpine.js  
**Estetika Visual:** High-End Agency "White & Blue" Glassmorphism dengan Asymmetric Bento Box Grid  

Dokumen ini disusun menggunakan skill `frontend-ui-reverse-engineer` sebagai acuan spesifikasi desain resmi dalam pengembangan seluruh komponen antarmuka proyek.

---

## 1. Ekstraksi Token Desain

### A. Palet Warna (Color System)
| Token / Peran | Kode HEX / Class Tailwind | Kegunaan & Deskripsi |
| :--- | :--- | :--- |
| **Latar Belakang (Base Background)** | `#f8fafc` (`bg-slate-50`) | Latar utama halaman kanvas terang, bersih, dan modern |
| **Pola Grid Teknis (Technical Grid)** | `rgba(37, 99, 235, 0.04)` (`bg-grid-pattern`) | Pola garis grid 40px × 40px untuk nuansa *engineering precision* |
| **Permukaan Kaca (Glass Surface)** | `rgba(255, 255, 255, 0.72 - 0.85)` (`bg-white/75` s.d. `bg-white/90`) | Panel kartu Bento buram dengan `backdrop-blur-2xl` |
| **Border Kaca (Glass Border)** | `rgba(255, 255, 255, 0.85 - 0.95)` (`border-white/90`) | Garis tepi kartu semi-transparan untuk efek kedalaman dimensional |
| **Aksen Primer (Brand Blue)** | `#2563eb` (`blue-600` / `brand-600`) | Aksen utama tombol CTA, tautan aktif, dan penanda fokus |
| **Gradient Primer (Blue Gradient)** | `linear-gradient(135deg, #1d4ed8 0%, #2563eb 50%, #3b82f6 100%)` | Teks headline bergradasi (`blue-gradient-text`) dan elemen sorotan |
| **Aksen Sekunder (Sky & Indigo)** | `#38bdf8` (`sky-400`), `#6366f1` (`indigo-500`) | Gradasi orb ornamen mengambang di latar belakang |
| **Aksen Status Aktif (Emerald)** | `#10b981` (`emerald-500`) | Indikator *pulsing badge* status ketersediaan kerja (*Available for Hire*) |
| **Teks Utama (Text Heading)** | `#0f172a` (`text-slate-900`) | Tipografi judul tebal dengan kontras tinggi |
| **Teks Badan (Text Body)** | `#334155` (`text-slate-700`) / `#475569` (`text-slate-600`) | Teks paragraf, deskripsi narasi, dan rincian teknis |
| **Teks Monospace (Tech Meta)** | `#64748b` (`text-slate-500`) | Label tag teknologi, nomor indeks bento (`#01`, `#02`), dan rentang tahun |

---

### B. Tipografi (Typography)
- **Primary Body Font:** `Plus Jakarta Sans`, sans-serif (Google Fonts)
  - Bobot huruf: 300 (Light), 400 (Regular), 500 (Medium), 600 (Semi-bold), 700 (Bold), 800 (Extra-bold)
- **Display Heading Font:** `Space Grotesk`, sans-serif
  - Digunakan pada inisial avatar logo, headline utama editorial, dan angka statistik
- **Technical Monospace Font:** `font-mono` (ui-monospace, SFMono-Regular, Menlo, Monaco)
  - Digunakan pada badge pill kategori, tag stack, tanggal perjalanan, dan counter statistik

#### Skala Ukuran Tipografi
- **Hero Title:** `text-4xl sm:text-6xl lg:text-7xl` | `font-extrabold` | `tracking-tight leading-[1.08]`
- **Section Heading:** `text-3xl sm:text-5xl` | `font-extrabold` | `tracking-tight`
- **Card Title / Bento Headline:** `text-xl sm:text-2xl lg:text-3xl` | `font-bold`
- **Body Regular:** `text-sm sm:text-base` | `text-slate-600` | `leading-relaxed`
- **Badge & Meta Label:** `text-xs` | `font-mono font-semibold uppercase tracking-wider`

---

### C. Layout, Grid & Spacing
- **Container Lebar:** `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8`
- **Asymmetric Bento Grid:**
  - Grid 12 kolom (`grid-cols-1 lg:grid-cols-12 gap-8`)
  - Ritme layout dinamis berselang-seling: Baris pertama `col-span-7` + `col-span-5`, baris kedua `col-span-5` + `col-span-7`
- **Jarak Antar-Seksi (Section Spacing):** `py-20` hingga `py-28`
- **Radius Sudut (Border Radius):**
  - Kartu Bento / Modul Utama: `rounded-[2.5rem]` (40px)
  - Kartu Keahlian / Konten Sub-seksi: `rounded-3xl` (24px)
  - Input Form & Item Interaktif: `rounded-2xl` (16px)
  - Tombol Aksi, Filter Tabs, & Badges: `rounded-full` (9999px pill)
- **Bayangan (Drop Shadow):**
  - `shadow-2xl shadow-blue-500/10` untuk kedalaman lembut tanpa kesan gelap kotor
  - `shadow-md shadow-blue-500/25` untuk tombol aktif dan penanda hover

---

### D. Interaksi & Efek Visual Mikro (Micro-Interactions)
1. **High-End Glassmorphism**:
   - `backdrop-blur-2xl bg-white/80 border border-white/90` menghasilkan efek kaca tebal tembus pandang yang elegan di atas background terang.
2. **Ambient Floating Glow Orbs**:
   - 3 bola pendar ornamen di latar belakang dengan animasi CSS keyframes murni (`orbFloatA`, `orbFloatB`, `orbFloatC`) yang berputar dan melayang halus tanpa membebani thread GPU.
3. **Global Scroll Reveal (IntersectionObserver)**:
   - Efek kemunculan setiap section (`.reveal-on-scroll.is-revealed`) dengan kurva animasi `cubic-bezier(0.16, 1, 0.3, 1)` dan transisi `opacity-0 translate-y-7` menjadi `opacity-100 translate-y-0`.
4. **Dynamic Role Switcher (Typewriter Simulation)**:
   - Simulasi pergantian teks otomatis pada headline Hero (`Frontend Programmer` ↔ `UI/UX Engineer` ↔ `Visual & Brand Designer`) didukung Alpine.js.
5. **Interactive 3D Card Tilt**:
   - Kartu profil Hero merespons posisi kursor pengguna (`@mousemove`) dengan transformasi rotasi 3D dinamis (`rotateX`, `rotateY`) dan efek kilau radial.
6. **Cursor-Following Spotlight Sheen**:
   - Kartu keahlian (`skills/skill-card.blade.php`) memancarkan kilau putih lembut tepat di titik koordinat pointer mouse.
7. **Real-Time Category Filtering**:
   - Tab filter Alpine.js (`Semua Karya`, `Web & Mobile`, `UI/UX Design`, `Graphic & Apparel`) menyaring kartu proyek secara instan dengan animasi `scale` dan `fade`.
8. **Lightbox Modal & Multi-Image Gallery Carousel**:
   - Modal detail proyek menampilkan foto galeri resolusi penuh, indikator indeks aktif, dan tombol penutup cepat (`Esc` atau tombol silang).
9. **Floating Quick-Action Dock**:
   - Menu aksi mengambang di pojok kanan bawah dengan tautan cepat ke Beranda, Portofolio, Kontak, dan tombol *Back-to-Top* otomatis saat scroll melewati 300px.

---

## 2. Pedoman Implementasi Komponen
1. **Blade Views**:
   - Seluruh markup antarmuka publik berada di dalam `resources/views/guest/features/` dan `resources/views/guest/layouts/`.
   - Gunakan sintaks Laravel 13 yang mutakhir: direktif `@session` untuk notifikasi pesan, direktif `@use` untuk impor class, dan helper `Js::from(...)` untuk transfer data Eloquent ke state Alpine.js.
2. **Tailwind CSS v4 Configuration**:
   - Konfigurasi desain dilakukan secara CSS-first di `resources/css/app.css` menggunakan direktif `@theme` dan `@source`.
   - Gunakan utilitas linear gradient resmi v4 (`bg-linear-to-r`, `bg-linear-to-br`, `bg-linear-to-bl`, `bg-linear-to-tr`).
3. **State & Reaktivitas Alpine.js**:
   - Seluruh logika interaksi UI (filter, tabs, modal lightbox, dynamic typewriter) dikelola secara deklaratif tanpa ketergantungan JavaScript pihak ketiga yang berat.

