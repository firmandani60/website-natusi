@extends('admin.layouts.app')
@section('title', 'Dokumen Legalitas')

@section('content')
<div class="space-y-6 animate-fade-in">
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] font-extrabold tracking-wider uppercase mb-2">
        <i data-lucide="badge-check" class="w-3.5 h-3.5"></i>
        ARSIP TERVERIFIKASI
      </div>
      <h1 class="text-2xl font-extrabold text-natusi-navy">Dokumen Legalitas Perusahaan</h1>
      <p class="text-sm text-slate-500 mt-0.5">Dokumen resmi CV Natusi Solusindo untuk verifikasi kerja sama bisnis dan tender pengadaan sistem TI.</p>
    </div>
    <button type="button" onclick="openElementModal('legal-upload-modal')"
            class="px-4 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold flex items-center gap-2 shadow-glow self-start sm:self-auto">
      <i data-lucide="upload-cloud" class="w-4 h-4"></i>
      Unggah Dokumen Baru
    </button>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
    @foreach($legalDocs as $doc)
      <div class="bg-white rounded-3xl p-5 border border-natusi-cardBorder shadow-card hover:shadow-xl transition-all flex flex-col justify-between">
        <div>
          <div class="h-44 rounded-2xl bg-[#EEF3FB] border border-blue-100 p-4 relative flex items-center justify-center overflow-hidden mb-4">
            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-white shadow-xs text-[10px] font-extrabold text-natusi-navy flex items-center gap-1.5">
              <span class="w-2 h-2 rounded-full bg-natusi-royal"></span>
              {{ $doc->authority }}
            </span>

            <div class="w-36 h-28 bg-white rounded-xl shadow-md border border-slate-200 p-3 flex flex-col justify-between transform -rotate-2 hover:rotate-0 transition-transform">
              <div class="flex items-center justify-between">
                <div class="w-6 h-6 rounded-full bg-blue-50 text-natusi-royal flex items-center justify-center">
                  <i data-lucide="award" class="w-3.5 h-3.5"></i>
                </div>
                <span class="text-[8px] font-extrabold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded">VERIFIED</span>
              </div>
              <div class="space-y-1">
                <div class="h-1.5 w-20 bg-natusi-navy/80 rounded-full"></div>
                <div class="h-1 w-24 bg-slate-200 rounded-full"></div>
                <div class="h-1 w-16 bg-slate-200 rounded-full"></div>
              </div>
              <div class="flex items-center justify-between border-t border-slate-100 pt-1.5">
                <span class="text-[7px] font-bold text-slate-400">CV NATUSI</span>
                <div class="w-4 h-4 rounded-full bg-amber-400/20 border border-amber-400 flex items-center justify-center">
                  <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                </div>
              </div>
            </div>
          </div>

          <div class="flex items-center justify-between gap-2 mb-2">
            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-extrabold">
              <i data-lucide="shield-check" class="w-3 h-3"></i> Terverifikasi
            </span>
            <span class="text-[11px] font-semibold text-slate-400">{{ $doc->file_size }}</span>
          </div>

          <h3 class="text-base font-extrabold text-natusi-navy">{{ $doc->title }}</h3>
          <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">{{ $doc->detail }}</p>
          <p class="text-[11px] text-slate-400 mt-2">Terbit: <strong class="text-slate-600">{{ $doc->issued_date }}</strong></p>
        </div>

        <div class="flex items-center justify-between gap-2 pt-4 mt-5 border-t border-slate-100">
          <button type="button" onclick='openLegalPreview(@json($doc), "{{ route("admin.legal.download", $doc) }}")'
                  class="flex-1 py-2 px-3 rounded-xl bg-natusi-ice hover:bg-natusi-royal text-natusi-navy hover:text-white text-xs font-bold flex items-center justify-center gap-1.5 transition-colors">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i> Pratinjau
          </button>
          <form action="{{ route('admin.legal.toggle', $doc) }}" method="POST">
            @csrf @method('PATCH')
            <button type="submit"
                    class="py-2 px-3 rounded-xl border text-xs font-bold transition-colors {{ $doc->is_public ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-slate-200 bg-slate-50 text-slate-500' }}">
              {{ $doc->is_public ? 'Publik' : 'Privat' }}
            </button>
          </form>
        </div>
      </div>
    @endforeach
  </div>
</div>

