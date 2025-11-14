<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
            color: #333;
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
        }
        
        .header h2 {
            margin: 5px 0 0 0;
            font-size: 16px;
            color: #7f8c8d;
        }
        
        .info-section {
            margin-bottom: 20px;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .info-label {
            font-weight: bold;
            color: #2c3e50;
        }
        
        .info-value {
            color: #34495e;
        }
        
        .summary-section {
            margin-bottom: 20px;
            background-color: #e8f5e8;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #27ae60;
        }
        
        .summary-title {
            font-size: 16px;
            font-weight: bold;
            color: #27ae60;
            margin-bottom: 10px;
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .summary-item {
            text-align: center;
        }
        
        .summary-number {
            font-size: 20px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .summary-label {
            font-size: 12px;
            color: #7f8c8d;
            margin-top: 5px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: white;
        }
        
        th {
            background-color: #34495e;
            color: white;
            padding: 12px 8px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
        }
        
        td {
            padding: 10px 8px;
            border-bottom: 1px solid #ddd;
            font-size: 10px;
        }
        
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        tr:hover {
            background-color: #e8f4f8;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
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
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN TRANSAKSI</h1>
        <h2>Restaurant</h2>
    </div>

    <div class="info-section">
        <div class="info-row">
            <span class="info-label">Periode Laporan:</span>
            <span class="info-value">
                @if($start && $end)
                    {{ \Carbon\Carbon::parse($start)->format('d F Y') }} - {{ \Carbon\Carbon::parse($end)->format('d F Y') }}
                @elseif($start)
                    Dari {{ \Carbon\Carbon::parse($start)->format('d F Y') }}
                @elseif($end)
                    Sampai {{ \Carbon\Carbon::parse($end)->format('d F Y') }}
                @else
                    Semua Data
                @endif
            </span>
        </div>
        <div class="info-row">
            <span class="info-label">Tanggal Cetak:</span>
            <span class="info-value">{{ \Carbon\Carbon::now()->format('d F Y, H:i') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Total Data:</span>
            <span class="info-value">{{ $totalTransaksi ?? $laporan->count() }} transaksi</span>
        </div>
    </div>

    <div class="summary-section">
        <div class="summary-title">RINGKASAN PENDAPATAN</div>
        <div class="summary-grid">
            <div class="summary-item">
                <div class="summary-number">{{ $totalTransaksi }}</div>
                <div class="summary-label">Total Transaksi</div>
            </div>
            <div class="summary-item">
                <div class="summary-number currency">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                <div class="summary-label">Total Pendapatan</div>
            </div>
        </div>
    </div>

    @if($laporan->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>ID Transaksi</th>
                    <th>Pelanggan</th>
                    <th>Menu</th>
                    <th>Meja</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Bayar</th>
                    <th>Kembalian</th>
                </tr>
            </thead>
            <tbody>
                @foreach($laporan as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') }}</td>
                        <td>#{{ $item->idtransaksi }}</td>
                        <td>{{ $item->pelanggan->namapelanggan ?? 'N/A' }}</td>
                        <td>
                            @foreach($item->pesanan_list as $pesanan)
                                @if($pesanan)
                                    • {{ $pesanan->menu->namamenu ?? 'Menu tidak ditemukan' }} (x{{ $pesanan->jumlah }})<br>
                                @endif
                            @endforeach
                        </td>
                        <td class="text-center">{{ $item->meja }}</td>
                        <td class="text-center">{{ collect($item->pesanan_list)->filter()->sum('jumlah') }}</td>
                        <td class="text-right currency">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                        <td class="text-right currency">Rp {{ number_format($item->bayar, 0, ',', '.') }}</td>
                        <td class="text-right currency">Rp {{ number_format($item->bayar - $item->total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-data">
            <h3>Tidak ada data transaksi untuk periode yang dipilih</h3>
            <p>Silakan pilih periode lain atau tambahkan data transaksi terlebih dahulu.</p>
        </div>
    @endif

    <div class="footer">
        <p>Dicetak pada {{ \Carbon\Carbon::now()->format('d F Y, H:i:s') }} | Restaurant</p>
    </div>
</body>
</html>







