@extends('layouts.app')

@section('title', 'Katalog Produk — Rusorasa Makmur Supplier Frozen Food')

@section('content')

  <main id="main-content" class="py-12 md:py-20 bg-semantic-bgSecondary min-h-[80vh]">
    <div class="max-w-7xl mx-auto px-6 md:px-12">
      
      <!-- Page Header -->
      <div class="text-center max-w-3xl mx-auto mb-12 md:mb-16">
        <span class="text-brand-accent font-outfit font-bold text-sm tracking-wider uppercase mb-2 block font-bold">Katalog Lengkap</span>
        <h1 class="font-display-lg text-brand-dark tracking-tight mb-4 font-extrabold">Produk Frozen Food Kami</h1>
        <p class="font-body-md text-semantic-textSecondary">
          Menyediakan produk olahan beku premium yang praktis, higienis, halal, dan terjamin kualitas rantai dinginnya. Sangat cocok untuk kebutuhan kuliner, katering, restoran, dan reseller.
        </p>
      </div>

      <!-- Search & Filters Container -->
      <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 mb-12 flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
        
        <!-- Search Input -->
        <div class="relative w-full md:max-w-md text-left">
          <label for="search-input" class="sr-only">Cari Produk</label>
          <input type="text" id="search-input" placeholder="Cari nama atau deskripsi produk..." class="w-full bg-slate-50 border border-slate-200 text-semantic-textPrimary placeholder-slate-400 rounded-xl py-3 pl-11 pr-4 focus:outline-none focus:border-brand-accent focus:bg-white focus:ring-2 focus:ring-brand-accent/20 transition-all duration-base text-sm focus-ring">
          <span class="absolute left-4 top-3.5 text-slate-400 pointer-events-none">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
          </span>
        </div>

        <!-- Filter Categories (Tabs) -->
        <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter Kategori Produk">
          <button class="filter-btn bg-brand-accent text-white px-4 py-2.5 rounded-xl text-sm font-semibold border border-transparent shadow-sm transition-all duration-fast focus-ring" data-category="all" role="tab" aria-selected="true">
            Semua Produk
          </button>
          @foreach($categories as $cat)
          <button class="filter-btn bg-white text-slate-600 border border-slate-200 px-4 py-2.5 rounded-xl text-sm font-medium hover:border-slate-300 transition-all duration-fast focus-ring" data-category="{{ $cat->slug }}" role="tab" aria-selected="false">
            {{ $cat->name }}
          </button>
          @endforeach
        </div>
      </div>

      <!-- No Products Found Message -->
      <div id="no-products" class="hidden text-center py-12 bg-white rounded-2xl border border-slate-100 shadow-sm">
        <svg class="h-16 w-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <h3 class="font-outfit font-bold text-lg text-brand-dark mb-2">Produk Tidak Ditemukan</h3>
        <p class="text-sm text-semantic-textSecondary max-w-sm mx-auto">Maaf, kami tidak dapat menemukan produk yang sesuai dengan kata kunci pencarian Anda. Silakan coba kata kunci lain.</p>
      </div>

      <!-- Products Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" id="products-grid">
        @foreach($products as $prod)
        <div class="product-card bg-white rounded-2xl border border-slate-100 p-4 shadow-sm hover:shadow-xl hover:border-blue-100 transition-all duration-base flex flex-col justify-between group" data-category="{{ $prod->category->slug ?? 'uncategorized' }}">
          <div>
            <div class="w-full h-44 rounded-xl overflow-hidden mb-4 bg-slate-50 relative">
              <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-base">
              <span class="absolute top-3 left-3 bg-blue-100 text-brand-accent font-outfit font-bold text-xs px-2.5 py-1 rounded-full uppercase">
                {{ $prod->category->name ?? 'Produk' }}
              </span>
            </div>
            <h3 class="font-outfit font-bold text-brand-dark text-base product-title mb-2 group-hover:text-brand-accent transition-colors text-left font-bold">{{ $prod->name }}</h3>
            <p class="font-caption-sm text-semantic-textSecondary product-desc mb-4 line-clamp-2 text-left">{{ $prod->description }}</p>
          </div>
          <div>
            <div class="flex items-baseline justify-between border-t border-slate-100 pt-4 mt-2">
              <span class="font-outfit font-bold text-brand-dark text-base font-bold">Rp {{ number_format($prod->price, 0, ',', '.') }} / {{ $prod->size_unit }}</span>
            </div>
            @php
              $waMessage = 'Halo Rusorasa Makmur, saya tertarik untuk memesan produk ' . $prod->name . ' (' . $prod->size_unit . ').';
              $encodedMessage = rawurlencode($waMessage);
            @endphp
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('whatsapp_number', '085172341753')) }}?text={{ $encodedMessage }}" target="_blank" rel="noopener" class="w-full mt-4 bg-brand-accent hover:bg-brand-accentHover text-white py-2.5 rounded-xl text-center text-xs font-bold shadow-sm transition-colors duration-fast inline-flex items-center justify-center gap-1 focus-ring" aria-label="Pesan {{ $prod->name }} via WhatsApp">
              Pesan via WhatsApp
            </a>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </main>

