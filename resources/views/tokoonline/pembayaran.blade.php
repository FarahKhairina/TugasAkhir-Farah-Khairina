@extends('tokoonline.template')
@section('konten')

<main class="max-w-7xl mx-auto px-6 py-12 text-[#5a4a42]">
  <div class="bg-white rounded-lg shadow-md border border-[#ffe8cc] p-8 max-w-3xl mx-auto">
    <h1 class="text-3xl font-extrabold text-[#7a6651] mb-6">Konfirmasi Pembayaran</h1>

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

    <div class="mb-8 p-6 bg-[#f9f6f2] rounded-lg border border-[#e0b36a]">
      <h2 class="text-xl font-semibold text-[#7a6651] mb-4">Detail Pesanan</h2>
      <div class="space-y-2">
        <p class="text-[#5a4a42]">Kode Pesanan: <span class="font-medium">{{ $pesanan->kode_pesanan }}</span></p>
        <p class="text-[#5a4a42]">Total Pembayaran: <span class="font-medium">Rp{{ number_format($pesanan->total_akhir, 0, ',', '.') }}</span></p>
        <p class="text-[#5a4a42]">Metode Pembayaran: <span class="font-medium capitalize">{{ str_replace('_', ' ', $pesanan->metode_pembayaran) }}</span></p>
        @if(isset($pembayaran))
          <p class="text-[#5a4a42]">Status Pembayaran: 
            <span class="font-medium 
              @if($pembayaran->status === 'pending') text-[#faa337]
              @elseif($pembayaran->status === 'berhasil') text-green-600
              @elseif($pembayaran->status === 'gagal') text-red-600
              @else text-[#a89f91] @endif">
              {{ ucfirst($pembayaran->status) }}
            </span>
          </p>
        @endif
      </div>
    </div>

    @if($pesanan->metode_pembayaran !== 'cod')
    <div class="mb-8 p-6 bg-[#f9f6f2] rounded-lg border border-[#e0b36a]">
      <h2 class="text-xl font-semibold text-[#7a6651] mb-4">Instruksi Pembayaran</h2>

      @if($pesanan->metode_pembayaran === 'transfer_bank')
        <div class="space-y-3">
          <p class="text-[#5a4a42]">Silakan transfer ke rekening berikut:</p>
          <div class="bg-white p-4 rounded-lg border border-[#e0b36a]">
            <p class="font-medium text-[#7a6651]">Bank ABC</p>
            <p class="text-[#5a4a42]">No. Rekening: 1234567890</p>
            <p class="text-[#5a4a42]">Atas Nama: Nama Toko Anda</p>
            <p class="mt-3 text-[#5a4a42] font-medium">Jumlah: Rp{{ number_format($pesanan->total_akhir, 0, ',', '.') }}</p>
          </div>
        </div>
      @elseif($pesanan->metode_pembayaran === 'e_wallet')
        <div class="space-y-3">
          <p class="text-[#5a4a42]">Silakan transfer ke e-wallet berikut:</p>
          <div class="bg-white p-4 rounded-lg border border-[#e0b36a]">
            <p class="font-medium text-[#7a6651]">Nama E-Wallet: OVO/DANA/GoPay</p>
            <p class="text-[#5a4a42]">No. Telepon: 081234567890</p>
            <p class="text-[#5a4a42]">Atas Nama: Nama Toko Anda</p>
            <p class="mt-3 text-[#5a4a42] font-medium">Jumlah: Rp{{ number_format($pesanan->total_akhir, 0, ',', '.') }}</p>
          </div>
        </div>
      @endif
    </div>
    @endif

    @if($pesanan->metode_pembayaran !== 'cod' && (!isset($pembayaran) || $pembayaran->status === 'gagal'))
    <form action="{{ route('pembayaran.store', $pesanan->kode_pesanan) }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="mb-8 p-6 bg-[#f9f6f2] rounded-lg border border-[#e0b36a]">
        <h2 class="text-xl font-semibold text-[#7a6651] mb-4">Upload Bukti Pembayaran</h2>
        <div class="border-2 border-dashed border-[#e0b36a] rounded-lg p-6 text-center hover:bg-[#fff8e8] transition cursor-pointer">
          <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" class="hidden" accept="image/*" required>
          <label for="bukti_pembayaran" class="cursor-pointer">
            <svg class="mx-auto h-12 w-12 text-[#a89f91]" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            <p class="mt-2 text-[#5a4a42]">Klik untuk upload bukti pembayaran</p>
            <p class="text-sm text-[#a89f91]">Format: JPEG, PNG (Maks. 2MB)</p>
          </label>
        </div>
        <div id="preview" class="mt-4 hidden">
          <p class="text-sm text-[#7a6651] mb-2">Preview:</p>
          <img id="previewImage" src="#" alt="Preview" class="h-48 w-full object-contain rounded-lg border border-[#e0b36a]">
        </div>
        @error('bukti_pembayaran')
          <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror
      </div>

      <button type="submit" class="w-full bg-[#faa337] text-white font-semibold rounded-lg px-6 py-3 hover:bg-[#e6952e] transition duration-300">
        Konfirmasi Pembayaran
      </button>
    </form>
    @endif

    @if(isset($pembayaran) && in_array($pembayaran->status, ['pending', 'berhasil']))
      <div class="@if($pembayaran->status === 'pending') bg-[#fff8e8] border border-[#faa337] text-[#7a6651] @else bg-green-50 border border-green-200 text-green-700 @endif p-6 rounded-lg">
        <div class="flex items-start">
          <svg class="flex-shrink-0 h-5 w-5 mr-2 mt-0.5 @if($pembayaran->status === 'pending') text-[#faa337] @else text-green-600 @endif" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            @if($pembayaran->status === 'pending')
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            @else
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            @endif
          </svg>
          <div>
            @if($pembayaran->status === 'pending')
              <p class="font-medium">Anda sudah mengupload bukti pembayaran. Silakan tunggu verifikasi dari admin.</p>
            @else
              <p class="font-medium">Pembayaran Anda telah diverifikasi dan pesanan sedang diproses.</p>
            @endif
            
            @if($pembayaran->bukti_pembayaran)
              <div class="mt-4">
                <p class="text-sm font-medium text-[#7a6651] mb-2">Bukti Pembayaran:</p>
                <img src="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" alt="Bukti Pembayaran" class="h-48 w-full object-contain rounded-lg border border-[#e0b36a]">
              </div>
            @endif
          </div>
        </div>
      </div>
    @endif
  </div>
</main>

<script>
  // Menampilkan preview gambar
  document.getElementById('bukti_pembayaran').addEventListener('change', function(e) {
    const preview = document.getElementById('preview');
    const previewImage = document.getElementById('previewImage');
    const file = e.target.files[0];

    if (file) {
      const reader = new FileReader();

      reader.onload = function(e) {
        previewImage.src = e.target.result;
        preview.classList.remove('hidden');
      }

      reader.readAsDataURL(file);
    }
  });
</script>

@endsection