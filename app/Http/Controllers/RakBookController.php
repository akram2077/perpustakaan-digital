<?php

namespace App\Http\Controllers;

use App\Models\RakBook;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RakBookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $raks = RakBook::withCount('exemplars')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_rak', 'like', "%{$search}%")
                      ->orWhere('nama_rak', 'like', "%{$search}%")
                      ->orWhere('lokasi', 'like', "%{$search}%");
                });
            })
            ->orderBy('kode_rak', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('raks.index', compact('raks', 'search'));
    }

    public function create()
    {
        return view('raks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_rak' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rak_book', 'kode_rak')->whereNull('deleted_at'),
            ],
            'nama_rak'   => ['required', 'string', 'max:100'],
            'lokasi'     => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string'],
        ], [
            'kode_rak.required' => 'Kode rak wajib diisi.',
            'kode_rak.max'      => 'Kode rak maksimal 50 karakter.',
            'kode_rak.unique'   => 'Kode rak tersebut sudah terdaftar.',
            'nama_rak.required' => 'Nama rak wajib diisi.',
            'nama_rak.max'      => 'Nama rak maksimal 100 karakter.',
            'lokasi.max'        => 'Lokasi maksimal 100 karakter.',
        ]);

        RakBook::create($validated);

        return redirect()
            ->route('raks.index')
            ->with('success', 'Data rak buku berhasil ditambahkan.');
    }

    public function edit(RakBook $rak)
    {
        return view('raks.edit', compact('rak'));
    }

    public function update(Request $request, RakBook $rak)
    {
        $validated = $request->validate([
            'kode_rak' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rak_book', 'kode_rak')
                    ->ignore($rak->id)
                    ->whereNull('deleted_at'),
            ],
            'nama_rak'   => ['required', 'string', 'max:100'],
            'lokasi'     => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string'],
        ], [
            'kode_rak.required' => 'Kode rak wajib diisi.',
            'kode_rak.max'      => 'Kode rak maksimal 50 karakter.',
            'kode_rak.unique'   => 'Kode rak tersebut sudah terdaftar.',
            'nama_rak.required' => 'Nama rak wajib diisi.',
            'nama_rak.max'      => 'Nama rak maksimal 100 karakter.',
            'lokasi.max'        => 'Lokasi maksimal 100 karakter.',
        ]);

        $rak->update($validated);

        return redirect()
            ->route('raks.index')
            ->with('success', 'Data rak buku berhasil diperbarui.');
    }

    public function destroy(RakBook $rak)
    {
        if ($rak->exemplars()->count() > 0) {
            return redirect()
                ->route('raks.index')
                ->with('error', 'Rak buku tidak dapat dihapus karena masih menyimpan data eksemplar buku.');
        }

        $rak->delete();

        return redirect()
            ->route('raks.index')
            ->with('success', 'Data rak buku berhasil dihapus.');
    }
}