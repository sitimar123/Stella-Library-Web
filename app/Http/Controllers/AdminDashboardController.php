<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    private function cekAdmin(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Anda bukan admin.');
        }
    }

    // DASHBOARD ADMIN
    public function index()
    {
        $this->cekAdmin();

        $user = Auth::user();

        // Admin bukan otomatis anggota perpustakaan.
        $anggota = null;

        $bukuList = Buku::orderByDesc('id_buku')->get();

        $peminjamanList = Peminjaman::with('buku', 'anggota')
            ->orderByRaw('FIELD(status, "Menunggu", "Dipinjam", "Dikembalikan", "Ditolak", "Dibatalkan")')
            ->orderByDesc('id_pinjam')
            ->get();

        $anggotaList = Anggota::with('user')
            ->orderByDesc('id_anggota')
            ->get();

        $tarifDenda = DB::table('pengaturan_denda')
            ->where('id', 1)
            ->value('tarif_per_hari') ?? 0;

        // Statistik buku
        $totalBuku = $bukuList->count();
        $totalStok = $bukuList->sum('stok');

        // Statistik anggota dan peminjaman
        $totalAnggota = $anggotaList->count();
        $totalPeminjaman = $peminjamanList->count();

        $totalPinjam = $totalPeminjaman;

        $pinjamAktif = $peminjamanList
            ->filter(function ($item) {
                return in_array(
                    strtolower(trim((string) $item->status)),
                    ['menunggu', 'dipinjam', 'disetujui', 'terlambat']
                );
            })
            ->count();

        $sedangAktif = $pinjamAktif;

        $sudahKembali = $peminjamanList
            ->filter(function ($item) {
                return strtolower(trim((string) $item->status)) === 'dikembalikan';
            })
            ->count();

        return view('admin.dashboard', compact(
            'user',
            'anggota',
            'bukuList',
            'peminjamanList',
            'anggotaList',
            'tarifDenda',
            'totalBuku',
            'totalStok',
            'totalAnggota',
            'totalPeminjaman',
            'totalPinjam',
            'pinjamAktif',
            'sedangAktif',
            'sudahKembali'
        ));
    }

    // TAMBAH BUKU
    public function storeBuku(Request $request)
    {
        $this->cekAdmin();

        $request->validate([
            'judul' => 'required|string|max:150',
            'pengarang' => 'required|string|max:100',
            'penerbit' => 'nullable|string|max:100',
            'tahun_terbit' => 'nullable|integer|min:1900|max:2100',
            'kategori' => 'required|string|max:50',
            'ikon' => 'nullable|string|max:10',
            'stok' => 'required|integer|min:0',
            'sinopsis' => 'nullable|string',
            'file_pdf' => 'nullable|file|mimes:pdf|max:20480',
        ]);

        $namaFile = null;

        if ($request->hasFile('file_pdf')) {
            $file = $request->file('file_pdf');

            $namaFile = time() . '_' .
                preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());

            $file->move(public_path('e-book'), $namaFile);
        }

        Buku::create([
            'judul' => trim($request->judul),
            'pengarang' => trim($request->pengarang),
            'penerbit' => trim($request->penerbit ?? ''),
            'tahun_terbit' => $request->tahun_terbit ?: null,
            'kategori' => trim($request->kategori),
            'ikon' => trim($request->ikon ?? '') !== ''
                ? trim($request->ikon)
                : '📚',
            'stok' => (int) $request->stok,
            'sinopsis' => $request->sinopsis,
            'nama_file' => $namaFile,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Buku baru berhasil ditambahkan ke katalog.');
    }

    // EDIT BUKU
    public function editBuku($id_buku)
    {
        $this->cekAdmin();

        $buku = Buku::findOrFail($id_buku);

        return view('admin.edit_buku', compact('buku'));
    }

    // UPDATE BUKU
    public function updateBuku(Request $request, $id_buku)
    {
        $this->cekAdmin();

        $buku = Buku::findOrFail($id_buku);

        $request->validate([
            'judul' => 'required|string|max:150',
            'pengarang' => 'required|string|max:100',
            'penerbit' => 'nullable|string|max:100',
            'tahun_terbit' => 'nullable|integer|min:1900|max:2100',
            'kategori' => 'required|string|max:50',
            'ikon' => 'nullable|string|max:10',
            'stok' => 'required|integer|min:0',
            'sinopsis' => 'nullable|string',
            'file_pdf' => 'nullable|file|mimes:pdf|max:20480',
        ]);

        $namaFile = $buku->nama_file;

        if ($request->hasFile('file_pdf')) {
            $file = $request->file('file_pdf');

            $namaFile = time() . '_' .
                preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());

            $file->move(public_path('e-book'), $namaFile);
        }

        $buku->update([
            'judul' => trim($request->judul),
            'pengarang' => trim($request->pengarang),
            'penerbit' => trim($request->penerbit ?? ''),
            'tahun_terbit' => $request->tahun_terbit ?: null,
            'kategori' => trim($request->kategori),
            'ikon' => trim($request->ikon ?? '') !== ''
                ? trim($request->ikon)
                : '📚',
            'stok' => (int) $request->stok,
            'sinopsis' => $request->sinopsis,
            'nama_file' => $namaFile,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    // HAPUS BUKU
    public function destroyBuku($id_buku)
    {
        $this->cekAdmin();

        if (Peminjaman::where('id_buku', $id_buku)->exists()) {
            return back()->with(
                'error',
                'Tidak dapat menghapus buku ini karena masih ada peminjaman terkait.'
            );
        }

        $buku = Buku::findOrFail($id_buku);
        $buku->delete();

        return back()->with('success', 'Buku berhasil dihapus dari katalog.');
    }

    // MENYETUJUI PEMINJAMAN
    public function setujuiPinjam($id_pinjam)
    {
        $this->cekAdmin();

        $pinjam = Peminjaman::findOrFail($id_pinjam);

        if ($pinjam->status === 'Menunggu') {
            $pinjam->update([
                'status' => 'Dipinjam',
                'tanggal_pinjam' => now()->toDateString(),
                'tanggal_jatuh_tempo' => now()->addDays(7)->toDateString(),
            ]);
        }

        return back()->with(
            'success',
            'Peminjaman berhasil disetujui (Status: Dipinjam).'
        );
    }

    // MENOLAK PEMINJAMAN
    public function tolakPinjam($id_pinjam)
    {
        $this->cekAdmin();

        DB::transaction(function () use ($id_pinjam) {
            $pinjam = Peminjaman::lockForUpdate()->findOrFail($id_pinjam);

            if ($pinjam->status === 'Menunggu') {
                $pinjam->update([
                    'status' => 'Ditolak'
                ]);

                if ($pinjam->id_buku) {
                    Buku::where('id_buku', $pinjam->id_buku)
                        ->increment('stok');
                }
            }
        });

        return back()->with(
            'success',
            'Pengajuan peminjaman ditolak dan stok buku telah dikembalikan.'
        );
    }

    // MENGEMBALIKAN BUKU
    public function kembalikanBuku($id_pinjam)
    {
        $this->cekAdmin();

        DB::transaction(function () use ($id_pinjam) {
            $pinjam = Peminjaman::lockForUpdate()->findOrFail($id_pinjam);

            $status = strtolower(trim((string) $pinjam->status));

            if (in_array($status, [
                'dipinjam',
                'disetujui',
                'terlambat'
            ])) {
                $pinjam->update([
                    'status' => 'Dikembalikan',
                    'tanggal_kembali' => now()->toDateString(),
                ]);

                if ($pinjam->id_buku) {
                    Buku::where('id_buku', $pinjam->id_buku)
                        ->increment('stok');
                }
            } elseif (
                $status === 'dikembalikan' &&
                !$pinjam->tanggal_kembali
            ) {
                $pinjam->update([
                    'tanggal_kembali' => now()->toDateString(),
                ]);
            }
        });

        return back()->with(
            'success',
            'Data pengembalian buku berhasil diperbarui.'
        );
    }

    // MENGATUR TARIF DENDA HARIAN
    public function updateDenda(Request $request)
    {
        $this->cekAdmin();

        $request->validate([
            'tarif_per_hari' => 'required|integer|min:0',
        ]);

        DB::table('pengaturan_denda')->updateOrInsert(
            ['id' => 1],
            [
                'tarif_per_hari' => $request->tarif_per_hari,
                'updated_at' => now(),
            ]
        );

        return redirect()->route('admin.dashboard')
            ->with('success', 'Tarif denda berhasil diperbarui.');
    }
}
