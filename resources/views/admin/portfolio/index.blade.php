@extends('admin.layouts.app')
@section('title', 'Portofolio & Klien')

@section('content')
<div class="space-y-6 animate-fade-in">
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-extrabold text-natusi-navy">Portofolio & Klien</h1>
      <p class="text-sm text-slate-500 mt-0.5">Kelola sampul, detail pengerjaan, teknologi, dan informasi klien untuk studi kasus.</p>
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
        <div class="bg-white rounded-2xl border border-natusi-cardBorder shadow-card overflow-hidden flex flex-col group hover:-translate-y-1 hover:shadow-xl transition-all">
          <div>
            <div class="relative h-48 bg-gradient-to-br {{ $p->accent }} overflow-hidden">
              @if($p->cover_image_path)
                <img src="{{ asset('storage/'.$p->cover_image_path) }}" alt="Sampul {{ $p->project_title }}" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-950/10 to-slate-950/20"></div>
              @else
                <div class="absolute inset-0 flex items-center justify-center">
                  <i data-lucide="image" class="w-12 h-12 text-white/70"></i>
                </div>
              @endif
              <div class="absolute inset-x-4 top-4 flex items-center justify-between gap-2">
                <span class="px-2.5 py-1 rounded-full bg-white/90 text-slate-800 text-[10px] font-bold">{{ $p->category }} · {{ $p->year }}</span>
                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold {{ $p->is_published ? 'bg-emerald-400/90 text-emerald-950' : 'bg-slate-950/65 text-white' }}">
                  {{ $p->is_published ? 'Tayang' : 'Draf' }}
                </span>
              </div>
              <div class="absolute bottom-4 left-4 right-4">
                <p class="text-[11px] font-semibold text-white/80">{{ $p->client }}</p>
                <h3 class="mt-1 text-base font-extrabold text-white truncate">{{ $p->project_title }}</h3>
              </div>
            </div>

            <div class="p-5">
              <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">{{ $p->summary }}</p>
              @if($p->project_details)
                <p class="mt-2 text-[11px] text-slate-400 line-clamp-2">{{ $p->project_details }}</p>
              @endif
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
              <button type="submit" class="text-xs font-bold {{ $p->is_published ? 'text-amber-700' : 'text-emerald-700' }} hover:underline">
                {{ $p->is_published ? 'Jadikan Draf' : 'Terbitkan' }}
              </button>
            </form>
            <div class="flex items-center gap-1.5">
              @if($p->is_published)
                <a href="{{ route('portfolio.show', $p) }}" target="_blank" rel="noopener" title="Pratinjau studi kasus"
                   class="p-2 rounded-lg bg-white border border-slate-200 hover:border-blue-400 text-slate-600 hover:text-blue-700">
                  <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                </a>
              @endif
              <button type="button" onclick='openPortfolioForm(@json($p))' class="px-3 py-2 rounded-lg bg-white border border-slate-200 hover:border-natusi-royal text-slate-600 hover:text-natusi-royal text-xs font-bold inline-flex items-center gap-1.5">
                <i data-lucide="pencil" class="w-3.5 h-3.5"></i> Edit
              </button>
              <button type="button" onclick="openDeleteModal('{{ route('admin.portfolio.destroy', $p) }}', '{{ addslashes($p->project_title) }}')" class="p-2 rounded-lg bg-white border border-slate-200 hover:border-rose-500 text-slate-600 hover:text-rose-600">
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
                <th class="px-6 py-3.5">Sampul</th>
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
                <td class="px-6 py-4">
                  @if($p->cover_image_path)
                    <img src="{{ asset('storage/'.$p->cover_image_path) }}" alt="Sampul {{ $p->project_title }}" class="w-16 h-11 rounded-lg object-cover border border-slate-200">
                  @else
                    <span class="w-16 h-11 rounded-lg bg-slate-100 text-slate-400 flex items-center justify-center"><i data-lucide="image" class="w-4 h-4"></i></span>
                  @endif
                </td>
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
                  @if($p->is_published)
                    <a href="{{ route('portfolio.show', $p) }}" target="_blank" rel="noopener" class="px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 font-bold hover:bg-blue-100">Lihat</a>
                  @endif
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
  <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-3xl max-h-[92vh] overflow-y-auto animate-fade-in">
    <div class="sticky top-0 z-10 px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-4 bg-white/95 backdrop-blur">
      <div>
        <h3 id="pf-modal-title" class="text-base font-extrabold text-natusi-navy">Tambah Portofolio Baru</h3>
        <p class="text-xs text-slate-500 mt-0.5">Lengkapi sampul dan studi kasus agar pengunjung memahami proses pengerjaannya.</p>
      </div>
      <button type="button" onclick="closeElementModal('portfolio-modal')" class="p-2 rounded-xl text-slate-400 hover:text-slate-700"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>
    <form id="pf-form" method="POST" action="{{ route('admin.portfolio.store') }}" enctype="multipart/form-data" class="p-6 space-y-6">
      @csrf
      <input id="pf-method" type="hidden" name="_method" value="POST">
      <section class="space-y-4">
        <div class="flex items-center gap-2 border-b border-slate-100 pb-2">
          <i data-lucide="briefcase-business" class="w-4 h-4 text-natusi-royal"></i>
          <h4 class="text-xs font-extrabold uppercase tracking-wide text-natusi-navy">Identitas proyek</h4>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label for="pf-client" class="block text-xs font-bold text-slate-700 mb-1.5">Nama klien / instansi</label>
            <input id="pf-client" name="client" required maxlength="150" type="text" placeholder="Nama yang boleh dipublikasikan"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none">
          </div>
          <div>
            <label for="pf-cat" class="block text-xs font-bold text-slate-700 mb-1.5">Kategori proyek</label>
            <select id="pf-cat" name="category" required class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none">
              @foreach(['Software', 'Infrastruktur', 'Hardware', 'Konsultasi'] as $c)
                <option value="{{ $c }}">{{ $c }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label for="pf-title" class="block text-xs font-bold text-slate-700 mb-1.5">Judul proyek</label>
            <input id="pf-title" name="project_title" required maxlength="255" type="text" placeholder="Contoh: Sistem Informasi Akademik"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none">
          </div>
          <div>
            <label for="pf-tech" class="block text-xs font-bold text-slate-700 mb-1.5">Teknologi / perangkat</label>
            <input id="pf-tech" name="tech" required maxlength="255" type="text" placeholder="Laravel, MySQL, Cloud"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none">
          </div>
          <div>
            <label for="pf-year" class="block text-xs font-bold text-slate-700 mb-1.5">Tahun pengerjaan</label>
            <input id="pf-year" name="year" required maxlength="10" type="text" value="2026"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none">
          </div>
        </div>
      </section>

      <section class="space-y-4">
        <div class="flex items-center gap-2 border-b border-slate-100 pb-2">
          <i data-lucide="image" class="w-4 h-4 text-natusi-royal"></i>
          <h4 class="text-xs font-extrabold uppercase tracking-wide text-natusi-navy">Sampul portofolio</h4>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-start">
          <div class="relative aspect-[16/10] rounded-xl overflow-hidden border border-slate-200 bg-gradient-to-br from-blue-100 to-indigo-100">
            <img id="pf-cover-preview" src="" alt="Pratinjau sampul portofolio" class="hidden absolute inset-0 w-full h-full object-cover">
            <div id="pf-cover-placeholder" class="absolute inset-0 flex flex-col items-center justify-center text-slate-400">
              <i data-lucide="image-plus" class="w-8 h-8 mb-2"></i>
              <span class="text-xs font-semibold">Pratinjau sampul</span>
            </div>
          </div>
          <div class="space-y-3">
            <label for="pf-cover-image" class="block text-xs font-bold text-slate-700">Unggah gambar sampul</label>
            <input id="pf-cover-image" name="cover_image" type="file" accept="image/png,image/jpeg,image/webp"
                   class="block w-full text-xs text-slate-600 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-blue-50 file:text-natusi-royal file:font-bold">
            <p class="text-[11px] leading-relaxed text-slate-500">Format JPG, PNG, atau WEBP. Maksimal 5 MB. Gambar ini tampil di kartu landing page dan halaman studi kasus.</p>
            <label id="pf-remove-cover-wrap" class="hidden items-center gap-2 text-xs font-semibold text-rose-700">
              <input id="pf-remove-cover" type="checkbox" name="remove_cover_image" value="1" class="rounded border-slate-300">
              Hapus sampul saat disimpan
            </label>
          </div>
        </div>
      </section>

      <section class="space-y-4">
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-2">
          <div class="flex items-center gap-2">
            <i data-lucide="images" class="w-4 h-4 text-natusi-royal"></i>
            <h4 class="text-xs font-extrabold uppercase tracking-wide text-natusi-navy">Galeri sampel proyek</h4>
          </div>
          <span id="pf-sample-count" aria-live="polite" class="rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold text-blue-700">0 / 8 gambar</span>
        </div>
        <div id="pf-sample-preview" class="grid grid-cols-2 sm:grid-cols-4 gap-3"></div>
        <label for="pf-sample-images" class="block text-xs font-bold text-slate-700">Pilih satu atau beberapa gambar sekaligus</label>
        <input id="pf-sample-images" name="sample_images[]" type="file" accept="image/png,image/jpeg,image/webp" multiple
               class="block w-full rounded-xl border border-dashed border-blue-200 bg-blue-50/50 p-3 text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-white file:px-3 file:py-2 file:font-bold file:text-natusi-royal">
        <label id="pf-remove-samples-wrap" class="hidden items-center gap-2 text-xs font-semibold text-rose-700">
          <input id="pf-remove-samples" type="checkbox" name="remove_sample_images" value="1" class="rounded border-slate-300">
          Ganti sampel lama dengan gambar yang dipilih
        </label>
        <p class="text-[11px] leading-relaxed text-slate-500">Pilih hingga 8 gambar JPG, PNG, atau WEBP (maks. 3 MB per gambar). Gambar baru otomatis ditambahkan; centang opsi di atas untuk mengganti semua sampel lama.</p>
      </section>

      <section class="space-y-4">
        <div class="flex items-center gap-2 border-b border-slate-100 pb-2">
          <i data-lucide="notebook-tabs" class="w-4 h-4 text-natusi-royal"></i>
          <h4 class="text-xs font-extrabold uppercase tracking-wide text-natusi-navy">Studi kasus</h4>
        </div>
        <div>
          <label for="pf-summary" class="block text-xs font-bold text-slate-700 mb-1.5">Ringkasan untuk kartu portofolio</label>
          <textarea id="pf-summary" name="summary" required rows="2" placeholder="Jelaskan hasil proyek secara singkat."
                    class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none"></textarea>
        </div>
        <div>
          <label for="pf-details" class="block text-xs font-bold text-slate-700 mb-1.5">Detail pengerjaan <span class="text-rose-600">*</span></label>
          <textarea id="pf-details" name="project_details" required rows="5" placeholder="Ceritakan kebutuhan klien, rancangan, alur pengerjaan, dan cakupan proyek."
                    class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm leading-relaxed focus:bg-white focus:border-natusi-royal outline-none"></textarea>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label for="pf-challenge" class="block text-xs font-bold text-slate-700 mb-1.5">Tantangan / kebutuhan</label>
            <textarea id="pf-challenge" name="challenge" rows="3" placeholder="Masalah atau kebutuhan yang perlu diselesaikan."
                      class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none"></textarea>
          </div>
          <div>
            <label for="pf-solution" class="block text-xs font-bold text-slate-700 mb-1.5">Solusi dan pendekatan desain</label>
            <textarea id="pf-solution" name="solution" rows="3" placeholder="Pendekatan solusi, desain, dan pertimbangan teknis."
                      class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none"></textarea>
          </div>
          <div>
            <label for="pf-complexity" class="block text-xs font-bold text-slate-700 mb-1.5">Kompleksitas teknis</label>
            <textarea id="pf-complexity" name="complexity" rows="3" placeholder="Integrasi, skala, keamanan, atau tantangan teknis lain."
                      class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none"></textarea>
          </div>
          <div>
            <label for="pf-outcome" class="block text-xs font-bold text-slate-700 mb-1.5">Hasil proyek</label>
            <textarea id="pf-outcome" name="outcome" rows="3" placeholder="Hasil yang sudah disetujui untuk dipublikasikan."
                      class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none"></textarea>
          </div>
        </div>
      </section>

      <div class="sticky bottom-0 flex justify-end gap-2.5 pt-4 border-t border-slate-100 bg-white">
        <button type="button" onclick="closeElementModal('portfolio-modal')" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
        <button id="pf-submit-btn" type="submit" class="px-5 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold shadow-glow">Simpan & Tayangkan</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  const portfolioStorageUrl = @json(asset('storage'));
  const coverInput = document.getElementById('pf-cover-image');
  const coverPreview = document.getElementById('pf-cover-preview');
  const coverPlaceholder = document.getElementById('pf-cover-placeholder');
  const removeCoverWrap = document.getElementById('pf-remove-cover-wrap');
  const removeCoverCheckbox = document.getElementById('pf-remove-cover');
  const sampleImagesInput = document.getElementById('pf-sample-images');
  const samplePreview = document.getElementById('pf-sample-preview');
  const removeSamplesWrap = document.getElementById('pf-remove-samples-wrap');
  const removeSamplesCheckbox = document.getElementById('pf-remove-samples');
  const sampleCount = document.getElementById('pf-sample-count');
  let coverObjectUrl = null;
  let currentCoverUrl = null;
  let existingSampleCount = 0;

  function updateSampleCount() {
    const selectedCount = sampleImagesInput.files.length;
    const totalCount = removeSamplesCheckbox.checked ? selectedCount : existingSampleCount + selectedCount;
    sampleCount.textContent = `${totalCount} / 8 gambar`;
    sampleCount.classList.toggle('bg-rose-50', totalCount > 8);
    sampleCount.classList.toggle('text-rose-700', totalCount > 8);
    sampleCount.classList.toggle('bg-blue-50', totalCount <= 8);
    sampleCount.classList.toggle('text-blue-700', totalCount <= 8);
  }

  function setCoverPreview(source) {
    if (coverObjectUrl && coverObjectUrl !== source) {
      URL.revokeObjectURL(coverObjectUrl);
    }
    coverObjectUrl = source && source.startsWith('blob:') ? source : null;

    if (source) {
      coverPreview.src = source;
      coverPreview.classList.remove('hidden');
      coverPlaceholder.classList.add('hidden');
    } else {
      coverPreview.src = '';
      coverPreview.classList.add('hidden');
      coverPlaceholder.classList.remove('hidden');
    }
  }

  coverInput.addEventListener('change', () => {
    const file = coverInput.files[0];
    if (file) {
      removeCoverCheckbox.checked = false;
      setCoverPreview(URL.createObjectURL(file));
    }
  });

  removeCoverCheckbox.addEventListener('change', () => {
    if (removeCoverCheckbox.checked) {
      coverInput.value = '';
      setCoverPreview(null);
    } else if (currentCoverUrl) {
      setCoverPreview(currentCoverUrl);
    }
  });

  sampleImagesInput.addEventListener('change', () => {
    samplePreview.querySelectorAll('[data-new-sample]').forEach((image) => image.remove());
    [...sampleImagesInput.files].forEach((file) => {
      const image = document.createElement('img');
      image.src = URL.createObjectURL(file);
      image.alt = 'Pratinjau sampel proyek';
      image.className = 'aspect-video w-full rounded-lg border border-slate-200 object-cover';
      image.dataset.newSample = 'true';
      samplePreview.appendChild(image);
    });
    updateSampleCount();
  });

  removeSamplesCheckbox.addEventListener('change', () => {
    samplePreview.querySelectorAll('[data-existing-sample]').forEach((image) => {
      image.classList.toggle('opacity-30', removeSamplesCheckbox.checked);
      image.classList.toggle('grayscale', removeSamplesCheckbox.checked);
    });
    updateSampleCount();
  });

  function openPortfolioForm(pf = null) {
    const form = document.getElementById('pf-form');
    form.reset();
    coverInput.value = '';
    currentCoverUrl = null;
    removeCoverCheckbox.checked = false;
    sampleImagesInput.value = '';
    removeSamplesCheckbox.checked = false;
    samplePreview.replaceChildren();
    existingSampleCount = 0;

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
      document.getElementById('pf-details').value = pf.project_details || '';
      document.getElementById('pf-challenge').value = pf.challenge || '';
      document.getElementById('pf-solution').value = pf.solution || '';
      document.getElementById('pf-complexity').value = pf.complexity || '';
      document.getElementById('pf-outcome').value = pf.outcome || '';
      coverInput.required = !pf.cover_image_path;
      removeCoverWrap.classList.toggle('hidden', !pf.cover_image_path);
      removeCoverWrap.classList.toggle('flex', Boolean(pf.cover_image_path));
      currentCoverUrl = pf.cover_image_path
        ? `${portfolioStorageUrl}/${pf.cover_image_path.split('/').map(encodeURIComponent).join('/')}`
        : null;
      setCoverPreview(currentCoverUrl);
      (pf.sample_image_paths || []).forEach((path) => {
        const image = document.createElement('img');
        image.src = `${portfolioStorageUrl}/${path.split('/').map(encodeURIComponent).join('/')}`;
        image.alt = 'Sampel proyek';
        image.className = 'aspect-video w-full rounded-lg border border-slate-200 object-cover';
        image.dataset.existingSample = 'true';
        samplePreview.appendChild(image);
      });
      existingSampleCount = (pf.sample_image_paths || []).length;
      removeSamplesWrap.classList.toggle('hidden', !(pf.sample_image_paths || []).length);
      removeSamplesWrap.classList.toggle('flex', Boolean((pf.sample_image_paths || []).length));
    } else {
      form.action = `{{ route('admin.portfolio.store') }}`;
      document.getElementById('pf-method').value = 'POST';
      document.getElementById('pf-modal-title').textContent = 'Tambah Portofolio Baru';
      document.getElementById('pf-submit-btn').textContent = 'Simpan & Tayangkan';
      coverInput.required = true;
      removeCoverWrap.classList.add('hidden');
      removeSamplesWrap.classList.add('hidden');
      document.getElementById('pf-year').value = '2026';
      setCoverPreview(null);
    }
    updateSampleCount();
    openElementModal('portfolio-modal');
  }

  @if(request('add'))
    document.addEventListener('DOMContentLoaded', () => openPortfolioForm());
  @endif
</script>
@endpush
