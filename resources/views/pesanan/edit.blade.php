<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pesanan - Restaurant App</title>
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
            max-width: 600px;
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
        
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(122, 186, 58, 0.2);
        }
        
        .info-box {
            background: #e3f2fd;
            border: 1px solid #bbdefb;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .info-box h3 {
            color: #1976d2;
            margin-bottom: 10px;
        }
        
        .info-box p {
            color: #424242;
            margin: 5px 0;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        input, select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        
        input:focus, select:focus {
            outline: none;
            border-color: #7aba3a;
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
        
        .form-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: 600;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .error {
            color: #dc3545;
            font-size: 14px;
            margin-top: 5px;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .form-container {
                padding: 20px;
            }
            
            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Edit Pesanan</h1>
        </div>
        
        <div class="form-container">
            <div class="info-box">
                <h3>Informasi Pesanan</h3>
                <p><strong>ID Pesanan:</strong> #{{ $pesanan->idpesanan }}</p>
                <p><strong>Dibuat oleh:</strong> {{ $pesanan->user->username ?? 'User tidak diketahui' }}</p>
                <p><strong>Dibuat:</strong> {{ $pesanan->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Terakhir Diupdate:</strong> {{ $pesanan->updated_at->format('d/m/Y H:i') }}</p>
                <p><strong>Diedit oleh:</strong> {{ Auth::user()->username ?? 'User tidak diketahui' }}</p>
                <p><em>User ID akan diupdate otomatis berdasarkan user yang sedang login</em></p>
            </div>
            
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            
            <form action="{{ route('pesanan.updateMeja', $meja) }}" method="POST">
                @csrf
                @method('PUT')

                @foreach($pesananList as $pesanan)
                    <div class="form-group">
                        <label>Menu (Pesanan #{{ $pesanan->idpesanan }})</label>
                        <select name="idmenu[{{ $pesanan->idpesanan }}]" required>
                            <option value="">Pilih Menu</option>
                            @foreach($menus as $menu)
                                <option value="{{ $menu->idmenu }}" 
                                    {{ $pesanan->idmenu == $menu->idmenu ? 'selected' : '' }}>
                                    {{ $menu->namamenu }} - Rp {{ number_format($menu->harga,0,',','.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah[{{ $pesanan->idpesanan }}]" value="{{ $pesanan->jumlah }}" min="1" required>
                    </div>
                    <hr>
                @endforeach

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Semua Pesanan</button>
                    <a href="{{ route('pesanan.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
