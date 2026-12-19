<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ \Illuminate\Support\Str::limit($resep->bahan, 155) }}">
    <meta name="robots" content="index,follow">
    <link rel="canonical" href="{{ route('resep.show', $resep->slug) }}">
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $resep->judul }} | ResepKu">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit($resep->bahan, 155) }}">
    <meta property="og:url" content="{{ route('resep.show', $resep->slug) }}">
    @if ($resep->image_url)
        <meta property="og:image" content="{{ $resep->image_url }}">
    @endif
    <title>{{ $resep->judul }} | Resep Rumahan ResepKu</title>
    <link rel="stylesheet" href="{{ asset('css/resep.css') }}">
</head>
<body>
    <header class="site-header">
        <nav class="site-nav" aria-label="Navigasi utama">
            <a class="brand" href="{{ route('resep.index') }}">ResepKu</a>
            <ul>
                <li><a href="{{ route('resep.index') }}">Semua resep</a></li>
                <li><a href="{{ route('resep.edit', $resep->id) }}">Edit resep</a></li>
            </ul>
        </nav>
    </header>

    <main class="page-shell">
        <article class="recipe-detail">
            <p class="recipe-category">{{ $resep->kategori }}</p>
            <h1>{{ $resep->judul }}</h1>
            @if ($resep->image_url)
                <img
                    class="recipe-detail-image"
                    src="{{ $resep->image_url }}"
                    alt="Foto {{ $resep->judul }}"
                    width="960"
                    height="540"
                    loading="eager"
                    fetchpriority="high"
                    decoding="async"
                >
            @endif
            <section aria-labelledby="ingredients-title">
                <h2 id="ingredients-title">Bahan-bahan</h2>
                <p class="recipe-text">{{ $resep->bahan }}</p>
            </section>
            <section aria-labelledby="steps-title">
                <h2 id="steps-title">Langkah memasak</h2>
                <p class="recipe-text">{{ $resep->langkah }}</p>
            </section>
            <p><a class="button" href="{{ route('resep.index') }}">Kembali ke daftar resep</a></p>
        </article>
    </main>

    <footer class="site-footer">
        <p>ResepKu — resep rumahan Nusantara.</p>
    </footer>
</body>
</html>
