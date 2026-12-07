<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Denda;
use App\Models\ExemplarBook;
use App\Models\Member;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalAwal  = $request->input('tanggal_awal', now()->startOfMonth()->toDateString());
        $tanggalAkhir = $request->input('tanggal_akhir', now()->toDateString());

        $peminjamanPeriode = Peminjaman::with(['member.user', 'petugas', 'detailPeminjaman'])
            ->whereBetween('tanggal_pinjam', [$tanggalAwal, $tanggalAkhir])
            ->orderByDesc('tanggal_pinjam')
            ->get();

        $pengembalianPeriode = Pengembalian::with(['peminjaman.member.user', 'petugas'])
            ->whereBetween('waktu_kembali', [$tanggalAwal . ' 00:00:00', $tanggalAkhir . ' 23:59:59'])
            ->orderByDesc('waktu_kembali')
            ->get();

        $dendaLunasPeriode = Denda::where('status_pembayaran', 'lunas')
            ->whereHas('detailPengembalian.pengembalian', function ($q) use ($tanggalAwal, $tanggalAkhir) {
                $q->whereBetween('waktu_kembali', [$tanggalAwal . ' 00:00:00', $tanggalAkhir . ' 23:59:59']);
            })
            ->sum('jumlah_denda');

        $dendaBelumLunasPeriode = Denda::where('status_pembayaran', 'belum_lunas')
            ->whereHas('detailPengembalian.pengembalian', function ($q) use ($tanggalAwal, $tanggalAkhir) {
                $q->whereBetween('waktu_kembali', [$tanggalAwal . ' 00:00:00', $tanggalAkhir . ' 23:59:59']);
            })
            ->sum('jumlah_denda');

        $ringkasanInventaris = [
            'total_judul_buku'    => Book::count(),
            'total_eksemplar'     => ExemplarBook::count(),
            'eksemplar_tersedia'  => ExemplarBook::where('status', 'available')->count(),
            'eksemplar_dipinjam'  => ExemplarBook::where('status', 'borrowed')->count(),
            'eksemplar_perawatan' => ExemplarBook::where('status', 'maintenance')->count(),
            'eksemplar_hilang'    => ExemplarBook::where('status', 'lost')->count(),
            'total_anggota_aktif' => Member::whereHas('user', fn ($q) => $q->where('status', 'active'))->count(),
        ];

        return view('laporan.index', compact(
            'tanggalAwal',
            'tanggalAkhir',
            'peminjamanPeriode',
            'pengembalianPeriode',
            'dendaLunasPeriode',
            'dendaBelumLunasPeriode',
            'ringkasanInventaris'
        ));
    }
}