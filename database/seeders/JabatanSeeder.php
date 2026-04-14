<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JabatanSeeder extends Seeder
{
    public function run(): void
    {
        $jabatan = [
            // Kepemimpinan
            'Kepala Sekolah',            
            // Wakil Kepala Sekolah (Waka) - Bidang
            'Waka Kurikulum',
            'Waka Kesiswaan',            
            
            // Tenaga Pendidik
            'Guru Produktif',
            'Guru Normatif',
            'Guru Adaptif',
            'Guru Bimbingan Konseling (BK)'
        ];

        foreach ($jabatan as $nama) {
            DB::table('jabatan')->insert([
                'nama_jabatan' => $nama,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}