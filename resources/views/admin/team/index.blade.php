@extends('admin.layouts.app')
@section('title', 'Tim & Struktur')

@section('content')
<div class="space-y-6 animate-fade-in">
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-extrabold text-natusi-navy">Tim & Struktur Organisasi</h1>
      <p class="text-sm text-slate-500 mt-0.5">Kelola profil jajaran direksi, programmer, designer, dan engineer yang tampil di website.</p>
    </div>
    <button type="button" onclick="openTeamForm()"
            class="px-4 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold flex items-center gap-2 shadow-glow self-start sm:self-auto">
      <i data-lucide="user-plus" class="w-4 h-4"></i>
      Tambah Anggota Tim
    </button>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @foreach($team as $i => $m)
      <div class="bg-white rounded-3xl p-4 border border-natusi-cardBorder shadow-card hover:shadow-xl transition-all flex flex-col justify-between">
        <div>
          <div class="h-44 rounded-2xl {{ $i === 0 ? 'bg-gradient-to-br from-[#E8F0FE] to-[#DCE8FD]' : 'bg-[#EEF3FB]' }} flex items-center justify-center relative overflow-hidden mb-4 border border-blue-100/80">
            <span class="text-5xl font-black tracking-tight text-natusi-navy select-none">{{ $m->initials }}</span>
            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-white/90 text-[10px] font-bold {{ $m->is_active ? 'text-emerald-600' : 'text-slate-400' }} shadow-xs">
              {{ $m->is_active ? '● Aktif' : '○ Nonaktif' }}
            </span>
            <span class="absolute bottom-3 left-3 px-2.5 py-0.5 rounded-md bg-white/80 text-[10px] font-bold text-slate-500">{{ $m->division }}</span>
          </div>

          <div class="px-1">
            <span class="inline-block px-3 py-1 rounded-full bg-blue-50 text-natusi-royal text-[11px] font-bold">{{ $m->role }}</span>
            <h3 class="text-lg font-extrabold text-natusi-navy mt-2">{{ $m->name }}</h3>
            <p class="text-xs text-slate-500 mt-0.5 flex items-center gap-1.5">
              <i data-lucide="mail" class="w-3.5 h-3.5 text-slate-400"></i>
              {{ $m->email }}
            </p>
          </div>
        </div>

        <div class="flex items-center justify-end gap-2 mt-5 pt-3.5 border-t border-slate-100 px-1">
          <button type="button" onclick='openTeamForm(@json($m))'
                  class="px-3.5 py-2 rounded-xl bg-natusi-ice hover:bg-natusi-royal text-natusi-navy hover:text-white text-xs font-bold flex items-center gap-1.5 transition-colors">
            <i data-lucide="pencil" class="w-3.5 h-3.5"></i> Edit
          </button>
          <button type="button" onclick="openDeleteModal('{{ route('admin.team.destroy', $m) }}', '{{ addslashes($m->name) }}')"
                  class="px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white text-xs font-bold transition-colors">
            Hapus
          </button>
        </div>
      </div>
    @endforeach
  </div>
</div>

<!-- Modal Tambah/Edit Anggota Tim -->
<div id="team-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-natusi-navy/60 backdrop-blur-xs">
  <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-xl overflow-hidden animate-fade-in">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
      <div>
        <h3 id="tm-modal-title" class="text-base font-extrabold text-natusi-navy">Tambah Anggota Tim Baru</h3>
        <p class="text-xs text-slate-500 mt-0.5">Data anggota tim akan tampil otomatis pada halaman Tim di website.</p>
      </div>
      <button type="button" onclick="closeElementModal('team-modal')" class="p-2 rounded-xl text-slate-400 hover:text-slate-700"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>
    <form id="tm-form" method="POST" action="{{ route('admin.team.store') }}" class="p-6 space-y-4">
      @csrf
      <input id="tm-method" type="hidden" name="_method" value="POST">
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="sm:col-span-2">
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
          <input id="tm-name" name="name" required type="text" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Inisial Avatar</label>
          <input id="tm-init" name="initials" required maxlength="3" type="text" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm uppercase font-extrabold text-center focus:bg-white focus:border-natusi-royal outline-none" />
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Jabatan</label>
          <input id="tm-role" name="role" required type="text" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Divisi</label>
          <select id="tm-div" name="division" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none">
            @foreach(['Manajemen', 'Engineering', 'Desain Produk', 'Infrastruktur', 'Operasional & Bisnis'] as $d)
              <option value="{{ $d }}">{{ $d }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Perusahaan</label>
        <input id="tm-email" name="email" required type="email" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none" />
      </div>
      <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
        <button type="button" onclick="closeElementModal('team-modal')" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
        <button id="tm-submit-btn" type="submit" class="px-5 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold shadow-glow">Tambahkan Anggota</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function openTeamForm(m = null) {
    const form = document.getElementById('tm-form');
    if (m) {
      form.action = `{{ url('/admin/tim') }}/${m.id}`;
      document.getElementById('tm-method').value = 'PUT';
      document.getElementById('tm-modal-title').textContent = 'Edit Profil Anggota Tim';
      document.getElementById('tm-submit-btn').textContent = 'Simpan Perubahan';
      document.getElementById('tm-name').value = m.name;
      document.getElementById('tm-init').value = m.initials;
      document.getElementById('tm-role').value = m.role;
      document.getElementById('tm-div').value = m.division;
      document.getElementById('tm-email').value = m.email;
    } else {
      form.action = `{{ route('admin.team.store') }}`;
      document.getElementById('tm-method').value = 'POST';
      document.getElementById('tm-modal-title').textContent = 'Tambah Anggota Tim Baru';
      document.getElementById('tm-submit-btn').textContent = 'Tambahkan Anggota';
      form.reset();
    }
    openElementModal('team-modal');
  }
</script>
@endpush
