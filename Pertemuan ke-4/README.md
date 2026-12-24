# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Khairul Adam Efendi |
| **NPM** | 4525210035 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [4] - Pewarisan (Inheritance) |
| **Tanggal** | [24 December 2026] |

---

## 1. Implementasi Java

### 1.1. File: `Pegawai.java`
**Penjelasan Kode:**
> [Kelas induk `abstract` yang menampung atribut bersama (`protected final` `nip`, `nama`, `gajiPokok`), validasi gaji pokok tidak boleh negatif, method dasar `hitungGaji()` yang mengembalikan `gajiPokok`, serta method `abstract String jenis()` yang wajib diimplementasikan kelas turunan.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/java-Pegawai-before.png" alt="SS Before Pegawai.java">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-Pegawai-after.png" alt="SS After Pegawai.java">

---

### 1.2. File: `PegawaiTetap.java`
**Penjelasan Kode:**
> [Kelas turunan `Pegawai` yang memanggil `super(nip, nama, gajiPokok)` pada konstruktor serta meng-*override* `hitungGaji()` dengan memanggil `super.hitungGaji()` ditambah tunjangan masa kerja 2% per tahun hingga maksimum 40%.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/java-PegawaiTetap-before.png" alt="SS Before PegawaiTetap.java">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-PegawaiTetap-after.png" alt="SS After PegawaiTetap.java">

- **TODO 1** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-pegawaiTetap-todo1.png" alt="SS Todo 1 PegawaiTetap.java">

---

### 1.3. File: `PegawaiKontrak.java`
**Penjelasan Kode:**
> [Kelas turunan `Pegawai` dengan atribut tambahan `bulanKontrak`. Method `hitungGaji()` tidak di-*override* karena langsung memakai perilaku dasar dari kelas induk yang mengembalikan `gajiPokok` apa adanya.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO diperiksa)*:
<img src="output/java-pegawaiKontrak-before.png" alt="SS Before PegawaiKontrak.java">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-pegawaiKontrak-after.png" alt="SS After PegawaiKontrak.java">

---

### 1.4. File: `Dosen.java`
**Penjelasan Kode:**
> [Kelas turunan `PegawaiTetap` dengan atribut `tunjanganFungsional` (tervalidasi tidak negatif) yang meng-*override* `hitungGaji()` dengan menjumlahkan `super.hitungGaji()` dan `tunjanganFungsional`, serta mengembalikan `"DOSEN"` pada `jenis()`.]

**Bukti Eksekusi (Screenshot):**
- **Add** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-Dosen.png" alt="SS Dosen.java">

---

### 1.5. File: `PegawaiHarian.java`
**Penjelasan Kode:**
> [Kelas turunan `Pegawai` yang meneruskan nilai `0` untuk gaji pokok ke `super(nip, nama, 0)`, memvalidasi `upahPerHari` dan `hariKerja` agar tidak negatif, serta meng-*override* `hitungGaji()` menjadi `upahPerHari * hariKerja`.]

**Bukti Eksekusi (Screenshot):**

- **Add** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-PegawaiHarian.png" alt="SS PegawaiHarian.java">

---

### 1.6. File: `Main.java`
**Penjelasan Kode:**
> [Titik masuk program yang menyimpan objek `PegawaiTetap`, `PegawaiKontrak`, `Dosen`, dan `PegawaiHarian` dalam array `Pegawai[]`, menampilkan daftar gaji setiap pegawai, dan menghitung total beban gaji.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Sebelum kelas turunan baru ditambahkan)*:
<img src="output/java-Main-before.png" alt="SS Before Main.java">

- **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="output/java-Main-after.png" alt="SS After Main.java">

### Output
**Output Program Java:**
<img src="output/java-output.png" alt="Output Java">

---

## 2. Implementasi PHP

### 2.1. File: `Pegawai.php`
**Penjelasan Kode:**
> [Implementasi hierarki pegawai pada PHP 8 dalam satu berkas berisi kelas `abstract Pegawai`, `PegawaiTetap`, `PegawaiKontrak`, `Dosen`, dan `PegawaiHarian` menggunakan *constructor property promotion* (`protected readonly`), `parent::__construct()`, dan `parent::hitungGaji()`.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/php-Pegawai-before.png" alt="SS Before Pegawai.php">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/php-Pegawai-after.png" alt="SS After Pegawai.php">

- **TODO 3** *(Kondisi akhir / Kode lengkap)*:
<img src="output/php-Pegawai-todo3.png" alt="SS Todo 3 Pegawai.php">


---

### 2.2. File: `main.php`
**Penjelasan Kode:**
> [Skrip utama yang memuat `Pegawai.php` melalui `require_once`, menginstansiasi objek seluruh jenis pegawai ke dalam array `$daftar`, menampilkan daftar gaji, dan menghitung total beban gaji menggunakan `array_sum()` dan `array_map()`.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Sebelum kelas turunan baru ditambahkan)*:
<img src="output/php-Pegawai-before.png" alt="SS Before main.php">

- **After** *(Kondisi akhir / Eksekusi berhasil)*:
<img src="output/php-Pegawai-after.png" alt="SS After main.php">

### Output
**Output Program PHP:**
<img src="output/php-output.png" alt="Output PHP">

---

## 3. Kesimpulan
> Konsep pewarisan (*inheritance*), kelas `abstract`, dan *method overriding* bekerja secara serupa pada Java maupun PHP. Kelas induk `Pegawai` mencegah duplikasi kode dengan menyimpan atribut dan validasi umum, sementara kelas turunan wajib melengkapi method `abstract` `jenis()` dan dapat memperluas perhitungan `hitungGaji()` menggunakan `super.hitungGaji()` (Java) atau `parent::hitungGaji()` (PHP). Pada `PegawaiKontrak`, `hitungGaji()` tidak perlu di-*override* karena perilaku dasar dari kelas induk sudah sesuai kebutuhan, sehingga kode tetap ringkas dan mudah dirawat.