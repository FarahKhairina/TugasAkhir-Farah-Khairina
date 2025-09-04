<?php

namespace App\Http\Controllers\Utama;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Utama\Keranjang;
use App\Models\Utama\Pesanan;
use App\Models\Utama\ItemPesanan;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Utama\Pembayaran;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman checkout
     */
    public function index()
    {
        // Ambil item keranjang pengguna
        $keranjangItems = Keranjang::with('produk')
            ->where('pengguna_id', Auth::id())
            ->get();

        // Validasi keranjang tidak kosong
        if ($keranjangItems->isEmpty()) {
            return redirect()->route('tokoonline.keranjang')->with('error', 'Keranjang belanja Anda kosong.');
        }

        // Hitung total
        $subtotal = $keranjangItems->sum ('subtotal');//(function ($item) {
            //return ($item->produk->harga_diskon ?? $item->produk->harga_produk) * $item->jumlah;
       // });

        // Ongkos kirim default
        $ongkir = 10000; // Contoh flat rate, bisa diganti dengan perhitungan sesuai lokasi
        $total = $subtotal + $ongkir;

        // Ambil data pelanggan jika sudah ada
        $pelanggan = Pelanggan::where('pengguna_id', Auth::id())->first();

        return view('tokoonline.checkout', [
            'keranjangItems' => $keranjangItems,
            'subtotal' => $subtotal,
            'ongkir' => $ongkir,
            'total' => $total,
            'pelanggan' => $pelanggan,
        ]);
    }

    /**
     * Memproses data checkout
     */
    public function store(Request $request)
    {
        // Validasi data input
        $validated = $this->validateCheckoutRequest($request);

        // Mulai transaksi database
        return DB::transaction(function () use ($validated, $request) {
            // Ambil item keranjang pengguna
            $keranjangItems = Keranjang::with('produk')
                ->where('pengguna_id', Auth::id())
                ->get();

            // Validasi stok produk
            $this->validateProductStock($keranjangItems);

            // Hitung total
            $subtotal = $keranjangItems->sum('subtotal');
            $ongkir = $validated['ongkir'];
            $total = $subtotal + $ongkir;

            // Buat pesanan
            $pesanan = $this->createOrder($validated, $subtotal, $ongkir, $total);

            // Simpan item pesanan
            $this->createOrderItems($pesanan, $keranjangItems);

            // Update atau buat data pelanggan
            $this->updateOrCreateCustomer($validated);

            // Kosongkan keranjang
            Keranjang::where('pengguna_id', Auth::id())->delete();

            // Proses pembayaran COD jika dipilih
            if ($validated['metode_pembayaran'] === 'cod') {
                $this->processCodPayment($pesanan);
            }

            // Redirect ke halaman konfirmasi
            return redirect()->route('pesanan.konfirmasi', $pesanan->kode_pesanan)
                ->with('success', 'Pesanan berhasil dibuat!');
        });
    }

    /**
     * Validasi data checkout
     */
    protected function validateCheckoutRequest(Request $request)
    {
        $rules = [
            'nama' => 'required|string|max:100',
            'telepon' => 'required|string|max:20',
            'alamat' => 'required|string|max:255',
            'kota' => 'required|string|max:100',
            'provinsi' => 'required|string|max:100',
            'kode_pos' => 'required|string|max:10',
            'ekspedisi' => 'required|in:jne,tiki,pos,jnt',
            'layanan' => 'required|string|max:50',
            'metode_pembayaran' => 'required|in:transfer_bank,e_wallet,cod',
            'ongkir' => 'required|numeric|min:0',
            'catatan' => 'nullable|string|max:500',
        ];

        // Tambahan validasi untuk non-COD
        if ($request->metode_pembayaran !== 'cod') {
            $rules['email'] = 'required|email|max:100';
        }

        return $request->validate($rules);
    }

    /**
     * Validasi stok produk
     */
    protected function validateProductStock($keranjangItems)
    {
        foreach ($keranjangItems as $item) {
            $produk = $item->produk;
            if ($produk->stok < $item->jumlah) {
                throw ValidationException::withMessages([
                    'stok' => "Stok produk {$produk->nama} tidak mencukupi. Stok tersedia: {$produk->stok}"
                ]);
            }
        }
    }

    /**
     * Membuat pesanan baru
     */
    protected function createOrder(array $validated, $subtotal, $ongkir, $total)
    {
        $pesanan = new Pesanan();
        $pesanan->kode_pesanan = 'ORD-' . Str::upper(Str::random(8));
        $pesanan->pengguna_id = Auth::id();
        $pesanan->total_harga = $subtotal;
        //$pesanan->total_diskon = 0; // Bisa dihitung jika ada diskon
        $pesanan->ongkos_kirim = $ongkir;
        $pesanan->total_akhir = $total;
        $pesanan->status = $validated['metode_pembayaran'] === 'cod' ? 'diproses' : 'menunggu_pembayaran';
        $pesanan->metode_pembayaran = $validated['metode_pembayaran'];
        $pesanan->alamat_pengiriman = $this->formatAlamat($validated);
        $pesanan->catatan = $validated['catatan'] ?? null;
        $pesanan->ekspedisi = $validated['ekspedisi'];
        $pesanan->layanan_pengiriman = $validated['layanan'];
        $pesanan->save();

        return $pesanan;
    }
    
    /**
     * Format alamat pengiriman
     */
    protected function formatAlamat(array $data)
    {
        return implode(', ', [
            $data['alamat'],
            $data['kota'],
            $data['provinsi'],
            $data['kode_pos']
        ]);
    }

    /**
     * Membuat item pesanan
     */
