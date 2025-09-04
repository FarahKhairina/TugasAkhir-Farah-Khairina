<?php

use App\Http\Controllers\BuktiTransaksi;
use App\Http\Controllers\StokController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriProdukController;
use App\Http\Controllers\DiskonController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ManajemenPesananController;
use App\Http\Controllers\Utama\AuthController;
use App\Http\Controllers\Utama\ProdukwebController;
use App\Http\Controllers\Utama\KeranjangController;
use App\Http\Controllers\Utama\CheckoutController;
use App\Http\Controllers\Utama\LandingPageController;
use App\Http\Controllers\Utama\PembayaranController;
use App\Http\Controllers\Utama\PesananController;
use App\Http\Controllers\Utama\RiwayatTransaksiController;
use App\Http\Controllers\Utama\ProfilController;
use App\Http\Controllers\Utama\RegistrasiController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    // Authentication Routes
    Route::get('/register', [RegistrasiController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegistrasiController::class, 'register'])->name('register.submit');

    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // Password Reset Routes
    Route::get('/forgot-password', [App\Http\Controllers\Utama\ForgotPasswordController::class, 'showForgotPasswordForm'])->name('forgot.password');
    Route::post('/forgot-password', [App\Http\Controllers\Utama\ForgotPasswordController::class, 'sendResetCode'])->name('password.email');
    Route::post('/verify-reset-code', [App\Http\Controllers\Utama\ForgotPasswordController::class, 'verifyResetCode'])->name('password.verify');
    Route::get('/reset-password', [App\Http\Controllers\Utama\ForgotPasswordController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [App\Http\Controllers\Utama\ForgotPasswordController::class, 'resetPassword'])->name('password.update');

    // Test route
    Route::get('/test-forgot-password', function () {
        return view('tokoonline.test-forgot-password');
    })->name('test.forgot.password');
});

// Frontend Routes yang bisa diakses tanpa login
Route::get('/', [LandingPageController::class, 'index'])->name('beranda');
//Route::get('/', function () {return view('tokoonline.home');})->name('tokoonline.home');
//Route::get('/home', function () {return view('tokoonline.home');});
Route::get('/about', function () {
    return view('tokoonline.about');
})->name('tokoonline.about');
Route::get('/contactus', function () {
    return view('tokoonline.contactus');
})->name('tokoonline.contactus');
Route::get('/produk', [ProdukwebController::class, 'index'])->name('tokoonline.produk');

Route::prefix('produk')->group(function () {
    Route::get('/filter', [ProdukwebController::class, 'filter'])->name('products.filter');
    Route::get('/{slug}', [ProdukwebController::class, 'show'])->name('tokoonline.detilproduk');
});

