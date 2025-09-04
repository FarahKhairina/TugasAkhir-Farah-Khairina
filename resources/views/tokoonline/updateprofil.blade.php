@extends('tokoonline.template')

@section('konten')
<!-- Loading Overlay -->
<div id="loading-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center hidden">
  <div class="text-white text-center">
    <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-[#faa337] mx-auto mb-4"></div>
    <p class="text-lg font-semibold">Memproses...</p>
  </div>
</div>

<!-- Success Notification -->
@if(session('success'))
<div class="fixed top-4 right-4 z-50">
  <div class="bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center">
    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
    </svg>
    {{ session('success') }}
    <button onclick="this.parentElement.remove()" class="ml-4">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
      </svg>
    </button>
  </div>
</div>
@endif

<!-- Update Profile Form -->
<main class="max-w-7xl mx-auto px-6 py-12 text-[#5a4a42]">
  <h1 class="text-4xl font-extrabold mb-8 text-center">Update Profil</h1>
  
  <div class="bg-white rounded-lg shadow-md p-8 max-w-4xl mx-auto">
    @if($errors->any())
      <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-lg border border-red-300">
        <ul class="list-disc pl-5 space-y-1">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif
    
    <form id="updateProfileForm" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
      @csrf
      @method('PUT')
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Left Column -->
        <div class="space-y-6">
          <div>
            <label for="name" class="block mb-2 font-semibold text-[#7a6651]">Nama Lengkap</label>
            <input
              type="text"
              id="name"
              name="name"
              required
              placeholder="Nama lengkap Anda"
              class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#faa337] text-[#5a4a42]"
              value="{{ old('nama', $user->nama) }}"
            />
          </div>
          
          <div>
            <label for="email" class="block mb-2 font-semibold text-[#7a6651]">Email</label>
            <input
              type="email"
              id="email"
              name="email"
              required
              disabled
              class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg bg-[#f8f8f8] cursor-not-allowed text-[#5a4a42]"
              value="{{ $user->email }}"
            />
            <p class="text-sm text-[#a89f91] mt-1">Email tidak dapat diubah</p>
          </div>
          
          <div>
            <label for="tanggal_lahir" class="block mb-2 font-semibold text-[#7a6651]">Tanggal Lahir</label>
            <input
              type="date"
              id="tanggal_lahir"
              name="tanggal_lahir"
              class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#faa337] text-[#5a4a42]"
              value="{{ old('tanggal_lahir', optional($user->pelanggan)->tanggal_lahir ? \Carbon\Carbon::parse($user->pelanggan->tanggal_lahir)->format('Y-m-d') : '') }}"
            />
          </div>
          
          <div>
            <label for="jenis_kelamin" class="block mb-2 font-semibold text-[#7a6651]">Jenis Kelamin</label>
            <select
              id="jenis_kelamin"
              name="jenis_kelamin"
              class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#faa337] text-[#5a4a42]"
            >
              <option value="">Pilih Jenis Kelamin</option>
              <option value="pria" {{ old('jenis_kelamin', optional($user->pelanggan)->jenis_kelamin) == 'pria' ? 'selected' : '' }}>Laki-laki</option>
              <option value="wanita" {{ old('jenis_kelamin', optional($user->pelanggan)->jenis_kelamin) == 'wanita' ? 'selected' : '' }}>Perempuan</option>
              <option value="lainnya" {{ old('jenis_kelamin', optional($user->pelanggan)->jenis_kelamin) == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
          </div>
        </div>
        
        <!-- Right Column - Profile Photo -->
        <div class="flex flex-col items-center">
          <div class="mb-4">
            <label for="foto_profil" class="block mb-2 font-semibold text-[#7a6651] text-center">Foto Profil</label>
            <div class="relative w-32 h-32 rounded-full overflow-hidden border-4 border-[#faa337] shadow-md mx-auto">
              @if($user->pelanggan && $user->pelanggan->foto_profil)
                <img src="{{ asset('storage/' . $user->pelanggan->foto_profil) }}" 
                     alt="Foto profil" 
                     class="w-full h-full object-cover">
              @else
                <div class="w-full h-full flex items-center justify-center bg-[#ffe8cc] text-[#a89f91]">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                </div>
              @endif
            </div>
          </div>
          
          <div class="w-full">
            <input
              type="file"
              id="foto_profil"
              name="foto_profil"
              accept="image/*"
              class="block w-full text-sm text-[#5a4a42] file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#faa337] file:text-white hover:file:bg-[#e6952e]"
            />
            <p class="text-sm text-[#a89f91] mt-2 text-center">Ukuran maksimal 2MB. Format: JPG, PNG, JPEG</p>
          </div>
        </div>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label for="telepon" class="block mb-2 font-semibold text-[#7a6651]">Nomor Telepon</label>
          <input
            type="tel"
            id="telepon"
            name="telepon"
            placeholder="Contoh: 081234567890"
            class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#faa337] text-[#5a4a42]"
            value="{{ old('telepon', optional($user->pelanggan)->telepon) }}"
          />
        </div>
        
        <div>
          <label for="kode_pos" class="block mb-2 font-semibold text-[#7a6651]">Kode Pos</label>
          <input
            type="text"
            id="kode_pos"
            name="kode_pos"
            placeholder="Kode Pos"
            class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#faa337] text-[#5a4a42]"
            value="{{ old('kode_pos', optional($user->pelanggan)->kode_pos) }}"
          />
        </div>
      </div>
      
      <div>
        <label for="alamat" class="block mb-2 font-semibold text-[#7a6651]">Alamat</label>
        <textarea
          id="alamat"
          name="alamat"
          rows="3"
          placeholder="Alamat lengkap Anda"
          class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#faa337] text-[#5a4a42]"
        >{{ old('alamat', optional($user->pelanggan)->alamat) }}</textarea>
      </div>
      
      <div>
        <label for="alamat_alternatif" class="block mb-2 font-semibold text-[#7a6651]">Alamat Alternatif (Opsional)</label>
        <textarea
          id="alamat_alternatif"
          name="alamat_alternatif"
          rows="3"
          placeholder="Alamat alternatif tambahan"
          class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#faa337] text-[#5a4a42]"
        >{{ old('alamat_alternatif', optional($user->pelanggan)->alamat_alternatif) }}</textarea>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
          <label for="provinsi" class="block mb-2 font-semibold text-[#7a6651]">Provinsi</label>
          <input
            type="text"
            id="provinsi"
            name="provinsi"
            placeholder="Provinsi"
            class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#faa337] text-[#5a4a42]"
            value="{{ old('provinsi', optional($user->pelanggan)->provinsi) }}"
          />
        </div>
        
        <div>
          <label for="kota" class="block mb-2 font-semibold text-[#7a6651]">Kota/Kabupaten</label>
          <input
            type="text"
            id="kota"
            name="kota"
            placeholder="Kota/Kabupaten"
            class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#faa337] text-[#5a4a42]"
            value="{{ old('kota', optional($user->pelanggan)->kota) }}"
          />
        </div>
        
        <div>
          <label for="kecamatan" class="block mb-2 font-semibold text-[#7a6651]">Kecamatan</label>
          <input
            type="text"
            id="kecamatan"
            name="kecamatan"
            placeholder="Kecamatan"
            class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#faa337] text-[#5a4a42]"
            value="{{ old('kecamatan', optional($user->pelanggan)->kecamatan) }}"
          />
        </div>
      </div>
      
      <div class="pt-6">
        <button
          type="submit"
          id="submit-button"
          class="w-full bg-[#faa337] text-white font-semibold rounded-lg px-6 py-3 shadow-md hover:bg-[#e6952e] transition duration-300 flex items-center justify-center"
        >
          <span id="submit-text">Simpan Perubahan</span>
          <span id="submit-loading" class="hidden ml-2">
            <svg class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Memproses...
          </span>
        </button>
      </div>
    </form>
  </div>
</main>

<script>
  // Form submission with loading
  document.getElementById('updateProfileForm').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submit-button');
    const submitText = document.getElementById('submit-text');
    const submitLoading = document.getElementById('submit-loading');
    const loadingOverlay = document.getElementById('loading-overlay');
    
    // Show loading state
    submitText.classList.add('hidden');
    submitLoading.classList.remove('hidden');
    submitBtn.disabled = true;
    loadingOverlay.classList.remove('hidden');
  });

  // Preview photo before upload
  document.getElementById('foto_profil').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(event) {
        const imgPreview = document.querySelector('.w-32.h-32 img');
        if (imgPreview) {
          imgPreview.src = event.target.result;
        } else {
          const divPreview = document.querySelector('.w-32.h-32 div');
          divPreview.innerHTML = `<img src="${event.target.result}" class="w-full h-full object-cover">`;
        }
      }
      reader.readAsDataURL(file);
    }
  });
</script>
@endsection