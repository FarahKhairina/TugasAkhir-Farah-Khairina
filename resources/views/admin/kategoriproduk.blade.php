@extends('admin.layouts')

@section('content')
<div class="flex-1 flex flex-col overflow-y-auto">
    <!-- Main Content -->
    <main class="p-6 bg-[#f9f6f2] flex-1">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-[#7a6651]">Manajemen Kategori Produk</h1>
            <p class="text-[#a89f91]">Kelola kategori produk toko Anda</p>
        </div>

        <div class="bg-white rounded-lg shadow-md border border-[#ffe8cc] p-6 max-w-7xl mx-auto">
            <!-- Search and Add Category -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                <div class="w-full md:w-64">
                    <div class="relative">
                        <input type="text" id="searchInput" placeholder="Cari kategori..." 
                            class="w-full pl-10 pr-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42] placeholder-[#a89f91]">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-[#a89f91]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
                
                <button id="showAddFormBtn" class="w-full md:w-auto bg-[#faa337] text-white px-6 py-2 rounded-lg font-semibold hover:bg-[#e6952e] transition flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    <span>Tambah Kategori</span>
                </button>
            </div>

            <!-- Notifications -->
            @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            @if(session('error'))
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            @if($errors->any()))
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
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

            <!-- Form Section -->
            <form id="formKategori" method="POST" action="{{ isset($kategori->id) ? route('admin.kategori-produk.update', $kategori->id) : route('admin.kategori-produk.store') }}" class="space-y-6 {{ !isset($kategori->id) && !$errors->any() ? 'hidden' : '' }}">
                @csrf
                @if(isset($kategori->id))
                    @method('PUT')
                @endif
                
                <input type="hidden" name="id" value="{{ $kategori->id ?? '' }}">
                
                <!-- Nama Kategori -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
                    <label for="nama" class="text-[#7a6651] font-semibold mt-2">Nama Kategori</label>
                    <div class="md:col-span-2">
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            value="{{ old('nama', $kategori->nama ?? '') }}"
                            placeholder="Masukkan nama kategori"
                            required
                            class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42]"
                        />
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
                    <label for="deskripsi" class="text-[#7a6651] font-semibold mt-2">Deskripsi</label>
                    <div class="md:col-span-2">
                        <textarea
                            id="deskripsi"
                            name="deskripsi"
                            rows="4"
                            placeholder="Masukkan deskripsi kategori"
                            class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42]"
                        >{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
                    </div>
                </div>

                <!-- Kategori Induk -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
                    <label for="kategori_induk_id" class="text-[#7a6651] font-semibold mt-2">Kategori Induk</label>
                    <div class="md:col-span-2">
                        <select
                            id="kategori_induk_id"
                            name="kategori_induk_id"
                            class="w-full px-4 py-2 border border-[#e0b36a] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#e0b36a] text-[#5a4a42]"
                        >
                            <option value="">-- Tanpa Kategori Induk --</option>
                            @foreach($allKategoris as $kat)
                                @if(!isset($kategori) || (isset($kategori) && $kategori->id !== $kat->id))
                                <option value="{{ $kat->id }}" {{ old('kategori_induk_id', $kategori->kategori_induk_id ?? '') == $kat->id ? 'selected' : '' }}>
                                    {{ $kat->nama }}
                                </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Status Aktif -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
                    <label class="text-[#7a6651] font-semibold mt-2">Status Kategori</label>
                    <div class="md:col-span-2 flex items-center">
                        <div class="flex items-center">
                            <input
                                type="checkbox"
                                id="is_aktif"
                                name="is_aktif"
                                value="1"
                                {{ old('is_aktif', isset($kategori->is_aktif) ? $kategori->is_aktif : true) ? 'checked' : '' }}
                                class="w-4 h-4 text-[#faa337] border-[#e0b36a] rounded focus:ring-[#e0b36a]"
                            />
                            <label for="is_aktif" class="ml-2 text-sm text-[#5a4a42]">Aktif</label>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-4">
                    <div></div>
                    <div class="md:col-span-2 flex flex-col sm:flex-row gap-4">
                        <button
                            type="submit"
                            class="bg-[#faa337] text-white px-6 py-3 rounded-lg font-semibold hover:bg-[#e6952e] transition flex-1 flex items-center justify-center gap-2"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>{{ isset($kategori->id) ? 'Update Kategori' : 'Simpan Kategori' }}</span>
                        </button>
                        <button
                            type="button"
                            id="cancelBtn"
                            class="bg-white border border-[#e0b36a] text-[#5a4a42] px-6 py-3 rounded-lg font-semibold hover:bg-[#f9f6f2] transition flex-1 flex items-center justify-center gap-2"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            <span>Batal</span>
                        </button>
                    </div>
                </div>
            </form>

            <!-- Categories Table -->
            <section class="mt-8">
                <h2 class="text-xl font-semibold text-[#7a6651] mb-4">Daftar Kategori</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white rounded-lg shadow-md border border-[#ffe8cc]">
                        <thead class="bg-[#f9f6f2]">
                            <tr>
                                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">No</th>
                                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Nama</th>
                                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Slug</th>
                                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Induk</th>
                                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-left text-xs font-medium text-[#7a6651] uppercase tracking-wider">Status</th>
                                <th scope="col" class="py-3 px-6 border-b border-[#e0b36a] text-center text-xs font-medium text-[#7a6651] uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="categoriesTableBody" class="divide-y divide-[#e0b36a]">
                            @forelse($kategoris as $index => $parent)
                            <tr class="bg-[#f9f6f2] hover:bg-[#f3ede5]" data-id="{{ $parent->id }}">
                                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">{{ $loop->iteration }}</td>
                                <td class="py-4 px-6 whitespace-nowrap text-sm font-medium text-[#5a4a42]">{{ $parent->nama }}</td>
                                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">{{ $parent->slug }}</td>
                                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">-</td>
                                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $parent->is_aktif ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $parent->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42] text-center">
                                    <div class="flex justify-center space-x-3">
                                        <button onclick="editCategory({{ $parent->id }})" class="text-[#faa337] hover:text-[#e6952e]">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <form action="{{ route('admin.kategori-produk.destroy', $parent->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @foreach($parent->children as $child)
                            <tr class="hover:bg-[#f9f6f2]" data-id="{{ $child->id }}">
                                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42] pl-10">{{ $loop->parent->iteration }}.{{ $loop->iteration }}</td>
                                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">{{ $child->nama }}</td>
                                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">{{ $child->slug }}</td>
                                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">{{ $parent->nama }}</td>
                                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42]">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $child->is_aktif ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $child->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap text-sm text-[#5a4a42] text-center">
                                    <div class="flex justify-center space-x-3">
                                        <button onclick="editCategory({{ $child->id }})" class="text-[#faa337] hover:text-[#e6952e]">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <form action="{{ route('admin.kategori-produk.destroy', $child->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            @empty
                            <tr>
                                <td colspan="6" class="py-4 px-6 text-center text-sm text-[#5a4a42]">Tidak ada data kategori</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        const $formKategori = $('#formKategori');
        const $showAddFormBtn = $('#showAddFormBtn');
        const $cancelBtn = $('#cancelBtn');

        // Cek apakah URL mengandung parameter edit (mode edit)
        const isEditMode = window.location.href.includes('/edit');

        // Atur tampilan awal form
        if (isEditMode || @json($errors->any())) {
            $formKategori.removeClass('hidden');
            $showAddFormBtn.html('<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" /></svg><span>Sembunyikan Form</span>');
        } else {
            $formKategori.addClass('hidden');
            $showAddFormBtn.html('<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg><span>Tambah Kategori</span>');
        }

        // Toggle form visibility
        $showAddFormBtn.on('click', function() {
            $formKategori.toggleClass('hidden');
            if ($formKategori.hasClass('hidden')) {
                $showAddFormBtn.html('<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg><span>Tambah Kategori</span>');
                // Jika bukan mode edit, reset form
                if (!isEditMode) {
                    $formKategori[0].reset();
                    // Hapus parameter edit dari URL jika ada
                    if (window.location.href.includes('/edit')) {
                        window.history.replaceState({}, document.title, "{{ route('admin.kategori-produk.index') }}");
                    }
                }
            } else {
                $showAddFormBtn.html('<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" /></svg><span>Sembunyikan Form</span>');
            }
        });

        // Cancel button
        $cancelBtn.on('click', function() {
            $formKategori.addClass('hidden');
            $showAddFormBtn.html('<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg><span>Tambah Kategori</span>');
            // Reset form jika bukan mode edit
            if (!isEditMode) {
                $formKategori[0].reset();
            }
            // Kembali ke URL tanpa parameter edit
            window.location.href = "{{ route('admin.kategori-produk.index') }}";
        });

        // Search functionality
        $('#searchInput').on('keyup', function() {
            const value = $(this).val().toLowerCase();
            $('#categoriesTableBody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });
    });

    function editCategory(id) {
        window.location.href = "{{ route('admin.kategori-produk.index') }}/" + id + "/edit";
    }
</script>
@endsection