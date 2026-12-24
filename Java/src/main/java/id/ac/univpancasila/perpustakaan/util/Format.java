package id.ac.univpancasila.perpustakaan.util;

import java.time.LocalDate;

import com.google.gson.Gson;
import com.google.gson.GsonBuilder;
import com.google.gson.JsonPrimitive;
import com.google.gson.JsonSerializer;

public final class Format {

    private static final Gson GSON = new GsonBuilder()
            .setPrettyPrinting()
            .serializeNulls()
            .registerTypeAdapter(LocalDate.class,
                    (JsonSerializer<LocalDate>) (src, type, ctx)
                    -> new JsonPrimitive(src.toString()))
            .create();

    private Format() {
    }

    public static String keJson(Object objek) {
        return GSON.toJson(objek);
    }
}
