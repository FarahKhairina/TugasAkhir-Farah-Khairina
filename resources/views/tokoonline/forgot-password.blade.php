@extends('tokoonline.template')
@section('konten')
<!-- Forgot Password Form with Image -->
<main class="flex-grow flex items-center justify-center px-6 py-12">
  <div class="max-w-3xl w-full bg-white rounded-lg shadow-md flex flex-col md:flex-row overflow-hidden">
    <div class="md:w-1/2 hidden md:block">
      <img alt="Decorative forgot password image" class="w-full h-full object-cover" height="600" loading="lazy" src="https://st4.depositphotos.com/2756452/24314/i/450/depositphotos_243149152-stock-photo-bottle-perfume-water-splash-beach.jpg" width="600" />
    </div>
    <div class="md:w-1/2 p-8 flex flex-col justify-center">
      <h1 class="text-3xl font-extrabold text-[#7a6651] mb-8 text-center md:text-left">
        Lupa Password
      </h1>

      <!-- Step 1: Email Form -->
      <div id="step1">
        <div class="text-center mb-6">
          <i class="fas fa-lock text-4xl text-[#a89f91] mb-3"></i>
          <p class="text-[#7a6651] text-sm">Masukkan email Anda untuk menerima kode reset password</p>
        </div>

        <form id="forgotPasswordForm" class="space-y-6">
          @csrf
          <div>
            <label class="block mb-2 font-semibold text-[#7a6651]" for="email">
              Email
            </label>
            <input class="w-full px-4 py-2 border border-[#a89f91] rounded focus:outline-none focus:ring-2 focus:ring-[#a89f91] text-[#7a6651]"
              id="email"
              name="email"
              placeholder="Masukkan email Anda"
              required
              type="email" />
            <div class="text-red-500 text-sm mt-1" id="email-error"></div>
          </div>

          <button type="submit"
            class="w-full bg-[#FFB22C] text-white font-semibold rounded-lg px-6 py-3 shadow-md hover:bg-[#7a6651] transition"
            id="submitBtn">
            Kirim Kode Reset
          </button>
        </form>
      </div>

      <!-- Step 2: Verification Code Form -->
      <div id="step2" style="display: none;">
        <div class="text-center mb-6">
          <i class="fas fa-lock text-4xl text-[#a89f91] mb-3"></i>
          <p class="text-[#7a6651] text-sm">Kode verifikasi telah dikirim ke email Anda</p>
          <p class="text-[#7a6651] text-xs mt-2" id="email-display"></p>
        </div>

        <form id="verificationForm" class="space-y-6">
          @csrf
          <input type="hidden" id="reset-email" name="email">
          <input type="hidden" id="reset-token" name="token">
          
          <div>
            <label class="block mb-2 font-semibold text-[#7a6651]" for="reset_code">
              Kode Verifikasi
            </label>
            <input class="w-full px-4 py-2 border border-[#a89f91] rounded focus:outline-none focus:ring-2 focus:ring-[#a89f91] text-[#7a6651] text-center text-lg tracking-widest"
              id="reset_code"
              name="reset_code"
              maxlength="6"
              placeholder="XXXXXX"
              required
              type="text" />
            <div class="text-red-500 text-sm mt-1" id="reset_code-error"></div>
            <small class="text-[#a89f91] text-xs">
              Masukkan 6 digit kode yang dikirim ke email Anda
            </small>
          </div>

          <button type="submit"
            class="w-full bg-[#FFB22C] text-white font-semibold rounded-lg px-6 py-3 shadow-md hover:bg-[#7a6651] transition"
            id="verifyBtn">
            Verifikasi Kode
          </button>
        </form>

        <div class="text-center mt-4">
          <button type="button" 
            class="text-[#FEA405] font-semibold hover:underline text-sm disabled:opacity-50 disabled:cursor-not-allowed"
            id="resendBtn"
            onclick="resendCode()"
            disabled>
            <i class="fas fa-redo mr-1"></i> Kirim ulang kode (<span id="countdown">60</span>s)
          </button>
        </div>
      </div>

      <!-- Step 3: New Password Form -->
      <div id="step3" style="display: none;">
        <div class="text-center mb-6">
          <i class="fas fa-check-circle text-4xl text-green-500 mb-3"></i>
          <p class="text-[#7a6651] text-sm">Kode verifikasi berhasil! Sekarang masukkan password baru Anda</p>
        </div>

        <form id="newPasswordForm" class="space-y-6">
          @csrf
          <input type="hidden" id="final-email" name="email">
          <input type="hidden" id="final-token" name="token">
          <input type="hidden" id="final-code" name="reset_code">
          
          <div>
            <label class="block mb-2 font-semibold text-[#7a6651]" for="new_password">
              Password Baru
            </label>
            <input class="w-full px-4 py-2 border border-[#a89f91] rounded focus:outline-none focus:ring-2 focus:ring-[#a89f91] text-[#7a6651]"
              id="new_password"
              name="new_password"
              placeholder="Masukkan password baru"
              required
              type="password" />
            <div class="text-red-500 text-sm mt-1" id="new_password-error"></div>
          </div>

          <div>
            <label class="block mb-2 font-semibold text-[#7a6651]" for="confirm_password">
              Konfirmasi Password
            </label>
            <input class="w-full px-4 py-2 border border-[#a89f91] rounded focus:outline-none focus:ring-2 focus:ring-[#a89f91] text-[#7a6651]"
              id="confirm_password"
              name="confirm_password"
              placeholder="Konfirmasi password baru"
              required
              type="password" />
            <div class="text-red-500 text-sm mt-1" id="confirm_password-error"></div>
          </div>

          <button type="submit"
            class="w-full bg-[#FFB22C] text-white font-semibold rounded-lg px-6 py-3 shadow-md hover:bg-[#7a6651] transition"
            id="resetPasswordBtn">
            Reset Password
          </button>
        </form>


      </div>

      <div class="mt-6 text-center">
        <p class="text-[#7a6651]">
          <a class="text-[#FEA405] font-semibold hover:underline" href="{{ route('login') }}">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Login
          </a>
        </p>
      </div>
    </div>
  </div>
