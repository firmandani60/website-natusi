@extends('admin.layouts.app')
@section('title', 'Partner')

@section('content')
<div class="space-y-6 animate-fade-in">
  <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
    <div>
      <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-blue-700">Konten landing page</p>
      <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-natusi-navy sm:text-3xl">Partner</h1>
      <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-500">Bangun galeri mitra yang selalu relevan. Pilih beberapa file logo dan unggah semuanya sekaligus.</p>
    </div>
    <button type="button" onclick="openPartnerForm()" class="inline-flex min-h-11 items-center justify-center gap-2 self-start rounded-xl bg-natusi-royal px-4 py-2.5 text-xs font-bold text-white shadow-glow transition hover:bg-natusi-royalDark focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-200 lg:self-auto">
      <i data-lucide="images" class="h-4 w-4"></i> Upload logo
    </button>
  </div>

  <div class="relative isolate overflow-hidden rounded-3xl bg-gradient-to-br from-[#0C1C4B] via-[#183A88] to-[#2563EB] p-5 text-white shadow-lg sm:p-7">
    <div class="pointer-events-none absolute -right-12 -top-20 h-64 w-64 rounded-full border-[34px] border-white/10"></div>
    <div class="pointer-events-none absolute -bottom-28 right-1/3 h-56 w-56 rounded-full bg-cyan-300/10 blur-3xl"></div>
    <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
      <div class="max-w-xl">
        <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-blue-100">
          <i data-lucide="sparkles" class="h-3.5 w-3.5"></i> Partner ecosystem
        </span>
        <h2 class="mt-3 text-xl font-extrabold sm:text-2xl">Tampilkan kolaborasi dengan percaya diri</h2>
        <p class="mt-2 text-sm leading-relaxed text-blue-100">Logo akan tampil otomatis pada landing page. Setiap file menjadi satu kartu partner dan dapat dikelola secara terpisah.</p>
      </div>
      <div class="flex shrink-0 items-center gap-3 rounded-2xl border border-white/15 bg-white/10 px-4 py-3 backdrop-blur">
        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-blue-700"><i data-lucide="panels-top-left" class="h-5 w-5"></i></span>
        <div>
          <p class="text-[10px] font-bold uppercase tracking-wider text-blue-100">Logo aktif</p>
          <p class="text-2xl font-extrabold">{{ $partners->count() }}</p>
        </div>
      </div>
    </div>
  </div>

  @if($errors->any())
    <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
      <p class="font-bold">Logo belum tersimpan. Periksa kembali:</p>
      <ul class="mt-1 list-inside list-disc">
        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
      </ul>
    </div>
  @endif

  @if($partners->isEmpty())
    <div class="rounded-3xl border border-dashed border-blue-200 bg-white p-8 text-center shadow-sm sm:p-12">
      <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-600"><i data-lucide="images" class="h-8 w-8"></i></span>
      <h2 class="mt-4 text-base font-extrabold text-slate-800">Galeri partner masih kosong</h2>
      <p class="mx-auto mt-1 max-w-md text-sm leading-relaxed text-slate-500">Pilih satu atau beberapa file logo untuk mulai membangun galeri kolaborasi di landing page.</p>
      <button type="button" onclick="openPartnerForm()" class="mt-5 inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-natusi-royal px-4 py-2.5 text-xs font-bold text-white transition hover:bg-natusi-royalDark">
        <i data-lucide="upload" class="h-4 w-4"></i> Pilih logo
      </button>
    </div>
  @else
    <div class="flex flex-wrap items-center justify-between gap-2">
      <div>
        <h2 class="font-extrabold text-natusi-navy">Galeri logo</h2>
        <p class="mt-1 text-xs text-slate-500">Pilih “Ganti logo” untuk memperbarui satu partner, atau unggah beberapa logo baru sekaligus.</p>
      </div>
      <span class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-600">{{ $partners->count() }} logo</span>
    </div>
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
      @foreach($partners as $partner)
        <article class="group overflow-hidden rounded-2xl border border-natusi-cardBorder bg-white p-3 shadow-card transition duration-300 hover:-translate-y-1 hover:border-blue-200 hover:shadow-xl sm:p-4">
          <div class="relative flex aspect-[4/3] items-center justify-center overflow-hidden rounded-xl border border-slate-100 bg-gradient-to-br from-slate-50 via-white to-blue-50 p-5 sm:p-6">
            <div class="pointer-events-none absolute -right-8 -top-8 h-24 w-24 rounded-full bg-blue-100/70 blur-2xl transition group-hover:bg-cyan-100"></div>
            <img src="{{ asset('storage/'.$partner->logo_path) }}" alt="Logo partner {{ $loop->iteration }}" loading="lazy" class="relative max-h-full max-w-full object-contain transition duration-300 group-hover:scale-105">
            <span class="absolute bottom-2.5 left-2.5 rounded-full border border-slate-200/80 bg-white/90 px-2 py-1 text-[9px] font-extrabold tracking-wide text-slate-500 backdrop-blur">
              PARTNER {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
            </span>
          </div>
          <div class="mt-3 grid grid-cols-[1fr_auto] gap-2">
            <button type="button" onclick="openPartnerForm({{ $partner->id }})" class="inline-flex min-h-10 items-center justify-center gap-1.5 rounded-lg bg-blue-50 px-2.5 py-2 text-[11px] font-bold text-blue-700 transition hover:bg-blue-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-100">
              <i data-lucide="image-plus" class="h-3.5 w-3.5"></i> Ganti logo
            </button>
            <form action="{{ route('admin.partners.destroy', $partner) }}" method="POST" onsubmit="return confirm('Hapus logo partner ini?')">
              @csrf @method('DELETE')
              <button type="submit" aria-label="Hapus logo partner {{ $loop->iteration }}" title="Hapus logo" class="flex h-10 w-10 items-center justify-center rounded-lg border border-rose-100 bg-white text-rose-600 transition hover:bg-rose-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-rose-100">
                <i data-lucide="trash-2" class="h-4 w-4"></i>
              </button>
            </form>
          </div>
        </article>
      @endforeach
    </div>
  @endif
</div>

<div id="partner-modal" class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-slate-950/65 p-3 backdrop-blur-sm sm:p-5">
  <div class="flex max-h-[calc(100vh-1.5rem)] w-full max-w-xl flex-col overflow-hidden rounded-3xl border border-white/70 bg-white shadow-2xl sm:max-h-[calc(100vh-2.5rem)]">
    <div class="flex shrink-0 items-start justify-between gap-4 border-b border-slate-100 px-5 py-4 sm:px-6">
      <div class="flex items-start gap-3">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700"><i data-lucide="images" class="h-5 w-5"></i></span>
        <div>
          <h2 id="partner-modal-title" class="text-lg font-extrabold text-natusi-navy">Tambah logo partner</h2>
          <p id="partner-modal-description" class="mt-1 text-xs leading-relaxed text-slate-500">Pilih beberapa gambar sekaligus, seperti melampirkan file di Classroom.</p>
        </div>
      </div>
      <button type="button" onclick="closeElementModal('partner-modal')" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition hover:bg-slate-200 hover:text-slate-800" aria-label="Tutup">
        <i data-lucide="x" class="h-4 w-4"></i>
      </button>
    </div>
    <form id="partner-form" action="{{ route('admin.partners.store') }}" method="POST" enctype="multipart/form-data" class="flex min-h-0 flex-1 flex-col">
      <div class="min-h-0 flex-1 space-y-4 overflow-y-auto p-5 sm:p-6">
        @csrf
        <input id="partner-method" type="hidden" name="_method" value="POST">
        <label id="partner-dropzone" class="group relative block cursor-pointer overflow-hidden rounded-2xl border-2 border-dashed border-blue-200 bg-gradient-to-br from-blue-50/80 to-white p-5 text-center transition hover:border-blue-400 hover:bg-blue-50 sm:p-6">
          <input id="partner-logo" type="file" name="logos[]" required multiple accept="image/png,image/jpeg,image/webp"
                 class="absolute inset-0 z-10 h-full w-full cursor-pointer opacity-0"
                 aria-label="Pilih satu atau beberapa file logo">
          <span class="pointer-events-none mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-blue-700 shadow-sm ring-1 ring-blue-100 transition group-hover:scale-105">
            <i data-lucide="cloud-upload" class="h-6 w-6"></i>
          </span>
          <span class="pointer-events-none mt-3 block text-sm font-extrabold text-slate-800">Pilih file logo atau seret ke sini</span>
          <span class="pointer-events-none mt-1 block text-xs text-slate-500">Bisa memilih beberapa gambar dalam satu kali unggah.</span>
          <span class="pointer-events-none mt-2 inline-flex rounded-full bg-white px-3 py-1 text-[10px] font-bold text-slate-600 shadow-sm">PNG · JPG · WEBP · maksimal 3 MB per file</span>
        </label>
        <div id="partner-selection-summary" class="hidden items-center justify-between gap-3 rounded-xl border border-blue-100 bg-blue-50/70 px-3.5 py-2.5 text-xs font-bold text-blue-800" aria-live="polite">
          <span id="partner-selection-count"></span>
          <button id="partner-clear-selection" type="button" class="shrink-0 rounded-lg px-2 py-1 text-[10px] font-bold text-blue-700 transition hover:bg-white">Hapus pilihan</button>
        </div>
        <div id="partner-file-preview" class="hidden max-h-52 space-y-2 overflow-y-auto rounded-xl border border-slate-200 bg-slate-50 p-2"></div>
      </div>
      <div class="sticky bottom-0 z-20 flex shrink-0 flex-col-reverse gap-2 border-t border-slate-200 bg-white px-5 py-4 shadow-[0_-8px_20px_-16px_rgba(15,23,42,0.5)] sm:flex-row sm:items-center sm:justify-between sm:px-6">
        <p class="hidden text-[11px] leading-relaxed text-slate-500 sm:block">Pastikan semua file yang dipilih adalah logo partner.</p>
        <div class="flex flex-col-reverse gap-2 sm:flex-row">
          <button type="button" onclick="closeElementModal('partner-modal')" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-slate-100 px-4 py-2.5 text-xs font-bold text-slate-700 transition hover:bg-slate-200">Batal</button>
          <button id="partner-submit" type="submit" disabled class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-natusi-royal px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-natusi-royalDark disabled:cursor-not-allowed disabled:opacity-50">
            <i data-lucide="upload" class="h-4 w-4"></i><span id="partner-submit-label">Unggah logo</span>
          </button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  const partnerUploadUrl = @json(route('admin.partners.store'));
  const partnerUpdateBaseUrl = @json(url('/admin/partner'));
  const partnerLogoInput = document.getElementById('partner-logo');
  const partnerDropzone = document.getElementById('partner-dropzone');
  const partnerPreview = document.getElementById('partner-file-preview');
  const partnerSelectionSummary = document.getElementById('partner-selection-summary');
  const partnerSelectionCount = document.getElementById('partner-selection-count');
  const partnerSubmit = document.getElementById('partner-submit');
  const partnerSubmitLabel = document.getElementById('partner-submit-label');
  let partnerPreviewUrls = [];

  function clearPartnerPreview() {
    partnerPreviewUrls.forEach((url) => URL.revokeObjectURL(url));
    partnerPreviewUrls = [];
    partnerPreview.replaceChildren();
    partnerPreview.classList.add('hidden');
    partnerSelectionSummary.classList.add('hidden');
    partnerSelectionSummary.classList.remove('flex');
    partnerSelectionCount.textContent = '';
    partnerSubmit.disabled = true;
    partnerSubmitLabel.textContent = partnerLogoInput.multiple ? 'Unggah logo' : 'Simpan perubahan';
  }

  function renderPartnerFiles(files) {
    clearPartnerPreview();
    if (!files.length) return;

    partnerSelectionCount.textContent = files.length === 1
      ? '1 logo siap diunggah.'
      : `${files.length} logo siap diunggah sekaligus.`;
    partnerSubmit.disabled = false;
    partnerSubmitLabel.textContent = partnerLogoInput.multiple
      ? `Unggah ${files.length} logo`
      : 'Simpan perubahan';
    partnerSelectionSummary.classList.add('flex');
    partnerSelectionSummary.classList.remove('hidden');
    partnerPreview.classList.remove('hidden');

    Array.from(files).forEach((file) => {
      const card = document.createElement('div');
      card.className = 'flex min-w-0 items-center gap-3 rounded-lg border border-slate-200 bg-white p-2';

      const image = document.createElement('img');
      const previewUrl = URL.createObjectURL(file);
      partnerPreviewUrls.push(previewUrl);
      image.src = previewUrl;
      image.alt = '';
      image.className = 'h-11 w-14 shrink-0 rounded-md bg-slate-50 object-contain p-1';

      const name = document.createElement('p');
      name.className = 'min-w-0 flex-1 truncate text-[11px] font-semibold text-slate-700';
      name.textContent = `${file.name} · ${(file.size / 1048576).toFixed(2)} MB`;
      name.title = name.textContent;

      card.append(image, name);
      partnerPreview.append(card);
    });
  }

  partnerLogoInput.addEventListener('change', () => renderPartnerFiles(partnerLogoInput.files));
  document.getElementById('partner-clear-selection').addEventListener('click', () => {
    partnerLogoInput.value = '';
    clearPartnerPreview();
  });

  partnerDropzone.addEventListener('dragover', (event) => {
    event.preventDefault();
    partnerDropzone.classList.add('border-blue-500', 'bg-blue-100/70');
  });

  partnerDropzone.addEventListener('dragleave', () => {
    partnerDropzone.classList.remove('border-blue-500', 'bg-blue-100/70');
  });

  partnerDropzone.addEventListener('drop', (event) => {
    event.preventDefault();
    partnerDropzone.classList.remove('border-blue-500', 'bg-blue-100/70');

    const droppedFiles = Array.from(event.dataTransfer.files)
      .filter((file) => file.type.startsWith('image/'));
    const transfer = new DataTransfer();
    (partnerLogoInput.multiple ? droppedFiles : droppedFiles.slice(0, 1))
      .forEach((file) => transfer.items.add(file));
    partnerLogoInput.files = transfer.files;
    renderPartnerFiles(partnerLogoInput.files);
  });

  function openPartnerForm(partnerId = null) {
    const form = document.getElementById('partner-form');
    form.reset();
    clearPartnerPreview();
    form.action = partnerUploadUrl;
    partnerLogoInput.name = 'logos[]';
    partnerLogoInput.multiple = true;
    partnerLogoInput.required = true;
    document.getElementById('partner-method').value = 'POST';
    document.getElementById('partner-modal-title').textContent = 'Tambah logo partner';
    document.getElementById('partner-modal-description').textContent = 'Pilih beberapa gambar sekaligus, seperti melampirkan file di Classroom.';
    document.getElementById('partner-submit-label').textContent = 'Unggah logo';
    partnerLogoInput.setAttribute('aria-label', 'Pilih satu atau beberapa file logo');

    if (partnerId) {
      form.action = `${partnerUpdateBaseUrl}/${partnerId}`;
      partnerLogoInput.name = 'logo';
      partnerLogoInput.multiple = false;
      document.getElementById('partner-method').value = 'PUT';
      document.getElementById('partner-modal-title').textContent = 'Ganti logo partner';
      document.getElementById('partner-modal-description').textContent = 'Pilih satu file untuk mengganti logo partner ini.';
      document.getElementById('partner-submit-label').textContent = 'Simpan perubahan';
      partnerLogoInput.setAttribute('aria-label', 'Pilih file logo pengganti');
    }

    openElementModal('partner-modal');
  }
</script>
@endpush
