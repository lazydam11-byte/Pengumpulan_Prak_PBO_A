package id.ac.univpancasila.perpustakaan.repository;

import id.ac.univpancasila.perpustakaan.model.Buku;

import java.util.LinkedHashMap;
import java.util.List;
import java.util.Map;
import java.util.Optional;

/**
 * Implementasi in-memory dari BookRepository untuk latihan dan pengujian.
 */
public class InMemoryBookRepository implements BookRepository {

    private final Map<String, Buku> data = new LinkedHashMap<>();

    @Override
    public void simpan(Buku buku) {
        if (buku == null) {
            throw new IllegalArgumentException("Buku tidak boleh null.");
        }
        String isbn = buku.getNomorInduk();
        if (isbn == null || isbn.isBlank()) {
            throw new IllegalArgumentException("ISBN / nomor induk buku tidak boleh kosong.");
        }
        data.put(isbn, buku);
    }

    @Override
    public Optional<Buku> cariByIsbn(String isbn) {
        if (isbn == null || isbn.isBlank()) {
            return Optional.empty();
        }
        return Optional.ofNullable(data.get(isbn));
    }

    @Override
    public List<Buku> cariSemua() {
        return List.copyOf(data.values());
    }

    @Override
    public void kurangiStok(Buku buku) {
        if (buku == null) {
            throw new IllegalArgumentException("Buku tidak boleh null.");
        }
        Buku tersimpan = data.get(buku.getNomorInduk());
        if (tersimpan == null) {
            throw new IllegalArgumentException(
                    "Buku dengan ISBN/nomor induk " + buku.getNomorInduk() + " tidak ditemukan."
            );
        }
        tersimpan.kurangiStok();
    }
}
