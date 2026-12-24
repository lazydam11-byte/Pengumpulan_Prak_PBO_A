# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Khairul Adam Efendi |
| **NPM** | 4525210035 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [9] - Package, Namespace, dan Build Tool |
| **Tanggal** | [29 October 2026] |

---

## 1. Implementasi Java (Maven)

### 1.1. File: `pom.xml`
**Penjelasan Kode:**
> [Berkas konfigurasi proyek Maven yang mendefinisikan koordinat unik proyek (`groupId`: `id.ac.univpancasila.perpustakaan`, `artifactId`: `perpustakaan`, `version`: `1.0.0`), target kompilasi `<maven.compiler.release>25</maven.compiler.release>`, dependensi eksternal `com.google.code.gson:gson` untuk serialisasi JSON, serta plugin `exec-maven-plugin` agar kelas utama dapat dijalankan langsung lewat perintah `mvn exec:java`.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/java-pom-before.png" alt="SS Before pom.xml">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-pom-after.png" alt="SS After pom.xml">

---

### 1.2. Struktur Folder & Kode Sumber (`src/main/java/...`)
**Penjelasan Kode:**
> [Seluruh kode Sistem Perpustakaan ditata mengikuti struktur baku Maven (`src/main/java/id/ac/univpancasila/perpustakaan/`). Setiap berkas memiliki deklarasi `package` yang persis sama dengan jalur foldernya, dipisahkan ke dalam paket `model` (`Buku.java`, `Anggota.java`, `Peminjaman.java`), `service` (`PerpustakaanService.java`), `util` (`Format.java` yang menggunakan pustaka **Gson** dan *type adapter* untuk `LocalDate`), serta titik masuk `App.java`.]

**Bukti Eksekusi (Screenshot):**
- **Struktur Proyek Maven** *(Tampilan folder `src/main/java/...`)*:
<img src="output/java-struktur.png" alt="SS Struktur Folder Maven">

- **Kode `App.java` & `Format.java`**:
<img src="output/java-App.png" alt="SS App.java">
<img src="output/java-Format.png" alt="SS Format.java">

### Output
**Hasil `mvn clean compile`, `mvn dependency:tree`, dan `mvn exec:java`:**
<img src="output/java-output-compile.png" alt="Output mvn clean compile">
<img src="output/java-output-tree.png" alt="Output mvn dependency:tree">
<img src="output/java-output-run.png" alt="Output Java App">

---

## 2. Implementasi PHP (Composer & PSR-4)

### 2.1. File: `composer.json`
**Penjelasan Kode:**
> [Berkas konfigurasi Composer yang memetakan *autoload* PSR-4 `"Perpustakaan\\": "src/"` untuk kode utama dan `"Perpustakaan\\Tests\\": "tests/"` pada `autoload-dev` untuk kebutuhan pengujian sesi berikutnya, serta menambahkan dependensi eksternal `nesbot/carbon` melalui perintah `composer require nesbot/carbon`.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/php-composer-before.png" alt="SS Before composer.json">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/php-composer-after.png" alt="SS After composer.json">

---

### 2.2. Struktur Folder & Kode Sumber (`src/` & `main.php`)
**Penjelasan Kode:**
> [Kelas-kelas PHP disusun di dalam `src/Model/` (`Buku.php`, `Anggota.php`, `Peminjaman.php` yang menggunakan `CarbonImmutable` dari **nesbot/carbon** untuk menghitung tanggal jatuh tempo 14 hari), `src/Service/` (`PerpustakaanService.php`), dan `src/Util/` (`Format.php`). Penamaan folder memperhatikan huruf besar-kecil (*case-sensitive*) sesuai standar PSR-4. Pada `main.php`, seluruh `require_once` manual digantikan oleh satu baris `require __DIR__ . '/vendor/autoload.php';`.]

**Bukti Eksekusi (Screenshot):**
- **Struktur Proyek Composer** *(Tampilan folder `src/` sejajar dengan `main.php` dan `vendor/`)*:
<img src="output/php-struktur.png" alt="SS Struktur Folder Composer">

- **Kode `Peminjaman.php` & `main.php`**:
<img src="output/php-Peminjaman.png" alt="SS Peminjaman.php">
<img src="output/php-main.png" alt="SS main.php">

### Output
**Hasil `composer validate` dan `php main.php`:**
<img src="output/php-output-validate.png" alt="Output composer validate">
<img src="output/php-output-run.png" alt="Output PHP main.php">

---

## 3. Kesimpulan
> Penerapan **Maven** (Java) dan **Composer** (PHP) menstandarkan struktur proyek sekaligus mengotomatiskan pengelolaan pustaka eksternal. Pada Java, aturan kecocokan antara deklarasi `package` dan jalur folder mencegah `ClassNotFoundException`, sementara `pom.xml` mengelola dependensi **Gson** dan proses kompilasi hingga eksekusi (`BUILD SUCCESS`). Pada PHP, pemetaan *autoload* **PSR-4** di `composer.json` menghilangkan ketergantungan pada `require_once` manual dan memungkinkan pemakaian pustaka **nesbot/carbon** untuk aritmetika tanggal jatuh tempo secara bersih. Selain itu, berkas hasil kompilasi (`target/`) dan direktori dependensi (`vendor/`) dikecualikan melalui `.gitignore`, sedangkan `composer.lock` tetap di-*commit* agar versi dependensi konsisten di setiap lingkungan.