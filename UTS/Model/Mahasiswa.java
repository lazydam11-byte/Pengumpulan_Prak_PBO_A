package model;

import enums.RoleUser;
import java.util.ArrayList;
import java.util.Collections;
import java.util.List;

public class Mahasiswa extends User {

    private final List<MataKuliah> daftarMataKuliah;
    private final double ipk;

    public Mahasiswa(String nama, String userID, double ipk) {
        super(nama, userID, RoleUser.MAHASISWA);
        if (ipk < 0.0 || ipk > 4.0) {
            throw new IllegalArgumentException("IPK harus berada di antara 0.00 dan 4.00.");
        }
        this.ipk = ipk;
        this.daftarMataKuliah = new ArrayList<>();
    }

    public void tambahMataKuliah(MataKuliah mk) {
        if (mk == null) {
            throw new IllegalArgumentException("Mata kuliah tidak boleh null.");
        }
        daftarMataKuliah.add(mk);
    }

    public List<MataKuliah> getDaftarMataKuliah() {
        return Collections.unmodifiableList(daftarMataKuliah);
    }

    public double getIpk() {
        return ipk;
    }

    @Override
    public void tampilkanProfil() {
        System.out.println("===========================================");
        System.out.println("Role      : " + getRole().getLabel());
        System.out.println("Nama      : " + getNama());
        System.out.println("User ID   : " + getUserID());
        System.out.printf("IPK       : %.2f%n", ipk);
        System.out.println("Mata Kuliah:");
        if (daftarMataKuliah.isEmpty()) {
            System.out.println("  - Belum ada mata kuliah.");
        } else {
            for (MataKuliah mk : daftarMataKuliah) {
                System.out.println("  - " + mk);
            }
        }
        System.out.println();
        tampilkanSemuaJadwal();
        System.out.println("===========================================");
    }
}
