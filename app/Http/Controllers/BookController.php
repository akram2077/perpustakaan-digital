<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');

        $books = Book::with(['publisher', 'authors', 'categories'])
            ->withCount([
                'exemplars',
                'exemplars as available_exemplars_count' => function ($query) {
                    $query->where('status', 'available');
                },
                'berkasDigital',
            ])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('isbn', 'like', "%{$search}%")
                      ->orWhereHas('authors', function ($qa) use ($search) {
                          $qa->where('nama_penulis', 'like', "%{$search}%");
                      })
                      ->orWhereHas('publisher', function ($qp) use ($search) {
                          $qp->where('nama_penerbit', 'like', "%{$search}%");
                      });
                });
            })
            ->when($categoryId, function ($query, $categoryId) {
                $query->whereHas('categories', function ($qc) use ($categoryId) {
                    $qc->where('categories.id', $categoryId);
                });
            })
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('nama_kategori')->get();

        return view('books.index', compact('books', 'categories', 'search', 'categoryId'));
    }

    public function create()
    {
        $publishers = Publisher::orderBy('nama_penerbit')->get();
        $authors = Author::orderBy('nama_penulis')->get();
        $categories = Category::orderBy('nama_kategori')->get();

        return view('books.create', compact('publishers', 'authors', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'publisher_id'     => ['required', 'integer', 'exists:publisher,id'],
            'title'            => ['required', 'string', 'max:200'],
            'isbn'             => ['nullable', 'string', 'max:20'],
            'publication_year' => ['nullable', 'integer', 'digits:4', 'min:1901', 'max:' . (date('Y') + 1)],
            'description'      => ['nullable', 'string'],
            'jumlah_halaman'   => ['required', 'integer', 'min:1'],
            'cover_image'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'bahasa'           => ['required', Rule::in(['Indonesia', 'Inggris', 'Lainnya'])],
            'edisi'            => ['nullable', 'string', 'max:50'],
            'authors'          => ['required', 'array', 'min:1'],
            'authors.*'        => ['integer', 'exists:authors,id'],
            'categories'       => ['required', 'array', 'min:1'],
            'categories.*'     => ['integer', 'exists:categories,id'],
        ], [
            'publisher_id.required'   => 'Penerbit wajib dipilih.',
            'title.required'          => 'Judul buku wajib diisi.',
            'title.max'               => 'Judul buku maksimal 200 karakter.',
            'isbn.max'                => 'ISBN maksimal 20 karakter.',
            'publication_year.digits' => 'Tahun terbit harus terdiri dari 4 digit angka.',
            'jumlah_halaman.required' => 'Jumlah halaman wajib diisi.',
            'jumlah_halaman.min'      => 'Jumlah halaman minimal 1 halaman.',
            'cover_image.image'       => 'File sampul harus berupa gambar.',
            'cover_image.mimes'       => 'Format gambar sampul harus JPG, JPEG, PNG, atau WEBP.',
            'cover_image.max'         => 'Ukuran gambar sampul maksimal 2 MB.',
            'bahasa.required'         => 'Bahasa buku wajib dipilih.',
            'authors.required'        => 'Minimal pilih satu penulis.',
            'categories.required'     => 'Minimal pilih satu kategori.',
        ]);

        DB::transaction(function () use ($request, $validated) {
            $coverPath = null;
            if ($request->hasFile('cover_image')) {
                $coverPath = $request->file('cover_image')->store('covers', 'public');
            }

            $book = Book::create([
                'publisher_id'     => $validated['publisher_id'],
                'title'            => $validated['title'],
                'isbn'             => $validated['isbn'] ?? null,
                'publication_year' => $validated['publication_year'] ?? null,
                'description'      => $validated['description'] ?? null,
                'jumlah_halaman'   => $validated['jumlah_halaman'],
                'cover_image'      => $coverPath,
                'bahasa'           => $validated['bahasa'],
                'edisi'            => $validated['edisi'] ?? null,
                'total_stok'       => 0,
                'stok_tersedia'    => 0,
            ]);

            $book->authors()->sync($validated['authors']);
            $book->categories()->sync($validated['categories']);
        });

        return redirect()
            ->route('books.index')
            ->with('success', 'Data buku berhasil ditambahkan. Silakan tambahkan eksemplar fisik atau berkas digital.');
    }

   public function show(Book $book)
{
    $book->load([
        'publisher',
        'authors',
        'categories',
        'exemplars.rak',
        'berkasDigital',
    ]);

    $raks = \App\Models\RakBook::orderBy('kode_rak')->get();

    return view('books.show', compact('book', 'raks'));
}

    public function edit(Book $book)
    {
        $book->load(['authors', 'categories']);
        $publishers = Publisher::orderBy('nama_penerbit')->get();
        $authors = Author::orderBy('nama_penulis')->get();
        $categories = Category::orderBy('nama_kategori')->get();

        $selectedAuthors = $book->authors->pluck('id')->toArray();
        $selectedCategories = $book->categories->pluck('id')->toArray();

        return view('books.edit', compact(
            'book',
            'publishers',
            'authors',
            'categories',
            'selectedAuthors',
            'selectedCategories'
        ));
    }
    

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'publisher_id'     => ['required', 'integer', 'exists:publisher,id'],
            'title'            => ['required', 'string', 'max:200'],
            'isbn'             => ['nullable', 'string', 'max:20'],
            'publication_year' => ['nullable', 'integer', 'digits:4', 'min:1901', 'max:' . (date('Y') + 1)],
            'description'      => ['nullable', 'string'],
            'jumlah_halaman'   => ['required', 'integer', 'min:1'],
            'cover_image'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'bahasa'           => ['required', Rule::in(['Indonesia', 'Inggris', 'Lainnya'])],
            'edisi'            => ['nullable', 'string', 'max:50'],
            'authors'          => ['required', 'array', 'min:1'],
            'authors.*'        => ['integer', 'exists:authors,id'],
            'categories'       => ['required', 'array', 'min:1'],
            'categories.*'     => ['integer', 'exists:categories,id'],
        ], [
            'publisher_id.required'   => 'Penerbit wajib dipilih.',
            'title.required'          => 'Judul buku wajib diisi.',
            'title.max'               => 'Judul buku maksimal 200 karakter.',
            'isbn.max'                => 'ISBN maksimal 20 karakter.',
            'publication_year.digits' => 'Tahun terbit harus terdiri dari 4 digit angka.',
            'jumlah_halaman.required' => 'Jumlah halaman wajib diisi.',
            'jumlah_halaman.min'      => 'Jumlah halaman minimal 1 halaman.',
            'cover_image.image'       => 'File sampul harus berupa gambar.',
            'cover_image.mimes'       => 'Format gambar sampul harus JPG, JPEG, PNG, atau WEBP.',
            'cover_image.max'         => 'Ukuran gambar sampul maksimal 2 MB.',
            'bahasa.required'         => 'Bahasa buku wajib dipilih.',
            'authors.required'        => 'Minimal pilih satu penulis.',
            'categories.required'     => 'Minimal pilih satu kategori.',
        ]);

        DB::transaction(function () use ($request, $validated, $book) {
            $coverPath = $book->cover_image;

            if ($request->hasFile('cover_image')) {
                if ($coverPath && Storage::disk('public')->exists($coverPath)) {
                    Storage::disk('public')->delete($coverPath);
                }
                $coverPath = $request->file('cover_image')->store('covers', 'public');
            }

            $book->update([
                'publisher_id'     => $validated['publisher_id'],
                'title'            => $validated['title'],
                'isbn'             => $validated['isbn'] ?? null,
                'publication_year' => $validated['publication_year'] ?? null,
                'description'      => $validated['description'] ?? null,
                'jumlah_halaman'   => $validated['jumlah_halaman'],
                'cover_image'      => $coverPath,
                'bahasa'           => $validated['bahasa'],
                'edisi'            => $validated['edisi'] ?? null,
            ]);

            $book->authors()->sync($validated['authors']);
            $book->categories()->sync($validated['categories']);
        });

        return redirect()
            ->route('books.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        $sedangDipinjam = $book->exemplars()->where('status', 'borrowed')->exists();

        if ($sedangDipinjam) {
            return redirect()
                ->route('books.index')
                ->with('error', 'Buku tidak dapat dihapus karena masih ada eksemplar yang sedang dipinjam.');
        }

        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'Data buku berhasil dihapus.');
    }
}