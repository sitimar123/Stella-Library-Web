<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baca: {{ $buku->judul }} — Stella Library</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: "DM Sans", Arial, sans-serif;
            background: #162336;
            color: #fff8f0;
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow: hidden;
        }
        .toolbar {
            height: 56px;
            background: #20344d;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }
        .toolbar-title {
            font-family: Georgia, serif;
            font-size: 16px;
            font-weight: bold;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 50%;
        }
        .toolbar-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .btn {
            text-decoration: none;
            color: #fff8f0;
            background: rgba(255, 255, 255, 0.12);
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }
        .btn:hover { background: rgba(255, 255, 255, 0.2); }
        .btn-gold { background: #b58b3b; color: #ffffff; }
        .btn-gold:hover { background: #9e772f; }
        .btn-logout { background: #a13c3c; }
        .pdf-container { flex: 1; width: 100%; height: calc(100vh - 56px); }
        object, iframe { width: 100%; height: 100%; border: none; }
    </style>
</head>
<body>
    @php
        $urlPdf = asset('e-book/' . rawurlencode(basename($buku->nama_file)));
    @endphp

    <div class="toolbar">
        <a href="{{ route('buku.sinopsis', $buku->id_buku) }}" class="btn">&larr; Sinopsis</a>
        <div class="toolbar-title">{{ $buku->ikon ?: '📘' }} {{ $buku->judul }}</div>
        <div class="toolbar-actions">
            <a href="{{ $urlPdf }}" download class="btn btn-gold">Unduh PDF</a>
            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="btn btn-logout">Keluar</button>
            </form>
        </div>
    </div>

    <div class="pdf-container">
        <object data="{{ $urlPdf }}#toolbar=1&navpanes=0" type="application/pdf">
            <iframe src="{{ $urlPdf }}">
                <p style="padding: 20px; text-align: center;">
                    Browser tidak mendukung pratinjau PDF. <a href="{{ $urlPdf }}" style="color: #e6cfa3;">Unduh PDF di sini</a>.
                </p>
            </iframe>
        </object>
    </div>
</body>
</html>