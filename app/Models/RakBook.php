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

  public static function generateNextCode(): string
{
    $table = (new static())->getTable();

    $codes = \Illuminate\Support\Facades\DB::table($table)
        ->where('kode_rak', 'like', 'RAK-A%')
        ->pluck('kode_rak');

    $maxNumber = 0;
    foreach ($codes as $code) {
        if (preg_match('/^RAK-A(\d+)$/i', (string) $code, $matches)) {
            $num = (int) $matches[1];
            if ($num > $maxNumber) {
                $maxNumber = $num;
            }
        }
    }

    $nextNumber = $maxNumber + 1;

    return 'RAK-A' . str_pad((string) $nextNumber, 2, '0', STR_PAD_LEFT);
}
}