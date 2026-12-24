<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Perpustakaan\Denda\AturanDendaFactory;
use Perpustakaan\Exception\AnggotaTidakDitemukanException;
use Perpustakaan\Exception\BatasPinjamTerlampauiException;
use Perpustakaan\Exception\BukuSedangDipinjamException;
use Perpustakaan\Exception\BukuTidakDitemukanException;
use Perpustakaan\Exception\PerpustakaanException;
use Perpustakaan\Model\Anggota;
use Perpustakaan\Model\Buku;
use Perpustakaan\Repository\InMemoryBookRepository;
use Perpustakaan\Service\LibraryService;
use Perpustakaan\Service\PerpustakaanService;
use Perpustakaan\Util\Format;

$service = new PerpustakaanService();

$buku1 = new Buku('PBO-001', 'Pemrograman Berorientasi Objek', 'A. W. Pribadi', 1);
$buku1->tambahBab(1, 'Paradigma Objek');
$buku1->tambahBab(2, 'Enkapsulasi');
$buku2 = new Buku('PBO-002', 'Struktur Data', 'R. Kurniawan', 2);
$buku3 = new Buku('PBO-003', 'Basis Data', 'S. Lestari', 2);
$buku4 = new Buku('PBO-004', 'Jaringan Komputer', 'B. Santoso', 2);

$ani = new Anggota('2025001', 'Ani Lestari');
$budi = new Anggota('2025002', 'Budi Hartono');

$service->tambahKoleksi($buku1);
$service->tambahKoleksi($buku2);
$service->tambahKoleksi($buku3);
$service->tambahKoleksi($buku4);
$service->daftarkanAnggota($ani);
$service->daftarkanAnggota($budi);

// 1. Skenario normal + output JSON (tanggal jatuh tempo via CarbonImmutable)
echo "=== Skenario Normal & Output JSON ===" . PHP_EOL;
$peminjaman = $service->pinjam('2025001', 'PBO-001');
echo "  {$peminjaman}" . PHP_EOL;
echo '  Sisa stok PBO-001: ' . $buku1->getJumlahEksemplar() . PHP_EOL;
echo Format::keJson($peminjaman) . PHP_EOL;

// 2. Uji keempat exception domain
function ujiPinjam(PerpustakaanService $service, string $idAnggota, string $nomorInduk): void
{
    try {
        $service->pinjam($idAnggota, $nomorInduk);
    } catch (AnggotaTidakDitemukanException $e) {
        echo "  [AnggotaTidakDitemukan] ID={$e->getIdAnggota()} -> {$e->getMessage()}" . PHP_EOL;
    } catch (BukuTidakDitemukanException $e) {
        echo "  [BukuTidakDitemukan] ISBN={$e->getIsbn()} -> {$e->getMessage()}" . PHP_EOL;
    } catch (BukuSedangDipinjamException $e) {
        echo "  [BukuSedangDipinjam] ISBN={$e->getIsbn()}, Judul='{$e->getJudul()}' -> {$e->getMessage()}" . PHP_EOL;
    } catch (BatasPinjamTerlampauiException $e) {
        echo "  [BatasPinjam] ID={$e->getIdAnggota()}, Batas={$e->getBatas()} -> {$e->getMessage()}" . PHP_EOL;
    } catch (PerpustakaanException $e) {
        echo "  [PerpustakaanException] {$e->getMessage()}" . PHP_EOL;
    }
}

echo PHP_EOL . "=== Uji Exception Domain (PerpustakaanService) ===" . PHP_EOL;
ujiPinjam($service, '9999999', 'PBO-002');
ujiPinjam($service, '2025001', 'XXX-999');
ujiPinjam($service, '2025002', 'PBO-001');

$service->pinjam('2025001', 'PBO-002');
$service->pinjam('2025001', 'PBO-003');
ujiPinjam($service, '2025001', 'PBO-004');

// 3. Pengembalian buku
echo PHP_EOL . "=== Pengembalian ===" . PHP_EOL;
$service->kembalikan('2025001', 'PBO-001');
echo "  {$peminjaman}" . PHP_EOL;
echo '  Stok PBO-001 kembali: ' . $buku1->getJumlahEksemplar() . PHP_EOL;

// 4. Uji LibraryService dengan InMemoryBookRepository & DI (Sesi 12)
echo PHP_EOL . "=== Uji LibraryService (BookRepository) ===" . PHP_EOL;
$bookRepo = new InMemoryBookRepository();
$ls = new LibraryService($bookRepo, AturanDendaFactory::untuk('mahasiswa'));
$ls->tambahBuku(new Buku('978-1', 'Clean Code', 'Robert C. Martin', 1));
$ls->daftarkanAnggota('A01');
$ls->pinjam('A01', '978-1');
echo '  Pinjam 978-1 berhasil. Sisa stok: ' . $ls->sisaEksemplar('978-1') . PHP_EOL;

try {
    $ls->pinjam('A01', '978-1');
} catch (BukuSedangDipinjamException $e) {
    echo "  [Tertangkap] ISBN={$e->getIsbn()}, Judul='{$e->getJudul()}' -> {$e->getMessage()}" . PHP_EOL;
}

// 5. Uji Strategy Pattern Denda (Sesi 12)
echo PHP_EOL . "=== Uji AturanDenda (Strategy & Factory) ===" . PHP_EOL;
$hariTerlambat = 4;
foreach (['mahasiswa', 'dosen', 'kehormatan', 'alumni'] as $jenis) {
    $layanan = new LibraryService($bookRepo, AturanDendaFactory::untuk($jenis));
    $denda = number_format($layanan->hitungDenda($hariTerlambat), 0, ',', '.');
    printf("  %-28s -> %d hari: Rp%s" . PHP_EOL, $layanan->namaAturanDenda(), $hariTerlambat, $denda);
}

try {
    AturanDendaFactory::untuk('umum');
} catch (InvalidArgumentException $e) {
    echo "  [Jenis tidak dikenal] {$e->getMessage()}" . PHP_EOL;
}
