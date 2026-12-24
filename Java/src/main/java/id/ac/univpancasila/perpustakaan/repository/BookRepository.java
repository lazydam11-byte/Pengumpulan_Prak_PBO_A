package id.ac.univpancasila.perpustakaan.repository;

import java.util.List;
import java.util.Optional;

import id.ac.univpancasila.perpustakaan.model.Buku;

/**
 * Sesi 12 — REPOSITORY PATTERN. Kontrak minimal penyimpanan Buku yang
 * dibutuhkan LibraryService (ISP).
 */
public interface BookRepository {

    void simpan(Buku buku);

    Optional<Buku> cariByIsbn(String isbn);

    List<Buku> cariSemua();

    void kurangiStok(Buku buku);
}
