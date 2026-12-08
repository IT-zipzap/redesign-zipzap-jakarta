@php
    $badge = $badge ?? 'ZIPZAP';
    $title = $title ?? '';
    $titleHighlight = $titleHighlight ?? null;
    $description = $description ?? null;
    $breadcrumbLabel = $breadcrumbLabel ?? $title;
    $ctaText = $ctaText ?? null;
    $ctaUrl = $ctaUrl ?? null;
    $ctaIcon = $ctaIcon ?? 'fa-brands fa-whatsapp';
@endphp

<section class="relative overflow-hidden bg-white pt-28 pb-10 sm:pt-32 sm:pb-14">
    <div class="pointer-events-none absolute -top-28 -left-28 h-72 w-72 rounded-full bg-red-100/50 blur-3xl"></div>
    <div class="pointer-events-none absolute bottom-0 right-0 h-64 w-64 rounded-full bg-rose-50/60 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-gray-500">
            <ol class="flex flex-wrap items-center gap-1.5">
                <li><a href="{{ url('/') }}" class="hover:text-brand-red transition-colors">Beranda</a></li>
                <li aria-hidden="true" class="text-gray-300">/</li>
                <li class="font-semibold text-gray-800" aria-current="page">{{ $breadcrumbLabel }}</li>
            </ol>
        </nav>

        <div class="mt-8 max-w-3xl">
            <span class="inline-flex items-center gap-2 rounded-full bg-brand-lightRed border border-red-200/80 px-4 py-1.5 text-[11px] sm:text-xs font-extrabold uppercase tracking-wider text-brand-red">
                <span class="h-1.5 w-1.5 rounded-full bg-brand-red"></span>
                {{ $badge }}
            </span>

            <h1 class="mt-4 text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-[1.12] tracking-tight text-gray-900">
                {{ $title }}
                @if($titleHighlight)
                    <span class="text-brand-red">{{ $titleHighlight }}</span>
                @endif
            </h1>

            @if($description)
                <p class="mt-4 max-w-2xl text-sm sm:text-base leading-relaxed text-gray-600">{{ $description }}</p>
            @endif

            @if($ctaText && $ctaUrl)
                <div class="mt-7">
                    <a href="{{ $ctaUrl }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-red px-6 py-3.5 text-xs font-extrabold uppercase tracking-wider text-white shadow-red-glow hover:bg-brand-darkRed transition-colors">
                        <i class="{{ $ctaIcon }}"></i>
                        <span>{{ $ctaText }}</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
</section>