</main>

<!-- Success Modal -->
<div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
  <div class="bg-white rounded-lg p-6 max-w-sm w-full mx-4">
    <div class="text-center">
      <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100 mb-4">
        <i class="fas fa-check text-green-600 text-xl"></i>
      </div>
      <h3 class="text-lg font-medium text-[#7a6651] mb-2">Berhasil!</h3>
      <p class="text-sm text-[#7a6651] mb-4" id="successMessage"></p>
      <button type="button" 
        class="w-full bg-[#FFB22C] text-white font-semibold rounded-lg px-4 py-2 hover:bg-[#7a6651] transition"
        onclick="closeSuccessModal()">
        Tutup
      </button>
    </div>
  </div>
</div>

<!-- Error Modal -->
<div id="errorModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
  <div class="bg-white rounded-lg p-6 max-w-sm w-full mx-4">
    <div class="text-center">
      <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
      </div>
      <h3 class="text-lg font-medium text-[#7a6651] mb-2">Error!</h3>
      <p class="text-sm text-[#7a6651] mb-4" id="errorMessage"></p>
      <button type="button" 
        class="w-full bg-[#FFB22C] text-white font-semibold rounded-lg px-4 py-2 hover:bg-[#7a6651] transition"
        onclick="closeErrorModal()">
        Tutup
      </button>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
    // Format kode verifikasi (hanya angka)
    $('#reset_code').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // Form lupa password
    $('#forgotPasswordForm').on('submit', function(e) {
        e.preventDefault();
        
        const form = $(this);
        const submitBtn = $('#submitBtn');
        
        // Reset errors
        $('.text-red-500').text('');
        
        // Show loading
        submitBtn.prop('disabled', true);
        submitBtn.text('Mengirim...');
        
        // Debug: Log request data
        console.log('Sending request to:', '{{ route("password.email") }}');
        console.log('Form data:', form.serialize());
        
        $.ajax({
            url: '{{ route("password.email") }}',
            method: 'POST',
            data: form.serialize(),
            dataType: 'json',
            timeout: 30000, // 30 second timeout
            success: function(response) {
                console.log('Success response:', response);
                
                if (response.status === 'success') {
                    // Store email and token
                    $('#reset-email').val(response.email);
                    $('#reset-token').val(response.token);
                    $('#email-display').text(response.email);
                    
                    // Show success message
                    $('#successMessage').text(response.message);
                    $('#successModal').removeClass('hidden');
                    
                    // Switch to step 2 after 2 seconds
                    setTimeout(function() {
                        $('#successModal').addClass('hidden');
                        $('#step1').hide();
                        $('#step2').show();
                        // Start countdown timer
                        startCountdown();
                    }, 2000);
                } else {
                    // Handle unexpected response format
                    $('#errorMessage').text(response.message || 'Response tidak valid dari server');
                    $('#errorModal').removeClass('hidden');
                }
            },
            error: function(xhr, status, error) {
                console.log('Error response:', xhr);
                console.log('Status:', status);
                console.log('Error:', error);
                
                let errorMessage = 'Terjadi kesalahan. Silakan coba lagi.';
                
                if (xhr.status === 422) {
                    // Validation errors
                    const errors = xhr.responseJSON?.errors;
                    if (errors) {
                        Object.keys(errors).forEach(function(key) {
                            $('#' + key + '-error').text(errors[key][0]);
                        });
                        errorMessage = 'Mohon periksa input Anda';
                    } else {
                        errorMessage = 'Data yang dikirim tidak valid';
                    }
                } else if (xhr.status === 404) {
                    // Email tidak terdaftar - kosongkan input dan tampilkan pesan inline
                    $('#email').val(''); // Kosongkan input email
                    $('#email-error').text('Email tidak terdaftar dalam sistem');
                    return; // Jangan tampilkan error modal
                } else if (xhr.status === 500) {
                    errorMessage = 'Server error. Silakan coba lagi nanti.';
                } else if (status === 'timeout') {
                    errorMessage = 'Request timeout. Silakan coba lagi.';
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    // Check if email not found message
                    if (xhr.responseJSON.message.includes('tidak terdaftar') || 
                        xhr.responseJSON.message.includes('not found') ||
                        xhr.responseJSON.message.includes('Email tidak terdaftar')) {
                        // Email tidak terdaftar - kosongkan input dan tampilkan pesan inline
                        $('#email').val(''); // Kosongkan input email
                        $('#email-error').text('Email tidak terdaftar dalam sistem');
                        return; // Jangan tampilkan error modal
                    }
                    errorMessage = xhr.responseJSON.message;
                }
                
                // Tampilkan error modal hanya untuk error lain
                $('#errorMessage').text(errorMessage);
                $('#errorModal').removeClass('hidden');
            },
            complete: function() {
                // Always hide loading regardless of success/error
                console.log('Request completed, hiding loading state');
                submitBtn.prop('disabled', false);
                submitBtn.text('Kirim Kode Reset');
            }
        });
    });

    // Form verifikasi kode
    $('#verificationForm').on('submit', function(e) {
        e.preventDefault();
        
        const form = $(this);
        const verifyBtn = $('#verifyBtn');
        
        // Reset errors
        $('.text-red-500').text('');
        
        // Show loading
        verifyBtn.prop('disabled', true);
        verifyBtn.text('Memverifikasi...');
        
        // Prepare data for verification
        const verificationData = {
            email: $('#reset-email').val(),
            token: $('#reset-token').val(),
            reset_code: $('#reset_code').val(),
            _token: $('input[name="_token"]').val()
        };
        
        console.log('Sending verification request:', verificationData);
        
        $.ajax({
            url: '{{ route("password.verify") }}',
            method: 'POST',
            data: verificationData,
            dataType: 'json',
            timeout: 30000, // 30 second timeout
            success: function(response) {
                console.log('Verification success:', response);
                
                if (response.status === 'success') {
                    // Store email, token, and code for new password form
                    $('#final-email').val(response.email);
                    $('#final-token').val(response.token);
                    $('#final-code').val(response.reset_code);
                    
                    // Show success message
                    $('#successMessage').text(response.message);
                    $('#successModal').removeClass('hidden');
                    
                    // Switch to step 3 after 2 seconds
                    setTimeout(function() {
                        $('#successModal').addClass('hidden');
                        $('#step2').hide();
                        $('#step3').show();
                    }, 2000);
                } else {
                    $('#errorMessage').text(response.message || 'Response tidak valid dari server');
                    $('#errorModal').removeClass('hidden');
                }
            },
            error: function(xhr, status, error) {
                console.log('Verification error:', xhr);
                console.log('Status:', status);
                console.log('Error:', error);
                
                let errorMessage = 'Terjadi kesalahan. Silakan coba lagi.';
                
                if (xhr.status === 422) {
                    // Validation errors
                    const errors = xhr.responseJSON?.errors;
                    if (errors) {
                        Object.keys(errors).forEach(function(key) {
                            if (key === 'reset_code') {
                                $('#reset_code-error').text(errors[key][0]);
                            }
                        });
                        errorMessage = 'Mohon periksa input Anda';
                    } else {
                        errorMessage = 'Data yang dikirim tidak valid';
                    }
                } else if (xhr.status === 400) {
                    errorMessage = xhr.responseJSON?.message || 'Kode verifikasi tidak valid';
                } else if (xhr.status === 404) {
                    errorMessage = 'Endpoint tidak ditemukan';
                } else if (xhr.status === 500) {
                    errorMessage = 'Server error. Silakan coba lagi nanti.';
                } else if (status === 'timeout') {
                    errorMessage = 'Request timeout. Silakan coba lagi.';
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                
                $('#errorMessage').text(errorMessage);
                $('#errorModal').removeClass('hidden');
            },
            complete: function() {
                // Always hide loading regardless of success/error
                console.log('Verification request completed, hiding loading state');
                verifyBtn.prop('disabled', false);
                verifyBtn.text('Verifikasi Kode');
            }
        });
    });

    // Form reset password
    $('#newPasswordForm').on('submit', function(e) {
        e.preventDefault();
        
        const form = $(this);
        const resetPasswordBtn = $('#resetPasswordBtn');
        
        // Reset errors
        $('.text-red-500').text('');
        
        // Validate password confirmation
        const newPassword = $('#new_password').val();
        const confirmPassword = $('#confirm_password').val();
        
        if (newPassword !== confirmPassword) {
            $('#confirm_password-error').text('Konfirmasi password tidak cocok');
            return;
        }
        
        // Show loading
        resetPasswordBtn.prop('disabled', true);
        resetPasswordBtn.text('Memproses...');
        
        // Prepare data for reset password
        const resetData = {
            email: $('#final-email').val(),
            token: $('#final-token').val(),
            reset_code: $('#final-code').val(),
            password: newPassword,
            password_confirmation: confirmPassword,
            _token: $('input[name="_token"]').val()
        };
        
        console.log('Sending reset password request:', resetData);
        
        $.ajax({
            url: '{{ route("password.update") }}',
            method: 'POST',
            data: resetData,
            dataType: 'json',
            timeout: 30000, // 30 second timeout
            success: function(response) {
                console.log('Reset password success:', response);
                
                if (response.status === 'success') {
                    $('#successMessage').text(response.message);
                    $('#successModal').removeClass('hidden');
                    
                    // Redirect to login after 3 seconds
                    setTimeout(function() {
                        window.location.href = '{{ route("login") }}';
                    }, 3000);
                } else {
                    $('#errorMessage').text(response.message || 'Response tidak valid dari server');
                    $('#errorModal').removeClass('hidden');
                }
            },
            error: function(xhr, status, error) {
                console.log('Reset password error:', xhr);
                console.log('Status:', status);
                console.log('Error:', error);
                
                let errorMessage = 'Terjadi kesalahan. Silakan coba lagi.';
                
                if (xhr.status === 422) {
                    // Validation errors
                    const errors = xhr.responseJSON?.errors;
                    if (errors) {
                        Object.keys(errors).forEach(function(key) {
                            if (key === 'password') {
                                $('#new_password-error').text(errors[key][0]);
                            } else if (key === 'password_confirmation') {
                                $('#confirm_password-error').text(errors[key][0]);
                            }
                        });
                        errorMessage = 'Mohon periksa input Anda';
                    } else {
                        errorMessage = 'Data yang dikirim tidak valid';
                    }
                } else if (xhr.status === 404) {
                    errorMessage = 'Endpoint tidak ditemukan';
                } else if (xhr.status === 500) {
                    errorMessage = 'Server error. Silakan coba lagi nanti.';
                } else if (status === 'timeout') {
                    errorMessage = 'Request timeout. Silakan coba lagi.';
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                
                $('#errorMessage').text(errorMessage);
                $('#errorModal').removeClass('hidden');
            },
            complete: function() {
                // Always hide loading regardless of success/error
                console.log('Reset password request completed, hiding loading state');
                resetPasswordBtn.prop('disabled', false);
                resetPasswordBtn.text('Reset Password');
            }
        });
    });
});

