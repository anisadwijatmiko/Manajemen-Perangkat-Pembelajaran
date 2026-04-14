<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Karyawan;
use App\Models\Mapel;

class GuruMapelSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil data karyawan (guru)
        $guruProduktif = Karyawan::where('nama_karyawan', 'Budi Santoso, S.Pd.')->first();
        $guruNormatif = Karyawan::where('nama_karyawan', 'Ahmad Fauzi, S.Ag.')->first();
        $guruBK = Karyawan::where('nama_karyawan', 'Dewi Kartika, S.Psi.')->first();
        
        // Ambil data mata pelajaran dari MapelSeeder
        $mapel = [
            'matematika' => Mapel::where('nama_mapel', 'Matematika')->first(),
            'bahasa_indonesia' => Mapel::where('nama_mapel', 'Bahasa Indonesia')->first(),
            'bahasa_inggris' => Mapel::where('nama_mapel', 'Bahasa Inggris')->first(),
            'basis_data' => Mapel::where('nama_mapel', 'Basis Data')->first(),
            'pemrograman_web_dasar' => Mapel::where('nama_mapel', 'Pemrograman Web Dasar')->first(),
            'pemrograman_web_perangkat' => Mapel::where('nama_mapel', 'Pemrog. Web & Perangkat Bergerak')->first(),
            'pancasila' => Mapel::where('nama_mapel', 'Pendidikan Pancasila')->first(),
            'pai' => Mapel::where('nama_mapel', 'PAI & BP')->first(),
            'pjok' => Mapel::where('nama_mapel', 'PJOK')->first(),
            'sejarah' => Mapel::where('nama_mapel', 'Sejarah')->first(),
            'informatika' => Mapel::where('nama_mapel', 'Informatika')->first(),
            'projek_ipas' => Mapel::where('nama_mapel', 'Projek IPAS')->first(),
            'pengembangan_perangkat_lunak' => Mapel::where('nama_mapel', 'Dasar-dasar Pengembangan Perangkat Lunak dan GIM')->first(),
            'kreativitas' => Mapel::where('nama_mapel', 'Kreativitas, Inovasi, dan Kewirausahaan')->first(),
            'baca_hafalan' => Mapel::where('nama_mapel', 'Baca dan Hafalan Al-Quran')->first(),
        ];
        
        // Data guru_mapel
        $guruMapel = [];
        
        // ============================================================
        // 1. GURU PRODUKTIF (Budi Santoso, S.Pd.) - 1 GURU BANYAK MAPEL
        // ============================================================
        if ($guruProduktif) {
            // Mengajar 3 mapel produktif
            $mapelProduktif = [
                ['mapel' => $mapel['basis_data'], 'kelas' => 'XI RPL'],
                ['mapel' => $mapel['pemrograman_web_dasar'], 'kelas' => 'X RPL'],
                ['mapel' => $mapel['pemrograman_web_perangkat'], 'kelas' => 'XII RPL'],
            ];
            
            foreach ($mapelProduktif as $item) {
                if ($item['mapel']) {
                    $guruMapel[] = [
                        'karyawanID' => $guruProduktif->karyawanID,
                        'mapelID' => $item['mapel']->mapelID,
                        'tahun_ajaran' => '2024/2025',
                        'kelas' => $item['kelas'],
                        'status' => 'aktif',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
        }
        
        // ============================================================
        // 2. GURU NORMATIF (Ahmad Fauzi, S.Ag.) - 1 GURU BANYAK MAPEL
        // ============================================================
        if ($guruNormatif) {
            // Mengajar 2 mapel normatif
            $mapelNormatif = [
                ['mapel' => $mapel['pai'], 'kelas' => 'X, XI, XII'],
                ['mapel' => $mapel['baca_hafalan'], 'kelas' => 'X, XI'],
            ];
            
            foreach ($mapelNormatif as $item) {
                if ($item['mapel']) {
                    $guruMapel[] = [
                        'karyawanID' => $guruNormatif->karyawanID,
                        'mapelID' => $item['mapel']->mapelID,
                        'tahun_ajaran' => '2024/2025',
                        'kelas' => $item['kelas'],
                        'status' => 'aktif',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
        }
        
        // ============================================================
        // 3. GURU BK (Dewi Kartika, S.Psi.) - 1 GURU 1 MAPEL
        // ============================================================
        if ($guruBK && $mapel['pancasila']) {
            $guruMapel[] = [
                'karyawanID' => $guruBK->karyawanID,
                'mapelID' => $mapel['pancasila']->mapelID,
                'tahun_ajaran' => '2024/2025',
                'kelas' => 'X, XI, XII',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        // ============================================================
        // 4. GURU-GURU LAIN (1 GURU 1 MAPEL)
        // Buat karyawan baru jika belum ada, atau skip jika belum ada
        // ============================================================
        
        // Guru Matematika (1 mapel)
        $guruMatematika = Karyawan::where('nama_karyawan', 'LIKE', '%Matematika%')->first();
        if (!$guruMatematika) {
            $this->command->warn('⚠ Guru Matematika belum ada, buat dulu di KaryawanSeeder');
        } elseif ($mapel['matematika']) {
            $guruMapel[] = [
                'karyawanID' => $guruMatematika->karyawanID,
                'mapelID' => $mapel['matematika']->mapelID,
                'tahun_ajaran' => '2024/2025',
                'kelas' => 'X, XI, XII',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        // Guru Bahasa Indonesia (1 mapel)
        $guruBahasaIndonesia = Karyawan::where('nama_karyawan', 'LIKE', '%Indonesia%')->first();
        if (!$guruBahasaIndonesia) {
            $this->command->warn('⚠ Guru Bahasa Indonesia belum ada, buat dulu di KaryawanSeeder');
        } elseif ($mapel['bahasa_indonesia']) {
            $guruMapel[] = [
                'karyawanID' => $guruBahasaIndonesia->karyawanID,
                'mapelID' => $mapel['bahasa_indonesia']->mapelID,
                'tahun_ajaran' => '2024/2025',
                'kelas' => 'X, XI, XII',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        // Guru Bahasa Inggris (1 mapel)
        $guruBahasaInggris = Karyawan::where('nama_karyawan', 'LIKE', '%Inggris%')->first();
        if (!$guruBahasaInggris) {
            $this->command->warn('⚠ Guru Bahasa Inggris belum ada, buat dulu di KaryawanSeeder');
        } elseif ($mapel['bahasa_inggris']) {
            $guruMapel[] = [
                'karyawanID' => $guruBahasaInggris->karyawanID,
                'mapelID' => $mapel['bahasa_inggris']->mapelID,
                'tahun_ajaran' => '2024/2025',
                'kelas' => 'X, XI, XII',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        // Guru PJOK (1 mapel)
        $guruPJOK = Karyawan::where('nama_karyawan', 'LIKE', '%PJOK%')->orWhere('nama_karyawan', 'LIKE', '%Olahraga%')->first();
        if (!$guruPJOK) {
            $this->command->warn('⚠ Guru PJOK belum ada, buat dulu di KaryawanSeeder');
        } elseif ($mapel['pjok']) {
            $guruMapel[] = [
                'karyawanID' => $guruPJOK->karyawanID,
                'mapelID' => $mapel['pjok']->mapelID,
                'tahun_ajaran' => '2024/2025',
                'kelas' => 'X, XI, XII',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        // Guru Sejarah (1 mapel)
        $guruSejarah = Karyawan::where('nama_karyawan', 'LIKE', '%Sejarah%')->first();
        if (!$guruSejarah) {
            $this->command->warn('⚠ Guru Sejarah belum ada, buat dulu di KaryawanSeeder');
        } elseif ($mapel['sejarah']) {
            $guruMapel[] = [
                'karyawanID' => $guruSejarah->karyawanID,
                'mapelID' => $mapel['sejarah']->mapelID,
                'tahun_ajaran' => '2024/2025',
                'kelas' => 'X, XI',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        // Guru Informatika (1 mapel)
        $guruInformatika = Karyawan::where('nama_karyawan', 'LIKE', '%Informatika%')->first();
        if (!$guruInformatika) {
            $this->command->warn('⚠ Guru Informatika belum ada, buat dulu di KaryawanSeeder');
        } elseif ($mapel['informatika']) {
            $guruMapel[] = [
                'karyawanID' => $guruInformatika->karyawanID,
                'mapelID' => $mapel['informatika']->mapelID,
                'tahun_ajaran' => '2024/2025',
                'kelas' => 'X',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        // Guru Projek IPAS (1 mapel)
        $guruProjekIPAS = Karyawan::where('nama_karyawan', 'LIKE', '%IPAS%')->first();
        if (!$guruProjekIPAS) {
            $this->command->warn('⚠ Guru Projek IPAS belum ada, buat dulu di KaryawanSeeder');
        } elseif ($mapel['projek_ipas']) {
            $guruMapel[] = [
                'karyawanID' => $guruProjekIPAS->karyawanID,
                'mapelID' => $mapel['projek_ipas']->mapelID,
                'tahun_ajaran' => '2024/2025',
                'kelas' => 'X',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        // Guru PPLG (1 mapel)
        $guruPPLG = Karyawan::where('nama_karyawan', 'LIKE', '%PPLG%')->orWhere('nama_karyawan', 'LIKE', '%Pengembangan Perangkat%')->first();
        if (!$guruPPLG) {
            $this->command->warn('⚠ Guru PPLG belum ada, buat dulu di KaryawanSeeder');
        } elseif ($mapel['pengembangan_perangkat_lunak']) {
            $guruMapel[] = [
                'karyawanID' => $guruPPLG->karyawanID,
                'mapelID' => $mapel['pengembangan_perangkat_lunak']->mapelID,
                'tahun_ajaran' => '2024/2025',
                'kelas' => 'X',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        // Guru Kewirausahaan (1 mapel)
        $guruKewirausahaan = Karyawan::where('nama_karyawan', 'LIKE', '%Kewirausahaan%')->orWhere('nama_karyawan', 'LIKE', '%Kreativitas%')->first();
        if (!$guruKewirausahaan) {
            $this->command->warn('⚠ Guru Kewirausahaan belum ada, buat dulu di KaryawanSeeder');
        } elseif ($mapel['kreativitas']) {
            $guruMapel[] = [
                'karyawanID' => $guruKewirausahaan->karyawanID,
                'mapelID' => $mapel['kreativitas']->mapelID,
                'tahun_ajaran' => '2024/2025',
                'kelas' => 'XI, XII',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        // ============================================================
        // INSERT DATA
        // ============================================================
        $inserted = 0;
        $skipped = 0;
        
        foreach ($guruMapel as $data) {
            // Cek apakah sudah ada
            $existing = DB::table('guru_mapel')
                ->where('karyawanID', $data['karyawanID'])
                ->where('mapelID', $data['mapelID'])
                ->where('tahun_ajaran', $data['tahun_ajaran'])
                ->first();
                
            if (!$existing) {
                DB::table('guru_mapel')->insert($data);
                $inserted++;
                
                $mapelObj = Mapel::find($data['mapelID']);
                $guru = Karyawan::find($data['karyawanID']);
                $this->command->info("✓ {$guru->nama_karyawan} mengajar {$mapelObj->nama_mapel} (Kelas: {$data['kelas']})");
            } else {
                $skipped++;
            }
        }
        
        // SUMMARY
        $this->command->info("\n==========================================");
        $this->command->info("✅ Berhasil menambahkan {$inserted} data guru_mapel");
        if ($skipped > 0) {
            $this->command->warn("⚠ {$skipped} data dilewati (sudah ada)");
        }
        $this->command->info("==========================================");
        $this->command->info("📌 Konsep:");
        $this->command->info("   - Budi Santoso: 1 guru mengajar 3 mapel (Basis Data, Pemrograman Web Dasar, Pemrog. Web & Perangkat Bergerak)");
        $this->command->info("   - Ahmad Fauzi: 1 guru mengajar 2 mapel (PAI & BP, Baca dan Hafalan Al-Quran)");
        $this->command->info("   - Guru lainnya: 1 guru mengajar 1 mapel");
        $this->command->info("==========================================");
    }
}