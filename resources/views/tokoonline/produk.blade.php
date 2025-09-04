@extends('tokoonline.template')
@section('konten')
  <main class="max-w-7xl mx-auto px-6 py-12 text-[#5a4a42]">
    <h1 class="text-4xl font-extrabold mb-8 text-center">Our Parfume Collection</h1>
    
    <!-- Filter Kategori -->
    <div class="flex flex-wrap justify-center gap-4 mb-12">
      <a href="{{ route('tokoonline.produk') }}" class="px-5 py-2 rounded-full border border-[#faa337] text-[#faa337] font-semibold hover:bg-[#faa337] hover:text-white transition">
        All Products
      </a>
      @foreach($kategoris as $kategori)
        <a href="{{ route('tokoonline.produk', ['kategori' => $kategori->slug]) }}" 
          class="px-5 py-2 rounded-full border border-[#e0b36a] text-[#7a6651] font-semibold hover:bg-[#faa337] hover:text-white transition">
          {{ $kategori->nama }}
        </a>
      @endforeach
    </div>

    
    <div id="productsGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
      @foreach($produk as $product)
        <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition transform hover:-translate-y-1 duration-300 cursor-pointer border border-[#ffe8cc] flex flex-col h-full">
          @if($product->stok <= 0)
            <span class="absolute top-2 left-2 bg-gray-500 text-white text-xs font-bold px-2 py-1 rounded-full">
              SOLD OUT
            </span>
          @elseif($product->is_unggulan)
            <span class="absolute top-2 left-2 bg-[#faa337] text-white text-xs font-bold px-2 py-1 rounded-full">
              FEATURED
            </span>
          @endif
          
          @if($product->hasActiveDiscount())
            <span class="absolute top-2 right-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">
              DISKON {{ $product->persentase_diskon }}%
            </span>
          @endif
          
          <a href="{{ route('tokoonline.detilproduk', $product->slug) }}" class="flex-grow">
            @if($product->gambar->count() > 0)
              <img src="{{ asset('storage/' . $product->gambar->first()->url_gambar) ?? $product->gambar->first()->url_gambar ?? 'https://placehold.co/300x300?text=No+Image' }}" 
                   alt="{{ asset('storage/' . $product->gambar->first()->alt_text) ?? $product->gambar->first()->alt_text ?? $product->nama }}" 
                   class="rounded-t-lg w-full object-cover h-64" loading="lazy" />
            @else
              <img src="https://placehold.co/300x300?text=No+Image" 
                   alt="{{ $product->nama }}" 
                   class="rounded-t-lg w-full object-cover h-64" loading="lazy" />
            @endif
          </a>
          
          <div class="p-4 flex flex-col flex-grow">
            <div class="flex-grow">
              <h3 class="font-semibold text-lg mb-2">{{ $product->nama }}</h3>
              <p class="text-sm text-[#7a6651] mb-4">{{ ucfirst($product->tipe) }} • {{ $product->kategori->nama }}</p>
              
              <div>
                @if($product->hasActiveDiscount())
                  <div class="flex items-center gap-2 mb-2">
                    <span class="font-bold text-[#faa337] text-lg">
                      Rp{{ number_format($product->harga_jual_after_discount, 0, ',', '.') }}
                    </span>
                    <span class="text-sm line-through text-[#c9bba3]">
                      Rp{{ number_format($product->harga_jual, 0, ',', '.') }}
                    </span>
                  </div>
                @else
                  <span class="font-bold text-[#faa337] text-lg mb-2">
                    Rp{{ number_format($product->harga_jual, 0, ',', '.') }}
                  </span>
                @endif
                
                @if($product->stok > 0)
                  <span class="text-sm text-green-600 mb-3">In Stock: {{ $product->stok }}</span>
                @else
                  <span class="text-sm text-red-600 mb-3">Out of Stock</span>
                @endif
              </div>
            </div>
            
            <a href="{{ route('tokoonline.detilproduk', $product->slug) }}" 
               class="mt-4 w-full text-center border border-[#faa337] text-[#faa337] font-semibold rounded-md px-4 py-2 hover:bg-[#faa337] hover:text-white transition duration-300">
              View Details
            </a>
          </div>
        </div>
      @endforeach
    </div>
    
    @if($produk->hasPages())
      <div class="flex justify-center mt-16 space-x-3">
        @if ($produk->onFirstPage())
          <span class="px-4 py-2 rounded border border-[#e0b36a] text-[#c9bba3] cursor-not-allowed">&lt;</span>
        @else
          <a href="{{ $produk->previousPageUrl() }}" class="px-4 py-2 rounded border border-[#e0b36a] text-[#7a6651] hover:bg-[#faa337] hover:text-white transition">&lt;</a>
        @endif
        
        @foreach ($produk->getUrlRange(1, $produk->lastPage()) as $page => $url)
          @if ($page == $produk->currentPage())
            <span class="px-4 py-2 rounded bg-[#faa337] text-white font-semibold">{{ $page }}</span>
          @else
            <a href="{{ $url }}" class="px-4 py-2 rounded border border-[#e0b36a] text-[#7a6651] hover:bg-[#faa337] hover:text-white transition">{{ $page }}</a>
          @endif
        @endforeach
        
        @if ($produk->hasMorePages())
          <a href="{{ $produk->nextPageUrl() }}" class="px-4 py-2 rounded border border-[#e0b36a] text-[#7a6651] hover:bg-[#faa337] hover:text-white transition">&gt;</a>
        @else
          <span class="px-4 py-2 rounded border border-[#e0b36a] text-[#c9bba3] cursor-not-allowed">&gt;</span>
        @endif
      </div>
    @endif
  </main>

  <script>
    // Filter dengan AJAX
    document.querySelectorAll('.category-btn').forEach(btn => {
      btn.addEventListener('click', async () => {
        // Update active button styling
        document.querySelectorAll('.category-btn').forEach(b => {
          b.classList.remove('bg-[#faa337]', 'text-white');
          b.classList.add('border', 'text-[#7a6651]');
          b.classList.replace('border-[#faa337]', 'border-[#e0b36a]');
        });
        
        btn.classList.add('bg-[#faa337]', 'text-white');
        btn.classList.remove('border-[#e0b36a]', 'text-[#7a6651]');
        
        const category = btn.getAttribute('data-category');
        try {
          const response = await fetch(`/products/filter?category=${category}`);
          const data = await response.json();
          
          let html = '';
          data.products.forEach(product => {
            const discountBadge = product.has_active_discount 
              ? `<span class="text-xs font-semibold text-green-600 bg-green-100 px-1 rounded">
                   -${product.persentase_diskon}%
                 </span>`
              : '';
            
            const priceDisplay = product.has_active_discount
              ? `<div class="flex items-center gap-2 mb-2">
                   <span class="font-bold text-[#faa337] text-lg">
                     Rp${product.harga_jual_after_discount.toLocaleString('id-ID')}
                   </span>
                   <span class="text-sm line-through text-[#c9bba3]">
                     Rp${product.harga_jual.toLocaleString('id-ID')}
                   </span>
                   ${discountBadge}
                 </div>`
              : `<span class="font-bold text-[#faa337] text-lg mb-2">
                   Rp${product.harga_jual.toLocaleString('id-ID')}
                 </span>`;
            
            html += `
              <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition transform hover:-translate-y-1 duration-300 cursor-pointer border border-[#ffe8cc] flex flex-col h-full">
                ${product.stok <= 0 
                  ? `<span class="absolute top-2 left-2 bg-gray-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                       SOLD OUT
                     </span>`
                  : product.is_unggulan
                    ? `<span class="absolute top-2 left-2 bg-[#faa337] text-white text-xs font-bold px-2 py-1 rounded-full">
                         FEATURED
                       </span>`
                    : ''
                }
                ${product.has_active_discount
                  ? `<span class="absolute top-2 right-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                       DISKON ${product.persentase_diskon}%
                     </span>`
                  : ''
                }
                <a href="/products/${product.slug}" class="flex-grow">
                  <img src="${product.gambar.length > 0 ? product.gambar[0].url_gambar : 'https://placehold.co/300x300?text=No+Image'}" 
                       alt="${product.gambar.length > 0 ? product.gambar[0].alt_text : product.nama}" 
                       class="rounded-t-lg w-full object-cover h-64" loading="lazy" />
                </a>
                <div class="p-4 flex flex-col flex-grow">
                  <div class="flex-grow">
                    <h3 class="font-semibold text-lg mb-2">${product.nama}</h3>
                    <p class="text-sm text-[#7a6651] mb-4">${product.tipe.charAt(0).toUpperCase() + product.tipe.slice(1)} • ${product.kategori.nama}</p>
                    
                    <div>
                      ${priceDisplay}
                      ${product.stok > 0 
                        ? `<span class="text-sm text-green-600 mb-3">In Stock: ${product.stok}</span>` 
                        : `<span class="text-sm text-red-600 mb-3">Out of Stock</span>`
                      }
                    </div>
                  </div>
                  
                  <a href="/products/${product.slug}" class="mt-4 w-full text-center border border-[#faa337] text-[#faa337] font-semibold rounded-md px-4 py-2 hover:bg-[#faa337] hover:text-white transition duration-300">
                    View Details
                  </a>
                </div>
              </div>
            `;
          });
          
          document.getElementById('productsGrid').innerHTML = html;
        } catch (error) {
          console.error('Error:', error);
        }
      });
    });

    // Filter sortir (dari versi baru)
    document.querySelectorAll('.sort-btn').forEach(btn => {
      btn.addEventListener('click', async () => {
        // Update active button styling
        document.querySelectorAll('.sort-btn').forEach(b => {
          b.classList.remove('bg-[#faa337]', 'text-white');
          b.classList.add('border', 'text-[#7a6651]');
          b.classList.replace('border-[#faa337]', 'border-[#e0b36a]');
        });
        
        btn.classList.add('bg-[#faa337]', 'text-white');
        btn.classList.remove('border-[#e0b36a]', 'text-[#7a6651]');
        
        const sort = btn.getAttribute('data-sort');
        const currentCategory = document.querySelector('.category-btn.bg-[#faa337]')?.getAttribute('data-category') || 'all';
        
        try {
          const response = await fetch(`/products/filter?category=${currentCategory}&sort=${sort}`);
          const data = await response.json();
          
          let html = '';
          data.products.forEach(product => {
            const discountBadge = product.has_active_discount 
              ? `<span class="text-xs font-semibold text-green-600 bg-green-100 px-1 rounded">
                   -${product.persentase_diskon}%
                 </span>`
              : '';
            
            const priceDisplay = product.has_active_discount
              ? `<div class="flex items-center gap-2 mb-2">
                   <span class="font-bold text-[#faa337] text-lg">
                     Rp${product.harga_jual_after_discount.toLocaleString('id-ID')}
                   </span>
                   <span class="text-sm line-through text-[#c9bba3]">
                     Rp${product.harga_jual.toLocaleString('id-ID')}
                   </span>
                   ${discountBadge}
                 </div>`
              : `<span class="font-bold text-[#faa337] text-lg mb-2">
                   Rp${product.harga_jual.toLocaleString('id-ID')}
                 </span>`;
            
            html += `
              <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition transform hover:-translate-y-1 duration-300 cursor-pointer border border-[#ffe8cc] flex flex-col h-full">
                ${product.stok <= 0 
                  ? `<span class="absolute top-2 left-2 bg-gray-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                       SOLD OUT
                     </span>`
                  : product.is_unggulan
                    ? `<span class="absolute top-2 left-2 bg-[#faa337] text-white text-xs font-bold px-2 py-1 rounded-full">
                         FEATURED
                       </span>`
                    : ''
                }
                ${product.has_active_discount
                  ? `<span class="absolute top-2 right-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                       DISKON ${product.persentase_diskon}%
                     </span>`
                  : ''
                }
                <a href="/products/${product.slug}" class="flex-grow">
                  <img src="${product.gambar.length > 0 ? product.gambar[0].url_gambar : 'https://placehold.co/300x300?text=No+Image'}" 
                       alt="${product.gambar.length > 0 ? product.gambar[0].alt_text : product.nama}" 
                       class="rounded-t-lg w-full object-cover h-64" loading="lazy" />
                </a>
                <div class="p-4 flex flex-col flex-grow">
                  <div class="flex-grow">
                    <h3 class="font-semibold text-lg mb-2">${product.nama}</h3>
                    <p class="text-sm text-[#7a6651] mb-4">${product.tipe.charAt(0).toUpperCase() + product.tipe.slice(1)} • ${product.kategori.nama}</p>
                    
                    <div>
                      ${priceDisplay}
                      ${product.stok > 0 
                        ? `<span class="text-sm text-green-600 mb-3">In Stock: ${product.stok}</span>` 
                        : `<span class="text-sm text-red-600 mb-3">Out of Stock</span>`
                      }
                    </div>
                  </div>
                  
                  <a href="/products/${product.slug}" class="mt-4 w-full text-center border border-[#faa337] text-[#faa337] font-semibold rounded-md px-4 py-2 hover:bg-[#faa337] hover:text-white transition duration-300">
                    View Details
                  </a>
                </div>
              </div>
            `;
          });
          
          document.getElementById('productsGrid').innerHTML = html;
        } catch (error) {
          console.error('Error:', error);
        }
      });
    });
  </script>
@endsection