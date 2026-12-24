<?php

declare(strict_types=1);

namespace Perpustakaan\Model;

use InvalidArgumentException;
use JsonSerializable;
use LogicException;
use Stringable;

final class Buku implements JsonSerializable, Stringable
{
    private readonly string $nomorInduk;
    private readonly string $judul;
    private readonly string $penulis;
    private int $jumlahEksemplar;

    /** @var list<array{nomor: int, judul: string}> */
    private array $bab = [];

    public function __construct(
        string $nomorInduk,
        string $judul,
        string $penulis,
        int $jumlahEksemplar,
    ) {
        if (trim($nomorInduk) === '') {
            throw new InvalidArgumentException('Nomor induk tidak boleh kosong.');
        }
        if (trim($judul) === '') {
            throw new InvalidArgumentException('Judul tidak boleh kosong.');
        }
        if (trim($penulis) === '') {
            throw new InvalidArgumentException('Penulis tidak boleh kosong.');
        }
        if ($jumlahEksemplar < 0) {
            throw new InvalidArgumentException("Jumlah eksemplar tidak boleh negatif: {$jumlahEksemplar}");
        }

        $this->nomorInduk = $nomorInduk;
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->jumlahEksemplar = $jumlahEksemplar;
    }

    public function tambahBab(int $nomor, string $judulBab): void
    {
        if ($nomor <= 0) {
            throw new InvalidArgumentException("Nomor bab harus lebih dari 0: {$nomor}");
        }
        if (trim($judulBab) === '') {
            throw new InvalidArgumentException('Judul bab tidak boleh kosong.');
        }
        $this->bab[] = ['nomor' => $nomor, 'judul' => $judulBab];
    }

    /** @return list<array{nomor: int, judul: string}> */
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

    /** @return array<string, mixed> */
    public function jsonSerialize(): array
    {
        return [
            'nomorInduk' => $this->nomorInduk,
            'judul' => $this->judul,
            'penulis' => $this->penulis,
            'jumlahEksemplar' => $this->jumlahEksemplar,
            'bab' => $this->bab,
        ];
    }

    public function __toString(): string
    {
        $jumlahBab = count($this->bab);
        return sprintf(
            '%-32s %-16s [%d eks, %d bab]',
            $this->judul,
            $this->penulis,
            $this->jumlahEksemplar,
            $jumlahBab
        );
    }
}
