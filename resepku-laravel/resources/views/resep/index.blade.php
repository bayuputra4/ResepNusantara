<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Temukan resep rumahan Indonesia, dari sarapan sampai minuman, lengkap dengan bahan dan langkah memasak.">
    <meta name="robots" content="index,follow">
    <link rel="canonical" href="{{ route('resep.index') }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Resep Masakan Rumahan Nusantara | ResepKu">
    <meta property="og:description" content="Resep rumahan simpel dengan bahan yang mudah dicari dan langkah memasak yang mudah diikuti.">
    <meta property="og:url" content="{{ route('resep.index') }}">
    <title>Resep Masakan Rumahan Nusantara | ResepKu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/resep.css') }}">
    <script src="{{ asset('js/resep-api.js') }}" defer></script>
</head>
<body>
    <header>
        <div class="header-inner">
            <div class="logo">
                <a href="{{ route('resep.index') }}">
                    <img src="{{ asset('images/logo-resepku.png') }}" alt="ResepKu" class="logo-img">
                </a>
            </div>
            <button class="menu-toggle" id="menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="navbar">☰</button>
            <nav id="navbar" aria-label="Navigasi utama">
                <ul>
                    <li><a href="#hero">Beranda</a></li>
                    <li><a href="#kategori">Kategori</a></li>
                    <li><a href="#resep-populer">Daftar resep</a></li>
                    <li><a href="#kelola-resep">Kelola resep</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section id="hero">
            <div class="hero-content">
                <span class="hero-eyebrow">Resep rumahan Nusantara</span>
                <h1>Masak apa hari ini?</h1>
                <p>Resep rumahan simpel dengan bahan yang mudah dicari. Pilih menu favoritmu dan mulai memasak.</p>
                <form id="search-form" class="search-box" role="search">
                    <input
                        type="search"
                        id="search-input"
                        placeholder="Cari resep atau bahan, misalnya tempe..."
                        aria-label="Cari resep atau bahan"
                    >
                    <button type="submit">Cari resep</button>
                </form>
            </div>
        </section>

        @if (session('success'))
            <p class="alert alert-success" role="status">{{ session('success') }}</p>
        @endif

        <section id="kategori" aria-label="Filter kategori resep">
            <div class="kategori-list" id="kategori-list">
                <button class="kategori-card active" type="button" data-kategori="semua" aria-pressed="true">
                    <span class="kategori-icon" aria-hidden="true">🍽️</span><h3>Semua</h3>
                </button>
                <button class="kategori-card" type="button" data-kategori="sarapan" aria-pressed="false">
                    <span class="kategori-icon" aria-hidden="true">🍳</span><h3>Sarapan</h3>
                </button>
                <button class="kategori-card" type="button" data-kategori="makan-siang" aria-pressed="false">
                    <span class="kategori-icon" aria-hidden="true">🍚</span><h3>Makan siang</h3>
                </button>
                <button class="kategori-card" type="button" data-kategori="camilan" aria-pressed="false">
                    <span class="kategori-icon" aria-hidden="true">🍢</span><h3>Camilan</h3>
                </button>
                <button class="kategori-card" type="button" data-kategori="minuman" aria-pressed="false">
                    <span class="kategori-icon" aria-hidden="true">🥤</span><h3>Minuman</h3>
                </button>
            </div>
        </section>

        <section id="resep-populer" aria-labelledby="recipes-title">
            <div class="section-header">
                <div>
                    <h2 id="recipes-title">Resep rumahan pilihan</h2>
                    <p class="section-intro">Cari inspirasi dari resep Indonesia yang praktis untuk sehari-hari.</p>
                </div>
                <span class="section-count" id="recipe-count">{{ $reseps->count() }} resep</span>
            </div>

            <div class="resep-list" id="recipe-list">
                @forelse ($reseps as $resep)
                    @php
                        $category = \Illuminate\Support\Str::slug($resep->kategori);
                        $searchText = \Illuminate\Support\Str::lower($resep->judul.' '.$resep->deskripsi.' '.$resep->bahan.' '.$resep->kategori);
                    @endphp
                    <article class="kartu-resep" data-recipe-id="{{ $resep->id }}" data-category="{{ $category }}" data-search="{{ $searchText }}">
                        @if ($resep->image_url)
                            <div class="kartu-gambar">
                                <img src="{{ $resep->image_url }}" alt="Foto {{ $resep->judul }}" width="640" height="360" loading="lazy" decoding="async">
                                <span class="badge-kategori">{{ \Illuminate\Support\Str::title(str_replace('-', ' ', $resep->kategori)) }}</span>
                            </div>
                        @else
                            <div class="kartu-emoji" role="img" aria-label="Foto {{ $resep->judul }} belum tersedia">🍲</div>
                        @endif
                        <div class="kartu-body">
                            <h3>{{ $resep->judul }}</h3>
                            <p class="kartu-bahan">{{ $resep->deskripsi ?: \Illuminate\Support\Str::limit($resep->bahan, 140) }}</p>
                            <div class="recipe-meta" aria-label="Informasi resep">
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
                            <a href="{{ route('resep.show', $resep->slug) }}" class="btn-detail">Lihat resep <span aria-hidden="true">→</span></a>
                        </div>
                    </article>
                @empty
                    <p class="no-result">Belum ada resep. Jalankan seeder katalog untuk mengimpor resep dari website PHP.</p>
                @endforelse
                @if ($reseps->isNotEmpty())
                    <p class="no-result" id="no-recipe-match" hidden>Resep tidak ditemukan. Coba kata kunci atau kategori lain.</p>
                @endif
            </div>
        </section>

        <section class="api-section" id="kelola-resep" aria-label="Kelola resep">
            <details class="api-panel">
                <summary>
                    <span>Kelola resep melalui API</span>
                    <span class="api-panel-hint">Week 11–13 · login untuk CRUD</span>
                </summary>
                <div class="api-panel-body">
                    <div class="api-heading">
                        <div>
                            <h2>Kelola katalog resep</h2>
                            <p>Masuk untuk memuat data dari API dan menambah, mengedit, atau menghapus resep.</p>
                        </div>
                        <a class="api-server-link" href="{{ route('resep.create') }}">Form resep server</a>
                    </div>

                    <div
                        id="recipe-api"
                        data-api-url="{{ url('/api/programs') }}"
                        data-login-url="{{ url('/api/login') }}"
                        data-show-url="{{ route('resep.show', ['slug' => '__slug__']) }}"
                    ></div>

                    <form class="login-form" id="login-form">
                        <div class="field">
                            <label for="login-email">Email</label>
                            <input id="login-email" name="email" type="email" autocomplete="username" required>
                        </div>
                        <div class="field">
                            <label for="login-password">Password</label>
                            <input id="login-password" name="password" type="password" autocomplete="current-password" required>
                        </div>
                        <div class="form-actions">
                            <button class="primary" type="submit">Masuk dan muat resep</button>
                        </div>
                    </form>

                    <p class="api-status" id="api-status" role="status" aria-live="polite">
                        Login untuk mencoba pengelolaan resep menggunakan JWT.
                    </p>

                    <div id="api-management" hidden>
                        <div class="form-actions api-toolbar">
                            <button class="primary" id="new-recipe" type="button">Tambah resep</button>
                            <button id="refresh-recipes" type="button">Muat ulang</button>
                            <button id="logout" type="button">Keluar</button>
                        </div>

                        <form class="recipe-form form-card" id="recipe-form" enctype="multipart/form-data" hidden>
                            <h3 class="field full" id="recipe-form-title">Tambah resep</h3>
                            <div class="field">
                                <label for="recipe-title">Judul resep</label>
                                <input id="recipe-title" name="judul" maxlength="100" required>
                            </div>
                            <div class="field">
                                <label for="recipe-category">Kategori</label>
                                <input id="recipe-category" name="kategori" maxlength="100" required>
                            </div>
                            <div class="field full">
                                <label for="recipe-description">Deskripsi</label>
                                <textarea id="recipe-description" name="deskripsi" maxlength="1000"></textarea>
                            </div>
                            <div class="field">
                                <label for="recipe-estimate">Estimasi waktu</label>
                                <input id="recipe-estimate" name="estimasi" maxlength="50" placeholder="15 menit">
                            </div>
                            <div class="field">
                                <label for="recipe-level">Tingkat kesulitan</label>
                                <input id="recipe-level" name="tingkat" maxlength="50" placeholder="Mudah">
                            </div>
                            <div class="field">
                                <label for="recipe-servings">Porsi</label>
                                <input id="recipe-servings" name="porsi" maxlength="100" placeholder="2 porsi">
                            </div>
                            <div class="field full">
                                <label for="recipe-ingredients">Bahan-bahan</label>
                                <textarea id="recipe-ingredients" name="bahan" required></textarea>
                            </div>
                            <div class="field full">
                                <label for="recipe-steps">Langkah memasak</label>
                                <textarea id="recipe-steps" name="langkah" required></textarea>
                            </div>
                            <div class="field full">
                                <label for="recipe-image">Foto resep</label>
                                <input id="recipe-image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
                                <small>JPG, PNG, atau WebP; maksimal 2 MB. Saat mengedit, gambar lama tetap dipakai jika file baru tidak dipilih.</small>
                            </div>
                            <div class="form-actions">
                                <button class="primary" type="submit">Simpan resep</button>
                                <button id="cancel-edit" type="button">Batal</button>
                            </div>
                        </form>
                    </div>
                </div>
            </details>
        </section>
    </main>

    <footer id="tentang">
        <div class="footer-inner">
            <p>&copy; {{ now()->year }} ResepKu — inspirasi resep rumahan Nusantara.</p>
            <div class="footer-links">
                <a href="#hero">Kembali ke atas</a>
                <a href="#resep-populer">Daftar resep</a>
            </div>
        </div>
    </footer>
</body>
</html>
