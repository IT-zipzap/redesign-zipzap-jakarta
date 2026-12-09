    <section class="relative z-10 -mt-6 lg:-mt-12 pb-12 lg:pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach([
                    ['icon' => 'fa-brands fa-whatsapp', 'label' => 'WhatsApp', 'value' => '+62 819-1137-7827', 'url' => $waUrl, 'external' => true],
                    ['icon' => 'fa-solid fa-envelope', 'label' => 'Email', 'value' => 'business@zipzap.co.id', 'url' => 'mailto:business@zipzap.co.id', 'external' => false],
                    ['icon' => 'fa-solid fa-phone', 'label' => 'Telepon', 'value' => '+62 856-2785-299', 'url' => 'tel:+628562785299', 'external' => false],
                    ['icon' => 'fa-solid fa-clock', 'label' => 'Jam Operasional', 'value' => 'Sen-Jum 08:30-16:30, Sabtu 08:30-14:00', 'url' => null, 'external' => false],
                ] as $contact)
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm hover:border-red-200 hover:shadow-md transition-all flex items-start gap-3.5">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-lightRed text-brand-red text-lg">
                            <i class="{{ $contact['icon'] }}"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-gray-500">{{ $contact['label'] }}</p>
                            @if($contact['url'])
                                <a href="{{ $contact['url'] }}" @if($contact['external']) target="_blank" rel="noopener noreferrer" @endif
                                    class="mt-1 block text-sm font-extrabold text-gray-900 hover:text-brand-red transition-colors leading-snug break-words">
                                    {{ $contact['value'] }}
                                </a>
                            @else
                                <p class="mt-1 text-sm font-extrabold text-gray-900 leading-snug">{{ $contact['value'] }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
