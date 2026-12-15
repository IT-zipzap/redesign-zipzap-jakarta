# Audit Repository — Website Zip Zap Konveksi Jakarta

Tanggal audit: 15 Desember 2026
Metode: baca seluruh kode (routes, controllers, middleware, views, config, tests), jalankan `php artisan test`, cek tracked file di git. **Tidak ada kode yang diubah.**

---

## Apa isi repo ini

Situs Laravel 12 untuk **Zip Zap Konveksi Jakarta** (produsen seragam/kustom clothing).

Isinya:

- Halaman publik: beranda, katalog, detail produk, blog, karir, FAQ, kontak, halaman legal, landing page SEO.
- Form **lead** (form konsultasi) yang menyimpan kontak calon pelanggan.
- Form **lamaran kerja** yang menerima upload CV/dokumen sampai 6 file.
- **Panel admin** (CMS): blog, produk, karir, lead, pengguna, SEO, konten landing.

Cara deploy (dari `error_log` yang ter-commit):

- Shared hosting Plesk/cPanel, path `/home/zipzapc1/konveksijakarta.co.id`
- Apache + mod_rewrite, PHP 8.5, MySQL
- Cache & session pakai file, `QUEUE_CONNECTION=sync` — **tidak ada worker queue, tidak ada cron/scheduler**

### Perkiraan beban (load)

- Ratusan kunjungan per hari (situs marketing, bukan aplikasi transaksional).
- 2–5 user admin.
- Satu pool PHP-FPM di shared hosting.
- Tidak ada pembayaran/money flow di repo ini. Titik paling sensitif: **data pengguna (lead + CV pelamar)** dan **otentikasi admin**.

### Hasil test

`php artisan test` → **26 lulus (78 assertion)**. Tapi test hanya mencakup auth Breeze, profile, dan 5 cek halaman 200. Detailnya di temuan #14.

---

## HARUS DIPERBAIKI (Must fix)

### 1. Enam group CRUD admin dan tiga landing page mengembalikan 500

**Lokasi:** `routes/web.php:207-218`, `routes/web.php:231-232`, `routes/web.php:250-254`

- **Ini apa:** `Route::resource('clients'|'features'|'home-galleries'|'faqs'|'testimonials'|'featured-products')` plus tiga rute marketing (`/konveksi-jakarta`, `/konveksi-kaos-jakarta`, `/kaos-custom-jakarta`).
- **Masalah:** view-nya tidak ada. `admin.clients.*`, `admin.features.*`, `admin.home-galleries.*`, `admin.landingpage-content.*` tidak ada folder-nya di `resources/views/admin/`. `FaqController`, `TestimonialController`, `FeaturedProductController` bahkan tidak punya method `index/create/show/edit` sama sekali. `ClientController` tidak punya `edit/update/show`. Untuk landing: `Test-Path resources\views\pages\landingpage` = **False**, jadi `MarketingLandingController.php:33,49,61` melempar "View not found".
- **Perbaikan:** hapus route group yang memang tidak pernah dilink dari view mana pun (grep tidak menemukan satu pun link ke `admin.clients.*` dst.), **atau** buatkan method + view-nya. Untuk landing page: buat view-nya, atau hapus rutenya.
- **Kalau dibiarkan:** admin ketemu fatal error di halaman konten, dan tiga URL SEO mengembalikan 500 ke Google.

### 2. Redirect ke nama route yang tidak ada — 500 setelah data sudah tersimpan

**Lokasi:** `ClientController.php:38`, `FeatureController.php:38,65`, `HomeGalleryController.php:33,55`, `CareerApplicationController.php:55`

- **Ini apa:** setelah save/delete sukses, controller redirect ke `route('admin.home')` dan `route('admin.data-pelamar.index')`.
- **Masalah:** nama yang benar adalah `admin.dashboard` (`routes/web.php:146`) dan `admin.career-applications.index` (`routes/web.php:191`). Laravel melempar `RouteNotFoundException` → **data sudah tersimpan/terhapus**, tapi admin melihat halaman error.
- **Perbaikan:** ganti enam target redirect itu ke nama route yang ada.
- **Kalau dibiarkan:** setiap simpan client/feature/gallery dan setiap hapus lamaran berakhir di layar error. Orang mengulang pekerjaannya → data jadi ganda.

