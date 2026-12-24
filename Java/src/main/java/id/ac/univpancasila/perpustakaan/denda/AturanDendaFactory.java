package id.ac.univpancasila.perpustakaan.denda;

import java.util.Locale;

public final class AturanDendaFactory {

    private AturanDendaFactory() {
    }

    public static AturanDenda untuk(String jenisAnggota) {
        if (jenisAnggota == null || jenisAnggota.isBlank()) {
            throw new IllegalArgumentException("Jenis anggota tidak boleh null atau kosong.");
        }

        return switch (jenisAnggota.trim().toLowerCase(Locale.ROOT)) {
            case "mahasiswa" ->
                new DendaMahasiswa();
            case "dosen" ->
                new DendaDosen();
            case "kehormatan", "bebas" ->
                new DendaBebas();
            case "alumni" ->
                new DendaAlumni();
            default ->
                throw new IllegalArgumentException(
                        "Jenis anggota tidak dikenal: " + jenisAnggota
                );
        };
    }
}
