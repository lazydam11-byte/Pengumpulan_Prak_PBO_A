<?php

declare(strict_types=1);

namespace Perpustakaan\Exception;

final class BukuSedangDipinjamException extends PerpustakaanException
{
    public function __construct(
        private readonly string $isbn,
        private readonly string $judul,
    ) {
        parent::__construct("Buku '{$this->judul}' (ISBN {$this->isbn}) sedang dipinjam (stok habis).");
    }

    public function getIsbn(): string
    {
        return $this->isbn;
    }

    public function getJudul(): string
    {
        return $this->judul;
    }
}
