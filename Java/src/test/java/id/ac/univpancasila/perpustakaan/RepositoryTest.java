package id.ac.univpancasila.perpustakaan;

import java.util.List;
import java.util.Optional;

import static org.junit.jupiter.api.Assertions.assertEquals;
import static org.junit.jupiter.api.Assertions.assertFalse;
import static org.junit.jupiter.api.Assertions.assertThrows;
import static org.junit.jupiter.api.Assertions.assertTrue;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;

import id.ac.univpancasila.perpustakaan.RepositoryTest.Buku;

/**
 * Sesi 11 — unit test pertama Anda.
 *
 * Letakkan berkas ini di src/test/java/id/ac/univpancasila/perpustakaan/
 * Jalankan dengan: mvn test
 *
 * Konvensi Maven: hanya berkas di src/test/java yang bernama *Test yang akan
 * dijalankan sebagai pengujian.
 */
class RepositoryTest {

    /**
     * Objek sederhana untuk diuji.
     */
    record Buku(String isbn, String judul) {}

    private Repository<Buku> repo;

    @BeforeEach
    void siapkan() {
        // Dijalankan ulang sebelum SETIAP pengujian, sehingga tiap uji
        // berangkat dari keadaan yang bersih dan tidak saling memengaruhi.
        repo = new Repository<>(Buku::isbn);
    }

    @Test
    @DisplayName("Item yang disimpan dapat ditemukan kembali")
    void simpanLaluTemukan() {
        repo.simpan(new Buku("978-1", "PBO"));

        // TODO 1: pastikan cariById("978-1") berisi nilai,
        //         dan judulnya "PBO".
        //         Petunjuk: assertTrue(...isPresent()) dan assertEquals(...)
        Optional<Buku> hasil = repo.cariById("978-1");
        assertTrue(hasil.isPresent());
        assertEquals("PBO", hasil.get().judul());
    }

    @Test
    @DisplayName("Mencari id yang tidak ada mengembalikan Optional kosong")
    void cariYangTidakAda() {
        // TODO 2
        Optional<Buku> hasil = repo.cariById("TIDAK-ADA");
        assertTrue(hasil.isEmpty());
    }

    @Test
    @DisplayName("Item yang dihapus tidak dapat ditemukan lagi")
    void hapusItem() {
        repo.simpan(new Buku("978-1", "PBO"));
        // TODO 3
        assertTrue(repo.hapus("978-1"));
        assertTrue(repo.cariById("978-1").isEmpty());
        assertEquals(0, repo.jumlah());
    }

    @Test
    @DisplayName("Repository baru berisi nol item")
    void repositoryKosong() {
        // TODO 4
        assertEquals(0, repo.jumlah());
        assertTrue(repo.cariSemua().isEmpty());
    }

    @Test
    @DisplayName("Koleksi yang dikembalikan cariSemua tidak dapat diubah dari luar")
    void koleksiTidakBocor() {
        repo.simpan(new Buku("978-1", "PBO"));

        // TODO 5: pastikan memanggil .add(...) pada hasil cariSemua()
        //         melemparkan UnsupportedOperationException.
        //         Petunjuk: assertThrows(UnsupportedOperationException.class, () -> ...)
        List<Buku> semua = repo.cariSemua();
        assertThrows(
                UnsupportedOperationException.class,
                () -> semua.add(new Buku("978-2", "Struktur Data"))
        );
    }

    // TODO 6: tambahkan minimal TIGA pengujian lagi dari daftar skenario
    //         yang Anda susun pada sesi 10, termasuk satu yang memastikan
    //         exception yang benar dilemparkan.
    @Test
    @DisplayName("Menyimpan item null melemparkan IllegalArgumentException")
    void simpanItemNullMelemparException() {
        assertThrows(IllegalArgumentException.class, () -> repo.simpan(null));
    }

    @Test
    @DisplayName("Menyimpan item dengan kunci kosong atau spasi melemparkan IllegalArgumentException")
    void simpanKunciKosongMelemparException() {
        assertThrows(IllegalArgumentException.class, () -> repo.simpan(new Buku("", "Tanpa ISBN")));
        assertThrows(IllegalArgumentException.class, () -> repo.simpan(new Buku("   ", "ISBN Spasi")));
    }

    @Test
    @DisplayName("Menghapus id yang tidak ada atau sudah dihapus mengembalikan false")
    void hapusIdTidakAdaMengembalikanFalse() {
        assertFalse(repo.hapus("XXX-999"));

        repo.simpan(new Buku("978-1", "PBO"));
        assertTrue(repo.hapus("978-1"));
        assertFalse(repo.hapus("978-1"));
    }

    @Test
    @DisplayName("Menyimpan item dengan kunci yang sama memperbarui data tanpa menambah jumlah")
    void simpanIdSamaMemperbaruiData() {
        repo.simpan(new Buku("978-1", "PBO Lama"));
        repo.simpan(new Buku("978-1", "PBO Baru"));

        assertEquals(1, repo.jumlah());
        assertEquals("PBO Baru", repo.cariById("978-1").orElseThrow().judul());
    }
}
