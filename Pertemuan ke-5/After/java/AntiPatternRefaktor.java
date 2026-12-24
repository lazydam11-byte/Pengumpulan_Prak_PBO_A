
public class AntiPatternRefaktor {

    interface Bangun {

        double hitungLuas();
    }

    record LingkaranData(double r) implements Bangun {

        @Override
        public double hitungLuas() {
            return Math.PI * r * r;
        }
    }

    record PersegiData(double sisi) implements Bangun {

        @Override
        public double hitungLuas() {
            return sisi * sisi;
        }
    }

    record SegitigaData(double alas, double tinggi) implements Bangun {

        @Override
        public double hitungLuas() {
            return 0.5 * alas * tinggi;
        }
    }

    public static void main(String[] args) {
        Bangun[] daftar = {
            new LingkaranData(7),
            new PersegiData(5),
            new SegitigaData(4, 3)
        };

        double total = 0;
        for (Bangun b : daftar) {
            total += b.hitungLuas();
        }
        System.out.printf("Total luas (cara polimorfik): %.2f%n", total);
    }
}
