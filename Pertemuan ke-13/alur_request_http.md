# Alur Request HTTP `GET /api/buku/{isbn}` — Sesi 13

## 1. Urutan Tahapan yang Dilewati

1. **Entry point & Bootstrap (`public/index.php` → `bootstrap/app.php`)**  
   Setiap permintaan HTTP masuk ke `public/index.php`, lalu aplikasi Laravel di-bootstrap termasuk pembacaan `AppServiceProvider` yang mendaftarkan binding `BookRepository` dan `AturanDenda`.
2. **Router (`routes/api.php`)**  
   Laravel mencocokkan URI `GET /api/buku/{isbn}` dengan definisi:
   ```php
   Route::get('/buku/{isbn}', [BukuController::class, 'show']);
   ```
   Parameter `{isbn}` (misalnya `978-1`) diekstrak dari URL.
3. **Service Container & Middleware (`app/Http/Controllers/BukuController.php`)**  
   Middleware grup `api` dijalankan. Sebelum memanggil `show()`, Service Container merakit `BukuController` dengan menyuntikkan `PeminjamanService`, yang di dalamnya juga otomatis menerima `EloquentBookRepository` dan `AturanDenda`.
4. **Controller (`BukuController::show`)**  
   Controller tidak menjalankan query SQL sendiri, melainkan meneruskan `$isbn` ke lapisan layanan:
   ```php
   public function show(string $isbn): BukuResource
   {
       return new BukuResource($this->peminjamanService->cariBuku($isbn));
   }
   ```
5. **Service (`app/Services/PeminjamanService.php` → `cariBuku`)**  
   Memanggil `$this->bookRepository->cariByIsbn($isbn)`. Jika hasilnya `null`, service melempar `ModelNotFoundException` yang otomatis diubah Laravel menjadi respons HTTP `404`.
6. **Repository & Model Eloquent (`app/Repositories/EloquentBookRepository.php` → `app/Models/Buku.php`)**  
   `cariByIsbn()` mengeksekusi query:
   ```php
   return Buku::query()->where('isbn', $isbn)->first();
   ```
   Eloquent menerjemahkannya menjadi query SQL dengan *prepared statement* ke SQLite dan menghidrasi baris hasil menjadi objek `App\Models\Buku`.
7. **API Resource & Respons JSON (`app/Http/Resources/BukuResource.php`)**  
   `BukuResource::toArray()` membentuk struktur JSON yang rapi (termasuk `bahasa`, `status` dari enum `StatusBuku`, dan `tersedia` hasil method model), lalu Laravel mengirimnya kembali sebagai respons HTTP `200 OK` ber-header `Content-Type: application/json`.

---

## 2. Contoh Log SQL Eloquent (`php artisan tinker`)

Perintah yang dijalankan di Tinker:

```php
\DB::enableQueryLog();
App\Models\Buku::where("tahun", ">", 2024)->get();
\DB::getQueryLog();
```

Contoh keluaran SQL yang dihasilkan Eloquent:

```text
[
  [
    "query" => "select * from \"buku\" where \"tahun\" > ?",
    "bindings" => [
      2024,
    ],
    "time" => 0.42,
  ],
]
```

*(Catatan: Untuk query filter `GET /api/buku?bahasa=id` lewat `scopeBerbahasa('id')`, SQL yang dihasilkan memiliki klausa `where "bahasa" = ?` dengan binding `["id"]`, sehingga penyaringan berlangsung di mesin basis data SQLite, bukan di PHP.)*