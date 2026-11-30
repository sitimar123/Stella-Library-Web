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
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Anda bukan admin.');
        }
    }

    public function index()
    {
        $this->cekAdmin();

        $bukuList = Buku::orderByDesc('id_buku')->get();
        $peminjamanList = Peminjaman::with('buku', 'anggota')
            ->orderByRaw('FIELD(status, "Menunggu", "Dipinjam", "Dikembalikan", "Ditolak","Dibatalkan")')
            ->orderByDesc('id_pinjam')
            ->get();
        $anggotaList = Anggota::with('user')->orderByDesc('id_anggota')->get();

        $totalBuku = $bukuList->count();
        $totalStok = $bukuList->sum('stok');
        $totalAnggota = $anggotaList->count();
        $totalPeminjaman = Peminjaman::count();
        $pinjamAktif = $peminjamanList->whereIn('status', ['Menunggu', 'Dipinjam'])->count();

        return view('admin.dashboard', compact(
            'bukuList',
            'peminjamanList',
            'anggotaList',
            'totalBuku',
            'totalStok',
            'totalAnggota',
            'totalPeminjaman',
            'pinjamAktif'
        ));
    }

    public function storeBuku(Request $request)
    {
        $this->cekAdmin();

        $request->validate([
            'judul'         => 'required|string|max:150',
            'pengarang'     => 'required|string|max:100',
            'penerbit'      => 'nullable|string|max:100',
            'tahun_terbit'  => 'nullable|integer|min:1900|max:2100',
            'kategori'      => 'required|string|max:50',
            'ikon'          => 'nullable|string|max:10',
            'stok'          => 'required|integer|min:0',
            'sinopsis'      => 'nullable|string',
            'file_pdf'      => 'nullable|file|mimes:pdf|max:20480',
        ]);

        $namaFile = null;
        if ($request->hasFile('file_pdf')) {
            $file = $request->file('file_pdf');
            $namaFile = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            $file->move(public_path('e-book'), $namaFile);
        }

        Buku::create([
            'judul'         => trim($request->judul),
            'pengarang'     => trim($request->pengarang),
            'penerbit'      => trim($request->penerbit ?? ''),
            'tahun_terbit'  => $request->tahun_terbit ?: null,
            'kategori'      => trim($request->kategori),
            'ikon'          => trim($request->ikon ?? '') !== '' ? trim($request->ikon) : '📚',
            'stok'          => (int)$request->stok,
            'sinopsis'      => $request->sinopsis,
            'nama_file'     => $namaFile,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Buku baru berhasil ditambahkan ke katalog.');
    }

    public function editBuku($id_buku)
    {
        $this->cekAdmin();

        $buku = Buku::findOrFail($id_buku);
        return view('admin.edit_buku', compact('buku'));
    }

    public function updateBuku(Request $request, $id_buku)
    {
        $this->cekAdmin();

        $buku = Buku::findOrFail($id_buku);

        $request->validate([
            'judul'         => 'required|string|max:150',
            'pengarang'     => 'required|string|max:100',
            'penerbit'      => 'nullable|string|max:100',
            'tahun_terbit'  => 'nullable|integer|min:1900|max:2100',
            'kategori'      => 'required|string|max:50',
            'ikon'          => 'nullable|string|max:10',
            'stok'          => 'required|integer|min:0',
            'sinopsis'      => 'nullable|string',
            'file_pdf'      => 'nullable|file|mimes:pdf|max:20480',
        ]);

        $namaFile = $buku->nama_file;
        if ($request->hasFile('file_pdf')) {
            $file = $request->file('file_pdf');
            $namaFile = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            $file->move(public_path('e-book'), $namaFile);
            }

        $buku->update([
            'judul'         => trim($request->judul),
            'pengarang'     => trim($request->pengarang),
            'penerbit'      => trim($request->penerbit ?? ''),
            'tahun_terbit'  => $request->tahun_terbit ?: null,
            'kategori'      => trim($request->kategori),
            'ikon'          => trim($request->ikon ?? '') !== '' ? trim($request->ikon) : '📚',
            'stok'          => (int)$request->stok,
            'sinopsis'      => $request->sinopsis,
            'nama_file'     => $namaFile,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Data buku "' . $buku->judul . '" berhasil diperbarui.');
    }

    public function destroyBuku($id_buku)
    {
        $this->cekAdmin();

        if (Peminjaman::where('id_buku', $id_buku)->exists()) {
            return back()->with('error', 'Tidak dapat menghapus buku ini karena masih ada peminjaman terkait.');
        }

        $buku = Buku::findOrFail($id_buku);
        $buku->delete();

        return back()->with('success', 'Buku berhasil dihapus dari katalog.');
    }

    public function setujuiPinjam($id_pinjam)
    {
        $this->cekAdmin();
        $pinjam = Peminjaman::findOrFail($id_pinjam);

        if ($pinjam->status === 'Menunggu') {
            $pinjam->update([
                'status'                => 'Dipinjam',
                'tanggal_pinjam'        => now()->toDateString(),
                'tanggal_jatuh_tempo'   => now()->addDays(7)->toDateString(),
                ]);
        }

        return back()->with('success', 'Peminjaman berhasil disetujui (Status: Dipinjam).');
    }

    public function tolakPinjam($id_pinjam)
    {
        $this->cekAdmin();

        DB::transaction(function () use ($id_pinjam) {
            $pinjam = Peminjaman::lockForUpdate()->findOrFail($id_pinjam);

            if ($pinjam->status === 'Menunggu') {
                $pinjam->update(['status' => 'Ditolak']);
                if ($pinjam->id_buku) {
                    Buku::where('id_buku', $pinjam->id_buku)->increment('stok');
                }
            }
        });
        return back()->with('success', 'Pengajuan peminjaman ditolak dan stok buku telah dikembalikan.');
    }

    public function kembalikanBuku($id_pinjam)
    {
        $this->cekAdmin();

        DB::transaction(function () use ($id_pinjam) {
            $pinjam = Peminjaman::lockForUpdate()->findOrFail($id_pinjam);

            if (in_array(strtolower(trim((string) $pinjam->status)), ['dipinjam', 'disetujui', 'terlambat'])) {
                $pinjam->update([
                    'status'                => 'Dikembalikan',
                    'tanggal_kembali'       => now()->toDateString(),
                ]);
                if ($pinjam->id_buku) {
                    Buku::where('id_buku', $pinjam->id_buku)->increment('stok');
                }
            }
        });

        return back()->with('success', 'Buku berhasil dikembalikan dan stok bertambah +1.');
    }
}
