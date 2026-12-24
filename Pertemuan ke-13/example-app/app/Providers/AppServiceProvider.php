<?php

namespace App\Providers;

use App\Repositories\BookRepository;
use App\Repositories\EloquentBookRepository;
use Illuminate\Support\ServiceProvider;
use Perpustakaan\Denda\AturanDenda;
use Perpustakaan\Denda\AturanDendaFactory;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Ubah ke InMemoryBookRepository::class saat pengujian Langkah 6
        $this->app->bind(BookRepository::class, EloquentBookRepository::class);

        // Reuse Strategy Pattern dari folder perpustakaan/ (Sesi 12)
        $this->app->bind(
            AturanDenda::class,
            static fn(): AturanDenda => AturanDendaFactory::untuk('mahasiswa'),
        );
    }

    public function boot(): void {}
}
