<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Desa;

class IndoRegionController extends Controller
{
    public function getKabupaten($provinsiID)
    {
        try {
            // Cari kabupaten berdasarkan provinsiID
            $kabupatens = Kabupaten::where('provinsiID', $provinsiID)
                ->orderBy('nama_kabupaten', 'asc')
                ->select('kabupatenID as id', 'nama_kabupaten as name')
                ->get();
            
            return response()->json($kabupatens);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => 'Gagal memuat kabupaten: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getKecamatan($kabupatenID)
    {
        try {
            $kecamatans = Kecamatan::where('kabupatenID', $kabupatenID)
                ->orderBy('nama_kecamatan', 'asc')
                ->select('kecamatanID as id', 'nama_kecamatan as name')
                ->get();
            
            return response()->json($kecamatans);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => 'Gagal memuat kecamatan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getDesa($kecamatanID)
    {
        try {
            $desas = Desa::where('kecamatanID', $kecamatanID)
                ->orderBy('nama_desa', 'asc')
                ->select('desaID as id', 'nama_desa as name')
                ->get();
            
            return response()->json($desas);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => 'Gagal memuat desa: ' . $e->getMessage()
            ], 500);
        }
    }
}