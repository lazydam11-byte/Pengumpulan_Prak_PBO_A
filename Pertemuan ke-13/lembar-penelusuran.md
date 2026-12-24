# Lembar Penelusuran — Laravel 13

Nama / NIM: **Khairul Adam Efendi / 4525210035**  
Proyek yang ditelusuri: `example-app/` (Laravel 13 — integrasi `perpustakaan/` dari Sesi 9–12)

> *Catatan: Pastikan nomor baris di bawah telah dicocokkan ulang dengan tampilan di VS Code milikmu sebelum sesi demo.*

| Konsep OOP (pertemuan) | Wujudnya di Laravel | Berkas | Baris | Catatan Anda |
|---|---|---|---|---|
| Namespace & autoload (9) | PSR-4 `App\` → `app/` dan `Perpustakaan\` → `perpustakaan/` | `composer.json` | 25–30 | Composer memetakan prefix namespace ke direktori fisik sehingga semua kelas otomatis dimuat tanpa `require` manual. |
| Pewarisan (4) | `class Buku extends Model` | `app/Models/Buku.php` | 12 | `Buku` mewarisi seluruh kemampuan ORM Eloquent dari kelas induk `Illuminate\Database\Eloquent\Model`. |
| Enkapsulasi (2) | `protected $fillable` & `protected $table` | `app/Models/Buku.php` | 16–26 | Properti dilindungi agar hanya kolom yang diizinkan yang bisa diisi lewat *mass assignment*. |
| Polimorfisme (5) | Method `render(Request $request)` & `casts()` yang di-override lalu dipanggil framework | `app/Exceptions/BukuTidakBolehDipinjamException.php` | 17–24 | Exception meng-override `render()` dan handler Laravel memanggilnya otomatis saat exception dilempar. |
| Trait (6) | `use HasFactory;` | `app/Models/Buku.php` | 14 | Trait menyisipkan perilaku pembuatan factory ke dalam model tanpa menambah rantai pewarisan. |
| Enum (6) | `enum StatusBuku: string` | `app/Enums/StatusBuku.php` | 6–11 | Backed enum membatasi nilai status buku hanya pada `tersedia`, `dipinjam`, atau `rusak`. |
| Relasi objek (7) | `hasMany(Peminjaman::class)` / `belongsTo(Buku::class)` | `app/Models/Buku.php` & `app/Models/Peminjaman.php` | 36–39 / 34–37 | Satu buku dapat memiliki banyak catatan peminjaman, dan setiap peminjaman merujuk ke satu buku. |
| Abstraksi & interface (6) | `interface BookRepository` | `app/Repositories/BookRepository.php` | 9–20 | Kontrak repository menyembunyikan detail akses data dari `PeminjamanService`. |
| Exception (10) | Custom exception `BukuTidakBolehDipinjamException` + `render()` | `app/Exceptions/BukuTidakBolehDipinjamException.php` | 10–25 | Membawa konteks `isbn` dan `alasan`, serta langsung mengubahnya menjadi respons JSON HTTP 422. |
| Collections (11) | `Illuminate\Support\Collection` (`collect()`, `->where()`) | `app/Repositories/InMemoryBookRepository.php` | 26–34 | Membungkus array objek `Buku` agar bisa difilter dengan API fluent setara hasil query Eloquent. |
| Repository & SOLID (12) | `EloquentBookRepository` + `PeminjamanService` | `app/Repositories/EloquentBookRepository.php` & `app/Services/PeminjamanService.php` | 11–41 / 17–75 | Memisahkan logika bisnis peminjaman dari query SQL sehingga memenuhi SRP dan DIP. |
| Dependency Injection (13) | Constructor injection `PeminjamanService` di Controller | `app/Http/Controllers/BukuController.php` | 13–16 | Controller tidak pernah memanggil `new PeminjamanService()`; framework menyuntikkannya lewat constructor. |
| Binding interface → implementasi (13) | `$this->app->bind(...)` di Service Provider | `app/Providers/AppServiceProvider.php` | 14–21 | Mengikat `BookRepository` ke `EloquentBookRepository` dan `AturanDenda` ke hasil `AturanDendaFactory`. |

---

## Pertanyaan lanjutan

**1. Apa yang diwarisi `Buku` dari `Model`?**  
Beberapa method yang langsung tersedia tanpa ditulis di `Buku.php` antara lain:
- `all()` / `query()` — memulai query Eloquent ke tabel `buku`.
- `find()` / `where()` — mencari data berdasarkan primary key atau syarat tertentu.
- `create()` / `save()` / `update()` / `delete()` — operasi CRUD ke basis data.
- `decrement()` / `increment()` — mengubah nilai kolom numerik langsung di database.
- `refresh()` — memuat ulang atribut model dari baris terbaru di database.

**2. Apa yang terjadi bila `$fillable` dikosongkan?**  
Laravel akan mengaktifkan proteksi *mass assignment* penuh dan melempar `MassAssignmentException` saat `Buku::create($data)` dipanggil (atau jika kolom tertentu seperti `'bahasa'` saja yang dihapus dari `$fillable`, nilai yang dikirim lewat `POST` akan diam-diam diabaikan dan kolom terisi nilai default `'id'` dari migrasi).

**3. Di mana objek `PeminjamanService` dibuat?**  
Tidak ada perintah `new PeminjamanService(...)` di mana pun di kode aplikasi. Objek tersebut dibuat secara otomatis oleh **Service Container Laravel** saat router perlu menjalankan `BukuController` atau `PeminjamanController`. Container membaca *type-hint* pada constructor secara *reflection*, melihat `BookRepository` dan `AturanDenda` yang terdaftar di `AppServiceProvider`, merakit keduanya terlebih dahulu, lalu menyuntikkannya ke dalam `PeminjamanService`.

**4. Bandingkan dengan kode Anda sendiri di sesi 12.**  
Bentuk **constructor injection** dengan properti `private readonly` pada `PeminjamanService` di Laravel sama persis dengan `LibraryService` di Sesi 12 (`perpustakaan/Service/LibraryService.php`): keduanya menerima interface `BookRepository` dan `AturanDenda` dari luar tanpa ada satu pun perintah `new` di dalam kelas layanan.