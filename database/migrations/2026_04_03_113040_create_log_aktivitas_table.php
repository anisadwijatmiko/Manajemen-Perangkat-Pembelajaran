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
        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->increments('logID');
            $table->unsignedBigInteger('user_id');
            $table->string('user_role', 30);      // cukup 30
            $table->string('user_nama', 100);     // nama orang maks 100
            $table->string('aksi', 30);           // UPLOAD, DOWNLOAD dll
            $table->string('tipe_target', 30)->nullable();
            $table->unsignedInteger('target_id')->nullable();
            $table->string('target_nama', 200)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
    }
};
