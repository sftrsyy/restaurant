<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pelanggan - Restaurant App</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; }
        body { background: #f7f9f9; min-height: 100vh; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(122, 186, 58, 0.2); margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; gap: 20px; }
        .header h1 { color: #7aba3a; font-size: 28px; font-weight: 700; margin-left: 10px; flex-grow: 1; }
        .btn { padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; text-decoration: none; font-weight: 600; transition: all 0.3s ease; display: inline-block; }
        .btn-primary { background: #7aba3a; color: white; }
        .btn-primary:hover { background: #649d1a; }
        .btn-edit { background: #ff9800; color: white; padding: 8px 16px; font-size: 14px; }
        .btn-edit:hover { background: #f57c00; }
        .btn-delete { background: #f44336; color: white; padding: 8px 16px; font-size: 14px; }
        .btn-delete:hover { background: #d32f2f; }
        .table-container { background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(122, 186, 58, 0.2); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #7aba3a; color: white; font-weight: 600; }
        tr:hover { background: #f9f9f9; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 8px; font-weight: 600; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        @media (max-width: 768px) {
            .container { padding: 10px; }
            .header { flex-direction: column; gap: 15px; text-align: center; }
            table { font-size: 14px; }
            th, td { padding: 10px 8px; }
        }
    </style>
    </head>
    <body>
    <div class="container">
        <div class="header">
            @include('components.back-to-dashboard', ['label' => 'Back', 'class' => 'btn'])
            <h1>Pelanggan</h1>
            <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">Tambah Pelanggan</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-container">
            @if($pelangganList->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>No HP</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pelangganList as $p)
                            <tr>
                                <td>#{{ $p->idpelanggan }}</td>
                                <td>{{ $p->namapelanggan }}</td>
                                <td>{{ $p->jeniskelamin }}</td>
                                <td>{{ $p->nohp }}</td>
                                <td>{{ $p->alamat }}</td>
                                <td>
                                    <a href="{{ route('pelanggan.show', $p->idpelanggan) }}" class="btn btn-edit">Detail</a>
                                    <a href="{{ route('pelanggan.edit', $p->idpelanggan) }}" class="btn btn-edit">Edit</a>
                                    <form action="{{ route('pelanggan.destroy', $p->idpelanggan) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete" onclick="return confirm('Hapus pelanggan ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div style="padding: 40px; text-align:center; color:#666;">Belum ada pelanggan.</div>
            @endif
        </div>
    </div>
    </body>
    </html>












