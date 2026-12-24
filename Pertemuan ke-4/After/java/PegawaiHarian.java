
public class PegawaiHarian extends Pegawai {

    private final double upahPerHari;
    private final int hariKerja;

    public PegawaiHarian(String nip, String nama, double upahPerHari, int hariKerja) {
        super(nip, nama, 0);
        if (upahPerHari < 0) {
            throw new IllegalArgumentException(
                    "Upah per hari tidak boleh negatif: " + upahPerHari
            );
        }
        if (hariKerja < 0) {
            throw new IllegalArgumentException(
                    "Jumlah hari kerja tidak boleh negatif: " + hariKerja
            );
        }
        this.upahPerHari = upahPerHari;
        this.hariKerja = hariKerja;
    }

    @Override
    public double hitungGaji() {
        return upahPerHari * hariKerja;
    }

    @Override
    public String jenis() {
        return "HARIAN";
    }

    public double getUpahPerHari() {
        return upahPerHari;
    }

    public int getHariKerja() {
        return hariKerja;
    }
}
