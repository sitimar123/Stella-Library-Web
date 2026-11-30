<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stella Library — Temukan Dunia Baru</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

<header class="navbar">
    <a href="{{ route('katalog') }}" class="brand">
        <span class="brand-icon">S</span>
        <span>
            <strong>STELLA LIBRARY</strong>
            <small>DISCOVER YOUR NEXT STORY</small>
        </span>
    </a>

    <nav class="nav-links">
        <a href="#beranda" class="active">Beranda</a>
        <a href="#katalog">Katalog Buku</a>
        <a href="#tentang">Tentang</a>
    </nav>

    <div class="nav-actions">
        @auth
            <span class="btn-login">
                {{ auth()->user()->nama_lengkap ?: auth()->user()->username }}
            </span>

            @if(auth()->user()->role === 'admin')
                <a href="{{ url('/admin/dashboard') }}" class="btn-primary btn-small">
                    Dashboard
                </a>
            @else
                <a href="{{ url('/user/dashboard') }}" class="btn-primary btn-small">
                    Akun Saya
                </a>
            @endif

            <form method="POST" action="{{ route('logout') }}" style="display: inline; margin: 0;">
                @csrf
                <button type="submit" class="btn-login" style="background: transparent; border: none; cursor: pointer; font: inherit;">
                    Logout
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn-login">
                Login
            </a>

            <a href="{{ route('register') }}" class="btn-primary btn-small">
                Daftar
            </a>
        @endauth
    </div>
</header>

