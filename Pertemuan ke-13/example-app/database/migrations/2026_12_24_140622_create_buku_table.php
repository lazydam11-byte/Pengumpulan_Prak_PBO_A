<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->id();
            $table->string('isbn', 30)->unique();
            $table->string('judul');
            $table->string('penulis');
            $table->unsignedSmallInteger('tahun');
            $table->unsignedInteger('jumlah_eksemplar')->default(1);
            $table->string('status', 20)->default('tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};
