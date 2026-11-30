<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BukuController extends Controller
{
    // Halaman Utama & Pencarian Katalog (menggantikan index.php)
    public function index(Request $request)
    {
        $keyword = trim($request->query('cari', ''));

        $bukuList = Buku::when($keyword !== '', function ($query) use ($keyword) {
                $query->where('judul', 'like', "%{$keyword}%")
                      ->orWhere('pengarang', 'like', "%{$keyword}%")
                      ->orWhere('kategori', 'like', "%{$keyword}%");
            })
            ->orderBy('judul', 'asc')
            ->get();

        return view('katalog', compact('bukuList', 'keyword'));
    }

    // Mode Baca Tahap 1: Sinopsis / Abstrak (Terbuka untuk Tamu)
    public function sinopsis($id_buku)
    {
        $buku = Buku::findOrFail($id_buku);
        return view('sinopsis', compact('buku'));
    }

    // Mode Baca Tahap 2: Pembaca PDF Layar Penuh (Wajib Login via Middleware)
    public function baca($id_buku)
    {
        $buku = Buku::findOrFail($id_buku);
        $namaFile = basename((string) $buku->nama_file);
        $pathPdf = public_path('e-book/' . $namaFile);

        if ($namaFile === '' || !file_exists($pathPdf)) {
            abort(404, 'File PDF tidak ditemukan di folder public/e-book/.');
        }

        return view('baca', compact('buku'));
    }

    // Transaksi Peminjaman Buku & Pengurangan Stok Otomatis
    public function pinjam($id_buku)
    {
        $anggota = Auth::user()->anggota;
        if (!$anggota) {
            return back()->with('error', 'Data profil anggota tidak ditemukan.');
        }

        DB::transaction(function () use ($id_buku, $anggota) {
            $buku = Buku::lockForUpdate()->findOrFail($id_buku);

            if ($buku->stok <= 0) {
                abort(400, 'Stok buku sudah habis.');
            }

            $buku->decrement('stok');

            Peminjaman::create([
                'id_buku'             => $buku->id_buku,
                'id_anggota'          => $anggota->id_anggota,
                'tanggal_pinjam'      => now()->toDateString(),
                'tanggal_jatuh_tempo' => now()->addDays(7)->toDateString(),
                'status'              => 'Menunggu',
            ]);
        });

        return redirect()->route('katalog')->with('success', 'Pengajuan peminjaman berhasil dicatat.');
    }
}