### 3. Seluruh root repo jadi web root; rahasia dilindungi hanya oleh satu `.htaccess`

**Lokasi:** `bootstrap/app.php:37`, `index.php:21`, `.htaccess:10-18`

- **Ini apa:** `usePublicPath(basePath())` membuat root project jadi docroot, lalu `.htaccess` memblokir `.env`, `app|config|vendor|storage/...`.
- **Masalah:** **tidak ada config nginx/Docker/CI sama sekali di repo ini.** Host atau vhost dengan `AllowOverride None` (atau nginx) akan menyajikan `.env`, `storage/logs/*`, `vendor/*`, dan CV di `storage/app/private/career-applications/*.pdf` secara langsung. Bahkan sekarang pun `public/`, `.agents/*.cjs`, `postcss.config.js`, `tailwind.config.js`, `vite.config.js`, `storage/products`, `storage/blogs` tidak ikut diblokir.
- **Perbaikan:** commit config server yang asli (atau kembalikan `public/` sebagai docroot) dan tambahkan aturan deny yang kurang.
- **Kalau dibiarkan:** satu perbedaan config di server = `.env` lengkap (password DB, `APP_KEY`) dan semua CV pelamar terbuka untuk publik.

### 4. HTML blog dicetak mentah; role `editor` bisa menjalankan JS di situs publik

**Lokasi:** `resources/views/pages/blog/detail.blade.php:326`, `routes/web.php:162-177`

- **Ini apa:** `{!! $blog->content !!}` dan resource blog terbuka untuk role `admin,editor`.
- **Masalah:** seorang editor (atau siapa pun yang diberi role itu) bisa menyimpan `<script>` di artikel → **stored XSS persisten** di domain utama → pencurian sesi admin.
- **Perbaikan:** sanitasi saat save (HTML purifier), atau batasi publikasi artikel hanya untuk `admin`.
- **Kalau dibiarkan:** akun level rendah jadi jalan untuk mengambil alih panel admin.

### 5. Gambar yang diupload tidak pernah terhapus — path delete-nya salah

**Lokasi:** `Admin/BlogController.php:66,153,199`, `Admin/ProductController.php:56,97,121,124`, `Admin/CareerController.php:62,129,133,165`

- **Ini apa:** file dipindah dengan `$file->move(public_path('assets/images/...'))`, tapi dihapus dengan `Storage::disk('public')->delete($path)`.
- **Masalah:** `config/filesystems.php:43` menaruh root disk `public` di `base_path('storage')`, jadi delete menarget `storage/blogs/x.jpg` padahal file ada di `public/assets/images/blogs/x.jpg`. Karena `throw => false`, error-nya diam saja → delete jadi no-op. Gallery produk juga hanya pernah di-*append* (`ProductController.php:104-112`), tidak pernah diganti/dibersihkan.
- **Perbaikan:** hapus dari `public_path('assets/images/' . $path)` (atau simpan upload lewat satu disk dan pakai disk itu untuk tulis + hapus).
- **Kalau dibiarkan:** disk penuh gambar yatim (orphan) selamanya, dan gambar lama tidak bisa dipulihkan.

### 6. Export lead rentan CSV injection, dan setiap lead ditulis ke log

**Lokasi:** `Admin/LeadController.php:52-91`, `LeadController.php:12`

- **Ini apa:** export menulis `name`, `institution`, `email`, `metadata` langsung ke CSV; `store()` menjalankan `Log::info('Incoming Lead Request:', $request->all())`.
- **Masalah:** siapa pun bisa submit lead bernama `=HYPERLINK(...)`. Saat admin membuka export di Excel, formula itu jalan (komentar di baris 63 menunjukkan hanya kolom WhatsApp yang sudah diperbaiki). Terpisah: nama/telepon/email setiap pengirim masuk ke `storage/logs` dalam teks biasa.
- **Perbaikan:** beri prefix `'` pada sel yang diawali `=`, `+`, `-`, `@`; di log cukup simpan `source` dan hash, bukan seluruh payload.
- **Kalau dibiarkan:** form publik → Excel admin → eksekusi formula/social engineering, plus PII mengendap di file log.

