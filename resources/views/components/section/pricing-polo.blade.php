<!-- Tab Content: Polo -->
<div x-show="activeTab === 'polo'" style="display: none;" x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 transform translate-y-4"
     x-transition:enter-end="opacity-100 transform translate-y-0"
     role="tabpanel"
     id="tabpanel-polo"
     aria-labelledby="tab-polo"
     class="grid grid-cols-1 lg:grid-cols-3 gap-8 max-w-7xl mx-auto items-stretch mt-8">
     
    <!-- Promo Banner Card -->
    <div class="hidden lg:flex bg-gradient-to-br from-zipzap-red to-red-700 rounded-3xl p-8 text-white relative overflow-hidden flex-col justify-between group">
        <div class="absolute -top-16 -right-16 w-48 h-48 bg-white/10 rounded-full"></div>
        <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-white/10 rounded-full"></div>
        <div class="relative z-10 w-full">
            <h3 class="text-3xl text-white font-black leading-tight mb-3">Pesan Sekarang <br> Dapatkan <span class="text-yellow-400">Diskon !</span></h3>
        </div>
        <div class="absolute bottom-0 -left-12 w-[130%] h-[75%] pointer-events-none group-hover:scale-105 transition-transform duration-700 ease-out">
            <img src="{{ asset('storage/site-assets/hargapolo.webp') }}" alt="Promo Zipzap Polo" 
                class="w-full h-full object-contain object-bottom drop-shadow-2xl"
                width="221" height="318"
                loading="lazy" decoding="async">
        </div>
    </div>

    <!-- Pricing Card 1 (Basic Polo) -->
    <div class="bg-white rounded-3xl p-8 shadow-xl text-slate-900 border border-slate-100 relative overflow-hidden flex flex-col justify-between">
        <div class="">
            <h3 class="text-3xl font-black text-slate-950 mb-1">Basic Polo</h3>
            <p class="text-slate-500 font-medium text-sm">Pilihan tepat untuk acara santai & event.</p>
            <hr class="border-red-500 border-t-2 w-full my-6 opacity-80">
            <div class="mb-8 flex items-baseline gap-1">
                <span class="text-5xl font-black text-red-600">Rp 93k</span>
                <span class="text-slate-400 font-bold text-sm">/pcs</span>
            </div>
        </div>
        <div class="relative z-10">
            <ul class="space-y-4 mb-8">
                <li class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-red-500 bg-red-50 rounded-full p-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    <span class="text-slate-700 font-semibold text-sm">Bahan Lacoste Diamond</span>
                </li>
                <li class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-red-500 bg-red-50 rounded-full p-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    <span class="text-slate-700 font-semibold text-sm">Bahan adem dan tidak panas</span>
                </li>
                <li class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-red-500 bg-red-50 rounded-full p-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    <span class="text-slate-700 font-semibold text-sm">Sablon/Bordir 1 lokasi</span>
                </li>
                <li class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-red-500 bg-red-50 rounded-full p-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    <span class="text-slate-700 font-semibold text-sm">Min. Order 100 pcs</span>
                </li>
            </ul>
            <a href="#contact" class="block w-full text-center px-6 py-4 bg-red-50 text-red-600 font-black rounded-2xl hover:bg-red-500 hover:text-white transition-all transform hover:-translate-y-1 shadow-sm">Pesan Sekarang</a>
        </div>
    </div>

    <!-- Pricing Card 2 (Premium Polo) -->
    <div class="bg-white rounded-3xl p-8 shadow-xl text-slate-900 border border-slate-100 flex flex-col justify-between">
        <div>
            <h3 class="text-3xl font-black text-slate-950 mb-1">Premium Polo</h3>
            <p class="text-slate-500 font-medium text-sm">Ideal untuk seragam kantor eksklusif.</p>
            <hr class="border-red-500 border-t-2 w-full my-6 opacity-80">
            <div class="mb-8 flex items-baseline gap-1">
                <span class="text-5xl font-black text-red-600">Rp 104k</span>
                <span class="text-slate-400 font-bold text-sm">/pcs</span>
            </div>
        </div>
        <div>
            <ul class="space-y-4 mb-8">
                <li class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-red-500 bg-red-50 rounded-full p-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    <span class="text-slate-700 font-semibold text-sm">Bahan Lacoste Pique</span>
                </li>
                <li class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-red-500 bg-red-50 rounded-full p-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    <span class="text-slate-700 font-semibold text-sm">Bahan tebal dan tidak menerawang</span>
                </li>
                <li class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-red-500 bg-red-50 rounded-full p-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    <span class="text-slate-700 font-semibold text-sm">Sablon/Bordir 2 lokasi</span>
                </li>
                <li class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-red-500 bg-red-50 rounded-full p-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    <span class="text-slate-700 font-semibold text-sm">Diskon untuk pemesanan partai besar</span>
                </li>
            </ul>
            <a href="#contact" class="block w-full text-center px-6 py-4 bg-red-50 text-red-600 font-black rounded-2xl hover:bg-red-500 hover:text-white transition-all transform hover:-translate-y-1 shadow-sm">Pesan Sekarang</a>
        </div>
    </div>
</div>
