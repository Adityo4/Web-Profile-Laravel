@extends('layouts.app')

@section('title', 'Tentang Kami — Rusorasa Makmur Supplier Frozen Food')

@section('content')

    <!-- Hero / Header Section -->
    <section class="bg-gradient-to-r from-brand-dark to-brand-slate py-20 md:py-28 px-6 md:px-12 text-white text-center relative overflow-hidden">
      <div class="absolute inset-0 bg-black/10"></div>
      <div class="max-w-4xl mx-auto relative z-10">
        <span class="text-blue-400 font-outfit font-bold text-sm tracking-wider uppercase mb-3 block">Profil Perusahaan</span>
        <h1 class="font-display-lg tracking-tight mb-6 text-white font-extrabold">Tentang Rusorasa Makmur</h1>
        <p class="font-body-lg text-slate-200 max-w-2xl mx-auto">
          Partner strategis tepercaya untuk menyuplai berbagai kebutuhan bahan frozen food berkualitas tinggi dengan standardisasi rantai dingin dan keamanan pangan terjamin.
        </p>
      </div>
    </section>

    <!-- Sejarah & Profil Section -->
    <section class="py-16 md:py-24 px-6 md:px-12 bg-white">
      <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <!-- Text Column -->
        <div class="order-2 lg:order-1 text-left">
          <span class="text-brand-accent font-outfit font-bold text-sm tracking-wider uppercase mb-2 block">Sejarah & Kredibilitas</span>
          <h2 class="font-heading-lg text-brand-dark mb-6 tracking-tight font-bold">Perjalanan Menjadi Supplier Frozen Food Terpercaya</h2>
          <p class="font-body-md text-semantic-textSecondary mb-6 leading-relaxed">
            Didirikan dengan visi mendukung pertumbuhan industri kuliner tanah air, <strong>PT Rusorasa Makmur</strong> telah bertumbuh pesat menjadi mitra utama bagi ratusan pengusaha katering, hotel, restoran, kafe (Horeka), hingga jaringan ritel dan UMKM di berbagai kota.
          </p>
          <p class="font-body-md text-semantic-textSecondary mb-6 leading-relaxed">
            Kami berfokus pada penyediaan produk olahan beku yang higienis, lezat, halal, dan bernutrisi tinggi. Dengan komitmen menjaga kestabilan rantai pasok dan kualitas rantai dingin (<em>cold chain system</em>), kami menjamin kesegaran produk dari cold storage kami hingga tiba di dapur Anda.
          </p>
          <div class="grid grid-cols-3 gap-6 pt-4 border-t border-slate-100">
            <div>
              <span class="block font-outfit font-extrabold text-3xl md:text-4xl text-brand-accent">10+</span>
              <span class="text-xs text-semantic-textSecondary font-medium">Tahun Pengalaman</span>
            </div>
            <div>
              <span class="block font-outfit font-extrabold text-3xl md:text-4xl text-brand-accent">1,000+</span>
              <span class="text-xs text-semantic-textSecondary font-medium">Mitra Bisnis</span>
            </div>
            <div>
              <span class="block font-outfit font-extrabold text-3xl md:text-4xl text-brand-accent">20+</span>
              <span class="text-xs text-semantic-textSecondary font-medium">Kota Distribusi</span>
            </div>
          </div>
        </div>
        <!-- Visual Column -->
        <div class="order-1 lg:order-2 relative group">
          <div class="absolute inset-0 bg-brand-accent/5 rounded-2xl transform rotate-3 scale-102 -z-10 group-hover:rotate-1 transition-transform duration-base"></div>
          <div class="rounded-2xl overflow-hidden shadow-xl border border-slate-100 bg-slate-55 aspect-[4/3]">
            <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=800&q=80" alt="Fasilitas cold storage PT Rusorasa Makmur" class="w-full h-full object-cover group-hover:scale-103 transition-transform duration-base">
          </div>
        </div>
      </div>
    </section>

    <!-- Visi & Misi Section -->
    <section class="py-16 md:py-24 px-6 md:px-12 bg-semantic-bgSecondary border-y border-slate-100">
      <div class="max-w-7xl mx-auto">
        <div class="text-center max-w-3xl mx-auto mb-16">
          <span class="text-brand-accent font-outfit font-bold text-sm tracking-wider uppercase mb-2 block">Tujuan Kami</span>
          <h2 class="font-heading-lg text-brand-dark tracking-tight font-bold">Visi & Misi Perusahaan</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 text-left">
          <!-- Visi Card -->
          <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 flex flex-col justify-between group hover:shadow-md transition-shadow">
            <div>
              <div class="h-12 w-12 rounded-xl bg-blue-50 flex items-center justify-center text-brand-accent mb-6">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
              </div>
              <h3 class="font-outfit font-bold text-xl text-brand-dark mb-4">Visi Kami</h3>
              <p class="font-body-md text-semantic-textSecondary leading-relaxed">
                Menjadi supplier frozen food premium nomor satu di Indonesia yang dikenal karena keandalan sistem rantai dingin (<em>cold chain</em>), kejujuran dalam pelayanan, serta komitmen penuh dalam menyajikan produk pangan halal yang higienis dan bersertifikat demi menyukseskan bisnis kuliner para mitra.
              </p>
            </div>
          </div>

          <!-- Misi Card -->
          <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 flex flex-col justify-between group hover:shadow-md transition-shadow">
            <div>
              <div class="h-12 w-12 rounded-xl bg-blue-50 flex items-center justify-center text-brand-accent mb-6">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
              </div>
              <h3 class="font-outfit font-bold text-xl text-brand-dark mb-4">Misi Kami</h3>
              <ul class="space-y-3 font-caption-sm text-semantic-textSecondary">
                <li class="flex items-start gap-2">
                  <span class="text-brand-accent mt-1 select-none">✓</span>
                  <span>Menyediakan variasi produk olahan beku berkualitas tinggi (nugget, sosis, bakso, dimsum, kentang) dengan standar bahan baku terbaik.</span>
                </li>
                <li class="flex items-start gap-2">
                  <span class="text-brand-accent mt-1 select-none">✓</span>
                  <span>Menerapkan standar sanitasi dan rantai dingin terintegrasi dalam penyimpanan dan proses distribusi guna menjaga nutrisi dan tekstur makanan.</span>
                </li>
                <li class="flex items-start gap-2">
                  <span class="text-brand-accent mt-1 select-none">✓</span>
                  <span>Menawarkan solusi kemitraan kustom dengan harga yang kompetitif, pelayanan profesional, dan skema pengiriman tepat waktu.</span>
                </li>
                <li class="flex items-start gap-2">
                  <span class="text-brand-accent mt-1 select-none">✓</span>
                  <span>Memastikan integritas produk 100% halal dan mematuhi seluruh sertifikasi regulasi keamanan pangan nasional.</span>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Core Values Section -->
    <section class="py-16 md:py-24 px-6 md:px-12 bg-white">
      <div class="max-w-7xl mx-auto">
        <div class="text-center max-w-3xl mx-auto mb-16">
          <span class="text-brand-accent font-outfit font-bold text-sm tracking-wider uppercase mb-2 block">Nilai-Nilai Kami</span>
          <h2 class="font-heading-lg text-brand-dark tracking-tight font-bold">Prinsip Kerja PT Rusorasa Makmur</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          <!-- Value 1 -->
          <div class="border border-slate-100 p-6 rounded-2xl shadow-sm hover:shadow-md hover:border-blue-100 transition-all text-center flex flex-col items-center group">
            <div class="h-14 w-14 rounded-full bg-blue-50 text-brand-accent flex items-center justify-center mb-5 group-hover:scale-105 transition-transform duration-fast">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
              </svg>
            </div>
            <h3 class="font-outfit font-bold text-brand-dark text-lg mb-2">Kualitas Utama</h3>
            <p class="font-caption-sm text-semantic-textSecondary">
              Menyeleksi ketat setiap bahan baku dan proses produksi untuk memastikan kesegaran, rasa, serta nilai gizi produk beku terbaik.
            </p>
          </div>

          <!-- Value 2 -->
          <div class="border border-slate-100 p-6 rounded-2xl shadow-sm hover:shadow-md hover:border-blue-100 transition-all text-center flex flex-col items-center group">
            <div class="h-14 w-14 rounded-full bg-blue-50 text-brand-accent flex items-center justify-center mb-5 group-hover:scale-105 transition-transform duration-fast">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
              </svg>
            </div>
            <h3 class="font-outfit font-bold text-brand-dark text-lg mb-2">Integritas Cold Chain</h3>
            <p class="font-caption-sm text-semantic-textSecondary">
              Menerapkan cold storage modern dan armada logistik berpendingin khusus agar produk tidak pernah mengalami penurunan suhu.
            </p>
          </div>

          <!-- Value 3 -->
          <div class="border border-slate-100 p-6 rounded-2xl shadow-sm hover:shadow-md hover:border-blue-100 transition-all text-center flex flex-col items-center group">
            <div class="h-14 w-14 rounded-full bg-blue-50 text-brand-accent flex items-center justify-center mb-5 group-hover:scale-105 transition-transform duration-fast">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
              </svg>
            </div>
            <h3 class="font-outfit font-bold text-brand-dark text-lg mb-2">Fokus Kemitraan</h3>
            <p class="font-caption-sm text-semantic-textSecondary">
              Mengutamakan hubungan jangka panjang yang saling menguntungkan dengan memberikan respon cepat, solusi stok, dan pelayanan optimal.
            </p>
          </div>

          <!-- Value 4 -->
          <div class="border border-slate-100 p-6 rounded-2xl shadow-sm hover:shadow-md hover:border-blue-100 transition-all text-center flex flex-col items-center group">
            <div class="h-14 w-14 rounded-full bg-blue-50 text-brand-accent flex items-center justify-center mb-5 group-hover:scale-105 transition-transform duration-fast">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <h3 class="font-outfit font-bold text-brand-dark text-lg mb-2">Higienis & Halal</h3>
            <p class="font-caption-sm text-semantic-textSecondary">
              Mematuhi protokol kebersihan pangan internasional dan menjamin kehalalan absolut seluruh rantai pasokan produk.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Sertifikasi & Komitmen Mutu Section -->
    <section class="py-16 md:py-24 px-6 md:px-12 bg-semantic-bgSecondary border-t border-slate-100">
      <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-center gap-12 text-left">
        <!-- Visual (Mockup / Badges) -->
        <div class="w-full lg:w-1/2 grid grid-cols-2 gap-4">
          <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 text-center flex flex-col items-center justify-center">
            <div class="h-16 w-16 bg-green-50 text-green-600 rounded-full flex items-center justify-center mb-4">
              <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
              </svg>
            </div>
            <span class="font-outfit font-bold text-base text-brand-dark block mb-1">100% Halal</span>
            <span class="text-xs text-semantic-textSecondary">Tersertifikasi resmi MUI dan BPJPH Kemenag</span>
          </div>
          <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 text-center flex flex-col items-center justify-center">
            <div class="h-16 w-16 bg-blue-50 text-brand-accent rounded-full flex items-center justify-center mb-4">
              <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
            </div>
            <span class="font-outfit font-bold text-base text-brand-dark block mb-1">Terdaftar BPOM</span>
            <span class="text-xs text-semantic-textSecondary">Seluruh produk memiliki izin edar resmi BPOM</span>
          </div>
          <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 text-center flex flex-col items-center justify-center">
            <div class="h-16 w-16 bg-cyan-50 text-cyan-600 rounded-full flex items-center justify-center mb-4">
              <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 9.172V5L8 4z"></path>
              </svg>
            </div>
            <span class="font-outfit font-bold text-base text-brand-dark block mb-1">HACCP & Higienis</span>
            <span class="text-xs text-semantic-textSecondary">Standar penanganan pangan steril bebas kontaminasi</span>
          </div>
          <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 text-center flex flex-col items-center justify-center">
            <div class="h-16 w-16 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center mb-4">
              <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <span class="font-outfit font-bold text-base text-brand-dark block mb-1">Cold Storage 24/7</span>
            <span class="text-xs text-semantic-textSecondary">Pemantauan suhu konstan demi keamanan nutrisi</span>
          </div>
        </div>
        <!-- Text -->
        <div class="w-full lg:w-1/2">
          <span class="text-brand-accent font-outfit font-bold text-sm tracking-wider uppercase mb-2 block">Jaminan Kualitas</span>
          <h2 class="font-heading-lg text-brand-dark mb-6 tracking-tight font-bold">Kemitraan Aman dengan Standar Keamanan Pangan Nasional</h2>
          <p class="font-body-md text-semantic-textSecondary mb-6 leading-relaxed">
            Keamanan dan kebersihan pangan adalah prioritas yang tidak dapat ditawar. PT Rusorasa Makmur senantiasa memastikan semua produk kami diproduksi, dikemas, dan didistribusikan di bawah protokol higienitas yang ketat.
          </p>
          <p class="font-body-md text-semantic-textSecondary mb-6 leading-relaxed">
            Kami secara aktif memantau kondisi rantai dingin dari hulu ke hilir. Dengan teknologi cold storage terstandarisasi, kami menjaga kestabilan rasa, struktur, serta kebersihan produk beku hingga tiba dengan aman di tempat Anda.
          </p>
          <a href="{{ url('/products') }}" class="inline-flex items-center gap-2 bg-brand-dark hover:bg-brand-slate text-white font-bold px-6 py-3 rounded-lg shadow-sm transition-all hover:-translate-y-0.5 active:translate-y-0 focus-ring">
            Lihat Katalog Produk
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
            </svg>
          </a>
        </div>
      </div>
    </section>

    <!-- ==================== BOTTOM CALL TO ACTION BANNER (F-007) ==================== -->
    <section class="bg-gradient-to-r from-brand-dark to-brand-slate text-white py-16 md:py-20 px-6 md:px-12 text-center relative overflow-hidden">
      <div class="absolute inset-0 bg-black/10"></div>
      <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-brand-accent/10 blur-3xl pointer-events-none"></div>
      <div class="absolute -left-16 -bottom-16 w-64 h-64 rounded-full bg-brand-accent/10 blur-3xl pointer-events-none"></div>

      <div class="max-w-4xl mx-auto relative z-10">
        <h2 class="font-display-lg text-white mb-4 tracking-tight font-extrabold">
          Siap Menjadi Partner Frozen Food Terpercaya Untuk Bisnis Anda?
        </h2>
        <p class="font-body-md text-slate-300 mb-8 max-w-2xl mx-auto">
          Hubungi kami sekarang untuk mendapatkan konsultasi gratis produk dan penawaran harga terbaik yang disesuaikan dengan kebutuhan bisnis Anda.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 items-center justify-center">
          <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('whatsapp_number', '085172341753')) }}" target="_blank" rel="noopener" class="w-full sm:w-auto text-center bg-brand-accent hover:bg-brand-accentHover text-white font-bold px-8 py-4 rounded-xl shadow-lg hover:shadow-xl transition-all duration-base hover:-translate-y-0.5 active:translate-y-0 flex items-center justify-center gap-2 focus-ring" aria-label="Hubungi kami melalui WhatsApp">
            <svg class="h-5 w-5 text-green-300 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.73-1.45L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436.002 9.858-4.417 9.86-9.86.002-2.638-1.017-5.114-2.873-6.973C16.588 1.912 14.116.893 11.5.892c-5.44 0-9.861 4.418-9.863 9.862-.001 1.702.461 3.366 1.337 4.815l-.997 3.637 3.737-.98c1.54.84 3.097 1.278 4.343 1.278zm10.963-7.531c-.3-.15-1.771-.875-2.046-.975-.276-.1-.476-.15-.676.15-.2.3-.775.975-.95 1.175-.175.2-.35.225-.65.075-.3-.15-1.267-.467-2.414-1.49-.893-.797-1.495-1.78-1.67-2.08-.175-.3-.018-.462.133-.61.135-.135.3-.35.45-.525.15-.175.2-.3.3-.5.1-.2.05-.375-.025-.525-.075-.15-.676-1.63-1.025-2.475-.3-.725-.6-1.125-.85-1.125-.2-.01-.425-.01-.65-.01-.225 0-.58.085-.885.42-.3.337-1.16 1.137-1.16 2.77 0 1.63 1.185 3.205 1.35 3.425.165.225 2.33 3.558 5.64 4.99.787.34 1.4.544 1.88.7.79.25 1.51.215 2.078.13.634-.095 1.772-.725 2.022-1.425.25-.7.25-1.3.175-1.425-.076-.125-.276-.2-.576-.35z"/>
            </svg>
            Hubungi Kami
          </a>
          <a href="{{ url('/products') }}" class="w-full sm:w-auto text-center bg-white/10 hover:bg-white/20 text-white font-bold px-8 py-4 rounded-xl transition-all duration-base hover:-translate-y-0.5 active:translate-y-0 focus-ring">
            Lihat Produk
          </a>
        </div>
      </div>
    </section>

@endsection
