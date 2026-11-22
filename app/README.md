# Panduan Arsitektur & Struktur Folder `app/`

Direktori `app/` merupakan inti logika bisnis (*core application layer*) dari proyek **Portfolio Achmad Alfi Maksum (Laravel 13 + Filament v3)**. Seluruh model data Eloquent, controller antarmuka publik, resource CMS administratif, dan penyedia layanan (*service providers*) dikelola di sini.

---

## 📁 Gambaran Hirarki Direktori

```text
app/
├── Filament/                        # Panel Administrasi CMS (Filament v3)
│   └── Resources/                   # Resource CRUD untuk mengelola konten portofolio
│       ├── CertificateResource/     # Pengelolaan sertifikasi, penerbit, lisensi, & kredensial
│       │   └── Pages/               # Create, Edit, List Certificate
│       ├── ExperienceResource/      # Pengelolaan riwayat pendidikan & organisasi (SMK, Polinema, HMTI)
│       │   └── Pages/               # Create, Edit, List Experience
│       ├── MessageResource/         # Kotak masuk pesan kontak dari pengunjung
│       │   └── Pages/               # Create, Edit, List Message
│       ├── ProfileResource/         # Pengelolaan biodata, bio, headline, kontak, & avatar
│       │   └── Pages/               # Create, Edit, List Profile
│       ├── ProjectResource/         # Pengelolaan showcase proyek, tech stack, galeri, & kategori
│       │   └── Pages/               # Create, Edit, List Project
│       └── SkillResource/           # Pengelolaan arsenal toolkit (Web Dev, Mobile, UI/UX, Data, dll)
│           └── Pages/               # Create, Edit, List Skill
├── Http/
│   └── Controllers/
│       ├── Controller.php           # Base Controller bawaan Laravel
│       └── PortfolioController.php  # Controller publik untuk landing page & form kontak
├── Models/                          # Eloquent ORM Models (Entitas Data)
│   ├── Certificate.php              # Model data sertifikat & lisensi
│   ├── Experience.php               # Model data linimasa perjalanan & rekam jejak
│   ├── Message.php                  # Model data pesan masuk formulir kontak
│   ├── Profile.php                  # Model data profil utama & identitas
│   ├── Project.php                  # Model data proyek portofolio, kategori, & galeri
│   ├── Skill.php                    # Model data toolkit, kategori, & level keahlian
│   └── User.php                     # Model data pengguna & autentikasi Filament
└── Providers/
    ├── AppServiceProvider.php       # Bootstrap aplikasi & konfigurasi global
    └── Filament/
        └── AdminPanelProvider.php   # Konfigurasi panel admin Filament (/admin, tema, navigasi)
```

---

## 1. Filament CMS (`app/Filament/`)

Panel admin beralamat di URL `/admin` dan dibangun menggunakan **Filament v3**. Modul ini memungkinkan pemilik portofolio mengelola seluruh data secara dinamis tanpa perlu mengubah baris kode.

### A. Resource Entitas Konten
- **`CertificateResource`**:
  - Kolom: `title`, `issuer`, `issue_date`, `credential_url`, `credential_id`, `skills`.
  - Mengelola lisensi profesional dari Dicoding, Google, Coursera, dll.
- **`ExperienceResource`**:
  - Kolom: `role`, `organization`, `type` (*Pendidikan* / *Organisasi*), `phase` (*SMK Telkom*, *Politeknik Negeri Malang*, *HMTI*), `start_date`, `end_date`, `description`.
  - Mengatur urutan linimasa vertikal pada section perjalanan.
- **`MessageResource`**:
  - Kolom: `name`, `email`, `subject`, `body`, `is_read`.
  - Berfungsi sebagai inbox untuk membaca dan menindaklanjuti pesan yang dikirim pengunjung melalui formulir kontak.
- **`ProfileResource`**:
  - Kolom: `name`, `headline`, `about_me`, `email`, `phone`, `location`, `avatar_url`, `resume_url`, tautan sosial (GitHub, LinkedIn, Instagram).
  - Menyediakan sumber data utama untuk section Hero, About, dan Footer.
- **`ProjectResource`**:
  - Kolom: `title`, `slug`, `category` (*Web & Mobile*, *UI/UX Design*, *Graphic & Apparel*), `summary`, `description`, `tech_stack` (array json), `image_path`, `gallery` (multiple upload), `repository_url`, `live_preview_url`, `is_featured`, `order_column`.
  - Mengatur proyek spotlight utama dan grid kartu asimetris.
- **`SkillResource`**:
  - Kolom: `name`, `category` (*Web Development*, *Mobile Development*, *UI/UX & Desain*, *Database & Data*, *Jaringan*, *Soft Skills*), `proficiency_level`, `icon`, `order_column`.
  - Menyediakan data yang dikonsumsi oleh komponen React `SkillsIconFolders`.

---

## 2. Controllers (`app/Http/Controllers/`)

- **`PortfolioController.php`**:
  - **`index()`**: Menarik data terurut dari model `Profile`, `Skill`, `Project`, `Experience`, dan `Certificate`, kemudian me-render view `resources/views/index.blade.php`.
  - **`sendMessage(Request $request)`**: Memvalidasi input nama, email, subjek, dan pesan dari pengunjung, lalu menyimpannya ke tabel `messages` dengan flash session sukses.

---

## 3. Eloquent Models (`app/Models/`)

Semua model mengimplementasikan proteksi `$fillable` atau `$guarded` dan casting atribut JSON:
- **`Project.php`**: Meng-cast `tech_stack` dan `gallery` menjadi array native PHP, menyediakan scope `featured()`.
- **`Skill.php`**: Meng-cast kategori dan urutan tampilan `order_column`.
- **`Experience.php`**: Meng-cast `skills` menjadi array dan menangani format tanggal `start_date` / `end_date`.
- **`Message.php`**: Memiliki flag boolean `is_read` untuk melacak status pesan di Filament.

---

## 4. Providers (`app/Providers/`)

- **`AppServiceProvider.php`**: Mengonfigurasi skema database default string length, observer, dan konfigurasi HTTPS pada environment produksi.
- **`Filament/AdminPanelProvider.php`**: Mengonfigurasi ID panel admin, prefix path `/admin`, middleware autentikasi, warna tema aksen biru (*brand blue*), serta registrasi plugin dan widget dashboard.

