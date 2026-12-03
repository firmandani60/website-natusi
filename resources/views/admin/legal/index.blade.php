@extends('admin.layouts.app')
@section('title', 'Dokumen Legalitas')

@section('content')
@php
  $legalCoverPalettes = [
    'from-blue-700 via-indigo-700 to-violet-900',
    'from-emerald-700 via-teal-700 to-cyan-900',
    'from-amber-600 via-orange-700 to-rose-900',
    'from-slate-700 via-slate-800 to-blue-950',
  ];
@endphp
<div class="space-y-6 animate-fade-in">
  <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
    <div class="max-w-2xl">
      <div class="mb-2 inline-flex items-center gap-2 rounded-full border border-blue-100 bg-white px-3 py-1.5 text-[10px] font-extrabold tracking-[0.16em] text-blue-700 shadow-sm">
        <i data-lucide="shield-check" class="h-3.5 w-3.5"></i>
        ARSIP & TRANSPARANSI
      </div>
      <h1 class="text-2xl font-extrabold tracking-tight text-natusi-navy sm:text-3xl">Dokumen Legalitas</h1>
      <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-500">Kelola file, tinjau informasi, dan atur dokumen mana yang dapat dilihat pengunjung.</p>
    </div>
    <button type="button" onclick="openElementModal('legal-create-modal')"
            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-natusi-royal px-4 py-2.5 text-xs font-bold text-white shadow-glow transition hover:bg-natusi-royalDark focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-200">
      <i data-lucide="plus" class="h-4 w-4"></i>
      Tambah Dokumen
    </button>
  </div>

  @if($errors->any())
    <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
      <p class="font-bold">Dokumen belum tersimpan. Periksa kembali:</p>
      <ul class="mt-1 list-inside list-disc">
        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
      </ul>
    </div>
  @endif
  @if(session('toast_error'))
    <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">{{ session('toast_error') }}</div>
  @endif

  <div class="grid grid-cols-1 gap-3 sm:grid-cols-3 sm:gap-4">
    <div class="flex items-center gap-3 rounded-2xl border border-natusi-cardBorder bg-white p-4 shadow-card">
      <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700"><i data-lucide="files" class="h-5 w-5"></i></span>
      <div><p class="text-xs font-semibold text-slate-500">Total dokumen</p><p class="mt-0.5 text-2xl font-extrabold text-natusi-navy">{{ $legalDocs->count() }}</p></div>
    </div>
    <div class="flex items-center gap-3 rounded-2xl border border-natusi-cardBorder bg-white p-4 shadow-card">
      <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700"><i data-lucide="globe-2" class="h-5 w-5"></i></span>
      <div><p class="text-xs font-semibold text-slate-500">Dipublikasikan</p><p class="mt-0.5 text-2xl font-extrabold text-emerald-700">{{ $publicCount }}</p></div>
    </div>
    <div class="flex items-center gap-3 rounded-2xl border border-natusi-cardBorder bg-white p-4 shadow-card">
      <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700"><i data-lucide="clipboard-check" class="h-5 w-5"></i></span>
      <div><p class="text-xs font-semibold text-slate-500">Belum ditinjau admin</p><p class="mt-0.5 text-2xl font-extrabold text-amber-700">{{ $reviewCount }}</p></div>
    </div>
  </div>

  @if($legalDocs->isNotEmpty())
    <div class="flex flex-col gap-3 rounded-2xl border border-natusi-cardBorder bg-white p-4 shadow-card sm:flex-row sm:items-center">
      <label class="relative block flex-1">
        <span class="sr-only">Cari dokumen legalitas</span>
        <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
        <input id="legal-search" type="search" placeholder="Cari nama, instansi, atau nomor dokumen..."
               class="min-h-11 w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-50">
      </label>
      <label class="flex items-center gap-2 text-xs font-bold text-slate-600">
        <span>Filter</span>
        <select id="legal-filter" class="min-h-11 min-w-40 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-50">
          <option value="all">Semua dokumen</option>
          <option value="public">Publik</option>
          <option value="private">Privat</option>
          <option value="review">Perlu ditinjau</option>
          <option value="missing">File tidak tersedia</option>
        </select>
      </label>
      <p id="legal-results-count" aria-live="polite" class="shrink-0 text-xs font-semibold text-slate-500">{{ $legalDocs->count() }} dokumen</p>
    </div>

    <div id="legal-documents-grid" class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
      @foreach($legalDocs as $docIndex => $doc)
        @php
          $docPayload = [
            'id' => $doc->id,
            'title' => $doc->title,
            'authority' => $doc->authority,
            'number' => $doc->number,
            'issued_date' => $doc->issued_date,
            'detail' => $doc->detail,
            'file_size' => $doc->file_size,
            'file_available' => $doc->file_available,
            'is_verified' => $doc->is_verified,
            'is_public' => $doc->is_public,
          ];
          $fileFormat = $doc->file_path ? strtoupper(pathinfo($doc->file_path, PATHINFO_EXTENSION)) : 'FILE';
        @endphp
        <article data-legal-card
                 data-search="{{ $doc->title }} {{ $doc->authority }} {{ $doc->number }}"
                 data-visibility="{{ $doc->is_public ? 'public' : 'private' }}"
                 data-review="{{ $doc->is_verified ? 'done' : 'pending' }}"
                 data-file="{{ $doc->file_available ? 'available' : 'missing' }}"
                 class="group flex flex-col overflow-hidden rounded-2xl border border-natusi-cardBorder bg-white shadow-card transition duration-300 hover:-translate-y-1 hover:shadow-xl">
          <div class="relative flex h-40 items-center justify-center overflow-hidden bg-gradient-to-br {{ $legalCoverPalettes[$docIndex % count($legalCoverPalettes)] }}">
            <div class="pointer-events-none absolute -right-10 -top-14 h-40 w-40 rounded-full border-[22px] border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-16 -left-8 h-40 w-40 rounded-full bg-white/10 blur-2xl"></div>
            <span class="absolute left-3 top-3 max-w-[62%] truncate rounded-full border border-white/20 bg-white/15 px-3 py-1.5 text-[10px] font-bold text-white backdrop-blur">{{ $doc->authority }}</span>
            <span class="absolute right-3 top-3 rounded-full {{ $doc->is_public ? 'bg-emerald-300 text-emerald-950' : 'bg-white/90 text-slate-700' }} px-2.5 py-1.5 text-[10px] font-extrabold">
              {{ $doc->is_public ? 'PUBLIK' : 'PRIVAT' }}
            </span>
            <div class="relative w-24 rotate-2 rounded-lg border border-white/70 bg-white p-3 shadow-2xl transition duration-300 group-hover:rotate-0 group-hover:scale-105">
              <div class="flex items-center justify-between">
                <i data-lucide="{{ $doc->file_available ? 'file-check-2' : 'file-warning' }}" class="h-5 w-5 text-blue-700"></i>
                <span class="rounded bg-slate-100 px-1.5 py-1 text-[8px] font-extrabold tracking-wide text-slate-600">{{ $fileFormat }}</span>
              </div>
              <div class="mt-3 space-y-1.5">
                <span class="block h-1 w-full rounded bg-slate-200"></span>
                <span class="block h-1 w-4/5 rounded bg-slate-200"></span>
                <span class="block h-1 w-3/5 rounded bg-slate-200"></span>
              </div>
            </div>
            <span class="absolute bottom-3 right-3 rounded-lg border border-white/20 bg-slate-950/20 px-2.5 py-1 text-[10px] font-bold text-white/90 backdrop-blur">
              {{ $doc->is_verified ? 'Sudah ditinjau' : 'Perlu ditinjau' }}
            </span>
          </div>

          <div class="flex flex-1 flex-col p-5">
            <h2 class="text-base font-extrabold leading-snug text-natusi-navy">{{ $doc->title }}</h2>
            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-[11px]">
              <span class="max-w-full truncate rounded-md bg-slate-100 px-2 py-1 font-semibold text-slate-600">No. {{ $doc->number }}</span>
              <span class="font-medium text-slate-500">Terbit {{ $doc->issued_date }}</span>
            </div>
            <p class="mt-3 flex-1 text-xs leading-relaxed text-slate-600 line-clamp-3">{{ $doc->detail }}</p>
            <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-[11px]">
              <span class="{{ $doc->file_available ? 'text-slate-500' : 'font-semibold text-rose-600' }}">{{ $doc->file_available ? $doc->file_size : 'File tidak tersedia' }}</span>
              @if($doc->file_available)
                <a href="{{ route('admin.legal.download', $doc) }}" class="inline-flex items-center gap-1.5 rounded-lg px-2 py-1 font-bold text-blue-700 transition hover:bg-blue-50 hover:text-blue-900">
                  <i data-lucide="download" class="h-3.5 w-3.5"></i> Unduh
                </a>
              @endif
            </div>
          </div>

          <div class="space-y-2.5 px-5 pb-5">
            <div class="grid grid-cols-2 gap-2">
              @if($doc->file_available)
                <button type="button" onclick="previewLegalDocument('{{ route('admin.legal.view', $doc) }}', '{{ route('admin.legal.download', $doc) }}')"
                        class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-700 px-3 py-2.5 text-xs font-bold text-white transition hover:bg-blue-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-100">
                  <i data-lucide="eye" class="h-4 w-4"></i> Pratinjau
                </button>
              @else
                <button type="button" disabled class="inline-flex min-h-11 cursor-not-allowed items-center justify-center gap-2 rounded-xl bg-slate-100 px-3 py-2.5 text-xs font-bold text-slate-400">
                  <i data-lucide="eye-off" class="h-4 w-4"></i> File tidak ada
                </button>
              @endif
              <button type="button"
                      data-document="{{ json_encode($docPayload, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}"
                      onclick="editLegalDocument(JSON.parse(this.dataset.document))"
                      class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-bold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-slate-100">
                <i data-lucide="pencil" class="h-4 w-4"></i> Edit
              </button>
            </div>
            <div class="grid grid-cols-2 gap-2">
              <form action="{{ route('admin.legal.review', $doc) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-1.5 rounded-xl {{ $doc->is_verified ? 'bg-amber-50 text-amber-800 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }} px-2 py-2 text-[11px] font-bold transition focus:outline-none focus-visible:ring-4 focus-visible:ring-slate-100">
                  <i data-lucide="{{ $doc->is_verified ? 'rotate-ccw' : 'check-check' }}" class="h-3.5 w-3.5"></i>
                  {{ $doc->is_verified ? 'Batalkan review' : 'Tandai ditinjau' }}
                </button>
              </form>
              <form action="{{ route('admin.legal.toggle', $doc) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-1.5 rounded-xl {{ $doc->is_public ? 'bg-slate-100 text-slate-700 hover:bg-slate-200' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }} px-2 py-2 text-[11px] font-bold transition focus:outline-none focus-visible:ring-4 focus-visible:ring-slate-100">
                  <i data-lucide="{{ $doc->is_public ? 'eye-off' : 'globe-2' }}" class="h-3.5 w-3.5"></i>
                  {{ $doc->is_public ? 'Jadikan privat' : 'Publikasikan' }}
                </button>
              </form>
            </div>
            <form action="{{ route('admin.legal.destroy', $doc) }}" method="POST" onsubmit="return confirm('Hapus dokumen {{ addslashes($doc->title) }} beserta file-nya?')">
              @csrf @method('DELETE')
              <button type="submit" class="inline-flex min-h-10 w-full items-center justify-center gap-2 rounded-xl border border-rose-100 bg-white px-3 py-2 text-xs font-bold text-rose-700 transition hover:border-rose-200 hover:bg-rose-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-rose-100">
                <i data-lucide="trash-2" class="h-3.5 w-3.5"></i> Hapus dokumen
              </button>
            </form>
          </div>
        </article>
      @endforeach
    </div>
    <div id="legal-filter-empty" class="hidden rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
      <i data-lucide="search-x" class="mx-auto h-9 w-9 text-slate-300"></i>
      <p class="mt-3 text-sm font-bold text-slate-700">Tidak ada dokumen yang cocok</p>
      <p class="mt-1 text-xs text-slate-500">Ubah kata pencarian atau filter untuk melihat dokumen lainnya.</p>
    </div>
  @else
    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center shadow-sm">
      <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-blue-600"><i data-lucide="folder-open" class="h-7 w-7"></i></span>
      <h2 class="mt-4 font-bold text-slate-800">Belum ada dokumen legalitas</h2>
      <p class="mt-1 text-sm text-slate-500">Unggah dokumen untuk mulai mengelola arsip legalitas perusahaan.</p>
      <button type="button" onclick="openElementModal('legal-create-modal')" class="mt-5 inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-natusi-royal px-4 py-2.5 text-xs font-bold text-white transition hover:bg-natusi-royalDark">
        <i data-lucide="plus" class="h-4 w-4"></i> Tambah dokumen
      </button>
    </div>
  @endif
