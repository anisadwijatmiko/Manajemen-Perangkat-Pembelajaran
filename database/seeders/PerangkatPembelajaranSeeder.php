<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\GuruMapel;
use App\Models\JenisPerangkat;

class PerangkatPembelajaranSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua data guru_mapel yang aktif
        $guruMapelList = GuruMapel::with(['karyawan', 'mataPelajaran'])
            ->where('status', 'aktif')
            ->get();
        
        // Ambil semua jenis perangkat
        $jenisPerangkat = JenisPerangkat::all()->keyBy('nama_jenis');
        
        if ($guruMapelList->isEmpty()) {
            $this->command->error('Tidak ada data guru_mapel! Jalankan GuruMapelSeeder terlebih dahulu.');
            return;
        }
        
        if ($jenisPerangkat->isEmpty()) {
            $this->command->error('Tidak ada data jenis perangkat! Jalankan JenisPerangkatSeeder terlebih dahulu.');
            return;
        }
        
        $dataPerangkat = [];
        $tahunAjaran = '2024/2025';
        
        // ============================================================
        // LOOP SEMUA GURU_MAPEL - SETIAP GURU DAPAT PERANGKAT LENGKAP
        // ============================================================
        foreach ($guruMapelList as $gm) {
            $namaGuru = $gm->karyawan ? $gm->karyawan->nama_karyawan : 'Unknown';
            $namaMapel = $gm->mataPelajaran ? $gm->mataPelajaran->nama_mapel : 'Unknown';
            $kelas = $gm->kelas;
            
            // ========== PERANGKAT TAHUNAN (Semester = Tahunan) ==========
            // 1. Capaian Pembelajaran (CP)
            if (isset($jenisPerangkat['Capaian Pembelajaran (CP)'])) {
                $dataPerangkat[] = [
                    'guru_mapelID' => $gm->guru_mapelID,
                    'jenisID' => $jenisPerangkat['Capaian Pembelajaran (CP)']->jenisID,
                    'tahun_ajaran' => $tahunAjaran,
                    'semester' => 'Tahunan',
                    'nama_dokumen' => "CP_{$namaMapel}_{$kelas}",
                    'file_path' => "uploads/perangkat/cp/cp_{$gm->guru_mapelID}.pdf",
                    'keterangan' => "Capaian Pembelajaran - {$namaMapel} - Kelas {$kelas}",
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            
            // 2. Program Tahunan (Prota)
            if (isset($jenisPerangkat['Program Tahunan (Prota)'])) {
                $dataPerangkat[] = [
                    'guru_mapelID' => $gm->guru_mapelID,
                    'jenisID' => $jenisPerangkat['Program Tahunan (Prota)']->jenisID,
                    'tahun_ajaran' => $tahunAjaran,
                    'semester' => 'Tahunan',
                    'nama_dokumen' => "Prota_{$namaMapel}_{$kelas}",
                    'file_path' => "uploads/perangkat/prota/prota_{$gm->guru_mapelID}.pdf",
                    'keterangan' => "Program Tahunan - {$namaMapel} - Kelas {$kelas}",
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            
            // 3. Alur Tujuan Pembelajaran (ATP)
            if (isset($jenisPerangkat['Alur Tujuan Pembelajaran (ATP)'])) {
                $dataPerangkat[] = [
                    'guru_mapelID' => $gm->guru_mapelID,
                    'jenisID' => $jenisPerangkat['Alur Tujuan Pembelajaran (ATP)']->jenisID,
                    'tahun_ajaran' => $tahunAjaran,
                    'semester' => 'Tahunan',
                    'nama_dokumen' => "ATP_{$namaMapel}_{$kelas}",
                    'file_path' => "uploads/perangkat/atp/atp_{$gm->guru_mapelID}.pdf",
                    'keterangan' => "Alur Tujuan Pembelajaran - {$namaMapel} - Kelas {$kelas}",
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            
            // 4. Silabus
            if (isset($jenisPerangkat['Silabus'])) {
                $dataPerangkat[] = [
                    'guru_mapelID' => $gm->guru_mapelID,
                    'jenisID' => $jenisPerangkat['Silabus']->jenisID,
                    'tahun_ajaran' => $tahunAjaran,
                    'semester' => 'Tahunan',
                    'nama_dokumen' => "Silabus_{$namaMapel}_{$kelas}",
                    'file_path' => "uploads/perangkat/silabus/silabus_{$gm->guru_mapelID}.pdf",
                    'keterangan' => "Silabus - {$namaMapel} - Kelas {$kelas}",
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            
            // ========== PERANGKAT SEMESTER GANJIL ==========
            // 5. Program Semester (Promes) - Ganjil
            if (isset($jenisPerangkat['Program Semester (Promes)'])) {
                $dataPerangkat[] = [
                    'guru_mapelID' => $gm->guru_mapelID,
                    'jenisID' => $jenisPerangkat['Program Semester (Promes)']->jenisID,
                    'tahun_ajaran' => $tahunAjaran,
                    'semester' => 'Ganjil',
                    'nama_dokumen' => "Promes_Ganjil_{$namaMapel}_{$kelas}",
                    'file_path' => "uploads/perangkat/promes/promes_ganjil_{$gm->guru_mapelID}.pdf",
                    'keterangan' => "Program Semester Ganjil - {$namaMapel} - Kelas {$kelas}",
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            
            // 6. Modul Ajar - Ganjil
            if (isset($jenisPerangkat['Modul Ajar'])) {
                for ($i = 1; $i <= 3; $i++) {
                    $dataPerangkat[] = [
                        'guru_mapelID' => $gm->guru_mapelID,
                        'jenisID' => $jenisPerangkat['Modul Ajar']->jenisID,
                        'tahun_ajaran' => $tahunAjaran,
                        'semester' => 'Ganjil',
                        'nama_dokumen' => "Modul_Ajar_Ganjil_Bab{$i}_{$namaMapel}",
                        'file_path' => "uploads/perangkat/modul_ajar/modul_ganjil_bab{$i}_{$gm->guru_mapelID}.pdf",
                        'keterangan' => "Modul Ajar Ganjil Bab {$i} - {$namaMapel} - Kelas {$kelas}",
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
            
            // 7. RPP - Ganjil (3 RPP)
            if (isset($jenisPerangkat['Rencana Pelaksanaan Pembelajaran (RPP)'])) {
                for ($i = 1; $i <= 3; $i++) {
                    $dataPerangkat[] = [
                        'guru_mapelID' => $gm->guru_mapelID,
                        'jenisID' => $jenisPerangkat['Rencana Pelaksanaan Pembelajaran (RPP)']->jenisID,
                        'tahun_ajaran' => $tahunAjaran,
                        'semester' => 'Ganjil',
                        'nama_dokumen' => "RPP_Ganjil_Pertemuan{$i}_{$namaMapel}",
                        'file_path' => "uploads/perangkat/rpp/rpp_ganjil_pertemuan{$i}_{$gm->guru_mapelID}.pdf",
                        'keterangan' => "RPP Ganjil Pertemuan {$i} - {$namaMapel} - Kelas {$kelas}",
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
            
            // ========== PERANGKAT SEMESTER GENAP ==========
            // 8. Program Semester (Promes) - Genap
            if (isset($jenisPerangkat['Program Semester (Promes)'])) {
                $dataPerangkat[] = [
                    'guru_mapelID' => $gm->guru_mapelID,
                    'jenisID' => $jenisPerangkat['Program Semester (Promes)']->jenisID,
                    'tahun_ajaran' => $tahunAjaran,
                    'semester' => 'Genap',
                    'nama_dokumen' => "Promes_Genap_{$namaMapel}_{$kelas}",
                    'file_path' => "uploads/perangkat/promes/promes_genap_{$gm->guru_mapelID}.pdf",
                    'keterangan' => "Program Semester Genap - {$namaMapel} - Kelas {$kelas}",
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            
            // 9. Modul Ajar - Genap
            if (isset($jenisPerangkat['Modul Ajar'])) {
                for ($i = 1; $i <= 3; $i++) {
                    $dataPerangkat[] = [
                        'guru_mapelID' => $gm->guru_mapelID,
                        'jenisID' => $jenisPerangkat['Modul Ajar']->jenisID,
                        'tahun_ajaran' => $tahunAjaran,
                        'semester' => 'Genap',
                        'nama_dokumen' => "Modul_Ajar_Genap_Bab{$i}_{$namaMapel}",
                        'file_path' => "uploads/perangkat/modul_ajar/modul_genap_bab{$i}_{$gm->guru_mapelID}.pdf",
                        'keterangan' => "Modul Ajar Genap Bab {$i} - {$namaMapel} - Kelas {$kelas}",
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
            
            // 10. RPP - Genap (3 RPP)
            if (isset($jenisPerangkat['Rencana Pelaksanaan Pembelajaran (RPP)'])) {
                for ($i = 1; $i <= 3; $i++) {
                    $dataPerangkat[] = [
                        'guru_mapelID' => $gm->guru_mapelID,
                        'jenisID' => $jenisPerangkat['Rencana Pelaksanaan Pembelajaran (RPP)']->jenisID,
                        'tahun_ajaran' => $tahunAjaran,
                        'semester' => 'Genap',
                        'nama_dokumen' => "RPP_Genap_Pertemuan{$i}_{$namaMapel}",
                        'file_path' => "uploads/perangkat/rpp/rpp_genap_pertemuan{$i}_{$gm->guru_mapelID}.pdf",
                        'keterangan' => "RPP Genap Pertemuan {$i} - {$namaMapel} - Kelas {$kelas}",
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
            
            // ========== PERANGKAT TAMBAHAN ==========
            // 11. Modul Projek P5 (khusus untuk mapel tertentu)
            if (isset($jenisPerangkat['Modul Projek (P5)']) && 
                (str_contains($namaMapel, 'Projek') || str_contains($namaMapel, 'IPAS'))) {
                $dataPerangkat[] = [
                    'guru_mapelID' => $gm->guru_mapelID,
                    'jenisID' => $jenisPerangkat['Modul Projek (P5)']->jenisID,
                    'tahun_ajaran' => $tahunAjaran,
                    'semester' => 'Tahunan',
                    'nama_dokumen' => "Modul_P5_{$namaMapel}",
                    'file_path' => "uploads/perangkat/p5/modul_p5_{$gm->guru_mapelID}.pdf",
                    'keterangan' => "Modul Projek P5 - {$namaMapel} - Kelas {$kelas}",
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }
        
        // ============================================================
        // INSERT DATA
        // ============================================================
        $inserted = 0;
        
        foreach ($dataPerangkat as $data) {
            // Cek apakah sudah ada
            $existing = DB::table('perangkat_pembelajaran')
                ->where('guru_mapelID', $data['guru_mapelID'])
                ->where('jenisID', $data['jenisID'])
                ->where('semester', $data['semester'])
                ->where('tahun_ajaran', $data['tahun_ajaran'])
                ->first();
                
            if (!$existing) {
                DB::table('perangkat_pembelajaran')->insert($data);
                $inserted++;
            }
        }
        
        // ============================================================
        // SUMMARY
        // ============================================================
        $this->command->info("\n==========================================");
        $this->command->info("✅ BERHASIL MENAMBAHKAN {$inserted} PERANGKAT PEMBELAJARAN");
        $this->command->info("==========================================");
        $this->command->info("📊 DETAIL PER GURU_MAPEL:");
        $this->command->info("------------------------------------------");
        
        // Hitung per guru_mapel
        $grouped = collect($dataPerangkat)->groupBy('guru_mapelID');
        foreach ($grouped as $guruMapelID => $items) {
            $gm = GuruMapel::with(['karyawan', 'mataPelajaran'])->find($guruMapelID);
            if ($gm && $gm->karyawan && $gm->mataPelajaran) {
                $this->command->info("📚 {$gm->karyawan->nama_karyawan} - {$gm->mataPelajaran->nama_mapel} ({$gm->kelas})");
                $this->command->info("   → {$items->count()} perangkat pembelajaran");
            }
        }
        
        $this->command->info("==========================================");
        $this->command->info("📋 JENIS PERANGKAT YANG DIBUAT:");
        $this->command->info("------------------------------------------");
        $this->command->info("• Capaian Pembelajaran (CP) - Tahunan");
        $this->command->info("• Program Tahunan (Prota) - Tahunan");
        $this->command->info("• Alur Tujuan Pembelajaran (ATP) - Tahunan");
        $this->command->info("• Silabus - Tahunan");
        $this->command->info("• Program Semester (Promes) - Ganjil & Genap");
        $this->command->info("• Modul Ajar - 3 Bab Ganjil + 3 Bab Genap");
        $this->command->info("• RPP - 3 Pertemuan Ganjil + 3 Pertemuan Genap");
        $this->command->info("• Modul Projek P5 - Khusus Mapel Tertentu");
        $this->command->info("==========================================");
        
        // Tampilkan total per jenis
        $this->command->info("\n📈 STATISTIK PER JENIS PERANGKAT:");
        $this->command->info("------------------------------------------");
        
        $jenisStats = DB::table('perangkat_pembelajaran')
            ->join('jenis_perangkat', 'perangkat_pembelajaran.jenisID', '=', 'jenis_perangkat.jenisID')
            ->select('jenis_perangkat.nama_jenis', DB::raw('count(*) as total'))
            ->groupBy('jenis_perangkat.nama_jenis')
            ->get();
        
        foreach ($jenisStats as $stat) {
            $this->command->info("• {$stat->nama_jenis}: {$stat->total} dokumen");
        }
        
        $this->command->info("==========================================");
    }
}