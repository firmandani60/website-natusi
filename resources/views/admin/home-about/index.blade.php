@extends('admin.layouts.app')
@section('title', 'Beranda & Tentang Kami')

@section('content')
<form action="{{ route('admin.home-about.update', $lang) }}" method="POST" enctype="multipart/form-data" class="space-y-6 animate-fade-in">
  @csrf
  @method('PUT')
  <input type="hidden" name="offerings_submitted" value="1">

  <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
    <div>
      <p class="text-xs font-bold uppercase tracking-wider text-natusi-royal">Pengelola Konten</p>
      <h1 class="text-2xl font-extrabold text-natusi-navy mt-1">Beranda & Tentang Kami</h1>
      <p class="text-sm text-slate-500 mt-1">Kelola hero, identitas, dan kartu spesialisasi yang tampil di landing page.</p>
    </div>
    <div class="flex flex-wrap items-center gap-3">
      <div class="inline-flex p-1 rounded-xl bg-white border border-slate-200 shadow-xs">
        <a href="{{ route('admin.home-about.index', ['lang' => 'ID']) }}"
           class="px-3.5 py-2 rounded-lg text-xs font-bold transition-all {{ $lang === 'ID' ? 'bg-natusi-royal text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50' }}">Indonesia</a>
        <a href="{{ route('admin.home-about.index', ['lang' => 'EN']) }}"
           class="px-3.5 py-2 rounded-lg text-xs font-bold transition-all {{ $lang === 'EN' ? 'bg-natusi-royal text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50' }}">English</a>
      </div>
      <a href="{{ route('home') }}" target="_blank" rel="noopener"
         class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-natusi-navy text-xs font-bold inline-flex items-center gap-2 hover:border-natusi-royal">
        <i data-lucide="external-link" class="w-4 h-4"></i> Lihat landing page
      </a>
      <button type="submit" class="px-4 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold inline-flex items-center gap-2 shadow-glow">
        <i data-lucide="save" class="w-4 h-4"></i> Simpan perubahan
      </button>
    </div>
  </div>

  @if($errors->any())
    <div class="p-4 rounded-xl border border-rose-200 bg-rose-50 text-rose-800 text-sm">
      <p class="font-bold mb-1">Periksa kembali isian berikut:</p>
      <ul class="list-disc pl-5 space-y-0.5">
        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
      </ul>
    </div>
  @endif

  <div class="grid grid-cols-1 2xl:grid-cols-12 gap-6 items-start">
    <div class="2xl:col-span-7 space-y-5">
      <section class="bg-white rounded-2xl border border-natusi-cardBorder shadow-card overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-start gap-3">
          <span class="w-9 h-9 rounded-xl bg-blue-50 text-natusi-royal flex items-center justify-center shrink-0"><i data-lucide="image" class="w-4 h-4"></i></span>
          <div>
            <h2 class="text-sm font-extrabold text-natusi-navy">Logo & gambar latar hero</h2>
            <p class="text-xs text-slate-500 mt-1">Gambar ini berlaku untuk semua bahasa. Kelola melalui tab Indonesia.</p>
          </div>
        </div>
        <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5">
          <div>
            <label for="logo-input" class="block text-xs font-bold text-slate-700 mb-2">Logo Natusi</label>
            <div class="flex items-center gap-3 mb-3">
              <div class="w-16 h-16 rounded-xl border border-slate-200 bg-slate-50 flex items-center justify-center overflow-hidden">
                <img id="logo-preview" src="{{ $imageContent->logo_path ? asset('storage/'.$imageContent->logo_path) : '' }}"
                     alt="Pratinjau logo" class="{{ $imageContent->logo_path ? '' : 'hidden' }} max-w-full max-h-full object-contain">
                <span id="logo-placeholder" class="{{ $imageContent->logo_path ? 'hidden' : '' }} text-2xl font-black text-natusi-royal">N</span>
              </div>
              <div class="min-w-0">
                <p class="text-xs font-semibold text-slate-700">PNG, JPG atau WEBP</p>
                <p class="text-[11px] text-slate-400 mt-1">Maksimal 3 MB</p>
              </div>
            </div>
            @if($lang === 'ID')
              <input id="logo-input" type="file" name="logo" accept="image/png,image/jpeg,image/webp"
                     class="block w-full text-xs text-slate-600 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-blue-50 file:text-natusi-royal file:font-bold">
              @if($imageContent->logo_path)
                <label class="inline-flex items-center gap-2 mt-3 text-xs text-rose-700"><input type="checkbox" name="remove_logo" value="1" class="rounded border-slate-300"> Hapus logo saat disimpan</label>
              @endif
            @else
              <p class="text-[11px] text-slate-400">Untuk mengubah logo, pilih tab Indonesia.</p>
            @endif
          </div>
          <div>
            <label for="hero-background-input" class="block text-xs font-bold text-slate-700 mb-2">Gambar background hero</label>
            <div class="relative h-16 rounded-xl overflow-hidden border border-slate-200 bg-gradient-to-r from-[#091843] to-blue-700 mb-3">
              <img id="hero-background-preview" src="{{ $imageContent->hero_background_path ? asset('storage/'.$imageContent->hero_background_path) : '' }}"
                   alt="Pratinjau background hero" class="{{ $imageContent->hero_background_path ? '' : 'hidden' }} absolute inset-0 w-full h-full object-cover">
              <div class="absolute inset-0 bg-natusi-navy/40"></div>
              <span class="relative z-10 h-full flex items-center px-4 text-white text-xs font-bold">Preview background</span>
            </div>
            @if($lang === 'ID')
              <input id="hero-background-input" type="file" name="hero_background" accept="image/png,image/jpeg,image/webp"
                     class="block w-full text-xs text-slate-600 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-blue-50 file:text-natusi-royal file:font-bold">
              <p class="text-[11px] text-slate-400 mt-2">Format PNG, JPG atau WEBP. Maksimal 5 MB.</p>
              @if($imageContent->hero_background_path)
                <label class="inline-flex items-center gap-2 mt-2 text-xs text-rose-700"><input type="checkbox" name="remove_hero_background" value="1" class="rounded border-slate-300"> Hapus gambar saat disimpan</label>
              @endif
            @else
              <p class="text-[11px] text-slate-400 mt-2">Untuk mengganti background, pilih tab Indonesia.</p>
            @endif
          </div>
        </div>
      </section>

      <section class="bg-white rounded-2xl border border-natusi-cardBorder shadow-card overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-start gap-3">
          <span class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0"><i data-lucide="panel-top" class="w-4 h-4"></i></span>
          <div>
            <h2 class="text-sm font-extrabold text-natusi-navy">Konten hero · {{ $lang }}</h2>
            <p class="text-xs text-slate-500 mt-1">Teks dan tombol di area pembuka landing page.</p>
          </div>
        </div>
        <div class="p-5 space-y-4">
          <div>
            <label for="hero-eyebrow" class="block text-xs font-bold text-slate-700 mb-1.5">Label sub-brand</label>
            <input id="hero-eyebrow" name="hero_eyebrow" value="{{ old('hero_eyebrow', $content->hero_eyebrow) }}" data-preview="eyebrow"
                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none">
          </div>
          <div>
            <label for="hero-title" class="block text-xs font-bold text-slate-700 mb-1.5">Judul utama</label>
            <input id="hero-title" name="hero_title" value="{{ old('hero_title', $content->hero_title) }}" data-preview="hero-title"
                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-bold focus:bg-white focus:border-natusi-royal outline-none">
          </div>
          <div>
            <label for="hero-subtitle" class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi</label>
            <textarea id="hero-subtitle" name="hero_subtitle" rows="3" data-preview="hero-subtitle"
                      class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none">{{ old('hero_subtitle', $content->hero_subtitle) }}</textarea>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Tombol utama</label>
              <input name="hero_cta_primary" value="{{ old('hero_cta_primary', $content->hero_cta_primary) }}" data-preview="cta-primary"
                     class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Tombol WhatsApp</label>
              <input name="hero_cta_secondary" value="{{ old('hero_cta_secondary', $content->hero_cta_secondary) }}" data-preview="cta-secondary"
                     class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none">
            </div>
          </div>
        </div>
      </section>

      <section class="bg-white rounded-2xl border border-natusi-cardBorder shadow-card overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-start gap-3">
          <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0"><i data-lucide="building-2" class="w-4 h-4"></i></span>
          <div>
            <h2 class="text-sm font-extrabold text-natusi-navy">Tentang Kami · {{ $lang }}</h2>
            <p class="text-xs text-slate-500 mt-1">Konten pengantar dan sorotan perusahaan pada landing page.</p>
          </div>
        </div>
        <div class="p-5 space-y-4">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Label section</label>
            <input name="about_badge" value="{{ old('about_badge', $content->about_badge) }}" data-preview="about-badge"
                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none">
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul spesialisasi</label>
            <input name="about_title" value="{{ old('about_title', $content->about_title) }}" data-preview="about-title"
                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-bold focus:bg-white focus:border-natusi-royal outline-none">
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi perusahaan</label>
            <textarea name="about_desc" rows="4" data-preview="about-desc"
                      class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none">{{ old('about_desc', $content->about_desc) }}</textarea>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Sorotan pengalaman</label>
              <input name="about_years" value="{{ old('about_years', $content->about_years) }}" data-preview="stat-years" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Sorotan proyek</label>
              <input name="about_projects" value="{{ old('about_projects', $content->about_projects) }}" data-preview="stat-projects" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Sorotan klien</label>
              <input name="about_clients" value="{{ old('about_clients', $content->about_clients) }}" data-preview="stat-clients" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs">
            </div>
          </div>
        </div>
      </section>

      <section class="bg-white rounded-2xl border border-natusi-cardBorder shadow-card overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div class="flex items-start gap-3">
            <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0"><i data-lucide="layers-3" class="w-4 h-4"></i></span>
            <div>
              <h2 class="text-sm font-extrabold text-natusi-navy">Kartu spesialisasi · {{ $lang }}</h2>
              <p class="text-xs text-slate-500 mt-1">Tambah, edit, atau hapus teks dan gambar kartu yang tampil di landing page.</p>
            </div>
          </div>
          <button type="button" id="add-offering" class="px-3.5 py-2 rounded-lg bg-blue-50 text-natusi-royal text-xs font-bold inline-flex items-center gap-1.5 hover:bg-blue-100">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah kartu
          </button>
        </div>
        <div id="offerings-list" class="p-5 space-y-4">
          @foreach($offerings as $index => $offering)
            <article class="offering-editor rounded-xl border border-slate-200 bg-slate-50/70 p-4 space-y-3">
              <input type="hidden" name="offerings[{{ $index }}][id]" value="{{ $offering->id }}">
              <div class="flex items-center justify-between gap-3">
                <p class="text-xs font-extrabold text-natusi-navy">Kartu spesialisasi {{ $index + 1 }}</p>
                <button type="button" class="remove-offering text-xs font-bold text-rose-600 hover:text-rose-800">Hapus kartu</button>
              </div>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                  <label class="block text-[11px] font-bold text-slate-600 mb-1">Judul kartu</label>
                  <input name="offerings[{{ $index }}][title]" value="{{ old("offerings.$index.title", $offering->title) }}" data-offering="title"
                         class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-xs">
                </div>
                <div>
                  <label class="block text-[11px] font-bold text-slate-600 mb-1">Ikon</label>
                  <select name="offerings[{{ $index }}][icon]" data-offering="icon" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-xs">
                    @foreach(['web' => 'Web', 'mobile' => 'Mobile', 'optimization' => 'Optimasi', 'hardware' => 'Hardware'] as $icon => $label)
                      <option value="{{ $icon }}" @selected(old("offerings.$index.icon", $offering->icon) === $icon)>{{ $label }}</option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Deskripsi</label>
                <textarea name="offerings[{{ $index }}][description]" rows="2" data-offering="description" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-xs">{{ old("offerings.$index.description", $offering->description) }}</textarea>
              </div>
              <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                @if($offering->image_path)
                  <img src="{{ asset('storage/'.$offering->image_path) }}" alt="" class="offering-image-preview w-20 h-14 rounded-lg border border-slate-200 object-cover">
                @else
                  <img alt="" class="offering-image-preview hidden w-20 h-14 rounded-lg border border-slate-200 object-cover">
                @endif
                <div class="flex-1">
                  <label class="block text-[11px] font-bold text-slate-600 mb-1">Gambar kartu (opsional)</label>
                  <input type="file" name="offerings[{{ $index }}][image]" accept="image/png,image/jpeg,image/webp" data-offering-image
                         class="block w-full text-xs text-slate-600 file:mr-2 file:px-3 file:py-1.5 file:rounded-lg file:border-0 file:bg-white file:text-natusi-royal file:font-bold">
                  @if($offering->image_path)
                    <label class="inline-flex items-center gap-2 mt-2 text-[11px] text-rose-700"><input type="checkbox" name="offerings[{{ $index }}][remove_image]" value="1" class="rounded border-slate-300"> Hapus gambar saat disimpan</label>
                  @endif
                </div>
              </div>
            </article>
          @endforeach
        </div>
      </section>
    </div>

    <aside class="2xl:col-span-5">
      <div class="bg-white rounded-2xl border border-natusi-cardBorder shadow-card overflow-hidden 2xl:sticky 2xl:top-24">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
          <div>
            <h2 class="text-sm font-extrabold text-natusi-navy">Pratinjau halaman</h2>
            <p class="text-[11px] text-slate-500 mt-1">Isi mengikuti editor untuk bahasa {{ $lang }}.</p>
          </div>
          <span class="px-2.5 py-1 rounded-full bg-blue-50 text-natusi-royal text-[10px] font-bold">Live preview</span>
        </div>
        <div class="max-h-[78vh] overflow-y-auto p-4 space-y-3 bg-slate-50">
          <section id="preview-hero" class="relative min-h-64 rounded-2xl overflow-hidden bg-gradient-to-br from-[#091843] via-[#102A6C] to-[#1D4ED8] p-5 text-white flex items-center">
            <img id="preview-hero-background" src="{{ $imageContent->hero_background_path ? asset('storage/'.$imageContent->hero_background_path) : '' }}" alt=""
                 class="{{ $imageContent->hero_background_path ? '' : 'hidden' }} absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-[#0B2358]/90 via-[#0D255C]/80 to-[#071128]/65"></div>
            <div class="relative z-10">
              <div class="flex items-center gap-2 mb-5">
                <div class="w-9 h-9 rounded-lg bg-white/15 border border-white/25 flex items-center justify-center overflow-hidden">
                  <img id="preview-logo" src="{{ $imageContent->logo_path ? asset('storage/'.$imageContent->logo_path) : '' }}" alt="" class="{{ $imageContent->logo_path ? '' : 'hidden' }} w-full h-full object-contain p-1">
                  <span id="preview-logo-placeholder" class="{{ $imageContent->logo_path ? 'hidden' : '' }} text-sm font-black">N</span>
                </div>
                <div>
                  <p class="text-xs font-extrabold">Natusi</p>
                  <p id="preview-eyebrow" class="text-[8px] tracking-widest text-blue-200 uppercase mt-0.5">{{ $content->hero_eyebrow }}</p>
                </div>
              </div>
              <h3 id="preview-hero-title" class="text-xl font-extrabold leading-tight">{{ $content->hero_title }}</h3>
              <p id="preview-hero-subtitle" class="text-[11px] text-blue-100/90 mt-2 leading-relaxed">{{ $content->hero_subtitle }}</p>
              <div class="flex flex-wrap gap-2 mt-4">
                <span id="preview-cta-primary" class="px-3 py-1.5 rounded-full bg-white text-natusi-navy text-[9px] font-extrabold">{{ $content->hero_cta_primary }}</span>
                <span id="preview-cta-secondary" class="px-3 py-1.5 rounded-full bg-white/15 border border-white/25 text-white text-[9px] font-bold">{{ $content->hero_cta_secondary }}</span>
              </div>
            </div>
          </section>
          <section class="rounded-2xl bg-[#E7EEFC] p-3">
            <div class="rounded-xl bg-gradient-to-br from-[#162A71] to-[#18286A] p-4 text-white">
              <p id="preview-about-badge" class="text-[9px] font-bold tracking-widest text-blue-200 uppercase">{{ $content->about_badge }}</p>
              <h3 id="preview-about-title" class="text-base font-extrabold mt-2">{{ $content->about_title }}</h3>
              <p id="preview-about-desc" class="text-[10px] text-blue-100/80 leading-relaxed mt-2">{{ $content->about_desc }}</p>
              <div class="grid grid-cols-3 gap-1.5 mt-3">
                <p id="preview-stat-years" class="rounded-md border border-white/10 bg-white/10 p-1.5 text-center text-[8px] font-bold">{{ $content->about_years }}</p>
                <p id="preview-stat-projects" class="rounded-md border border-white/10 bg-white/10 p-1.5 text-center text-[8px] font-bold">{{ $content->about_projects }}</p>
                <p id="preview-stat-clients" class="rounded-md border border-white/10 bg-white/10 p-1.5 text-center text-[8px] font-bold">{{ $content->about_clients }}</p>
              </div>
              <div id="preview-offerings" class="grid grid-cols-2 gap-2 mt-4">
                @foreach($offerings as $offering)
                  <article class="preview-offering rounded-lg bg-white/10 border border-white/10 p-2.5 min-h-20">
                    @if($offering->image_path)
                      <img src="{{ asset('storage/'.$offering->image_path) }}" alt="" class="preview-offering-image w-full h-12 object-cover rounded-md mb-2">
                    @else
                      <img alt="" class="preview-offering-image hidden w-full h-12 object-cover rounded-md mb-2">
                    @endif
                    <p class="preview-offering-title text-[10px] font-bold">{{ $offering->title }}</p>
                    <p class="preview-offering-description text-[9px] text-blue-100/75 mt-1 line-clamp-3">{{ $offering->description }}</p>
                  </article>
                @endforeach
              </div>
            </div>
          </section>
        </div>
      </div>
    </aside>
  </div>
