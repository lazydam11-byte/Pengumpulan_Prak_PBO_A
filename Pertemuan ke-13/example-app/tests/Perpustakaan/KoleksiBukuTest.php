<?php

declare(strict_types=1);

namespace Perpustakaan\Tests;

use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\TestCase;
use Perpustakaan\Exception\AnggotaTidakDitemukanException;
use Perpustakaan\Exception\BatasPinjamTerlampauiException;
use Perpustakaan\Exception\BukuSedangDipinjamException;
use Perpustakaan\Exception\BukuTidakDitemukanException;
use Perpustakaan\Model\Anggota;
use Perpustakaan\Model\Buku;
use Perpustakaan\Model\KoleksiBuku;
use Perpustakaan\Service\PerpustakaanService;

/**
 * Sesi 11 — unit test PHPUnit.
 *
 * Letakkan di tests/ dan pastikan autoload-dev pada composer.json sudah
 * memetakan Perpustakaan\Tests\ ke tests/.
 *
 * Jalankan: vendor\bin\phpunit tests (CMD) atau ./vendor/bin/phpunit tests (Git Bash)
 */
final class KoleksiBukuTest extends TestCase
{
    private KoleksiBuku $koleksi;

    protected function setUp(): void
    {
        $this->koleksi = new KoleksiBuku();
    }

    public function testItemYangDisimpanDapatDitemukanKembali(): void
    {
        $this->koleksi->simpan(new Buku('PBO-001', 'Pemrograman Berorientasi Objek', 'A. W. Pribadi', 2));

        $hasil = $this->koleksi->cariByIsbn('PBO-001');
        $this->assertNotNull($hasil);
        $this->assertSame('Pemrograman Berorientasi Objek', $hasil->getJudul());
    }

    public function testMencariIsbnYangTidakAdaMengembalikanNull(): void
    {
        $this->assertNull($this->koleksi->cariByIsbn('TIDAK-ADA'));
    }

    public function testKoleksiBaruBerisiNolItem(): void
    {
        $this->assertCount(0, $this->koleksi);
        $this->assertSame([], $this->koleksi->semua());
    }

    public function testFilterHanyaMengembalikanYangLolosPredikat(): void
    {
        $this->koleksi->simpan(new Buku('PBO-001', 'PBO', 'A. W. Pribadi', 2));
        $this->koleksi->simpan(new Buku('PBO-002', 'Struktur Data', 'R. Kurniawan', 0));
        $this->koleksi->simpan(new Buku('PBO-003', 'Basis Data', 'S. Lestari', 3));

        $tersedia = $this->koleksi->filter(static fn(Buku $b): bool => $b->tersedia());

        $this->assertCount(2, $tersedia);
        $this->assertNotNull($tersedia->cariByIsbn('PBO-001'));
        $this->assertNull($tersedia->cariByIsbn('PBO-002'));
        $this->assertNotNull($tersedia->cariByIsbn('PBO-003'));
        $this->assertCount(3, $this->koleksi); // koleksi asal tidak berubah
    }

    public function testJumlahkanMenghitungTotalDenganBenar(): void
    {
        $this->assertSame(
            0.0,
            $this->koleksi->jumlahkan(static fn(Buku $b): int => $b->getJumlahEksemplar())
        );

        $this->koleksi->simpan(new Buku('PBO-001', 'PBO', 'A. W. Pribadi', 2));
        $this->koleksi->simpan(new Buku('PBO-002', 'Struktur Data', 'R. Kurniawan', 3));
        $this->koleksi->simpan(new Buku('PBO-003', 'Basis Data', 'S. Lestari', 1));

        $total = $this->koleksi->jumlahkan(static fn(Buku $b): int => $b->getJumlahEksemplar());
        $this->assertSame(6.0, $total);
    }

