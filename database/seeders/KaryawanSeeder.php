<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Jabatan;

class KaryawanSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil data users
        $wakaKurikulum = User::where('email', 'anisadwijatmiko@gmail.com')->first();
        $budiSantoso = User::where('email', 'budi.santoso@gmail.com')->first();
        $ahmadFauzi = User::where('email', 'ahmad.fauzi@gmail.com')->first();      // BARU
        $dewiKartika = User::where('email', 'dewi.kartika@gmail.com')->first();    // BARU

        // Ambil data jabatan dari JabatanSeeder
        $jabatanWakaKur = Jabatan::where('nama_jabatan', 'Waka Kurikulum')->first();
        $jabatanGuruProduktif = Jabatan::where('nama_jabatan', 'Guru Produktif')->first();
        $jabatanGuruNormatif = Jabatan::where('nama_jabatan', 'Guru Normatif')->first();      // BARU
        $jabatanGuruBK = Jabatan::where('nama_jabatan', 'Guru Bimbingan Konseling (BK)')->first();  // BARU

        // Cek apakah data ditemukan
        if (!$wakaKurikulum || !$budiSantoso || !$ahmadFauzi || !$dewiKartika) {
            $this->command->error('Data user tidak ditemukan! Jalankan UserSeeder terlebih dahulu.');
            return;
        }

        if (!$jabatanWakaKur || !$jabatanGuruProduktif || !$jabatanGuruNormatif || !$jabatanGuruBK) {
            $this->command->error('Data jabatan tidak ditemukan! Jalankan JabatanSeeder terlebih dahulu.');
            return;
        }

        // Data karyawan
        $karyawan = [
            // Karyawan 1 - Waka Kurikulum
            [
                'user_id' => $wakaKurikulum->id,
                'nip' => '197001012005012001',
                'nama_karyawan' => 'Dra. Siti Aminah',
                'jenis_kelamin' => 'perempuan',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1970-01-01',
                'alamat' => 'Jl. Pendidikan No. 5, Bandung',
                'jabatanID' => $jabatanWakaKur->jabatanID,
                'provinsiID' => null,
                'kabupatenID' => null,
                'kecamatanID' => null,
                'desaID' => null,
                'kode_pos' => '40115',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Karyawan 2 - Guru Produktif
            [
                'user_id' => $budiSantoso->id,
                'nip' => '198503152010011002',
                'nama_karyawan' => 'Budi Santoso, S.Pd.',
                'jenis_kelamin' => 'laki_laki',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1985-03-15',
                'alamat' => 'Jl. Cendrawasih No. 12, Bandung',
                'jabatanID' => $jabatanGuruProduktif->jabatanID,
                'provinsiID' => null,
                'kabupatenID' => null,
                'kecamatanID' => null,
                'desaID' => null,
                'kode_pos' => '40287',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Karyawan 4 - Guru Normatif (BARU)
            [
                'user_id' => $ahmadFauzi->id,
                'nip' => '198207152010011003',
                'nama_karyawan' => 'Ahmad Fauzi, S.Ag.',
                'jenis_kelamin' => 'laki_laki',
                'tempat_lahir' => 'Cirebon',
                'tanggal_lahir' => '1982-07-15',
                'alamat' => 'Jl. Pesantren No. 8, Cirebon',
                'jabatanID' => $jabatanGuruNormatif->jabatanID,
                'provinsiID' => null,
                'kabupatenID' => null,
                'kecamatanID' => null,
                'desaID' => null,
                'kode_pos' => '45123',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Karyawan 5 - Guru BK (BARU)
            [
                'user_id' => $dewiKartika->id,
                'nip' => '198805202015032002',
                'nama_karyawan' => 'Dewi Kartika, S.Psi.',
                'jenis_kelamin' => 'perempuan',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1988-05-20',
                'alamat' => 'Jl. Cihampelas No. 123, Bandung',
                'jabatanID' => $jabatanGuruBK->jabatanID,
                'provinsiID' => null,
                'kabupatenID' => null,
                'kecamatanID' => null,
                'desaID' => null,
                'kode_pos' => '40131',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Insert data karyawan
        foreach ($karyawan as $data) {
            // Cek apakah nip sudah ada
            $existing = DB::table('karyawan')->where('nip', $data['nip'])->first();
            if (!$existing) {
                DB::table('karyawan')->insert($data);
                $this->command->info('Karyawan ' . $data['nama_karyawan'] . ' berhasil ditambahkan.');
            } else {
                $this->command->warn('Karyawan dengan NIP ' . $data['nip'] . ' sudah ada.');
            }
        }
    }
}