# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Khairul Adam Efendi |
| **NPM** | 4525210035 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [10] - Exception Handling dan Pemrograman Defensif |
| **Tanggal** | [05 November 2026] |

---

## 1. Implementasi Java

### 1.1. Hierarki Custom Exception (`exception/*.java`)
**Penjelasan Kode:**
> [Membangun hierarki *custom exception* untuk domain perpustakaan dengan induk bersama `PerpustakaanException` yang diturunkan dari `RuntimeException` (*unchecked*). Keputusan memilih *unchecked exception* didasarkan pada pertimbangan bahwa kegagalan aturan bisnis (buku tidak ditemukan, anggota belum terdaftar, stok habis, atau batas pinjam terlampaui) menandakan permintaan yang tidak sah, bukan gangguan eksternal seperti *I/O* atau jaringan. Keempat kelas turunannya (`AnggotaTidakDitemukanException`, `BukuTidakDitemukanException`, `BukuSedangDipinjamException`, dan `BatasPinjamTerlampauiException`) menyimpan data penyebabnya dalam atribut `private final` lengkap dengan method *getter* agar pemanggil dapat mengolah data tersebut secara langsung tanpa harus mengurai teks pesan.]

---

### 1.2. Refactoring `LibraryServiceKotor.java` ke `LibraryService.java` & `Main.java`
**Penjelasan Kode:**
> [Method `pinjam()` pada `LibraryServiceKotor.java` awalnya memiliki struktur `if-else` bersarang 4 tingkat dan hanya mengembalikan nilai `false` ketika gagal, sehingga pemanggil tidak dapat mengetahui alasan kegagalan. Pada `LibraryService.java`, alur tersebut direfaktor menggunakan pola *guard clause* yang rata di bagian atas method dan melempar *custom exception* spesifik lengkap dengan data penyebabnya. Berkas `LibraryServiceKotor.java` tetap dipertahankan sebagai pembanding saat demo. Kelas `Main.java` menguji satu skenario peminjaman normal diikuti keempat skenario kegagalan domain menggunakan blok `try-catch` yang diurutkan dari exception paling spesifik hingga induk bersama `PerpustakaanException`.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(`LibraryServiceKotor.java` — nested `if-else` 4 tingkat)*:
<img src="output/java-LibraryServiceKotor.png" alt="SS Before LibraryServiceKotor.java">

- **After** *(`LibraryService.java` — guard clause & exception spesifik)*:
<img src="output/java-LibraryService.png" alt="SS After LibraryService.java">

- **Kode `Main.java`**:
<img src="output/java-Main.png" alt="SS Main.java">

### Output
**Hasil `javac -d out exception\*.java LibraryService.java Main.java` dan `java -cp out Main`:**
<img src="output/java-output.png" alt="Output Java Main">

---

## 2. Implementasi PHP

### 2.1. Hierarki Custom Exception (`exceptions.php`)
**Penjelasan Kode:**
> [Mengimplementasikan hierarki exception yang setara dengan versi Java pada `exceptions.php`. Karena PHP tidak mengenal *checked exception* (seluruh exception bersifat *unchecked*), anotasi `@throws` pada PHPDoc menjadi sangat penting sebagai dokumentasi kontrak method bagi pembaca kode. Setiap kelas turunan (`BukuTidakDitemukanException`, `AnggotaTidakDitemukanException`, `BukuSedangDipinjamException`, dan `BatasPinjamTerlampauiException`) memanfaatkan *constructor property promotion* (`private readonly`) serta menyediakan method *getter* untuk mengakses data penyebab kegagalan.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/php-exception-before.png" alt="SS Before exceptions.php">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/php-exception-after.png" alt="SS After exceptions.php">

---

### 2.2. Refactoring `LibraryServiceKotor.php` ke `LibraryService.php` & `main.php`
**Penjelasan Kode:**
> [Sama seperti versi Java, method `pinjam()` pada `LibraryServiceKotor.php` yang bersarang 4 tingkat direfaktor menjadi *guard clause* pada `LibraryService.php`. Nilai kembalian diubah dari `bool` menjadi `void` karena setiap pelanggaran aturan langsung melempar exception spesifik, disertai anotasi `@throws` lengkap pada PHPDoc. Skrip `main.php` memuat `exceptions.php` dan `LibraryService.php` menggunakan `require_once`, lalu menjalankan skenario normal serta fungsi `ujiPinjam()` untuk menangkap dan menampilkan data dari keempat *custom exception*.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(`LibraryServiceKotor.php`)*:
<img src="output/php-LibraryServiceKotor.png" alt="SS Before LibraryServiceKotor.php">

- **After** *(`LibraryService.php`)*:
<img src="output/php-LibraryService.png" alt="SS After LibraryService.php">

- **Kode `main.php`**:
<img src="output/php-main.png" alt="SS main.php">

### Output
**Hasil `php -l` dan `php main.php`:**
<img src="output/php-output.png" alt="Output PHP main.php">

---

## 3. Kesimpulan
> Penerapan **custom exception** dengan induk bersama (`PerpustakaanException`) dan pola **guard clause** meningkatkan keterbacaan serta kejelasan alur kode secara signifikan dibandingkan `if-else` bersarang yang hanya mengembalikan `false`. Exception yang membawa data terstruktur (`isbn`, `judul`, `idAnggota`, `batas`) memudahkan pemanggil menyusun pesan atau respons sistem yang informatif tanpa harus mengurai teks pesan secara manual. Pada Java, pemilihan *unchecked exception* (`RuntimeException`) menjaga kode tetap bersih dari deklarasi `throws` yang berlebihan untuk kegagalan validasi domain, sedangkan pada PHP yang seluruh exception-nya bersifat *unchecked*, pemanfaatan anotasi `@throws` pada PHPDoc menjadi kunci agar kontrak method tetap jelas bagi pengembang.