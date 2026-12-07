<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'categories';

    protected $fillable = [
        'nama_kategori',
    ];

    public function books()
    {
        return $this->belongsToMany(Book::class, 'book_categories', 'category_id', 'book_id')
                    ->withTimestamps()
                    ->wherePivotNull('deleted_at');
    }

    public function bookCategories()
    {
        return $this->hasMany(BookCategory::class, 'category_id');
    }
}