<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengembalian extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pengembalian';

    protected $fillable = [
        'kode_pengembalian',
        'peminjaman_id',
        'user_id',
        'waktu_kembali',
        'terlambat_hari',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_kembali'  => 'datetime',
            'terlambat_hari' => 'integer',
        ];
    }

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detailPengembalian()
    {
        return $this->hasMany(DetailPengembalian::class, 'pengembalian_id');
    }
}