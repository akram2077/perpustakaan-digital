<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $authors = Author::withCount('books')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_penulis', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('no_telepon', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama_penulis')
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
            'nama_penulis' => ['required', 'string', 'max:100'],
            'email'        => ['nullable', 'email', 'max:100'],
            'no_telepon'   => ['nullable', 'string', 'max:20'],
        ], [
            'nama_penulis.required' => 'Nama penulis wajib diisi.',
            'nama_penulis.max'      => 'Nama penulis maksimal 100 karakter.',
            'email.email'           => 'Format alamat email tidak valid.',
            'email.max'             => 'Alamat email maksimal 100 karakter.',
            'no_telepon.max'        => 'Nomor telepon maksimal 20 karakter.',
        ]);

        Author::create($validated);

        return redirect()
            ->route('authors.index')
            ->with('success', 'Data penulis berhasil ditambahkan.');
    }

    public function show(Author $author)
    {
        return redirect()->route('authors.edit', $author);
    }

    public function edit(Author $author)
    {
        return view('authors.edit', compact('author'));
    }

    public function update(Request $request, Author $author)
    {
        $validated = $request->validate([
            'nama_penulis' => ['required', 'string', 'max:100'],
            'email'        => ['nullable', 'email', 'max:100'],
            'no_telepon'   => ['nullable', 'string', 'max:20'],
        ], [
            'nama_penulis.required' => 'Nama penulis wajib diisi.',
            'nama_penulis.max'      => 'Nama penulis maksimal 100 karakter.',
            'email.email'           => 'Format alamat email tidak valid.',
            'email.max'             => 'Alamat email maksimal 100 karakter.',
            'no_telepon.max'        => 'Nomor telepon maksimal 20 karakter.',
        ]);

        $author->update($validated);

        return redirect()
            ->route('authors.index')
            ->with('success', 'Data penulis berhasil diperbarui.');
    }

    public function destroy(Author $author)
    {
        if ($author->books()->exists()) {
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