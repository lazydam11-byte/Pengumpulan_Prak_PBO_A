# Percobaan Service Container — Sesi 13

## 1. Tujuan Percobaan
Membuktikan bahwa Service Container Laravel mengelola pembuatan dan penyuntikan dependensi (*Dependency Injection*) sehingga mengganti implementasi repository cukup dilakukan di satu titik (`AppServiceProvider`) tanpa menyunting Controller maupun Service.

## 2. Konfigurasi Awal
Pada `app/Providers/AppServiceProvider.php` di dalam method `register()`:

```php
$this->app->bind(BookRepository::class, EloquentBookRepository::class);