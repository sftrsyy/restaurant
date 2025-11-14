<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - Restaurant App</title>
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
        
        .current-image {
            margin-bottom: 20px;
            text-align: center;
        }
        
        .current-image img {
            max-width: 200px;
            max-height: 200px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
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
        
        input, textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        
        input:focus, textarea:focus {
            outline: none;
            border-color: #7aba3a;
        }
        
        .file-input-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }
        
        .file-input {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        
        .file-input-display {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            border: 2px dashed #ddd;
            border-radius: 8px;
            background: #f9f9f9;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .file-input-display:hover {
            border-color: #7aba3a;
            background: #f0f8f0;
        }
        
        .file-input-display.has-file {
            border-color: #7aba3a;
            background: #f0f8f0;
        }
        
        .preview-image {
            max-width: 100%;
            max-height: 200px;
            border-radius: 8px;
            margin-top: 10px;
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
        
        .file-info {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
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
            <h1>Edit Menu</h1>
        </div>
        
        <div class="form-container">
            <div class="info-box">
                <h3>Informasi Menu</h3>
                <p><strong>ID Menu:</strong> #{{ $menu->idmenu }}</p>
                <p><strong>Dibuat:</strong> {{ $menu->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Terakhir Diupdate:</strong> {{ $menu->updated_at->format('d/m/Y H:i') }}</p>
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
            
            @if($menu->foto)
                <div class="current-image">
                    <h4>Foto Saat Ini:</h4>
                    <img src="{{ Storage::url($menu->foto) }}" alt="{{ $menu->namamenu }}">
                </div>
            @endif
            
            <form action="{{ route('menu.update', $menu->idmenu) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="namamenu">Nama Menu</label>
                    <input type="text" name="namamenu" id="namamenu" value="{{ old('namamenu', $menu->namamenu) }}" required>
                    @error('namamenu')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="harga">Harga (Rp)</label>
                    <input type="number" name="harga" id="harga" value="{{ old('harga', $menu->harga) }}" min="0" required>
                    @error('harga')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="foto">Foto Menu Baru (Opsional)</label>
                    <div class="file-input-wrapper">
                        <input type="file" name="foto" id="foto" class="file-input" accept="image/*" onchange="previewImage(this)">
                        <div class="file-input-display" id="file-display">
                            <div>
                                <div style="font-size: 48px; margin-bottom: 10px;">📷</div>
                                <div>Klik untuk mengganti foto</div>
                                <div class="file-info">Format: JPG, PNG, GIF (Max: 2MB)</div>
                            </div>
                        </div>
                    </div>
                    <div id="image-preview"></div>
                    @error('foto')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Menu</button>
                    <a href="{{ route('menu.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function previewImage(input) {
            const fileDisplay = document.getElementById('file-display');
            const imagePreview = document.getElementById('image-preview');
            
            if (input.files && input.files[0]) {
                const file = input.files[0];
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    fileDisplay.innerHTML = `
                        <div>
                            <div style="font-size: 24px; margin-bottom: 10px;">✅</div>
                            <div>${file.name}</div>
                            <div class="file-info">${(file.size / 1024 / 1024).toFixed(2)} MB</div>
                        </div>
                    `;
                    fileDisplay.classList.add('has-file');
                    
                    imagePreview.innerHTML = `<img src="${e.target.result}" class="preview-image" alt="Preview">`;
                };
                
                reader.readAsDataURL(file);
            } else {
                fileDisplay.innerHTML = `
                    <div>
                        <div style="font-size: 48px; margin-bottom: 10px;">📷</div>
                        <div>Klik untuk mengganti foto</div>
                        <div class="file-info">Format: JPG, PNG, GIF (Max: 2MB)</div>
                    </div>
                `;
                fileDisplay.classList.remove('has-file');
                imagePreview.innerHTML = '';
            }
        }
    </script>
</body>
</html>