</div>

<div id="legal-create-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-3 backdrop-blur-sm sm:p-5">
  <div class="max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white shadow-2xl">
    <div class="sticky top-0 z-10 flex items-start justify-between gap-4 border-b border-slate-100 bg-white/95 px-5 py-4 backdrop-blur sm:px-6">
      <div class="flex items-start gap-3">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700"><i data-lucide="file-plus-2" class="h-5 w-5"></i></span>
        <div>
          <h2 class="font-extrabold text-natusi-navy">Tambah dokumen legalitas</h2>
          <p class="mt-1 text-xs leading-relaxed text-slate-500">Dokumen baru privat dan belum ditinjau secara default.</p>
        </div>
      </div>
      <button type="button" onclick="closeElementModal('legal-create-modal')" aria-label="Tutup form dokumen" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition hover:bg-slate-200 hover:text-slate-800"><i data-lucide="x" class="h-4 w-4"></i></button>
    </div>
    <form action="{{ route('admin.legal.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 p-5 sm:p-6">
      @csrf
      @include('admin.legal.partials.form-fields')
      <div class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-4 sm:flex-row sm:justify-end">
        <button type="button" onclick="closeElementModal('legal-create-modal')" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-slate-100 px-4 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-200">Batal</button>
        <button type="submit" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-natusi-royal px-5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-natusi-royalDark">
          <i data-lucide="save" class="h-4 w-4"></i> Simpan dokumen
        </button>
      </div>
    </form>
  </div>
