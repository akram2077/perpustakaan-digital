<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');
        $type = $request->input('type');

        $books = Book::with(['authors', 'publisher', 'categories'])
            ->withCount([
                'exemplars',
                'exemplars as available_exemplars_count' => function ($query) {
                    $query->whereIn('status', ['available', 'tersedia']);
                },
                'berkasDigital',
            ])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('isbn', 'like', "%{$search}%")
                      ->orWhereHas('authors', function ($qa) use ($search) {
                          $qa->where('nama_penulis', 'like', "%{$search}%");
                      });
                });
            })
            ->when($categoryId, function ($query, $categoryId) {
                $query->whereHas('categories', function ($qc) use ($categoryId) {
                    $qc->where('categories.id', $categoryId);
                });
            })
            ->when($type === 'fisik', function ($query) {
                $query->has('exemplars');
            })
            ->when($type === 'digital', function ($query) {
                $query->has('berkasDigital');
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('nama_kategori')->get();

        return view('katalog.index', compact('books', 'categories', 'search', 'categoryId', 'type'));
    }

    public function show(Book $book)
    {
        $book->load(['authors', 'publisher', 'categories', 'exemplars.rak', 'berkasDigital'])
             ->loadCount([
                 'exemplars',
                 'exemplars as available_exemplars_count' => function ($query) {
                     $query->whereIn('status', ['available', 'tersedia']);
                 },
             ]);

        return view('katalog.show', compact('book'));
    }
}