<?php

namespace App\Http\Controllers;

use App\Models\BerkasDigital;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BerkasDigitalController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $bookId = $request->input('book_id');

        $berkasList = BerkasDigital::with('book')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('file_format', 'like', "%{$search}%")
                      ->orWhere('lokasi_berkas', 'like', "%{$search}%")
                      ->orWhereHas('book', function ($qb) use ($search) {
                          $qb->where('title', 'like', "%{$search}%");
                      });
                });
            })
            ->when($bookId, function ($query, $bookId) {
                $query->where('book_id', $bookId);
            })
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $books = Book::orderBy('title')->get();

        return view('berkas_digital.index', compact('berkasList', 'books', 'search', 'bookId'));
    }

    public function create(Request $request)
    {
        $books = Book::orderBy('title')->get();
        $selectedBookId = $request->input('book_id');

        return view('berkas_digital.create', compact('books', 'selectedBookId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'file'    => ['required', 'file', 'mimes:pdf,epub,doc,docx', 'max:1048576'],
        ], [
            'book_id.required' => 'Judul buku wajib dipilih.',
            'book_id.exists'   => 'Judul buku yang dipilih tidak valid.',
            'file.required'    => 'File digital wajib diunggah.',
            'file.mimes'       => 'Format berkas harus berupa PDF, EPUB, DOC, atau DOCX.',
            'file.max'         => 'Ukuran berkas maksimal 1 GB.',
        ]);

        $uploadedFile = $request->file('file');
        $path = $uploadedFile->store('ebooks', 'public');

        BerkasDigital::create([
            'book_id'       => $validated['book_id'],
            'file_format'   => strtoupper($uploadedFile->getClientOriginalExtension()),
            'file_size'     => $uploadedFile->getSize(),
            'lokasi_berkas' => $path,
        ]);

        return redirect()
            ->route('berkas-digital.index')
            ->with('success', 'Berkas digital berhasil diunggah.');
    }

    public function edit(BerkasDigital $berkasDigital)
    {
        $books = Book::orderBy('title')->get();

        return view('berkas_digital.edit', compact('berkasDigital', 'books'));
    }

    public function update(Request $request, BerkasDigital $berkasDigital)
    {
        $validated = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'file'    => ['nullable', 'file', 'mimes:pdf,epub,doc,docx', 'max:1048576'],
        ], [
            'book_id.required' => 'Judul buku wajib dipilih.',
            'file.mimes'       => 'Format berkas harus berupa PDF, EPUB, DOC, atau DOCX.',
            'file.max'         => 'Ukuran berkas maksimal 1 GB.',
        ]);

        $lokasiBerkas = $berkasDigital->lokasi_berkas;
        $fileFormat   = $berkasDigital->file_format;
        $fileSize     = $berkasDigital->file_size;

        if ($request->hasFile('file')) {
            if (!empty($lokasiBerkas) && Storage::disk('public')->exists($lokasiBerkas)) {
                Storage::disk('public')->delete($lokasiBerkas);
            }

            $uploadedFile = $request->file('file');
            $lokasiBerkas = $uploadedFile->store('ebooks', 'public');
            $fileFormat   = strtoupper($uploadedFile->getClientOriginalExtension());
            $fileSize     = $uploadedFile->getSize();
        }

        $berkasDigital->update([
            'book_id'       => $validated['book_id'],
            'file_format'   => $fileFormat,
            'file_size'     => $fileSize,
            'lokasi_berkas' => $lokasiBerkas,
        ]);

        return redirect()
            ->route('berkas-digital.index')
            ->with('success', 'Data berkas digital berhasil diperbarui.');
    }

    public function destroy(BerkasDigital $berkasDigital)
    {
        if (!empty($berkasDigital->lokasi_berkas) && Storage::disk('public')->exists($berkasDigital->lokasi_berkas)) {
            Storage::disk('public')->delete($berkasDigital->lokasi_berkas);
        }

        $berkasDigital->delete();

        return redirect()
            ->route('berkas-digital.index')
            ->with('success', 'Berkas digital berhasil dihapus.');
    }

    public function read(BerkasDigital $berkasDigital)
    {
        if (empty($berkasDigital->lokasi_berkas) || !Storage::disk('public')->exists($berkasDigital->lokasi_berkas)) {
            return back()->with('error', 'Lokasi file kosong atau file fisik tidak ditemukan. Silakan edit dan unggah ulang berkas.');
        }

        $berkasDigital->load(['book.authors', 'book.publisher']);

        return view('berkas_digital.read', compact('berkasDigital'));
    }

    public function download(BerkasDigital $berkasDigital)
    {
        if (empty($berkasDigital->lokasi_berkas) || !Storage::disk('public')->exists($berkasDigital->lokasi_berkas)) {
            return back()->with('error', 'Lokasi file kosong atau file fisik tidak ditemukan. Silakan edit dan unggah ulang berkas.');
        }

        $berkasDigital->load('book');
        $judulSlug    = Str::slug($berkasDigital->book->title ?? 'ebook-' . $berkasDigital->id);
        $ext          = strtolower($berkasDigital->file_format ?: pathinfo($berkasDigital->lokasi_berkas, PATHINFO_EXTENSION));
        $downloadName = $judulSlug . '.' . $ext;

        return Storage::disk('public')->download($berkasDigital->lokasi_berkas, $downloadName);
    }
}