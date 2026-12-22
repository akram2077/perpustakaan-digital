<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class RakBook extends Model
{
    use SoftDeletes; // hapus baris ini (dan import SoftDeletes di atas) jika tabel rak_book tidak memakai soft delete

    protected $table = 'rak_book';

    protected $fillable = [
        'kode_rak',
        'nama_rak',
        'lokasi',
        'keterangan',
    ];

    /**
     * Relasi ke eksemplar buku yang berada di rak ini.
     */
    public function exemplars(): HasMany
    {
        return $this->hasMany(ExemplarBook::class, 'rak_id');
    }

    /**
     * Generate kode rak otomatis dengan format RAK-[3 INISIAL]-[2 DIGIT URUTAN]
     * Contoh: "Komik" -> RAK-KOM-01, "Novel" -> RAK-NOV-01
     */
    public static function generateKodeRak(string $namaRak): string
    {
        $bersih = strtoupper(preg_replace('/[^A-Za-z]/', '', $namaRak));
        $inisial = str_pad(substr($bersih ?: 'RAK', 0, 3), 3, 'X');
        $prefix = 'RAK-' . $inisial . '-';

        $query = static::query();
        if (method_exists(static::class, 'withTrashed')) {
            $query->withTrashed();
        }

        $lastRak = $query->where('kode_rak', 'like', $prefix . '%')
            ->orderByDesc('kode_rak')
            ->first();

        $nextNumber = 1;
        if ($lastRak && preg_match('/(\d+)$/', $lastRak->kode_rak, $matches)) {
            $nextNumber = (int) $matches[1] + 1;
        }

        return $prefix . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);
    }
}