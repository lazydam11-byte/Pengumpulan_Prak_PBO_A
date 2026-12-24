<?php

declare(strict_types=1);

require_once __DIR__ . '/exceptions.php';
require_once __DIR__ . '/LibraryService.php';

$service = new LibraryService();
$service->tambahBuku('978-1', 'Pemrograman Berorientasi Objek', 1);
$service->tambahBuku('978-2', 'Struktur Data', 2);
$service->tambahBuku('978-3', 'Basis Data', 2);
$service->tambahBuku('978-4', 'Jaringan Komputer', 2);

$service->daftarkanAnggota('A01');
$service->daftarkanAnggota('A02');

// Skenario normal
$service->pinjam('A01', '978-1');
echo 'Pinjam normal berhasil. Sisa stok 978-1: ' . $service->sisaEksemplar('978-1') . PHP_EOL;

function ujiPinjam(LibraryService $service, string $idAnggota, string $isbn): void
{
    try {
        $service->pinjam($idAnggota, $isbn);
    } catch (AnggotaTidakDitemukanException $e) {
        echo "[AnggotaTidakDitemukan] ID={$e->getIdAnggota()} -> {$e->getMessage()}" . PHP_EOL;
    } catch (BukuTidakDitemukanException $e) {
        echo "[BukuTidakDitemukan] ISBN={$e->getIsbn()} -> {$e->getMessage()}" . PHP_EOL;
    } catch (BukuSedangDipinjamException $e) {
        echo "[BukuSedangDipinjam] ISBN={$e->getIsbn()}, Judul='{$e->getJudul()}' -> {$e->getMessage()}" . PHP_EOL;
    } catch (BatasPinjamTerlampauiException $e) {
        echo "[BatasPinjam] ID={$e->getIdAnggota()}, Batas={$e->getBatas()} -> {$e->getMessage()}" . PHP_EOL;
    } catch (PerpustakaanException $e) {
        // Induk bersama: selalu diletakkan paling bawah
        echo "[PerpustakaanException] {$e->getMessage()}" . PHP_EOL;
    }
}

echo PHP_EOL . '=== Uji Exception Domain ===' . PHP_EOL;
ujiPinjam($service, 'Z99', '978-2'); // AnggotaTidakDitemukanException
ujiPinjam($service, 'A01', 'XXX-9'); // BukuTidakDitemukanException
ujiPinjam($service, 'A02', '978-1'); // BukuSedangDipinjamException (stok 0)

// A01 sudah meminjam 978-1 (1). Tambah 2 buku lagi hingga mencapai batas 3:
$service->pinjam('A01', '978-2');
$service->pinjam('A01', '978-3');
ujiPinjam($service, 'A01', '978-4'); // BatasPinjamTerlampauiException