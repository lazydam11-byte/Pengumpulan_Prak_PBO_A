<?php

declare(strict_types=1);

namespace Perpustakaan\Model;

use Carbon\CarbonImmutable;
use InvalidArgumentException;
use JsonSerializable;
use LogicException;
use Stringable;

final class Peminjaman implements JsonSerializable, Stringable
{
    private readonly CarbonImmutable $tanggalJatuhTempo;
    private ?CarbonImmutable $tanggalKembali = null;

    public function __construct(
        private readonly Anggota $anggota,
        private readonly Buku $buku,
        private readonly CarbonImmutable $tanggalPinjam,
    ) {
        $this->tanggalJatuhTempo = $tanggalPinjam->addDays(14);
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
        if ($tanggal->isBefore($this->tanggalPinjam)) {
            throw new InvalidArgumentException('Tanggal kembali tidak valid.');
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

    /** @return array<string, mixed> */
    public function jsonSerialize(): array
    {
        return [
            'anggota' => $this->anggota,
            'buku' => $this->buku,
            'tanggalPinjam' => $this->tanggalPinjam->toDateString(),
            'tanggalJatuhTempo' => $this->tanggalJatuhTempo->toDateString(),
            'tanggalKembali' => $this->tanggalKembali?->toDateString(),
        ];
    }

    public function __toString(): string
    {
        $status = $this->sudahKembali()
            ? 'Kembali: ' . $this->tanggalKembali?->toDateString()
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
