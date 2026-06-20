@extends('layout.frontend')

@section('title', $settings['seo_home_title'] ?? 'Zipzap - Konveksi Kaos, Polo & Seragam Kantor Premium Jakarta')
@section('meta_description', $settings['seo_home_description'] ?? 'Zipzap Corporation adalah vendor konveksi & sablon terbaik di Jakarta. Spesialis produksi kaos custom, polo shirt, kemeja, dan seragam kualitas premium dengan pengerjaan cepat.')

@push('meta')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": ["LocalBusiness", "Organization"],
      "@id": "https://konveksijakarta.co.id/#organization",
      "name": "Konveksi Jakarta",
      "legalName": "CV Zipzap Corporation",
      "alternateName": "Zipzap Corporation",
      "url": "https://konveksijakarta.co.id",
      "logo": {
        "@type": "ImageObject",
        "url": "https://konveksijakarta.co.id/storage/site-assets/logo-zipzap.png"
      },
      "image": "https://konveksijakarta.co.id/storage/site-assets/logo-zipzap.png",
      "slogan": "Corporate Uniform Solution",
      "description": "Konveksi Seragam Jakarta Berkualitas untuk Perusahaan & Instansi",
      "knowsAbout": ["Konveksi Kaos", "Konveksi Polo Shirt", "Produksi Kaos Custom", "Produksi Polo Shirt Custom"],
      "makesOffer": [
        { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Produksi Kaos Custom" } },
        { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Produksi Polo Shirt Custom" } }
      ],
      "telephone": "+6285183089573",
      "foundingDate": "2015",
      "founder": { "@type": "Person", "name": "Rois Sintesa" },
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Jl. Bintaro Tengah, RT.3/RW.8, Bintaro, Kec. Pesanggrahan",
        "addressLocality": "Jakarta Selatan",
        "addressRegion": "DKI Jakarta",
        "postalCode": "12330",
        "addressCountry": "ID"
      },
      "areaServed": ["Jakarta", "Bogor", "Depok", "Tangerang", "Bekasi"],
      "openingHoursSpecification": [
        { "@type": "OpeningHoursSpecification", "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday"], "opens": "08:00", "closes": "16:30" },
        { "@type": "OpeningHoursSpecification", "dayOfWeek": "Saturday", "opens": "08:00", "closes": "14:00" }
      ],
      "sameAs": [
        "https://www.instagram.com/zipzap.cloth/",
        "https://www.tiktok.com/@zipzapcloth",
        "https://web.facebook.com/zipzapcloth",
        "https://www.youtube.com/@zipzapcloth"
      ]
    },
    {
      "@type": "WebSite",
      "@id": "https://konveksijakarta.co.id/#website",
      "url": "https://konveksijakarta.co.id",
      "name": "Konveksi Jakarta",
      "publisher": { "@id": "https://konveksijakarta.co.id/#organization" },
      "potentialAction": {
        "@type": "SearchAction",
        "target": "https://konveksijakarta.co.id/blog?search={search_term_string}",
        "query-input": "required name=search_term_string"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://konveksijakarta.co.id/#webpage",
      "url": "https://konveksijakarta.co.id",
      "name": "Pusat Konveksi Kaos & Seragam Jakarta - Zipzap Corporation",
      "isPartOf": { "@id": "https://konveksijakarta.co.id/#website" },
      "about": { "@id": "https://konveksijakarta.co.id/#organization" }
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Berapa minimal order produksi?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Minimal order mulai dari 12 pcs saja, sudah bisa produksi custom dengan kualitas terbaik. Cocok untuk kebutuhan komunitas, perusahaan, maupun event."
          }
        },
        {
          "@type": "Question",
          "name": "Produk apa saja yang bisa diproduksi?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Kami melayani berbagai kebutuhan seperti kaos, polo shirt, jersey, kemeja, jaket, hoodie, seragam kantor, topi, hingga merchandise custom."
          }
        },
        {
          "@type": "Question",
          "name": "Apakah bisa custom desain sesuai keinginan?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Tentu bisa. Kami menerima desain full custom sesuai kebutuhan dan identitas brand/perusahaan Anda."
          }
        },
        {
          "@type": "Question",
          "name": "Bagaimana sistem pembayarannya?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Pembayaran dilakukan dengan sistem DP (Down Payment) sebelum produksi kemudian pelunasan dilakukan sebelum pengiriman barang. Kami juga menyediakan opsi pembayaran di akhir setelah barang diterima dengan syarat & ketentuan tertentu, sehingga lebih fleksibel dan aman untuk kebutuhan perusahaan atau instansi."
          }
        },
        {
          "@type": "Question",
          "name": "Apakah desain bisa dibantu dibuatkan?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Ya, tim kami siap membantu pembuatan desain secara GRATIS sesuai konsep yang diinginkan."
          }
        },
        {
          "@type": "Question",
          "name": "Berapa biaya pengiriman pesanan?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Biaya pengiriman menyesuaikan dengan lokasi tujuan, berat barang, dan ekspedisi yang digunakan."
          }
        },
        {
          "@type": "Question",
          "name": "Apakah bisa membuat sampel terlebih dahulu?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Bisa. Kami menyediakan opsi pembuatan sampel terlebih dahulu untuk memastikan kualitas sesuai dengan ekspektasi. Biaya sampel bersifat deposit (uang muka) yang nantinya dapat diperhitungkan dalam total pembayaran jika dilanjutkan ke produksi massal."
          }
        },
        {
          "@type": "Question",
          "name": "Berapa lama waktu pengerjaan?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Waktu produksi berkisar antara 3-14 hari kerja, tergantung jenis produk, jumlah pesanan dan tingkat kesulitan desain. Untuk mendapatkan estimasi yang lebih akurat dan sesuai kebutuhan Anda, silakan langsung konsultasi dengan tim Customer Service kami."
          }
        },
        {
          "@type": "Question",
          "name": "Berapa biaya estimasi per pcs?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Harga per pcs sangat fleksibel, tergantung pada jenis bahan, desain dan jumlah order. Silakan hubungi kami untuk penawaran terbaik."
          }
        },
        {
          "@type": "Question",
          "name": "Apakah bisa dikirim ke seluruh Indonesia?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Ya, kami melayani pengiriman ke seluruh Indonesia melalui berbagai mitra ekspedisi terpercaya."
          }
        }
      ]
    }
  ]
}
</script>
@endpush


@section('content')
    @include('components.section.hero')
    @include('components.section.trusted-by')
    @include('components.section.features')
    @include('components.section.product')
    @include('components.section.pricing')
    @include('components.section.contact-cs1')
    @include('components.section.testimonials')
    @include('components.section.faq')
    @include('components.section.blog')
@endsection
