# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Khairul Adam Efendi |
| **NPM** | 4525210035 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [2] - [Class, Object and Encapsulation] |
| **Tanggal** | [8 October 2026] |

---

## 1. Implementasi Java

### 1.1. File: `Mahasiswa.java`
**Penjelasan Kode:**
> [Implementasi enkapsulasi untuk menjaga *invariant* objek mahasiswa menggunakan `private final` pada NIM dan nama, validasi NIM kosong/`null`, validasi rentang nilai 0–100 dengan method pembantu `pastikanNilaiSah()`, serta perhitungan nilai akhir dan huruf mutu menggunakan konstanta bobot.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/java-before.png" alt="SS Before Mahasiswa.java">

- **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="output/java-after.png" alt="SS After Mahasiswa.java">


### Output
**Output Program:**
<img src="output/output-java.png" alt="Output Java">

---

## 2. Implementasi PHP

### 2.1. File: `Mahasiswa.php`
**Penjelasan Kode:**
> [Implementasi enkapsulasi untuk menjaga *invariant* objek mahasiswa pada PHP 8 menggunakan *constructor property promotion* (`private readonly` untuk NIM dan nama), validasi dengan `InvalidArgumentException`, konstanta bobot, serta penentuan huruf mutu menggunakan ekspresi `match (true)`.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/php-before.png" alt="SS Before Mahasiswa.php">

- **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="output/php-after.png" alt="SS After Mahasiswa.php">

### Output
**Output Program:**
<img src="output/output-php.png" alt="Output PHP">

---

## 3. Kesimpulan
> Konsep enkapsulasi untuk menjaga *invariant* dapat diterapkan dengan cara yang sama pada Java maupun PHP. Atribut identitas seperti NIM dan nama dijaga agar tidak berubah setelah instansiasi menggunakan `final` (Java) dan `readonly` (PHP) tanpa menyediakan `setNim()`, sementara validasi rentang nilai 0–100 dipusatkan dalam *method* pembantu `private static` (`pastikanNilaiSah`) serta perhitungan nilai akhir memakai konstanta bobot agar lebih konsisten dan mudah dirawat.