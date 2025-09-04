@extends('admin.layouts')

@section('content')
<!-- Main Content -->
<div class="flex-1 flex flex-col overflow-y-auto">
  <!-- Stock Management Content -->
  <main class="p-6 bg-[#f9f6f2] flex-1">
    <!-- Header -->
    <div class="mb-8">
      <h1 class="text-3xl font-extrabold text-[#7a6651]">Manajemen Stok Produk</h1>
      <p class="text-[#a89f91]">Kelola dan pantau stok produk toko Anda</p>
    </div>

    <div class="bg-white rounded-lg shadow-md border border-[#ffe8cc] p-6 max-w-7xl mx-auto">
      <!-- Search -->
      <div class="mb-6">
        <div class="relative">
          <input type="text" id="searchStockInput" placeholder="Cari produk..." 
            class="w-full pl-10 pr-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42] placeholder-[#a89f91]">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-[#a89f91]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
          </div>
        </div>
      </div>

      <!-- Notifications -->
      @if(session('success'))
      <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span>{{ session('success') }}</span>
      </div>
      @endif
      
      @if($errors->any()))
      <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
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

      <!-- Stock Adjustment Form -->
      <form id="stockAdjustmentForm" action="{{ route('admin.stok.update') }}" method="POST" class="mb-8 p-6 border border-[#e0b36a] rounded-lg bg-[#f9f6f2]">
        @csrf
        <h2 class="text-xl font-semibold text-[#7a6651] mb-4">Penyesuaian Stok</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
          <div class="md:col-span-2">
            <label for="productSelect" class="block text-sm font-medium text-[#7a6651] mb-1">Pilih Produk</label>
            <select id="productSelect" name="produk_id" required
              class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42]">
              <option value="" disabled selected>Pilih Produk</option>
              @foreach($produk as $item)
                <option value="{{ $item->id }}" data-current-stock="{{ $item->stok }}">
                  {{ $item->nama }} (SKU: {{ $item->kode_sku }}) - Stok: {{ $item->stok }}
                </option>
              @endforeach
            </select>
          </div>
          
          <div>
            <label for="quantity" class="block text-sm font-medium text-[#7a6651] mb-1">Jumlah</label>
            <input type="number" id="quantity" name="jumlah" min="1" required
              class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42]">
          </div>
          
          <div>
            <button type="submit" class="bg-[#faa337] text-white px-4 py-2 rounded-lg font-semibold hover:bg-[#e6952e] transition h-[42px] w-full flex items-center justify-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
              </svg>
              <span>Tambah</span>
            </button>
          </div>
        </div>
      </form>

      <!-- Current Stock Levels -->
      <section>
        <h2 class="text-xl font-semibold text-[#7a6651] mb-4">Daftar Stok Produk</h2>

        <div class="overflow-x-auto">
          <table class="min-w-full bg-white rounded-lg shadow-md border border-[#ffe8cc]">
            <thead class="bg-[#f9f6f2]">
              <tr>
                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">No</th>
                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Nama Produk</th>
                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">SKU</th>
                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Kategori</th>
                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-center text-xs font-medium text-[#7a6651] uppercase tracking-wider">Stok Saat Ini</th>
                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-center text-xs font-medium text-[#7a6651] uppercase tracking-wider">Status</th>
                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-center text-xs font-medium text-[#7a6651] uppercase tracking-wider">Aksi</th>
              </tr>
            </thead>
            <tbody id="stockTableBody" class="divide-y divide-[#e0b36a]">
              @foreach($produk as $index => $item)
              @php
                $stockStatus = '';
                $statusColor = '';
                if ($item->stok <= 0) {
                  $stockStatus = 'Habis';
                  $statusColor = 'bg-red-100 text-red-800';
                } elseif ($item->stok <= 10) {
                  $stockStatus = 'Rendah';
                  $statusColor = 'bg-yellow-100 text-yellow-800';
                } else {
                  $stockStatus = 'Aman';
                  $statusColor = 'bg-green-100 text-green-800';
                }
              @endphp
              <tr class="hover:bg-[#f9f6f2]">
                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">{{ $index + 1 }}</td>
                <td class="py-4 px-6 whitespace-nowrap text-sm font-medium text-[#5a4a42]">{{ $item->nama }}</td>
                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">{{ $item->kode_sku }}</td>
                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">{{ $item->kategori->nama }}</td>
                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42] text-center font-semibold">{{ $item->stok }}</td>
                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42] text-center">
                  <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColor }}">
                    {{ $stockStatus }}
                  </span>
                </td>
                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42] text-center">
                  <button class="adjust-stock-btn text-[#faa337] hover:text-[#e6952e] flex items-center justify-center gap-1 mx-auto" 
                          data-product-id="{{ $item->id }}"
                          data-product-name="{{ $item->nama }}"
                          data-current-stock="{{ $item->stok }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    <span>Tambah Stok</span>
                  </button>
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
    // Search functionality
    $('#searchStockInput').on('keyup', function() {
      const value = $(this).val().toLowerCase();
      $('#stockTableBody tr').filter(function() {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
      });
    });
    
    // Auto-fill form when clicking adjust button
    $('.adjust-stock-btn').on('click', function() {
      const productId = $(this).data('product-id');
      const productName = $(this).data('product-name');
      const currentStock = $(this).data('current-stock');
      
      $('#productSelect').val(productId).trigger('change');
      $('#quantity').val('').focus();
      
      // Scroll to the form
      $('html, body').animate({
        scrollTop: $('#stockAdjustmentForm').offset().top - 20
      }, 500);
    });
  });
</script>
@endsection