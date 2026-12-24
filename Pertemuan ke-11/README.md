# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Khairul Adam Efendi |
| **NPM** | 4525210035 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [11] - Collections, Generics, dan Operasi Fungsional |
| **Tanggal** | [12 November 2026] |

---

## 1. Implementasi Java (`Repository<T>` & JUnit 5)

### 1.1. File: `Repository.java`
**Penjelasan Kode:**
> [Membangun kelas generik `Repository<T>` menggunakan *type parameter* `<T>` agar satu kelas dapat dipakai ulang untuk menyimpan berbagai tipe entitas secara *type-safe* (seperti `Repository<Buku>`). Pengambilan kunci dilakukan lewat `Function<T, String>` sehingga `Repository` tidak bergantung pada detail internal objek yang disimpan. Method `simpan()` memvalidasi agar item dan kuncinya tidak `null` atau kosong, `cariById()` mengembalikan `Optional<T>` untuk mencegah nilai `null`, `cariSemua()` mengembalikan salinan tak-berubah (`List.copyOf(...)`) agar koleksi internal tidak bocor, dan `hapus()` mengembalikan nilai `boolean` sesuai status penghapusan.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/java-Repository-before.png" alt="SS Before Repository.java">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-Repository-after.png" alt="SS After Repository.java">

---

### 1.2. File: `RepositoryTest.java` & `Main.java`
**Penjelasan Kode:**
> [Menyusun *unit test* menggunakan **JUnit 5** (`org.junit.jupiter`) di `src/test/java/id/ac/univpancasila/perpustakaan/RepositoryTest.java` yang mencakup pengujian simpan dan cari, ID tidak ditemukan (`Optional.empty()`), penghapusan item, repository kosong, perlindungan koleksi tak-berubah (`UnsupportedOperationException`), serta pengujian tambahan dari skenario kegagalan Pertemuan 10 (item `null`, kunci kosong/spasi, hapus ID tidak ada, dan pembaruan kunci duplikat). Berkas `Main.java` juga dibuat sebagai pengujian manual langsung tanpa menunggu konfigurasi Maven/JUnit 5.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal `RepositoryTest.java`)*:
<img src="output/java-Repositorytest-before.png" alt="SS Before RepositoryTest.java">

- **After** *(Kondisi akhir `RepositoryTest.java`)*:
<img src="output/java-Repositorytest-after.png" alt="SS After RepositoryTest.java">

- **Kode `Main.java`** *(Uji manual)*:
<img src="output/java-Main.png" alt="SS Main.java">

### Output
**Hasil `javac -d out Repository.java Main.java` & `java -cp out ...` (atau `mvn test`):**
<img src="output/java-output.png" alt="Output Java Repository">

---

## 2. Implementasi PHP (`KoleksiBuku` & PHPUnit)

### 2.1. File: `src/Model/KoleksiBuku.php`
**Penjelasan Kode:**
> [Karena PHP tidak memiliki fitur *generics* bawaan seperti Java, dibuat kelas *typed collection* `KoleksiBuku` yang membungkus array asosiatif `array<string,Buku>` dan memvalidasi tipe setiap elemen melalui *type hint* pada method `simpan(Buku $b)`. Kelas ini mengimplementasikan `IteratorAggregate` (agar dapat diiterasi dengan `foreach`) dan `Countable` (agar kompatibel dengan `count()`). Selain operasi dasar `simpan()`, `cariByIsbn()`, dan `semua()`, tersedia juga method fungsional `filter()`, `map()`, `jumlahkan()`, dan `kelompokkan()`.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/php-KoleksiBuku-before.png" alt="SS Before KoleksiBuku.php">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/php-KoleksiBuku-after.png" alt="SS After KoleksiBuku.php">

---

### 2.2. File: `tests/KoleksiBukuTest.php`
**Penjelasan Kode:**
> [Menyusun pengujian otomatis menggunakan **PHPUnit** yang memverifikasi seluruh operasi pada `KoleksiBuku` (`simpan`, `cariByIsbn`, `count`, `filter`, `jumlahkan`, `map`, dan `kelompokkan`) serta menerjemahkan skenario kegagalan dari `skenario-uji.md` Pertemuan 10 menjadi kasus uji berbasis `expectException()` (seperti `BukuTidakDitemukanException`, `AnggotaTidakDitemukanException`, `BukuSedangDipinjamException`, `BatasPinjamTerlampauiException`, `InvalidArgumentException`, dan `LogicException`).]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal `KoleksiBukuTest.php`)*:
<img src="output/php-KoleksiBukuTest-before.png" alt="SS Before KoleksiBukuTest.php">

- **After** *(Kondisi akhir `KoleksiBukuTest.php`)*:
<img src="output/php-KoleksiBukuTest-after.png" alt="SS After KoleksiBukuTest.php">

---

## 3. Kesimpulan
> Penggunaan **generics** (`Repository<T>`) pada Java dan **typed collection class** (`KoleksiBuku`) pada PHP memungkinkan pembuatan wadah penyimpanan data yang aman tipe (*type-safe*) dan mudah digunakan kembali tanpa kebocoran koleksi internal. Pada Java, pemakaian `Optional<T>` dan `List.copyOf(...)` mencegah error `NullPointerException` sekaligus menjaga integritas data, sementara pada PHP penerapan `IteratorAggregate` dan `Countable` membuat koleksi bertipe dapat digunakan secara alami di dalam `foreach` dan `count()`. Selain itu, penulisan *unit test* menggunakan **JUnit 5** (Maven) dan **PHPUnit** (Composer `autoload-dev`) mengubah daftar skenario kegagalan dari Pertemuan 10 menjadi pengujian otomatis yang dapat dijalankan ulang kapan saja.