</div>

<div id="legal-edit-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-3 backdrop-blur-sm sm:p-5">
  <div class="max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white shadow-2xl">
    <div class="sticky top-0 z-10 flex items-start justify-between gap-4 border-b border-slate-100 bg-white/95 px-5 py-4 backdrop-blur sm:px-6">
      <div class="flex items-start gap-3">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700"><i data-lucide="file-pen-line" class="h-5 w-5"></i></span>
        <div>
        <h2 class="font-extrabold text-natusi-navy">Edit dokumen legalitas</h2>
        <p class="mt-1 text-xs text-slate-500">Perbarui informasi, file, status review, dan publikasi.</p>
        </div>
      </div>
      <button type="button" onclick="closeElementModal('legal-edit-modal')" aria-label="Tutup form dokumen" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition hover:bg-slate-200 hover:text-slate-800"><i data-lucide="x" class="h-4 w-4"></i></button>
    </div>
    <form id="legal-edit-form" method="POST" enctype="multipart/form-data" class="space-y-5 p-5 sm:p-6">
      @csrf @method('PUT')
      <div class="grid gap-4 sm:grid-cols-2">
        <label class="block text-xs font-bold text-slate-700">Nama dokumen
          <input id="edit-title" name="title" required maxlength="180" class="mt-1.5 min-h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-normal text-slate-800 outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-50">
        </label>
        <label class="block text-xs font-bold text-slate-700">Instansi penerbit
          <input id="edit-authority" name="authority" required maxlength="120" class="mt-1.5 min-h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-normal text-slate-800 outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-50">
        </label>
        <label class="block text-xs font-bold text-slate-700">Nomor dokumen
          <input id="edit-number" name="number" required maxlength="150" class="mt-1.5 min-h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-normal text-slate-800 outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-50">
        </label>
        <label class="block text-xs font-bold text-slate-700">Tanggal terbit
          <input id="edit-issued-date" name="issued_date" required maxlength="80" class="mt-1.5 min-h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-normal text-slate-800 outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-50">
        </label>
      </div>
      <label class="block text-xs font-bold text-slate-700">Keterangan
        <textarea id="edit-detail" name="detail" required maxlength="3000" rows="3" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-3 text-sm font-normal text-slate-800 outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-50"></textarea>
      </label>
      <div id="edit-current-file" class="rounded-xl border border-blue-100 bg-blue-50 p-3.5 text-xs font-semibold text-blue-800"></div>
      <label class="block rounded-xl border border-dashed border-blue-200 bg-blue-50/60 p-4 text-xs font-bold text-slate-700">Ganti file
        <span class="mt-1 block font-normal leading-relaxed text-slate-500">PDF, JPG, JPEG, atau PNG. Ukuran maksimum 10 MB.</span>
        <input name="document_file" type="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-3 block w-full text-xs font-normal text-slate-600 file:mr-3 file:min-h-10 file:rounded-lg file:border-0 file:bg-white file:px-3 file:py-2 file:font-bold file:text-blue-700 hover:file:bg-blue-100">
      </label>
      <label class="flex cursor-pointer items-start gap-2.5 rounded-xl border border-rose-100 bg-rose-50/50 p-3.5 text-xs text-rose-800">
        <input name="remove_file" value="1" type="checkbox" class="mt-0.5 h-4 w-4 rounded border-rose-300 text-rose-600 focus:ring-rose-200">
        <span><strong>Hapus file tersimpan</strong><span class="mt-1 block leading-relaxed text-rose-700">Dokumen tidak dapat dipublikasikan tanpa file yang tersedia.</span></span>
      </label>
      <div class="grid sm:grid-cols-2 gap-3">
        <label class="flex cursor-pointer items-start gap-2.5 rounded-xl border border-slate-200 p-3.5 text-xs text-slate-700 transition hover:border-emerald-200 hover:bg-emerald-50/40">
          <input id="edit-is-verified" name="is_verified" value="1" type="checkbox" class="mt-0.5 h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-200">
          <span><strong>Sudah ditinjau admin</strong><span class="mt-1 block leading-relaxed text-slate-500">Ini status peninjauan internal, bukan verifikasi pemerintah.</span></span>
        </label>
        <label class="flex cursor-pointer items-start gap-2.5 rounded-xl border border-slate-200 p-3.5 text-xs text-slate-700 transition hover:border-blue-200 hover:bg-blue-50/40">
          <input id="edit-is-public" name="is_public" value="1" type="checkbox" class="mt-0.5 h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-200">
          <span><strong>Publikasikan dokumen</strong><span class="mt-1 block leading-relaxed text-slate-500">File tersedia untuk dilihat pengunjung.</span></span>
        </label>
      </div>
      <div id="edit-file-error" role="alert" class="hidden rounded-xl border border-rose-200 bg-rose-50 p-3 text-xs font-semibold text-rose-800">File wajib tersedia agar dokumen dapat dipublikasikan.</div>
      <div class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-4 sm:flex-row sm:justify-end">
        <button type="button" onclick="closeElementModal('legal-edit-modal')" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-slate-100 px-4 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-200">Batal</button>
        <button type="submit" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-natusi-royal px-5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-natusi-royalDark">
          <i data-lucide="save" class="h-4 w-4"></i> Simpan perubahan
        </button>
      </div>
    </form>
  </div>
