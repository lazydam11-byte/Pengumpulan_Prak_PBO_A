# Percobaan Service Container — Sesi 13

## 1. Tujuan Percobaan
Membuktikan bahwa Service Container Laravel mengelola pembuatan dan penyuntikan dependensi (*Dependency Injection*) sehingga mengganti implementasi repository cukup dilakukan di satu titik (`AppServiceProvider`) tanpa menyunting Controller maupun Service.

## 2. Konfigurasi Awal
Pada `app/Providers/AppServiceProvider.php` di dalam method `register()`:

```php
$this->app->bind(BookRepository::class, EloquentBookRepository::class);
```

Kontrak `App\Repositories\BookRepository` diikat ke `App\Repositories\EloquentBookRepository`. Sementara itu, `Perpustakaan\Denda\AturanDenda` dari kode Sesi 12 juga diikat melalui factory:

```php
$this->app->bind(
    AturanDenda::class,
    static fn (): AturanDenda => AturanDendaFactory::untuk('mahasiswa'),
);
```

## 3. Perubahan yang Dilakukan
1. Menambahkan `use App\Repositories\InMemoryBookRepository;` di `app/Providers/AppServiceProvider.php`.
2. Mengubah satu baris binding di `register()`:
   ```php
   $this->app->bind(BookRepository::class, InMemoryBookRepository::class);
   ```
3. Tidak ada perubahan sama sekali pada `BukuController.php`, `PeminjamanController.php`, `PeminjamanService.php`, maupun `BookRepository.php`.

## 4. Hasil Pengamatan

| Endpoint | Binding `EloquentBookRepository` | Binding `InMemoryBookRepository` |
|---|---|---|
| `GET /api/buku` | Menampilkan seluruh data buku dari SQLite (`978-1` s.d. `978-4` + data uji POST). | Hanya menampilkan 1 data dummy (`MEM-001` — *Data Dummy In-Memory*). |
| `GET /api/buku/MEM-001` | HTTP `404` (tidak ada di SQLite). | HTTP `200` (ditemukan di array `$data`). |
| `GET /api/buku/978-1` | HTTP `200` (*Pemrograman Berorientasi Objek*). | HTTP `404` (tidak ada di array `$data`). |

## 5. Pengembalian & Kesimpulan
Binding dikembalikan ke `EloquentBookRepository::class`, dan endpoint `GET /api/buku` langsung kembali membaca data dari SQLite.

Percobaan ini membuktikan **Dependency Inversion Principle (DIP)** bekerja nyata di Laravel:
- Kelas tingkat tinggi (`BukuController`, `PeminjamanService`) hanya bergantung pada abstraksi (`BookRepository`), bukan implementasi konkret.
- Mengganti sumber data seluruh aplikasi cukup mengubah **1 baris di 1 berkas** (`app/Providers/AppServiceProvider.php`).