<?php

declare(strict_types=1);

namespace Perpustakaan\Service;

use InvalidArgumentException;
use Perpustakaan\Denda\AturanDenda;
use Perpustakaan\Exception\AnggotaTidakDitemukanException;
use Perpustakaan\Exception\BatasPinjamTerlampauiException;
use Perpustakaan\Exception\BukuSedangDipinjamException;
use Perpustakaan\Exception\BukuTidakDitemukanException;
use Perpustakaan\Model\Buku;
use Perpustakaan\Repository\BookRepository;

/**
 * Hasil refactoring LibraryService dengan guard clause, custom exception,
 * Dependency Injection BookRepository (DIP), dan Strategy AturanDenda (OCP).
 */
final class LibraryService
{
    public const int BATAS_PINJAM = 3;

    /** @var array<string,int> */
    private array $pinjaman = [];

    public function __construct(
        private readonly BookRepository $repo,
        private readonly AturanDenda $aturanDenda,
    ) {}

    public function tambahBuku(Buku $buku): void
    {
        $this->repo->simpan($buku);
    }

    public function daftarkanAnggota(string $idAnggota): void
    {
        if (trim($idAnggota) === '') {
            throw new InvalidArgumentException('ID anggota tidak boleh kosong.');
        }
        $this->pinjaman[$idAnggota] ??= 0;
    }

    /**
     * Meminjam satu eksemplar buku menggunakan guard clause.
     *
     * @throws AnggotaTidakDitemukanException jika ID anggota belum terdaftar
     * @throws BukuTidakDitemukanException    jika ISBN tidak ditemukan di repository
     * @throws BukuSedangDipinjamException    jika stok buku habis
     * @throws BatasPinjamTerlampauiException jika jumlah pinjaman anggota mencapai batas
     */
    public function pinjam(string $idAnggota, string $isbn): void
    {
        if (!array_key_exists($idAnggota, $this->pinjaman)) {
            throw new AnggotaTidakDitemukanException($idAnggota);
        }

        $buku = $this->repo->cariByIsbn($isbn);
        if ($buku === null) {
            throw new BukuTidakDitemukanException($isbn);
        }

        if (!$buku->tersedia()) {
            throw new BukuSedangDipinjamException($buku->getNomorInduk(), $buku->getJudul());
        }

        if ($this->pinjaman[$idAnggota] >= self::BATAS_PINJAM) {
            throw new BatasPinjamTerlampauiException($idAnggota, self::BATAS_PINJAM);
        }

        $this->repo->kurangiStok($buku);
        $this->pinjaman[$idAnggota]++;
    }

    /** @return Buku[] */
    public function daftarBuku(): array
    {
        return $this->repo->cariSemua();
    }

    public function sisaEksemplar(string $isbn): int
    {
        return $this->repo->cariByIsbn($isbn)?->getJumlahEksemplar() ?? 0;
    }

    public function hitungDenda(int $hariTerlambat): float
    {
        return $this->aturanDenda->hitung($hariTerlambat);
    }

    public function namaAturanDenda(): string
    {
        return $this->aturanDenda->nama();
    }
}
