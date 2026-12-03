@extends('admin.layouts.app')
@section('title', 'Layanan IT')

@section('content')
<div class="space-y-6 animate-fade-in">
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-extrabold text-natusi-navy">Manajemen Layanan IT</h1>
      <p class="text-sm text-slate-500 mt-0.5">Kelola kartu layanan yang ditampilkan sebagai grid responsif pada landing page.</p>
    </div>
    <button type="button" onclick="openServiceForm()"
            class="px-4 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold flex items-center gap-2 shadow-glow self-start sm:self-auto transition-all">
      <i data-lucide="plus" class="w-4 h-4"></i>
      Tambah Layanan Baru
    </button>
  </div>

  <div class="bg-natusi-navy text-white rounded-2xl p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-card">
    <div class="flex items-center gap-3.5">
      <div class="w-11 h-11 rounded-xl bg-natusi-royal flex items-center justify-center shrink-0">
        <i data-lucide="layers" class="w-5 h-5 text-white"></i>
      </div>
      <div>
        <p class="text-sm font-extrabold">{{ $activeCount }} dari {{ $services->count() }} Kategori Layanan Aktif Ditampilkan</p>
        <p class="text-xs text-blue-200/80 mt-0.5">Nonaktifkan toggle jika suatu kategori layanan sedang tidak menerima proyek baru.</p>
      </div>
    </div>
    <span class="px-3 py-1.5 rounded-xl bg-white/10 border border-white/15 text-xs font-bold text-blue-100">Grid responsif · 1–3 kolom</span>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    @foreach($services as $s)
      <div class="bg-white rounded-2xl p-6 border {{ $s->is_active ? 'border-natusi-cardBorder' : 'border-slate-200 opacity-75' }} shadow-card flex flex-col justify-between transition-all hover:shadow-lg">
        <div>
          <div class="flex items-start justify-between gap-3 mb-4">
            <div class="flex items-center gap-3">
              <div class="w-12 h-12 rounded-2xl {{ $s->is_active ? 'bg-gradient-to-br from-natusi-royal to-blue-700 text-white shadow-md' : 'bg-slate-200 text-slate-500' }} flex items-center justify-center shrink-0">
                <i data-lucide="{{ $s->icon }}" class="w-5 h-5"></i>
              </div>
              <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-blue-50 text-natusi-royal border border-blue-200/70 text-[10px] font-extrabold tracking-wider uppercase">{{ $s->category }}</span>
                <h3 class="text-lg font-extrabold text-natusi-navy mt-1">{{ $s->title }}</h3>
              </div>
            </div>

            <form action="{{ route('admin.services.toggle', $s) }}" method="POST">
              @csrf
              @method('PATCH')
              <button type="submit" title="Toggle tampil di website"
                      class="w-11 h-6 rounded-full transition-colors relative {{ $s->is_active ? 'bg-natusi-royal' : 'bg-slate-200' }}">
                <span class="absolute top-[2px] left-[2px] w-5 h-5 rounded-full bg-white transition-transform {{ $s->is_active ? 'translate-x-5' : '' }}"></span>
              </button>
            </form>
          </div>

          <p class="text-xs text-slate-600 leading-relaxed mb-4">{{ $s->description }}</p>

          <div class="bg-natusi-ice rounded-xl p-4 space-y-2 border border-slate-200/60">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">Daftar Cakupan Layanan ({{ count($s->items ?? []) }})</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
              @foreach($s->items ?? [] as $item)
                <div class="flex items-center gap-2 text-xs font-semibold text-natusi-navy">
                  <i data-lucide="check-circle-2" class="w-4 h-4 text-natusi-royal shrink-0"></i>
                  <span>{{ $item }}</span>
                </div>
              @endforeach
            </div>
          </div>
        </div>

        <div class="flex items-center justify-between pt-4 mt-5 border-t border-slate-100">
          <span class="text-xs font-bold {{ $s->is_active ? 'text-emerald-600' : 'text-slate-400' }} flex items-center gap-1.5">
            <span class="w-2 h-2 rounded-full {{ $s->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
            {{ $s->is_active ? 'Tampil di Website' : 'Disembunyikan' }}
          </span>
          <div class="flex items-center gap-2">
            <button type="button" onclick='openServiceForm(@json($s))'
                    class="px-3.5 py-2 rounded-xl bg-natusi-ice hover:bg-natusi-royal text-natusi-navy hover:text-white text-xs font-bold flex items-center gap-1.5 transition-colors">
              <i data-lucide="pencil" class="w-3.5 h-3.5"></i> Edit
            </button>
            <button type="button" onclick="openDeleteModal('{{ route('admin.services.destroy', $s) }}', '{{ addslashes($s->title) }}')"
                    class="p-2 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white transition-colors">
              <i data-lucide="trash-2" class="w-4 h-4"></i>
            </button>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>

