@extends('admin.layouts.app')
@section('title', 'Karier & Lowongan')

@section('content')
<div class="space-y-6 animate-fade-in">
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-extrabold text-natusi-navy">Karier & Lowongan Kerja</h1>
      <p class="text-sm text-slate-500 mt-0.5">Publikasikan posisi kerja penuh waktu maupun magang pada menu Karier website Natusi.</p>
    </div>
    <button type="button" onclick="openJobForm()"
            class="px-4 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold flex items-center gap-2 shadow-glow self-start sm:self-auto">
      <i data-lucide="plus" class="w-4 h-4"></i>
      Tambah Lowongan
    </button>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="bg-white rounded-2xl p-5 border border-natusi-cardBorder shadow-soft">
      <p class="text-xs font-semibold text-slate-500">Lowongan Dibuka</p>
      <p class="text-2xl font-extrabold text-natusi-navy mt-1">{{ $openCount }} Posisi</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-natusi-cardBorder shadow-soft">
      <p class="text-xs font-semibold text-slate-500">Total Pelamar Masuk</p>
      <p class="text-2xl font-extrabold text-natusi-royal mt-1">{{ $totalApplicants }} Kandidat</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-natusi-cardBorder shadow-soft">
      <p class="text-xs font-semibold text-slate-500">Status Halaman Karier</p>
      <p class="text-sm font-extrabold text-emerald-600 mt-2 flex items-center gap-1.5">
        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Aktif Menerima Lamaran
      </p>
    </div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    @foreach($jobs as $job)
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
            <form action="{{ route('admin.careers.toggle', $job) }}" method="POST">
              @csrf @method('PATCH')
              <button type="submit" class="w-11 h-6 rounded-full transition-colors relative {{ $job->is_open ? 'bg-emerald-500' : 'bg-slate-200' }}">
                <span class="absolute top-[2px] left-[2px] w-5 h-5 rounded-full bg-white transition-transform {{ $job->is_open ? 'translate-x-5' : '' }}"></span>
              </button>
            </form>
          </div>

          <div class="mt-4 space-y-2 text-xs text-slate-600">
            <p class="flex items-center gap-2"><i data-lucide="map-pin" class="w-4 h-4 text-slate-400"></i> {{ $job->location }}</p>
            <p class="flex items-center gap-2"><i data-lucide="calendar" class="w-4 h-4 text-slate-400"></i> Tenggat lamaran: <strong class="text-natusi-navy">{{ $job->deadline }}</strong></p>
            <p class="flex items-center gap-2"><i data-lucide="users" class="w-4 h-4 text-natusi-royal"></i> <strong class="text-natusi-royal">{{ $job->applicants_count }} pelamar</strong> telah mengirim CV</p>
          </div>
        </div>

        <div class="flex items-center justify-between pt-4 mt-5 border-t border-slate-100">
          <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $job->is_open ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
            {{ $job->is_open ? '● Lowongan Dibuka' : '○ Lowongan Ditutup' }}
          </span>
          <div class="flex items-center gap-1.5">
            <button type="button" onclick='openJobForm(@json($job))' class="px-3 py-1.5 rounded-xl bg-natusi-ice hover:bg-natusi-royal text-natusi-navy hover:text-white text-xs font-bold transition-colors">Edit</button>
            <button type="button" onclick="openDeleteModal('{{ route('admin.careers.destroy', $job) }}', '{{ addslashes($job->title) }}')" class="p-2 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white transition-colors">
              <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>

<!-- Modal Tambah/Edit Lowongan -->
<div id="job-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-natusi-navy/60 backdrop-blur-xs">
  <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-xl overflow-hidden animate-fade-in">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
      <div>
        <h3 id="jb-modal-title" class="text-base font-extrabold text-natusi-navy">Tambah Lowongan Baru</h3>
        <p class="text-xs text-slate-500 mt-0.5">Lowongan aktif akan muncul langsung pada menu Karier website.</p>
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
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Batas Lamaran</label>
          <input id="jb-dead" name="deadline" required type="text" value="30 Des 2026" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal" />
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
      document.getElementById('jb-dead').value = job.deadline;
    } else {
      form.action = `{{ route('admin.careers.store') }}`;
      document.getElementById('jb-method').value = 'POST';
      document.getElementById('jb-modal-title').textContent = 'Tambah Lowongan Baru';
      document.getElementById('jb-submit-btn').textContent = 'Terbitkan Lowongan';
      form.reset();
      document.getElementById('jb-dead').value = '30 Des 2026';
    }
    openElementModal('job-modal');
  }
</script>
@endpush
