<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MapelSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mata_pelajaran')->insert([
            ['nama_mapel' => 'Matematika', 'created_at' => now(), 'updated_at' => now()],
            ['nama_mapel' => 'Bahasa Indonesia', 'created_at' => now(), 'updated_at' => now()],
            ['nama_mapel' => 'Bahasa Inggris', 'created_at' => now(), 'updated_at' => now()],
            ['nama_mapel' => 'Dasar-dasar Pengembangan Perangkat Lunak dan GIM', 'created_at' => now(), 'updated_at' => now()],
            ['nama_mapel' => 'Basis Data', 'created_at' => now(), 'updated_at' => now()],
            ['nama_mapel' => 'Pendidikan Pancasila', 'created_at' => now(), 'updated_at' => now()],
            ['nama_mapel' => 'PAI & BP', 'created_at' => now(), 'updated_at' => now()],
            ['nama_mapel' => 'PJOK', 'created_at' => now(), 'updated_at' => now()],
            ['nama_mapel' => 'Sejarah', 'created_at' => now(), 'updated_at' => now()],
            ['nama_mapel' => 'Informatika', 'created_at' => now(), 'updated_at' => now()],
            ['nama_mapel' => 'Projek IPAS', 'created_at' => now(), 'updated_at' => now()],
            ['nama_mapel' => 'Pemrograman Web Dasar', 'created_at' => now(), 'updated_at' => now()],
            ['nama_mapel' => 'Pemrog. Web & Perangkat Bergerak', 'created_at' => now(), 'updated_at' => now()],
            ['nama_mapel' => 'Kreativitas, Inovasi, dan Kewirausahaan', 'created_at' => now(), 'updated_at' => now()],
            ['nama_mapel' => 'Baca dan Hafalan Al-Quran', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
