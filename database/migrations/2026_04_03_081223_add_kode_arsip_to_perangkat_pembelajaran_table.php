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
        Schema::table('perangkat_pembelajaran', function (Blueprint $table) {
            $table->string('kode_arsip')->unique()->nullable()->after('perangkatID');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('perangkat_pembelajaran', function (Blueprint $table) {
            $table->dropColumn('kode_arsip');
        });
    }
};
