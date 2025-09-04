@extends('tokoonline.template')
@section('konten')

<main class="max-w-7xl mx-auto px-6 py-12 text-[#5a4a42]">
  <h1 class="text-4xl font-extrabold mb-8 text-center">Checkout</h1>
  
  @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center">
      <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
      </svg>
      {{ session('error') }}
    </div>
  @endif

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Left Column - Product Details -->
    <div class="lg:col-span-2">
      <div class="bg-white rounded-lg shadow-md border border-[#ffe8cc] p-6 mb-6">
        <h2 class="text-xl font-semibold text-[#7a6651] mb-4">Produk Dipesan</h2>
        
        @foreach($keranjangItems as $item)
        <div class="flex items-center justify-between py-4 border-b border-[#e0b36a]">
          <div class="flex items-center space-x-4">
            <img src="{{ asset('storage/' . $item->gambar_produk) ?? $item->gambar_produk ?? 'https://placehold.co/100x100?text=Produk' }}" 
                 alt="{{ $item->nama_produk }}" 
                 class="w-16 h-16 object-cover rounded-lg border border-[#e0b36a]">
            <div>
              <h3 class="font-medium text-[#5a4a42]">{{ $item->nama_produk }}</h3>
              <p class="text-sm text-[#a89f91]">{{ $item->jumlah }} x Rp{{ number_format($item->harga_diskon ?? $item->harga_produk, 0, ',', '.') }}</p>
            </div>
          </div>
          <span class="font-semibold text-[#5a4a42]">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
        </div>
        @endforeach
        
        <!-- Order Summary -->
        <div class="pt-4 space-y-2">
          <div class="flex justify-between">
            <span class="text-[#5a4a42]">Subtotal</span>
            <span class="text-[#5a4a42]">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-[#5a4a42]">Ongkos Kirim</span>
            <span id="ongkirText" class="text-[#5a4a42]">Rp{{ number_format($ongkir, 0, ',', '.') }}</span>
          </div>
          <div class="flex justify-between pt-2 border-t border-[#e0b36a]">
            <span class="text-lg font-bold text-[#faa337]">Total Pembayaran</span>
            <span id="totalText" class="text-lg font-bold text-[#faa337]">Rp{{ number_format($total, 0, ',', '.') }}</span>
          </div>
        </div>
      </div>
      
      <!-- Shipping Information Form -->
      <div class="bg-white rounded-lg shadow-md border border-[#ffe8cc] p-6">
        <h2 class="text-xl font-semibold text-[#7a6651] mb-4">Informasi Pengiriman</h2>
        <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
          @csrf
          
          <input type="hidden" name="subtotal" value="{{ $subtotal }}">
          <input type="hidden" name="ongkir" id="ongkirValue" value="{{ $ongkir }}">
          <input type="hidden" name="total" id="totalValue" value="{{ $total }}">
          
          @foreach($keranjangItems as $item)
            <input type="hidden" name="produk_ids[]" value="{{ $item->id_produk }}">
            <input type="hidden" name="jumlahs[]" value="{{ $item->jumlah }}">
            <input type="hidden" name="subtotals[]" value="{{ $item->subtotal }}">
          @endforeach
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-[#7a6651] mb-2 font-medium">Nama Lengkap</label>
              <input type="text" name="nama" value="{{ old('nama', $pelanggan->pengguna->nama ?? Auth::user()->name) }}" 
                class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#faa337] focus:border-transparent" required>
              @error('nama')
                <span class="text-red-500 text-sm">{{ $message }}</span>
              @enderror
            </div>
            <div>
              <label class="block text-[#7a6651] mb-2 font-medium">Nomor Telepon</label>
              <input type="tel" name="telepon" value="{{ old('telepon', $pelanggan->telepon ?? '') }}" 
                class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#faa337] focus:border-transparent" required>
              @error('telepon')
                <span class="text-red-500 text-sm">{{ $message }}</span>
              @enderror
            </div>
          </div>
          
          <div class="mt-4">
            <label class="block text-[#7a6651] mb-2 font-medium">Alamat Lengkap</label>
            <textarea name="alamat" class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#faa337] focus:border-transparent" required>{{ old('alamat', $pelanggan->alamat ?? '') }}</textarea>
            @error('alamat')
              <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
          </div>
          
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
            <div>
              <label class="block text-[#7a6651] mb-2 font-medium">Kota/Kabupaten</label>
              <input type="text" name="kota" value="{{ old('kota', $pelanggan->kota ?? '') }}" 
                class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#faa337] focus:border-transparent" required>
              @error('kota')
                <span class="text-red-500 text-sm">{{ $message }}</span>
              @enderror
            </div>
            <div>
              <label class="block text-[#7a6651] mb-2 font-medium">Provinsi</label>
              <input type="text" name="provinsi" value="{{ old('provinsi', $pelanggan->provinsi ?? '') }}" 
                class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#faa337] focus:border-transparent" required>
              @error('provinsi')
                <span class="text-red-500 text-sm">{{ $message }}</span>
              @enderror
            </div>
            <div>
              <label class="block text-[#7a6651] mb-2 font-medium">Kode Pos</label>
              <input type="text" name="kode_pos" value="{{ old('kode_pos', $pelanggan->kode_pos ?? '') }}" 
                class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#faa337] focus:border-transparent" required>
              @error('kode_pos')
                <span class="text-red-500 text-sm">{{ $message }}</span>
              @enderror
            </div>
          </div>
          
          <!-- Shipping Options -->
          <div class="mt-6">
            <label class="block text-[#7a6651] mb-2 font-medium">Jasa Pengiriman</label>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
              <div class="flex items-center">
                <input type="radio" id="jne" name="ekspedisi" value="jne" class="hidden" checked>
                <label for="jne" class="ekspedisi-option cursor-pointer border border-[#e0b36a] rounded-lg p-3 w-full text-center hover:border-[#faa337] hover:bg-[#fff8e8] transition">
                  <img src="https://via.placeholder.com/60x30?text=JNE" alt="JNE" class="h-6 mx-auto mb-1">
                </label>
              </div>
              <div class="flex items-center">
                <input type="radio" id="jnt" name="ekspedisi" value="jnt" class="hidden">
                <label for="jnt" class="ekspedisi-option cursor-pointer border border-[#e0b36a] rounded-lg p-3 w-full text-center hover:border-[#faa337] hover:bg-[#fff8e8] transition">
                  <img src="https://via.placeholder.com/60x30?text=J&T" alt="J&T" class="h-6 mx-auto mb-1">
                </label>
              </div>
            </div>
            @error('ekspedisi')
              <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
          </div>
          
          <!-- Service Options -->
          <div class="mt-6">
            <label class="block text-[#7a6651] mb-2 font-medium">Jenis Layanan</label>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3" id="layananContainer">
              <div class="flex items-center">
                <input type="radio" id="reguler" name="layanan" value="reguler" class="hidden" checked>
                <label for="reguler" class="layanan-option cursor-pointer border border-[#e0b36a] rounded-lg p-3 w-full hover:border-[#faa337] hover:bg-[#fff8e8] transition">
                  <div class="flex justify-between items-center">
                    <span class="text-sm text-[#5a4a42]">Reguler</span>
                    <span class="text-sm font-medium text-[#faa337]">Rp10,000</span>
                  </div>
                </label>
              </div>
            </div>
            @error('layanan')
              <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
          </div>
          
          <div class="mt-6">
            <label class="block text-[#7a6651] mb-2 font-medium">Email</label>
            <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" 
              class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg bg-[#f9f6f2] cursor-not-allowed" required readonly>
          </div>
          
          <div class="mt-6">
            <label class="block text-[#7a6651] mb-2 font-medium">Catatan (Opsional)</label>
            <textarea name="catatan" class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#faa337] focus:border-transparent">{{ old('catatan') }}</textarea>
          </div>
      </div>
    </div>
    
    <!-- Right Column - Payment Summary -->
    <div class="lg:col-span-1">
      <div class="bg-white rounded-lg shadow-md border border-[#ffe8cc] p-6 sticky top-6">
        <h2 class="text-xl font-semibold text-[#7a6651] mb-4">Ringkasan Pembayaran</h2>
        
        <div class="space-y-3 mb-4">
          <div class="flex justify-between">
            <span class="text-[#5a4a42]">Subtotal</span>
            <span class="text-[#5a4a42]">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-[#5a4a42]">Ongkos Kirim</span>
            <span id="ongkirSummary" class="text-[#5a4a42]">Rp{{ number_format($ongkir, 0, ',', '.') }}</span>
          </div>
          <div class="flex justify-between pt-2 border-t border-[#e0b36a]">
            <span class="text-lg font-bold text-[#faa337]">Total</span>
            <span id="totalSummary" class="text-lg font-bold text-[#faa337]">Rp{{ number_format($total, 0, ',', '.') }}</span>
          </div>
        </div>
        
        <!-- Payment Methods -->
        <div class="mt-6">
          <h3 class="font-semibold text-[#7a6651] mb-3">Metode Pembayaran</h3>
          
          <div class="space-y-3">
            <div class="flex items-center space-x-3">
              <input type="radio" id="bankTransfer" name="metode_pembayaran" value="transfer_bank" checked 
                     class="text-[#faa337] focus:ring-[#faa337] border-[#e0b36a]">
              <label for="bankTransfer" class="text-[#5a4a42]">Transfer Bank</label>
            </div>
            <div class="flex items-center space-x-3">
              <input type="radio" id="eWallet" name="metode_pembayaran" value="e_wallet" 
                     class="text-[#faa337] focus:ring-[#faa337] border-[#e0b36a]">
              <label for="eWallet" class="text-[#5a4a42]">E-Wallet</label>
            </div>
            <div class="flex items-center space-x-3">
              <input type="radio" id="cod" name="metode_pembayaran" value="cod" 
                     class="text-[#faa337] focus:ring-[#faa337] border-[#e0b36a]">
              <label for="cod" class="text-[#5a4a42]">Bayar di Tempat (COD)</label>
            </div>
          </div>
          @error('metode_pembayaran')
            <span class="text-red-500 text-sm">{{ $message }}</span>
          @enderror
        </div>
        
        <!-- Checkout Button -->
        <button type="submit" id="checkoutButton" 
                class="w-full bg-[#faa337] text-white font-semibold rounded-full px-6 py-3 mt-6 hover:bg-[#e6952e] transition">
          Lanjutkan Pembayaran
        </button>
        </form>
        
        <p class="text-xs text-[#a89f91] mt-4">
          Dengan melanjutkan, Anda menyetujui Syarat & Ketentuan dan Kebijakan Privasi kami.
        </p>
      </div>
    </div>
  </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Style for selected expedition
  document.querySelectorAll('.ekspedisi-option').forEach(option => {
    option.addEventListener('click', function() {
      document.querySelectorAll('.ekspedisi-option').forEach(opt => {
        opt.classList.remove('border-[#faa337]', 'bg-[#fff8e8]');
      });
      this.classList.add('border-[#faa337]', 'bg-[#fff8e8]');
      
      // Get selected expedition
      const ekspedisi = this.previousElementSibling.value;
      
      // Simulate AJAX call to get shipping options
      const layananOptions = getLayananOptions(ekspedisi);
      
      // Update layanan options
      document.getElementById('layananContainer').innerHTML = layananOptions;
      
      // Select first option by default
      document.querySelector('#layananContainer .layanan-option').click();
    });
  });
  
  // Style for selected layanan
  document.addEventListener('click', function(e) {
    if (e.target.closest('.layanan-option')) {
      const option = e.target.closest('.layanan-option');
      document.querySelectorAll('.layanan-option').forEach(opt => {
        opt.classList.remove('border-[#faa337]', 'bg-[#fff8e8]');
      });
      option.classList.add('border-[#faa337]', 'bg-[#fff8e8]');
      
      // Get shipping cost from the selected option
      const ongkirText = option.querySelector('span:last-child').textContent;
      const ongkir = parseInt(ongkirText.replace('Rp', '').replace(/\./g, ''));
      
      // Update shipping cost and total
      updateShippingCost(ongkir);
    }
  });
  
  // Form submission
  const checkoutForm = document.getElementById('checkoutForm');
  if (checkoutForm) {
    checkoutForm.addEventListener('submit', function(e) {
      const button = document.getElementById('checkoutButton');
      button.disabled = true;
      button.innerHTML = 'Memproses...';
      button.classList.add('cursor-not-allowed', 'opacity-75');
    });
  }
  
  // Initialize first expedition as selected
  document.querySelector('.ekspedisi-option').click();
  
  // Function to simulate getting shipping options (replace with actual AJAX call)
  function getLayananOptions(ekspedisi) {
    let options = '';
    let layananList = [];
    
    // Define different services for different couriers
    if (ekspedisi === 'jne') {
      layananList = [
        { name: 'REG', label: 'Reguler', price: 10000 },
        { name: 'OKE', label: 'Ekonomi', price: 7000 },
        { name: 'YES', label: 'Express', price: 20000 }
      ];
    } else if (ekspedisi === 'tiki') {
      layananList = [
        { name: 'REG', label: 'Reguler', price: 12000 },
        { name: 'ECO', label: 'Ekonomi', price: 8000 },
        { name: 'ONS', label: 'Express', price: 25000 }
      ];
    } else if (ekspedisi === 'pos') {
      layananList = [
        { name: 'Paket Kilat Khusus', label: 'Kilat Khusus', price: 15000 },
        { name: 'Paketpos Reguler', label: 'Reguler', price: 9000 }
      ];
    } else if (ekspedisi === 'jnt') {
      layananList = [
        { name: 'EZ', label: 'Reguler', price: 11000 },
        { name: 'Express', label: 'Express', price: 22000 }
      ];
    }
    
    // Generate HTML for each service option
    layananList.forEach((layanan, index) => {
      const checked = index === 0 ? 'checked' : '';
      options += `
        <div class="flex items-center">
          <input type="radio" id="${layanan.name}" name="layanan" value="${layanan.name}" class="hidden" ${checked}>
          <label for="${layanan.name}" class="layanan-option cursor-pointer border border-[#e0b36a] rounded-lg p-3 w-full hover:border-[#faa337] hover:bg-[#fff8e8] transition">
            <div class="flex justify-between items-center">
              <span class="text-sm text-[#5a4a42]">${layanan.label}</span>
              <span class="text-sm font-medium text-[#faa337]">Rp${layanan.price.toLocaleString('id-ID')}</span>
            </div>
          </label>
        </div>
      `;
    });
    
    return options;
  }
  
  // Function to update shipping cost and total
  function updateShippingCost(ongkir) {
    const subtotal = parseFloat("{{ $subtotal }}");
    const total = subtotal + ongkir;
    
    // Update hidden inputs
    document.getElementById('ongkirValue').value = ongkir;
    document.getElementById('totalValue').value = total;
    
    // Update displayed values
    document.querySelectorAll('#ongkirText, #ongkirSummary').forEach(el => {
      el.textContent = 'Rp' + ongkir.toLocaleString('id-ID');
    });
    document.querySelectorAll('#totalText, #totalSummary').forEach(el => {
      el.textContent = 'Rp' + total.toLocaleString('id-ID');
    });
  }
});
</script>

@endsection