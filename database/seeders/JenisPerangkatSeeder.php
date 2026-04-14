<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JenisPerangkatSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('jenis_perangkat')->insert([
            [
                'nama_jenis' => 'Modul Ajar',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_jenis' => 'Rencana Pelaksanaan Pembelajaran (RPP)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_jenis' => 'Silabus',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_jenis' => 'Program Tahunan (Prota)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_jenis' => 'Program Semester (Promes)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_jenis' => 'Modul Projek (P5)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_jenis' => 'Alur Tujuan Pembelajaran (ATP)',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nama_jenis' => 'Capaian Pembelajaran (CP)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
