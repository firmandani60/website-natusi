@extends('admin.layouts.app')
@section('title', 'Beranda & Tentang Kami')

@section('content')
<form action="{{ route('admin.home-about.update', $lang) }}" method="POST" class="space-y-6 animate-fade-in">
  @csrf
  @method('PUT')

  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-extrabold text-natusi-navy">Beranda & Tentang Kami</h1>
      <p class="text-sm text-slate-500 mt-0.5">Atur konten Hero Banner, profil Tentang Kami, dan CTA penutup dalam 2 bahasa.</p>
    </div>

    <div class="flex items-center gap-3">
      <div class="inline-flex p-1 rounded-xl bg-white border border-slate-200 shadow-xs">
        <a href="{{ route('admin.home-about.index', ['lang' => 'ID']) }}"
           class="px-3.5 py-2 rounded-lg text-xs font-bold transition-all {{ $lang === 'ID' ? 'bg-natusi-royal text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50' }}">
          🇮🇩 Indonesia (ID)
        </a>
        <a href="{{ route('admin.home-about.index', ['lang' => 'EN']) }}"
           class="px-3.5 py-2 rounded-lg text-xs font-bold transition-all {{ $lang === 'EN' ? 'bg-natusi-royal text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50' }}">
          🇬🇧 English (EN)
        </a>
      </div>
      <button type="submit"
              class="px-4 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold flex items-center gap-2 shadow-glow transition-all">
        <i data-lucide="save" class="w-4 h-4"></i>
        Simpan Perubahan
      </button>
    </div>
  </div>

  <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
    <!-- Form Editor -->
    <div class="xl:col-span-7 space-y-6">
      <div class="bg-white rounded-2xl p-6 border border-natusi-cardBorder shadow-card space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3.5">
          <div class="flex items-center gap-2.5">
            <span class="w-9 h-9 rounded-xl bg-blue-50 text-natusi-royal flex items-center justify-center">
              <i data-lucide="layout-template" class="w-4 h-4"></i>
            </span>
            <div>
              <h2 class="text-sm font-extrabold text-natusi-navy">Hero Section Website ({{ $lang }})</h2>
              <p class="text-[11px] text-slate-500">Bagian pembuka utama saat pengunjung membuka natusi.co.id</p>
            </div>
          </div>
          <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold">Aktif di Beranda</span>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Label Sub-Brand</label>
          <input id="cms-hero-eyebrow" name="hero_eyebrow" type="text" value="{{ old('hero_eyebrow', $content->hero_eyebrow) }}" oninput="syncPreview()"
                 class="w-full px-4 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm font-semibold text-natusi-navy focus:bg-white focus:border-natusi-royal outline-none" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Utama Hero (Headline)</label>
          <input id="cms-hero-title" name="hero_title" type="text" value="{{ old('hero_title', $content->hero_title) }}" oninput="syncPreview()"
                 class="w-full px-4 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm font-bold text-natusi-navy focus:bg-white focus:border-natusi-royal outline-none" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Subjudul Deskripsi Layanan</label>
          <textarea id="cms-hero-subtitle" name="hero_subtitle" rows="3" oninput="syncPreview()"
                    class="w-full px-4 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm text-slate-700 focus:bg-white focus:border-natusi-royal outline-none leading-relaxed">{{ old('hero_subtitle', $content->hero_subtitle) }}</textarea>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Teks Tombol Utama</label>
            <input id="cms-cta-primary" name="hero_cta_primary" type="text" value="{{ old('hero_cta_primary', $content->hero_cta_primary) }}" oninput="syncPreview()"
                   class="w-full px-4 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm text-slate-700 focus:bg-white focus:border-natusi-royal outline-none" />
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Teks Tombol Sekunder</label>
            <input id="cms-cta-secondary" name="hero_cta_secondary" type="text" value="{{ old('hero_cta_secondary', $content->hero_cta_secondary) }}" oninput="syncPreview()"
                   class="w-full px-4 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm text-slate-700 focus:bg-white focus:border-natusi-royal outline-none" />
          </div>
        </div>
      </div>

      <div class="bg-white rounded-2xl p-6 border border-natusi-cardBorder shadow-card space-y-4">
        <div class="flex items-center gap-2.5 border-b border-slate-100 pb-3.5">
          <span class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
            <i data-lucide="building-2" class="w-4 h-4"></i>
          </span>
          <div>
            <h2 class="text-sm font-extrabold text-natusi-navy">Section Tentang Kami ({{ $lang }})</h2>
            <p class="text-[11px] text-slate-500">Profil Software House & Hardware Supplier CV Natusi Solusindo</p>
          </div>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Section Tentang Kami</label>
          <input id="cms-about-title" name="about_title" type="text" value="{{ old('about_title', $content->about_title) }}" oninput="syncPreview()"
                 class="w-full px-4 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm font-bold text-natusi-navy focus:bg-white focus:border-natusi-royal outline-none" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Perusahaan</label>
          <textarea id="cms-about-desc" name="about_desc" rows="4" oninput="syncPreview()"
                    class="w-full px-4 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm text-slate-700 focus:bg-white focus:border-natusi-royal outline-none leading-relaxed">{{ old('about_desc', $content->about_desc) }}</textarea>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Sorotan 1</label>
            <input name="about_years" type="text" value="{{ old('about_years', $content->about_years) }}"
                   class="w-full px-3.5 py-2 rounded-xl bg-natusi-ice border border-slate-200 text-xs font-semibold text-natusi-navy focus:bg-white focus:border-natusi-royal outline-none" />
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Sorotan 2</label>
            <input name="about_projects" type="text" value="{{ old('about_projects', $content->about_projects) }}"
                   class="w-full px-3.5 py-2 rounded-xl bg-natusi-ice border border-slate-200 text-xs font-semibold text-natusi-navy focus:bg-white focus:border-natusi-royal outline-none" />
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Sorotan 3</label>
            <input name="about_clients" type="text" value="{{ old('about_clients', $content->about_clients) }}"
                   class="w-full px-3.5 py-2 rounded-xl bg-natusi-ice border border-slate-200 text-xs font-semibold text-natusi-navy focus:bg-white focus:border-natusi-royal outline-none" />
          </div>
        </div>
      </div>
    </div>

    <!-- Live Preview -->
    <div class="xl:col-span-5">
      <div class="bg-white rounded-2xl p-5 border border-natusi-cardBorder shadow-card sticky top-24">
        <div class="flex items-center justify-between mb-3">
          <span class="text-xs font-extrabold text-natusi-navy flex items-center gap-2">
            <i data-lucide="eye" class="w-4 h-4 text-natusi-royal"></i>
            Pratinjau Langsung Website
          </span>
          <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-blue-50 text-natusi-royal">Mode {{ $lang }}</span>
        </div>

        <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-md">
          <div class="bg-natusi-navy px-4 py-2.5 flex items-center justify-between border-b border-white/10">
            <div class="flex items-center gap-1.5">
              <span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span>
              <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
              <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
            </div>
            <span class="text-[10px] font-medium text-blue-200/80 bg-white/10 px-3 py-0.5 rounded-full">https://natusi.co.id/{{ strtolower($lang) }}</span>
            <span class="w-6"></span>
          </div>

          <div class="relative bg-gradient-to-br from-[#091843] via-[#102A6C] to-[#1D4ED8] p-6 text-white overflow-hidden">
            <div class="relative z-10">
              <div class="flex items-center gap-2 mb-5">
                <div class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center font-black text-xs text-white">N</div>
                <div>
                  <div class="text-xs font-extrabold leading-none">Natusi</div>
                  <div id="preview-hero-eyebrow" class="text-[8px] tracking-widest text-blue-200 uppercase mt-0.5">{{ $content->hero_eyebrow }}</div>
                </div>
              </div>
              <h3 id="preview-hero-title" class="text-xl font-extrabold leading-tight tracking-tight">{{ $content->hero_title }}</h3>
              <p id="preview-hero-subtitle" class="text-[11px] text-blue-100/85 mt-2.5 leading-relaxed">{{ $content->hero_subtitle }}</p>
              <div class="flex flex-wrap gap-2 mt-4">
                <span id="preview-cta-primary" class="px-3.5 py-1.5 rounded-full bg-white text-natusi-navy text-[10px] font-extrabold">{{ $content->hero_cta_primary }} →</span>
                <span id="preview-cta-secondary" class="px-3.5 py-1.5 rounded-full bg-white/15 border border-white/25 text-white text-[10px] font-bold">{{ $content->hero_cta_secondary }}</span>
              </div>
            </div>
          </div>

          <div class="bg-white p-5">
            <div class="inline-block px-2.5 py-0.5 rounded-full border border-blue-200 bg-blue-50 text-natusi-royal text-[9px] font-extrabold tracking-wider mb-2">
              {{ $content->about_badge }}
            </div>
            <h4 id="preview-about-title" class="text-sm font-extrabold text-natusi-navy">{{ $content->about_title }}</h4>
            <p id="preview-about-desc" class="text-[11px] text-slate-600 mt-1.5 leading-relaxed">{{ $content->about_desc }}</p>
            <div class="grid grid-cols-3 gap-2 mt-4 pt-3 border-t border-slate-100 text-center">
              <div class="p-2 rounded-xl bg-natusi-ice text-[10px] font-bold text-natusi-navy">{{ $content->about_years }}</div>
              <div class="p-2 rounded-xl bg-natusi-ice text-[10px] font-bold text-natusi-royal">{{ $content->about_projects }}</div>
              <div class="p-2 rounded-xl bg-natusi-ice text-[10px] font-bold text-natusi-navy">{{ $content->about_clients }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>
@endsection

@push('scripts')
<script>
  function syncPreview() {
    document.getElementById('preview-hero-eyebrow').textContent = document.getElementById('cms-hero-eyebrow').value;
    document.getElementById('preview-hero-title').textContent = document.getElementById('cms-hero-title').value;
    document.getElementById('preview-hero-subtitle').textContent = document.getElementById('cms-hero-subtitle').value;
    document.getElementById('preview-cta-primary').textContent = document.getElementById('cms-cta-primary').value + ' →';
    document.getElementById('preview-cta-secondary').textContent = document.getElementById('cms-cta-secondary').value;
    document.getElementById('preview-about-title').textContent = document.getElementById('cms-about-title').value;
    document.getElementById('preview-about-desc').textContent = document.getElementById('cms-about-desc').value;
  }
</script>
@endpush
