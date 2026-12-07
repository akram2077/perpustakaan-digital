<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat 3 Role sesuai ENUM('admin','petugas','anggota') pada tabel roles
        $roleAdmin = Role::firstOrCreate(['name_role' => 'admin']);
        $rolePetugas = Role::firstOrCreate(['name_role' => 'petugas']);
        $roleAnggota = Role::firstOrCreate(['name_role' => 'anggota']);

        // 2. Buat Akun Admin
        User::firstOrCreate(
            ['email' => 'admin@perpus.test'],
            [
                'role_id' => $roleAdmin->id,
                'nama_lengkap' => 'Administrator Utama',
                'password' => Hash::make('password'),
                'status' => 'active',
            ]
        );

        // 3. Buat Akun Petugas
        User::firstOrCreate(
            ['email' => 'petugas@perpus.test'],
            [
                'role_id' => $rolePetugas->id,
                'nama_lengkap' => 'Petugas Perpustakaan',
                'password' => Hash::make('password'),
                'status' => 'active',
            ]
        );

        // 4. Buat Akun Anggota beserta profil di tabel members
        $userAnggota = User::firstOrCreate(
            ['email' => 'anggota@perpus.test'],
            [
                'role_id' => $roleAnggota->id,
                'nama_lengkap' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'status' => 'active',
            ]
        );

        Member::firstOrCreate(
            ['user_id' => $userAnggota->id],
            [
                'no_kartu_anggota' => 'AGT-2026-0001',
                'no_telepon' => '081234567890',
                'alamat' => 'Jl. Pendidikan No. 10, Metro',
                'maksimal_peminjaman' => 3,
            ]
        );
    }
}