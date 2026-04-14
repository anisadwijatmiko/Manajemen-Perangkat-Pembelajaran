<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Provinsi;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Desa;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class IndoRegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Matikan foreign key checks untuk performance
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Truncate semua tabel wilayah
        Desa::truncate();
        Kecamatan::truncate();
        Kabupaten::truncate();
        Provinsi::truncate();
        
        // Aktifkan kembali foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $this->command->info('Mengisi data Provinsi...');
        $this->seedProvinsi();
        
        $this->command->info('Mengisi data Kabupaten...');
        $this->seedKabupaten();
        
        $this->command->info('Mengisi data Kecamatan...');
        $this->seedKecamatan();
        
        $this->command->info('Mengisi data Desa...');
        $this->seedDesa();
        
        $this->command->info('Seeder IndoRegion berhasil dijalankan!');
    }
    
    /**
     * Seed data Provinsi dari CSV
     */
    private function seedProvinsi(): void
    {
        $csvFile = database_path('seeders/indoregion/provinces.csv');
        
        if (!file_exists($csvFile)) {
            $this->command->error('File provinces.csv tidak ditemukan!');
            return;
        }
        
        $file = fopen($csvFile, 'r');
        $header = fgetcsv($file); // Baca header
        
        $provinsis = [];
        $batchSize = 1000;
        $count = 0;
        
        while (($row = fgetcsv($file)) !== FALSE) {
            $provinsis[] = [
                'provinsiID' => $row[0], // id dari CSV
                'nama_provinsi' => $row[1], // name dari CSV
                'created_at' => now(),
                'updated_at' => now(),
            ];
            
            $count++;
            
            // Insert batch untuk performance
            if ($count % $batchSize == 0) {
                Provinsi::insert($provinsis);
                $provinsis = [];
            }
        }
        
        // Insert sisa data
        if (!empty($provinsis)) {
            Provinsi::insert($provinsis);
        }
        
        fclose($file);
        $this->command->info("✓ Data Provinsi: {$count} records");
    }
    
    /**
     * Seed data Kabupaten dari CSV
     */
    private function seedKabupaten(): void
    {
        $csvFile = database_path('seeders/indoregion/regencies.csv');
        
        if (!file_exists($csvFile)) {
            $this->command->error('File regencies.csv tidak ditemukan!');
            return;
        }
        
        $file = fopen($csvFile, 'r');
        $header = fgetcsv($file); // Baca header
        
        $kabupatens = [];
        $batchSize = 1000;
        $count = 0;
        
        while (($row = fgetcsv($file)) !== FALSE) {
            $kabupatens[] = [
                'kabupatenID' => $row[0], // id dari CSV
                'provinsiID' => $row[1], // province_id dari CSV
                'nama_kabupaten' => $row[2], // name dari CSV
                'created_at' => now(),
                'updated_at' => now(),
            ];
            
            $count++;
            
            // Insert batch untuk performance
            if ($count % $batchSize == 0) {
                Kabupaten::insert($kabupatens);
                $kabupatens = [];
            }
        }
        
        // Insert sisa data
        if (!empty($kabupatens)) {
            Kabupaten::insert($kabupatens);
        }
        
        fclose($file);
        $this->command->info("✓ Data Kabupaten: {$count} records");
    }
    
    /**
     * Seed data Kecamatan dari CSV
     */
    private function seedKecamatan(): void
    {
        $csvFile = database_path('seeders/indoregion/districts.csv');
        
        if (!file_exists($csvFile)) {
            $this->command->error('File districts.csv tidak ditemukan!');
            return;
        }
        
        $file = fopen($csvFile, 'r');
        $header = fgetcsv($file); // Baca header
        
        $kecamatans = [];
        $batchSize = 1000;
        $count = 0;
        
        while (($row = fgetcsv($file)) !== FALSE) {
            $kecamatans[] = [
                'kecamatanID' => $row[0], // id dari CSV
                'kabupatenID' => $row[1], // regency_id dari CSV
                'nama_kecamatan' => $row[2], // name dari CSV
                'created_at' => now(),
                'updated_at' => now(),
            ];
            
            $count++;
            
            // Insert batch untuk performance
            if ($count % $batchSize == 0) {
                Kecamatan::insert($kecamatans);
                $kecamatans = [];
            }
        }
        
        // Insert sisa data
        if (!empty($kecamatans)) {
            Kecamatan::insert($kecamatans);
        }
        
        fclose($file);
        $this->command->info("✓ Data Kecamatan: {$count} records");
    }
    
    /**
     * Seed data Desa dari CSV
     */
    private function seedDesa(): void
    {
        $csvFile = database_path('seeders/indoregion/villages.csv');
        
        if (!file_exists($csvFile)) {
            $this->command->error('File villages.csv tidak ditemukan!');
            return;
        }
        
        $file = fopen($csvFile, 'r');
        $header = fgetcsv($file); // Baca header
        
        $desas = [];
        $batchSize = 5000; // Desa banyak banget, pakai batch size lebih besar
        $count = 0;
        
        while (($row = fgetcsv($file)) !== FALSE) {
            $desas[] = [
                'desaID' => $row[0], // id dari CSV
                'kecamatanID' => $row[1], // district_id dari CSV
                'nama_desa' => $row[2], // name dari CSV
                'created_at' => now(),
                'updated_at' => now(),
            ];
            
            $count++;
            
            // Insert batch untuk performance
            if ($count % $batchSize == 0) {
                Desa::insert($desas);
                $desas = [];
                $this->command->info("  Processed: {$count} records");
            }
        }
        
        // Insert sisa data
        if (!empty($desas)) {
            Desa::insert($desas);
        }
        
        fclose($file);
        $this->command->info("✓ Data Desa: {$count} records");
    }
}