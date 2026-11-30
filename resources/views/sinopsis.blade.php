<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sinopsis: {{ $buku->judul }} — Stella Library</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: "DM Sans", Arial, sans-serif;
            background: #f8f5ef;
            color: #20344d;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 32px 16px;
        }
        .card {
            width: 100%;
            max-width: 740px;
            background: #ffffff;
            padding: 36px;
            border-radius: 20px;
            box-shadow: 0 15px 45px rgba(32, 52, 77, 0.10);
        }
        .brand {
            color: #b58b3b;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 3px;
            margin-bottom: 16px;
        }
        .header-top {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 18px;
        }
        .ikon-buku {
            font-size: 44px;
            background: #f8f5ef;
            border: 1px solid #e2dfd8;
            width: 76px;
            height: 76px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            flex-shrink: 0;
        }
        .badge {
            display: inline-block;
            background: #fdf6e7;
            color: #9e772f;
            border: 1px solid #e6cfa3;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 6px;
        }
        h1 {
            margin: 0;
            font-family: Georgia, serif;
            font-size: 26px;
            color: #20344d;
        }
        .meta {
            color: #666;
            font-size: 14px;
            margin-bottom: 24px;
            padding-bottom: 18px;
            border-bottom: 1px solid #ece8df;
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
        }
        .sinopsis-label {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 10px;
            color: #20344d;
        }
        .sinopsis-isi {
            line-height: 1.75;
            font-size: 15px;
            color: #3d4856;
            background: #f8f5ef;
            padding: 20px;
            border-radius: 12px;
            border-left: 4px solid #b58b3b;
            margin-bottom: 24px;
        }
        .info-login {
            font-size: 13px;
            color: #7a5818;
            background: #fdf6e7;
            border: 1px solid #e6cfa3;
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 22px;
        }
        .info-aktif {
            font-size: 13px;
            background: #e5f6e9;
            border: 1px solid #b7e1c1;
            color: #216e39;
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 22px;
        }
        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        .btn {
            text-decoration: none;
            padding: 13px 22px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
        }
        .btn-secondary {
            background: #ece8df;
            color: #20344d;
        }
        .btn-secondary:hover { background: #dfd9cc; }
        .btn-primary {
            background: #20344d;
            color: #ffffff;
        }
        .btn-primary:hover { background: #304c6c; }
    </style>
</head>
<body>
    <div class="card">
        <div class="brand">STELLA LIBRARY • PRATINJAU E-BOOK</div>

        <div class="header-top">
            <div class="ikon-buku">{{ $buku->ikon ?: '📘' }}</div>
            <div>
                <span class="badge">{{ $buku->kategori ?? 'Umum' }}</span>
                <h1>{{ $buku->judul }}</h1>
            </div>
        </div>

        <div class="meta">
            <span>Pengarang: <strong>{{ $buku->pengarang }}</strong></span>
            <span>Penerbit: <strong>{{ $buku->penerbit ?? '-' }}</strong></span>
            <span>Tahun: <strong>{{ $buku->tahun_terbit ?? '-' }}</strong></span>
            <span>Stok Fisik: <strong>{{ (int) $buku->stok }}</strong></span>
        </div>

        <div class="sinopsis-label">Sinopsis / Abstrak Buku:</div>
        <div class="sinopsis-isi">
            @if(!empty($buku->sinopsis))
                {!! nl2br(e($buku->sinopsis)) !!}
            @else
                <em>Sinopsis atau abstrak untuk buku ini belum tersedia.</em>
            @endif
        </div>

        @guest
            <div class="info-login">
                Kamu mengakses sebagai tamu. Silakan <strong>masuk ke akun</strong> terlebih dahulu untuk membaca dokumen PDF secara penuh.
            </div>
        @else
            <div class="info-aktif">
                Halo, <strong>{{ auth()->user()->nama_lengkap ?: auth()->user()->username }}</strong>! Akunmu aktif dan dapat langsung membaca buku ini.
            </div>
        @endguest

        <div class="actions">
            <a href="{{ route('katalog') }}#katalog" class="btn btn-secondary">&larr; Kembali ke Katalog</a>
            <a href="{{ route('buku.baca', $buku->id_buku) }}" class="btn btn-primary">
                @auth
                    Baca Selengkapnya &rarr;
                @else
                    Login untuk Baca Selengkapnya &rarr;
                @endauth
            </a>
        </div>
    </div>
</body>
</html>