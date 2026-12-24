package id.ac.univpancasila.perpustakaan.model;

import java.time.LocalDate;

public class Peminjaman {

    private final Anggota anggota;
    private final Buku buku;
    private final LocalDate tanggalPinjam;
    private final LocalDate tanggalJatuhTempo;
    private LocalDate tanggalKembali;

    public Peminjaman(Anggota anggota, Buku buku, LocalDate tanggalPinjam) {
        if (anggota == null || buku == null || tanggalPinjam == null) {
            throw new IllegalArgumentException("Anggota, buku, dan tanggal pinjam tidak boleh null.");
        }
        this.anggota = anggota;
        this.buku = buku;
        this.tanggalPinjam = tanggalPinjam;
        this.tanggalJatuhTempo = tanggalPinjam.plusDays(14);
        this.tanggalKembali = null;
    }

    public boolean sudahKembali() {
        return tanggalKembali != null;
    }

    public void kembalikan(LocalDate tanggal) {
        if (sudahKembali()) {
            throw new IllegalStateException("Peminjaman ini sudah dikembalikan.");
        }
        if (tanggal == null || tanggal.isBefore(tanggalPinjam)) {
            throw new IllegalArgumentException("Tanggal kembali tidak valid.");
        }
        this.tanggalKembali = tanggal;
    }

    public Anggota getAnggota() {
        return anggota;
    }

    public Buku getBuku() {
        return buku;
    }

    public LocalDate getTanggalPinjam() {
        return tanggalPinjam;
    }

    public LocalDate getTanggalJatuhTempo() {
        return tanggalJatuhTempo;
    }

    public LocalDate getTanggalKembali() {
        return tanggalKembali;
    }

    @Override
    public String toString() {
        String status = sudahKembali() ? "Kembali: " + tanggalKembali : "Belum kembali";
        return String.format("%s meminjam '%s' (%s, jatuh tempo %s) [%s]",
                anggota.getNama(), buku.getJudul(), tanggalPinjam, tanggalJatuhTempo, status);
    }
}
