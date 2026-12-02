@extends('admin.layouts.app')
@section('title', 'Pengaturan Website')

@section('content')
<div class="space-y-6 animate-fade-in">
  <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
    @csrf @method('PUT')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-extrabold text-natusi-navy">Pengaturan Website</h1>
        <p class="text-sm text-slate-500 mt-0.5">Konfigurasi identitas CV Natusi Solusindo, kontak footer, media sosial, bahasa, dan akun admin.</p>
      </div>
      <button type="submit"
              class="px-5 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold flex items-center gap-2 shadow-glow self-start sm:self-auto">
        <i data-lucide="save" class="w-4 h-4"></i>
        Simpan Semua Pengaturan
      </button>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
      <div class="xl:col-span-7 space-y-6">
        <div class="bg-white rounded-2xl p-6 border border-natusi-cardBorder shadow-card space-y-4">
          <h2 class="text-sm font-extrabold text-natusi-navy border-b border-slate-100 pb-3 flex items-center gap-2">
            <i data-lucide="building" class="w-4 h-4 text-natusi-royal"></i>
            Identitas & Kontak Perusahaan
          </h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Resmi Perusahaan</label>
              <input name="company_name" type="text" value="{{ old('company_name', $settings['company_name'] ?? 'CV Natusi Solusindo') }}"
                     class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm font-semibold text-natusi-navy outline-none focus:bg-white focus:border-natusi-royal" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Resmi (Footer & Hubungi Kami)</label>
              <input name="email" type="email" value="{{ old('email', $settings['email'] ?? 'contact@natusi.co.id') }}"
                     class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal" />
            </div>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Telepon / WhatsApp Bisnis</label>
              <input name="phone" type="text" value="{{ old('phone', $settings['phone'] ?? '+62 21 5660 1234') }}"
                     class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Jam Operasional</label>
              <input name="work_hours" type="text" value="{{ old('work_hours', $settings['work_hours'] ?? 'Senin - Jumat, 08:30 - 17:30 WIB') }}"
                     class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal" />
            </div>
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Kantor</label>
            <input name="address" type="text" value="{{ old('address', $settings['address'] ?? '') }}"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal" />
          </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-natusi-cardBorder shadow-card space-y-4">
          <h2 class="text-sm font-extrabold text-natusi-navy border-b border-slate-100 pb-3 flex items-center gap-2">
            <i data-lucide="share-2" class="w-4 h-4 text-natusi-royal"></i>
            Tautan Media Sosial (Bagian "Ikuti Kami")
          </h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Instagram</label>
              <input name="social_instagram" type="url" value="{{ old('social_instagram', $settings['social_instagram'] ?? '') }}"
                     class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-xs outline-none focus:bg-white focus:border-natusi-royal" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">LinkedIn</label>
              <input name="social_linkedin" type="url" value="{{ old('social_linkedin', $settings['social_linkedin'] ?? '') }}"
                     class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-xs outline-none focus:bg-white focus:border-natusi-royal" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">YouTube</label>
              <input name="social_youtube" type="url" value="{{ old('social_youtube', $settings['social_youtube'] ?? '') }}"
                     class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-xs outline-none focus:bg-white focus:border-natusi-royal" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">TikTok</label>
              <input name="social_tiktok" type="url" value="{{ old('social_tiktok', $settings['social_tiktok'] ?? '') }}"
                     class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-xs outline-none focus:bg-white focus:border-natusi-royal" />
            </div>
          </div>
        </div>
      </div>

      <div class="xl:col-span-5 space-y-6">
        <div class="bg-white rounded-2xl p-6 border border-natusi-cardBorder shadow-card space-y-4">
          <h2 class="text-sm font-extrabold text-natusi-navy border-b border-slate-100 pb-3 flex items-center gap-2">
            <i data-lucide="languages" class="w-4 h-4 text-natusi-royal"></i>
            Pengaturan Multi-Bahasa (ID / EN)
          </h2>
          <div class="flex items-center justify-between p-3.5 rounded-xl bg-natusi-ice">
            <div>
              <p class="text-xs font-bold text-natusi-navy">Aktifkan Versi English (EN)</p>
              <p class="text-[11px] text-slate-500">Tampilkan pemilih bahasa di navbar & footer website</p>
            </div>
            <input name="enable_en" type="checkbox" value="1" {{ ($settings['enable_en'] ?? '1') === '1' ? 'checked' : '' }} class="w-4 h-4 accent-natusi-royal rounded cursor-pointer" />
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Bahasa Default Pengunjung</label>
            <select name="default_lang" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-xs font-bold text-natusi-navy outline-none focus:bg-white focus:border-natusi-royal">
              <option value="ID" {{ ($settings['default_lang'] ?? 'ID') === 'ID' ? 'selected' : '' }}>🇮🇩 Bahasa Indonesia (ID)</option>
              <option value="EN" {{ ($settings['default_lang'] ?? 'ID') === 'EN' ? 'selected' : '' }}>🇬🇧 English (EN)</option>
            </select>
          </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-natusi-cardBorder shadow-card space-y-4">
          <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h2 class="text-sm font-extrabold text-natusi-navy flex items-center gap-2">
              <i data-lucide="shield" class="w-4 h-4 text-natusi-royal"></i>
              Daftar Akun Admin ({{ $admins->count() }})
            </h2>
            <button type="button" onclick="openElementModal('add-admin-modal')" class="text-xs font-bold text-natusi-royal hover:underline flex items-center gap-1">
              <i data-lucide="plus" class="w-3.5 h-3.5"></i> Tambah
            </button>
          </div>
          <div class="space-y-3">
            @foreach($admins as $adm)
              <div class="p-3.5 rounded-xl bg-natusi-ice/70 border border-slate-200/70 flex items-center justify-between gap-3">
                <div class="min-w-0">
                  <p class="text-xs font-extrabold text-natusi-navy truncate">{{ $adm->name }}</p>
                  <p class="text-[11px] text-slate-500 truncate">{{ $adm->email }}</p>
                  <span class="inline-block mt-1 px-2 py-0.5 rounded-md bg-white border border-blue-200 text-natusi-royal text-[10px] font-bold">{{ $adm->role }}</span>
                </div>
                <div class="text-right shrink-0">
                  <span class="inline-block px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold">Aktif</span>
                  <p class="text-[10px] text-slate-400 mt-1">{{ $adm->last_login_at ? $adm->last_login_at->diffForHumans() : 'Belum login' }}</p>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </form>
