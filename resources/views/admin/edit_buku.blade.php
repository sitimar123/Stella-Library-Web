<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku — Stella Library</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <style>
        .edit-wrap { max-width: 780px; margin: 38px auto; padding: 0 20px; }
        .panel-card { background: #fff; padding: 30px; border-radius: 18px; border: 1px solid #e8e2d6; box-shadow: 0 10px 30px rgba(32,52,77,0.06); }
        .panel-card h1 { font-family: Georgia, serif; font-size: 24px; color: #20344d; margin: 0 0 20px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .form-full { grid-column: 1 / -1; }
        .form-group label { display: block; font-size: 12px; font-weight: 700; color: #20344d; margin-bottom: 6px; }
        .form-group input, .form-group textarea { width: 100%; padding: 11px 12px; border: 1px solid #ddd6c9; border-radius: 9px; font: inherit; font-size: 14px; box-sizing: border-box; }
    </style>
</head>
<body>

<div class="edit-wrap">
    <div class="panel-card">
        <span class="section-kicker">EDIT DATA KOLEKSI</span>
        <h1>Edit Buku: {{ $buku->judul }}</h1>

        @if($errors->any())
            <div style="margin-bottom: 16px; padding: 12px; border-radius: 9px; background: #fde8e7; color: #a12622; font-size: 13px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.buku.update', $buku->id_buku) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label>Judul Buku *</label>
                    <input type="text" name="judul" value="{{ old('judul', $buku->judul) }}" required>
                </div>
                <div class="form-group">
                    <label>Pengarang *</label>
                    <input type="text" name="pengarang" value="{{ old('pengarang', $buku->pengarang) }}" required>
                </div>
                <div class="form-group">
                    <label>Penerbit</label>
                    <input type="text" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}">
                </div>
                <div class="form-group">
                    <label>Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}">
                </div>
                <div class="form-group">
                    <label>Kategori *</label>
                    <input type="text" name="kategori" value="{{ old('kategori', $buku->kategori) }}" required>
                </div>
                <div class="form-group">
                    <label>Ikon Emoji</label>
                    <input type="text" name="ikon" value="{{ old('ikon', $buku->ikon) }}" maxlength="10">
                </div>
                <div class="form-group">
                    <label>Stok Fisik *</label>
                    <input type="number" name="stok" value="{{ old('stok', $buku->stok) }}" min="0" required>
                </div>
                <div class="form-group">
                    <label>Ganti / Unggah File PDF (Opsional)</label>
                    <input type="file" name="file_pdf" accept="application/pdf">
                    <small style="color: #777; font-size: 11px;">File saat ini: {{ $buku->nama_file ?: 'Belum ada' }}</small>
                </div>
                <div class="form-group form-full">
                    <label>Sinopsis / Abstrak Buku</label>
                    <textarea name="sinopsis" rows="5">{{ old('sinopsis', $buku->sinopsis) }}</textarea>
                </div>
            </div>

            <div style="display: flex; gap: 12px; margin-top: 22px;">
                <button type="submit" class="btn-primary" style="border: none; cursor: pointer;">Simpan Perubahan</button>
                <a href="{{ route('admin.dashboard') }}" class="btn-login" style="padding: 12px 18px;">Batal</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>