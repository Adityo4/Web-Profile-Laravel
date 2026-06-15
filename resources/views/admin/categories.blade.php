@extends('layouts.admin')

@section('title', 'Kelola Kategori — Genesis Admin')

@section('content')

  <!-- Title Area -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 text-left">
    <div>
      <span class="text-[11px] uppercase tracking-wider font-bold text-genesis-indigo block mb-1">MANAJEMEN STRUKTUR</span>
      <h1 class="font-display font-bold text-4xl text-genesis-textPrimary tracking-tight">Kelola Kategori</h1>
    </div>
    <button onclick="openAddCategoryModal()" class="h-[38px] bg-genesis-indigo text-white font-medium rounded-[6px] px-6 text-sm transition-all duration-200 hover:bg-genesis-indigoHover hover:-translate-y-0.5 hover:shadow-[0_4px_12px_rgba(99,102,241,0.35)] focus-ring cursor-pointer">
      + Tambah Kategori Baru
    </button>
  </div>

  <!-- Grid of 4 Stat Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 my-8">
    <div class="bg-genesis-surface border border-genesis-borderSubtle p-5 rounded-[12px] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_8px_30px_rgba(0,0,0,0.04)] text-left flex flex-col justify-between aspect-[1.7]">
      <div>
        <span class="text-[11px] uppercase tracking-wider font-bold text-genesis-textSecondary block mb-1">TOTAL KATEGORI</span>
        <span class="block font-display font-bold text-4xl text-genesis-textPrimary tracking-tight">{{ $categories->count() }} Kategori</span>
      </div>
      <span class="text-xs text-genesis-success font-medium">✓ Seluruhnya Aktif</span>
    </div>

    <div class="bg-genesis-surface border border-genesis-borderSubtle p-5 rounded-[12px] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_8px_30px_rgba(0,0,0,0.04)] text-left flex flex-col justify-between aspect-[1.7]">
      <div>
        <span class="text-[11px] uppercase tracking-wider font-bold text-genesis-textSecondary block mb-1">KATEGORI TERPOPULER</span>
        <span class="block font-display font-bold text-4xl text-genesis-textPrimary tracking-tight">Nugget</span>
      </div>
      <span class="text-xs text-genesis-textSecondary font-medium">Jaringan Rantai Dingin</span>
    </div>

    <div class="bg-genesis-surface border border-genesis-borderSubtle p-5 rounded-[12px] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_8px_30px_rgba(0,0,0,0.04)] text-left flex flex-col justify-between aspect-[1.7]">
      <div>
        <span class="text-[11px] uppercase tracking-wider font-bold text-genesis-textSecondary block mb-1">TOTAL ITEM TERDAFTAR</span>
        <span class="block font-display font-bold text-4xl text-genesis-textPrimary tracking-tight">{{ $productsCount }}+ Item</span>
      </div>
      <span class="text-xs text-genesis-success font-medium">✓ Sesuai Database</span>
    </div>

    <div class="bg-genesis-surface border border-genesis-borderSubtle p-5 rounded-[12px] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_8px_30px_rgba(0,0,0,0.04)] text-left flex flex-col justify-between aspect-[1.7]">
      <div>
        <span class="text-[11px] uppercase tracking-wider font-bold text-genesis-textSecondary block mb-1">SISTEM KONTROL</span>
        <span class="block font-display font-bold text-4xl text-genesis-textPrimary tracking-tight">Cold Chain</span>
      </div>
      <span class="text-xs text-genesis-success font-medium">✓ Rantai Dingin Terjamin</span>
    </div>
  </div>

  <!-- Categories Table (List) -->
  <div class="bg-genesis-surface border border-genesis-borderSubtle rounded-[12px] overflow-hidden">
    <div class="px-5 py-4 border-b border-genesis-borderSubtle bg-slate-50 flex justify-between items-center text-xs font-semibold text-genesis-textSecondary uppercase tracking-wider text-left">
      <span class="w-20 shrink-0">Ikon</span>
      <span class="w-48 shrink-0">Nama Kategori</span>
      <span class="flex-1 px-4">Deskripsi</span>
      <span class="w-28 text-center shrink-0">Status Aktif</span>
      <span class="w-28 text-right shrink-0">Aksi</span>
    </div>
    <div class="divide-y divide-genesis-borderSubtle">
      @foreach($categories as $c)
      <div class="flex items-center justify-between py-3.5 px-5 hover:bg-[#FAFAFA] transition-colors text-[13px] text-genesis-textPrimary text-left">
        <!-- Icon Column -->
        <div class="w-20 shrink-0 flex items-center">
          <div class="h-10 w-10 bg-genesis-indigoLight text-lg flex items-center justify-center rounded-[8px] select-none font-display">
            {{ $c->image_url }}
          </div>
        </div>

        <!-- Name Column -->
        <div class="w-48 shrink-0 font-display font-semibold text-sm pr-4">{{ $c->name }}</div>

        <!-- Description Column -->
        <div class="flex-1 px-4 text-genesis-textSecondary line-clamp-2">{{ $c->description }}</div>

        <!-- Active Toggle Switch Column -->
        <div class="w-28 text-center shrink-0 flex justify-center">
          <form action="{{ url('/admin/categories/' . $c->id . '/toggle') }}" method="POST">
            @csrf
            <input type="checkbox" {{ !$c->trashed() ? 'checked' : '' }} onchange="this.form.submit()" class="w-5 h-5 rounded border border-slate-300 checked:bg-genesis-indigo checked:border-genesis-indigo focus:ring-[3px] focus:ring-genesis-indigo/12 transition-all cursor-pointer">
          </form>
        </div>

        <!-- Actions Column -->
        <div class="w-28 text-right shrink-0 flex justify-end gap-1.5">
          <button 
            data-id="{{ $c->id }}"
            data-name="{{ $c->name }}"
            data-desc="{{ $c->description }}"
            data-icon="{{ $c->image_url }}"
            onclick="openEditCategoryModal(this)" 
            class="h-7 border border-genesis-borderSubtle text-genesis-textPrimary rounded-[6px] hover:bg-slate-50 px-3 font-medium transition-colors text-[11px] focus-ring cursor-pointer">Ubah</button>
          <button 
            data-id="{{ $c->id }}"
            data-name="{{ $c->name }}"
            onclick="openDeleteCategoryModal(this)" 
            class="h-7 border border-genesis-error/30 text-genesis-error rounded-[6px] hover:bg-genesis-error/5 px-3 font-medium transition-colors text-[11px] focus-ring cursor-pointer">Hapus</button>
        </div>
      </div>
      @endforeach
    </div>
  </div>

  <!-- ==================== MODAL: ADD / EDIT CATEGORY ==================== -->
  <div id="category-modal" class="fixed inset-0 z-50 bg-black/50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="cat-modal-title">
    <div class="w-full max-w-md bg-genesis-surface border border-genesis-borderSubtle rounded-[12px] overflow-hidden shadow-lg flex flex-col">
      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-genesis-borderSubtle flex justify-between items-center bg-slate-50">
        <h3 class="font-display font-bold text-lg text-genesis-textPrimary" id="cat-modal-title">Tambah Kategori Baru</h3>
        <button onclick="closeCategoryModal()" class="text-genesis-textSecondary hover:text-genesis-textPrimary p-1.5 rounded-lg focus-ring cursor-pointer">
          <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
      </div>

      <!-- Modal Body -->
      <form id="category-form" action="{{ url('/admin/categories') }}" method="POST" class="p-6 space-y-4 text-left">
        @csrf
        <div id="method-container"></div>
        
        <div>
          <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="cat-name">Nama Kategori</label>
          <input type="text" id="cat-name" name="name" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2 px-3 text-[14px] text-genesis-textPrimary focus:border-genesis-indigo focus:ring-[3px] focus:ring-genesis-indigo/12 outline-none focus-ring" required>
        </div>

        <div>
          <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="cat-desc">Deskripsi Kategori</label>
          <textarea id="cat-desc" name="description" rows="3" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2 px-3 text-[14px] text-genesis-textPrimary focus:border-genesis-indigo focus:ring-[3px] focus:ring-genesis-indigo/12 outline-none focus-ring" required></textarea>
        </div>

        <div>
          <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5" for="cat-icon-select">Ikon Representasi</label>
          <select id="cat-icon-select" name="image_url" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2 px-3 text-[14px] text-genesis-textPrimary focus:border-genesis-indigo focus:ring-[3px] focus:ring-genesis-indigo/12 outline-none focus-ring">
            <option value="🍖">🍖 Nugget / Daging</option>
            <option value="🌭">🌭 Sosis / Hotdog</option>
            <option value="🐟">🐟 Seafood / Ikan</option>
            <option value="🥟">🥟 Dimsum / Pangsit</option>
            <option value="🍟">🍟 Kentang / Gorengan</option>
            <option value="📦">📦 Box / Lainnya</option>
          </select>
        </div>

        <!-- Modal Footer -->
        <div class="pt-4 border-t border-genesis-borderSubtle flex justify-end gap-2">
          <button type="button" onclick="closeCategoryModal()" class="h-9 bg-transparent text-genesis-textPrimary border border-genesis-borderSubtle font-medium rounded-[6px] px-4 text-xs transition-colors hover:bg-[#FAFAFA] focus-ring cursor-pointer">
            Batal
          </button>
          <button type="submit" class="h-9 bg-genesis-indigo text-white font-medium rounded-[6px] px-5 text-xs transition-colors hover:bg-genesis-indigoHover focus-ring cursor-pointer">
            Simpan Data
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- ==================== MODAL: DELETE CONFIRMATION ==================== -->
  <div id="delete-modal" class="fixed inset-0 z-50 bg-black/50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
    <div class="w-full max-w-[380px] bg-genesis-surface border border-genesis-borderSubtle rounded-[12px] p-6 text-center shadow-lg">
      <div class="h-12 w-12 rounded-full bg-genesis-error/10 text-genesis-error flex items-center justify-center mx-auto mb-4">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
      </div>
      <h3 class="font-display font-bold text-lg text-genesis-textPrimary mb-2" id="delete-modal-title">Hapus Kategori</h3>
      <p class="text-sm text-genesis-textSecondary mb-6">Apakah Anda yakin ingin menghapus kategori <span id="delete-cat-name" class="font-semibold text-genesis-textPrimary">...</span>? Seluruh relasi produk dalam kategori ini akan terpengaruh.</p>
      
      <form id="delete-category-form" action="" method="POST">
        @csrf
        @method('DELETE')
        <div class="flex justify-center gap-2">
          <button type="button" onclick="closeDeleteModal()" class="h-9 bg-transparent text-genesis-textPrimary border border-genesis-borderSubtle font-medium rounded-[6px] px-4 text-xs transition-colors hover:bg-[#FAFAFA] focus-ring cursor-pointer">
            Batal
          </button>
          <button type="submit" class="h-9 bg-genesis-error text-white font-medium rounded-[6px] px-5 text-xs transition-colors hover:bg-red-600 focus-ring cursor-pointer">
            Hapus Permanen
          </button>
        </div>
      </form>
    </div>
  </div>

