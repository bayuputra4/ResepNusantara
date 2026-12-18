<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Resep - ResepKu</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; padding: 24px; background-color: #DDDCDB; color: #3C4044; }
        h1 { color: #3C4044; }
        form { background: #FFFFFF; padding: 24px; border-radius: 12px; border: 1px solid #EDBF9B; max-width: 640px; box-shadow: 0 4px 16px rgba(60, 64, 68, 0.08); }
        .form-group { margin-bottom: 15px; }
        label { font-weight: 600; color: #3C4044; }
        input, textarea { width: 100%; padding: 10px; margin-top: 6px; box-sizing: border-box; border: 1px solid #DDDCDB; border-radius: 8px; color: #3C4044; background: #F4F3F2; }
        input:focus, textarea:focus { outline: none; border-color: #FD7B41; background: #FFFFFF; }
        button { padding: 10px 22px; background: #FD7B41; color: #FFFFFF; font-weight: 700; border: none; border-radius: 8px; cursor: pointer; }
        button:hover { background: #3C4044; }
        a { color: #3C4044; font-weight: 600; text-decoration: none; }
        a:hover { color: #FD7B41; }
        
        /* Style buat kotak error Laravel */
        .alert-error { background: #F7E4D4; color: #3C4044; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #FD7B41; max-width: 640px; box-sizing: border-box; }
        .alert-error ul { margin: 8px 0 0; padding-left: 20px; }
    </style>
</head>
<body>
    <h1>Tambah Resep Baru</h1>
    
    <!-- KOTAK ERROR VALIDASI LARAVEL -->
    @if ($errors->any())
        <div class="alert-error">
            <strong>Ups! Ada kesalahan input:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('resep.store') }}" method="POST">
        @csrf <!-- Wajib di Laravel untuk keamanan form -->
        
        <div class="form-group">
            <label>Judul Resep:</label>
            <!-- value="{{ old('judul') }}" berguna agar inputan tidak hilang saat error -->
            <input type="text" name="judul" value="{{ old('judul') }}">
        </div>
        
        <div class="form-group">
            <label>Kategori:</label>
            <input type="text" name="kategori" value="{{ old('kategori') }}">
        </div>
        
        <div class="form-group">
            <label>Bahan-bahan:</label>
            <!-- old() di textarea ditaruh di antara tag pembuka dan penutup -->
            <textarea name="bahan" rows="4">{{ old('bahan') }}</textarea>
        </div>
        
        <div class="form-group">
            <label>Langkah Pembuatan:</label>
            <textarea name="langkah" rows="4">{{ old('langkah') }}</textarea>
        </div>
        
        <button type="submit">Simpan Resep</button>
        <a href="{{ route('resep.index') }}" style="margin-left: 10px;">Batal</a>
    </form>
</body>
</html>