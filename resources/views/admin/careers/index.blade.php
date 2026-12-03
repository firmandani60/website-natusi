@extends('admin.layouts.app')
@section('title', 'Karier & Lowongan')

@section('content')
<div class="space-y-6 animate-fade-in">
  <div class="space-y-4">
    <div>
      <h1 class="text-2xl font-extrabold text-natusi-navy">Karier & Lowongan Kerja</h1>
      <p class="text-sm text-slate-500 mt-0.5">Tanggal batas waktu dipilih lewat kalender. Lowongan otomatis tidak tampil setelah tanggalnya lewat; lamaran masuk dikelola di halaman ini.</p>
    </div>
    <div class="grid grid-cols-1 min-[480px]:grid-cols-2 gap-2 xl:flex xl:justify-end">
      <a href="{{ route('admin.careers.applications') }}"
         class="min-h-11 px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:border-natusi-royal text-natusi-navy text-xs font-bold flex items-center justify-center gap-2 shadow-soft whitespace-nowrap">
        <i data-lucide="inbox" class="w-4 h-4"></i>
        Lamaran Masuk ({{ $applicationCount }})
      </a>
      <button type="button" onclick="openJobForm()"
              class="min-h-11 px-4 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold flex items-center justify-center gap-2 shadow-glow whitespace-nowrap">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Tambah Lowongan
      </button>
    </div>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl p-5 border border-natusi-cardBorder shadow-soft">
      <p class="text-xs font-semibold text-slate-500">Lowongan Dibuka</p>
      <p class="text-2xl font-extrabold text-natusi-navy mt-1">{{ $openCount }} Posisi</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-natusi-cardBorder shadow-soft">
      <p class="text-xs font-semibold text-slate-500">Total Posisi Tersimpan</p>
      <p class="text-2xl font-extrabold text-natusi-royal mt-1">{{ $totalCount }} Posisi</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-natusi-cardBorder shadow-soft">
      <p class="text-xs font-semibold text-slate-500">Lamaran Masuk</p>
      <p class="text-2xl font-extrabold text-natusi-royal mt-1">{{ $applicationCount }} Lamaran</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-natusi-cardBorder shadow-soft">
      <p class="text-xs font-semibold text-slate-500">Status Publik</p>
      <p class="text-sm font-extrabold {{ $openCount > 0 ? 'text-emerald-600' : 'text-slate-500' }} mt-2 flex items-center gap-1.5">
        <span class="w-2.5 h-2.5 rounded-full {{ $openCount > 0 ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
        {{ $openCount > 0 ? 'Ada lowongan ditampilkan' : 'Belum ada lowongan ditampilkan' }}
      </p>
    </div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    @forelse($jobs as $job)
      @php
        $hasDeadline = (bool) $job->deadline_date;
        $isExpired = $hasDeadline && $job->deadline_date->lt(today());
        $canToggle = $hasDeadline && ! $isExpired;
        $isPublic = $job->is_open && $canToggle;
      @endphp
      <div class="bg-white rounded-2xl p-5 border border-natusi-cardBorder shadow-card flex flex-col justify-between">
        <div>
          <div class="flex items-start justify-between gap-3">
            <div>
              <div class="flex items-center gap-2 mb-1.5">
                <span class="px-2.5 py-0.5 rounded-lg bg-blue-50 text-natusi-royal text-[10px] font-extrabold">{{ $job->department }}</span>
                <span class="px-2.5 py-0.5 rounded-lg bg-natusi-ice text-slate-600 text-[10px] font-bold">{{ $job->type }}</span>
              </div>
              <h3 class="text-lg font-extrabold text-natusi-navy">{{ $job->title }}</h3>
            </div>
            @if($canToggle)
              <form action="{{ route('admin.careers.toggle', $job) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" aria-label="{{ $job->is_open ? 'Tutup' : 'Buka' }} lowongan {{ $job->title }}" class="w-11 h-6 rounded-full transition-colors relative {{ $job->is_open ? 'bg-emerald-500' : 'bg-slate-200' }}">
                  <span class="absolute top-[2px] left-[2px] w-5 h-5 rounded-full bg-white transition-transform {{ $job->is_open ? 'translate-x-5' : '' }}"></span>
                </button>
              </form>
            @else
              <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-500 text-[10px] font-bold">
                {{ $isExpired ? 'Kedaluwarsa' : 'Atur tanggal' }}
              </span>
            @endif
          </div>

          <div class="mt-4 space-y-2 text-xs text-slate-600">
            <p class="flex items-center gap-2"><i data-lucide="map-pin" class="w-4 h-4 text-slate-400"></i> {{ $job->location }}</p>
            <p class="flex items-center gap-2"><i data-lucide="calendar" class="w-4 h-4 text-slate-400"></i> Batas waktu: <strong class="text-natusi-navy">{{ $job->deadline_date?->format('d/m/Y') ?? 'Belum diatur' }}</strong></p>
            <p class="flex items-center gap-2"><i data-lucide="users" class="w-4 h-4 text-slate-400"></i> {{ $job->applications_count }} lamaran masuk</p>
          </div>
        </div>

        <div class="flex items-center justify-between pt-4 mt-5 border-t border-slate-100">
          <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $isPublic ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
            @if($isExpired)
              ⌛ Kedaluwarsa
            @elseif(!$hasDeadline)
              ○ Tanggal belum diatur
            @else
              {{ $job->is_open ? '● Lowongan Dibuka' : '○ Lowongan Ditutup' }}
            @endif
          </span>
          <div class="flex items-center gap-1.5">
            <button type="button" onclick='openJobForm(@json($job))' class="px-3 py-1.5 rounded-xl bg-natusi-ice hover:bg-natusi-royal text-natusi-navy hover:text-white text-xs font-bold transition-colors">Edit</button>
            <button type="button" onclick="openDeleteModal('{{ route('admin.careers.destroy', $job) }}', '{{ addslashes($job->title) }}')" class="p-2 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white transition-colors">
              <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>
    @empty
      <div class="md:col-span-2 rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
        <i data-lucide="briefcase-business" class="w-9 h-9 mx-auto text-slate-300"></i>
        <h3 class="mt-3 text-sm font-bold text-slate-700">Belum ada lowongan riil</h3>
        <p class="mt-1 text-xs text-slate-500">Tambahkan posisi berdasarkan kebutuhan rekrutmen aktual. Posisi yang dibuka akan tampil di landing page.</p>
      </div>
    @endforelse
  </div>
