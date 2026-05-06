<!-- Pricing Section -->
<section class="py-20 bg-white" id="pricing">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <h2 class="text-base text-zipzap-red font-semibold tracking-wide uppercase">Pilihan Harga</h2>
            <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                Daftar Harga Layanan Kami
            </p>
        </div>

        <!-- Tabs & Content Container -->
        <div x-data="{ activeTab: 'kaos' }">
            
            <!-- Tab Buttons (Toggle Style) -->
            <div class="flex justify-center mb-12">
                <div class="inline-flex items-center bg-white p-1.5 rounded-full border border-slate-200 shadow-sm" role="tablist" aria-label="Product categories">
                    <button @click="activeTab = 'kaos'"
                        role="tab" :aria-selected="activeTab === 'kaos'"
                        :class="activeTab === 'kaos' ? 'bg-white text-red-600 shadow-xl border-slate-50' : 'text-slate-500 hover:text-slate-700'"
                        class="px-8 py-3 rounded-full text-base font-bold transition-all duration-300 transform active:scale-95 border border-transparent">
                        Kaos
                    </button>
                    <button @click="activeTab = 'polo'"
                        role="tab" :aria-selected="activeTab === 'polo'"
                        :class="activeTab === 'polo' ? 'bg-white text-red-600 shadow-xl border-slate-50' : 'text-slate-500 hover:text-slate-700'"
                        class="px-8 py-3 rounded-full text-base font-bold transition-all duration-300 transform active:scale-95 border border-transparent">
                        Poloshirt
                    </button>
                    <button @click="activeTab = 'kemeja'"
                        role="tab" :aria-selected="activeTab === 'kemeja'"
                        :class="activeTab === 'kemeja' ? 'bg-white text-red-600 shadow-xl border-slate-50' : 'text-slate-500 hover:text-slate-700'"
                        class="px-8 py-3 rounded-full text-base font-bold transition-all duration-300 transform active:scale-95 border border-transparent">
                        Kemeja
                    </button>
                </div>
            </div>

            <!-- Tab Content: Kaos -->
            @include('components.section.pricing-kaos')

            <!-- Tab Content: Polo -->
            @include('components.section.pricing-polo')

            <!-- Tab Content: Kemeja -->
            @include('components.section.pricing-kemeja')

        </div>
    </div>
</section>
