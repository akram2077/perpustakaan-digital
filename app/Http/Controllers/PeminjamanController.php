<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\DetailPeminjaman;
use App\Models\ExemplarBook;
use App\Models\Member;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $peminjamanList = Peminjaman::with(['member.user', 'petugas', 'detailPeminjaman.exemplar.book'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_peminjaman', 'like', "%{$search}%")
                      ->orWhereHas('member', function ($qm) use ($search) {
                          $qm->where('no_kartu_anggota', 'like', "%{$search}%")
                             ->orWhereHas('user', function ($qu) use ($search) {
                                 $qu->where('nama_lengkap', 'like', "%{$search}%");
                             });
                      });
                });
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('peminjaman.index', compact('peminjamanList', 'search', 'status'));
    }

    public function create()
    {
        // Generate kode transaksi unik: TRX-YYYYMM-XXXX
        $prefix = 'TRX-' . date('Ym') . '-';
        $lastId = (Peminjaman::withTrashed()->max('id') ?? 0) + 1;
        $kodePeminjaman = $prefix . str_pad($lastId, 4, '0', STR_PAD_LEFT);

        // Hanya ambil anggota yang akunnya berstatus 'active'
        $members = Member::with('user')
            ->withCount([
                'peminjaman as buku_dipinjam_count' => function ($query) {
                    $query->join('detail_peminjaman', 'peminjaman.id', '=', 'detail_peminjaman.peminjaman_id')
                          ->where('peminjaman.status', 'aktif')
                          ->where('detail_peminjaman.status', 'dipinjam')
                          ->whereNull('detail_peminjaman.deleted_at');
                },
            ])
            ->whereHas('user', function ($query) {
                $query->where('status', 'active');
            })
            ->orderBy('no_kartu_anggota')
            ->get();

        // Hanya ambil eksemplar buku yang berstatus 'available'
        $availableExemplars = ExemplarBook::with(['book', 'rak'])
            ->where('status', 'available')
            ->whereHas('book')
            ->orderBy('copy_code')
            ->get();

        return view('peminjaman.create', compact('kodePeminjaman', 'members', 'availableExemplars'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_peminjaman'     => ['required', 'string', 'max:50', 'unique:peminjaman,kode_peminjaman'],
            'member_id'           => ['required', 'integer', 'exists:members,id'],
            'tanggal_pinjam'      => ['required', 'date'],
            'tanggal_jatuh_tempo' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'exemplar_ids'        => ['required', 'array', 'min:1'],
            'exemplar_ids.*'      => ['required', 'integer', 'distinct', 'exists:exemplar_book,id'],
        ], [
            'kode_peminjaman.required'           => 'Kode peminjaman wajib diisi.',
            'kode_peminjaman.unique'             => 'Kode peminjaman sudah digunakan, silakan muat ulang halaman.',
            'member_id.required'                 => 'Anggota peminjam wajib dipilih.',
            'tanggal_pinjam.required'            => 'Tanggal pinjam wajib diisi.',
            'tanggal_jatuh_tempo.required'       => 'Tanggal jatuh tempo wajib diisi.',
            'tanggal_jatuh_tempo.after_or_equal' => 'Tanggal jatuh tempo tidak boleh lebih awal dari tanggal pinjam.',
            'exemplar_ids.required'              => 'Pilih minimal satu eksemplar buku untuk dipinjam.',
            'exemplar_ids.*.distinct'            => 'Tidak boleh memilih kode eksemplar yang sama lebih dari satu kali.',
        ]);

        DB::transaction(function () use ($validated) {
            $member = Member::with('user')->lockForUpdate()->findOrFail($validated['member_id']);

            if (!$member->user || $member->user->status !== 'active') {
                throw ValidationException::withMessages([
                    'member_id' => 'Akun anggota ini tidak aktif atau sedang ditangguhkan.',
                ]);
            }

            // Hitung jumlah buku yang sedang aktif dipinjam oleh anggota
            $sedangDipinjam = DetailPeminjaman::whereHas('peminjaman', function ($q) use ($member) {
                    $q->where('member_id', $member->id)
                      ->where('status', 'aktif');
                })
                ->where('status', 'dipinjam')
                ->count();

            $jumlahBaru = count($validated['exemplar_ids']);
            $batasMaksimal = $member->maksimal_peminjaman ?? 3;

            if (($sedangDipinjam + $jumlahBaru) > $batasMaksimal) {
                $sisaKuota = max(0, $batasMaksimal - $sedangDipinjam);
                throw ValidationException::withMessages([
                    'exemplar_ids' => "Melebihi batas maksimal peminjaman anggota ({$batasMaksimal} buku). Saat ini sedang meminjam {$sedangDipinjam} buku (sisa kuota: {$sisaKuota} buku).",
                ]);
            }

            // Kunci & validasi ketersediaan setiap eksemplar yang dipilih
            $exemplars = ExemplarBook::whereIn('id', $validated['exemplar_ids'])
                ->lockForUpdate()
                ->get();

            if ($exemplars->count() !== $jumlahBaru) {
                throw ValidationException::withMessages([
                    'exemplar_ids' => 'Sebagian eksemplar buku tidak ditemukan.',
                ]);
            }

            foreach ($exemplars as $exemplar) {
                if ($exemplar->status !== 'available') {
                    throw ValidationException::withMessages([
                        'exemplar_ids' => "Eksemplar {$exemplar->copy_code} sudah tidak tersedia (status: {$exemplar->status}).",
                    ]);
                }
            }

            // Simpan header transaksi peminjaman
            $peminjaman = Peminjaman::create([
                'kode_peminjaman'     => $validated['kode_peminjaman'],
                'member_id'           => $member->id,
                'tanggal_pinjam'      => $validated['tanggal_pinjam'],
                'tanggal_jatuh_tempo' => $validated['tanggal_jatuh_tempo'],
                'status'              => 'aktif',
                'petugas_id'          => Auth::id(),
            ]);

            $affectedBookIds = [];

            foreach ($exemplars as $exemplar) {
                DetailPeminjaman::create([
                    'peminjaman_id' => $peminjaman->id,
                    'exemplar_id'   => $exemplar->id,
                    'status'        => 'dipinjam',
                ]);

                $exemplar->update(['status' => 'borrowed']);
                $affectedBookIds[] = $exemplar->book_id;
            }

            // Perbarui stok_tersedia dan total_stok pada masing-masing buku terdampak
            foreach (array_unique($affectedBookIds) as $bookId) {
                $this->syncBookStock($bookId);
            }
        });

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Transaksi peminjaman berhasil disimpan dan stok eksemplar telah diperbarui.');
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load([
            'member.user',
            'petugas',
            'detailPeminjaman.exemplar.book',
            'detailPeminjaman.exemplar.rak',
            'pengembalian.petugas',
            'pengembalian.detailPengembalian.denda',
        ]);

        return view('peminjaman.show', compact('peminjaman'));
    }

    public function destroy(Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'selesai' || $peminjaman->pengembalian()->exists()) {
            return redirect()
                ->route('peminjaman.index')
                ->with('error', 'Transaksi yang sudah memiliki proses pengembalian tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($peminjaman) {
            $peminjaman->load('detailPeminjaman.exemplar');
            $affectedBookIds = [];

            foreach ($peminjaman->detailPeminjaman as $detail) {
                if ($detail->exemplar && $detail->status === 'dipinjam') {
                    $detail->exemplar->update(['status' => 'available']);
                    $affectedBookIds[] = $detail->exemplar->book_id;
                }
                $detail->delete();
            }

            $peminjaman->delete();

            foreach (array_unique($affectedBookIds) as $bookId) {
                $this->syncBookStock($bookId);
            }
        });

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Transaksi peminjaman berhasil dibatalkan dan status eksemplar dipulihkan ke tersedia.');
    }

    private function syncBookStock(int $bookId): void
    {
        $book = Book::find($bookId);
        if (!$book) {
            return;
        }

        $totalStok = ExemplarBook::where('book_id', $bookId)->count();
        $stokTersedia = ExemplarBook::where('book_id', $bookId)
            ->where('status', 'available')
            ->count();

        $book->update([
            'total_stok'    => $totalStok,
            'stok_tersedia' => $stokTersedia,
        ]);
    }
}