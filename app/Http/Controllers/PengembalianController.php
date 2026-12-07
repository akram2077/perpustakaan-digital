<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Denda;
use App\Models\DetailPeminjaman;
use App\Models\DetailPengembalian;
use App\Models\ExemplarBook;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $pengembalianList = Pengembalian::with([
                'peminjaman.member.user',
                'petugas',
                'detailPengembalian.exemplar.book',
                'detailPengembalian.denda',
            ])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_pengembalian', 'like', "%{$search}%")
                      ->orWhereHas('peminjaman', function ($qp) use ($search) {
                          $qp->where('kode_peminjaman', 'like', "%{$search}%")
                             ->orWhereHas('member', function ($qm) use ($search) {
                                 $qm->where('no_kartu_anggota', 'like', "%{$search}%")
                                    ->orWhereHas('user', function ($qu) use ($search) {
                                        $qu->where('nama_lengkap', 'like', "%{$search}%");
                                    });
                             });
                      });
                });
            })
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('pengembalian.index', compact('pengembalianList', 'search'));
    }

    public function create(Request $request)
    {
        $activePeminjaman = Peminjaman::with(['member.user', 'detailPeminjaman' => function ($q) {
                $q->where('status', 'dipinjam')->with('exemplar.book');
            }])
            ->where('status', 'aktif')
            ->orderByDesc('tanggal_pinjam')
            ->get();

        $selectedPeminjaman = null;
        if ($request->filled('peminjaman_id')) {
            $selectedPeminjaman = Peminjaman::with(['member.user', 'detailPeminjaman' => function ($q) {
                    $q->where('status', 'dipinjam')->with('exemplar.book');
                }])
                ->where('status', 'aktif')
                ->find($request->input('peminjaman_id'));
        }

        $tarifDendaPerHari = 2000;

        return view('pengembalian.create', compact(
            'activePeminjaman',
            'selectedPeminjaman',
            'tarifDendaPerHari'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'peminjaman_id'                  => ['required', 'integer', 'exists:peminjaman,id'],
            'tanggal_kembali'                => ['required', 'date'],
            'tarif_per_hari'                 => ['required', 'numeric', 'min:0'],
            'catatan'                        => ['nullable', 'string'],
            'items'                          => ['required', 'array', 'min:1'],
            'items.*.selected'               => ['nullable', 'boolean'],
            'items.*.detail_peminjaman_id'   => ['required', 'integer', 'exists:detail_peminjaman,id'],
            'items.*.kondisi_buku'           => ['required', Rule::in(['dikembalikan baik', 'dikembalikan rusak', 'dinyatakan hilang'])],
            'items.*.denda_kondisi'          => ['nullable', 'numeric', 'min:0'],
            'items.*.notes'                  => ['nullable', 'string'],
            'items.*.status_pembayaran'      => ['required', Rule::in(['belum_dibayar', 'sebagian', 'lunas'])],
        ], [
            'peminjaman_id.required'   => 'Transaksi peminjaman wajib dipilih.',
            'tanggal_kembali.required' => 'Tanggal pengembalian wajib diisi.',
            'tarif_per_hari.required'  => 'Tarif denda per hari wajib diisi.',
            'items.required'           => 'Minimal pilih satu buku yang dikembalikan.',
        ]);

        $selectedItems = collect($validated['items'])->filter(fn ($item) => !empty($item['selected']));

        if ($selectedItems->isEmpty()) {
            throw ValidationException::withMessages([
                'items' => 'Centang minimal satu eksemplar buku yang akan dikembalikan.',
            ]);
        }

        $pengembalian = DB::transaction(function () use ($validated, $selectedItems) {
            $peminjaman = Peminjaman::with('detailPeminjaman')
                ->lockForUpdate()
                ->findOrFail($validated['peminjaman_id']);

            if ($peminjaman->status !== 'aktif') {
                throw ValidationException::withMessages([
                    'peminjaman_id' => 'Transaksi peminjaman ini sudah berstatus selesai.',
                ]);
            }

            $tglKembali    = Carbon::parse($validated['tanggal_kembali'])->startOfDay();
            $tglJatuhTempo = Carbon::parse($peminjaman->tanggal_jatuh_tempo)->startOfDay();

            $hariTerlambat = $tglKembali->gt($tglJatuhTempo)
                ? $tglJatuhTempo->diffInDays($tglKembali)
                : 0;

            $tarifPerHari = (float) $validated['tarif_per_hari'];

            $nextId           = (Pengembalian::withTrashed()->max('id') ?? 0) + 1;
            $kodePengembalian = 'KMB-' . date('Ym') . '-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

            $pengembalian = Pengembalian::create([
                'kode_pengembalian' => $kodePengembalian,
                'peminjaman_id'     => $peminjaman->id,
                'user_id'           => Auth::id(),
                'waktu_kembali'     => Carbon::parse($validated['tanggal_kembali'])->setTimeFromTimeString(now()->toTimeString()),
                'terlambat_hari'    => $hariTerlambat,
                'catatan'           => $validated['catatan'] ?? null,
            ]);

            $affectedBookIds = [];

            foreach ($selectedItems as $item) {
                $detailPinjam = DetailPeminjaman::with('exemplar')
                    ->where('peminjaman_id', $peminjaman->id)
                    ->lockForUpdate()
                    ->findOrFail($item['detail_peminjaman_id']);

                if ($detailPinjam->status !== 'dipinjam') {
                    throw ValidationException::withMessages([
                        'items' => 'Salah satu buku yang dipilih sudah pernah dikembalikan sebelumnya.',
                    ]);
                }

                $kondisi        = $item['kondisi_buku'];
                $dendaTerlambat = $hariTerlambat * $tarifPerHari;
                $dendaKondisi   = ($kondisi !== 'dikembalikan baik') ? (float) ($item['denda_kondisi'] ?? 0) : 0;
                $statusBayar    = $item['status_pembayaran'];

                $detailKembali = DetailPengembalian::create([
                    'pengembalian_id'      => $pengembalian->id,
                    'detail_peminjaman_id' => $detailPinjam->id,
                    'exemplar_id'          => $detailPinjam->exemplar_id,
                    'kondisi_kembali'      => $kondisi,
                    'notes'                => $item['notes'] ?? null,
                ]);

                if ($dendaTerlambat > 0) {
                    Denda::create([
                        'detail_pengembalian_id' => $detailKembali->id,
                        'jenis_denda'            => 'keterlambatan',
                        'jumlah_denda'           => $dendaTerlambat,
                        'jumlah_dibayar'         => $statusBayar === 'lunas' ? $dendaTerlambat : 0,
                        'status_pembayaran'      => $statusBayar,
                    ]);
                }

                if ($dendaKondisi > 0) {
                    Denda::create([
                        'detail_pengembalian_id' => $detailKembali->id,
                        'jenis_denda'            => $kondisi === 'dinyatakan hilang' ? 'buku_hilang' : 'buku_rusak',
                        'jumlah_denda'           => $dendaKondisi,
                        'jumlah_dibayar'         => $statusBayar === 'lunas' ? $dendaKondisi : 0,
                        'status_pembayaran'      => $statusBayar,
                    ]);
                }

                $statusDetailPinjam = match ($kondisi) {
                    'dikembalikan baik'  => 'dikembalikan',
                    'dikembalikan rusak' => 'rusak',
                    'dinyatakan hilang'  => 'hilang',
                };
                $detailPinjam->update(['status' => $statusDetailPinjam]);

                if ($detailPinjam->exemplar) {
                    $statusEksemplar = match ($kondisi) {
                        'dikembalikan baik'  => 'available',
                        'dikembalikan rusak' => 'maintenance',
                        'dinyatakan hilang'  => 'lost',
                    };

                    $bookCondition = match ($kondisi) {
                        'dikembalikan baik'  => 'Baik',
                        'dikembalikan rusak' => 'Rusak',
                        'dinyatakan hilang'  => 'Hilang',
                    };

                    $detailPinjam->exemplar->update([
                        'status'         => $statusEksemplar,
                        'book_condition' => $bookCondition,
                    ]);

                    $affectedBookIds[] = $detailPinjam->exemplar->book_id;
                }
            }

            $sisaDipinjam = DetailPeminjaman::where('peminjaman_id', $peminjaman->id)
                ->where('status', 'dipinjam')
                ->count();

            if ($sisaDipinjam === 0) {
                $peminjaman->update(['status' => 'selesai']);
            }

            foreach (array_unique($affectedBookIds) as $bookId) {
                $this->syncBookStock($bookId);
            }

            return $pengembalian;
        });

        return redirect()
            ->route('pengembalian.show', $pengembalian)
            ->with('success', 'Transaksi pengembalian buku berhasil diproses.');
    }

    public function show(Pengembalian $pengembalian)
    {
        $pengembalian->load([
            'peminjaman.member.user',
            'petugas',
            'detailPengembalian.exemplar.book',
            'detailPengembalian.denda',
        ]);

        return view('pengembalian.show', compact('pengembalian'));
    }

    public function lunasiDenda(Denda $denda)
    {
        $denda->update([
            'jumlah_dibayar'    => $denda->jumlah_denda,
            'status_pembayaran' => 'lunas',
        ]);

        return back()->with('success', 'Status denda berhasil diubah menjadi Lunas.');
    }

    private function syncBookStock(int $bookId): void
    {
        $book = Book::find($bookId);
        if (!$book) {
            return;
        }

        $totalStok    = ExemplarBook::where('book_id', $bookId)->count();
        $stokTersedia = ExemplarBook::where('book_id', $bookId)
            ->where('status', 'available')
            ->count();

        $book->update([
            'total_stok'    => $totalStok,
            'stok_tersedia' => $stokTersedia,
        ]);
    }
}