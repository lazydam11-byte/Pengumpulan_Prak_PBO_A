# Skenario Kegagalan — Sistem Perpustakaan

Lengkapi tabel di bawah dengan **minimal 10 skenario**. Setiap skenario harus
benar-benar Anda coba jalankan, bukan sekadar dibayangkan.

Daftar ini menjadi bahan langsung untuk unit test pada sesi 11. Susun dengan
serius — Anda sendiri yang akan memakainya pekan depan.

# Skenario Kegagalan — Sistem Perpustakaan

| No | Masukan / tindakan | Kegagalan yang diharapkan | Jenis exception | Pesan yang ditampilkan |
|----|--------------------|---------------------------|-----------------|------------------------|
| 1  | Pinjam ISBN yang tidak terdaftar (`A01`, `XXX-9`) | Buku tidak ditemukan | `BukuTidakDitemukanException` | `Buku dengan ISBN XXX-9 tidak ditemukan.` |
| 2  | Pinjam dengan ID anggota yang belum terdaftar (`Z99`, `978-2`) | Anggota tidak ditemukan | `AnggotaTidakDitemukanException` | `Anggota dengan ID Z99 tidak ditemukan.` |
| 3  | Pinjam buku yang eksemplarnya habis (`A02`, `978-1` saat stok `0`) | Buku sedang dipinjam / stok habis | `BukuSedangDipinjamException` | `Buku 'Pemrograman Berorientasi Objek' (ISBN 978-1) sedang dipinjam (stok habis).` |
| 4  | Anggota meminjam buku ke-4 saat sudah memegang 3 buku aktif (`A01`, `978-4`) | Batas pinjam maksimum tercapai | `BatasPinjamTerlampauiException` | `Anggota A01 telah mencapai batas pinjam maksimum (3 buku).` |
| 5  | Membuat objek `Buku` dengan jumlah eksemplar negatif (mis. `-2`) | Stok awal tidak valid | `IllegalArgumentException` | `Jumlah eksemplar tidak boleh negatif: -2` |
| 6  | Menambah bab buku dengan nomor bab `0` atau negatif (mis. `tambahBab(0, "Pendahuluan")`) | Nomor bab tidak valid | `IllegalArgumentException` | `Nomor bab harus lebih dari 0: 0` |
| 7  | Membuat objek `Anggota` dengan nomor anggota atau nama kosong / hanya spasi (`"   "`) | Masukan anggota tidak valid | `IllegalArgumentException` | `Nomor anggota tidak boleh kosong.` / `Nama anggota tidak boleh kosong.` |
| 8  | Mengembalikan buku yang tidak sedang dipinjam / sebelum meminjam (`kembalikan("2025001", "PBO-001")`) | Peminjaman aktif tidak ditemukan | `IllegalStateException` | `Peminjaman aktif tidak ditemukan untuk 2025001 / PBO-001` |
| 9  | Mengembalikan transaksi peminjaman yang sudah berstatus kembali (panggil `kembalikan()` dua kali) | Status peminjaman sudah selesai | `IllegalStateException` | `Peminjaman ini sudah dikembalikan.` |
| 10 | Mengembalikan buku dengan tanggal kembali sebelum tanggal pinjam (`tanggalKembali < tanggalPinjam`) | Urutan tanggal tidak valid | `IllegalArgumentException` | `Tanggal kembali tidak valid.` |
| 11 | Memanggil `tambahKoleksi(null)` atau `daftarkanAnggota(null)` pada service | Argumen objek bernilai `null` | `IllegalArgumentException` | `Buku tidak boleh null.` / `Anggota tidak boleh null.` |
| 12 | Meminjam buku yang sama (`978-1`) dua kali berturut-turut saat stok hanya `1` | Stok sudah habis pada peminjaman kedua | `BukuSedangDipinjamException` | `Buku 'Pemrograman Berorientasi Objek' (ISBN 978-1) sedang dipinjam (stok habis).` |

---

## Jawaban Pertanyaan

