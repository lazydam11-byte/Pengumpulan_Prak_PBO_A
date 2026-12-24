package id.ac.univpancasila.perpustakaan;

import id.ac.univpancasila.perpustakaan.model.Anggota;
import id.ac.univpancasila.perpustakaan.model.Buku;
import id.ac.univpancasila.perpustakaan.model.Peminjaman;
import id.ac.univpancasila.perpustakaan.service.PerpustakaanService;
import id.ac.univpancasila.perpustakaan.util.Format;

public class App {

    public static void main(String[] args) {
        PerpustakaanService service = new PerpustakaanService();

        Buku buku = new Buku("PBO-001", "Pemrograman Berorientasi Objek", "A. W. Pribadi", 3);
        buku.tambahBab(1, "Paradigma Objek");
        buku.tambahBab(2, "Enkapsulasi");
        buku.tambahBab(3, "Pewarisan dan Polimorfisme");

        Anggota anggota = new Anggota("2025001", "Ani Lestari");

        service.tambahKoleksi(buku);
        service.daftarkanAnggota(anggota);

        System.out.println("=== Peminjaman ===");
        Peminjaman p = service.pinjam("2025001", "PBO-001");
        System.out.println("  " + p);
        System.out.println("  Sisa stok: " + buku.getJumlahEksemplar());

        System.out.println();
        System.out.println("=== Output JSON (via Gson) ===");
        System.out.println(Format.keJson(p));

        System.out.println();
        System.out.println("=== Pengembalian ===");
        service.kembalikan("2025001", "PBO-001");
        System.out.println("  " + p);
        System.out.println("  Stok kembali: " + buku.getJumlahEksemplar());
    }
}