</form>

<template id="offering-template">
  <article class="offering-editor rounded-xl border border-slate-200 bg-slate-50/70 p-4 space-y-3">
    <div class="flex items-center justify-between gap-3">
      <p class="text-xs font-extrabold text-natusi-navy">Kartu spesialisasi baru</p>
      <button type="button" class="remove-offering text-xs font-bold text-rose-600 hover:text-rose-800">Hapus kartu</button>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
      <div><label class="block text-[11px] font-bold text-slate-600 mb-1">Judul kartu</label><input name="offerings[__INDEX__][title]" data-offering="title" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-xs"></div>
      <div><label class="block text-[11px] font-bold text-slate-600 mb-1">Ikon</label>
        <select name="offerings[__INDEX__][icon]" data-offering="icon" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-xs">
          <option value="web">Web</option><option value="mobile">Mobile</option><option value="optimization">Optimasi</option><option value="hardware">Hardware</option>
        </select>
      </div>
    </div>
    <div><label class="block text-[11px] font-bold text-slate-600 mb-1">Deskripsi</label><textarea name="offerings[__INDEX__][description]" rows="2" data-offering="description" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-xs"></textarea></div>
    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
      <img alt="" class="offering-image-preview hidden w-20 h-14 rounded-lg border border-slate-200 object-cover">
      <div class="flex-1"><label class="block text-[11px] font-bold text-slate-600 mb-1">Gambar kartu (opsional)</label>
        <input type="file" name="offerings[__INDEX__][image]" accept="image/png,image/jpeg,image/webp" data-offering-image class="block w-full text-xs text-slate-600 file:mr-2 file:px-3 file:py-1.5 file:rounded-lg file:border-0 file:bg-white file:text-natusi-royal file:font-bold">
      </div>
    </div>
  </article>
