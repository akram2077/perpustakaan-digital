<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $table = 'users';

    protected $fillable = [
        'role_id',
        'nama_lengkap',
        'email',
        'password',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function member()
    {
        return $this->hasOne(Member::class, 'user_id');
    }

    public function peminjamanDilayani()
    {
        return $this->hasMany(Peminjaman::class, 'petugas_id');
    }

    public function pengembalianDiterima()
    {
        return $this->hasMany(Pengembalian::class, 'user_id');
    }

   public function isAnggota(): bool
{
    $roleData = $this->role;

    if (!$roleData) {
        return false;
    }

    if (is_string($roleData)) {
        return strtolower(trim($roleData)) === 'anggota';
    }

    // Gabungkan seluruh isi kolom pada tabel roles agar pasti terbaca apa pun nama kolomnya
    $allValues = strtolower(implode(' ', array_map('strval', $roleData->getAttributes())));

    return str_contains($allValues, 'anggota');
}
}