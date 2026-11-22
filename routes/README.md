# Panduan Arsitektur & Struktur Folder `routes/`

Direktori `routes/` mendefinisikan seluruh titik akhir (*endpoints*) URL dan antarmuka perutean pada aplikasi **Portfolio Achmad Alfi Maksum**.

---

## 📁 Gambaran Hirarki Direktori

```text
routes/
├── console.php                      # Definisi perintah Artisan berbasis closure & jadwal tugas cron
└── web.php                          # Rute publik berbasis web browser (Landing Page & Form Kontak)
```

---

## 1. Rute Publik Web (`routes/web.php`)

Seluruh rute pada `web.php` dilindungi oleh middleware grup `web` bawaan Laravel (penanganan session cookie, enkripsi CSRF token, dan binding model Eloquent).

### A. Daftar Rute Publik

| Metode HTTP | URL Endpoint | Nama Rute | Action Controller | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `home` | `PortfolioController@index` | Menampilkan landing page publik portofolio |
| `POST` | `/contact` | `contact.send` | `PortfolioController@sendMessage` | Mengirim pesan formulir kontak dari section Contact |
| `POST` | `/message` | `message.send` | `PortfolioController@sendMessage` | Alias rute pengiriman pesan untuk kompatibilitas form |

### B. Proteksi Keamanan Rute Form
Setiap permintaan `POST` ke endpoint `/contact` atau `/message` diverifikasi melalui direktif `@csrf` pada Blade:
```html
<form action="{{ route('contact.send') }}" method="POST">
    @csrf
    <!-- Input form nama, email, subjek, pesan -->
</form>
```
Permintaan tanpa token CSRF yang valid akan otomatis ditolak dengan kode respon HTTP `419 Page Expired` untuk mencegah serangan *Cross-Site Request Forgery*.

---

## 2. Rute Panel Administrasi (`/admin`)

Rute manajemen konten CMS tidak didefinisikan secara manual di `web.php`, melainkan di-generate secara otomatis oleh **Filament v3** melalui penyedia layanan `app/Providers/Filament/AdminPanelProvider.php`:

| Prefix URL | Middleware | Keterangan |
| :--- | :--- | :--- |
| `/admin/login` | `web`, `guest` | Halaman login otentikasi administrator |
| `/admin` | `web`, `auth` | Dashboard metrik & ringkasan portofolio |
| `/admin/profiles` | `web`, `auth` | CRUD biodata dan informasi profil pengembang |
| `/admin/projects` | `web`, `auth` | CRUD karya portofolio, cover, dan galeri |
| `/admin/skills` | `web`, `auth` | CRUD toolkit teknologi & pengelompokan kategori |
| `/admin/experiences` | `web`, `auth` | CRUD linimasa studi dan keaktifan organisasi |
| `/admin/certificates` | `web`, `auth` | CRUD sertifikasi dan verifikasi kredensial |
| `/admin/messages` | `web`, `auth` | Inbox pesan masuk yang dikirim pengunjung |

---

## 3. Rute Konsol & CLI (`routes/console.php`)

File `console.php` digunakan untuk mendaftarkan perintah CLI kustom dan penjadwalan tugas latar belakang (*task scheduling*), misalnya pembersihan pesan spam atau pencadangan database secara berkala.

---

## 🔍 Cara Memeriksa Seluruh Rute Terdaftar

Jalankan perintah Artisan berikut di terminal:

```bash
# Menampilkan seluruh daftar rute aplikasi
php artisan route:list

# Memfilter rute web saja
php artisan route:list --path="/"
```

