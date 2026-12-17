<?php

namespace App\Http\Controllers;

use App\Models\RakBook;
use Illuminate\Http\Request;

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
            ->orderBy('kode_rak')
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
            'nama_rak'   => 'required|string|max:100',
            'lokasi'     => 'nullable|string|max:100',
            'keterangan' => 'nullable|string|max:500',
        ], [
            'nama_rak.required' => 'Nama rak wajib diisi.',
            'nama_rak.max'      => 'Nama rak maksimal 100 karakter.',
            'lokasi.max'        => 'Lokasi fisik maksimal 100 karakter.',
            'keterangan.max'    => 'Keterangan maksimal 500 karakter.',
        ]);

        $validated['kode_rak'] = RakBook::generateNextCode($validated['nama_rak']);

        $rak = RakBook::create($validated);

        return redirect()
            ->route('raks.index')
            ->with('success', 'Rak buku berhasil ditambahkan dengan kode ' . $rak->kode_rak . '.');
    }

    public function show(RakBook $rak)
    {
        return redirect()->route('raks.edit', $rak);
    }

    public function edit(RakBook $rak)
    {
        return view('raks.edit', compact('rak'));
    }

    public function update(Request $request, RakBook $rak)
    {
        $validated = $request->validate([
            'nama_rak'   => 'required|string|max:100',
            'lokasi'     => 'nullable|string|max:100',
            'keterangan' => 'nullable|string|max:500',
        ], [
            'nama_rak.required' => 'Nama rak wajib diisi.',
            'nama_rak.max'      => 'Nama rak maksimal 100 karakter.',
            'lokasi.max'        => 'Lokasi fisik maksimal 100 karakter.',
            'keterangan.max'    => 'Keterangan maksimal 500 karakter.',
        ]);

        // Kode rak dikunci permanen dan tidak berubah saat edit
        $rak->update([
            'nama_rak'   => $validated['nama_rak'],
            'lokasi'     => $validated['lokasi'] ?? null,
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()
            ->route('raks.index')
            ->with('success', 'Data rak buku (' . $rak->kode_rak . ') berhasil diperbarui.');
    }

    public function destroy(RakBook $rak)
    {
        if ($rak->exemplars()->exists()) {
            return redirect()
                ->route('raks.index')
                ->with('error', 'Rak buku tidak dapat dihapus karena masih ditempati oleh eksemplar buku.');
        }

        $rak->delete();

        return redirect()
            ->route('raks.index')
            ->with('success', 'Rak buku berhasil dihapus.');
    }
}