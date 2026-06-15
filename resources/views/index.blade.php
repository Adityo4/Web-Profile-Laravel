@extends('layouts.app')

@section('title', 'Rusorasa Makmur — Supplier Frozen Food Berkualitas & Higienis')

@section('content')

    <!-- ==================== HERO SECTION & NILAI UTAMA (F-001) ==================== -->
    <section id="beranda"
      class="relative bg-gradient-to-br from-blue-50/50 via-white to-white py-12 md:py-24 px-6 md:px-12 overflow-hidden hero-pattern">
      <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Text Column -->
        <div class="lg:col-span-7 flex flex-col items-start text-left">
          <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-blue-100/70 border border-blue-200 text-brand-slate font-medium font-caption-sm mb-6 animate-pulse">
            <span class="h-2 w-2 rounded-full bg-brand-accent"></span>
            Supplier Frozen Food No. 1 Pilihan Mitra Bisnis
          </div>
          <h1 class="font-display-xl text-brand-dark mb-6 tracking-tight leading-tight">
            Supplier Frozen Food Berkualitas & Higienis untuk Bisnis Anda
          </h1>
          <p class="font-body-lg text-semantic-textSecondary mb-8 max-w-2xl">
            Menyediakan berbagai produk frozen food pilihan dengan kualitas premium, higienis, dan harga kompetitif untuk mendukung kesuksesan bisnis kuliner Anda.
          </p>
          <div class="flex flex-wrap gap-4 w-full sm:w-auto">
            <a href="{{ url('/products') }}"
              class="w-full sm:w-auto text-center bg-brand-accent hover:bg-brand-accentHover text-white font-bold px-8 py-3.5 rounded-lg shadow-lg hover:shadow-xl transition-all duration-base hover:-translate-y-0.5 active:translate-y-0 focus-ring">
              Lihat Produk
            </a>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('whatsapp_number', '085172341753')) }}" target="_blank" rel="noopener"
              class="w-full sm:w-auto text-center border-2 border-brand-dark hover:bg-brand-dark hover:text-white text-brand-dark font-bold px-8 py-3 rounded-lg transition-all duration-base hover:-translate-y-0.5 active:translate-y-0 inline-flex items-center justify-center gap-2 focus-ring">
              <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h2.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
              </svg>
              Konsultasi Sekarang
            </a>
          </div>
        </div>

        <!-- Visual Image Column -->
        <div class="lg:col-span-5 relative w-full h-[320px] md:h-[450px] rounded-3xl overflow-hidden shadow-2xl border-4 border-white">
          <img src="{{ asset('assets/images/Gemini_Generated_Image_1goqro1goqro1goq.png') }}"
            alt="Visualisasi produk frozen food segar berkualitas premium Rusorasa Makmur"
            class="w-full h-full object-cover transform hover:scale-105 transition-transform duration-[1000ms]">
          <!-- Decorative Badge overlay -->
          <div class="absolute bottom-6 left-6 bg-white/95 backdrop-blur-sm p-4 rounded-2xl shadow-xl flex items-center gap-3 border border-slate-100 max-w-xs">
            <div class="h-12 w-12 rounded-xl bg-blue-100 flex items-center justify-center text-brand-accent shrink-0">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
              </svg>
            </div>
            <div>
              <h3 class="font-outfit font-bold text-sm text-brand-dark leading-tight">Teruji Higienis</h3>
              <p class="text-xs text-semantic-textSecondary mt-1 leading-snug">Standar BPOM & HALAL MUI terjamin.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- BOTTOM BANNER: TIGA PILAR LAYANAN UTAMA -->
      <div class="max-w-7xl mx-auto mt-16 md:mt-24">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 bg-white p-8 rounded-2xl shadow-xl border border-slate-100">
          <!-- Pilar 1 -->
          <div class="flex items-start gap-4 p-4 hover:bg-slate-50 rounded-xl transition-colors duration-fast">
            <div class="h-12 w-12 rounded-xl bg-blue-50 text-brand-accent flex items-center justify-center shrink-0 shadow-sm border border-blue-100">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v18M3 12h18m-3-3l-3-3m0 12l3-3M9 6L6 9m0 6l3 3"></path>
              </svg>
            </div>
            <div>
              <h3 class="font-outfit font-bold text-brand-dark text-base">Rantai Dingin Terjaga</h3>
              <p class="font-body-md text-semantic-textSecondary mt-2">Cold chain system terjamin dari gudang hingga pengiriman untuk menjaga kesegaran optimal.</p>
            </div>
          </div>

          <!-- Pilar 2 -->
          <div class="flex items-start gap-4 p-4 hover:bg-slate-50 rounded-xl transition-colors duration-fast">
            <div class="h-12 w-12 rounded-xl bg-green-50 text-semantic-success flex items-center justify-center shrink-0 shadow-sm border border-green-100">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
              </svg>
            </div>
            <div>
              <h3 class="font-outfit font-bold text-brand-dark text-base">Higienis & Aman</h3>
              <p class="font-body-md text-semantic-textSecondary mt-2">Seluruh produk bersertifikasi halal, diproses dengan pengawasan ketat, bersih, dan higienis.</p>
            </div>
          </div>

          <!-- Pilar 3 -->
          <div class="flex items-start gap-4 p-4 hover:bg-slate-50 rounded-xl transition-colors duration-fast">
            <div class="h-12 w-12 rounded-xl bg-orange-50 text-semantic-warning flex items-center justify-center shrink-0 shadow-sm border border-orange-100">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10M13 8h7.88a1 1 0 01.97.8l1.07 5.33a1 1 0 01-.97 1.2H13v-6.33z"></path>
              </svg>
            </div>
            <div>
              <h3 class="font-outfit font-bold text-brand-dark text-base">Pengiriman Cepat & Tepat</h3>
              <p class="font-body-md text-semantic-textSecondary mt-2">Armada cold storage kami menjamin pengantaran produk tepat waktu demi kelancaran stok bisnis Anda.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ==================== PROFIL PERUSAHAAN / TENTANG KAMI (F-002) ==================== -->
    <section id="tentang-kami" class="py-20 px-6 md:px-12 bg-white">
      <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
          <!-- Image Layout Column (Left) -->
          <div class="lg:col-span-5 grid grid-cols-2 gap-4 relative">
            <div class="space-y-4">
              <div class="rounded-2xl overflow-hidden shadow-md h-48 md:h-64">
                <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=400&q=80"
                  alt="Gudang Rusorasa Makmur yang bersih dan rapi"
                  class="w-full h-full object-cover hover:scale-105 transition-transform duration-base">
              </div>
              <div class="rounded-2xl overflow-hidden shadow-md h-32 md:h-44 bg-brand-slate text-white flex flex-col justify-center p-6 border border-slate-100">
                <span class="font-outfit font-bold text-3xl md:text-4xl text-blue-400">100%</span>
                <span class="text-xs md:text-sm font-medium text-slate-300 mt-2">Kualitas Bahan Makanan Segar Terjamin</span>
              </div>
            </div>
            <div class="space-y-4 pt-8">
              <div class="rounded-2xl overflow-hidden shadow-md h-32 md:h-44 bg-brand-accent text-white flex flex-col justify-center p-6">
                <span class="font-outfit font-bold text-3xl md:text-4xl text-white">BPOM</span>
                <span class="text-xs md:text-sm font-medium text-blue-100 mt-2">Sertifikasi Standar Keamanan Pangan</span>
              </div>
              <div class="rounded-2xl overflow-hidden shadow-md h-48 md:h-64">
                <img src="https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=400&q=80"
                  alt="Armada Truk Pengiriman Cold Chain Rusorasa Makmur"
                  class="w-full h-full object-cover hover:scale-105 transition-transform duration-base">
              </div>
            </div>
          </div>

          <!-- Description Column (Right) -->
          <div class="lg:col-span-7 flex flex-col items-start">
            <span class="text-brand-accent font-outfit font-bold text-sm tracking-wider uppercase mb-2">Profil Perusahaan</span>
            <h2 class="font-display-lg text-brand-dark mb-6 tracking-tight">Solusi Frozen Food Untuk Bisnis Anda</h2>
            <p class="font-body-md text-semantic-textSecondary mb-8 leading-relaxed">
              <strong>Rusorasa Makmur</strong> adalah perusahaan supplier frozen food terkemuka yang berkomitmen menyediakan produk berkualitas tinggi dengan standar keamanan pangan terbaik. Kami melayani pengadaan bahan baku frozen food skala kecil maupun besar untuk restoran, katering, hotel, reseller, dan pelaku bisnis kuliner di berbagai wilayah.
            </p>

            <!-- 4 Pilar Komitmen Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 w-full mb-8">
              <!-- Pilar 1 -->
              <div class="flex gap-3">
                <div class="h-8 w-8 rounded-lg bg-blue-50 text-brand-accent flex items-center justify-center shrink-0 mt-0.5">
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
                <div class="text-left">
                  <h4 class="font-outfit font-bold text-brand-dark text-sm">Produk Berkualitas</h4>
                  <p class="font-caption-sm text-semantic-textSecondary mt-1">Dipilih hanya dari bahan mentah segar dan diproses secara higienis.</p>
                </div>
              </div>

              <!-- Pilar 2 -->
              <div class="flex gap-3">
                <div class="h-8 w-8 rounded-lg bg-blue-50 text-brand-accent flex items-center justify-center shrink-0 mt-0.5">
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                  </svg>
                </div>
                <div class="text-left">
                  <h4 class="font-outfit font-bold text-brand-dark text-sm">Distribusi Luas</h4>
                  <p class="font-caption-sm text-semantic-textSecondary mt-1">Melayani pengiriman cepat ke berbagai kota dengan armada terpercaya.</p>
                </div>
              </div>

              <!-- Pilar 3 -->
              <div class="flex gap-3">
                <div class="h-8 w-8 rounded-lg bg-blue-50 text-brand-accent flex items-center justify-center shrink-0 mt-0.5">
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 9.172V5L8 4z"></path>
                  </svg>
                </div>
                <div class="text-left">
                  <h4 class="font-outfit font-bold text-brand-dark text-sm">Standar Higienis Tinggi</h4>
                  <p class="font-caption-sm text-semantic-textSecondary mt-1">Mengadopsi sistem Hazard Analysis Critical Control Point (HACCP).</p>
                </div>
              </div>

              <!-- Pilar 4 -->
              <div class="flex gap-3">
                <div class="h-8 w-8 rounded-lg bg-blue-50 text-brand-accent flex items-center justify-center shrink-0 mt-0.5">
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                  </svg>
                </div>
                <div class="text-left">
                  <h4 class="font-outfit font-bold text-brand-dark text-sm">Pelayanan Profesional</h4>
                  <p class="font-caption-sm text-semantic-textSecondary mt-1">Tim Customer Service & Delivery yang berpengalaman membantu Anda.</p>
                </div>
              </div>
            </div>

            <!-- CTA Button -->
            <a href="{{ url('/about') }}"
              class="border-2 border-brand-accent text-brand-accent hover:bg-brand-accent hover:text-white font-bold px-6 py-3 rounded-lg transition-all duration-base hover:-translate-y-0.5 active:translate-y-0 flex items-center gap-2 focus-ring">
              Selengkapnya Tentang Kami
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
              </svg>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- ==================== KATALOG KATEGORI PRODUK (F-003) ==================== -->
    <section id="produk" class="py-20 px-6 md:px-12 bg-semantic-bgSecondary">
      <div class="max-w-7xl mx-auto">
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
          <div class="text-left">
            <span class="text-brand-accent font-outfit font-bold text-sm tracking-wider uppercase mb-2">Katalog Kami</span>
            <h2 class="font-display-lg text-brand-dark tracking-tight">Kategori Produk Unggulan</h2>
            <p class="font-body-md text-semantic-textSecondary mt-2 max-w-xl">Temukan beragam pilihan produk frozen food olahan berkualitas tinggi yang siap disajikan untuk kebutuhan bisnis kuliner Anda.</p>
          </div>
          <a href="{{ url('/products') }}"
            class="mt-4 md:mt-0 inline-flex items-center gap-2 text-brand-accent hover:text-brand-accentHover font-bold group transition-colors duration-fast focus-ring rounded p-1">
            Lihat Semua Produk
            <svg class="h-5 w-5 transform group-hover:translate-x-1 transition-transform duration-fast" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
            </svg>
          </a>
        </div>

        <!-- Category Grid -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-6">
          @foreach($categories as $cat)
          <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex flex-col items-center text-center group hover:shadow-xl hover:border-blue-100 transition-all duration-base hover:-translate-y-1">
            <div class="h-28 w-28 rounded-full overflow-hidden mb-5 border-4 border-slate-50 group-hover:border-blue-50 transition-colors duration-fast shrink-0 flex items-center justify-center bg-slate-50 text-4xl">
              @if(in_array($cat->image_url, ['🍖','🌭','🐟','🥟','🍟','📦']))
                <span>{{ $cat->image_url }}</span>
              @else
                <img src="{{ asset($cat->image_url ?: 'https://images.unsplash.com/photo-1562967916-eb82221dfb92?auto=format&fit=crop&w=200&q=80') }}" alt="Kategori {{ $cat->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-base">
              @endif
            </div>
            <h3 class="font-outfit font-bold text-brand-dark text-lg mb-2">{{ $cat->name }}</h3>
            <p class="font-caption-sm text-semantic-textSecondary mb-4 line-clamp-2">{{ $cat->description }}</p>
            <a href="{{ url('/products?category=' . $cat->slug) }}"
              class="text-xs text-brand-accent font-semibold flex items-center gap-1 group/btn focus-ring rounded py-1 px-2"
              aria-label="Tanya tentang produk {{ $cat->name }}">
              Lihat Kategori
              <span class="transform group-hover/btn:translate-x-0.5 transition-transform">→</span>
            </a>
          </div>
          @endforeach
        </div>
      </div>
    </section>

    <!-- ==================== MENGAPA MEMILIH KAMI & COUNTER (F-004) ==================== -->
    <section id="keunggulan" class="relative py-24 px-6 md:px-12 text-white bg-cover bg-center overflow-hidden"
      style="background-image: url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80');">
      <!-- Overlay matching skin.md guidelines for text contrast -->
      <div class="absolute inset-0 bg-[#0B2545]/90 z-0"></div>

      <div class="max-w-7xl mx-auto relative z-10">
        <!-- Section Header -->
        <div class="max-w-3xl mb-16 text-left">
          <span class="text-blue-400 font-outfit font-bold text-sm tracking-wider uppercase mb-2 block">Mengapa Kami?</span>
          <h2 class="font-display-lg text-white mb-6 tracking-tight">Komitmen Kami Untuk Kualitas Bisnis Anda</h2>
          <p class="font-body-md text-slate-300">Kami percaya keberlanjutan bisnis kuliner sangat bergantung pada pasokan bahan baku berkualitas dan ketepatan waktu pengiriman. Itulah prioritas utama kami.</p>
        </div>

        <!-- 6 Keunggulan Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-20 text-left">
          <!-- Keunggulan 1 -->
          <div class="bg-white/5 backdrop-blur-sm p-6 rounded-2xl border border-white/10 hover:border-blue-400/40 transition-colors duration-fast flex gap-4">
            <div class="h-10 w-10 rounded-lg bg-blue-500/10 text-blue-400 flex items-center justify-center shrink-0 border border-blue-500/20">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
            </div>
            <div>
              <h3 class="font-outfit font-bold text-white text-base">Produk Berkualitas</h3>
              <p class="font-caption-sm text-slate-300 mt-2">Diproduksi dan diseleksi dari bahan baku terbaik untuk rasa dan mutu premium.</p>
            </div>
          </div>

          <!-- Keunggulan 2 -->
          <div class="bg-white/5 backdrop-blur-sm p-6 rounded-2xl border border-white/10 hover:border-blue-400/40 transition-colors duration-fast flex gap-4">
            <div class="h-10 w-10 rounded-lg bg-blue-500/10 text-blue-400 flex items-center justify-center shrink-0 border border-blue-500/20">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
              </svg>
            </div>
            <div>
              <h3 class="font-outfit font-bold text-white text-base">Higienis & Aman</h3>
              <p class="font-caption-sm text-slate-300 mt-2">Diproses menggunakan peralatan higienis modern dan pengemasan kedap udara aman.</p>
            </div>
          </div>

          <!-- Keunggulan 3 -->
          <div class="bg-white/5 backdrop-blur-sm p-6 rounded-2xl border border-white/10 hover:border-blue-400/40 transition-colors duration-fast flex gap-4">
            <div class="h-10 w-10 rounded-lg bg-blue-500/10 text-blue-400 flex items-center justify-center shrink-0 border border-blue-500/20">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <div>
              <h3 class="font-outfit font-bold text-white text-base">Pengiriman Tepat Waktu</h3>
              <p class="font-caption-sm text-slate-300 mt-2">Penjadwalan yang andal untuk menjamin pasokan kuliner Anda tidak pernah terputus.</p>
            </div>
          </div>

          <!-- Keunggulan 4 -->
          <div class="bg-white/5 backdrop-blur-sm p-6 rounded-2xl border border-white/10 hover:border-blue-400/40 transition-colors duration-fast flex gap-4">
            <div class="h-10 w-10 rounded-lg bg-blue-500/10 text-blue-400 flex items-center justify-center shrink-0 border border-blue-500/20">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <div>
              <h3 class="font-outfit font-bold text-white text-base">Harga Kompetitif</h3>
              <p class="font-caption-sm text-slate-300 mt-2">Harga bersaing dengan skema kemitraan bisnis yang transparan dan menguntungkan.</p>
            </div>
          </div>

          <!-- Keunggulan 5 -->
          <div class="bg-white/5 backdrop-blur-sm p-6 rounded-2xl border border-white/10 hover:border-blue-400/40 transition-colors duration-fast flex gap-4">
            <div class="h-10 w-10 rounded-lg bg-blue-500/10 text-blue-400 flex items-center justify-center shrink-0 border border-blue-500/20">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
              </svg>
            </div>
            <div>
              <h3 class="font-outfit font-bold text-white text-base">Rantai Dingin Terjaga</h3>
              <p class="font-caption-sm text-slate-300 mt-2">Suhu dingin yang stabil dipantau ketat sejak produksi hingga barang diterima Anda.</p>
            </div>
          </div>

          <!-- Keunggulan 6 -->
          <div class="bg-white/5 backdrop-blur-sm p-6 rounded-2xl border border-white/10 hover:border-blue-400/40 transition-colors duration-fast flex gap-4">
            <div class="h-10 w-10 rounded-lg bg-blue-500/10 text-blue-400 flex items-center justify-center shrink-0 border border-blue-500/20">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
              </svg>
            </div>
            <div>
              <h3 class="font-outfit font-bold text-white text-base">Pelayanan Profesional</h3>
              <p class="font-caption-sm text-slate-300 mt-2">Tim marketing dan lapangan tanggap siap memandu pemesanan secara mudah.</p>
            </div>
          </div>
        </div>

        <!-- STATS BANNER / COUNTER -->
        <div class="border-t border-white/15 pt-16">
          <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center">
            <div>
              <span class="font-outfit font-extrabold text-5xl text-blue-400 block tracking-tight">10+</span>
              <span class="text-xs md:text-sm font-semibold uppercase tracking-wider text-slate-300 mt-2 block">Tahun Pengalaman</span>
            </div>
            <div>
              <span class="font-outfit font-extrabold text-5xl text-blue-400 block tracking-tight">{{ $productsCount }}+</span>
              <span class="text-xs md:text-sm font-semibold uppercase tracking-wider text-slate-300 mt-2 block">Produk Berkualitas</span>
            </div>
            <div>
              <span class="font-outfit font-extrabold text-5xl text-blue-400 block tracking-tight">1000+</span>
              <span class="text-xs md:text-sm font-semibold uppercase tracking-wider text-slate-300 mt-2 block">Pelanggan Setia</span>
            </div>
            <div>
              <span class="font-outfit font-extrabold text-5xl text-blue-400 block tracking-tight">20+</span>
              <span class="text-xs md:text-sm font-semibold uppercase tracking-wider text-slate-300 mt-2 block">Kota Distribusi</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ==================== GALERI PROSES & DISTRIBUSI (F-005) ==================== -->
    <section id="galeri" class="py-20 px-6 md:px-12 bg-white">
      <div class="max-w-7xl mx-auto">
        <!-- Section Header -->
        <div class="text-center max-w-2xl mx-auto mb-16">
          <span class="text-brand-accent font-outfit font-bold text-sm tracking-wider uppercase mb-2 block">Galeri Kami</span>
          <h2 class="font-display-lg text-brand-dark tracking-tight">Proses, Produk & Distribusi Kami</h2>
          <p class="font-body-md text-semantic-textSecondary mt-2">Transparansi kualitas penanganan operasional pangan dingin yang steril dan terjamin mutunya.</p>
        </div>

        <!-- Gallery Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
          <!-- Image 1 -->
          <button class="flex flex-col text-left group focus-ring rounded-2xl overflow-hidden cursor-pointer" onclick="openLightbox(0)" aria-label="Buka gambar Gudang Penyimpanan">
            <div class="w-full h-48 md:h-64 rounded-2xl overflow-hidden shadow-md bg-slate-100 shrink-0 relative">
              <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=600&q=80" alt="Fasilitas Gudang Penyimpanan modern Rusorasa Makmur" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-base">
              <div class="absolute inset-0 bg-brand-dark/20 opacity-0 group-hover:opacity-100 transition-opacity duration-fast flex items-center justify-center text-white">
                <span class="p-2 rounded-full bg-brand-accent shadow-md"><svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg></span>
              </div>
            </div>
            <h3 class="font-outfit font-bold text-brand-dark text-base mt-4 group-hover:text-brand-accent transition-colors">Gudang Penyimpanan</h3>
            <p class="font-caption-sm text-semantic-textSecondary mt-1 leading-snug">Sistem penyimpanan berteknologi modern untuk menjaga kesegaran stok produk.</p>
          </button>

          <!-- Image 2 -->
          <button class="flex flex-col text-left group focus-ring rounded-2xl overflow-hidden cursor-pointer" onclick="openLightbox(1)" aria-label="Buka gambar Proses Pengemasan">
            <div class="w-full h-48 md:h-64 rounded-2xl overflow-hidden shadow-md bg-slate-100 shrink-0 relative">
              <img src="https://images.unsplash.com/photo-1590779033100-9f60a05a013d?auto=format&fit=crop&w=600&q=80" alt="Proses Pengemasan produk steril dan higienis" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-base">
              <div class="absolute inset-0 bg-brand-dark/20 opacity-0 group-hover:opacity-100 transition-opacity duration-fast flex items-center justify-center text-white">
                <span class="p-2 rounded-full bg-brand-accent shadow-md"><svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg></span>
              </div>
            </div>
            <h3 class="font-outfit font-bold text-brand-dark text-base mt-4 group-hover:text-brand-accent transition-colors">Proses Pengemasan</h3>
            <p class="font-caption-sm text-semantic-textSecondary mt-1 leading-snug">Pengemasan kedap udara otomatis menjaga kebersihan tingkat tinggi bebas bakteri.</p>
          </button>

          <!-- Image 3 -->
          <button class="flex flex-col text-left group focus-ring rounded-2xl overflow-hidden cursor-pointer" onclick="openLightbox(2)" aria-label="Buka gambar Armada Distribusi">
            <div class="w-full h-48 md:h-64 rounded-2xl overflow-hidden shadow-md bg-slate-100 shrink-0 relative">
              <img src="https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=600&q=80" alt="Armada Truk Box Berpendingin (Cold Chain)" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-base">
              <div class="absolute inset-0 bg-brand-dark/20 opacity-0 group-hover:opacity-100 transition-opacity duration-fast flex items-center justify-center text-white">
                <span class="p-2 rounded-full bg-brand-accent shadow-md"><svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg></span>
              </div>
            </div>
            <h3 class="font-outfit font-bold text-brand-dark text-base mt-4 group-hover:text-brand-accent transition-colors">Armada Distribusi</h3>
            <p class="font-caption-sm text-semantic-textSecondary mt-1 leading-snug">Truk pengantar berpendingin khusus menjaga kualitas barang sepanjang jalan.</p>
          </button>

          <!-- Image 4 -->
          <button class="flex flex-col text-left group focus-ring rounded-2xl overflow-hidden cursor-pointer" onclick="openLightbox(3)" aria-label="Buka gambar Cold Storage">
            <div class="w-full h-48 md:h-64 rounded-2xl overflow-hidden shadow-md bg-slate-100 shrink-0 relative">
              <img src="https://images.unsplash.com/photo-1518378188025-22bd89516ee2?auto=format&fit=crop&w=600&q=80" alt="Ruang Pendingin Cold Storage Rusorasa Makmur" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-base">
              <div class="absolute inset-0 bg-brand-dark/20 opacity-0 group-hover:opacity-100 transition-opacity duration-fast flex items-center justify-center text-white">
                <span class="p-2 rounded-full bg-brand-accent shadow-md"><svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg></span>
              </div>
            </div>
            <h3 class="font-outfit font-bold text-brand-dark text-base mt-4 group-hover:text-brand-accent transition-colors">Cold Storage</h3>
            <p class="font-caption-sm text-semantic-textSecondary mt-1 leading-snug">Penyimpanan beku suhu minus terkendali menjaga nutrisi produk beku segar.</p>
          </button>
        </div>
      </div>
    </section>

    <!-- ==================== MITRA TESTIMONI (F-006) ==================== -->
    <section id="testimoni" class="py-20 px-6 md:px-12 bg-semantic-bgSecondary">
      <div class="max-w-7xl mx-auto">
        <!-- Section Header -->
        <div class="text-center max-w-2xl mx-auto mb-16">
          <span class="text-brand-accent font-outfit font-bold text-sm tracking-wider uppercase mb-2 block">Testimoni Mitra</span>
          <h2 class="font-display-lg text-brand-dark tracking-tight">Ulasan Kepuasan Klien Kami</h2>
          <p class="font-body-md text-semantic-textSecondary mt-2">Dengarkan kisah sukses para pelaku bisnis kuliner yang telah mempercayakan pasokan frozen food-nya kepada kami.</p>
        </div>

        <!-- Testimonial Slider / Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          @foreach($testimonials as $test)
          <div class="bg-white rounded-2xl border border-slate-100 p-8 shadow-sm hover:shadow-xl transition-all duration-base text-left flex flex-col justify-between">
            <p class="font-body-md text-semantic-textSecondary italic leading-relaxed">
              "{{ $test->content }}"
            </p>
            <div class="flex items-center gap-4 mt-8 pt-6 border-t border-slate-100">
              <div class="h-12 w-12 rounded-full bg-blue-100 text-brand-accent flex items-center justify-center font-bold text-lg shrink-0">
                {{ substr($test->partner_name, 0, 2) }}
              </div>
              <div>
                <h4 class="font-outfit font-bold text-brand-dark text-sm leading-tight">{{ $test->partner_name }}</h4>
                <span class="text-xs text-semantic-textSecondary block mt-0.5">{{ $test->role }}</span>
                <div class="flex text-amber-500 text-xs mt-1">
                  @for($i = 0; $i < $test->rating; $i++)
                    ★
                  @endfor
                </div>
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </section>

    <!-- ==================== MAPS & KONTAK DETAIL ==================== -->
    <section class="py-20 px-6 md:px-12 bg-white">
      <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="text-left">
          <span class="text-brand-accent font-outfit font-bold text-sm tracking-wider uppercase mb-2 block">Lokasi Kami</span>
          <h2 class="font-display-lg text-brand-dark mb-6 tracking-tight">Kunjungi Gudang & Kantor Pusat Kami</h2>
          <p class="font-body-md text-semantic-textSecondary mb-8">
            Kami siap menyambut kunjungan Anda untuk mendiskusikan peluang kerja sama kemitraan kuliner skala besar, inspeksi kebersihan penanganan, maupun negosiasi harga terbaik.
          </p>
          <div class="space-y-4">
            <div class="flex items-start gap-4">
              <div class="h-10 w-10 bg-blue-50 text-brand-accent rounded-xl flex items-center justify-center shrink-0">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
              </div>
              <div>
                <h4 class="font-outfit font-bold text-brand-dark text-sm">Alamat Lengkap</h4>
                <p class="text-sm text-semantic-textSecondary mt-1">{{ \App\Models\Setting::get('address') }}</p>
              </div>
            </div>
            <div class="flex items-start gap-4">
              <div class="h-10 w-10 bg-blue-50 text-brand-accent rounded-xl flex items-center justify-center shrink-0">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h2.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
              </div>
              <div>
                <h4 class="font-outfit font-bold text-brand-dark text-sm">Telepon & WhatsApp</h4>
                <p class="text-sm text-semantic-textSecondary mt-1">WA: {{ \App\Models\Setting::get('whatsapp_number') }} | Kantor: {{ \App\Models\Setting::get('phone') }}</p>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Google Maps Embed (Static Mock/Interactive) -->
        <div class="w-full h-[400px] rounded-3xl overflow-hidden shadow-xl border border-slate-100 bg-slate-100">
          <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126907.08375836488!2d106.845599!3d-6.2087634!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x2f0b7e28b8a8bcf8!2sJakarta!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
            class="w-full h-full border-0" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>
      </div>
    </section>

    <!-- ==================== IMAGE LIGHTBOX MODAL ==================== -->
    <div id="lightbox" class="fixed inset-0 z-50 bg-black/90 hidden items-center justify-center p-4 focus:outline-none" role="dialog" aria-modal="true" aria-label="Pratinjau Foto Galeri" tabindex="-1">
      <button class="absolute top-6 right-6 text-white hover:text-slate-300 focus-ring rounded-lg p-2" onclick="closeLightbox()" aria-label="Tutup pratinjau">
        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
      </button>

      <button class="absolute left-6 text-white hover:text-slate-300 focus-ring rounded-lg p-2" onclick="prevImage()" aria-label="Gambar sebelumnya">
        <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
      </button>

      <button class="absolute right-6 text-white hover:text-slate-300 focus-ring rounded-lg p-2" onclick="nextImage()" aria-label="Gambar berikutnya">
        <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
      </button>

      <div class="max-w-4xl max-h-[80vh] flex flex-col items-center gap-4">
        <img id="lightbox-img" src="" alt="" class="max-w-full max-h-[70vh] object-contain rounded-lg shadow-2xl">
        <p id="lightbox-caption" class="text-white font-outfit font-semibold text-lg text-center"></p>
      </div>
    </div>

