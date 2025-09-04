<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>BgOne Parfum | Online Shop</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&amp;display=swap" rel="stylesheet"/>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f9f6f2;
      color: #5a4a42;
    }
    /* Dropdown Styles */
    .rotate-180 {
      transform: rotate(180deg);
    }
    .rotate-90 {
      transform: rotate(90deg);
    }
    /* Category Menu */
    #category-menu {
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.2s ease-in-out, visibility 0.2s;
    }
    #category-menu.show {
      opacity: 1;
      visibility: visible;
    }
    /* Submenu Styles */
    .submenu {
      opacity: 0;
      visibility: hidden;
      position: absolute;
      left: 100%;
      top: 0;
      background-color: #2d3748; /* bg-gray-800 */
      border: 1px solid #4a5568; /* border-gray-700 */
      border-radius: 0.375rem;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      width: 10rem;
      z-index: 50;
      margin-left: 0.25rem;
      transform: translateY(-10px);
      transition: all 0.3s ease;
    }
    .submenu.show {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }
    /* User Account Menu */
    #user-account-menu {
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
      transform: translateY(-10px);
      background-color: #2d3748; /* bg-gray-800 */
      border: 1px solid #4a5568; /* border-gray-700 */
    }
    #user-account-menu.show {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }
    /* Loading Animation */
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
    .animate-spin {
      animation: spin 1s linear infinite;
    }
    /* Mobile Menu */
    #mobile-menu {
      display: none;
      background-color: #2d3748; /* bg-gray-800 */
    }
    #mobile-menu.show {
      display: block;
    }
    .mobile-submenu {
      display: none;
    }
    .mobile-submenu.show {
      display: block;
    }
    /* Parent menu harus relative */
    .dropdown-parent {
      position: relative;
    }
  </style>
