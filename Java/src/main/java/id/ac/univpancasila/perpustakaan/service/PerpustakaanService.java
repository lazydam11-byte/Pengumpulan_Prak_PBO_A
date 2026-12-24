package id.ac.univpancasila.perpustakaan.service;

import java.time.LocalDate;
import java.util.ArrayList;
import java.util.List;

import id.ac.univpancasila.perpustakaan.exception.AnggotaTidakDitemukanException;
import id.ac.univpancasila.perpustakaan.exception.BatasPinjamTerlampauiException;
import id.ac.univpancasila.perpustakaan.exception.BukuSedangDipinjamException;
import id.ac.univpancasila.perpustakaan.exception.BukuTidakDitemukanException;
import id.ac.univpancasila.perpustakaan.model.Anggota;
import id.ac.univpancasila.perpustakaan.model.Buku;
import id.ac.univpancasila.perpustakaan.model.Peminjaman;

public class PerpustakaanService {

    private final List<Buku> koleksi = new ArrayList<>();
    private final List<Anggota> daftarAnggota = new ArrayList<>();
    private final List<Peminjaman> daftarPeminjaman = new ArrayList<>();

    public void tambahKoleksi(Buku buku) {
        if (buku == null) {
            throw new IllegalArgumentException("Buku tidak boleh null.");
        }
        koleksi.add(buku);
    }

    public void daftarkanAnggota(Anggota anggota) {
        if (anggota == null) {
            throw new IllegalArgumentException("Anggota tidak boleh null.");
        }
        daftarAnggota.add(anggota);
    }

    public Buku cariKoleksi(String nomorInduk) {
        if (nomorInduk == null || nomorInduk.isBlank()) {
            return null;
        }
        for (Buku b : koleksi) {
            if (b.getNomorInduk().equals(nomorInduk)) {
                return b;
            }
        }
        return null;
    }

    public Anggota cariAnggota(String nomorAnggota) {
        if (nomorAnggota == null || nomorAnggota.isBlank()) {
            return null;
        }
        for (Anggota a : daftarAnggota) {
            if (a.getNomorAnggota().equals(nomorAnggota)) {
                return a;
            }
        }
        return null;
    }

    public Peminjaman pinjam(String nomorAnggota, String nomorInduk) {
        Anggota anggota = cariAnggota(nomorAnggota);
        if (anggota == null) {
            throw new AnggotaTidakDitemukanException(nomorAnggota);
        }

        Buku buku = cariKoleksi(nomorInduk);
        if (buku == null) {
            throw new BukuTidakDitemukanException(nomorInduk);
        }

        if (!buku.tersedia()) {
            throw new BukuSedangDipinjamException(buku.getNomorInduk(), buku.getJudul());
        }

        long pinjamAktif = daftarPeminjaman.stream()
                .filter(p -> !p.sudahKembali()
                        && p.getAnggota().getNomorAnggota().equals(nomorAnggota))
                .count();
        if (pinjamAktif >= Anggota.MAKS_PINJAM) {
            throw new BatasPinjamTerlampauiException(nomorAnggota, Anggota.MAKS_PINJAM);
        }

        buku.kurangiStok();
        Peminjaman peminjaman = new Peminjaman(anggota, buku, LocalDate.now());
        daftarPeminjaman.add(peminjaman);
        return peminjaman;
    }

    public void kembalikan(String nomorAnggota, String nomorInduk) {
        for (Peminjaman p : daftarPeminjaman) {
            if (!p.sudahKembali()
                    && p.getAnggota().getNomorAnggota().equals(nomorAnggota)
                    && p.getBuku().getNomorInduk().equals(nomorInduk)) {
                p.kembalikan(LocalDate.now());
                p.getBuku().tambahStok();
                return;
            }
        }
        throw new IllegalStateException(
                "Peminjaman aktif tidak ditemukan untuk " + nomorAnggota + " / " + nomorInduk
        );
    }

    public List<Buku> getKoleksi() {
        return List.copyOf(koleksi);
    }

    public List<Peminjaman> getPeminjaman() {
        return List.copyOf(daftarPeminjaman);
    }
}
