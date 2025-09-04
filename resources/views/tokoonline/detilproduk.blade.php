@extends('tokoonline.template')
@section('konten')
<main class="max-w-7xl mx-auto px-6 py-12 text-[#5a4a42]">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    <!-- Bagian Gambar Produk -->
    <div class="bg-white p-4 rounded-lg shadow-md border border-[#ffe8cc]">
      <!-- Gambar Utama -->
      <div class="mb-4 rounded-lg relative flex items-center justify-center" style="min-height: 24rem;">
        @if($produk->gambar->count() > 0)
          <img src="{{ asset('storage/' . $produk->gambar->firstWhere('is_utama', true)->url_gambar ) ?? $produk->gambar->first()->url_gambar }}"
               alt="{{ $produk->gambar->firstWhere('is_utama', true)->alt_text ?? $produk->nama }}"
               class="max-h-[24rem] w-auto object-contain cursor-pointer"
               id="mainImage"
               onclick="openImageModal(this.src, this.alt)" />
        @else
          <img src="https://placehold.co/600x600?text=No+Image"
               alt="{{ $produk->nama }}"
               class="max-h-[24rem] w-auto object-contain cursor-pointer"
               id="mainImage"
               onclick="openImageModal(this.src, this.alt)" />
        @endif
      </div>

      <!-- Thumbnail Gambar -->
      @if($produk->gambar->count() > 1)
        <div class="grid grid-cols-4 gap-2 mt-4">
          @foreach($produk->gambar as $gambar)
            <div class="aspect-square overflow-hidden rounded border border-[#ffe8cc] hover:border-[#faa337] transition-all duration-200">
              <img src="{{asset('storage/' . $gambar->url_gambar) ?? $gambar->url_gambar }}"
                   alt="{{ $gambar->alt_text }}"
                   class="w-full h-full object-cover cursor-pointer"
                   onclick="changeMainImage(this)" />
            </div>
          @endforeach
        </div>
      @endif
    </div>

    <!-- Bagian Informasi Produk -->
    <div class="bg-white p-6 rounded-lg shadow-md border border-[#ffe8cc]">
      <h1 class="text-3xl font-bold text-[#5a4a42] mb-2">{{ $produk->nama }}</h1>
      
      <!-- Badge Kategori dan Tipe -->
      <div class="flex items-center flex-wrap gap-2 mb-4">
        <span class="text-sm text-[#7a6651] bg-[#ffe8cc] px-3 py-1 rounded-full">{{ ucfirst($produk->tipe) }}</span>
        <span class="text-sm text-[#7a6651] bg-[#ffe8cc] px-3 py-1 rounded-full">{{ $produk->kategori->nama }}</span>
        @if($produk->is_unggulan)
          <span class="text-xs font-bold px-3 py-1 rounded-full bg-[#faa337] text-white">
            FEATURED
          </span>
        @endif
      </div>

      <!-- Harga dan Stok -->
      <div class="mb-6 p-4 bg-[#fff9f0] rounded-lg">
        @if($produk->hasActiveDiscount())
          <div class="flex flex-col gap-1">
            <div class="flex items-center gap-2">
              <span class="text-2xl font-bold text-[#faa337]">
                Rp{{ number_format($produk->harga_jual_after_discount, 0, ',', '.') }}
              </span>
              <span class="text-lg line-through text-[#c9bba3]">
                Rp{{ number_format($produk->harga_jual, 0, ',', '.') }}
              </span>
              <span class="text-xs font-semibold text-green-600 bg-green-100 px-2 py-1 rounded">
                -{{ $produk->persentase_diskon }}%
              </span>
            </div>
            <span class="text-xs text-[#7a6651]">
              Diskon berlaku hingga {{ $produk->tanggal_berakhir_diskon->format('d M Y') }}
            </span>
          </div>
        @else
          <span class="text-2xl font-bold text-[#faa337]">
            Rp{{ number_format($produk->harga_jual, 0, ',', '.') }}
          </span>
        @endif

        <div class="mt-2">
          @if($produk->stok > 0)
            <span class="text-sm text-green-600">In Stock: {{ $produk->stok }}</span>
          @else
            <span class="text-sm text-red-600">Out of Stock</span>
          @endif
        </div>
      </div>

      <!-- Deskripsi Produk -->
      <div class="mb-6">
        <h3 class="text-lg font-semibold text-[#5a4a42] mb-3 pb-2 border-b border-[#ffe8cc]">Deskripsi Produk</h3>
        <div class="prose max-w-none text-[#5a4a42]">
          {!! nl2br(e($produk->deskripsi ?? 'Tidak ada deskripsi produk')) !!}
        </div>
      </div>

      <!-- Spesifikasi Produk -->
      <div class="mb-6 border-t border-[#ffe8cc] pt-4">
        <h3 class="text-lg font-semibold text-[#5a4a42] mb-3 pb-2 border-b border-[#ffe8cc]">Spesifikasi</h3>
        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <li class="flex items-start">
            <span class="text-[#7a6651] w-32 flex-shrink-0">SKU</span>
            <span class="text-[#5a4a42] font-medium">{{ $produk->kode_sku }}</span>
          </li>
          <li class="flex items-start">
            <span class="text-[#7a6651] w-32 flex-shrink-0">Berat</span>
            <span class="text-[#5a4a42] font-medium">{{ $produk->berat ? $produk->berat.' ML' : '-' }}</span>
          </li>
        </ul>
      </div>

      <!-- Form Tambah ke Keranjang -->
      @if($produk->stok > 0 && $produk->is_aktif)
        <form action="{{ route('keranjang.tambah') }}" method="POST" class="mt-6">
          @csrf
          <input type="hidden" name="produk_id" value="{{ $produk->id }}">
          <div class="flex items-center gap-4 mb-4">
            <label for="quantity" class="font-medium text-[#5a4a42]">Jumlah:</label>
            <div class="relative flex items-center">
              <button type="button" onclick="decrementQuantity()" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-1 rounded-l focus:outline-none">
                -
              </button>
              <input type="number" name="quantity" id="quantity"
                     min="1" max="{{ $produk->stok }}" value="1"
                     class="w-20 px-3 py-2 border-t border-b border-[#ffe8cc] text-center focus:outline-none focus:ring-1 focus:ring-[#faa337]">
              <button type="button" onclick="incrementQuantity()" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-1 rounded-r focus:outline-none">
                +
              </button>
            </div>
          </div>
          <button type="submit" class="w-full bg-[#faa337] hover:bg-[#e09020] text-white font-bold py-3 px-8 rounded transition flex items-center justify-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            Tambah ke Keranjang
          </button>
        </form>
      @else
        <button disabled class="w-full bg-gray-400 text-white font-bold py-3 px-8 rounded cursor-not-allowed flex items-center justify-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          Produk Tidak Tersedia
        </button>
      @endif
    </div>
  </div>

  <!-- Produk Terkait -->
  @if($relatedProducts->count() > 0)
    <div class="mt-16">
      <h2 class="text-2xl font-bold text-[#5a4a42] mb-8 text-center">Produk Terkait</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        @foreach($relatedProducts as $related)
          <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition transform hover:-translate-y-1 duration-300 cursor-pointer border border-[#ffe8cc] flex flex-col h-full">
            @if($related->stok <= 0)
              <span class="absolute top-2 left-2 bg-gray-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                SOLD OUT
              </span>
            @elseif($related->is_unggulan)
              <span class="absolute top-2 left-2 bg-[#faa337] text-white text-xs font-bold px-2 py-1 rounded-full">
                FEATURED
              </span>
            @endif
            
            @if($related->hasActiveDiscount())
              <span class="absolute top-2 right-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                DISKON {{ $related->persentase_diskon }}%
              </span>
            @endif
            
            <a href="{{ route('tokoonline.detilproduk', $related->slug) }}" class="flex-grow">
              @if($related->gambar->count() > 0)
                <img src="{{ asset('storage/' . $related->gambar->first()->url_gambar) }}" 
                     alt="{{ $related->gambar->first()->alt_text }}" 
                     class="rounded-t-lg w-full object-cover h-64" loading="lazy" />
              @else
                <img src="https://placehold.co/300x300?text=No+Image" 
                     alt="{{ $related->nama }}" 
                     class="rounded-t-lg w-full object-cover h-64" loading="lazy" />
              @endif
            </a>
            
            <div class="p-4 flex flex-col flex-grow">
              <div class="flex-grow">
                <h3 class="font-semibold text-lg mb-2">{{ $related->nama }}</h3>
                <p class="text-sm text-[#7a6651] mb-4">{{ ucfirst($related->tipe) }} • {{ $related->kategori->nama }}</p>
                
                <div>
                  @if($related->hasActiveDiscount())
                    <div class="flex items-center gap-2 mb-2">
                      <span class="font-bold text-[#faa337] text-lg">
                        Rp{{ number_format($related->harga_jual_after_discount, 0, ',', '.') }}
                      </span>
                      <span class="text-sm line-through text-[#c9bba3]">
                        Rp{{ number_format($related->harga_jual, 0, ',', '.') }}
                      </span>
                    </div>
                  @else
                    <span class="font-bold text-[#faa337] text-lg mb-2">
                      Rp{{ number_format($related->harga_jual, 0, ',', '.') }}
                    </span>
                  @endif
                  
                  @if($related->stok > 0)
                    <span class="text-sm text-green-600 mb-3">In Stock: {{ $related->stok }}</span>
                  @else
                    <span class="text-sm text-red-600 mb-3">Out of Stock</span>
                  @endif
                </div>
              </div>
              
              <a href="{{ route('tokoonline.detilproduk', $related->slug) }}" 
                 class="mt-4 w-full text-center border border-[#faa337] text-[#faa337] font-semibold rounded-md px-4 py-2 hover:bg-[#faa337] hover:text-white transition duration-300">
                View Details
              </a>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  @endif
</main>

<!-- Modal untuk Zoom Gambar -->
<div id="imageModal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-75 items-center justify-center p-4">
  <div class="relative max-w-4xl w-full max-h-screen">
    <button onclick="closeImageModal()" class="absolute -top-12 right-0 text-white hover:text-gray-300 focus:outline-none">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>
    <img id="modalImage" src="" alt="" class="w-full h-auto max-h-[80vh] object-contain mx-auto">
    <p id="modalCaption" class="text-white text-center mt-2"></p>
  </div>
</div>

<script>
// Fungsi untuk membuka modal gambar
function openImageModal(src, alt) {
  const modal = document.getElementById('imageModal');
  const modalImg = document.getElementById('modalImage');
  const captionText = document.getElementById('modalCaption');

  modal.classList.remove('hidden');
  modal.classList.add('flex');
  modalImg.src = src;
  captionText.innerHTML = alt;

  // Prevent body scroll when modal is open
  document.body.style.overflow = 'hidden';
}

// Fungsi untuk menutup modal gambar
function closeImageModal() {
  const modal = document.getElementById('imageModal');
  modal.classList.add('hidden');
  modal.classList.remove('flex');

  // Restore body scroll
  document.body.style.overflow = 'auto';
}

// Tutup modal saat klik di luar gambar
document.getElementById('imageModal').addEventListener('click', function(e) {
  if (e.target === this) {
    closeImageModal();
  }
});

// Fungsi untuk mengubah gambar utama dari thumbnail
function changeMainImage(element) {
  const newSrc = element.src;
  const newAlt = element.alt;
  document.getElementById('mainImage').src = newSrc;
  document.getElementById('mainImage').alt = newAlt;
}

// Fungsi untuk tombol quantity
window.incrementQuantity = function() {
  const quantityInput = document.getElementById('quantity');
  const max = parseInt(quantityInput.max);
  let value = parseInt(quantityInput.value);
  if (value < max) {
    quantityInput.value = value + 1;
  }
};

window.decrementQuantity = function() {
  const quantityInput = document.getElementById('quantity');
  let value = parseInt(quantityInput.value);
  if (value > 1) {
    quantityInput.value = value - 1;
  }
};
</script>

<style>
  #imageModal {
    transition: opacity 0.3s ease;
  }

  #modalImage {
    max-width: 90vw;
    max-height: 90vh;
  }
</style>
@endsection