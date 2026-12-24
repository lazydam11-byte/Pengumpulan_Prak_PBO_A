
public class Main {

    public static void main(String[] args) {

        // TODO Langkah 4: tambahkan Dosen dan PegawaiHarian ke daftar ini
        //                 setelah Anda membuat kelasnya.
        Pegawai[] daftar = {
            new PegawaiTetap("198701012010", "Ani Lestari", 6_000_000, 15),
            new PegawaiKontrak("K-2024-007", "Budi Santoso", 5_000_000, 12),
            new Dosen("123456", "Dr. Kobo Kanaeru", 8_000_000, 20, 2_500_000),
            new PegawaiHarian("123456b", "Vestia Zeta", 150_000, 20)
        };

        System.out.println(
                "=== Daftar Gaji ===");
        for (Pegawai p : daftar) {
            System.out.println("  " + p);
        }

        double total = 0;

        for (Pegawai p : daftar) {
            total += p.hitungGaji();
        }
        System.out.printf(
                "%n  Total beban gaji: Rp%,.2f%n", total);

        System.out.println();

        System.out.println(
                "Periksa: Ani (pokok 6.000.000, masa kerja 15 tahun)");
        System.out.println(
                "  tunjangan 15 x 2% = 30%, jadi gaji seharusnya Rp7.800.000,00");

        // Percobaan Langkah 1: hapus komentar baris berikut, kompilasi, catat pesannya.
        // Pegawai langsung = new Pegawai("X", "Y", 1000) { public String jenis() { return "?"; } };
    }
}
