import re

cards_data = [
    {
        "img": "storage/site-assets/konveksi-jakarta/seragam-perusahaan.webp",
        "title": "Seragam Perusahaan",
        "text": "Tampil profesional dan seragam dengan kemeja atau kaos berdesain elegan. Cocok untuk identitas harian di kantor."
    },
    {
        "img": "storage/site-assets/konveksi-jakarta/gathering-nasional.webp",
        "title": "Gathering Nasional",
        "text": "Bangun kekompakan tim dari berbagai cabang dengan seragam khusus yang nyaman dipakai untuk event skala besar."
    },
    {
        "img": "storage/site-assets/konveksi-jakarta/merchandise-perusahaan.webp",
        "title": "Merchandise Perusahaan",
        "text": "Berikan kesan eksklusif bagi klien atau karyawan melalui produk premium dengan identitas kuat brand perusahaan Anda."
    },
    {
        "img": "storage/site-assets/konveksi-jakarta/outing-kantor.webp",
        "title": "Outing Kantor",
        "text": "Kaos kasual berbahan adem, awet, dan membebaskan gerak untuk berbagai aktivitas santai seru bersama rekan kerja."
    },
    {
        "img": "storage/site-assets/konveksi-jakarta/festival-komunitas.webp",
        "title": "Festival & Komunitas",
        "text": "Satukan antusiasme massa dengan kaos desain custom yang hype dan menonjol untuk kebanggaan event atau komunitas."
    },
    {
        "img": "storage/site-assets/konveksi-jakarta/acara-perusahaan.webp",
        "title": "Acara Perusahaan",
        "text": "Pastikan setiap momen bersejarah dan perayaan penting perusahaan Anda diabadikan dengan kaos event yang on-brand."
    }
]

html = '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">\n'

for i, card in enumerate(cards_data):
    if i % 2 == 0:
        html += '                <!-- Column -->\n                <div class="flex flex-col gap-6 lg:gap-8">\n'
    
    html += f"""                    <!-- Card {i+1} -->
                    <div class="group relative rounded-[2rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 cursor-pointer">
                        <img src="{{{{ asset('{card["img"]}') }}}}" class="w-full object-cover group-hover:scale-105 transition-transform duration-700" alt="{card["title"]}" loading="lazy" decoding="async">
                        
                        <!-- Gradient Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/20 to-transparent opacity-90 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>
                        
                        <!-- Content -->
                        <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8 pointer-events-none">
                            <h3 class="text-xl sm:text-2xl font-black text-white">{card["title"]}</h3>
                            <div class="grid grid-rows-[0fr] group-hover:grid-rows-[1fr] transition-[grid-template-rows] duration-500 ease-out">
                                <div class="overflow-hidden">
                                    <p class="text-sm text-white/90 font-medium leading-relaxed pt-2 opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                                        {card["text"]}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>\n"""
    
    if i % 2 == 1:
        html += '                </div>\n'

html += '            </div>'

with open('resources/views/frontend/landingpage/konveksi-jakarta.blade.php', 'r') as f:
    content = f.read()

start_marker = '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">'
end_marker = '            </div>\n        </div>\n    </section>\n\n    <!-- 6. Galeri Produk (Manual) -->'

start_idx = content.find(start_marker)
end_idx = content.find(end_marker)

if start_idx != -1 and end_idx != -1:
    new_content = content[:start_idx] + html + content[end_idx:]
    with open('resources/views/frontend/landingpage/konveksi-jakarta.blade.php', 'w') as f:
        f.write(new_content)
    print("Successfully replaced content")
else:
    print("Could not find markers")
