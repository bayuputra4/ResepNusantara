<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ \Illuminate\Support\Str::limit($resep->deskripsi ?: $resep->bahan, 155) }}">
    <meta name="robots" content="index,follow">
    <link rel="canonical" href="{{ route('resep.show', $resep->slug) }}">
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $resep->judul }} | ResepKu">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit($resep->deskripsi ?: $resep->bahan, 155) }}">
    <meta property="og:url" content="{{ route('resep.show', $resep->slug) }}">
    @if ($resep->image_url)
        <meta property="og:image" content="{{ $resep->image_url }}">
    @endif
    <title>{{ $resep->judul }} | Resep Rumahan ResepKu</title>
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
                <ul>
                    <li><a href="{{ route('resep.index') }}">← Kembali ke daftar resep</a></li>
                    <li><a href="{{ route('resep.index') }}#kelola-resep">Kelola resep</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="detail-main">
        <article class="detail-card">
            @if ($resep->image_url)
                <div class="detail-gambar-wrap">
                    <img
                        src="{{ $resep->image_url }}"
                        alt="Foto {{ $resep->judul }}"
                        width="960"
                        height="540"
                        class="detail-img"
                        loading="eager"
                        fetchpriority="high"
                        decoding="async"
                    >
                    <span class="badge-kategori">{{ \Illuminate\Support\Str::title(str_replace('-', ' ', $resep->kategori)) }}</span>
                </div>
            @endif

            <h1 class="detail-title">{{ $resep->judul }}</h1>
            <p class="detail-deskripsi">{{ $resep->deskripsi ?: 'Resep rumahan praktis untuk dinikmati bersama keluarga.' }}</p>

            <div class="recipe-meta detail-meta">
                @if ($resep->estimasi)
                    <span>⏱ {{ $resep->estimasi }}</span>
                @endif
                @if ($resep->tingkat)
                    <span>◈ {{ $resep->tingkat }}</span>
                @endif
                @if ($resep->porsi)
                    <span>🍽 {{ $resep->porsi }}</span>
                @endif
            </div>

            <h2 class="detail-section-title">🥕 Bahan-bahan</h2>
            <ul class="detail-ingredients">
                @foreach (preg_split('/\r\n|\r|\n/', $resep->bahan) as $ingredient)
                    @if (trim($ingredient) !== '')
                        <li>{{ $ingredient }}</li>
                    @endif
                @endforeach
            </ul>

            <h2 class="detail-section-title">👨‍🍳 Cara membuat</h2>
            <ol class="detail-steps">
                @foreach (preg_split('/(?<=\.)\s+(?=\d+\.)/', $resep->langkah, -1, PREG_SPLIT_NO_EMPTY) as $step)
                    <li>{{ preg_replace('/^\d+\.\s*/', '', $step) }}</li>
                @endforeach
            </ol>

            <a class="btn-detail detail-back-link" href="{{ route('resep.index') }}">← Kembali ke semua resep</a>
        </article>
    </main>

    <footer>
        <div class="footer-inner">
            <p>&copy; {{ now()->year }} ResepKu — inspirasi resep rumahan Nusantara.</p>
            <div class="footer-links"><a href="{{ route('resep.index') }}">Beranda</a></div>
        </div>
    </footer>
</body>
</html>