@endsection

@section('scripts')
<script>
    const galleryData = [
      {
        src: "https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80",
        caption: "Gudang Penyimpanan"
      },
      {
        src: "https://images.unsplash.com/photo-1590779033100-9f60a05a013d?auto=format&fit=crop&w=1200&q=80",
        caption: "Proses Pengemasan"
      },
      {
        src: "https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=1200&q=80",
        caption: "Armada Distribusi"
      },
      {
        src: "https://images.unsplash.com/photo-1518378188025-22bd89516ee2?auto=format&fit=crop&w=1200&q=80",
        caption: "Cold Storage"
      }
    ];

    let currentImageIndex = 0;
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCaption = document.getElementById('lightbox-caption');

    function openLightbox(index) {
      currentImageIndex = index;
      updateLightboxContent();
      if (lightbox) {
        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        lightbox.focus();
      }
    }

    function closeLightbox() {
      if (lightbox) {
        lightbox.classList.remove('flex');
        lightbox.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
      }
    }

    function updateLightboxContent() {
      if (lightboxImg && lightboxCaption) {
        lightboxImg.src = galleryData[currentImageIndex].src;
        lightboxImg.alt = "Gambar pratinjau untuk: " + galleryData[currentImageIndex].caption;
        lightboxCaption.textContent = galleryData[currentImageIndex].caption;
      }
    }

    function nextImage() {
      currentImageIndex = (currentImageIndex + 1) % galleryData.length;
      updateLightboxContent();
    }

    function prevImage() {
      currentImageIndex = (currentImageIndex - 1 + galleryData.length) % galleryData.length;
      updateLightboxContent();
    }

    if (lightbox) {
      lightbox.addEventListener('keydown', (e) => {
        if (lightbox.classList.contains('hidden')) return;
        if (e.key === 'Escape') {
          closeLightbox();
        } else if (e.key === 'ArrowRight') {
          nextImage();
        } else if (e.key === 'ArrowLeft') {
          prevImage();
        }
      });
    }
</script>
@endsection
