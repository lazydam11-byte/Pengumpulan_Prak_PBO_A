<?php

declare(strict_types=1);

namespace App\Enums;

enum StatusBuku: string
{
    case Tersedia = 'tersedia';
    case Dipinjam = 'dipinjam';
    case Rusak = 'rusak';
}
