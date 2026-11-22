# Panduan Arsitektur & Pengujian `tests/`

Direktori `tests/` mengelola seluruh rangkaian pengujian otomatis (*automated testing suite*) untuk memastikan stabilitas kode, kebenaran fungsionalitas backend PHP, serta kelancaran interaksi antarmuka pengguna pada aplikasi **Portfolio Achmad Alfi Maksum**.

---

## 📁 Gambaran Hirarki Direktori

```text
tests/
├── e2e/                             # End-to-End Testing (Playwright Headless Browser)
│   ├── test_filters.mjs             # Pengujian filter real-time kategori proyek & modal lightbox
│   └── test_react_folders.mjs       # Pengujian mounting komponen React GlassFolder & aksi klik berkas
├── Feature/                         # Pengujian Fitur Backend (PHPUnit / Pest)
│   └── ExampleTest.php              # Pengujian respon HTTP endpoint utama
├── Unit/                            # Pengujian Unit Terisolasi (PHPUnit / Pest)
│   └── ExampleTest.php              # Pengujian logika terisolasi fungsi helper / model
└── TestCase.php                     # Base Test Case kelas dasar pengujian Laravel
```

---

## 1. Pengujian Antarmuka E2E Browser (`tests/e2e/`)

Pengujian E2E menggunakan **Playwright** yang mengendalikan browser Chromium secara *headless* untuk mensimulasikan interaksi pengunjung nyata.

### A. `test_filters.mjs`
Menguji interaktivitas sistem filter proyek dan modal dialog pada landing page:
1. Membuka URL `http://127.0.0.1:8000`.
2. Mendeteksi seluruh tombol filter (*Semua Karya*, *Web & Mobile*, *UI/UX Design*, *Graphic & Apparel*).
3. Memastikan filter real-time Alpine.js menyaring kartu proyek dengan benar (jumlah kartu berubah sesuai kategori yang dipilih).
4. Menguji interaksi klik pada tombol *Detail Proyek*:
   - Memastikan modal lightbox terbuka dan data proyek tampil lengkap.
   - Menguji penutupan modal via tombol *Tutup (Esc)* dan penekanan tombol keyboard.

### B. `test_react_folders.mjs`
Menguji kehandalan hidrasi komponen React pada DOM Blade:
1. Memastikan kontainer `#portfolio-folders-root` berhasil dihidrasi oleh React.
2. Memverifikasi ter-render-nya 3 folder kaca interaktif:
   - *Folder 1*: **Katalog Apparel MAKSUNIT**
   - *Folder 2*: **Jasa & Rate Card Freelance**
   - *Folder 3*: **Berkas HRD & Riset UX**
3. Menguji klik pada folder pertama untuk memastikan animasi *fanning sheets* terbuka dan tautan berkas terpapar dengan benar.

---

## 2. Pengujian Backend (`tests/Feature/` & `tests/Unit/`)

- **`Feature/`**: Menguji integrasi rute HTTP, validasi form kontak, dan otentikasi panel admin Filament.
  - Memastikan respon `GET /` bernilai `200 OK`.
  - Memastikan pengiriman `POST /contact` dengan payload valid berhasil menyimpan pesan ke database dan mengembalikan redirect back dengan session sukses.
  - Memastikan validasi gagal jika format email tidak valid atau ada field yang kosong.
- **`Unit/`**: Menguji metode helper, mutator/accessor model Eloquent, dan kalkulasi data independen dari HTTP request.

---

## 🚀 Cara Menjalankan Pengujian

### 1. Menjalankan Pengujian E2E (Playwright)
*Pastikan server lokal sedang berjalan di port 8000 (`php artisan serve`)*:

```bash
# Menjalankan pengujian filter proyek & modal lightbox
node tests/e2e/test_filters.mjs

# Menjalankan pengujian komponen React 3D GlassFolder
node tests/e2e/test_react_folders.mjs
```

### 2. Menjalankan Pengujian PHPUnit Backend

```bash
# Menjalankan seluruh pengujian PHPUnit
php artisan test

# Atau menggunakan binary langsung
./vendor/bin/phpunit
```

