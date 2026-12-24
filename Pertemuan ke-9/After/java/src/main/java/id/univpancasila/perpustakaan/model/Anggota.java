package id.ac.univpancasila.perpustakaan.model;

public class Anggota {

    public static final int MAKS_PINJAM = 3;

    private final String nomorAnggota;
    private final String nama;

    public Anggota(String nomorAnggota, String nama) {
        if (nomorAnggota == null || nomorAnggota.isBlank()) {
            throw new IllegalArgumentException("Nomor anggota tidak boleh kosong.");
        }
        if (nama == null || nama.isBlank()) {
            throw new IllegalArgumentException("Nama anggota tidak boleh kosong.");
        }
        this.nomorAnggota = nomorAnggota;
        this.nama = nama;
    }

    public String getNomorAnggota() {
        return nomorAnggota;
    }

    public String getNama() {
        return nama;
    }

    @Override
    public String toString() {
        return nomorAnggota + " - " + nama;
    }
}