<!-- Modal Tambah / Edit Layanan -->
<div id="service-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-natusi-navy/60 backdrop-blur-xs">
  <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-xl overflow-hidden animate-fade-in">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
      <div>
        <h3 id="svc-modal-title" class="text-base font-extrabold text-natusi-navy">Tambah Layanan IT Baru</h3>
        <p class="text-xs text-slate-500 mt-0.5">Perubahan langsung muncul pada katalog layanan website Natusi.</p>
      </div>
      <button type="button" onclick="closeElementModal('service-modal')" class="p-2 rounded-xl text-slate-400 hover:text-slate-700"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>
    <form id="svc-form" method="POST" action="{{ route('admin.services.store') }}" class="p-6 space-y-4">
      @csrf
      <input id="svc-method" type="hidden" name="_method" value="POST">
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Layanan</label>
          <input id="svc-title" name="title" required type="text" placeholder="Mis. Cloud & DevOps"
                 class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Layanan (English)</label>
          <input id="svc-title-en" name="title_en" type="text" placeholder="e.g. Cloud & DevOps"
                 class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Label Kategori (Badge)</label>
          <input id="svc-cat" name="category" required type="text" placeholder="Mis. CLOUD"
                 class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm uppercase focus:bg-white focus:border-natusi-royal outline-none" />
        </div>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Ikon Layanan (Lucide)</label>
        <select id="svc-icon" name="icon" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none">
          @foreach(['code-2', 'server', 'headphones', 'cpu', 'cloud', 'shield', 'smartphone', 'database'] as $ic)
            <option value="{{ $ic }}">{{ $ic }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Singkat</label>
        <textarea id="svc-desc" name="description" required rows="2" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none"></textarea>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Singkat (English)</label>
        <textarea id="svc-desc-en" name="description_en" rows="2" placeholder="Short English description"
                  class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none"></textarea>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Daftar Sub-Layanan (pisahkan dengan koma)</label>
        <input id="svc-items" name="items_csv" required type="text" placeholder="Website, Aplikasi Mobile, Sistem ERP, Aplikasi Custom"
               class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none" />
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Daftar Sub-Layanan (English, pisahkan dengan koma)</label>
        <input id="svc-items-en" name="items_en_csv" type="text" placeholder="Website, Mobile App, ERP System, Custom Application"
               class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none" />
      </div>
      <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
        <button type="button" onclick="closeElementModal('service-modal')" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
        <button id="svc-submit-btn" type="submit" class="px-5 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold shadow-glow">Tambahkan Layanan</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function openServiceForm(svc = null) {
    const form = document.getElementById('svc-form');
    if (svc) {
      form.action = `{{ url('/admin/layanan-it') }}/${svc.id}`;
      document.getElementById('svc-method').value = 'PUT';
      document.getElementById('svc-modal-title').textContent = 'Edit Layanan IT';
      document.getElementById('svc-submit-btn').textContent = 'Simpan Perubahan';
      document.getElementById('svc-title').value = svc.title;
      document.getElementById('svc-title-en').value = svc.title_en || '';
      document.getElementById('svc-cat').value = svc.category;
      document.getElementById('svc-icon').value = svc.icon;
      document.getElementById('svc-desc').value = svc.description;
      document.getElementById('svc-desc-en').value = svc.description_en || '';
      document.getElementById('svc-items').value = (svc.items || []).join(', ');
      document.getElementById('svc-items-en').value = (svc.items_en || []).join(', ');
    } else {
      form.action = `{{ route('admin.services.store') }}`;
      document.getElementById('svc-method').value = 'POST';
      document.getElementById('svc-modal-title').textContent = 'Tambah Layanan IT Baru';
      document.getElementById('svc-submit-btn').textContent = 'Tambahkan Layanan';
      form.reset();
    }
    openElementModal('service-modal');
  }
</script>
@endpush
