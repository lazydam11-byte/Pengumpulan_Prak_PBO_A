package model;

import enums.Hari;

public class JadwalHarian {

    private final Hari hari;
    private final String jamMulai;
    private final String jamSelesai;
    private final String kegiatan;
    private final String ruangan;

    public JadwalHarian(Hari hari, String jamMulai, String jamSelesai, String kegiatan, String ruangan) {
        if (hari == null) {
            throw new IllegalArgumentException("Hari tidak boleh null.");
        }
        if (hari.isLibur()) {
            throw new IllegalArgumentException("Tidak dapat menambahkan jadwal pada hari libur (" + hari.getNamaTampilan() + ").");
        }
        if (jamMulai == null || jamMulai.isBlank() || jamSelesai == null || jamSelesai.isBlank()) {
            throw new IllegalArgumentException("Jam mulai dan selesai tidak boleh kosong.");
        }
        if (kegiatan == null || kegiatan.isBlank()) {
            throw new IllegalArgumentException("Nama kegiatan tidak boleh kosong.");
        }
        this.hari = hari;
        this.jamMulai = jamMulai;
        this.jamSelesai = jamSelesai;
        this.kegiatan = kegiatan;
        this.ruangan = (ruangan == null || ruangan.isBlank()) ? "-" : ruangan;
    }

    public Hari getHari() {
        return hari;
    }

    public String getJamMulai() {
        return jamMulai;
    }

    public String getJamSelesai() {
        return jamSelesai;
    }

    public String getKegiatan() {
        return kegiatan;
    }

    public String getRuangan() {
        return ruangan;
    }

    @Override
    public String toString() {
        return String.format("%s - %s | %s (Ruang: %s)", jamMulai, jamSelesai, kegiatan, ruangan);
    }
}
