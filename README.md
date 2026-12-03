# Website Zip Zap Konveksi Jakarta

Aplikasi web berbasis **Laravel** untuk halaman profil, katalog produk (Kaos, Kaos Polo, dan produk terkait), serta informasi layanan **Zip Zap Konveksi Jakarta**.

## Struktur Utama
- `routes/web.php` — Routing halaman utama, produk, dan katalog.
- `resources/views/layouts/app.blade.php` — Layout utama dan slot CSS/JS (`@stack('scripts')`).
- `resources/views/partials/` — Komponen modular per halaman dan section (`beranda`, `produk-kaos`, `produk-polo`, `katalog`).
- `public/images/` — Aset foto produk dan workshop.

## Menjalankan di Lokal (Laragon)
1. Pastikan proyek berada di `C:\laragon\www\website-konveksijakarta`.
2. Jalankan migrasi & konfigurasi environment jika diperlukan:
   ```bash
   cp .env.example .env
   php artisan key:generate
   php artisan migrate
