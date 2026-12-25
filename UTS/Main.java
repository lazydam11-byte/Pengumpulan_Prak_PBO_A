
import java.util.List;

import enums.Hari;
import model.Dosen;
import model.JadwalHarian;
import model.Mahasiswa;
import model.MataKuliah;
import model.User;

public class Main {

    public static void main(String[] args) {
        // 1. Buat data Mata Kuliah
        MataKuliah mkPbo = new MataKuliah("IF201", "Pemrograman Berorientasi Objek", 3);
        MataKuliah mkBasisData = new MataKuliah("IF202", "Basis Data", 3);
        MataKuliah mkDesainWeb = new MataKuliah("IF203", "Desain Web", 2);

        // 2. Buat data Mahasiswa
        Mahasiswa mhs1 = new Mahasiswa("Khairul Adam Efendi", "4525210035", 3.36);
        mhs1.tambahMataKuliah(mkPbo);
        mhs1.tambahMataKuliah(mkBasisData);
        mhs1.tambahMataKuliah(mkDesainWeb);

        Mahasiswa mhs2 = new Mahasiswa("Khairul Adam Efendi", "4525210035", 3.36);
        mhs2.tambahMataKuliah(mkPbo);
        mhs2.tambahMataKuliah(mkBasisData);
        mhs2.tambahMataKuliah(mkDesainWeb);

        Mahasiswa mhs3 = new Mahasiswa("Khairul Adam Efendi", "4525210035", 3.36);
        mhs3.tambahMataKuliah(mkPbo);
        mhs3.tambahMataKuliah(mkBasisData);
        mhs3.tambahMataKuliah(mkDesainWeb);

        // Isi jadwal Mahasiswa (Senin - Jumat)
        mhs1.tambahJadwal(new JadwalHarian(Hari.SENIN, "08:00", "10:30", "Basis Data", "Ruang 01"));
        mhs1.tambahJadwal(new JadwalHarian(Hari.SELASA, "08:00", "10:30", "Desain Web", "Ruang 02"));
        mhs2.tambahJadwal(new JadwalHarian(Hari.RABU, "08:00", "10:30", "PBO", "Ruang 03"));
        mhs2.tambahJadwal(new JadwalHarian(Hari.KAMIS, "08:00", "10:30", "Praktikum Basis Data", "Lab Komputer 1"));
        mhs3.tambahJadwal(new JadwalHarian(Hari.KAMIS, "11:00", "13:30", "Praktikum Desain Web", "Lab Komputer 1"));
        mhs3.tambahJadwal(new JadwalHarian(Hari.KAMIS, "14:00", "17:00", "Praktikum PBO", "Lab Komputer 1"));
        mhs1.tambahJadwal(new JadwalHarian(Hari.JUMAT, "08:00", "10:30", "Statistika & Probabilitas", "Ruang 04"));

        // 3. Buat data Dosen (hanya nama & userID)
        Dosen dsnPBO = new Dosen("Adi Wahyu Pribadi, S.Si., M.Kom", "DSN00123");
        Dosen dsnDB = new Dosen("Dr. Ir. Iman Paryudi, M.Sc.", "DSN00124");
        Dosen dsnDW = new Dosen("Ari Wibowo, S.Kom., M.Kom., C. Pro", "DSN00125");

        // Isi jadwal Dosen (disinkronkan dengan jadwal Mahasiswa)
        dsnDB.tambahJadwal(new JadwalHarian(Hari.SENIN, "08:00", "10:30", "Mengajar Basis Data", "Ruang 01"));
        dsnDW.tambahJadwal(new JadwalHarian(Hari.SELASA, "08:00", "10:30", "Mengajar Desain Web", "Ruang 02"));
        dsnPBO.tambahJadwal(new JadwalHarian(Hari.RABU, "08:00", "10:30", "Mengajar PBO", "Ruang 03"));

        // 4. Tampilkan semua data secara polimorfisme melalui List<User>
        List<User> daftarUser = List.of(mhs1, mhs2, mhs3, dsnPBO, dsnDB, dsnDW);

        System.out.println("\n*** SISTEM INFORMASI AKADEMIK CLI ***\n");
        for (User user : daftarUser) {
            user.tampilkanProfil();
            System.out.println();
        }
    }
}
