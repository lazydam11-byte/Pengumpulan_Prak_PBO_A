<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\StatusBuku;
use App\Models\Buku;
use Illuminate\Support\Collection;

final class EloquentBookRepository implements BookRepository
{
    public function semua(?string $bahasa = null): Collection
    {
        $query = Buku::query();

        if ($bahasa !== null && $bahasa !== '') {
            $query->berbahasa($bahasa);
        }

        return $query->orderBy('isbn')->get();
    }

    public function cariByIsbn(string $isbn): ?Buku
    {
        return Buku::query()->where('isbn', $isbn)->first();
    }

    public function simpan(array $data): Buku
    {
        $data['status'] ??= StatusBuku::Tersedia->value;
        return Buku::create($data);
    }

    public function kurangiStok(Buku $buku): void
    {
        $buku->decrement('jumlah_eksemplar');
        $buku->refresh();

        if ($buku->jumlah_eksemplar === 0) {
            $buku->update(['status' => StatusBuku::Dipinjam->value]);
        }
    }
}
