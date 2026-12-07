<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Denda extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'denda';

    protected $fillable = [
        'detail_pengembalian_id',
        'jenis_denda',
        'jumlah_denda',
        'jumlah_dibayar',
        'status_pembayaran',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_denda'   => 'decimal:2',
            'jumlah_dibayar' => 'decimal:2',
        ];
    }

    public function detailPengembalian()
    {
        return $this->belongsTo(DetailPengembalian::class, 'detail_pengembalian_id');
    }
}