<?php

declare(strict_types=1);

namespace Perpustakaan\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Perpustakaan\Denda\AturanDendaFactory;
use Perpustakaan\Exception\AnggotaTidakDitemukanException;
use Perpustakaan\Exception\BatasPinjamTerlampauiException;
use Perpustakaan\Exception\BukuSedangDipinjamException;
use Perpustakaan\Exception\BukuTidakDitemukanException;
use Perpustakaan\Model\Buku;
use Perpustakaan\Repository\InMemoryBookRepository;
use Perpustakaan\Service\LibraryService;

final class LibraryServiceTest extends TestCase
{
    private InMemoryBookRepository $repo;
    private LibraryService $service;

    protected function setUp(): void
    {
        $this->repo = new InMemoryBookRepository();
        $this->service = new LibraryService(
            $this->repo,
            AturanDendaFactory::untuk('mahasiswa'),
        );
        $this->service->tambahBuku(new Buku('978-1', 'Clean Code', 'Robert C. Martin', 1));
        $this->service->tambahBuku(new Buku('978-2', 'Struktur Data', 'R. Kurniawan', 2));
        $this->service->tambahBuku(new Buku('978-3', 'Basis Data', 'S. Lestari', 2));
        $this->service->tambahBuku(new Buku('978-4', 'Jaringan Komputer', 'B. Santoso', 2));
        $this->service->daftarkanAnggota('A01');
        $this->service->daftarkanAnggota('A02');
    }

    public function testPinjamNormalMengurangiStokMelaluiRepository(): void
    {
        $this->service->pinjam('A01', '978-1');

        $this->assertSame(0, $this->service->sisaEksemplar('978-1'));
        $this->assertSame(0, $this->repo->cariByIsbn('978-1')?->getJumlahEksemplar());
    }

    public function testPinjamAnggotaTidakTerdaftarMelemparException(): void
    {
        $this->expectException(AnggotaTidakDitemukanException::class);
        $this->service->pinjam('Z99', '978-2');
    }

    public function testPinjamBukuTidakTerdaftarMelemparException(): void
    {
        $this->expectException(BukuTidakDitemukanException::class);
        $this->service->pinjam('A01', 'XXX-9');
    }

    public function testPinjamBukuStokHabisMelemparException(): void
    {
        $this->service->pinjam('A01', '978-1');

        $this->expectException(BukuSedangDipinjamException::class);
        $this->service->pinjam('A02', '978-1');
    }

    public function testPinjamMelebihiBatasMelemparException(): void
    {
        $this->service->pinjam('A01', '978-1');
        $this->service->pinjam('A01', '978-2');
        $this->service->pinjam('A01', '978-3');

        $this->expectException(BatasPinjamTerlampauiException::class);
        $this->service->pinjam('A01', '978-4');
    }

    public function testDaftarBukuMengembalikanSeluruhIsiDanSalinanArrayTerpisah(): void
    {
        $daftar = $this->service->daftarBuku();
        $this->assertCount(4, $daftar);

        $daftar[] = new Buku('978-5', 'Refactoring', 'Martin Fowler', 1);
        $this->assertCount(4, $this->service->daftarBuku());
    }

    public function testHitungDendaMengikutiStrategiYangDisuntikkan(): void
    {
        $mahasiswa = new LibraryService($this->repo, AturanDendaFactory::untuk('mahasiswa'));
        $dosen = new LibraryService($this->repo, AturanDendaFactory::untuk('dosen'));
        $kehormatan = new LibraryService($this->repo, AturanDendaFactory::untuk('kehormatan'));
        $alumni = new LibraryService($this->repo, AturanDendaFactory::untuk('alumni'));

        $this->assertSame(3000.0, $mahasiswa->hitungDenda(3));
        $this->assertSame(1500.0, $dosen->hitungDenda(3));
        $this->assertSame(0.0, $kehormatan->hitungDenda(3));
        $this->assertSame(2250.0, $alumni->hitungDenda(3));
    }

    public function testHariTerlambatNegatifDianggapNol(): void
    {
        $mahasiswa = new LibraryService($this->repo, AturanDendaFactory::untuk('mahasiswa'));
        $dosen = new LibraryService($this->repo, AturanDendaFactory::untuk('dosen'));
        $alumni = new LibraryService($this->repo, AturanDendaFactory::untuk('alumni'));

        $this->assertSame(0.0, $mahasiswa->hitungDenda(-4));
        $this->assertSame(0.0, $dosen->hitungDenda(-1));
        $this->assertSame(0.0, $alumni->hitungDenda(-2));
    }

    public function testFactoryMenolakJenisTidakDikenal(): void
    {
        $this->expectException(InvalidArgumentException::class);
        AturanDendaFactory::untuk('umum');
    }

    public function testFactoryMenolakJenisKosong(): void
    {
        $this->expectException(InvalidArgumentException::class);
        AturanDendaFactory::untuk('   ');
    }
}