@endsection

@section('scripts')
<script>
    const catModal = document.getElementById('category-modal');
    const catForm = document.getElementById('category-form');
    const catModalTitle = document.getElementById('cat-modal-title');
    const inputCatName = document.getElementById('cat-name');
    const inputCatDesc = document.getElementById('cat-desc');
    const inputCatIcon = document.getElementById('cat-icon-select');
    const methodContainer = document.getElementById('method-container');

    const delModal = document.getElementById('delete-modal');
    const delNameSpan = document.getElementById('delete-cat-name');
    const deleteForm = document.getElementById('delete-category-form');

    function openAddCategoryModal() {
      if (catModal && catForm) {
        catModalTitle.textContent = "Tambah Kategori Baru";
        catForm.reset();
        catForm.action = "{{ url('/admin/categories') }}";
        if (methodContainer) methodContainer.innerHTML = '';
        catModal.classList.remove('hidden');
        catModal.classList.add('flex');
      }
    }

    function openEditCategoryModal(btn) {
      const id = btn.getAttribute('data-id');
      const name = btn.getAttribute('data-name');
      const desc = btn.getAttribute('data-desc');
      const icon = btn.getAttribute('data-icon');

      if (catModal && catForm) {
        catModalTitle.textContent = "Sunting Kategori";
        catForm.action = "{{ url('/admin/categories') }}/" + id;
        if (methodContainer) {
          methodContainer.innerHTML = '@method("PUT")';
        }
        inputCatName.value = name;
        inputCatDesc.value = desc;
        inputCatIcon.value = icon;

        catModal.classList.remove('hidden');
        catModal.classList.add('flex');
      }
    }

    function closeCategoryModal() {
      if (catModal) {
        catModal.classList.add('hidden');
        catModal.classList.remove('flex');
      }
    }

    function openDeleteCategoryModal(btn) {
      const id = btn.getAttribute('data-id');
      const name = btn.getAttribute('data-name');

      if (delModal && deleteForm) {
        delNameSpan.textContent = name;
        deleteForm.action = "{{ url('/admin/categories') }}/" + id;
        delModal.classList.remove('hidden');
        delModal.classList.add('flex');
      }
    }

    function closeDeleteModal() {
      if (delModal) {
        delModal.classList.add('hidden');
        delModal.classList.remove('flex');
      }
    }
</script>
@endsection
