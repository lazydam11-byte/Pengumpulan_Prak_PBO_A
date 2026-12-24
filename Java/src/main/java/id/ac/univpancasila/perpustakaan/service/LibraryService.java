package id.ac.univpancasila.perpustakaan.service;

import java.util.HashMap;
import java.util.List;
import java.util.Map;

import id.ac.univpancasila.perpustakaan.denda.AturanDenda;
import id.ac.univpancasila.perpustakaan.exception.AnggotaTidakDitemukanException;
import id.ac.univpancasila.perpustakaan.exception.BatasPinjamTerlampauiException;
import id.ac.univpancasila.perpustakaan.exception.BukuSedangDipinjamException;
import id.ac.univpancasila.perpustakaan.exception.BukuTidakDitemukanException;
import id.ac.univpancasila.perpustakaan.model.Buku;
import id.ac.univpancasila.perpustakaan.repository.BookRepository;

/**
 * Hasil refactoring LibraryServiceKotor dengan guard clause, custom exception,
 * Dependency Injection BookRepository (DIP), dan Strategy AturanDenda (OCP).
 */
public class LibraryService {

    public static final int BATAS_PINJAM = 3;

    private final BookRepository bookRepository;
    private final Map<String, Integer> pinjaman = new HashMap<>();

    public LibraryService(BookRepository bookRepository) {
        if (bookRepository == null) {
            throw new IllegalArgumentException("BookRepository tidak boleh null.");
        }
        this.bookRepository = bookRepository;
    }

    public void tambahBuku(Buku buku) {
        if (buku == null) {
            throw new IllegalArgumentException("Buku tidak boleh null.");
        }
        bookRepository.simpan(buku);
    }

    public void daftarkanAnggota(String idAnggota) {
        if (idAnggota == null || idAnggota.isBlank()) {
            throw new IllegalArgumentException("ID anggota tidak boleh null atau kosong.");
        }
        pinjaman.putIfAbsent(idAnggota, 0);
    }

    public void pinjam(String idAnggota, String isbn) {
        if (!pinjaman.containsKey(idAnggota)) {
            throw new AnggotaTidakDitemukanException(idAnggota);
        }

        Buku buku = bookRepository.cariByIsbn(isbn)
                .orElseThrow(() -> new BukuTidakDitemukanException(isbn));

        if (!buku.tersedia()) {
            throw new BukuSedangDipinjamException(buku.getNomorInduk(), buku.getJudul());
        }

        if (pinjaman.get(idAnggota) >= BATAS_PINJAM) {
            throw new BatasPinjamTerlampauiException(idAnggota, BATAS_PINJAM);
        }

        bookRepository.kurangiStok(buku);
        pinjaman.put(idAnggota, pinjaman.get(idAnggota) + 1);
    }

    public List<Buku> daftarBuku() {
        return bookRepository.cariSemua();
    }

    public int sisaEksemplar(String isbn) {
        return bookRepository.cariByIsbn(isbn)
                .map(Buku::getJumlahEksemplar)
                .orElse(0);
    }

    public double hitungDenda(AturanDenda aturanDenda, int hariTerlambat) {
        if (aturanDenda == null) {
            throw new IllegalArgumentException("Aturan denda tidak boleh null.");
        }
        return aturanDenda.hitung(hariTerlambat);
    }
}
