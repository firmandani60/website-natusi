@extends('layouts.app')
@section('title', $portfolio->project_title . ' — Portofolio CV Natusi')

@section('content')
@php
    $caseSections = [
        ['title' => 'Tantangan', 'title_en' => 'The challenge', 'content' => $portfolio->challenge],
        ['title' => 'Solusi & proses', 'title_en' => 'Our approach', 'content' => $portfolio->solution],
        ['title' => 'Kompleksitas teknis', 'title_en' => 'Technical details', 'content' => $portfolio->complexity],
        ['title' => 'Hasil proyek', 'title_en' => 'The outcome', 'content' => $portfolio->outcome],
    ];
    $visibleCaseSections = array_values(array_filter($caseSections, fn ($section) => filled($section['content'])));
    $galleryImages = $portfolio->sample_image_urls;
@endphp

<article class="overflow-hidden bg-[#f5f7fc] text-slate-900">
    <section data-case-study-hero class="relative isolate overflow-hidden bg-[#08142b] text-white">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="absolute -left-40 -top-48 h-[34rem] w-[34rem] rounded-full bg-blue-600/20 blur-3xl"></div>
            <div class="absolute -right-36 top-12 h-[30rem] w-[30rem] rounded-full bg-indigo-500/20 blur-3xl"></div>
            <div class="absolute inset-0 opacity-[0.08]" style="background-image: radial-gradient(#bfdbfe 1px, transparent 1px); background-size: 24px 24px;"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-4 pb-20 pt-28 sm:px-6 sm:pb-24 sm:pt-32 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-sm text-blue-100/70">
                <a href="{{ route('home') }}#proyek" class="inline-flex min-h-10 items-center gap-2 rounded-full border border-white/10 bg-white/[0.04] px-4 font-semibold transition hover:border-white/25 hover:bg-white/10 hover:text-white focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-300/30">
                    <svg class="h-4 w-4 rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7"/>
                    </svg>
                    <span x-text="lang === 'EN' ? 'All projects' : 'Semua portofolio'">Semua portofolio</span>
                </a>
                <span aria-hidden="true">/</span>
                <span x-text="lang === 'EN' ? 'Case study' : 'Studi kasus'">Studi kasus</span>
            </nav>

            <div class="mt-8 grid items-center gap-10 lg:mt-12 lg:grid-cols-12 lg:gap-12">
                <div class="order-1 lg:col-span-6">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full border border-blue-200/20 bg-blue-300/10 px-3.5 py-1.5 text-xs font-bold text-blue-100">{{ $portfolio->category }}</span>
                        <span class="rounded-full border border-white/15 bg-white/[0.04] px-3.5 py-1.5 text-xs font-semibold text-slate-200">{{ $portfolio->year }}</span>
                    </div>

                    <p x-text="lang === 'EN' ? 'SELECTED WORK' : 'PROYEK PILIHAN'" class="mt-7 text-[11px] font-extrabold uppercase tracking-[0.22em] text-cyan-200">Proyek pilihan</p>
                    <h1 class="mt-3 max-w-3xl text-4xl font-extrabold leading-[1.04] tracking-tight text-white sm:text-5xl lg:text-[3.6rem] xl:text-6xl">
                        {{ $portfolio->project_title }}
                    </h1>
                    <p class="mt-5 max-w-2xl text-base leading-7 text-blue-100/75 sm:text-lg sm:leading-8">{{ $portfolio->summary }}</p>

                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <a href="{{ count($galleryImages) ? '#project-gallery' : '#project-overview' }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full bg-white px-5 py-3 text-sm font-extrabold text-[#0b1c42] shadow-lg shadow-blue-950/20 transition hover:-translate-y-0.5 hover:bg-blue-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-200">
                            <span x-text="lang === 'EN' ? ({{ count($galleryImages) }} ? 'Explore project visuals' : 'Explore the case study') : ({{ count($galleryImages) }} ? 'Lihat dokumentasi' : 'Baca studi kasus')">Lihat dokumentasi</span>
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7 7 7 7-7"/>
                            </svg>
                        </a>
                        <a href="{{ route('home', ['contact' => '1']) }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full border border-white/20 bg-white/[0.04] px-5 py-3 text-sm font-bold text-white transition hover:border-white/40 hover:bg-white/10 focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-300/30">
                            <span x-text="lang === 'EN' ? 'Discuss a similar project' : 'Diskusikan proyek serupa'">Diskusikan proyek serupa</span>
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M7 7h10v10"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <figure class="group relative order-2 lg:col-span-6">
                    <div class="pointer-events-none absolute -inset-3 rounded-[2rem] bg-gradient-to-br from-blue-400/25 via-indigo-400/10 to-cyan-300/20 blur-xl transition duration-500 group-hover:opacity-80"></div>
                    <div class="relative aspect-[4/3] overflow-hidden rounded-[1.75rem] border border-white/15 bg-gradient-to-br from-blue-700 via-indigo-800 to-slate-950 shadow-2xl shadow-black/30 sm:aspect-[16/10]">
                        @if($coverImageUrl)
                            <img src="{{ $coverImageUrl }}" alt="Sampul proyek {{ $portfolio->project_title }}" fetchpriority="high" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.025]">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-slate-950/5 to-transparent"></div>
                        @else
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div aria-hidden="true" class="absolute h-64 w-64 rounded-full border border-white/15"></div>
                                <div aria-hidden="true" class="absolute h-44 w-44 rounded-full border border-white/20 bg-white/[0.04]"></div>
                                <svg class="relative h-16 w-16 text-white/75" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5Zm3 12 4-4 3 3 2-2 4 4M8.5 8.5h.01"/>
                                </svg>
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/65 via-transparent to-transparent"></div>
                        @endif

                        <div class="absolute left-4 right-4 top-4 flex items-center justify-between gap-3 sm:left-5 sm:right-5 sm:top-5">
                            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-slate-950/35 px-3 py-2 text-[10px] font-extrabold uppercase tracking-[0.12em] text-white backdrop-blur-md">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                                <span x-text="lang === 'EN' ? 'CASE STUDY' : 'STUDI KASUS'">Studi kasus</span>
                            </span>
                            <span class="rounded-full border border-white/15 bg-slate-950/35 px-3 py-2 text-[10px] font-bold text-white/90 backdrop-blur-md">N° {{ str_pad((string) $portfolio->id, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>

                        <figcaption class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-4 p-4 sm:p-5">
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-blue-200" x-text="lang === 'EN' ? 'PROJECT COVER' : 'SAMPUL PROYEK'">Sampul proyek</p>
                                <p class="mt-1 truncate text-sm font-bold text-white sm:text-base">{{ $portfolio->client }}</p>
                            </div>
                            <svg class="mb-1 h-5 w-5 shrink-0 text-white/80" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M7 7h10v10"/>
                            </svg>
                        </figcaption>
                    </div>
                </figure>
            </div>
        </div>
    </section>

    <section aria-label="Ringkasan proyek" class="relative z-10 mx-auto -mt-8 max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-xl shadow-slate-900/[0.06] sm:grid-cols-2 lg:grid-cols-12">
            <div class="border-b border-slate-100 p-5 sm:border-r lg:col-span-4 lg:border-b-0 sm:p-6">
                <p x-text="lang === 'EN' ? 'CLIENT' : 'KLIEN'" class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-slate-400">Klien</p>
                <p class="mt-2 text-base font-extrabold leading-snug text-slate-900 sm:text-lg">{{ $portfolio->client }}</p>
            </div>
            <div class="border-b border-slate-100 p-5 sm:border-r sm:p-6 lg:col-span-2 lg:border-b-0">
                <p x-text="lang === 'EN' ? 'CATEGORY' : 'KATEGORI'" class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-slate-400">Kategori</p>
                <p class="mt-2 text-sm font-bold text-slate-800">{{ $portfolio->category }}</p>
            </div>
            <div class="border-b border-slate-100 p-5 sm:border-r sm:p-6 lg:col-span-2 lg:border-b-0">
                <p x-text="lang === 'EN' ? 'YEAR' : 'TAHUN'" class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-slate-400">Tahun</p>
                <p class="mt-2 text-sm font-bold text-slate-800">{{ $portfolio->year }}</p>
            </div>
            <div class="p-5 sm:col-span-2 sm:p-6 lg:col-span-4">
                <p x-text="lang === 'EN' ? 'TECH STACK' : 'TEKNOLOGI'" class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-slate-400">Teknologi</p>
                @if(count($portfolio->tech_list))
                    <div class="mt-2 flex flex-wrap gap-2">
                        @foreach($portfolio->tech_list as $technology)
                            <span class="rounded-full border border-blue-100 bg-blue-50/80 px-3 py-1.5 text-xs font-bold text-blue-800">{{ $technology }}</span>
                        @endforeach
                    </div>
                @else
                    <p class="mt-2 text-sm font-medium text-slate-600">{{ $portfolio->tech ?: '—' }}</p>
                @endif
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-4 pb-16 pt-16 sm:px-6 sm:pb-20 sm:pt-20 lg:px-8">
        <section id="project-overview" class="grid scroll-mt-28 gap-7 lg:grid-cols-12 lg:gap-12">
            <div class="lg:col-span-3">
                <p x-text="lang === 'EN' ? '01 / THE BRIEF' : '01 / RINGKASAN'" class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-blue-700">01 / Ringkasan</p>
                <h2 x-text="lang === 'EN' ? 'Project overview' : 'Gambaran umum'" class="mt-3 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Gambaran umum</h2>
                <p x-text="lang === 'EN' ? 'A closer look at the idea and context behind this work.' : 'Mengenal ide dan konteks di balik proyek ini.'" class="mt-3 text-sm leading-relaxed text-slate-500">Mengenal ide dan konteks di balik proyek ini.</p>
            </div>
            <div class="lg:col-span-8 lg:col-start-5">
                <div class="relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-9">
                    <div aria-hidden="true" class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-blue-100/70 blur-3xl"></div>
                    <div class="relative">
                        <span class="mb-6 block h-1 w-12 rounded-full bg-gradient-to-r from-blue-600 to-violet-500"></span>
                        <p class="whitespace-pre-line text-base leading-8 text-slate-700 sm:text-lg sm:leading-9">{{ $portfolio->project_details ?: $portfolio->summary }}</p>
                    </div>
                </div>
            </div>
        </section>

        @if(count($galleryImages))
            <section id="project-gallery" x-data="{ activeSample: null }" @keydown.escape.window="activeSample = null" class="mt-16 scroll-mt-28 sm:mt-24">
                <div class="flex flex-col gap-4 border-b border-slate-200 pb-5 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p x-text="lang === 'EN' ? '02 / THE VISUALS' : '02 / DOKUMENTASI'" class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-blue-700">02 / Dokumentasi</p>
                        <h2 x-text="lang === 'EN' ? 'Project gallery' : 'Galeri proyek'" class="mt-3 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Galeri proyek</h2>
                        <p x-text="lang === 'EN' ? 'Explore selected moments and screens from the project.' : 'Lihat beberapa momen dan tampilan dari proyek ini.'" class="mt-2 text-sm leading-relaxed text-slate-500">Lihat beberapa momen dan tampilan dari proyek ini.</p>
                    </div>
                    <span class="inline-flex w-fit items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-600">
                        <svg class="h-4 w-4 text-blue-700" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path stroke-linecap="round" stroke-linejoin="round" d="m21 15-5-5L5 21"/>
                        </svg>
                        {{ count($galleryImages) }} <span x-text="lang === 'EN' ? 'project visuals' : 'visual proyek'">visual proyek</span>
                    </span>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-12 lg:gap-5">
                    @foreach($galleryImages as $index => $imageUrl)
                        <button type="button" @click="activeSample = @js($imageUrl)" aria-label="Lihat sampel {{ $index + 1 }} proyek"
                                class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white text-left shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-200 {{ $loop->first ? 'lg:col-span-7' : ($loop->iteration === 2 ? 'lg:col-span-5' : 'lg:col-span-4') }}">
                            <img src="{{ $imageUrl }}" alt="Sampel {{ $index + 1 }} proyek {{ $portfolio->project_title }}" loading="lazy"
                                 class="w-full object-cover transition duration-500 group-hover:scale-[1.025] {{ $loop->first ? 'aspect-[16/10]' : 'aspect-[4/3]' }}">
                            <span class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent opacity-75 transition group-hover:opacity-100"></span>
                            <span class="absolute left-4 top-4 rounded-full border border-white/20 bg-slate-950/40 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wide text-white backdrop-blur">0{{ $index + 1 }}</span>
                            <span class="absolute inset-x-4 bottom-4 flex items-center justify-between gap-3 text-xs font-bold text-white">
                                <span x-text="lang === 'EN' ? 'Project visual {{ $index + 1 }}' : 'Visual proyek {{ $index + 1 }}'">Visual proyek {{ $index + 1 }}</span>
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-white/25 bg-white/15 backdrop-blur transition group-hover:bg-white group-hover:text-slate-900">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h6v6m-1-5-9 9m7 1v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h5"/>
                                    </svg>
                                </span>
                            </span>
                        </button>
                    @endforeach
                </div>

                <div x-show="activeSample" x-cloak x-transition.opacity role="dialog" aria-modal="true"
                     :aria-label="lang === 'EN' ? 'Project image preview' : 'Pratinjau gambar proyek'"
                     @click.self="activeSample = null"
                     class="fixed inset-0 z-[70] flex items-center justify-center bg-slate-950/90 p-4 backdrop-blur-sm sm:p-8">
                    <button type="button" @click="activeSample = null" :aria-label="lang === 'EN' ? 'Close preview' : 'Tutup pratinjau'"
                            class="absolute right-4 top-4 flex h-11 w-11 items-center justify-center rounded-full border border-white/15 bg-white/10 text-white transition hover:bg-white/20 focus:outline-none focus-visible:ring-4 focus-visible:ring-white/25 sm:right-8 sm:top-8">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/>
                        </svg>
                    </button>
                    <img :src="activeSample" :alt="lang === 'EN' ? 'Project image preview' : 'Pratinjau sampel proyek'" class="max-h-full max-w-full rounded-2xl object-contain shadow-2xl">
                </div>
            </section>
        @endif

        @if($visibleCaseSections)
            <section class="mt-16 border-t border-slate-200 pt-16 sm:mt-24 sm:pt-20">
                <div class="max-w-2xl">
                    <p x-text="lang === 'EN' ? '03 / OUR APPROACH' : '03 / PROSES KAMI'" class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-blue-700">03 / Proses kami</p>
                    <h2 x-text="lang === 'EN' ? 'From the first challenge to the final result' : 'Dari tantangan hingga hasil akhir'" class="mt-3 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Dari tantangan hingga hasil akhir</h2>
                    <p x-text="lang === 'EN' ? 'The thinking, craft, and details that shaped the final solution.' : 'Pertimbangan dan detail yang membentuk solusi akhir.'" class="mt-2 text-sm leading-relaxed text-slate-500">Pertimbangan dan detail yang membentuk solusi akhir.</p>
                </div>

                <ol class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:gap-5">
                    @foreach($visibleCaseSections as $section)
                        <li class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-blue-200 hover:shadow-lg sm:p-7">
                            <div aria-hidden="true" class="absolute -right-10 -top-12 h-32 w-32 rounded-full bg-blue-50 transition group-hover:bg-blue-100/70"></div>
                            <div class="relative">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-blue-700 to-indigo-600 text-xs font-extrabold text-white shadow-md shadow-blue-900/15">
                                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <span class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-300">{{ str_pad(count($visibleCaseSections), 2, '0', STR_PAD_LEFT) }} <span aria-hidden="true">/</span> 04</span>
                                </div>
                                <h3 x-text="lang === 'EN' ? @js($section['title_en']) : @js($section['title'])" class="mt-5 text-lg font-extrabold text-slate-950 sm:text-xl">
                                    {{ $section['title'] }}
                                </h3>
                                <p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-600">{{ $section['content'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </section>
        @endif
    </div>

    @if($relatedPortfolios->isNotEmpty())
        <section class="border-y border-slate-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p x-text="lang === 'EN' ? 'KEEP EXPLORING' : 'LANJUT JELAJAH'" class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-blue-700">Lanjut jelajah</p>
                        <h2 x-text="lang === 'EN' ? 'More projects, more ideas' : 'Ide menarik lainnya'" class="mt-3 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Ide menarik lainnya</h2>
                    </div>
                    <a href="{{ route('home') }}#proyek" class="inline-flex min-h-10 items-center gap-2 text-sm font-bold text-blue-700 transition hover:text-blue-900">
                        <span x-text="lang === 'EN' ? 'Browse all projects' : 'Lihat semua proyek'">Lihat semua proyek</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M7 7h10v10"/>
                        </svg>
                    </a>
                </div>

                <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach($relatedPortfolios as $related)
                        <a href="{{ $related['url'] }}" class="group overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-blue-200 hover:shadow-xl focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-200">
                            <div class="relative aspect-[16/10] overflow-hidden bg-gradient-to-br from-blue-800 to-slate-950">
                                @if($related['cover_url'])
                                    <img src="{{ $related['cover_url'] }}" alt="{{ $related['title'] }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                    <div class="absolute inset-0 bg-slate-950/10 transition group-hover:bg-slate-950/0"></div>
                                @else
                                    <div class="flex h-full items-center justify-center">
                                        <svg class="h-10 w-10 text-white/60" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                                            <circle cx="8.5" cy="8.5" r="1.5"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 15l-5-5L5 21"/>
                                        </svg>
                                    </div>
                                @endif
                                <span class="absolute left-4 top-4 rounded-full border border-white/20 bg-slate-950/40 px-3 py-1.5 text-[10px] font-bold text-white backdrop-blur">{{ $related['category'] }} <span aria-hidden="true">/</span> {{ $related['year'] }}</span>
                            </div>
                            <div class="p-5 sm:p-6">
                                <p class="text-xs font-bold text-blue-700">{{ $related['client'] }}</p>
                                <h3 class="mt-2 text-lg font-extrabold leading-snug text-slate-950 transition group-hover:text-blue-800">{{ $related['title'] }}</h3>
                                <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-slate-600">{{ $related['summary'] }}</p>
                                <span class="mt-5 inline-flex items-center gap-2 text-xs font-extrabold text-slate-500 transition group-hover:text-blue-700">
                                    <span x-text="lang === 'EN' ? 'View case study' : 'Lihat studi kasus'">Lihat studi kasus</span>
                                    <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7"/>
                                    </svg>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8">
        <div class="relative isolate overflow-hidden rounded-[2rem] bg-gradient-to-br from-[#0b1b42] via-[#123a86] to-[#463cc4] px-6 py-8 text-white shadow-xl shadow-blue-950/10 sm:px-10 sm:py-11">
            <div aria-hidden="true" class="pointer-events-none absolute -right-20 -top-28 h-72 w-72 rounded-full border border-white/10 bg-white/[0.04]"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -bottom-36 right-1/4 h-64 w-64 rounded-full bg-cyan-300/10 blur-3xl"></div>
            <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="max-w-2xl">
                    <p x-text="lang === 'EN' ? 'HAVE A PROJECT IN MIND?' : 'PUNYA PROYEK SERUPA?'" class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-cyan-200">Punya proyek serupa?</p>
                    <h2 x-text="lang === 'EN' ? 'Let us build something useful together.' : 'Mari wujudkan solusi yang tepat bersama tim Natusi.'" class="mt-3 text-xl font-extrabold leading-snug sm:text-2xl">Mari wujudkan solusi yang tepat bersama tim Natusi.</h2>
                </div>
                <a href="{{ route('home', ['contact' => '1']) }}" class="inline-flex min-h-12 shrink-0 items-center justify-center gap-2 rounded-full bg-white px-5 py-3 text-sm font-extrabold text-slate-950 transition hover:-translate-y-0.5 hover:bg-blue-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-200">
                    <span x-text="lang === 'EN' ? 'Talk to our team' : 'Hubungi tim kami'">Hubungi tim kami</span>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>
</article>
@endsection
