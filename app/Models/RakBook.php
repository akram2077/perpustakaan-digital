<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class RakBook extends Model
{
    use SoftDeletes;

    protected $table = 'rak_book';

    protected $fillable = [
        'kode_rak',
        'nama_rak',
        'lokasi',
        'keterangan',
    ];

    protected static function booted(): void
    {
        // Hanya generate kode otomatis saat membuat data baru, bukan saat update
        static::creating(function (RakBook $rak) {
            if (empty($rak->kode_rak)) {
                $rak->kode_rak = static::generateNextCode($rak->nama_rak);
            }
        });
    }

    public function exemplars()
    {
        return $this->hasMany(ExemplarBook::class, 'rak_id');
    }

    /**
     * Menghasilkan kode rak otomatis berdasarkan huruf inisial nama rak (Contoh: "Novel" -> "RAK-N01")
     */
    public static function generateNextCode(?string $namaRak = null): string
    {
        $table = (new static())->getTable();

        // Hilangkan awalan kata "Rak " jika pengguna menulis "Rak Novel", lalu ambil huruf pertama
        $cleanName = preg_replace('/^rak\s+/i', '', trim((string) $namaRak));
        $cleanAlpha = preg_replace('/[^a-zA-Z]/', '', $cleanName);
        $initial = !empty($cleanAlpha) ? strtoupper(substr($cleanAlpha, 0, 1)) : 'A';

        $prefix = 'RAK-' . $initial;

        // Ambil semua kode dengan inisial yang sama (termasuk soft-deleted agar anti-bentrok)
        $codes = DB::table($table)
            ->where('kode_rak', 'like', $prefix . '%')
            ->pluck('kode_rak');

        $maxNumber = 0;
        foreach ($codes as $code) {
            if (preg_match('/^' . preg_quote($prefix, '/') . '(\d+)$/i', (string) $code, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxNumber) {
                    $maxNumber = $num;
                }
            }
        }

        return $prefix . str_pad((string) ($maxNumber + 1), 2, '0', STR_PAD_LEFT);
    }
}