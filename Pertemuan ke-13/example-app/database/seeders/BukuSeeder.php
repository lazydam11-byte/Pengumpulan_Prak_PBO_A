<?php

namespace Database\Seeders;

use App\Enums\StatusBuku;
use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $daftarBuku = [
            [
                'isbn' => '978-1',
                'judul' => 'Pemrograman Berorientasi Objek',
                'penulis' => 'A. W. Pribadi',
                'tahun' => 2025,
                'jumlah_eksemplar' => 3,
                'status' => StatusBuku::Tersedia->value,
            ],
            [
                'isbn' => '978-2',
                'judul' => 'Clean Code',
                'penulis' => 'Robert C. Martin',
                'tahun' => 2024,
                'jumlah_eksemplar' => 2,
                'status' => StatusBuku::Tersedia->value,
            ],
            [
                'isbn' => '978-3',
                'judul' => 'Struktur Data',
                'penulis' => 'R. Kurniawan',
                'tahun' => 2025,
                'jumlah_eksemplar' => 0,
                'status' => StatusBuku::Dipinjam->value,
            ],
            [
                'isbn' => '978-4',
                'judul' => 'Basis Data Relasional',
                'penulis' => 'S. Lestari',
                'tahun' => 2023,
                'jumlah_eksemplar' => 1,
                'status' => StatusBuku::Rusak->value,
            ],
        ];

        foreach ($daftarBuku as $data) {
            Buku::updateOrCreate(['isbn' => $data['isbn']], $data);
        }
    }
}
