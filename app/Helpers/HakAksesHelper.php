<?php
// app/Helpers/HakAksesHelper.php

namespace App\Helpers;

use App\Models\User;
use App\Models\GuruMapel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HakAksesHelper
{
    // MATRIX AKSES: [FITUR][ROLE][AKSI]
    // AKSI: C=Create, R=Read, U=Update, D=Delete
    // VALUE: true=boleh, false=gaboleh, self=punya sendiri, self_mapel=mapel diajar
    private static $matrixAkses = [
        // DATA MASTER (Jabatan, Mapel, Jenis Perangkat)
        'jabatan' => [
            'super_admin' => ['C' => true, 'R' => true, 'U' => true, 'D' => true],
            'admin'       => ['C' => true, 'R' => true, 'U' => true, 'D' => false],
            'karyawan'    => ['C' => false, 'R' => true, 'U' => false, 'D' => false],
        ],
        'mapel' => [
            'super_admin' => ['C' => true, 'R' => true, 'U' => true, 'D' => true],
            'admin'       => ['C' => true, 'R' => true, 'U' => true, 'D' => false],
            'karyawan'    => ['C' => false, 'R' => true, 'U' => false, 'D' => false],
        ],
        'jenisperangkat' => [
            'super_admin' => ['C' => true, 'R' => true, 'U' => true, 'D' => true],
            'admin'       => ['C' => true, 'R' => true, 'U' => true, 'D' => false],
            'karyawan'    => ['C' => false, 'R' => true, 'U' => false, 'D' => false],
        ],
        
        // DATA KARYAWAN
        'data_karyawan' => [
            'super_admin' => ['C' => true, 'R' => true, 'U' => true, 'D' => true],
            'admin'       => ['C' => true, 'R' => true, 'U' => true, 'D' => false],
            'karyawan'    => ['C' => false, 'R' => 'self', 'U' => 'self', 'D' => false],
        ],
        
        // RELASI GURU MAPEL
        'relasi_guru_mapel' => [
            'super_admin' => ['C' => true, 'R' => true, 'U' => true, 'D' => true],
            'admin'       => ['C' => true, 'R' => true, 'U' => true, 'D' => false],
            'karyawan'    => ['C' => false, 'R' => 'self', 'U' => 'self', 'D' => false],
        ],
        
        // PERANGKAT PEMBELAJARAN
        'perangkat_pembelajaran' => [
            'super_admin' => ['C' => true, 'R' => true, 'U' => true, 'D' => true],
            'admin'       => ['C' => true, 'R' => true, 'U' => true, 'D' => true],
            'karyawan'    => ['C' => 'self_mapel', 'R' => 'self_mapel', 'U' => 'self', 'D' => false],
        ]
    ];

    /**
     * CEK AKSES - Sesuai dengan parameter dari middleware CheckAkses.php
     * 
     * @param string $fitur Nama fitur (perangkat_pembelajaran, data_karyawan, dll)
     * @param string $aksi R=Read, C=Create, U=Update, D=Delete
     * @param int|null $userId ID user yang login (optional, default dari Auth)
     * @param int|null $dataPemilikId user_id dari pemilik data (untuk cek self)
     * @param int|null $mapelId mapelID (untuk cek self_mapel)
     * @return bool
     */
    public static function can($fitur, $aksi, $userId = null, $dataPemilikId = null, $mapelId = null)
    {
        // Ambil user dari parameter atau dari Auth
        $user = $userId ? User::find($userId) : Auth::user();
        
        if (!$user) {
            return false;
        }

        // SUPER ADMIN selalu bisa akses semua
        if ($user->role === 'super_admin') {
            return true;
        }

        // Cek di matrix akses
        if (!isset(self::$matrixAkses[$fitur][$user->role])) {
            // Fallback ke cek di tabel akses_menu
            return self::checkAksesMenu($user, $fitur, $aksi, $dataPemilikId, $mapelId);
        }

        $hak = self::$matrixAkses[$fitur][$user->role][$aksi] ?? false;

        // Handle kasus khusus
        if ($hak === 'self') {
            return $user->id == $dataPemilikId; // Data sendiri?
        }
        
        if ($hak === 'self_mapel') {
            // KHUSUS: Untuk aksi READ (R) di halaman index (tanpa mapelId spesifik)
            if ($aksi === 'R' && !$mapelId) {
                // Cek apakah user mengajar minimal 1 mapel
                $karyawan = $user->karyawan;
                if (!$karyawan) return false;
                
                return GuruMapel::where('karyawanID', $karyawan->karyawanID)
                    ->where('status', 'aktif')
                    ->exists();
            }
            
            // Untuk aksi CREATE atau READ dengan mapel spesifik
            return self::cekJikaMengajarMapel($user, $mapelId);
        }

        return $hak === true;
    }

    /**
     * Fallback: Cek di tabel akses_menu
     */
    private static function checkAksesMenu($user, $fitur, $aksi, $dataPemilikId, $mapelId)
    {
        // Admin dan super_admin udah ditangani di atas
        if ($user->role !== 'karyawan') {
            return false;
        }

        $karyawan = $user->karyawan;
        if (!$karyawan) {
            return false;
        }

        // Cek di akses_menu
        $akses = DB::table('akses_menu')
            ->join('menu', 'akses_menu.menuID', '=', 'menu.menuID')
            ->where('akses_menu.karyawanID', $karyawan->karyawanID)
            ->where('menu.nama_menu', $fitur)
            ->first();

        if (!$akses) {
            return false;
        }

        // Mapping aksi ke kolom
        $kolom = match($aksi) {
            'R' => 'baca',
            'C' => 'tambah',
            'U' => 'ubah',
            'D' => 'hapus',
            default => null
        };

        if (!$kolom || !$akses->$kolom) {
            return false;
        }

        // Untuk aksi baca (R), langsung boleh
        if ($aksi === 'R') {
            // TAPI untuk perangkat pembelajaran, perlu cek apakah dia mengajar
            if ($fitur === 'perangkat_pembelajaran') {
                $karyawan = $user->karyawan;
                if (!$karyawan) return false;
                
                return GuruMapel::where('karyawanID', $karyawan->karyawanID)
                    ->where('status', 'aktif')
                    ->exists();
            }
            return true;
        }

        // Untuk aksi U/D, cek kepemilikan data
        if (in_array($aksi, ['U', 'D']) && $dataPemilikId) {
            // Cek apakah dia pemilik data
            if ($dataPemilikId == $user->id) {
                return true;
            }

            // Khusus perangkat, cek juga apakah dia guru mapel tsb
            if ($fitur === 'perangkat_pembelajaran' && $mapelId) {
                return self::cekJikaMengajarMapel($user, $mapelId);
            }

            return false;
        }

        return true;
    }

    /**
     * CEK APAKAH USER MENGAJAR MAPEL INI?
     */
    private static function cekJikaMengajarMapel($user, $mapelId)
    {
        if (!$user || !$mapelId) {
            return false;
        }

        $karyawan = $user->karyawan;
        if (!$karyawan) {
            return false;
        }

        return GuruMapel::where('karyawanID', $karyawan->karyawanID)
            ->where('mapelID', $mapelId)
            ->where('status', 'aktif')
            ->exists();
    }

    /**
     * CEK APAKAH USER PUNYA AKSES CREATE
     */
    public static function canCreate($fitur, $mapelId = null)
    {
        return self::can($fitur, 'C', null, null, $mapelId);
    }

    /**
     * CEK APAKAH USER PUNYA AKSES READ
     */
    public static function canRead($fitur, $dataPemilikId = null)
    {
        return self::can($fitur, 'R', null, $dataPemilikId);
    }

    /**
     * CEK APAKAH USER PUNYA AKSES UPDATE
     */
    public static function canUpdate($fitur, $dataPemilikId = null, $mapelId = null)
    {
        return self::can($fitur, 'U', null, $dataPemilikId, $mapelId);
    }

    /**
     * CEK APAKAH USER PUNYA AKSES DELETE
     */
    public static function canDelete($fitur)
    {
        return self::can($fitur, 'D');
    }
}