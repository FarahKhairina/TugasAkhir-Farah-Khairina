@extends('tokoonline.template')
@section('konten')

  <!-- Resi Transaksi -->
  <main class="container">
    <h1 class="receipt-title">Resi Transaksi</h1>
    <section>
      <h2>Informasi Pesanan</h2>
      <p><strong>Nomor Pesanan:</strong> #123456789</p>
      <p><strong>Tanggal:</strong> 2024-06-15</p>
      <p><strong>Nama Pelanggan:</strong> John Doe</p>
      <p><strong>Email:</strong> john.doe@example.com</p>
      <p><strong>Telepon:</strong> +62 812 3456 7890</p>
    </section>
    <section>
      <h2>Barang yang Dibeli</h2>
      <table>
        <thead>
          <tr>
            <th>Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Kursi Kayu Modern</td>
            <td>Rp120.000</td>
            <td>2</td>
            <td>Rp240.000</td>
          </tr>
          <tr>
            <td>Meja Makan Elegan</td>
            <td>Rp350.000</td>
            <td>1</td>
            <td>Rp350.000</td>
          </tr>
          <tr>
            <td>Pintu Kayu Klasik</td>
            <td>Rp220.000</td>
            <td>1</td>
            <td>Rp220.000</td>
          </tr>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="3">Total</td>
            <td>Rp810.000</td>
          </tr>
        </tfoot>
      </table>
    </section>
    <section>
      <h2>Alamat Pengiriman</h2>
      <p>John Doe</p>
      <p>Jl. Merpati No. 45</p>
      <p>Jakarta, Indonesia</p>
      <p>Kode Pos: 12345</p>
    </section>
    <section>
      <h2>Metode Pembayaran</h2>
      <p>Kartu Kredit (Visa)</p>
    </section>
  </main>



  <script>
    // Mobile menu toggle
    const menuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    menuButton.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
    });
    / User account menu toggle
const userAccountButton = document.getElementById('user-account-button');
const userAccountMenu = document.getElementById('user-account-menu');
userAccountButton.addEventListener('click', () => {
  userAccountMenu.classList.toggle('opacity-0');
  userAccountMenu.classList.toggle('invisible');
});
  </script>
@endsection