<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Temukan resep rumahan Nusantara, bahan sederhana, dan langkah memasak yang mudah diikuti.">
    <meta name="robots" content="index,follow">
    <link rel="canonical" href="{{ route('resep.index') }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Resep Masakan Rumahan Nusantara | ResepKu">
    <meta property="og:description" content="Temukan resep rumahan Nusantara dengan bahan sederhana dan langkah memasak yang mudah.">
    <meta property="og:url" content="{{ route('resep.index') }}">
    <title>Resep Masakan Rumahan Nusantara | ResepKu</title>
    <link rel="stylesheet" href="{{ asset('css/resep.css') }}">
    <script src="{{ asset('js/resep-api.js') }}" defer></script>
</head>
<body>
    <header class="site-header">
        <nav class="site-nav" aria-label="Navigasi utama">
            <a class="brand" href="{{ route('resep.index') }}">ResepKu</a>
            <ul>
                <li><a href="#daftar-resep">Daftar resep</a></li>
                <li><a href="#kelola-resep">Kelola resep</a></li>
            </ul>
        </nav>
    </header>

    <main class="page-shell">
        <section class="hero" aria-labelledby="page-title">
            <span class="eyebrow">Resep rumahan Nusantara</span>
            <h1 id="page-title">Masak enak, mulai dari rumah</h1>
            <p>Jelajahi resep dengan bahan yang mudah dicari dan langkah sederhana untuk menemani masak sehari-hari.</p>
        </section>

        @if (session('success'))
            <p class="alert alert-success" role="status">{{ session('success') }}</p>
        @endif

        <section class="section panel" id="kelola-resep" aria-labelledby="manage-title">
            <div class="section-heading">
                <div>
                    <h2 id="manage-title">Kelola resep melalui API</h2>
                    <p>Masuk untuk mengambil data dan melakukan CRUD menggunakan JWT.</p>
                </div>
                <a class="button" href="{{ route('resep.create') }}">Form resep server</a>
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
                    <button class="primary" type="submit">Masuk dan ambil resep</button>
                </div>
            </form>

            <p class="api-status" id="api-status" role="status" aria-live="polite">
                Login untuk memuat daftar terbaru dari API.
            </p>

            <div id="api-management" hidden>
                <div class="form-actions">
                    <button class="primary" id="new-recipe" type="button">Tambah resep</button>
                    <button id="refresh-recipes" type="button">Muat ulang dari API</button>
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
        </section>

        <section class="section" id="daftar-resep" aria-labelledby="recipes-title">
            <div class="section-heading">
                <div>
                    <h2 id="recipes-title">Daftar resep</h2>
                    <p>Resep pilihan untuk menu sehari-hari.</p>
                </div>
                <span id="recipe-count">{{ $reseps->count() }} resep</span>
            </div>

            <div class="recipe-grid" id="recipe-list">
                @forelse ($reseps as $resep)
                    <article class="recipe-card" data-recipe-id="{{ $resep->id }}">
                        @if ($resep->image_url)
                            <img
                                src="{{ $resep->image_url }}"
                                alt="Foto {{ $resep->judul }}"
                                width="640"
                                height="360"
                                loading="lazy"
                                decoding="async"
                            >
                        @else
                            <div class="recipe-image-placeholder" role="img" aria-label="Foto {{ $resep->judul }} belum tersedia">
                                Foto belum tersedia
                            </div>
                        @endif
                        <div class="recipe-card-content">
                            <p class="recipe-category">{{ $resep->kategori }}</p>
                            <h3><a class="recipe-card-title" href="{{ route('resep.show', $resep->slug) }}">{{ $resep->judul }}</a></h3>
                            <p>{{ \Illuminate\Support\Str::limit($resep->bahan, 120) }}</p>
                            <div class="recipe-actions">
                                <a class="button" href="{{ route('resep.show', $resep->slug) }}">Lihat resep</a>
                                <a class="button" href="{{ route('resep.edit', $resep->id) }}">Edit</a>
                                <form action="{{ route('resep.destroy', $resep->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="panel" id="empty-recipes">Belum ada resep. Tambahkan resep pertama.</p>
                @endforelse
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <p>&copy; {{ now()->year }} ResepKu — inspirasi resep rumahan Nusantara.</p>
    </footer>
</body>
</html>
