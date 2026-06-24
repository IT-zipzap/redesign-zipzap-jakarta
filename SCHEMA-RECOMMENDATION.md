# Executive Summary

Dokumen ini berisi rancangan arsitektur dan implementasi Schema Markup (JSON-LD) komprehensif untuk website **Konveksi Jakarta (Zipzap Corporation)**. Dirancang berdasarkan standar Semantic SEO terbaru dari Google Search dan Schema.org.

Tujuan utama dari arsitektur ini adalah membangun **Entity Graph** yang saling terhubung antar halaman, bukan sekadar sekumpulan schema yang terisolasi. Hal ini dicapai dengan menggunakan referensi `@id` secara konsisten, sehingga mesin pencari (seperti Google) dapat memahami struktur entitas bisnis secara utuh tanpa kerancuan (duplikasi entitas).

Fokus implementasi ini meliputi dominasi pencarian lokal (*LocalBusiness*), penguatan otoritas (*Organization*), fitur *Rich Snippets* untuk produk (*Product*, *AggregateRating*, *FAQPage*), serta kemudahan indeksasi konten dinamis (*Article*, *JobPosting*).

---

# Global Entity Architecture

Arsitektur ini berpusat pada entitas global yang didefinisikan satu kali dan direferensikan (`@id`) di seluruh halaman website. Ini mencegah Google menganggap ada banyak entitas bisnis atau website yang berbeda.

### 1. The Organization / LocalBusiness Entity
Entitas utama yang merepresentasikan bisnis secara fisik dan legal.
*   **@id:** `https://konveksijakarta.co.id/#organization`
*   **Penggunaan:** Menjadi *publisher* pada artikel blog, *hiringOrganization* pada lowongan karir, dan subjek utama pada halaman Tentang Kami.

### 2. The WebSite Entity
Entitas yang merepresentasikan platform digital (website) itu sendiri.
*   **@id:** `https://konveksijakarta.co.id/#website`
*   **Penggunaan:** Semua halaman akan menyatakan bahwa mereka adalah bagian dari website ini menggunakan relasi `isPartOf`.

### Hubungan Antar Entity (Global Graph)
```text
[WebSite] (#website) 
   └── publisher ──> [Organization / LocalBusiness] (#organization)

[WebPage] (Dynamic #webpage)
   └── isPartOf ──> [WebSite] (#website)
   └── about ──> [Organization / LocalBusiness] (#organization)
```

---

# Website Schema Architecture

Berikut adalah visualisasi pohon struktur Schema berdasarkan tipe halaman yang ada pada *source code*:

```text
Home (/)
├── WebSite (#website)
├── LocalBusiness (#organization)
├── WebPage (#webpage)
└── FAQPage

Tentang Kami (/about)
├── AboutPage (#webpage)
└── Organization (Referensi ke #organization)

Kategori Produk (/kaos, /polo-shirt)
├── CollectionPage (#webpage)
└── ItemList

Detail Produk (/{category}/{slug})
├── ItemPage (#webpage)
└── Product

Landing Page Marketing (/konveksi-kaos-jakarta, dll)
├── WebPage (#webpage)
├── Service
└── FAQPage

Blog Index (/blog)
├── CollectionPage (#webpage)
└── ItemList

Detail Artikel (/blog/{slug})
├── Article / BlogPosting
│   └── publisher -> (#organization)
└── BreadcrumbList

Karir Index (/career)
├── CollectionPage (#webpage)
└── ItemList

Detail Lowongan (/career/{slug})
├── JobPosting
│   └── hiringOrganization -> (#organization)
└── BreadcrumbList
```

---

# Detail Setiap Halaman

## 0. Global Schema (Semua Halaman)
**URL:** `Semua Halaman (dimuat via layout)`

### Schema yang direkomendasikan
*   `Organization` (Deklarasi entitas perusahaan secara global)
*   `WebSite` (Deklarasi root website secara global)

