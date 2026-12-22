<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'members';

    protected $fillable = [
        'user_id',
        'no_kartu_anggota',
        'no_telepon',
        'alamat',
        'maksimal_peminjaman',
    ];

    protected function casts(): array
    {
        return [
            'maksimal_peminjaman' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'member_id');
    }

    public static function generateNoKartu(): string
{
    $year = now()->format('Y');
    $prefix = "AGT-{$year}-";

    $query = static::query();
    if (method_exists(static::class, 'withTrashed')) {
        $query->withTrashed();
    }

    $lastMember = $query->where('no_kartu_anggota', 'like', $prefix . '%')
        ->orderByDesc('no_kartu_anggota')
        ->first();

    $nextNumber = 1;
    if ($lastMember && preg_match('/(\d+)$/', $lastMember->no_kartu_anggota, $matches)) {
        $nextNumber = (int) $matches[1] + 1;
    }

    return $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
}
}