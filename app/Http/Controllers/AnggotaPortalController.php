<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnggotaPortalController extends Controller
{
    public function riwayat(Request $request)
    {
        $status = $request->input('status');
        $member = Member::with('user')->where('user_id', Auth::id())->first();

        if (!$member) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Profil keanggotaan Anda belum terdaftar. Silakan hubungi petugas perpustakaan.');
        }

        $peminjamanList = Peminjaman::with([
                'petugas',
                'detailPeminjaman.exemplar.book',
                'detailPeminjaman.detailPengembalian.denda',
                'pengembalian',
            ])
            ->where('member_id', $member->id)
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->orderByDesc('tanggal_pinjam')
            ->paginate(10)
            ->withQueryString();

        $aktifCount = Peminjaman::where('member_id', $member->id)
            ->where('status', 'aktif')
            ->count();

        return view('anggota.riwayat', compact('member', 'peminjamanList', 'status', 'aktifCount'));
    }
}