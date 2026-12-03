<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Masuk — Natusi Admin Panel</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
          colors: { natusi: { navy: '#091843', royal: '#2563EB', royalDark: '#1D4ED8', ice: '#F4F7FC' } }
        }
      }
    }
  </script>
</head>
<body class="bg-natusi-ice min-h-screen flex items-center justify-center p-4 font-sans antialiased">
  <div class="w-full max-w-4xl bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden grid grid-cols-1 md:grid-cols-12">
    <div class="md:col-span-5 bg-gradient-to-br from-[#091843] via-[#102A6C] to-[#2563EB] p-8 text-white flex flex-col justify-between">
      <div>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-bold mb-6">
          <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
          PORTAL CMS RESMI
        </div>
        <h1 class="text-2xl font-extrabold leading-snug">Natusi Admin Panel</h1>
        <p class="text-xs text-blue-100/80 mt-2 leading-relaxed">
          Kelola seluruh konten website CV Natusi Solusindo, portofolio klien, dokumen legalitas, program Edukasi Magang & BootCamp, hingga pesan konsultasi.
        </p>
      </div>
      <div class="mt-10 flex items-start gap-3 rounded-2xl border border-white/15 bg-white/[0.08] p-4">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-white/15 bg-white/10 text-cyan-100">
          <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 4.5 6v5.5c0 4.4 3.2 7.7 7.5 9.5 4.3-1.8 7.5-5.1 7.5-9.5V6L12 3Z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
          </svg>
        </span>
        <div>
          <p class="text-xs font-bold text-white">Ruang kerja administrator</p>
          <p class="mt-1 text-[11px] leading-relaxed text-blue-100/75">Akses khusus untuk pengelola resmi CV Natusi Solusindo.</p>
        </div>
      </div>
    </div>

    <div class="md:col-span-7 p-7 sm:p-10">
      <h2 class="text-xl font-extrabold text-natusi-navy">Masuk Administrator</h2>
      <p class="text-sm text-slate-500 mt-1">Masuk menggunakan akun resmi CV Natusi Solusindo.</p>

      @if($errors->any())
        <div role="alert" class="mt-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs font-semibold text-rose-700">
          {{ $errors->first() }}
        </div>
      @endif

      <form action="{{ route('admin.login.submit') }}" method="POST" class="mt-7 space-y-5">
        @csrf
        <div>
          <label for="login-email" class="mb-2 block text-xs font-bold text-slate-700">Email Perusahaan</label>
          <input id="login-email" type="email" name="email" value="{{ old('email', 'arif@natusi.co.id') }}" placeholder="nama@perusahaan.co.id" autocomplete="username" required autofocus
                 class="w-full rounded-xl border border-slate-200 bg-natusi-ice px-4 py-3.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-natusi-royal focus:bg-white focus:ring-4 focus:ring-blue-100" />
        </div>
        <div>
          <label for="login-password" class="mb-2 block text-xs font-bold text-slate-700">Kata Sandi</label>
          <input id="login-password" type="password" name="password" value="password123" placeholder="Masukkan kata sandi" autocomplete="current-password" required
                 class="w-full rounded-xl border border-slate-200 bg-natusi-ice px-4 py-3.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-natusi-royal focus:bg-white focus:ring-4 focus:ring-blue-100" />
        </div>
        <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-600 cursor-pointer">
          <input type="checkbox" name="remember" checked class="h-4 w-4 rounded accent-natusi-royal">
          Ingat sesi saya
        </label>
        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-natusi-royal py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-900/15 transition hover:-translate-y-0.5 hover:bg-natusi-royalDark focus:outline-none focus:ring-4 focus:ring-blue-200">
          Masuk ke Dashboard
          <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7"/>
          </svg>
        </button>
      </form>
    </div>
  </div>
</body>
</html>