### 1. Perbedaan Kesalahan Pengguna dan Kesalahan Pemrogram
* **Kesalahan pengguna (domain / permintaan tidak sah):** Skenario **1, 2, 3, 4, 8, 9, 10, dan 12**. Pengguna memasukkan ID/ISBN yang tidak ada, mencoba meminjam buku yang stoknya habis, melewati batas pinjam 3 buku, atau mengembalikan buku yang belum/sudah dikembalikan. Kegagalan ini **wajar terjadi saat aplikasi berjalan** dan perlu dikembalikan sebagai informasi yang jelas ke pemanggil/pengguna, sehingga ditangani dengan ***custom domain exception*** (`PerpustakaanException` dan turunannya) yang membawa data terstruktur (`isbn`, `idAnggota`, `judul`, `batas`) agar mudah ditampilkan atau diubah menjadi respons HTTP (mis. 404/409).
* **Kesalahan pemrogram (pelanggaran kontrak kode):** Skenario **5, 6, 7, dan 11** (meneruskan `null`, string kosong, atau angka negatif langsung ke konstruktor/method karena belum tervalidasi sebelumnya). Untuk kasus seperti ini digunakan **exception bawaan Java/PHP** (`IllegalArgumentException` / `InvalidArgumentException` atau `IllegalStateException` / `LogicException`), karena tidak perlu ditangani sebagai aturan bisnis khusus oleh pengguna akhir melainkan diperbaiki di sisi kode pemanggil.

### 2. Pilihan `PerpustakaanException` dari `RuntimeException` (Unchecked) vs `Exception` (Checked)
`PerpustakaanException` diturunkan dari **`RuntimeException` (unchecked exception)** karena:
1. Kegagalan seperti buku tidak ditemukan, anggota belum terdaftar, atau batas pinjam terlampaui menandakan **permintaan yang tidak sah**, bukan gangguan eksternal di luar kendali program seperti berkas hilang atau jaringan terputus (*I/O*).
2. Kode pemanggil di lapisan atas maupun *unit test* tidak dipaksa menulis `throws` atau `try-catch` berulang-ulang di setiap method, sehingga alur kode tetap bersih dan mudah dibaca.
3. Dengan tetap memiliki satu induk bersama (`PerpustakaanException`), pemanggil tetap dapat menangkap **seluruh kegagalan domain sekaligus** dalam satu blok `catch (PerpustakaanException e)` tanpa ikut menelan *bug* lain seperti `NullPointerException`.
4. Di sisi PHP, bahasa tidak mengenal *checked exception* sehingga seluruh exception pada dasarnya setara dengan *unchecked* di Java — pendokumentasian lewat `@throws` di PHPDoc menjadi pengganti pengingat kompilator.

### 3. Yang Terjadi Saat Menggunakan Blok `catch` Kosong (*Swallowing Exception*)
Jika sebuah blok `catch (PerpustakaanException e) {}` dibiarkan kosong saat menjalankan skenario gagal (misalnya meminjam ISBN `XXX-9` atau buku yang stoknya habis):
* **Tidak ada pesan error dan tidak ada *stack trace* yang muncul** — program terlihat seolah-olah berjalan normal hingga selesai.
* **Kegagalan menjadi tersembunyi (*silent failure*)**: peminjaman sebenarnya gagal dan stok tidak berkurang, tetapi pengguna atau *tester* tidak tahu alasannya sehingga proses *debugging* menjadi jauh lebih sulit karena gejala baru terlihat di tahap berikutnya (misalnya data stok/peminjaman tidak sesuai harapan).
## Petunjuk mencari skenario

Jangan hanya memikirkan kegagalan yang "wajar". Cari juga yang aneh:

- Masukan pengguna: huruf saat diminta angka, masukan kosong, spasi saja,
  angka negatif, angka sangat besar.
- Keadaan data: anggota belum terdaftar, buku belum terdaftar, eksemplar habis,
  batas pinjam tercapai, mengembalikan buku yang tidak sedang dipinjam.
- Urutan operasi: mengembalikan sebelum meminjam, meminjam buku yang sama
  dua kali oleh anggota yang sama.
- Sumber daya: berkas ekspor tidak dapat ditulis.

## Pertanyaan yang harus dijawab di bawah tabel

1. Mana di antara skenario Anda yang menandakan **kesalahan pengguna**, dan
   mana yang menandakan **kesalahan pemrogram**? Bagaimana perbedaan itu
   memengaruhi pilihan jenis exception-nya?

2. Anda memilih PerpustakaanException diturunkan dari RuntimeException atau
   dari Exception? Tuliskan alasannya.

3. (Setelah Latihan) Ceritakan apa yang terjadi ketika Anda membuat satu blok
   catch kosong dengan sengaja, lalu menjalankan skenario yang gagal.
