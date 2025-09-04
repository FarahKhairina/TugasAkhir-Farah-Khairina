@extends('admin.layouts')
@section('content')
  <!-- Main Content -->
  <div class="flex-1 flex flex-col overflow-y-auto">
    <!-- Add Product Form Horizontal -->
    <main class="p-6 bg-[#f3ede5] flex-1">
      <div class="bg-white rounded-lg shadow p-6 max-w-4xl mx-auto">
        <form id="addProductForm" class="space-y-6">
          <div class="grid grid-cols-3 gap-6 items-center">
            <label for="productName" class="text-[#7a6651] font-semibold">Nama Produk</label>
            <input
              type="text"
              id="productName"
              name="productName"
              placeholder="Masukkan nama produk"
              required
              class="col-span-2 px-4 py-2 border border-[#a89f91] rounded focus:outline-none focus:ring-2 focus:ring-[#a89f91] text-[#7a6651]"
            />
          </div>
          <div class="grid grid-cols-3 gap-6 items-center">
            <label for="productType" class="text-[#7a6651] font-semibold">Jenis Produk</label>
            <input
              type="text"
              id="productType"
              name="productType"
              placeholder="Masukkan jenis produk"
              required
              class="col-span-2 px-4 py-2 border border-[#a89f91] rounded focus:outline-none focus:ring-2 focus:ring-[#a89f91] text-[#7a6651]"
            />
          </div>
          <div class="grid grid-cols-3 gap-6 items-center">
            <label for="productCategory" class="text-[#7a6651] font-semibold">Kategori Produk</label>
            <select
              id="productCategory"
              name="productCategory"
              required
              class="col-span-2 px-4 py-2 border border-[#a89f91] rounded focus:outline-none focus:ring-2 focus:ring-[#a89f91] text-[#7a6651]"
            >
              <option value="" disabled selected>Pilih kategori produk</option>
              <option value="furniture">Furniture</option>
              <option value="bunga">Bunga</option>
              <option value="item-lainnya">Item Lainnya</option>
            </select>
          </div>
          <div class="grid grid-cols-3 gap-6 items-center">
            <label for="stock" class="text-[#7a6651] font-semibold">Jumlah Stok</label>
            <input
              type="number"
              id="stock"
              name="stock"
              min="0"
              placeholder="Masukkan jumlah stok"
              required
              class="col-span-2 px-4 py-2 border border-[#a89f91] rounded focus:outline-none focus:ring-2 focus:ring-[#a89f91] text-[#7a6651]"
            />
          </div>
          <div class="grid grid-cols-3 gap-6 items-center">
            <label for="costPrice" class="text-[#7a6651] font-semibold">Harga Modal</label>
            <input
              type="number"
              id="costPrice"
              name="costPrice"
              min="0"
              placeholder="Masukkan harga modal"
              required
              class="col-span-2 px-4 py-2 border border-[#a89f91] rounded focus:outline-none focus:ring-2 focus:ring-[#a89f91] text-[#7a6651]"
            />
          </div>
          <div class="grid grid-cols-3 gap-6 items-center">
            <label for="sellingPrice" class="text-[#7a6651] font-semibold">Harga Jual</label>
            <input
              type="number"
              id="sellingPrice"
              name="sellingPrice"
              min="0"
              placeholder="Masukkan harga jual"
              required
              class="col-span-2 px-4 py-2 border border-[#a89f91] rounded focus:outline-none focus:ring-2 focus:ring-[#a89f91] text-[#7a6651]"
            />
          </div>
          <div class="grid grid-cols-3 gap-6 items-start">
            <label for="productDescription" class="text-[#7a6651] font-semibold pt-2">Deskripsi Produk</label>
            <textarea
              id="productDescription"
              name="productDescription"
              rows="4"
              placeholder="Masukkan deskripsi produk"
              class="col-span-2 px-4 py-2 border border-[#a89f91] rounded focus:outline-none focus:ring-2 focus:ring-[#a89f91] text-[#7a6651]"
            ></textarea>
          </div>
          <div class="grid grid-cols-3 gap-6 items-center">
            <label for="productPhoto" class="text-[#7a6651] font-semibold">Foto Produk</label>
            <input
              type="file"
              id="productPhoto"
              name="productPhoto"
              accept="image/*"
              class="col-span-2 text-[#7a6651]"
            />
          </div>
          <div class="grid grid-cols-3 gap-6">
            <div></div>
            <button
              type="submit"
              class="bg-[#a89f91] text-white px-6 py-3 rounded-lg font-semibold hover:bg-[#7a6651] transition w-full"
            >
              Tambah Produk
            </button>
          </div>
        </form>
      </div>
    </main>
  </div>

  <script>
    const form = document.getElementById('addProductForm');
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = form.productName.value.trim();
      const type = form.productType.value.trim();
      const category = form.productCategory.value;
      const stock = form.stock.value;
      const costPrice = form.costPrice.value;
      const sellingPrice = form.sellingPrice.value;
      const description = form.productDescription.value.trim();
      const photo = form.productPhoto.files[0];

      if (!name || !type || !category || !stock || !costPrice || !sellingPrice) {
        alert('Mohon isi semua field yang wajib.');
        return;
      }
      // Placeholder for actual submission logic
      alert(`Produk "${name}" berhasil ditambahkan.`);
      form.reset();
    });
  </script>
@endsection