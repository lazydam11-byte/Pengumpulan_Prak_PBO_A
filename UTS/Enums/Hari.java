package enums;

public enum Hari {
    SENIN("Senin", false),
    SELASA("Selasa", false),
    RABU("Rabu", false),
    KAMIS("Kamis", false),
    JUMAT("Jumat", false),
    SABTU("Sabtu", true),
    MINGGU("Minggu", true);

    private final String namaTampilan;
    private final boolean libur;

    Hari(String namaTampilan, boolean libur) {
        this.namaTampilan = namaTampilan;
        this.libur = libur;
    }

    public String getNamaTampilan() {
        return namaTampilan;
    }

    public boolean isLibur() {
        return libur;
    }
}
