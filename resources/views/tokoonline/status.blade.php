@extends('tokoonline.template')
@section('konten')

<main class="max-w-7xl mx-auto px-6 py-12 text-[#5a4a42]">
  <div class="mb-8">
    <h1 class="text-4xl font-extrabold text-[#7a6651] mb-2">Status Pesanan #{{ $pesanan->kode_pesanan }}</h1>
    <p class="text-[#a89f91]">Lacak status pesanan Anda</p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Left Column - Shipping Status -->
    <div class="lg:col-span-2">
      <div class="bg-white rounded-lg shadow-md border border-[#ffe8cc] p-6 mb-6">
        <h2 class="text-xl font-semibold text-[#7a6651] mb-4">Status Pesanan</h2>

        <!-- Timeline Status -->
        <div class="relative">
          <!-- Vertical line -->
          <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-[#e0b36a]"></div>

          <!-- Timeline Items -->
          <div class="relative pb-8">
            <div class="flex items-center">
              <div class="z-10 flex items-center justify-center w-8 h-8 rounded-full bg-[#faa337]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
              </div>
              <div class="ml-4">
                <h3 class="font-medium text-[#5a4a42]">Pesanan Selesai</h3>
                <p class="text-sm text-[#a89f91]">Pesanan telah diterima dan selesai</p>
                @if($pesanan->waktu_selesai)
                  <p class="text-xs text-[#c9bba3]">{{ $pesanan->waktu_selesai->format('d M Y H:i') }}</p>
                @endif
              </div>
            </div>
          </div>

          <div class="relative pb-8">
            <div class="flex items-center">
              <div class="z-10 flex items-center justify-center w-8 h-8 rounded-full bg-[#faa337]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
              </div>
              <div class="ml-4">
                <h3 class="font-medium text-[#5a4a42]">Pesanan Dikirim</h3>
                <p class="text-sm text-[#a89f91]">Pesanan telah dikirim oleh kurir</p>
                @if($pesanan->waktu_pengiriman)
                  <p class="text-xs text-[#c9bba3]">{{ $pesanan->waktu_pengiriman->format('d M Y H:i') }}</p>
                @endif
              </div>
            </div>
          </div>

          <div class="relative pb-8">
            <div class="flex items-center">
              <div class="z-10 flex items-center justify-center w-8 h-8 rounded-full bg-[#faa337]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
              </div>
              <div class="ml-4">
                <h3 class="font-medium text-[#5a4a42]">Pesanan Diproses</h3>
                <p class="text-sm text-[#a89f91]">Pesanan sedang diproses oleh penjual</p>
                @if($pesanan->created_at)
                  <p class="text-xs text-[#c9bba3]">{{ $pesanan->created_at->format('d M Y H:i') }}</p>
                @endif
              </div>
            </div>
          </div>

          <div class="relative">
            <div class="flex items-center">
              <div class="z-10 flex items-center justify-center w-8 h-8 rounded-full bg-[#faa337]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
              </div>
              <div class="ml-4">
                <h3 class="font-medium text-[#5a4a42]">Pembayaran Diterima</h3>
                <p class="text-sm text-[#a89f91]">Pembayaran telah diverifikasi dan diterima</p>
                @if($pesanan->pembayaran && $pesanan->pembayaran->updated_at)
                  <p class="text-xs text-[#c9bba3]">{{ $pesanan->pembayaran->updated_at->format('d M Y H:i') }}</p>
                @endif
              </div>
            </div>
          </div>
        </div>

        <!-- Shipping Info -->
        @if($pesanan->status == 'dikirim' && $pesanan->pengiriman)
        <div class="mt-8 pt-6 border-t border-[#e0b36a]">
          <h3 class="font-semibold text-[#7a6651] mb-3">Info Pengiriman</h3>

          <div class="bg-[#f9f6f2] rounded-lg p-4 border border-[#e0b36a]">
            <div class="flex justify-between items-start">
              <div>
                <p class="text-[#a89f91]">Nomor Resi</p>
                <p class="text-lg text-[#5a4a42]">{{ $pesanan->pengiriman->nomor_resi ?? '-' }}</p>
              </div>
              <div>
                <p class="text-[#a89f91]">Jasa Pengiriman</p>
                <p class="text-lg text-[#5a4a42]">{{ strtoupper($pesanan->pengiriman->ekspedisi) ?? '-' }}</p>
              </div>
            </div>

            <div class="mt-4">
              <a href="#" id="lacakPengiriman" class="inline-flex items-center text-[#faa337] hover:text-[#e6952e]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Lacak Pengiriman
              </a>
            </div>
          </div>
        </div>
        @endif

        <!-- Action Buttons -->
        <div class="mt-6 flex flex-wrap gap-3">
          @if($pesanan->status == 'dikirim')
          <form action="{{ route('pesanan.selesai', $pesanan->kode_pesanan) }}" method="POST">
            @csrf
            <button type="submit" class="bg-[#faa337] text-white px-6 py-2 rounded-full hover:bg-[#e6952e] transition">
              Konfirmasi Pesanan Diterima
            </button>
          </form>
          @endif

          @if($pesanan->status == 'menunggu_pembayaran' && $pesanan->metode_pembayaran != 'cod')
          <a href="{{ route('pembayaran.create', $pesanan->kode_pesanan) }}" class="bg-[#faa337] text-white px-6 py-2 rounded-full hover:bg-[#e6952e] transition">
            Lanjutkan Pembayaran
          </a>
          @endif

          <a href="{{ route('pesanan.invoice', $pesanan->kode_pesanan) }}" class="border border-[#faa337] text-[#faa337] px-6 py-2 rounded-full hover:bg-[#faa337] hover:text-white transition">
            Lihat Invoice
          </a>
        </div>
      </div>

      <!-- Order Details -->
      <div class="bg-white rounded-lg shadow-md border border-[#ffe8cc] p-6">
        <h2 class="text-xl font-semibold text-[#7a6651] mb-4">Detail Pesanan</h2>

        <div class="space-y-4">
          @foreach($pesanan->itemPesanan as $item)
          <div class="flex items-center justify-between py-4 border-b border-[#e0b36a]">
            <div class="flex items-center space-x-4">
              <img src="{{ asset('storage/' . $item->produk->gambar) ?? $item->produk->gambar ?? 'https://placehold.co/100x100?text=Produk' }}"
                   alt="{{ $item->nama_produk }}" 
                   class="w-16 h-16 object-cover rounded-lg border border-[#e0b36a]">
              <div>
                <h3 class="font-medium text-[#5a4a42]">{{ $item->nama_produk }}</h3>
                <p class="text-sm text-[#a89f91]">{{ $item->jumlah }} x Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}</p>
              </div>
            </div>
            <span class="font-semibold text-[#5a4a42]">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
          </div>
          @endforeach

          <div class="pt-4 space-y-2">
            <div class="flex justify-between">
              <span class="text-[#5a4a42]">Subtotal</span>
              <span class="text-[#5a4a42]">Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-[#5a4a42]">Ongkos Kirim</span>
              <span class="text-[#5a4a42]">Rp{{ number_format($pesanan->ongkos_kirim, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between pt-2 border-t border-[#e0b36a]">
              <span class="text-lg font-bold text-[#faa337]">Total Pembayaran</span>
              <span class="text-lg font-bold text-[#faa337]">Rp{{ number_format($pesanan->total_akhir, 0, ',', '.') }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Column - Shipping & Payment Info -->
    <div class="lg:col-span-1">
      <div class="bg-white rounded-lg shadow-md border border-[#ffe8cc] p-6 sticky top-6">
        <h2 class="text-xl font-semibold text-[#7a6651] mb-4">Informasi Pengiriman</h2>

        <div class="space-y-3">
          <div>
            <p class="text-[#a89f91]">Nama Penerima</p>
            <p class="font-medium text-[#5a4a42]">{{ $pesanan->nama }}</p>
          </div>
          <div>
            <p class="text-[#a89f91]">Alamat</p>
            <p class="font-medium text-[#5a4a42]">{{ $pesanan->alamat_pengiriman }}</p>
          </div>
          <div>
            <p class="text-[#a89f91]">Telepon</p>
            <p class="font-medium text-[#5a4a42]">{{ $pesanan->pelanggan->telepon ?? '-' }}</p>
          </div>
          <div>
            <p class="text-[#a89f91]">Catatan</p>
            <p class="font-medium text-[#5a4a42]">{{ $pesanan->catatan ?? '-' }}</p>
          </div>
        </div>

        <!-- Payment Info -->
        @if($pesanan->pembayaran)
        <div class="mt-6 pt-6 border-t border-[#e0b36a]">
          <h2 class="text-xl font-semibold text-[#7a6651] mb-4">Informasi Pembayaran</h2>

          <div class="space-y-3">
            <div>
              <p class="text-[#a89f91]">Metode Pembayaran</p>
              <p class="font-medium text-[#5a4a42] capitalize">
                @if($pesanan->metode_pembayaran == 'transfer_bank')
                  Transfer Bank
                @elseif($pesanan->metode_pembayaran == 'e_wallet')
                  E-Wallet
                @elseif($pesanan->metode_pembayaran == 'cod')
                  Bayar di Tempat (COD)
                @endif
              </p>
            </div>
            <div>
              <p class="text-[#a89f91]">Status Pembayaran</p>
              <p class="font-medium capitalize">
                @if($pesanan->pembayaran->status == 'pending')
                  <span class="text-[#faa337]">Menunggu Konfirmasi</span>
                @elseif($pesanan->pembayaran->status == 'berhasil')
                  <span class="text-green-600">Berhasil</span>
                @elseif($pesanan->pembayaran->status == 'gagal')
                  <span class="text-red-600">Gagal</span>
                @elseif($pesanan->pembayaran->status == 'dikembalikan')
                  <span class="text-blue-600">Dikembalikan</span>
                @endif
              </p>
            </div>
            @if($pesanan->pembayaran->kode_transaksi)
            <div>
              <p class="text-[#a89f91]">Kode Transaksi</p>
              <p class="font-medium text-[#5a4a42]">{{ $pesanan->pembayaran->kode_transaksi }}</p>
            </div>
            @endif
            @if($pesanan->pembayaran->bukti_pembayaran)
            <div>
              <p class="text-[#a89f91]">Bukti Pembayaran</p>
              <a href="{{ asset('storage/' . $pesanan->pembayaran->bukti_pembayaran) }}" target="_blank" class="text-[#faa337] hover:underline">
                Lihat Bukti
              </a>
            </div>
            @endif
          </div>
        </div>
        @endif

        <!-- Help Section -->
        <div class="mt-6 border-t border-[#e0b36a] pt-4">
          <h3 class="font-semibold text-[#7a6651] mb-2">Butuh Bantuan?</h3>
          <p class="text-sm text-[#a89f91]">Hubungi kami melalui WhatsApp di <span class="font-semibold text-[#5a4a42]">0812 3456 7890</span> atau email <span class="font-semibold text-[#5a4a42]">cs@tokoonline.com</span></p>
        </div>
      </div>
    </div>
  </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Function to track shipping
  document.getElementById('lacakPengiriman')?.addEventListener('click', function(e) {
    e.preventDefault();

    const resi = "{{ $pesanan->pengiriman->nomor_resi ?? '' }}";
    const ekspedisi = "{{ $pesanan->pengiriman->ekspedisi ?? '' }}";

    if (!resi || !ekspedisi) {
      alert('Nomor resi atau ekspedisi tidak tersedia');
      return;
    }

    // Open external tracking service in new tab
    let trackingUrl = '';

    switch(ekspedisi.toLowerCase()) {
      case 'jne':
        trackingUrl = `https://www.jne.co.id/id/tracking/trace?awb=${resi}`;
        break;
      case 'tiki':
        trackingUrl = `https://www.tiki.id/id/tracking?awb=${resi}`;
        break;
      case 'pos':
        trackingUrl = `https://www.posindonesia.co.id/id/tracking?nomor=${resi}`;
        break;
      case 'jnt':
        trackingUrl = `https://www.jet.co.id/id/tracking?awb=${resi}`;
        break;
      default:
        alert('Layanan pelacakan untuk ekspedisi ini tidak tersedia');
        return;
    }

    window.open(trackingUrl, '_blank');
  });
});
</script>

@endsection