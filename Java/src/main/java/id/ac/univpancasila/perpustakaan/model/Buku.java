package id.ac.univpancasila.perpustakaan.model;

import java.util.ArrayList;
import java.util.List;

public class Buku {

    private final String nomorInduk;
    private final String judul;
    private final String penulis;
    private int jumlahEksemplar;
    private final List<Bab> bab = new ArrayList<>();

    public Buku(String nomorInduk, String judul, String penulis, int jumlahEksemplar) {
        if (nomorInduk == null || nomorInduk.isBlank()) {
            throw new IllegalArgumentException("Nomor induk tidak boleh kosong.");
        }
        if (judul == null || judul.isBlank()) {
            throw new IllegalArgumentException("Judul tidak boleh kosong.");
        }
        if (penulis == null || penulis.isBlank()) {
            throw new IllegalArgumentException("Penulis tidak boleh kosong.");
        }
        if (jumlahEksemplar < 0) {
            throw new IllegalArgumentException(
                    "Jumlah eksemplar tidak boleh negatif: " + jumlahEksemplar
            );
        }
        this.nomorInduk = nomorInduk;
        this.judul = judul;
        this.penulis = penulis;
        this.jumlahEksemplar = jumlahEksemplar;
    }

    public void tambahBab(int nomor, String judulBab) {
        if (nomor <= 0) {
            throw new IllegalArgumentException("Nomor bab harus lebih dari 0: " + nomor);
        }
        if (judulBab == null || judulBab.isBlank()) {
            throw new IllegalArgumentException("Judul bab tidak boleh kosong.");
        }
        bab.add(new Bab(nomor, judulBab));
    }

    public List<Bab> getBab() {
        return List.copyOf(bab);
    }

    public boolean tersedia() {
        return jumlahEksemplar > 0;
    }

    public void kurangiStok() {
        if (jumlahEksemplar <= 0) {
            throw new IllegalStateException("Stok buku sudah habis: " + judul);
        }
        jumlahEksemplar--;
    }

    public void tambahStok() {
        jumlahEksemplar++;
    }

    public String getNomorInduk() {
        return nomorInduk;
    }

    public String getJudul() {
        return judul;
    }

    public String getPenulis() {
        return penulis;
    }

    public int getJumlahEksemplar() {
        return jumlahEksemplar;
    }

    @Override
    public String toString() {
        return String.format("%-32s %-16s [%d eks, %d bab]",
                judul, penulis, jumlahEksemplar, bab.size());
    }

    public static final class Bab {

        private final int nomor;
        private final String judul;

        private Bab(int nomor, String judul) {
            this.nomor = nomor;
            this.judul = judul;
        }

        public int getNomor() {
            return nomor;
        }

        public String getJudul() {
            return judul;
        }

        @Override
        public String toString() {
            return "Bab " + nomor + ": " + judul;
        }
    }
}
