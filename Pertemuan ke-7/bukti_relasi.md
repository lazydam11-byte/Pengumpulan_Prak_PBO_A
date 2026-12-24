# Bukti Relasi: Komposisi vs. Agregasi (Sesi 7)

Dokumen ini mencatat bukti percobaan dan perbedaan penerapan relasi **komposisi** (`Buku`–`Bab`) serta **agregasi** (`Jurusan`–`Mahasiswa`) pada implementasi **Java** dan **PHP**.

---

## 1. Percobaan 1 — Mengubah Koleksi Internal dari Luar (`java/Main.java`)

Percobaan dilakukan dengan memanggil `buku.getBab().clear();` di luar kelas `Buku`.

### A. Sebelum diperbaiki (`return bab;` apa adanya)
Ketika `getBab()` langsung mengembalikan referensi `List<Bab>` internal:
- Kode di luar kelas `Buku` berhasil memodifikasi dan mengosongkan daftar bab secara langsung.
- **Output:**
  ```text
  Mencoba mengubah koleksi internal dari luar...
    MASALAH: koleksi internal berhasil dikosongkan dari luar!
    Berarti getBab() Anda belum mengembalikan salinan.
  ```
- **Masalah:** Enkapsulasi dan sifat komposisi rusak karena pihak luar dapat menghilangkan `Bab` tanpa melalui method milik `Buku`.

### B. Sesudah diperbaiki (`return List.copyOf(bab);`)
Ketika `getBab()` mengembalikan salinan tak-berubah (*unmodifiable copy*):
- Pemanggilan `clear()` langsung ditolak saat runtime dengan `UnsupportedOperationException`.
- **Output:**
  ```text
  Mencoba mengubah koleksi internal dari luar...
    Ditolak — koleksi bab tidak bisa diubah dari luar. Benar.
  ```
- **Kesimpulan:** Koleksi internal `bab` terlindungi dan hanya bisa dikelola melalui `Buku.tambahBab(int, String)`.

---

## 2. Bukti Perbedaan Komposisi vs. Agregasi (`Buku`–`Bab` vs. `Jurusan`–`Mahasiswa`)

| Aspek | Komposisi (`Buku` memiliki `Bab`) | Agregasi (`Jurusan` menaungi `Mahasiswa`) |
| :--- | :--- | :--- |
| **Asal objek bagian** | Dibuat **di dalam** `Buku` melalui `tambahBab(nomor, judul)` | Dibuat **di luar** lalu dikirim ke `Jurusan.daftarkan(m)` |
| **Constructor bagian** | `private` pada nested class `Buku.Bab` (Java) | `public` pada `Jurusan.Mahasiswa` (Java) / `Mahasiswa` (PHP) |
| **Siklus hidup** | `Bab` tidak bermakna di luar `Buku` | Setelah `informatika.keluarkan(budi)`, objek `budi` tetap ada dan tetap bisa dicetak |
| **Akses getter** | Mengembalikan salinan tak-berubah (`List.copyOf(bab)`) | Mengembalikan salinan tak-berubah (`List.copyOf(mahasiswa)`) |

---

## 3. Catatan Khusus Implementasi PHP (`php/relasi.php`)

### A. Disiplin Komposisi Tanpa *Nested Class*
- Di **Java**, `Bab` dapat ditulis sebagai `public static final class Bab` di dalam `Buku` dengan `private` constructor, sehingga *compiler* secara tegas melarang kode lain membuat objek `Bab` secara langsung.
- Di **PHP**, tidak tersedia *nested class* (kelas bersarang) maupun *friend/package visibility* yang membatasi pemanggilan constructor hanya dari `Buku`.
- Oleh karena itu, pada PHP disiplin bahwa *"hanya `Buku` yang boleh membuat `Bab`"* dijaga melalui **konvensi dan dokumentasi**.

### B. Array *By-Value* vs. Referensi Objek pada `getBab()`
- PHP mengembalikan `array` secara ***by-value*** (*copy-on-write*). Artinya, jika kode pemanggil memodifikasi array hasil `$buku->getBab()` (misalnya `unset()` atau `array_pop()`), array `$this->bab` di dalam `Buku` tidak ikut berubah.
- Namun, **objek `Bab` di dalam array tetap berbagi referensi** (*object handle*).
- Oleh sebab itu, properti `$nomor` dan `$judul` pada kelas `Bab` wajib dideklarasikan **`readonly`** agar isi objek `Bab` tidak dapat diubah dari luar kelas `Buku`.