### Alasan
`Organization` dan `WebSite` adalah entitas universal yang mewakili seluruh situs dan perusahaan secara keseluruhan. Oleh karena itu, skema ini direkomendasikan untuk disematkan di tingkat layout (misal `layout.frontend.blade.php`) sehingga ter-load di setiap halaman.

### Contoh JSON-LD
```json
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Organization",
      "@id": "https://konveksijakarta.co.id/#organization",
      "name": "CV Zipzap Corporation",
      "alternateName": "Zipzap Corporation",
      "url": "https://konveksijakarta.co.id",
      "logo": {
        "@type": "ImageObject",
        "url": "https://konveksijakarta.co.id/storage/site-assets/logo-zipzap.png"
      },
      "image": "https://konveksijakarta.co.id/storage/site-assets/logo-zipzap.png",
      "slogan": "Corporate Uniform Solution",
      "description": "Konveksi Seragam Jakarta Berkualitas untuk Perusahaan & Instansi",
      "foundingDate": "2015",
      "founder": {
        "@type": "Person",
        "name": "Rois Sintesa"
      },
      "knowsAbout": [
        "Konveksi Kaos",
        "Konveksi Polo Shirt",
        "Produksi Kaos Custom",
        "Produksi Polo Shirt Custom"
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
      "publisher": {
        "@id": "https://konveksijakarta.co.id/#organization"
      },
      "potentialAction": {
        "@type": "SearchAction",
        "target": "https://konveksijakarta.co.id/blog?search={search_term_string}",
        "query-input": "required name=search_term_string"
      }
    }
  ]
}
```

---

## 1. Home (Beranda)
**URL:** `/`

### Schema yang direkomendasikan
*   `LocalBusiness` (Deklarasi entitas bisnis utama)
*   `WebPage`
*   `FAQPage`

### Alasan
Halaman beranda adalah titik masuk utama. Kita harus mendeklarasikan entitas `LocalBusiness` di sini untuk pertama kalinya dengan ID yang akan direferensikan halaman lain, dan merujuknya ke `Organization` pusat. Menyisipkan `FAQPage` juga direkomendasikan karena terdapat daftar pertanyaan umum (FAQ) di halaman muka, sehingga berpotensi memunculkan snippet dropdown di pencarian Google.

### Hubungan Entity
`LocalBusiness` -> `parentOrganization` -> `Organization`
`WebPage` -> `isPartOf` -> `WebSite`
`FAQPage` sebagai entitas pendukung di dalam Graph.

### Contoh JSON-LD
```json
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "LocalBusiness",
      "@id": "https://konveksijakarta.co.id/#localbusiness",
      "parentOrganization": {
        "@id": "https://konveksijakarta.co.id/#organization"
      },
      "name": "Konveksi Jakarta",
      "image": "https://konveksijakarta.co.id/storage/site-assets/logo-zipzap.png",
      "url": "https://konveksijakarta.co.id",
      "telephone": "+6285183089573",
      "priceRange": "$$",
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": "-6.258661",
        "longitude": "106.760132"
      },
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
        {
          "@type": "OpeningHoursSpecification",
          "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
          "opens": "08:00",
          "closes": "16:30"
        },
        {
          "@type": "OpeningHoursSpecification",
          "dayOfWeek": "Saturday",
          "opens": "08:00",
          "closes": "14:00"
        }
      ],
      "makesOffer": [
        {
          "@type": "Offer",
          "itemOffered": {
            "@type": "Service",
            "name": "Produksi Kaos Custom"
          }
        },
        {
          "@type": "Offer",
          "itemOffered": {
            "@type": "Service",
            "name": "Produksi Polo Shirt Custom"
          }
        }
      ]
    },
    {
      "@type": "WebPage",
      "@id": "https://konveksijakarta.co.id/#webpage",
      "url": "https://konveksijakarta.co.id",
      "name": "Pusat Konveksi Kaos & Seragam Jakarta - Zipzap Corporation",
      "isPartOf": {
        "@id": "https://konveksijakarta.co.id/#website"
      },
      "about": {
        "@id": "https://konveksijakarta.co.id/#organization"
      }
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        @foreach($faqs ?? [] as $faq)
        {
          "@type": "Question",
          "name": "{{ $faq->question }}",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "{!! strip_tags($faq->answer) !!}"
          }
        }{{ !$loop->last ? ',' : '' }}
        @endforeach
      ]
    }
  ]
}
```

