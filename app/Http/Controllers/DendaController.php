<?php

namespace App\Http\Controllers;

use App\Models\Denda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DendaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $jenis  = $request->input('jenis_denda');

        $dendaList = Denda::with([
                'detailPengembalian.pengembalian.peminjaman.member.user',
                'detailPengembalian.exemplar.book',
            ])
            ->when($search, function ($query, $search) {
                $query->whereHas('detailPengembalian.pengembalian.peminjaman', function ($qp) use ($search) {
                    $qp->where('kode_peminjaman', 'like', "%{$search}%")
                       ->orWhereHas('member', function ($qm) use ($search) {
                           $qm->where('no_kartu_anggota', 'like', "%{$search}%")
                              ->orWhereHas('user', function ($qu) use ($search) {
                                  $qu->where('nama_lengkap', 'like', "%{$search}%");
                              });
                       });
                });
            })
            ->when($status, fn ($query, $status) => $query->where('status_pembayaran', $status))
            ->when($jenis, fn ($query, $jenis) => $query->where('jenis_denda', $jenis))
            ->orderByRaw("FIELD(status_pembayaran, 'belum_dibayar', 'sebagian', 'lunas')")
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        // Hitung sisa tagihan yang belum dibayar (jumlah_denda - jumlah_dibayar)
        $totalBelumLunas = Denda::whereIn('status_pembayaran', ['belum_dibayar', 'sebagian'])
            ->sum(DB::raw('jumlah_denda - jumlah_dibayar'));

        // Hitung total nominal denda yang sudah dibayarkan
        $totalLunas = Denda::sum('jumlah_dibayar');

        return view('denda.index', compact(
            'dendaList',
            'search',
            'status',
            'jenis',
            'totalBelumLunas',
            'totalLunas'
        ));
    }
}