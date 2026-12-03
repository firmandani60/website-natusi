@php
    $homeLink = request()->routeIs('home') ? '' : route('home');
    $mapAddress = trim((string) ($siteSettings['address'] ?? ''));
    $mapsUrl = filled($siteSettings['google_maps_url'] ?? null)
        ? $siteSettings['google_maps_url']
        : 'https://maps.google.com/?q=' . urlencode($mapAddress);
    $socials = [
        ['icon' => 'instagram', 'name' => 'Instagram', 'url' => $siteSettings['social_instagram'] ?? '#kontak'],
        ['icon' => 'linkedin', 'name' => 'LinkedIn', 'url' => $siteSettings['social_linkedin'] ?? '#kontak'],
        ['icon' => 'youtube', 'name' => 'YouTube', 'url' => $siteSettings['social_youtube'] ?? '#kontak'],
        ['icon' => 'tiktok', 'name' => 'TikTok', 'url' => $siteSettings['social_tiktok'] ?? '#kontak'],
    ];
@endphp
<footer class="relative overflow-hidden border-t border-white/10 bg-[#071126] pb-8 pt-12 text-slate-300 sm:pt-14">
    <div aria-hidden="true" class="pointer-events-none absolute -right-36 -top-40 h-96 w-96 rounded-full bg-blue-700/10 blur-3xl"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-9 border-b border-white/10 pb-10 sm:grid-cols-2 sm:gap-10 lg:grid-cols-12 lg:gap-8">
            <div class="sm:col-span-2 lg:col-span-4">
                <a href="{{ $homeLink }}#beranda" class="inline-flex items-center gap-3 rounded-xl focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-400/30">
                    @if($homeId?->logo_path)
                        <img src="{{ asset('storage/'.$homeId->logo_path) }}" alt="Logo {{ $siteSettings['brand_short'] ?? 'Natusi' }}" class="h-11 w-11 rounded-xl bg-white object-contain p-1.5 shadow-sm">
                    @else
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl border border-white/15 bg-white/10 text-base font-extrabold text-white">N</span>
                    @endif
                    <span>
                        <span class="block text-lg font-extrabold leading-tight text-white">{{ $siteSettings['brand_short'] ?? 'Natusi' }}</span>
                        <span class="mt-1 block text-[9px] font-semibold uppercase tracking-[0.16em] text-slate-400">{{ strtoupper($siteSettings['company_name'] ?? 'CV NATUSI SOLUSINDO') }}</span>
                    </span>
                </a>

                @if(filled($mapAddress) || filled($siteSettings['google_maps_url'] ?? null))
                    <div class="group relative mt-5 aspect-[1.65/1] overflow-hidden rounded-2xl border border-white/15 bg-[#E8F0E7] shadow-xl shadow-black/20">
                        <svg aria-hidden="true" class="absolute inset-0 h-full w-full" viewBox="0 0 640 390" preserveAspectRatio="xMidYMid slice">
                            <rect width="640" height="390" fill="#E9F1E8"/>
                            <path d="M0 0h176l68 94-35 87H0zM430 0h210v127l-100 35-85-62zM0 278l95-55 94 44-23 123H0zM478 258l162-70v202H423z" fill="#D4EBD1"/>
                            <path d="M256 0c18 65 71 87 69 143-2 57-47 83-35 132 8 34 47 66 66 115h68c-20-64-73-92-78-143-5-51 43-82 38-135-4-48-38-82-54-112z" fill="#BDE7EE"/>
                            <g fill="none" stroke="#FFF" stroke-linecap="round" stroke-linejoin="round" stroke-width="24">
                                <path d="M-25 91c118 31 228 3 332 28 111 27 208 97 370 92"/>
                                <path d="M104-30c33 78 71 123 67 202-4 78-49 140-27 252"/>
                                <path d="M452-20c-50 71-71 130-49 196 23 67 91 119 111 234"/>
                                <path d="M-30 300c96-61 170-67 259-40 80 25 139 71 238 69 66-1 116-21 197-57"/>
                                <path d="M-25 190c88-26 139-22 212 4 71 26 144 25 206 4 69-23 126-68 273-60"/>
                            </g>
                            <g fill="none" stroke="#CBD5D1" stroke-linecap="round" stroke-width="2">
                                <path d="M-25 91c118 31 228 3 332 28 111 27 208 97 370 92"/>
                                <path d="M104-30c33 78 71 123 67 202-4 78-49 140-27 252"/>
                                <path d="M452-20c-50 71-71 130-49 196 23 67 91 119 111 234"/>
                                <path d="M-30 300c96-61 170-67 259-40 80 25 139 71 238 69 66-1 116-21 197-57"/>
                                <path d="M-25 190c88-26 139-22 212 4 71 26 144 25 206 4 69-23 126-68 273-60"/>
                            </g>
                            <path d="M74 346c85-78 141-158 253-170 86-9 141 43 244 9" fill="none" stroke="#77B7E8" stroke-linecap="round" stroke-width="6" stroke-dasharray="3 13"/>
                        </svg>
                        <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-t from-[#071126]/90 via-transparent to-[#071126]/10"></div>
                        <div class="absolute left-3 right-3 top-3 flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-lg bg-white/95 px-2.5 py-2 text-[9px] font-extrabold uppercase tracking-wide text-slate-700 shadow-md">
                                <svg class="h-3.5 w-3.5 text-blue-700" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l6-3 6 3 6-3v15l-6 3-6-3-6 3V6zm6-3v15m6-12v15"/>
                                </svg>
                                <span x-text="lang === 'EN' ? 'OFFICE LOCATION' : 'LOKASI KANTOR'">Lokasi kantor</span>
                            </span>
                            <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-9 items-center gap-1.5 rounded-lg bg-white px-2.5 py-2 text-[10px] font-extrabold text-blue-700 shadow-md transition hover:bg-blue-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-200">
                                <span x-text="lang === 'EN' ? 'Open Maps' : 'Buka Maps'">Buka Maps</span>
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 3h7v7m-1-6-9 9M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                                </svg>
                            </a>
                        </div>
                        <div class="absolute left-[53%] top-[48%] -translate-x-1/2 -translate-y-1/2 transition duration-300 group-hover:-translate-y-[58%]">
                            <span class="absolute -inset-2 rounded-full bg-blue-500/20 blur-md"></span>
                            <svg class="relative h-11 w-11 drop-shadow-lg" viewBox="0 0 32 40" fill="none" aria-label="Penanda lokasi kantor">
                                <path d="M16 39S2 24.7 2 15.8a14 14 0 1 1 28 0C30 24.7 16 39 16 39Z" fill="#EA4335"/>
                                <circle cx="16" cy="15.5" r="5.2" fill="white"/>
                            </svg>
                        </div>
                        <div class="absolute inset-x-0 bottom-0 px-4 pb-3.5 pt-10">
                            <p class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-blue-200" x-text="lang === 'EN' ? 'FIND US HERE' : 'TEMUKAN KAMI'">Temukan kami</p>
                            <p class="mt-1 line-clamp-2 text-xs font-semibold leading-relaxed text-white">{{ $mapAddress ?: 'Lihat titik lokasi kantor kami di Google Maps.' }}</p>
                        </div>
                    </div>
                    <p class="mt-2 text-[10px] leading-relaxed text-slate-500" x-text="lang === 'EN' ? 'Map preview is illustrative. Open Google Maps for precise directions.' : 'Pratinjau peta bersifat ilustratif. Buka Google Maps untuk petunjuk arah yang akurat.'">
                        Pratinjau peta bersifat ilustratif. Buka Google Maps untuk petunjuk arah yang akurat.
                    </p>
                @endif
            </div>

            <div class="lg:col-span-2">
                <h4 x-text="lang === 'EN' ? 'Navigation' : 'Navigasi'" class="mb-4 text-xs font-extrabold uppercase tracking-[0.14em] text-white">Navigasi</h4>
                <ul class="space-y-3 text-sm text-slate-400">
                    <li><a href="{{ $homeLink }}#tentang" class="transition hover:text-white" x-text="lang === 'EN' ? 'About Us' : 'Tentang Kami'">Tentang Kami</a></li>
                    <li><a href="{{ $homeLink }}#layanan" class="transition hover:text-white" x-text="lang === 'EN' ? 'Services' : 'Layanan'">Layanan</a></li>
                    <li><a href="{{ $homeLink }}#proyek" class="transition hover:text-white" x-text="lang === 'EN' ? 'Portfolio' : 'Portofolio'">Portofolio</a></li>
                    <li><a href="{{ $homeLink }}#edukasi" class="transition hover:text-white" x-text="lang === 'EN' ? 'Education' : 'Edukasi'">Edukasi</a></li>
                    <li><a href="{{ $homeLink }}#karier" class="transition hover:text-white" x-text="lang === 'EN' ? 'Careers' : 'Karier'">Karier</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h4 x-text="lang === 'EN' ? 'Information' : 'Informasi'" class="mb-4 text-xs font-extrabold uppercase tracking-[0.14em] text-white">Informasi</h4>
                <ul class="space-y-3 text-sm text-slate-400">
                    <li><a href="{{ $homeLink }}#legalitas" class="transition hover:text-white" x-text="lang === 'EN' ? 'Legal Documents' : 'Dokumen Legalitas'">Dokumen Legalitas</a></li>
                    <li><a href="{{ $homeLink }}#kontak" class="transition hover:text-white" x-text="lang === 'EN' ? 'Privacy Policy' : 'Kebijakan Privasi'">Kebijakan Privasi</a></li>
                    <li><a href="{{ $homeLink }}#kontak" class="transition hover:text-white" x-text="lang === 'EN' ? 'Terms & Conditions' : 'Syarat & Ketentuan'">Syarat &amp; Ketentuan</a></li>
                    <li><a href="{{ $homeLink }}#kontak" class="transition hover:text-white" x-text="lang === 'EN' ? 'Contact Support' : 'Pusat Bantuan'">Pusat Bantuan</a></li>
                </ul>
            </div>

            <div class="sm:col-span-2 lg:col-span-4">
                <h4 x-text="lang === 'EN' ? 'Our Office' : 'Kantor Kami'" class="mb-4 text-xs font-extrabold uppercase tracking-[0.14em] text-white">Kantor Kami</h4>
                <div class="space-y-4">
                    @if(filled($mapAddress))
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/5 text-blue-300">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>
                                </svg>
                            </span>
                            <p class="pt-1 text-sm leading-relaxed text-slate-300">{{ $mapAddress }}</p>
                        </div>
                    @endif
                    <a href="mailto:{{ $siteSettings['email'] ?? 'contact@natusi.co.id' }}" class="flex items-center gap-3 text-sm text-slate-400 transition hover:text-white">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/5 text-blue-300">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="m3 7 9 6 9-6"/>
                            </svg>
                        </span>
                        <span>{{ $siteSettings['email'] ?? 'contact@natusi.co.id' }}</span>
                    </a>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['phone'] ?? '+62 21 5660 1234') }}" class="flex items-center gap-3 text-sm text-slate-400 transition hover:text-white">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/5 text-blue-300">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 3h3.5a1 1 0 0 1 1 .8l.8 3.8a1 1 0 0 1-.5 1.1l-2.1 1.2a15 15 0 0 0 7.4 7.4l1.2-2.1a1 1 0 0 1 1.1-.5l3.8.8a1 1 0 0 1 .8 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1Z"/>
                            </svg>
                        </span>
                        <span>{{ $siteSettings['phone'] ?? '+62 21 5660 1234' }}</span>
                    </a>
                </div>

                <div class="mt-5 border-t border-white/10 pt-4">
                    <p class="mb-3 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500" x-text="lang === 'EN' ? 'Follow our updates' : 'Ikuti kabar kami'">Ikuti kabar kami</p>
                    <div class="flex items-center gap-2.5">
                        @foreach($socials as $soc)
                            <a href="{{ $soc['url'] }}" aria-label="{{ $soc['name'] }}" @if(str_starts_with($soc['url'], 'http')) target="_blank" rel="noopener noreferrer" @endif class="flex h-9 w-9 items-center justify-center rounded-full border border-white/15 bg-white/[0.03] text-[10px] font-extrabold text-slate-300 transition hover:border-blue-400/70 hover:bg-blue-500/10 hover:text-white">
                                @switch($soc['icon'])
                                    @case('instagram')
                                        <svg data-social-icon="instagram" aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <rect x="3" y="3" width="18" height="18" rx="5"/>
                                            <circle cx="12" cy="12" r="4"/>
                                            <circle cx="17.5" cy="6.5" r=".75" fill="currentColor" stroke="none"/>
                                        </svg>
                                        @break
                                    @case('linkedin')
                                        <svg data-social-icon="linkedin" aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M5.2 8.5H2V21h3.2zM3.6 3a1.9 1.9 0 1 0 0 3.8 1.9 1.9 0 0 0 0-3.8ZM9 8.5h3.1v1.7h.05c.43-.82 1.48-1.7 3.05-1.7 3.26 0 3.86 2.15 3.86 4.95V21h-3.2v-6.7c0-1.6-.03-3.65-2.22-3.65-2.23 0-2.57 1.74-2.57 3.53V21H9z"/>
                                        </svg>
                                        @break
                                    @case('youtube')
                                        <svg data-social-icon="youtube" aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M23.5 6.2a3 3 0 0 0-2.1-2.14C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.56A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12s0 3.93.5 5.8a3 3 0 0 0 2.1 2.14C4.5 20.5 12 20.5 12 20.5s7.5 0 9.4-.56a3 3 0 0 0 2.1-2.14A31 31 0 0 0 24 12s0-3.93-.5-5.8ZM9.6 15.57V8.43L15.8 12z"/>
                                        </svg>
                                        @break
                                    @case('tiktok')
                                        <svg data-social-icon="tiktok" aria-hidden="true" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M12.5.02h3.9c.08 1.53.63 3.03 1.74 4.1a6.4 6.4 0 0 0 4.17 1.79v4.02a12 12 0 0 1-4.16-.96 12 12 0 0 1-1.62-.93c-.01 2.92.01 5.84-.02 8.75a7.3 7.3 0 0 1-1.35 3.95 7.2 7.2 0 0 1-5.91 3.21 7.5 7.5 0 0 1-4.07-1.05 7.3 7.3 0 0 1-3.56-5.85c-.02-.5-.03-1-.01-1.49a7.2 7.2 0 0 1 2.42-4.63 7.4 7.4 0 0 1 5.75-1.6c.02 1.48-.04 2.96-.04 4.44a3.5 3.5 0 0 0-3.01.37 3.5 3.5 0 0 0-1.34 1.77c-.2.5-.14 1.04-.13 1.56a3.3 3.3 0 0 0 3.5 2.87 3.4 3.4 0 0 0 2.78-1.62c.19-.33.4-.68.41-1.07.1-1.78.06-3.56.07-5.34.01-4.01-.01-8.01.02-12.01Z"/>
                                        </svg>
                                        @break
                                @endswitch
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-5 pt-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                <a href="#" class="transition hover:text-white" x-text="lang === 'EN' ? 'Privacy Policy' : 'Kebijakan Privasi'">Kebijakan Privasi</a>
                <a href="#" class="transition hover:text-white" x-text="lang === 'EN' ? 'Terms & Conditions' : 'Syarat & Ketentuan'">Syarat &amp; Ketentuan</a>
                <a href="#" class="transition hover:text-white" x-text="lang === 'EN' ? 'Cookie Settings' : 'Pengaturan Cookie'">Pengaturan Cookie</a>
            </div>

            <div class="flex flex-wrap items-center gap-4">
                <button type="button" @click="setLanguage(lang === 'ID' ? 'EN' : 'ID')" class="inline-flex items-center gap-2 rounded-full border border-white/15 px-3.5 py-1.5 text-slate-300 transition hover:bg-white/5 hover:text-white">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 12a9 9 0 0 1-9 9m9-9a9 9 0 0 0-9-9m9 9H3m9 9a9 9 0 0 1-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/>
                    </svg>
                    <span x-text="lang === 'ID' ? 'Indonesia' : 'English'">Indonesia</span>
                </button>
                <p>&copy; {{ date('Y') }} {{ $siteSettings['company_name'] ?? 'CV Natusi' }}. <span x-text="lang === 'EN' ? 'All rights reserved.' : 'Hak cipta dilindungi undang-undang.'">Hak cipta dilindungi undang-undang.</span></p>
            </div>
        </div>
    </div>
</footer>