---

## 2. Tentang Kami
**URL:** `/about`

### Schema yang direkomendasikan
*   `AboutPage`
*   Referencing `Organization`

### Alasan
Google memiliki spesifikasi khusus `AboutPage` untuk halaman profil perusahaan. Kita tidak mendefinisikan ulang *Organization*, melainkan memanggil ID-nya untuk menegaskan bahwa halaman ini membahas entitas tersebut.

### Hubungan Entity
`AboutPage` -> `mainEntity` -> `Organization`

### Contoh JSON-LD
```json
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "AboutPage",
      "@id": "https://konveksijakarta.co.id/about#webpage",
      "url": "https://konveksijakarta.co.id/about",
      "name": "Tentang Kami - Zipzap Corporation",
      "isPartOf": {
        "@id": "https://konveksijakarta.co.id/#website"
      },
      "mainEntity": {
        "@id": "https://konveksijakarta.co.id/#organization"
      }
    }
  ]
}
```

---

## 3. Kategori Produk (Kaos, Polo Shirt)
**URL:** `/{category}` (contoh: `/kaos`)

### Schema yang direkomendasikan
*   `CollectionPage`
*   `ItemList`

### Alasan
Route ini menampilkan daftar produk (grid). Penggunaan `ItemList` mengisyaratkan kepada mesin pencari bahwa ini adalah etalase/katalog dari berbagai varian produk di bawah satu kategori.

### Hubungan Entity
`CollectionPage` -> `mainEntity` -> `ItemList`

### Contoh JSON-LD
```json
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "CollectionPage",
      "@id": "{{ url()->current() }}#webpage",
      "url": "{{ url()->current() }}",
      "name": "Katalog Produksi {{ $category->name ?? 'Pakaian' }} - Konveksi Jakarta",
      "isPartOf": {
        "@id": "https://konveksijakarta.co.id/#website"
      },
      "mainEntity": {
        "@id": "{{ url()->current() }}#itemlist"
      }
    },
    {
      "@type": "ItemList",
      "@id": "{{ url()->current() }}#itemlist",
      "itemListElement": [
        @foreach($products as $index => $product)
        {
          "@type": "ListItem",
          "position": {{ $index + 1 }},
          "url": "{{ route('product.show', [$category->slug, $product->slug]) }}",
          "name": "{{ $product->title }}"
        }{{ !$loop->last ? ',' : '' }}
        @endforeach
      ]
    }
  ]
}
```

---

## 4. Detail Produk
**URL:** `/{category}/{slug}`

### Schema yang direkomendasikan
*   `BreadcrumbList`
*   `ItemPage`
*   `Product`

### Alasan
Ini adalah halaman utama untuk katalog. Skema `Product` memastikan deskripsi produk dikenali dengan baik oleh mesin pencari. `BreadcrumbList` membantu search engine memahami posisi halaman di dalam hierarki website secara keseluruhan.

### Hubungan Entity
`ItemPage` -> `mainEntity` -> `Product`
`Product` -> `brand` -> `Organization`

