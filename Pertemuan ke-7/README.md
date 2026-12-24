# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Khairul Adam Efendi |
| **NPM** | 4525210035 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [7] - Relasi Objek dan UML Class Diagram) |
| **Tanggal** | [15 October 2026] |

---

## 1. Perancangan UML (PlantUML)

### 1.1. File: `uml/perpustakaan-kerangka.puml`
**Penjelasan Kode:**
> [Perancangan *class diagram* Sistem Perpustakaan berdasarkan `deskripsi-kebutuhan.md`. Berkas ini mendefinisikan `enum StatusKoleksi`, `interface JenisKeanggotaan` (diimplementasikan oleh `Mahasiswa`, `Dosen`, dan `AnggotaKehormatan` agar mudah diperluas), kelas `abstract Koleksi` beserta turunannya (`Buku`, `Majalah`, `Skripsi`), `Bab`, `Anggota`, `Peminjaman`, dan `PerpustakaanService`. Relasi yang keliru pada kerangka awal (`Koleksi <|-- Bab`) diperbaiki menjadi komposisi `Buku "1" *-- "1..*" Bab`, sedangkan relasi `Anggota`–`Peminjaman` dan `PerpustakaanService` ke entitas model dimodelkan sebagai agregasi (`o--`), serta `Peminjaman`–`Koleksi` sebagai asosiasi berarah (`-->`).]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode kerangka sebelum TODO dilengkapi)*:
<img src="output/sc-uml-perpustakaan-before.png" alt="SS Before perpustakaan-kerangka.puml">

- **After** *(Kondisi akhir / Kode PlantUML lengkap)*:
<img src="output/sc-uml-perpustakaan-after.png" alt="SS After perpustakaan-kerangka.puml">

### Output
**Hasil Render Class Diagram (PlantUML):**
<img src="output/sc-uml-perpustakaan-after.png" alt="Hasil Render Class Diagram Perpustakaan">

---

## 2. Implementasi Java

### 2.1. File: `java/model/Buku.java`
**Penjelasan Kode:**
> [Implementasi relasi **komposisi** antara `Buku` dan kelas bersarang `static final class Bab` yang memiliki *constructor* `private` agar hanya dapat dibuat dari dalam `Buku`. Konstruktor menolak `jumlahEksemplar` negatif, `tambahBab(int nomor, String judulBab)` memvalidasi input lalu menginstansiasi `Bab` di dalam kelas, `getBab()` mengembalikan salinan tak-berubah (`List.copyOf(bab)`), dan `kurangiStok()` menolak pengurangan apabila stok sudah nol.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/java-Buku-before.png" alt="SS Before Buku.java">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-Buku-after.png" alt="SS After Buku.java">

---

### 2.2. File: `java/model/Jurusan.java`
**Penjelasan Kode:**
> [Implementasi relasi **agregasi** antara `Jurusan` dan `Mahasiswa` (dengan *constructor* `public`) sebagai pembanding komposisi pada `Buku`. Method `daftarkan(Mahasiswa m)` menerima objek dari luar serta menolak `null` dan duplikat, `keluarkan(Mahasiswa m)` melepaskan mahasiswa tanpa menghapus objeknya di luar `Jurusan`, dan `getMahasiswa()` mengembalikan salinan tak-berubah (`List.copyOf(mahasiswa)`).]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/java-Jurusan-before.png" alt="SS Before Jurusan.java">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-Jurusan-after.png" alt="SS After Jurusan.java">

---

### 2.3. File: `java/service/PerpustakaanService.java`
**Penjelasan Kode:**
> [Kerangka lapisan layanan (*service layer*) pada Sesi 7 yang menerapkan relasi **agregasi** dengan menyimpan daftar koleksi dalam `List<Buku>`. Berisi struktur dan logika awal `tambahKoleksi()`, `cariKoleksi()`, `pinjam()`, `kembalikan()`, dan `getKoleksi()` sebelum diperdalam pada sesi berikutnya.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/java-PerpustakaanService-before.png" alt="SS Before PerpustakaanService.java">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-PerpustakaanService-after.png" alt="SS After PerpustakaanService.java">

---

### 2.4. File: `java/Main.java`
**Penjelasan Kode:**
> [Program uji yang mendemonstrasikan komposisi `Buku`–`Bab` beserta percobaan `buku.getBab().clear()` (ditolak dengan `UnsupportedOperationException` karena `getBab()` mengembalikan salinan tak-berubah), serta agregasi `Jurusan`–`Mahasiswa` yang membuktikan objek `budi` tetap ada setelah dikeluarkan dari `Jurusan`.]

**Bukti Eksekusi (Screenshot):**
- **Kode** *(Program uji tanpa perubahan)*:
<img src="output/java-Main.png" alt="SS Main.java">

### Output
**Output Program Java (`Main.java`):**
<img src="output/java-output.png" alt="Output Java Main">

---

## 3. Implementasi PHP

### 3.1. File: `php/relasi.php`
**Penjelasan Kode:**
> [Implementasi komposisi (`Bab` dan `Buku`) serta agregasi (`Mahasiswa` dan `Jurusan`) pada PHP dalam satu berkas. Kelas `Bab` memakai properti `readonly` karena meski array PHP dikembalikan secara *by-value*, objek di dalamnya tetap berbagi referensi; karena PHP tidak memiliki *nested class*, disiplin pembuatan `Bab` hanya dari dalam `Buku` dijaga lewat konvensi. Dilengkapi validasi konstruktor (`$jumlahEksemplar < 0`), `tambahBab()`, `kurangiStok()`, pencegahan duplikat pada `daftarkan()` (`in_array` ketat), dan pelepasan objek pada `keluarkan()` (`array_search` dan `array_splice`).]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/php-relasi-before.png" alt="SS Before relasi.php">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/php-relasi-after.png" alt="SS After relasi.php">

---

### 3.2. File: `php/main.php`
**Penjelasan Kode:**
> [Skrip utama yang memuat `relasi.php` melalui `require_once`, lalu menguji skenario komposisi `Buku`–`Bab` dan agregasi `Jurusan`–`Mahasiswa` yang setara dengan versi Java.]

**Bukti Eksekusi (Screenshot):**
- **Kode** *(Skrip uji tanpa perubahan)*:
<img src="output/php-main.png" alt="SS main.php">

### Output
**Output Program PHP (`main.php`):**
<img src="output/php-output.png" alt="Output PHP main.php">

---

## 4. Kesimpulan
> Perancangan *class diagram* menggunakan PlantUML berdasarkan `deskripsi-kebutuhan.md` memastikan struktur kelas, *multiplicity*, dan aturan bisnis jelas sebelum penulisan kode—termasuk memperbaiki `Bab` menjadi komposisi dari `Buku` serta memakai `interface JenisKeanggotaan` agar jenis keanggotaan baru mudah ditambahkan tanpa mengubah kode lama. Perbedaan utama antara **komposisi** (`Buku`–`Bab`) dan **agregasi** (`Jurusan`–`Mahasiswa` serta `PerpustakaanService`–`Koleksi`) terletak pada kepemilikan siklus hidup dan cara objek bagian dibuat: pada komposisi, objek bagian hanya lahir di dalam induk dan dilindungi dari modifikasi luar, sedangkan pada agregasi objek bagian datang dari luar dan tetap hidup meskipun dilepas. Di Java, disiplin komposisi ditegakkan oleh *compiler* dan *runtime* melalui *nested class*, *constructor* `private`, dan `List.copyOf()`, sementara di PHP perlindungan tersebut mengandalkan properti `readonly` serta konvensi karena tidak memiliki *nested class*.