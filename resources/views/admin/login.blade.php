<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - Parfum Refill BgOne Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap"
    rel="stylesheet"
  />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f9f6f2;
      color: #5a4a42;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .login-container {
      background-color: white;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      overflow: hidden;
      width: 100%;
      max-width: 420px;
      border: 1px solid #ffe8cc;
    }
    .login-header {
      background-color: #f9f6f2;
      padding: 2rem;
      text-align: center;
      border-bottom: 1px solid #e0b36a;
    }
    .login-form {
      padding: 2rem;
    }
    .form-group {
      margin-bottom: 1.5rem;
    }
    .form-control {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1px solid #e0b36a;
      border-radius: 8px;
      transition: all 0.3s;
      background-color: white;
      color: #5a4a42;
    }
    .form-control:focus {
      outline: none;
      border-color: #faa337;
      box-shadow: 0 0 0 3px rgba(250, 163, 55, 0.2);
    }
    .btn-login {
      width: 100%;
      padding: 0.75rem;
      background-color: #faa337;
      color: white;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.3s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }
    .btn-login:hover {
      background-color: #e6952e;
    }
    .alert-container {
      padding: 0 2rem;
      margin-top: 0.5rem;
      margin-bottom: -2rem;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="login-header">
      <div class="flex items-center justify-center space-x-3 mb-4">
        <img src="{{ asset('storage/logo/logobgone1.png')}}" alt="Parfume BgOne Logo" class="w-25 h-25 object-contain" />
      </div>
      <h2 class="text-xl font-semibold text-[#7a6651]">Admin Dashboard Login</h2>
    </div>
    
    {{-- Alert Container --}}
    <div class="alert-container">
      {{-- Error Message --}}
      @if(session('error'))
      <div class="flex items-center p-4 mb-4 text-sm text-red-800 border border-red-300 rounded-lg bg-red-50">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <div class="ms-2 text-sm font-medium">
              {{ session('error') }}
          </div>
          <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-red-50 text-red-500 rounded-lg focus:ring-2 focus:ring-red-400 p-1.5 hover:bg-red-200 inline-flex items-center justify-center h-8 w-8" onclick="this.parentElement.remove()">
              <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
              </svg>
          </button>
      </div>
      @endif

      {{-- Validation Errors --}}
      @if($errors->any())
      <div class="flex items-center p-4 mb-4 text-sm text-amber-800 border border-amber-300 rounded-lg bg-amber-50">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
          </svg>
          <div class="ms-2 text-sm font-medium">
              @foreach($errors->all() as $error)
                  <p>{{ $error }}</p>
              @endforeach
          </div>
          <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-amber-50 text-amber-500 rounded-lg focus:ring-2 focus:ring-amber-400 p-1.5 hover:bg-amber-200 inline-flex items-center justify-center h-8 w-8" onclick="this.parentElement.remove()">
              <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
              </svg>
          </button>
      </div>
      @endif
    </div>
    
    <form class="login-form" method="POST" action="{{ route('admin.login') }}">
      @csrf
      <div class="form-group">
        <label for="email" class="block mb-2 text-sm font-medium text-[#7a6651]">Email</label>
        <input 
          type="email" 
          id="email" 
          name="email" 
          class="form-control" 
          placeholder="admin@admin.com" 
          required
        >
      </div>
      
      <div class="form-group">
        <label for="password" class="block mb-2 text-sm font-medium text-[#7a6651]">Password</label>
        <input 
          type="password" 
          id="password" 
          name="password" 
          class="form-control" 
          placeholder="********" 
          required
        >
      </div>
      
      <div class="form-group flex items-center justify-between">
        <div class="flex items-center">
          <input type="checkbox" id="remember" name="remember" class="w-4 h-4 text-[#faa337] border-[#e0b36a] rounded focus:ring-[#e0b36a]">
          <label for="remember" class="ml-2 text-sm text-[#5a4a42]">Remember me</label>
        </div>
        <a href="#" class="text-sm text-[#faa337] hover:text-[#e6952e]"></a>
      </div>
      
      <button type="submit" class="btn-login">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
        </svg>
        <span>Login</span>
      </button>
    </form>
  </div>
</body>
</html>