<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Transaksi - Restaurant App</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; }
        body { background:#f7f9f9; min-height:100vh; }
        .container { max-width:1200px; margin:0 auto; padding:20px; }
        .header { background:white; padding:20px; border-radius:12px; box-shadow:0 4px 15px rgba(122,186,58,.2); margin-bottom:30px; display:flex; justify-content:space-between; align-items:center; gap:20px; }
        .header h1 { color:#7aba3a; font-size:28px; font-weight:700; margin-left:10px; flex-grow:1; }
        .btn { padding:12px 24px; border:none; border-radius:8px; cursor:pointer; text-decoration:none; font-weight:600; transition:.3s; display:inline-block; }
        .btn-primary { background:#7aba3a; color:white; }
        .btn-primary:hover { background:#649d1a; }
        .table-container { background:white; border-radius:12px; box-shadow:0 4px 15px rgba(122,186,58,.2); overflow:hidden; }
        table { width:100%; border-collapse:collapse; }
        th, td { padding:15px; text-align:left; border-bottom:1px solid #eee; }
        th { background:#7aba3a; color:white; font-weight:600; }
        tr:hover { background:#f9f9f9; }
        .actions { display:flex; gap:8px; }
        .btn-edit { background:#ff9800; color:white; padding:8px 16px; font-size:14px; }
        .btn-edit:hover { background:#f57c00; }
        .btn-delete { background:#f44336; color:white; padding:8px 16px; font-size:14px; }
        .btn-delete:hover { background:#d32f2f; }
        .btn-download { background:#9c27b0; color:white; padding:8px 16px; font-size:14px; }
        .btn-download:hover { background:#7b1fa2; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            @include('components.back-to-dashboard', ['label' => 'Back', 'class' => 'btn'])
            <h1>Transaksi</h1>
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary">Tambah Transaksi</a>
        </div>

        @if(session('success'))
            <div style="background:#d4edda;color:#155724;border:1px solid #c3e6cb;padding:15px;border-radius:8px;margin-bottom:20px;">{{ session('success') }}</div>
        @endif

        <div class="table-container">
            @if(($transaksiList ?? collect())->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Pelanggan</th>
                            <th>Pesanan</th>
                            <th>Meja</th>
                            <th>Total</th>
                            <th>Bayar</th>
                            <th>Kembalian</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksiList as $t)
                            <tr>
                                <td>#{{ $t->idtransaksi }}</td>
                                <td>{{ $t->pelanggan->namapelanggan ?? '-' }}</td>
                                <td>#{{ $t->idpesanan }}</td>
                                <td>{{ $t->meja }}</td>
                                <td>Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($t->bayar, 0, ',', '.') }}</td>
                                <td style="color:#7aba3a; font-weight:bold;">Rp {{ number_format($t->bayar - $t->total, 0, ',', '.') }}</td>
                                <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('transaksi.show', $t->idtransaksi) }}" class="btn btn-edit">Detail</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div style="padding:40px;text-align:center;color:#666;">Belum ada transaksi.</div>
            @endif
        </div>
    </div>
</body>
</html>


