@extends('admin.layouts.app')
@section('title', 'Tim & Struktur')

@section('content')
<div class="space-y-6 animate-fade-in">
  <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
    <div>
      <p class="text-xs font-bold uppercase tracking-wider text-natusi-royal">Pengelola Tim</p>
      <h1 class="text-2xl font-extrabold text-natusi-navy mt-1">Tim & Struktur Organisasi</h1>
      <p class="text-sm text-slate-500 mt-1">Kelola foto, nama, jabatan, dan status anggota yang tampil pada website.</p>
      <div class="flex items-center gap-2 mt-3">
        <span class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs font-bold text-slate-600">{{ $team->count() }} Anggota</span>
        <span class="px-3 py-1.5 rounded-lg bg-emerald-50 border border-emerald-100 text-xs font-bold text-emerald-700">{{ $team->where('is_active', true)->count() }} Aktif di website</span>
      </div>
    </div>
    <button type="button" onclick="openTeamForm()"
            class="px-4 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold inline-flex items-center gap-2 shadow-glow">
      <i data-lucide="user-plus" class="w-4 h-4"></i> Tambah anggota
    </button>
  </div>

  @if($team->isEmpty())
    <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
      <i data-lucide="users-round" class="w-10 h-10 mx-auto text-slate-300"></i>
      <h2 class="text-base font-bold text-slate-700 mt-3">Belum ada anggota tim</h2>
      <p class="text-sm text-slate-500 mt-1">Tambahkan profil tim agar dapat ditampilkan pada website.</p>
    </div>
  @else
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-5">
      @foreach($team as $member)
        <article class="group bg-white rounded-2xl border border-natusi-cardBorder shadow-card overflow-hidden hover:shadow-xl hover:-translate-y-0.5 transition-all {{ $member->is_active ? '' : 'opacity-75' }}">
          <div class="relative h-56 bg-gradient-to-br from-slate-100 to-blue-100 overflow-hidden">
            @if($member->image_path)
              <img src="{{ asset('storage/'.$member->image_path) }}" alt="{{ $member->name }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
            @else
              <div class="w-full h-full flex items-center justify-center">
                <i data-lucide="user-round" class="w-16 h-16 text-blue-200"></i>
              </div>
            @endif
            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-white/95 text-[10px] font-bold {{ $member->is_active ? 'text-emerald-700' : 'text-slate-500' }} shadow-sm">
              {{ $member->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
            <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-full bg-white/95 text-[10px] font-bold text-slate-600 shadow-sm">{{ $member->division }}</span>
          </div>
          <div class="p-4">
            <span class="inline-flex px-2.5 py-1 rounded-full bg-blue-50 text-natusi-royal text-[10px] font-bold">{{ $member->role }}</span>
            <h2 class="text-base font-extrabold text-natusi-navy mt-2">{{ $member->name }}</h2>
            @if($member->email)
              <p class="text-xs text-slate-500 mt-1.5 flex items-center gap-1.5 break-all">
                <i data-lucide="mail" class="w-3.5 h-3.5 text-slate-400 shrink-0"></i>{{ $member->email }}
              </p>
            @else
              <p class="text-xs text-slate-400 mt-1.5">Email belum diisi</p>
            @endif
            <div class="flex items-center gap-2 mt-4 pt-3 border-t border-slate-100">
              <button type="button" onclick='openTeamForm(@json($member))'
                      class="flex-1 px-3 py-2 rounded-lg bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-natusi-royal text-xs font-bold inline-flex items-center justify-center gap-1.5 transition">
                <i data-lucide="pencil" class="w-3.5 h-3.5"></i> Edit
              </button>
              <button type="button" data-delete-member data-delete-url="{{ route('admin.team.destroy', $member) }}" data-member-name="{{ $member->name }}"
                      class="px-3 py-2 rounded-lg bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white text-xs font-bold transition">
                Hapus
              </button>
            </div>
          </div>
        </article>
      @endforeach
    </div>
  @endif
</div>

<div id="team-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-natusi-navy/60 backdrop-blur-sm">
  <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-2xl max-h-[92vh] overflow-y-auto animate-fade-in">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70 sticky top-0 z-10">
      <div>
        <h2 id="tm-modal-title" class="text-base font-extrabold text-natusi-navy">Tambah anggota tim</h2>
        <p class="text-xs text-slate-500 mt-0.5">Foto dan informasi profil yang tampil di bagian Tim pada website.</p>
      </div>
      <button type="button" onclick="closeElementModal('team-modal')" class="p-2 rounded-xl text-slate-400 hover:text-slate-700" aria-label="Tutup">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form id="tm-form" method="POST" action="{{ route('admin.team.store') }}" enctype="multipart/form-data" class="p-6 space-y-5">
      @csrf
      <input id="tm-method" type="hidden" name="_method" value="POST">

      <div class="grid grid-cols-1 md:grid-cols-[180px_1fr] gap-5">
        <div>
          <label for="tm-image" class="block text-xs font-bold text-slate-700 mb-2">Foto profil</label>
          <div class="relative w-full h-44 rounded-2xl overflow-hidden border border-slate-200 bg-gradient-to-br from-slate-100 to-blue-100">
            <img id="tm-image-preview" alt="Pratinjau foto anggota" class="hidden absolute inset-0 w-full h-full object-cover">
            <div id="tm-image-placeholder" class="absolute inset-0 flex items-center justify-center">
              <i data-lucide="user-round" class="w-14 h-14 text-blue-200"></i>
            </div>
          </div>
          <input id="tm-image" type="file" name="image" accept="image/png,image/jpeg,image/webp"
                 class="mt-3 block w-full text-[11px] text-slate-600 file:mr-2 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-blue-50 file:text-natusi-royal file:font-bold">
          <p class="text-[10px] text-slate-400 mt-1.5">JPG, PNG, WEBP · Maks. 3 MB</p>
          <label id="tm-remove-image-label" class="hidden inline-flex items-center gap-2 mt-2 text-[11px] text-rose-700">
            <input id="tm-remove-image" type="checkbox" name="remove_image" value="1" class="rounded border-slate-300"> Hapus foto
          </label>
        </div>

        <div class="space-y-4">
          <div>
            <label for="tm-name" class="block text-xs font-bold text-slate-700 mb-1.5">Nama lengkap</label>
            <input id="tm-name" name="name" required maxlength="150" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none">
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="tm-role" class="block text-xs font-bold text-slate-700 mb-1.5">Jabatan</label>
              <input id="tm-role" name="role" required maxlength="120" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none">
            </div>
            <div>
              <label for="tm-div" class="block text-xs font-bold text-slate-700 mb-1.5">Divisi</label>
              <select id="tm-div" name="division" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none">
                @foreach(['Manajemen', 'Engineering', 'Desain Produk', 'Infrastruktur', 'Operasional & Bisnis'] as $division)
                  <option value="{{ $division }}">{{ $division }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div>
            <label for="tm-email" class="block text-xs font-bold text-slate-700 mb-1.5">Email kontak <span class="font-normal text-slate-400">(opsional)</span></label>
            <input id="tm-email" name="email" type="email" maxlength="150" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none">
            <p class="text-[11px] text-slate-400 mt-1">Saat ini hanya sebagai informasi internal di panel admin, belum terhubung ke fitur kirim email.</p>
          </div>
          <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700">
            <input id="tm-active" type="hidden" name="is_active" value="0">
            <input id="tm-active-checkbox" type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-natusi-royal focus:ring-natusi-royal">
            Tampilkan anggota ini di website
          </label>
        </div>
      </div>

      <div class="flex justify-end gap-2.5 pt-4 border-t border-slate-100">
        <button type="button" onclick="closeElementModal('team-modal')" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
        <button id="tm-submit-btn" type="submit" class="px-5 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold shadow-glow">Tambahkan anggota</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function setTeamImagePreview(src) {
    const image = document.getElementById('tm-image-preview');
    const placeholder = document.getElementById('tm-image-placeholder');
    image.src = src || '';
    image.classList.toggle('hidden', !src);
    placeholder.classList.toggle('hidden', !!src);
  }

  function openTeamForm(member = null) {
    const form = document.getElementById('tm-form');
    form.reset();
    document.getElementById('tm-image').value = '';
    document.getElementById('tm-remove-image').checked = false;

    if (member) {
      form.action = `{{ url('/admin/tim') }}/${member.id}`;
      document.getElementById('tm-method').value = 'PUT';
      document.getElementById('tm-modal-title').textContent = 'Edit anggota tim';
      document.getElementById('tm-submit-btn').textContent = 'Simpan perubahan';
      document.getElementById('tm-name').value = member.name || '';
      document.getElementById('tm-role').value = member.role || '';
      document.getElementById('tm-div').value = member.division || '';
      document.getElementById('tm-email').value = member.email || '';
      document.getElementById('tm-active-checkbox').checked = Boolean(member.is_active);
      setTeamImagePreview(member.image_path ? `{{ asset('storage') }}/${member.image_path}` : '');
      document.getElementById('tm-remove-image-label').classList.toggle('hidden', !member.image_path);
    } else {
      form.action = `{{ route('admin.team.store') }}`;
      document.getElementById('tm-method').value = 'POST';
      document.getElementById('tm-modal-title').textContent = 'Tambah anggota tim';
      document.getElementById('tm-submit-btn').textContent = 'Tambahkan anggota';
      document.getElementById('tm-active-checkbox').checked = true;
      document.getElementById('tm-remove-image-label').classList.add('hidden');
      setTeamImagePreview('');
    }

    openElementModal('team-modal');
  }

  document.getElementById('tm-image').addEventListener('change', (event) => {
    const file = event.target.files && event.target.files[0];
    if (file) setTeamImagePreview(URL.createObjectURL(file));
  });

  document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-delete-member]');
    if (button) openDeleteModal(button.dataset.deleteUrl, button.dataset.memberName);
  });
</script>
@endpush
