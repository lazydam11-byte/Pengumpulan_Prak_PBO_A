<?php

declare(strict_types=1);

namespace Perpustakaan\Model;

use InvalidArgumentException;
use JsonSerializable;
use Stringable;

final class Anggota implements JsonSerializable, Stringable
{
    public const int MAKS_PINJAM = 3;

    private readonly string $nomorAnggota;
    private readonly string $nama;

    public function __construct(string $nomorAnggota, string $nama)
    {
        if (trim($nomorAnggota) === '') {
            throw new InvalidArgumentException('Nomor anggota tidak boleh kosong.');
        }
        if (trim($nama) === '') {
            throw new InvalidArgumentException('Nama anggota tidak boleh kosong.');
        }
        $this->nomorAnggota = $nomorAnggota;
        $this->nama = $nama;
    }

    public function getNomorAnggota(): string
    {
        return $this->nomorAnggota;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    /** @return array<string, string> */
    public function jsonSerialize(): array
    {
        return [
            'nomorAnggota' => $this->nomorAnggota,
            'nama' => $this->nama,
        ];
    }

    public function __toString(): string
    {
        return "{$this->nomorAnggota} - {$this->nama}";
    }
}
