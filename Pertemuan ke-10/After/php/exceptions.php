<?php

declare(strict_types=1);

/**
 * Sesi 10 — hierarki exception domain (PHP).
 *
 * PHP tidak mengenal checked exception; seluruh exception setara dengan
 * unchecked di Java. Karena itu anotasi @throws pada PHPDoc menjadi jauh
 * lebih penting: pembaca kode tidak dibantu kompilator.
 */

abstract class PerpustakaanException extends RuntimeException {}

final class BukuTidakDitemukanException extends PerpustakaanException
{
    /**
     * TODO 1: gunakan constructor property promotion agar $isbn tersimpan
     *         sebagai properti readonly, lalu panggil parent::__construct()
     *         dengan pesan yang menyebut ISBN-nya.
     */
    public function __construct(
        private readonly string $isbn,
    ) {
        parent::__construct("Buku dengan ISBN {$this->isbn} tidak ditemukan.");
    }

    // TODO 2: sediakan getter getIsbn().
    public function getIsbn(): string
    {
        return $this->isbn;
    }
}

final class AnggotaTidakDitemukanException extends PerpustakaanException
{
    // TODO 3: lengkapi mengikuti pola di atas. Membawa $idAnggota.
    public function __construct(
        private readonly string $idAnggota,
    ) {
        parent::__construct("Anggota dengan ID {$this->idAnggota} tidak ditemukan.");
    }

    public function getIdAnggota(): string
    {
        return $this->idAnggota;
    }
}

final class BukuSedangDipinjamException extends PerpustakaanException
{
    // TODO 4: membawa $isbn DAN $judul.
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

final class BatasPinjamTerlampauiException extends PerpustakaanException
{
    // TODO 5: membawa $idAnggota dan $batas.
    public function __construct(
        private readonly string $idAnggota,
        private readonly int $batas,
    ) {
        parent::__construct("Anggota {$this->idAnggota} telah mencapai batas pinjam maksimum ({$this->batas} buku).");
    }

    public function getIdAnggota(): string
    {
        return $this->idAnggota;
    }

    public function getBatas(): int
    {
        return $this->batas;
    }
}
