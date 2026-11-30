<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — Stella Library</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <style>
        .dash-wrap { max-width: 1220px; margin: 34px auto 64px; padding: 0 24px; }
        .dash-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 26px; }
        .dash-header h1 { font-family: Georgia, serif; font-size: 30px; color: #20344d; margin: 4px 0 0; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 28px; }
        .stat-card { background: #fff; padding: 20px; border-radius: 16px; border: 1px solid #e8e2d6; box-shadow: 0 8px 24px rgba(32,52,77,0.05); }
        .stat-card small { color: #7b8491; font-size: 11px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }
        .stat-card strong { display: block; font-size: 28px; color: #20344d; margin-top: 6px; font-family: Georgia, serif; }
        .panel-card { background: #fff; padding: 26px; border-radius: 18px; border: 1px solid #e8e2d6; box-shadow: 0 10px 30px rgba(32,52,77,0.05); margin-bottom: 28px; }
        .panel-card h2 { font-family: Georgia, serif; font-size: 20px; color: #20344d; margin: 0 0 18px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; }
        .form-full { grid-column: 1 / -1; }
        .form-group label { display: block; font-size: 12px; font-weight: 700; color: #20344d; margin-bottom: 6px; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px 12px; border: 1px solid #ddd6c9; border-radius: 9px; font: inherit; font-size: 14px; box-sizing: border-box; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #eee9df; vertical-align: middle; }
        th { background: #f8f5ef; color: #20344d; font-size: 11px; text-transform: uppercase; letter-spacing: 0.6px; }
        .badge-status { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; }
        .st-menunggu { background: #fdf6e7; color: #9e772f; border: 1px solid #e6cfa3; }
        .st-dipinjam { background: #e6f0fa; color: #1f5c99; border: 1px solid #b8d4f0; }
        .st-dikembalikan { background: #e5f6e9; color: #216e39; border: 1px solid #b7e1c1; }
        .st-ditolak, .st-dibatalkan { background: #fde8e7; color: #a12622; border: 1px solid #f2b8b5; }
        .btn-mini { display: inline-block; padding: 6px 11px; border-radius: 7px; font-size: 12px; font-weight: 600; text-decoration: none; border: none; cursor: pointer; }
        .btn-navy { background: #20344d; color: #fff; }
        .btn-gold { background: #b58b3b; color: #fff; }
        .btn-green { background: #216e39; color: #fff; }
        .btn-red { background: #fde8e7; color: #a12622; }
    </style>
</head>
<body>

<header class="navbar">
    <a href="{{ route('katalog') }}" class="brand">
        <span class="brand-icon">S</span>
        <span>
            <strong>STELLA LIBRARY</strong>
            <small>ADMINISTRATOR PANEL</small>
        </span>
    </a>

    <nav class="nav-links">
        <a href="{{ route('katalog') }}">Lihat Katalog</a>
        <a href="#sirkulasi">Peminjaman</a>
        <a href="#kelola-buku">Data Buku</a>
        <a href="#anggota">Anggota</a>
    </nav>

    <div class="nav-actions">
        <span class="btn-login">Admin: {{ auth()->user()->username }}</span>
        <form method="POST" action="{{ route('logout') }}" style="display: inline; margin: 0;">
            @csrf
            <button type="submit" class="btn-primary btn-small" style="border: none; cursor: pointer;">Logout</button>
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

    @if($errors->any())
        <div style="margin-bottom: 18px; padding: 14px 18px; border-radius: 12px; background: #fde8e7; color: #a12622; font-size: 13px;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="dash-header">
        <div>
            <span class="section-kicker">PANEL KENDALI PERPUSTAKAAN</span>
            <h1>Dashboard Administrator</h1>
        </div>
        <a href="{{ route('katalog') }}" class="btn-primary">Buka Halaman Depan ↗</a>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <small>Total Judul Buku</small>
            <strong>{{ $totalBuku }}</strong>
        </div>
        <div class="stat-card">
            <small>Total Eksemplar Stok</small>
            <strong>{{ $totalStok }}</strong>
        </div>
        <div class="stat-card">
            <small>Anggota Terdaftar</small>
            <strong>{{ $totalAnggota }}</strong>
        </div>
        <div class="stat-card">
            <small>Sirkulasi Aktif / Menunggu</small>
            <strong>{{ $pinjamAktif }}</strong>
        </div>
    </div>

    {{-- SECTION 1: SIRKULASI PEMINJAMAN --}}
    <div class="panel-card" id="sirkulasi">
        <h2>Kelola Sirkulasi Peminjaman</h2>
        @if(count($peminjamanList) > 0)
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Peminjam</th>
                            <th>Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th>Aksi Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($peminjamanList as $p)
                            @php
                                $statusClass = match($p->status) {
                                    'Dipinjam' => 'st-dipinjam',
                                    'Dikembalikan' => 'st-dikembalikan',
                                    'Ditolak', 'Dibatalkan' => 'st-ditolak',
                                    default => 'st-menunggu',
                                };
                                
                                /** @var \App\Models\Peminjaman $p */
                                $statusClass = match($p->status) {
                                    'Dipinjam' => 'st-dipinjam',
                                    'Dikembalikan' => 'st-dikembalikan',
                                    'Ditolak', 'Dibatalkan' => 'st-ditolak',
                                    default => 'st-menunggu',
                                };
                            @endphp
                            <tr>
                                <td>#{{ $p->id_pinjam }}</td>
                                <td>
                                    <strong>{{ $p->anggota->nama ?? '-' }}</strong><br>
                                    <small style="color: #777;">NIM: {{ $p->anggota->nim ?? '-' }}</small>
                                </td>
                                <td>{{ $p->buku->judul ?? 'Buku dihapus' }}</td>
                                <td>{{ $p->tanggal_pinjam ?: '-' }}</td>
                                <td>{{ $p->tanggal_jatuh_tempo ?: '-' }}</td>
                                <td>{{ $p->tanggal_kembali ?: '-' }}</td>
                                <td><span class="badge-status {{ $statusClass }}">{{ $p->status }}</span></td>
                                <td>
                                    <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                        @if($p->status === 'Menunggu')
                                            <form method="POST" action="{{ route('admin.pinjam.setujui', $p->id_pinjam) }}" style="margin: 0;">
                                                @csrf
                                                <button type="submit" class="btn-mini btn-green">Setujui</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.pinjam.tolak', $p->id_pinjam) }}" style="margin: 0;">
                                                @csrf
                                                <button type="submit" class="btn-mini btn-red" onclick="return confirm('Tolak peminjaman ini?')">Tolak</button>
                                            </form>
                                        @elseif(in_array(strtolower(trim((string) $p->status)), ['dipinjam', 'disetujui', 'terlambat']))
                                            <form method="POST" action="{{ route('admin.pinjam.kembali', $p->id_pinjam) }}" style="margin: 0;">
                                                @csrf
                                                <button type="submit" class="btn-mini btn-navy">Selesai / Kembali</button>
                                            </form>
                                        @else
                                            <span style="color: #999; font-size: 12px;">Selesai</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p style="color: #777; font-size: 14px;">Belum ada data transaksi peminjaman.</p>
        @endif
    </div>

    {{-- SECTION 2: TAMBAH BUKU & UPLOAD PDF --}}
    <div class="panel-card" id="kelola-buku">
        <h2>Tambah Buku & E-Book Baru</h2>
        <form method="POST" action="{{ route('admin.buku.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label>Judul Buku *</label>
                    <input type="text" name="judul" required placeholder="Contoh: Pemrograman Web Modern">
                </div>
                <div class="form-group">
                    <label>Pengarang *</label>
                    <input type="text" name="pengarang" required placeholder="Nama pengarang">
                </div>
                <div class="form-group">
                    <label>Penerbit</label>
                    <input type="text" name="penerbit" placeholder="Nama penerbit">
                </div>
                <div class="form-group">
                    <label>Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" placeholder="2026">
                </div>
                <div class="form-group">
                    <label>Kategori *</label>
                    <input type="text" name="kategori" required placeholder="Contoh: Pemrograman / Basis Data">
                </div>
                <div class="form-group">
                    <label>Ikon Emoji</label>
                    <input type="text" name="ikon" value="📘" maxlength="10">
                </div>
                <div class="form-group">
                    <label>Stok Fisik *</label>
                    <input type="number" name="stok" value="5" min="0" required>
                </div>
                <div class="form-group">
                    <label>File E-Book (.pdf, Maks 20MB)</label>
                    <input type="file" name="file_pdf" accept="application/pdf">
                </div>
                <div class="form-group form-full">
                    <label>Sinopsis / Abstrak Buku</label>
                    <textarea name="sinopsis" rows="3" placeholder="Tuliskan ringkasan isi buku untuk pratinjau Mode Baca..."></textarea>
                </div>
            </div>
            <button type="submit" class="btn-primary" style="margin-top: 16px; border: none; cursor: pointer;">+ Simpan Buku ke Katalog</button>
        </form>

        <h2 style="margin-top: 34px;">Daftar Koleksi Buku ({{ count($bukuList) }})</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Ikon</th>
                        <th>Judul & Pengarang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>E-Book PDF</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bukuList as $b)
                        <tr>
                            <td style="font-size: 24px;">{{ $b->ikon ?: '📘' }}</td>
                            <td>
                                <strong>{{ $b->judul }}</strong><br>
                                <small style="color: #777;">{{ $b->pengarang }} ({{ $b->tahun_terbit ?: '-' }})</small>
                            </td>
                            <td>{{ $b->kategori }}</td>
                            <td><strong>{{ $b->stok }}</strong></td>
                            <td>
                                @if(!empty($b->nama_file))
                                    <a href="{{ route('buku.sinopsis', $b->id_buku) }}" style="color: #216e39; font-weight: 600; text-decoration: none;">✓ Tersedia</a>
                                @else
                                    <span style="color: #999;">Belum ada PDF</span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; gap: 6px;">
                                    <a href="{{ route('admin.buku.edit', $b->id_buku) }}" class="btn-mini btn-gold">Edit</a>
                                    <form method="POST" action="{{ route('admin.buku.destroy', $b->id_buku) }}" style="margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-mini btn-red" onclick="return confirm('Hapus buku {{ addslashes($b->judul) }}?')">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- SECTION 3: DAFTAR ANGGOTA --}}
    <div class="panel-card" id="anggota">
        <h2>Daftar Anggota Terdaftar ({{ count($anggotaList) }})</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama Lengkap</th>
                        <th>Jurusan</th>
                        <th>No. HP</th>
                        <th>Username</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($anggotaList as $a)
                        <tr>
                            <td><strong>{{ $a->nim }}</strong></td>
                            <td>{{ $a->nama }}</td>
                            <td>{{ $a->jurusan }}</td>
                            <td>{{ $a->no_hp ?: '-' }}</td>
                            <td>{{ $a->user->username ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</main>

</body>
</html>