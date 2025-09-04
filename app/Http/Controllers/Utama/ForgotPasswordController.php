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
    public function showForgotPasswordForm()
    {
        try {
            // Debug: Log bahwa method dipanggil
            Log::info('showForgotPasswordForm method called');

            // Debug: Cek apakah view ada
            if (!view()->exists('tokoonline.forgot-password')) {
                Log::error('View tokoonline.forgot-password does not exist');
                return response('View not found: tokoonline.forgot-password', 404);
            }

            // Debug: Cek apakah template ada
            if (!view()->exists('tokoonline.template')) {
                Log::error('Template tokoonline.template does not exist');
                return response('Template not found: tokoonline.template', 404);
            }

            Log::info('View and template exist, rendering...');
            return view('tokoonline.forgot-password');
        } catch (\Exception $e) {
            // Log error untuk debugging
            Log::error('Error showing forgot password form: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response('Error loading page: ' . $e->getMessage(), 500);
        }
    }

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

            // Check if user exists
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
            
            // Delete existing reset tokens for this email
            PasswordResetToken::where('email', $request->email)->delete();
            
            // Create new reset token with 60 seconds expiry
            $resetToken = PasswordResetToken::create([
                'email' => $request->email,
                'token' => $token,
                'reset_code' => $resetCode,
                'created_at' => now()
            ]);

            // Debug: Log the created token
            Log::info('Reset token created successfully', [
                'email' => $request->email,
                'token' => $token,
                'reset_code' => $resetCode,
                'created_at' => $resetToken->created_at
            ]);

            // Send email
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

    public function showResetPasswordForm(Request $request)
    {
        try {
            $email = $request->email;
            $token = $request->token;

            if (!$email || !$token) {
                return redirect()->route('forgot.password')->with('error', 'Link tidak valid');
            }

            // Verify token
            $resetToken = PasswordResetToken::where('email', $email)
                ->where('token', $token)
                ->where('created_at', '>', now()->subMinutes(60))
                ->first();

            if (!$resetToken) {
                return redirect()->route('forgot.password')->with('error', 'Link sudah kadaluarsa atau tidak valid');
            }

            return view('tokoonline.reset-password', compact('email', 'token'));
        } catch (\Exception $e) {
            Log::error('Error showing reset password form: ' . $e->getMessage());
            return redirect()->route('forgot.password')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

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

            // Debug: Log the request data
            Log::info('Verifying reset code', [
                'email' => $request->email,
                'token' => $request->token,
                'reset_code' => $request->reset_code
            ]);

            // Check if reset token exists and is valid (1 minute)
            $resetToken = PasswordResetToken::where('email', $request->email)
                ->where('token', $request->token)
                ->where('created_at', '>', now()->subMinutes(1)) // 1 minute
                ->first();

            if (!$resetToken) {
                Log::warning('Reset token not found or expired', [
                    'email' => $request->email,
                    'token' => $request->token,
                    'current_time' => now(),
                    'expiry_time' => now()->subMinutes(1)
                ]);
                
                return response()->json([
                    'status' => 'error',
                    'message' => 'Kode verifikasi sudah kadaluarsa atau tidak valid. Silakan request kode baru.'
                ], 400);
            }

            // Debug: Log the found token
            Log::info('Reset token found', [
                'email' => $resetToken->email,
                'token' => $resetToken->token,
                'reset_code' => $resetToken->reset_code,
                'created_at' => $resetToken->created_at
            ]);

            // Check if reset code matches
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

    public function resetPassword(Request $request)
    {
        try {
            // Debug: Log the request data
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

            // Check if reset token exists and is valid (1 minute)
            $resetToken = PasswordResetToken::where('email', $request->email)
                ->where('token', $request->token)
                ->where('reset_code', $request->reset_code)
                ->where('created_at', '>', now()->subMinutes(1)) // 1 minute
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

            // Debug: Log the found token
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

            // Debug: Log the user found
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
