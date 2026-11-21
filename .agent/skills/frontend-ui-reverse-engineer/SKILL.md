---
name: frontend-ui-reverse-engineer
description: Menganalisis desain visual situs referensi (warna, tipografi, layout, spacing, komponen) dan menyusunnya menjadi dokumen spesifikasi desain terstruktur sebelum menulis kode frontend.
---

# Instruksi Reverse-Engineer UI/UX

Ketika pengguna memberikan URL referensi, tangkapan layar (screenshot), atau deskripsi gaya desain web untuk ditiru atau diadaptasi ke proyek Laravel + TailwindCSS:

1. **Ekstraksi Token Desain (`design-spec.md`)**:
    - **Palet Warna**: Identifikasi warna latar utama, permukaan kartu (surface/card), aksen primer, aksen sekunder, border, dan warna teks dalam format kode HEX / class Tailwind.
    - **Tipografi**: Tentukan gaya huruf (Sans/Serif/Mono), skala ukuran heading hingga body, ketebalan (`font-weight`), dan `letter-spacing`.
    - **Layout & Spacing**: Analisis struktur grid (Bento, asymetric, centered), batas `max-width`, radius sudut (`rounded-*`), dan jarak antar-seksi.
    - **Interaksi & Efek Visual**: Catat efek glassmorphism, gradient glow, bayangan, transisi hover, dan pola animasi.

2. **Simpan Spesifikasi ke Markdown**:
    - Buat atau perbarui file `docs/ui-reference-spec.md` berisi ringkasan aturan desain di atas.

3. **Implementasi Komponen**:
    - Terapkan spesifikasi dari `docs/ui-reference-spec.md` secara konsisten ke komponen Blade, TailwindCSS v4, dan Alpine.js tanpa mencampur gaya luar yang bertentangan.
