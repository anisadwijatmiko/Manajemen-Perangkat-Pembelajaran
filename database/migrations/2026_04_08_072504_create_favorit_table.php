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
        Schema::create('favorit', function (Blueprint $table) {
            $table->increments('favoritID');
            $table->unsignedBigInteger('userID');  // ← GANTI jadi unsignedBigInteger
            $table->unsignedInteger('perangkatID');
            $table->timestamps();
            
            // Biar user ga bisa double bookmark file yang sama
            $table->unique(['userID', 'perangkatID']);
            
            // Foreign key ke tabel users
            $table->foreign('userID')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
            
            // Foreign key ke tabel perangkat_pembelajaran
            $table->foreign('perangkatID')
                  ->references('perangkatID')
                  ->on('perangkat_pembelajaran')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favorit');
    }
};