    public function testMapMengembalikanLarikHasilPemetaan(): void
    {
        $this->koleksi->simpan(new Buku('PBO-001', 'PBO', 'A. W. Pribadi', 2));
        $this->koleksi->simpan(new Buku('PBO-002', 'Basis Data', 'S. Lestari', 1));

        $daftarJudul = $this->koleksi->map(static fn(Buku $b): string => $b->getJudul());
        $this->assertSame(['PBO', 'Basis Data'], $daftarJudul);
    }

    public function testKelompokkanMengelompokkanBukuBerdasarkanKunci(): void
    {
        $this->koleksi->simpan(new Buku('PBO-001', 'PBO Dasar', 'Ani', 2));
        $this->koleksi->simpan(new Buku('PBO-002', 'Basis Data', 'Budi', 1));
        $this->koleksi->simpan(new Buku('PBO-003', 'PBO Lanjut', 'Ani', 3));

        $grup = $this->koleksi->kelompokkan(static fn(Buku $b): string => $b->getPenulis());

        $this->assertCount(2, $grup);
        $this->assertCount(2, $grup['Ani']);
        $this->assertCount(1, $grup['Budi']);
    }

    // --- TODO 6: skenario kegagalan dari skenario-uji.md Sesi 10 ---

    private function siapkanService(): PerpustakaanService
    {
        $service = new PerpustakaanService();
        $service->tambahKoleksi(new Buku('PBO-001', 'Pemrograman Berorientasi Objek', 'A. W. Pribadi', 1));
        $service->tambahKoleksi(new Buku('PBO-002', 'Struktur Data', 'R. Kurniawan', 2));
        $service->tambahKoleksi(new Buku('PBO-003', 'Basis Data', 'S. Lestari', 2));
        $service->tambahKoleksi(new Buku('PBO-004', 'Jaringan Komputer', 'B. Santoso', 2));
        $service->daftarkanAnggota(new Anggota('2025001', 'Ani Lestari'));
        $service->daftarkanAnggota(new Anggota('2025002', 'Budi Hartono'));
        return $service;
    }

    public function testPinjamIsbnTidakTerdaftarMelemparBukuTidakDitemukanException(): void
    {
        $service = $this->siapkanService();

        $this->expectException(BukuTidakDitemukanException::class);
        $service->pinjam('2025001', 'XXX-999');
    }

    public function testPinjamAnggotaTidakTerdaftarMelemparAnggotaTidakDitemukanException(): void
    {
        $service = $this->siapkanService();

        $this->expectException(AnggotaTidakDitemukanException::class);
        $service->pinjam('9999999', 'PBO-002');
    }

    public function testPinjamBukuStokHabisMelemparBukuSedangDipinjamException(): void
    {
        $service = $this->siapkanService();
        $service->pinjam('2025001', 'PBO-001'); // stok PBO-001 menjadi 0

        $this->expectException(BukuSedangDipinjamException::class);
        $service->pinjam('2025002', 'PBO-001');
    }

    public function testPinjamMelebihiBatasMelemparBatasPinjamTerlampauiException(): void
    {
        $service = $this->siapkanService();
        $service->pinjam('2025001', 'PBO-001');
        $service->pinjam('2025001', 'PBO-002');
        $service->pinjam('2025001', 'PBO-003');

        $this->expectException(BatasPinjamTerlampauiException::class);
        $service->pinjam('2025001', 'PBO-004');
    }

    public function testMembuatBukuEksemplarNegatifMelemparInvalidArgumentException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Buku('PBO-999', 'Uji Negatif', 'Penulis', -2);
    }

    public function testMenambahBabNomorTidakValidMelemparInvalidArgumentException(): void
    {
        $buku = new Buku('PBO-001', 'Pemrograman Berorientasi Objek', 'A. W. Pribadi', 1);

        $this->expectException(InvalidArgumentException::class);
        $buku->tambahBab(0, 'Pendahuluan');
    }

    public function testMengembalikanBukuYangTidakDipinjamMelemparLogicException(): void
    {
        $service = $this->siapkanService();

        $this->expectException(LogicException::class);
        $service->kembalikan('2025001', 'PBO-001');
    }
}
