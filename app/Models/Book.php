<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'books';

    protected $fillable = [
        'publisher_id',
        'title',
        'isbn',
        'publication_year',
        'description',
        'jumlah_halaman',
        'cover_image',
        'bahasa',
        'edisi',
        'total_stok',
        'stok_tersedia',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_halaman' => 'integer',
            'total_stok'     => 'integer',
            'stok_tersedia'  => 'integer',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function publisher()
    {
        return $this->belongsTo(Publisher::class, 'publisher_id');
    }

    public function authors()
    {
        return $this->belongsToMany(Author::class, 'book_authors', 'book_id', 'author_id')
            ->withTimestamps()
            ->wherePivotNull('deleted_at');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'book_categories', 'book_id', 'category_id')
            ->withTimestamps()
            ->wherePivotNull('deleted_at');
    }

    public function berkasDigital()
    {
        return $this->hasMany(BerkasDigital::class, 'book_id');
    }

    public function exemplars()
    {
        return $this->hasMany(ExemplarBook::class, 'book_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    public function getStokTersediaAttribute($value): int
    {
        if (array_key_exists('available_exemplars_count', $this->attributes)) {
            return (int) $this->attributes['available_exemplars_count'];
        }

        if ($this->relationLoaded('exemplars')) {
            return $this->exemplars->whereIn('status', ['available', 'tersedia'])->count();
        }

        return $this->exemplars()->whereIn('status', ['available', 'tersedia'])->count();
    }

    public function getTotalStokAttribute($value): int
    {
        if (array_key_exists('exemplars_count', $this->attributes)) {
            return (int) $this->attributes['exemplars_count'];
        }

        if ($this->relationLoaded('exemplars')) {
            return $this->exemplars->count();
        }

        return $this->exemplars()->count();
    }
}