<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DetailPeminjaman extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'detail_peminjaman';

    protected $fillable = [
        'peminjaman_id',
        'exemplar_id',
        'status',
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }

    public function exemplar()
    {
        return $this->belongsTo(ExemplarBook::class, 'exemplar_id');
    }

    public function detailPengembalian()
    {
        return $this->hasOne(DetailPengembalian::class, 'detail_peminjaman_id');
    }
}