@extends('tokoonline.template')

@section('konten')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-md mx-auto bg-white rounded-lg shadow-md">
        <div class="bg-green-600 text-white text-center py-4 rounded-t-lg">
            <h2 class="text-xl font-bold">Reset Password</h2>
        </div>

        <div class="p-6">
            <div class="text-center mb-6">
                <i class="fas fa-key text-4xl text-gray-400 mb-3"></i>
                <p class="text-gray-600">Masukkan kode verifikasi dan password baru Anda</p>
            </div>

            <form id="resetPasswordForm" method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="mb-4">
                    <label for="reset_code" class="block text-sm font-medium text-gray-700 mb-2">Kode Verifikasi</label>
                    <input type="text"
                        id="reset_code"
                        name="reset_code"
                        maxlength="6"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                        placeholder="Masukkan 6 digit kode"
                        required>
                    <div class="text-red-500 text-sm mt-1" id="reset_code-error"></div>
                    <small class="text-gray-500 text-sm">
                        Kode telah dikirim ke email: <strong>{{ $email }}</strong>
                    </small>
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                    <div class="relative">
                        <input type="password"
                            id="password"
                            name="password"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 pr-10"
                            required>
                        <button type="button"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
                            id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="text-red-500 text-sm mt-1" id="password-error"></div>
                </div>

                <div class="mb-6">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password</label>
                    <div class="relative">
                        <input type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 pr-10"
                            required>
                        <button type="button"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
                            id="togglePasswordConfirmation">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="text-red-500 text-sm mt-1" id="password_confirmation-error"></div>
                </div>

                <button type="submit"
                    class="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500"
                    id="submitBtn">
                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                    Reset Password
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('forgot.password') }}" class="text-green-600 hover:text-green-800 text-sm">
                    <i class="fas fa-arrow-left"></i> Kembali ke Lupa Password
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-green-600 text-white">
                <h5 class="modal-title" id="successModalLabel">Berhasil!</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="successMessage"></p>
            </div>
            <div class="modal-footer">
                <a href="{{ route('login') }}" class="btn btn-primary">Login Sekarang</a>
            </div>
        </div>
    </div>
</div>

<!-- Error Modal -->
<div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-red-600 text-white">
                <h5 class="modal-title" id="errorModalLabel">Error!</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="errorMessage"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Toggle password visibility
        $('#togglePassword').click(function() {
            const passwordField = $('#password');
            const icon = $(this).find('i');

            if (passwordField.attr('type') === 'password') {
                passwordField.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                passwordField.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });

        $('#togglePasswordConfirmation').click(function() {
            const passwordField = $('#password_confirmation');
            const icon = $(this).find('i');

            if (passwordField.attr('type') === 'password') {
                passwordField.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                passwordField.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });

        // Auto-format reset code input
        $('#reset_code').on('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length > 6) {
                this.value = this.value.slice(0, 6);
            }
        });

        $('#resetPasswordForm').on('submit', function(e) {
            e.preventDefault();

            const form = $(this);
            const submitBtn = $('#submitBtn');
            const spinner = submitBtn.find('.spinner-border');

            // Reset errors
            $('.text-red-500').text('');

            // Show loading
            submitBtn.prop('disabled', true);
            spinner.removeClass('d-none');
            submitBtn.text('Memproses...');

            $.ajax({
                url: '{{ route("password.update") }}',
                method: 'POST',
                data: form.serialize(),
                success: function(response) {
                    if (response.status === 'success') {
                        $('#successMessage').text(response.message);
                        $('#successModal').modal('show');
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        Object.keys(errors).forEach(function(key) {
                            $('#' + key + '-error').text(errors[key][0]);
                        });
                    } else {
                        const response = xhr.responseJSON;
                        $('#errorMessage').text(response.message || 'Terjadi kesalahan. Silakan coba lagi.');
                        $('#errorModal').modal('show');
                    }
                },
                complete: function() {
                    // Hide loading
                    submitBtn.prop('disabled', false);
                    spinner.addClass('d-none');
                    submitBtn.text('Reset Password');
                }
            });
        });
    });
</script>
@endsection
