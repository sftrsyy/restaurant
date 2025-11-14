<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Meja - Restaurant App</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: #f7f9f9;
            min-height: 100vh;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(122, 186, 58, 0.2);
            margin-bottom: 30px;
            text-align: center;
        }
        
        .header h1 {
            color: #7aba3a;
            font-size: 28px;
            font-weight: 700;
        }
        
        .table-detail {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(122, 186, 58, 0.2);
            overflow: hidden;
        }
        
        .table-header {
            background: #7aba3a;
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .table-number {
            font-size: 72px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .table-status {
            font-size: 24px;
            font-weight: 600;
            background: #dc3545;
            padding: 10px 20px;
            border-radius: 25px;
            display: inline-block;
        }
        
        .table-content {
            padding: 30px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .info-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #7aba3a;
        }
        
        .info-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }
        
        .pesanan-section {
            margin-top: 30px;
        }
        
        .section-title {
            font-size: 24px;
            font-weight: 700;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #7aba3a;
        }
        
        .pesanan-list {
            display: grid;
            gap: 15px;
        }
        
        .pesanan-item {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
        
        .pesanan-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .pesanan-id {
            font-weight: 700;
            color: #7aba3a;
        }
        
        .pesanan-time {
            font-size: 14px;
            color: #666;
        }
        
        .pesanan-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 10px;
        }
        
        .detail-item {
            font-size: 14px;
        }
        
        .detail-label {
            font-weight: 600;
            color: #666;
        }
        
        .detail-value {
            color: #333;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            font-size: 16px;
        }
        
        .btn-primary {
            background: #7aba3a;
            color: white;
        }
        
        .btn-primary:hover {
            background: #649d1a;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #545b62;
        }
        
        .btn-edit {
            background: #ff9800;
            color: white;
        }
        
        .btn-edit:hover {
            background: #f57c00;
        }
        
        .btn-delete {
            background: #f44336;
            color: white;
        }
        
        .btn-delete:hover {
            background: #d32f2f;
        }
        
        .table-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 30px;
        }
        
        .no-pesanan {
            text-align: center;
            padding: 40px;
            color: #666;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .table-content {
                padding: 20px;
            }
            
            .table-number {
                font-size: 48px;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .pesanan-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .table-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Detail Meja</h1>
        </div>
        
        <div class="table-detail">
            <div class="table-header">
                <div class="table-number">{{ $meja }}</div>
                <div class="table-status">
                    {{ $isOccupied ? 'Terpesan' : 'Tersedia' }}
                </div>
            </div>
            
            <div class="table-content">
                @if($isOccupied && $latestPesanan)
                    <div class="info-grid">
                        <div class="info-card">
                            <div class="info-label">Dipesan oleh</div>
                            <div class="info-value">{{ $latestPesanan->user->username ?? 'User tidak diketahui' }}</div>
                        </div>
                        
                        <div class="info-card">
                            <div class="info-label">Waktu Pemesanan</div>
                            <div class="info-value">{{ $latestPesanan->created_at->format('d/m/Y H:i') }}</div>
                        </div>
                        
                        <div class="info-card">
                            <div class="info-label">Total Pesanan</div>
                            <div class="info-value">{{ $pesananList->count() }} pesanan</div>
                        </div>
                        
                        <div class="info-card">
                            <div class="info-label">Status</div>
                            <div class="info-value">
                                <span style="color: #dc3545;">●</span> Aktif
                            </div>
                        </div>
                    </div>
                @endif
                
                @if($pesananList->count() > 0)
                    <div class="pesanan-section">
                        <h3 class="section-title">Riwayat Pesanan</h3>
                        <div class="pesanan-list">
                            @foreach($pesananList as $pesanan)
                                <div class="pesanan-item">
                                    <div class="pesanan-header">
                                        <div class="pesanan-id">#{{ $pesanan->idpesanan }}</div>
                                        <div class="pesanan-time">{{ $pesanan->created_at->format('d/m/Y H:i') }}</div>
                                    </div>
                                    <div class="pesanan-details">
                                        <div class="detail-item">
                                            <span class="detail-label">Menu:</span>
                                            <span class="detail-value">{{ $pesanan->menu->namamenu ?? 'Menu tidak ditemukan' }}</span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Jumlah:</span>
                                            <span class="detail-value">{{ $pesanan->jumlah }}</span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Dipesan oleh:</span>
                                            <span class="detail-value">{{ $pesanan->user->username ?? 'User tidak diketahui' }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="no-pesanan">
                        <h3>Tidak ada pesanan</h3>
                        <p>Belum ada pesanan untuk meja ini.</p>
                    </div>
                @endif
                
                <div class="table-actions">
                    @if($isOccupied)
                        <a href="{{ route('meja.edit', $meja) }}" class="btn btn-edit">Edit Meja</a>
                        <form action="{{ route('meja.destroy', $meja) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete" onclick="return confirm('Apakah Anda yakin ingin membebaskan meja nomor {{ $meja }}?')">Bebaskan Meja</button>
                        </form>
                    @endif
                    <a href="{{ route('meja.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>