</div>

<!-- Modal Tambah/Edit Lowongan -->
<div id="job-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-natusi-navy/60 backdrop-blur-xs">
  <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-xl overflow-hidden animate-fade-in">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
      <div>
        <h3 id="jb-modal-title" class="text-base font-extrabold text-natusi-navy">Tambah Lowongan Baru</h3>
        <p class="text-xs text-slate-500 mt-0.5">Pilih batas waktu lowongan; posisi akan otomatis kedaluwarsa setelah tanggal tersebut.</p>
      </div>
      <button type="button" onclick="closeElementModal('job-modal')" class="p-2 rounded-xl text-slate-400 hover:text-slate-700"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>
    <form id="jb-form" method="POST" action="{{ route('admin.careers.store') }}" class="p-6 space-y-4">
      @csrf
      <input id="jb-method" type="hidden" name="_method" value="POST">
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Posisi</label>
        <input id="jb-title" name="title" required type="text" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal" />
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Departemen</label>
          <input id="jb-dept" name="department" required type="text" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Tipe Kontrak</label>
          <select id="jb-type" name="type" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal">
            @foreach(['Full-time', 'Magang (6 Bulan)', 'Kontrak Proyek', 'Part-time'] as $t)
              <option value="{{ $t }}">{{ $t }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Lokasi Kerja</label>
          <input id="jb-loc" name="location" required type="text" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Batas Waktu Lamaran</label>
          <input id="jb-dead" name="deadline_date" required type="date" min="{{ today()->toDateString() }}" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal" />
        </div>
      </div>
      <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
        <button type="button" onclick="closeElementModal('job-modal')" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
        <button id="jb-submit-btn" type="submit" class="px-5 py-2.5 rounded-xl bg-natusi-royal text-white text-xs font-bold shadow-glow">Terbitkan Lowongan</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function openJobForm(job = null) {
    const form = document.getElementById('jb-form');
    if (job) {
      form.action = `{{ url('/admin/karier') }}/${job.id}`;
      document.getElementById('jb-method').value = 'PUT';
      document.getElementById('jb-modal-title').textContent = 'Edit Lowongan Karier';
      document.getElementById('jb-submit-btn').textContent = 'Simpan Perubahan';
      document.getElementById('jb-title').value = job.title;
      document.getElementById('jb-dept').value = job.department;
      document.getElementById('jb-type').value = job.type;
      document.getElementById('jb-loc').value = job.location;
      document.getElementById('jb-dead').value = job.deadline_date ? job.deadline_date.substring(0, 10) : '';
    } else {
      form.action = `{{ route('admin.careers.store') }}`;
      document.getElementById('jb-method').value = 'POST';
      document.getElementById('jb-modal-title').textContent = 'Tambah Lowongan Baru';
      document.getElementById('jb-submit-btn').textContent = 'Terbitkan Lowongan';
      form.reset();
      document.getElementById('jb-dead').value = '';
    }
    openElementModal('job-modal');
  }
</script>
@endpush