---

## SEBAIKNYA DIPERBAIKI (Should fix)

### 7. Listing blog menjalankan 4 query yang hasilnya dibuang, dan `/blog-1` menyalinnya

**Lokasi:** `BlogController.php:36-97`, `routes/web.php:32-64`

- **Ini apa:** `$popularPosts`, `$sidePosts`, `$allCategories`, `$topTags` dihitung tapi tidak pernah dikirim ke view; `heroSlides` diawali `collect()` lalu dibangun ulang di `if` yang selalu true.
- **Masalah:** 4 query sia-sia di setiap request `/blog`, dan `/blog-1` menulis ulang keempat query yang sama di file route (near-copy).
- **Perbaikan:** hapus variabel yang tidak terpakai dan isi closure `/blog-1`.
- **Kalau dibiarkan:** kerja mati di setiap halaman blog, dan bug yang sama harus diperbaiki di dua tempat.

### 8. Detail produk memuat seluruh tabel produk; 140 baris data demo hardcoded

**Lokasi:** `KatalogController.php:20,47-90`

- **Ini apa:** `show()` memanggil `products()` (semua produk aktif + category) hanya untuk mencari satu baris; kalau tabel kosong, ia mengembalikan array hardcoded 8 produk.
- **Masalah:** fetch seluruh tabel per halaman detail, dan data fallback itu tidak terjangkau setelah `ProductSeeder` jalan (slug yang di-seed berbeda) → duplikasi konten yang tidak bisa diedit siapa pun.
- **Perbaikan:** pakai `Product::where('slug',...)->firstOrFail()`; hapus array hardcoded.
- **Kalau dibiarkan:** memori dan query membesar seiring katalog tumbuh, dan teks produk hidup di dua tempat.

### 9. Visitor tracking memanggil HTTP eksternal di dalam request, per path baru

**Lokasi:** `TrackVisitor.php:42-78`

- **Ini apa:** setelah response, `terminate()` bisa memanggil `http://ip-api.com` (timeout 2 detik) dan selalu menjalankan `SELECT` + `updateOrCreate`.
- **Masalah:** ip-api gratis dibatasi 45 panggilan/menit → setelah itu negara tidak pernah terisi; pakai HTTP polos; memblokir worker PHP sampai 2 detik per IP baru. Cache key ikut path, jadi path kedua dalam 5 menit tetap kena DB. Data visitor hanya di-prune saat admin membuka `GET /admin/clear-config` (`routes/web.php:235`), dan tabel `visitors` **tidak punya index di `created_at`**.
- **Perbaikan:** ambil negara dari tabel statis lokal atau buang; tambah index `created_at`; prune lewat jadwal.
- **Kalau dibiarkan:** tabel tumbuh tanpa batas, worker tersendat, statistik negara diam-diam berhenti bekerja.

### 10. Dashboard admin menjalankan ~13 query dan full-table `LIKE`

**Lokasi:** `routes/web.php:99-136`

- **Ini apa:** 7 query visitor + 4 count + 2 `latest()->take()` di setiap kali dashboard dibuka.
- **Masalah:** `where('user_agent','like','%Mobile%')` tidak bisa pakai index; `whereDate('created_at', today())` memindai kolom tanpa index.
- **Perbaikan:** gabung jadi satu query grup untuk statistik visitor, tambah index `created_at`, atau cache bloknya 60 detik.
- **Kalau dibiarkan:** dashboard makin lambat seiring riwayat tumbuh, di database yang sama dipakai situs publik.

### 11. Konten FAQ ada di tiga tempat, dan yang versi admin tidak pernah dirender

**Lokasi:** `config/faqs.php` (52 item), `pages/beranda/sections/faq.blade.php:41`, `pages/produksi-kaos-custom/sections/faq.blade.php:36`, `AppServiceProvider.php:42`

