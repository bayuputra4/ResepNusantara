<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Resep - ResepKu</title>
    <!-- Calcite Palette: #DDDCDB | #FD7B41 | #EDBF9B | #3C4044 -->
    <style>
        body { font-family: 'Segoe UI', sans-serif; padding: 24px; background-color: #DDDCDB; color: #3C4044; }
        h1 { color: #3C4044; margin-bottom: 16px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; background: #FFFFFF; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 16px rgba(60, 64, 68, 0.1); }
        th, td { border: 1px solid #DDDCDB; padding: 12px 14px; text-align: left; }
        th { background-color: #3C4044; color: #EDBF9B; font-weight: 700; }
        tr:nth-child(even) { background-color: #F7E4D4; }
        .btn-tambah { padding: 10px 18px; background: #FD7B41; color: #FFFFFF; font-weight: 700; text-decoration: none; border-radius: 8px; display: inline-block; margin-bottom: 10px; transition: background 0.2s; }
        .btn-tambah:hover { background: #3C4044; }
        .btn-edit { color: #FD7B41; font-weight: 600; text-decoration: none; margin-right: 10px; }
        .btn-edit:hover { text-decoration: underline; }
        .btn-hapus { color: #3C4044; font-weight: 600; background: none; border: none; cursor: pointer; font-size: 15px; }
        .btn-hapus:hover { color: #FD7B41; text-decoration: underline; }
        .alert-success { padding: 12px 16px; background-color: #EDBF9B; color: #3C4044; border: 1px solid #FD7B41; border-radius: 8px; margin-bottom: 20px; font-weight: 600; }
    </style>
</head>
<body>

    <h1>Daftar Resep Rumahan (Laravel)</h1>

    <!-- Menampilkan pesan sukses setelah tambah/edit/hapus -->
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tombol Tambah -->
    <a href="{{ route('resep.create') }}" class="btn-tambah">+ Tambah Resep Baru</a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Resep</th>
                <th>Kategori</th>
                <th>Bahan Utama</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reseps as $index => $resep)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $resep->judul }}</td>
                    <td>{{ $resep->kategori }}</td>
                    <td>{{ $resep->bahan }}</td>
                    <td>
                        <!-- Tombol Edit -->
                        <a href="{{ route('resep.edit', $resep->id) }}" class="btn-edit">Edit</a> | 
                        
                        <!-- Tombol Hapus (Harus pakai Form) -->
                        <form action="{{ route('resep.destroy', $resep->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-hapus" onclick="return confirm('Yakin mau hapus resep ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada data resep. Silakan tambah data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>