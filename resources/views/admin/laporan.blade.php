@extends('admin.layouts')

@section('content')
<!-- Main Content -->
<div class="flex-1 flex flex-col overflow-y-auto">
  <!-- Laporan Transaksi Content -->
  <main class="p-6 bg-[#f9f6f2] flex-1">
    <!-- Header -->
    <div class="mb-8">
      <h1 class="text-3xl font-extrabold text-[#7a6651]">Laporan Transaksi</h1>
      <p class="text-[#a89f91]">Analisis dan laporan transaksi toko Anda</p>
    </div>

    <div class="bg-white rounded-lg shadow-md border border-[#ffe8cc] p-6 max-w-7xl mx-auto">
      <!-- Notifications -->
      @if(session('sukses'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6" role="alert">
          <div class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('sukses') }}</span>
          </div>
        </div>
      @endif

      <!-- Filter Section -->
      <div class="mb-8 p-6 bg-[#f9f6f2] rounded-lg border border-[#e0b36a]">
        <h2 class="text-lg font-semibold text-[#7a6651] mb-4">Filter Laporan</h2>
        <form action="{{ route('admin.laporan.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
          <div>
            <label class="block text-sm font-medium text-[#7a6651] mb-1">Tanggal Mulai</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" 
                   class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42]">
          </div>
          <div>
            <label class="block text-sm font-medium text-[#7a6651] mb-1">Tanggal Akhir</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" 
                   class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42]">
          </div>
          <div>
            <label class="block text-sm font-medium text-[#7a6651] mb-1">Status</label>
            <select name="status" class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42]">
              <option value="">Semua Status</option>
              <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
              <option value="dikirim" {{ request('status') == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
              <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
              <option value="menunggu_pembayaran" {{ request('status') == 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
              <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
          </div>
          <div class="md:col-span-2">
            <button type="submit" class="w-full bg-[#faa337] text-white px-6 py-2 rounded-lg font-semibold hover:bg-[#e6952e] transition flex items-center justify-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
              </svg>
              <span>Terapkan Filter</span>
            </button>
          </div>
        </form>
      </div>
      
      <!-- Summary Cards -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-[#f9f6f2] p-6 rounded-lg border border-[#e0b36a]">
          <h3 class="font-semibold text-[#7a6651] mb-2">Total Transaksi</h3>
          <p class="text-3xl font-bold text-[#5a4a42]">{{ $totalTransaksi }}</p>
        </div>
        <div class="bg-[#f9f6f2] p-6 rounded-lg border border-[#e0b36a]">
          <h3 class="font-semibold text-[#7a6651] mb-2">Total Pendapatan</h3>
          <p class="text-3xl font-bold text-[#5a4a42]">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        </div>
        <div class="bg-[#f9f6f2] p-6 rounded-lg border border-[#e0b36a]">
          <h3 class="font-semibold text-[#7a6651] mb-2">Rata-rata/Transaksi</h3>
          <p class="text-3xl font-bold text-[#5a4a42]">
            Rp {{ $totalTransaksi > 0 ? number_format($totalPendapatan / $totalTransaksi, 0, ',', '.') : 0 }}
          </p>
        </div>
      </div>
      
      <!-- Transaction Table Header -->
      <div class="mb-4 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <h2 class="text-xl font-semibold text-[#7a6651]">Detail Transaksi</h2>
        @if($hasFilter)
        <button onclick="window.print()" class="bg-[#faa337] text-white px-6 py-2 rounded-lg font-semibold hover:bg-[#5a4a42] transition flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
          </svg>
          <span>Cetak Laporan</span>
        </button>
        @endif
      </div>
      
      <!-- Transaction Table -->
      <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg shadow-md border border-[#ffe8cc]">
          <thead class="bg-[#f9f6f2]">
            <tr>
              <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">No</th>
              <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Kode Pesanan</th>
              <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Tanggal</th>
              <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Total</th>
              <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#e0b36a]">
            @forelse($transaksi as $trx)
            <tr class="hover:bg-[#f9f6f2]">
              <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">
                {{ $loop->iteration + ($transaksi->currentPage() - 1) * $transaksi->perPage() }}
              </td>
              <td class="py-4 px-6 whitespace-nowrap text-sm font-medium text-[#5a4a42]">
                {{ $trx->kode_pesanan }}
              </td>
              <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">
                {{ $trx->created_at->format('d/m/Y H:i') }}
              </td>
              <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">
                Rp {{ number_format($trx->total_akhir, 0, ',', '.') }}
              </td>
              <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">
                <span class="px-3 py-1 rounded-full text-xs font-semibold 
                  @if($trx->status === 'selesai') bg-green-100 text-green-800
                  @elseif($trx->status === 'dibatalkan') bg-red-100 text-red-800
                  @elseif($trx->status === 'dikirim') bg-blue-100 text-blue-800
                  @elseif($trx->status === 'diproses') bg-yellow-100 text-yellow-800
                  @else bg-gray-100 text-gray-800 @endif">
                  {{ str_replace('_', ' ', $trx->status) }}
                </span>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="py-8 text-center text-[#5a4a42]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-[#a89f91]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <p class="mt-2 text-[#7a6651]">Tidak ada data transaksi</p>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      
      <!-- Pagination -->
      @if($transaksi->hasPages())
      <div class="mt-6">
        {{ $transaksi->withQueryString()->links() }}
      </div>
      @endif
    </div>
  </main>
</div>
@endsection