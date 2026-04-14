<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. PROVINSI - dibuat pertama
        Schema::create('provinsi', function (Blueprint $table) {
            $table->increments('provinsiID');
            $table->string('nama_provinsi', 100);
            $table->timestamps();
        });

        // 2. KABUPATEN - dibuat kedua
        Schema::create('kabupaten', function (Blueprint $table) {
            $table->increments('kabupatenID');
            $table->unsignedInteger('provinsiID');
            $table->string('nama_kabupaten', 100);
            $table->timestamps();

            // Tunda foreign key sampai semua tabel dibuat
        });

        // 3. KECAMATAN - dibuat ketiga
        Schema::create('kecamatan', function (Blueprint $table) {
            $table->increments('kecamatanID');
            $table->unsignedInteger('kabupatenID');
            $table->string('nama_kecamatan', 100);
            $table->timestamps();

            // Tunda foreign key sampai semua tabel dibuat
        });

        // 4. DESA - dibuat terakhir
        Schema::create('desa', function (Blueprint $table) {
            $table->string('desaID', 20)->primary(); // Pakai VARCHAR lebih aman
            $table->unsignedInteger('kecamatanID');
            $table->string('nama_desa', 100);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Hapus dengan urutan terbalik
        Schema::dropIfExists('desa');
        Schema::dropIfExists('kecamatan');
        Schema::dropIfExists('kabupaten');
        Schema::dropIfExists('provinsi');    
    }
};