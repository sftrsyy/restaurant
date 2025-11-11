<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Menu - Restaurant App</title>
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
            margin-left: 10px; /* beri sedikit margin kiri */
            flex-grow: 1; /* supaya mengambil space tersisa */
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
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .menu-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(122, 186, 58, 0.2);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(122, 186, 58, 0.3);
        }
        
        .menu-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #f5f5f5;
        }
        
        .menu-content {
            padding: 20px;
        }
        
        .menu-title {
            font-size: 18px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }
        
        .menu-price {
            font-size: 20px;
            font-weight: 700;
            color: #7aba3a;
            margin-bottom: 15px;
        }
        
        .menu-actions {
            display: flex;
            gap: 8px;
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
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #666;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(122, 186, 58, 0.2);
        }
        
        .placeholder-image {
            width: 100%;
            height: 200px;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 14px;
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
            
            .menu-grid {
                grid-template-columns: 1fr;
            }
            
            .menu-actions {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            @include('components.back-to-dashboard', ['label' => 'Back', 'class' => 'btn btn-back'])
            <h1>Manajemen Menu</h1>
            <a href="{{ route('menu.create') }}" class="btn btn-primary">Tambah Menu Baru</a>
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
        
        @if($menus->count() > 0)
            <div class="menu-grid">
                @foreach($menus as $menu)
                    <div class="menu-card">
                        @if($menu->foto)
                            <img src="{{ Storage::url($menu->foto) }}" alt="{{ $menu->namamenu }}" class="menu-image">
                        @else
                            <div class="placeholder-image">
                                📷 Tidak ada foto
                            </div>
                        @endif
                        
                        <div class="menu-content">
                            <h3 class="menu-title">{{ $menu->namamenu }}</h3>
                            <p class="menu-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                            
                            <div class="menu-actions">
                                <a href="{{ route('menu.show', $menu->idmenu) }}" class="btn btn-view">Lihat</a>
                                <a href="{{ route('menu.edit', $menu->idmenu) }}" class="btn btn-edit">Edit</a>
                                <form action="{{ route('menu.destroy', $menu->idmenu) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="no-data">
                <h3>Tidak ada menu</h3>
                <p>Belum ada menu yang dibuat. <a href="{{ route('menu.create') }}">Buat menu pertama</a></p>
            </div>
        @endif
    </div>
</body>
</html>

