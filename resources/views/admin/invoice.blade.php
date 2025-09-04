<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Pesanan - {{ $order->kode_pesanan }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.4;
            color: #333;
            width: 100%;
            margin: 0;
            padding: 10px;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .logo {
            max-width: 100px;
            max-height: 60px;
            margin-bottom: 5px;
        }
        .invoice-title {
            font-size: 18px;
            font-weight: bold;
            margin: 5px 0;
            color: #2c3e50;
        }
        .invoice-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }
        .info-box {
            width: 48%;
            font-size: 11px;
        }
        .info-box h3 {
            border-bottom: 1px solid #eee;
            padding-bottom: 3px;
            font-size: 12px;
            margin-bottom: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 11px;
        }
        th {
            background-color: #f8f9fa;
            text-align: left;
            padding: 6px;
            border-bottom: 1px solid #ddd;
        }
        td {
            padding: 6px;
            border-bottom: 1px solid #eee;
        }
        .text-right {
            text-align: right;
        }
        .total-section {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 3px;
            margin-bottom: 15px;
            font-size: 11px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        .total-row.final {
            font-weight: bold;
            font-size: 13px;
            color: #2c3e50;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            color: #777;
            font-size: 10px;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
        .status {
            display: inline-block;
            padding: 3px 6px;
            background-color: #28a745;
            color: white;
            border-radius: 3px;
            font-weight: bold;
            font-size: 10px;
            margin-bottom: 8px;
        }
        .status-menunggu {
            background-color: #ffc107;
        }
        .status-diproses {
            background-color: #17a2b8;
        }
        .status-dikirim {
            background-color: #007bff;
        }
        .status-selesai {
            background-color: #28a745;
        }
        .status-dibatalkan {
            background-color: #dc3545;
        }
        .payment-info {
            font-size: 11px;
            margin-bottom: 15px;
        }
        .payment-info h3 {
            font-size: 12px;
            margin-bottom: 5px;
            border-bottom: 1px solid #eee;
            padding-bottom: 3px;
        }
        @media print {
            body {
                padding: 0;
                font-size: 11px;
            }
            .header {
                margin-bottom: 10px;
                padding-bottom: 5px;
            }
            .logo {
                max-width: 80px;
            }
            .invoice-title {
                font-size: 16px;
            }
            table {
                page-break-inside: avoid;
            }
            .total-section {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ asset('storage/logo/logobgone1.png')}}" alt="Logo Toko" class="logo">
        <div class="invoice-title">INVOICE PEMBELIAN</div>
        <div>No. Invoice: <strong>{{ $order->kode_pesanan }}</strong></div>
        <div>Tanggal: <strong>{{ $order->created_at->format('d F Y') }}</strong></div>
    </div>

    <div class="invoice-info">
        <div class="info-box">
            <h3>Informasi Toko</h3>
            <p>
                <strong>Parfume BgOne</strong><br>
                Alamat :Jl. Prof. M.Yamin No.61, Sungai Bangkong<br>
                Kec. Pontianak Sel., Kota Pontianak, Kalimantan Barat 78113<br>
                Telepon: +62 812-5645-0033<br>
            </p>
        </div>

        <div class="info-box">
            <h3>Informasi Pembeli</h3>
            <p>
                <strong>{{ $order->pengguna->nama }}</strong><br>
                {{ $order->alamat_pengiriman }}<br>
                Telepon: {{ $order->detilpengguna->telepon ?? '-' }}<br>
                Email: {{ $order->pengguna->email }}
            </p>
        </div>
    </div>

    <div>
        @php
            $statusClass = [
                'menunggu_pembayaran' => 'status-menunggu',
                'diproses' => 'status-diproses',
                'dikirim' => 'status-dikirim',
                'selesai' => 'status-selesai',
                'dibatalkan' => 'status-dibatalkan'
            ][$order->status] ?? 'status';
        @endphp
        <span class="status {{ $statusClass }}">{{ strtoupper(str_replace('_', ' ', $order->status)) }}</span>
        <span> | Metode Pembayaran: {{ $order->metode_pembayaran ?? 'Transfer Bank' }}</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Qty</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->itemPesanan as $item)
            <tr>
                <td>{{ $item->produk->nama }}</td>
                <td>Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                <td>{{ $item->jumlah }}</td>
                <td class="text-right">Rp {{ number_format($item->harga_satuan * $item->jumlah, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr>
                <td>Ongkos Kirim</td>
                <td></td>
                <td></td>
                <td class="text-right">Rp {{ number_format($order->ongkos_kirim, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="total-section">
        <div class="total-row">
            <span>Subtotal Produk:</span>
            <span>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
        </div>
        <div class="total-row">
            <span>Ongkos Kirim:</span>
            <span>Rp {{ number_format($order->ongkos_kirim, 0, ',', '.') }}</span>
        </div>
        @if($order->total_diskon > 0)
        <div class="total-row">
            <span>Diskon:</span>
            <span>- Rp {{ number_format($order->total_diskon, 0, ',', '.') }}</span>
        </div>
        @endif
        <div class="total-row final">
            <span>TOTAL PEMBAYARAN:</span>
            <span>Rp {{ number_format($order->total_akhir, 0, ',', '.') }}</span>
        </div>
    </div>

    @if($order->pembayaran)
    <div class="payment-info">
        <h3>Informasi Pembayaran</h3>
        <p>
            <strong>Metode:</strong> {{ $order->pembayaran->metode }}<br>
            <strong>Status:</strong> {{ $order->pembayaran->status }}<br>
            <strong>Jumlah:</strong> Rp {{ number_format($order->pembayaran->jumlah, 0, ',', '.') }}<br>
            <strong>Tanggal Pembayaran:</strong> {{ $order->pembayaran->created_at->format('d F Y H:i') }}
        </p>
    </div>
    @endif

    <div class="footer">
        <p>Terima kasih telah berbelanja di toko kami.<br>
        Silahkan hubungi kami jika ada pertanyaan mengenai invoice ini.</p>
        <p>&copy; {{ date('Y') }} Parfume BgOne. All rights reserved.</p>
    </div>
</body>
<script>
    window.onload = function() {
        // Jika parameter print=1 ada di URL, langsung cetak
        if(window.location.search.includes('print=1')) {
            window.print();
        }
    }
</script>
</html>