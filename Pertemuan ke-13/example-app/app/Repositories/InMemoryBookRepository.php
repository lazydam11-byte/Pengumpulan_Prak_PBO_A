<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\StatusBuku;
use App\Models\Buku;
use Illuminate\Support\Collection;

final class InMemoryBookRepository implements BookRepository
{
    /** @var array<string, Buku> */
    private array $data = [];

    public function __construct()
    {
        $this->simpan([
            'isbn' => 'MEM-001',
            'judul' => 'Data Dummy In-Memory',
            'penulis' => 'Service Container',
            'tahun' => 2026,
            'jumlah_eksemplar' => 5,
            'bahasa' => 'id',
            'status' => StatusBuku::Tersedia->value,
        ]);
    }

    public function semua(?string $bahasa = null): Collection
    {
        $koleksi = collect(array_values($this->data));

        if ($bahasa !== null && $bahasa !== '') {
            return $koleksi->where('bahasa', $bahasa)->values();
        }

        return $koleksi;
    }

    public function cariByIsbn(string $isbn): ?Buku
    {
        return $this->data[$isbn] ?? null;
    }

    public function simpan(array $data): Buku
    {
        $data['status'] ??= StatusBuku::Tersedia->value;
        $buku = new Buku($data);
        $this->data[$buku->isbn] = $buku;
        return $buku;
    }

    public function kurangiStok(Buku $buku): void
    {
        if (isset($this->data[$buku->isbn])) {
            $this->data[$buku->isbn]->jumlah_eksemplar = max(
                0,
                $this->data[$buku->isbn]->jumlah_eksemplar - 1
            );
        }
    }
}
