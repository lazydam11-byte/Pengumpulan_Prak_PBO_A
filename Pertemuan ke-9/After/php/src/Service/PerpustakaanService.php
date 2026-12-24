<?php

declare(strict_types=1);

namespace Perpustakaan\Service;

use Carbon\CarbonImmutable;
use InvalidArgumentException;
use LogicException;
use Perpustakaan\Model\Anggota;
use Perpustakaan\Model\Buku;
use Perpustakaan\Model\Peminjaman;

final class PerpustakaanService
{
    /** @var Buku[] */
    private array $koleksi = [];

    /** @var Anggota[] */
    private array $daftarAnggota = [];

    /** @var Peminjaman[] */
    private array $daftarPeminjaman = [];

    public function tambahKoleksi(Buku $buku): void
    {
        $this->koleksi[] = $buku;
    }

    public function daftarkanAnggota(Anggota $anggota): void
    {
        $this->daftarAnggota[] = $anggota;
    }

    public function cariKoleksi(string $nomorInduk): ?Buku
    {
        foreach ($this->koleksi as $b) {
            if ($b->getNomorInduk() === $nomorInduk) {
                return $b;
            }
        }
        return null;
    }

    public function cariAnggota(string $nomorAnggota): ?Anggota
    {
        foreach ($this->daftarAnggota as $a) {
            if ($a->getNomorAnggota() === $nomorAnggota) {
                return $a;
            }
        }
        return null;
    }

    public function pinjam(string $nomorAnggota, string $nomorInduk): Peminjaman
    {
        $anggota = $this->cariAnggota($nomorAnggota)
            ?? throw new InvalidArgumentException("Anggota tidak ditemukan: {$nomorAnggota}");

        $buku = $this->cariKoleksi($nomorInduk)
            ?? throw new InvalidArgumentException("Koleksi tidak ditemukan: {$nomorInduk}");

        $aktif = count(array_filter(
            $this->daftarPeminjaman,
            fn(Peminjaman $p) => !$p->sudahKembali()
                && $p->getAnggota()->getNomorAnggota() === $nomorAnggota
        ));

        if ($aktif >= Anggota::MAKS_PINJAM) {
            throw new LogicException('Batas peminjaman maksimal tercapai: ' . Anggota::MAKS_PINJAM);
        }
        if (!$buku->tersedia()) {
            throw new LogicException("Stok koleksi habis: {$buku->getJudul()}");
        }

        $buku->kurangiStok();
        $peminjaman = new Peminjaman($anggota, $buku, CarbonImmutable::now());
        $this->daftarPeminjaman[] = $peminjaman;
        return $peminjaman;
    }

    public function kembalikan(string $nomorAnggota, string $nomorInduk): void
    {
        foreach ($this->daftarPeminjaman as $p) {
            if (
                !$p->sudahKembali()
                && $p->getAnggota()->getNomorAnggota() === $nomorAnggota
                && $p->getBuku()->getNomorInduk() === $nomorInduk
            ) {
                $p->kembalikan(CarbonImmutable::now());
                $p->getBuku()->tambahStok();
                return;
            }
        }
        throw new LogicException("Peminjaman aktif tidak ditemukan untuk {$nomorAnggota} / {$nomorInduk}");
    }
}