</head>
<body>
  <!-- Header Menu -->
  <header class="bg-black shadow-md sticky top-0 z-50">
    <nav class="max-w-7xl mx-auto flex items-center justify-between px-6 py-4 relative">
      <a class="flex items-center space-x-3 cursor-pointer select-none" href="/">
        <img alt="Parfume BgOne logo" class="w-30 h-30 object-contain" height="60" src="{{ asset('storage/logo/logobgone.png')}}" width="50"/>
        <span class="font-extrabold text-2xl text-white">BgOne Parfume </span>
      </a>
      
      <!-- Desktop Menu -->
      <ul class="hidden md:flex space-x-8 text-white font-semibold text-sm items-center">
        <li><a class="hover:text-gray-200 transition" href="/">Home</a></li>
        
        <!-- Category Dropdown -->
        <li class="dropdown-parent">
          <button id="category-button" class="flex items-center space-x-1 hover:text-gray-200 transition focus:outline-none">
            <span>Category</span>
            <i id="category-arrow" class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
          </button>
          
          <!-- Category Menu -->
          <ul id="category-menu" class="absolute left-0 mt-2 w-40 bg-gray-800 rounded shadow-md border border-gray-700 z-50">
            @php
              $mainCategories = \App\Models\KategoriProduk::with('children')
                  ->whereNull('kategori_induk_id')
                  ->orderBy('nama', 'asc')
                  ->get();
            @endphp
            
            @foreach($mainCategories as $category)
              @if($category->children->count() > 0)
                <li class="dropdown-parent">
                  <button class="submenu-button w-full text-left px-4 py-2 hover:bg-gray-700 text-white flex justify-between items-center focus:outline-none">
                    {{ $category->nama }}
                    <i class="submenu-arrow fas fa-chevron-right text-xs transition-transform duration-200"></i>
                  </button>
                  <!-- Submenu -->
                  <ul class="submenu">
                    @foreach($category->children as $child)
                      <li>
                        <a class="block px-4 py-2 hover:bg-gray-700 text-white" href="{{ route('tokoonline.produk', ['kategori' => $child->slug]) }}">
                          {{ $child->nama }}
                        </a>
                      </li>
                    @endforeach
                  </ul>
                </li>
              @else
                <li>
                  <a class="block px-4 py-2 hover:bg-gray-700 text-white" href="{{ route('tokoonline.produk', ['kategori' => $category->slug]) }}">
                    {{ $category->nama }}
                  </a>
                </li>
              @endif
            @endforeach
          </ul>
        </li>
        
        <li><a class="hover:text-gray-200 transition" href="{{ route('tokoonline.produk') }}">Product</a></li>
        <li><a class="hover:text-gray-200 transition" href="{{ route('tokoonline.about') }}">About</a></li>
        <li><a class="hover:text-gray-200 transition" href="{{ route('tokoonline.contactus') }}">Contact</a></li>
      </ul>
      
      <!-- User Actions -->
      <div class="hidden md:flex space-x-6 text-white text-lg items-center">

        
        <!-- User Account -->
        <div class="relative" id="user-account-button">
          @auth
            <button class="flex items-center space-x-2 hover:text-gray-200 transition focus:outline-none">
              @if(Auth::user()->pelanggan && Auth::user()->pelanggan->foto_profil)
                <img src="{{ asset('storage/' . Auth::user()->pelanggan->foto_profil) }}" 
                     alt="Foto Profil" 
                     class="w-8 h-8 rounded-full object-cover">
              @else
                <i class="fas fa-user-circle text-xl"></i>
              @endif
              <span class="text-sm font-medium">{{ Auth::user()->name }}</span>
            </button>
            <ul id="user-account-menu" class="absolute right-0 mt-2 w-48 bg-gray-800 rounded shadow-md border border-gray-700 py-1 z-50">
              <li><a class="block px-4 py-2 text-sm hover:bg-gray-700 text-white" href="{{ route('profile.edit') }}">Profil Saya</a></li>
              <li><a class="block px-4 py-2 text-sm hover:bg-gray-700 text-white" href="{{ route('riwayat.transaksi') }}">Pesanan Saya</a></li>
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="block w-full text-left px-4 py-2 text-sm hover:bg-gray-700 text-white">Logout</button>
                </form>
              </li>
            </ul>
          @else
            <a href="{{ route('login') }}" class="hover:text-gray-200 transition">
              <i class="fas fa-user"></i>
            </a>
          @endauth
        </div>
        
        <!-- Shopping Cart -->
        <a href="{{ route('tokoonline.keranjang') }}">
          <button aria-label="Shopping Cart" class="hover:text-gray-200 transition focus:outline-none relative">
            <i class="fas fa-shopping-cart"></i>
            @auth
              @php
                $cartCount = \App\Models\utama\Keranjang::where('pengguna_id', auth()->id())->sum('jumlah');
              @endphp
              @if($cartCount > 0)
                <span class="absolute -top-2 -right-3 bg-gray-700 text-white rounded-full text-xs w-5 h-5 flex items-center justify-center font-semibold">
                  {{ $cartCount }}
                </span>
              @endif
            @endauth
          </button>
        </a>
      </div>
      
      <!-- Mobile Menu Button -->
      <button id="mobile-menu-button" class="md:hidden text-white focus:outline-none">
        <i class="fas fa-bars text-2xl"></i>
      </button>
    </nav>
    
    <!-- Mobile Menu -->
    <div id="mobile-menu" class="bg-gray-800 shadow-md">
      <ul class="flex flex-col space-y-3 px-6 py-4 text-white font-semibold text-base">
        <li><a class="hover:text-gray-200 transition" href="/">Home</a></li>
        
        <!-- Mobile Category Dropdown -->
        <li>
          <button id="mobile-category-button" class="w-full flex justify-between items-center hover:text-gray-200 transition focus:outline-none">
            Category
            <i id="mobile-category-arrow" class="fas fa-chevron-down text-sm transition-transform duration-200"></i>
          </button>
          <ul id="mobile-category-menu" class="hidden pl-4 mt-2 space-y-1">
            @foreach($mainCategories as $category)
              @if($category->children->count() > 0)
                <li>
                  <button class="mobile-submenu-button w-full flex justify-between items-center hover:text-gray-200 transition focus:outline-none" data-category-id="{{ $category->id }}">
                    {{ $category->nama }}
                    <i class="mobile-submenu-arrow fas fa-chevron-down text-xs transition-transform duration-200"></i>
                  </button>
                  <ul class="mobile-submenu hidden pl-4 mt-1 space-y-1" id="mobile-submenu-{{ $category->id }}">
                    @foreach($category->children as $child)
                      <li>
                        <a class="block hover:text-gray-200 text-white" href="{{ route('tokoonline.produk', ['kategori' => $child->slug]) }}">
                          {{ $child->nama }}
                        </a>
                      </li>
                    @endforeach
                  </ul>
                </li>
              @else
                <li>
                  <a class="block hover:text-gray-200 text-white" href="{{ route('tokoonline.produk', ['kategori' => $category->slug]) }}">
                    {{ $category->nama }}
                  </a>
                </li>
              @endif
            @endforeach
          </ul>
        </li>
        
        <li><a class="hover:text-gray-200 transition" href="{{ route('tokoonline.produk') }}">Product</a></li>
        <li><a class="hover:text-gray-200 transition" href="{{ route('tokoonline.about') }}">About</a></li>
        <li><a class="hover:text-gray-200 transition" href="{{ route('tokoonline.contactus') }}">Contact</a></li>
        
        <!-- Mobile User Actions -->
        <li class="pt-4 border-t border-gray-700">
          @auth
            <div class="flex flex-col space-y-2">
              <a class="hover:text-gray-200" href="{{ route('profile.edit') }}">Profil Saya</a>
              <a class="hover:text-gray-200" href="{{ route('riwayat.transaksi') }}">Pesanan Saya</a>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="hover:text-gray-200 text-left">Logout</button>
              </form>
            </div>
          @else
            <div class="flex space-x-4">
              <a class="hover:text-gray-200" href="{{ route('login') }}">Login</a>
              <a class="hover:text-gray-200" href="{{ route('register') }}">Daftar</a>
            </div>
          @endauth
        </li>
      </ul>
    </div>
  </header>

  <!-- Main Content -->
  @if(session('success'))
  <div class="fixed top-4 right-4 z-50">
    <div class="bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center">
      <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
      </svg>
      {{ session('success') }}
      <button onclick="$(this).parent().remove()" class="ml-4">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>
  </div>
  @endif
  
  @yield('konten')

  <!-- Footer -->