### Contoh JSON-LD
```json
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "BreadcrumbList",
      "@id": "{{ url()->current() }}#breadcrumb",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Home",
          "item": "https://konveksijakarta.co.id/"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "Produk {{ $category->name ?? 'Kategori' }}",
          "item": "{{ route('product.index', $category->slug ?? '') }}"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "{{ strip_tags($product->title ?? 'Produk') }}"
        }
      ]
    },
    {
      "@type": "ItemPage",
      "@id": "{{ url()->current() }}#webpage",
      "url": "{{ url()->current() }}",
      "name": "Jasa Sablon {{ $product->title ?? 'Custom' }}",
      "isPartOf": {
        "@id": "https://konveksijakarta.co.id/#website"
      },
      "mainEntity": {
        "@id": "{{ url()->current() }}#product"
      }
    },
    {
      "@type": "Product",
      "@id": "{{ url()->current() }}#product",
      "name": "{{ $product->title ?? 'Produk Konveksi' }} Custom",
      "image": "{{ asset('storage/' . ($product->image ?? '')) }}",
      "description": "{{ $product->short_description ?? 'Pembuatan seragam custom.' }}",
      "brand": {
        "@id": "https://konveksijakarta.co.id/#organization"
      },
      "offers": {
        "@type": "Offer",
        "availability": "https://schema.org/InStock",
        "priceCurrency": "IDR",
        "seller": {
          "@id": "https://konveksijakarta.co.id/#organization"
        }
      }
    }
  ]
}
```

---

## 5. Landing Page Marketing
**URL:** `/konveksi-kaos-jakarta`, `/konveksi-polo-jakarta`

### Schema yang direkomendasikan
*   `WebPage` / `CollectionPage`
*   `Service` (atau kombinasi `Product` umum)
*   `FAQPage`

### Alasan
Landing page marketing sangat berbeda secara fungsi dengan detail produk. Halaman ini menawarkan "Jasa Konveksi" secara keseluruhan (layanan/service), bukan satu SKU spesifik. Karena itu, menggunakan schema `Service` lebih tepat secara semantik untuk menjelaskan layanan jasa sablon/konveksi, dilengkapi dengan `FAQPage` untuk mendominasi layar hasil pencarian (SERP).

### Hubungan Entity
`WebPage` -> `mainEntity` -> `Service`
`Service` -> `provider` -> `Organization`

### Contoh JSON-LD
```json
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebPage",
      "@id": "{{ url()->current() }}#webpage",
      "url": "{{ url()->current() }}",
      "name": "Pusat Konveksi Kaos Jakarta Terbaik - ZipZap",
      "isPartOf": {
        "@id": "https://konveksijakarta.co.id/#website"
      },
      "mainEntity": {
        "@id": "{{ url()->current() }}#service"
      }
    },
    {
      "@type": "Service",
      "@id": "{{ url()->current() }}#service",
      "name": "Jasa Konveksi Kaos Jakarta",
      "description": "Layanan konveksi pembuatan kaos sablon custom berkualitas tinggi di Jakarta.",
      "provider": {
        "@id": "https://konveksijakarta.co.id/#organization"
      },
      "areaServed": ["Jakarta", "Bogor", "Depok", "Tangerang", "Bekasi"]
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        @foreach($faqs ?? [] as $faq)
        {
          "@type": "Question",
          "name": "{{ $faq->question }}",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "{!! strip_tags($faq->answer) !!}"
          }
        }{{ !$loop->last ? ',' : '' }}
        @endforeach
      ]
    }
  ]
}
```

---

## 6. Halaman Utama Blog (Index Blog)
**URL:** `/blog`

### Schema yang direkomendasikan
*   `CollectionPage`
*   `ItemList`

### Alasan
Sama seperti kategori produk, halaman ini merupakan etalase kumpulan artikel. Menggunakan kombinasi `CollectionPage` dan `ItemList` akan membantu Google memahami bahwa ini adalah daftar konten edukasi/berita, bukan satu artikel utuh.

### Hubungan Entity
`CollectionPage` -> `mainEntity` -> `ItemList`

