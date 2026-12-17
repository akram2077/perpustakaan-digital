<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class ExemplarBook extends Model
{
    use SoftDeletes;

    protected $table = 'exemplar_book';

    protected $fillable = [
        'book_id',
        'rak_id',
        'copy_code',
        'book_condition',
        'status',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    public function rak()
    {
        return $this->belongsTo(RakBook::class, 'rak_id');
    }

    /**
     * Menghasilkan pratinjau kode eksemplar berikutnya untuk ditampilkan di form (readonly).
     */
    public static function generatePreviewCode(Book $book): string
    {
        return static::generateCodesForBook($book, 1)[0];
    }

    /**
     * Menghasilkan daftar kode eksemplar otomatis (Format: AAA-123-001)
     */
    public static function generateCodesForBook(Book $book, int $count = 1): array
    {
        $table = (new static())->getTable();

        // 1. Cek apakah buku ini sudah pernah memiliki eksemplar agar prefix & 3 digit tengahnya konsisten
        $existingCodes = DB::table($table)
            ->where('book_id', $book->id)
            ->pluck('copy_code');

        $basePrefix = null;
        $maxSeq = 0;

        foreach ($existingCodes as $code) {
            if (preg_match('/^([A-Z]{3}-\d{3})-(\d+)$/i', (string) $code, $matches)) {
                if ($basePrefix === null) {
                    $basePrefix = strtoupper($matches[1]);
                }
                $seq = (int) $matches[2];
                if ($seq > $maxSeq) {
                    $maxSeq = $seq;
                }
            }
        }

        // 2. Jika belum ada eksemplar sebelumnya, bentuk [3 Inisial Judul]-[3 Digit ISBN / Acak 1-9]
        if ($basePrefix === null) {
            $initials = static::extractBookInitials($book->title);
            $middleDigits = static::extractMiddleDigits($book->isbn);
            $basePrefix = $initials . '-' . $middleDigits;

            // Pastikan juga jika ada kode dengan prefix serupa di database, urutan tetap melanjutkan yang tertinggi
            $samePrefixCodes = DB::table($table)
                ->where('copy_code', 'like', $basePrefix . '-%')
                ->pluck('copy_code');

            foreach ($samePrefixCodes as $code) {
                if (preg_match('/-(\d+)$/', (string) $code, $m)) {
                    $seq = (int) $m[1];
                    if ($seq > $maxSeq) {
                        $maxSeq = $seq;
                    }
                }
            }
        }

        // 3. Susun 3 digit nomor urut terakhir (001, 002, dst.)
        $generated = [];
        for ($i = 1; $i <= $count; $i++) {
            $nextNumber = $maxSeq + $i;
            $generated[] = $basePrefix . '-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
        }

        return $generated;
    }

    /**
     * Mengambil 3 huruf inisial dari judul buku (Contoh: "Kancil dan Buaya" -> "KDB")
     */
    private static function extractBookInitials(?string $title): string
    {
        $clean = preg_replace('/[^a-zA-Z0-9\s]/', '', (string) $title);
        $words = preg_split('/\s+/', trim($clean), -1, PREG_SPLIT_NO_EMPTY);

        if (count($words) >= 3) {
            $initials = substr($words[0], 0, 1) . substr($words[1], 0, 1) . substr($words[2], 0, 1);
        } elseif (count($words) === 2) {
            $initials = substr($words[0], 0, 1) . substr($words[1], 0, 2);
        } elseif (count($words) === 1) {
            $initials = substr($words[0], 0, 3);
        } else {
            $initials = 'BKU';
        }

        return strtoupper(str_pad($initials, 3, 'X'));
    }

    /**
     * Mengambil 3 digit angka dari ISBN, atau 3 angka acak 1-9 jika buku tidak memiliki ISBN
     */
    private static function extractMiddleDigits(?string $isbn): string
    {
        $digitsOnly = preg_replace('/\D/', '', (string) $isbn);

        if (strlen($digitsOnly) >= 3) {
            return substr($digitsOnly, 0, 3);
        }

        return random_int(1, 9) . random_int(1, 9) . random_int(1, 9);
    }
}