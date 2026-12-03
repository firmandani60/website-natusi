<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Dashboard') — Natusi Admin Panel</title>

  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
          },
          colors: {
            natusi: {
              navy: '#091843',
              navyLight: '#0B1D51',
              navyHover: '#132869',
              royal: '#2563EB',
              royalDark: '#1D4ED8',
              ice: '#F4F7FC',
              cardBorder: '#E6ECF5',
            }
          },
          boxShadow: {
            'soft': '0 4px 20px -2px rgba(9, 24, 67, 0.05)',
            'card': '0 1px 3px rgba(9, 24, 67, 0.04), 0 8px 24px -4px rgba(9, 24, 67, 0.05)',
            'glow': '0 8px 24px -4px rgba(37, 99, 235, 0.35)',
          }
        }
      }
    }
  </script>

  <!-- Lucide Icons & Chart.js -->
  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

  <style>
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 9999px; }
    ::-webkit-scrollbar-thumb:hover { background: #94A3B8; }
    .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.18); }
    .sidebar-scroll::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.32); }
    @keyframes fadeInSlide {
      from { opacity: 0; transform: translateY(8px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fadeInSlide 0.22s ease-out forwards; }
  </style>
  @stack('styles')
</head>
<body class="bg-natusi-ice text-slate-800 font-sans antialiased selection:bg-natusi-royal selection:text-white overflow-x-hidden">

  @php
    $navGroups = [
      'UTAMA' => [
      ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'label_en' => 'Dashboard', 'icon' => 'layout-dashboard', 'badge' => 0],
      ],
      'MANAJEMEN KONTEN' => [
      ['route' => 'admin.home-about.index', 'label' => 'Beranda & Tentang Kami', 'label_en' => 'Home & About Us', 'icon' => 'home', 'badge' => 0],
      ['route' => 'admin.services.index', 'label' => 'Layanan IT', 'label_en' => 'IT Services', 'icon' => 'layers', 'badge' => 0],
      ['route' => 'admin.portfolio.index', 'label' => 'Portofolio & Klien', 'label_en' => 'Portfolio & Clients', 'icon' => 'briefcase', 'badge' => 0],
      ['route' => 'admin.partners.index', 'label' => 'Partner', 'label_en' => 'Partners', 'icon' => 'handshake', 'badge' => 0],
      ['route' => 'admin.team.index', 'label' => 'Tim & Struktur', 'label_en' => 'Team & Organization', 'icon' => 'users', 'badge' => 0],
      ['route' => 'admin.legal.index', 'label' => 'Dokumen Legalitas', 'label_en' => 'Legal Documents', 'icon' => 'shield-check', 'badge' => 0],
      ],
      'PROGRAM & REKRUTMEN' => [
      ['route' => 'admin.education.index', 'label' => 'Edukasi (Magang & BootCamp)', 'label_en' => 'Education (Internships & Bootcamp)', 'icon' => 'graduation-cap', 'badge' => $newEduCount ?? 0],
      ['route' => 'admin.careers.index', 'label' => 'Karier & Lowongan', 'label_en' => 'Careers & Jobs', 'icon' => 'user-plus', 'badge' => 0],
      ],
      'KOMUNIKASI & SISTEM' => [
      ['route' => 'admin.messages.index', 'label' => 'Pesan & Konsultasi', 'label_en' => 'Messages & Consultations', 'icon' => 'message-square-text', 'badge' => $unreadMsgCount ?? 0],
      ['route' => 'admin.settings.index', 'label' => 'Pengaturan Website', 'label_en' => 'Website Settings', 'icon' => 'settings', 'badge' => 0],
      ],
    ];
    $navGroupLabelsEn = [
      'UTAMA' => 'MAIN',
      'MANAJEMEN KONTEN' => 'CONTENT MANAGEMENT',
      'PROGRAM & REKRUTMEN' => 'PROGRAMS & RECRUITMENT',
      'KOMUNIKASI & SISTEM' => 'COMMUNICATION & SYSTEM',
    ];
    $isEnglishAdmin = ($cmsLang ?? 'ID') === 'EN';
    $unreadNotifCount = ($notifications ?? collect())->where('is_unread', true)->count();
    $currentUser = auth()->user();
  @endphp

  <div class="flex min-h-screen w-full relative">
    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebar-backdrop" onclick="toggleMobileSidebar(false)"
         class="fixed inset-0 bg-natusi-navy/60 backdrop-blur-xs z-40 hidden lg:hidden transition-opacity"></div>

    <!-- ==================== SIDEBAR NAVIGASI ==================== -->
    <aside id="sidebar"
           class="fixed lg:sticky top-0 left-0 z-50 h-screen w-72 bg-natusi-navy text-white flex flex-col shrink-0 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out border-r border-white/10 shadow-2xl lg:shadow-none">

      <!-- Brand Logo Header -->
      <div class="h-20 px-6 flex items-center justify-between border-b border-white/10 shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 text-left group">
          <div class="w-10 h-10 rounded-xl bg-white/10 border border-white/15 flex items-center justify-center shadow-inner group-hover:scale-105 transition-transform">
            <svg width="26" height="26" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
              <defs>
                <linearGradient id="natusiRibbon1" x1="4" y1="6" x2="30" y2="30" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#EF4444"/>
                  <stop offset="50%" stop-color="#F97316"/>
                  <stop offset="100%" stop-color="#2563EB"/>
                </linearGradient>
                <linearGradient id="natusiRibbon2" x1="6" y1="28" x2="32" y2="8" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#38BDF8"/>
                  <stop offset="100%" stop-color="#2563EB"/>
                </linearGradient>
              </defs>
              <path d="M6 27V11.5C6 9.5 8.4 8.5 9.8 9.9L24.5 24.8C25.9 26.2 28.3 25.2 28.3 23.2V8" stroke="url(#natusiRibbon1)" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M10 27L26 11" stroke="url(#natusiRibbon2)" stroke-width="3.2" stroke-linecap="round" opacity="0.85"/>
            </svg>
          </div>
          <div>
            <div class="flex items-center gap-1.5">
              <span class="text-xl font-extrabold tracking-tight text-white">Natusi</span>
              <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-md bg-natusi-royal/30 text-blue-200 border border-blue-400/30">CMS</span>
            </div>
            <p class="text-[10px] font-semibold tracking-widest text-blue-200/70 uppercase mt-0.5">CV NATUSI • ADMIN</p>
          </div>
        </a>
        <button onclick="toggleMobileSidebar(false)" class="lg:hidden p-2 rounded-xl text-blue-200 hover:bg-white/10 hover:text-white">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <!-- Menu Navigasi Sidebar -->
      <nav class="flex-1 overflow-y-auto sidebar-scroll px-3.5 py-5 space-y-1">
        @foreach($navGroups as $groupTitle => $items)
          <div class="px-3 pt-4 pb-1.5 text-[10px] font-bold tracking-widest text-blue-300/60 uppercase first:pt-1">
            {{ $isEnglishAdmin ? $navGroupLabelsEn[$groupTitle] : $groupTitle }}
          </div>
          @foreach($items as $item)
            @php $isActive = request()->routeIs($item['route']); @endphp
            <a href="{{ route($item['route']) }}"
               class="w-full flex items-center justify-between gap-2.5 px-3.5 py-2.5 rounded-xl text-left text-[13px] font-semibold transition-all duration-200 {{ $isActive ? 'bg-natusi-royal text-white shadow-glow' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}">
              <span class="flex items-center gap-3 min-w-0">
                <i data-lucide="{{ $item['icon'] }}" class="w-[18px] h-[18px] shrink-0 {{ $isActive ? 'text-white' : 'text-blue-300/80' }}"></i>
                <span class="truncate">{{ $isEnglishAdmin ? $item['label_en'] : $item['label'] }}</span>
              </span>
              @if($item['badge'] > 0)
                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold shrink-0 {{ $isActive ? 'bg-white text-natusi-royal' : 'bg-rose-500 text-white' }}">
                  {{ $item['badge'] }}
                </span>
              @endif
            </a>
          @endforeach
        @endforeach
      </nav>

      <!-- Footer Info Sidebar -->
      <div class="p-4 border-t border-white/10 shrink-0">
        <div class="rounded-2xl bg-gradient-to-br from-natusi-navyLight to-[#10296B] border border-white/10 p-3.5">
          <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-semibold text-blue-100 flex items-center gap-1.5">
              <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
              {{ $isEnglishAdmin ? 'Cloud Sync Active' : 'Cloud Sync Aktif' }}
            </span>
            <span class="text-[11px] font-bold text-blue-300">v2.4</span>
          </div>
          <p class="text-[11px] text-blue-200/75 leading-relaxed mb-3">
            {{ $isEnglishAdmin ? 'Content changes automatically sync to' : 'Perubahan konten otomatis tersinkron ke' }} <span class="text-white font-medium">natusi.co.id</span>
          </p>
          <div class="space-y-2">
            <a href="{{ route('home') }}" target="_blank"
               class="w-full py-2 px-3 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-semibold flex items-center justify-center gap-1.5 transition-colors">
              <i data-lucide="globe" class="w-3.5 h-3.5"></i>
              {{ $isEnglishAdmin ? 'Open Public Website' : 'Buka Website Publik' }}
            </a>
            <button type="button" onclick="openElementModal('website-preview-modal')"
                    class="w-full py-2 px-3 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold flex items-center justify-center gap-1.5 transition-colors border border-white/10">
              <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
              {{ $isEnglishAdmin ? 'Quick CMS Preview' : 'Pratinjau Cepat CMS' }}
            </button>
          </div>
        </div>
      </div>
    </aside>

    <!-- ==================== KONTEN UTAMA ==================== -->
    <div class="flex-1 flex flex-col min-w-0">

      <!-- ==================== TOPBAR MODERN ==================== -->
      <header class="sticky top-0 z-30 h-20 bg-white/90 backdrop-blur-md border-b border-natusi-cardBorder px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3">
        <!-- Kiri: Hamburger + Global Search -->
        <div class="flex items-center gap-3 flex-1 max-w-xl">
          <button type="button" onclick="toggleMobileSidebar(true)"
                  class="lg:hidden p-2.5 rounded-xl bg-natusi-ice text-natusi-navy hover:bg-blue-100 transition-colors shrink-0">
            <i data-lucide="menu" class="w-5 h-5"></i>
          </button>

          <div class="relative flex-1 max-w-md">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input id="global-search-input" type="text"
                   placeholder="{{ $isEnglishAdmin ? 'Search services, projects, applicants, messages...' : 'Cari layanan, proyek, pelamar, pesan...' }}"
                   oninput="handleGlobalSearch(this.value)"
                   onfocus="handleGlobalSearch(this.value)"
                   class="w-full pl-10 pr-12 py-2.5 rounded-xl bg-natusi-ice border border-slate-200/80 text-sm text-slate-700 placeholder-slate-400 focus:bg-white focus:border-natusi-royal focus:ring-2 focus:ring-blue-100 outline-none transition-all" />
            <span class="hidden sm:inline-flex items-center px-1.5 py-0.5 rounded-md bg-white border border-slate-200 text-[10px] font-semibold text-slate-400 absolute right-3 top-1/2 -translate-y-1/2">
              Ctrl K
            </span>
            <div id="global-search-results"
                 class="hidden absolute left-0 right-0 top-full mt-2 bg-white rounded-2xl shadow-xl border border-slate-200/90 overflow-hidden z-50 max-h-80 overflow-y-auto">
            </div>
          </div>
        </div>

        <!-- Kanan: Status Sistem, Bahasa, Notifikasi, Profil -->
        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
          <div id="system-status-indicator" title="Memeriksa koneksi aplikasi dan database"
               class="hidden xl:flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-slate-600">
            <span id="system-status-dot" class="relative flex h-2.5 w-2.5">
              <span id="system-status-ping" class="hidden absolute inline-flex h-full w-full rounded-full opacity-75"></span>
              <span id="system-status-core" class="relative inline-flex rounded-full h-2.5 w-2.5 bg-slate-400"></span>
            </span>
            <span id="system-status-label" class="text-xs font-bold tracking-tight">Memeriksa status...</span>
          </div>

          <!-- Switcher Bahasa -->
          <div class="relative">
            <button type="button" onclick="toggleDropdown('lang-dropdown')"
                    class="flex items-center gap-1.5 px-3 py-2 rounded-xl bg-natusi-ice hover:bg-blue-50 border border-slate-200/80 text-xs font-bold text-natusi-navy transition-colors">
              <i data-lucide="globe" class="w-4 h-4 text-natusi-royal"></i>
              <span>{{ $cmsLang ?? 'ID' }}</span>
              <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400"></i>
            </button>
            <div id="lang-dropdown" class="hidden absolute right-0 mt-2 w-44 bg-white rounded-2xl shadow-xl border border-slate-200/90 p-1.5 z-50">
              <div class="px-2.5 py-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $isEnglishAdmin ? 'CMS Content Language' : 'Bahasa Konten CMS' }}</div>
              <a href="{{ route('admin.switch-lang', 'ID') }}"
                 class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold hover:bg-blue-50 text-slate-700 transition-colors">
                <span>🇮🇩 Indonesia (ID)</span>
                @if(($cmsLang ?? 'ID') === 'ID') <span class="w-2 h-2 rounded-full bg-natusi-royal"></span> @endif
              </a>
              <a href="{{ route('admin.switch-lang', 'EN') }}"
                 class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold hover:bg-blue-50 text-slate-700 transition-colors">
                <span>🇬🇧 English (EN)</span>
                @if(($cmsLang ?? 'ID') === 'EN') <span class="w-2 h-2 rounded-full bg-natusi-royal"></span> @endif
              </a>
            </div>
          </div>

          <!-- Notifikasi -->
          <div class="relative">
            <button type="button" onclick="toggleDropdown('notif-dropdown')"
                    class="relative p-2.5 rounded-xl bg-natusi-ice hover:bg-blue-50 border border-slate-200/80 text-slate-600 hover:text-natusi-royal transition-colors">
              <i data-lucide="bell" class="w-5 h-5"></i>
              @if($unreadNotifCount > 0)
                <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-white">
                  {{ $unreadNotifCount }}
                </span>
              @endif
            </button>
            <div id="notif-dropdown" class="hidden absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-xl border border-slate-200/90 overflow-hidden z-50">
              <div class="px-4 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <div>
                  <h4 class="text-sm font-bold text-natusi-navy">{{ $isEnglishAdmin ? 'Latest Notifications' : 'Notifikasi Terbaru' }}</h4>
                  <p class="text-[11px] text-slate-400">{{ $isEnglishAdmin ? 'Consultation messages & internship applicants' : 'Pesan konsultasi & pendaftar magang' }}</p>
                </div>
                <form action="{{ route('admin.notifications.read-all') }}" method="POST">
                  @csrf
                  <button type="submit" class="text-xs font-semibold text-natusi-royal hover:underline">{{ $isEnglishAdmin ? 'Mark all as read' : 'Tandai dibaca' }}</button>
                </form>
              </div>
              <div class="divide-y divide-slate-100 max-h-80 overflow-y-auto">
                @foreach($notifications as $n)
                  <a href="{{ route('admin.notifications.open', $n) }}"
                     class="w-full text-left px-4 py-3 hover:bg-blue-50/60 transition-colors flex items-start gap-3 {{ $n->is_unread ? 'bg-blue-50/35' : '' }}">
                    <div class="w-9 h-9 rounded-xl shrink-0 flex items-center justify-center {{ $n->type === 'message' ? 'bg-blue-100 text-natusi-royal' : ($n->type === 'education' ? 'bg-amber-100 text-amber-600' : 'bg-emerald-100 text-emerald-600') }}">
                      <i data-lucide="{{ $n->type === 'message' ? 'mail' : ($n->type === 'education' ? 'graduation-cap' : 'shield-check') }}" class="w-4 h-4"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                      <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-bold text-natusi-navy truncate">{{ $n->title }}</p>
                        @if($n->is_unread) <span class="w-2 h-2 rounded-full bg-natusi-royal shrink-0"></span> @endif
                      </div>
                      <p class="text-[11px] text-slate-600 line-clamp-2 mt-0.5">{{ $n->description }}</p>
                      <p class="text-[10px] font-medium text-slate-400 mt-1">{{ $n->created_at->diffForHumans() }}</p>
                    </div>
                  </a>
                @endforeach
              </div>
              <div class="p-2.5 bg-slate-50 border-t border-slate-100 text-center">
                <a href="{{ route('admin.messages.index') }}" class="text-xs font-bold text-natusi-royal hover:text-natusi-royalDark">
                  {{ $isEnglishAdmin ? 'View All Messages & Activity' : 'Lihat Semua Pesan & Aktivitas' }} →
                </a>
              </div>
            </div>
          </div>

          <!-- Profil Admin -->
          <div class="relative pl-1 sm:pl-2 border-l border-slate-200">
            <button type="button" onclick="toggleDropdown('profile-dropdown')"
                    class="flex items-center gap-2.5 p-1 pr-2 rounded-xl hover:bg-slate-50 transition-colors">
              <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-natusi-navy to-natusi-royal text-white font-extrabold text-xs flex items-center justify-center shadow-sm">
                {{ $currentUser->avatar_initials }}
              </div>
              <div class="hidden md:block text-left">
                <p class="text-xs font-bold text-natusi-navy leading-tight">{{ $currentUser->name }}</p>
                <p class="text-[11px] font-medium text-slate-500 leading-tight">{{ $currentUser->role }}</p>
              </div>
              <i data-lucide="chevron-down" class="hidden md:block w-4 h-4 text-slate-400"></i>
            </button>
            <div id="profile-dropdown" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-200/90 p-2 z-50">
              <div class="px-3 py-2 border-b border-slate-100 mb-1">
                <p class="text-xs font-bold text-natusi-navy">{{ $currentUser->name }}</p>
                <p class="text-[11px] text-slate-500">{{ $currentUser->email }}</p>
                <span class="inline-block mt-1 px-2 py-0.5 rounded-md bg-blue-50 text-natusi-royal text-[10px] font-bold">{{ $currentUser->role }}</span>
              </div>
              <a href="{{ route('admin.settings.index') }}" class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-natusi-ice">
                <i data-lucide="settings" class="w-4 h-4 text-slate-400"></i> {{ $isEnglishAdmin ? 'Account & Website Settings' : 'Pengaturan Akun & Web' }}
              </a>
              <a href="{{ route('admin.team.index') }}" class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-natusi-ice">
                <i data-lucide="users" class="w-4 h-4 text-slate-400"></i> {{ $isEnglishAdmin ? 'Manage Natusi Team' : 'Kelola Tim Natusi' }}
              </a>
              <div class="my-1 border-t border-slate-100"></div>
              <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50">
                  <i data-lucide="log-out" class="w-4 h-4"></i> {{ $isEnglishAdmin ? 'Sign Out' : 'Keluar Panel' }}
                </button>
              </form>
            </div>
          </div>
        </div>
      </header>

      <!-- ==================== AREA KONTEN HALAMAN ==================== -->
      <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1600px] w-full mx-auto">
        @if($errors->any())
          <div class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-800 space-y-1">
            <p class="font-extrabold">{{ $isEnglishAdmin ? 'Please review the form entries:' : 'Mohon periksa kembali isian formulir:' }}</p>
            <ul class="list-disc pl-4 space-y-0.5">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @yield('content')
      </main>

      <!-- Footer Admin -->
      <footer class="px-6 lg:px-8 py-4 border-t border-natusi-cardBorder bg-white/60 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
        <p>© 2026 <strong class="text-natusi-navy">{{ $siteSettings['company_name'] ?? 'CV Natusi Solusindo' }}</strong>. {{ $isEnglishAdmin ? 'All rights reserved.' : 'Hak cipta dilindungi undang-undang.' }}</p>
        <p class="flex items-center gap-3">
          <span>CMS Natusi v2.4 (Laravel)</span>
          <span class="text-slate-300">•</span>
          <span class="text-emerald-600 font-semibold">Server Jakarta (12ms)</span>
        </p>
      </footer>
    </div>
  </div>

  <!-- ==================== MODAL PRATINJAU WEBSITE LIVE ==================== -->
  <div id="website-preview-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-natusi-navy/60 backdrop-blur-xs">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-3xl max-h-[90vh] flex flex-col overflow-hidden animate-fade-in">
      <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
        <div>
          <h3 class="text-base font-extrabold text-natusi-navy">Pratinjau Langsung Website Natusi</h3>
          <p class="text-xs text-slate-500 mt-0.5">Menampilkan data terkini CMS (Bahasa {{ $cmsLang ?? 'ID' }})</p>
        </div>
        <button type="button" onclick="closeElementModal('website-preview-modal')" class="p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-200/70">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
      <div class="p-6 overflow-y-auto space-y-4">
        <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-lg">
          <div class="bg-gradient-to-r from-[#091843] via-[#0B1D51] to-[#1D4ED8] p-6 text-white">
            <div class="flex items-center justify-between mb-6 text-[11px] text-blue-200">
              <span class="font-extrabold text-white text-sm">Natusi</span>
              <div class="hidden sm:flex gap-3">
                <span>Beranda</span><span>Tentang Kami</span><span>Layanan</span><span>Portofolio</span><span>Legalitas</span><span>Edukasi</span>
              </div>
              <span class="px-2 py-0.5 rounded bg-white/15 font-bold">{{ $cmsLang ?? 'ID' }}</span>
            </div>
            <p class="text-[10px] tracking-widest uppercase text-blue-300 font-bold">{{ $previewHome->hero_eyebrow ?? 'CV NATUSI SOLUSINDO' }}</p>
            <h3 class="text-xl font-extrabold mt-1">{{ $previewHome->hero_title ?? 'Mengenal Solusi Bisnis Natusi' }}</h3>
            <p class="text-xs text-blue-100/85 mt-2 max-w-lg leading-relaxed">{{ $previewHome->hero_subtitle ?? '' }}</p>
          </div>
          <div class="bg-[#091843] px-6 py-5 border-t border-white/10">
            <p class="text-[10px] font-bold text-blue-300 uppercase tracking-wider mb-3">Layanan Aktif ({{ ($previewServices ?? collect())->count() }})</p>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
              @foreach($previewServices ?? [] as $ps)
                <div class="p-3 rounded-xl bg-white/10 border border-white/15 text-white">
                  <p class="text-[10px] font-extrabold text-blue-300">{{ $ps->category }}</p>
                  <p class="text-xs font-bold mt-1 leading-snug">{{ $ps->title }}</p>
                </div>
              @endforeach
            </div>
          </div>
          <div class="bg-[#061130] px-6 py-3.5 text-[11px] text-blue-200/75 flex flex-wrap justify-between gap-2">
            <span>{{ $siteSettings['company_name'] ?? 'CV Natusi Solusindo' }}</span>
            <span>{{ $siteSettings['email'] ?? 'contact@natusi.co.id' }} • {{ $siteSettings['phone'] ?? '+62 21 5660 1234' }}</span>
          </div>
        </div>
        <div class="flex items-center justify-end gap-2">
          <a href="{{ route('home') }}" target="_blank" class="px-4 py-2 rounded-xl bg-natusi-royal hover:bg-natusi-royalDark text-white text-xs font-bold inline-flex items-center gap-1.5">
            <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
            Buka Halaman Asli
          </a>
          <button type="button" onclick="closeElementModal('website-preview-modal')" class="px-4 py-2 rounded-xl bg-natusi-navy text-white text-xs font-bold">Tutup Pratinjau</button>
        </div>
      </div>
    </div>
  </div>

  <!-- ==================== MODAL KONFIRMASI HAPUS GLOBAL ==================== -->
  <div id="delete-confirm-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-natusi-navy/60 backdrop-blur-xs">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-md overflow-hidden animate-fade-in">
      <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
        <div>
          <h3 class="text-base font-extrabold text-natusi-navy">Konfirmasi Hapus Data</h3>
          <p class="text-xs text-slate-500 mt-0.5">Tindakan ini tidak dapat dibatalkan.</p>
        </div>
        <button type="button" onclick="closeElementModal('delete-confirm-modal')" class="p-2 rounded-xl text-slate-400 hover:text-slate-700">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
      <div class="p-6 space-y-4">
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 flex items-start gap-3">
          <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5"></i>
          <p class="text-xs text-rose-900 leading-relaxed">
            Apakah Anda yakin ingin menghapus <strong id="delete-item-label">data ini</strong>? Data akan segera dihapus dari website publik Natusi.
          </p>
        </div>
        <form id="delete-confirm-form" method="POST" class="flex justify-end gap-2.5">
          @csrf
          @method('DELETE')
          <button type="button" onclick="closeElementModal('delete-confirm-modal')" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">Batal</button>
          <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold">Ya, Hapus Data</button>
        </form>
      </div>
    </div>
  </div>

  <!-- ==================== TOAST CONTAINER ==================== -->
  <div id="toast-container" class="fixed bottom-5 right-5 z-[60] flex flex-col gap-2.5 max-w-sm w-[calc(100%-2.5rem)] pointer-events-none"></div>

  <script>
    function toggleMobileSidebar(show) {
      document.getElementById('sidebar').classList.toggle('-translate-x-full', !show);
      document.getElementById('sidebar-backdrop').classList.toggle('hidden', !show);
    }

    function toggleDropdown(id) {
      ['lang-dropdown', 'notif-dropdown', 'profile-dropdown'].forEach(dId => {
        const el = document.getElementById(dId);
        if (!el) return;
        dId === id ? el.classList.toggle('hidden') : el.classList.add('hidden');
      });
    }

    function closeAllDropdowns() {
      ['lang-dropdown', 'notif-dropdown', 'profile-dropdown', 'global-search-results'].forEach(id => {
        document.getElementById(id)?.classList.add('hidden');
      });
    }

    function openElementModal(id) {
      const el = document.getElementById(id);
      if (!el) return;
      el.classList.remove('hidden');
      el.classList.add('flex');
      lucide.createIcons();
    }

    function closeElementModal(id) {
      const el = document.getElementById(id);
      if (!el) return;
      el.classList.add('hidden');
      el.classList.remove('flex');
    }

    function openDeleteModal(actionUrl, label) {
      document.getElementById('delete-confirm-form').action = actionUrl;
      document.getElementById('delete-item-label').textContent = label;
      openElementModal('delete-confirm-modal');
    }

    document.addEventListener('click', (e) => {
      if (!e.target.closest('.relative')) closeAllDropdowns();
    });

    document.addEventListener('keydown', (e) => {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault();
        document.getElementById('global-search-input')?.focus();
      }
      if (e.key === 'Escape') {
        closeAllDropdowns();
        document.querySelectorAll('[id$="-modal"]').forEach(m => {
          m.classList.add('hidden');
          m.classList.remove('flex');
        });
      }
    });

    let searchTimer = null;
    function handleGlobalSearch(query) {
      const box = document.getElementById('global-search-results');
      const q = query.trim();
      if (!q) {
        box.classList.add('hidden');
        return;
      }
      clearTimeout(searchTimer);
      searchTimer = setTimeout(async () => {
        try {
          const res = await fetch(`{{ route('admin.global-search') }}?q=${encodeURIComponent(q)}`);
          const results = await res.json();
          if (!results.length) {
            box.innerHTML = `<div class="p-5 text-center text-xs text-slate-500">Tidak ada hasil ditemukan.</div>`;
          } else {
            box.innerHTML = `
              <div class="px-3.5 py-2 bg-slate-50 border-b border-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                Ditemukan ${results.length} hasil
              </div>
              <div class="divide-y divide-slate-100">
                ${results.map(r => `
                  <a href="${r.url}" class="w-full px-4 py-2.5 hover:bg-blue-50/70 flex items-center gap-3 text-left transition-colors">
                    <div class="w-8 h-8 rounded-lg bg-natusi-ice text-natusi-royal flex items-center justify-center shrink-0">
                      <i data-lucide="${r.icon}" class="w-4 h-4"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                      <p class="text-xs font-bold text-natusi-navy truncate">${r.title}</p>
                      <p class="text-[11px] text-slate-500 truncate">${r.sub}</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-bold shrink-0">${r.type}</span>
                  </a>
                `).join('')}
              </div>
            `;
          }
          box.classList.remove('hidden');
          lucide.createIcons();
        } catch (err) {
          console.error(err);
        }
      }, 220);
    }

    function showToast(message, type = 'success') {
      const container = document.getElementById('toast-container');
      const id = 'toast-' + Date.now();
      const styles = {
        success: { bg: 'bg-natusi-navy text-white border-blue-500/30', icon: 'check-circle-2', iconColor: 'text-emerald-400' },
        info: { bg: 'bg-white text-natusi-navy border-blue-200', icon: 'info', iconColor: 'text-natusi-royal' },
        warning: { bg: 'bg-amber-50 text-amber-900 border-amber-200', icon: 'alert-triangle', iconColor: 'text-amber-500' },
        error: { bg: 'bg-rose-600 text-white border-rose-500', icon: 'alert-circle', iconColor: 'text-white' }
      }[type] || { bg: 'bg-natusi-navy text-white border-blue-500/30', icon: 'check-circle-2', iconColor: 'text-emerald-400' };

      const toast = document.createElement('div');
      toast.id = id;
      toast.className = `pointer-events-auto flex items-center gap-3 px-4 py-3.5 rounded-2xl shadow-xl border text-xs font-semibold animate-fade-in ${styles.bg}`;
      toast.innerHTML = `
        <i data-lucide="${styles.icon}" class="w-4 h-4 shrink-0 ${styles.iconColor}"></i>
        <span class="flex-1 leading-snug">${message}</span>
        <button type="button" onclick="document.getElementById('${id}')?.remove()" class="opacity-60 hover:opacity-100">
          <i data-lucide="x" class="w-3.5 h-3.5"></i>
        </button>
      `;
      container.appendChild(toast);
      lucide.createIcons();
      setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(6px)';
        toast.style.transition = 'all 0.25s ease';
        setTimeout(() => toast.remove(), 260);
      }, 3800);
    }

    async function refreshSystemStatus() {
      const indicator = document.getElementById('system-status-indicator');
      const label = document.getElementById('system-status-label');
      const ping = document.getElementById('system-status-ping');
      const core = document.getElementById('system-status-core');

      if (!indicator || !label || !ping || !core) return;

      const checkedAt = new Date();

      try {
        const response = await fetch(@json(route('admin.system-status')), {
          headers: { Accept: 'application/json' },
          cache: 'no-store',
        });

        if (!response.ok) throw new Error('Status check failed');

        const result = await response.json();
        if (result.status !== 'online') throw new Error('System is not healthy');

        const time = new Intl.DateTimeFormat('id-ID', {
          hour: '2-digit',
          minute: '2-digit',
          second: '2-digit',
        }).format(new Date(result.checked_at));

        indicator.className = 'hidden xl:flex items-center gap-2 px-3.5 py-2 rounded-xl bg-emerald-50/90 border border-emerald-200/80 text-emerald-700';
        indicator.title = `Aplikasi dan database terhubung. Pemeriksaan terakhir ${time}.`;
        label.textContent = `Aktif • DB ${time}`;
        ping.className = 'animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75';
        core.className = 'relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500';
      } catch (error) {
        const time = new Intl.DateTimeFormat('id-ID', {
          hour: '2-digit',
          minute: '2-digit',
          second: '2-digit',
        }).format(checkedAt);

        indicator.className = 'hidden xl:flex items-center gap-2 px-3.5 py-2 rounded-xl bg-amber-50 border border-amber-200 text-amber-800';
        indicator.title = 'Pemeriksaan gagal. Periksa koneksi, sesi admin, dan layanan aplikasi.';
        label.textContent = `Status tidak diketahui • ${time}`;
        ping.className = 'hidden absolute inline-flex h-full w-full rounded-full opacity-75';
        core.className = 'relative inline-flex rounded-full h-2.5 w-2.5 bg-amber-500';
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      lucide.createIcons();
      refreshSystemStatus();
      setInterval(refreshSystemStatus, 60000);
      @if(session('toast_success'))
        showToast(@json(session('toast_success')), 'success');
      @endif
      @if(session('toast_info'))
        showToast(@json(session('toast_info')), 'info');
      @endif
      @if(session('toast_warning'))
        showToast(@json(session('toast_warning')), 'warning');
      @endif
      @if(session('toast_error'))
        showToast(@json(session('toast_error')), 'error');
      @endif
    });
  </script>
  @stack('scripts')
</body>
</html>
