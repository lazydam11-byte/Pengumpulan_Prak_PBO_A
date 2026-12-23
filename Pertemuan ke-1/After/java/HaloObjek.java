
/**
 * Sesi 1 — objek pertama Anda.
 *
 * Kerangka ini SUDAH BISA DIKOMPILASI apa adanya, tetapi keluarannya belum
 * benar sampai seluruh TODO dilengkapi.
 *
 * Kompilasi dan jalankan:
 *     javac -d out HaloObjek.java
 *     java -cp out HaloObjek
 */
public class HaloObjek {

    // TODO 1: kedua atribut di bawah ini belum punya access modifier,
    //         sehingga saat ini dapat diakses dari seluruh package.
    //         Tambahkan kata kunci `private` pada keduanya.
    //         Alasannya dibahas tuntas pada sesi 2 — untuk sekarang cukup
    //         pahami: data objek tidak seharusnya terbuka bagi siapa pun.
    private String nama;
    private String nim;

    public HaloObjek(String nama, String nim) {
        this.nama = nama;
        this.nim = nim;
        // TODO 2: tugaskan kedua parameter ke atribut objek.
        //         Perhatikan bahwa nama parameter SAMA dengan nama atribut —
        //         gunakan kata kunci `this` untuk membedakannya.
    }

    /**
     * TODO 3: kembalikan satu baris string berisi nama dan NIM Anda, misalnya:
     * "Halo, saya Ani Lestari (2024001)".
     *
     * Gunakan ATRIBUT objek — jangan menulis nama Anda langsung di dalam method
     * ini. Kalau Anda menulisnya langsung, objeknya tidak berguna: semua objek
     * akan menyapa dengan nama yang sama.
     */
    public String sapa() {
        return "Halo, saya " + this.nama + " (" + this.nim + ").";
    }

    public static void main(String[] args) {
        // Ganti dua nilai di bawah dengan nama dan NIM Anda sendiri.
        HaloObjek saya = new HaloObjek("Khairul Adam Efendi", "4525210035");
        System.out.println(saya.sapa());

        // Bukti bahwa objek menyimpan datanya masing-masing:
        HaloObjek temanSekelas = new HaloObjek("Kobo Kanaeru", "4525210035a");
        System.out.println(temanSekelas.sapa());

        System.out.println();
        System.out.println("Pertanyaan untuk direnungkan:");
        System.out.println("  Baris mana di atas yang MEMBUAT objek?"); // 44 dan 48 -> HaloObjek variable = new HaloObjek(parameter)
        System.out.println("  Baris mana yang hanya MENDEKLARASIKAN kelas?"); //12 public class HaloObjek{}
        System.out.println("  Mengapa kedua objek di atas bisa menyapa dengan nama berbeda,"); //Karena tiap objek menyimpan memori / datanya sendiri
        System.out.println("  padahal method sapa() hanya ditulis satu kali?");
    }
}