</template>
@endsection

@push('scripts')
<script>
  const offeringsList = document.getElementById('offerings-list');
  let nextOfferingIndex = {{ $offerings->count() }};

  function syncTextPreview() {
    document.querySelectorAll('[data-preview]').forEach((input) => {
      const target = document.getElementById(`preview-${input.dataset.preview}`);
      if (target) target.textContent = input.value;
    });

    const editors = [...offeringsList.querySelectorAll('.offering-editor')];
    const preview = document.getElementById('preview-offerings');
    preview.innerHTML = '';
    editors.forEach((editor) => {
      const card = document.createElement('article');
      card.className = 'preview-offering rounded-lg bg-white/10 border border-white/10 p-2.5 min-h-20';
      const image = editor.querySelector('.offering-image-preview');
      if (image && !image.classList.contains('hidden') && image.src) {
        const previewImage = document.createElement('img');
        previewImage.src = image.src;
        previewImage.alt = '';
        previewImage.className = 'preview-offering-image w-full h-12 object-cover rounded-md mb-2';
        card.appendChild(previewImage);
      }
      const title = document.createElement('p');
      title.className = 'text-[10px] font-bold';
      title.textContent = editor.querySelector('[data-offering="title"]').value;
      const description = document.createElement('p');
      description.className = 'text-[9px] text-blue-100/75 mt-1 line-clamp-3';
      description.textContent = editor.querySelector('[data-offering="description"]').value;
      card.append(title, description);
      preview.appendChild(card);
    });
  }

  function previewFile(input, image) {
    const file = input.files && input.files[0];
    if (!file) return;
    image.src = URL.createObjectURL(file);
    image.classList.remove('hidden');
    if (image.id === 'logo-preview') {
      document.getElementById('logo-placeholder').classList.add('hidden');
      document.getElementById('preview-logo').src = image.src;
      document.getElementById('preview-logo').classList.remove('hidden');
      document.getElementById('preview-logo-placeholder').classList.add('hidden');
    }
    if (image.id === 'hero-background-preview') {
      document.getElementById('preview-hero-background').src = image.src;
      document.getElementById('preview-hero-background').classList.remove('hidden');
    }
    syncTextPreview();
  }

  document.querySelectorAll('[data-preview], [data-offering]').forEach((input) => {
    input.addEventListener('input', syncTextPreview);
    input.addEventListener('change', syncTextPreview);
  });
  const logoInput = document.getElementById('logo-input');
  if (logoInput) logoInput.addEventListener('change', (event) => previewFile(event.target, document.getElementById('logo-preview')));
  const heroBackgroundInput = document.getElementById('hero-background-input');
  if (heroBackgroundInput) heroBackgroundInput.addEventListener('change', (event) => previewFile(event.target, document.getElementById('hero-background-preview')));

  offeringsList.addEventListener('click', (event) => {
    const button = event.target.closest('.remove-offering');
    if (!button) return;
    button.closest('.offering-editor').remove();
    syncTextPreview();
  });
  offeringsList.addEventListener('input', syncTextPreview);
  offeringsList.addEventListener('change', (event) => {
    if (event.target.matches('[data-offering-image]')) {
      previewFile(event.target, event.target.closest('.offering-editor').querySelector('.offering-image-preview'));
    }
    syncTextPreview();
  });
  document.getElementById('add-offering').addEventListener('click', () => {
    const template = document.getElementById('offering-template').innerHTML.replaceAll('__INDEX__', nextOfferingIndex++);
    offeringsList.insertAdjacentHTML('beforeend', template);
    syncTextPreview();
  });

  syncTextPreview();
</script>
@endpush
