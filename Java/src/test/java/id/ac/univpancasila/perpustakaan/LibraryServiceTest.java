package id.ac.univpancasila.perpustakaan;

import id.ac.univpancasila.perpustakaan.denda.AturanDenda;
import id.ac.univpancasila.perpustakaan.denda.AturanDendaFactory;
import id.ac.univpancasila.perpustakaan.exception.AnggotaTidakDitemukanException;
import id.ac.univpancasila.perpustakaan.exception.BatasPinjamTerlampauiException;
import id.ac.univpancasila.perpustakaan.exception.BukuSedangDipinjamException;
import id.ac.univpancasila.perpustakaan.exception.BukuTidakDitemukanException;
import id.ac.univpancasila.perpustakaan.model.Buku;
import id.ac.univpancasila.perpustakaan.repository.BookRepository;
import id.ac.univpancasila.perpustakaan.repository.InMemoryBookRepository;
import id.ac.univpancasila.perpustakaan.service.LibraryService;

import java.util.List;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;

import static org.junit.jupiter.api.Assertions.*;

class LibraryServiceTest {

    private BookRepository repo;
    private LibraryService service;

    @BeforeEach
    void siapkan() {
        repo = new InMemoryBookRepository();
        service = new LibraryService(repo);
        service.tambahBuku(new Buku("978-1", "Clean Code", "Robert C. Martin", 1));
        service.tambahBuku(new Buku("978-2", "Struktur Data", "R. Kurniawan", 2));
        service.tambahBuku(new Buku("978-3", "Basis Data", "S. Lestari", 2));
        service.tambahBuku(new Buku("978-4", "Jaringan Komputer", "B. Santoso", 2));
        service.daftarkanAnggota("A01");
        service.daftarkanAnggota("A02");
    }

    @Test
    @DisplayName("Pinjam normal mengurangi stok buku melalui BookRepository")
    void pinjamMengurangiStokMelaluiRepository() {
        service.pinjam("A01", "978-1");

        assertEquals(0, service.sisaEksemplar("978-1"));
        assertEquals(0, repo.cariByIsbn("978-1").orElseThrow().getJumlahEksemplar());
    }

    @Test
    @DisplayName("Pinjam oleh anggota belum terdaftar melemparkan AnggotaTidakDitemukanException")
    void pinjamAnggotaTidakTerdaftar() {
        assertThrows(AnggotaTidakDitemukanException.class, () -> service.pinjam("Z99", "978-2"));
    }

    @Test
    @DisplayName("Pinjam ISBN tidak terdaftar melemparkan BukuTidakDitemukanException")
    void pinjamBukuTidakTerdaftar() {
        assertThrows(BukuTidakDitemukanException.class, () -> service.pinjam("A01", "XXX-9"));
    }

    @Test
    @DisplayName("Pinjam buku stok habis melemparkan BukuSedangDipinjamException")
    void pinjamBukuStokHabis() {
        service.pinjam("A01", "978-1");

        assertThrows(BukuSedangDipinjamException.class, () -> service.pinjam("A02", "978-1"));
    }

    @Test
    @DisplayName("Pinjam melebihi batas maksimum melemparkan BatasPinjamTerlampauiException")
    void pinjamMelebihiBatas() {
        service.pinjam("A01", "978-1");
        service.pinjam("A01", "978-2");
        service.pinjam("A01", "978-3");

        assertThrows(BatasPinjamTerlampauiException.class, () -> service.pinjam("A01", "978-4"));
    }

    @Test
    @DisplayName("daftarBuku dari InMemoryBookRepository tidak dapat diubah dari luar")
    void daftarBukuTidakBisaDiubahDariLuar() {
        List<Buku> semua = service.daftarBuku();

        assertThrows(
                UnsupportedOperationException.class,
                () -> semua.add(new Buku("978-5", "Refactoring", "Martin Fowler", 1))
        );
    }

    @Test
    @DisplayName("Perhitungan denda mengikuti strategi masing-masing jenis anggota")
    void hitungDendaSesuaiStrategi() {
        AturanDenda mahasiswa = AturanDendaFactory.untuk("mahasiswa");
        AturanDenda dosen = AturanDendaFactory.untuk("dosen");
        AturanDenda kehormatan = AturanDendaFactory.untuk("kehormatan");
        AturanDenda alumni = AturanDendaFactory.untuk("alumni");

        assertEquals(3_000.0, service.hitungDenda(mahasiswa, 3));
        assertEquals(1_500.0, service.hitungDenda(dosen, 3));
        assertEquals(0.0, service.hitungDenda(kehormatan, 3));
        assertEquals(2_250.0, service.hitungDenda(alumni, 3));
    }

    @Test
    @DisplayName("Hari keterlambatan negatif dianggap nol pada seluruh aturan berbayar")
    void hariTerlambatNegatifDianggapNol() {
        assertEquals(0.0, service.hitungDenda(AturanDendaFactory.untuk("mahasiswa"), -4));
        assertEquals(0.0, service.hitungDenda(AturanDendaFactory.untuk("dosen"), -1));
        assertEquals(0.0, service.hitungDenda(AturanDendaFactory.untuk("alumni"), -2));
    }

    @Test
    @DisplayName("AturanDendaFactory menolak jenis anggota tidak dikenal atau kosong")
    void factoryMenolakJenisTidakDikenal() {
        assertThrows(IllegalArgumentException.class, () -> AturanDendaFactory.untuk("umum"));
        assertThrows(IllegalArgumentException.class, () -> AturanDendaFactory.untuk("   "));
    }
}