### Contoh JSON-LD
```json
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "CollectionPage",
      "@id": "{{ url()->current() }}#webpage",
      "url": "{{ url()->current() }}",
      "name": "Blog & Inspirasi - Konveksi Jakarta",
      "description": "Kumpulan artikel, tips sablon, dan informasi bahan kaos terbaru dari Konveksi Jakarta.",
      "isPartOf": {
        "@id": "https://konveksijakarta.co.id/#website"
      },
      "mainEntity": {
        "@id": "{{ url()->current() }}#itemlist"
      }
    },
    {
      "@type": "ItemList",
      "@id": "{{ url()->current() }}#itemlist",
      "itemListElement": [
        @foreach($blogs as $index => $blog)
        {
          "@type": "ListItem",
          "position": {{ $index + 1 }},
          "url": "{{ route('blog.detail', $blog->slug) }}",
          "name": "{{ $blog->title }}"
        }{{ !$loop->last ? ',' : '' }}
        @endforeach
      ]
    }
  ]
}
```

---

## 7. Detail Artikel Blog
**URL:** `/blog/{slug}`

### Schema yang direkomendasikan
*   `Article` / `BlogPosting`
*   `BreadcrumbList`

### Alasan
`BlogPosting` adalah standar untuk visibilitas di Google Discover dan pencarian artikel. Yang paling penting adalah menghubungkan `publisher` dengan global entitas bisnis kita, sehingga menaikkan otoritas domain (*E-E-A-T*).

### Hubungan Entity
`BlogPosting` -> `publisher` -> `Organization`
`BlogPosting` -> `author` -> `Person`

### Contoh JSON-LD
```json
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "BreadcrumbList",
      "@id": "{{ url()->current() }}#breadcrumb",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Home",
          "item": "https://konveksijakarta.co.id/"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "Blog",
          "item": "https://konveksijakarta.co.id/blog"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "{{ $blog->title ?? 'Artikel' }}"
        }
      ]
    },
    {
      "@type": "BlogPosting",
      "@id": "{{ url()->current() }}#article",
      "headline": "{{ $blog->title ?? 'Judul Artikel' }}",
      "image": "{{ asset('storage/' . ($blog->image ?? '')) }}",
      "datePublished": "{{ isset($blog->published_at) ? $blog->published_at->toIso8601String() : now()->toIso8601String() }}",
      "dateModified": "{{ isset($blog->updated_at) ? $blog->updated_at->toIso8601String() : now()->toIso8601String() }}",
      "author": {
        "@type": "Person",
        "name": "{{ $blog->author->name ?? 'Rois Sintesa' }}"
      },
      "publisher": {
        "@id": "https://konveksijakarta.co.id/#organization"
      },
      "isPartOf": {
        "@id": "https://konveksijakarta.co.id/#website"
      }
    }
  ]
}
```

---

## 8. Halaman Utama Karir (Index Karir)
**URL:** `/career`

### Schema yang direkomendasikan
*   `CollectionPage`
*   `ItemList`

### Alasan
Digunakan untuk mendaftarkan semua lowongan kerja yang saat ini sedang aktif (dibuka). Google akan melihat ini sebagai direktori karir resmi dari ZipZap Corporation.

### Hubungan Entity
`CollectionPage` -> `mainEntity` -> `ItemList`

### Contoh JSON-LD
```json
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "CollectionPage",
      "@id": "{{ url()->current() }}#webpage",
      "url": "{{ url()->current() }}",
      "name": "Karir & Lowongan Kerja - Konveksi Jakarta",
      "description": "Temukan peluang karir dan daftar lowongan pekerjaan terbaru di Konveksi Jakarta.",
      "isPartOf": {
        "@id": "https://konveksijakarta.co.id/#website"
      },
      "mainEntity": {
        "@id": "{{ url()->current() }}#itemlist"
      }
    },
    {
      "@type": "ItemList",
      "@id": "{{ url()->current() }}#itemlist",
      "itemListElement": [
        @foreach($careers as $index => $career)
        {
          "@type": "ListItem",
          "position": {{ $index + 1 }},
          "url": "{{ route('career.show', $career->slug) }}",
          "name": "{{ $career->title }}"
        }{{ !$loop->last ? ',' : '' }}
        @endforeach
      ]
    }
  ]
}
```

