
import id.ac.univpancasila.perpustakaan.exception.AnggotaTidakDitemukanException;
import id.ac.univpancasila.perpustakaan.exception.BatasPinjamTerlampauiException;
import id.ac.univpancasila.perpustakaan.exception.BukuSedangDipinjamException;
import id.ac.univpancasila.perpustakaan.exception.BukuTidakDitemukanException;
import id.ac.univpancasila.perpustakaan.exception.PerpustakaanException;

public class Main {

    public static void main(String[] args) {
        LibraryService service = new LibraryService();
        service.tambahBuku("978-1", "Pemrograman Berorientasi Objek", 1);
        service.tambahBuku("978-2", "Struktur Data", 2);
        service.tambahBuku("978-3", "Basis Data", 2);
        service.tambahBuku("978-4", "Jaringan Komputer", 2);

        service.daftarkanAnggota("A01");
        service.daftarkanAnggota("A02");

        // Skenario normal
        service.pinjam("A01", "978-1");
        System.out.println("Pinjam normal berhasil. Sisa stok 978-1: " + service.sisaEksemplar("978-1"));

        System.out.println("\n=== Uji Exception Domain ===");
        ujiPinjam(service, "Z99", "978-2"); // AnggotaTidakDitemukanException
        ujiPinjam(service, "A01", "XXX-9"); // BukuTidakDitemukanException
        ujiPinjam(service, "A02", "978-1"); // BukuSedangDipinjamException (stok 0)

        // A01 sudah meminjam 978-1 (1). Tambah 2 buku lagi hingga mencapai batas 3:
        service.pinjam("A01", "978-2");
        service.pinjam("A01", "978-3");
        ujiPinjam(service, "A01", "978-4"); // BatasPinjamTerlampauiException
    }

    private static void ujiPinjam(LibraryService service, String idAnggota, String isbn) {
        try {
            service.pinjam(idAnggota, isbn);
        } catch (AnggotaTidakDitemukanException e) {
            System.out.println("[AnggotaTidakDitemukan] ID=" + e.getIdAnggota() + " -> " + e.getMessage());
        } catch (BukuTidakDitemukanException e) {
            System.out.println("[BukuTidakDitemukan] ISBN=" + e.getIsbn() + " -> " + e.getMessage());
        } catch (BukuSedangDipinjamException e) {
            System.out.println("[BukuSedangDipinjam] ISBN=" + e.getIsbn()
                    + ", Judul='" + e.getJudul() + "' -> " + e.getMessage());
        } catch (BatasPinjamTerlampauiException e) {
            System.out.println("[BatasPinjam] ID=" + e.getIdAnggota()
                    + ", Batas=" + e.getBatas() + " -> " + e.getMessage());
        } catch (PerpustakaanException e) {
            // Induk bersama: selalu diletakkan paling bawah
            System.out.println("[PerpustakaanException] " + e.getMessage());
        }
    }
}
