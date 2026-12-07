<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BerkasDigital extends Model
{
    use HasFactory;

    protected $table = 'berkas_digital';

    const UPDATED_AT = null;

    protected $fillable = [
        'book_id',
        'file_format',
        'file_size',
        'lokasi_berkas',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }
}