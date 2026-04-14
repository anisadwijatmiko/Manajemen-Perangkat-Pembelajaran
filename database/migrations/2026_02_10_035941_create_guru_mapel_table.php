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
        Schema::create('guru_mapel', function (Blueprint $table) {
            $table->increments('guru_mapelID'); 
            $table->unsignedInteger('karyawanID');
            $table->unsignedInteger('mapelID');            
            $table->string('tahun_ajaran', 9);
            $table->string('kelas', 10);
            $table->enum('status', ['aktif', 'tidak_aktif'])->default('aktif');
            $table->timestamps();

            $table->foreign('karyawanID')->references('karyawanID')->on('karyawan')->onDelete('cascade'); 
            $table->foreign('mapelID')->references('mapelID')->on('mata_pelajaran')->onDelete('cascade'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guru_mapel');
    }
};