</div>

<!-- Modal Tambah Akun Admin -->
<div id="add-admin-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-natusi-navy/60 backdrop-blur-xs">
  <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-xl overflow-hidden animate-fade-in">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
      <div>
        <h3 class="text-base font-extrabold text-natusi-navy">Tambah Akun Admin Baru</h3>
        <p class="text-xs text-slate-500 mt-0.5">Password default adalah <strong>password123</strong> jika tidak diisi.</p>
      </div>
      <button type="button" onclick="closeElementModal('add-admin-modal')" class="p-2 rounded-xl text-slate-400 hover:text-slate-700"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>
    <form action="{{ route('admin.settings.admins.store') }}" method="POST" class="p-6 space-y-4">
      @csrf
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap Admin</label>
        <input name="name" required type="text" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal" />
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Login</label>
        <input name="email" required type="email" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal" />
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Hak Akses (Role)</label>
          <select name="role" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal">
            <option>Super Admin</option>
            <option>Editor Konten & Portofolio</option>
            <option>Admin Edukasi & HR</option>
            <option>Admin Customer Service</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Password Awal (Opsional)</label>
          <input name="password" type="password" placeholder="Min. 8 karakter" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal" />
        </div>
      </div>
      <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
        <button type="button" onclick="closeElementModal('add-admin-modal')" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-natusi-royal text-white text-xs font-bold shadow-glow">Tambah Akun</button>
      </div>
    </form>
  </div>
</div>
@endsection
