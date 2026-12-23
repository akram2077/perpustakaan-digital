<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PetugasController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $petugas = User::with('role')
            ->whereHas('role', function ($q) {
                $q->where('name_role', 'petugas');
            })
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_lengkap', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama_lengkap')
            ->paginate(10)
            ->withQueryString();

        return view('petugas.index', compact('petugas', 'search'));
    }

    public function create()
    {
        $rolePetugas = Role::firstOrCreate(['name_role' => 'petugas']);

        return view('petugas.create', compact('rolePetugas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email'        => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->whereNull('deleted_at'),
            ],
            'status'       => ['required', Rule::in(['active', 'inactive', 'suspended'])],
            'password'     => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.required'        => 'Alamat email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'email.unique'          => 'Email tersebut sudah terdaftar.',
            'status.required'       => 'Status akun wajib dipilih.',
            'status.in'             => 'Status akun tidak valid.',
            'password.required'     => 'Kata sandi wajib diisi.',
            'password.min'          => 'Kata sandi minimal 6 karakter.',
            'password.confirmed'    => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $rolePetugas = Role::firstOrCreate(['name_role' => 'petugas']);

        User::create([
            'nama_lengkap' => $validated['nama_lengkap'],
            'email'        => $validated['email'],
            'role_id'      => $rolePetugas->id,
            'status'       => $validated['status'],
            'password'     => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('petugas.index')
            ->with('success', 'Akun petugas baru berhasil ditambahkan.');
    }

    public function edit(User $petugas)
    {
        $petugas->load('role');

        if (($petugas->role->name_role ?? '') !== 'petugas') {
            return redirect()
                ->route('petugas.index')
                ->with('error', 'Data yang dipilih bukan akun petugas.');
        }

        return view('petugas.edit', compact('petugas'));
    }

    public function update(Request $request, User $petugas)
    {
        $petugas->load('role');

        if (($petugas->role->name_role ?? '') === 'admin') {
            return redirect()
                ->route('petugas.index')
                ->with('error', 'Akun Admin dilindungi dan tidak dapat diubah melalui menu petugas.');
        }

        if (($petugas->role->name_role ?? '') !== 'petugas') {
            return redirect()
                ->route('petugas.index')
                ->with('error', 'Data yang dipilih bukan akun petugas.');
        }

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email'        => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($petugas->id)->whereNull('deleted_at'),
            ],
            'status'       => ['required', Rule::in(['active', 'inactive', 'suspended'])],
            'password'     => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.required'        => 'Alamat email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'email.unique'          => 'Email tersebut sudah terdaftar.',
            'status.required'       => 'Status akun wajib dipilih.',
            'status.in'             => 'Status akun tidak valid.',
            'password.min'          => 'Kata sandi minimal 6 karakter.',
            'password.confirmed'    => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $data = [
            'nama_lengkap' => $validated['nama_lengkap'],
            'email'        => $validated['email'],
            'status'       => $validated['status'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $petugas->update($data);

        return redirect()
            ->route('petugas.index')
            ->with('success', 'Data akun petugas berhasil diperbarui.');
    }

    public function destroy(User $petugas)
    {
        $petugas->load('role');

        if (($petugas->role->name_role ?? '') === 'admin') {
            return redirect()
                ->route('petugas.index')
                ->with('error', 'Akun Admin dilindungi dan tidak dapat dihapus.');
        }

        if (($petugas->role->name_role ?? '') !== 'petugas') {
            return redirect()
                ->route('petugas.index')
                ->with('error', 'Data yang dipilih bukan akun petugas.');
        }

        if ($petugas->id === Auth::id()) {
            return redirect()
                ->route('petugas.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $petugas->delete();

        return redirect()
            ->route('petugas.index')
            ->with('success', 'Akun petugas berhasil dihapus.');
    }
}