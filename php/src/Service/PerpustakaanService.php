<?php

declare(strict_types=1);

namespace Perpustakaan\Service;

use Carbon\CarbonImmutable;
use LogicException;
use Perpustakaan\Exception\AnggotaTidakDitemukanException;
use Perpustakaan\Exception\BatasPinjamTerlampauiException;
use Perpustakaan\Exception\BukuSedangDipinjamException;
use Perpustakaan\Exception\BukuTidakDitemukanException;
use Perpustakaan\Model\Anggota;
use Perpustakaan\Model\Buku;
use Perpustakaan\Model\Peminjaman;

final class PerpustakaanService
{
    /** @var list<Buku> */
    private array $koleksi = [];
    /** @var list<Anggota> */
    private array $daftarAnggota = [];
    /** @var list<Peminjaman> */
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
        if (trim($nomorInduk) === '') {
            return null;
        }
        foreach ($this->koleksi as $buku) {
            if ($buku->getNomorInduk() === $nomorInduk) {
                return $buku;
            }
        }
        return null;
    }

    public function cariAnggota(string $nomorAnggota): ?Anggota
    {
        if (trim($nomorAnggota) === '') {
            return null;
        }
        foreach ($this->daftarAnggota as $anggota) {
            if ($anggota->getNomorAnggota() === $nomorAnggota) {
                return $anggota;
            }
        }
        return null;
    }

    /**
     * Meminjam satu eksemplar buku menggunakan guard clause.
     *
     * @throws AnggotaTidakDitemukanException jika nomor anggota belum terdaftar
     * @throws BukuTidakDitemukanException    jika nomor induk buku tidak ditemukan
     * @throws BukuSedangDipinjamException    jika stok buku sudah habis
     * @throws BatasPinjamTerlampauiException jika jumlah pinjaman aktif mencapai batas
     */
    public function pinjam(string $nomorAnggota, string $nomorInduk): Peminjaman
    {
        $anggota = $this->cariAnggota($nomorAnggota);
        if ($anggota === null) {
            throw new AnggotaTidakDitemukanException($nomorAnggota);
        }

        $buku = $this->cariKoleksi($nomorInduk);
        if ($buku === null) {
            throw new BukuTidakDitemukanException($nomorInduk);
        }

        if (!$buku->tersedia()) {
            throw new BukuSedangDipinjamException($buku->getNomorInduk(), $buku->getJudul());
        }

        $pinjamAktif = 0;
        foreach ($this->daftarPeminjaman as $peminjaman) {
            if (
                !$peminjaman->sudahKembali()
                && $peminjaman->getAnggota()->getNomorAnggota() === $nomorAnggota
            ) {
                $pinjamAktif++;
            }
        }

        if ($pinjamAktif >= Anggota::MAKS_PINJAM) {
            throw new BatasPinjamTerlampauiException($nomorAnggota, Anggota::MAKS_PINJAM);
        }

        $buku->kurangiStok();
        $peminjaman = new Peminjaman($anggota, $buku, CarbonImmutable::now());
        $this->daftarPeminjaman[] = $peminjaman;
        return $peminjaman;
    }

    /**
     * @throws LogicException jika peminjaman aktif tidak ditemukan
     */
    public function kembalikan(string $nomorAnggota, string $nomorInduk): void
    {
        foreach ($this->daftarPeminjaman as $peminjaman) {
            if (
                !$peminjaman->sudahKembali()
                && $peminjaman->getAnggota()->getNomorAnggota() === $nomorAnggota
                && $peminjaman->getBuku()->getNomorInduk() === $nomorInduk
            ) {
                $peminjaman->kembalikan(CarbonImmutable::now());
                $peminjaman->getBuku()->tambahStok();
                return;
            }
        }

        throw new LogicException(
            "Peminjaman aktif tidak ditemukan untuk {$nomorAnggota} / {$nomorInduk}"
        );
    }

    /** @return list<Buku> */
    public function getKoleksi(): array
    {
        return $this->koleksi;
    }

    /** @return list<Peminjaman> */
    public function getPeminjaman(): array
    {
        return $this->daftarPeminjaman;
    }
}
