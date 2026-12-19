<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Tambahkan resep baru lengkap dengan foto, bahan, dan langkah memasak.">
    <meta name="robots" content="noindex,follow">
    <link rel="canonical" href="{{ route('resep.index') }}">
    <title>Tambah Resep | ResepKu</title>
    <link rel="stylesheet" href="{{ asset('css/resep.css') }}">
</head>
<body>
    <header class="site-header">
        <nav class="site-nav" aria-label="Navigasi utama">
            <a class="brand" href="{{ route('resep.index') }}">ResepKu</a>
            <a href="{{ route('resep.index') }}">Kembali ke daftar resep</a>
        </nav>
    </header>

    <main class="page-shell">
        <section aria-labelledby="create-title">
            <h1 id="create-title">Tambah resep baru</h1>

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <strong>Periksa kembali data resep:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="form-card recipe-form" action="{{ route('resep.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="field">
                    <label for="judul">Judul resep</label>
                    <input id="judul" type="text" name="judul" value="{{ old('judul') }}" maxlength="100" required>
                </div>
                <div class="field">
                    <label for="kategori">Kategori</label>
                    <input id="kategori" type="text" name="kategori" value="{{ old('kategori') }}" maxlength="100" required>
                </div>
                <div class="field full">
                    <label for="bahan">Bahan-bahan</label>
                    <textarea id="bahan" name="bahan" required>{{ old('bahan') }}</textarea>
                </div>
                <div class="field full">
                    <label for="langkah">Langkah memasak</label>
                    <textarea id="langkah" name="langkah" required>{{ old('langkah') }}</textarea>
                </div>
                <div class="field full">
                    <label for="image">Foto resep</label>
                    <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
                    <small>JPG, PNG, atau WebP; ukuran maksimal 2 MB.</small>
                </div>
                <div class="form-actions">
                    <button class="primary" type="submit">Simpan resep</button>
                    <a class="button" href="{{ route('resep.index') }}">Batal</a>
                </div>
            </form>
        </section>
    </main>

    <footer class="site-footer">
        <p>ResepKu — resep rumahan Nusantara.</p>
    </footer>
</body>
</html>
