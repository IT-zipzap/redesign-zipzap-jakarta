<footer class="bg-zipzap-dark text-white py-12 px-6">
    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-center gap-8 border-b border-slate-800 pb-8 mb-8">
            <!-- Brand -->
            <div class="text-center md:text-left">
                <img src="{{ asset('storage/logos/logo_ditabbrowser.webp') }}" alt="Zipzap Logo" 
                    class="w-12 h-12 mx-auto md:mx-0 mb-4 brightness-0 invert"
                    width="48" height="48"
                    loading="lazy">
                <h3 class="text-xl font-black tracking-tight uppercase">ZipZap Corporation</h3>
                <p class="text-slate-400 text-sm mt-2 font-medium italic">Premium Garment & Screen Printing Solutions</p>
            </div>

            <!-- CTA -->
            <div class="text-center md:text-right">
                <p class="text-slate-400 text-sm mb-4 font-bold uppercase tracking-widest">Siap Memulai Project Anda?</p>
                <a href="#contact" class="inline-flex items-center gap-3 px-8 py-4 bg-zipzap-red hover:bg-zipzap-redlight text-white font-black text-xs uppercase tracking-widest rounded-2xl transition-all shadow-xl shadow-red-900/20">
                    Hubungi via WhatsApp
                </a>
            </div>
        </div>

        <div class="flex flex-col md:flex-row justify-between items-center gap-4 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">
            <p>&copy; {{ date('Y') }} Zipzap Corporation. All Rights Reserved.</p>
            <div class="flex gap-6">
                <a href="#" class="hover:text-zipzap-red transition-colors">Anti-Distraction Landing Page</a>
                <span class="text-slate-800">|</span>
                <p>Built with ❤️ for High Conversion</p>
            </div>
        </div>
    </div>
</footer>
