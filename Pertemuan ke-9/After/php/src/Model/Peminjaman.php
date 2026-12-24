<?php

declare(strict_types=1);

namespace Perpustakaan\Model;

use Carbon\CarbonImmutable;
use LogicException;

final class Peminjaman
{
    private readonly CarbonImmutable $tanggalJatuhTempo;
    private ?CarbonImmutable $tanggalKembali = null;

    public function __construct(
        private readonly Anggota $anggota,
        private readonly Buku $buku,
        private readonly CarbonImmutable $tanggalPinjam,
    ) {
        // Menggunakan Carbon untuk menghitung jatuh tempo (14 hari untuk buku)
        $this->tanggalJatuhTempo = $this->tanggalPinjam->addDays(14);
    }

    public function sudahKembali(): bool
    {
        return $this->tanggalKembali !== null;
    }

    public function kembalikan(CarbonImmutable $tanggal): void
    {
        if ($this->sudahKembali()) {
            throw new LogicException('Peminjaman ini sudah dikembalikan.');
        }
        $this->tanggalKembali = $tanggal;
    }

    public function getAnggota(): Anggota
    {
        return $this->anggota;
    }
    public function getBuku(): Buku
    {
        return $this->buku;
    }
    public function getTanggalPinjam(): CarbonImmutable
    {
        return $this->tanggalPinjam;
    }
    public function getTanggalJatuhTempo(): CarbonImmutable
    {
        return $this->tanggalJatuhTempo;
    }
    public function getTanggalKembali(): ?CarbonImmutable
    {
        return $this->tanggalKembali;
    }

    public function __toString(): string
    {
        $status = $this->sudahKembali()
            ? 'Kembali: ' . $this->tanggalKembali->toDateString()
            : 'Belum kembali';

        return sprintf(
            "%s meminjam '%s' (%s, jatuh tempo %s) [%s]",
            $this->anggota->getNama(),
            $this->buku->getJudul(),
            $this->tanggalPinjam->toDateString(),
            $this->tanggalJatuhTempo->toDateString(),
            $status
        );
    }
}
