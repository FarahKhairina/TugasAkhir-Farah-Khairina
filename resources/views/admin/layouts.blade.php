<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard Backend - Parfum Refill BgOne</title>
  <script src="https://cdn.tailwindcss.com"></script>
  
  <link
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
    rel="stylesheet"
  />
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap"
    rel="stylesheet"
  />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f5f5f5;
      color: #333;
      min-height: 100vh;
    }
    /* Scrollbar for sidebar */
    ::-webkit-scrollbar {
      width: 8px;
    }
    ::-webkit-scrollbar-thumb {
      background-color: rgba(255,255,255,0.2);
      border-radius: 4px;
    }
    .btn-primary {
      background-color: #faa337;
      border-color: #faa337;
      color: white;
    }
    .btn-primary:hover {
      background-color: #e5942e;
      border-color: #e5942e;
    }
    /* Main Content Styles */
.admin-content {
    background-color: white;
    padding: 1.5rem;
    flex: 1;
}

/* Dashboard Cards */
.dashboard-card {
    background-color: white;
    border-radius: 0.5rem;
    box-shadow: 0 1px 3px rgba(240, 168, 74, 0.1);
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.dashboard-card i {
    font-size: 2.25rem;
    color: #a89f91;
    margin-bottom: 1rem;
}

.dashboard-card h2 {
    font-size: 1.125rem;
    font-weight: 600;
    color: #7a6651;
    margin-bottom: 0.5rem;
}

.dashboard-card p {
    font-size: 1.875rem;
    font-weight: 700;
    color: #7a6651;
}

/* Orders Table */
.orders-section {
    background-color: white;
    border-radius: 0.5rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    padding: 1.5rem;
}

.orders-section h2 {
    font-size: 1.25rem;
    font-weight: 700;
    color: #7a6651;
    margin-bottom: 1rem;
}

.orders-table {
    width: 100%;
    border: 1px solid #c9bba3;
    border-radius: 0.5rem;
    border-collapse: separate;
    overflow: hidden;
}

.orders-table thead {
    background-color: #d9cfc1;
    color: #7a6651;
    font-weight: 600;
}

.orders-table th {
    padding: 0.5rem 1rem;
    text-align: left;
    border-bottom: 1px solid #c9bba3;
}

.orders-table td {
    padding: 0.5rem 1rem;
    color: #5a4a42;
    border-bottom: 1px solid #e3dcd3;
}

.orders-table tr:last-child td {
    border-bottom: none;
}

/* Button Styles */
.status-badge {
    background-color: #faa337;
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.875rem;
    display: inline-block;
}

.primary-button {
    background-color: #faa337;
    color: white;
    font-weight: 700;
    padding: 0.5rem 1rem;
    border-radius: 0.25rem;
    margin-top: 1rem;
    border: none;
    cursor: pointer;
    transition: background-color 0.2s;
}

.primary-button:hover {
    background-color: #e8932b;
}
  </style>
</head>
<body class="flex h-screen">
  <!-- Sidebar -->
  <aside class="bg-[#F3E9DC] w-64 flex flex-col overflow-y-auto shadow-md">
    <div class="p-6 flex items-center space-x-3 border-b border-gray-700">
      <img src="{{ asset('storage/logo/logobgone1.png')}}" alt="Parfume BgOne Logo" class="w-30 h-30 object-contain" />
      <span class="text-2xl font-extrabold text-white"></span>
    </div>
    <nav class="flex-1 px-4 py-6">
      <ul class="space-y-4">
        <li>
          <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3  text-yellow-600 hover:text-yellow-700 font-semibold">
            <i class="fas fa-tachometer-alt w-5"></i>
            <span>Dashboard</span>
          </a>
        </li>
        <li>
          <a href="{{ route('admin.produk.index') }}" class="flex items-center space-x-3  text-yellow-600 hover:text-yellow-700 font-semibold">
            <i class="fas fa-box-open w-5"></i>
            <span>Produk</span>
          </a>
        </li>
        <li>
          <a href="{{ route('admin.kategori-produk.index') }}" class="flex items-center space-x-3  text-yellow-600 hover:text-yellow-700 font-semibold">
            <i class="fas fa-box-open w-5"></i>
            <span>Kategori Produk</span>
          </a>
        </li>
        <li>
          <a href="{{ route('admin.stok.index') }}" class="flex items-center space-x-3  text-yellow-600 hover:text-yellow-700 font-semibold">
            <i class="fas fa-warehouse w-5"></i>
            <span>Manajemen Stok</span>
          </a>
        </li>
        <hr class="border-gray-700">
        <li>
          <a href="{{ route('admin.pelanggan.index') }}" class="flex items-center space-x-3  text-yellow-600 hover:text-yellow-700 font-semibold">
            <i class="fas fa-user-cog w-5"></i>
            <span>Akun Pengguna</span>
          </a>
        </li>
        <hr class="border-gray-700">
        <li>
          <a href="{{ route('admin.manajemen-pesanan.index') }}" class="flex items-center space-x-3  text-yellow-600 hover:text-yellow-700 font-semibold">
            <i class="fas fa-shopping-cart w-5"></i>
            <span>Pesanan</span>
          </a>
        </li>
        
        <li>
          <a href="{{ route('admin.buktitransaksi.index') }}" class="flex items-center space-x-3  text-yellow-600 hover:text-yellow-700 font-semibold">
            <i class="fas fa-receipt w-5"></i>
            <span>Bukti Transaksi</span>
          </a>
        </li>
                
        <li>
          <a href="{{ route('admin.laporan.index') }}" class="flex items-center space-x-3  text-yellow-600 hover:text-yellow-700 font-semibold">
            <i class="fas fa-chart-line w-5"></i>
            <span>Laporan</span>
          </a>
        </li>
      </ul>
    </nav>
    <div class="p-6 border-t border-gray-700">
      <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit" class="w-full flex items-center justify-center space-x-2  text-yellow-600 hover:text-yellow-700 font-semibold">
          <i class="fas fa-sign-out-alt"></i>
          <span>Logout</span>
        </button>
      </form>
    </div>
  </aside>

  <!-- Main Content -->
  <div class="flex-1 flex flex-col overflow-y-auto">
    <!-- Top Bar -->
    <header class="bg-white shadow px-6 py-4 flex items-center justify-between">
      <h1 class="text-2xl font-bold text-gray-800">Halo Admin!</h1>
    </header>

    <!-- Main Content -->
    <main class="flex-1 overflow-x-hidden overflow-y-auto p-6">
      @yield('content')
    </main>
  </div>
</body>
</html>