<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk Transaksi #{{ $transaksi->idtransaksi }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
            color: #333;
            background-color: white;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #2c3e50;
            font-weight: bold;
        }
        
        .header h2 {
            margin: 5px 0 0 0;
            font-size: 16px;
            color: #7f8c8d;
        }
        
        .receipt-info {
            margin-bottom: 25px;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #7aba3a;
        }
        
        .receipt-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding: 5px 0;
        }
        
        .receipt-label {
            font-weight: bold;
            color: #2c3e50;
            min-width: 120px;
        }
        
        .receipt-value {
            color: #34495e;
            text-align: right;
        }
        
        .customer-section {
            margin-bottom: 25px;
            background-color: #e8f4f8;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #3498db;
        }
        
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .order-details {
            margin-bottom: 25px;
            background-color: #fff3cd;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #ffc107;
        }
        
        .order-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .item-name {
            font-weight: bold;
            color: #2c3e50;
        }
        
        .item-details {
            color: #7f8c8d;
            font-size: 11px;
        }
        
        .item-price {
            font-weight: bold;
            color: #27ae60;
            text-align: right;
        }
        
        .payment-section {
            background-color: #d4edda;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #28a745;
            margin-bottom: 25px;
        }
        
        .payment-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 8px 0;
            font-size: 14px;
        }
        
        .payment-row.total {
            border-top: 2px solid #28a745;
            padding-top: 15px;
            margin-top: 15px;
            font-size: 16px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .payment-row.change {
            color: #28a745;
            font-weight: bold;
        }
        
        .payment-label {
            font-weight: bold;
        }
        
        .payment-value {
            text-align: right;
        }
        
        .currency {
            font-weight: bold;
            color: #27ae60;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #7f8c8d;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
        
        .thank-you {
            text-align: center;
            margin: 20px 0;
            font-size: 14px;
            color: #7aba3a;
            font-weight: bold;
        }
        
        .divider {
            height: 2px;
            background: linear-gradient(to right, #7aba3a, #27ae60);
            margin: 20px 0;
            border-radius: 1px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>STRUK TRANSAKSI</h1>
        <h2>Restaurant</h2>
    </div>

    <div class="receipt-info">
        <div class="receipt-row">
            <span class="receipt-label">No. Transaksi:</span>
            <span class="receipt-value">#{{ $transaksi->idtransaksi }}</span>
        </div>
        <div class="receipt-row">
            <span class="receipt-label">Tanggal:</span>
            <span class="receipt-value">{{ \Carbon\Carbon::parse($transaksi->created_at)->format('d F Y, H:i') }}</span>
        </div>
        <div class="receipt-row">
            <span class="receipt-label">Meja:</span>
            <span class="receipt-value">{{ $transaksi->meja }}</span>
        </div>
    </div>

    <div class="customer-section">
        <div class="section-title">Data Pelanggan</div>
        <div class="receipt-row">
            <span class="receipt-label">Nama:</span>
            <span class="receipt-value">{{ $transaksi->pelanggan->namapelanggan ?? 'N/A' }}</span>
        </div>
        <div class="receipt-row">
            <span class="receipt-label">Jenis Kelamin:</span>
            <span class="receipt-value">{{ $transaksi->pelanggan->jeniskelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
        </div>
        <div class="receipt-row">
            <span class="receipt-label">No. HP:</span>
            <span class="receipt-value">{{ $transaksi->pelanggan->nohp ?? 'N/A' }}</span>
        </div>
        <div class="receipt-row">
            <span class="receipt-label">Alamat:</span>
            <span class="receipt-value">{{ $transaksi->pelanggan->alamat ?? 'N/A' }}</span>
        </div>
    </div>

    <div class="order-details">
        <div class="section-title">Detail Pesanan</div>
        @if(isset($transaksi->pesanan_list))
            @foreach($transaksi->pesanan_list as $pesanan)
                @if($pesanan)
                    <div class="order-item">
                        <div>
                            <div class="item-name">{{ $pesanan->menu->namamenu ?? 'Menu tidak ditemukan' }}</div>
                            <div class="item-details">Jumlah: {{ $pesanan->jumlah ?? 'N/A' }} porsi</div>
                        </div>
                        <div class="item-price">
                            Rp {{ number_format(($pesanan->menu->harga ?? 0) * ($pesanan->jumlah ?? 1), 0, ',', '.') }}
                        </div>
                    </div>
                @endif
            @endforeach
        @else
            <div class="order-item">
                <div>
                    <div class="item-name">{{ $transaksi->pesanan->menu->namamenu ?? 'Menu tidak ditemukan' }}</div>
                    <div class="item-details">Jumlah: {{ $transaksi->pesanan->jumlah ?? 'N/A' }} porsi</div>
                </div>
                <div class="item-price">
                    Rp {{ number_format(($transaksi->pesanan->menu->harga ?? 0) * ($transaksi->pesanan->jumlah ?? 1), 0, ',', '.') }}
                </div>
            </div>
        @endif
    </div>

    <div class="divider"></div>

    <div class="payment-section">
        <div class="section-title">Rincian Pembayaran</div>
        <div class="payment-row">
            <span class="payment-label">Subtotal:</span>
            <span class="payment-value currency">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span>
        </div>
        <div class="payment-row">
            <span class="payment-label">Jumlah Bayar:</span>
            <span class="payment-value currency">Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</span>
        </div>
        <div class="payment-row change">
            <span class="payment-label">Kembalian:</span>
            <span class="payment-value currency">Rp {{ number_format($transaksi->bayar - $transaksi->total, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="thank-you">
        Terima kasih atas kunjungan Anda!
    </div>

    <div class="footer">
        <p>Struk ini dicetak pada {{ \Carbon\Carbon::now()->format('d F Y, H:i:s') }}</p>
        <p>Restaurant Management System</p>
    </div>
</body>
</html>







