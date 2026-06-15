<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Genesis Admin Dashboard — Rusorasa Makmur')</title>
  
  <!-- Fontshare (General Sans) & Google Fonts (DM Sans, JetBrains Mono) -->
  <link href="https://api.fontshare.com/v2/css?f[]=general-sans@400,500,600,700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
  
  <!-- Vite Styles and Scripts -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <style>
    body {
      font-family: 'DM Sans', sans-serif;
      background-color: #FAFAFA;
      color: #0A0A0A;
    }
    .font-display-lg {
      font-family: 'General Sans', sans-serif;
      font-size: 2.25rem;
      line-height: 1.1;
      font-weight: 700;
      letter-spacing: -0.03em;
    }
    @media (min-width: 768px) {
      .font-display-lg {
        font-size: 3.75rem; /* 60px */
      }
    }
    .font-heading-lg {
      font-family: 'General Sans', sans-serif;
      font-size: 2rem; /* 32px */
      line-height: 1.2;
      font-weight: 700;
      letter-spacing: -0.03em;
    }
    .font-heading-md {
      font-family: 'General Sans', sans-serif;
      font-size: 1.5rem; /* 24px */
      line-height: 1.3;
      font-weight: 600;
      letter-spacing: -0.02em;
    }
    
    .focus-ring {
      transition: box-shadow 120ms cubic-bezier(0.4, 0, 0.2, 1);
    }
    .focus-ring:focus-visible {
      outline: none;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12), 0 0 0 1px #6366F1;
    }
    
    .dot-grid {
      background-image: radial-gradient(#E8E8EC 1.5px, transparent 1.5px);
      background-size: 24px 24px;
    }
  </style>
</head>
<body class="bg-genesis-bg text-genesis-textPrimary antialiased overflow-x-hidden">

  <!-- ==================== MAIN DASHBOARD CONTAINER ==================== -->
  <div id="dashboard-container" class="min-h-screen flex flex-col md:flex-row">
    
    <!-- Sidebar Navigation -->
    <aside class="w-full md:w-64 bg-genesis-surface border-r border-genesis-borderSubtle flex flex-col shrink-0">
      <!-- Sidebar Header -->
      <div class="h-14 border-b border-genesis-borderSubtle flex items-center justify-between px-6 shrink-0">
        <a href="{{ url('/') }}" class="flex items-center gap-2 group focus-ring rounded p-0.5">
          <div class="h-7 w-7 flex items-center justify-center bg-genesis-indigoLight rounded-md overflow-hidden">
            <span class="font-display font-bold text-genesis-indigo text-sm">G</span>
          </div>
          <span class="font-display font-bold tracking-tight text-genesis-textPrimary text-base">GENESIS</span>
        </a>
        <span class="bg-genesis-indigo/10 text-genesis-indigo font-mono text-[10px] uppercase font-bold px-2 py-0.5 rounded-[4px]">Admin</span>
      </div>

      <!-- Navigation Links -->
      <nav class="flex-1 py-6 px-4 space-y-1 overflow-y-auto" aria-label="Menu Dashboard">
        @php
          $currentTab = request('tab', 'overview');
          $isCategoryPage = request()->is('admin/categories*');
        @endphp

        <a href="{{ url('/admin?tab=overview') }}" class="w-full text-left flex items-center gap-3 py-2.5 px-3.5 rounded-[6px] text-[14px] font-medium transition-all focus-ring {{ (!$isCategoryPage && $currentTab === 'overview') ? 'text-genesis-indigo bg-genesis-indigoLight' : 'text-genesis-textSecondary hover:text-genesis-textPrimary hover:bg-slate-50' }}">
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"></path></svg>
          Overview Analitik
        </a>
        <a href="{{ url('/admin?tab=products') }}" class="w-full text-left flex items-center gap-3 py-2.5 px-3.5 rounded-[6px] text-[14px] font-medium transition-all focus-ring {{ (!$isCategoryPage && $currentTab === 'products') ? 'text-genesis-indigo bg-genesis-indigoLight' : 'text-genesis-textSecondary hover:text-genesis-textPrimary hover:bg-slate-50' }}">
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
          Kelola Produk
        </a>
        <a href="{{ url('/admin/categories') }}" class="w-full text-left flex items-center gap-3 py-2.5 px-3.5 rounded-[6px] text-[14px] font-medium transition-all focus-ring {{ $isCategoryPage ? 'text-genesis-indigo bg-genesis-indigoLight' : 'text-genesis-textSecondary hover:text-genesis-textPrimary hover:bg-slate-50' }}">
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="none" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
          Kelola Kategori
        </a>
        <a href="{{ url('/admin?tab=gallery') }}" class="w-full text-left flex items-center gap-3 py-2.5 px-3.5 rounded-[6px] text-[14px] font-medium transition-all focus-ring {{ (!$isCategoryPage && $currentTab === 'gallery') ? 'text-genesis-indigo bg-genesis-indigoLight' : 'text-genesis-textSecondary hover:text-genesis-textPrimary hover:bg-slate-50' }}">
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
          Manajemen Galeri
        </a>
        <a href="{{ url('/admin?tab=testimonials') }}" class="w-full text-left flex items-center gap-3 py-2.5 px-3.5 rounded-[6px] text-[14px] font-medium transition-all focus-ring {{ (!$isCategoryPage && $currentTab === 'testimonials') ? 'text-genesis-indigo bg-genesis-indigoLight' : 'text-genesis-textSecondary hover:text-genesis-textPrimary hover:bg-slate-50' }}">
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
          Kelola Testimoni
        </a>
        <a href="{{ url('/admin?tab=settings') }}" class="w-full text-left flex items-center gap-3 py-2.5 px-3.5 rounded-[6px] text-[14px] font-medium transition-all focus-ring {{ (!$isCategoryPage && $currentTab === 'settings') ? 'text-genesis-indigo bg-genesis-indigoLight' : 'text-genesis-textSecondary hover:text-genesis-textPrimary hover:bg-slate-50' }}">
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
          Kontak & Jam Kerja
        </a>
        <a href="{{ url('/admin?tab=logs') }}" class="w-full text-left flex items-center gap-3 py-2.5 px-3.5 rounded-[6px] text-[14px] font-medium transition-all focus-ring {{ (!$isCategoryPage && $currentTab === 'logs') ? 'text-genesis-indigo bg-genesis-indigoLight' : 'text-genesis-textSecondary hover:text-genesis-textPrimary hover:bg-slate-50' }}">
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
          Log Aktivitas
        </a>
        <a href="{{ url('/admin?tab=account') }}" class="w-full text-left flex items-center gap-3 py-2.5 px-3.5 rounded-[6px] text-[14px] font-medium transition-all focus-ring {{ (!$isCategoryPage && $currentTab === 'account') ? 'text-genesis-indigo bg-genesis-indigoLight' : 'text-genesis-textSecondary hover:text-genesis-textPrimary hover:bg-slate-50' }}">
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
          Pengaturan Akun
        </a>
      </nav>

      <!-- Logout Button Section -->
      <div class="p-4 border-t border-genesis-borderSubtle">
        <form action="{{ url('/admin/logout') }}" method="POST" id="logout-form">
          @csrf
          <button type="submit" class="w-full py-2 bg-transparent text-genesis-error border border-genesis-error/30 rounded-[6px] hover:bg-genesis-error/5 text-sm font-medium transition-colors focus-ring">
            Log Out Admin
          </button>
        </form>
      </div>
    </aside>

    <!-- Main Workspace Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
      
      <!-- Sticky Navigation Header (56px) -->
      <header class="sticky top-0 h-14 bg-genesis-surface/80 backdrop-blur-md border-b border-genesis-borderSubtle z-40 flex items-center justify-between px-6">
        <!-- Search bar (Static mockup visual) -->
        <div class="relative w-full max-w-[280px]">
          <span class="absolute left-3 top-2.5 text-genesis-textSecondary pointer-events-none">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
          </span>
          <input type="text" id="global-search" placeholder="Cari menu atau fitur..." class="w-full bg-genesis-bg border border-genesis-borderSubtle rounded-[6px] py-1.5 pl-9 pr-12 text-[13px] text-genesis-textPrimary placeholder-genesis-neutral focus:border-genesis-indigo focus:ring-[3px] focus:ring-genesis-indigo/12 outline-none transition-all focus-ring">
          <span class="absolute right-3 top-2 bg-white border border-genesis-borderSubtle px-1.5 py-0.5 rounded text-[10px] text-genesis-neutral select-none font-mono">⌘K</span>
        </div>

        <!-- Right Side Icons & Profile -->
        <div class="flex items-center gap-4">
          <!-- Notification Alert -->
          <button class="text-genesis-textSecondary hover:text-genesis-textPrimary p-1.5 rounded-full transition-colors relative focus-ring">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
            <span class="absolute top-1.5 right-1.5 h-2 w-2 bg-genesis-error rounded-full ring-2 ring-white"></span>
          </button>
          
          <!-- Avatar User Dropdown -->
          <div class="flex items-center gap-2.5">
            <div class="h-8 w-8 rounded-full bg-genesis-indigo text-white font-bold flex items-center justify-center text-xs shrink-0 select-none">
              RM
            </div>
            <div class="hidden sm:block text-left">
              <span class="block text-xs font-semibold text-genesis-textPrimary">{{ auth()->user()->name ?? 'Administrator' }}</span>
              <span class="block text-[10px] text-genesis-textSecondary leading-none">PT Rusorasa Makmur</span>
            </div>
          </div>
        </div>
      </header>

      <!-- Content Container -->
      <main id="main-content" class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto">
        @if(session('success'))
          <div class="mb-6 bg-genesis-indigo/10 border border-genesis-indigo/25 text-genesis-indigo p-4 rounded-[6px] text-sm font-medium flex items-center gap-2">
            <span>✓</span> {{ session('success') }}
          </div>
        @endif
        @if($errors->any())
          <div class="mb-6 bg-genesis-error/10 border border-genesis-error/25 text-genesis-error p-4 rounded-[6px] text-sm font-medium">
            <ul class="list-disc list-inside">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @yield('content')
      </main>
    </div>
  </div>

  <!-- ==================== TOAST NOTIFICATION CONTAINER ==================== -->
  <div id="toast" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 bg-genesis-textPrimary text-white text-[13px] font-medium py-2.5 px-5 rounded-full shadow-lg border border-slate-800 transition-all duration-300 translate-y-12 opacity-0 pointer-events-none flex items-center gap-2">
    <span class="text-genesis-success">✓</span>
    <span id="toast-text">Data berhasil diperbarui</span>
  </div>

  <!-- ==================== JAVASCRIPT LOGIC ==================== -->
  <script>
    // --- Toast Notification Helper ---
    function triggerToast(message) {
      const toast = document.getElementById('toast');
      const toastText = document.getElementById('toast-text');
      if (toast && toastText) {
        toastText.textContent = message;
        toast.classList.remove('translate-y-12', 'opacity-0');
        toast.classList.add('translate-y-0', 'opacity-100');
        
        setTimeout(() => {
          toast.classList.add('translate-y-12', 'opacity-0');
          toast.classList.remove('translate-y-0', 'opacity-100');
        }, 3000);
      }
    }
  </script>
  @yield('scripts')
</body>
</html>
