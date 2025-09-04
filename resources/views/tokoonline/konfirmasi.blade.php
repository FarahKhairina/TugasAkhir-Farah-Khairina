@extends('tokoonline.template')
@section('konten')

<main class="max-w-7xl mx-auto px-6 py-12 text-[#5a4a42]">
  <!-- Notifikasi Sukses -->
  @if(session('success'))
  <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
    <span class="block sm:inline">{{ session('success') }}</span>
  </div>
  @endif

  <div class="text-center mb-8">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-green-500 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
    </svg>
    <h1 class="text-3xl font-extrabold text-[#7a6651] mb-2">Pesanan Berhasil Dibuat!</h1>
    <p class="text-[#7a6651]">Kode pesanan Anda: <span class="font-semibold text-[#faa337]">{{ $pesanan->kode_pesanan }}</span></p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Bagian Kiri - Detail Pesanan -->
    <div class="lg:col-span-2 space-y-6">
      <!-- Box Detail Pesanan -->
      <div class="bg-white rounded-lg shadow-md border border-[#e3dcd3] p-6">
        <h2 class="text-xl font-semibold text-[#7a6651] mb-4 border-b border-[#e3dcd3] pb-2">Detail Pesanan</h2>

        <div class="space-y-4">
          <div class="flex justify-between">
            <span class="text-[#7a6651]">Tanggal Pesanan</span>
            <span class="font-medium">{{ $pesanan->created_at->format('d M Y H:i') }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-[#7a6651]">Status Pesanan</span>
            <span class="font-semibold capitalize">
              @if($pesanan->status == 'menunggu_pembayaran')
                <span class="text-yellow-600">Menunggu Pembayaran</span>
              @elseif($pesanan->status == 'pending')
                <span class="text-blue-600">Menunggu Verifikasi</span>
              @elseif($pesanan->status == 'diproses')
                <span class="text-blue-600">Diproses</span>
              @elseif($pesanan->status == 'dikirim')
                <span class="text-purple-600">Dikirim</span>
              @elseif($pesanan->status == 'selesai')
                <span class="text-green-600">Selesai</span>
              @elseif($pesanan->status == 'dibatalkan')
                <span class="text-red-600">Dibatalkan</span>
              @endif
            </span>
          </div>
          <div class="flex justify-between">
            <span class="text-[#7a6651]">Metode Pembayaran</span>
            <span class="font-medium capitalize">
              @if($pesanan->metode_pembayaran == 'transfer_bank')
                Transfer Bank
              @elseif($pesanan->metode_pembayaran == 'e_wallet')
                E-Wallet
              @elseif($pesanan->metode_pembayaran == 'cod')
                Bayar di Tempat (COD)
              @endif
            </span>
          </div>
        </div>

        <!-- Produk Dipesan -->
        <h3 class="text-lg font-semibold text-[#7a6651] mt-6 mb-3 border-b border-[#e3dcd3] pb-2">Produk Dipesan</h3>
        @foreach($pesanan->itemPesanan as $item)
        <div class="flex items-center justify-between py-4 border-b border-[#e3dcd3]">
          <div class="flex items-center space-x-4">
            <img src="{{ asset('storage/' . $item->gambar->url_gambar) ?? $item->produk->gambar->url_gambar ?? 'https://placehold.co/100x100?text=Produk' }}"
                 alt="{{ $item->nama_produk }}" 
                 class="w-16 h-16 object-cover rounded border border-[#e3dcd3]">
            <div>
              <h3 class="font-medium text-[#5a4a42]">{{ $item->nama_produk }}</h3>
              <p class="text-sm text-[#7a6651]">{{ $item->jumlah }} x Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}</p>
            </div>
          </div>
          <span class="font-semibold text-[#5a4a42]">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
        </div>
        @endforeach

        <!-- Ringkasan Pembayaran -->
        <div class="pt-4 space-y-2">
          <div class="flex justify-between py-2">
            <span class="text-[#7a6651]">Subtotal</span>
            <span class="text-[#5a4a42]">Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
          </div>
          <div class="flex justify-between py-2">
            <span class="text-[#7a6651]">Ongkos Kirim</span>
            <span class="text-[#5a4a42]">Rp{{ number_format($pesanan->ongkos_kirim, 0, ',', '.') }}</span>
          </div>
          <div class="flex justify-between py-2 font-bold text-lg text-[#faa337] border-t border-[#e3dcd3] pt-3 mt-2">
            <span>Total Pembayaran</span>
            <span>Rp{{ number_format($pesanan->total_akhir, 0, ',', '.') }}</span>
          </div>
        </div>
      </div>

      <!-- Informasi Pengiriman -->
      <div class="bg-white rounded-lg shadow-md border border-[#e3dcd3] p-6">
        <h2 class="text-xl font-semibold text-[#7a6651] mb-4 border-b border-[#e3dcd3] pb-2">Informasi Pengiriman</h2>

        <div class="space-y-3">
          <div>
            <span class="text-[#7a6651]">Nama Penerima:</span>
            <span class="ml-2 font-medium text-[#5a4a42]">{{ old('nama', $pesanan->pengguna->nama ?? Auth::user()->nama) }}</span>
          </div>
          <div>
            <span class="text-[#7a6651]">Alamat:</span>
            <span class="ml-2 font-medium text-[#5a4a42]">{{ $pesanan->alamat_pengiriman }}</span>
          </div>
          <div>
            <span class="text-[#7a6651]">Kota/Kabupaten:</span>
            <span class="ml-2 font-medium text-[#5a4a42]">{{ $pesanan->detilpengguna->kota ?? '-'}}</span>
          </div>
          <div>
            <span class="text-[#7a6651]">Provinsi:</span>
            <span class="ml-2 font-medium text-[#5a4a42]">{{ $pesanan->detilpengguna->provinsi ?? '-' }}</span>
          </div>
          <div>
            <span class="text-[#7a6651]">Kode Pos:</span>
            <span class="ml-2 font-medium text-[#5a4a42]">{{ $pesanan->detilpengguna->kode_pos ?? '-' }}</span>
          </div>
          <div>
            <span class="text-[#7a6651]">Telepon:</span>
            <span class="ml-2 font-medium text-[#5a4a42]">{{ old('telepon', $pesanan->detilpengguna->telepon ?? '') }}</span>
          </div>
          @if($pesanan->catatan)
          <div>
            <span class="text-[#7a6651]">Catatan:</span>
            <span class="ml-2 font-medium text-[#5a4a42]">{{ $pesanan->catatan }}</span>
          </div>
          @endif
        </div>
      </div>
    </div>

    <!-- Bagian Kanan - Instruksi Pembayaran -->
    <div class="lg:col-span-1 space-y-6">
      @if($pesanan->pembayaran)
      <!-- Status Pembayaran -->
      <div class="bg-white rounded-lg shadow-md border border-[#e3dcd3] p-6 sticky top-6">
        <h2 class="text-xl font-semibold text-[#7a6651] mb-4 border-b border-[#e3dcd3] pb-2">Status Pembayaran</h2>
        
        <div class="space-y-4">
          <div class="flex justify-between">
            <span class="text-[#7a6651]">Status Pembayaran</span>
            <span class="font-semibold capitalize">
              @if($pesanan->pembayaran->status == 'pending')
                <span class="text-yellow-600">Menunggu Verifikasi</span>
              @elseif($pesanan->pembayaran->status == 'diterima')
                <span class="text-green-600">Diterima</span>
              @elseif($pesanan->pembayaran->status == 'ditolak')
                <span class="text-red-600">Ditolak</span>
              @endif
            </span>
          </div>
          
          <div class="flex justify-between">
            <span class="text-[#7a6651]">Kode Pembayaran</span>
            <span class="font-medium">{{ $pesanan->pembayaran->kode_pembayaran }}</span>
          </div>
          
          <div class="flex justify-between">
            <span class="text-[#7a6651]">Tanggal Pembayaran</span>
            <span class="font-medium">{{ $pesanan->pembayaran->created_at->format('d M Y H:i') }}</span>
          </div>
          
          <div class="mt-4">
            <h3 class="font-semibold text-[#7a6651] mb-2">Bukti Pembayaran</h3>
            @if($pesanan->metode_pembayaran == 'cod')
                Bayar di Tempat (COD)
              @elseif($pesanan->metode_pembayaran <> 'cod')
            <img src="{{ asset('storage/' . $pesanan->pembayaran->bukti_pembayaran) }}" 
                 alt="Bukti Pembayaran" 
                 class="max-w-full h-auto max-h-60 rounded border border-[#e3dcd3]">
            @endif
          </div>
        </div>
      </div>
      @else
      <!-- Instruksi Pembayaran -->
      <div class="bg-white rounded-lg shadow-md border border-[#e3dcd3] p-6 sticky top-6">
        <h2 class="text-xl font-semibold text-[#7a6651] mb-4 border-b border-[#e3dcd3] pb-2">Instruksi Pembayaran</h2>

        @if($pesanan->metode_pembayaran == 'transfer_bank')
        <div class="space-y-4">
          <div class="bg-[#f8f5f0] p-4 rounded-lg border border-[#e3dcd3]">
            <h3 class="font-semibold text-[#7a6651] mb-2">Transfer Bank</h3>
            <p class="text-sm text-[#7a6651] mb-3">Silakan transfer ke rekening berikut:</p>

            <div class="space-y-3">
              <div class="flex justify-between">
                <span class="text-[#7a6651]">Bank</span>
                <span class="font-medium">BCA</span>
              </div>
              <div class="flex justify-between">
                <span class="text-[#7a6651]">Nomor Rekening</span>
                <span class="font-medium">6465021717</span>
              </div>
              <div class="flex justify-between">
                <span class="text-[#7a6651]">Atas Nama</span>
                <span class="font-medium">Kurniawan</span>
              </div>
              <div class="flex justify-between">
                <span class="text-[#7a6651]">Jumlah Transfer</span>
                <span class="font-semibold text-[#faa337]">Rp{{ number_format($pesanan->total_akhir, 0, ',', '.') }}</span>
              </div>
            </div>
          </div>

          <p class="text-sm text-[#7a6651]">Pesanan akan diproses setelah pembayaran diterima. Batas waktu pembayaran adalah <span class="font-semibold">24 jam</span> sejak pemesanan.</p>

          <!-- Form Upload Bukti Pembayaran -->
          <div class="mt-4">
            <form action="{{ route('pembayaran.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
              @csrf
              <input type="hidden" name="kode_pesanan" value="{{ $pesanan->kode_pesanan }}">
              
              <!-- Preview Image Container -->
              <div id="image-preview-container" class="hidden">
                <div class="relative bg-[#f8f5f0] rounded-lg p-4 mb-4 border border-[#e3dcd3]">
                  <img id="preview-image" src="#" alt="Preview Bukti Pembayaran" class="max-w-full h-auto mx-auto max-h-60 object-contain">
                  <button type="button" id="remove-image" class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                      <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                  </button>
                </div>
                <div id="file-info" class="text-sm text-[#7a6651] text-center mb-2"></div>
              </div>
              
              <!-- Upload Area -->
              <div id="upload-area" class="border-2 border-dashed border-[#e3dcd3] rounded-lg p-6 text-center cursor-pointer hover:border-[#faa337] transition bg-[#f8f5f0]">
                <div class="flex flex-col items-center justify-center space-y-2">
                  <svg class="h-12 w-12 text-[#c9bba3]" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                  <div class="flex text-sm text-[#7a6651]">
                    <label class="relative cursor-pointer rounded-md font-medium text-[#faa337] hover:text-[#e07e22] focus-within:outline-none">
                      <span>Pilih file</span>
                      <input id="bukti_pembayaran" name="bukti_pembayaran" type="file" class="sr-only" accept=".png,.jpg,.jpeg,.pdf" required>
                    </label>
                    <p class="pl-1">atau drag and drop</p>
                  </div>
                  <p class="text-xs text-[#c9bba3]">Format: PNG, JPG, JPEG, PDF (maks. 5MB)</p>
                </div>
              </div>
              @error('bukti_pembayaran')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
              @enderror

              <!-- Tombol Konfirmasi Pembayaran -->
              <button type="submit" class="w-full bg-[#faa337] text-white font-semibold rounded-lg px-4 py-3 text-center hover:bg-[#e07e22] transition duration-300">
                Konfirmasi Pembayaran
              </button>
            </form>
          </div>
        </div>

        @elseif($pesanan->metode_pembayaran == 'e_wallet')
        <div class="space-y-4">
          <div class="bg-[#f8f5f0] p-4 rounded-lg border border-[#e3dcd3]">
            <h3 class="font-semibold text-[#7a6651] mb-2">E-Wallet</h3>
            <p class="text-sm text-[#7a6651] mb-3">Silakan bayar menggunakan e-wallet berikut:</p>

            <div class="grid grid-cols-2 gap-3 mb-3">
              <div class="border border-[#e3dcd3] rounded-lg p-3 text-center bg-white hover:border-[#faa337] transition">
                <img src="https://via.placeholder.com/60x30?text=DANA" alt="DANA" class="h-6 mx-auto mb-1">
                <span class="text-xs text-[#7a6651]">081256450033</span>
              </div>
              <div class="border border-[#e3dcd3] rounded-lg p-3 text-center bg-white hover:border-[#faa337] transition">
                <img src="https://via.placeholder.com/60x30?text=OVO" alt="OVO" class="h-6 mx-auto mb-1">
                <span class="text-xs text-[#7a6651]">081256450033</span>
              </div>
            </div>

            <div class="flex justify-between font-semibold mt-2">
              <span class="text-[#7a6651]">Jumlah Transfer</span>
              <span class="text-[#faa337]">Rp{{ number_format($pesanan->total_akhir, 0, ',', '.') }}</span>
            </div>
          </div>

          <p class="text-sm text-[#7a6651]">Pesanan akan diproses setelah pembayaran diterima. Batas waktu pembayaran adalah <span class="font-semibold">24 jam</span> sejak pemesanan.</p>

          <!-- Form Upload Bukti Pembayaran E-Wallet -->
          <div class="mt-4">
            <form action="{{ route('pembayaran.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
              @csrf
              <input type="hidden" name="kode_pesanan" value="{{ $pesanan->kode_pesanan }}">
              
              <!-- Preview Image Container -->
              <div id="image-preview-container" class="hidden">
                <div class="relative bg-[#f8f5f0] rounded-lg p-4 mb-4 border border-[#e3dcd3]">
                  <img id="preview-image" src="#" alt="Preview Bukti Pembayaran" class="max-w-full h-auto mx-auto max-h-60 object-contain">
                  <button type="button" id="remove-image" class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                      <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                  </button>
                </div>
                <div id="file-info" class="text-sm text-[#7a6651] text-center mb-2"></div>
              </div>
              
              <!-- Upload Area -->
              <div id="upload-area" class="border-2 border-dashed border-[#e3dcd3] rounded-lg p-6 text-center cursor-pointer hover:border-[#faa337] transition bg-[#f8f5f0]">
                <div class="flex flex-col items-center justify-center space-y-2">
                  <svg class="h-12 w-12 text-[#c9bba3]" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                  <div class="flex text-sm text-[#7a6651]">
                    <label class="relative cursor-pointer rounded-md font-medium text-[#faa337] hover:text-[#e07e22] focus-within:outline-none">
                      <span>Pilih file</span>
                      <input id="bukti_pembayaran" name="bukti_pembayaran" type="file" class="sr-only" accept=".png,.jpg,.jpeg,.pdf" required>
                    </label>
                    <p class="pl-1">atau drag and drop</p>
                  </div>
                  <p class="text-xs text-[#c9bba3]">Format: PNG, JPG, JPEG, PDF (maks. 5MB)</p>
                </div>
              </div>
              @error('bukti_pembayaran')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
              @enderror

              <div>
                <label for="nama_pengirim" class="block text-sm font-medium text-[#7a6651]">Nama Pengirim</label>
                <input type="text" id="nama_pengirim" name="nama_pengirim" required 
                       class="mt-1 block w-full border border-[#e3dcd3] rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-[#faa337] focus:border-[#faa337]">
              </div>

              <div>
                <label for="e_wallet" class="block text-sm font-medium text-[#7a6651]">Jenis E-Wallet</label>
                <select id="e_wallet" name="e_wallet" required 
                        class="mt-1 block w-full border border-[#e3dcd3] rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-[#faa337] focus:border-[#faa337]">
                  <option value="">Pilih E-Wallet</option>
                  <option value="DANA">DANA</option>
                  <option value="OVO">OVO</option>
                </select>
              </div>

              <div>
                <label for="nomor_hp" class="block text-sm font-medium text-[#7a6651]">Nomor HP</label>
                <input type="text" id="nomor_hp" name="nomor_hp" required 
                       class="mt-1 block w-full border border-[#e3dcd3] rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-[#faa337] focus:border-[#faa337]">
              </div>

              <button type="submit" class="w-full bg-[#faa337] text-white font-semibold rounded-lg px-4 py-3 text-center hover:bg-[#e07e22] transition duration-300">
                Konfirmasi Pembayaran
              </button>
            </form>
          </div>
        </div>

        @elseif($pesanan->metode_pembayaran == 'cod')
        <div class="space-y-4">
          <div class="bg-[#f8f5f0] p-4 rounded-lg border border-[#e3dcd3]">
            <h3 class="font-semibold text-[#7a6651] mb-2">Bayar di Tempat (COD)</h3>
            <p class="text-sm text-[#7a6651] mb-3">Anda dapat membayar pesanan saat barang diterima.</p>

            <div class="flex justify-between font-semibold mt-2">
              <span class="text-[#7a6651]">Jumlah yang harus dibayar</span>
              <span class="text-[#faa337]">Rp{{ number_format($pesanan->total_akhir, 0, ',', '.') }}</span>
            </div>
          </div>

          <p class="text-sm text-[#7a6651]">Pesanan akan diproses segera. Kurir akan menghubungi Anda untuk mengkonfirmasi pengiriman.</p>

          <div class="mt-4">
            <a href="{{ route('pesanan.status', $pesanan->kode_pesanan) }}" class="block w-full bg-[#faa337] text-white font-semibold rounded-lg px-4 py-3 text-center hover:bg-[#e07e22] transition duration-300">
              Lihat Status Pesanan
            </a>
          </div>
        </div>
        @endif
      </div>
      @endif

      <!-- Bantuan -->
      <div class="bg-white rounded-lg shadow-md border border-[#e3dcd3] p-6">
        <h3 class="font-semibold text-[#7a6651] mb-2 border-b border-[#e3dcd3] pb-2">Butuh Bantuan?</h3>
        <p class="text-sm text-[#7a6651]">Hubungi kami melalui WhatsApp di <span class="font-semibold text-[#faa337]">0812 5645 0033</span> </p>
      </div>
    </div>
  </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Handle file upload preview
  const handleFileUpload = (inputId, previewContainerId, uploadAreaId, previewImageId, fileInfoId, removeButtonId) => {
    const input = document.getElementById(inputId);
    const previewContainer = document.getElementById(previewContainerId);
    const uploadArea = document.getElementById(uploadAreaId);
    const previewImage = document.getElementById(previewImageId);
    const fileInfo = document.getElementById(fileInfoId);
    const removeButton = document.getElementById(removeButtonId);
    
    if (input && previewContainer && uploadArea && previewImage && fileInfo && removeButton) {
      // Handle file selection
      input.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
          // Show preview container
          previewContainer.classList.remove('hidden');
          
          // Set file info
          fileInfo.textContent = file.name + ' (' + (file.size / 1024).toFixed(2) + ' KB)';
          
          if (file.type.match('image.*')) {
            const reader = new FileReader();
            reader.onload = function(e) {
              previewImage.src = e.target.result;
            }
            reader.readAsDataURL(file);
          } else {
            previewImage.src = 'https://via.placeholder.com/400x300?text=PDF+File';
            previewImage.alt = 'File PDF';
          }
          
          // Hide upload area
          uploadArea.classList.add('hidden');
        }
      });
      
      // Handle drag and drop
      uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        uploadArea.classList.add('border-[#faa337]', 'bg-white');
      });
      
      uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        uploadArea.classList.remove('border-[#faa337]', 'bg-white');
      });
      
      uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        uploadArea.classList.remove('border-[#faa337]', 'bg-white');
        input.files = e.dataTransfer.files;
        const event = new Event('change');
        input.dispatchEvent(event);
      });
      
      // Handle remove image
      removeButton.addEventListener('click', function() {
        input.value = '';
        previewContainer.classList.add('hidden');
        uploadArea.classList.remove('hidden');
      });
    }
  };

  // Initialize for all file uploads
  handleFileUpload(
    'bukti_pembayaran', 
    'image-preview-container', 
    'upload-area', 
    'preview-image', 
    'file-info', 
    'remove-image'
  );
});
</script>

@endsection