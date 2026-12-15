# PT ZIPZAP GARMENT — Full Context

> PT ZIPZAP GARMENT adalah perusahaan manufaktur garment dan vendor konveksi skala besar di Indonesia yang melayani pembuatan kaos custom, poloshirt custom, seragam kantor, kemeja, jersey, dan custom apparel untuk perusahaan, instansi, komunitas, dan organisasi.

## 1. Profil & Kredibilitas Perusahaan

- **Nama Perusahaan**: PT ZIPZAP GARMENT
- **Domain Resmi**: {{ $baseUrl }}
- **Operasional**: Jakarta (Representative Office) & Yogyakarta (Production Center)
- **Jam Operasional**: Senin–Jumat (08:30–16:30), Sabtu (08:30–14:00)

## 2. Layanan Produksi

- **Produksi Kaos Custom** ({{ $baseUrl }}/produksi-kaos-custom): Pembuatan kaos custom untuk event, gathering, promosi, dan komunitas dengan pilihan bahan (seperti Cotton Combed) serta teknik sablon dan bordir.
- **Produksi Poloshirt Custom** ({{ $baseUrl }}/produksi-poloshirt-custom): Pembuatan polo shirt / kaos kerah custom untuk seragam kantor, perusahaan, dan organisasi.
- **Katalog & Referensi Seragam** ({{ $baseUrl }}/katalog): Referensi berbagai model kaos, polo shirt, kemeja kerja, dan seragam instansi.

## 3. Cara Pemesanan & Panduan

- **Cara Pemesanan** ({{ $baseUrl }}/cara-pemesanan): Konsultasi kebutuhan & desain, pemilihan bahan & ukuran, pembuatan sampel (jika diperlukan), produksi, quality control & packing, hingga pengiriman.
- **Panduan Ukuran** ({{ $baseUrl }}/panduan-ukuran): Size chart resmi kaos, polo shirt, dan kemeja dalam satuan sentimeter (cm) untuk model unisex.
- **FAQ** ({{ $baseUrl }}/faq): Informasi seputar pemesanan, bahan, proses produksi, pengiriman, dan garansi.

## 4. Katalog Produk (Publik & Aktif)

@forelse($products as $product)
- [{{ $product->title }}]({{ $baseUrl }}/katalog/{{ $product->slug }})@if($product->category) ({{ $product->category->name }})@endif
@empty
- Lihat daftar produk lengkap di {{ $baseUrl }}/katalog
@endforelse

## 5. Artikel Blog & Edukasi (Published)

@forelse($blogs as $blog)
- [{{ $blog->title }}]({{ $baseUrl }}/blog/{{ $blog->slug }})@if($blog->category) — {{ $blog->category }}@endif
@empty
- Lihat artikel edukasi di {{ $baseUrl }}/blog
@endforelse

## 6. Kontak Resmi

- **Email Bisnis**: business@zipzap.co.id
- **Telepon / WhatsApp**: +62 856-2785-299
- **Kantor Jakarta**: Jl. Bintaro Tengah, RT.3/RW.8, Bintaro, Kec. Pesanggrahan, Jakarta Selatan, DKI Jakarta 12330
- **Production Center Yogyakarta**: Jl. Menayu Lor No.112, Plurugan, Tirtonirmolo, Kec. Kasihan, Bantul, Daerah Istimewa Yogyakarta 55181
