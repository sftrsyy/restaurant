<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Meja - Restaurant App</title>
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
        
        select, input, textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        
        select:focus, input:focus, textarea:focus {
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
        
        .available-tables {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(60px, 1fr));
            gap: 10px;
            margin-top: 10px;
        }
        
        .table-option {
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        
        .table-option:hover {
            border-color: #7aba3a;
            background: #f0f8f0;
        }
        
        .table-option.selected {
            border-color: #7aba3a;
            background: #7aba3a;
            color: white;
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
            
            .available-tables {
                grid-template-columns: repeat(auto-fill, minmax(50px, 1fr));
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Pesan Meja</h1>
        </div>
        
        <div class="form-container">
            <div class="info-box">
                <h3>Informasi Pemesanan</h3>
                <p><strong>Dipesan oleh:</strong> {{ Auth::user()->username ?? 'User tidak diketahui' }}</p>
                <p><strong>Role:</strong> {{ Auth::user()->role ?? 'Tidak diketahui' }}</p>
                <p><em>Pilih nomor meja yang ingin dipesan</em></p>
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
            
            <form action="{{ route('meja.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="meja">Nomor Meja</label>
                    <select name="meja" id="meja" required onchange="updateSelectedTable()">
                        <option value="">Pilih Nomor Meja</option>
                        @foreach($availableTables as $tableNumber)
                            <option value="{{ $tableNumber }}" {{ old('meja', request('meja')) == $tableNumber ? 'selected' : '' }}>
                                Meja {{ $tableNumber }}
                            </option>
                        @endforeach
                    </select>
                    @error('meja')
                        <div class="error">{{ $message }}</div>
                    @enderror
                    
                    <div class="available-tables">
                        @foreach($availableTables as $tableNumber)
                            <div class="table-option" data-table="{{ $tableNumber }}" onclick="selectTable({{ $tableNumber }})">
                                {{ $tableNumber }}
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="keterangan">Keterangan (Opsional)</label>
                    <textarea name="keterangan" id="keterangan" rows="3" placeholder="Tambahkan keterangan jika diperlukan...">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Pesan Meja</button>
                    <a href="{{ route('meja.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function selectTable(tableNumber) {
            // Update select dropdown
            document.getElementById('meja').value = tableNumber;
            
            // Update visual selection
            document.querySelectorAll('.table-option').forEach(option => {
                option.classList.remove('selected');
            });
            
            document.querySelector(`[data-table="${tableNumber}"]`).classList.add('selected');
        }
        
        function updateSelectedTable() {
            const selectedTable = document.getElementById('meja').value;
            
            // Update visual selection
            document.querySelectorAll('.table-option').forEach(option => {
                option.classList.remove('selected');
            });
            
            if (selectedTable) {
                document.querySelector(`[data-table="${selectedTable}"]`).classList.add('selected');
            }
        }
        
        // Initialize selection on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateSelectedTable();
        });
    </script>
</body>
</html>











