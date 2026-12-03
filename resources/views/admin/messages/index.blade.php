@extends('admin.layouts.app')
@section('title', 'Pesan & Konsultasi')

@section('content')
<div class="space-y-5 animate-fade-in">
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
      <h1 class="text-2xl font-extrabold text-natusi-navy">Pesan & Konsultasi</h1>
      <p class="text-sm text-slate-500 mt-0.5">{{ $tab === 'section' ? 'Atur konten section Hubungi Kami yang tampil di landing page.' : 'Pesan dari formulir Hubungi Kami di landing page, termasuk pertanyaan tentang lowongan. Pesan WhatsApp tidak masuk ke kotak ini.' }}</p>
    </div>
    <div class="flex flex-wrap gap-2">
      <a href="{{ route('admin.messages.index') }}"
         class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all {{ $tab === 'inbox' ? 'bg-natusi-navy text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-blue-50' }}">
        Kotak Masuk
      </a>
      <a href="{{ route('admin.messages.index', ['tab' => 'section']) }}"
         class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all {{ $tab === 'section' ? 'bg-natusi-navy text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-blue-50' }}">
        Atur Section Landing Page
      </a>
    </div>
  </div>

  @if($tab === 'section')
    <form action="{{ route('admin.messages.section-content.update') }}" method="POST" class="space-y-5">
      @csrf
      @method('PUT')

      @if($errors->any())
        <div class="p-4 rounded-xl border border-rose-200 bg-rose-50 text-rose-800 text-sm">
          <p class="font-bold mb-1">Periksa kembali isian berikut:</p>
          <ul class="list-disc pl-5 space-y-0.5">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
          </ul>
        </div>
      @endif

      @php
        $sectionFieldGroups = [
          'Konten utama' => [
            'eyebrow' => 'Label kecil di atas judul',
            'title' => 'Judul section',
            'description' => 'Deskripsi section',
            'primary_button' => 'Teks tombol formulir',
            'whatsapp_button' => 'Teks tombol WhatsApp',
            'message_notice' => 'Keterangan pencatatan pesan',
            'commitment_notice' => 'Keterangan tambahan',
          ],
          'Ilustrasi di sisi kanan' => [
            'visual_label' => 'Label ilustrasi',
            'visual_value' => 'Teks utama ilustrasi',
            'visual_status' => 'Status ilustrasi',
            'visual_product' => 'Nama layanan/kartu',
            'visual_value_prop' => 'Deskripsi layanan/kartu',
            'visual_action_one' => 'Label aksi pertama',
            'visual_action_two' => 'Label aksi kedua',
            'visual_activity' => 'Label aktivitas',
            'visual_metric' => 'Teks keterangan aktivitas',
          ],
        ];
      @endphp

      <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 text-xs text-blue-900">
        Pilih satu bahasa untuk mengedit kontennya. Pengunjung akan melihat konten yang sesuai saat memilih bahasa di landing page. Pesan yang dikirim tetap masuk ke tab Kotak Masuk.
      </div>

      <div class="bg-white rounded-2xl border border-natusi-cardBorder shadow-card overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div>
            <h2 class="text-sm font-extrabold text-natusi-navy">Konten {{ $contactLocale === 'ID' ? 'Bahasa Indonesia' : 'English' }}</h2>
            <p class="text-xs text-slate-500 mt-1">Saat bahasa landing page diganti, konten untuk bahasa terpilih akan ditampilkan.</p>
          </div>
          <div class="inline-flex p-1 rounded-xl bg-natusi-ice border border-slate-200/80 self-start">
            @foreach(['ID' => 'Indonesia', 'EN' => 'English'] as $locale => $localeLabel)
              <a href="{{ route('admin.messages.index', ['tab' => 'section', 'lang' => $locale]) }}"
                 class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ $contactLocale === $locale ? 'bg-white text-natusi-royal shadow-xs' : 'text-slate-500 hover:text-natusi-navy' }}">
                {{ $localeLabel }}
              </a>
            @endforeach
          </div>
        </div>
        <div class="p-5 space-y-5">
          <input type="hidden" name="locale" value="{{ $contactLocale }}">
          @foreach($sectionFieldGroups as $groupTitle => $fields)
            <section class="space-y-3">
              <h3 class="text-xs font-extrabold uppercase tracking-wide text-natusi-royal">{{ $groupTitle }}</h3>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($fields as $field => $label)
                  <div class="{{ $field === 'description' ? 'md:col-span-2' : '' }}">
                    <label for="contact-{{ strtolower($contactLocale) }}-{{ $field }}" class="block text-xs font-bold text-slate-700 mb-1.5">{{ $label }}</label>
                    @if($field === 'description')
                      <textarea id="contact-{{ strtolower($contactLocale) }}-{{ $field }}" name="contact_section[{{ $field }}]" rows="3" required maxlength="2000"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal">{{ old("contact_section.$field", $contactSection[$field]) }}</textarea>
                    @else
                      <input id="contact-{{ strtolower($contactLocale) }}-{{ $field }}" name="contact_section[{{ $field }}]" type="text" required maxlength="180"
                             value="{{ old("contact_section.$field", $contactSection[$field]) }}"
                             class="w-full px-3.5 py-2.5 rounded-xl bg-natusi-ice border border-slate-200 text-sm outline-none focus:bg-white focus:border-natusi-royal">
                    @endif
                  </div>
                @endforeach
              </div>
            </section>
          @endforeach
        </div>
      </div>

      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <a href="{{ route('home') }}#kontak" target="_blank" rel="noopener"
           class="text-xs font-bold text-natusi-royal hover:text-natusi-royalDark inline-flex items-center gap-1.5">
          <i data-lucide="external-link" class="w-4 h-4"></i> Pratinjau section di landing page
        </a>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold inline-flex items-center justify-center gap-2 shadow-glow">
          <i data-lucide="save" class="w-4 h-4"></i> Simpan Konten Section
        </button>
      </div>
    </form>
  @else
  <div class="flex flex-wrap gap-1.5">
    @foreach($filters as $f)
      <a href="{{ route('admin.messages.index', ['status' => $f]) }}"
         class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all {{ $statusFilter === $f ? 'bg-natusi-navy text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-blue-50' }}">
        {{ $f }}
      </a>
    @endforeach
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
    <!-- Daftar Pesan Kiri -->
    <div class="lg:col-span-5 bg-white rounded-2xl border border-natusi-cardBorder shadow-card overflow-hidden">
      <div class="px-4 py-3 bg-slate-50/80 border-b border-slate-100 text-xs font-bold text-slate-500 flex items-center justify-between">
        <span>Kotak Masuk ({{ $messages->count() }})</span>
        <span class="text-natusi-royal">Urutan Terbaru</span>
      </div>
      <div class="divide-y divide-slate-100 max-h-[600px] overflow-y-auto">
        @forelse($messages as $m)
          @php $isSel = $selected && $selected->id === $m->id; @endphp
          <a href="{{ route('admin.messages.index', ['status' => $statusFilter, 'selected' => $m->id]) }}"
             class="block w-full text-left p-4 transition-colors {{ $isSel ? 'bg-blue-50/80 border-l-4 border-natusi-royal' : 'hover:bg-slate-50 border-l-4 border-transparent' }}">
            <div class="flex items-start justify-between gap-2">
              <div class="min-w-0">
                <p class="text-xs font-extrabold text-natusi-navy truncate">{{ $m->sender }}</p>
                <p class="text-[11px] font-semibold text-natusi-royal truncate">{{ $m->company }}</p>
              </div>
              @if($m->status === 'Belum Dibaca')
                <span class="px-2.5 py-1 rounded-full bg-rose-50 text-rose-600 text-[10px] font-extrabold whitespace-nowrap">Belum Dibaca</span>
              @elseif($m->status === 'Diproses')
                <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[10px] font-extrabold whitespace-nowrap">Diproses</span>
              @else
                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-extrabold whitespace-nowrap">Selesai</span>
              @endif
            </div>
            <p class="text-xs font-bold text-slate-700 mt-2 line-clamp-1">{{ $m->subject }}</p>
            <p class="text-[11px] text-slate-500 mt-1 line-clamp-2">{{ $m->body }}</p>
            <div class="flex items-center justify-between mt-2.5 text-[10px] text-slate-400">
              <span>{{ $m->service }}</span>
              <span>{{ $m->created_at->format('d M Y, H:i') }}</span>
            </div>
          </a>
        @empty
          <div class="p-8 text-center text-xs text-slate-400">Tidak ada pesan dengan status ini.</div>
        @endforelse
      </div>
    </div>

    <!-- Detail Baca & Balas Cepat Kanan -->
    <div class="lg:col-span-7 bg-white rounded-2xl border border-natusi-cardBorder shadow-card overflow-hidden">
      @if($selected)
        <div class="p-5 sm:p-6 border-b border-slate-100 bg-slate-50/50">
          <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
            <div>
              <span class="inline-block px-2.5 py-0.5 rounded-md bg-blue-100/80 text-natusi-royal text-[10px] font-extrabold mb-2">{{ $selected->source }}</span>
              <h2 class="text-lg font-extrabold text-natusi-navy">{{ $selected->subject }}</h2>
              <p class="text-xs text-slate-500 mt-1">
                Dari <strong class="text-slate-700">{{ $selected->sender }}</strong> • {{ $selected->company }} • {{ $selected->created_at->format('d M Y, H:i') }}
              </p>
            </div>
            <form action="{{ route('admin.messages.status', $selected) }}" method="POST" class="shrink-0">
              @csrf @method('PATCH')
              <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Status Penanganan</label>
              <select name="status" onchange="this.form.submit()"
                      class="px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-natusi-navy outline-none focus:border-natusi-royal">
                @foreach(['Belum Dibaca', 'Diproses', 'Selesai'] as $st)
                  <option value="{{ $st }}" {{ $selected->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
              </select>
            </form>
          </div>

          <div class="flex flex-wrap gap-2 mt-4 pt-3.5 border-t border-slate-200/70 text-[11px]">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200 font-semibold text-slate-700">
              <i data-lucide="mail" class="w-3.5 h-3.5 text-natusi-royal"></i> {{ $selected->email }}
            </span>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200 font-semibold text-slate-700">
              <i data-lucide="phone" class="w-3.5 h-3.5 text-emerald-600"></i> {{ $selected->phone }}
            </span>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-50 text-natusi-royal font-bold">
              <i data-lucide="layers" class="w-3.5 h-3.5"></i> {{ $selected->service }}
            </span>
          </div>
        </div>

        <div class="p-5 sm:p-6 space-y-5">
          <div class="p-4 rounded-2xl bg-natusi-ice/80 border border-slate-200/60 text-sm text-slate-700 whitespace-pre-line leading-relaxed">{{ $selected->body }}</div>

          @if($selected->replies->isNotEmpty())
            <div class="space-y-3">
              <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Riwayat Tindak Lanjut Tim Natusi</p>
              @foreach($selected->replies as $r)
                <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200/70">
                  <div class="flex items-center justify-between text-[11px] mb-1.5">
                    <span class="font-extrabold text-natusi-navy">{{ $r->replied_by }} <span class="font-semibold text-natusi-royal">via {{ $r->channel }}</span></span>
                    <span class="text-slate-400">{{ $r->created_at->format('d M Y, H:i') }}</span>
                  </div>
                  <p class="text-xs text-slate-700 leading-relaxed">{{ $r->body }}</p>
                </div>
              @endforeach
            </div>
          @endif

          <form action="{{ route('admin.messages.reply', $selected) }}" method="POST" class="pt-4 border-t border-slate-100 space-y-3">
            @csrf
            <label class="block text-xs font-extrabold text-natusi-navy">Balas Cepat ke {{ $selected->sender }}</label>
            <textarea name="body" required rows="3"
                      placeholder="Tulis balasan konsultasi, jadwal meeting, atau informasi penawaran..."
                      class="w-full px-4 py-3 rounded-2xl bg-natusi-ice border border-slate-200 text-xs text-slate-700 focus:bg-white focus:border-natusi-royal outline-none"></textarea>
            <div class="flex flex-wrap items-center justify-between gap-2.5">
              <p class="text-[11px] text-slate-400">Balasan otomatis mengubah status menjadi <strong>Diproses</strong>.</p>
              <div class="flex flex-wrap gap-2">
                <button type="submit" name="channel" value="Email"
                        class="px-4 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold flex items-center gap-1.5 shadow-sm">
                  <i data-lucide="send" class="w-3.5 h-3.5"></i> Balas via Email
                </button>
                <button type="submit" name="channel" value="WhatsApp"
                        class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-sm">
                  <i data-lucide="message-circle" class="w-3.5 h-3.5"></i> Chat WhatsApp
                </button>
              </div>
            </div>
          </form>
        </div>
      @else
        <div class="p-12 text-center text-sm text-slate-400">Pilih pesan di sebelah kiri untuk membaca detailnya.</div>
      @endif
    </div>
  </div>
  @endif
</div>
@endsection
