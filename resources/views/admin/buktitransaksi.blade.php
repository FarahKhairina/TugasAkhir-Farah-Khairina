@extends('admin.layouts')

@section('content')
<!-- Main Content -->
<div class="flex-1 flex flex-col overflow-y-auto">
  <!-- Verification Content -->
  <main class="p-6 bg-[#f9f6f2] flex-1">
    <!-- Header -->
    <div class="mb-8">
      <h1 class="text-3xl font-extrabold text-[#7a6651]">Verifikasi Bukti Transaksi</h1>
      <p class="text-[#a89f91]">Kelola verifikasi pembayaran pelanggan toko Anda</p>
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
        <form method="GET" action="" class="w-full md:w-auto">
          <select name="status" onchange="this.form.submit()"
                  class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42]">
            <option value="">Semua Status</option>
            <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu Verifikasi</option>
            <option value="terverifikasi" {{ request('status') == 'terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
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

      <!-- Daftar Bukti Transaksi -->
      <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg shadow-md border border-[#ffe8cc]">
          <thead class="bg-[#f9f6f2]">
            <tr>
              <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Kode Pesanan</th>
              <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Tanggal Transfer</th>
              <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Nama Pengirim</th>
              <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-center text-xs font-medium text-[#7a6651] uppercase tracking-wider">Jumlah Transfer</th>
              <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-center text-xs font-medium text-[#7a6651] uppercase tracking-wider">Bukti Transfer</th>
              <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-center text-xs font-medium text-[#7a6651] uppercase tracking-wider">Status</th>
              <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-center text-xs font-medium text-[#7a6651] uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#e0b36a]">
            @foreach($pembayarans as $pembayaran)
            <tr class="hover:bg-[#f9f6f2]">
              <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">{{ $pembayaran->pesanan->kode_pesanan ?? '-' }}</td>
              <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">{{ $pembayaran->created_at->format('d M Y H:i') }}</td>
              <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">{{ $pembayaran->pesanan->pengguna->nama ?? '-' }}</td>
              <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42] text-center">Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}</td>
              <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42] text-center">
                @if($pembayaran->bukti_pembayaran)
                <button onclick="openImageModal('{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}')" 
                        class="text-[#faa337] hover:text-[#e6952e] underline">
                  Lihat Bukti
                </button>
                @else
                -
                @endif
              </td>
              <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42] text-center">
                @if($pembayaran->status == 'terverifikasi')
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                  Terverifikasi
                </span>
                @elseif($pembayaran->status == 'ditolak')
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                  Ditolak
                </span>
                @if($pembayaran->alasan_penolakan)
                <div class="text-xs text-[#a89f91] mt-1">{{ $pembayaran->alasan_penolakan }}</div>
                @endif
                @else
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                  Menunggu Verifikasi
                </span>
                @endif
              </td>
              <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42] text-center space-x-2">
                @if($pembayaran->status == 'menunggu')
                <button onclick="verifyPayment('{{ $pembayaran->id }}', 'approve')" 
                        class="px-3 py-1 bg-green-500 text-white rounded hover:bg-green-600 text-sm">
                  <i class="fas fa-check mr-1"></i> Setujui
                </button>
                <button onclick="verifyPayment('{{ $pembayaran->id }}', 'reject')" 
                        class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 text-sm">
                  <i class="fas fa-times mr-1"></i> Tolak
                </button>
                @else
                <span class="text-[#a89f91] text-sm">
                  Diverifikasi pada {{ $pembayaran->updated_at->format('d M Y H:i') }}
                </span>
                @endif
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Empty State -->
      @if($pembayarans->isEmpty())
        <div class="text-center py-12">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-[#a89f91]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
          </svg>
          <h3 class="mt-2 text-lg font-medium text-[#7a6651]">Tidak ada data pembayaran</h3>
          <p class="mt-1 text-sm text-[#a89f91]">Belum ada pembayaran yang tercatat dalam sistem.</p>
        </div>
      @endif

      <!-- Pagination -->
      <div class="mt-6">
        {{ $pembayarans->appends(request()->query())->links() }}
      </div>
    </div>
  </main>
</div>

<!-- Modal untuk menampilkan gambar bukti transfer -->
<div id="imageModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">
  <div class="bg-white rounded-lg shadow-md border border-[#ffe8cc] p-6 max-w-4xl max-h-screen overflow-auto">
    <div class="flex justify-between items-center mb-4">
      <h3 class="text-lg font-bold text-[#7a6651]">Bukti Transfer</h3>
      <button onclick="closeImageModal()" class="text-[#a89f91] hover:text-[#7a6651]">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>
    <img id="modalImage" src="" alt="Bukti Transfer" class="max-w-full max-h-[80vh] mx-auto">
    <div class="mt-4 flex justify-end">
      <button onclick="closeImageModal()" class="px-4 py-2 bg-[#7a6651] text-white rounded-lg hover:bg-[#5a4a42]">
        Tutup
      </button>
    </div>
  </div>
</div>

<!-- Modal untuk verifikasi -->
<div id="verifyModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">
  <form id="verifyForm" method="POST" action="">
    @csrf
    <div class="bg-white rounded-lg shadow-md border border-[#ffe8cc] p-6 max-w-md w-full">
      <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-bold text-[#7a6651]" id="verifyModalTitle">Verifikasi Pembayaran</h3>
        <button type="button" onclick="closeVerifyModal()" class="text-[#a89f91] hover:text-[#7a6651]">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
      <div id="verifyModalContent">
        <p id="verifyModalText" class="text-[#5a4a42]">Apakah Anda yakin ingin memverifikasi pembayaran ini?</p>
        <div id="rejectReasonContainer" class="mt-3 hidden">
          <label for="rejectReason" class="block text-sm font-medium text-[#7a6651] mb-1">Alasan Penolakan</label>
          <textarea id="rejectReason" name="reject_reason" rows="3" class="w-full px-3 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42]"></textarea>
        </div>
      </div>
      <div class="mt-6 flex justify-end space-x-3">
        <button type="button" onclick="closeVerifyModal()" class="px-4 py-2 border border-[#e0b36a] text-[#7a6651] rounded-lg hover:bg-[#f9f6f2]">
          Batal
        </button>
        <button type="submit" class="px-4 py-2 bg-[#7a6651] text-white rounded-lg hover:bg-[#5a4a42]" id="verifyModalConfirmBtn">
          Konfirmasi
        </button>
      </div>
    </div>
  </form>
</div>

<script>
  // Variabel global untuk menyimpan data verifikasi
  let currentPaymentId = '';
  let currentAction = '';
  
  // Fungsi untuk membuka modal gambar
  function openImageModal(imageUrl) {
    document.getElementById('modalImage').src = imageUrl;
    document.getElementById('imageModal').classList.remove('hidden');
    document.getElementById('imageModal').classList.add('flex');
  }
  
  // Fungsi untuk menutup modal gambar
  function closeImageModal() {
    document.getElementById('imageModal').classList.add('hidden');
    document.getElementById('imageModal').classList.remove('flex');
  }
  
  // Fungsi untuk membuka modal verifikasi
  function verifyPayment(paymentId, action) {
    currentPaymentId = paymentId;
    currentAction = action;
    
    const modal = document.getElementById('verifyModal');
    const title = document.getElementById('verifyModalTitle');
    const text = document.getElementById('verifyModalText');
    const rejectContainer = document.getElementById('rejectReasonContainer');
    const confirmBtn = document.getElementById('verifyModalConfirmBtn');
    const form = document.getElementById('verifyForm');
    
    // Set form action
    form.action = `/admin/bukti-transaksi/verify/${paymentId}`;
    
    // Tambahkan input hidden untuk action
    if (!document.getElementById('actionInput')) {
      const actionInput = document.createElement('input');
      actionInput.type = 'hidden';
      actionInput.name = 'action';
      actionInput.id = 'actionInput';
      form.appendChild(actionInput);
    }
    document.getElementById('actionInput').value = action;
    
    if (action === 'approve') {
      title.textContent = 'Verifikasi Pembayaran';
      text.textContent = `Apakah Anda yakin ingin memverifikasi pembayaran ini?`;
      rejectContainer.classList.add('hidden');
      confirmBtn.textContent = 'Setujui';
      confirmBtn.classList.remove('bg-red-500', 'hover:bg-red-600');
      confirmBtn.classList.add('bg-[#7a6651]', 'hover:bg-[#5a4a42]');
    } else {
      title.textContent = 'Tolak Pembayaran';
      text.textContent = `Apakah Anda yakin ingin menolak pembayaran ini?`;
      rejectContainer.classList.remove('hidden');
      confirmBtn.textContent = 'Tolak';
      confirmBtn.classList.remove('bg-[#7a6651]', 'hover:bg-[#5a4a42]');
      confirmBtn.classList.add('bg-red-500', 'hover:bg-red-600');
    }
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }
  
  // Fungsi untuk menutup modal verifikasi
  function closeVerifyModal() {
    document.getElementById('verifyModal').classList.add('hidden');
    document.getElementById('verifyModal').classList.remove('flex');
    document.getElementById('rejectReason').value = '';
  }
</script>
@endsection