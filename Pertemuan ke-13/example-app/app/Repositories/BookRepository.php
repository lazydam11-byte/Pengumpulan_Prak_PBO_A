<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Buku;
use Illuminate\Support\Collection;

interface BookRepository
{
    /** @return Collection<int, Buku> */
    public function semua(?string $bahasa = null): Collection;

    public function cariByIsbn(string $isbn): ?Buku;

    /** @param array<string, mixed> $data */
    public function simpan(array $data): Buku;

    public function kurangiStok(Buku $buku): void;
}
