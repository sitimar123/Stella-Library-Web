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

        // Mengambil tarif denda dari pengaturan admin
        $tarifDenda = (int) (
            DB::table('pengaturan_denda')
                ->where('id', 1)
                ->value('tarif_per_hari') ?? 0
        );

        $hariIni = Carbon::today();

        // Menghitung dan menyimpan denda setiap peminjaman
        foreach ($riwayat as $item) {
            $statusLower = strtolower(trim((string) $item->status));
            $denda = 0;
            $hariTerlambat = 0;

            if (
                in_array($statusLower, [
                    'dipinjam',
                    'disetujui',
                    'terlambat',
                    'dikembalikan'
                ]) &&
                $item->tanggal_jatuh_tempo
            ) {
                $jatuhTempo = Carbon::parse(
                    $item->tanggal_jatuh_tempo
                )->startOfDay();

                $tanggalAkhir = $item->tanggal_kembali
                    ? Carbon::parse($item->tanggal_kembali)->startOfDay()
                    : $hariIni;

                if ($tanggalAkhir->gt($jatuhTempo)) {
                    $hariTerlambat = (int) $jatuhTempo->diffInDays(
                        $tanggalAkhir
                    );

                    $denda = $hariTerlambat * $tarifDenda;
                }
            }

            $statusDenda = strtolower(
                trim((string) $item->status_denda)
            );

            // Jangan menimpa nominal yang sudah dibayar
            if ($statusDenda !== 'lunas (simulasi)' && $statusDenda !== 'lunas') {
                $item->denda_total = $denda;

                $item->status_denda = $denda > 0
                    ? 'Belum Lunas'
                    : 'Tidak ada';

                $item->save();
            }

            $item->hari_terlambat = $hariTerlambat;
        }

        $totalPinjam = $riwayat->count();

        $sedangAktif = $riwayat->filter(function ($item) {
            return in_array(
                strtolower(trim((string) $item->status)),
                ['menunggu', 'dipinjam', 'disetujui', 'terlambat']
            );
        })->count();

        $sudahKembali = $riwayat->filter(function ($item) {
            return strtolower(trim((string) $item->status))
                === 'dikembalikan';
        })->count();

        // Daftar pengingat pengembalian
        $pengingatList = [];

        foreach ($riwayat as $item) {
            $statusLower = strtolower(trim((string) $item->status));

            if (
                !in_array($statusLower, [
                    'dipinjam',
                    'disetujui',
                    'terlambat'
                ]) ||
                empty($item->tanggal_jatuh_tempo)
            ) {
                continue;
            }

            $jatuhTempo = Carbon::parse(
                $item->tanggal_jatuh_tempo
            )->startOfDay();

            $selisihHari = (int) $hariIni->diffInDays(
                $jatuhTempo,
                false
            );

            if ($selisihHari < 0) {
                $hariTerlambat = abs($selisihHari);

                $pengingatList[] = [
                    'tipe' => 'terlambat',
                    'judul_info' => 'Buku terlambat dikembalikan',
                    'judul_buku' => $item->buku->judul ?? 'Buku tidak diketahui',
                    'pesan' => "Terlambat selama {$hariTerlambat} hari. Segera kembalikan buku.",
                    'batas' => $jatuhTempo->format('d-m-Y'),
                ];
            } elseif ($selisihHari === 0) {
                $pengingatList[] = [
                    'tipe' => 'peringatan',
                    'judul_info' => 'Batas pengembalian hari ini',
                    'judul_buku' => $item->buku->judul ?? 'Buku tidak diketahui',
                    'pesan' => 'Harap segera kembalikan buku hari ini.',
                    'batas' => $jatuhTempo->format('d-m-Y'),
                ];
            } elseif ($selisihHari <= 3) {
                $pengingatList[] = [
                    'tipe' => 'peringatan',
                    'judul_info' => 'Mendekati batas pengembalian',
                    'judul_buku' => $item->buku->judul ?? 'Buku tidak diketahui',
                    'pesan' => "Sisa waktu peminjaman {$selisihHari} hari lagi.",
                    'batas' => $jatuhTempo->format('d-m-Y'),
                ];
            } else {
                $pengingatList[] = [
                    'tipe' => 'aman',
                    'judul_info' => 'Buku sedang dipinjam',
                    'judul_buku' => $item->buku->judul ?? 'Buku tidak diketahui',
                    'pesan' => "Sisa waktu peminjaman {$selisihHari} hari lagi.",
                    'batas' => $jatuhTempo->format('d-m-Y'),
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
            'pengingatList',
            'tarifDenda'
        ));
    }

    public function batal($id_pinjam)
    {
        $anggota = Auth::user()->anggota;

        if (!$anggota) {
            return back()->with(
                'error',
                'Data anggota tidak ditemukan.'
            );
        }

        DB::transaction(function () use ($id_pinjam, $anggota) {
            $pinjam = Peminjaman::where('id_pinjam', $id_pinjam)
                ->where('id_anggota', $anggota->id_anggota)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                strtolower(trim((string) $pinjam->status))
                !== 'menunggu'
            ) {
                abort(
                    400,
                    'Hanya pengajuan berstatus Menunggu yang dapat dibatalkan.'
                );
            }

            $pinjam->update([
                'status' => 'Dibatalkan'
            ]);

            if ($pinjam->id_buku) {
                Buku::where('id_buku', $pinjam->id_buku)
                    ->increment('stok');
            }
        });

        return back()->with(
            'success',
            'Pengajuan peminjaman dibatalkan dan stok buku telah dikembalikan.'
        );
    }

    // Halaman pembayaran denda
    public function halamanBayarDenda($id_pinjam)
    {
        $anggota = Auth::user()->anggota;

        if (!$anggota) {
            return redirect()->route('user.dashboard')
                ->with('error', 'Data anggota tidak ditemukan.');
        }

        $pinjam = Peminjaman::with('buku')
            ->where('id_pinjam', $id_pinjam)
            ->where('id_anggota', $anggota->id_anggota)
            ->firstOrFail();

        if (!$pinjam->tanggal_kembali) {
            return redirect()->route('user.dashboard')
                ->with('error', 'Denda hanya dapat dibayar setelah buku dikembalikan.');
        }

        if ((int) $pinjam->denda_total <= 0) {
            return redirect()->route('user.dashboard')
                ->with('error', 'Tidak ada denda yang perlu dibayar.');
        }

        if (
            strtolower(trim((string) $pinjam->status_denda))
            === 'lunas (simulasi)'
        ) {
            return redirect()->route('user.dashboard')
                ->with('success', 'Denda peminjaman ini sudah lunas.');
        }

        return view('user.bayar-denda', compact('pinjam'));
    }

    // Konfirmasi pembayaran simulasi
    public function simulasiBayarDenda($id_pinjam)
    {
        $anggota = Auth::user()->anggota;

        if (!$anggota) {
            return redirect()->route('user.dashboard')
                ->with('error', 'Data anggota tidak ditemukan.');
        }

        DB::transaction(function () use ($id_pinjam, $anggota) {
            $pinjam = Peminjaman::where('id_pinjam', $id_pinjam)
                ->where('id_anggota', $anggota->id_anggota)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                !$pinjam->tanggal_kembali ||
                (int) $pinjam->denda_total <= 0
            ) {
                abort(400, 'Pembayaran denda tidak dapat diproses.');
            }

            if (
                strtolower(trim((string) $pinjam->status_denda))
                === 'lunas (simulasi)'
            ) {
                abort(400, 'Denda sudah dibayar sebelumnya.');
            }

            $pinjam->status_denda = 'Lunas (Simulasi)';
            $pinjam->tanggal_bayar_denda = Carbon::today()->toDateString();
            $pinjam->save();
        });

        return redirect()->route('user.dashboard')
            ->with(
                'success',
                'Pembayaran denda simulasi berhasil! Status denda sekarang lunas.'
            );
    }
}
