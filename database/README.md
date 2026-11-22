# Panduan Arsitektur & Struktur Folder `database/`

Direktori `database/` mengelola seluruh siklus hidup skema database (*database lifecycle*), migrasi tabel, seeder data awal, dan factory untuk pengujian pada aplikasi **Portfolio Achmad Alfi Maksum**.

---

## 📁 Gambaran Hirarki Direktori

```text
database/
├── factories/                       # Blueprint pembuatan data tiruan untuk testing
│   └── UserFactory.php              # Factory model User untuk autentikasi
├── migrations/                      # Riwayat migrasi skema tabel database
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 0001_01_01_000001_create_cache_table.php
│   ├── 0001_01_01_000002_create_jobs_table.php
│   ├── 2026_11_08_042355_create_profiles_table.php
│   ├── 2026_11_08_042356_create_skills_table.php
│   ├── 2026_11_08_042357_create_projects_table.php
│   ├── 2026_11_08_042359_create_experiences_table.php
│   ├── 2026_11_08_042400_create_certificates_table.php
│   ├── 2026_11_08_042402_create_messages_table.php
│   └── 2026_11_09_072703_add_gallery_to_projects_table.php
├── seeders/                         # Injeksi data realistis & spesifik portofolio
│   ├── DatabaseSeeder.php           # Entry point utama perintah artisan db:seed
│   └── PortfolioDataSeeder.php      # Seeder komprehensif profil, karya, toolkit, & riwayat
└── database.sqlite                  # File database SQLite lokal (default development)
```

---

## 1. Skema Tabel & Migrasi (`database/migrations/`)

Berikut adalah struktur tabel inti yang mendasari portofolio ini:

### A. Tabel `profiles`
Menyimpan data identitas tunggal pengembang:
- `name` (string): Nama lengkap pengembang.
- `headline` (string): Spesialisasi keahlian (contoh: *Frontend Programmer, UI/UX Engineer & Desainer Grafis*).
- `about_me` (text): Narasi filosofi rekayasa dan latar belakang akademik D-IV SIB Polinema.
- `email`, `phone`, `location` (string): Informasi kontak langsung.
- `avatar_url`, `resume_url` (string, nullable): Foto profil dan berkas resume/CV.
- `github_url`, `linkedin_url`, `instagram_url` (string, nullable): Tautan jejaring profesional.

### B. Tabel `projects` & Kolom `gallery`
Menyimpan katalog karya dan proyek rekayasa perangkat lunak:
- `title` & `slug` (string): Judul proyek dan URL ramah SEO.
- `category` (string): Pengelompokan (*Web & Mobile*, *UI/UX Design*, *Graphic & Apparel*).
- `summary` & `description` (text): Deskripsi ringkas kartu dan narasi lengkap pada modal lightbox.
- `tech_stack` (json): Daftar teknologi yang digunakan (contoh: `["Laravel 13", "Flutter", "PostgreSQL"]`).
- `image_path` (string, nullable): Gambar cover utama proyek.
- `gallery` (json, nullable): Kumpulan tangkapan layar antarmuka proyek untuk galeri modal.
- `repository_url` & `live_preview_url` (string, nullable): Tautan GitHub & live demo.
- `is_featured` (boolean): Menandai proyek spotlight unggulan.
- `order_column` (integer): Urutan prioritas penayangan kartu.

### C. Tabel `skills`
Menyimpan keahlian teknis yang dipisahkan secara spesifik:
- `name` (string): Nama tool atau framework (contoh: *Laravel 13*, *Flutter*, *Figma*, *PostgreSQL*).
- `category` (string): Kategori keahlian (*Web Development*, *Mobile Development*, *UI/UX & Desain*, *Database & Data*, *Jaringan*, *Soft Skills*).
- `proficiency_level` (string/integer): Tingkat kemahiran teknis.
- `icon` (string, nullable): Identifier icon SVG (Simple Icons / Lucide).
- `order_column` (integer): Urutan badge pada folder kaca interaktif.

### D. Tabel `experiences`
Menyimpan riwayat akademik dan kepemimpinan:
- `role` (string): Posisi/peran (contoh: *Mahasiswa D-IV Sistem Informasi Bisnis*, *Staff Departemen Kominfo HMTI*).
- `organization` (string): Lembaga (contoh: *Politeknik Negeri Malang*, *SMK Telkom Malang*).
- `type` (string): *Pendidikan Formal* atau *Organisasi Mahasiswa*.
- `phase` (string): Tag fase untuk tab filter Alpine.js.
- `start_date` & `end_date` (date): Periode keaktifan.
- `description` (text): Pencapaian dan tanggung jawab utama.

### E. Tabel `certificates`
Menyimpan kredensial berlisensi:
- `title` (string): Nama sertifikasi.
- `issuer` (string): Lembaga penerbit (contoh: *Dicoding Indonesia*, *Cisco Networking Academy*).
- `issue_date` (date): Tanggal perolehan.
- `credential_url` & `credential_id` (string, nullable): URL verifikasi dan nomor lisensi resmi.

### F. Tabel `messages`
Menampung formulir kontak dari pengunjung:
- `name`, `email`, `subject`, `body`: Isi pesan pengunjung.
- `is_read` (boolean): Status apakah pesan sudah dibaca di Filament Admin.

---

## 2. Seeder (`database/seeders/`)

- **`DatabaseSeeder.php`**: Memanggil akun default admin Filament dan menjalankan `PortfolioDataSeeder`.
- **`PortfolioDataSeeder.php`**: Mengisi database dengan data lengkap portofolio Achmad Alfi Maksum, meliputi:
  1. Data akun admin untuk login ke `/admin`.
  2. Profil personal, kontak, dan tautan sosial.
  3. 7 karya proyek nyata (FitCore, Simple POS, LapangKu, SIAKAD UI/UX, MAKSUNIT Apparel, dll).
  4. 20+ keahlian teknis terpisah (Web, Mobile, UI/UX, Data, Jaringan, Soft Skills).
  5. Rekam jejak studi di SMK Telkom, Polinema, dan kepengurusan HMTI.
  6. Sertifikasi kompetensi resmi.

---

## ⚙️ Perintah Artisan Esensial

```bash
# Menjalankan migrasi database
php artisan migrate

# Mereset database dan mengisinya dengan data seeder awal
php artisan migrate:fresh --seed

# Menjalankan seeder portofolio secara spesifik
php artisan db:seed --class=PortfolioDataSeeder
```

