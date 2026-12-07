<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ExemplarBook;
use App\Models\RakBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ExemplarBookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $bookId = $request->input('book_id');

        $exemplars = ExemplarBook::with(['book', 'rak'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('copy_code', 'like', "%{$search}%")
                      ->orWhere('book_condition', 'like', "%{$search}%")
                      ->orWhereHas('book', function ($qb) use ($search) {
                          $qb->where('title', 'like', "%{$search}%")
                             ->orWhere('isbn', 'like', "%{$search}%");
                      });
                });
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($bookId, function ($query, $bookId) {
                $query->where('book_id', $bookId);
            })
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        $books = Book::orderBy('title')->get();

        return view('exemplars.index', compact('exemplars', 'books', 'search', 'status', 'bookId'));
    }

    public function create(Request $request)
    {
        $books = Book::orderBy('title')->get();
        $raks = RakBook::orderBy('kode_rak')->get();
        $selectedBookId = $request->input('book_id');

        return view('exemplars.create', compact('books', 'raks', 'selectedBookId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id'        => ['required', 'integer', 'exists:books,id'],
            'rak_id'         => ['nullable', 'integer', 'exists:rak_book,id'],
            'copy_code'      => [
                'required',
                'string',
                'max:50',
                Rule::unique('exemplar_book', 'copy_code')->whereNull('deleted_at'),
            ],
            'status'         => ['required', Rule::in(['available', 'borrowed', 'maintenance', 'lost'])],
            'book_condition' => ['nullable', 'string', 'max:50'],
        ], [
            'book_id.required'   => 'Judul buku wajib dipilih.',
            'book_id.exists'     => 'Judul buku yang dipilih tidak valid.',
            'rak_id.exists'      => 'Rak buku yang dipilih tidak valid.',
            'copy_code.required' => 'Kode eksemplar / barcode wajib diisi.',
            'copy_code.max'      => 'Kode eksemplar maksimal 50 karakter.',
            'copy_code.unique'   => 'Kode eksemplar tersebut sudah digunakan.',
            'status.required'    => 'Status eksemplar wajib dipilih.',
            'status.in'          => 'Status eksemplar tidak valid.',
            'book_condition.max' => 'Kondisi buku maksimal 50 karakter.',
        ]);

        DB::transaction(function () use ($validated) {
            $exemplar = ExemplarBook::create($validated);
            $this->syncBookStock($exemplar->book_id);
        });

        return redirect()
            ->route('exemplars.index')
            ->with('success', 'Eksemplar buku berhasil ditambahkan dan stok buku telah diperbarui.');
    }

    public function edit(ExemplarBook $exemplar)
    {
        $books = Book::orderBy('title')->get();
        $raks = RakBook::orderBy('kode_rak')->get();

        return view('exemplars.edit', compact('exemplar', 'books', 'raks'));
    }

    public function update(Request $request, ExemplarBook $exemplar)
    {
        $rules = [
            'book_id'        => ['required', 'integer', 'exists:books,id'],
            'rak_id'         => ['nullable', 'integer', 'exists:rak_book,id'],
            'copy_code'      => [
                'required',
                'string',
                'max:50',
                Rule::unique('exemplar_book', 'copy_code')
                    ->ignore($exemplar->id)
                    ->whereNull('deleted_at'),
            ],
            'book_condition' => ['nullable', 'string', 'max:50'],
        ];

        // Jika eksemplar sedang dipinjam, status tetap terkunci sebagai 'borrowed'
        if ($exemplar->status === 'borrowed') {
            $rules['status'] = ['required', Rule::in(['borrowed'])];
        } else {
            $rules['status'] = ['required', Rule::in(['available', 'maintenance', 'lost'])];
        }

        $validated = $request->validate($rules, [
            'book_id.required'   => 'Judul buku wajib dipilih.',
            'copy_code.required' => 'Kode eksemplar / barcode wajib diisi.',
            'copy_code.max'      => 'Kode eksemplar maksimal 50 karakter.',
            'copy_code.unique'   => 'Kode eksemplar tersebut sudah digunakan.',
            'status.required'    => 'Status eksemplar wajib dipilih.',
            'status.in'          => 'Status tidak valid atau eksemplar sedang dipinjam.',
            'book_condition.max' => 'Kondisi buku maksimal 50 karakter.',
        ]);

        DB::transaction(function () use ($validated, $exemplar) {
            $oldBookId = $exemplar->book_id;

            $exemplar->update($validated);

            // Sinkronkan stok buku lama (jika judul buku berubah) dan buku saat ini
            if ($oldBookId != $exemplar->book_id) {
                $this->syncBookStock($oldBookId);
            }
            $this->syncBookStock($exemplar->book_id);
        });

        return redirect()
            ->route('exemplars.index')
            ->with('success', 'Data eksemplar buku berhasil diperbarui.');
    }

    public function destroy(ExemplarBook $exemplar)
    {
        if ($exemplar->status === 'borrowed') {
            return redirect()
                ->route('exemplars.index')
                ->with('error', 'Eksemplar yang sedang dipinjam tidak dapat dihapus.');
        }

        DB::transaction(function () use ($exemplar) {
            $bookId = $exemplar->book_id;
            $exemplar->delete();
            $this->syncBookStock($bookId);
        });

        return redirect()
            ->route('exemplars.index')
            ->with('success', 'Eksemplar buku berhasil dihapus dan stok buku telah disesuaikan.');
    }

    /**
     * Menghitung ulang total_stok dan stok_tersedia pada tabel books
     */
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