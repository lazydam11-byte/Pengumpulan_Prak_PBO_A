<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\StatusBuku;
use App\Exceptions\BukuTidakBolehDipinjamException;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Repositories\BookRepository;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;
use Perpustakaan\Denda\AturanDenda;

final class PeminjamanService
{
    public function __construct(
        private readonly BookRepository $bookRepository,
        private readonly AturanDenda $aturanDenda,
    ) {}

    /** @return Collection<int, Buku> */
    public function daftarBuku(?string $bahasa = null): Collection
    {
        return $this->bookRepository->semua($bahasa);
    }

    public function cariBuku(string $isbn): Buku
    {
        $buku = $this->bookRepository->cariByIsbn($isbn);
        if ($buku === null) {
            throw (new ModelNotFoundException())->setModel(Buku::class, [$isbn]);
        }
        return $buku;
    }

    /** @param array<string, mixed> $data */
    public function tambahBuku(array $data): Buku
    {
        return $this->bookRepository->simpan($data);
    }

    public function pinjam(string $isbn, string $namaAnggota): Peminjaman
    {
        $buku = $this->cariBuku($isbn);

        if ($buku->status === StatusBuku::Rusak) {
            throw new BukuTidakBolehDipinjamException(
                $buku->isbn,
                'Buku sedang dalam kondisi rusak.'
            );
        }

        if (!$buku->tersedia()) {
            throw new BukuTidakBolehDipinjamException(
                $buku->isbn,
                'Seluruh eksemplar buku sedang dipinjam.'
            );
        }

        $this->bookRepository->kurangiStok($buku);

        $sekarang = CarbonImmutable::now();
        return Peminjaman::create([
            'buku_id' => $buku->id,
            'nama_anggota' => $namaAnggota,
            'tanggal_pinjam' => $sekarang->toDateString(),
            'tanggal_jatuh_tempo' => $sekarang->addDays(7)->toDateString(),
        ]);
    }

    public function namaAturanDenda(): string
    {
        return $this->aturanDenda->nama();
    }

    public function tarifDendaPerHari(): float
    {
        return $this->aturanDenda->hitung(1);
    }
}