@endsection

@section('scripts')
<script>
    // --- Search & Filter Logic ---
    const searchInput = document.getElementById('search-input');
    const filterButtons = document.querySelectorAll('.filter-btn');
    const productCards = document.querySelectorAll('.product-card');
    const noProductsDiv = document.getElementById('no-products');
    const productsGrid = document.getElementById('products-grid');

    let activeCategory = 'all';
    let searchQuery = '';

    function filterProducts() {
      let visibleCount = 0;
      
      productCards.forEach(card => {
        const category = card.dataset.category;
        const title = card.querySelector('.product-title').textContent.toLowerCase();
        const desc = card.querySelector('.product-desc').textContent.toLowerCase();

        const matchCategory = (activeCategory === 'all' || category === activeCategory);
        const matchSearch = (title.includes(searchQuery) || desc.includes(searchQuery));

        if (matchCategory && matchSearch) {
          card.classList.remove('hidden');
          visibleCount++;
        } else {
          card.classList.add('hidden');
        }
      });

      // Show/hide no products message
      if (visibleCount === 0) {
        if (noProductsDiv) noProductsDiv.classList.remove('hidden');
        if (productsGrid) productsGrid.classList.add('hidden');
      } else {
        if (noProductsDiv) noProductsDiv.classList.add('hidden');
        if (productsGrid) {
          productsGrid.classList.remove('hidden');
          productsGrid.classList.add('grid');
        }
      }
    }

    if (searchInput) {
      searchInput.addEventListener('input', (e) => {
        searchQuery = e.target.value.toLowerCase();
        filterProducts();
      });
    }

    filterButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        // Toggle active states and accessibility attributes
        filterButtons.forEach(b => {
          b.classList.remove('bg-brand-accent', 'text-white');
          b.classList.add('bg-white', 'text-slate-600', 'border-slate-200');
          b.setAttribute('aria-selected', 'false');
        });
        
        btn.classList.remove('bg-white', 'text-slate-600', 'border-slate-200');
        btn.classList.add('bg-brand-accent', 'text-white');
        btn.setAttribute('aria-selected', 'true');

        activeCategory = btn.dataset.category;
        filterProducts();
      });
    });

    // Handle deep linking from home/categories grid or footer links
    window.addEventListener('DOMContentLoaded', () => {
      const urlParams = new URLSearchParams(window.location.search);
      const catParam = urlParams.get('category');
      if (catParam) {
        const matchingBtn = document.querySelector(`.filter-btn[data-category="${catParam}"]`);
        if (matchingBtn) {
          matchingBtn.click();
        }
      }
    });
</script>
@endsection