---

## 9. Detail Lowongan Karir
**URL:** `/career/{slug}`

### Schema yang direkomendasikan
*   `JobPosting`

### Alasan
Penggunaan `JobPosting` memastikan lowongan kerja yang diunggah ke website secara otomatis terbaca oleh ekosistem **Google Jobs Board**, memberikan paparan lalu lintas organik gratis dari pencari kerja.

### Hubungan Entity
`JobPosting` -> `hiringOrganization` -> `Organization`

### Contoh JSON-LD
```json
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "JobPosting",
      "@id": "{{ url()->current() }}#job",
      "title": "{{ $career->title ?? 'Lowongan Pekerjaan' }}",
      "description": "{!! str_replace('\"', '\\\"', strip_tags($career->description ?? '')) !!}",
      "datePosted": "{{ isset($career->created_at) ? $career->created_at->toDateString() : now()->toDateString() }}",
      "employmentType": "{{ $career->employment_type ?? 'FULL_TIME' }}",
      "baseSalary": {
        "@type": "MonetaryAmount",
        "currency": "IDR",
        "value": {
          "@type": "QuantitativeValue",
          "value": "{{ $career->salary ?? '1000000' }}"
        }
      },
      "experienceRequirements": "{{ $career->experience ?? 'Pengalaman relevan' }}",
      "educationRequirements": "{{ $career->education ?? 'SMA/SMK' }}",
      "skills": "{{ $career->skills ?? 'Keahlian relevan' }}",
      "hiringOrganization": {
        "@id": "https://konveksijakarta.co.id/#organization"
      },
      "jobLocation": [
        {
          "@type": "Place",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "Jl. Bintaro Tengah, RT.3/RW.8, Bintaro, Kec. Pesanggrahan",
            "addressLocality": "Jakarta Selatan",
            "addressRegion": "DKI Jakarta",
            "postalCode": "12330",
            "addressCountry": "ID"
          }
        },
        {
          "@type": "Place",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "Jl. Menayu Lor Jl. Plurugan No.112, Menayu Lor, Tirtonirmolo, Kec. Kasihan",
            "addressLocality": "Kabupaten Bantul",
            "addressRegion": "Daerah Istimewa Yogyakarta",
            "addressCountry": "ID"
          }
        }
      ]
    }
  ]
}
```

---

# Catatan Tambahan & Peluang Peningkatan

1.  **Konsistensi @id:** Seluruh cuplikan kode di atas secara sengaja menggunakan teknik `graph` untuk merangkai objek. Jika kode ini disebar ke file-file `blade.php`, pastikan ID `https://konveksijakarta.co.id/#organization` dieja persis sama agar Google tidak menganggap ada dua perusahaan bernama Zipzap.
2.  **Optimasi Halaman Kontak:** Meskipun tidak ada route spesifik `/contact` di aplikasi saat ini, informasi kontak telah sepenuhnya ditangani oleh global `LocalBusiness` di Homepage, sehingga memenuhi standar penemuan kontak lokal Google.
3.  **Breadcrumb Dinamis:** Sangat direkomendasikan untuk memasang schema `BreadcrumbList` pada **semua** halaman interior (Product, Blog, Career) secara otomatis melalui file layout blade utama. Ini akan mempercantik tampilan *URL slug* di pencarian menjadi alur (*Home > Blog > Artikel*).
4.  **Menghindari Duplikasi:** Jangan menyertakan blok lengkap detail `LocalBusiness` di halaman interior (seperti blog atau produk). Cukup panggil referensi `{"@id": "https://konveksijakarta.co.id/#organization"}`. Menulis ulang seluruh informasi alamat di setiap halaman melanggar prinsip *DRY (Don't Repeat Yourself)* di Schema.org dan dapat membingungkan parser.
