<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Author extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'authors';

    protected $fillable = [
        'nama_penulis',
    ];

    public function books()
    {
        return $this->belongsToMany(Book::class, 'book_authors', 'author_id', 'book_id')
                    ->withTimestamps()
                    ->wherePivotNull('deleted_at');
    }

    public function bookAuthors()
    {
        return $this->hasMany(BookAuthor::class, 'author_id');
    }
}