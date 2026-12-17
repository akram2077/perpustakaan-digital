<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ExemplarBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExemplarBookController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'jumlah'  => 'required|integer|min:1|max:500',
            'status'  => 'required|in:available,maintenance,lost',
            'rak_id'  => 'nullable|exists:rak_book,id',
            'kondisi' => 'nullable|string|max:100',
        ], [
            'jumlah.required' => 'Jumlah eksemplar wajib diisi.',
            'jumlah.min'      => 'Minimal menambahkan 1 eksemplar.',
            'jumlah.max'      => 'Maksimal menambahkan 500 eksemplar sekaligus.',
        ]);

        $book = Book::findOrFail($validated['book_id']);
        $jumlah = (int) $validated['jumlah'];

        DB::transaction(function () use ($book, $jumlah, $validated) {
            $codes = ExemplarBook::generateCodesForBook($book, $jumlah);

            foreach ($codes as $code) {
                ExemplarBook::create([
                    'book_id'        => $book->id,
                    'rak_id'         => $validated['rak_id'] ?? null,
                    'copy_code'      => $code,
                    'book_condition' => $validated['kondisi'] ?? 'Baik',
                    'status'         => $validated['status'],
                ]);
            }
        });

        return redirect()
            ->route('books.show', $book->id)
            ->with('success', $jumlah . ' eksemplar buku berhasil ditambahkan secara otomatis.');
    }

    public function update(Request $request, ExemplarBook $exemplar)
    {
        $validated = $request->validate([
            'rak_id'  => 'nullable|exists:rak_book,id',
            'kondisi' => 'nullable|string|max:100',
            'status'  => 'required|in:available,borrowed,maintenance,lost',
        ]);

        // copy_code tidak diubah agar kode eksemplar tetap permanen
        $exemplar->update([
            'rak_id'         => $validated['rak_id'] ?? null,
            'book_condition' => $validated['kondisi'] ?? $exemplar->book_condition,
            'status'         => $validated['status'],
        ]);

        return redirect()
            ->route('books.show', $exemplar->book_id)
            ->with('success', 'Data eksemplar (' . $exemplar->copy_code . ') berhasil diperbarui.');
    }

    public function destroy(ExemplarBook $exemplar)
    {
        $bookId = $exemplar->book_id;
        $exemplar->delete();

        return redirect()
            ->route('books.show', $bookId)
            ->with('success', 'Eksemplar buku berhasil dihapus.');
    }
}