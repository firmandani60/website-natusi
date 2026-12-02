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
      <div class="mt-8 p-4 rounded-2xl bg-white/10 border border-white/15 text-xs space-y-1">
        <p class="font-bold text-blue-200">Akun Demo Default (Seeder):</p>
        <p>Email: <strong>arif@natusi.co.id</strong></p>
        <p>Password: <strong>password123</strong></p>
      </div>
    </div>

    <div class="md:col-span-7 p-8 sm:p-10">
      <h2 class="text-xl font-extrabold text-natusi-navy">Masuk Administrator</h2>
      <p class="text-xs text-slate-500 mt-1">Gunakan akun resmi CV Natusi Solusindo.</p>

      @if($errors->any())
        <div class="mt-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs font-semibold text-rose-700">
          {{ $errors->first() }}
        </div>
      @endif

      <form action="{{ route('admin.login.submit') }}" method="POST" class="mt-6 space-y-4">
        @csrf
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Perusahaan</label>
          <input type="email" name="email" value="{{ old('email', 'arif@natusi.co.id') }}" required autofocus
                 class="w-full px-4 py-3 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi</label>
          <input type="password" name="password" value="password123" required
                 class="w-full px-4 py-3 rounded-xl bg-natusi-ice border border-slate-200 text-sm focus:bg-white focus:border-natusi-royal outline-none" />
        </div>
        <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-600 cursor-pointer">
          <input type="checkbox" name="remember" checked class="w-4 h-4 accent-natusi-royal rounded">
          Ingat sesi saya
        </label>
        <button type="submit" class="w-full py-3 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-sm font-bold shadow-lg transition-all">
          Masuk ke Dashboard
        </button>
      </form>
    </div>
  </div>
</body>
</html>
