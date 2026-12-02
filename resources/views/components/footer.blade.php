<footer class="bg-natusi-950 text-slate-300 border-t border-white/10 pt-16 pb-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Brand Header --}}
        <div class="flex items-center gap-3 pb-10">
            <div class="w-9 h-9 rounded-lg bg-white/10 border border-white/15 flex items-center justify-center text-white font-extrabold text-sm">
                N
            </div>
            <div>
                <div class="text-white font-bold text-lg leading-none">{{ $siteSettings['brand_short'] ?? 'Natusi' }}</div>
                <div class="text-[10px] tracking-widest text-slate-400 uppercase mt-1">{{ strtoupper($siteSettings['company_name'] ?? 'CV NATUSI SOLUSINDO') }}</div>
            </div>
        </div>

        {{-- 5 Kolom Footer sesuai Prototype Figma --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8 pb-12 border-b border-white/10 text-sm">
            <div>
                <h4 class="text-white font-semibold mb-4">Perusahaan</h4>
                <ul class="space-y-2.5 text-slate-400">
                    <li><a href="#tentang" class="hover:text-white transition">Tentang Kami</a></li>
                    <li><a href="#layanan" class="hover:text-white transition">Layanan</a></li>
                    <li><a href="#proyek" class="hover:text-white transition">Portofolio</a></li>
                    <li><a href="#edukasi" class="hover:text-white transition">Blog</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4">Layanan</h4>
                <ul class="space-y-2.5 text-slate-400">
                    <li><a href="#layanan" class="hover:text-white transition">Pengembangan Software</a></li>
                    <li><a href="#layanan" class="hover:text-white transition">Infrastruktur &amp; Jaringan</a></li>
                    <li><a href="#layanan" class="hover:text-white transition">Konsultasi IT</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4">Karier</h4>
                <ul class="space-y-2.5 text-slate-400">
                    <li><a href="#edukasi" class="hover:text-white transition">Lowongan</a></li>
                    <li><a href="#edukasi" class="hover:text-white transition">Magang</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4">Hubungi Kami</h4>
                <ul class="space-y-2.5 text-slate-400">
                    <li><a href="#kontak" class="hover:text-white transition">Pusat Bantuan</a></li>
                    <li><a href="#kontak" class="hover:text-white transition">Lokasi Kami</a></li>
                    <li class="flex items-center gap-2 pt-1">
                        <svg class="w-4 h-4 text-blue-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>{{ $siteSettings['email'] ?? 'contact@natusi.co.id' }}</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span>{{ $siteSettings['phone'] ?? '+62 21 5660 1234' }}</span>
                    </li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4">Ikuti Kami</h4>
                @php
                    $socials = [
                        ['label' => 'IG', 'url' => $siteSettings['social_instagram'] ?? '#kontak'],
                        ['label' => 'IN', 'url' => $siteSettings['social_linkedin'] ?? '#kontak'],
                        ['label' => 'YT', 'url' => $siteSettings['social_youtube'] ?? '#kontak'],
                        ['label' => 'TT', 'url' => $siteSettings['social_tiktok'] ?? '#kontak'],
                    ];
                @endphp
                <div class="flex items-center gap-2.5">
                    @foreach($socials as $soc)
                        <a href="{{ $soc['url'] }}" @if(str_starts_with($soc['url'], 'http')) target="_blank" rel="noopener" @endif class="w-9 h-9 rounded-full border border-white/20 hover:border-blue-400 hover:bg-white/10 flex items-center justify-center text-xs font-bold text-slate-200 transition">
                            {{ $soc['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Bottom Bar --}}
        <div class="pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-slate-400">
            <div class="flex flex-wrap items-center gap-5">
                <a href="#" class="underline underline-offset-4 hover:text-white transition">Kebijakan Privasi</a>
                <a href="#" class="underline underline-offset-4 hover:text-white transition">Syarat &amp; Ketentuan</a>
                <a href="#" class="underline underline-offset-4 hover:text-white transition">Pengaturan Cookie</a>
            </div>

            <div class="flex flex-wrap items-center gap-4">
                <button
                    type="button"
                    @click="lang = (lang === 'ID' ? 'EN' : 'ID')"
                    class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-white/20 hover:bg-white/10 text-slate-200 transition"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/>
                    </svg>
                    <span x-text="lang === 'ID' ? 'Indonesia' : 'English'"></span>
                </button>
                <p>&copy; {{ date('Y') }} {{ $siteSettings['company_name'] ?? 'CV Natusi' }}. Hak cipta dilindungi undang-undang.</p>
            </div>
        </div>
    </div>
</footer>
