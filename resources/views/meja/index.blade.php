<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entri Meja - Restaurant App</title>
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
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(122, 186, 58, 0.2);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }
        
        .header h1 {
            color: #7aba3a;
            font-size: 28px;
            font-weight: 700;
            flex-grow: 1;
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
            padding: 8px 16px;
            font-size: 14px;
        }
        
        .btn-edit:hover {
            background: #f57c00;
        }
        
        .btn-delete {
            background: #f44336;
            color: white;
            padding: 8px 16px;
            font-size: 14px;
        }
        
        .btn-delete:hover {
            background: #d32f2f;
        }
        
        .btn-view {
            background: #2196f3;
            color: white;
            padding: 8px 16px;
            font-size: 14px;
        }
        
        .btn-view:hover {
            background: #1976d2;
        }
        
        .tables-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .table-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(122, 186, 58, 0.2);
            padding: 20px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 3px solid transparent;
        }
        
        .table-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(122, 186, 58, 0.3);
        }
        
        .table-card.available {
            border-color: #28a745;
        }
        
        .table-card.occupied {
            border-color: #dc3545;
        }
        
        .table-number {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .table-card.available .table-number {
            color: #28a745;
        }
        
        .table-card.occupied .table-number {
            color: #dc3545;
        }
        
        .table-status {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
            padding: 8px 16px;
            border-radius: 20px;
            display: inline-block;
        }
        
        .table-card.available .table-status {
            background: #d4edda;
            color: #155724;
        }
        
        .table-card.occupied .table-status {
            background: #f8d7da;
            color: #721c24;
        }
        
        .table-info {
            margin-bottom: 15px;
            font-size: 14px;
            color: #666;
        }
        
        .table-actions {
            display: flex;
            gap: 8px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: 600;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .stats {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            justify-content: center;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(122, 186, 58, 0.2);
            text-align: center;
            min-width: 150px;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            color: #666;
        }
        
        .available .stat-number {
            color: #28a745;
        }
        
        .occupied .stat-number {
            color: #dc3545;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .tables-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
            
            .stats {
                flex-direction: column;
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
            @include('components.back-to-dashboard', ['label' => 'Kembali', 'class' => 'btn btn-secondary'])
            <h1>Entri Meja</h1>
            <a href="{{ route('meja.create') }}" class="btn btn-primary">Pesan Meja</a>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        
        @php
            $availableCount = collect($tables)->where('status', 'tersedia')->count();
            $occupiedCount = collect($tables)->where('status', 'terpesan')->count();
        @endphp
        
        <div class="stats">
            <div class="stat-card available">
                <div class="stat-number">{{ $availableCount }}</div>
                <div class="stat-label">Meja Tersedia</div>
            </div>
            <div class="stat-card occupied">
                <div class="stat-number">{{ $occupiedCount }}</div>
                <div class="stat-label">Meja Terpesan</div>
            </div>
        </div>
        
        <div class="tables-grid">
            @foreach($tables as $table)
                <div class="table-card {{ $table['status'] === 'tersedia' ? 'available' : 'occupied' }}">
                    <div class="table-number">{{ $table['nomor'] }}</div>
                    <div class="table-status">
                        {{ $table['status'] === 'tersedia' ? 'Tersedia' : 'Terpesan' }}
                    </div>
                    
                    @if($table['status'] === 'terpesan' && $table['pesanan'])
                        <div class="table-info">
                            <strong>Dipesan oleh:</strong> {{ $table['dipesan_oleh'] }}<br>
                            <strong>Waktu:</strong> {{ $table['waktu_pemesanan']->format('d/m/Y H:i') }}
                        </div>
                    @endif
                    
                    <div class="table-actions">
                        @if($table['status'] === 'tersedia')
                            <a href="{{ route('meja.create') }}?meja={{ $table['nomor'] }}" class="btn btn-primary">Pesan</a>
                        @else
                            <a href="{{ route('meja.show', $table['nomor']) }}" class="btn btn-view">Detail</a>
                            <a href="{{ route('meja.edit', $table['nomor']) }}" class="btn btn-edit">Edit</a>
                            <form action="{{ route('meja.destroy', $table['nomor']) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete" onclick="return confirm('Apakah Anda yakin ingin membebaskan meja nomor {{ $table['nomor'] }}?')">Bebaskan</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>

