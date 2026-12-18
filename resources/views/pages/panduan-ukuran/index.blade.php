@extends('components.layouts.frontend')

@section('light_hero', '1')
@section('title', 'Panduan Ukuran Kaos, Polo & Kemeja Zipzap - Size Chart Resmi')
@section('og_image', asset('assets/images/og/og-panduan-ukuran-zipzap-v2.webp'))
@section('meta_description', 'Size chart resmi ZIPZAP untuk kaos, polo shirt, dan kemeja ukuran S sampai 6XL. Lengkap dengan cara mengukur dan toleransi ukuran ±1 cm.')

@push('meta')
    @php
        $sizeChartSchema = json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => 'Panduan Ukuran Kaos, Polo & Kemeja Zipzap',
            'description' => 'Size chart resmi ZIPZAP untuk kaos, polo shirt, dan kemeja ukuran S sampai 6XL.',
            'url' => url()->current(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    @endphp
    <script type="application/ld+json">{!! $sizeChartSchema !!}</script>
@endpush

@section('content')
    @php
        $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62' . substr($waNumber, 1);
        }
        $waUrl = 'https://wa.me/' . $waNumber . '?text=' . urlencode('Halo CV Zipzap Corporation, saya ingin konsultasi ukuran kaos/polo/kemeja.');

        $measureSteps = [
            ['title' => 'Tinggi Badan', 'desc' => 'Ukur dari ujung bahu hingga ujung bawah pakaian.'],
            ['title' => 'Lebar Badan', 'desc' => 'Ukur melintang dari ketiak ke ketiak pada bagian dada.'],
            ['title' => 'Panjang Lengan', 'desc' => 'Ukur dari ujung bahu hingga ujung lengan.'],
        ];

        $guides = [
            [
                'image' => 'cara-ukur-tinggi-badan-kaos-zipzap.webp',
                'position' => 'object-center',
                'icon' => 'fa-arrows-up-down',
                'title' => 'Tinggi Badan',
                'desc' => 'Ukur dari ujung bahu atas hingga ujung bawah pakaian.',
            ],
            [
                'image' => 'cara-ukur-lebar-dada-kaos-zipzap.webp',
                'position' => 'object-center',
                'icon' => 'fa-arrows-left-right',
                'title' => 'Lebar Badan',
                'desc' => 'Ukur melintang dari ketiak ke ketiak pada bagian dada.',
            ],
            [
                'image' => 'cara-ukur-lengan-pendek-kaos-zipzap.webp',
                'position' => 'object-center',
                'icon' => 'fa-hand-point-right',
                'title' => 'Lengan Pendek',
                'desc' => 'Ukur dari ujung bahu hingga ujung lengan pendek.',
            ],
            [
                'image' => 'cara-ukur-panjang-lengan-kaos-zipzap.webp',
                'position' => 'object-center',
                'icon' => 'fa-ruler-combined',
                'title' => 'Lengan Panjang',
                'desc' => 'Ukur dari ujung bahu hingga ujung manset lengan panjang.',
            ],
        ];
    @endphp

    @include('pages.panduan-ukuran.sections.hero')
    @include('pages.panduan-ukuran.sections.size-chart')
    @include('pages.panduan-ukuran.sections.tips-pengukuran')
    @include('pages.panduan-ukuran.sections.cta')
@endsection

@push('js')
<script>
    (function () {
        const root = document.querySelector('[data-size-tabs]');
        if (!root) return;
        const tabs = root.querySelectorAll('[data-size-tab]');
        const panels = document.querySelectorAll('[data-size-panel]');
        const images = document.querySelectorAll('[data-size-image]');
        const activeClasses = ['border-brand-red', 'bg-brand-red', 'text-white', 'shadow-red-soft'];
        const inactiveClasses = ['border-gray-200', 'bg-white', 'text-gray-600', 'hover:border-red-200', 'hover:text-brand-red'];

        function selectTab(key, updateUrl) {
            tabs.forEach((tab) => {
                const isActive = tab.dataset.sizeTab === key;
                tab.classList.remove(...activeClasses, ...inactiveClasses);
                tab.classList.add(...(isActive ? activeClasses : inactiveClasses));
                tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });
            panels.forEach((panel) => {
                panel.classList.toggle('hidden', panel.dataset.sizePanel !== key);
            });
            images.forEach((img) => {
                img.classList.toggle('hidden', img.dataset.sizeImage !== key);
            });
            if (updateUrl && window.history.replaceState) {
                const url = new URL(window.location.href);
                url.searchParams.set('kategori', key);
                window.history.replaceState({}, '', url);
            }
        }

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => selectTab(tab.dataset.sizeTab, true));
        });
    })();
</script>
@endpush
