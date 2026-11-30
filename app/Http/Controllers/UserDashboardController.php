<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $anggota = $user->anggota;
        $riwayat = $anggota
            ? Peminjaman::with('buku')
                ->where('id_anggota', $anggota->id_anggota)
                ->orderByDesc('id_pinjam')
                ->get()
            : collect();

        $totalPinjam = $riwayat->count();
        $sedangAktif = $riwayat->filter(function ($item) {
            return in_array(strtolower(trim((string) $item->status)), ['menunggu', 'dipinjam', 'disetujui','terlambat']);
        })->count();
        $sudahKembali = $riwayat->filter(function ($item) {
            return strtolower(trim((string) $item->status)) === 'dikembalikan';
        })->count();

        // Susun daftar pengingat untuk buku yang sedang dipinjam / terlambat
        $hariIni = Carbon::today();
        $pengingatList = [];

        foreach ($riwayat as $item) {
            $statusLower = strtolower(trim((string) $item->status));
            if (!in_array($statusLower, ['dipinjam', 'disetujui', 'terlambat']) || empty($item->tanggal_jatuh_tempo)) {
                continue;
            }

            $jatuhTempo = Carbon::parse($item->tanggal_jatuh_tempo)->startOfDay();
            $selisihHari = $hariIni->diffInDays($jatuhTempo, false); // negatif = terlambat

            if ($selisihHari < 0) {
                $hariTerlambat = abs($selisihHari);
                $pengingatList[] = [
                    'tipe'       => 'terlambat',
                    'judul_info' => 'Buku terlambat dikembalikan',
                    'judul_buku' => $item->buku->judul ?? 'Buku tidak diketahui',
                    'pesan'      => "Terlambat selama {$hariTerlambat} hari. Segera hubungi petugas perpustakaan.",
                    'batas'      => $jatuhTempo->format('d-m-Y'),
                ];
            } elseif ($selisihHari === 0) {
                $pengingatList[] = [
                    'tipe'       => 'peringatan',
                    'judul_info' => 'Batas pengembalian hari ini',
                    'judul_buku' => $item->buku->judul ?? 'Buku tidak diketahui',
                    'pesan'      => 'Harap segera kembalikan buku hari ini sebelum melewati batas waktu.',
                    'batas'      => $jatuhTempo->format('d-m-Y'),
                ];
            } elseif ($selisihHari <= 3) {
                $pengingatList[] = [
                    'tipe'       => 'peringatan',
                    'judul_info' => 'Mendekati batas pengembalian',
                    'judul_buku' => $item->buku->judul ?? 'Buku tidak diketahui',
                    'pesan'      => "Sisa waktu peminjaman {$selisihHari} hari lagi.",
                    'batas'      => $jatuhTempo->format('d-m-Y'),
                ];
            } else {
                $pengingatList[] = [
                    'tipe'       => 'aman',
                    'judul_info' => 'Buku sedang dipinjam',
                    'judul_buku' => $item->buku->judul ?? 'Buku tidak diketahui',
                    'pesan'      => "Sisa waktu peminjaman {$selisihHari} hari lagi.",
                    'batas'      => $jatuhTempo->format('d-m-Y'),
                ];
            }
        }

        return view('user.dashboard', compact(
            'user',
            'anggota',
            'riwayat',
            'totalPinjam',
            'sedangAktif',
            'sudahKembali',
            'pengingatList'
        ));
    }

    public function batal($id_pinjam)
    {
        $anggota = Auth::user()->anggota;
        if (!$anggota) {
            return back()->with('error', 'Data anggota tidak ditemukan.');
        }

        DB::transaction(function () use ($id_pinjam, $anggota) {
            $pinjam = Peminjaman::where('id_pinjam', $id_pinjam)
                ->where('id_anggota', $anggota->id_anggota)
                ->lockForUpdate()
                ->firstOrFail();

            if (strtolower(trim((string) $pinjam->status)) !== 'menunggu') {
                abort(400, 'Hanya pengajuan berstatus Menunggu yang dapat dibatalkan.');
            }

            $pinjam->update(['status' => 'Dibatalkan']);

            if ($pinjam->id_buku) {
                Buku::where('id_buku', $pinjam->id_buku)->increment('stok');
            }
        });

        return back()->with('success', 'Pengajuan peminjaman dibatalkan dan stok buku telah dikembalikan.');
    }
}