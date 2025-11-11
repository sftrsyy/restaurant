<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Transaksi - Restaurant App</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; }
        body { background:#f7f9f9; min-height:100vh; }
        .container { max-width:800px; margin:0 auto; padding:20px; }
        .card { background:white; padding:20px; border-radius:12px; box-shadow:0 4px 15px rgba(122,186,58,.2); }
        .header { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; }
        .header h1 { color:#7aba3a; font-size:24px; font-weight:700; }
        .form-group { margin-bottom:15px; }
        label { display:block; margin-bottom:6px; color:#333; font-weight:600; }
        input, select { width:100%; padding:10px 12px; border:1px solid #ddd; border-radius:8px; }
        .btn { padding:12px 24px; border:none; border-radius:8px; cursor:pointer; text-decoration:none; font-weight:600; transition:.3s; display:inline-block; }
        .btn-primary { background:#7aba3a; color:white; }
        .btn-primary:hover { background:#649d1a; }
        .actions { display:flex; gap:10px; margin-top:10px; }
        .error { color:#d32f2f; font-size:14px; margin-top:6px; }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const totalInput = document.getElementById('total');
            const bayarInput = document.getElementById('bayar');
            const kembalianInput = document.getElementById('kembalian');

            function calculateKembalian() {
                const total = parseFloat(totalInput.value) || 0;
                const bayar = parseFloat(bayarInput.value) || 0;
                const kembalian = bayar - total;
                
                if (kembalian < 0) {
                    kembalianInput.value = 'Kurang: Rp ' + Math.abs(kembalian).toLocaleString('id-ID');
                    kembalianInput.style.color = '#d32f2f';
                } else {
                    kembalianInput.value = 'Rp ' + kembalian.toLocaleString('id-ID');
                    kembalianInput.style.color = '#7aba3a';
                }
            }

            totalInput.addEventListener('input', calculateKembalian);
            bayarInput.addEventListener('input', calculateKembalian);
            
            // Calculate initial kembalian
            calculateKembalian();
        });
    </script>
</head>
<body>
    <div class="container">
        <div class="header">
            @include('components.back-to-dashboard', ['label' => 'Back', 'class' => 'btn'])
            <h1>Edit Transaksi</h1>
        </div>
        <div class="card">
            <form action="{{ route('transaksi.update', $transaksi->idtransaksi) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="idpelanggan">Pelanggan</label>
                    <select name="idpelanggan" id="idpelanggan" required>
                        @foreach($pelanggans as $p)
                            <option value="{{ $p->idpelanggan }}" {{ old('idpelanggan', $transaksi->idpelanggan) == $p->idpelanggan ? 'selected' : '' }}>{{ $p->namapelanggan }}</option>
                        @endforeach
                    </select>
                    @error('idpelanggan')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="idpesanan">Pesanan</label>
                    <select name="idpesanan" id="idpesanan" required>
                        @foreach($pesanans as $ps)
                            <option value="{{ $ps->idpesanan }}" {{ old('idpesanan', $transaksi->idpesanan) == $ps->idpesanan ? 'selected' : '' }}>{{ $ps->menu->namamenu ?? 'Menu tidak ditemukan' }} - Rp {{ number_format($ps->menu->harga ?? 0, 0, ',', '.') }} ({{ $ps->jumlah }} porsi)</option>
                        @endforeach
                    </select>
                    @error('idpesanan')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="meja">Meja</label>
                    <input type="number" name="meja" id="meja" value="{{ old('meja', $transaksi->meja) }}" required min="1">
                    @error('meja')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="total">Total</label>
                    <input type="number" name="total" id="total" value="{{ old('total', $transaksi->total) }}" required min="0">
                    @error('total')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="bayar">Bayar</label>
                    <input type="number" name="bayar" id="bayar" value="{{ old('bayar', $transaksi->bayar) }}" required min="0">
                    @error('bayar')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Kembalian</label>
                    <input type="text" id="kembalian" readonly style="background:#f5f5f5; color:#7aba3a; font-weight:bold;" value="Rp {{ number_format($transaksi->bayar - $transaksi->total, 0, ',', '.') }}">
                    <small style="color:#666;">Otomatis dihitung dari bayar - total</small>
                </div>
                <div class="actions">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('transaksi.index') }}" class="btn">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>



