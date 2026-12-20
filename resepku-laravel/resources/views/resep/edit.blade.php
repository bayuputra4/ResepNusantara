<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Perbarui informasi resep {{ $resep->judul }} di ResepKu.">
    <meta name="robots" content="noindex,follow">
    <link rel="canonical" href="{{ route('resep.show', $resep->slug) }}">
    <title>Edit {{ $resep->judul }} | ResepKu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/resep.css') }}">
</head>
<body>
    <header>
        <div class="header-inner">
            <div class="logo">
                <a href="{{ route('resep.index') }}">
                    <img src="{{ asset('images/logo-resepku.png') }}" alt="ResepKu" class="logo-img">
                </a>
            </div>
            <nav aria-label="Navigasi utama">
                <ul><li><a href="{{ route('resep.show', $resep->slug) }}">← Kembali ke resep</a></li></ul>
            </nav>
        </div>
    </header>

    <main class="detail-main">
        <section class="detail-card recipe-form-page" aria-labelledby="edit-title">
            <h1 class="detail-title" id="edit-title">Edit resep: {{ $resep->judul }}</h1>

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

            <form class="recipe-form" action="{{ route('resep.update', $resep->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="field">
                    <label for="judul">Judul resep</label>
                    <input id="judul" type="text" name="judul" value="{{ old('judul', $resep->judul) }}" maxlength="100" required>
                </div>
                <div class="field">
                    <label for="kategori">Kategori</label>
                    <input id="kategori" type="text" name="kategori" value="{{ old('kategori', $resep->kategori) }}" maxlength="100" required>
                </div>
                <div class="field full">
                    <label for="deskripsi">Deskripsi singkat</label>
                    <textarea id="deskripsi" name="deskripsi" maxlength="1000">{{ old('deskripsi', $resep->deskripsi) }}</textarea>
                </div>
                <div class="field">
                    <label for="estimasi">Estimasi waktu</label>
                    <input id="estimasi" type="text" name="estimasi" value="{{ old('estimasi', $resep->estimasi) }}" maxlength="50">
                </div>
                <div class="field">
                    <label for="tingkat">Tingkat kesulitan</label>
                    <input id="tingkat" type="text" name="tingkat" value="{{ old('tingkat', $resep->tingkat) }}" maxlength="50">
                </div>
                <div class="field">
                    <label for="porsi">Porsi</label>
                    <input id="porsi" type="text" name="porsi" value="{{ old('porsi', $resep->porsi) }}" maxlength="100">
                </div>
                <div class="field full">
                    <label for="bahan">Bahan-bahan (satu bahan per baris)</label>
                    <textarea id="bahan" name="bahan" required>{{ old('bahan', $resep->bahan) }}</textarea>
                </div>
                <div class="field full">
                    <label for="langkah">Langkah memasak</label>
                    <textarea id="langkah" name="langkah" required>{{ old('langkah', $resep->langkah) }}</textarea>
                </div>
                @if ($resep->image_url)
                    <div class="field full">
                        <span class="muted">Foto saat ini</span>
                        <img src="{{ $resep->image_url }}" alt="Foto {{ $resep->judul }}" width="640" height="360" loading="lazy" decoding="async">
                    </div>
                @endif
                <div class="field full">
                    <label for="image">Ganti foto resep (opsional)</label>
                    <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    <small>JPG, PNG, atau WebP; ukuran maksimal 2 MB.</small>
                </div>
                <div class="form-actions">
                    <button class="primary" type="submit">Simpan perubahan</button>
                    <a class="api-server-link" href="{{ route('resep.show', $resep->slug) }}">Batal</a>
                </div>
            </form>
        </section>
    </main>

    <footer>
        <div class="footer-inner">
            <p>&copy; {{ now()->year }} ResepKu — inspirasi resep rumahan Nusantara.</p>
        </div>
    </footer>
</body>
</html>
