<?php
// app/Http/Middleware/CheckAkses.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Helpers\HakAksesHelper;
use App\Models\PerangkatPembelajaran;
use App\Models\Karyawan;
use App\Models\GuruMapel;

class CheckAkses
{
    public function handle(Request $request, Closure $next, $fitur, $aksi)
{
    $user = $request->user();
    
    if (!$user) {
        abort(403, 'Unauthorized');
    }

    // KHUSUS: Untuk halaman index perangkat pembelajaran (karyawan)
    if ($fitur === 'perangkat_pembelajaran' && $aksi === 'R' && $user->role === 'karyawan') {
        // Cek apakah route ini adalah index (tanpa parameter ID)
        $routeName = $request->route()->getName();
        $isIndexRoute = in_array($routeName, ['perangkat.index', 'perangkat.by.jenis', 'perangkat.by.mapel']) 
                        || !$request->route('perangkat');
        
        if ($isIndexRoute) {
            // Cek apakah karyawan ini mengajar minimal 1 mapel
            $karyawan = $user->karyawan;
            if ($karyawan) {
                $mengajarMapel = GuruMapel::where('karyawanID', $karyawan->karyawanID)
                    ->where('status', 'aktif')
                    ->exists();
                
                if ($mengajarMapel) {
                    return $next($request);
                }
            }
            
            abort(403, 'Anda tidak memiliki mapel yang diajar.');
        }
    }

    // Ambil dataPemilikId dan mapelId untuk cek akses
    $dataPemilikId = $this->getDataPemilikId($request, $fitur, $aksi);
    $mapelId = $this->getMapelId($request);

    // ✅ PAKAI HELPER YANG SUDAH DIUPDATE
    if (!HakAksesHelper::can($fitur, $aksi, $user->id, $dataPemilikId, $mapelId)) {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki izin untuk melakukan aksi ini'
            ], 403);
        }
        
        abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
    }

    return $next($request);
}

    /**
     * Ambil ID pemilik data (user_id) dari database
     * Buat cek akses 'self'
     */
    private function getDataPemilikId($request, $fitur, $aksi)
    {
        // Cuma perlu buat aksi U (Update), D (Delete), R (Read) tertentu
        if (!in_array($aksi, ['U', 'D'])) {
            return null;
        }

        // Ambil ID dari route parameter
        $id = $request->route('perangkat') ?? 
              $request->route('karyawan') ?? 
              $request->route('gurumapel') ?? 
              $request->route('jabatan') ?? 
              $request->route('mapel') ??
              $request->route('jenisperangkat') ??
              $request->route('id');

        if (!$id) {
            return null;
        }

        try {
            switch ($fitur) {
                case 'data_karyawan':
                    $data = Karyawan::find($id);
                    return $data ? $data->user_id : null;
                
                case 'relasi_guru_mapel':
                    $data = GuruMapel::with('karyawan')->find($id);
                    return $data && $data->karyawan ? $data->karyawan->user_id : null;
                
                case 'perangkat_pembelajaran':
                    $data = PerangkatPembelajaran::find($id);
                    return $data ? $data->created_by : null;
                
                default:
                    return null; // Data master (jabatan,mapel,jenis) ga perlu cek kepemilikan
            }
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
 * Ambil mapelId dari request
 * Buat cek akses 'self_mapel' (apakah user ngajar mapel ini?)
 */
private function getMapelId($request)
{
    // Coba ambil dari route parameter
    $mapelId = $request->route('mapelId') ?? 
               $request->route('mapel_id') ?? 
               $request->route('guruMapelID') ?? // Tambah ini
               $request->route('mapelID') ??      // Tambah ini
               $request->input('mapelID') ?? 
               $request->input('mapel_id');
    
    // Kalo dari route perangkat, ambil dari data perangkatnya
    if (!$mapelId && $request->route('perangkat')) {
        $perangkat = PerangkatPembelajaran::find($request->route('perangkat'));
        $mapelId = $perangkat ? $perangkat->mapelID : null;
    }
    
    // KHUSUS: Untuk route by.mapel, ambil dari parameter route
    if (!$mapelId && $request->route('guruMapelID')) {
        $mapelId = $request->route('guruMapelID');
    }

    return $mapelId;
}
}