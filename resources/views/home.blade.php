@extends('layouts.app')

@section('content')
    @php
        $whatsAppNumber = preg_replace('/\D+/', '', (string) ($siteSettings['phone'] ?? '6281256601234')) ?: '6281256601234';
        if (str_starts_with($whatsAppNumber, '0')) {
            $whatsAppNumber = '62' . substr($whatsAppNumber, 1);
        } elseif (str_starts_with($whatsAppNumber, '8')) {
            $whatsAppNumber = '62' . $whatsAppNumber;
        }
    @endphp

    {{-- 1. BERANDA / HERO SECTION --}}
    <section id="beranda" class="relative min-h-screen flex items-center pt-24 pb-16 bg-natusi-950 overflow-hidden scroll-mt-[72px]">
        <div class="absolute inset-0">
            <img src="{{ $heroBackgroundUrl ?? 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1800&q=80' }}"
                 alt="Tim Kerja CV Natusi"
                 class="w-full h-full object-cover object-center opacity-45">
            <div class="absolute inset-0 bg-gradient-to-r from-[#0B2358] via-[#0D255C]/85 to-[#071128]/50"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-2xl">
                {{-- Brand Badge Hero --}}
                <div class="inline-flex items-center gap-3 mb-10">
                    @if($heroLogoUrl)
                        <img src="{{ $heroLogoUrl }}" alt="Logo {{ $siteSettings['brand_short'] ?? 'Natusi' }}"
                             class="w-10 h-10 rounded-xl bg-white/15 border border-white/25 backdrop-blur-sm object-contain p-1">
                    @else
                        <div class="w-10 h-10 rounded-xl bg-white/15 border border-white/25 backdrop-blur-sm flex items-center justify-center text-white font-extrabold text-lg">N</div>
                    @endif
                    <div>
                        <div class="text-white font-bold text-xl leading-none">{{ $siteSettings['brand_short'] ?? 'Natusi' }}</div>
                        <div class="text-[10px] tracking-[0.2em] text-blue-200 uppercase mt-1" x-text="lang === 'EN' ? @js($homeEn->hero_eyebrow ?? 'CV NATUSI SOLUSINDO') : @js($homeId->hero_eyebrow ?? 'CV NATUSI SOLUSINDO')">{{ $homeId->hero_eyebrow ?? 'CV NATUSI SOLUSINDO' }}</div>
                    </div>
                </div>

                <h1 class="text-3xl sm:text-5xl font-extrabold text-white leading-tight tracking-tight"
                    x-text="lang === 'EN' ? @js($homeEn->hero_title ?? 'Discover Natusi Business Solutions') : @js($homeId->hero_title ?? 'Mengenal Solusi Bisnis Natusi')">
                    {{ $homeId->hero_title ?? 'Mengenal Solusi Bisnis Natusi' }}
                </h1>
                <p class="mt-5 text-base sm:text-lg text-slate-200/90 leading-relaxed max-w-xl"
                   x-text="lang === 'EN' ? @js($homeEn->hero_subtitle ?? '') : @js($homeId->hero_subtitle ?? '')">
                    {{ $homeId->hero_subtitle ?? 'Optimalkan operasional bisnis Anda dengan layanan IT yang terukur dan terintegrasi.' }}
                </p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <button type="button" @click="selectedContactService = ''; contactModal = true"
                            class="px-5 py-3 rounded-full bg-white text-natusi-navy font-bold text-sm hover:bg-blue-50 transition"
                            x-text="lang === 'EN' ? @js($homeEn->hero_cta_primary ?? 'Contact Us') : @js($homeId->hero_cta_primary ?? 'Hubungi Kami')">
                        {{ $homeId->hero_cta_primary ?? 'Hubungi Kami' }}
                    </button>
                    <a href="https://wa.me/{{ $whatsAppNumber }}" target="_blank" rel="noopener"
                       class="px-5 py-3 rounded-full bg-white/15 border border-white/25 text-white font-bold text-sm hover:bg-white/25 transition"
                       x-text="lang === 'EN' ? @js($homeEn->hero_cta_secondary ?? 'Chat WhatsApp') : @js($homeId->hero_cta_secondary ?? 'Chat WhatsApp')">
                        {{ $homeId->hero_cta_secondary ?? 'Chat WhatsApp' }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. TENTANG KAMI (SESUAI REFERENSI VIDEO: SPESIALISASI KAMI + 4 KARTU SCROLL VERTIKAL) --}}
    <section id="tentang" class="py-14 lg:py-20 bg-[#E7EEFC] scroll-mt-[72px]">
        <div class="max-w-[1340px] mx-auto px-4 sm:px-6 lg:px-10">
            {{-- Pill Badge Atas --}}
            <div class="text-center mb-8 sm:mb-10">
                <span
                    class="inline-block px-6 py-2 rounded-full bg-white border border-blue-100/90 shadow-sm text-[#162A71] text-[11px] font-bold tracking-[0.16em] uppercase"
                    x-text="lang === 'EN' ? @js($homeEn->about_badge ?? 'ABOUT US') : @js($homeId->about_badge ?? 'TENTANG KAMI')"
                >
                    {{ $homeId->about_badge ?? 'TENTANG KAMI' }}
                </span>
            </div>

            {{-- Kartu Utama Biru Tua dengan Aksen Sudut Kanan Atas --}}
            <div class="relative rounded-[28px] sm:rounded-[32px] bg-gradient-to-br from-[#162A71] via-[#17296D] to-[#18286A] shadow-2xl overflow-hidden">
                {{-- Blok Aksen Biru Cerah Sudut Kanan Atas --}}
                <div class="pointer-events-none absolute top-0 right-0 w-24 h-36 sm:w-32 sm:h-48 lg:w-[140px] lg:h-[210px] bg-[#5376F8] rounded-bl-[24px] sm:rounded-bl-[28px]"></div>

                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 items-center">
                    {{-- Kolom Kiri: Tetap Diam Saat Kartu Kanan Digeser --}}
                    <div class="lg:col-span-5 px-7 sm:px-10 lg:pl-14 lg:pr-8 pt-10 pb-6 lg:py-14 text-white">
                        <p class="text-[11px] sm:text-xs font-bold tracking-[0.18em] text-[#7EA6FF] uppercase"
                           x-text="lang === 'EN' ? @js($homeEn->about_badge ?? 'ABOUT US') : @js($homeId->about_badge ?? 'TENTANG KAMI')">
                            {{ $homeId->about_badge ?? 'TENTANG KAMI' }}
                        </p>

                        <h2
                            class="mt-3 text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-white uppercase leading-[1.12] tracking-tight max-w-[290px]"
                            x-text="lang === 'EN' ? @js($homeEn->about_title ?? 'WHAT WE OFFER') : @js($homeId->about_title ?? 'YANG KAMI TAWARKAN')"
                        >
                            {{ $homeId->about_title ?? 'YANG KAMI TAWARKAN' }}
                        </h2>

                        <p
                            class="mt-5 text-sm sm:text-[15px] text-blue-100/80 leading-relaxed max-w-sm"
                            x-text="lang === 'EN' ? @js($homeEn->about_desc ?? 'Technology solutions designed to help your business grow, from application development to hardware procurement.') : @js($homeId->about_desc ?? 'Solusi teknologi yang dirancang untuk membantu bisnis Anda tumbuh, dari pengembangan aplikasi hingga pengadaan perangkat.')"
                        >
                            {{ $homeId->about_desc ?? 'Solusi teknologi yang dirancang untuk membantu bisnis Anda tumbuh, dari pengembangan aplikasi hingga pengadaan perangkat.' }}
                        </p>
                        <div class="grid grid-cols-3 gap-2 mt-6 max-w-sm">
                            @foreach(['about_years', 'about_projects', 'about_clients'] as $statField)
                                <div class="rounded-xl border border-white/15 bg-white/10 px-2 py-3 text-center text-[10px] sm:text-xs font-bold text-white"
                                     x-text="lang === 'EN' ? @js($homeEn->{$statField} ?? '') : @js($homeId->{$statField} ?? '')">
                                    {{ $homeId->{$statField} ?? '' }}
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Kolom Kanan: Grid 2x2 Kartu Kaca yang Bisa Digeser Vertikal (Scroll Wheel / Trackpad / Drag Mouse) --}}
                    <div
                        x-data="{
                            dragging: false,
                            startY: 0,
                            startScrollTop: 0,
                            onDown(e) {
                                this.dragging = true;
                                this.startY = e.clientY;
                                this.startScrollTop = this.$refs.aboutScroll.scrollTop;
                            },
                            onMove(e) {
                                if (!this.dragging) return;
                                e.preventDefault();
                                const deltaY = e.clientY - this.startY;
                                this.$refs.aboutScroll.scrollTop = this.startScrollTop - deltaY * 1.25;
                            },
                            onUp() {
                                this.dragging = false;
                            }
                        }"
                        @mousemove.window="onMove($event)"
                        @mouseup.window="onUp()"
                        class="lg:col-span-7 px-6 sm:px-10 lg:pl-4 lg:pr-14 pb-8 lg:pb-0"
                    >
                        <div
                            x-ref="aboutScroll"
                            @mousedown="onDown($event)"
                            :class="dragging ? 'cursor-grabbing' : 'cursor-grab'"
                            class="h-[460px] sm:h-[500px] lg:h-[520px] overflow-y-auto no-scrollbar py-6 lg:py-10 select-none"
                        >
                            <div x-show="lang === 'ID'" class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6">
                                @foreach($aboutOfferings as $offer)
                                    @include('components.about-offering-card', ['offer' => $offer])
                                @endforeach
                            </div>
                            <div x-show="lang === 'EN'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6">
                                @foreach($aboutOfferingsEn as $offer)
                                    @include('components.about-offering-card', ['offer' => $offer])
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. LAYANAN --}}
    <section id="layanan" class="py-20 bg-gradient-to-b from-[#0E2457] to-[#081533] text-white scroll-mt-[72px] overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto">
                <span x-text="lang === 'EN' ? 'WHAT WE DO' : 'LAYANAN KAMI'" class="inline-block px-4 py-1.5 rounded-full border border-white/20 bg-white/10 text-blue-200 text-[11px] font-bold tracking-[0.16em] uppercase">
                    LAYANAN
                </span>
                <h2 x-text="lang === 'EN' ? 'Technology that moves your business forward' : 'Teknologi yang Mendorong Bisnis Anda Maju'" class="mt-4 text-3xl sm:text-4xl font-extrabold leading-tight tracking-tight">
                    Kami Menghadirkan Inovasi untuk Memudahkan Operasional Bisnis Anda
                </h2>
                <p x-text="lang === 'EN' ? 'Explore practical IT solutions tailored to your needs, from planning through ongoing support.' : 'Temukan solusi IT yang sesuai kebutuhan bisnis Anda, mulai dari perencanaan hingga dukungan berkelanjutan.'" class="mt-4 text-sm sm:text-base leading-relaxed text-blue-100/75">
                    Temukan solusi IT yang sesuai kebutuhan bisnis Anda, mulai dari perencanaan hingga dukungan berkelanjutan.
                </p>
            </div>

            {{-- Grid layanan dibatasi agar kartu tetap nyaman dibaca di layar lebar --}}
            <div class="mt-12">
                @if(count($services))
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 lg:gap-6">
                        @foreach($services as $serviceIndex => $service)
                    <article aria-labelledby="service-title-{{ $serviceIndex }}"
                             class="group relative isolate rounded-[24px] p-6 sm:p-7 bg-gradient-to-br {{ $service['gradient'] }} border {{ $service['border'] }} shadow-lg flex flex-col h-full min-h-[320px] overflow-hidden transition duration-300 hover:-translate-y-1 hover:shadow-2xl">
                        {{-- Soft Radial Glow di Sudut Kiri Atas --}}
                        <div class="pointer-events-none absolute -top-16 -right-16 w-48 h-48 rounded-full bg-white/10 blur-3xl transition group-hover:bg-white/15"></div>

                        <div class="relative z-10 flex flex-1 flex-col">
                            {{-- Baris Atas: Ikon + Badge Kategori --}}
                            <div class="flex items-center justify-between">
                                <div class="w-12 h-12 rounded-2xl bg-white/10 border border-white/15 backdrop-blur-sm flex items-center justify-center text-white">
                                    @if($service['icon'] === 'software')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                                        </svg>
                                    @elseif($service['icon'] === 'cloud')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/>
                                        </svg>
                                    @elseif($service['icon'] === 'headset')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 13a8 8 0 0116 0v4a2 2 0 01-2 2h-1a1 1 0 01-1-1v-4a1 1 0 011-1h3M4 13h3a1 1 0 011 1v4a1 1 0 01-1 1H6a2 2 0 01-2-2v-4z"/>
                                        </svg>
                                    @elseif($service['icon'] === 'hardware')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                                        </svg>
                                    @elseif($service['icon'] === 'cctv')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                        </svg>
                                    @else
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    @endif
                                </div>

                                <span class="max-w-[65%] truncate px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 text-[10px] font-bold tracking-[0.12em] uppercase text-blue-100">
                                    {{ $service['tag'] }}
                                </span>
                            </div>

                            {{-- Judul & Daftar Poin Checklist --}}
                            <h3 id="service-title-{{ $serviceIndex }}" x-text="lang === 'EN' ? @js($service['title_en']) : @js($service['title'])" class="mt-7 text-xl sm:text-[22px] font-extrabold text-white leading-snug">
                                {{ $service['title'] }}
                            </h3>
                            @if(filled($service['description']) || filled($service['description_en']))
                                <p x-text="lang === 'EN' ? @js($service['description_en']) : @js($service['description'])" class="mt-3 text-sm leading-relaxed text-blue-100/80">
                                    {{ $service['description'] }}
                                </p>
                            @endif
                            <ul x-show="lang === 'ID'" class="mt-5 space-y-3 text-sm text-blue-100/90">
                                @foreach($service['items'] as $srvItem)
                                    <li class="flex items-start gap-2.5">
                                        <svg class="w-4 h-4 text-blue-200/80 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span>{{ $srvItem }}</span>
                                    </li>
                                @endforeach
                            </ul>
                            <ul x-show="lang === 'EN'" x-cloak class="mt-5 space-y-3 text-sm text-blue-100/90">
                                @foreach($service['items_en'] as $srvItem)
                                    <li class="flex items-start gap-2.5">
                                        <svg class="w-4 h-4 text-blue-200/80 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span>{{ $srvItem }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="relative z-10 mt-auto pt-7">
                            <div class="mb-4 border-t border-white/15"></div>
                            <button type="button" data-service="{{ $service['title'] }}"
                                    @click="selectedContactService = $event.currentTarget.dataset.service; contactModal = true"
                                    class="group/button inline-flex w-full items-center justify-between gap-3 rounded-xl border border-white/20 bg-white/10 px-4 py-3 text-left text-sm font-bold text-white transition hover:border-white/40 hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#0E2457]">
                                <span x-text="lang === 'EN' ? 'Discuss this service' : 'Konsultasikan layanan ini'">Konsultasikan layanan ini</span>
                                <svg class="w-4 h-4 shrink-0 transition-transform group-hover/button:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7l7 7-7 7"/>
                                </svg>
                            </button>
                        </div>
                        </article>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-2xl border border-dashed border-white/20 bg-white/5 px-6 py-10 text-center text-sm text-blue-100/75">
                        <span x-text="lang === 'EN' ? 'Our services will be listed here soon.' : 'Informasi layanan akan segera tersedia.'">Informasi layanan akan segera tersedia.</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- 3 Kartu Keunggulan --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($highlights as $item)
                    <div class="rounded-2xl p-6 transition {{ $item['featured'] ? 'bg-blue-600 text-white shadow-xl shadow-blue-950/50' : 'bg-white text-slate-800' }}">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center mb-4 {{ $item['featured'] ? 'bg-white/20 text-white' : 'bg-blue-50 text-blue-600' }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 x-text="lang === 'EN' ? @js($item['title_en']) : @js($item['title'])" class="text-base sm:text-lg font-bold">{{ $item['title'] }}</h3>
                        <p x-text="lang === 'EN' ? @js($item['desc_en']) : @js($item['desc'])" class="mt-2 text-sm leading-relaxed {{ $item['featured'] ? 'text-blue-100' : 'text-slate-600' }}">
                            {{ $item['desc'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. TEAM KAMI (KARTU BESAR NR DI KIRI + AREA KARTU KECIL 3 KOLOM BISA DIGESER KE BAWAH DI KANAN) --}}
    <section id="tim" class="py-24 bg-gradient-to-b from-[#081533] via-[#0B1E4A] to-[#081533] text-white scroll-mt-[72px]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto">
                <span x-text="lang === 'EN' ? 'OUR TEAM' : 'TEAM KAMI'" class="inline-block px-4 py-1 rounded-full border border-white/20 bg-white/10 text-blue-200 text-[11px] font-bold tracking-widest uppercase">
                    TEAM KAMI
                </span>
                <h2 x-text="lang === 'EN' ? 'Trusted by businesses across industries throughout Indonesia' : 'Dipercaya oleh bisnis dari berbagai industri di seluruh Indonesia'" class="mt-4 text-2xl sm:text-4xl font-extrabold leading-tight">
                    Dipercaya oleh bisnis dari berbagai industri di seluruh Indonesia
                </h2>
                <p x-text="lang === 'EN' ? 'Technology partners for government institutions, hospitals, education institutions, and national private companies.' : 'Mitra teknologi bagi instansi pemerintah, rumah sakit, institusi pendidikan, dan perusahaan swasta nasional.'" class="mt-3 text-slate-300 text-sm sm:text-base">
                    Mitra teknologi bagi instansi pemerintah, rumah sakit, institusi pendidikan, dan perusahaan swasta nasional.
                </p>
            </div>

            {{-- Grid utama: kartu direktur dan anggota tim --}}
            <div class="mt-14 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                {{-- Kartu direktur --}}
                <div class="lg:col-span-5">
                    <div class="bg-white rounded-[28px] p-5 sm:p-6 text-slate-900 shadow-2xl flex flex-col justify-between lg:h-[596px]">
                        <div class="relative rounded-[20px] bg-gradient-to-br from-[#EEF3FA] to-[#DCE8FD] h-[340px] sm:h-[410px] lg:flex-1 overflow-hidden flex items-center justify-center">
                            @if($director['image'])
                                <img src="{{ $director['image'] }}" alt="{{ $director['name'] }}" class="absolute inset-0 w-full h-full object-cover">
                            @else
                                <svg class="w-24 h-24 text-[#A7B8D5]" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="8" r="4" /><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 21a7.5 7.5 0 0115 0" />
                                </svg>
                            @endif
                        </div>
                        <div class="pt-5 px-1 pb-1 shrink-0">
                            <span class="inline-block px-3 py-1 rounded-full bg-[#EDF3FC] text-[#2563EB] text-xs font-semibold">
                                {{ $director['role'] }}
                            </span>
                            <h3 class="mt-2.5 text-xl sm:text-[22px] font-extrabold text-[#0F1E42] leading-snug">
                                {{ $director['name'] }}
                            </h3>
                            <p class="mt-1 text-sm text-slate-500">{{ $director['division'] }}</p>
                            @if($director['email'])
                                <a href="mailto:{{ $director['email'] }}" class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-blue-700 hover:text-blue-900">
                                    <i data-lucide="mail" class="h-3.5 w-3.5"></i>{{ $director['email'] }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Area Kotak-Kotak Kecil 3 Kolom: Bisa Digeser ke Bawah (Scroll Wheel / Trackpad / Drag Mouse / Tombol Panah) --}}
                <div
                    x-data="{
                        dragging: false,
                        startY: 0,
                        startScrollTop: 0,
                        canScrollUp: false,
                        canScrollDown: true,
                        updateShadows() {
                            const el = this.$refs.teamScroll;
                            if (!el) return;
                            this.canScrollUp = el.scrollTop > 8;
                            this.canScrollDown = el.scrollTop + el.clientHeight < el.scrollHeight - 8;
                        },
                        scrollByStep(amount) {
                            this.$refs.teamScroll?.scrollBy({ top: amount, behavior: 'smooth' });
                        },
                        onDown(e) {
                            if (e.target.closest('button')) return;
                            this.dragging = true;
                            this.startY = e.clientY;
                            this.startScrollTop = this.$refs.teamScroll.scrollTop;
                        },
                        onMove(e) {
                            if (!this.dragging) return;
                            e.preventDefault();
                            const deltaY = e.clientY - this.startY;
                            this.$refs.teamScroll.scrollTop = this.startScrollTop - deltaY * 1.3;
                            this.updateShadows();
                        },
                        onUp() {
                            this.dragging = false;
                        }
                    }"
                    x-init="$nextTick(() => updateShadows())"
                    @mousemove.window="onMove($event)"
                    @mouseup.window="onUp()"
                    class="lg:col-span-7 relative"
                >
                    <div
                        x-ref="teamScroll"
                        @scroll="updateShadows()"
                        @mousedown="onDown($event)"
                        :class="dragging ? 'cursor-grabbing' : 'cursor-grab'"
                        class="h-[520px] lg:h-[596px] overflow-y-auto no-scrollbar pr-1 pb-12 select-none scroll-smooth"
                    >
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 sm:gap-5">
                            @foreach($teamMembers as $member)
                                <div class="bg-white rounded-[24px] p-4 sm:p-5 text-slate-900 shadow-lg hover:-translate-y-1 transition-transform duration-200 flex flex-col justify-between">
                                    <div class="relative rounded-[16px] bg-gradient-to-br from-[#EEF3FA] to-[#DCE8FD] h-[160px] sm:h-[180px] flex items-center justify-center overflow-hidden">
                                        @if($member['image'])
                                            <img src="{{ $member['image'] }}" alt="{{ $member['name'] }}" class="absolute inset-0 w-full h-full object-cover">
                                        @else
                                            <svg class="w-14 h-14 text-[#A7B8D5]" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24" aria-hidden="true">
                                                <circle cx="12" cy="8" r="4" /><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 21a7.5 7.5 0 0115 0" />
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="pt-4 px-0.5 pb-1">
                                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#EDF3FC] text-[#2563EB] text-[11px] font-semibold">
                                            {{ $member['role'] }}
                                        </span>
                                        <h4 class="mt-2 text-sm font-bold text-[#0F1E42] truncate">
                                            {{ $member['name'] }}
                                        </h4>
                                        <p class="mt-1 text-[11px] text-slate-500 line-clamp-1">{{ $member['division'] }}</p>
                                        @if($member['email'])
                                            <a href="mailto:{{ $member['email'] }}" class="mt-2 inline-flex max-w-full items-center gap-1 text-[10px] font-semibold text-blue-700 hover:text-blue-900">
                                                <i data-lucide="mail" class="h-3 w-3 shrink-0"></i><span class="truncate">{{ $member['email'] }}</span>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Gradasi Halus & Tombol Navigasi Geser Atas/Bawah --}}
                    <div
                        x-show="canScrollDown"
                        x-transition.opacity
                        class="pointer-events-none absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#0A1B42] via-[#0A1B42]/70 to-transparent rounded-b-2xl"
                    ></div>

                    <div class="absolute bottom-3 right-3 flex items-center gap-2 z-10">
                        <button
                            type="button"
                            x-show="canScrollUp"
                            x-cloak
                            @click="scrollByStep(-300)"
                            class="w-9 h-9 rounded-full bg-white/15 hover:bg-blue-600 border border-white/25 backdrop-blur-md text-white flex items-center justify-center shadow-lg transition"
                            aria-label="Geser tim ke atas"
                            title="Geser ke atas"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
                            </svg>
                        </button>
                        <button
                            type="button"
                            x-show="canScrollDown"
                            @click="scrollByStep(300)"
                            class="inline-flex items-center gap-1.5 px-3.5 h-9 rounded-full bg-blue-600/90 hover:bg-blue-500 border border-white/20 backdrop-blur-md text-white text-xs font-semibold shadow-lg transition"
                            aria-label="Geser tim ke bawah"
                            title="Geser ke bawah"
                        >
                            <span>Geser ke bawah</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. PORTOFOLIO --}}
    <section id="proyek" class="py-20 bg-white scroll-mt-[72px]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto">
                <span x-text="lang === 'EN' ? 'PORTFOLIO' : 'PORTOFOLIO'" class="inline-block px-4 py-1 rounded-full border border-slate-200 bg-slate-50 text-blue-700 text-[11px] font-bold tracking-widest uppercase">
                    PORTOFOLIO
                </span>
                <h2 x-text="lang === 'EN' ? 'Projects We Have Delivered' : 'Proyek yang Telah Kami Selesaikan'" class="mt-4 text-2xl sm:text-4xl font-extrabold text-slate-900">
                    Proyek yang Telah Kami Selesaikan
                </h2>
                <p x-text="lang === 'EN' ? 'Technology solutions delivered for government institutions, state-owned enterprises, hospitals, and private companies.' : 'Beragam solusi teknologi yang sudah kami hadirkan untuk instansi pemerintah, BUMN, rumah sakit, dan perusahaan swasta.'" class="mt-3 text-slate-600 text-sm sm:text-base">
                    Beragam solusi teknologi yang sudah kami hadirkan untuk instansi pemerintah, BUMN, rumah sakit, dan perusahaan swasta.
                </p>
            </div>

            @if(count($projects))
                <div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($projects as $project)
                        <a href="{{ $project['detail_url'] }}" class="group rounded-2xl border border-slate-200 overflow-hidden bg-white hover:-translate-y-1 hover:shadow-xl transition-all flex flex-col focus:outline-none focus:ring-4 focus:ring-blue-200"
                           aria-label="Lihat studi kasus {{ $project['title'] }}">
                            <div class="relative h-52 overflow-hidden bg-gradient-to-br {{ $project['banner'] }}">
                                @if($project['cover_url'])
                                    <img src="{{ $project['cover_url'] }}" alt="Sampul {{ $project['title'] }}" loading="lazy"
                                         class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-slate-950/15"></div>
                                @else
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <svg class="w-14 h-14 text-white/75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif
                                <div class="absolute inset-x-4 top-4 flex items-center justify-between gap-2">
                                    <span class="px-3 py-1 rounded-full bg-white/95 text-slate-800 text-[11px] font-bold">{{ $project['category'] }}</span>
                                    <span x-text="(lang === 'EN' ? 'Completed' : 'Selesai') + ' • ' + @js($project['year'])" class="px-3 py-1 rounded-full bg-slate-950/45 backdrop-blur-sm text-white text-[11px] font-semibold">Selesai • {{ $project['year'] }}</span>
                                </div>
                                <div class="absolute bottom-4 left-5 right-5">
                                    <p class="text-xs text-white/80 font-medium">{{ $project['client'] }}</p>
                                    <h3 class="mt-1 text-lg font-extrabold text-white leading-snug">{{ $project['title'] }}</h3>
                                </div>
                            </div>

                            <div class="p-5 flex-1 flex flex-col">
                                <p class="text-sm text-slate-600 leading-relaxed line-clamp-3">{{ $project['desc'] }}</p>
                                @if($project['tech_list'])
                                    <div class="mt-4 flex flex-wrap gap-1.5">
                                        @foreach(array_slice($project['tech_list'], 0, 3) as $technology)
                                            <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-800 text-[10px] font-bold">{{ $technology }}</span>
                                        @endforeach
                                        @if(count($project['tech_list']) > 3)
                                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-[10px] font-bold">+{{ count($project['tech_list']) - 3 }}</span>
                                        @endif
                                    </div>
                                @endif
                                <span class="mt-5 pt-4 border-t border-slate-100 inline-flex items-center gap-2 text-xs font-extrabold text-blue-700 group-hover:text-blue-900">
                                    <span x-text="lang === 'EN' ? 'View case study' : 'Lihat studi kasus'">Lihat studi kasus</span>
                                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7 7 7-7 7"/>
                                    </svg>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="mt-12 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-10 text-center">
                    <i data-lucide="folder-open" class="w-10 h-10 text-slate-300 mx-auto"></i>
                    <p x-text="lang === 'EN' ? 'No portfolio projects yet' : 'Portofolio belum tersedia'" class="mt-3 text-sm font-bold text-slate-700">Portofolio belum tersedia</p>
                    <p x-text="lang === 'EN' ? 'Published case studies will appear here.' : 'Studi kasus akan ditampilkan di sini setelah dipublikasikan.'" class="mt-1 text-xs text-slate-500">Studi kasus akan ditampilkan di sini setelah dipublikasikan.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- 6. LEGALITAS --}}
    <section id="legalitas" x-data="{ activeDoc: null }" @keydown.escape.window="activeDoc = null" class="scroll-mt-[72px] bg-gradient-to-b from-slate-50 via-white to-blue-50/60 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-5 border-b border-slate-200 pb-7 sm:pb-9 lg:grid-cols-12 lg:items-end lg:gap-10">
                <div class="lg:col-span-7">
                    <p x-text="lang === 'EN' ? 'TRUST & TRANSPARENCY' : 'TRANSPARANSI PERUSAHAAN'" class="text-[11px] font-extrabold tracking-[0.2em] text-blue-700 uppercase">Transparansi perusahaan</p>
                    <h2 x-text="lang === 'EN' ? 'Official documents' : 'Dokumen dan legalitas'" class="mt-3 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">Dokumen dan legalitas</h2>
                </div>
                <div class="flex flex-col gap-3 lg:col-span-5 lg:items-end">
                    <p x-text="lang === 'EN' ? 'Access public company documents and review their key information before starting a partnership.' : 'Akses dokumen perusahaan yang tersedia untuk publik dan tinjau informasinya sebelum memulai kerja sama.'" class="max-w-xl text-sm leading-relaxed text-slate-600 lg:text-right sm:text-base">
                        Akses dokumen perusahaan yang tersedia untuk publik dan tinjau informasinya sebelum memulai kerja sama.
                    </p>
                    @if(count($legalities))
                        <span class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-white px-3 py-1.5 text-xs font-bold text-blue-800 shadow-sm">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                            {{ count($legalities) }}
                            <span x-text="lang === 'EN' ? 'published documents' : 'dokumen tersedia'">dokumen tersedia</span>
                        </span>
                    @endif
                </div>
            </div>

            @if(count($legalities))
                @php
                    $legalCoverPalettes = [
                        'from-blue-700 via-indigo-700 to-violet-900',
                        'from-emerald-700 via-teal-700 to-cyan-900',
                        'from-amber-600 via-orange-700 to-rose-900',
                        'from-slate-700 via-slate-800 to-blue-950',
                    ];
                @endphp
                <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3 sm:gap-6">
                    @foreach($legalities as $docIndex => $doc)
                        <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                            <div class="relative flex h-48 items-center justify-center overflow-hidden bg-gradient-to-br {{ $legalCoverPalettes[$docIndex % count($legalCoverPalettes)] }}">
                                <div class="pointer-events-none absolute -right-10 -top-14 h-44 w-44 rounded-full border-[24px] border-white/10"></div>
                                <div class="pointer-events-none absolute -bottom-20 -left-10 h-48 w-48 rounded-full bg-white/10 blur-2xl"></div>
                                <span class="absolute left-3 top-3 max-w-[65%] truncate rounded-full border border-white/20 bg-white/15 px-3 py-1.5 text-[10px] font-bold text-white backdrop-blur">
                                    {{ $doc['badge'] }}
                                </span>
                                <span class="absolute right-3 top-3 rounded-full {{ $doc['is_verified'] ? 'bg-emerald-300 text-emerald-950' : 'bg-amber-200 text-amber-950' }} px-2.5 py-1.5 text-[10px] font-extrabold">
                                    <span x-text="lang === 'EN' ? @js($doc['is_verified'] ? 'REVIEWED' : 'INTERNAL REVIEW') : @js($doc['is_verified'] ? 'DITINJAU' : 'BELUM DITINJAU')">{{ $doc['is_verified'] ? 'DITINJAU' : 'BELUM DITINJAU' }}</span>
                                </span>

                                <div class="relative w-28 rotate-2 rounded-xl border border-white/70 bg-white p-3.5 shadow-2xl transition duration-300 group-hover:rotate-0 group-hover:scale-105">
                                    <div class="flex items-center justify-between">
                                        <svg class="h-6 w-6 text-blue-700" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2zm7 0v5h5m-10 5h6m-6 4h6"/>
                                        </svg>
                                        <span class="rounded bg-slate-100 px-1.5 py-1 text-[8px] font-extrabold tracking-wide text-slate-600">{{ $doc['format'] ?: 'FILE' }}</span>
                                    </div>
                                    <div class="mt-4 space-y-1.5">
                                        <span class="block h-1 w-full rounded bg-slate-200"></span>
                                        <span class="block h-1 w-4/5 rounded bg-slate-200"></span>
                                        <span class="block h-1 w-3/5 rounded bg-slate-200"></span>
                                    </div>
                                    <p class="mt-3 truncate border-t border-slate-100 pt-2 text-[8px] font-semibold text-slate-500">{{ $doc['number'] }}</p>
                                </div>

                                <span class="absolute bottom-3 right-3 rounded-lg border border-white/20 bg-slate-950/20 px-2.5 py-1 text-[10px] font-bold text-white/90 backdrop-blur">
                                    {{ $doc['file_size'] }}
                                </span>
                            </div>

                            <div class="flex flex-1 flex-col p-5">
                                <h3 class="text-base font-extrabold leading-snug text-slate-950">{{ $doc['title'] }}</h3>
                                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-[11px]">
                                    <span class="min-w-0 truncate rounded-md bg-slate-100 px-2 py-1 font-semibold text-slate-600">No. {{ $doc['number'] }}</span>
                                    <span class="font-medium text-slate-500" x-text="lang === 'EN' ? 'Issued ' + @js($doc['issued_date']) : 'Terbit ' + @js($doc['issued_date'])">Terbit {{ $doc['issued_date'] }}</span>
                                </div>
                                <p class="mt-3 flex-1 text-sm leading-relaxed text-slate-600 line-clamp-3">{{ $doc['detail'] }}</p>
                            </div>

                            <div class="grid grid-cols-2 gap-3 px-5 pb-5">
                                <button type="button" @click="activeDoc = @js($doc)"
                                        class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-blue-200 bg-white px-3 py-2.5 text-xs font-bold text-blue-800 transition hover:border-blue-300 hover:bg-blue-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-100">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                        <circle cx="11" cy="11" r="7"/><path stroke-linecap="round" stroke-linejoin="round" d="m20 20-4-4"/>
                                    </svg>
                                    <span x-text="lang === 'EN' ? 'Details' : 'Detail'">Detail</span>
                                </button>
                                @if($doc['file_url'])
                                    <a href="{{ $doc['file_url'] }}" target="_blank" rel="noopener"
                                       class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-700 px-3 py-2.5 text-center text-xs font-bold text-white shadow-sm transition hover:bg-blue-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-200">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 3h7v7m-1-6-9 9M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/>
                                        </svg>
                                        <span x-text="lang === 'EN' ? 'View document' : 'Lihat dokumen'">Lihat dokumen</span>
                                    </a>
                                @else
                                    <span aria-disabled="true" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-slate-100 px-3 py-2.5 text-center text-xs font-semibold text-slate-400">
                                        <span x-text="lang === 'EN' ? 'File unavailable' : 'File tidak tersedia'">File tidak tersedia</span>
                                    </span>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-10 max-w-2xl mx-auto rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center shadow-sm">
                    <svg class="w-10 h-10 mx-auto text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p x-text="lang === 'EN' ? 'No legal documents have been published yet.' : 'Belum ada dokumen legalitas yang dipublikasikan.'" class="mt-3 text-sm font-bold text-slate-700">Belum ada dokumen legalitas yang dipublikasikan.</p>
                    <p x-text="lang === 'EN' ? 'Documents will appear here after they are published by an administrator.' : 'Dokumen akan tampil di sini setelah diterbitkan oleh admin.'" class="mt-1 text-xs text-slate-500">Dokumen akan tampil di sini setelah diterbitkan oleh admin.</p>
                </div>
            @endif
        </div>

        {{-- Modal Preview Legalitas --}}
        <div x-show="activeDoc" x-cloak x-transition.opacity role="dialog" aria-modal="true" aria-labelledby="legal-document-title"
             @click.self="activeDoc = null"
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm">
            <div class="w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl">
                <div class="flex items-start justify-between gap-4 border-b border-slate-100 px-6 py-5">
                    <div class="min-w-0">
                        <p x-text="lang === 'EN' ? 'DOCUMENT INFORMATION' : 'INFORMASI DOKUMEN'" class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-blue-700">Informasi dokumen</p>
                        <h3 id="legal-document-title" class="mt-1 text-lg font-extrabold leading-snug text-slate-950" x-text="activeDoc?.title"></h3>
                    </div>
                    <button type="button" @click="activeDoc = null" aria-label="Tutup detail dokumen" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xl leading-none text-slate-500 transition hover:bg-slate-200 hover:text-slate-800">&times;</button>
                </div>
                <div class="space-y-4 px-6 py-5 text-sm text-slate-600">
                    <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="rounded-xl bg-slate-50 p-3">
                            <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-500" x-text="lang === 'EN' ? 'Authority' : 'Instansi / Penerbit'">Instansi / Penerbit</dt>
                            <dd class="mt-1 font-semibold text-slate-900" x-text="activeDoc?.badge"></dd>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-3">
                            <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-500" x-text="lang === 'EN' ? 'Document number' : 'Nomor dokumen'">Nomor dokumen</dt>
                            <dd class="mt-1 font-semibold text-slate-900" x-text="activeDoc?.number"></dd>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-3">
                            <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-500" x-text="lang === 'EN' ? 'Issue date' : 'Tanggal terbit'">Tanggal terbit</dt>
                            <dd class="mt-1 font-semibold text-slate-900" x-text="activeDoc?.issued_date"></dd>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-3">
                            <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-500" x-text="lang === 'EN' ? 'Review status' : 'Status review'">Status review</dt>
                            <dd class="mt-1 font-semibold text-slate-900" x-text="activeDoc?.status"></dd>
                        </div>
                    </dl>
                    <p class="whitespace-pre-line leading-relaxed" x-text="activeDoc?.detail"></p>
                </div>
                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-end">
                    <button type="button" @click="activeDoc = null" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-100" x-text="lang === 'EN' ? 'Close' : 'Tutup'">Tutup</button>
                    <a x-show="activeDoc?.file_url" :href="activeDoc?.file_url" target="_blank" rel="noopener"
                       class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-2 text-xs font-bold text-white transition hover:bg-blue-800"
                       x-text="lang === 'EN' ? 'Open document' : 'Buka dokumen'">Buka dokumen</a>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. PARTNER & KLIEN KAMI --}}
    <section id="klien" class="relative isolate flex min-h-[calc(100vh-72px)] flex-col justify-center overflow-hidden scroll-mt-[72px] bg-[#071638] py-20 text-white lg:py-24">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="absolute -left-40 -top-48 h-[34rem] w-[34rem] rounded-full bg-blue-600/20 blur-3xl"></div>
            <div class="absolute -bottom-56 -right-36 h-[36rem] w-[36rem] rounded-full bg-cyan-500/10 blur-3xl"></div>
            <div class="absolute inset-0 opacity-[0.08]" style="background-image: radial-gradient(rgba(255,255,255,.55) 1px, transparent 1px); background-size: 28px 28px;"></div>
        </div>

        <div class="relative mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-end gap-7 lg:grid-cols-12 lg:gap-10">
                <div class="lg:col-span-8">
                    <span class="inline-flex items-center gap-2 rounded-full border border-blue-300/20 bg-blue-300/10 px-3.5 py-1.5 text-[10px] font-extrabold uppercase tracking-[0.18em] text-cyan-200">
                        <i data-lucide="orbit" class="h-3.5 w-3.5"></i>
                        <span x-text="lang === 'EN' ? 'A NETWORK BUILT ON TRUST' : 'EKOSISTEM KOLABORASI'">Ekosistem kolaborasi</span>
                    </span>
                    <h2 x-text="lang === 'EN' ? 'Better outcomes, built together.' : 'Kolaborasi hebat, tumbuh bersama.'" class="mt-5 max-w-3xl text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl lg:text-5xl">
                        Kolaborasi hebat, tumbuh bersama.
                    </h2>
                    <p x-text="lang === 'EN' ? 'We work alongside organizations who share our vision for thoughtful, dependable technology.' : 'Kami bertumbuh bersama organisasi yang percaya bahwa teknologi terbaik lahir dari kolaborasi dan kepercayaan.'" class="mt-4 max-w-2xl text-sm leading-relaxed text-blue-100/80 sm:text-base">
                        Kami bertumbuh bersama organisasi yang percaya bahwa teknologi terbaik lahir dari kolaborasi dan kepercayaan.
                    </p>
                </div>
                <div class="lg:col-span-4">
                    <div class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/[0.07] p-4 shadow-xl shadow-blue-950/20 backdrop-blur sm:p-5">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-300 to-blue-500 text-blue-950 shadow-lg shadow-cyan-950/20">
                            <i data-lucide="handshake" class="h-6 w-6"></i>
                        </span>
                        <div>
                            <p class="text-2xl font-extrabold tracking-tight">{{ count($clients) }}</p>
                            <p x-text="lang === 'EN' ? 'Trusted partners in our network' : 'Mitra dalam jaringan kolaborasi kami'" class="text-xs leading-relaxed text-blue-100/75">
                                Mitra dalam jaringan kolaborasi kami
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            @if(count($clients))
                <div class="mt-9 grid grid-cols-2 gap-3 sm:mt-12 sm:grid-cols-3 sm:gap-4 lg:grid-cols-4 xl:grid-cols-5">
                    @foreach($clients as $clientIndex => $client)
                        <article class="group relative flex aspect-[4/3] items-center justify-center overflow-hidden rounded-2xl border border-white/10 bg-white p-5 shadow-lg shadow-blue-950/20 transition duration-300 hover:-translate-y-1 hover:border-cyan-200/60 hover:shadow-2xl hover:shadow-blue-950/40 sm:p-6">
                            <div aria-hidden="true" class="pointer-events-none absolute -right-8 -top-10 h-28 w-28 rounded-full bg-blue-100/70 blur-2xl transition duration-500 group-hover:bg-cyan-200/80"></div>
                            <div aria-hidden="true" class="pointer-events-none absolute bottom-3 left-3 right-3 h-px bg-gradient-to-r from-transparent via-blue-100 to-transparent"></div>
                            <img src="{{ $client['logo'] }}" alt="Logo mitra {{ $clientIndex + 1 }}" loading="lazy" class="relative max-h-full max-w-full object-contain transition duration-300 group-hover:scale-105">
                            <span class="absolute bottom-1.5 left-1/2 -translate-x-1/2 rounded-full bg-white/90 px-2.5 py-1 text-[8px] font-extrabold uppercase tracking-[0.16em] text-slate-400 opacity-0 shadow-sm transition duration-300 group-hover:opacity-100">
                                <span x-text="lang === 'EN' ? 'Partner network' : 'Mitra Natusi'">Mitra Natusi</span>
                            </span>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-9 rounded-3xl border border-white/15 bg-white/[0.06] px-6 py-10 text-center shadow-inner backdrop-blur sm:mt-12 sm:py-14">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-cyan-200"><i data-lucide="network" class="h-7 w-7"></i></span>
                    <h3 x-text="lang === 'EN' ? 'Our network is growing' : 'Jaringan partner sedang bertumbuh'" class="mt-4 text-lg font-extrabold text-white">Jaringan partner sedang bertumbuh</h3>
                    <p x-text="lang === 'EN' ? 'Partner logos will appear here.' : 'Logo partner akan ditampilkan di sini.'" class="mt-1 text-sm text-blue-100/70">Logo partner akan ditampilkan di sini.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- 8. PROGRAM EDUKASI --}}
    <section id="edukasi" class="relative isolate scroll-mt-[72px] overflow-hidden bg-[#f5f8ff] py-20 sm:py-24">
        <div aria-hidden="true" class="pointer-events-none absolute -right-40 -top-32 h-96 w-96 rounded-full bg-blue-200/40 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-48 -left-40 h-96 w-96 rounded-full bg-indigo-100/70 blur-3xl"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <p class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-white/80 px-3 py-1.5 text-[11px] font-extrabold tracking-[0.12em] text-blue-700 shadow-sm">
                    <i data-lucide="graduation-cap" class="h-4 w-4"></i>
                    <span x-text="lang === 'EN' ? 'INTERNSHIP & BOOTCAMP' : 'MAGANG & BOOTCAMP'">MAGANG &amp; BOOTCAMP</span>
                </p>
                <h2 x-text="lang === 'EN' ? 'Natusi Learning Programs' : 'Program Edukasi Natusi'" class="mt-4 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl lg:text-5xl">Program Edukasi Natusi</h2>
                <p x-text="lang === 'EN' ? 'Join a Natusi BootCamp and get ready to start your career.' : 'Dengan mengikuti BootCamp Natusi, Anda dipersiapkan untuk siap langsung bekerja.'" class="mt-4 max-w-2xl text-sm leading-7 text-slate-600 sm:text-base">
                    Dengan mengikuti BootCamp Natusi, Anda dipersiapkan untuk siap langsung bekerja.
                </p>
            </div>

            @if(session('education_success'))
                <div role="status" class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('education_success') }}
                </div>
            @endif
            @php($educationErrors = $errors->getBag('education'))
            @if($educationErrors->any())
                <div role="alert" class="mt-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <p class="font-bold" x-text="lang === 'EN' ? 'Application not sent. Please review:' : 'Pendaftaran belum terkirim. Periksa kembali:'">Pendaftaran belum terkirim. Periksa kembali:</p>
                    <ul class="mt-1 list-disc list-inside">
                        @foreach($educationErrors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            @if(count($educationCards))
                <div class="mt-10 grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 xl:grid-cols-4">
                    @foreach($educationCards as $card)
                        <article class="group flex h-full flex-col overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-[0_10px_30px_rgba(15,23,42,0.06)] transition duration-300 hover:-translate-y-1 hover:border-blue-200 hover:shadow-[0_18px_40px_rgba(37,99,235,0.12)]">
                            <div class="relative aspect-[16/7] overflow-hidden bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-950">
                            @if($card['image_url'])
                                <img src="{{ $card['image_url'] }}" alt="{{ $card['title'] }}" loading="lazy"
                                     class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
                            @else
                                <span aria-hidden="true" class="absolute -right-10 -top-16 h-64 w-64 rounded-full border border-white/10"></span>
                                <span aria-hidden="true" class="absolute -right-2 -top-8 h-48 w-48 rounded-full border border-white/10"></span>
                                <div class="relative flex h-full items-center justify-between px-6 text-white sm:px-8">
                                    <span class="flex h-16 w-16 items-center justify-center rounded-2xl border border-white/20 bg-white/10 text-blue-100 shadow-lg backdrop-blur-sm">
                                        <i data-lucide="graduation-cap" class="h-8 w-8"></i>
                                    </span>
                                    <span class="max-w-[220px] text-right text-xs font-extrabold uppercase leading-5 tracking-[0.16em] text-blue-100/90 sm:text-sm"
                                          x-text="lang === 'EN' ? 'Learn. Build. Grow.' : 'Belajar. Berkarya. Bertumbuh.'">Belajar. Berkarya. Bertumbuh.</span>
                                </div>
                            @endif
                            </div>
                            <div class="flex flex-1 flex-col p-5 sm:p-7">
                                <h3 class="text-xl font-extrabold leading-tight tracking-tight text-slate-900">{{ $card['title'] }}</h3>
                                <p class="mt-3 text-sm leading-6 text-slate-600">{{ $card['description'] }}</p>
                                <div class="mt-auto flex flex-col gap-3 border-t border-slate-100 pt-5">
                                    <a href="https://wa.me/{{ $whatsAppNumber }}?text={{ rawurlencode('Halo Natusi, saya ingin informasi lengkap mengenai ' . $card['title'] . '.') }}"
                                       target="_blank" rel="noopener noreferrer"
                                       class="inline-flex min-h-11 flex-1 items-center justify-center gap-2 rounded-xl border border-emerald-200 bg-white px-4 py-2.5 text-sm font-bold text-emerald-800 transition hover:bg-emerald-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-100">
                                        <svg viewBox="0 0 32 32" aria-hidden="true" class="h-5 w-5 shrink-0 fill-current text-emerald-600">
                                            <path fill-rule="evenodd" d="M16.04 2C8.32 2 2.04 8.28 2.04 16c0 2.47.65 4.88 1.88 7L2 30l7.2-1.89A13.93 13.93 0 0 0 16.04 30C23.76 30 30.04 23.72 30.04 16S23.76 2 16.04 2Zm0 25.46c-2.14 0-4.24-.58-6.08-1.68l-.44-.26-4.27 1.12 1.14-4.16-.29-.45A11.55 11.55 0 1 1 16.04 27.46Zm6.34-8.65c-.35-.18-2.05-1.01-2.37-1.13-.32-.12-.55-.18-.78.18-.23.35-.9 1.13-1.1 1.36-.2.23-.4.26-.75.09-.35-.18-1.49-.55-2.84-1.75-1.05-.94-1.76-2.1-1.97-2.45-.2-.35-.02-.54.15-.71.16-.16.35-.4.53-.6.18-.2.23-.35.35-.58.12-.23.06-.44-.03-.62-.09-.18-.78-1.88-1.07-2.57-.28-.68-.57-.59-.78-.6h-.67c-.23 0-.61.09-.93.44-.32.35-1.22 1.19-1.22 2.89 0 1.7 1.25 3.35 1.42 3.58.18.23 2.45 3.74 5.93 5.24.83.36 1.48.57 1.99.73.84.27 1.6.23 2.2.14.67-.1 2.05-.84 2.34-1.65.29-.81.29-1.5.2-1.65-.09-.15-.32-.23-.67-.41Z"/>
                                        </svg>
                                        <span x-text="lang === 'EN' ? 'Complete Information' : 'Informasi Lengkap'">Informasi Lengkap</span>
                                    </a>
                                    @if(filled($card['button_url']))
                                        <a href="{{ $card['button_url'] }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex min-h-11 flex-1 items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-blue-700 hover:shadow-md focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-100">
                                            <span>Link Pendaftaran</span>
                                            <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                                        </a>
                                    @else
                                        <span aria-disabled="true" title="Link pendaftaran belum tersedia"
                                              class="inline-flex min-h-11 flex-1 cursor-not-allowed items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-100 px-4 py-2.5 text-sm font-bold text-slate-400">
                                            <i data-lucide="clipboard-list" class="h-4 w-4"></i>
                                            <span>Link Pendaftaran</span>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-10 rounded-3xl border border-dashed border-slate-300 bg-white p-8 text-center shadow-sm">
                    <i data-lucide="book-open-text" class="w-9 h-9 mx-auto text-slate-300"></i>
                    <h3 class="mt-3 text-sm font-bold text-slate-700">Kartu program belum tersedia</h3>
                    <p class="mt-1 text-xs text-slate-500">Informasi program akan ditampilkan setelah diperbarui oleh tim Natusi.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- 9. KARIER & LOWONGAN --}}
    <section id="karier" class="relative isolate scroll-mt-[72px] overflow-hidden bg-gradient-to-b from-slate-50 via-white to-blue-50/70 py-20">
        <div aria-hidden="true" class="pointer-events-none absolute -right-36 -top-32 h-96 w-96 rounded-full bg-blue-100/70 blur-3xl"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-3xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-white px-3 py-1.5 text-[10px] font-extrabold tracking-[0.18em] text-blue-700 shadow-sm">
                        <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                        <span x-text="lang === 'EN' ? 'CAREERS AT NATUSI' : 'KARIER DI NATUSI'">Karier di Natusi</span>
                    </span>
                    <h2 x-text="lang === 'EN' ? 'Build your next chapter with us.' : 'Bangun langkah karier berikutnya bersama kami.'" class="mt-4 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">
                        Bangun langkah karier berikutnya bersama kami.
                    </h2>
                    <p x-text="lang === 'EN' ? 'Explore open roles, learn what to expect, and apply directly through our website.' : 'Jelajahi posisi yang tersedia, kenali informasinya, lalu kirim lamaran langsung melalui website.'" class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
                        Jelajahi posisi yang tersedia, kenali informasinya, lalu kirim lamaran langsung melalui website.
                    </p>
                </div>
                <div class="inline-flex items-center gap-3 self-start rounded-2xl border border-blue-100 bg-white px-4 py-3 shadow-sm lg:self-auto">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white shadow-md shadow-blue-900/20">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="7" width="18" height="13" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18m-11 0v2h4v-2"/>
                        </svg>
                    </span>
                    <span>
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500" x-text="lang === 'EN' ? 'Open opportunities' : 'Kesempatan terbuka'">Kesempatan terbuka</span>
                        <span class="mt-0.5 block text-sm font-extrabold text-slate-900" x-text="lang === 'EN' ? '{{ $openJobs->count() }} positions available' : '{{ $openJobs->count() }} posisi tersedia'">{{ $openJobs->count() }} posisi tersedia</span>
                    </span>
                </div>
            </div>

            @if(session('application_success'))
                <div role="status" class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('application_success') }}
                </div>
            @endif
            @if(session('application_error'))
                <div role="alert" class="mt-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    {{ session('application_error') }}
                </div>
            @endif
            @php($applicationErrors = $errors->getBag('application'))
            @if($applicationErrors->any())
                <div role="alert" class="mt-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <p class="font-bold" x-text="lang === 'EN' ? 'Application not sent. Please review:' : 'Lamaran belum terkirim. Periksa kembali:'">Lamaran belum terkirim. Periksa kembali:</p>
                    <ul class="mt-1 list-disc list-inside">
                        @foreach($applicationErrors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            @if($openJobs->isNotEmpty())
                <div class="mt-9 grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @foreach($openJobs as $job)
                        <article class="group relative isolate overflow-hidden rounded-3xl border border-blue-100 bg-gradient-to-br from-white via-white to-blue-50/70 p-5 shadow-[0_12px_36px_-24px_rgba(30,64,175,0.35)] transition duration-300 hover:-translate-y-1 hover:border-blue-200 hover:shadow-xl sm:p-7">
                            <div class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-600 via-indigo-500 to-cyan-400"></div>
                            <div aria-hidden="true" class="pointer-events-none absolute -right-16 top-8 -z-10 h-40 w-40 rounded-full bg-blue-100/70 blur-3xl transition group-hover:bg-cyan-100"></div>

                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 flex-wrap items-center gap-2">
                                    <span class="rounded-full border border-blue-100 bg-white px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wide text-blue-800">{{ $job->department }}</span>
                                    <span class="rounded-full bg-slate-100 px-3 py-1.5 text-[10px] font-bold text-slate-600">{{ $job->type }}</span>
                                </div>
                                <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-emerald-100 bg-emerald-50 px-2.5 py-1.5 text-[9px] font-extrabold uppercase tracking-wide text-emerald-800">
                                    <span class="relative flex h-2 w-2">
                                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60"></span>
                                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                                    </span>
                                    <span x-text="lang === 'EN' ? 'Open' : 'Dibuka'">Dibuka</span>
                                </span>
                            </div>

                            <h3 class="mt-5 text-xl font-extrabold leading-snug tracking-tight text-slate-950 transition group-hover:text-blue-800 sm:text-2xl">{{ $job->title }}</h3>
                            <p x-text="lang === 'EN' ? 'We are looking for a teammate to grow with us.' : 'Kami mencari rekan baru untuk bertumbuh dan berkarya bersama.'" class="mt-2 text-xs leading-relaxed text-slate-500 sm:text-sm">
                                Kami mencari rekan baru untuk bertumbuh dan berkarya bersama.
                            </p>

                            <div class="mt-5 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                                <div class="flex min-w-0 items-start gap-3 rounded-xl border border-slate-100 bg-white/80 p-3.5">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>
                                        </svg>
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block text-[9px] font-extrabold uppercase tracking-wider text-slate-400" x-text="lang === 'EN' ? 'Location' : 'Lokasi'">Lokasi</span>
                                        <span class="mt-1 block break-words text-xs font-bold text-slate-700">{{ $job->location }}</span>
                                    </span>
                                </div>
                                <div class="flex min-w-0 items-start gap-3 rounded-xl border border-slate-100 bg-white/80 p-3.5">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-700">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                                            <rect x="3" y="5" width="18" height="16" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M16 3v4M8 3v4M3 10h18m-12 4h.01M12 14h.01M15 14h.01M9 17h.01M12 17h.01"/>
                                        </svg>
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block text-[9px] font-extrabold uppercase tracking-wider text-slate-400" x-text="lang === 'EN' ? 'Apply by' : 'Batas lamaran'">Batas lamaran</span>
                                        <span class="mt-1 block text-xs font-bold text-slate-700">{{ $job->deadline_date->format('d/m/Y') }}</span>
                                    </span>
                                </div>
                            </div>

                            <div class="mt-5 flex flex-col gap-2 border-t border-blue-100/80 pt-4 sm:flex-row">
                                <button type="button"
                                        data-application-url="{{ route('careers.apply', $job) }}"
                                        data-job-title="{{ $job->title }}"
                                        @click="applicationFormAction = $event.currentTarget.dataset.applicationUrl; applicationJobTitle = $event.currentTarget.dataset.jobTitle; applicationModal = true"
                                        class="inline-flex min-h-11 flex-1 items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-200">
                                    <span x-text="lang === 'EN' ? 'Apply for this role' : 'Lamar posisi ini'">Lamar posisi ini</span>
                                    <svg class="h-4 w-4 transition group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                                    </svg>
                                </button>
                                <button type="button"
                                        data-service="{{ 'Lowongan: ' . $job->title }}"
                                        @click="selectedContactService = $event.currentTarget.dataset.service; contactModal = true"
                                        class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-100">
                                    <span x-text="lang === 'EN' ? 'Ask about this role' : 'Tanya posisi'">Tanya posisi</span>
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="mt-5 flex items-start gap-3 rounded-2xl border border-blue-100 bg-white/80 px-4 py-3.5 text-xs leading-relaxed text-slate-600">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-blue-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 11v5m0-8h.01"/>
                    </svg>
                    <p x-text="lang === 'EN' ? 'Resume files accepted: PDF, DOC, or DOCX (up to 10 MB). Applications are stored privately and accessible only to administrators.' : 'CV diterima dalam format PDF, DOC, atau DOCX (maksimal 10 MB). Lamaran tersimpan secara privat dan hanya dapat diakses admin.'">
                        CV diterima dalam format PDF, DOC, atau DOCX (maksimal 10 MB). Lamaran tersimpan secara privat dan hanya dapat diakses admin.
                    </p>
                </div>
            @else
                <div id="career-empty-state" class="mt-9 overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-[0_20px_60px_-36px_rgba(30,64,175,0.4)]">
                    <div class="grid min-h-[280px] md:grid-cols-5">
                        <div class="relative flex min-h-52 flex-col justify-between overflow-hidden bg-gradient-to-br from-[#0C1C4B] via-[#1748A8] to-[#2563EB] p-6 text-white sm:p-8 md:col-span-2">
                            <div aria-hidden="true" class="pointer-events-none absolute -right-16 -top-20 h-56 w-56 rounded-full border-[28px] border-white/10"></div>
                            <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 -left-12 h-52 w-52 rounded-full bg-cyan-300/20 blur-2xl"></div>
                            <span class="relative inline-flex w-fit items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-[0.16em] text-blue-100">
                                <span class="h-1.5 w-1.5 rounded-full bg-cyan-300"></span>
                                <span x-text="lang === 'EN' ? 'Talent journey' : 'Perjalanan talenta'">Perjalanan talenta</span>
                            </span>
                            <div class="relative mt-8 flex items-end justify-between">
                                <div>
                                    <p class="text-5xl font-black tracking-tighter text-white/95">01</p>
                                    <p class="mt-1 text-[10px] font-bold uppercase tracking-[0.18em] text-blue-100/80" x-text="lang === 'EN' ? 'Your next chapter' : 'Langkah berikutnya'">Langkah berikutnya</p>
                                </div>
                                <span class="flex h-16 w-16 items-center justify-center rounded-2xl border border-white/20 bg-white/10 text-cyan-200 shadow-lg backdrop-blur">
                                    <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                        <rect x="3" y="7" width="18" height="13" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18m-11 0v2h4v-2"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="flex flex-col justify-center p-6 sm:p-9 md:col-span-3">
                            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-amber-50 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-amber-800">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                <span x-text="lang === 'EN' ? 'No current openings' : 'Belum ada posisi aktif'">Belum ada posisi aktif</span>
                            </span>
                            <h3 x-text="lang === 'EN' ? 'No open positions at this time' : 'Belum ada lowongan yang dibuka'" class="mt-4 text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">Belum ada lowongan yang dibuka</h3>
                            <p x-text="lang === 'EN' ? 'Open positions will appear here when published.' : 'Lowongan akan ditampilkan di sini setelah diterbitkan oleh admin.'" class="mt-2 max-w-xl text-sm leading-relaxed text-slate-600">
                                Lowongan akan ditampilkan di sini setelah diterbitkan oleh admin.
                            </p>
                            <p x-text="lang === 'EN' ? 'In the meantime, reach out to our team to ask about future opportunities.' : 'Sambil menunggu, hubungi tim kami untuk bertanya tentang peluang karier mendatang.'" class="mt-2 max-w-xl text-xs leading-relaxed text-slate-500">
                                Sambil menunggu, hubungi tim kami untuk bertanya tentang peluang karier mendatang.
                            </p>
                            <a href="#kontak" class="mt-5 inline-flex min-h-11 w-fit items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-200">
                                <span x-text="lang === 'EN' ? 'Talk with our team' : 'Hubungi tim Natusi'">Hubungi tim Natusi</span>
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Modal Formulir Lamaran Kerja --}}
    <div x-show="applicationModal" x-cloak x-transition
         class="site-modal-overlay"
         role="dialog" aria-modal="true" aria-labelledby="application-modal-title"
         @keydown.escape.window="applicationModal = false"
         @click.self="applicationModal = false">
        <div class="site-modal-panel">
            <div class="site-modal-header">
                <div class="relative z-10 flex items-start justify-between gap-4">
                    <div class="flex min-w-0 items-start gap-3">
                        <span class="mt-1 flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-white/20 bg-white/10 text-cyan-100">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m-13 4h18l-1.2 9H4.2L3 11Zm5 0v2m8-2v2M3.5 7h17"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p x-text="lang === 'EN' ? 'YOUR NEXT CHAPTER' : 'LANGKAH BERIKUTNYA'" class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-cyan-100">LANGKAH BERIKUTNYA</p>
                            <h3 id="application-modal-title" class="mt-1 text-lg font-extrabold leading-snug text-white sm:text-xl" x-text="applicationJobTitle || (lang === 'EN' ? 'Submit application' : 'Kirim lamaran')">Kirim lamaran</h3>
                            <p x-text="lang === 'EN' ? 'Complete your details and upload your resume to apply.' : 'Lengkapi data dan unggah CV untuk mengirim lamaran.'" class="mt-1 max-w-md text-xs leading-relaxed text-blue-100/85 sm:text-sm">Lengkapi data dan unggah CV untuk mengirim lamaran.</p>
                        </div>
                    </div>
                    <button type="button" @click="applicationModal = false" aria-label="Tutup formulir lamaran"
                            class="shrink-0 rounded-xl border border-white/15 bg-white/10 p-2 text-white/80 transition hover:bg-white/20 hover:text-white focus:outline-none focus-visible:ring-4 focus-visible:ring-white/25">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/>
                        </svg>
                    </button>
                </div>
            </div>

            <form :action="applicationFormAction" method="POST" enctype="multipart/form-data" class="site-modal-form">
                @csrf
                <div class="site-modal-fields">
                    <div>
                        <label for="application-name" x-text="lang === 'EN' ? 'Full name *' : 'Nama lengkap *'" class="site-modal-label">Nama lengkap *</label>
                        <input id="application-name" name="application_name" type="text" required maxlength="120" value="{{ old('application_name') }}"
                               autocomplete="name" class="site-modal-control">
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="application-email" class="site-modal-label">Email *</label>
                            <input id="application-email" name="application_email" type="email" required maxlength="150" value="{{ old('application_email') }}"
                                   autocomplete="email" class="site-modal-control">
                        </div>
                        <div>
                            <label for="application-phone" x-text="lang === 'EN' ? 'Phone number *' : 'Nomor telepon *'" class="site-modal-label">Nomor telepon *</label>
                            <input id="application-phone" name="application_phone" type="tel" required maxlength="40" value="{{ old('application_phone') }}"
                                   autocomplete="tel" class="site-modal-control">
                        </div>
                    </div>
                    <div>
                        <label for="application-resume" x-text="lang === 'EN' ? 'Resume (PDF, DOC, DOCX) *' : 'CV (PDF, DOC, DOCX) *'" class="site-modal-label">CV (PDF, DOC, DOCX) *</label>
                        <input id="application-resume" name="resume" type="file" required accept=".pdf,.doc,.docx" class="site-modal-control">
                        <p x-text="lang === 'EN' ? 'Maximum file size: 10 MB. Resumes are only accessible to administrators.' : 'Ukuran maksimal 10 MB. File CV hanya bisa diunduh oleh admin.'" class="mt-2 text-xs leading-relaxed text-slate-500">Ukuran maksimal 10 MB. File CV hanya bisa diunduh oleh admin.</p>
                    </div>
                    <div>
                        <label for="application-cover-letter" class="site-modal-label">
                            <span x-text="lang === 'EN' ? 'Cover letter' : 'Pesan pengantar'">Pesan pengantar</span>
                            <span class="font-medium text-slate-400" x-text="lang === 'EN' ? '(optional)' : '(opsional)'">(opsional)</span>
                        </label>
                        <textarea id="application-cover-letter" name="cover_letter" rows="3" maxlength="2000" class="site-modal-control">{{ old('cover_letter') }}</textarea>
                    </div>
                </div>
                <div class="site-modal-actions">
                    <button type="button" @click="applicationModal = false" class="site-modal-button site-modal-button-secondary">
                        <span x-text="lang === 'EN' ? 'Cancel' : 'Batal'">Batal</span>
                    </button>
                    <button type="submit" class="site-modal-button site-modal-button-primary">
                        <span x-text="lang === 'EN' ? 'Submit application' : 'Kirim lamaran'">Kirim lamaran</span>
                        <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- 10. HUBUNGI KAMI / CTA DIGITALISASI BISNIS --}}
    <section id="kontak" class="py-20 bg-gradient-to-br from-[#0D2152] via-[#091638] to-[#060E24] text-white overflow-hidden scroll-mt-[72px]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-8 p-4 rounded-xl bg-emerald-500/20 border border-emerald-400/40 text-emerald-200 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                {{-- Kiri: CTA & Form --}}
                <div class="lg:col-span-6">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 text-blue-200 text-[11px] font-bold tracking-wider uppercase">
                    <span x-text="lang === 'EN' ? @js($contactSection['EN']['eyebrow']) : @js($contactSection['ID']['eyebrow'])">{{ $contactSection['ID']['eyebrow'] }}</span>
                    </span>

                    <h2 class="mt-5 text-3xl sm:text-5xl font-extrabold leading-tight"
                    x-text="lang === 'EN' ? @js($contactSection['EN']['title']) : @js($contactSection['ID']['title'])">
                    {{ $contactSection['ID']['title'] }}
                    </h2>
                    <p class="mt-4 text-slate-300 text-sm sm:text-base leading-relaxed"
                   x-text="lang === 'EN' ? @js($contactSection['EN']['description']) : @js($contactSection['ID']['description'])">
                    {{ $contactSection['ID']['description'] }}
                    </p>

                    <div class="mt-7 flex flex-wrap gap-3">
                        <button
                            type="button"
                            @click="selectedContactService = ''; contactModal = true"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white text-natusi-950 hover:bg-blue-50 font-bold text-sm transition shadow-lg"
                        >
                            <span x-text="lang === 'EN' ? @js($contactSection['EN']['primary_button']) : @js($contactSection['ID']['primary_button'])">{{ $contactSection['ID']['primary_button'] }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                        <a
                            href="https://wa.me/{{ $whatsAppNumber }}"
                            target="_blank"
                            rel="noopener"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-full border border-white/25 hover:bg-white/10 text-white font-semibold text-sm transition"
                        >
                            <span x-text="lang === 'EN' ? @js($contactSection['EN']['whatsapp_button']) : @js($contactSection['ID']['whatsapp_button'])">{{ $contactSection['ID']['whatsapp_button'] }}</span>
                        </a>
                    </div>

                    <div class="mt-6 flex flex-wrap items-center gap-4 text-xs text-slate-300">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-4 h-4 rounded-full bg-emerald-500/20 text-emerald-300 flex items-center justify-center">✓</span>
                            <span x-text="lang === 'EN' ? @js($contactSection['EN']['message_notice']) : @js($contactSection['ID']['message_notice'])">{{ $contactSection['ID']['message_notice'] }}</span>
                        </span>
                        <span class="text-slate-500">&bull;</span>
                        <span x-text="lang === 'EN' ? @js($contactSection['EN']['commitment_notice']) : @js($contactSection['ID']['commitment_notice'])">{{ $contactSection['ID']['commitment_notice'] }}</span>
                    </div>
                </div>

                {{-- Kanan: Visual Mockup Dashboard & Mobile --}}
                <div class="lg:col-span-6 relative">
                    <div class="mb-3 flex justify-end">
                        <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-xl bg-white/10 border border-white/15 backdrop-blur-md text-xs">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                            <div>
                                <div class="text-[10px] text-slate-300 uppercase" x-text="lang === 'EN' ? @js($contactSection['EN']['visual_label']) : @js($contactSection['ID']['visual_label'])">{{ $contactSection['ID']['visual_label'] }}</div>
                                <div class="font-bold text-white" x-text="lang === 'EN' ? @js($contactSection['EN']['visual_value']) : @js($contactSection['ID']['visual_value'])">{{ $contactSection['ID']['visual_value'] }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-slate-900/90 border border-white/15 p-5 shadow-2xl">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-[10px] font-semibold" x-text="lang === 'EN' ? @js($contactSection['EN']['visual_status']) : @js($contactSection['ID']['visual_status'])">{{ $contactSection['ID']['visual_status'] }}</span>
                        </div>

                        <div class="grid grid-cols-12 gap-4 items-end">
                            <div class="col-span-5 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-800 p-4 shadow-lg">
                                <div class="text-[10px] text-blue-200" x-text="lang === 'EN' ? @js($contactSection['EN']['visual_product']) : @js($contactSection['ID']['visual_product'])">{{ $contactSection['ID']['visual_product'] }}</div>
                                <div class="mt-2 text-lg font-extrabold text-white" x-text="lang === 'EN' ? @js($contactSection['EN']['visual_value_prop']) : @js($contactSection['ID']['visual_value_prop'])">{{ $contactSection['ID']['visual_value_prop'] }}</div>
                                <div class="mt-4 grid grid-cols-2 gap-2 text-[10px] text-center">
                                    <div class="py-1.5 rounded-lg bg-white/15 font-semibold" x-text="lang === 'EN' ? @js($contactSection['EN']['visual_action_one']) : @js($contactSection['ID']['visual_action_one'])">{{ $contactSection['ID']['visual_action_one'] }}</div>
                                    <div class="py-1.5 rounded-lg bg-white/15 font-semibold" x-text="lang === 'EN' ? @js($contactSection['EN']['visual_action_two']) : @js($contactSection['ID']['visual_action_two'])">{{ $contactSection['ID']['visual_action_two'] }}</div>
                                </div>
                            </div>

                            <div class="col-span-7 rounded-xl bg-natusi-800/70 border border-white/10 p-4">
                                <div class="flex items-center justify-between text-xs mb-3">
                                    <span class="text-slate-300" x-text="lang === 'EN' ? @js($contactSection['EN']['visual_activity']) : @js($contactSection['ID']['visual_activity'])">{{ $contactSection['ID']['visual_activity'] }}</span>
                                    <span class="text-cyan-300 font-bold" x-text="lang === 'EN' ? @js($contactSection['EN']['visual_metric']) : @js($contactSection['ID']['visual_metric'])">{{ $contactSection['ID']['visual_metric'] }}</span>
                                </div>
                                <div class="flex items-end gap-2 h-24">
                                    <div class="w-full bg-blue-500/40 rounded-t h-1/2"></div>
                                    <div class="w-full bg-blue-500/60 rounded-t h-3/4"></div>
                                    <div class="w-full bg-blue-400 rounded-t h-full"></div>
                                    <div class="w-full bg-cyan-400 rounded-t h-5/6"></div>
                                    <div class="w-full bg-emerald-400 rounded-t h-11/12"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Form Hubungi Kami --}}
        <div x-show="contactModal" x-cloak x-transition
             class="site-modal-overlay"
             role="dialog" aria-modal="true" aria-labelledby="contact-modal-title"
             @keydown.escape.window="contactModal = false"
             @click.self="contactModal = false">
            <div class="site-modal-panel">
                <div class="site-modal-header">
                    <div class="relative z-10 flex items-start justify-between gap-4">
                        <div class="flex min-w-0 items-start gap-3">
                            <span class="mt-1 flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-white/20 bg-white/10 text-cyan-100">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m8-2a9 9 0 0 1-9 9 9.5 9.5 0 0 1-4-.9L3 21l.9-4A9 9 0 1 1 21 12Z"/>
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <p x-text="selectedContactService ? (lang === 'EN' ? 'LET’S TALK' : 'MARI DISKUSIKAN') : (lang === 'EN' ? 'A QUICK INTRO' : 'MULAI OBROLAN')" class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-cyan-100">MULAI OBROLAN</p>
                                <h3 id="contact-modal-title" class="mt-1 text-lg font-extrabold leading-snug text-white sm:text-xl"
                                    x-text="selectedContactService.startsWith('Lowongan: ') ? (lang === 'EN' ? 'Ask about this role' : 'Tanya posisi') : (selectedContactService ? (lang === 'EN' ? 'Discuss this service' : 'Konsultasikan layanan') : (lang === 'EN' ? 'Contact the Natusi Team' : 'Hubungi Tim CV Natusi'))">Hubungi Tim CV Natusi</h3>
                                <p class="mt-1 max-w-md text-xs leading-relaxed text-blue-100/85 sm:text-sm"
                                   x-text="selectedContactService.startsWith('Lowongan: ') ? (lang === 'EN' ? 'Ask anything about this opportunity.' : 'Tanyakan apa pun tentang kesempatan ini.') : (selectedContactService ? (lang === 'EN' ? 'Share your needs for this service with our team.' : 'Ceritakan kebutuhan Anda terkait layanan ini.') : (lang === 'EN' ? 'Tell us a little about what you need.' : 'Ceritakan sedikit tentang kebutuhan Anda.'))">Ceritakan sedikit tentang kebutuhan Anda.</p>
                            </div>
                        </div>
                        <button type="button" @click="contactModal = false" aria-label="Tutup formulir hubungi kami"
                                class="shrink-0 rounded-xl border border-white/15 bg-white/10 p-2 text-white/80 transition hover:bg-white/20 hover:text-white focus:outline-none focus-visible:ring-4 focus-visible:ring-white/25">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <form action="{{ route('contact.send') }}" method="POST" class="site-modal-form">
                    @csrf
                    <div class="site-modal-fields">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="contact-name" x-text="lang === 'EN' ? 'Full name *' : 'Nama lengkap *'" class="site-modal-label">Nama Lengkap *</label>
                                <input id="contact-name" type="text" name="name" required maxlength="120" :placeholder="lang === 'EN' ? 'Enter your name' : 'Masukkan nama Anda'" class="site-modal-control">
                            </div>
                            <div>
                                <label for="contact-company" x-text="lang === 'EN' ? 'Company / Organization' : 'Perusahaan / Instansi'" class="site-modal-label">Perusahaan / Instansi</label>
                                <input id="contact-company" type="text" name="company" maxlength="150" :placeholder="lang === 'EN' ? 'Company / Organization' : 'PT / CV / Instansi'" class="site-modal-control">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="contact-email" class="site-modal-label">Email *</label>
                                <input id="contact-email" type="email" name="email" required maxlength="150" autocomplete="email" :placeholder="lang === 'EN' ? 'name@company.com' : 'nama@perusahaan.com'" class="site-modal-control">
                            </div>
                            <div>
                                <label for="contact-phone" x-text="lang === 'EN' ? 'WhatsApp / Phone' : 'No. WhatsApp / HP'" class="site-modal-label">No. WhatsApp / HP</label>
                                <input id="contact-phone" type="tel" name="phone" maxlength="40" autocomplete="tel" :placeholder="lang === 'EN' ? '+62 812-xxxx-xxxx' : '+62 812-xxxx-xxxx'" class="site-modal-control">
                            </div>
                        </div>
                        <div>
                            <label for="contact-service" x-text="lang === 'EN' ? 'What can we help with?' : 'Topik yang ingin dibahas'" class="site-modal-label">Topik yang ingin dibahas</label>
                            <select id="contact-service" name="service" x-model="selectedContactService" class="site-modal-control">
                                <option value="" x-text="lang === 'EN' ? 'Choose a topic' : 'Pilih topik'">Pilih topik</option>
                                <option value="Konsultasi Umum" x-text="lang === 'EN' ? 'General consultation' : 'Konsultasi Umum'">Konsultasi Umum</option>
                                @foreach($services as $svcOpt)
                                    <option value="{{ $svcOpt['title'] }}" x-text="lang === 'EN' ? @js($svcOpt['title_en']) : @js($svcOpt['title'])">{{ $svcOpt['title'] }}</option>
                                @endforeach
                                @if($openJobs->isNotEmpty())
                                    <optgroup :label="lang === 'EN' ? 'Job inquiries' : 'Pertanyaan lowongan'">
                                        @foreach($openJobs as $job)
                                            <option value="{{ 'Lowongan: ' . $job->title }}">{{ $job->title }}</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            </select>
                        </div>
                        <div>
                            <label for="contact-message" x-text="lang === 'EN' ? 'How can we help? *' : 'Ceritakan kebutuhan Anda *'" class="site-modal-label">Ceritakan kebutuhan Anda *</label>
                            <textarea id="contact-message" name="message" rows="4" maxlength="2000" required :placeholder="lang === 'EN' ? 'Tell us about your project or question...' : 'Ceritakan kebutuhan proyek atau pertanyaan Anda...'" class="site-modal-control"></textarea>
                        </div>
                    </div>
                    <div class="site-modal-actions">
                        <button type="button" @click="contactModal = false" class="site-modal-button site-modal-button-secondary" x-text="lang === 'EN' ? 'Cancel' : 'Batal'">Batal</button>
                        <button type="submit" class="site-modal-button site-modal-button-primary">
                            <span x-text="lang === 'EN' ? 'Send message' : 'Kirim Pesan'">Kirim Pesan</span>
                            <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Pendaftaran Edukasi (Masuk langsung ke Admin -> Edukasi) --}}
        <div x-show="eduModal" x-cloak x-transition
             class="site-modal-overlay"
             role="dialog" aria-modal="true" aria-labelledby="education-modal-title"
             @keydown.escape.window="eduModal = false"
             @click.self="eduModal = false">
            <div class="site-modal-panel">
                <div class="site-modal-header">
                    <div class="relative z-10 flex items-start justify-between gap-4">
                        <div class="flex min-w-0 items-start gap-3">
                            <span class="mt-1 flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-white/20 bg-white/10 text-cyan-100">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2ZM8 7h8m-8 4h8"/>
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <p x-text="lang === 'EN' ? 'LEARN SOMETHING NEW' : 'MULAI LANGKAH BARU'" class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-cyan-100">MULAI LANGKAH BARU</p>
                                <h3 id="education-modal-title" class="mt-1 text-lg font-extrabold leading-snug text-white sm:text-xl" x-text="lang === 'EN' ? 'Learning Program Application' : 'Pendaftaran Program Edukasi'">Pendaftaran Program Edukasi</h3>
                                <p class="mt-1 max-w-md text-xs leading-relaxed text-blue-100/85 sm:text-sm" x-text="lang === 'EN' ? 'Choose a program and tell us a little about yourself.' : 'Pilih program dan ceritakan sedikit tentang dirimu.'">Pilih program dan ceritakan sedikit tentang dirimu.</p>
                            </div>
                        </div>
                        <button type="button" @click="eduModal = false" aria-label="Tutup formulir pendaftaran"
                                class="shrink-0 rounded-xl border border-white/15 bg-white/10 p-2 text-white/80 transition hover:bg-white/20 hover:text-white focus:outline-none focus-visible:ring-4 focus-visible:ring-white/25">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <form action="{{ route('education.register') }}" method="POST" class="site-modal-form">
                    @csrf
                    <div class="site-modal-fields">
                        <div>
                            <label for="education-name" x-text="lang === 'EN' ? 'Full name *' : 'Nama lengkap *'" class="site-modal-label">Nama Lengkap *</label>
                            <input id="education-name" type="text" name="name" maxlength="120" value="{{ old('name') }}" required autocomplete="name" :placeholder="lang === 'EN' ? 'Enter your full name' : 'Masukkan nama lengkap Anda'" class="site-modal-control">
                        </div>
                        <div>
                            <label for="education-origin" x-text="lang === 'EN' ? 'School / University / Other *' : 'Asal Sekolah / Kampus / Umum *'" class="site-modal-label">Asal Sekolah / Kampus / Umum *</label>
                            <input id="education-origin" type="text" name="origin" maxlength="150" value="{{ old('origin') }}" required :placeholder="lang === 'EN' ? 'e.g. University or vocational school' : 'Contoh: Universitas Brawijaya / SMK Telkom'" class="site-modal-control">
                        </div>
                        <div>
                            <label for="education-program" x-text="lang === 'EN' ? 'Selected program *' : 'Program yang dipilih *'" class="site-modal-label">Program yang Dipilih *</label>
                            <select id="education-program" name="program" x-model="selectedEduProgram" required class="site-modal-control">
                                <option value="" x-text="lang === 'EN' ? 'Choose a program' : 'Pilih program'">Pilih program</option>
                                @foreach($educationPrograms as $program)
                                    <option value="{{ $program }}" {{ old('program') === $program ? 'selected' : '' }}>{{ $program }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="education-portfolio" x-text="lang === 'EN' ? 'Portfolio / GitHub / LinkedIn link (optional)' : 'Link Portofolio / GitHub / LinkedIn (Opsional)'" class="site-modal-label">Link Portofolio / GitHub / LinkedIn (Opsional)</label>
                            <input id="education-portfolio" type="url" name="portfolio_url" maxlength="255" value="{{ old('portfolio_url') }}" autocomplete="url" :placeholder="lang === 'EN' ? 'https://github.com/username' : 'https://github.com/username'" class="site-modal-control">
                        </div>
                    </div>
                    <div class="site-modal-actions">
                        <button type="button" @click="eduModal = false" class="site-modal-button site-modal-button-secondary" x-text="lang === 'EN' ? 'Cancel' : 'Batal'">Batal</button>
                        <button type="submit" class="site-modal-button site-modal-button-primary">
                            <span x-text="lang === 'EN' ? 'Submit application' : 'Kirim Pendaftaran'">Kirim Pendaftaran</span>
                            <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

@endsection
