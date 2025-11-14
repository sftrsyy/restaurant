<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggan - Restaurant App</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; }
        body { background: #f7f9f9; min-height: 100vh; }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(122, 186, 58, 0.2); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .header h1 { color: #7aba3a; font-size: 24px; font-weight: 700; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 6px; color: #333; font-weight: 600; }
        input, select, textarea { width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 8px; }
        .btn { padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; text-decoration: none; font-weight: 600; transition: all 0.3s ease; display: inline-block; }
        .btn-primary { background: #7aba3a; color: white; }
        .btn-primary:hover { background: #649d1a; }
        .actions { display:flex; gap:10px; margin-top: 10px; }
        .error { color: #d32f2f; font-size: 14px; margin-top: 6px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            @include('components.back-to-dashboard', ['label' => 'Back', 'class' => 'btn'])
            <h1>Edit Pelanggan</h1>
        </div>
        <div class="card">
            <form action="{{ route('pelanggan.update', $pelanggan->idpelanggan) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="namapelanggan">Nama Pelanggan</label>
                    <input type="text" name="namapelanggan" id="namapelanggan" value="{{ old('namapelanggan', $pelanggan->namapelanggan) }}" required>
                    @error('namapelanggan')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="jeniskelamin">Jenis Kelamin</label>
                    <select name="jeniskelamin" id="jeniskelamin" required>
                        <option value="L" {{ old('jeniskelamin', $pelanggan->jeniskelamin)=='L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jeniskelamin', $pelanggan->jeniskelamin)=='P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jeniskelamin')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="nohp">No HP</label>
                    <input type="text" name="nohp" id="nohp" value="{{ old('nohp', $pelanggan->nohp) }}" required>
                    @error('nohp')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea name="alamat" id="alamat" rows="3" required>{{ old('alamat', $pelanggan->alamat) }}</textarea>
                    @error('alamat')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="actions">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('pelanggan.index') }}" class="btn">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>












