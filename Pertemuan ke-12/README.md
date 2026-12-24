# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Khairul Adam Efendi |
| **NPM** | 4525210035 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [12] - Prinsip SOLID dan Design Pattern Dasar |
| **Tanggal** | [19 November 2026] |

---

## 1. Implementasi Java (Strategy Pattern & Repository Pattern)

### 1.1. Package `denda` (`AturanDenda`, Implementasi, & `AturanDendaFactory`)
**Penjelasan Kode:**
> [Menggantikan rantai `if-else` perhitungan denda berdasarkan jenis anggota dengan **Strategy Pattern**. Interface `AturanDenda` mendefinisikan kontrak `hitung(int hariTerlambat)` dan `nama()`. Empat implementasi dibuat pada berkas terpisah: `DendaMahasiswa` (Rp1.000/hari), `DendaDosen` (Rp500/hari), `DendaBebas` (selalu 0), serta `DendaAlumni` (Rp750/hari) sebagai bukti **Open-Closed Principle**. Kelas `AturanDendaFactory` memusatkan pembuatan objek melalui method statis `untuk(String jenisAnggota)` dan menolak jenis yang tidak dikenal atau kosong dengan `IllegalArgumentException`.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal `AturanDenda.java` sebelum TODO dilengkapi)*:
<img src="output/java-AturanDenda-before.png" alt="SS Before AturanDenda.java">

- **After** *(Kondisi akhir: `DendaMahasiswa.java`, `DendaDosen.java`, `DendaBebas.java`, `DendaAlumni.java`, dan `AturanDendaFactory.java`)*:
<img src="output/java-DendaMahasiswa.png" alt="SS DendaMahasiswa.java">
<img src="output/java-DendaDosen.png" alt="SS DendaDosen.java">
<img src="output/java-DendaBebas.png" alt="SS DendaBebas.java">
<img src="output/java-DendaAlumni.png" alt="SS DendaAlumni.java">
<img src="output/java-AturanDendaFactory.png" alt="SS AturanDendaFactory.java">

---

### 1.2. Package `repository` (`BookRepository` & `InMemoryBookRepository`)
**Penjelasan Kode:**
> [Menerapkan **Repository Pattern** untuk memisahkan logika bisnis dari mekanisme penyimpanan data. Interface `BookRepository` dirancang seminimal mungkin sesuai kebutuhan `LibraryService` (*Interface Segregation Principle*): `simpan(Buku)`, `cariByIsbn(String)`, `cariSemua()`, dan `kurangiStok(Buku)`. Kelas `InMemoryBookRepository` mengimplementasikan kontrak tersebut menggunakan `LinkedHashMap` dan mengembalikan salinan tak-berubah (`List.copyOf(...)`) pada `cariSemua()`.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal `BookRepository.java` & `InMemoryBookRepository.java`)*:
<img src="output/java-BookRepository-before.png" alt="SS Before BookRepository.java">
<img src="output/java-InMemoryBookRepository-before.png" alt="SS Before InMemoryBookRepository.java">

- **After** *(Kondisi akhir `BookRepository.java` & `InMemoryBookRepository.java`)*:
<img src="output/java-BookRepository-after.png" alt="SS After BookRepository.java">
<img src="output/java-InMemoryBookRepository-after.png" alt="SS After InMemoryBookRepository.java">

---

## 2. Implementasi PHP (PSR-4, Strategy, Repository, & DI)

### 2.1. Kondisi Awal (`repository.php`)
**Penjelasan Kode:**
> [Berkas awal `repository.php` menggabungkan kerangka `BookRepository`, `InMemoryBookRepository`, `AturanDenda`, dan `LibraryService` dalam satu berkas. Sebelum diintegrasikan ke proyek Composer, seluruh kode dipecah mengikuti standar **PSR-4** (satu kelas/interface per berkas dengan penamaan *case-sensitive* sesuai namespace).]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal `repository.php` sebelum TODO dilengkapi dan dipecah)*:
<img src="output/php-repository-before.png" alt="SS Before repository.php">

---

### 2.2. Kondisi Akhir (Pecahan Berkas PSR-4 di `src/`)
**Penjelasan Kode:**
> [Seluruh komponen telah dipisahkan ke dalam folder `src/Denda/` (`AturanDenda.php`, `DendaMahasiswa.php`, `DendaDosen.php`, `DendaBebas.php`, `DendaAlumni.php`, `AturanDendaFactory.php`), `src/Repository/` (`BookRepository.php`, `InMemoryBookRepository.php`), dan diperbarui pada `src/Service/LibraryService.php` yang menerima `BookRepository` serta `AturanDenda` melalui *constructor property promotion* (`private readonly`). Pengujian otomatis ditambahkan di `tests/LibraryServiceTest.php` dan pemanggilan utama diperbarui di `main.php`.]

**Bukti Eksekusi (Screenshot):**
- **After — `src/Denda/`**:
<img src="output/php-AturanDenda.png" alt="SS AturanDenda.php">
<img src="output/php-DendaMahasiswa.png" alt="SS DendaMahasiswa.php">
<img src="output/php-DendaDosen.png" alt="SS DendaDosen.php">
<img src="output/php-DendaBebas.png" alt="SS DendaBebas.php">
<img src="output/php-DendaAlumni.png" alt="SS DendaAlumni.php">
<img src="output/php-AturanDendaFactory.png" alt="SS AturanDendaFactory.php">

- **After — `src/Repository/`**:
<img src="output/php-BookRepository.png" alt="SS BookRepository.php">
<img src="output/php-InMemoryBookRepository.png" alt="SS InMemoryBookRepository.php">

---

## 3. Kesimpulan
> Penerapan **Strategy Pattern** (`AturanDenda`) dan **Factory** (`AturanDendaFactory`) memenuhi **Open-Closed Principle**: penambahan jenis anggota baru seperti `DendaAlumni` cukup dilakukan dengan membuat satu berkas kelas baru dan satu cabang pada *factory* tanpa mengubah satu baris pun di dalam `LibraryService`. Sementara itu, **Repository Pattern** (`BookRepository` & `InMemoryBookRepository`) serta **Dependency Injection** melalui *constructor* memisahkan logika bisnis dari detail penyimpanan data, sehingga seluruh aturan bisnis dapat diuji secara cepat dan terisolasi menggunakan **JUnit 5** (Java) maupun **PHPUnit** (PHP) tanpa bergantung pada basis data nyata.