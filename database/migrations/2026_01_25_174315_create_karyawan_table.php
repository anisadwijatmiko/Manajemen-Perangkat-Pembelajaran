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
        Schema::create('karyawan', function (Blueprint $table) { 
            $table->increments('karyawanID'); 
            $table->unsignedBigInteger('user_id')->unique(); 
            $table->string('nip', 20)->unique(); 
            $table->string('nama_karyawan', 50); 
            $table->enum('jenis_kelamin', ['laki_laki', 'perempuan']); 
            $table->string('tempat_lahir', 50)->nullable(); 
            $table->date('tanggal_lahir')->nullable(); 
            $table->string('alamat', 255)->nullable(); 
            $table->unsignedInteger('jabatanID'); 
            $table->unsignedInteger('provinsiID')->nullable(); 
            $table->unsignedInteger('kabupatenID')->nullable(); 
            $table->unsignedInteger('kecamatanID')->nullable(); 
            $table->string('desaID', 20)->nullable(); 
            $table->string('kode_pos', 10)->nullable(); 
            $table->timestamps(); 
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade'); 
            $table->foreign('jabatanID')->references('jabatanID')->on('jabatan')->onDelete('cascade'); 
            $table->foreign('provinsiID')->references('provinsiID')->on('provinsi')->onDelete('set null'); 
            $table->foreign('kabupatenID')->references('kabupatenID')->on('kabupaten')->onDelete('set null'); 
            $table->foreign('kecamatanID')->references('kecamatanID')->on('kecamatan')->onDelete('set null'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('karyawan');
    }
};
