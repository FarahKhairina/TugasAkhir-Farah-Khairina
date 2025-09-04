@extends('tokoonline.template')
@section('konten')
  <style>
    .multi-order-container {
      max-width: 900px;
      margin: 2rem auto;
      background: white;
      padding: 2rem;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    .order-tabs {
      display: flex;
      border-bottom: 1px solid #e8e1d9;
      margin-bottom: 2rem;
    }
    .order-tab {
      padding: 0.75rem 1.5rem;
      cursor: pointer;
      position: relative;
      color: #a89f91;
      font-weight: 500;
    }
    .order-tab.active {
      color: #7a6651;
    }
    .order-tab.active::after {
      content: '';
      position: absolute;
      bottom: -1px;
      left: 0;
      right: 0;
      height: 2px;
      background: #7a6651;
    }
    .order-tab-badge {
      display: inline-block;
      min-width: 20px;
      height: 20px;
      padding: 0 5px;
      background: #f0eae3;
      border-radius: 10px;
      font-size: 0.75rem;
      text-align: center;
      line-height: 20px;
      margin-left: 6px;
    }
    .active .order-tab-badge {
      background: #7a6651;
      color: white;
    }
    .timeline-container {
      display: none;
    }
    .timeline-container.active {
      display: block;
    }
    .timeline-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
    }
    .order-number {
      font-weight: 600;
      color: #7a6651;
    }
    .order-date {
      color: #a89f91;
      font-size: 0.9rem;
    }
    .timeline-steps {
      display: flex;
      justify-content: space-between;
      position: relative;
      margin-bottom: 2.5rem;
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
      transition: width 0.4s ease;
    }
    .step {
      display: flex;
      flex-direction: column;
      align-items: center;
      z-index: 3;
      cursor: pointer;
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
      transition: all 0.3s;
    }
    .step.active .step-icon {
      background: #7a6651;
      color: white;
      transform: scale(1.1);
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
    .status-content {
      border-top: 1px dashed #e8e1d9;
      padding-top: 1.5rem;
    }
    .status-card {
      background: #f9f6f2;
      border-radius: 8px;
      padding: 1.2rem;
      margin-bottom: 1.5rem;
    }
    .status-header {
      display: flex;
      justify-content: space-between;
      margin-bottom: 0.5rem;
    }
    .status-title {
      font-weight: 600;
      color: #7a6651;
    }
    .status-date {
      color: #a89f91;
      font-size: 0.85rem;
    }
    .status-desc {
      color: #5a4a42;
      font-size: 0.95rem;
    }
    .order-details {
      margin: 1.5rem 0;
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
      width: 60px;
      height: 60px;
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

  <div class="multi-order-container">
    <h1 style="color: #5a4a42; margin-bottom: 1.5rem;">Riwayat Pesanan</h1>

    <div class="order-tabs">
      <div class="order-tab" data-tab="waiting">
        Menunggu Konfirmasi <span class="order-tab-badge">{{ $menungguKonfirmasi->count() }}</span>
      </div>
      <div class="order-tab active" data-tab="processing">
        Dalam Proses <span class="order-tab-badge">{{ $pesananDiproses->count() }}</span>
      </div>
      <div class="order-tab" data-tab="completed">
        Selesai <span class="order-tab-badge">{{ $pesananSelesai->count() }}</span>
      </div>
    </div>

    <!-- Tab 1: Pesanan dalam Proses -->
    <div class="timeline-container active" id="processing-tab">
      @foreach($pesananDiproses as $pesanan)
        <div class="timeline-header">
          <div>
            <div class="order-number">#{{ $pesanan->kode_pesanan }}</div>
            <div class="order-date">{{ $pesanan->created_at->format('d M Y') }} • {{ $pesanan->itemPesanan->count() }} items</div>
          </div>
          <div style="background: {{ $pesanan->status == 'dikirim' ? '#e3f2fd' : '#fff8e1' }}; color: {{ $pesanan->status == 'dikirim' ? '#1565c0' : '#ff8f00' }}; padding: 0.3rem 0.8rem; border-radius: 12px; font-size: 0.85rem;">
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
            <div class="step {{ $data['active'] ? 'completed' : '' }} {{ $currentProgress/25 == $step-1 ? 'active' : '' }}" data-step="{{ $step }}">
              <div class="step-icon">{{ $step }}</div>
              <div class="step-label">{{ $data['label'] }}</div>
            </div>
          @endforeach
        </div>

        <div class="status-content">
          <div class="status-card">
            <div class="status-header">
              <div class="status-title">Status: {{ ucfirst(str_replace('_', ' ', $pesanan->status)) }}</div>
              <div class="status-date">{{ $pesanan->updated_at->format('d M Y • H:i') }} WIB</div>
            </div>
            <div class="status-desc">
              @if($pesanan->status == 'diproses')
                Pesanan Anda sedang dikemas oleh tim kami. Biasanya membutuhkan waktu 1-2 hari kerja sebelum dikirim.
              @elseif($pesanan->status == 'dikirim')
                Pesanan Anda telah dikirim oleh kurir.
                @if($pesanan->waktu_pengiriman)
                  Estimasi tiba {{ $pesanan->waktu_pengiriman->addDays(4)->format('d M Y') }}.
                @endif
              @else
                Detail status pesanan Anda akan ditampilkan di sini.
              @endif
            </div>
          </div>

          <div class="order-details">
            @foreach($pesanan->itemPesanan as $item)
              <div class="product-card">
                <div class="product-img">
                  
                    <img src="{{ asset('storage/' . $item->gambar->url_gambar) }}" alt="{{ $item->nama_produk }}">
                 
                </div>
                <div class="product-info">
                  <div class="product-name">{{ $item->nama_produk }}</div>
                  <div class="product-meta">
                    <div>{{ $item->jumlah }} × Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}</div>
                    <div>Subtotal: Rp{{ number_format($item->subtotal, 0, ',', '.') }}</div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>

          <div class="order-summary">
            <div class="summary-row">
              <span>Subtotal</span>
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

          <div class="order-actions">
            

            @if($pesanan->status == 'menunggu_pembayaran')
              <a href="{{ route('pesanan.status', $pesanan->id) }}" class="action-btn btn-primary">Bayar Sekarang</a>
            @elseif($pesanan->status == 'dikirim')
              
            @elseif($pesanan->status == 'diproses')
             
            @elseif($pesanan->status == 'selesai')
              <button class="action-btn btn-outline btn-review">Beri Ulasan</button>
              <button class="action-btn btn-primary btn-buy-again">Selesai</button>
            @endif
          </div>
        </div>

        @if(!$loop->last)
          <hr style="border: none; border-top: 1px dashed #e8e1d9; margin: 2rem 0;">
        @endif
      @endforeach
    </div>

    <!-- Tab 2: Menunggu Konfirmasi -->
    <div class="timeline-container" id="waiting-tab">
      @foreach($menungguKonfirmasi as $pesanan)
        <div class="timeline-header">
          <div>
            <div class="order-number">#{{ $pesanan->kode_pesanan }}</div>
            <div class="order-date">{{ $pesanan->created_at->format('d M Y') }} • {{ $pesanan->itemPesanan->count() }} items</div>
          </div>
          <div style="background: #fff3e0; color: #e65100; padding: 0.3rem 0.8rem; border-radius: 12px; font-size: 0.85rem;">
            Menunggu Konfirmasi
          </div>
        </div>

        <div class="timeline-steps">
          <div class="timeline-progress" style="width: 25%;"></div>

          <div class="step completed" data-step="1">
            <div class="step-icon">1</div>
            <div class="step-label">Pesanan Dibuat</div>
          </div>

          <div class="step active" data-step="2">
            <div class="step-icon">2</div>
            <div class="step-label">Pembayaran</div>
          </div>

          <div class="step" data-step="3">
            <div class="step-icon">3</div>
            <div class="step-label">Diproses</div>
          </div>

          <div class="step" data-step="4">
            <div class="step-icon">4</div>
            <div class="step-label">Dikirim</div>
          </div>

          <div class="step" data-step="5">
            <div class="step-icon">5</div>
            <div class="step-label">Selesai</div>
          </div>
        </div>

        <div class="status-content">
          <div class="status-card">
            <div class="status-header">
              <div class="status-title">Menunggu Konfirmasi Pembayaran</div>
              <div class="status-date">{{ $pesanan->updated_at->format('d M Y • H:i') }} WIB</div>
            </div>
            <div class="status-desc">
              Pembayaran Anda sedang diverifikasi oleh tim kami. Proses verifikasi biasanya memakan waktu 1-3 jam.
            </div>
          </div>

          <div class="order-details">
            @foreach($pesanan->itemPesanan as $item)
              <div class="product-card">
                <div class="product-img">
                  
                    <img src="{{ asset('storage/' . $item->gambar->url_gambar) }}" alt="{{ $item->nama_produk }}">
                 
                </div>
                <div class="product-info">
                  <div class="product-name">{{ $item->nama_produk }}</div>
                  <div class="product-meta">
                    <div>{{ $item->jumlah }} × Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}</div>
                    <div>Subtotal: Rp{{ number_format($item->subtotal, 0, ',', '.') }}</div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>

          <div class="order-summary">
            <div class="summary-row">
              <span>Subtotal</span>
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

          <div class="order-actions">

            <a href="{{ route('pesanan.konfirmasi', $pesanan->kode_pesanan) }}" class="action-btn btn-primary">Lihat Instruksi Pembayaran</a>
          </div>
        </div>

        @if(!$loop->last)
          <hr style="border: none; border-top: 1px dashed #e8e1d9; margin: 2rem 0;">
        @endif
      @endforeach
    </div>

    <!-- Tab 3: Pesanan Selesai -->
    <div class="timeline-container" id="completed-tab">
      @foreach($pesananSelesai as $pesanan)
        <div class="timeline-header">
          <div>
            <div class="order-number">#{{ $pesanan->kode_pesanan }}</div>
            <div class="order-date">{{ $pesanan->created_at->format('d M Y') }} • {{ $pesanan->itemPesanan->count() }} items</div>
          </div>
          <div style="background: #e8f5e9; color: #2e7d32; padding: 0.3rem 0.8rem; border-radius: 12px; font-size: 0.85rem;">
            Selesai
          </div>
        </div>

        <div class="timeline-steps">
          <div class="timeline-progress" style="width: 100%;"></div>

          <div class="step completed" data-step="1">
            <div class="step-icon">1</div>
            <div class="step-label">Pesanan Dibuat</div>
          </div>

          <div class="step completed" data-step="2">
            <div class="step-icon">2</div>
            <div class="step-label">Pembayaran</div>
          </div>

          <div class="step completed" data-step="3">
            <div class="step-icon">3</div>
            <div class="step-label">Diproses</div>
          </div>

          <div class="step completed" data-step="4">
            <div class="step-icon">4</div>
            <div class="step-label">Dikirim</div>
          </div>

          <div class="step completed active" data-step="5">
            <div class="step-icon">5</div>
            <div class="step-label">Selesai</div>
          </div>
        </div>

        <div class="status-content">
          <div class="status-card">
            <div class="status-header">
              <div class="status-title">Pesanan Selesai</div>
              <div class="status-date">{{ $pesanan->waktu_selesai->format('d M Y • H:i') }} WIB</div>
            </div>
            <div class="status-desc">
              Pesanan telah sampai dan diterima pada {{ $pesanan->waktu_selesai->format('d M Y') }}. Terima kasih telah berbelanja!
            </div>
          </div>

          <div class="order-details">
            @foreach($pesanan->itemPesanan as $item)
              <div class="product-card">
                <div class="product-img">
                  
                    <img src="{{ asset('storage/' . $item->gambar->url_gambar) }}" alt="{{ $item->nama_produk }}">
                  
                </div>
                <div class="product-info">
                  <div class="product-name">{{ $item->nama_produk }}</div>
                  <div class="product-meta">
                    <div>{{ $item->jumlah }} × Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}</div>
                    <div>Subtotal: Rp{{ number_format($item->subtotal, 0, ',', '.') }}</div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>

          <div class="order-summary">
            <div class="summary-row">
              <span>Subtotal</span>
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
        </div>

        @if(!$loop->last)
          <hr style="border: none; border-top: 1px dashed #e8e1d9; margin: 2rem 0;">
        @endif
      @endforeach
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    $(document).ready(function() {
      // Tab switching
      $('.order-tab').click(function() {
        const tabId = $(this).data('tab') + '-tab';

        // Update active tab
        $('.order-tab').removeClass('active');
        $(this).addClass('active');

        // Show corresponding content
        $('.timeline-container').removeClass('active');
        $('#' + tabId).addClass('active');
      });

      // Step click interaction
      $('.step').click(function() {
        const step = $(this).data('step');
        const timeline = $(this).closest('.timeline-steps');
        const progress = timeline.find('.timeline-progress');

        // Update active step
        timeline.find('.step').removeClass('active');
        timeline.find('.step').slice(0, step).addClass('completed');
        $(this).addClass('active');

        // Update progress bar
        const progressPercent = (step - 1) * 25;
        progress.css('width', progressPercent + '%');

        // Update status content (simplified example)
        const statusTitle = $(this).find('.step-label').text();
        const statusCard = $(this).closest('.timeline-container').find('.status-card');
        statusCard.find('.status-title').text('Status: ' + statusTitle);
        statusCard.find('.status-date').text(new Date().toLocaleDateString() + ' • ' + new Date().toLocaleTimeString());
        statusCard.find('.status-desc').text('Detail status untuk ' + statusTitle + ' akan ditampilkan di sini.');
      });

      // Button actions
      $('.btn-track').click(function() {
        const orderNum = $(this).closest('.timeline-container').find('.order-number').text();
        alert('Membuka halaman pelacakan untuk ' + orderNum);
      });

      $('.btn-help').click(function() {
        alert('Mengarahkan ke halaman bantuan');
      });

      $('.btn-cancel').click(function() {
        if(confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')) {
          const orderId = $(this).closest('.timeline-container').find('.order-number').text().replace('#TRX-', '');
          $.post('/riwayat-transaksi/' + orderId + '/cancel', {
            _token: '{{ csrf_token() }}'
          }, function(response) {
            if(response.success) {
              location.reload();
            }
          });
        }
      });

      $('.btn-payment').click(function() {
        alert('Menampilkan instruksi pembayaran');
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