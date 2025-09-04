@extends('tokoonline.template')
@section('konten')
<!-- Login Form with Image -->
<main class="flex-grow flex items-center justify-center px-6 py-12">
  <div class="max-w-4xl w-full bg-white rounded-lg shadow-md flex flex-col md:flex-row overflow-hidden">
    <div class="md:w-1/2 hidden md:block">
      <img alt="Decorative login image showing furniture or cozy interior" class="w-full h-full object-cover" height="600" loading="lazy" src="https://i.pinimg.com/originals/72/3a/6f/723a6fc9f9a85a1702509b5125f2e254.jpg" width="600" />
    </div>
    <div class="md:w-1/2 p-8 flex flex-col justify-center">
      <h1 class="text-3xl font-extrabold text-[#7a6651] mb-8 text-center md:text-left">
        Login
      </h1>

      @if(session('success'))
      <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
        {{ session('success') }}
      </div>
      @endif

      @if(session('error'))
      <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
        {{ session('error') }}
      </div>
      @endif

      <form class="space-y-6" method="POST" action="{{ route('login.submit') }}">
        @csrf

        <div>
          <label class="block mb-2 font-semibold text-[#7a6651]" for="email">
            Email
          </label>
          <input class="w-full px-4 py-2 border border-[#a89f91] rounded focus:outline-none focus:ring-2 focus:ring-[#a89f91] text-[#7a6651]"
            id="email"
            name="email"
            placeholder="Masukkan email Anda"
            value="{{ old('email') }}"
            required
            type="email" />
          @error('email')
          <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
          @enderror
        </div>

        <div>
          <label class="block mb-2 font-semibold text-[#7a6651]" for="password">
            Password
          </label>
          <input class="w-full px-4 py-2 border border-[#a89f91] rounded focus:outline-none focus:ring-2 focus:ring-[#a89f91] text-[#7a6651]"
            id="password"
            name="password"
            placeholder="Masukkan password Anda"
            required
            type="password" />
          @error('password')
          <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
          @enderror
        </div>

        <div class="flex items-center">
          <input class="h-4 w-4 text-[#a89f91] focus:ring-[#a89f91] border-gray-300 rounded"
            id="rememberMe"
            name="rememberMe"
            type="checkbox"
            {{ old('rememberMe') ? 'checked' : '' }} />
          <label class="ml-2 block text-[#7a6651] font-semibold cursor-pointer" for="rememberMe">
            Remember me
          </label>
        </div>

        <button class="w-full bg-[#FFB22C] text-white font-semibold rounded-lg px-6 py-3 shadow-md hover:bg-[#7a6651] transition" type="submit">
          Login
        </button>
      </form>

      <div class="mt-4 text-center">
        <p class="text-[#7a6651]">
          Forgot your password?
          <a class="text-[#FEA405] font-semibold hover:underline" href="{{ route('forgot.password') }}">
            Reset password here
          </a>
        </p>
        <p class="text-[#7a6651] mt-2">
          Don't have an account yet?
          <a class="text-[#FEA405] font-semibold hover:underline" href="{{ route('register') }}">
            Sign up here
          </a>
        </p>
      </div>
    </div>
  </div>
</main>

<script>
  // Validasi client-side
  document.querySelector('form').addEventListener('submit', function(e) {
    const email = this.email.value.trim();
    const password = this.password.value.trim();

    if (!email || !password) {
      e.preventDefault();
      alert('Email dan password wajib diisi');
    }
  });
</script>
@endsection