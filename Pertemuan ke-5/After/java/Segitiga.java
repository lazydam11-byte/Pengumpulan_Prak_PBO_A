
public class Segitiga extends BangunDatar {

    private final double a;
    private final double b;
    private final double c;

    public Segitiga(double a, double b, double c) {
        super("Segitiga");
        if (a <= 0 || b <= 0 || c <= 0) {
            throw new IllegalArgumentException(
                    "Semua sisi segitiga harus lebih dari 0."
            );
        }
        if (a + b <= c || a + c <= b || b + c <= a) {
            throw new IllegalArgumentException(
                    "Sisi-sisi tersebut tidak membentuk segitiga yang sah: " + a + ", " + b + ", " + c
            );
        }
        this.a = a;
        this.b = b;
        this.c = c;
    }

    @Override
    public double luas() {
        double s = keliling() / 2.0;
        return Math.sqrt(s * (s - a) * (s - b) * (s - c));
    }

    @Override
    public double keliling() {
        return a + b + c;
    }
}
