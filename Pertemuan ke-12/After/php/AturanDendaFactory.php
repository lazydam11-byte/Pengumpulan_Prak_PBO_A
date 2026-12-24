<?php

declare(strict_types=1);

namespace Perpustakaan\Denda;

use InvalidArgumentException;

final class AturanDendaFactory
{
    private function __construct() {}

    /**
     * @throws InvalidArgumentException jika jenis anggota kosong atau tidak dikenal
     */
    public static function untuk(string $jenisAnggota): AturanDenda
    {
        $jenis = strtolower(trim($jenisAnggota));
        if ($jenis === '') {
            throw new InvalidArgumentException('Jenis anggota tidak boleh kosong.');
        }

        return match ($jenis) {
            'mahasiswa' => new DendaMahasiswa(),
            'dosen' => new DendaDosen(),
            'kehormatan', 'bebas' => new DendaBebas(),
            'alumni' => new DendaAlumni(),
            default => throw new InvalidArgumentException("Jenis anggota tidak dikenal: {$jenisAnggota}"),
        };
    }
}
