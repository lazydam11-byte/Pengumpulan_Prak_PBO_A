package id.ac.univpancasila.perpustakaan;

import java.util.List;
import java.util.Optional;

public class Main {

    record Buku(String isbn, String judul) {}

    private static int lulus = 0;
    private static int gagal = 0;

    public static void main(String[] args) {
        Repository<Buku> repo = new Repository<>(Buku::isbn);

        System.out.println("=== Pengujian Manual Repository<Buku> ===");

        // 1. Repository kosong
        cek("Repository baru berisi 0 item",
                repo.jumlah() == 0 && repo.cariSemua().isEmpty());

        // 2. Simpan lalu temukan
        repo.simpan(new Buku("978-1", "Pemrograman Berorientasi Objek"));
        repo.simpan(new Buku("978-2", "Struktur Data"));
        Optional<Buku> ditemukan = repo.cariById("978-1");
        cek("Simpan lalu cariById menemukan judul yang sesuai",
                ditemukan.isPresent()
                && ditemukan.get().judul().equals("Pemrograman Berorientasi Objek")
                && repo.jumlah() == 2);

        // 3. Cari ID yang tidak ada
        cek("Cari ID tidak ada mengembalikan Optional kosong",
                repo.cariById("TIDAK-ADA").isEmpty());

        // 4. Simpan ID sama memperbarui data
        repo.simpan(new Buku("978-1", "PBO Edisi Revisi"));
        cek("Simpan ID sama memperbarui data tanpa menambah jumlah",
                repo.jumlah() == 2
                && repo.cariById("978-1").orElseThrow().judul().equals("PBO Edisi Revisi"));

        // 5. Koleksi cariSemua() tidak bisa diubah dari luar
        List<Buku> semua = repo.cariSemua();
        cekException("cariSemua() menolak modifikasi dari luar",
                UnsupportedOperationException.class,
                () -> semua.add(new Buku("978-3", "Basis Data")));

        // 6. Validasi input null dan kunci kosong/spasi
        cekException("simpan(null) melempar IllegalArgumentException",
                IllegalArgumentException.class,
                () -> repo.simpan(null));
        cekException("simpan dengan ISBN spasi melempar IllegalArgumentException",
                IllegalArgumentException.class,
                () -> repo.simpan(new Buku("   ", "Tanpa ISBN")));

        // 7. Hapus item yang ada & tidak ada
        boolean terhapus = repo.hapus("978-1");
        cek("Hapus item yang ada mengembalikan true dan data hilang",
                terhapus && repo.cariById("978-1").isEmpty() && repo.jumlah() == 1);
        cek("Hapus item yang tidak ada / sudah dihapus mengembalikan false",
                !repo.hapus("978-1") && !repo.hapus("XXX-999"));

        System.out.println("\nHasil: " + lulus + " lulus, " + gagal + " gagal.");
    }

    private static void cek(String nama, boolean kondisi) {
        if (kondisi) {
            lulus++;
            System.out.println("  [LULUS] " + nama);
        } else {
            gagal++;
            System.out.println("  [GAGAL] " + nama);
        }
    }

    private static void cekException(String nama, Class<? extends Throwable> expected, Runnable aksi) {
        try {
            aksi.run();
            gagal++;
            System.out.println("  [GAGAL] " + nama + " (tidak melempar " + expected.getSimpleName() + ")");
        } catch (Throwable e) {
            if (expected.isInstance(e)) {
                lulus++;
                System.out.println("  [LULUS] " + nama + " -> " + e.getClass().getSimpleName()
                        + (e.getMessage() != null ? ": " + e.getMessage() : ""));
            } else {
                gagal++;
                System.out.println("  [GAGAL] " + nama + " (malah melempar " + e.getClass().getSimpleName() + ")");
            }
        }
    }
}
