@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="space-y-6 animate-fade-in">
  <!-- Header Sambutan -->
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-200/70 text-natusi-royal text-[11px] font-bold mb-2">
        <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
        RINGKASAN PERFORMA WEBSITE NATUSI
      </div>
      <h1 class="text-2xl sm:text-3xl font-extrabold text-natusi-navy tracking-tight">
        Selamat Datang, {{ auth()->user()->name }}
      </h1>
      <p class="text-sm text-slate-500 mt-1">
        Pantau trafik pengunjung, permintaan konsultasi IT, pendaftar Magang & BootCamp, serta pembaruan konten CV Natusi Solusindo.
      </p>
    </div>
    <div class="flex flex-wrap items-center gap-2.5">
      <a href="{{ route('admin.home-about.index') }}"
         class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:border-natusi-royal text-natusi-navy text-xs font-bold flex items-center gap-2 shadow-soft transition-all">
        <i data-lucide="edit-3" class="w-4 h-4 text-natusi-royal"></i>
        Edit Konten Beranda
      </a>
      <a href="{{ route('admin.portfolio.index', ['add' => 1]) }}"
         class="px-4 py-2.5 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold flex items-center gap-2 shadow-glow transition-all">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Tambah Portofolio
      </a>
    </div>
  </div>

  <!-- 4 Kartu KPI -->
  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
    <div class="bg-white rounded-2xl p-5 border border-natusi-cardBorder shadow-card hover:shadow-lg transition-shadow">
      <div class="flex items-start justify-between">
        <div class="w-11 h-11 rounded-xl bg-blue-50 text-natusi-royal flex items-center justify-center">
          <i data-lucide="trending-up" class="w-5 h-5"></i>
        </div>
        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold">+18.4%</span>
      </div>
      <p class="text-xs font-semibold text-slate-500 mt-4">Total Pengunjung Bulan Ini</p>
      <h3 class="text-2xl sm:text-3xl font-extrabold text-natusi-navy mt-1">24.890</h3>
      <p class="text-[11px] text-slate-400 mt-1.5">vs 21.020 pengunjung bulan lalu</p>
    </div>

    <a href="{{ route('admin.messages.index') }}" class="block bg-white rounded-2xl p-5 border border-natusi-cardBorder shadow-card hover:border-blue-300 hover:shadow-lg transition-all">
      <div class="flex items-start justify-between">
        <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
          <i data-lucide="message-square-dot" class="w-5 h-5"></i>
        </div>
        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-rose-50 text-rose-600 text-[11px] font-bold">{{ $unreadMsgs }} Belum Dibaca</span>
      </div>
      <p class="text-xs font-semibold text-slate-500 mt-4">Permintaan Konsultasi Baru</p>
      <h3 class="text-2xl sm:text-3xl font-extrabold text-natusi-navy mt-1">38</h3>
      <p class="text-[11px] text-slate-400 mt-1.5">Rata-rata respons: <strong class="text-emerald-600">11 menit</strong></p>
    </a>

    <a href="{{ route('admin.education.index') }}" class="block bg-white rounded-2xl p-5 border border-natusi-cardBorder shadow-card hover:border-blue-300 hover:shadow-lg transition-all">
      <div class="flex items-start justify-between">
        <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
          <i data-lucide="graduation-cap" class="w-5 h-5"></i>
        </div>
        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-50 text-natusi-royal text-[11px] font-bold">Batch 14 Aktif</span>
      </div>
      <p class="text-xs font-semibold text-slate-500 mt-4">Pendaftar Magang & BootCamp</p>
      <h3 class="text-2xl sm:text-3xl font-extrabold text-natusi-navy mt-1">{{ 142 + $totalApplicants }}</h3>
      <p class="text-[11px] text-slate-400 mt-1.5">{{ $totalApplicants }} pendaftar aktif sedang diseleksi</p>
    </a>

    <a href="{{ route('admin.portfolio.index') }}" class="block bg-gradient-to-br from-natusi-navy to-natusi-navyLight rounded-2xl p-5 text-white shadow-card hover:shadow-xl transition-all relative overflow-hidden">
      <div class="absolute -right-6 -bottom-6 w-28 h-28 rounded-full bg-natusi-royal/25 blur-xl"></div>
      <div class="flex items-start justify-between relative z-10">
        <div class="w-11 h-11 rounded-xl bg-white/15 text-blue-200 flex items-center justify-center border border-white/15">
          <i data-lucide="briefcase" class="w-5 h-5"></i>
        </div>
        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-natusi-royal/40 text-blue-100 border border-blue-400/30 text-[11px] font-bold">{{ $activePortfolios }} Tayang</span>
      </div>
      <p class="text-xs font-medium text-blue-200/80 mt-4 relative z-10">Proyek Portofolio Aktif</p>
      <h3 class="text-2xl sm:text-3xl font-extrabold text-white mt-1 relative z-10">{{ $totalPortfolios }} Proyek</h3>
      <p class="text-[11px] text-blue-200/75 mt-1.5 relative z-10">Termasuk Distribusi Sinar Jaya & Agro Gemilang</p>
    </a>
  </div>

  <!-- Grafik Interaktif + Aktivitas Update -->
  <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <div class="xl:col-span-2 bg-white rounded-2xl p-5 sm:p-6 border border-natusi-cardBorder shadow-card">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <div>
          <h2 class="text-base font-extrabold text-natusi-navy">Tren Pengunjung & Konversi Konsultasi</h2>
          <p class="text-xs text-slate-500 mt-0.5">Perbandingan trafik website perusahaan dan leads masuk via formulir & WhatsApp</p>
        </div>
        <div class="inline-flex p-1 rounded-xl bg-natusi-ice border border-slate-200/80 self-start">
          <a href="{{ route('admin.dashboard', ['range' => '6m']) }}"
             class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ $chartRange === '6m' ? 'bg-white text-natusi-royal shadow-xs' : 'text-slate-500 hover:text-natusi-navy' }}">
            6 Bulan
          </a>
          <a href="{{ route('admin.dashboard', ['range' => '1y']) }}"
             class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ $chartRange === '1y' ? 'bg-white text-natusi-royal shadow-xs' : 'text-slate-500 hover:text-natusi-navy' }}">
            1 Tahun
          </a>
        </div>
      </div>
      <div class="relative h-72 w-full">
        <canvas id="trafficChart"></canvas>
      </div>
    </div>

    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-natusi-cardBorder shadow-card flex flex-col">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h2 class="text-base font-extrabold text-natusi-navy">Aktivitas Update Konten</h2>
          <p class="text-xs text-slate-500 mt-0.5">Riwayat perubahan CMS terbaru</p>
        </div>
        <span class="w-8 h-8 rounded-xl bg-natusi-ice text-natusi-royal flex items-center justify-center">
          <i data-lucide="activity" class="w-4 h-4"></i>
        </span>
      </div>
      <div class="space-y-4 flex-1 overflow-y-auto pr-1">
        @foreach($activities as $idx => $act)
          <div class="flex gap-3 relative">
            @if(!$loop->last)
              <span class="absolute left-[13px] top-7 bottom-[-16px] w-px bg-slate-200"></span>
            @endif
            <div class="w-7 h-7 rounded-full bg-blue-50 border border-blue-200 text-natusi-royal flex items-center justify-center shrink-0 mt-0.5">
              <span class="w-2 h-2 rounded-full bg-natusi-royal"></span>
            </div>
            <div class="min-w-0 flex-1">
              <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-bold text-natusi-navy">{{ $act->user_name }}</span>
                <span class="px-2 py-0.5 rounded-md bg-natusi-ice text-natusi-royal text-[10px] font-bold">{{ $act->badge }}</span>
              </div>
              <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ $act->action }}</p>
              <p class="text-[10px] text-slate-400 mt-1">{{ $act->created_at->diffForHumans() }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <!-- Tabel Pesan Konsultasi Terbaru -->
  <div class="bg-white rounded-2xl border border-natusi-cardBorder shadow-card overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
      <div>
        <h2 class="text-base font-extrabold text-natusi-navy">Pesan Konsultasi Terbaru</h2>
        <p class="text-xs text-slate-500">Leads masuk dari halaman Hubungi Kami & CTA "Siap Digitalkan Bisnis Anda?"</p>
      </div>
      <a href="{{ route('admin.messages.index') }}" class="text-xs font-bold text-natusi-royal hover:text-natusi-royalDark flex items-center gap-1 self-start sm:self-auto">
        Buka Kotak Masuk <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
      </a>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100">
            <th class="px-6 py-3.5">Pengirim / Perusahaan</th>
            <th class="px-6 py-3.5">Kebutuhan Layanan</th>
            <th class="px-6 py-3.5">Sumber CTA</th>
            <th class="px-6 py-3.5">Waktu</th>
            <th class="px-6 py-3.5">Status</th>
            <th class="px-6 py-3.5 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-xs">
          @foreach($latestMessages as $m)
            <tr class="hover:bg-blue-50/40 transition-colors">
              <td class="px-6 py-4">
                <p class="font-bold text-natusi-navy">{{ $m->sender }}</p>
                <p class="text-[11px] text-slate-500">{{ $m->company }}</p>
              </td>
              <td class="px-6 py-4 font-semibold text-slate-700">{{ $m->service }}</td>
              <td class="px-6 py-4 text-slate-500">{{ $m->source }}</td>
              <td class="px-6 py-4 text-slate-500 whitespace-nowrap">{{ $m->created_at->format('d M Y, H:i') }}</td>
              <td class="px-6 py-4">
                @if($m->status === 'Belum Dibaca')
                  <span class="px-2.5 py-1 rounded-full bg-rose-50 text-rose-600 text-[10px] font-extrabold">Belum Dibaca</span>
                @elseif($m->status === 'Diproses')
                  <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[10px] font-extrabold">Diproses</span>
                @else
                  <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-extrabold">Selesai</span>
                @endif
              </td>
              <td class="px-6 py-4 text-right">
                <a href="{{ route('admin.messages.index', ['selected' => $m->id]) }}"
                   class="px-3 py-1.5 rounded-lg bg-natusi-ice hover:bg-natusi-royal text-natusi-royal hover:text-white font-bold transition-colors">
                  Tinjau
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('trafficChart');
    if (!ctx) return;
    const chartData = @json($chartData);
    const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 280);
    gradient.addColorStop(0, 'rgba(37, 99, 235, 0.25)');
    gradient.addColorStop(1, 'rgba(37, 99, 235, 0.01)');

    new Chart(ctx, {
      type: 'line',
      data: {
        labels: chartData.labels,
        datasets: [
          {
            label: 'Pengunjung Website',
            data: chartData.visitors,
            borderColor: '#2563EB',
            backgroundColor: gradient,
            borderWidth: 3,
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#FFFFFF',
            pointBorderColor: '#2563EB',
            pointBorderWidth: 2.5,
            pointRadius: 4,
            pointHoverRadius: 6,
            yAxisID: 'y'
          },
          {
            label: 'Konversi Konsultasi',
            data: chartData.leads,
            borderColor: '#091843',
            backgroundColor: '#091843',
            borderWidth: 2.5,
            borderDash: [5, 4],
            tension: 0.35,
            fill: false,
            pointBackgroundColor: '#091843',
            pointRadius: 4,
            yAxisID: 'y1'
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
          legend: { position: 'top', align: 'end', labels: { usePointStyle: true, boxWidth: 8, font: { family: '"Plus Jakarta Sans"', size: 12, weight: '600' } } },
          tooltip: { backgroundColor: '#091843', padding: 12, cornerRadius: 12 }
        },
        scales: {
          x: { grid: { display: false }, ticks: { color: '#64748B', font: { size: 11, weight: '600' } } },
          y: { position: 'left', grid: { color: '#F1F5F9' }, ticks: { color: '#64748B', font: { size: 11 } } },
          y1: { position: 'right', grid: { drawOnChartArea: false }, ticks: { color: '#091843', font: { size: 11, weight: '600' } } }
        }
      }
    });
  });
</script>
@endpush
