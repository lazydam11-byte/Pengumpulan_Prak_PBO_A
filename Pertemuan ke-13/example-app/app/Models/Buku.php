<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\StatusBuku;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';

    protected $fillable = [
        'isbn',
        'judul',
        'penulis',
        'tahun',
        'jumlah_eksemplar',
        'bahasa',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'jumlah_eksemplar' => 'integer',
            'status' => StatusBuku::class,
        ];
    }

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function scopeBerbahasa(Builder $query, string $bahasa): Builder
    {
        return $query->where('bahasa', $bahasa);
    }

    public function tersedia(): bool
    {
        return $this->status === StatusBuku::Tersedia && $this->jumlah_eksemplar > 0;
    }
}