@if(session('success'))
    <div style="max-width: 1180px; margin: 16px auto 0; padding: 14px 20px; border-radius: 12px; background: #e5f6e9; color: #216e39; font-size: 14px; font-weight: 600;">
        ✓ {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="max-width: 1180px; margin: 16px auto 0; padding: 14px 20px; border-radius: 12px; background: #fde8e7; color: #a12622; font-size: 14px; font-weight: 600;">
        ! {{ session('error') }}
    </div>
@endif

<section class="hero" id="beranda">
    <div class="hero-content">
        <div class="eyebrow">
            <span class="status-dot"></span>
            SELAMAT DATANG DI STELLA LIBRARY
        </div>

        <h1>
            Temukan Dunia Baru<br>
            <span>Melalui Buku.</span>
        </h1>

        <p class="hero-description">
            Jelajahi berbagai koleksi buku dan temukan bacaan
            yang sesuai dengan minatmu. Pengetahuan baru
            dimulai dari satu halaman.
        </p>

        <form action="{{ route('katalog') }}#katalog" method="GET" class="search-box">
            <span class="search-icon">⌕</span>

            <input
                type="text"
                name="cari"
                placeholder="Cari judul, pengarang, atau kategori..."
                value="{{ $keyword }}"
                aria-label="Cari buku"
            >

            <button type="submit">Cari Buku</button>
        </form>

        <div class="hero-note">
            <span class="note-icon">✓</span>
            Temukan bacaan favoritmu dengan mudah.
        </div>
    </div>

    <div class="hero-visual">
        <span class="decor decor-one"></span>
        <span class="decor decor-two"></span>

        <div class="visual-card">
            <span class="visual-label">YOUR NEXT ADVENTURE</span>

            <div class="book-stack">
                <div class="book book-one">
                    <span>STELLA EDITION</span>
                    <strong>Little<br>Discoveries</strong>
                    <small>VOL. 01</small>
                </div>

                <div class="book book-two">
                    <span>THE LIBRARY</span>
                    <strong>Worlds<br>Within</strong>
                    <small>VOL. 02</small>
                </div>

                <div class="book book-three">
                    <span>NEW STORIES</span>
                    <strong>Beyond<br>Pages</strong>
                    <small>VOL. 03</small>
                </div>
            </div>

            <div class="visual-caption">
                <div>
                    <strong>Read More, Discover More.</strong>
                    <p>Setiap buku membawa cerita baru.</p>
                </div>

                <span class="caption-arrow">↗</span>
            </div>
        </div>

        <div class="floating-badge">
            <span class="badge-icon">✦</span>
            <span>
                <strong>Discover Something New</strong>
                <small>Mulai petualangan membaca</small>
            </span>
        </div>
    </div>
</section>

<section class="feature-strip">
    <div class="feature-item">
        <span class="feature-icon">▤</span>
        <div>
            <strong>Koleksi Buku</strong>
            <p>Beragam buku dalam satu katalog.</p>
        </div>
    </div>

    <div class="feature-item">
        <span class="feature-icon">⌕</span>
        <div>
            <strong>Pencarian Mudah</strong>
            <p>Temukan buku berdasarkan judul.</p>
        </div>
    </div>

    <div class="feature-item">
        <span class="feature-icon">✧</span>
        <div>
            <strong>Jelajahi Cerita</strong>
            <p>Temukan pengetahuan baru setiap hari.</p>
        </div>
    </div>
</section>

<section class="catalog-section" id="katalog">
    <div class="section-heading">
        <div>
            <span class="section-kicker">KOLEKSI KAMI</span>
            <h2>
                Jelajahi <span>Katalog Buku.</span>
            </h2>
            <p>
                Temukan buku yang sesuai dengan minat dan kebutuhanmu.
            </p>
        </div>

        <a href="{{ route('katalog') }}#katalog" class="text-link">
            Semua Koleksi ↓
        </a>
    </div>

    @if(count($bukuList) > 0)
        <div class="book-grid">
            @foreach($bukuList as $buku)
                @php
                    $stok = (int) ($buku->stok ?? 0);
                    $judul = $buku->judul ?? 'Tanpa Judul';
                    $pengarang = $buku->pengarang ?? 'Tidak diketahui';
                    $kategori = $buku->kategori ?? 'Umum';
                    $ikon = trim((string) ($buku->ikon ?? '')) !== '' ? $buku->ikon : '📚';
                @endphp

                <article class="book-card">
                    <div class="book-cover">
                        <div class="cover-placeholder">
                            <span>STELLA LIBRARY</span>
                            <strong>{{ $ikon }}<br>{{ $judul }}</strong>
                            <small>{{ $pengarang }}</small>
                        </div>

                        <span class="availability {{ $stok > 0 ? 'available' : 'unavailable' }}">
                            {{ $stok > 0 ? 'Tersedia' : 'Stok Habis' }}
                        </span>
                    </div>

                    <div class="book-info">
                        <span class="book-category">
                            {{ ucwords(str_replace(['_', '-'], ' ', $kategori)) }}
                        </span>

                        <h3>{{ $judul }}</h3>

                        <p class="book-author">
                            Oleh {{ $pengarang }}
                        </p>

                        <div class="book-card-footer">
                            <span class="stock-info">
                                Stok: {{ $stok }}
                            </span>

                            <div style="display: flex; align-items: center; gap: 8px;">
                                <a
                                    href="{{ route('buku.sinopsis', $buku->id_buku) }}"
                                    title="Lihat sinopsis & baca e-book"
                                    style="display: inline-flex; align-items: center; gap: 5px; background: #b58b3b; color: #ffffff; text-decoration: none; padding: 8px 14px; border-radius: 999px; font-size: 12px; font-weight: 600;"
                                >Baca</a>

                                @auth
                                    @if(auth()->user()->role === 'admin')
                                        <a
                                            href="{{ url('/admin/dashboard') }}"
                                            class="book-action"
                                            title="Kelola buku"
                                        >↗</a>
                                    @elseif($stok > 0)
                                        <form method="POST" action="{{ route('buku.pinjam', $buku->id_buku) }}" style="margin: 0; display: inline;">
                                            @csrf
                                            <button
                                                type="submit"
                                                class="book-action"
                                                title="Ajukan peminjaman"
                                                style="border: none; cursor: pointer;"
                                                onclick="return confirm('Ajukan peminjaman untuk buku {{ addslashes($judul) }}?')"
                                            >↗</button>
                                        </form>
                                    @else
                                        <span
                                            class="book-action disabled"
                                            title="Stok habis"
                                        >×</span>
                                    @endif
                                @else
                                    <a
                                        href="{{ route('login') }}"
                                        class="book-action"
                                        title="Login untuk meminjam"
                                    >↗</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <div class="empty-icon">⌕</div>
            <h3>Buku tidak ditemukan</h3>
            <p>
                @if($keyword !== '')
                    Tidak ada buku yang cocok dengan pencarian "{{ $keyword }}".
                @else
                    Belum ada buku yang ditambahkan ke katalog.
                @endif
            </p>

            @if($keyword !== '')
                <a href="{{ route('katalog') }}#katalog" class="btn-primary">
                    Tampilkan Semua Buku
                </a>
            @endif
        </div>
    @endif
</section>

<section class="about-section" id="tentang">
    <div class="about-symbol">S.</div>
    <div class="about-content">
        <span class="section-kicker">TENTANG STELLA</span>
        <h2>Membuka Jendela Pengetahuan.</h2>
        <p>
            Stella Library adalah website perpustakaan yang membantu
            pengunjung menjelajahi koleksi buku dengan mudah.
            Pengunjung dapat melihat katalog dan sinopsis e-book, sedangkan anggota
            yang telah login dapat membaca PDF penuh dan mengajukan peminjaman sesuai
            ketentuan perpustakaan.
        </p>
    </div>
</section>

<footer class="footer">
    <a href="{{ route('katalog') }}" class="footer-brand">
        STELLA<span>.</span>
    </a>
    <p>© {{ date('Y') }} Stella Library. Semua hak dilindungi.</p>
</footer>

</body>
</html>