<?php

declare(strict_types=1);

namespace Perpustakaan\Model;

use ArrayIterator;
use Countable;
use IteratorAggregate;

/**
 * Sesi 11 — typed collection class untuk objek Buku.
 *
 * IteratorAggregate -> objek ini bisa dipakai langsung di foreach
 * Countable         -> objek ini bisa dipakai langsung di count()
 */
final class KoleksiBuku implements IteratorAggregate, Countable
{
    /** @var array<string,Buku> nomorInduk/isbn => Buku */
    private array $items = [];

    /** @param Buku[] $buku */
    public function __construct(array $buku = [])
    {
        foreach ($buku as $b) {
            $this->simpan($b);
        }
    }

    public function simpan(Buku $b): void
    {
        $this->items[$b->getNomorInduk()] = $b;
    }

    public function cariByIsbn(string $isbn): ?Buku
    {
        return $this->items[$isbn] ?? null;
    }

    /** @return Buku[] */
    public function semua(): array
    {
        return array_values($this->items);
    }

    public function filter(callable $predikat): self
    {
        // array_filter: array dulu, callable kedua; array_values mencegah indeks berlubang
        return new self(array_values(array_filter($this->items, $predikat)));
    }

    /** @return mixed[] */
    public function map(callable $f): array
    {
        // array_map: callable dulu, array kedua
        return array_map($f, array_values($this->items));
    }

    public function jumlahkan(callable $f): float
    {
        return array_reduce(
            $this->items,
            static fn(float $total, Buku $buku): float => $total + (float) $f($buku),
            0.0,
        );
    }

    /** @return array<string,Buku[]> */
    public function kelompokkan(callable $kunci): array
    {
        $hasil = [];
        foreach ($this->items as $buku) {
            $k = (string) $kunci($buku);
            $hasil[$k][] = $buku;
        }
        return $hasil;
    }

    public function getIterator(): ArrayIterator
    {
        return new ArrayIterator(array_values($this->items));
    }

    public function count(): int
    {
        return count($this->items);
    }
}
