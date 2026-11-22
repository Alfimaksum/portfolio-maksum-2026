# Pusat Dokumentasi Proyek `docs/`

Direktori `docs/` menyimpan seluruh dokumentasi spesifikasi desain antarmuka, standar gaya visual, dan pedoman teknis untuk proyek **Portfolio Achmad Alfi Maksum**.

---

## 📁 Daftar Dokumen & Panduan

```text
docs/
├── README.md                        # Indeks dokumentasi proyek (Dokumen ini)
└── ui-reference-spec.md             # Dokumen spesifikasi rekayasa balik UI/UX & Design Tokens
```

---

## 1. Spesifikasi Desain Antarmuka (`docs/ui-reference-spec.md`)

Dokumen ini disusun menggunakan metodologi *Frontend UI Reverse-Engineering* yang membedah dan merumuskan bahasa visual proyek:

### Ringkasan Bahasa Desain:
- **Tema Visual**: *White & Modern Blue Glassmorphism* (Palet dominan Slate 50 `#f8fafc` dengan aksen biru elektrik `#2563eb` dan kartu kaca buram `backdrop-blur-2xl`).
- **Sistem Tipografi**:
  - *Display / Headings*: **Space Grotesk** (Karakter tegas, modern, dan bergaya teknologi).
  - *Body / Interface*: **Plus Jakarta Sans** (Sangat mudah dibaca pada berbagai ukuran layar).
- **Tata Letak & Grid**:
  - *Asymmetric Bento Grid*: Memadukan kartu lebar (`col-span-7`) dan kartu ramping (`col-span-5`) untuk visual ritmis dan tidak monoton.
  - *Micro-Interactions*: Hover glow orbs, spring pill expansion, dynamic island scroll collapse, dan 3D glass card fanning.

---

## 🔗 Tautan Panduan Arsitektur Terkait

- **[Panduan Arsitektur Frontend (`resources/README.md`)](../resources/README.md)**: Rincian layout Blade, section portofolio, dan hidrasi komponen React.
- **[Panduan Arsitektur Backend (`app/README.md`)](../app/README.md)**: Rincian Filament CMS, Controller publik, dan model data Eloquent.
- **[Panduan Database & Skema (`database/README.md`)](../database/README.md)**: Rincian migrasi skema tabel, data seeder, dan relasi.
- **[Panduan Perutean URL (`routes/README.md`)](../routes/README.md)**: Rincian endpoint web, token CSRF, dan middleware.
- **[Panduan Rangkaian Pengujian (`tests/README.md`)](../tests/README.md)**: Panduan eksekusi pengujian E2E Playwright dan PHPUnit.

