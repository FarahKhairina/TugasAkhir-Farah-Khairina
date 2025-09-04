@extends('tokoonline.template')
@section('konten')
  <!-- Jumbotron with image -->
  <section class="bg-white py-20 px-6 rounded-b-3xl shadow-lg max-w-6xl mx-auto mt-10 text-[#5a4a42]">
    <div class="flex flex-col md:flex-row items-center md:items-start gap-10">
      <div class="text-center md:text-left md:flex-1">
        <h1 class="text-4xl md:text-5xl font-extrabold mb-4 leading-tight">
          Parfume Refill BgOne
        </h1>
        <p class="text-lg md:text-xl max-w-xl mx-auto md:mx-0 mb-8 text-[#7a6651]">
          Tampil percaya diri setiap hari dengan parfum berkualitas, wangi awet, dan harga terjangkau
        </p>
        <a href="{{ route('tokoonline.produk') }}" class="bg-[#faa337] text-white font-semibold rounded-md px-8 py-3 hover:bg-[#e07e22] transition duration-300">Our Produk</a>
      </div>
      <div class="md:flex-1 max-w-md w-full">
        <img
          src="https://img.freepik.com/premium-photo/bottle-perfume-with-flowers-light-cloth_127657-7129.jpg"
          alt="parfume"
          class="rounded-lg shadow-lg object-cover w-full h-72 md:h-80"
          loading="lazy"
        />
      </div>
    </div>
  </section>

  <!-- Content Section -->
  <section class="container mx-auto px-6 py-16 max-w-7xl text-[#5a4a42]">
    <!-- Filter Kategori -->
    <div class="flex flex-wrap justify-center gap-4 mb-12">
      <a href="{{ route('beranda') }}" 
        class="px-5 py-2 rounded-full border font-semibold transition
          {{ !request('kategori') ? 'bg-[#faa337] text-white border-[#faa337]' : 'border-[#faa337] text-[#faa337] hover:bg-[#faa337] hover:text-white' }}">
        All Products
      </a>
      @foreach($kategoriProduk as $kategori)
        <a href="{{ route('beranda', ['kategori' => $kategori->slug]) }}" 
          class="px-5 py-2 rounded-full border font-semibold transition
            {{ request('kategori') == $kategori->slug ? 'bg-[#faa337] text-white border-[#faa337]' : 'border-[#e0b36a] text-[#7a6651] hover:bg-[#faa337] hover:text-white' }}">
          {{ $kategori->nama }}
        </a>
      @endforeach
    </div>

    <!-- Product Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
      @forelse($produks as $produk)
        <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition transform hover:-translate-y-1 duration-300 cursor-pointer border border-[#ffe8cc] flex flex-col h-full">
          @if($produk->stok <= 0)
            <span class="absolute top-2 left-2 bg-gray-500 text-white text-xs font-bold px-2 py-1 rounded-full">
              SOLD OUT
            </span>
          @elseif($produk->is_unggulan)
            <span class="absolute top-2 left-2 bg-[#faa337] text-white text-xs font-bold px-2 py-1 rounded-full">
              FEATURED
            </span>
          @endif
          
          @if($produk->hasActiveDiscount())
            <span class="absolute top-2 right-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">
              DISKON {{ $produk->persentase_diskon }}%
            </span>
          @endif
          
          <a href="{{ route('tokoonline.detilproduk', $produk->slug) }}" class="flex-grow">
            @if($produk->gambar->count() > 0)
              <img src="{{ asset('storage/' . $produk->gambar->first()->url_gambar) ?? $produk->gambar->first()->url_gambar ?? 'https://placehold.co/300x300?text=No+Image' }}" 
                   alt="{{ asset('storage/' . $produk->gambar->first()->alt_text) ?? $produk->gambar->first()->alt_text ?? $produk->nama }}" 
                   class="rounded-t-lg w-full object-cover h-64" loading="lazy" />
            @else
              <img src="https://placehold.co/300x300?text=No+Image" 
                   alt="{{ $produk->nama }}" 
                   class="rounded-t-lg w-full object-cover h-64" loading="lazy" />
            @endif
          </a>
          
          <div class="p-4 flex flex-col flex-grow">
            <div class="flex-grow">
              <h3 class="font-semibold text-lg mb-2">{{ $produk->nama }}</h3>
              <p class="text-sm text-[#7a6651] mb-4">{{ ucfirst($produk->tipe) }} • {{ $produk->kategori->nama }}</p>
              
              <div>
                @if($produk->hasActiveDiscount())
                  <div class="flex items-center gap-2 mb-2">
                    <span class="font-bold text-[#faa337] text-lg">
                      Rp{{ number_format($produk->harga_jual_after_discount, 0, ',', '.') }}
                    </span>
                    <span class="text-sm line-through text-[#c9bba3]">
                      Rp{{ number_format($produk->harga_jual, 0, ',', '.') }}
                    </span>
                  </div>
                @else
                  <span class="font-bold text-[#faa337] text-lg mb-2">
                    Rp{{ number_format($produk->harga_jual, 0, ',', '.') }}
                  </span>
                @endif
                
                @if($produk->stok > 0)
                  <span class="text-sm text-green-600 mb-3">In Stock: {{ $produk->stok }}</span>
                @else
                  <span class="text-sm text-red-600 mb-3">Out of Stock</span>
                @endif
              </div>
            </div>
            
            <a href="{{ route('tokoonline.detilproduk', $produk->slug) }}" 
               class="mt-4 w-full text-center border border-[#faa337] text-[#faa337] font-semibold rounded-md px-4 py-2 hover:bg-[#faa337] hover:text-white transition duration-300">
              View Details
            </a>
          </div>
        </div>
      @empty
        <div class="col-span-4 text-center py-10">
          <p class="text-lg text-[#7a6651]">Tidak ada produk yang tersedia untuk kategori ini.</p>
        </div>
      @endforelse
    </div>

    <!-- Pagination -->
    <div class="flex justify-center mt-16 space-x-3">
      @if ($produks->onFirstPage())
        <span class="px-4 py-2 rounded border border-[#e0b36a] text-[#c9bba3] cursor-not-allowed">&lt;</span>
      @else
        <a href="{{ $produks->previousPageUrl() }}" class="px-4 py-2 rounded border border-[#e0b36a] text-[#7a6651] hover:bg-[#faa337] hover:text-white transition">&lt;</a>
      @endif
      
      @foreach ($produks->getUrlRange(1, $produks->lastPage()) as $page => $url)
        @if ($page == $produks->currentPage())
          <span class="px-4 py-2 rounded bg-[#faa337] text-white font-semibold">{{ $page }}</span>
        @else
          <a href="{{ $url }}" class="px-4 py-2 rounded border border-[#e0b36a] text-[#7a6651] hover:bg-[#faa337] hover:text-white transition">{{ $page }}</a>
        @endif
      @endforeach
      
      @if ($produks->hasMorePages())
        <a href="{{ $produks->nextPageUrl() }}" class="px-4 py-2 rounded border border-[#e0b36a] text-[#7a6651] hover:bg-[#faa337] hover:text-white transition">&gt;</a>
      @else
        <span class="px-4 py-2 rounded border border-[#e0b36a] text-[#c9bba3] cursor-not-allowed">&gt;</span>
      @endif
    </div>

    <!-- View All Products Button (Hanya tampil jika tidak ada kategori yang dipilih) -->
    @if(!request('kategori'))
    <div class="text-center mt-8">
      <a href="{{ route('tokoonline.produk') }}" class="inline-block bg-[#faa337] text-white font-semibold rounded-md px-8 py-3 hover:bg-[#e07e22] transition duration-300">
        View All Products
      </a>
    </div>
    @endif
  </section>
@endsection