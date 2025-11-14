<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Menu - Restaurant App</title>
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
        
        .menu-detail {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(122, 186, 58, 0.2);
            overflow: hidden;
        }
        
        .menu-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            background: #f5f5f5;
        }
        
        .menu-content {
            padding: 30px;
        }
        
        .menu-title {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin-bottom: 15px;
        }
        
        .menu-price {
            font-size: 28px;
            font-weight: 700;
            color: #7aba3a;
            margin-bottom: 20px;
        }
        
        .menu-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .info-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #7aba3a;
        }
        
        .info-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }
        
        .menu-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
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
        
        .placeholder-image {
            width: 100%;
            height: 400px;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 18px;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .menu-content {
                padding: 20px;
            }
            
            .menu-title {
                font-size: 24px;
            }
            
            .menu-price {
                font-size: 24px;
            }
            
            .menu-info {
                grid-template-columns: 1fr;
            }
            
            .menu-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Detail Menu</h1>
        </div>
        
        <div class="menu-detail">
            @if($menu->foto)
                <img src="{{ Storage::url($menu->foto) }}" alt="{{ $menu->namamenu }}" class="menu-image">
            @else
                <div class="placeholder-image">
                    📷 Tidak ada foto tersedia
                </div>
            @endif
            
            <div class="menu-content">
                <h2 class="menu-title">{{ $menu->namamenu }}</h2>
                <p class="menu-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                
                <div class="menu-info">
                    <div class="info-item">
                        <div class="info-label">ID Menu</div>
                        <div class="info-value">#{{ $menu->idmenu }}</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Tanggal Dibuat</div>
                        <div class="info-value">{{ $menu->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Terakhir Diupdate</div>
                        <div class="info-value">{{ $menu->updated_at->format('d/m/Y H:i') }}</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Status</div>
                        <div class="info-value">
                            <span style="color: #28a745;">●</span> Aktif
                        </div>
                    </div>
                </div>
                
                <div class="menu-actions">
                    <a href="{{ route('menu.edit', $menu->idmenu) }}" class="btn btn-edit">Edit Menu</a>
                    <a href="{{ route('menu.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
                    <form action="{{ route('menu.destroy', $menu->idmenu) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">Hapus Menu</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>











