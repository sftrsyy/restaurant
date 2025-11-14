<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi - Restaurant App</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; }
        body { background:#f7f9f9; min-height:100vh; }
        .container { max-width:1200px; margin:0 auto; padding:20px; }
        .header { background:white; padding:20px; border-radius:12px; box-shadow:0 4px 15px rgba(122,186,58,.2); margin-bottom:30px; display:flex; justify-content:space-between; align-items:center; gap:20px; }
        .header h1 { color:#7aba3a; font-size:28px; font-weight:700; margin-left:10px; flex-grow:1; }
        .filters { background:white; padding:20px; border-radius:12px; box-shadow:0 4px 15px rgba(122,186,58,.2); margin-bottom:20px; display:flex; gap:10px; align-items:center; flex-wrap:wrap; }
        label { font-weight:600; color:#333; }
        input[type="date"] { padding:10px 12px; border:1px solid #ddd; border-radius:8px; }
        .btn { padding:10px 18px; border:none; border-radius:8px; cursor:pointer; text-decoration:none; font-weight:600; transition:.3s; display:inline-block; }
        .btn-primary { background:#7aba3a; color:white; }
        .btn-primary:hover { background:#649d1a; }
        .table-container { background:white; border-radius:12px; box-shadow:0 4px 15px rgba(122,186,58,.2); overflow:hidden; }
        table { width:100%; border-collapse:collapse; }
        th, td { padding:15px; text-align:left; border-bottom:1px solid #eee; }
        th { background:#7aba3a; color:white; font-weight:600; }
        tr:hover { background:#f9f9f9; }
        .summary { background:white; padding:15px; border-radius:12px; box-shadow:0 4px 15px rgba(122,186,58,.2); margin-top:20px; font-weight:700; color:#4a752c; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            @include('components.back-to-dashboard', ['label' => 'Back', 'class' => 'btn'])
            <h1>Laporan Transaksi</h1>
        </div>

        <form class="filters" method="GET" action="{{ route('laporan.index') }}">
            <div>
                <label for="start_date">Dari</label>
                <input type="date" id="start_date" name="start_date" value="{{ $start }}">
            </div>
            <div>
                <label for="end_date">Sampai</label>
                <input type="date" id="end_date" name="end_date" value="{{ $end }}">
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
            <div>
                <a href="{{ route('laporan.download-pdf', ['start_date' => $start, 'end_date' => $end]) }}" class="btn" style="background:#e74c3c; color:white;">Download PDF</a>
            </div>
        </form>

        <div class="table-container">
            @if(($laporan ?? collect())->count() > 0)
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
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($laporan as $t)
                            <tr>
                                <td>#{{ $t->idtransaksi }}</td>
                                <td>{{ $t->pelanggan->namapelanggan ?? '-' }}</td>
                                <td>
                                    <ul style="margin: 0; padding-left: 20px; list-style-type: none;">
                                        @foreach($t->pesanan_list as $pesanan)
                                            @if($pesanan)
                                                <li>{{ $pesanan->menu->namamenu ?? 'Menu tidak ditemukan' }} (x{{ $pesanan->jumlah }})</li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </td>
                                <td>{{ $t->meja }}</td>
                                <td>Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($t->bayar, 0, ',', '.') }}</td>
                                <td style="color:#7aba3a; font-weight:bold;">Rp {{ number_format($t->bayar - $t->total, 0, ',', '.') }}</td>
                                <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div style="padding:40px;text-align:center;color:#666;">Tidak ada data untuk rentang tanggal ini.</div>
            @endif
        </div>

        <div class="summary">
            <div style="margin-bottom: 10px;">Total Transaksi: {{ $totalTransaksi ?? 0 }} transaksi</div>
            <div>Total Pendapatan: Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</div>
        </div>
    </div>
</body>
</html>





