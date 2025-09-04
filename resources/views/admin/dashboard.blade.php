@extends('admin.layouts')

@section('content')
  <!-- Main Content -->
  <div class="flex-1 flex flex-col overflow-y-auto">
    <!-- Dashboard Content -->
    <main class="p-6 bg-[#f9f6f2] flex-1">
      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-[#7a6651]">Dashboard Admin</h1>
        <p class="text-[#a89f91]">Ringkasan aktivitas toko Anda</p>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Total Produk -->
        <div class="bg-white rounded-lg shadow-md border border-[#ffe8cc] p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-[#a89f91]">Total Produk</p>
              <h3 class="text-2xl font-bold text-[#5a4a42]">{{ $totalProduk }}</h3>
            </div>
            <div class="p-3 rounded-full bg-[#f9f6f2] text-[#7a6651]">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
              </svg>
            </div>
          </div>
          <a href="{{ route('admin.produk.index') }}" class="mt-4 inline-block text-sm text-[#faa337] hover:underline">Lihat Semua</a>
        </div>

        <!-- Pesanan Baru -->
        <div class="bg-white rounded-lg shadow-md border border-[#ffe8cc] p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-[#a89f91]">Pesanan Baru</p>
              <h3 class="text-2xl font-bold text-[#5a4a42]">{{ $pesananBaru }}</h3>
            </div>
            <div class="p-3 rounded-full bg-[#fef3c7] text-[#faa337]">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
              </svg>
            </div>
          </div>
          <a href="{{ route('admin.manajemen-pesanan.index') }}?status=menunggu_pembayaran" class="mt-4 inline-block text-sm text-[#faa337] hover:underline">Lihat Semua</a>
        </div>

        <!-- Pelanggan Terdaftar -->
        <div class="bg-white rounded-lg shadow-md border border-[#ffe8cc] p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-[#a89f91]">Pelanggan Terdaftar</p>
              <h3 class="text-2xl font-bold text-[#5a4a42]">{{ $totalPelanggan }}</h3>
            </div>
            <div class="p-3 rounded-full bg-[#f9f6f2] text-[#7a6651]">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
              </svg>
            </div>
          </div>
          <a href="{{ route('admin.pelanggan.index') }}" class="mt-4 inline-block text-sm text-[#faa337] hover:underline">Lihat Semua</a>
        </div>
      </div>

      <!-- Pesanan Terbaru -->
      <section class="bg-white rounded-lg shadow-md border border-[#ffe8cc] p-6">
        <div class="flex justify-between items-center mb-6">
          <h2 class="text-xl font-semibold text-[#7a6651]">Pesanan Terbaru</h2>
          <a href="{{ route('admin.manajemen-pesanan.index') }}" class="text-sm text-[#faa337] hover:underline">Lihat Semua</a>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full min-w-full divide-y divide-[#e0b36a]">
            <thead class="bg-[#f9f6f2]">
              <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">No. Pesanan</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Pelanggan</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Tanggal</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Status</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Total</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Aksi</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-[#e0b36a]">
              @forelse($pesananTerbaru as $pesanan)
                <tr class="hover:bg-[#f9f6f2]">
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-[#5a4a42]">#{{ $pesanan->kode_pesanan }}</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-[#5a4a42]">{{ $pesanan->nama }}</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-[#5a4a42]">{{ $pesanan->created_at->format('d M Y') }}</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                      @if($pesanan->status == 'menunggu_pembayaran') bg-[#fef3c7] text-[#faa337]
                      @elseif($pesanan->status == 'diproses') bg-blue-100 text-blue-800
                      @elseif($pesanan->status == 'dikirim') bg-purple-100 text-purple-800
                      @elseif($pesanan->status == 'selesai') bg-green-100 text-green-800
                      @else bg-red-100 text-red-800 @endif">
                      {{ str_replace('_', ' ', ucfirst($pesanan->status)) }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-[#5a4a42]">Rp{{ number_format($pesanan->total_akhir, 0, ',', '.') }}</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-[#5a4a42]">
                    <a href="{{ route('admin.manajemen-pesanan.index', $pesanan->id) }}" class="text-[#faa337] hover:text-[#e6952e]">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                      </svg>
                    </a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="px-6 py-4 text-center text-sm text-[#5a4a42]">Tidak ada pesanan terbaru</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    // Grafik Penjualan 7 Hari Terakhir
    const penjualanCtx = document.getElementById('penjualanChart').getContext('2d');
    const penjualanChart = new Chart(penjualanCtx, {
      type: 'line',
      data: {
        labels: {!! json_encode($grafikPenjualan['labels']) !!},
        datasets: [{
          label: 'Total Penjualan',
          data: {!! json_encode($grafikPenjualan['data']) !!},
          backgroundColor: 'rgba(250, 163, 55, 0.1)',
          borderColor: 'rgba(250, 163, 55, 1)',
          borderWidth: 2,
          tension: 0.1,
          fill: true
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'top',
            labels: {
              color: '#5a4a42'
            }
          },
          tooltip: {
            callbacks: {
              label: function(context) {
                return 'Rp' + context.raw.toLocaleString('id-ID');
              }
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              color: '#5a4a42',
              callback: function(value) {
                return 'Rp' + value.toLocaleString('id-ID');
              }
            },
            grid: {
              color: 'rgba(168, 159, 145, 0.1)'
            }
          },
          x: {
            ticks: {
              color: '#5a4a42'
            },
            grid: {
              color: 'rgba(168, 159, 145, 0.1)'
            }
          }
        }
      }
    });

    // Grafik Status Pesanan
    const statusPesananCtx = document.getElementById('statusPesananChart').getContext('2d');
    const statusPesananChart = new Chart(statusPesananCtx, {
      type: 'doughnut',
      data: {
        labels: {!! json_encode($statusPesanan['labels']) !!},
        datasets: [{
          data: {!! json_encode($statusPesanan['data']) !!},
          backgroundColor: [
            'rgba(250, 163, 55, 0.7)',  // menunggu pembayaran
            'rgba(59, 130, 246, 0.7)',  // diproses
            'rgba(139, 92, 246, 0.7)',  // dikirim
            'rgba(16, 185, 129, 0.7)',  // selesai
            'rgba(239, 68, 68, 0.7)'    // dibatalkan
          ],
          borderColor: [
            'rgba(250, 163, 55, 1)',
            'rgba(59, 130, 246, 1)',
            'rgba(139, 92, 246, 1)',
            'rgba(16, 185, 129, 1)',
            'rgba(239, 68, 68, 1)'
          ],
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'right',
            labels: {
              color: '#5a4a42'
            }
          },
          tooltip: {
            callbacks: {
              label: function(context) {
                const label = context.label || '';
                const value = context.raw || 0;
                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                const percentage = Math.round((value / total) * 100);
                return `${label}: ${value} (${percentage}%)`;
              }
            }
          }
        }
      }
    });
  </script>
@endpush