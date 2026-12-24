<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Perpustakaan\Model\Anggota;
use Perpustakaan\Model\Buku;
use Perpustakaan\Service\PerpustakaanService;
use Perpustakaan\Util\Format;

$service = new PerpustakaanService();

$buku = new Buku('PBO-001', 'Pemrograman Berorientasi Objek', 'A. W. Pribadi', 3);
$buku->tambahBab(1, 'Paradigma Objek');
$buku->tambahBab(2, 'Enkapsulasi');
$buku->tambahBab(3, 'Pewarisan dan Polimorfisme');

$anggota = new Anggota('2025001', 'Ani Lestari');

$service->tambahKoleksi($buku);
$service->daftarkanAnggota($anggota);

echo '=== Peminjaman ===', PHP_EOL;
$p = $service->pinjam('2025001', 'PBO-001');
echo '  ', $p, PHP_EOL;
echo '  Sisa stok: ', $buku->getJumlahEksemplar(), PHP_EOL;

echo PHP_EOL, '=== Output JSON ===', PHP_EOL;
echo Format::keJson($p), PHP_EOL;

echo PHP_EOL, '=== Pengembalian ===', PHP_EOL;
$service->kembalikan('2025001', 'PBO-001');
echo '  ', $p, PHP_EOL;
echo '  Stok kembali: ', $buku->getJumlahEksemplar(), PHP_EOL;