Route::middleware(['auth'])->group(function () {
    // Authentication
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profile Routes
    Route::get('/profile', [ProfilController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfilController::class, 'update'])->name('profile.update');

    // Keranjang Belanja
    Route::prefix('keranjang')->group(function () {
        Route::get('/', [KeranjangController::class, 'index'])->name('tokoonline.keranjang');
        Route::post('/', [KeranjangController::class, 'store'])->name('keranjang.tambah');
        Route::put('/update/{id}', [KeranjangController::class, 'update'])->name('keranjang.update');
        Route::delete('/hapus/{id}', [KeranjangController::class, 'destroy'])->name('keranjang.hapus');
    });

    Route::prefix('Checkout')->group(function () {
        Route::get('/', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/', [CheckoutController::class, 'store'])->name('checkout.store');
        Route::post('/calculate-shipping', [CheckoutController::class, 'calculateShipping']);
    });
    Route::prefix('pembayaran')->group(function () {
        /* Route::get('/', [CheckoutController::class, 'show'])->name('pembayaran.index');
        Route::post('/', [CheckoutController::class, 'store'])->name('pembayaran.store');
       // Route::get('/get-cities/{provinceId}', [CheckoutController::class, 'getCities']);
        Route::get('/cities/{provinceId}', [CheckoutController::class, 'getCities']);
        Route::post('/calculate-shipping', [CheckoutController::class, 'calculateShipping']); */
    });
    Route::get('/konfirmasi/{kode_pesanan}', [PesananController::class, 'konfirmasi'])->name('pesanan.konfirmasi');

    // Rute untuk pembayaran
    Route::get('/pembayaran/{kode_pesanan}', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');

    // Rute untuk status pesanan
    Route::get('/pesanan/{kode_pesanan}', [PesananController::class, 'status'])->name('pesanan.status');
    Route::post('/pesanan/{kode_pesanan}/selesai', [PesananController::class, 'selesai'])->name('pesanan.selesai');
    Route::get('/pesanan/{kode_pesanan}/invoice', [PesananController::class, 'invoice'])->name('pesanan.invoice');

    Route::middleware(['auth'])->group(function () {
        Route::get('/riwayat-transaksi', [RiwayatTransaksiController::class, 'index'])->name('riwayat.transaksi');
        Route::get('/riwayat-transaksi/{id}', [RiwayatTransaksiController::class, 'detail'])->name('riwayat.transaksi.detail');
        Route::post('/riwayat-transaksi/{id}/cancel', [RiwayatTransaksiController::class, 'cancel'])->name('riwayat.transaksi.cancel');
    });

    // Order Related Routes
    Route::get('/transaksi', function () {
        return view('tokoonline.resitransaksi');
    })->name('tokoonline.resitransaksi');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    // Redirect root /admin
    Route::get('/', function () {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('admin.login');
    });

    // Auth routes (hanya untuk guest)
    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [AdminAuthController::class, 'login'])->name('login.submit');
    });

    // Protected routes (harus auth DAN admin)
    Route::middleware(['auth:admin', 'admin.role'])->group(function () {
        Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Products Management - menggunakan 'produk' sebagai path utama
        Route::prefix('produk')->name('produk.')->middleware(['auth'])->group(function () {
            // Route utama
            Route::get('/', [ProdukController::class, 'index'])->name('index');
            Route::get('/buat', [ProdukController::class, 'create'])->name('create');
            Route::post('/', [ProdukController::class, 'store'])->name('store');
            Route::get('/{produk}/edit', [ProdukController::class, 'edit'])->name('edit');
            Route::put('/{produk}', [ProdukController::class, 'update'])->name('update');
            Route::delete('/{produk}', [ProdukController::class, 'destroy'])->name('destroy');
            Route::get('/sampah', [ProdukController::class, 'trash'])->name('trash');
            Route::put('/{id}/pulihkan', [ProdukController::class, 'restore'])->name('restore');
            Route::get('/cari', [ProdukController::class, 'search'])->name('search');
            Route::delete('/{produk}/gambar/{gambar}', [ProdukController::class, 'hapusGambar'])
                ->name('hapusGambar');
        });
        // Stok Management - menggunakan 'stok' sebagai path utama
        Route::prefix('stok')->name('stok.')->group(function () {
            Route::get('/', [StokController::class, 'index'])->name('index');
            Route::post('/update', [StokController::class, 'update'])->name('update');
        });
        // Kategori Produk - menggunakan 'kategori-produk' sebagai path utama
        Route::prefix('kategori-produk')->name('kategori-produk.')->group(function () {
            Route::get('/', [KategoriProdukController::class, 'index'])->name('index');
            Route::post('/', [KategoriProdukController::class, 'store'])->name('store');
            Route::get('/{kategori}/edit', [KategoriProdukController::class, 'edit'])->name('edit');
            Route::put('/{kategori}', [KategoriProdukController::class, 'update'])->name('update');
            Route::delete('/{kategori}', [KategoriProdukController::class, 'destroy'])->name('destroy');

            // AJAX Routes
            Route::get('/get-parents', [KategoriProdukController::class, 'getParentCategories'])->name('get-parents');
            Route::get('/{id}/children', [KategoriProdukController::class, 'getChildCategories'])->name('children');
        });
        // Diskon Management - menggunakan 'diskon' sebagai path utama
        Route::prefix('diskon')->name('diskon.')->middleware(['auth'])->group(function () {
            Route::get('/', [DiskonController::class, 'index'])->name('index');
            Route::post('/', [DiskonController::class, 'store'])->name('store');
            Route::put('/{diskon}', [DiskonController::class, 'update'])->name('update');
            Route::delete('/{diskon}', [DiskonController::class, 'destroy'])->name('destroy');
        });
        // Bukti Transaksi - menggunakan 'bukti transaksi' sebagai path utama
        Route::prefix('buktitransaksi')->name('buktitransaksi.')->group(function () {
            Route::get('/', [BuktiTransaksi::class, 'index'])->name('index');
            Route::post('/buktitransaksi/verify/{id}', [BuktiTransaksi::class, 'verify'])->name('admin.buktitransaksi.verify');
            //Route::post('/update', [StokController::class, 'update'])->name('update');
        });
        // manajemen Pesanan - menggunakan 'manajemen-pesanan' sebagai path utama
        Route::prefix('manajemen-pesanan')->name('manajemen-pesanan.')->middleware(['auth'])->group(function () {
            Route::get('/', [ManajemenPesananController::class, 'index'])->name('index');
            Route::get('/{order}', [ManajemenPesananController::class, 'show'])->name('pesanan.show');
            Route::put('/{id}/update-status', [ManajemenPesananController::class, 'updateStatus'])->name('update-status');
            Route::get('/admin/invoice/{id}', [ManajemenPesananController::class, 'showInvoice'])->name('invoice.show');
        });
        // manajemen Laporan - menggunakan 'laporan' sebagai path utama
        Route::prefix('laporan')->name('laporan.')->middleware(['auth'])->group(function () {
            Route::get('/', [LaporanController::class, 'index'])->name('index');
            Route::get('/filter', [LaporanController::class, 'filter'])->name('filter');
            Route::get('/export', [LaporanController::class, 'export'])->name('export');
        });

        /* // Shipping Management
        Route::get('pengiriman', [PengirimanController::class, 'index'])->name('pengiriman');
        Route::put('pengiriman/{pengiriman}/update-status', [PengirimanController::class, 'updateStatus'])
            ->name('pengiriman.update-status');
        Route::delete('pengiriman/{pengiriman}', [PengirimanController::class, 'batalkan'])
            ->name('pengiriman.batalkan'); */




        // Customers Management
        Route::prefix('pelanggan')->name('pelanggan.')->group(function () {
            Route::get('/', [PelangganController::class, 'index'])->name('index');
        });
    });
});

// Test route untuk debugging forgot password
Route::get('/test-forgot-password', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'Test endpoint berfungsi',
        'timestamp' => now()
    ]);
})->name('test.forgot.password');
