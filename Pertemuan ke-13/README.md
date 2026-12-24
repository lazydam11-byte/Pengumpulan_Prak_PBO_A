# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Khairul Adam Efendi |
| **NPM** | 4525210035 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [13] - Menelusuri dan Memodifikasi Aplikasi Laravel |
| **Tanggal** | [26 November 2026] |

## 1. Tujuan & Gambaran Umum

Praktikum ini bertujuan menelusuri letak konsep OOP pada **Laravel 13**, memahami alur satu permintaan HTTP dari route hingga respons JSON, menambahkan fitur kolom `bahasa` di seluruh lapisan aplikasi, membuat custom exception dengan `render()`, serta membuktikan cara kerja **Service Container** dengan membandingkannya terhadap hasil refactoring **Sesi 12**.

Selain aplikasi Laravel utama di `app/`, kode PHP murni Sesi 9–12 diintegrasikan pada folder `perpustakaan/` (namespace `Perpustakaan\`), dan `Perpustakaan\Denda\AturanDenda` digunakan kembali langsung melalui binding `AppServiceProvider`.

## 2. Daftar Luaran & Dokumentasi

| Berkas | Keterangan |
| :--- | :--- |
| `sesi-13/lembar-penelusuran.md` | Pemetaan 13 konsep OOP ke berkas dan nomor baris di proyek Laravel. |
| `sesi-13/alur-request.md` | Penelusuran 7 tahap request `GET /api/buku/{isbn}` beserta log SQL Eloquent. |
| `sesi-13/container.md` | Catatan percobaan menukar binding `EloquentBookRepository` ke `InMemoryBookRepository`. |

## 3. Ringkasan Implementasi Utama

### 3.1. Fitur Kolom `bahasa` (Seluruh Lapisan)
- **Migration:** `tambah_kolom_bahasa_ke_tabel_buku` menambahkan kolom `bahasa` bertipe `string(10)` dengan nilai default `'id'` dan `dropColumn('bahasa')` pada `down()`.
- **Model (`app/Models/Buku.php`):** Menambahkan `'bahasa'` ke `$fillable` dan membuat query scope `scopeBerbahasa()`.
- **Validasi (`app/Http/Requests/StoreBukuRequest.php`):** Mewajibkan `bahasa` bernilai `id`, `en`, atau `ar` dengan pesan kesalahan berbahasa Indonesia di `messages()`.
- **Respons API (`app/Http/Resources/BukuResource.php`):** Menyertakan `bahasa` pada output JSON `GET /api/buku` dan `POST /api/buku`.
- **Filter Endpoint:** `GET /api/buku?bahasa=id` diteruskan ke `scopeBerbahasa()` sehingga penyaringan berlangsung di klausa SQL `WHERE`.

### 3.2. Custom Exception dengan `render()`
- Kelas `App\Exceptions\BukuTidakBolehDipinjamException` menyimpan `isbn` dan `alasan`.
- Method `render()` mengembalikan respons JSON **HTTP 422** secara otomatis saat ada percobaan meminjam buku berstatus `rusak` (ISBN `978-4`).

### 3.3. Pembuktian Service Container
- Mengubah satu baris binding di `app/Providers/AppServiceProvider.php` dari `EloquentBookRepository::class` ke `InMemoryBookRepository::class` langsung mengubah sumber data seluruh endpoint tanpa menyunting `BukuController`, `PeminjamanController`, maupun `PeminjamanService`.

## 4. Kesimpulan

> Laravel 13 menerapkan konsep OOP yang telah dipelajari sejak awal praktikum secara nyata dan terstruktur: **pewarisan** (`Model`), **enkapsulasi** (`$fillable`), **trait** (`HasFactory`), **enum** (`StatusBuku`), **relasi objek** (`hasMany`/`belongsTo`), **Repository Pattern** (`BookRepository`), **Strategy Pattern** (`AturanDenda` dari Sesi 12), **custom exception** (`render()` HTTP 422), hingga **Dependency Injection** otomatis melalui **Service Container** dan `AppServiceProvider`.