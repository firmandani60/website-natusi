@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
@php($adminEnglish = session('cms_lang', 'ID') === 'EN')
<div class="space-y-6 animate-fade-in">
  <!-- Header Sambutan -->
  <div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">
    <div>
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-200/70 text-natusi-royal text-[11px] font-bold mb-2">
        <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
        {{ $adminEnglish ? 'NATUSI WEBSITE PERFORMANCE OVERVIEW' : 'RINGKASAN PERFORMA WEBSITE NATUSI' }}
      </div>
      <h1 class="text-2xl sm:text-3xl font-extrabold leading-tight text-natusi-navy tracking-tight">
        {{ $adminEnglish ? 'Welcome, ' : 'Selamat Datang, ' }}{{ auth()->user()->name }}
      </h1>
      <p class="mt-1 max-w-3xl text-sm leading-6 text-slate-500">
        {{ $adminEnglish ? 'Track website traffic, IT consultation requests, internship and bootcamp applicants, and CV Natusi Solusindo content updates.' : 'Pantau trafik pengunjung, permintaan konsultasi IT, pendaftar Magang & BootCamp, serta pembaruan konten CV Natusi Solusindo.' }}
      </p>
    </div>
    <div class="flex flex-col items-stretch gap-2.5 sm:flex-row sm:flex-wrap sm:items-center">
      <a href="{{ route('admin.home-about.index') }}"
         class="flex items-center justify-center gap-2 whitespace-nowrap rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-natusi-navy shadow-soft transition-all hover:border-natusi-royal">
        <i data-lucide="edit-3" class="w-4 h-4 text-natusi-royal"></i>
        {{ $adminEnglish ? 'Edit Home Content' : 'Edit Konten Beranda' }}
      </a>
      <a href="{{ route('admin.education.index', ['tab' => 'cards']) }}"
         class="inline-flex min-h-11 items-center justify-center gap-2.5 whitespace-nowrap rounded-xl border border-blue-200 bg-blue-50 px-4 py-2.5 text-xs font-bold text-blue-800 transition-colors hover:border-blue-300 hover:bg-blue-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
        <i data-lucide="layout-grid" class="h-4 w-4 text-blue-600"></i>
        <span>{{ $adminEnglish ? 'Manage Education Cards' : 'Kelola Kartu Edukasi' }}</span>
        <i data-lucide="arrow-right" class="h-3.5 w-3.5 text-blue-500"></i>
      </a>
      <a href="{{ route('admin.portfolio.index', ['add' => 1]) }}"
         class="flex items-center justify-center gap-2 whitespace-nowrap rounded-xl bg-natusi-royal px-4 py-2.5 text-xs font-bold text-white shadow-glow transition-all hover:bg-natusi-royalDark">
        <i data-lucide="plus" class="w-4 h-4"></i>
        {{ $adminEnglish ? 'Add Portfolio' : 'Tambah Portofolio' }}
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
        @if($visitorGrowth === null)
          <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">
            {{ $adminEnglish ? 'No comparison yet' : 'Belum ada pembanding' }}
          </span>
        @else
          <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full {{ $visitorGrowth > 0 ? 'bg-emerald-50 text-emerald-700' : ($visitorGrowth < 0 ? 'bg-rose-50 text-rose-600' : 'bg-slate-100 text-slate-600') }} text-[11px] font-bold">
            {{ $visitorGrowth > 0 ? '+' : '' }}{{ number_format($visitorGrowth, 1, ',', '.') }}%
          </span>
        @endif
      </div>
      <p class="text-xs font-semibold text-slate-500 mt-4">{{ $adminEnglish ? 'Unique Visitor Sessions This Month' : 'Sesi Pengunjung Unik Bulan Ini' }}</p>
      <h3 class="text-2xl sm:text-3xl font-extrabold text-natusi-navy mt-1">{{ number_format($visitorsThisMonth, 0, ',', '.') }}</h3>
      <p class="text-[11px] text-slate-400 mt-1.5">{{ $adminEnglish ? 'vs ' : 'vs ' }}{{ number_format($visitorsPreviousPeriod, 0, ',', '.') }} {{ $adminEnglish ? 'sessions in the same period last month' : 'sesi pada periode yang sama bulan lalu' }}</p>
    </div>

    <a href="{{ route('admin.messages.index') }}" class="block bg-white rounded-2xl p-5 border border-natusi-cardBorder shadow-card hover:border-blue-300 hover:shadow-lg transition-all">
      <div class="flex items-start justify-between">
        <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
          <i data-lucide="message-square-dot" class="w-5 h-5"></i>
        </div>
        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-rose-50 text-rose-600 text-[11px] font-bold">{{ $unreadMsgs }} {{ $adminEnglish ? 'Unread' : 'Belum Dibaca' }}</span>
      </div>
      <p class="text-xs font-semibold text-slate-500 mt-4">{{ $adminEnglish ? 'New Consultation Requests' : 'Permintaan Konsultasi Baru' }}</p>
      <h3 class="text-2xl sm:text-3xl font-extrabold text-natusi-navy mt-1">{{ number_format($newConsultationsThisMonth, 0, ',', '.') }}</h3>
      <p class="text-[11px] text-slate-400 mt-1.5">Pesan dari formulir Hubungi Kami landing page</p>
    </a>

    <a href="{{ route('admin.education.index') }}" class="block bg-white rounded-2xl p-5 border border-natusi-cardBorder shadow-card hover:border-blue-300 hover:shadow-lg transition-all">
      <div class="flex items-start justify-between">
        <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
          <i data-lucide="graduation-cap" class="w-5 h-5"></i>
        </div>
        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-50 text-natusi-royal text-[11px] font-bold">{{ number_format($newApplicantsThisMonth, 0, ',', '.') }} Baru Bulan Ini</span>
      </div>
      <p class="text-xs font-semibold text-slate-500 mt-4">{{ $adminEnglish ? 'Internship & Bootcamp Applicants' : 'Pendaftar Magang & BootCamp' }}</p>
      <h3 class="text-2xl sm:text-3xl font-extrabold text-natusi-navy mt-1">{{ number_format($totalApplicants, 0, ',', '.') }}</h3>
      <p class="text-[11px] text-slate-400 mt-1.5">{{ number_format($activeApplicants, 0, ',', '.') }} pendaftar aktif sedang diseleksi</p>
    </a>

    <a href="{{ route('admin.portfolio.index') }}" class="block bg-gradient-to-br from-natusi-navy to-natusi-navyLight rounded-2xl p-5 text-white shadow-card hover:shadow-xl transition-all relative overflow-hidden">
      <div class="absolute -right-6 -bottom-6 w-28 h-28 rounded-full bg-natusi-royal/25 blur-xl"></div>
      <div class="flex items-start justify-between relative z-10">
        <div class="w-11 h-11 rounded-xl bg-white/15 text-blue-200 flex items-center justify-center border border-white/15">
          <i data-lucide="briefcase" class="w-5 h-5"></i>
        </div>
        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-natusi-royal/40 text-blue-100 border border-blue-400/30 text-[11px] font-bold">{{ $activePortfolios }} Tayang</span>
      </div>
      <p class="text-xs font-medium text-blue-200/80 mt-4 relative z-10">{{ $adminEnglish ? 'Active Portfolio Projects' : 'Proyek Portofolio Aktif' }}</p>
      <h3 class="text-2xl sm:text-3xl font-extrabold text-white mt-1 relative z-10">{{ $totalPortfolios }} Proyek</h3>
      <p class="text-[11px] text-blue-200/75 mt-1.5 relative z-10">{{ number_format($activePortfolios, 0, ',', '.') }} dari {{ number_format($totalPortfolios, 0, ',', '.') }} proyek dipublikasikan</p>
    </a>
  </div>

  <!-- Grafik Interaktif + Aktivitas Update -->
  <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <div class="xl:col-span-2 bg-white rounded-2xl p-5 sm:p-6 border border-natusi-cardBorder shadow-card">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <div>
          <h2 class="text-base font-extrabold text-natusi-navy">{{ $adminEnglish ? 'Visitors & Contact Messages' : 'Pengunjung & Pesan Kontak' }}</h2>
          <p class="text-xs text-slate-500 mt-0.5">{{ $adminEnglish ? 'Unique visitors and messages submitted through the contact form' : 'Perbandingan pengunjung unik dan pesan yang dikirim lewat formulir kontak' }}</p>
        </div>
        <div class="inline-flex p-1 rounded-xl bg-natusi-ice border border-slate-200/80 self-start">
          <a href="{{ route('admin.dashboard', ['range' => '6m']) }}"
             class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ $chartRange === '6m' ? 'bg-white text-natusi-royal shadow-xs' : 'text-slate-500 hover:text-natusi-navy' }}">
            {{ $adminEnglish ? '6 Months' : '6 Bulan' }}
          </a>
          <a href="{{ route('admin.dashboard', ['range' => '1y']) }}"
             class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ $chartRange === '1y' ? 'bg-white text-natusi-royal shadow-xs' : 'text-slate-500 hover:text-natusi-navy' }}">
            {{ $adminEnglish ? '1 Year' : '1 Tahun' }}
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
          <h2 class="text-base font-extrabold text-natusi-navy">{{ $adminEnglish ? 'Content Update Activity' : 'Aktivitas Update Konten' }}</h2>
          <p class="text-xs text-slate-500 mt-0.5">{{ $adminEnglish ? 'Latest CMS changes' : 'Riwayat perubahan CMS terbaru' }}</p>
        </div>
        <span class="w-8 h-8 rounded-xl bg-natusi-ice text-natusi-royal flex items-center justify-center">
          <i data-lucide="activity" class="w-4 h-4"></i>
        </span>
      </div>
      <div class="max-h-72 min-h-0 space-y-4 overflow-y-auto overscroll-contain pr-2">
        @if($activities->isEmpty())
          <div class="h-full min-h-32 flex flex-col items-center justify-center text-center border border-dashed border-slate-200 rounded-xl px-4 py-6">
            <i data-lucide="history" class="w-7 h-7 text-slate-300 mb-2"></i>
            <p class="text-xs font-bold text-slate-500">{{ $adminEnglish ? 'No content updates yet' : 'Belum ada aktivitas update konten' }}</p>
            <p class="text-[11px] text-slate-400 mt-1">{{ $adminEnglish ? 'Activity will appear after an administrator updates CMS content.' : 'Aktivitas akan muncul setelah admin mengubah konten CMS.' }}</p>
          </div>
        @else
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
        @endif
      </div>
    </div>
  </div>

  <!-- Tabel Pesan Konsultasi Terbaru -->
  <div class="bg-white rounded-2xl border border-natusi-cardBorder shadow-card overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
      <div>
        <h2 class="text-base font-extrabold text-natusi-navy">{{ $adminEnglish ? 'Latest Consultation Messages' : 'Pesan Konsultasi Terbaru' }}</h2>
        <p class="text-xs text-slate-500">Pesan dari modal Hubungi Kami di landing page; pesan WhatsApp tidak tercatat di sini.</p>
      </div>
      <a href="{{ route('admin.messages.index') }}" class="text-xs font-bold text-natusi-royal hover:text-natusi-royalDark flex items-center gap-1 self-start sm:self-auto">
        {{ $adminEnglish ? 'Open Inbox' : 'Buka Kotak Masuk' }} <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
      </a>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100">
            <th class="px-6 py-3.5">{{ $adminEnglish ? 'Sender / Company' : 'Pengirim / Perusahaan' }}</th>
            <th class="px-6 py-3.5">{{ $adminEnglish ? 'Service Needed' : 'Kebutuhan Layanan' }}</th>
            <th class="px-6 py-3.5">{{ $adminEnglish ? 'CTA Source' : 'Sumber CTA' }}</th>
            <th class="px-6 py-3.5">{{ $adminEnglish ? 'Date' : 'Waktu' }}</th>
            <th class="px-6 py-3.5">{{ $adminEnglish ? 'Status' : 'Status' }}</th>
            <th class="px-6 py-3.5 text-right">{{ $adminEnglish ? 'Action' : 'Aksi' }}</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-xs">
          @if($latestMessages->isEmpty())
            <tr>
              <td colspan="6" class="px-6 py-10 text-center">
                <i data-lucide="inbox" class="w-7 h-7 text-slate-300 mx-auto mb-2"></i>
                <p class="text-xs font-bold text-slate-500">{{ $adminEnglish ? 'No consultation messages yet' : 'Belum ada pesan konsultasi' }}</p>
                <p class="text-[11px] text-slate-400 mt-1">{{ $adminEnglish ? 'Messages submitted through the Contact Us page will appear here.' : 'Pesan dari halaman Hubungi Kami akan muncul di sini.' }}</p>
              </td>
            </tr>
          @else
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
                  <span class="px-2.5 py-1 rounded-full bg-rose-50 text-rose-600 text-[10px] font-extrabold">{{ $adminEnglish ? 'Unread' : 'Belum Dibaca' }}</span>
                @elseif($m->status === 'Diproses')
                  <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[10px] font-extrabold">{{ $adminEnglish ? 'In Progress' : 'Diproses' }}</span>
                @else
                  <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-extrabold">{{ $adminEnglish ? 'Completed' : 'Selesai' }}</span>
                @endif
              </td>
              <td class="px-6 py-4 text-right">
                <a href="{{ route('admin.messages.index', ['selected' => $m->id]) }}"
                   class="px-3 py-1.5 rounded-lg bg-natusi-ice hover:bg-natusi-royal text-natusi-royal hover:text-white font-bold transition-colors">
                  {{ $adminEnglish ? 'Review' : 'Tinjau' }}
                </a>
              </td>
            </tr>
          @endforeach
          @endif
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
            label: @json($adminEnglish ? 'Website Visitors' : 'Pengunjung Website'),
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
            label: @json($adminEnglish ? 'Contact Form Messages' : 'Pesan Formulir Kontak'),
            data: chartData.messages,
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
