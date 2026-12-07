<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $search     = $request->input('search');
        $categoryId = $request->input('category_id');
        $filter     = $request->input('filter'); // 'tersedia' | 'ebook'

        $books = Book::with(['publisher', 'authors', 'categories'])
            ->withCount('berkasDigital')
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
            ->when($filter === 'tersedia', function ($query) {
                $query->where('stok_tersedia', '>', 0);
            })
            ->when($filter === 'ebook', function ($query) {
                $query->has('berkasDigital');
            })
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::withCount('books')->orderBy('nama_kategori')->get();

        // Buku unggulan untuk Hero Banner di halaman depan Anggota
        $featuredBooks = Book::with('authors')
            ->latest()
            ->take(4)
            ->get();

        return view('katalog.index', compact(
            'books',
            'categories',
            'featuredBooks',
            'search',
            'categoryId',
            'filter'
        ));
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

        return view('katalog.show', compact('book'));
    }
}