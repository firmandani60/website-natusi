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
      <p class="text-sm text-slate-500 mt-1">Kelola pendaftar dan tahapan kurikulum yang tampil di halaman publik.</p>
    </div>
    <nav aria-label="Menu program edukasi" class="inline-flex p-1.5 rounded-2xl bg-white border border-natusi-cardBorder shadow-xs self-start">
      <a href="{{ route('admin.education.index', ['tab' => 'applicants']) }}"
         class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $subTab === 'applicants' ? 'bg-natusi-royal text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50' }}">
        <i data-lucide="users" class="w-4 h-4"></i>
        Pendaftar
        <span class="px-1.5 py-0.5 rounded-md {{ $subTab === 'applicants' ? 'bg-white/20' : 'bg-slate-100' }}">{{ $stats['total'] }}</span>
      </a>
      <a href="{{ route('admin.education.index', ['tab' => 'curriculum']) }}"
         class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $subTab === 'curriculum' ? 'bg-natusi-royal text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50' }}">
        <i data-lucide="book-open-text" class="w-4 h-4"></i>
        Kurikulum
        <span class="px-1.5 py-0.5 rounded-md {{ $subTab === 'curriculum' ? 'bg-white/20' : 'bg-slate-100' }}">{{ $steps->count() }}</span>
      </a>
      <a href="{{ route('admin.education.index', ['tab' => 'programs']) }}"
         class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $subTab === 'programs' ? 'bg-natusi-royal text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50' }}">
        <i data-lucide="list-checks" class="w-4 h-4"></i>
        Pilihan Program
        <span class="px-1.5 py-0.5 rounded-md {{ $subTab === 'programs' ? 'bg-white/20' : 'bg-slate-100' }}">{{ count($educationPrograms) }}</span>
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
  @elseif($subTab === 'curriculum')
    @if($steps->count() === 4)
      <form action="{{ route('admin.education.steps.update') }}" method="POST" class="bg-white rounded-2xl border border-natusi-cardBorder shadow-card overflow-hidden">
        @csrf @method('PUT')
        <div class="px-5 sm:px-7 py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div>
            <p class="text-[11px] font-extrabold tracking-wider text-natusi-royal uppercase">Konten landing page</p>
            <h2 class="mt-1 text-lg font-extrabold text-natusi-navy">Tahapan program</h2>
            <p class="text-xs text-slate-500 mt-1">Edit judul, durasi, dan ringkasan. Perubahan akan tampil di halaman publik setelah disimpan.</p>
          </div>
          <div class="flex items-center gap-2">
            <a href="{{ route('home') }}#edukasi" target="_blank" rel="noopener"
               class="px-3.5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold inline-flex items-center gap-2">
              <i data-lucide="external-link" class="w-4 h-4"></i> Lihat halaman
            </a>
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold flex items-center gap-2 shadow-glow">
              <i data-lucide="save" class="w-4 h-4"></i> Simpan
            </button>
          </div>
        </div>

        <div class="p-5 sm:p-7 grid grid-cols-1 xl:grid-cols-2 gap-4">
          @foreach($steps as $idx => $st)
            <section class="rounded-2xl border border-slate-200 bg-slate-50/70 p-5 space-y-4">
              <input type="hidden" name="steps[{{ $idx }}][id]" value="{{ old("steps.{$idx}.id", $st->id) }}">
              <div class="flex items-center gap-3">
                <span class="w-11 h-11 rounded-xl bg-natusi-navy text-white flex items-center justify-center font-extrabold">{{ $st->step }}</span>
                <div>
                  <p class="text-[10px] font-extrabold tracking-wider text-slate-400 uppercase">Tahap {{ $idx + 1 }} dari 4</p>
                  <p class="text-xs font-semibold text-slate-600">Konten yang ditampilkan kepada pengunjung</p>
                </div>
              </div>
              <label class="block text-xs font-bold text-slate-700">
                Judul tahap
                <input name="steps[{{ $idx }}][title]" type="text" required maxlength="180"
                       value="{{ old("steps.{$idx}.title", $st->title) }}"
                       class="mt-1.5 w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-sm font-semibold text-natusi-navy outline-none focus:border-natusi-royal focus:ring-2 focus:ring-blue-100">
              </label>
              <label class="block text-xs font-bold text-slate-700">
                Durasi
                <input name="steps[{{ $idx }}][duration]" type="text" required maxlength="80"
                       value="{{ old("steps.{$idx}.duration", $st->duration) }}"
                       placeholder="Contoh: Minggu 1–2"
                       class="mt-1.5 w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-sm outline-none focus:border-natusi-royal focus:ring-2 focus:ring-blue-100">
              </label>
              <label class="block text-xs font-bold text-slate-700">
                Ringkasan materi dan target
                <textarea name="steps[{{ $idx }}][description]" required maxlength="5000" rows="4"
                          class="mt-1.5 w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-sm text-slate-700 leading-relaxed outline-none focus:border-natusi-royal focus:ring-2 focus:ring-blue-100">{{ old("steps.{$idx}.description", $st->description) }}</textarea>
              </label>
            </section>
          @endforeach
        </div>
        <div class="px-5 sm:px-7 pb-5 flex justify-end">
          <button type="submit" class="px-5 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold flex items-center gap-2 shadow-glow">
            <i data-lucide="save" class="w-4 h-4"></i> Simpan semua perubahan
          </button>
        </div>
      </form>
    @else
      <div class="rounded-2xl border border-dashed border-amber-300 bg-amber-50 p-8 text-center">
        <i data-lucide="triangle-alert" class="w-9 h-9 mx-auto text-amber-600"></i>
        <h2 class="mt-3 text-sm font-bold text-amber-900">Tahapan kurikulum belum lengkap</h2>
        <p class="mt-1 text-xs text-amber-800">Editor membutuhkan tepat 4 tahap agar urutan di admin dan landing page tetap konsisten. Saat ini ada {{ $steps->count() }} tahap.</p>
      </div>
    @endif
  @else
    <form action="{{ route('admin.education.programs.update') }}" method="POST" class="bg-white rounded-2xl border border-natusi-cardBorder shadow-card overflow-hidden">
      @csrf @method('PUT')
      <div class="px-5 sm:px-7 py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <p class="text-[11px] font-extrabold tracking-wider text-natusi-royal uppercase">Form pendaftaran landing page</p>
          <h2 class="mt-1 text-lg font-extrabold text-natusi-navy">Pilihan program edukasi</h2>
          <p class="text-xs text-slate-500 mt-1">Daftar ini menjadi pilihan pada dropdown pendaftaran. Nama program yang dipilih peserta juga tercatat pada kolom program di tab Pendaftar.</p>
        </div>
        <button type="submit" class="px-4 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold flex items-center gap-2 shadow-glow">
          <i data-lucide="save" class="w-4 h-4"></i> Simpan program
        </button>
      </div>
      <div class="p-5 sm:p-7">
        @if($errors->has('programs') || $errors->has('programs.*'))
          <p role="alert" class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-700">
            {{ $errors->first('programs') ?: $errors->first('programs.*') }}
          </p>
        @endif
        <div id="education-program-list" class="space-y-3">
          @foreach(old('programs', $educationPrograms) as $program)
            <div class="education-program-row flex items-center gap-3">
              <label class="sr-only">Nama program edukasi</label>
              <input name="programs[]" required maxlength="120" value="{{ $program }}" placeholder="Contoh: Magang Programmer"
                     class="min-w-0 flex-1 px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal">
              <button type="button" class="remove-education-program px-3 py-2.5 rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-bold">Hapus</button>
            </div>
          @endforeach
        </div>
        <button type="button" id="add-education-program" class="mt-4 px-3.5 py-2.5 rounded-xl border border-dashed border-blue-300 text-natusi-royal hover:bg-blue-50 text-xs font-bold inline-flex items-center gap-2">
          <i data-lucide="plus" class="w-4 h-4"></i> Tambah pilihan
        </button>
        <p class="mt-3 text-[11px] text-slate-500">Masukkan satu program per baris. Maksimal 30 pilihan; minimal satu pilihan harus tersedia.</p>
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
  document.getElementById('add-education-program')?.addEventListener('click', () => {
    const row = document.createElement('div');
    row.className = 'education-program-row flex items-center gap-3';
    row.innerHTML = '<input name="programs[]" required maxlength="120" placeholder="Nama program edukasi" class="min-w-0 flex-1 px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal"><button type="button" class="remove-education-program px-3 py-2.5 rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-bold">Hapus</button>';
    educationProgramList.appendChild(row);
  });
  educationProgramList?.addEventListener('click', (event) => {
    if (event.target.closest('.remove-education-program')) {
      event.target.closest('.education-program-row').remove();
    }
  });
</script>
@if($errors->hasAny(['name', 'origin', 'program', 'batch', 'portfolio_url']))
  <script>
    document.addEventListener('DOMContentLoaded', () => openElementModal('applicant-modal'));
  </script>
@endif
@endpush
