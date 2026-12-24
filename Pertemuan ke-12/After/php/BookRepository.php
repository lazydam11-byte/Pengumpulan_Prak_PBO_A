<?php

declare(strict_types=1);

namespace Perpustakaan\Repository;

use Perpustakaan\Model\Buku;

/**
 * Sesi 12 — Repository Pattern.
 * Kontrak minimal penyimpanan Buku yang dibutuhkan LibraryService (ISP).
 */
interface BookRepository
{
    public function simpan(Buku $buku): void;

    public function cariByIsbn(string $isbn): ?Buku;

    /** @return Buku[] */
    public function cariSemua(): array;

    public function kurangiStok(Buku $buku): void;
}
