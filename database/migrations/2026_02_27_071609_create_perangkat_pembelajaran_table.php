<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perangkat_pembelajaran', function (Blueprint $table) {
            $table->increments('perangkatID');
            
            // Relasi
            $table->unsignedInteger('guru_mapelID');
            $table->unsignedInteger('jenisID');
            
            // PERIODE - Simple dan jelas!
            $table->string('tahun_ajaran', 9);        // FOR WAJIB: 2025/2026
            $table->enum('semester', [
                'Ganjil',      // Untuk RPP, Modul Ajar, Promes, ATP
                'Genap',       // Untuk RPP, Modul Ajar, Promes, ATP
                'Tahunan'      // Untuk CP, Prota, Silabus
            ])->default('Tahunan');
            
            // Dokumen
            $table->string('nama_dokumen', 100);
            $table->string('file_path', 255);
            $table->text('keterangan')->nullable();
            
            $table->timestamps();
            
            // Foreign Keys
            $table->foreign('guru_mapelID')
                  ->references('guru_mapelID')
                  ->on('guru_mapel')
                  ->onDelete('cascade');
                  
            $table->foreign('jenisID')
                  ->references('jenisID')
                  ->on('jenis_perangkat')
                  ->onDelete('cascade');
            
            // Index biar cepet searching
            $table->index(['guru_mapelID', 'jenisID', 'tahun_ajaran', 'semester'], 'pp_guru_jenis_ta_smt_idx');        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perangkat_pembelajaran');
    }
};