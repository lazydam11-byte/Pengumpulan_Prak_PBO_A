package model;

import enums.Hari;
import enums.RoleUser;
import java.util.ArrayList;
import java.util.EnumMap;
import java.util.List;
import java.util.Map;

public abstract class User {

    private final String nama;
    private final String userID;
    private final RoleUser role;
    private final Map<Hari, List<JadwalHarian>> jadwalMingguan;

    protected User(String nama, String userID, RoleUser role) {
        if (nama == null || nama.isBlank()) {
            throw new IllegalArgumentException("Nama tidak boleh kosong.");
        }
        if (userID == null || userID.isBlank()) {
            throw new IllegalArgumentException("User ID tidak boleh kosong.");
        }
        if (role == null) {
            throw new IllegalArgumentException("Role tidak boleh null.");
        }
        this.nama = nama;
        this.userID = userID;
        this.role = role;
        this.jadwalMingguan = new EnumMap<>(Hari.class);

        for (Hari hari : Hari.values()) {
            this.jadwalMingguan.put(hari, new ArrayList<>());
        }
    }

    public String getNama() {
        return nama;
    }

    public String getUserID() {
        return userID;
    }

    public RoleUser getRole() {
        return role;
    }

    public void tambahJadwal(JadwalHarian jadwal) {
        if (jadwal == null) {
            throw new IllegalArgumentException("Jadwal tidak boleh null.");
        }
        if (jadwal.getHari().isLibur()) {
            throw new IllegalArgumentException("Jadwal tidak bisa ditambahkan pada hari libur.");
        }
        jadwalMingguan.get(jadwal.getHari()).add(jadwal);
    }

    public void tampilkanJadwalHarian(Hari hari) {
        System.out.println("  " + hari.getNamaTampilan() + ":");
        if (hari.isLibur()) {
            System.out.println("    - LIBUR (Akhir Pekan)");
            return;
        }

        List<JadwalHarian> daftarJadwal = jadwalMingguan.get(hari);
        if (daftarJadwal.isEmpty()) {
            System.out.println("    - Tidak ada jadwal.");
        } else {
            for (JadwalHarian j : daftarJadwal) {
                System.out.println("    - " + j);
            }
        }
    }

    public void tampilkanSemuaJadwal() {
        System.out.println("Jadwal Mingguan (Senin - Minggu):");
        for (Hari hari : Hari.values()) {
            tampilkanJadwalHarian(hari);
        }
    }

    public abstract void tampilkanProfil();
}
