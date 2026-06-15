@extends('layouts.admin')

@section('title', 'Admin Dashboard — Genesis')

@section('content')

  <!-- Tab 1: OVERVIEW ANALITIK -->
  @if($tab === 'overview')
    <section id="tab-overview" class="space-y-8 animate-fade-in text-left">
      <!-- Title Area -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <span class="text-[11px] uppercase tracking-wider font-bold text-genesis-indigo block mb-1">PERFORMANCE STATUS</span>
          <h1 class="font-display font-bold text-4xl text-genesis-textPrimary tracking-tight">Overview Analitik</h1>
        </div>
        <div class="flex gap-2 shrink-0">
          <a href="{{ url('/admin?tab=products') }}" class="h-[38px] bg-genesis-indigo text-white font-medium rounded-[6px] px-4 text-xs transition-all duration-200 hover:bg-genesis-indigoHover hover:-translate-y-0.5 hover:shadow-[0_4px_12px_rgba(99,102,241,0.35)] focus-ring flex items-center justify-center">
            + Kelola Produk
          </a>
        </div>
      </div>

      <!-- Grid of 4 Stat Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-genesis-surface border border-genesis-borderSubtle p-5 rounded-[12px] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_8px_30px_rgba(0,0,0,0.04)] flex flex-col justify-between aspect-[1.7]">
          <div>
            <span class="text-[11px] uppercase tracking-wider font-bold text-genesis-textSecondary block mb-1">PENGALAMAN OPERASIONAL</span>
            <span class="block font-display font-bold text-4xl text-genesis-textPrimary tracking-tight">10+ Tahun</span>
          </div>
          <span class="text-xs text-genesis-success font-medium">✓ Terverifikasi di Beranda</span>
        </div>

        <div class="bg-genesis-surface border border-genesis-borderSubtle p-5 rounded-[12px] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_8px_30px_rgba(0,0,0,0.04)] flex flex-col justify-between aspect-[1.7]">
          <div>
            <span class="text-[11px] uppercase tracking-wider font-bold text-genesis-textSecondary block mb-1">PRODUK AKTIF</span>
            <span class="block font-display font-bold text-4xl text-genesis-textPrimary tracking-tight">{{ $productsCount }} Produk</span>
          </div>
          <span class="text-xs text-genesis-success font-medium">✓ Live di Katalog</span>
        </div>

        <div class="bg-genesis-surface border border-genesis-borderSubtle p-5 rounded-[12px] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_8px_30px_rgba(0,0,0,0.04)] flex flex-col justify-between aspect-[1.7]">
          <div>
            <span class="text-[11px] uppercase tracking-wider font-bold text-genesis-textSecondary block mb-1">TOTAL KLIEN (CUSTOMER)</span>
            <span class="block font-display font-bold text-4xl text-genesis-textPrimary tracking-tight">1,000+ Klien</span>
          </div>
          <span class="text-xs text-genesis-success font-medium">✓ Mitra Aktif Horeka</span>
        </div>

        <div class="bg-genesis-surface border border-genesis-borderSubtle p-5 rounded-[12px] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_8px_30px_rgba(0,0,0,0.04)] flex flex-col justify-between aspect-[1.7]">
          <div>
            <span class="text-[11px] uppercase tracking-wider font-bold text-genesis-textSecondary block mb-1">KOTA DISTRIBUSI</span>
            <span class="block font-display font-bold text-4xl text-genesis-textPrimary tracking-tight">20+ Kota</span>
          </div>
          <span class="text-xs text-genesis-success font-medium">✓ Jaringan Rantai Dingin</span>
        </div>
      </div>

      <!-- Charts Section -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Line Chart Leads -->
        <div class="lg:col-span-2 bg-genesis-surface border border-genesis-borderSubtle p-6 rounded-[12px] flex flex-col justify-between">
          <div class="mb-4">
            <span class="text-[11px] uppercase tracking-wider font-bold text-genesis-textSecondary block mb-1">PERFORMA LEADS BULANAN</span>
            <h3 class="font-display font-bold text-xl text-genesis-textPrimary tracking-tight">Kunjungan & WhatsApp Klik</h3>
          </div>
          <div class="h-64 relative">
            <canvas id="leads-chart"></canvas>
          </div>
        </div>
        
        <!-- Donut Chart Categories -->
        <div class="bg-genesis-surface border border-genesis-borderSubtle p-6 rounded-[12px] flex flex-col justify-between">
          <div class="mb-4">
            <span class="text-[11px] uppercase tracking-wider font-bold text-genesis-textSecondary block mb-1">SEBARAN KATALOG</span>
            <h3 class="font-display font-bold text-xl text-genesis-textPrimary tracking-tight">Kategori Produk</h3>
          </div>
          <div class="h-64 relative flex items-center justify-center">
            <canvas id="categories-chart"></canvas>
          </div>
        </div>
      </div>
    </section>

  <!-- Tab 2: KELOLA PRODUK -->
  @elseif($tab === 'products')
    <section id="tab-products" class="space-y-8 animate-fade-in text-left">
      <!-- Title Area -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <span class="text-[11px] uppercase tracking-wider font-bold text-genesis-indigo block mb-1">MANAJEMEN KATALOG</span>
          <h1 class="font-display font-bold text-4xl text-genesis-textPrimary tracking-tight">Kelola Produk</h1>
        </div>
        <button onclick="openAddProductModal()" class="h-[38px] bg-genesis-indigo text-white font-medium rounded-[6px] px-6 text-sm transition-all duration-200 hover:bg-genesis-indigoHover hover:-translate-y-0.5 hover:shadow-[0_4px_12px_rgba(99,102,241,0.35)] focus-ring cursor-pointer">
          + Tambah Produk Baru
        </button>
      </div>

      <!-- Filters & Search Bar -->
      <div class="flex flex-col lg:flex-row gap-4 justify-between items-start lg:items-center py-2 border-b border-genesis-borderSubtle">
        <!-- Category Filters -->
        <div class="flex flex-wrap gap-2">
          <a href="{{ url('/admin?tab=products') }}" class="rounded-full px-3 py-1 text-xs font-medium focus-ring {{ !request('category') ? 'bg-genesis-indigo text-white' : 'bg-slate-100 text-genesis-textSecondary hover:text-genesis-textPrimary' }}">Semua</a>
          @foreach($categories as $cat)
            <a href="{{ url('/admin?tab=products&category=' . $cat->slug) }}" class="rounded-full px-3 py-1 text-xs font-medium focus-ring {{ request('category') === $cat->slug ? 'bg-genesis-indigo text-white' : 'bg-slate-100 text-genesis-textSecondary hover:text-genesis-textPrimary' }}">{{ $cat->name }}</a>
          @endforeach
        </div>

        <!-- Search Form -->
        <form action="{{ url('/admin') }}" method="GET" class="relative w-full max-w-sm">
          <input type="hidden" name="tab" value="products">
          @if(request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
          @endif
          <span class="absolute left-3 top-2.5 text-genesis-textSecondary pointer-events-none">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
          </span>
          <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..." class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-1.5 pl-9 pr-4 text-[13px] text-genesis-textPrimary placeholder-genesis-neutral focus:border-genesis-indigo focus:ring-[3px] focus:ring-genesis-indigo/12 outline-none transition-all focus-ring">
        </form>
      </div>

      <!-- Product Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($products as $p)
          @php
            $statusClass = $p->is_active ? 'bg-[#10B981]/10 text-[#10B981]' : 'bg-[#EF4444]/10 text-[#EF4444]';
          @endphp
          <div class="bg-genesis-surface border border-genesis-borderSubtle rounded-[12px] overflow-hidden transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_8px_30px_rgba(0,0,0,0.08)] flex flex-col justify-between group">
            <div>
              <div class="h-[180px] w-full bg-slate-50 overflow-hidden relative">
                <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="w-full h-full object-cover">
                <span class="absolute top-3 left-3 bg-white/95 border border-genesis-borderSubtle text-genesis-indigo font-display font-semibold text-[10px] px-2.5 py-0.5 rounded-full uppercase select-none">{{ $p->category->name ?? 'Uncategorized' }}</span>
              </div>
              <div class="p-4 flex flex-col gap-1.5">
                <div class="flex justify-between items-start gap-2">
                  <h4 class="font-display font-bold text-genesis-textPrimary text-base leading-tight group-hover:text-genesis-indigo transition-colors">{{ $p->name }}</h4>
                  <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase {{ $statusClass }} select-none shrink-0">{{ $p->is_active ? 'Tersedia' : 'Habis' }}</span>
                </div>
                <p class="text-[12px] text-genesis-textSecondary line-clamp-2">{{ $p->description }}</p>
              </div>
            </div>
            
            <div class="px-4 pb-4 pt-2 border-t border-genesis-borderSubtle flex items-center justify-between mt-auto">
              <span class="font-display font-bold text-genesis-textPrimary text-sm">Rp {{ number_format($p->price, 0, ',', '.') }} / {{ $p->size_unit }}</span>
              <div class="flex gap-1.5">
                <button 
                  data-id="{{ $p->id }}"
                  data-name="{{ $p->name }}"
                  data-category="{{ $p->category_id }}"
                  data-price="{{ $p->price }}"
                  data-desc="{{ $p->description }}"
                  data-isactive="{{ $p->is_active ? 1 : 0 }}"
                  data-sizeunit="{{ $p->size_unit }}"
                  data-img="{{ $p->image_url }}"
                  onclick="openEditProductModal(this)" 
                  class="h-7 border border-genesis-borderSubtle text-genesis-textPrimary rounded-[6px] hover:bg-[#FAFAFA] text-[11px] px-3 font-medium transition-colors focus-ring cursor-pointer">Edit</button>
                <button 
                  data-id="{{ $p->id }}"
                  data-name="{{ $p->name }}"
                  onclick="openDeleteProductModal(this)" 
                  class="h-7 border border-genesis-error/30 text-genesis-error rounded-[6px] hover:bg-genesis-error/5 text-[11px] px-3 font-medium transition-colors focus-ring cursor-pointer">Hapus</button>
              </div>
            </div>
          </div>
        @empty
          <div class="col-span-full text-center py-20 bg-genesis-surface rounded-[12px] border border-genesis-borderSubtle">
            <svg class="h-16 w-16 text-genesis-neutral mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            <h3 class="font-display font-bold text-lg text-genesis-textPrimary mb-1">Produk Tidak Ditemukan</h3>
            <p class="text-sm text-genesis-textSecondary">Silakan buat produk baru atau bersihkan pencarian filter Anda.</p>
          </div>
        @endforelse
      </div>

      <!-- ==================== MODAL: ADD / EDIT PRODUCT ==================== -->
      <div id="product-modal" class="fixed inset-0 z-50 bg-black/50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="product-modal-title">
        <div class="w-full max-w-lg bg-genesis-surface border border-genesis-borderSubtle rounded-[12px] overflow-hidden shadow-lg flex flex-col max-h-[90vh]">
          
          <div class="px-6 py-4 border-b border-genesis-borderSubtle flex justify-between items-center bg-slate-50">
            <h3 class="font-display font-bold text-lg text-genesis-textPrimary" id="product-modal-title">Tambah Produk Baru</h3>
            <button onclick="closeProductModal()" class="text-genesis-textSecondary hover:text-genesis-textPrimary p-1.5 rounded-lg focus-ring cursor-pointer">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
          </div>

          <form id="product-form" action="{{ url('/admin/products') }}" method="POST" class="flex-1 overflow-y-auto p-6 space-y-4">
            @csrf
            <div id="product-method-container"></div>
            
            <div>
              <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="prod-name">Nama Produk</label>
              <input type="text" id="prod-name" name="name" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2 px-3 text-[14px] text-genesis-textPrimary focus:border-genesis-indigo focus:ring-[3px] focus:ring-genesis-indigo/12 outline-none focus-ring" required>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div>
                <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="prod-category">Kategori</label>
                <select id="prod-category" name="category_id" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2 px-3 text-[14px] text-genesis-textPrimary focus:border-genesis-indigo focus:ring-[3px] focus:ring-genesis-indigo/12 outline-none focus-ring">
                  @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                  @endforeach
                </select>
              </div>
              <div>
                <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="prod-price">Harga (Rp)</label>
                <input type="number" id="prod-price" name="price" placeholder="45000" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2 px-3 text-[14px] text-genesis-textPrimary focus:border-genesis-indigo focus:ring-[3px] focus:ring-genesis-indigo/12 outline-none focus-ring" required>
              </div>
              <div>
                <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="prod-size-unit">Satuan Ukuran</label>
                <input type="text" id="prod-size-unit" name="size_unit" placeholder="500g" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2 px-3 text-[14px] text-genesis-textPrimary focus:border-genesis-indigo focus:ring-[3px] focus:ring-genesis-indigo/12 outline-none focus-ring" required>
              </div>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="prod-desc">Deskripsi Singkat</label>
              <textarea id="prod-desc" name="description" rows="2" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2 px-3 text-[14px] text-genesis-textPrimary focus:border-genesis-indigo focus:ring-[3px] focus:ring-genesis-indigo/12 outline-none focus-ring" required></textarea>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="prod-is-active">Status Keaktifan</label>
              <select id="prod-is-active" name="is_active" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2 px-3 text-[14px] text-genesis-textPrimary focus:border-genesis-indigo focus:ring-[3px] focus:ring-genesis-indigo/12 outline-none focus-ring">
                <option value="1">Aktif (Tersedia)</option>
                <option value="0">Nonaktif (Habis)</option>
              </select>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="prod-img">URL Gambar</label>
              <input type="text" id="prod-img" name="image_url" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2 px-3 text-[14px] text-genesis-textPrimary focus:border-genesis-indigo focus:ring-[3px] focus:ring-genesis-indigo/12 outline-none focus-ring" required>
            </div>

            <!-- Image Preview Container -->
            <div class="h-32 border border-genesis-borderSubtle rounded-[6px] bg-slate-50 overflow-hidden flex items-center justify-center relative">
              <img id="modal-img-preview" src="" alt="Pratinjau Gambar" class="w-full h-full object-cover hidden">
              <span id="modal-img-placeholder" class="text-xs text-genesis-textSecondary font-medium">Pratinjau gambar akan tampil di sini</span>
            </div>

            <div class="pt-4 border-t border-genesis-borderSubtle flex justify-end gap-2 shrink-0">
              <button type="button" onclick="closeProductModal()" class="h-9 bg-transparent text-genesis-textPrimary border border-genesis-borderSubtle font-medium rounded-[6px] px-4 text-xs transition-colors hover:bg-[#FAFAFA] focus-ring cursor-pointer">
                Batal
              </button>
              <button type="submit" class="h-9 bg-genesis-indigo text-white font-medium rounded-[6px] px-5 text-xs transition-colors hover:bg-genesis-indigoHover focus-ring cursor-pointer">
                Simpan Data
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- ==================== MODAL: DELETE PRODUCT ==================== -->
      <div id="delete-product-modal" class="fixed inset-0 z-50 bg-black/50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="delete-prod-modal-title">
        <div class="w-full max-w-[380px] bg-genesis-surface border border-genesis-borderSubtle rounded-[12px] p-6 text-center shadow-lg">
          <div class="h-12 w-12 rounded-full bg-genesis-error/10 text-genesis-error flex items-center justify-center mx-auto mb-4">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
          </div>
          <h3 class="font-display font-bold text-lg text-genesis-textPrimary mb-2" id="delete-prod-modal-title">Hapus Produk</h3>
          <p class="text-sm text-genesis-textSecondary mb-6">Apakah Anda yakin ingin menghapus produk <span id="delete-product-name" class="font-semibold text-genesis-textPrimary">...</span> secara permanen?</p>
          
          <form id="delete-product-form" action="" method="POST">
            @csrf
            @method('DELETE')
            <div class="flex justify-center gap-2">
              <button type="button" onclick="closeDeleteProductModal()" class="h-9 bg-transparent text-genesis-textPrimary border border-genesis-borderSubtle font-medium rounded-[6px] px-4 text-xs transition-colors hover:bg-[#FAFAFA] focus-ring cursor-pointer">
                Batal
              </button>
              <button type="submit" class="h-9 bg-genesis-error text-white font-medium rounded-[6px] px-5 text-xs transition-colors hover:bg-red-600 focus-ring cursor-pointer">
                Hapus Permanen
              </button>
            </div>
          </form>
        </div>
      </div>
    </section>

  <!-- Tab 3: MANAJEMEN GALERI -->
  @elseif($tab === 'gallery')
    <section id="tab-gallery" class="space-y-8 animate-fade-in text-left">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <span class="text-[11px] uppercase tracking-wider font-bold text-genesis-indigo block mb-1">DOKUMENTASI FOTO</span>
          <h1 class="font-display font-bold text-4xl text-genesis-textPrimary tracking-tight">Manajemen Galeri</h1>
        </div>
        <button onclick="openAddGalleryModal()" class="h-[38px] bg-genesis-indigo text-white font-medium rounded-[6px] px-6 text-sm transition-all duration-200 hover:bg-genesis-indigoHover hover:-translate-y-0.5 hover:shadow-[0_4px_12px_rgba(99,102,241,0.35)] focus-ring cursor-pointer">
          + Unggah Foto Baru
        </button>
      </div>

      <!-- Gallery List -->
      <div class="bg-genesis-surface border border-genesis-borderSubtle rounded-[12px] overflow-hidden">
        <div class="px-5 py-4 border-b border-genesis-borderSubtle bg-slate-50 flex justify-between items-center text-xs font-semibold text-genesis-textSecondary uppercase tracking-wider">
          <span class="w-20 shrink-0">Gambar</span>
          <span class="flex-1 px-4">Judul / Keterangan</span>
          <span class="w-28 text-right">Aksi</span>
        </div>
        <div class="divide-y divide-genesis-borderSubtle">
          @forelse($galleryItems as $index => $g)
            <div class="flex items-center justify-between py-3 px-5 hover:bg-[#FAFAFA] transition-colors text-[13px] text-genesis-textPrimary">
              <div class="w-20 shrink-0 h-12 rounded-[6px] border border-genesis-borderSubtle overflow-hidden bg-slate-50">
                <img src="{{ $g->image_url }}" alt="{{ $g->title }}" class="w-full h-full object-cover">
              </div>
              <div class="flex-1 px-4 font-medium">
                <div>{{ $g->title }}</div>
                <div class="text-xs text-genesis-textSecondary font-normal">{{ $g->description }}</div>
              </div>
              <div class="w-28 text-right flex justify-end gap-1.5">
                <button 
                  data-id="{{ $g->id }}"
                  data-title="{{ $g->title }}"
                  data-desc="{{ $g->description }}"
                  data-url="{{ $g->image_url }}"
                  onclick="openEditGalleryModal(this)" 
                  class="h-7 border border-genesis-borderSubtle rounded-[6px] hover:bg-slate-50 px-2.5 font-medium transition-colors text-[11px] focus-ring cursor-pointer">Ubah</button>
                <form action="{{ url('/admin/gallery/' . $g->id) }}" method="POST" onsubmit="return confirm('Hapus foto galeri ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="h-7 border border-genesis-error/30 text-genesis-error rounded-[6px] hover:bg-genesis-error/5 px-2.5 font-medium transition-colors text-[11px] focus-ring cursor-pointer">Hapus</button>
                </form>
              </div>
            </div>
          @empty
            <div class="p-8 text-center text-genesis-textSecondary text-sm">Tidak ada foto di galeri.</div>
          @endforelse
        </div>
      </div>

      <!-- ==================== MODAL: ADD / EDIT GALLERY ==================== -->
      <div id="gallery-modal" class="fixed inset-0 z-50 bg-black/50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="gal-modal-title">
        <div class="w-full max-w-md bg-genesis-surface border border-genesis-borderSubtle rounded-[12px] overflow-hidden shadow-lg flex flex-col">
          <div class="px-6 py-4 border-b border-genesis-borderSubtle flex justify-between items-center bg-slate-50">
            <h3 class="font-display font-bold text-lg text-genesis-textPrimary" id="gal-modal-title">Unggah Foto Galeri</h3>
            <button onclick="closeGalleryModal()" class="text-genesis-textSecondary hover:text-genesis-textPrimary p-1.5 rounded-lg focus-ring cursor-pointer">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
          </div>

          <form id="gallery-form" action="{{ url('/admin/gallery') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div id="gallery-method-container"></div>
            
            <div>
              <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="gal-url">URL Gambar</label>
              <input type="text" id="gal-url" name="image_url" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2 px-3 text-[14px] text-genesis-textPrimary focus:border-genesis-indigo focus:ring-[3px] focus:ring-genesis-indigo/12 outline-none focus-ring" required>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="gal-title">Judul / Caption</label>
              <input type="text" id="gal-title" name="title" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2 px-3 text-[14px] text-genesis-textPrimary focus:border-genesis-indigo focus:ring-[3px] focus:ring-genesis-indigo/12 outline-none focus-ring" required>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="gal-desc">Keterangan / Deskripsi</label>
              <input type="text" id="gal-desc" name="description" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2 px-3 text-[14px] text-genesis-textPrimary focus:border-genesis-indigo focus:ring-[3px] focus:ring-genesis-indigo/12 outline-none focus-ring">
            </div>

            <div class="pt-4 border-t border-genesis-borderSubtle flex justify-end gap-2">
              <button type="button" onclick="closeGalleryModal()" class="h-9 bg-transparent text-genesis-textPrimary border border-genesis-borderSubtle font-medium rounded-[6px] px-4 text-xs transition-colors hover:bg-[#FAFAFA] focus-ring cursor-pointer">
                Batal
              </button>
              <button type="submit" class="h-9 bg-genesis-indigo text-white font-medium rounded-[6px] px-5 text-xs transition-colors hover:bg-genesis-indigoHover focus-ring cursor-pointer">
                Simpan Data
              </button>
            </div>
          </form>
        </div>
      </div>
    </section>

  <!-- Tab 4: KELOLA TESTIMONI -->
  @elseif($tab === 'testimonials')
    <section id="tab-testimonials" class="space-y-8 animate-fade-in text-left">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <span class="text-[11px] uppercase tracking-wider font-bold text-genesis-indigo block mb-1">ULASAN MITRA</span>
          <h1 class="font-display font-bold text-4xl text-genesis-textPrimary tracking-tight">Kelola Testimoni</h1>
        </div>
        <button onclick="openAddTestimonialModal()" class="h-[38px] bg-genesis-indigo text-white font-medium rounded-[6px] px-6 text-sm transition-all duration-200 hover:bg-genesis-indigoHover hover:-translate-y-0.5 hover:shadow-[0_4px_12px_rgba(99,102,241,0.35)] focus-ring cursor-pointer">
          + Tambah Testimoni
        </button>
      </div>

      <!-- Testimonials Table -->
      <div class="bg-genesis-surface border border-genesis-borderSubtle rounded-[12px] overflow-hidden">
        <div class="px-5 py-4 border-b border-genesis-borderSubtle bg-slate-50 flex justify-between items-center text-xs font-semibold text-genesis-textSecondary uppercase tracking-wider text-left">
          <span class="w-20 shrink-0">Avatar</span>
          <span class="w-48 shrink-0">Nama Bisnis / Mitra</span>
          <span class="w-32 shrink-0">Jabatan / Role</span>
          <span class="w-28 shrink-0 text-center">Bintang</span>
          <span class="flex-1 px-4">Isi Testimoni</span>
          <span class="w-28 text-center shrink-0">Status Live</span>
          <span class="w-28 text-right shrink-0">Aksi</span>
        </div>
        <div class="divide-y divide-genesis-borderSubtle">
          @forelse($testimonials as $t)
            <div class="flex items-center justify-between py-3.5 px-5 hover:bg-[#FAFAFA] transition-colors text-[13px] text-genesis-textPrimary text-left">
              <div class="w-20 shrink-0 flex items-center">
                <div class="h-10 w-10 bg-genesis-indigoLight text-genesis-indigo font-bold flex items-center justify-center rounded-full select-none text-xs">
                  {{ substr($t->partner_name, 0, 2) }}
                </div>
              </div>
              <div class="w-48 shrink-0 pr-4">
                <div class="font-display font-semibold text-sm leading-tight">{{ $t->partner_name }}</div>
              </div>
              <div class="w-32 shrink-0 pr-4 text-genesis-textSecondary font-medium">
                {{ $t->role }}
              </div>
              <div class="w-28 shrink-0 text-center flex justify-center gap-0.5 text-base select-none text-amber-500">
                @for($i = 0; $i < $t->rating; $i++) ★ @endfor
              </div>
              <div class="flex-1 px-4 text-genesis-textSecondary line-clamp-2 italic">"{{ $t->content }}"</div>
              <div class="w-28 text-center shrink-0 flex justify-center">
                <form action="{{ url('/admin/testimonials/' . $t->id . '/toggle') }}" method="POST">
                  @csrf
                  <input type="checkbox" {{ $t->is_visible ? 'checked' : '' }} onchange="this.form.submit()" class="w-5 h-5 rounded border border-slate-300 checked:bg-genesis-indigo checked:border-genesis-indigo focus:ring-[3px] focus:ring-genesis-indigo/12 transition-all cursor-pointer">
                </form>
              </div>
              <div class="w-28 text-right shrink-0 flex justify-end gap-1.5">
                <button 
                  data-id="{{ $t->id }}"
                  data-partnername="{{ $t->partner_name }}"
                  data-role="{{ $t->role }}"
                  data-rating="{{ $t->rating }}"
                  data-content="{{ $t->content }}"
                  data-isvisible="{{ $t->is_visible ? 1 : 0 }}"
                  onclick="openEditTestimonialModal(this)" 
                  class="h-7 border border-genesis-borderSubtle text-genesis-textPrimary rounded-[6px] hover:bg-slate-50 px-3 font-medium transition-colors text-[11px] focus-ring cursor-pointer">Ubah</button>
                <form action="{{ url('/admin/testimonials/' . $t->id) }}" method="POST" onsubmit="return confirm('Hapus testimoni ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="h-7 border border-genesis-error/30 text-genesis-error rounded-[6px] hover:bg-genesis-error/5 px-3 font-medium transition-colors text-[11px] focus-ring cursor-pointer">Hapus</button>
                </form>
              </div>
            </div>
          @empty
            <div class="p-8 text-center text-genesis-textSecondary text-sm">Tidak ada testimoni.</div>
          @endforelse
        </div>
      </div>

      <!-- ==================== MODAL: ADD / EDIT TESTIMONIAL ==================== -->
      <div id="testimonial-modal" class="fixed inset-0 z-50 bg-black/50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="test-modal-title">
        <div class="w-full max-w-md bg-genesis-surface border border-genesis-borderSubtle rounded-[12px] overflow-hidden shadow-lg flex flex-col">
          <div class="px-6 py-4 border-b border-genesis-borderSubtle flex justify-between items-center bg-slate-50">
            <h3 class="font-display font-bold text-lg text-genesis-textPrimary" id="test-modal-title">Tambah Testimoni</h3>
            <button onclick="closeTestimonialModal()" class="text-genesis-textSecondary hover:text-genesis-textPrimary p-1.5 rounded-lg focus-ring cursor-pointer">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
          </div>

          <form id="testimonial-form" action="{{ url('/admin/testimonials') }}" method="POST" class="p-6 space-y-4 text-left">
            @csrf
            <div id="testi-method-container"></div>
            
            <div>
              <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="testi-name">Nama Bisnis / Mitra</label>
              <input type="text" id="testi-name" name="partner_name" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2 px-3 text-[14px] text-genesis-textPrimary focus-ring" required>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="testi-role">Jabatan / Role</label>
              <input type="text" id="testi-role" name="role" placeholder="Owner / Chef / Mitra" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2 px-3 text-[14px] text-genesis-textPrimary focus-ring" required>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="testi-rating">Rating Bintang</label>
              <select id="testi-rating" name="rating" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2 px-3 text-[14px] text-genesis-textPrimary focus-ring">
                <option value="5">5 Bintang (Sangat Puas)</option>
                <option value="4">4 Bintang (Puas)</option>
                <option value="3">3 Bintang (Cukup)</option>
                <option value="2">2 Bintang (Kurang)</option>
                <option value="1">1 Bintang (Buruk)</option>
              </select>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="testi-content">Ulasan / Testimoni</label>
              <textarea id="testi-content" name="content" rows="4" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2 px-3 text-[14px] text-genesis-textPrimary focus-ring" required></textarea>
            </div>

            <div class="flex items-center gap-2">
              <input type="checkbox" id="testi-live" name="is_visible" value="1" checked class="w-4 h-4 rounded border-slate-300 checked:bg-genesis-indigo focus:ring-genesis-indigo/12">
              <label class="text-[13px] font-medium text-genesis-textPrimary cursor-pointer" for="testi-live">Terbitkan langsung di website</label>
            </div>

            <div class="pt-4 border-t border-genesis-borderSubtle flex justify-end gap-2">
              <button type="button" onclick="closeTestimonialModal()" class="h-9 bg-transparent text-genesis-textPrimary border border-genesis-borderSubtle font-medium rounded-[6px] px-4 text-xs transition-colors hover:bg-[#FAFAFA] focus-ring cursor-pointer">
                Batal
              </button>
              <button type="submit" class="h-9 bg-genesis-indigo text-white font-medium rounded-[6px] px-5 text-xs transition-colors hover:bg-genesis-indigoHover focus-ring cursor-pointer">
                Simpan Ulasan
              </button>
            </div>
          </form>
        </div>
      </div>
    </section>

  <!-- Tab 5: KONTAK & JAM OPERASIONAL -->
  @elseif($tab === 'settings')
    <section id="tab-settings" class="space-y-8 animate-fade-in text-left">
      <div>
        <span class="text-[11px] uppercase tracking-wider font-bold text-genesis-indigo block mb-1">SINKRONISASI SITUS</span>
        <h1 class="font-display font-bold text-4xl text-genesis-textPrimary tracking-tight">Kontak & Jam Kerja</h1>
      </div>

      <div class="w-full max-w-3xl bg-genesis-surface border border-genesis-borderSubtle p-8 rounded-[12px]">
        <form action="{{ url('/admin/settings') }}" method="POST" class="space-y-6">
          @csrf
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="settings-wa">Nomor WhatsApp Pemesanan</label>
              <input type="text" id="settings-wa" name="whatsapp_number" value="{{ \App\Models\Setting::get('whatsapp_number') }}" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2.5 px-3.5 text-[14px] text-genesis-textPrimary focus-ring" required>
              <span class="text-[11px] text-genesis-textSecondary block mt-1.5">Tautan WhatsApp: <code id="settings-wa-link" class="font-mono text-xs text-genesis-indigo">https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('whatsapp_number')) }}</code></span>
            </div>
            <div>
              <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="settings-phone">Telepon Kantor (Footer)</label>
              <input type="text" id="settings-phone" name="phone" value="{{ \App\Models\Setting::get('phone') }}" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2.5 px-3.5 text-[14px] text-genesis-textPrimary focus-ring" required>
            </div>
          </div>

          <div>
            <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="settings-email">Email Resmi Perusahaan</label>
            <input type="email" id="settings-email" name="email" value="{{ \App\Models\Setting::get('email') }}" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2.5 px-3.5 text-[14px] text-genesis-textPrimary focus-ring" required>
          </div>

          <div>
            <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="settings-address">Alamat Gudang & Kantor Fisik</label>
            <textarea id="settings-address" name="address" rows="3" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2.5 px-3.5 text-[14px] text-genesis-textPrimary focus-ring" required>{{ \App\Models\Setting::get('address') }}</textarea>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="settings-ops-days">Hari Operasional (Footer)</label>
              <input type="text" id="settings-ops-days" name="ops_days" value="{{ \App\Models\Setting::get('ops_days') }}" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2.5 px-3.5 text-[14px] text-genesis-textPrimary focus-ring" required>
            </div>
            <div>
              <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="settings-ops-hours">Jam Operasional (Footer)</label>
              <input type="text" id="settings-ops-hours" name="ops_hours" value="{{ \App\Models\Setting::get('ops_hours') }}" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2.5 px-3.5 text-[14px] text-genesis-textPrimary focus-ring" required>
            </div>
          </div>

          <div class="pt-4 border-t border-genesis-borderSubtle flex justify-end">
            <button type="submit" class="bg-genesis-indigo text-white font-medium rounded-[6px] px-8 py-2.5 transition-all duration-200 hover:bg-genesis-indigoHover hover:-translate-y-0.5 hover:shadow-[0_4px_12px_rgba(99,102,241,0.35)] focus-ring cursor-pointer">
              Simpan Perubahan
            </button>
          </div>
        </form>
      </div>
    </section>

  <!-- Tab 6: RIWAYAT AKTIVITAS -->
  @elseif($tab === 'logs')
    <section id="tab-logs" class="space-y-8 animate-fade-in text-left">
      <div>
        <span class="text-[11px] uppercase tracking-wider font-bold text-genesis-indigo block mb-1">AUDIT SYSTEM LOGS</span>
        <h1 class="font-display font-bold text-4xl text-genesis-textPrimary tracking-tight">Riwayat Log Aktivitas</h1>
      </div>

      <div class="bg-genesis-surface border border-genesis-borderSubtle rounded-[12px] overflow-hidden">
        <div class="divide-y divide-genesis-borderSubtle font-mono text-[13px]">
          @forelse($auditLogs as $log)
            <div class="flex gap-4 py-2.5 px-4 hover:bg-[#FAFAFA] transition-colors font-mono text-xs text-left">
              <span class="text-genesis-indigo shrink-0">[{{ $log->created_at->format('Y-m-d H:i:s') }}]</span>
              <span class="text-genesis-textSecondary font-semibold shrink-0">IP: {{ $log->ip_address }}</span>
              <span class="text-genesis-textPrimary"><strong class="text-genesis-indigo">{{ $log->action }}</strong>: {{ $log->details }}</span>
            </div>
          @empty
            <div class="p-8 text-center text-genesis-textSecondary text-sm">Belum ada riwayat aktivitas log.</div>
          @endforelse
        </div>
      </div>
    </section>

  <!-- Tab 7: PENGATURAN AKUN -->
  @elseif($tab === 'account')
    <section id="tab-account" class="space-y-8 animate-fade-in text-left">
      <div>
        <span class="text-[11px] uppercase tracking-wider font-bold text-genesis-indigo block mb-1">CREDENTIAL MANAGEMENT</span>
        <h1 class="font-display font-bold text-4xl text-genesis-textPrimary tracking-tight">Pengaturan Akun</h1>
      </div>

      <div class="w-full max-w-xl bg-genesis-surface border border-genesis-borderSubtle p-8 rounded-[12px]">
        <form action="{{ url('/admin/account') }}" method="POST" class="space-y-5">
          @csrf
          <div>
            <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="acc-name">Nama Admin</label>
            <input type="text" id="acc-name" name="name" value="{{ auth()->user()->name }}" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2.5 px-3.5 text-[14px] text-genesis-textPrimary focus-ring" required>
          </div>
          <div>
            <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="acc-email">Alamat Email Admin</label>
            <input type="email" id="acc-email" name="email" value="{{ auth()->user()->email }}" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2.5 px-3.5 text-[14px] text-genesis-textPrimary focus-ring" required>
          </div>
          
          <hr class="border-genesis-borderSubtle">
          
          <div>
            <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="acc-current-pw">Password Saat Ini</label>
            <input type="password" id="acc-current-pw" name="current_password" placeholder="••••••••" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2.5 px-3.5 text-[14px] text-genesis-textPrimary focus-ring">
          </div>
          <div>
            <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="acc-new-pw">Password Baru (Minimal 8 karakter)</label>
            <input type="password" id="acc-new-pw" name="new_password" placeholder="••••••••" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2.5 px-3.5 text-[14px] text-genesis-textPrimary focus-ring">
          </div>

          <div class="pt-4 border-t border-genesis-borderSubtle flex justify-end">
            <button type="submit" class="bg-genesis-indigo text-white font-medium rounded-[6px] px-8 py-2.5 transition-all duration-200 hover:bg-genesis-indigoHover hover:-translate-y-0.5 hover:shadow-[0_4px_12px_rgba(99,102,241,0.35)] focus-ring cursor-pointer">
              Perbarui Profil
            </button>
          </div>
        </form>
      </div>
    </section>
  @endif

