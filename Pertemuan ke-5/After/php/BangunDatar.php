<?php

declare(strict_types=1);

abstract class BangunDatar
{
    public function __construct(private readonly string $nama) {}

    abstract public function luas(): float;
    abstract public function keliling(): float;

    public function getNama(): string
    {
        return $this->nama;
    }

    public function __toString(): string
    {
        return sprintf(
            '%-12s luas=%10.2f  keliling=%10.2f',
            $this->nama,
            $this->luas(),
            $this->keliling()
        );
    }
}

class Lingkaran extends BangunDatar
{
    public function __construct(private readonly float $jariJari)
    {
        parent::__construct('Lingkaran');
        // TODO 1: tolak jari-jari <= 0.
        if ($this->jariJari <= 0) {
            throw new InvalidArgumentException(
                "Jari-jari harus lebih dari 0: {$this->jariJari}"
            );
        }
    }

    // TODO 2: lengkapi. Gunakan M_PI, bukan 3.14.
    public function luas(): float
    {
        return M_PI * $this->jariJari * $this->jariJari;
    }
    public function keliling(): float
    {
        return 2 * M_PI * $this->jariJari;
    }

    public function getJariJari(): float
    {
        return $this->jariJari;
    }
}

class Persegi extends BangunDatar
{
    public function __construct(private readonly float $sisi)
    {
        parent::__construct('Persegi');
        // TODO 1: tolak sisi <= 0.
        if ($this->sisi <= 0) {
            throw new InvalidArgumentException(
                "Sisi harus lebih dari 0: {$this->sisi}"
            );
        }
    }

    // TODO 2: lengkapi.
    public function luas(): float
    {
        return $this->sisi * $this->sisi;
    }
    public function keliling(): float
    {
        return 4 * $this->sisi;
    }
}

// TODO Langkah 2: buat kelas Segitiga (tiga sisi, rumus Heron).
//                 Tolak konstruksi bila ketiga sisi tidak membentuk segitiga.

class Segitiga extends BangunDatar
{
    public function __construct(
        private readonly float $a,
        private readonly float $b,
        private readonly float $c,
    ) {
        parent::__construct('Segitiga');
        if ($this->a <= 0 || $this->b <= 0 || $this->c <= 0) {
            throw new InvalidArgumentException('Semua sisi segitiga harus lebih dari 0.');
        }
        if ($this->a + $this->b <= $this->c || $this->a + $this->c <= $this->b || $this->b + $this->c <= $this->a) {
            throw new InvalidArgumentException(
                "Sisi-sisi tersebut tidak membentuk segitiga yang sah: {$this->a}, {$this->b}, {$this->c}"
            );
        }
    }

    public function luas(): float
    {
        $s = $this->keliling() / 2.0;
        return sqrt($s * ($s - $this->a) * ($s - $this->b) * ($s - $this->c));
    }

    public function keliling(): float
    {
        return $this->a + $this->b + $this->c;
    }
}
// TODO Langkah 4: buat kelas Trapesium.

class Trapesium extends BangunDatar
{
    public function __construct(
        private readonly float $sisiAtas,
        private readonly float $sisiBawah,
        private readonly float $tinggi,
        private readonly float $sisiKiri,
        private readonly float $sisiKanan,
    ) {
        parent::__construct('Trapesium');
        if (
            $this->sisiAtas <= 0 ||
            $this->sisiBawah <= 0 ||
            $this->tinggi <= 0 ||
            $this->sisiKiri <= 0 ||
            $this->sisiKanan <= 0
        ) {
            throw new InvalidArgumentException('Semua dimensi trapesium harus lebih dari 0.');
        }
    }

    public function luas(): float
    {
        return 0.5 * ($this->sisiAtas + $this->sisiBawah) * $this->tinggi;
    }

    public function keliling(): float
    {
        return $this->sisiAtas + $this->sisiBawah + $this->sisiKiri + $this->sisiKanan;
    }
}
