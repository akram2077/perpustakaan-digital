<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExemplarBook extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'exemplar_book';

    protected $fillable = [
        'book_id',
        'rak_id',
        'copy_code',
        'status',
        'book_condition',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    public function rak()
    {
        return $this->belongsTo(RakBook::class, 'rak_id');
    }

    public function detailPeminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class, 'exemplar_id');
    }

    public function detailPengembalian()
    {
        return $this->hasMany(DetailPengembalian::class, 'exemplar_id');
    }

    public static function getNextStartNumber(string $prefix = 'EKS'): int
{
    $table = (new static())->getTable();
    $columns = \Illuminate\Support\Facades\Schema::getColumnListing($table);

    $kodeColumn = collect(['copy_code', 'kode_exemplar', 'kode_eksemplar', 'kode'])
        ->first(fn ($col) => in_array($col, $columns, true)) ?? 'kode_exemplar';

    $codes = \Illuminate\Support\Facades\DB::table($table)
        ->where($kodeColumn, 'like', $prefix . '-%')
        ->pluck($kodeColumn);

    $maxNumber = 0;
    foreach ($codes as $code) {
        if (preg_match('/-(\d+)$/', (string) $code, $matches)) {
            $num = (int) $matches[1];
            if ($num > $maxNumber) {
                $maxNumber = $num;
            }
        }
    }

    return $maxNumber + 1;
}
}