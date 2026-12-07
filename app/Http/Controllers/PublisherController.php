<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PublisherController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $publishers = Publisher::withCount('books')
            ->when($search, function ($query, $search) {
                $query->where('nama_penerbit', 'like', "%{$search}%");
            })
            ->orderBy('nama_penerbit', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('publishers.index', compact('publishers', 'search'));
    }

    public function create()
    {
        return view('publishers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penerbit' => [
                'required',
                'string',
                'max:100',
                Rule::unique('publisher', 'nama_penerbit')->whereNull('deleted_at'),
            ],
        ], [
            'nama_penerbit.required' => 'Nama penerbit wajib diisi.',
            'nama_penerbit.max'      => 'Nama penerbit maksimal 100 karakter.',
            'nama_penerbit.unique'   => 'Nama penerbit tersebut sudah terdaftar.',
        ]);

        Publisher::create($validated);

        return redirect()
            ->route('publishers.index')
            ->with('success', 'Data penerbit berhasil ditambahkan.');
    }

    public function edit(Publisher $publisher)
    {
        return view('publishers.edit', compact('publisher'));
    }

    public function update(Request $request, Publisher $publisher)
    {
        $validated = $request->validate([
            'nama_penerbit' => [
                'required',
                'string',
                'max:100',
                Rule::unique('publisher', 'nama_penerbit')
                    ->ignore($publisher->id)
                    ->whereNull('deleted_at'),
            ],
        ], [
            'nama_penerbit.required' => 'Nama penerbit wajib diisi.',
            'nama_penerbit.max'      => 'Nama penerbit maksimal 100 karakter.',
            'nama_penerbit.unique'   => 'Nama penerbit tersebut sudah terdaftar.',
        ]);

        $publisher->update($validated);

        return redirect()
            ->route('publishers.index')
            ->with('success', 'Data penerbit berhasil diperbarui.');
    }

    public function destroy(Publisher $publisher)
    {
        if ($publisher->books()->count() > 0) {
            return redirect()
                ->route('publishers.index')
                ->with('error', 'Penerbit tidak dapat dihapus karena masih memiliki data buku terkait.');
        }

        $publisher->delete();

        return redirect()
            ->route('publishers.index')
            ->with('success', 'Data penerbit berhasil dihapus.');
    }
}