<!-- Footer -->
  <footer class="bg-black text-white py-16">
    <div class="container mx-auto px-6 max-w-5xl">
      <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start space-y-10 sm:space-y-0">
        <div class="sm:w-1/3">
          <h3 class="font-bold text-xl mb-5">Parfume Refill BgOne</h3>
          <p class="text-gray-300 leading-relaxed max-w-sm">
            Parfume Refill BgOne menyediakan berbagai jenis parfum refill berkualitas dengan aroma yang tahan lama dan harga terjangkau.
          </p>
          <div class="flex space-x-5 mt-6 text-white text-3xl">
            <a
              aria-label="Instagram"
              class="hover:text-gray-400 transition duration-300"
              href="https://www.instagram.com/parfumebgone/"
              rel="noopener noreferrer"
              target="_blank"
              ><i class="fab fa-instagram"></i
            ></a>
            <a
              aria-label="WhatsApp"
              class="hover:text-gray-400 transition duration-300"
              href="https://wa.me/6281256450033"
              rel="noopener noreferrer"
              target="_blank"
              ><i class="fab fa-whatsapp-square"></i
            ></a>
          </div>
        </div>
        <div class="sm:w-1/3">
          <h3 class="font-bold text-xl mb-5">Kontak Kami</h3>
          <ul class="space-y-5 text-white">
            <li class="flex items-center space-x-3">
              <i class="fas fa-map-marker-alt w-5"></i>
              <span>Jl. Prof. M.Yamin No.61, Sungai Bangkong, Kec. Pontianak Sel., Kota Pontianak, Kalimantan Barat 78113</span>
            </li>
            <li class="flex items-center space-x-3">
              <i class="fas fa-phone-alt w-5"></i>
              <a class="hover:underline" href="tel:+6281256450033">+62 812-5645-0033</a>
            </li>
          </ul>
        </div>
        <div class="sm:w-1/3">
          <h3 class="font-bold text-xl mb-5">Link Cepat</h3>
          <ul class="space-y-4 text-white">
            <li><a class="hover:text-gray-300 transition duration-300" href="{{ url('/') }}">Home</a></li>
            <li><a class="hover:text-gray-300 transition duration-300" href="{{ url('/produk') }}">Produk</a></li>
            <li><a class="hover:text-gray-300 transition duration-300" href="{{ url('/about') }}">Tentang Kami</a></li>
            <li><a class="hover:text-gray-300 transition duration-300" href="{{ url('/contactus') }}">Kontak</a></li>
          </ul>
        </div>
      </div>
      <div class="border-t border-gray-700 mt-12 pt-8 text-center text-gray-500 text-sm select-none">
        © 2025 ParfumeBgOne. All rights reserved.
      </div>
    </div>
  </footer>

  <script>
    $(document).ready(function() {
      // Desktop Category Menu
      $('#category-button').click(function(e) {
        e.stopPropagation();
        $('#category-menu').toggleClass('show');
        $('#category-arrow').toggleClass('rotate-180');
        
        // Close all submenus when main menu is toggled
        $('.submenu').removeClass('show');
        $('.submenu-arrow').removeClass('rotate-90');
      });

      // Desktop Submenu Toggle
      $(document).on('mouseenter', '.dropdown-parent', function() {
        $(this).find('.submenu').addClass('show');
        $(this).find('.submenu-arrow').addClass('rotate-90');
      }).on('mouseleave', '.dropdown-parent', function() {
        $(this).find('.submenu').removeClass('show');
        $(this).find('.submenu-arrow').removeClass('rotate-90');
      });

      // Mobile Menu Toggle
      $('#mobile-menu-button').click(function(e) {
        e.stopPropagation();
        $('#mobile-menu').toggleClass('show');
      });

      // Mobile Category Menu Toggle
      $('#mobile-category-button').click(function(e) {
        e.stopPropagation();
        $('#mobile-category-menu').toggle();
        $('#mobile-category-arrow').toggleClass('rotate-180');
      });

      // Mobile Submenu Toggle
      $(document).on('click', '.mobile-submenu-button', function(e) {
        e.stopPropagation();
        const categoryId = $(this).data('category-id');
        $(`#mobile-submenu-${categoryId}`).toggle();
        $(this).find('.mobile-submenu-arrow').toggleClass('rotate-90');
      });

      // User Account Menu Toggle
      $('#user-account-button').click(function(e) {
        e.stopPropagation();
        $('#user-account-menu').toggleClass('show');
      });

      // Close all menus when clicking outside
      $(document).click(function() {
        $('#category-menu').removeClass('show');
        $('#category-arrow').removeClass('rotate-180');
        $('.submenu').removeClass('show');
        $('.submenu-arrow').removeClass('rotate-90');
        $('#user-account-menu').removeClass('show');
      });

      // Prevent closing when clicking inside menus
      $('#category-menu, .submenu, #user-account-menu').click(function(e) {
        e.stopPropagation();
      });

      // Form submission loading
      $('form').submit(function() {
        // Don't show loading overlay for forgot password forms
        const formId = $(this).attr('id');
        if (formId && (formId.includes('forgot') || formId.includes('verification') || formId.includes('newPassword'))) {
          return; // Don't show loading overlay for forgot password related forms
        }
        $('#loading-overlay').removeClass('hidden');
      });

      // Hide loading overlay on forgot password page
      if (window.location.pathname.includes('forgot-password')) {
        $('#loading-overlay').addClass('hidden');
      }

      // Hide loading when page is fully loaded
      $(window).on('load', function() {
        $('#loading-overlay').addClass('hidden');
      });

      // Force hide loading overlay after 5 seconds as safety
      setTimeout(function() {
        $('#loading-overlay').addClass('hidden');
      }, 5000);

      // Hide loading overlay when clicking outside
      $('#loading-overlay').click(function() {
        $(this).addClass('hidden');
      });
    });
  </script>
  
  <!-- Loading Overlay -->
  <div id="loading-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center hidden">
    <div class="text-white text-center">
      <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-[#a89f91] mx-auto mb-4"></div>
      <p class="text-lg font-semibold">Memproses...</p>
    </div>
  </div>
</body>
</html>