@extends('admin.layouts')

@section('content')
<!-- Main Content -->
<div class="flex-1 flex flex-col overflow-y-auto">
  <!-- Order Management Content -->
  <main class="p-6 bg-[#f9f6f2] flex-1">
    <!-- Header -->
    <div class="mb-8">
      <h1 class="text-3xl font-extrabold text-[#7a6651]">Manajemen Pesanan</h1>
      <p class="text-[#a89f91]">Kelola pesanan pelanggan toko Anda</p>
    </div>

    <div class="bg-white rounded-lg shadow-md border border-[#ffe8cc] p-6 max-w-7xl mx-auto">
      <!-- Search and Filter -->
      <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <!-- Search -->
        <div class="w-full md:w-64">
          <div class="relative">
            <input type="text" name="search" placeholder="Cari pesanan..." 
                   value="{{ request('search') }}"
                   class="w-full pl-10 pr-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42] placeholder-[#a89f91]">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="h-5 w-5 text-[#a89f91]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </div>
          </div>
        </div>
        
        <!-- Status Filter -->
        <form method="GET" action="{{ route('admin.manajemen-pesanan.index') }}" class="w-full md:w-auto">
          <select name="status" onchange="this.form.submit()"
                  class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42]">
            <option value="">Semua Status</option>
            <option value="menunggu_pembayaran" {{ request('status') == 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
            <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
            <option value="dikirim" {{ request('status') == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
            <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
            <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
          </select>
        </form>
      </div>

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

      <!-- Toggle untuk tampilkan detail -->
      @if(request()->has('detail'))
        <div class="mb-4">
          <a href="{{ route('admin.manajemen-pesanan.index', array_merge(request()->except('detail'), ['status' => request('status'), 'search' => request('search')])) }}"
             class="text-[#7a6651] hover:text-[#5a4a42] flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali ke Daftar Pesanan</span>
          </a>
        </div>

        <!-- Detail Pesanan -->
        <div class="bg-white rounded-lg shadow-md border border-[#ffe8cc] p-6 mb-6">
          <h2 class="text-2xl font-bold text-[#7a6651] mb-4">Detail Pesanan #{{ $detailPesanan->kode_pesanan }}</h2>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Produk Dipesan -->
            <div class="md:col-span-2">
              <h4 class="font-semibold text-[#7a6651] mb-3">Produk Dipesan</h4>
              <div class="border border-[#e0b36a] rounded-lg overflow-hidden">
                <table class="min-w-full">
                  <thead class="bg-[#f9f6f2] text-[#7a6651]">
                    <tr>
                      <th class="py-3 px-6 border-b border-[#e0b36a] text-left text-sm font-medium">Produk</th>
                      <th class="py-3 px-6 border-b border-[#e0b36a] text-center text-sm font-medium">Harga</th>
                      <th class="py-3 px-6 border-b border-[#e0b36a] text-center text-sm font-medium">Qty</th>
                      <th class="py-3 px-6 border-b border-[#e0b36a] text-center text-sm font-medium">Subtotal</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-[#e0b36a]">
                    @foreach($detailPesanan->itemPesanan as $item)
                    <tr class="hover:bg-[#f9f6f2]">
                      <td class="py-4 px-6 text-sm text-[#5a4a42]">
                        {{ $item->nama_produk }}
                        @if($item->produk)
                          <span class="text-xs text-[#a89f91] block">SKU: {{ $item->produk->kode_sku }}</span>
                        @endif
                      </td>
                      <td class="py-4 px-6 text-sm text-[#5a4a42] text-center">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                      <td class="py-4 px-6 text-sm text-[#5a4a42] text-center">{{ $item->jumlah }}</td>
                      <td class="py-4 px-6 text-sm text-[#5a4a42] text-center">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Informasi Pesanan -->
            <div>
              <h4 class="font-semibold text-[#7a6651] mb-3">Informasi Pesanan</h4>
              <div class="border border-[#e0b36a] rounded-lg p-4 bg-[#f9f6f2]">
                <div class="mb-3">
                  <p class="text-sm text-[#7a6651]">Tanggal Pesanan:</p>
                  <p class="font-medium text-[#5a4a42]">{{ $detailPesanan->created_at->format('d M Y H:i') }}</p>
                </div>
                <div class="mb-3">
                  <p class="text-sm text-[#7a6651]">Pelanggan:</p>
                  <p class="font-medium text-[#5a4a42]">{{ $detailPesanan->nama }}</p>
                </div>
                <div class="mb-3">
                  <p class="text-sm text-[#7a6651]">Status:</p>
                  @php
                    $statusColor = '';
                    switch($detailPesanan->status) {
                      case 'menunggu_pembayaran':
                        $statusColor = 'bg-yellow-100 text-yellow-800';
                        break;
                      case 'diproses':
                        $statusColor = 'bg-blue-100 text-blue-800';
                        break;
                      case 'dikirim':
                        $statusColor = 'bg-purple-100 text-purple-800';
                        break;
                      case 'selesai':
                        $statusColor = 'bg-green-100 text-green-800';
                        break;
                      case 'dibatalkan':
                        $statusColor = 'bg-red-100 text-red-800';
                        break;
                      default:
                        $statusColor = 'bg-gray-100 text-gray-800';
                    }
                  @endphp
                  <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColor }}">
                    {{ str_replace('_', ' ', ucfirst($detailPesanan->status)) }}
                  </span>
                </div>
              </div>

              <h4 class="font-semibold text-[#7a6651] mt-6 mb-3">Pembayaran</h4>
              <div class="border border-[#e0b36a] rounded-lg p-4 bg-[#f9f6f2]">
                <div class="mb-3">
                  <p class="text-sm text-[#7a6651]">Metode Pembayaran:</p>
                  <p class="font-medium text-[#5a4a42]">{{ $detailPesanan->metode_pembayaran ?? '-' }}</p>
                </div>
                @if($detailPesanan->pembayaran)
                <div class="mb-3">
                  <p class="text-sm text-[#7a6651]">Status Pembayaran:</p>
                  <p class="font-medium text-[#5a4a42]">{{ ucfirst($detailPesanan->pembayaran->status) }}</p>
                </div>
                <div class="mb-3">
                  <p class="text-sm text-[#7a6651]">Jumlah Pembayaran:</p>
                  <p class="font-medium text-[#5a4a42]">Rp {{ number_format($detailPesanan->pembayaran->jumlah, 0, ',', '.') }}</p>
                </div>
                @endif
              </div>
            </div>
          </div>

          <!-- Ringkasan Pembayaran -->
          <div class="mt-6 border border-[#e0b36a] rounded-lg p-4 max-w-md ml-auto bg-[#f9f6f2]">
            <h4 class="font-semibold text-[#7a6651] mb-3">Ringkasan Pembayaran</h4>
            <div class="space-y-2">
              <div class="flex justify-between">
                <span class="text-[#7a6651]">Total Harga:</span>
                <span class="text-[#5a4a42]">Rp {{ number_format($detailPesanan->total_harga, 0, ',', '.') }}</span>
              </div>
              <div class="flex justify-between">
                <span class="text-[#7a6651]">Diskon:</span>
                <span class="text-[#5a4a42]">- Rp {{ number_format($detailPesanan->total_diskon, 0, ',', '.') }}</span>
              </div>
              <div class="flex justify-between">
                <span class="text-[#7a6651]">Ongkos Kirim:</span>
                <span class="text-[#5a4a42]">Rp {{ number_format($detailPesanan->ongkos_kirim, 0, ',', '.') }}</span>
              </div>
              <div class="flex justify-between font-bold border-t border-[#e0b36a] pt-2 mt-2">
                <span class="text-[#7a6651]">Total Akhir:</span>
                <span class="text-[#5a4a42]">Rp {{ number_format($detailPesanan->total_akhir, 0, ',', '.') }}</span>
              </div>
            </div>
          </div>

          <!-- Alamat Pengiriman -->
          <div class="mt-6">
            <h4 class="font-semibold text-[#7a6651] mb-3">Alamat Pengiriman</h4>
            <div class="border border-[#e0b36a] rounded-lg p-4 bg-[#f9f6f2]">
              <p class="whitespace-pre-line text-[#5a4a42]">{{ $detailPesanan->alamat_pengiriman }}</p>
            </div>
          </div>

          <!-- Catatan -->
          @if($detailPesanan->catatan)
          <div class="mt-6">
            <h4 class="font-semibold text-[#7a6651] mb-3">Catatan</h4>
            <div class="border border-[#e0b36a] rounded-lg p-4 bg-[#f9f6f2]">
              <p class="text-[#5a4a42]">{{ $detailPesanan->catatan }}</p>
            </div>
          </div>
          @endif

          <!-- Aksi -->
          <div class="mt-6 flex flex-col sm:flex-row justify-between items-center gap-4">
            <a href="{{ route('admin.manajemen-pesanan.invoice.show', $detailPesanan->id) }}?print=1" target="_blank" class="bg-[#faa337] text-white px-4 py-2 rounded hover:bg-[#7a6651]">
                <i class="fas fa-print mr-1"></i> Cetak Invoice
            </a>

            <form method="POST" action="{{ route('admin.manajemen-pesanan.update-status', $detailPesanan->id) }}" class="w-full sm:w-auto">
              @csrf
              @method('PUT')
              <div class="flex flex-col sm:flex-row items-center gap-3">
                <select name="status" class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42]">
                  <option value="menunggu_pembayaran" {{ $detailPesanan->status == 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                  <option value="diproses" {{ $detailPesanan->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                  <option value="dikirim" {{ $detailPesanan->status == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                  <option value="selesai" {{ $detailPesanan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                  <option value="dibatalkan" {{ $detailPesanan->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
                <button type="submit" class="w-full sm:w-auto bg-[#faa337] text-white px-6 py-2 rounded-lg font-semibold hover:bg-[#5a4a42] transition flex items-center gap-2">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                  </svg>
                  <span>Update Status</span>
                </button>
              </div>
            </form>
          </div>
        </div>
      @else
        <!-- Daftar Pesanan -->
        <div class="overflow-x-auto">
          <table class="min-w-full bg-white rounded-lg shadow-md border border-[#ffe8cc]">
            <thead class="bg-[#f9f6f2]">
              <tr>
                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Kode Pesanan</th>
                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Tanggal</th>
                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Pelanggan</th>
                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-center text-xs font-medium text-[#7a6651] uppercase tracking-wider">Total</th>
                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-center text-xs font-medium text-[#7a6651] uppercase tracking-wider">Status</th>
                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-center text-xs font-medium text-[#7a6651] uppercase tracking-wider">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#e0b36a]">
              @foreach($pesanan as $order)
              @php
                $statusColor = '';
                switch($order->status) {
                  case 'menunggu_pembayaran':
                    $statusColor = 'bg-yellow-100 text-yellow-800';
                    break;
                  case 'diproses':
                    $statusColor = 'bg-blue-100 text-blue-800';
                    break;
                  case 'dikirim':
                    $statusColor = 'bg-purple-100 text-purple-800';
                    break;
                  case 'selesai':
                    $statusColor = 'bg-green-100 text-green-800';
                    break;
                  case 'dibatalkan':
                    $statusColor = 'bg-red-100 text-red-800';
                    break;
                  default:
                    $statusColor = 'bg-gray-100 text-gray-800';
                }
              @endphp
              <tr class="hover:bg-[#f9f6f2]">
                <td class="py-4 px-6 whitespace-nowrap text-sm font-medium text-[#5a4a42]">{{ $order->kode_pesanan }}</td>
                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">{{ $order->created_at->format('d M Y H:i') }}</td>
                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">{{ $order->pengguna->nama  }}</td>
                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42] text-center">Rp {{ number_format($order->total_akhir, 0, ',', '.') }}</td>
                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42] text-center">
                  <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColor }}">
                    {{ str_replace('_', ' ', ucfirst($order->status)) }}
                  </span>
                </td>
                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42] text-center space-x-2">
                  <a href="{{ route('admin.manajemen-pesanan.index', array_merge(request()->query(), ['detail' => $order->id])) }}"
                     class="text-[#faa337] hover:text-[#e6952e] flex items-center justify-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <span>Detail</span>
                  </a>
                  <form action="{{ route('admin.manajemen-pesanan.update-status', $order->id) }}" method="POST" class="inline">
                    @csrf
                    @method('PUT')
                    <select name="status" onchange="this.form.submit()"
                            class="px-2 py-1 border border-[#faa337] rounded text-sm text-[#5a4a42] focus:outline-none focus:ring-2 focus:ring-[#e0b36a]">
                      <option value="menunggu_pembayaran" {{ $order->status == 'menunggu_pembayaran' ? 'selected' : '' }}>Ubah Status</option>
                      <option value="diproses" {{ $order->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                      <option value="dikirim" {{ $order->status == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                      <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                      <option value="dibatalkan" {{ $order->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                  </form>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <!-- Empty State -->
        @if($pesanan->isEmpty())
          <div class="text-center py-12">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-[#a89f91]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            <h3 class="mt-2 text-lg font-medium text-[#7a6651]">Tidak ada data pesanan</h3>
            <p class="mt-1 text-sm text-[#a89f91]">Belum ada pesanan yang tercatat dalam sistem.</p>
          </div>
        @endif

        <!-- Pagination -->
        <div class="mt-6">
          {{ $pesanan->appends(request()->query())->links() }}
        </div>
      @endif
    </div>
  </main>
</div>
@endsection