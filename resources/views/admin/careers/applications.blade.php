@extends('admin.layouts.app')
@section('title', 'Lamaran Masuk')

@section('content')
<div class="space-y-6 animate-fade-in">
  <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
      <a href="{{ route('admin.careers.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-natusi-royal hover:text-natusi-navy">
        <i data-lucide="arrow-left" class="h-4 w-4"></i>
        Kembali ke lowongan
      </a>
      <h1 class="mt-2 text-2xl font-extrabold text-natusi-navy">Lamaran Masuk</h1>
      <p class="mt-1 text-sm text-slate-500">Tinjau data pelamar, unduh CV secara privat, dan perbarui status seleksi.</p>
    </div>
    <span class="inline-flex items-center gap-2 self-start rounded-xl border border-blue-100 bg-blue-50 px-4 py-2.5 text-sm font-bold text-blue-800">
      <i data-lucide="users" class="h-4 w-4"></i>
      {{ $applications->count() }} lamaran
    </span>
  </div>

  @if($applications->isEmpty())
    <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center shadow-soft">
      <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
        <i data-lucide="inbox" class="h-7 w-7"></i>
      </span>
      <h2 class="mt-4 text-base font-extrabold text-slate-800">Belum ada lamaran masuk</h2>
      <p class="mt-1 text-sm text-slate-500">Lamaran dari tombol “Lamar posisi ini” di landing page akan muncul di sini.</p>
    </div>
  @else
    <div class="overflow-hidden rounded-2xl border border-natusi-cardBorder bg-white shadow-card">
      <div class="overflow-x-auto">
        <table class="w-full min-w-[850px] text-left">
          <thead class="border-b border-slate-100 bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
            <tr>
              <th class="px-5 py-4">Pelamar</th>
              <th class="px-5 py-4">Posisi</th>
              <th class="px-5 py-4">Tanggal</th>
              <th class="px-5 py-4">Status</th>
              <th class="px-5 py-4 text-right">CV</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-sm">
            @foreach($applications as $application)
              <tr class="align-top">
                <td class="px-5 py-4">
                  <p class="font-bold text-slate-900">{{ $application->name }}</p>
                  <p class="mt-1 text-xs text-slate-500">{{ $application->email }}</p>
                  <p class="mt-0.5 text-xs text-slate-500">{{ $application->phone }}</p>
                  @if($application->cover_letter)
                    <p class="mt-2 max-w-sm whitespace-pre-line text-xs leading-relaxed text-slate-600">{{ $application->cover_letter }}</p>
                  @endif
                </td>
                <td class="px-5 py-4">
                  <p class="font-semibold text-slate-800">{{ $application->job->title }}</p>
                  <p class="mt-1 text-xs text-slate-500">{{ $application->job->department }}</p>
                </td>
                <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-600">
                  {{ $application->created_at->format('d/m/Y H:i') }}
                </td>
                <td class="px-5 py-4">
                  <form action="{{ route('admin.careers.application-status', $application) }}" method="POST" class="flex items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <label class="sr-only" for="application-status-{{ $application->id }}">Status {{ $application->name }}</label>
                    <select id="application-status-{{ $application->id }}" name="status" class="rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-xs font-semibold text-slate-700 focus:border-blue-500 focus:outline-none">
                      @foreach(['Baru', 'Ditinjau', 'Diterima', 'Ditolak'] as $status)
                        <option value="{{ $status }}" @selected($application->status === $status)>{{ $status }}</option>
                      @endforeach
                    </select>
                    <button type="submit" class="rounded-lg bg-natusi-ice px-3 py-2 text-xs font-bold text-natusi-royal transition hover:bg-natusi-royal hover:text-white">
                      Simpan
                    </button>
                  </form>
                </td>
                <td class="px-5 py-4 text-right">
                  <a href="{{ route('admin.careers.resume', $application) }}" class="inline-flex items-center gap-2 rounded-lg bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700 transition hover:bg-blue-700 hover:text-white">
                    <i data-lucide="download" class="h-3.5 w-3.5"></i>
                    Unduh CV
                  </a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @endif
</div>
@endsection
