# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Khairul Adam Efendi |
| **NPM** | 4525210035 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | [6] - Abstract Class, Interface, Enum, dan Trait |
| **Tanggal** | [08 October 2026] |

---

## 1. Implementasi Java

### 1.1. File: `TipeBahanBakar.java`
**Penjelasan Kode:**
> [Enum yang membatasi nilai bahan bakar menjadi `BENSIN`, `SOLAR`, dan `LISTRIK` lengkap dengan atribut `label` dan `hargaPerSatuan`, serta method `biayaPengisian(double jumlah)` dan `ramahLingkungan()` yang hanya mengembalikan `true` untuk `LISTRIK`.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/java-TipeBahanBakar-before.png" alt="SS Before TipeBahanBakar.java">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-TipeBahanBakar-after.png" alt="SS After TipeBahanBakar.java">

---

### 1.2. File: `Movable.java`
**Penjelasan Kode:**
> [Interface yang mendefinisikan kontrak perilaku `bergerak()` dan `kecepatanMaksimum()`, serta menyediakan *default method* `ringkasanGerak()` yang memanfaatkan `kecepatanMaksimum()` untuk mencetak ringkasan kecepatan kendaraan.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/java-Movable-before.png" alt="SS Before Movable.java">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-Movable-after.png" alt="SS After Movable.java">

---

### 1.3. File: `Fuelable.java`
**Penjelasan Kode:**
> [Interface yang mendefinisikan kontrak pengisian bahan bakar (`isiBahanBakar()`, `kapasitasTangki()`, `tipeBahanBakar()`), sengaja dipisahkan dari `Movable` untuk menerapkan *Interface Segregation Principle*.]

**Bukti Eksekusi (Screenshot):**
- **Kode** *(Interface tanpa perubahan)*:
<img src="output/java-Fuelable.png" alt="SS Fuelable.java">

---

### 1.4. File: `Kendaraan.java`
**Penjelasan Kode:**
> [Kelas induk `abstract` yang menampung atribut dan perilaku umum seluruh kendaraan (`merek`, `tahun`, `toString()`), method `umur(int tahunSekarang)` yang dijaga tidak negatif dengan `Math.max()`, serta method `abstract jumlahRoda()`.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/java-Kendaraan-before.png" alt="SS Before Kendaraan.java">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-Kendaraan-after.png" alt="SS After Kendaraan.java">

---

### 1.5. File: `Mobil.java`
**Penjelasan Kode:**
> [Kelas turunan `Kendaraan` yang mengimplementasikan dua interface sekaligus (`Movable` dan `Fuelable`). Mengisi kontrak `bergerak()`, `kecepatanMaksimum()`, serta validasi `isiBahanBakar()` agar jumlah bernilai positif dan tidak melebihi `kapasitasTangki`.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/java-Mobil-before.png" alt="SS Before Mobil.java">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-Mobil-after.png" alt="SS After Mobil.java">

---

### 1.6. File: `Sepeda.java`
**Penjelasan Kode:**
> [Kelas turunan `Kendaraan` yang hanya mengimplementasikan interface `Movable` (tidak mengimplementasikan `Fuelable` karena sepeda tidak memakai bahan bakar), dengan `jumlahRoda()` bernilai `2` dan kecepatan maksimum `30 km/jam`.]

**Bukti Eksekusi (Screenshot):**
- **Add** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-Sepeda.png" alt="SS Sepeda.java">

---

### 1.7. File: `Main.java`
**Penjelasan Kode:**
> [Program utama yang memanggil perilaku polimorfik pada daftar `Movable` (`mobil` dan `sepeda`), memanggil `isiPenuh(Fuelable)` khusus untuk objek yang memenuhi kontrak `Fuelable`, serta menampilkan perilaku dari setiap nilai enum `TipeBahanBakar`.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Sebelum `Sepeda` ditambahkan)*:
<img src="output/java-Main-before.png" alt="SS Before Main.java">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/java-Main-after.png" alt="SS After Main.java">

### Output
**Output Program Java (`Main.java`):**
<img src="output/java-output.png" alt="Output Java Main">

---

## 2. Implementasi PHP

### 2.1. File: `abstraksi.php`
**Penjelasan Kode:**
> [Implementasi pada PHP 8.1+ dalam satu berkas berisi interface `Movable` dan `Fuelable`, *backed enum* `TipeBahanBakar` dengan ekspresi `match ($this)`, *trait* `Loggable` untuk penggunaan ulang horizontal menggunakan `static::class`, kelas `abstract Kendaraan`, serta kelas `Mobil`, `Sepeda`, dan `Pesanan` (tidak sekerabat dengan `Kendaraan` tetapi memakai `trait Loggable`).]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Kode sebelum TODO dilengkapi)*:
<img src="output/php-abstraksi-before.png" alt="SS Before abstraksi.php">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/php-abstraksi-after.png" alt="SS After abstraksi.php">

---

### 2.2. File: `main.php`
**Penjelasan Kode:**
> [Skrip utama yang memuat `abstraksi.php`, menguji daftar `Movable` (`$mobil` dan `$sepeda`), menjalankan fungsi `isiPenuh(Fuelable)`, mencetak seluruh `TipeBahanBakar::cases()`, dan mendemonstrasikan pemakaian *trait* `Loggable` pada `Mobil` dan `Pesanan`.]

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal / Sebelum `$sepeda` dan `Pesanan` diaktifkan)*:
<img src="output/php-main-before.png" alt="SS Before main.php">

- **After** *(Kondisi akhir / Kode lengkap)*:
<img src="output/php-main-after.png" alt="SS After main.php">

### Output
**Output Program PHP (`main.php`):**
<img src="output/php-output.png" alt="Output PHP main.php">

---

## 3. Kesimpulan
> Pemisahan kontrak menggunakan *interface* (`Movable` dan `Fuelable`) menerapkan *Interface Segregation Principle* sehingga kelas seperti `Sepeda` tidak dipaksa mengimplementasikan method bahan bakar yang tidak relevan, dan kesalahan pemanggilan seperti `isiPenuh(sepeda)` dapat dicegah sejak tahap kompilasi (Java) atau ditolak secara tegas melalui `TypeError` (PHP). Penggunaan *abstract class* `Kendaraan` menjaga kode bersama tetap terpusat, *enum* `TipeBahanBakar` menggantikan konstanta primitif dengan tipe aman yang memiliki perilaku sendiri, serta *trait* `Loggable` di PHP memungkinkan penggunaan ulang kode secara horizontal pada kelas yang tidak berada dalam satu hierarki pewarisan seperti `Mobil` dan `Pesanan`.