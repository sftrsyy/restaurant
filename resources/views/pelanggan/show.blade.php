<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pelanggan - Restaurant App</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; }
        body { background: #f7f9f9; min-height: 100vh; }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(122, 186, 58, 0.2); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .header h1 { color: #7aba3a; font-size: 24px; font-weight: 700; }
        .row { display: grid; grid-template-columns: 150px 1fr; gap: 10px 20px; margin-bottom: 10px; }
        .label { color: #666; font-weight: 600; }
        .actions { display:flex; gap:10px; margin-top: 20px; }
        .btn { padding: 10px 18px; border: none; border-radius: 8px; cursor: pointer; text-decoration: none; font-weight: 600; transition: all 0.3s ease; display: inline-block; }
        .btn-primary { background: #7aba3a; color: white; }
        .btn-primary:hover { background: #649d1a; }
        .btn-danger { background: #f44336; color: white; }
        .btn-danger:hover { background: #d32f2f; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            @include('components.back-to-dashboard', ['label' => 'Back', 'class' => 'btn'])
            <h1>Detail Pelanggan</h1>
        </div>
        <div class="card">
            <div class="row"><div class="label">ID</div><div>#{{ $pelanggan->idpelanggan }}</div></div>
            <div class="row"><div class="label">Nama</div><div>{{ $pelanggan->namapelanggan }}</div></div>
            <div class="row"><div class="label">Jenis Kelamin</div><div>{{ $pelanggan->jeniskelamin }}</div></div>
            <div class="row"><div class="label">No HP</div><div>{{ $pelanggan->nohp }}</div></div>
            <div class="row"><div class="label">Alamat</div><div>{{ $pelanggan->alamat }}</div></div>

            <div class="actions">
                <a href="{{ route('pelanggan.edit', $pelanggan->idpelanggan) }}" class="btn btn-primary">Edit</a>
                <form action="{{ route('pelanggan.destroy', $pelanggan->idpelanggan) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Hapus pelanggan ini?')">Hapus</button>
                </form>
                <a href="{{ route('pelanggan.index') }}" class="btn">Kembali ke daftar</a>
            </div>
        </div>
    </div>
</body>
</html>












