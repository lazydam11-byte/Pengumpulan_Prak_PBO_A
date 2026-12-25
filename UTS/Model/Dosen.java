package model;

import enums.RoleUser;

public class Dosen extends User {

    public Dosen(String nama, String userID) {
        super(nama, userID, RoleUser.DOSEN);
    }

    @Override
    public void tampilkanProfil() {
        System.out.println("===========================================");
        System.out.println("Role      : " + getRole().getLabel());
        System.out.println("Nama      : " + getNama());
        System.out.println("User ID   : " + getUserID());
        System.out.println();
        tampilkanSemuaJadwal();
        System.out.println("===========================================");
    }
}
