<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Saya — Stella Library</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">

    <style>
        .dash-wrap { max-width: 1180px; margin: 36px auto 64px; padding: 0 24px; }
        .dash-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 28px; }
        .dash-header h1 { font-family: Georgia, serif; font-size: 30px; color: #20344d; margin: 4px 0 0; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; margin-bottom: 28px; }
        .stat-card { background: #fff; padding: 22px; border-radius: 16px; border: 1px solid #e8e2d6; box-shadow: 0 8px 24px rgba(32,52,77,0.05); }
        .stat-card small { color: #7b8491; font-size: 12px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }
        .stat-card strong { display: block; font-size: 30px; color: #20344d; margin-top: 6px; font-family: Georgia, serif; }
        .panel-card { background: #fff; padding: 26px; border-radius: 18px; border: 1px solid #e8e2d6; box-shadow: 0 10px 30px rgba(32,52,77,0.05); margin-bottom: 26px; }
        .panel-card h2 { font-family: Georgia, serif; font-size: 20px; color: #20344d; margin: 0 0 18px; }
        .panel-reminder { border-left: 5px solid #b58b3b; }
        .reminder-item { padding: 16px 18px; border-radius: 12px; margin-bottom: 12px; line-height: 1.6; }
        .reminder-item:last-child { margin-bottom: 0; }
        .reminder-terlambat { background: #fdf0ef; border-left: 4px solid #d64545; color: #3a2323; }
        .reminder-peringatan { background: #fdf6e7; border-left: 4px solid #d49a2a; color: #4a3816; }
        .reminder-aman { background: #f2f6fb; border-left: 4px solid #2b6cb0; color: #20344d; }
        .reminder-title { font-weight: 700; font-size: 14px; margin-bottom: 2px; }
        .reminder-book { font-weight: 700; font-size: 15px; color: #20344d; margin-bottom: 4px; }
        .reminder-msg { font-size: 13.5px; color: #444; }
        .reminder-due { font-size: 12.5px; color: #666; margin-top: 4px; }
        .profile-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; font-size: 14px; }
        .profile-item span { display: block; color: #7b8491; font-size: 12px; margin-bottom: 3px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { text-align: left; padding: 13px 14px; border-bottom: 1px solid #eee9df; }
        th { background: #f8f5ef; color: #20344d; font-size: 12px; text-transform: uppercase; letter-spacing: 0.6px; }
        .badge-status { display: inline-block; padding: 4px 11px; border-radius: 999px; font-size: 12px; font-weight: 700; }
        .st-menunggu { background: #fdf6e7; color: #9e772f; border: 1px solid #e6cfa3; }
        .st-dipinjam { background: #e6f0fa; color: #1f5c99; border: 1px solid #b8d4f0; }
        .st-dikembalikan { background: #e5f6e9; color: #216e39; border: 1px solid #b7e1c1; }
        .st-ditolak, .st-dibatalkan { background: #fde8e7; color: #a12622; border: 1px solid #f2b8b5; }
        .btn-mini { display: inline-block; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 600; text-decoration: none; border: none; cursor: pointer; }
        .btn-gold { background: #b58b3b; color: #fff; }
        .btn-danger { background: #fde8e7; color: #a12622; }
        .btn-bayar { background: #20344d; color: #fff; }
        .btn-bayar:hover { background: #304b6b; }
        .denda-belum { color: #b42318; font-weight: 700; }
        .denda-lunas { color: #216e39; font-weight: 700; }
        .denda-tidak { color: #777; }
        .tanggal-bayar { display: block; font-size: 11px; color: #777; margin-top: 4px; }

        @media (max-width: 700px) {
            .dash-wrap { padding: 0 14px; }
            .panel-card { padding: 18px; }
            .dash-header h1 { font-size: 25px; }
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
        <a href="{{ route('user.dashboard') }}" class="active">Dashboard Anggota</a>
    </nav>

    <div class="nav-actions">
        <span class="btn-login">{{ $user->nama_lengkap ?: $user->username }}</span>

        <form method="POST" action="{{ route('logout') }}" style="display: inline; margin: 0;">
            @csrf
            <button type="submit" class="btn-primary btn-small" style="border: none; cursor: pointer;">
                Logout
            </button>
        </form>
    </div>
</header>

<main class="dash-wrap">

    @if(session('success'))
        <div style="margin-bottom: 18px; padding: 14px 18px; border-radius: 12px; background: #e5f6e9; color: #216e39; font-size: 14px; font-weight: 600;">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="margin-bottom: 18px; padding: 14px 18px; border-radius: 12px; background: #fde8e7; color: #a12622; font-size: 14px; font-weight: 600;">
            ! {{ session('error') }}
        </div>
    @endif

    <div class="dash-header">
        <div>
            <span class="section-kicker">AREA ANGGOTA</span>
            <h1>Halo, {{ $user->nama_lengkap ?: $user->username }}</h1>
        </div>

        <a href="{{ route('katalog') }}#katalog" class="btn-primary">
            + Pinjam Buku Lainnya
        </a>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <small>Total Riwayat Pinjam</small>
            <strong>{{ $totalPinjam }}</strong>
        </div>

        <div class="stat-card">
            <small>Menunggu / Sedang Dipinjam</small>
            <strong>{{ $sedangAktif }}</strong>
        </div>

        <div class="stat-card">
            <small>Sudah Dikembalikan</small>
            <strong>{{ $sudahKembali }}</strong>
        </div>
    </div>

    <div class="panel-card">
        <h2>Profil Anggota</h2>

        @if($anggota)
            <div class="profile-grid">
                <div class="profile-item">
                    <span>NIM</span>
                    <strong>{{ $anggota->nim }}</strong>
                </div>

                <div class="profile-item">
                    <span>Nama Lengkap</span>
                    <strong>{{ $anggota->nama }}</strong>
                </div>

                <div class="profile-item">
                    <span>Jurusan</span>
                    <strong>{{ $anggota->jurusan }}</strong>
                </div>

                <div class="profile-item">
                    <span>No. HP</span>
                    <strong>{{ $anggota->no_hp ?: '-' }}</strong>
                </div>

                <div class="profile-item">
                    <span>Alamat</span>
                    <strong>{{ $anggota->alamat ?: '-' }}</strong>
                </div>
            </div>
        @else
            <p style="color: #777; font-size: 14px;">
                Profil anggota belum tertaut dengan akun ini.
            </p>
        @endif
    </div>

    {{-- PENGINGAT PENGEMBALIAN BUKU --}}
    <div class="panel-card panel-reminder">
        <h2>🔔 Pengingat Pengembalian Buku</h2>

        @if(count($pengingatList) > 0)
            @foreach($pengingatList as $notif)
                @php
                    $kelasKotak = match($notif['tipe']) {
                        'terlambat'  => 'reminder-terlambat',
                        'peringatan' => 'reminder-peringatan',
                        default      => 'reminder-aman',
                    };
                @endphp

                <div class="reminder-item {{ $kelasKotak }}">
                    <div class="reminder-title">{{ $notif['judul_info'] }}</div>
                    <div class="reminder-book">{{ $notif['judul_buku'] }}</div>
                    <div class="reminder-msg">{{ $notif['pesan'] }}</div>
                    <div class="reminder-due">
                        Batas pengembalian: {{ $notif['batas'] }}
                    </div>
                </div>
            @endforeach
        @else
            <p style="color: #666; font-size: 14px; margin: 0;">
                Tidak ada buku yang sedang dipinjam atau melewati batas pengembalian saat ini.
            </p>
        @endif
    </div>

    {{-- RIWAYAT PEMINJAMAN DAN DENDA --}}
    <div class="panel-card">
        <h2>Riwayat & Status Peminjaman Buku</h2>

        @if(count($riwayat) > 0)
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th>Denda</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($riwayat as $item)
                            @php
                                $statusLower = strtolower(trim((string) $item->status));
                                $statusDendaLower = strtolower(trim((string) $item->status_denda));

                                $statusClass = match($statusLower) {
                                    'dipinjam', 'disetujui', 'terlambat' => 'st-dipinjam',
                                    'dikembalikan' => 'st-dikembalikan',
                                    'ditolak', 'dibatalkan' => 'st-ditolak',
                                    default => 'st-menunggu',
                                };

                                $dendaSudahLunas = in_array(
                                    $statusDendaLower,
                                    ['lunas', 'lunas (simulasi)']
                                );
                            @endphp

                            <tr>
                                <td>
                                    <strong>{{ $item->buku->judul ?? 'Buku dihapus' }}</strong>
                                    <br>
                                    <small style="color: #777;">
                                        {{ $item->buku->pengarang ?? '' }}
                                    </small>
                                </td>

                                <td>{{ $item->tanggal_pinjam ?: '-' }}</td>
                                <td>{{ $item->tanggal_jatuh_tempo ?: '-' }}</td>
                                <td>{{ $item->tanggal_kembali ?: '-' }}</td>

                                <td>
                                    <span class="badge-status {{ $statusClass }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>

                                <td>
                                    @if((int) $item->denda_total > 0)
                                        <strong>
                                            Rp{{ number_format((int) $item->denda_total, 0, ',', '.') }}
                                        </strong>

                                        @if($dendaSudahLunas)
                                            <span class="tanggal-bayar denda-lunas">
                                                ✓ Lunas
                                            </span>

                                            @if($item->tanggal_bayar_denda)
                                                <span class="tanggal-bayar">
                                                    {{ \Carbon\Carbon::parse($item->tanggal_bayar_denda)->format('d-m-Y') }}
                                                </span>
                                            @endif
                                        @else
                                            <span class="tanggal-bayar denda-belum">
                                                Belum Lunas
                                            </span>
                                        @endif
                                    @else
                                        <span class="denda-tidak">Rp0</span>
                                        <span class="tanggal-bayar">Tidak ada denda</span>
                                    @endif
                                </td>

                                <td>
                                    <div style="display: flex; gap: 6px; flex-wrap: wrap;">

                                        @if($item->buku)
                                            <a href="{{ route('buku.sinopsis', $item->buku->id_buku) }}"
                                               class="btn-mini btn-gold">
                                                E-Book
                                            </a>
                                        @endif

                                        @if($statusLower === 'menunggu')
                                            <form method="POST"
                                                  action="{{ route('user.pinjam.batal', $item->id_pinjam) }}"
                                                  style="margin: 0;">
                                                @csrf

                                                <button type="submit"
                                                        class="btn-mini btn-danger"
                                                        onclick="return confirm('Batalkan pengajuan peminjaman ini?')">
                                                    Batalkan
                                                </button>
                                            </form>
                                        @endif

                                        {{-- TOMBOL BAYAR DENDA --}}
                                        @if(
                                            $item->tanggal_kembali &&
                                            (int) $item->denda_total > 0 &&
                                            !$dendaSudahLunas
                                        )
                                            <a href="{{ route('user.denda.bayar', $item->id_pinjam) }}"
                                               class="btn-mini btn-bayar">
                                                Bayar Denda
                                            </a>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p style="color: #777; font-size: 14px;">
                Kamu belum memiliki riwayat peminjaman buku. Silakan pilih buku di
                <a href="{{ route('katalog') }}#katalog"
                   style="color: #b58b3b; font-weight: bold;">
                    Katalog Buku
                </a>.
            </p>
        @endif
    </div>

</main>

</body>
</html>
