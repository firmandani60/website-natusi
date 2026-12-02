@extends('layouts.app')

@section('content')

    {{-- 1. BERANDA / HERO SECTION --}}
    <section id="beranda" class="relative min-h-screen flex items-center pt-24 pb-16 bg-natusi-950 overflow-hidden scroll-mt-[72px]">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1800&q=80"
                 alt="Tim Kerja CV Natusi"
                 class="w-full h-full object-cover object-center opacity-45">
            <div class="absolute inset-0 bg-gradient-to-r from-[#0B2358] via-[#0D255C]/85 to-[#071128]/50"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-2xl">
                {{-- Brand Badge Hero --}}
                <div class="inline-flex items-center gap-3 mb-10">
                    <div class="w-10 h-10 rounded-xl bg-white/15 border border-white/25 backdrop-blur-sm flex items-center justify-center text-white font-extrabold text-lg">
                        N
                    </div>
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
                        <p
                            class="text-[11px] sm:text-xs font-bold tracking-[0.18em] text-[#7EA6FF] uppercase"
                            x-text="lang === 'EN' ? 'OUR SPECIALIZATION' : 'SPESIALISASI KAMI'"
                        >
                            SPESIALISASI KAMI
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
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6">
                                @foreach($aboutOfferings as $offer)
                                    <div class="rounded-[22px] bg-[#283976]/90 hover:bg-[#2F4388]/95 border border-white/10 hover:border-white/20 backdrop-blur-sm p-7 sm:p-8 min-h-[260px] sm:min-h-[285px] flex flex-col justify-start transition-colors duration-200 shadow-lg">
                                        {{-- Ikon --}}
                                        <div class="w-12 h-12 rounded-xl bg-white/10 border border-white/10 flex items-center justify-center text-[#7AB4FF] mb-6 shrink-0">
                                            @if($offer['icon'] === 'web')
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                                    <rect x="3" y="4" width="18" height="12" rx="2" />
                                                    <path stroke-linecap="round" d="M2 20h20" />
                                                </svg>
                                            @elseif($offer['icon'] === 'mobile')
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                                    <rect x="7" y="2.5" width="10" height="19" rx="2.2" />
                                                    <path stroke-linecap="round" d="M11 18h2" />
                                                </svg>
                                            @elseif($offer['icon'] === 'optimization')
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                                                </svg>
                                            @else
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                                    <rect x="3" y="4" width="18" height="12" rx="2" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 20h8M12 16v4" />
                                                </svg>
                                            @endif
                                        </div>

                                        {{-- Judul & Deskripsi --}}
                                        <h3 class="text-lg sm:text-[20px] font-bold text-white tracking-tight leading-snug">
                                            {{ $offer['title'] }}
                                        </h3>
                                        <p
                                            class="mt-3 text-sm text-blue-100/80 leading-relaxed"
                                            x-text="lang === 'EN' ? @js($offer['desc_en']) : @js($offer['desc_id'])"
                                        >
                                            {{ $offer['desc_id'] }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. LAYANAN (DRAG & SWIPE HORIZONTAL SESUAI PROTOTYPE VIDEO) --}}
    <section id="layanan" class="py-20 bg-gradient-to-b from-[#0E2457] to-[#081533] text-white scroll-mt-[72px] overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto">
                <span class="inline-block px-4 py-1 rounded-full border border-white/20 bg-white/10 text-blue-200 text-[11px] font-bold tracking-widest uppercase">
                    LAYANAN
                </span>
                <h2 class="mt-4 text-2xl sm:text-4xl font-extrabold leading-tight">
                    Kami Menghadirkan Inovasi untuk Memudahkan Operasional Bisnis Anda
                </h2>
            </div>
        </div>

        {{-- Slider 6 Kartu Layanan: Bisa Digeser dengan Mouse Drag, Trackpad, maupun Sentuhan --}}
        <div
            x-data="{
                isDown: false,
                startX: 0,
                scrollLeft: 0,
                startDrag(e) {
                    this.isDown = true;
                    this.startX = e.pageX - this.$refs.track.offsetLeft;
                    this.scrollLeft = this.$refs.track.scrollLeft;
                },
                onDrag(e) {
                    if (!this.isDown) return;
                    e.preventDefault();
                    const x = e.pageX - this.$refs.track.offsetLeft;
                    const walk = (x - this.startX) * 1.25;
                    this.$refs.track.scrollLeft = this.scrollLeft - walk;
                },
                stopDrag() {
                    this.isDown = false;
                }
            }"
            @mouseup.window="stopDrag()"
            class="mt-12 relative"
        >
            <div
                x-ref="track"
                @mousedown="startDrag($event)"
                @mousemove="onDrag($event)"
                @mouseleave="stopDrag()"
                :class="isDown ? 'cursor-grabbing' : 'cursor-grab'"
                class="flex gap-6 overflow-x-auto no-scrollbar select-none py-3 px-4 sm:px-6 lg:px-[max(2rem,calc((100vw-1280px)/2+2rem))]"
            >
                @foreach($services as $service)
                    <div
                        class="relative w-[82vw] sm:w-[340px] lg:w-[375px] shrink-0 rounded-[24px] p-7 sm:p-8 bg-gradient-to-br {{ $service['gradient'] }} border {{ $service['border'] }} shadow-xl flex flex-col justify-between min-h-[340px] overflow-hidden transition-transform duration-200 hover:-translate-y-1"
                    >
                        {{-- Soft Radial Glow di Sudut Kiri Atas --}}
                        <div class="pointer-events-none absolute -top-16 -left-16 w-48 h-48 rounded-full bg-white/10 blur-2xl"></div>

                        <div class="relative z-10">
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

                                <span class="px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 text-[10px] font-bold tracking-[0.14em] uppercase text-blue-100">
                                    {{ $service['tag'] }}
                                </span>
                            </div>

                            {{-- Judul & Daftar Poin Checklist --}}
                            <h3 class="mt-8 text-xl sm:text-[22px] font-bold text-white leading-snug">
                                {{ $service['title'] }}
                            </h3>
                            <ul class="mt-5 space-y-3 text-sm text-blue-100/90">
                                @foreach($service['items'] as $srvItem)
                                    <li class="flex items-center gap-2.5">
                                        <svg class="w-4 h-4 text-blue-200/80 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span>{{ $srvItem }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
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
                        <h3 class="text-base sm:text-lg font-bold">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed {{ $item['featured'] ? 'text-blue-100' : 'text-slate-600' }}">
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
                <span class="inline-block px-4 py-1 rounded-full border border-white/20 bg-white/10 text-blue-200 text-[11px] font-bold tracking-widest uppercase">
                    TEAM KAMI
                </span>
                <h2 class="mt-4 text-2xl sm:text-4xl font-extrabold leading-tight">
                    Dipercaya oleh bisnis dari berbagai industri di seluruh Indonesia
                </h2>
                <p class="mt-3 text-slate-300 text-sm sm:text-base">
                    Mitra teknologi bagi instansi pemerintah, rumah sakit, institusi pendidikan, dan perusahaan swasta nasional.
                </p>
            </div>

            {{-- Grid Utama: Kiri Kartu Besar Direktur Utama (NR) + Kanan Kotak-Kotak Kecil Scroll Vertikal --}}
            <div class="mt-14 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                {{-- Kartu Utama Direktur Utama (NR) --}}
                <div class="lg:col-span-5">
                    <div class="bg-white rounded-[28px] p-5 sm:p-6 text-slate-900 shadow-2xl flex flex-col justify-between lg:h-[596px]">
                        <div class="rounded-[20px] bg-[#EEF3FA] h-[340px] sm:h-[410px] lg:flex-1 flex items-center justify-center">
                            <span class="text-7xl sm:text-[88px] font-extrabold text-[#122658] tracking-tight leading-none select-none">
                                {{ $director['initials'] }}
                            </span>
                        </div>
                        <div class="pt-5 px-1 pb-1 shrink-0">
                            <span class="inline-block px-3 py-1 rounded-full bg-[#EDF3FC] text-[#2563EB] text-xs font-semibold">
                                {{ $director['role'] }}
                            </span>
                            <h3 class="mt-2.5 text-xl sm:text-[22px] font-extrabold text-[#0F1E42] leading-snug">
                                {{ $director['name'] }}
                            </h3>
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
                                    <div class="rounded-[16px] bg-[#EEF3FA] h-[160px] sm:h-[180px] flex items-center justify-center">
                                        <span class="text-3xl sm:text-[34px] font-extrabold text-[#122658] tracking-tight leading-none">
                                            {{ $member['initials'] }}
                                        </span>
                                    </div>
                                    <div class="pt-4 px-0.5 pb-1">
                                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#EDF3FC] text-[#2563EB] text-[11px] font-semibold">
                                            {{ $member['role'] }}
                                        </span>
                                        <h4 class="mt-2 text-sm font-bold text-[#0F1E42] truncate">
                                            {{ $member['name'] }}
                                        </h4>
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
                <span class="inline-block px-4 py-1 rounded-full border border-slate-200 bg-slate-50 text-blue-700 text-[11px] font-bold tracking-widest uppercase">
                    PORTOFOLIO
                </span>
                <h2 class="mt-4 text-2xl sm:text-4xl font-extrabold text-slate-900">
                    Proyek yang Telah Kami Selesaikan
                </h2>
                <p class="mt-3 text-slate-600 text-sm sm:text-base">
                    Beragam solusi teknologi yang sudah kami hadirkan untuk instansi pemerintah, BUMN, rumah sakit, dan perusahaan swasta.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($projects as $project)
                    <article class="rounded-2xl border border-slate-200 overflow-hidden bg-white hover:shadow-xl transition flex flex-col">
                        <div class="h-48 bg-gradient-to-br {{ $project['banner'] }} p-5 flex flex-col justify-between text-white">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-1 rounded-full bg-white text-slate-800 text-[11px] font-bold">
                                    {{ $project['category'] }}
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-950/35 backdrop-blur-sm text-white text-[11px] font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                    {{ $project['status'] }}
                                </span>
                            </div>

                            <div class="flex-1 flex items-center justify-center">
                                <svg class="w-12 h-12 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </div>

                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">{{ $project['title'] }}</h3>
                                <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $project['desc'] }}</p>
                            </div>
                            <a href="#kontak" class="mt-4 inline-flex items-center gap-1 text-xs font-bold text-blue-600 hover:text-blue-800">
                                Pelajari Studi Kasus
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. LEGALITAS --}}
    <section id="legalitas" x-data="{ activeDoc: null }" class="py-20 bg-natusi-light scroll-mt-[72px]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto">
                <p class="text-[11px] font-bold tracking-[0.2em] text-blue-600 uppercase">ARSIP TERVERIFIKASI</p>
                <h2 class="mt-2 text-2xl sm:text-4xl font-extrabold text-slate-900">Dokumen Legalitas Kami</h2>
                <p class="mt-3 text-slate-600 text-sm sm:text-base">
                    Seluruh dokumen berikut dapat diverifikasi untuk keperluan kerja sama dan tender pengadaan sistem teknologi informasi.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($legalities as $doc)
                    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <div class="relative h-36 rounded-xl bg-slate-50 border border-slate-200 flex flex-col items-center justify-center mb-4 p-4">
                                <span class="absolute top-3 right-3 px-2.5 py-0.5 rounded-full bg-white border border-slate-200 text-slate-700 text-[10px] font-bold shadow-sm">
                                    {{ $doc['badge'] }}
                                </span>
                                <svg class="w-10 h-10 text-blue-600/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <span class="mt-2 px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                                    {{ $doc['status'] }}
                                </span>
                            </div>
                            <h3 class="text-base font-bold text-slate-900">{{ $doc['title'] }}</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $doc['number'] }}</p>
                        </div>

                        <button type="button"
                                @click="activeDoc = @js($doc)"
                                class="mt-4 w-full py-2 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold transition">
                            Lihat Detail Legalitas
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Modal Preview Legalitas --}}
        <div x-show="activeDoc" x-cloak x-transition
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4"
             @click.self="activeDoc = null">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
                <div class="flex items-center justify-between border-b pb-3">
                    <h3 class="font-bold text-slate-900" x-text="activeDoc?.title"></h3>
                    <button @click="activeDoc = null" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
                </div>
                <div class="py-5 text-sm text-slate-600 space-y-2">
                    <p><span class="font-semibold text-slate-800">Instansi / Penerbit:</span> <span x-text="activeDoc?.badge"></span></p>
                    <p><span class="font-semibold text-slate-800">Nomor / Keterangan:</span> <span x-text="activeDoc?.number"></span></p>
                    <p><span class="font-semibold text-slate-800">Status:</span> <span class="text-emerald-600 font-semibold" x-text="activeDoc?.status"></span></p>
                    <p class="text-xs text-slate-500 pt-2">Salinan dokumen resmi lengkap tersedia atas permintaan untuk keperluan pengadaan atau kerja sama B2B/B2G.</p>
                </div>
                <div class="text-right">
                    <button @click="activeDoc = null" class="px-4 py-2 rounded-lg bg-natusi-900 text-white text-xs font-semibold">Tutup</button>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. PARTNER & KLIEN KAMI (KOTAK PERSEGI 188x188 FULL-WIDTH + DUKUNGAN LOGO GAMBAR OTOMATIS) --}}
    <section id="klien" class="min-h-[calc(100vh-72px)] flex flex-col justify-center py-20 lg:py-24 bg-gradient-to-b from-[#112A68] via-[#13327A] to-[#0B1E4E] text-white scroll-mt-[72px] overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="text-center max-w-2xl mx-auto">
                <span class="inline-block px-4 py-1 rounded-full border border-white/20 bg-white/10 text-blue-200 text-[11px] font-bold tracking-widest uppercase">
                    PARTNER
                </span>
                <h2 class="mt-4 text-3xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight">
                    Partner &amp; Klien Kami
                </h2>
                <p class="mt-3 text-blue-200/90 text-sm sm:text-base leading-relaxed">
                    Mitra teknologi terpercaya bagi BUMN, instansi kementerian daerah, rumah sakit, dan swasta nasional.
                </p>
            </div>
        </div>

        {{-- Marquee Klien Full-Width Edge-to-Edge: Kotak Persegi 1:1 (188px x 188px, Jarak 30px) --}}
        <div class="mt-14 w-full relative overflow-hidden">
            <div class="animate-marquee-right py-3">
                @for ($group = 0; $group < 2; $group++)
                    <div class="flex shrink-0 items-center gap-6 lg:gap-[30px] pr-6 lg:pr-[30px]" @if($group === 1) aria-hidden="true" @endif>
                        @foreach($clients as $client)
                            <div class="w-[156px] h-[156px] sm:w-[174px] sm:h-[174px] lg:w-[188px] lg:h-[188px] shrink-0 bg-white rounded-[20px] p-5 sm:p-6 flex items-center justify-center shadow-xl hover:-translate-y-1.5 transition-transform duration-200">
                                @if(!empty($client['logo']))
                                    <img
                                        src="{{ asset($client['logo']) }}"
                                        alt="{{ $client['name'] }}"
                                        title="{{ $client['name'] }}"
                                        class="w-full h-full object-contain"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="w-full h-full rounded-[14px] bg-[#EEF3FC] flex flex-col items-center justify-center text-center p-3">
                                        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-white text-natusi-800 font-extrabold text-sm flex items-center justify-center shadow-sm mb-2.5">
                                            {{ $client['short'] }}
                                        </div>
                                        <span class="text-xs font-bold text-natusi-900 leading-snug line-clamp-2">
                                            {{ $client['name'] }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </section>

    {{-- 8. EDUKASI DIJAMIN KERJA (4 TAB INTERAKTIF SESUAI FIGMA) --}}
    <section id="edukasi" x-data="{ activeEdu: '{{ $educations[0]['id'] ?? '' }}' }" class="py-20 bg-natusi-light scroll-mt-[72px]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto">
                <p class="text-[11px] font-bold tracking-[0.2em] text-blue-600 uppercase">EDUKASI</p>
                <h2 class="mt-2 text-2xl sm:text-4xl font-extrabold text-slate-900">Edukasi Dijamin Kerja</h2>
                <p class="mt-3 text-slate-600 text-sm sm:text-base leading-relaxed">
                    Natusi memberikan edukasi bagi peserta magang dan peserta BootCamp. Dengan mengikuti BootCamp Natusi, Anda mendapat jaminan siap untuk langsung bekerja.
                </p>
            </div>

            {{-- 4 Tab Program --}}
            <div class="mt-10 grid grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach($educations as $edu)
                    <button
                        type="button"
                        @click="activeEdu = '{{ $edu['id'] }}'"
                        :class="activeEdu === '{{ $edu['id'] }}'
                            ? 'bg-natusi-900 text-white shadow-lg border-natusi-900'
                            : 'bg-white text-slate-700 hover:bg-slate-50 border-slate-200'"
                        class="rounded-2xl p-4 text-left border transition"
                    >
                        <div class="text-[11px] font-bold" :class="activeEdu === '{{ $edu['id'] }}' ? 'text-blue-300' : 'text-slate-400'">
                            {{ $edu['number'] }}
                        </div>
                        <div class="mt-1 text-sm font-bold">{{ $edu['tab_title'] }}</div>
                    </button>
                @endforeach
            </div>

            {{-- Konten Tab Edukasi --}}
            <div class="mt-6">
                @foreach($educations as $edu)
                    <div
                        x-show="activeEdu === '{{ $edu['id'] }}'"
                        x-cloak
                        x-transition
                        class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12"
                    >
                        {{-- Kiri: Detail Program --}}
                        <div class="lg:col-span-7 p-8 lg:p-10 flex flex-col justify-between">
                            <div>
                                <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $edu['title'] }}</h3>
                                <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed">{{ $edu['desc'] }}</p>

                                <ul class="mt-6 space-y-3 text-sm text-slate-700">
                                    @foreach($edu['points'] as $point)
                                        <li class="flex items-start gap-2.5">
                                            <span class="w-5 h-5 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 mt-0.5">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            </span>
                                            <span>{{ $point }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="mt-8">
                                <button type="button"
                                        @click="selectedEduProgram = @js($edu['title']); eduModal = true"
                                        class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold transition shadow-md shadow-blue-600/20">
                                    <span>{{ $edu['cta'] }}</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- Kanan: Banner Biru Program --}}
                        <div class="lg:col-span-5 bg-gradient-to-br from-[#16429B] via-[#0E2866] to-[#081538] p-8 lg:p-10 flex flex-col justify-between text-white min-h-[280px]">
                            <div>
                                <span class="text-xs uppercase tracking-[0.2em] text-blue-300 font-bold">{{ $edu['program_label'] }}</span>
                                <div class="mt-2 text-4xl sm:text-5xl font-extrabold tracking-tight">{{ $edu['banner_title'] }}</div>
                                <p class="mt-2 text-sm text-blue-200">{{ $edu['banner_subtitle'] }}</p>
                            </div>

                            <div class="pt-8">
                                <div class="w-full h-1.5 rounded-full bg-white/15 overflow-hidden">
                                    <div class="h-full bg-cyan-400 rounded-full" style="width: {{ ($edu['step'] / 4) * 100 }}%"></div>
                                </div>
                                <div class="mt-2 text-xs text-blue-200">
                                    Tingkat program {{ $edu['step'] }} dari 4
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 9. HUBUNGI KAMI / CTA DIGITALISASI BISNIS --}}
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
                        KONSULTASI STRATEGIS &amp; SOLUSI DIGITAL
                    </span>

                    <h2 class="mt-5 text-3xl sm:text-5xl font-extrabold leading-tight"
                        x-text="lang === 'EN' ? @js($homeEn->cta_banner_title ?? 'Ready to Digitize Your Business?') : @js($homeId->cta_banner_title ?? 'Siap Digitalkan Bisnis Anda?')">
                        {{ $homeId->cta_banner_title ?? 'Siap Digitalkan Bisnis Anda?' }}
                    </h2>
                    <p class="mt-4 text-slate-300 text-sm sm:text-base leading-relaxed"
                       x-text="lang === 'EN' ? @js($homeEn->cta_banner_subtitle ?? '') : @js($homeId->cta_banner_subtitle ?? '')">
                        {{ $homeId->cta_banner_subtitle ?? 'Diskusikan kebutuhan IT Anda bersama Tim Natusi. Konsultasi pertama gratis.' }}
                    </p>

                    <div class="mt-7 flex flex-wrap gap-3">
                        <button
                            type="button"
                            @click="contactModal = true"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white text-natusi-950 hover:bg-blue-50 font-bold text-sm transition shadow-lg"
                        >
                            <span>Hubungi Kami</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                        <a
                            href="https://wa.me/{{ preg_replace('/\D+/', '', $siteSettings['whatsapp'] ?? '6281256601234') }}"
                            target="_blank"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-full border border-white/25 hover:bg-white/10 text-white font-semibold text-sm transition"
                        >
                            Chat WhatsApp
                        </a>
                    </div>

                    <div class="mt-6 flex flex-wrap items-center gap-4 text-xs text-slate-300">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-4 h-4 rounded-full bg-emerald-500/20 text-emerald-300 flex items-center justify-center">✓</span>
                            Respon cepat dalam 15 menit
                        </span>
                        <span class="text-slate-500">&bull;</span>
                        <span>Tanpa komitmen awal</span>
                    </div>
                </div>

                {{-- Kanan: Visual Mockup Dashboard & Mobile --}}
                <div class="lg:col-span-6 relative">
                    <div class="mb-3 flex justify-end">
                        <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-xl bg-white/10 border border-white/15 backdrop-blur-md text-xs">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                            <div>
                                <div class="text-[10px] text-slate-300 uppercase">RELIABILITY</div>
                                <div class="font-bold text-white">99.98% Uptime SLA</div>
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
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-[10px] font-semibold">Cloud Active</span>
                        </div>

                        <div class="grid grid-cols-12 gap-4 items-end">
                            <div class="col-span-5 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-800 p-4 shadow-lg">
                                <div class="text-[10px] text-blue-200">NatusiPay Pro</div>
                                <div class="mt-2 text-lg font-extrabold text-white">Rp 880.400.000</div>
                                <div class="mt-4 grid grid-cols-2 gap-2 text-[10px] text-center">
                                    <div class="py-1.5 rounded-lg bg-white/15 font-semibold">Transfer</div>
                                    <div class="py-1.5 rounded-lg bg-white/15 font-semibold">Reports</div>
                                </div>
                            </div>

                            <div class="col-span-7 rounded-xl bg-natusi-800/70 border border-white/10 p-4">
                                <div class="flex items-center justify-between text-xs mb-3">
                                    <span class="text-slate-300">Active Cloud Sync</span>
                                    <span class="text-cyan-300 font-bold">48/48</span>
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
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4"
             @click.self="contactModal = false">
            <div class="bg-natusi-900 border border-white/15 rounded-2xl max-w-lg w-full p-6 shadow-2xl text-white">
                <div class="flex items-center justify-between border-b border-white/10 pb-3">
                    <h3 class="font-bold text-lg">Hubungi Tim CV Natusi</h3>
                    <button type="button" @click="contactModal = false" class="text-slate-400 hover:text-white text-2xl leading-none">&times;</button>
                </div>

                <form action="{{ route('contact.send') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs text-slate-300 mb-1">Nama Lengkap *</label>
                            <input type="text" name="name" required placeholder="Masukkan nama Anda"
                                   class="w-full px-4 py-2.5 rounded-xl bg-white/10 border border-white/15 text-white placeholder-slate-400 text-sm focus:outline-none focus:border-blue-400">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-300 mb-1">Perusahaan / Instansi</label>
                            <input type="text" name="company" placeholder="PT / CV / Instansi"
                                   class="w-full px-4 py-2.5 rounded-xl bg-white/10 border border-white/15 text-white placeholder-slate-400 text-sm focus:outline-none focus:border-blue-400">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs text-slate-300 mb-1">Email *</label>
                            <input type="email" name="email" required placeholder="nama@perusahaan.com"
                                   class="w-full px-4 py-2.5 rounded-xl bg-white/10 border border-white/15 text-white placeholder-slate-400 text-sm focus:outline-none focus:border-blue-400">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-300 mb-1">No. WhatsApp / HP</label>
                            <input type="text" name="phone" placeholder="+62 812-xxxx-xxxx"
                                   class="w-full px-4 py-2.5 rounded-xl bg-white/10 border border-white/15 text-white placeholder-slate-400 text-sm focus:outline-none focus:border-blue-400">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-300 mb-1">Layanan yang Dibutuhkan</label>
                        <select name="service" class="w-full px-4 py-2.5 rounded-xl bg-[#0D1E45] border border-white/15 text-white text-sm focus:outline-none focus:border-blue-400">
                            <option value="Konsultasi Umum">Konsultasi Umum</option>
                            @foreach($services as $svcOpt)
                                <option value="{{ $svcOpt['title'] }}">{{ $svcOpt['title'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-300 mb-1">Pesan / Kebutuhan Proyek *</label>
                        <textarea name="message" rows="3" required placeholder="Ceritakan kebutuhan software, infrastruktur, atau edukasi..."
                                  class="w-full px-4 py-2.5 rounded-xl bg-white/10 border border-white/15 text-white placeholder-slate-400 text-sm focus:outline-none focus:border-blue-400"></textarea>
                    </div>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="contactModal = false" class="px-4 py-2 rounded-lg border border-white/20 text-xs font-semibold hover:bg-white/10">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold">Kirim Pesan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Pendaftaran Edukasi (Masuk langsung ke Admin -> Edukasi) --}}
        <div x-show="eduModal" x-cloak x-transition
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4"
             @click.self="eduModal = false">
            <div class="bg-natusi-900 border border-white/15 rounded-2xl max-w-lg w-full p-6 shadow-2xl text-white">
                <div class="flex items-center justify-between border-b border-white/10 pb-3">
                    <h3 class="font-bold text-lg">Daftar Program Edukasi Natusi</h3>
                    <button type="button" @click="eduModal = false" class="text-slate-400 hover:text-white text-2xl leading-none">&times;</button>
                </div>

                <form action="{{ route('education.register') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs text-slate-300 mb-1">Nama Lengkap *</label>
                        <input type="text" name="name" required placeholder="Masukkan nama lengkap Anda"
                               class="w-full px-4 py-2.5 rounded-xl bg-white/10 border border-white/15 text-white placeholder-slate-400 text-sm focus:outline-none focus:border-blue-400">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-300 mb-1">Asal Sekolah / Kampus / Umum *</label>
                        <input type="text" name="origin" required placeholder="Contoh: Universitas Brawijaya / SMK Telkom"
                               class="w-full px-4 py-2.5 rounded-xl bg-white/10 border border-white/15 text-white placeholder-slate-400 text-sm focus:outline-none focus:border-blue-400">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-300 mb-1">Program yang Dipilih *</label>
                        <input type="text" name="program" x-model="selectedEduProgram" required placeholder="Magang / BootCamp Fullstack"
                               class="w-full px-4 py-2.5 rounded-xl bg-white/10 border border-white/15 text-white placeholder-slate-400 text-sm focus:outline-none focus:border-blue-400">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-300 mb-1">Link Portofolio / GitHub / LinkedIn (Opsional)</label>
                        <input type="text" name="portfolio_url" placeholder="github.com/username"
                               class="w-full px-4 py-2.5 rounded-xl bg-white/10 border border-white/15 text-white placeholder-slate-400 text-sm focus:outline-none focus:border-blue-400">
                    </div>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="eduModal = false" class="px-4 py-2 rounded-lg border border-white/20 text-xs font-semibold hover:bg-white/10">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold">Kirim Pendaftaran</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

@endsection