</div>

<div id="legal-preview-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/70 p-3 backdrop-blur-sm sm:p-5">
  <div class="flex h-[88vh] w-full max-w-5xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl">
    <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-3 sm:px-5">
      <h2 class="font-bold text-natusi-navy">Pratinjau file legalitas</h2>
      <div class="flex shrink-0 items-center gap-2">
        <a id="legal-preview-download" href="#" class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700 transition hover:bg-blue-100">
          <i data-lucide="download" class="h-4 w-4"></i><span class="hidden sm:inline">Unduh file</span>
        </a>
        <button type="button" onclick="closeLegalPreview()" aria-label="Tutup pratinjau" class="flex h-10 w-10 items-center justify-center rounded-lg bg-slate-100 text-slate-500 transition hover:bg-slate-200 hover:text-slate-800"><i data-lucide="x" class="h-4 w-4"></i></button>
      </div>
    </div>
    <iframe id="legal-preview-frame" title="Pratinjau dokumen legalitas" class="w-full flex-1 bg-slate-100"></iframe>
  </div>
</div>
@endsection

@push('scripts')
<script>
  const legalUpdateTemplate = @json(route('admin.legal.update', ['legalDocument' => '__ID__']));

  function editLegalDocument(doc) {
    const form = document.getElementById('legal-edit-form');
    form.reset();
    form.action = legalUpdateTemplate.replace('__ID__', doc.id);
    document.getElementById('edit-title').value = doc.title;
    document.getElementById('edit-authority').value = doc.authority;
    document.getElementById('edit-number').value = doc.number;
    document.getElementById('edit-issued-date').value = doc.issued_date;
    document.getElementById('edit-detail').value = doc.detail;
    document.getElementById('edit-is-verified').checked = doc.is_verified;
    document.getElementById('edit-is-public').checked = doc.is_public;
    document.getElementById('edit-current-file').textContent = doc.file_available
      ? `File saat ini: ${doc.file_size}`
      : 'Belum ada file yang tersedia.';
    document.getElementById('edit-file-error').classList.add('hidden');
    openElementModal('legal-edit-modal');
  }

  function previewLegalDocument(viewUrl, downloadUrl) {
    document.getElementById('legal-preview-frame').src = viewUrl;
    document.getElementById('legal-preview-download').href = downloadUrl;
    openElementModal('legal-preview-modal');
  }

  function closeLegalPreview() {
    document.getElementById('legal-preview-frame').src = 'about:blank';
    closeElementModal('legal-preview-modal');
  }

  document.getElementById('legal-edit-form').addEventListener('submit', function (event) {
    const removesFile = this.elements.remove_file.checked;
    const choosesReplacement = this.elements.document_file.files.length > 0;
    const hasCurrentFile = document.getElementById('edit-current-file').textContent.startsWith('File saat ini:');
    const publishes = document.getElementById('edit-is-public').checked;

    if (publishes && removesFile && !choosesReplacement) {
      event.preventDefault();
      document.getElementById('edit-file-error').classList.remove('hidden');
    } else if (publishes && !hasCurrentFile && !choosesReplacement) {
      event.preventDefault();
      document.getElementById('edit-file-error').classList.remove('hidden');
    }
  });

  const legalSearchInput = document.getElementById('legal-search');
  const legalFilterSelect = document.getElementById('legal-filter');
  const legalCards = Array.from(document.querySelectorAll('[data-legal-card]'));

  function filterLegalDocuments() {
    if (!legalSearchInput || !legalFilterSelect) return;

    const query = legalSearchInput.value.trim().toLocaleLowerCase();
    const filter = legalFilterSelect.value;
    let visibleCount = 0;

    legalCards.forEach((card) => {
      const matchesSearch = card.dataset.search.toLocaleLowerCase().includes(query);
      const matchesFilter = filter === 'all'
        || (filter === 'public' && card.dataset.visibility === 'public')
        || (filter === 'private' && card.dataset.visibility === 'private')
        || (filter === 'review' && card.dataset.review === 'pending')
        || (filter === 'missing' && card.dataset.file === 'missing');
      const isVisible = matchesSearch && matchesFilter;

      card.classList.toggle('hidden', !isVisible);
      if (isVisible) visibleCount++;
    });

    document.getElementById('legal-results-count').textContent = `${visibleCount} dokumen`;
    document.getElementById('legal-filter-empty').classList.toggle('hidden', visibleCount > 0);
  }

  if (legalSearchInput && legalFilterSelect) {
    legalSearchInput.addEventListener('input', filterLegalDocuments);
    legalFilterSelect.addEventListener('change', filterLegalDocuments);
  }
</script>
@endpush