protected function createOrderItems(Pesanan $pesanan, $keranjangItems)
{
    foreach ($keranjangItems as $item) {
        // Get prices from cart item
        $hargaNormal = $item->harga_produk;
        $hargaDiskon = $item->harga_diskon;
        
        // Determine which price to use
        $hargaSatuan = $hargaDiskon ?? $hargaNormal;
        
        // Calculate discount amount (if any)
        $diskonSatuan = 0;
        if ($hargaDiskon && $hargaDiskon < $hargaNormal) {
            $diskonSatuan = $hargaNormal - $hargaDiskon;
        }

        $itemPesanan = new ItemPesanan();
        $itemPesanan->pesanan_id = $pesanan->id;
        $itemPesanan->produk_id = $item->produk_id;
        $itemPesanan->nama_produk = $item->nama_produk;
        $itemPesanan->jumlah = $item->jumlah;
        $itemPesanan->harga_satuan = $hargaSatuan;
        //$itemPesanan->diskon_satuan = $diskonSatuan; // This is now the discount per unit
        $itemPesanan->subtotal = $hargaSatuan * $item->jumlah;
        $itemPesanan->save();

        // Update product stock
        if ($item->produk) {
            $item->produk->decrement('stok', $item->jumlah);
        }
    }
}

    /**
     * Update atau buat data pelanggan
     */
    protected function updateOrCreateCustomer(array $data)
    {
        Pelanggan::updateOrCreate(
            ['pengguna_id' => Auth::id()],
            [
                'telepon' => $data['telepon'],
                'alamat' => $data['alamat'],
                'kota' => $data['kota'],
                'provinsi' => $data['provinsi'],
                'kode_pos' => $data['kode_pos'],
            ]
        );
    }

    /**
     * Proses pembayaran COD
     */
    protected function processCodPayment(Pesanan $pesanan)
    {
        $pembayaran = new Pembayaran();
        $pembayaran->kode_pembayaran = 'COD-' . $pesanan->kode_pesanan;
        $pembayaran->metode = 'cod';
        $pembayaran->jumlah = $pesanan->total_akhir;
        $pembayaran->status = 'berhasil';
        $pembayaran->kode_transaksi = 'COD-' . time();
        $pesanan->pembayaran()->save($pembayaran);
    }

    /**
     * Hitung ongkos kirim (contoh sederhana)
     */
    public function calculateShipping(Request $request)
    {
        $request->validate([
            'kota' => 'required|string',
            'ekspedisi' => 'required|in:jne,tiki,pos,jnt',
            'layanan' => 'required|string',
        ]);

        // Contoh perhitungan ongkir sederhana
        $ongkir = 0;
        switch ($request->ekspedisi) {
            case 'jne':
                $ongkir = $request->layanan === 'reguler' ? 10000 : 20000;
                break;
            case 'sakura ekspedisi':
                $ongkir = $request->layanan === 'reguler' ? 12000 : 25000;
                break;
            case 'senghi ekspedisi':
                $ongkir = $request->layanan === 'reguler' ? 9000 : 15000;
                break;
            case 'jnt':
                $ongkir = $request->layanan === 'reguler' ? 11000 : 22000;
                break;
        }

        return response()->json([
            'ongkir' => $ongkir,
            'total' => $request->subtotal + $ongkir,
        ]);
    }
}