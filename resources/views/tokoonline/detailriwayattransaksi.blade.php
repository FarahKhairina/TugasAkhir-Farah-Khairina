@extends('tokoonline.template')
@section('konten')
  <style>
    .detail-order-container {
      max-width: 900px;
      margin: 2rem auto;
      background: white;
      padding: 2rem;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    .order-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
      padding-bottom: 1rem;
      border-bottom: 1px solid #f0eae3;
    }
    .order-number {
      font-size: 1.25rem;
      font-weight: 600;
      color: #7a6651;
    }
    .order-date {
      color: #a89f91;
      font-size: 0.9rem;
    }
    .order-status {
      padding: 0.5rem 1rem;
      border-radius: 20px;
      font-size: 0.85rem;
      font-weight: 500;
    }
    .status-processing {
      background: #fff8e1;
      color: #ff8f00;
    }
    .status-waiting {
      background: #fff3e0;
      color: #e65100;
    }
    .status-shipped {
      background: #e3f2fd;
      color: #1565c0;
    }
    .status-completed {
      background: #e8f5e9;
      color: #2e7d32;
    }
    .status-cancelled {
      background: #ffebee;
      color: #c62828;
    }
    .timeline-steps {
      display: flex;
      justify-content: space-between;
      position: relative;
      margin: 2rem 0;
    }
    .timeline-steps::before {
      content: '';
      position: absolute;
      top: 16px;
      left: 0;
      right: 0;
      height: 3px;
      background: #f0eae3;
      z-index: 1;
    }
    .timeline-progress {
      position: absolute;
      top: 16px;
      left: 0;
      height: 3px;
      background: #7a6651;
      z-index: 2;
    }
    .step {
      display: flex;
      flex-direction: column;
      align-items: center;
      z-index: 3;
    }
    .step-icon {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      background: #f0eae3;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 0.5rem;
      color: #a89f91;
      font-weight: bold;
    }
    .step.active .step-icon {
      background: #7a6651;
      color: white;
    }
    .step.completed .step-icon {
      background: #a89f91;
      color: white;
    }
    .step.completed .step-icon::after {
      content: '✓';
    }
    .step-label {
      font-size: 0.85rem;
      color: #a89f91;
      text-align: center;
      max-width: 80px;
    }
    .step.active .step-label,
    .step.completed .step-label {
      color: #5a4a42;
      font-weight: 500;
    }
    .section-title {
      color: #7a6651;
      font-weight: 600;
      margin: 1.5rem 0 1rem;
      padding-bottom: 0.5rem;
      border-bottom: 1px solid #f0eae3;
    }
    .info-card {
      background: #f9f6f2;
      border-radius: 8px;
      padding: 1.2rem;
      margin-bottom: 1.5rem;
    }
    .info-row {
      display: flex;
      margin-bottom: 0.8rem;
    }
    .info-label {
      width: 150px;
      color: #a89f91;
    }
    .info-value {
      flex: 1;
      color: #5a4a42;
      font-weight: 500;
    }
    .product-card {
      display: flex;
      align-items: center;
      padding: 1rem;
      border: 1px solid #f0eae3;
      border-radius: 8px;
      margin-bottom: 0.8rem;
    }
    .product-img {
      width: 80px;
      height: 80px;
      background: #f5f1eb;
      border-radius: 6px;
      margin-right: 1rem;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #a89f91;
    }
    .product-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 6px;
    }
    .product-info {
      flex: 1;
    }
    .product-name {
      font-weight: 500;
      margin-bottom: 0.2rem;
    }
    .product-meta {
      color: #a89f91;
      font-size: 0.85rem;
    }
    .order-summary {
      background: #f9f6f2;
      border-radius: 8px;
      padding: 1.2rem;
      margin-top: 1.5rem;
    }
    .summary-row {
      display: flex;
      justify-content: space-between;
      margin-bottom: 0.5rem;
    }
    .summary-total {
      font-weight: 600;
      margin-top: 0.5rem;
      padding-top: 0.5rem;
      border-top: 1px dashed #e8e1d9;
    }
    .order-actions {
      display: flex;
      justify-content: flex-end;
      gap: 1rem;
      margin-top: 2rem;
    }
    .action-btn {
      padding: 0.6rem 1.2rem;
      border-radius: 6px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.2s;
    }
    .btn-primary {
      background: #7a6651;
      color: white;
      border: none;
    }
    .btn-primary:hover {
      background: #5a4a42;
    }
    .btn-outline {
      background: white;
      border: 1px solid #7a6651;
      color: #7a6651;
    }
    .btn-outline:hover {
      background: #f9f6f2;
    }
  </style>

  <div class="detail-order-container">
    <div class="order-header">
      <div>
        <div class="order-number">#{{ $pesanan->kode_pesanan }}</div>
        <div class="order-date">{{ $pesanan->created_at->format('d M Y • H:i') }} WIB</div>
      </div>
      <div class="order-status status-{{ str_replace('_', '-', $pesanan->status) }}">
        {{ ucfirst(str_replace('_', ' ', $pesanan->status)) }}
      </div>
    </div>

    <div class="timeline-steps">
      @php
        $progress = [
          'menunggu_pembayaran' => 25,
          'diproses' => 50,
          'dikirim' => 75,
          'selesai' => 100,
          'dibatalkan' => 0
        ];

        $currentProgress = $progress[$pesanan->status] ?? 0;
      @endphp

      <div class="timeline-progress" style="width: {{ $currentProgress }}%;"></div>

      @php
        $steps = [
          1 => ['label' => 'Pesanan Dibuat', 'active' => true],
          2 => ['label' => 'Pembayaran', 'active' => in_array($pesanan->status, ['diproses', 'dikirim', 'selesai'])],
          3 => ['label' => 'Diproses', 'active' => in_array($pesanan->status, ['dikirim', 'selesai'])],
          4 => ['label' => 'Dikirim', 'active' => $pesanan->status == 'selesai'],
          5 => ['label' => 'Selesai', 'active' => false]
        ];
      @endphp

      @foreach($steps as $step => $data)
        <div class="step {{ $data['active'] ? 'completed' : '' }} {{ $currentProgress/25 == $step-1 ? 'active' : '' }}">
          <div class="step-icon">{{ $step }}</div>
          <div class="step-label">{{ $data['label'] }}</div>
        </div>
      @endforeach
    </div>

    <h3 class="section-title">Informasi Pesanan</h3>

    <div class="info-card">
      <div class="info-row">
        <div class="info-label">Tanggal Pesanan</div>
        <div class="info-value">{{ $pesanan->created_at->format('d F Y H:i') }} WIB</div>
      </div>

      @if($pesanan->status == 'selesai' && $pesanan->waktu_selesai)
      <div class="info-row">
        <div class="info-label">Tanggal Selesai</div>
        <div class="info-value">{{ $pesanan->waktu_selesai->format('d F Y H:i') }} WIB</div>
      </div>
      @endif

      @if($pesanan->status == 'dikirim' && $pesanan->waktu_pengiriman)
      <div class="info-row">
        <div class="info-label">Tanggal Pengiriman</div>
        <div class="info-value">{{ $pesanan->waktu_pengiriman->format('d F Y H:i') }} WIB</div>
      </div>
      @endif

      <div class="info-row">
        <div class="info-label">Metode Pembayaran</div>
        <div class="info-value">{{ $pesanan->metode_pembayaran ?? 'Belum dipilih' }}</div>
      </div>

      @if($pesanan->pembayaran)
      <div class="info-row">
        <div class="info-label">Status Pembayaran</div>
        <div class="info-value">{{ ucfirst($pesanan->pembayaran->status) }}</div>
      </div>
      @endif

      <div class="info-row">
        <div class="info-label">Jumlah Item</div>
        <div class="info-value">{{ $pesanan->itemPesanan->count() }} produk</div>
      </div>
    </div>

    <h3 class="section-title">Alamat Pengiriman</h3>

    <div class="info-card">
      <div class="info-value" style="white-space: pre-line;">{{ $pesanan->alamat_pengiriman }}</div>
    </div>

    @if($pesanan->catatan)
    <h3 class="section-title">Catatan Pesanan</h3>

    <div class="info-card">
      <div class="info-value">{{ $pesanan->catatan }}</div>
    </div>
    @endif

    <h3 class="section-title">Detail Produk</h3>

    @foreach($pesanan->itemPesanan as $item)
      <div class="product-card">
        <div class="product-img">
          @if($item->produk && $item->produk->gambar)
            <img src="{{ asset('storage/' . $item->produk->gambar) }}" alt="{{ $item->nama_produk }}">
          @else
            <span>🛒</span>
          @endif
        </div>
        <div class="product-info">
          <div class="product-name">{{ $item->nama_produk }}</div>
          <div class="product-meta">
            <div>Jumlah: {{ $item->jumlah }}</div>
            <div>Harga Satuan: Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}</div>
            <div>Subtotal: Rp{{ number_format($item->subtotal, 0, ',', '.') }}</div>
          </div>
        </div>
      </div>
    @endforeach

    <h3 class="section-title">Ringkasan Pembayaran</h3>

    <div class="order-summary">
      <div class="summary-row">
        <span>Subtotal Produk</span>
        <span>Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
      </div>
      <div class="summary-row">
        <span>Ongkos Kirim</span>
        <span>Rp{{ number_format($pesanan->ongkos_kirim, 0, ',', '.') }}</span>
      </div>
      <div class="summary-row">
        <span>Diskon</span>
        <span>-Rp{{ number_format($pesanan->total_diskon, 0, ',', '.') }}</span>
      </div>
      <div class="summary-row summary-total">
        <span>Total Pembayaran</span>
        <span>Rp{{ number_format($pesanan->total_akhir, 0, ',', '.') }}</span>
      </div>
    </div>

    @if($pesanan->pembayaran && $pesanan->pembayaran->bukti_pembayaran)
    <h3 class="section-title">Bukti Pembayaran</h3>

    <div class="info-card">
      <img src="{{ asset('storage/' . $pesanan->pembayaran->bukti_pembayaran) }}" alt="Bukti Pembayaran" style="max-width: 300px; max-height: 300px;">
    </div>
    @endif

    <div class="order-actions">
      <a href="{{ route('riwayat.transaksi') }}" class="action-btn btn-outline">Kembali ke Riwayat</a>

      @if($pesanan->status == 'menunggu_pembayaran')
        <a href="{{ route('pembayaran', $pesanan->id) }}" class="action-btn btn-primary">Bayar Sekarang</a>
      @elseif($pesanan->status == 'dikirim')
        <button class="action-btn btn-primary btn-track">Lacak Pengiriman</button>
      @elseif($pesanan->status == 'diproses')
        <button class="action-btn btn-outline btn-cancel">Batalkan Pesanan</button>
      @elseif($pesanan->status == 'selesai')
        <button class="action-btn btn-outline btn-review">Beri Ulasan</button>
        <button class="action-btn btn-primary btn-buy-again">Beli Lagi</button>
      @endif
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    $(document).ready(function() {
      // Button actions
      $('.btn-track').click(function() {
        const orderNum = $('.order-number').text();
        alert('Membuka halaman pelacakan untuk ' + orderNum);
      });

      $('.btn-cancel').click(function() {
        if(confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')) {
          const orderId = "{{ $pesanan->id }}";
          $.post('/riwayat-transaksi/' + orderId + '/cancel', {
            _token: '{{ csrf_token() }}'
          }, function(response) {
            if(response.success) {
              location.reload();
            }
          }).fail(function() {
            alert('Terjadi kesalahan saat membatalkan pesanan');
          });
        }
      });

      $('.btn-review').click(function() {
        alert('Membuka form ulasan produk');
      });

      $('.btn-buy-again').click(function() {
        alert('Menambahkan produk ke keranjang belanja');
      });
    });
  </script>
@endsection
