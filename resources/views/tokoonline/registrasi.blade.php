@extends('tokoonline.template')
@section('konten')

<!-- Registration Form with Image -->
<main class="flex-grow flex items-center justify-center px-6 py-12">
  <div class="max-w-4xl w-full bg-white rounded-lg shadow-md flex flex-col md:flex-row overflow-hidden">
    <div class="md:w-1/2 hidden md:block">
      <img
        alt="Decorative registration image showing furniture or cozy interior"
        class="w-full h-full object-cover"
        height="200"
        loading="lazy"
        src="https://cdn.pixabay.com/photo/2024/06/15/20/47/ai-generated-8832218_640.jpg"
        width="200"
      />
    </div>
    <div class="md:w-1/2 p-8 flex flex-col justify-center">
      <h1 class="text-3xl font-extrabold text-[#7a6651] mb-8 text-center md:text-left">
        Register
      </h1>
      
      <!-- Flash Messages -->
      @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
          {{ session('success') }}
        </div>
      @endif
      
      @if($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
          <ul>
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif
      
      <form method="POST" action="{{ route('register.submit') }}" class="space-y-6">
        @csrf
        
        <div>
          <label for="name" class="sr-only">Full Name</label>
          <input
            type="text"
            id="name"
            name="name"
            required
            placeholder="Full Name"
            class="w-full px-4 py-2 border border-[#a89f91] rounded focus:outline-none focus:ring-2 focus:ring-[#a89f91] text-[#7a6651]"
            value="{{ old('name') }}"
            autofocus
          />
        </div>
        
        <div>
          <label for="email" class="sr-only">Email</label>
          <input
            type="email"
            id="email"
            name="email"
            required
            placeholder="Email"
            class="w-full px-4 py-2 border border-[#a89f91] rounded focus:outline-none focus:ring-2 focus:ring-[#a89f91] text-[#7a6651]"
            value="{{ old('email') }}"
          />
        </div>
        
        <div>
          <label for="password" class="sr-only">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            required
            placeholder="Password (min 8 characters)"
            class="w-full px-4 py-2 border border-[#a89f91] rounded focus:outline-none focus:ring-2 focus:ring-[#a89f91] text-[#7a6651]"
            minlength="8"
          />
          @error('password')
            <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
          @enderror
        </div>
        
        <div>
          <label for="password_confirmation" class="sr-only">Confirm Password</label>
          <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            required
            placeholder="Confirm Password"
            class="w-full px-4 py-2 border border-[#a89f91] rounded focus:outline-none focus:ring-2 focus:ring-[#a89f91] text-[#7a6651]"
            minlength="8"
          />
          @error('password_confirmation')
            <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
          @enderror
        </div>
        
        <button
          type="submit"
          class="w-full bg-[#FFB22C] text-white font-semibold rounded-lg px-6 py-3 shadow-md hover:bg-[#7a6651] transition"
        >
          Register
        </button>
      </form>
      
      <p class="mt-4 text-center text-[#7a6651]">
        Already have an account?
        <a href="{{ route('login') }}" class="text-[#FFB22C] font-semibold hover:underline">Sign in here</a>
      </p>
    </div>
  </div>
</main>


@endsection