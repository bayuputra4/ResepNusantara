<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Resep - ResepKu</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; padding: 24px; background-color: #DDDCDB; color: #3C4044; }
        h1 { color: #3C4044; }
        form { background: #FFFFFF; padding: 24px; border-radius: 12px; border: 1px solid #EDBF9B; max-width: 640px; box-shadow: 0 4px 16px rgba(60, 64, 68, 0.08); }
        label { font-weight: 600; color: #3C4044; display: block; margin-bottom: 4px; }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 14px; box-sizing: border-box; border: 1px solid #DDDCDB; border-radius: 8px; color: #3C4044; background: #F4F3F2; }
        input:focus, textarea:focus { outline: none; border-color: #FD7B41; background: #FFFFFF; }
        button { padding: 10px 22px; background: #FD7B41; color: #FFFFFF; font-weight: 700; border: none; border-radius: 8px; cursor: pointer; }
        button:hover { background: #3C4044; }
        a { color: #3C4044; font-weight: 600; text-decoration: none; margin-left: 12px; }
        a:hover { color: #FD7B41; }
    </style>
</head>
<body>
    <h1>Edit Resep: {{ $resep->judul }}</h1>
    
    <form action="{{ route('resep.update', $resep->id) }}" method="POST">
        @csrf
        @method('PUT') <!-- Wajib di Laravel untuk proses Update -->
        
        <label>Judul Resep:</label>
        <input type="text" name="judul" value="{{ $resep->judul }}" required>
        
        <label>Kategori:</label>
        <input type="text" name="kategori" value="{{ $resep->kategori }}" required>
        
        <label>Bahan-bahan:</label>
        <textarea name="bahan" rows="4" required>{{ $resep->bahan }}</textarea>
        
        <label>Langkah Pembuatan:</label>
        <textarea name="langkah" rows="4" required>{{ $resep->langkah }}</textarea>
        
        <button type="submit">Update Resep</button>
        <a href="{{ route('resep.index') }}">Batal</a>
    </form>
</body>
</html>