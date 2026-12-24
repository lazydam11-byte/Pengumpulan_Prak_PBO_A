<?php

declare(strict_types=1);

namespace Perpustakaan\Repository;

use InvalidArgumentException;
use Perpustakaan\Model\Buku;

/**
 * Implementasi in-memory dari BookRepository untuk latihan dan pengujian.
 */
final class InMemoryBookRepository implements BookRepository
{
    /** @var array<string,Buku> */
    private array $data = [];

    public function simpan(Buku $buku): void
    {
        $this->data[$buku->getNomorInduk()] = $buku;
    }

    public function cariByIsbn(string $isbn): ?Buku
    {
        if (trim($isbn) === '') {
            return null;
        }
        return $this->data[$isbn] ?? null;
    }

    /** @return Buku[] */
    public function cariSemua(): array
    {
        return array_values($this->data);
    }

    public function kurangiStok(Buku $buku): void
    {
        $isbn = $buku->getNomorInduk();
        if (!array_key_exists($isbn, $this->data)) {
            throw new InvalidArgumentException(
                "Buku dengan ISBN/nomor induk {$isbn} tidak ditemukan."
            );
        }
        $this->data[$isbn]->kurangiStok();
    }
}
