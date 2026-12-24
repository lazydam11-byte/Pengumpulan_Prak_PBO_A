# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Khairul Adam Efendi |
| **NPM** | 4525210035 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [5] - Polimorfisme |
| **Tanggal** | [08 October 2026] |

---

## 1. Implementasi Java

### 1.1. File: `BangunDatar.java`
**Penjelasan Kode:**
> [Kelas induk `abstract` yang menetapkan kontrak `luas()` dan `keliling()`, menyimpan atribut `private final String nama`, serta memiliki method `toString()` yang memanggil `luas()` dan `keliling()` milik kelas turunan melalui mekanisme *dynamic dispatch* (*late binding*).]

**Bukti Eksekusi (Screenshot):**
- **Kode** *(Kelas induk `abstract` tanpa perubahan)*:
<img src="output/java-BangunDatar.png" alt="SS BangunDatar.java">

---

### 1.2. File: `Lingkaran.java`
**Penjelasan Kode:**
> [Kelas turunan `BangunDatar` dengan atribut `jariJari` yang divalidasi agar tidak bernilai `<= 0` menggunakan `IllegalArgumentException`, serta mengimplementasikan `luas()` dan `keliling()` memakai konstanta `Math.PI` dan menyediakan `getJariJari()`.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/java-Lingkaran-before.png" alt="SS Before Lingkaran.java">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-Lingkaran-after.png" alt="SS After Lingkaran.java">

---

### 1.3. File: `Persegi.java`
**Penjelasan Kode:**
> [Kelas turunan `BangunDatar` dengan atribut `sisi` yang divalidasi agar bernilai lebih dari `0`, serta mengimplementasikan perhitungan `luas()` (`sisi * sisi`) dan `keliling()` (`4 * sisi`).]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/java-Persegi-before.png" alt="SS Before Persegi.java">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-Persegi-after.png" alt="SS After Persegi.java">

---

### 1.4. File: `Segitiga.java`
**Penjelasan Kode:**
> [Kelas turunan `BangunDatar` yang menerima tiga sisi (`a`, `b`, `c`), memvalidasi setiap sisi bernilai positif serta memenuhi ketidaksamaan segitiga, menghitung `keliling()` sebagai jumlah ketiga sisi, dan menghitung `luas()` menggunakan rumus Heron.]

**Bukti Eksekusi (Screenshot):**
- **Add** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-Segitiga.png" alt="SS Segitiga.java">

---

### 1.5. File: `Trapesium.java`
**Penjelasan Kode:**
> [Kelas turunan `BangunDatar` dengan atribut `sisiAtas`, `sisiBawah`, `tinggi`, `sisiKiri`, dan `sisiKanan` yang seluruhnya divalidasi positif, lalu mengimplementasikan `luas()` (`0.5 * (sisiAtas + sisiBawah) * tinggi`) dan `keliling()` (jumlah keempat sisinya).]

**Bukti Eksekusi (Screenshot):**
- **Add** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-Trapesium.png" alt="SS Trapesium.java">

---

### 1.6. File: `Main.java`
**Penjelasan Kode:**
> [Titik masuk program yang menerapkan *upcasting* dengan menyimpan objek `Lingkaran`, `Persegi`, `Segitiga`, dan `Trapesium` ke dalam array `BangunDatar[]`, mencetak daftar serta total luas tanpa mengubah logika perulangan, dan mencontohkan *downcasting* selektif menggunakan `instanceof Lingkaran l` untuk mengambil nilai `getJariJari()`.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Sebelum `Segitiga` dan `Trapesium` ditambahkan)*:
<img src="output/java-Main-before.png" alt="SS Before Main.java">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-Main-after.png" alt="SS After Main.java">

### Output
**Output Program Java (`Main.java`):**
<img src="output/java-output-Main.png" alt="Output Java Main">

---

### 1.7. File: `AntiPattern.java`
**Penjelasan Kode:**
> [Versi *non-polimorfik* sebagai pembanding pada Langkah 5 yang memakai `record` (`LingkaranData`, `PersegiData`, `SegitigaData`) dan pencabangan `if-else instanceof` di dalam `hitungLuas(Object bangun)`, sehingga setiap tipe bangun datar baru mengharuskan method tersebut disunting.]

**Bukti Eksekusi (Screenshot):**
- **Original** *(Kode awal tanpa perubahan untuk demo perbandingan)*:
<img src="output/java-AntiPattern.png" alt="SS AntiPattern.java">

**Output Program (`AntiPattern.java`):**
<img src="output/java-output-AntiPattern.png" alt="Output AntiPattern.java">

---

### 1.8. File: `AntiPatternRefaktor.java`
**Penjelasan Kode:**
> [Hasil refaktor Langkah 5 dari `AntiPattern.java` ke pendekatan polimorfik menggunakan `interface Bangun` dengan method `hitungLuas()`. Setiap `record` mengimplementasikan rumusnya masing-masing sehingga perulangan total luas bebas dari `if-else` maupun `instanceof`.]

**Bukti Eksekusi (Screenshot):**
- **Add** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-AntiPatternRefaktor.png" alt="SS AntiPatternRefaktor.java">

**Output Program (`AntiPatternRefaktor.java`):**
<img src="output/java-output-AntiPatternRefaktor.png" alt="Output AntiPatternRefaktor.java">

---

## 2. Implementasi PHP

### 2.1. File: `BangunDatar.php`
**Penjelasan Kode:**
> [Implementasi hierarki bangun datar pada PHP 8 dalam satu berkas berisi kelas `abstract BangunDatar` (`private readonly string $nama`, `luas()`, `keliling()`, `__toString()`), `Lingkaran` (memakai `M_PI` dan validasi jari-jari), `Persegi` (validasi sisi), `Segitiga` (rumus Heron beserta validasi ketidaksamaan segitiga), dan `Trapesium` (validasi seluruh dimensi positif).]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/php-BangunDatar-before.png" alt="SS Before BangunDatar.php">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/php-BangunDatar-after.png" alt="SS After BangunDatar.php">

---

### 2.2. File: `main.php`
**Penjelasan Kode:**
> [Skrip utama yang memuat `BangunDatar.php` melalui `require_once`, menyimpan objek `Lingkaran`, `Persegi`, `Segitiga`, dan `Trapesium` dalam array `$daftar`, mencetak tiap bangun datar melalui `foreach`, serta menghitung total luas menggunakan `array_sum()` dan `array_map()`.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Sebelum `Segitiga` dan `Trapesium` ditambahkan)*:
<img src="output/php-Main-before.png" alt="SS Before main.php">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/php-Main-after.png" alt="SS After main.php">

### Output
**Output Program PHP (`main.php`):**
<img src="output/php-output-Main.png" alt="Output PHP main.php">

---

### 2.3. File: `notifikasi.php`
**Penjelasan Kode:**
> [Latihan mandiri Langkah 6 yang mendefinisikan kelas `abstract Notifikasi` (`protected readonly string $tujuan` tervalidasi tidak kosong, method `abstract kirim()` dan `saluran()`), tiga kelas turunan (`Email`, `SMS`, `WhatsApp`) dengan format pesan berbeda, serta fungsi `kirimSemua()` yang mengirim pesan secara polimorfik tanpa `instanceof`, `match`, maupun `switch`.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/php-Notifikasi-before.png" alt="SS Before notifikasi.php">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/php-Notifikasi-after.png" alt="SS After notifikasi.php">

### Output
**Output Program PHP (`notifikasi.php`):**
<img src="output/php-output-Notifikasi.png" alt="Output PHP notifikasi.php">

---

## 3. Kesimpulan
> Polimorfisme memungkinkan kode pemanggil bekerja terhadap kontrak kelas induk atau antarmuka (`BangunDatar`, `Bangun`, dan `Notifikasi`) tanpa bergantung pada tipe konkret objeknya. Melalui *dynamic dispatch* (*late binding*), method di kelas induk seperti `toString()` / `__toString()` serta perulangan pada `Main.java`, `main.php`, dan `kirimSemua()` tetap dapat memanggil implementasi spesifik milik setiap kelas turunan tanpa perlu diubah ketika tipe baru ditambahkan. Perbandingan `AntiPattern.java` dan `AntiPatternRefaktor.java` juga menunjukkan bahwa menempatkan tanggung jawab perhitungan pada masing-masing kelas/record jauh lebih aman dan mudah dirawat daripada rantai `if-else instanceof`, sementara *downcasting* hanya dipakai saat benar-benar perlu mengakses anggota khusus kelas turunan.