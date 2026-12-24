<?php

declare(strict_types=1);

namespace Perpustakaan\Model;

use InvalidArgumentException;

final class Anggota
{
    public const int MAKS_PINJAM = 3;

    public function __construct(
        private readonly string $nomorAnggota,
        private readonly string $nama,
    ) {
        if (trim($this->nomorAnggota) === '') {
            throw new InvalidArgumentException('Nomor anggota tidak boleh kosong.');
        }
        if (trim($this->nama) === '') {
            throw new InvalidArgumentException('Nama anggota tidak boleh kosong.');
        }
    }

    public function getNomorAnggota(): string
    {
        return $this->nomorAnggota;
    }
    public function getNama(): string
    {
        return $this->nama;
    }

    public function __toString(): string
    {
        return "{$this->nomorAnggota} - {$this->nama}";
    }
}
