package enums;

public enum RoleUser {
    MAHASISWA("Mahasiswa"),
    DOSEN("Dosen");

    private final String label;

    RoleUser(String label) {
        this.label = label;
    }

    public String getLabel() {
        return label;
    }
}
