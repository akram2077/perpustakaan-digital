<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RakBook extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'rak_book';

    protected $fillable = [
        'kode_rak',
        'nama_rak',
        'lokasi',
        'keterangan',
    ];

    public function exemplars()
    {
        return $this->hasMany(ExemplarBook::class, 'rak_id');
    }
}