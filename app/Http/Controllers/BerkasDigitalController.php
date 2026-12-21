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
        $sumber = $request->input('sumber_digital', 'file');
        $fileInputName = $request->hasFile('file_berkas') ? 'file_berkas' : ($request->hasFile('file') ? 'file' : 'file_berkas');

        // Jika memilih input Tautan URL PDF
        if ($sumber === 'url') {
            $validated = $request->validate([
                'book_id'    => ['required', 'integer', 'exists:books,id'],
                'url_berkas' => ['required', 'url', 'max:500'],
            ], [
                'book_id.required'    => 'Judul buku wajib dipilih.',
                'url_berkas.required' => 'Tautan URL PDF wajib diisi.',
                'url_berkas.url'      => 'Format tautan URL tidak valid.',
            ]);

            BerkasDigital::create([
                'book_id'       => $validated['book_id'],
                'file_format'   => 'URL',
                'file_size'     => null,
                'lokasi_berkas' => $validated['url_berkas'],
            ]);

            return $this->redirectAfterAction($request, $validated['book_id'], 'Tautan berkas digital berhasil ditambahkan.');
        }

        // Jika memilih Unggah File Lokal (mendukung name="file_berkas" maupun name="file")
        $validated = $request->validate([
            'book_id'      => ['required', 'integer', 'exists:books,id'],
            $fileInputName => ['required', 'file', 'mimes:pdf,epub,doc,docx', 'max:1048576'],
        ], [
            'book_id.required'          => 'Judul buku wajib dipilih.',
            'book_id.exists'            => 'Judul buku yang dipilih tidak valid.',
            $fileInputName . '.required' => 'File digital wajib diunggah.',
            $fileInputName . '.mimes'    => 'Format berkas harus berupa PDF, EPUB, DOC, atau DOCX.',
            $fileInputName . '.max'      => 'Ukuran berkas maksimal 1 GB.',
        ]);

        $uploadedFile = $request->file($fileInputName);
        $path = $uploadedFile->store('ebooks', 'public');

        BerkasDigital::create([
            'book_id'       => $validated['book_id'],
            'file_format'   => strtoupper($uploadedFile->getClientOriginalExtension()),
            'file_size'     => $uploadedFile->getSize(),
            'lokasi_berkas' => $path,
        ]);

        return $this->redirectAfterAction($request, $validated['book_id'], 'Berkas digital berhasil diunggah.');
    }

    public function edit(BerkasDigital $berkasDigital)
    {
        $books = Book::orderBy('title')->get();

        return view('berkas_digital.edit', compact('berkasDigital', 'books'));
    }

    public function update(Request $request, BerkasDigital $berkasDigital)
    {
        $fileInputName = $request->hasFile('file_berkas') ? 'file_berkas' : 'file';

        $validated = $request->validate([
            'book_id'      => ['required', 'integer', 'exists:books,id'],
            $fileInputName => ['nullable', 'file', 'mimes:pdf,epub,doc,docx', 'max:1048576'],
            'url_berkas'   => ['nullable', 'url', 'max:500'],
        ], [
            'book_id.required'       => 'Judul buku wajib dipilih.',
            $fileInputName . '.mimes' => 'Format berkas harus berupa PDF, EPUB, DOC, atau DOCX.',
            $fileInputName . '.max'   => 'Ukuran berkas maksimal 1 GB.',
            'url_berkas.url'         => 'Format tautan URL tidak valid.',
        ]);

        $lokasiBerkas = $berkasDigital->lokasi_berkas;
        $fileFormat   = $berkasDigital->file_format;
        $fileSize     = $berkasDigital->file_size;

        if ($request->hasFile($fileInputName)) {
            $this->deleteLocalFileIfExists($lokasiBerkas);

            $uploadedFile = $request->file($fileInputName);
            $lokasiBerkas = $uploadedFile->store('ebooks', 'public');
            $fileFormat   = strtoupper($uploadedFile->getClientOriginalExtension());
            $fileSize     = $uploadedFile->getSize();
        } elseif (!empty($validated['url_berkas'])) {
            $this->deleteLocalFileIfExists($lokasiBerkas);

            $lokasiBerkas = $validated['url_berkas'];
            $fileFormat   = 'URL';
            $fileSize     = null;
        }

        $berkasDigital->update([
            'book_id'       => $validated['book_id'],
            'file_format'   => $fileFormat,
            'file_size'     => $fileSize,
            'lokasi_berkas' => $lokasiBerkas,
        ]);

        return $this->redirectAfterAction($request, $validated['book_id'], 'Data berkas digital berhasil diperbarui.');
    }

    public function destroy(Request $request, BerkasDigital $berkasDigital)
    {
        $bookId = $berkasDigital->book_id;
        $this->deleteLocalFileIfExists($berkasDigital->lokasi_berkas);
        $berkasDigital->delete();

        return $this->redirectAfterAction($request, $bookId, 'Berkas digital berhasil dihapus.');
    }

    public function read(BerkasDigital $berkasDigital)
    {
        if (Str::startsWith($berkasDigital->lokasi_berkas ?? '', ['http://', 'https://'])) {
            return redirect()->away($berkasDigital->lokasi_berkas);
        }

        if (empty($berkasDigital->lokasi_berkas) || !Storage::disk('public')->exists($berkasDigital->lokasi_berkas)) {
            return back()->with('error', 'Lokasi file kosong atau file fisik tidak ditemukan. Silakan edit dan unggah ulang berkas.');
        }

        $berkasDigital->load(['book.authors', 'book.publisher']);

        return view('berkas_digital.read', compact('berkasDigital'));
    }

    public function download(BerkasDigital $berkasDigital)
    {
        if (Str::startsWith($berkasDigital->lokasi_berkas ?? '', ['http://', 'https://'])) {
            return redirect()->away($berkasDigital->lokasi_berkas);
        }

        if (empty($berkasDigital->lokasi_berkas) || !Storage::disk('public')->exists($berkasDigital->lokasi_berkas)) {
            return back()->with('error', 'Lokasi file kosong atau file fisik tidak ditemukan. Silakan edit dan unggah ulang berkas.');
        }

        $berkasDigital->load('book');
        $judulSlug    = Str::slug($berkasDigital->book->title ?? 'ebook-' . $berkasDigital->id);
        $ext          = strtolower($berkasDigital->file_format ?: pathinfo($berkasDigital->lokasi_berkas, PATHINFO_EXTENSION));
        $downloadName = $judulSlug . '.' . $ext;

        return Storage::disk('public')->download($berkasDigital->lokasi_berkas, $downloadName);
    }

    private function deleteLocalFileIfExists(?string $path): void
    {
        if (
            !empty($path) &&
            !Str::startsWith($path, ['http://', 'https://']) &&
            Storage::disk('public')->exists($path)
        ) {
            Storage::disk('public')->delete($path);
        }
    }

    private function redirectAfterAction(Request $request, int $bookId, string $message)
    {
        // Jika aksi berasal dari halaman detail buku, kembali ke halaman detail buku
        if (Str::contains((string) $request->headers->get('referer'), '/books/')) {
            return redirect()
                ->route('books.show', $bookId)
                ->with('success', $message);
        }

        return redirect()
            ->route('berkas-digital.index')
            ->with('success', $message);
    }
}