@extends('tokoonline.template')
@section('konten')

<main class="max-w-7xl mx-auto px-6 py-12 text-[#5a4a42]">
  <h1 class="text-4xl font-extrabold mb-8 text-center">Keranjang Belanja</h1>
  
  @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 flex items-center">
      <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
      </svg>
      {{ session('success') }}
    </div>
  @endif

  @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 flex items-center">
      <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
      </svg>
      {{ session('error') }}
    </div>
  @endif

  @if($keranjang->isEmpty())
    <div class="text-center py-12">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-[#a89f91]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
      </svg>
      <h2 class="text-xl font-medium text-[#7a6651] mt-4">Keranjang belanja Anda kosong</h2>
      <a href="{{ route('tokoonline.produk') }}" class="mt-6 inline-block bg-[#faa337] text-white px-6 py-3 rounded-full font-semibold hover:bg-[#e6952e] transition">
        Lanjutkan Belanja
      </a>
    </div>
  @else
    <div class="bg-white rounded-lg shadow-md border border-[#ffe8cc] overflow-hidden">
      <div class="grid grid-cols-12 bg-[#f9f6f2] border-b border-[#e0b36a] p-4 font-semibold text-[#7a6651]">
        <div class="col-span-5">Produk</div>
        <div class="col-span-2">Harga</div>
        <div class="col-span-2">Jumlah</div>
        <div class="col-span-2 text-right">Subtotal</div>
        <div class="col-span-1 text-center">Aksi</div>
      </div>
      
      @foreach($keranjang as $item)
        <div class="grid grid-cols-12 items-center border-b border-[#e0b36a] p-4 hover:bg-[#fff8e8] transition">
          <div class="col-span-5 flex items-center space-x-4">
            <img src="{{ asset('storage/' . $item->gambar_produk) ?? $item->gambar_produk ?? 'https://placehold.co/100x100?text=No+Image' }}" 
                 alt="{{ $item->nama_produk }}" 
                 class="w-16 h-16 object-cover rounded-lg border border-[#e0b36a]" />
            <span class="text-[#5a4a42]">{{ $item->nama_produk }}</span>
          </div>
          
          <div class="col-span-2 text-[#5a4a42]">
            @if($item->hasDiscount())
              <div class="flex flex-col">
                <span class="font-semibold text-[#faa337]">{{ $item->formatted_discount_price }}</span>
                <span class="text-sm line-through text-[#a89f91]">{{ $item->formatted_price }}</span>
              </div>
            @else
              <span class="font-semibold">{{ $item->formatted_price }}</span>
            @endif
          </div>
          
          <div class="col-span-2">
            <form action="{{ route('keranjang.update', $item->id) }}" method="POST" class="update-form">
              @csrf
              @method('PUT')
              <div class="flex items-center space-x-2">
                <button type="button" class="decrease-btn px-3 py-1 bg-[#faa337] text-white rounded-full hover:bg-[#e6952e] transition">-</button>
                <input type="number" name="quantity" value="{{ $item->jumlah }}" min="1" max="{{ $item->produk->stok }}" 
                       class="quantity-input w-12 text-center border border-[#e0b36a] rounded-lg py-1 focus:ring-2 focus:ring-[#faa337] focus:border-transparent" />
                <button type="button" class="increase-btn px-3 py-1 bg-[#faa337] text-white rounded-full hover:bg-[#e6952e] transition">+</button>
              </div>
            </form>
          </div>
          
          <div class="col-span-2 font-semibold text-right text-[#5a4a42]">
            {{ $item->formatted_subtotal }}
          </div>
          
          <div class="col-span-1 text-center">
            <form action="{{ route('keranjang.hapus', $item->id) }}" method="POST" class="delete-form">
              @csrf
              @method('DELETE')
              <button type="submit" class="text-[#a89f91] hover:text-[#faa337] transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
              </button>
            </form>
          </div>
        </div>
      @endforeach
      
      <div class="bg-[#f9f6f2] p-4 border-b border-[#e0b36a]">
        <div class="flex justify-end items-center">
          <span class="text-[#7a6651] font-semibold mr-4">Total Belanja:</span>
          <span id="cartTotal" class="text-xl font-bold text-[#faa337]">Rp{{ number_format($total, 0, ',', '.') }}</span>
        </div>
      </div>
      
      <div class="p-4 flex justify-end">
        <a href="{{ route('checkout.index') }}" class="bg-[#faa337] text-white font-semibold rounded-full px-8 py-3 shadow-md hover:bg-[#e6952e] transition">
          Checkout
        </a>
      </div>
    </div>
    
    <div class="text-center py-12">
      <a href="{{ route('tokoonline.produk') }}" class="inline-block border border-[#faa337] text-[#faa337] font-semibold rounded-full px-8 py-3 hover:bg-[#faa337] hover:text-white transition">
        Lanjutkan Belanja
      </a>
    </div>
  @endif
</main>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Update quantity
    document.querySelectorAll('.increase-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        const input = this.parentElement.querySelector('.quantity-input');
        const max = parseInt(input.getAttribute('max'));
        const current = parseInt(input.value);
        
        if (current < max) {
          input.value = current + 1;
          this.closest('.update-form').submit();
        }
      });
    });

    document.querySelectorAll('.decrease-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        const input = this.parentElement.querySelector('.quantity-input');
        if (parseInt(input.value) > 1) {
          input.value = parseInt(input.value) - 1;
          this.closest('.update-form').submit();
        }
      });
    });

    document.querySelectorAll('.quantity-input').forEach(input => {
      input.addEventListener('change', function() {
        const max = parseInt(this.getAttribute('max'));
        const value = parseInt(this.value);
        
        if (value < 1) {
          this.value = 1;
        } else if (value > max) {
          this.value = max;
        }
        
        this.closest('.update-form').submit();
      });
    });

    // Confirm before delete
    document.querySelectorAll('.delete-form').forEach(form => {
      form.addEventListener('submit', function(e) {
        if (!confirm('Apakah Anda yakin ingin menghapus produk ini dari keranjang?')) {
          e.preventDefault();
        }
      });
    });
  });
</script>
@endsection