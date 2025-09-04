@extends('admin.layouts')
@section('content')
  <!-- Main Content -->
  <div class="flex-1 flex flex-col overflow-y-auto">
    <!-- Transactions List -->
    <main class="p-6 bg-[#f3ede5] flex-1">
      <div class="bg-white rounded-lg shadow p-6 max-w-7xl mx-auto">
        <table class="w-full border border-[#c9bba3] rounded">
          <thead class="bg-[#d9cfc1] text-[#7a6651] font-semibold">
            <tr>
              <th class="py-3 px-4 border-b border-[#c9bba3] text-left">Kode Pesanan</th>
              <th class="py-3 px-4 border-b border-[#c9bba3] text-left">Nama Pembeli</th>
              <th class="py-3 px-4 border-b border-[#c9bba3] text-left">Total Pembayaran</th>
              <th class="py-3 px-4 border-b border-[#c9bba3] text-left">Metode Pembayaran</th>
              <th class="py-3 px-4 border-b border-[#c9bba3] text-left">Status</th>
              <th class="py-3 px-4 border-b border-[#c9bba3] text-left">Tanggal Pembayaran</th>
              <th class="py-3 px-4 border-b border-[#c9bba3] text-center">Aksi</th>
            </tr>
          </thead>
          <tbody class="text-[#5a4a42]">
            <tr class="border-b border-[#e3dcd3] hover:bg-[#f9f6f2] cursor-pointer">
              <td class="py-3 px-4">#123456</td>
              <td class="py-3 px-4">John Doe</td>
              <td class="py-3 px-4">Rp1.200.000</td>
              <td class="py-3 px-4">Transfer Bank</td>
              <td class="py-3 px-4">Lunas</td>
              <td class="py-3 px-4">2024-06-15</td>
              <td class="py-3 px-4 text-center space-x-2">
                <button class="text-green-600 hover:text-green-800" aria-label="Proses pesanan #123456">
                  <i class="fas fa-check-circle"></i>
                </button>
                <button class="text-red-600 hover:text-red-800" aria-label="Batalkan pesanan #123456">
                  <i class="fas fa-times-circle"></i>
                </button>
              </td>
            </tr>
            <tr class="border-b border-[#e3dcd3] hover:bg-[#f9f6f2] cursor-pointer">
              <td class="py-3 px-4">#123457</td>
              <td class="py-3 px-4">Jane Smith</td>
              <td class="py-3 px-4">Rp850.000</td>
              <td class="py-3 px-4">Kartu Kredit</td>
              <td class="py-3 px-4">Lunas</td>
              <td class="py-3 px-4">2024-06-14</td>
              <td class="py-3 px-4 text-center space-x-2">
                <button class="text-green-600 hover:text-green-800" aria-label="Proses pesanan #123457">
                  <i class="fas fa-check-circle"></i>
                </button>
                <button class="text-red-600 hover:text-red-800" aria-label="Batalkan pesanan #123457">
                  <i class="fas fa-times-circle"></i>
                </button>
              </td>
            </tr>
            <tr class="hover:bg-[#f9f6f2] cursor-pointer">
              <td class="py-3 px-4">#123458</td>
              <td class="py-3 px-4">Michael Lee</td>
              <td class="py-3 px-4">Rp2.500.000</td>
              <td class="py-3 px-4">COD</td>
              <td class="py-3 px-4">Belum Lunas</td>
              <td class="py-3 px-4">2024-06-13</td>
              <td class="py-3 px-4 text-center space-x-2">
                <button class="text-green-600 hover:text-green-800" aria-label="Proses pesanan #123458">
                  <i class="fas fa-check-circle"></i>
                </button>
                <button class="text-red-600 hover:text-red-800" aria-label="Batalkan pesanan #123458">
                  <i class="fas fa-times-circle"></i>
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </main>
  </div>
@endsection