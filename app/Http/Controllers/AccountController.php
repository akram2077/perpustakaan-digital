<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function profile()
    {
        $user = Auth::user()->load('role');

        return view('account.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email'        => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($user->id)->whereNull('deleted_at'),
            ],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.required'        => 'Alamat email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'email.unique'          => 'Alamat email sudah digunakan akun lain.',
        ]);

        $user->update($validated);

        return back()->with('success', 'Profil akun berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required'         => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.required'                 => 'Kata sandi baru wajib diisi.',
            'password.min'                      => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed'                => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Kata sandi berhasil diubah.');
    }

    public function index(Request $request)
    {
        $search = $request->input('search');
        $roleFilter = $request->input('role');

        $users = User::with('role')
            ->whereHas('role', function ($q) {
                $q->whereIn('name_role', ['admin', 'petugas']);
            })
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_lengkap', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($roleFilter, function ($query, $roleFilter) {
                $query->whereHas('role', function ($q) use ($roleFilter) {
                    $q->where('name_role', $roleFilter);
                });
            })
            ->orderBy('role_id')
            ->orderBy('nama_lengkap')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users', 'search', 'roleFilter'));
    }

    public function create()
    {
        // Hanya akun petugas yang boleh ditambahkan melalui UI
        $rolePetugas = Role::firstOrCreate(['name_role' => 'petugas']);

        return view('users.create', compact('rolePetugas'));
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
            'email.unique'          => 'Email tersebut sudah terdaftar.',
            'password.required'     => 'Kata sandi wajib diisi.',
            'password.min'          => 'Kata sandi minimal 6 karakter.',
            'password.confirmed'    => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        // Paksa role selalu petugas (penambahan admin hanya lewat seeder)
        $rolePetugas = Role::firstOrCreate(['name_role' => 'petugas']);

        User::create([
            'nama_lengkap' => $validated['nama_lengkap'],
            'email'        => $validated['email'],
            'role_id'      => $rolePetugas->id,
            'status'       => $validated['status'],
            'password'     => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun petugas baru berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $user->load('role');

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $user->load('role');
        $isAdmin = ($user->role->name_role ?? '') === 'admin';

        $rules = [
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email'        => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($user->id)->whereNull('deleted_at'),
            ],
            'password'     => ['nullable', 'string', 'min:6', 'confirmed'],
        ];

        // Akun admin tidak boleh di-suspend atau dinonaktifkan
        if (!$isAdmin) {
            $rules['status'] = ['required', Rule::in(['active', 'inactive', 'suspended'])];
        }

        $validated = $request->validate($rules);

        // role_id tidak pernah diubah dari form (cegah promosi ke admin lewat Inspect Element)
        $data = [
            'nama_lengkap' => $validated['nama_lengkap'],
            'email'        => $validated['email'],
            'status'       => $isAdmin ? 'active' : $validated['status'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Data akun berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $user->load('role');

        // Blokir penghapusan untuk seluruh akun admin
        if (($user->role->name_role ?? '') === 'admin') {
            return redirect()
                ->route('users.index')
                ->with('error', 'Akun Admin dilindungi dan tidak dapat dihapus.');
        }

        if ($user->id === Auth::id()) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun petugas berhasil dihapus.');
    }
}