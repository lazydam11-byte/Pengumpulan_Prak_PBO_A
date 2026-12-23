# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Khairul Adam Efendi |
| **NPM** | 4525210035 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [3] - [Class, Object and Encapsulation] |
| **Tanggal** | [08 October 2026] |

---

## 1. Implementasi Java

### 1.1. File: `RekeningBank.java`
**Penjelasan Kode:**
> [Implementasi *class* `RekeningBank` yang menerapkan konstanta bernama (`public static final`) untuk menggantikan angka ajaib (`BUNGA_TAHUNAN`, `BIAYA_ADMIN`, `BATAS_TARIK_SEKALI`), *field* statis `jumlahRekening` untuk menghitung jumlah instansi objek, *constructor* berdelegasi menggunakan `this(...)` agar validasi dan penambahan penghitung terpusat di satu tempat, serta *method* statis utilitas `bungaSetahun()` dan validasi *invariant* (saldo tidak negatif, nomor rekening tetap `final`, serta transaksi setor/tarik bernilai positif).]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/java-before.png" alt="SS Before RekeningBank.java">

- **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="output/java-after.png" alt="SS After RekeningBank.java">


### Output
**Output Program:**
<img src="output/output-java.png" alt="Output Java">

---

## 2. Implementasi PHP

### 2.1. File: `RekeningBank.php`
**Penjelasan Kode:**
> [Implementasi *class* `RekeningBank` pada PHP 8 yang menyiasati ketiadaan *constructor overloading* menggunakan *default parameter* dan *named constructor* (*static factory* `rekeningPelajar`) dengan `new static()` (*late static binding*). Kode ini juga menerapkan konstanta bernama, properti statis `private static int $jumlahRekening`, *method* statis utilitas `bungaSetahun()`, serta validasi *invariant* pada konstruktor, `setor()`, `tarik()`, dan `potongBiayaAdmin()`.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/php-before.png" alt="SS Before RekeningBank.php">

- **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="output/php-after.png" alt="SS After RekeningBank.php">

### Output
**Output Program:**
<img src="output/output-php.png" alt="Output PHP">

---

## 3. Kesimpulan
> Konsep konstanta, anggota statis, dan pemusatan validasi konstruktor dapat diterapkan baik pada Java maupun PHP meskipun pendekatannya berbeda. Java mendukung *constructor overloading* dengan delegasi `this(...)` sehingga penghitung `jumlahRekening` dan validasi hanya ditulis sekali di konstruktor lengkap, sedangkan PHP menggunakan *default parameter* serta *named constructor* (`static factory`) dengan `new static()`. Penggunaan konstanta bernama (`public static final` / `public const`) dan *method* statis utilitas membuat kode lebih mudah dibaca, bebas dari angka ajaib, dan konsisten menjaga *invariant* saldo tidak negatif.