@endsection

@section('scripts')
  @if($tab === 'overview')
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        // Line Chart
        const leadsCtx = document.getElementById('leads-chart').getContext('2d');
        new Chart(leadsCtx, {
          type: 'line',
          data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
            datasets: [
              {
                label: 'Kunjungan Halaman',
                data: [150, 220, 290, 420, 510, 680],
                borderColor: '#9C9C9C',
                backgroundColor: 'transparent',
                borderWidth: 2,
                tension: 0.3,
                pointRadius: 3
              },
              {
                label: 'WhatsApp Leads Klik',
                data: [45, 80, 110, 175, 230, 310],
                borderColor: '#6366F1',
                backgroundColor: 'rgba(99, 102, 241, 0.05)',
                fill: true,
                borderWidth: 3,
                tension: 0.3,
                pointRadius: 4
              }
            ]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              legend: {
                labels: {
                  font: { family: 'DM Sans', size: 12 }
                }
              }
            },
            scales: {
              y: { grid: { color: '#F1F1F4' }, ticks: { font: { family: 'DM Sans' } } },
              x: { grid: { display: false }, ticks: { font: { family: 'DM Sans' } } }
            }
          }
        });

        // Donut Chart
        const catCtx = document.getElementById('categories-chart').getContext('2d');
        const labels = {!! json_encode($catChartLabels) !!};
        const counts = {!! json_encode($catChartCounts) !!};
        
        new Chart(catCtx, {
          type: 'doughnut',
          data: {
            labels: labels,
            datasets: [{
              data: counts,
              backgroundColor: ['#6366F1', '#4F46E5', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6'],
              borderWidth: 3,
              borderColor: '#FFFFFF'
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              legend: {
                position: 'bottom',
                labels: { font: { family: 'DM Sans', size: 11 }, boxWidth: 12 }
              }
            },
            cutout: '65%'
          }
        });
      });
    </script>
  @endif

  @if($tab === 'products')
    <script>
      const prodModal = document.getElementById('product-modal');
      const prodForm = document.getElementById('product-form');
      const modalTitle = document.getElementById('product-modal-title');
      const methodContainer = document.getElementById('product-method-container');

      const inputName = document.getElementById('prod-name');
      const inputCategory = document.getElementById('prod-category');
      const inputPrice = document.getElementById('prod-price');
      const inputSizeUnit = document.getElementById('prod-size-unit');
      const inputDesc = document.getElementById('prod-desc');
      const inputIsActive = document.getElementById('prod-is-active');
      const inputImg = document.getElementById('prod-img');
      const imgPreview = document.getElementById('modal-img-preview');
      const imgPlaceholder = document.getElementById('modal-img-placeholder');

      const delProdModal = document.getElementById('delete-product-modal');
      const delProdNameSpan = document.getElementById('delete-product-name');
      const deleteProdForm = document.getElementById('delete-product-form');

      // Update image preview in modal
      if (inputImg) {
        inputImg.addEventListener('input', (e) => {
          updateImgPreview(e.target.value);
        });
      }

      function updateImgPreview(url) {
        if (url && url.trim() !== '') {
          imgPreview.src = url;
          imgPreview.classList.remove('hidden');
          imgPlaceholder.classList.add('hidden');
        } else {
          imgPreview.classList.add('hidden');
          imgPlaceholder.classList.remove('hidden');
        }
      }

      function openAddProductModal() {
        if (prodModal && prodForm) {
          modalTitle.textContent = "Tambah Produk Baru";
          prodForm.reset();
          prodForm.action = "{{ url('/admin/products') }}";
          if (methodContainer) methodContainer.innerHTML = '';
          updateImgPreview('');
          prodModal.classList.remove('hidden');
          prodModal.classList.add('flex');
        }
      }

      function openEditProductModal(btn) {
        const id = btn.getAttribute('data-id');
        const name = btn.getAttribute('data-name');
        const categoryId = btn.getAttribute('data-category');
        const price = btn.getAttribute('data-price');
        const desc = btn.getAttribute('data-desc');
        const isActive = btn.getAttribute('data-isactive');
        const sizeUnit = btn.getAttribute('data-sizeunit');
        const img = btn.getAttribute('data-img');

        if (prodModal && prodForm) {
          modalTitle.textContent = "Sunting Produk";
          prodForm.action = "{{ url('/admin/products') }}/" + id;
          if (methodContainer) methodContainer.innerHTML = '@method("PUT")';

          inputName.value = name;
          inputCategory.value = categoryId;
          inputPrice.value = Math.round(price); // ensure integer price
          inputSizeUnit.value = sizeUnit;
          inputDesc.value = desc;
          inputIsActive.value = isActive;
          inputImg.value = img;

          updateImgPreview(img);

          prodModal.classList.remove('hidden');
          prodModal.classList.add('flex');
        }
      }

      function closeProductModal() {
        if (prodModal) {
          prodModal.classList.add('hidden');
          prodModal.classList.remove('flex');
        }
      }

      function openDeleteProductModal(btn) {
        const id = btn.getAttribute('data-id');
        const name = btn.getAttribute('data-name');

        if (delProdModal && deleteProdForm) {
          delProdNameSpan.textContent = name;
          deleteProdForm.action = "{{ url('/admin/products') }}/" + id;
          delProdModal.classList.remove('hidden');
          delProdModal.classList.add('flex');
        }
      }

      function closeDeleteProductModal() {
        if (delProdModal) {
          delProdModal.classList.add('hidden');
          delProdModal.classList.remove('flex');
        }
      }
    </script>
  @endif

  @if($tab === 'gallery')
    <script>
      const galleryModal = document.getElementById('gallery-modal');
      const galleryForm = document.getElementById('gallery-form');
      const galModalTitle = document.getElementById('gal-modal-title');
      const galleryMethod = document.getElementById('gallery-method-container');
      const inputUrl = document.getElementById('gal-url');
      const inputTitle = document.getElementById('gal-title');
      const inputDesc = document.getElementById('gal-desc');

      function openAddGalleryModal() {
        if (galleryModal && galleryForm) {
          galModalTitle.textContent = "Unggah Foto Galeri";
          galleryForm.reset();
          galleryForm.action = "{{ url('/admin/gallery') }}";
          if (galleryMethod) galleryMethod.innerHTML = '';
          galleryModal.classList.remove('hidden');
          galleryModal.classList.add('flex');
        }
      }

      function openEditGalleryModal(btn) {
        const id = btn.getAttribute('data-id');
        const url = btn.getAttribute('data-url');
        const title = btn.getAttribute('data-title');
        const desc = btn.getAttribute('data-desc');

        if (galleryModal && galleryForm) {
          galModalTitle.textContent = "Sunting Foto Galeri";
          galleryForm.action = "{{ url('/admin/gallery') }}/" + id;
          if (galleryMethod) galleryMethod.innerHTML = '@method("PUT")';

          inputUrl.value = url;
          inputTitle.value = title;
          inputDesc.value = desc;

          galleryModal.classList.remove('hidden');
          galleryModal.classList.add('flex');
        }
      }

      function closeGalleryModal() {
        if (galleryModal) {
          galleryModal.classList.add('hidden');
          galleryModal.classList.remove('flex');
        }
      }
    </script>
  @endif

  @if($tab === 'testimonials')
    <script>
      const testiModal = document.getElementById('testimonial-modal');
      const testiForm = document.getElementById('testimonial-form');
      const testiModalTitle = document.getElementById('test-modal-title');
      const testiMethod = document.getElementById('testi-method-container');
      const inputNameTesti = document.getElementById('testi-name');
      const inputRoleTesti = document.getElementById('testi-role');
      const inputRatingTesti = document.getElementById('testi-rating');
      const inputContentTesti = document.getElementById('testi-content');
      const inputLiveTesti = document.getElementById('testi-live');

      function openAddTestimonialModal() {
        if (testiModal && testiForm) {
          testiModalTitle.textContent = "Tambah Testimoni";
          testiForm.reset();
          testiForm.action = "{{ url('/admin/testimonials') }}";
          if (testiMethod) testiMethod.innerHTML = '';
          if (inputLiveTesti) inputLiveTesti.checked = true;
          testiModal.classList.remove('hidden');
          testiModal.classList.add('flex');
        }
      }

      function openEditTestimonialModal(btn) {
        const id = btn.getAttribute('data-id');
        const partnerName = btn.getAttribute('data-partnername');
        const role = btn.getAttribute('data-role');
        const rating = btn.getAttribute('data-rating');
        const content = btn.getAttribute('data-content');
        const isVisible = btn.getAttribute('data-isvisible') === '1';

        if (testiModal && testiForm) {
          testiModalTitle.textContent = "Sunting Testimoni";
          testiForm.action = "{{ url('/admin/testimonials') }}/" + id;
          if (testiMethod) testiMethod.innerHTML = '@method("PUT")';

          inputNameTesti.value = partnerName;
          inputRoleTesti.value = role;
          inputRatingTesti.value = rating;
          inputContentTesti.value = content;
          if (inputLiveTesti) inputLiveTesti.checked = isVisible;

          testiModal.classList.remove('hidden');
          testiModal.classList.add('flex');
        }
      }

      function closeTestimonialModal() {
        if (testiModal) {
          testiModal.classList.add('hidden');
          testiModal.classList.remove('flex');
        }
      }
    </script>
  @endif

  @if($tab === 'settings')
    <script>
      const waInput = document.getElementById('settings-wa');
      const waLink = document.getElementById('settings-wa-link');

      if (waInput && waLink) {
        waInput.addEventListener('input', (e) => {
          let num = e.target.value.replace(/\D/g, ''); // numbers only
          if (num.startsWith('0')) {
            num = '62' + num.slice(1);
          }
          waLink.textContent = `https://wa.me/${num}`;
        });
      }
    </script>
  @endif

@endsection
