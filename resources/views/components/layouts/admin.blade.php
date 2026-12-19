<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Zipzap Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logos/logo-tab-browser.png') }}?v=2">
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logos/logo-tab-browser.png') }}?v=2">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/bootstrap.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
    @stack('css')
</head>
<body class="bg-slate-50 text-slate-900" x-data="{ sidebarOpen: true }">

    <!-- Sidebar Wrapper -->
    <aside 
        class="fixed top-0 left-0 z-40 h-screen transition-transform transition-all duration-300"
        :class="sidebarOpen ? 'w-64 translate-x-0' : 'w-20 -translate-x-full lg:translate-x-0'"
    >
        <div class="h-full px-4 py-6 overflow-y-auto bg-white border-r border-slate-200">
            <!-- Logo Section -->
            <div class="flex items-center gap-3 mb-10 px-2">
                <div class="max-w-[140px]" x-show="sidebarOpen">
                    <img src="{{ asset('assets/images/logos/logo-navbar.webp') }}" alt="Zipzap Logo" class="w-full h-auto">
                </div>
                <!-- Mini Logo for collapsed sidebar -->
                <div class="flex items-center justify-center shrink-0 w-10 h-10 ml-1" x-show="!sidebarOpen">
                    <img src="{{ asset('assets/images/logos/logo-tab-browser.webp') }}" alt="Zipzap Icon" class="w-full h-full object-contain">
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="space-y-2">
                <!-- GROUP: STATISTIK -->
                @if(Auth::user()->role !== 'hr')
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 px-2" x-show="sidebarOpen">Statistik</p>
                @endif
                
                <!-- Dashboard -->
                @if(Auth::user()->role !== 'hr')
                <a href="/admin/dashboard" class="flex items-center p-3 text-sm font-bold rounded-xl transition-all {{ Request::is('admin/dashboard') ? 'bg-red-50 text-zipzap-red shadow-sm' : 'text-slate-500 hover:bg-slate-50 hover:text-zipzap-red' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span class="ml-3" x-show="sidebarOpen">Dashboard</span>
                </a>
                @endif

                <!-- Data Leads -->
                @if(in_array(Auth::user()->role, ['admin', 'admin_sales']))
                <a href="{{ route('admin.leads.index') }}" class="flex items-center p-3 text-sm font-bold rounded-xl transition-all {{ Request::is('admin/leads*') ? 'bg-red-50 text-zipzap-red shadow-sm' : 'text-slate-500 hover:bg-slate-50 hover:text-zipzap-red' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span class="ml-3" x-show="sidebarOpen">Data Leads</span>
                </a>
                @endif

                <!-- GROUP: KONTEN WEB -->
                @if(in_array(Auth::user()->role, ['admin', 'editor', 'hr']))
                <div class="pt-4">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 px-2" x-show="sidebarOpen">Konten Web</p>
                </div>
                @endif
                


                <!-- Produk -->
                @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.product.index') }}" class="flex items-center p-3 text-sm font-bold rounded-xl transition-all {{ Request::is('admin/product*') || Request::is('admin/products*') ? 'bg-red-50 text-zipzap-red shadow-sm' : 'text-slate-500 hover:bg-slate-50 hover:text-zipzap-red' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    <span class="ml-3" x-show="sidebarOpen">Katalog</span>
                </a>
                @endif

                <!-- Blog -->
                @if(in_array(Auth::user()->role, ['admin', 'editor']))
                <a href="{{ route('admin.blog.index') }}" class="flex items-center p-3 text-sm font-bold rounded-xl transition-all {{ Request::is('admin/blog*') ? 'bg-red-50 text-zipzap-red shadow-sm' : 'text-slate-500 hover:bg-slate-50 hover:text-zipzap-red' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l4 4v10a2 2 0 01-2 2z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 2v6h6"/></svg>
                    <span class="ml-3" x-show="sidebarOpen">Blog</span>
                </a>
                @endif

                <!-- Karir (Dropdown) -->
                @if(in_array(Auth::user()->role, ['admin', 'hr']))
                <div x-data="{ open: {{ Request::is('admin/career*') || Request::routeIs('admin.career-applications.*') ? 'true' : 'false' }} }" class="space-y-1">
                    <button type="button" @click="open = !open"
                            class="flex w-full items-center justify-between p-3 text-sm font-bold rounded-xl transition-all {{ Request::is('admin/career*') || Request::routeIs('admin.career-applications.*') ? 'bg-red-50 text-zipzap-red shadow-sm' : 'text-slate-500 hover:bg-slate-50 hover:text-zipzap-red' }}">
                        <span class="flex items-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span class="ml-3" x-show="sidebarOpen">Karir</span>
                        </span>
                        <svg x-show="sidebarOpen" :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open && sidebarOpen" x-cloak class="ml-5 pl-3 border-l-2 border-slate-100 space-y-1 mt-1">
                        <a href="{{ route('admin.career.index') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-bold transition {{ Request::routeIs('admin.career.*') ? 'text-zipzap-red bg-red-50/60' : 'text-slate-500 hover:text-zipzap-red hover:bg-slate-50' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ Request::routeIs('admin.career.*') ? 'bg-zipzap-red' : 'bg-slate-300' }}"></span>
                            Lowongan Karir
                        </a>
                        <a href="{{ route('admin.career-applications.index') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-bold transition {{ Request::routeIs('admin.career-applications.*') ? 'text-zipzap-red bg-red-50/60' : 'text-slate-500 hover:text-zipzap-red hover:bg-slate-50' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ Request::routeIs('admin.career-applications.*') ? 'bg-zipzap-red' : 'bg-slate-300' }}"></span>
                            Data Pelamar
                        </a>
                    </div>
                </div>
                @endif

                <!-- GROUP: PENGATURAN -->
                @if(Auth::user()->role === 'admin')
                <div class="pt-4">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 px-2" x-show="sidebarOpen">Pengaturan</p>
                </div>

                <!-- SEO & Tracking -->
                <a href="{{ route('admin.seo.index') }}" class="flex items-center p-3 text-sm font-bold rounded-xl transition-all {{ Request::is('admin/seo*') ? 'bg-red-50 text-zipzap-red shadow-sm' : 'text-slate-500 hover:bg-slate-50 hover:text-zipzap-red' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span class="ml-3" x-show="sidebarOpen">SEO & Tracking</span>
                </a>
                @endif

                <!-- Data Pengguna -->
                @if(Auth::user()->role === 'admin')
                <a href="/admin/users" class="flex items-center p-3 text-sm font-bold rounded-xl transition-all {{ Request::is('admin/users*') ? 'bg-red-50 text-zipzap-red shadow-sm' : 'text-slate-500 hover:bg-slate-50 hover:text-zipzap-red' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h-1c-2.21 0-4-1.79-4-4v-2c0-1.1.9-2 2-2h2c1.1 0 2 .9 2 2v2c0 2.21-1.79 4-4 4zm-5-9c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zM7 13c-2.21 0-4 1.79-4 4v3h8v-3c0-2.21-1.79-4-4-4z"/></svg>
                    <span class="ml-3" x-show="sidebarOpen">Data Pengguna</span>
                </a>
                @endif
            </nav>

            <!-- Bottom Section -->
            <div class="absolute bottom-10 left-0 w-full px-6 space-y-2">
                <a href="/" target="_blank" rel="noopener noreferrer" class="flex items-center p-3 text-sm font-bold text-slate-500 rounded-xl hover:bg-slate-50 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span class="ml-3" x-show="sidebarOpen">Lihat Web</span>
                </a>

                <!-- Logout Form -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center w-full p-3 text-sm font-bold text-red-500 rounded-xl hover:bg-red-50 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span class="ml-3" x-show="sidebarOpen">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main 
        class="transition-all duration-300 min-h-screen"
        :class="sidebarOpen ? 'lg:ml-64' : 'lg:ml-20'"
    >
        <!-- Header / Topbar -->
        <header class="sticky top-0 z-30 flex items-center justify-between px-8 py-4 bg-white/80 backdrop-blur-md border-b border-slate-200">
            <div class="flex items-center gap-4">
                <button 
                    @click="sidebarOpen = !sidebarOpen"
                    class="p-2 rounded-xl text-slate-500 hover:bg-slate-100 hidden lg:block"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                </button>
                <h2 class="font-bold text-lg text-slate-800">@yield('header')</h2>
            </div>
            
            <!-- User Profile -->
            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-xs font-bold text-slate-900">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-slate-400">
                        @if(Auth::user()->role === 'admin') Super Admin 
                        @elseif(Auth::user()->role === 'editor') Editor
                        @elseif(Auth::user()->role === 'admin_sales') Admin Sales
                        @elseif(Auth::user()->role === 'hr') HRD
                        @endif
                    </p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-200 flex items-center justify-center text-slate-500 font-bold border-2 border-white shadow-sm">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <div class="p-8">
            @yield('content')
        </div>
    </main>

    <!-- Global Toast Notification -->
    <div x-data="{ 
            show: false, 
            message: '', 
            type: 'success',
            init() {
                @if(session('success'))
                    this.message = '{{ session('success') }}';
                    this.type = 'success';
                    this.show = true;
                    setTimeout(() => this.show = false, 4000);
                @elseif(session('error'))
                    this.message = '{{ session('error') }}';
                    this.type = 'error';
                    this.show = true;
                    setTimeout(() => this.show = false, 4000);
                @endif
            }
        }" 
        x-show="show" 
        x-transition:enter="transition ease-out duration-300 transform" 
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:translate-x-full" 
        x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0" 
        x-transition:leave="transition ease-in duration-200" 
        x-transition:leave-start="opacity-100 sm:translate-x-0" 
        x-transition:leave-end="opacity-0 sm:translate-x-full" 
        style="display: none;"
        class="fixed top-6 right-6 z-50 w-full max-w-sm overflow-hidden bg-white rounded-2xl shadow-2xl border border-slate-100 pointer-events-auto ring-1 ring-black ring-opacity-5">
        
        <div class="p-4 flex items-start gap-4" :class="type === 'success' ? 'border-l-4 border-green-500' : 'border-l-4 border-zipzap-red'">
            <div class="p-2 rounded-xl shrink-0" :class="type === 'success' ? 'bg-green-50 text-green-500' : 'bg-red-50 text-zipzap-red'">
                <template x-if="type === 'success'">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </template>
                <template x-if="type === 'error'">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </template>
            </div>
            
            <div class="flex-1 w-0 pt-1">
                <p class="text-sm font-black text-slate-900" x-text="type === 'success' ? 'Berhasil!' : 'Oops, Gagal!'"></p>
                <p class="mt-1 text-xs font-bold text-slate-500 line-clamp-2" x-text="message"></p>
            </div>
            
            <div class="ml-4 flex shrink-0 pt-1">
                <button @click="show = false" class="inline-flex text-slate-400 bg-white rounded-md hover:text-slate-500 focus:outline-none">
                    <span class="sr-only">Close</span>
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    @stack('js')
</body>
</html>
