<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AuthorController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $authors = Author::withCount('books')
            ->when($search, function ($query, $search) {
                $query->where('nama_penulis', 'like', "%{$search}%");
            })
            ->orderBy('nama_penulis', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('authors.index', compact('authors', 'search'));
    }

    public function create()
    {
        return view('authors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penulis' => [
                'required',
                'string',
                'max:100',
                Rule::unique('authors', 'nama_penulis')->whereNull('deleted_at'),
            ],
        ], [
            'nama_penulis.required' => 'Nama penulis wajib diisi.',
            'nama_penulis.max'      => 'Nama penulis maksimal 100 karakter.',
            'nama_penulis.unique'   => 'Nama penulis tersebut sudah terdaftar.',
        ]);

        Author::create($validated);

        return redirect()
            ->route('authors.index')
            ->with('success', 'Data penulis berhasil ditambahkan.');
    }

    public function edit(Author $author)
    {
        return view('authors.edit', compact('author'));
    }

    public function update(Request $request, Author $author)
    {
        $validated = $request->validate([
            'nama_penulis' => [
                'required',
                'string',
                'max:100',
                Rule::unique('authors', 'nama_penulis')
                    ->ignore($author->id)
                    ->whereNull('deleted_at'),
            ],
        ], [
            'nama_penulis.required' => 'Nama penulis wajib diisi.',
            'nama_penulis.max'      => 'Nama penulis maksimal 100 karakter.',
            'nama_penulis.unique'   => 'Nama penulis tersebut sudah terdaftar.',
        ]);

        $author->update($validated);

        return redirect()
            ->route('authors.index')
            ->with('success', 'Data penulis berhasil diperbarui.');
    }

    public function destroy(Author $author)
    {
        if ($author->books()->count() > 0) {
            return redirect()
                ->route('authors.index')
                ->with('error', 'Penulis tidak dapat dihapus karena masih terhubung dengan data buku.');
        }

        $author->delete();

        return redirect()
            ->route('authors.index')
            ->with('success', 'Data penulis berhasil dihapus.');
    }
}