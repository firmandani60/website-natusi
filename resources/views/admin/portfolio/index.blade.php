@extends('admin.layouts.app')
@section('title', 'Portofolio & Klien')

@section('content')
<div class="space-y-6 animate-fade-in">
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-extrabold text-natusi-navy">Portofolio & Klien</h1>
      <p class="text-sm text-slate-500 mt-0.5">Kelola proyek unggulan dan daftar klien korporasi CV Natusi Solusindo.</p>
    </div>
    <button type="button" onclick="openPortfolioForm()"
            class="px-4 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold flex items-center gap-2 shadow-glow self-start sm:self-auto">
      <i data-lucide="plus" class="w-4 h-4"></i>
      Tambah Portofolio
    </button>
  </div>

  <!-- Filter & Switcher Grid/Tabel -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white p-3.5 rounded-2xl border border-natusi-cardBorder shadow-soft">
    <div class="flex flex-wrap gap-1.5">
      @foreach($categories as $cat)
        <a href="{{ route('admin.portfolio.index', ['category' => $cat, 'view' => $viewMode]) }}"
           class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all {{ $category === $cat ? 'bg-natusi-navy text-white shadow-xs' : 'bg-natusi-ice text-slate-600 hover:bg-blue-50 hover:text-natusi-royal' }}">
          {{ $cat }}
        </a>
      @endforeach
    </div>
    <div class="inline-flex p-1 rounded-xl bg-natusi-ice border border-slate-200/70 self-start sm:self-auto">
      <a href="{{ route('admin.portfolio.index', ['category' => $category, 'view' => 'grid']) }}"
         class="p-2 rounded-lg transition-colors {{ $viewMode === 'grid' ? 'bg-white text-natusi-royal shadow-xs' : 'text-slate-500' }}">
        <i data-lucide="layout-grid" class="w-4 h-4"></i>
      </a>
      <a href="{{ route('admin.portfolio.index', ['category' => $category, 'view' => 'table']) }}"
         class="p-2 rounded-lg transition-colors {{ $viewMode === 'table' ? 'bg-white text-natusi-royal shadow-xs' : 'text-slate-500' }}">
        <i data-lucide="table-2" class="w-4 h-4"></i>
      </a>
    </div>
  </div>

  @if($portfolios->isEmpty())
    <div class="bg-white rounded-2xl p-12 text-center border border-natusi-cardBorder">
      <i data-lucide="folder-open" class="w-10 h-10 text-slate-300 mx-auto mb-3"></i>
      <p class="text-sm font-bold text-natusi-navy">Belum ada portofolio di kategori "{{ $category }}"</p>
      <button type="button" onclick="openPortfolioForm()" class="mt-3 px-4 py-2 rounded-xl bg-natusi-royal text-white text-xs font-bold">Tambah Portofolio</button>
    </div>
  @elseif($viewMode === 'grid')
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
      @foreach($portfolios as $p)
        <div class="bg-white rounded-2xl border border-natusi-cardBorder shadow-card overflow-hidden flex flex-col justify-between group hover:shadow-xl transition-all">
          <div>
            <div class="h-32 bg-gradient-to-br {{ $p->accent }} p-5 flex flex-col justify-between relative overflow-hidden">
              <div class="absolute -right-4 -bottom-6 text-white/10 font-black text-7xl select-none">{{ strtoupper(substr($p->client, 0, 2)) }}</div>
              <div class="flex items-center justify-between relative z-10">
                <span class="px-2.5 py-1 rounded-lg bg-white/20 backdrop-blur-xs text-white text-[10px] font-bold uppercase tracking-wider">{{ $p->category }} • {{ $p->year }}</span>
                <form action="{{ route('admin.portfolio.toggle', $p) }}" method="POST">
                  @csrf @method('PATCH')
                  <button type="submit" class="px-2.5 py-1 rounded-full text-[10px] font-extrabold {{ $p->is_published ? 'bg-emerald-400/25 text-emerald-100 border border-emerald-300/40' : 'bg-slate-900/40 text-slate-200 border border-white/20' }}">
                    {{ $p->is_published ? '● Tayang' : '○ Draf' }}
                  </button>
                </form>
              </div>
              <h3 class="text-base font-extrabold text-white relative z-10 truncate">{{ $p->client }}</h3>
            </div>

            <div class="p-5">
              <h4 class="text-sm font-extrabold text-natusi-navy leading-snug">{{ $p->project_title }}</h4>
              <p class="text-xs text-slate-500 mt-2 leading-relaxed">{{ $p->summary }}</p>
              <div class="mt-4 flex flex-wrap gap-1.5">
                @foreach($p->tech_list as $t)
                  <span class="px-2.5 py-1 rounded-lg bg-natusi-ice text-natusi-navy text-[10px] font-bold">{{ $t }}</span>
                @endforeach
              </div>
            </div>
          </div>

          <div class="px-5 py-3.5 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between">
            <form action="{{ route('admin.portfolio.toggle', $p) }}" method="POST">
              @csrf @method('PATCH')
              <button type="submit" class="text-xs font-bold text-natusi-royal hover:underline">{{ $p->is_published ? 'Jadikan Draf' : 'Terbitkan' }}</button>
            </form>
            <div class="flex items-center gap-1.5">
              <button type="button" onclick='openPortfolioForm(@json($p))' class="p-2 rounded-lg bg-white border border-slate-200 hover:border-natusi-royal text-slate-600 hover:text-natusi-royal">
                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
              </button>
              <button type="button" onclick="openDeleteModal('{{ route('admin.portfolio.destroy', $p) }}', '{{ addslashes($p->client) }}')" class="p-2 rounded-lg bg-white border border-slate-200 hover:border-rose-500 text-slate-600 hover:text-rose-600">
                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
              </button>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @else
    <div class="bg-white rounded-2xl border border-natusi-cardBorder shadow-card overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100">
              <th class="px-6 py-3.5">Nama Klien</th>
              <th class="px-6 py-3.5">Judul Proyek</th>
              <th class="px-6 py-3.5">Kategori</th>
              <th class="px-6 py-3.5">Teknologi</th>
              <th class="px-6 py-3.5">Status</th>
              <th class="px-6 py-3.5 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @foreach($portfolios as $p)
              <tr class="hover:bg-blue-50/40">
                <td class="px-6 py-4 font-extrabold text-natusi-navy">{{ $p->client }}</td>
                <td class="px-6 py-4 text-slate-700 font-semibold">{{ $p->project_title }}</td>
                <td class="px-6 py-4"><span class="px-2.5 py-1 rounded-lg bg-blue-50 text-natusi-royal font-bold">{{ $p->category }}</span></td>
                <td class="px-6 py-4 text-slate-500">{{ $p->tech }}</td>
                <td class="px-6 py-4">
                  <form action="{{ route('admin.portfolio.toggle', $p) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="px-2.5 py-1 rounded-full font-bold {{ $p->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                      {{ $p->is_published ? 'Tayang' : 'Draf' }}
                    </button>
                  </form>
                </td>
                <td class="px-6 py-4 text-right whitespace-nowrap space-x-1">
                  <button type="button" onclick='openPortfolioForm(@json($p))' class="px-2.5 py-1.5 rounded-lg bg-natusi-ice text-natusi-navy font-bold hover:bg-natusi-royal hover:text-white">Edit</button>
                  <button type="button" onclick="openDeleteModal('{{ route('admin.portfolio.destroy', $p) }}', '{{ addslashes($p->client) }}')" class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-600 font-bold hover:bg-rose-600 hover:text-white">Hapus</button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @endif
</div>

<!-- Modal Tambah/Edit Portofolio -->
<div id="portfolio-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-natusi-navy/60 backdrop-blur-xs">
  <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-xl overflow-hidden animate-fade-in">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
      <div>
        <h3 id="pf-modal-title" class="text-base font-extrabold text-natusi-navy">Tambah Portofolio Baru</h3>
        <p class="text-xs text-slate-500 mt-0.5">Proyek akan ditampilkan pada halaman Portofolio & Klien Natusi.</p>
      </div>
      <button type="button" onclick="closeElementModal('portfolio-modal')" class="p-2 rounded-xl text-slate-400 hover:text-slate-700"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>
    <form id="pf-form" method="POST" action="{{ route('admin.portfolio.store') }}" class="p-6 space-y-4">
      @csrf
      <input id="pf-method" type="hidden" name="_method" value="POST">
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Klien / Instansi</label>
          <input id="pf-client" name="client" required type="text" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Proyek</label>
          <select id="pf-cat" name="category" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none">
            @foreach(['Software', 'Infrastruktur', 'Hardware', 'Konsultasi'] as $c)
              <option value="{{ $c }}">{{ $c }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Proyek</label>
        <input id="pf-title" name="project_title" required type="text" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none" />
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Teknologi / Perangkat</label>
          <input id="pf-tech" name="tech" required type="text" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Tahun</label>
          <input id="pf-year" name="year" required type="text" value="2026" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none" />
        </div>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Ringkasan Hasil Proyek</label>
        <textarea id="pf-summary" name="summary" required rows="3" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none"></textarea>
      </div>
      <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
        <button type="button" onclick="closeElementModal('portfolio-modal')" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
        <button id="pf-submit-btn" type="submit" class="px-5 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold shadow-glow">Simpan & Tayangkan</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function openPortfolioForm(pf = null) {
    const form = document.getElementById('pf-form');
    if (pf) {
      form.action = `{{ url('/admin/portofolio') }}/${pf.id}`;
      document.getElementById('pf-method').value = 'PUT';
      document.getElementById('pf-modal-title').textContent = 'Edit Portofolio Klien';
      document.getElementById('pf-submit-btn').textContent = 'Simpan Perubahan';
      document.getElementById('pf-client').value = pf.client;
      document.getElementById('pf-cat').value = pf.category;
      document.getElementById('pf-title').value = pf.project_title;
      document.getElementById('pf-tech').value = pf.tech;
      document.getElementById('pf-year').value = pf.year;
      document.getElementById('pf-summary').value = pf.summary;
    } else {
      form.action = `{{ route('admin.portfolio.store') }}`;
      document.getElementById('pf-method').value = 'POST';
      document.getElementById('pf-modal-title').textContent = 'Tambah Portofolio Baru';
      document.getElementById('pf-submit-btn').textContent = 'Simpan & Tayangkan';
      form.reset();
      document.getElementById('pf-year').value = '2026';
    }
    openElementModal('portfolio-modal');
  }

  @if(request('add'))
    document.addEventListener('DOMContentLoaded', () => openPortfolioForm());
  @endif
</script>
@endpush
