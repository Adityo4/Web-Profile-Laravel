<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Rusorasa Makmur — Supplier Frozen Food Berkualitas & Higienis')</title>
  <meta name="description" content="@yield('meta_description', 'PT Rusorasa Makmur adalah supplier frozen food terpercaya. Menyediakan nugget, sosis, seafood, dimsum, dan kentang frozen berkualitas tinggi.')">

  <!-- SEO Meta Tags -->
  <meta name="robots" content="index, follow">
  <meta name="author" content="PT Rusorasa Makmur">
  <meta property="og:title" content="@yield('title', 'Rusorasa Makmur — Supplier Frozen Food Berkualitas & Higienis')">
  <meta property="og:description" content="Menyediakan produk frozen food premium untuk kebutuhan bisnis kuliner Anda dengan pengiriman cepat dan rantai dingin terjaga.">
  <meta property="og:type" content="website">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Vite Styles and Scripts -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <style>
    body {
      font-family: 'Inter', sans-serif;
      color: #111827;
      background-color: #FFFFFF;
    }

    .font-display-xl {
      font-family: 'Outfit', sans-serif;
      font-size: 3rem;
      line-height: 1.15;
      font-weight: 800;
    }

    @media (min-width: 768px) {
      .font-display-xl {
        font-size: 4rem;
      }
    }

    .font-display-lg {
      font-family: 'Outfit', sans-serif;
      font-size: 2.25rem;
      line-height: 1.2;
      font-weight: 700;
    }

    @media (min-width: 768px) {
      .font-display-lg {
        font-size: 3rem;
      }
    }

    .font-heading-lg {
      font-family: 'Outfit', sans-serif;
      font-size: 1.875rem;
      line-height: 1.25;
      font-weight: 700;
    }

    @media (min-width: 768px) {
      .font-heading-lg {
        font-size: 2.25rem;
      }
    }

    .font-heading-md {
      font-family: 'Outfit', sans-serif;
      font-size: 1.5rem;
      line-height: 1.3;
      font-weight: 600;
    }

    .font-body-lg {
      font-size: 1.125rem;
      line-height: 1.75rem;
    }

    .font-body-md {
      font-size: 1rem;
      line-height: 1.5rem;
    }

    .font-caption-sm {
      font-size: 0.875rem;
      line-height: 1.25rem;
    }

    .focus-ring {
      transition: box-shadow 120ms cubic-bezier(0.4, 0, 0.2, 1);
    }

    .focus-ring:focus-visible {
      outline: none;
      box-shadow: 0 0 0 2px #FFFFFF, 0 0 0 4px #2563EB;
    }

    .hero-pattern {
      background-image: radial-gradient(circle at 100% 100%, #eff6ff 0%, transparent 60%);
    }
  </style>
</head>

<body class="bg-semantic-bgPrimary text-semantic-textPrimary antialiased selection:bg-brand-accent/20 selection:text-brand-dark">

  <!-- Skip to content for Accessibility -->
  <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 bg-brand-accent text-white px-4 py-2 rounded-md font-medium z-[100] focus-ring">
    Lompat ke Konten Utama
  </a>

  <!-- ==================== HEADER & NAVIGATION ==================== -->
  <header class="sticky top-0 z-50 bg-white border-b border-slate-100 shadow-sm transition-all duration-200" id="main-header">
    <nav class="max-w-7xl mx-auto flex items-center justify-between py-4 px-6 md:px-12" aria-label="Navigasi Utama">
      <!-- Logo -->
      <a href="{{ url('/') }}" class="flex items-center gap-2 group focus-ring rounded-lg p-1" aria-label="Kembali ke Beranda Rusorasa Makmur">
        <div class="h-10 w-10 flex items-center justify-center group-hover:scale-105 transition-transform duration-fast overflow-hidden">
          <img src="{{ asset('assets/images/fbb64076-8aaa-4117-b360-7d59b8a8e6c3-removebg-preview.png') }}" alt="Logo Rusorasa Makmur" class="w-full h-full object-contain">
        </div>
        <div class="flex flex-col">
          <span class="font-outfit font-extrabold text-lg tracking-tight text-brand-dark leading-none">RUSORASA</span>
          <span class="font-outfit font-semibold text-xs tracking-widest text-brand-accent leading-none mt-1">MAKMUR</span>
        </div>
      </a>

      <!-- Desktop Navigation Menu -->
      <div class="hidden md:flex items-center gap-8" role="menubar">
        <a href="{{ url('/') }}#beranda" class="text-semantic-textSecondary hover:text-brand-dark font-medium transition-colors duration-fast focus-ring rounded-md py-1 px-2" role="menuitem">Beranda</a>
        <a href="{{ url('/about') }}" class="text-semantic-textSecondary hover:text-brand-dark font-medium transition-colors duration-fast focus-ring rounded-md py-1 px-2" role="menuitem">Tentang Kami</a>
        <a href="{{ url('/products') }}" class="text-semantic-textSecondary hover:text-brand-dark font-medium transition-colors duration-fast focus-ring rounded-md py-1 px-2" role="menuitem">Produk</a>
        <a href="{{ url('/') }}#keunggulan" class="text-semantic-textSecondary hover:text-brand-dark font-medium transition-colors duration-fast focus-ring rounded-md py-1 px-2" role="menuitem">Layanan</a>
        <a href="{{ url('/') }}#galeri" class="text-semantic-textSecondary hover:text-brand-dark font-medium transition-colors duration-fast focus-ring rounded-md py-1 px-2" role="menuitem">Galeri</a>
        <a href="{{ url('/') }}#testimoni" class="text-semantic-textSecondary hover:text-brand-dark font-medium transition-colors duration-fast focus-ring rounded-md py-1 px-2" role="menuitem">Testimoni</a>
        <a href="{{ url('/') }}#kontak" class="text-semantic-textSecondary hover:text-brand-dark font-medium transition-colors duration-fast focus-ring rounded-md py-1 px-2" role="menuitem">Kontak</a>
      </div>

      <!-- Desktop Call to Action Button -->
      <div class="hidden md:block">
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('whatsapp_number', '085172341753')) }}" target="_blank" rel="noopener"
          class="bg-brand-dark hover:bg-brand-slate text-white font-semibold px-5 py-2.5 rounded-lg inline-flex items-center gap-2 shadow-sm transition-all duration-base hover:-translate-y-0.5 active:translate-y-0 focus-ring">
          <svg class="h-5 w-5 text-green-400 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.73-1.45L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436.002 9.858-4.417 9.86-9.86.002-2.638-1.017-5.114-2.873-6.973C16.588 1.912 14.116.893 11.5.892c-5.44 0-9.861 4.418-9.863 9.862-.001 1.702.461 3.366 1.337 4.815l-.997 3.637 3.737-.98c1.54.84 3.097 1.278 4.343 1.278zm10.963-7.531c-.3-.15-1.771-.875-2.046-.975-.276-.1-.476-.15-.676.15-.2.3-.775.975-.95 1.175-.175.2-.35.225-.65.075-.3-.15-1.267-.467-2.414-1.49-.893-.797-1.495-1.78-1.67-2.08-.175-.3-.018-.462.133-.61.135-.135.3-.35.45-.525.15-.175.2-.3.3-.5.1-.2.05-.375-.025-.525-.075-.15-.676-1.63-1.025-2.475-.3-.725-.6-1.125-.85-1.125-.2-.01-.425-.01-.65-.01-.225 0-.58.085-.885.42-.3.337-1.16 1.137-1.16 2.77 0 1.63 1.185 3.205 1.35 3.425.165.225 2.33 3.558 5.64 4.99.787.34 1.4.544 1.88.7.79.25 1.51.215 2.078.13.634-.095 1.772-.725 2.022-1.425.25-.7.25-1.3.175-1.425-.076-.125-.276-.2-.576-.35z" />
          </svg>
          Konsultasi Sekarang
        </a>
      </div>

      <!-- Mobile Menu Button -->
      <button class="md:hidden p-2 text-brand-dark focus-ring rounded-lg" id="mobile-menu-toggle" aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka Menu Navigasi">
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16m-7 6h7" id="hamburger-icon" />
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" class="hidden" id="close-icon" />
        </svg>
      </button>
    </nav>

    <!-- Mobile Drawer Menu -->
    <div class="md:hidden hidden bg-white border-t border-slate-100 py-4 px-6 absolute left-0 right-0 shadow-lg animate-fade-in" id="mobile-menu" aria-label="Navigasi Mobile">
      <div class="flex flex-col gap-4">
        <a href="{{ url('/') }}#beranda" class="text-semantic-textSecondary hover:text-brand-dark font-medium py-2 transition-colors duration-fast focus-ring rounded-md" role="menuitem">Beranda</a>
        <a href="{{ url('/about') }}" class="text-semantic-textSecondary hover:text-brand-dark font-medium py-2 transition-colors duration-fast focus-ring rounded-md" role="menuitem">Tentang Kami</a>
        <a href="{{ url('/products') }}" class="text-semantic-textSecondary hover:text-brand-dark font-medium py-2 transition-colors duration-fast focus-ring rounded-md" role="menuitem">Produk</a>
        <a href="{{ url('/') }}#keunggulan" class="text-semantic-textSecondary hover:text-brand-dark font-medium py-2 transition-colors duration-fast focus-ring rounded-md" role="menuitem">Layanan</a>
        <a href="{{ url('/') }}#galeri" class="text-semantic-textSecondary hover:text-brand-dark font-medium py-2 transition-colors duration-fast focus-ring rounded-md" role="menuitem">Galeri</a>
        <a href="{{ url('/') }}#testimoni" class="text-semantic-textSecondary hover:text-brand-dark font-medium py-2 transition-colors duration-fast focus-ring rounded-md" role="menuitem">Testimoni</a>
        <a href="{{ url('/') }}#kontak" class="text-semantic-textSecondary hover:text-brand-dark font-medium py-2 transition-colors duration-fast focus-ring rounded-md" role="menuitem">Kontak</a>
        <hr class="border-slate-100 my-2">
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('whatsapp_number', '085172341753')) }}" target="_blank" rel="noopener"
          class="bg-brand-dark hover:bg-brand-slate text-white font-semibold py-3 rounded-lg text-center flex items-center justify-center gap-2 shadow-sm transition-colors duration-fast focus-ring">
          <svg class="h-5 w-5 text-green-400 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.73-1.45L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436.002 9.858-4.417 9.86-9.86.002-2.638-1.017-5.114-2.873-6.973C16.588 1.912 14.116.893 11.5.892c-5.44 0-9.861 4.418-9.863 9.862-.001 1.702.461 3.366 1.337 4.815l-.997 3.637 3.737-.98c1.54.84 3.097 1.278 4.343 1.278zm10.963-7.531c-.3-.15-1.771-.875-2.046-.975-.276-.1-.476-.15-.676.15-.2.3-.775.975-.95 1.175-.175.2-.35.225-.65.075-.3-.15-1.267-.467-2.414-1.49-.893-.797-1.495-1.78-1.67-2.08-.175-.3-.018-.462.133-.61.135-.135.3-.35.45-.525.15-.175.2-.3.3-.5.1-.2.05-.375-.025-.525-.075-.15-.676-1.63-1.025-2.475-.3-.725-.6-1.125-.85-1.125-.2-.01-.425-.01-.65-.01-.225 0-.58.085-.885.42-.3.337-1.16 1.137-1.16 2.77 0 1.63 1.185 3.205 1.35 3.425.165.225 2.33 3.558 5.64 4.99.787.34 1.4.544 1.88.7.79.25 1.51.215 2.078.13.634-.095 1.772-.725 2.022-1.425.25-.7.25-1.3.175-1.425-.076-.125-.276-.2-.576-.35z" />
          </svg>
          Konsultasi Sekarang
        </a>
      </div>
    </div>
  </header>

  <!-- ==================== MAIN CONTENT ==================== -->
  <main id="main-content">
    @yield('content')
  </main>

  <!-- ==================== FOOTER ==================== -->
  <footer class="bg-brand-dark text-slate-300 py-16 px-6 md:px-12">
    <div class="max-w-7xl mx-auto">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-12 text-left mb-16">

        <!-- Column 1: Company Profile -->
        <div class="md:col-span-4 flex flex-col items-start gap-6">
          <a href="{{ url('/') }}" class="flex items-center gap-2 group focus-ring rounded p-1">
            <div class="h-10 w-10 flex items-center justify-center bg-white rounded-md overflow-hidden p-1">
              <img src="{{ asset('assets/images/fbb64076-8aaa-4117-b360-7d59b8a8e6c3-removebg-preview.png') }}" alt="Logo Rusorasa Makmur" class="w-full h-full object-contain">
            </div>
            <div class="flex flex-col">
              <span class="font-outfit font-extrabold text-lg tracking-tight text-white leading-none">RUSORASA</span>
              <span class="font-outfit font-semibold text-xs tracking-widest text-blue-400 leading-none mt-1">MAKMUR</span>
            </div>
          </a>
          <p class="font-body-md text-slate-400 leading-relaxed">
            Penyedia makanan beku (frozen food) premium, higienis, bersertifikasi halal, dengan jaminan cold chain system untuk menjaga kualitas terbaik hingga ke tangan Anda.
          </p>
        </div>

        <!-- Column 2: Navigation Links -->
        <div class="md:col-span-2 md:col-start-6 flex flex-col items-start">
          <h3 class="font-outfit font-bold text-white text-base mb-6">Tautan Utama</h3>
          <ul class="space-y-3 font-caption-sm">
            <li><a href="{{ url('/') }}#beranda" class="hover:text-white transition-colors focus-ring rounded">Beranda</a></li>
            <li><a href="{{ url('/about') }}" class="hover:text-white transition-colors focus-ring rounded">Tentang Kami</a></li>
            <li><a href="{{ url('/products') }}" class="hover:text-white transition-colors focus-ring rounded">Katalog Produk</a></li>
            <li><a href="{{ url('/') }}#keunggulan" class="hover:text-white transition-colors focus-ring rounded">Layanan Kami</a></li>
          </ul>
        </div>

        <!-- Column 3: Product Categories -->
        <div class="md:col-span-2 flex flex-col items-start">
          <h3 class="font-outfit font-bold text-white text-base mb-6">Kategori Produk</h3>
          <ul class="space-y-3 font-caption-sm">
            <li><a href="{{ url('/products?category=nugget') }}" class="hover:text-white transition-colors focus-ring rounded">Nugget Olahan</a></li>
            <li><a href="{{ url('/products?category=sosis') }}" class="hover:text-white transition-colors focus-ring rounded">Sosis Premium</a></li>
            <li><a href="{{ url('/products?category=seafood') }}" class="hover:text-white transition-colors focus-ring rounded">Seafood Beku</a></li>
            <li><a href="{{ url('/products?category=dimsum') }}" class="hover:text-white transition-colors focus-ring rounded">Dimsum Kukus</a></li>
            <li><a href="{{ url('/products?category=kentang') }}" class="hover:text-white transition-colors focus-ring rounded">Kentang Goreng</a></li>
          </ul>
        </div>

        <!-- Column 4: Contact & Operations -->
        <div class="md:col-span-3 flex flex-col items-start" id="kontak">
          <h3 class="font-outfit font-bold text-white text-base mb-6">Kontak Kami</h3>
          <ul class="space-y-4 font-caption-sm text-slate-400">
            <li class="flex items-start gap-2.5">
              <svg class="h-5 w-5 text-blue-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
              </svg>
              <span>{{ \App\Models\Setting::get('address', 'Jl. Raya Frozen Food No. 123, Kawasan Industri Logistik, Jakarta') }}</span>
            </li>
            <li class="flex items-center gap-2.5">
              <svg class="h-5 w-5 text-blue-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h2.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
              </svg>
              <span>{{ \App\Models\Setting::get('phone', '(021) 8765-4321') }}</span>
            </li>
            <li class="flex items-center gap-2.5">
              <svg class="h-5 w-5 text-blue-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
              </svg>
              <span>{{ \App\Models\Setting::get('email', 'info@rusorasamakmur.com') }}</span>
            </li>
            <li class="border-t border-slate-800 pt-4 flex flex-col gap-1 w-full">
              <span class="font-outfit font-bold text-white text-xs uppercase tracking-wider block">Jam Operasional:</span>
              <span>{{ \App\Models\Setting::get('ops_days', 'Senin - Sabtu') }}: {{ \App\Models\Setting::get('ops_hours', '08.00 - 17.00 WIB') }}</span>
              <span>Minggu: Libur (Tutup)</span>
            </li>
          </ul>
        </div>

      </div>

      <!-- Bottom Bar -->
      <div class="border-t border-slate-800 pt-8 mt-8 flex flex-col sm:flex-row items-center justify-between gap-4 font-caption-sm text-slate-500">
        <p>© 2026 PT Rusorasa Makmur. Hak Cipta Dilindungi Undang-Undang.</p>
        <div class="flex gap-6">
          <a href="#" class="hover:text-slate-400 transition-colors focus-ring rounded">Kebijakan Privasi</a>
          <a href="#" class="hover:text-slate-400 transition-colors focus-ring rounded">Syarat & Ketentuan</a>
        </div>
      </div>

    </div>
  </footer>

  <!-- ==================== FLOATING WHATSAPP CHAT BUTTON ==================== -->
  <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('whatsapp_number', '085172341753')) }}" target="_blank" rel="noopener"
    class="fixed bottom-6 right-6 z-40 bg-green-500 hover:bg-green-600 text-white p-3.5 rounded-full shadow-2xl transition-all duration-base hover:-translate-y-1 active:translate-y-0 flex items-center justify-center group focus-ring animate-bounce"
    aria-label="Hubungi kami melalui WhatsApp">
    <svg class="h-7 w-7 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
      <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.73-1.45L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436.002 9.858-4.417 9.86-9.86.002-2.638-1.017-5.114-2.873-6.973C16.588 1.912 14.116.893 11.5.892c-5.44 0-9.861 4.418-9.863 9.862-.001 1.702.461 3.366 1.337 4.815l-.997 3.637 3.737-.98c1.54.84 3.097 1.278 4.343 1.278zm10.963-7.531c-.3-.15-1.771-.875-2.046-.975-.276-.1-.476-.15-.676.15-.2.3-.775.975-.95 1.175-.175.2-.35.225-.65.075-.3-.15-1.267-.467-2.414-1.49-.893-.797-1.495-1.78-1.67-2.08-.175-.3-.018-.462.133-.61.135-.135.3-.35.45-.525.15-.175.2-.3.3-.5.1-.2.05-.375-.025-.525-.075-.15-.676-1.63-1.025-2.475-.3-.725-.6-1.125-.85-1.125-.2-.01-.425-.01-.65-.01-.225 0-.58.085-.885.42-.3.337-1.16 1.137-1.16 2.77 0 1.63 1.185 3.205 1.35 3.425.165.225 2.33 3.558 5.64 4.99.787.34 1.4.544 1.88.7.79.25 1.51.215 2.078.13.634-.095 1.772-.725 2.022-1.425.25-.7.25-1.3.175-1.425-.076-.125-.276-.2-.576-.35z" />
    </svg>
    <span class="max-w-0 overflow-hidden group-hover:max-w-xs group-hover:ml-2 font-outfit font-bold text-sm transition-all duration-300 ease-in-out whitespace-nowrap">Hubungi Kami</span>
  </a>

  <!-- ==================== JAVASCRIPT LOGIC ==================== -->
  <script>
    // --- Mobile Menu Toggle ---
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const hamburgerIcon = document.getElementById('hamburger-icon');
    const closeIcon = document.getElementById('close-icon');

    if (mobileMenuToggle && mobileMenu) {
      mobileMenuToggle.addEventListener('click', () => {
        const isExpanded = mobileMenuToggle.getAttribute('aria-expanded') === 'true';
        mobileMenuToggle.setAttribute('aria-expanded', !isExpanded);
        mobileMenu.classList.toggle('hidden');
        hamburgerIcon.classList.toggle('hidden');
        closeIcon.classList.toggle('hidden');
      });

      // Close mobile menu when a link is clicked
      const mobileMenuLinks = mobileMenu.querySelectorAll('a');
      mobileMenuLinks.forEach(link => {
        link.addEventListener('click', () => {
          mobileMenu.classList.add('hidden');
          hamburgerIcon.classList.remove('hidden');
          closeIcon.classList.add('hidden');
          mobileMenuToggle.setAttribute('aria-expanded', 'false');
        });
      });
    }

    // --- Active Navbar Styling & Scroll Behavior ---
    const header = document.getElementById('main-header');
    if (header) {
      window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
          header.classList.add('py-2', 'shadow-md');
          header.classList.remove('py-4', 'shadow-sm');
        } else {
          header.classList.add('py-4', 'shadow-sm');
          header.classList.remove('py-2', 'shadow-md');
        }
      });
    }
  </script>
  @yield('scripts')
</body>

</html>
