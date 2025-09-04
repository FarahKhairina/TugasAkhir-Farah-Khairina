# Panduan Praktis: Cara Buat Fitur Lupa Password dari Nol

## 🎯 **Apa yang Akan Kita Buat?**

Fitur lupa password yang memungkinkan user:

1. Masukkan email → Dapat kode 6 digit via email
2. Masukkan kode → Verifikasi berhasil
3. Masukkan password baru → Password berhasil diubah

---

## 📋 **Persiapan yang Diperlukan**

### **Yang Harus Sudah Ada:**

-   ✅ Laravel project sudah jalan
-   ✅ Database MySQL sudah dibuat
-   ✅ User sudah bisa login (ada tabel users)

### **Yang Akan Kita Buat:**

-   🔧 Konfigurasi email untuk kirim kode
-   🗄️ Tabel baru untuk simpan kode reset
-   📝 File controller untuk handle logic
-   🎨 Halaman form lupa password
-   📧 Template email yang dikirim ke user
-   🛣️ Route untuk akses halaman

---

## 🚀 **LANGKAH 1: Setup Email Gmail**

### **1.1 Dapatkan Gmail App Password**

1. Buka [Google Account Settings](https://myaccount.google.com/)
2. Klik "Security" (Keamanan)
3. Aktifkan "2-Step Verification" jika belum
4. Klik "App passwords" (Kata sandi aplikasi)
5. Pilih "Mail" dan "Other (Custom name)"
6. Ketik nama: "Laravel App"
7. Klik "Generate"
8. **COPY password yang muncul** (16 karakter)

### **1.2 Update File .env**

Buka file `.env` di root project, cari bagian `MAIL_` dan ganti dengan:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=email_anda@gmail.com
MAIL_PASSWORD=abcd efgh ijkl mnop
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=email_anda@gmail.com
MAIL_FROM_NAME="Parfume BgOne"
```

**Ganti:**

-   `email_anda@gmail.com` → Email Gmail Anda
-   `abcd efgh ijkl mnop` → App password yang tadi di-copy

### **1.3 Clear Cache Laravel**

Buka terminal/command prompt, masuk ke folder project, lalu ketik:

```bash
php artisan config:clear
php artisan cache:clear
```

---

## 🗄️ **LANGKAH 2: Buat Tabel Database**

### **2.1 Buat File Migration**

Di terminal, ketik:

```bash
php artisan make:migration create_password_reset_tokens_table
```

### **2.2 Edit File Migration yang Baru Dibuat**

Buka file yang baru dibuat di folder `database/migrations/` (nama file akan ada tanggal)

Ganti isi file dengan:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary(); // Email sebagai primary key
            $table->string('token'); // Token unik untuk reset
            $table->string('reset_code', 6); // Kode 6 digit untuk verifikasi
            $table->timestamp('created_at')->nullable(); // Waktu pembuatan token
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_tokens');
    }
};
```

### **2.3 Jalankan Migration**

Di terminal, ketik:

```bash
php artisan migrate
```

**Hasil yang Diharapkan:** "DONE" atau "Migrated successfully"

---

## 📝 **LANGKAH 3: Buat Model**

### **3.1 Buat File Model**

Di terminal, ketik:

```bash
php artisan make:model PasswordResetToken
```

### **3.2 Edit File Model**

Buka file `app/Models/PasswordResetToken.php`, ganti isinya dengan:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasswordResetToken extends Model
{
    protected $table = 'password_reset_tokens';

    // Set primary key ke 'email' karena tabel tidak punya kolom 'id'
    protected $primaryKey = 'email';

    // Disable auto-incrementing karena email bukan auto-increment
    public $incrementing = false;

    // Set key type ke string karena email adalah string
    protected $keyType = 'string';

    protected $fillable = [
        'email',
        'token',
        'reset_code',
        'created_at'
    ];

    public $timestamps = false;
}
```

---

## 🎮 **LANGKAH 4: Buat Controller**

### **4.1 Buat File Controller**

Di terminal, ketik:

```bash
php artisan make:controller Utama/ForgotPasswordController
```

### **4.2 Edit File Controller**

Buka file `app/Http/Controllers/Utama/ForgotPasswordController.php`, ganti isinya dengan:

```php
<?php

namespace App\Http\Controllers\Utama;

use App\Http\Controllers\Controller;
use App\Mail\ResetPasswordMail;
use App\Models\PasswordResetToken;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ForgotPasswordController extends Controller
{
    // Method untuk menampilkan form lupa password
    public function showForgotPasswordForm()
    {
        try {
            Log::info('showForgotPasswordForm method called');

            if (!view()->exists('tokoonline.forgot-password')) {
                Log::error('View tokoonline.forgot-password does not exist');
                return response('View not found: tokoonline.forgot-password', 404);
            }

            if (!view()->exists('tokoonline.template')) {
                Log::error('Template tokoonline.template does not exist');
                return response('Template not found: tokoonline.template', 404);
            }

            Log::info('View and template exist, rendering...');
            return view('tokoonline.forgot-password');
        } catch (\Exception $e) {
            Log::error('Error showing forgot password form: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response('Error loading page: ' . $e->getMessage(), 500);
        }
    }

    // Method untuk mengirim kode reset password
    public function sendResetCode(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email'
            ], [
                'email.required' => 'Email wajib diisi',
                'email.email' => 'Format email tidak valid'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Cek apakah user exists
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Email tidak terdaftar dalam sistem'
                ], 404);
            }

            // Generate 6 digit reset code
            $resetCode = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

            // Generate unique token
            $token = Str::random(64);

            // Delete existing reset tokens untuk email ini
            PasswordResetToken::where('email', $request->email)->delete();

            // Create new reset token dengan expiry 1 menit
            $resetToken = PasswordResetToken::create([
                'email' => $request->email,
                'token' => $token,
                'reset_code' => $resetCode,
                'created_at' => now()
            ]);

            // Debug: Log token yang dibuat
            Log::info('Reset token created successfully', [
                'email' => $request->email,
                'token' => $token,
                'reset_code' => $resetCode,
                'created_at' => $resetToken->created_at
            ]);

            // Kirim email
            Mail::to($request->email)->send(new ResetPasswordMail($resetCode, $user->nama));

            return response()->json([
                'status' => 'success',
                'message' => 'Kode reset password telah dikirim ke email Anda',
                'email' => $request->email,
                'token' => $token
            ]);

        } catch (\Exception $e) {
            Log::error('Error sending reset code: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan server. Silakan coba lagi nanti.'
            ], 500);
        }
    }

    // Method untuk verifikasi kode reset
    public function verifyResetCode(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'token' => 'required',
                'reset_code' => 'required|digits:6'
            ], [
                'reset_code.required' => 'Kode verifikasi wajib diisi',
                'reset_code.digits' => 'Kode verifikasi harus 6 digit'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Debug: Log request data
            Log::info('Verifying reset code', [
                'email' => $request->email,
                'token' => $request->token,
                'reset_code' => $request->reset_code
            ]);

            // Cek apakah reset token exists dan valid (1 menit)
            $resetToken = PasswordResetToken::where('email', $request->email)
                ->where('token', $request->token)
                ->where('created_at', '>', now()->subMinutes(1)) // 1 menit
                ->first();

            if (!$resetToken) {
                Log::warning('Reset token not found or expired', [
                    'email' => $request->email,
                    'token' => $request->token,
                    'reset_code' => $request->reset_code,
                    'current_time' => now(),
                    'expiry_time' => now()->subMinutes(10)
                ]);

                return response()->json([
                    'status' => 'error',
                    'message' => 'Kode verifikasi sudah kadaluarsa atau tidak valid. Silakan request kode baru.'
                ], 400);
            }

            // Debug: Log token yang ditemukan
            Log::info('Reset token found', [
                'email' => $resetToken->email,
                'token' => $resetToken->token,
                'reset_code' => $resetToken->reset_code,
                'created_at' => $resetToken->created_at
            ]);

            // Cek apakah reset code cocok
            if ($resetToken->reset_code !== $request->reset_code) {
                Log::warning('Reset code mismatch', [
                    'provided_code' => $request->reset_code,
                    'stored_code' => $resetToken->reset_code
                ]);

                return response()->json([
                    'status' => 'error',
                    'message' => 'Kode verifikasi tidak valid'
                ], 400);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Kode verifikasi berhasil! Sekarang Anda dapat memasukkan password baru',
                'email' => $request->email,
                'token' => $request->token,
                'reset_code' => $request->reset_code
            ]);

        } catch (\Exception $e) {
            Log::error('Error verifying reset code: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan server. Silakan coba lagi nanti.'
            ], 500);
        }
    }

    // Method untuk reset password
    public function resetPassword(Request $request)
    {
        try {
            // Debug: Log request data
            Log::info('Reset password request received', [
                'email' => $request->email,
                'token' => $request->token,
                'reset_code' => $request->reset_code,
                'has_password' => !empty($request->password),
                'has_password_confirmation' => !empty($request->password_confirmation)
            ]);

            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'token' => 'required',
                'reset_code' => 'required|digits:6',
                'password' => 'required|min:6|confirmed'
            ], [
                'reset_code.required' => 'Kode verifikasi wajib diisi',
                'reset_code.digits' => 'Kode verifikasi harus 6 digit',
                'password.required' => 'Password baru wajib diisi',
                'password.min' => 'Password minimal 6 karakter',
                'password.confirmed' => 'Konfirmasi password tidak cocok'
            ]);

            if ($validator->fails()) {
                Log::warning('Validation failed for reset password', [
                    'errors' => $validator->errors()
                ]);

                return response()->json([
                    'status' => 'error',
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Cek apakah reset token exists dan valid (1 menit)
            $resetToken = PasswordResetToken::where('email', $request->email)
                ->where('token', $request->token)
                ->where('reset_code', $request->reset_code)
                ->where('created_at', '>', now()->subMinutes(1)) // 1 menit
                ->first();

            if (!$resetToken) {
                Log::warning('Reset token not found or expired for password reset', [
                    'email' => $request->email,
                    'token' => $request->token,
                    'reset_code' => $request->reset_code
                ]);

                return response()->json([
                    'status' => 'error',
                    'message' => 'Kode verifikasi sudah kadaluarsa atau tidak valid. Silakan request kode baru.'
                ], 400);
            }

            // Debug: Log token yang ditemukan
            Log::info('Reset token found for password reset', [
                'email' => $resetToken->email,
                'token' => $resetToken->token,
                'reset_code' => $resetToken->reset_code,
                'created_at' => $resetToken->created_at
            ]);

            // Update user password
            $user = User::where('email', $request->email)->first();
            if (!$user) {
                Log::warning('User not found for password reset', [
                    'email' => $request->email
                ]);

                return response()->json([
                    'status' => 'error',
                    'message' => 'User tidak ditemukan'
                ], 404);
            }

            // Debug: Log user yang ditemukan
            Log::info('User found for password reset', [
                'user_id' => $user->id,
                'email' => $user->email,
                'nama' => $user->nama ?? 'N/A'
            ]);

            // Update password
            $user->update([
                'password' => Hash::make($request->password)
            ]);

            Log::info('Password updated successfully', [
                'user_id' => $user->id,
                'email' => $user->email
            ]);

            // Delete used reset token
            $resetToken->delete();

            Log::info('Reset token deleted after successful password reset');

            return response()->json([
                'status' => 'success',
                'message' => 'Password berhasil direset! Silakan login dengan password baru Anda.'
            ]);

        } catch (\Exception $e) {
            Log::error('Error resetting password: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan server. Silakan coba lagi nanti.'
            ], 500);
        }
    }
}
```

---

## 📧 **LANGKAH 5: Buat Email Template**

### **5.1 Buat File Mail Class**

Di terminal, ketik:

```bash
php artisan make:mail ResetPasswordMail
```

### **5.2 Edit File Mail Class**

Buka file `app/Mail/ResetPasswordMail.php`, ganti isinya dengan:

```php
<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ResetPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public $resetCode;
    public $userName;

    public function __construct($resetCode, $userName)
    {
        $this->resetCode = $resetCode;
        $this->userName = $userName;
    }

    public function build()
    {
        return $this->view('emails.reset-password')
                    ->subject('Reset Password - Parfume BgOne');
    }
}
```

### **5.3 Buat File Email Template**

Buat file baru: `resources/views/emails/reset-password.blade.php`

Isi dengan:

```html
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Reset Password</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                line-height: 1.6;
                color: #333;
            }
            .container {
                max-width: 600px;
                margin: 0 auto;
                padding: 20px;
            }
            .header {
                background: #ffb22c;
                color: white;
                padding: 20px;
                text-align: center;
            }
            .content {
                background: #f9f9f9;
                padding: 20px;
            }
            .code {
                background: #ffb22c;
                color: white;
                padding: 15px;
                text-align: center;
                font-size: 24px;
                font-weight: bold;
                margin: 20px 0;
            }
            .footer {
                background: #eee;
                padding: 20px;
                text-align: center;
                font-size: 12px;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>Reset Password</h1>
            </div>

            <div class="content">
                <p>Halo {{ $userName }},</p>

                <p>
                    Kami menerima permintaan untuk mereset password akun Anda di
                    Parfume BgOne.
                </p>

                <p>Berikut adalah kode verifikasi Anda:</p>

                <div class="code">{{ $resetCode }}</div>

                <p><strong>PENTING:</strong></p>
                <ul>
                    <li>Kode ini hanya berlaku selama 60 detik (1 menit)</li>
                    <li>Jangan bagikan kode ini kepada siapapun</li>
                    <li>
                        Jika Anda tidak meminta reset password, abaikan email
                        ini
                    </li>
                </ul>

                <p>
                    Jika Anda mengalami masalah, silakan hubungi tim support
                    kami.
                </p>

                <p>
                    Terima kasih,<br />
                    Tim Parfume BgOne
                </p>
            </div>

            <div class="footer">
                <p>
                    Email ini dikirim secara otomatis, mohon tidak membalas
                    email ini.
                </p>
            </div>
        </div>
    </body>
</html>
```

---

## 🛣️ **LANGKAH 6: Tambah Route**

### **6.1 Edit File Routes**

Buka file `routes/web.php`, tambahkan di bagian bawah:

```php
// Forgot Password Routes
Route::get('/forgot-password', [App\Http\Controllers\Utama\ForgotPasswordController::class, 'showForgotPasswordForm'])->name('forgot.password');
Route::post('/forgot-password', [App\Http\Controllers\Utama\ForgotPasswordController::class, 'sendResetCode'])->name('password.email');
Route::post('/verify-reset-code', [App\Http\Controllers\Utama\ForgotPasswordController::class, 'verifyResetCode'])->name('password.verify');
Route::post('/reset-password', [App\Http\Controllers\Utama\ForgotPasswordController::class, 'resetPassword'])->name('password.update');
```

---

## 🎨 **LANGKAH 7: Buat Halaman Form**

### **7.1 Buat File View**

Buat file baru: `resources/views/tokoonline/forgot-password.blade.php`

**Copy-paste kode lengkap dari file yang sudah ada** (karena sudah dibuat sebelumnya)

---

## 🧪 **LANGKAH 8: Testing**

### **8.1 Test Email**

1. Buka halaman: `http://localhost:8000/forgot-password`
2. Masukkan email yang sudah terdaftar
3. Klik "Kirim Kode Reset"
4. Cek email Anda (termasuk folder spam)

### **8.2 Test Reset Password**

1. Masukkan kode 6 digit yang diterima
2. Klik "Verifikasi Kode"
3. Masukkan password baru
4. Klik "Reset Password"
5. Cek apakah redirect ke login

---

## ❌ **Jika Ada Error**

### **Error: Email tidak terkirim**

-   Cek konfigurasi `.env` sudah benar
-   Pastikan Gmail App Password benar
-   Cek folder spam

### **Error: Database error**

-   Jalankan: `php artisan migrate:status`
-   Pastikan tabel `password_reset_tokens` sudah dibuat

### **Error: View not found**

-   Pastikan file view ada di lokasi yang benar
-   Jalankan: `php artisan view:clear`

---

## ✅ **Yang Sudah Berhasil Dibuat**

1. **✅ Konfigurasi Email** - Bisa kirim email via Gmail
2. **✅ Database** - Tabel untuk simpan kode reset
3. **✅ Controller** - Logic untuk handle semua proses
4. **✅ Email Template** - Email yang dikirim ke user
5. **✅ Halaman Form** - Form 3-step yang user lihat
6. **✅ Route** - URL untuk akses halaman

---

## 🎯 **Hasil Akhir**

Sekarang user bisa:

1. Klik "Lupa Password" → Masuk ke form
2. Masukkan email → Dapat kode via email
3. Masukkan kode → Verifikasi berhasil
4. Masukkan password baru → Password berhasil diubah
5. Login dengan password baru

**Fitur lupa password sudah siap pakai!** 🎉
