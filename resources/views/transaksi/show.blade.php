<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi - Restaurant App</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; }
        body { background:#f7f9f9; min-height:100vh; }
        .container { max-width:800px; margin:0 auto; padding:20px; }
        .card { background:white; padding:20px; border-radius:12px; box-shadow:0 4px 15px rgba(122,186,58,.2); }
        .header { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; }
        .header h1 { color:#7aba3a; font-size:24px; font-weight:700; }
        .row { display:grid; grid-template-columns: 150px 1fr; gap:10px 20px; margin-bottom:10px; }
        .label { color:#666; font-weight:600; }
        .actions { display:flex; gap:10px; margin-top:20px; }
        .btn { padding:10px 18px; border:none; border-radius:8px; cursor:pointer; text-decoration:none; font-weight:600; transition:.3s; display:inline-block; }
        .btn-primary { background:#7aba3a; color:white; }
        .btn-primary:hover { background:#649d1a; }
        .btn-danger { background:#f44336; color:white; }
        .btn-danger:hover { background:#d32f2f; }
        .btn-download { background:#9c27b0; color:white; }
        .btn-download:hover { background:#7b1fa2; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            @include('components.back-to-dashboard', ['label' => 'Back', 'class' => 'btn'])
            <h1>Detail Transaksi</h1>
        </div>
        <div class="card">
            <div class="row"><div class="label">ID</div><div>#{{ $transaksi->idtransaksi }}</div></div>
            <div class="row"><div class="label">Pelanggan</div><div>{{ $transaksi->pelanggan->namapelanggan ?? '-' }}</div></div>
            <div class="row"><div class="label">Pesanan</div><div>#{{ $transaksi->idpesanan }}</div></div>
            <div class="row"><div class="label">Meja</div><div>{{ $transaksi->meja }}</div></div>
            <div class="row"><div class="label">Total</div><div>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</div></div>
            <div class="row"><div class="label">Bayar</div><div>Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</div></div>
            <div class="row"><div class="label">Kembalian</div><div style="color:#7aba3a; font-weight:bold;">Rp {{ number_format($transaksi->bayar - $transaksi->total, 0, ',', '.') }}</div></div>
            <div class="row"><div class="label">Tanggal</div><div>{{ $transaksi->created_at->format('d/m/Y H:i') }}</div></div>

            <div class="actions">
                <a href="{{ route('transaksi.download-pdf', $transaksi->idtransaksi) }}" class="btn btn-download">Download PDF</a>
                <a href="{{ route('transaksi.index') }}" class="btn">Kembali ke daftar</a>
            </div>
        </div>
    </div>
</body>
</html>



