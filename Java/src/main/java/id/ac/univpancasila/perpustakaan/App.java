package id.ac.univpancasila.perpustakaan;

import java.util.Locale;

import id.ac.univpancasila.perpustakaan.denda.AturanDenda;
import id.ac.univpancasila.perpustakaan.denda.AturanDendaFactory;
import id.ac.univpancasila.perpustakaan.exception.AnggotaTidakDitemukanException;
import id.ac.univpancasila.perpustakaan.exception.BatasPinjamTerlampauiException;
import id.ac.univpancasila.perpustakaan.exception.BukuSedangDipinjamException;
import id.ac.univpancasila.perpustakaan.exception.BukuTidakDitemukanException;
import id.ac.univpancasila.perpustakaan.exception.PerpustakaanException;
import id.ac.univpancasila.perpustakaan.model.Anggota;
import id.ac.univpancasila.perpustakaan.model.Buku;
import id.ac.univpancasila.perpustakaan.model.Peminjaman;
import id.ac.univpancasila.perpustakaan.repository.BookRepository;
import id.ac.univpancasila.perpustakaan.repository.InMemoryBookRepository;
import id.ac.univpancasila.perpustakaan.service.LibraryService;
import id.ac.univpancasila.perpustakaan.service.PerpustakaanService;
import id.ac.univpancasila.perpustakaan.util.Format;

public class App {

    public static void main(String[] args) {
        PerpustakaanService service = new PerpustakaanService();

        Buku buku1 = new Buku("PBO-001", "Pemrograman Berorientasi Objek", "A. W. Pribadi", 1);
        buku1.tambahBab(1, "Paradigma Objek");
        buku1.tambahBab(2, "Enkapsulasi");
        Buku buku2 = new Buku("PBO-002", "Struktur Data", "R. Kurniawan", 2);
        Buku buku3 = new Buku("PBO-003", "Basis Data", "S. Lestari", 2);
        Buku buku4 = new Buku("PBO-004", "Jaringan Komputer", "B. Santoso", 2);

        Anggota ani = new Anggota("2025001", "Ani Lestari");
        Anggota budi = new Anggota("2025002", "Budi Hartono");

        service.tambahKoleksi(buku1);
        service.tambahKoleksi(buku2);
        service.tambahKoleksi(buku3);
        service.tambahKoleksi(buku4);
        service.daftarkanAnggota(ani);
        service.daftarkanAnggota(budi);

        // 1. Skenario normal + output JSON (Gson)
        System.out.println("=== Skenario Normal & Output JSON ===");
        Peminjaman p = service.pinjam("2025001", "PBO-001");
        System.out.println("  " + p);
        System.out.println("  Sisa stok PBO-001: " + buku1.getJumlahEksemplar());
        System.out.println(Format.keJson(p));

        // 2. Uji keempat exception domain
        System.out.println("\n=== Uji Exception Domain (PerpustakaanService) ===");
        ujiPinjam(service, "9999999", "PBO-002"); // AnggotaTidakDitemukanException
        ujiPinjam(service, "2025001", "XXX-999"); // BukuTidakDitemukanException
        ujiPinjam(service, "2025002", "PBO-001"); // BukuSedangDipinjamException (stok 0)

        service.pinjam("2025001", "PBO-002");
        service.pinjam("2025001", "PBO-003");
        ujiPinjam(service, "2025001", "PBO-004"); // BatasPinjamTerlampauiException

        // 3. Pengembalian buku
        System.out.println("\n=== Pengembalian ===");
        service.kembalikan("2025001", "PBO-001");
        System.out.println("  " + p);
        System.out.println("  Stok PBO-001 kembali: " + buku1.getJumlahEksemplar());

        // 4. Uji LibraryService dengan InMemoryBookRepository (Sesi 12)
        System.out.println("\n=== Uji LibraryService (BookRepository) ===");
        BookRepository bookRepo = new InMemoryBookRepository();
        LibraryService ls = new LibraryService(bookRepo);
        ls.tambahBuku(new Buku("978-1", "Clean Code", "Robert C. Martin", 1));
        ls.daftarkanAnggota("A01");
        ls.pinjam("A01", "978-1");
        System.out.println("  Pinjam 978-1 berhasil. Sisa stok: " + ls.sisaEksemplar("978-1"));
        try {
            ls.pinjam("A01", "978-1");
        } catch (BukuSedangDipinjamException e) {
            System.out.println("  [Tertangkap] ISBN=" + e.getIsbn()
                    + ", Judul='" + e.getJudul() + "' -> " + e.getMessage());
        }

        // 5. Uji Strategy Pattern Denda (Sesi 12)
        System.out.println("\n=== Uji AturanDenda (Strategy & Factory) ===");
        int hariTerlambat = 4;
        Locale id = Locale.forLanguageTag("id-ID");
        for (String jenis : new String[]{"mahasiswa", "dosen", "kehormatan", "alumni"}) {
            AturanDenda aturan = AturanDendaFactory.untuk(jenis);
            System.out.printf(id, "  %-28s -> %d hari: Rp%,.0f%n",
                    aturan.nama(), hariTerlambat, ls.hitungDenda(aturan, hariTerlambat));
        }
        try {
            AturanDendaFactory.untuk("umum");
        } catch (IllegalArgumentException e) {
            System.out.println("  [Jenis tidak dikenal] " + e.getMessage());
        }
    }

    private static void ujiPinjam(PerpustakaanService service, String idAnggota, String nomorInduk) {
        try {
            service.pinjam(idAnggota, nomorInduk);
        } catch (AnggotaTidakDitemukanException e) {
            System.out.println("  [AnggotaTidakDitemukan] ID=" + e.getIdAnggota() + " -> " + e.getMessage());
        } catch (BukuTidakDitemukanException e) {
            System.out.println("  [BukuTidakDitemukan] ISBN=" + e.getIsbn() + " -> " + e.getMessage());
        } catch (BukuSedangDipinjamException e) {
            System.out.println("  [BukuSedangDipinjam] ISBN=" + e.getIsbn()
                    + ", Judul='" + e.getJudul() + "' -> " + e.getMessage());
        } catch (BatasPinjamTerlampauiException e) {
            System.out.println("  [BatasPinjam] ID=" + e.getIdAnggota()
                    + ", Batas=" + e.getBatas() + " -> " + e.getMessage());
        } catch (PerpustakaanException e) {
            System.out.println("  [PerpustakaanException] " + e.getMessage());
        }
    }
}
