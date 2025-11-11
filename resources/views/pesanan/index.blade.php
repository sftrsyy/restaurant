<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pesanan - Restaurant App</title>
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
        
        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(122, 186, 58, 0.2);
            overflow: hidden;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        th {
            background: #7aba3a;
            color: white;
            font-weight: 600;
        }
        
        tr:hover {
            background: #f9f9f9;
        }
        
        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-completed {
            background: #d4edda;
            color: #155724;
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
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        
        .actions {
            display: flex;
            gap: 8px;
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
            
            table {
                font-size: 14px;
            }
            
            th, td {
                padding: 10px 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            @include('components.back-to-dashboard', ['label' => 'Back', 'class' => 'btn btn-back'])
            <h1>Pesanan</h1>
            <a href="{{ route('pesanan.create') }}" class="btn btn-primary">Tambah Pesanan Baru</a>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        <div class="table-container">
            @if($pesananList->count() > 0)
                <table id="pesananTable">
                    <thead>
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Menu</th>
                            <th>Meja</th>
                            <th>Pelanggan</th>
                            <th>Dibuat Oleh</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
@foreach($pesananList as $groupKey => $pesanans)
    @php
        $first = $pesanans->first();
    @endphp
    <tr>
        <td>#{{ $first->idpesanan }}</td>
        <td>
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($pesanans as $p)
                    <li>{{ $p->menu->namamenu ?? 'Menu tidak ditemukan' }} (x{{ $p->jumlah }})</li>
                @endforeach
            </ul>
        </td>
        <td>Meja {{ $first->meja }}</td>
        <td>{{ $first->pelanggan->namapelanggan ?? 'Tidak ada' }}</td>
        <td>{{ $first->user->username ?? 'User tidak diketahui' }}</td>
        <td>{{ $first->created_at->format('d/m/Y H:i') }}</td>
        <td>
            <div class="actions">
                <form action="{{ route('pesanan.destroy', $first->idpesanan) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus pesanan ini?')">Hapus</button>
                </form>
            </div>
        </td>
    </tr>
@endforeach
</tbody>

                </table>
            @else
                <div class="no-data">
                    <h3>Tidak ada pesanan</h3>
                    <p>Belum ada pesanan yang dibuat. <a href="{{ route('pesanan.create') }}">Buat pesanan pertama</a></p>
                </div>
            @endif
        </div>
    </div>
</body>
</html>

