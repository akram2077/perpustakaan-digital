<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $roleId = $request->input('role_id');
        $status = $request->input('status');

        $users = User::with(['role', 'member'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_lengkap', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($roleId, function ($query, $roleId) {
                $query->where('role_id', $roleId);
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->orderBy('role_id', 'asc')
            ->orderBy('nama_lengkap', 'asc')
            ->paginate(10)
            ->withQueryString();

        $roles = Role::orderBy('id')->get();

        return view('users.index', compact('users', 'roles', 'search', 'roleId', 'status'));
    }

    public function create()
    {
        $roles = Role::orderBy('id')->get();

        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'role_id'      => ['required', 'integer', 'exists:roles,id'],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email'        => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->whereNull('deleted_at'),
            ],
            'password'     => ['required', 'string', 'min:6', 'confirmed'],
            'status'       => ['required', Rule::in(['active', 'inactive', 'suspended'])],
        ], [
            'role_id.required'      => 'Role pengguna wajib dipilih.',
            'role_id.exists'        => 'Role yang dipilih tidak valid.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.max'      => 'Nama lengkap maksimal 100 karakter.',
            'email.required'        => 'Alamat email wajib diisi.',
            'email.email'           => 'Format alamat email tidak valid.',
            'email.unique'          => 'Alamat email tersebut sudah terdaftar.',
            'password.required'     => 'Kata sandi wajib diisi.',
            'password.min'          => 'Kata sandi minimal 6 karakter.',
            'password.confirmed'    => 'Konfirmasi kata sandi tidak cocok.',
            'status.required'       => 'Status akun wajib dipilih.',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'role_id'      => $validated['role_id'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'email'        => $validated['email'],
                'password'     => Hash::make($validated['password']),
                'status'       => $validated['status'],
            ]);

            $role = Role::find($validated['role_id']);
            if ($role && $role->name_role === 'anggota') {
                $this->ensureMemberProfile($user);
            }
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $roles = Role::orderBy('id')->get();

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'role_id'      => ['required', 'integer', 'exists:roles,id'],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email'        => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($user->id)->whereNull('deleted_at'),
            ],
            'password'     => ['nullable', 'string', 'min:6', 'confirmed'],
            'status'       => ['required', Rule::in(['active', 'inactive', 'suspended'])],
        ], [
            'role_id.required'      => 'Role pengguna wajib dipilih.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.required'        => 'Alamat email wajib diisi.',
            'email.unique'          => 'Alamat email tersebut sudah digunakan.',
            'password.min'          => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed'    => 'Konfirmasi kata sandi tidak cocok.',
            'status.required'       => 'Status akun wajib dipilih.',
        ]);

        // Cegah admin menonaktifkan atau menurunkan role akunnya sendiri
        if (Auth::id() === $user->id) {
            if ($validated['status'] !== 'active') {
                return back()
                    ->withInput()
                    ->with('error', 'Anda tidak dapat menonaktifkan atau menangguhkan akun Anda sendiri.');
            }

            $newRole = Role::find($validated['role_id']);
            if (!$newRole || $newRole->name_role !== 'admin') {
                return back()
                    ->withInput()
                    ->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri keluar dari Admin.');
            }
        }

        DB::transaction(function () use ($validated, $user) {
            $updateData = [
                'role_id'      => $validated['role_id'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'email'        => $validated['email'],
                'status'       => $validated['status'],
            ];

            if (!empty($validated['password'])) {
                $updateData['password'] = Hash::make($validated['password']);
            }

            $user->update($updateData);

            $role = Role::find($validated['role_id']);
            if ($role && $role->name_role === 'anggota') {
                $this->ensureMemberProfile($user);
            }
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if (Auth::id() === $user->id) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.');
        }

        if ($user->member && $user->member->peminjaman()->where('status', 'aktif')->exists()) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Pengguna ini memiliki profil anggota dengan peminjaman aktif dan tidak dapat dihapus.');
        }

        DB::transaction(function () use ($user) {
            if ($user->member) {
                $user->member->delete();
            }
            $user->delete();
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'Data pengguna berhasil dihapus.');
    }

    /**
     * Membuat profil otomatis di tabel members jika pengguna memiliki role 'anggota'
     */
    private function ensureMemberProfile(User $user): void
    {
        $existingMember = Member::withTrashed()->where('user_id', $user->id)->first();

        if ($existingMember) {
            if ($existingMember->trashed()) {
                $existingMember->restore();
            }
            return;
        }

        $lastId = (Member::withTrashed()->max('id') ?? 0) + 1;
        $cardNumber = 'AGT-' . date('Y') . '-' . str_pad($lastId, 4, '0', STR_PAD_LEFT);

        Member::create([
            'user_id'             => $user->id,
            'no_kartu_anggota'    => $cardNumber,
            'maksimal_peminjaman' => 3,
        ]);
    }
}