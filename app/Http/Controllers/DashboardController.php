<?php

namespace App\Http\Controllers;

use App\Models\BerkasDigital;
use App\Models\Book;
use App\Models\Denda;
use App\Models\ExemplarBook;
use App\Models\Member;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::user()?->isAnggota()) {
            return redirect()->route('katalog.index');
        }

        $user = Auth::user();
        $role = strtolower(
            $user->role->role_name
            ?? $user->role->nama_role
            ?? $user->role->name
            ?? 'petugas'
        );

        // Statistik untuk Admin dan Petugas
        $stats = [
            'total_buku'         => Book::count(),
            'total_anggota'      => Member::count(),
            'total_eksemplar'    => ExemplarBook::count(),
            'buku_tersedia'      => ExemplarBook::where('status', 'available')->count(),
            'buku_dipinjam'      => ExemplarBook::where('status', 'borrowed')->count(),
            'total_transaksi'    => Peminjaman::count(),
            'transaksi_aktif'    => Peminjaman::where('status', 'aktif')->count(),
            'total_pengembalian' => Pengembalian::count(),
            'total_denda'        => Denda::sum('jumlah_denda'),
            'tunggakan_denda'    => Denda::whereIn('status_pembayaran', ['belum_dibayar', 'sebagian'])
                                         ->sum(DB::raw('jumlah_denda - jumlah_dibayar')),
            'berkas_digital'     => BerkasDigital::count(),
        ];

        // Data Grafik 1: Komposisi Status Eksemplar (sesuai ENUM di exemplar_book)
        $statusEksemplar = [
            'available'   => $stats['buku_tersedia'],
            'borrowed'    => $stats['buku_dipinjam'],
            'maintenance' => ExemplarBook::where('status', 'maintenance')->count(),
            'lost'        => ExemplarBook::where('status', 'lost')->count(),
        ];

        // Data Grafik 2: Tren Peminjaman & Pengembalian 6 Bulan Terakhir
        $bulanLabels = [];
        $dataPeminjamanBulanan = [];
        $dataPengembalianBulanan = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $bulanLabels[] = $date->translatedFormat('M Y');

            $dataPeminjamanBulanan[] = Peminjaman::whereYear('tanggal_pinjam', $date->year)
                ->whereMonth('tanggal_pinjam', $date->month)
                ->count();

            $dataPengembalianBulanan[] = Pengembalian::whereYear('waktu_kembali', $date->year)
                ->whereMonth('waktu_kembali', $date->month)
                ->count();
        }

        // 5 Transaksi Peminjaman Terbaru
        $peminjamanTerbaru = Peminjaman::with(['member.user', 'petugas', 'detailPeminjaman'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'role',
            'stats',
            'statusEksemplar',
            'bulanLabels',
            'dataPeminjamanBulanan',
            'dataPengembalianBulanan',
            'peminjamanTerbaru'
        ));
    }
}