- **Ini apa:** file config, array inline di blade, dan tabel `faqs` di DB dengan CRUD `FaqController`.
- **Masalah:** `/faq` membaca config; halaman home/produk membaca array inline; `$faqs` dari DB **tidak muncul di satu pun view**. Edit FAQ dari admin tidak mengubah apa pun di situs, dan halaman admin-nya sendiri malah 500 (temuan #1).
- **Perbaikan:** pilih satu sumber (config), hapus model/tabel/CRUD/composer entry-nya.
- **Kalau dibiarkan:** admin merasa sudah mengedit FAQ, padahal halaman publik tetap sama.

### 12. Rute mati dan file mati

**Lokasi:** `routes/web.php:296-314`, `Auth/RegisteredUserController.php`, `auth/register.blade.php`, `Admin/LandingController.php`, `Admin/BlogHeroSlideController.php`

- **Ini apa:** `/kaos-1|2|3|/kaos-alt` meng-merge nilai `hero` yang tidak dibaca view mana pun (4 salinan identik dari `/produksi-kaos-custom`); **tidak ada rute `register` di mana pun**, jadi view register dan `route('register')` di dalamnya tidak pernah tercapai; `LandingController` tidak punya rute; CRUD admin blog-hero menulis tabel yang tidak pernah dibaca frontend (`BlogController.php:36` membangun slide dari `Blog`, bukan `BlogHeroSlide`).
- **Masalah:** empat rute mengerjakan hal yang sama, plus ~300 baris kode dan satu tabel yang tidak bisa dilihat siapa pun.
- **Perbaikan:** hapus keempat rute, view+controller register, `LandingController`, dan blok admin blog-hero (migration-nya boleh disimpan).
- **Kalau dibiarkan:** setiap pembaca baru harus menebak mana yang hidup; layar admin hero-slide menyesatkan editor.

### 13. File lock tidak di-commit — build tidak bisa direproduksi

**Lokasi:** `.gitignore:6-7`

- **Ini apa:** `composer.lock` dan `package-lock.json` ada di disk tapi tidak di-track.
- **Masalah:** dua checkout bisa menginstall versi dependensi berbeda; rilis patch Laravel/Tailwind bisa merusak situs tanpa diff yang bisa direview.
- **Perbaikan:** hapus dua baris itu dan commit lock file-nya.
- **Kalau dibiarkan:** kegagalan "works on my machine" di setiap deploy.

### 14. Tidak ada test untuk apa pun yang menyentuh input user, file, atau role

**Lokasi:** `tests/` (26 test)

- **Ini apa:** cakupannya auth Breeze + profile + 5 cek halaman status 200.
- **Masalah:** lead, upload CV, gate role, upload gambar, HTML blog, export CSV — jalur paling berisiko — tidak punya test sama sekali. `phpunit.xml` hanya memuat `tests/Feature`.
- **Perbaikan:** tambah 3 test: guest tidak bisa buka `/admin/*`, POST lead tersimpan + kena throttle, upload CV menolak file non-PDF.
- **Kalau dibiarkan:** temuan #1, #2, #4, #6 bisa kembali tanpa ketahuan.

---

## ENAKNYA DIPERBAIKI (Nice to have)

### 15. Sitemap memuat URL redirect dan tidak memuat halaman produk utama

**Lokasi:** `resources/views/sitemap/index.blade.php:11,17`

- **Ini apa:** sitemap mengeluarkan `route('landing.kaos')` / `route('landing.polo')`, yang notabene redirect 302 (`MarketingLandingController.php:122-133`).
- **Masalah:** sitemap harus berisi URL final berstatus 200; `/produksi-kaos-custom` dan detail produk tidak ada di dalamnya.
- **Perbaikan:** arahkan ke halaman kategori yang benar.
- **Kalau dibiarkan:** sinyal SEO lebih lemah dan crawl budget terbuang.

### 16. Header keamanan minim

**Lokasi:** `SecurityHeaders.php:15-17`

- **Ini apa:** hanya `X-Frame-Options`, `nosniff`, `Referrer-Policy`.
- **Masalah:** tidak ada HSTS, tidak ada CSP, tidak ada `X-Content-Type` untuk download; tidak ada yang mencegah MIME sniffing atas upload.
- **Perbaikan:** tambah HSTS + CSP dasar — tiga baris.
- **Kalau dibiarkan:** permukaan clickjacking/mime-sniff tetap lebih lebar dari yang seharusnya.

### 17. Logika upload/delete yang sama di-copy-paste di 8 controller

**Lokasi:** `Admin/{Blog,Product,Career,Client,Feature,HomeGallery,FeaturedProduct,LandingPageContent}Controller.php`

- **Ini apa:** masing-masing mengulang `validate → move/store → Storage::disk('public')->delete($old)`.
- **Masalah:** itulah bug di temuan #5, disalin delapan kali; `routes/web.php` juga mengulang array `names([...])` yang sama untuk tiap resource.
- **Perbaikan:** satu helper kecil untuk store+delete, satu panggilan `names()` — atau tidak usah, setelah temuan #5 diperbaiki di satu tempat.
- **Kalau dibiarkan:** perbaikan berikutnya harus dilakukan di delapan file.

### 18. Pembuatan slug: N query dan tabrakan dalam satu detik

**Lokasi:** `Admin/BlogController.php:54-60,133-149`, `Admin/ProductController.php:50`

- **Ini apa:** slug blog pakai loop `while (exists)` (satu query per percobaan); slug produk pakai `Str::slug(title).'-'.time()`.
- **Masalah:** dua produk yang dibuat di detik yang sama mendapat slug sama → insert kedua gagal atau produk yang salah yang muncul.
- **Perbaikan:** rule `unique slug` dengan retry, atau tambah suffix acak pendek.
- **Kalau dibiarkan:** 500 yang jarang tapi membingungkan saat import massal.

### 19. Sampah root ikut ter-commit

**Lokasi:** `error_log`, `generate_usecase.py`, `.vscode/`, folder `components/` (kosong), `build/assets/*` (20+ file CSS, hanya `app-BQlXWpgC.css` yang dirujuk `build/manifest.json`)

- **Ini apa:** sisa deploy lama dan script sekali pakai.
- **Masalah:** `error_log` membocorkan path filesystem production ke siapa pun yang punya akses repo; CSS hashed basi menambah berat setiap clone.
- **Perbaikan:** `git rm` file-file itu dan berhenti track `build/` (itu hasil `npm run build`).
- **Kalau dibiarkan:** repo makin berantakan dan path server bocor.

---

## Kesimpulan

Situs publiknya jalan dan test lulus, tapi sekitar sepertiga panel admin terpasang ke route/view yang tidak ada, enam redirect crash setelah save berhasil, file upload tidak pernah dibersihkan, dan **seluruh posisi keamanan deploy bertumpu pada satu file `.htaccess` yang tidak didokumentasikan dan tidak di-version di mana pun**.

Urutan perbaikan: **#1–#3 dulu**, lalu **#4–#6**, sisanya bersih-bersih.

**Lean: -600 baris, -1 dependensi mungkin** (buang `laravel/breeze` dari `require-dev` kalau scaffolding auth tidak akan dijalankan ulang; plus ~140 baris data katalog hardcoded, ~33 baris `/blog-1`, ~19 baris rute hero mati, ~300 baris controller/view tanpa rute, dan ~250KB `build/assets` basi).

**Belum diperiksa:** kualitas markup/CSS/JS Blade dan aksesibilitas, sumber `resources/js` & `resources/css`, `SCHEMA-RECOMMENDATION.md` / `SCHEMA-REVIEW.md` / `CHANGELOG.md`, `config/*.php` selain `filesystems`/`queue`, isi database production yang sebenarnya, isi `vendor/` & `node_modules/`, `.agents/skills`, berat gambar dan kecepatan halaman, pengiriman email, serta perilaku di bawah trafik nyata.
