@extends('admin.layouts.app')
@section('title', 'Pesan & Konsultasi')

@section('content')
<div class="space-y-5 animate-fade-in">
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
      <h1 class="text-2xl font-extrabold text-natusi-navy">Pesan & Konsultasi</h1>
      <p class="text-sm text-slate-500 mt-0.5">Kelola pesan masuk dari Hubungi Kami dan CTA "Siap Digitalkan Bisnis Anda?" (target respons &lt; 15 menit).</p>
    </div>
    <div class="flex flex-wrap gap-1.5">
      @foreach($filters as $f)
        <a href="{{ route('admin.messages.index', ['status' => $f]) }}"
           class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all {{ $statusFilter === $f ? 'bg-natusi-navy text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-blue-50' }}">
          {{ $f }}
        </a>
      @endforeach
    </div>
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
</div>
@endsection