<!-- Modal Pratinjau Dokumen Legalitas -->
<div id="legal-preview-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-natusi-navy/60 backdrop-blur-xs">
  <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-xl overflow-hidden animate-fade-in">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
      <div>
        <h3 class="text-base font-extrabold text-natusi-navy">Pratinjau Dokumen Legalitas</h3>
        <p id="lp-sub" class="text-xs text-slate-500 mt-0.5"></p>
      </div>
      <button type="button" onclick="closeElementModal('legal-preview-modal')" class="p-2 rounded-xl text-slate-400 hover:text-slate-700"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>
    <div class="p-6 space-y-4">
      <div class="rounded-2xl border-2 border-dashed border-blue-200 bg-[#F8FAFF] p-6 text-center">
        <div class="w-14 h-14 rounded-2xl bg-natusi-navy text-white flex items-center justify-center mx-auto mb-3 shadow-md">
          <i data-lucide="file-check-2" class="w-7 h-7"></i>
        </div>
        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-extrabold mb-2">
          <i data-lucide="badge-check" class="w-3.5 h-3.5"></i> DOKUMEN SAH & TERVERIFIKASI
        </span>
        <h4 id="lp-title" class="text-lg font-extrabold text-natusi-navy"></h4>
        <p id="lp-num" class="text-xs font-bold text-natusi-royal mt-1"></p>
        <p id="lp-detail" class="text-xs text-slate-600 mt-3 max-w-md mx-auto leading-relaxed"></p>
        <div class="grid grid-cols-2 gap-3 mt-5 pt-4 border-t border-blue-100 text-left text-xs">
          <div class="p-3 rounded-xl bg-white border border-slate-200/80">
            <p class="text-[10px] font-bold text-slate-400 uppercase">Instansi Penerbit</p>
            <p id="lp-auth" class="font-bold text-natusi-navy mt-0.5"></p>
          </div>
          <div class="p-3 rounded-xl bg-white border border-slate-200/80">
            <p class="text-[10px] font-bold text-slate-400 uppercase">Tanggal Terbit</p>
            <p id="lp-date" class="font-bold text-natusi-navy mt-0.5"></p>
          </div>
        </div>
      </div>
      <div class="flex justify-end gap-2">
        <button type="button" onclick="closeElementModal('legal-preview-modal')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Tutup</button>
        <a id="lp-download" href="#" class="px-4 py-2 rounded-xl bg-natusi-royal text-white text-xs font-bold flex items-center gap-1.5">
          <i data-lucide="download" class="w-3.5 h-3.5"></i> Unduh PDF Arsip
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Modal Unggah Dokumen Baru -->
<div id="legal-upload-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-natusi-navy/60 backdrop-blur-xs">
  <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-xl overflow-hidden animate-fade-in">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
      <div>
        <h3 class="text-base font-extrabold text-natusi-navy">Unggah Dokumen Legalitas Baru</h3>
        <p class="text-xs text-slate-500 mt-0.5">Dokumen baru akan masuk ke Arsip Terverifikasi Natusi.</p>
      </div>
      <button type="button" onclick="closeElementModal('legal-upload-modal')" class="p-2 rounded-xl text-slate-400 hover:text-slate-700"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>
    <form action="{{ route('admin.legal.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
      @csrf
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Dokumen</label>
          <input name="title" required type="text" placeholder="Mis. NPWP Perusahaan / PKP" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Instansi Penerbit</label>
          <input name="authority" required type="text" placeholder="Mis. DJP / Kemenkeu" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none" />
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor Dokumen</label>
          <input name="number" required type="text" placeholder="Mis. 94.112.882.4-002.000" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Terbit</label>
          <input name="issued_date" required type="text" placeholder="Mis. 10 April 2021" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none" />
        </div>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Keterangan Verifikasi</label>
        <textarea name="detail" required rows="2" class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none"></textarea>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">File PDF / Scan Sertifikat (Opsional, maks 5MB)</label>
        <input name="document_file" type="file" accept=".pdf,.jpg,.jpeg,.png"
               class="w-full text-xs file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-blue-50 file:text-natusi-royal file:font-bold hover:file:bg-blue-100" />
      </div>
      <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
        <button type="button" onclick="closeElementModal('legal-upload-modal')" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold shadow-glow">Unggah & Verifikasi</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function openLegalPreview(doc, downloadUrl) {
    document.getElementById('lp-sub').textContent = `CV Natusi Solusindo • ${doc.file_size}`;
    document.getElementById('lp-title').textContent = doc.title;
    document.getElementById('lp-num').textContent = doc.number;
    document.getElementById('lp-detail').textContent = doc.detail;
    document.getElementById('lp-auth').textContent = doc.authority;
    document.getElementById('lp-date').textContent = doc.issued_date;
    document.getElementById('lp-download').href = downloadUrl;
    openElementModal('legal-preview-modal');
  }
</script>
@endpush
