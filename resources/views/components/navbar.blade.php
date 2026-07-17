<div class="fixed top-4 inset-x-0 z-50 flex justify-center pointer-events-none transition-all duration-300"
    x-data="{ open: false }" @click.away="open = false">
    <!-- Navbar Container yang lebarnya fix sama dengan container di bawahnya -->
    <div class="w-full max-w-7xl px-4 sm:px-6 lg:px-8 mx-auto pointer-events-auto">
        <nav
            class="bg-white/50 backdrop-blur-md border border-slate-200/60 rounded-2xl sm:rounded-full shadow-lg relative">
            <div class="px-4 sm:px-8">
                <div class="flex justify-between h-14 sm:h-16 items-center">
                    <!-- Logo Section -->
                    <div class="flex items-center">
                        <div class="flex-shrink-0 flex items-center gap-2">
                            <a href="/" class="flex items-center">
                                <img src="{{ asset('storage/logos/logo_dinavbar.webp') }}" 
                                    class="h-10 w-auto"
                                    width="156" height="40"
                                    alt="Zipzap"
                                    fetchpriority="high">
                            </a>
                        </div>
                    </div>

                    <!-- Center Navigation Menu (Desktop) -->
                    <div class="hidden sm:flex absolute left-1/2 transform -translate-x-1/2 items-center space-x-8"
                        x-data="{ productDropdown: false, layananDropdown: false }">
                        <a href="/"
                            class="{{ request()->is('/') ? 'text-zipzap-red border-zipzap-red' : 'text-slate-900 border-transparent hover:text-zipzap-red hover:border-zipzap-red' }} transition-colors duration-200 font-medium pb-1 border-b-2">Beranda</a>
                        <a href="/about"
                            class="{{ request()->is('about*') ? 'text-zipzap-red border-zipzap-red' : 'text-slate-900 border-transparent hover:text-zipzap-red hover:border-zipzap-red' }} transition-colors duration-200 font-medium pb-1 border-b-2">Tentang
                            Kami</a>

                        <!-- Dropdown Layanan -->
                        <div class="relative" @mouseenter="layananDropdown = true"
                            @mouseleave="layananDropdown = false">
                            <button @click="layananDropdown = !layananDropdown"
                                class="flex items-center gap-1 {{ request()->is('layanan*') ? 'text-zipzap-red border-zipzap-red' : 'text-slate-900 border-transparent hover:text-zipzap-red hover:border-zipzap-red' }} transition-colors duration-200 font-medium pb-1 border-b-2 group">
                                Layanan
                                <svg class="w-4 h-4 transition-transform duration-300 group-hover:rotate-180"
                                    :class="{ 'rotate-180': layananDropdown }" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="layananDropdown" x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 translate-y-2"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 translate-y-2"
                                class="absolute top-full left-0 w-48 bg-white rounded-xl shadow-xl border border-slate-100 py-2 mt-2 z-50">
                                <a href="{{ route('layanan.kaos') }}"
                                    class="block px-4 py-2 text-sm font-medium text-slate-900 hover:text-zipzap-red hover:bg-red-50 transition-colors">Produksi Kaos</a>
                                <a href="{{ route('layanan.polo') }}"
                                    class="block px-4 py-2 text-sm font-medium text-slate-900 hover:text-zipzap-red hover:bg-red-50 transition-colors">Produksi Polo</a>
                            </div>
                        </div>

                        <!-- Dropdown Product -->
                        <div class="relative" @mouseenter="productDropdown = true"
                            @mouseleave="productDropdown = false">
                            <button @click="productDropdown = !productDropdown"
                                class="flex items-center gap-1 {{ (request()->is('kaos*') || request()->is('polo-shirt*')) ? 'text-zipzap-red border-zipzap-red' : 'text-slate-900 border-transparent hover:text-zipzap-red hover:border-zipzap-red' }} transition-colors duration-200 font-medium pb-1 border-b-2 group">
                                Produk
                                <svg class="w-4 h-4 transition-transform duration-300 group-hover:rotate-180"
                                    :class="{ 'rotate-180': productDropdown }" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="productDropdown" x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 translate-y-2"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 translate-y-2"
                                class="absolute top-full left-0 w-48 bg-white rounded-xl shadow-xl border border-slate-100 py-2 mt-2 z-50">
                                <a href="/kaos"
                                    class="block px-4 py-2 text-sm font-medium text-slate-900 hover:text-zipzap-red hover:bg-red-50 transition-colors">Kaos</a>
                                <a href="/polo-shirt"
                                    class="block px-4 py-2 text-sm font-medium text-slate-900 hover:text-zipzap-red hover:bg-red-50 transition-colors">Polo
                                    Shirt</a>
                            </div>
                        </div>

                        <a href="/blog"
                            class="{{ request()->is('blog*') ? 'text-zipzap-red border-zipzap-red' : 'text-slate-900 border-transparent hover:text-zipzap-red hover:border-zipzap-red' }} transition-colors duration-200 font-medium pb-1 border-b-2">Blog</a>
                        <a href="/career"
                            class="{{ request()->is('career*') ? 'text-zipzap-red border-zipzap-red' : 'text-slate-900 border-transparent hover:text-zipzap-red hover:border-zipzap-red' }} transition-colors duration-200 font-medium pb-1 border-b-2">Karir</a>
                    </div>


                    <!-- Right CTA Button (Desktop) -->
                    <div class="hidden sm:flex items-center">
                        <a href="#contact"
                            class="inline-flex items-center justify-center px-6 py-2.5 border border-transparent text-sm font-semibold rounded-full text-white bg-zipzap-green hover:bg-green-600 shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                            Konsultasi Sekarang
                        </a>
                    </div>

                    <!-- Mobile menu button -->
                    <div class="-mr-2 flex items-center sm:hidden">
                        <button @click="open = ! open"
                            class="inline-flex items-center justify-center p-2 text-slate-900 hover:text-slate-500 focus:outline-none transition duration-150 ease-in-out" aria-label="Toggle Menu">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                                    stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
                                <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden"
                                    stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </nav>
    </div>

    <!-- Responsive Navigation Menu -->
    <div x-show="open" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        class="sm:hidden fixed top-24 inset-x-4 z-40 bg-white/95 backdrop-blur-md shadow-xl border border-slate-200/60 rounded-2xl overflow-hidden pointer-events-auto"
        style="display: none;">
        <div class="pt-2 pb-3 space-y-1">
            <a href="/"
                class="block pl-3 pr-4 py-3 border-l-4 {{ request()->is('/') ? 'border-zipzap-red text-zipzap-red bg-red-50' : 'border-transparent text-slate-900 hover:text-slate-800 hover:bg-slate-50 hover:border-slate-300' }} text-base font-medium">Beranda</a>
            <a href="/about"
                class="block pl-3 pr-4 py-3 border-l-4 {{ request()->is('about*') ? 'border-zipzap-red text-zipzap-red bg-red-50' : 'border-transparent text-slate-900 hover:text-slate-800 hover:bg-slate-50 hover:border-slate-300' }} text-base font-medium">Tentang
                Kami</a>
            
            <!-- Mobile Layanan Dropdown -->
            <div x-data="{ mobileLayananOpen: false }">
                <button @click="mobileLayananOpen = !mobileLayananOpen"
                    class="w-full flex justify-between items-center pl-3 pr-4 py-3 border-l-4 {{ request()->is('layanan*') ? 'border-zipzap-red text-zipzap-red bg-red-50' : 'border-transparent text-slate-900 hover:text-slate-800 hover:bg-slate-50 hover:border-slate-300' }} text-base font-medium">
                    Layanan
                    <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': mobileLayananOpen }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                        </path>
                    </svg>
                </button>
                <div x-show="mobileLayananOpen" x-collapse class="bg-slate-50 border-l-4 border-slate-200/60">
                    <a href="{{ route('layanan.kaos') }}"
                        class="block pl-8 pr-4 py-2.5 text-sm font-medium text-slate-900 hover:text-zipzap-red transition-colors">Produksi Kaos</a>
                    <a href="{{ route('layanan.polo') }}"
                        class="block pl-8 pr-4 py-2.5 text-sm font-medium text-slate-900 hover:text-zipzap-red transition-colors">Produksi Polo</a>
                </div>
            </div>

            <!-- Mobile Products Dropdown -->
            <div x-data="{ mobileProductOpen: false }">
                <button @click="mobileProductOpen = !mobileProductOpen"
                    class="w-full flex justify-between items-center pl-3 pr-4 py-3 border-l-4 {{ (request()->is('kaos*') || request()->is('polo-shirt*')) ? 'border-zipzap-red text-zipzap-red bg-red-50' : 'border-transparent text-slate-900 hover:text-slate-800 hover:bg-slate-50 hover:border-slate-300' }} text-base font-medium">
                    Produk
                    <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': mobileProductOpen }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                        </path>
                    </svg>
                </button>
                <div x-show="mobileProductOpen" x-collapse class="bg-slate-50 border-l-4 border-slate-200/60">
                    <a href="/kaos"
                        class="block pl-8 pr-4 py-2.5 text-sm font-medium text-slate-900 hover:text-zipzap-red transition-colors">Kaos</a>
                    <a href="/polo-shirt"
                        class="block pl-8 pr-4 py-2.5 text-sm font-medium text-slate-900 hover:text-zipzap-red transition-colors">Polo
                        Shirt</a>
                </div>
            </div>
            <a href="/blog"
                class="block pl-3 pr-4 py-3 border-l-4 {{ request()->is('blog*') ? 'border-zipzap-red text-zipzap-red bg-red-50' : 'border-transparent text-slate-900 hover:text-slate-800 hover:bg-slate-50 hover:border-slate-300' }} text-base font-medium">Blog</a>
            <a href="/career"
                class="block pl-3 pr-4 py-3 border-l-4 {{ request()->is('career*') ? 'border-zipzap-red text-zipzap-red bg-red-50' : 'border-transparent text-slate-900 hover:text-slate-800 hover:bg-slate-50 hover:border-slate-300' }} text-base font-medium">Karir</a>
            <div class="px-4 py-4">
                <a href="#contact" @click="open = false"
                    class="w-full flex items-center justify-center px-4 py-3 border border-transparent text-base font-medium rounded-xl text-white bg-zipzap-green hover:bg-green-600 shadow-sm">
                    Konsultasi Sekarang
                </a>
            </div>
        </div>
    </div>
</div>
