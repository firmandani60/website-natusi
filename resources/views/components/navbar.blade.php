@php
    $homeLink = request()->routeIs('home') ? '' : route('home');
@endphp
<header
    x-data="{
        open: false,
        langMenu: false,
        activeSection: 'beranda',
        homeLink: @js($homeLink),
        menus: [
            { id: 'beranda', labelId: 'Beranda', labelEn: 'Home' },
            { id: 'tentang', labelId: 'Tentang Kami', labelEn: 'About Us' },
            { id: 'layanan', labelId: 'Layanan', labelEn: 'Services' },
            { id: 'tim', labelId: 'Team', labelEn: 'Team' },
            { id: 'proyek', labelId: 'Portofolio', labelEn: 'Portfolio' },
            { id: 'legalitas', labelId: 'Legalitas', labelEn: 'Legality' },
            { id: 'klien', labelId: 'Klien', labelEn: 'Clients' },
            { id: 'edukasi', labelId: 'Edukasi', labelEn: 'Education' },
            { id: 'karier', labelId: 'Karier', labelEn: 'Careers' },
            { id: 'kontak', labelId: 'Hubungi Kami', labelEn: 'Contact Us' }
        ],
        init() {
            const onScroll = () => {
                const scrollPos = window.scrollY + 140;
                for (let i = this.menus.length - 1; i >= 0; i--) {
                    const el = document.getElementById(this.menus[i].id);
                    if (el && el.offsetTop <= scrollPos) {
                        this.activeSection = this.menus[i].id;
                        break;
                    }
                }
            };
            window.addEventListener('scroll', onScroll, { passive: true });
        }
    }"
    class="fixed top-0 inset-x-0 z-50"
    style="background: linear-gradient(180deg, #2F3C4D 0%, #2A3749 78%, #223146 100%); box-shadow: 0 10px 24px -8px rgba(7, 17, 40, 0.55);"
>
    <div class="max-w-[1380px] mx-auto px-6 sm:px-10 lg:px-14">
        <div class="flex items-center justify-between h-[72px]">
            {{-- Logo Natusi (Gradien Diagonal Merah ke Biru sesuai Desain) --}}
            <a href="{{ $homeLink }}#beranda" @click="activeSection = 'beranda'" class="flex items-center shrink-0 select-none">
                @if(!empty($homeId?->logo_path))
                    <img src="{{ asset('storage/' . $homeId->logo_path) }}" alt="Logo Natusi" class="max-h-10 max-w-40 object-contain">
                @else
                    <span
                        class="font-extrabold text-[30px] leading-none tracking-[-0.03em] lowercase"
                        style="background: linear-gradient(142deg, #D92E3A 0%, #D92E3A 48%, #1686B8 51%, #188CC0 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"
                    >natusi</span>
                @endif
            </a>

            {{-- Navigasi Desktop + Divider + Language Switcher --}}
            <div class="hidden lg:flex items-center">
                <nav class="flex items-center gap-6 xl:gap-7 text-[14px] font-normal tracking-[0.005em]">
                    <template x-for="item in menus" :key="item.id">
                        <a
                            :href="homeLink + '#' + item.id"
                            @click="activeSection = item.id"
                            :class="activeSection === item.id ? 'text-white' : 'text-[#C8D4E4] hover:text-white'"
                            class="py-1 transition-colors duration-150 whitespace-nowrap"
                            x-text="lang === 'ID' ? item.labelId : item.labelEn"
                        ></a>
                    </template>
                </nav>

                {{-- Garis Pembatas Vertikal --}}
                <span class="mx-7 xl:mx-8 h-5 w-px bg-white/20 shrink-0"></span>

                {{-- Pemilih Bahasa (Globe + ID + Chevron) --}}
                <div class="relative shrink-0" @click.away="langMenu = false">
                    <button
                        type="button"
                        @click="langMenu = !langMenu"
                        class="flex items-center gap-2 text-white hover:text-white/90 text-[13px] font-medium py-1.5 transition"
                        :aria-label="lang === 'EN' ? 'Choose language' : 'Pilih bahasa'"
                    >
                        <svg class="w-[20px] h-[20px] text-white" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M3.6 9h16.8M3.6 15h16.8" />
                            <ellipse cx="12" cy="12" rx="4.2" ry="9" />
                        </svg>
                        <span x-text="lang" class="tracking-wide"></span>
                        <svg
                            class="w-3.5 h-3.5 text-white/90 transition-transform duration-150"
                            :class="langMenu ? 'rotate-180' : ''"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2.2"
                            viewBox="0 0 24 24"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    {{-- Dropdown Bahasa --}}
                    <div
                        x-show="langMenu"
                        x-cloak
                        x-transition
                        class="absolute right-0 mt-3 w-40 rounded-xl bg-[#253244] border border-white/15 shadow-2xl py-1.5 text-xs text-slate-200"
                    >
                        <button
                            type="button"
                            @click="setLanguage('ID'); langMenu = false"
                            class="w-full px-3.5 py-2 flex items-center justify-between hover:bg-white/10 transition"
                            :class="lang === 'ID' ? 'text-white font-semibold bg-white/5' : ''"
                        >
                            <span><span class="font-bold mr-2">ID</span> Indonesia</span>
                            <svg x-show="lang === 'ID'" class="w-4 h-4 text-[#188CC0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>
                        <button
                            type="button"
                            @click="setLanguage('EN'); langMenu = false"
                            class="w-full px-3.5 py-2 flex items-center justify-between hover:bg-white/10 transition"
                            :class="lang === 'EN' ? 'text-white font-semibold bg-white/5' : ''"
                        >
                            <span><span class="font-bold mr-2">EN</span> English</span>
                            <svg x-show="lang === 'EN'" class="w-4 h-4 text-[#188CC0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Tombol Menu Mobile --}}
            <button @click="open = !open" type="button" class="lg:hidden text-[#C8D4E4] hover:text-white p-2">
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Drawer Mobile --}}
    <div x-show="open" x-cloak x-transition class="lg:hidden bg-[#263446] border-t border-white/10 px-6 py-4 space-y-1 text-sm text-[#C8D4E4]">
        <template x-for="item in menus" :key="item.id">
            <a
                @click="open = false; activeSection = item.id"
                :href="homeLink + '#' + item.id"
                :class="activeSection === item.id ? 'bg-white/10 text-white font-medium' : 'hover:bg-white/5 hover:text-white'"
                class="block px-3 py-2.5 rounded-lg transition"
                x-text="lang === 'ID' ? item.labelId : item.labelEn"
            ></a>
        </template>

        <div class="pt-3 mt-3 border-t border-white/10 flex items-center gap-2 px-3">
            <button type="button" @click="setLanguage('ID')" :class="lang === 'ID' ? 'bg-[#188CC0] text-white' : 'bg-white/10 text-slate-300'" class="px-3 py-1.5 rounded-lg text-xs font-semibold">ID Indonesia</button>
            <button type="button" @click="setLanguage('EN')" :class="lang === 'EN' ? 'bg-[#188CC0] text-white' : 'bg-white/10 text-slate-300'" class="px-3 py-1.5 rounded-lg text-xs font-semibold">EN English</button>
        </div>
    </div>
</header>
