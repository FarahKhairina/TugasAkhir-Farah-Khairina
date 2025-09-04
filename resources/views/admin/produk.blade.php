@extends('admin.layouts')

@section('content')
<!-- Main Content -->
<div class="flex-1 flex flex-col overflow-y-auto">
  <!-- Add Product Form and Product Table -->
  <main class="p-6 bg-[#f9f6f2] flex-1">
    <!-- Header -->
    <div class="mb-8">
      <h1 class="text-3xl font-extrabold text-[#7a6651]">Manajemen Produk</h1>
      <p class="text-[#a89f91]">Kelola produk toko Anda</p>
    </div>

    <div class="bg-white rounded-lg shadow-md border border-[#ffe8cc] p-6 max-w-7xl mx-auto">
      <!-- Search and Add Product -->
      <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div class="w-full md:w-64">
          <div class="relative">
            <input type="text" id="searchInput" placeholder="Cari produk..." 
              class="w-full pl-10 pr-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42] placeholder-[#a89f91]">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="h-5 w-5 text-[#a89f91]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </div>
          </div>
        </div>
        
        <button id="showAddFormBtn" class="w-full md:w-auto bg-[#faa337] text-white px-6 py-2 rounded-lg font-semibold hover:bg-[#e6952e] transition flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
          </svg>
          <span>Tambah Produk</span>
        </button>
      </div>

      <!-- Add/Edit Product Form (Hidden by default) -->
      <form id="formProduk" action="{{ isset($produkEdit) ? route('admin.produk.update', $produkEdit->id) : route('admin.produk.store') }}" method="POST" class="space-y-6 {{ !isset($produkEdit) ? 'hidden' : '' }}" enctype="multipart/form-data">
        @csrf
        @if(isset($produkEdit))
          @method('PUT')
        @endif

        <!-- Form fields -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
          <label for="namaProduk" class="text-[#7a6651] font-semibold mt-2">Nama Produk</label>
          <div class="md:col-span-2">
            <input type="text" id="namaProduk" name="nama" value="{{ $produkEdit->nama ?? old('nama') }}" placeholder="Masukkan nama produk" required
              class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42]">
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
          <label for="kodeSku" class="text-[#7a6651] font-semibold mt-2">Kode SKU</label>
          <div class="md:col-span-2">
            <input type="text" id="kodeSku" name="kode_sku" value="{{ $produkEdit->kode_sku ?? old('kode_sku') }}" placeholder="Masukkan kode SKU" required
              class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42]">
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
          <label for="slugProduk" class="text-[#7a6651] font-semibold mt-2">Slug</label>
          <div class="md:col-span-2">
            <input type="text" id="slugProduk" name="slug" value="{{ $produkEdit->slug ?? old('slug') }}" placeholder="Slug akan dibuat otomatis" readonly
              class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42] bg-[#f9f6f2]">
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
          <label for="tipeProduk" class="text-[#7a6651] font-semibold mt-2">Tipe Produk</label>
          <div class="md:col-span-2">
            <select id="tipeProduk" name="tipe" required
              class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42]">
              <option value="fisik" {{ (isset($produkEdit) && $produkEdit->tipe == 'fisik') || old('tipe') == 'fisik' ? 'selected' : '' }}>Fisik</option>
              <option value="digital" {{ (isset($produkEdit) && $produkEdit->tipe == 'digital') || old('tipe') == 'digital' ? 'selected' : '' }}>Digital</option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
          <label for="kategoriProduk" class="text-[#7a6651] font-semibold mt-2">Kategori</label>
          <div class="md:col-span-2">
            <select id="kategoriProduk" name="kategori_id" required
              class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42]">
              <option value="" disabled selected>Pilih kategori</option>
              @foreach($kategoriProduk as $kategori)
                <option value="{{ $kategori->id }}"
                  {{ (isset($produkEdit) && $produkEdit->kategori_id == $kategori->id) || old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                  {{ $kategori->nama }}
                </option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
          <label for="stokProduk" class="text-[#7a6651] font-semibold mt-2">Stok</label>
          <div class="md:col-span-2">
            <input type="number" id="stokProduk" name="stok" min="0" value="{{ $produkEdit->stok ?? old('stok') }}" placeholder="Masukkan jumlah stok" required
              class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42]">
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
          <label for="hargaBeli" class="text-[#7a6651] font-semibold mt-2">Harga Beli</label>
          <div class="md:col-span-2">
            <input type="number" id="hargaBeli" name="harga_beli" min="0" step="0.01" value="{{ $produkEdit->harga_beli ?? old('harga_beli') }}" placeholder="Masukkan harga beli" required
              class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42]">
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
          <label for="hargaJual" class="text-[#7a6651] font-semibold mt-2">Harga Jual</label>
          <div class="md:col-span-2">
            <input type="number" id="hargaJual" name="harga_jual" min="0" step="0.01" value="{{ $produkEdit->harga_jual ?? old('harga_jual') }}" placeholder="Masukkan harga jual" required
              class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42]">
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
          <label for="deskripsiProduk" class="text-[#7a6651] font-semibold mt-2">Deskripsi</label>
          <div class="md:col-span-2">
            <textarea id="deskripsiProduk" name="deskripsi" rows="4" placeholder="Masukkan deskripsi produk"
              class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42]">{{ $produkEdit->deskripsi ?? old('deskripsi') }}</textarea>
            <p class="text-sm text-[#a89f91] mt-1">Gunakan deskripsi yang jelas dan menarik untuk produk Anda.</p>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
          <label for="beratProduk" class="text-[#7a6651] font-semibold mt-2">Berat (ml)</label>
          <div class="md:col-span-2">
            <input type="number" id="beratProduk" name="berat" min="0" step="0.01" value="{{ $produkEdit->berat ?? old('berat') }}" placeholder="Masukkan berat dalam gram"
              class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42]">
          </div>
        </div>


        <!-- Image Upload -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
          <label class="text-[#7a6651] font-semibold mt-2">Gambar Produk</label>
          <div class="md:col-span-2 space-y-4">
            <!-- Main Image -->
            <div>
              <label class="block text-sm font-medium text-[#7a6651] mb-1">Gambar Utama</label>
              <input type="file" name="gambar_utama" accept="image/*" 
                class="block w-full text-sm text-[#5a4a42] file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#faa337] file:text-white hover:file:bg-[#e6952e]">
              <p class="mt-1 text-sm text-[#a89f91]">Gambar utama akan ditampilkan sebagai thumbnail produk</p>
            </div>

            <!-- Additional Images -->
            <div>
              <label class="block text-sm font-medium text-[#7a6651] mb-1">Gambar Tambahan</label>
              <input type="file" name="gambar_tambahan[]" multiple accept="image/*" 
                class="block w-full text-sm text-[#5a4a42] file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#faa337] file:text-white hover:file:bg-[#e6952e]">
              <p class="mt-1 text-sm text-[#a89f91]">Anda bisa upload beberapa gambar sekaligus (max 5 gambar)</p>
            </div>

            <!-- Current Images (for edit) -->
            @if(isset($produkEdit) && $produkEdit->gambarProduk->count() > 0)
            <div class="mt-4">
              <label class="block text-sm font-medium text-[#7a6651] mb-2">Gambar Saat Ini</label>
              <div class="flex flex-wrap gap-4">
                @foreach($produkEdit->gambarProduk as $gambar)
                <div class="relative group border border-[#e0b36a] p-2 rounded-lg bg-[#f9f6f2]">
                  <img src="{{ asset('storage/' . $gambar->url_gambar) }}" alt="{{ $gambar->alt_text }}" class="w-24 h-24 object-cover">
                  <div class="mt-2 flex justify-between items-center">
                    <span class="text-xs {{ $gambar->is_utama ? 'text-green-600' : 'text-[#a89f91]' }}">
                      {{ $gambar->is_utama ? 'Utama' : 'Tambahan' }}
                    </span>
                    <a href="{{ route('admin.produk.hapusGambar', ['produk' => $produkEdit->id, 'gambar' => $gambar->id]) }}"
                      class="text-red-600 hover:text-red-800 text-xs"
                      onclick="return confirm('Apakah Anda yakin ingin menghapus gambar ini?')">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                      </svg>
                    </a>
                  </div>
                </div>
                @endforeach
              </div>
            </div>
            @endif
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-4">
          <div></div>
          <div class="md:col-span-2 flex flex-col sm:flex-row gap-4">
            <button type="submit" class="bg-[#faa337] text-white px-6 py-3 rounded-lg font-semibold hover:bg-[#e6952e] transition flex-1 flex items-center justify-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
              <span>{{ isset($produkEdit) ? 'Simpan Perubahan' : 'Simpan Produk' }}</span>
            </button>
            <a href="{{ route('admin.produk.index') }}" class="bg-white border border-[#e0b36a] text-[#5a4a42] px-6 py-3 rounded-lg font-semibold hover:bg-[#f9f6f2] transition flex-1 flex items-center justify-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
              <span>Batal</span>
            </a>
          </div>
        </div>
      </form>

      <!-- Products Table -->
      <section class="mt-8">
        <!-- Notifications -->
        @if(session('success'))
          <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6" role="alert">
            <div class="flex items-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span>{{ session('success') }}</span>
            </div>
          </div>
        @endif

        @if($errors->any())
          <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6" role="alert">
            <div class="flex items-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span>Terjadi kesalahan:</span>
            </div>
            <ul class="mt-2 ml-7 list-disc">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="overflow-x-auto">
          <table class="min-w-full bg-white rounded-lg shadow-md border border-[#ffe8cc]">
            <thead class="bg-[#f9f6f2]">
              <tr>
                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">No</th>
                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Gambar</th>
                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Nama</th>
                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">SKU</th>
                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Tipe</th>
                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Kategori</th>
                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Stok</th>
                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Harga</th>
                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-center text-xs font-medium text-[#7a6651] uppercase tracking-wider">Aksi</th>
              </tr>
            </thead>
            <tbody id="productsTableBody" class="divide-y divide-[#e0b36a]">
              @foreach($produk as $index => $item)
              <tr class="hover:bg-[#f9f6f2]">
                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">{{ $index + 1 }}</td>
                <td class="py-4 px-6 whitespace-nowrap">
                  @if($item->gambarProduk->where('is_utama', true)->first())
                    <img src="{{ asset('storage/' . $item->gambarProduk->where('is_utama', true)->first()->url_gambar) }}"
                        alt="{{ $item->nama }}"
                        class="w-12 h-12 object-cover rounded-lg border border-[#e0b36a]">
                  @else
                    <div class="w-12 h-12 rounded-lg border border-[#e0b36a] bg-[#f9f6f2] flex items-center justify-center">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#a89f91]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                      </svg>
                    </div>
                  @endif
                </td>
                <td class="py-4 px-6 whitespace-nowrap text-sm font-medium text-[#5a4a42]">{{ $item->nama }}</td>
                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">{{ $item->kode_sku }}</td>
                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">
                  <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $item->tipe == 'fisik' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                    {{ $item->tipe == 'fisik' ? 'Fisik' : 'Digital' }}
                  </span>
                </td>
                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">{{ $item->kategori->nama }}</td>
                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">{{ $item->stok }}</td>
                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">Rp{{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42] text-center">
                  <div class="flex justify-center space-x-2">
                    <a href="{{ route('admin.produk.edit', $item->id) }}" class="text-[#faa337] hover:text-[#e6952e]" aria-label="Edit {{ $item->id }}">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                      </svg>
                    </a>
                    <form action="{{ route('admin.produk.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="text-red-600 hover:text-red-800" aria-label="Delete {{ $item->id }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
          {{ $produk->links() }}
        </div>
      </section>
    </div>
  </main>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
  $(document).ready(function() {
    const $formProduk = $('#formProduk');
    const $showAddFormBtn = $('#showAddFormBtn');
    const $namaProduk = $('#namaProduk');
    const $slugProduk = $('#slugProduk');

    // Generate slug from product name
    $namaProduk.on('keyup', function() {
      const nama = $(this).val();
      const slug = nama.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
      $slugProduk.val(slug);
    });

    // Toggle form visibility (only for add form)
    $showAddFormBtn.on('click', function() {
      $formProduk.toggleClass('hidden');
      $(this).html($formProduk.hasClass('hidden') ? 
        '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg><span>Tambah Produk</span>' : 
        '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" /></svg><span>Sembunyikan Form</span>');
    });

    // Search functionality
    $('#searchInput').on('keyup', function() {
      const value = $(this).val().toLowerCase();
      $('#productsTableBody tr').filter(function() {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
      });
    });
  });
</script>
@endsection