// Countdown timer untuk resend code
let countdownInterval;
let countdownSeconds = 60;

function startCountdown() {
    countdownSeconds = 60;
    const resendBtn = $('#resendBtn');
    const countdownSpan = $('#countdown');
    
    resendBtn.prop('disabled', true);
    countdownSpan.text(countdownSeconds);
    
    countdownInterval = setInterval(function() {
        countdownSeconds--;
        countdownSpan.text(countdownSeconds);
        
        if (countdownSeconds <= 0) {
            clearInterval(countdownInterval);
            resendBtn.prop('disabled', false);
            countdownSpan.text('0');
        }
    }, 1000);
}

function resendCode() {
    const resendBtn = $('#resendBtn');
    const email = $('#reset-email').val();
    
    if (!email) {
        $('#errorMessage').text('Email tidak ditemukan. Silakan kembali ke step 1.');
        $('#errorModal').removeClass('hidden');
        return;
    }
    
    // Disable button and show loading
    resendBtn.prop('disabled', true);
    resendBtn.html('<i class="fas fa-spinner fa-spin mr-1"></i> Mengirim...');
    
    // Send resend request
    $.ajax({
        url: '{{ route("password.email") }}',
        method: 'POST',
        data: {
            email: email,
            _token: $('input[name="_token"]').val()
        },
        dataType: 'json',
        timeout: 30000,
        success: function(response) {
            if (response.status === 'success') {
                // Update token if new one received
                if (response.token) {
                    $('#reset-token').val(response.token);
                }
                
                // Show success message
                $('#successMessage').text('Kode baru telah dikirim ke email Anda');
                $('#successModal').removeClass('hidden');
                
                // Start countdown again after modal closes
                setTimeout(function() {
                    $('#successModal').addClass('hidden');
                    // Reset button text and start countdown
                    resendBtn.html('<i class="fas fa-redo mr-1"></i> Kirim ulang kode (<span id="countdown">60</span>s)');
                    startCountdown();
                }, 2000);
            } else {
                $('#errorMessage').text(response.message || 'Gagal mengirim kode baru');
                $('#errorModal').removeClass('hidden');
                resendBtn.prop('disabled', false);
                resendBtn.html('<i class="fas fa-redo mr-1"></i> Kirim ulang kode (<span id="countdown">60</span>s)');
            }
        },
        error: function(xhr, status, error) {
            let errorMessage = 'Terjadi kesalahan. Silakan coba lagi.';
            
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMessage = xhr.responseJSON.message;
            }
            
            $('#errorMessage').text(errorMessage);
            $('#errorModal').removeClass('hidden');
            resendBtn.prop('disabled', false);
            resendBtn.html('<i class="fas fa-redo mr-1"></i> Kirim ulang kode (<span id="countdown">60</span>s)');
        }
    });
}

function backToStep1() {
    $('#step2').hide();
    $('#step3').hide(); // Hide step 3 as well
    $('#step1').show();
    $('#forgotPasswordForm')[0].reset();
    $('.text-red-500').text('');
    
    // Clear countdown
    if (countdownInterval) {
        clearInterval(countdownInterval);
    }
    
    // Reset all button texts
    $('#submitBtn').prop('disabled', false).text('Kirim Kode Reset');
    $('#verifyBtn').prop('disabled', false).text('Verifikasi Kode');
    $('#resetPasswordBtn').prop('disabled', false).text('Reset Password');
}



function closeSuccessModal() {
    $('#successModal').addClass('hidden');
}

function closeErrorModal() {
    $('#errorModal').addClass('hidden');
}
</script>
@endsection
