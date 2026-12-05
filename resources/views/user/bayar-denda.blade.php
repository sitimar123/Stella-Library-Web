
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bayar Denda — Stella Library</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #faf8f3;
            color: #26374b;
        }

        .payment-wrap {
            max-width: 760px;
            margin: 45px auto 70px;
            padding: 0 20px;
        }

        .payment-card {
            background: #fff;
            border: 1px solid #e8e2d6;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(32,52,77,.06);
        }

        .payment-card h1 {
            font-family: Georgia, serif;
            color: #20344d;
            margin: 0 0 8px;
            font-size: 27px;
        }

        .subtitle {
            color: #7b8491;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .book-info {
            background: #f8f5ef;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 22px;
            line-height: 1.8;
            font-size: 14px;
        }

        .amount-box {
            background: #20344d;
            color: white;
            padding: 22px;
            border-radius: 14px;
            text-align: center;
            margin-bottom: 25px;
        }

        .amount-box small {
            color: #e1d4b9;
            font-size: 12px;
        }

        .amount-box strong {
            display: block;
            font-size: 30px;
            margin-top: 8px;
            font-family: Georgia, serif;
        }

        .qris-box {
            text-align: center;
            border: 1px dashed #cbb98e;
            background: #fffdf8;
            border-radius: 14px;
            padding: 25px 15px;
            margin-bottom: 22px;
        }

        .qris-placeholder {
            width: 190px;
            height: 190px;
            margin: 15px auto;
            background: #f1ede4;
            border: 2px solid #d9c89f;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #7b8491;
            font-size: 14px;
            font-weight: bold;
        }

        .qris-box p {
            color: #777;
            font-size: 13px;
            line-height: 1.6;
        }

        .btn-pay {
            width: 100%;
            padding: 14px;
            background: #b58b3b;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-pay:hover {
            background: #96702c;
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #20344d;
            text-decoration: none;
            font-size: 14px;
        }

        .notice {
            padding: 13px;
            border-radius: 10px;
            background: #fdf6e7;
            color: #806020;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        @media(max-width: 600px) {
            .payment-card { padding: 20px; }
        }
    </style>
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
        <a href="{{ route('katalog') }}">Katalog Buku</a>
        <a href="{{ route('user.dashboard') }}">Dashboard Anggota</a>
    </nav>
</header>

<main class="payment-wrap">

    <div class="payment-card">

        <h1>Pembayaran Denda</h1>

        <p class="subtitle">
            Selesaikan pembayaran denda peminjaman buku Stella Library.
        </p>

        <div class="book-info">
            <strong>Informasi Peminjaman</strong><br>

            Judul Buku:
            <strong>{{ $pinjam->buku->judul ?? 'Buku tidak ditemukan' }}</strong>
            <br>

            Tanggal Pinjam:
            {{ $pinjam->tanggal_pinjam ?: '-' }}
            <br>

            Jatuh Tempo:
            {{ $pinjam->tanggal_jatuh_tempo ?: '-' }}
            <br>

            Tanggal Kembali:
            {{ $pinjam->tanggal_kembali ?: '-' }}
        </div>

        <div class="amount-box">
            <small>Total Denda yang Harus Dibayar</small>
            <strong>
                Rp{{ number_format((int) $pinjam->denda_total, 0, ',', '.') }}
            </strong>
        </div>

        <div class="qris-box">
            <strong>PEMBAYARAN QRIS SIMULASI</strong>

            <div class="qris-placeholder">
                QRIS SIMULASI
            </div>

            <p>
                Ini merupakan tampilan pembayaran simulasi.
                Tidak ada transaksi atau pemotongan uang sungguhan.
            </p>
        </div>

        <div class="notice">
            <strong>Informasi:</strong>
            Tombol di bawah hanya menyelesaikan simulasi pembayaran
            dan mengubah status denda menjadi lunas di sistem Stella Library.
        </div>

        <form method="POST"
              action="{{ route('user.denda.simulasi', $pinjam->id_pinjam) }}"
              onsubmit="return confirm('Konfirmasi pembayaran denda simulasi?')">
            @csrf

            <button type="submit" class="btn-pay">
                Konfirmasi Pembayaran Simulasi
            </button>
        </form>

        <a href="{{ route('user.dashboard') }}" class="btn-back">
            ← Kembali ke Dashboard
        </a>

    </div>

</main>

</body>
</html>
