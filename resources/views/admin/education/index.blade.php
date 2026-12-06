@extends('admin.layouts.app')
@section('title', 'Edukasi (Magang & BootCamp)')

@section('content')
<div class="space-y-6 animate-fade-in">
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
      <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-700 text-[10px] font-extrabold tracking-wider uppercase mb-2">
        <i data-lucide="graduation-cap" class="w-3.5 h-3.5"></i>
        PROGRAM EDUKASI
      </div>
      <h1 class="text-2xl font-extrabold text-natusi-navy">Program Edukasi</h1>
      <p class="text-sm text-slate-500 mt-1">Kelola pendaftar serta kartu program yang ditampilkan di halaman publik.</p>
    </div>
    <nav aria-label="Menu program edukasi" class="inline-flex p-1.5 rounded-2xl bg-white border border-natusi-cardBorder shadow-xs self-start">
      <a href="{{ route('admin.education.index', ['tab' => 'applicants']) }}"
         class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $subTab === 'applicants' ? 'bg-natusi-royal text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50' }}">
        <i data-lucide="users" class="w-4 h-4"></i>
        Pendaftar
        <span class="px-1.5 py-0.5 rounded-md {{ $subTab === 'applicants' ? 'bg-white/20' : 'bg-slate-100' }}">{{ $stats['total'] }}</span>
      </a>
      <a href="{{ route('admin.education.index', ['tab' => 'cards']) }}"
         class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $subTab === 'cards' ? 'bg-natusi-royal text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50' }}">
        <i data-lucide="layout-grid" class="w-4 h-4"></i>
        Kartu Program
        <span class="px-1.5 py-0.5 rounded-md {{ $subTab === 'cards' ? 'bg-white/20' : 'bg-slate-100' }}">{{ count($educationCards) }}</span>
      </a>
    </nav>
  </div>

  @if($subTab === 'applicants')
    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-5 gap-4">
      @foreach([
        ['label' => 'Pendaftar baru', 'count' => $stats['baru'], 'color' => 'text-natusi-royal bg-blue-50', 'icon' => 'user-round-plus'],
        ['label' => 'Wawancara', 'count' => $stats['wawancara'], 'color' => 'text-amber-700 bg-amber-50', 'icon' => 'messages-square'],
        ['label' => 'Diterima', 'count' => $stats['diterima'], 'color' => 'text-emerald-700 bg-emerald-50', 'icon' => 'badge-check'],
        ['label' => 'Ditolak', 'count' => $stats['ditolak'], 'color' => 'text-rose-700 bg-rose-50', 'icon' => 'circle-x'],
        ['label' => 'Total pendaftar', 'count' => $stats['total'], 'color' => 'text-natusi-navy bg-slate-100', 'icon' => 'users'],
      ] as $st)
        <div class="bg-white rounded-2xl p-4 border border-natusi-cardBorder shadow-soft flex items-center gap-3">
          <span class="w-10 h-10 rounded-xl flex items-center justify-center {{ $st['color'] }}">
            <i data-lucide="{{ $st['icon'] }}" class="w-5 h-5"></i>
          </span>
          <div>
            <p class="text-xs font-semibold text-slate-500">{{ $st['label'] }}</p>
            <p class="text-2xl font-extrabold text-natusi-navy mt-0.5">{{ number_format($st['count']) }}</p>
          </div>
        </div>
      @endforeach
    </div>

    <div class="bg-white rounded-2xl border border-natusi-cardBorder shadow-card overflow-hidden">
      <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-1.5">
          @foreach(['Semua', 'Baru', 'Wawancara', 'Diterima', 'Ditolak'] as $st)
            <a href="{{ route('admin.education.index', ['tab' => 'applicants', 'status' => $st]) }}"
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all {{ $statusFilter === $st ? 'bg-natusi-navy text-white' : 'bg-natusi-ice text-slate-600 hover:bg-blue-50' }}">
              {{ $st }}
            </a>
          @endforeach
        </div>
        <button type="button" onclick="openElementModal('applicant-modal')"
                class="px-3.5 py-2 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold flex items-center gap-1.5">
          <i data-lucide="plus" class="w-3.5 h-3.5"></i> Tambah pendaftar
        </button>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100">
              <th class="px-6 py-3.5">Nama Peserta</th>
              <th class="px-6 py-3.5">Asal Kampus / Sekolah</th>
              <th class="px-6 py-3.5">Program yang dipilih & Batch</th>
              <th class="px-6 py-3.5">Portofolio</th>
              <th class="px-6 py-3.5">Tanggal masuk</th>
              <th class="px-6 py-3.5">Status seleksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @foreach($filteredApplicants as $a)
              @php
                $badgeCls = match($a->status) {
                  'Baru' => 'bg-blue-50 text-natusi-royal border-blue-200',
                  'Wawancara' => 'bg-amber-50 text-amber-700 border-amber-200',
                  'Diterima' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                  default => 'bg-rose-50 text-rose-700 border-rose-200',
                };
              @endphp
              <tr class="hover:bg-blue-50/35">
                <td class="px-6 py-4 font-extrabold text-natusi-navy">{{ $a->name }}</td>
                <td class="px-6 py-4 text-slate-600">{{ $a->origin }}</td>
                <td class="px-6 py-4">
                  <span class="font-bold text-natusi-royal">{{ $a->program }}</span>
                  <span class="block text-[10px] text-slate-400">{{ $a->batch }}</span>
                </td>
                <td class="px-6 py-4">
                  @if($a->portfolio_url)
                    <a href="{{ $a->portfolio_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-blue-700 hover:text-blue-900 font-semibold">
                      Buka tautan <i data-lucide="external-link" class="w-3 h-3"></i>
                    </a>
                  @else
                    <span class="text-slate-400">Tidak ada</span>
                  @endif
                </td>
                <td class="px-6 py-4 text-slate-500 whitespace-nowrap">{{ $a->applied_date_label ?? $a->created_at->format('d M Y') }}</td>
                <td class="px-6 py-4">
                  <form action="{{ route('admin.education.applicants.status', $a) }}" method="POST" class="flex items-center gap-2">
                    @csrf @method('PATCH')
                    <select name="status" aria-label="Status seleksi {{ $a->name }}"
                            class="px-3 py-2 rounded-lg text-xs font-bold border outline-none cursor-pointer {{ $badgeCls }}">
                      @foreach(['Baru', 'Wawancara', 'Diterima', 'Ditolak'] as $opt)
                        <option value="{{ $opt }}" {{ $a->status === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                      @endforeach
                    </select>
                    <button type="submit" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-blue-100 text-slate-700 hover:text-blue-800 font-bold" aria-label="Simpan status {{ $a->name }}">Simpan</button>
                  </form>
                </td>
              </tr>
            @endforeach
            @if($filteredApplicants->isEmpty())
              <tr>
                <td colspan="6" class="px-6 py-12 text-center">
                  <i data-lucide="{{ $statusFilter === 'Semua' ? 'users-round' : 'filter-x' }}" class="w-8 h-8 mx-auto text-slate-300"></i>
                  <p class="mt-3 text-sm font-bold text-slate-700">
                    {{ $statusFilter === 'Semua' ? 'Belum ada pendaftar' : 'Tidak ada pendaftar dengan status ini' }}
                  </p>
                  <p class="mt-1 text-xs text-slate-500">
                    {{ $statusFilter === 'Semua' ? 'Pendaftaran dari website atau input admin akan muncul di sini.' : 'Pilih filter lain untuk melihat pendaftar.' }}
                  </p>
                  @if($statusFilter !== 'Semua')
                    <a href="{{ route('admin.education.index', ['tab' => 'applicants']) }}" class="inline-flex mt-3 text-xs font-bold text-blue-700">Hapus filter</a>
                  @endif
                </td>
              </tr>
            @endif
          </tbody>
        </table>
      </div>
    </div>
  @else
    <form action="{{ route('admin.education.programs.update') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-natusi-cardBorder shadow-card overflow-hidden">
      @csrf @method('PUT')
      <div class="px-5 sm:px-7 py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <p class="text-[11px] font-extrabold tracking-wider text-natusi-royal uppercase">Konten landing page</p>
          <h2 class="mt-1 text-lg font-extrabold text-natusi-navy">Kartu program edukasi</h2>
          <p class="text-xs text-slate-500 mt-1">Atur konten kartu dan tambahkan tombol dengan URL tujuan. Tombol WhatsApp tetap tersedia di landing page.</p>
        </div>
        <div class="flex items-center gap-2">
          <a href="{{ route('home') }}#edukasi" target="_blank" rel="noopener"
             class="px-3.5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold inline-flex items-center gap-2">
            <i data-lucide="external-link" class="w-4 h-4"></i> Lihat halaman
          </a>
          <button type="submit" class="px-4 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold flex items-center gap-2 shadow-glow">
            <i data-lucide="save" class="w-4 h-4"></i> Simpan kartu
          </button>
        </div>
      </div>
      <div class="p-5 sm:p-7">
        @if($errors->has('programs') || $errors->has('programs.*'))
          <p role="alert" class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-700">
            {{ $errors->first('programs') ?: $errors->first('programs.*.title') ?: $errors->first('programs.*.description') ?: $errors->first('programs.*') }}
          </p>
        @endif
        @php
          $educationCardsForEditor = old('programs', $educationCards);
        @endphp
        <div id="education-program-list" data-next-index="{{ count($educationCardsForEditor) ? max(array_keys($educationCardsForEditor)) + 1 : 0 }}" class="grid grid-cols-1 xl:grid-cols-2 gap-4">
          @foreach($educationCardsForEditor as $idx => $card)
            @php
              $cardTitle = is_array($card) ? ($card['title'] ?? '') : $card;
              $cardDescription = is_array($card) ? ($card['description'] ?? '') : '';
              $cardImagePath = is_array($card)
                  ? ($card['image_path'] ?? ($educationCards[$idx]['image_path'] ?? null))
                  : ($educationCards[$idx]['image_path'] ?? null);
              $cardButtonUrl = is_array($card)
                  ? ($card['button_url'] ?? ($educationCards[$idx]['button_url'] ?? ''))
                  : ($educationCards[$idx]['button_url'] ?? '');
            @endphp
            <section class="education-program-row rounded-2xl border border-slate-200 bg-slate-50/70 p-5 space-y-4">
              <div class="flex items-center justify-between gap-3">
                <span class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-natusi-royal">
                  <i data-lucide="layout-grid" class="w-3.5 h-3.5"></i> Kartu program
                </span>
                <button type="button" class="remove-education-program px-3 py-2 rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-bold">Hapus</button>
              </div>
              <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                <div class="relative flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-slate-200 bg-white">
                  <img src="{{ $cardImagePath ? asset('storage/'.$cardImagePath) : '' }}" alt="" data-existing-src="{{ $cardImagePath ? asset('storage/'.$cardImagePath) : '' }}"
                       class="education-card-image-preview h-full w-full object-cover {{ $cardImagePath && !old("programs.{$idx}.remove_image") ? '' : 'hidden' }}">
                  <span class="education-card-image-placeholder flex flex-col items-center gap-1 text-slate-400 {{ $cardImagePath && !old("programs.{$idx}.remove_image") ? 'hidden' : '' }}">
                    <i data-lucide="image-plus" class="h-6 w-6"></i>
                    <span class="text-[9px] font-bold uppercase tracking-wide">Pratinjau</span>
                  </span>
                </div>
                <div class="min-w-0 flex-1">
                  <label class="block text-xs font-bold text-slate-700">
                    Gambar kartu
                    <input type="file" name="programs[{{ $idx }}][image]" accept="image/png,image/jpeg,image/webp" data-education-card-image
                           class="mt-1.5 block w-full text-xs font-medium text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-white file:px-3 file:py-2 file:font-bold file:text-natusi-royal hover:file:bg-blue-50">
                  </label>
                  <p class="mt-1 text-[10px] text-slate-500">JPG, PNG, atau WebP · Maksimal 3 MB</p>
                  @if($cardImagePath)
                    <label class="mt-2 inline-flex items-center gap-2 text-[11px] font-semibold text-rose-700">
                      <input type="checkbox" name="programs[{{ $idx }}][remove_image]" value="1" data-remove-education-card-image
                             {{ old("programs.{$idx}.remove_image") ? 'checked' : '' }} class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                      Hapus gambar saat disimpan
                    </label>
                  @endif
                </div>
              </div>
              <label class="block text-xs font-bold text-slate-700">
                Judul program
                <input name="programs[{{ $idx }}][title]" required maxlength="120" value="{{ $cardTitle }}" placeholder="Contoh: BOOTCAMP BRONZE"
                       class="mt-1.5 w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-sm font-bold text-natusi-navy outline-none focus:border-natusi-royal focus:ring-2 focus:ring-blue-100">
              </label>
              <label class="block text-xs font-bold text-slate-700">
                Deskripsi
                <textarea name="programs[{{ $idx }}][description]" required maxlength="5000" rows="5" placeholder="Jelaskan isi dan manfaat program."
                          class="mt-1.5 w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-sm text-slate-700 leading-relaxed outline-none focus:border-natusi-royal focus:ring-2 focus:ring-blue-100">{{ $cardDescription }}</textarea>
              </label>
              <div class="space-y-3 rounded-2xl border border-slate-200 bg-gradient-to-br from-white to-blue-50/70 p-4">
                <div class="flex items-start justify-between gap-3">
                  <div class="flex items-start gap-2.5">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                      <i data-lucide="clipboard-list" class="h-4 w-4"></i>
                    </span>
                    <div>
                      <p class="text-xs font-extrabold text-natusi-navy">Link Pendaftaran</p>
                      <p class="mt-0.5 text-[10px] text-slate-500">Teks tombol tetap, atur tujuan tautannya di sini.</p>
                    </div>
                  </div>
                  <span data-registration-status class="shrink-0 rounded-full {{ filled($cardButtonUrl) ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }} px-2.5 py-1 text-[10px] font-bold">
                    {{ filled($cardButtonUrl) ? 'URL diisi' : 'Nonaktif' }}
                  </span>
                </div>
                <label class="block text-xs font-bold text-slate-700">
                  URL tujuan
                  <input type="text" name="programs[{{ $idx }}][button_url]" data-registration-url maxlength="2048" value="{{ $cardButtonUrl }}" placeholder="https://contoh.com/daftar atau #formulir"
                         class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm outline-none transition focus:border-natusi-royal focus:ring-2 focus:ring-blue-100">
                </label>
                <p class="text-[10px] leading-relaxed text-slate-500">Kosongkan URL agar tombol tetap terlihat tetapi nonaktif. Tautan eksternal dan alamat internal (/halaman atau #bagian) didukung.</p>
              </div>
              <p class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-emerald-700">
                <i data-lucide="message-circle" class="w-3.5 h-3.5"></i> Tombol WhatsApp tetap tersedia pada landing page
              </p>
            </section>
          @endforeach
        </div>
        <button type="button" id="add-education-program" {{ count($educationCardsForEditor) >= 30 ? 'disabled' : '' }} class="mt-4 px-3.5 py-2.5 rounded-xl border border-dashed border-blue-300 text-natusi-royal hover:bg-blue-50 text-xs font-bold inline-flex items-center gap-2 disabled:cursor-not-allowed disabled:opacity-50">
          <i data-lucide="plus" class="w-4 h-4"></i> Tambah kartu
        </button>
        <p class="mt-3 text-[11px] text-slate-500">Maksimal 30 kartu dan minimal satu kartu harus tersedia. Kartu yang dihapus juga akan dihapus dari pilihan program pendaftar.</p>
      </div>
    </form>
  @endif
</div>

<!-- Modal Tambah Pendaftar Manual -->
<div id="applicant-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-natusi-navy/60 backdrop-blur-xs">
  <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-xl overflow-hidden animate-fade-in">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
      <div>
        <h3 class="text-base font-extrabold text-natusi-navy">Tambah pendaftar</h3>
        <p class="text-xs text-slate-500 mt-0.5">Data akan masuk ke daftar seleksi dengan status Baru.</p>
      </div>
      <button type="button" onclick="closeElementModal('applicant-modal')" class="p-2 rounded-xl text-slate-400 hover:text-slate-700"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>
    <form action="{{ route('admin.education.applicants.store') }}" method="POST" class="p-6 space-y-4">
      @csrf
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Peserta</label>
          <input name="name" required maxlength="150" value="{{ old('name') }}" type="text" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Asal Kampus / Sekolah</label>
          <input name="origin" required maxlength="150" value="{{ old('origin') }}" type="text" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal" />
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Program yang dipilih peserta</label>
          <select name="program" required class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal">
            <option value="">Pilih program</option>
            @foreach($educationPrograms as $program)
              <option value="{{ $program }}" {{ old('program') === $program ? 'selected' : '' }}>{{ $program }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Batch (opsional)</label>
          <input name="batch" type="text" maxlength="80" value="{{ old('batch') }}" placeholder="Isi jika batch sudah ditentukan" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal" />
        </div>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Tautan Portofolio / GitHub (opsional)</label>
        <input name="portfolio_url" type="url" maxlength="255" value="{{ old('portfolio_url') }}" placeholder="https://github.com/username" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal" />
      </div>
      <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
        <button type="button" onclick="closeElementModal('applicant-modal')" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-natusi-royal text-white text-xs font-bold shadow-glow">Simpan Pendaftar</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  const educationProgramList = document.getElementById('education-program-list');
  const addEducationProgramButton = document.getElementById('add-education-program');
  addEducationProgramButton?.addEventListener('click', () => {
    if (!educationProgramList || educationProgramList.children.length >= 30) return;

    const index = Number(educationProgramList.dataset.nextIndex || 0);
    educationProgramList.dataset.nextIndex = String(index + 1);
    const card = document.createElement('section');
    card.className = 'education-program-row rounded-2xl border border-slate-200 bg-slate-50/70 p-5 space-y-4';
    card.innerHTML = `
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-natusi-royal">Kartu program</span>
        <button type="button" class="remove-education-program px-3 py-2 rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-bold">Hapus</button>
      </div>
      <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
        <div class="relative flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-slate-200 bg-white">
          <img alt="" data-existing-src="" class="education-card-image-preview hidden h-full w-full object-cover">
          <span class="education-card-image-placeholder flex flex-col items-center gap-1 text-slate-400">
            <i data-lucide="image-plus" class="h-6 w-6"></i>
            <span class="text-[9px] font-bold uppercase tracking-wide">Pratinjau</span>
          </span>
        </div>
        <div class="min-w-0 flex-1">
          <label class="block text-xs font-bold text-slate-700">Gambar kartu
            <input type="file" name="programs[${index}][image]" accept="image/png,image/jpeg,image/webp" data-education-card-image class="mt-1.5 block w-full text-xs font-medium text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-white file:px-3 file:py-2 file:font-bold file:text-natusi-royal hover:file:bg-blue-50">
          </label>
          <p class="mt-1 text-[10px] text-slate-500">JPG, PNG, atau WebP · Maksimal 3 MB</p>
        </div>
      </div>
      <label class="block text-xs font-bold text-slate-700">Judul program
        <input name="programs[${index}][title]" required maxlength="120" placeholder="Contoh: BOOTCAMP BRONZE" class="mt-1.5 w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-sm font-bold text-natusi-navy outline-none focus:border-natusi-royal focus:ring-2 focus:ring-blue-100">
      </label>
      <label class="block text-xs font-bold text-slate-700">Deskripsi
        <textarea name="programs[${index}][description]" required maxlength="5000" rows="5" placeholder="Jelaskan isi dan manfaat program." class="mt-1.5 w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-sm text-slate-700 leading-relaxed outline-none focus:border-natusi-royal focus:ring-2 focus:ring-blue-100"></textarea>
      </label>
      <div class="space-y-3 rounded-2xl border border-slate-200 bg-gradient-to-br from-white to-blue-50/70 p-4">
        <div class="flex items-start justify-between gap-3">
          <div class="flex items-start gap-2.5">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-700"><i data-lucide="clipboard-list" class="h-4 w-4"></i></span>
            <div><p class="text-xs font-extrabold text-natusi-navy">Link Pendaftaran</p><p class="mt-0.5 text-[10px] text-slate-500">Teks tombol tetap, atur tujuan tautannya di sini.</p></div>
          </div>
          <span data-registration-status class="shrink-0 rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold text-slate-500">Nonaktif</span>
        </div>
        <label class="block text-xs font-bold text-slate-700">URL tujuan
          <input type="text" name="programs[${index}][button_url]" data-registration-url maxlength="2048" placeholder="https://contoh.com/daftar atau #formulir" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm outline-none transition focus:border-natusi-royal focus:ring-2 focus:ring-blue-100">
        </label>
        <p class="text-[10px] leading-relaxed text-slate-500">Kosongkan URL agar tombol tetap terlihat tetapi nonaktif. Tautan eksternal dan alamat internal (/halaman atau #bagian) didukung.</p>
      </div>
      <p class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-emerald-700">Tombol WhatsApp tetap tersedia pada landing page</p>`;
    educationProgramList.appendChild(card);
    if (educationProgramList.children.length >= 30) addEducationProgramButton.disabled = true;
    lucide.createIcons();
  });
  educationProgramList?.addEventListener('click', (event) => {
    const removeButton = event.target.closest('.remove-education-program');
    if (removeButton) {
      const row = removeButton.closest('.education-program-row');
      const preview = row.querySelector('.education-card-image-preview');
      if (preview.dataset.previewUrl) URL.revokeObjectURL(preview.dataset.previewUrl);
      row.remove();
      addEducationProgramButton.disabled = false;
    }
  });
  educationProgramList?.addEventListener('change', (event) => {
    const row = event.target.closest('.education-program-row');
    if (!row) return;

    const imageInput = event.target.closest('[data-education-card-image]');
    const preview = row.querySelector('.education-card-image-preview');
    const placeholder = row.querySelector('.education-card-image-placeholder');
    const removeImage = row.querySelector('[data-remove-education-card-image]');

    if (imageInput) {
      if (imageInput.files[0]) {
        if (preview.dataset.previewUrl) URL.revokeObjectURL(preview.dataset.previewUrl);
        preview.dataset.previewUrl = URL.createObjectURL(imageInput.files[0]);
        preview.src = preview.dataset.previewUrl;
        preview.classList.remove('hidden');
        placeholder.classList.add('hidden');
        if (removeImage) removeImage.checked = false;
      } else if (preview.dataset.existingSrc) {
        preview.src = preview.dataset.existingSrc;
        preview.classList.remove('hidden');
        placeholder.classList.add('hidden');
      } else {
        preview.classList.add('hidden');
        placeholder.classList.remove('hidden');
      }
    } else if (removeImage) {
      if (removeImage.checked) {
        row.querySelector('[data-education-card-image]').value = '';
        preview.classList.add('hidden');
        placeholder.classList.remove('hidden');
      } else if (preview.dataset.existingSrc) {
        preview.src = preview.dataset.existingSrc;
        preview.classList.remove('hidden');
        placeholder.classList.add('hidden');
      }
    }
  });
  educationProgramList?.addEventListener('input', (event) => {
    const urlInput = event.target.closest('[data-registration-url]');
    if (!urlInput) return;

    const status = urlInput.closest('.education-program-row').querySelector('[data-registration-status]');
    const hasUrl = urlInput.value.trim() !== '';
    status.textContent = hasUrl ? 'URL diisi' : 'Nonaktif';
    status.classList.toggle('bg-emerald-100', hasUrl);
    status.classList.toggle('text-emerald-700', hasUrl);
    status.classList.toggle('bg-slate-100', !hasUrl);
    status.classList.toggle('text-slate-500', !hasUrl);
  });
</script>
@if($errors->hasAny(['name', 'origin', 'program', 'batch', 'portfolio_url']))
  <script>
    document.addEventListener('DOMContentLoaded', () => openElementModal('applicant-modal'));
  </script>
@endif
@endpush
