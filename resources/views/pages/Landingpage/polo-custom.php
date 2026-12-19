<?php
declare(strict_types=1);
$waNumber = '6281111111111';
$waLink = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode('Halo ZIPZAP Garment, saya ingin konsultasi pemesanan Kaos Polo Custom.');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tampil Berkelas dengan Kaos Polo Berkualitas | ZIPZAP Garment</title>
  <meta name="description" content="Kaos polo custom untuk uniform dan kebutuhan kerja yang nyaman, berkelas, dan tahan lama. Pilihan tepat untuk perusahaan, instansi, komunitas, dan bisnis di Indonesia." />
  <style>
    :root {
      --red: #d91b23;
      --red-dark: #b31219;
      --green: #16a34a;
      --green-dark: #15803d;
      --dark: #111827;
      --muted: #4b5563;
      --border: #e5e7eb;
      --soft: #f5f5f4;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body { font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; color: var(--dark); background: #fff; line-height: 1.5; overflow-x: hidden; }
    a { text-decoration: none; color: inherit; }
    img { max-width: 100%; display: block; }
    .container { width: 100%; max-width: 1120px; margin: 0 auto; padding: 0 20px; }

    /* Navbar */
    .nav { position: sticky; top: 0; z-index: 50; background: #fff; border-bottom: 1px solid var(--border); }
    .nav-inner { display: flex; align-items: center; justify-content: space-between; height: 68px; gap: 16px; }
    .logo { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 1.15rem; letter-spacing: -0.02em; }
    .logo-badge { width: 34px; height: 34px; border-radius: 50%; background: var(--red); color: #fff; display: grid; place-items: center; font-weight: 900; font-size: 0.9rem; }
    .logo-sub { display: block; font-size: 0.6rem; font-weight: 600; letter-spacing: 0.22em; color: var(--muted); }
    .nav-links { display: none; gap: 24px; font-size: 0.88rem; font-weight: 600; color: #374151; }
    .nav-links a:hover, .nav-links a.active { color: var(--red); }

    /* Green WA Button */
    .btn-wa {
      display: inline-flex; align-items: center; justify-content: center; gap: 8px;
      background: linear-gradient(180deg, #22c55e 0%, var(--green) 100%);
      color: #fff; font-weight: 700; font-size: 0.92rem; padding: 11px 22px;
      border-radius: 999px; box-shadow: 0 6px 18px rgba(22,163,74,0.28);
      transition: transform 0.15s ease, filter 0.15s ease;
    }
    .btn-wa:hover { filter: brightness(1.05); transform: translateY(-1px); }
    .btn-wa-sm { padding: 8px 16px; font-size: 0.82rem; }

    /* Hero */
    .hero {
      padding: 40px 0 0;
      background: radial-gradient(circle at 50% 45%, #ffffff 0%, #eceae6 100%);
      border-bottom: 1px solid var(--border);
    }
    .hero-head { text-align: center; max-width: 760px; margin: 0 auto 24px; }
    .hero-head h1 { font-size: clamp(1.75rem, 4vw, 2.85rem); font-weight: 800; line-height: 1.15; letter-spacing: -0.02em; }
    .hero-head h1 span { color: var(--red); display: block; }
    .red-bar { width: 72px; height: 4px; background: var(--red); border-radius: 999px; margin: 14px auto 0; }

    .hero-body { display: grid; grid-template-columns: 1fr; gap: 24px; align-items: center; }
    .hero-models { display: flex; justify-content: center; align-items: flex-end; }
    .hero-models img { max-height: 340px; object-fit: contain; border-radius: 16px 16px 0 0; }
    .hero-copy { padding-bottom: 32px; }
    .hero-quote {
      border-left: 3px solid var(--red); padding-left: 14px;
      font-size: 0.96rem; color: #1f2937; margin-bottom: 20px;
    }

    /* Trusted Strip */
    .trusted { background: #fff; padding: 20px 0; border-bottom: 1px solid var(--border); }
    .trusted-inner { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; }
    .trusted-title { font-size: 0.85rem; font-weight: 700; color: var(--dark); max-width: 170px; line-height: 1.3; }
    .logos-row { display: flex; flex-wrap: wrap; align-items: center; gap: 22px; font-weight: 800; font-size: 0.9rem; color: #6b7280; }

    /* 4 Value Props */
    .props { padding: 36px 0; background: #fff; }
    .props-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
    .prop-item { display: flex; align-items: flex-start; gap: 12px; }
    .prop-ico {
      width: 38px; height: 38px; shrink: 0; border-radius: 10px;
      border: 1.5px solid #fecaca; background: #fff5f5; color: var(--red);
      display: grid; place-items: center; font-weight: 800; font-size: 1rem; flex-shrink: 0;
    }
    .prop-item h3 { font-size: 0.95rem; font-weight: 800; line-height: 1.25; margin-bottom: 4px; }
    .prop-item p { font-size: 0.8rem; color: var(--muted); }

    /* Lookbook 3 Cards */
    .lookbook { padding: 48px 0; background: #fff; }
    .sec-title { text-align: center; margin-bottom: 30px; }
    .sec-title h2 { font-size: clamp(1.4rem, 3vw, 2rem); font-weight: 800; }
    .look-grid { display: grid; grid-template-columns: 1fr; gap: 20px; }
    .look-card {
      background: var(--soft); border: 1px solid var(--border); border-radius: 16px;
      overflow: hidden; text-align: center; transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .look-card:hover { transform: translateY(-4px); box-shadow: 0 14px 28px -12px rgba(0,0,0,0.12); }
    .look-img { aspect-ratio: 4/5; background: #ebeae6; overflow: hidden; }
    .look-img img { width: 100%; height: 100%; object-fit: cover; }
    .look-body { padding: 18px 16px 22px; }
    .look-body h3 { font-size: 1.15rem; font-weight: 800; margin-bottom: 6px; }
    .look-body p { font-size: 0.84rem; color: var(--muted); }

    /* Pricelist */
    .pricelist { padding: 48px 0 60px; background: #f8fafc; border-top: 1px solid var(--border); }
    .price-grid { display: grid; grid-template-columns: 1fr; gap: 20px; margin-bottom: 22px; }
    .price-card {
      background: #fff; border: 1px solid var(--border); border-radius: 18px;
      padding: 18px; display: grid; grid-template-columns: 0.9fr 1.1fr; gap: 16px; align-items: center;
      box-shadow: 0 10px 24px -12px rgba(0,0,0,0.08);
    }
    .price-img { aspect-ratio: 1/1; border-radius: 12px; overflow: hidden; background: #f1f5f9; }
    .price-img img { width: 100%; height: 100%; object-fit: cover; }
    .p-badge {
      display: inline-block; background: var(--red); color: #fff; font-size: 0.68rem;
      font-weight: 800; padding: 3px 10px; border-radius: 999px; letter-spacing: 0.06em; margin-bottom: 6px;
    }
    .p-amount { font-size: clamp(1.45rem, 3vw, 1.9rem); font-weight: 900; color: var(--red); line-height: 1.1; }
    .p-name { font-size: 0.92rem; font-weight: 700; color: var(--dark); margin: 4px 0 12px; }

    .dl-row { display: grid; grid-template-columns: 1fr; gap: 14px; max-width: 760px; margin: 0 auto; }
    .btn-dark {
      display: flex; align-items: center; justify-content: center; gap: 8px;
      background: #1f2937; color: #fff; font-weight: 700; font-size: 0.84rem;
      padding: 13px 18px; border-radius: 10px; letter-spacing: 0.04em;
    }
    .btn-dark:hover { background: #111827; }

    @media (min-width: 768px) {
      .nav-links { display: flex; }
      .hero-body { grid-template-columns: 1.2fr 0.8fr; }
      .props-grid { grid-template-columns: repeat(4, 1fr); }
      .look-grid, .cust-grid, .variants-grid { grid-template-columns: repeat(3, 1fr); }
      .price-grid, .dl-row, .prod-grid, .print-grid, .news-grid, .consult-box { grid-template-columns: repeat(2, 1fr); }
    }

    /* Section 6-12 Additions */
    .sec-pad { padding: 48px 0; }
    .prod-grid, .print-grid, .news-grid { display: grid; grid-template-columns: 1fr; gap: 20px; }
    .prod-card { background: #fff; border: 1px solid var(--border); border-radius: 16px; overflow: hidden; }
    .prod-card img { width: 100%; aspect-ratio: 16/9; object-fit: cover; }
    .prod-body { padding: 16px 20px; display: flex; gap: 10px; align-items: flex-start; }
    .slash { color: var(--red); font-weight: 900; font-size: 1.5rem; line-height: 1; }
    .prod-body h3 { font-size: 1.05rem; font-weight: 800; margin-bottom: 4px; }
    .prod-body p { font-size: 0.84rem; color: var(--muted); }

    .variants-grid { display: grid; grid-template-columns: 1fr; gap: 20px; align-items: center; }
    .variants-img { border-radius: 16px; overflow: hidden; border: 1px solid var(--border); background: var(--soft); }
    .variants-img img { width: 100%; aspect-ratio: 4/3; object-fit: cover; }
    .acc-list { display: grid; gap: 8px; }
    .acc-item { border: 1px solid var(--border); border-radius: 10px; background: #fff; overflow: hidden; }
    .acc-btn { width: 100%; text-align: left; background: none; border: none; padding: 11px 14px; font-size: 0.88rem; font-weight: 700; cursor: pointer; display: flex; justify-content: space-between; align-items: center; }
    .acc-panel { padding: 0 14px 11px; font-size: 0.82rem; color: var(--muted); display: none; }
    .acc-item.open .acc-panel { display: block; }

    .print-list { display: grid; gap: 12px; }
    .print-btn {
      display: flex; align-items: center; justify-content: space-between; gap: 12px;
      padding: 14px 16px; border: 1px solid var(--border); border-radius: 12px; background: #fff;
      cursor: pointer; text-align: left; width: 100%; transition: border-color 0.2s;
    }
    .print-btn.active { border-color: var(--red); background: #fff5f5; }
    .print-btn h4 { font-size: 0.95rem; font-weight: 800; margin-bottom: 2px; }
    .print-btn p { font-size: 0.8rem; color: var(--muted); }
    .print-preview { border-radius: 16px; overflow: hidden; border: 1px solid var(--border); background: #111827; }
    .print-preview img { width: 100%; aspect-ratio: 16/10; object-fit: cover; }

    .cust-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; }
    .cust-item { border-radius: 12px; overflow: hidden; aspect-ratio: 16/10; border: 1px solid var(--border); }
    .cust-item img { width: 100%; height: 100%; object-fit: cover; }

    .news-card { display: grid; grid-template-columns: 0.45fr 0.55fr; gap: 14px; background: #fff; border: 1px solid var(--border); border-radius: 16px; padding: 14px; align-items: center; }
    .news-card img { width: 100%; aspect-ratio: 4/3; object-fit: cover; border-radius: 10px; }
    .news-card h3 { font-size: 1rem; font-weight: 800; color: var(--red); margin-bottom: 4px; }
    .news-card p { font-size: 0.82rem; color: var(--muted); }

    .consult-box { display: grid; grid-template-columns: 1fr; border-radius: 20px; overflow: hidden; border: 1px solid var(--border); background: #fff; box-shadow: 0 16px 32px -12px rgba(0,0,0,0.1); }
    .consult-left { background: linear-gradient(135deg, var(--red) 0%, var(--red-dark) 100%); color: #fff; padding: 32px 28px; display: flex; flex-direction: column; justify-content: center; }
    .consult-left h2 { font-size: 1.55rem; font-weight: 800; line-height: 1.25; margin-bottom: 10px; }
    .consult-left p { font-size: 0.9rem; color: #fee2e2; }
    .consult-right { padding: 28px; }
    .consult-right h3 { font-size: 1.25rem; font-weight: 800; margin-bottom: 4px; }
    .consult-right .sub { font-size: 0.84rem; color: var(--muted); margin-bottom: 16px; }
    .f-row { display: grid; grid-template-columns: 1fr; gap: 10px; margin-bottom: 12px; }
    .f-input { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.88rem; font-family: inherit; }

    .footer { background: #111827; color: #d1d5db; padding: 22px 0; font-size: 0.84rem; }
    .footer-inner { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; }
  </style>
</head>
<body>

  <header class="nav">
    <div class="container nav-inner">
      <a href="#" class="logo">
        <img src="assets/logo-navbar.webp" alt="ZIPZAP Garment" style="height:36px;width:auto;" />
      </a>
      <nav class="nav-links">
        <a href="#" class="active">Beranda</a>
        <a href="#produk">Produk &amp; Layanan</a>
        <a href="#pricelist">Pricelist</a>
        <a href="#keunggulan">Tentang Kami</a>
        <a href="<?= htmlspecialchars($waLink, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Kontak</a>
      </nav>
      <a href="<?= htmlspecialchars($waLink, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="btn-wa btn-wa-sm">Pesan Sekarang</a>
    </div>
  </header>

  <main>
    <section class="hero">
      <div class="container">
        <div class="hero-head">
          <h1>Tampil Berkelas dengan <span>Kaos Polo Berkualitas</span></h1>
          <div class="red-bar"></div>
        </div>
        <div class="hero-body">
          <div class="hero-models">
            <img src="https://via.placeholder.com/720x420?text=3+Model+Polo+ZIPZAP" alt="Model Kaos Polo Custom ZIPZAP" fetchpriority="high" />
          </div>
          <div class="hero-copy">
            <p class="hero-quote">Kaos polo custom untuk uniform dan kebutuhan kerja yang nyaman, berkelas, dan tahan lama. Pilihan tepat untuk perusahaan, instansi, komunitas, dan bisnis di Indonesia.</p>
            <a href="<?= htmlspecialchars($waLink, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="btn-wa">Pesan Sekarang &rsaquo;</a>
          </div>
        </div>
      </div>
    </section>

    <section class="trusted">
      <div class="container trusted-inner">
        <div class="trusted-title">Dipercaya oleh Berbagai Perusahaan</div>
        <div class="logos-row">
          <span>MULTIPOWER</span>
          <span>KEMENDAG RI</span>
          <span>PiB SERVICES</span>
          <span>Shopee</span>
          <span>BANK BRI</span>
          <span>MAYORA</span>
        </div>
      </div>
    </section>

    <section id="keunggulan" class="props">
      <div class="container props-grid">
        <div class="prop-item">
          <div class="prop-ico">&#9201;</div>
          <div><h3>Garansi Tepat Waktu</h3><p>Pesanan Anda diproses sesuai timeline yang disepakati.</p></div>
        </div>
        <div class="prop-item">
          <div class="prop-ico">&#10003;</div>
          <div><h3>Garansi Hasil Produksi</h3><p>Kualitas produksi konsisten sesuai standar yang ditentukan.</p></div>
        </div>
        <div class="prop-item">
          <div class="prop-ico">&#128085;</div>
          <div><h3>Gratis Sampel Produk</h3><p>Pilih dan cek sampel produk sebelum produksi massal.</p></div>
        </div>
        <div class="prop-item">
          <div class="prop-ico">&#9881;</div>
          <div><h3>Proses Produksi Cepat</h3><p>Didukung lini produksi sendiri yang efisien dan stabil.</p></div>
        </div>
      </div>
    </section>

    <section id="produk" class="lookbook">
      <div class="container">
        <div class="sec-title">
          <h2>Pilih Polo Custom Sesuai Kebutuhan Bisnis Anda</h2>
          <div class="red-bar"></div>
        </div>
        <div class="look-grid">
          <article class="look-card">
            <div class="look-img"><img src="https://via.placeholder.com/500x625?text=Polo+Event" alt="Polo Shirt Event" loading="lazy" /></div>
            <div class="look-body">
              <h3>Event</h3>
              <p>Tampil rapi dan seragam untuk berbagai kebutuhan acara perusahaan, seminar, atau aktivitas brand.</p>
            </div>
          </article>
          <article class="look-card">
            <div class="look-img"><img src="https://via.placeholder.com/500x625?text=Polo+Merchandise" alt="Polo Shirt Merchandise" loading="lazy" /></div>
            <div class="look-body">
              <h3>Merchandise</h3>
              <p>Pilihan polo custom berkualitas untuk merchandise perusahaan, komunitas, atau program promosi.</p>
            </div>
          </article>
          <article class="look-card">
            <div class="look-img"><img src="https://via.placeholder.com/500x625?text=Polo+Seragam" alt="Polo Shirt Seragam" loading="lazy" /></div>
            <div class="look-body">
              <h3>Seragam</h3>
              <p>Seragam kerja yang nyaman, profesional, dan merepresentasikan identitas perusahaan Anda.</p>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section id="pricelist" class="pricelist">
      <div class="container">
        <div class="sec-title">
          <h2>Pricelist Konveksi Polo Custom</h2>
          <div class="red-bar"></div>
        </div>
        <div class="price-grid">
          <div class="price-card">
            <div class="price-img"><img src="https://via.placeholder.com/400x400?text=Lacoste+Pique+24s" alt="Lacoste Pique 24s" loading="lazy" /></div>
            <div>
              <span class="p-badge">POPULAR</span>
              <div class="p-amount">Rp113.000</div>
              <div class="p-name">Lacoste Pique 24s</div>
              <a href="<?= htmlspecialchars($waLink, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="btn-wa btn-wa-sm">Pesan Sekarang &rsaquo;</a>
            </div>
          </div>
          <div class="price-card">
            <div class="price-img"><img src="https://via.placeholder.com/400x400?text=Lacoste+Diamond+30s" alt="Lacoste Diamond 30s" loading="lazy" /></div>
            <div>
              <span class="p-badge">PREMIUM</span>
              <div class="p-amount">Rp119.000</div>
              <div class="p-name">Lacoste Diamond 30s</div>
              <a href="<?= htmlspecialchars($waLink, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="btn-wa btn-wa-sm">Pesan Sekarang &rsaquo;</a>
            </div>
          </div>
        </div>
        <div class="dl-row">
          <a href="<?= htmlspecialchars($waLink, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="btn-dark">&#8595; DOWNLOAD WARNA KAIN</a>
          <a href="<?= htmlspecialchars($waLink, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="btn-dark">&#8595; DOWNLOAD SIZE CHART</a>
        </div>
      </div>
    </section>

    <!-- KEUNGGULAN PRODUKSI -->
    <section class="sec-pad">
      <div class="container prod-grid">
        <div class="prod-card">
          <img src="https://via.placeholder.com/640x360?text=Tim+Produksi+ZIPZAP" alt="Lebih Untung Pesan Lebih Banyak" loading="lazy" />
          <div class="prod-body">
            <span class="slash">/</span>
            <div><h3>Lebih Untung: Pesan Lebih Banyak</h3><p>Produksi efisien, tepat waktu, dan siap kirim ke seluruh Indonesia.</p></div>
          </div>
        </div>
        <div class="prod-card">
          <img src="https://via.placeholder.com/640x360?text=Mesin+Bordir+Komputer" alt="Lebih Rapi Bordir Komputer" loading="lazy" />
          <div class="prod-body">
            <span class="slash">/</span>
            <div><h3>Lebih Rapi: Bordir Komputer</h3><p>Hasil bordir konsisten, tahan lama, dan representatif untuk identitas perusahaan Anda.</p></div>
          </div>
        </div>
      </div>
    </section>

    <!-- ALL POLO CUSTOM SHIRT VARIANTS -->
    <section class="sec-pad" style="background:#f8fafc;border-top:1px solid var(--border);">
      <div class="container">
        <div class="sec-title">
          <h2>All Polo Custom Shirt Variants</h2>
          <div class="red-bar"></div>
        </div>
        <div class="variants-grid">
          <div class="variants-img"><img src="https://via.placeholder.com/500x375?text=Variaty+%26+All+Basic" alt="Varian Polo Shirt Custom" loading="lazy" /></div>
          <p style="font-size:0.94rem;color:var(--muted);">Beragam pilihan model polo shirt yang dapat disesuaikan dengan kebutuhan brand, perusahaan, atau instansi Anda.</p>
          <div class="acc-list">
            <div class="acc-item open"><button type="button" class="acc-btn">All Basic Polo Shirt <span>&#9662;</span></button><div class="acc-panel">Model polo klasik yang rapi dan serbaguna untuk seragam harian.</div></div>
            <div class="acc-item"><button type="button" class="acc-btn">Polo Shirt Lacoste Pique (standar) <span>&#9662;</span></button><div class="acc-panel">Standar pangsa pasar dengan tekstur rajut pique yang adem.</div></div>
            <div class="acc-item"><button type="button" class="acc-btn">Variaty Polo Shirt <span>&#9662;</span></button><div class="acc-panel">Kombinasi panel warna dinamis untuk identitas event &amp; brand.</div></div>
            <div class="acc-item"><button type="button" class="acc-btn">Raglan/Combi Polo Shirt <span>&#9662;</span></button><div class="acc-panel">Potongan lengan raglan sporty dan modern.</div></div>
            <div class="acc-item"><button type="button" class="acc-btn">Oxfort Polo Shirt <span>&#9662;</span></button><div class="acc-panel">Tampilan lebih formal dan berstruktur untuk kantor.</div></div>
            <div class="acc-item"><button type="button" class="acc-btn">Polo Shirt Full Print <span>&#9662;</span></button><div class="acc-panel">Sublimasi full-color bebas desain tanpa batas warna.</div></div>
          </div>
        </div>
      </div>
    </section>

    <!-- BEST PRINTING CHOICES -->
    <section class="sec-pad">
      <div class="container">
        <div class="sec-title">
          <h2>Best Printing Choices Konveksi Polo</h2>
          <div class="red-bar"></div>
        </div>
        <div class="print-grid">
          <div class="print-list">
            <button type="button" class="print-btn active" data-img="https://via.placeholder.com/640x400?text=Bordir+Komputer">
              <div><h4>Bordir Komputer</h4><p>Hasil bordir rapi, konsisten, dan tahan lama untuk tampilan profesional.</p></div><span>&rsaquo;</span>
            </button>
            <button type="button" class="print-btn" data-img="https://via.placeholder.com/640x400?text=Sablon+Manual">
              <div><h4>Sablon Manual</h4><p>Pilihan sablon ekonomis dengan hasil warna yang tajam dan solid.</p></div><span>&rsaquo;</span>
            </button>
            <button type="button" class="print-btn" data-img="https://via.placeholder.com/640x400?text=Sablon+DTF">
              <div><h4>Sablon DTF</h4><p>Cetak desain full color, detail tinggi, dan awet di berbagai bahan polo.</p></div><span>&rsaquo;</span>
            </button>
          </div>
          <div class="print-preview"><img id="print-img" src="https://via.placeholder.com/640x400?text=Bordir+Komputer" alt="Teknik Printing Polo" loading="lazy" /></div>
        </div>
      </div>
    </section>

    <!-- HAPPY CUSTOMER -->
    <section class="sec-pad" style="background:#f8fafc;border-top:1px solid var(--border);">
      <div class="container">
        <div class="sec-title">
          <h2>Happy Customer</h2>
          <div class="red-bar"></div>
        </div>
        <div class="cust-grid">
          <div class="cust-item"><img src="https://via.placeholder.com/500x312?text=Customer+1" alt="Happy Customer 1" loading="lazy" /></div>
          <div class="cust-item"><img src="https://via.placeholder.com/500x312?text=Customer+2" alt="Happy Customer 2" loading="lazy" /></div>
          <div class="cust-item"><img src="https://via.placeholder.com/500x312?text=Customer+3" alt="Happy Customer 3" loading="lazy" /></div>
          <div class="cust-item"><img src="https://via.placeholder.com/500x312?text=Customer+4" alt="Happy Customer 4" loading="lazy" /></div>
          <div class="cust-item"><img src="https://via.placeholder.com/500x312?text=Customer+5" alt="Happy Customer 5" loading="lazy" /></div>
          <div class="cust-item"><img src="https://via.placeholder.com/500x312?text=Customer+6" alt="Happy Customer 6" loading="lazy" /></div>
        </div>
      </div>
    </section>

    <!-- GOOD NEWS -->
    <section class="sec-pad">
      <div class="container">
        <div class="sec-title">
          <h2>Good News</h2>
          <div class="red-bar"></div>
        </div>
        <div class="news-grid">
          <div class="news-card">
            <img src="https://via.placeholder.com/400x300?text=Charity+Program" alt="Zipzap Charity Program" loading="lazy" />
            <div><h3>Zipzap Charity Program</h3><p>Program kepedulian sosial kami untuk memberikan dukungan bagi masyarakat dan lingkungan di sekitar.</p></div>
          </div>
          <div class="news-card">
            <img src="https://via.placeholder.com/400x300?text=Free+Membership" alt="Free Membership" loading="lazy" />
            <div><h3>Free Membership</h3><p>Dapatkan akses ke program membership eksklusif Zipzap dengan berbagai kemudahan dan info terbaru.</p></div>
          </div>
        </div>
      </div>
    </section>

    <!-- FORM KONSULTASI -->
    <section id="konsultasi" class="sec-pad" style="background:#f8fafc;border-top:1px solid var(--border);">
      <div class="container">
        <div class="consult-box">
          <div class="consult-left">
            <h2>Produk Bergaransi, Pelayanan Prima</h2>
            <p>Kami memberikan jaminan kualitas produksi dan ketepatan waktu. Didukung layanan konsultasi yang responsif, ramah, dan siap membantu kebutuhan polo custom Anda.</p>
          </div>
          <div class="consult-right">
            <h3>Konsultasi Produksi Clothing</h3>
            <p class="sub">Konsultasikan kebutuhan polo shirt custom Anda.</p>
            <form id="polo-form" data-wa="<?= htmlspecialchars($waNumber, ENT_QUOTES, 'UTF-8') ?>">
              <div class="f-row"><input type="text" id="f-nama" class="f-input" placeholder="Masukkan nama lengkap Anda *" required /></div>
              <div class="f-row"><input type="text" id="f-perusahaan" class="f-input" placeholder="Masukkan nama perusahaan/instansi" /></div>
              <div class="f-row"><input type="email" id="f-email" class="f-input" placeholder="Masukkan email Anda *" required /></div>
              <div class="f-row">
                <select id="f-produk" class="f-input" required>
                  <option value="Polo Lacoste Pique 24s">Polo Lacoste Pique 24s</option>
                  <option value="Polo Lacoste Diamond 30s">Polo Lacoste Diamond 30s</option>
                  <option value="Polo Custom Lainnya">Polo Custom Lainnya</option>
                </select>
              </div>
              <button type="submit" class="btn-wa" style="width:100%;border:none;cursor:pointer;">Konsultasi Sekarang</button>
            </form>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container footer-inner">
      <div style="font-weight:800;color:#fff;">ZIPZAP GARMENT</div>
      <div>Beranda &middot; Produk &amp; Layanan &middot; Pricelist &middot; Tentang Kami &middot; Kontak</div>
      <div>&copy; <?= date('Y') ?> PT ZIPZAP Garment Indonesia</div>
    </div>
  </footer>

  <script>
    document.querySelectorAll('.acc-btn').forEach(btn => {
      btn.addEventListener('click', () => btn.closest('.acc-item').classList.toggle('open'));
    });
    document.querySelectorAll('.print-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.print-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('print-img').src = btn.dataset.img;
      });
    });
    document.getElementById('polo-form').addEventListener('submit', e => {
      e.preventDefault();
      const n = document.getElementById('f-nama').value.trim();
      const p = document.getElementById('f-perusahaan').value.trim();
      const pr = document.getElementById('f-produk').value;
      const wa = e.target.dataset.wa;
      const msg = `Halo ZIPZAP, saya ${n}${p ? ' dari ' + p : ''}. Saya ingin konsultasi produksi ${pr}.`;
      window.open(`https://wa.me/${wa}?text=${encodeURIComponent(msg)}`, '_blank', 'noopener');
    });
  </script>
</body>
</html>
