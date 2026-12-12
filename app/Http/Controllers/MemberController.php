<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $members = Member::with('user')
            ->withCount([
                'peminjaman',
                'peminjaman as peminjaman_aktif_count' => function ($query) {
                    $query->where('status', 'aktif');
                },
            ])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('no_kartu_anggota', 'like', "%{$search}%")
                      ->orWhere('no_telepon', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($qu) use ($search) {
                          $qu->where('nama_lengkap', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            })
            ->when($status, function ($query, $status) {
                $query->whereHas('user', function ($qu) use ($status) {
                    $qu->where('status', $status);
                });
            })
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('members.index', compact('members', 'search', 'status'));
    }

    public function create()
    {
        $suggestedCardNumber = $this->generateNextCardNumber();

        return view('members.create', compact('suggestedCardNumber'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'        => ['required', 'string', 'max:100'],
            'email'               => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->whereNull('deleted_at'),
            ],
            'password'            => ['required', 'string', 'min:6', 'confirmed'],
            'status'              => ['required', Rule::in(['active', 'inactive', 'suspended'])],
            'no_telepon'          => ['nullable', 'string', 'max:20'],
            'alamat'              => ['nullable', 'string'],
            'maksimal_peminjaman' => ['required', 'integer', 'min:1', 'max:20'],
        ], [
            'nama_lengkap.required'        => 'Nama lengkap anggota wajib diisi.',
            'nama_lengkap.max'             => 'Nama lengkap maksimal 100 karakter.',
            'email.required'               => 'Alamat email wajib diisi.',
            'email.email'                  => 'Format alamat email tidak valid.',
            'email.unique'                 => 'Alamat email tersebut sudah terdaftar.',
            'password.required'            => 'Kata sandi wajib diisi.',
            'password.min'                 => 'Kata sandi minimal 6 karakter.',
            'password.confirmed'           => 'Konfirmasi kata sandi tidak cocok.',
            'status.required'              => 'Status akun wajib dipilih.',
            'no_telepon.max'               => 'Nomor telepon maksimal 20 karakter.',
            'maksimal_peminjaman.required' => 'Batas maksimal peminjaman wajib diisi.',
            'maksimal_peminjaman.min'      => 'Batas maksimal peminjaman minimal 1 buku.',
        ]);

        $roleAnggota = Role::firstOrCreate(['name_role' => 'anggota']);
        $generatedCardNumber = null;

        DB::transaction(function () use ($validated, $roleAnggota, &$generatedCardNumber) {
            $generatedCardNumber = $this->generateNextCardNumber();

            $user = User::create([
                'role_id'      => $roleAnggota->id,
                'nama_lengkap' => $validated['nama_lengkap'],
                'email'        => $validated['email'],
                'password'     => Hash::make($validated['password']),
                'status'       => $validated['status'],
            ]);

            Member::create([
                'user_id'             => $user->id,
                'no_kartu_anggota'    => $generatedCardNumber,
                'no_telepon'          => $validated['no_telepon'] ?? null,
                'alamat'              => $validated['alamat'] ?? null,
                'maksimal_peminjaman' => $validated['maksimal_peminjaman'],
            ]);
        });

        return redirect()
            ->route('members.index')
            ->with('success', 'Data anggota baru berhasil dibuat dengan nomor kartu ' . $generatedCardNumber . '.');
    }

    public function show(Member $member)
    {
        $member->load([
            'user',
            'peminjaman' => function ($query) {
                $query->with(['detailPeminjaman.exemplar.book', 'pengembalian'])
                      ->orderByDesc('tanggal_pinjam');
            },
        ]);

        return view('members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        $member->load('user');

        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $userId = $member->user_id;

        $validated = $request->validate([
            'nama_lengkap'        => ['required', 'string', 'max:100'],
            'email'               => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($userId)->whereNull('deleted_at'),
            ],
            'password'            => ['nullable', 'string', 'min:6', 'confirmed'],
            'status'              => ['required', Rule::in(['active', 'inactive', 'suspended'])],
            'no_telepon'          => ['nullable', 'string', 'max:20'],
            'alamat'              => ['nullable', 'string'],
            'maksimal_peminjaman' => ['required', 'integer', 'min:1', 'max:20'],
        ], [
            'nama_lengkap.required'        => 'Nama lengkap anggota wajib diisi.',
            'email.required'               => 'Alamat email wajib diisi.',
            'email.unique'                 => 'Alamat email tersebut sudah digunakan.',
            'password.min'                 => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed'           => 'Konfirmasi kata sandi tidak cocok.',
            'maksimal_peminjaman.required' => 'Batas maksimal peminjaman wajib diisi.',
        ]);

        DB::transaction(function () use ($validated, $member) {
            $userData = [
                'nama_lengkap' => $validated['nama_lengkap'],
                'email'        => $validated['email'],
                'status'       => $validated['status'],
            ];

            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            if ($member->user) {
                $member->user->update($userData);
            }

            // no_kartu_anggota dikunci permanen dan tidak ikut diperbarui
            $member->update([
                'no_telepon'          => $validated['no_telepon'] ?? null,
                'alamat'              => $validated['alamat'] ?? null,
                'maksimal_peminjaman' => $validated['maksimal_peminjaman'],
            ]);
        });

        return redirect()
            ->route('members.index')
            ->with('success', 'Data anggota (' . $member->no_kartu_anggota . ') berhasil diperbarui.');
    }

    public function destroy(Member $member)
    {
        $masihMeminjam = $member->peminjaman()->where('status', 'aktif')->exists();

        if ($masihMeminjam) {
            return redirect()
                ->route('members.index')
                ->with('error', 'Anggota tidak dapat dihapus karena masih memiliki peminjaman aktif.');
        }

        DB::transaction(function () use ($member) {
            $user = $member->user;
            $member->delete();

            if ($user) {
                $user->delete();
            }
        });

        return redirect()
            ->route('members.index')
            ->with('success', 'Data anggota dan akun login terkait berhasil dihapus.');
    }

    /**
     * Menghasilkan nomor kartu anggota otomatis berikutnya (Format: AGT-YYYY-XXXX)
     * dengan menghitung nomor urut tertinggi termasuk data di trash agar anti-bentrok.
     */
    private function generateNextCardNumber(): string
    {
        $prefix = 'AGT-' . date('Y') . '-';

        $codes = Member::withTrashed()
            ->where('no_kartu_anggota', 'like', $prefix . '%')
            ->pluck('no_kartu_anggota');

        $maxNumber = 0;
        foreach ($codes as $code) {
            if (preg_match('/-(\d+)$/', (string) $code, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxNumber) {
                    $maxNumber = $num;
                }
            }
        }

        return $prefix . str_pad((string) ($maxNumber + 1), 4, '0', STR_PAD_LEFT);
    }
}