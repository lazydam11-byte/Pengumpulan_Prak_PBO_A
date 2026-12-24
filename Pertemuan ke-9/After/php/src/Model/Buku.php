<?php

declare(strict_types=1);

namespace Perpustakaan\Model;

use InvalidArgumentException;
use LogicException;

final class Bab
{
    public function __construct(
        public readonly int $nomor,
        public readonly string $judul,
    ) {}

    public function __toString(): string
    {
        return "Bab {$this->nomor}: {$this->judul}";
    }
}

final class Buku
{
    /** @var Bab[] */
    private array $bab = [];

    public function __construct(
        private readonly string $nomorInduk,
        private readonly string $judul,
        private readonly string $penulis,
        private int $jumlahEksemplar,
    ) {
        if ($this->jumlahEksemplar < 0) {
            throw new InvalidArgumentException(
                "Jumlah eksemplar tidak boleh negatif: {$this->jumlahEksemplar}"
            );
        }
    }

    public function tambahBab(int $nomor, string $judulBab): void
    {
        if ($nomor <= 0) {
            throw new InvalidArgumentException("Nomor bab harus lebih dari 0: {$nomor}");
        }
        if (trim($judulBab) === '') {
            throw new InvalidArgumentException('Judul bab tidak boleh kosong.');
        }
        $this->bab[] = new Bab($nomor, $judulBab);
    }

    /** @return Bab[] */
    public function getBab(): array
    {
        return $this->bab;
    }

    public function tersedia(): bool
    {
        return $this->jumlahEksemplar > 0;
    }

    public function kurangiStok(): void
    {
        if ($this->jumlahEksemplar <= 0) {
            throw new LogicException("Stok buku sudah habis: {$this->judul}");
        }
        $this->jumlahEksemplar--;
    }

    public function tambahStok(): void
    {
        $this->jumlahEksemplar++;
    }

    public function getNomorInduk(): string
    {
        return $this->nomorInduk;
    }
    public function getJudul(): string
    {
        return $this->judul;
    }
    public function getPenulis(): string
    {
        return $this->penulis;
    }
    public function getJumlahEksemplar(): int
    {
        return $this->jumlahEksemplar;
    }

    public function __toString(): string
    {
        return sprintf(
            '%-32s %-16s [%d eks, %d bab]',
            $this->judul,
            $this->penulis,
            $this->jumlahEksemplar,
            count($this->bab)
        );
    }
}
