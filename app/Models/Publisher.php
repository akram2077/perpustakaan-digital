<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Publisher extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'publisher';

    protected $fillable = [
        'nama_penerbit',
    ];

    public function books()
    {
        return $this->hasMany(Book::class, 'publisher_id');
    }
}