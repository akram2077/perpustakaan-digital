<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DetailPengembalian extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'detail_pengembalian';

    protected $fillable = [
        'pengembalian_id',
        'detail_peminjaman_id',
        'exemplar_id',
        'kondisi_kembali',
        'notes',
    ];

    public function pengembalian()
    {
        return $this->belongsTo(Pengembalian::class, 'pengembalian_id');
    }

    public function detailPeminjaman()
    {
        return $this->belongsTo(DetailPeminjaman::class, 'detail_peminjaman_id');
    }

    public function exemplar()
    {
        return $this->belongsTo(ExemplarBook::class, 'exemplar_id');
    }

    public function denda()
    {
        return $this->hasMany(Denda::class, 'detail_pengembalian_id');
    }
}