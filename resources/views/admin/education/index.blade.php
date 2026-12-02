@extends('admin.layouts.app')
@section('title', 'Edukasi (Magang & BootCamp)')

@section('content')
<div class="space-y-6 animate-fade-in">
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-extrabold text-natusi-navy">Edukasi <span class="text-natusi-royal">Dijamin Kerja</span></h1>
      <p class="text-sm text-slate-500 mt-0.5">Kelola pelamar Magang & BootCamp serta 4 tahapan kurikulum program Edukasi Natusi.</p>
    </div>
    <div class="inline-flex p-1.5 rounded-2xl bg-white border border-natusi-cardBorder shadow-xs self-start">
      <a href="{{ route('admin.education.index', ['tab' => 'applicants']) }}"
         class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $subTab === 'applicants' ? 'bg-natusi-royal text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50' }}">
        <i data-lucide="users" class="w-4 h-4"></i>
        Pendaftar Magang & BootCamp
      </a>
      <a href="{{ route('admin.education.index', ['tab' => 'curriculum']) }}"
         class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $subTab === 'curriculum' ? 'bg-natusi-royal text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50' }}">
        <i data-lucide="book-open-check" class="w-4 h-4"></i>
        Kurikulum & 4 Tahap Program
      </a>
    </div>
  </div>

  @if($subTab === 'applicants')
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      @foreach([
        ['label' => 'Pendaftar Baru', 'count' => $stats['baru'], 'color' => 'text-natusi-royal bg-blue-50'],
        ['label' => 'Tahap Wawancara', 'count' => $stats['wawancara'], 'color' => 'text-amber-700 bg-amber-50'],
        ['label' => 'Diterima Program', 'count' => $stats['diterima'], 'color' => 'text-emerald-700 bg-emerald-50'],
        ['label' => 'Total Seleksi Aktif', 'count' => $stats['total'], 'color' => 'text-natusi-navy bg-slate-100'],
      ] as $st)
        <div class="bg-white rounded-2xl p-4 border border-natusi-cardBorder shadow-soft flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold text-slate-500">{{ $st['label'] }}</p>
            <p class="text-2xl font-extrabold text-natusi-navy mt-1">{{ $st['count'] }}</p>
          </div>
          <span class="px-2.5 py-1 rounded-xl text-xs font-bold {{ $st['color'] }}">Peserta</span>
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
          <i data-lucide="plus" class="w-3.5 h-3.5"></i> Catat Pendaftar Manual
        </button>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100">
              <th class="px-6 py-3.5">Nama Peserta</th>
              <th class="px-6 py-3.5">Asal Kampus / Sekolah</th>
              <th class="px-6 py-3.5">Program & Batch</th>
              <th class="px-6 py-3.5">Portofolio</th>
              <th class="px-6 py-3.5">Tgl Daftar</th>
              <th class="px-6 py-3.5">Ubah Status Seleksi</th>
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
                <td class="px-6 py-4 text-blue-600 font-semibold">{{ $a->portfolio_url }}</td>
                <td class="px-6 py-4 text-slate-500 whitespace-nowrap">{{ $a->applied_date_label ?? $a->created_at->format('d M Y') }}</td>
                <td class="px-6 py-4">
                  <form action="{{ route('admin.education.applicants.status', $a) }}" method="POST">
                    @csrf @method('PATCH')
                    <select name="status" onchange="this.form.submit()"
                            class="px-3 py-1.5 rounded-xl text-xs font-bold border outline-none cursor-pointer {{ $badgeCls }}">
                      @foreach(['Baru', 'Wawancara', 'Diterima', 'Ditolak'] as $opt)
                        <option value="{{ $opt }}" {{ $a->status === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                      @endforeach
                    </select>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @else
    <form action="{{ route('admin.education.steps.update') }}" method="POST" class="bg-white rounded-2xl p-6 border border-natusi-cardBorder shadow-card space-y-6">
      @csrf @method('PUT')
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
        <div>
          <h2 class="text-base font-extrabold text-natusi-navy">Editor 4 Tahap Program "Edukasi Dijamin Kerja"</h2>
          <p class="text-xs text-slate-500 mt-0.5">Tahapan 01 hingga 04 yang ditampilkan secara interaktif di halaman Edukasi website Natusi.</p>
        </div>
        <button type="submit" class="px-4 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold flex items-center gap-2 shadow-glow self-start">
          <i data-lucide="save" class="w-4 h-4"></i> Simpan Kurikulum
        </button>
      </div>

      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        @foreach($steps as $idx => $st)
          <div class="p-3.5 rounded-2xl {{ $idx === 0 ? 'bg-natusi-navy text-white' : 'bg-natusi-ice text-natusi-navy' }} border border-slate-200/70">
            <span class="text-xs font-extrabold {{ $idx === 0 ? 'text-blue-300' : 'text-natusi-royal' }}">{{ $st->step }}</span>
            <p class="text-xs font-bold mt-1 truncate">{{ $st->title }}</p>
            <p class="text-[10px] {{ $idx === 0 ? 'text-blue-200/75' : 'text-slate-500' }} mt-0.5">{{ $st->duration }}</p>
          </div>
        @endforeach
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach($steps as $idx => $st)
          <div class="p-5 rounded-2xl bg-natusi-ice/70 border border-slate-200/80 space-y-3">
            <input type="hidden" name="steps[{{ $idx }}][id]" value="{{ $st->id }}">
            <div class="flex items-center justify-between">
              <span class="px-3 py-1 rounded-xl bg-natusi-navy text-white text-xs font-extrabold">Tahap {{ $st->step }}</span>
              <input name="steps[{{ $idx }}][duration]" type="text" value="{{ $st->duration }}"
                     class="px-3 py-1 rounded-lg bg-white border border-slate-200 text-xs font-bold text-natusi-royal w-36 text-right outline-none focus:border-natusi-royal" />
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-600 mb-1">Judul Tahapan</label>
              <input name="steps[{{ $idx }}][title]" type="text" value="{{ $st->title }}"
                     class="w-full px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-sm font-bold text-natusi-navy outline-none focus:border-natusi-royal" />
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-600 mb-1">Deskripsi Materi & Target</label>
              <textarea name="steps[{{ $idx }}][description]" rows="3"
                        class="w-full px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs text-slate-700 leading-relaxed outline-none focus:border-natusi-royal">{{ $st->description }}</textarea>
            </div>
          </div>
        @endforeach
      </div>
    </form>
  @endif
</div>

<!-- Modal Tambah Pendaftar Manual -->
<div id="applicant-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-natusi-navy/60 backdrop-blur-xs">
  <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-xl overflow-hidden animate-fade-in">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
      <div>
        <h3 class="text-base font-extrabold text-natusi-navy">Tambah Pendaftar Magang & BootCamp</h3>
        <p class="text-xs text-slate-500 mt-0.5">Catat pelamar baru ke dalam antrean seleksi program Edukasi.</p>
      </div>
      <button type="button" onclick="closeElementModal('applicant-modal')" class="p-2 rounded-xl text-slate-400 hover:text-slate-700"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>
    <form action="{{ route('admin.education.applicants.store') }}" method="POST" class="p-6 space-y-4">
      @csrf
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Peserta</label>
          <input name="name" required type="text" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Asal Kampus / Sekolah</label>
          <input name="origin" required type="text" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal" />
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Program Pilihan</label>
          <select name="program" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal">
            <option>BootCamp Fullstack</option>
            <option>Magang Programmer</option>
            <option>Magang UI/UX Design</option>
            <option>Magang Jaringan & Cloud</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Tautan Portofolio / GitHub</label>
          <input name="portfolio_url" type="text" placeholder="github.com/username" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal" />
        </div>
      </div>
      <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
        <button type="button" onclick="closeElementModal('applicant-modal')" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-natusi-royal text-white text-xs font-bold shadow-glow">Simpan Pendaftar</button>
      </div>
    </form>
  </div>
</div>
@endsection
