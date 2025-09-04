@extends('admin.layouts')

@section('content')
<!-- Main Content -->
<div class="flex-1 flex flex-col overflow-y-auto">
  <!-- Users List -->
  <main class="p-6 bg-[#f9f6f2] flex-1">
    <!-- Header -->
    <div class="mb-8">
      <h1 class="text-3xl font-extrabold text-[#7a6651]">Manajemen Pelanggan</h1>
      <p class="text-[#a89f91]">Kelola data pelanggan toko Anda</p>
    </div>

    <div class="bg-white rounded-lg shadow-md border border-[#ffe8cc] p-6 max-w-7xl mx-auto">
      <!-- Search -->
      <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div class="w-full md:w-64">
          <div class="relative">
            <input type="text" id="searchInput" placeholder="Cari pelanggan..." 
              class="w-full pl-10 pr-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42] placeholder-[#a89f91]">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="h-5 w-5 text-[#a89f91]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </div>
          </div>
        </div>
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

      <!-- Users Table -->
      <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg shadow-md border border-[#ffe8cc]">
          <thead class="bg-[#f9f6f2]">
            <tr>
              <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">No</th>
              <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Foto</th>
              <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Nama</th>
              <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Email</th>
              <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Telepon</th>
              <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Jenis Kelamin</th>
              <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Alamat</th>
              <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Tanggal Lahir</th>
              <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Lokasi</th>
            </tr>
          </thead>
          <tbody id="userTableBody" class="divide-y divide-[#e0b36a]">
            @foreach($pelanggan as $index => $cust)
            <tr class="hover:bg-[#f9f6f2]">
              <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">{{ $index + 1 }}</td>
              <td class="py-4 px-6 whitespace-nowrap">
                @if($cust->foto_profil)
                  <img src="{{ asset('storage/'.$cust->foto_profil) }}" alt="Foto Profil" class="w-10 h-10 rounded-full object-cover border border-[#e0b36a]">
                @else
                  <div class="w-10 h-10 rounded-full border border-[#e0b36a] bg-[#f9f6f2] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#a89f91]" viewBox="0 0 20 20" fill="currentColor">
                      <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                    </svg>
                  </div>
                @endif
              </td>
              <td class="py-4 px-6 whitespace-nowrap text-sm font-medium text-[#5a4a42]">{{ $cust->pengguna->nama ?? '-' }}</td>
              <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">{{ $cust->pengguna->email ?? '-' }}</td>
              <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">{{ $cust->telepon ?? '-' }}</td>
              <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">
                @switch($cust->jenis_kelamin)
                  @case('pria') 
                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">Laki-laki</span>
                    @break
                  @case('wanita') 
                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-pink-100 text-pink-800">Perempuan</span>
                    @break
                  @case('lainnya') 
                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-800">Lainnya</span>
                    @break
                  @default 
                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-800">-</span>
                @endswitch
              </td>
              <td class="py-4 px-6 text-sm text-[#5a4a42] max-w-xs">
                <div class="truncate" title="{{ $cust->alamat ?? '-' }}">
                  {{ $cust->alamat ?? '-' }}
                </div>
                @if($cust->alamat_alternatif)
                  <div class="text-xs text-[#a89f91] mt-1 truncate" title="Alt: {{ $cust->alamat_alternatif }}">
                    Alt: {{ $cust->alamat_alternatif }}
                  </div>
                @endif
              </td>
              <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">
                {{ $cust->tanggal_lahir ? \Carbon\Carbon::parse($cust->tanggal_lahir)->format('d M Y') : '-' }}
              </td>
              <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">
                @if($cust->kota || $cust->provinsi)
                  <div>{{ $cust->kota }}</div>
                  <div class="text-xs text-[#a89f91]">{{ $cust->provinsi }}</div>
                @else
                  -
                @endif
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Empty State -->
      @if($pelanggan->isEmpty())
        <div class="text-center py-12">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-[#a89f91]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
          </svg>
          <h3 class="mt-2 text-lg font-medium text-[#7a6651]">Tidak ada data pelanggan</h3>
          <p class="mt-1 text-sm text-[#a89f91]">Belum ada pelanggan yang terdaftar dalam sistem.</p>
        </div>
      @endif

      <!-- Pagination -->
      <div class="mt-6">
        {{ $pelanggan->links() }}
      </div>
    </div>
  </main>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
  $(document).ready(function() {
    // Search functionality
    $('#searchInput').on('keyup', function() {
      const value = $(this).val().toLowerCase();
      $('#userTableBody tr').filter(function() {
        const name = $(this).find('td:nth-child(3)').text().toLowerCase();
        const email = $(this).find('td:nth-child(4)').text().toLowerCase();
        const telepon = $(this).find('td:nth-child(5)').text().toLowerCase();
        
        $(this).toggle(name.includes(value) || email.includes(value) || telepon.includes(value));
      });
    });
  });
</script>
@endsection