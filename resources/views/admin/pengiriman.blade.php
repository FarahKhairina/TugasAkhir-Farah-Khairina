@extends('admin.layouts')
@section('content')
  <!-- Konten Utama -->
  <div class="flex-1 flex flex-col overflow-y-auto">
    <!-- Daftar Pengiriman -->
    <main class="p-6 bg-[#f3ede5] flex-1">
      <div class="bg-white rounded-lg shadow p-6 max-w-7xl mx-auto">
        @if(session('sukses'))
          <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
            {{ session('sukses') }}
          </div>
        @endif
        
        @if(session('gagal'))
          <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            {{ session('gagal') }}
          </div>
        @endif

        <table class="w-full border border-[#c9bba3] rounded">
          <thead class="bg-[#d9cfc1] text-[#7a6651] font-semibold">
            <tr>
              <th class="py-3 px-4 border-b border-[#c9bba3] text-left">No.</th>
              <th class="py-3 px-4 border-b border-[#c9bba3] text-left">Kode Pesanan</th>
              <th class="py-3 px-4 border-b border-[#c9bba3] text-left">Nama Pelanggan</th>
              <th class="py-3 px-4 border-b border-[#c9bba3] text-left">Alamat</th>
              <th class="py-3 px-4 border-b border-[#c9bba3] text-left">Ekspedisi</th>
              <th class="py-3 px-4 border-b border-[#c9bba3] text-left">Nomor Resi</th>
              <th class="py-3 px-4 border-b border-[#c9bba3] text-left">Status Pengiriman</th>
              <th class="py-3 px-4 border-b border-[#c9bba3] text-center">Aksi</th>
            </tr>
          </thead>
          <tbody class="text-[#5a4a42]">
            @forelse($daftarPengiriman as $pengiriman)
              <tr class="border-b border-[#e3dcd3] hover:bg-[#f9f6f2]">
                <td class="py-3 px-4">{{ $loop->iteration + ($daftarPengiriman->currentPage() - 1) * $daftarPengiriman->perPage() }}</td>
                <td class="py-3 px-4">{{ $pengiriman->pesanan->kode_pesanan }}</td>
                <td class="py-3 px-4">{{ $pengiriman->pesanan->pelanggan->nama }}</td>
                <td class="py-3 px-4">{{ $pengiriman->pesanan->alamat_pengiriman }}</td>
                <td class="py-3 px-4">{{ $pengiriman->metode_pengiriman }}</td>
                <td class="py-3 px-4">{{ $pengiriman->nomor_resi ?? '-' }}</td>
                <td class="py-3 px-4">
                  <span class="px-2 py-1 rounded-full text-xs 
                    @if($pengiriman->status === 'diterima') bg-green-100 text-green-800
                    @elseif($pengiriman->status === 'dibatalkan') bg-red-100 text-red-800
                    @elseif($pengiriman->status === 'dalam_pengiriman') bg-blue-100 text-blue-800
                    @else bg-yellow-100 text-yellow-800 @endif">
                    {{ $pengiriman->label_status }}
                  </span>
                </td>
                <td class="py-3 px-4 text-center space-x-2">
                  @if($pengiriman->status !== 'diterima' && $pengiriman->status !== 'dibatalkan')
                    <form action="{{ route('admin.pengiriman.update-status', $pengiriman) }}" method="POST" class="inline">
                      @csrf
                      @method('PUT')
                      <input type="hidden" name="status" value="diterima">
                      <button type="submit" class="text-green-600 hover:text-green-800" 
                        onclick="return confirm('Apakah Anda yakin ingin mengupdate status pengiriman?')"
                        aria-label="Update status pengiriman">
                        <i class="fas fa-check-circle"></i>
                      </button>
                    </form>
                  @endif
                  
                  @if($pengiriman->status !== 'dibatalkan')
                    <form action="{{ route('admin.pengiriman.batalkan', $pengiriman) }}" method="POST" class="inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="text-red-600 hover:text-red-800" 
                        onclick="return confirm('Apakah Anda yakin ingin membatalkan pengiriman?')"
                        aria-label="Batalkan pengiriman">
                        <i class="fas fa-times-circle"></i>
                      </button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="py-4 text-center">Tidak ada data pengiriman</td>
              </tr>
            @endforelse
          </tbody>
        </table>

        @if($daftarPengiriman->hasPages())
          <div class="mt-4">
            {{ $daftarPengiriman->links() }}
          </div>
        @endif
      </div>
    </main>
  </div>
@endsection